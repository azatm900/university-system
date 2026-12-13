
@extends('layouts.app')

@section('title', __('payments.singular') . ' #' . $payment->id)

@section('content')
@php
    $methodValue = $payment->method?->value ?? (string) $payment->method;

    $paymentDate = $payment->payment_date
        ? \Illuminate\Support\Carbon::parse($payment->payment_date)->format('Y-m-d')
        : '-';

    $student = $payment->invoice?->student;
@endphp

<x-page-header
    :title="__('payments.singular') . ' #' . $payment->id"
    :subtitle="$payment->invoice?->invoice_number"
>
    <div class="flex flex-wrap gap-2">
        <x-button
            variant="primary"
            :href="route('finance.employee.payments.receipt', $payment)"
        >
            <x-icon name="printer" :size="16" />
            إصدار الإيصال
        </x-button>

        <x-button
            variant="secondary"
            :href="route('finance.employee.payments.index')"
        >
            {{ __('payments.actions.back') }}
        </x-button>
    </div>
</x-page-header>

{{-- قيمة التحصيل --}}
<div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 mb-5">
    <p class="text-sm text-gray-500 dark:text-gray-400">
        {{ __('payments.fields.amount') }}
    </p>

    <div class="flex flex-wrap items-center justify-between gap-3 mt-2">
        <p class="text-3xl font-bold font-mono text-green-600">
            {{ number_format((float) $payment->amount, 2) }}
        </p>

        <x-badge color="success">
            {{ __('payments.methods.' . $methodValue) }}
        </x-badge>
    </div>

    <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
        <div>
            <p class="text-gray-500 dark:text-gray-400">
                {{ __('payments.fields.payment_date') }}
            </p>
            <p class="font-medium text-gray-900 dark:text-gray-100 mt-1">
                {{ $paymentDate }}
            </p>
        </div>

        <div>
            <p class="text-gray-500 dark:text-gray-400">
                رقم عملية التحصيل
            </p>
            <p class="font-mono font-medium text-gray-900 dark:text-gray-100 mt-1">
                #{{ $payment->id }}
            </p>
        </div>
    </div>
</div>

{{-- بيانات الفاتورة والطالب --}}
<x-card :title="'بيانات الفاتورة والطالب'" class="mb-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ __('payments.fields.invoice') }}
            </p>
            <p class="font-semibold font-mono text-gray-900 dark:text-gray-100 mt-1">
                {{ $payment->invoice?->invoice_number ?? '-' }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ __('payments.fields.student') }}
            </p>
            <p class="font-semibold text-gray-900 dark:text-gray-100 mt-1">
                {{ $student?->full_name ?: ($student?->user?->name ?? '-') }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                الرقم الجامعي
            </p>
            <p class="font-mono font-medium text-gray-900 dark:text-gray-100 mt-1">
                {{ $student?->student_number ?? '-' }}
            </p>
        </div>

    </div>
</x-card>

{{-- بيانات التحصيل --}}
<x-card :title="'تفاصيل التحصيل'" class="mb-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ __('payments.fields.method') }}
            </p>
            <div class="mt-2">
                <x-badge color="info">
                    {{ __('payments.methods.' . $methodValue) }}
                </x-badge>
            </div>
        </div>

        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ __('payments.fields.reference_number') }}
            </p>
            <p class="font-medium font-mono text-gray-900 dark:text-gray-100 mt-1 break-all">
                {{ $payment->reference_number ?? '-' }}
            </p>
        </div>

        <div class="sm:col-span-2">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ __('payments.fields.receiver') }}
            </p>
            <p class="font-medium text-gray-900 dark:text-gray-100 mt-1">
                {{ $payment->receiver?->name ?? '-' }}
            </p>
        </div>

    </div>
</x-card>

{{-- الملاحظات --}}
<x-card :title="__('payments.fields.notes')">
    <div class="rounded-lg bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700 p-4">
        <p class="text-sm leading-7 whitespace-pre-line break-words text-gray-800 dark:text-gray-200">{{ $payment->notes ?: 'لا توجد ملاحظات مسجلة.' }}</p>
    </div>
</x-card>

{{-- الإجراءات --}}
<div class="flex flex-wrap gap-2 mt-5">
    <x-button
        variant="primary"
        :href="route('finance.employee.payments.receipt', $payment)"
    >
        <x-icon name="printer" :size="16" />
        إصدار الإيصال
    </x-button>

    <x-button
        variant="secondary"
        :href="route('finance.employee.payments.index')"
    >
        {{ __('payments.actions.back') }}
    </x-button>
</div>
@endsection
