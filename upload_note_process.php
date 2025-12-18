<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $subject = $_POST['subject'];
    $description = $_POST['description'];

    // File Upload Handling
    $target_dir_images = "uploads/images/";
    $target_dir_notes = "uploads/notes/";

    // Create directories if they don't exist
    if (!file_exists($target_dir_images)) mkdir($target_dir_images, 0777, true);
    if (!file_exists($target_dir_notes)) mkdir($target_dir_notes, 0777, true);

    // Cover Image
    $cover_image = "";
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
        $cover_image = $target_dir_images . basename($_FILES["cover_image"]["name"]);
        move_uploaded_file($_FILES["cover_image"]["tmp_name"], $cover_image);
    } else {
        $cover_image = "Images/default_note.jpg"; // Default image
    }

    // Note File (PDF)
    $file_path = "";
    if (isset($_FILES['note_file']) && $_FILES['note_file']['error'] == 0) {
        $file_path = $target_dir_notes . basename($_FILES["note_file"]["name"]);
        if (move_uploaded_file($_FILES["note_file"]["tmp_name"], $file_path)) {
            // Insert into Database
            $stmt = $conn->prepare("INSERT INTO notes (user_id, title, subject, description, cover_image, file_path) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssss", $user_id, $title, $subject, $description, $cover_image, $file_path);

            if ($stmt->execute()) {
                echo "<script>alert('Note uploaded successfully!'); window.location.href='notes.php';</script>";
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Error uploading file.";
        }
    } else {
        echo "Please upload a valid PDF file.";
    }
}
$conn->close();
?>
