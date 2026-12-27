<?php
declare(strict_types=1);

/*
 * Name: Curtis Kafui Wuver
 * Student ID: 22480272
 * Question 2: Inheritance - test program
 */

require_once __DIR__ . "/Product.php";
require_once __DIR__ . "/FoodItem.php";
require_once __DIR__ . "/ElectronicItem.php";
require_once __DIR__ . "/SmartPhone.php";

$today = "2026-12-27";

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-03-15");
$spread = new FoodItem("Blue Band Spread", 35.50, "FD-002", "2026-11-30");
$printer = new ElectronicItem("HP DeskJet 2320", 950.00, "EL-101", 12);
$phone = new SmartPhone("Samsung Galaxy A15", 2150.00, "EL-205", 24, 128);

echo "Products:" . PHP_EOL;
echo $rice->getSummary() . PHP_EOL;
echo $spread->getSummary() . PHP_EOL;
echo $printer->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;
echo PHP_EOL;

echo "Expiry check for " . $today . ":" . PHP_EOL;
echo "Jasmine Rice isExpired -> " . var_export($rice->isExpired($today), true) . PHP_EOL;
echo "Blue Band Spread isExpired -> " . var_export($spread->isExpired($today), true) . PHP_EOL;
echo PHP_EOL;

echo "Phone before discount: " . $phone->getSummary() . PHP_EOL;
$phone->applyDiscount(10);
echo "Phone after 10% discount (inherited from Product): " . $phone->getSummary() . PHP_EOL;
$rice->applyDiscount(50);
echo "Rice after 50% discount (inherited from Product): " . $rice->getSummary() . PHP_EOL;
echo PHP_EOL;

echo "SmartPhone is a Product: " . var_export($phone instanceof Product, true) . PHP_EOL;
echo "SmartPhone is an ElectronicItem: " . var_export($phone instanceof ElectronicItem, true) . PHP_EOL;
echo "get_parent_class(phone): " . get_parent_class($phone) . PHP_EOL;
echo "get_parent_class(ElectronicItem): " . get_parent_class("ElectronicItem") . PHP_EOL;
echo "get_parent_class(FoodItem): " . get_parent_class("FoodItem") . PHP_EOL;
