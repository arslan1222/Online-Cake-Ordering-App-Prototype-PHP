<?php
session_start();
include '../includes/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch all cakes
$sql = "SELECT * FROM Cakes";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Available Cakes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: sans-serif;
        }
        .btn-custom {
            background: #610505;
            border: 1px solid #610505;
            border-radius: 50px;
            transition: transform 0.2s;
        }
        .btn-custom:hover {
            background: #7a1a1a;
        }
        .main-heading {
            color: white;
            padding: 10px;
            background: #610505;
            border-radius: 5px;
        }
        .text-custom {
            color: #610505;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            transition: all 0.3s ease-in-out;
        }
        .card-title {
            font-weight: 600;
        }
        .navbar-brand {
            font-size: 1.5rem;
        }
        .cake-price {
            font-weight: 500;
            color: #198754 !important;
        }
        
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-black shadow-sm">
    <div class="container">
        <h1><a class="navbar-brand fw-bold text-white" href="#">Online Cake Ordering</a></h1>
        <div class="d-flex align-items-center">
            <span class="navbar-text me-3 fw-semibold">
                Hello, <strong><?php echo $_SESSION['user_name']; ?></strong>
            </span>
            <a href="update_profile.php" class="btn btn-custom me-2 text-white">
                <i class="bi bi-pencil-square"></i> Edit Profile
            </a>
            <a href="logout.php" class="btn btn-outline-danger btn-custom text-white">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</nav>

<!-- Cakes Section -->
<div class="container mt-5">
    <h2 class="text-center mb-5 fw-bold main-heading">Available Cakes</h2>
    <div class="row g-4">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($cake = mysqli_fetch_assoc($result)) {
                echo '
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <img src="../uploads/' . $cake['cakePicture'] . '" class="card-img-top" alt="' . $cake['cakeName'] . '" style="height:250px; object-fit:cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-center"> Cake ID:' . $cake['cakeId'] . '</h5>
                            <h5 class="card-title text-center"> Title: ' . $cake['cakeName'] . '</h5>
                            <p class="cake-price text-center mb-3">Price: $' . number_format($cake['cakePrice'], 2) . '</p>
                            <a href="#" class="text-white btn btn-custom mt-auto">Order Now</a>
                        </div>
                    </div>
                </div>
                ';
            }
        } else {
            echo '<p class="text-center fs-5 text-muted">No cakes available at the moment.</p>';
        }
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
