<?php

include '../includes/db_connect.php';
include 'admin_header.php';
if (!isset($_SESSION['admin_id'])) header("Location: admin_login.php");

$error = $success = '';
$cake = null;

if(isset($_POST['search'])) {
    $id = mysqli_real_escape_string($conn, $_POST['cakeId']);
    $res = mysqli_query($conn,"SELECT * FROM Cakes WHERE cakeId='$id'");
    if(mysqli_num_rows($res)==1) $cake = mysqli_fetch_assoc($res);
    else $error = "Record Not Found!";
}

if(isset($_POST['delete'])) {
    $id = $_POST['cakeId'];
    $res = mysqli_query($conn,"SELECT cakePicture FROM Cakes WHERE cakeId='$id'");
    $row = mysqli_fetch_assoc($res);
    if($row['cakePicture']) unlink("../uploads/".$row['cakePicture']);
    mysqli_query($conn,"DELETE FROM Cakes WHERE cakeId='$id'");
    $success = "Cake deleted successfully!";
    $cake = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Delete Cake</title>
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
    .bg-custom {
        background: #610505;
    }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-custom text-white text-center rounded-top-4">
                    <h3 class="mb-0"><i class="bi bi-trash-fill"></i> Delete Cake</h3>
                </div>
                <div class="card-body p-4">

                    <!-- Alerts -->
                    <?php if($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if($success): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $success ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Search Form -->
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Enter Cake ID</label>
                            <input type="number" name="cakeId" class="form-control" 
                                   placeholder="e.g. 101" required 
                                   value="<?= $cake['cakeId'] ?? ''; ?>">
                        </div>
                        <button type="submit" name="search" class="text-white btn btn-custom w-100">
                            <i class="bi bi-search"></i> Search
                        </button>

                        <!-- Cake Details -->
                        <?php if($cake): ?>
                            <div class="card mt-4 shadow-sm border-0 rounded-3">
                                <div class="card-body text-center">
                                    <h5 class="fw-bold text-dark"><?= $cake['cakeName']; ?></h5>
                                    <p class="text-muted mb-1">Price: <strong>Rs. <?= $cake['cakePrice']; ?></strong></p>
                                    <img src="../uploads/<?= $cake['cakePicture']; ?>" 
                                         class="img-thumbnail rounded-3 shadow-sm" width="200">
                                    <div class="mt-3">
                                        <button type="submit" name="delete" class="text-white btn btn-custom px-4">
                                            <i class="bi bi-trash"></i> Delete Cake
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="mt-3">
                            <a href="dashboard.php" class="text-white btn btn-custom w-100">
                                <i class="bi bi-arrow-left-circle"></i> Back to Dashboard
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
