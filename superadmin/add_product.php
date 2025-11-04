<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'superadmin') {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $added_by = $_SESSION['user']['id'];
    $imageName = null;

    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $targetPath = "../uploads/" . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetPath);
    }

    $stmt = $pdo->prepare("INSERT INTO products (name, price, image, added_by) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $price, $imageName, $added_by]);

    header("Location: view_products.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Custom Blue Palette */
    :root {
      --navy: #003366;
      --azure: #007bff;
      --light-blue: #f0f8ff;
    }
    body {
      background-color: var(--light-blue);
      min-height: 100vh;
    }
    .navbar {
      background-color: var(--navy) !important;
    }
    .navbar-brand {
      color: white !important;
      font-weight: bold;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      border: 1px solid #dee2e6;
    }
    .btn-azure {
      background-color: var(--azure);
      border-color: var(--azure);
      color: white;
    }
    .btn-azure:hover {
      background-color: #0056b3;
      border-color: #0056b3;
      color: white;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand">Add Product</a>
    <a href="view_products.php" class="btn btn-outline-light btn-sm">View Products</a>
    <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
  </div>
</nav>

<div class="container mt-4">
  <div class="card p-4">
    <h4 class="mb-4" style="color: var(--navy);">Add New Product</h4>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" name="price" class="form-control" step="0.01" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Product Image</label>
        <input type="file" name="image" class="form-control">
      </div>
      <button type="submit" class="btn btn-azure w-100">Save Product</button>
    </form>
  </div>
</div>
</body>
</html>