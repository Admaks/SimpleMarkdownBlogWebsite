<?php

require_once __DIR__ . '/../../../include/utils.php';
global $PROJECT_ROOT_DIR;
require_once $PROJECT_ROOT_DIR . '/include/class/Account.php';
require_once $PROJECT_ROOT_DIR . '/include/class/Passage.php';

php_page_header();
$account = Account::from_environment();
if (!$account) {
    forbidden();
}

$data = get_json_params();

if (isset($data["pid"])) {
    if (Passage::from_pid($data["pid"])->set($data, $account->get_id()) === null) {
        exit(json_encode([
            'success' => false,
            'message' => "无权编辑此文件"
        ]));
    } else {
        echo json_encode([
            'success' => true,
            'pid' => $data["pid"],
            'message' => '编辑成功'
        ]);
    }
} else {
    $passage = Passage::new_passage($data, $account->get_id());
    if ($passage === null) {
        exit(json_encode([
            'success' => false,
            'message' => '上传失败'
        ]));
    } else {
        echo json_encode([
            'success' => true,
            'pid' => $passage->get_pid(),
            'message' => '上传成功'
        ]);
    }
}

