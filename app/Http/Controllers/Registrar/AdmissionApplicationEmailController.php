<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\AdmissionApplicationEmailLog;
use App\Services\AdmissionApplicationEmailService;
use Illuminate\Http\RedirectResponse;
use Throwable;

class AdmissionApplicationEmailController extends Controller
{
    public function retry(
        AdmissionApplicationEmailLog $emailLog,
        AdmissionApplicationEmailService $emailService
    ): RedirectResponse {
        abort_unless($emailLog->status === 'failed', 404);

        $application = $emailLog->application;

        abort_unless($application !== null, 404);

        // التأكد من أن نوع الرسالة يتوافق مع حالة الطلب الحالية.
        $expectedEmailType = match ($application->status) {
            'pending' => 'application_received',
            'accepted' => 'application_accepted',
            'rejected' => 'application_rejected',
            default => null,
        };

        abort_unless(
            $expectedEmailType !== null
            && $emailLog->email_type === $expectedEmailType,
            404
        );

        $message = $this->buildMessage($emailLog, $application);

        try {
            $emailService->retry($emailLog, $message);
        } catch (Throwable $exception) {
            report($exception);

            return back()->with(
                'error',
                'تعذرت إعادة إرسال الرسالة حالياً.'
            );
        }

        $emailLog->refresh();

        if ($emailLog->status === 'sent') {
            return back()->with(
                'success',
                'تمت إعادة إرسال الرسالة بنجاح.'
            );
        }

        return back()->with(
            'error',
            'لم يتم إرسال الرسالة. يمكنك المحاولة مرة أخرى لاحقاً.'
        );
    }

    private function buildMessage(
        AdmissionApplicationEmailLog $emailLog,
        $application
    ): string {
        $application->loadMissing(['program', 'batch']);

        return match ($emailLog->email_type) {
            'application_received' => implode("\n", [
                'مرحباً ' . $application->full_name . '،',
                '',
                'نؤكد استلام طلب التقديم الخاص بك بنجاح.',
                '',
                'رقم الطلب: #' . $application->id,
                'البرنامج الأكاديمي: ' . ($application->program?->name ?? 'غير محدد'),
                'حالة الطلب: قيد الانتظار',
                '',
                'سيتم إشعارك عبر البريد الإلكتروني عند حدوث أي تغيير في حالة الطلب.',
                '',
                'مع تحيات الجامعة.',
            ]),

            'application_accepted' => implode("\n", [
                'مرحباً ' . $application->full_name . '،',
                '',
                'يسرنا إبلاغك بأنه تمت الموافقة على طلب التقديم الخاص بك.',
                '',
                'رقم الطلب: #' . $application->id,
                'البرنامج الأكاديمي: ' . ($application->program?->name ?? 'غير محدد'),
                'الدفعة: ' . ($application->batch?->name ?? 'غير محددة'),
                'حالة الطلب: مقبول',
                '',
                'ستتواصل معك الجامعة بشأن إجراءات التسجيل اللاحقة.',
                '',
                'مع تحيات الجامعة.',
            ]),

            'application_rejected' => implode("\n", [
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
            ]),

            default => throw new \InvalidArgumentException(
                'نوع رسالة التقديم غير معروف.'
            ),
        };
    }
}
