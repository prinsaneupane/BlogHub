<?php
require_once __DIR__ . '/php/config/session.php';
require_login('add-story.php');
require_once "php/config/db.php";

$category_sql = "SELECT category_id, category_name
                 FROM category
                 ORDER BY category_name";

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
        <title>Add Blog | BlogHub</title>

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
                    <h1>Write a New Blog</h1>
                    <p>Share your experience — your words can change someone's day.</p>
                </div>

                <form action="php/story/create-story.php" method="POST" enctype="multipart/form-data">
                    <?php csrf_input(); ?>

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
                                    id="title"
                                    name="title"
                                    value="<?= htmlspecialchars($story['title']) ?>"
                                    placeholder="Give your blog a compelling title..."
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label for="category">Category *</label>

                                <select id="category" name="category_id" required>
                                    <option value="">
                                        Select a category...
                                    </option>

                                    <?php while ($category = mysqli_fetch_assoc($category_result)): ?>
                                        <option value="<?php echo $category["category_id"]; ?>" <?= $category['category_id'] == $story['category_id'] ? 'selected' : '' ?>>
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
