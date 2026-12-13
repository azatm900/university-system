
@extends('layouts.app')

@section('title', 'تفاصيل طلب التقديم')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <a href="{{ route('registrar.employee.admissions.index') }}"
               class="text-sm text-teal-700 hover:text-teal-900 font-semibold">
                ← العودة إلى طلبات التقديم
            </a>
            <h1 class="text-2xl font-extrabold text-slate-800 mt-3">
                تفاصيل طلب التقديم
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                مراجعة بيانات المتقدم واتخاذ القرار المناسب.
            </p>
        </div>

        @if($application->status === 'pending')
            <span class="inline-flex rounded-full bg-amber-50 text-amber-700 px-4 py-2 text-sm font-bold">
                قيد المراجعة
            </span>
        @elseif($application->status === 'accepted')
            <span class="inline-flex rounded-full bg-green-50 text-green-700 px-4 py-2 text-sm font-bold">
                مقبول
            </span>
        @else
            <span class="inline-flex rounded-full bg-red-50 text-red-700 px-4 py-2 text-sm font-bold">
                مرفوض
            </span>
        @endif
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">
            <ul class="list-disc pr-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- البيانات الشخصية --}}
    <section class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-extrabold text-slate-800">البيانات الشخصية</h2>
        </div>

        <div class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <div>
                <p class="text-xs text-slate-500 mb-1">الاسم الكامل</p>
                <p class="font-semibold text-slate-800">{{ $application->full_name }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-1">البريد الإلكتروني</p>
                <p class="font-semibold text-slate-800 break-all">{{ $application->email }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-1">الرقم الوطني</p>
                <p class="font-semibold text-slate-800">{{ $application->national_id ?: '—' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-1">تاريخ الميلاد</p>
                <p class="font-semibold text-slate-800">
                    {{ $application->date_of_birth?->format('Y-m-d') ?: '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-1">النوع</p>
                <p class="font-semibold text-slate-800">
                    {{ $application->gender === 'male' ? 'ذكر' : 'أنثى' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-1">رقم الهاتف</p>
                <p class="font-semibold text-slate-800">{{ $application->phone }}</p>
            </div>

            <div class="sm:col-span-2 lg:col-span-3">
                <p class="text-xs text-slate-500 mb-1">العنوان</p>
                <p class="font-semibold text-slate-800">{{ $application->address ?: '—' }}</p>
            </div>
        </div>
    </section>

    {{-- البيانات الأكاديمية --}}
    <section class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-extrabold text-slate-800">البيانات الأكاديمية</h2>
        </div>

        <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <p class="text-xs text-slate-500 mb-1">البرنامج المطلوب</p>
                <p class="font-semibold text-slate-800">
                    {{ $application->program?->name ?? '—' }}
                </p>
            </div>

            @if($application->batch)
                <div>
                    <p class="text-xs text-slate-500 mb-1">الدفعة المحددة</p>
                    <p class="font-semibold text-slate-800">
                        {{ $application->batch->name }}
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- بيانات الأسرة --}}
    <section class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-extrabold text-slate-800">بيانات الأسرة والعنوان</h2>
        </div>

        <div class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach([
                'اسم ولي الأمر' => $application->next_of_kin_name,
                'هاتف ولي الأمر' => $application->next_of_kin_phone,
                'اسم الأم' => $application->mother_name,
                'هاتف الأم' => $application->mother_phone,
                'الولاية' => $application->state,
                'المحلية / المنطقة' => $application->district,
                'الحي / المربع' => $application->block,
                'المهنة' => $application->occupation,
                'تاريخ التعيين' => $application->appointment_date?->format('Y-m-d'),
            ] as $label => $value)
                <div>
                    <p class="text-xs text-slate-500 mb-1">{{ $label }}</p>
                    <p class="font-semibold text-slate-800">{{ $value ?: '—' }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- المستندات --}}
    <section class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-extrabold text-slate-800">المستندات المرفقة</h2>
        </div>

        <div class="p-5">
            @if(!empty($application->documents))
                <div class="space-y-3">
                    @foreach($application->documents as $index => $document)
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border border-slate-200 rounded-lg p-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 shrink-0 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                              d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2z M14 3v5h5"/>
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-800 text-sm break-all">
                                        {{ basename($document) }}
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('registrar.employee.admissions.document', [
                                'application' => $application,
                                'document' => $index,
                            ]) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="shrink-0 text-sm font-bold text-teal-700 hover:text-teal-900">
                                عرض المستند
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-500">لا توجد مستندات مرفقة.</p>
            @endif
        </div>
    </section>

    {{-- سجل رسائل البريد الإلكتروني --}}
    <section class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-extrabold text-slate-800">سجل رسائل البريد الإلكتروني</h2>
            <p class="text-sm text-slate-500 mt-1">
                متابعة إشعارات البريد المرسلة إلى المتقدم ومحاولات الإرسال.
            </p>
        </div>

        <div class="p-5">
            @php
                $emailTypes = [
                    'application_received' => 'تأكيد استلام الطلب',
                    'application_accepted' => 'إشعار قبول الطلب',
                    'application_rejected' => 'إشعار رفض الطلب',
                ];

                $currentEmailType = match ($application->status) {
                    'pending' => 'application_received',
                    'accepted' => 'application_accepted',
                    'rejected' => 'application_rejected',
                    default => null,
                };
            @endphp

            @if($application->emailLogs->isNotEmpty())
                <div class="space-y-4">
                    @foreach($application->emailLogs as $emailLog)
                        <div class="border border-slate-200 rounded-xl p-4">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="font-bold text-slate-800">
                                        {{ $emailTypes[$emailLog->email_type] ?? $emailLog->email_type }}
                                    </h3>

                                    <p class="text-sm text-slate-500 mt-1 break-all">
                                        {{ $emailLog->recipient_email }}
                                    </p>

                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $emailLog->subject }}
                                    </p>
                                </div>

                                <div class="shrink-0">
                                    @if($emailLog->status === 'sent')
                                        <span class="inline-flex rounded-full bg-green-50 text-green-700 px-3 py-1.5 text-xs font-bold">
                                            تم الإرسال
                                        </span>
                                    @elseif($emailLog->status === 'failed')
                                        <span class="inline-flex rounded-full bg-red-50 text-red-700 px-3 py-1.5 text-xs font-bold">
                                            فشل الإرسال
                                        </span>
                                    @elseif($emailLog->status === 'sending')
                                        <span class="inline-flex rounded-full bg-blue-50 text-blue-700 px-3 py-1.5 text-xs font-bold">
                                            جارٍ الإرسال
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-amber-50 text-amber-700 px-3 py-1.5 text-xs font-bold">
                                            قيد الانتظار
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4 pt-4 border-t border-slate-100">
                                <div>
                                    <p class="text-xs text-slate-500 mb-1">عدد محاولات الإرسال</p>
                                    <p class="text-sm font-bold text-slate-800">
                                        {{ $emailLog->attempts }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-500 mb-1">آخر محاولة</p>
                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ $emailLog->last_attempt_at?->format('Y-m-d H:i') ?? '—' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-500 mb-1">تاريخ الإرسال الناجح</p>
                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ $emailLog->sent_at?->format('Y-m-d H:i') ?? '—' }}
                                    </p>
                                </div>
                            </div>

                            @if($emailLog->status === 'failed' && $emailLog->last_error)
                                <div class="mt-4 rounded-lg bg-red-50 border border-red-100 p-3">
                                    <p class="text-xs font-bold text-red-700 mb-1">
                                        تفاصيل الخطأ
                                    </p>
                                    <p class="text-sm text-red-700 break-words">
                                        {{ $emailLog->last_error }}
                                    </p>
                                </div>
                            @endif

                            @if(
                                $emailLog->status === 'failed' &&
                                $emailLog->email_type === $currentEmailType
                            )
                                <div class="mt-4 flex justify-end">
                                    <form method="POST"
                                          action="{{ route('registrar.employee.admissions.email-logs.retry', $emailLog) }}">
                                        @csrf

                                        <button type="submit"
                                                class="inline-flex items-center gap-2 rounded-lg bg-teal-700 hover:bg-teal-800 text-white text-sm font-bold px-4 py-2.5">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M4 4v5h5M20 12a8 8 0 00-14.9-4M20 20v-5h-5M4 12a8 8 0 0014.9 4"/>
                                            </svg>
                                            إعادة إرسال الرسالة
                                        </button>
                                    </form>
                                </div>
                            @elseif($emailLog->status === 'failed')
                                <p class="mt-3 text-xs text-slate-500">
                                    لا تتوفر إعادة الإرسال لهذا الإشعار لأن حالة الطلب تغيرت بعد إنشاء الرسالة.
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-sm text-slate-500">
                        لا توجد رسائل بريد إلكتروني مسجلة لهذا الطلب حتى الآن.
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- القرار --}}
    @if($application->status === 'pending')
        <section class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="font-extrabold text-slate-800">اتخاذ القرار</h2>
                <p class="text-sm text-slate-500 mt-1">
                    اختر قبول الطلب مع تحديد الدفعة، أو رفضه.
                </p>
            </div>

            <div class="p-5 grid grid-cols-1 lg:grid-cols-2 gap-6">

                <form method="POST"
                      action="{{ route('registrar.employee.admissions.accept', $application) }}"
                      class="border border-green-200 rounded-xl p-5 space-y-4">
                    @csrf

                    <h3 class="font-bold text-green-800">قبول الطلب</h3>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            الدفعة الدراسية *
                        </label>

                        <select name="batch_id" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-teal-600 focus:ring-teal-600">
                            <option value="">اختر الدفعة</option>
                            @foreach($batches as $batch)
                                <option value="{{ $batch->id }}"
                                    @selected(old('batch_id') == $batch->id)>
                                    {{ $batch->name }} - {{ $batch->admission_year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                            class="w-full rounded-lg bg-green-700 hover:bg-green-800 text-white font-bold py-3">
                        تأكيد قبول الطلب
                    </button>
                </form>

                <form method="POST"
                      action="{{ route('registrar.employee.admissions.reject', $application) }}"
                      class="border border-red-200 rounded-xl p-5 space-y-4">
                    @csrf

                    <h3 class="font-bold text-red-800">رفض الطلب</h3>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            سبب الرفض (اختياري)
                        </label>

                        <textarea name="rejection_reason"
                                  rows="3"
                                  maxlength="2000"
                                  class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-red-500 focus:ring-red-500"
                                  placeholder="اكتب سبب الرفض إن وجد">{{ old('rejection_reason') }}</textarea>
                    </div>

                    <button type="submit"
                            class="w-full rounded-lg bg-red-700 hover:bg-red-800 text-white font-bold py-3">
                        تأكيد رفض الطلب
                    </button>
                </form>

            </div>
        </section>
    @else
        <section class="bg-slate-50 border border-slate-200 rounded-xl p-5">
            <h2 class="font-extrabold text-slate-800 mb-4">سجل القرار</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-slate-500 mb-1">الموظف الذي اتخذ القرار</p>
                    <p class="font-bold text-slate-800">
                        {{ $application->decidedBy?->name ?? 'غير متاح' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500 mb-1">تاريخ القرار</p>
                    <p class="font-bold text-slate-800">
                        {{ $application->decided_at?->format('Y-m-d H:i') ?? '—' }}
                    </p>
                </div>

                @if($application->status === 'rejected')
                    <div class="sm:col-span-2">
                        <p class="text-slate-500 mb-1">سبب الرفض</p>
                        <p class="font-bold text-red-700">
                            {{ $application->rejection_reason ?: 'لم يحدد سبب' }}
                        </p>
                    </div>
                @endif
            </div>
        </section>
    @endif

</div>
@endsection
