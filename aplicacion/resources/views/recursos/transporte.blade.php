@extends('acceso.marco')
@section('titulo','Vehículos y remolques')
@section('contenido')
<a href="{{ route('acceso.panel',['empresa'=>$empresa]) }}">Mi cuenta</a><h1>Vehículos y remolques</h1>
@forelse($conjuntos as $c)<section class="tarjeta"><h2>{{ $c->vehiculo }}</h2><dl><dt>Remolque compatible</dt><dd>{{ $c->remolque }}</dd><dt>Buque</dt><dd>{{ $c->buque }} · {{ (float)$c->eslora }} m</dd><dt>Centro de referencia</dt><dd>{{ $c->centro }}</dd></dl></section>
@empty<p>Sin conjuntos de transporte vinculados a los buques de esta empresa.</p>@endforelse
@endsection
