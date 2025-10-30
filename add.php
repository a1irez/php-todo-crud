<?php
session_start();
require 'db.php';
if(isset($_POST["add"]) && !empty($_POST["task"])) {
    $stmt = $conn->prepare("INSERT INTO todos (title, is_done, created_at, user_id) VALUES (?, 0, NOW(), ?)");
    $stmt->execute([$_POST["task"], $_SESSION['user_id']]);
}

header("Location: dashboard.php");
exit();
?>

