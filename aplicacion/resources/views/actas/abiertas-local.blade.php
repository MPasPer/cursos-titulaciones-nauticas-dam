@extends('acceso.marco')
@section('titulo','Actas activas')
@section('menu')
<nav><a href="{{ route('actas.borradores.local',compact('empresa')) }}">Volver a borradores</a>
<a href="{{ route('acceso.panel',compact('empresa')) }}">Mi cuenta</a></nav>
@endsection
@section('contenido')
<h1>Actas activas</h1>
@forelse($lista as $acta)<p><a href="{{ route('actas.decision.local',['empresa'=>$empresa,'acta'=>$acta->acta_id]) }}">{{ $acta->nombre }}</a> · {{ $acta->ejercicio_referencia }} · {{ $acta->referencia }}</p>
@empty<p>No hay Actas activas en esta empresa.</p>@endforelse
{{ $lista->links() }}
@endsection
