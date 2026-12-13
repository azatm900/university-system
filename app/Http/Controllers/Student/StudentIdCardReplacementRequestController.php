<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\StudentIdCard;
use App\Models\StudentIdCardReplacementRequest;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentIdCardReplacementRequestController extends Controller
{
    public function __construct(
        private AuditService $auditService
    ) {
    }

    public function create(Request $request): View
    {
        $student = $request->user()->student;

        abort_unless($student, 404);

        $card = $student->idCards()
            ->where('status', 'active')
            ->where('active_student_id', $student->id)
            ->latest('issued_at')
            ->first();

        if (!$card) {
            return redirect()
                ->route('student.id-card.index')
                ->with(
                    'error',
                    'لا توجد بطاقة جامعية فعالة يمكنك تقديم طلب استبدال لها.'
                );
        }

        $pendingRequest = $card->pendingReplacementRequests()
            ->latest()
            ->first();

        return view('student.id-card.replacement-request', compact(
            'student',
            'card',
            'pendingRequest'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => [
                'required',
                'in:lost,damaged',
            ],
            'details' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $student = $request->user()->student;

        abort_unless($student, 404);

        $card = $student->idCards()
            ->where('status', 'active')
            ->where('active_student_id', $student->id)
            ->latest('issued_at')
            ->firstOrFail();

        DB::transaction(function () use (
            $student,
            $card,
            $validated
        ) {
            $lockedCard = StudentIdCard::query()
                ->whereKey($card->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                (int) $lockedCard->student_id !== (int) $student->id
                || (int) $lockedCard->active_student_id !== (int) $student->id
                || $lockedCard->status !== 'active'
            ) {
                throw ValidationException::withMessages([
                    'card' => 'البطاقة المحددة غير متاحة لتقديم طلب استبدال.',
                ]);
            }

            $existingRequest = StudentIdCardReplacementRequest::query()
                ->where('pending_card_id', $lockedCard->id)
                ->lockForUpdate()
                ->first();

            if ($existingRequest) {
                throw ValidationException::withMessages([
                    'reason' => 'يوجد طلب استبدال معلّق لهذه البطاقة بالفعل.',
                ]);
            }

            $replacementRequest = StudentIdCardReplacementRequest::create([
                'student_id' => $student->id,
                'student_id_card_id' => $lockedCard->id,
                'pending_card_id' => $lockedCard->id,
                'reason' => $validated['reason'],
                'details' => $validated['details'] ?? null,
                'status' => 'pending',
            ]);

            $this->auditService->logOrFail(
                'student_id_card_replacement_requested',
                $replacementRequest,
                [],
                [
                    'student_id' => $student->id,
                    'student_id_card_id' => $lockedCard->id,
                    'reason' => $validated['reason'],
                    'status' => 'pending',
                ],
                'Student submitted an ID card replacement request.'
            );
        });

        return redirect()
            ->route('student.id-card.index')
            ->with(
                'success',
                'تم إرسال طلب استبدال البطاقة بنجاح، وسيتم مراجعته.'
            );
    }

    public function index(Request $request): View
    {
        $student = $request->user()->student;

        abort_unless($student, 404);

        $replacementRequests = $student
            ->idCardReplacementRequests()
            ->with([
                'studentIdCard.semester',
                'approver',
                'newStudentIdCard.semester',
            ])
            ->latest()
            ->paginate(10);

        return view(
            'student.id-card.replacement-requests',
            compact('student', 'replacementRequests')
        );
    }
}
