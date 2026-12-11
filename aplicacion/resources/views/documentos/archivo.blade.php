@extends(request()->boolean('modal') ? 'documentos.marco-modal' : 'acceso.marco')
@section('titulo')Documentos · {{ $nombre }}@endsection
@section('contenido')
@unless(request()->boolean('modal'))
<nav><a href="{{ $volver }}">← Volver a la ficha</a> · <a href="{{ route('acceso.panel',['empresa'=>$empresa]) }}">Mi cuenta</a></nav>
<h1>Documentos · {{ $nombre }}</h1><p>{{ ucfirst($entidad) }}</p>
@endunless
@if(session('estado'))<p role="status">{{ session('estado') }}</p>@endif
@if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
@php $ruta=[$empresa,$entidad,$registro]; @endphp
@include('documentos.contenido-archivo101')
<script defer src="{{ asset('js/selectores-54.js').'?v=71' }}"></script><script defer src="{{ asset('js/archivo-71.js').'?v=101' }}"></script>
@endsection
