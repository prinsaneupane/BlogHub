<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/attempts.php';
require_once __DIR__ . '/validation.php';
check_post('login.php');
if (isset($_SESSION['user_id'])) {
    redirect_to('../../index.php');
}
$next = destination(field('next'));
$email = trim(field('email'));
$input_password = field('password');
$_SESSION['error'] = 'Invalid email or password.';

if (valid_email($email) && $input_password !== '') {
    if (!login_attempt($email)) {
        $_SESSION['error'] = 'Too many attempts. Please try again in 15 minutes.';
    } else {
        require_once __DIR__ . '/../config/db.php';
        $stmt = mysqli_prepare(
            $conn,
            'SELECT user_id, full_name, email, profile_image, password, auth_version, role, account_status FROM user WHERE email = ?'
        );
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($user && password_verify($input_password, $user['password'])) {
            login_attempt($email, true);
            if ($user['account_status'] !== 'active') {
                $_SESSION['error'] = 'This account is suspended. Contact the administrator.';
                redirect_to('../../login.php?next=' . urlencode($next));
            }
            renew_session();
            $_SESSION = [
                'user_id' => $user['user_id'],
                'auth_version' => (int)$user['auth_version'],
                'full_name' => $user['full_name'],
                'email' => $user['email'],
                'profile_image' => $user['profile_image'],
                'last_active' => time(),
                'csrf' => bin2hex(random_bytes(32))
            ];
            if ($user["role"] === "admin") redirect_to("../../admin-dashboard.php");
            redirect_to('../../' . $next);
        }
    }
}
redirect_to('../../login.php?next=' . urlencode($next));
