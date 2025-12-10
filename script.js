document.addEventListener('DOMContentLoaded', function () {
    const ctxLevel = document.getElementById('waterLevelChart').getContext('2d');
    const ctxFlow = document.getElementById('flowRateChart').getContext('2d');
    const statusText = document.getElementById('statusText');
    const statusCard = document.getElementById('statusCard');
    const historyBody = document.getElementById('historyBody');
    let latestMinutesToFlood = null;
    let latestPredictionStatus = null;


    // Initialize Charts
    const waterLevelChart = new Chart(ctxLevel, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Water Level (cm)',
                data: [],
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.2)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Height (cm)' }
                }
            }
        }
    });

    const flowRateChart = new Chart(ctxFlow, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Flow Rate (L/min)',
                data: [],
                borderColor: '#2ecc71',
                backgroundColor: 'rgba(46, 204, 113, 0.2)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Rate (L/min)' }
                }
            }
        }
    });

    function fetchData() {
        // Fetch latest data for status
        fetch('get_data.php?type=latest')
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success' && result.data) {
                    const data = result.data;
                    const level = parseFloat(data.water_level);

                    // Update Status
                    if (level > 50) {
                        statusText.textContent = 'DANGER: FLOOD ALERT!';
                        statusText.className = 'status-indicator status-alert';
                        statusCard.style.border = '2px solid #e74c3c';
                    } else if (latestMinutesToFlood !== null && latestMinutesToFlood < 10) {
                        statusText.textContent = 'DANGER: Predicted flood in ' + Math.round(latestMinutesToFlood) + ' minutes!';
                        statusText.className = 'status-indicator status-alert';
                        statusCard.style.border = '2px solid #e74c3c';
                    } else if (latestMinutesToFlood !== null && latestMinutesToFlood < 30) {
                        statusText.textContent = 'WARNING: Possible flood in ' + Math.round(latestMinutesToFlood) + ' minutes';
                        statusText.className = 'status-indicator status-warning';
                        statusCard.style.border = '2px solid #f1c40f';
                    } else {
                        statusText.textContent = 'Status: Normal';
                        statusText.className = 'status-indicator status-safe';
                        statusCard.style.border = 'none';
                    }
                }
            });

        // Fetch history for charts and table
        fetch('get_data.php?type=history')
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success' && result.data) {
                    const data = result.data; // Newest first

                    // Update Table
                    historyBody.innerHTML = '';
                    data.forEach(row => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>${row.recorded_at}</td>
                            <td>${row.water_level} cm</td>
                            <td>${row.flow_rate} L/min</td>
                        `;
                        historyBody.appendChild(tr);
                    });

                    // Update Charts (need oldest first)
                    const chartData = [...data].reverse();
                    const labels = chartData.map(d => {
                        const date = new Date(d.recorded_at);
                        return date.toLocaleTimeString();
                    });
                    const levels = chartData.map(d => d.water_level);
                    const flows = chartData.map(d => d.flow_rate);

                    waterLevelChart.data.labels = labels;
                    waterLevelChart.data.datasets[0].data = levels;
                    waterLevelChart.update();

                    flowRateChart.data.labels = labels;
                    flowRateChart.data.datasets[0].data = flows;
                    flowRateChart.update();
                }
            });

        // Fetch Notification Stats
        fetch('get_data.php?type=stats')
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success' && result.data) {
                    document.getElementById('activeRecipients').textContent = result.data.active_recipients;
                    document.getElementById('notificationsToday').textContent = result.data.notifications_today;
                }
            });

        // Fetch Flood Prediction
        fetch('predict_flood.php')
            .then(response => response.json())
            .then(data => {
                if (data.prediction_enabled) {
                    latestMinutesToFlood = data.minutes_to_flood;
                    latestPredictionStatus = data.status;
                    const card = document.getElementById('predictionCard');
                    const timeEl = document.getElementById('predictionTime');
                    const statusEl = document.getElementById('predictionStatus');
                    const rateEl = document.getElementById('predictionRate');

                    rateEl.textContent = data.rate_of_rise;
                    statusEl.textContent = data.status;

                    // Reset styles
                    card.style.borderLeft = '5px solid #bdc3c7'; // Default gray
                    timeEl.style.color = '#2c3e50';

                    if (data.minutes_to_flood !== null) {
                        if (data.minutes_to_flood <= 0) {
                            // Already flooded
                            timeEl.textContent = "FLOODED";
                            card.style.borderLeft = '5px solid #e74c3c'; // Red
                            timeEl.style.color = '#e74c3c';
                        } else {
                            // Prediction active
                            timeEl.textContent = data.estimated_time + " (" + Math.round(data.minutes_to_flood) + "m)";

                            if (data.minutes_to_flood < 10) {
                                card.style.borderLeft = '5px solid #e74c3c'; // Red
                                timeEl.style.color = '#e74c3c';
                            } else if (data.minutes_to_flood < 30) {
                                card.style.borderLeft = '5px solid #f1c40f'; // Yellow
                                timeEl.style.color = '#f39c12';
                            } else {
                                card.style.borderLeft = '5px solid #2ecc71'; // Green
                                timeEl.style.color = '#27ae60';
                            }
                        }
                    } else {
                        // No prediction (stable or falling)
                        timeEl.textContent = "--:--";
                        card.style.borderLeft = '5px solid #2ecc71'; // Green
                    }
                }
            })
            .catch(err => console.error('Prediction Error:', err));
    }

    function fetchWeather() {
        fetch('weather_api.php')
            .then(r => r.json())
            .then(w => {
                const card = document.getElementById('weatherCard');
                if (!card) return;

                if (!w.ok) {
                    document.getElementById('wCond').textContent = 'Error';
                    document.getElementById('wUpdated').textContent = w.error || 'Weather API error';
                    card.style.borderLeft = '5px solid #bdc3c7';
                    return;
                }

                document.getElementById('wTemp').textContent = w.temperature + ' °C';
                document.getElementById('wCond').textContent = w.condition + ' (' + w.description + ')';
                document.getElementById('wRain').textContent = w.rain_1h + ' mm';
                document.getElementById('wHum').textContent = w.humidity + ' %';
                document.getElementById('wWind').textContent = w.wind_speed + ' m/s';
                document.getElementById('wUpdated').textContent = w.last_update;

                // Color coding based on condition
                if (w.condition === 'Rain' || w.condition === 'Thunderstorm' || w.condition === 'Drizzle') {
                    card.style.borderLeft = '5px solid #3498db'; // Blue for rain
                } else if (w.condition === 'Clear') {
                    card.style.borderLeft = '5px solid #f1c40f'; // Sunny/Yellow
                } else if (w.condition === 'Clouds') {
                    card.style.borderLeft = '5px solid #95a5a6'; // Gray for clouds
                } else {
                    card.style.borderLeft = '5px solid #2ecc71'; // Green/Safe default
                }
            })
            .catch(err => {
                console.error('Weather Error:', err);
            });
    }

    // Initial fetch and interval
    fetchData();
    fetchWeather();
    setInterval(fetchData, 2000); // Update data every 2 seconds
    setInterval(fetchWeather, 60000); // Update weather every 60 seconds
});
