<dialog id="identificacion93" @if(old('accion')==='identificacion' && $errors->any()) data-reabrir @endif>
<button type="button" data-volver data-icono="volver">Volver</button><h2>Modificar identificación del Acta</h2>
<form method="post" id="form-identificacion-acta">@csrf
<input type="hidden" name="sello" value="{{ $sello }}"><input type="hidden" name="accion" value="identificacion">
@if(old('accion')==='identificacion' && $errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
<button type="submit" form="form-identificacion-acta" data-icono="guardar">Guardar identificación</button><button type="button" data-cerrar data-icono="cancelar">Cancelar</button>
<label>Tipo de Acta<select name="tipo_acta_id" required>@foreach($clases as $t)<option value="{{ $t->id }}" @selected(old('tipo_acta_id',$cabecera->tipo_acta_id)==$t->id)>{{ $t->nombre }}</option>@endforeach</select></label>
<label>Título<select name="titulo_id" required>@foreach($titulos as $t)<option value="{{ $t->id }}" @selected(old('titulo_id',$cabecera->titulo_id)==$t->id)>{{ $t->nombre }} {{ $t->abreviatura }}</option>@endforeach</select></label>

<label>Código interno<input required name="codigo" maxlength="100" value="{{ old('codigo',$cabecera->codigo) }}"></label>
<label>Nombre<input required name="nombre" maxlength="255" value="{{ old('nombre',$ficha->nombre) }}"></label>
<label>Ejercicio<input required name="ejercicio_referencia" type="number" min="1" max="9999" value="{{ old('ejercicio_referencia',$ficha->ejercicio_referencia) }}"></label>
<label>Referencia del organismo<input name="referencia" maxlength="100" value="{{ old('referencia',$cabecera->referencia) }}"></label>
<label>Descripción<textarea maxlength="6000" name="descripcion">{{ old('descripcion',$cabecera->descripcion) }}</textarea></label>
<label>Incidencias / observaciones<textarea maxlength="6000" name="observaciones">{{ old('observaciones',$cabecera->observaciones) }}</textarea></label>
<button type="submit" form="form-identificacion-acta" data-icono="guardar">Guardar identificación</button><button type="button" data-icono="cancelar" data-cerrar>Cancelar</button></form>
<a href="{{ route('actas.decision.local',$ruta) }}">Revisar el estado y la apertura</a>
</dialog>
