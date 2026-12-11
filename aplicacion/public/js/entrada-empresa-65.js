(async () => {
    const enlace = document.getElementById('lista-empresas');
    const formulario = document.getElementById('entrada-empresa');
    const estado = document.getElementById('estado-empresas');
    try {
        const respuesta = await fetch(enlace.href, {headers: {Accept: 'application/json'}});
        if (!respuesta.ok) throw Error();
        const empresas = await respuesta.json();
        for (const empresa of empresas) formulario.elements.empresa.add(new Option(empresa.nombre, empresa.codigo));
        formulario.elements.empresa.disabled = empresas.length === 0;
        formulario.querySelector('button').disabled = empresas.length === 0;
        if (!empresas.length) estado.textContent = 'No hay empresas disponibles para el acceso.';
        enlace.hidden = true;
    } catch {
        estado.textContent = 'Usa el enlace para volver a consultar las empresas.';
    }
})();