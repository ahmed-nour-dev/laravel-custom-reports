<?php

declare(strict_types=1);

namespace AhmedNour\CustomReports\Contracts;

use AhmedNour\CustomReports\Data\ExportResult;

/**
 * Turns an export into PDF bytes. The default renders the package's
 * `custom-reports::export-pdf` view with dompdf; bind your own to use another
 * engine (for example one that shapes Arabic and lays out right-to-left, which
 * dompdf cannot).
 */
interface ReportPdfRenderer
{
    public function render(ExportResult $result): string;
}
