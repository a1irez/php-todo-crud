<?php
session_start();
require_once 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $username = $_POST['username'];
    $email = $_POST['email'];
    $pws = $_POST['password'];

    $sql = 'INSERT INTO users (username, email, password, create_at) VALUES (?, ?, ?, ?);';
    $stmt = $conn->prepare($sql);
    $stmt->execute([$username, $email, $pws, date('Y-m-d H:i:s')]);

    $user_id = $conn->lastInsertId($sql);
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;

    header("Location: dashboard.php");
    exit();
}

