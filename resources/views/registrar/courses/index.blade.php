@extends('layouts.app')

@section('title', __('courses.title'))

@section('content')
<div class="courses-page space-y-6">

    <style>
        .courses-page {
            --course-accent: #0d9488;
            --course-accent-dark: #115e59;
        }

        .courses-page .course-hero {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 20px;
            background: var(--surface);
            padding: 26px;
        }

        .courses-page .course-hero::after {
            content: "";
            position: absolute;
            inset-inline-end: -45px;
            top: -75px;
            width: 190px;
            height: 190px;
            border: 1px solid var(--border);
            border-radius: 50%;
            pointer-events: none;
        }

        .courses-page .course-hero-icon {
            display: flex;
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: rgba(13, 148, 136, .11);
            color: var(--course-accent);
        }

        .courses-page .course-primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 43px;
            padding: 0 17px;
            border-radius: 11px;
            background: var(--course-accent);
            color: white;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s, transform .2s;
        }

        .courses-page .course-primary-button:hover {
            background: var(--course-accent-dark);
            transform: translateY(-1px);
        }

        .courses-page .course-filter-panel,
        .courses-page .course-table-wrap {
            border: 1px solid var(--border);
            border-radius: 17px;
            background: var(--surface);
        }

        .courses-page .course-filter-panel {
            padding: 20px;
        }

        .courses-page .course-field label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 700;
        }

        .courses-page .course-field input,
        .courses-page .course-field select {
            width: 100%;
            min-height: 42px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface);
            padding: 0 12px;
            color: var(--text);
            font-size: 13px;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .courses-page .course-field input:focus,
        .courses-page .course-field select:focus {
            border-color: var(--course-accent);
            box-shadow: 0 0 0 3px rgba(13, 148, 136, .10);
        }

        .courses-page .course-filter-button {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 9px;
            padding: 0 15px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: background .15s;
        }

        .courses-page .course-filter-primary {
            background: var(--course-accent);
            color: white;
        }

        .courses-page .course-filter-primary:hover {
            background: var(--course-accent-dark);
        }

        .courses-page .course-filter-secondary {
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text-muted);
        }

        .courses-page .course-filter-secondary:hover {
            background: var(--surface-2);
            color: var(--text);
        }

        .courses-page .course-table-wrap {
            overflow: hidden;
        }

        .courses-page .course-table {
            width: 100%;
            min-width: 1050px;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13px;
        }

        .courses-page .course-table thead th {
            padding: 15px 14px;
            background: var(--surface-2);
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            text-align: start;
        }

        .courses-page .course-table tbody td {
            padding: 15px 14px;
            border-top: 1px solid var(--border);
            color: var(--text);
            vertical-align: middle;
        }

        .courses-page .course-table tbody tr {
            transition: background .15s;
        }

        .courses-page .course-table tbody tr:hover {
            background: var(--surface-2);
        }

        .courses-page .course-code {
            display: inline-flex;
            align-items: center;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--surface-2);
            padding: 6px 9px;
            color: var(--text);
            font-family: monospace;
            font-size: 12px;
            font-weight: 700;
            direction: ltr;
        }

        .courses-page .course-name {
            font-weight: 700;
            line-height: 1.7;
        }

        .courses-page .course-number {
            display: inline-flex;
            min-width: 32px;
            height: 30px;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: var(--surface-2);
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .courses-page .course-type,
        .courses-page .course-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border-radius: 999px;
            padding: 6px 10px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .courses-page .course-type.compulsory {
            background: rgba(13, 148, 136, .11);
            color: #0d9488;
        }

        .courses-page .course-type.optional {
            background: rgba(59, 130, 246, .10);
            color: #3b82f6;
        }

        .courses-page .course-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .courses-page .course-status.active {
            background: rgba(34, 197, 94, .10);
            color: #16a34a;
        }

        .courses-page .course-status.inactive {
            background: rgba(239, 68, 68, .10);
            color: #dc2626;
        }

        .courses-page .course-action {
            display: inline-flex;
            width: 34px;
            height: 34px;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            border: 0;
            background: transparent;
            color: var(--text-muted);
            cursor: pointer;
            transition: background .15s, color .15s;
        }

        .courses-page .course-action:hover {
            background: var(--surface-2);
            color: var(--text);
        }

        .courses-page .course-action.edit:hover {
            background: rgba(13, 148, 136, .10);
            color: var(--course-accent);
        }

        .courses-page .course-action.delete:hover {
            background: rgba(239, 68, 68, .10);
            color: #dc2626;
        }

        .courses-page .course-empty {
            padding: 55px 20px;
            text-align: center;
        }

        .courses-page .course-empty-icon {
            display: flex;
            width: 58px;
            height: 58px;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            border-radius: 17px;
            background: var(--surface-2);
            color: var(--text-muted);
        }

        .courses-page .course-pagination {
            border-top: 1px solid var(--border);
            padding: 17px 20px;
        }

        @media (max-width: 640px) {
            .courses-page .course-hero {
                padding: 19px;
            }

            .courses-page .course-filter-panel {
                padding: 15px;
            }
        }
    </style>

    {{-- Page header --}}
    <section class="course-hero">
        <div class="relative z-10 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="course-hero-icon">
                    <x-icon name="book-open" size="25" />
                </div>

                <div>
                    <h1 class="text-xl font-extrabold tracking-tight text-[var(--text)] sm:text-2xl">
                        {{ __('courses.title') }}
                    </h1>
                    <p class="mt-1.5 text-sm text-[var(--text-muted)]">
                        {{ __('courses.subtitle') }}
                    </p>
                </div>
            </div>

            <a href="{{ route('registrar.courses.create') }}"
               class="course-primary-button self-start sm:self-auto">
                <x-icon name="plus" size="17" />
                {{ __('courses.actions.create') }}
            </a>
        </div>
    </section>

    {{-- Filters --}}
    <section class="course-filter-panel">
        <div class="mb-5 flex items-center gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[var(--surface-2)] text-[var(--text-muted)]">
                <x-icon name="sliders-horizontal" size="18" />
            </div>

            <div>
                <h2 class="text-sm font-bold text-[var(--text)]">
                    {{ __('courses.filters.search') }}
                </h2>
                <p class="mt-1 text-xs text-[var(--text-muted)]">
                    {{ __('courses.subtitle') }}
                </p>
            </div>
        </div>

        <form method="GET" action="{{ route('registrar.courses.index') }}"
              class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="course-field">
                <label for="course-search">
                    {{ __('courses.filters.search') }}
                </label>
                <input id="course-search" type="text" name="search"
                       value="{{ request('search') }}"
                       placeholder="{{ __('courses.filters.search_placeholder') }}">
            </div>

            <div class="course-field">
                <label for="course-program">
                    {{ __('courses.fields.program') }}
                </label>
                <select id="course-program" name="program_id">
                    <option value="">{{ __('courses.filters.all') }}</option>
                    @foreach($programs as $p)
                        <option value="{{ $p->id }}" @selected(request('program_id') == $p->id)>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="course-field">
                <label for="course-semester">
                    {{ __('courses.fields.semester_number') }}
                </label>
                <select id="course-semester" name="semester_number">
                    <option value="">{{ __('courses.filters.all') }}</option>
                    @for($i = 1; $i <= 4; $i++)
                        <option value="{{ $i }}" @selected(request('semester_number') == $i)>
                            {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="course-field">
                <label for="course-status">
                    {{ __('courses.fields.is_active') }}
                </label>
                <select id="course-status" name="is_active">
                    <option value="">{{ __('courses.filters.all') }}</option>
                    <option value="1" @selected(request('is_active') === '1')>
                        {{ __('courses.statuses.active') }}
                    </option>
                    <option value="0" @selected(request('is_active') === '0')>
                        {{ __('courses.statuses.inactive') }}
                    </option>
                </select>
            </div>

            <div class="flex flex-wrap items-center gap-2 sm:col-span-2 xl:col-span-4">
                <button type="submit" class="course-filter-button course-filter-primary">
                    <x-icon name="search" size="16" />
                    {{ __('common.search') ?? 'Search' }}
                </button>

                <a href="{{ route('registrar.courses.index') }}"
                   class="course-filter-button course-filter-secondary">
                    {{ __('common.reset') ?? 'Reset' }}
                </a>
            </div>
        </form>
    </section>

    {{-- Courses table --}}
    <section class="course-table-wrap">

        <div class="flex flex-col gap-2 border-b border-[var(--border)] px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-[var(--text)]">
                    {{ __('courses.title') }}
                </h2>
                <p class="mt-1 text-xs text-[var(--text-muted)]">
                    {{ __('courses.filters.all') }}:
                    <span class="font-bold tabular-nums text-[var(--text)]">
                        {{ $courses->total() }}
                    </span>
                </p>
            </div>

            <div class="text-xs text-[var(--text-muted)]">
                {{ $courses->count() }} / {{ $courses->total() }}
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="course-table">
                <thead>
                    <tr>
                        <th>{{ __('courses.fields.code') }}</th>
                        <th>{{ __('courses.fields.name') }}</th>
                        <th>{{ __('courses.fields.program') }}</th>
                        <th>{{ __('courses.fields.credit_hours') }}</th>
                        <th>{{ __('courses.fields.level') }}</th>
                        <th>{{ __('courses.fields.semester_number') }}</th>
                        <th>{{ __('courses.fields.course_type') }}</th>
                        <th>{{ __('courses.fields.is_active') }}</th>
                        <th>{{ __('common.actions') ?? 'Actions' }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courses as $course)
                        @php
                            $courseType = $course->course_type?->value ?? 'compulsory';
                        @endphp

                        <tr>
                            <td>
                                <span class="course-code">
                                    {{ $course->code }}
                                </span>
                            </td>

                            <td>
                                <div class="course-name">
                                    {{ $course->name }}
                                </div>
                            </td>

                            <td class="font-medium">
                                {{ $course->program?->name ?? '-' }}
                            </td>

                            <td>
                                <span class="course-number">
                                    {{ $course->credit_hours }}
                                </span>
                            </td>

                            <td class="font-medium">
                                {{ $course->level }}
                            </td>

                            <td>
                                <span class="course-number">
                                    {{ $course->semester_number }}
                                </span>
                            </td>

                            <td>
                                <span class="course-type {{ $courseType === 'compulsory' ? 'compulsory' : 'optional' }}">
                                    {{ __('courses.types.' . $courseType) }}
                                </span>
                            </td>

                            <td>
                                @if($course->is_active)
                                    <span class="course-status active">
                                        {{ __('courses.statuses.active') }}
                                    </span>
                                @else
                                    <span class="course-status inactive">
                                        {{ __('courses.statuses.inactive') }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('registrar.courses.show', $course) }}"
                                       class="course-action"
                                       title="{{ __('common.view') ?? 'View' }}"
                                       aria-label="{{ __('common.view') ?? 'View' }}">
                                        <x-icon name="eye" size="17" />
                                    </a>

                                    <a href="{{ route('registrar.courses.edit', $course) }}"
                                       class="course-action edit"
                                       title="{{ __('common.edit') ?? 'Edit' }}"
                                       aria-label="{{ __('common.edit') ?? 'Edit' }}">
                                        <x-icon name="pencil" size="17" />
                                    </a>

                                    <form method="POST"
                                          action="{{ route('registrar.courses.destroy', $course) }}"
                                          onsubmit="return confirm(@js(__('courses.messages.confirm_delete')))">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="course-action delete"
                                                title="{{ __('common.delete') ?? 'Delete' }}"
                                                aria-label="{{ __('common.delete') ?? 'Delete' }}">
                                            <x-icon name="trash" size="17" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="course-empty">
                                    <div class="course-empty-icon">
                                        <x-icon name="book-open" size="27" />
                                    </div>

                                    <p class="mt-4 font-bold text-[var(--text)]">
                                        {{ __('courses.empty.title') }}
                                    </p>

                                    <p class="mt-2 text-sm text-[var(--text-muted)]">
                                        {{ __('courses.empty.description') }}
                                    </p>

                                    <a href="{{ route('registrar.courses.create') }}"
                                       class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-[var(--primary)] hover:underline">
                                        <x-icon name="plus" size="16" />
                                        {{ __('courses.actions.create') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($courses->hasPages())
            <div class="course-pagination">
                {{ $courses->links() }}
            </div>
        @endif

    </section>

</div>
@endsection
