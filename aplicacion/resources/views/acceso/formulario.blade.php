@extends('acceso.marco')
@section('titulo', 'Iniciar sesión')
@section('contenido')
<div class="entrada66"><section class="imagen66 login66"><img src="{{ asset('imagenes/formacion/maniobracongrupasdefondopeque.webp') }}" alt=""><div><h1>Acceso de usuario</h1><p>{{ $marcaAcceso['nombre'] }}</p></div></section>
<section class="tarjeta"><h2>Iniciar sesión</h2>
@if(session('estado'))<p role="status">{{ session('estado') }}</p>@endif
@error('acceso')<div class="error" role="alert"><strong>Aviso de acceso</strong><p>{{ $message }}</p></div>@enderror
<details><summary>Ayuda de acceso</summary>
<p>Comprueba el nombre de la empresa sobre el formulario. Si necesitas cambiarla, pulsa «Elegir otra empresa». Escribe tu usuario y contraseña y pulsa «Entrar» para abrir Mi escritorio.</p>
</details>
<form method="post"  action="{{ route('acceso.iniciar') }}">@csrf
<input type="hidden" name="empresa" value="{{ $empresa }}">
<label>Usuario <input name="username" required maxlength="100" title="Introduce el usuario de tu cuenta." autocomplete="username"></label>
<label>Contraseña <input type="password" name="password" required title="Introduce tu contraseña para acceder a la empresa elegida." autocomplete="current-password"></label>
<button class="primario">Entrar</button></form><a href="{{ url('/') }}">Elegir otra empresa</a></section></div>
@endsection
