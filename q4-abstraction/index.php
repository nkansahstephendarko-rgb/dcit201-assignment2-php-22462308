<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 4: Abstraction - test program (run with: php index.php)

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

// saveReport() writes to a relative "output" folder, so always work from this folder.
chdir(__DIR__);

function line(string $text = ''): void
{
    echo $text . "\n";
}

// A fixed date so the output (and the committed files) are the same on every run.
$date = '2026-12-14';

$rows = [
    ['Student ID' => '22000001', 'Name' => 'Ama Mensah',    'Lab 1' => 18, 'Lab 2' => 17.5, 'Lab 3' => 19],
    ['Student ID' => '22000002', 'Name' => 'Boateng, Kofi', 'Lab 1' => 15, 'Lab 2' => 16,   'Lab 3' => 14.5],
    ['Student ID' => '22000003', 'Name' => 'Esi Owusu',     'Lab 1' => 20, 'Lab 2' => 18,   'Lab 3' => 17],
    ['Student ID' => '22000004', 'Name' => 'Yaw "KY" Darko', 'Lab 1' => 12, 'Lab 2' => 14.5, 'Lab 3' => 16],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', $date);
$markdown = new MarkdownExporter('DCIT 201 Lab Scores', $date);

line('=== 1. CSV export (note the quoted names with a comma and with quotes) ===');
echo $csv->export($rows);
line();

line('=== 2. Markdown export ===');
echo $markdown->export($rows);
line();

line('=== 3. Saving both reports ===');
foreach ([$csv, $markdown] as $exporter) {
    line('Saved: ' . saveReport($exporter, $rows, 'lab_scores'));
}
line();

line('=== 4. Both exporters are Exportable and ReportExporter ===');
foreach ([$csv, $markdown] as $exporter) {
    line(sprintf(
        '%s: Exportable=%s, ReportExporter=%s, extension=%s, stamp="%s"',
        $exporter::class,
        var_export($exporter instanceof Exportable, true),
        var_export($exporter instanceof ReportExporter, true),
        $exporter->getFileExtension(),
        $exporter->stamp($date)
    ));
}
line();

line('=== 5. Things that must fail ===');
try {
    $report = new ReportExporter('Title', $date);
    line('Abstract class was instantiated (this should not happen)');
} catch (Error $e) {
    line('new ReportExporter(...) failed: ' . $e->getMessage());
}
try {
    $csv->export([]);
    line('Empty export accepted (this should not happen)');
} catch (InvalidArgumentException $e) {
    line('export([]) rejected: ' . $e->getMessage());
}
try {
    saveReport($csv, $rows, '../evil');
    line('Bad base name accepted (this should not happen)');
} catch (InvalidArgumentException $e) {
    line("saveReport(..., '../evil') rejected: " . $e->getMessage());
}
