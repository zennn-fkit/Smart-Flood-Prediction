<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iot_banjir";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$tinggi_air = isset($_GET['tinggi']) ? $_GET['tinggi'] : null;
$status = isset($_GET['status']) ? $_GET['status'] : null;

if ($tinggi_air === null || $status === null) {
    echo json_encode(["error" => "Parameter tinggi dan status diperlukan"]);
    exit;
}

$tinggi_air = intval($tinggi_air);
$status = htmlspecialchars($status);

$sql = "INSERT INTO sensor_air (tinggi_air, status) VALUES ($tinggi_air, '$status')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["success" => true, "message" => "Data berhasil disimpan"]);
} else {
    echo json_encode(["error" => $conn->error]);
}

$conn->close();
?>
