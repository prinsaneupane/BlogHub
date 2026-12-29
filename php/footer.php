<!-- Footer -->
<footer class="footer">
    <div class="footer-main site-width">
        <div class="footer-brand">
            <a href="index.php" class="logo footer-logo">
                <img src="images/logo.png" alt="BlogHub" width="2048" height="682">
            </a>

            <p>
                A platform where everyday people share personal experiences, life
                lessons, and blogs that matter.
            </p>
        </div>

        <div class="footer-links">
            <h4>EXPLORE</h4>
            <a href="explore.php">Explore Blogs</a>
            <a href="index.php#categories">Categories</a>
        </div>

        <div class="footer-links">
            <h4>QUICK LINKS</h4>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="creator-dashboard.php">Creator Dashboard</a>
                <a href="add-story.php">Write a Blog</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="footer-bottom site-width">
        <p>© 2026 BlogHub</p>
        <p>Built with PHP & MySQL</p>
        <p>BCA 4th Semester Project</p>
    </div>
</footer>
