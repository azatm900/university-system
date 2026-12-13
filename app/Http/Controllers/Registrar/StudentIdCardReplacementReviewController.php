<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\StudentIdCardReplacementRequest;
use App\Services\StudentIdCardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentIdCardReplacementReviewController extends Controller
{
    public function __construct(
        private StudentIdCardService $cardService
    ) {
    }

    /**
     * عرض طلبات استبدال البطاقات.
     */
    public function index(Request $request): View
    {
        $query = StudentIdCardReplacementRequest::query()
            ->with([
                'student.user',
                'student.program',
                'studentIdCard.semester',
                'approver',
                'newStudentIdCard.semester',
            ]);

        if ($request->filled('status') &&
            in_array($request->input('status'), [
                'pending',
                'approved',
                'rejected',
            ], true)) {
            $query->where('status', $request->input('status'));
        }

        $replacementRequests = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'registrar.id-card-replacements.index',
            compact('replacementRequests')
        );
    }

    /**
     * عرض تفاصيل طلب محدد.
     */
    public function show(
        StudentIdCardReplacementRequest $replacementRequest
    ): View {
        $replacementRequest->load([
            'student.user',
            'student.program',
            'student.batch',
            'studentIdCard.semester',
            'approver',
            'newStudentIdCard.semester',
        ]);

        return view(
            'registrar.id-card-replacements.show',
            compact('replacementRequest')
        );
    }

    /**
     * اعتماد أو رفض طلب الاستبدال.
     */
    public function review(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'request_id' => [
                'required',
                'integer',
                'exists:student_id_card_replacement_requests,id',
            ],
            'decision' => [
                'required',
                'in:approved,rejected',
            ],
            'review_notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $replacementRequest = StudentIdCardReplacementRequest::query()
            ->findOrFail($validated['request_id']);

        $this->cardService->reviewReplacementRequest(
            $replacementRequest,
            $request->user(),
            $validated['decision'],
            $validated['review_notes'] ?? null
        );

        $message = $validated['decision'] === 'approved'
            ? 'تم اعتماد الطلب وإصدار البطاقة البديلة بنجاح.'
            : 'تم رفض طلب استبدال البطاقة.';

        return redirect()
            ->route(
                'registrar.id-card-replacements.show',
                $replacementRequest
            )
            ->with('success', $message);
    }
}
