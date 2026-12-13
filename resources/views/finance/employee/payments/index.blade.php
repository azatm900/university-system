
@extends('layouts.app')

@section('title', __('payments.title'))

@section('content')
<x-page-header :title="__('payments.title')" :subtitle="__('payments.subtitle')">
    <div class="flex flex-wrap items-center gap-2">
        <x-button variant="secondary" :href="route('finance.employee.invoices.index')">
            <x-icon name="file-text" :size="16" />
            عرض الفواتير
        </x-button>

        <x-button variant="primary" :href="route('finance.employee.payments.create')">
            <x-icon name="plus" :size="16" />
            {{ __('payments.actions.create') }}
        </x-button>
    </div>
</x-page-header>

{{-- البحث والفلاتر --}}
<x-card class="mb-5">
    <form
        method="GET"
        action="{{ route('finance.employee.payments.index') }}"
        class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4"
    >
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                {{ __('payments.filters.search') }}
            </label>
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                class="input w-full"
                placeholder="{{ __('payments.filters.search_placeholder') }}"
            >
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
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
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                {{ __('payments.fields.method') }}
            </label>
            <select name="method" class="input w-full">
                <option value="">{{ __('payments.filters.all') }}</option>
                @foreach(\App\Enums\PaymentMethod::cases() as $case)
                    <option
                        value="{{ $case->value }}"
                        @selected(request('method') === $case->value)
                    >
                        {{ __('payments.methods.' . $case->value) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                {{ __('payments.fields.invoice') }}
            </label>
            <select name="invoice_id" class="input w-full">
                <option value="">{{ __('payments.filters.all') }}</option>
                @foreach($invoices as $inv)
                    <option
                        value="{{ $inv->id }}"
                        @selected(request('invoice_id') == $inv->id)
                    >
                        {{ $inv->invoice_number }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2 xl:col-span-4 flex flex-wrap gap-2 pt-1">
            <x-button type="submit" variant="primary" size="sm">
                <x-icon name="search" :size="16" />
                {{ __('payments.filters.search') }}
            </x-button>

            <x-button
                variant="secondary"
                size="sm"
                :href="route('finance.employee.payments.index')"
            >
                {{ __('payments.actions.cancel') }}
            </x-button>
        </div>
    </form>
</x-card>

{{-- سجل الدفعات --}}
<x-card>
    @if($payments->isEmpty())
        <x-empty-state
            icon="💳"
            :title="__('payments.empty.title')"
            :description="__('payments.empty.description')"
        />
    @else

        {{-- بطاقات الهاتف --}}
        <div class="space-y-3 lg:hidden">
            @foreach($payments as $payment)
                @php
                    $methodValue = $payment->method?->value
                        ?? (string) $payment->method;
                @endphp

                <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4 space-y-3">

                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                رقم الفاتورة
                            </p>
                            <p class="font-semibold font-mono text-gray-900 dark:text-gray-100 break-all">
                                {{ $payment->invoice?->invoice_number ?? '-' }}
                            </p>
                        </div>

                        <div class="text-left shrink-0">
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                قيمة الدفعة
                            </p>
                            <p class="text-lg font-bold font-mono text-green-600">
                                {{ number_format((float) $payment->amount, 2) }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div class="col-span-2">
                            <p class="text-gray-500 dark:text-gray-400">
                                {{ __('payments.fields.student') }}
                            </p>
                            <p class="mt-1 font-medium text-gray-900 dark:text-gray-100">
                                {{ $payment->invoice?->student?->user?->name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500 dark:text-gray-400">
                                رقم النظام
                            </p>
                            <p class="mt-1 font-mono text-gray-900 dark:text-gray-100">
                                {{ $payment->invoice?->student?->student_number ?? '-' }}
                            </p>
                        </div>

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
                                {{ __('payments.fields.receiver') }}
                            </p>
                            <p class="mt-1 text-gray-900 dark:text-gray-100">
                                {{ $payment->receiver?->name ?? '-' }}
                            </p>
                        </div>

                        <div class="col-span-2">
                            <p class="text-gray-500 dark:text-gray-400">
                                {{ __('payments.fields.reference_number') }}
                            </p>
                            <p class="mt-1 font-mono text-gray-900 dark:text-gray-100 break-all">
                                {{ $payment->reference_number ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2 pt-3 border-t border-gray-100 dark:border-gray-700">
                        <x-button
                            variant="secondary"
                            size="sm"
                            :href="route('finance.employee.payments.show', $payment)"
                        >
                            <x-icon name="eye" :size="16" />
                            {{ __('payments.actions.view') }}
                        </x-button>

                        <x-button
                            variant="success"
                            size="sm"
                            :href="route('finance.employee.payments.receipt', $payment)"
                        >
                            🧾
                            {{ __('payments.actions.receipt') ?? 'إيصال' }}
                        </x-button>
                    </div>

                </div>
            @endforeach
        </div>

        {{-- جدول الشاشات الكبيرة --}}
        <div class="hidden lg:block overflow-x-auto">
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('payments.fields.invoice') }}</th>
                        <th>رقم النظام</th>
                        <th>{{ __('payments.fields.student') }}</th>
                        <th>{{ __('payments.fields.amount') }}</th>
                        <th>{{ __('payments.fields.payment_date') }}</th>
                        <th>{{ __('payments.fields.method') }}</th>
                        <th>{{ __('payments.fields.reference_number') }}</th>
                        <th>{{ __('payments.fields.receiver') }}</th>
                        <th>{{ __('payments.actions.view') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($payments as $payment)
                        @php
                            $methodValue = $payment->method?->value
                                ?? (string) $payment->method;
                        @endphp

                        <tr>
                            <td>{{ $payment->id }}</td>

                            <td class="font-mono text-sm">
                                {{ $payment->invoice?->invoice_number ?? '-' }}
                            </td>

                            <td class="font-mono text-sm">
                                {{ $payment->invoice?->student?->student_number ?? '-' }}
                            </td>

                            <td>
                                {{ $payment->invoice?->student?->user?->name ?? '-' }}
                            </td>

                            <td class="font-mono font-semibold text-green-600">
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
                                <div class="flex items-center gap-1">
                                    <x-button
                                        variant="secondary"
                                        size="sm"
                                        :href="route('finance.employee.payments.show', $payment)"
                                    >
                                        <x-icon name="eye" :size="16" />
                                    </x-button>

                                    <x-button
                                        variant="success"
                                        size="sm"
                                        :href="route('finance.employee.payments.receipt', $payment)"
                                        title="{{ __('payments.actions.receipt') ?? 'إيصال' }}"
                                    >
                                        🧾
                                    </x-button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
            {{ $payments->links() }}
        </div>

    @endif
</x-card>
@endsection
