@extends('layouts.app')

@section('title', __('courses.actions.edit'))

@section('content')
<div class="course-edit-page" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <style>
        .course-edit-page {
            --edit-surface: var(--surface, #fff);
            --edit-surface-2: var(--surface-2, #f8fafc);
            --edit-border: var(--border, #e2e8f0);
            --edit-text: var(--text, #0f172a);
            --edit-muted: var(--text-muted, #64748b);
            color: var(--edit-text);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .course-edit-page * { box-sizing: border-box; }

        .course-edit-page .edit-hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 23px 25px;
            border: 1px solid var(--edit-border);
            border-radius: 15px;
            background: var(--edit-surface);
        }

        .course-edit-page .edit-hero-main {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .course-edit-page .edit-icon {
            width: 49px;
            height: 49px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 13px;
            color: #0d9488;
            background: rgba(13, 148, 136, .11);
        }

        .course-edit-page .edit-icon svg {
            width: 24px;
            height: 24px;
        }

        .course-edit-page .edit-eyebrow {
            margin: 0 0 4px;
            color: var(--edit-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .course-edit-page .edit-title {
            margin: 0;
            color: var(--edit-text);
            font-size: 21px;
            font-weight: 800;
        }

        .course-edit-page .edit-code {
            margin: 4px 0 0;
            color: var(--edit-muted);
            font-family: monospace;
            font-size: 12px;
            direction: ltr;
            text-align: inherit;
        }

        .course-edit-page .edit-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 38px;
            padding: 8px 14px;
            border: 1px solid var(--edit-border);
            border-radius: 9px;
            color: var(--edit-text);
            background: var(--edit-surface);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: .18s ease;
        }

        .course-edit-page .edit-back:hover {
            border-color: #0d9488;
            color: #0d9488;
        }

        .course-edit-page .edit-back svg {
            width: 16px;
            height: 16px;
        }

        .course-edit-page .edit-form {
            overflow: hidden;
            border: 1px solid var(--edit-border);
            border-radius: 15px;
            background: var(--edit-surface);
        }

        .course-edit-page .edit-section {
            padding: 23px 25px;
        }

        .course-edit-page .edit-section + .edit-section {
            border-top: 1px solid var(--edit-border);
        }

        .course-edit-page .edit-section-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 21px;
        }

        .course-edit-page .edit-section-icon {
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 9px;
            color: #0d9488;
            background: rgba(13, 148, 136, .10);
        }

        .course-edit-page .edit-section-icon svg {
            width: 18px;
            height: 18px;
        }

        .course-edit-page .edit-section-title {
            margin: 0;
            color: var(--edit-text);
            font-size: 14px;
            font-weight: 800;
        }

        .course-edit-page .edit-section-subtitle {
            margin: 3px 0 0;
            color: var(--edit-muted);
            font-size: 11px;
        }

        .course-edit-page .edit-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 19px 22px;
        }

        .course-edit-page .edit-field {
            min-width: 0;
        }

        .course-edit-page .edit-label {
            display: block;
            margin-bottom: 8px;
            color: var(--edit-text);
            font-size: 12px;
            font-weight: 700;
        }

        .course-edit-page .edit-required {
            color: #ef4444;
            margin-inline-start: 3px;
        }

        .course-edit-page .edit-control {
            display: block;
            width: 100%;
            min-height: 43px;
            padding: 9px 12px;
            border: 1px solid var(--edit-border);
            border-radius: 9px;
            outline: none;
            color: var(--edit-text);
            background: var(--edit-surface);
            font-family: inherit;
            font-size: 13px;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .course-edit-page .edit-control:focus {
            border-color: #0d9488;
            box-shadow: 0 0 0 3px rgba(13, 148, 136, .10);
        }

        .course-edit-page .edit-control::placeholder {
            color: var(--edit-muted);
            opacity: .8;
        }

        .course-edit-page select.edit-control {
            cursor: pointer;
        }

        .course-edit-page textarea.edit-control {
            min-height: 110px;
            resize: vertical;
            line-height: 1.8;
        }

        .course-edit-page .edit-error {
            margin: 6px 0 0;
            color: #dc2626;
            font-size: 11px;
            font-weight: 600;
        }

        .course-edit-page .edit-full {
            grid-column: 1 / -1;
        }

        .course-edit-page .edit-active-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-height: 67px;
            padding: 12px 15px;
            border: 1px solid var(--edit-border);
            border-radius: 10px;
            background: var(--edit-surface-2);
        }

        .course-edit-page .edit-active-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .course-edit-page .edit-active-title {
            color: var(--edit-text);
            font-size: 12px;
            font-weight: 700;
        }

        .course-edit-page .edit-active-description {
            color: var(--edit-muted);
            font-size: 11px;
        }

        .course-edit-page .edit-checkbox {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            accent-color: #0d9488;
            cursor: pointer;
        }

        .course-edit-page .edit-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 17px 25px;
            border-top: 1px solid var(--edit-border);
            background: var(--edit-surface-2);
        }

        .course-edit-page .edit-footer-note {
            margin: 0;
            color: var(--edit-muted);
            font-size: 11px;
        }

        .course-edit-page .edit-actions {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .course-edit-page .edit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 39px;
            padding: 9px 17px;
            border: 1px solid var(--edit-border);
            border-radius: 9px;
            color: var(--edit-text);
            background: var(--edit-surface);
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
        }

        .course-edit-page .edit-btn:hover {
            border-color: #0d9488;
            color: #0d9488;
        }

        .course-edit-page .edit-btn-primary {
            border-color: #0d9488;
            color: #fff;
            background: #0d9488;
        }

        .course-edit-page .edit-btn-primary:hover {
            border-color: #0f766e;
            color: #fff;
            background: #0f766e;
        }

        .course-edit-page .edit-btn svg {
            width: 16px;
            height: 16px;
        }

        @media (max-width: 650px) {
            .course-edit-page { gap: 14px; }

            .course-edit-page .edit-hero {
                align-items: flex-start;
                padding: 17px;
            }

            .course-edit-page .edit-title {
                font-size: 18px;
            }

            .course-edit-page .edit-section {
                padding: 18px 16px;
            }

            .course-edit-page .edit-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .course-edit-page .edit-full {
                grid-column: auto;
            }

            .course-edit-page .edit-footer {
                align-items: stretch;
                flex-direction: column;
                padding: 16px;
            }

            .course-edit-page .edit-actions {
                width: 100%;
            }

            .course-edit-page .edit-btn {
                flex: 1;
            }
        }

        @media (max-width: 390px) {
            .course-edit-page .edit-back {
                padding: 8px 10px;
                font-size: 11px;
            }

            .course-edit-page .edit-icon {
                width: 42px;
                height: 42px;
            }
        }
    </style>

    <header class="edit-hero">
        <div class="edit-hero-main">
            <div class="edit-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 20h9"/>
                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                </svg>
            </div>

            <div>
                <p class="edit-eyebrow">{{ __('courses.actions.edit') }}</p>
                <h1 class="edit-title">{{ __('courses.actions.edit') }}</h1>
                <p class="edit-code">{{ $course->code }}</p>
            </div>
        </div>

        <a href="{{ route('registrar.courses.index') }}" class="edit-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            {{ __('courses.actions.back') }}
        </a>
    </header>

    <form method="POST" action="{{ route('registrar.courses.update', $course) }}" class="edit-form">
        @csrf
        @method('PUT')

        <section class="edit-section">
            <div class="edit-section-heading">
                <div class="edit-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                        <path d="M8 7h8M8 11h8"/>
                    </svg>
                </div>
                <div>
                    <h2 class="edit-section-title">{{ __('courses.show.info') }}</h2>
                    <p class="edit-section-subtitle">{{ $course->name }}</p>
                </div>
            </div>

            <div class="edit-grid">
                <div class="edit-field">
                    <label class="edit-label">
                        {{ __('courses.fields.code') }} <span class="edit-required">*</span>
                    </label>
                    <input type="text" name="code" value="{{ old('code', $course->code) }}" class="edit-control" maxlength="20" required>
                    @error('code') <p class="edit-error">{{ $message }}</p> @enderror
                </div>

                <div class="edit-field">
                    <label class="edit-label">
                        {{ __('courses.fields.name') }} <span class="edit-required">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $course->name) }}" class="edit-control" maxlength="200" required>
                    @error('name') <p class="edit-error">{{ $message }}</p> @enderror
                </div>

                <div class="edit-field edit-full">
                    <label class="edit-label">
                        {{ __('courses.fields.program') }} <span class="edit-required">*</span>
                    </label>
                    <select name="program_id" class="edit-control" required>
                        <option value="">— {{ __('common.select') ?? 'Select' }} —</option>
                        @foreach($programs as $p)
                            <option value="{{ $p->id }}" @selected(old('program_id', $course->program_id) == $p->id)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                    @error('program_id') <p class="edit-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="edit-section">
            <div class="edit-section-heading">
                <div class="edit-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3h18v18H3z"/>
                        <path d="M8 8h8M8 12h8M8 16h5"/>
                    </svg>
                </div>
                <div>
                    <h2 class="edit-section-title">{{ __('courses.fields.course_type') }}</h2>
                    <p class="edit-section-subtitle">{{ __('courses.fields.semester_number') }}</p>
                </div>
            </div>

            <div class="edit-grid">
                <div class="edit-field">
                    <label class="edit-label">
                        {{ __('courses.fields.credit_hours') }} <span class="edit-required">*</span>
                    </label>
                    <input type="number" name="credit_hours" value="{{ old('credit_hours', $course->credit_hours) }}" class="edit-control" min="1" max="12" required>
                    @error('credit_hours') <p class="edit-error">{{ $message }}</p> @enderror
                </div>

                <div class="edit-field">
                    <label class="edit-label">
                        {{ __('courses.fields.level') }} <span class="edit-required">*</span>
                    </label>
                    <input type="number" name="level" value="{{ old('level', $course->level) }}" class="edit-control" min="1" max="10" required>
                    @error('level') <p class="edit-error">{{ $message }}</p> @enderror
                </div>

                <div class="edit-field">
                    <label class="edit-label">
                        {{ __('courses.fields.semester_number') }} <span class="edit-required">*</span>
                    </label>
                    <select name="semester_number" class="edit-control" required>
                        @for($i = 1; $i <= 4; $i++)
                            <option value="{{ $i }}" @selected(old('semester_number', $course->semester_number) == $i)>{{ $i }}</option>
                        @endfor
                    </select>
                    @error('semester_number') <p class="edit-error">{{ $message }}</p> @enderror
                </div>

                <div class="edit-field">
                    <label class="edit-label">
                        {{ __('courses.fields.course_type') }} <span class="edit-required">*</span>
                    </label>
                    <select name="course_type" class="edit-control" required>
                        @foreach(\App\Enums\CourseType::cases() as $case)
                            <option value="{{ $case->value }}" @selected(old('course_type', $course->course_type?->value) === $case->value)>
                                {{ __('courses.types.' . $case->value) }}
                            </option>
                        @endforeach
                    </select>
                    @error('course_type') <p class="edit-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="edit-section">
            <div class="edit-section-heading">
                <div class="edit-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16v16H4z"/>
                        <path d="M8 9h8M8 13h8M8 17h5"/>
                    </svg>
                </div>
                <div>
                    <h2 class="edit-section-title">{{ __('courses.fields.description') }}</h2>
                    <p class="edit-section-subtitle">{{ __('courses.fields.is_active') }}</p>
                </div>
            </div>

            <div class="edit-grid">
                <div class="edit-field edit-full">
                    <label class="edit-label">{{ __('courses.fields.description') }}</label>
                    <textarea name="description" class="edit-control" rows="4">{{ old('description', $course->description) }}</textarea>
                    @error('description') <p class="edit-error">{{ $message }}</p> @enderror
                </div>

                <div class="edit-field edit-full">
                    <div class="edit-active-box">
                        <div class="edit-active-info">
                            <span class="edit-active-title">{{ __('courses.fields.is_active') }}</span>
                            <span class="edit-active-description">{{ __('courses.statuses.active') }}</span>
                        </div>

                        <label>
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" class="edit-checkbox" @checked(old('is_active', $course->is_active))>
                        </label>
                    </div>
                    @error('is_active') <p class="edit-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <footer class="edit-footer">
            <p class="edit-footer-note">{{ __('courses.actions.edit') }} · {{ $course->code }}</p>

            <div class="edit-actions">
                <a href="{{ route('registrar.courses.index') }}" class="edit-btn">
                    {{ __('courses.actions.cancel') }}
                </a>

                <button type="submit" class="edit-btn edit-btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
                        <path d="M17 21v-8H7v8M7 3v5h8"/>
                    </svg>
                    {{ __('courses.actions.save') }}
                </button>
            </div>
        </footer>
    </form>
</div>
@endsection
