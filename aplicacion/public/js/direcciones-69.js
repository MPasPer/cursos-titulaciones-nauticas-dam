(() => {
    const form=document.querySelector('#ficha-persona'), url=document.currentScript.dataset.postales;
    let carga;
    function vecino(input,key) {
        const name=input.name.startsWith('dir_') ? 'dir_'+key : input.name.replace(/\[[^\]]+\]$/, '['+key+']');
        return form.elements.namedItem(name);
    }
    form.addEventListener('input', async ({target}) => {
        if (target.name==='direccion' || target.matches('[data-clase=direccion] [data-valor]')) {
            const pais=target.name==='direccion' ? form.elements.dir_pais : vecino(target,'pais');
            if (pais && target.value.trim() && !pais.value) {pais.value='España';pais.dataset.propuesto='1';}
            if (pais && !target.value.trim() && pais.dataset.propuesto && pais.value==='España') {pais.value='';delete pais.dataset.propuesto;}
        }
        if (!target.name?.endsWith('[codigo_postal]') && target.name!=='dir_codigo_postal') return;
        target.parentElement.querySelector('[data-municipios]')?.remove();
        const cp=target.value.trim(),pais=vecino(target,'pais');
        if (!/^\d{5}$/.test(cp) || !['','es','españa','espana'].includes(pais.value.trim().toLowerCase())) return;
        const localidad=vecino(target,'localidad'), provincia=vecino(target,'provincia');
        const previos=[localidad.value,provincia.value,pais.value];
        try {
            carga ??= fetch(url).then(r=>{if(!r.ok)throw Error();return r.json()});
            const opciones=(await carga)[cp] || [];
            if (target.value.trim()!==cp || !opciones.length || [localidad.value,provincia.value,pais.value].some((v,i)=>v!==previos[i])) return;
            function aplicar(par) {localidad.value=par[0];provincia.value=par[1];pais.value='España';}
            if (opciones.length===1 && !localidad.value && !provincia.value) aplicar(opciones[0]);
            else {
                const select=document.createElement('select');select.dataset.municipios='1';select.setAttribute('aria-label','Elegir localidad del código postal');
                select.add(new Option('Elegir localidad…',''));
                opciones.forEach((par,i)=>select.add(new Option(par.join(' · '),String(i))));
                select.addEventListener('change',()=>{if(select.value!=='')aplicar(opciones[Number(select.value)])});
                target.parentElement.append(select);
            }
        } catch { carga=null; }
    });
})();
