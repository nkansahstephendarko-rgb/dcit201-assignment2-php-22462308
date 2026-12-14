<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 3: Polymorphism - MobileMoney

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        // 10 digits, first digit 0 (e.g. 0241234567).
        if (preg_match('/^0\d{9}$/D', $phone) !== 1) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return sprintf('Mobile Money (%s %s)', $this->network->value, $this->phone);
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2); // 1%
    }
}
