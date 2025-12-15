<?php
session_start();
include('config.php');

$user = $_SESSION['user_id'];

$title = $_POST['title'];
$description = $_POST['description'];

$file = $_FILES['note_file'];
$filename = time() . "_" . $file['name'];
$path = "uploads/" . $filename;

move_uploaded_file($file['tmp_name'], $path);

$sql = "INSERT INTO notes (user_id, title, description, file_path)
        VALUES ('$user_id', '$title', '$description', '$path')";

mysqli_query($conn, $sql);

header("Location: marketplace.php");
?>