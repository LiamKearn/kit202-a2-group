'use strict';

(() => {
    /** @type {HTMLFormElement[]} form */
    const forms = Array.from(document.querySelectorAll('form'));

    for (const form of forms) {
        /** @type {HTMLDivElement} formElement */
        const formElement = form.querySelector('div.form-element.autocomplete-field');

        /** @type {HTMLInputElement} itemInput */
        const itemInput = formElement.querySelector('input.autocomplete-selector');

        /** @type {HTMLUListElement} itemDisplayList */
        const itemDisplayList = formElement.querySelector('ul.selected-items');

        /** @type {HTMLButtonElement} addItemButton */
        const addItemButton = formElement.querySelector('button.add-item');

        /** @type {HTMLInputElement} submittedItemInput */
        const submittedItemInput = formElement.querySelector('input.submitted-items');

        /** @type {string} Noun representing the item being autocompleted. */
        const itemNoun = itemInput.dataset.itemNoun;


        /**
         * @param {string[]} items
         * @returns {void}
         */
        const serializeItems = items => {
            submittedItemInput.value = items.join(',');
        };

        /**
         * @returns {string[]}
         */
        const deserializeItems = () => {
            if (submittedItemInput.value === '') return [];
            return submittedItemInput.value.split(',');
        };

        form.addEventListener('reset', () => {
            Array.from(itemDisplayList.children).forEach(s => itemDisplayList.removeChild(s));
        });

        const addItems = () => {
            // Remove any existing error messages before (re)-validation
            const existingErrorMessage = formElement.querySelector('div.error-message');
            existingErrorMessage?.parentElement?.removeChild(existingErrorMessage);

            // Validate the item before serializing it.
            const itemContent = itemInput.value.trim();
            if (itemContent.length < 1) {
                const errorMessage = document.createElement('div');
                errorMessage.classList.add('error-message');
                errorMessage.textContent = `${itemNoun} must be at least one character`;
                formElement.appendChild(errorMessage);
                return;
            }

            if (!itemContent.match(/^(\w|-)+$/)) {
                const errorMessage = document.createElement('div');
                errorMessage.classList.add('error-message');
                errorMessage.textContent = `${itemNoun} must only contain letters, numbers and hyphens with no spacing and symbols`;
                formElement.appendChild(errorMessage);
                return;
            }

            const currentItems = deserializeItems();

            if (currentItems.includes(itemContent)) {
                const errorMessage = document.createElement('div');
                errorMessage.classList.add('error-message');
                errorMessage.textContent = `That ${itemNoun.toLowerCase()} is already selected`;
                formElement.appendChild(errorMessage);
                return;
            }

            // Ok we're all good for this item to serialize, now:
            // Remove error existing messages
            existingErrorMessage?.parentElement?.removeChild(existingErrorMessage);

            // Setup to visually show the item and add a dismiss function for it.
            const item = document.createElement('li');
            const itemNameElement = document.createElement('span');
            itemNameElement.textContent = itemContent;
            const itemDismiss = document.createElement('button');
            itemDismiss.type = 'button';
            itemDismiss.textContent = '❌';
            itemDismiss.addEventListener('click', e => {
                e.preventDefault();
                serializeItems(deserializeItems().filter(exist => exist !== itemContent));
                itemDisplayList.removeChild(item);
            });
            item.append(itemDismiss, itemNameElement);

            // Reflect the new item in the hidden submission element
            currentItems.push(itemContent);
            serializeItems(currentItems);

            // Reflect the item visually
            itemDisplayList.appendChild(item);

            itemInput.value = '';
        };

        addItemButton.addEventListener('click', () => {
            addItems();
        });

        itemInput.addEventListener('keydown', event => {
            if (event.key !== 'Enter') return;
            event.preventDefault();

            addItems();
        });
    }
})();