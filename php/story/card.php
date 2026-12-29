<a class="blog-card<?= $isFeatured ? ' blog-highlight' : '' ?>" href="blog.php?id=<?= (int) $blog['story_id'] ?>">
    <img class="blog-photo" src="<?= htmlspecialchars(blog_cover($blog)) ?>" alt="" loading="lazy">
    <div class="blog-copy">
        <div class="blog-meta">
            <span><?= htmlspecialchars($blog['category_name']) ?></span>
            <?= blog_date($blog) ?>
        </div>
        <h2><?= htmlspecialchars($blog['title']) ?></h2>
        <p><?= htmlspecialchars(blog_excerpt($blog)) ?></p>
        <div class="blog-byline">
            <span class="blog-avatar"><?php avatar($blog); ?></span>
            <span class="blog-author"><?= htmlspecialchars($blog['full_name']) ?></span>
            <?php if ($isFeatured): ?><strong>Read Blog →</strong><?php endif; ?>
        </div>
    </div>
</a>
