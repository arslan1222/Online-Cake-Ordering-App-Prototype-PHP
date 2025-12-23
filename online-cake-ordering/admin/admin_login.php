<?php
session_start();
include '../includes/db_connect.php';
$error = '';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Fetch admin by email
    $sql = "SELECT * FROM Admin WHERE Emailid='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        // Verify hashed password
        if (password_verify($password, $admin['Password'])) {
            $_SESSION['admin_id'] = $admin['Id'];
            $_SESSION['admin_name'] = $admin['Name'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid Email or Password!";
        }
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #fce4ec, #f8bbd0);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .text-custom {
            color: #610505;
        }
        .btn-custom {
            background: #610505;
        }
        .btn-custom:hover {
            background: #7a1a1a;
        }
        .login-card {
            max-width: 400px;
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
<div class="card login-card p-4 bg-white">
    <h2 class="text-center mb-4 text-custom">Admin Login</h2>
    <?php if($error): ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST">
       <div class="form-floating mb-3 position-relative">
            <input type="email" name="email" id="email" class="form-control" placeholder="Email" required>
            <label for="email">Email</label>
        </div>
        
        <div class="form-floating mb-4 position-relative">
            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
            <label for="password">Password</label>
        </div>
        <div class="d-grid">
            <input type="submit" name="login" value="Login" class="text-white btn btn-custom btn-lg">
        </div>
    </form>
</div>
</body>
</html>
