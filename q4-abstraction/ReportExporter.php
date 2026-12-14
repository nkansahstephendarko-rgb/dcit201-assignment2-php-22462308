<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 4: Abstraction - ReportExporter (abstract class)

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    // The only parts that differ between formats: subclasses must supply them.
    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    // Shared by every format, but a subclass may override it (Markdown does).
    protected function formatFooter(int $count): string
    {
        return sprintf(
            '%d %s. %s',
            $count,
            $count === 1 ? 'record' : 'records',
            $this->stamp($this->date)
        );
    }

    // The fixed recipe: header, one line per row, footer. final = no subclass can change the order.
    final public function export(array $rows): string
    {
        $first = reset($rows);
        if ($first === false) {
            throw new InvalidArgumentException('There are no rows to export.');
        }

        $lines = [$this->formatHeader(array_keys($first))];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}
