
@extends('layouts.app')

@section('title', 'البطاقة الجامعية')

@section('content')
    <div class="mb-5 animate-fade-in-up">
        <h1 class="text-xl md:text-2xl font-bold" style="color: var(--text)">
            البطاقة الجامعية
        </h1>
        <p class="text-sm text-muted mt-1">
            عرض وإصدار بطاقتك الجامعية الإلكترونية وتنزيلها.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-xl border p-3 text-sm"
             style="border-color: var(--border); background: var(--surface); color: var(--text)">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-xl border p-3"
             style="border-color: var(--border); background: var(--surface); color: var(--text)">
            @foreach($errors->all() as $error)
                <p class="text-sm">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @php
        $hasPendingReplacementRequest = $card
            ? $card->pendingReplacementRequests()->exists()
            : false;
    @endphp

    {{-- روابط طلبات استبدال البطاقة --}}
    <div class="mb-5 animate-fade-in-up no-print">
        <x-card>
            <div class="flex flex-wrap items-center justify-center gap-3">

                <a href="{{ route('student.id-card.replacement.index') }}"
                   class="btn btn-secondary">
                    <i class="fas fa-history me-2"></i>
                    سجل طلبات الاستبدال
                </a>

                @if($card && $status === 'active' && !$hasPendingReplacementRequest)
                    <a href="{{ route('student.id-card.replacement.create') }}"
                       class="btn btn-primary">
                        <i class="fas fa-exchange-alt me-2"></i>
                        طلب بدل فاقد أو تالف
                    </a>
                @elseif($hasPendingReplacementRequest)
                    <span class="text-sm text-muted">
                        <i class="fas fa-clock me-1"></i>
                        لديك طلب استبدال قيد المراجعة.
                        يمكنك متابعة حالته من سجل الطلبات.
                    </span>
                @endif

            </div>
        </x-card>
    </div>

    @if(!$student->photo)

        <div class="animate-fade-in-up">
            <x-card>
                <div class="text-center py-8">
                    <div class="mx-auto mb-4 flex items-center justify-center rounded-full w-16 h-16"
                         style="background: var(--surface); color: var(--text)">
                        <i class="fas fa-camera text-2xl"></i>
                    </div>

                    <h2 class="text-lg font-bold" style="color: var(--text)">
                        الصورة الشخصية مطلوبة
                    </h2>

                    <p class="text-sm text-muted mt-2 max-w-lg mx-auto">
                        يجب رفع صورتك الشخصية في الملف الشخصي قبل إصدار البطاقة الجامعية.
                    </p>

                    <a href="{{ route('profile.edit') }}"
                       class="btn btn-primary inline-flex mt-5">
                        <i class="fas fa-upload me-2"></i>
                        رفع الصورة الشخصية
                    </a>
                </div>
            </x-card>
        </div>

    @elseif(!$card)

        <div class="animate-fade-in-up">
            <x-card>
                <div class="text-center py-8">
                    <div class="mx-auto mb-4 flex items-center justify-center rounded-full w-16 h-16"
                         style="background: var(--surface); color: var(--text)">
                        <i class="fas fa-id-card text-2xl"></i>
                    </div>

                    <h2 class="text-lg font-bold" style="color: var(--text)">
                        لم تصدر بطاقتك الجامعية بعد
                    </h2>

                    <p class="text-sm text-muted mt-2">
                        يمكنك إصدار بطاقتك الجامعية من هنا.
                    </p>

                    <form method="POST"
                          action="{{ route('student.id-card.store') }}"
                          class="mt-5">
                        @csrf

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-id-card me-2"></i>
                            إنشاء البطاقة الجامعية
                        </button>
                    </form>
                </div>
            </x-card>
        </div>

    @else

        @php
            $statusDetails = [
                'active' => [
                    'label' => 'بطاقة فعالة',
                    'icon' => 'fa-check-circle',
                ],
                'expired' => [
                    'label' => 'بطاقة منتهية',
                    'icon' => 'fa-clock',
                ],
                'suspended' => [
                    'label' => 'بطاقة موقوفة',
                    'icon' => 'fa-ban',
                ],
            ];

            $statusInfo = $statusDetails[$status] ?? $statusDetails['expired'];
        @endphp

        {{-- حالة البطاقة --}}
        <div class="mb-6 animate-fade-in-up">
            <x-card>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-bold" style="color: var(--text)">
                            حالة البطاقة الجامعية
                        </h2>
                        <p class="text-sm text-muted mt-1">
                            معلومات آخر بطاقة صادرة لك.
                        </p>
                    </div>

                    <span class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold"
                          style="background: var(--surface); color: var(--text)">
                        <i class="fas {{ $statusInfo['icon'] }}"></i>
                        {{ $statusInfo['label'] }}
                    </span>
                </div>
            </x-card>
        </div>

        {{-- أزرار البطاقة --}}
        <div class="mb-6 animate-fade-in-up no-print">
            <x-card>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('student.id-card.download') }}"
                       class="btn btn-primary">
                        <i class="fas fa-download me-2"></i>
                        تنزيل البطاقة PDF
                    </a>

                    <button type="button"
                            onclick="window.print()"
                            class="btn btn-secondary">
                        <i class="fas fa-print me-2"></i>
                        طباعة البطاقة
                    </button>
                </div>
            </x-card>
        </div>

        {{-- البطاقة الجامعية --}}
        <div class="mb-6 animate-fade-in-up">
            <x-card>
                <div class="flex justify-center">
                    <div id="university-id-card"
                         class="w-full max-w-[540px] rounded-2xl border overflow-hidden"
                         style="border-color: var(--border); background: var(--surface)">

                        {{-- رأس البطاقة --}}
                        <div class="p-4 border-b text-center"
                             style="border-color: var(--border)">
                            <h2 class="font-bold text-base" style="color: var(--text)">
                                جامعة العلوم الصحية
                            </h2>

                            <p class="text-xs text-muted mt-1">
                                البطاقة الجامعية
                            </p>
                        </div>

                        {{-- بيانات الطالب --}}
                        <div class="p-4 sm:p-5">
                            <div class="flex items-start gap-4">
                                <div class="shrink-0">
                                    <img
                                        src="{{ asset('storage/' . $student->photo) }}"
                                        alt="الصورة الشخصية للطالب"
                                        class="w-24 h-28 sm:w-28 sm:h-32 rounded-xl object-cover border"
                                        style="border-color: var(--border)"
                                    >
                                </div>

                                <div class="flex-1 min-w-0 space-y-3">
                                    <div>
                                        <p class="text-xs text-muted">اسم الطالب</p>
                                        <p class="font-bold text-sm mt-1 break-words"
                                           style="color: var(--text)">
                                            {{ $student->display_name }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-muted">الرقم الجامعي</p>
                                        <p class="font-bold text-sm mt-1"
                                           style="color: var(--text)">
                                            {{ $student->student_number ?? '—' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-muted">البرنامج الأكاديمي</p>
                                        <p class="font-semibold text-sm mt-1 break-words"
                                           style="color: var(--text)">
                                            {{ $student->program?->name ?? '—' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-muted">المستوى الدراسي</p>
                                        <p class="font-semibold text-sm mt-1"
                                           style="color: var(--text)">
                                            {{ $student->level ?? '—' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- QR --}}
                            <div class="mt-5 pt-4 border-t flex flex-col sm:flex-row items-center justify-between gap-4"
                                 style="border-color: var(--border)">
                                <div class="text-center sm:text-start">
                                    <p class="text-xs text-muted">
                                        رمز التحقق الإلكتروني
                                    </p>
                                    <p class="text-xs text-muted mt-1">
                                        امسح الرمز للتحقق من صلاحية البطاقة.
                                    </p>
                                </div>

                                @if($qrCodeDataUri)
                                    <img
                                        src="{{ $qrCodeDataUri }}"
                                        alt="رمز التحقق من البطاقة الجامعية"
                                        class="w-28 h-28 rounded-lg bg-white p-2 id-card-qr"
                                    >
                                @endif
                            </div>
                        </div>

                        {{-- بيانات الإصدار --}}
                        <div class="p-4 border-t grid grid-cols-2 gap-4 text-sm"
                             style="border-color: var(--border)">
                            <div>
                                <p class="text-xs text-muted">الفصل الدراسي</p>
                                <p class="font-semibold mt-1" style="color: var(--text)">
                                    {{ $card->semester?->name ?: ($card->semester?->code ?? '—') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-muted">تاريخ الإصدار</p>
                                <p class="font-semibold mt-1" style="color: var(--text)">
                                    {{ $card->issued_at?->format('Y-m-d') ?? '—' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-muted">تاريخ الانتهاء</p>
                                <p class="font-semibold mt-1" style="color: var(--text)">
                                    {{ $card->expires_at?->format('Y-m-d') ?? '—' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-muted">حالة البطاقة</p>
                                <p class="font-semibold mt-1" style="color: var(--text)">
                                    {{ $statusInfo['label'] }}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </x-card>
        </div>

    @endif
@endsection

@push('styles')
    <style>
        @media print {
            @page {
                size: 85.6mm 54mm;
                margin: 0;
            }

            html,
            body {
                width: 85.6mm !important;
                height: 54mm !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
            }

            body * {
                visibility: hidden !important;
            }

            #university-id-card,
            #university-id-card * {
                visibility: visible !important;
            }

            #university-id-card {
                position: absolute !important;
                top: 0 !important;
                left: 0 !important;
                width: 85.6mm !important;
                height: 54mm !important;
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                overflow: hidden !important;
                box-sizing: border-box !important;
                background: #fff !important;
                color: #111 !important;
                font-family: Arial, sans-serif !important;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            #university-id-card > div:first-child {
                height: 8mm !important;
                padding: 1mm 2mm !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: center !important;
                border-bottom: 0.3mm solid #ccc !important;
            }

            #university-id-card > div:first-child h2 {
                font-size: 9pt !important;
                line-height: 1.2 !important;
            }

            #university-id-card > div:first-child p {
                font-size: 6pt !important;
                margin-top: 0.5mm !important;
            }

            #university-id-card > div:nth-child(2) {
                position: relative !important;
                height: 33mm !important;
                padding: 2mm !important;
                box-sizing: border-box !important;
            }

            #university-id-card > div:nth-child(2) > div:first-child {
                display: flex !important;
                flex-direction: row !important;
                align-items: flex-start !important;
                gap: 2mm !important;
            }

            #university-id-card > div:nth-child(2) img:not(.id-card-qr) {
                width: 19mm !important;
                height: 25mm !important;
                object-fit: cover !important;
                border-radius: 1mm !important;
            }

            #university-id-card > div:nth-child(2) > div:first-child > div:last-child {
                width: 48mm !important;
                min-width: 0 !important;
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                gap: 2mm 3mm !important;
            }

            #university-id-card > div:nth-child(2) p {
                color: #222 !important;
                font-size: 6pt !important;
                line-height: 1.25 !important;
                margin: 0.5mm 0 0 !important;
            }

            #university-id-card > div:nth-child(2) > div:first-child p:first-child {
                color: #666 !important;
            }

            #university-id-card .id-card-qr {
                position: absolute !important;
                width: 13mm !important;
                height: 13mm !important;
                right: 2mm !important;
                bottom: 1mm !important;
                padding: 0.5mm !important;
                background: #fff !important;
                border-radius: 0 !important;
            }

            #university-id-card > div:nth-child(2) > div:last-child {
                position: absolute !important;
                right: 17mm !important;
                bottom: 2mm !important;
                width: 64mm !important;
                padding: 0 !important;
                margin: 0 !important;
                border: 0 !important;
                display: block !important;
            }

            #university-id-card > div:nth-child(2) > div:last-child p {
                font-size: 5.5pt !important;
                color: #444 !important;
            }

            #university-id-card > div:nth-child(3) {
                height: 13mm !important;
                padding: 1.5mm 2mm !important;
                border-top: 0.3mm solid #ccc !important;
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                gap: 1mm 3mm !important;
                box-sizing: border-box !important;
            }

            #university-id-card > div:nth-child(3) p {
                color: #222 !important;
                font-size: 6pt !important;
                line-height: 1.2 !important;
                margin: 0 !important;
            }

            #university-id-card > div:nth-child(3) .text-xs {
                color: #666 !important;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
@endpush
