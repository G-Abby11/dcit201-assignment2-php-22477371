<?php
declare(strict_types=1);

/*
 * Name: Gausu Abiba
 * Student ID: 22477371
 * Course: DCIT 201
 * Question: 4 - Abstraction
 */

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total records: " . $count . "\n"
            . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = array_keys($rows[0] ?? []);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines);
    }
}