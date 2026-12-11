<section id="fechas-alta" class="tarjeta" aria-labelledby="titulo-fechas"><h2 id="titulo-fechas">Fechas</h2>
<p>Es conveniente indicar una fecha de inicio y fin aproximada del curso. Ya que son necesarias para comprobaciones.</p>
<div>
<button type="button" id="buscar-fechas" aria-label="Buscar fechas" title="Buscar fechas" aria-expanded="false"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="10" r="6"/><path d="m15 15 6 6"/></svg></button>
<label hidden id="filtro-fechas">Buscar por tipo, fecha o descripción <input type="search"></label>
<button type="button" id="orden-fechas" aria-label="Ordenar fechas" title="Ordenar fechas" aria-expanded="false"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="1" y="1" width="22" height="22" rx="3"/><path d="M10 8h10M10 16h10"/><text x="3" y="10" font-size="7" stroke="none" fill="currentColor">1</text><text x="3" y="18" font-size="7" stroke="none" fill="currentColor">2</text></svg></button>
<label hidden id="criterio-fechas">Ordenar por <select><option value="tipo">Tipo</option><option value="fecha">Fecha</option></select></label>
<button type="button" id="agregar-fecha" title="Añadir fecha" aria-label="Añadir fecha"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v16M4 12h16" fill="none" stroke="currentColor" stroke-width="2"/></svg></button>
</div>
<div style="overflow:auto"><table><thead><tr><th>Tipo</th><th>Fecha</th><th>Descripción</th><th>Acciones</th></tr></thead>
<tbody id="filas-fechas">
@foreach((array)old('hitos',[]) as $i=>$hito)
@if(is_array($hito))
@include('actas.fila-fecha88',['indice'=>$loop->index,'valor'=>$hito])
@endif
@endforeach
</tbody></table></div>
<template id="modelo-fecha">@include('actas.fila-fecha88',['indice'=>'INDICE','valor'=>[]])</template>
<p id="ayuda-fechas-ciclo"><small>* Inicio y Fin son las fechas necesarias para las comprobaciones del curso. Puedes dejar ambas pendientes al crear el borrador.</small></p>
</section>
