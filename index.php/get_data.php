<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iot_banjir";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Koneksi gagal"]));
}

// Set header JSON
header('Content-Type: application/json');

// Ambil 20 data terakhir
$sql = "SELECT id, tinggi_air, status, waktu FROM sensor_air ORDER BY id DESC LIMIT 20";
$result = $conn->query($sql);

$data = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

// Reverse untuk urutan dari yang lama ke baru (cocok untuk grafik)
$data = array_reverse($data);

// Output JSON
echo json_encode($data);

$conn->close();
?>
