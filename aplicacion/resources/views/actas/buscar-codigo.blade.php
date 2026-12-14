@extends('acceso.marco')
@section('titulo','Buscar Actas')
@section('contenido')
<link rel="stylesheet" href="{{ asset('css/acciones93.css') }}">

<style>.directorio101 [hidden]{display:none!important}.directorio101 .herr93{align-items:center}.lista101{overflow:auto;max-height:65vh}.lista101 th{position:sticky;top:0;background:var(--superficie,white)}</style>
<div class="directorio101"><div class="herr93"><h1>Actas</h1>
<button type="button" data-icono="buscar" aria-controls="buscar101" aria-expanded="false">Buscar Actas</button>
<a data-icono="alta" href="{{ route('actas.preparar.local',[$empresa]) }}">Añadir Acta</a>
<button type="button" data-icono="orden" aria-controls="orden101" aria-expanded="false">Ordenar Actas</button></div>
<form method="get"><div hidden id="buscar101"><label>Buscar en<select name="buscar_en"><option value="todos">Todos los campos</option>
@foreach($campos as $clave=>$etiqueta)<option value="{{ $clave }}" @selected($buscarEn===$clave)>{{ $etiqueta }}</option>@endforeach
</select></label><label>Texto a buscar<input type="search" name="buscar" maxlength="100" value="{{ request('buscar') }}"></label>
<label>Estado<select name="estado"><option value="todos" @selected($estadoSeleccionado==='todos')>Todos los estados</option>@foreach($estados as $e)<option value="{{ $e->estado_codigo }}" @selected($estadoSeleccionado===$e->estado_codigo)>{{ $e->estado }}</option>@endforeach</select></label><button>Buscar</button></div>
<div hidden id="orden101"><label>Ordenar por<select name="campo">
@foreach(['codigo'=>'Código','nombre'=>'Nombre del Acta','referencia'=>'Referencia','ejercicio_referencia'=>'Ejercicio','estado'=>'Estado'] as $clave=>$etiqueta)
<option value="{{ $clave }}" @selected(request('campo','codigo')===$clave)>{{ $etiqueta }}</option>
@endforeach
</select></label><label>Sentido<select name="orden"><option value="asc">Ascendente</option><option value="desc" @selected(request('orden')==='desc')>Descendente</option></select></label><button>Aplicar orden</button></div></form>
<script>document.querySelectorAll('.directorio101 [aria-controls]').forEach(b=>b.onclick=()=>{const p=document.getElementById(b.getAttribute('aria-controls'));p.hidden=!p.hidden;b.setAttribute('aria-expanded',String(!p.hidden));if(!p.hidden)p.querySelector('input,select').focus();});</script>
<p role="status" id="aviso-busqueda"></p><div id="resultados-actas"><div class="lista101" tabindex="0" aria-label="Directorio de Actas"><table><thead><tr><th>Código</th><th>Acta</th><th>Referencia</th><th>Ejercicio</th><th>Estado</th></tr></thead><tbody>
@forelse($actas as $a)
<tr><td>{{ $a->codigo }}</td><td><a href="{{ route('actas.fechas',[$empresa,$a->acta_id]) }}">{{ $a->nombre }}</a></td><td>{{ $a->referencia }}</td><td>{{ $a->ejercicio_referencia }}</td><td>{{ $a->estado }}</td></tr>
@empty
<tr><td colspan="5">Sin coincidencias.</td></tr>
@endforelse
</tbody></table></div>{{ $actas->links() }}</div></div>
<script defer src="{{ asset('js/busqueda-actas.js') }}?v=2"></script>
@endsection
