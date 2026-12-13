<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إيصال دفع — {{ $receiptNo }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Cairo', 'Segoe UI', Tahoma, sans-serif; background: #f3f4f6; color: #1f2937; }

        /* ===== Toolbar (لا يُطبع) ===== */
        .toolbar {
            position: sticky; top: 0; z-index: 50;
            background: #1e293b; padding: 12px 16px;
            display: flex; gap: 8px; flex-wrap: wrap; justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,.15);
        }
        .toolbar button, .toolbar a {
            padding: 8px 16px; border-radius: 6px; border: none; cursor: pointer;
            font-family: inherit; font-size: 14px; font-weight: 600; text-decoration: none;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-print   { background: #2563eb; color: #fff; }
        .btn-thermal { background: #7c3aed; color: #fff; }
        .btn-pdf     { background: #059669; color: #fff; }
        .btn-back    { background: #475569; color: #fff; }
        .toolbar button:hover, .toolbar a:hover { opacity: .9; }

        /* ===== A4 Landscape ===== */
        .receipt-page {
            width: 297mm; min-height: 200mm;
            margin: 20px auto; background: #fff;
            padding: 12mm;
            box-shadow: 0 4px 20px rgba(0,0,0,.1);
        }

        .copies { display: flex; gap: 0; }

        .copy {
            flex: 1; padding: 0 10mm;
            display: flex; flex-direction: column;
        }
        .copy + .copy { border-right: 2px dashed #9ca3af; }

        .receipt-header { display: flex; align-items: center; gap: 12px; border-bottom: 2px solid #1e293b; padding-bottom: 8px; margin-bottom: 10px; }
        .receipt-header img { width: 56px; height: 56px; object-fit: contain; }
        .receipt-header .logo-fallback {
            width: 56px; height: 56px; border-radius: 50%; background: #1e40af; color: #fff;
            display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 20px;
        }
        .receipt-header .uni-info h2 { font-size: 15px; color: #1e3a8a; }
        .receipt-header .uni-info p  { font-size: 11px; color: #64748b; }
        .receipt-title { text-align: center; font-size: 16px; font-weight: 700; color: #1e293b; margin: 8px 0; }

        .receipt-no {
            background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af;
            padding: 4px 10px; border-radius: 4px; font-weight: 700; font-size: 12px;
            display: inline-block; margin-bottom: 10px;
        }

        .section-title { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin: 8px 0 4px; border-bottom: 1px solid #e2e8f0; padding-bottom: 2px; }

        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 4px 12px; font-size: 11px; margin-bottom: 6px; }
        .info-grid .label { color: #64748b; }
        .info-grid .value { font-weight: 600; color: #1f2937; }

        .amount-highlight {
            background: #ecfdf5; border: 2px solid #10b981; border-radius: 6px;
            padding: 10px; text-align: center; margin: 10px 0;
        }
        .amount-highlight .label { font-size: 11px; color: #065f46; }
        .amount-highlight .value { font-size: 22px; font-weight: 800; color: #047857; }

        .financial-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 4px 12px; font-size: 11px; }
        .financial-grid .row { display: flex; justify-content: space-between; padding: 3px 0; border-bottom: 1px dotted #e2e8f0; }
        .financial-grid .row.total { border-top: 2px solid #1e293b; border-bottom: none; font-weight: 700; font-size: 12px; margin-top: 2px; padding-top: 4px; }

        .notes-box { background: #fefce8; border-right: 3px solid #eab308; padding: 6px 8px; font-size: 10px; margin: 6px 0; color: #713f12; }

        .thumb { width: 80px; height: 80px; object-fit: cover; border: 1px solid #d1d5db; border-radius: 4px; margin-top: 4px; }

        .signatures { display: flex; gap: 20px; margin-top: auto; padding-top: 16px; }
        .signatures > div { flex: 1; text-align: center; font-size: 10px; color: #475569; }
        .signatures .box { height: 40px; border: 1px dashed #94a3b8; border-radius: 4px; margin-bottom: 4px; }

        .copy-label { text-align: center; font-size: 10px; font-weight: 700; color: #1e40af; background: #eff6ff; padding: 3px; border-radius: 3px; margin-bottom: 6px; }

        /* ===== Thermal 80mm ===== */
        .thermal { display: none; }
        body.thermal-mode .receipt-page { display: none; }
        body.thermal-mode .thermal {
            display: block; width: 80mm; margin: 10px auto; padding: 4mm;
            background: #fff; font-size: 10px;
        }
        .thermal .t-center { text-align: center; }
        .thermal .t-line { border-top: 1px dashed #000; margin: 4px 0; }
        .thermal .t-row { display: flex; justify-content: space-between; font-size: 10px; padding: 1px 0; }
        .thermal .t-amount { text-align: center; font-size: 16px; font-weight: 800; margin: 4px 0; }
        .thermal h3 { font-size: 12px; text-align: center; margin: 2px 0; }
        .thermal .t-small { font-size: 9px; text-align: center; color: #555; }

        /* ===== @media print ===== */
        @page { size: A4 landscape; margin: 0; }

        @media print {
            body { background: #fff; }
            .toolbar { display: none !important; }
            .receipt-page { box-shadow: none; margin: 0; width: 100%; min-height: auto; padding: 8mm; }
        }
    </style>
    <style id="thermal-page-style"></style>
</head>
<body>

{{-- ===== Toolbar ===== --}}
<div class="toolbar">
    <button class="btn-print" onclick="printA4()">🖨️ طباعة A4</button>
    <button class="btn-thermal" onclick="printThermal()">🧾 طباعة حرارية 80mm</button>
    <button class="btn-pdf" onclick="savePdf()">💾 حفظ PDF</button>
    <a class="btn-back" href="{{ route('finance.payments.index') }}">↩️ رجوع للمدفوعات</a>
</div>

{{-- ===== A4 Landscape — نسختان ===== --}}
<div class="receipt-page" id="a4-view">
    <div class="copies">

        {{-- النسخة 1: الطالب --}}
        <div class="copy">
            @include('finance.payments._receipt_copy', ['copyLabel' => 'نسخة الطالب'])
        </div>

        {{-- النسخة 2: المحاسب --}}
        <div class="copy">
            @include('finance.payments._receipt_copy', ['copyLabel' => 'نسخة المحاسب'])
        </div>

    </div>
</div>

{{-- ===== Thermal 80mm ===== --}}
<div class="thermal" id="thermal-view">
    <div class="t-center"><strong>الجامعة</strong></div>
    <div class="t-small">إيصال دفع مالي</div>
    <div class="t-line"></div>
    <div class="t-row"><span>رقم الإيصال</span><span>{{ $receiptNo }}</span></div>
    <div class="t-row"><span>التاريخ</span><span>{{ $payment->created_at->format('Y-m-d H:i') }}</span></div>
    <div class="t-line"></div>
    <div class="t-row"><span>الطالب</span><span>{{ $student->full_name }}</span></div>
    <div class="t-row"><span>رقم النظام</span><span>{{ $student->student_number }}</span></div>
    <div class="t-row"><span>الفاتورة</span><span>{{ $invoice->invoice_number }}</span></div>
    <div class="t-line"></div>
    <div class="t-amount">{{ number_format((float) $payment->amount, 2) }}ج.س</div>
    <div class="t-small">المبلغ المدفوع</div>
    <div class="t-line"></div>
    <div class="t-row"><span>إجمالي الفاتورة</span><span>{{ number_format((float) $invoice->total, 2) }}</span></div>
    <div class="t-row"><span>المدفوع بعد الدفعة</span><span>{{ number_format((float) $totalPaid, 2) }}</span></div>
    <div class="t-row"><span>المتبقي</span><span>{{ number_format((float) $remaining, 2) }}</span></div>
    <div class="t-row"><span>طريقة الدفع</span><span>{{ $payment->method?->label() ?? $payment->method }}</span></div>
    @if($payment->reference_number)
        <div class="t-row"><span>رقم العملية</span><span>{{ $payment->reference_number }}</span></div>
    @endif
    <div class="t-line"></div>
    @if($payment->notes)
        <div class="t-small">ملاحظات: {{ $payment->notes }}</div>
    @endif
    <div class="t-line"></div>
    <div class="t-small">المحاسب: {{ $payment->receiver?->name ?? '—' }}</div>
    <div class="t-small" style="margin-top:8px;">شكرًا لكم</div>
</div>

<script>
function printA4() {
    document.body.classList.remove('thermal-mode');
    document.getElementById('thermal-page-style').textContent = '';
    setTimeout(() => window.print(), 100);
}

function printThermal() {
    document.body.classList.add('thermal-mode');
    document.getElementById('thermal-page-style').textContent = '@page { size: 80mm auto; margin: 2mm; }';
    setTimeout(() => window.print(), 100);
}

function savePdf() {
    document.body.classList.remove('thermal-mode');
    document.getElementById('thermal-page-style').textContent = '@page { size: A4 landscape; margin: 0; }';
    setTimeout(() => window.print(), 100);
}
</script>
</body>
</html>