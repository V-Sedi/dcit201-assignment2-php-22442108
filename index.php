<?php
declare(strict_types=1);
// Name: Boakye Vanessa Sedinam | Student ID: 22442108 | Question 4: Abstraction

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }
    $filePath = $outputDir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($filePath, $e->export($rows));
    return $filePath;
}

$rows = [
    ['StudentID' => '22442108', 'Name' => 'Boakye Vanessa Sedinam', 'Score' => 88],
    ['StudentID' => '22441002', 'Name' => 'Kwame Mensah', 'Score' => 76],
    ['StudentID' => '22441015', 'Name' => 'Akosua Owusu', 'Score' => 91],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
$md = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28');

echo "=== Q4: CSV Export ===" . PHP_EOL;
echo $csv->export($rows);

echo PHP_EOL . "=== Q4: Markdown Export ===" . PHP_EOL;
echo $md->export($rows);

$csvPath = saveReport($csv, $rows, 'lab_scores');
$mdPath = saveReport($md, $rows, 'lab_scores');

echo PHP_EOL . "Saved files:" . PHP_EOL;
echo "- {$csvPath}" . PHP_EOL;
echo "- {$mdPath}" . PHP_EOL;

try {
    /** @phpstan-ignore-next-line */
    $bad = new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo "Caught abstract instantiation error: " . $e->getMessage() . PHP_EOL;
}
