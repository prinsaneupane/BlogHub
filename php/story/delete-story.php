<?php
require_once __DIR__ . '/validate.php';
$story_id = valid_id(field('story_id'));
$conn->begin_transaction();
$cover = lock_blog($conn, $story_id, $user_id);
$conn->execute_query('DELETE FROM story WHERE story_id = ? AND user_id = ?', [$story_id, $user_id]);
$conn->commit();
remove_unused_cover($conn, $cover);
redirect_to('../../creator-dashboard.php');
