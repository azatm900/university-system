<?php

namespace App\Services;

use App\Models\AdmissionApplication;
use App\Models\AdmissionApplicationEmailLog;
use Illuminate\Support\Facades\Mail;
use Throwable;

class AdmissionApplicationEmailService
{
    public function send(
        AdmissionApplication $application,
        string $emailType,
        string $subject,
        string $message
    ): AdmissionApplicationEmailLog {
        $log = $application->emailLogs()->create([
            'recipient_email' => $application->email,
            'email_type' => $emailType,
            'subject' => $subject,
            'status' => 'pending',
            'attempts' => 0,
        ]);

        return $this->deliver($log, $message);
    }

    public function retry(
        AdmissionApplicationEmailLog $log,
        string $message
    ): AdmissionApplicationEmailLog {
        if ($log->status !== 'failed') {
            throw new \InvalidArgumentException(
                'لا يمكن إعادة إرسال هذه الرسالة لأنها ليست في حالة فشل.'
            );
        }

        return $this->deliver($log, $message);
    }

    private function deliver(
        AdmissionApplicationEmailLog $log,
        string $message
    ): AdmissionApplicationEmailLog {
        $log->increment('attempts');

        $log->update([
            'status' => 'sending',
            'last_attempt_at' => now(),
            'last_error' => null,
        ]);

        try {
            $application = $log->application;

            Mail::raw($message, function ($mail) use ($log, $application) {
                $mail->to(
                    $log->recipient_email,
                    $application?->full_name
                )->subject($log->subject);
            });

            $log->update([
                'status' => 'sent',
                'sent_at' => now(),
                'last_error' => null,
            ]);
        } catch (Throwable $exception) {
            $log->update([
                'status' => 'failed',
                'last_error' => mb_substr($exception->getMessage(), 0, 5000),
            ]);
        }

        return $log->refresh();
    }
}
