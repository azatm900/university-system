<?php

namespace App\Models;

use App\Enums\StudentGender;
use App\Enums\StudentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        // Core fields
        'user_id',
        'program_id',
        'batch_id',
        'level',
        'student_number',
        'email',
        'national_id',
        'date_of_birth',
        'gender',
        'phone',
        'address',
        'enrollment_date',
        'project_defended_at',
        'status',

        // Contacts
        'next_of_kin_name',
        'next_of_kin_phone',
        'mother_name',
        'mother_phone',

        // Form 111 fields
        'full_name',
        'occupation',
        'appointment_date',
        'state',
        'district',
        'block',
        'certificate_type',
        'certificate_date',
        'certificate_score',
        'academic_notes',

        // Financial information
        'registration_fee',
        'registration_fee_words',
        'tuition_fee',
        'tuition_fee_words',
        'registration_receipt_no',
        'tuition_receipt_no',
        'accountant_name',
        'registrar_name',
        'photo',

        // Finance status
        'finance_status',
    ];

    protected function casts(): array
    {
        return [
            'gender' => StudentGender::class,
            'status' => StudentStatus::class,
            'date_of_birth' => 'date',
            'enrollment_date' => 'date',
            'project_defended_at' => 'date',
            'appointment_date' => 'date',
            'certificate_date' => 'date',
            'registration_fee' => 'decimal:2',
            'tuition_fee' => 'decimal:2',
        ];
    }

    // Relations

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function results(): HasManyThrough
    {
        return $this->hasManyThrough(
            Result::class,
            Registration::class,
            'student_id',
            'registration_id',
            'id',
            'id'
        );
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function idCards(): HasMany
    {
        return $this->hasMany(StudentIdCard::class);
    }

    public function idCardReplacementRequests(): HasMany
    {
        return $this->hasMany(StudentIdCardReplacementRequest::class);
    }

    // Certificate requests

    public function certificateRequests(): HasMany
    {
        return $this->hasMany(CertificateRequest::class);
    }

    // Scopes

    public function scopeActive($query)
    {
        return $query->where('status', StudentStatus::Active->value);
    }

    public function scopeInProgram($query, int $programId)
    {
        return $query->where('program_id', $programId);
    }

    public function scopePendingFinance($query)
    {
        return $query->where('finance_status', 'pending');
    }

    public function scopePaidFinance($query)
    {
        return $query->where('finance_status', 'paid');
    }

    public function scopePartialFinance($query)
    {
        return $query->where('finance_status', 'partial');
    }

    // Accessors

    public function getFinanceStatusLabelAttribute(): string
    {
        return match ($this->finance_status) {
            'paid' => 'مدفوع',
            'partial' => 'مدفوع جزئياً',
            'waived' => 'معفى',
            default => 'معلق',
        };
    }

    public function isFinancePending(): bool
    {
        return $this->finance_status === 'pending';
    }

    public function getDisplayNameAttribute(): string
    {
        return filled($this->full_name)
            ? $this->full_name
            : ($this->user?->name ?? '—');
    }
}
