<?php
$host = 'db'; // Matches the service name in docker-compose.yml
$db   = 'app_db';
$user = 'app_user';
$pass = 'secret_password';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    // echo "Connected to MySQL successfully!<br>";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
