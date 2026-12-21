@extends('layouts.app')

@section('title', 'إعدادات الجامعة')

@section('content')

@php
    $app = $groups['app'] ?? [];
    $language = $groups['language'] ?? [];
$appearance = $groups['appearance'] ?? [];
    $academic = $groups['academic'] ?? [];
    $finance = $groups['finance'] ?? [];
    $gpa = $groups['gpa'] ?? [];
    $fileNumber = $groups['file_number'] ?? [];

    $logo = $app['logo'] ?? null;
@endphp

<div class="admin-settings-page container mx-auto max-w-5xl p-4 sm:p-6" dir="rtl">

    <style>
        .admin-settings-page {
            --settings-accent: #0d9488;
            --settings-accent-hover: #0f766e;
            --settings-accent-soft: rgba(13, 148, 136, .09);
            color: var(--text);
        }

        /* Page heading */
        .admin-settings-page .settings-header {
            position: relative;
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            overflow: hidden;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 1rem;
        }

        .admin-settings-page .settings-header::after {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            right: 0;
            width: 4px;
            background: var(--settings-accent);
        }

        .admin-settings-page .settings-header h1 {
            margin: 0;
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -.025em;
        }

        .admin-settings-page .section-description,
        .admin-settings-page .muted {
            color: var(--text-muted);
        }

        .admin-settings-page .section-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 2.9rem;
            height: 2.9rem;
            color: var(--settings-accent);
            background: var(--settings-accent-soft);
            border: 1px solid rgba(13, 148, 136, .15);
            border-radius: .8rem;
        }

        /* Sections */
        .admin-settings-page .settings-card {
            overflow: hidden;
            margin-bottom: 1.25rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 1rem;
            transition: border-color .2s ease;
        }

        .admin-settings-page .settings-card:hover {
            border-color: rgba(13, 148, 136, .35);
        }

        .admin-settings-page .section-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.15rem 1.35rem;
            background: var(--surface-2);
            border-bottom: 1px solid var(--border);
        }

        .admin-settings-page .section-header h2 {
            margin: 0;
            font-size: .98rem;
            font-weight: 800;
        }

        .admin-settings-page .section-header .section-description {
            margin-top: .3rem;
            font-size: .78rem;
            line-height: 1.6;
        }

        .admin-settings-page .section-body {
            padding: 1.5rem;
        }

        /* Fields */
        .admin-settings-page .fields-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.25rem 1.1rem;
        }

        .admin-settings-page .field {
            min-width: 0;
        }

        .admin-settings-page .field.full {
            grid-column: 1 / -1;
        }

        .admin-settings-page .field label {
            display: block;
            margin-bottom: .55rem;
            font-size: .84rem;
            font-weight: 700;
            color: var(--text);
        }

        .admin-settings-page .field input,
        .admin-settings-page .field select,
        .admin-settings-page .field textarea {
            display: block;
            width: 100%;
            min-height: 2.9rem;
            padding: .7rem .85rem;
            color: var(--text);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: .65rem;
            outline: none;
            font: inherit;
            font-size: .875rem;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .admin-settings-page .field input:hover,
        .admin-settings-page .field select:hover,
        .admin-settings-page .field textarea:hover {
            border-color: rgba(13, 148, 136, .55);
        }

        .admin-settings-page .field input:focus,
        .admin-settings-page .field select:focus,
        .admin-settings-page .field textarea:focus {
            border-color: var(--settings-accent);
            box-shadow: 0 0 0 3px rgba(13, 148, 136, .12);
        }

        .admin-settings-page .field input[dir="ltr"] {
            text-align: left;
        }

        .admin-settings-page .field input[type="file"] {
            min-height: auto;
            padding: .6rem;
            font-size: .8rem;
        }

        .admin-settings-page .field input[type="file"]::file-selector-button {
            margin-left: .65rem;
            padding: .45rem .75rem;
            color: var(--settings-accent-dark, #115e59);
            background: var(--settings-accent-soft);
            border: 0;
            border-radius: .4rem;
            font-weight: 700;
            cursor: pointer;
        }

        .admin-settings-page .field-help {
            display: block;
            margin-top: .45rem;
            color: var(--text-muted);
            font-size: .75rem;
            line-height: 1.7;
        }

        .admin-settings-page .field-error {
            display: block;
            margin-top: .4rem;
            color: #dc2626;
            font-size: .75rem;
        }

        /* Logo */
        .admin-settings-page .logo-area {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.25rem;
            padding: 1.1rem;
            background: var(--surface-2);
            border: 1px dashed var(--border);
            border-radius: .8rem;
        }

        .admin-settings-page .logo-preview {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 7.5rem;
            height: 6rem;
            padding: .75rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: .7rem;
        }

        .admin-settings-page .logo-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        /* Form footer and save button */
        .admin-settings-page .section-footer {
            display: flex;
            justify-content: flex-start;
            padding-top: 1.25rem;
            margin-top: 1.5rem;
            border-top: 1px solid var(--border);
        }

        .admin-settings-page .save-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            min-height: 2.8rem;
            padding: .7rem 1.35rem;
            color: #fff;
            background: var(--settings-accent);
            border: 1px solid var(--settings-accent);
            border-radius: .65rem;
            font-size: .84rem;
            font-weight: 700;
            cursor: pointer;
            transition: background .18s ease, transform .18s ease, box-shadow .18s ease;
        }

        .admin-settings-page .save-button:hover {
            background: var(--settings-accent-hover);
            box-shadow: 0 4px 12px rgba(13, 148, 136, .18);
            transform: translateY(-1px);
        }

        .admin-settings-page .save-button:active {
            transform: translateY(0);
        }

        .admin-settings-page .save-button:focus-visible {
            outline: 3px solid rgba(13, 148, 136, .25);
            outline-offset: 3px;
        }

        /* Feedback messages */
        .admin-settings-page .notice {
            padding: .95rem 1.1rem;
            margin-bottom: 1rem;
            color: var(--text);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: .7rem;
            font-size: .85rem;
            line-height: 1.7;
        }

        .admin-settings-page .notice.success {
            background: var(--settings-accent-soft);
            border-color: rgba(13, 148, 136, .4);
        }

        .admin-settings-page .notice.error {
            border-color: rgba(220, 38, 38, .35);
        }

        .admin-settings-page .notice ul {
            margin-top: .45rem;
        }

        /* Responsive */
        @media (max-width: 640px) {
            .admin-settings-page {
                padding: .85rem;
            }

            .admin-settings-page .settings-header {
                padding: 1.1rem;
                gap: .8rem;
            }

            .admin-settings-page .settings-header h1 {
                font-size: 1.1rem;
            }

            .admin-settings-page .settings-header .section-icon {
                width: 2.5rem;
                height: 2.5rem;
            }

            .admin-settings-page .section-header {
                padding: 1rem;
                gap: .75rem;
            }

            .admin-settings-page .section-header .section-icon {
                width: 2.5rem;
                height: 2.5rem;
            }

            .admin-settings-page .section-body {
                padding: 1rem;
            }

            .admin-settings-page .fields-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .admin-settings-page .field.full {
                grid-column: auto;
            }

            .admin-settings-page .section-footer {
                padding-top: 1rem;
                margin-top: 1.15rem;
            }

            .admin-settings-page .save-button {
                width: 100%;
            }

            .admin-settings-page .logo-area {
                align-items: stretch;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .admin-settings-page *,
            .admin-settings-page *::before,
            .admin-settings-page *::after {
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>

    {{-- رأس الصفحة --}}
    <div class="settings-header">
        <div class="section-icon">
            <x-icon name="cog-6-tooth" :size="25" />
        </div>

        <div>
            <h1 class="text-xl sm:text-2xl font-bold">
                إعدادات الجامعة
            </h1>

            <p class="section-description text-xs sm:text-sm mt-1">
                إدارة هوية الجامعة وإعداداتها الأكاديمية والمالية.
            </p>
        </div>
    </div>

    {{-- رسائل النظام --}}
    @if (session('success'))
        <div class="notice success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="notice error" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="notice error" role="alert">
            <p class="font-bold mb-2">يرجى مراجعة البيانات التالية:</p>
            <ul class="list-disc pr-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 1. هوية الجامعة --}}
    <section class="settings-card">
        <div class="section-header">
            <div class="section-icon">
                <x-icon name="building-2" :size="21" />
            </div>

            <div>
                <h2 class="font-bold">هوية الجامعة</h2>
                <p class="section-description text-xs mt-1">
                    الاسم والشعار وبيانات التواصل الرسمية.
                </p>
            </div>
        </div>

        <form
            action="{{ route('admin.settings.group.update', 'app') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="section-body">
                <div class="fields-grid">

                    <div class="field">
                        <label for="app_name">اسم الجامعة بالعربية *</label>
                        <input
                            id="app_name"
                            type="text"
                            name="settings[app.name]"
                            value="{{ old('settings.app.name', $app['app.name'] ?? 'جامعة العلوم الصحية') }}"
                            required
                            maxlength="255"
                        >
                        @error('settings.app.name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="app_name_en">اسم الجامعة بالإنجليزية</label>
                        <input
                            id="app_name_en"
                            type="text"
                            name="settings[app.name_en]"
                            value="{{ old('settings.app.name_en', $app['app.name_en'] ?? 'University of Health Sciences') }}"
                            dir="ltr"
                            maxlength="255"
                        >
                        @error('settings.app.name_en')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field full">
                        <label for="app_address">عنوان الجامعة</label>
                        <input
                            id="app_address"
                            type="text"
                            name="settings[app.address]"
                            value="{{ old('settings.app.address', $app['app.address'] ?? '') }}"
                            maxlength="1000"
                        >
                        @error('settings.app.address')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="app_phone">رقم الهاتف</label>
                        <input
                            id="app_phone"
                            type="text"
                            name="settings[app.phone]"
                            value="{{ old('settings.app.phone', $app['app.phone'] ?? '') }}"
                            dir="ltr"
                            maxlength="50"
                        >
                        @error('settings.app.phone')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="app_email">البريد الإلكتروني الرسمي</label>
                        <input
                            id="app_email"
                            type="email"
                            name="settings[app.email]"
                            value="{{ old('settings.app.email', $app['app.email'] ?? '') }}"
                            dir="ltr"
                            maxlength="255"
                        >
                        @error('settings.app.email')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field full">
                        <label for="app_logo">شعار الجامعة</label>

                        <div class="logo-area">
                            <div class="logo-preview">
                                @if ($logo)
                                    <img
                                        src="{{ asset('storage/' . $logo) }}"
                                        alt="شعار الجامعة"
                                    >
                                @else
                                    <x-icon name="image" :size="30" />
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <input
                                    id="app_logo"
                                    type="file"
                                    name="logo"
                                    accept="image/png,image/jpeg,image/jpg,image/webp"
                                >
                                <span class="field-help">
                                    اختر صورة الشعار. اترك الحقل فارغاً للاحتفاظ بالشعار الحالي.
                                </span>
                                @error('logo')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                </div>

                <div class="section-footer">
                    <button type="submit" class="save-button">
                        <x-icon name="save" :size="17" />
                        حفظ هوية الجامعة
                    </button>
                </div>
            </div>
        </form>
    </section>
{{-- 2. إعدادات اللغة --}}
<section class="settings-card">
    <div class="section-header">
        <div class="section-icon">
            <x-icon name="languages" :size="21" />
        </div>

        <div>
            <h2 class="font-bold">إعدادات اللغة</h2>
            <p class="section-description text-xs mt-1">
                تحديد اللغة الافتراضية للنظام عند الدخول.
            </p>
        </div>
    </div>

    <form
        action="{{ route('admin.settings.group.update', 'language') }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div class="section-body">
            <div class="fields-grid">
                <div class="field">
                    <label for="default_locale">اللغة الافتراضية</label>

                    <select
                        id="default_locale"
                        name="settings[app.default_locale]"
                        required
                    >
                        <option value="ar"
                            @selected(old('settings.app.default_locale', $language['app.default_locale'] ?? 'ar') === 'ar')>
                            العربية
                        </option>

                        <option value="en"
                            @selected(old('settings.app.default_locale', $language['app.default_locale'] ?? 'ar') === 'en')>
                            English
                        </option>
                    </select>

                    @error('settings.app.default_locale')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="section-footer">
                <button type="submit" class="save-button">
                    <x-icon name="save" :size="17" />
                    حفظ إعدادات اللغة
                </button>
            </div>
        </div>
    </form>
</section>
{{-- إعدادات المظهر --}}
<section class="settings-card">
    <div class="section-header">
        <div class="section-icon">
            <x-icon name="palette" :size="21" />
        </div>

        <div>
            <h2 class="font-bold">إعدادات المظهر والألوان</h2>
            <p class="section-description text-xs mt-1">
                تخصيص ألوان واجهة الجامعة دون تغيير وظائف النظام.
            </p>
        </div>
    </div>

    <form
        action="{{ route('admin.settings.group.update', 'appearance') }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div class="section-body">
            <div class="fields-grid">

                <div class="field">
                    <label for="primary_color">اللون الأساسي</label>
                    <input
                        id="primary_color"
                        type="color"
                        name="settings[appearance.primary_color]"
                        value="{{ old('settings.appearance.primary_color', $appearance['appearance.primary_color'] ?? '#0d9488') }}"
                    >
                    @error('settings.appearance.primary_color')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="secondary_color">اللون الثانوي</label>
                    <input
                        id="secondary_color"
                        type="color"
                        name="settings[appearance.secondary_color]"
                        value="{{ old('settings.appearance.secondary_color', $appearance['appearance.secondary_color'] ?? '#115e59') }}"
                    >
                    @error('settings.appearance.secondary_color')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="dark_color">اللون الداكن</label>
                    <input
                        id="dark_color"
                        type="color"
                        name="settings[appearance.dark_color]"
                        value="{{ old('settings.appearance.dark_color', $appearance['appearance.dark_color'] ?? '#134e4a') }}"
                    >
                    @error('settings.appearance.dark_color')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="section-footer">
                <button type="submit" class="save-button">
                    <x-icon name="save" :size="17" />
                    حفظ إعدادات المظهر
                </button>
            </div>
        </div>
    </form>
</section>
    {{-- 2. الإعدادات الأكاديمية --}}
    <section class="settings-card">
        <div class="section-header">
            <div class="section-icon">
                <x-icon name="graduation-cap" :size="21" />
            </div>

            <div>
                <h2 class="font-bold">الإعدادات الأكاديمية</h2>
                <p class="section-description text-xs mt-1">
                    تحديد العام والفصل الدراسي الحالي.
                </p>
            </div>
        </div>

        <form
            action="{{ route('admin.settings.group.update', 'academic') }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="section-body">
                <div class="fields-grid">

                    <div class="field">
                        <label for="academic_year">العام الدراسي الحالي</label>
                        <input
                            id="academic_year"
                            type="text"
                            name="settings[academic.current_year]"
                            value="{{ old('settings.academic.current_year', $academic['academic.current_year'] ?? '') }}"
                            placeholder="مثال: 2026-2027"
                            maxlength="50"
                        >
                        @error('settings.academic.current_year')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="academic_semester">الفصل الدراسي الحالي</label>
                        <input
                            id="academic_semester"
                            type="text"
                            name="settings[academic.current_semester]"
                            value="{{ old('settings.academic.current_semester', $academic['academic.current_semester'] ?? '') }}"
                            placeholder="مثال: الفصل الدراسي الأول"
                            maxlength="50"
                        >
                        @error('settings.academic.current_semester')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="section-footer">
                    <button type="submit" class="save-button">
                        <x-icon name="save" :size="17" />
                        حفظ الإعدادات الأكاديمية
                    </button>
                </div>
            </div>
        </form>
    </section>

    {{-- 3. الإعدادات المالية --}}
    <section class="settings-card">
        <div class="section-header">
            <div class="section-icon">
                <x-icon name="banknote" :size="21" />
            </div>

            <div>
                <h2 class="font-bold">الإعدادات المالية</h2>
                <p class="section-description text-xs mt-1">
                    تحديد العملة والرمز المستخدم في المعاملات المالية.
                </p>
            </div>
        </div>

        <form
            action="{{ route('admin.settings.group.update', 'finance') }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="section-body">
                <div class="fields-grid">

                    <div class="field">
                        <label for="finance_currency">رمز العملة (ISO) *</label>
                        <input
                            id="finance_currency"
                            type="text"
                            name="settings[finance.currency]"
                            value="{{ old('settings.finance.currency', $finance['finance.currency'] ?? 'SDG') }}"
                            dir="ltr"
                            required
                            maxlength="10"
                        >
                        @error('settings.finance.currency')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="finance_currency_symbol">رمز العملة المحلي</label>
                        <input
                            id="finance_currency_symbol"
                            type="text"
                            name="settings[finance.currency_symbol]"
                            value="{{ old('settings.finance.currency_symbol', $finance['finance.currency_symbol'] ?? 'ج.س') }}"
                            maxlength="20"
                        >
                        @error('settings.finance.currency_symbol')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="section-footer">
                    <button type="submit" class="save-button">
                        <x-icon name="save" :size="17" />
                        حفظ الإعدادات المالية
                    </button>
                </div>
            </div>
        </form>
    </section>

    {{-- 4. إعدادات المعدل التراكمي --}}
    <section class="settings-card">
        <div class="section-header">
            <div class="section-icon">
                <x-icon name="chart-column" :size="21" />
            </div>

            <div>
                <h2 class="font-bold">إعدادات المعدل التراكمي (GPA)</h2>
                <p class="section-description text-xs mt-1">
                    تحديد مقياس المعدل والحدود الأكاديمية للنجاح.
                </p>
            </div>
        </div>

        <form
            action="{{ route('admin.settings.group.update', 'gpa') }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="section-body">
                <div class="fields-grid">

                    <div class="field">
                        <label for="gpa_scale">نظام حساب المعدل</label>
                        <input
                            id="gpa_scale"
                            type="text"
                            name="settings[gpa.scale]"
                            value="{{ old('settings.gpa.scale', $gpa['gpa.scale'] ?? 'both') }}"
                            maxlength="20"
                        >
                        <span class="field-help">
                            القيمة الحالية محفوظة كما هي؛ سنحدد خياراتها بعد مراجعة آلية حساب المعدل.
                        </span>
                        @error('settings.gpa.scale')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="gpa_max">أقصى قيمة للمعدل *</label>
                        <input
                            id="gpa_max"
                            type="number"
                            name="settings[gpa.max]"
                            value="{{ old('settings.gpa.max', $gpa['gpa.max'] ?? 4) }}"
                            min="0.01"
                            max="100"
                            step="0.01"
                            required
                        >
                        @error('settings.gpa.max')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="gpa_passing_score">درجة النجاح (%) *</label>
                        <input
                            id="gpa_passing_score"
                            type="number"
                            name="settings[gpa.passing_score]"
                            value="{{ old('settings.gpa.passing_score', $gpa['gpa.passing_score'] ?? 50) }}"
                            min="0"
                            max="100"
                            step="0.01"
                            required
                        >
                        @error('settings.gpa.passing_score')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="gpa_passing_gpa">أدنى معدل للنجاح</label>
                        <input
                            id="gpa_passing_gpa"
                            type="number"
                            name="settings[gpa.passing_gpa]"
                            value="{{ old('settings.gpa.passing_gpa', $gpa['gpa.passing_gpa'] ?? 1) }}"
                            min="0"
                            max="100"
                            step="0.01"
                        >
                        @error('settings.gpa.passing_gpa')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="section-footer">
                    <button type="submit" class="save-button">
                        <x-icon name="save" :size="17" />
                        حفظ إعدادات المعدل
                    </button>
                </div>
            </div>
        </form>
    </section>

    {{-- 5. ترقيم السجلات --}}
    <section class="settings-card">
        <div class="section-header">
            <div class="section-icon">
                <x-icon name="file-text" :size="21" />
            </div>

            <div>
                <h2 class="font-bold">ترقيم السجلات</h2>
                <p class="section-description text-xs mt-1">
                    التحكم في صيغ أرقام الطلاب والفواتير والإيصالات.
                </p>
            </div>
        </div>

        <form
            action="{{ route('admin.settings.group.update', 'file_number') }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="section-body">
                <div class="fields-grid">

                    <div class="field full">
                        <label for="student_format">تنسيق رقم الطالب</label>
                        <input
                            id="student_format"
                            type="text"
                            name="settings[file_number.student_format]"
                            value="{{ old('settings.file_number.student_format', $fileNumber['file_number.student_format'] ?? '{YEAR}{PROGRAM_CODE}{SEQ:4}') }}"
                            dir="ltr"
                            maxlength="100"
                        >
                        <span class="field-help">
                            الصيغة الحالية: {YEAR}{PROGRAM_CODE}{SEQ:4}
                        </span>
                        @error('settings.file_number.student_format')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="invoice_format">تنسيق رقم الفاتورة</label>
                        <input
                            id="invoice_format"
                            type="text"
                            name="settings[file_number.invoice_format]"
                            value="{{ old('settings.file_number.invoice_format', $fileNumber['file_number.invoice_format'] ?? 'INV-{YEAR}{SEMESTER_CODE}-{SEQ:5}') }}"
                            dir="ltr"
                            maxlength="100"
                        >
                        @error('settings.file_number.invoice_format')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="receipt_format">تنسيق رقم الإيصال</label>
                        <input
                            id="receipt_format"
                            type="text"
                            name="settings[file_number.receipt_format]"
                            value="{{ old('settings.file_number.receipt_format', $fileNumber['file_number.receipt_format'] ?? 'RCP-{YEAR}-{SEQ:6}') }}"
                            dir="ltr"
                            maxlength="100"
                        >
                        @error('settings.file_number.receipt_format')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="section-footer">
                    <button type="submit" class="save-button">
                        <x-icon name="save" :size="17" />
                        حفظ إعدادات الترقيم
                    </button>
                </div>
            </div>
        </form>
    </section>

    <div class="text-center muted text-xs py-3">
        إعدادات الجامعة مستقلة عن هوية وحقوق ملكية SHARK TECHNOLOGY.
    </div>

</div>
@endsection
