requestAnimationFrame(() => {
    document.body.classList.add('ready');
});

window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        window.location.reload();
    }
});
