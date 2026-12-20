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
    <link rel="stylesheet" href="./css/home.css" />
  </head>
  <body>
    <?php require __DIR__ . '/php/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
      <div class="hero-content">
        <span class="hero-label"> ✦ A PLACE FOR YOUR STORY </span>

        <h1>
          Share Stories That
          <span>Move the World</span>
        </h1>

        <p>
          A home for personal experiences, life lessons, and moments that
          deserve to be remembered and shared.
        </p>

        <div class="hero-actions">
          <a aria-disabled="true" title="Coming soon" class="hero-btn hero-btn-light">
            Explore Stories
          </a>

          <a href="add-story.php" class="hero-btn hero-btn-primary">
            Start Writing
          </a>
        </div>
      </div>
    </section>

    <!-- Categories -->

    <section id="categories" class="categories mb-12">
      <p class="category-label">✦ BROWSE BY TOPIC</p>

      <h2>Story Categories</h2>

      <div class="category-container">
        <a aria-disabled="true" title="Coming soon" class="category-card">
          <div class="category-icon">✈️</div>
          <h3>Travel</h3>
          <p>248 stories</p>
        </a>

        <a aria-disabled="true" title="Coming soon" class="category-card">
          <div class="category-icon">💡</div>
          <h3>Life Lessons</h3>
          <p>412 stories</p>
        </a>

        <a aria-disabled="true" title="Coming soon" class="category-card">
          <div class="category-icon">🍜</div>
          <h3>Food &amp; Culture</h3>
          <p>186 stories</p>
        </a>

        <a aria-disabled="true" title="Coming soon" class="category-card">
          <div class="category-icon">🌿</div>
          <h3>Health</h3>
          <p>203 stories</p>
        </a>

        <a aria-disabled="true" title="Coming soon" class="category-card">
          <div class="category-icon">💼</div>
          <h3>Career</h3>
          <p>159 stories</p>
        </a>

        <a aria-disabled="true" title="Coming soon" class="category-card">
          <div class="category-icon">🔥</div>
          <h3>Motivation</h3>
          <p>334 stories</p>
        </a>
      </div>
    </section>

    <!-- CTA -->

    <section class="story-cta mx-16">
      <div class="story-cta-content">
        <!-- Left side -->
        <div class="story-cta-text">
          <h2>Your story deserves to be heard.</h2>
          <p>
            Join thousands of writers who share their personal journeys,<br />
            lessons, and moments on BlogHub. It's free, easy, and<br />
            powerful.
          </p>
        </div>

        <!-- Right side -->
        <div class="story-cta-buttons">
          <a href="add-story.php" class="start-btn"> Start Writing Today </a>
          <a aria-disabled="true" title="Coming soon" class="read-btn"> Read Stories First </a>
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
            lessons, and stories that matter.
          </p>
        </div>

        <div class="footer-links">
          <h4>EXPLORE</h4>
          <a aria-disabled="true" title="Coming soon">Featured Stories</a>
          <a href="#categories">Categories</a>
        </div>

        <div class="footer-links">
          <h4>QUICK LINKS</h4>
          <?php if (isset($_SESSION['user_id'])): ?>
          <a href="creator-dashboard.php">Creator Dashboard</a>
          <a href="add-story.php">Write a Story</a>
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
