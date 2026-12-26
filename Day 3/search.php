<?php
    session_start();
?>

<h2>Student Search Form</h2>

<form action="search.php" method="GET">

    Enter Student Name:
    <input type="text" name="search" required>

    <input type="submit" value="Search">

</form>

<?php
        $search = $_GET["search"]??"";
        if (empty($search)) {
            echo "<br>Please enter a name to search.";
        }
    
    $search = ($_GET["search"])??"";
    if (
        isset($_SESSION['student_name']) &&
        strtolower($search) == strtolower($_SESSION['student_name'])
    ) {
        echo "<h3>Student Details Found!</h3>";

        echo "Name: " . htmlspecialchars($_SESSION['student_name']);
        echo "<br>Email: " . htmlspecialchars($_SESSION['student_email']);
        echo "<br>Phone: " . htmlspecialchars($_SESSION['student_phone']);

    }

    else {
        echo "<br>Student Not Found!";
    }
?>

<br><br>
<a href="validation.html">Back to Registration</a>