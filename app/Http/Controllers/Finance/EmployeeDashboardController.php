<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\SettingsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // الفواتير التي تحتاج إلى تحصيل.
        $pendingInvoices = Invoice::query()
            ->whereIn('status', ['unpaid', 'partial']);

        $unpaidInvoicesCount = (clone $pendingInvoices)
            ->where('status', 'unpaid')
            ->count();

        $partialInvoicesCount = (clone $pendingInvoices)
            ->where('status', 'partial')
            ->count();

        // إجمالي المبالغ المتبقية في الفواتير غير الملغاة.
        $outstandingInvoices = Invoice::query()
            ->where('status', '!=', 'cancelled')
            ->get(['total', 'paid_amount']);

        $outstandingTotal = (float) $outstandingInvoices->sum(
            fn ($invoice) => max(
                0,
                (float) $invoice->total - (float) $invoice->paid_amount
            )
        );

        // التحصيلات التي استلمها الموظف الحالي فقط.
        $employeePayments = Payment::query()
            ->where('received_by', $user->id);

        $paymentsCount = (clone $employeePayments)->count();

        $paymentsTotal = (float) (clone $employeePayments)
            ->sum('amount');

        // آخر عمليات التحصيل التي نفذها الموظف.
        $recentPayments = (clone $employeePayments)
            ->with([
                'invoice.student.user',
                'receiver',
            ])
            ->latest('payment_date')
            ->latest('id')
            ->take(8)
            ->get();

        $stats = [
            'unpaid_invoices' => $unpaidInvoicesCount,
            'partial_invoices' => $partialInvoicesCount,
            'payments_count' => $paymentsCount,
            'payments_total' => $paymentsTotal,
            'outstanding_total' => $outstandingTotal,
        ];

        $settings = app(SettingsService::class);

        $currency = $settings->get('finance.currency', 'SDG');
        $currencySymbol = $settings->get('finance.currency_symbol', '');

        return view('finance.employee.dashboard.index', compact(
            'stats',
            'recentPayments',
            'currency',
            'currencySymbol'
        ));
    }
}
