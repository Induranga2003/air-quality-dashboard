<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>Welcome to the Admin Panel</h1>
    <!-- Add your admin panel elements here -->
    <ul>
        <li><a href="{{ route('admin.sensor.management') }}">Manage Sensors</a></li>
        <li><a href="{{ route('admin.simulation.settings') }}">Simulation Settings</a></li>
        <!-- Add other admin functions as needed -->
    </ul>
</body>
</html>
