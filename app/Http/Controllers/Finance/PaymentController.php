<?php

namespace App\Http\Controllers\Finance;

use App\Enums\PaymentMethod;
use App\Enums\UserRole;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Student;
use App\Services\AuditService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with(['invoice.student.user', 'receiver']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('invoice', function ($iq) use ($search) {
                        $iq->where('invoice_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($studentNumber = $request->input('student_number')) {
            $query->whereHas('invoice.student', function ($sq) use ($studentNumber) {
                $sq->where('student_number', 'like', "%{$studentNumber}%");
            });
        }

        if ($request->filled('method')) {
            $query->where('method', $request->input('method'));
        }

        if ($request->filled('invoice_id')) {
            $query->where('invoice_id', $request->input('invoice_id'));
        }

        $payments = $query->latest()->paginate(20)->withQueryString();

        $invoices = Invoice::orderByDesc('id')
            ->limit(200)
            ->get(['id', 'invoice_number']);

        return view('finance.payments.index', compact('payments', 'invoices'));
    }

    /**
     * Display all students with searchable and paginated results.
     */
    public function create(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $query = Student::with(['user', 'program']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('student_number', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('national_id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $students = $query
            ->orderBy('student_number')
            ->paginate(15)
            ->withQueryString();

        return view('finance.payments.create', compact('students', 'search'));
    }

    /**
     * Retrieve a student's information and outstanding invoices.
     */
    public function lookupStudent(Request $request): JsonResponse
    {
        $request->validate([
            'student_id' => [
                'nullable',
                'integer',
                'required_without:student_number',
            ],
            'student_number' => [
                'nullable',
                'string',
                'max:30',
                'required_without:student_id',
            ],
        ]);

        $query = Student::with(['user', 'program']);

        if ($request->filled('student_id')) {
            $query->where('id', $request->input('student_id'));
        } else {
            $query->where('student_number', $request->input('student_number'));
        }

        $student = $query->first();

        if (! $student) {
            return response()->json([
                'found' => false,
                'message' => 'لا يوجد طالب بهذه البيانات.',
            ], 404);
        }

        $dueInvoices = Invoice::where('student_id', $student->id)
            ->whereIn('status', ['unpaid', 'partial'])
            ->orderBy('due_date')
            ->get()
            ->map(function ($inv) {
                $installmentCount = Payment::where('invoice_id', $inv->id)->count();

                return [
                    'id' => $inv->id,
                    'invoice_number' => $inv->invoice_number,
                    'description' => $inv->description,
                    'total' => (float) $inv->total,
                    'paid_amount' => (float) $inv->paid_amount,
                    'remaining' => (float) ($inv->total - $inv->paid_amount),
                    'status' => $inv->status instanceof \BackedEnum
                        ? $inv->status->value
                        : $inv->status,
                    'due_date' => $inv->due_date?->format('Y-m-d'),
                    'next_installment_no' => $installmentCount + 1,
                ];
            });

        $financeStatus = $student->finance_status instanceof \BackedEnum
            ? $student->finance_status->value
            : $student->finance_status;

        return response()->json([
            'found' => true,

            'student' => [
                'id' => $student->id,
                'student_number' => $student->student_number,
                'national_id' => $student->national_id,
                'full_name' => $student->full_name
                    ?: ($student->user?->name ?? '-'),
                'program' => $student->program?->name,
                'tuition_fee' => (float) ($student->tuition_fee ?? 0),
                'registration_fee' => (float) ($student->registration_fee ?? 0),
                'total_fees' => (float) (
                    ($student->tuition_fee ?? 0)
                    + ($student->registration_fee ?? 0)
                ),
                'finance_status' => $financeStatus,
                'finance_status_label' => match ($financeStatus) {
                    'paid' => 'مدفوع',
                    'partial' => 'مدفوع جزئياً',
                    'waived' => 'معفى',
                    default => 'معلق',
                },
                'accountant_name' => $student->accountant_name,
            ],

            'due_invoices' => $dueInvoices,
            'total_due' => $dueInvoices->sum('remaining'),
        ]);
    }

    /**
     * تسجيل دفعة مالية مع حماية الفاتورة من التحصيل الزائد.
     */
    public function store(Request $request): RedirectResponse
    {
        $paymentMethods = array_map(
            fn (PaymentMethod $method) => $method->value,
            PaymentMethod::cases()
        );

        $validated = $request->validate([
            'invoice_id' => ['required', 'integer', 'exists:invoices,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_date' => ['required', 'date'],
            'method' => ['required', 'in:' . implode(',', $paymentMethods)],
            'reference_number' => [
                'nullable',
                'string',
                'max:50',
                'required_if:method,bank_transfer,check',
            ],
            'notes' => ['nullable', 'string', 'max:500'],
            'receipt_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:4096',
            ],
        ]);

        $amount = (float) $validated['amount'];
        $imagePath = null;
        $temporaryPassword = null;

        try {
            $result = DB::transaction(function () use (
                $request,
                $validated,
                $amount,
                &$imagePath,
                &$temporaryPassword
            ): array {
                $invoice = Invoice::query()
                    ->lockForUpdate()
                    ->findOrFail($validated['invoice_id']);

                // منع التحصيل على فاتورة غير مفتوحة.
                $status = $invoice->status instanceof \BackedEnum
                    ? $invoice->status->value
                    : $invoice->status;

                if (! in_array($status, ['unpaid', 'partial'], true)) {
                    throw ValidationException::withMessages([
                        'invoice_id' => 'لا يمكن تسجيل دفعة لهذه الفاتورة لأنها غير مفتوحة للتحصيل.',
                    ]);
                }

                $student = Student::query()
                    ->lockForUpdate()
                    ->findOrFail($invoice->student_id);

                $paidBefore = (float) Payment::where(
                    'invoice_id',
                    $invoice->id
                )->sum('amount');

                $remaining = max(
                    0,
                    (float) $invoice->total - $paidBefore
                );

                if ($remaining <= 0 || $amount > $remaining + 0.001) {
                    throw ValidationException::withMessages([
                        'amount' => 'المبلغ المدفوع أكبر من المبلغ المتبقي أو أن الفاتورة مسددة بالكامل.',
                    ]);
                }

                $installmentNo = Payment::where(
                    'invoice_id',
                    $invoice->id
                )->count() + 1;

                if ($request->hasFile('receipt_image')) {
                    $imagePath = $request->file('receipt_image')
                        ->store('receipts/' . now()->format('Y/m'), 'public');
                }

                $payment = Payment::create([
                    'invoice_id' => $invoice->id,
                    'amount' => $amount,
                    'payment_date' => $validated['payment_date'],
                    'method' => $validated['method'],
                    'reference_number' => $validated['reference_number'] ?? null,
                    'received_by' => auth()->id(),
                    'notes' => $validated['notes'] ?? null,
                    'receipt_image' => $imagePath,
                    'installment_no' => $installmentNo,
                ]);

                $this->recalcInvoice($invoice);

                $accountCreated = $this->ensureStudentAccount(
                    $student,
                    $temporaryPassword
                );

                $audit = app(AuditService::class);

                $audit->logOrFail(
                    'created',
                    $payment,
                    [],
                    $payment->only([
                        'invoice_id',
                        'amount',
                        'method',
                        'reference_number',
                        'installment_no',
                    ]),
                    'تسجيل دفعة مالية'
                );

                return [
                    'payment' => $payment,
                    'account_created' => $accountCreated,
                    'temporary_password' => $temporaryPassword,
                    'student_name' => $student->full_name
                        ?: $student->student_number,
                    'student_number' => $student->student_number,
                    'student_email' => strtolower(trim((string) $student->email)),
                ];
            }, 3);
        } catch (Throwable $exception) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $exception;
        }

        if ($result['account_created'] && $result['temporary_password']) {
            try {
                Mail::to($result['student_email'])->send(
                    new \App\Mail\StudentAccountCreatedMail(
                        studentName: $result['student_name'],
                        studentNumber: $result['student_number'],
                        email: $result['student_email'],
                        temporaryPassword: $result['temporary_password'],
                    )
                );
            } catch (Throwable $mailException) {
                logger()->warning(
                    'تعذر إرسال بيانات دخول الطالب عبر البريد.',
                    [
                        'student_number' => $result['student_number'],
                    ]
                );
            }
        }

        unset($result['temporary_password']);
        $temporaryPassword = null;

        return redirect()
            ->route('finance.payments.receipt', $result['payment'])
            ->with('success', 'تم تسجيل الدفعة بنجاح');
    }

    public function show(Payment $payment): View
    {
        $payment->load([
            'invoice.student.user',
            'invoice.student.program',
            'receiver',
        ]);

        return view('finance.payments.show', compact('payment'));
    }

    public function receipt(Payment $payment): View
    {
        $payment->load([
            'invoice.student.user',
            'invoice.student.program',
            'invoice.semester',
            'receiver',
        ]);

        $student = $payment->invoice->student;
        $invoice = $payment->invoice;

        $totalPaidOnInvoice = (float) Payment::where(
            'invoice_id',
            $invoice->id
        )->sum('amount');

        $remaining = (float) $invoice->total - $totalPaidOnInvoice;

        return view('finance.payments.receipt', [
            'payment' => $payment,
            'invoice' => $invoice,
            'student' => $student,
            'totalPaid' => $totalPaidOnInvoice,
            'remaining' => max(0, $remaining),
            'receiptNo' => 'RCPT-' . $payment->created_at->format('Y')
                . '-' . str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT),
        ]);
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $invoice = $payment->invoice;

        $payment->delete();

        $this->recalcInvoice($invoice);

        app(AuditService::class)->log('deleted', $payment);

        return redirect()
            ->route('finance.payments.index')
            ->with('success', 'تم حذف الدفعة');
    }

    private function ensureStudentAccount(
        Student $student,
        ?string &$temporaryPassword = null
    ): bool {
        if ($student->user_id) {
            $linkedUser = User::withTrashed()->find($student->user_id);

            if (! $linkedUser || $linkedUser->trashed()) {
                throw ValidationException::withMessages([
                    'invoice_id' => 'حساب الطالب المرتبط محذوف أو غير متاح. يرجى مراجعة مدير النظام قبل تسجيل الدفعة.',
                ]);
            }

            if ($linkedUser->role !== UserRole::Student) {
                throw ValidationException::withMessages([
                    'invoice_id' => 'الحساب المرتبط بهذا السجل ليس حساب طالب. يرجى مراجعة مدير النظام.',
                ]);
            }

            return false;
        }

        $email = strtolower(trim((string) $student->email));

        if ($email === '') {
            throw ValidationException::withMessages([
                'invoice_id' => 'لا يوجد بريد إلكتروني للطالب. يرجى تحديث بياناته قبل تسجيل الدفعة.',
            ]);
        }

        $emailExists = User::withTrashed()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->exists();

        if ($emailExists) {
            throw ValidationException::withMessages([
                'invoice_id' => 'البريد الإلكتروني مرتبط بحساب آخر، بما في ذلك الحسابات المحذوفة. يرجى مراجعة مدير النظام.',
            ]);
        }

        $temporaryPassword = Str::random(48);

        $user = User::create([
            'name' => $student->full_name ?: $student->student_number,
            'email' => $email,
            'password' => $temporaryPassword,
            'role' => UserRole::Student,
            'is_active' => true,
            'must_change_password' => true,
        ]);

        $student->user()->associate($user);
        $student->save();

        app(AuditService::class)->logOrFail(
            'created',
            $user,
            [],
            [
                'student_id' => $student->id,
                'email' => $email,
                'role' => UserRole::Student->value,
            ],
            'إنشاء حساب طالب تلقائياً بعد أول دفعة'
        );

        return true;
    }

    private function recalcInvoice(Invoice $invoice): void
    {
        $paid = (float) Payment::where('invoice_id', $invoice->id)
            ->sum('amount');

        $total = (float) $invoice->total;

        $status = $paid <= 0
            ? 'unpaid'
            : ($paid + 0.001 >= $total ? 'paid' : 'partial');

        $invoice->update([
            'paid_amount' => $paid,
            'status' => $status,
        ]);

        $student = $invoice->student;

        if ($student) {
            $allInvoices = Invoice::where('student_id', $student->id)->get();

            $allTotal = (float) $allInvoices->sum('total');
            $allPaid = (float) $allInvoices->sum('paid_amount');

            $financeStatus = $allPaid <= 0
                ? 'pending'
                : ($allPaid + 0.001 >= $allTotal ? 'paid' : 'partial');

            $student->update([
                'finance_status' => $financeStatus,
            ]);
        }
    }
}
