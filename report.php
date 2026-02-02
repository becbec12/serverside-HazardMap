<?php
require_once 'config.php';

$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_hazard'])) {
    if (!empty($_POST['location_name']) && !empty($_POST['latitude']) && !empty($_POST['longitude'])) {
        $stmt = $pdo->prepare("INSERT INTO hazards (location_name, latitude, longitude, hazard_type, reporter_name, report_date) VALUES (?, ?, ?, ?, ?, ?)");
        $current_iso_date = date('Y-m-d H:i:s');
        $stmt->execute([
            $_POST['location_name'],
            $_POST['latitude'],
            $_POST['longitude'],
            $_POST['hazard_type'],
            $_POST['reporter_name'],
            $current_iso_date
        ]);
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Report Hazard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f2f5f7; }
.navbar { background: linear-gradient(90deg, #4e73df, #1cc88a); color: white; }
.navbar .nav-link { color: white; }
.navbar .nav-link.active { font-weight: bold; }
.card { border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
.btn-primary { background-color: #4e73df; border-color: #4e73df; }
.btn-primary:hover { background-color: #4056c4; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand text-white" href="index.php"><i class="bi bi-exclamation-triangle-fill"></i> Hazard Tracker</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active" href="report.php"><i class="bi bi-pencil-square"></i> Report Hazard</a></li>
                <li class="nav-item"><a class="nav-link" href="api.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i> API</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <?php if($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Hazard report submitted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-5">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Submit a New Hazard</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Location Name</label>
                        <input type="text" class="form-control" name="location_name" placeholder="e.g. Kuala Kedah" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Latitude</label>
                        <input type="number" step="any" class="form-control" name="latitude" placeholder="3.1390" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Longitude</label>
                        <input type="number" step="any" class="form-control" name="longitude" placeholder="101.6869" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Hazard Type</label>
                        <select class="form-select" name="hazard_type">
                            <option value="landslide">Landslide</option>
                            <option value="flood">Flood</option>
                            <option value="road_closure">Road Closure</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Reporter Name</label>
                        <input type="text" class="form-control" name="reporter_name" placeholder="Your Name" required>
                    </div>
                </div>

                <button type="submit" name="submit_hazard" class="btn btn-primary"><i class="bi bi-send-fill"></i> Submit Report</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
