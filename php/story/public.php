<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/content.php';
require_once __DIR__ . '/cover.php';

const BLOG_FIELDS = 's.story_id, s.title, s.content, s.cover_image, s.created_at,
    c.category_id, c.category_name, u.user_id, u.full_name, u.profile_image';
const BLOG_JOINS = " FROM story s
    JOIN category c ON c.category_id = s.category_id
    JOIN user u ON u.user_id = s.user_id";
const PUBLISHED_BLOGS = BLOG_JOINS . " WHERE s.status = 'published'";

function blog_cover($blog) {
    return saved_cover($blog['cover_image']) ?? 'images/blog-landscape.svg';
}

function blog_excerpt($blog) {
    $html = story_html($blog['content']);
    $html = preg_replace('~<br\b[^>]*>|</(?:p|h2|h3|blockquote|li)>~i', ' ', $html);
    $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return mb_strimwidth(trim(preg_replace('/\s+/u', ' ', $text)), 0, 165, '…', 'UTF-8');
}

function blog_date($blog) {
    return $blog['created_at'] ? 'Created ' . date('M j, Y', strtotime($blog['created_at'])) : '';
}
