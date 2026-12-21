@extends('layouts.app')

@section('title', app()->getLocale() === 'ar'
    ? 'تفاصيل طلب استبدال البطاقة'
    : 'ID Card Replacement Details')

@section('content')
@php
    $isArabic = app()->getLocale() === 'ar';

    $student = $replacementRequest->student;
    $oldCard = $replacementRequest->studentIdCard;
    $newCard = $replacementRequest->newStudentIdCard;

    $reasonLabels = [
        'lost' => $isArabic ? 'بدل فاقد' : 'Lost Card',
        'damaged' => $isArabic ? 'بدل تالف' : 'Damaged Card',
    ];

    $statusLabels = [
        'pending' => $isArabic ? 'قيد المراجعة' : 'Pending',
        'approved' => $isArabic ? 'تم الاعتماد' : 'Approved',
        'rejected' => $isArabic ? 'مرفوض' : 'Rejected',
    ];

    $statusColors = [
        'pending' => '#d97706',
        'approved' => '#16a34a',
        'rejected' => '#dc2626',
        'active' => '#16a34a',
        'expired' => '#d97706',
        'suspended' => '#dc2626',
    ];

    $requestStatusColor = $statusColors[$replacementRequest->status] ?? '#64748b';
@endphp

<div class="space-y-6" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">

    {{-- Page Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm"
                 style="color: var(--text-muted)">
                <span>{{ $isArabic ? 'وحدة التسجيل' : 'Registrar' }}</span>
                <span>/</span>
                <a href="{{ route('registrar.id-card-replacements.index') }}"
                   class="transition hover:opacity-75">
                    {{ $isArabic ? 'طلبات استبدال البطاقات' : 'Replacement Requests' }}
                </a>
            </div>

            <h1 class="text-2xl font-bold" style="color: var(--text)">
                {{ $isArabic ? 'تفاصيل طلب استبدال البطاقة' : 'ID Card Replacement Details' }}
            </h1>

            <p class="mt-2 text-sm" style="color: var(--text-muted)">
                {{ $isArabic
                    ? 'مراجعة بيانات الطالب والطلب والبطاقة واتخاذ القرار المناسب.'
                    : 'Review student, request and card information before making a decision.' }}
            </p>
        </div>

        <a href="{{ route('registrar.id-card-replacements.index') }}"
           class="inline-flex items-center gap-2 rounded-xl border px-4 py-3 text-sm font-semibold transition hover:opacity-80"
           style="border-color: var(--border); color: var(--text)">
            <span aria-hidden="true">{{ $isArabic ? '→' : '←' }}</span>
            {{ $isArabic ? 'العودة إلى الطلبات' : 'Back to Requests' }}
        </a>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border p-4"
             style="border-color: #16a34a; background: color-mix(in srgb, #16a34a 8%, transparent); color: #16a34a">
            <span class="text-lg">✓</span>
            <p class="text-sm font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border p-4"
             style="border-color: #dc2626; background: color-mix(in srgb, #dc2626 6%, transparent); color: #dc2626">
            <p class="mb-2 font-bold">
                {{ $isArabic ? 'تعذر تنفيذ الإجراء:' : 'Unable to complete the action:' }}
            </p>

            <ul class="list-inside list-disc space-y-1 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Request Overview --}}
    <x-card>
        <div class="flex flex-wrap items-center justify-between gap-5">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl text-2xl"
                     style="background: var(--surface)">
                    🪪
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">
                        {{ $isArabic ? 'رقم الطلب' : 'Request Number' }}
                    </p>

                    <p class="mt-1 text-2xl font-bold" style="color: var(--text)" dir="ltr">
                        #{{ $replacementRequest->id }}
                    </p>
                </div>
            </div>

            <div>
                <p class="mb-2 text-sm" style="color: var(--text-muted)">
                    {{ $isArabic ? 'حالة الطلب' : 'Request Status' }}
                </p>

                <span class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-bold"
                      style="background: color-mix(in srgb, {{ $requestStatusColor }} 12%, transparent); color: {{ $requestStatusColor }}">
                    <span class="h-2 w-2 rounded-full"
                          style="background: {{ $requestStatusColor }}"></span>
                    {{ $statusLabels[$replacementRequest->status] ?? $replacementRequest->status }}
                </span>
            </div>
        </div>
    </x-card>

    {{-- Student Information --}}
    <x-card>
        <div class="mb-5 flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl text-lg"
                 style="background: var(--surface)">
                👨‍🎓
            </div>

            <div>
                <h2 class="text-lg font-bold" style="color: var(--text)">
                    {{ $isArabic ? 'بيانات الطالب' : 'Student Information' }}
                </h2>
                <p class="text-xs" style="color: var(--text-muted)">
                    {{ $isArabic ? 'المعلومات الأكاديمية الأساسية' : 'Basic academic information' }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-sm" style="color: var(--text-muted)">
                    {{ $isArabic ? 'اسم الطالب' : 'Student Name' }}
                </p>
                <p class="mt-2 font-semibold" style="color: var(--text)">
                    {{ $student?->display_name ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm" style="color: var(--text-muted)">
                    {{ $isArabic ? 'الرقم الجامعي' : 'Student Number' }}
                </p>
                <p class="mt-2 font-semibold" style="color: var(--text)" dir="ltr">
                    {{ $student?->student_number ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm" style="color: var(--text-muted)">
                    {{ $isArabic ? 'البرنامج الأكاديمي' : 'Academic Program' }}
                </p>
                <p class="mt-2 font-semibold" style="color: var(--text)">
                    {{ $student?->program?->name ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm" style="color: var(--text-muted)">
                    {{ $isArabic ? 'الدفعة' : 'Batch' }}
                </p>
                <p class="mt-2 font-semibold" style="color: var(--text)">
                    {{ $student?->batch?->name ?? '—' }}
                </p>
            </div>

        </div>
    </x-card>

    {{-- Replacement Request Information --}}
    <x-card>
        <div class="mb-5 flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl text-lg"
                 style="background: var(--surface)">
                📋
            </div>

            <div>
                <h2 class="text-lg font-bold" style="color: var(--text)">
                    {{ $isArabic ? 'معلومات طلب الاستبدال' : 'Replacement Request Information' }}
                </h2>
                <p class="text-xs" style="color: var(--text-muted)">
                    {{ $isArabic ? 'نوع الطلب وتاريخ تقديمه وتفاصيله' : 'Request type, submission date and details' }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <p class="text-sm" style="color: var(--text-muted)">
                    {{ $isArabic ? 'نوع الطلب' : 'Request Type' }}
                </p>
                <p class="mt-2 font-semibold" style="color: var(--text)">
                    {{ $reasonLabels[$replacementRequest->reason] ?? $replacementRequest->reason }}
                </p>
            </div>

            <div>
                <p class="text-sm" style="color: var(--text-muted)">
                    {{ $isArabic ? 'تاريخ تقديم الطلب' : 'Submission Date' }}
                </p>
                <p class="mt-2 font-semibold" style="color: var(--text)" dir="ltr">
                    {{ $replacementRequest->created_at?->format('Y-m-d H:i') ?? '—' }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm" style="color: var(--text-muted)">
                    {{ $isArabic ? 'تفاصيل إضافية من الطالب' : 'Additional Student Details' }}
                </p>

                <div class="mt-2 rounded-xl border p-4 text-sm leading-7"
                     style="border-color: var(--border); color: var(--text); background: var(--surface)">
                    {{ $replacementRequest->details ?: ($isArabic
                        ? 'لم يقدم الطالب تفاصيل إضافية.'
                        : 'The student did not provide additional details.') }}
                </div>
            </div>

        </div>
    </x-card>

    {{-- Previous Card --}}
    <x-card>
        <div class="mb-5 flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl text-lg"
                 style="background: var(--surface)">
                💳
            </div>

            <div>
                <h2 class="text-lg font-bold" style="color: var(--text)">
                    {{ $isArabic ? 'بيانات البطاقة السابقة' : 'Previous Card Information' }}
                </h2>
                <p class="text-xs" style="color: var(--text-muted)">
                    {{ $isArabic ? 'بيانات البطاقة المرتبطة بطلب الاستبدال' : 'Card associated with this replacement request' }}
                </p>
            </div>
        </div>

        @if($oldCard)
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">
                        {{ $isArabic ? 'رقم البطاقة' : 'Card Number' }}
                    </p>
                    <p class="mt-2 font-semibold" style="color: var(--text)" dir="ltr">
                        #{{ $oldCard->id }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">
                        {{ $isArabic ? 'الفصل الدراسي' : 'Semester' }}
                    </p>
                    <p class="mt-2 font-semibold" style="color: var(--text)">
                        {{ $oldCard->semester?->name ?? $oldCard->semester?->code ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">
                        {{ $isArabic ? 'تاريخ الإصدار' : 'Issue Date' }}
                    </p>
                    <p class="mt-2 font-semibold" style="color: var(--text)" dir="ltr">
                        {{ $oldCard->issued_at?->format('Y-m-d') ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">
                        {{ $isArabic ? 'حالة البطاقة' : 'Card Status' }}
                    </p>
                    <p class="mt-2 font-semibold"
                       style="color: {{ $statusColors[$oldCard->status] ?? 'var(--text)' }}">
                        {{ $statusLabels[$oldCard->status] ?? $oldCard->status }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">
                        {{ $isArabic ? 'تاريخ الانتهاء' : 'Expiry Date' }}
                    </p>
                    <p class="mt-2 font-semibold" style="color: var(--text)" dir="ltr">
                        {{ $oldCard->expires_at?->format('Y-m-d') ?? '—' }}
                    </p>
                </div>

            </div>
        @else
            <div class="rounded-xl border border-dashed p-6 text-center"
                 style="border-color: var(--border); background: var(--surface)">
                <p class="text-sm" style="color: var(--text-muted)">
                    {{ $isArabic ? 'بيانات البطاقة السابقة غير متاحة.' : 'Previous card information is unavailable.' }}
                </p>
            </div>
        @endif
    </x-card>

    {{-- Review Information --}}
    @if($replacementRequest->status !== 'pending')
        <x-card>
            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl text-lg"
                     style="background: var(--surface)">
                    📝
                </div>

                <div>
                    <h2 class="text-lg font-bold" style="color: var(--text)">
                        {{ $isArabic ? 'سجل المراجعة والاعتماد' : 'Review History' }}
                    </h2>
                    <p class="text-xs" style="color: var(--text-muted)">
                        {{ $isArabic ? 'بيانات الشخص الذي راجع الطلب والقرار' : 'Reviewer information and decision details' }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">
                        {{ $isArabic ? 'الشخص الذي راجع الطلب' : 'Reviewed By' }}
                    </p>
                    <p class="mt-2 font-semibold" style="color: var(--text)">
                        {{ $replacementRequest->approver?->name ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">
                        {{ $isArabic ? 'تاريخ المراجعة' : 'Review Date' }}
                    </p>
                    <p class="mt-2 font-semibold" style="color: var(--text)" dir="ltr">
                        {{ $replacementRequest->reviewed_at?->format('Y-m-d H:i') ?? '—' }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-sm" style="color: var(--text-muted)">
                        {{ $isArabic ? 'ملاحظات المراجعة' : 'Review Notes' }}
                    </p>

                    <div class="mt-2 rounded-xl border p-4 text-sm leading-7"
                         style="border-color: var(--border); color: var(--text); background: var(--surface)">
                        {{ $replacementRequest->review_notes ?: ($isArabic
                            ? 'لا توجد ملاحظات.'
                            : 'No review notes.') }}
                    </div>
                </div>

            </div>

            {{-- New Replacement Card --}}
            @if($newCard)
                <div class="mt-6 rounded-xl border p-5"
                     style="border-color: var(--border); background: var(--surface)">

                    <div class="mb-4 flex items-center gap-3">
                        <span class="text-xl">✨</span>
                        <h3 class="font-bold" style="color: var(--text)">
                            {{ $isArabic ? 'البطاقة البديلة الصادرة' : 'Issued Replacement Card' }}
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>
                            <p class="text-sm" style="color: var(--text-muted)">
                                {{ $isArabic ? 'رقم البطاقة الجديدة' : 'New Card Number' }}
                            </p>
                            <p class="mt-2 font-semibold" style="color: var(--text)" dir="ltr">
                                #{{ $newCard->id }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm" style="color: var(--text-muted)">
                                {{ $isArabic ? 'الفصل الدراسي' : 'Semester' }}
                            </p>
                            <p class="mt-2 font-semibold" style="color: var(--text)">
                                {{ $newCard->semester?->name ?? $newCard->semester?->code ?? '—' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm" style="color: var(--text-muted)">
                                {{ $isArabic ? 'تاريخ الإصدار' : 'Issue Date' }}
                            </p>
                            <p class="mt-2 font-semibold" style="color: var(--text)" dir="ltr">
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
            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl text-lg"
                     style="background: var(--surface)">
                    ⚖️
                </div>

                <div>
                    <h2 class="text-lg font-bold" style="color: var(--text)">
                        {{ $isArabic ? 'اتخاذ قرار بشأن الطلب' : 'Review Request' }}
                    </h2>
                    <p class="text-xs" style="color: var(--text-muted)">
                        {{ $isArabic ? 'اعتماد الطلب أو رفضه بعد مراجعة بياناته.' : 'Approve or reject the request after reviewing its information.' }}
                    </p>
                </div>
            </div>

            <div class="mb-5 rounded-xl border p-4 text-sm leading-7"
                 style="border-color: var(--border); background: var(--surface); color: var(--text-muted)">
                {{ $isArabic
                    ? 'يمكنك اعتماد الطلب لإصدار بطاقة بديلة للطالب، أو رفضه. سيتم تسجيل هوية المراجع ووقت المراجعة والقرار.'
                    : 'You can approve the request to issue a replacement card, or reject it. The reviewer identity, review time and decision will be recorded.' }}
            </div>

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
                        {{ $isArabic ? 'ملاحظات المراجعة' : 'Review Notes' }}
                    </label>

                    <textarea name="review_notes"
                              id="review_notes"
                              rows="4"
                              maxlength="2000"
                              dir="{{ $isArabic ? 'rtl' : 'ltr' }}"
                              class="w-full rounded-xl border px-4 py-3 text-sm outline-none transition focus:ring-2"
                              style="background: var(--surface); color: var(--text); border-color: var(--border)"
                              placeholder="{{ $isArabic ? 'اكتب ملاحظاتك حول الطلب إن وجدت...' : 'Enter your review notes if any...' }}">{{ old('review_notes') }}</textarea>

                    @error('review_notes')
                        <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit"
                            name="decision"
                            value="approved"
                            class="inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm font-bold transition hover:opacity-90"
                            style="background: #16a34a; color: white">
                        <span>✓</span>
                        {{ $isArabic ? 'اعتماد الطلب وإصدار البطاقة البديلة' : 'Approve and Issue Replacement Card' }}
                    </button>

                    <button type="submit"
                            name="decision"
                            value="rejected"
                            class="inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm font-bold transition hover:opacity-90"
                            style="background: #dc2626; color: white">
                        <span>✕</span>
                        {{ $isArabic ? 'رفض الطلب' : 'Reject Request' }}
                    </button>
                </div>
            </form>
        </x-card>
    @endif

</div>
@endsection