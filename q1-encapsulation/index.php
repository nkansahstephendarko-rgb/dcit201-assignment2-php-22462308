<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 1: Encapsulation - test program (run with: php index.php)

require_once __DIR__ . '/StudentRecord.php';

function line(string $text = ''): void
{
    echo $text . "\n";
}

function yesNo(bool $value): string
{
    return $value ? 'true' : 'false';
}

line('=== 1. Creating a record (name is trimmed) ===');
$record = new StudentRecord('22462308', '  Nkansah Stephen Darko  ');
line('Student ID : ' . $record->studentId);
line('Name       : [' . $record->getName() . ']');
line();

line('=== 2. Invalid student IDs are rejected ===');
foreach (['1234', '2246230A', '224623089', ''] as $badId) {
    try {
        new StudentRecord($badId, 'Test Student');
        line("ID '$badId' was accepted (this should not happen)");
    } catch (InvalidArgumentException $e) {
        line("ID '$badId' rejected: " . $e->getMessage());
    }
}
line();

line('=== 3. Valid scores are added ===');
$valid = [
    'DCIT 201' => 85.5,
    'DCIT 205' => 77,
    'MATH 121' => 68,
    'STAT 111' => 52,
    'UGRC 110' => 61.5,
];
foreach ($valid as $code => $score) {
    line(sprintf("addScore('%s', %s) -> %s", $code, $score, yesNo($record->addScore($code, $score))));
}
line('Courses stored: ' . $record->getCourseCount());
line();

line('=== 4. Bad scores are rejected (addScore returns false) ===');
$rejected = [
    ['DCIT 301', 100.5, 'score above 100'],
    ['DCIT 302', -1, 'score below 0'],
    ['DCIT 201', 90, 'duplicate course'],
    ['dcit 303', 70, 'lowercase letters in code'],
    ['DCIT303', 70, 'no space in code'],
    ['DCIT 3031', 70, 'four digits in code'],
];
foreach ($rejected as [$code, $score, $reason]) {
    line(sprintf("addScore('%s', %s) -> %s   (%s)", $code, $score, yesNo($record->addScore($code, $score)), $reason));
}
line('Courses stored (unchanged): ' . $record->getCourseCount());
line("DCIT 201 is still: " . $record->getScore('DCIT 201') . ' (the duplicate did not overwrite it)');
line();

line('=== 5. Average ===');
line('Average: ' . number_format($record->getAverage(), 2));
$empty = new StudentRecord('22000001', 'No Scores Yet');
line('Average of a record with no scores: ' . $empty->getAverage());
line();

line('=== 6. Grades ===');
foreach (array_keys($valid) as $code) {
    line(sprintf('%s: %s -> %s', $code, $record->getScore($code), $record->getGrade($code)));
}
line('PHYS 101 (never added): ' . $record->getGrade('PHYS 101'));
line();

line('=== 7. Grade scale boundaries ===');
$boundary = new StudentRecord('22000002', 'Boundary Test');
$points = [100, 80, 79, 75, 74, 70, 69, 65, 64, 60, 59, 55, 54, 50, 49, 45, 44, 0];
foreach ($points as $i => $point) {
    $code = sprintf('GRDE %03d', $i + 1);
    $boundary->addScore($code, $point);
    line(sprintf('%3d -> %s', $point, $boundary->getGrade($code)));
}
line();

line('=== 8. Encapsulation: things that must fail ===');
try {
    $record->setName('   ');
    line('Empty name accepted (this should not happen)');
} catch (InvalidArgumentException $e) {
    line('setName("   ") rejected: ' . $e->getMessage());
}

try {
    $scores = $record->scores;
    line('Read $scores from outside (this should not happen)');
} catch (Error $e) {
    line('Reading $record->scores failed: ' . $e->getMessage());
}

try {
    $record->scores = ['HACK 999' => 100.0];
    line('Wrote $scores from outside (this should not happen)');
} catch (Error $e) {
    line('Writing $record->scores failed: ' . $e->getMessage());
}

try {
    $record->studentId = '99999999';
    line('Changed studentId (this should not happen)');
} catch (Error $e) {
    line('Changing $record->studentId failed: ' . $e->getMessage());
}
line('studentId is still: ' . $record->studentId);
