(() => {
    const form = document.getElementById('alta88');
    if (!form) return;
    for (const campo of ['codigo', 'referencia']) {
        const input = form.elements[campo];
        const aviso = document.getElementById('aviso-' + campo);
        let version = 0;
        input.addEventListener('input', () => {
            version++;
            input.setCustomValidity('');
            aviso.hidden = true;
        });
        input.addEventListener('blur', async () => {
            const turno = ++version;
            const valor = input.value.trim();
            if (!valor) return;
            const url = new URL(form.dataset.comprobar, location.href);
            url.searchParams.set(campo, valor);
            let error = '', mensaje;
            try {
                const r = await fetch(url, {headers: {Accept: 'application/json'}, cache: 'no-store'});
                if (!r.ok) throw Error();
                error = (await r.json()).errores[campo] || '';
                mensaje = error;
            } catch {
                mensaje = '';
            }
            if (version !== turno || input.value.trim() !== valor) return;
            input.setCustomValidity(error);
            aviso.className = error ? 'error' : '';
            aviso.textContent = mensaje;
            aviso.hidden = !mensaje;
        });
    }
    const filas = document.getElementById('filas-fechas');
    const modelo = document.getElementById('modelo-fecha');
    const filtro = document.querySelector('#filtro-fechas input');
    const criterio = document.querySelector('#criterio-fechas select');
    const normal = s => s.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase();
    function campos(fila) {
        const tipo = fila.querySelector('select[name]')?.selectedOptions?.[0]?.textContent || fila.cells[0].textContent;
        const fecha = fila.querySelector('[type=date]').value;
        return {tipo, fecha, descripcion: fila.cells[2].querySelector('input').value};
    }
    function buscar() {
        const palabras=normal(filtro.value.trim()).split(/\s+/);
        for(const fila of filas.rows){
            const r=campos(fila);
            const texto=normal([r.tipo,r.fecha,r.fecha.split('-').reverse().join('/'),r.descripcion].join(' '));
            fila.hidden=!palabras.every(p=>texto.includes(p));
        }
    }
    for (const [id,label,control] of [['buscar-fechas','filtro-fechas',filtro],['orden-fechas','criterio-fechas',criterio]]) {
        const boton = document.getElementById(id);
        boton.onclick = () => {
            const caja = document.getElementById(label);
            caja.hidden = !caja.hidden;
            boton.setAttribute('aria-expanded', String(!caja.hidden));
            if (!caja.hidden) {
                control.focus();
                if (control === criterio) criterio.onchange();
            }
            else if (control === filtro) { filtro.value=''; buscar(); }
        };
    }
    filtro.oninput = buscar;
    criterio.onchange = () => {
        for (const fila of [...filas.rows].sort((a,b)=>campos(a)[criterio.value].localeCompare(campos(b)[criterio.value],'es'))) filas.append(fila);
    };
    let indice = Math.max(-1,...Array.from(filas.querySelectorAll('select[name]'),s=>Number(s.name.match(/\[(\d+)\]/)[1]))) + 1;
    const agregar = document.getElementById('agregar-fecha');
    agregar.disabled = !modelo.content.querySelector('select[name] option[value]:not([value=""])');
    agregar.onclick = () => {
        const fila = modelo.content.firstElementChild.cloneNode(true);
        for (const c of fila.querySelectorAll('[name]')) c.name = c.name.replace('INDICE',indice);
        for (const el of fila.querySelectorAll('[id]')) el.id += '-' + indice;
        for (const el of fila.querySelectorAll('[aria-controls]')) el.setAttribute('aria-controls',el.getAttribute('aria-controls') + '-' + indice);
        const selector = fila.querySelector('[data-selector]');
        const preferido = selector.dataset.previo;
        const lista = selector.querySelector('select[name]');
        if (preferido && [...filas.querySelectorAll('select[name]')].some(s => s.value === preferido)) {
            lista.querySelectorAll('option').forEach(o=>{ if (o.value===preferido) o.remove(); });
            selector.dataset.previo = '';
        }
        if (lista.options.length <= 1) return;
        selector.dataset.campo = 'tipo_fecha_acta';
        indice++;
        filtro.value = ''; buscar();
        filas.append(fila);
        fila.dispatchEvent(new Event('selectores:iniciar',{bubbles:true}));
        lista.focus();
        lista.dispatchEvent(new Event('input',{bubbles:true}));
    };
    filas.onclick = e => {
        const boton = e.target.closest('[data-quitar-fila]');
        if (!boton) return;
        const fila = boton.closest('tr');
        fila.remove();
        form.elements.solicitud.dispatchEvent(new Event('input',{bubbles:true}));
    };
    form.addEventListener('invalid', e => {
        const fila = e.target.closest('#filas-fechas tr');
        if (fila?.hidden) { filtro.value = ''; buscar(); }
    }, true);
})();
