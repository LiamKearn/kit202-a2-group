'use strict';

(() => {
    /** @type {HTMLFormElement} form */
    const form = document.querySelector('main#new > section > form');

    form.addEventListener('submit', async event => {
        event.preventDefault();

        const formData = new FormData(form);

        const response = await fetch(form.action, {
            method: form.method,
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (response.ok) {
            window.location = './';
            return;
        }

        window.alert(await response.text());
    });
})();
