<?php
// Only profile.php loads the authenticated account and checks the POST token.
if (!isset($user, $conn, $user_id)) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . "/auth/validation.php";

function profile_message($message, $success = false) {
    $_SESSION['profile_notice'] = ['message' => $message, 'success' => $success];
    if (!$success && in_array(field('action'), ['password', 'security'], true)) {
        $_SESSION['profile_notice']['editor'] = field('action');
    }
    redirect_to('profile.php');
}

$action = field('action');
$current = field('current');

// Load the password hash only for server-side verification on sensitive updates.
if (in_array($action, ['security', 'password'], true) ||
    ($action === 'info' && trim(field('email')) !== $user['email'])) {
    $user['password'] = $conn->execute_query(
        'SELECT password FROM user WHERE user_id = ?', [$user_id]
    )->fetch_column();
}

if ($action === 'info') {
    $name = trim(field('name'));
    $email = trim(field('email'));
    if (!valid_name($name)) {
        profile_message('Enter a name containing letters, up to 100 characters.');
    }
    if (!valid_email($email)) {
        profile_message('Enter a valid email address, up to 150 characters.');
    }
    if ($email !== $user['email'] && !password_verify($current, $user['password'])) {
        profile_message('Enter your correct current password to change your email.');
    }
    $stmt = mysqli_prepare($conn, 'UPDATE user SET full_name = ?, email = ? WHERE user_id = ?');
    mysqli_stmt_bind_param($stmt, 'ssi', $name, $email, $user_id);
    try {
        mysqli_stmt_execute($stmt);
    } catch (mysqli_sql_exception $error) {
        if ($error->getCode() === 1062) {
            profile_message('That email is already registered.');
        }
        if ($error->getCode() === 1366) {
            profile_message('Your name contains characters the database cannot store.');
        }
        throw $error;
    }
    $_SESSION['full_name'] = $name;
    $_SESSION['email'] = $email;
    profile_message('Personal information saved.', true);
}

if ($action === 'upload' || $action === 'remove') {
    require __DIR__ . '/profile-photo.php';
    $old = $user['profile_image'];
    $new = $action === 'upload' ? save_photo($user_id) : null;

    // Only replace the same photo we loaded, even if another tab saves first.
    try {
        $stmt = mysqli_prepare(
            $conn,
            'UPDATE user SET profile_image = ? WHERE user_id = ? AND profile_image <=> ?'
        );
        mysqli_stmt_bind_param($stmt, 'sis', $new, $user_id, $old);
        mysqli_stmt_execute($stmt);
    } catch (mysqli_sql_exception $error) {
        delete_photo($new, $user_id);
        throw $error;
    }
    if (mysqli_stmt_affected_rows($stmt) !== 1) {
        delete_photo($new, $user_id);
        profile_message('Your photo changed. Refresh and try again.');
    }
    $_SESSION['profile_image'] = $new;
    delete_photo($old, $user_id);
    profile_message($new ? 'Profile photo saved.' : 'Profile photo removed.', true);
}

if ($action === 'security') {
    require_once __DIR__ . '/auth/questions.php';
    require_once __DIR__ . '/auth/attempts.php';
    if (!login_attempt($user['email'], false, 'security')) {
        profile_message('Too many attempts. Please try again in 15 minutes.');
    }
    if ($current === '' || !password_verify($current, $user['password'])) {
        profile_message('The current password is incorrect.');
    }
    $question = field('question');
    $answer = normalized_answer(field('profile_recovery_answer'));
    if (!in_array($question, SECURITY_QUESTIONS, true) || $answer === '') {
        profile_message('Choose a security question and provide an answer of up to 72 bytes.');
    }
    $conn->execute_query(
        'UPDATE user SET security_question = ?, security_answer_hash = ?, auth_version = auth_version + 1
         WHERE user_id = ? AND auth_version = ?',
        [$question, password_hash($answer, PASSWORD_DEFAULT), $user_id, $_SESSION['auth_version'] ?? 0]
    );
    if ($conn->affected_rows !== 1) {
        profile_message('Your account changed. Please sign in again.');
    }
    login_attempt($user['email'], true, 'security');
    $_SESSION['auth_version'] = ($_SESSION['auth_version'] ?? 0) + 1;
    renew_session();
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    profile_message('Account recovery information saved.', true);
}

if ($action === 'password') {
    if ($current === '' || !password_verify($current, $user['password'])) {
        profile_message('The current password is incorrect.');
    }
    $password = field('password');
    if (!valid_new_password($password)) {
        profile_message('Use at least 8 characters and at most 72 bytes.');
    }
    if ($password !== field('confirm_password')) {
        profile_message('The new passwords do not match.');
    }
    if (password_verify($password, $user['password'])) {
        profile_message('Choose a different password from your current one.');
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, 'UPDATE user SET password = ?, auth_version = auth_version + 1 WHERE user_id = ? AND BINARY password = ?');
    mysqli_stmt_bind_param($stmt, 'sis', $hash, $user_id, $user['password']);
    try {
        mysqli_stmt_execute($stmt);
    } catch (mysqli_sql_exception $error) {
        profile_message('Unable to update your password right now. Please try again.');
    }
    if (mysqli_stmt_affected_rows($stmt) !== 1) {
        profile_message('Your password changed. Please try again.');
    }
    $_SESSION['auth_version'] = ($_SESSION['auth_version'] ?? 0) + 1;
    renew_session();
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    profile_message('Password updated. You are still signed in.', true);
}

profile_message('Choose a valid profile action.');
