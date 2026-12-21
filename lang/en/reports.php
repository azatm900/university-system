<?php

return [
    'title'    => 'Reports',
    'subtitle' => 'Reports and statistics',

    'student_transcript'          => 'Student Transcript',
    'student_transcript_desc'     => 'Student grade record with cumulative GPA',
    'semester_registrations'      => 'Semester Registrations',
    'semester_registrations_desc' => 'All registrations for a semester',
    'student_financial'           => 'Student Financial',
    'student_financial_desc'      => 'Invoices, payments and balance',
    'semester_revenue'            => 'Semester Revenue',
    'semester_revenue_desc'       => 'Total payments by method',
    'general_statistics'          => 'General Statistics',
    'general_statistics_desc'     => 'System-wide overview',

    'general_statistics_page' => [
        'title' => 'General Statistics',
        'subtitle' => 'An overview of the system academic and financial indicators.',
        'back' => 'Reports',
        'export_excel' => 'Export Excel',
        'export_pdf' => 'Export PDF',

        'groups' => [
            'students_programs' => 'Students and Academic Programs',
            'courses_semesters' => 'Courses, Semesters and Registrations',
            'academic_results' => 'Academic Results',
            'invoices_payments' => 'Invoices and Payments',
        ],

        'statistics' => [
            'students_total' => 'Total Students',
            'students_active' => 'Active Students',
            'programs_total' => 'Total Programs',
            'programs_active' => 'Active Programs',
            'courses_total' => 'Total Courses',
            'courses_active' => 'Active Courses',
            'semesters_total' => 'Total Semesters',
            'semesters_active' => 'Active Semesters',
            'registrations_total' => 'Total Registrations',
            'results_total' => 'Total Results',
            'results_published' => 'Published Results',
            'invoices_total' => 'Total Invoices',
            'invoices_unpaid' => 'Unpaid Invoices',
            'payments_total' => 'Number of Payments',
            'payments_sum' => 'Total Payments (Amount)',
            'invoices_billed_sum' => 'Total Invoiced (Amount)',
            'invoices_paid_sum' => 'Total Paid (Amount)',
        ],
    ],

    'actions' => [
        'view'  => 'View',
        'excel' => 'Excel',
        'pdf'   => 'PDF',
    ],
];
