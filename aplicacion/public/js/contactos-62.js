(() => {
    const form = document.getElementById('ficha-persona');
    if (!form) return;
    const selectores = [...form.querySelectorAll('[data-destino]')];
    function destinos() {
        for (const selector of selectores) {
            const elegido = selector.value || selector.dataset.restaurar;
            selector.querySelectorAll('[data-extra]').forEach(opcion => opcion.remove());
            for (const fila of form.querySelectorAll('[data-fila-contacto]')) {
                const valor = fila.querySelector('[data-valor]').value.trim();
                if (!valor || fila.dataset.clase === 'direccion') continue;
                const opcion = new Option(valor, 'extra_' + fila.dataset.clase + '_' + fila.dataset.indice);
                opcion.dataset.extra = '1';
                selector.add(opcion);
            }
            if ([...selector.options].some(opcion => opcion.value === elegido)) selector.value = elegido;
            delete selector.dataset.restaurar;
        }
    }
    for (const bloque of form.querySelectorAll('[data-grupo-contacto]')) {
        const lista = bloque.querySelector('[data-filas]');
        const modelo = bloque.querySelector('template');
        let indice = Math.max(-1,...[...lista.children].map(fila => Number(fila.dataset.indice))) + 1;
        bloque.querySelector('[data-agregar]').addEventListener('click', () => {
            const copia = modelo.content.cloneNode(true);
            const fila = copia.firstElementChild;
            for (const nodo of [fila,...fila.querySelectorAll('*')]) {
                for (const attr of [...nodo.attributes]) {
                    if (attr.value.includes('__fila__')) nodo.setAttribute(attr.name,attr.value.replaceAll('__fila__',String(indice)));
                }
                for (const attr of ['id','aria-controls']) {
                    if (nodo.hasAttribute(attr)) nodo.setAttribute(attr,nodo.getAttribute(attr)+'-'+indice);
                }
            }
            indice++;
            lista.append(copia);
            fila.dispatchEvent(new CustomEvent('selectores:iniciar',{bubbles:true}));
            fila.querySelector('[data-valor]').focus();
        });
        bloque.addEventListener('click', evento => {
            if (evento.target.closest('[data-retirar]')) {
                evento.target.closest('[data-fila-contacto]').remove();
                destinos();
                form.dispatchEvent(new Event('change',{bubbles:true}));
            }
        });
        bloque.addEventListener('input', destinos);
    }
    destinos();
})();
