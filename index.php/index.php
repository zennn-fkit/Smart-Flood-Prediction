<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iot_banjir";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Jika ada parameter GET, insert data
if (isset($_GET['tinggi']) && isset($_GET['status'])) {
    $tinggi_air = intval($_GET['tinggi']);
    $status = htmlspecialchars($_GET['status']);
    
    $sql = "INSERT INTO sensor_air (tinggi_air, status) VALUES ($tinggi_air, '$status')";
    $conn->query($sql);
}

// Ambil data terakhir
$sql = "SELECT tinggi_air, status, waktu FROM sensor_air ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);
$lastData = $result->fetch_assoc();

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Banjir</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .status-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: center;
            border-left: 5px solid #667eea;
        }

        .status-value {
            font-size: 48px;
            font-weight: bold;
            margin: 10px 0;
        }

        .status-text {
            font-size: 24px;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 5px;
            display: inline-block;
            margin-top: 10px;
        }

        .status-aman {
            background: #d4edda;
            color: #155724;
        }

        .status-waspada {
            background: #fff3cd;
            color: #856404;
        }

        .status-bahaya {
            background: #f8d7da;
            color: #721c24;
        }

        .chart-container {
            position: relative;
            height: 400px;
            margin-bottom: 30px;
        }

        .info {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            color: #0066cc;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .test-section {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .test-section h3 {
            margin-bottom: 10px;
            color: #333;
        }

        .test-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-test {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-aman {
            background: #28a745;
            color: white;
        }

        .btn-aman:hover {
            background: #218838;
        }

        .btn-waspada {
            background: #ffc107;
            color: black;
        }

        .btn-waspada:hover {
            background: #e0a800;
        }

        .btn-bahaya {
            background: #dc3545;
            color: white;
        }

        .btn-bahaya:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🌊 Sistem Monitoring Ketinggian Air</h1>

        <div class="status-card">
            <p>Ketinggian Air Saat Ini</p>
            <div class="status-value" id="tinggi">
                <?php echo $lastData ? $lastData['tinggi_air'] . ' cm' : 'N/A'; ?>
            </div>
            <div class="status-text <?php echo 'status-' . strtolower($lastData['status'] ?? 'N/A'); ?>">
                <?php echo $lastData ? $lastData['status'] : 'Belum ada data'; ?>
            </div>
            <p style="font-size: 12px; color: #666; margin-top: 10px;">
                Update: <?php echo $lastData ? date('d-m-Y H:i:s', strtotime($lastData['waktu'])) : 'N/A'; ?>
            </p>
        </div>

        <div class="chart-container">
            <canvas id="grafikAir"></canvas>
        </div>

        <div class="info">
            Data diperbarui setiap 5 detik secara otomatis
        </div>

        <div class="test-section">
            <h3>🧪 Test Input Data Manual:</h3>
            <div class="test-buttons">
                <a href="?tinggi=50&status=AMAN" class="btn-test btn-aman">Input: 50cm AMAN</a>
                <a href="?tinggi=80&status=WASPADA" class="btn-test btn-waspada">Input: 80cm WASPADA</a>
                <a href="?tinggi=120&status=BAHAYA" class="btn-test btn-bahaya">Input: 120cm BAHAYA</a>
                <a href="?tinggi=90&status=WASPADA" class="btn-test btn-waspada">Input: 90cm WASPADA</a>
                <a href="?tinggi=60&status=AMAN" class="btn-test btn-aman">Input: 60cm AMAN</a>
            </div>
        </div>
    </div>

    <script>
        let chart;

        function initChart() {
            const ctx = document.getElementById('grafikAir').getContext('2d');
            chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Ketinggian Air (cm)',
                        data: [],
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: '#667eea',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 200
                        }
                    }
                }
            });
        }

        function updateData() {
            fetch('get_data.php')
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        const lastItem = data[data.length - 1];
                        document.getElementById('tinggi').textContent = lastItem.tinggi_air + ' cm';

                        chart.data.labels = data.map(item => 
                            new Date(item.waktu).toLocaleTimeString('id-ID')
                        );
                        chart.data.datasets[0].data = data.map(item => item.tinggi_air);
                        chart.update();
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        window.addEventListener('load', function() {
            initChart();
            updateData();
            setInterval(updateData, 5000);
        });
    </script>
</body>
</html>
