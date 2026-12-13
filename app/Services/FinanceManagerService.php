<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\FinanceManagerAssignment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FinanceManagerService
{
    public function __construct(
        protected AuditService $audit
    ) {}

    /**
     * Lock the shared mutex row.
     *
     * All operations that may affect the Finance Manager assignment
     * must acquire this lock inside a database transaction.
     */
    public function lockMutex(): void
    {
        $mutex = DB::table('finance_manager_mutex')
            ->where('id', 1)
            ->lockForUpdate()
            ->first();

        if (!$mutex) {
            throw new \RuntimeException(
                'Finance Manager mutex record is missing. Run the required migration.'
            );
        }
    }

    /**
     * Assign the single Finance Manager.
     *
     * Only the System Admin may perform this operation.
     */
    public function assign(
        User $manager,
        User $actor
    ): FinanceManagerAssignment {
        $this->ensureSystemAdmin($actor);

        try {
            return DB::transaction(function () use ($manager, $actor) {
                // Serialize all assignment-related operations.
                $this->lockMutex();

                // Re-check the acting administrator under lock.
                $lockedActor = User::query()
                    ->whereKey($actor->id)
                    ->lockForUpdate()
                    ->first();

                if (
                    !$lockedActor
                    || $lockedActor->role !== UserRole::Admin
                    || !$lockedActor->is_active
                ) {
                    throw new AuthorizationException(
                        'حساب مدير النظام غير متاح لتنفيذ العملية.'
                    );
                }

                // Lock and validate the target account.
                $lockedManager = User::query()
                    ->whereKey($manager->id)
                    ->lockForUpdate()
                    ->first();

                if (!$lockedManager) {
                    throw ValidationException::withMessages([
                        'user' => 'الحساب المطلوب غير موجود أو محذوف.',
                    ]);
                }

                if ($lockedManager->role !== UserRole::Finance) {
                    throw ValidationException::withMessages([
                        'user' => 'يجب أن يكون الحساب من دور المالية.',
                    ]);
                }

                if (!$lockedManager->is_active) {
                    throw ValidationException::withMessages([
                        'user' => 'لا يمكن تعيين حساب غير نشط كمدير للمالية.',
                    ]);
                }

                // There can only be one assignment: fixed slot ID = 1.
                $existing = FinanceManagerAssignment::query()
                    ->where('id', 1)
                    ->lockForUpdate()
                    ->first();

                if ($existing) {
                    throw ValidationException::withMessages([
                        'finance_manager' =>
                            'يوجد مدير مالية معين بالفعل. ألغِ التعيين السابق أولاً.',
                    ]);
                }

                $assignment = new FinanceManagerAssignment();
                $assignment->id = 1;
                $assignment->user_id = $lockedManager->id;
                $assignment->assigned_by = $lockedActor->id;
                $assignment->assigned_at = Carbon::now();
                $assignment->save();

                // Audit is mandatory: failure rolls back the assignment.
                $this->audit->logOrFail(
                    action: 'finance_manager_assigned',
                    subject: $assignment,
                    newValues: [
                        'manager_id' => $lockedManager->id,
                        'manager_name' => $lockedManager->name,
                        'manager_email' => $lockedManager->email,
                        'assigned_by' => $lockedActor->id,
                    ],
                    description: 'تعيين مدير المالية بواسطة مدير النظام.'
                );

                return $assignment->load([
                    'user',
                    'assignedBy',
                ]);
            }, 3);
        } catch (QueryException $exception) {
            if (!$this->isUniqueConstraintViolation($exception)) {
                throw $exception;
            }

            throw ValidationException::withMessages([
                'finance_manager' =>
                    'يوجد مدير مالية معين بالفعل. حدّث الصفحة وحاول مرة أخرى.',
            ]);
        }
    }

    /**
     * Revoke the current Finance Manager assignment.
     *
     * Only the System Admin may perform this operation.
     */
    public function revoke(
        User $manager,
        User $actor
    ): void {
        $this->ensureSystemAdmin($actor);

        DB::transaction(function () use ($manager, $actor) {
            // Use the same mutex as assignment and account-management operations.
            $this->lockMutex();

            $lockedActor = User::query()
                ->whereKey($actor->id)
                ->lockForUpdate()
                ->first();

            if (
                !$lockedActor
                || $lockedActor->role !== UserRole::Admin
                || !$lockedActor->is_active
            ) {
                throw new AuthorizationException(
                    'حساب مدير النظام غير متاح لتنفيذ العملية.'
                );
            }

            $assignment = FinanceManagerAssignment::query()
                ->where('id', 1)
                ->lockForUpdate()
                ->first();

            if (!$assignment) {
                throw ValidationException::withMessages([
                    'finance_manager' =>
                        'لا يوجد مدير مالية معين حالياً.',
                ]);
            }

            if ((int) $assignment->user_id !== (int) $manager->id) {
                throw ValidationException::withMessages([
                    'finance_manager' =>
                        'الحساب المحدد ليس مدير المالية المعين حالياً.',
                ]);
            }

            $currentManager = $assignment->user;

            // Audit is mandatory and happens before deleting the assignment.
            // If audit fails, the transaction is rolled back.
            $this->audit->logOrFail(
                action: 'finance_manager_revoked',
                subject: $assignment,
                oldValues: [
                    'manager_id' => $assignment->user_id,
                    'manager_name' => $currentManager?->name,
                    'manager_email' => $currentManager?->email,
                    'assigned_by' => $assignment->assigned_by,
                ],
                description: 'إلغاء تعيين مدير المالية بواسطة مدير النظام.'
            );

            $assignment->delete();
        }, 3);
    }

    /**
     * Detect unique-constraint violations for supported databases.
     */
    private function isUniqueConstraintViolation(
        QueryException $exception
    ): bool {
        $sqlState = $exception->errorInfo[0]
            ?? (string) $exception->getCode();

        $driverCode = (int) ($exception->errorInfo[1] ?? 0);

        return $sqlState === '23505'
            || ($sqlState === '23000' && $driverCode === 1062);
    }

    /**
     * Initial authorization check.
     */
    private function ensureSystemAdmin(User $actor): void
    {
        if ($actor->role !== UserRole::Admin || !$actor->is_active) {
            throw new AuthorizationException(
                'هذه العملية متاحة لمدير النظام النشط فقط.'
            );
        }
    }
}
