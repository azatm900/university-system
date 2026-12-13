<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentIdCard extends Model
{
    protected $fillable = [
        'student_id',
        'active_student_id',
        'semester_id',
        'token',
        'status',
        'issued_at',
        'expires_at',
        'replacement_reason',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function activeStudent(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'active_student_id');
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function replacementRequests(): HasMany
    {
        return $this->hasMany(
            StudentIdCardReplacementRequest::class
        );
    }

    public function pendingReplacementRequests(): HasMany
    {
        return $this->replacementRequests()
            ->where('status', 'pending');
    }
}
