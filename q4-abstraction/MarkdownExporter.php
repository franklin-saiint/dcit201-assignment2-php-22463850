<?php
// Name: Emmanuel Anane | Student ID: 22463850 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n"
            . $this->formatRow($columns) . "\n"
            . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        // a | inside a value would otherwise start a new column
        $cells = array_map(
            fn ($value) => str_replace('|', '\|', (string) $value),
            $row
        );
        return '| ' . implode(' | ', $cells) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        // the blank line keeps the footer out of the table
        return "\n" . parent::formatFooter($count);
    }
}
