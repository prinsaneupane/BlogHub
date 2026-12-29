<?php $savedCover = saved_cover($story['cover_image'] ?? null); ?>
<div class="cover-card">
    <h3>Cover Image</h3>
    <div class="upload-box">
        <label for="cover_image">Choose a cover image</label>
        <small>JPG, JPEG or PNG · Up to 2 MB</small>
        <input type="file" name="cover_image" id="cover_image" accept="image/jpeg,image/png">
        <input type="hidden" name="remove_cover" id="remove-cover-flag" value="0">
        <p id="cover-message" role="status"></p>
        <img id="cover-preview" alt="Blog cover" <?= $savedCover ? 'src="' . htmlspecialchars($savedCover) . '"' : 'hidden' ?>>
        <button type="button" id="remove-cover" <?= $savedCover ? '' : 'hidden' ?>>Remove image</button>
    </div>
</div>
<dialog id="story-preview" aria-labelledby="preview-title">
    <button type="button" id="close-preview" autofocus>Close</button>
    <p id="preview-category"></p>
    <h2 id="preview-title"></h2>
    <p>By <?= htmlspecialchars($_SESSION['full_name'] ?? '') ?> · <span id="preview-time"></span></p>
    <img id="preview-image" alt="Blog cover" hidden>
    <div id="preview-content" class="story-content"></div>
</dialog>
<script src="js/editor.js?v=<?= filemtime(__DIR__ . '/../../js/editor.js') ?>" defer></script>
