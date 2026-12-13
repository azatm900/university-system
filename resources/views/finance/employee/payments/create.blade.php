
@extends('layouts.app')

@section('title', __('payments.actions.create'))

@section('content')
<x-page-header
    :title="__('payments.actions.create')"
    :subtitle="__('payments.subtitle')"
/>

{{-- اختيار الطالب --}}
<x-card class="mb-5">
    <div class="mb-4">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            قائمة الطلاب
        </h3>
        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
            ابحث عن الطالب بالرقم الجامعي أو الاسم أو الرقم الوطني، ثم اختره لعرض بياناته المالية.
        </p>
    </div>

    <form
        method="GET"
        action="{{ route('finance.employee.payments.create') }}"
        class="flex flex-col sm:flex-row gap-2 mb-5"
    >
        <input
            type="text"
            name="search"
            value="{{ $search }}"
            class="input w-full flex-1"
            placeholder="الرقم الجامعي أو اسم الطالب أو الرقم الوطني"
        >

        <div class="flex flex-wrap gap-2">
            <x-button type="submit" variant="primary">
                <x-icon name="search" :size="16" />
                بحث
            </x-button>

            @if($search !== '')
                <x-button
                    type="button"
                    variant="secondary"
                    :href="route('finance.employee.payments.create')"
                >
                    إلغاء البحث
                </x-button>
            @endif
        </div>
    </form>

    @if($students->isEmpty())
        <x-empty-state
            icon="👨‍🎓"
            title="لا توجد نتائج"
            :description="$search !== ''
                ? 'لا توجد نتائج مطابقة لعبارة البحث.'
                : 'لا يوجد طلاب مسجلون في النظام حالياً.'"
        />
    @else

        {{-- بطاقات الطلاب للهاتف --}}
        <div class="space-y-3 lg:hidden">
            @foreach($students as $student)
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

                    $financeColor = match ($financeStatus) {
                        'paid' => 'text-green-700 dark:text-green-400',
                        'partial' => 'text-amber-700 dark:text-amber-400',
                        'waived' => 'text-blue-700 dark:text-blue-400',
                        default => 'text-gray-700 dark:text-gray-300',
                    };
                @endphp

                <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-semibold text-gray-900 dark:text-white">
                                {{ $student->full_name ?: ($student->user?->name ?? '-') }}
                            </p>

                            <p class="mt-1 text-sm font-mono text-gray-500 dark:text-gray-400">
                                {{ $student->student_number }}
                            </p>
                        </div>

                        <span class="text-xs font-medium {{ $financeColor }} whitespace-nowrap">
                            {{ $financeLabel }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-4 text-sm">
                        <div>
                            <p class="text-gray-500 dark:text-gray-400">الرقم الوطني</p>
                            <p class="mt-1 font-mono text-gray-900 dark:text-gray-200">
                                {{ $student->national_id ?: '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500 dark:text-gray-400">البرنامج</p>
                            <p class="mt-1 text-gray-900 dark:text-gray-200">
                                {{ $student->program?->name ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-700">
                        <button
                            type="button"
                            class="btn btn-primary w-full select-student-btn"
                            data-student-id="{{ $student->id }}"
                        >
                            اختيار الطالب
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- جدول الطلاب للشاشات الكبيرة --}}
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full text-sm text-right">
                <thead>
                    <tr class="border-b dark:border-gray-700 text-gray-700 dark:text-gray-200">
                        <th class="px-3 py-3 whitespace-nowrap">الرقم الجامعي</th>
                        <th class="px-3 py-3 whitespace-nowrap">اسم الطالب</th>
                        <th class="px-3 py-3 whitespace-nowrap">الرقم الوطني</th>
                        <th class="px-3 py-3 whitespace-nowrap">البرنامج</th>
                        <th class="px-3 py-3 whitespace-nowrap">الحالة المالية</th>
                        <th class="px-3 py-3 whitespace-nowrap">الإجراء</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($students as $student)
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

                            $financeColor = match ($financeStatus) {
                                'paid' => 'text-green-700 dark:text-green-400',
                                'partial' => 'text-amber-700 dark:text-amber-400',
                                'waived' => 'text-blue-700 dark:text-blue-400',
                                default => 'text-gray-700 dark:text-gray-300',
                            };
                        @endphp

                        <tr class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td class="px-3 py-3 font-mono whitespace-nowrap text-gray-900 dark:text-white">
                                {{ $student->student_number }}
                            </td>

                            <td class="px-3 py-3 whitespace-nowrap text-gray-900 dark:text-white">
                                {{ $student->full_name ?: ($student->user?->name ?? '-') }}
                            </td>

                            <td class="px-3 py-3 font-mono whitespace-nowrap text-gray-900 dark:text-white">
                                {{ $student->national_id ?: '-' }}
                            </td>

                            <td class="px-3 py-3 whitespace-nowrap text-gray-900 dark:text-white">
                                {{ $student->program?->name ?? '-' }}
                            </td>

                            <td class="px-3 py-3 whitespace-nowrap">
                                <span class="{{ $financeColor }}">
                                    {{ $financeLabel }}
                                </span>
                            </td>

                            <td class="px-3 py-3 whitespace-nowrap">
                                <button
                                    type="button"
                                    class="btn btn-primary select-student-btn"
                                    data-student-id="{{ $student->id }}"
                                >
                                    اختيار الطالب
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $students->links() }}
        </div>

        <p class="text-xs text-gray-500 dark:text-gray-400 mt-3">
            عدد الطلاب في هذه الصفحة: {{ $students->count() }}
            — إجمالي النتائج: {{ $students->total() }}
        </p>
    @endif
</x-card>

{{-- نموذج تسجيل الدفعة --}}
<form
    method="POST"
    action="{{ route('finance.employee.payments.store') }}"
    enctype="multipart/form-data"
    id="payment_form"
>
    @csrf

    <input
        type="hidden"
        name="student_id"
        id="selected_student_id"
        value="{{ old('student_id') }}"
    >

    <x-card>
        <div class="mb-5">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                بيانات الدفعة
            </h3>

            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                اختر الطالب، وسيعرض النظام رسوم دفعته والمبلغ المتبقي تلقائياً.
            </p>
        </div>

        <div
            id="student_lookup_error"
            class="hidden rounded-lg border border-red-200 bg-red-50 dark:bg-red-900/20 dark:border-red-800 text-red-700 dark:text-red-300 text-sm p-3 mb-4"
            role="alert"
        ></div>

        {{-- بيانات الطالب المحدد --}}
        <div id="student_card" class="hidden mb-5">
            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 p-4">

                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <h4 class="font-semibold text-gray-900 dark:text-white">
                        بيانات الطالب المحدد
                    </h4>

                    <span
                        id="sc_finance_badge"
                        class="text-sm px-3 py-1 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white"
                    ></span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">الرقم الجامعي</p>
                        <p id="sc_number" class="font-mono font-semibold text-gray-900 dark:text-white mt-1"></p>
                    </div>

                    <div>
                        <p class="text-gray-500 dark:text-gray-400">اسم الطالب</p>
                        <p id="sc_name" class="font-semibold text-gray-900 dark:text-white mt-1"></p>
                    </div>

                    <div>
                        <p class="text-gray-500 dark:text-gray-400">الرقم الوطني</p>
                        <p id="sc_national_id" class="font-mono text-gray-900 dark:text-white mt-1"></p>
                    </div>

                    <div>
                        <p class="text-gray-500 dark:text-gray-400">البرنامج الأكاديمي</p>
                        <p id="sc_program" class="text-gray-900 dark:text-white mt-1"></p>
                    </div>

                    <div>
                        <p class="text-gray-500 dark:text-gray-400">الدفعة الدراسية</p>
                        <p id="sc_batch" class="text-gray-900 dark:text-white mt-1"></p>
                    </div>

                    <div>
                        <p class="text-gray-500 dark:text-gray-400">لائحة الرسوم المعتمدة</p>
                        <p id="sc_fee_schedule" class="text-gray-900 dark:text-white mt-1"></p>
                    </div>

                    <div>
                        <p class="text-gray-500 dark:text-gray-400">تاريخ الاستحقاق</p>
                        <p id="sc_due_date" class="font-mono text-gray-900 dark:text-white mt-1"></p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ملخص الوضع المالي --}}
        <div id="financial_summary" class="hidden mb-6">
            <h4 class="font-semibold text-gray-900 dark:text-white mb-4">
                الملخص المالي للطالب
            </h4>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        إجمالي الرسوم المعتمدة
                    </p>

                    <strong
                        id="sc_total_fees"
                        class="block mt-2 text-xl font-mono text-gray-900 dark:text-white"
                    >0.00</strong>
                </div>

                <div class="rounded-xl border border-green-200 dark:border-green-800 bg-green-50 dark:bg-green-900/10 p-4">
                    <p class="text-sm text-green-700 dark:text-green-400">
                        إجمالي المبلغ المدفوع
                    </p>

                    <strong
                        id="sc_paid_amount"
                        class="block mt-2 text-xl font-mono text-green-700 dark:text-green-400"
                    >0.00</strong>
                </div>

                <div class="rounded-xl border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-900/10 p-4">
                    <p class="text-sm text-red-700 dark:text-red-400">
                        المبلغ المتبقي
                    </p>

                    <strong
                        id="sc_remaining"
                        class="block mt-2 text-xl font-mono text-red-700 dark:text-red-400"
                    >0.00</strong>
                </div>

            </div>

            <p
                id="fee_schedule_note"
                class="text-xs text-gray-500 dark:text-gray-400 mt-3"
            ></p>
        </div>

        {{-- تفاصيل الدفع --}}
        <div class="border-t border-gray-100 dark:border-gray-700 pt-5">
            <h4 class="font-semibold text-gray-900 dark:text-white mb-4">
                تفاصيل التحصيل
            </h4>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label for="amount" class="block text-sm font-medium mb-2 text-gray-800 dark:text-gray-200">
                        {{ __('payments.fields.amount') }}
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        min="0.01"
                        name="amount"
                        id="amount"
                        value="{{ old('amount') }}"
                        class="input w-full"
                        required
                        disabled
                    >

                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        يمكنك تسجيل دفعة كاملة أو جزئية، بشرط ألا تتجاوز المبلغ المتبقي.
                    </p>

                    @error('amount')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="payment_date" class="block text-sm font-medium mb-2 text-gray-800 dark:text-gray-200">
                        {{ __('payments.fields.payment_date') }}
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="date"
                        name="payment_date"
                        id="payment_date"
                        value="{{ old('payment_date', now()->toDateString()) }}"
                        class="input w-full"
                        required
                    >

                    @error('payment_date')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="method" class="block text-sm font-medium mb-2 text-gray-800 dark:text-gray-200">
                        {{ __('payments.fields.method') }}
                        <span class="text-red-600">*</span>
                    </label>

                    <select name="method" id="method" class="input w-full" required>
                        @foreach(\App\Enums\PaymentMethod::cases() as $case)
                            <option
                                value="{{ $case->value }}"
                                @selected(old('method', 'cash') === $case->value)
                            >
                                {{ __('payments.methods.' . $case->value) }}
                            </option>
                        @endforeach
                    </select>

                    @error('method')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="reference_number" class="block text-sm font-medium mb-2 text-gray-800 dark:text-gray-200">
                        {{ __('payments.fields.reference_number') }}
                    </label>

                    <input
                        type="text"
                        name="reference_number"
                        id="reference_number"
                        value="{{ old('reference_number') }}"
                        class="input w-full"
                        maxlength="50"
                    >

                    @error('reference_number')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="receipt_image" class="block text-sm font-medium mb-2 text-gray-800 dark:text-gray-200">
                        صورة إيصال الدفع
                    </label>

                    <input
                        type="file"
                        name="receipt_image"
                        id="receipt_image"
                        class="input w-full"
                        accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                    >

                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        الصيغ المقبولة: JPG وJPEG وPNG.
                    </p>

                    @error('receipt_image')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="notes" class="block text-sm font-medium mb-2 text-gray-800 dark:text-gray-200">
                        {{ __('payments.fields.notes') }}
                    </label>

                    <textarea
                        name="notes"
                        id="notes"
                        class="input w-full"
                        rows="3"
                    >{{ old('notes') }}</textarea>

                    @error('notes')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        <x-slot name="footer">
            <div class="flex flex-wrap gap-2">
                <x-button
                    type="submit"
                    variant="primary"
                    id="save_payment_btn"
                    disabled
                >
                    <x-icon name="check" :size="16" />
                    {{ __('payments.actions.save') }}
                </x-button>

                <x-button
                    variant="secondary"
                    :href="route('finance.employee.payments.index')"
                >
                    {{ __('payments.actions.cancel') }}
                </x-button>
            </div>
        </x-slot>
    </x-card>
</form>

@push('scripts')
<script>
(function () {
    const lookupUrl = @json(route('finance.employee.students.lookup'));

    const errorBox = document.getElementById('student_lookup_error');
    const studentCard = document.getElementById('student_card');
    const financialSummary = document.getElementById('financial_summary');
    const amountInput = document.getElementById('amount');
    const saveButton = document.getElementById('save_payment_btn');
    const selectedStudentInput = document.getElementById('selected_student_id');

    const oldStudentId = @json(old('student_id'));
    const oldAmount = @json(old('amount'));

    let selectedStudentId = null;
    let currentRemaining = 0;
    let requestNumber = 0;

    function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('hidden');
    }

    function clearError() {
        errorBox.textContent = '';
        errorBox.classList.add('hidden');
    }

    function formatMoney(value) {
        return Number(value || 0).toFixed(2);
    }

    function setText(id, value) {
        document.getElementById(id).textContent =
            value === null || value === undefined || value === ''
                ? '-'
                : value;
    }

    function resetStudentData() {
        studentCard.classList.add('hidden');
        financialSummary.classList.add('hidden');

        amountInput.value = '';
        amountInput.removeAttribute('max');
        amountInput.disabled = true;

        saveButton.disabled = true;

        currentRemaining = 0;
    }

    function updatePaymentAvailability(student) {
        currentRemaining = Number(student.remaining || 0);

        const hasApprovedSchedule =
            Number(student.total_fees || 0) > 0 &&
            Boolean(student.fee_schedule);

        if (!hasApprovedSchedule) {
            amountInput.disabled = true;
            saveButton.disabled = true;

            showError(
                'لا توجد لائحة رسوم معتمدة وسارية لهذه الدفعة، لذلك لا يمكن تسجيل التحصيل حالياً.'
            );

            return;
        }

        if (currentRemaining <= 0) {
            amountInput.disabled = true;
            amountInput.value = '';
            amountInput.removeAttribute('max');
            saveButton.disabled = true;

            showError('لا يوجد مبلغ مستحق للتحصيل من هذا الطالب.');

            return;
        }

        amountInput.disabled = false;
        amountInput.max = currentRemaining.toFixed(2);

        if (oldAmount !== null && oldAmount !== '') {
            amountInput.value = oldAmount;
        } else {
            amountInput.value = currentRemaining.toFixed(2);
        }

        saveButton.disabled = false;
    }

    function displayStudent(student) {
        setText('sc_number', student.student_number);
        setText('sc_name', student.full_name);
        setText('sc_national_id', student.national_id);
        setText('sc_program', student.program);
        setText('sc_batch', student.batch);
        setText('sc_fee_schedule', student.fee_schedule
            ? student.fee_schedule + (
                student.fee_schedule_version
                    ? ' - الإصدار ' + student.fee_schedule_version
                    : ''
            )
            : '-'
        );
        setText('sc_due_date', student.due_date);

        setText(
            'sc_finance_badge',
            student.finance_status_label || student.finance_status
        );

        setText('sc_total_fees', formatMoney(student.total_fees));
        setText('sc_paid_amount', formatMoney(student.paid_amount));
        setText('sc_remaining', formatMoney(student.remaining));

        document.getElementById('fee_schedule_note').textContent =
            student.fee_schedule
                ? 'تم احتساب الرسوم من لائحة الدفعة المعتمدة.'
                : 'لا توجد لائحة رسوم معتمدة وسارية مرتبطة بهذه الدفعة.';

        studentCard.classList.remove('hidden');
        financialSummary.classList.remove('hidden');

        updatePaymentAvailability(student);
    }

    async function selectStudent(studentId, button = null) {
        clearError();
        resetStudentData();

        const thisRequest = ++requestNumber;

        document.querySelectorAll('.select-student-btn').forEach(function (item) {
            item.disabled = false;
            item.textContent = 'اختيار الطالب';
        });

        if (button) {
            button.disabled = true;
            button.textContent = 'جارٍ التحميل...';
        }

        selectedStudentId = studentId;
        selectedStudentInput.value = studentId;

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

            if (thisRequest !== requestNumber) {
                return;
            }

            if (!response.ok || !data.found) {
                throw new Error(
                    data.message || 'تعذر العثور على بيانات الطالب.'
                );
            }

            if (!data.student) {
                throw new Error('لم يتم إرجاع بيانات الطالب من النظام.');
            }

            displayStudent(data.student);

            if (button) {
                button.textContent = 'تم الاختيار';
            }

            studentCard.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });

        } catch (error) {
            if (thisRequest !== requestNumber) {
                return;
            }

            selectedStudentId = null;
            selectedStudentInput.value = '';

            resetStudentData();

            showError(
                error.message || 'حدث خطأ أثناء الاتصال بالخادم.'
            );

            if (button) {
                button.disabled = false;
                button.textContent = 'اختيار الطالب';
            }
        }
    }

    document.querySelectorAll('.select-student-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            selectStudent(this.dataset.studentId, this);
        });
    });

    document.getElementById('payment_form').addEventListener('submit', function (event) {
        clearError();

        if (!selectedStudentId || !selectedStudentInput.value) {
            event.preventDefault();

            showError('يرجى اختيار الطالب أولاً.');

            return;
        }

        const amount = Number(amountInput.value);

        if (
            !Number.isFinite(amount) ||
            amount <= 0 ||
            amount > currentRemaining + 0.001
        ) {
            event.preventDefault();

            showError(
                'يرجى إدخال مبلغ صحيح لا يتجاوز المبلغ المتبقي على الطالب.'
            );

            return;
        }

        if (amountInput.disabled) {
            event.preventDefault();

            showError('لا يمكن تسجيل دفعة لهذا الطالب حالياً.');

            return;
        }

        saveButton.disabled = true;
        saveButton.textContent = 'جارٍ حفظ الدفعة...';
    });

    // استعادة بيانات الطالب عند الرجوع بعد أخطاء التحقق.
    if (oldStudentId) {
        selectStudent(oldStudentId);
    }
})();
</script>
@endpush
@endsection
