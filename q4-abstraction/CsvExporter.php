<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 4: Abstraction - CsvExporter

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map(fn ($c): string => $this->escape((string) $c), $columns));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(fn ($v): string => $this->escape((string) $v), $row));
    }

    // Wrap a value in quotes if it contains a comma, quote or line break.
    private function escape(string $value): string
    {
        if (preg_match('/[",\r\n]/', $value) === 1) {
            return '"' . str_replace('"', '""', $value) . '"';
        }
        return $value;
    }
}
