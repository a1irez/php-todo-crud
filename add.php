<?php
require 'db.php';
$stmt = $conn->prepare("INSERT INTO todos (title, is_done, created_at) VALUES (?, ?, ?)");
$stmt->execute([$_POST["task"], 0, date('Y-m-d H:i:s')]);

header("Location: index.php");
exit();
?>