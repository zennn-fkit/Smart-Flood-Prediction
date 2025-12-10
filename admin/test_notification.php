<?php
require '../db.php';
require '../send_notification.php';

$message = '';
$alertType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['test_type'])) {
        if ($_POST['test_type'] === 'manual') {
            $phone = $_POST['phone'];
            $msg = $_POST['message'];
            // Manual insert to notifications table
            try {
                $stmt = $pdo->prepare("INSERT INTO notifications (phone, message, status) VALUES (?, ?, 'pending')");
                $stmt->execute([$phone, $msg]);
                $message = "Test SMS queued for $phone";
                $alertType = "success";
            } catch (PDOException $e) {
                $message = "Error: " . $e->getMessage();
                $alertType = "danger";
            }
        } elseif ($_POST['test_type'] === 'simulate_flood') {
            $level = floatval($_POST['water_level']);
            $result = checkAndSendAlert($level);
            if ($result['status'] === 'success') {
                $message = "Flood alert simulated! Queued " . $result['queued'] . " messages.";
                $alertType = "success";
            } elseif ($result['status'] === 'no_alert_needed') {
                $message = "Water level $level is safe. No alert sent.";
                $alertType = "info";
            } else {
                $message = "Error: " . $result['message'];
                $alertType = "danger";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Notification - Flood Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2>Test Notifications</h2>
        <a href="../dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>
        <a href="manage_recipients.php" class="btn btn-primary mb-3">Manage Recipients</a>
        <a href="notifications_log.php" class="btn btn-info mb-3">View Logs</a>

        <?php if ($message): ?>
            <div class="alert alert-<?= $alertType ?>"><?= $message ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">Manual SMS Test</div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="test_type" value="manual">
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control" name="phone" placeholder="08..." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" name="message" rows="3" required>Test message from Flood System</textarea>
                            </div>
                            <button type="submit" class="btn btn-warning">Send Test SMS</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">Simulate Flood Alert</div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="test_type" value="simulate_flood">
                            <div class="mb-3">
                                <label class="form-label">Water Level (cm)</label>
                                <input type="number" class="form-control" name="water_level" value="60" required>
                                <div class="form-text">Levels > 50cm will trigger alerts to ALL active recipients.</div>
                            </div>
                            <button type="submit" class="btn btn-danger">Simulate Flood</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
