<?php
require_once __DIR__ . '/validate.php';
$story_id = valid_id(field('story_id'));

$sql = "DELETE FROM story
        WHERE story_id = ?
        AND user_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $story_id,
    $user_id
);
mysqli_stmt_execute($stmt);
redirect_to('../../creator-dashboard.php');
