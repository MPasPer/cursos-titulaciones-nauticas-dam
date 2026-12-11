@extends('acceso.marco')
@section('titulo', 'Mi cuenta · '.$usuario)
@section('contenido')
<p class="antetitulo">{{ $perfil }} · {{ $empresas[$empresa]->nombre }}</p>
<h1>Mi escritorio</h1>
@include('acceso.ayuda-campo',['texto'=>'El menú y los accesos directos muestran las operaciones disponibles para tu cuenta en la empresa actual.'])
@if(session('estado'))<p role="status">{{ session('estado') }}</p>@endif
@if($errors->any())<div class="error" role="alert">Revisa la empresa, el perfil y las opciones seleccionadas.</div>@endif
<div class="columnas escritorio66"><div>
@if(isset($consultasPendientes))
<section class="tarjeta" id="consultas-pendientes" aria-labelledby="titulo-pendientes">
<h2 id="titulo-pendientes">Consultas pendientes</h2>
<p><strong style="font-size:2rem">{{ $consultasPendientes }}</strong> {{ $consultasPendientes === 1 ? 'consulta pendiente' : 'consultas pendientes' }}</p>
<a href="{{ route('personas.indice',['empresa'=>$empresa,'seccion'=>'consultas','estado'=>'pendiente']) }}">Ver consultas pendientes</a>
</section>
@endif
<section class="tarjeta" id="cuenta"><h2>Mi cuenta · {{ $usuario }}</h2>
@if($empresas->count()>1)
<form method="get" action="{{ route('acceso.panel') }}"><label>Empresa
<select name="empresa" title="Cambia entre las empresas asignadas a tu cuenta.">@foreach($empresas as $codigo => $asignada)<option value="{{ $codigo }}" @selected($codigo === $empresa)>{{ $asignada->nombre }}</option>@endforeach</select></label>
<button>Cambiar empresa</button></form>
@endif
<a href="{{ route('acceso.alcance-actas-local', ['empresa' => $empresa]) }}">Ver mis permisos académicos</a></section>
@if(array_intersect($visibles, ['preparar','borradores']))
<section class="tarjeta" id="actas"><h2>Actas</h2>
@if(in_array('preparar', $visibles))<p><a href="{{ route('actas.preparar.local', ['empresa' => $empresa]) }}">Preparar un Acta</a> de forma manual.</p>@endif
@if(in_array('borradores', $visibles))<p><a href="{{ route('actas.borradores.local', ['empresa' => $empresa]) }}">Abrir borradores</a> para continuar una preparación anterior.</p>@endif
</section>@endif
@if($admin)
<section class="tarjeta" id="configuracion"><h2>Configurar el escritorio</h2>
<form method="get" action="{{ route('acceso.panel') }}#configuracion"><input type="hidden" name="empresa" value="{{ $empresa }}">
<label>Perfil que se va a configurar<select name="objetivo" title="Elige el rol cuyo escritorio vas a configurar.">@foreach(\App\Services\EscritorioCursos::PERFILES as $codigo => $nombre)<option value="{{ $codigo }}" @selected($objetivo === $codigo)>{{ $nombre }}</option>@endforeach</select></label><button>Abrir perfil</button></form>
<form method="post" action="{{ route('acceso.escritorio.guardar') }}">@csrf
<input type="hidden" name="empresa" value="{{ $empresa }}"><input type="hidden" name="objetivo" value="{{ $objetivo }}"><input type="hidden" name="revision" value="{{ $edicion['revision'] }}">
<fieldset><legend>Accesos visibles para {{ \App\Services\EscritorioCursos::PERFILES[$objetivo] }}</legend>
@foreach(\App\Services\EscritorioCursos::ACCESOS as $clave => $etiqueta)
<label><input type="checkbox" name="accesos[]" value="{{ $clave }}" @checked(in_array($clave, $edicion['accesos']))> {{ $etiqueta }}</label>
@endforeach</fieldset><p>Se mostrarán los accesos seleccionados que permita la cuenta en esta empresa.</p><button class="primario">Guardar configuración</button></form></section>
@endif
</div><aside><section class="tarjeta atajos66"><h2>Accesos directos</h2>
@foreach($visibles as $clave)
<p><a href="{{ match($clave) {
'personas' => route('personas.indice', ['empresa'=>$empresa]),
'preparar' => route('actas.preparar.local', ['empresa'=>$empresa]),
'borradores' => route('actas.borradores.local', ['empresa'=>$empresa]),
'recursos' => route('recursos.ficha',['empresa'=>$empresa,'clase'=>'centros']),
'auditoria' => route('acceso.auditoria-local')
} }}">{{ \App\Services\EscritorioCursos::ACCESOS[$clave] }}</a></p>
@endforeach
<a href="#cuenta">Mi cuenta</a></section>
<section class="tarjeta" id="ayuda"><h2>Ayuda</h2><p>Los accesos corresponden a tu empresa actual. Desde una ficha de Acta puedes volver a Mi cuenta y retomar el trabajo.</p></section></aside></div>
@endsection
