@if($admin && $estados->isNotEmpty())
<dialog id="estado93" @if(old('accion')==='estado_excepcional' && $errors->any()) data-reabrir @endif>
<h2>Cambio excepcional de estado</h2><form method="post">@csrf
<input type="hidden" name="accion" value="estado_excepcional"><input type="hidden" name="sello" value="{{ $sello }}">
<label>Nuevo estado<select name="estado_id" required><option value="">Selecciona un estado</option>@foreach($estados as $e)<option value="{{ $e->id }}" @selected(old('estado_id')==$e->id)>{{ $e->nombre }}</option>@endforeach</select></label>
<label>Motivo de la excepción<textarea name="motivo" maxlength="4000" required>{{ old('motivo') }}</textarea></label>
@if(old('accion')==='estado_excepcional' && $errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
<button data-icono="guardar">Guardar cambio de estado</button><button type="button" data-cerrar data-icono="cancelar">Cancelar</button></form></dialog>
@endif
