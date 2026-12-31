<?php $currentPage = basename($_SERVER['SCRIPT_NAME']); ?>
<header class="site-header">
    <nav class="navbar site-width">
        <a href="index.php" class="logo">
            <img src="images/logo.png" alt="BlogHub" width="2048" height="682">
        </a>
        <div class="nav-links hidden md:flex items-center gap-8">
            <a href="index.php" <?= $currentPage === 'index.php' ? 'class="active" aria-current="page"' : '' ?>> Home </a>
            <a href="explore.php" <?= $currentPage === 'explore.php' ? 'class="active" aria-current="page"' : '' ?>>
                Explore </a>
        </div>
        <div class="nav-actions flex items-center gap-3">
            <?php if (isset($_SESSION['user_id'])): ?>

                <a href="add-story.php" class="register-btn">Write a Blog</a>
                <details class="account">
                    <summary class="logo-box" aria-label="Account" title="<?= htmlspecialchars($_SESSION['full_name']) ?>">
                        <?php avatar(); ?>
                    </summary>
                    <div>
                        <?php if ($_SESSION["role"] === "admin"): ?>
                            <a href="admin-dashboard.php">Admin Dashboard</a>
                        <?php endif; ?>
                        <a href="creator-dashboard.php">Creator Dashboard</a>
                        <a href="profile.php">My Profile</a>
                        <form method="post" action="php/auth/logout.php">
                            <?php csrf_input(); ?>
                            <button type="submit">Log Out</button>
                        </form>
                    </div>
                </details>
            <?php else: ?>
                <a href="login.php?next=<?= urlencode($next) ?>" class="login-btn"> Login </a>
                <a href="register.php?next=<?= urlencode($next) ?>" class="register-btn"> Register </a>
            <?php endif; ?>
        </div>
    </nav>
</header>