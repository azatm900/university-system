<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\FeeItem;
use App\Models\FeeSchedule;
use App\Models\Program;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FeeScheduleController extends Controller
{
    /**
     * عرض لوائح الرسوم.
     */
    public function index(Request $request): View
    {
        $query = FeeSchedule::query()
            ->with(['batch.program', 'approver'])
            ->withCount('items');

        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->integer('batch_id'));
        }

        if (
            $request->filled('status') &&
            in_array($request->status, ['draft', 'approved', 'superseded'], true)
        ) {
            $query->where('status', $request->status);
        }

        if ($request->filled('program_id')) {
            $query->whereHas('batch', function ($q) use ($request) {
                $q->where('program_id', $request->integer('program_id'));
            });
        }

        $schedules = $query
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $programs = Program::orderBy('name')->get();

        $batches = Batch::with('program')
            ->orderByDesc('admission_year')
            ->get();

        return view('registrar.fee-schedules.index', compact(
            'schedules',
            'programs',
            'batches'
        ));
    }

    /**
     * نموذج إنشاء لائحة رسوم.
     */
    public function create(Request $request): View
    {
        $batches = Batch::with('program')
            ->where('is_active', true)
            ->orderByDesc('admission_year')
            ->get();

        $selectedBatchId = $request->integer('batch_id') ?: null;

        return view('registrar.fee-schedules.create', compact(
            'batches',
            'selectedBatchId'
        ));
    }

    /**
     * حفظ مسودة لائحة جديدة.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'batch_id' => [
                'required',
                'integer',
                Rule::exists('batches', 'id')->where(
                    fn ($query) => $query->where('is_active', true)
                ),
            ],
            'title' => ['required', 'string', 'max:150'],
            'effective_from' => ['nullable', 'date'],
            'effective_until' => [
                'nullable',
                'date',
                'after_or_equal:effective_from',
            ],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'batch_id.required' => 'يرجى اختيار الدفعة.',
            'batch_id.exists' => 'الدفعة المحددة غير موجودة أو غير نشطة.',
            'title.required' => 'يرجى إدخال عنوان لائحة الرسوم.',
            'effective_until.after_or_equal' =>
                'تاريخ نهاية السريان يجب أن يكون بعد تاريخ بدايته.',
            'due_date.date' => 'تاريخ استحقاق الرسوم غير صحيح.',
        ]);

        $schedule = DB::transaction(function () use ($validated) {
            $batch = Batch::query()
                ->lockForUpdate()
                ->findOrFail($validated['batch_id']);

            $lastVersion = FeeSchedule::withTrashed()
                ->where('batch_id', $batch->id)
                ->max('version');

            return FeeSchedule::create([
                'batch_id' => $batch->id,
                'version' => ($lastVersion ?? 0) + 1,
                'title' => trim($validated['title']),
                'status' => 'draft',
                'effective_from' => $validated['effective_from'] ?? null,
                'effective_until' => $validated['effective_until'] ?? null,
                'due_date' => $validated['due_date'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        app(AuditService::class)->log(
            'created',
            $schedule,
            [],
            $schedule->only([
                'batch_id',
                'version',
                'title',
                'status',
                'effective_from',
                'effective_until',
                'due_date',
                'notes',
            ])
        );

        return redirect()
            ->route('registrar.fee-schedules.show', $schedule)
            ->with('success', 'تم إنشاء مسودة لائحة الرسوم بنجاح.');
    }

    /**
     * عرض تفاصيل اللائحة وبنودها.
     */
    public function show(FeeSchedule $feeSchedule): View
    {
        $feeSchedule->load([
            'batch.program',
            'approver',
            'items' => fn ($query) => $query
                ->orderBy('sort_order')
                ->orderBy('id'),
        ]);

        return view('registrar.fee-schedules.show', compact('feeSchedule'));
    }

    /**
     * نموذج تعديل مسودة.
     */
    public function edit(FeeSchedule $feeSchedule): View
    {
        abort_unless($feeSchedule->status === 'draft', 403);

        $feeSchedule->load('batch.program', 'items');

        return view('registrar.fee-schedules.edit', compact('feeSchedule'));
    }

    /**
     * تحديث بيانات المسودة.
     */
    public function update(
        Request $request,
        FeeSchedule $feeSchedule
    ): RedirectResponse {
        abort_unless($feeSchedule->status === 'draft', 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'effective_from' => ['nullable', 'date'],
            'effective_until' => [
                'nullable',
                'date',
                'after_or_equal:effective_from',
            ],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'title.required' => 'يرجى إدخال عنوان لائحة الرسوم.',
            'effective_until.after_or_equal' =>
                'تاريخ نهاية السريان يجب أن يكون بعد تاريخ بدايته.',
            'due_date.date' => 'تاريخ استحقاق الرسوم غير صحيح.',
        ]);

        $old = $feeSchedule->only([
            'title',
            'effective_from',
            'effective_until',
            'due_date',
            'notes',
        ]);

        $feeSchedule->update([
            'title' => trim($validated['title']),
            'effective_from' => $validated['effective_from'] ?? null,
            'effective_until' => $validated['effective_until'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        app(AuditService::class)->log(
            'updated',
            $feeSchedule,
            $old,
            $feeSchedule->only(array_keys($old))
        );

        return redirect()
            ->route('registrar.fee-schedules.show', $feeSchedule)
            ->with('success', 'تم تحديث مسودة لائحة الرسوم بنجاح.');
    }

    /**
     * إضافة بند رسوم إلى مسودة.
     */
    public function storeItem(
        Request $request,
        FeeSchedule $feeSchedule
    ): RedirectResponse {
        abort_unless($feeSchedule->status === 'draft', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('fee_items', 'code')
                    ->where('fee_schedule_id', $feeSchedule->id),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'amount' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999999999.99',
            ],
            'is_required' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ], [
            'name.required' => 'يرجى إدخال اسم بند الرسوم.',
            'code.required' => 'يرجى إدخال رمز بند الرسوم.',
            'code.unique' => 'رمز البند مستخدم في هذه اللائحة.',
            'amount.required' => 'يرجى إدخال مبلغ البند.',
            'amount.min' => 'يجب أن يكون مبلغ البند أكبر من صفر.',
        ]);

        $item = $feeSchedule->items()->create([
            'name' => trim($validated['name']),
            'code' => trim($validated['code']),
            'description' => $validated['description'] ?? null,
            'amount' => $validated['amount'],
            'is_required' => $request->boolean('is_required'),
            'is_active' => true,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        app(AuditService::class)->log(
            'created',
            $item,
            [],
            $item->only([
                'fee_schedule_id',
                'name',
                'code',
                'description',
                'amount',
                'is_required',
                'is_active',
                'sort_order',
            ])
        );

        return redirect()
            ->route('registrar.fee-schedules.show', $feeSchedule)
            ->with('success', 'تمت إضافة بند الرسوم بنجاح.');
    }

    /**
     * تحديث بند رسوم داخل مسودة.
     */
    public function updateItem(
        Request $request,
        FeeSchedule $feeSchedule,
        FeeItem $feeItem
    ): RedirectResponse {
        abort_unless($feeSchedule->status === 'draft', 403);
        abort_unless($feeItem->fee_schedule_id === $feeSchedule->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('fee_items', 'code')
                    ->where('fee_schedule_id', $feeSchedule->id)
                    ->ignore($feeItem->id),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'amount' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999999999.99',
            ],
            'is_required' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ], [
            'name.required' => 'يرجى إدخال اسم بند الرسوم.',
            'code.required' => 'يرجى إدخال رمز بند الرسوم.',
            'code.unique' => 'رمز البند مستخدم في هذه اللائحة.',
            'amount.required' => 'يرجى إدخال مبلغ البند.',
            'amount.min' => 'يجب أن يكون مبلغ البند أكبر من صفر.',
        ]);

        $old = $feeItem->only([
            'name',
            'code',
            'description',
            'amount',
            'is_required',
            'is_active',
            'sort_order',
        ]);

        $feeItem->update([
            'name' => trim($validated['name']),
            'code' => trim($validated['code']),
            'description' => $validated['description'] ?? null,
            'amount' => $validated['amount'],
            'is_required' => $request->boolean('is_required'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        app(AuditService::class)->log(
            'updated',
            $feeItem,
            $old,
            $feeItem->only(array_keys($old))
        );

        return redirect()
            ->route('registrar.fee-schedules.show', $feeSchedule)
            ->with('success', 'تم تحديث بند الرسوم بنجاح.');
    }

    /**
     * حذف بند من مسودة.
     */
    public function destroyItem(
        FeeSchedule $feeSchedule,
        FeeItem $feeItem
    ): RedirectResponse {
        abort_unless($feeSchedule->status === 'draft', 403);
        abort_unless($feeItem->fee_schedule_id === $feeSchedule->id, 404);

        $old = $feeItem->only([
            'fee_schedule_id',
            'name',
            'code',
            'description',
            'amount',
            'is_required',
            'is_active',
            'sort_order',
        ]);

        $feeItem->delete();

        app(AuditService::class)->log(
            'deleted',
            $feeItem,
            $old,
            []
        );

        return redirect()
            ->route('registrar.fee-schedules.show', $feeSchedule)
            ->with('success', 'تم حذف بند الرسوم من المسودة.');
    }

    /**
     * اعتماد لائحة الرسوم.
     *
     * لا يمكن اعتماد اللائحة دون تحديد بداية السريان
     * وتاريخ الاستحقاق ووجود بند رسوم نشط واحد على الأقل.
     */
    public function approve(FeeSchedule $feeSchedule): RedirectResponse
    {
        if ($feeSchedule->status !== 'draft') {
            return redirect()
                ->back()
                ->with('error', 'لا يمكن اعتماد هذه اللائحة لأنها ليست مسودة.');
        }

        $effectiveFrom = $feeSchedule->effective_from;

        if (!$effectiveFrom) {
            return redirect()
                ->back()
                ->with('error', 'يرجى تحديد تاريخ بداية السريان قبل اعتماد اللائحة.');
        }

        if (!$feeSchedule->due_date) {
            return redirect()
                ->back()
                ->with('error', 'يرجى تحديد تاريخ استحقاق الرسوم قبل اعتماد اللائحة.');
        }

        if (
            $feeSchedule->effective_until &&
            $feeSchedule->effective_until->lt($effectiveFrom)
        ) {
            return redirect()
                ->back()
                ->with('error', 'فترة سريان اللائحة غير صحيحة.');
        }

        if (!$feeSchedule->items()->where('is_active', true)->exists()) {
            return redirect()
                ->back()
                ->with('error', 'لا يمكن اعتماد لائحة دون بنود رسوم نشطة.');
        }

        try {
            DB::transaction(function () use ($feeSchedule) {
                $batch = Batch::query()
                    ->lockForUpdate()
                    ->findOrFail($feeSchedule->batch_id);

                $lockedSchedule = FeeSchedule::query()
                    ->where('batch_id', $batch->id)
                    ->lockForUpdate()
                    ->findOrFail($feeSchedule->id);

                if ($lockedSchedule->status !== 'draft') {
                    abort(409, 'تم تغيير حالة اللائحة، يرجى تحديث الصفحة.');
                }

                if (!$lockedSchedule->due_date) {
                    abort(422, 'يجب تحديد تاريخ استحقاق الرسوم قبل اعتماد اللائحة.');
                }

                $hasItems = $lockedSchedule->items()
                    ->where('is_active', true)
                    ->exists();

                if (!$hasItems) {
                    abort(422, 'لا يمكن اعتماد لائحة دون بنود رسوم نشطة.');
                }

                $effectiveFrom = $lockedSchedule->effective_from;

                if (!$effectiveFrom) {
                    abort(422, 'يجب تحديد تاريخ بداية السريان.');
                }

                $overlappingSchedule = FeeSchedule::query()
                    ->where('batch_id', $batch->id)
                    ->where('status', 'approved')
                    ->where(function ($query) use ($lockedSchedule) {
                        $query->whereNull('effective_until')
                            ->orWhereDate(
                                'effective_until',
                                '>=',
                                $lockedSchedule->effective_from
                            );
                    })
                    ->where(function ($query) use ($lockedSchedule) {
                        $query->whereNull('effective_from')
                            ->orWhereDate(
                                'effective_from',
                                '<=',
                                $lockedSchedule->effective_until ?? '9999-12-31'
                            );
                    })
                    ->where('id', '!=', $lockedSchedule->id)
                    ->exists();

                if ($overlappingSchedule) {
                    abort(
                        422,
                        'توجد لائحة معتمدة تتداخل فترة سريانها مع هذه اللائحة. يجب إنهاء فترة الإصدار السابق أولاً.'
                    );
                }

                $lockedSchedule->update([
                    'status' => 'approved',
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]);
            }, 3);
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $exception) {
            throw $exception;
        }

        $feeSchedule->refresh();

        app(AuditService::class)->log(
            'updated',
            $feeSchedule,
            [
                'status' => 'draft',
                'approved_by' => null,
                'approved_at' => null,
            ],
            $feeSchedule->only([
                'status',
                'approved_by',
                'approved_at',
            ])
        );

        return redirect()
            ->route('registrar.fee-schedules.show', $feeSchedule)
            ->with('success', 'تم اعتماد لائحة الرسوم بنجاح.');
    }

    /**
     * إنشاء إصدار جديد انطلاقاً من لائحة سابقة.
     */
    public function createNewVersion(
        FeeSchedule $feeSchedule
    ): RedirectResponse {
        abort_unless(
            in_array($feeSchedule->status, ['approved', 'superseded'], true),
            403
        );

        $newSchedule = DB::transaction(function () use ($feeSchedule) {
            $batch = Batch::query()
                ->lockForUpdate()
                ->findOrFail($feeSchedule->batch_id);

            $sourceSchedule = FeeSchedule::query()
                ->where('batch_id', $batch->id)
                ->lockForUpdate()
                ->findOrFail($feeSchedule->id);

            abort_unless(
                in_array($sourceSchedule->status, ['approved', 'superseded'], true),
                403
            );

            $lastVersion = FeeSchedule::withTrashed()
                ->where('batch_id', $batch->id)
                ->max('version');

            $newSchedule = FeeSchedule::create([
                'batch_id' => $batch->id,
                'version' => ($lastVersion ?? 0) + 1,
                'title' => $sourceSchedule->title . ' - إصدار جديد',
                'status' => 'draft',
                'effective_from' => null,
                'effective_until' => null,
                'due_date' => $sourceSchedule->due_date,
                'notes' => $sourceSchedule->notes,
            ]);

            $sourceItems = $sourceSchedule->items()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            foreach ($sourceItems as $item) {
                $newSchedule->items()->create([
                    'name' => $item->name,
                    'code' => $item->code,
                    'description' => $item->description,
                    'amount' => $item->amount,
                    'is_required' => $item->is_required,
                    'is_active' => $item->is_active,
                    'sort_order' => $item->sort_order,
                ]);
            }

            return $newSchedule;
        }, 3);

        app(AuditService::class)->log(
            'created',
            $newSchedule,
            [],
            $newSchedule->only([
                'batch_id',
                'version',
                'title',
                'status',
                'due_date',
            ])
        );

        return redirect()
            ->route('registrar.fee-schedules.edit', $newSchedule)
            ->with('success', 'تم إنشاء إصدار جديد كمسودة مع نسخ بنود الإصدار السابق.');
    }
}
