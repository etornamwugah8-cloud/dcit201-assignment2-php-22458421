<?php
declare(strict_types=1);

// Name: ETORNAM WUGAH
// Student ID: 22458421
// Question 4: Abstraction

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return '"' . $this->title . '"' . "\n" .
            implode(',', $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            fn($value) => '"' . str_replace('"', '""', (string)$value) . '"',
            $row
        )) . "\n";
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
