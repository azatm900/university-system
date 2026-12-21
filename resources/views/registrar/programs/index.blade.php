@extends('layouts.app')

@section('title', __('programs.title'))

@section('content')
<div class="programs-page space-y-6">

    <style>
        .programs-page {
            --program-accent: #0d9488;
            --program-accent-dark: #115e59;
        }

        .programs-page .program-hero {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 20px;
            background: var(--surface);
            padding: 26px;
        }

        .programs-page .program-hero::after {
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

        .programs-page .program-hero-icon {
            display: flex;
            width: 48px;
            height: 48px;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: rgba(13, 148, 136, .11);
            color: var(--program-accent);
        }

        .programs-page .program-primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 43px;
            padding: 0 17px;
            border-radius: 11px;
            background: var(--program-accent);
            color: white;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s, transform .2s;
        }

        .programs-page .program-primary-button:hover {
            background: var(--program-accent-dark);
            transform: translateY(-1px);
        }

        .programs-page .program-stat {
            display: flex;
            align-items: center;
            gap: 15px;
            min-height: 108px;
            padding: 19px;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: var(--surface);
        }

        .programs-page .program-stat-icon {
            display: flex;
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: var(--surface-2);
            color: var(--program-accent);
        }

        .programs-page .program-table-wrap {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 17px;
            background: var(--surface);
        }

        .programs-page .program-table {
            width: 100%;
            min-width: 850px;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13px;
        }

        .programs-page .program-table thead th {
            padding: 15px 16px;
            background: var(--surface-2);
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            text-align: start;
        }

        .programs-page .program-table tbody td {
            padding: 16px;
            border-top: 1px solid var(--border);
            color: var(--text);
            vertical-align: middle;
        }

        .programs-page .program-table tbody tr {
            transition: background .15s;
        }

        .programs-page .program-table tbody tr:hover {
            background: var(--surface-2);
        }

        .programs-page .program-code {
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

        .programs-page .program-count {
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

        .programs-page .program-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border-radius: 999px;
            padding: 6px 10px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .programs-page .program-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .programs-page .program-status.active {
            background: rgba(34, 197, 94, .10);
            color: #16a34a;
        }

        .programs-page .program-status.inactive {
            background: rgba(239, 68, 68, .10);
            color: #dc2626;
        }

        .programs-page .program-action {
            display: inline-flex;
            width: 34px;
            height: 34px;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            color: var(--text-muted);
            transition: background .15s, color .15s;
        }

        .programs-page .program-action:hover {
            background: var(--surface-2);
            color: var(--text);
        }

        .programs-page .program-action.edit:hover {
            background: rgba(13, 148, 136, .10);
            color: var(--program-accent);
        }

        .programs-page .program-action.delete:hover {
            background: rgba(239, 68, 68, .10);
            color: #dc2626;
        }

        .programs-page .program-empty {
            padding: 55px 20px;
            text-align: center;
        }

        .programs-page .program-empty-icon {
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

        .programs-page .program-pagination {
            border-top: 1px solid var(--border);
            padding: 17px 20px;
        }

        @media (max-width: 640px) {
            .programs-page .program-hero {
                padding: 19px;
            }

            .programs-page .program-stat {
                min-height: 88px;
                padding: 14px;
            }
        }
    </style>

    {{-- Page header --}}
    <section class="program-hero">
        <div class="relative z-10 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="program-hero-icon">
                    <x-icon name="graduation-cap" size="25" />
                </div>

                <div>
                    <h1 class="text-xl font-extrabold tracking-tight text-[var(--text)] sm:text-2xl">
                        {{ __('programs.title') }}
                    </h1>
                    <p class="mt-1.5 text-sm text-[var(--text-muted)]">
                        {{ __('programs.subtitle') }}
                    </p>
                </div>
            </div>

            <a href="{{ route('registrar.programs.create') }}"
               class="program-primary-button self-start sm:self-auto">
                <x-icon name="plus" size="17" />
                {{ __('programs.add') }}
            </a>
        </div>
    </section>

    {{-- Statistics --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="program-stat">
            <div class="program-stat-icon">
                <x-icon name="graduation-cap" size="23" />
            </div>

            <div class="min-w-0">
                <p class="text-sm font-medium text-[var(--text-muted)]">
                    {{ __('programs.all_programs') }}
                </p>
                <p class="mt-1 text-2xl font-extrabold tabular-nums text-[var(--text)]">
                    {{ $programs->total() }}
                </p>
            </div>
        </div>

        <div class="program-stat">
            <div class="program-stat-icon">
                <x-icon name="check-circle" size="23" />
            </div>

            <div class="min-w-0">
                <p class="text-sm font-medium text-[var(--text-muted)]">
                    {{ __('programs.active') }}
                </p>
                <p class="mt-1 text-2xl font-extrabold tabular-nums text-[var(--text)]">
                    {{ $programs->getCollection()->where('is_active', true)->count() }}
                </p>
                <p class="mt-1 text-xs text-[var(--text-muted)]">
                    {{ __('programs.all_programs') }}
                </p>
            </div>
        </div>

    </section>

    {{-- Programs table --}}
    <section class="program-table-wrap">

        <div class="flex flex-col gap-2 border-b border-[var(--border)] px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-[var(--text)]">
                    {{ __('programs.title') }}
                </h2>

                <p class="mt-1 text-xs text-[var(--text-muted)]">
                    {{ __('programs.program_count') }}:
                    <span class="font-bold tabular-nums text-[var(--text)]">
                        {{ $programs->total() }}
                    </span>
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="program-table">
                <thead>
                    <tr>
                        <th class="w-16">#</th>
                        <th>{{ __('programs.code') }}</th>
                        <th>{{ __('programs.name') }}</th>
                        <th>{{ __('programs.degree_level') }}</th>
                        <th class="text-center">{{ __('programs.duration') }}</th>
                        <th class="text-center">{{ __('programs.courses_count') }}</th>
                        <th class="text-center">{{ __('programs.students_count') }}</th>
                        <th class="text-center">{{ __('programs.status') }}</th>
                        <th class="text-center">{{ __('programs.actions') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($programs as $prog)
                        @php
                            $degreeValue = $prog->degree_level instanceof \BackedEnum
                                ? $prog->degree_level->value
                                : $prog->degree_level;
                        @endphp

                        <tr>
                            <td class="text-xs font-medium text-[var(--text-muted)]">
                                {{ $prog->id }}
                            </td>

                            <td>
                                <span class="program-code">
                                    {{ $prog->code }}
                                </span>
                            </td>

                            <td>
                                <div class="font-bold text-[var(--text)]">
                                    {{ $prog->name }}
                                </div>

                                @if($prog->name_en)
                                    <div class="mt-1 text-xs text-[var(--text-muted)]">
                                        {{ $prog->name_en }}
                                    </div>
                                @endif
                            </td>

                            <td class="font-medium">
                                {{ __('programs.' . ($degreeValue ?? 'not_specified')) }}
                            </td>

                            <td class="text-center">
                                <span class="font-semibold tabular-nums">
                                    {{ $prog->duration_years }}
                                </span>
                                <span class="text-xs text-[var(--text-muted)]">
                                    {{ __('programs.years') }}
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="program-count">
                                    {{ $prog->courses_count }}
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="program-count">
                                    {{ $prog->students_count }}
                                </span>
                            </td>

                            <td class="text-center">
                                @if($prog->is_active)
                                    <span class="program-status active">
                                        {{ __('programs.active') }}
                                    </span>
                                @else
                                    <span class="program-status inactive">
                                        {{ __('programs.inactive') }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="flex items-center justify-center gap-1">

                                    <a href="{{ route('registrar.programs.show', $prog) }}"
                                       class="program-action"
                                       title="{{ __('programs.view') }}"
                                       aria-label="{{ __('programs.view') }}">
                                        <x-icon name="eye" size="17" />
                                    </a>

                                    <a href="{{ route('registrar.programs.edit', $prog) }}"
                                       class="program-action edit"
                                       title="{{ __('programs.edit') }}"
                                       aria-label="{{ __('programs.edit') }}">
                                        <x-icon name="pencil" size="17" />
                                    </a>

                                    <form action="{{ route('registrar.programs.destroy', $prog) }}"
                                          method="POST"
                                          onsubmit="return confirm(@js(__('programs.confirm_delete')))">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="program-action delete"
                                                title="{{ __('programs.delete') }}"
                                                aria-label="{{ __('programs.delete') }}">
                                            <x-icon name="trash" size="17" />
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="program-empty">
                                    <div class="program-empty-icon">
                                        <x-icon name="graduation-cap" size="27" />
                                    </div>

                                    <p class="mt-4 font-bold text-[var(--text)]">
                                        {{ __('programs.no_programs') }}
                                    </p>

                                    <a href="{{ route('registrar.programs.create') }}"
                                       class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-[var(--primary)] hover:underline">
                                        <x-icon name="plus" size="16" />
                                        {{ __('programs.add') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($programs->hasPages())
            <div class="program-pagination">
                {{ $programs->links() }}
            </div>
        @endif

    </section>

</div>
@endsection
