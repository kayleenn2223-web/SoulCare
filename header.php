<?php
// Initialize the session
session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Mood Tracker - Mental Health'; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <nav class="main-nav">
            <a href="index.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">Tracker</a>
            <a href="jurnal.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'jurnal.php') ? 'active' : ''; ?>">Jurnal</a>
            <a href="treatment.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'treatment.php') ? 'active' : ''; ?>">Treatment</a>
            <a href="chatbot.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'chatbot.php') ? 'active' : ''; ?>">Chatbot</a>
            <a href="logout.php" class="nav-link logout-btn">Logout</a>
        </nav>