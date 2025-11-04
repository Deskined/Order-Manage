<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'superadmin') {
    header("Location: ../auth/login.php");
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Super Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Custom Blue Palette */
    :root {
      --navy: #003366;
      --azure: #007bff;
      --light-blue: #f0f8ff; /* Alice Blue */
    }
    body {
      background-color: var(--light-blue);
      min-height: 100vh;
    }
    .navbar {
      background-color: var(--navy) !important;
    }
    .navbar-brand {
      font-weight: bold;
      letter-spacing: 1px;
      font-size: 1.5rem;
    }
    .dashboard-card {
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      background: #fff;
      padding: 2rem;
      border: 1px solid #dee2e6;
      transition: all 0.2s ease-in-out;
    }
    .dashboard-card:hover {
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
      transform: translateY(-2px);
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
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand">Super Admin Panel</a>
    <div class="d-flex">
      <a href="manage_admins.php" class="btn btn-outline-light btn-sm me-2">Manage Admins</a>
      <a href="view_products.php" class="btn btn-outline-light btn-sm me-2">Manage Products</a>
      <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
  <div class="dashboard-card mx-auto mt-5" style="max-width: 600px;">
    <h3 class="mb-4 text-center" style="color: var(--navy);">Dashboard</h3>
    <p class="welcome-text text-center mb-4">
      Welcome, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong>!
    </p>
    <div class="dashboard-actions d-grid gap-3">
      <a href="manage_admins.php" class="btn btn-azure">Manage Admins</a>
      <a href="view_products.php" class="btn btn-success">Manage Products</a>
      <a href="../auth/logout.php" class="btn btn-outline-danger">Logout</a>
    </div>
    <hr>
    <p class="text-muted text-center mt-3">Use the dashboard to manage users and product inventory.</p>
  </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>
</html>