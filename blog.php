<?php
require_once __DIR__ . '/php/config/session.php';
require_once __DIR__ . '/php/story/public.php';
$next = 'index.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 2147483647]
]);
$preview = isset($_GET['preview']);
if ($preview) {
    require __DIR__ . '/php/admin/guard.php';
}
$source = $preview ? BLOG_JOINS . " WHERE s.status = 'draft'" : PUBLISHED_BLOGS;
$blog = $id ? $conn->execute_query('SELECT ' . BLOG_FIELDS . $source .
    ' AND s.story_id = ?', [$id])->fetch_assoc() : null;
if (!$blog) {
    http_response_code(404);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="images/logo.png">
    <title><?= htmlspecialchars($blog['title'] ?? 'Blog not found') ?> | BlogHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/stylesheet.css">
    <link rel="stylesheet" href="css/story-content.css">
    <link rel="stylesheet" href="css/blogs.css">
</head>
<body class="journal">
<?php require __DIR__ . '/php/navbar.php'; ?>
<main>
    <article class="reader">
        <header class="journal-header">
            <div class="site-width">
                <?php if ($preview): ?>
                    <a class="back-link" href="admin-dashboard.php?page=blogs">← Manage Blogs</a>
                    <p>Private draft preview</p>
                <?php else: ?>
                <a class="back-link" href="explore.php">← Back to Explore</a>
                <?php endif; ?>
                <?php if ($blog): ?>
                    <div class="blog-meta">
                        <a href="explore.php?category=<?= (int) $blog['category_id'] ?>"><?= htmlspecialchars($blog['category_name']) ?></a>
                        <?= blog_date($blog) ?>
                    </div>
                    <h1><?= htmlspecialchars($blog['title']) ?></h1>
                    <div class="blog-byline">
                        <span class="blog-avatar"><?php avatar($blog); ?></span>
                        <?= htmlspecialchars($blog['full_name']) ?>
                    </div>
                <?php else: ?>
                    <h1>Blog not found</h1>
                    <p>This blog is unavailable. Explore other blogs from our community.</p>
                <?php endif; ?>
            </div>
        </header>
        <?php if ($blog): ?>
            <div class="site-width">
                <img class="blog-photo" src="<?= htmlspecialchars(blog_cover($blog)) ?>" alt="">
                <div class="story-content"><?= story_html($blog['content']) ?></div>
            </div>
        <?php endif; ?>
    </article>
</main>
<?php require __DIR__ . '/php/footer.php'; ?>
</body>
</html>
