<?php
require_once __DIR__ . '/validate.php';
$story_id = valid_id(field('story_id'));
save_story($conn, $user_id, $story_id);
