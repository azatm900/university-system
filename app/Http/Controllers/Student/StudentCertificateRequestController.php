<?php

namespace App\Http\Controllers\Student;

use App\Enums\StudentStatus;
use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Models\Student;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class StudentCertificateRequestController extends Controller
{
    private const TYPES = [
        'graduation_certificate' => 'شهادة التخرج',
        'enrollment_letter' => 'إفادة قيد دراسي',
        'graduation_letter' => 'إفادة تخرج',
        'transcript' => 'كشف الدرجات',
        'success_letter' => 'إفادة نجاح',
    ];

    public function index(Request $request): View
    {
        $student = $this->studentFor($request);

        $requests = $student->certificateRequests()
            ->latest()
            ->paginate(15);

        $types = self::TYPES;

        return view(
            'student.certificates.index',
            compact('student', 'requests', 'types')
        );
    }

    public function create(Request $request): View
    {
        $student = $this->studentFor($request);

        $types = $this->eligibleTypes($student);

        return view(
            'student.certificates.create',
            compact('student', 'types')
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $student = $this->studentFor($request);

        $validated = $request->validate([
            'certificate_type' => [
                'required',
                Rule::in(array_keys($this->eligibleTypes($student))),
            ],

            'certificate_language' => [
                'required',
                Rule::in(['ar', 'en', 'both']),
            ],

            'quantity_ar' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],

            'quantity_en' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],

            'english_first_name' => [
                'required_if:certificate_language,en,both',
                'nullable',
                'string',
                'max:100',
                'regex:/^[a-zA-Z\s\'-]+$/',
            ],

            'english_second_name' => [
                'required_if:certificate_language,en,both',
                'nullable',
                'string',
                'max:100',
                'regex:/^[a-zA-Z\s\'-]+$/',
            ],

            'english_third_name' => [
                'required_if:certificate_language,en,both',
                'nullable',
                'string',
                'max:100',
                'regex:/^[a-zA-Z\s\'-]+$/',
            ],

            'english_fourth_name' => [
                'required_if:certificate_language,en,both',
                'nullable',
                'string',
                'max:100',
                'regex:/^[a-zA-Z\s\'-]+$/',
            ],

            'graduation_certificate_type' => [
                'required_if:certificate_type,graduation_certificate',
                'nullable',
                Rule::in(['completion', 'details']),
            ],

            'payment_notice' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],

            'identity_document' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],

            'student_notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'certificate_language.required' => 'يرجى تحديد لغة الشهادة.',
            'certificate_language.in' => 'اختيار لغة الشهادة غير صحيح.',

            'english_first_name.required_if' => 'يرجى إدخال الاسم الأول باللغة الإنجليزية.',
            'english_second_name.required_if' => 'يرجى إدخال الاسم الثاني باللغة الإنجليزية.',
            'english_third_name.required_if' => 'يرجى إدخال الاسم الثالث باللغة الإنجليزية.',
            'english_fourth_name.required_if' => 'يرجى إدخال الاسم الرابع باللغة الإنجليزية.',

            'english_first_name.regex' => 'الاسم الأول يجب أن يكتب بالأحرف الإنجليزية.',
            'english_second_name.regex' => 'الاسم الثاني يجب أن يكتب بالأحرف الإنجليزية.',
            'english_third_name.regex' => 'الاسم الثالث يجب أن يكتب بالأحرف الإنجليزية.',
            'english_fourth_name.regex' => 'الاسم الرابع يجب أن يكتب بالأحرف الإنجليزية.',

            'graduation_certificate_type.required_if' => 'يرجى تحديد نوع شهادة التخرج.',
            'graduation_certificate_type.in' => 'نوع شهادة التخرج غير صحيح.',
        ]);

        $quantityAr = in_array($validated['certificate_language'], ['ar', 'both'], true)
            ? (int) ($validated['quantity_ar'] ?? 0)
            : 0;

        $quantityEn = in_array($validated['certificate_language'], ['en', 'both'], true)
            ? (int) ($validated['quantity_en'] ?? 0)
            : 0;

        if (
            (in_array($validated['certificate_language'], ['ar', 'both'], true) && $quantityAr < 1) ||
            (in_array($validated['certificate_language'], ['en', 'both'], true) && $quantityEn < 1)
        ) {
            throw ValidationException::withMessages([
                'quantity_ar' => 'يجب إدخال عدد نسخة واحدة على الأقل لكل لغة تم اختيارها.',
            ]);
        }

        $paths = [];

        try {
            $certificateRequest = DB::transaction(function () use (
                $request,
                $student,
                $validated,
                $quantityAr,
                $quantityEn,
                &$paths
            ) {
                $student = Student::query()
                    ->lockForUpdate()
                    ->findOrFail($student->id);

                if (! array_key_exists(
                    $validated['certificate_type'],
                    $this->eligibleTypes($student)
                )) {
                    throw ValidationException::withMessages([
                        'certificate_type' => 'هذا النوع غير متاح لحالتك الأكاديمية.',
                    ]);
                }

                $paymentPath = $request->file('payment_notice')
                    ->store('certificate-requests/payments', 'local');

                if (! $paymentPath) {
                    throw new \RuntimeException('تعذر حفظ إشعار الدفع.');
                }

                $paths[] = $paymentPath;

                $identityPath = $request->file('identity_document')
                    ->store('certificate-requests/identity', 'local');

                if (! $identityPath) {
                    throw new \RuntimeException('تعذر حفظ مستند الهوية.');
                }

                $paths[] = $identityPath;

                $isGraduationCertificate =
                    $validated['certificate_type'] === 'graduation_certificate';

                $certificateRequest = $student->certificateRequests()->create([
                    'certificate_type' => $validated['certificate_type'],
                    'certificate_language' => $validated['certificate_language'],

                    'quantity_ar' => $quantityAr,
                    'quantity_en' => $quantityEn,

                    'english_first_name' => $validated['english_first_name'] ?? null,
                    'english_second_name' => $validated['english_second_name'] ?? null,
                    'english_third_name' => $validated['english_third_name'] ?? null,
                    'english_fourth_name' => $validated['english_fourth_name'] ?? null,

                    'graduation_certificate_type' => $isGraduationCertificate
                        ? $validated['graduation_certificate_type']
                        : null,

                    'payment_notice_path' => $paymentPath,
                    'identity_document_path' => $identityPath,
                    'student_notes' => $validated['student_notes'] ?? null,
                    'status' => 'pending',
                ]);

                app(AuditService::class)->logOrFail(
                    'created',
                    $certificateRequest,
                    [],
                    [
                        'student_id' => $student->id,
                        'certificate_type' => $validated['certificate_type'],
                        'certificate_language' => $validated['certificate_language'],
                        'quantity_ar' => $quantityAr,
                        'quantity_en' => $quantityEn,
                        'english_first_name' => $validated['english_first_name'] ?? null,
                        'english_second_name' => $validated['english_second_name'] ?? null,
                        'english_third_name' => $validated['english_third_name'] ?? null,
                        'english_fourth_name' => $validated['english_fourth_name'] ?? null,
                        'graduation_certificate_type' => $isGraduationCertificate
                            ? $validated['graduation_certificate_type']
                            : null,
                        'status' => 'pending',
                    ]
                );

                return $certificateRequest;
            });
        } catch (Throwable $e) {
            if ($paths !== []) {
                Storage::disk('local')->delete($paths);
            }

            throw $e;
        }

        return redirect()
            ->route('student.certificates.index')
            ->with('success', 'تم تقديم طلب الشهادة بنجاح.');
    }

    private function studentFor(Request $request): Student
    {
        $student = $request->user()?->student;

        abort_unless($student, 404);

        return $student;
    }

    private function eligibleTypes(Student $student): array
    {
        if (! in_array($student->status, [
            StudentStatus::Active,
            StudentStatus::Graduated,
        ], true)) {
            return [];
        }

        $types = [];

        if ($student->status === StudentStatus::Active) {
            $types['enrollment_letter'] = self::TYPES['enrollment_letter'];
        }

        if ($student->status === StudentStatus::Graduated) {
            $types['graduation_certificate'] = self::TYPES['graduation_certificate'];
            $types['graduation_letter'] = self::TYPES['graduation_letter'];
        }

        $types['transcript'] = self::TYPES['transcript'];

        $hasPassedResults = Result::query()
            ->forStudent($student->id)
            ->passed()
            ->published()
            ->exists();

        if ($hasPassedResults) {
            $types['success_letter'] = self::TYPES['success_letter'];
        }

        return $types;
    }
}
