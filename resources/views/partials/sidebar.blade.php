@php
    $user = auth()->user();
    $role = $user?->role?->value ?? 'guest';

    // تحديد مدير المالية من خلال سجل التعيين
    $isFinanceManager = $role === 'finance'
        && $user?->financeManagerAssignment()->exists();

    // رابط لوحة التحكم حسب الدور
    if ($role === 'registrar') {
        $dashboardRoute = 'registrar.employee.dashboard';
    } elseif ($role === 'finance' && !$isFinanceManager) {
        $dashboardRoute = 'finance.employee.dashboard';
    } else {
        $dashboardRoute = 'dashboard';
    }

    // ============================================================
    // ADMIN MENU
    // ============================================================

    $adminMenu = [
        ['route'=>'registrar.registrations.index','key'=>'registrations','icon'=>'clipboard','match'=>'registrar.registrations.*'],
        ['route'=>'finance.invoices.index','key'=>'invoices','icon'=>'receipt','match'=>'finance.invoices.*'],
        ['route'=>'finance.payments.index','key'=>'payments','icon'=>'wallet','match'=>'finance.payments.*'],
        ['route'=>'results.results.index','key'=>'results','icon'=>'award','match'=>'results.results.*'],
        ['route'=>'results.sheet.index','key'=>'result_sheet','icon'=>'chart-bar','match'=>'results.sheet.*'],
        ['route'=>'registrar.programs.index','key'=>'programs','icon'=>'library','match'=>'registrar.programs.*'],
        ['route'=>'registrar.batches.index','key'=>'batches','icon'=>'layers','match'=>'registrar.batches.*'],
        ['route'=>'registrar.fee-schedules.index','key'=>'fee_schedules','icon'=>'file-text','match'=>'registrar.fee-schedules.*'],
        ['route'=>'registrar.courses.index','key'=>'courses','icon'=>'book','match'=>'registrar.courses.*'],
        ['route'=>'registrar.students.index','key'=>'students','icon'=>'graduation-cap','match'=>'registrar.students.*'],
        ['route'=>'registrar.id-card-replacements.index','key'=>'id_card_replacements','icon'=>'refresh-cw','match'=>'registrar.id-card-replacements.*'],
    ];

    $adminGroup = [
        ['route'=>'admin.users.index','key'=>'users','icon'=>'users','match'=>'admin.users.*'],
        ['route'=>'admin.settings.index','key'=>'settings','icon'=>'settings','match'=>'admin.settings.*'],
        ['route'=>'admin.semesters.index','key'=>'semesters','icon'=>'calendar','match'=>'admin.semesters.*'],
    ];

    // ============================================================
    // ROLE MENUS
    // ============================================================

    $roleGroups = [

        // Registrar Manager
        'registrar_manager' => [
            [
                'group_key' => 'registrar_group',
                'icon' => 'graduation-cap',
                'items' => [
                    ['route'=>'registrar.students.index','key'=>'students','icon'=>'graduation-cap','match'=>'registrar.students.*'],
                    ['route'=>'registrar.programs.index','key'=>'programs','icon'=>'library','match'=>'registrar.programs.*'],
                    ['route'=>'registrar.batches.index','key'=>'batches','icon'=>'layers','match'=>'registrar.batches.*'],
                    ['route'=>'registrar.fee-schedules.index','key'=>'fee_schedules','icon'=>'file-text','match'=>'registrar.fee-schedules.*'],
                    ['route'=>'registrar.courses.index','key'=>'courses','icon'=>'book','match'=>'registrar.courses.*'],
                    ['route'=>'registrar.registrations.index','key'=>'registrations','icon'=>'clipboard','match'=>'registrar.registrations.*'],
                    ['route'=>'registrar.id-card-replacements.index','key'=>'id_card_replacements','icon'=>'refresh-cw','match'=>'registrar.id-card-replacements.*'],
                ],
            ],
        ],

        // Registrar Employee
        'registrar' => [
            [
                'group_key' => 'registrar_group',
                'icon' => 'graduation-cap',
                'items' => [
                    ['route'=>'registrar.employee.students.index','key'=>'students','icon'=>'graduation-cap','match'=>'registrar.employee.students.*'],
                    ['route'=>'registrar.id-card-replacements.index','key'=>'id_card_replacements','icon'=>'refresh-cw','match'=>'registrar.id-card-replacements.*'],
                ],
            ],
        ],

        // Finance Manager
        'finance_manager' => [
            [
                'group_key' => 'finance_group',
                'icon' => 'wallet',
                'items' => [
                    ['route'=>'finance.invoices.index','key'=>'invoices','icon'=>'receipt','match'=>'finance.invoices.*'],
                    ['route'=>'finance.payments.index','key'=>'payments','icon'=>'wallet','match'=>'finance.payments.*'],
                ],
            ],
        ],

        // Finance Employee
        'finance' => [
            [
                'group_key' => 'finance_group',
                'icon' => 'wallet',
                'items' => [
                    [
                        'route' => 'finance.employee.invoices.index',
                        'key' => 'invoices',
                        'icon' => 'receipt',
                        'match' => 'finance.employee.invoices.*',
                    ],
                    [
                        'route' => 'finance.employee.payments.index',
                        'key' => 'payments',
                        'icon' => 'wallet',
                        'match' => 'finance.employee.payments.*',
                    ],
                ],
            ],
        ],

        // Results Manager
        'results_manager' => [
            [
                'group_key' => 'results_group',
                'icon' => 'award',
                'items' => [
                    ['route'=>'results.results.index','key'=>'results','icon'=>'award','match'=>'results.results.*'],
                    ['route'=>'results.sheet.index','key'=>'result_sheet','icon'=>'chart-bar','match'=>'results.sheet.*'],
                ],
            ],
        ],

        // Results Employee
        'results' => [
            [
                'group_key' => 'results_group',
                'icon' => 'award',
                'items' => [
                    ['route'=>'results.results.index','key'=>'results','icon'=>'award','match'=>'results.results.*'],
                    ['route'=>'results.sheet.index','key'=>'result_sheet','icon'=>'chart-bar','match'=>'results.sheet.*'],
                ],
            ],
        ],
    ];

    // مدير المالية يستخدم قائمة مدير المالية
    $effectiveRole = $isFinanceManager ? 'finance_manager' : $role;

    $groups = $roleGroups[$effectiveRole] ?? [];

    $isReportsActive = request()->routeIs('reports.*');
    $isProfileActive = request()->routeIs('profile.*');
@endphp

<aside id="sidebar" class="sidebar">

    {{-- Brand --}}
    <div class="sidebar-brand">
        <img
            src="{{ app(\App\Services\SettingsService::class)->get('app.logo')
                ? asset('storage/' . app(\App\Services\SettingsService::class)->get('app.logo'))
                : asset('images/logo.png') }}"
            alt="logo"
        >

        <div class="min-w-0 sidebar-brand-text">
            <p class="text-sm font-bold leading-tight truncate">
                {{ app()->getLocale() === 'en'
                    ? app(\App\Services\SettingsService::class)->get('app.name_en')
                    : app(\App\Services\SettingsService::class)->get('app.name') }}
            </p>

            <p class="text-xs text-white/60 mt-0.5 truncate">
                {{ __('navigation.system_name') }}
            </p>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 min-h-0 px-2.5 py-3 space-y-5 overflow-y-auto sidebar-nav">

        {{-- Home --}}
        <div>
            <ul class="space-y-0.5">
                <li>
                    <a href="{{ route($dashboardRoute) }}"
                       class="sidebar-link {{ request()->routeIs($dashboardRoute) ? 'active' : '' }}"
                       title="{{ __('navigation.dashboard') }}">
                        <span class="sidebar-icon">
                            <x-icon name="home" :size="18" />
                        </span>
                        <span class="label">{{ __('navigation.dashboard') }}</span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Admin full menu --}}
        @if($role === 'admin')
            @foreach ($adminMenu as $it)
                @php
                    $active = request()->routeIs($it['match']) ? 'active' : '';
                    $label = __('navigation.' . $it['key']);
                @endphp

                <div class="sidebar-section">
                    <ul class="space-y-0.5">
                        <li>
                            <a href="{{ route($it['route']) }}"
                               class="sidebar-link {{ $active }}"
                               title="{{ $label }}">
                                <span class="sidebar-icon">
                                    <x-icon :name="$it['icon']" :size="18" />
                                </span>
                                <span class="label">{{ $label }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            @endforeach
        @endif

        {{-- Student navigation --}}
        @if($role === 'student')
            <div class="sidebar-section">
                <div class="sidebar-group-title">
                    <span class="sidebar-group-icon">
                        <x-icon name="graduation-cap" :size="13" :stroke-width="2.2" />
                    </span>
                    <span>{{ __('student_portal.student_group') }}</span>
                </div>

                <ul class="space-y-0.5">
                    {{-- Results --}}
                    <li>
                        <a href="{{ route('student.results.index') }}"
                           class="sidebar-link {{ request()->routeIs('student.results.*') ? 'active' : '' }}"
                           title="{{ __('student_portal.results_nav') }}">
                            <span class="sidebar-icon">
                                <x-icon name="award" :size="18" />
                            </span>
                            <span class="label">{{ __('student_portal.results_nav') }}</span>
                        </a>
                    </li>

                    {{-- Finance --}}
                    <li>
                        <a href="{{ route('student.finance.index') }}"
                           class="sidebar-link {{ request()->routeIs('student.finance.*') ? 'active' : '' }}"
                           title="{{ __('student_portal.finance_nav') }}">
                            <span class="sidebar-icon">
                                <x-icon name="wallet" :size="18" />
                            </span>
                            <span class="label">{{ __('student_portal.finance_nav') }}</span>
                        </a>
                    </li>

                    {{-- University ID Card --}}
                    <li>
                        <a href="{{ route('student.id-card.index') }}"
                           class="sidebar-link {{ request()->routeIs('student.id-card.*') ? 'active' : '' }}"
                           title="{{ __('navigation.student_id_card') }}">
                            <span class="sidebar-icon">
                                <x-icon name="credit-card" :size="18" />
                            </span>
                            <span class="label">{{ __('navigation.student_id_card') }}</span>
                        </a>
                    </li>

                    {{-- Certificates and Letters --}}
                    <li>
                        <a href="{{ route('student.certificates.index') }}"
                           class="sidebar-link {{ request()->routeIs('student.certificates.*') ? 'active' : '' }}"
                           title="{{ app()->getLocale() === 'en' ? 'Certificates & Letters' : 'الشهادات والإفادات' }}">
                            <span class="sidebar-icon">
                                <x-icon name="file-text" :size="18" />
                            </span>
                            <span class="label">
                                {{ app()->getLocale() === 'en' ? 'Certificates & Letters' : 'الشهادات والإفادات' }}
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        @endif

        {{-- Role groups --}}
        @foreach ($groups as $group)
            <div class="sidebar-section">
                <div class="sidebar-group-title">
                    <span class="sidebar-group-icon">
                        <x-icon :name="$group['icon']" :size="13" :stroke-width="2.2" />
                    </span>
                    <span>{{ __('navigation.' . $group['group_key']) }}</span>
                </div>

                <ul class="space-y-0.5">
                    @foreach ($group['items'] as $it)
                        @php
                            $active = request()->routeIs($it['match']) ? 'active' : '';
                            $label = __('navigation.' . $it['key']);
                        @endphp

                        <li>
                            <a href="{{ route($it['route']) }}"
                               class="sidebar-link {{ $active }}"
                               title="{{ $label }}">
                                <span class="sidebar-icon">
                                    <x-icon :name="$it['icon']" :size="18" />
                                </span>
                                <span class="label">{{ $label }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach

        {{-- Reports --}}
        @if(in_array($role, ['admin','registrar_manager','registrar','results_manager','results']) || $isFinanceManager)
            <div class="sidebar-section sidebar-section-reports">
                <div class="sidebar-group-title">
                    <span class="sidebar-group-icon">
                        <x-icon name="chart-bar" :size="13" :stroke-width="2.2" />
                    </span>
                    <span>{{ __('navigation.reports_group') }}</span>
                </div>

                <ul class="space-y-0.5">
                    <li>
                        <a href="{{ route('reports.index') }}"
                           class="sidebar-link {{ $isReportsActive ? 'active' : '' }}"
                           title="{{ __('navigation.reports') }}">
                            <span class="sidebar-icon">
                                <x-icon name="chart-bar" :size="18" />
                            </span>
                            <span class="label">{{ __('navigation.reports') }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        @endif

        {{-- Bottom section --}}
        <div class="mt-auto pt-3 border-t border-white/10 space-y-3">

            {{-- Admin group --}}
            @if($role === 'admin')
                <div class="sidebar-section">
                    <div class="sidebar-group-title">
                        <span class="sidebar-group-icon">
                            <x-icon name="settings" :size="13" :stroke-width="2.2" />
                        </span>
                        <span>{{ __('navigation.admin_group') }}</span>
                    </div>

                    <ul class="space-y-0.5">
                        @foreach($adminGroup as $it)
                            @php
                                $active = request()->routeIs($it['match']) ? 'active' : '';
                                $label = __('navigation.' . $it['key']);
                            @endphp

                            <li>
                                <a href="{{ route($it['route']) }}"
                                   class="sidebar-link {{ $active }}"
                                   title="{{ $label }}">
                                    <span class="sidebar-icon">
                                        <x-icon :name="$it['icon']" :size="18" />
                                    </span>
                                    <span class="label">{{ $label }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- My Profile --}}
            <div class="sidebar-section">
                <ul class="space-y-0.5">
                    <li>
                        <a href="{{ route('profile.edit') }}"
                           class="sidebar-link {{ $isProfileActive ? 'active' : '' }}"
                           title="{{ __('navigation.my_profile') }}">
                            <span class="sidebar-icon">
                                <x-icon name="user" :size="18" />
                            </span>
                            <span class="label">{{ __('navigation.my_profile') }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Footer --}}
    <div class="sidebar-footer flex-shrink-0">
        <div class="sidebar-footer-content">
            <div class="sidebar-footer-avatar">
                {{ mb_strtoupper(mb_substr($user?->name ?? 'U', 0, 1)) }}
            </div>

            <div class="sidebar-footer-info min-w-0">
                <p class="text-xs font-semibold text-white/90 truncate">
                    {{ $user?->name }}
                </p>

                <p class="text-[10px] text-white/60 truncate">
                    {{ $user?->email }}
                </p>

                <p class="text-[10px] text-white/50 truncate">
                    <x-icon name="award" :size="10" class="inline" />
                    {{ $user?->role?->label() }}
                </p>
            </div>
        </div>
    </div>
</aside>
