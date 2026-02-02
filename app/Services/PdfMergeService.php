<?php

namespace App\Services;

use setasign\Fpdi\Fpdi;

class PdfMergeService
{
    protected Fpdi $pdf;

    public function __construct()
    {
        $this->pdf = new Fpdi();
    }

    /**
     * Merge multiple PDF files.
     *
     * @param array $pdfPaths Array of file paths to PDFs
     * @param string $outputPath Path where the merged PDF will be saved
     * @return string|null Returns output path or null on failure
     */
    public function merge(array $pdfPaths, string $outputPath): ?string
    {
        foreach ($pdfPaths as $pdfPath) {
            if (!is_file($pdfPath)) {
                continue;
            }

            try {
                $pageCount = $this->pdf->setSourceFile($pdfPath);

                for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                    $templateId = $this->pdf->importPage($pageNo);
                    $size = $this->pdf->getTemplateSize($templateId);

                    $this->pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                    $this->pdf->useTemplate($templateId);
                }
            } catch (\Exception $e) {
                // Log or handle individual PDF failures
                continue;
            }
        }

        try {
            $outputDir = dirname($outputPath);
            if (!is_dir($outputDir)) {
                mkdir($outputDir, 0755, true);
            }

            $this->pdf->Output('F', $outputPath);
            return $outputPath;
        } catch (\Exception $e) {
            return null;
        }
    }
}
