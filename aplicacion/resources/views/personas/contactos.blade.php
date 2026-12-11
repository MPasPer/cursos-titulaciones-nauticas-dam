<section class="tarjeta"><h2>Direcciones, teléfonos y correos</h2>
<p>Se requiere al menos un teléfono o correo. Puedes añadir varios antes de guardar.</p>
@foreach($mediosEditables as $claseGuardada=>$filas)
@foreach($filas as $entrada)
@php
    $registro=$entrada['fila'];
    $columnas=match($claseGuardada){
        'telefono'=>['numero'=>'Teléfono','extension'=>'Extensión'],
        'correo'=>['email'=>'Correo electrónico'],
        'direccion'=>['via'=>'Vía','numero'=>'Número','bloque'=>'Bloque','portal'=>'Portal','piso'=>'Piso','puerta'=>'Puerta','codigo_postal'=>'Código postal','localidad'=>'Localidad','provincia'=>'Provincia','pais'=>'País','referencia_localizacion'=>'Referencia de localización'],
    };
@endphp
<details><summary>Editar {{ $claseGuardada === 'direccion' ? 'dirección' : ($claseGuardada === 'telefono' ? 'teléfono' : 'correo') }} · {{ $registro->{array_key_first($columnas)} }}</summary>
<input type="hidden" name="guardados[{{ $claseGuardada }}][{{ $registro->id }}][sello]" value="{{ $entrada['sello'] }}">
@foreach($columnas + ['observaciones'=>'Observaciones'] as $columna=>$rotulo)
<label>{{ $rotulo }} <input name="guardados[{{ $claseGuardada }}][{{ $registro->id }}][{{ $columna }}]" value="{{ old('guardados.'.$claseGuardada.'.'.$registro->id.'.'.$columna,$registro->$columna ?? '') }}"></label>
@endforeach</details>
@endforeach
@endforeach
@php
    $anteriorContacto = !$ficha?->persona_id ? ($ficha?->contacto_solicitud ?? '') : '';
    $correoAnterior = filter_var($anteriorContacto,FILTER_VALIDATE_EMAIL) ? $anteriorContacto : '';
    $telAnterior = preg_match('/^\+?[0-9][0-9 ()-]{4,}[0-9]$/D',$anteriorContacto) ? $anteriorContacto : '';
@endphp
<label>Teléfono <input type="tel" name="telefono" maxlength="100" value="{{ old('telefono',$telAnterior) }}" placeholder="+34 600 000 000"></label>
@include('componentes.selector-local',['campo'=>'tipo_telefono_id','etiqueta'=>'Tipo del nuevo teléfono','opciones'=>$catalogos['tipo_telefono_id'],'tipo'=>true,'opcional'=>false,'depende'=>'telefono','avisoDependencia'=>'Introduce primero un teléfono.'])
<label>Extensión del teléfono <input name="tel_extension" maxlength="100" value="{{ old('tel_extension') }}"></label>
<label>Correo electrónico <input type="email" name="correo" maxlength="320" value="{{ old('correo',$correoAnterior) }}" placeholder="nombre@example.org"></label>
@include('componentes.selector-local',['campo'=>'tipo_email_id','etiqueta'=>'Tipo del nuevo correo','opciones'=>$catalogos['tipo_email_id'],'tipo'=>true,'opcional'=>false,'depende'=>'correo','avisoDependencia'=>'Introduce primero un correo.'])
<details open><summary>Añadir dirección (puede quedar pendiente)</summary>
<label>Vía <input name="direccion" maxlength="255" value="{{ old('direccion') }}"></label>
@include('componentes.selector-local',['campo'=>'tipo_direccion_id','etiqueta'=>'Tipo de la nueva dirección','opciones'=>$catalogos['tipo_direccion_id'],'tipo'=>true,'opcional'=>false,'depende'=>'direccion','avisoDependencia'=>'Introduce primero la vía.'])
@foreach(['numero'=>'Número','bloque'=>'Bloque','portal'=>'Portal','piso'=>'Piso','puerta'=>'Puerta','codigo_postal'=>'Código postal','localidad'=>'Localidad','provincia'=>'Provincia','pais'=>'País','referencia_localizacion'=>'Referencia de localización'] as $campo=>$etiqueta)
<label>{{ $etiqueta }} <input name="dir_{{ $campo }}" value="{{ old('dir_'.$campo) }}"></label>@endforeach
</details>
@php($partesDireccion=['numero'=>'Número','bloque'=>'Bloque','portal'=>'Portal','piso'=>'Piso','puerta'=>'Puerta','codigo_postal'=>'Código postal','localidad'=>'Localidad','provincia'=>'Provincia','pais'=>'País','referencia_localizacion'=>'Referencia de localización'])
@foreach(['telefono'=>['Teléfono','tipo_telefono_id'],'correo'=>['Correo','tipo_email_id'],'direccion'=>['Dirección','tipo_direccion_id']] as $clase=>[$etiqueta,$campoTipo])
<div data-grupo-contacto><div data-filas>
@foreach((array)old('adicionales.'.$clase,[]) as $indice=>$fila)
@include('personas.contacto-adicional')
@endforeach</div>
<template>@include('personas.contacto-adicional',['indice'=>'__fila__','fila'=>[]])</template>
<button type="button" data-agregar>+ Añadir {{ $etiqueta }}</button></div>
@endforeach</section>
<section class="tarjeta"><h2>Preferencias de notificación</h2><p>Selecciona un destino para cada modalidad, o indica que la persona no desea avisos opcionales.</p>
@foreach(['automatico'=>'Avisos automáticos','manual'=>'Mensajes manuales'] as $modo=>$etiqueta)
<label>{{ $etiqueta }} <span data-marca-requerida>*</span>
<select name="{{ $modo }}" required data-destino data-restaurar="{{ old($modo) }}">
<option value="">Selecciona una opción</option>
@foreach($destinos + ['nuevo_telefono'=>'Teléfono introducido arriba','nuevo_correo'=>'Correo introducido arriba','sin_opcionales'=>'No desea avisos opcionales'] as $clave=>$valor)
<option value="{{ $clave }}" @selected(old($modo,$perfilContacto[$modo] ?? '') === $clave)>{{ $valor }}</option>
@endforeach</select></label>
@endforeach
@include('componentes.selector-local',['campo'=>'prioridad_id','etiqueta'=>'Prioridad preferida de comunicación','tipo'=>true,'opcional'=>true,'textoPendiente'=>'Sin preferencia','opciones'=>$prioridades,'seleccion'=>old('prioridad_id',$prioridad)])
</section>
