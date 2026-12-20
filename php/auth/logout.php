<?php
require_once __DIR__ . '/../config/session.php';
check_post();
$_SESSION = [];
$cookie = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $cookie['path'], $cookie['domain'],
    $cookie['secure'], true);
session_destroy();
redirect_to('../../index.php');
