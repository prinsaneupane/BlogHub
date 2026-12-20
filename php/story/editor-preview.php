<div class="cover-card">
    <h3>Cover Image</h3>
    <div class="upload-box">
        <label for="cover_image">Choose a cover image</label>
        <small>JPG, JPEG or PNG · Up to 2 MB</small>
        <!-- No name attribute: the local file is excluded from form submissions. -->
        <input type="file" id="cover_image" accept="image/jpeg,image/png">
        <p id="cover-message" role="status"></p>
        <img id="cover-preview" alt="Selected cover" hidden>
        <button type="button" id="remove-cover" hidden>Remove image</button>
    </div>
    <p class="cover-note">Local preview only. Your cover image won’t be saved with the story yet.</p>
</div>
<dialog id="story-preview" aria-labelledby="preview-title">
    <button type="button" id="close-preview" autofocus>Close</button>
    <p id="preview-category"></p>
    <h2 id="preview-title"></h2>
    <p>By <?= htmlspecialchars($_SESSION['full_name'] ?? '') ?> · <span id="preview-time"></span></p>
    <img id="preview-image" alt="Story cover" hidden>
    <div id="preview-content" class="story-content"></div>
</dialog>
<script src="js/editor.js" defer></script>
