<?php
require_once __DIR__ . '/php/config/session.php';
require_login('profile.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_post();
}
require_once __DIR__ . '/php/config/db.php';

$user_id = $_SESSION['user_id'];
$stmt = mysqli_prepare(
    $conn,
    'SELECT full_name, email, profile_image, created_at, security_question FROM user WHERE user_id = ?'
);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$user) {
    $_SESSION = [];
    redirect_to('login.php');
}
$_SESSION['full_name'] = $user['full_name'];
$_SESSION['email'] = $user['email'];
$_SESSION['profile_image'] = $user['profile_image'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/php/update-profile.php';
}
$configured = !empty($user['security_question']);
$notice = $_SESSION['profile_notice'] ?? null;
unset($_SESSION['profile_notice']);
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" href="images/logo.png">
        <title>My Profile · BlogHub</title>
        <link rel="stylesheet" href="css/stylesheet.css">
        <link rel="stylesheet" href="css/dashboard.css">
        <link rel="stylesheet" href="css/profile.css?v=4">
        <script src="js/profile.js?v=3" defer></script>
        <link rel="stylesheet" href="css/auth.css">
        <script src="js/password.js?v=3" defer></script>
    </head>
    <body>
        <div class="dashboard-layout">
            <?php require __DIR__ . '/php/sidebar.php'; ?>
            <main class="dashboard-main">
                <header class="dashboard-header">
                    <div>
                        <h1>My Profile</h1>
                        <p>Manage your personal information and account settings.</p>
                    </div>
                </header>
                <?php if ($notice): ?>
                    <p role="alert" class="notice <?= $notice['success'] ? 'success' : 'error' ?>"><?= htmlspecialchars($notice['message']) ?></p>
                <?php endif; ?>

                <section class="profile-card">
                    <h2>Profile Picture</h2>
                    <form method="post" enctype="multipart/form-data" class="photo-form">
                        <?php csrf_input(); ?>
                        <div class="avatar" id="photo-preview"><?php avatar(); ?></div>
                        <div>
                            <p>JPG, JPEG or PNG · Up to 2 MB</p>
                            <div class="photo-actions">
                                <label class="choose-photo">Upload Photo
                                    <input type="file" name="photo" accept="image/jpeg,image/png">
                                </label>
                                <button class="add-story-btn" name="action" value="upload" hidden>Save Photo</button>
                                <?php if (account_photo()): ?>
                                    <button class="remove" name="action" value="remove">Remove Photo</button>
                                <?php endif; ?>
                            </div>
                            <small role="status" id="photo-message"></small>
                            <noscript><button name="action" value="upload">Save Photo</button></noscript>
                        </div>
                    </form>
                </section>

                <section class="profile-card">
                    <h2>Personal Information</h2>
                    <form method="post">
                        <?php csrf_input(); ?>
                        <input type="hidden" name="action" value="info">
                        <div class="fields">
                            <label>Full Name
                                <input name="name" autocomplete="name" maxlength="100" required value="<?= htmlspecialchars($user['full_name']) ?>">
                            </label>
                            <label>Email Address
                                <input type="email" name="email" autocomplete="email" maxlength="150" required value="<?= htmlspecialchars($user['email']) ?>">
                            </label>
                        </div>
                        <div>
                            <label for="email-current">Current Password <small>Only required to change your email</small></label>
                            <input id="email-current" type="password" name="current" autocomplete="current-password">
                        </div>
                        <div class="card-actions">
                            <p>Member Since <strong><?= date('F j, Y', strtotime($user['created_at'])) ?></strong></p>
                            <button class="add-story-btn">Save Changes</button>
                        </div>
                    </form>
                </section>

                <section class="profile-card">
                    <h2>Password</h2>
                    <details class="security-editor" <?= ($notice['editor'] ?? '') === 'password' ? 'open' : '' ?>>
                        <summary>
                            <span class="secret-mask" aria-hidden="true">••••••••</span>
                            <span class="add-story-btn">Change Password</span>
                        </summary>
                        <p>Use at least 8 characters and at most 72 bytes. Choose a different password from your current one.</p>
                        <form method="post" id="password-form" autocomplete="off">
                            <?php csrf_input(); ?>
                            <input type="hidden" name="action" value="password">
                            <div>
                                <label for="change-current">Current Password</label>
                                <input id="change-current" data-private-field type="password" name="current" autocomplete="current-password" required>
                            </div>
                            <div class="fields">
                                <div>
                                    <label for="change-new">New Password</label>
                                    <input id="change-new" data-private-field type="password" name="password" autocomplete="new-password" minlength="8" required>
                                </div>
                                <div>
                                    <label for="change-confirm">Confirm New Password</label>
                                    <input id="change-confirm" data-private-field type="password" name="confirm_password" autocomplete="new-password" minlength="8" required>
                                </div>
                            </div>
                            <div class="card-actions">
                                <button type="submit" class="add-story-btn">Save Changes</button>
                                <a class="cancel-edit" href="profile.php">Cancel</a>
                            </div>
                        </form>
                    </details>
                </section>
                <section class="profile-card">
                    <h2>Account Recovery</h2>
                    <details class="security-editor" <?= ($notice['editor'] ?? '') === 'security' ? 'open' : '' ?>>
                        <summary>
                            <span class="recovery-info">
                                <span class="recovery-status <?= $configured ? 'configured' : '' ?>">
                                    <?= $configured ? 'Configured' : 'Not Configured' ?>
                                </span>
                                <?php if ($configured): ?>
                                    <span><?= htmlspecialchars($user['security_question']) ?></span>
                                    <span>Security Answer <span class="secret-mask" aria-hidden="true">••••••••</span></span>
                                <?php endif; ?>
                            </span>
                            <span class="add-story-btn"><?= $configured ? 'Change Recovery Details' : 'Set Up Account Recovery' ?></span>
                        </summary>
                        <p>Saving will sign you out on other devices.</p>
                        <form method="post" id="recovery-form" autocomplete="off">
                            <?php csrf_input(); ?>
                            <input type="hidden" name="action" value="security">
                            <?php
                                $answerField = 'profile_recovery_answer';
                                require __DIR__ . '/php/auth/question-fields.php';
                            ?>
                            <label for="security-current">Current Password</label>
                            <input id="security-current" data-private-field type="password" name="current" autocomplete="current-password" required>
                            <div class="card-actions">
                                <button type="submit" class="add-story-btn">Save Changes</button>
                                <a class="cancel-edit" href="profile.php">Cancel</a>
                            </div>
                        </form>
                    </details>
                </section>
            </main>
        </div>
    </body>
</html>
