(() => {
    for (const dialog of document.querySelectorAll('main dialog')) {
        let volver = dialog.querySelector('[data-volver]');
        if (!volver && dialog.querySelector('[data-cerrar]')) {
            volver = document.createElement('button');
            volver.type = 'button';
            volver.dataset.volver = '';
            volver.dataset.icono = 'volver';
            volver.textContent = 'Volver a la ficha del Acta';
            dialog.prepend(volver);
        }
        volver?.classList.add('volver-acta');
    }
    for (const origen of document.querySelectorAll('select[name="origen_oficial"]')) {
        const fuente = origen.form?.querySelector('[data-fuente-oficial]');
        if (!fuente) continue;
        const actualizar = () => { fuente.disabled = origen.value !== '1'; };
        origen.addEventListener('change', actualizar);
        origen.form.addEventListener('reset', () => queueMicrotask(actualizar));
        actualizar();
    }
})();
