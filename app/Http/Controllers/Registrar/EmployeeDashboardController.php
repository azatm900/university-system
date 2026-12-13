<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\Student;

class EmployeeDashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();

        $activeStudents = Student::where('status', 'active')->count();

        $recentStudents = Student::with('program')
            ->latest()
            ->take(8)
            ->get();

        return view('registrar.registrations.employee.dashboard', compact(
            'totalStudents',
            'activeStudents',
            'recentStudents'
        ));
    }
}