(() => {
    
    const normal=s=>s.normalize('NFD').replace(/\p{M}/gu,'').toLocaleLowerCase('es').trim();
    function accion(el) {
        if (el.dataset.icono) return el.dataset.icono;
        if(el.dataset.alternar)return el.dataset.alternar;
        if(el.matches('[data-quitar-fila],button[title^="Dar de baja"]'))return 'borrar';
        if(el.matches('[data-atras83]'))return 'volver';
        const texto=normal(el.getAttribute('aria-label')||el.textContent);
        const grupos={buscar:/^buscar\b/,orden:/^orden/,alta:/^(\+|anadir\b|incorporar\b)/,editar:/^(modificar|editar)\b/,borrar:/^(retirar|eliminar|quitar|dar de baja)\b/,guardar:/^(guardar|validar)\b/,cancelar:/^(cancelar|descartar)\b/,volver:/^(←|volver\b)/};
        return Object.keys(grupos).find(k=>grupos[k].test(texto));
    }
    const nombresAccion={descargar:'Descargar',buscar:'Buscar',orden:'Ordenar',alta:'Añadir',editar:'Modificar',borrar:'Eliminar',guardar:'Guardar',cancelar:'Cancelar',volver:'Volver',ver:'Ver ficha',alumnos:'Participantes'};
    const trazos = {
        "descargar": "M12 3v12 M6 10l6 6 6-6 M4 17v4h16v-4",
        "buscar": "M15 15l6 6 M17 10a7 7 0 1 1-14 0 7 7 0 1 1 14 0",
        "orden": "M9 5h12 M9 12h10 M9 19h8 M3 3h1v5 M3 11q4-2 2 1l-2 3h3 M3 18h3l-2 2q3-1 1 2H3",
        "alta": "M12 4v16 M4 12h16",
        "editar": "M4 20l5-1 12-12-4-4L5 15z M14 6l4 4",
        "borrar": "M3 6h18 M9 6V3h6v3 M6 6l1 15h10l1-15 M10 10v7 M14 10v7",
        "guardar": "M3 12l6 6L21 5",
        "cancelar": "M5 5l14 14 M19 5L5 19",
        "volver": "M11 4l-8 8 8 8 M4 12h17",
        "ver": "M2 12q10-16 20 0-10 16-20 0z M15 12a3 3 0 1 1-6 0 3 3 0 1 1 6 0",
        "alumnos": "M13 8a3 3 0 1 1-6 0 3 3 0 1 1 6 0 M3 20v-2q0-5 7-5t7 5v2 M16 5q6 0 3 6 M18 14q4 1 4 5"
};
    function decorar(root){
        const selector='button,summary,a';
        const elementos=root.matches?.(selector)?[root,...root.querySelectorAll(selector)]:root.querySelectorAll(selector);
        for(const el of elementos){
            const tipo=accion(el);
            if(!nombresAccion[tipo])continue;
            const nombre=el.getAttribute('aria-label')||el.getAttribute('title')||el.textContent.trim()||nombresAccion[tipo];
            el.setAttribute('aria-label',nombre);
            el.title=nombre;
            el.dataset.icono=tipo;
            el.classList.add('icono-compacto94');
            if (!el.querySelector(':scope > svg.glifo96')) {
                const ns='http://www.w3.org/2000/svg';
                const svg=document.createElementNS(ns,'svg');
                svg.setAttribute('class','glifo96');
                svg.setAttribute('width','24');
                svg.setAttribute('height','24');
                svg.setAttribute('viewBox','0 0 32 32');
                svg.setAttribute('aria-hidden','true');
                svg.setAttribute('focusable','false');
                const fondo=document.createElementNS(ns,'rect');
                for (const [k,v] of Object.entries({width:'32',height:'32',rx:'3',fill:'white'})) fondo.setAttribute(k,v);
                const path=document.createElementNS(ns,'path');
                for (const [k,v] of Object.entries({d:trazos[tipo],transform:'translate(4 4)',fill:'none',stroke:'#14242c','stroke-width':'2','stroke-linecap':'round','stroke-linejoin':'round'})) path.setAttribute(k,v);
                svg.append(fondo,path);
                el.append(svg);
            }
        }
    }
    decorar(document);
    new MutationObserver(cambios=>{
        for(const cambio of cambios)for(const nodo of cambio.addedNodes)if(nodo.nodeType===1)decorar(nodo);
    }).observe(document.body,{childList:true,subtree:true});
    document.addEventListener('selectores:iniciar',e=>decorar(e.target));
    function firma(form){ return JSON.stringify([...new FormData(form)]); }
    function cerrar(dialog,siempre){
        const f=dialog.querySelector('form');
        if ((siempre || f && firma(f)!==dialog.dataset.inicial) && !confirm('¿Descartar los cambios y volver?'))return;
        if(f){f.reset();f.querySelector('[name]')?.dispatchEvent(new Event('input',{bubbles:true}));}
        dialog.close();
    }
    document.addEventListener('click',e=>{
        const boton=e.target.closest('[data-abrir],[data-cerrar],[data-volver]');
        if(!boton)return;
        if(!boton.dataset.abrir && !boton.closest('dialog'))return;
        if(boton.dataset.abrir){
            const dialog=document.getElementById(boton.dataset.abrir);
            if(!dialog?.matches('dialog') || dialog.open || !dialog.querySelector('form'))return;
            dialog.dataset.inicial=firma(dialog.querySelector('form'));dialog.showModal();
        }else cerrar(boton.closest('dialog'),boton.hasAttribute('data-cerrar'));
    });
    const datosPrevios=window.acta93Anterior;
    if(datosPrevios){
        const id=datosPrevios.registro, grupo=datosPrevios.grupo;
        let clave=datosPrevios.accion==='uso'?'uso97':null;
        if(datosPrevios.accion==='documento' && datosPrevios.operacion==='editar')clave='doc-'+datosPrevios.documento_id;
        if(datosPrevios.accion==='composicion'){
            clave=datosPrevios.operacion==='alta'?(grupo==='centros'?'centro93':'alta-'+grupo):({editar:'editar',retirar:'retirar',incorporar:'participantes'}[datosPrevios.operacion]+'-'+grupo+'-'+id);
        }
        if(!datosPrevios.accion && datosPrevios.fecha!==undefined)clave=datosPrevios.antecedente?'fecha-'+datosPrevios.antecedente:'alta-fecha93';
        const dialog=clave && document.getElementById(clave);
        if(dialog){
            for(const campo of dialog.querySelectorAll('[name]:not([type=hidden])')){
                const valor=datosPrevios[campo.name.replace(/\[\]$/,'')];
                if(valor==null)continue;
                if(campo.type==='checkbox')campo.checked=[].concat(valor).map(String).includes(campo.value);
                else {campo.value=valor;campo.dispatchEvent(new Event('change',{bubbles:true}));}
            }
            const aviso=document.createElement('p');aviso.setAttribute('role','alert');aviso.textContent=document.querySelector('main [role="alert"],[role="alert"]')?.textContent || 'Revisa los datos indicados.';
            dialog.prepend(aviso);dialog.dataset.reabrir='';
        }
    }
    for(const dialog of document.querySelectorAll('dialog:has([data-cerrar])')){
        dialog.addEventListener('cancel',e=>{e.preventDefault();cerrar(dialog,false);});
        if(dialog.hasAttribute('data-reabrir')){dialog.dataset.inicial=firma(dialog.querySelector('form'));dialog.showModal();}
    }
    document.addEventListener('change',e=>{
        if(e.target.matches('[data-todos]'))for(const cb of e.target.form.querySelectorAll('input[name="alumnos[]"]:enabled'))cb.checked=e.target.checked;
    });
    for(const selector of document.querySelectorAll('dialog select[name]:not([data-selector] select)')){
        if(selector.dataset.herramientasListas)continue;
        selector.dataset.herramientasListas='1';
        const opciones=[...selector.options];
        const panel=document.createElement('span');
        panel.className='herr93 selector-modal98';
        const botones=document.createElement('span');
        botones.className='botones-selector98';
        panel.append(botones);
        const etiqueta=selector.closest('label');
        (etiqueta || selector).after(panel);
        const filtro=document.createElement('input');filtro.type='search';filtro.ariaLabel='Buscar opciones';
        const orden=document.createElement('select');orden.ariaLabel='Orden de las opciones';
        for(const [v,t] of [['0','Según configuración'],['1','Alfabético ascendente'],['-1','Alfabético descendente']])orden.add(new Option(t,v));
        for(const [tipo,control,nombre] of [['buscar',filtro,'Buscar'],['orden',orden,'Ordenar']]){
            const boton=document.createElement('button');
            boton.type='button';boton.textContent=nombre;boton.dataset.icono=tipo;
            const zona=document.createElement('span');
            zona.id='opciones-'+selector.closest('dialog').id+'-'+selector.name+'-'+tipo;
            zona.hidden=true;zona.append(control);
            boton.setAttribute('aria-controls',zona.id);
            boton.setAttribute('aria-expanded','false');
            botones.append(boton);panel.append(zona);
            function mostrar(abierto){
                zona.hidden=!abierto;
                boton.setAttribute('aria-expanded',String(abierto));
                if(!abierto && control===filtro && filtro.value){filtro.value='';refrescar();}
            }
            boton.onclick=()=>{
                mostrar(zona.hidden);
                if(!zona.hidden)control.focus();
            };
            control.addEventListener('keydown',evento=>{
                if(evento.key==='Escape'){
                    evento.preventDefault();evento.stopPropagation();
                    mostrar(false);boton.focus();
                }
            });
            selector.closest('dialog').addEventListener('close',()=>mostrar(false));
        }
        function refrescar(){
            const previo=selector.value, palabras=normal(filtro.value).split(/\s+/);
            const lista=opciones.filter(o=>o.value!=='' && palabras.every(p=>normal(o.textContent).includes(p)));
            if(orden.value!=='0')lista.sort((a,b)=>Number(orden.value)*a.text.localeCompare(b.text,'es',{sensitivity:'base',numeric:true}));
            const elegida=opciones.find(o=>o.value===previo);
            const pendientes=opciones.filter(o=>o.value==='');
            selector.replaceChildren(...pendientes,...lista);
            lista.forEach(o=>o.hidden=false);
            if(elegida && !lista.includes(elegida) && elegida.value){elegida.hidden=true;selector.append(elegida);}
            selector.value=previo;
            selector.size=filtro.value ? Math.min(6,Math.max(2,lista.length)) : 1;
        }
        filtro.oninput=refrescar;orden.onchange=refrescar;decorar(panel);
    }
    for(const grupo of document.querySelectorAll('[data-tabla93]')){
        const tabla=grupo.querySelector('table'), barra=grupo.querySelector('.herr93');
        if(!barra || grupo.dataset.herramientasListas)continue;
        grupo.dataset.herramientasListas='1';
        if(!tabla){
            for(const [tipo,nombre] of [['buscar','Buscar'],['orden','Ordenar']]){
                const b=document.createElement('button');b.type='button';b.disabled=true;b.dataset.icono=tipo;b.textContent=nombre;barra.append(b);
            }
            decorar(barra);continue;
        }
        const cuerpo=tabla.tBodies[0], campos=[...tabla.tHead.rows[0].cells].filter((c,i,a)=>grupo.hasAttribute('data-todas-columnas') || i<a.length-1).map(c=>c.textContent.trim());
        function opciones(todos){
            const sel=document.createElement('select');
            if(todos)sel.add(new Option('Todos los campos',''));
            campos.forEach((v,i)=>sel.add(new Option(v,String(i))));return sel;
        }
        function panel(tipo,label,controles){
            const btn=document.createElement('button'),box=document.createElement('span');
            btn.type='button';btn.dataset.icono=tipo;btn.textContent=label;btn.setAttribute('aria-expanded','false');
            box.hidden=true;box.append(...controles);barra.append(btn,box);
            btn.onclick=()=>{box.hidden=!box.hidden;btn.setAttribute('aria-expanded',String(!box.hidden));if(!box.hidden)controles[0].focus();};
        }
        const campo=opciones(true),busca=document.createElement('input');
        busca.type='search';busca.setAttribute('aria-label','Texto a buscar');campo.setAttribute('aria-label','Campo de búsqueda');
        function filtrar(){
            const palabras=normal(busca.value).split(/\s+/);
            for(const fila of cuerpo.rows){
                const texto=normal(campo.value===''?[...fila.cells].slice(0,campos.length).map(c=>c.textContent).join(' '):fila.cells[Number(campo.value)].textContent);
                fila.hidden=!palabras.every(p=>texto.includes(p));
            }
        }
        busca.oninput=filtrar;campo.onchange=filtrar;panel('buscar','Buscar',[campo,busca]);
        const orden=opciones(false),direccion=document.createElement('select');
        direccion.add(new Option('Ascendente','1'));direccion.add(new Option('Descendente','-1'));
        orden.ariaLabel='Campo de ordenación';direccion.ariaLabel='Sentido de ordenación';
        function ordenar(){
            const clave=f=>{const c=f.cells[Number(orden.value)];return c.dataset.orden||c.textContent.trim();};
            const filas=[...cuerpo.rows].sort((a,b)=>Number(direccion.value)*clave(a).localeCompare(clave(b),'es',{numeric:true,sensitivity:'base'}));
            cuerpo.append(...filas);
        }
        orden.onchange=ordenar;direccion.onchange=ordenar;panel('orden','Ordenar',[orden,direccion]);decorar(barra);
    }
})();
