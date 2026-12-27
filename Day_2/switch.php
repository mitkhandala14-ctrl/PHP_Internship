<?php
// Set a value before using the switch statement.

$status = "active";

// Check the student status.
switch ($status) {

    case "active":
        echo "Student account is active.";
        break;

    case "inactive":
        echo "Student account is inactive.";
        break;

    case "pending":
        echo "Student account is pending.";
        break;

    default:
        echo "Invalid student status.";
}
?>