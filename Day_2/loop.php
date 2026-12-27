<?php
// FOR LOOP: Print numbers from 1 to 5.

echo "For Loop:<br>";

for ($i = 1; $i <= 5; $i++) {
    echo $i . "<br>";
}

// WHILE LOOP: Print even numbers.

echo "<br>While Loop:<br>";

$number = 2;

while ($number <= 10) {
    echo $number . "<br>";
    $number += 2;
}

// FOREACH LOOP: Display programming languages.

echo "<br>Foreach Loop:<br>";

$languages = ["PHP", "Java", "Python"];

foreach ($languages as $language) {
    echo $language . "<br>";
}
?>