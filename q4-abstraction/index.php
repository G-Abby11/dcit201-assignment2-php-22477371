<?php
declare(strict_types=1);

/*
 * Name: Gausu Abiba
 * Student ID: 22477371
 * Course: DCIT 201
 * Question: 4 - Abstraction Test
 */

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

echo "===== REPORT EXPORTER TEST =====\n\n";

$rows = [
    [
        'Student' => 'Ama',
        'DCIT 201' => 85,
        'STAT 112' => 78
    ],
    [
        'Student' => 'Kojo',
        'DCIT 201' => 72,
        'STAT 112' => 88
    ],
    [
        'Student' => 'Abena',
        'DCIT 201' => 91,
        'STAT 112' => 80
    ]
];

$csvExporter = new CsvExporter(
    'Student Scores Report',
    '2026-12-24'
);

$markdownExporter = new MarkdownExporter(
    'Student Scores Report',
    '2026-12-24'
);

echo "===== CSV REPORT =====\n";
echo $csvExporter->export($rows) . "\n\n";

echo "===== MARKDOWN REPORT =====\n";
echo $markdownExporter->export($rows) . "\n\n";

echo "===== SAVE REPORTS =====\n";

$csvPath = saveReport($csvExporter, $rows, 'student-scores');
echo "CSV saved to: " . $csvPath . "\n";

$markdownPath = saveReport(
    $markdownExporter,
    $rows,
    'student-scores'
);
echo "Markdown saved to: " . $markdownPath . "\n";

// Test that the abstract class cannot be instantiated
echo "\n===== ABSTRACT CLASS TEST =====\n";

try {
    new ReportExporter('Test Report', '2026-12-24');
} catch (Error $e) {
    echo "Abstract class instantiation rejected: "
        . $e->getMessage() . "\n";
}

echo "\n===== TESTING COMPLETE =====\n";