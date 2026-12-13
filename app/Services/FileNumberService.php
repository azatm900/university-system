<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Program;
use App\Models\Semester;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class FileNumberService
{
    public function __construct(protected SettingsService $settings) {}

    public function nextStudentNumber(Program $program, ?int $year = null): string
    {
        $year ??= (int) now()->format('Y');

        return $this->generate(
            type: 'student',
            tokens: [
                'YEAR' => $year,
                'PROGRAM_CODE' => $this->codeFor($program->code ?? $program->name),
            ],
            model: Student::class,
            column: 'student_number',
        );
    }

    public function nextInvoiceNumber(Semester $semester, ?int $year = null): string
    {
        $year ??= (int) now()->format('Y');

        return $this->generate(
            type: 'invoice',
            tokens: [
                'YEAR' => $year,
                'SEMESTER_CODE' => $this->codeFor($semester->code ?? $semester->name),
            ],
            model: Invoice::class,
            column: 'invoice_number',
        );
    }

    public function nextReceiptNumber(?int $year = null): string
    {
        $year ??= (int) now()->format('Y');

        return $this->generate(
            type: 'receipt',
            tokens: ['YEAR' => $year],
            model: Payment::class,
            column: 'receipt_number',
        );
    }

    public function generate(
        string $type,
        array $tokens,
        string $model,
        string $column
    ): string {
        $format = $this->settings->get("file_number.{$type}_format");

        if (! $format) {
            throw new RuntimeException(
                "No format configured for [file_number.{$type}_format]."
            );
        }

        $template = $format;

        foreach ($tokens as $name => $value) {
            $template = str_replace(
                '{' . $name . '}',
                (string) $value,
                $template
            );
        }

        if (! preg_match('/\{SEQ(?::(\d+))?\}/', $template, $matches)) {
            return $template;
        }

        $pad = (int) ($matches[1] ?? 4);
        $seqToken = $matches[0];
        $seqPosition = strpos($template, $seqToken);

        if ($seqPosition === false) {
            return $template;
        }

        $prefix = substr($template, 0, $seqPosition);
        $suffix = substr(
            $template,
            $seqPosition + strlen($seqToken)
        );

        return DB::transaction(function () use (
            $model,
            $column,
            $prefix,
            $suffix,
            $pad
        ) {
            $query = $model::query();

            // تضمين السجلات المحذوفة منطقياً إن كان الموديل يدعم SoftDeletes.
            if (method_exists($model, 'bootSoftDeletes')) {
                $query->withTrashed();
            }

            $numbers = $query
                ->where($column, 'like', $prefix . '%' . $suffix)
                ->lockForUpdate()
                ->pluck($column);

            $maxSequence = 0;

            foreach ($numbers as $number) {
                $number = (string) $number;

                if (! str_starts_with($number, $prefix)) {
                    continue;
                }

                if ($suffix !== '' && ! str_ends_with($number, $suffix)) {
                    continue;
                }

                $middleLength = strlen($number)
                    - strlen($prefix)
                    - strlen($suffix);

                if ($middleLength <= 0) {
                    continue;
                }

                $middle = substr(
                    $number,
                    strlen($prefix),
                    $middleLength
                );

                if (! ctype_digit($middle)) {
                    continue;
                }

                $maxSequence = max($maxSequence, (int) $middle);
            }

            $next = $maxSequence + 1;

            return $prefix
                . str_pad((string) $next, $pad, '0', STR_PAD_LEFT)
                . $suffix;
        }, 3);
    }

    protected function codeFor(?string $value): string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return 'GEN';
        }

        $code = strtoupper(
            substr(
                preg_replace('/[^A-Za-z0-9]/', '', $value),
                0,
                4
            )
        );

        return $code !== '' ? $code : 'GEN';
    }
}
