<?php

use JetBrains\PhpStorm\NoReturn;

$PROJECT_ROOT_DIR = realpath(__DIR__ . '/../');

require_once $PROJECT_ROOT_DIR . '/include/class/Account.php';


function php_page_header(): void
{
    session_start();
}

function need_login(): Account
{
    $account = Account::from_environment();

    if (!isset($account)) {
        header("location: auth.php?from=" . $_SERVER["PHP_SELF"]);
        exit;
    }
    return $account;
}

#[NoReturn] function forbidden(): void
{
    include_once $GLOBALS['PROJECT_ROOT_DIR'] . '/html/forbidden.php';
    die();
}

function deny_access(): void
{
    if (__FILE__ == $_SERVER['SCRIPT_FILENAME']) {
        forbidden();
    }
}

function get_json_params(): array
{
    $json = file_get_contents('php://input');
    try {
        return json_decode($json, true);
    } catch (Exception $e) {
        forbidden();
    }
}
