(() => {
    const menu = document.querySelector('.menu-principal');
    const grupos = [...menu.querySelectorAll('details')];
    const cerrar = grupo => {
        grupo.querySelectorAll('details[open]').forEach(hijo => hijo.open = false);
        grupo.open = false;
    };
    for (const grupo of grupos) {
        grupo.addEventListener('pointerenter', evento => {
            if (evento.pointerType === 'mouse') {
                for (const otro of grupos) {
                    if (otro.parentNode === grupo.parentNode && otro !== grupo) cerrar(otro);
                }
                grupo.open = true;
            }
        });
        grupo.addEventListener('pointerleave', evento => {
            if (evento.pointerType === 'mouse' && !grupo.contains(document.activeElement)) cerrar(grupo);
        });
    }
    document.addEventListener('pointerdown', evento => {
        if (!menu.contains(evento.target)) grupos.forEach(cerrar);
    });
    menu.addEventListener('focusout', evento => {
        if (!menu.contains(evento.relatedTarget)) grupos.forEach(cerrar);
    });
    menu.addEventListener('keydown', evento => {
        if (evento.key !== 'Escape') return;
        const grupo = evento.target.closest('details[open]');
        if (grupo) {
            cerrar(grupo);
            grupo.querySelector('summary').focus();
            evento.preventDefault();
        }
    });
})();
