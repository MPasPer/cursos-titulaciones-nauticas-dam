(() => {
    const atras = document.querySelector('[data-atras]');
    const anterior = document.referrer && new URL(document.referrer);
    if (anterior && anterior.origin === location.origin) {
        atras.href = anterior.href;
        atras.addEventListener('click', evento => {
            if (evento.button === 0 && !evento.ctrlKey && !evento.metaKey && !evento.shiftKey &&
                !evento.altKey && history.length > 1) {
                evento.preventDefault();
                history.back();
            }
        });
    }
    // Comparar únicamente datos guardables. Buscar u ordenar opciones no modifica el Acta.
    for (const formulario of document.querySelectorAll('form[method="post"]')) {
        const valores = () => JSON.stringify([...new FormData(formulario)]);
        const inicial = valores();
        let enviando = false;
        formulario.addEventListener('submit', () => { enviando = true; });
        window.addEventListener('pageshow', () => { enviando = false; });
        window.addEventListener('beforeunload', evento => {
            if (!enviando && inicial !== valores()) {
                evento.preventDefault();
                evento.returnValue = '';
            }
        });
    }
})();
