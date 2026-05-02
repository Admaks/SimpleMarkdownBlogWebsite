<?php
require_once __DIR__ . '/../../include/utils.php';
global $PROJECT_ROOT_DIR;
require_once $PROJECT_ROOT_DIR . '/include/class/Account.php';

php_page_header();

Account::clear_environment();
