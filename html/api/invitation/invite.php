<?php
require_once __DIR__ . '/../../../include/utils.php';

php_page_header();

$account = need_login();

$invite_code = $account->invite();
if ($invite_code === null) {
    exit(json_encode([
        "success" => false,
        "message" => "无法邀请"
    ]));
} else {
    echo json_encode([
        "success" => true,
        "code" => $invite_code,
        "message" => "生成邀请码成功"
    ]);
}

