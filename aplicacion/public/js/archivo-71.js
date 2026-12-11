function iniciarArchivo100(root) {
    const dialogo=root.querySelector('#dialogo-clase');
    const form=root.querySelector('#crear-clase');
    const cancelar=root.querySelector('#cancelar-documento');
    const alta=root.querySelector('#adjuntar-documento');
    const lista=root.querySelector('#documentos-guardados');
    const estado=root.querySelector('#aviso-archivo');
    if(!alta || alta.dataset.iniciado)return;
    alta.dataset.iniciado='1';
    let enviando=false;
    let pendiente=false;
    const enFicha=root.closest?.('#adjuntar100');
    if(enFicha){
        const editar=()=>{pendiente=true;};
        alta.addEventListener('reset',()=>{pendiente=false;});
        alta.addEventListener('input',editar);
        alta.addEventListener('change',editar);
        root.estadoAdjuntoActa=()=>({enviando,pendiente});
    }
    alta.addEventListener('submit',async evento=>{
        evento.preventDefault();
        if(enviando)return;
        const datos=new FormData(alta);
        // Bloquear sólo este formulario mientras se conserva el archivo seleccionado.
        const habilitados=Array.from(alta.elements).filter(c=>!c.disabled);
        enviando=true;
        habilitados.forEach(c=>c.disabled=true);
        estado.textContent='Guardando documento…';
        try{
            const respuesta=await fetch(alta.action,{
                method:'POST',body:datos,headers:{Accept:'application/json','X-FAVM-Adjunto':'1'},credentials:'same-origin'
            });
            const resultado=await respuesta.json().catch(()=>null);
            if(!respuesta.ok || !resultado?.registro){
                const errores=Object.values(resultado?.errors || {}).flat();
                estado.textContent=errores.join(' ') || (respuesta.status===413?'El archivo supera el límite de subida.':
                    respuesta.status===419?'La sesión ha caducado. Vuelve a identificarte.':
                    respuesta.status===403 || respuesta.status===404?'La cuenta no tiene acceso al archivo documental de este registro.':
                    'No se ha podido confirmar el guardado. Código HTTP '+respuesta.status+'.');
                return;
            }
            const nuevo=document.createElement('template');
            nuevo.innerHTML=resultado.registro;
            const fila=nuevo.content.firstElementChild;
            if(!fila || fila.dataset.documentoId!==String(resultado.id))throw new Error();
            lista.querySelector('[data-lista-vacia]')?.remove();
            const anterior=Array.from(lista.children).find(el=>el.dataset.documentoId===String(resultado.id));
            if(anterior)anterior.replaceWith(fila);
            else lista.prepend(fila);
            alta.reset();
            alta.elements.token.defaultValue=resultado.siguiente_token;
            alta.elements.nombre.value='';
            estado.textContent='Documento guardado.';
            pendiente=false;
            if(enFicha)root.dispatchEvent(new Event('documento-guardado',{bubbles:true}));
        }catch{
            estado.textContent='No se ha podido confirmar el guardado. Puedes reintentarlo con el mismo archivo.';
        }finally{
            habilitados.forEach(c=>c.disabled=false);
            enviando=false;
        }
    });
    cancelar.onclick=()=>{
        if(!confirm('¿Descartar este documento?'))return;
        cancelar.form.reset();
        pendiente=false;
        if(enFicha){root.dispatchEvent(new Event('documento-cancelado',{bubbles:true}));return;}
        const bloque=cancelar.closest('details');
        bloque.open=false;
        bloque.querySelector('summary').focus();
    };
    const aviso=form.querySelector('[role=alert]');
    root.querySelector('#abrir-clase').onclick=()=>dialogo.showModal();
    root.querySelector('#cancelar-clase').onclick=()=>dialogo.close();
    dialogo.addEventListener('close',()=>{form.reset();aviso.textContent='';});
    form.addEventListener('submit',async e=>{
        e.preventDefault();
        const boton=e.submitter;
        boton.disabled=true;
        try {
            const respuesta=await fetch(form.action,{method:'POST',body:new FormData(form),headers:{Accept:'application/json'}});
            form.elements.password.value='';
            if (!respuesta.ok) {
                const datos=await respuesta.json().catch(()=>({}));
                aviso.textContent=Object.values(datos.errors || {}).flat().join(' ') || (respuesta.status===429?'Espera un minuto antes de volver a intentarlo.':'No se pudo autorizar la nueva clase.');
                return;
            }
            const clase=await respuesta.json();
            const selector=root.querySelector('select[name=clase]');
            if(enFicha)selector.add(new Option(clase.nombre,clase.id,true,true));
            selector.dispatchEvent(new CustomEvent('opcion-creada',{detail:clase}));
            dialogo.close();
        } catch {aviso.textContent='No se ha podido confirmar la operación.';}
        finally {boton.disabled=false;}
    });
}
if(!document.querySelector('#adjuntar100'))iniciarArchivo100(document);
