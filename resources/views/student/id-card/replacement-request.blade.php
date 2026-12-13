
@extends('layouts.app')

@section('title', 'طلب بدل فاقد أو تالف')

@section('content')
    <div class="container mx-auto px-4 py-6" dir="rtl">

        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold" style="color: var(--text)">
                    طلب بدل فاقد أو تالف
                </h1>
                <p class="mt-1 text-sm" style="color: var(--text-muted)">
                    تقديم طلب لاستبدال البطاقة الجامعية.
                </p>
            </div>

            <a href="{{ route('student.id-card.index') }}"
               class="rounded-lg border px-4 py-2 text-sm"
               style="border-color: var(--border); color: var(--text)">
                العودة إلى البطاقة
            </a>
        </div>

        {{-- رسائل النظام --}}
        @if(session('success'))
            <div class="mb-5 rounded-xl border p-3 text-sm"
                 style="border-color: var(--border); background: var(--surface); color: var(--text)">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 rounded-xl border p-3 text-sm"
                 style="border-color: var(--border); background: var(--surface); color: var(--text)">
                {{ session('error') }}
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

        {{-- بيانات البطاقة الحالية --}}
        <x-card>
            <h2 class="mb-4 font-semibold" style="color: var(--text)">
                بيانات البطاقة الحالية
            </h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-sm" style="color: var(--text-muted)">رقم البطاقة</p>
                    <p class="mt-1 font-medium" style="color: var(--text)">
                        {{ $card->id }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">الفصل الدراسي</p>
                    <p class="mt-1 font-medium" style="color: var(--text)">
                        {{ $card->semester?->name ?? $card->semester?->code ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">تاريخ الإصدار</p>
                    <p class="mt-1 font-medium" style="color: var(--text)">
                        {{ $card->issued_at?->format('Y-m-d') ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm" style="color: var(--text-muted)">حالة البطاقة</p>
                    <p class="mt-1 font-medium" style="color: var(--text)">
                        {{ $card->status === 'active' ? 'فعّالة' : ($card->status === 'expired' ? 'منتهية' : 'موقوفة') }}
                    </p>
                </div>
            </div>
        </x-card>

        <div class="mt-6">
            <x-card>
                @if($pendingRequest)

                    {{-- طلب قيد المراجعة --}}
                    <div class="rounded-lg border p-4"
                         style="border-color: var(--border); background: var(--surface)">

                        <h2 class="font-semibold" style="color: var(--text)">
                            لديك طلب استبدال قيد المراجعة
                        </h2>

                        <p class="mt-2 text-sm" style="color: var(--text-muted)">
                            نوع الطلب:
                            {{ $pendingRequest->reason === 'lost' ? 'بدل فاقد' : 'بدل تالف' }}
                        </p>

                        <p class="mt-1 text-sm" style="color: var(--text-muted)">
                            تاريخ التقديم:
                            {{ $pendingRequest->created_at?->format('Y-m-d H:i') ?? '—' }}
                        </p>

                        @if($pendingRequest->details)
                            <p class="mt-2 text-sm" style="color: var(--text-muted)">
                                التفاصيل:
                                {{ $pendingRequest->details }}
                            </p>
                        @endif

                        <a href="{{ route('student.id-card.replacement.index') }}"
                           class="mt-4 inline-flex rounded-lg px-4 py-2 text-sm font-medium"
                           style="background: var(--primary); color: white">
                            عرض طلباتي
                        </a>
                    </div>

                @else

                    {{-- نموذج طلب الاستبدال --}}
                    <h2 class="mb-4 font-semibold" style="color: var(--text)">
                        تفاصيل طلب الاستبدال
                    </h2>

                    <form method="POST"
                          action="{{ route('student.id-card.replacement.store') }}"
                          class="space-y-5">
                        @csrf

                        <div>
                            <label for="reason"
                                   class="mb-2 block text-sm font-medium"
                                   style="color: var(--text)">
                                سبب الاستبدال
                            </label>

                            <select id="reason"
                                    name="reason"
                                    required
                                    class="w-full rounded-lg border px-3 py-2"
                                    style="border-color: var(--border); background: var(--surface); color: var(--text)">
                                <option value="">اختر سبب الاستبدال</option>

                                <option value="lost" @selected(old('reason') === 'lost')>
                                    بدل فاقد
                                </option>

                                <option value="damaged" @selected(old('reason') === 'damaged')>
                                    بدل تالف
                                </option>
                            </select>

                            @error('reason')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="details"
                                   class="mb-2 block text-sm font-medium"
                                   style="color: var(--text)">
                                تفاصيل إضافية (اختياري)
                            </label>

                            <textarea id="details"
                                      name="details"
                                      rows="4"
                                      maxlength="2000"
                                      class="w-full rounded-lg border px-3 py-2"
                                      style="border-color: var(--border); background: var(--surface); color: var(--text)"
                                      placeholder="اكتب أي تفاصيل تساعد في مراجعة الطلب...">{{ old('details') }}</textarea>

                            @error('details')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="rounded-lg border p-3 text-sm"
                             style="border-color: var(--border); color: var(--text-muted)">
                            سيتم إرسال الطلب للمراجعة، ولا تصدر البطاقة البديلة إلا بعد اعتماد الطلب من الجهة المخولة.
                        </div>

                        <button type="submit"
                                class="rounded-lg px-5 py-2.5 text-sm font-medium"
                                style="background: var(--primary); color: white">
                            إرسال طلب الاستبدال
                        </button>
                    </form>

                @endif
            </x-card>
        </div>
    </div>
@endsection
