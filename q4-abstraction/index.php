<?php
declare(strict_types=1);

// Name: ETORNAM WUGAH
// Student ID: 22458421
// Question 4: Abstraction

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $outputDir = __DIR__ . '/output';

    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }

    $filePath = $outputDir . '/' . $basename . '.' . $e->getFileExtension();

    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}

$rows = [
    ['Student' => 'Etornam Wugah', 'Course' => 'DCIT 201', 'Score' => 85],
    ['Student' => 'Ama Mensah', 'Course' => 'MATH 223', 'Score' => 76],
    ['Student' => 'Kojo Asante', 'Course' => 'STAT 211', 'Score' => 68],
];

echo "REPORT EXPORT SYSTEM\n";
echo "--------------------\n";

$csv = new CsvExporter("Student Scores Report", "2026-12-29");
$markdown = new MarkdownExporter("Student Scores Report", "2026-12-29");

echo "\nCSV REPORT:\n";
echo $csv->export($rows);

echo "\nMARKDOWN REPORT:\n";
echo $markdown->export($rows);

echo "\nSAVING REPORTS:\n";

echo saveReport($csv, $rows, "student-scores") . "\n";
echo saveReport($markdown, $rows, "student-scores") . "\n";

// Test abstract class
echo "\nABSTRACT CLASS TEST:\n";

try {
    $report = new ReportExporter("Test", "2026-12-29");
} catch (Error $e) {
    echo "Cannot instantiate abstract class: " . $e->getMessage() . "\n";
}
