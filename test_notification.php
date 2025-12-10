<?php
require 'db.php';
require 'send_notification.php';

header('Content-Type: application/json');

$water_level = isset($_GET['water_level']) ? floatval($_GET['water_level']) : 0;

if ($water_level > 0) {
    $result = checkAndSendAlert($water_level);
    echo json_encode($result);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Please provide water_level parameter > 0']);
}
?>
