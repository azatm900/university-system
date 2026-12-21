@extends('layouts.app')

@section('title', __('courses.actions.create'))

@section('content')
<div class="course-create-page space-y-6">

    <style>
        .course-create-page {
            --course-accent: #0d9488;
            --course-accent-dark: #115e59;
        }

        .course-create-page .create-hero {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 20px;
            background: var(--surface);
            padding: 25px;
        }

        .course-create-page .create-hero::after {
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

        .course-create-page .create-hero-icon {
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

        .course-create-page .create-panel {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 17px;
            background: var(--surface);
        }

        .course-create-page .panel-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--border);
            padding: 19px 22px;
        }

        .course-create-page .panel-icon {
            display: flex;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: var(--surface-2);
            color: var(--course-accent);
        }

        .course-create-page .panel-body {
            padding: 23px;
        }

        .course-create-page .field-group {
            min-width: 0;
        }

        .course-create-page .field-group > label {
            display: block;
            margin-bottom: 8px;
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
        }

        .course-create-page .required-mark {
            color: #ef4444;
        }

        .course-create-page .field-control {
            display: block;
            width: 100%;
            min-height: 43px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface);
            padding: 9px 12px;
            color: var(--text);
            font-size: 13px;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .course-create-page .field-control:focus {
            border-color: var(--course-accent);
            box-shadow: 0 0 0 3px rgba(13, 148, 136, .10);
        }

        .course-create-page textarea.field-control {
            min-height: 115px;
            resize: vertical;
            line-height: 1.8;
        }

        .course-create-page .field-error {
            margin-top: 6px;
            color: #ef4444;
            font-size: 12px;
        }

        .course-create-page .field-hint {
            margin-top: 6px;
            color: var(--text-muted);
            font-size: 11px;
        }

        .course-create-page .active-option {
            display: flex;
            min-height: 65px;
            align-items: center;
            gap: 12px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: var(--surface-2);
            padding: 12px 14px;
            cursor: pointer;
        }

        .course-create-page .active-option input {
            width: 17px;
            height: 17px;
            accent-color: var(--course-accent);
        }

        .course-create-page .form-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-top: 1px solid var(--border);
            background: var(--surface-2);
            padding: 17px 23px;
        }

        .course-create-page .primary-action {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 0;
            border-radius: 10px;
            background: var(--course-accent);
            padding: 0 18px;
            color: white;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .course-create-page .primary-action:hover {
            background: var(--course-accent-dark);
            transform: translateY(-1px);
        }

        .course-create-page .secondary-action {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface);
            padding: 0 17px;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background .15s, color .15s;
        }

        .course-create-page .secondary-action:hover {
            background: var(--surface-2);
            color: var(--text);
        }

        .course-create-page .form-required-note {
            color: var(--text-muted);
            font-size: 11px;
        }

        @media (max-width: 640px) {
            .course-create-page .create-hero {
                padding: 19px;
            }

            .course-create-page .panel-body {
                padding: 17px;
            }

            .course-create-page .panel-heading {
                padding: 16px 17px;
            }

            .course-create-page .form-footer {
                padding: 15px 17px;
            }

            .course-create-page .form-footer > div:last-child {
                display: grid;
                width: 100%;
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>

    {{-- Page header --}}
    <section class="create-hero">
        <div class="relative z-10 flex items-center gap-4">
            <div class="create-hero-icon">
                <x-icon name="book-plus" size="25" />
            </div>

            <div>
                <h1 class="text-xl font-extrabold tracking-tight text-[var(--text)] sm:text-2xl">
                    {{ __('courses.actions.create') }}
                </h1>
                <p class="mt-1.5 text-sm text-[var(--text-muted)]">
                    {{ __('courses.subtitle') }}
                </p>
            </div>
        </div>
    </section>

    <form method="POST" action="{{ route('registrar.courses.store') }}">
        @csrf

        <div class="space-y-5">

            {{-- Basic information --}}
            <section class="create-panel">
                <div class="panel-heading">
                    <div class="panel-icon">
                        <x-icon name="book-open" size="19" />
                    </div>

                    <div>
                        <h2 class="text-sm font-bold text-[var(--text)]">
                            {{ __('courses.fields.name') }}
                            &amp;
                            {{ __('courses.fields.code') }}
                        </h2>
                        <p class="mt-1 text-xs text-[var(--text-muted)]">
                            {{ __('courses.subtitle') }}
                        </p>
                    </div>
                </div>

                <div class="panel-body">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div class="field-group">
                            <label>
                                {{ __('courses.fields.code') }}
                                <span class="required-mark">*</span>
                            </label>

                            <input type="text"
                                   name="code"
                                   value="{{ old('code') }}"
                                   class="field-control"
                                   maxlength="20"
                                   required>

                            @error('code')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label>
                                {{ __('courses.fields.name') }}
                                <span class="required-mark">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   class="field-control"
                                   maxlength="200"
                                   required>

                            @error('name')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field-group md:col-span-2">
                            <label>
                                {{ __('courses.fields.program') }}
                                <span class="required-mark">*</span>
                            </label>

                            <select name="program_id" class="field-control" required>
                                <option value="">— {{ __('common.select') ?? 'Select' }} —</option>

                                @foreach($programs as $p)
                                    <option value="{{ $p->id }}" @selected(old('program_id') == $p->id)>
                                        {{ $p->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('program_id')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>
            </section>

            {{-- Academic classification --}}
            <section class="create-panel">
                <div class="panel-heading">
                    <div class="panel-icon">
                        <x-icon name="graduation-cap" size="19" />
                    </div>

                    <div>
                        <h2 class="text-sm font-bold text-[var(--text)]">
                            {{ __('courses.fields.level') }}
                            &
                            {{ __('courses.fields.semester_number') }}
                        </h2>
                        <p class="mt-1 text-xs text-[var(--text-muted)]">
                            {{ __('courses.fields.credit_hours') }}
                        </p>
                    </div>
                </div>

                <div class="panel-body">
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

                        <div class="field-group">
                            <label>
                                {{ __('courses.fields.credit_hours') }}
                                <span class="required-mark">*</span>
                            </label>

                            <input type="number"
                                   name="credit_hours"
                                   value="{{ old('credit_hours', 3) }}"
                                   class="field-control"
                                   min="1"
                                   max="12"
                                   required>

                            @error('credit_hours')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label>
                                {{ __('courses.fields.level') }}
                                <span class="required-mark">*</span>
                            </label>

                            <input type="number"
                                   name="level"
                                   value="{{ old('level', 1) }}"
                                   class="field-control"
                                   min="1"
                                   max="10"
                                   required>

                            @error('level')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label>
                                {{ __('courses.fields.semester_number') }}
                                <span class="required-mark">*</span>
                            </label>

                            <select name="semester_number" class="field-control" required>
                                @for($i = 1; $i <= 4; $i++)
                                    <option value="{{ $i }}" @selected(old('semester_number', 1) == $i)>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>

                            @error('semester_number')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field-group">
                            <label>
                                {{ __('courses.fields.course_type') }}
                                <span class="required-mark">*</span>
                            </label>

                            <select name="course_type" class="field-control" required>
                                @foreach(\App\Enums\CourseType::cases() as $case)
                                    <option value="{{ $case->value }}" @selected(old('course_type', 'compulsory') === $case->value)>
                                        {{ __('courses.types.' . $case->value) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('course_type')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>
            </section>

            {{-- Additional information --}}
            <section class="create-panel">
                <div class="panel-heading">
                    <div class="panel-icon">
                        <x-icon name="settings-2" size="19" />
                    </div>

                    <div>
                        <h2 class="text-sm font-bold text-[var(--text)]">
                            {{ __('courses.fields.description') }}
                        </h2>
                        <p class="mt-1 text-xs text-[var(--text-muted)]">
                            {{ __('courses.fields.is_active') }}
                        </p>
                    </div>
                </div>

                <div class="panel-body space-y-5">

                    <div class="field-group">
                        <label>{{ __('courses.fields.is_active') }}</label>

                        <label class="active-option">
                            <input type="hidden" name="is_active" value="0">

                            <input type="checkbox"
                                   name="is_active"
                                   value="1"
                                   @checked(old('is_active', true))>

                            <span>
                                <span class="block text-sm font-bold text-[var(--text)]">
                                    {{ __('courses.statuses.active') }}
                                </span>
                                <span class="mt-1 block text-xs text-[var(--text-muted)]">
                                    {{ __('courses.fields.is_active') }}
                                </span>
                            </span>
                        </label>

                        @error('is_active')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label>{{ __('courses.fields.description') }}</label>

                        <textarea name="description"
                                  class="field-control"
                                  rows="4">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- Actions --}}
            <section class="create-panel">
                <div class="form-footer">
                    <p class="form-required-note">
                        <span class="required-mark">*</span>
                        الحقول المطلوبة
                    </p>

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="submit" class="primary-action">
                            <x-icon name="save" size="17" />
                            {{ __('courses.actions.save') }}
                        </button>

                        <a href="{{ route('registrar.courses.index') }}"
                           class="secondary-action">
                            <x-icon name="arrow-right" size="16" />
                            {{ __('courses.actions.cancel') }}
                        </a>
                    </div>
                </div>
            </section>

        </div>
    </form>

</div>
@endsection
