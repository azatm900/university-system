@extends('layouts.app')

@section('title', __('registrations.title'))

@section('content')
<div class="registrations-page space-y-6">

    <style>
        .registrations-page {
            color: var(--text);
        }

        .registrations-page .reg-panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
        }

        .registrations-page .reg-filter {
            background: var(--surface-2);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 10px;
            min-height: 42px;
            width: 100%;
            padding: 9px 12px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .registrations-page .reg-filter:focus {
            border-color: #0d9488;
            box-shadow: 0 0 0 3px rgb(13 148 136 / 12%);
        }

        .registrations-page .reg-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
            color: var(--text);
        }

        .registrations-page .reg-muted {
            color: var(--text-muted);
        }

        .registrations-page .reg-table {
            width: 100%;
            min-width: 1050px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .registrations-page .reg-table th {
            background: var(--surface-2);
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 700;
            text-align: start;
            white-space: nowrap;
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
        }

        .registrations-page .reg-table td {
            padding: 15px 16px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .registrations-page .reg-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .registrations-page .reg-table tbody tr {
            transition: background .18s;
        }

        .registrations-page .reg-table tbody tr:hover {
            background: var(--surface-2);
        }

        .registrations-page .reg-id {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 42px;
            padding: 5px 8px;
            border-radius: 8px;
            background: var(--surface-2);
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 700;
        }

        .registrations-page .reg-student-name,
        .registrations-page .reg-course-name {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
        }

        .registrations-page .reg-meta {
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--text-muted);
            font-size: 12px;
            margin-top: 5px;
        }

        .registrations-page .reg-actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .registrations-page .reg-actions form {
            margin: 0;
        }

        .registrations-page .reg-filter-actions {
            border-top: 1px solid var(--border);
        }

        .registrations-page .reg-count {
            color: var(--text-muted);
            font-size: 13px;
        }

        @media (max-width: 640px) {
            .registrations-page .reg-filter-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .registrations-page .reg-filter-actions > * {
                width: 100%;
            }
        }
    </style>

    {{-- Page Header --}}
    <x-page-header
        :title="__('registrations.title')"
        :subtitle="__('registrations.subtitle')"
    >
        <x-button variant="primary" :href="route('registrar.registrations.create')">
            <x-icon name="plus" :size="16" />
            {{ __('registrations.actions.create') }}
        </x-button>
    </x-page-header>

    {{-- Filters --}}
    <section class="reg-panel overflow-hidden">
        <div class="p-5 sm:p-6">

            <div class="flex items-center gap-3 mb-6">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-teal-50 text-teal-700 dark:bg-teal-900/30 dark:text-teal-300">
                    <x-icon name="filter" :size="19" />
                </div>

                <div>
                    <h3 class="font-bold text-base">
                        {{ __('registrations.filters.title') }}
                    </h3>
                    <p class="text-xs reg-muted mt-1">
                        {{ __('registrations.subtitle') }}
                    </p>
                </div>
            </div>

            <form
                method="GET"
                action="{{ route('registrar.registrations.index') }}"
                class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4"
            >
                {{-- Student Search --}}
                <div class="sm:col-span-2">
                    <label for="search" class="reg-label">
                        {{ __('registrations.fields.student') }}
                    </label>

                    <div class="relative">
                        <span class="absolute inset-y-0 start-3 flex items-center reg-muted pointer-events-none">
                            <x-icon name="search" :size="17" />
                        </span>

                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            class="reg-filter ps-10"
                            placeholder="ابحث باسم الطالب أو الرقم الجامعي..."
                        >
                    </div>
                </div>

                {{-- Student Filter --}}
                <div>
                    <label for="student_id" class="reg-label">
                        {{ __('registrations.fields.student') }}
                    </label>

                    <select id="student_id" name="student_id" class="reg-filter">
                        <option value="">
                            {{ __('registrations.filters.all') }}
                        </option>

                        @foreach($students as $st)
                            <option
                                value="{{ $st->id }}"
                                @selected(request('student_id') == $st->id)
                            >
                                {{ $st->display_name }}
                                @if($st->student_number)
                                    — {{ $st->student_number }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Course Filter --}}
                <div>
                    <label for="course_id" class="reg-label">
                        {{ __('registrations.fields.course') }}
                    </label>

                    <select id="course_id" name="course_id" class="reg-filter">
                        <option value="">
                            {{ __('registrations.filters.all') }}
                        </option>

                        @foreach($courses as $c)
                            <option
                                value="{{ $c->id }}"
                                @selected(request('course_id') == $c->id)
                            >
                                {{ $c->code }} — {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Semester Filter --}}
                <div>
                    <label for="semester_id" class="reg-label">
                        {{ __('registrations.fields.semester') }}
                    </label>

                    <select id="semester_id" name="semester_id" class="reg-filter">
                        <option value="">
                            {{ __('registrations.filters.all') }}
                        </option>

                        @foreach($semesters as $s)
                            <option
                                value="{{ $s->id }}"
                                @selected(request('semester_id') == $s->id)
                            >
                                {{ $s->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status Filter --}}
                <div>
                    <label for="status" class="reg-label">
                        {{ __('registrations.fields.status') }}
                    </label>

                    <select id="status" name="status" class="reg-filter">
                        <option value="">
                            {{ __('registrations.filters.all') }}
                        </option>

                        @foreach(\App\Enums\RegistrationStatus::cases() as $case)
                            <option
                                value="{{ $case->value }}"
                                @selected(request('status') === $case->value)
                            >
                                {{ __('registrations.statuses.' . $case->value) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Actions --}}
                <div class="sm:col-span-2 xl:col-span-4 reg-filter-actions pt-5 mt-1 flex flex-wrap items-center gap-2">
                    <x-button type="submit" variant="primary" size="sm">
                        <x-icon name="search" :size="16" />
                        {{ __('common.search') ?? 'Search' }}
                    </x-button>

                    <x-button
                        variant="secondary"
                        size="sm"
                        :href="route('registrar.registrations.index')"
                    >
                        <x-icon name="rotate-ccw" :size="16" />
                        {{ __('common.reset') ?? 'Reset' }}
                    </x-button>
                </div>
            </form>
        </div>
    </section>

    {{-- Registrations Table --}}
    <x-table-wrapper>
        @if($registrations->isEmpty())

            <x-empty-state
                icon="clipboard-list"
                :title="__('registrations.empty.title')"
                :description="__('registrations.empty.description')"
            />

        @else

            <div class="overflow-x-auto">
                <table class="reg-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('registrations.fields.student') }}</th>
                            <th>{{ __('registrations.fields.course') }}</th>
                            <th>{{ __('registrations.fields.semester') }}</th>
                            <th>{{ __('registrations.fields.registered_at') }}</th>
                            <th>{{ __('registrations.fields.status') }}</th>
                            <th>{{ __('common.actions') ?? 'Actions' }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($registrations as $reg)
                            <tr>

                                {{-- Registration ID --}}
                                <td>
                                    <span class="reg-id">#{{ $reg->id }}</span>
                                </td>

                                {{-- Student Information --}}
                                <td>
                                    <div class="min-w-[190px]">
                                        <div class="reg-student-name">
                                            {{ $reg->student?->display_name ?? '-' }}
                                        </div>

                                        <div class="reg-meta">
                                            <x-icon name="id-card" :size="13" />
                                            {{ $reg->student?->student_number ?? '-' }}
                                        </div>

                                        <div class="reg-meta">
                                            <x-icon name="graduation-cap" :size="13" />
                                            {{ $reg->student?->program?->name ?? '-' }}
                                        </div>
                                    </div>
                                </td>

                                {{-- Course Information --}}
                                <td>
                                    <div class="min-w-[200px]">
                                        <div class="reg-student-name">
                                            {{ $reg->course?->code ?? '-' }}
                                        </div>

                                        <div class="reg-course-name mt-1">
                                            {{ $reg->course?->name ?? '-' }}
                                        </div>

                                        <div class="reg-meta">
                                            {{ $reg->course?->program?->name ?? '-' }}
                                        </div>

                                        @if($reg->course?->level)
                                            <div class="reg-meta">
                                                <x-icon name="layers" :size="13" />
                                                {{ __('courses.fields.level') }}:
                                                {{ $reg->course->level }}
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                {{-- Semester --}}
                                <td class="whitespace-nowrap">
                                    <span class="text-sm font-semibold">
                                        {{ $reg->semester?->name ?? '-' }}
                                    </span>
                                </td>

                                {{-- Registration Date --}}
                                <td class="whitespace-nowrap">
                                    <span class="text-sm reg-muted">
                                        {{ $reg->registered_at?->format('Y-m-d') ?? '-' }}
                                    </span>
                                </td>

                                {{-- Registration Status --}}
                                <td>
                                    <x-badge
                                        :color="match($reg->status?->value) {
                                            'completed' => 'success',
                                            'dropped' => 'warning',
                                            default => 'primary'
                                        }"
                                    >
                                        {{ __('registrations.statuses.' . ($reg->status?->value ?? 'registered')) }}
                                    </x-badge>
                                </td>

                                {{-- Actions --}}
                                <td>
                                    <div class="reg-actions">

                                        <x-button
                                            variant="secondary"
                                            size="sm"
                                            :href="route('registrar.registrations.show', $reg)"
                                        >
                                            <x-icon name="eye" :size="16" />
                                        </x-button>

                                        <x-button
                                            variant="secondary"
                                            size="sm"
                                            :href="route('registrar.registrations.edit', $reg)"
                                        >
                                            <x-icon name="pencil" :size="16" />
                                        </x-button>

                                        <form
                                            method="POST"
                                            action="{{ route('registrar.registrations.destroy', $reg) }}"
                                            onsubmit="return confirm('{{ __('registrations.messages.confirm_delete') }}')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <x-button
                                                type="submit"
                                                variant="secondary"
                                                size="sm"
                                            >
                                                <x-icon name="trash" :size="16" />
                                            </x-button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <x-slot name="footer">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <p class="reg-count">
                        {{ $registrations->firstItem() ?? 0 }}
                        -
                        {{ $registrations->lastItem() ?? 0 }}
                        / {{ $registrations->total() }}
                    </p>

                    {{ $registrations->links() }}
                </div>
            </x-slot>

        @endif
    </x-table-wrapper>

</div>
@endsection
