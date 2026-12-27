<?php
// This script performs different string operations.

$firstName = "Mit";
$lastName = "Khandala";

// Find the length of the first name.
echo "String Length: " . strlen($firstName) . "<br>";

// Convert the name into uppercase.
echo "Uppercase: " . strtoupper($firstName) . "<br>";

// Convert the name into lowercase.
echo "Lowercase: " . strtolower($lastName) . "<br>";

// Join two strings using a dot.
$fullName = $firstName . "." . $lastName;

echo "Full Name: " . $fullName;
?>