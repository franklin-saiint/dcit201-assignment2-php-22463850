<?php
// Name: Emmanuel Anane | Student ID: 22463850 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $values = [];
        foreach ($row as $value) {
            $text = (string) $value;
            // a value with a comma, quote or new line must be put in quotes
            if (strpbrk($text, ",\"\r\n") !== false) {
                $text = '"' . str_replace('"', '""', $text) . '"';
            }
            $values[] = $text;
        }
        return implode(',', $values);
    }
}
