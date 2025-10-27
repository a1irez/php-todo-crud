<?php
// $servername = "localhost";
// $username = "root";
// $password = "";

// try {
//   $conn = new PDO("mysql:host=$servername;dbname=crud", $username, $password);
//   // set the PDO error mode to exception
//   $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//     $sql = "INSERT INTO users (name, email, mobile) VALUES ('John', 'john@example.com', '0999153554')";
//   // use exec() because no results are returned
//   $conn->exec($sql);
//   echo "Connected successfully";
// } catch(PDOException $e) {
//   echo "Connection failed: " . $e->getMessage();
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <form action="panel.php" method="POST">
    <label for="user">User Name</label>
    <input type="text" name="user" id="user">
    <label for="email">Email</label>
    <input type="email" name="email" id="email">
    <button type="submit" name="submit">Submit</button>
  </form>
</body>
</html>