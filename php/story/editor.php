<div class="form-group">
    <label id="content-label">Blog Content *</label>
    <div class="writing-area">
        <div id="editor"></div>
        <noscript>Enable JavaScript to edit this blog.</noscript>
    </div>
    <input type="hidden" name="editor" value="quill">
    <input type="hidden" name="content" id="content" data-format="<?= $formatted ? 'html' : 'text' ?>" value="<?= htmlspecialchars($initial) ?>">
    <p class="editor-count" id="editor-count"></p>
    <p id="editor-error" role="alert"></p>
</div>
