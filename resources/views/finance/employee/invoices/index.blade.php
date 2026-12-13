
@extends('layouts.app')

@section('title', __('invoices.title'))

@section('content')
<div class="space-y-6">

    {{-- عنوان الصفحة --}}
    <x-page-header
        :title="__('invoices.title')"
        subtitle="متابعة الفواتير والمستحقات المالية للطلاب"
    >
        <x-button variant="secondary" :href="route('finance.employee.payments.index')">
            <x-icon name="wallet" :size="16" />
            سجل التحصيلات
        </x-button>
    </x-page-header>

    {{-- البحث والتصفية --}}
    <x-card class="mb-4">
        <div class="mb-4">
            <h3 class="font-bold text-gray-900 dark:text-gray-100">
                البحث عن فاتورة
            </h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                ابحث باستخدام بيانات الفاتورة أو الطالب أو حدد خيارات التصفية.
            </p>
        </div>

        <form method="GET"
              action="{{ route('finance.employee.invoices.index') }}"
              class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">
                    {{ __('invoices.filters.search') }}
                </label>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="input w-full"
                    placeholder="{{ __('invoices.filters.search_placeholder') }}"
                >
            </div>

            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">
                    رقم النظام
                </label>
                <input
                    type="text"
                    name="student_number"
                    value="{{ request('student_number') }}"
                    class="input w-full font-mono"
                    placeholder="2026140001"
                    maxlength="20"
                >
            </div>

            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">
                    {{ __('invoices.fields.status') }}
                </label>
                <select name="status" class="input w-full">
                    <option value="">{{ __('invoices.filters.all') }}</option>
                    @foreach(\App\Enums\InvoiceStatus::cases() as $case)
                        <option value="{{ $case->value }}"
                            @selected(request('status') === $case->value)>
                            {{ __('invoices.statuses.' . $case->value) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">
                    {{ __('invoices.fields.semester') }}
                </label>
                <select name="semester_id" class="input w-full">
                    <option value="">{{ __('invoices.filters.all') }}</option>
                    @foreach($semesters as $semester)
                        <option value="{{ $semester->id }}"
                            @selected(request('semester_id') == $semester->id)>
                            {{ $semester->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">
                    {{ __('invoices.fields.student') }}
                </label>
                <select name="student_id" class="input w-full">
                    <option value="">{{ __('invoices.filters.all') }}</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}"
                            @selected(request('student_id') == $student->id)>
                            {{ $student->user?->name ?? ('#' . $student->id) }}
                            — {{ $student->student_number }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-wrap items-end gap-2">
                <x-button type="submit" variant="primary" size="sm">
                    <x-icon name="search" :size="16" />
                    بحث
                </x-button>

                <x-button
                    variant="secondary"
                    size="sm"
                    :href="route('finance.employee.invoices.index')"
                >
                    <x-icon name="refresh-ccw" :size="16" />
                    إعادة ضبط
                </x-button>
            </div>
        </form>
    </x-card>

    {{-- قائمة الفواتير --}}
    <x-card>
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div>
                <h3 class="font-bold text-gray-900 dark:text-gray-100">
                    قائمة الفواتير
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    الفواتير والمبالغ المستحقة على الطلاب.
                </p>
            </div>

            <span class="text-sm text-gray-500 dark:text-gray-400">
                عدد النتائج: {{ $invoices->total() }}
            </span>
        </div>

        @if($invoices->isEmpty())
            <x-empty-state
                icon="🧾"
                :title="__('invoices.empty.title')"
                :description="__('invoices.empty.description')"
            />
        @else

            {{-- عرض الهاتف --}}
            <div class="grid grid-cols-1 gap-4 lg:hidden">
                @foreach($invoices as $invoice)
                    @php
                        $total = (float) $invoice->total;
                        $paid = (float) $invoice->paid_amount;
                        $remaining = max(0, $total - $paid);

                        $statusValue = $invoice->status?->value ?? (string) $invoice->status;

                        $canReceivePayment = !in_array(
                            $statusValue,
                            ['cancelled', 'paid'],
                            true
                        ) && $remaining > 0;

                        $statusColor = match($statusValue) {
                            'paid' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300',
                            'partial' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-300',
                            'cancelled' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300',
                            default => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300',
                        };
                    @endphp

                    <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-4 bg-white dark:bg-gray-800">

                        <div class="flex justify-between items-start gap-3 mb-4">
                            <div class="min-w-0">
                                <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">
                                    رقم الفاتورة
                                </div>
                                <div class="font-bold font-mono text-gray-900 dark:text-gray-100 break-all">
                                    {{ $invoice->invoice_number }}
                                </div>
                            </div>

                            <span class="shrink-0 px-3 py-1 rounded-full text-xs font-semibold {{ $statusColor }}">
                                {{ __('invoices.statuses.' . $statusValue) }}
                            </span>
                        </div>

                        <div class="mb-4">
                            <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">
                                الطالب
                            </div>
                            <div class="font-semibold text-gray-900 dark:text-gray-100">
                                {{ $invoice->student?->user?->name ?? '-' }}
                            </div>
                            <div class="text-sm font-mono text-gray-500 dark:text-gray-400 mt-1">
                                {{ $invoice->student?->student_number ?? '-' }}
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div class="rounded-lg bg-gray-50 dark:bg-gray-700/50 p-3">
                                <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">
                                    إجمالي الفاتورة
                                </div>
                                <div class="font-bold font-mono text-gray-900 dark:text-gray-100">
                                    {{ number_format($total, 2) }}
                                </div>
                            </div>

                            <div class="rounded-lg bg-green-50 dark:bg-green-900/20 p-3">
                                <div class="text-xs text-green-700 dark:text-green-300 mb-1">
                                    المدفوع
                                </div>
                                <div class="font-bold font-mono text-green-700 dark:text-green-300">
                                    {{ number_format($paid, 2) }}
                                </div>
                            </div>

                            <div class="col-span-2 rounded-lg bg-red-50 dark:bg-red-900/20 p-3">
                                <div class="text-xs text-red-700 dark:text-red-300 mb-1">
                                    المبلغ المتبقي
                                </div>
                                <div class="text-lg font-bold font-mono text-red-700 dark:text-red-300">
                                    {{ number_format($remaining, 2) }}
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap justify-between gap-2 text-xs text-gray-500 dark:text-gray-400 mb-4">
                            <span>
                                {{ $invoice->semester?->name ?? '-' }}
                            </span>
                            <span>
                                الاستحقاق:
                                {{ $invoice->due_date?->format('Y-m-d') ?? '-' }}
                            </span>
                        </div>

                        <div class="flex flex-wrap gap-2 border-t border-gray-100 dark:border-gray-700 pt-3">
                            <x-button
                                variant="secondary"
                                size="sm"
                                :href="route('finance.employee.invoices.show', $invoice)"
                            >
                                <x-icon name="eye" :size="16" />
                                عرض التفاصيل
                            </x-button>

                            @if($canReceivePayment)
                                <x-button
                                    variant="success"
                                    size="sm"
                                    :href="route('finance.employee.payments.create', ['invoice_id' => $invoice->id])"
                                >
                                    <x-icon name="plus" :size="16" />
                                    تسجيل دفعة
                                </x-button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- عرض الكمبيوتر والتابلت --}}
            <div class="hidden lg:block overflow-x-auto">
                <table class="table w-full min-w-[1000px]">
                    <thead>
                        <tr>
                            <th>{{ __('invoices.fields.invoice_number') }}</th>
                            <th>رقم النظام</th>
                            <th>{{ __('invoices.fields.student') }}</th>
                            <th>{{ __('invoices.fields.semester') }}</th>
                            <th>{{ __('invoices.fields.total') }}</th>
                            <th>{{ __('invoices.fields.paid_amount') }}</th>
                            <th>{{ __('invoices.fields.remaining') }}</th>
                            <th>{{ __('invoices.fields.status') }}</th>
                            <th>{{ __('invoices.fields.due_date') }}</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($invoices as $invoice)
                            @php
                                $total = (float) $invoice->total;
                                $paid = (float) $invoice->paid_amount;
                                $remaining = max(0, $total - $paid);

                                $statusValue = $invoice->status?->value ?? (string) $invoice->status;

                                $canReceivePayment = !in_array(
                                    $statusValue,
                                    ['cancelled', 'paid'],
                                    true
                                ) && $remaining > 0;
                            @endphp

                            <tr>
                                <td class="font-mono text-sm">
                                    {{ $invoice->invoice_number }}
                                </td>

                                <td class="font-mono text-sm">
                                    {{ $invoice->student?->student_number ?? '-' }}
                                </td>

                                <td class="font-medium">
                                    {{ $invoice->student?->user?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $invoice->semester?->name ?? '-' }}
                                </td>

                                <td class="font-mono font-medium">
                                    {{ number_format($total, 2) }}
                                </td>

                                <td class="font-mono text-green-600 dark:text-green-400">
                                    {{ number_format($paid, 2) }}
                                </td>

                                <td class="font-mono font-bold {{ $remaining > 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-500' }}">
                                    {{ number_format($remaining, 2) }}
                                </td>

                                <td>
                                    <x-badge :color="match($statusValue) {
                                        'paid' => 'success',
                                        'partial' => 'warning',
                                        'cancelled' => 'danger',
                                        default => 'info'
                                    }">
                                        {{ __('invoices.statuses.' . $statusValue) }}
                                    </x-badge>
                                </td>

                                <td>
                                    {{ $invoice->due_date?->format('Y-m-d') ?? '-' }}
                                </td>

                                <td>
                                    <div class="flex items-center gap-1 whitespace-nowrap">
                                        <x-button
                                            variant="secondary"
                                            size="sm"
                                            :href="route('finance.employee.invoices.show', $invoice)"
                                        >
                                            <x-icon name="eye" :size="16" />
                                            عرض
                                        </x-button>

                                        @if($canReceivePayment)
                                            <x-button
                                                variant="success"
                                                size="sm"
                                                :href="route('finance.employee.payments.create', ['invoice_id' => $invoice->id])"
                                            >
                                                <x-icon name="plus" :size="16" />
                                                تسجيل دفعة
                                            </x-button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-5 border-t border-gray-100 dark:border-gray-700 pt-4">
                {{ $invoices->links() }}
            </div>
        @endif
    </x-card>

</div>
@endsection
