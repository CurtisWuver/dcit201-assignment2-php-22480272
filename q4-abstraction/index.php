<?php
declare(strict_types=1);

/*
 * Name: Curtis Kafui Wuver
 * Student ID: 22480272
 * Question 4: Abstraction - test program
 */

require_once __DIR__ . "/Exportable.php";
require_once __DIR__ . "/Timestampable.php";
require_once __DIR__ . "/ReportExporter.php";
require_once __DIR__ . "/CsvExporter.php";
require_once __DIR__ . "/MarkdownExporter.php";

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir("output")) {
        mkdir("output");
    }
    $path = "output/" . $basename . "." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}

$rows = [
    ["Student" => "Ama Mensah", "Quiz 1" => 18, "Quiz 2" => 15, "Lab Score" => 40],
    ["Student" => "Kofi Boateng", "Quiz 1" => 12, "Quiz 2" => 20, "Lab Score" => 35],
    ["Student" => "Yaw Owusu", "Quiz 1" => 9, "Quiz 2" => 8, "Lab Score" => 28],
    ["Student" => "Efua Asante", "Quiz 1" => 16, "Quiz 2" => 17, "Lab Score" => 38],
];

$date = "2026-12-27";

$csv = new CsvExporter("DCIT 201 Lab Scores", $date);
$markdown = new MarkdownExporter("DCIT 201 Lab Scores", $date);

echo "CSV export:" . PHP_EOL;
echo $csv->export($rows);
echo PHP_EOL;

echo "Markdown export:" . PHP_EOL;
echo $markdown->export($rows);
echo PHP_EOL;

echo "Files saved:" . PHP_EOL;
echo saveReport($csv, $rows, "lab_scores") . PHP_EOL;
echo saveReport($markdown, $rows, "lab_scores") . PHP_EOL;
echo PHP_EOL;

echo "Trying to create a ReportExporter directly:" . PHP_EOL;
try {
    $exporter = new ReportExporter("DCIT 201 Lab Scores", $date);
    echo "No error" . PHP_EOL;
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
