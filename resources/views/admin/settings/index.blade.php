
@extends('layouts.app')

@section('title', 'الإعدادات')

@section('content')

@php
    $groupNames = [
        'academic' => 'الإعدادات الأكاديمية',
        'app' => 'إعدادات التطبيق والنظام',
        'finance' => 'الإعدادات المالية',
        'gpa' => 'إعدادات المعدل التراكمي (GPA)',
        'file_number' => 'تنسيق أرقام الملفات',
        'general' => 'إعدادات عامة',
    ];

    $keyNames = [
        'academic.current_year' => 'السنة الدراسية الحالية',
        'academic.current_semester' => 'الفصل الدراسي الحالي',
        'app.name' => 'اسم النظام (عربي)',
        'app.name_en' => 'اسم النظام (إنجليزي)',
        'app.logo' => 'شعار النظام (Logo)',
        'app.address' => 'عنوان الجامعة',
        'app.phone' => 'رقم هاتف الجامعة',
        'app.email' => 'البريد الإلكتروني الرسمي',
        'finance.currency' => 'رمز العملة (ISO)',
        'finance.currency_symbol' => 'رمز العملة المحلي',
        'gpa.scale' => 'نظام حساب المعدل',
        'gpa.max' => 'أقصى قيمة للمعدل',
        'gpa.passing_score' => 'درجة النجاح',
        'gpa.passing_gpa' => 'أدنى معدل للنجاح',
        'file_number.student_format' => 'تنسيق رقم الطالب',
        'file_number.invoice_format' => 'تنسيق رقم الفاتورة',
        'file_number.receipt_format' => 'تنسيق رقم الإيصال',
    ];

    $groupIcons = [
        'app' => 'cog-6-tooth',
        'academic' => 'academic-cap',
        'finance' => 'banknotes',
        'gpa' => 'chart-bar',
        'file_number' => 'document-text',
        'general' => 'adjustments-horizontal',
    ];

    $groupAccents = [
        'app' => '#0d9488',
        'academic' => '#0d9488',
        'finance' => '#0d9488',
        'gpa' => '#0d9488',
        'file_number' => '#0d9488',
        'general' => '#0d9488',
    ];
@endphp

<div class="admin-settings-page container mx-auto max-w-6xl p-4 sm:p-6" dir="rtl">

    <style>
        .admin-settings-page {
            color: var(--text);
        }

        .admin-settings-page .settings-header {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: .75rem;
            padding: 1.25rem 1.5rem;
        }

        .admin-settings-page .settings-header-icon {
            width: 3rem;
            height: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: .65rem;
            background: var(--surface-2);
            color: #0d9488;
        }

        .admin-settings-page .settings-description,
        .admin-settings-page .muted {
            color: var(--text-muted);
        }

        .admin-settings-page .group-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: .75rem;
            overflow: hidden;
        }

        .admin-settings-page .group-header {
            display: flex;
            align-items: center;
            gap: .8rem;
            padding: 1rem 1.25rem;
            background: var(--surface-2);
            border-bottom: 1px solid var(--border);
        }

        .admin-settings-page .group-icon {
            width: 2.5rem;
            height: 2.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: .6rem;
            color: #0d9488;
            background: var(--surface);
            border: 1px solid var(--border);
        }

        .admin-settings-page .group-count {
            margin-right: auto;
            color: var(--text-muted);
            font-size: .75rem;
            white-space: nowrap;
        }

        .admin-settings-page .table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .admin-settings-page table {
            width: 100%;
            min-width: 620px;
            border-collapse: collapse;
        }

        .admin-settings-page thead {
            background: var(--surface);
        }

        .admin-settings-page th {
            padding: .8rem 1.25rem;
            color: var(--text-muted);
            font-size: .75rem;
            font-weight: 700;
            text-align: right;
            white-space: nowrap;
            border-bottom: 1px solid var(--border);
        }

        .admin-settings-page td {
            padding: .9rem 1.25rem;
            color: var(--text);
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .admin-settings-page tbody tr:last-child td {
            border-bottom: none;
        }

        .admin-settings-page tbody tr {
            transition: background-color .15s ease;
        }

        .admin-settings-page tbody tr:hover {
            background: var(--surface-2);
        }

        .admin-settings-page .setting-name {
            font-size: .875rem;
            font-weight: 600;
        }

        .admin-settings-page .setting-key {
            display: inline-block;
            margin-top: .35rem;
            padding: .2rem .45rem;
            border-radius: .3rem;
            background: var(--surface-2);
            border: 1px solid var(--border);
            color: var(--text-muted);
            font-family: monospace;
            font-size: .7rem;
            direction: ltr;
            text-align: left;
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        .admin-settings-page .setting-value {
            display: inline-block;
            max-width: 260px;
            padding: .4rem .65rem;
            border-radius: .4rem;
            background: var(--surface-2);
            border: 1px solid var(--border);
            color: var(--text);
            font-family: monospace;
            font-size: .75rem;
            overflow-wrap: anywhere;
            direction: auto;
        }

        .admin-settings-page .logo-preview {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 5rem;
            min-height: 3.5rem;
            padding: .4rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: .5rem;
        }

        .admin-settings-page .logo-preview img {
            max-height: 3rem;
            max-width: 9rem;
            object-fit: contain;
        }

        .admin-settings-page .edit-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            padding: .5rem .85rem;
            border-radius: .4rem;
            background: #0d9488;
            color: #fff;
            font-size: .75rem;
            font-weight: 600;
            white-space: nowrap;
            transition: background-color .2s ease;
        }

        .admin-settings-page .edit-button:hover {
            background: #0f766e;
        }

        .admin-settings-page .empty-state {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: .75rem;
            padding: 3rem 1rem;
            color: var(--text-muted);
            text-align: center;
        }

        @media (max-width: 640px) {
            .admin-settings-page {
                padding-left: .75rem;
                padding-right: .75rem;
            }

            .admin-settings-page .settings-header {
                padding: 1rem;
            }

            .admin-settings-page .group-header {
                padding: .85rem 1rem;
            }

            .admin-settings-page .group-count {
                font-size: .7rem;
            }
        }
    </style>

    {{-- رأس الصفحة --}}
    <div class="settings-header flex items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3 min-w-0">
            <div class="settings-header-icon">
                <x-icon name="cog-6-tooth" :size="25" />
            </div>

            <div class="min-w-0">
                <h1 class="text-xl sm:text-2xl font-bold">
                    إعدادات النظام
                </h1>

                <p class="settings-description text-xs sm:text-sm mt-1">
                    التحكم في إعدادات جامعة العلوم الصحية
                </p>
            </div>
        </div>

        <div class="hidden sm:block text-left shrink-0">
            <div class="muted text-xs mb-1">
                مجموعات الإعدادات
            </div>

            <div class="text-2xl font-bold text-teal-600 tabular-nums">
                {{ count($groups) }}
            </div>
        </div>
    </div>

    {{-- مجموعات الإعدادات --}}
    @forelse ($groups as $group => $items)
        @php
            $groupName = $groupNames[$group] ?? ucfirst($group);
            $groupIcon = $groupIcons[$group] ?? 'adjustments-horizontal';
        @endphp

        <section class="group-card mb-5">

            <div class="group-header">
                <div class="group-icon">
                    <x-icon :name="$groupIcon" :size="20" />
                </div>

                <h2 class="text-sm sm:text-base font-bold">
                    {{ $groupName }}
                </h2>

                <span class="group-count">
                    {{ count($items) }} إعداد
                </span>
            </div>

            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th class="w-5/12">اسم الإعداد</th>
                            <th class="w-5/12 text-center">القيمة الحالية</th>
                            <th class="w-2/12 text-center">الإجراء</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($items as $key => $value)
                            <tr>
                                <td>
                                    <div class="setting-name">
                                        {{ $keyNames[$key] ?? $key }}
                                    </div>

                                    <code class="setting-key">
                                        {{ $key }}
                                    </code>
                                </td>

                                <td class="text-center">
                                    @if ($key === 'app.logo' && $value)
                                        <span class="logo-preview">
                                            <img
                                                src="{{ asset('storage/' . $value) }}"
                                                alt="شعار النظام"
                                            >
                                        </span>
                                    @else
                                        <span class="setting-value">
                                            {{ $value ?: 'غير محدد' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a
                                        href="{{ route('admin.settings.edit', $key) }}"
                                        class="edit-button"
                                    >
                                        <x-icon name="pencil" :size="14" />
                                        تعديل
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </section>

    @empty
        <div class="empty-state">
            <x-icon name="inbox" :size="42" class="mx-auto mb-3" />

            <p class="font-medium">
                لا توجد إعدادات.
            </p>
        </div>
    @endforelse

</div>
@endsection
