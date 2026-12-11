(() => {
    const form = document.querySelector('#buscar-personas');
    const aviso = document.querySelector('#aviso-directorio');
    let timer, actual;
    form.buscar.addEventListener('input', () => {
        clearTimeout(timer);
        actual?.abort();
        const token = new AbortController();
        actual = token;
        timer = setTimeout(async () => {
            const url = new URL(form.action);
            url.search = new URLSearchParams(new FormData(form));
            try {
                const r = await fetch(url, {signal:token.signal,cache:'no-store'});
                if (!r.ok) throw Error();
                const html = new DOMParser().parseFromString(await r.text(),'text/html');
                const tabla = html.querySelector('#resultados-persona');
                if (!tabla) throw Error();
                if (token.signal.aborted) return;
                document.querySelector('#resultados-persona').replaceWith(tabla);
                history.replaceState(null,'',url);
                for (const enlace of document.querySelectorAll('[data-vista-docente],[data-filtro-consulta]')) {
                    const destino=new URL(enlace.href);
                    if (form.buscar.value) destino.searchParams.set('buscar',form.buscar.value);
                    else destino.searchParams.delete('buscar');
                    enlace.href=destino;
                }
                aviso.textContent = '';
            } catch {
                if (!token.signal.aborted) aviso.textContent = 'No se pudo actualizar la lista. Pulsa Buscar para reintentar.';
            }
        },180);
    });
    document.addEventListener('click', e => {
        const fila=e.target.closest('tr[data-ficha]');
        if (!fila) return;
        document.querySelector('.seleccionada')?.classList.remove('seleccionada');
        fila.classList.add('seleccionada');
    });
    document.addEventListener('dblclick',e => {
        const enlace=e.target.closest('tr[data-ficha]')?.querySelector('a');
        if (enlace && !e.target.closest('a')) location.assign(enlace.href);
    });
})();
