<?php
require_once __DIR__ . '/../../../include/utils.php';

php_page_header();

if ($_SERVER["REQUEST_METHOD"] !== 'POST') {
    forbidden();
}

$data = get_json_params();

if (!isset($data["code"])) {
    forbidden();
}
$account = need_login();

$result = $account->delete_invite_code($data['code']);

echo json_encode([
    'success' => $result,
    "message" => $result ? "失败" : "成功"
]);
