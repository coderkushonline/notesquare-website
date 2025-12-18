<?php
session_start();
include 'db_connect.php';

// Get form data
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

// Check password match
if ($password !== $confirm) {
    header('Location: register.php?error=Passwords do not match');
    exit();
}

// Password hashing
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if email or username exists
$stmt = $conn->prepare("SELECT * FROM users WHERE email=? OR username=?");
$stmt->bind_param("ss", $email, $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    header("Location: register.php?error=Email or username already exists");
    exit();
}

// Insert user
$stmt = $conn->prepare("INSERT INTO users (fullname, email, username, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $fullname, $email, $username, $hashed_password);

if ($stmt->execute()) {
    header("Location: login.php?success=Registration successful! Please login.");
    exit();
} else {
    header("Location: register.php?error=Registration failed: " . $conn->error);
    exit();
}

$conn->close();
?>
