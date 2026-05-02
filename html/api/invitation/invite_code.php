<?php
require_once __DIR__ . '/../../../include/utils.php';

php_page_header();

$account = need_login();
echo json_encode($account->invite_code());
