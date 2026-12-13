<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التحقق من البطاقة الجامعية</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 24px 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f3f5f9;
            color: #172033;
            font-family: Tahoma, Arial, sans-serif;
        }

        .container {
            width: 100%;
            max-width: 480px;
        }

        .card {
            background: #fff;
            border: 1px solid #e1e6ed;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .06);
        }

        .header {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid #e8edf3;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }

        .header p {
            margin: 8px 0 0;
            color: #718096;
            font-size: 13px;
        }

        .content {
            padding: 24px;
        }

        .status {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 14px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 24px;
        }

        .status.active {
            background: #e8f7ee;
            color: #187443;
        }

        .status.expired {
            background: #fff5e5;
            color: #98600c;
        }

        .status.suspended {
            background: #fdecec;
            color: #b42318;
        }

        .student {
            text-align: center;
            margin-bottom: 24px;
        }

        .student img {
            width: 112px;
            height: 132px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #e1e6ed;
            margin-bottom: 12px;
        }

        .student h2 {
            margin: 0;
            font-size: 18px;
            overflow-wrap: anywhere;
        }

        .student .number {
            color: #64748b;
            font-size: 14px;
            margin-top: 8px;
        }

        .details {
            border-top: 1px solid #e8edf3;
        }

        .detail {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #e8edf3;
            font-size: 13px;
        }

        .detail .label {
            color: #718096;
            flex-shrink: 0;
        }

        .detail .value {
            font-weight: bold;
            text-align: left;
            overflow-wrap: anywhere;
        }

        .notice {
            margin-top: 20px;
            padding: 13px;
            border-radius: 10px;
            background: #f3f5f9;
            color: #64748b;
            font-size: 12px;
            line-height: 1.8;
            text-align: center;
        }

        .footer {
            padding: 16px;
            text-align: center;
            color: #94a3b8;
            font-size: 11px;
            border-top: 1px solid #e8edf3;
        }

        @media (max-width: 380px) {
            .content {
                padding: 18px;
            }

            .detail {
                font-size: 12px;
                gap: 8px;
            }
        }
    </style>
</head>

<body>
    <main class="container">
        <div class="card">

            <header class="header">
                <h1>جامعة العلوم الصحية</h1>
                <p>خدمة التحقق الإلكتروني من البطاقات الجامعية</p>
            </header>

            <section class="content">

                <div class="status {{ $status }}">
                    @if($status === 'active')
                        <span>✓</span>
                    @elseif($status === 'expired')
                        <span>!</span>
                    @else
                        <span>×</span>
                    @endif

                    {{ $statusLabel }}
                </div>

                <div class="student">
                    @if($student->photo)
                        <img
                            src="{{ asset('storage/' . $student->photo) }}"
                            alt="الصورة الشخصية للطالب"
                        >
                    @endif

                    <h2>{{ $student->display_name }}</h2>

                    <div class="number">
                        الرقم الجامعي:
                        {{ $student->student_number ?? '—' }}
                    </div>
                </div>

                <div class="details">

                    <div class="detail">
                        <span class="label">البرنامج الأكاديمي</span>
                        <span class="value">
                            {{ $student->program?->name ?? '—' }}
                        </span>
                    </div>

                    <div class="detail">
                        <span class="label">المستوى الدراسي</span>
                        <span class="value">
                            {{ $student->level ?? '—' }}
                        </span>
                    </div>

                    <div class="detail">
                        <span class="label">الفصل الدراسي</span>
                        <span class="value">
                            {{ $card->semester?->name ?: ($card->semester?->code ?? '—') }}
                        </span>
                    </div>

                    <div class="detail">
                        <span class="label">تاريخ إصدار البطاقة</span>
                        <span class="value">
                            {{ $card->issued_at?->format('Y-m-d') ?? '—' }}
                        </span>
                    </div>

                    <div class="detail">
                        <span class="label">تاريخ انتهاء البطاقة</span>
                        <span class="value">
                            {{ $card->expires_at?->format('Y-m-d') ?? '—' }}
                        </span>
                    </div>

                </div>

                <div class="notice">
                    هذه الصفحة مخصصة للتحقق من صحة البطاقة الجامعية وحالتها الحالية.
                    المعلومات المعروضة محدودة لأغراض التحقق فقط.
                </div>

            </section>

            <footer class="footer">
                جامعة العلوم الصحية — نظام التحقق الإلكتروني
            </footer>

        </div>
    </main>
</body>
</html>