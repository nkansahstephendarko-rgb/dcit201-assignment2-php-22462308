<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 3: Polymorphism - CardPayment

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
        if (preg_match('/^\d{4,}$/D', $cardNumber) !== 1) {
            throw new InvalidArgumentException('Card number must contain digits only (at least 4).');
        }
    }

    // Only the last 4 digits are ever shown.
    public function getName(): string
    {
        return 'Card ending ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2); // 2.5%
    }
}
