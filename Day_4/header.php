<?php
session_start();

// User nu name session ma save karva mate
if (isset($_POST['save_name'])) {
    $_SESSION['username'] = $_POST['username'];
}

// Theme change karva ane Cookie ma save karva mate (30 days)
if (isset($_GET['theme'])) {
    $theme = $_GET['theme'];
    setcookie("site_theme", $theme, time() + (86400 * 30), "/");
    $_COOKIE['site_theme'] = $theme; // Immediate effect mate
}

// Default theme 'light' rakhse
$current_theme = isset($_COOKIE['site_theme']) ? $_COOKIE['site_theme'] : 'light';

// Theme mujab colors set karva
$bg_color = ($current_theme == 'dark') ? '#222222' : '#ffffff';
$text_color = ($current_theme == 'dark') ? '#ffffff' : '#000000';
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP Sessions, Cookies & Includes</title>
    <style>
        body {
            background-color: <?php echo $bg_color; ?>;
            color: <?php echo $text_color; ?>;
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        a { color: <?php echo ($current_theme == 'dark') ? '#4da6ff' : '#0066cc'; ?>; margin-right: 15px; }
        header, nav, footer { padding: 10px; border: 1px solid #888; margin-bottom: 15px; }
    </style>
</head>
<body>

<header>
    <h2>My PHP Website</h2>
    <p>Current Theme: <strong><?php echo ucfirst($current_theme); ?></strong></p>
</header>
