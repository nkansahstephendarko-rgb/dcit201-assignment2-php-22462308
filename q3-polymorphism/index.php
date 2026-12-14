<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 3: Polymorphism - test program (run with: php index.php)

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

function line(string $text = ''): void
{
    echo $text . "\n";
}

line('=== 1. One of each payment method, same checkout() call, GHS 200 ===');
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111111'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];
$amount = 200.0;
foreach ($methods as $method) {
    line(checkout($method, $amount));
}
line();

line('=== 2. Total of all the fees ===');
$totalFees = array_sum(array_map(fn (PaymentMethod $m): float => $m->getFee($amount), $methods));
line(sprintf('Total fees for GHS %.2f: GHS %.2f', $amount, $totalFees));
line();

line('=== 3. The Network enum ===');
foreach (Network::cases() as $case) {
    line($case->name . ' = ' . $case->value);
}
line("Network::from('Telecel') -> " . Network::from('Telecel')->name);
line("Network::tryFrom('Vodafone') -> " . var_export(Network::tryFrom('Vodafone'), true));
line(checkout(new MobileMoney(Network::AirtelTigo, '0261234567'), 50.0));
line();

line('=== 4. Invalid mobile money numbers are rejected ===');
foreach (['024123456', '02412345678', '1241234567', '02412345ab', '+233241234567', ''] as $bad) {
    try {
        new MobileMoney(Network::MTN, $bad);
        line("'$bad' was accepted (this should not happen)");
    } catch (InvalidArgumentException $e) {
        line("'$bad' rejected: " . $e->getMessage());
    }
}
