<?php

namespace App\Services;

use Smalot\PdfParser\Parser;
use Throwable;
use ZipArchive;

class DocumentTextExtractor
{
    // Liefert den reinen Text, bei unlesbaren Dateien einen leeren String
    public function extract(string $path, string $extension): string
    {
        try {
            return match (strtolower($extension)) {
                'pdf' => (new Parser)->parseFile($path)->getText(),
                'docx' => $this->docx($path),
                default => '',
            };
        } catch (Throwable $e) {
            report($e);

            return '';
        }
    }

    private function docx(string $path): string
    {
        $zip = new ZipArchive;

        if ($zip->open($path) !== true) {
            return '';
        }

        $xml = (string) $zip->getFromName('word/document.xml');
        $zip->close();

        $xml = str_replace(['</w:p>', '<w:br/>', '<w:tab/>'], ["\n", "\n", ' '], $xml);

        return html_entity_decode(strip_tags($xml), ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
