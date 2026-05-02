<?php
require_once __DIR__ . '/../../../include/utils.php';
global $PROJECT_ROOT_DIR;
require_once $PROJECT_ROOT_DIR . '/include/class/Passage.php';

php_page_header();

if (!isset($_GET['pid'])) {
    forbidden();
}

$account = need_login();

if (isset($_GET['action'])) {
    $result = null;
    if ($_GET['action'] == 'star') {
        $result = Passage::from_pid($_GET['pid'])->star($account->get_id());
    } else if ($_GET['action'] == 'unstar') {
        $result = Passage::from_pid($_GET['pid'])->unstar($account->get_id());
    }
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => "成功"
        ]);
    } else {
        exit(json_encode([
            'success' => false,
            'message' => "失败"
        ]));
    }
} else {
    $result = Passage::from_pid($_GET['pid'])->star_or_unstar($account->get_id());

    if ($result === null) {
        exit(json_encode([
            'success' => false,
            'message' => "文件不存在"
        ]));
    }

    echo json_encode([
        'success' => true,
        'status' => $result,
        'message' => ($result ? "" : "取消") . "收藏成功"
    ]);
}
