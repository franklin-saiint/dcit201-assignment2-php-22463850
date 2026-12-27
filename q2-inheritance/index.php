<?php
// Name: Emmanuel Anane | Student ID: 22463850 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-27';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-08-30');
$milk = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 150, 'EL-001', 6);
$phone = new SmartPhone('Galaxy A15', 1800, 'PH-001', 12, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

foreach ([$rice, $milk] as $food) {
    $status = $food->isExpired($today) ? 'expired' : 'not expired';
    echo "{$food->getSku()} on $today: $status" . PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% off: ' . $phone->getSummary() . PHP_EOL;
echo 'New price: GHS ' . number_format($phone->getPrice(), 2) . PHP_EOL;

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo 'Rejected: ' . $e->getMessage() . PHP_EOL;
}

echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . PHP_EOL;
