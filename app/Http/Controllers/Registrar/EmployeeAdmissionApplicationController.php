<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\AdmissionApplication;
use App\Models\Batch;
use App\Services\AdmissionApplicationEmailService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class EmployeeAdmissionApplicationController extends Controller
{
    /**
     * عرض طلبات التقديم مع البحث والتصفية.
     */
    public function index(Request $request): View
    {
        $query = AdmissionApplication::with('program');

        if ($request->filled('status')) {
            $query->whereIn('status', ['pending', 'accepted', 'rejected'])
                ->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('national_id', 'like', "%{$search}%");
            });
        }

        $applications = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'registrar.employee.admissions.index',
            compact('applications')
        );
    }

    /**
     * عرض تفاصيل طلب التقديم وسجل رسائل البريد.
     */
    public function show(AdmissionApplication $application): View
    {
        $application->load([
            'program',
            'batch',
            'decidedBy',
            'emailLogs' => fn ($query) => $query->latest(),
        ]);

        $batches = Batch::where('program_id', $application->program_id)
            ->where('is_active', true)
            ->orderBy('admission_year', 'desc')
            ->get();

        return view(
            'registrar.employee.admissions.show',
            compact('application', 'batches')
        );
    }

    /**
     * عرض مستند مرفق بالطلب بطريقة محمية.
     */
    public function document(
        AdmissionApplication $application,
        int $document
    ): BinaryFileResponse {
        $documents = $application->documents ?? [];

        abort_unless(
            is_array($documents)
            && isset($documents[$document])
            && is_string($documents[$document]),
            404
        );

        $path = $documents[$document];

        abort_unless(
            str_starts_with($path, 'admission-applications/'),
            404
        );

        abort_unless(
            Storage::disk('local')->exists($path),
            404
        );

        $absolutePath = Storage::disk('local')->path($path);

        return response()->file($absolutePath, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /**
     * قبول طلب التقديم وتحديد الدفعة.
     */
    public function accept(
        Request $request,
        AdmissionApplication $application,
        AdmissionApplicationEmailService $emailService
    ): RedirectResponse {
        if ($application->status !== 'pending') {
            return back()->with(
                'error',
                'تم اتخاذ قرار بشأن هذا الطلب مسبقاً.'
            );
        }

        $validated = $request->validate([
            'batch_id' => [
                'required',
                'integer',
                Rule::exists('batches', 'id')
                    ->where('program_id', $application->program_id)
                    ->where('is_active', true),
            ],
        ]);

        DB::transaction(function () use ($application, $validated) {
            $lockedApplication = AdmissionApplication::whereKey(
                $application->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedApplication->status !== 'pending') {
                abort(409, 'تم اتخاذ قرار بشأن هذا الطلب مسبقاً.');
            }

            $lockedApplication->update([
                'status' => 'accepted',
                'batch_id' => $validated['batch_id'],
                'decided_by' => auth()->id(),
                'decided_at' => now(),
                'rejection_reason' => null,
            ]);
        });

        $application->refresh()->load(['program', 'batch']);

        $subject = 'إشعار قبول طلب التقديم';

        $message = implode("\n", [
            'مرحباً ' . $application->full_name . '،',
            '',
            'يسرنا إبلاغك بأنه تمت الموافقة على طلب التقديم الخاص بك.',
            '',
            'رقم الطلب: #' . $application->id,
            'البرنامج الأكاديمي: ' . ($application->program?->name ?? 'غير محدد'),
            'الدفعة: ' . ($application->batch?->name ?? 'غير محددة'),
            'حالة الطلب: مقبول',
            '',
            'يرجى الاحتفاظ بهذه الرسالة ورقم الطلب للرجوع إليهما عند الحاجة.',
            '',
            'ستتواصل معك الجامعة بشأن إجراءات التسجيل اللاحقة.',
            '',
            'مع تحيات الجامعة.',
        ]);

        $this->sendDecisionNotification(
            $application,
            $emailService,
            'application_accepted',
            $subject,
            $message
        );

        return redirect()
            ->route('registrar.employee.admissions.show', $application)
            ->with('success', 'تم قبول طلب التقديم بنجاح.');
    }

    /**
     * رفض طلب التقديم.
     */
    public function reject(
        Request $request,
        AdmissionApplication $application,
        AdmissionApplicationEmailService $emailService
    ): RedirectResponse {
        if ($application->status !== 'pending') {
            return back()->with(
                'error',
                'تم اتخاذ قرار بشأن هذا الطلب مسبقاً.'
            );
        }

        $validated = $request->validate([
            'rejection_reason' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($application, $validated) {
            $lockedApplication = AdmissionApplication::whereKey(
                $application->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedApplication->status !== 'pending') {
                abort(409, 'تم اتخاذ قرار بشأن هذا الطلب مسبقاً.');
            }

            $lockedApplication->update([
                'status' => 'rejected',
                'batch_id' => null,
                'decided_by' => auth()->id(),
                'decided_at' => now(),
                'rejection_reason' => $validated['rejection_reason'] ?? null,
            ]);
        });

        $application->refresh();

        $subject = 'إشعار نتيجة طلب التقديم';

        $message = implode("\n", [
            'مرحباً ' . $application->full_name . '،',
            '',
            'نحيطك علماً بأنه تم اتخاذ قرار بعدم قبول طلب التقديم الخاص بك.',
            '',
            'رقم الطلب: #' . $application->id,
            'حالة الطلب: مرفوض',
            '',
            'سبب الرفض:',
            $application->rejection_reason ?: 'لم يتم تحديد سبب إضافي.',
            '',
            'نشكرك على اهتمامك بالتقديم إلى الجامعة.',
            '',
            'مع تحيات الجامعة.',
        ]);

        $this->sendDecisionNotification(
            $application,
            $emailService,
            'application_rejected',
            $subject,
            $message
        );

        return redirect()
            ->route('registrar.employee.admissions.show', $application)
            ->with('success', 'تم رفض طلب التقديم.');
    }

    /**
     * إرسال إشعار القرار مع المحافظة على نجاح العملية الأساسية.
     */
    private function sendDecisionNotification(
        AdmissionApplication $application,
        AdmissionApplicationEmailService $emailService,
        string $emailType,
        string $subject,
        string $message
    ): void {
        try {
            $emailService->send(
                $application,
                $emailType,
                $subject,
                $message
            );
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
