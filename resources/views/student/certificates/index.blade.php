@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'My Certificate Requests' : 'طلباتي من الشهادات')

@section('content')
    @php
        $isEn = app()->getLocale() === 'en';

        $typeLabels = [
            'graduation_certificate' => $isEn ? 'Graduation Certificate' : 'شهادة التخرج',
            'enrollment_letter' => $isEn ? 'Enrollment Letter' : 'إفادة قيد دراسي',
            'graduation_letter' => $isEn ? 'Graduation Letter' : 'إفادة تخرج',
            'transcript' => $isEn ? 'Academic Transcript' : 'كشف الدرجات',
            'success_letter' => $isEn ? 'Success Letter' : 'إفادة نجاح',
        ];

        $languageLabels = [
            'ar' => $isEn ? 'Arabic only' : 'العربية فقط',
            'en' => $isEn ? 'English only' : 'الإنجليزية فقط',
            'both' => $isEn ? 'Arabic and English' : 'العربية والإنجليزية',
        ];

        $graduationLabels = [
            'completion' => $isEn ? 'Graduation Completion Certificate' : 'شهادة إكمال التخرج',
            'details' => $isEn ? 'Graduation Details Certificate' : 'شهادة تفاصيل التخرج',
        ];

        $statusLabels = [
            'pending' => $isEn ? 'Pending Review' : 'قيد المراجعة',
            'approved' => $isEn ? 'Approved' : 'تمت الموافقة',
            'rejected' => $isEn ? 'Rejected' : 'مرفوض',
            'issued' => $isEn ? 'Issued' : 'تم الإصدار',
            'completed' => $isEn ? 'Completed' : 'مكتمل',
        ];
    @endphp

    <div class="container mx-auto px-4 py-6"
         dir="{{ $isEn ? 'ltr' : 'rtl' }}">

        {{-- Page Header --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold" style="color: var(--text)">
                    {{ $isEn ? 'Certificates & Letters' : 'الشهادات والإفادات' }}
                </h1>

                <p class="mt-1 text-sm" style="color: var(--text-muted)">
                    {{ $isEn
                        ? 'View your certificate requests and track their status.'
                        : 'عرض طلبات الشهادات والإفادات ومتابعة حالتها.' }}
                </p>
            </div>

            <a href="{{ route('student.certificates.create') }}"
               class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium"
               style="background: var(--primary); color: white">
                <x-icon name="plus" :size="17" />
                {{ $isEn ? 'New Request' : 'طلب شهادة جديد' }}
            </a>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-5 rounded-xl border p-3 text-sm"
                 style="border-color: var(--border); background: var(--surface); color: var(--text)">
                <div class="flex items-center gap-2">
                    <x-icon name="check-circle" :size="18" />
                    {{ session('success') }}
                </div>
            </div>
        @endif

        {{-- Error Message --}}
        @if(session('error'))
            <div class="mb-5 rounded-xl border p-3 text-sm"
                 style="border-color: var(--border); background: var(--surface); color: var(--text)">
                {{ session('error') }}
            </div>
        @endif

        {{-- Student Information --}}
        <x-card>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm" style="color: var(--text-muted)">
                        {{ $isEn ? 'Student Name' : 'اسم الطالب' }}
                    </p>
                    <p class="mt-1 font-semibold" style="color: var(--text)">
                        {{ auth()->user()?->name ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">
                        {{ $isEn ? 'Student Number' : 'الرقم الجامعي' }}
                    </p>
                    <p class="mt-1 font-semibold" style="color: var(--text)">
                        {{ $student->student_number ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">
                        {{ $isEn ? 'Total Requests' : 'إجمالي الطلبات' }}
                    </p>
                    <p class="mt-1 font-semibold" style="color: var(--text)">
                        {{ $requests->total() }}
                    </p>
                </div>
            </div>
        </x-card>

        {{-- Requests List --}}
        <div class="mt-6">
            <x-card>
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-semibold" style="color: var(--text)">
                        {{ $isEn ? 'My Requests' : 'طلبات الشهادات' }}
                    </h2>

                    <span class="text-sm" style="color: var(--text-muted)">
                        {{ $isEn ? 'Latest requests first' : 'أحدث الطلبات أولاً' }}
                    </span>
                </div>

                @forelse($requests as $certificateRequest)
                    @php
                        $status = (string) $certificateRequest->status;

                        $statusColor = match ($status) {
                            'approved', 'issued', 'completed' => '#15803d',
                            'rejected' => '#dc2626',
                            default => '#b45309',
                        };

                        $typeLabel = $typeLabels[$certificateRequest->certificate_type]
                            ?? $certificateRequest->certificate_type;

                        $language = $certificateRequest->certificate_language
                            ?: (($certificateRequest->quantity_ar > 0 && $certificateRequest->quantity_en > 0)
                                ? 'both'
                                : (($certificateRequest->quantity_en > 0) ? 'en' : 'ar'));

                        $englishName = collect([
                            $certificateRequest->english_first_name,
                            $certificateRequest->english_second_name,
                            $certificateRequest->english_third_name,
                            $certificateRequest->english_fourth_name,
                        ])->filter()->implode(' ');
                    @endphp

                    <div class="rounded-xl border p-4 mb-4 last:mb-0"
                         style="border-color: var(--border); background: var(--surface)">

                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="font-semibold" style="color: var(--text)">
                                    {{ $typeLabel }}
                                </h3>

                                @if($certificateRequest->graduation_certificate_type)
                                    <p class="mt-1 text-sm font-medium" style="color: var(--text)">
                                        {{ $graduationLabels[$certificateRequest->graduation_certificate_type]
                                            ?? $certificateRequest->graduation_certificate_type }}
                                    </p>
                                @endif

                                <p class="mt-1 text-xs" style="color: var(--text-muted)">
                                    {{ $isEn ? 'Request number:' : 'رقم الطلب:' }}
                                    #{{ $certificateRequest->id }}
                                </p>
                            </div>

                            <span class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold"
                                  style="border-color: {{ $statusColor }}; color: {{ $statusColor }}">
                                {{ $statusLabels[$status] ?? $status }}
                            </span>
                        </div>

                        {{-- Language and Quantities --}}
                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <div>
                                <p class="text-xs" style="color: var(--text-muted)">
                                    {{ $isEn ? 'Certificate Language' : 'لغة الشهادة' }}
                                </p>
                                <p class="mt-1 text-sm font-medium" style="color: var(--text)">
                                    {{ $languageLabels[$language] ?? $language }}
                                </p>
                            </div>

                            @if(in_array($language, ['ar', 'both'], true))
                                <div>
                                    <p class="text-xs" style="color: var(--text-muted)">
                                        {{ $isEn ? 'Arabic Copies' : 'النسخ العربية' }}
                                    </p>
                                    <p class="mt-1 text-sm font-medium" style="color: var(--text)">
                                        {{ $certificateRequest->quantity_ar }}
                                    </p>
                                </div>
                            @endif

                            @if(in_array($language, ['en', 'both'], true))
                                <div>
                                    <p class="text-xs" style="color: var(--text-muted)">
                                        {{ $isEn ? 'English Copies' : 'النسخ الإنجليزية' }}
                                    </p>
                                    <p class="mt-1 text-sm font-medium" style="color: var(--text)">
                                        {{ $certificateRequest->quantity_en }}
                                    </p>
                                </div>
                            @endif

                            <div>
                                <p class="text-xs" style="color: var(--text-muted)">
                                    {{ $isEn ? 'Submission Date' : 'تاريخ التقديم' }}
                                </p>
                                <p class="mt-1 text-sm font-medium" style="color: var(--text)">
                                    {{ $certificateRequest->created_at?->format('Y-m-d H:i') ?? '—' }}
                                </p>
                            </div>
                        </div>

                        {{-- English Name --}}
                        @if($englishName)
                            <div class="mt-4 border-t pt-3"
                                 style="border-color: var(--border)">
                                <p class="text-xs" style="color: var(--text-muted)">
                                    {{ $isEn ? 'English Name' : 'الاسم باللغة الإنجليزية' }}
                                </p>

                                <p class="mt-1 text-sm font-medium"
                                   dir="ltr"
                                   style="color: var(--text); text-align: {{ $isEn ? 'left' : 'right' }}">
                                    {{ $englishName }}
                                </p>
                            </div>
                        @endif

                        {{-- Student Notes --}}
                        @if($certificateRequest->student_notes)
                            <div class="mt-4 border-t pt-3"
                                 style="border-color: var(--border)">
                                <p class="text-xs" style="color: var(--text-muted)">
                                    {{ $isEn ? 'Your Notes' : 'ملاحظاتك' }}
                                </p>

                                <p class="mt-1 text-sm" style="color: var(--text)">
                                    {{ $certificateRequest->student_notes }}
                                </p>
                            </div>
                        @endif

                        {{-- Staff Notes --}}
                        @if($certificateRequest->staff_notes)
                            <div class="mt-3 rounded-lg border p-3"
                                 style="border-color: var(--border)">
                                <p class="text-xs font-semibold" style="color: var(--text-muted)">
                                    {{ $isEn ? 'Administration Notes' : 'ملاحظات الإدارة' }}
                                </p>

                                <p class="mt-1 text-sm" style="color: var(--text)">
                                    {{ $certificateRequest->staff_notes }}
                                </p>
                            </div>
                        @endif

                        @if($certificateRequest->processed_at)
                            <p class="mt-3 text-xs" style="color: var(--text-muted)">
                                {{ $isEn ? 'Last processing date:' : 'تاريخ آخر إجراء:' }}
                                {{ $certificateRequest->processed_at->format('Y-m-d H:i') }}
                            </p>
                        @endif
                    </div>
                @empty
                    <div class="rounded-xl border p-8 text-center"
                         style="border-color: var(--border); background: var(--surface)">
                        <div class="mb-3 flex justify-center" style="color: var(--text-muted)">
                            <x-icon name="file-text" :size="42" />
                        </div>

                        <h3 class="font-semibold" style="color: var(--text)">
                            {{ $isEn ? 'No certificate requests yet' : 'لا توجد طلبات شهادات حتى الآن' }}
                        </h3>

                        <p class="mt-2 text-sm" style="color: var(--text-muted)">
                            {{ $isEn
                                ? 'You can submit a new certificate request whenever you need one.'
                                : 'يمكنك تقديم طلب شهادة جديد عند الحاجة.' }}
                        </p>

                        <a href="{{ route('student.certificates.create') }}"
                           class="mt-5 inline-flex rounded-lg px-5 py-2.5 text-sm font-medium"
                           style="background: var(--primary); color: white">
                            {{ $isEn ? 'Submit a Request' : 'تقديم طلب شهادة' }}
                        </a>
                    </div>
                @endforelse

                {{-- Pagination --}}
                @if($requests->hasPages())
                    <div class="mt-5">
                        {{ $requests->links() }}
                    </div>
                @endif
            </x-card>
        </div>
    </div>
@endsection
