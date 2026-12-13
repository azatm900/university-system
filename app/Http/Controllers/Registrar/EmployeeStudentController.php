<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Program;
use App\Models\Student;
use App\Services\AuditService;
use App\Services\FileNumberService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Database\QueryException;

class EmployeeStudentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Student::query()->with([
            'program',
            'batch',
            'user',
        ]);

        $search = trim((string) $request->query('search', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('student_number', 'like', "%{$search}%")
                    ->orWhere('national_id', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) =>
                        $uq->where('name', 'like', "%{$search}%")
                    );
            });
        }

        $programId = (int) $request->query('program_id', 0);

        if ($programId > 0) {
            $query->where('program_id', $programId);
        }

        $students = $query->latest()->paginate(20)->withQueryString();

        return view('registrar.employee.students.index', compact('students'));
    }

    public function create(): View
    {
        $programs = Program::where('is_active', true)
            ->orderBy('name')
            ->get();

        $batches = Batch::where('is_active', true)
            ->whereHas('program', function ($query) {
                $query->where('is_active', true);
            })
            ->orderByDesc('admission_year')
            ->orderBy('name')
            ->get();

        return view(
            'registrar.employee.students.create',
            compact('programs', 'batches')
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => $request->filled('email')
                ? Str::lower(trim((string) $request->input('email')))
                : $request->input('email'),
        ]);

        $validated = $request->validate([
            'program_id' => [
                'required',
                'integer',
                Rule::exists('programs', 'id')
                    ->where('is_active', true),
            ],

            'batch_id' => [
                'required',
                'integer',
                Rule::exists('batches', 'id')->where(
                    fn ($query) => $query
                        ->where('program_id', $request->input('program_id'))
                        ->where('is_active', true)
                ),
            ],

            'full_name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email'),
                Rule::unique('users', 'email'),
            ],

            'national_id' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('students', 'national_id'),
            ],

            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:male,female'],
            'phone' => ['required', 'string', 'max:20'],

            'next_of_kin_name' => ['nullable', 'string', 'max:255'],
            'next_of_kin_phone' => ['nullable', 'string', 'max:20'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'mother_phone' => ['nullable', 'string', 'max:20'],

            'address' => ['nullable', 'string', 'max:500'],
            'state' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'block' => ['nullable', 'string', 'max:100'],

            'certificate_score' => ['nullable', 'string', 'max:50'],
        ], [
            'batch_id.required' => 'يرجى اختيار الدفعة الدراسية.',
            'batch_id.exists' => 'الدفعة المختارة غير نشطة أو لا تتبع البرنامج المحدد.',
        ]);

        $program = Program::where('is_active', true)
            ->findOrFail($validated['program_id']);

        $student = DB::transaction(function () use ($validated, $program) {
            $validated['student_number'] = $this->generateUniqueStudentNumber($program);

            $validated['enrollment_date'] = now()->toDateString();
            $validated['status'] = 'active';
            $validated['finance_status'] = 'pending';

            return Student::create($validated);
        }, 3);

        app(AuditService::class)->log(
            'created',
            $student,
            [],
            $student->only([
                'student_number',
                'program_id',
                'batch_id',
                'status',
                'finance_status',
                'full_name',
                'phone',
            ])
        );

        return redirect()
            ->route('registrar.employee.students.index')
            ->with(
                'success',
                'تم تسجيل الطالب بنجاح. الرقم الجامعي: ' . $student->student_number
            );
    }

    /**
     * توليد رقم جامعي غير مستخدم.
     */
    private function generateUniqueStudentNumber(Program $program): string
    {
        $numberService = app(FileNumberService::class);

        for ($attempt = 0; $attempt < 20; $attempt++) {
            $studentNumber = (string) $numberService->nextStudentNumber($program);

            $exists = Student::withTrashed()
                ->where('student_number', $studentNumber)
                ->exists();

            if (! $exists) {
                return $studentNumber;
            }
        }

        throw new \RuntimeException(
            'تعذر توليد رقم جامعي جديد غير مستخدم. يرجى مراجعة خدمة ترقيم الطلاب.'
        );
    }

    public function show(Student $student): View
    {
        $student->load([
            'program',
            'batch',
            'user',
            'registrations.course',
            'registrations.semester',
        ]);

        return view('registrar.employee.students.show', compact('student'));
    }

    public function edit(Student $student): View
    {
        return view('registrar.employee.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $request->merge([
            'email' => $request->filled('email')
                ? Str::lower(trim((string) $request->input('email')))
                : $request->input('email'),
        ]);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student->id),
                Rule::unique('users', 'email')->ignore($student->user_id),
            ],

            'national_id' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('students', 'national_id')->ignore($student->id),
            ],

            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:male,female'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],

            'next_of_kin_name' => ['nullable', 'string', 'max:255'],
            'next_of_kin_phone' => ['nullable', 'string', 'max:20'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'mother_phone' => ['nullable', 'string', 'max:20'],

            'state' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'block' => ['nullable', 'string', 'max:100'],
            'occupation' => ['nullable', 'string', 'max:100'],
            'appointment_date' => ['nullable', 'date'],
            'certificate_type' => ['nullable', 'string', 'max:50'],
            'certificate_date' => ['nullable', 'date'],
            'certificate_score' => ['nullable', 'string', 'max:50'],
            'academic_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $email = $validated['email'] ?? null;
        unset($validated['email']);

        $fields = [
            'full_name',
            'national_id',
            'phone',
            'state',
            'district',
            'block',
        ];

        $old = $student->only($fields);

        DB::transaction(function () use ($student, $validated, $email) {
            $student->update($validated);

            if ($email !== null && $email !== '') {
                $student->email = $email;
                $student->save();

                $student->user?->update([
                    'email' => $email,
                ]);
            }
        });

        app(AuditService::class)->log(
            'updated',
            $student,
            $old,
            $student->only($fields)
        );

        return redirect()
            ->route('registrar.employee.students.show', $student)
            ->with('success', 'تم تحديث بيانات الطالب بنجاح.');
    }
}
