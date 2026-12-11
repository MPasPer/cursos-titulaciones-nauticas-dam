@extends('acceso.marco')
@section('titulo',ucfirst($clase))
@section('menu')
<nav><a href="{{ route('acceso.panel',['empresa'=>$ruta['empresa']]) }}">Mi cuenta</a>
@isset($ficha)<a href="{{ route('recursos.ficha',$ruta) }}">Volver a {{ $clase }}</a>@endisset</nav>
@endsection
@section('contenido')
<p class="antetitulo">{{ session('escritorio.marcas',[])[$ruta['empresa']]['nombre'] ?? \App\Services\EscritorioCursos::EMPRESAS[$ruta['empresa']] }} · Recursos</p>
@isset($lista)
<h1>{{ ucfirst($clase) }}</h1>
@forelse($lista as $item)<p><a href="{{ route('recursos.ficha',$ruta+['id'=>$item->id]) }}">{{ $item->nombre }}</a></p>
@empty<p>No hay {{ $clase }} disponibles en esta empresa.</p>@endforelse
{{ $lista->links() }}
@else
<h1>{{ $ficha->nombre }}</h1><p><a href="{{ route('archivo.indice',[$ruta['empresa'],$clase==='centros'?'centro':'buque',$ficha->id]) }}">Documentos del registro</a></p>
@if(session('estado'))<p role="status">{{ session('estado') }}</p>@endif
@if($errors->any())<p role="alert" class="error">{{ $errors->first() }}</p>@endif
<form class="tarjeta" method="post">@csrf
<input type="hidden" name="sello" value="{{ old('sello',$sello) }}">
@foreach($campos as $campo=>$etiqueta)<label>{{ $etiqueta }} {{ $campo==='nombre'?'*':'' }}
@if(in_array($campo,['descripcion','observaciones']))<textarea name="{{ $campo }}" maxlength="6000" rows="5" style="width:100%">{{ old($campo,$ficha->$campo) }}</textarea>
@else<input name="{{ $campo }}" value="{{ old($campo,$ficha->$campo) }}" maxlength="{{ $campo==='matricula'?100:255 }}" @required($campo==='nombre')>@endif</label>@endforeach
<button class="primario">Guardar cambios</button></form>
<script>
const formulario=document.querySelector('form.tarjeta');let cambiado=false;
formulario.addEventListener('input',()=>{cambiado=true;});
formulario.addEventListener('submit',()=>{cambiado=false;});
window.addEventListener('beforeunload',e=>{if(cambiado){e.preventDefault();e.returnValue='';}});
</script>@endisset
@endsection
