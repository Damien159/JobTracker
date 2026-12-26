<?php

namespace App\Services;

class FolderNameParser
{
    private const STATUS = [
        'beworben' => 'beworben|offen|gesendet|abgeschickt',
        'interview' => 'interview|vorstellungsgespr(?:ä|ae)ch|gespr(?:ä|ae)ch',
        'zusage' => 'zusage|angenommen',
        'absage' => 'absage|abgesagt|abgelehnt',
    ];

    /**
     * Die Reihenfolge von Firma, Datum und Status ist egal.
     *
     * @return array{company: string, date: ?string, status: string}
     */
    public function parse(string $folder): array
    {
        // macOS liefert Umlaute zerlegt
        $name = str_replace(["a\u{308}", "o\u{308}", "u\u{308}"], ['ä', 'ö', 'ü'], $folder);
        $name = str_replace('_', ' ', $name);
        $date = null;
        $status = 'beworben';

        $patterns = [
            '/(?<!\d)(?<y>20\d{2})[-. ](?<m>\d{1,2})[-. ](?<d>\d{1,2})(?!\d)/',
            '/(?<!\d)(?<d>\d{1,2})[-. ](?<m>\d{1,2})[-. ](?<y>20\d{2}|\d{2})(?!\d)/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $name, $hit)) {
                $year = strlen($hit['y']) === 2 ? 2000 + (int) $hit['y'] : (int) $hit['y'];

                if (checkdate((int) $hit['m'], (int) $hit['d'], $year)) {
                    $date = sprintf('%04d-%02d-%02d', $year, $hit['m'], $hit['d']);
                    $name = str_replace($hit[0], ' ', $name);
                    break;
                }
            }
        }

        foreach (self::STATUS as $key => $words) {
            $pattern = '/(?<!\p{L})(?:'.$words.')(?!\p{L})/iu';

            if (preg_match($pattern, $name)) {
                $status = $key;
                $name = (string) preg_replace($pattern, ' ', $name);
            }
        }

        // Leere Klammern und übrig gebliebene Trennzeichen entfernen
        $name = (string) preg_replace(['/\(\s*\)|\[\s*\]/', '/\s+/u'], ' ', $name);
        $name = (string) preg_replace('/^[\s\-–,;|]+|[\s\-–,;|]+$/u', '', $name);
        $name = (string) preg_replace('/(\s[\-–,;|])+(?=\s|$)/u', '', $name);

        return ['company' => trim($name), 'date' => $date, 'status' => $status];
    }
}
