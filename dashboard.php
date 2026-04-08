<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* FILTER + SEARCH */
$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';

$query = "SELECT id, task, status, created_at FROM tasks WHERE user_id = ?";
$params = [$user_id];
$types = "i";

if (!empty($search)) {
    $query .= " AND task LIKE ?";
    $searchTerm = "%" . $search . "%";
    $params[] = $searchTerm;
    $types .= "s";
}

if ($filter === 'active') {
    $query .= " AND status='active'";
} elseif ($filter === 'done') {
    $query .= " AND status='done'";
}

$query .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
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
    <p>Manage your tasks below.</p>

    <!-- ADD TASK -->
    <form action="add_task.php" method="POST" class="task-form">
      <input type="text" name="task" placeholder="Enter a new task..." required>
      <button type="submit">Add Task</button>
    </form>

    <!-- SEARCH -->
    <form method="GET" style="margin-top:15px;">
      <input type="text" name="search" placeholder="Search tasks..." value="<?php echo htmlspecialchars($search); ?>">
    </form>

    <!-- FILTERS -->
    <div class="filters">
      <a href="?filter=all">All</a>
      <a href="?filter=active">Active</a>
      <a href="?filter=done">Done</a>
    </div>

    <!-- TASK LIST -->
    <div class="tasks-list">
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>

          <div class="task-item">

            <div class="task-content">
              <strong style="<?php echo $row['status'] === 'done' ? 'text-decoration: line-through; opacity:0.6;' : ''; ?>">
                <?php echo htmlspecialchars($row['task']); ?>
              </strong>

              <small><?php echo htmlspecialchars($row['created_at']); ?></small>

              <!-- EDIT -->
              <form action="edit_task.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <input type="text" name="task" value="<?php echo htmlspecialchars($row['task']); ?>">
                <button type="submit">Edit</button>
              </form>
            </div>

            <!-- ACTIONS -->
            <div class="task-actions">
              <a href="toggle_task.php?id=<?php echo $row['id']; ?>" class="done-btn">
                <?php echo $row['status'] === 'done' ? 'Undo' : 'Done'; ?>
              </a>

              <a href="delete_task.php?id=<?php echo $row['id']; ?>" class="delete-btn">
                Delete
              </a>
            </div>

          </div>

        <?php endwhile; ?>
      <?php else: ?>
        <p>No tasks found.</p>
      <?php endif; ?>
    </div>

    <!-- LOGOUT -->
    <form action="logout.php" method="POST" class="logout-btn">
      <button type="submit">Logout</button>
    </form>

  </div>
</div>

</body>
</html>