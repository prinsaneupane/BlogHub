document.querySelectorAll('input[type="password"]').forEach(input => {
    const label = input.name.endsWith('_recovery_answer') ? 'security answer' : 'password';
    const wrapper = document.createElement('span');
    wrapper.className = 'password-field';
    const button = document.createElement('button');
    button.type = 'button';
    button.setAttribute('aria-controls', input.id);
    button.setAttribute('aria-label', 'Show ' + label);
    button.innerHTML = `
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
            stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
            <path d="M2 12Q12 -3 22 12Q12 27 2 12Z"/>
            <circle cx="12" cy="12" r="3"/>
            <path class="eye-slash" d="M3 3L21 21"/>
        </svg>`;
    input.replaceWith(wrapper);
    wrapper.append(input, button);
    if (input.matches('[data-recovery-secret], [data-private-field]')) {
        // Keep saved credentials out of sensitive fields until the user focuses them.
        const clearSecret = () => {
            input.value = '';
            input.type = 'password';
            input.readOnly = true;
            button.setAttribute('aria-label', 'Show ' + label);
        };
        clearSecret();
        input.form?.addEventListener('reset', () => {
            clearSecret();
            input.setCustomValidity('');
        });
        input.addEventListener('focus', () => { input.readOnly = false; });
        window.addEventListener('pageshow', event => {
            if (event.persisted) clearSecret();
        });
    }
    button.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-label', show ? 'Hide ' + label : 'Show ' + label);
    });
});
