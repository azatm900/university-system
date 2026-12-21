@extends('layouts.app')

@section('title', __('programs.edit_title'))

@section('content')
@php
    $currentDegree = $program->degree_level instanceof \BackedEnum
        ? $program->degree_level->value
        : $program->degree_level;
@endphp

<style>
    .program-edit-page {
        --program-primary: #0d9488;
        --program-primary-dark: #115e59;
        --program-ink: var(--text, #172b2a);
        --program-muted: var(--muted, #71817f);
        --program-border: var(--border, #e5eae8);
        --program-surface: var(--surface, #ffffff);
        --program-soft: var(--surface-2, #f5f8f7);
        color: var(--program-ink);
    }

    .program-edit-page .edit-hero {
        position: relative;
        overflow: hidden;
        border: 1px solid var(--program-border);
        border-radius: 20px;
        background: var(--program-surface);
        padding: 24px;
    }

    .program-edit-page .hero-icon {
        display: flex;
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: rgba(13, 148, 136, .10);
        color: var(--program-primary-dark);
    }

    .program-edit-page .edit-section {
        overflow: hidden;
        border: 1px solid var(--program-border);
        border-radius: 18px;
        background: var(--program-surface);
    }

    .program-edit-page .section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid var(--program-border);
        padding: 19px 24px;
    }

    .program-edit-page .section-icon {
        display: flex;
        width: 38px;
        height: 38px;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: rgba(13, 148, 136, .09);
        color: var(--program-primary-dark);
    }

    .program-edit-page .field-label {
        display: block;
        margin-bottom: 9px;
        color: var(--program-ink);
        font-size: 13px;
        font-weight: 700;
    }

    .program-edit-page .required-mark {
        color: #dc5656;
    }

    .program-edit-page .field-control {
        display: block;
        width: 100%;
        min-height: 46px;
        border: 1px solid var(--program-border);
        border-radius: 11px;
        background: var(--program-surface);
        padding: 11px 14px;
        color: var(--program-ink);
        font-size: 14px;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .program-edit-page .field-control:focus {
        border-color: var(--program-primary);
        box-shadow: 0 0 0 3px rgba(13, 148, 136, .11);
    }

    .program-edit-page .field-control::placeholder {
        color: var(--program-muted);
        opacity: .75;
    }

    .program-edit-page .field-error {
        margin-top: 7px;
        color: #dc5656;
        font-size: 12px;
    }

    .program-edit-page .field-hint {
        margin-top: 7px;
        color: var(--program-muted);
        font-size: 12px;
    }

    .program-edit-page .status-control {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        border: 1px solid var(--program-border);
        border-radius: 13px;
        background: var(--program-soft);
        padding: 17px;
    }

    .program-edit-page .status-toggle {
        position: relative;
        width: 44px;
        height: 24px;
        flex-shrink: 0;
        appearance: none;
        border-radius: 999px;
        background: #cbd5d3;
        cursor: pointer;
        transition: background .2s ease;
    }

    .program-edit-page .status-toggle::after {
        position: absolute;
        top: 3px;
        left: 3px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: white;
        content: "";
        transition: transform .2s ease;
    }

    .program-edit-page .status-toggle:checked {
        background: var(--program-primary);
    }

    .program-edit-page .status-toggle:checked::after {
        transform: translateX(20px);
    }

    .program-edit-page .status-toggle:focus-visible {
        outline: 3px solid rgba(13, 148, 136, .2);
        outline-offset: 3px;
    }

    .program-edit-page .form-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        border: 1px solid var(--program-border);
        border-radius: 16px;
        background: var(--program-surface);
        padding: 16px 20px;
    }

    .program-edit-page .error-summary {
        border: 1px solid #fecaca;
        border-radius: 13px;
        background: #fef2f2;
        padding: 16px 20px;
        color: #b91c1c;
    }

    @media (max-width: 640px) {
        .program-edit-page .edit-hero {
            padding: 18px;
        }

        .program-edit-page .section-heading {
            padding: 16px;
        }

        .program-edit-page .section-body {
            padding: 17px;
        }

        .program-edit-page .form-actions {
            align-items: stretch;
            flex-direction: column-reverse;
        }

        .program-edit-page .form-actions > * {
            width: 100%;
        }
    }
</style>

<div class="program-edit-page space-y-6">

    {{-- Page Header --}}
    <div class="edit-hero">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div class="flex items-start gap-4">
                <div class="hero-icon">
                    <x-icon name="graduation-cap" class="h-7 w-7" />
                </div>

                <div class="min-w-0">
                    <div class="mb-1 flex flex-wrap items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-teal-700">
                            {{ __('programs.edit_title') }}
                        </span>
                        <span class="rounded-full border border-gray-200 px-2.5 py-1 text-xs font-semibold text-gray-500">
                            #{{ $program->id }}
                        </span>
                    </div>

                    <h1 class="text-xl font-extrabold tracking-tight sm:text-2xl"
                        style="color: var(--program-ink)">
                        {{ $program->name }}
                    </h1>

                    <p class="mt-1 text-sm" style="color: var(--program-muted)">
                        {{ __('programs.edit_subtitle') }}
                    </p>
                </div>
            </div>

            <x-button href="{{ route('registrar.programs.show', $program) }}" variant="secondary">
                <x-icon name="eye" class="h-4 w-4" />
                {{ __('programs.view') }}
            </x-button>
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-3 border-t pt-4 text-sm"
             style="border-color: var(--program-border); color: var(--program-muted)">
            <span class="font-semibold">
                {{ __('programs.code') }}:
                <span style="color: var(--program-ink)">{{ $program->code }}</span>
            </span>

            <span class="hidden h-4 w-px sm:block" style="background: var(--program-border)"></span>

            <span class="font-semibold">
                {{ __('programs.duration') }}:
                <span style="color: var(--program-ink)">{{ $program->duration_years }}</span>
                {{ __('programs.years') }}
            </span>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="error-summary">
            <div class="mb-2 flex items-center gap-2 font-bold">
                <x-icon name="alert-circle" class="h-5 w-5" />
                {{ __('يرجى مراجعة البيانات التالية') }}
            </div>

            <ul class="list-inside list-disc space-y-1 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('registrar.programs.update', $program) }}"
          class="space-y-5">

        @csrf
        @method('PUT')

        {{-- Program Information --}}
        <section class="edit-section">
            <div class="section-heading">
                <div class="section-icon">
                    <x-icon name="book-open" class="h-5 w-5" />
                </div>

                <div>
                    <h2 class="text-sm font-extrabold" style="color: var(--program-ink)">
                        {{ __('programs.program_information') }}
                    </h2>
                    <p class="mt-1 text-xs" style="color: var(--program-muted)">
                        {{ __('programs.code') }}: {{ $program->code }}
                    </p>
                </div>
            </div>

            <div class="section-body grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                <div>
                    <label for="code" class="field-label">
                        {{ __('programs.code') }}
                        <span class="required-mark">*</span>
                    </label>

                    <input
                        id="code"
                        name="code"
                        value="{{ old('code', $program->code) }}"
                        required
                        class="field-control"
                    >

                    @error('code')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="field-label">
                        {{ __('programs.name') }}
                        <span class="required-mark">*</span>
                    </label>

                    <input
                        id="name"
                        name="name"
                        value="{{ old('name', $program->name) }}"
                        required
                        class="field-control"
                    >

                    @error('name')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="name_en" class="field-label">
                        {{ __('programs.name_en') }}
                    </label>

                    <input
                        id="name_en"
                        name="name_en"
                        value="{{ old('name_en', $program->name_en) }}"
                        dir="ltr"
                        class="field-control"
                    >

                    @error('name_en')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </section>

        {{-- Academic Information --}}
        <section class="edit-section">
            <div class="section-heading">
                <div class="section-icon">
                    <x-icon name="award" class="h-5 w-5" />
                </div>

                <div>
                    <h2 class="text-sm font-extrabold" style="color: var(--program-ink)">
                        {{ __('programs.academic_information') }}
                    </h2>
                    <p class="mt-1 text-xs" style="color: var(--program-muted)">
                        {{ __('programs.degree_level') }} · {{ __('programs.duration') }}
                    </p>
                </div>
            </div>

            <div class="section-body grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                <div>
                    <label for="degree_level" class="field-label">
                        {{ __('programs.degree_level') }}
                        <span class="required-mark">*</span>
                    </label>

                    <select
                        id="degree_level"
                        name="degree_level"
                        required
                        class="field-control"
                    >
                        @foreach(\App\Enums\DegreeLevel::cases() as $lvl)
                            <option
                                value="{{ $lvl->value }}"
                                @selected(old('degree_level', $currentDegree) === $lvl->value)
                            >
                                {{ __('programs.' . $lvl->value) }}
                            </option>
                        @endforeach
                    </select>

                    @error('degree_level')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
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
                            value="{{ old('duration_years', $program->duration_years) }}"
                            required
                            class="field-control"
                        >

                        <span class="whitespace-nowrap text-sm font-medium"
                              style="color: var(--program-muted)">
                            {{ __('programs.years') }}
                        </span>
                    </div>

                    <p class="field-hint">1–10</p>

                    @error('duration_years')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </section>

        {{-- Additional Information --}}
        <section class="edit-section">
            <div class="section-heading">
                <div class="section-icon">
                    <x-icon name="file-text" class="h-5 w-5" />
                </div>

                <div>
                    <h2 class="text-sm font-extrabold" style="color: var(--program-ink)">
                        {{ __('programs.additional_information') }}
                    </h2>
                    <p class="mt-1 text-xs" style="color: var(--program-muted)">
                        {{ __('programs.description') }}
                    </p>
                </div>
            </div>

            <div class="section-body space-y-6 p-6">

                <div>
                    <label for="description" class="field-label">
                        {{ __('programs.description') }}
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="{{ __('programs.description_placeholder') }}"
                        class="field-control resize-y"
                    >{{ old('description', $program->description) }}</textarea>

                    @error('description')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="status-control">
                    <div class="flex items-start gap-3">
                        <div class="section-icon">
                            <x-icon name="check-circle" class="h-5 w-5" />
                        </div>

                        <div>
                            <label for="is_active"
                                   class="block cursor-pointer text-sm font-bold"
                                   style="color: var(--program-ink)">
                                {{ __('programs.active') }}
                            </label>

                            <p class="mt-1 text-xs" style="color: var(--program-muted)">
                                {{ __('programs.status') }}
                            </p>
                        </div>
                    </div>

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        id="is_active"
                        @checked(old('is_active', $program->is_active))
                        class="status-toggle"
                    >
                </div>

            </div>
        </section>

        {{-- Form Actions --}}
        <div class="form-actions">
            <div class="text-xs" style="color: var(--program-muted)">
                <span class="required-mark">*</span>
                {{ __('الحقول المطلوبة') }}
            </div>

            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                <x-button
                    href="{{ route('registrar.programs.show', $program) }}"
                    variant="secondary"
                >
                    {{ __('programs.cancel') }}
                </x-button>

                <x-button type="submit">
                    <x-icon name="save" class="h-4 w-4" />
                    {{ __('programs.update') }}
                </x-button>
            </div>
        </div>

    </form>
</div>
@endsection
