<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 3: Polymorphism - PaymentMethod interface

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
