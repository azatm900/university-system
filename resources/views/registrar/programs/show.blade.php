@extends('layouts.app')

@section('title', __('programs.show_title'))

@section('content')
@php
    $degreeValue = $program->degree_level instanceof \BackedEnum
        ? $program->degree_level->value
        : $program->degree_level;
@endphp

<div class="program-show-page space-y-6">

    <style>
        .program-show-page {
            --program-accent: #0d9488;
            --program-accent-dark: #115e59;
            --program-accent-soft: rgba(13, 148, 136, .09);
        }

        .program-show-page .program-identity {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 20px;
            background: var(--surface);
        }

        .program-show-page .identity-content {
            position: relative;
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 26px;
        }

        .program-show-page .program-symbol {
            display: flex;
            width: 64px;
            height: 64px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(13, 148, 136, .18);
            border-radius: 18px;
            background: var(--program-accent-soft);
            color: var(--program-accent);
        }

        .program-show-page .program-code {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: var(--surface-2);
            color: var(--text-muted);
            font-family: monospace;
            font-size: 12px;
            font-weight: 700;
            direction: ltr;
        }

        .program-show-page .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            width: fit-content;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .program-show-page .status-badge.active {
            background: rgba(22, 163, 74, .10);
            color: #16a34a;
        }

        .program-show-page .status-badge.inactive {
            background: rgba(239, 68, 68, .10);
            color: #dc2626;
        }

        .program-show-page .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .program-show-page .detail-panel {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: var(--surface);
        }

        .program-show-page .panel-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }

        .program-show-page .heading-icon {
            display: flex;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: var(--program-accent-soft);
            color: var(--program-accent);
        }

        .program-show-page .details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            padding: 8px 24px;
        }

        .program-show-page .detail-item {
            display: flex;
            flex-direction: column;
            gap: 9px;
            min-width: 0;
            padding: 18px 12px;
            border-bottom: 1px solid var(--border);
        }

        .program-show-page .detail-label {
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .program-show-page .detail-value {
            color: var(--text);
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .program-show-page .description-box {
            margin: 20px 24px 24px;
            padding: 18px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface-2);
        }

        .program-show-page .description-content {
            margin-top: 10px;
            color: var(--text);
            font-size: 13px;
            line-height: 1.9;
        }

        .program-show-page .stat-card {
            border: 1px solid var(--border);
            border-radius: 16px;
            background: var(--surface);
            padding: 19px;
            transition: border-color .2s ease, transform .2s ease;
        }

        .program-show-page .stat-card:hover {
            transform: translateY(-2px);
            border-color: rgba(13, 148, 136, .4);
        }

        .program-show-page .stat-icon {
            display: flex;
            width: 39px;
            height: 39px;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: var(--program-accent-soft);
            color: var(--program-accent);
        }

        @media (max-width: 640px) {
            .program-show-page .identity-content {
                align-items: flex-start;
                flex-direction: column;
                padding: 20px;
            }

            .program-show-page .details-grid {
                grid-template-columns: 1fr;
                padding: 8px 16px;
            }

            .program-show-page .panel-heading {
                padding: 17px;
            }

            .program-show-page .description-box {
                margin: 16px;
            }
        }
    </style>

    {{-- Page header --}}
    <x-page-header
        :title="$program->name"
        :subtitle="__('programs.show_title')"
    >
        <x-slot:actions>
            <x-button href="{{ route('registrar.programs.edit', $program) }}">
                <x-icon name="pencil" class="h-4 w-4" />
                {{ __('programs.edit') }}
            </x-button>

            <x-button href="{{ route('registrar.programs.index') }}" variant="secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                {{ __('programs.back') }}
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- Program identity --}}
    <section class="program-identity">
        <div class="identity-content">

            <div class="program-symbol">
                <x-icon name="graduation-cap" class="h-8 w-8" />
            </div>

            <div class="min-w-0 flex-1 space-y-3">

                <div class="flex flex-wrap items-center gap-2">
                    <span class="program-code">
                        {{ $program->code }}
                    </span>

                    @if($program->is_active)
                        <span class="status-badge active">
                            <span class="status-dot"></span>
                            {{ __('programs.active') }}
                        </span>
                    @else
                        <span class="status-badge inactive">
                            <span class="status-dot"></span>
                            {{ __('programs.inactive') }}
                        </span>
                    @endif
                </div>

                <div>
                    <h2 class="text-xl font-extrabold leading-relaxed text-[var(--text)]">
                        {{ $program->name }}
                    </h2>

                    @if($program->name_en)
                        <p dir="ltr" class="mt-1 text-sm text-[var(--text-muted)]">
                            {{ $program->name_en }}
                        </p>
                    @endif
                </div>

                <p class="text-xs text-[var(--text-muted)]">
                    {{ __('programs.program_id') }}:
                    <span class="font-bold text-[var(--text)]">{{ $program->id }}</span>
                </p>

            </div>
        </div>
    </section>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <div class="stat-card">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-[var(--text-muted)]">
                        {{ __('programs.courses_count') }}
                    </p>

                    <p class="mt-3 text-2xl font-extrabold tabular-nums text-[var(--text)]">
                        {{ $program->courses_count ?? $program->courses()->count() }}
                    </p>
                </div>

                <div class="stat-icon">
                    <x-icon name="book-open" class="h-5 w-5" />
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-[var(--text-muted)]">
                        {{ __('programs.students_count') }}
                    </p>

                    <p class="mt-3 text-2xl font-extrabold tabular-nums text-[var(--text)]">
                        {{ $program->students_count ?? $program->students()->count() }}
                    </p>
                </div>

                <div class="stat-icon">
                    <x-icon name="users" class="h-5 w-5" />
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-[var(--text-muted)]">
                        {{ __('programs.duration') }}
                    </p>

                    <p class="mt-3 text-2xl font-extrabold tabular-nums text-[var(--text)]">
                        {{ $program->duration_years }}
                        <span class="text-sm font-semibold text-[var(--text-muted)]">
                            {{ __('programs.years') }}
                        </span>
                    </p>
                </div>

                <div class="stat-icon">
                    <x-icon name="calendar-days" class="h-5 w-5" />
                </div>
            </div>
        </div>

    </div>

    {{-- Program overview --}}
    <section class="detail-panel">

        <div class="panel-heading">
            <div class="heading-icon">
                <x-icon name="graduation-cap" class="h-5 w-5" />
            </div>

            <div>
                <h3 class="font-bold text-[var(--text)]">
                    {{ __('programs.overview') }}
                </h3>

                <p class="mt-1 text-xs text-[var(--text-muted)]">
                    {{ __('programs.program_information') }}
                </p>
            </div>
        </div>

        <dl class="details-grid">

            <div class="detail-item">
                <dt class="detail-label">{{ __('programs.program_id') }}</dt>
                <dd class="detail-value tabular-nums">{{ $program->id }}</dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">{{ __('programs.code') }}</dt>
                <dd class="detail-value font-mono" dir="ltr">{{ $program->code }}</dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">{{ __('programs.name') }}</dt>
                <dd class="detail-value">{{ $program->name }}</dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">{{ __('programs.name_en') }}</dt>
                <dd dir="ltr" class="detail-value text-start">
                    {{ $program->name_en ?: '—' }}
                </dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">{{ __('programs.degree_level') }}</dt>
                <dd class="detail-value">
                    {{ __('programs.' . ($degreeValue ?? 'not_specified')) }}
                </dd>
            </div>

            <div class="detail-item">
                <dt class="detail-label">{{ __('programs.duration') }}</dt>
                <dd class="detail-value">
                    {{ $program->duration_years }}
                    {{ __('programs.years') }}
                </dd>
            </div>

        </dl>

        {{-- Description --}}
        <div class="description-box">
            <h4 class="detail-label">
                {{ __('programs.description') }}
            </h4>

            <div class="description-content whitespace-pre-line">
                {{ $program->description ?: '—' }}
            </div>
        </div>

    </section>

</div>
@endsection
