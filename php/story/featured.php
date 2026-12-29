<?php
require_once __DIR__ . '/public.php';

// The hero and Latest Blogs use the same three newest records.
$latest = $conn->execute_query('SELECT ' . BLOG_FIELDS . PUBLISHED_BLOGS .
    ' ORDER BY s.created_at DESC, s.story_id DESC LIMIT 3')->fetch_all(MYSQLI_ASSOC);
$featured = $latest[0] ?? null;
$coverPath = $featured ? blog_cover($featured) : 'images/blog-landscape.svg';
$excerpt = $featured ? blog_excerpt($featured) : '';
