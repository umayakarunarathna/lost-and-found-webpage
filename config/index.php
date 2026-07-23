<?php
require_once 'config/db.php';

// Fetch recent lost items
$stmtLost = $pdo->query("SELECT * FROM lost_items WHERE status = 'active' ORDER BY item_id DESC LIMIT 3");
$recentLost = $stmtLost->fetchAll();

// Fetch recent found items
$stmtFound = $pdo->query("SELECT * FROM found_items WHERE status = 'active' ORDER BY found_id DESC LIMIT 3");
$recentFound = $stmtFound->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lost & Found Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">🔍 Lost&Found</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="items.php">Browse All</a></li>
        <?php if(isset($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="btn btn-outline-light btn-sm ms-2" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-primary btn-sm ms-2" href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<div class="bg-primary text-white text-center py-5">
  <div class="container">
    <h1 class="display-4 fw-bold">Lost Something? Found Something?</h1>
    <p class="lead">Reconnect with your personal belongings effortlessly.</p>
    <div class="mt-4">
      <a href="report-lost.php" class="btn btn-danger btn-lg me-2">Report Lost Item</a>
      <a href="report-found.php" class="btn btn-success btn-lg">Report Found Item</a>
    </div>
  </div>
</div>

<div class="container my-5">
  <h2 class="mb-4 text-center">Recent Listings</h2>
  
  <div class="row">
    <div class="col-md-6">
      <h3 class="text-danger mb-3">Recently Lost</h3>
      <?php foreach($recentLost as $item): ?>
        <div class="card mb-3 shadow-sm">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($item['item_name']) ?></h5>
            <p class="card-text text-muted"><?= htmlspecialchars(substr($item['description'], 0, 100)) ?>...</p>
            <span class="badge bg-danger">Lost</span>
            <small class="text-muted ms-2">📍 <?= htmlspecialchars($item['location_lost']) ?></small>
            <a href="item-details.php?type=lost&id=<?= $item['item_id'] ?>" class="btn btn-sm btn-outline-primary float-end">View Details</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="col-md-6">
      <h3 class="text-success mb-3">Recently Found</h3>
      <?php foreach($recentFound as $item): ?>
        <div class="card mb-3 shadow-sm">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($item['item_name']) ?></h5>
            <p class="card-text text-muted"><?= htmlspecialchars(substr($item['description'], 0, 100)) ?>...</p>
            <span class="badge bg-success">Found</span>
            <small class="text-muted ms-2">📍 <?= htmlspecialchars($item['location_found']) ?></small>
            <a href="item-details.php?type=found&id=<?= $item['found_id'] ?>" class="btn btn-sm btn-outline-primary float-end">View Details</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>