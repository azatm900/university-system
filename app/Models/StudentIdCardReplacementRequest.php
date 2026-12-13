<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentIdCardReplacementRequest extends Model
{
    protected $fillable = [
        'student_id',
        'student_id_card_id',
        'pending_card_id',
        'reason',
        'details',
        'status',
        'approved_by',
        'reviewed_at',
        'review_notes',
        'new_student_id_card_id',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function studentIdCard(): BelongsTo
    {
        return $this->belongsTo(StudentIdCard::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function newStudentIdCard(): BelongsTo
    {
        return $this->belongsTo(
            StudentIdCard::class,
            'new_student_id_card_id'
        );
    }

    public function pendingCard(): BelongsTo
    {
        return $this->belongsTo(
            StudentIdCard::class,
            'pending_card_id'
        );
    }
}