@extends('acceso.marco')
@php
$nombre=isset($ficha) ? trim($ficha->nombre.' '.$ficha->primer_apellido.' '.$ficha->segundo_apellido) : '';
$retorno=['empresa'=>$empresa]+request()->only('vista','buscar','page');
@endphp
@section('titulo')
@if(isset($lista))Instructores @else Instructor · {{ $nombre }} @endif
@endsection
@section('contenido')
<nav aria-label="Navegación docente">
@isset($lista)<a href="{{ route('acceso.panel',['empresa'=>$empresa]) }}">← Atrás</a>
@else<a href="{{ route('docencia.ficha',$retorno) }}">← Volver al directorio</a>@endisset
<a href="{{ route('acceso.panel',['empresa'=>$empresa]) }}">Mi cuenta</a></nav>
@isset($lista)
<h1>Instructores</h1>
<nav aria-label="Directorio de instructores">
@foreach(['activos'=>'En activo','alta'=>'Dar de alta desde Personas','retirados'=>'Retirados'] as $clave=>$texto)
<a data-vista-docente @if($vista===$clave) aria-current="page" @endif href="{{ route('docencia.ficha',['empresa'=>$empresa,'vista'=>$clave]+request()->only('buscar')) }}">{{ $texto }}</a>
@endforeach</nav>
<h2>{{ ['activos'=>'Instructores en activo','alta'=>'Elegir una Persona para el alta docente','retirados'=>'Instructores retirados'][$vista] }}</h2>
<form id="buscar-personas" method="get" action="{{ route('docencia.ficha',[$empresa]) }}">
<input type="hidden" name="vista" value="{{ $vista }}">
<label>Buscar por nombre, apellidos o código docente<input type="search" name="buscar" maxlength="100" value="{{ request('buscar') }}"></label>
<button>Buscar</button></form>
@if($vista==='alta')<p><a href="{{ route('personas.nueva',['empresa'=>$empresa,'modo'=>'persona','origen'=>'docencia']) }}">Crear Persona y continuar el alta docente</a></p>@endif
<p id="aviso-directorio" role="status"></p><section id="resultados-persona" aria-label="Resultados">
<div class="directorio69"><table><thead><tr><th>Nombre y apellidos</th>@if($vista!=='alta')<th>Código de instructor</th>@endif</tr></thead><tbody>
@forelse($lista as $p)<tr data-ficha><td><a href="{{ route('docencia.ficha',['empresa'=>$empresa,'persona'=>$p->persona_id]+request()->only('vista','buscar','page')) }}">{{ trim($p->nombre.' '.$p->primer_apellido.' '.$p->segundo_apellido) }}</a></td>
@if($vista!=='alta')<td>{{ $p->codigo_instructor ?: 'Pendiente' }}</td>@endif</tr>
@empty<tr><td colspan="2">Sin coincidencias.</td></tr>@endforelse
</tbody></table></div>{{ $lista->links() }}</section>
<script defer src="{{ asset('js/directorio-69.js') }}"></script>
@else
@php
$docencia=$retorno+['persona'=>$ficha->persona_id];
$persona=$retorno+['id'=>$ficha->id,'origen'=>'instructor'];
$editorTitulo=$retorno+['id'=>$ficha->id];
@endphp
<h1>{{ $nombre }}</h1>
@if(session('estado'))<p role="status">{{ session('estado') }}</p>@endif
@if($errors->any())<div role="alert" class="error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
@if($editar || !$docente)
<p><a href="{{ route('personas.ficha',$persona) }}">Datos personales y contactos</a></p>
@if($docente)<a href="{{ route('docencia.ficha',$docencia) }}">← Volver a la ficha de Instructor</a>@endif
<section class="tarjeta"><h2>{{ !$docente ? 'Alta docente' : ($docente->activo ? 'Datos docentes' : 'Reactivar instructor') }}</h2>
<form data-acciones-persona method="post" action="{{ route('docencia.ficha',$docencia+['editar'=>'docencia']) }}">@csrf
<input type="hidden" name="revision" value="{{ old('revision',$revision) }}">
<label>Código de instructor <span data-marca-requerida>*</span><input required name="codigo_instructor" maxlength="100" value="{{ old('codigo_instructor',$docente->codigo_instructor ?? '') }}"></label>
<label>Observaciones docentes<textarea rows="5" maxlength="4000" name="observaciones_docentes">{{ old('observaciones_docentes',$docente->observaciones_docentes ?? '') }}</textarea></label>
<div class="botonera94"><button id="guardar-persona" data-icono="guardar" type="submit" name="accion" value="guardar">{{ !$docente ? 'Dar de alta como instructor' : ($docente->activo ? 'Guardar cambios' : 'Guardar reactivación') }}</button>
<button type="button" id="cancelar-persona" data-icono="cancelar" disabled>Cancelar cambios</button></div></form></section>
@else
<p><a href="{{ route('personas.ficha',$persona) }}">Datos personales y contactos</a></p>
<section class="tarjeta"><h2>Datos docentes
<a data-icono="editar" href="{{ route('docencia.ficha',$docencia+['editar'=>'docencia']) }}">{{ $docente->activo ? 'Modificar datos docentes' : 'Reactivar instructor' }}</a></h2>
<p>{{ $docente->activo ? 'Instructor en activo' : 'Instructor retirado' }}</p>
<dl><dt>Código de instructor</dt><dd>{{ $docente->codigo_instructor ?: 'Pendiente' }}</dd>
<dt>Observaciones docentes</dt><dd style="white-space:pre-wrap">{{ $docente->observaciones_docentes ?: 'Sin observaciones' }}</dd></dl>
@if(!empty($ficha->numero_documento))<p><strong>Documento de identidad</strong> · {{ $ficha->numero_documento }}</p>@endif</section>
@if($docente->activo)
<section class="tarjeta"><h2>Titulaciones obtenidas
<a data-icono="editar" href="{{ route('instructores.titulaciones',$editorTitulo) }}">Modificar titulaciones del Instructor</a></h2>
@forelse($titulos as $titulo)<p><strong>{{ $titulo->nombre }}</strong> · {{ $titulo->metodo }} · {{ $titulo->referencia }}
<a data-icono="editar" href="{{ route('instructores.titulaciones',$editorTitulo+['evidencia'=>$titulo->id]) }}">Modificar titulación · {{ $titulo->nombre }}</a>
@if($titulo->contenido_id)<a href="{{ route('personas.adjunto',[$empresa,$ficha->id,$titulo->id]) }}">Descargar evidencia</a>@endif</p>
@empty<p>Sin titulaciones acreditadas en la ficha de Instructor de esta empresa.</p>@endforelse
<a data-icono="alta" href="{{ route('instructores.titulaciones',$editorTitulo+['nueva'=>1]) }}">Añadir titulación</a></section>
<section class="tarjeta"><h2>Documentación</h2><a href="{{ route('archivo.indice',[$empresa,'instructor',$ficha->persona_id]) }}">Documentos del instructor</a></section>
@endif
@if($docente?->activo)<details class="tarjeta"><summary>Retirar de docencia</summary><p>La ficha personal y los datos docentes se conservan. Una asignación vigente a un Acta impide la retirada.</p>
@if($asignado)<p role="status">Tiene una asignación vigente a un Acta. Revisa esa asignación antes de retirarlo.</p>
@else<form method="post">@csrf<input type="hidden" name="revision" value="{{ $revision }}"><button name="accion" value="retirar">Confirmar retirada</button></form>@endif</details>@endif
@endif
@endisset
@endsection
