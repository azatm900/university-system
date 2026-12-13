
@extends('layouts.app')

@section('title', 'إضافة فصل دراسي')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.semesters.index') }}"
           class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 transition">
            <x-icon name="arrow-right" :size="18" />
        </a>

        <div>
            <h1 class="text-2xl font-bold text-slate-800">إضافة فصل دراسي</h1>
            <p class="mt-1 text-sm text-slate-500">
                أدخل بيانات الفصل الدراسي وفترة التسجيل.
            </p>
        </div>
    </div>

    {{-- Errors --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.semesters.store') }}"
          class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        @csrf

        <div class="p-6 space-y-6">

            <div>
                <h2 class="font-bold text-slate-800">البيانات الأساسية</h2>
                <p class="mt-1 text-xs text-slate-500">
                    معلومات تعريف الفصل الدراسي.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Semester Name --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                        اسم الفصل الدراسي <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        maxlength="100"
                        placeholder="مثال: الفصل الدراسي الأول 2026"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition"
                    >
                </div>

                {{-- Semester Code --}}
                <div>
                    <label for="code" class="block text-sm font-semibold text-slate-700 mb-2">
                        رمز الفصل <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code') }}"
                        required
                        maxlength="20"
                        dir="ltr"
                        placeholder="2026-F1"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition"
                    >
                    <p class="mt-1.5 text-xs text-slate-400">
                        يجب أن يكون الرمز فريداً لكل فصل دراسي.
                    </p>
                </div>

                {{-- Start Date --}}
                <div>
                    <label for="start_date" class="block text-sm font-semibold text-slate-700 mb-2">
                        تاريخ بداية الفصل <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="start_date"
                        name="start_date"
                        value="{{ old('start_date') }}"
                        required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition"
                    >
                </div>

                {{-- End Date --}}
                <div>
                    <label for="end_date" class="block text-sm font-semibold text-slate-700 mb-2">
                        تاريخ نهاية الفصل <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="end_date"
                        name="end_date"
                        value="{{ old('end_date') }}"
                        required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition"
                    >
                </div>
            </div>

            <div class="border-t border-slate-100 pt-6">
                <h2 class="font-bold text-slate-800">فترة التسجيل</h2>
                <p class="mt-1 text-xs text-slate-500">
                    يمكن ترك هذه التواريخ فارغة إذا لم تُحدد فترة التسجيل بعد.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Registration Start --}}
                <div>
                    <label for="registration_start" class="block text-sm font-semibold text-slate-700 mb-2">
                        بداية التسجيل
                    </label>
                    <input
                        type="date"
                        id="registration_start"
                        name="registration_start"
                        value="{{ old('registration_start') }}"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition"
                    >
                </div>

                {{-- Registration End --}}
                <div>
                    <label for="registration_end" class="block text-sm font-semibold text-slate-700 mb-2">
                        نهاية التسجيل
                    </label>
                    <input
                        type="date"
                        id="registration_end"
                        name="registration_end"
                        value="{{ old('registration_end') }}"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition"
                    >
                </div>
            </div>

            <div class="rounded-xl border border-blue-100 bg-blue-50 px-4 py-3">
                <div class="flex items-start gap-2.5">
                    <x-icon name="info" :size="18" class="text-blue-600 mt-0.5 flex-shrink-0" />
                    <p class="text-sm text-blue-800 leading-6">
                        سيُحفظ الفصل الجديد بحالة غير نشط. يمكنك تفعيله لاحقاً من قائمة الفصول الدراسية، وعند تفعيله سيُلغى تفعيل الفصل السابق تلقائياً.
                    </p>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 px-6 py-4 bg-slate-50 border-t border-slate-100">
            <a href="{{ route('admin.semesters.index') }}"
               class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">
                إلغاء
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                <x-icon name="save" :size="17" />
                حفظ الفصل الدراسي
            </button>
        </div>
    </form>
</div>
@endsection
