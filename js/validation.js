const nameField = document.getElementById('name');
const password = document.getElementById('password');
const confirmation = document.getElementById('confirm-password');

function validateRegistration() {
    nameField.setCustomValidity(
        /\p{L}/u.test(nameField.value) ? '' : 'Enter a name containing letters.'
    );
    const validPassword =
        password.value.trim() &&
        [...password.value].length >= 8 &&
        new TextEncoder().encode(password.value).length <= 72;
    password.setCustomValidity(
        validPassword ? '' : 'Use at least 8 characters and at most 72 bytes.'
    );
    confirmation.setCustomValidity(
        confirmation.value === password.value ? '' : 'Passwords do not match.'
    );
}

nameField.form.addEventListener('input', validateRegistration);
