<?php
require_once __DIR__ . '/php/config/session.php';
require_once __DIR__ . '/php/story/public.php';
$next = 'index.php';
$categories = $conn->execute_query('SELECT category_id, category_name FROM category ORDER BY category_name')
    ->fetch_all(MYSQLI_ASSOC);
$category = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);
if (!$category || $category < 1 || !in_array($category, array_column($categories, 'category_id'))) {
    $category = 0;
}
$search = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']), 0, 255) : '';
$filtered = $category || $search !== '';

$where = PUBLISHED_BLOGS;
$params = [];
if ($category) {
    $where .= ' AND s.category_id = ?';
    $params[] = $category;
}
if ($search !== '') {
    $where .= ' AND (LOCATE(?, s.title) > 0 OR LOCATE(?, u.full_name) > 0)';
    $params[] = $search;
    $params[] = $search;
}
$total = (int) $conn->execute_query('SELECT COUNT(*)' . $where, $params)->fetch_row()[0];
$perPage = 7;
$pages = max(1, (int) ceil($total / $perPage));
$page = min($pages, max(1, (int) filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT)));
$blogs = $conn->execute_query(
    'SELECT ' . BLOG_FIELDS . $where .
        " ORDER BY s.created_at DESC, s.story_id DESC LIMIT ? OFFSET ?",
    [...$params, $perPage, ($page - 1) * $perPage]
)->fetch_all(MYSQLI_ASSOC);

function explore_url($search, $category, $page = 1)
{
    $query = http_build_query([
        'q' => $search === '' ? null : $search,
        'category' => $category ?: null,
        'page' => $page > 1 ? $page : null
    ]);
    return 'explore.php' . ($query ? '?' . htmlspecialchars($query) : '');
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="images/logo.png">
    <title>Explore Blogs | BlogHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/stylesheet.css">
    <link rel="stylesheet" href="css/blogs.css">
</head>

<body class="journal">
    <?php require __DIR__ . '/php/navbar.php'; ?>
    <main>
        <header class="journal-header">
            <div class="site-width">
                <div class="explore-heading">
                    <div>
                        <h1>Explore Blogs</h1>
                        <p>Discover personal experiences, life lessons and ideas from our community.</p>
                    </div>
                    <form class="blog-search" action="explore.php" method="get" role="search">
                        <?php if ($category): ?><input type="hidden" name="category" value="<?= $category ?>"><?php endif; ?>
                        <input type="search" name="q" aria-label="Search by title or author" placeholder="Search by title or author" maxlength="255" value="<?= htmlspecialchars($search) ?>">
                        <button aria-label="Search" type="submit">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="10" cy="10" r="7" />
                                <path d="M15 15l6 6" />
                            </svg>
                        </button>
                    </form>
                </div>
                <div class="filter-row">
                    <nav class="blog-filters" aria-label="Filter by category">
                        <?php foreach (array_merge([['category_id' => 0, 'category_name' => 'All Blogs']], $categories) as $item):
                            $id = (int) $item['category_id']; ?>
                            <a href="<?= explore_url($search, $id) ?>" <?= $category === $id ? 'aria-current="true"' : '' ?>><?= htmlspecialchars($item['category_name']) ?></a>
                        <?php endforeach; ?>
                    </nav>
                    <div class="blog-count">
                        <?= $total ?> <?= $total === 1 ? 'blog' : 'blogs' ?>
                        <?php if ($filtered): ?><a href="explore.php">Reset Filters</a><?php endif; ?>
                    </div>
                </div>
            </div>
        </header>
        <div class="site-width results">
            <?php if (!$blogs): ?>
                <p class="blog-empty"><?= $filtered ? 'No blogs match these filters. Try a different title, author or category.' : 'No blogs have been published yet.' ?></p>
            <?php endif; ?>
            <?php
            // Promote the first result without changing page boundaries.
            if ($blogs && $page === 1 && !$filtered) {
                $blog = array_shift($blogs);
                $isFeatured = true;
                require __DIR__ . '/php/story/card.php';
            }
            ?>
            <?php if ($blogs): ?>
                <div class="blog-grid">
                    <?php
                    $isFeatured = false;
                    foreach ($blogs as $blog) {
                        require __DIR__ . '/php/story/card.php';
                    }
                    ?>
                </div>
            <?php endif; ?>
            <?php if ($pages > 1): ?>
                <nav class="blog-pages flex justify-end" aria-label="Blog pages">
                    <a aria-label="Previous page" <?php if ($page > 1): ?>href="<?= explore_url($search, $category, $page - 1) ?>"<?php else: ?>aria-disabled="true"<?php endif; ?>>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M15 6l-6 6 6 6" />
                        </svg>
                    </a>
                    <?php for ($number = max(1, $page - 2); $number <= min($pages, $page + 2); $number++): ?>
                        <a href="<?= explore_url($search, $category, $number) ?>" <?= $number === $page ? 'aria-current="page"' : '' ?>><?= $number ?></a>
                    <?php endfor; ?>
                    <a aria-label="Next page" <?php if ($page < $pages): ?>href="<?= explore_url($search, $category, $page + 1) ?>"<?php else: ?>aria-disabled="true"<?php endif; ?>>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M9 6l6 6-6 6" />
                        </svg>
                    </a>
                </nav>
            <?php endif; ?>
        </div>
    </main>
    <?php require __DIR__ . '/php/footer.php'; ?>
</body>

</html>