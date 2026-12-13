
@extends('layouts.app')

@section('title', $invoice->invoice_number)

@section('content')
@php
    $total = (float) $invoice->total;
    $paid = (float) $invoice->paid_amount;
    $remaining = max(0, $total - $paid);
    $statusValue = $invoice->status?->value ?? (string) $invoice->status;

    $canReceivePayment = !in_array($statusValue, ['cancelled', 'paid'], true)
        && $remaining > 0;

    $progress = $total > 0
        ? min(100, max(0, ($paid / $total) * 100))
        : 0;
@endphp

<x-page-header
    :title="$invoice->invoice_number"
    :subtitle="$invoice->description"
>
    @if($canReceivePayment)
        <x-button
            variant="primary"
            :href="route('finance.employee.payments.create', ['invoice_id' => $invoice->id])"
        >
            <x-icon name="plus" :size="16" />
            تسجيل دفعة
        </x-button>
    @endif

    <x-button
        variant="secondary"
        :href="route('finance.employee.invoices.index')"
    >
        {{ __('invoices.actions.back') }}
    </x-button>
</x-page-header>

{{-- ملخص المبالغ --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-5">

    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            {{ __('invoices.fields.total') }}
        </p>
        <p class="mt-2 text-2xl font-bold font-mono text-gray-900 dark:text-gray-100">
            {{ number_format($total, 2) }}
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            {{ __('invoices.fields.paid_amount') }}
        </p>
        <p class="mt-2 text-2xl font-bold font-mono text-green-600">
            {{ number_format($paid, 2) }}
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4 sm:col-span-2 xl:col-span-1">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            {{ __('invoices.fields.remaining') }}
        </p>
        <p class="mt-2 text-2xl font-bold font-mono {{ $remaining > 0 ? 'text-red-600' : 'text-gray-500 dark:text-gray-300' }}">
            {{ number_format($remaining, 2) }}
        </p>
    </div>

</div>

{{-- نسبة السداد --}}
<x-card class="mb-5">
    <div class="flex items-center justify-between gap-3 mb-3">
        <h3 class="font-semibold text-gray-900 dark:text-gray-100">
            ملخص السداد
        </h3>
        <span class="font-bold font-mono text-gray-700 dark:text-gray-200">
            {{ number_format($progress, 1) }}%
        </span>
    </div>

    <div class="w-full h-3 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
        <div
            class="h-full rounded-full bg-green-600 transition-all"
            style="width: {{ $progress }}%"
        ></div>
    </div>

    <div class="flex justify-between gap-3 mt-2 text-xs text-gray-500 dark:text-gray-400">
        <span>المدفوع: {{ number_format($paid, 2) }}</span>
        <span>الإجمالي: {{ number_format($total, 2) }}</span>
    </div>
</x-card>

{{-- بيانات الفاتورة --}}
<x-card :title="__('invoices.show.info')" class="mb-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-x-6 gap-y-5">

        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ __('invoices.fields.student') }}
            </p>
            <p class="mt-1 font-semibold text-gray-900 dark:text-gray-100">
                {{ $invoice->student?->user?->name ?? '-' }}
            </p>
            <p class="text-xs text-gray-500 font-mono mt-1">
                {{ $invoice->student?->student_number ?? '-' }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ __('invoices.fields.semester') }}
            </p>
            <p class="mt-1 font-semibold text-gray-900 dark:text-gray-100">
                {{ $invoice->semester?->name ?? '-' }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ __('invoices.fields.status') }}
            </p>
            <div class="mt-2">
                <x-badge :color="match($statusValue) {
                    'paid' => 'success',
                    'partial' => 'warning',
                    'cancelled' => 'danger',
                    default => 'info'
                }">
                    {{ __('invoices.statuses.' . $statusValue) }}
                </x-badge>
            </div>
        </div>

        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ __('invoices.fields.amount') }}
            </p>
            <p class="mt-1 font-semibold font-mono text-gray-900 dark:text-gray-100">
                {{ number_format((float) $invoice->amount, 2) }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ __('invoices.fields.discount') }}
            </p>
            <p class="mt-1 font-semibold font-mono text-gray-900 dark:text-gray-100">
                {{ number_format((float) $invoice->discount, 2) }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ __('invoices.fields.due_date') }}
            </p>
            <p class="mt-1 font-semibold text-gray-900 dark:text-gray-100">
                {{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') : '-' }}
            </p>
        </div>

    </div>
</x-card>

{{-- سجل الدفعات --}}
<x-card :title="__('invoices.show.payments')">

    @if($invoice->payments->isEmpty())
        <x-empty-state
            icon="💳"
            :title="__('invoices.show.no_payments')"
        />
    @else

        {{-- عرض الهاتف --}}
        <div class="space-y-3 lg:hidden">
            @foreach($invoice->payments as $payment)
                @php
                    $methodValue = $payment->method?->value
                        ?? (string) $payment->method;
                @endphp

                <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-4 space-y-3">

                    <div class="flex items-center justify-between gap-3">
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            رقم الدفعة #{{ $payment->id }}
                        </span>

                        <span class="font-bold font-mono text-gray-900 dark:text-gray-100">
                            {{ number_format((float) $payment->amount, 2) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div>
                            <p class="text-gray-500 dark:text-gray-400">
                                {{ __('payments.fields.payment_date') }}
                            </p>
                            <p class="mt-1 text-gray-900 dark:text-gray-100">
                                {{ $payment->payment_date?->format('Y-m-d') ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500 dark:text-gray-400">
                                {{ __('payments.fields.method') }}
                            </p>
                            <div class="mt-1">
                                <x-badge color="info">
                                    {{ __('payments.methods.' . $methodValue) }}
                                </x-badge>
                            </div>
                        </div>

                        <div>
                            <p class="text-gray-500 dark:text-gray-400">
                                {{ __('payments.fields.reference_number') }}
                            </p>
                            <p class="mt-1 font-mono text-gray-900 dark:text-gray-100 break-all">
                                {{ $payment->reference_number ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500 dark:text-gray-400">
                                {{ __('payments.fields.receiver') }}
                            </p>
                            <p class="mt-1 text-gray-900 dark:text-gray-100">
                                {{ $payment->receiver?->name ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2 pt-2 border-t border-gray-100 dark:border-gray-700">
                        <x-button
                            variant="secondary"
                            size="sm"
                            :href="route('finance.employee.payments.show', $payment)"
                        >
                            <x-icon name="eye" :size="16" />
                            تفاصيل الدفعة
                        </x-button>

                        <x-button
                            variant="success"
                            size="sm"
                            :href="route('finance.employee.payments.receipt', $payment)"
                        >
                            🧾 إصدار الإيصال
                        </x-button>
                    </div>

                </div>
            @endforeach
        </div>

        {{-- عرض الكمبيوتر والتابلت --}}
        <div class="hidden lg:block overflow-x-auto">
            <x-table-wrapper>
                <table class="table w-full">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('payments.fields.amount') }}</th>
                            <th>{{ __('payments.fields.payment_date') }}</th>
                            <th>{{ __('payments.fields.method') }}</th>
                            <th>{{ __('payments.fields.reference_number') }}</th>
                            <th>{{ __('payments.fields.receiver') }}</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($invoice->payments as $payment)
                            @php
                                $methodValue = $payment->method?->value
                                    ?? (string) $payment->method;
                            @endphp

                            <tr>
                                <td>{{ $payment->id }}</td>

                                <td class="font-mono font-semibold">
                                    {{ number_format((float) $payment->amount, 2) }}
                                </td>

                                <td>
                                    {{ $payment->payment_date?->format('Y-m-d') ?? '-' }}
                                </td>

                                <td>
                                    <x-badge color="info">
                                        {{ __('payments.methods.' . $methodValue) }}
                                    </x-badge>
                                </td>

                                <td class="font-mono text-sm">
                                    {{ $payment->reference_number ?? '-' }}
                                </td>

                                <td>
                                    {{ $payment->receiver?->name ?? '-' }}
                                </td>

                                <td>
                                    <div class="flex flex-wrap items-center gap-1">
                                        <x-button
                                            variant="secondary"
                                            size="sm"
                                            :href="route('finance.employee.payments.show', $payment)"
                                            title="تفاصيل الدفعة"
                                        >
                                            <x-icon name="eye" :size="16" />
                                        </x-button>

                                        <x-button
                                            variant="success"
                                            size="sm"
                                            :href="route('finance.employee.payments.receipt', $payment)"
                                            title="إصدار الإيصال"
                                        >
                                            🧾
                                        </x-button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-table-wrapper>
        </div>

    @endif
</x-card>
@endsection
