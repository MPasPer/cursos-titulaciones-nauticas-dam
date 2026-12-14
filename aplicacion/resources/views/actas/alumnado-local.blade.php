@extends('acceso.marco')
@section('titulo','Alumnado · '.$ficha->referencia)
@section('menu')
<nav><a data-regreso-acta href="{{ route('actas.fechas',$ruta) }}#grupo-alumnos">Volver al Acta</a>
<a href="{{ route('acceso.panel',['empresa'=>$ruta['empresa']]) }}">Mi cuenta</a></nav>
@endsection
@section('contenido')
<p>{{ $ficha->ejercicio_referencia }} · {{ $ficha->referencia }} · {{ $ficha->estado }}</p>
<h1>Alumnado de {{ $ficha->nombre }}</h1>
@include('actas.recorrido-acta',['contexto'=>$ruta,'actual'=>'alumnado','activa'=>$ficha->estado !== 'Borrador'])

<p><button type="button" data-adjuntar99 data-icono="alta" aria-haspopup="dialog" aria-controls="adjuntar100">Añadir documento al Acta</button></p>
@include('actas.dialogo-documento100',['rutaDocumento'=>[$ruta['empresa'],'acta',$ruta['acta']]])

@if(session('estado'))<p role="status">{{ session('estado') }}</p>@endif
@if($errors->any())<div role="alert" class="error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<div class="columnas"><section class="tarjeta"><h2>Alumnos incorporados ({{ $lista->count() }})</h2>
@if($lista->isNotEmpty())<label>Buscar por nombre o documento identificativo
<input type="search" id="buscar-incorporados"></label>@endif
@forelse($lista as $fila)
<details id="alumno-{{ $fila->id }}" @if((string)request('participacion')===(string)$fila->id) open @endif><summary>{{ $nombres[$fila->alumno_id] ?? 'Ficha de alumno' }} · {{ $documentos->get($fila->alumno_id) ?: 'Sin documento' }}</summary>
<form method="post" action="{{ route('actas.alumnado.local',$ruta) }}">@csrf
<input type="hidden" name="sello" value="{{ $sello }}"><input type="hidden" name="participacion" value="{{ $fila->id }}">
<label>Observaciones en esta Acta <textarea name="observaciones" rows="2" maxlength="3000">{{ $fila->observaciones }}</textarea></label>
<button name="accion" value="editar">Guardar cambios</button></form>
<form method="post" action="{{ route('actas.alumnado.local',$ruta) }}">@csrf
<input type="hidden" name="sello" value="{{ $sello }}"><input type="hidden" name="participacion" value="{{ $fila->id }}">
<label id="baja-{{ $fila->id }}"><input type="checkbox" name="confirmar" value="1" required> Confirmo la baja de esta participación</label>
<button name="accion" value="retirar">Retirar de esta Acta</button></form></details>
@empty<p>Todavía no hay alumnos incorporados.</p>@endforelse</section>
<section class="tarjeta"><h2>Incorporar un alumno</h2>
<a href="{{ route('personas.nueva',['empresa'=>$ruta['empresa'],'desde_alumnado'=>$ruta['acta'],'modo'=>'persona']) }}">Crear una Persona para esta Acta</a>
@if($opciones->isNotEmpty())
<form method="post" action="{{ route('actas.alumnado.local',$ruta) }}">@csrf
<input type="hidden" name="sello" value="{{ $sello }}">
@include('componentes.selector-local',['campo'=>'persona','etiqueta'=>'Persona','opciones'=>$opciones,'tipo'=>false,'seleccion'=>old('persona',request()->query('persona'))])
<label>Observaciones<textarea name="observaciones" rows="2" maxlength="3000">{{ old('observaciones') }}</textarea></label>
<button class="primario" name="accion" value="incorporar">Confirmar incorporación</button></form>
@else<p>No hay otras Personas disponibles en la empresa.</p>@endif</section></div>
<script>
document.getElementById('buscar-incorporados')?.addEventListener('input',function(){
    const normal=s=>s.normalize('NFD').replace(/\p{M}/gu,'').toLocaleLowerCase('es');
    const palabras=normal(this.value).trim().split(/\s+/);
    for(const fila of document.querySelectorAll('details[id^="alumno-"]')){
        fila.hidden=!palabras.every(p=>normal(fila.querySelector('summary').textContent).includes(p));
    }
});
</script>
<script defer src="{{ asset('js/selectores-54.js') }}"></script>
@endsection
