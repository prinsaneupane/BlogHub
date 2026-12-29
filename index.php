<?php
require_once __DIR__ . '/php/config/session.php';
$next = 'index.php';
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>BlogHub</title>
        <script src="https://cdn.tailwindcss.com"></script>

        <link rel="stylesheet" href="./css/stylesheet.css" />
        <link rel="stylesheet" href="./css/home.css?v=<?= filemtime(__DIR__ . '/css/home.css') ?>" />
    </head>
    <body>
        <?php require __DIR__ . '/php/navbar.php'; ?>

        <?php require __DIR__ . '/php/story/featured.php'; ?>
        <section class="hero" aria-label="Welcome to BlogHub">
            <div class="hero-content">
                <span class="hero-label">A PLACE FOR YOUR BLOG</span>
                <h1>Share Blogs That <span>Move the World</span></h1>
                <p>A home for personal experiences, life lessons, and moments that deserve to be remembered and shared.</p>
                <div class="hero-actions">
                    <a href="add-story.php" class="hero-btn hero-btn-primary">Start Writing</a>
                    <a href="explore.html" class="hero-btn hero-btn-light">Explore Blogs</a>
                </div>
            </div>

            <div class="hero-side">
                <?php if ($featured): ?>
                    <!-- The future public reader must look up this ID with status = 'published'. -->
                    <a class="hero-feature" href="blog.php?id=<?= (int) $featured['story_id'] ?>">
                        <img src="<?= htmlspecialchars($coverPath) ?>" alt="">
                        <div class="feature-copy">
                            <span class="feature-category"><?= htmlspecialchars($featured['category_name']) ?></span>
                            <h2><?= htmlspecialchars($featured['title']) ?></h2>
                            <p><?= htmlspecialchars($excerpt) ?></p>
                        </div>
                        <div class="feature-meta">
                            <span>By <?= htmlspecialchars($featured['full_name']) ?></span>
                            <strong>Read Blog</strong>
                            <span class="hero-arrow" aria-hidden="true">↗</span>
                        </div>
                    </a>
                <?php else: ?>
                    <div class="hero-feature">
                        <img src="<?= htmlspecialchars($coverPath) ?>" alt="">
                        <div class="feature-copy">
                            <h2>No published blogs yet</h2>
                            <p>Be the first to share a blog on BlogHub.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <a class="hero-discover" href="explore.html">
                    <div>
                        <span class="hero-label">DISCOVER SOMETHING NEW</span>
                        <h2>Your next favourite read.</h2>
                        <p>Explore fresh perspectives.</p>
                    </div>
                    <span class="hero-arrow" aria-hidden="true">↗</span>
                </a>
            </div>
        </section>

        <?php
        require_once __DIR__ . '/php/config/db.php';
        $categories = $conn->query("
            SELECT c.category_id, c.category_name, COUNT(s.story_id) AS blog_count
            FROM category c
            LEFT JOIN story s ON s.category_id = c.category_id AND s.status = 'published'
            GROUP BY c.category_id, c.category_name
            ORDER BY c.category_id
        ");
        $icons = [
            'travel' => 'M3 10l18-7-7 18-3-8z M11 13L21 3',
            'life lessons' => 'M9 17c0-4-4-4-4-9a7 7 0 0 1 14 0c0 5-4 5-4 9z M10 21h4',
            'food & culture' => 'M3 3v5a4 4 0 0 0 8 0V3 M7 3v18 M19 3q-5 3-4 11h4z M19 14v7',
            'health' => 'M12 21C-8 8 6-2 12 6c6-8 20 2 0 15z M6 12h3l2-3 2 6 2-3h3',
            'career' => 'M3 7h18v13H3z M9 7V4h6v3 M3 12q9 4 18 0 M12 13v3',
            'motivation' => 'M14 2L4 14h7l-1 8 10-12h-7z',
        ];
        ?>
        <section id="categories" class="categories mb-12" aria-labelledby="category-title">
            <p class="category-label">BROWSE BY TOPIC</p>
            <h2 id="category-title">Blog Categories</h2>
            <div class="category-slider">
                <div class="category-arrows" hidden>
                    <button type="button" aria-label="Previous category" disabled>
                        <svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M13 4l-6 6 6 6" />
                        </svg>
                    </button>
                    <button type="button" aria-label="Next category">
                        <svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M7 4l6 6-6 6" />
                        </svg>
                    </button>
                </div>
                <div class="category-container">
                    <?php foreach ($categories as $category):
                        $name = $category['category_name'];
                        $count = (int) $category['blog_count'];
                        $path = $icons[strtolower(trim($name))] ?? 'M3 4h7l2 3h9v13H3z';
                    ?>
                        <a class="category-card" href="explore.html?category=<?= (int) $category['category_id'] ?>">
                            <span class="category-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="<?= $path ?>" />
                                </svg>
                            </span>
                            <h3><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><?= $count ?> <?= $count === 1 ? 'blog' : 'blogs' ?></p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <script src="./js/categories.js?v=<?= filemtime(__DIR__ . '/js/categories.js') ?>"></script>

        <!-- CTA -->
        <section class="story-cta mx-16">
            <div class="story-cta-content">
                <!-- Left side -->
                <div class="story-cta-text">
                    <h2>Your blog deserves to be read.</h2>
                    <p>
                        Join thousands of writers who share their personal journeys,<br />
                        lessons, and moments on BlogHub. It's free, easy, and<br />
                        powerful.
                    </p>
                </div>

                <!-- Right side -->
                <div class="story-cta-buttons">
                    <a href="add-story.php" class="start-btn"> Start Writing Today </a>
                    <a aria-disabled="true" title="Coming soon" class="read-btn"> Read Blogs First </a>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-main">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <span class="logo-box">B</span>
                        <span>BlogHub</span>
                    </div>

                    <p>
                        A platform where everyday people share personal experiences, life
                        lessons, and blogs that matter.
                    </p>
                </div>

                <div class="footer-links">
                    <h4>EXPLORE</h4>
                    <a aria-disabled="true" title="Coming soon">Featured Blogs</a>
                    <a href="#categories">Categories</a>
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

            <div class="footer-bottom">
                <p>© 2026 BlogHub</p>
                <p>Built with PHP & MySQL</p>
                <p>BCA 4th Semester Project</p>
            </div>
        </footer>
    </body>
</html>
