document.querySelectorAll('.story-filters select').forEach(select => {
    select.addEventListener('change', () => select.form.requestSubmit());
});

const notice = document.querySelector('[role="status"]');
if (notice) setTimeout(() => notice.remove(), 7000);

const dialog = document.querySelector('#admin-dialog');
if (dialog) {
    const actions = {
        suspend: ['Suspend User', 'Suspend', 'ban', 'This ends their sessions and blocks login. Published blogs stay visible.'],
        activate: ['Activate User', 'Activate', 'activate', 'This account will be able to sign in again.'],
        delete_user: ['Delete User', 'Delete User', 'trash', 'The account and all associated blogs will be permanently deleted. This cannot be undone.'],
        delete: ['Delete Blog', 'Delete Blog', 'trash', 'The blog and its unused cover image will be permanently deleted.'],
        unpublish: ['Unpublish Blog', 'Unpublish', 'file', 'This blog will become a private draft in the author’s dashboard.'],
        remove: ['Delete Category', 'Delete Category', 'trash', 'This unused category will be permanently removed from BlogHub.'],
        add: ['Add Category', 'Add', 'folder', ''],
        rename: ['Edit Category', 'Save Changes', 'edit', '']
    };
    const form = dialog.querySelector('form');
    const fields = form.elements;
    const input = fields.namedItem('name');
    const cancel = form.querySelector('.reset-btn');
    const submit = form.querySelector('[type="submit"]');
    const description = dialog.querySelector('#action-description');

    document.querySelectorAll('[data-action]').forEach(button => {
        button.addEventListener('click', () => {
            const action = button.dataset.action;
            const row = button.closest('.row-actions');
            const name = row?.dataset.name || '';
            const [heading, label, icon, message] = actions[action];
            const editing = action === 'add' || action === 'rename';
            fields.namedItem('action').value = action;
            fields.namedItem('id').value = row?.dataset.id || '';
            fields.namedItem('confirm_delete').disabled = action !== 'delete_user';
            dialog.querySelector('h2').textContent = heading;
            dialog.querySelectorAll('[data-symbol]').forEach(item => {
                item.hidden = item.dataset.symbol !== icon;
            });
            description.hidden = editing;
            description.querySelector('strong').textContent = name;
            description.querySelector('span').textContent = message;
            input.closest('label').hidden = input.disabled = !editing;
            input.value = editing ? name : '';
            input.setCustomValidity('');
            submit.textContent = label;
            submit.disabled = false;
            dialog.classList.toggle('destructive', icon === 'trash' || action === 'suspend');
            dialog.showModal();
            (editing ? input : cancel).focus();
        });
    });

    cancel.addEventListener('click', () => dialog.close());
    input.addEventListener('input', () => input.setCustomValidity(''));
    form.addEventListener('submit', event => {
        if (submit.disabled) {
            event.preventDefault();
            return;
        }
        if (!input.disabled) {
            input.value = input.value.trim().replace(/\s+/g, ' ');
            const duplicate = [...document.querySelectorAll('.categories-table [data-name]')].some(row =>
                row.dataset.id !== fields.namedItem('id').value &&
                row.dataset.name.toLowerCase() === input.value.toLowerCase()
            );
            if (!/[^\p{C}\p{Z}]/u.test(input.value) || input.value.length > 100) {
                input.setCustomValidity('Enter a category name of 1 to 100 characters.');
            } else if (duplicate) {
                input.setCustomValidity('That category already exists.');
            }
            if (!input.reportValidity()) {
                event.preventDefault();
                return;
            }
        }
        submit.disabled = true;
    });
}
