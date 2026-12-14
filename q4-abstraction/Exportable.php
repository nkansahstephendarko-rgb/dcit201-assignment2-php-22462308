<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 4: Abstraction - Exportable interface

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
