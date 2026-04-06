<?php
session_start();
include "config.php";

$username = trim($_POST['username']);
$password = $_POST['password'];

if (empty($username) || empty($password)) {
    die("Username and password are required.");
}

$stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    }
}

echo "Invalid username or password.";
?>