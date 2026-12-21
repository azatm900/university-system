
@extends('layouts.app')

@section('title', __('batches.show_title'))

@section('content')
<style>
    .batch-show-page {
        --batch-accent: #0d9488;
        --batch-accent-dark: #115e59;
        max-width: 1400px;
        margin-inline: auto;
    }

    .batch-show-page .surface-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 18px;
        overflow: hidden;
    }

    .batch-show-page .section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
    }

    .batch-show-page .heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        border-radius: 12px;
        color: var(--batch-accent-dark);
        background: rgba(13, 148, 136, .11);
    }

    .batch-show-page .stat-item {
        position: relative;
        min-width: 0;
        padding: 21px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        transition: border-color .2s, transform .2s;
    }

    .batch-show-page .stat-item:hover {
        border-color: rgba(13, 148, 136, .4);
        transform: translateY(-2px);
    }

    .batch-show-page .stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        border-radius: 11px;
        color: var(--batch-accent-dark);
        background: rgba(13, 148, 136, .10);
    }

    .batch-show-page .detail-item {
        min-width: 0;
        padding: 15px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--surface-2);
    }

    .batch-show-page .detail-label {
        display: block;
        margin-bottom: 8px;
        color: var(--text-muted);
        font-size: 12px;
        font-weight: 600;
    }

    .batch-show-page .detail-value {
        color: var(--text);
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .batch-show-page .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .batch-show-page .status-badge.active {
        color: #047857;
        background: rgba(16, 185, 129, .11);
    }

    .batch-show-page .status-badge.inactive {
        color: #b91c1c;
        background: rgba(239, 68, 68, .10);
    }

    .batch-show-page .table-wrap {
        overflow-x: auto;
    }

    .batch-show-page .students-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
        text-align: start;
    }

    .batch-show-page .students-table thead {
        background: var(--surface-2);
    }

    .batch-show-page .students-table th {
        padding: 15px 18px;
        color: var(--text-muted);
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .batch-show-page .students-table td {
        padding: 16px 18px;
        border-top: 1px solid var(--border);
        color: var(--text);
        font-size: 13px;
        vertical-align: middle;
    }

    .batch-show-page .students-table tbody tr {
        transition: background .15s;
    }

    .batch-show-page .students-table tbody tr:hover {
        background: var(--surface-2);
    }

    .batch-show-page .student-number {
        display: inline-block;
        direction: ltr;
        font-family: monospace;
        font-size: 12px;
        font-weight: 700;
        color: var(--batch-accent-dark);
    }

    .batch-show-page .student-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 11px;
        border-radius: 9px;
        color: var(--batch-accent-dark);
        font-size: 12px;
        font-weight: 700;
        transition: background .2s;
    }

    .batch-show-page .student-link:hover {
        background: rgba(13, 148, 136, .10);
    }

    .batch-show-page .empty-state {
        padding: 48px 20px;
        text-align: center;
    }

    .batch-show-page .empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        margin-inline: auto;
        border-radius: 17px;
        color: var(--text-muted);
        background: var(--surface-2);
    }

    @media (max-width: 640px) {
        .batch-show-page .section-heading {
            padding: 17px;
        }

        .batch-show-page .stat-item {
            padding: 16px;
        }

        .batch-show-page .detail-item {
            padding: 13px;
        }

        .batch-show-page .students-table th,
        .batch-show-page .students-table td {
            padding: 13px;
        }
    }
</style>

<div class="batch-show-page space-y-6">

    <x-page-header
        :title="$batch->name"
        :subtitle="__('batches.show_subtitle')"
    >
        <x-slot:actions>
            <a href="{{ route('registrar.batches.edit', $batch) }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-700">
                <x-icon name="pencil" class="h-4 w-4" />
                {{ __('batches.edit_batch_action') }}
            </a>

            <a href="{{ route('registrar.batches.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-[var(--border)] bg-[var(--surface)] px-4 py-2.5 text-sm font-semibold text-[var(--text)] transition hover:bg-[var(--surface-2)]">
                <x-icon name="arrow-right" class="h-4 w-4" />
                {{ __('batches.batches_list') }}
            </a>
        </x-slot:actions>
    </x-page-header>

    {{-- Batch statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <div class="stat-item">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-[var(--text-muted)]">
                        {{ __('batches.batch_students_count') }}
                    </p>
                    <p class="mt-3 text-3xl font-extrabold tabular-nums text-[var(--text)]">
                        {{ $batch->students()->count() }}
                    </p>
                </div>
                <div class="stat-icon">
                    <x-icon name="users" class="h-5 w-5" />
                </div>
            </div>
        </div>

        <div class="stat-item">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-[var(--text-muted)]">
                        {{ __('batches.admission_year') }}
                    </p>
                    <p class="mt-3 text-3xl font-extrabold tabular-nums text-[var(--text)]">
                        {{ $batch->admission_year }}
                    </p>
                </div>
                <div class="stat-icon">
                    <x-icon name="calendar" class="h-5 w-5" />
                </div>
            </div>
        </div>

        <div class="stat-item">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-[var(--text-muted)]">
                        {{ __('batches.fee_schedules_count') }}
                    </p>
                    <p class="mt-3 text-3xl font-extrabold tabular-nums text-[var(--text)]">
                        {{ $batch->feeSchedules()->count() }}
                    </p>
                </div>
                <div class="stat-icon">
                    <x-icon name="file-text" class="h-5 w-5" />
                </div>
            </div>
        </div>

    </div>

    {{-- Batch details --}}
    <section class="surface-panel">

        <div class="section-heading">
            <div class="heading-icon">
                <x-icon name="layers" class="h-5 w-5" />
            </div>
            <div>
                <h3 class="font-bold text-[var(--text)]">
                    {{ __('batches.batch_details') }}
                </h3>
                <p class="mt-1 text-xs text-[var(--text-muted)]">
                    {{ __('batches.batch_details_description') }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 p-5 sm:grid-cols-2 lg:grid-cols-3">

            <div class="detail-item">
                <span class="detail-label">{{ __('batches.batch_name') }}</span>
                <p class="detail-value">{{ $batch->name }}</p>
            </div>

            <div class="detail-item">
                <span class="detail-label">{{ __('batches.batch_code') }}</span>
                <p class="detail-value font-mono" dir="ltr">
                    {{ $batch->code }}
                </p>
            </div>

            <div class="detail-item">
                <span class="detail-label">{{ __('batches.academic_program') }}</span>
                <p class="detail-value">
                    {{ $batch->program?->name ?? __('batches.not_specified') }}
                </p>
            </div>

            <div class="detail-item">
                <span class="detail-label">{{ __('batches.admission_year') }}</span>
                <p class="detail-value tabular-nums">
                    {{ $batch->admission_year }}
                </p>
            </div>

            <div class="detail-item">
                <span class="detail-label">{{ __('batches.start_date') }}</span>
                <p class="detail-value tabular-nums" dir="ltr">
                    {{ $batch->start_date?->format('Y-m-d') ?? __('batches.not_specified') }}
                </p>
            </div>

            <div class="detail-item">
                <span class="detail-label">{{ __('batches.end_date') }}</span>
                <p class="detail-value tabular-nums" dir="ltr">
                    {{ $batch->end_date?->format('Y-m-d') ?? __('batches.not_specified') }}
                </p>
            </div>

            <div class="detail-item">
                <span class="detail-label">{{ __('batches.batch_status') }}</span>
                <div class="mt-1">
                    @if($batch->is_active)
                        <span class="status-badge active">
                            <x-icon name="check-circle" class="h-3.5 w-3.5" />
                            {{ __('batches.active_status') }}
                        </span>
                    @else
                        <span class="status-badge inactive">
                            <x-icon name="pause-circle" class="h-3.5 w-3.5" />
                            {{ __('batches.inactive_status') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="detail-item">
                <span class="detail-label">{{ __('batches.created_date') }}</span>
                <p class="detail-value tabular-nums" dir="ltr">
                    {{ $batch->created_at?->format('Y-m-d') ?? '—' }}
                </p>
            </div>

            @if($batch->notes)
                <div class="detail-item sm:col-span-2 lg:col-span-3">
                    <span class="detail-label">{{ __('batches.notes') }}</span>
                    <p class="whitespace-pre-line text-sm leading-7 text-[var(--text)]">
                        {{ $batch->notes }}
                    </p>
                </div>
            @endif

        </div>
    </section>

    {{-- Enrolled students --}}
    <section class="surface-panel">

        <div class="section-heading">
            <div class="heading-icon">
                <x-icon name="users" class="h-5 w-5" />
            </div>

            <div class="min-w-0">
                <h3 class="font-bold text-[var(--text)]">
                    {{ __('batches.students_registered') }}
                </h3>
                <p class="mt-1 text-xs text-[var(--text-muted)]">
                    {{ __('batches.total_students', ['count' => $students->total()]) }}
                </p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="students-table">
                <thead>
                    <tr>
                        <th>{{ __('batches.student_number') }}</th>
                        <th>{{ __('batches.student_name') }}</th>
                        <th>{{ __('batches.student_email') }}</th>
                        <th class="text-center">{{ __('batches.account_status') }}</th>
                        <th class="text-center">{{ __('batches.action') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>
                                <span class="student-number">
                                    {{ $student->student_number }}
                                </span>
                            </td>

                            <td>
                                <span class="font-bold">
                                    {{ $student->full_name ?? $student->user?->name ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="text-[var(--text-muted)]">
                                    {{ $student->user?->email ?? '—' }}
                                </span>
                            </td>

                            <td class="text-center">
                                @if($student->user?->is_active)
                                    <span class="status-badge active">
                                        <x-icon name="check-circle" class="h-3.5 w-3.5" />
                                        {{ __('batches.account_active') }}
                                    </span>
                                @else
                                    <span class="status-badge inactive">
                                        <x-icon name="minus-circle" class="h-3.5 w-3.5" />
                                        {{ __('batches.account_inactive') }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('registrar.students.show', $student) }}"
                                   class="student-link">
                                    <x-icon name="eye" class="h-4 w-4" />
                                    {{ __('batches.view_student') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <x-icon name="users" class="h-7 w-7" />
                                    </div>

                                    <p class="mt-4 font-bold text-[var(--text)]">
                                        {{ __('batches.no_registered_students') }}
                                    </p>

                                    <p class="mt-2 text-sm text-[var(--text-muted)]">
                                        {{ __('batches.no_registered_students_description') }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($students->hasPages())
            <div class="border-t border-[var(--border)] px-5 py-4">
                {{ $students->links() }}
            </div>
        @endif

    </section>

</div>
@endsection
