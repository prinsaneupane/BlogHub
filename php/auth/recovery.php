<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/validation.php';
require_once __DIR__ . '/questions.php';
require_once __DIR__ . '/attempts.php';

if (isset($_SESSION['user_id'])) {
    redirect_to('profile.php');
}

// Keep fallback questions consistent across browsers without using a public seed.
function fallback_question($email) {
    $file = fopen(attempt_directory() . '/question.key', 'c+');
    if (!$file || !flock($file, LOCK_EX)) {
        throw new RuntimeException();
    }
    $key = stream_get_contents($file);
    if ($key === '') {
        $key = random_bytes(32);
        if (fwrite($file, $key) !== 32) {
            throw new RuntimeException();
        }
    }
    fclose($file);
    $digest = hash_hmac('sha256', strtolower($email), $key);
    return SECURITY_QUESTIONS[hexdec(substr($digest, 0, 4)) % count(SECURITY_QUESTIONS)];
}

function recovery_redirect($error = '') {
    $_SESSION['recovery_error'] = $error;
    redirect_to('forgot-password.php');
}

$recovery = $_SESSION['recovery'] ?? null;
if ($recovery && $recovery['expires'] <= time()) {
    unset($_SESSION['recovery']);
    recovery_redirect('Your recovery session expired. Please start again.');
}

// Only the server session determines which form can be submitted.
$step = $recovery['step'] ?? 'email';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return;
}
check_post();
if (field('action') === 'restart') {
    unset($_SESSION['recovery']);
    recovery_redirect();
}
if (field('action') !== $step) {
    recovery_redirect('Please complete the current recovery step.');
}

require_once __DIR__ . '/../config/db.php';
if ($step === 'email') {
    $email = trim(field('email'));
    if (!valid_email($email)) {
        recovery_redirect('Enter a valid email address.');
    }
    if (!login_attempt($email, false, 'lookup')) {
        recovery_redirect('Too many attempts. Please try again in 15 minutes.');
    }
    $account = $conn->execute_query(
        'SELECT user_id, security_question, auth_version FROM user
         WHERE email = ? AND security_question IS NOT NULL AND security_answer_hash IS NOT NULL',
        [$email]
    )->fetch_assoc();

    // Present the same form for unknown addresses and accounts without recovery.
    $fallback = fallback_question($email);
    $_SESSION['recovery'] = [
        'step' => 'answer',
        'expires' => time() + 600,
        'email' => $email,
        'id' => $account['user_id'] ?? null,
        'version' => $account['auth_version'] ?? null,
        'question' => $account['security_question'] ?? $fallback
    ];
    recovery_redirect();
}

if ($step === 'answer') {
    $answer = normalized_answer(field('verification_recovery_answer'));
    if ($answer === '') {
        recovery_redirect('Enter an answer of up to 72 bytes.');
    }
    if (!login_attempt($recovery['email'], false, 'answer')) {
        recovery_redirect('Too many attempts. Please try again in 15 minutes.');
    }
    $account = $conn->execute_query(
        'SELECT security_answer_hash FROM user WHERE user_id = ? AND email = ? AND auth_version = ?',
        [$recovery['id'], $recovery['email'], $recovery['version']]
    )->fetch_assoc();

    // Perform a similar amount of work even when no question was configured.
    $verified = false;
    if ($account) {
        $verified = password_verify($answer, $account['security_answer_hash']);
    } else {
        password_hash($answer, PASSWORD_DEFAULT);
    }
    if (!$verified) {
        recovery_redirect('We could not verify those details. Please try again.');
    }
    login_attempt($recovery['email'], true, 'answer');
    renew_session();
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    $_SESSION['recovery']['step'] = 'reset';
    $_SESSION['recovery']['expires'] = time() + 300;
    recovery_redirect();
}

if ($step !== 'reset' || empty($recovery['id'])) {
    recovery_redirect('Please verify your security answer first.');
}
$new_password = field('password');
if (!valid_new_password($new_password)) {
    recovery_redirect('Use at least 8 characters and at most 72 bytes.');
}
if ($new_password !== field('confirm_password')) {
    recovery_redirect('The new passwords do not match.');
}

// Consume the verification once, even if another browser has already reset the password.
$conn->execute_query(
    'UPDATE user SET password = ?, auth_version = auth_version + 1
     WHERE user_id = ? AND email = ? AND auth_version = ?',
    [password_hash($new_password, PASSWORD_DEFAULT), $recovery['id'], $recovery['email'], $recovery['version']]
);
unset($_SESSION['recovery']);
if ($conn->affected_rows !== 1) {
    recovery_redirect('Your account changed. Please start again.');
}
login_attempt($recovery['email'], true, 'reset');
renew_session();
$_SESSION = ['password_reset' => true];
redirect_to('login.php');
