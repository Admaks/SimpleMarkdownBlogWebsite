<?php
require_once __DIR__ . '/../../include/utils.php';
require_once __DIR__ . '/../../include/class/Account.php';

php_page_header();

$data = get_json_params();

if ($_SERVER["REQUEST_METHOD"] !== 'POST' || !isset($data['username']) || !isset($data['password'])) {
    forbidden();
}

header("Content-Type: application/json");

$account = Account::from_username_password($data['username'], $data['password']);

if (!isset($account)) {
    $response = [
        "success" => false,
        "message" => "用户名或密码错误"
    ];
    echo json_encode($response);
    exit();
}

if (isset($data['remember']) && $data['remember']) {
    $account->set_cookie();
}


$response = [
    "success" => true,
    "message" => "登录成功"
];

echo json_encode($response);
