
@extends('layouts.app')

@section('title', __('students.show.page_title'))

@section('content')
@php
    $studentStatus = $student->status instanceof \BackedEnum
        ? $student->status->value
        : $student->status;

    $gender = $student->gender instanceof \BackedEnum
        ? $student->gender->value
        : $student->gender;

    $registrations = $student->registrations;

    $locale = app()->getLocale();
    $dateFormat = $locale === 'ar' ? 'Y/m/d' : 'd M Y';

    $statusLabels = [
        'active' => __('students.statuses.active'),
        'graduated' => __('students.statuses.graduated'),
        'suspended' => __('students.statuses.suspended'),
        'withdrawn' => __('students.statuses.withdrawn'),
    ];

    $registrationStatusLabels = [
        'registered' => __('students.show.registration_statuses.registered'),
        'completed' => __('students.show.registration_statuses.completed'),
        'cancelled' => __('students.show.registration_statuses.cancelled'),
        'dropped' => __('students.show.registration_statuses.dropped'),
    ];

    $statusLabel = fn ($status, $labels) => $labels[$status] ?? ($status ?: __('students.fields.not_specified'));
@endphp

<div class="mx-auto max-w-6xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2 text-sm font-medium text-slate-800 dark:text-slate-200">
                <a href="{{ route('registrar.employee.students.index') }}"
                   class="transition hover:text-green-700 dark:hover:text-green-400">
                    {{ __('students.title') }}
                </a>
                <i class="bi bi-chevron-left text-xs rtl:rotate-0 ltr:rotate-180"></i>
                <span>{{ __('students.show.page_title') }}</span>
            </div>

            <h1 class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">
                {{ __('students.show.page_title') }}
            </h1>

            <p class="mt-1 text-sm font-medium text-slate-700 dark:text-slate-200">
                {{ __('students.show.page_description') }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('registrar.employee.students.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-900 transition hover:bg-slate-100 dark:border-slate-600 dark:bg-slate-800 dark:text-white dark:hover:bg-slate-700">
                <i class="bi bi-arrow-return-left"></i>
                {{ __('students.actions.back') }}
            </a>

            <a href="{{ route('registrar.employee.students.edit', $student) }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                <i class="bi bi-pencil-square"></i>
                {{ __('students.actions.edit') }}
            </a>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 dark:border-emerald-900 dark:bg-emerald-900/20 dark:text-emerald-300">
            <i class="bi bi-check-circle-fill mt-0.5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Student Summary --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">
        <div class="h-1.5 bg-green-600"></div>

        <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:p-7">
            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-green-50 text-3xl text-green-700 dark:bg-green-900/30 dark:text-green-300">
                <i class="bi bi-mortarboard"></i>
            </div>

            <div class="min-w-0 flex-1">
                <h2 class="break-words text-xl font-bold text-slate-900 dark:text-white">
                    {{ $student->full_name }}
                </h2>

                <p class="mt-2 text-sm font-medium text-slate-800 dark:text-slate-200">
                    {{ __('students.fields.student_number') }}:
                    <span class="font-bold text-green-700 dark:text-green-300" dir="ltr">
                        {{ $student->student_number ?: '—' }}
                    </span>
                </p>

                <p class="mt-1 text-sm font-medium text-slate-800 dark:text-slate-200">
                    {{ $student->program?->name ?? __('students.show.program_not_specified') }}
                </p>
            </div>

            <div class="shrink-0">
                @if($studentStatus === 'active')
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-sm font-bold text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        {{ $statusLabel($studentStatus, $statusLabels) }}
                    </span>
                @elseif($studentStatus === 'suspended')
                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-4 py-2 text-sm font-bold text-amber-800 dark:bg-amber-900/30 dark:text-amber-300">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                        {{ $statusLabel($studentStatus, $statusLabels) }}
                    </span>
                @else
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-4 py-2 text-sm font-bold text-slate-800 dark:bg-slate-700 dark:text-white">
                        {{ $statusLabel($studentStatus, $statusLabels) }}
                    </span>
                @endif
            </div>
        </div>
    </section>

    {{-- Personal Information --}}
    <section class="detail-card">
        <div class="section-heading">
            <div class="section-icon bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-300">
                <i class="bi bi-person"></i>
            </div>
            <div>
                <h3 class="section-title">{{ __('students.show.personal') }}</h3>
                <p class="section-description">{{ __('students.show.personal_description') }}</p>
            </div>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <p class="detail-label">{{ __('students.create.fields.full_name') }}</p>
                <p class="detail-value">{{ $student->full_name ?: '—' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.fields.national_id') }}</p>
                <p class="detail-value" dir="ltr">{{ $student->national_id ?: '—' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.fields.date_of_birth') }}</p>
                <p class="detail-value">{{ $student->date_of_birth?->format($dateFormat) ?? '—' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.fields.gender') }}</p>
                <p class="detail-value">
                    @if($gender === 'male')
                        {{ __('students.genders.male') }}
                    @elseif($gender === 'female')
                        {{ __('students.genders.female') }}
                    @else
                        —
                    @endif
                </p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.fields.email') }}</p>
                <p class="detail-value break-all">{{ $student->email ?: '—' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.fields.phone') }}</p>
                <p class="detail-value" dir="ltr">{{ $student->phone ?: '—' }}</p>
            </div>
        </div>
    </section>

    {{-- Academic Information --}}
    <section class="detail-card">
        <div class="section-heading">
            <div class="section-icon bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-300">
                <i class="bi bi-mortarboard"></i>
            </div>
            <div>
                <h3 class="section-title">{{ __('students.show.academic') }}</h3>
                <p class="section-description">{{ __('students.show.academic_description') }}</p>
            </div>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <p class="detail-label">{{ __('students.fields.student_number') }}</p>
                <p class="detail-value font-bold text-green-700 dark:text-green-300" dir="ltr">
                    {{ $student->student_number ?: '—' }}
                </p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.fields.program') }}</p>
                <p class="detail-value">{{ $student->program?->name ?? __('students.show.program_not_specified') }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.fields.enrollment_date') }}</p>
                <p class="detail-value">{{ $student->enrollment_date?->format($dateFormat) ?? '—' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.show.certificate_score') }}</p>
                <p class="detail-value">{{ $student->certificate_score ?? '—' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.show.study_level') }}</p>
                <p class="detail-value">{{ $student->level ?: '—' }}</p>
            </div>
        </div>
    </section>

    {{-- Family Information --}}
    <section class="detail-card">
        <div class="section-heading">
            <div class="section-icon bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <h3 class="section-title">{{ __('students.show.family') }}</h3>
                <p class="section-description">{{ __('students.show.family_description') }}</p>
            </div>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <p class="detail-label">{{ __('students.create.fields.next_of_kin_name') }}</p>
                <p class="detail-value">{{ $student->next_of_kin_name ?: '—' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.create.fields.next_of_kin_phone') }}</p>
                <p class="detail-value" dir="ltr">{{ $student->next_of_kin_phone ?: '—' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.create.fields.mother_name') }}</p>
                <p class="detail-value">{{ $student->mother_name ?: '—' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.create.fields.mother_phone') }}</p>
                <p class="detail-value" dir="ltr">{{ $student->mother_phone ?: '—' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.create.fields.state') }}</p>
                <p class="detail-value">{{ $student->state ?: '—' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.create.fields.district') }}</p>
                <p class="detail-value">{{ $student->district ?: '—' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.create.fields.block') }}</p>
                <p class="detail-value">{{ $student->block ?: '—' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.create.fields.occupation') }}</p>
                <p class="detail-value">{{ $student->occupation ?: '—' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">{{ __('students.fields.address') }}</p>
                <p class="detail-value whitespace-pre-line">{{ $student->address ?: '—' }}</p>
            </div>
        </div>
    </section>

    {{-- Account Information --}}
    <section class="detail-card">
        <div class="section-heading">
            <div class="section-icon bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-white">
                <i class="bi bi-person-badge"></i>
            </div>
            <div>
                <h3 class="section-title">{{ __('students.show.account_title') }}</h3>
                <p class="section-description">{{ __('students.show.account_description') }}</p>
            </div>
        </div>

        @if($student->user)
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-bold text-slate-900 dark:text-white">
                        {{ $student->user->name }}
                    </p>
                    <p class="mt-1 break-all text-sm font-medium text-slate-700 dark:text-slate-200">
                        {{ $student->user->email }}
                    </p>
                </div>

                <span class="inline-flex items-center gap-2 self-start rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300 sm:self-center">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ __('students.show.account_linked') }}
                </span>
            </div>
        @else
            <div class="flex items-start gap-3 rounded-xl bg-amber-50 p-4 dark:bg-amber-900/20">
                <i class="bi bi-info-circle mt-0.5 text-amber-700 dark:text-amber-300"></i>
                <div>
                    <p class="text-sm font-bold text-amber-900 dark:text-amber-200">
                        {{ __('students.show.no_account') }}
                    </p>
                    <p class="mt-1 text-xs font-medium leading-6 text-amber-800 dark:text-amber-300">
                        {{ __('students.show.account_creation_notice') }}
                    </p>
                </div>
            </div>
        @endif
    </section>

    {{-- Academic Registrations --}}
    <section class="detail-card">
        <div class="section-heading">
            <div class="section-icon bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-300">
                <i class="bi bi-journal-bookmark"></i>
            </div>
            <div>
                <h3 class="section-title">{{ __('students.show.registrations') }}</h3>
                <p class="section-description">{{ __('students.show.registrations_description') }}</p>
            </div>
            <span class="ms-auto rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-900 dark:bg-slate-700 dark:text-white">
                {{ $registrations->count() }}
            </span>
        </div>

        @if($registrations->isNotEmpty())
            <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
                <table class="w-full min-w-[620px] text-start text-sm">
                    <thead class="bg-slate-100 text-xs font-bold text-slate-900 dark:bg-slate-900/60 dark:text-white">
                        <tr>
                            <th class="px-4 py-3">{{ __('students.show.course') }}</th>
                            <th class="px-4 py-3">{{ __('students.show.semester') }}</th>
                            <th class="px-4 py-3">{{ __('students.show.registration_date') }}</th>
                            <th class="px-4 py-3">{{ __('students.fields.status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @foreach($registrations as $registration)
                            @php
                                $registrationStatus = $registration->status instanceof \BackedEnum
                                    ? $registration->status->value
                                    : $registration->status;
                            @endphp
                            <tr class="transition hover:bg-green-50/50 dark:hover:bg-slate-700/30">
                                <td class="px-4 py-3 font-bold text-slate-900 dark:text-white">
                                    {{ $registration->course?->name ?? '—' }}
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-800 dark:text-slate-200">
                                    {{ $registration->semester?->name ?? '—' }}
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-800 dark:text-slate-200">
                                    {{ $registration->registered_at?->format($dateFormat) ?? '—' }}
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-800 dark:text-slate-200">
                                    {{ $statusLabel($registrationStatus, $registrationStatusLabels) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-journal-x text-2xl"></i>
                <p>{{ __('students.show.no_registrations') }}</p>
            </div>
        @endif
    </section>

</div>

<style>
    .detail-card {
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        background: #fff;
        padding: 1.25rem;
        box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
    }

    .dark .detail-card {
        border-color: #334155;
        background: #1e293b;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: .75rem;
        margin-bottom: 1.25rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .dark .section-heading {
        border-color: #334155;
    }

    .section-icon {
        display: flex;
        width: 2.5rem;
        height: 2.5rem;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: .75rem;
        font-size: 1.1rem;
    }

    .section-title {
        font-weight: 800;
        color: #0f172a;
    }

    .dark .section-title {
        color: #fff;
    }

    .section-description {
        margin-top: .25rem;
        font-size: .8rem;
        font-weight: 600;
        color: #334155;
    }

    .dark .section-description {
        color: #e2e8f0;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1.25rem;
    }

    @media (min-width: 640px) {
        .detail-card {
            padding: 1.5rem;
        }

        .detail-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 1024px) {
        .detail-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    .detail-label {
        font-size: .8rem;
        font-weight: 700;
        color: #334155;
    }

    .dark .detail-label {
        color: #e2e8f0;
    }

    .detail-value {
        margin-top: .35rem;
        font-size: .9rem;
        font-weight: 700;
        line-height: 1.7;
        color: #0f172a;
    }

    .dark .detail-value {
        color: #f8fafc;
    }

    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: .75rem;
        border-radius: .75rem;
        background: #f1f5f9;
        padding: 2rem 1rem;
        text-align: center;
        color: #334155;
    }

    .dark .empty-state {
        background: rgb(15 23 42 / 50%);
        color: #cbd5e1;
    }

    .empty-state p {
        font-size: .9rem;
        font-weight: 700;
        color: #1e293b;
    }

    .dark .empty-state p {
        color: #e2e8f0;
    }
</style>
@endsection
