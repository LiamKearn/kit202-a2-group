'use strict';

(() => {
    /** @type {HTMLFormElement[]} form */
    const forms = Array.from(document.querySelectorAll('form'));

    const blockedElements = [
        'script',
        'style',
        'iframe',
        'object',
        'embed',
        'link',
        'meta',
        'base',
        'form',
        'input',
        'button',
        'textarea',
        'select',
        'option',
        'template',
        'svg',
        'math',
    ];

    for (const form of forms) {
        /** @type {HTMLDivElement} formElement */
        const formElement = form.querySelector('div.form-element.html-editor-field');

        /** @type {HTMLInputElement} submittedContentInput */
        const submittedContentInput = formElement.querySelector('textarea.submitted');

        /** @type {HTMLDivElement} editor */
        const editor = formElement.querySelector('div#editor');

        /** @type {HTMLButtonElement} switchButton */
        const switchButton = formElement.querySelector('button.switch-raw');

        const syncEditorStyleWithInput = () => {
            const input = document.createElement('input');
            form.appendChild(input);
            editor.style.background = window.getComputedStyle(input).getPropertyValue('background');
            editor.style.border = window.getComputedStyle(input).getPropertyValue('border');
            form.removeChild(input);
        };
        syncEditorStyleWithInput();
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', syncEditorStyleWithInput);

        // Switch between raw and contenteditable modes
        switchButton.addEventListener('click', () => {
            editor.hidden = !editor.hidden;


            if (!submittedContentInput.hasAttribute('hidden')) {
                switchButton.textContent = 'Switch to HTML Editor';
                editor.innerHTML = submittedContentInput.value;
            } else {
                switchButton.textContent = 'Switch to Rich Text Editor';
            }
            submittedContentInput.toggleAttribute('hidden');
        });

        /**
         * @param {'h4' | 'h5' | 'h6'} headerType
         */
        const wrapSelectionWithHeader = headerType => {
            const selection = getSelection();
            // This is super cursed with multiple nodes.
            /** @type {Node} base */
            const base = selection.baseNode;
            const head = document.createElement(headerType);
            head.appendChild(base.cloneNode(true));
            base.parentElement.replaceChild(head, base);
            document.execCommand('heading', true, headerType.toUpperCase());
        };

        const sync = () => {
            const rawHTML = editor.innerHTML;

            // This isn't conclusive because we're okay with stored XSS since we're doing more proper sanitization on rendering, but it's a minimal effort.
            // It's trivial to override clientside via inspect element'ing the input or modifying this code.
            const ast = new DOMParser().parseFromString(rawHTML, 'text/html');

            ast.body.querySelectorAll(blockedElements.join(', ')).forEach(el => el.remove());

            for (const element of Array.from(ast.querySelectorAll('*'))) {
                if (blockedElements.includes(element.tag)) {
                    // Specifically use the prototype in case the element has a different prototype.
                    // The examples I saw did NOT handle this.
                    HTMLElement.prototype.remove.call(element);
                }
                for (const attribute of Array.from(element.attributes)) {
                    HTMLElement.prototype.removeAttribute.call(element, attribute.name);
                }
            }

            submittedContentInput.value = ast.body.getHTML();
        };

        // And then on any change:
        editor.addEventListener('input', sync);

        // Setup custom keyboard shortcuts for editing experience
        editor.addEventListener('keydown', e => {
            if (!(e.ctrlKey || e.metaKey)) return;

            // There are existing defaults in chrome (but not other browsers but we don't support them anyway)
            // SEE: https://source.chromium.org/chromium/chromium/src/+/main:third_party/blink/renderer/core/editing/editing_behavior.cc;l=94
            switch (e.key.toLowerCase()) {
                case '4':
                    if (!e.altKey) break;
                    e.preventDefault();
                    wrapSelectionWithHeader('h4');
                    break;
                case '5':
                    if (!e.altKey) break;
                    e.preventDefault();
                    wrapSelectionWithHeader('h5');
                    break;
                case '6':
                    if (!e.altKey) break;
                    e.preventDefault();
                    wrapSelectionWithHeader('h6');
                    break;
                case 'u':
                    if (!e.shiftKey) break;
                    e.preventDefault();
                    document.execCommand('insertUnorderedList');
                    break;
                case 'l':
                    if (!e.shiftKey) break;
                    e.preventDefault();
                    document.execCommand('insertOrderedList');
                    break;
            }
        });

        form.addEventListener('reset', () => {
            editor.innerHTML = '';
        });
    }
})();

