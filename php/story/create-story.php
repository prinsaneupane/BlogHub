<?php
require_once __DIR__ . '/validate.php';
[$title, $category_id, $content, $status] = story_fields($conn);

$sql = "INSERT INTO story
        (user_id, category_id, title, content, status)
        VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "iisss",
    $user_id,
    $category_id,
    $title,
    $content,
    $status
);
save_story($stmt, 0, $content);
