<?php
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
  <title>Document</title>
</head>
<body>
  <div style="border: 1px solid #d1d1d1; padding: 20px; margin: 20px; border-radius: 10px;">
    <ol>
    <?php foreach ($todos as $todo): ?>
      <li><?= htmlspecialchars($todo['title']) ?></li>
    <?php endforeach; ?>
    </ol>
  </div>
  <div style="border: 1px solid #d1d1d1; padding: 20px; margin: 20px; border-radius: 10px;">
    <form action="add.php" method="POST">
      <label for="task">Today Task</label><br>
      <input type="text" name="task" id="task" style="padding: 5px 20px; border-radius: 5px; border: 1px solid #a8a7a7; margin-top: 10px;"><br>
      <button type="submit" name="add" style="padding: 5px 20px; border-radius: 5px; margin-top: 20px; border: 1px solid #a8a7a7;">Add</button>
    </form>
  </div>
</body>
</html>