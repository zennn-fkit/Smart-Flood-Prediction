<?php
require 'db.php';

header('Content-Type: application/json');

$type = isset($_GET['type']) ? $_GET['type'] : 'latest';

try {
    if ($type === 'history') {
        $stmt = $pdo->query("SELECT * FROM sensor_data ORDER BY recorded_at DESC LIMIT 10");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['status' => 'success', 'data' => $data]);
    } elseif ($type === 'stats') {
        // Get active recipients count
        $stmt = $pdo->query("SELECT COUNT(*) FROM recipients WHERE status = 'active'");
        $activeRecipients = $stmt->fetchColumn();

        // Get notifications sent today
        $stmt = $pdo->query("SELECT COUNT(*) FROM notifications WHERE DATE(created_at) = CURDATE()");
        $notificationsToday = $stmt->fetchColumn();

        // Get last notification status
        $stmt = $pdo->query("SELECT status, created_at FROM notifications ORDER BY created_at DESC LIMIT 1");
        $lastNotification = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            'status' => 'success', 
            'data' => [
                'active_recipients' => $activeRecipients,
                'notifications_today' => $notificationsToday,
                'last_notification' => $lastNotification
            ]
        ]);
    } else {
        $stmt = $pdo->query("SELECT * FROM sensor_data ORDER BY recorded_at DESC LIMIT 1");
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode(['status' => 'success', 'data' => $data]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
