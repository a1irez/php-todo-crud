<?php

require 'db.php';

$stmt = $conn->prepare('UPDATE todos SET is_done = 1 - is_done WHERE id = ?');
$stmt->execute([$_GET['id']]);

header("Location: index.php");
exit();

?>