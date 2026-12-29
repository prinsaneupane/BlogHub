<?php
require_once __DIR__ . "/cover.php";
require_once __DIR__ . '/content.php';
$story ??= ['title' => '', 'content' => '', 'category_id' => ''];
$formError = '';
if (isset($_SESSION['story_form']) && $_SESSION['story_form']['id'] === ($story_id ?? 0)) {
    $story = array_replace($story, $_SESSION['story_form']);
    $formError = $story['error'];
    unset($_SESSION['story_form']);
}
$formatted = str_starts_with($story['content'], RICH_STORY);
$initial = $formatted ? story_html($story['content']) : $story['content'];
