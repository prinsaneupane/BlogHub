<?php
require_once __DIR__ . '/php/config/session.php';
if (isset($_SESSION['user_id'])) {
    redirect_to('index.php');
}
$next = destination($_GET['next'] ?? '');
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" href="images/logo.png">
        <title>Login - BlogHub</title>

        <script src="https://cdn.tailwindcss.com"></script>

        <link rel="stylesheet" href="css/stylesheet.css" />
        <link rel="stylesheet" href="css/login.css" />
        <link rel="stylesheet" href="css/auth.css">
        <script src="js/password.js" defer></script>
    </head>
    <body>
        <?php require __DIR__ . '/php/navbar.php'; ?>

        <!-- Login Page -->
        <main class="login-page">
            <div class="login-container">
                <div class="login-box">
                    <div class="login-heading">
                        <span class="login-label"> ✦ WELCOME BACK </span>

                        <h1>Login to BlogHub</h1>

                        <p>
                            Continue reading, sharing and discovering blogs that matter.
                        </p>
                    </div>
                    <?php if (!empty($_SESSION['registered'])): ?>
                        <p class="success-message">Registration successful. Please log in.</p>
                        <?php unset($_SESSION['registered']); ?>
                    <?php endif; ?>
                    <?php if (!empty($_SESSION['password_reset'])): ?>
                        <p class="success-message" role="status">Password reset successfully. Sign in with your new password.</p>
                        <?php unset($_SESSION['password_reset']); ?>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <p role="alert" class="form-error"><?= htmlspecialchars($error) ?></p>
                    <?php endif; ?>
                    <form action="php/auth/login.php" method="POST">
                        <?php csrf_input(); ?>
                        <input type="hidden" name="next" value="<?= htmlspecialchars($next) ?>">
                        <div class="form-group">
                            <label for="email"> Email Address </label>

                            <input
                                type="email"
                                id="email"
                                autocomplete="username"
                                name="email" maxlength="150"
                                placeholder="you@example.com"
                                required
                            />
                        </div>

                        <div class="form-group">
                            <label for="password"> Password </label>

                            <input
                                type="password"
                                id="password"
                                autocomplete="current-password"
                                name="password"
                                placeholder="Enter your password"
                                required
                            />
                        </div>

                        <div class="login-options">
                            <a href="forgot-password.php">Forgot password?</a>
                        </div>

                        <button type="submit" class="login-submit">Login</button>
                    </form>

                    <p class="register-text">
                        Don't have an account?

                        <a href="register.php?next=<?= urlencode($next) ?>"> Register </a>
                    </p>
                </div>
            </div>
        </main>
    </body>
</html>
