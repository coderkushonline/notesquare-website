<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db = "notesquare";
$port = 3306;  // IMPORTANT

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
header("Location: index.php");
?>
