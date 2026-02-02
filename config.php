<?php
// config.php
date_default_timezone_set('Asia/Kuala_Lumpur');
$host = 'localhost';
$dbname = 'hazard_tracker';
$username = 'root'; // Change as needed
$password = '';     // Change as needed

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>