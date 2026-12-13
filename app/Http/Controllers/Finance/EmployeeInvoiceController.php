<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Semester;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeInvoiceController extends Controller
{
    /**
     * عرض الفواتير والمستحقات لموظف المالية.
     */
    public function index(Request $request): View
    {
        $query = Invoice::with([
            'student.user',
            'semester',
        ]);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('student.user', function ($sq) use ($search) {
                        $sq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($studentNumber = $request->input('student_number')) {
            $query->whereHas('student', function ($sq) use ($studentNumber) {
                $sq->where('student_number', 'like', "%{$studentNumber}%")
                    ->orWhereHas('user', function ($uq) use ($studentNumber) {
                        $uq->where('name', 'like', "%{$studentNumber}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('semester_id')) {
            $query->where('semester_id', $request->input('semester_id'));
        }

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->input('student_id'));
        }

        $invoices = $query
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $students = Student::with('user')
            ->orderBy('student_number')
            ->get();

        $semesters = Semester::orderByDesc('start_date')->get();

        return view(
            'finance.employee.invoices.index',
            compact('invoices', 'students', 'semesters')
        );
    }

    /**
     * عرض تفاصيل الفاتورة وسجل تحصيلاتها فقط.
     */
    public function show(Invoice $invoice): View
    {
        $invoice->load([
            'student.user',
            'semester',
            'payments.receiver',
        ]);

        return view(
            'finance.employee.invoices.show',
            compact('invoice')
        );
    }
}
