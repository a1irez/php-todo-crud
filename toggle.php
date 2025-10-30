<?php
session_start();
require 'db.php';

$stmt = $conn->prepare('UPDATE todos SET is_done = 1 - is_done WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);

header("Location: dashboard.php");
exit();

?>