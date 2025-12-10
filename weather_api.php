<?php
require 'config.php';

header('Content-Type: application/json');

// Build URL
$url = OPENWEATHER_API_URL . "?lat=" . OPENWEATHER_LAT . "&lon=" . OPENWEATHER_LON . "&appid=" . OPENWEATHER_API_KEY . "&units=metric";

// Initialize cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Timeout after 10 seconds

// Execute
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);

curl_close($ch);

// Handle cURL Error
if ($curlError) {
    echo json_encode([
        "ok" => false, 
        "error" => "CURL error: " . $curlError
    ]);
    exit;
}

// Handle HTTP Error
if ($httpCode !== 200) {
    echo json_encode([
        "ok" => false, 
        "error" => "HTTP " . $httpCode,
        "raw" => substr($response, 0, 100) // Show first 100 chars of response
    ]);
    exit;
}

// Parse Response
$data = json_decode($response, true);

if (!$data) {
    echo json_encode([
        "ok" => false, 
        "error" => "JSON decode error"
    ]);
    exit;
}

// Extract Data
$result = [
    "ok" => true,
    "temperature" => $data['main']['temp'] ?? 0,
    "humidity" => $data['main']['humidity'] ?? 0,
    "pressure" => $data['main']['pressure'] ?? 0,
    "wind_speed" => $data['wind']['speed'] ?? 0,
    "condition" => $data['weather'][0]['main'] ?? 'Unknown',
    "description" => $data['weather'][0]['description'] ?? '',
    "rain_1h" => $data['rain']['1h'] ?? 0,
    "last_update" => date('Y-m-d H:i:s')
];

echo json_encode($result);
?>
