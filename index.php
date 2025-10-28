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
  <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>
  <link rel="stylesheet" href="css/style.css">
  <title>Task Manager</title>
</head>
<body>
  <h1>ToDo App</h1>
  <div id="main">
  <div id="show">
       
    <h3>Task List</h3>   
    <?php foreach ($todos as $todo): ?>
      <div class="tsk-wrp">
      <p>
        <?= htmlspecialchars($todo['title']) ?>
        <span><?php if($todo['is_done']==0){ ?>
          <a class="link" href="toggle.php?id=<?= $todo['id']; ?>">⏳</a>
          <?php }else{ ?>
            <a class="link" href="toggle.php?id=<?= $todo['id']; ?>">✅</a>
          <?php } ?></span>
      </p>
      <a class="link" href="delete.php?id=<?php echo $todo['id']; ?>">❌</a>
      </div>
    <?php endforeach; ?>
    
  </div>
  <div id="form-wrp">
    <form action="add.php" method="POST">
      <label for="task"><h3>What's on Your Mind ?!</h3> </label><br>
      <input class="add" type="text" name="task" id="task"><br>
      <button class="add" type="submit" name="add" >Add</button>
    </form>
    
  </div>
  </div>
</body>
</html>