(() => {
    const form = document.querySelector('.directorio101 form');
    const aviso = document.querySelector('#aviso-busqueda');
    let timer, peticion, version = 0;
    async function actualizar(turno) {
        const url = new URL(form.action || location.href);
        url.search = new URLSearchParams(new FormData(form));
        peticion = new AbortController();
        try {
            const respuesta = await fetch(url, {signal: peticion.signal, cache: 'no-store'});
            if (!respuesta.ok) throw new Error();
            const pagina = new DOMParser().parseFromString(await respuesta.text(), 'text/html');
            const nuevo = pagina.querySelector('#resultados-actas');
            if (!nuevo) throw new Error();
            if (version !== turno) return;
            document.querySelector('#resultados-actas').replaceWith(nuevo);
            history.replaceState(null, '', url);
            aviso.textContent = '';
        } catch (error) {
            if (version === turno && error.name !== 'AbortError') aviso.textContent = 'Pulsa Buscar para volver a consultar las Actas.';
        }
    }
    function programar() {
        const turno = ++version;
        clearTimeout(timer);
        peticion?.abort();
        timer = setTimeout(() => actualizar(turno), 180);
    }
    form.elements.buscar.addEventListener('input', programar);
    form.elements.buscar_en.addEventListener('change', programar);
    form.elements.estado.addEventListener('change', programar);
})();
