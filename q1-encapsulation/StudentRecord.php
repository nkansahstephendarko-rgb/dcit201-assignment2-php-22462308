<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 1: Encapsulation - StudentRecord

class StudentRecord
{
    /** Course code => score. Private: the only way in is addScore(). */
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (preg_match('/^\d{8}$/D', $studentId) !== 1) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }
        // Run the name through the same rules as setName() (trim + not empty).
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        // 4 capital letters, one space, 3 digits (e.g. "DCIT 201").
        if (preg_match('/^[A-Z]{4} \d{3}$/D', $courseCode) !== 1) {
            return false;
        }
        if (is_nan($score) || $score < 0 || $score > 100) {
            return false;
        }
        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->scores[$courseCode] ?? null;

        return match (true) {
            $score === null => 'N/A',
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}
