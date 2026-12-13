<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Services\StudentIdCardService;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Omaralalwi\Gpdf\Gpdf;

class StudentIdCardController extends Controller
{
    public function __construct(
        private StudentIdCardService $cardService,
        private Gpdf $gpdf
    ) {
    }

    public function index(Request $request): View
    {
        $student = $request->user()->student;

        abort_unless($student, 404);

        $card = $student->idCards()
            ->with(['semester', 'student.program'])
            ->latest('issued_at')
            ->first();

        $status = $card ? $this->resolveStatus($card) : null;

        $statusLabels = [
            'active' => 'بطاقة فعالة',
            'expired' => 'بطاقة منتهية',
            'suspended' => 'بطاقة موقوفة',
        ];

        $statusLabel = $status
            ? $statusLabels[$status]
            : null;

        $qrCodeDataUri = $card
            ? $this->generateQrCode($card->token)
            : null;

        return view('student.id-card.index', compact(
            'student',
            'card',
            'status',
            'statusLabel',
            'qrCodeDataUri'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $student = $request->user()->student;

        abort_unless($student, 404);

        $activeSemesters = Semester::active()->get();

        if ($activeSemesters->count() !== 1) {
            throw ValidationException::withMessages([
                'semester' => 'يجب أن يكون هناك فصل دراسي نشط واحد فقط لإصدار البطاقة.',
            ]);
        }

        $semester = $activeSemesters->first();

        $this->cardService->issue($student, $semester);

        return redirect()
            ->route('student.id-card.index')
         ->with('success', 'تمت معالجة طلب البطاقة الجامعية بنجاح.');
    }

    public function download(Request $request)
    {
        $student = $request->user()->student;

        abort_unless($student, 404);

        $card = $student->idCards()
            ->with(['semester', 'student.program'])
            ->latest('issued_at')
            ->firstOrFail();

        abort_if(blank($student->photo), 404);

        $status = $this->resolveStatus($card);

        $statusLabels = [
            'active' => 'بطاقة فعالة',
            'expired' => 'بطاقة منتهية',
            'suspended' => 'بطاقة موقوفة',
        ];

        $qrCodeDataUri = $this->generateQrCode($card->token);

        $html = view('student.id-card.pdf', [
            'student' => $student,
            'card' => $card,
            'qrCodeDataUri' => $qrCodeDataUri,
            'statusLabel' => $statusLabels[$status],
        ])->render();

        $pdf = $this->gpdf->generate($html);

        abort_unless(
            is_string($pdf) && str_starts_with($pdf, '%PDF-'),
            500,
            'تعذر إنشاء ملف البطاقة الجامعية.'
        );

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="student-id-card.pdf"',
            'Content-Length' => (string) strlen($pdf),
        ]);
    }

    private function resolveStatus($card): string
    {
        return match (true) {
            $card->status === 'suspended' => 'suspended',

            $card->status === 'expired'
                || ($card->expires_at && $card->expires_at->isPast()) => 'expired',

            default => 'active',
        };
    }

    private function generateQrCode(string $token): string
    {
        $verificationUrl = route(
            'student-id-card.verify',
            ['token' => $token]
        );

        $qrCode = QrCode::create($verificationUrl)
            ->setSize(300)
            ->setMargin(10);

        return (new PngWriter())
            ->write($qrCode)
            ->getDataUri();
    }
}