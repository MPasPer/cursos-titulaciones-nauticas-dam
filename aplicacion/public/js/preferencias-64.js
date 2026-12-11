(() => {
    if (window.favmPreferencias) return;
    const {url, pantalla, token} = document.currentScript.dataset;
    const datos = fetch(url + '?' + new URLSearchParams({pantalla}), {headers: {Accept: 'application/json'}})
        .then(r => r.ok ? r.json() : null).then(d => {
            if (d) document.documentElement.dataset.tema = d.tema;
            return d;
        }).catch(() => null);
    let ultima = Promise.resolve();
    function guardar(selector, orden, estado) {
        ultima = ultima.then(async () => {
            if (!(await datos)?.editable) return;
            const r = await fetch(url, {method: 'POST', headers: {'X-CSRF-TOKEN': token, Accept: 'application/json'},
                body: new URLSearchParams({pantalla, selector, orden})});
            if (!r.ok) throw Error();
        }).catch(() => { estado.textContent = 'No se ha podido guardar el orden elegido.'; });
    }
    window.favmPreferencias = {datos, guardar};
})();