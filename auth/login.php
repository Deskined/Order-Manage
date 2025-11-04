<?php
session_start();
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && hash('sha256', $password) === $user['password']) {
        if ($user['status'] === 'suspended') {
            $error = "Account suspended. Contact your superadmin.";
        } else {
            $_SESSION['user'] = $user;
            if ($user['role'] === 'superadmin') {
                header("Location: ../superadmin/index.php");
            } else {
                header("Location: ../admin/index.php");
            }
            exit;
        }
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | Order Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* New Dark Background Theme */
    body {
      background-color: #1e1e2d; 
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border-radius: 1.5rem; /* Large rounded corners */
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4); /* Stronger shadow */
      border: none;
    }
    .btn-warning {
        font-weight: bold;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card p-5 shadow-lg">
        <h3 class="text-center mb-4 text-dark">Admin Login</h3>
        <?php if (isset($error)): ?>
          <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-warning w-100 mt-2">LOGIN</button>
          <div class="text-center mt-4">
            <a href="register.php" class="text-primary text-decoration-none">Register new account</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>