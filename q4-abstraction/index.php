
<?php

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$rows = [
    [
        "Student" => "Henry",
        "Course" => "Physics",
        "Score" => 85
    ],
    [
        "Student" => "Ama",
        "Course" => "Chemistry",
        "Score" => 90
    ],
    [
        "Student" => "John",
        "Course" => "Mathematics",
        "Score" => 78
    ]
];

$date = date("Y-m-d");

$csv = new CsvExporter("Lab Scores Report", $date);
$markdown = new MarkdownExporter("Lab Scores Report", $date);


// 1. Export and print CSV
echo "<h2>CSV Report</h2>";

$csvResult = $csv->export($rows);

echo "<pre>" . htmlspecialchars($csvResult) . "</pre>";


// 2. Export and print Markdown
echo "<h2>Markdown Report</h2>";

$markdownResult = $markdown->export($rows);

echo "<pre>" . htmlspecialchars($markdownResult) . "</pre>";


// 3. Save both reports
echo "<h2>Saved Reports</h2>";

echo saveReport($csv, $rows, "lab_scores_csv") . "<br>";

echo saveReport($markdown, $rows, "lab_scores_markdown") . "<br>";


// 4. Test abstract class instantiation
echo "<h2>Abstract Class Test</h2>";

try {
    $report = new ReportExporter("Test Report", $date);
} catch (Error $e) {
    echo "ReportExporter cannot be instantiated: " . $e->getMessage();
}

?>
