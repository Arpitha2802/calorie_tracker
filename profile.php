<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'db.php';

$message = ''; // Initialize the message variable

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    
    // Calculate BMI
    $bmi = $weight / (($height / 100) ** 2);

    // Update the user data in the database
    $stmt = $conn->prepare("UPDATE users SET height = ?, weight = ?, age = ?, gender = ?, bmi = ? WHERE id = ?");
    $stmt->bind_param("iiisdi", $height, $weight, $age, $gender, $bmi, $_SESSION['user_id']);
    $stmt->execute();
    $stmt->close();

    // Set the message to be displayed
    $message = "Profile updated successfully. Your BMI is " . round($bmi, 2) . ". ";
    if ($bmi < 18.5) {
        $message .= "You are underweight.";
    } elseif ($bmi >= 18.5 && $bmi <= 24.9) {
        $message .= "You are normal weight.";
    } else {
        $message .= "You are overweight.";
    }
}

// Fetch user data for pre-filling the form
$stmt = $conn->prepare("SELECT height, weight, age, gender FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stmt->bind_result($height, $weight, $age, $gender);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="styles.css">
    <style>
     /* Add the styling here if needed, as per the two-column form layout */
     .container {
            width: 60%;
            margin: 0 auto;
            padding: 20px;
            background-color: rgba(221, 225, 226, 0.618);
            border-radius: 8px;
        }

        .message {
            padding: 10px;
            margin-bottom: 20px;
            background-color: #e0ffd4;
            border: 1px solid #4caf50;
            border-radius: 4px;
        }

        form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        form label {
            font-weight: bold;
        }

        form input, form select, form button {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        form button {
            background-color: #4caf50;
            color: white;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s ease;
        }

        form button:hover {
            background-color: #45a049;
        }

        .form-actions {
            grid-column: span 2;
            text-align: center;
        }

        body {
            background: url('dashboard.jpg') no-repeat center center fixed;
            background-size: cover;
        }
    
    
    </style>
</head>
<body style="background:url('dashboard.jpg')">
    <div class="container">
        <h1>Update Profile</h1>
        <?php if (!empty($message)) : ?>
            <div class="message"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="post">
            <label for="height">Height (cm):</label>
            <input type="number" id="height" name="height" value="<?= htmlspecialchars($height); ?>" required>

            <label for="weight">Weight (kg):</label>
            <input type="number" id="weight" name="weight" value="<?= htmlspecialchars($weight); ?>" required>

            <label for="age">Age:</label>
            <input type="number" id="age" name="age" value="<?= htmlspecialchars($age); ?>" required>

            <label for="gender">Gender:</label>
            <select id="gender" name="gender" required>
                <option value="Male" <?= $gender === 'Male' ? 'selected' : ''; ?>>Male</option>
                <option value="Female" <?= $gender === 'Female' ? 'selected' : ''; ?>>Female</option>
                <option value="Other" <?= $gender === 'Other' ? 'selected' : ''; ?>>Other</option>
            </select>

            <button type="submit">Save</button>
        </form>
        <p style="text-align: center;">Go to the <a href="dashboard.php">dashboard</a></p>
    </div>
</body>
</html>
