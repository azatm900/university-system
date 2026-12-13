@extends('layouts.app')

@section('title', 'البطاقة الجامعية')

@section('content')
    <div class="mb-5 animate-fade-in-up">
        <h1 class="text-xl md:text-2xl font-bold" style="color: var(--text)">
            البطاقة الجامعية
        </h1>
        <p class="text-sm text-muted mt-1">
            عرض وإصدار بطاقتك الجامعية الإلكترونية.
        </p>
    </div>

    <div class="mb-6 animate-fade-in-up">
        <x-card>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="font-semibold" style="color: var(--text)">
                        بطاقتك الجامعية
                    </h2>
                    <p class="text-sm text-muted mt-1">
                        يمكنك إصدار بطاقتك بعد رفع صورتك الشخصية.
                    </p>
                </div>

                <a href="{{ route('profile.edit') }}" class="btn btn-secondary text-center">
                    الملف الشخصي
                </a>
            </div>
        </x-card>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-xl border p-3 text-sm animate-fade-in-up"
             style="border-color: var(--border); background: var(--surface); color: var(--text)">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-xl border p-3 animate-fade-in-up"
             style="border-color: var(--border); background: var(--surface); color: var(--text)">
            @foreach($errors->all() as $error)
                <p class="text-sm">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if(!$student->photo)
        <div class="animate-fade-in-up">
            <x-card>
                <div class="text-center py-6">
                    <div class="mx-auto mb-4 flex items-center justify-center rounded-full w-16 h-16"
                         style="background: var(--surface); color: var(--text)">
                        <i class="fas fa-camera text-2xl"></i>
                    </div>

                    <h2 class="text-lg font-bold" style="color: var(--text)">
                        الصورة الشخصية مطلوبة
                    </h2>

                    <p class="text-sm text-muted mt-2 max-w-lg mx-auto">
                        يجب رفع صورة شخصية واضحة في ملفك الشخصي قبل إصدار البطاقة الجامعية.
                    </p>

                    <a href="{{ route('profile.edit') }}" class="btn btn-primary inline-flex mt-5">
                        رفع الصورة الشخصية
                    </a>
                </div>
            </x-card>
        </div>
    @elseif(!$card)
        <div class="animate-fade-in-up">
            <x-card>
                <div class="text-center py-6">
                    <div class="mx-auto mb-4 flex items-center justify-center rounded-full w-16 h-16"
                         style="background: var(--surface); color: var(--text)">
                        <i class="fas fa-id-card text-2xl"></i>
                    </div>

                    <h2 class="text-lg font-bold" style="color: var(--text)">
                        لم تصدر بطاقتك الجامعية بعد
                    </h2>

                    <p class="text-sm text-muted mt-2">
                        اضغط على الزر أدناه لإصدار بطاقتك الجامعية.
                    </p>

                    <form method="POST" action="{{ route('student.id-card.store') }}" class="mt-5">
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
            $cardStatus = match (true) {
                $card->status === 'suspended' => 'suspended',
                $card->status === 'expired'
                    || ($card->expires_at && $card->expires_at->isPast()) => 'expired',
                default => 'active',
            };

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

            $statusInfo = $statusDetails[$cardStatus];
        @endphp

        <div class="mb-6 animate-fade-in-up">
            <x-card>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-bold" style="color: var(--text)">
                            حالة البطاقة
                        </h2>
                        <p class="text-sm text-muted mt-1">
                            آخر بطاقة جامعية صادرة لك.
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

        <div class="mb-6 animate-fade-in-up">
            <x-card>
                <div class="flex justify-center">
                    <div class="w-full max-w-[540px] rounded-2xl border overflow-hidden"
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
                                            {{ $student->full_name ?? $student->user?->name ?? '—' }}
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

                            {{-- رمز التحقق --}}
                            <div class="mt-5 pt-4 border-t flex flex-col sm:flex-row items-center justify-between gap-4"
                                 style="border-color: var(--border)">
                                <div class="text-center sm:text-start">
                                    <p class="text-xs text-muted">رمز التحقق الإلكتروني</p>
                                    <p class="text-xs text-muted mt-1">
                                        امسح الرمز للتحقق من صلاحية البطاقة.
                                    </p>
                                </div>

                                @if($qrCodeDataUri)
                                    <img
                                        src="{{ $qrCodeDataUri }}"
                                        alt="رمز التحقق من البطاقة الجامعية"
                                        class="w-28 h-28 rounded-lg bg-white p-2"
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
                                    {{ $card->semester?->name ?? $card->semester?->code ?? '—' }}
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