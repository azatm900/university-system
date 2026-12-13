
@extends('layouts.app')

@section('title', 'تفاصيل الدفعة')

@section('content')
<div class="space-y-6">

    <x-page-header
        :title="$batch->name"
        subtitle="تفاصيل الدفعة والطلاب المسجلون فيها"
    >
        <x-slot:actions>
            <a href="{{ route('registrar.batches.edit', $batch) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-primary-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-700">
                <x-icon name="pencil" class="h-4 w-4" />
                تعديل الدفعة
            </a>

            <a href="{{ route('registrar.batches.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                <x-icon name="arrow-right" class="h-4 w-4" />
                قائمة الدفعات
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <x-stat-card
            label="عدد الطلاب في الدفعة"
            :value="$batch->students()->count()"
            icon-name="users"
        />

        <x-stat-card
            label="سنة القبول"
            :value="$batch->admission_year"
            icon-name="calendar"
        />

        <x-stat-card
            label="عدد لوائح الرسوم"
            :value="$batch->feeSchedules()->count()"
            icon-name="file-text"
        />
    </div>

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-5 py-4">
            <h3 class="font-bold text-gray-900">بيانات الدفعة</h3>
        </div>

        <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-xs font-medium text-gray-500">اسم الدفعة</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $batch->name }}</p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-500">رمز الدفعة</p>
                <p class="mt-1">
                    <span class="rounded-lg bg-gray-100 px-2.5 py-1 font-mono text-xs font-bold text-gray-700">
                        {{ $batch->code }}
                    </span>
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-500">البرنامج الأكاديمي</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $batch->program?->name ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-500">سنة القبول</p>
                <p class="mt-1 font-semibold tabular-nums text-gray-900">
                    {{ $batch->admission_year }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-500">تاريخ البداية</p>
                <p class="mt-1 text-gray-800">
                    {{ $batch->start_date?->format('Y-m-d') ?? 'غير محدد' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-500">تاريخ النهاية</p>
                <p class="mt-1 text-gray-800">
                    {{ $batch->end_date?->format('Y-m-d') ?? 'غير محدد' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-500">حالة الدفعة</p>
                <div class="mt-1">
                    @if($batch->is_active)
                        <span class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                            نشطة
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                            متوقفة
                        </span>
                    @endif
                </div>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-500">تاريخ الإنشاء</p>
                <p class="mt-1 text-gray-800">
                    {{ $batch->created_at?->format('Y-m-d') ?? '—' }}
                </p>
            </div>

            @if($batch->notes)
                <div class="sm:col-span-2 lg:col-span-3">
                    <p class="text-xs font-medium text-gray-500">ملاحظات</p>
                    <p class="mt-1 whitespace-pre-line text-sm text-gray-800">{{ $batch->notes }}</p>
                </div>
            @endif

        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="font-bold text-gray-900">الطلاب المسجلون في الدفعة</h3>
                <p class="mt-1 text-sm text-gray-500">
                    إجمالي الطلاب: {{ $students->total() }}
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-sm">
                <thead class="bg-gray-50 text-xs font-semibold text-gray-600">
                    <tr>
                        <th class="px-4 py-4 text-start">الرقم الجامعي</th>
                        <th class="px-4 py-4 text-start">اسم الطالب</th>
                        <th class="px-4 py-4 text-start">البريد الإلكتروني</th>
                        <th class="px-4 py-4 text-center">الحالة</th>
                        <th class="px-4 py-4 text-center">الإجراء</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($students as $student)
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-4 py-4">
                                <span class="font-mono text-xs font-bold text-gray-700">
                                    {{ $student->student_number }}
                                </span>
                            </td>

                            <td class="px-4 py-4">
                                <div class="font-semibold text-gray-900">
                                    {{ $student->full_name ?? $student->user?->name ?? '—' }}
                                </div>
                            </td>

                            <td class="px-4 py-4 text-gray-600">
                                {{ $student->user?->email ?? '—' }}
                            </td>

                            <td class="px-4 py-4 text-center">
                                @if($student->user?->is_active)
                                    <span class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                        نشط
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                        غير نشط
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-center">
                                <a href="{{ route('registrar.students.show', $student) }}"
                                   class="inline-flex items-center gap-1 rounded-lg px-3 py-2 text-xs font-semibold text-primary-700 transition hover:bg-primary-50">
                                    <x-icon name="eye" class="h-4 w-4" />
                                    عرض الطالب
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400">
                                    <x-icon name="users" class="h-7 w-7" />
                                </div>

                                <p class="mt-4 font-semibold text-gray-700">
                                    لا يوجد طلاب مسجلون في هذه الدفعة
                                </p>
                                <p class="mt-1 text-sm text-gray-500">
                                    سيظهر الطلاب هنا بعد تسجيلهم وربطهم بهذه الدفعة.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($students->hasPages())
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $students->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
