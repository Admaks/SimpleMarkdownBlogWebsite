<?php
include __DIR__ . '/../config/database.php';

global $connect;

// 初始化管理员

$username = "administrator";
$password_hash = password_hash("admin_password", PASSWORD_DEFAULT);
$query = $connect->prepare("insert into users (username, password_hash) values (?, ?)");
$query->bind_param("ss", $username, $password_hash);
$query->execute();

$uid = $connect->insert_id;

$query = $connect->prepare("insert into administrators values (?)");
$query->bind_param("i", $uid);
$query->execute();
