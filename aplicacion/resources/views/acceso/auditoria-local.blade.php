<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Auditoría de concesiones y configuración · Cursos</title>
<link rel="stylesheet" href="{{ asset('css/inicio-cursos.css') }}">@include('acceso.preferencias-cliente')
</head>
<body><header>@include('acceso.marca-empresa')</header><main class="proyecto">
<h1>Auditoría de concesiones y configuración</h1>
<p>Eventos incluidos: {{ $eventos->count() }}</p>
<table><thead><tr><th>Fecha (UTC)</th><th>Actuación</th><th>Ámbito</th></tr></thead>
<tbody>@foreach($eventos as $evento)
<tr><td>{{ $evento->created_at }}</td><td>{{ $evento->contexto_actuacion }}</td><td>{{ $evento->grupo }}</td></tr>
@endforeach</tbody></table>
<p><a href="{{ route('acceso.panel') }}">Volver a Mi cuenta</a></p>
</main>@include('componentes.pie-campos')
</body></html>
