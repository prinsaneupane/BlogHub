<div class="form-group">
    <label id="content-label">Story Content *</label>
    <div class="writing-area">
        <div id="editor"></div>
        <noscript>Enable JavaScript to edit this story.</noscript>
    </div>
    <input type="hidden" name="editor" value="quill">
    <input type="hidden" name="content" id="content" data-format="<?= $formatted ? 'html' : 'text' ?>" value="<?= htmlspecialchars($initial) ?>">
    <p class="editor-count" id="editor-count"></p>
    <p id="editor-error" role="alert"></p>
</div>
