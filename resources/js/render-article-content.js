'use strict';

// This script will find any "unrendered" "article-content" and render it
(() => {
    const sanitizer = new Sanitizer();
    sanitizer.allowElement({
        name: 'img',
        attributes: ['src'],
    });


    Array.prototype.forEach.call(document.getElementsByClassName('article-content'), el => {
        if (el.classList.contains('unrendered')) {
            // render it
            el.setHTMLUnsafe(el.textContent, {sanitizer});
            el.classList.remove('unrendered');
        }
    });
})();