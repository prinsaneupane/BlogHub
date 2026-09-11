<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

require_once "php/config/db.php";

$category_sql = "SELECT category_id, category_name
                 FROM category
                 ORDER BY category_name";

$category_result = mysqli_query($conn, $category_sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Story | BlogHub</title>

    <link rel="stylesheet" href="css/stylesheet.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/add-story.css">
</head>

<body>

<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="creator-info">

            <div class="avatar">
                <?php echo strtoupper(substr($_SESSION["full_name"], 0, 1)); ?>
            </div>

            <h3>
                <?php echo htmlspecialchars($_SESSION["full_name"]); ?>
            </h3>

            <p>
                <?php echo htmlspecialchars($_SESSION["email"]); ?>
            </p>

        </div>

        <nav class="sidebar-nav">
            <a href="creator-dashboard.php">My Stories</a>
            <a href="add-story.php" class="active">Add Story</a>
            <a href="#">Profile</a>
            <a href="php/auth/logout.php">Log Out</a>
        </nav>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="dashboard-main">

        <div class="story-page-header">
            <h1>Write a New Story</h1>
            <p>Share your experience — your words can change someone's day.</p>
        </div>


        <form action="php/story/create-story.php" method="POST" enctype="multipart/form-data">

            <div class="story-form-layout">

                <!-- LEFT -->
                <div class="story-form-card">

                    <div class="form-group">
                        <label for="title">Story Title *</label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            placeholder="Give your story a compelling title..."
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

                                <option value="<?php echo $category["category_id"]; ?>">
                                    <?php echo htmlspecialchars($category["category_name"]); ?>
                                </option>

                            <?php endwhile; ?>

                        </select>
                    </div>


                    <div class="form-group">
                        <label for="content">Story Content *</label>

                        <textarea
                            id="content"
                            name="content"
                            placeholder="Begin your story here. Be honest, be vivid, be you..."
                            required
                        ></textarea>
                    </div>

                </div>


                <!-- RIGHT -->
                <div class="story-side">

                    <div class="cover-card">

                        <h3>Cover Image</h3>

                        <div class="upload-box">

                            <p>Upload a cover image</p>
                            <small>JPG, JPEG or PNG</small>

                            <input
                                type="file"
                                name="cover_image"
                                id="cover_image"
                                accept=".jpg,.jpeg,.png"
                            >

                        </div>

                    </div>


                    <div class="publish-card">

                        <h3>Publish</h3>

                        <button
                            type="submit"
                            name="action"
                            value="publish"
                            class="publish-btn"
                        >
                            Publish Story
                        </button>

                        <button
                            type="submit"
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