<?php

include '../includes/db_connect.php';
include 'admin_header.php';
if (!isset($_SESSION['admin_id'])) header("Location: admin_login.php");

$error = $success = '';
$cake = null;

if (isset($_POST['search'])) {
    $id = mysqli_real_escape_string($conn, $_POST['cakeId']);
    $res = mysqli_query($conn,"SELECT * FROM Cakes WHERE cakeId='$id'");
    if (mysqli_num_rows($res)==1) $cake = mysqli_fetch_assoc($res);
    else $error = "Record Not Found!";
}

if (isset($_POST['update'])) {
    $id = $_POST['cakeId'];
    $name = mysqli_real_escape_string($conn, $_POST['cakeName']);
    $price = mysqli_real_escape_string($conn, $_POST['cakePrice']);
    if ($_FILES['cakePicture']['name']) {
        $image = $_FILES['cakePicture']['name'];
        move_uploaded_file($_FILES['cakePicture']['tmp_name'], "../uploads/".$image);
        $sql = "UPDATE Cakes SET cakeName='$name', cakePrice='$price', cakePicture='$image' WHERE cakeId='$id'";
    } else {
        $sql = "UPDATE Cakes SET cakeName='$name', cakePrice='$price' WHERE cakeId='$id'";
    }
    if (mysqli_query($conn, $sql)) $success="Cake updated successfully!";
    else $error="Error: ".mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update Cake</title>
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
                    <h3 class="mb-0"><i class="bi bi-pencil-square"></i> Update Cake</h3>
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

                    <!-- Form -->
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Cake ID</label>
                            <input type="number" name="cakeId" class="form-control" 
                                   required value="<?= $cake['cakeId'] ?? ''; ?>" 
                                   placeholder="Enter Cake ID">
                        </div>
                        <button type="submit" name="search" class="text-white btn btn-custom w-100 mb-3">
                            <i class="bi bi-search"></i> Search
                        </button>

                        <?php if($cake): ?>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Cake Name</label>
                                <input type="text" name="cakeName" class="form-control" 
                                       required value="<?= $cake['cakeName']; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Cake Price</label>
                                <input type="number" step="0.01" name="cakePrice" class="form-control" 
                                       required value="<?= $cake['cakePrice']; ?>">
                            </div>
                            <div class="mb-3 text-center">
                                <img src="../uploads/<?= $cake['cakePicture']; ?>" 
                                     class="img-thumbnail rounded-3 shadow-sm" width="200">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Change Picture</label>
                                <input type="file" name="cakePicture" class="form-control">
                            </div>
                            <button type="submit" name="update" class="text-white btn-custom w-100">
                                <i class="bi bi-check-circle"></i> Update Cake
                            </button>
                        <?php endif; ?>

                        <a href="dashboard.php" class="text-white btn btn-custom w-100 mt-3">
                            <i class="bi bi-arrow-left-circle"></i> Back to Dashboard
                        </a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
