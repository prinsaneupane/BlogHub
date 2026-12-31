<?php
ini_set('display_errors', '0');
ini_set('log_errors', '1');
set_exception_handler(function ($error) {
    error_log('BlogHub ' . get_class($error) . ' code ' . $error->getCode()
        . ' in ' . basename($error->getFile()) . ' line ' . $error->getLine());
    http_response_code(500);
    exit('Something went wrong. Please try again later.');
});

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.gc_maxlifetime', '1800');
session_name('BLOGHUBSID');
session_set_cookie_params([
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);
if (!session_start()) {
    throw new RuntimeException();
}

// Forget private data after 30 minutes without activity.
if (isset($_SESSION['user_id']) && time() - ($_SESSION['last_active'] ?? 0) >= 1800) {
    $_SESSION = [];
    renew_session();
}
// Password resets revoke older sessions on their next request.
if (isset($_SESSION['user_id'])) {
    require_once __DIR__ . '/db.php';
    $version = $conn->execute_query(
        "SELECT auth_version, role FROM user WHERE user_id = ? AND account_status = 'active'",
        [$_SESSION['user_id']]
    )->fetch_row();
    $_SESSION["role"] = $version[1] ?? "user";
    if (!$version || (int)$version[0] !== ($_SESSION['auth_version'] ?? 0)) {
        $_SESSION = [];
        renew_session();
    }
}
$_SESSION['last_active'] = time();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function renew_session() {
    if (!session_regenerate_id(true)) {
        throw new RuntimeException();
    }
}

function redirect_to($page) {
    header('Location: ' . $page, true, 303);
    exit;
}

function destination($page) {
    $allowed = ['index.php', 'creator-dashboard.php', 'add-story.php', 'profile.php'];
    if (in_array($page, $allowed, true)) {
        return $page;
    }
    if (is_string($page) && preg_match('/^edit-story\.php\?id=[1-9][0-9]{0,9}$/D', $page)) {
        return $page;
    }
    return 'index.php';
}

function require_login($page, $prefix = '') {
    if (!isset($_SESSION['user_id'])) {
        redirect_to($prefix . 'login.php?next=' . urlencode(destination($page)));
    }
}

function field($name) {
    return is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
}

function csrf_input() {
    echo '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function check_post($retryForm = null) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Please submit the form.');
    }
    if (!hash_equals($_SESSION['csrf'], field('csrf'))) {
        // Reject stale submissions and show a fresh form without replaying credentials.
        if (in_array($retryForm, ['login.php', 'register.php'], true)) {
            $_SESSION['error'] = 'This form has expired. Please enter your details again.';
            redirect_to('../../' . $retryForm . '?next=' . urlencode(destination(field('next'))));
        }
        http_response_code(403);
        exit('Invalid or expired form. Please refresh the page and try again.');
    }
}

function account_initial($account = null) {
    return htmlspecialchars(mb_strtoupper(mb_substr(($account ?? $_SESSION)['full_name'], 0, 1)));
}

// Only use locally generated photo paths belonging to this account.
function account_photo($account = null) {
    $path = ($account ?? $_SESSION)['profile_image'] ?? '';
    $pattern = '~^images/profiles/' . (int)($account ?? $_SESSION)['user_id'] . '-[a-f0-9]{32}\.(jpg|png)$~D';
    if (preg_match($pattern, $path) && is_file(__DIR__ . '/../../' . $path)) {
        return $path;
    }
    return '';
}

function avatar($account = null) {
    $photo = account_photo($account);
    if ($photo) {
        echo '<img class="account-photo" src="' . htmlspecialchars($photo) . '" alt="">';
    } else {
        echo account_initial($account);
    }
}
