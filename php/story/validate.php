<?php
require_once __DIR__ . '/../config/session.php';
if (empty($_POST) && empty($_FILES) && ($_SERVER["CONTENT_LENGTH"] ?? 0) > 2097152) {
    http_response_code(413);
    exit("Request too large. Choose a cover image up to 2 MB.");
}
check_post();
require_login('creator-dashboard.php', '../../');
require_once __DIR__ . '/../config/db.php';
$user_id = $_SESSION['user_id'];

function valid_id($value) {
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
    if (!$id) {
        http_response_code(400);
        exit('Invalid blog or category.');
    }
    return $id;
}

require_once __DIR__ . '/content.php';

function story_error($message, $story_id, $html) {
    // Return only sanitized content to the same form, never to a different story.
    if (field('editor') === 'quill') {
        $_SESSION['story_form'] = [
            'id' => $story_id,
            'error' => $message,
            'title' => field('title'),
            'category_id' => field('category_id'),
            'content' => RICH_STORY . $html
        ];
        redirect_to($story_id ? '../../edit-story.php?id=' . $story_id : '../../add-story.php');
    }
    http_response_code(400);
    exit($message);
}

function story_fields($conn, $story_id = 0) {
    $title = trim(field('title'));
    $action = field('action');
    $category = filter_var(field('category_id'), FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 2147483647]
    ]);
    $html = clean_story_html(field('content'));
    $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    if (!preg_match('/[^\s\p{Z}\p{C}]/u', $text)) {
        story_error('Add text to your blog before saving.', $story_id, $html);
    }
    $content = encoded_story($html);
    if (strlen($content) > 65535) {
        story_error(
            'The formatted blog exceeds 65,535 bytes. Shorten it or clear some formatting.',
            $story_id,
            $html
        );
    }
    if ($title === '' || mb_strlen($title) > 255 || !in_array($action, ['publish', 'draft'], true)) {
        story_error('Check the title (1–255 characters) and publishing option.', $story_id, $html);
    }
    $stmt = mysqli_prepare($conn, 'SELECT category_id FROM category WHERE category_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $category);
    mysqli_stmt_execute($stmt);
    if (!$category || !mysqli_fetch_row(mysqli_stmt_get_result($stmt))) {
        story_error('Choose an existing category.', $story_id, $html);
    }
    return [$title, $category, $content, $action === 'publish' ? 'published' : 'draft'];
}

require_once __DIR__ . '/cover.php';

function lock_blog($conn, $story_id, $user_id) {
    $row = $conn->execute_query(
        'SELECT cover_image FROM story WHERE story_id = ? AND user_id = ? FOR UPDATE',
        [$story_id, $user_id]
    )->fetch_assoc();
    if (!$row) {
        $conn->rollback();
        http_response_code(404);
        exit('Blog not found.');
    }
    return $row['cover_image'];
}

function remove_unused_cover($conn, $path) {
    if ($path && !$conn->execute_query('SELECT 1 FROM story WHERE cover_image = ? LIMIT 1', [$path])->num_rows) {
        discard_cover($path);
    }
}

function save_story($conn, $user_id, $story_id = 0) {
    [$title, $category, $content, $status] = story_fields($conn, $story_id);
    $new = null;
    $conn->begin_transaction();
    try {
        $old = $story_id ? lock_blog($conn, $story_id, $user_id) : null;
        $new = upload_cover();
        $cover = $new ?? (field('remove_cover') === '1' ? null : $old);
        if ($story_id) {
            $conn->execute_query(
                'UPDATE story SET title = ?, category_id = ?, content = ?, status = ?, cover_image = ?
                 WHERE story_id = ? AND user_id = ?',
                [$title, $category, $content, $status, $cover, $story_id, $user_id]
            );
        } else {
            $conn->execute_query(
                'INSERT INTO story (user_id, category_id, title, content, status, cover_image)
                 VALUES (?, ?, ?, ?, ?, ?)',
                [$user_id, $category, $title, $content, $status, $cover]
            );
        }
        $conn->commit();
    } catch (Throwable $error) {
        discard_cover($new);
        $conn->rollback();
        if ($error instanceof InvalidArgumentException) {
            story_error($error->getMessage(), $story_id, story_html($content));
        }
        if ($error instanceof mysqli_sql_exception && $error->getCode() === 1366) {
            story_error('The database cannot store some title characters. Please edit your title.',
                $story_id, story_html($content));
        }
        throw $error;
    }
    if ($old !== $cover) remove_unused_cover($conn, $old);
    redirect_to('../../creator-dashboard.php');
}
