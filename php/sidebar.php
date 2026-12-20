<?php
if (!isset($_SESSION["user_id"])) {
    http_response_code(403);
    exit;
}
$current = basename($_SERVER['SCRIPT_NAME']);
if ($current === 'edit-story.php') {
    $current = 'creator-dashboard.php';
}
?>
<aside class="sidebar">
    <div class="creator-info">
        <div class="avatar"><?php avatar(); ?></div>
        <h3><?= htmlspecialchars($_SESSION['full_name']) ?></h3>
        <p><?= htmlspecialchars($_SESSION['email']) ?></p>
    </div>
    <nav class="sidebar-nav" aria-label="Creator navigation">
        <a href="creator-dashboard.php" <?= $current === 'creator-dashboard.php' ? 'aria-current="page"' : '' ?>>
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 3h14v18H5z M9 8h6 M9 12h6 M9 16h4"/></svg>
            My Stories
        </a>
        <a href="add-story.php" <?= $current === 'add-story.php' ? 'aria-current="page"' : '' ?>>
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 20l1-5L17 3l4 4L9 19z M14 6l4 4"/></svg>
            Add Story
        </a>
        <a href="profile.php" <?= $current === 'profile.php' ? 'aria-current="page"' : '' ?>>
            <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 7 0 0 1 16 0"/></svg>
            My Profile
        </a>
        <hr>
        <a href="index.php">
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M2 11L12 3l10 8M5 9v12h5v-7h4v7h5V9"/></svg>
            Home
        </a>
        <a aria-disabled="true" title="Coming soon">
            <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M16 8l-2 6-6 2 2-6z"/></svg>
            Explore Stories
        </a>
        <form method="post" action="php/auth/logout.php">
            <?php csrf_input(); ?>
            <button type="submit">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M10 4H4v16h6 M10 12h11 M16 7l5 5-5 5"/></svg>
                Log Out
            </button>
        </form>
    </nav>
</aside>
