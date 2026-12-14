<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 4: Abstraction - saveReport() function

require_once __DIR__ . '/Exportable.php';

// Saves to output/<basename>.<extension> (relative to the current folder) and returns that path.
function saveReport(Exportable $e, array $rows, string $basename): string
{
    // Letters, digits, underscore and hyphen only: stops names like "../../evil".
    if (preg_match('/^[A-Za-z0-9_-]+$/D', $basename) !== 1) {
        throw new InvalidArgumentException('Base name may only contain letters, digits, _ and -.');
    }

    $folder = 'output';
    if (!is_dir($folder) && !mkdir($folder, 0777, true) && !is_dir($folder)) {
        throw new RuntimeException("Could not create the '$folder' folder.");
    }

    $path = $folder . '/' . $basename . '.' . $e->getFileExtension();
    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Could not write $path.");
    }

    return $path;
}
