@extends('layouts.app')

@section('title', $student->display_name)

@section('content')
@php
    $gender = $student->gender instanceof \BackedEnum
        ? $student->gender->value
        : $student->gender;

    $status = $student->status instanceof \BackedEnum
        ? $student->status->value
        : $student->status;

    $statusColor = match ($status) {
        'active' => 'success',
        'suspended' => 'warning',
        'graduated' => 'info',
        'withdrawn' => 'danger',
        default => 'primary',
    };

    $financeColor = match ($student->finance_status) {
        'paid' => 'success',
        'partial' => 'warning',
        'waived' => 'info',
        default => 'danger',
    };

    $financeLabels = [
        'paid' => 'مدفوع',
        'partial' => 'مدفوع جزئياً',
        'pending' => 'معلق',
        'waived' => 'معفى',
    ];

    $financeLabel = $financeLabels[$student->finance_status] ?? $student->finance_status ?? '—';

    $photoUrl = $student->photo
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($student->photo)
        : null;

    $registrationsCount = $student->registrations->count();
    $invoicesCount = $student->invoices->count();
    $resultsCount = $student->results->count();

    $formatDate = fn ($date) => $date
        ? \Illuminate\Support\Carbon::parse($date)->format('Y/m/d')
        : '—';

    $formatMoney = fn ($amount) => $amount !== null
        ? number_format((float) $amount, 2)
        : '—';

    $value = fn ($item) => filled($item) ? $item : '—';
@endphp

<div class="student-profile-page space-y-6">

    {{-- Header --}}
    <header class="profile-header">
        <div class="profile-heading">
            <div class="profile-avatar">
                @if ($photoUrl)
                    <img src="{{ $photoUrl }}" alt="{{ $student->display_name }}">
                @else
                    <x-icon name="user" :size="32" />
                @endif
            </div>

            <div class="min-w-0">
                <div class="profile-eyebrow">ملف الطالب</div>

                <h1 class="profile-name">
                    {{ $student->display_name }}
                </h1>

                <div class="profile-meta">
                    <span>
                        <x-icon name="hash" :size="14" />
                        {{ $student->student_number }}
                    </span>

                    <span>
                        <x-icon name="graduation-cap" :size="14" />
                        {{ $student->program?->name ?? '—' }}
                    </span>

                    @if ($student->batch)
                        <span>
                            <x-icon name="calendar" :size="14" />
                            {{ $student->batch->name }}
                        </span>
                    @endif
                </div>

                <div class="profile-badges">
                    <x-badge :color="$statusColor">
                        {{ __('students.statuses.' . $status) }}
                    </x-badge>

                    @if (method_exists($student, 'trashed') && $student->trashed())
                        <x-badge color="warning">
                            {{ __('students.show.deleted_badge') }}
                        </x-badge>
                    @endif
                </div>
            </div>
        </div>

        <div class="profile-actions">
            @if (!(method_exists($student, 'trashed') && $student->trashed()))
                <x-button variant="primary" :href="route('registrar.students.edit', $student)">
                    <x-icon name="pencil" :size="16" />
                    <span class="ms-1">{{ __('students.actions.edit') }}</span>
                </x-button>
            @endif

            <x-button variant="secondary" :href="route('registrar.students.index')">
                <x-icon name="arrow-left" :size="16" />
                <span class="ms-1">{{ __('students.actions.back') }}</span>
            </x-button>

            @if (method_exists($student, 'trashed') && $student->trashed())
                <form method="POST"
                      action="{{ route('registrar.students.restore', $student->id) }}"
                      onsubmit="return confirm({{ json_encode(__('students.actions.confirm_restore')) }});">
                    @csrf
                    <x-button variant="secondary" type="submit">
                        <x-icon name="refresh-cw" :size="16" />
                        {{ __('students.actions.restore') }}
                    </x-button>
                </form>
            @else
                <form method="POST"
                      action="{{ route('registrar.students.destroy', $student) }}"
                      onsubmit="return confirm({{ json_encode(__('students.actions.confirm_delete')) }});">
                    @csrf
                    @method('DELETE')
                    <x-button variant="secondary" type="submit" class="text-red-600">
                        <x-icon name="trash" :size="16" />
                        {{ __('students.actions.delete') }}
                    </x-button>
                </form>
            @endif
        </div>
    </header>

    @if (method_exists($student, 'trashed') && $student->trashed())
        <div class="profile-alert">
            <x-icon name="alert-circle" :size="19" />
            <span>{{ __('students.show.deleted_badge') }}</span>
        </div>
    @endif

    {{-- Summary --}}
    <section class="profile-stats">
        <article class="profile-stat">
            <div class="stat-icon">
                <x-icon name="file-text" :size="20" />
            </div>
            <div>
                <div class="stat-label">{{ __('students.stats.registrations') }}</div>
                <div class="stat-value">{{ number_format($registrationsCount) }}</div>
            </div>
        </article>

        <article class="profile-stat">
            <div class="stat-icon">
                <x-icon name="receipt" :size="20" />
            </div>
            <div>
                <div class="stat-label">{{ __('students.stats.invoices') }}</div>
                <div class="stat-value">{{ number_format($invoicesCount) }}</div>
            </div>
        </article>

        <article class="profile-stat">
            <div class="stat-icon">
                <x-icon name="award" :size="20" />
            </div>
            <div>
                <div class="stat-label">{{ __('students.stats.results') }}</div>
                <div class="stat-value">{{ number_format($resultsCount) }}</div>
            </div>
        </article>

        <article class="profile-stat finance-stat">
            <div class="stat-icon">
                <x-icon name="wallet" :size="20" />
            </div>
            <div>
                <div class="stat-label">الحالة المالية</div>
                <div class="stat-value finance-value">
                    <x-badge :color="$financeColor">{{ $financeLabel }}</x-badge>
                </div>
            </div>
        </article>
    </section>

    {{-- Tabs --}}
    <section class="profile-content" id="student-tabs">
        <div class="profile-tabs" role="tablist" aria-label="أقسام ملف الطالب">
            <button type="button" class="profile-tab is-active"
                    data-tab="details" role="tab" aria-selected="true">
                <x-icon name="user" :size="17" />
                <span>{{ __('students.show.details') }}</span>
            </button>

            <button type="button" class="profile-tab"
                    data-tab="registrations" role="tab" aria-selected="false">
                <x-icon name="book" :size="17" />
                <span>{{ __('students.show.registrations') }}</span>
                <span class="tab-count">{{ $registrationsCount }}</span>
            </button>

            <button type="button" class="profile-tab"
                    data-tab="invoices" role="tab" aria-selected="false">
                <x-icon name="receipt" :size="17" />
                <span>{{ __('students.show.invoices') }}</span>
                <span class="tab-count">{{ $invoicesCount }}</span>
            </button>

            <button type="button" class="profile-tab"
                    data-tab="results" role="tab" aria-selected="false">
                <x-icon name="award" :size="17" />
                <span>{{ __('students.show.results') }}</span>
                <span class="tab-count">{{ $resultsCount }}</span>
            </button>
        </div>

        {{-- Details --}}
        <div data-panel="details" class="profile-panel">
            <div class="profile-section">
                <div class="section-heading">
                    <div class="section-icon">
                        <x-icon name="user" :size="19" />
                    </div>
                    <div>
                        <h2>{{ __('students.show.personal') }}</h2>
                        <p>المعلومات الشخصية وبيانات الهوية</p>
                    </div>
                </div>

                <div class="details-grid">
                    <div class="detail-item">
                        <span>{{ __('students.fields.name') }}</span>
                        <strong>{{ $value($student->full_name ?: $student->user?->name) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ __('students.fields.email') }}</span>
                        <strong dir="ltr">{{ $value($student->email ?: $student->user?->email) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ __('students.fields.student_number') }}</span>
                        <strong class="number-value">{{ $student->student_number }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ __('students.fields.national_id') }}</span>
                        <strong>{{ $value($student->national_id) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ __('students.fields.date_of_birth') }}</span>
                        <strong>{{ $formatDate($student->date_of_birth) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ __('students.fields.gender') }}</span>
                        <strong>{{ $gender ? __('students.genders.' . $gender) : '—' }}</strong>
                    </div>
                </div>
            </div>

            <div class="profile-section">
                <div class="section-heading">
                    <div class="section-icon">
                        <x-icon name="graduation-cap" :size="19" />
                    </div>
                    <div>
                        <h2>{{ __('students.show.academic') }}</h2>
                        <p>بيانات البرنامج والدفعة والقيد الأكاديمي</p>
                    </div>
                </div>

                <div class="details-grid">
                    <div class="detail-item">
                        <span>{{ __('students.fields.program') }}</span>
                        <strong>{{ $value($student->program?->name) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>الدفعة</span>
                        <strong>{{ $value($student->batch?->name) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>المستوى الدراسي</span>
                        <strong>{{ $value($student->level) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ __('students.fields.enrollment_date') }}</span>
                        <strong>{{ $formatDate($student->enrollment_date) }}</strong>
                    </div>

                    {{-- Graduation project defense date --}}
                    <div class="detail-item">
                        <span>تاريخ مناقشة مشروع التخرج</span>
                        <strong>{{ $formatDate($student->project_defended_at) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ __('students.fields.status') }}</span>
                        <strong>
                            <x-badge :color="$statusColor">
                                {{ __('students.statuses.' . $status) }}
                            </x-badge>
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span>الرقم الداخلي</span>
                        <strong>{{ $student->id }}</strong>
                    </div>
                </div>
            </div>

            <div class="profile-section">
                <div class="section-heading">
                    <div class="section-icon">
                        <x-icon name="phone" :size="19" />
                    </div>
                    <div>
                        <h2>{{ __('students.show.contact') }}</h2>
                        <p>وسائل الاتصال والعنوان السكني</p>
                    </div>
                </div>

                <div class="details-grid">
                    <div class="detail-item">
                        <span>{{ __('students.fields.phone') }}</span>
                        <strong dir="ltr">{{ $value($student->phone) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ __('students.fields.address') }}</span>
                        <strong>{{ $value($student->address) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>الولاية</span>
                        <strong>{{ $value($student->state) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>المحلية</span>
                        <strong>{{ $value($student->district) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>الحي / المنطقة</span>
                        <strong>{{ $value($student->block) }}</strong>
                    </div>
                </div>
            </div>

            <div class="profile-section">
                <div class="section-heading">
                    <div class="section-icon">
                        <x-icon name="users" :size="19" />
                    </div>
                    <div>
                        <h2>بيانات الأسرة وجهات الاتصال</h2>
                        <p>بيانات ولي الأمر والأسرة</p>
                    </div>
                </div>

                <div class="details-grid">
                    <div class="detail-item">
                        <span>اسم ولي الأمر</span>
                        <strong>{{ $value($student->next_of_kin_name) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>هاتف ولي الأمر</span>
                        <strong dir="ltr">{{ $value($student->next_of_kin_phone) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>اسم الأم</span>
                        <strong>{{ $value($student->mother_name) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>هاتف الأم</span>
                        <strong dir="ltr">{{ $value($student->mother_phone) }}</strong>
                    </div>
                </div>
            </div>

            <div class="profile-section">
                <div class="section-heading">
                    <div class="section-icon">
                        <x-icon name="file-text" :size="19" />
                    </div>
                    <div>
                        <h2>بيانات الشهادة السابقة</h2>
                        <p>معلومات المؤهل الذي التحق الطالب بموجبه</p>
                    </div>
                </div>

                <div class="details-grid">
                    <div class="detail-item">
                        <span>نوع الشهادة</span>
                        <strong>{{ $value($student->certificate_type) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>تاريخ الشهادة</span>
                        <strong>{{ $formatDate($student->certificate_date) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>درجة الشهادة</span>
                        <strong>{{ $value($student->certificate_score) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>المهنة</span>
                        <strong>{{ $value($student->occupation) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>تاريخ التعيين</span>
                        <strong>{{ $formatDate($student->appointment_date) }}</strong>
                    </div>

                    <div class="detail-item detail-item-wide">
                        <span>ملاحظات أكاديمية</span>
                        <strong class="detail-notes">{{ $value($student->academic_notes) }}</strong>
                    </div>
                </div>
            </div>

            <div class="profile-section">
                <div class="section-heading">
                    <div class="section-icon">
                        <x-icon name="wallet" :size="19" />
                    </div>
                    <div>
                        <h2>البيانات المالية الأولية</h2>
                        <p>الرسوم وإيصالات التسجيل والدراسة</p>
                    </div>
                </div>

                <div class="details-grid">
                    <div class="detail-item">
                        <span>رسوم التسجيل</span>
                        <strong>{{ $formatMoney($student->registration_fee) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>رسوم التسجيل كتابةً</span>
                        <strong>{{ $value($student->registration_fee_words) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>رسوم الدراسة</span>
                        <strong>{{ $formatMoney($student->tuition_fee) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>رسوم الدراسة كتابةً</span>
                        <strong>{{ $value($student->tuition_fee_words) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>رقم إيصال التسجيل</span>
                        <strong>{{ $value($student->registration_receipt_no) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>رقم إيصال الدراسة</span>
                        <strong>{{ $value($student->tuition_receipt_no) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>اسم المحاسب</span>
                        <strong>{{ $value($student->accountant_name) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>اسم المسجل</span>
                        <strong>{{ $value($student->registrar_name) }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>الحالة المالية</span>
                        <strong>
                            <x-badge :color="$financeColor">{{ $financeLabel }}</x-badge>
                        </strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Registrations --}}
        <div data-panel="registrations" class="profile-panel hidden">
            <div class="profile-section">
                <div class="section-heading">
                    <div class="section-icon">
                        <x-icon name="book" :size="19" />
                    </div>
                    <div>
                        <h2>{{ __('students.show.registrations') }}</h2>
                        <p>المقررات التي سجل فيها الطالب</p>
                    </div>
                </div>

                @if ($student->registrations->isEmpty())
                    <div class="profile-empty">
                        <x-icon name="book-open" :size="30" />
                        <strong>لا توجد تسجيلات حتى الآن</strong>
                        <span>ستظهر تسجيلات الطالب هنا عند إضافتها.</span>
                    </div>
                @else
                    <div class="table-wrapper">
                        <table class="profile-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('students.fields.program') }}</th>
                                    <th>{{ __('students.fields.status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($student->registrations as $registration)
                                    <tr>
                                        <td>{{ $registration->id }}</td>
                                        <td>{{ $registration->course?->name ?? '—' }}</td>
                                        <td>{{ $registration->status ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- Invoices --}}
        <div data-panel="invoices" class="profile-panel hidden">
            <div class="profile-section">
                <div class="section-heading">
                    <div class="section-icon">
                        <x-icon name="receipt" :size="19" />
                    </div>
                    <div>
                        <h2>{{ __('students.show.invoices') }}</h2>
                        <p>الفواتير المالية المسجلة للطالب</p>
                    </div>
                </div>

                @if ($student->invoices->isEmpty())
                    <div class="profile-empty">
                        <x-icon name="receipt" :size="30" />
                        <strong>لا توجد فواتير حتى الآن</strong>
                        <span>ستظهر الفواتير هنا عند إصدارها.</span>
                    </div>
                @else
                    <div class="table-wrapper">
                        <table class="profile-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>رقم الفاتورة</th>
                                    <th>{{ __('students.fields.status') }}</th>
                                    <th>الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($student->invoices as $invoice)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="number-value">
                                            {{ $invoice->invoice_number ?? $invoice->id }}
                                        </td>
                                        <td>{{ $invoice->status ?? '—' }}</td>
                                        <td>{{ $formatMoney($invoice->total_amount ?? null) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- Results --}}
        <div data-panel="results" class="profile-panel hidden">
            <div class="profile-section">
                <div class="section-heading">
                    <div class="section-icon">
                        <x-icon name="award" :size="19" />
                    </div>
                    <div>
                        <h2>{{ __('students.show.results') }}</h2>
                        <p>النتائج والدرجات الأكاديمية</p>
                    </div>
                </div>

                @if ($student->results->isEmpty())
                    <div class="profile-empty">
                        <x-icon name="award" :size="30" />
                        <strong>لا توجد نتائج حتى الآن</strong>
                        <span>ستظهر نتائج الطالب هنا عند اعتمادها.</span>
                    </div>
                @else
                    <div class="table-wrapper">
                        <table class="profile-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>رقم التسجيل</th>
                                    <th>الدرجة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($student->results as $result)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $result->registration_id }}</td>
                                        <td>{{ $result->mark ?? $result->score ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>

<style>
.student-profile-page {
    --profile-primary: #0d9488;
    --profile-primary-dark: #115e59;
    --profile-border: #e5e7eb;
    --profile-muted: #64748b;
    color: var(--text-primary, #1f2937);
}

.dark .student-profile-page {
    --profile-border: #334155;
    --profile-muted: #94a3b8;
}

.student-profile-page .profile-header,
.student-profile-page .profile-section,
.student-profile-page .profile-stat {
    background: var(--surface, #fff);
    border: 1px solid var(--profile-border);
    border-radius: 16px;
}

.student-profile-page .profile-header {
    padding: 24px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
}

.student-profile-page .profile-heading {
    display: flex;
    align-items: center;
    gap: 18px;
    min-width: 0;
}

.student-profile-page .profile-avatar {
    width: 82px;
    height: 82px;
    flex: 0 0 82px;
    border-radius: 20px;
    display: grid;
    place-items: center;
    overflow: hidden;
    color: white;
    background: linear-gradient(145deg, #0d9488, #115e59);
}

.student-profile-page .profile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.student-profile-page .profile-eyebrow {
    color: var(--profile-muted);
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 5px;
}

.student-profile-page .profile-name {
    font-size: clamp(20px, 3vw, 27px);
    line-height: 1.4;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.student-profile-page .profile-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 16px;
    margin-top: 8px;
    color: var(--profile-muted);
    font-size: 13px;
}

.student-profile-page .profile-meta span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.student-profile-page .profile-badges {
    display: flex;
    gap: 8px;
    margin-top: 12px;
    flex-wrap: wrap;
}

.student-profile-page .profile-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

.student-profile-page .profile-actions form {
    display: inline-flex;
}

.student-profile-page .profile-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px 16px;
    border: 1px solid #f59e0b55;
    background: #f59e0b12;
    color: #b45309;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
}

.dark .student-profile-page .profile-alert {
    color: #fbbf24;
}

.student-profile-page .profile-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
}

.student-profile-page .profile-stat {
    padding: 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}

.student-profile-page .stat-icon,
.student-profile-page .section-icon {
    width: 42px;
    height: 42px;
    flex: 0 0 42px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    color: var(--profile-primary);
    background: #0d948814;
}

.student-profile-page .stat-label {
    color: var(--profile-muted);
    font-size: 12px;
    margin-bottom: 5px;
}

.student-profile-page .stat-value {
    font-size: 24px;
    font-weight: 800;
    line-height: 1.2;
}

.student-profile-page .finance-value {
    font-size: 15px;
}

.student-profile-page .profile-content {
    min-width: 0;
}

.student-profile-page .profile-tabs {
    display: flex;
    align-items: center;
    gap: 5px;
    border-bottom: 1px solid var(--profile-border);
    overflow-x: auto;
    scrollbar-width: thin;
    margin-bottom: 18px;
}

.student-profile-page .profile-tab {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex: 0 0 auto;
    padding: 13px 16px;
    color: var(--profile-muted);
    font-size: 13px;
    font-weight: 700;
    border-bottom: 2px solid transparent;
    transition: color .18s, border-color .18s, background .18s;
    white-space: nowrap;
}

.student-profile-page .profile-tab:hover {
    color: var(--profile-primary);
    background: #0d948808;
}

.student-profile-page .profile-tab.is-active {
    color: var(--profile-primary);
    border-bottom-color: var(--profile-primary);
}

.student-profile-page .tab-count {
    min-width: 21px;
    height: 21px;
    padding: 0 5px;
    border-radius: 7px;
    display: inline-grid;
    place-items: center;
    background: #0d948814;
    color: var(--profile-primary);
    font-size: 11px;
}

.student-profile-page .profile-panel {
    display: block;
}

.student-profile-page .profile-section {
    padding: 24px;
    margin-bottom: 16px;
}

.student-profile-page .section-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    padding-bottom: 18px;
    margin-bottom: 18px;
    border-bottom: 1px solid var(--profile-border);
}

.student-profile-page .section-heading h2 {
    font-size: 16px;
    font-weight: 800;
}

.student-profile-page .section-heading p {
    margin-top: 3px;
    color: var(--profile-muted);
    font-size: 12px;
}

.student-profile-page .details-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px 24px;
}

.student-profile-page .detail-item {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.student-profile-page .detail-item > span {
    color: var(--profile-muted);
    font-size: 12px;
}

.student-profile-page .detail-item > strong {
    font-size: 13px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.student-profile-page .detail-item-wide {
    grid-column: 1 / -1;
}

.student-profile-page .detail-notes {
    white-space: pre-wrap;
    line-height: 1.8;
}

.student-profile-page .number-value {
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    direction: ltr;
    text-align: start;
}

.student-profile-page .table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.student-profile-page .profile-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    text-align: start;
}

.student-profile-page .profile-table th {
    padding: 13px 15px;
    color: var(--profile-muted);
    background: var(--surface-secondary, #f8fafc);
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.student-profile-page .profile-table td {
    padding: 14px 15px;
    border-bottom: 1px solid var(--profile-border);
    white-space: nowrap;
}

.student-profile-page .profile-table tbody tr:last-child td {
    border-bottom: 0;
}

.student-profile-page .profile-table tbody tr:hover {
    background: #0d948808;
}

.student-profile-page .profile-empty {
    min-height: 190px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    text-align: center;
    color: var(--profile-muted);
}

.student-profile-page .profile-empty > svg {
    color: var(--profile-primary);
    opacity: .7;
}

.student-profile-page .profile-empty strong {
    color: var(--text-primary, #1f2937);
    font-size: 14px;
}

.student-profile-page .profile-empty span {
    font-size: 12px;
}

.dark .student-profile-page .profile-section,
.dark .student-profile-page .profile-header,
.dark .student-profile-page .profile-stat {
    background: var(--surface, #1e293b);
}

.dark .student-profile-page .profile-table th {
    background: var(--surface-secondary, #0f172a);
}

@media (max-width: 1024px) {
    .student-profile-page .profile-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .student-profile-page .details-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 640px) {
    .student-profile-page .profile-header {
        padding: 17px;
    }

    .student-profile-page .profile-heading {
        align-items: flex-start;
        gap: 12px;
    }

    .student-profile-page .profile-avatar {
        width: 60px;
        height: 60px;
        flex-basis: 60px;
        border-radius: 15px;
    }

    .student-profile-page .profile-actions {
        width: 100%;
    }

    .student-profile-page .profile-actions > *,
    .student-profile-page .profile-actions form {
        flex: 1 1 auto;
    }

    .student-profile-page .profile-actions form > * {
        width: 100%;
    }

    .student-profile-page .profile-stats {
        gap: 9px;
    }

    .student-profile-page .profile-stat {
        padding: 13px;
        gap: 9px;
    }

    .student-profile-page .stat-icon {
        width: 35px;
        height: 35px;
        flex-basis: 35px;
    }

    .student-profile-page .stat-value {
        font-size: 19px;
    }

    .student-profile-page .profile-section {
        padding: 17px;
    }

    .student-profile-page .details-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .student-profile-page .profile-tab {
        padding: 12px 11px;
        font-size: 12px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .student-profile-page * {
        transition: none !important;
    }
}
</style>

<script>
(function () {
    const root = document.getElementById('student-tabs');
    if (!root) return;

    const buttons = root.querySelectorAll('[data-tab]');
    const panels = root.querySelectorAll('[data-panel]');

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            const selected = button.dataset.tab;

            buttons.forEach(function (item) {
                const active = item === button;

                item.classList.toggle('is-active', active);
                item.setAttribute('aria-selected', active ? 'true' : 'false');
            });

            panels.forEach(function (panel) {
                const visible = panel.dataset.panel === selected;
                panel.classList.toggle('hidden', !visible);
            });
        });
    });
})();
</script>
@endsection