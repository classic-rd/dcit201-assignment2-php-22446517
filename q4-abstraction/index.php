<?php
// Name: Djangmatey Raphael Kofi | Student ID: 22446517 | Question 4
declare(strict_types=1);

require 'Exporters.php';

$rows = [
    ['id' => '12345678', 'name' => 'Ama Mensah', 'score' => 85],
    ['id' => '23456789', 'name' => 'Kofi Boateng', 'score' => 72],
    ['id' => '34567890', 'name' => 'Esi Owusu', 'score' => 91],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter('Lab Scores', $date),
    new MarkdownExporter('Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Test', $date);
} catch (Error $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}