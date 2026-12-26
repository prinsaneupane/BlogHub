const picker = document.querySelector('[name="photo"]');
const preview = document.getElementById('photo-preview');
const original = preview.cloneNode(true);
const savePhoto = document.querySelector('[value="upload"]');
const message = document.getElementById('photo-message');
let previewUrl;

picker.addEventListener('change', () => {
  URL.revokeObjectURL(previewUrl);
  const file = picker.files[0];
  preview.replaceChildren(...original.cloneNode(true).childNodes);
  savePhoto.hidden = true;
  message.textContent = '';
  if (!file) return;
  if (!['image/jpeg', 'image/png'].includes(file.type) || file.size > 2 * 1024 * 1024) {
    message.textContent = 'Choose a JPG or PNG photo up to 2 MB.';
    picker.value = '';
    return;
  }
  const image = new Image();
  image.className = 'account-photo';
  image.alt = 'Selected photo';
  previewUrl = URL.createObjectURL(file);
  image.onload = () => {
    if (file !== picker.files[0]) return;
    preview.replaceChildren(image);
    savePhoto.hidden = false;
  };
  image.onerror = () => {
    if (file === picker.files[0]) message.textContent = 'This photo cannot be displayed.';
  };
  image.src = previewUrl;
});

document.querySelectorAll('input[type=password]').forEach(input => {
  const wrapper = document.createElement('span');
  wrapper.className = 'password-field';
  const toggle = document.createElement('button');
  toggle.type = 'button';
  toggle.textContent = 'Show';
  toggle.setAttribute('aria-label', 'Show password');
  input.replaceWith(wrapper);
  wrapper.append(input, toggle);
  toggle.addEventListener('click', () => {
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    toggle.textContent = show ? 'Hide' : 'Show';
    toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
  });
});

const passwordForm = document.getElementById('password-form');
if (passwordForm) {
  const newPassword = passwordForm.querySelector('[name="password"]');
  const confirmPassword = passwordForm.querySelector('[name="confirm_password"]');
  const validatePasswordForm = () => {
    const value = newPassword.value;
    const valid = value.trim() !== ''
      && [...value].length >= 8
      && new TextEncoder().encode(value).length <= 72;
    newPassword.setCustomValidity(valid ? '' : 'Use at least 8 characters and at most 72 bytes.');
    confirmPassword.setCustomValidity(confirmPassword.value === value ? '' : 'Passwords do not match.');
  };
  passwordForm.addEventListener('input', validatePasswordForm);
}
