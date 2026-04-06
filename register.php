<?php
include "config.php";

$username = trim($_POST['username']);
$password = $_POST['password'];

if (empty($username) || empty($password)) {
    die("Username and password are required.");
}

$checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$checkStmt->bind_param("s", $username);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    die("Username already exists.");
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashedPassword);

if ($stmt->execute()) {
    header("Location: index.php");
    exit();
} else {
    echo "Something went wrong.";
}
?>