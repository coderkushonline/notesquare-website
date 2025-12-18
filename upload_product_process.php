<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $contact = $_POST['contact_number'];
    $address = $_POST['address'];

    // File Upload Handling
    $target_dir_products = "uploads/products/";

    // Create directory if it doesn't exist
    if (!file_exists($target_dir_products)) mkdir($target_dir_products, 0777, true);

    // Product Image
    $image_path = "";
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $image_path = $target_dir_products . basename($_FILES["product_image"]["name"]);
        if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $image_path)) {
            // Insert into Database
            $stmt = $conn->prepare("INSERT INTO products (user_id, name, price, description, contact_number, address, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isdssss", $user_id, $name, $price, $description, $contact, $address, $image_path);

            if ($stmt->execute()) {
                echo "<script>alert('Product uploaded successfully!'); window.location.href='marketplace.php';</script>";
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Error uploading image.";
        }
    } else {
        echo "Please upload a valid product image.";
    }
}
$conn->close();
?>
