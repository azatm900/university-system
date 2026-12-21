@extends('layouts.app')

@section('title', $course->name)

@section('content')
<div class="course-show-page" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <style>
        .course-show-page {
            --course-surface: var(--surface, #ffffff);
            --course-surface-2: var(--surface-2, #f8fafc);
            --course-border: var(--border, #e2e8f0);
            --course-text: var(--text, #0f172a);
            --course-muted: var(--text-muted, #64748b);
            color: var(--course-text);
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .course-show-page * { box-sizing: border-box; }

        .course-show-page .course-hero {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 26px;
            border: 1px solid var(--course-border);
            border-radius: 16px;
            background: var(--course-surface);
        }

        .course-show-page .course-hero-main {
            display: flex;
            align-items: center;
            gap: 17px;
            min-width: 0;
        }

        .course-show-page .course-symbol {
            width: 58px;
            height: 58px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 15px;
            color: #0d9488;
            background: rgba(13, 148, 136, .11);
        }

        .course-show-page .course-symbol svg {
            width: 29px;
            height: 29px;
        }

        .course-show-page .course-eyebrow {
            margin: 0 0 5px;
            color: var(--course-muted);
            font-size: 12px;
            font-weight: 700;
        }

        .course-show-page .course-title {
            margin: 0;
            color: var(--course-text);
            font-size: clamp(20px, 3vw, 27px);
            font-weight: 800;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .course-show-page .course-code {
            margin: 5px 0 0;
            color: var(--course-muted);
            font-family: monospace;
            font-size: 13px;
            direction: ltr;
            text-align: inherit;
        }

        .course-show-page .course-hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            flex-shrink: 0;
        }

        .course-show-page .course-btn {
            min-height: 39px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 15px;
            border: 1px solid var(--course-border);
            border-radius: 9px;
            color: var(--course-text);
            background: var(--course-surface);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: .18s ease;
        }

        .course-show-page .course-btn:hover {
            border-color: #0d9488;
            color: #0d9488;
            background: rgba(13, 148, 136, .06);
        }

        .course-show-page .course-btn-primary {
            border-color: #0d9488;
            color: #fff;
            background: #0d9488;
        }

        .course-show-page .course-btn-primary:hover {
            color: #fff;
            background: #0f766e;
        }

        .course-show-page .course-btn svg {
            width: 16px;
            height: 16px;
        }

        .course-show-page .course-panel {
            overflow: hidden;
            border: 1px solid var(--course-border);
            border-radius: 14px;
            background: var(--course-surface);
        }

        .course-show-page .course-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 21px;
            border-bottom: 1px solid var(--course-border);
        }

        .course-show-page .course-panel-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            color: var(--course-text);
            font-size: 15px;
            font-weight: 800;
        }

        .course-show-page .course-panel-heading svg {
            width: 19px;
            height: 19px;
            color: #0d9488;
        }

        .course-show-page .course-panel-body {
            padding: 22px;
        }

        .course-show-page .course-info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0;
        }

        .course-show-page .course-info-item {
            min-width: 0;
            padding: 17px 15px;
            border-bottom: 1px solid var(--course-border);
        }

        .course-show-page .course-info-item:nth-child(3n + 1) {
            padding-inline-start: 0;
        }

        .course-show-page .course-info-item:nth-child(3n) {
            padding-inline-end: 0;
        }

        .course-show-page .course-info-label {
            margin: 0 0 8px;
            color: var(--course-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .course-show-page .course-info-value {
            margin: 0;
            color: var(--course-text);
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .course-show-page .course-info-value.code-value {
            font-family: monospace;
            direction: ltr;
            text-align: inherit;
        }

        .course-show-page .course-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .course-show-page .course-status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .course-show-page .course-status-active {
            color: #047857;
            background: rgba(16, 185, 129, .12);
        }

        .course-show-page .course-status-inactive {
            color: #b91c1c;
            background: rgba(239, 68, 68, .10);
        }

        .course-show-page .course-type {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            border-radius: 7px;
            color: #0d9488;
            background: rgba(13, 148, 136, .10);
            font-size: 12px;
            font-weight: 700;
        }

        .course-show-page .course-description {
            grid-column: 1 / -1;
            padding: 19px 0 0;
            border-bottom: 0;
        }

        .course-show-page .course-description-text {
            margin: 0;
            color: var(--course-text);
            font-size: 14px;
            line-height: 1.9;
            font-weight: 500;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .course-show-page .course-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .course-show-page .course-table {
            width: 100%;
            min-width: 680px;
            border-collapse: collapse;
            text-align: start;
        }

        .course-show-page .course-table th {
            padding: 13px 17px;
            color: var(--course-muted);
            background: var(--course-surface-2);
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .course-show-page .course-table td {
            padding: 15px 17px;
            border-top: 1px solid var(--course-border);
            color: var(--course-text);
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
        }

        .course-show-page .course-table tbody tr {
            transition: background .15s ease;
        }

        .course-show-page .course-table tbody tr:hover {
            background: var(--course-surface-2);
        }

        .course-show-page .course-student-name {
            font-weight: 700;
        }

        .course-show-page .course-registration-status {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .course-show-page .registration-completed {
            color: #047857;
            background: rgba(16, 185, 129, .12);
        }

        .course-show-page .registration-dropped {
            color: #b45309;
            background: rgba(245, 158, 11, .13);
        }

        .course-show-page .registration-default {
            color: #0d9488;
            background: rgba(13, 148, 136, .11);
        }

        .course-show-page .course-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 42px 20px;
            text-align: center;
        }

        .course-show-page .course-empty-icon {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            margin-bottom: 13px;
            border-radius: 15px;
            color: var(--course-muted);
            background: var(--course-surface-2);
        }

        .course-show-page .course-empty-icon svg {
            width: 25px;
            height: 25px;
        }

        .course-show-page .course-empty-title {
            margin: 0;
            color: var(--course-text);
            font-size: 14px;
            font-weight: 700;
        }

        @media (max-width: 800px) {
            .course-show-page .course-info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .course-show-page .course-info-item:nth-child(3n + 1),
            .course-show-page .course-info-item:nth-child(3n) {
                padding-inline: 12px;
            }

            .course-show-page .course-info-item:nth-child(2n + 1) {
                padding-inline-start: 0;
            }

            .course-show-page .course-info-item:nth-child(2n) {
                padding-inline-end: 0;
            }
        }

        @media (max-width: 600px) {
            .course-show-page { gap: 15px; }

            .course-show-page .course-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 19px;
            }

            .course-show-page .course-hero-main {
                align-items: flex-start;
            }

            .course-show-page .course-symbol {
                width: 47px;
                height: 47px;
                border-radius: 12px;
            }

            .course-show-page .course-symbol svg {
                width: 24px;
                height: 24px;
            }

            .course-show-page .course-hero-actions {
                width: 100%;
            }

            .course-show-page .course-btn {
                flex: 1;
            }

            .course-show-page .course-panel-header {
                padding: 15px;
            }

            .course-show-page .course-panel-body {
                padding: 13px;
            }

            .course-show-page .course-info-grid {
                grid-template-columns: 1fr 1fr;
            }

            .course-show-page .course-info-item {
                padding: 14px 9px;
            }

            .course-show-page .course-info-item:nth-child(3n + 1),
            .course-show-page .course-info-item:nth-child(3n) {
                padding-inline: 9px;
            }

            .course-show-page .course-info-item:nth-child(2n + 1) {
                padding-inline-start: 0;
            }

            .course-show-page .course-info-item:nth-child(2n) {
                padding-inline-end: 0;
            }

            .course-show-page .course-description {
                grid-column: 1 / -1;
            }
        }
    </style>

    <header class="course-hero">
        <div class="course-hero-main">
            <div class="course-symbol">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                    <path d="M8 7h8M8 11h8"/>
                </svg>
            </div>

            <div>
                <p class="course-eyebrow">{{ __('courses.show.info') }}</p>
                <h1 class="course-title">{{ $course->name }}</h1>
                <p class="course-code">{{ $course->code }}</p>
            </div>
        </div>

        <div class="course-hero-actions">
            <a href="{{ route('registrar.courses.edit', $course) }}" class="course-btn course-btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 20h9"/>
                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                </svg>
                {{ __('courses.actions.edit') }}
            </a>

            <a href="{{ route('registrar.courses.index') }}" class="course-btn">
                {{ __('courses.actions.back') }}
            </a>
        </div>
    </header>

    <section class="course-panel">
        <div class="course-panel-header">
            <h2 class="course-panel-heading">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5M12 8h.01"/>
                </svg>
                {{ __('courses.show.info') }}
            </h2>
        </div>

        <div class="course-panel-body">
            <div class="course-info-grid">
                <div class="course-info-item">
                    <p class="course-info-label">{{ __('courses.fields.code') }}</p>
                    <p class="course-info-value code-value">{{ $course->code }}</p>
                </div>

                <div class="course-info-item">
                    <p class="course-info-label">{{ __('courses.fields.name') }}</p>
                    <p class="course-info-value">{{ $course->name }}</p>
                </div>

                <div class="course-info-item">
                    <p class="course-info-label">{{ __('courses.fields.program') }}</p>
                    <p class="course-info-value">{{ $course->program?->name ?? '-' }}</p>
                </div>

                <div class="course-info-item">
                    <p class="course-info-label">{{ __('courses.fields.credit_hours') }}</p>
                    <p class="course-info-value">{{ $course->credit_hours }}</p>
                </div>

                <div class="course-info-item">
                    <p class="course-info-label">{{ __('courses.fields.level') }}</p>
                    <p class="course-info-value">{{ $course->level }}</p>
                </div>

                <div class="course-info-item">
                    <p class="course-info-label">{{ __('courses.fields.semester_number') }}</p>
                    <p class="course-info-value">{{ $course->semester_number }}</p>
                </div>

                <div class="course-info-item">
                    <p class="course-info-label">{{ __('courses.fields.course_type') }}</p>
                    <p class="course-info-value">
                        <span class="course-type">
                            {{ __('courses.types.' . ($course->course_type?->value ?? 'compulsory')) }}
                        </span>
                    </p>
                </div>

                <div class="course-info-item">
                    <p class="course-info-label">{{ __('courses.fields.is_active') }}</p>
                    <p class="course-info-value">
                        <span class="course-status {{ $course->is_active ? 'course-status-active' : 'course-status-inactive' }}">
                            <span class="course-status-dot"></span>
                            {{ $course->is_active ? __('courses.statuses.active') : __('courses.statuses.inactive') }}
                        </span>
                    </p>
                </div>

                @if($course->description)
                    <div class="course-info-item course-description">
                        <p class="course-info-label">{{ __('courses.fields.description') }}</p>
                        <p class="course-description-text">{{ $course->description }}</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="course-panel">
        <div class="course-panel-header">
            <h2 class="course-panel-heading">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="10" cy="7" r="4"/>
                    <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                {{ __('courses.show.registrations') }}
            </h2>
        </div>

        @if($course->registrations->isEmpty())
            <div class="course-empty">
                <div class="course-empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 6h13M8 12h13M8 18h13"/>
                        <path d="M3 6h.01M3 12h.01M3 18h.01"/>
                    </svg>
                </div>
                <p class="course-empty-title">{{ __('courses.show.no_registrations') }}</p>
            </div>
        @else
            <div class="course-table-wrap">
                <table class="course-table">
                    <thead>
                        <tr>
                            <th>{{ __('registrations.fields.student') }}</th>
                            <th>{{ __('registrations.fields.semester') }}</th>
                            <th>{{ __('registrations.fields.registered_at') }}</th>
                            <th>{{ __('registrations.fields.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($course->registrations as $reg)
                            <tr>
                                <td class="course-student-name">
                                    {{ $reg->student?->user?->name ?? '-' }}
                                </td>
                                <td>{{ $reg->semester?->name ?? '-' }}</td>
                                <td>{{ $reg->registered_at?->format('Y-m-d') ?? '-' }}</td>
                                <td>
                                    @php
                                        $registrationStatus = $reg->status?->value ?? 'registered';
                                        $registrationStatusClass = match($registrationStatus) {
                                            'completed' => 'registration-completed',
                                            'dropped' => 'registration-dropped',
                                            default => 'registration-default',
                                        };
                                    @endphp

                                    <span class="course-registration-status {{ $registrationStatusClass }}">
                                        {{ __('registrations.statuses.' . $registrationStatus) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
