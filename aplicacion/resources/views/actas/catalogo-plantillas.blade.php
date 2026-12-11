@extends('acceso.marco')
@section('titulo','Plantillas de Acta')
@section('contenido')
<nav><a href="{{ route('acceso.panel',['empresa'=>$empresa]) }}">← Mi cuenta</a></nav>
<h1>Plantillas de Acta</h1>
<nav aria-label="Catálogo de plantillas"><a href="{{ route('plantillas.catalogo',['empresa'=>$empresa,'vista'=>'activas']+request()->only('buscar')) }}">Activas</a>
 · <a href="{{ route('plantillas.catalogo',['empresa'=>$empresa,'vista'=>'retiradas']+request()->only('buscar')) }}">Retiradas</a>
 · <a class="primario" href="{{ route('plantillas.nueva',['empresa'=>$empresa]+request()->only('vista','buscar','page')) }}">+ Nueva plantilla</a></nav>
<form method="get" id="buscar-personas" action="{{ route('plantillas.catalogo',[$empresa]) }}"><input type="hidden" name="vista" value="{{ $vista }}">
<label>Buscar por nombre o título<input type="search" name="buscar" value="{{ request('buscar') }}" maxlength="100"></label><button>Buscar</button></form>
<p id="aviso-directorio" role="status"></p><section id="resultados-persona" aria-label="Plantillas encontradas">
<div style="overflow:auto"><table><thead><tr><th>Plantilla</th><th>Título</th><th>Cuándo utilizarla</th></tr></thead><tbody>
@forelse($plantillas as $p)
<tr data-ficha><td><a href="{{ route('plantillas.ficha',['empresa'=>$empresa,'id'=>$p->id]+request()->only('vista','buscar','page')) }}">{{ $p->nombre }}</a></td><td>{{ $p->titulo ?? 'Pendiente' }}</td><td>{{ $p->contexto_reutilizacion }}</td></tr>
@empty
<tr><td colspan="3">Sin plantillas para esta búsqueda.</td></tr>
@endforelse
</tbody></table></div>{{ $plantillas->links() }}</section>
<script defer src="{{ asset('js/directorio-69.js') }}"></script>
@endsection
