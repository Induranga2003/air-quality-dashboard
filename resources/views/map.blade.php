<!DOCTYPE html>
<html>
<head>
    <title>Colombo Air Quality Dashboard</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
    body { 
        margin: 0; 
        padding: 0; 
        font-family: 'Segoe UI', Roboto, sans-serif; 
    }

    #map { 
        height: 100vh; 
        width: 100%; 
        margin-top: 60px; /* Add margin to account for header */
    }
    
    /* Top Bar Styling */
    .top-bar {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        background: rgba(31, 41, 55, 0.8);
        backdrop-filter: blur(12px);
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        height: 60px;
    }
    
    .top-bar h1 {
        font-size: 1.5rem;
        font-weight: 600;
        margin: 0;
        padding-left: 10px;
        background: linear-gradient(to right, #10b981, #3b82f6);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    #current-time {
        font-size: 1rem;
        font-weight: bold;
        color: white;
        padding-left: 1100px;
    }
    
    /* Popup Styles */
    .aqi-popup {
        min-width: 320px;
        max-width: 350px;
        padding: 15px;
        box-sizing: border-box;
    }
    
    .aqi-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    
    .aqi-indicator {
        font-size: 16px;
        font-weight: bold;
        padding: 8px 16px;
        border-radius: 20px;
        color: white;
        text-align: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        margin: 10px 0;
        width: fit-content;
        margin-left: auto;
        margin-right: auto;
    }
    
    .pollutant-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin: 12px 0;
    }
    
    .pollutant-card {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: transform 0.2s;
    }
    
    .pollutant-card:hover {
        transform: translateY(-2px);
    }
    
    .pollutant-name {
        font-weight: 600;
        color: #495057;
        font-size: 13px;
        margin-bottom: 5px;
    }
    
    .pollutant-value {
        font-size: 15px;
        color: #212529;
        font-weight: 600;
        display: flex;
        align-items: center;
    }
    
    .pollutant-unit {
        font-size: 11px;
        color: #6c757d;
        margin-left: 3px;
    }
    
    .timestamp {
        font-size: 12px;
        color: #6c757d;
        text-align: right;
        margin-top: 10px;
    }
    
    .sensor-name {
        font-size: 18px;
        font-weight: 600;
        color: #212529;
        margin-right: 10px;
    }
    
    /* Legend Styles */
    #legend {
        position: absolute;
        bottom: 30px;
        right: 10px;
        z-index: 1000;
        background: white;
        padding: 12px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        max-width: 220px;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        margin: 6px 0;
        font-size: 13px;
    }
    
    .legend-color {
        width: 18px;
        height: 18px;
        margin-right: 8px;
        border-radius: 3px;
        border: 1px solid rgba(0,0,0,0.1);
    }
    
    /* Time Controls */
    .time-controls {
        position: absolute;
        top: 80px; /* Increased from 100px to prevent overlap */
        left: 50%;
        transform: translateX(-50%);
        z-index: 1000;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        padding: 6px;
        display: flex;
        gap: 6px;
    }
    
    .time-btn {
        border: none;
        background: #f0f0f0;
        padding: 8px 16px;
        font-size: 14px;
        font-weight: 500;
        border-radius: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        color: #666;
        min-width: 55px;
        text-align: center;
    }
    
    .time-btn:hover {
        background: #e0e0e0;
        transform: translateY(-1px);
    }
    
    .time-btn.active {
        background: #4b6cb7;
        color: white;
        box-shadow: 0 2px 5px rgba(75, 108, 183, 0.3);
    }
    
    /* Pollutant Tabs */
    .pollutant-tabs {
        display: flex;
        gap: 5px;
        justify-content: center;
        margin-top: 15px;
    }
    
    .tab-btn {
        padding: 5px 12px;
        border: none;
        background: #f0f0f0;
        border-radius: 15px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .tab-btn.active {
        background: #4b6cb7;
        color: white;
    }
    
    /* Loading Indicator */
    .loading-spinner {
        border: 3px solid rgba(0,0,0,0.1);
        border-radius: 50%;
        border-top: 3px solid #4b6cb7;
        width: 30px;
        height: 30px;
        animation: spin 1s linear infinite;
        margin: 20px auto;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    /* Leaflet Popup Adjustments */
    .leaflet-popup-content-wrapper {
        border-radius: 8px !important;
        padding: 0 !important;
        box-shadow: 0 2px 10px rgba(0,0,0,0.15) !important;
    }
    
    .leaflet-popup-content {
        margin: 0 !important;
        width: auto !important;
        min-width: 320px;
        max-width: 350px;
    }

    .leaflet-popup-tip-container {
        display: none !important;
    }

    .leaflet-popup {
        margin-bottom: 30px !important;
    }

    .leaflet-popup-close-button {
        display: none !important;
    }

    .leaflet-control-zoom {
        position: absolute !important;
        bottom: 30px;
        left: 10px;
        top: auto !important;
    }
    
    /* Button Styles */
    .btn-outline-primary {
        border: 1px solid #4b6cb7;
        color: #4b6cb7;
        transition: all 0.2s;
    }
    
    .btn-outline-primary:hover {
        background: #4b6cb7;
        color: white;
    }
</style>
</head>
<body>
    <div class="top-bar">
        <h1><a href="{{ url('/') }}" style="text-decoration: none; color: inherit;">Colombo AirTracker</a></h1>
        <div id="current-time"></div>
    </div>

    <div id="map"></div>
    
    <!-- AQI Color Legend -->
    <div id="legend">
        <h6 style="margin-bottom: 10px;">AQI Scale</h6>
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
    
    

    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        // Initialize map centered on Colombo
        const map = L.map('map').setView([6.9271, 79.8612], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        let markers = [];
        let currentChart = null;
        let currentTimeRange = '24h';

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

        // Get time range label
        function getTimeRangeLabel(range) {
            const icons = {
                '24h': '⏱️',
                '7d': '📅',
                '1m': '🗓️'
            };
            return `${icons[range]} ${range === '24h' ? 'Last 24 Hours' : 
                   range === '7d' ? 'Last 7 Days' : 'Last Month'}`;
        }

        // Load sensor data
        function loadData(timeRange = '24h', button = null) {
            currentTimeRange = timeRange;
            
            // Update active time button
            document.querySelectorAll('.time-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            if (button) button.classList.add('active');
            
            // Show loading state
            markers.forEach(marker => {
                marker.bindPopup('<div class="text-center py-3"><div class="loading-spinner"></div><p>Loading data...</p></div>').openPopup();
            });
            
            axios.get(`/api/sensors-with-aqi?range=${timeRange}`)
                .then(response => {
                    // Clear existing markers
                    markers.forEach(marker => map.removeLayer(marker));
                    markers = [];
                    
                    // Process each sensor
                    response.data.sensors.forEach(sensor => {
                        const aqi = sensor.aqi_level;
                        const color = getAqiColor(aqi);
                        
                        // Create marker with circle
                        const marker = L.circleMarker(
                            [parseFloat(sensor.latitude), parseFloat(sensor.longitude)],
                            {
                                radius: 14,
                                fillColor: color,
                                color: "#333",
                                weight: 1,
                                fillOpacity: 0.8,
                                className: 'aqi-marker'
                            }
                        ).addTo(map);
                        
                        // Create popup content
                        const popupContent = `
                            <div class="aqi-popup">
                                <div class="aqi-header">
                                    <div class="sensor-name">${sensor.name}</div>
                                </div>
                                
                                <div class="d-flex justify-content-center mb-2">
                                    <div class="aqi-indicator" style="background: ${color}">
                                        ${aqi} AQI • ${getAqiDescription(aqi)}
                                    </div>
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
                        
                        // Bind popup with click event
                        marker.bindPopup(popupContent, {
                            maxWidth: 350,
                            minWidth: 320,
                            className: 'aqi-popup-wrapper',
                            closeButton: false,
                            autoPan: true,
                            autoPanPadding: [50, 50],
                            offset: [0, -10]
                        });

                        // Add click event to show popup
                        marker.on('click', function() {
                            this.openPopup();
                        });
                        
                        markers.push(marker);
                    });
                })
                .catch(error => {
                    console.error('Error loading sensors:', error);
                    alert('Failed to load air quality data. Please try again later.');
                });
        }

        // Modern WAQI-style chart rendering
        function renderWAQIChart(history, timeRange, metric) {
            const ctx = document.getElementById('historyChart').getContext('2d');
            
            if (currentChart) {
                currentChart.destroy();
            }
            
            // Determine chart type based on time range
            const isHourly = timeRange === '24h';
            
            // Prepare data
            const labels = history.map(item => 
                isHourly 
                    ? new Date(item.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
                    : new Date(item.created_at).toLocaleDateString([], { month: 'short', day: 'numeric' })
            );
            
            const data = history.map(item => metric === 'aqi' ? item.aqi_level : item[metric]);
            const borderColor = metric === 'aqi' 
                ? history.map(item => getAqiColor(item.aqi_level))
                : '#4b6cb7';
            
            currentChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: metric.toUpperCase(),
                        data: data,
                        borderColor: borderColor,
                        backgroundColor: metric === 'aqi' 
                            ? 'rgba(255, 255, 255, 0.1)' 
                            : 'rgba(75, 108, 183, 0.2)',
                        borderWidth: 2,
                        pointBackgroundColor: metric === 'aqi' 
                            ? history.map(item => getAqiColor(item.aqi_level))
                            : '#4b6cb7',
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            titleFont: { size: 14 },
                            bodyFont: { size: 12 },
                            callbacks: {
                                label: (context) => {
                                    return `${metric.toUpperCase()}: ${context.parsed.y}${metric === 'aqi' ? ' AQI' : ''}`;
                                },
                                afterLabel: (context) => {
                                    if (metric === 'aqi') {
                                        return getAqiDescription(context.parsed.y);
                                    }
                                    return '';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: metric !== 'aqi',
                            grid: { color: 'rgba(0,0,0,0.05)' },
                            title: { 
                                display: true, 
                                text: metric === 'aqi' ? 'AQI Value' : `${metric.toUpperCase()} (µg/m³)`,
                                color: '#666'
                            }
                        },
                        x: {
                            grid: { display: false },
                            title: {
                                display: true,
                                text: isHourly ? 'Time of Day' : 'Date',
                                color: '#666'
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });
        }

        // Change time range for historical data
        function changeTimeRange(sensorId, newTimeRange, button) {
            const popup = button.closest('.aqi-popup');
            const timeButtons = popup.querySelectorAll('.time-controls .btn');
            timeButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            
            viewHistory(sensorId, newTimeRange, button);
        }
        
        // View historical data
        function viewHistory(sensorId, timeRange, button) {
            const popup = button.closest('.leaflet-popup-content');
            popup.innerHTML = '<div class="text-center py-3"><div class="loading-spinner"></div><p>Loading history...</p></div>';
            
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
                            
                            <div class="d-flex justify-content-center mb-2">
                                <div class="aqi-indicator" style="background:${getAqiColor(history[history.length-1].aqi_level)}">
                                    ${history[history.length-1].aqi_level} AQI • ${getAqiDescription(history[history.length-1].aqi_level)}
                                </div>
                            </div>
                            
                            <div class="time-controls mb-3" style="position: static; transform: none; box-shadow: none;">
                                <div class="btn-group w-100" role="group">
                                    <button type="button" class="time-btn ${timeRange === '24h' ? 'active' : ''}" 
                                        onclick="changeTimeRange('${sensorId}', '24h', this)">
                                        24h
                                    </button>
                                    <button type="button" class="time-btn ${timeRange === '7d' ? 'active' : ''}" 
                                        onclick="changeTimeRange('${sensorId}', '7d', this)">
                                        7d
                                    </button>
                                    <button type="button" class="time-btn ${timeRange === '30d' ? 'active' : ''}" 
                                        onclick="changeTimeRange('${sensorId}', '30d', this)">
                                        30d
                                    </button>
                                </div>
                            </div>
                            
                            <div class="chart-container" style="height: 220px; position: relative;">
                                <canvas id="historyChart"></canvas>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-2">
                                <div class="time-range-info">
                                    ${getTimeRangeLabel(timeRange)}
                                </div>
                                <div class="timestamp text-muted small">
                                    Updated: ${new Date(history[history.length-1].created_at).toLocaleString()}
                                </div>
                            </div>
                            
                            <div class="pollutant-tabs mt-3">
                                <button class="tab-btn active" onclick="switchChartTab('aqi', this)">AQI</button>
                                <button class="tab-btn" onclick="switchChartTab('pm25', this)">PM2.5</button>
                                <button class="tab-btn" onclick="switchChartTab('pm10', this)">PM10</button>
                            </div>
                        </div>
                    `;
                    
                    // Store history data on container for tab switching
                    const chartContainer = popup.querySelector('.chart-container');
                    chartContainer.dataset.history = JSON.stringify(history);
                    chartContainer.dataset.timeRange = timeRange;
                    
                    // Render initial chart
                    renderWAQIChart(history, timeRange, 'aqi');
                })
                .catch(error => {
                    console.error('Error loading history:', error);
                    popup.innerHTML = '<div class="text-danger p-3">Error loading historical data. Please try again.</div>';
                });
        }
        
        // Switch between chart tabs
        function switchChartTab(metric, button) {
            const popup = button.closest('.aqi-popup');
            const tabButtons = popup.querySelectorAll('.tab-btn');
            tabButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            
            const chartContainer = popup.querySelector('.chart-container');
            const history = JSON.parse(chartContainer.dataset.history || '[]');
            const timeRange = chartContainer.dataset.timeRange || '24h';
            renderWAQIChart(history, timeRange, metric);
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', () => {
            loadData('24h');
            
            // Add map attribution
            const attribution = L.control({position: 'bottomleft'});
            attribution.onAdd = function(map) {
                this._div = L.DomUtil.create('div', 'map-attribution');
                this._div.innerHTML = '<span style="font-size:11px;">Colombo Air Quality Monitoring</span>';
                return this._div;
            };
            attribution.addTo(map);
        });
        function updateTime() {
        const now = new Date();
        const formattedTime = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit'});
        document.getElementById('current-time').textContent = formattedTime;
    }
    
    setInterval(updateTime, 1000);
    updateTime();

    </script>
</body>
</html>