<?php
// Name: Djangmatey Raphael Kofi | Student ID: 22446517 | Question 2
declare(strict_types=1);

require 'Products.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-01-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $item) {
    echo $item->getSummary() . PHP_EOL;
}

$today = date('Y-m-d');
echo "Rice expired: " . var_export($rice->isExpired($today), true) . PHP_EOL;
echo "Milk expired: " . var_export($milk->isExpired($today), true) . PHP_EOL;

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . PHP_EOL;
echo "New price: " . $phone->getPrice() . ", SKU: " . $phone->getSku() . PHP_EOL;

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}

echo "SmartPhone is a Product: " . var_export($phone instanceof Product, true) . PHP_EOL;
echo "Parent of SmartPhone: " . get_parent_class($phone) . PHP_EOL;
echo "Parent of ElectronicItem: " . get_parent_class($kettle) . PHP_EOL;