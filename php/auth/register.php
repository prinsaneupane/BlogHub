<?php
require_once __DIR__ . '/../config/session.php';
check_post('register.php');
require_once __DIR__ . "/validation.php";
if (isset($_SESSION['user_id'])) {
    redirect_to('../../index.php');
}
$next = urlencode(destination(field('next')));
$name = trim(field('name'));
$email = trim(field('email'));
$input_password = field('password');

function registration_error($message) {
    $_SESSION['error'] = $message;
    redirect_to('../../register.php?next=' . urlencode(destination(field('next'))));
}

if (!valid_name($name)) {
    registration_error('Enter a name containing letters, up to 100 characters.');
}
if (!valid_email($email)) {
    registration_error('Enter a valid email address, up to 150 characters.');
}
if (!valid_new_password($input_password)) {
    registration_error('Use at least 8 characters and at most 72 bytes for your password.');
}
if ($input_password !== field('confirm_password')) {
    registration_error('Passwords do not match.');
}

require_once __DIR__ . '/questions.php';
$question = field('question');
$answer = normalized_answer(field('registration_recovery_answer'));
if (!in_array($question, SECURITY_QUESTIONS, true) || $answer === '') {
    registration_error('Choose a security question and provide an answer of up to 72 bytes.');
}

require_once __DIR__ . '/../config/db.php';
$answer_hash = password_hash($answer, PASSWORD_DEFAULT);
$hash = password_hash($input_password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare(
    $conn,
    'INSERT INTO user (full_name, email, password, security_question, security_answer_hash, role)
     VALUES (?, ?, ?, ?, ?, \'user\')'
);
mysqli_stmt_bind_param($stmt, 'sssss', $name, $email, $hash, $question, $answer_hash);
try {
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $error) {
    // The unique email index also prevents simultaneous duplicate registrations.
    if ($error->getCode() === 1062) {
        registration_error('This email is already registered. Please log in.');
    }
    if ($error->getCode() === 1366) {
        registration_error('The database cannot store some characters in your name. Please use Latin letters for now.');
    }
    throw $error;
}
$_SESSION['registered'] = true;
redirect_to('../../login.php?next=' . $next);
