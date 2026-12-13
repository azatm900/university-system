<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\FinanceManagerAssignment;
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
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],

            'unit' => [
                'required',
                Rule::in(['registrar', 'finance', 'results']),
            ],

            'position' => [
                'required',
                Rule::in(['manager', 'employee']),
            ],

            'role' => [
                'required',
                Rule::in([
                    UserRole::RegistrarManager->value,
                    UserRole::Registrar->value,
                    UserRole::Finance->value,
                    UserRole::ResultsManager->value,
                    UserRole::Results->value,
                ]),
            ],

            'is_active' => ['sometimes', 'boolean'],
        ]);

        /*
         * Validate the relationship between unit, position and role.
         * Never trust the hidden role field by itself.
         */
        $expectedRoles = [
            'registrar' => [
                'manager' => UserRole::RegistrarManager->value,
                'employee' => UserRole::Registrar->value,
            ],

            'finance' => [
                'manager' => UserRole::Finance->value,
                'employee' => UserRole::Finance->value,
            ],

            'results' => [
                'manager' => UserRole::ResultsManager->value,
                'employee' => UserRole::Results->value,
            ],
        ];

        $expectedRole = $expectedRoles[$data['unit']][$data['position']];

        if ($data['role'] !== $expectedRole) {
            throw ValidationException::withMessages([
                'role' => 'Ø¨ÙŠØ§Ù†Ø§Øª Ø§Ù„ÙˆØ­Ø¯Ø© ÙˆØ§Ù„Ù…Ù†ØµØ¨ ØºÙŠØ± Ù…ØªØ·Ø§Ø¨Ù‚Ø©.',
            ]);
        }

        /*
         * Unit managers must always have active accounts.
         */
        if (
            $data['position'] === 'manager'
            && empty($data['is_active'])
        ) {
            throw ValidationException::withMessages([
                'is_active' => 'Ù„Ø§ ÙŠÙ…ÙƒÙ† Ø¥Ù†Ø´Ø§Ø¡ Ø­Ø³Ø§Ø¨ Ù…Ø¯ÙŠØ± ÙˆØ­Ø¯Ø© ØºÙŠØ± Ù†Ø´Ø·.',
            ]);
        }

        DB::transaction(function () use ($data, $request) {

            /*
             * Serialize manager creation and finance assignment operations.
             */
            $this->financeManagerService->lockMutex();

            /*
             * Recheck the acting administrator under the database lock.
             */
            $actor = User::query()
                ->whereKey($request->user()->id)
                ->lockForUpdate()
                ->first();

            if (
                !$actor
                || $actor->role !== UserRole::Admin
                || !$actor->is_active
            ) {
                abort(403);
            }

            /*
             * Prevent creating more than one manager for each unit.
             */
            if ($data['position'] === 'manager') {

                if ($data['unit'] === 'registrar') {

                    $managerExists = User::query()
                        ->where('role', UserRole::RegistrarManager->value)
                        ->exists();

                    if ($managerExists) {
                        throw ValidationException::withMessages([
                            'position' => 'ÙŠÙˆØ¬Ø¯ Ù…Ø¯ÙŠØ± Ù„ÙˆØ­Ø¯Ø© Ø§Ù„Ù…Ø³Ø¬Ù„ Ø¨Ø§Ù„ÙØ¹Ù„. Ù„Ø§ ÙŠÙ…ÙƒÙ† ØªØ¹ÙŠÙŠÙ† Ù…Ø¯ÙŠØ± Ø¢Ø®Ø±.',
                        ]);
                    }

                } elseif ($data['unit'] === 'results') {

                    $managerExists = User::query()
                        ->where('role', UserRole::ResultsManager->value)
                        ->exists();

                    if ($managerExists) {
                        throw ValidationException::withMessages([
                            'position' => 'ÙŠÙˆØ¬Ø¯ Ù…Ø¯ÙŠØ± Ù„ÙˆØ­Ø¯Ø© Ø§Ù„Ù†ØªØ§Ø¦Ø¬ Ø¨Ø§Ù„ÙØ¹Ù„. Ù„Ø§ ÙŠÙ…ÙƒÙ† ØªØ¹ÙŠÙŠÙ† Ù…Ø¯ÙŠØ± Ø¢Ø®Ø±.',
                        ]);
                    }

                } elseif ($data['unit'] === 'finance') {

                    $managerExists = FinanceManagerAssignment::query()
                        ->where('id', 1)
                        ->exists();

                    if ($managerExists) {
                        throw ValidationException::withMessages([
                            'position' => 'ÙŠÙˆØ¬Ø¯ Ù…Ø¯ÙŠØ± Ù…Ø§Ù„ÙŠØ© Ù…Ø¹ÙŠÙ† Ø¨Ø§Ù„ÙØ¹Ù„. ÙŠØ¬Ø¨ Ø¥Ù„ØºØ§Ø¡ ØªØ¹ÙŠÙŠÙ†Ù‡ Ø£ÙˆÙ„Ø§Ù‹.',
                        ]);
                    }
                }
            }

            /*
             * Create the user account.
             */
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],
                'is_active' => $data['is_active'] ?? true,
            ]);

            /*
             * Finance Manager must be assigned through the existing service.
             * The service performs its own authorization and audit logging.
             */
            if (
                $data['unit'] === 'finance'
                && $data['position'] === 'manager'
            ) {
                $this->financeManagerService->assign($user, $actor);
            }

            /*
             * Record the created account and its organizational position.
             */
            $this->audit->logOrFail(
                action: 'user.created',
                subject: $user,
                newValues: [
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->getRawOriginal('role'),
                    'unit' => $data['unit'],
                    'position' => $data['position'],
                    'is_active' => (bool) $user->getRawOriginal('is_active'),
                ],
            );

        }, 3);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'ØªÙ… Ø¥Ù†Ø´Ø§Ø¡ Ø§Ù„Ù…Ø³ØªØ®Ø¯Ù… Ø¨Ù†Ø¬Ø§Ø­.');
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

        // Regular accounts may only receive the assignable roles.
        // Existing security accounts may retain only their current role.
        $allowedRoleValues = in_array(
            $currentRoleValue,
            $assignableValues,
            true
        )
            ? $assignableValues
            : [$currentRoleValue];

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'role' => ['required', Rule::in($allowedRoleValues)],
            'password' => ['nullable', 'string', 'min:8'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        DB::transaction(function () use ($data, $user, $assignableValues) {

            $this->financeManagerService->lockMutex();

            $lockedUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRoleValue = $lockedUser->getRawOriginal('role');

            /*
             * Protect Registrar and Results managers.
             * Their roles and active status cannot be changed directly.
             */
            $isProtectedUnitManager = in_array(
                $lockedRoleValue,
                [
                    UserRole::RegistrarManager->value,
                    UserRole::ResultsManager->value,
                ],
                true
            );

            if ($isProtectedUnitManager) {

                if ($data['role'] !== $lockedRoleValue) {
                    throw ValidationException::withMessages([
                        'role' => 'Ù„Ø§ ÙŠÙ…ÙƒÙ† ØªØºÙŠÙŠØ± Ø¯ÙˆØ± Ù…Ø¯ÙŠØ± Ø§Ù„ÙˆØ­Ø¯Ø© Ù…Ù† Ø¥Ø¯Ø§Ø±Ø© Ø§Ù„Ù…Ø³ØªØ®Ø¯Ù…ÙŠÙ†. ÙŠØ¬Ø¨ Ù…Ø¹Ø§Ù„Ø¬Ø© Ø§Ù„ØªØ¹ÙŠÙŠÙ† Ø¥Ø¯Ø§Ø±ÙŠØ§Ù‹ Ø£ÙˆÙ„Ø§Ù‹.',
                    ]);
                }

                if (
                    array_key_exists('is_active', $data)
                    && !(bool) $data['is_active']
                ) {
                    throw ValidationException::withMessages([
                        'is_active' => 'Ù„Ø§ ÙŠÙ…ÙƒÙ† ØªØ¹Ø·ÙŠÙ„ Ø­Ø³Ø§Ø¨ Ù…Ø¯ÙŠØ± Ø§Ù„ÙˆØ­Ø¯Ø©.',
                    ]);
                }
            }

            if (in_array($lockedRoleValue, $assignableValues, true)) {

                if (!in_array($data['role'], $assignableValues, true)) {
                    throw ValidationException::withMessages([
                        'role' => 'Ù„Ø§ ÙŠÙ…ÙƒÙ† ØªØ¹ÙŠÙŠÙ† Ø§Ù„Ø£Ø¯ÙˆØ§Ø§Ø± Ø§Ù„Ø£Ù…Ù†ÙŠØ© Ù…Ù† Ø¥Ø¯Ø§Ø±Ø© Ø§Ù„Ù…Ø³ØªØ®Ø¯Ù…ÙŠÙ† Ø§Ù„Ø¹Ø§Ù…Ø©.',
                    ]);
                }

            } elseif ($data['role'] !== $lockedRoleValue) {

                throw ValidationException::withMessages([
                    'role' => 'Ù„Ø§ ÙŠÙ…ÙƒÙ† ØªØºÙŠÙŠØ± Ø¯ÙˆØ± Ø§Ù„Ø­Ø³Ø§Ø¨ Ø§Ù„Ø£Ù…Ù†ÙŠ Ù…Ù† Ø¥Ø¯Ø§Ø±Ø© Ø§Ù„Ù…Ø³ØªØ®Ø¯Ù…ÙŠÙ† Ø§Ù„Ø¹Ø§Ù…Ø©.',
                ]);
            }

            /*
             * Preserve the existing Finance Manager protections.
             */
            if ($lockedUser->financeManagerAssignment()->exists()) {

                if ($data['role'] !== UserRole::Finance->value) {
                    throw ValidationException::withMessages([
                        'role' => 'ÙŠØ¬Ø¨ Ø¥Ù„ØºØ§Ø¡ ØªØ¹ÙŠÙŠÙ† Ù…Ø¯ÙŠØ± Ø§Ù„Ù…Ø§Ù„ÙŠØ© Ù‚Ø¨Ù„ ØªØºÙŠÙŠØ± Ø¯ÙˆØ±Ù‡.',
                    ]);
                }

                if (
                    array_key_exists('is_active', $data)
                    && !(bool) $data['is_active']
                ) {
                    throw ValidationException::withMessages([
                        'is_active' => 'ÙŠØ¬Ø¨ Ø¥Ù„ØºØ§Ø¡ ØªØ¹ÙŠÙŠÙ† Ù…Ø¯ÙŠØ± Ø§Ù„Ù…Ø§Ù„ÙŠØ© Ù‚Ø¨Ù„ ØªØ¹Ø·ÙŠÙ„ Ø­Ø³Ø§Ø¨Ù‡.',
                    ]);
                }
            }

            $old = [
                'name' => $lockedUser->getRawOriginal('name'),
                'email' => $lockedUser->getRawOriginal('email'),
                'role' => $lockedUser->getRawOriginal('role'),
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
                    'name' => $lockedUser->getRawOriginal('name'),
                    'email' => $lockedUser->getRawOriginal('email'),
                    'role' => $lockedUser->getRawOriginal('role'),
                    'is_active' => (bool) $lockedUser->getRawOriginal('is_active'),
                ],
            );

        }, 3);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'ØªÙ… Ø§Ù„ØªØ­Ø¯ÙŠØ« Ø¨Ù†Ø¬Ø§Ø­.');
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

            /*
             * A Registrar or Results manager cannot be deleted directly.
             */
            if (in_array(
                $lockedUser->getRawOriginal('role'),
                [
                    UserRole::RegistrarManager->value,
                    UserRole::ResultsManager->value,
                ],
                true
            )) {
                throw ValidationException::withMessages([
                    'user' => 'Ù„Ø§ ÙŠÙ…ÙƒÙ† Ø­Ø°Ù Ø­Ø³Ø§Ø¨ Ù…Ø¯ÙŠØ± Ø§Ù„ÙˆØ­Ø¯Ø©. ÙŠØ¬Ø¨ Ù…Ø¹Ø§Ù„Ø¬Ø© Ø§Ù„ØªØ¹ÙŠÙŠÙ† Ø¥Ø¯Ø§Ø±ÙŠØ§Ù‹ Ø£ÙˆÙ„Ø§Ù‹.',
                ]);
            }

            if ($lockedUser->financeManagerAssignment()->exists()) {
                throw ValidationException::withMessages([
                    'finance_manager' => 'ÙŠØ¬Ø¨ Ø¥Ù„ØºØ§Ø¡ ØªØ¹ÙŠÙŠÙ† Ù…Ø¯ÙŠØ± Ø§Ù„Ù…Ø§Ù„ÙŠØ© Ù‚Ø¨Ù„ Ø­Ø°Ù ÙØ­Ø³Ø§Ø¨Ù‡.',
                ]);
            }

            $snapshot = [
                'name' => $lockedUser->getRawOriginal('name'),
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
            ->with('success', 'ØªÙ… Ø§Ù„Ø­Ø°Ù Ø¨Ù†Ø¬Ø§Ø­.');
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

            /*
             * A Registrar or Results manager must remain active.
             */
            if (in_array(
                $lockedUser->getRawOriginal('role'),
                [
                    UserRole::RegistrarManager->value,
                    UserRole::ResultsManager->value,
                ],
                true
            )) {
                throw ValidationException::withMessages([
                    'user' => 'Ù„Ø§ ÙŠÙ…ÙƒÙ† ØªØ¹Ø·ÙŠÙ„ Ø£Ùˆ ØªÙ†Ø´ÙŠØ· Ø­Ø³Ø§Ø¨ Ù…Ø¯ÙŠØ± Ø§Ù„ÙˆØ­Ø¯Ø© Ù…Ù† Ù‡Ø°Ø§ Ø§Ù„Ø¥Ø¬Ø±Ø§Ø¡.',
                ]);
            }

            if ($lockedUser->financeManagerAssignment()->exists()) {
                throw ValidationException::withMessages([
                    'finance_manager' => 'ÙŠØ¬Ø¨ Ø¥Ù„ØºØ§Ø¡ ØªØ¹ÙŠÙŠÙ† Ù…Ø¯ÙŠØ± Ø§Ù„Ù…Ø§Ù„ÙŠØ© Ù‚Ø¨Ù„ ØªØºÙŠÙŠØ± Ø­Ø§Ù„Ø© Ø­Ø³Ø§Ø¨Ù‡.',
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
            ->with('success', 'ØªÙ… Ø§Ù„ØªØ¨Ø¯ÙŠÙ„ Ø¨Ù†Ø¬Ø§Ø­.');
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
            ->with('success', 'ØªÙ… ØªØ¹ÙŠÙŠÙ† Ù…Ø¯ÙŠØ± Ø§Ù„Ù…Ø§Ù„ÙŠØ© Ø¨Ù†Ø¬Ø§Ø­.');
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
            ->with('success', 'ØªÙ… Ø¥Ù„ØºØ§Ø¡ ØªØ¹ÙŠÙŠÙ† Ù…Ø¯ÙŠØ± Ø§Ù„Ù…Ø§Ù„ÙŠØ© Ø¨Ù†Ø¬Ø§Ø­.');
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
            ->with('success', 'ØªÙ… Ø¥Ø¹Ø§Ø¯Ø© ØªØ¹ÙŠÙŠÙ† ÙƒÙ„Ù…Ø© Ø§Ù„Ù…Ø±ÙˆØ±.');
    }

    public function showResetPasswordForm(User $user): View
    {
        return view('admin.users.reset-password', compact('user'));
    }
}
