<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use App\Services\FinanceManagerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        protected AuditService $audit,
        protected FinanceManagerService $financeManagerService
    ) {}

    public function index(Request $request): View
    {
        $q = User::query();

        if ($role = $request->input('role')) {
            $q->where('role', $role);
        }

        if ($request->has('is_active') && $request->input('is_active') !== '') {
            $q->where(
                'is_active',
                filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN)
            );
        }

        if ($search = $request->input('search')) {
            $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $q->orderBy('id', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(Request $request): View
    {
        $assignableRoles = UserRole::assignableCases();
        $assignableValues = array_map(
            static fn (UserRole $role) => $role->value,
            $assignableRoles
        );

        $preselectedRole = $request->query('role');

        if (!in_array($preselectedRole, $assignableValues, true)) {
            $preselectedRole = null;
        }

        return view('admin.users.create', [
            'roles' => $assignableRoles,
            'preselectedRole' => $preselectedRole,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $assignableValues = array_map(
            static fn (UserRole $role) => $role->value,
            UserRole::assignableCases()
        );

        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'  => ['required', 'string', 'min:8'],
            'role'      => ['required', Rule::in($assignableValues)],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name'      => $data['name'],
                'email'     => $data['email'],
                'password'  => $data['password'],
                'role'      => $data['role'],
                'is_active' => $data['is_active'] ?? true,
            ]);

            $this->audit->logOrFail(
                action: 'user.created',
                subject: $user,
                newValues: [
                    'name'      => $user->name,
                    'email'     => $user->email,
                    'role'      => $user->getRawOriginal('role'),
                    'is_active' => (bool) $user->getRawOriginal('is_active'),
                ],
            );
        }, 3);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'تم إنشاء المستخدم');
    }

    public function show(User $user): View
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $roles = UserRole::assignableCases();

        // Keep the current security role visible when editing
        // an existing security account.
        if (
            $user->role instanceof UserRole
            && !in_array($user->role, $roles, true)
        ) {
            $roles[] = $user->role;
        }

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => $roles,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $assignableValues = array_map(
            static fn (UserRole $role) => $role->value,
            UserRole::assignableCases()
        );

        $currentRoleValue = $user->getRawOriginal('role');

        // Regular accounts may only receive the five assignable roles.
        // Existing security accounts may retain only their current role.
        $allowedRoleValues = in_array(
            $currentRoleValue,
            $assignableValues,
            true
        )
            ? $assignableValues
            : [$currentRoleValue];

        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role'      => ['required', Rule::in($allowedRoleValues)],
            'password'  => ['nullable', 'string', 'min:8'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        DB::transaction(function () use ($data, $user, $assignableValues) {
            $this->financeManagerService->lockMutex();

            $lockedUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRoleValue = $lockedUser->getRawOriginal('role');

            // Recheck the role while holding the database lock
            // to prevent unauthorized changes during concurrent requests.
            if (in_array($lockedRoleValue, $assignableValues, true)) {
                if (!in_array($data['role'], $assignableValues, true)) {
                    throw ValidationException::withMessages([
                        'role' => 'لا يمكن تعيين الأدوار الأمنية من إدارة المستخدمين العامة.',
                    ]);
                }
            } elseif ($data['role'] !== $lockedRoleValue) {
                throw ValidationException::withMessages([
                    'role' => 'لا يمكن تغيير دور الحساب الأمني من إدارة المستخدمين العامة.',
                ]);
            }

            if ($lockedUser->financeManagerAssignment()->exists()) {
                if ($data['role'] !== UserRole::Finance->value) {
                    throw ValidationException::withMessages([
                        'role' => 'يجب إلغاء تعيين مدير المالية قبل تغيير دوره.',
                    ]);
                }

                if (
                    array_key_exists('is_active', $data)
                    && !(bool) $data['is_active']
                ) {
                    throw ValidationException::withMessages([
                        'is_active' => 'يجب إلغاء تعيين مدير المالية قبل تعطيل حسابه.',
                    ]);
                }
            }

            $old = [
                'name'      => $lockedUser->getRawOriginal('name'),
                'email'     => $lockedUser->getRawOriginal('email'),
                'role'      => $lockedUser->getRawOriginal('role'),
                'is_active' => (bool) $lockedUser->getRawOriginal('is_active'),
            ];

            $lockedUser->name = $data['name'];
            $lockedUser->email = $data['email'];
            $lockedUser->role = $data['role'];

            if (array_key_exists('is_active', $data)) {
                $lockedUser->is_active = (bool) $data['is_active'];
            }

            if (!empty($data['password'])) {
                $lockedUser->password = $data['password'];
            }

            $lockedUser->save();

            $this->audit->logOrFail(
                action: 'user.updated',
                subject: $lockedUser,
                oldValues: $old,
                newValues: [
                    'name'      => $lockedUser->getRawOriginal('name'),
                    'email'     => $lockedUser->getRawOriginal('email'),
                    'role'      => $lockedUser->getRawOriginal('role'),
                    'is_active' => (bool) $lockedUser->getRawOriginal('is_active'),
                ],
            );
        }, 3);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'تم التحديث');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user() && $request->user()->id === $user->id) {
            abort(403, 'Cannot delete yourself');
        }

        DB::transaction(function () use ($user) {
            $this->financeManagerService->lockMutex();

            $lockedUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedUser->financeManagerAssignment()->exists()) {
                throw ValidationException::withMessages([
                    'finance_manager' => 'يجب إلغاء تعيين مدير المالية قبل حذف حسابه.',
                ]);
            }

            $snapshot = [
                'name'  => $lockedUser->getRawOriginal('name'),
                'email' => $lockedUser->getRawOriginal('email'),
            ];

            $lockedUser->delete();

            $this->audit->logOrFail(
                action: 'user.deleted',
                subject: $lockedUser,
                oldValues: $snapshot,
            );
        }, 3);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'تم الحذف');
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ($request->user() && $request->user()->id === $user->id) {
            abort(403, 'Cannot toggle your own status');
        }

        DB::transaction(function () use ($user) {
            $this->financeManagerService->lockMutex();

            $lockedUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedUser->financeManagerAssignment()->exists()) {
                throw ValidationException::withMessages([
                    'finance_manager' => 'يجب إلغاء تعيين مدير المالية قبل تغيير حالة حسابه.',
                ]);
            }

            $old = (bool) $lockedUser->getRawOriginal('is_active');

            $lockedUser->is_active = !$old;
            $lockedUser->save();

            $this->audit->logOrFail(
                action: 'user.toggled_active',
                subject: $lockedUser,
                oldValues: ['is_active' => $old],
                newValues: [
                    'is_active' => (bool) $lockedUser->getRawOriginal('is_active'),
                ],
            );
        }, 3);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'تم التبديل');
    }

    /**
     * Assign a Finance Manager.
     * This action is restricted to the System Admin.
     */
    public function assignFinanceManager(
        Request $request,
        User $user
    ): RedirectResponse {
        $this->financeManagerService->assign(
            $user,
            $request->user()
        );

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'تم تعيين مدير المالية بنجاح.');
    }

    /**
     * Revoke the Finance Manager assignment.
     * This action is restricted to the System Admin.
     */
    public function revokeFinanceManager(
        Request $request,
        User $user
    ): RedirectResponse {
        $this->financeManagerService->revoke(
            $user,
            $request->user()
        );

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'تم إلغاء تعيين مدير المالية بنجاح.');
    }

    public function resetPassword(
        Request $request,
        User $user
    ): RedirectResponse {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($data, $user) {
            $lockedUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedUser->password = $data['password'];
            $lockedUser->save();

            $this->audit->logOrFail(
                action: 'user.password_reset',
                subject: $lockedUser,
                newValues: [
                    'reset_at' => now()->toIso8601String(),
                ],
            );
        }, 3);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'تم إعادة تعيين كلمة المرور');
    }

    public function showResetPasswordForm(User $user): View
    {
        return view('admin.users.reset-password', compact('user'));
    }
}
