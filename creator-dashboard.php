<?php
require_once __DIR__ . '/php/config/session.php';
require_login('creator-dashboard.php');
require_once "php/config/db.php";

$user_id = $_SESSION["user_id"];

/* TOTAL STORIES */

$count_sql = "SELECT COUNT(*) AS total_stories
              FROM story
              WHERE user_id = ?";

$count_stmt = mysqli_prepare($conn, $count_sql);
mysqli_stmt_bind_param($count_stmt, "i", $user_id);
mysqli_stmt_execute($count_stmt);

$count_result = mysqli_stmt_get_result($count_stmt);
$count_row = mysqli_fetch_assoc($count_result);

$total_stories = $count_row["total_stories"];

/* FETCH CATEGORIES FOR FILTER */

$categories_sql = "SELECT category_id, category_name
                   FROM category
                   ORDER BY category_name ASC";
$categories_stmt = mysqli_prepare($conn, $categories_sql);
mysqli_stmt_execute($categories_stmt);
$categories = mysqli_fetch_all(mysqli_stmt_get_result($categories_stmt), MYSQLI_ASSOC);

/* FETCH USER STORIES */

$search = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$status = $_GET['status'] ?? '';
if (!in_array($status, ['published', 'draft'], true)) {
    $status = '';
}
$category_id = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 2147483647]
]);
if (!$category_id) {
    $category_id = 0;
}

$search_like = '%' . $search . '%';

$stories_sql = "SELECT s.story_id, s.title, s.status, s.created_at, c.category_name
                FROM story s
                LEFT JOIN category c ON s.category_id = c.category_id
                WHERE s.user_id = ?
                  AND (? = '' OR s.title LIKE ?)
                  AND (? = '' OR s.status = ?)
                  AND (? = 0 OR s.category_id = ?)
                ORDER BY s.created_at DESC";

$stories_stmt = mysqli_prepare($conn, $stories_sql);
mysqli_stmt_bind_param(
    $stories_stmt,
    "issssii",
    $user_id,
    $search,
    $search_like,
    $status,
    $status,
    $category_id,
    $category_id
);
mysqli_stmt_execute($stories_stmt);

$stories_result = mysqli_stmt_get_result($stories_stmt);

$has_active_filters = ($search !== '' || $status !== '' || $category_id > 0);

/* PUBLISHED STORIES */

$published_sql = "SELECT COUNT(*) AS published_stories
                  FROM story
                  WHERE user_id = ?
                  AND status = 'published'";

$published_stmt = mysqli_prepare($conn, $published_sql);
mysqli_stmt_bind_param($published_stmt, "i", $user_id);
mysqli_stmt_execute($published_stmt);

$published_result = mysqli_stmt_get_result($published_stmt);
$published_row = mysqli_fetch_assoc($published_result);

$published_stories = $published_row["published_stories"];

/* DRAFT STORIES */

$draft_sql = "SELECT COUNT(*) AS draft_stories
              FROM story
              WHERE user_id = ?
              AND status = 'draft'";

$draft_stmt = mysqli_prepare($conn, $draft_sql);
mysqli_stmt_bind_param($draft_stmt, "i", $user_id);
mysqli_stmt_execute($draft_stmt);

$draft_result = mysqli_stmt_get_result($draft_stmt);
$draft_row = mysqli_fetch_assoc($draft_result);

$draft_stories = $draft_row["draft_stories"];

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" href="images/logo.png">
        <title>Creator Dashboard | BlogHub</title>

        <link rel="stylesheet" href="css/stylesheet.css">
        <link rel="stylesheet" href="css/dashboard.css?v=2">
        <script src="js/search.js" defer></script>
    </head>

    <body>
        <div class="dashboard-layout">
            <!-- SIDEBAR -->
            <?php require __DIR__ . '/php/sidebar.php'; ?>

            <!-- MAIN DASHBOARD -->
            <main class="dashboard-main">
                <!-- DASHBOARD HEADER -->
                <div class="dashboard-header">
                    <div>
                        <h1>
                            Creator's Dashboard
                        </h1>

                        <p>
                            Manage your blogs and track your activity.
                        </p>
                    </div>

                    <a href="add-story.php" class="add-story-btn">
                        + Add New Blog
                    </a>
                </div>

                <!-- STATISTICS -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <p>Total Blogs</p>

                        <h2>
                            <?php echo $total_stories; ?>
                        </h2>
                    </div>

                    <div class="stat-card">
                        <p>Published</p>

                        <h2>
                            <?php echo $published_stories; ?>
                        </h2>
                    </div>

                    <div class="stat-card">
                        <p>Drafts</p>

                        <h2>
                            <?php echo $draft_stories; ?>
                        </h2>
                    </div>
                </div>

                <form method="get" action="creator-dashboard.php" class="story-filters" id="storyFiltersForm" role="search">
                    <input type="search" name="q" aria-label="Search blog titles" placeholder="Search blog titles..." value="<?= htmlspecialchars($search) ?>">
                    <select name="status" aria-label="Filter by status" class="p-4">
                        <option value="">All Statuses</option>
                        <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published</option>
                        <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Drafts</option>
                    </select>
                    <select name="category" aria-label="Filter by category" class="p-4">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['category_id'] ?>" <?= $category_id === (int)$cat['category_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['category_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="filter-actions">
                        <button type="submit" class="filter-submit-btn">Search</button>
                        <a href="creator-dashboard.php" class="reset-btn">Reset</a>
                    </div>
                </form>

                <!-- STORIES TABLE -->
                <div class="stories-table-wrapper">
                    <table class="stories-table">
                        <thead>
                            <tr>
                                <th>Title</th>

                                <th>Category</th>

                                <th>Status</th>

                                <th>Date</th>

                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (mysqli_num_rows($stories_result) > 0): ?>
                                <?php while ($story = mysqli_fetch_assoc($stories_result)): ?>
                                    <tr>
                                        <!-- STORY TITLE -->
                                        <td>
                                            <?php
                                                echo htmlspecialchars($story["title"]);
                                            ?>
                                        </td>

                                        <!-- STORY CATEGORY -->
                                        <td>
                                            <span class="category-tag">
                                                <?php
                                                    echo htmlspecialchars($story["category_name"] ?? "Uncategorized");
                                                ?>
                                            </span>
                                        </td>

                                        <!-- STORY STATUS -->
                                        <td>
                                            <span class="status-badge <?php echo htmlspecialchars($story["status"]); ?>">
                                                <?php
                                                    echo ucfirst(htmlspecialchars($story["status"]));
                                                ?>
                                            </span>
                                        </td>

                                        <!-- STORY DATE -->
                                        <td class="story-date">
                                            <?php
                                                echo date(
                                                    "M d, Y",
                                                    strtotime($story["created_at"])
                                                );
                                            ?>
                                        </td>

                                        <!-- ACTION BUTTONS -->
                                        <td>
                                            <div class="table-actions">
                                                <a
                                                    href="edit-story.php?id=<?php echo (int)$story["story_id"]; ?>"
                                                    class="edit-btn"
                                                >
                                                    Edit
                                                </a>

                                                <a
                                                    href="#"
                                                    class="delete-btn"
                                                    onclick="openDeleteModal(<?php echo (int)$story['story_id']; ?>); return false;"
                                                >
                                                    Delete
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="empty-message">
                                        <?php if (!$total_stories): ?>
                                            No blogs yet. Start by creating your first blog.
                                        <?php elseif ($has_active_filters): ?>
                                            No blogs match your current search or filters. Try adjusting them or click Reset.
                                        <?php else: ?>
                                            No blogs found.
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>

        <!-- DELETE CONFIRMATION MODAL -->
        <div id="deleteModal" class="delete-modal">
            <div class="delete-card">
                <h2>
                    Delete Blog?
                </h2>

                <p>
                    Are you sure you want to delete this blog?
                    This action cannot be undone.
                </p>

                <div class="delete-actions">
                    <button
                        type="button"
                        class="cancel-btn"
                        onclick="closeDeleteModal()"
                    >
                        Cancel
                    </button>

                    <form action="php/story/delete-story.php" method="post">
                        <?php csrf_input(); ?>
                        <input type="hidden" id="deleteStoryId" name="story_id">
                        <button type="submit" class="confirm-delete-btn">Yes, Delete</button>
                    </form>
                </div>
            </div>
        </div>

        <script>
            const deleteModal = document.getElementById("deleteModal");

            function openDeleteModal(storyId) {
                deleteModal.style.display = "flex";
                document.getElementById("deleteStoryId").value = storyId;
            }

            function closeDeleteModal() {
                deleteModal.style.display = "none";
            }

            deleteModal.addEventListener("click", function (event) {
                if (event.target === deleteModal) {
                    closeDeleteModal();
                }
            });

            document.addEventListener("keydown", function (event) {
                if (event.key === "Escape" && deleteModal.style.display === "flex") {
                    closeDeleteModal();
                }
            });
        </script>
    </body>
</html>
