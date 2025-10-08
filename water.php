<?php
session_start();
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $water = $_POST['water'];
    $stmt = $conn->prepare("INSERT INTO water_log (user_id, water, log_date) VALUES (?, ?, NOW())");
    $stmt->bind_param("ii", $_SESSION['user_id'], $water);
    $stmt->execute();

    // Calculate daily water intake
    $dailyWaterStmt = $conn->prepare("SELECT SUM(water) FROM water_log WHERE user_id = ? AND DATE(log_date) = CURDATE()");
    $dailyWaterStmt->bind_param("i", $_SESSION['user_id']);
    $dailyWaterStmt->execute();
    $dailyWaterStmt->bind_result($dailyWater);
    $dailyWaterStmt->fetch();

    echo "Water logged! Total today: $dailyWater ml.";

    if ($dailyWater >= 2000) {
        echo "<br>Great job! You've met your daily water intake goal.";
    }

    $stmt->close();
    $dailyWaterStmt->close();
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Water Intake</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body style="background:url('water.jpg')">
    <div class="container">
        <h1>Log Your Water Intake</h1>
        <form method="post">
            <label for="water">Water (ml):</label>
            <input type="number" id="water" name="water" required><br>
            
            <button type="submit" class="btn">Log Water</button>
            <p>go to the dashboard <a href="dashboard.php">dashboard</a></p>
        </form>
    </div>
</body>
</html>
