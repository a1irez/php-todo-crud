<?php
require "db.php";

$stmt = $conn->prepare('DELETE FROM todos WHERE id=?');
$stmt->execute([$_GET["id"]]);

header("Location: index.php");
exit();
?>