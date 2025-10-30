<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}
?>
<?php
  require 'db.php';
  $stmt = $conn->prepare("SELECT * FROM todos WHERE user_id = ? ORDER BY id DESC");
  $stmt->execute([$_SESSION['user_id']]);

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
  <h3>Hi <?= $_SESSION['username']; ?> 😃</h3>
  <h4> <a href="logout.php">Log Out</a> 🚪</h4>
  <div id="main">
    
  <div id="show">
       
    <h3 class="title">Task List 📋</h3> 
    
    <?php if(!empty($todos)){ ?> 
      <!-- loop through the database fetch all of them -->
      <?php foreach ($todos as $todo): ?>
        <div class="tsk-wrp">
        <p>
          <?= htmlspecialchars($todo['title']) ?>
          <!-- toggle logic -->
          <span><?php if($todo['is_done']==0){ ?>
            <a class="link" href="toggle.php?id=<?= $todo['id']; ?>">⏳</a>
            <?php }else{ ?>
              <a class="link" href="toggle.php?id=<?= $todo['id']; ?>">✅</a>
            <?php } ?></span>
        </p>
        <!-- delete logic -->
        <a class="link" href="delete.php?id=<?php echo $todo['id']; ?>">❌</a>
        </div>
      <?php endforeach; ?>
      <?php }else { ?>
        <h4 class="title">... There is Nothing Here! ...</h4>
      <?php } ?>
  </div>
  <!-- add Form Logic -->
  <div id="form-wrp">
    <form action="add.php" method="POST">
      <label for="task"><h3 class="title">What's on Your Mind ?!</h3> </label><br>
      <div id="in-wrp">
        <input class="add" type="text" name="task" id="task"><br>
        <button class="add" type="submit" name="add" >Add</button>
      </div>
    </form>
    
  </div>
  </div>
</body>
</html>