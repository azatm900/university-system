<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SemesterController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService
    ) {
    }

    public function index(): View
    {
        $semesters = Semester::query()
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('admin.semesters.index', compact('semesters'));
    }

    public function create(): View
    {
        return view('admin.semesters.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                'unique:semesters,code',
            ],
            'name' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'registration_start' => ['nullable', 'date'],
            'registration_end' => [
                'nullable',
                'date',
                'after_or_equal:registration_start',
            ],
        ]);

        $validated['is_active'] = false;

        DB::transaction(function () use ($validated) {
            $semester = Semester::create($validated);

            $this->auditService->logOrFail(
                'semester.created',
                $semester,
                [],
                $semester->getAttributes(),
                'تم إنشاء فصل دراسي جديد'
            );
        });

        return redirect()
            ->route('admin.semesters.index')
            ->with('success', 'تم إنشاء الفصل الدراسي بنجاح.');
    }

    public function edit(Semester $semester): View
    {
        return view('admin.semesters.edit', compact('semester'));
    }

    public function update(Request $request, Semester $semester): RedirectResponse
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('semesters', 'code')->ignore($semester->id),
            ],
            'name' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'registration_start' => ['nullable', 'date'],
            'registration_end' => [
                'nullable',
                'date',
                'after_or_equal:registration_start',
            ],
        ]);

        DB::transaction(function () use ($semester, $validated) {
            $lockedSemester = Semester::query()
                ->lockForUpdate()
                ->findOrFail($semester->id);

            $oldValues = $lockedSemester->getAttributes();

            $lockedSemester->update($validated);

            $this->auditService->logOrFail(
                'semester.updated',
                $lockedSemester,
                $oldValues,
                $lockedSemester->getAttributes(),
                'تم تعديل بيانات الفصل الدراسي'
            );
        });

        return redirect()
            ->route('admin.semesters.index')
            ->with('success', 'تم تحديث بيانات الفصل الدراسي بنجاح.');
    }

    public function activate(Semester $semester): RedirectResponse
    {
        DB::transaction(function () use ($semester) {
            // قفل سجلات الفصول لمنع تفعيل أكثر من فصل في الوقت نفسه.
            $semesters = Semester::query()
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $target = $semesters->firstWhere('id', $semester->id);

            if (!$target) {
                abort(404);
            }

            if ($target->is_active) {
                return;
            }

            $previousActive = $semesters->firstWhere('is_active', true);

            if ($previousActive) {
                $oldValues = $previousActive->getAttributes();

                $previousActive->update(['is_active' => false]);

                $this->auditService->logOrFail(
                    'semester.deactivated',
                    $previousActive,
                    $oldValues,
                    $previousActive->getAttributes(),
                    'تم إلغاء تفعيل الفصل الدراسي بسبب تفعيل فصل آخر'
                );
            }

            $oldValues = $target->getAttributes();

            $target->update(['is_active' => true]);

            $this->auditService->logOrFail(
                'semester.activated',
                $target,
                $oldValues,
                $target->getAttributes(),
                'تم تفعيل الفصل الدراسي'
            );
        });

        return redirect()
            ->route('admin.semesters.index')
            ->with('success', 'تم تفعيل الفصل الدراسي بنجاح.');
    }
}
