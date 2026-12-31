<?php
require_once __DIR__ . '/../config/session.php';
require_login('index.php');
if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Administrator access required.');
}
header('Cache-Control: private, no-store');
