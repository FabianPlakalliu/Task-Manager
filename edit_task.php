<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $task_id = (int) $_POST['id'];
    $task = trim($_POST['task']);
    $user_id = $_SESSION['user_id'];

    if (!empty($task)) {
        $stmt = $conn->prepare("UPDATE tasks SET task=? WHERE id=? AND user_id=?");
        $stmt->bind_param("sii", $task, $task_id, $user_id);
        $stmt->execute();
    }
}

header("Location: dashboard.php");
exit();
?>