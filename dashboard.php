<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch username for greeting
require 'db.php';
$stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stmt->bind_result($username);
$stmt->fetch();
$stmt->close();

// Simple greeting
$greeting = "Hello";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body style="background:url('dashboard.jpg')">
    <div class="container">
        <h1><?= $greeting; ?>, <?= htmlspecialchars($username); ?>!</h1>
        <h2>Welcome to your Dashboard</h2>
        <nav>
            <a href="profile.php">Profile</a> |
            <a href="goals.php">Goals</a> |
            <a href="food.php">Food</a> |
            <a href="water.php">Water</a> |
            <a href="report.php">report</a> |
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</body>
</html>
