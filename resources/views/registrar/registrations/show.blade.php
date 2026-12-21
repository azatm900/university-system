@extends('layouts.app')

@section('title', __('registrations.singular') . ' #' . $registration->id)

@section('content')
<div class="registration-show-page space-y-6">

    <style>
        .registration-show-page {
            color: var(--text);
        }

        .registration-show-page .rs-panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        .registration-show-page .rs-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }

        .registration-show-page .rs-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 11px;
            background: rgb(13 148 136 / 10%);
            color: #0d9488;
        }

        .registration-show-page .rs-section-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
        }

        .registration-show-page .rs-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            padding: 24px;
        }

        .registration-show-page .rs-result-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .registration-show-page .rs-item {
            padding: 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--surface-2);
            min-width: 0;
        }

        .registration-show-page .rs-label {
            font-size: 12px;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 7px;
        }

        .registration-show-page .rs-value {
            font-size: 15px;
            font-weight: 650;
            color: var(--text);
            overflow-wrap: anywhere;
        }

        .registration-show-page .rs-meta {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 5px;
        }

        .registration-show-page .rs-empty {
            padding: 24px;
        }

        @media (max-width: 768px) {
            .registration-show-page .rs-details,
            .registration-show-page .rs-result-grid {
                grid-template-columns: 1fr;
                padding: 16px;
                gap: 12px;
            }

            .registration-show-page .rs-heading {
                padding: 16px;
            }

            .registration-show-page .rs-empty {
                padding: 16px;
            }
        }
    </style>

    {{-- Page Header --}}
    <x-page-header
        :title="__('registrations.show.info')"
        :subtitle="__('registrations.singular') . ' #' . $registration->id"
    >
        <x-button
            variant="secondary"
            :href="route('registrar.registrations.edit', $registration)"
        >
            <x-icon name="pencil" :size="16" />
            {{ __('registrations.actions.edit') }}
        </x-button>

        <x-button
            variant="secondary"
            :href="route('registrar.registrations.index')"
        >
            {{ __('registrations.actions.back') }}
        </x-button>
    </x-page-header>

    {{-- Registration Information --}}
    <section class="rs-panel">
        <div class="rs-heading">
            <div class="rs-icon">
                <x-icon name="clipboard-list" :size="20" />
            </div>

            <h2 class="rs-section-title">
                {{ __('registrations.show.info') }}
            </h2>
        </div>

        <div class="rs-details">

            {{-- Student --}}
            <div class="rs-item">
                <p class="rs-label">
                    {{ __('registrations.fields.student') }}
                </p>

                <p class="rs-value">
                    {{ $registration->student?->user?->name ?? '-' }}
                </p>
            </div>

            {{-- Course --}}
            <div class="rs-item">
                <p class="rs-label">
                    {{ __('registrations.fields.course') }}
                </p>

                <p class="rs-value">
                    {{ $registration->course?->code ?? '-' }}
                    — {{ $registration->course?->name ?? '-' }}
                </p>

                @if($registration->course?->program)
                    <p class="rs-meta">
                        {{ $registration->course->program->name }}
                    </p>
                @endif
            </div>

            {{-- Semester --}}
            <div class="rs-item">
                <p class="rs-label">
                    {{ __('registrations.fields.semester') }}
                </p>

                <p class="rs-value">
                    {{ $registration->semester?->name ?? '-' }}
                </p>
            </div>

            {{-- Registration Date --}}
            <div class="rs-item">
                <p class="rs-label">
                    {{ __('registrations.fields.registered_at') }}
                </p>

                <p class="rs-value">
                    {{ $registration->registered_at?->format('Y-m-d') ?? '-' }}
                </p>
            </div>

            {{-- Registration Status --}}
            <div class="rs-item">
                <p class="rs-label">
                    {{ __('registrations.fields.status') }}
                </p>

                <x-badge
                    :color="match($registration->status?->value) {
                        'completed' => 'success',
                        'dropped' => 'warning',
                        default => 'primary'
                    }"
                >
                    {{ __('registrations.statuses.' . ($registration->status?->value ?? 'registered')) }}
                </x-badge>
            </div>

        </div>
    </section>

    {{-- Result Information --}}
    <section class="rs-panel">
        <div class="rs-heading">
            <div class="rs-icon">
                <x-icon name="layers" :size="20" />
            </div>

            <h2 class="rs-section-title">
                {{ __('registrations.show.result') }}
            </h2>
        </div>

        @if($registration->result)

            <div class="rs-details rs-result-grid">

                {{-- Score --}}
                <div class="rs-item">
                    <p class="rs-label">
                        {{ __('registrations.fields.result') }}
                    </p>

                    <p class="rs-value">
                        {{ $registration->result->score ?? '—' }}
                    </p>
                </div>

                {{-- Grade --}}
                <div class="rs-item">
                    <p class="rs-label">Grade</p>

                    <p class="rs-value">
                        {{ $registration->result->grade ?? '—' }}
                    </p>
                </div>

                {{-- Publication Status --}}
                <div class="rs-item">
                    <p class="rs-label">Published</p>

                    <x-badge
                        :color="($registration->result->is_published ?? false) ? 'success' : 'warning'"
                    >
                        {{ ($registration->result->is_published ?? false) ? 'Yes' : 'No' }}
                    </x-badge>
                </div>

            </div>

        @else

            <div class="rs-empty">
                <x-empty-state
                    icon="clipboard-list"
                    :title="__('registrations.show.no_result')"
                />
            </div>

        @endif
    </section>

</div>
@endsection