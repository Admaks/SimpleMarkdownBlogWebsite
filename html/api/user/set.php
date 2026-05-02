<?php
require_once __DIR__ . '/../../../include/utils.php';

php_page_header();


$account = need_login();

if (!isset($_GET['username'])) {
    forbidden();
}

if (strlen($_GET['username']) < 6) {
    exit([
        "success" => false,
        "message" => "用户名长度需大于6"
    ]);
}

if (!preg_match('/^[A-Za-z0-9_]+$/', $_GET['username'])) {
    exit([
        "success" => false,
        "message" => '用户名只能包含字母、数字和下划线'
    ]);
}

$result = $account->set_username($_GET['username']);

echo json_encode([
    'success' => $result,
    "message" => $result ? "失败" : "成功"
]);
