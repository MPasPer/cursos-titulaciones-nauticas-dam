(() => {
    const form = document.getElementById('ficha-persona');
    let changed = false;
    form.addEventListener('input', event => {
        if (event.target.name) changed = true;
    });
    form.addEventListener('change', event => {
        if (event.target.name) changed = true;
    });
    form.addEventListener('submit', event => {
        if (event.submitter?.value === 'identificar') {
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
