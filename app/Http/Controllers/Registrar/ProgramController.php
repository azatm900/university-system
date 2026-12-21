<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Program;
use App\Models\Student;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        $programs = Program::withCount(['courses', 'students'])
            ->latest()
            ->paginate(15);

        return view('registrar.programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('registrar.programs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:programs,code',
            'name' => 'required|string|max:200',
            'name_en' => 'nullable|string|max:200',
            'degree_level' => 'required|in:diploma,bachelor,master,phd',
            'duration_years' => 'required|integer|min:1|max:10',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $program = Program::create($validated);

        AuditService::log(
            'program.created',
            $program,
            null,
            $program->toArray()
        );

        return redirect()
            ->route('registrar.programs.index')
            ->with('success', __('messages.created_successfully'));
    }

    public function show(Program $program): View
    {
        $program->loadCount(['courses', 'students']);

        return view('registrar.programs.show', compact('program'));
    }

    public function edit(Program $program): View
    {
        return view('registrar.programs.edit', compact('program'));
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:programs,code,' . $program->id,
            'name' => 'required|string|max:200',
            'name_en' => 'nullable|string|max:200',
            'degree_level' => 'required|in:diploma,bachelor,master,phd',
            'duration_years' => 'required|integer|min:1|max:10',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $oldValues = $program->toArray();

        $program->update($validated);

        AuditService::log(
            'program.updated',
            $program,
            $oldValues,
            $program->fresh()->toArray()
        );

        return redirect()
            ->route('registrar.programs.show', $program)
            ->with('success', __('messages.updated_successfully'));
    }

    public function destroy(Program $program): RedirectResponse
    {
        if ($program->students()->exists()) {
            return back()->with(
                'error',
                __('programs.cannot_delete_has_students')
            );
        }

        $oldValues = $program->toArray();

        $program->delete();

        AuditService::log(
            'program.deleted',
            $program,
            $oldValues,
            null
        );

        return redirect()
            ->route('registrar.programs.index')
            ->with('success', __('messages.deleted_successfully'));
    }

    public function forceDestroy(Request $request, int $program): RedirectResponse
    {
        if ($request->input('confirm') !== 'force') {
            return back()->with('error', __('messages.confirmation_required'));
        }

        $program = Program::withTrashed()->findOrFail($program);

        if ($program->students()->withTrashed()->exists()) {
            return back()->with(
                'error',
                __('programs.cannot_force_delete_has_students')
            );
        }

        $oldValues = $program->toArray();

        $trashedCoursesCount = Course::withTrashed()
            ->where('program_id', $program->id)
            ->count();

        $program->forceDelete();

        AuditService::log(
            'program.force_deleted',
            $program,
            $oldValues,
            [
                'force_deleted' => true,
                'trashed_courses_count' => $trashedCoursesCount,
            ]
        );

        return redirect()
            ->route('registrar.programs.index')
            ->with('success', __('messages.permanently_deleted_successfully'));
    }
}