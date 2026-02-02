<?php
require_once 'config.php';

// --- Handle filtering/search ---
$filter_type = $_GET['hazard_type'] ?? '';
$search = $_GET['search'] ?? '';

// Build SQL with filters
$sql = "SELECT * FROM hazards WHERE 1";
$params = [];

if ($filter_type) {
    $sql .= " AND hazard_type = ?";
    $params[] = $filter_type;
}

if ($search) {
    $sql .= " AND (location_name LIKE ? OR reporter_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY report_date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$all_hazards = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Stats
$total_hazards = $pdo->query("SELECT COUNT(*) FROM hazards")->fetchColumn();
$latest_hazard = $pdo->query("SELECT location_name FROM hazards ORDER BY report_date DESC LIMIT 1")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hazard Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f2f5f7; }
.navbar { background: linear-gradient(90deg, #4e73df, #1cc88a); color: white; }
.navbar .nav-link { color: white; }
.navbar .nav-link.active { font-weight: bold; }
.card { border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
.table thead { background-color: #4e73df; color: white; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand text-white" href="#"><i class="bi bi-exclamation-triangle-fill"></i> Hazard Tracker</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="report.php"><i class="bi bi-pencil-square"></i> Report Hazard</a></li>
                <li class="nav-item"><a class="nav-link" href="api.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i> API</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-list-check"></i> Total Hazards</h5>
                    <p class="card-text fs-3"><?= $total_hazards ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-clock-history"></i> Latest Report</h5>
                    <p class="card-text fs-3"><?= htmlspecialchars($latest_hazard ?: '-') ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <form class="row g-3 mb-3" method="GET" action="">
        <div class="col-md-4">
            <input type="text" class="form-control" name="search" placeholder="Search location or reporter" value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-3">
            <select class="form-select" name="hazard_type">
                <option value="">All Types</option>
                <option value="landslide" <?= $filter_type=='landslide'?'selected':'' ?>>Landslide</option>
                <option value="flood" <?= $filter_type=='flood'?'selected':'' ?>>Flood</option>
                <option value="road_closure" <?= $filter_type=='road_closure'?'selected':'' ?>>Road Closure</option>
                <option value="other" <?= $filter_type=='other'?'selected':'' ?>>Other</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary"><i class="bi bi-funnel-fill"></i> Filter</button>
        </div>
    </form>

    <!-- Hazard List Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span><i class="bi bi-table"></i> Hazard List</span>
            <a href="report.php" class="btn btn-light btn-sm"><i class="bi bi-plus-circle"></i> New Report</a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Type</th>
                        <th>Coordinates</th>
                        <th>Reporter</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_hazards as $row): ?>
                        <tr>
                            <td><?= date('c', strtotime($row['report_date'])) ?></td>
                            <td><?= htmlspecialchars($row['location_name']) ?></td>
                            <td><?= htmlspecialchars($row['hazard_type']) ?></td>
                            <td><?= $row['latitude'] ?>, <?= $row['longitude'] ?></td>
                            <td><?= htmlspecialchars($row['reporter_name']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php if(count($all_hazards) == 0) echo "<p class='text-muted'>No hazards found.</p>"; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
