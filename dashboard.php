<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flood Monitoring Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        /* COMPACT STYLING - OVERRIDE DEFAULT */
        
        /* Chart height kecilin */
        .chart-card {
            padding: 12px !important;
        }
        
        .chart-card canvas {
            max-height: 280px !important;
        }
        
        /* Status card compact */
        .status-card {
            padding: 12px !important;
            margin-bottom: 15px !important;
        }
        
        .status-indicator {
            font-size: 1.6em !important;
            margin-top: 5px !important;
        }
        
        /* Widget/Card styling */
        .card {
            padding: 12px !important;
        }
        
        .card h3 {
            margin: 0 0 8px 0 !important;
            font-size: 0.9em !important;
        }
        
        .card p {
            margin: 5px 0 !important;
            font-size: 1.5em !important;
        }
        
        .card a {
            font-size: 0.85em !important;
        }
        
        /* Table compact */
        table {
            font-size: 0.9em !important;
        }
        
        table th,
        table td {
            padding: 8px !important;
        }
        
        /* Button styling */
        button {
            padding: 8px 15px !important;
            font-size: 0.9em !important;
        }
        
        /* Header */
        header {
            margin-bottom: 15px !important;
        }
        
        h1 {
            margin-bottom: 5px !important;
        }
        
        /* Container spacing */
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* History container */
        .history-container {
            padding: 12px !important;
        }
        /* SPACING ANTAR CONTAINER */
    .row.mb-4 {
        margin-bottom: 30px !important;
    }
    
    .charts-container {
        margin-bottom: 30px !important;
    }
    
    .chart-card {
        margin-bottom: 15px !important;
    }
    
    header {
        margin-bottom: 20px !important;
    }
    
    .status-card {
        margin-bottom: 25px !important;
    }
    
    .history-container {
        margin-top: 20px !important;
    }
</style>
    </style>
</head>

<body>
    <div class="container">
        <header>
            <h1>Flood Monitoring System</h1>
            <p>Realtime Water Level & Flow Rate Monitoring</p>
        </header>

        <div id="statusCard" class="status-card">
            <h2>Current Status</h2>
            <div id="statusText" class="status-indicator">Loading...</div>
        </div>

        <!-- Notification Widgets -->
        <div class="row mb-4" style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <!-- Flood Prediction Widget -->
            <div class="card p-3" id="predictionCard" style="flex: 1; min-width: 250px; background: white; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border-left: 5px solid #bdc3c7;">
                <h3>Flood Prediction</h3>
                <p id="predictionTime" style="font-size: 1.5em; font-weight: bold;">--:--</p>
                <div style="font-size: 0.9em; color: #7f8c8d;">
                    <span id="predictionStatus">Analyzing trend...</span><br>
                    <small>Rate: <span id="predictionRate">0</span> cm/min</small>
                </div>
            </div>

            <!-- Weather Status Widget -->
            <div class="card p-3" id="weatherCard" style="flex: 1; min-width: 250px; background: white; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border-left: 5px solid #bdc3c7;">
                <h3>Weather Status (Semarang)</h3>
                <div style="font-size: 0.9em; color: #2c3e50;">
                    <div style="display: flex; justify-content: space-between;">
                        <span>Temp: <strong id="wTemp">-- °C</strong></span>
                        <span>Rain (1h): <strong id="wRain">-- mm</strong></span>
                    </div>
                    <div style="margin-top: 5px;">
                        Condition: <strong id="wCond">--</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-top: 5px;">
                        <span>Hum: <span id="wHum">-- %</span></span>
                        <span>Wind: <span id="wWind">-- m/s</span></span>
                    </div>
                    <div style="margin-top: 5px; font-size: 0.8em; color: #7f8c8d;">
                        Updated: <span id="wUpdated">--:--</span>
                    </div>
                </div>
            </div>

            <div class="card p-3" style="flex: 1; min-width: 250px; background: white; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <h3>Active Recipients</h3>
                <p id="activeRecipients" style="font-size: 1.5em; font-weight: bold;">-</p>
                <a href="admin/manage_recipients.php" style="color: var(--primary-color); text-decoration: none;">Manage</a>
            </div>
            <div class="card p-3" style="flex: 1; min-width: 250px; background: white; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <h3>Notifications Today</h3>
                <p id="notificationsToday" style="font-size: 1.5em; font-weight: bold;">-</p>
                <a href="admin/notifications_log.php" style="color: var(--primary-color); text-decoration: none;">View Logs</a>
            </div>
            <div class="card p-3" style="flex: 1; min-width: 250px; background: white; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <h3>Emergency</h3>
                <form action="admin/test_notification.php" method="POST" target="_blank">
                    <input type="hidden" name="test_type" value="simulate_flood">
                    <input type="hidden" name="water_level" value="999">
                    <button type="submit" style="background: var(--danger-color); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; width: 100%;">NOTIFY ALL</button>
                </form>
            </div>
        </div>

        <div class="charts-container">
            <div class="chart-card">
                <canvas id="waterLevelChart"></canvas>
            </div>
            <div class="chart-card">
                <canvas id="flowRateChart"></canvas>
            </div>
        </div>

        <div class="history-container">
            <h2>Recent History</h2>
            <table>
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Water Level</th>
                        <th>Flow Rate</th>
                    </tr>
                </thead>
                <tbody id="historyBody">
                    <!-- Data will be populated here -->
                </tbody>
            </table>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
