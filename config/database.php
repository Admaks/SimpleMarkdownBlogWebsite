<?php
$host = '!!!HOST!!!!';
$user = '!!!USERNAME!!!!!';
$password = '!!!!PASSWORD!!!!';
$database = '!!!!DATABASE!!!!';
$charset = 'utf8mb4';

$connect = new mysqli($host, $user, $password, $database);
//$connect->set_charset($charset);
