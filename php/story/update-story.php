<?php
require_once __DIR__ . '/validate.php';
$story_id = valid_id(field('story_id'));
[$title, $category_id, $content, $status] = story_fields($conn, $story_id);

$sql = "UPDATE story
        SET title = ?,
            category_id = ?,
            content = ?,
            status = ?
        WHERE story_id = ?
        AND user_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sissii",
    $title,
    $category_id,
    $content,
    $status,
    $story_id,
    $user_id
);
save_story($stmt, $story_id, $content);
