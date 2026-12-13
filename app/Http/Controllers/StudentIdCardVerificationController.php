<?php

namespace App\Http\Controllers;

use App\Models\StudentIdCard;
use Illuminate\View\View;

class StudentIdCardVerificationController extends Controller
{
    /**
     * التحقق العام من البطاقة الجامعية عبر QR.
     */
    public function show(string $token): View
    {
        $card = StudentIdCard::query()
            ->with([
                'student.program',
                'semester',
            ])
            ->where('token', $token)
            ->firstOrFail();

        $student = $card->student;

        abort_unless($student, 404);

        $isExpired = $card->status === 'expired'
            || ($card->expires_at && $card->expires_at->isPast());

        $status = match (true) {
            $card->status === 'suspended' => 'suspended',
            $isExpired => 'expired',
            default => 'active',
        };

        $statusLabel = match ($status) {
            'active' => 'بطاقة فعالة',
            'expired' => 'بطاقة منتهية',
            'suspended' => 'بطاقة موقوفة',
        };

        return view('student.id-card.verification', [
            'card' => $card,
            'student' => $student,
            'status' => $status,
            'statusLabel' => $statusLabel,
            'isValid' => $status === 'active',
        ]);
    }
}