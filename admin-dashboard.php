<?php
require __DIR__ . '/php/admin/guard.php';
require_once __DIR__ . '/php/admin/icons.php';

$pages = [
    'overview' => 'Overview',
    'users' => 'Manage Users',
    'blogs' => 'Manage Blogs',
    'categories' => 'Manage Categories'
];
$icons = [
    'overview' => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
    'users' => 'M12 8a4 4 0 1 1-8 0 4 4 0 1 1 8 0 M2 21a6 6 0 0 1 12 0 M16 4a4 4 0 0 1 0 8 M17 15q5 1 5 6',
    'blogs' => 'M5 3h14v18H5z M9 8h6 M9 12h6 M9 16h4',
    'categories' => 'M3 5h7l2 3h9v12H3z M3 11h18'
];
$page = $_GET['page'] ?? 'overview';
if (!is_string($page) || !isset($pages[$page])) $page = 'overview';
$notice = $_SESSION['admin_notice'] ?? null;
unset($_SESSION['admin_notice']);

function escape_admin($text) {
    return htmlspecialchars($text ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($page === 'overview') {
    $statLinks = [
        'Registered users' => '?page=users',
        'Total blogs' => '?page=blogs',
        'Published' => '?page=blogs&status=published',
        'Drafts' => '?page=blogs&status=draft'
    ];
    $recentBlogs = $conn->query('SELECT s.title, s.status, u.full_name, c.category_name
        FROM story s JOIN user u ON s.user_id = u.user_id
        JOIN category c ON s.category_id = c.category_id
        ORDER BY s.created_at DESC, s.story_id DESC LIMIT 5');
    $recentUsers = $conn->query("SELECT user_id, full_name, profile_image, created_at
        FROM user WHERE role = 'user' ORDER BY created_at DESC, user_id DESC LIMIT 5");
    $stats = $conn->query("SELECT (SELECT COUNT(*) FROM user) AS 'Registered users',
        COUNT(*) AS 'Total blogs', COUNT(IF(status = 'published', 1, NULL)) AS Published,
        COUNT(IF(status = 'draft', 1, NULL)) AS Drafts FROM story")->fetch_assoc();
}
if ($page !== 'users') {
    $categories = $conn->query('SELECT c.category_id, c.category_name, COUNT(s.story_id) AS total
        FROM category c LEFT JOIN story s ON c.category_id = s.category_id
        GROUP BY c.category_id, c.category_name ORDER BY c.category_name')->fetch_all(MYSQLI_ASSOC);
}
$search = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
if ($page === 'users') {
    $status = in_array($_GET['status'] ?? '', ['active', 'suspended'], true) ? $_GET['status'] : '';
    $users = $conn->execute_query("SELECT u.user_id, u.full_name, u.email, u.profile_image,
        u.created_at, u.role, u.account_status,
        (SELECT COUNT(*) FROM story s WHERE s.user_id = u.user_id) AS total
        FROM user u WHERE (INSTR(u.full_name, ?) OR INSTR(u.email, ?))
        AND (? = '' OR u.account_status = ?)
        ORDER BY u.created_at DESC, u.user_id DESC", [$search, $search, $status, $status]);
}
if ($page === 'blogs') {
    $author = filter_input(INPUT_GET, 'author', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 2147483647]
    ]) ?: 0;
    $authorName = $author ? $conn->execute_query('SELECT full_name FROM user WHERE user_id = ?', [$author])
        ->fetch_assoc()['full_name'] ?? 'Unknown user' : '';
    $status = in_array($_GET['status'] ?? '', ['published', 'draft'], true) ? $_GET['status'] : '';
    $category = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: 0;
    $blogs = $conn->execute_query("SELECT s.story_id, s.title, s.status, s.created_at, u.full_name, c.category_name
        FROM story s JOIN user u ON u.user_id = s.user_id JOIN category c ON c.category_id = s.category_id
        WHERE (INSTR(s.title, ?) OR INSTR(u.full_name, ?))
        AND (? = '' OR s.status = ?) AND (? = 0 OR s.category_id = ?)
        AND (? = 0 OR s.user_id = ?)
        ORDER BY s.created_at DESC, s.story_id DESC", [$search, $search, $status, $status, $category, $category, $author, $author]);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pages[$page] ?> | BlogHub Admin</title>
    <link rel="icon" href="images/logo.png">
    <link rel="stylesheet" href="css/stylesheet.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/admin.css">
    <script defer src="js/admin.js"></script>
</head>
<body>
<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="creator-info">
            <a href="index.php"><img src="images/logo.png" width="156" alt="BlogHub"></a>
            <h3><?= escape_admin($_SESSION['full_name']) ?></h3>
            <p><?= escape_admin($_SESSION['email']) ?></p>
        </div>
        <nav class="sidebar-nav" aria-label="Administration">
            <?php foreach ($pages as $key => $label): ?>
                <a href="?page=<?= $key ?>" <?= $page === $key ? 'aria-current="page"' : '' ?>>
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="<?= $icons[$key] ?>"/></svg>
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
            <hr>
            <a href="index.php">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M2 11L12 3l10 8M5 9v12h5v-7h4v7h5V9"/></svg>
                View Website
            </a>
            <form method="post" action="php/auth/logout.php">
                <?php csrf_input(); ?>
                <button>
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M10 4H4v16h6 M10 12h11 M16 7l5 5-5 5"/></svg>
                    Log Out
                </button>
            </form>
        </nav>
    </aside>
    <main class="dashboard-main">
        <header class="dashboard-header">
            <div>
                <p>Admin Dashboard</p>
                <h1><?= $pages[$page] ?></h1>
            </div>
        </header>
        <?php if ($notice): ?>
            <p role="status" class="<?= $notice[1] ? 'error' : 'success' ?>"><?= escape_admin($notice[0]) ?></p>
        <?php endif; ?>

        <?php if ($page === 'overview'): ?>
            <div class="stats-grid">
                <?php foreach ($stats as $label => $count): ?>
                    <a class="stat-card" href="<?= escape_admin($statLinks[$label]) ?>">
                        <p><?= $label ?></p><h2><?= $count ?></h2>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="recent-grid">
                <section class="overview-panel">
                    <header>
                        <h2>Recent Blogs</h2>
                        <a href="?page=blogs" aria-label="View all blogs">View All</a>
                    </header>
                    <?php if (!$recentBlogs->num_rows): ?><p>No blogs yet.</p><?php endif; ?>
                    <?php while ($blog = $recentBlogs->fetch_assoc()): ?>
                        <div class="recent-row">
                            <div>
                                <strong><?= escape_admin($blog['title']) ?></strong>
                                <p><?= escape_admin($blog['full_name']) ?> · <?= escape_admin($blog['category_name']) ?></p>
                            </div>
                            <span class="recent-status <?= escape_admin($blog['status']) ?>"><?= escape_admin(ucfirst($blog['status'])) ?></span>
                        </div>
                    <?php endwhile; ?>
                </section>
                <section class="overview-panel">
                    <header>
                        <h2>Recent Users</h2>
                        <a href="?page=users" aria-label="View all users">View All</a>
                    </header>
                    <?php if (!$recentUsers->num_rows): ?><p>No regular users yet.</p><?php endif; ?>
                    <?php while ($user = $recentUsers->fetch_assoc()): ?>
                        <div class="recent-row">
                            <span class="recent-avatar" aria-hidden="true"><?php avatar($user); ?></span>
                            <div>
                                <strong><?= escape_admin($user['full_name']) ?></strong>
                                <p><?= $user['created_at'] ? date('M j, Y', strtotime($user['created_at'])) : 'Registration date unavailable' ?></p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </section>
            </div>
            <section class="overview-panel">
                <header><h2>Blogs by Category</h2></header>
                <?php if (!$categories): ?>
                    <p>No categories yet.</p>
                <?php else: ?>
                    <?php $maximum = max(1, max(array_column($categories, 'total'))); ?>
                    <?php foreach ($categories as $item): ?>
                        <div class="category-count">
                            <span><?= escape_admin($item['category_name']) ?></span>
                            <div class="bar-track" aria-hidden="true">
                                <div style="width: <?= 100 * $item['total'] / $maximum ?>%"></div>
                            </div>
                            <strong><?= $item['total'] ?></strong>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        <?php else: ?>
            <?php if ($page === 'categories'): ?>
                <button type="button" class="filter-submit-btn add-category" data-action="add">Add Category</button>
            <?php else: ?>
                <?php if (!empty($author)): ?>
                    <p class="author-filter">Blogs by <strong><?= escape_admin($authorName) ?></strong></p>
                <?php endif; ?>
                <form class="story-filters">
                    <input type="hidden" name="page" value="<?= $page ?>">
                    <input type="search" name="q" aria-label="Search <?= $page ?>" value="<?= escape_admin($search) ?>"
                        placeholder="Search by <?= $page === 'users' ? 'name or email' : 'title or author' ?>">
                    <?php if ($page === 'blogs'): ?>
                        <?php if ($author): ?><input type="hidden" name="author" value="<?= $author ?>"><?php endif; ?>
                        <select name="category" aria-label="Category">
                            <option value="">All categories</option>
                            <?php foreach ($categories as $item): ?>
                                <option value="<?= $item['category_id'] ?>" <?= $category == $item['category_id'] ? 'selected' : '' ?>><?= escape_admin($item['category_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select name="status" aria-label="Status">
                            <option value="">All statuses</option>
                            <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published</option>
                            <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                        </select>
                    <?php else: ?>
                        <select name="status" aria-label="Account status">
                            <option value="">All Statuses</option>
                            <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="suspended" <?= $status === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                        </select>
                    <?php endif; ?>
                    <div class="filter-actions">
                        <button class="filter-submit-btn">Search</button>
                        <a class="reset-btn" href="?page=<?= $page ?>">Reset</a>
                    </div>
                </form>
            <?php endif; ?>
            <div class="stories-table-wrapper">
                <table class="stories-table <?= $page ?>-table">
                <?php if ($page === 'users'): ?>
                    <tr><th>Full name</th><th>Email</th><th>Total blogs</th><th>Registered</th><th>Status</th><th>Actions</th></tr>
                    <?php while ($user = $users->fetch_assoc()):
                        $id = (int)$user['user_id'];
                        $name = escape_admin($user['full_name']);
                        $active = $user['account_status'] === 'active';
                        $date = substr($user['created_at'] ?? '', 0, 10) ?: 'Unknown'; ?>
                        <tr>
                            <td data-label="Full name">
                                <div class="user-name"><span class="recent-avatar" aria-hidden="true"><?php avatar($user); ?></span><?= $name ?></div>
                            </td>
                            <td data-label="Email"><?= escape_admin($user['email']) ?></td>
                            <td data-label="Total blogs"><?= $user['total'] ?></td>
                            <td data-label="Registered" class="story-date"><?= $date ?></td>
                            <td data-label="Status"><span class="status-badge <?= $active ? 'active' : 'suspended' ?>"><?= ucfirst($user['account_status']) ?></span></td>
                            <td data-label="Actions">
                                <div class="row-actions" data-id="<?= $id ?>" data-name="<?= $name ?>">
                                    <button type="button" title="View user" aria-label="View user <?= $name ?>"
                                        onclick="document.getElementById('details-<?= $id ?>').showModal()"><?php action_icon('eye'); ?></button>
                                    <a href="?page=blogs&amp;author=<?= $id ?>" title="View user's blogs" aria-label="View blogs by <?= $name ?>"><?php action_icon('file'); ?></a>
                                    <?php if ($user['role'] === 'user'): ?>
                                        <?php if ($active): ?>
                                            <button data-action="suspend" title="Suspend user" aria-label="Suspend <?= $name ?>"><?php action_icon('ban'); ?></button>
                                        <?php else: ?>
                                            <button data-action="activate" title="Activate user" aria-label="Activate <?= $name ?>"><?php action_icon('activate'); ?></button>
                                        <?php endif; ?>
                                        <button data-action="delete_user" class="danger" title="Delete user" aria-label="Delete <?= $name ?>"><?php action_icon('trash'); ?></button>
                                    <?php endif; ?>
                                </div>
                                <dialog id="details-<?= $id ?>" aria-labelledby="name-<?= $id ?>">
                                    <h2 id="name-<?= $id ?>"><?= $name ?></h2>
                                    <p><?= escape_admin($user['email']) ?></p>
                                    <p><?= ucfirst($user['role']) ?> · <?= ucfirst($user['account_status']) ?></p>
                                    <p>Registered <?= $date ?> · Total blogs <?= $user['total'] ?></p>
                                    <form method="dialog" class="dialog-actions">
                                        <a class="filter-submit-btn" href="?page=blogs&amp;author=<?= $id ?>">View blogs</a>
                                        <button class="reset-btn">Close</button>
                                    </form>
                                </dialog>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if (!$users->num_rows): ?><tr><td colspan="6" class="empty-message">No matching users. Try resetting the filters.</td></tr><?php endif; ?>
                <?php elseif ($page === 'blogs'): ?>
                    <tr><th>Title</th><th>Author</th><th>Category</th><th>Status</th><th>Date</th><th>Actions</th></tr>
                    <?php while ($blog = $blogs->fetch_assoc()):
                        $draft = $blog['status'] === 'draft'; ?>
                        <tr>
                            <td data-label="Title"><?= escape_admin($blog['title']) ?></td>
                            <td data-label="Author"><?= escape_admin($blog['full_name']) ?></td>
                            <td data-label="Category"><?= escape_admin($blog['category_name']) ?></td>
                            <td data-label="Status"><span class="status-badge <?= $draft ? 'draft' : 'published' ?>"><?= $draft ? 'Draft' : 'Published' ?></span></td>
                            <td data-label="Date" class="story-date"><?= substr($blog['created_at'] ?? '', 0, 10) ?></td>
                            <td data-label="Actions">
                                <div class="row-actions" data-id="<?= $blog['story_id'] ?>" data-name="<?= escape_admin($blog['title']) ?>">
                                    <a href="blog.php?id=<?= $blog['story_id'] ?><?= $draft ? '&amp;preview=1' : '' ?>"
                                        title="<?= $draft ? 'Preview draft' : 'View blog' ?>" aria-label="View <?= escape_admin($blog['title']) ?>"><?php action_icon('eye'); ?></a>
                                    <?php if (!$draft): ?>
                                        <button data-action="unpublish">Unpublish</button>
                                    <?php endif; ?>
                                    <button data-action="delete" class="danger" title="Delete blog" aria-label="Delete <?= escape_admin($blog['title']) ?>"><?php action_icon('trash'); ?></button>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if (!$blogs->num_rows): ?><tr><td colspan="6" class="empty-message">No blogs found.</td></tr><?php endif; ?>
                <?php else: ?>
                    <tr><th>Category name</th><th>Blogs</th><th>Actions</th></tr>
                    <?php foreach ($categories as $item):
                        $name = escape_admin($item['category_name']);
                        $reason = $item['total'] ? 'Cannot delete a category with published blogs or drafts' : 'Delete category'; ?>
                        <tr>
                            <td data-label="Category name">
                                <span class="category-name"><?php action_icon('folder'); ?><?= $name ?></span>
                            </td>
                            <td data-label="Blogs"><?= $item['total'] ?></td>
                            <td data-label="Actions">
                                <div class="row-actions" data-id="<?= $item['category_id'] ?>" data-name="<?= $name ?>">
                                    <button data-action="rename" title="Edit category" aria-label="Edit <?= $name ?>"><?php action_icon('edit'); ?></button>
                                    <button data-action="remove" class="danger" title="<?= $reason ?>" aria-label="<?= $reason ?>: <?= $name ?>"
                                        <?= $item['total'] ? 'disabled' : '' ?>><?php action_icon('trash'); ?></button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$categories): ?><tr><td colspan="3" class="empty-message">Add your first category above.</td></tr><?php endif; ?>
                <?php endif; ?>
                </table>
            </div>
        <?php endif; ?>
    </main>
</div>
<?php if ($page !== 'overview'): ?>
    <dialog id="admin-dialog" aria-labelledby="action-heading" aria-describedby="action-description">
        <form method="post" action="php/admin/action.php">
            <?php csrf_input(); ?>
            <input type="hidden" name="action">
            <input type="hidden" name="id">
            <input type="hidden" name="confirm_delete" value="yes" disabled>
            <header>
                <span class="action-symbol" aria-hidden="true">
                    <?php foreach (['trash', 'ban', 'activate', 'file', 'folder', 'edit'] as $symbol): ?>
                        <span data-symbol="<?= $symbol ?>" hidden><?php action_icon($symbol); ?></span>
                    <?php endforeach; ?>
                </span>
                <h2 id="action-heading"></h2>
            </header>
            <p id="action-description"><strong></strong> <span></span></p>
            <label hidden>Category name
                <input name="name" required maxlength="100" autocomplete="off" disabled>
            </label>
            <div class="dialog-actions">
                <button type="button" class="reset-btn">Cancel</button>
                <button type="submit" class="filter-submit-btn"></button>
            </div>
        </form>
    </dialog>
<?php endif; ?>
</body>
</html>
