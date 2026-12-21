@extends('layouts.app')

@section('title', __('programs.create_title'))

@section('content')
<div class="program-create-page space-y-6">

    <x-page-header
        :title="__('programs.create_title')"
        :subtitle="__('programs.create_subtitle')"
    >
        <x-slot:actions>
            <x-button href="{{ route('registrar.programs.index') }}" variant="secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                {{ __('programs.back') }}
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <style>
        .program-create-page {
            --program-accent: #0d9488;
            --program-accent-dark: #115e59;
            --program-accent-soft: rgba(13, 148, 136, .09);
        }

        .program-create-page .create-panel {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: var(--surface);
            transition: border-color .2s ease;
        }

        .program-create-page .create-panel:hover {
            border-color: color-mix(in srgb, var(--program-accent) 35%, var(--border));
        }

        .program-create-page .panel-heading {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }

        .program-create-page .panel-number {
            display: flex;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: var(--program-accent-soft);
            color: var(--program-accent);
            font-size: 14px;
            font-weight: 800;
        }

        .program-create-page .panel-body {
            padding: 24px;
        }

        .program-create-page .field-group {
            display: flex;
            min-width: 0;
            flex-direction: column;
            gap: 9px;
        }

        .program-create-page .field-label {
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
        }

        .program-create-page .required-mark {
            color: #ef4444;
            margin-inline-start: 3px;
        }

        .program-create-page .field-control {
            width: 100%;
            min-height: 46px;
            padding: 11px 14px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: var(--surface);
            color: var(--text);
            font-family: inherit;
            font-size: 13px;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .program-create-page .field-control::placeholder {
            color: var(--text-muted);
            opacity: .75;
        }

        .program-create-page .field-control:hover {
            border-color: color-mix(in srgb, var(--program-accent) 45%, var(--border));
        }

        .program-create-page .field-control:focus {
            outline: none;
            border-color: var(--program-accent);
            box-shadow: 0 0 0 3px rgba(13, 148, 136, .13);
        }

        .program-create-page .field-control.is-invalid {
            border-color: #ef4444;
        }

        .program-create-page textarea.field-control {
            min-height: 120px;
            resize: vertical;
            line-height: 1.8;
        }

        .program-create-page .field-hint {
            color: var(--text-muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .program-create-page .field-error {
            color: #dc2626;
            font-size: 11px;
            font-weight: 600;
        }

        .dark .program-create-page .field-error {
            color: #f87171;
        }

        .program-create-page .status-option {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 17px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
            cursor: pointer;
            transition: border-color .2s ease, background .2s ease;
        }

        .program-create-page .status-option:hover {
            border-color: var(--program-accent);
            background: var(--program-accent-soft);
        }

        .program-create-page .status-option input {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            accent-color: var(--program-accent);
        }

        .program-create-page .status-indicator {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #16a34a;
        }

        .program-create-page .form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 8px;
        }

        .program-create-page .error-summary {
            border: 1px solid rgba(239, 68, 68, .3);
            border-radius: 14px;
            background: rgba(239, 68, 68, .07);
            padding: 17px 20px;
        }

        .program-create-page .error-summary li {
            margin-top: 5px;
        }

        @media (max-width: 640px) {
            .program-create-page .panel-heading {
                padding: 16px;
            }

            .program-create-page .panel-body {
                padding: 17px;
            }

            .program-create-page .form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .program-create-page .form-actions > * {
                width: 100%;
            }
        }
    </style>

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="error-summary" role="alert">
            <div class="flex items-center gap-2 font-bold text-red-700 dark:text-red-400">
                <x-icon name="circle" class="h-4 w-4" />
                <span>{{ __('programs.required_fields') }}</span>
            </div>

            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700 dark:text-red-400">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('registrar.programs.store') }}"
          class="space-y-5">

        @csrf

        {{-- Section 01: Program information --}}
        <section class="create-panel">

            <div class="panel-heading">
                <div class="panel-number">01</div>

                <div class="min-w-0">
                    <h3 class="font-bold text-[var(--text)]">
                        {{ __('programs.program_information') }}
                    </h3>

                    <p class="mt-1 text-xs text-[var(--text-muted)]">
                        {{ __('programs.required_fields') }}
                    </p>
                </div>
            </div>

            <div class="panel-body">
                <div class="grid grid-cols-1 gap-x-6 gap-y-5 md:grid-cols-2">

                    {{-- Program code --}}
                    <div class="field-group">
                        <label for="code" class="field-label">
                            {{ __('programs.code') }}
                            <span class="required-mark">*</span>
                        </label>

                        <input
                            id="code"
                            name="code"
                            type="text"
                            value="{{ old('code') }}"
                            required
                            maxlength="20"
                            autocomplete="off"
                            placeholder="{{ __('programs.program_code_hint') }}"
                            class="field-control @error('code') is-invalid @enderror"
                        >

                        <p class="field-hint">
                            {{ __('programs.program_code_hint') }}
                        </p>

                        @error('code')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Arabic name --}}
                    <div class="field-group">
                        <label for="name" class="field-label">
                            {{ __('programs.name') }}
                            <span class="required-mark">*</span>
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            maxlength="200"
                            class="field-control @error('name') is-invalid @enderror"
                        >

                        @error('name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- English name --}}
                    <div class="field-group md:col-span-2">
                        <label for="name_en" class="field-label">
                            {{ __('programs.name_en') }}
                        </label>

                        <input
                            id="name_en"
                            name="name_en"
                            type="text"
                            value="{{ old('name_en') }}"
                            dir="ltr"
                            maxlength="200"
                            class="field-control @error('name_en') is-invalid @enderror"
                        >

                        @error('name_en')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>
        </section>

        {{-- Section 02: Academic information --}}
        <section class="create-panel">

            <div class="panel-heading">
                <div class="panel-number">02</div>

                <div class="min-w-0">
                    <h3 class="font-bold text-[var(--text)]">
                        {{ __('programs.academic_information') }}
                    </h3>

                    <p class="mt-1 text-xs text-[var(--text-muted)]">
                        {{ __('programs.degree_level') }}
                        ·
                        {{ __('programs.duration') }}
                    </p>
                </div>
            </div>

            <div class="panel-body">
                <div class="grid grid-cols-1 gap-x-6 gap-y-5 md:grid-cols-2">

                    {{-- Degree level --}}
                    <div class="field-group">
                        <label for="degree_level" class="field-label">
                            {{ __('programs.degree_level') }}
                            <span class="required-mark">*</span>
                        </label>

                        <select
                            id="degree_level"
                            name="degree_level"
                            required
                            class="field-control @error('degree_level') is-invalid @enderror"
                        >
                            <option value="">
                                {{ __('programs.select_degree') }}
                            </option>

                            @foreach(\App\Enums\DegreeLevel::cases() as $lvl)
                                <option
                                    value="{{ $lvl->value }}"
                                    @selected(old('degree_level') === $lvl->value)
                                >
                                    {{ __('programs.' . $lvl->value) }}
                                </option>
                            @endforeach
                        </select>

                        @error('degree_level')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Duration --}}
                    <div class="field-group">
                        <label for="duration_years" class="field-label">
                            {{ __('programs.duration') }}
                            <span class="required-mark">*</span>
                        </label>

                        <div class="flex items-center gap-3">
                            <input
                                id="duration_years"
                                name="duration_years"
                                type="number"
                                min="1"
                                max="10"
                                value="{{ old('duration_years', 4) }}"
                                required
                                class="field-control @error('duration_years') is-invalid @enderror"
                            >

                            <span class="shrink-0 text-sm text-[var(--text-muted)]">
                                {{ __('programs.years') }}
                            </span>
                        </div>

                        <p class="field-hint">
                            {{ __('programs.duration_hint') }}
                        </p>

                        @error('duration_years')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>
        </section>

        {{-- Section 03: Additional information --}}
        <section class="create-panel">

            <div class="panel-heading">
                <div class="panel-number">03</div>

                <div class="min-w-0">
                    <h3 class="font-bold text-[var(--text)]">
                        {{ __('programs.additional_information') }}
                    </h3>

                    <p class="mt-1 text-xs text-[var(--text-muted)]">
                        {{ __('programs.description') }}
                    </p>
                </div>
            </div>

            <div class="panel-body space-y-6">

                {{-- Description --}}
                <div class="field-group">
                    <label for="description" class="field-label">
                        {{ __('programs.description') }}
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="{{ __('programs.description_placeholder') }}"
                        class="field-control @error('description') is-invalid @enderror"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Active status --}}
                <div>
                    <label for="is_active" class="status-option">

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            id="is_active"
                            @checked(old('is_active', true))
                        >

                        <span class="status-indicator"></span>

                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-bold text-[var(--text)]">
                                {{ __('programs.active') }}
                            </span>

                            <span class="mt-1 block text-xs text-[var(--text-muted)]">
                                {{ __('programs.status') }}
                            </span>
                        </span>
                    </label>

                    @error('is_active')
                        <p class="field-error mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </section>

        {{-- Form actions --}}
        <div class="form-actions">

            <x-button
                href="{{ route('registrar.programs.index') }}"
                variant="secondary"
            >
                {{ __('programs.cancel') }}
            </x-button>

            <x-button type="submit">
                <x-icon name="save" class="h-4 w-4" />
                {{ __('programs.save') }}
            </x-button>

        </div>

    </form>
</div>
@endsection
