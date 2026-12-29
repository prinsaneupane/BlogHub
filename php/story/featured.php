<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/content.php';
require_once __DIR__ . '/cover.php';

$featured = $conn->query("
    SELECT s.story_id, s.title, s.content, s.cover_image, c.category_name, u.full_name
    FROM story s
    JOIN category c ON c.category_id = s.category_id
    JOIN user u ON u.user_id = s.user_id
    WHERE s.status = 'published'
    ORDER BY s.created_at DESC, s.story_id DESC
    LIMIT 1
")->fetch_assoc();

$coverPath = saved_cover($featured['cover_image'] ?? null) ?? 'images/blog-landscape.svg';
if ($featured) {
    $html = story_html($featured['content']);
    $html = preg_replace('~<br\b[^>]*>|</(?:p|h2|h3|blockquote|li)>~i', ' ', $html);
    $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $excerpt = mb_strimwidth(trim(preg_replace('/\s+/u', ' ', $text)), 0, 165, '…', 'UTF-8');
}
