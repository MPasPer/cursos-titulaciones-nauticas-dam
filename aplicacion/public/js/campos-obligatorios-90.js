(() => {
    const pie = document.getElementById('leyenda-campos');
    if (!pie) return;

    function reglasCondicionales(form) {
        const segundo = form.elements.namedItem('segundo_apellido');
        const ausencia = form.elements.namedItem('sin_segundo_apellido');
        if (segundo && ausencia && segundo.required === ausencia.checked) segundo.required = !ausencia.checked;
        const fuente = form.elements.namedItem('referencia_origen');
        const oficial = form.elements.namedItem('origen_oficial');
        if (fuente && oficial && fuente.required !== (oficial.value === '1')) fuente.required = oficial.value === '1';
    }

    function actualizar() {
        for (const form of document.forms) reglasCondicionales(form);
        for (const control of document.querySelectorAll('input,select,textarea')) {
            if (control.type === 'hidden') continue;
            if (control.hasAttribute('data-fecha-ciclo')) {
                const tipo = control.closest('tr').querySelector('[data-selector] select[name]');
                const codigo = tipo?.selectedOptions[0]?.dataset.codigo;
                const necesaria = codigo === '2220000001' || codigo === '2220000002';
                if (control.required !== necesaria) control.required = necesaria;
                continue;
            }
            const grupo = control.matches('[data-selector] select[name]') && control.closest('[data-selector]');
            if (grupo) continue; // El componente ya identifica el campo en su leyenda.
            const etiqueta = control.labels?.[0];
            const anterior = control._marcaRequerida;
            if (!control.required || control.matches(':disabled')) {
                if (anterior) { anterior.remove(); delete control._marcaRequerida; }
                continue;
            }
            if (anterior?.isConnected || etiqueta?.querySelector('[data-marca-requerida]')) continue;
            if (etiqueta && [...etiqueta.childNodes].some(n => n.nodeType === 3 && n.textContent.trim().endsWith('*'))) continue;
            const marca = document.createElement('span');
            marca.dataset.marcaRequerida = '';
            marca.textContent = ' * ';
            marca.title = 'Campo obligatorio';
            control._marcaRequerida = marca;
            if (etiqueta && !etiqueta.contains(control)) etiqueta.append(marca);
            else control.before(marca);
        }
        pie.hidden = !document.querySelector('[data-marca-requerida],input:required,select:required,textarea:required');
    }

    actualizar();
    document.addEventListener('change', actualizar);
    new MutationObserver(actualizar).observe(document.body, {
        subtree:true,childList:true,attributes:true,attributeFilter:['required','disabled']
    });
})();
