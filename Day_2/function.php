<?php
// Create a function to calculate rectangle area.

function calculateArea($length, $width) {

    $area = $length * $width;

    return $area;
}

// Call the function with different values.

echo "Rectangle 1 Area: " . calculateArea(10, 5) . "<br>";

echo "Rectangle 2 Area: " . calculateArea(8, 4) . "<br>";

echo "Rectangle 3 Area: " . calculateArea(6, 3);
?>