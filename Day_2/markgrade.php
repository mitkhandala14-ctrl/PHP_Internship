<?php
// This function returns a grade based on student marks.

function calculateGrade($marks) {

    // Check whether marks are valid.
    if ($marks < 0 || $marks > 100) {
        return "Invalid Marks";
    }

    // Calculate grade using if-elseif conditions.
    elseif ($marks >= 90) {
        return "A+ Grade";
    }
    elseif ($marks >= 80) {
        return "A Grade";
    }
    elseif ($marks >= 70) {
        return "B Grade";
    }
    elseif ($marks >= 60) {
        return "C Grade";
    }
    elseif ($marks >= 35) {
        return "D Grade";
    }
    else {
        return "Fail";
    }
}

// Test the function using different marks.
$testMarks = [95, 85, 75, 65, 40, 25];

foreach ($testMarks as $marks) {

    echo "Marks: " . $marks;

    echo " | Grade: " . calculateGrade($marks);

    echo "<br>";
}
?>