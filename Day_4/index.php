<?php 
include 'header.php'; 
include 'nav.php'; 
?>

<main>
    <h3>Home Page</h3>

    <!-- Form: User nu name enter karva mate -->
    <form method="POST" action="index.php">
        <label>Enter Your Name: </label>
        <input type="text" name="username" required>
        <button type="submit" name="save_name">Save Name</button>
    </form>

    <br>

    <?php
    if (isset($_SESSION['username'])) {
        echo "<h4>Welcome, " . htmlspecialchars($_SESSION['username']) . "!</h4>";
        echo "<p>Tamaru naam session ma save thayi gayu chhe. Have <b>About Us</b> page par jaine check karo!</p>";
    } else {
        echo "<p>Please enter your name above.</p>";
    }
    ?>
</main>

<?php include 'footer.php'; ?>
