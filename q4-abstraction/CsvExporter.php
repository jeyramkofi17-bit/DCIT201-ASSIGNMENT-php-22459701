<?php

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_map(
            fn($value) => '"' . str_replace('"', '""', (string) $value) . '"',
            $row
        )) . "\n";
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}