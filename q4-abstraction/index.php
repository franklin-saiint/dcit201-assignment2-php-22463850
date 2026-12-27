<?php
// Name: Emmanuel Anane | Student ID: 22463850 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

// make sure output/ is created inside this question's folder
chdir(__DIR__);

$rows = [
    ['Student ID' => '22000001', 'Name' => 'Evelyn Anane', 'Score' => 88],
    ['Student ID' => '22000002', 'Name' => 'Emmanuel Anane', 'Score' => 74],
    ['Student ID' => '22000003', 'Name' => 'Akosua Yeboah', 'Score' => 67],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-27'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-27'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Test', '2026-12-27');
} catch (Error $e) {
    echo 'Blocked: ' . $e->getMessage() . PHP_EOL;
}
