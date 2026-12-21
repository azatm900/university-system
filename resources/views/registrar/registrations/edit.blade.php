@extends('layouts.app')

@section('title', __('registrations.actions.edit'))

@section('content')
<div class="registration-edit space-y-6">

    <style>
        .registration-edit {
            color: var(--text);
        }

        .registration-edit .edit-panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        .registration-edit .edit-muted {
            color: var(--text-muted);
        }

        .registration-edit .edit-info {
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
        }

        .registration-edit .edit-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 12px;
            background: rgb(13 148 136 / 12%);
            color: #0d9488;
        }

        .registration-edit .edit-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .registration-edit .edit-value {
            color: var(--text);
            font-size: 15px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .registration-edit .edit-select {
            width: 100%;
            min-height: 46px;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface-2);
            color: var(--text);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .registration-edit .edit-select:focus {
            border-color: #0d9488;
            box-shadow: 0 0 0 3px rgb(13 148 136 / 12%);
        }

        .registration-edit .edit-footer {
            border-top: 1px solid var(--border);
            background: var(--surface-2);
        }

        @media (max-width: 640px) {
            .registration-edit .edit-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .registration-edit .edit-actions > * {
                width: 100%;
            }
        }
    </style>

    {{-- Page Header --}}
    <x-page-header
        :title="__('registrations.actions.edit')"
        :subtitle="__('registrations.singular') . ' #' . $registration->id"
    >
        <x-button
            variant="secondary"
            :href="route('registrar.registrations.index')"
        >
            <x-icon name="arrow-left" :size="16" />
            {{ __('registrations.actions.back') }}
        </x-button>
    </x-page-header>

    <form
        method="POST"
        action="{{ route('registrar.registrations.update', $registration) }}"
        class="edit-panel"
    >
        @csrf
        @method('PUT')

        {{-- Registration Information --}}
        <div class="p-5 sm:p-6">

            <div class="flex items-center gap-3 mb-6">
                <div class="edit-icon">
                    <x-icon name="clipboard-list" :size="21" />
                </div>

                <div>
                    <h2 class="text-lg font-bold">
                        {{ __('registrations.show.info') }}
                    </h2>

                    <p class="text-sm edit-muted mt-1">
                        {{ __('registrations.singular') }}
                        #{{ $registration->id }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                {{-- Student --}}
                <div class="edit-info">
                    <div class="flex items-center gap-2 mb-3">
                        <x-icon name="user" :size="18" />
                        <span class="edit-label mb-0">
                            {{ __('registrations.fields.student') }}
                        </span>
                    </div>

                    <p class="edit-value">
                        {{ $registration->student?->user?->name ?? '-' }}
                    </p>
                </div>

                {{-- Course --}}
                <div class="edit-info">
                    <div class="flex items-center gap-2 mb-3">
                        <x-icon name="book-open" :size="18" />
                        <span class="edit-label mb-0">
                            {{ __('registrations.fields.course') }}
                        </span>
                    </div>

                    <p class="edit-value">
                        {{ $registration->course?->name ?? '-' }}
                    </p>
                </div>

                {{-- Semester --}}
                <div class="edit-info">
                    <div class="flex items-center gap-2 mb-3">
                        <x-icon name="calendar" :size="18" />
                        <span class="edit-label mb-0">
                            {{ __('registrations.fields.semester') }}
                        </span>
                    </div>

                    <p class="edit-value">
                        {{ $registration->semester?->name ?? '-' }}
                    </p>
                </div>

            </div>

            {{-- Registration Status --}}
            <div class="mt-6">
                <label for="status" class="edit-label">
                    {{ __('registrations.fields.status') }}
                    <span class="text-red-500">*</span>
                </label>

                <select
                    id="status"
                    name="status"
                    class="edit-select"
                    required
                >
                    @foreach(\App\Enums\RegistrationStatus::cases() as $case)
                        <option
                            value="{{ $case->value }}"
                            @selected(
                                old(
                                    'status',
                                    $registration->status?->value ?? 'registered'
                                ) === $case->value
                            )
                        >
                            {{ __('registrations.statuses.' . $case->value) }}
                        </option>
                    @endforeach
                </select>

                @error('status')
                    <p class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

        </div>

        {{-- Form Actions --}}
        <div class="edit-footer p-5 sm:p-6">
            <div class="edit-actions flex items-center gap-3">

                <x-button type="submit" variant="primary">
                    <x-icon name="save" :size="16" />
                    {{ __('registrations.actions.save') }}
                </x-button>

                <x-button
                    variant="secondary"
                    :href="route('registrar.registrations.index')"
                >
                    <x-icon name="x" :size="16" />
                    {{ __('registrations.actions.cancel') }}
                </x-button>

            </div>
        </div>

    </form>

</div>
@endsection