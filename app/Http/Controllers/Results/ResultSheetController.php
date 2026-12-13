<?php

namespace App\Http\Controllers\Results;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Program;
use App\Models\Registration;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResultSheetController extends Controller
{
    public function index(): View
    {
        $programs = Program::orderBy('name')
            ->get(['id', 'code', 'name']);

        $batches = Batch::orderBy('name')
            ->get(['id', 'program_id', 'name', 'code']);

        $semesters = Semester::orderByDesc('start_date')
            ->get(['id', 'code', 'name']);

        $levels = range(1, 8);

        return view('results.sheet.index', compact(
            'programs',
            'batches',
            'semesters',
            'levels'
        ));
    }

    public function sheet(Request $request): View
    {
        $validated = $request->validate([
            'program_id' => [
                'required',
                'integer',
                'exists:programs,id',
            ],
            'batch_id' => [
                'nullable',
                'integer',
                'exists:batches,id',
            ],
            'level' => [
                'required',
                'integer',
                'between:1,8',
            ],
            'semester_id' => [
                'required',
                'integer',
                'exists:semesters,id',
            ],
            'course_id' => [
                'nullable',
                'integer',
                'exists:courses,id',
            ],
            'course_status' => [
                'nullable',
                'in:all,active',
            ],
        ]);

        $program = Program::findOrFail($validated['program_id']);

        $semester = Semester::findOrFail($validated['semester_id']);

        $level = (int) $validated['level'];

        $batchId = $validated['batch_id'] ?? null;

        $courseId = $validated['course_id'] ?? null;

        $courseStatus = $validated['course_status'] ?? 'all';

        $batch = $batchId
            ? Batch::where('program_id', $program->id)
                ->findOrFail($batchId)
            : null;

        /*
         * مصدر كشف النتائج هو التسجيل الفعلي للطالب
         * في الفصل الدراسي المحدد، وليس رقم الفصل
         * الموجود ضمن الخطة الدراسية للمقرر.
         */
        $registrations = Registration::query()
            ->where('semester_id', $semester->id)
            ->when(
                $courseId,
                fn ($query) => $query->where('course_id', $courseId)
            )
            ->whereHas('student', function ($query) use (
                $program,
                $level,
                $batchId
            ) {
                $query->where('program_id', $program->id)
                    ->where('level', $level)
                    ->when(
                        $batchId,
                        fn ($studentQuery) => $studentQuery->where(
                            'batch_id',
                            $batchId
                        )
                    );
            })
            ->when(
                $courseStatus === 'active',
                fn ($query) => $query->whereHas(
                    'course',
                    fn ($courseQuery) => $courseQuery->where(
                        'is_active',
                        true
                    )
                )
            )
            ->with([
                'student:id,user_id,full_name,student_number,program_id,batch_id,level',
                'student.user:id,name',
                'course:id,code,name,program_id,level,semester_number,credit_hours,is_active',
                'result',
            ])
            ->orderBy('student_id')
            ->orderBy('course_id')
            ->get();

        // ترتيب الطلاب حسب الرقم الجامعي.
        $registrations = $registrations->sortBy(
            fn ($registration) => $registration->student?->student_number ?? ''
        );

        // تجميع تسجيلات كل طالب معاً.
        $students = $registrations
            ->groupBy('student_id')
            ->map(function ($rows) {
                return [
                    'student' => $rows->first()->student,
                    'rows' => $rows,
                ];
            })
            ->values();

        $course = $courseId
            ? Course::findOrFail($courseId)
            : null;

        return view('results.sheet.print', compact(
            'program',
            'batch',
            'semester',
            'level',
            'course',
            'courseStatus',
            'students'
        ));
    }
}
