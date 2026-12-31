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
        <title>Register - BlogHub</title>

        <script src="https://cdn.tailwindcss.com"></script>

        <link rel="stylesheet" href="css/stylesheet.css" />
        <link rel="stylesheet" href="css/register.css" />
        <link rel="stylesheet" href="css/auth.css">
        <script src="js/password.js?v=2" defer></script>
    </head>
    <body>
        <?php require __DIR__ . '/php/navbar.php'; ?>

        <!-- Register Section -->
        <main class="register-page">
            <div class="register-container">
                <div class="register-heading">
                    <h1>Start your journey</h1>

                    <p>Join BlogHub and share blogs that matter to the world.</p>
                </div>

                <div class="register-box">
                    <?php if ($error): ?>
                        <p role="alert" class="form-error"><?= htmlspecialchars($error) ?></p>
                    <?php endif; ?>
                    <form action="php/auth/register.php" method="POST">
                        <?php csrf_input(); ?>
                        <input type="hidden" name="next" value="<?= htmlspecialchars($next) ?>">
                        <div class="form-group">
                            <label for="name"> Full Name <span>*</span> </label>

                            <input
                                type="text"
                                id="name"
                                autocomplete="name"
                                name="name" maxlength="100"
                                placeholder="Your full name"
                                required
                            />
                        </div>

                        <div class="form-group">
                            <label for="email"> Email Address <span>*</span> </label>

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
                            <label for="password"> Password <span>*</span> </label>

                            <input
                                type="password"
                                id="password"
                                autocomplete="new-password"
                                name="password" minlength="8"
                                placeholder="Choose a strong password"
                                required
                            />
                        </div>

                        <div class="form-group">
                            <label for="confirm-password">
                                Confirm Password <span>*</span>
                            </label>

                            <input
                                type="password"
                                id="confirm-password"
                                autocomplete="new-password"
                                name="confirm_password"
                                placeholder="Confirm your password"
                                required
                            />
                        </div>

                        <?php
                            $answerField = 'registration_recovery_answer';
                            require __DIR__ . '/php/auth/question-fields.php';
                        ?>

                        <button type="submit" class="register-submit">
                            Create My Account
                        </button>
                    </form>

                    <div class="register-divider"></div>

                    <p class="login-text">
                        Already have an account?
                        <a href="login.php?next=<?= urlencode($next) ?>">Log in here</a>
                    </p>
                </div>
            </div>
        </main>
        <script src="js/validation.js"></script>
    </body>
</html>
