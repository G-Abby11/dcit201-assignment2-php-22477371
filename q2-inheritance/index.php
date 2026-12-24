<?php
declare(strict_types=1);

/*
 * Name: Gausu Abiba
 * Student ID: 22477371
 * Course: DCIT 201
 * Question: 2 - Inheritance Test
 */

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "===== CAMPUS SHOP PRODUCT TEST =====\n\n";

// Create two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-06-30"
);

$food2 = new FoodItem(
    "Milk Powder",
    85.00,
    "FD-002",
    "2027-12-31"
);

// Create an electronic item
$electronic = new ElectronicItem(
    "Laptop",
    4500.00,
    "EL-001",
    24
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy",
    3200.00,
    "SP-001",
    12,
    256
);

// Display product summaries
echo "===== PRODUCT SUMMARIES =====\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Test expiry dates
echo "\n===== EXPIRY TESTS =====\n";

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired("2026-12-23"));

echo "Milk Powder expired: ";
var_dump($food2->isExpired("2026-12-23"));

// Test discount
echo "\n===== DISCOUNT TEST =====\n";

echo "Phone before discount: ";
echo $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "Phone after 10% discount: ";
echo $phone->getSummary() . "\n";

// Test inheritance
echo "\n===== INHERITANCE TEST =====\n";

echo "SmartPhone is a Product: ";
var_dump($phone instanceof Product);

echo "SmartPhone direct parent class: ";
echo get_parent_class($phone) . "\n";

echo "ElectronicItem parent class: ";
echo get_parent_class(ElectronicItem::class) . "\n";

echo "\n===== TESTING COMPLETE =====\n";