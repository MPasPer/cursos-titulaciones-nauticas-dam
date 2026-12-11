<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('titulo') · {{ config('app.name') }}</title>
<link rel="stylesheet" href="{{ asset('css/escritorio-cursos.css') }}">
@include('acceso.preferencias-cliente')
<link rel="stylesheet" href="{{ asset('css/escritorio-66.css') }}">
<link rel="stylesheet" href="{{ asset('css/personas-69.css') }}">
</head>
<body>
<a class="salto" href="#principal">Saltar al contenido</a>
<header>@include('acceso.marca-empresa')

</header>
@yield('menu')
<main id="principal">@yield('contenido')</main>
@include('componentes.pie-campos')
@if(request()->routeIs('acceso.panel','actas.buscar-codigo','actas.fechas'))
    @include('acceso.ayuda-recorrido')
@endif
</body></html>
