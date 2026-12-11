(() => {
    'use strict';
    const texto = valor => valor.normalize('NFD').replace(/\p{M}/gu, '').toLocaleLowerCase('es').trim();
    const compararNombre = new Intl.Collator('es', { sensitivity: 'base' });
    const compararNumero = new Intl.Collator('es', { numeric: true });

    for (const bloque of document.querySelectorAll('[data-selector]')) {
        const lista = bloque.querySelector('select[name]');
        const filtro = bloque.querySelector('[data-buscar]');
        const orden = bloque.querySelector('[data-ordenar]');
        const estado = bloque.querySelector('[data-estado]');
        const padre = lista.form.elements.namedItem(bloque.dataset.depende || '');
        const opciones = Array.from(lista.options).slice(1);

        const quitar = bloque.querySelector('[data-quitar]');
        const pendiente = lista.options[0].textContent.trim();

        let elegido = bloque.dataset.previo;

        function actualizar() {
            const bloqueado = Boolean(bloque.dataset.depende)
                && (!padre || padre.matches(':disabled') || !padre.value);
            bloque.disabled = bloqueado;
            const disponibles = bloqueado ? [] : opciones.filter(o => !padre || o.dataset.padre === padre.value);
            if (!disponibles.some(o => o.value === elegido)) elegido = '';
            const buscar = texto(filtro.value);
            const modo = orden?.value || bloque.dataset.orden;
            const visibles = disponibles.filter(o => texto(o.textContent).includes(buscar));
            visibles.sort((a, b) => {
                let resultado;
                if (modo === 'nombre') resultado = compararNombre.compare(a.textContent, b.textContent);
                else if (modo === 'codigo') resultado = compararNumero.compare(a.dataset.codigo, b.dataset.codigo);
                else resultado = Number(a.dataset.orden) - Number(b.dataset.orden);
                return resultado || compararNumero.compare(a.value, b.value);
            });
            const actual = disponibles.find(o => o.value === elegido);
            const fuera = actual && !visibles.includes(actual);
            lista.replaceChildren(...visibles);
            for (const o of visibles) o.hidden = false;
            if (fuera) {
                actual.hidden = true;
                lista.append(actual);
            }
            lista.selectedIndex = -1;
            if (elegido) lista.value = elegido;
            if (quitar) {
                quitar.hidden = !elegido;
            }
            estado.textContent = bloqueado ? bloque.dataset.aviso
                : (visibles.length ? (quitar && !elegido ? pendiente : '') : 'Sin coincidencias.')
                    + (fuera ? ' Selección conservada: ' + actual.textContent.trim() : '');
        }
        lista.addEventListener('change', () => {
            elegido = lista.value;
            for (const opcion of lista.querySelectorAll('option[hidden]')) opcion.remove();
            if (quitar) quitar.hidden = !elegido;
            estado.textContent = '';
        });
        quitar?.addEventListener('click', () => {
            elegido = '';
            filtro.value = '';
            actualizar();
            lista.dispatchEvent(new Event('change', { bubbles: true }));
            estado.textContent = pendiente;
            filtro.focus();
        });
        filtro.addEventListener('keydown', event => {
            if (event.key === 'ArrowDown' && !bloque.disabled && lista.options.length) {
                event.preventDefault();
                lista.focus();
            }
        });
        filtro.addEventListener('input', actualizar);
        orden?.addEventListener('change', actualizar);
        padre?.addEventListener('change', () => { elegido = ''; filtro.value = ''; actualizar(); });
        actualizar();
    }
})();
