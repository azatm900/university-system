<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdmissionApplication extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'national_id',
        'date_of_birth',
        'gender',
        'phone',
        'address',
        'next_of_kin_name',
        'next_of_kin_phone',
        'mother_name',
        'mother_phone',
        'state',
        'district',
        'block',
        'occupation',
        'appointment_date',
        'program_id',
        'batch_id',
        'documents',
        'status',
        'decided_by',
        'decided_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'appointment_date' => 'date',
            'documents' => 'array',
            'decided_at' => 'datetime',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function emailLogs(): HasMany
    {
        return $this->hasMany(AdmissionApplicationEmailLog::class, 'admission_application_id');
    }
}
