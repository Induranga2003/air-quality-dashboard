<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colombo AQI Dashboard</title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom Styles -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        #current-time {
    font-size: 18px;
    font-weight: bold;
}


        body {
            background: #1e1e1e;
            color: white;
        }

        .container {
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        .top-bar {
            background: #333;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-bar h1 {
            font-size: 22px;
        }

        .search-bar {
            padding: 8px;
            width: 250px;
            border-radius: 6px;
            border: none;
            outline: none;
        }

        #map {
            flex: 1;
            width: 100%;
            border-radius: 0px;
        }

        .chart-container {
            width: 200px;
            height: 200px;
            margin-top: 10px;
        }

        canvas {
            width: 100% !important;
            height: 100% !important;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="top-bar">
    <h1>Colombo AQI Dashboard</h1>
    <div id="current-time"></div>
</div>


    <div class="container">
        <div id="map"></div>
    </div>

    <script>
    var map = L.map('map').setView([6.9271, 79.8612], 12); // Default to Colombo coordinates
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    // This function fetches the historical AQI data
    function getHistoricalAQIData(sensorId) {
        return axios.get(`/api/aqi-history/${sensorId}`).then(response => {
            console.log(response.data);  // Log the data to check if it's being fetched properly

            // Ensure the data is valid
            if (response.data && response.data.length > 0) {
                let labels = response.data.map(item => item.recorded_at);
                let data = response.data.map(item => item.aqi);
                return { labels, data };
            } else {
                console.error("No historical data found for this sensor.");
                return { labels: [], data: [] };
            }
        }).catch(error => {
            console.error("Error fetching historical AQI data:", error);
        });
    }

    // This function displays the historical data in a chart
    function displayHistoricalDataChart(labels, data) {
        var ctx = document.getElementById('historical-aqi-chart').getContext('2d');
        if (labels.length > 0 && data.length > 0) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Historical AQI',
                        data: data,
                        borderColor: 'rgb(75, 192, 192)',
                        tension: 0.1,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        x: {
                            type: 'time',
                            time: {
                                unit: 'hour',
                                tooltipFormat: 'll HH:mm'
                            },
                            title: {
                                display: true,
                                text: 'Time'
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'AQI'
                            }
                        }
                    }
                }
            });
        } else {
            alert("No historical data available for this sensor.");
        }
    }


    function updateTime() {
        const now = new Date();
        const formattedTime = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit'});
        document.getElementById('current-time').textContent = formattedTime;
    }
    
    setInterval(updateTime, 1000); // Update every second
    updateTime(); // Initial call to avoid delay

    // This function runs when a sensor marker is clicked
    function loadSensorMarkers() {
        axios.get('/api/sensors').then(response => {
            response.data.forEach(sensor => {
                var marker = L.circleMarker([sensor.latitude, sensor.longitude], {
                    color: "gray",
                    radius: 8
                }).addTo(map);

                // Add click event listener to fetch historical AQI data
                marker.on('click', function () {
                    getHistoricalAQIData(sensor.id).then(data => {
                        var popupContent = `
                            <h3>📍 ${sensor.name}</h3>
                            <p>Click on the chart below to see historical AQI trends for the last 24 hours.</p>
                            <canvas id="historical-aqi-chart" width="400" height="200"></canvas>
                        `;
                        marker.bindPopup(popupContent).openPopup();
                        displayHistoricalDataChart(data.labels, data.data); // Display chart in the popup
                    });
                });
            });
        });
    }

    loadSensorMarkers();
</script>


</body>

</html>
