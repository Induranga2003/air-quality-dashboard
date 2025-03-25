<!DOCTYPE html>
<html>
<head>
    <title>Colombo AQI Dashboard</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { margin: 0; padding: 0; font-family: Arial; }
        #map { height: 100vh; width: 100%; }
        
        /* Popup Styles */
        .aqi-popup { min-width: 320px; }
        .aqi-header { 
            display: flex; 
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .aqi-value {
            font-size: 24px;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 4px;
            color: white;
            text-align: center;
        }
        .pollutant-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            margin: 10px 0;
        }
        .pollutant-card {
            background: #f8f9fa;
            border-radius: 6px;
            padding: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .pollutant-name {
            font-weight: bold;
            color: #495057;
            font-size: 14px;
        }
        .pollutant-value {
            font-size: 16px;
            color: #212529;
        }
        .pollutant-unit {
            font-size: 12px;
            color: #6c757d;
        }
        .timestamp {
            font-size: 12px;
            color: #6c757d;
            text-align: right;
            margin-top: 8px;
        }
        .sensor-name {
            font-size: 18px;
            font-weight: bold;
            color: #212529;
        }
        
        /* Legend */
        #legend {
            position: absolute;
            bottom: 30px;
            right: 10px;
            z-index: 1000;
            background: white;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        .legend-item { 
            display: flex; 
            align-items: center; 
            margin: 5px 0;
        }
        .legend-color { 
            width: 20px; 
            height: 20px; 
            margin-right: 8px;
            border: 1px solid #ddd;
        }
        
        /* Time Controls */
        .time-controls {
            position: absolute;
            top: 10px;
            left: 50px;
            z-index: 1000;
        }
    </style>
</head>
<body>
    <div id="map"></div>
    
    <!-- AQI Color Legend -->
    <div id="legend">
        <h6>AQI Legend</h6>
        <div class="legend-item">
            <div class="legend-color" style="background:#009966;"></div>
            <span>Good (0-50)</span>
        </div>
        <div class="legend-item">
            <div class="legend-color" style="background:#ffde33;"></div>
            <span>Moderate (51-100)</span>
        </div>
        <div class="legend-item">
            <div class="legend-color" style="background:#ff9933;"></div>
            <span>Unhealthy for Sensitive Groups (101-150)</span>
        </div>
        <div class="legend-item">
            <div class="legend-color" style="background:#cc0033;"></div>
            <span>Unhealthy (151-200)</span>
        </div>
        <div class="legend-item">
            <div class="legend-color" style="background:#660099;"></div>
            <span>Very Unhealthy (201-300)</span>
        </div>
        <div class="legend-item">
            <div class="legend-color" style="background:#7e0023;"></div>
            <span>Hazardous (301-500)</span>
        </div>
    </div>
    
    <!-- Time Range Controls -->
    <div class="time-controls btn-group">
        <button class="btn btn-sm btn-primary" onclick="loadData('24h')">24 Hours</button>
        <button class="btn btn-sm btn-primary" onclick="loadData('7d')">7 Days</button>
        <button class="btn btn-sm btn-primary" onclick="loadData('1m')">1 Month</button>
    </div>

    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        // Initialize map centered on Colombo
        const map = L.map('map').setView([6.9271, 79.8612], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        let markers = [];
        let currentChart = null;

        // AQI color scale
        function getAqiColor(aqi) {
            aqi = parseInt(aqi) || 0;
            return aqi <= 50 ? '#009966' :
                   aqi <= 100 ? '#ffde33' :
                   aqi <= 150 ? '#ff9933' :
                   aqi <= 200 ? '#cc0033' :
                   aqi <= 300 ? '#660099' : '#7e0023';
        }

        // AQI description
        function getAqiDescription(aqi) {
            aqi = parseInt(aqi) || 0;
            return aqi <= 50 ? 'Good' :
                   aqi <= 100 ? 'Moderate' :
                   aqi <= 150 ? 'Unhealthy for Sensitive Groups' :
                   aqi <= 200 ? 'Unhealthy' :
                   aqi <= 300 ? 'Very Unhealthy' : 'Hazardous';
        }

        // Format pollutant values with units
        function formatPollutant(value, pollutant) {
            const units = {
                'pm25': 'µg/m³', 
                'pm10': 'µg/m³',
                'o3': 'ppb', 
                'no2': 'ppb', 
                'so2': 'ppb', 
                'co': 'ppm'
            };
            return `${parseFloat(value).toFixed(2)} <span class="pollutant-unit">${units[pollutant]}</span>`;
        }

        // Load sensor data
        function loadData(timeRange = '24h') {
            axios.get(`/api/sensors-with-aqi?range=${timeRange}`)
                .then(response => {
                    // Clear existing markers
                    markers.forEach(marker => map.removeLayer(marker));
                    markers = [];
                    
                    // Process each sensor
                    response.data.sensors.forEach(sensor => {
                        const aqi = sensor.aqi_level;
                        const color = getAqiColor(aqi);
                        
                        // Create marker
                        const marker = L.circleMarker(
                            [parseFloat(sensor.latitude), parseFloat(sensor.longitude)],
                            {
                                radius: 12,
                                fillColor: color,
                                color: "#333",
                                weight: 1,
                                fillOpacity: 0.8
                            }
                        ).addTo(map);
                        
                        // Create popup content
                        const popupContent = `
                            <div class="aqi-popup">
                                <div class="aqi-header">
                                    <div class="sensor-name">${sensor.name}</div>
                                    <div class="aqi-value" style="background: ${color}">
                                        ${aqi}
                                    </div>
                                </div>
                                <div style="text-align:center;margin-bottom:8px;">
                                    ${getAqiDescription(aqi)} Air Quality
                                </div>
                                
                                <div class="pollutant-grid">
                                    ${Object.entries({
                                        pm25: 'PM₂.₅', 
                                        pm10: 'PM₁₀', 
                                        o3: 'Ozone (O₃)', 
                                        no2: 'Nitrogen Dioxide (NO₂)', 
                                        so2: 'Sulfur Dioxide (SO₂)', 
                                        co: 'Carbon Monoxide (CO)'
                                    }).map(([key, name]) => `
                                    <div class="pollutant-card">
                                        <div class="pollutant-name">${name}</div>
                                        <div class="pollutant-value">
                                            ${formatPollutant(sensor[key], key)}
                                        </div>
                                    </div>`).join('')}
                                </div>
                                
                                <div class="timestamp">
                                    Updated: ${new Date(sensor.updated_at).toLocaleString()}
                                </div>
                                
                                <button class="btn btn-sm btn-outline-primary w-100 mt-2" 
                                    onclick="viewHistory(${sensor.id}, '${timeRange}', this)">
                                    View Historical Trends
                                </button>
                            </div>
                        `;
                        
                        marker.bindPopup(popupContent);
                        markers.push(marker);
                    });
                })
                .catch(error => {
                    console.error('Error loading sensors:', error);
                    alert('Failed to load air quality data. Please try again later.');
                });
        }

        // View historical data
        function viewHistory(sensorId, timeRange, button) {
            const popup = button.closest('.leaflet-popup-content');
            popup.innerHTML = '<div class="text-center py-3">Loading history...</div>';
            
            axios.get(`/api/aqi-history/${sensorId}?range=${timeRange}`)
                .then(response => {
                    const sensor = response.data.sensor;
                    const history = response.data.history;
                    
                    popup.innerHTML = `
                        <div class="aqi-popup">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="m-0">${sensor.name}</h5>
                                <button class="btn btn-sm btn-outline-secondary" 
                                    onclick="loadData('${timeRange}')">
                                    ← Back
                                </button>
                            </div>
                            
                            <div class="chart-container" style="height: 200px;">
                                <canvas id="historyChart"></canvas>
                            </div>
                            
                            <div class="timestamp mt-2">
                                Showing: ${timeRange === '24h' ? '24 Hours' : 
                                          timeRange === '7d' ? '7 Days' : '1 Month'}
                            </div>
                        </div>
                    `;
                    
                    // Render chart after popup opens
                    setTimeout(() => {
                        const ctx = document.getElementById('historyChart').getContext('2d');
                        
                        if (currentChart) {
                            currentChart.destroy();
                        }
                        
                        currentChart = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: history.map(item => 
                                    new Date(item.created_at).toLocaleTimeString([], 
                                    { hour: '2-digit', minute: '2-digit' })
                                ),
                                datasets: [{
                                    label: 'AQI',
                                    data: history.map(item => item.aqi_level),
                                    borderColor: '#333',
                                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                    borderWidth: 2,
                                    pointBackgroundColor: history.map(item => getAqiColor(item.aqi_level)),
                                    pointRadius: 3,
                                    tension: 0.1
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        callbacks: {
                                            label: (context) => `AQI: ${context.parsed.y}`
                                        }
                                    }
                                },
                                scales: {
                                    y: { 
                                        beginAtZero: false,
                                        title: { display: true, text: 'AQI Value' }
                                    }
                                }
                            }
                        });
                    }, 100);
                })
                .catch(error => {
                    console.error('Error loading history:', error);
                    popup.innerHTML = '<div class="text-danger">Error loading historical data</div>';
                });
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', () => {
            loadData('24h');
        });
    </script>
</body>
</html>