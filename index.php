<?php
declare(strict_types=1);
// Name: Boakye Vanessa Sedinam | Student ID: 22442108 | Question 2: Inheritance

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "=== Q2: Campus Shop Products ===" . PHP_EOL;

$today = '2026-12-28';
$expiredRice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2026-11-30');
$freshMilk = new FoodItem('Ideal Milk Pack', 65.00, 'FD-002', '2027-06-15');
$laptop = new ElectronicItem('HP ProBook 450', 8500.00, 'EL-101', 12);
$phone = new SmartPhone('Samsung Galaxy A55', 4200.00, 'SP-201', 24, 128);

echo $expiredRice->getSummary() . PHP_EOL;
echo $freshMilk->getSummary() . PHP_EOL;
echo $laptop->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "Expiry check (today = {$today}):" . PHP_EOL;
echo "Jasmine Rice expired? " . ($expiredRice->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
echo "Ideal Milk expired? " . ($freshMilk->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;

$phone->applyDiscount(10.0);
echo PHP_EOL . "After 10% discount on SmartPhone:" . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "Inheritance checks:" . PHP_EOL;
echo "SmartPhone instanceof Product: " . ($phone instanceof Product ? 'true' : 'false') . PHP_EOL;
echo "Parent of SmartPhone: " . get_parent_class($phone) . PHP_EOL;
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . PHP_EOL;
