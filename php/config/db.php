<?php

require_once __DIR__ . '/db.local.php';

// Application entry points initialise the session before loading the database.
if (session_status() !== PHP_SESSION_ACTIVE) {
    http_response_code(404);
    exit;
}
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = mysqli_connect($host, $username, $password, $database);
mysqli_set_charset($conn, 'utf8mb4');
