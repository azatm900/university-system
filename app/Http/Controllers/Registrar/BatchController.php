<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Program;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BatchController extends Controller
{
    /**
     * عرض جميع الدفعات.
     */
    public function index(Request $request): View
    {
        $query = Batch::query()
            ->with('program')
            ->withCount('students');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('admission_year', 'like', "%{$search}%")
                    ->orWhereHas('program', function ($programQuery) use ($search) {
                        $programQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('program_id')) {
            $query->where('program_id', $request->integer('program_id'));
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $batches = $query
            ->orderByDesc('admission_year')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $programs = Program::orderBy('name')->get();

        return view('registrar.batches.index', compact('batches', 'programs'));
    }

    /**
     * نموذج إنشاء دفعة.
     */
    public function create(): View
    {
        $programs = Program::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('registrar.batches.create', compact('programs'));
    }

    /**
     * حفظ دفعة جديدة.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'program_id' => [
                'required',
                'integer',
                Rule::exists('programs', 'id')->where(
                    fn ($query) => $query->where('is_active', true)
                ),
            ],
            'name' => ['required', 'string', 'max:100'],
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('batches', 'code')
                    ->where('program_id', $request->input('program_id')),
            ],
            'admission_year' => ['required', 'integer', 'min:2000', 'max:2200'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'program_id.required' => 'يرجى اختيار البرنامج الأكاديمي.',
            'program_id.exists' => 'البرنامج المحدد غير موجود أو غير نشط.',
            'name.required' => 'يرجى إدخال اسم الدفعة.',
            'code.required' => 'يرجى إدخال رمز الدفعة.',
            'code.unique' => 'رمز الدفعة مستخدم مسبقاً في هذا البرنامج.',
            'admission_year.required' => 'يرجى تحديد سنة القبول.',
            'admission_year.min' => 'سنة القبول غير صحيحة.',
            'admission_year.max' => 'سنة القبول غير صحيحة.',
            'end_date.after_or_equal' => 'تاريخ نهاية الدفعة يجب أن يكون بعد تاريخ بدايتها.',
        ]);

        $validated['code'] = trim($validated['code']);
        $validated['name'] = trim($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        $batch = Batch::create($validated);

        app(AuditService::class)->log(
            'created',
            $batch,
            [],
            $batch->only([
                'program_id',
                'name',
                'code',
                'admission_year',
                'start_date',
                'end_date',
                'notes',
                'is_active',
            ])
        );

        return redirect()
            ->route('registrar.batches.index')
            ->with('success', 'تم إنشاء الدفعة بنجاح.');
    }

    /**
     * عرض تفاصيل الدفعة.
     */
    public function show(Batch $batch): View
    {
        $batch->load('program');

        $students = $batch->students()
            ->with('user')
            ->latest()
            ->paginate(20);

        return view('registrar.batches.show', compact('batch', 'students'));
    }

    /**
     * نموذج تعديل الدفعة.
     */
    public function edit(Batch $batch): View
    {
        $programs = Program::orderBy('name')->get();

        return view('registrar.batches.edit', compact('batch', 'programs'));
    }

    /**
     * تحديث بيانات الدفعة.
     */
    public function update(Request $request, Batch $batch): RedirectResponse
    {
        $validated = $request->validate([
            'program_id' => [
                'required',
                'integer',
                Rule::exists('programs', 'id'),
            ],
            'name' => ['required', 'string', 'max:100'],
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('batches', 'code')
                    ->where('program_id', $request->input('program_id'))
                    ->ignore($batch->id),
            ],
            'admission_year' => ['required', 'integer', 'min:2000', 'max:2200'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'program_id.required' => 'يرجى اختيار البرنامج الأكاديمي.',
            'program_id.exists' => 'البرنامج المحدد غير موجود.',
            'name.required' => 'يرجى إدخال اسم الدفعة.',
            'code.required' => 'يرجى إدخال رمز الدفعة.',
            'code.unique' => 'رمز الدفعة مستخدم مسبقاً في هذا البرنامج.',
            'admission_year.required' => 'يرجى تحديد سنة القبول.',
            'end_date.after_or_equal' => 'تاريخ نهاية الدفعة يجب أن يكون بعد تاريخ بدايتها.',
        ]);

        // منع تغيير البرنامج بعد ارتباط الدفعة بطلاب أو لوائح رسوم.
        if ((int) $validated['program_id'] !== (int) $batch->program_id) {
            $hasStudents = $batch->students()->exists();
            $hasFeeSchedules = $batch->feeSchedules()->exists();

            if ($hasStudents || $hasFeeSchedules) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->withErrors([
                        'program_id' => 'لا يمكن تغيير البرنامج لأن الدفعة مرتبطة بطلاب أو لوائح رسوم.',
                    ]);
            }
        }

        $old = $batch->only([
            'program_id',
            'name',
            'code',
            'admission_year',
            'start_date',
            'end_date',
            'notes',
            'is_active',
        ]);

        $validated['code'] = trim($validated['code']);
        $validated['name'] = trim($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        $batch->update($validated);

        app(AuditService::class)->log(
            'updated',
            $batch,
            $old,
            $batch->only(array_keys($old))
        );

        return redirect()
            ->route('registrar.batches.index')
            ->with('success', 'تم تحديث بيانات الدفعة بنجاح.');
    }

    /**
     * تفعيل أو إيقاف الدفعة.
     */
    public function toggleStatus(Batch $batch): RedirectResponse
    {
        $oldStatus = $batch->is_active;

        $batch->update([
            'is_active' => !$oldStatus,
        ]);

        app(AuditService::class)->log(
            'updated',
            $batch,
            ['is_active' => $oldStatus],
            ['is_active' => $batch->is_active]
        );

        return redirect()
            ->back()
            ->with(
                'success',
                $batch->is_active
                    ? 'تم تفعيل الدفعة بنجاح.'
                    : 'تم إيقاف الدفعة بنجاح.'
            );
    }
}
