```php
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إيصال دفع — {{ $receiptNo }}</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Cairo', 'Segoe UI', Tahoma, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
        }

        .toolbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: #1e293b;
            padding: 12px 16px;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,.15);
        }

        .toolbar button,
        .toolbar a {
            padding: 9px 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .toolbar form {
            display: inline-flex;
            margin: 0;
        }

        .btn-print {
            background: #2563eb;
            color: #fff;
        }

        .btn-thermal {
            background: #7c3aed;
            color: #fff;
        }

        .btn-pdf {
            background: #059669;
            color: #fff;
        }

        .btn-back {
            background: #475569;
            color: #fff;
        }

        .btn-resend {
            background: #d97706;
            color: #fff;
        }

        .toolbar button:hover,
        .toolbar a:hover {
            opacity: .9;
        }

        .flash-message {
            width: min(900px, calc(100% - 24px));
            margin: 12px auto;
            padding: 12px 16px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
        }

        .flash-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .flash-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .receipt-page {
            width: 297mm;
            min-height: 200mm;
            margin: 20px auto;
            background: #fff;
            padding: 12mm;
            box-shadow: 0 4px 20px rgba(0,0,0,.1);
        }

        .copies {
            display: flex;
            width: 100%;
        }

        .copy {
            flex: 1;
            min-width: 0;
            padding: 0 10mm;
            display: flex;
            flex-direction: column;
        }

        .copy + .copy {
            border-right: 2px dashed #9ca3af;
        }

        .copy-label {
            text-align: center;
            font-size: 10px;
            font-weight: 700;
            color: #1e40af;
            background: #eff6ff;
            padding: 5px;
            border-radius: 3px;
            margin-bottom: 8px;
        }

        .receipt-header {
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 2px solid #1e293b;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }

        .receipt-header img {
            width: 56px;
            height: 56px;
            object-fit: contain;
        }

        .logo-fallback {
            width: 56px;
            height: 56px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #1e40af;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 20px;
        }

        .uni-info {
            min-width: 0;
        }

        .uni-info h2 {
            font-size: 15px;
            color: #1e3a8a;
        }

        .uni-info p {
            font-size: 11px;
            color: #64748b;
            margin-top: 3px;
        }

        .receipt-title {
            text-align: center;
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin: 8px 0;
        }

        .receipt-no {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 12px;
            display: inline-block;
            margin-bottom: 10px;
            direction: ltr;
        }

        .section-title {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            margin: 8px 0 5px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 3px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 7px 12px;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .info-item .label {
            display: block;
            color: #64748b;
            margin-bottom: 2px;
        }

        .info-item .value {
            display: block;
            font-weight: 600;
            color: #1f2937;
            overflow-wrap: anywhere;
        }

        .amount-highlight {
            background: #ecfdf5;
            border: 2px solid #10b981;
            border-radius: 6px;
            padding: 10px;
            text-align: center;
            margin: 10px 0;
        }

        .amount-highlight .label {
            font-size: 11px;
            color: #065f46;
        }

        .amount-highlight .value {
            font-size: 22px;
            font-weight: 800;
            color: #047857;
            margin-top: 3px;
        }

        .financial-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5px 12px;
            font-size: 11px;
        }

        .financial-grid .row {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            padding: 4px 0;
            border-bottom: 1px dotted #e2e8f0;
        }

        .financial-grid .row.total {
            border-top: 2px solid #1e293b;
            border-bottom: none;
            font-weight: 700;
            margin-top: 2px;
            padding-top: 5px;
        }

        .notes-box {
            background: #fefce8;
            border-right: 3px solid #eab308;
            padding: 7px 9px;
            font-size: 10px;
            margin: 8px 0;
            color: #713f12;
            overflow-wrap: anywhere;
        }

        .signatures {
            display: flex;
            gap: 20px;
            margin-top: auto;
            padding-top: 16px;
        }

        .signatures > div {
            flex: 1;
            text-align: center;
            font-size: 10px;
            color: #475569;
        }

        .signatures .box {
            height: 40px;
            border: 1px dashed #94a3b8;
            border-radius: 4px;
            margin-bottom: 4px;
        }

        .thermal {
            display: none;
        }

        body.thermal-mode .receipt-page {
            display: none;
        }

        body.thermal-mode .thermal {
            display: block;
            width: 80mm;
            max-width: 100%;
            margin: 10px auto;
            padding: 4mm;
            background: #fff;
            font-size: 10px;
            color: #000;
        }

        .thermal .t-center {
            text-align: center;
        }

        .thermal .t-line {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        .thermal .t-row {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            font-size: 10px;
            padding: 2px 0;
        }

        .thermal .t-row span:last-child {
            text-align: left;
            overflow-wrap: anywhere;
        }

        .thermal .t-amount {
            text-align: center;
            font-size: 17px;
            font-weight: 800;
            margin: 5px 0;
        }

        .thermal h3 {
            font-size: 13px;
            text-align: center;
            margin: 3px 0;
        }

        .thermal .t-small {
            font-size: 9px;
            text-align: center;
            color: #555;
            overflow-wrap: anywhere;
        }

        .thermal .t-notes {
            font-size: 9px;
            overflow-wrap: anywhere;
            margin: 5px 0;
        }

        @media screen and (max-width: 900px) {
            .receipt-page {
                width: calc(100% - 20px);
                min-height: auto;
                margin: 10px auto;
                padding: 16px;
                overflow-x: auto;
            }

            .copies {
                min-width: 650px;
            }

            .copy {
                padding: 0 12px;
            }

            .toolbar button,
            .toolbar a {
                flex: 1 1 140px;
            }

            .toolbar form {
                flex: 1 1 140px;
            }

            .toolbar form button {
                width: 100%;
            }
        }

        @media screen and (max-width: 480px) {
            .toolbar {
                padding: 10px;
            }

            .toolbar button,
            .toolbar a {
                font-size: 12px;
                padding: 9px 8px;
            }

            .receipt-page {
                padding: 10px;
            }
        }

        @page {
            size: A4 landscape;
            margin: 0;
        }

        @media print {
            body {
                background: #fff;
            }

            .toolbar,
            .flash-message {
                display: none !important;
            }

            .receipt-page {
                box-shadow: none;
                margin: 0;
                width: 100%;
                min-height: auto;
                padding: 8mm;
            }

            body.thermal-mode .receipt-page {
                display: none !important;
            }

            body.thermal-mode .thermal {
                display: block !important;
                width: 100%;
                margin: 0;
            }

            body:not(.thermal-mode) .thermal {
                display: none !important;
            }
        }
    </style>

    <style id="thermal-page-style"></style>
</head>

<body>

@php
    $studentName = $student->full_name
        ?: ($student->user?->name ?? '—');

    $paymentDate = $payment->payment_date
        ? \Illuminate\Support\Carbon::parse($payment->payment_date)->format('Y-m-d')
        : '—';

    $methodValue = $payment->method?->value ?? (string) $payment->method;
    $methodLabel = $payment->method?->label()
        ?? __('payments.methods.' . $methodValue);

    $currency = 'ج.س';

    $universityName = config('app.university_name', 'جامعة النظام');
    $logoPath = public_path('images/logo.png');
    $logoUrl = asset('images/logo.png');

    $studentUser = $student->user;

    $studentHasAccount = $studentUser
        && $studentUser->role === \App\Enums\UserRole::Student
        && $studentUser->is_active
        && filter_var($studentUser->email, FILTER_VALIDATE_EMAIL);
@endphp

<div class="toolbar">
    <button type="button" class="btn-print" onclick="printA4()">
        🖨️ طباعة A4
    </button>

    <button type="button" class="btn-thermal" onclick="printThermal()">
        🧾 طباعة حرارية 80mm
    </button>

    <button type="button" class="btn-pdf" onclick="savePdf()">
        💾 حفظ PDF
    </button>

    @if($studentHasAccount)
        <form
            method="POST"
            action="{{ route('finance.employee.students.resend-account-email', $student) }}"
            onsubmit="return confirm('سيتم إنشاء كلمة مرور مؤقتة جديدة وإرسالها إلى البريد الإلكتروني المسجل للطالب. هل تريد المتابعة؟')"
        >
            @csrf

            <button type="submit" class="btn-resend">
                ✉️ إعادة إرسال بيانات الدخول
            </button>
        </form>
    @endif

    <a class="btn-back" href="{{ route('finance.employee.payments.index') }}">
        ↩️ رجوع لتحصيلات الموظف
    </a>
</div>

@if(session('success'))
    <div class="flash-message flash-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->has('account'))
    <div class="flash-message flash-error">
        {{ $errors->first('account') }}
    </div>
@endif

{{-- إيصال A4: نسختان مستقلتان --}}
<div class="receipt-page" id="a4-view">
    <div class="copies">

        @foreach(['نسخة الطالب', 'نسخة المحاسب'] as $copyLabel)
            <div class="copy">

                <div class="copy-label">
                    {{ $copyLabel }}
                </div>

                <div class="receipt-header">
                    @if(file_exists($logoPath))
                        <img src="{{ $logoUrl }}" alt="شعار الجامعة">
                    @else
                        <div class="logo-fallback">ج</div>
                    @endif

                    <div class="uni-info">
                        <h2>{{ $universityName }}</h2>
                        <p>الإدارة المالية</p>
                    </div>
                </div>

                <div class="receipt-title">إيصال دفع مالي</div>

                <div style="text-align:center;">
                    <span class="receipt-no">{{ $receiptNo }}</span>
                </div>

                <div class="section-title">بيانات الطالب والفاتورة</div>

                <div class="info-grid">
                    <div class="info-item">
                        <span class="label">اسم الطالب</span>
                        <span class="value">{{ $studentName }}</span>
                    </div>

                    <div class="info-item">
                        <span class="label">الرقم الجامعي</span>
                        <span class="value">{{ $student->student_number ?? '—' }}</span>
                    </div>

                    <div class="info-item">
                        <span class="label">رقم الفاتورة</span>
                        <span class="value">{{ $invoice->invoice_number ?? '—' }}</span>
                    </div>

                    <div class="info-item">
                        <span class="label">تاريخ الدفع</span>
                        <span class="value">{{ $paymentDate }}</span>
                    </div>
                </div>

                <div class="section-title">تفاصيل التحصيل</div>

                <div class="info-grid">
                    <div class="info-item">
                        <span class="label">وسيلة الدفع</span>
                        <span class="value">{{ $methodLabel }}</span>
                    </div>

                    <div class="info-item">
                        <span class="label">رقم العملية المرجعي</span>
                        <span class="value">{{ $payment->reference_number ?? '—' }}</span>
                    </div>

                    <div class="info-item">
                        <span class="label">رقم القسط</span>
                        <span class="value">{{ $payment->installment_no ?? '—' }}</span>
                    </div>

                    <div class="info-item">
                        <span class="label">الموظف المستلم</span>
                        <span class="value">{{ $payment->receiver?->name ?? '—' }}</span>
                    </div>
                </div>

                <div class="amount-highlight">
                    <div class="label">المبلغ المدفوع</div>
                    <div class="value">
                        {{ number_format((float) $payment->amount, 2) }}
                        {{ $currency }}
                    </div>
                </div>

                <div class="section-title">ملخص الفاتورة</div>

                <div class="financial-grid">
                    <div class="row">
                        <span>إجمالي الفاتورة</span>
                        <strong>{{ number_format((float) $invoice->total, 2) }}</strong>
                    </div>

                    <div class="row">
                        <span>المدفوع بعد هذه الدفعة</span>
                        <strong>{{ number_format($totalPaid, 2) }}</strong>
                    </div>

                    <div class="row total">
                        <span>المتبقي</span>
                        <strong>{{ number_format($remaining, 2) }} {{ $currency }}</strong>
                    </div>
                </div>

                @if($payment->notes)
                    <div class="notes-box">
                        <strong>ملاحظات:</strong>
                        {{ $payment->notes }}
                    </div>
                @endif

                <div class="signatures">
                    <div>
                        <div class="box"></div>
                        توقيع الموظف المستلم
                    </div>

                    <div>
                        <div class="box"></div>
                        توقيع الطالب
                    </div>
                </div>

            </div>
        @endforeach

    </div>
</div>

{{-- إيصال حراري مستقل --}}
<div class="thermal" id="thermal-view">

    <div class="t-center">
        <strong>{{ $universityName }}</strong>
    </div>

    <h3>إيصال دفع مالي</h3>
    <div class="t-small">الإدارة المالية</div>

    <div class="t-line"></div>

    <div class="t-row">
        <span>رقم الإيصال</span>
        <span>{{ $receiptNo }}</span>
    </div>

    <div class="t-row">
        <span>تاريخ الدفع</span>
        <span>{{ $paymentDate }}</span>
    </div>

    <div class="t-line"></div>

    <div class="t-row">
        <span>الطالب</span>
        <span>{{ $studentName }}</span>
    </div>

    <div class="t-row">
        <span>الرقم الجامعي</span>
        <span>{{ $student->student_number ?? '—' }}</span>
    </div>

    <div class="t-row">
        <span>رقم الفاتورة</span>
        <span>{{ $invoice->invoice_number ?? '—' }}</span>
    </div>

    <div class="t-line"></div>

    <div class="t-amount">
        {{ number_format((float) $payment->amount, 2) }} {{ $currency }}
    </div>

    <div class="t-small">المبلغ المدفوع</div>

    <div class="t-line"></div>

    <div class="t-row">
        <span>إجمالي الفاتورة</span>
        <span>{{ number_format((float) $invoice->total, 2) }}</span>
    </div>

    <div class="t-row">
        <span>المدفوع بعد الدفعة</span>
        <span>{{ number_format($totalPaid, 2) }}</span>
    </div>

    <div class="t-row">
        <span>المتبقي</span>
        <span>{{ number_format($remaining, 2) }}</span>
    </div>

    <div class="t-row">
        <span>طريقة الدفع</span>
        <span>{{ $methodLabel }}</span>
    </div>

    @if($payment->reference_number)
        <div class="t-row">
            <span>رقم العملية</span>
            <span>{{ $payment->reference_number }}</span>
        </div>
    @endif

    <div class="t-line"></div>

    @if($payment->notes)
        <div class="t-notes">
            ملاحظات: {{ $payment->notes }}
        </div>
        <div class="t-line"></div>
    @endif

    <div class="t-small">
        الموظف المستلم: {{ $payment->receiver?->name ?? '—' }}
    </div>

    <div class="t-small" style="margin-top:8px;">
        شكراً لكم
    </div>

</div>

<script>
    function printA4() {
        document.body.classList.remove('thermal-mode');

        document.getElementById('thermal-page-style').textContent =
            '@page { size: A4 landscape; margin: 0; }';

        setTimeout(() => window.print(), 100);
    }

    function printThermal() {
        document.body.classList.add('thermal-mode');

        document.getElementById('thermal-page-style').textContent =
            '@page { size: 80mm auto; margin: 2mm; }';

        setTimeout(() => window.print(), 100);
    }

    function savePdf() {
        document.body.classList.remove('thermal-mode');

        document.getElementById('thermal-page-style').textContent =
            '@page { size: A4 landscape; margin: 0; }';

        setTimeout(() => window.print(), 100);
    }
</script>

</body>
</html>
