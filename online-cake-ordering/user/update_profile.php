<?php
session_start();
include '../includes/db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = $error = "";

// Fetch user details
$query = "SELECT * FROM Users WHERE User_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $contact  = $_POST['contact'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $update_query = "UPDATE Users SET UserName=?, Email=?, Contact=?, Password=? WHERE User_id=?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("ssssi", $username, $email, $contact, $password, $user_id);
    } else {
        $update_query = "UPDATE Users SET UserName=?, Email=?, Contact=? WHERE User_id=?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("sssi", $username, $email, $contact, $user_id);
    }

    if ($stmt->execute()) {
        $_SESSION['user_name'] = $username;
        $success = "Profile updated successfully!";
    } else {
        $error = "Error updating profile.";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    body {
            background: #f8f9fa;
            font-family: sans-serif;
        }
        .btn-custom {
            background: #610505;
            border: 1px solid #610505;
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
        .btn-custom {
            border-radius: 50px;
            transition: transform 0.2s;
        }
        .btn-custom:hover {
            transform: scale(1.05);
            background: #7a1a1a;
            border: 1px solid #610505;
        }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-black shadow-sm">
    <div class="container">
        <h1><a class="navbar-brand fw-bold text-white" href="view_cakes.php">Online Cake Ordering</a></h1>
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

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 w-100" style="max-width: 500px;">
        <h2 class="text-center mb-4 text-custom fw-bold">Update Profile</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php elseif ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">User Name</label>
                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['UserName']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['Email']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Contact</label>
                <input type="text" name="contact" class="form-control" value="<?= htmlspecialchars($user['Contact']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">New Password (leave blank if not changing)</label>
                <input type="password" name="password" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-custom py-2 mb-2">Update Profile</button>
            <a href="view_cakes.php" class="btn btn-secondary w-100 btn-custom py-2">
                <i class="bi bi-arrow-left-circle"></i> Back to Dashboard
            </a>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
