@php
    $recuperar=$errors->any() && (string)old('tipo')===(string)($fila->id ?? '');
    $escribir=fn($op)=>!$fila || in_array($op,$fila->operaciones,true);
@endphp
<form method="post" action="{{ route('ajustes.tipos.mantener',$padre) }}">@csrf
@if($fila)<input type="hidden" name="tipo" value="{{ $fila->id }}"><input type="hidden" name="revision" value="{{ $recuperar ? old('revision') : $fila->revision }}">@endif
<label>Nombre <span data-marca-requerida>*</span><input required maxlength="255" name="nombre" @readonly(!$escribir('editar_nombre')) value="{{ $recuperar ? old('nombre') : ($fila->nombre ?? '') }}"></label>
<label>Descripción<textarea maxlength="6000" rows="3" name="descripcion" @readonly(!$escribir('editar_descripcion'))>{{ $recuperar ? old('descripcion') : ($fila->descripcion ?? '') }}</textarea></label>
<label>Orden dentro del grupo<input required type="number" min="0" max="2147483647" name="orden" @readonly(!$escribir('reordenar')) value="{{ $recuperar ? old('orden') : ($fila->orden ?? min(2147483647,((int)$hijos->max('orden'))+1)) }}"></label>
@if($fila)
<label>Estado del tipo<select name="activo">
<option value="1" @selected((int)($recuperar ? old('activo',$fila->activo) : $fila->activo)===1)>Activo</option>
<option value="0" @selected((int)($recuperar ? old('activo',$fila->activo) : $fila->activo)===0)>Inactivo (dar de baja)</option>
</select></label><p>La baja conserva el registro y sus referencias anteriores.</p><p>Al editar una denominación, conserva el significado de las referencias existentes. Para una naturaleza distinta, crea otra opción.</p>@endif
<label>Motivo del cambio <span data-marca-requerida>*</span><textarea required maxlength="1000" name="fundamento" rows="2">{{ $recuperar ? old('fundamento') : '' }}</textarea></label>
<button class="primario">{{ $fila ? 'Guardar cambios' : 'Crear tipo' }}</button></form>
