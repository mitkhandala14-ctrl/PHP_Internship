<?php
// Associative arrays use named keys to store information.

$student = [
    "name" => "Mit",
    "roll_number" => 63,
    "course" => "BCA",
    "college" => "LJ College",
    "city" => "Ahmedabad"
];

// Display student information.
foreach ($student as $key => $value) {
    echo ucfirst(str_replace("_", " ", $key)) . ": " . $value . "<br>";
}
?>