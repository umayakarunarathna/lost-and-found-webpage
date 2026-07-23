<?php
require_once '../config/db.php';

// Fetch stats
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalLost = $pdo->query("SELECT COUNT(*) FROM lost_items")->fetchColumn();
$totalFound = $pdo->query("SELECT COUNT(*) FROM found_items")->fetchColumn();

// Delete Action
if (isset($_GET['delete_type']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($_GET['delete_type'] === 'lost') {
        $pdo->prepare("DELETE FROM lost_items WHERE item_id = ?")->execute([$id]);
    } else {
        $pdo->prepare("DELETE FROM found_items WHERE found_id = ?")->execute([$id]);
    }
    header("Location: dashboard.php");
    exit;
}

$lostItems = $pdo->query("SELECT * FROM lost_items ORDER BY item_id DESC")->fetchAll();
$foundItems = $pdo->query("SELECT * FROM found_items ORDER BY found_id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container my-5">
  <h2 class="text-warning">Admin Dashboard Panel</h2>
  <a href="../index.php" class="btn btn-outline-light btn-sm mb-4">View Website</a>

  <div class="row mb-4">
    <div class="col-md-4"><div class="card bg-primary text-white p-3">Users: <?= $totalUsers ?></div></div>
    <div class="col-md-4"><div class="card bg-danger text-white p-3">Lost Reports: <?= $totalLost ?></div></div>
    <div class="col-md-4"><div class="card bg-success text-white p-3">Found Reports: <?= $totalFound ?></div></div>
  </div>

  <h4>Manage Lost Listings</h4>
  <table class="table table-dark table-striped mb-5">
    <thead><tr><th>ID</th><th>Name</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach($lostItems as $item): ?>
        <tr>
          <td><?= $item['item_id'] ?></td>
          <td><?= htmlspecialchars($item['item_name']) ?></td>
          <td><?= $item['status'] ?></td>
          <td><a href="dashboard.php?delete_type=lost&id=<?= $item['item_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this record?')">Delete</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>