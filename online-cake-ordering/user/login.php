<?php
session_start();
include '../includes/db_connect.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $email = mysqli_real_escape_string($conn, $email);

        $query = "SELECT * FROM Users WHERE Email='$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user['Password'])) {
                $_SESSION['user_id'] = $user['User_id'];
                $_SESSION['user_name'] = $user['UserName'];
                header("Location: view_cakes.php");
                exit();
            } else {
                $error = "❌ Invalid password.";
            }
        } else {
            $error = "⚠️ User not found.";
        }
    } else {
        $error = "Please enter both email and password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #fce4ec, #f8bbd0);
            min-height: 100vh;
        }
        .text-custom {
            color: #610505;
        }
        .btn-custom {
            background: #610505;
            border: 1px solid #610505;
            border-radius: 50px;
            transition: transform 0.2s;
        }
        .btn-custom:hover {
            transform: scale(1.05);
            background: #7a1a1a;
            border: 1px solid #610505;
        }
        .login-card {
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
        }
        .form-floating i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #495057;
        }
        .form-floating input {
            padding-left: 2.5rem;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card login-card shadow-lg rounded-4 p-4" style="max-width: 420px; width: 100%;">
        <h2 class="text-center text-custom mb-4 fw-bold">User Login</h2>

        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['success'])) : ?>
            <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-floating mb-3 position-relative">
                <input type="email" name="email" id="email" class="form-control" placeholder="Email" required>
                <label for="email">Email</label>
            </div>

            <div class="form-floating mb-4 position-relative">
                <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                <label for="password">Password</label>
            </div>

            <button type="submit" class="btn btn-custom w-100 py-2 fw-semibold text-white">
                Login
            </button>

            <p class="text-center mt-3">
                Don't have an account? <a href="register.php" class="text-decoration-none text-custom">Register here</a>
            </p>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
