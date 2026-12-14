<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 2: Inheritance - Product (parent class)

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    // final: no subclass may change how the SKU or price is read.
    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    // Not final on purpose: every subclass must be able to add its own details.
    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }

    // Written once, here only. final so subclasses inherit it and cannot rewrite it.
    final public function applyDiscount(float $percent): void
    {
        if (is_nan($percent) || $percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100 percent.');
        }
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}
