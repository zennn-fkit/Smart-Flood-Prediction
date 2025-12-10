<?php
require 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET' || $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Support both GET and POST for easier testing with sensors
    $water_level = isset($_REQUEST['water_level']) ? floatval($_REQUEST['water_level']) : null;
    $flow_rate = isset($_REQUEST['flow_rate']) ? floatval($_REQUEST['flow_rate']) : null;

    if ($water_level !== null && $flow_rate !== null) {
        try {
            $stmt = $pdo->prepare("INSERT INTO sensor_data (water_level, flow_rate) VALUES (?, ?)");
            $stmt->execute([$water_level, $flow_rate]);
            
            // Check for flood alert
            require_once 'send_notification.php';
            $alertResult = checkAndSendAlert($water_level);
            
            echo json_encode([
                'status' => 'success', 
                'message' => 'Data inserted successfully',
                'alert' => $alertResult
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
    }
} else {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
}
?>
