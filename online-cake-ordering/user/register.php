<?php
session_start();
include '../includes/db_connect.php';

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $userid   = mysqli_real_escape_string($conn, $_POST['userid']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $contact  = mysqli_real_escape_string($conn, $_POST['contact']);
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $check = "SELECT * FROM Users WHERE User_id='$userid' OR Email='$email' LIMIT 1";
    $result = mysqli_query($conn, $check);

    if ($result && mysqli_num_rows($result) > 0) {
        $error = "⚠️ This user is already registered!";
    } else {
        $sql = "INSERT INTO Users (User_id, UserName, Password, Email, Contact) 
                VALUES ('$userid', '$username', '$hashed_password', '$email', '$contact')";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "🎉 Registration successful! Please login below.";
            header("Location: login.php");
            exit();
        } else {
            $error = "❌ Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #fce4ec, #f8bbd0);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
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
        .card-custom {
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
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
        .btn-custom {
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-custom:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card card-custom shadow-lg p-4" style="max-width: 420px; width: 100%;">
        <h2 class="text-center mb-4 fw-bold text-custom">Create an Account</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-floating mb-3 position-relative">
                <input type="number" name="userid" class="form-control" id="userid" placeholder="User ID" required>
                <label for="userid">User ID</label>
            </div>

            <div class="form-floating mb-3 position-relative">
                <input type="text" name="username" class="form-control" id="username" placeholder="Username" required>
                <label for="username">Username</label>
            </div>

            <div class="form-floating mb-3 position-relative">
                <input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
                <label for="email">Email</label>
            </div>

            <div class="form-floating mb-3 position-relative">
                <input type="text" name="contact" class="form-control" id="contact" placeholder="Contact" required>
                <label for="contact">Contact</label>
            </div>

            <div class="form-floating mb-4 position-relative">
                <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                <label for="password">Password</label>
            </div>

            <button type="submit" name="register" class="btn btn-light btn-custom w-100 py-2 mb-2 text-white">
                Create Account
            </button>
            <button type="reset" class="text-white btn btn-custom w-100 py-2 mb-3">
                Reset
            </button>

            <p class="text-center">
                Already have an account? <a href="login.php" class="text-custom text-decoration-none">Login here</a>
            </p>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
