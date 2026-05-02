<?php
require_once __DIR__ . '/../../../include/utils.php';

php_page_header();

$account = need_login();

$data = get_json_params();

if ($_SERVER["REQUEST_METHOD"] !== 'POST' || !isset($data['current_password']) || !isset($data['new_password'])) {
    forbidden();
}

// 验证密码
$password = $data['new_password'];

$message = null;
// 检查长度
if (strlen($password) < 8) {
    $message = '密码长度需大于等于8';
}

if (!preg_match('/^[\x21-\x7E]+$/', $password)) {
    $message = '密码只能包含字母、数字和符号';
}

if (!empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}

$result = $account->set_password($data['new_password']);

echo json_encode([
    'success' => $result,
    "message" => $result ? "失败" : "成功"
]);
