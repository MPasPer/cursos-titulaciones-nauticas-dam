(() => {
    const titulo=document.querySelector('.pantalla70');
    if (titulo && !titulo.textContent.trim()) titulo.textContent=document.title.split(' · ')[0];
    const salir=document.querySelector('#salir70');
    if (!salir || salir.dataset.cierreListo) return;
    salir.dataset.cierreListo='1';
    const menu=document.querySelector('#menu70');
    async function cargarMenu(){
        if (!menu.querySelector('nav')) {
            try {
                const r=await fetch(menu.dataset.url,{cache:'no-store'});
                if(!r.ok)return;
                const doc=new DOMParser().parseFromString(await r.text(),'text/html');
                const nav=doc.querySelector('nav.menu-principal');
                if(!nav)return;
                menu.replaceChildren(nav);
                for(const asset of doc.querySelectorAll('link[rel=stylesheet],script[src]')){
                    const url=new URL(asset.href||asset.src,location.href);
                    if(url.origin!==location.origin)continue;
                    if([...document.querySelectorAll('link[rel=stylesheet],script[src]')].some(item=>(item.href||item.src)===url.href))continue;
                    const el=document.createElement(asset.tagName);
                    if(el.tagName==='LINK'){el.rel='stylesheet';el.href=url.href;}else el.src=url.href;
                    document.head.append(el);
                }
            } catch {return;}
        }
        if(matchMedia('(max-width:750px)').matches) {
            const d=document.createElement('details'),label=document.createElement('summary');
            label.textContent='Menú principal';d.append(label,...menu.childNodes);menu.replaceChildren(d);
        }
    }
    cargarMenu();
    document.addEventListener("invalid",e=>abrir(e.target),true);
    let enviando=false;
    const cambios=new Set();
    const versiones=new WeakMap();
    const acciones=document.querySelector('.acciones70');
    const guardarBarra=document.querySelector('#guardar70'),descartarBarra=document.querySelector('#descartar70');
    const guardable=b=>/guardar|confirmar alta|crear tipo|crear acta en borrador|dar de alta como instructor/i.test(b.textContent||b.value);
    const fichaPersona=document.querySelector('form[data-acciones-persona]');
    const guardarPersona=document.getElementById('guardar-persona');
    const cancelarPersona=document.getElementById('cancelar-persona');
    const boton=f=>fichaPersona && f===fichaPersona ? guardarPersona : Array.from(f.querySelectorAll('button:not([type]),button[type=submit],input[type=submit]')).find(b=>!b.disabled && guardable(b));
    let activo=null;
    const formularios=Array.from(document.forms).filter(f=>f.method==='post' && f!==salir && boton(f));
    const consultaGuardada=formularios.find(f=>f.hasAttribute('data-consulta-guardada'));
    // Los selectores pueden enviar un valor vacío auxiliar junto a su selección.
    function valoresConsulta(f) {
        const datos=new FormData(f);
        const campos=['nombre','primer_apellido','segundo_apellido','titulo_id','contacto_solicitud','pendiente','estado','resultado'];
        return JSON.stringify(campos.map(campo=>datos.getAll(campo).filter(v=>v!=='').at(-1) || ''));
    }
    const bases=new WeakMap();
    function valores(f) {
        return JSON.stringify([...new FormData(f)].filter(([k])=>k!=='_token').map(([k,v])=>
            [k,v instanceof File ? [v.name,v.size,v.lastModified && v.name ? v.lastModified : 0] : v]));
    }
    for(const f of document.forms) if(f.method==='post') bases.set(f,valores(f));
    let baseConsulta;
    function consultaModificada() {
        return consultaGuardada && (consultaGuardada.hasAttribute('data-revisar') || valoresConsulta(consultaGuardada)!==baseConsulta);
    }
    if (consultaGuardada) {
        baseConsulta=valoresConsulta(consultaGuardada);
        consultaGuardada.addEventListener('submit',e=>{
            if (!consultaModificada() || consultaGuardada.dataset.enviada) {e.preventDefault();return;}
            consultaGuardada.dataset.enviada='1';
            guardarBarra.disabled=true;
        });
        if (consultaGuardada.hasAttribute('data-revisar')) cambios.add(consultaGuardada);
        window.addEventListener('pageshow',()=>{
            delete consultaGuardada.dataset.enviada;
            actualizar();
        });
    }
    function actualizar(){
        if (consultaGuardada) {
            const local=consultaGuardada.querySelector('[data-guardar-consulta]');
            if (local && local.type==='submit') local.disabled=!consultaModificada() || !!consultaGuardada.dataset.enviada;
        }
        acciones.hidden=!fichaPersona && !cambios.size;
        descartarBarra.hidden=acciones.hidden;
        descartarBarra.disabled=!cambios.size;
        if(cancelarPersona) cancelarPersona.disabled=!cambios.size;
        guardarBarra.hidden=!fichaPersona && ![...cambios].some(f=>boton(f));
        guardarBarra.disabled=!cambios.size || guardarBarra.hidden || enviando;

    }
    const conError=document.querySelector('[data-pendiente-70]');
    if(conError && conError.form)cambios.add(conError.form);
    actualizar();
    document.addEventListener('focusin',e=>{if(formularios.includes(e.target.form))activo=e.target.form;});
    descartarBarra.onclick=()=>{
        if(window.confirm('¿Descartar los cambios pendientes de esta pantalla?')) {
            window.addEventListener('beforeunload',event=>event.stopImmediatePropagation(),{capture:true,once:true});
            location.replace(location.href);
        }
    };
    if(cancelarPersona) cancelarPersona.onclick=()=>descartarBarra.click();
    guardarBarra.onclick=()=>{
        if(enviando || !cambios.size)return;
        const adjunto=document.querySelector('#adjuntar-documento');
        if(adjunto && cambios.has(adjunto)){
            adjunto.requestSubmit();
            return;
        }
        if(cambios.size>1){guardarPendientes(false);return;}
        const f=Array.from(cambios)[0] || activo || formularios[0];
        if(!f)return;
        if(!cambios.size && !activo && formularios.length>1){
            errorEn(formularios[0],'Elige el apartado que deseas guardar.');return;
        }
        const b=boton(f);
        if(!b){errorEn(f,'Confirma la operación con la acción propia del formulario.');return;}
        abrir(b);
        for(const input of f.elements) if(input.willValidate && !input.validity.valid) abrir(input);
        f.requestSubmit(b);
    };
    function control(e) {
        const f=e.target.form;
        if (f && f===consultaGuardada && !consultaModificada()) {
            cambios.delete(f);actualizar();return;
        }
        if (!f || f===salir || f.method!=='post' || !e.target.name) return;
        const dialogo=f.closest?.('dialog');
        if(dialogo && !dialogo.open)return;
        const pendiente=f.querySelector('[data-pendiente-70]') || f.hasAttribute('data-revisar');
        if(valores(f)===bases.get(f) && !pendiente) cambios.delete(f);
        else cambios.add(f);
        versiones.set(f,(versiones.get(f)||0)+1);
        actualizar();
    }
    document.addEventListener('reset',e=>{
        const f=e.target;
        if(f.method!=='post')return;
        queueMicrotask(()=>{
            if(e.defaultPrevented)return;
            bases.set(f,valores(f));
            cambios.delete(f);
            actualizar();
        });
    });
    document.addEventListener('input',control);
    document.addEventListener('change',control);
    for(const input of document.querySelectorAll('#ficha-persona :is(input:not([type=hidden]),textarea,select)')) {
        if(document.querySelector('#ficha-persona [name=revision]')?.value && !input.closest('.nuevo70') && input.value && !['checkbox','radio','button'].includes(input.type)) input.dataset.registrado='';
    }
    const dialog=document.createElement('dialog');
    dialog.className='cierre70';
    dialog.innerHTML='<h2>Cambios pendientes</h2><p>¿Qué deseas hacer antes de salir de esta pantalla?</p><button type="button" data-guardar>Guardar y continuar</button><button type="button" data-salir>Descartar y continuar</button><button type="button" data-seguir>Seguir editando</button>';
    document.body.append(dialog);
    
    const aviso=document.createElement('p');
    aviso.className='error'; aviso.setAttribute('role','alert');aviso.tabIndex=-1;
    function errorEn(f,mensaje) {abrir(f);f.prepend(aviso);aviso.textContent=mensaje;aviso.focus();}
    let continuar=()=>HTMLFormElement.prototype.submit.call(salir);
    function proteger(accion) {
        if(enviando)return;
        continuar=accion;
        if(!cambios.size){accion();return;}
        if(!dialog.open)dialog.showModal();
    }
    document.addEventListener('click',e=>{
        if(e.defaultPrevented || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || e.button!==0)return;
        const atras=e.target.closest('[data-atras83]');
        const a=e.target.closest('a[href]');
        if(atras){
            e.preventDefault();
            proteger(()=>{const ficha=document.querySelector('[data-regreso-acta]');if(ficha){location.assign(ficha.href);return;}if(document.referrer && new URL(document.referrer).origin===location.origin && history.length>1)history.back();else location.assign(menu.dataset.url.split('?')[0]);});
        } else if(a && !a.hasAttribute('download') && (!a.target || a.target==='_self') && /^https?:/.test(a.protocol) && cambios.size){
            const u=new URL(a.href);
            if(u.hash && u.origin+u.pathname+u.search===location.origin+location.pathname+location.search)return;
            e.preventDefault();e.stopImmediatePropagation();proteger(()=>location.assign(a.href));
        }
    },true);
    // La navegación del POST puede comenzar después de otra tarea del navegador.
    // Conservar el evento permite respetar también una cancelación posterior.
    let envioPendiente=null;
    function cancelarExcepcion(){envioPendiente=null;}
    window.addEventListener('pageshow',cancelarExcepcion);
    for(const tipo of ['pointerdown','keydown','input','change']){
        document.addEventListener(tipo,cancelarExcepcion,true);
    }
    document.addEventListener('submit',e=>{
        if(e.defaultPrevented || e.target===salir)return;
        if([...cambios].some(f=>f!==e.target)){
            e.preventDefault();
            if(e.target.method==='get'){
                const url=new URL(e.target.action);url.search=new URLSearchParams(new FormData(e.target));proteger(()=>location.assign(url));
            } else errorEn(e.target,'Guarda o descarta los cambios de los otros apartados antes de continuar.');
        } else {
            const destino=e.submitter?.getAttribute('formtarget') ?? e.target.getAttribute('target')
                ?? document.querySelector('base[target]')?.target ?? '_self';
            if(!destino || destino.toLowerCase()==='_self')envioPendiente=e;
        }
    });
    window.addEventListener('beforeunload',e=>{
        const envio=envioPendiente;
        cancelarExcepcion();
        if(envio && !envio.defaultPrevented)return;
        if(cambios.size){e.preventDefault();e.returnValue='';}
    });
    function finalizar() {
        window.addEventListener('beforeunload',event=>event.stopImmediatePropagation(),{capture:true,once:true});
        continuar();
    }
    salir.addEventListener('submit',e=>{
        if(!cambios.size) return;
        e.preventDefault();
        proteger(()=>HTMLFormElement.prototype.submit.call(salir));
    });
    dialog.querySelector('[data-seguir]').onclick=()=>dialog.close();
    dialog.querySelector('[data-salir]').onclick=()=>{dialog.close();finalizar()};
    function abrir(input) {
        for(let el=input;el;el=el.parentElement) {if(el.tagName==='DETAILS') el.open=true; if(el.tagName==='DIALOG' && !el.open)el.showModal();}
    }
    dialog.querySelector('[data-guardar]').onclick=()=>guardarPendientes(true);
    async function guardarPendientes(cerrar){
        dialog.close();
        if(enviando)return;
        enviando=true;actualizar();
        try {
            for(const f of Array.from(cambios)) {
                if(!f.isConnected) {cambios.delete(f);continue;}
                const guardar=boton(f);
                if(!guardar) {errorEn(f,'Esta operación tiene pasos propios. Confírmala en esta pantalla antes de cerrar sesión.');return;}
                for(const input of f.elements) if(input.willValidate && !input.validity.valid) abrir(input);
                if(!f.reportValidity()) return;
                const revision=versiones.get(f);
                const datos=new FormData(f,guardar);
                let res;
                try {
                    res=await fetch(guardar.getAttribute('formaction')||f.action,{method:'POST',body:datos,headers:{'Accept':'application/json','X-FAVM-Guardar-Salida':'1',...(f.id==='adjuntar-documento'?{'X-FAVM-Adjunto':'1'}:{})},credentials:'same-origin'});
                } catch {errorEn(f,'No se ha podido confirmar el guardado. La sesión sigue abierta.');return;}
                if(res.status===422 && res.headers.get('content-type')?.includes('json')) {
                    const {errors={}}=await res.json();
                    let primero;
                    for(const [key] of Object.entries(errors)){
                        const parts=key.split('.');
                        const name=parts.shift()+parts.map(k=>'['+k+']').join('');
                        const input=Array.from(f.elements).find(el=>el.name===name && el.type!=='hidden');
                        if(input){abrir(input);input.setAttribute('aria-invalid','true');primero??=input;}
                    }
                    errorEn(f,Object.values(errors).flat().join(' ') || 'Revisa los datos indicados.');
                    primero?.focus();return;
                }
                if(!res.ok){errorEn(f,'No se ha guardado el formulario. Revisa los datos y la revisión de la ficha.');return;}
                if(res.headers.get('content-type')?.includes('application/json')){
                    const recibido=await res.json();
                    if(recibido.guardado!==true && !(f.id==='adjuntar-documento' && recibido.id && recibido.registro)){
                        errorEn(f,'No se ha confirmado el guardado. La sesión sigue abierta.');return;
                    }
                }else{
                const html=new DOMParser().parseFromString(await res.text(),'text/html');
                if(!res.redirected || html.querySelector('#resultado70')?.dataset.guardado!=='1') {
                    errorEn(f,html.querySelector('[role=alert]')?.textContent.trim() || 'El servidor no ha confirmado el guardado. Continúa en esta pantalla.');return;
                }
                }
                if(versiones.get(f)!==revision){errorEn(f,'Has editado la ficha durante el guardado. Revisa la versión guardada antes de salir.');return;}
                bases.set(f,valores(f));cambios.delete(f);
            }
            actualizar();
            if(!cambios.size){if(cerrar)finalizar();else location.replace(location.href);}
        } finally {enviando=false;actualizar();}
    };
})();
