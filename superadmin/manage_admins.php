<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'superadmin') {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch all admins
$stmt = $pdo->query("SELECT * FROM users WHERE role='admin'");
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Admins | Superadmin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Professional Gray and Green Theme */
    body {
      background-color: #f8f9fa; /* Light Gray Background */
      min-height: 100vh;
    }
    .navbar {
      background-color: #343a40 !important; /* Deep Charcoal Gray Navbar */
    }
    .navbar-brand {
      color: #fff;
      font-weight: 600;
      letter-spacing: 0.5px;
    }
    .card {
      border-radius: 0.5rem; /* Slightly rounded for a clean look */
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
      border: 1px solid #e9ecef;
    }
    .btn-success, .table-success-custom {
      background-color: #28a745 !important;
      border-color: #28a745 !important;
    }
    .table thead {
      background-color: #e9ecef; /* Light gray table header */
      color: #343a40;
      border-bottom: 2px solid #ced4da;
    }
    .table thead th {
        font-weight: 600;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand">Superadmin | Admin Management</a>
    <div>
        <a href="index.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
        <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="card p-4 mb-5">
    <h4 class="mb-4 text-secondary">Register New Admin Account</h4>
    <form method="POST" action="process_admin.php">
      <div class="row g-3 align-items-end">
        <div class="col-md-4">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="col-md-4">
          <button type="submit" name="register" class="btn btn-success w-100 py-2">REGISTER ADMIN</button>
        </div>
      </div>
    </form>
  </div>

  <div class="card p-4">
    <h4 class="mb-4 text-secondary">Existing Admin Accounts</h4>
    <table class="table table-hover mt-3">
      <thead>
        <tr>
          <th>ID</th>
          <th>Username</th>
          <th>Status</th>
          <th>Date Added</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($admins as $admin): ?>
          <tr>
            <td><?= $admin['id'] ?></td>
            <td><?= htmlspecialchars($admin['username']) ?></td>
            <td>
              <span class="badge rounded-pill bg-<?= $admin['status'] === 'active' ? 'success' : 'secondary' ?>">
                <?= ucfirst($admin['status']) ?>
              </span>
            </td>
            <td><?= $admin['date_added'] ?></td>
            <td>
              <form method="POST" action="process_admin.php" class="d-inline">
                <input type="hidden" name="id" value="<?= $admin['id'] ?>">
                <?php if ($admin['status'] === 'active'): ?>
                  <button type="submit" name="suspend" class="btn btn-warning btn-sm">Suspend</button>
                <?php else: ?>
                  <button type="submit" name="activate" class="btn btn-success btn-sm">Activate</button>
                <?php endif; ?>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>