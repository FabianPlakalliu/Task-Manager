<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id, task, created_at FROM tasks WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Task Manager Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="dashboard-container">
    <div class="form-box">
      <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
      <p style="text-align:center; margin-bottom:20px;">Manage your tasks below.</p>

      <form action="add_task.php" method="POST" class="task-form">
        <input type="text" name="task" placeholder="Enter a new task..." required>
        <button type="submit">Add Task</button>
      </form>

      <div class="tasks-list">
        <?php if ($result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <div class="task-item">
              <div>
                <strong><?php echo htmlspecialchars($row['task']); ?></strong><br>
                <small><?php echo htmlspecialchars($row['created_at']); ?></small>
              </div>
              <a href="delete_task.php?id=<?php echo $row['id']; ?>" class="delete-btn">Delete</a>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p style="text-align:center;">No tasks yet.</p>
        <?php endif; ?>
      </div>

      <form action="logout.php" method="POST" style="margin-top:20px;">
        <button type="submit">Logout</button>
      </form>
    </div>
  </div>
</body>
</html>