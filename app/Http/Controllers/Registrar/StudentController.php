<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Batch;
use App\Models\Student;
use App\Services\AuditService;
use App\Services\FileNumberService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query()->with(['program', 'user']);

        $search = trim((string) $request->query('search', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('student_number', 'like', "%{$search}%")
                    ->orWhere('national_id', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $programId = (int) $request->query('program_id', 0);

        if ($programId > 0) {
            $query->where('program_id', $programId);
        }

        $status = trim((string) $request->query('status', ''));

        if ($status !== '' && in_array($status, \App\Enums\StudentStatus::values(), true)) {
            $query->where('status', $status);
        }

        $students = $query->latest()->paginate(20)->withQueryString();
        $programs = Program::orderBy('name')->get();

        return view('registrar.students.index', compact('students', 'programs'));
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
            ->orderBy('name')
            ->get();

        return view('registrar.students.create', compact('programs', 'batches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => $request->filled('email')
                ? Str::lower(trim((string) $request->input('email')))
                : $request->input('email'),
        ]);

        $validated = $request->validate([
            'program_id' => ['required', 'integer', 'exists:programs,id'],
            'batch_id' => [
                'required',
                'integer',
                Rule::exists('batches', 'id')
                    ->where('program_id', $request->input('program_id'))
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email'),
                Rule::unique('users', 'email'),
            ],
            'national_id' => ['nullable', 'string', 'max:30', 'unique:students,national_id'],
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
        ]);

        $program = Program::findOrFail($validated['program_id']);

        $validated['student_number'] = app(FileNumberService::class)->nextStudentNumber($program);
        $validated['enrollment_date'] = now()->toDateString();
        $validated['status'] = 'active';
        $validated['finance_status'] = 'pending';

        $student = Student::create($validated);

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

        return redirect()->route('registrar.students.index')
            ->with('success', 'تم إنشاء الطالب بنجاح. الرقم الجامعي: ' . $student->student_number);
    }

    public function show(Student $student)
    {
        $student->load(['program', 'user', 'registrations.course', 'invoices']);

        return view('registrar.students.show', compact('student'));
    }

    public function edit(Student $student): View
    {
        $programs = Program::where(function ($query) use ($student) {
            $query->where('is_active', true)
                ->orWhere('id', $student->program_id);
        })
            ->orderBy('name')
            ->get();

        $batches = Batch::where(function ($query) use ($student) {
            $query->where(function ($activeQuery) {
                $activeQuery->where('is_active', true)
                    ->whereNull('deleted_at')
                    ->whereHas('program', function ($programQuery) {
                        $programQuery->where('is_active', true);
                    });
            });

            if ($student->batch_id) {
                $query->orWhere('id', $student->batch_id);
            }
        })
            ->orderBy('name')
            ->get();

        return view('registrar.students.edit', compact('student', 'programs', 'batches'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $request->merge([
            'email' => $request->filled('email')
                ? Str::lower(trim((string) $request->input('email')))
                : $request->input('email'),
        ]);

        $userEmailRule = Rule::unique('users', 'email');

        if ($student->user_id) {
            $userEmailRule->ignore($student->user_id);
        }

        $validated = $request->validate([
            'program_id' => ['required', 'integer', 'exists:programs,id'],

            'batch_id' => [
                'nullable',
                'integer',
                Rule::exists('batches', 'id')
                    ->where('program_id', $request->input('program_id'))
                    ->whereNull('deleted_at'),
            ],

            'full_name' => ['required', 'string', 'max:255'],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student->id),
                $userEmailRule,
            ],

            'national_id' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('students', 'national_id')->ignore($student->id),
            ],

            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:male,female'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'enrollment_date' => ['required', 'date'],

            // Graduation project defense date
            'project_defended_at' => ['nullable', 'date', 'before_or_equal:today'],

            'status' => ['required', 'in:active,graduated,suspended,withdrawn'],

            // Family and contacts
            'next_of_kin_name' => ['nullable', 'string', 'max:255'],
            'next_of_kin_phone' => ['nullable', 'string', 'max:20'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'mother_phone' => ['nullable', 'string', 'max:20'],

            // Personal and residence
            'occupation' => ['nullable', 'string', 'max:255'],
            'appointment_date' => ['nullable', 'date'],
            'state' => ['nullable', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:255'],
            'block' => ['nullable', 'string', 'max:255'],

            // Previous certificate
            'certificate_type' => ['nullable', 'string', 'max:255'],
            'certificate_date' => ['nullable', 'date'],
            'certificate_score' => ['nullable', 'string', 'max:255'],
            'academic_notes' => ['nullable', 'string', 'max:5000'],

            // Financial information: actual database columns
            'registration_fee' => ['nullable', 'numeric', 'min:0'],
            'registration_fee_words' => ['nullable', 'string', 'max:255'],
            'tuition_fee' => ['nullable', 'numeric', 'min:0'],
            'tuition_fee_words' => ['nullable', 'string', 'max:255'],
            'registration_receipt_no' => ['nullable', 'string', 'max:255'],
            'tuition_receipt_no' => ['nullable', 'string', 'max:255'],
            'accountant_name' => ['nullable', 'string', 'max:255'],
            'registrar_name' => ['nullable', 'string', 'max:255'],

            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],

            'finance_status' => ['nullable', 'in:pending,paid,partial'],
        ]);

        // Keep the current email if the field is left empty.
        $email = $validated['email'] ?? null;
        unset($validated['email']);

        // Never allow the form to change the student's account or student number.
        unset($validated['user_id'], $validated['student_number']);

        $oldPhoto = $student->photo;
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')->store('students/photos', 'public');
            $validated['photo'] = $newPhoto;
        }

        $auditFields = [
            'program_id',
            'batch_id',
            'full_name',
            'email',
            'national_id',
            'date_of_birth',
            'gender',
            'phone',
            'address',
            'enrollment_date',
            'project_defended_at',
            'status',
            'next_of_kin_name',
            'next_of_kin_phone',
            'mother_name',
            'mother_phone',
            'occupation',
            'appointment_date',
            'state',
            'district',
            'block',
            'certificate_type',
            'certificate_date',
            'certificate_score',
            'academic_notes',
            'registration_fee',
            'registration_fee_words',
            'tuition_fee',
            'tuition_fee_words',
            'registration_receipt_no',
            'tuition_receipt_no',
            'accountant_name',
            'registrar_name',
            'photo',
            'finance_status',
        ];

        $old = $student->only($auditFields);

        if ($email !== null && $email !== '') {
            $old['email'] = $student->email;
        }

        try {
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
        } catch (Throwable $exception) {
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $exception;
        }

        // Delete the previous image only after the database update succeeds.
        if ($newPhoto && $oldPhoto && $oldPhoto !== $newPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        $student->refresh();

        $new = $student->only($auditFields);

        if ($email !== null && $email !== '') {
            $new['email'] = $student->email;
        }

        app(AuditService::class)->log(
            'updated',
            $student,
            $old,
            $new
        );

        return redirect()->route('registrar.students.show', $student)
            ->with('success', 'تم تحديث بيانات الطالب بنجاح.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $old = $student->only(['student_number', 'program_id', 'user_id']);
        $student->delete();

        app(AuditService::class)->log(
            'deleted',
            $student,
            $old,
            []
        );

        return redirect()->route('registrar.students.index')
            ->with('success', 'تم نقل الطالب إلى الأرشيف بنجاح.');
    }

    public function restore(int $id): RedirectResponse
    {
        $student = Student::withTrashed()->findOrFail($id);
        $student->restore();
        $student->update(['status' => 'active']);

        app(AuditService::class)->log(
            'restored',
            $student,
            ['deleted_at' => 'set'],
            ['status' => 'active']
        );

        return redirect()->route('registrar.students.index')
            ->with('success', 'تم استعادة الطالب بنجاح.');
    }

    public function forceDestroy(Request $request, int $id): RedirectResponse
    {
        if ($request->input('confirm') !== 'force') {
            return redirect()->route('registrar.students.index')
                ->with('error', 'يجب تأكيد الحذف النهائي بإضافة ?confirm=force إلى الرابط.');
        }

        $student = Student::withTrashed()->findOrFail($id);
        $old = $student->only(['student_number', 'program_id', 'user_id']);

        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }

        $student->forceDelete();

        app(AuditService::class)->log(
            'force_deleted',
            $student,
            $old,
            []
        );

        return redirect()->route('registrar.students.index')
            ->with('success', 'تم الحذف النهائي للطالب بنجاح.');
    }
}