@php $partesDireccion=['numero'=>'Número','bloque'=>'Bloque','portal'=>'Portal','piso'=>'Piso','puerta'=>'Puerta','codigo_postal'=>'Código postal','localidad'=>'Localidad','provincia'=>'Provincia','pais'=>'País','referencia_localizacion'=>'Referencia de localización']; @endphp
@php
    $anteriorContacto = !$ficha?->persona_id ? ($ficha?->contacto_solicitud ?? '') : '';
    $correoAnterior = filter_var($anteriorContacto,FILTER_VALIDATE_EMAIL) ? $anteriorContacto : '';
    $telAnterior = preg_match('/^\+?[0-9][0-9 ()-]{4,}[0-9]$/D',$anteriorContacto) ? $anteriorContacto : '';
@endphp
<section id="{{ $clase }}" class="tarjeta ancho"><h2>{{ ['telefono'=>'Teléfonos','direccion'=>'Direcciones','correo'=>'Correos electrónicos'][$clase] }}</h2>
<div class="medios69" data-contactos-guardados>@php $claseGuardada=$clase; @endphp
@php $filas=$mediosEditables[$clase] ?? []; @endphp
@foreach($filas as $entrada)
@php
    $registro=$entrada['fila'];
    $columnas=match($claseGuardada){
        'telefono'=>['numero'=>'Teléfono','extension'=>'Extensión'],
        'correo'=>['email'=>'Correo electrónico'],
        'direccion'=>['via'=>'Vía','numero'=>'Número','bloque'=>'Bloque','portal'=>'Portal','piso'=>'Piso','puerta'=>'Puerta','codigo_postal'=>'Código postal','localidad'=>'Localidad','provincia'=>'Provincia','pais'=>'País','referencia_localizacion'=>'Referencia de localización'],
    };
    $valorContacto = match($clase) {
        'telefono' => \App\Services\TelefonoPresentacion::mostrar($registro->numero),
        'correo' => $registro->email,
        'direccion' => implode(', ', array_filter(array_map(fn($campo) => $registro->$campo ?? null, array_keys($columnas)), fn($v) => $v !== null && $v !== '')),
    };
    $tipoContacto = $catalogos[$campoTipo]->firstWhere('id',$registro->$campoTipo)?->nombre ?? 'Tipo retirado';
@endphp
<div class="dato70"><span class="contacto-lectura">{{ $valorContacto }} · {{ $tipoContacto }}</span>
<details @if($errors->any()) open @endif>
<summary data-icono="editar" aria-label="Modificar {{ $etiqueta }}: {{ $valorContacto }}">Modificar {{ $etiqueta }}</summary>
<div class="contacto-campos">
<input type="hidden" name="guardados[{{ $claseGuardada }}][{{ $registro->id }}][sello]" value="{{ old('guardados.'.$claseGuardada.'.'.$registro->id.'.sello',$entrada['sello']) }}">
@php
$opcionesGuardadas=$catalogos[$campoTipo];
if (!$opcionesGuardadas->contains('id',$registro->$campoTipo)) {
    $opcionesGuardadas=$opcionesGuardadas->concat([(object)['id'=>$registro->$campoTipo,'nombre'=>'Tipo anterior · conservado en este registro']]);
}
@endphp
@include('componentes.selector-local',['campo'=>"guardados[$claseGuardada][$registro->id][tipo]",'etiqueta'=>'Tipo del contacto','opciones'=>$opcionesGuardadas,'seleccion'=>old('guardados.'.$claseGuardada.'.'.$registro->id.'.tipo',$registro->$campoTipo),'tipo'=>true,'opcional'=>false])

<label><input type="checkbox" name="guardados[{{ $claseGuardada }}][{{ $registro->id }}][retirar]" value="1" @checked(old('guardados.'.$claseGuardada.'.'.$registro->id.'.retirar'))> Retirar al guardar</label>
@foreach($columnas + ['observaciones'=>'Observaciones'] as $columna=>$rotulo)
<label>{{ $rotulo }} <input name="guardados[{{ $claseGuardada }}][{{ $registro->id }}][{{ $columna }}]" value="{{ old('guardados.'.$claseGuardada.'.'.$registro->id.'.'.$columna,($clase==='telefono' && $columna==='numero') ? \App\Services\TelefonoPresentacion::mostrar($registro->numero) : ($registro->$columna ?? '')) }}"></label>
@endforeach</div></details></div>
@endforeach
</div><details class="nuevo70" @if(old($clase) || old('adicionales.'.$clase) || $errors->has($campoTipo) || $errors->has($clase)) open @endif><summary>+ Añadir {{ $etiqueta }}</summary>
@if($clase==='telefono')<p>Indica al menos un teléfono o un correo.</p><label>Teléfono <input type="tel" name="telefono" maxlength="100" value="{{ old('telefono',$telAnterior) }}" placeholder="+34 600000000"></label>
@include('componentes.selector-local',['campo'=>'tipo_telefono_id','etiqueta'=>'Tipo del nuevo teléfono','opciones'=>$catalogos['tipo_telefono_id'],'tipo'=>true,'opcional'=>false,'depende'=>'telefono','avisoDependencia'=>'Introduce primero un teléfono.'])
<label>Extensión del teléfono <input name="tel_extension" maxlength="100" value="{{ old('tel_extension') }}"></label>
@elseif($clase==='correo')<label>Correo electrónico <input type="email" name="correo" maxlength="320" value="{{ old('correo',$correoAnterior) }}" placeholder="nombre@example.org"></label>
@include('componentes.selector-local',['campo'=>'tipo_email_id','etiqueta'=>'Tipo del nuevo correo','opciones'=>$catalogos['tipo_email_id'],'tipo'=>true,'opcional'=>false,'depende'=>'correo','avisoDependencia'=>'Introduce primero un correo.'])
@else<p>La dirección puede quedar pendiente.</p>
<label>Vía <input name="direccion" maxlength="255" value="{{ old('direccion') }}"></label>
@include('componentes.selector-local',['campo'=>'tipo_direccion_id','etiqueta'=>'Tipo de la nueva dirección','opciones'=>$catalogos['tipo_direccion_id'],'tipo'=>true,'opcional'=>false,'depende'=>'direccion','avisoDependencia'=>'Introduce primero la vía.'])
@foreach(['numero'=>'Número','bloque'=>'Bloque','portal'=>'Portal','piso'=>'Piso','puerta'=>'Puerta','codigo_postal'=>'Código postal','localidad'=>'Localidad','provincia'=>'Provincia','pais'=>'País','referencia_localizacion'=>'Referencia de localización'] as $campo=>$rotulo)
<label>{{ $rotulo }} <input name="dir_{{ $campo }}" value="{{ old('dir_'.$campo) }}"></label>@endforeach

@endif
<div data-grupo-contacto><div data-filas>
@foreach((array)old('adicionales.'.$clase,[]) as $indice=>$fila)
@include('personas.contacto-adicional')
@endforeach</div>
<template>@include('personas.contacto-adicional',['indice'=>'__fila__','fila'=>[]])</template>
<button type="button" data-agregar>+ Añadir otro registro</button></div>

</details>
@if($clase === 'direccion')
<p><small>El código postal español permite sugerir la localidad y la provincia. Datos de <a href="https://www.geonames.org/">GeoNames</a> · <a href="{{ asset('datos/licencia-postales.txt') }}" target="_blank" rel="noopener">Fuente y licencia de los datos postales</a></small></p>
@endif
</section>