import './bootstrap';

document.addEventListener('error', (event) => {
    const image = event.target;

    if (!(image instanceof HTMLImageElement) || !image.matches('[data-fallback-image]')) {
        return;
    }

    image.hidden = true;
    const fallback = image.parentElement?.querySelector('[data-image-placeholder]');

    if (fallback) {
        fallback.hidden = false;
    }
}, true);
