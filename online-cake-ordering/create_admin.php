<?php
include 'includes/db_connect.php';

$admin_name = "Arslan Haider";
$admin_email = "admin2@gmail.com";
$admin_password = "admin123";
$admin_contact = "1234567890";

// Hash the password
$hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

// Check if admin already exists
$sql_check = "SELECT * FROM Admin WHERE Emailid='$admin_email'";
$result = mysqli_query($conn, $sql_check);

if (mysqli_num_rows($result) > 0) {
    echo "Admin account already exists with this email.";
} else {
    // Insert admin
    $sql_insert = "INSERT INTO Admin (Name, Emailid, Password, Contact) 
                   VALUES ('$admin_name', '$admin_email', '$hashed_password', '$admin_contact')";

    if (mysqli_query($conn, $sql_insert)) {
        echo "Admin account created successfully!<br>";
        echo "Email: $admin_email <br>Password: $admin_password";
    } else {
        echo "Error creating admin: " . mysqli_error($conn);
    }
}
?>
