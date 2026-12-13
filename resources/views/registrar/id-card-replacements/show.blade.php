
@extends('layouts.app')

@section('title', 'تفاصيل طلب استبدال البطاقة')

@section('content')
@php
    $student = $replacementRequest->student;
    $oldCard = $replacementRequest->studentIdCard;
    $newCard = $replacementRequest->newStudentIdCard;

    $reasonLabels = [
        'lost' => 'بدل فاقد',
        'damaged' => 'بدل تالف',
    ];

    $statusLabels = [
        'pending' => 'قيد المراجعة',
        'approved' => 'تم الاعتماد',
        'rejected' => 'مرفوض',
    ];

    $statusColors = [
        'pending' => '#d97706',
        'approved' => '#16a34a',
        'rejected' => '#dc2626',
        'active' => '#16a34a',
        'expired' => '#d97706',
        'suspended' => '#dc2626',
    ];
@endphp

<div class="space-y-6" dir="rtl">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold" style="color: var(--text)">
                تفاصيل طلب استبدال البطاقة
            </h1>
            <p class="mt-1 text-sm" style="color: var(--text-muted)">
                مراجعة بيانات الطالب والطلب واتخاذ القرار المناسب.
            </p>
        </div>

        <a href="{{ route('registrar.id-card-replacements.index') }}"
           class="rounded-lg border px-4 py-2.5 text-sm font-semibold"
           style="border-color: var(--border); color: var(--text)">
            العودة إلى الطلبات
        </a>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="rounded-lg border px-4 py-3 text-sm"
             style="border-color: #16a34a; color: #16a34a">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg border px-4 py-3"
             style="border-color: #dc2626; color: #dc2626">
            <p class="mb-2 font-semibold">تعذر تنفيذ الإجراء:</p>
            <ul class="list-inside list-disc space-y-1 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Request Status --}}
    <x-card>
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm" style="color: var(--text-muted)">
                    رقم الطلب
                </p>
                <p class="mt-1 text-xl font-bold" style="color: var(--text)">
                    #{{ $replacementRequest->id }}
                </p>
            </div>

            <div>
                <p class="mb-2 text-sm" style="color: var(--text-muted)">
                    حالة الطلب
                </p>

                <span class="inline-flex rounded-full px-4 py-2 text-sm font-semibold"
                      style="background: color-mix(in srgb, {{ $statusColors[$replacementRequest->status] ?? '#64748b' }} 12%, transparent); color: {{ $statusColors[$replacementRequest->status] ?? '#64748b' }}">
                    {{ $statusLabels[$replacementRequest->status] ?? $replacementRequest->status }}
                </span>
            </div>
        </div>
    </x-card>

    {{-- Student Information --}}
    <x-card>
        <h2 class="mb-5 text-lg font-bold" style="color: var(--text)">
            بيانات الطالب
        </h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-sm" style="color: var(--text-muted)">اسم الطالب</p>
                <p class="mt-1 font-semibold" style="color: var(--text)">
                    {{ $student?->display_name ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm" style="color: var(--text-muted)">الرقم الجامعي</p>
                <p class="mt-1 font-semibold" style="color: var(--text)">
                    {{ $student?->student_number ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm" style="color: var(--text-muted)">البرنامج الأكاديمي</p>
                <p class="mt-1 font-semibold" style="color: var(--text)">
                    {{ $student?->program?->name ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm" style="color: var(--text-muted)">الدفعة</p>
                <p class="mt-1 font-semibold" style="color: var(--text)">
                    {{ $student?->batch?->name ?? '—' }}
                </p>
            </div>

        </div>
    </x-card>

    {{-- Replacement Request Information --}}
    <x-card>
        <h2 class="mb-5 text-lg font-bold" style="color: var(--text)">
            معلومات طلب الاستبدال
        </h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <p class="text-sm" style="color: var(--text-muted)">نوع الطلب</p>
                <p class="mt-1 font-semibold" style="color: var(--text)">
                    {{ $reasonLabels[$replacementRequest->reason] ?? $replacementRequest->reason }}
                </p>
            </div>

            <div>
                <p class="text-sm" style="color: var(--text-muted)">تاريخ تقديم الطلب</p>
                <p class="mt-1 font-semibold" style="color: var(--text)">
                    {{ $replacementRequest->created_at?->format('Y-m-d H:i') ?? '—' }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm" style="color: var(--text-muted)">
                    تفاصيل إضافية من الطالب
                </p>

                <div class="mt-2 rounded-lg border p-4 text-sm leading-7"
                     style="border-color: var(--border); color: var(--text); background: var(--surface)">
                    {{ $replacementRequest->details ?: 'لم يقدم الطالب تفاصيل إضافية.' }}
                </div>
            </div>

        </div>
    </x-card>

    {{-- Previous Card --}}
    <x-card>
        <h2 class="mb-5 text-lg font-bold" style="color: var(--text)">
            بيانات البطاقة السابقة
        </h2>

        @if($oldCard)
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">رقم البطاقة</p>
                    <p class="mt-1 font-semibold" style="color: var(--text)">
                        #{{ $oldCard->id }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">الفصل الدراسي</p>
                    <p class="mt-1 font-semibold" style="color: var(--text)">
                        {{ $oldCard->semester?->name ?? $oldCard->semester?->code ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">تاريخ الإصدار</p>
                    <p class="mt-1 font-semibold" style="color: var(--text)">
                        {{ $oldCard->issued_at?->format('Y-m-d') ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">حالة البطاقة</p>
                    <p class="mt-1 font-semibold"
                       style="color: {{ $statusColors[$oldCard->status] ?? 'var(--text)' }}">
                        {{ $statusLabels[$oldCard->status] ?? $oldCard->status }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">تاريخ الانتهاء</p>
                    <p class="mt-1 font-semibold" style="color: var(--text)">
                        {{ $oldCard->expires_at?->format('Y-m-d') ?? '—' }}
                    </p>
                </div>

            </div>
        @else
            <p class="text-sm" style="color: var(--text-muted)">
                بيانات البطاقة السابقة غير متاحة.
            </p>
        @endif
    </x-card>

    {{-- Review Information --}}
    @if($replacementRequest->status !== 'pending')
        <x-card>
            <h2 class="mb-5 text-lg font-bold" style="color: var(--text)">
                سجل المراجعة والاعتماد
            </h2>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">
                        الشخص الذي راجع الطلب
                    </p>
                    <p class="mt-1 font-semibold" style="color: var(--text)">
                        {{ $replacementRequest->approver?->name ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">
                        تاريخ المراجعة
                    </p>
                    <p class="mt-1 font-semibold" style="color: var(--text)">
                        {{ $replacementRequest->reviewed_at?->format('Y-m-d H:i') ?? '—' }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-sm" style="color: var(--text-muted)">
                        ملاحظات المراجعة
                    </p>
                    <div class="mt-2 rounded-lg border p-4 text-sm leading-7"
                         style="border-color: var(--border); color: var(--text); background: var(--surface)">
                        {{ $replacementRequest->review_notes ?: 'لا توجد ملاحظات.' }}
                    </div>
                </div>

            </div>

            @if($newCard)
                <div class="mt-6 rounded-lg border p-4"
                     style="border-color: var(--border)">
                    <h3 class="mb-3 font-bold" style="color: var(--text)">
                        البطاقة البديلة الصادرة
                    </h3>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-sm" style="color: var(--text-muted)">رقم البطاقة الجديدة</p>
                            <p class="mt-1 font-semibold" style="color: var(--text)">
                                #{{ $newCard->id }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm" style="color: var(--text-muted)">الفصل الدراسي</p>
                            <p class="mt-1 font-semibold" style="color: var(--text)">
                                {{ $newCard->semester?->name ?? $newCard->semester?->code ?? '—' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm" style="color: var(--text-muted)">تاريخ الإصدار</p>
                            <p class="mt-1 font-semibold" style="color: var(--text)">
                                {{ $newCard->issued_at?->format('Y-m-d') ?? '—' }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </x-card>
    @endif

    {{-- Review Actions --}}
    @if($replacementRequest->status === 'pending')
        <x-card>
            <h2 class="mb-2 text-lg font-bold" style="color: var(--text)">
                اتخاذ قرار بشأن الطلب
            </h2>

            <p class="mb-5 text-sm leading-6" style="color: var(--text-muted)">
                يمكنك اعتماد الطلب لإصدار بطاقة بديلة للطالب، أو رفضه.
                سيتم تسجيل هوية المراجع ووقت المراجعة والقرار.
            </p>

            <form method="POST"
                  action="{{ route('registrar.id-card-replacements.review') }}"
                  class="space-y-5">
                @csrf

                <input type="hidden"
                       name="request_id"
                       value="{{ $replacementRequest->id }}">

                <div>
                    <label for="review_notes"
                           class="mb-2 block text-sm font-semibold"
                           style="color: var(--text)">
                        ملاحظات المراجعة
                    </label>

                    <textarea name="review_notes"
                              id="review_notes"
                              rows="4"
                              maxlength="2000"
                              class="w-full rounded-lg border px-4 py-3 text-sm"
                              style="background: var(--surface); color: var(--text); border-color: var(--border)"
                              placeholder="اكتب ملاحظاتك حول الطلب إن وجدت...">{{ old('review_notes') }}</textarea>

                    @error('review_notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit"
                            name="decision"
                            value="approved"
                            class="rounded-lg px-6 py-3 text-sm font-semibold"
                            style="background: #16a34a; color: white">
                        اعتماد الطلب وإصدار البطاقة البديلة
                    </button>

                    <button type="submit"
                            name="decision"
                            value="rejected"
                            class="rounded-lg px-6 py-3 text-sm font-semibold"
                            style="background: #dc2626; color: white">
                        رفض الطلب
                    </button>
                </div>
            </form>
        </x-card>
    @endif

</div>
@endsection
