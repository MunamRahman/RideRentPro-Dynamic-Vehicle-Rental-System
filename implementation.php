<?php
/**
 * RideRent Pro implementation entry file.
 *
 * This file is meant for quick local verification in XAMPP. It checks the
 * application environment and database connection, then prints a summary of
 * the MVC project status. It uses only PHP and follows the same coding style
 * as the rest of the application.
 *
 * Usage in XAMPP:
 * 1. Start Apache and MySQL in XAMPP.
 * 2. Place the project in C:\xampp\htdocs\RideRentPro.
 * 3. Open http://localhost/RideRentPro/implementation.php in the browser.
 */

// Load the project database configuration.
require_once __DIR__ . '/app/config/database.php';

// Confirm database access is available before continuing.
if (!$conn || !($conn instanceof mysqli)) {
    die('Database connection failed. Please check the XAMPP MySQL service and database settings.');
}

// Basic environment details for debugging and verification.
$phpVersion = PHP_VERSION;
$dbVersion = $conn->server_info;
$projectRoot = __DIR__;
$hasRewrite = file_exists(__DIR__ . '/public/.htaccess');
$hasSqlFile = file_exists(__DIR__ . '/config/database/riderent_prodb.sql');

// Run a simple database health check.
$vehicleCount = 0;
$result = $conn->query('SELECT COUNT(*) AS total FROM vehicle');
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $vehicleCount = (int) $row['total'];
}

// Display a clean status summary for the developer.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RideRent Pro - Implementation Check</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f4f7fb; color: #1f2d3d; }
        .card { max-width: 800px; margin: 0 auto; background: #fff; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.08); padding: 30px; }
        h1 { color: #0b5fff; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 20px; }
        .item { padding: 16px; background: #eef6ff; border-radius: 10px; }
        .ok { color: green; font-weight: bold; }
        .warn { color: #a16207; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h1>RideRent Pro - XAMPP Implementation Check</h1>

        <p>This file verifies the PHP environment, MVC bootstrap, and database connection used by the project.</p>

        <div class="grid">
            <div class="item">
                <strong>PHP Version</strong><br>
                <?php echo htmlspecialchars($phpVersion); ?>
            </div>
            <div class="item">
                <strong>MySQL Version</strong><br>
                <?php echo htmlspecialchars($dbVersion); ?>
            </div>
            <div class="item">
                <strong>Project Root</strong><br>
                <?php echo htmlspecialchars($projectRoot); ?>
            </div>
            <div class="item">
                <strong>Database Status</strong><br>
                <span class="ok">Connected</span>
            </div>
            <div class="item">
                <strong>Rewrite File</strong><br>
                <?php echo $hasRewrite ? '<span class="ok">Available</span>' : '<span class="warn">Missing</span>'; ?>
            </div>
            <div class="item">
                <strong>SQL Seed File</strong><br>
                <?php echo $hasSqlFile ? '<span class="ok">Available</span>' : '<span class="warn">Missing</span>'; ?>
            </div>
            <div class="item" style="grid-column: 1 / -1;">
                <strong>Vehicle Records</strong><br>
                <?php echo $vehicleCount; ?> vehicles found in the database.
            </div>
        </div>

        <h2>How this project is organized</h2>
        <ul>
            <li>Model layer: app/models</li>
            <li>View layer: app/views</li>
            <li>Controller layer: app/controllers</li>
            <li>Core layer: app/core</li>
            <li>Database config: app/config/database.php</li>
            <li>Public entry: public/index.php</li>
        </ul>

        <h2>Quick next steps</h2>
        <ol>
            <li>Open http://localhost/RideRentPro/public/</li>
            <li>Use the default login pages or register a new account</li>
            <li>Run the smoke test from the command line: php tests/ProjectSmokeTest.php</li>
        </ol>
    </div>
</body>
</html>
