<?php

use JetBrains\PhpStorm\NoReturn;

require_once __DIR__ . '/../../include/utils.php';
require_once __DIR__ . '/../../include/class/Account.php';

php_page_header();

$data = get_json_params();

if ($_SERVER["REQUEST_METHOD"] !== 'POST' || !isset($data['username']) || !isset($data['password'])) {
    forbidden();
}

header("Content-Type: application/json");

$message = [];

// 验证用户名
$username = $data['username'];

// 检查长度
if (strlen($username) < 6) {
    $message[] = '用户名长度需大于5';
    error_exit($message);
}

if (!preg_match('/^[A-Za-z0-9_]+$/', $username)) {
    $message[] = '用户名只能包含字母、数字和下划线';
    error_exit($message);
}

// 验证密码
$password = $data['password'];

// 检查长度
if (strlen($password) < 8) {
    $message[] = '密码长度需大于等于8';
    error_exit($message);
}

if (!preg_match('/^[\x21-\x7E]+$/', $password)) {
    $message[] = '密码只能包含字母、数字和符号';
    error_exit($message);
}

if (!isset($data['invitation_code'])) {
    $message[] = "需要邀请码";
    error_exit($message);
}

#[NoReturn] function error_exit($message): void
{
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}


//$account = Account::new_account($data['username'], $data['password']);
$account = Account::invite_account($data['username'], $data['password'], $data['invitation_code']);

if (!isset($account)) {
    $response = [
        "success" => false,
        "message" => "注册失败"
    ];
    http_response_code(400);
    echo json_encode($response);
    exit();
}

$response = [
    "success" => true,
    "message" => "注册成功"
];

echo json_encode($response);
