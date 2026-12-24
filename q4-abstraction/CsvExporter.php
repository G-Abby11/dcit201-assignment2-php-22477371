<?php
declare(strict_types=1);

/*
 * Name: Gausu Abiba
 * Student ID: 22477371
 * Course: DCIT 201
 * Question: 4 - Abstraction
 */

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->csvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->csvLine($row);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    private function csvLine(array $values): string
    {
        $stream = fopen('php://temp', 'r+');

        if ($stream === false) {
            throw new RuntimeException('Could not open temporary stream.');
        }

        fputcsv($stream, $values, ',', '"', '');
        rewind($stream);
        $line = stream_get_contents($stream);
        fclose($stream);

        if ($line === false) {
            throw new RuntimeException('Could not read CSV line.');
        }

        return rtrim($line, "\r\n");
    }
}