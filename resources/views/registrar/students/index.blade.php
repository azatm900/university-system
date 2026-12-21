@extends('layouts.app')

@section('title', __('students.title'))

@section('content')
@php
    $activeFilters = collect([
        request('search'),
        request('program_id'),
        request('status'),
    ])->filter(fn ($value) => filled($value))->count();
@endphp

<style>
    .students-page {
        --students-border: var(--border-color, #e5e7eb);
        --students-muted: var(--text-muted, #64748b);
        color: var(--text-primary, inherit);
    }

    .students-page .students-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .students-page .students-heading-copy {
        min-width: 0;
    }

    .students-page .students-heading h1 {
        margin: 0;
        font-size: clamp(1.35rem, 2.5vw, 1.8rem);
        line-height: 1.35;
        font-weight: 800;
        letter-spacing: -.035em;
    }

    .students-page .students-heading p {
        margin-top: .4rem;
        color: var(--students-muted);
        font-size: .875rem;
        line-height: 1.7;
    }

    .students-page .students-heading-action {
        flex-shrink: 0;
    }

    .students-page .students-filter-panel {
        border: 1px solid var(--students-border);
        border-radius: 1rem;
        background: var(--card-bg, var(--surface, #fff));
        padding: 1.15rem;
        margin-bottom: 1.25rem;
    }

    .students-page .students-filter-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        margin-bottom: 1rem;
    }

    .students-page .students-filter-title {
        display: flex;
        align-items: center;
        gap: .55rem;
        font-size: .9rem;
        font-weight: 750;
    }

    .students-page .students-filter-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 1.45rem;
        height: 1.45rem;
        padding: 0 .35rem;
        border-radius: 999px;
        background: rgba(13,148,136,.11);
        color: #0d9488;
        font-size: .7rem;
        font-weight: 800;
    }

    .students-page .students-filter-grid {
        display: grid;
        grid-template-columns: minmax(220px, 1.5fr) repeat(2, minmax(160px, 1fr)) auto;
        align-items: end;
        gap: .85rem;
    }

    .students-page .students-field label {
        display: block;
        margin-bottom: .45rem;
        font-size: .78rem;
        font-weight: 700;
        color: var(--text-secondary, #475569);
    }

    .students-page .students-field .input {
        width: 100%;
        min-height: 2.65rem;
        border-radius: .65rem;
    }

    .students-page .students-search-wrap {
        position: relative;
    }

    .students-page .students-search-wrap input {
        padding-inline-start: 2.45rem;
    }

    .students-page .students-search-icon {
        position: absolute;
        inset-inline-start: .8rem;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        color: var(--students-muted);
        pointer-events: none;
    }

    .students-page .students-filter-actions {
        display: flex;
        align-items: center;
        gap: .5rem;
        min-height: 2.65rem;
    }

    .students-page .students-table-panel {
        overflow: hidden;
        border: 1px solid var(--students-border);
        border-radius: 1rem;
        background: var(--card-bg, var(--surface, #fff));
    }

    .students-page .students-table-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.15rem;
        border-bottom: 1px solid var(--students-border);
    }

    .students-page .students-table-heading h2 {
        margin: 0;
        font-size: .95rem;
        font-weight: 800;
    }

    .students-page .students-table-heading p {
        margin-top: .2rem;
        font-size: .75rem;
        color: var(--students-muted);
    }

    .students-page .students-result-count {
        white-space: nowrap;
        font-size: .75rem;
        font-weight: 650;
        color: var(--students-muted);
    }

    .students-page .students-table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    .students-page .students-table {
        width: 100%;
        min-width: 760px;
        border-collapse: separate;
        border-spacing: 0;
        font-size: .82rem;
    }

    .students-page .students-table thead th {
        padding: .85rem 1rem;
        text-align: start;
        white-space: nowrap;
        font-size: .7rem;
        font-weight: 800;
        letter-spacing: .025em;
        color: var(--students-muted);
        background: var(--table-header-bg, #f8fafc);
        border-bottom: 1px solid var(--students-border);
    }

    .students-page .students-table tbody td {
        padding: .9rem 1rem;
        border-bottom: 1px solid var(--students-border);
        vertical-align: middle;
    }

    .students-page .students-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .students-page .students-table tbody tr {
        transition: background .15s ease;
    }

    .students-page .students-table tbody tr:hover {
        background: rgba(148,163,184,.055);
    }

    .students-page .student-number {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: .78rem;
        font-weight: 750;
        color: var(--text-primary, #1e293b);
        white-space: nowrap;
    }

    .students-page .student-name {
        font-weight: 750;
        color: var(--text-primary, #1e293b);
        line-height: 1.5;
    }

    .students-page .student-program {
        color: var(--text-secondary, #475569);
    }

    .students-page .student-date {
        color: var(--students-muted);
        white-space: nowrap;
        font-size: .78rem;
    }

    .students-page .student-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: .35rem;
    }

    .students-page .student-delete-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2rem;
        min-height: 2rem;
        border: 1px solid var(--students-border);
        border-radius: .5rem;
        background: transparent;
        color: #dc2626;
        transition: background .15s ease, border-color .15s ease;
    }

    .students-page .student-delete-button:hover {
        background: rgba(220,38,38,.08);
        border-color: rgba(220,38,38,.3);
    }

    .students-page .students-empty-cell {
        padding: 3rem 1rem !important;
        text-align: center;
    }

    .students-page .students-pagination {
        padding: .9rem 1.15rem;
        border-top: 1px solid var(--students-border);
    }

    .students-page .students-pagination nav {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .75rem;
    }

    .students-page button:focus-visible,
    .students-page a:focus-visible,
    .students-page input:focus-visible,
    .students-page select:focus-visible {
        outline: 2px solid #0d9488;
        outline-offset: 2px;
    }

    .dark .students-page .students-filter-panel,
    .dark .students-page .students-table-panel {
        background: var(--card-bg, #111827);
    }

    .dark .students-page .students-table thead th {
        background: var(--table-header-bg, #1f2937);
    }

    .dark .students-page .students-table tbody tr:hover {
        background: rgba(255,255,255,.035);
    }

    @media (max-width: 1050px) {
        .students-page .students-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .students-page .students-filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 640px) {
        .students-page .students-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .students-page .students-heading-action,
        .students-page .students-heading-action a {
            width: 100%;
        }

        .students-page .students-filter-panel {
            padding: .9rem;
        }

        .students-page .students-filter-grid {
            grid-template-columns: 1fr;
            gap: .75rem;
        }

        .students-page .students-filter-actions {
            grid-column: auto;
        }

        .students-page .students-filter-actions > * {
            flex: 1;
        }

        .students-page .students-table-heading {
            padding: .9rem;
        }

        .students-page .students-pagination {
            padding: .8rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .students-page *,
        .students-page *::before,
        .students-page *::after {
            transition-duration: .01ms !important;
        }
    }
</style>

<div class="students-page">

    {{-- Page heading --}}
    <header class="students-heading">
        <div class="students-heading-copy">
            <x-page-header
                :title="__('students.title')"
                :subtitle="__('students.subtitle')"
            />
        </div>

        <div class="students-heading-action">
            <x-button variant="primary" :href="route('registrar.students.create')">
                <x-icon name="plus" :size="16" />
                <span class="ms-1">{{ __('students.actions.create') }}</span>
            </x-button>
        </div>
    </header>

    {{-- Filters --}}
    <section class="students-filter-panel">
        <div class="students-filter-top">
            <div class="students-filter-title">
                <x-icon name="search" :size="17" />
                <span>{{ __('students.filters.search') }}</span>

                @if ($activeFilters > 0)
                    <span class="students-filter-count">{{ $activeFilters }}</span>
                @endif
            </div>
        </div>

        <form method="GET" action="{{ route('registrar.students.index') }}">
            <div class="students-filter-grid">

                <div class="students-field">
                    <label for="student-search">{{ __('students.filters.search') }}</label>
                    <div class="students-search-wrap">
                        <span class="students-search-icon">
                            <x-icon name="search" :size="16" />
                        </span>
                        <input
                            id="student-search"
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="{{ __('students.filters.search_placeholder') }}"
                            class="input"
                        />
                    </div>
                </div>

                <div class="students-field">
                    <label for="student-program">{{ __('students.fields.program') }}</label>
                    <select id="student-program" name="program_id" class="input">
                        <option value="">{{ __('students.filters.all_programs') }}</option>
                        @foreach ($programs as $program)
                            <option
                                value="{{ $program->id }}"
                                @selected((int) request('program_id') === $program->id)
                            >
                                {{ $program->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="students-field">
                    <label for="student-status">{{ __('students.fields.status') }}</label>
                    <select id="student-status" name="status" class="input">
                        <option value="">{{ __('students.filters.all_statuses') }}</option>
                        @foreach (\App\Enums\StudentStatus::cases() as $st_)
                            <option
                                value="{{ $st_->value }}"
                                @selected(request('status') === $st_->value)
                            >
                                {{ __('students.statuses.' . $st_->value) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="students-filter-actions">
                    <x-button variant="primary" type="submit">
                        <x-icon name="search" :size="16" />
                        <span class="ms-1">{{ __('students.filters.apply') }}</span>
                    </x-button>

                    <x-button variant="secondary" :href="route('registrar.students.index')">
                        {{ __('students.filters.reset') }}
                    </x-button>
                </div>

            </div>
        </form>
    </section>

    {{-- Students table --}}
    <section class="students-table-panel">

        <div class="students-table-heading">
            <div>
                <h2>{{ __('students.title') }}</h2>
                <p>{{ __('students.subtitle') }}</p>
            </div>

            <span class="students-result-count">
                {{ $students->total() }}
            </span>
        </div>

        <div class="students-table-scroll">
            <table class="students-table">
                <thead>
                    <tr>
                        <th>{{ __('students.fields.student_number') }}</th>
                        <th>{{ __('students.fields.name') }}</th>
                        <th>{{ __('students.fields.program') }}</th>
                        <th>{{ __('students.fields.status') }}</th>
                        <th>{{ __('students.fields.enrollment_date') }}</th>
                        <th class="text-end">{{ __('students.fields.actions') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($students as $st)
                        @php
                            $sv = $st->status instanceof \BackedEnum
                                ? $st->status->value
                                : $st->status;
                        @endphp

                        <tr>
                            <td>
                                <span class="student-number">
                                    {{ $st->student_number }}
                                </span>
                            </td>

                            <td>
                                <span class="student-name">
                                    {{ $st->user?->name ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="student-program">
                                    {{ $st->program?->name ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <x-badge :color="match($sv) {
                                    'active'    => 'success',
                                    'suspended' => 'warning',
                                    'graduated' => 'info',
                                    'withdrawn' => 'danger',
                                    default     => 'primary',
                                }">
                                    {{ __('students.statuses.' . $sv) }}
                                </x-badge>
                            </td>

                            <td>
                                <span class="student-date">
                                    {{ $st->enrollment_date }}
                                </span>
                            </td>

                            <td class="text-end">
                                <div class="student-actions">

                                    <x-button
                                        variant="secondary"
                                        size="sm"
                                        :href="route('registrar.students.show', $st)"
                                        :title="__('students.actions.view')"
                                    >
                                        <x-icon name="eye" :size="16" />
                                    </x-button>

                                    <x-button
                                        variant="secondary"
                                        size="sm"
                                        :href="route('registrar.students.edit', $st)"
                                        :title="__('students.actions.edit')"
                                    >
                                        <x-icon name="pencil" :size="16" />
                                    </x-button>

                                    <form
                                        method="POST"
                                        action="{{ route('registrar.students.destroy', $st) }}"
                                        onsubmit="return confirm({{ json_encode(__('students.actions.confirm_delete')) }});"
                                        class="inline"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="student-delete-button"
                                            title="{{ __('students.actions.delete') }}"
                                            aria-label="{{ __('students.actions.delete') }}"
                                        >
                                            <x-icon name="trash" :size="16" />
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="students-empty-cell">
                                <x-empty-state
                                    icon="users"
                                    :title="__('students.empty.title')"
                                    :description="__('students.empty.description')"
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="students-pagination">
            {{ $students->links() }}
        </div>

    </section>

</div>
@endsection