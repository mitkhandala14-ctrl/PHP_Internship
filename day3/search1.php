<?php

if (isset($_GET["student"])) {

    $student = trim($_GET["student"]);

    if (empty($student)) {
        echo "Please enter student name.";
    }
    else {
        echo "Searching Student: "
        . htmlspecialchars($student);
    }

}
?>
