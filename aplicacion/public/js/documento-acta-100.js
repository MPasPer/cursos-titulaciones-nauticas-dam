(() => {
    const modal=document.querySelector('#adjuntar100');
    if(!modal)return;
    const contenido=modal.querySelector('[data-archivo100]');
    const estado=modal.querySelector('[data-carga100]');
    let guardado=false, numero=0;
    async function abrir(){
        const apertura=++numero;
        guardado=false;
        modal.showModal();
        iniciarArchivo100(contenido);
        const selector=contenido.querySelector('select[name=clase]');
        if(contenido.dataset.clasesUrl){
            try {
                const r=await fetch(contenido.dataset.clasesUrl,{headers:{Accept:'application/json'},cache:'no-store'});
                if(!r.ok)throw new Error('HTTP '+r.status);
                const tipos=await r.json();
                if(apertura!==numero)return;
                selector.replaceChildren(new Option('Selecciona la clase',''),...tipos.map(t=>new Option(t.nombre,t.id)));
                delete contenido.dataset.clasesUrl;
            }catch{estado.textContent='No se han podido consultar las clases documentales. Cierra y vuelve a abrir el diálogo para reintentar.';return;}
        }
        estado.textContent=selector.options.length>1?'':'Añade una clase documental para poder guardar el archivo.';
        contenido.querySelector('[name=nombre]').focus();
    }
    function cerrar(){
        const actual=contenido.estadoAdjuntoActa?.();
        if(actual?.enviando || (actual?.pendiente && !confirm('¿Descartar los cambios del documento?')))return;
        contenido.querySelectorAll('form').forEach(f=>f.reset());
        
        numero++;
        modal.close();
        if(!guardado)return;
        queueMicrotask(()=>{
            const acciones=document.querySelector('.acciones70');
            if(acciones && !acciones.hidden){
                const aviso=document.querySelector('[data-confirmacion100]');
                aviso.hidden=false;aviso.textContent='Documento guardado. Actualiza la ficha después de resolver los cambios pendientes.';
            }else location.reload();
        });
    }
    document.querySelectorAll('[data-adjuntar99]').forEach(b=>b.onclick=abrir);
    modal.querySelector('[data-fin-adjunto100]').onclick=cerrar;
    modal.addEventListener('cancel',e=>{if(e.target===modal){e.preventDefault();cerrar();}});
    modal.addEventListener('documento-guardado',()=>guardado=true);
    modal.addEventListener('documento-cancelado',cerrar);
})();
