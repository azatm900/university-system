<?php

namespace App\Http\Controllers\Finance;

use App\Enums\UserRole;
use App\Mail\StudentAccountCreatedMail;
use App\Models\FeeSchedule;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class EmployeePaymentController extends PaymentController
{
    public function index(Request $request): View
    {
        $query = Payment::with(['invoice.student.user', 'receiver'])
            ->where('received_by', $request->user()->id);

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

        return view(
            'finance.employee.payments.index',
            compact('payments', 'invoices')
        );
    }

    public function create(Request $request): View
    {
        $response = parent::create($request);

        return view(
            'finance.employee.payments.create',
            $response->getData()
        );
    }

    public function lookupStudent(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'integer',
                'exists:students,id',
            ],
        ]);

        $student = Student::query()
            ->with(['user', 'program', 'batch'])
            ->findOrFail($validated['student_id']);

        $openInvoice = Invoice::query()
            ->with(['items.feeItem.feeSchedule'])
            ->where('student_id', $student->id)
            ->whereIn('status', ['unpaid', 'partial'])
            ->orderBy('due_date')
            ->orderBy('id')
            ->first();

        if ($openInvoice) {
            return $this->studentFinanceResponse(
                $student,
                $openInvoice
            );
        }

        $schedule = $this->getCurrentFeeSchedule($student);

        if (! $schedule) {
            return response()->json([
                'found' => true,
                'student' => [
                    'id' => $student->id,
                    'student_number' => $student->student_number,
                    'full_name' => $student->full_name
                        ?: $student->user?->name,
                    'national_id' => $student->national_id,
                    'program' => $student->program?->name,
                    'batch' => $student->batch?->name,
                    'fee_schedule' => null,
                    'fee_schedule_version' => null,
                    'total_fees' => 0,
                    'paid_amount' => 0,
                    'remaining' => 0,
                    'due_date' => null,
                    'finance_status' => 'unpaid',
                    'finance_status_label' => 'لا توجد لائحة رسوم سارية',
                ],
            ]);
        }

        $scheduleInvoice = $this->findInvoiceForSchedule(
            $student->id,
            $schedule->id
        );

        if ($scheduleInvoice) {
            return $this->studentFinanceResponse(
                $student,
                $scheduleInvoice,
                $schedule
            );
        }

        $totalFees = (float) $schedule->items->sum(
            fn ($item) => (float) $item->amount
        );

        return response()->json([
            'found' => true,
            'student' => [
                'id' => $student->id,
                'student_number' => $student->student_number,
                'full_name' => $student->full_name
                    ?: $student->user?->name,
                'national_id' => $student->national_id,
                'program' => $student->program?->name,
                'batch' => $student->batch?->name,
                'fee_schedule' => $schedule->title,
                'fee_schedule_version' => $schedule->version,
                'total_fees' => round($totalFees, 2),
                'paid_amount' => 0,
                'remaining' => round($totalFees, 2),
                'due_date' => $schedule->due_date?->format('Y-m-d'),
                'finance_status' => 'unpaid',
                'finance_status_label' => 'غير مدفوع',
            ],
        ]);
    }

    private function studentFinanceResponse(
        Student $student,
        Invoice $invoice,
        ?FeeSchedule $fallbackSchedule = null
    ): JsonResponse {
        $totalFees = (float) $invoice->total;
        $paidAmount = (float) $invoice->paid_amount;
        $remaining = max(0, $totalFees - $paidAmount);

        $schedule = $invoice->items
            ->map(fn ($item) => $item->feeItem?->feeSchedule)
            ->filter()
            ->first();

        $schedule ??= $fallbackSchedule;

        $financeStatus = $remaining <= 0
            ? 'paid'
            : ($paidAmount > 0 ? 'partial' : 'unpaid');

        $financeStatusLabel = match ($financeStatus) {
            'paid' => 'مدفوع بالكامل',
            'partial' => 'مدفوع جزئياً',
            default => 'غير مدفوع',
        };

        return response()->json([
            'found' => true,
            'student' => [
                'id' => $student->id,
                'student_number' => $student->student_number,
                'full_name' => $student->full_name
                    ?: $student->user?->name,
                'national_id' => $student->national_id,
                'program' => $student->program?->name,
                'batch' => $student->batch?->name,
                'fee_schedule' => $schedule?->title
                    ?? $invoice->description,
                'fee_schedule_version' => $schedule?->version,
                'total_fees' => round($totalFees, 2),
                'paid_amount' => round($paidAmount, 2),
                'remaining' => round($remaining, 2),
                'due_date' => $invoice->due_date?->format('Y-m-d'),
                'finance_status' => $financeStatus,
                'finance_status_label' => $financeStatusLabel,
            ],
        ]);
    }

    private function getCurrentFeeSchedule(Student $student): ?FeeSchedule
    {
        if (! $student->batch_id) {
            return null;
        }

        return FeeSchedule::query()
            ->where('batch_id', $student->batch_id)
            ->where('status', 'approved')
            ->whereDate('effective_from', '<=', today())
            ->where(function ($query) {
                $query->whereNull('effective_until')
                    ->orWhereDate('effective_until', '>=', today());
            })
            ->with([
                'items' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('id');
                },
            ])
            ->orderByDesc('version')
            ->first();
    }

    private function findInvoiceForSchedule(
        int $studentId,
        int $scheduleId
    ): ?Invoice {
        return Invoice::query()
            ->with(['items.feeItem.feeSchedule'])
            ->where('student_id', $studentId)
            ->whereHas('items.feeItem', function ($query) use ($scheduleId) {
                $query->where('fee_schedule_id', $scheduleId);
            })
            ->latest('id')
            ->first();
    }

    private function ensureOwnPayment(Payment $payment): void
    {
        if ((int) $payment->received_by !== (int) request()->user()->id) {
            throw new NotFoundHttpException();
        }
    }

    public function show(Payment $payment): View
    {
        $this->ensureOwnPayment($payment);

        $response = parent::show($payment);

        return view(
            'finance.employee.payments.show',
            $response->getData()
        );
    }

    public function receipt(Payment $payment): View
    {
        $this->ensureOwnPayment($payment);

        $response = parent::receipt($payment);

        return view(
            'finance.employee.payments.receipt',
            $response->getData()
        );
    }

    /**
     * إعادة إرسال بيانات دخول الطالب إلى بريده الحالي.
     * لا يتم إنشاء حساب جديد أو إجراء أي تغيير على الفواتير والدفعات.
     */
    public function resendAccountEmail(
        Student $student,
        AuditService $auditService
    ): RedirectResponse {
        try {
            DB::transaction(function () use ($student, $auditService) {
                $student = Student::query()
                    ->lockForUpdate()
                    ->findOrFail($student->id);

                // السماح فقط للموظف الذي استلم دفعة لهذا الطالب.
                $hasOwnPayment = Payment::query()
                    ->where('received_by', auth()->id())
                    ->whereHas('invoice', function ($query) use ($student) {
                        $query->where('student_id', $student->id);
                    })
                    ->exists();

                if (! $hasOwnPayment) {
                    throw ValidationException::withMessages([
                        'account' => 'لا تملك صلاحية إعادة إرسال بيانات دخول هذا الطالب.',
                    ]);
                }

                if (! $student->user_id) {
                    throw ValidationException::withMessages([
                        'account' => 'لا يوجد حساب مستخدم مرتبط بهذا الطالب.',
                    ]);
                }

                $user = User::query()
                    ->whereKey($student->user_id)
                    ->lockForUpdate()
                    ->first();

                if (
                    ! $user ||
                    $user->role !== UserRole::Student ||
                    ! $user->is_active
                ) {
                    throw ValidationException::withMessages([
                        'account' => 'حساب الطالب غير موجود أو غير نشط.',
                    ]);
                }

                if (! filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                    throw ValidationException::withMessages([
                        'account' => 'البريد الإلكتروني المسجل للحساب غير صالح.',
                    ]);
                }

                $temporaryPassword = Str::random(48);

                $oldValues = [
                    'email' => $user->email,
                    'role' => $user->role->value,
                    'must_change_password' => (bool) $user->must_change_password,
                    'student_id' => $student->id,
                ];

                $user->password = Hash::make($temporaryPassword);
                $user->must_change_password = true;
                $user->save();

                // إرسال البريد بشكل متزامن.
                // فشل الإرسال يؤدي إلى التراجع عن تحديث كلمة المرور.
                Mail::to($user->email)->send(
                    new StudentAccountCreatedMail(
                        studentName: $student->full_name ?: $user->name,
                        studentNumber: $student->student_number,
                        email: $user->email,
                        temporaryPassword: $temporaryPassword,
                    )
                );

                // تسجيل العملية دون تخزين كلمة المرور في سجل التدقيق.
                $auditService->logOrFail(
                    action: 'student_account_credentials_resent',
                    subject: $user,
                    oldValues: $oldValues,
                    newValues: [
                        'email' => $user->email,
                        'role' => $user->role->value,
                        'must_change_password' => true,
                        'student_id' => $student->id,
                    ],
                    description: 'إعادة إرسال بيانات الدخول المؤقتة إلى الطالب.'
                );
            }, 3);
        } catch (Throwable $exception) {
            logger()->warning(
                'تعذرت إعادة إرسال بيانات دخول الطالب.',
                [
                    'student_number' => $student->student_number,
                    'exception' => get_class($exception),
                ]
            );

            return back()->withErrors([
                'account' => $exception instanceof ValidationException
                    ? ($exception->errors()['account'][0] ?? 'تعذر تنفيذ العملية.')
                    : 'تعذر إرسال البريد الإلكتروني. لم يتم اعتماد كلمة المرور الجديدة؛ يرجى المحاولة لاحقاً.',
            ]);
        }

        return back()->with(
            'success',
            'تم إرسال بيانات الدخول الجديدة إلى البريد الإلكتروني المسجل للطالب.'
        );
    }

    private function getOrCreateStudentInvoice(int $studentId): Invoice
    {
        return DB::transaction(function () use ($studentId) {
            $student = Student::query()
                ->lockForUpdate()
                ->findOrFail($studentId);

            $existingInvoice = Invoice::query()
                ->where('student_id', $student->id)
                ->whereIn('status', ['unpaid', 'partial'])
                ->orderBy('due_date')
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if ($existingInvoice) {
                return $existingInvoice;
            }

            if (! $student->batch_id) {
                throw ValidationException::withMessages([
                    'student_id' => 'الطالب غير مرتبط بدفعة دراسية. يرجى مراجعة وحدة المسجل.',
                ]);
            }

            $schedule = FeeSchedule::query()
                ->where('batch_id', $student->batch_id)
                ->where('status', 'approved')
                ->whereDate('effective_from', '<=', today())
                ->where(function ($query) {
                    $query->whereNull('effective_until')
                        ->orWhereDate('effective_until', '>=', today());
                })
                ->with([
                    'items' => function ($query) {
                        $query->where('is_active', true)
                            ->orderBy('sort_order')
                            ->orderBy('id');
                    },
                ])
                ->orderByDesc('version')
                ->lockForUpdate()
                ->first();

            if (! $schedule) {
                throw ValidationException::withMessages([
                    'student_id' => 'لا توجد لائحة رسوم معتمدة وسارية لدفعة هذا الطالب.',
                ]);
            }

            if (! $schedule->due_date) {
                throw ValidationException::withMessages([
                    'student_id' => 'لائحة الرسوم لا تحتوي على تاريخ استحقاق.',
                ]);
            }

            if ($schedule->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'student_id' => 'لا توجد بنود رسوم نشطة في لائحة هذه الدفعة.',
                ]);
            }

            $total = (float) $schedule->items->sum(
                fn ($item) => (float) $item->amount
            );

            if ($total <= 0) {
                throw ValidationException::withMessages([
                    'student_id' => 'إجمالي الرسوم في لائحة هذه الدفعة غير صالح.',
                ]);
            }

            $previousInvoice = $this->findInvoiceForSchedule(
                $student->id,
                $schedule->id
            );

            if ($previousInvoice) {
                $previousTotal = (float) $previousInvoice->total;
                $previousPaid = (float) $previousInvoice->paid_amount;

                if ($previousPaid >= $previousTotal) {
                    throw ValidationException::withMessages([
                        'student_id' => 'تم سداد رسوم هذا الإصدار من لائحة الدفعة بالكامل، ولا توجد مبالغ متبقية للتحصيل.',
                    ]);
                }

                throw ValidationException::withMessages([
                    'student_id' => 'توجد فاتورة سابقة مرتبطة بلائحة الرسوم الحالية. يرجى مراجعة حالة الفاتورة قبل تسجيل دفعة جديدة.',
                ]);
            }

            $invoiceNumber = 'INV-' . now()->format('YmdHis')
                . '-' . Str::upper(Str::random(6));

            $invoice = Invoice::create([
                'student_id' => $student->id,
                'semester_id' => null,
                'invoice_number' => $invoiceNumber,
                'description' => $schedule->title,
                'amount' => $total,
                'discount' => 0,
                'total' => $total,
                'paid_amount' => 0,
                'status' => 'unpaid',
                'due_date' => $schedule->due_date,
            ]);

            foreach ($schedule->items as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'fee_item_id' => $item->id,
                    'item_name' => $item->name,
                    'item_code' => $item->code,
                    'description' => $item->description,
                    'unit_amount' => $item->amount,
                    'quantity' => 1,
                    'total_amount' => $item->amount,
                ]);
            }

            return $invoice;
        }, 3);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'integer',
                'exists:students,id',
            ],
        ]);

        $invoice = $this->getOrCreateStudentInvoice(
            (int) $validated['student_id']
        );

        $request->merge([
            'invoice_id' => $invoice->id,
        ]);

        $response = parent::store($request);

        if ($response->getSession()->has('errors')) {
            return $response;
        }

        $payment = Payment::query()
            ->where('invoice_id', $invoice->id)
            ->where('received_by', $request->user()->id)
            ->latest('id')
            ->first();

        if (! $payment) {
            return $response;
        }

        return redirect()->route(
            'finance.employee.payments.receipt',
            $payment
        );
    }
}
