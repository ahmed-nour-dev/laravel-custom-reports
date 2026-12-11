<?php

declare(strict_types=1);

namespace AhmedNour\CustomReports\Services;

use AhmedNour\CustomReports\Contracts\ReportPdfRenderer;
use AhmedNour\CustomReports\Data\ExportResult;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\HeaderUtils;

/**
 * Renders an ExportResult as a downloadable PDF.
 */
final readonly class ReportPdfExporter
{
    public function __construct(private ReportPdfRenderer $renderer) {}

    /**
     * Generate a PDF response from the given export result.
     *
     * @param  string  $filename  The download filename (without extension).
     */
    public function download(ExportResult $result, string $filename = 'report'): Response
    {
        $filename = str_replace(['/', '\\', '%'], '-', $filename);

        return new Response($this->output($result), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => HeaderUtils::makeDisposition(HeaderUtils::DISPOSITION_ATTACHMENT, $filename.'.pdf', Str::ascii($filename).'.pdf'),
        ]);
    }

    /** The PDF's bytes, for a background export written to a file. */
    public function output(ExportResult $result): string
    {
        return $this->renderer->render($result);
    }
}
