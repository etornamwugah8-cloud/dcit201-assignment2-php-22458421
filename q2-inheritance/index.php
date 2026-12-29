<?php
declare(strict_types=1);

// Name: ETORNAM WUGAH
// Student ID: 22458421
// Question 2: Inheritance

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "CAMPUS SHOP PRODUCT SYSTEM\n";
echo "--------------------------\n";

// Food products
$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-12-20");
$food2 = new FoodItem("Milk Powder", 85.00, "FD-002", "2027-06-30");

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";

echo "Rice expired: " . ($food1->isExpired("2026-12-29") ? "Yes" : "No") . "\n";
echo "Milk expired: " . ($food2->isExpired("2026-12-29") ? "Yes" : "No") . "\n";

// Electronic products
$laptop = new ElectronicItem("HP Laptop", 4500.00, "EL-001", 24);
$phone = new SmartPhone("Samsung Galaxy", 3200.00, "EL-002", 12, 256);

echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Apply discount
echo "\nAFTER 10% PHONE DISCOUNT\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";

// Inheritance checks
echo "\nINHERITANCE CHECKS\n";
echo "SmartPhone is ElectronicItem: " .
    ($phone instanceof ElectronicItem ? "Yes" : "No") . "\n";

echo "SmartPhone is Product: " .
    ($phone instanceof Product ? "Yes" : "No") . "\n";

echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";

echo "\nPRIVATE PROPERTY CHECK\n";

$reflection = new ReflectionProperty(Product::class, 'sku');

echo "SKU is private: " .
    ($reflection->isPrivate() ? "Yes" : "No") . "\n";
