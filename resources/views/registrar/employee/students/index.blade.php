
@extends('layouts.app')

@section('title', __('students.title'))

@section('content')
@php
    $statusValue = fn ($status) => $status instanceof \BackedEnum
        ? $status->value
        : $status;

    $statusLabels = [
        'active' => __('students.statuses.active'),
        'graduated' => __('students.statuses.graduated'),
        'suspended' => __('students.statuses.suspended'),
        'withdrawn' => __('students.statuses.withdrawn'),
    ];
@endphp

<div class="space-y-6 animate-fade-in">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <div class="mb-2 flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300">
                <i class="bi bi-mortarboard-fill text-green-600 dark:text-green-400"></i>
                <span>{{ __('students.title') }}</span>
                <i class="bi bi-chevron-left text-xs rtl:inline hidden"></i>
                <i class="bi bi-chevron-right text-xs ltr:inline hidden"></i>
                <span>{{ __('students.subtitle') }}</span>
            </div>

            <h1 class="text-2xl font-extrabold tracking-tight text-black dark:text-white md:text-3xl">
                {{ __('students.title') }}
            </h1>

            <p class="mt-2 text-sm leading-6 text-slate-700 dark:text-slate-300">
                {{ __('students.subtitle') }}
            </p>
        </div>

        <a href="{{ route('registrar.employee.students.create') }}"
           class="inline-flex min-h-12 shrink-0 items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-green-700 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-green-500/30">
            <i class="bi bi-person-plus-fill text-base"></i>
            <span>{{ __('students.actions.create') }}</span>
        </a>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

        <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-slate-700 dark:bg-slate-800 sm:p-6">
            <div class="absolute -end-8 -top-8 h-32 w-32 rounded-full bg-green-500/5"></div>

            <div class="relative flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-bold text-slate-800 dark:text-slate-200">
                        {{ __('students.stats.total_students') }}
                    </p>

                    <p class="mt-3 text-3xl font-extrabold tabular-nums text-black dark:text-white">
                        {{ number_format($students->total()) }}
                    </p>

                    <p class="mt-2 text-xs font-medium text-slate-700 dark:text-slate-300">
                        {{ __('students.stats.matching_records') }}
                    </p>
                </div>

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-50 text-2xl text-green-700 dark:bg-green-500/10 dark:text-green-400">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800 sm:p-6">
            <div class="flex items-start gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-50 text-xl text-green-700 dark:bg-green-500/10 dark:text-green-400">
                    <i class="bi bi-info-circle-fill"></i>
                </div>

                <div class="min-w-0">
                    <h2 class="font-bold text-black dark:text-white">
                        {{ __('students.stats.employee_title') }}
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-slate-800 dark:text-slate-300">
                        {{ __('students.stats.employee_description') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-800 sm:p-6">
        <form method="GET" action="{{ route('registrar.employee.students.index') }}">
            <label for="search" class="mb-3 block text-sm font-bold text-black dark:text-white">
                <i class="bi bi-search me-1 text-green-600 dark:text-green-400"></i>
                {{ __('students.filters.search') }}
            </label>

            <div class="flex flex-col gap-3 lg:flex-row">
                <div class="relative min-w-0 flex-1">
                    <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-4 text-slate-500 dark:text-slate-400">
                        <i class="bi bi-search"></i>
                    </div>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        value="{{ request('search') }}"
                        placeholder="{{ __('students.filters.search_placeholder') }}"
                        class="w-full rounded-xl border border-slate-300 bg-white py-3 ps-11 pe-4 text-sm font-medium text-black outline-none transition placeholder:text-slate-500 focus:border-green-600 focus:ring-4 focus:ring-green-500/10 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:placeholder:text-slate-400 dark:focus:border-green-400"
                    >
                </div>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <button type="submit"
                            class="inline-flex min-h-12 flex-1 items-center justify-center gap-2 rounded-xl bg-green-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-green-700 focus:outline-none focus:ring-4 focus:ring-green-500/30">
                        <i class="bi bi-search"></i>
                        {{ __('students.filters.apply') }}
                    </button>

                    <a href="{{ route('registrar.employee.students.index') }}"
                       class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-green-700 focus:outline-none focus:ring-4 focus:ring-green-500/30">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        {{ __('students.filters.reset') }}
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">

        <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-5 dark:border-slate-700 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h2 class="font-extrabold text-black dark:text-white">
                    {{ __('students.list.title') }}
                </h2>

                <p class="mt-1 text-xs font-medium text-slate-700 dark:text-slate-300">
                    {{ __('students.list.description') }}
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-green-50 px-4 py-2 text-xs font-bold text-green-800 dark:bg-green-500/10 dark:text-green-300">
                <i class="bi bi-people-fill"></i>
                {{ number_format($students->total()) }}
                {{ __('students.list.student_count') }}
            </span>
        </div>

        @if($students->count())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px] text-start">
                    <thead>
                        <tr class="bg-slate-100 text-xs font-extrabold text-black dark:bg-slate-900 dark:text-white">
                            <th class="px-6 py-4">{{ __('students.fields.student_number') }}</th>
                            <th class="px-6 py-4">{{ __('students.list.student_info') }}</th>
                            <th class="px-6 py-4">{{ __('students.fields.program') }}</th>
                            <th class="px-6 py-4">الدفعة الدراسية</th>
                            <th class="px-6 py-4">{{ __('students.fields.enrollment_date') }}</th>
                            <th class="px-6 py-4">{{ __('students.fields.status') }}</th>
                            <th class="px-6 py-4 text-center">{{ __('students.fields.actions') }}</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @foreach($students as $student)
                            @php
                                $status = $statusValue($student->status);
                                $statusLabel = $statusLabels[$status] ?? $status;
                            @endphp

                            <tr class="transition hover:bg-green-50/60 dark:hover:bg-slate-700/40">
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="font-extrabold text-green-700 dark:text-green-400">
                                        {{ $student->student_number }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-green-100 text-base font-extrabold text-green-800 dark:bg-green-500/10 dark:text-green-300">
                                            {{ mb_substr($student->full_name ?? '—', 0, 1) }}
                                        </div>

                                        <div class="min-w-0">
                                            <p class="truncate font-bold text-black dark:text-white">
                                                {{ $student->full_name }}
                                            </p>

                                            <p class="mt-1 flex items-center gap-1.5 text-xs font-medium text-slate-700 dark:text-slate-300">
                                                <i class="bi bi-envelope"></i>
                                                <span>{{ $student->email ?: __('students.fields.no_email') }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="text-sm font-semibold text-slate-900 dark:text-slate-200">
                                        {{ $student->program?->name ?? __('students.fields.not_specified') }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    @if($student->batch)
                                        <div class="flex flex-col gap-1">
                                            <span class="text-sm font-bold text-slate-900 dark:text-white">
                                                {{ $student->batch->name }}
                                            </span>
                                            <span class="text-xs font-semibold text-slate-600 dark:text-slate-400">
                                                {{ $student->batch->admission_year }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                            —
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="text-sm font-medium text-slate-800 dark:text-slate-300">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ $student->enrollment_date?->format('Y-m-d') ?? '—' }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    @if($status === 'active')
                                        <span class="inline-flex items-center gap-2 rounded-full bg-green-100 px-3 py-1.5 text-xs font-bold text-green-800 dark:bg-green-500/10 dark:text-green-300">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-600"></span>
                                            {{ $statusLabel }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 rounded-full bg-slate-200 px-3 py-1.5 text-xs font-bold text-slate-800 dark:bg-slate-700 dark:text-slate-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-slate-500"></span>
                                            {{ $statusLabel ?: __('students.fields.not_specified') }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('registrar.employee.students.show', $student) }}"
                                           title="{{ __('students.actions.view') }}"
                                           aria-label="{{ __('students.actions.view') }}"
                                           class="inline-flex min-h-10 min-w-10 items-center justify-center gap-2 rounded-lg bg-green-600 px-3 py-2 text-sm font-bold text-white transition hover:bg-green-700 focus:outline-none focus:ring-4 focus:ring-green-500/30">
                                            <i class="bi bi-eye"></i>
                                            <span>{{ __('students.actions.view') }}</span>
                                        </a>

                                        <a href="{{ route('registrar.employee.students.edit', $student) }}"
                                           title="{{ __('students.actions.edit') }}"
                                           aria-label="{{ __('students.actions.edit') }}"
                                           class="inline-flex min-h-10 min-w-10 items-center justify-center gap-2 rounded-lg bg-green-600 px-3 py-2 text-sm font-bold text-white transition hover:bg-green-700 focus:outline-none focus:ring-4 focus:ring-green-500/30">
                                            <i class="bi bi-pencil-square"></i>
                                            <span>{{ __('students.actions.edit') }}</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-5 py-16 text-center sm:px-6">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-green-50 text-3xl text-green-700 dark:bg-green-500/10 dark:text-green-400">
                    <i class="bi bi-people"></i>
                </div>

                <h3 class="mt-5 font-extrabold text-black dark:text-white">
                    {{ __('students.empty.title') }}
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm font-medium leading-6 text-slate-700 dark:text-slate-300">
                    {{ __('students.empty.description') }}
                </p>

                <a href="{{ route('registrar.employee.students.create') }}"
                   class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-green-700 focus:outline-none focus:ring-4 focus:ring-green-500/30">
                    <i class="bi bi-person-plus-fill"></i>
                    {{ __('students.actions.create') }}
                </a>
            </div>
        @endif

        @if($students->hasPages())
            <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-700 sm:px-6">
                {{ $students->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
