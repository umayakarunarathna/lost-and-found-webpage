<?php
require_once 'config/db.php';

$type = $_GET['type'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if ($type === 'lost') {
    $stmt = $pdo->prepare("SELECT l.*, u.full_name, u.phone, u.email FROM lost_items l JOIN users u ON l.user_id = u.user_id WHERE l.item_id = ?");
} else {
    $stmt = $pdo->prepare("SELECT f.*, u.full_name, u.phone, u.email FROM found_items f JOIN users u ON f.user_id = u.user_id WHERE f.found_id = ?");
}

$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    die("Item not found!");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Item Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5" style="max-width: 700px;">
  <a href="items.php" class="btn btn-outline-secondary mb-3">&larr; Back to Listings</a>
  
  <div class="card shadow">
    <?php if(!empty($item['image_path'])): ?>
      <img src="<?= htmlspecialchars($item['image_path']) ?>" class="card-img-top" style="max-height: 350px; object-fit: cover;">
    <?php endif; ?>
    
    <div class="card-body">
      <span class="badge bg-<?= $type === 'lost' ? 'danger' : 'success' ?> mb-2"><?= strtoupper($type) ?></span>
      <h2><?= htmlspecialchars($item['item_name']) ?></h2>
      <p class="text-muted"><?= nl2br(htmlspecialchars($item['description'])) ?></p>
      <hr>
      <p><strong>Location:</strong> <?= htmlspecialchars($type === 'lost' ? $item['location_lost'] : $item['location_found']) ?></p>
      <p><strong>Date:</strong> <?= htmlspecialchars($type === 'lost' ? $item['date_lost'] : $item['date_found']) ?></p>
      <p><strong>Status:</strong> <span class="badge bg-info"><?= ucfirst($item['status']) ?></span></p>
      
      <div class="p-3 bg-white border rounded mt-4">
        <h5>Reporter Contact Details</h5>
        <p class="mb-1"><strong>Name:</strong> <?= htmlspecialchars($item['full_name']) ?></p>
        <p class="mb-1"><strong>Phone:</strong> <a href="tel:<?= $item['phone'] ?>"><?= htmlspecialchars($item['phone']) ?></a></p>
        <p class="mb-0"><strong>Email:</strong> <?= htmlspecialchars($item['email']) ?></p>
      </div>
    </div>
  </div>
</div>
</body>
</html>