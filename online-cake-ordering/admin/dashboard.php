<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .btn-custom {
      background: #610505;
      border: none;
      margin-right: 10px;
      border-radius: 5pxpx;
      padding: 10px 30px;
      font-weight: 500;
      transition: 0.3s ease;
    }
    .btn-custom:hover {
      transform: scale(1.05);
      background: #610505;
    }
    .text-custom {
            color: #610505;
        }
    </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-black bg-black shadow">
    <div class="container">
        <a class="navbar-brand fw-bold text-white" href="#">Cake Admin</a>
        <div class="d-flex">
            <span class="navbar-text text-white me-3">
                Welcome, <strong><?php echo $_SESSION['admin_name']; ?></strong>
            </span>
            <a href="logout.php" class="text-white btn btn-custom btn-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-custom">Admin Dashboard</h2>
        <p class="text-muted">Manage cakes easily with quick actions</p>
    </div>

    <div class="row justify-content-center">
        <!-- Add Cake -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-lg border-0 h-100 rounded-4 text-center">
                <div class="card-body">
                    <i class="bi bi-plus-circle-fill text-custom display-4"></i>
                    <h5 class="mt-3">Add Cakes</h5>
                    <p class="text-muted small">Add new delicious cakes to your shop</p>
                    <a href="add_cake.php" class="text-white btn btn-custom w-100">Go</a>
                </div>
            </div>
        </div>

        <!-- Update Cake -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-lg border-0 h-100 rounded-4 text-center">
                <div class="card-body">
                    <i class="bi bi-pencil-square text-custom display-4"></i>
                    <h5 class="mt-3">Update Cakes</h5>
                    <p class="text-muted small">Modify existing cake details</p>
                    <a href="update_cake.php" class="text-white btn btn-custom w-100">Go</a>
                </div>
            </div>
        </div>

        <!-- Delete Cake -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-lg border-0 h-100 rounded-4 text-center">
                <div class="card-body">
                    <i class="bi bi-trash-fill text-custom display-4"></i>
                    <h5 class="mt-3">Delete Cakes</h5>
                    <p class="text-muted small">Remove unwanted cakes permanently</p>
                    <a href="delete_cake.php" class="text-white btn btn-custom w-100">Go</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
