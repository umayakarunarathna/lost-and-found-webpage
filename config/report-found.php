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
    $location = trim($_POST['location_found']);
    $dateFound = $_POST['date_found'];
    $imagePath = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imagePath = $targetFile;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO found_items (user_id, item_name, description, location_found, date_found, image_path) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$_SESSION['user_id'], $itemName, $description, $location, $dateFound, $imagePath])) {
        $message = "<div class='alert alert-success'>Found item reported successfully! <a href='dashboard.php'>Go to Dashboard</a></div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Report Found Item</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5" style="max-width: 600px;">
  <div class="card shadow">
    <div class="card-body">
      <h3 class="mb-4">Report Found Item</h3>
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
          <label>Location Found</label>
          <input type="text" name="location_found" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Date Found</label>
          <input type="date" name="date_found" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Upload Image (Optional)</label>
          <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-success w-100">Submit Report</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>