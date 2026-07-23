<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemName = trim($_POST['item_name']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location_lost']);
    $dateLost = $_POST['date_lost'];
    $imagePath = null;

    // Handle File Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imagePath = $targetFile;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO lost_items (user_id, item_name, description, location_lost, date_lost, image_path) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$_SESSION['user_id'], $itemName, $description, $location, $dateLost, $imagePath])) {
        $message = "<div class='alert alert-success'>Lost item reported successfully! <a href='dashboard.php'>Go to Dashboard</a></div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Report Lost Item</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5" style="max-width: 600px;">
  <div class="card shadow">
    <div class="card-body">
      <h3 class="mb-4">Report Lost Item</h3>
      <?= $message ?>
      <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label>Item Name</label>
          <input type="text" name="item_name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Description</label>
          <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
          <label>Location Lost</label>
          <input type="text" name="location_lost" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Date Lost</label>
          <input type="date" name="date_lost" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Upload Image (Optional)</label>
          <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-danger w-100">Submit Report</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>