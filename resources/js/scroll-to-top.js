'use strict';

(() => {
    const DEFAULT_SCROLL_THRESHOLD = 100;

    let anchor = document.querySelector('#top-scroll-anchor');
    if (!anchor) {
        anchor = document.createElement('div');
        anchor.id = 'top-scroll-anchor';
        document.body.prepend(anchor);
    }

    const scrollToTopButton = document.createElement('a');
    scrollToTopButton.href = '#top-scroll-anchor';
    scrollToTopButton.classList.add('scroll-to-top');
    scrollToTopButton.textContent = '⇧';
    scrollToTopButton.hidden = true;
    scrollToTopButton.role = 'button';
    scrollToTopButton.title = 'Scroll to top';
    document.body.appendChild(scrollToTopButton);

    const scrollThreshold = parseInt(anchor.dataset.scrollThreshold) || DEFAULT_SCROLL_THRESHOLD;
    const updateButton = () => {
        scrollToTopButton.hidden = window.scrollY <= scrollThreshold;
    };
    window.addEventListener('scroll', updateButton, {passive: true});

    updateButton();
})();
