<?php
session_start();
include 'db_connect.php';

$identifier = $_POST['identifier'];
$password   = $_POST['password'];

// Find user
$stmt = $conn->prepare("SELECT * FROM users WHERE email=? OR username=?");
$stmt->bind_param("ss", $identifier, $identifier);
$stmt->execute();
$result = $stmt->get_result();

// Check user found
if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();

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

$conn->close();
?>
