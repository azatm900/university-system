@extends('layouts.app')

@section('title', __('batches.create_title'))

@section('content')
<style>
    .batch-create-page {
        --batch-accent: #0d9488;
        --batch-accent-dark: #115e59;
        max-width: 1050px;
        margin-inline: auto;
    }

    .batch-create-page .form-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 18px;
        overflow: hidden;
    }

    .batch-create-page .panel-heading {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 22px 26px;
        border-bottom: 1px solid var(--border);
    }

    .batch-create-page .heading-mark {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 42px;
        width: 42px;
        height: 42px;
        border-radius: 13px;
        color: var(--batch-accent);
        background: rgba(13, 148, 136, .11);
    }

    .batch-create-page .form-section {
        padding: 25px 26px;
        border-bottom: 1px solid var(--border);
    }

    .batch-create-page .section-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .batch-create-page .section-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 29px;
        height: 29px;
        flex: 0 0 29px;
        border-radius: 9px;
        color: var(--batch-accent);
        background: rgba(13, 148, 136, .10);
        font-size: 12px;
        font-weight: 800;
    }

    .batch-create-page .field-label {
        display: block;
        margin-bottom: 8px;
        color: var(--text);
        font-size: 13px;
        font-weight: 700;
    }

    .batch-create-page .field-control {
        width: 100%;
        min-height: 46px;
        padding: 11px 13px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: var(--surface);
        color: var(--text);
        font-size: 14px;
        transition: border-color .2s, box-shadow .2s;
    }

    .batch-create-page .field-control::placeholder {
        color: var(--text-muted);
        opacity: .75;
    }

    .batch-create-page .field-control:focus {
        outline: none;
        border-color: var(--batch-accent);
        box-shadow: 0 0 0 3px rgba(13, 148, 136, .12);
    }

    .batch-create-page .field-control[dir="ltr"] {
        text-align: left;
    }

    .batch-create-page .field-error {
        margin-top: 6px;
        color: #dc2626;
        font-size: 12px;
    }

    .batch-create-page .status-option {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 16px;
        border: 1px solid var(--border);
        border-radius: 13px;
        background: var(--surface-2);
        cursor: pointer;
        transition: border-color .2s, background .2s;
    }

    .batch-create-page .status-option:has(input:checked) {
        border-color: rgba(13, 148, 136, .55);
        background: rgba(13, 148, 136, .055);
    }

    .batch-create-page .status-option input {
        width: 18px;
        height: 18px;
        accent-color: var(--batch-accent);
        flex: 0 0 18px;
    }

    .batch-create-page .form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 20px 26px;
        background: var(--surface-2);
    }

    @media (max-width: 640px) {
        .batch-create-page .panel-heading,
        .batch-create-page .form-section {
            padding: 19px 16px;
        }

        .batch-create-page .form-actions {
            padding: 17px 16px;
            flex-direction: column-reverse;
        }

        .batch-create-page .form-actions a,
        .batch-create-page .form-actions button {
            width: 100%;
        }
    }
</style>

<div class="batch-create-page space-y-6">

    <x-page-header
        :title="__('batches.create_title')"
        :subtitle="__('batches.create_subtitle')"
    >
        <x-slot:actions>
            <x-button
                :href="route('registrar.batches.index')"
                variant="secondary"
            >
                <x-icon name="arrow-right" class="h-4 w-4" />
                {{ __('batches.back') }}
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="form-panel">

        <div class="panel-heading">
            <div class="heading-mark">
                <x-icon name="layers" class="h-5 w-5" />
            </div>

            <div>
                <h3 class="text-base font-bold text-[var(--text)]">
                    {{ __('batches.batch_information') }}
                </h3>

                <p class="mt-1 text-sm text-[var(--text-muted)]">
                    {{ __('batches.information_description') }}
                </p>
            </div>
        </div>

        <form
            action="{{ route('registrar.batches.store') }}"
            method="POST"
        >
            @csrf

            @if($errors->any())
                <div class="mx-6 mt-6 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-700 dark:text-red-400">
                    <p class="mb-2 font-bold">
                        {{ __('batches.validation_errors') }}
                    </p>

                    <ul class="list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Basic information --}}
            <section class="form-section">

                <div class="section-heading">
                    <span class="section-number">01</span>

                    <div>
                        <h4 class="text-sm font-bold text-[var(--text)]">
                            {{ __('batches.basic_information') }}
                        </h4>

                        <p class="mt-1 text-xs text-[var(--text-muted)]">
                            {{ __('batches.basic_description') }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div class="sm:col-span-2">
                        <label for="program_id" class="field-label">
                            {{ __('batches.program') }}
                            <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="program_id"
                            name="program_id"
                            required
                            class="field-control"
                        >
                            <option value="">
                                {{ __('batches.select_program') }}
                            </option>

                            @foreach($programs as $program)
                                <option
                                    value="{{ $program->id }}"
                                    @selected(old('program_id') == $program->id)
                                >
                                    {{ $program->name }} ({{ $program->code }})
                                </option>
                            @endforeach
                        </select>

                        @error('program_id')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="name" class="field-label">
                            {{ __('batches.name') }}
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            maxlength="100"
                            placeholder="{{ __('batches.name_placeholder') }}"
                            class="field-control"
                        >

                        @error('name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="code" class="field-label">
                            {{ __('batches.code') }}
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="code"
                            name="code"
                            value="{{ old('code') }}"
                            required
                            maxlength="30"
                            placeholder="{{ __('batches.code_placeholder') }}"
                            dir="ltr"
                            class="field-control"
                        >

                        @error('code')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- Date information --}}
            <section class="form-section">

                <div class="section-heading">
                    <span class="section-number">02</span>

                    <div>
                        <h4 class="text-sm font-bold text-[var(--text)]">
                            {{ __('batches.date_information') }}
                        </h4>

                        <p class="mt-1 text-xs text-[var(--text-muted)]">
                            {{ __('batches.date_description') }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div class="sm:col-span-2">
                        <label for="admission_year" class="field-label">
                            {{ __('batches.admission_year') }}
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            id="admission_year"
                            name="admission_year"
                            value="{{ old('admission_year', now()->year) }}"
                            required
                            min="2000"
                            max="2100"
                            class="field-control"
                        >

                        @error('admission_year')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="start_date" class="field-label">
                            {{ __('batches.start_date') }}
                        </label>

                        <input
                            type="date"
                            id="start_date"
                            name="start_date"
                            value="{{ old('start_date') }}"
                            class="field-control"
                        >

                        @error('start_date')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_date" class="field-label">
                            {{ __('batches.end_date') }}
                        </label>

                        <input
                            type="date"
                            id="end_date"
                            name="end_date"
                            value="{{ old('end_date') }}"
                            class="field-control"
                        >

                        @error('end_date')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- Notes and status --}}
            <section class="form-section">

                <div class="section-heading">
                    <span class="section-number">03</span>

                    <div>
                        <h4 class="text-sm font-bold text-[var(--text)]">
                            {{ __('batches.notes_status') }}
                        </h4>

                        <p class="mt-1 text-xs text-[var(--text-muted)]">
                            {{ __('batches.notes_description') }}
                        </p>
                    </div>
                </div>

                <div class="space-y-5">

                    <div>
                        <label for="notes" class="field-label">
                            {{ __('batches.notes') }}
                        </label>

                        <textarea
                            id="notes"
                            name="notes"
                            rows="4"
                            placeholder="{{ __('batches.notes_placeholder') }}"
                            class="field-control resize-y"
                        >{{ old('notes') }}</textarea>

                        @error('notes')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="status-option">

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', '1') == '1')
                        >

                        <span class="min-w-0">
                            <span class="block text-sm font-bold text-[var(--text)]">
                                {{ __('batches.activate_batch') }}
                            </span>

                            <span class="mt-1 block text-xs leading-5 text-[var(--text-muted)]">
                                {{ __('batches.activate_description') }}
                            </span>
                        </span>

                    </label>

                </div>
            </section>

            <div class="form-actions">

                <a
                    href="{{ route('registrar.batches.index') }}"
                    class="inline-flex min-h-11 items-center justify-center rounded-xl border border-[var(--border)] bg-[var(--surface)] px-6 py-3 text-sm font-semibold text-[var(--text)] transition hover:bg-[var(--surface-2)]"
                >
                    {{ __('batches.cancel') }}
                </a>

                <button
                    type="submit"
                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-primary-600 px-7 py-3 text-sm font-bold text-white transition hover:bg-primary-700"
                >
                    <x-icon name="save" class="h-4 w-4" />
                    {{ __('batches.save') }}
                </button>

            </div>

        </form>
    </div>
</div>
@endsection