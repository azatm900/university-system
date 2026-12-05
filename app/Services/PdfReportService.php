<?php

namespace App\Services;

use Illuminate\Http\Response;
use Omaralalwi\Gpdf\Gpdf;
use RuntimeException;

class PdfReportService
{
    public function __construct(private Gpdf $gpdf)
    {
    }

    public function download(string $view, array $data, string $filename): Response
    {
        $safeFilename = str_replace(
            ["\r", "\n", '"'],
            '',
            basename($filename)
        );

        if ($safeFilename === '') {
            throw new RuntimeException('Invalid PDF filename.');
        }

        $html = view($view, $data)->render();

        $pdf = $this->gpdf->generate($html);

        if (!is_string($pdf) || !str_starts_with($pdf, '%PDF-')) {
            throw new RuntimeException('PDF generation failed.');
        }

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $safeFilename . '"',
            'Content-Length' => (string) strlen($pdf),
        ]);
    }
}