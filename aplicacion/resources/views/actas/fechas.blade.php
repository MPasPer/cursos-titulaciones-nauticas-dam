@extends('acceso.marco')
@section('titulo','Ficha del Acta · '.($cabecera->codigo ?? 'Código pendiente'))
@section('contenido')
<h1>@yield('titulo')</h1>
@include('actas.recorrido-acta',['contexto'=>$ruta,'actual'=>'fechas','activa'=>$ficha->estado_codigo==='2000000002'])

@if(session('estado'))
<p role="status">{{ session('estado') }}</p>
@endif
@if($errors->any())
<p role="alert">{{ $errors->first() }}</p>
@endif
<section id="grupo-identificacion" class="tarjeta"><div class="cabecera-grupo97"><h2>Identificación del Acta</h2><div class="herr93"><button type="button" data-icono="editar" data-abrir="identificacion93">Modificar identificación</button>
@if($admin && $estados->isNotEmpty())
<button type="button" data-abrir="estado93" data-icono="editar">Cambio excepcional de estado</button>
@endif
</div></div>
<dl><dt>Nombre del Acta</dt><dd><strong>{{ $ficha->nombre }}</strong></dd><dt>Código interno</dt><dd>@if(filled($cabecera->codigo))<strong>{{ $cabecera->codigo }}</strong>@else{{ 'Pendiente' }}@endif</dd><dt>Referencia del organismo</dt><dd>@if(filled($cabecera->referencia))<strong>{{ $cabecera->referencia }}</strong>@else{{ 'Pendiente' }}@endif</dd><dt>Ejercicio</dt><dd><strong>{{ $ficha->ejercicio_referencia }}</strong></dd>
<dt>Descripción</dt><dd style="white-space:pre-wrap">@if(filled($cabecera->descripcion))<strong>{{ $cabecera->descripcion }}</strong>@else{{ 'Sin descripción' }}@endif</dd><dt>Incidencias / observaciones</dt><dd style="white-space:pre-wrap">@if(filled($cabecera->observaciones))<strong>{{ $cabecera->observaciones }}</strong>@else{{ 'Sin observaciones' }}@endif</dd>
<dt>Tipo de Acta</dt><dd>@if(filled($cabecera->clase))<strong>{{ $cabecera->clase }}</strong>@else{{ 'Pendiente de clasificar' }}@endif</dd><dt>Título</dt><dd>@if(filled($ficha->titulo))<strong>{{ $ficha->titulo }}</strong>@else{{ 'Pendiente' }}@endif</dd>
<dt>Estado</dt><dd><strong>{{ $ficha->estado_codigo==='2000000002' ? 'Activa' : 'Borrador' }}</strong></dd>@if(filled($ficha->centro))<dt>Centro principal</dt><dd><strong>{{ $ficha->centro }}</strong></dd>@endif
@if($instructores->filter()->isNotEmpty())<dt>Instructor principal</dt><dd><strong>{{ $instructores->implode(', ') }}</strong></dd>@endif
<dt>Alumnos incorporados</dt><dd><strong>{{ $alumnos }}</strong></dd></dl>
@if($ficha->estado_codigo==='2000000001')
<p><a href="{{ route('actas.decision.local',$ruta) }}">Revisar y decidir la apertura</a></p>
@endif
@include('actas.identificacion93')
@include('actas.estado93')
<details><summary>Pantallas auxiliares del Acta</summary>
<ul><li><a href="{{ route('actas.decision.local',$ruta) }}">Revisión del Acta</a></li>
@if($ficha->estado_codigo==='2000000001')<li><a href="{{ route('actas.planificacion.local',$ruta) }}">Planificación e instructor</a></li>@endif
@if($gestionaAlumnos)<li><a href="{{ route('actas.alumnado.local',$ruta) }}">Gestionar el alumnado</a></li>@endif</ul></details>
</section>
<section id="grupo-fechas" class="tarjeta" data-tabla93><div class="cabecera-grupo97"><h2>Fechas del Acta</h2><div class="herr93"><button type="button" data-abrir="alta-fecha93" data-icono="alta">Añadir fecha</button>
@if($elementos->isNotEmpty())
<button type="button" data-abrir="uso97" data-icono="alta">Añadir fecha a un elemento</button>
@endif
</div></div>
@if($filas->isEmpty())
<p>No se han asignado todavía las fechas obligatorias de Inicio y Fin previstos del Acta.</p>
@endif
<div style="overflow:auto" @if($filas->isEmpty()) hidden @endif><table><thead><tr><th>Tipo de fecha</th><th>Fecha</th><th>Descripción</th><th>Origen</th><th>Tipo de referencia</th><th>Referencia de origen</th><th>Acciones</th></tr></thead><tbody>
@foreach($filas as $fila)
<tr><th scope="row">{{ $fila->tipo }}</th><td data-orden="{{ sprintf('%04d-%02d-%02d',$fila->anio,$fila->mes,$fila->dia) }}">{{ implode(' / ',array_filter([$fila->dia,$fila->mes,$fila->anio],fn($v)=>$v!==null)) }}</td><td>{{ $fila->descripcion ?? '—' }}</td><td>{{ $fila->origen_oficial === null ? 'Sin determinar' : ($fila->origen_oficial ? 'Oficial' : 'Organizativo') }}</td><td>{{ $fila->clase_fuente ?? '—' }}</td><td>{{ $fila->referencia_origen ?? '—' }}</td><td class="acciones-fecha97"><div class="botonera94">
@if($fila->referencia_contexto==='Planificación inicial' && $fila->hora===null && $opciones->contains('id',$fila->tipo_fecha_id))
<button type="button" data-abrir="fecha-{{ $fila->id }}" data-icono="editar">Modificar fecha</button><dialog id="fecha-{{ $fila->id }}"><h3>Modificar fecha</h3><form method="post">@csrf
<input type="hidden" name="sello" value="{{ $sello }}"><input type="hidden" name="tipo" value="{{ $fila->tipo_fecha_id }}"><input type="hidden" name="antecedente" value="{{ $fila->id }}">
<label>Fecha <input required type="date" name="fecha" value="{{ sprintf('%04d-%02d-%02d',$fila->anio,$fila->mes,$fila->dia) }}"></label><label>Descripción <input maxlength="6000" name="descripcion_fecha" value="{{ $fila->descripcion ?? '' }}"></label>@include('actas.origen-fecha',['registro'=>$fila])
<button>Guardar cambio</button><button type="button" data-cerrar>Cancelar</button></form></dialog>
@if(!$fila->origen_oficial)
<form method="post" onsubmit="return confirm('¿Dar de baja esta fecha del Acta?')">@csrf
<input type="hidden" name="accion" value="retirar_fecha"><input type="hidden" name="sello" value="{{ $sello }}"><input type="hidden" name="fecha_id" value="{{ $fila->id }}">
<button type="submit" title="Dar de baja esta fecha">🗑 Retirar fecha</button></form>
@endif
@endif
</div></td></tr>
@endforeach
</tbody></table></div>
<dialog id="alta-fecha93"><h3>Añadir fecha</h3><form method="post">@csrf
<input type="hidden" name="sello" value="{{ $sello }}">
@include('componentes.selector-local',['campo'=>'tipo','etiqueta'=>'Tipo de fecha','tipo'=>true])
<label>Fecha <input required type="date" name="fecha"></label><label>Descripción <input maxlength="6000" name="descripcion_fecha"></label>@include('actas.origen-fecha',['registro'=>null])
<button data-icono="guardar">Guardar fecha</button><button type="button" data-cerrar data-icono="cancelar">Cancelar</button>
</form></dialog>
@if($usos->isNotEmpty())
<table><thead><tr><th>Elemento</th><th>Tipo</th><th>Fecha</th></tr></thead><tbody>
@foreach($usos as $uso)
<tr><td>{{ $uso->nombre }}</td><td>{{ $uso->tipo }}</td><td>{{ implode('/',array_filter([$uso->dia,$uso->mes,$uso->anio],fn($v)=>$v!==null)) }}</td></tr>
@endforeach
</tbody></table>
@endif
@if($elementos->isNotEmpty())
<dialog id="uso97"><h3>Añadir fecha a un elemento</h3>
<form method="post">@csrf
<input type="hidden" name="accion" value="uso"><input type="hidden" name="sello" value="{{ $sello }}">
@include('componentes.selector-local',['campo'=>'elemento','etiqueta'=>'Elemento vinculado','tipo'=>false,'opciones'=>$elementos->map(fn($e)=>(object)['id'=>$e->entidad.':'.$e->registro,'nombre'=>$e->nombre])])
@include('componentes.selector-local',['campo'=>'tipo_uso','etiqueta'=>'Tipo de fecha del vínculo','tipo'=>true,'opciones'=>$tiposUso])
<label>Fecha de utilización <input required type="date" name="fecha_uso" value="{{ old('fecha_uso') }}"></label>
@if(!$tieneInicio)
<label>Fecha de inicio del Acta <input required type="date" name="inicio_acta" value="{{ old('inicio_acta') }}" aria-describedby="aviso-inicio"></label>
<p id="aviso-inicio">Al guardar se registrarán el inicio del Acta y la fecha del elemento.</p>
@endif
<button>Guardar fecha de utilización</button><button type="button" data-cerrar>Cancelar</button></form></dialog>
@endif
</section>
@include('actas.composicion93')
@include('actas.otros-grupos94')
@include('actas.calendario-ficha')
@if($errors->any())
<script>window.acta93Anterior = {{ Illuminate\Support\Js::from(collect(session()->getOldInput())->except(['_token','sello','password','usuario_admin'])->all()) }};</script>
@endif
<script defer src="{{ asset('js/selectores-54.js') }}"></script>
<script defer src="{{ asset('js/dialogos-acta.js') }}"></script>
<style>
#grupo-fechas [data-selector] .herramientas-selector button[data-icono]{background:var(--accion)!important;border-color:var(--accion)!important}
dialog .volver-acta{position:sticky;top:0;z-index:2}
</style>
@endsection
