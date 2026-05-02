<?php
require_once __DIR__ . '/../../../include/utils.php';

php_page_header();

$account = need_login();

if (!isset($_GET['uid'])) {
    forbidden();
}

echo Account::from_id($_GET['uid'])->get_username();
