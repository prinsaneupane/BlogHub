<?php
require_once __DIR__ . '/php/config/session.php';
require __DIR__ . '/php/auth/recovery.php';
$error = $_SESSION['recovery_error'] ?? '';
unset($_SESSION['recovery_error']);
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" href="images/logo.png">
        <title>Forgot Password · BlogHub</title>
        <link rel="stylesheet" href="css/stylesheet.css">
        <link rel="stylesheet" href="css/login.css">
        <link rel="stylesheet" href="css/auth.css">
        <script src="js/password.js?v=2" defer></script>
    </head>
    <body>
        <main class="login-page recovery-page">
            <div class="login-container">
                <div class="login-box">
                    <div class="login-heading">
                        <a class="login-label" href="index.php">BlogHub</a>
                        <h1><?= $step === 'reset' ? 'Reset password' : 'Forgot password?' ?></h1>
                        <?php if ($step === 'email'): ?>
                            <p>Enter the email you use to sign in. Recovery requires a security question set up in advance.</p>
                        <?php elseif ($step === 'answer'): ?>
                            <p>Answer your security question to continue.</p>
                        <?php else: ?>
                            <p>Use at least 8 characters and at most 72 bytes. Other sessions will be signed out.</p>
                        <?php endif; ?>
                    </div>
                    <?php if ($error): ?>
                        <p class="form-error" role="alert"><?= htmlspecialchars($error) ?></p>
                    <?php endif; ?>
                    <form method="post" action="forgot-password.php">
                        <?php csrf_input(); ?>
                        <input type="hidden" name="action" value="<?= htmlspecialchars($step) ?>">
                        <?php if ($step === 'email'): ?>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input id="email" type="email" name="email" autocomplete="username" maxlength="150" required>
                            </div>
                            <button class="login-submit" type="submit">Continue</button>
                        <?php elseif ($step === 'answer'): ?>
                            <div class="form-group">
                                <label for="verification_recovery_answer"><?= htmlspecialchars($recovery['question']) ?></label>
                                <input id="verification_recovery_answer" name="verification_recovery_answer"
                                    type="password" data-recovery-secret autocomplete="off"
                                    placeholder="Enter your security answer" maxlength="72" required>
                            </div>
                            <button class="login-submit" type="submit">Verify Answer</button>
                        <?php else: ?>
                            <div class="form-group">
                                <label for="new-password">New Password</label>
                                <input id="new-password" type="password" name="password" autocomplete="new-password" minlength="8" required>
                            </div>
                            <div class="form-group">
                                <label for="confirm-password">Confirm New Password</label>
                                <input id="confirm-password" type="password" name="confirm_password" autocomplete="new-password" minlength="8" required>
                            </div>
                            <button class="login-submit" type="submit">Reset Password</button>
                        <?php endif; ?>
                    </form>
                    <?php if ($step !== 'email'): ?>
                        <form method="post" action="forgot-password.php" class="register-text">
                            <?php csrf_input(); ?>
                            <button type="submit" name="action" value="restart">Start again</button>
                        </form>
                    <?php endif; ?>
                    <p class="register-text"><a href="login.php">Back to login</a></p>
                </div>
            </div>
        </main>
    </body>
</html>
