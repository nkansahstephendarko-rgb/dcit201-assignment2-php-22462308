<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 3: Polymorphism - checkout() function

require_once __DIR__ . '/PaymentMethod.php';

// No if, switch or instanceof: the object itself supplies its name and fee.
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}
