<?php
session_start();
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $goal = $_POST['goal'];

    $stmt = $conn->prepare("UPDATE users SET goal = ? WHERE id = ?");
    $stmt->bind_param("si", $goal, $_SESSION['user_id']);
    $stmt->execute();

    echo "Goal updated successfully to $goal.";
    $stmt->close();
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Goals</title>
    <link rel="stylesheet" href="styles.css">
    <style>
    .message {
            padding: 10px;
            margin-bottom: 20px;
            background-color: #e0ffd4;
            border: 1px solid #4caf50;
            border-radius: 4px;
        }
    </style>
</head>
<body style="background:url('dashboard.jpg')">
    <div class="container">
        <h1>Set Your Goal</h1>
        <form method="post">
            <label>
                <input type="radio" name="goal" value="Loss" required> Loss
            </label><br>
            <label>
                <input type="radio" name="goal" value="Gain" required> Gain
            </label><br>
            <label>
                <input type="radio" name="goal" value="Maintain" required> Maintain
            </label><br>
            
            <button type="submit" class="btn">Set Goal</button>
            <p>go to the dashboard <a href="dashboard.php">dashboard</a></p>
        </form>
    </div>
</body>
</html>
