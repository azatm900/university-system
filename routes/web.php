<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Registrar\AdmissionApplicationEmailController;
use App\Http\Controllers\Registrar\EmployeeAdmissionApplicationController;
use App\Http\Controllers\AdmissionApplicationController;
use App\Http\Controllers\Student\StudentCertificateRequestController;
use App\Http\Controllers\Student\StudentIdCardReplacementRequestController;
use App\Http\Controllers\Registrar\StudentIdCardReplacementReviewController;
use App\Http\Controllers\Admin\SemesterController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Registrar\ProgramController;
use App\Http\Controllers\Registrar\CourseController;
use App\Http\Controllers\Registrar\StudentController;
use App\Http\Controllers\Registrar\BatchController;
use App\Http\Controllers\Registrar\FeeScheduleController;
use App\Http\Controllers\Registrar\RegistrationController;
use App\Http\Controllers\Registrar\EmployeeStudentController;
use App\Http\Controllers\Registrar\EmployeeDashboardController;
use App\Http\Controllers\Finance\InvoiceController;
use App\Http\Controllers\Finance\PaymentController;
use App\Http\Controllers\Finance\EmployeePaymentController;
use App\Http\Controllers\Finance\EmployeeInvoiceController;
use App\Http\Controllers\Finance\EmployeeDashboardController as FinanceEmployeeDashboardController;
use App\Http\Controllers\Results\ResultController;
use App\Http\Controllers\Results\ResultSheetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Student\StudentPortalController;
use App\Http\Controllers\Student\StudentPasswordController;
use App\Http\Controllers\Student\StudentIdCardController;
use App\Http\Controllers\StudentIdCardVerificationController;


Route::get('/admission/apply', [AdmissionApplicationController::class, 'create'])
    ->name('admissions.create');

Route::post('/admission/apply', [AdmissionApplicationController::class, 'store'])
    ->name('admissions.store');

Route::get('/login', fn () => view('auth.login'))->name('login');

Route::post('/login', function (Request $request) {
    $data = $request->validate([
        'login' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    $identifier = trim($data['login']);

    if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
        $user = User::query()
            ->where('email', $identifier)
            ->where('role', '!=', UserRole::Student->value)
            ->first();

        $authenticated = $user
            && Hash::check($data['password'], $user->password)
            && Auth::loginUsingId($user->id, $request->boolean('remember'));
    } else {
        $student = \App\Models\Student::query()
            ->where('student_number', $identifier)
            ->whereNotNull('user_id')
            ->first();

        $user = $student?->user;

        $authenticated = $user
            && $user->role === UserRole::Student
            && Hash::check($data['password'], $user->password)
            && Auth::loginUsingId($user->id, $request->boolean('remember'));
    }

    if ($authenticated) {
        $request->session()->regenerate();

        // توجيه موظف المالية إلى لوحته المستقلة.
        // مدير المالية يحتفظ بلوحة النظام الحالية.
        if (
            $user->role === UserRole::Finance &&
            ! $user->financeManagerAssignment()->exists()
        ) {
            return redirect()->route('finance.employee.dashboard');
        }

        return redirect()->intended(route('dashboard'));
    }

    return back()
        ->withErrors(['login' => 'بيانات الدخول غير صحيحة'])
        ->onlyInput('login');
})->middleware('throttle:login')->name('login.attempt');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

Route::get('locale/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'], true)) {
        session(['locale' => $locale]);
    }

    return back();
})->name('locale.switch');

// Notifications
Route::get('api/notifications', function (Request $request) {

    // لا نعرض إشعارات الإدارة لموظف المالية العادي.
    if (
        $request->user()->role === UserRole::Finance &&
        ! $request->user()->financeManagerAssignment()->exists()
    ) {
        return response()->json([
            'items' => [],
            'total' => 0,
        ]);
    }

    $items = [];
    $total = 0;

    $sources = [
        ['App\\Models\\Student', 'created_at', 'new', 'graduation-cap', 'طالب جديد هذا الأسبوع', 'registrar.students.index'],
        ['App\\Models\\Invoice', 'status', 'unpaid', 'receipt', 'فاتورة غير مدفوعة', 'finance.invoices.index'],
        ['App\\Models\\Payment', 'status', 'pending', 'wallet', 'دفعة معلّقة', 'finance.payments.index'],
    ];

    foreach ($sources as $s) {
        $model = $s[0];
        $col = $s[1];
        $val = $s[2];
        $icon = $s[3];
        $label = $s[4];
        $routeName = $s[5];

        if (! class_exists($model)) {
            continue;
        }

        try {
            $q = $model::query();

            $c = $val === 'new'
                ? $q->where($col, '>=', now()->subDays(7))->count()
                : $q->where($col, $val)->count();

            if ($c > 0) {
                $items[] = [
                    'icon' => $icon,
                    'text' => "$c $label",
                    'url' => route($routeName),
                    'count' => $c,
                ];

                $total += $c;
            }
        } catch (\Throwable $e) {
        }
    }

    return response()->json([
        'items' => $items,
        'total' => $total,
    ]);
})->middleware([
    'auth',
    'active',
    'role:admin,registrar,finance',
])->name('api.notifications');

// Landing Page
Route::get('/', [\App\Http\Controllers\LandingController::class, 'index'])
    ->name('landing');

// Public Student ID Card Verification
Route::get('/id-card/verify/{token}', [
    StudentIdCardVerificationController::class,
    'show',
])->name('student-id-card.verify');

Route::middleware(['auth', 'active'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Student Portal
    Route::middleware('role:student')
        ->prefix('student')
        ->name('student.')
        ->group(function () {

            Route::get('change-password', [StudentPasswordController::class, 'edit'])
                ->name('password.edit');

            Route::patch('change-password', [StudentPasswordController::class, 'update'])
                ->name('password.update');

            Route::get('results', [StudentPortalController::class, 'results'])
                ->name('results.index');

            Route::get('finance', [StudentPortalController::class, 'finance'])
                ->name('finance.index');
                // Certificate Requests
Route::get('certificates', [
    StudentCertificateRequestController::class, 'index',
])->name('certificates.index');

Route::get('certificates/create', [
    StudentCertificateRequestController::class, 'create',
])->name('certificates.create');

Route::post('certificates', [
    StudentCertificateRequestController::class, 'store',
])->name('certificates.store');

            // University ID Card
            Route::get('id-card', [StudentIdCardController::class, 'index'])
                ->name('id-card.index');

            Route::post('id-card', [StudentIdCardController::class, 'store'])
                ->name('id-card.store');

            // ID Card Replacement Requests
            Route::get('id-card/replacement-request', [
                StudentIdCardReplacementRequestController::class,
                'create',
            ])->name('id-card.replacement.create');

            Route::post('id-card/replacement-request', [
                StudentIdCardReplacementRequestController::class,
                'store',
            ])->name('id-card.replacement.store');

            Route::get('id-card/replacement-requests', [
                StudentIdCardReplacementRequestController::class,
                'index',
            ])->name('id-card.replacement.index');

            Route::get('id-card/download', [StudentIdCardController::class, 'download'])
                ->name('id-card.download');
        });

    // Student ID Card Replacement Review
    // متاحة للمدير العام ومدير وحدة المسجل وموظف المسجل فقط.
    Route::middleware('role:admin,registrar_manager,registrar')
        ->prefix('registrar/id-card-replacements')
        ->name('registrar.id-card-replacements.')
        ->group(function () {

            Route::get('/', [
                StudentIdCardReplacementReviewController::class,
                'index',
            ])->name('index');

            Route::get('/{replacementRequest}', [
                StudentIdCardReplacementReviewController::class,
                'show',
            ])->name('show');

            Route::post('/review', [
                StudentIdCardReplacementReviewController::class,
                'review',
            ])->name('review');
        });

    // Admin
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::prefix('settings')
                ->name('settings.')
                ->group(function () {

                    Route::get('/', [SettingController::class, 'index'])
                        ->name('index');

                    // حفظ قسم إعدادات كامل بصورة مستقلة.
                    Route::put('group/{group}', [SettingController::class, 'updateGroup'])
                        ->name('group.update');

                    Route::get('{key}/edit', [SettingController::class, 'edit'])
                        ->name('edit');

                    Route::put('{key}', [SettingController::class, 'update'])
                        ->name('update');
                });

            // Semester Management
            Route::get('semesters', [SemesterController::class, 'index'])
                ->name('semesters.index');

            Route::get('semesters/create', [SemesterController::class, 'create'])
                ->name('semesters.create');

            Route::post('semesters', [SemesterController::class, 'store'])
                ->name('semesters.store');

            Route::get('semesters/{semester}/edit', [SemesterController::class, 'edit'])
                ->name('semesters.edit');

            Route::put('semesters/{semester}', [SemesterController::class, 'update'])
                ->name('semesters.update');

            Route::patch('semesters/{semester}/activate', [SemesterController::class, 'activate'])
                ->name('semesters.activate');

            Route::post('users/{user}/finance-manager', [UserController::class, 'assignFinanceManager'])
                ->name('users.assign-finance-manager');

            Route::delete('users/{user}/finance-manager', [UserController::class, 'revokeFinanceManager'])
                ->name('users.revoke-finance-manager');

            Route::resource('users', UserController::class);

            Route::patch('users/{user}/toggle', [UserController::class, 'toggleActive'])
                ->name('users.toggle');

            Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])
                ->name('users.reset-password');
        });

    // Registrar Manager / Admin - Existing Routes
    Route::middleware('role:admin,registrar_manager')
        ->prefix('registrar')
        ->name('registrar.')
        ->group(function () {

            Route::resource('programs', ProgramController::class);
            Route::resource('courses', CourseController::class);

            // إدارة الدفعات: المدير العام ومدير وحدة المسجل فقط.
            Route::resource('batches', BatchController::class);

            Route::patch('batches/{batch}/toggle-status', [BatchController::class, 'toggleStatus'])
                ->name('batches.toggle-status');

            // إدارة لوائح الرسوم: المدير العام ومدير وحدة المسجل فقط.
            Route::resource('fee-schedules', FeeScheduleController::class)
                ->only(['index', 'create', 'store', 'show', 'edit', 'update']);

            Route::post('fee-schedules/{feeSchedule}/approve', [FeeScheduleController::class, 'approve'])
                ->name('fee-schedules.approve');

            Route::post('fee-schedules/{feeSchedule}/new-version', [FeeScheduleController::class, 'createNewVersion'])
                ->name('fee-schedules.new-version');

            Route::post('fee-schedules/{feeSchedule}/items', [FeeScheduleController::class, 'storeItem'])
                ->name('fee-schedules.items.store');

            Route::put('fee-schedules/{feeSchedule}/items/{feeItem}', [FeeScheduleController::class, 'updateItem'])
                ->name('fee-schedules.items.update');

            Route::delete('fee-schedules/{feeSchedule}/items/{feeItem}', [FeeScheduleController::class, 'destroyItem'])
                ->name('fee-schedules.items.destroy');

            Route::resource('students', StudentController::class);

            Route::post('students/{id}/restore', [StudentController::class, 'restore'])
                ->name('students.restore');

            Route::delete('students/{id}/force', [StudentController::class, 'forceDestroy'])
                ->name('students.force-destroy');

            Route::resource('registrations', RegistrationController::class);
        });

    // Registrar Employee - Independent Routes
    Route::middleware('role:registrar')
        ->prefix('registrar-employee')
        ->name('registrar.employee.')
        ->group(function () {

            Route::get('dashboard', [EmployeeDashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('students', [EmployeeStudentController::class, 'index'])
                ->name('students.index');

            Route::get('students/create', [EmployeeStudentController::class, 'create'])
                ->name('students.create');

            Route::post('students', [EmployeeStudentController::class, 'store'])
                ->name('students.store');

            Route::get('students/{student}', [EmployeeStudentController::class, 'show'])
                ->name('students.show');

            Route::get('students/{student}/edit', [EmployeeStudentController::class, 'edit'])
                ->name('students.edit');

            Route::put('students/{student}', [EmployeeStudentController::class, 'update'])
                ->name('students.update');

            // إدارة طلبات التقديم الإلكتروني
            Route::prefix('admissions')
                ->name('admissions.')
                ->group(function () {

                    Route::controller(EmployeeAdmissionApplicationController::class)->group(function () {
                        Route::get('/', 'index')->name('index');

                        Route::get('/{application}/documents/{document}', 'document')
                            ->whereNumber('document')
                            ->name('document');

                        Route::get('/{application}', 'show')->name('show');

                        Route::post('/{application}/accept', 'accept')
                            ->name('accept');

                        Route::post('/{application}/reject', 'reject')
                            ->name('reject');
                    });

                    // إعادة إرسال رسائل البريد الفاشلة
                    Route::post(
                        '/email-logs/{emailLog}/retry',
                        [AdmissionApplicationEmailController::class, 'retry']
                    )->name('email-logs.retry');
                });
        });

    // Finance Manager / Admin - Existing Routes
    Route::middleware([
        'role:admin,finance',
        'finance.manager',
    ])
        ->prefix('finance')
        ->name('finance.')
        ->group(function () {

            Route::get('students/lookup', [InvoiceController::class, 'lookupStudent'])
                ->name('students.lookup');

            Route::resource('invoices', InvoiceController::class);
            Route::resource('payments', PaymentController::class);

            Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])
                ->name('payments.receipt');
        });

    // Finance Employee - Independent Routes
    Route::middleware([
        'role:finance',
        \App\Http\Middleware\EnsureFinanceEmployee::class,
    ])
        ->prefix('finance/employee')
        ->name('finance.employee.')
        ->group(function () {

            Route::get('dashboard', [FinanceEmployeeDashboardController::class, 'index'])
                ->name('dashboard');

            // البحث عن الطلاب.
            Route::get('students/lookup', [EmployeePaymentController::class, 'lookupStudent'])
                ->name('students.lookup');

            // إعادة إرسال بيانات دخول الطالب المرتبط بسجله.
            Route::post(
                'students/{student}/resend-account-email',
                [EmployeePaymentController::class, 'resendAccountEmail']
            )->name('students.resend-account-email');

            // عرض الفواتير وتفاصيلها فقط.
            Route::get('invoices', [EmployeeInvoiceController::class, 'index'])
                ->name('invoices.index');

            Route::get('invoices/{invoice}', [EmployeeInvoiceController::class, 'show'])
                ->name('invoices.show');

            // عمليات التحصيل الخاصة بموظف المالية.
            Route::get('payments', [EmployeePaymentController::class, 'index'])
                ->name('payments.index');

            Route::get('payments/create', [EmployeePaymentController::class, 'create'])
                ->name('payments.create');

            Route::post('payments', [EmployeePaymentController::class, 'store'])
                ->name('payments.store');

            Route::get('payments/{payment}/receipt', [EmployeePaymentController::class, 'receipt'])
                ->name('payments.receipt');

            Route::get('payments/{payment}', [EmployeePaymentController::class, 'show'])
                ->name('payments.show');
        });

    // Results
    Route::middleware('role:admin,results')
        ->prefix('results')
        ->name('results.')
        ->group(function () {

            Route::resource('results', ResultController::class);

            Route::post('results/{result}/publish', [ResultController::class, 'publish'])
                ->name('results.publish');

            Route::post('results/{result}/unpublish', [ResultController::class, 'unpublish'])
                ->name('results.unpublish');

            Route::get('sheet', [ResultSheetController::class, 'index'])
                ->name('sheet.index');

            Route::get('sheet/show', [ResultSheetController::class, 'sheet'])
                ->name('sheet.show');
        });

    // Reports
    Route::prefix('reports')
        ->name('reports.')
        ->group(function () {

            Route::get('/', [\App\Http\Controllers\Reports\ReportController::class, 'index'])
                ->name('index');

            Route::middleware('role:admin,results')->group(function () {
                Route::get('student-transcript', [\App\Http\Controllers\Reports\ReportController::class, 'studentTranscriptIndex'])
                    ->name('student-transcript.index');

                Route::get('student-transcript/{student}', [\App\Http\Controllers\Reports\ReportController::class, 'studentTranscriptShow'])
                    ->name('student-transcript.show');

                Route::get('student-transcript/{student}/excel', [\App\Http\Controllers\Reports\ReportController::class, 'studentTranscriptExcel'])
                    ->name('student-transcript.excel');

                Route::get('student-transcript/{student}/pdf', [\App\Http\Controllers\Reports\ReportController::class, 'studentTranscriptPdf'])
                    ->name('student-transcript.pdf');
            });

            Route::middleware('role:admin,registrar_manager,registrar')->group(function () {
                Route::get('semester-registrations', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRegistrationsIndex'])
                    ->name('semester-registrations.index');

                Route::get('semester-registrations/{semester}', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRegistrationsShow'])
                    ->name('semester-registrations.show');

                Route::get('semester-registrations/{semester}/excel', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRegistrationsExcel'])
                    ->name('semester-registrations.excel');

                Route::get('semester-registrations/{semester}/pdf', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRegistrationsPdf'])
                    ->name('semester-registrations.pdf');
            });

            // التقارير المالية للمدير العام أو مدير المالية المعيّن فقط.
            Route::middleware([
                'role:admin,finance',
                'finance.manager',
            ])->group(function () {

                Route::get('student-financial', [\App\Http\Controllers\Reports\ReportController::class, 'studentFinancialIndex'])
                    ->name('student-financial.index');

                Route::get('student-financial/{student}', [\App\Http\Controllers\Reports\ReportController::class, 'studentFinancialShow'])
                    ->name('student-financial.show');

                Route::get('student-financial/{student}/excel', [\App\Http\Controllers\Reports\ReportController::class, 'studentFinancialExcel'])
                    ->name('student-financial.excel');

                Route::get('student-financial/{student}/pdf', [\App\Http\Controllers\Reports\ReportController::class, 'studentFinancialPdf'])
                    ->name('student-financial.pdf');

                Route::get('semester-revenue', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRevenueIndex'])
                    ->name('semester-revenue.index');

                Route::get('semester-revenue/{semester}', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRevenueShow'])
                    ->name('semester-revenue.show');

                Route::get('semester-revenue/{semester}/excel', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRevenueExcel'])
                    ->name('semester-revenue.excel');

                Route::get('semester-revenue/{semester}/pdf', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRevenuePdf'])
                    ->name('semester-revenue.pdf');
            });

            Route::middleware('role:admin')->group(function () {
                Route::get('general-statistics', [\App\Http\Controllers\Reports\ReportController::class, 'generalStatisticsShow'])
                    ->name('general-statistics.show');

                Route::get('general-statistics/excel', [\App\Http\Controllers\Reports\ReportController::class, 'generalStatisticsExcel'])
                    ->name('general-statistics.excel');

                Route::get('general-statistics/pdf', [\App\Http\Controllers\Reports\ReportController::class, 'generalStatisticsPdf'])
                    ->name('general-statistics.pdf');
            });
        });
});

// Profile
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])
        ->name('profile.update');

    Route::get('/profile/password', [\App\Http\Controllers\ProfileController::class, 'changePassword'])
        ->name('profile.password');

    Route::patch('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');
});

// Password reset routes
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])
        ->name('password.request');

    Route::post('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->name('password.email');

    Route::get('/reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])
        ->name('password.update');
});

// Admin reset-password-form
Route::middleware(['auth', 'active', 'role:admin'])
    ->get(
        'admin/users/{user}/reset-password-form',
        [\App\Http\Controllers\Admin\UserController::class, 'showResetPasswordForm']
    )
    ->name('admin.users.reset-password-form');
