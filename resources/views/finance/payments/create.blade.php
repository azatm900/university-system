@extends('layouts.app')

@section('title', __('payments.actions.create'))

@section('content')
<x-page-header :title="__('payments.actions.create')" :subtitle="__('payments.subtitle')" />

{{-- Students list and search --}}
<x-card class="mb-6">
    <div class="flex flex-col gap-4">
        <div>
            <h3 class="text-lg font-semibold">قائمة الطلاب</h3>
            <p class="text-sm text-gray-500 mt-1">
                ابحث عن الطالب بالرقم الجامعي أو الاسم أو الرقم الوطني، ثم اختره لإكمال إجراءات الدفع.
            </p>
        </div>

        <form method="GET" action="{{ route('finance.payments.create') }}"
              class="flex flex-col sm:flex-row gap-2">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                class="input flex-1"
                placeholder="الرقم الجامعي أو اسم الطالب أو الرقم الوطني"
            >

            <x-button type="submit" variant="primary">
                <x-icon name="search" :size="16" />
                بحث
            </x-button>

            @if($search !== '')
                <x-button
                    type="button"
                    variant="secondary"
                    :href="route('finance.payments.create')">
                    إلغاء البحث
                </x-button>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-right">
                <thead>
                    <tr class="border-b dark:border-gray-700 text-gray-500">
                        <th class="px-3 py-3 whitespace-nowrap">الرقم الجامعي</th>
                        <th class="px-3 py-3 whitespace-nowrap">اسم الطالب</th>
                        <th class="px-3 py-3 whitespace-nowrap">الرقم الوطني</th>
                        <th class="px-3 py-3 whitespace-nowrap">البرنامج</th>
                        <th class="px-3 py-3 whitespace-nowrap">الحالة المالية</th>
                        <th class="px-3 py-3 whitespace-nowrap">الإجراء</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $student)
                        @php
                            $financeStatus = $student->finance_status instanceof \BackedEnum
                                ? $student->finance_status->value
                                : $student->finance_status;

                            $financeLabel = match ($financeStatus) {
                                'paid' => 'مدفوع',
                                'partial' => 'مدفوع جزئياً',
                                'waived' => 'معفى',
                                default => 'معلق',
                            };
                        @endphp

                        <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td class="px-3 py-3 font-mono whitespace-nowrap">
                                {{ $student->student_number }}
                            </td>

                            <td class="px-3 py-3 whitespace-nowrap">
                                {{ $student->full_name ?: ($student->user?->name ?? '-') }}
                            </td>

                            <td class="px-3 py-3 font-mono whitespace-nowrap">
                                {{ $student->national_id ?: '-' }}
                            </td>

                            <td class="px-3 py-3 whitespace-nowrap">
                                {{ $student->program?->name ?? '-' }}
                            </td>

                            <td class="px-3 py-3 whitespace-nowrap">
                                @if($financeStatus === 'paid')
                                    <span class="text-green-600">{{ $financeLabel }}</span>
                                @elseif($financeStatus === 'partial')
                                    <span class="text-amber-600">{{ $financeLabel }}</span>
                                @elseif($financeStatus === 'waived')
                                    <span class="text-blue-600">{{ $financeLabel }}</span>
                                @else
                                    <span class="text-gray-500">{{ $financeLabel }}</span>
                                @endif
                            </td>

                            <td class="px-3 py-3 whitespace-nowrap">
                                <button
                                    type="button"
                                    class="btn btn-primary select-student-btn"
                                    data-student-id="{{ $student->id }}">
                                    اختيار الطالب
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-8 text-center text-gray-500">
                                @if($search !== '')
                                    لا توجد نتائج مطابقة لعبارة البحث.
                                @else
                                    لا يوجد طلاب مسجلون في النظام حالياً.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $students->links() }}
        </div>

        <p class="text-xs text-gray-500">
            عدد الطلاب في هذه الصفحة: {{ $students->count() }}
            — إجمالي النتائج: {{ $students->total() }}
        </p>
    </div>
</x-card>

{{-- Payment form --}}
<form method="POST"
      action="{{ route('finance.payments.store') }}"
      enctype="multipart/form-data"
      id="payment_form">
    @csrf

    <x-card>
        <div class="mb-4">
            <h3 class="text-lg font-semibold">بيانات الدفعة</h3>
            <p class="text-sm text-gray-500 mt-1">
                اختر الطالب من القائمة أعلاه أولاً لعرض الفواتير المستحقة.
            </p>
        </div>

        <div id="student_lookup_error"
             class="hidden text-red-500 text-sm mb-4"
             role="alert"></div>

        <div id="student_card" class="hidden mb-5">
            <div class="border rounded-lg p-4 bg-gray-50 dark:bg-gray-800">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h4 class="font-semibold">بيانات الطالب المحدد</h4>
                    <span id="sc_finance_badge"
                          class="text-sm px-2 py-1 rounded bg-gray-200 dark:bg-gray-700"></span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
                    <div>
                        <span class="text-gray-500">الرقم الجامعي:</span>
                        <div id="sc_number" class="font-mono font-semibold"></div>
                    </div>

                    <div>
                        <span class="text-gray-500">اسم الطالب:</span>
                        <div id="sc_name" class="font-semibold"></div>
                    </div>

                    <div>
                        <span class="text-gray-500">الرقم الوطني:</span>
                        <div id="sc_national_id" class="font-mono"></div>
                    </div>

                    <div>
                        <span class="text-gray-500">البرنامج:</span>
                        <div id="sc_program"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label for="invoice_select" class="block text-sm mb-1">
                    {{ __('payments.fields.invoice') }}
                    <span class="text-red-500">*</span>
                </label>

                <select name="invoice_id"
                        id="invoice_select"
                        class="input"
                        required
                        disabled>
                    <option value="">— اختر الطالب أولاً —</option>
                </select>

                @error('invoice_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div id="invoice_summary"
                 class="md:col-span-2 hidden border rounded-lg p-3 text-sm bg-gray-50 dark:bg-gray-800">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <span class="text-gray-500">إجمالي الفاتورة:</span>
                        <strong id="invoice_total" class="block"></strong>
                    </div>
                    <div>
                        <span class="text-gray-500">المبلغ المدفوع:</span>
                        <strong id="invoice_paid" class="block"></strong>
                    </div>
                    <div>
                        <span class="text-gray-500">المبلغ المتبقي:</span>
                        <strong id="invoice_remaining" class="block"></strong>
                    </div>
                </div>
            </div>

            <div>
                <label for="amount" class="block text-sm mb-1">
                    {{ __('payments.fields.amount') }}
                    <span class="text-red-500">*</span>
                </label>

                <input type="number"
                       step="0.01"
                       min="0.01"
                       name="amount"
                       id="amount"
                       value="{{ old('amount') }}"
                       class="input"
                       required
                       disabled>

                @error('amount')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="payment_date" class="block text-sm mb-1">
                    {{ __('payments.fields.payment_date') }}
                    <span class="text-red-500">*</span>
                </label>

                <input type="date"
                       name="payment_date"
                       id="payment_date"
                       value="{{ old('payment_date', now()->toDateString()) }}"
                       class="input"
                       required>

                @error('payment_date')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="method" class="block text-sm mb-1">
                    {{ __('payments.fields.method') }}
                    <span class="text-red-500">*</span>
                </label>

                <select name="method" id="method" class="input" required>
                    @foreach(\App\Enums\PaymentMethod::cases() as $case)
                        <option value="{{ $case->value }}"
                            @selected(old('method', 'cash') === $case->value)>
                            {{ __('payments.methods.' . $case->value) }}
                        </option>
                    @endforeach
                </select>

                @error('method')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="reference_number" class="block text-sm mb-1">
                    {{ __('payments.fields.reference_number') }}
                </label>

                <input type="text"
                       name="reference_number"
                       id="reference_number"
                       value="{{ old('reference_number') }}"
                       class="input"
                       maxlength="50">

                @error('reference_number')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="receipt_image" class="block text-sm mb-1">
                    صورة إيصال الدفع
                </label>

                <input type="file"
                       name="receipt_image"
                       id="receipt_image"
                       class="input"
                       accept=".jpg,.jpeg,.png,image/jpeg,image/png">

                @error('receipt_image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="notes" class="block text-sm mb-1">
                    {{ __('payments.fields.notes') }}
                </label>

                <textarea name="notes"
                          id="notes"
                          class="input"
                          rows="3">{{ old('notes') }}</textarea>

                @error('notes')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <x-slot name="footer">
            <div class="flex flex-wrap gap-2">
                <x-button type="submit"
                          variant="primary"
                          id="save_payment_btn"
                          disabled>
                    {{ __('payments.actions.save') }}
                </x-button>

                <x-button variant="secondary"
                          :href="route('finance.payments.index')">
                    {{ __('payments.actions.cancel') }}
                </x-button>
            </div>
        </x-slot>
    </x-card>
</form>

@push('scripts')
<script>
(function () {
    const lookupUrl = @json(route('finance.students.lookup'));

    const errorBox = document.getElementById('student_lookup_error');
    const studentCard = document.getElementById('student_card');
    const invoiceSelect = document.getElementById('invoice_select');
    const invoiceSummary = document.getElementById('invoice_summary');
    const amountInput = document.getElementById('amount');
    const saveButton = document.getElementById('save_payment_btn');

    let selectedStudentId = null;
    let invoices = [];

    function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('hidden');
    }

    function clearError() {
        errorBox.textContent = '';
        errorBox.classList.add('hidden');
    }

    function resetPaymentFields() {
        invoiceSelect.innerHTML = '<option value="">— اختر الفاتورة —</option>';
        invoiceSelect.disabled = true;

        invoiceSummary.classList.add('hidden');

        amountInput.value = '';
        amountInput.removeAttribute('max');
        amountInput.disabled = true;

        saveButton.disabled = true;
    }

    function formatMoney(value) {
        return Number(value || 0).toFixed(2);
    }

    function loadInvoices(data) {
        invoices = data || [];

        invoiceSelect.innerHTML = '<option value="">— اختر الفاتورة —</option>';

        if (invoices.length === 0) {
            invoiceSelect.innerHTML =
                '<option value="">لا توجد فواتير مستحقة لهذا الطالب</option>';

            invoiceSelect.disabled = true;
            return;
        }

        invoices.forEach(function (invoice) {
            const option = document.createElement('option');

            option.value = invoice.id;
            option.textContent =
                `${invoice.invoice_number} — المتبقي: ${formatMoney(invoice.remaining)}`;

            invoiceSelect.appendChild(option);
        });

        invoiceSelect.disabled = false;
    }

    function selectInvoice(invoiceId) {
        const invoice = invoices.find(function (item) {
            return String(item.id) === String(invoiceId);
        });

        if (!invoice) {
            invoiceSummary.classList.add('hidden');
            amountInput.value = '';
            amountInput.disabled = true;
            amountInput.removeAttribute('max');
            saveButton.disabled = true;
            return;
        }

        invoiceSummary.classList.remove('hidden');

        document.getElementById('invoice_total').textContent =
            formatMoney(invoice.total);

        document.getElementById('invoice_paid').textContent =
            formatMoney(invoice.paid_amount);

        document.getElementById('invoice_remaining').textContent =
            formatMoney(invoice.remaining);

        amountInput.disabled = false;
        amountInput.max = Number(invoice.remaining).toFixed(2);
        amountInput.value = Number(invoice.remaining).toFixed(2);

        saveButton.disabled = false;
    }

    async function selectStudent(studentId, button) {
        clearError();
        resetPaymentFields();

        document.querySelectorAll('.select-student-btn').forEach(function (item) {
            item.disabled = false;
            item.textContent = 'اختيار الطالب';
        });

        button.disabled = true;
        button.textContent = 'جارٍ التحميل...';

        selectedStudentId = studentId;

        try {
            const url = new URL(lookupUrl, window.location.origin);
            url.searchParams.set('student_id', studentId);

            const response = await fetch(url.toString(), {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (!response.ok || !data.found) {
                throw new Error(data.message || 'تعذر العثور على بيانات الطالب.');
            }

            const student = data.student;

            document.getElementById('sc_number').textContent =
                student.student_number || '-';

            document.getElementById('sc_name').textContent =
                student.full_name || '-';

            document.getElementById('sc_national_id').textContent =
                student.national_id || '-';

            document.getElementById('sc_program').textContent =
                student.program || '-';

            document.getElementById('sc_finance_badge').textContent =
                student.finance_status_label || student.finance_status || '-';

            studentCard.classList.remove('hidden');

            loadInvoices(data.due_invoices || []);

            studentCard.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });

            button.textContent = 'تم الاختيار';
        } catch (error) {
            selectedStudentId = null;
            studentCard.classList.add('hidden');
            showError(error.message || 'حدث خطأ أثناء الاتصال بالخادم.');

            button.disabled = false;
            button.textContent = 'اختيار الطالب';
        }
    }

    document.querySelectorAll('.select-student-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            selectStudent(this.dataset.studentId, this);
        });
    });

    invoiceSelect.addEventListener('change', function () {
        selectInvoice(this.value);
    });

    document.getElementById('payment_form').addEventListener('submit', function (event) {
        if (!selectedStudentId || !invoiceSelect.value) {
            event.preventDefault();
            showError('يرجى اختيار الطالب ثم اختيار الفاتورة قبل تسجيل الدفعة.');
            return;
        }

        const selectedInvoice = invoices.find(function (item) {
            return String(item.id) === String(invoiceSelect.value);
        });

        if (!selectedInvoice) {
            event.preventDefault();
            showError('الفاتورة المحددة غير متاحة. يرجى اختيار فاتورة مرة أخرى.');
            return;
        }

        const amount = Number(amountInput.value);

        if (!Number.isFinite(amount) || amount <= 0 ||
            amount > Number(selectedInvoice.remaining) + 0.001) {
            event.preventDefault();
            showError('يرجى إدخال مبلغ صحيح لا يتجاوز المبلغ المتبقي في الفاتورة.');
        }
    });
})();
</script>
@endpush
@endsection
