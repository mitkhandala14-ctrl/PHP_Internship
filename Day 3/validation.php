<?php
session_start();

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];

$error = 0;

if (empty($name) || empty($email) || empty($phone)) {

    echo "<h2>Validation Error</h2>";
    echo "Please fill all fields.<br>";
    echo "Registration failed due to invalid input.";
    $error = 1;
}

if (ctype_alpha(str_replace(" ", "", $name)) == false) {

    echo "<h2>Validation Error</h2>";
    echo "Only alphabets are allowed in name.<br>";
    $error = 1;
}

if (
    strpos($email, "@") === false ||
    strpos($email, ".") === false ||
    strpos($email, "@") == 0 ||
    strrpos($email, ".") < strpos($email, "@") + 2 ||
    strrpos($email, ".") == strlen($email) - 1
) {
    echo "<h2>Validation Error</h2>";
    echo "Please enter valid email.<br>";
    echo "Registration failed due to invalid input.";
    $error = 1;
}

if (strlen($phone) != 10 || is_numeric($phone) == false) {

    echo "Enter valid 10 digit phone.<br>";
    $error = 1;
}

if ($error == 0) {

    $_SESSION['student_name'] = $name;
    $_SESSION['student_email'] = $email;
    $_SESSION['student_phone'] = $phone;

    echo "<h2>Registration Successful!</h2>";

    echo "Name: " . htmlspecialchars($name);
    echo "<br>Email: " . htmlspecialchars($email);
    echo "<br>Phone: " . htmlspecialchars($phone);
}

echo "<br><br><a href='validation.html'>Back to Registration</a>";
?>