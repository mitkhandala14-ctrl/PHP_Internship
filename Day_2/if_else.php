<?php
// Check the result according to student marks.

$marks = 75;

if ($marks >= 90) {
    echo "Excellent! Grade A+";
}
elseif ($marks >= 80) {
    echo "Very Good! Grade A";
}
elseif ($marks >= 70) {
    echo "Good! Grade B";
}
elseif ($marks >= 60) {
    echo "Grade C";
}
elseif ($marks >= 35) {
    echo "Pass";
}
else {
    echo "Fail";
}
?>