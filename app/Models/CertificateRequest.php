<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CertificateRequest extends Model
{
    protected $fillable = [
        'student_id',
        'certificate_type',
        'certificate_language',
        'quantity_ar',
        'quantity_en',
        'english_first_name',
        'english_second_name',
        'english_third_name',
        'english_fourth_name',
        'graduation_certificate_type',
        'payment_notice_path',
        'identity_document_path',
        'status',
        'student_notes',
        'staff_notes',
        'processed_by',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity_ar' => 'integer',
            'quantity_en' => 'integer',
            'processed_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}