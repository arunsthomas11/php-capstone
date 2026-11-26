<?php
$host = getenv('DB_HOST');
$db   = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');
$env  = getenv('APP_ENV') ?: 'dev';

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($host, $user, $pass, $db);
echo "<h1>ABC Technologies - PHP 3-Tier App ($env)</h1>";
if ($conn->connect_error) {
    http_response_code(500);
    die("<p style='color:red'>DB connection FAILED: " . htmlspecialchars($conn->connect_error) . "</p>");
}
$conn->query("CREATE TABLE IF NOT EXISTS visits (id INT AUTO_INCREMENT PRIMARY KEY, visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$conn->query("INSERT INTO visits () VALUES ()");
$count = $conn->query("SELECT COUNT(*) c FROM visits")->fetch_assoc()['c'];
echo "<p style='color:green'>Connected to MySQL at <b>" . htmlspecialchars($host) . "</b></p>";
echo "<p>Total visits stored in DB: <b>$count</b></p>";
echo "<p>Served by pod: " . gethostname() . "</p>";
