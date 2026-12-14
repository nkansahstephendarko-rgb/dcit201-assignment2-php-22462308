<?php
declare(strict_types=1);

// Name: Nkansah Stephen Darko
// Student ID: 22462308
// Question 2: Inheritance - test program (run with: php index.php)

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

function line(string $text = ''): void
{
    echo $text . "\n";
}

function yesNo(bool $value): string
{
    return $value ? 'true' : 'false';
}

// A fixed "today" so the output is the same every time the program is run.
$today = '2026-12-14';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2026-11-30');
$charger = new ElectronicItem('USB-C Charger', 85.00, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2400.00, 'SP-001', 24, 128);

line('=== 1. Summaries ===');
foreach ([$rice, $milk, $charger, $phone] as $product) {
    line($product->getSummary());
}
line();

line("=== 2. isExpired() with today = $today ===");
line('Jasmine Rice (expires 2027-06-30): ' . yesNo($rice->isExpired($today)));
line('Fresh Milk   (expires 2026-11-30): ' . yesNo($milk->isExpired($today)));
line('Milk on its expiry day (2026-11-30): ' . yesNo($milk->isExpired('2026-11-30')));
line();

line('=== 3. applyDiscount() on the phone ===');
line('Before: ' . $phone->getSummary());
$phone->applyDiscount(15);
line('After 15% off: ' . $phone->getSummary());
line('Price now: ' . $phone->getPrice());
line();

line('=== 4. applyDiscount() is inherited, not rewritten ===');
foreach ([FoodItem::class, ElectronicItem::class, SmartPhone::class] as $class) {
    $declaredIn = (new ReflectionMethod($class, 'applyDiscount'))->class;
    line("$class::applyDiscount() is declared in $declaredIn");
}
$rice->applyDiscount(10);
line('Rice after 10% off: ' . $rice->getSummary());
line();

line('=== 5. A SmartPhone is a Product ===');
line('$phone instanceof SmartPhone     : ' . yesNo($phone instanceof SmartPhone));
line('$phone instanceof ElectronicItem : ' . yesNo($phone instanceof ElectronicItem));
line('$phone instanceof Product        : ' . yesNo($phone instanceof Product));
line('$phone instanceof FoodItem       : ' . yesNo($phone instanceof FoodItem));
line('get_parent_class($phone)         : ' . get_parent_class($phone));
$chain = [get_class($phone)];
$class = get_class($phone);
while (($class = get_parent_class($class)) !== false) {
    $chain[] = $class;
}
line('Inheritance chain                : ' . implode(' -> ', $chain));
line();

line('=== 6. Cases that must fail ===');
try {
    $phone->applyDiscount(150);
    line('150% discount accepted (this should not happen)');
} catch (InvalidArgumentException $e) {
    line('applyDiscount(150) rejected: ' . $e->getMessage());
}
try {
    new FoodItem('Bad Date Biscuits', 5.00, 'FD-003', '2026-02-31');
    line('Impossible date accepted (this should not happen)');
} catch (InvalidArgumentException $e) {
    line("Expiry '2026-02-31' rejected: " . $e->getMessage());
}
try {
    new FoodItem('Wrong Format Gari', 5.00, 'FD-004', '30/06/2027');
    line('Wrong date format accepted (this should not happen)');
} catch (InvalidArgumentException $e) {
    line("Expiry '30/06/2027' rejected: " . $e->getMessage());
}
