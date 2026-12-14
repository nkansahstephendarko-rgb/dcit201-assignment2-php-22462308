<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 2: Inheritance - FoodItem

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate // Y-m-d
    ) {
        parent::__construct($name, $price, $sku);

        if (!self::isValidDate($expiryDate)) {
            throw new InvalidArgumentException('Expiry date must be a real date in Y-m-d format.');
        }
    }

    // A food item is expired when its expiry date is before today.
    public function isExpired(string $today): bool
    {
        if (!self::isValidDate($today)) {
            throw new InvalidArgumentException('Today must be a real date in Y-m-d format.');
        }
        // Y-m-d strings sort in date order, so a plain comparison is correct.
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' - Expires: ' . $this->expiryDate;
    }

    private static function isValidDate(string $date): bool
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }
}
