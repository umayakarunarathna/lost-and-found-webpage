<?php
require_once 'config/db.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Query Lost Items
$sqlLost = "SELECT *, 'lost' AS type FROM lost_items WHERE item_name LIKE ? OR description LIKE ? ORDER BY item_id DESC";
$stmtLost = $pdo->prepare($sqlLost);
$stmtLost->execute(["%$search%", "%$search%"]);
$lostItems = $stmtLost->fetchAll();

// Query Found Items
$sqlFound = "SELECT *, 'found' AS type FROM found_items WHERE item_name LIKE ? OR description LIKE ? ORDER BY found_id DESC";
$stmtFound = $pdo->prepare($sqlFound);
$stmtFound->execute(["%$search%", "%$search%"]);
$foundItems = $stmtFound->fetchAll();

$allItems = array_merge($lostItems, $foundItems);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Browse Items - Lost&Found</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>All Listings</h2>
    <a href="index.php" class="btn btn-secondary btn-sm">Home</a>
  </div>

  <!-- Search Bar -->
  <form method="GET" class="mb-4">
    <div class="input-group">
      <input type="text" name="search" class="form-control" placeholder="Search items by keyword..." value="<?= htmlspecialchars($search) ?>">
      <button class="btn btn-primary" type="submit">Search</button>
    </div>
  </form>

  <div class="row">
    <?php if(empty($allItems)): ?>
      <p class="text-muted">No items found.</p>
    <?php else: ?>
      <?php foreach($allItems as $item): 
        $isLost = $item['type'] === 'lost';
        $id = $isLost ? $item['item_id'] : $item['found_id'];
        $location = $isLost ? $item['location_lost'] : $item['location_found'];
      ?>
        <div class="col-md-4 mb-4">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <span class="badge bg-<?= $isLost ? 'danger' : 'success' ?> mb-2"><?= ucfirst($item['type']) ?></span>
              <h5 class="card-title"><?= htmlspecialchars($item['item_name']) ?></h5>
              <p class="card-text text-muted"><?= htmlspecialchars(substr($item['description'], 0, 80)) ?>...</p>
              <p class="small text-muted mb-2">📍 <?= htmlspecialchars($location) ?></p>
              <a href="item-details.php?type=<?= $item['type'] ?>&id=<?= $id ?>" class="btn btn-sm btn-outline-primary w-100">View Details</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>
</body>
</html>