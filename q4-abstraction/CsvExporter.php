<?php
// Name: Alex Kwesi Adjei | Student ID: 22494038 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    // fputcsv quotes any value that itself contains a comma or quote
    protected function formatRow(array $row): string
    {
        $stream = fopen('php://memory', 'r+');
        fputcsv($stream, $row, ',', '"', '');
        rewind($stream);
        $line = rtrim(stream_get_contents($stream), "\n");
        fclose($stream);

        return $line;
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
