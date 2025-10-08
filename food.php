<?php
session_start();
require 'db.php';

// Fetch user's data (goal, gender, age, height, weight)
$stmt = $conn->prepare("SELECT goal, gender, age, height, weight FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stmt->bind_result($goal, $gender, $age, $height, $weight);
$stmt->fetch();
$stmt->close();

// Calculate BMR (Basal Metabolic Rate) using Mifflin-St Jeor equation
if ($gender === 'Male') {
    $bmr = 10 * $weight + 6.25 * $height - 5 * $age + 5;
} else {
    $bmr = 10 * $weight + 6.25 * $height - 5 * $age - 161;
}

// Calculate Total Daily Energy Expenditure (TDEE) based on activity level (set default to sedentary)
$activityLevel = 1.2; // Default for sedentary
// You could add a field to let users set their activity level or assume a default
// For simplicity, let's assume the user is sedentary
$tdee = $bmr * $activityLevel;

// Set calorie target based on goal
$calorieTarget = $tdee;
if ($goal === 'Loss') {
    $calorieTarget -= 500; // Calorie deficit for weight loss
} elseif ($goal === 'Gain') {
    $calorieTarget += 500; // Calorie surplus for weight gain
}

// Set default calorie target to 2000 if no goal is set
$calorieTarget = round($calorieTarget); // Round the target to avoid decimals

// Handle food logging
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $food = $_POST['food'];
    $servings = floatval($_POST['servings']);

    // Nutritionix API Integration
    $appId = '77eebfb9';
    $apiKey = '5b7fb017d96a9e483be21b54128f6424';
    $query = urlencode($food);
    $url = "https://trackapi.nutritionix.com/v2/natural/nutrients";

    $headers = [
        "x-app-id: $appId",
        "x-app-key: $apiKey",
        "Content-Type: application/json"
    ];
    $data = json_encode(["query" => $query]);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    $caloriesPerServing = $result['foods'][0]['nf_calories'] ?? 0;
    $totalCalories = $caloriesPerServing * $servings;

    // Log food in database
    $stmt = $conn->prepare("INSERT INTO food_log (user_id, food, servings, calories, log_date) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("isid", $_SESSION['user_id'], $food, $servings, $totalCalories);
    $stmt->execute();

    // Calculate daily calories
    $dailyCaloriesStmt = $conn->prepare("SELECT SUM(calories) FROM food_log WHERE user_id = ? AND DATE(log_date) = CURDATE()");
    $dailyCaloriesStmt->bind_param("i", $_SESSION['user_id']);
    $dailyCaloriesStmt->execute();
    $dailyCaloriesStmt->bind_result($dailyCalories);
    $dailyCaloriesStmt->fetch();

    echo "Food logged! Calories: $totalCalories (for $servings servings). Total today: $dailyCalories";

    if ($dailyCalories == $calorieTarget) {
        echo "<br>Congratulations! You've reached your daily calorie target.";
    } elseif ($dailyCalories > $calorieTarget) {
        echo "<br>Calorie intake exceeded.";
    }

    $stmt->close();
    $dailyCaloriesStmt->close();
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Log</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body style="background:url('dashboard.jpg')">
    <div class="container">
        <h1>Log Your Food</h1>
        <p>Calorie Target: <?= $calorieTarget; ?> kcal</p>
        <form method="post">
            <label for="food">Food:</label>
            <input type="text" id="food" name="food" required><br>

            <label for="servings">Servings:</label>
            <input type="number" id="servings" name="servings" step="0.1" required><br>
            
            <button type="submit" class="btn">Log Food</button>
            <p>Go to the dashboard <a href="dashboard.php">dashboard</a></p>
        </form>
    </div>
</body>
</html>
