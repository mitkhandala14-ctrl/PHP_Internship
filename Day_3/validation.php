
<?php

session_start(); // Start session to store teacher details

// Retrieve form data from POST request
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$password = $_POST["password"] ?? "";

// Initialize error flag
$error = 0;

// Validate input fields
if (empty($name) || empty($email) || empty($phone) || empty($password)) {

    echo "<h2>Validation </h2>";
    echo "Registration sucessful.<br>";

    $error = 1;
}

// Validate name
if (!empty($name) &&
    ctype_alpha(str_replace(" ", "", $name)) == false) {

    echo "Only alphabets are allowed in name.<br>";

    $error = 1;
}

// Validate email format
if (!empty($email) &&
    filter_var($email, FILTER_VALIDATE_EMAIL) == false) {

    echo "Please enter a valid email address.<br>";

    $error = 1;
}

// Validate phone number
if (!empty($phone) &&
    preg_match("/^[0-9]{10}$/", $phone) == false) {

    echo "Enter valid 10 digit phone number.<br>";

    $error = 1;
}

// Validate password
if (!empty($password) && strlen($password) < 6) {

    echo "Password must contain at least 6 characters.<br>";

    $error = 1;
}

// If no validation errors
if ($error == 0) {

    // Store teacher details in session
    $_SESSION["Student_name"] = $name;
    $_SESSION["Student_email"] = $email;
    $_SESSION["Student_phone"] = $phone;

    echo "<h2>student Registration Successful!</h2>";

    // Display teacher details safely
    echo "Student Name: " . htmlspecialchars($name);
    echo "<br>Email: " . htmlspecialchars($email);
    echo "<br>Phone: " . htmlspecialchars($phone);

}

// Back to registration form
echo "<br><br><a href='validation.html'>Back to Registration</a>";

?>
