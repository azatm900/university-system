<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">

    <style>
        @page {
            size: 85.6mm 54mm;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 85.6mm;
            height: 54mm;
            margin: 0;
            padding: 0;
            font-family: cairo, sans-serif;
            direction: rtl;
            color: #172033;
        }

        .card {
            width: 85.6mm;
            height: 54mm;
            overflow: hidden;
            border: 0.3mm solid #d5dce5;
            background: #ffffff;
            position: relative;
        }

        .header {
            height: 8mm;
            padding: 1mm 3mm;
            text-align: center;
            border-bottom: 0.25mm solid #d5dce5;
        }

        .university {
            font-size: 10pt;
            font-weight: bold;
            line-height: 1.3;
        }

        .subtitle {
            font-size: 6pt;
            color: #64748b;
            line-height: 1.2;
        }

        .content {
            height: 33mm;
            padding: 2mm 3mm;
            display: flex;
            gap: 3mm;
            direction: rtl;
        }

        .photo {
            width: 19mm;
            height: 25mm;
            object-fit: cover;
            border: 0.25mm solid #d5dce5;
        }

        .details {
            flex: 1;
            min-width: 0;
            padding-left: 15mm;
        }

        .field {
            margin-bottom: 1.4mm;
        }

        .label {
            font-size: 5.5pt;
            color: #64748b;
            line-height: 1.2;
        }

        .value {
            font-size: 7pt;
            font-weight: bold;
            line-height: 1.35;
            overflow-wrap: break-word;
        }

        .verification-area {
            position: absolute;
            left: 3mm;
            bottom: 2mm;
            width: 15mm;
            text-align: center;
        }

        .verification {
            display: block;
            width: 13mm;
            height: 13mm;
            margin: 0 auto;
            object-fit: contain;
        }

        .verification-label {
            font-size: 4.5pt;
            color: #64748b;
            margin-top: 0.5mm;
        }

        .footer {
            position: absolute;
            bottom: 1.5mm;
            right: 3mm;
            left: 20mm;
            border-top: 0.2mm solid #d5dce5;
            padding-top: 1mm;
            font-size: 5pt;
            line-height: 1.6;
        }

        .footer-row {
            display: flex;
            justify-content: space-between;
            gap: 2mm;
        }

        .status {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="card">

        {{-- رأس البطاقة --}}
        <div class="header">
            <div class="university">جامعة العلوم الصحية</div>
            <div class="subtitle">البطاقة الجامعية</div>
        </div>

        {{-- بيانات الطالب --}}
        <div class="content">

            <img
                class="photo"
                src="{{ public_path('storage/' . $student->photo) }}"
                alt="صورة الطالب"
            >

            <div class="details">

                <div class="field">
                    <div class="label">اسم الطالب</div>
                    <div class="value">
                        {{ $student->display_name }}
                    </div>
                </div>

                <div class="field">
                    <div class="label">الرقم الجامعي</div>
                    <div class="value">
                        {{ $student->student_number ?? '—' }}
                    </div>
                </div>

                <div class="field">
                    <div class="label">البرنامج الأكاديمي</div>
                    <div class="value">
                        {{ $student->program?->name ?? '—' }}
                    </div>
                </div>

                <div class="field">
                    <div class="label">المستوى الدراسي</div>
                    <div class="value">
                        {{ $student->level ?? '—' }}
                    </div>
                </div>

            </div>
        </div>

        {{-- رمز التحقق --}}
        <div class="verification-area">
            <img
                class="verification"
                src="{{ $qrCodeDataUri }}"
                alt="QR"
            >

            <div class="verification-label">
                رمز التحقق
            </div>
        </div>

        {{-- بيانات الإصدار --}}
        <div class="footer">

            <div class="footer-row">
                <span>
                    الفصل:
                    {{ $card->semester?->name ?: ($card->semester?->code ?? '—') }}
                </span>

                <span class="status">
                    {{ $statusLabel }}
                </span>
            </div>

            <div class="footer-row">
                <span>
                    الإصدار:
                    {{ $card->issued_at?->format('Y-m-d') ?? '—' }}
                </span>

                <span>
                    الانتهاء:
                    {{ $card->expires_at?->format('Y-m-d') ?? '—' }}
                </span>
            </div>

        </div>

    </div>
</body>
</html>