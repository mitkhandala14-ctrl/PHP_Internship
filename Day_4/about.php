<?php 
include 'header.php'; 
include 'nav.php'; 
?>

<main>
    <h3>About Us Page</h3>

    <?php
    if (isset($_SESSION['username'])) {
        echo "<h4>Hello again, " . htmlspecialchars($_SESSION['username']) . "!</h4>";
        echo "<p>Aa naam <b>Session</b> mathi aavi rahyu chhe.</p>";
    } else {
        echo "<p>Hello Guest! Home page par jaine tamaru naam enter karo.</p>";
    }
    ?>
    <p>Theme choice <b>Cookie</b> ma save chhe, etle page refresh karshe to pan theme e j rahese.</p>
</main>

<?php include 'footer.php'; ?>
