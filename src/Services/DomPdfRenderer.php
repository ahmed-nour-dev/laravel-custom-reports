<?php

declare(strict_types=1);

namespace AhmedNour\CustomReports\Services;

use AhmedNour\CustomReports\Contracts\ReportPdfRenderer;
use AhmedNour\CustomReports\Data\ExportResult;
use Barryvdh\DomPDF\Facade\Pdf;

/** The default ReportPdfRenderer: the `custom-reports::export-pdf` view through dompdf, A4 landscape. */
final class DomPdfRenderer implements ReportPdfRenderer
{
    public function render(ExportResult $result): string
    {
        return Pdf::loadView('custom-reports::export-pdf', [
            'title' => $result->title,
            'columns' => $result->columns,
            'rows' => $result->rows,
            'appliedFilters' => $result->appliedFilters,
            'generatedAt' => now()->format('Y-m-d H:i:s'),
        ])->setPaper('a4', 'landscape')->output();
    }
}
