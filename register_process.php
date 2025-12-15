<?php

// Database connection
$conn = mysqli_connect("localhost", "root", "", "notesquare");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get form data
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

// Check password match
if ($password !== $confirm) {
    echo "Passwords do not match!";
    header('Location: register.php');
}

// Password hashing (simple and safe)
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if email or username exists (simple)
$check = mysqli_query($conn, 
    "SELECT * FROM users WHERE email='$email' OR username='$username'"
);

if (mysqli_num_rows($check) > 0) {
    echo "Email or username already exists!";
    header("Location: register.php");
}

// Insert user
$sql = "INSERT INTO users (fullname, email, username, password) 
        VALUES ('$fullname', '$email', '$username', '$hashed_password')";

if (mysqli_query($conn, $sql)) {
    echo "Registration successful!";
    header("Location: login.php");
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);

?>
