<?php

session_start();
require("config.php");

$identifier = $_POST['identifier'];
$password   = $_POST['password'];

// Prevent SQL injection (simple)
$identifier_safe = mysqli_real_escape_string($conn, $identifier);

// Find user
$sql = "SELECT * FROM users 
        WHERE email='$identifier_safe' 
        OR username='$identifier_safe' 
        LIMIT 1";

$result = mysqli_query($conn, $sql);

// Check user found
if (mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);

    // Verify password
    if (password_verify($password, $user['password'])) {

        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['fullname'] = $user['fullname'];

        header("Location: marketplace.php?success=Logged in successfully");
        exit();


    } else {
        header("Location: login.php?error=Incorrect password");
        exit();

    }
} else {
        header("Location: login.php?error=No user found");
        exit();

}

mysqli_close($conn);
?>
