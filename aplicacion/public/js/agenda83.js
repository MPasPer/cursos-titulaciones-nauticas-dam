(() => {
    const modal=document.querySelector('#agenda83');
    if(!modal)return;
    const find=s=>modal.querySelector(s);
    const vista=find('[data-vista]'), periodo=find('[data-periodo]'), estado=find('[data-estado]');
    const hoy=()=>new Date(new Intl.DateTimeFormat('sv-SE',{timeZone:'Europe/Madrid'}).format(new Date())+'T12:00:00');
    let foco=hoy(), peticion=0;
    const mover=(d,n)=>new Date(d.getFullYear(),d.getMonth(),d.getDate()+n,12);
    const mes=(d,n)=>new Date(d.getFullYear(),d.getMonth()+n,1,12);
    const iso=d=>[d.getFullYear(),String(d.getMonth()+1).padStart(2,'0'),String(d.getDate()).padStart(2,'0')].join('-');
    const formato=(d,op)=>d.toLocaleDateString('es-ES',op);
    function elemento(clase,tag,texto){
        const nodo=document.createElement(tag);nodo.className=clase;nodo.textContent=texto;return nodo;
    }
    function rango(){
        if(vista.value==='Día')return [foco,foco];
        if(vista.value==='Semana'){const lunes=mover(foco,-((foco.getDay()+6)%7));return [lunes,mover(lunes,6)];}
        return [mes(foco,0),mover(mes(foco,vista.value==='Mes'?1:3),-1)];
    }
    function cita(e,d,tipo){
        const fecha=iso(d);
        const horas=e.todo_el_dia ? 'Todo el día' : [fecha===e.inicio?e.hora_inicio:null,fecha===e.fin?e.hora_fin:null].filter(Boolean).join(' – ');
        const nodo=elemento('evento83','p',[horas,e.titulo,tipo?.nombre].filter(Boolean).join(' · '));
        nodo.style.setProperty('--evento',tipo?.color||'#546372');return nodo;
    }
    async function cargar(){
        const token=++peticion, [desde,hasta]=rango(), url=new URL(modal.dataset.url);
        url.search=new URLSearchParams({desde:iso(desde),hasta:iso(hasta)});
        periodo.replaceChildren();find('[data-leyenda]').replaceChildren();estado.textContent='Consultando agenda…';
        try{
            const r=await fetch(url,{headers:{Accept:'application/json'},cache:'no-store'});
            if(!r.ok)throw Error();
            const {tipos,eventos}=await r.json();if(token!==peticion)return;
            const mapa=new Map(tipos.map(t=>[String(t.id),t]));
            for(const t of tipos){
                const li=elemento('evento83','li',t.nombre);li.style.setProperty('--evento',t.color);find('[data-leyenda]').append(li);
            }
            estado.textContent=eventos.length?'':'Sin tareas asignadas en este periodo.';
            let grid;
            for(let d=desde;d<=hasta;d=mover(d,1)){
                if(!grid || (d.getDate()===1 && vista.value!=='Semana')){
                    periodo.append(elemento('','h3',formato(d,{month:'long',year:'numeric'})));
                    grid=elemento(vista.value==='Día'?'':'rejilla83','div','');periodo.append(grid);
                }
                const clave=iso(d), dia=elemento('dia83','section','');
                if(!grid.children.length)dia.style.gridColumnStart=String((d.getDay()+6)%7+1);
                dia.append(elemento('','strong',formato(d,{weekday:'short',day:'numeric',month:'short'})));
                const citas=eventos.filter(e=>e.inicio<=clave && clave<=e.fin);
                if(!citas.length)dia.classList.add('vacio83');
                if(clave===iso(hoy())||vista.value==='Día')dia.classList.add('hoy83');
                citas.forEach(e=>dia.append(cita(e,d,mapa.get(String(e.tipo_id)))));
                grid.append(dia);
            }
        }catch{if(token===peticion)estado.textContent='No se ha podido consultar el calendario. Pulsa Hoy para reintentar.';}
    }
    document.addEventListener('click',e=>{if(e.target.closest('[data-agenda83]')){modal.showModal();cargar();}});
    find('[data-cerrar]').onclick=()=>modal.close();
    find('[data-hoy]').onclick=()=>{foco=hoy();cargar();};
    vista.onchange=cargar;
    modal.querySelectorAll('[data-paso]').forEach(b=>b.onclick=()=>{
        const n=Number(b.dataset.paso);
        foco=['Día','Semana'].includes(vista.value)?mover(foco,n*(vista.value==='Día'?1:7)):mes(foco,n*(vista.value==='Mes'?1:3));cargar();
    });
})();
