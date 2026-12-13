
@extends('layouts.app')

@section('title', 'الدفعات الدراسية')

@section('content')
<div class="space-y-6">

    <x-page-header
        title="الدفعات الدراسية"
        subtitle="إدارة دفعات البرامج الأكاديمية وسنوات القبول"
    >
        <x-slot:actions>
            <x-button href="{{ route('registrar.batches.create') }}">
                <x-icon name="plus" class="h-4 w-4" />
                إضافة دفعة جديدة
            </x-button>
        </x-slot:actions>
    </x-page-header>

    @php
        $totalBatches = $batches->total();
        $activeBatches = $batches->getCollection()->where('is_active', true)->count();
        $inactiveBatches = $batches->getCollection()->where('is_active', false)->count();
        $totalStudents = $batches->getCollection()->sum('students_count');
    @endphp

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card
            label="إجمالي الدفعات"
            :value="$totalBatches"
            icon-name="layers"
        />
        <x-stat-card
            label="الدفعات النشطة في الصفحة"
            :value="$activeBatches"
            icon-name="check-circle"
        />
        <x-stat-card
            label="الدفعات المتوقفة في الصفحة"
            :value="$inactiveBatches"
            icon-name="pause-circle"
        />
        <x-stat-card
            label="طلاب الدفعات في الصفحة"
            :value="$totalStudents"
            icon-name="users"
        />
    </div>

    <div class="overflow-hidden rounded-2xl border border-[var(--border)] bg-[var(--surface)]">

        <div class="border-b border-[var(--border)] px-5 py-4">
            <div class="flex flex-col gap-4">
                <div>
                    <h3 class="font-bold text-[var(--text)]">قائمة الدفعات الدراسية</h3>
                    <p class="mt-1 text-sm text-[var(--text-muted)]">
                        عدد النتائج: {{ $batches->total() }}
                    </p>
                </div>

                <form method="GET" action="{{ route('registrar.batches.index') }}"
                      class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

                    <div class="sm:col-span-2 lg:col-span-2">
                        <label for="search" class="mb-1.5 block text-sm font-medium text-[var(--text)]">
                            البحث
                        </label>
                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="اسم الدفعة أو الرمز أو سنة القبول أو البرنامج"
                            class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-4 py-2.5 text-sm text-[var(--text)] placeholder:text-[var(--text-muted)] focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20"
                        >
                    </div>

                    <div>
                        <label for="program_id" class="mb-1.5 block text-sm font-medium text-[var(--text)]">
                            البرنامج الأكاديمي
                        </label>
                        <select
                            id="program_id"
                            name="program_id"
                            class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-3 py-2.5 text-sm text-[var(--text)] focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20"
                        >
                            <option value="">جميع البرامج</option>
                            @foreach($programs as $program)
                                <option value="{{ $program->id }}"
                                    @selected((string) request('program_id') === (string) $program->id)>
                                    {{ $program->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="status" class="mb-1.5 block text-sm font-medium text-[var(--text)]">
                            حالة الدفعة
                        </label>
                        <select
                            id="status"
                            name="status"
                            class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-3 py-2.5 text-sm text-[var(--text)] focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20"
                        >
                            <option value="">جميع الحالات</option>
                            <option value="active" @selected(request('status') === 'active')>
                                نشطة
                            </option>
                            <option value="inactive" @selected(request('status') === 'inactive')>
                                متوقفة
                            </option>
                        </select>
                    </div>

                    <div class="flex flex-wrap items-end gap-2 sm:col-span-2 lg:col-span-4">
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-primary-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-700">
                            <x-icon name="search" class="h-4 w-4" />
                            بحث
                        </button>

                        <a href="{{ route('registrar.batches.index') }}"
                           class="inline-flex items-center gap-2 rounded-xl border border-[var(--border)] bg-[var(--surface)] px-5 py-2.5 text-sm font-semibold text-[var(--text)] transition hover:bg-[var(--surface-2)]">
                            <x-icon name="refresh-ccw" class="h-4 w-4" />
                            إعادة تعيين
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px] text-sm">
                <thead class="bg-[var(--surface-2)] text-xs font-semibold text-[var(--text-muted)]">
                    <tr>
                        <th class="px-4 py-4 text-start">#</th>
                        <th class="px-4 py-4 text-start">رمز الدفعة</th>
                        <th class="px-4 py-4 text-start">اسم الدفعة</th>
                        <th class="px-4 py-4 text-start">البرنامج الأكاديمي</th>
                        <th class="px-4 py-4 text-center">سنة القبول</th>
                        <th class="px-4 py-4 text-center">عدد الطلاب</th>
                        <th class="px-4 py-4 text-center">الحالة</th>
                        <th class="px-4 py-4 text-center">الإجراءات</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[var(--border)]">
                    @forelse($batches as $batch)
                        <tr class="text-[var(--text)] transition-colors hover:bg-[var(--surface-2)]">
                            <td class="px-4 py-4 text-[var(--text-muted)]">
                                {{ $batch->id }}
                            </td>

                            <td class="px-4 py-4">
                                <span class="rounded-lg bg-[var(--surface-2)] px-2.5 py-1 font-mono text-xs font-bold text-[var(--text)]">
                                    {{ $batch->code }}
                                </span>
                            </td>

                            <td class="px-4 py-4">
                                <div class="font-semibold text-[var(--text)]">
                                    {{ $batch->name }}
                                </div>
                                @if($batch->start_date || $batch->end_date)
                                    <div class="mt-1 text-xs text-[var(--text-muted)]">
                                        @if($batch->start_date)
                                            من {{ $batch->start_date->format('Y-m-d') }}
                                        @endif
                                        @if($batch->end_date)
                                            إلى {{ $batch->end_date->format('Y-m-d') }}
                                        @endif
                                    </div>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-[var(--text)]">
                                {{ $batch->program?->name ?? '—' }}
                            </td>

                            <td class="px-4 py-4 text-center font-semibold tabular-nums text-[var(--text)]">
                                {{ $batch->admission_year }}
                            </td>

                            <td class="px-4 py-4 text-center tabular-nums">
                                <span class="inline-flex items-center rounded-lg bg-[var(--surface-2)] px-3 py-1 font-semibold text-[var(--text)]">
                                    {{ $batch->students_count }}
                                </span>
                            </td>

                            <td class="px-4 py-4 text-center">
                                @if($batch->is_active)
                                    <span class="inline-flex items-center rounded-full bg-green-500/10 px-3 py-1 text-xs font-semibold text-green-700 dark:text-green-400">
                                        نشطة
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-700 dark:text-red-400">
                                        متوقفة
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('registrar.batches.show', $batch) }}"
                                       class="rounded-lg p-2 text-[var(--text-muted)] transition hover:bg-[var(--surface-2)] hover:text-[var(--text)]"
                                       title="عرض التفاصيل">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </a>

                                    <a href="{{ route('registrar.batches.edit', $batch) }}"
                                       class="rounded-lg p-2 text-primary-700 transition hover:bg-primary-500/10 dark:text-primary-400"
                                       title="تعديل الدفعة">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                    </a>

                                    <form action="{{ route('registrar.batches.toggle-status', $batch) }}"
                                          method="POST"
                                          onsubmit="return confirm(@js($batch->is_active ? 'هل تريد إيقاف هذه الدفعة؟' : 'هل تريد تفعيل هذه الدفعة؟'))">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="rounded-lg p-2 text-[var(--text-muted)] transition hover:bg-[var(--surface-2)] hover:text-[var(--text)]"
                                                title="{{ $batch->is_active ? 'إيقاف الدفعة' : 'تفعيل الدفعة' }}">
                                            <x-icon
                                                name="{{ $batch->is_active ? 'pause-circle' : 'play-circle' }}"
                                                class="h-4 w-4"
                                            />
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-14 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[var(--surface-2)] text-[var(--text-muted)]">
                                    <x-icon name="layers" class="h-7 w-7" />
                                </div>

                                <p class="mt-4 font-semibold text-[var(--text)]">
                                    لا توجد دفعات دراسية حتى الآن
                                </p>

                                <p class="mt-1 text-sm text-[var(--text-muted)]">
                                    ابدأ بإضافة دفعة جديدة وربطها ببرنامج أكاديمي.
                                </p>

                                <a href="{{ route('registrar.batches.create') }}"
                                   class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-primary-700 hover:underline dark:text-primary-400">
                                    <x-icon name="plus" class="h-4 w-4" />
                                    إضافة دفعة جديدة
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($batches->hasPages())
            <div class="border-t border-[var(--border)] px-5 py-4">
                {{ $batches->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
