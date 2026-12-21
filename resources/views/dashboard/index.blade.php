@extends('layouts.app')
@section('title', __('dashboard.title'))

@section('content')

@php
    $role = $role ?? (auth()->user()?->role?->value ?? 'guest');

    $studentDashboard = $studentDashboard ?? [];
    $sd = is_array($studentDashboard) ? $studentDashboard : [];
    $student = $sd['student'] ?? null;

    $degreeLevel = $student?->program?->degree_level;
    $degreeLevel = $degreeLevel instanceof \BackedEnum
        ? $degreeLevel->value
        : (string) $degreeLevel;

    $degreeLabel = match ($degreeLevel) {
        'diploma' => app()->getLocale() === 'ar' ? 'دبلوم' : 'Diploma',
        'bachelor' => app()->getLocale() === 'ar' ? 'بكالوريوس' : 'Bachelor',
        'master' => app()->getLocale() === 'ar' ? 'ماجستير' : 'Master',
        'phd' => app()->getLocale() === 'ar' ? 'دكتوراه' : 'PhD',
        default => __('student_dashboard.not_available'),
    };

    $studentStatus = $student?->status;
    $studentStatus = $studentStatus instanceof \BackedEnum
        ? $studentStatus->value
        : (string) $studentStatus;
@endphp

<style>
    /* =========================================================
       SHARK TECHNOLOGY — Dashboard UI
       Scoped styles: dashboard only
       ========================================================= */

    .dashboard-page {
        --dash-radius: 14px;
        --dash-radius-sm: 10px;
        --dash-border: var(--border);
        --dash-muted: var(--text-muted);
        width: 100%;
        min-width: 0;
        color: var(--text);
    }

    .dashboard-page *,
    .dashboard-page *::before,
    .dashboard-page *::after {
        box-sizing: border-box;
    }

    .dashboard-page .dashboard-welcome {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.75rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px solid var(--dash-border);
    }

    .dashboard-page .dashboard-welcome h1 {
        margin: 0;
        font-size: clamp(1.35rem, 2vw, 1.75rem);
        line-height: 1.35;
        font-weight: 750;
        letter-spacing: -.035em;
    }

    .dashboard-page .dashboard-welcome p {
        margin-top: .4rem;
        font-size: .875rem;
        line-height: 1.7;
        color: var(--dash-muted);
    }

    .dashboard-page .card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--dash-border);
        border-radius: var(--dash-radius);
        box-shadow: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .dashboard-page .card:hover {
        box-shadow: 0 5px 18px rgba(15, 23, 42, .045);
    }

    .dashboard-page .card > .px-5.py-3 {
        min-height: 58px;
        padding: 1rem 1.35rem;
        border-bottom: 1px solid var(--dash-border);
    }

    .dashboard-page .card > .px-5.py-3 h3 {
        font-size: .9rem;
        font-weight: 700;
        letter-spacing: -.01em;
    }

    .dashboard-page .card > .p-5 {
        padding: 1.35rem;
    }

    .dashboard-page .stat-card {
        display: block;
        min-width: 0;
        padding: 1.3rem;
        overflow: hidden;
        border: 1px solid var(--dash-border);
        border-radius: var(--dash-radius);
        background: var(--surface);
        box-shadow: none;
        transform: none;
        transition:
            transform .2s ease,
            border-color .2s ease,
            box-shadow .2s ease;
    }

    .dashboard-page .stat-card::before {
        display: none;
    }

    .dashboard-page .stat-card:hover {
        transform: translateY(-2px);
        border-color: var(--color-brand-400);
        box-shadow: 0 7px 20px rgba(15, 23, 42, .055);
    }

    .dashboard-page .stat-icon {
        width: 2.65rem;
        height: 2.65rem;
        border-radius: 10px;
    }

    .dashboard-page .stat-card > p:first-of-type {
        margin: .1rem 0 0;
        font-size: clamp(1.35rem, 2vw, 1.8rem);
        line-height: 1.3;
        font-weight: 750;
        letter-spacing: -.035em;
        font-variant-numeric: tabular-nums;
    }

    .dashboard-page .stat-card > p:last-of-type {
        margin-top: .4rem;
        font-size: .78rem;
        line-height: 1.5;
        color: var(--dash-muted);
    }

    .dashboard-page .rounded-xl.border {
        min-width: 0;
        border-radius: var(--dash-radius-sm);
        background: var(--surface);
        transition: border-color .18s ease;
    }

    .dashboard-page .rounded-xl.border:hover {
        border-color: var(--color-brand-400) !important;
    }

    .dashboard-page .rounded-xl.border h3 {
        line-height: 1.5;
    }

    .dashboard-page .text-xs.text-muted {
        line-height: 1.6;
    }

    .dashboard-page .dashboard-profile-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.35rem 1.5rem;
    }

    .dashboard-page .dashboard-profile-grid > div {
        min-width: 0;
    }

    .dashboard-page .dashboard-profile-grid p:last-child {
        overflow-wrap: anywhere;
    }

    .dashboard-page .overflow-x-auto {
        max-width: 100%;
        overflow-x: auto;
        border: 1px solid var(--dash-border);
        border-radius: 10px;
        overscroll-behavior-x: contain;
        -webkit-overflow-scrolling: touch;
    }

    .dashboard-page table {
        width: 100%;
        border-collapse: collapse;
    }

    .dashboard-page table thead {
        background: var(--surface-2);
    }

    .dashboard-page table th {
        padding: .85rem .75rem;
        font-size: .75rem;
        font-weight: 700;
        white-space: nowrap;
        color: var(--text);
    }

    .dashboard-page table td {
        padding: .8rem .75rem;
        font-size: .8rem;
        white-space: nowrap;
    }

    .dashboard-page table tbody tr {
        transition: background .15s ease;
    }

    .dashboard-page table tbody tr:hover {
        background: var(--surface-2);
    }

    .dashboard-page .btn {
        min-height: 44px;
        justify-content: center;
        gap: .5rem;
        border-radius: 9px;
        font-size: .83rem;
        font-weight: 650;
        text-decoration: none;
        transition:
            transform .18s ease,
            background .18s ease,
            border-color .18s ease;
    }

    .dashboard-page .btn:hover {
        transform: translateY(-1px);
    }

    .dashboard-page .avatar-circle {
        flex-shrink: 0;
    }

    .dashboard-page ul.divide-y > li {
        min-width: 0;
        padding-block: .9rem;
    }

    .dashboard-page ul.divide-y > li:first-child {
        padding-top: .25rem;
    }

    .dashboard-page ul.divide-y > li:last-child {
        padding-bottom: .25rem;
    }

    .dashboard-page canvas {
        display: block;
        max-width: 100%;
    }

    .dashboard-page .card > div {
        min-width: 0;
    }

    html.dark .dashboard-page .stat-card,
    html.dark .dashboard-page .rounded-xl.border {
        background: var(--surface);
    }

    html.dark .dashboard-page .card:hover,
    html.dark .dashboard-page .stat-card:hover {
        box-shadow: 0 6px 18px rgba(0, 0, 0, .12);
    }

    @media (max-width: 1023px) {
        .dashboard-page .dashboard-profile-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .dashboard-page .dashboard-welcome {
            display: block;
            margin-bottom: 1.25rem;
            padding-bottom: 1rem;
        }

        .dashboard-page .dashboard-welcome h1 {
            font-size: 1.3rem;
        }

        .dashboard-page .card > .px-5.py-3 {
            min-height: 52px;
            padding: .9rem 1rem;
        }

        .dashboard-page .card > .p-5 {
            padding: 1rem;
        }

        .dashboard-page .stat-card {
            padding: .95rem;
        }

        .dashboard-page .stat-icon {
            width: 2.4rem;
            height: 2.4rem;
        }

        .dashboard-page .dashboard-profile-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .dashboard-page .rounded-xl.border {
            padding: .9rem;
        }

        .dashboard-page .btn {
            width: 100%;
        }

        .dashboard-page .overflow-x-auto {
            border-radius: 8px;
        }

        .dashboard-page .card {
            border-radius: 12px;
        }
    }

    @media (max-width: 420px) {
        .dashboard-page .dashboard-profile-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .dashboard-page *,
        .dashboard-page *::before,
        .dashboard-page *::after {
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
        }
    }
</style>

<div class="dashboard-page">

    {{-- Welcome --}}
    <div class="dashboard-welcome">
        <div>
            <h1>
                {{ __('dashboard.welcome') }}, {{ auth()->user()?->name ?? '' }}
            </h1>
            <p>{{ __('dashboard.subtitle') }}</p>
        </div>
    </div>

    {{-- Student dashboard --}}
    @if($role === 'student')
        @if($student && $sd)

            {{-- Student profile --}}
            <div class="mb-6 animate-fade-in-up">
                <x-card :title="__('student_dashboard.profile')">
                    <div class="dashboard-profile-grid">
                        <div>
                            <p class="text-xs text-muted">{{ __('student_dashboard.full_name') }}</p>
                            <p class="text-sm font-semibold mt-1">
                                {{ $student->full_name ?: $student->user?->name ?? auth()->user()?->name ?? '—' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">{{ __('student_dashboard.system_number') }}</p>
                            <p class="text-sm font-semibold mt-1">
                                {{ $student->student_number ?: __('student_dashboard.not_available') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">{{ __('student_dashboard.email') }}</p>
                            <p class="text-sm font-semibold mt-1 break-all">
                                {{ auth()->user()?->email ?? '—' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">{{ __('student_dashboard.program') }}</p>
                            <p class="text-sm font-semibold mt-1">
                                {{ $student->program?->name ?? __('student_dashboard.not_available') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">{{ __('student_dashboard.degree_level') }}</p>
                            <p class="text-sm font-semibold mt-1">{{ $degreeLabel }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">{{ __('student_dashboard.level') }}</p>
                            <p class="text-sm font-semibold mt-1">
                                {{ $student->level ? __('student_dashboard.level') . ' ' . $student->level : __('student_dashboard.not_available') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">{{ __('student_dashboard.enrollment_date') }}</p>
                            <p class="text-sm font-semibold mt-1">
                                {{ $student->enrollment_date?->translatedFormat('d M Y') ?? __('student_dashboard.not_recorded') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">{{ __('student_dashboard.registration_status') }}</p>
                            <p class="text-sm font-semibold mt-1">
                                {{ __('student_dashboard.student_statuses.' . $studentStatus) }}
                            </p>
                        </div>
                    </div>
                </x-card>
            </div>

                    {{-- Registration details --}}
            <div class="mb-6 animate-fade-in-up">
                <x-card :title="__('student_dashboard.registrations_title')">
                    @if(($sd['registration_groups'] ?? collect())->isEmpty())
                        <x-empty-state
                            icon="clipboard"
                            :message="__('student_dashboard.no_registrations')"
                        />
                    @else
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                            @foreach($sd['registration_groups'] as $group)
                                @php
                                    $semester = $group['semester'];
                                    $registrationStatus = $group['status'];
                                @endphp

                                <div class="rounded-xl border p-4" style="border-color: var(--border)">
                                    <div class="flex items-start justify-between gap-3 mb-4">
                                        <div class="min-w-0">
                                            <h3 class="font-semibold text-sm">
                                                {{ $semester?->name ?? __('student_dashboard.semester') }}
                                            </h3>

                                            <p class="text-xs text-muted mt-1">
                                                @if($semester?->start_date || $semester?->end_date)
                                                    {{ $semester?->start_date?->format('Y-m-d') ?? '—' }}
                                                    –
                                                    {{ $semester?->end_date?->format('Y-m-d') ?? '—' }}
                                                @else
                                                    {{ __('student_dashboard.not_recorded') }}
                                                @endif
                                            </p>
                                        </div>

                                        <span
                                            class="text-xs font-semibold rounded-full px-3 py-1"
                                            style="background: var(--surface-2); color: var(--text)"
                                        >
                                            {{ __('student_dashboard.registration_statuses.' . $registrationStatus) }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <p class="text-xs text-muted">
                                                {{ __('student_dashboard.registration_date') }}
                                            </p>
                                            <p class="text-sm font-medium mt-1">
                                                {{ $group['registration_date']?->format('Y-m-d') ?? __('student_dashboard.not_recorded') }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-muted">
                                                {{ __('student_dashboard.registration_status') }}
                                            </p>
                                            <p class="text-sm font-medium mt-1">
                                                {{ __('student_dashboard.registration_statuses.' . $registrationStatus) }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </x-card>
            </div>

            {{-- Financial details --}}
            <div class="mb-6 animate-fade-in-up">
                <x-card :title="__('student_dashboard.finance_title')">
                    @if($sd['finance_groups']->isEmpty() && !$sd['has_unlinked_invoices'])
                        <x-empty-state
                            icon="wallet"
                            :message="__('student_dashboard.no_invoices')"
                        />
                    @else
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                            @foreach($sd['finance_groups'] as $finance)
                                <div class="rounded-xl border p-4" style="border-color: var(--border)">
                                    <h3 class="font-semibold text-sm mb-4">
                                        {{ $finance['semester']?->name ?? __('student_dashboard.semester') }}
                                    </h3>

                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                        <div>
                                            <p class="text-xs text-muted">
                                                {{ __('student_dashboard.total_fees') }}
                                            </p>
                                            <p class="text-sm font-semibold mt-1">
                                                {{ number_format($finance['total'], 2) }} {{ $sd['currency'] }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-muted">
                                                {{ __('student_dashboard.paid_amount') }}
                                            </p>
                                            <p class="text-sm font-semibold mt-1">
                                                {{ number_format($finance['paid'], 2) }} {{ $sd['currency'] }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-muted">
                                                {{ __('student_dashboard.remaining_amount') }}
                                            </p>
                                            <p class="text-sm font-semibold mt-1">
                                                {{ number_format($finance['remaining'], 2) }} {{ $sd['currency'] }}
                                            </p>
                                        </div>
                                    </div>

                                    <p class="text-xs mt-3 font-medium" style="color: var(--text)">
                                        {{ $finance['remaining'] > 0
                                            ? (app()->getLocale() === 'ar' ? 'توجد مبالغ مستحقة' : 'Outstanding balance')
                                            : (app()->getLocale() === 'ar' ? 'لا توجد مبالغ مستحقة' : 'No outstanding balance') }}
                                    </p>
                                </div>
                            @endforeach

                            @if($sd['has_unlinked_invoices'])
                                <div class="rounded-xl border p-4" style="border-color: var(--border)">
                                    <h3 class="font-semibold text-sm mb-4">
                                        {{ __('student_dashboard.unlinked_fees') }}
                                    </h3>

                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                        <div>
                                            <p class="text-xs text-muted">
                                                {{ __('student_dashboard.total_fees') }}
                                            </p>
                                            <p class="text-sm font-semibold mt-1">
                                                {{ number_format($sd['unlinked_finance']['total'], 2) }} {{ $sd['currency'] }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-muted">
                                                {{ __('student_dashboard.paid_amount') }}
                                            </p>
                                            <p class="text-sm font-semibold mt-1">
                                                {{ number_format($sd['unlinked_finance']['paid'], 2) }} {{ $sd['currency'] }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-muted">
                                                {{ __('student_dashboard.remaining_amount') }}
                                            </p>
                                            <p class="text-sm font-semibold mt-1">
                                                {{ number_format($sd['unlinked_finance']['remaining'], 2) }} {{ $sd['currency'] }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </x-card>
            </div>

            {{-- Published academic results --}}
            <div class="mb-6 animate-fade-in-up">
                <x-card :title="__('student_dashboard.results_title')">
                    @if($sd['result_groups']->isEmpty())
                        <x-empty-state
                            icon="book-open"
                            :message="__('student_dashboard.no_published_results')"
                        />
                    @else
                        <div class="mb-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="rounded-xl border p-4" style="border-color: var(--border)">
                                <p class="text-xs text-muted">
                                    {{ __('student_dashboard.cumulative_gpa') }}
                                </p>
                                <p class="text-xl font-bold mt-1" style="color: var(--text)">
                                    {{ $sd['cumulative_gpa'] !== null
                                        ? number_format($sd['cumulative_gpa'], 2) . ' / ' . number_format($sd['gpa_max'], 1)
                                        : __('student_dashboard.not_available') }}
                                </p>
                            </div>

                            <div class="rounded-xl border p-4" style="border-color: var(--border)">
                                <p class="text-xs text-muted">
                                    {{ __('student_dashboard.overall_grade') }}
                                </p>
                                <p class="text-sm font-semibold mt-2">
                                    {{ __('student_dashboard.not_available') }}
                                </p>
                            </div>
                        </div>

                        <div class="space-y-5">
                            @foreach($sd['result_groups'] as $resultGroup)
                                <div class="rounded-xl border p-3 sm:p-4" style="border-color: var(--border)">
                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                        <h3 class="font-semibold text-sm">
                                            {{ $resultGroup['semester']?->name ?? __('student_dashboard.semester') }}
                                        </h3>

                                        <p class="text-sm font-semibold">
                                            {{ __('student_dashboard.semester_gpa') }}:
                                            {{ $resultGroup['gpa'] !== null
                                                ? number_format($resultGroup['gpa'], 2) . ' / ' . number_format($sd['gpa_max'], 1)
                                                : __('student_dashboard.not_available') }}
                                        </p>
                                    </div>

                                    <div class="overflow-x-auto">
                                        <table class="w-full text-sm min-w-[760px]">
                                            <thead>
                                                <tr class="text-xs text-muted border-b" style="border-color: var(--border)">
                                                    <th class="text-start p-2">{{ __('student_dashboard.course') }}</th>
                                                    <th class="text-start p-2">{{ __('student_dashboard.course_code') }}</th>
                                                    <th class="text-center p-2">{{ __('student_dashboard.credit_hours') }}</th>
                                                    <th class="text-center p-2">{{ __('student_dashboard.coursework_score') }}</th>
                                                    <th class="text-center p-2">{{ __('student_dashboard.midterm_score') }}</th>
                                                    <th class="text-center p-2">{{ __('student_dashboard.final_score') }}</th>
                                                    <th class="text-center p-2">{{ __('student_dashboard.total_score') }}</th>
                                                    <th class="text-center p-2">{{ __('student_dashboard.grade') }}</th>
                                                    <th class="text-center p-2">{{ __('student_dashboard.result_status') }}</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($resultGroup['results'] as $item)
                                                    @php
                                                        $result = $item['result'];
                                                        $course = $item['course'];

                                                        $resultStatus = $result->status;
                                                        $resultStatus = $resultStatus instanceof \BackedEnum
                                                            ? $resultStatus->value
                                                            : (string) $resultStatus;
                                                    @endphp

                                                    <tr class="border-b last:border-0" style="border-color: var(--border)">
                                                        <td class="p-2 font-medium">{{ $course?->name ?? '—' }}</td>
                                                        <td class="p-2">{{ $course?->code ?? '—' }}</td>
                                                        <td class="p-2 text-center">{{ $course?->credit_hours ?? '—' }}</td>
                                                        <td class="p-2 text-center">{{ $result->coursework_score ?? '—' }}</td>
                                                        <td class="p-2 text-center">{{ $result->midterm_score ?? '—' }}</td>
                                                        <td class="p-2 text-center">{{ $result->final_score ?? '—' }}</td>
                                                        <td class="p-2 text-center font-semibold">{{ $result->total_score ?? '—' }}</td>
                                                        <td class="p-2 text-center font-semibold">{{ $result->grade ?? '—' }}</td>
                                                        <td class="p-2 text-center">
                                                            {{ __('student_dashboard.result_statuses.' . $resultStatus) }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </x-card>
            </div>

        @else
            <x-card>
                <x-empty-state
                    icon="user"
                    :message="__('student_dashboard.not_available')"
                />
            </x-card>
        @endif
    @endif

    {{-- Statistics for staff roles --}}
    @if($role !== 'student')
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 animate-fade-in-up">

            @if($role === 'admin')
                <x-stat-card
                    :label="__('dashboard.stats.users')"
                    :value="number_format($stats['users_count'])"
                    icon-name="users"
                    color="brand"
                    :href="route('admin.users.index')"
                />

                <x-stat-card
                    :label="__('dashboard.stats.students')"
                    :value="number_format($stats['students_count'])"
                    icon-name="graduation-cap"
                    color="info"
                    :href="route('registrar.students.index')"
                />

                <x-stat-card
                    :label="__('dashboard.stats.unpaid_invoices')"
                    :value="number_format($stats['unpaid_invoices'])"
                    icon-name="receipt"
                    color="warning"
                    :href="route('finance.invoices.index')"
                />

                <x-stat-card
                    :label="__('dashboard.stats.payments_total')"
                    :value="number_format($stats['payments_total'], 2)"
                    icon-name="wallet"
                    color="success"
                    :href="route('finance.payments.index')"
                />

            @elseif($role === 'registrar_manager')
                <x-stat-card
                    :label="app()->getLocale() === 'ar' ? 'إجمالي الطلاب' : 'Total Students'"
                    :value="number_format($stats['students_count'])"
                    icon-name="graduation-cap"
                    color="info"
                    :href="route('registrar.students.index')"
                />

                <x-stat-card
                    :label="app()->getLocale() === 'ar' ? 'الطلاب النشطون' : 'Active Students'"
                    :value="number_format($stats['active_students'])"
                    icon-name="users"
                    color="success"
                    :href="route('registrar.students.index')"
                />

                <x-stat-card
                    :label="app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs'"
                    :value="number_format($stats['programs_count'])"
                    icon-name="library"
                    color="brand"
                    :href="route('registrar.programs.index')"
                />

                <x-stat-card
                    :label="app()->getLocale() === 'ar' ? 'الدفعات النشطة' : 'Active Batches'"
                    :value="number_format($stats['active_batches'])"
                    icon-name="layers"
                    color="info"
                    :href="route('registrar.batches.index')"
                />

                <x-stat-card
                    :label="app()->getLocale() === 'ar' ? 'المقررات الدراسية' : 'Courses'"
                    :value="number_format($stats['courses_count'])"
                    icon-name="book"
                    color="warning"
                    :href="route('registrar.courses.index')"
                />

                <x-stat-card
                    :label="__('dashboard.stats.registrations')"
                    :value="number_format($stats['registrations_count'])"
                    icon-name="clipboard"
                    color="success"
                    :href="route('registrar.registrations.index')"
                />

                <x-stat-card
                    :label="app()->getLocale() === 'ar' ? 'طلبات استبدال البطاقات المعلقة' : 'Pending Card Replacement Requests'"
                    :value="number_format($stats['pending_card_replacements'])"
                    icon-name="id-card"
                    color="warning"
                    :href="route('registrar.id-card-replacements.index', ['status' => 'pending'])"
                />

            @elseif($role === 'registrar')
                <x-stat-card
                    :label="__('dashboard.stats.students')"
                    :value="number_format($stats['students_count'])"
                    icon-name="graduation-cap"
                    color="info"
                    :href="route('registrar.students.index')"
                />

                <x-stat-card
                    :label="__('dashboard.stats.active_students')"
                    :value="number_format($stats['active_students'])"
                    icon-name="graduation-cap"
                    color="success"
                    :href="route('registrar.students.index')"
                />

                <x-stat-card
                    :label="__('dashboard.stats.programs')"
                    :value="number_format($stats['programs_count'])"
                    icon-name="library"
                    color="brand"
                    :href="route('registrar.programs.index')"
                />

                <x-stat-card
                    :label="__('dashboard.stats.registrations')"
                    :value="number_format($stats['registrations_count'])"
                    icon-name="clipboard"
                    color="warning"
                    :href="route('registrar.registrations.index')"
                />

            @elseif($role === 'finance')
                <x-stat-card
                    :label="__('dashboard.stats.unpaid_invoices')"
                    :value="number_format($stats['unpaid_invoices'])"
                    icon-name="receipt"
                    color="warning"
                    :href="route('finance.invoices.index')"
                />

                <x-stat-card
                    :label="__('dashboard.stats.paid_invoices')"
                    :value="number_format($stats['paid_invoices'])"
                    icon-name="receipt"
                    color="success"
                    :href="route('finance.invoices.index')"
                />

                <x-stat-card
                    :label="__('dashboard.stats.payments_total')"
                    :value="number_format($stats['payments_total'], 2)"
                    icon-name="wallet"
                    color="brand"
                    :href="route('finance.payments.index')"
                />

                <x-stat-card
                    :label="__('dashboard.stats.invoices_total')"
                    :value="number_format($stats['invoices_total'], 2)"
                    icon-name="trending-up"
                    color="info"
                    :href="route('finance.invoices.index')"
                />

            @elseif($role === 'results')
                <x-stat-card
                    :label="__('dashboard.stats.students')"
                    :value="number_format($stats['students_count'])"
                    icon-name="graduation-cap"
                    color="info"
                    :href="route('results.results.index')"
                />

                <x-stat-card
                    :label="__('dashboard.stats.courses')"
                    :value="number_format($stats['courses_count'])"
                    icon-name="book"
                    color="brand"
                    :href="route('results.results.index')"
                />

                <x-stat-card
                    :label="__('dashboard.stats.registrations')"
                    :value="number_format($stats['registrations_count'])"
                    icon-name="clipboard"
                    color="success"
                    :href="route('results.results.index')"
                />

                <x-stat-card
                    :label="__('dashboard.stats.programs')"
                    :value="number_format($stats['programs_count'])"
                    icon-name="library"
                    color="warning"
                    :href="route('results.results.index')"
                />
            @endif
        </div>
    @endif

    {{-- Charts (admin only) --}}
    @if($role === 'admin' && !empty($chartData))
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-6 animate-fade-in-up">

            <x-card :title="__('dashboard.charts.registrations')">
                <div class="p-2" style="height: 260px;">
                    <canvas
                        id="chartRegistrations"
                        data-months="{{ json_encode($chartData['months'] ?? []) }}"
                        data-values="{{ json_encode($chartData['registrations'] ?? []) }}"
                        data-label="{{ __('dashboard.charts.registrations') }}"
                    ></canvas>
                </div>
            </x-card>

            <x-card :title="__('dashboard.charts.payments')">
                <div class="p-2" style="height: 260px;">
                    <canvas
                        id="chartPayments"
                        data-months="{{ json_encode($chartData['months'] ?? []) }}"
                        data-values="{{ json_encode($chartData['payments'] ?? []) }}"
                        data-label="{{ __('dashboard.charts.payments') }}"
                    ></canvas>
                </div>
            </x-card>

        </div>
    @endif

    {{-- Quick actions for staff roles --}}
    @if($role !== 'student')
        <div class="mt-6">
            <x-card :title="__('dashboard.quick_actions')">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">

                    @if(in_array($role, ['admin', 'registrar', 'registrar_manager']))
                        <a href="{{ route('registrar.students.create') }}" class="btn btn-primary">
                            <x-icon name="plus" :size="16" />
                            {{ __('navigation.students') }}
                        </a>

                        <a href="{{ route('registrar.registrations.create') }}" class="btn btn-secondary">
                            <x-icon name="clipboard" :size="16" />
                            {{ __('navigation.registrations') }}
                        </a>
                    @endif

                    @if($role === 'registrar_manager')
                        <a href="{{ route('registrar.programs.index') }}" class="btn btn-secondary">
                            <x-icon name="library" :size="16" />
                            {{ app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs' }}
                        </a>

                        <a href="{{ route('registrar.batches.index') }}" class="btn btn-secondary">
                            <x-icon name="layers" :size="16" />
                            {{ app()->getLocale() === 'ar' ? 'إدارة الدفعات' : 'Manage Batches' }}
                        </a>

                        <a href="{{ route('registrar.courses.index') }}" class="btn btn-secondary">
                            <x-icon name="book" :size="16" />
                            {{ app()->getLocale() === 'ar' ? 'إدارة المقررات' : 'Manage Courses' }}
                        </a>

                        <a href="{{ route('registrar.id-card-replacements.index', ['status' => 'pending']) }}" class="btn btn-secondary">
                            <x-icon name="id-card" :size="16" />
                            {{ app()->getLocale() === 'ar' ? 'طلبات استبدال البطاقات' : 'Card Replacement Requests' }}
                        </a>
                    @endif

                    @if(in_array($role, ['admin', 'finance']))
                        <a href="{{ route('finance.invoices.create') }}" class="btn btn-secondary">
                            <x-icon name="receipt" :size="16" />
                            {{ __('navigation.invoices') }}
                        </a>
                    @endif

                    @if(in_array($role, ['admin', 'registrar', 'registrar_manager', 'finance', 'results']))
                        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                            <x-icon name="chart-bar" :size="16" />
                            {{ __('navigation.reports') }}
                        </a>
                    @endif

                </div>
            </x-card>
        </div>
    @endif

    {{-- Recent activity (admin/registrar/registrar manager) --}}
    @if(in_array($role, ['admin', 'registrar', 'registrar_manager']))
        <div class="mt-4">
            <x-card :title="__('dashboard.recent_activity')">

                @if($recentStudents->isEmpty())
                    <x-empty-state
                        icon="users"
                        :message="__('dashboard.no_activity')"
                    />
                @else
                    <ul class="divide-y divide-[var(--border)] -mx-1">
                        @foreach($recentStudents as $s)
                            <li class="py-2.5 px-1 flex items-center gap-3">

                                <div class="avatar-circle avatar-sm">
                                    {{ mb_strtoupper(mb_substr($s->user->name ?? 'S', 0, 1)) }}
                                </div>

                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold truncate">
                                        {{ $s->user->name ?? ('#' . $s->id) }}
                                    </p>

                                    <p class="text-xs text-muted flex items-center gap-1">
                                        <x-icon name="clock" :size="11" />
                                        {{ $s->created_at?->diffForHumans() ?? '' }}
                                    </p>
                                </div>

                                <a
                                    href="{{ route('registrar.students.show', $s) }}"
                                    class="icon-btn"
                                    title="{{ __('common.edit') }}"
                                >
                                    <x-icon name="eye" :size="16" />
                                </a>

                            </li>
                        @endforeach
                    </ul>
                @endif

            </x-card>
        </div>
    @endif

</div>
@endsection
