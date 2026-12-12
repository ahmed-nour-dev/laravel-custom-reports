<?php

declare(strict_types=1);

namespace AhmedNour\CustomReports\Tests\Feature;

use AhmedNour\CustomReports\Contracts\ReportPdfRenderer;
use AhmedNour\CustomReports\Data\ExportResult;
use AhmedNour\CustomReports\Services\DomPdfRenderer;
use AhmedNour\CustomReports\Services\ReportPdfExporter;
use AhmedNour\CustomReports\Tests\TestCase;

final class PdfRendererTest extends TestCase
{
    public function test_dompdf_renders_by_default(): void
    {
        $this->assertInstanceOf(DomPdfRenderer::class, app(ReportPdfRenderer::class));

        $pdf = app(ReportPdfExporter::class)->output($this->export());

        $this->assertStringStartsWith('%PDF', $pdf);
    }

    public function test_an_app_renderer_wins(): void
    {
        $this->app->instance(ReportPdfRenderer::class, new class implements ReportPdfRenderer
        {
            public function render(ExportResult $result): string
            {
                return '%PDF-app '.$result->title.' '.count($result->rows);
            }
        });

        $response = app(ReportPdfExporter::class)->download($this->export(), 'Orders / North 100%');

        $this->assertSame('%PDF-app Orders 1', $response->getContent());
        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment; filename="Orders - North 100-.pdf"', (string) $response->headers->get('Content-Disposition'));
    }

    private function export(): ExportResult
    {
        return new ExportResult('Orders', ['code' => 'Code', 'total' => 'Total'], [['code' => 'ORD-1', 'total' => '100']]);
    }
}
