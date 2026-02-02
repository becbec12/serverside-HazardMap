<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['location_name']) && !empty($_POST['latitude']) && !empty($_POST['longitude'])) {
        $stmt = $pdo->prepare("INSERT INTO hazards (location_name, latitude, longitude, hazard_type, reporter_name, report_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['location_name'],
            $_POST['latitude'],
            $_POST['longitude'],
            $_POST['hazard_type'],
            $_POST['reporter_name'],
            date('Y-m-d H:i:s')
        ]);
    }
}

// Redirect back to report page
header("Location: report.php");
exit;
