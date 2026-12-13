<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentIdCard;
use App\Models\StudentIdCardReplacementRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StudentIdCardService
{
    public function __construct(
        private AuditService $auditService
    ) {
    }

    /**
     * إصدار بطاقة جامعية عادية للطالب.
     */
    public function issue(
        Student $student,
        Semester $semester
    ): StudentIdCard {
        return DB::transaction(function () use ($student, $semester) {
            $student = Student::query()
                ->whereKey($student->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if (blank($student->photo)) {
                throw ValidationException::withMessages([
                    'photo' => 'يجب رفع الصورة الشخصية قبل إصدار البطاقة الجامعية.',
                ]);
            }

            $semester = Semester::query()
                ->whereKey($semester->getKey())
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (!$semester || !$semester->end_date) {
                throw ValidationException::withMessages([
                    'semester' => 'لا يمكن إصدار البطاقة إلا لفصل دراسي نشط ومحدد تاريخ الانتهاء.',
                ]);
            }

            $activeCards = StudentIdCard::query()
                ->where('student_id', $student->id)
                ->where('status', 'active')
                ->lockForUpdate()
                ->get();

            $existingCard = $activeCards->first(
                fn (StudentIdCard $card) =>
                    (int) $card->semester_id === (int) $semester->id
            );

            if ($existingCard) {
                return $existingCard;
            }

            if ($activeCards->isNotEmpty()) {
                StudentIdCard::query()
                    ->whereIn('id', $activeCards->pluck('id'))
                    ->update([
                        'status' => 'expired',
                        'active_student_id' => null,
                        'updated_at' => now(),
                    ]);
            }

            return StudentIdCard::create([
                'student_id' => $student->id,
                'active_student_id' => $student->id,
                'semester_id' => $semester->id,
                'token' => Str::random(64),
                'status' => 'active',
                'issued_at' => now(),
                'expires_at' => $semester->end_date->copy()->endOfDay(),
            ]);
        });
    }

    /**
     * مراجعة طلب استبدال البطاقة.
     *
     * عند الاعتماد تصدر البطاقة البديلة داخل المعاملة نفسها.
     * عند الرفض لا تصدر أي بطاقة.
     */
    public function reviewReplacementRequest(
        StudentIdCardReplacementRequest $replacementRequest,
        User $reviewer,
        string $decision,
        ?string $reviewNotes = null
    ): StudentIdCardReplacementRequest {
        if (!in_array($decision, ['approved', 'rejected'], true)) {
            throw ValidationException::withMessages([
                'decision' => 'قرار المراجعة غير صحيح.',
            ]);
        }

        return DB::transaction(function () use (
            $replacementRequest,
            $reviewer,
            $decision,
            $reviewNotes
        ) {
            $allowedRoles = [
                UserRole::Admin,
                UserRole::RegistrarManager,
                UserRole::Registrar,
            ];

            if (
                !$reviewer->exists
                || !$reviewer->is_active
                || !in_array($reviewer->role, $allowedRoles, true)
            ) {
                throw ValidationException::withMessages([
                    'review' => 'لا تملك صلاحية مراجعة طلبات استبدال البطاقات.',
                ]);
            }

            $request = StudentIdCardReplacementRequest::query()
                ->whereKey($replacementRequest->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($request->status !== 'pending') {
                throw ValidationException::withMessages([
                    'request' => 'تمت مراجعة هذا الطلب مسبقاً.',
                ]);
            }

            $student = Student::query()
                ->whereKey($request->student_id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldCard = StudentIdCard::query()
                ->whereKey($request->student_id_card_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                (int) $oldCard->student_id !== (int) $student->id
                || $oldCard->status !== 'active'
                || (int) $oldCard->active_student_id !== (int) $student->id
                || (int) $request->pending_card_id !== (int) $oldCard->id
            ) {
                throw ValidationException::withMessages([
                    'request' => 'البطاقة المرتبطة بالطلب لم تعد متاحة للاستبدال.',
                ]);
            }

            $newCard = null;

            if ($decision === 'approved') {
                if (blank($student->photo)) {
                    throw ValidationException::withMessages([
                        'photo' => 'لا يمكن إصدار البطاقة البديلة قبل توفر الصورة الشخصية للطالب.',
                    ]);
                }

                $semester = Semester::query()
                    ->whereKey($oldCard->semester_id)
                    ->lockForUpdate()
                    ->first();

                if (!$semester || !$semester->end_date) {
                    throw ValidationException::withMessages([
                        'semester' => 'لا يتوفر تاريخ انتهاء للفصل الدراسي المرتبط بالبطاقة.',
                    ]);
                }

                // إيقاف البطاقة القديمة بسبب الاستبدال.
                $oldCard->update([
                    'status' => 'suspended',
                    'active_student_id' => null,
                ]);

                // إصدار البطاقة البديلة.
                $newCard = StudentIdCard::create([
                    'student_id' => $student->id,
                    'active_student_id' => $student->id,
                    'semester_id' => $semester->id,
                    'token' => Str::random(64),
                    'status' => 'active',
                    'issued_at' => now(),
                    'expires_at' => $semester->end_date->copy()->endOfDay(),
                    'replacement_reason' => $request->reason,
                    'approved_by' => $reviewer->id,
                ]);
            }

            $request->update([
                'status' => $decision,
                'approved_by' => $reviewer->id,
                'reviewed_at' => now(),
                'review_notes' => filled($reviewNotes)
                    ? trim($reviewNotes)
                    : null,
                'pending_card_id' => null,
                'new_student_id_card_id' => $newCard?->id,
            ]);

            $this->auditService->logOrFail(
                'student_id_card_replacement_' . $decision,
                $request,
                [
                    'status' => 'pending',
                    'pending_card_id' => $oldCard->id,
                ],
                [
                    'status' => $decision,
                    'approved_by' => $reviewer->id,
                    'reviewed_at' => now()->toDateTimeString(),
                    'review_notes' => $request->review_notes,
                    'new_student_id_card_id' => $newCard?->id,
                ],
                $decision === 'approved'
                    ? 'Student ID card replacement request approved and replacement card issued.'
                    : 'Student ID card replacement request rejected.'
            );

            return $request->fresh([
                'student',
                'studentIdCard',
                'approver',
                'newStudentIdCard',
            ]);
        });
    }
}
