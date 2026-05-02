<?php
require_once __DIR__ . '/../../../include/utils.php';
global $PROJECT_ROOT_DIR;
require_once $PROJECT_ROOT_DIR . '/include/class/Passage.php';
php_page_header();

if (!isset($_GET['pid'])) {
    forbidden();
}

$account = need_login();
require_once $PROJECT_ROOT_DIR . '/config/database.php';
global $connect;


if (!Passage::from_pid($_GET['pid'])->delete($account->get_id())) {
    exit(json_encode([
        'success' => false,
        'message' => "文章不存在"
    ]));
}

echo json_encode([
    'success' => true,
    'message' => "删除成功"
]);
