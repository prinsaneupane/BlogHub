<?php
require_once __DIR__ . '/php/config/session.php';
$story_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 2147483647]
]);
require_login($story_id ? 'edit-story.php?id=' . $story_id : 'creator-dashboard.php');
if (!$story_id) {
    redirect_to('creator-dashboard.php');
}
require_once __DIR__ . '/php/config/db.php';
$user_id = $_SESSION['user_id'];

/* Get the story belonging to this user */
$story_sql = "SELECT *
              FROM story
              WHERE story_id = ?
              AND user_id = ?";

$story_stmt = mysqli_prepare($conn, $story_sql);
mysqli_stmt_bind_param($story_stmt, "ii", $story_id, $user_id);
mysqli_stmt_execute($story_stmt);

$story_result = mysqli_stmt_get_result($story_stmt);
$story = mysqli_fetch_assoc($story_result);

if (!$story) {
    die("Blog not found.");
}

/* Get categories */
$category_sql = "SELECT *
                 FROM category
                 ORDER BY category_name ASC";

$category_stmt = mysqli_prepare($conn, $category_sql);
mysqli_stmt_execute($category_stmt);
$category_result = mysqli_stmt_get_result($category_stmt);

require __DIR__ . '/php/story/editor-state.php';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" href="images/logo.png">
        <title>Edit Blog | BlogHub</title>

        <link rel="stylesheet" href="css/stylesheet.css">
        <link rel="stylesheet" href="css/dashboard.css">
        <link rel="stylesheet" href="js/quill/quill.snow.css">
        <link rel="stylesheet" href="css/add-story.css">
        <link rel="stylesheet" href="css/story-content.css">
        <script src="js/quill/quill.js" defer></script>
        <script src="js/rich-editor.js" defer></script>
    </head>

    <body>
        <div class="dashboard-layout">
            <!-- SIDEBAR -->
            <?php require __DIR__ . '/php/sidebar.php'; ?>

            <!-- MAIN CONTENT -->
            <main class="dashboard-main">
                <div class="story-page-header">
                    <h1>Edit Your Blog</h1>
                </div>

                <form action="php/story/update-story.php" method="POST" enctype="multipart/form-data">
                    <?php csrf_input(); ?>
                    <input
                        type="hidden"
                        name="story_id"
                        value="<?php echo $story["story_id"]; ?>">

                    <?php if ($formError): ?>
                        <p class="form-error" role="alert"><?= htmlspecialchars($formError) ?></p>
                    <?php endif; ?>
                    <div class="story-form-layout">
                        <!-- LEFT -->
                        <div class="story-form-card">
                            <div class="form-group">
                                <label for="title">Blog Title *</label>

                                <input
                                    type="text"
                                    id="title" name="title"
                                    value="<?php echo htmlspecialchars($story["title"]); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="category">Category *</label>

                                <select id="category" name="category_id" required>
                                    <option value="">Select a category...</option>

                                    <?php while ($category = mysqli_fetch_assoc($category_result)): ?>
                                        <option
                                            value="<?php echo $category["category_id"]; ?>"
                                            <?php
                                                if ($category["category_id"] == $story["category_id"]) {
                                                    echo "selected";
                                                }
                                            ?>
                                        >
                                            <?php echo htmlspecialchars($category["category_name"]); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <?php require __DIR__ . '/php/story/editor.php'; ?>
                        </div>

                        <!-- RIGHT -->
                        <div class="story-side">
                            <?php require __DIR__ . '/php/story/editor-preview.php'; ?>

                            <div class="publish-card">
                                <h3>Publish</h3>
                                <button type="button" class="draft-btn" id="preview-button">Preview</button>

                                <button
                                    type="submit" disabled
                                    name="action"
                                    value="publish"
                                    class="publish-btn"
                                >
                                    Publish Blog
                                </button>

                                <button
                                    type="submit" disabled
                                    name="action"
                                    value="draft"
                                    class="draft-btn"
                                >
                                    Save as Draft
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </main>
        </div>
    </body>
</html>
