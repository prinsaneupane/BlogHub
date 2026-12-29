// Use only absolute web links, including when text is pasted from another app.
function webLink(value) {
    if (!/^https?:\/\//i.test(value)) return '';
    try {
        return new URL(value).href;
    } catch {
        return '';
    }
}

const Link = Quill.import('formats/link');
Link.sanitize = value => webLink(value) || 'about:blank';
const editorError = document.getElementById('editor-error');
const content = document.getElementById('content');
const quill = new Quill('#editor', {
    theme: 'snow',
    bounds: '.story-form-card',
    placeholder: 'Begin your blog here. Be honest, be vivid, be you...',
    formats: [
        'bold',
        'italic',
        'underline',
        'strike',
        'header',
        'align',
        'list',
        'indent',
        'blockquote',
        'link'
    ],
    modules: {
        history: { userOnly: true },
        toolbar: {
            container: [
                ['bold', 'italic', 'underline', 'strike'],
                [{ header: '' }, { header: 2 }, { header: 3 }],
                [{ align: '' }, { align: 'center' }, { align: 'right' }, { align: 'justify' }],
                [{ list: 'bullet' }, { list: 'ordered' }, { indent: '-1' }, { indent: '+1' }],
                ['blockquote', 'link', 'clean'],
                ['undo', 'redo']
            ],
            handlers: {
                undo() {
                    this.quill.history.undo();
                },
                redo() {
                    this.quill.history.redo();
                }
            }
        }
    }
});

quill.root.setAttribute('role', 'textbox');
quill.root.setAttribute('aria-multiline', 'true');
quill.root.setAttribute('aria-required', 'true');
quill.root.setAttribute('aria-labelledby', 'content-label');
document.getElementById('content-label').onclick = () => quill.focus();

const toolbar = quill.getModule('toolbar').container;
const labels = [
    'Bold (Ctrl+B)',
    'Italic (Ctrl+I)',
    'Underline (Ctrl+U)',
    'Strikethrough',
    'Normal paragraph',
    'Heading 2',
    'Heading 3',
    'Align left',
    'Align center',
    'Align right',
    'Justify',
    'Bulleted list',
    'Numbered list',
    'Decrease indent',
    'Increase indent',
    'Blockquote',
    'Insert or remove link (Ctrl+K)',
    'Clear formatting',
    'Undo (Ctrl+Z)',
    'Redo (Ctrl+Shift+Z)'
];
toolbar.querySelectorAll('button').forEach((button, index) => {
    button.title = labels[index];
    button.setAttribute('aria-label', labels[index]);
});
toolbar.querySelector('.ql-header').textContent = '¶';
toolbar.querySelector('.ql-header[value="3"]').textContent = 'H3';
toolbar.querySelector('.ql-undo').textContent = '↶';
toolbar.querySelector('.ql-redo').textContent = '↷';

// Quill's Snow tooltip handles adding, editing and removing a link.
const linkInput = document.querySelector('#editor .ql-tooltip input');
document.querySelector('#editor .ql-preview').rel = 'noopener noreferrer';
linkInput.setAttribute('aria-label', 'Web address beginning with http:// or https://');
linkInput.addEventListener('input', () => linkInput.setCustomValidity(''));
function checkLink(event) {
    if (!webLink(linkInput.value.trim())) {
        event.preventDefault();
        event.stopImmediatePropagation();
        linkInput.setCustomValidity('Use a complete http:// or https:// address.');
        linkInput.reportValidity();
    }
}
linkInput.addEventListener(
    'keydown',
    event => {
        if (event.key === 'Enter') checkLink(event);
    },
    true
);
document.querySelector('#editor .ql-action').addEventListener(
    'click',
    event => {
        if (linkInput.closest('.ql-editing')) checkLink(event);
    },
    true
);

quill.clipboard.addMatcher(Node.ELEMENT_NODE, (node, delta) => {
    for (const op of delta.ops) {
        const attrs = op.attributes;
        if (!attrs) continue;
        if (![2, 3].includes(attrs.header)) delete attrs.header;
        if (!webLink(attrs.link)) delete attrs.link;
    }
    return delta;
});

// Legacy text is never parsed as HTML. Rich content was sanitized on the server.
let loadingStory = true;
quill.clipboard.addMatcher(Node.TEXT_NODE, (node, delta) => {
    // Preserve repeated spaces in saved text instead of applying paste normalization.
    if (loadingStory && node.data && !node.data.includes('\n')) delta.ops = [{ insert: node.data }];
    return delta;
});
if (content.dataset.format === 'html') {
    // Full documents keep the final paragraph. Clipboard paste normally trims it.
    quill.setContents(quill.clipboard.convertHTML(content.value), 'silent');
} else if (content.value) {
    quill.setText(content.value + '\n', 'silent');
}
loadingStory = false;
quill.history.clear();

// Rebuild a limited document for both preview and submission. Never copy raw attributes.
function copyFormatting(source, parent) {
    for (const node of source.childNodes) {
        if (node.nodeType === Node.TEXT_NODE) {
            parent.append(node.data);
            continue;
        }
        if (node.nodeType !== Node.ELEMENT_NODE || node.classList.contains('ql-ui')) continue;
        let tag = node.localName;
        // Quill 2 groups both types of lists in OL and labels each item separately.
        if (tag === 'ol' || tag === 'ul') {
            copyFormatting(node, parent);
            continue;
        }
        if (
            !['p', 'h2', 'h3', 'strong', 'em', 'u', 's', 'blockquote', 'li', 'a', 'br'].includes(
                tag
            )
        )
            continue;
        let container = parent;
        if (tag === 'li') {
            const type = node.dataset.list === 'bullet' ? 'ul' : 'ol';
            if (parent.lastElementChild?.localName !== type)
                parent.append(document.createElement(type));
            container = parent.lastElementChild;
        }
        const element = document.createElement(tag);
        if (tag === 'a') {
            const url = webLink(node.getAttribute('href'));
            if (!url) {
                copyFormatting(node, parent);
                continue;
            }
            element.href = url;
            element.target = '_blank';
            element.rel = 'noopener noreferrer';
        }
        for (const name of node.classList) {
            if (/^ql-(align-(center|right|justify)|indent-[1-8])$/.test(name))
                element.classList.add(name);
        }
        copyFormatting(node, element);
        container.append(element);
    }
}

function storyDocument() {
    const result = document.createElement('div');
    copyFormatting(quill.root, result);
    return result;
}

content.form.addEventListener('submit', event => {
    // Read the rebuilt HTML for transport. The server independently sanitizes it.
    content.value = storyDocument().innerHTML;
    if (!/[^\s\p{Cf}\p{Cc}]/u.test(quill.getText())) {
        event.preventDefault();
        editorError.textContent = 'Add text to your blog before saving.';
        quill.focus();
    }
});
quill.on('text-change', () => {
    editorError.textContent = '';
});

// Avoid submitting a partially loaded editor, especially while opening legacy text.
content.form.querySelectorAll('.publish-card button[type=submit]').forEach(button => {
    button.disabled = false;
});
