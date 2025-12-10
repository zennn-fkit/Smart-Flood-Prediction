<?php
require 'db.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $startLevel = floatval($_POST['start_level']);
    $rate = floatval($_POST['rate']); // cm per minute
    $interval = intval($_POST['interval']); // seconds between readings
    $count = intval($_POST['count']); // number of readings

    try {
        // Clear existing data for clean test? Optional, maybe just insert new
        if (isset($_POST['clear_data'])) {
            $pdo->exec("TRUNCATE TABLE sensor_data");
        }

        $stmt = $pdo->prepare("INSERT INTO sensor_data (water_level, flow_rate, recorded_at) VALUES (?, ?, ?)");
        
        // Insert data going back in time
        for ($i = $count - 1; $i >= 0; $i--) {
            $timeOffset = $i * $interval; // seconds ago
            $timestamp = date('Y-m-d H:i:s', time() - $timeOffset);
            
            // Calculate level: Current (Target) - (Rate * Minutes Ago)
            // Wait, if we want a positive rate of rise, older data should be lower.
            // Let's say we want the LATEST data to be StartLevel.
            // Then data $i steps ago (where $i=0 is latest) should be:
            // Level = StartLevel - (Rate * ($i * Interval / 60))
            
            $level = $startLevel - ($rate * ($i * $interval / 60));
            $flow = 50 + (rand(-5, 5)); // Random flow

            $stmt->execute([$level, $flow, $timestamp]);
        }
        
        $message = "Successfully inserted $count data points.";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test Flood Prediction</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { padding: 5px; width: 200px; }
        button { padding: 10px 20px; background: #3498db; color: white; border: none; cursor: pointer; }
        .success { color: green; }
    </style>
</head>
<body>
    <h1>Test Flood Prediction Data</h1>
    <?php if ($message): ?>
        <p class="success"><?= $message ?></p>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label>Current Water Level (cm):</label>
            <input type="number" step="0.1" name="start_level" value="45" required>
        </div>
        <div class="form-group">
            <label>Rate of Rise (cm/minute):</label>
            <input type="number" step="0.1" name="rate" value="2.0" required>
        </div>
        <div class="form-group">
            <label>Interval (seconds):</label>
            <input type="number" name="interval" value="60" required>
        </div>
        <div class="form-group">
            <label>Data Points:</label>
            <input type="number" name="count" value="15" required>
        </div>
        <div class="form-group">
            <label>
                <input type="checkbox" name="clear_data" value="1" style="width: auto;"> Clear existing data first
            </label>
        </div>
        <button type="button" onclick="submitForm()" style="...">Generate Data</button>
    </form>
    
    <br>
    <a href="predict_flood.php" target="_blank">Check Prediction JSON</a> | 
    <a href="dashboard.php" target="_blank">Go to Dashboard</a>
<script>
function submitForm() {
    // Get form data
    const form = document.querySelector('form');
    const formData = new FormData(form);
    
    // Submit via fetch
    fetch(form.action || 'test_prediction.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        // Redirect ke dashboard setelah 1 detik
        setTimeout(() => {
            window.location.href = 'dashboard.php';
        }, 1000);
    })
    .catch(error => console.error('Error:', error));
}
</script>
</body>
</html>
