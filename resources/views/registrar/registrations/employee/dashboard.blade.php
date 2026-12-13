
@extends('layouts.app')

@section('title', __('students.employee_dashboard.title'))

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                {{ __('students.employee_dashboard.title') }}
            </h1>
            <p class="mt-2 text-sm text-slate-700 dark:text-slate-300">
                {{ __('students.employee_dashboard.description') }}
            </p>
        </div>

        <a href="{{ route('registrar.employee.students.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
            <i class="bi bi-person-plus"></i>
            {{ __('students.employee_dashboard.add_student') }}
        </a>
    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                        {{ __('students.employee_dashboard.total_students') }}
                    </p>
                    <p class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">
                        {{ number_format($totalStudents) }}
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400">
                    <i class="bi bi-people text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                        {{ __('students.employee_dashboard.active_students') }}
                    </p>
                    <p class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">
                        {{ number_format($activeStudents) }}
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400">
                    <i class="bi bi-person-check text-2xl"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Recent Students --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">

        <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 dark:border-slate-700 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-slate-900 dark:text-white">
                    {{ __('students.employee_dashboard.recent_students') }}
                </h2>
                <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">
                    {{ __('students.employee_dashboard.recent_description') }}
                </p>
            </div>

            <a href="{{ route('registrar.employee.students.index') }}"
               class="inline-flex items-center justify-center rounded-lg bg-green-600 px-4 py-2 text-sm font-bold text-white transition hover:bg-green-700">
                {{ __('students.employee_dashboard.view_all') }}
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-start text-sm">
                <thead class="bg-slate-100 dark:bg-slate-900/70">
                    <tr class="text-slate-900 dark:text-slate-100">
                        <th class="px-5 py-4 font-bold">{{ __('students.fields.student_number') }}</th>
                        <th class="px-5 py-4 font-bold">{{ __('students.fields.name') }}</th>
                        <th class="px-5 py-4 font-bold">{{ __('students.fields.program') }}</th>
                        <th class="px-5 py-4 font-bold">{{ __('students.fields.enrollment_date') }}</th>
                        <th class="px-5 py-4 text-center font-bold">{{ __('students.employee_dashboard.action') }}</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($recentStudents as $student)
                        <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-700/40">
                            <td class="px-5 py-4 font-semibold text-slate-900 dark:text-white" dir="ltr">
                                {{ $student->student_number }}
                            </td>

                            <td class="px-5 py-4 font-medium text-slate-900 dark:text-white">
                                {{ $student->full_name }}
                            </td>

                            <td class="px-5 py-4 text-slate-800 dark:text-slate-200">
                                {{ $student->program?->name ?? __('students.show.program_not_specified') }}
                            </td>

                            <td class="px-5 py-4 text-slate-800 dark:text-slate-200" dir="ltr">
                                {{ $student->enrollment_date?->format(app()->getLocale() === 'ar' ? 'Y/m/d' : 'd M Y') ?? '—' }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('registrar.employee.students.show', $student) }}"
                                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-green-700">
                                    <i class="bi bi-eye"></i>
                                    {{ __('students.employee_dashboard.view_profile') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-700 dark:text-slate-300">
                                <i class="bi bi-folder2-open mb-3 block text-3xl text-slate-400"></i>
                                {{ __('students.employee_dashboard.no_students') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Quick Actions --}}
    <div class="flex flex-col gap-3 sm:flex-row">
        <a href="{{ route('registrar.employee.students.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-green-700">
            <i class="bi bi-person-plus"></i>
            {{ __('students.employee_dashboard.add_student') }}
        </a>

        <a href="{{ route('registrar.employee.students.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-green-600 bg-white px-5 py-3 text-sm font-bold text-green-700 transition hover:bg-green-50 dark:border-green-500 dark:bg-slate-800 dark:text-green-400 dark:hover:bg-green-950/30">
            <i class="bi bi-people"></i>
            {{ __('students.employee_dashboard.view_all') }}
        </a>
    </div>

</div>
@endsection
