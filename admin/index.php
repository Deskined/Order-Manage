<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      /* New background: Light coral/pinkish hue */
      background-color: #fce4ec; 
      min-height: 100vh;
    }
    .dashboard-card {
      /* Use a slightly different shade for card background */
      background-color: #ffffff;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      border-radius: 1.5rem; /* More rounded corners */
      transition: transform 0.3s;
      border-left: 5px solid; /* Add a colored border line */
    }
    .dashboard-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 40px rgba(0,0,0,0.15);
    }
    .navbar-brand {
      font-weight: bold;
      letter-spacing: 1px;
      font-size: 1.6rem;
      color: #00bcd4 !important; /* Custom color for brand on dark background */
    }
    .welcome-text {
      font-size: 1.1rem;
      font-weight: 500;
      color: #e0f7fa !important;
    }
    /* Specific border colors for cards */
    .border-primary-left { border-left-color: #0d6efd !important; }
    .border-warning-left { border-left-color: #ffc107 !important; }
    .border-info-left { border-left-color: #0dcaf0 !important; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Admin Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      </ul>
      <div class="d-flex align-items-center gap-3">
        <span class="welcome-text">Welcome, <?= htmlspecialchars($user['username']) ?></span>
        <a href="../auth/logout.php" class="btn btn-warning btn-sm">Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="dashboard-card p-4 border-primary-left">
        <h5 class="mb-3 text-primary"><i class="bi bi-box-seam"></i> Products</h5>
        <p>View, add, edit, or remove products from your store.</p>
        <a href="add_product.php" class="btn btn-primary">Manage Products</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="dashboard-card p-4 border-warning-left">
        <h5 class="mb-3 text-warning"><i class="bi bi-receipt"></i> Orders</h5>
        <p>Manage customer orders and track order status.</p>
        <a href="orders.php" class="btn btn-warning text-dark">Go to Orders</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="dashboard-card p-4 border-info-left">
        <h5 class="mb-3 text-info"><i class="bi bi-clock-history"></i> Transactions</h5>
        <p>View transaction history and sales analytics.</p>
        <a href="transactions.php" class="btn btn-info text-dark">View Transactions</a>
      </div>
    </div>
  </div>
  <div class="mt-5">
    <h3>Dashboard Overview</h3>
    <p class="lead">Quickly manage products, orders, and view your store's performance.</p>
  </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>