<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Update item status if requested
if (isset($_GET['action']) && isset($_GET['id']) && isset($_GET['type'])) {
    $id = (int)$_GET['id'];
    $type = $_GET['type'];
    
    if ($type === 'lost') {
        $stmt = $pdo->prepare("UPDATE lost_items SET status = 'returned' WHERE item_id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);
    } elseif ($type === 'found') {
        $stmt = $pdo->prepare("UPDATE found_items SET status = 'claimed' WHERE found_id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);
    }
    header("Location: dashboard.php");
    exit;
}

// Fetch User's Items
$stmtLost = $pdo->prepare("SELECT * FROM lost_items WHERE user_id = ? ORDER BY item_id DESC");
$stmtLost->execute([$userId]);
$myLostItems = $stmtLost->fetchAll();

$stmtFound = $pdo->prepare("SELECT * FROM found_items WHERE user_id = ? ORDER BY found_id DESC");
$stmtFound->execute([$userId]);
$myFoundItems = $stmtFound->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>User Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
  <h2>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h2>
  <a href="index.php" class="btn btn-secondary btn-sm mb-4">Home</a>
  <a href="logout.php" class="btn btn-outline-danger btn-sm mb-4 float-end">Logout</a>

  <div class="row">
    <div class="col-md-6">
      <h4>My Lost Reports</h4>
      <ul class="list-group">
        <?php foreach($myLostItems as $item): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <div>
              <strong><?= htmlspecialchars($item['item_name']) ?></strong>
              <span class="badge bg-<?= $item['status'] == 'active' ? 'warning' : 'success' ?> ms-2"><?= ucfirst($item['status']) ?></span>
            </div>
            <?php if($item['status'] == 'active'): ?>
              <a href="dashboard.php?action=update&type=lost&id=<?= $item['item_id'] ?>" class="btn btn-sm btn-outline-success">Mark Returned</a>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="col-md-6">
      <h4>My Found Reports</h4>
      <ul class="list-group">
        <?php foreach($myFoundItems as $item): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <div>
              <strong><?= htmlspecialchars($item['item_name']) ?></strong>
              <span class="badge bg-<?= $item['status'] == 'active' ? 'info' : 'success' ?> ms-2"><?= ucfirst($item['status']) ?></span>
            </div>
            <?php if($item['status'] == 'active'): ?>
              <a href="dashboard.php?action=update&type=found&id=<?= $item['found_id'] ?>" class="btn btn-sm btn-outline-success">Mark Claimed</a>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>
</body>
</html>