<link rel="stylesheet" href="{{ asset('css/menu-principal-63.css') }}">
<nav class="menu-principal" aria-label="Menú principal">
<button type="button" class="icono83" data-atras83 title="Volver a la página anterior" aria-label="Volver a la página anterior"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 12H4m7-7-7 7 7 7"/></svg></button>
<a href="{{ route('acceso.panel') }}#principal">Inicio</a>
@if(in_array('personas',$visibles,true))
<details><summary>Personas</summary><div class="submenu">
<a href="{{ route('personas.indice',['empresa'=>$empresa,'seccion'=>'personas']) }}">Personas</a>
<a href="{{ route('personas.nueva',['empresa'=>$empresa,'modo'=>'consulta']) }}">Nueva consulta de información</a>
<a href="{{ route('personas.indice',['empresa'=>$empresa,'seccion'=>'alumnos']) }}">Alumnos</a>
<a href="{{ route('docencia.ficha',[$empresa]) }}">Instructores</a>
<details><summary>Consultas</summary><div class="submenu">
<a href="{{ route('personas.indice',['empresa'=>$empresa,'seccion'=>'consultas']) }}">Todas las consultas</a>
<a href="{{ route('personas.indice',['empresa'=>$empresa,'seccion'=>'consultas','estado'=>'pendiente']) }}">Peticiones pendientes</a>
</div></details>
</div></details>@endif
@if(array_intersect($visibles,['preparar','borradores','recursos']))
<details><summary>Actas</summary><div class="submenu">
@if(in_array('preparar',$visibles,true))
<a href="{{ route('actas.preparar.local',['empresa'=>$empresa]) }}">Preparar un Acta</a>
@endif
@if(in_array('borradores',$visibles,true))
<a href="{{ route('actas.buscar-codigo',[$empresa]) }}">Actas</a>@endif
@if(in_array('preparar',$visibles,true))
<a href="{{ route('plantillas.catalogo',[$empresa]) }}">Plantillas</a>@endif
@if(in_array('borradores',$visibles,true))
<a href="{{ route('actas.borradores.local',['empresa'=>$empresa]) }}">Borradores</a>
@endif
@if(in_array('recursos',$visibles,true))
<details><summary>Recursos</summary><div class="submenu">
<a href="{{ route('recursos.ficha',['empresa'=>$empresa,'clase'=>'centros']) }}">Centros</a>
<a href="{{ route('recursos.ficha',['empresa'=>$empresa,'clase'=>'buques']) }}">Buques</a>
<a href="{{ route('transporte.lista',[$empresa]) }}">Vehículos y remolques</a>
</div></details>@endif
</div></details>@endif
@if(in_array('auditoria',$visibles,true))<a href="{{ route('acceso.auditoria-local') }}">Auditoría</a>@endif
@if($admin || $nivelPreferencias!=='ninguno')<details><summary>Configuración</summary><div class="submenu">
@if($nivelPreferencias!=='ninguno')<a href="{{ route('ajustes.personal') }}">Mis preferencias</a>@endif
@if($admin)<a href="{{ route('ajustes.catalogos','tipos') }}">Tipos</a>
<a href="{{ route('ajustes.catalogos','calendario') }}">Calendario</a><a href="{{ route('acceso.panel') }}#configuracion">Escritorio por rol</a>@endif</div></details>@endif
@if($admin)<details><summary>Empresa</summary><div class="submenu"><a href="{{ route('ajustes.empresas') }}">Empresas y asignaciones de usuarios</a></div></details>@endif
<details><summary>Mi cuenta</summary><div class="submenu">@if($empresas->count()>1)<a href="{{ route('acceso.panel') }}#cuenta">Cambiar empresa</a>@endif
<a href="{{ route('acceso.alcance-actas-local',['empresa'=>$empresa]) }}">Mis permisos académicos</a></div></details>
<button type="button" class="icono83" data-agenda83 title="Abrir calendario" aria-label="Abrir calendario"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6m10-6v6M3 11h18"/></svg></button>
<a href="{{ route('acceso.panel') }}#ayuda">Ayuda</a></nav>
<script defer src="{{ asset('js/menu-principal-63.js') }}"></script>
