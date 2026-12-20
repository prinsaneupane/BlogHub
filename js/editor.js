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
  document.getElementById('preview-title').textContent = document.getElementById('title').value.trim() || 'Untitled story';
  document.getElementById('preview-category').textContent = category.value ? category.selectedOptions[0].text.trim() : 'No category selected';
  document.getElementById('preview-content').replaceChildren(...storyDocument().childNodes);
  previewImage.hidden = cover.hidden;
  if (!cover.hidden) previewImage.src = cover.src;
  dialog.showModal();
});
document.getElementById('close-preview').addEventListener('click', () => dialog.close());

function clearCover() {
  if (cover.src) URL.revokeObjectURL(cover.src);
  cover.removeAttribute('src');
  previewImage.removeAttribute('src');
  cover.hidden = true;
  removeCover.hidden = true;
  message.textContent = '';
}
removeCover.addEventListener('click', () => {
  picker.value = '';
  clearCover();
});
picker.addEventListener('change', () => {
  clearCover();
  const file = picker.files[0];
  if (!file) return;
  if (!['image/jpeg', 'image/png'].includes(file.type) || file.size > 2 * 1024 * 1024) {
    message.textContent = 'Choose a JPG or PNG up to 2 MB.';
    picker.value = '';
    return;
  }
  cover.onload = () => {
    cover.hidden = false;
    removeCover.hidden = false;
    message.textContent = file.name;
  };
  cover.onerror = () => {
    clearCover();
    picker.value = '';
    message.textContent = 'This image cannot be displayed.';
  };
  cover.src = URL.createObjectURL(file);
});
