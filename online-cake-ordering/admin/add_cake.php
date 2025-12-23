<?php
include '../includes/db_connect.php';
include 'admin_header.php';

if (!isset($_SESSION['admin_id'])) header("Location: admin_login.php");

$error = $success = '';
if (isset($_POST['add'])) {
    $id = mysqli_real_escape_string($conn, $_POST['cakeId']);
    $name = mysqli_real_escape_string($conn, $_POST['cakeName']);
    $price = mysqli_real_escape_string($conn, $_POST['cakePrice']);
    $image = $_FILES['cakePicture']['name'];
    $tmp_name = $_FILES['cakePicture']['tmp_name'];
    $target = "../uploads/" . basename($image);

    // Check if Cake ID already exists
    $check = mysqli_query($conn, "SELECT * FROM Cakes WHERE cakeId='$id'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Cake ID already exists!";
    } else {
        if (move_uploaded_file($tmp_name, $target)) {
            $sql = "INSERT INTO Cakes (cakeId, cakeName, cakePrice, cakePicture) 
                    VALUES ('$id','$name','$price','$image')";
            if (mysqli_query($conn, $sql)) $success = "Cake added successfully!";
            else $error = "Error: ".mysqli_error($conn);
        } else $error = "Image upload failed.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Cake</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
                    <h3 class="mb-0 text-white">Add New Cake</h3>
                </div>
                <div class="card-body p-4">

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

                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Cake ID</label>
                            <input type="number" name="cakeId" class="form-control" placeholder="Enter unique Cake ID" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Cake Name</label>
                            <input type="text" name="cakeName" class="form-control" placeholder="Enter cake name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Cake Price (Rs.)</label>
                            <input type="number" step="0.01" name="cakePrice" class="form-control" placeholder="Enter price" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Cake Picture</label>
                            <input type="file" name="cakePicture" class="form-control" required>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" name="add" class="text-white btn btn-custom px-4">➕ Add Cake</button>
                            <button type="reset" class="text-white btn btn-custom">🔄 Reset</button>
                            <a href="dashboard.php" class="text-white btn btn-custom">⬅ Back</a>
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
