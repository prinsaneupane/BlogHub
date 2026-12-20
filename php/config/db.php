<?php

$host = "localhost";
$username = "root";
$password = "Root@123";
$database = "bloghub";

require_once __DIR__ . '/session.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = mysqli_connect($host, $username, $password, $database);
mysqli_set_charset($conn, 'utf8mb4');
