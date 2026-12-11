(() => {
    'use strict';
    const normalizar = texto => texto.normalize('NFD').replace(/\p{M}/gu, '').toLocaleLowerCase('es').trim();
    const nombres = new Intl.Collator('es', {sensitivity: 'base'});
    const numeros = new Intl.Collator('es', {numeric: true});

    function iniciar(bloque) {
        const lista = bloque.querySelector('select[name]');
        const filtro = bloque.querySelector('[data-buscar]');
        const orden = bloque.querySelector('[data-ordenar]');
        const sentido=bloque.querySelector('[data-sentido]');
        const estado = bloque.querySelector('[data-estado]');
        const quitar = bloque.querySelector('[data-quitar]');
        const padre = Array.from(lista.form.querySelectorAll('select[name],input:not([type=hidden])[name]'))
            .find(control => control.name === bloque.dataset.depende);
        const opciones = Array.from(lista.options).slice(1);
        const pendiente = lista.options[0].textContent.trim();
        let elegido = bloque.dataset.previo;

        function comparar(a, b) {
            const modo = orden?.value || bloque.dataset.orden;
            let resultado;
            if (modo === 'nombre') resultado = nombres.compare(a.textContent, b.textContent);
            else if (modo === 'codigo') resultado = numeros.compare(a.dataset.codigo, b.dataset.codigo);
            else resultado = Number(a.dataset.orden) - Number(b.dataset.orden);
            return Number(sentido?.value || 1)*(resultado || numeros.compare(a.dataset.codigo, b.dataset.codigo) || numeros.compare(a.value, b.value));
        }

        function actualizar(inicializar = false) {
            bloque.disabled = Boolean(bloque.dataset.depende) && (!padre || padre.matches(':disabled') || !padre.value.trim());
            const disponibles = bloque.disabled ? [] : opciones.filter(o => !padre || padre.tagName !== 'SELECT' || o.dataset.padre === padre.value);
            disponibles.sort(comparar);
            if (!disponibles.some(o => o.value === elegido)) elegido = '';
            if (inicializar && !['prioridad_id','fecha_tipo','metodo_id','canal_preferido'].includes(bloque.dataset.campo) && !elegido && bloque.dataset.tipo === '1' && disponibles.length) {
                elegido = disponibles[0].value;
            }
            const visibles = disponibles.filter(o => normalizar(filtro.value).split(/\s+/).every(p => normalizar(o.textContent).includes(p)));
            const actual = disponibles.find(o => o.value === elegido);
            const fuera = actual && !visibles.includes(actual);
            lista.replaceChildren(...visibles);
            for (const opcion of visibles) opcion.hidden = false;
            if (fuera) {
                actual.hidden = true;
                lista.append(actual);
            }
            lista.selectedIndex = -1;
            if (elegido) lista.value = elegido;
            estado.textContent = bloque.disabled ? bloque.dataset.aviso
                : (visibles.length ? (quitar && !elegido ? pendiente : '') : 'Sin coincidencias.')
                    + (fuera ? ' Selección conservada: ' + actual.textContent.trim() : '');
        }

        for (const boton of bloque.querySelectorAll('[data-alternar]')) {
            const panel = document.getElementById(boton.getAttribute('aria-controls'));
            const control = panel.querySelector('input,select');
            const icono = boton.querySelector('img');
            const texto = boton.querySelector('span');
            const mostrarIcono = disponible => {
                icono.hidden = !disponible;
                texto.hidden = disponible;
            };
            icono.addEventListener('load', () => mostrarIcono(true));
            icono.addEventListener('error', () => mostrarIcono(false));
            mostrarIcono(icono.complete && icono.naturalWidth > 0);

            function abrir(abierto) {
                panel.hidden = !abierto;
                boton.setAttribute('aria-expanded', String(abierto));
                if (!abierto && control === filtro) {
                    filtro.value = '';
                    actualizar();
                }
                (abierto ? control : boton).focus();
            }
            boton.addEventListener('click', () => abrir(panel.hidden));
            control.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    event.preventDefault();
                    abrir(false);
                }
            });
        }
        lista.addEventListener('change', () => { elegido = lista.value; actualizar(); });
        quitar?.addEventListener('click', () => {
            elegido = '';
            filtro.value = '';
            actualizar();
            lista.dispatchEvent(new Event('change', {bubbles: true}));
        });
        filtro.addEventListener('keydown', event => {
            if (event.key === 'ArrowDown' && !bloque.disabled && lista.options.length) {
                event.preventDefault();
                lista.focus();
            }
        });
        filtro.addEventListener('input', () => actualizar());
        const pantalla=location.pathname.replace(/\/\d+(?=\/|$)/g,'/:id');
        const usuario=bloque.dataset.usuario;
        const clave=usuario ? JSON.stringify(['selector93',usuario,pantalla,bloque.dataset.campo]) : null;
        if(sentido){
            if(clave){try{sentido.value=localStorage.getItem(clave)||'1';}catch{}}
            sentido.onchange=()=>{if(clave){try{localStorage.setItem(clave,sentido.value);}catch{}} actualizar();};
        }
        lista.form?.addEventListener('reset',()=>queueMicrotask(()=>{elegido=bloque.dataset.previo;filtro.value='';actualizar(true);}));
        let intervenido = false;
        lista.addEventListener('opcion-creada',event=>{
            const dato=event.detail;
            const opcion=new Option(dato.nombre,String(dato.id));
            opcion.dataset.orden=dato.orden;
            opcion.dataset.codigo=dato.codigo;
            opciones.push(opcion);
            intervenido=true;
            elegido=opcion.value;
            filtro.value='';
            actualizar();
            lista.dispatchEvent(new Event('change',{bubbles:true}));
        });
        lista.addEventListener('change', () => { intervenido = true; });
        orden?.addEventListener('change', () => {
            intervenido = true;
            actualizar();
            if (window.favmPreferencias) window.favmPreferencias.guardar(bloque.dataset.campo, orden.value, estado);
        });
        window.favmPreferencias?.datos.then(datos => {
            if (!datos || intervenido || !orden) return;
            if (datos.orden) bloque.dataset.orden = datos.orden;
            orden.value = datos.selectores[bloque.dataset.campo] || '';
            if (!bloque.dataset.previo && bloque.dataset.tipo === '1') elegido = '';
            actualizar(true);
        });
        let valorPadre = padre?.value.trim() || '';
        function cambioPadre() {
            const siguiente = padre.value.trim();
            const cambia = padre.tagName === 'SELECT' ? valorPadre !== siguiente : Boolean(valorPadre) !== Boolean(siguiente);
            valorPadre = siguiente;
            if (!cambia) return;
            elegido = '';
            filtro.value = '';
            actualizar(true);
            lista.dispatchEvent(new Event('change', {bubbles: true}));
        }
        padre?.addEventListener('change', cambioPadre);
        padre?.addEventListener('input', cambioPadre);
        actualizar(true);
    }
    document.querySelectorAll('[data-selector]').forEach(iniciar);
    document.addEventListener('selectores:iniciar', e => e.target.querySelectorAll('[data-selector]').forEach(iniciar));
})();
