const category = document.getElementById('category');
const dialog = document.getElementById('story-preview');
const picker = document.getElementById('cover_image');
const cover = document.getElementById('cover-preview');
const previewImage = document.getElementById('preview-image');
const removeCover = document.getElementById('remove-cover');
const message = document.getElementById('cover-message');

function updateCount() {
    const visible = quill.getText().slice(0, -1);
    const text = visible.trim();
    const words = text ? text.split(/\s+/).length : 0;
    const minutes = Math.ceil(words / 200);
    const characters = [...visible].length;
    const time = minutes + ' min read';
    document.getElementById('editor-count').textContent =
        words + (words === 1 ? ' word' : ' words') + ' · ' + characters + ' characters · ' + time;
    document.getElementById('preview-time').textContent = time;
}
quill.on('text-change', updateCount);
updateCount();

document.getElementById('preview-button').addEventListener('click', () => {
    updateCount();
    document.getElementById('preview-title').textContent =
        document.getElementById('title').value.trim() || 'Untitled blog';
    document.getElementById('preview-category').textContent = category.value
        ? category.selectedOptions[0].text.trim()
        : 'No category selected';
    document.getElementById('preview-content').replaceChildren(...storyDocument().childNodes);
    previewImage.hidden = cover.hidden;
    if (!cover.hidden) previewImage.src = cover.src;
    dialog.showModal();
});
document.getElementById('close-preview').addEventListener('click', () => dialog.close());

const savedCover = cover.getAttribute('src');
const removal = document.getElementById('remove-cover-flag');

function showCover() {
    if (cover.src.startsWith('blob:')) URL.revokeObjectURL(cover.src);
    const file = picker.files[0];
    const removing = removal.value === '1';
    const src = file ? URL.createObjectURL(file) : (removing ? null : savedCover);
    cover.hidden = !src;
    if (src) cover.src = src;
    else cover.removeAttribute('src');
    removeCover.hidden = !file && !savedCover;
    removeCover.textContent = file ? 'Cancel selection' : removing ? 'Undo removal' : 'Remove image';
    message.textContent = file ? file.name : removing ? 'Image will be removed when you save.' : '';
}

removeCover.addEventListener('click', () => {
    if (picker.files.length) picker.value = '';
    else removal.value = removal.value === '1' ? '0' : '1';
    showCover();
});

picker.addEventListener('change', () => {
    const file = picker.files[0];
    if (file && (!['image/jpeg', 'image/png'].includes(file.type) || file.size > 2 * 1024 * 1024)) {
        picker.value = '';
        showCover();
        message.textContent = 'Choose a JPG or PNG up to 2 MB.';
        return;
    }
    showCover();
});

cover.addEventListener('error', () => {
    if (!picker.files.length) return;
    picker.value = '';
    showCover();
    message.textContent = 'This image cannot be displayed.';
});
