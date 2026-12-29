<header class="site-header">
    <nav class="navbar flex items-center justify-between px-6 md:px-12 lg:px-16">
        <a href="index.php" class="logo flex items-center gap-3">
            <span class="logo-box"> B </span>
            <span class="logo-text"> BlogHub </span>
        </a>
        <div class="nav-links hidden md:flex items-center gap-10">
            <a href="index.php" class="active"> Home </a>
            <a aria-disabled="true" title="Coming soon"> Explore </a>
        </div>
        <div class="nav-actions flex items-center gap-3">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="add-story.php" class="register-btn">Write a Blog</a>
                <details class="account">
                    <summary class="logo-box" aria-label="Account" title="<?= htmlspecialchars($_SESSION['full_name']) ?>"><?php avatar(); ?></summary>
                    <div>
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
