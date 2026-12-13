
@extends('layouts.app')

@section('title', 'تعديل الدفعة')

@section('content')
<div class="space-y-6">

    <x-page-header
        title="تعديل الدفعة"
        subtitle="تحديث بيانات الدفعة الدراسية: {{ $batch->name }}"
    >
        <x-slot:actions>
            <x-button href="{{ route('registrar.batches.show', $batch) }}" variant="secondary">
                <x-icon name="arrow-right" class="h-4 w-4" />
                العودة إلى تفاصيل الدفعة
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="mx-auto max-w-3xl overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-100 px-6 py-5">
            <h3 class="font-bold text-gray-900">بيانات الدفعة</h3>
            <p class="mt-1 text-sm text-gray-500">
                يمكنك تحديث بيانات الدفعة مع الاحتفاظ بالطلاب المرتبطين بها.
            </p>
        </div>

        <form action="{{ route('registrar.batches.update', $batch) }}" method="POST" class="space-y-6 p-6">
            @csrf
            @method('PUT')

            @if($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">يرجى مراجعة الأخطاء التالية:</p>
                    <ul class="list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div class="sm:col-span-2">
                    <label for="program_id" class="mb-2 block text-sm font-semibold text-gray-700">
                        البرنامج الأكاديمي <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="program_id"
                        name="program_id"
                        required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-100"
                    >
                        <option value="">اختر البرنامج الأكاديمي</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}"
                                @selected(old('program_id', $batch->program_id) == $program->id)>
                                {{ $program->name }} ({{ $program->code }})
                            </option>
                        @endforeach
                    </select>
                    @error('program_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-gray-700">
                        اسم الدفعة <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $batch->name) }}"
                        required
                        maxlength="100"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-100"
                    >
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="code" class="mb-2 block text-sm font-semibold text-gray-700">
                        رمز الدفعة <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code', $batch->code) }}"
                        required
                        maxlength="30"
                        dir="ltr"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-left text-sm text-gray-900 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-100"
                    >
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="admission_year" class="mb-2 block text-sm font-semibold text-gray-700">
                        سنة القبول <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="number"
                        id="admission_year"
                        name="admission_year"
                        value="{{ old('admission_year', $batch->admission_year) }}"
                        required
                        min="2000"
                        max="2100"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-100"
                    >
                    @error('admission_year')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="start_date" class="mb-2 block text-sm font-semibold text-gray-700">
                        تاريخ بداية الدفعة
                    </label>
                    <input
                        type="date"
                        id="start_date"
                        name="start_date"
                        value="{{ old('start_date', $batch->start_date?->format('Y-m-d')) }}"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-100"
                    >
                    @error('start_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="end_date" class="mb-2 block text-sm font-semibold text-gray-700">
                        تاريخ نهاية الدفعة
                    </label>
                    <input
                        type="date"
                        id="end_date"
                        name="end_date"
                        value="{{ old('end_date', $batch->end_date?->format('Y-m-d')) }}"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-100"
                    >
                    @error('end_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="notes" class="mb-2 block text-sm font-semibold text-gray-700">
                        ملاحظات
                    </label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="4"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-100"
                    >{{ old('notes', $batch->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 p-4">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $batch->is_active ? '1' : '0') == '1')
                            class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500"
                        >
                        <span>
                            <span class="block text-sm font-semibold text-gray-900">الدفعة نشطة</span>
                            <span class="mt-1 block text-xs text-gray-500">
                                عند إلغاء التفعيل لن تظهر الدفعة ضمن خيارات تسجيل الطلاب الجدد.
                            </span>
                        </span>
                    </label>
                </div>

            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('registrar.batches.show', $batch) }}"
                   class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-6 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    إلغاء
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-primary-700">
                    <x-icon name="save" class="h-4 w-4" />
                    حفظ التعديلات
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
