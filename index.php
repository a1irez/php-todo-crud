<?php
  session_start();
  require 'db.php';
  $stmt = $conn->prepare("SELECT * FROM todos");
  $stmt->execute();
  $todos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>
  <link rel="stylesheet" href="css/main.css">
  <title>Task Manager</title>
</head>
<body>
  <h1 class="title">ToDo App</h1>
  <div class="forms-container">
    <div class="form-wrapper">
      <form action="register.php" method="post">
        <h2 class="form-title">Create Account</h2>
        <input class="input-field" type="text" name="username" id="register-username" placeholder="Username" required>
        <input class="input-field" type="email" name="email" id="register-email" placeholder="Email" required>
        <input class="input-field" type="password" name="password" id="register-password" placeholder="Password" required>
        <button type="submit" class="submit-btn">Register</button>
      </form>
    </div>
    <div class="form-wrapper">
      <form action="login.php" method="post">
        <h2 class="form-title">Login</h2>
        <input class="input-field" type="email" name="email" id="login-email" placeholder="Email" required>
        <input class="input-field" type="password" name="password" id="login-password" placeholder="Password" required>
        <button type="submit" class="submit-btn">Login</button>
        <?php if(isset($_SESSION['error'])): ?>
          <p style="color:red;"><?= $_SESSION['error']; ?></p>
          <?php unset($_SESSION['error']); ?>
          <?php endif; ?>
      </form>
    </div>
  </div>
</body>
</html>