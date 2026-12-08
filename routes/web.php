<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Registrar\ProgramController;
use App\Http\Controllers\Registrar\CourseController;
use App\Http\Controllers\Registrar\StudentController;
use App\Http\Controllers\Registrar\RegistrationController;
use App\Http\Controllers\Finance\InvoiceController;
use App\Http\Controllers\Finance\PaymentController;
use App\Http\Controllers\Results\ResultController;
use App\Http\Controllers\Results\ResultSheetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Student\StudentPortalController;
use App\Http\Controllers\Student\StudentPasswordController;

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
            && auth()->loginUsingId($user->id, $request->boolean('remember'));
    } else {
        $student = \App\Models\Student::query()
            ->where('student_number', $identifier)
            ->whereNotNull('user_id')
            ->first();

        $user = $student?->user;

        $authenticated = $user
            && $user->role === UserRole::Student
            && Hash::check($data['password'], $user->password)
            && auth()->loginUsingId($user->id, $request->boolean('remember'));
    }

    if ($authenticated) {
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    return back()
        ->withErrors(['login' => 'بيانات الدخول غير صحيحة'])
        ->onlyInput('login');
})->middleware('throttle:login')->name('login.attempt');

Route::post('/logout', function (Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

Route::get('locale/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'], true)) session(['locale' => $locale]);
    return back();
})->name('locale.switch');

Route::get('api/notifications', function () {
    $items = [];
    $total = 0;
    $sources = [
        ['App\\Models\\Student', 'created_at', 'new', 'graduation-cap', 'طالب جديد هذا الأسبوع', 'registrar.students.index'],
        ['App\\Models\\Invoice', 'status', 'unpaid', 'receipt', 'فاتورة غير مدفوعة', 'finance.invoices.index'],
        ['App\\Models\\Payment', 'status', 'pending', 'wallet', 'دفعة معلّقة', 'finance.payments.index'],
    ];
    foreach ($sources as $s) {
        $model = $s[0]; $col = $s[1]; $val = $s[2]; $icon = $s[3]; $label = $s[4]; $routeName = $s[5];
        if (!class_exists($model)) continue;
        try {
            $q = $model::query();
            $c = $val === 'new' ? $q->where($col, '>=', now()->subDays(7))->count() : $q->where($col, $val)->count();
            if ($c > 0) {
                $items[] = ['icon' => $icon, 'text' => "$c $label", 'url' => route($routeName), 'count' => $c];
                $total += $c;
            }
        } catch (\Throwable $e) {}
    }
    return response()->json(['items' => $items, 'total' => $total]);
})->middleware(['auth', 'active', 'role:admin,registrar,finance'])->name('api.notifications');

// ─── Landing Page (public) ─────────────────────────────────────
Route::get('/', [\App\Http\Controllers\LandingController::class, 'index'])->name('landing');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
        Route::get('change-password', [StudentPasswordController::class, 'edit'])->name('password.edit');
        Route::patch('change-password', [StudentPasswordController::class, 'update'])->name('password.update');

        Route::get('results', [StudentPortalController::class, 'results'])->name('results.index');
        Route::get('finance', [StudentPortalController::class, 'finance'])->name('finance.index');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('index');
            Route::get('{key}/edit', [SettingController::class, 'edit'])->name('edit');
            Route::put('{key}', [SettingController::class, 'update'])->name('update');
        });
        Route::post('users/{user}/finance-manager', [UserController::class, 'assignFinanceManager'])
            ->name('users.assign-finance-manager');
        Route::delete('users/{user}/finance-manager', [UserController::class, 'revokeFinanceManager'])
            ->name('users.revoke-finance-manager');
        Route::resource('users', UserController::class);
        Route::patch('users/{user}/toggle', [UserController::class, 'toggleActive'])->name('users.toggle');
        Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    });

    Route::middleware('role:admin,registrar')->prefix('registrar')->name('registrar.')->group(function () {
        Route::resource('programs', ProgramController::class);
        Route::resource('courses', CourseController::class);
        Route::resource('students', StudentController::class);
        Route::post('students/{id}/restore', [StudentController::class, 'restore'])->name('students.restore');
        Route::delete('students/{id}/force', [StudentController::class, 'forceDestroy'])->name('students.force-destroy');
        Route::resource('registrations', RegistrationController::class);
    });

    Route::middleware('role:admin,finance')->prefix('finance')->name('finance.')->group(function () {
        Route::get('students/lookup', [InvoiceController::class, 'lookupStudent'])->name('students.lookup');
        Route::resource('invoices', InvoiceController::class);
        Route::resource('payments', PaymentController::class);
        Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
    });

    Route::middleware('role:admin,results')->prefix('results')->name('results.')->group(function () {
        Route::resource('results', ResultController::class);
        Route::post('results/{result}/publish', [ResultController::class, 'publish'])->name('results.publish');
        Route::post('results/{result}/unpublish', [ResultController::class, 'unpublish'])->name('results.unpublish');
        Route::get('sheet', [ResultSheetController::class, 'index'])->name('sheet.index');
        Route::get('sheet/show', [ResultSheetController::class, 'sheet'])->name('sheet.show');
    });

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Reports\ReportController::class, 'index'])->name('index');

        Route::middleware('role:admin,results')->group(function () {
            Route::get('student-transcript', [\App\Http\Controllers\Reports\ReportController::class, 'studentTranscriptIndex'])->name('student-transcript.index');
            Route::get('student-transcript/{student}', [\App\Http\Controllers\Reports\ReportController::class, 'studentTranscriptShow'])->name('student-transcript.show');
            Route::get('student-transcript/{student}/excel', [\App\Http\Controllers\Reports\ReportController::class, 'studentTranscriptExcel'])->name('student-transcript.excel');
            Route::get('student-transcript/{student}/pdf', [\App\Http\Controllers\Reports\ReportController::class, 'studentTranscriptPdf'])->name('student-transcript.pdf');
        });

        Route::middleware('role:admin,registrar')->group(function () {
            Route::get('semester-registrations', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRegistrationsIndex'])->name('semester-registrations.index');
            Route::get('semester-registrations/{semester}', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRegistrationsShow'])->name('semester-registrations.show');
            Route::get('semester-registrations/{semester}/excel', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRegistrationsExcel'])->name('semester-registrations.excel');
            Route::get('semester-registrations/{semester}/pdf', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRegistrationsPdf'])->name('semester-registrations.pdf');
        });

        Route::middleware('role:admin,finance')->group(function () {
            Route::get('student-financial', [\App\Http\Controllers\Reports\ReportController::class, 'studentFinancialIndex'])->name('student-financial.index');
            Route::get('student-financial/{student}', [\App\Http\Controllers\Reports\ReportController::class, 'studentFinancialShow'])->name('student-financial.show');
            Route::get('student-financial/{student}/excel', [\App\Http\Controllers\Reports\ReportController::class, 'studentFinancialExcel'])->name('student-financial.excel');
            Route::get('student-financial/{student}/pdf', [\App\Http\Controllers\Reports\ReportController::class, 'studentFinancialPdf'])->name('student-financial.pdf');

            Route::get('semester-revenue', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRevenueIndex'])->name('semester-revenue.index');
            Route::get('semester-revenue/{semester}', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRevenueShow'])->name('semester-revenue.show');
            Route::get('semester-revenue/{semester}/excel', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRevenueExcel'])->name('semester-revenue.excel');
            Route::get('semester-revenue/{semester}/pdf', [\App\Http\Controllers\Reports\ReportController::class, 'semesterRevenuePdf'])->name('semester-revenue.pdf');
        });

        Route::middleware('role:admin')->group(function () {
            Route::get('general-statistics', [\App\Http\Controllers\Reports\ReportController::class, 'generalStatisticsShow'])->name('general-statistics.show');
            Route::get('general-statistics/excel', [\App\Http\Controllers\Reports\ReportController::class, 'generalStatisticsExcel'])->name('general-statistics.excel');
            Route::get('general-statistics/pdf', [\App\Http\Controllers\Reports\ReportController::class, 'generalStatisticsPdf'])->name('general-statistics.pdf');
        });
    });
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [\App\Http\Controllers\ProfileController::class, 'changePassword'])->name('profile.password');
    Route::patch('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

// ─── Phase G2: Password reset routes ──────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');
});

// ─── G3-Fix: admin/users reset-password-form (standalone) ───
Route::middleware(['auth', 'active', 'role:admin'])->get('admin/users/{user}/reset-password-form', [\App\Http\Controllers\Admin\UserController::class, 'showResetPasswordForm'])->name('admin.users.reset-password-form');
