
@extends('layouts.app')

@section('title', 'طلبات استبدال البطاقة الجامعية')

@section('content')
<div class="container mx-auto px-4 py-6" dir="rtl">

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold" style="color: var(--text)">
                طلبات استبدال البطاقة الجامعية
            </h1>
            <p class="mt-1 text-sm" style="color: var(--text-muted)">
                متابعة طلبات بدل الفاقد والتالف وقرارات مراجعتها.
            </p>
        </div>

        <a href="{{ route('student.id-card.index') }}"
           class="rounded-lg border px-4 py-2 text-sm"
           style="border-color: var(--border); color: var(--text)">
            العودة إلى البطاقة
        </a>
    </div>

    @forelse($replacementRequests as $replacementRequest)
        <x-card class="mb-4">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="font-semibold" style="color: var(--text)">
                        {{ $replacementRequest->reason === 'lost' ? 'طلب بدل فاقد' : 'طلب بدل تالف' }}
                    </h2>

                    <p class="mt-1 text-sm" style="color: var(--text-muted)">
                        رقم الطلب: {{ $replacementRequest->id }}
                    </p>
                </div>

                @php
                    $statusLabels = [
                        'pending' => 'قيد المراجعة',
                        'approved' => 'مقبول',
                        'rejected' => 'مرفوض',
                    ];

                    $statusColors = [
                        'pending' => '#b7791f',
                        'approved' => '#16803c',
                        'rejected' => '#dc2626',
                    ];

                    $status = $replacementRequest->status;
                @endphp

                <span class="rounded-full px-3 py-1 text-xs font-medium"
                      style="color: {{ $statusColors[$status] ?? 'var(--text)' }}; background: var(--surface); border: 1px solid var(--border)">
                    {{ $statusLabels[$status] ?? 'غير محددة' }}
                </span>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-sm" style="color: var(--text-muted)">البطاقة</p>
                    <p class="mt-1 text-sm font-medium" style="color: var(--text)">
                        #{{ $replacementRequest->studentIdCard?->id ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">الفصل الدراسي</p>
                    <p class="mt-1 text-sm font-medium" style="color: var(--text)">
                        {{ $replacementRequest->studentIdCard?->semester?->name
                            ?? $replacementRequest->studentIdCard?->semester?->code
                            ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">تاريخ التقديم</p>
                    <p class="mt-1 text-sm" style="color: var(--text)">
                        {{ $replacementRequest->created_at?->format('Y-m-d H:i') ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">تاريخ المراجعة</p>
                    <p class="mt-1 text-sm" style="color: var(--text)">
                        {{ $replacementRequest->reviewed_at?->format('Y-m-d H:i') ?? 'لم تتم المراجعة بعد' }}
                    </p>
                </div>
            </div>

            @if($replacementRequest->details)
                <div class="mt-4">
                    <p class="text-sm font-medium" style="color: var(--text)">تفاصيل الطلب</p>
                    <p class="mt-1 whitespace-pre-line text-sm" style="color: var(--text-muted)">
                        {{ $replacementRequest->details }}
                    </p>
                </div>
            @endif

            @if($replacementRequest->status !== 'pending')
                <div class="mt-4 rounded-lg border p-3"
                     style="border-color: var(--border); background: var(--surface)">
                    <p class="text-sm" style="color: var(--text)">
                        <span class="font-medium">تمت المراجعة بواسطة:</span>
                        {{ $replacementRequest->approver?->name ?? '—' }}
                    </p>

                    @if($replacementRequest->review_notes)
                        <p class="mt-2 text-sm" style="color: var(--text-muted)">
                            <span class="font-medium">ملاحظات المراجعة:</span>
                            {{ $replacementRequest->review_notes }}
                        </p>
                    @endif

                    @if($replacementRequest->newStudentIdCard)
                        <p class="mt-2 text-sm" style="color: var(--text)">
                            <span class="font-medium">رقم البطاقة البديلة:</span>
                            #{{ $replacementRequest->newStudentIdCard->id }}
                        </p>

                        <p class="mt-1 text-sm" style="color: var(--text-muted)">
                            الفصل الدراسي:
                            {{ $replacementRequest->newStudentIdCard->semester?->name
                                ?? $replacementRequest->newStudentIdCard->semester?->code
                                ?? '—' }}
                        </p>
                    @endif
                </div>
            @endif
        </x-card>
    @empty
        <x-card>
            <div class="py-8 text-center">
                <h2 class="font-semibold" style="color: var(--text)">
                    لا توجد طلبات استبدال حتى الآن
                </h2>
                <p class="mt-2 text-sm" style="color: var(--text-muted)">
                    ستظهر طلبات بدل الفاقد أو التالف هنا بعد تقديمها.
                </p>

                <a href="{{ route('student.id-card.index') }}"
                   class="mt-4 inline-flex rounded-lg px-4 py-2 text-sm font-medium"
                   style="background: var(--primary); color: white">
                    العودة إلى البطاقة الجامعية
                </a>
            </div>
        </x-card>
    @endforelse

    @if($replacementRequests->hasPages())
        <div class="mt-4">
            {{ $replacementRequests->links() }}
        </div>
    @endif
</div>
@endsection
