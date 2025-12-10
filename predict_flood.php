<?php
require 'db.php';

header('Content-Type: application/json');

// Configuration
$THRESHOLD = 50; // cm
$SAMPLE_LIMIT = 15; // Number of data points to analyze

function getLatestSensorData($pdo, $limit) {
    $stmt = $pdo->prepare("SELECT water_level, recorded_at FROM sensor_data ORDER BY recorded_at DESC LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function calculateRateOfRise($data) {
    if (count($data) < 2) {
        return 0;
    }

    // Sort data by time ascending for calculation
    usort($data, function($a, $b) {
        return strtotime($a['recorded_at']) - strtotime($b['recorded_at']);
    });

    $n = count($data);
    $sumX = 0;
    $sumY = 0;
    $sumXY = 0;
    $sumXX = 0;

    $startTime = strtotime($data[0]['recorded_at']);

    foreach ($data as $row) {
        // X = time in minutes from start
        $x = (strtotime($row['recorded_at']) - $startTime) / 60;
        $y = floatval($row['water_level']);

        $sumX += $x;
        $sumY += $y;
        $sumXY += ($x * $y);
        $sumXX += ($x * $x);
    }

    // Linear Regression Slope (m) = (n*Σxy - Σx*Σy) / (n*Σx² - (Σx)²)
    $denominator = ($n * $sumXX) - ($sumX * $sumX);
    
    if ($denominator == 0) return 0;

    $slope = (($n * $sumXY) - ($sumX * $sumY)) / $denominator;
    
    return $slope; // cm per minute
}

function getFloodPrediction($pdo, $threshold, $limit) {
    $data = getLatestSensorData($pdo, $limit);
    
    if (empty($data)) {
        return [
            "prediction_enabled" => false,
            "status" => "No data available"
        ];
    }

    $currentLevel = floatval($data[0]['water_level']); // Latest data point
    $rateOfRise = calculateRateOfRise($data);
    
    $minutesToFlood = null;
    $estimatedTime = null;
    $status = "Normal";

    if ($currentLevel >= $threshold) {
        $status = "FLOODED - Threshold Exceeded!";
        $minutesToFlood = 0;
    } elseif ($rateOfRise > 0) {
        $remainingDistance = $threshold - $currentLevel;
        $minutesToFlood = $remainingDistance / $rateOfRise;
        
        $estimatedTime = date('H:i', strtotime("+$minutesToFlood minutes"));
        
        if ($minutesToFlood < 10) {
            $status = "DANGER - Banjir dalam " . round($minutesToFlood) . " menit!";
        } elseif ($minutesToFlood < 30) {
            $status = "WARNING - Banjir dalam " . round($minutesToFlood) . " menit";
        } else {
            $status = "Perkiraan banjir: " . $estimatedTime;
        }
    } else {
        $status = "Level air stabil atau turun";
    }

    return [
        "prediction_enabled" => true,
        "current_level" => $currentLevel,
        "rate_of_rise" => round($rateOfRise, 2),
        "threshold" => $threshold,
        "minutes_to_flood" => $minutesToFlood !== null ? round($minutesToFlood, 2) : null,
        "estimated_time" => $estimatedTime,
        "status" => $status
    ];
}

try {
    $result = getFloodPrediction($pdo, $THRESHOLD, $SAMPLE_LIMIT);
    echo json_encode($result);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
