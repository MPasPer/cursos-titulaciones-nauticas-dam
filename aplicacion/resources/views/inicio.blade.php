@extends('acceso.marco')
@section('titulo','Formación náutica deportiva')
@section('contenido')
<div class="entrada66"><section class="imagen66 portada66">
<img src="{{ asset('imagenes/formacion/shutterstock_1558426772.webp') }}" alt="">
<div><h1>Titulaciones vigentes para el gobierno de embarcaciones de recreo</h1>
<p>Gestión de cursos y titulaciones náuticas, actas, participantes y prácticas.</p><ul id="titulos66" class="titulos66" data-url="{{ route('acceso.titulos-portada') }}" aria-label="Catálogo de títulos y licencia"></ul></div></section>
<section class="tarjeta acceso66"><h2>Acceso al sistema</h2>
@if(session('estado'))<p role="status">{{ session('estado') }}</p>@endif
@if(session('acceso.usuario'))<a class="primario" href="{{ route('acceso.panel') }}">Volver a mi cuenta</a>
@else
@error('empresa')<p role="alert" class="error">{{ $message }}</p>@enderror
@php
$ultima=request()->cookie('formacion_empresa');
$previa=isset($empresas) ? ($empresas->contains('codigo',$ultima) ? $ultima : ($empresas->count()===1 ? $empresas->first()->codigo : '')) : '';
@endphp
<form method="get" action="{{ route('acceso.formulario') }}" id="empresa66" data-lista="{{ route('acceso.empresas') }}" data-previa="{{ $ultima }}" data-cargada="{{ isset($empresas)?'1':'0' }}">
<label for="empresa">Empresa</label><select required name="empresa" id="empresa" aria-describedby="ayuda-empresa" @disabled(!isset($empresas) || $empresas->isEmpty())>
<option value="">Selecciona la empresa</option>@foreach($empresas ?? [] as $e)<option value="{{ $e->codigo }}" @selected($previa===$e->codigo)>{{ $e->nombre }}</option>@endforeach</select>
<small id="ayuda-empresa">Elige dónde vas a trabajar. En el siguiente paso se pedirán tus credenciales.</small>
<button class="primario" @disabled(!isset($empresas) || $empresas->isEmpty())>Continuar al acceso de usuario</button></form>
<p id="aviso66" role="status">@if(isset($empresas) && $empresas->isEmpty())No hay empresas activas para el acceso.@endif</p>
<button type="button" id="reintentar66" hidden>Reintentar</button>
@unless(isset($empresas))<noscript>@if(!empty($falloLista))<p>La lista de empresas no está disponible.</p>@endif<a href="{{ route('acceso.empresas') }}">{{ !empty($falloLista)?'Reintentar':'Seleccionar empresa' }}</a></noscript>@endunless
@endif
<details class="estado66" open><summary>Estado del sistema</summary><p id="recursos66" role="status" data-url="{{ route('acceso.recursos') }}">Aplicación web disponible.</p><button type="button" id="comprobar66">Comprobar recursos</button></details>
</section></div>
<div class="fotos66" aria-hidden="true"><img src="{{ asset('imagenes/formacion/shutterstock_753773359.webp') }}" alt=""><img src="{{ asset('imagenes/formacion/iStock_73770795_XXXLARGE.webp') }}" alt=""></div>
<script defer src="{{ asset('js/portada-66.js') }}"></script>
@endsection
