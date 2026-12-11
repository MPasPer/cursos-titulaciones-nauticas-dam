(() => {
    const form = document.getElementById('ficha-persona');
    const apellido = form.elements.segundo_apellido;
    const ausencia = form.elements.sin_segundo_apellido;
    if (ausencia) {
        const ajustar = () => { apellido.disabled = ausencia.checked; apellido.required = !ausencia.checked; };
        ausencia.addEventListener('change', ajustar);
        ajustar();
        const destinos = form.querySelectorAll('[data-destino]');
        for (const campo of ['telefono','correo']) {
            const actualizar = () => {
                for (const selector of destinos) {
                    const opcion = selector.querySelector('[value="nuevo_' + campo + '"]');
                    opcion.disabled = !form.elements[campo].value.trim();
                    if (opcion.disabled && opcion.selected) selector.value = '';
                }
            };
            form.elements[campo].addEventListener('input', actualizar);
            actualizar();
        }
    }
    let changed = false;
    form.addEventListener('input', event => {
        if (event.target.name) changed = true;
    });
    form.addEventListener('change', event => {
        if (event.target.name) changed = true;
    });
    form.addEventListener('submit', event => {
        if (event.submitter?.textContent.trim() === 'Confirmar alta de Persona') {
            const valores = new FormData(form);
            const nombre = [valores.get('nombre'), valores.get('primer_apellido'), valores.get('segundo_apellido')].filter(Boolean).join(' ');
            if (!window.confirm('¿Confirmas el alta de ' + nombre + ' con documento ' + (valores.get('numero_documento') || 'pendiente') + '?')) {
                event.preventDefault();
                return;
            }
        }
        changed = false;
    });
    window.addEventListener('beforeunload', event => {
        if (changed) {
            event.preventDefault();
            event.returnValue = '';
        }
    });
    document.getElementById('imprimir')?.addEventListener('click', () => window.print());
})();
