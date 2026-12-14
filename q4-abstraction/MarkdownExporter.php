<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 4: Abstraction - MarkdownExporter

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $names = array_map(fn ($c): string => $this->cell((string) $c), $columns);

        return '# ' . $this->title . "\n\n"
            . '| ' . implode(' | ', $names) . " |\n"
            . '| ' . implode(' | ', array_fill(0, count($names), '---')) . ' |';
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(fn ($v): string => $this->cell((string) $v), $row)) . ' |';
    }

    // A blank line is needed, otherwise Markdown treats the footer as another table row.
    protected function formatFooter(int $count): string
    {
        return "\n_" . parent::formatFooter($count) . '_';
    }

    // A pipe inside a value would break the table, so escape it.
    private function cell(string $value): string
    {
        return str_replace('|', '\|', $value);
    }
}
