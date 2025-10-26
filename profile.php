<?php
include 'config.php';
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile - IFIC E-Learning</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main-content">
    <header>
        <div class="brand">
            <img src="assets/ific_logo.png" alt="IFIC Bank">
            <h1>Profile</h1>
        </div>
    </header>

    <div class="course-content">
        <h2>User Profile</h2>
        <p>This page will contain profile options later.</p>
        <a href="index.php" class="back-link">← Back to Home</a>
    </div>
</div>

</body>
</html>
