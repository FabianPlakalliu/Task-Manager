<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Task Manager | Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="auth-page">
    <div class="auth-wrapper">

      <div class="auth-header">
        <h1>Welcome to Task Manager</h1>
        <p>Organize your tasks simply and efficiently.</p>
      </div>

      <div class="form-box">
        <h2>Login</h2>
        <form action="login.php" method="POST">
          <input type="text" name="username" placeholder="Username" required>
          <input type="password" name="password" placeholder="Password" required>
          <button type="submit">Login</button>
        </form>
      </div>

      <div class="or-divider">
        <span>OR</span>
      </div>

      <div class="form-box">
        <h2>Register</h2>
        <form action="register.php" method="POST">
          <input type="text" name="username" placeholder="Username" required>
          <input type="password" name="password" placeholder="Password" required>
          <button type="submit">Register</button>
        </form>
      </div>

    </div>
  </div>
</body>
</html>