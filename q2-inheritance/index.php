<?php

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

// Create two food items
$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-01-15");
$food2 = new FoodItem("Fresh Milk 1L", 35.00, "FD-002", "2027-06-30");

// Create an electronic item
$electronic = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);

// Create a smartphone
$phone = new SmartPhone("Samsung Galaxy", 6000.00, "SP-001", 12, 256);

// Print product summaries
echo "<h2>Product Summaries</h2>";

echo $food1->getSummary() . "<br>";
echo $food2->getSummary() . "<br>";
echo $electronic->getSummary() . "<br>";
echo $phone->getSummary() . "<br>";

// Check food expiry dates
echo "<h2>Food Expiry Checks</h2>";

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired("2026-12-26"));

echo "<br>Fresh Milk expired: ";
var_dump($food2->isExpired("2026-12-26"));

// Apply discount to smartphone
echo "<h2>Smartphone Discount</h2>";

$phone->applyDiscount(10);

echo "After 10% discount:<br>";
echo $phone->getSummary() . "<br>";

// Test inheritance
echo "<h2>Inheritance Tests</h2>";

echo "Is SmartPhone an instance of Product? ";
var_dump($phone instanceof Product);

echo "<br>SmartPhone's direct parent class: ";
echo get_parent_class($phone);

echo "<br>Is SmartPhone a subclass of Product? ";
var_dump(is_subclass_of($phone, Product::class));

?>