@php($base="adicionales[$clase][$indice]")
<div class="tarjeta" data-fila-contacto data-clase="{{ $clase }}" data-indice="{{ $indice }}">
<label>{{ $etiqueta }} <input data-valor name="{{ $base }}[valor]" type="{{ ['telefono'=>'tel','correo'=>'email','direccion'=>'text'][$clase] }}" value="{{ $fila['valor'] ?? '' }}"></label>
@include('componentes.selector-local',['campo'=>$base.'[tipo]','etiqueta'=>'Tipo','tipo'=>true,'opcional'=>false,'opciones'=>$catalogos[$campoTipo],'seleccion'=>$fila['tipo'] ?? '', 'depende'=>$base.'[valor]','avisoDependencia'=>'Introduce primero el dato de contacto.'])
@if($clase==='direccion')
@foreach($partesDireccion as $clave=>$nombre)
<label>{{ $nombre }} <input name="{{ $base }}[{{ $clave }}]" value="{{ $fila[$clave] ?? '' }}"></label>
@endforeach
@endif
@if($clase==='telefono')<label>Extensión <input name="{{ $base }}[extension]" maxlength="100" value="{{ $fila['extension'] ?? '' }}"></label>@endif
<label>Notas de este contacto <input name="{{ $base }}[notas]" maxlength="2000" value="{{ $fila['notas'] ?? '' }}"></label>
<button type="button" data-retirar>Quitar esta fila</button>
</div>
