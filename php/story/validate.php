<?php
require_once __DIR__ . '/../config/session.php';
check_post();
require_login('creator-dashboard.php', '../../');
require_once __DIR__ . '/../config/db.php';
$user_id = $_SESSION['user_id'];

function valid_id($value) {
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
    if (!$id) {
        http_response_code(400);
        exit('Invalid story or category.');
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
        story_error('Write some story text before saving.', $story_id, $html);
    }
    $content = encoded_story($html);
    if (strlen($content) > 65535) {
        story_error('The formatted story exceeds 65,535 bytes. Shorten it or clear some formatting.', $story_id, $html);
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

function save_story($stmt, $story_id, $content) {
    try {
        mysqli_stmt_execute($stmt);
    } catch (mysqli_sql_exception $error) {
        if ($error->getCode() === 1366) {
            story_error('The database cannot store some title characters. Please edit your title.', $story_id, story_html($content));
        }
        throw $error;
    }
    redirect_to('../../creator-dashboard.php');
}
