<?php
session_start();
require 'db.php';

$userId = $_SESSION['user_id'];

// Default to current month and year
$selectedMonth = isset($_POST['month']) ? $_POST['month'] : date('m');
$selectedYear = isset($_POST['year']) ? $_POST['year'] : date('Y');

// Prepare the query to fetch daily total calories for the month
$stmt = $conn->prepare("\n    SELECT \n        DATE(log_date) AS date, \n        SUM(calories) AS total_calories \n    FROM \n        food_log \n    WHERE \n        user_id = ? \n        AND MONTH(log_date) = ? \n        AND YEAR(log_date) = ? \n    GROUP BY \n        DATE(log_date)\n    ORDER BY \n        DATE(log_date)");
$stmt->bind_param("iii", $userId, $selectedMonth, $selectedYear);
$stmt->execute();
$result = $stmt->get_result();

$report = [];
while ($row = $result->fetch_assoc()) {
    $report[] = $row;
}
$stmt->close();

// Calculate monthly total calories
$monthlyTotalCalories = array_sum(array_column($report, 'total_calories'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Report</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .report-container {
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #ccc;
            padding: 10px;
            background-color: #f9f9f9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body style="background:url('dashboard.jpg')">
    <div class="container">
        <h1>Monthly Tracking Report</h1>
        <form method="post">
            <label for="month">Month:</label>
            <select id="month" name="month">
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?= $m; ?>" <?= ($m == $selectedMonth) ? 'selected' : ''; ?>>
                        <?= date('F', mktime(0, 0, 0, $m, 1)); ?>
                    </option>
                <?php endfor; ?>
            </select>
            <label for="year">Year:</label>
            <select id="year" name="year">
                <?php for ($y = date('Y') - 5; $y <= date('Y'); $y++): ?>
                    <option value="<?= $y; ?>" <?= ($y == $selectedYear) ? 'selected' : ''; ?>>
                        <?= $y; ?>
                    </option>
                <?php endfor; ?>
            </select>
            <button type="submit">Filter</button>
        </form>
        <div class="report-container">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Total Calories (kcal)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($report as $entry): ?>
                        <tr>
                            <td><?= htmlspecialchars($entry['date']); ?></td>
                            <td><?= htmlspecialchars($entry['total_calories']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th>Total</th>
                        <th><?= $monthlyTotalCalories; ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</body>
</html>
