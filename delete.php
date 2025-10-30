<?php
session_start();
require "db.php";

$stmt = $conn->prepare('DELETE FROM todos WHERE user_id=?');
$stmt->execute([$_SESSION['user_id']]);

header("Location: dashboard.php");
exit();
?>