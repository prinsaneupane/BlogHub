<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../php/config/db.local.php';
require __DIR__ . '/../php/auth/validation.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli($host, $username, $password, $database);
$email = 'admin@example.com';
if ($conn->execute_query('SELECT 1 FROM user WHERE email = ?', [$email])->num_rows) {
    exit("Email already registered. No changes made.\n");
}

fwrite(STDERR, "Demo password: ");
$terminal = stream_isatty(STDIN);
if ($terminal) {
    system('stty -echo', $status);
    if ($status !== 0) exit(1);
}
try {
    $secret = rtrim((string) fgets(STDIN), "\r\n");
} finally {
    if ($terminal) system('stty echo');
}
if (!valid_new_password($secret)) {
    exit("Use at least 8 characters and up to 72 bytes.\n");
}
$conn->execute_query("INSERT INTO user (full_name, email, password, role)
    VALUES ('Administrator', ?, ?, 'admin')", [$email, password_hash($secret, PASSWORD_DEFAULT)]);
echo "\nAdministrator created.\n";
