(() => {
    const form = document.getElementById('empresa66');
    const aviso = document.getElementById('aviso66');
    const reintentar = document.getElementById('reintentar66');
    async function cargar() {
        const lista = form.elements.empresa;
        const continuar = form.querySelector('button');
        lista.disabled = continuar.disabled = true;
        reintentar.hidden = true;
        aviso.textContent = 'Cargando empresas…';
        try {
            const respuesta = await fetch(form.dataset.lista, {headers:{Accept:'application/json'},cache:'no-store'});
            if (!respuesta.ok) throw Error();
            const empresas = await respuesta.json();
            lista.replaceChildren(new Option('Selecciona la empresa',''));
            for (const e of empresas) lista.add(new Option(e.nombre,e.codigo));
            lista.value = empresas.some(e => e.codigo === form.dataset.previa) ? form.dataset.previa :
                empresas.length === 1 ? empresas[0].codigo : '';
            lista.disabled = continuar.disabled = empresas.length === 0;
            aviso.textContent = empresas.length ? '' : 'No hay empresas activas para el acceso.';
        } catch {
            aviso.textContent = 'No se ha podido cargar la lista de empresas.';
            reintentar.hidden = false;
        }
    }
    const estado = document.getElementById('recursos66');
    const comprobar = document.getElementById('comprobar66');
    async function recursos() {
        comprobar.disabled = true;
        estado.textContent = 'Comprobando la conexión y el catálogo…';
        try {
            const r = await fetch(estado.dataset.url,{headers:{Accept:'application/json'},cache:'no-store'});
            if (!r.ok || !(await r.json()).disponible) throw Error();
            estado.textContent = 'Aplicación, conexión y catálogo disponibles.';
        } catch {
            estado.textContent = 'Revisa los servicios con el lanzador local y vuelve a comprobar.';
        } finally { comprobar.disabled = false; }
    }
    async function mostrarTitulos() {
        const listado = document.getElementById('titulos66');
        try {
            const r = await fetch(listado.dataset.url,{headers:{Accept:'application/json'},cache:'no-store'});
            if (!r.ok) throw Error();
            const titulos = await r.json();
            listado.replaceChildren();
            for (const t of titulos) {
                const li = document.createElement('li');
                li.textContent = t.nombre + ' · ' + t.abreviatura;
                listado.append(li);
            }
        } catch {
            listado.textContent = 'Catálogo de titulaciones temporalmente no disponible.';
        }
    }
    mostrarTitulos();
    if (form && form.dataset.cargada !== '1') cargar();
    reintentar?.addEventListener('click',cargar);
    comprobar.addEventListener('click',() => { recursos(); mostrarTitulos(); });
    recursos();
})();