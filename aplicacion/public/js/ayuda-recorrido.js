(() => {
    const ayuda = document.getElementById('ayuda-recorrido');
    if (!ayuda || typeof ayuda.showModal !== 'function') return;

    // El menú puede llegar después de la página al abrir una ficha directamente.
    window.addEventListener('click', event => {
        const enlace = event.target.closest?.('#menu70 nav a[href$="#ayuda"]');
        if (!enlace || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        event.stopPropagation();
        ayuda.showModal();
    }, true);
    ayuda.querySelector('button').addEventListener('click', () => ayuda.close());
})();
