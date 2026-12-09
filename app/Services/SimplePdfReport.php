<?php

namespace App\Services;

/**
 * PDF fallback ringan agar export PDF tetap berfungsi tanpa ekstensi DomPDF.
 * Menghasilkan PDF A4 landscape dengan font standar Helvetica.
 */
class SimplePdfReport
{
    public function make(array $data): string
    {
        $headers = $data['headers'] ?? [];
        $rows = $data['rows'] ?? [];
        $columnCount = max(1, count($headers));
        $width = max(5, (int) floor(126 / $columnCount));

        $formatRow = function (array $cells) use ($width): string {
            $parts = [];
            foreach ($cells as $cell) {
                $value = trim((string) ($cell ?? '-'));
                $value = preg_replace('/\\s+/u', ' ', $value) ?? $value;
                if (function_exists('mb_strimwidth')) {
                    $value = mb_strimwidth($value, 0, $width, '…', 'UTF-8');
                } else {
                    $value = substr($value, 0, $width);
                }
                $parts[] = str_pad($value, $width);
            }
            return implode(' | ', $parts);
        };

        $headerLine = $formatRow($headers);
        $dataLines = array_map($formatRow, $rows);
        $chunks = array_chunk($dataLines, 34);
        if ($chunks === []) {
            $chunks = [[]];
        }

        $pageStreams = [];
        foreach ($chunks as $pageIndex => $chunk) {
            $lines = [
                $data['title'] ?? 'Laporan KursusKu',
                'Dicetak: '.date('d/m/Y H:i'),
                'Filter: '.($data['summary'] ?? 'Semua data'),
                str_repeat('-', 125),
                $headerLine,
                str_repeat('-', 125),
                ...$chunk,
            ];

            if (count($chunks) > 1) {
                $lines[] = 'Halaman '.($pageIndex + 1).' dari '.count($chunks);
            }

            $stream = "BT\n/F1 8 Tf\n";
            $y = 560;
            foreach ($lines as $line) {
                $line = $this->toPdfText((string) $line);
                $stream .= '1 0 0 1 30 '.$y.' Tm ('.$this->escape($line).") Tj\n";
                $y -= 14;
            }
            $stream .= "ET\n";
            $pageStreams[] = $stream;
        }

        $objects = [];
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $kids = [];

        foreach ($pageStreams as $index => $stream) {
            $pageObject = 4 + ($index * 2);
            $contentObject = $pageObject + 1;
            $kids[] = $pageObject.' 0 R';
            $objects[$pageObject] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 842 595] /Resources << /Font << /F1 3 0 R >> >> /Contents '.$contentObject.' 0 R >>';
            $objects[$contentObject] = '<< /Length '.strlen($stream)." >>\nstream\n".$stream."endstream";
        }

        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.count($kids).' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0];
        $maxObject = max(array_keys($objects));
        for ($i = 1; $i <= $maxObject; $i++) {
            $offsets[$i] = strlen($pdf);
            $pdf .= $i." 0 obj\n".($objects[$i] ?? 'null')."\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".($maxObject + 1)."\n0000000000 65535 f \n";
        for ($i = 1; $i <= $maxObject; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= 'trailer << /Size '.($maxObject + 1).' /Root 1 0 R >>' . "\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }

    private function toPdfText(string $value): string
    {
        $value = str_replace(["\r", "\n", "\t"], ' ', $value);
        if (function_exists('iconv')) {
            $converted = iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $value);
            if ($converted !== false) {
                $value = $converted;
            }
        }
        return preg_replace('/[^\x20-\x7E\x80-\xFF]/', '?', $value) ?? $value;
    }

    private function escape(string $value): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $value);
    }
}
