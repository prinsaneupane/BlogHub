<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

require_once "php/config/db.php";

$user_id = $_SESSION["user_id"];
$full_name = $_SESSION["full_name"];
$email = $_SESSION["email"];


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


/* FETCH USER STORIES */

$stories_sql = "SELECT story_id, title, created_at
                FROM story
                WHERE user_id = ?
                ORDER BY created_at DESC";

$stories_stmt = mysqli_prepare($conn, $stories_sql);
mysqli_stmt_bind_param($stories_stmt, "i", $user_id);
mysqli_stmt_execute($stories_stmt);

$stories_result = mysqli_stmt_get_result($stories_stmt);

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

    <title>Creator Dashboard | BlogHub</title>

    <link rel="stylesheet" href="css/stylesheet.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>

<div class="dashboard-layout">

    <aside class="sidebar">

        <div class="creator-info">
            <div class="avatar">
                <?php echo strtoupper(substr($full_name, 0, 1)); ?>
            </div>

            <h3><?php echo htmlspecialchars($full_name); ?></h3>
            <p><?php echo htmlspecialchars($email); ?></p>
        </div>

        <nav class="sidebar-nav">
            <a href="creator-dashboard.php" class="active">My Stories</a>
            <a href="add-story.php">Add Story</a>
            <a href="#">Profile</a>
            <a href="php/auth/logout.php">Log Out</a>
        </nav>

    </aside>


    <main class="dashboard-main">

        <div class="dashboard-header">
            <div>
                <h1>Creator's Dashboard</h1>
                <p>Manage your stories and track your activity.</p>
            </div>

            <a href="add-story.php" class="add-story-btn">
                + Add New Story
            </a>
        </div>


        <div class="stats-grid">

            <div class="stat-card">
                <p>Total Stories</p>
                <h2><?php echo $total_stories; ?></h2>
            </div>

            <div class="stat-card">
                <p>Published</p>
                <h2><?php echo $published_stories; ?></h2>
            </div>

            <div class="stat-card">
                <p>Drafts</p>
                <h2><?php echo $draft_stories; ?></h2>
            </div>

        </div>


        <div class="stories-table-wrapper">

            <table class="stories-table">

                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($stories_result) > 0): ?>

                    <?php while ($story = mysqli_fetch_assoc($stories_result)): ?>

                        <tr>
                            <td>
                                <?php echo htmlspecialchars($story["title"]); ?>
                            </td>

                            <td>
                                <?php echo date("M d, Y", strtotime($story["created_at"])); ?>
                            </td>

                            <td>
                                <a href="edit-story.php?id=<?php echo $story["story_id"]; ?>" class="edit-btn"> Edit</a>
                                <a href="#"
                                 class="delete-btn"
                                 onclick="openDeleteModal(<?php echo $story['story_id']; ?>); return false;">
                                  Delete
                                </a>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="3" class="empty-message">
                            No stories yet. Start by creating your first story.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </main>

</div>
<div id="deleteModal" class="delete-modal">
    <div class="delete-card">

        <h2>Delete Story?</h2>

        <p>
            Are you sure you want to delete this story?
            This action cannot be undone.
        </p>

        <div class="delete-actions">
            <button type="button" class="cancel-btn" onclick="closeDeleteModal()">
                Cancel
            </button>

            <a id="confirmDeleteBtn" class="confirm-delete-btn">
                Yes, Delete
            </a>
        </div>

    </div>
</div>

<script>
function openDeleteModal(storyId) {
    document.getElementById("deleteModal").style.display = "flex";

    document.getElementById("confirmDeleteBtn").href =
        "php/story/delete-story.php?id=" + storyId;
}

function closeDeleteModal() {
    document.getElementById("deleteModal").style.display = "none";
}
</script>
</body>
</html>