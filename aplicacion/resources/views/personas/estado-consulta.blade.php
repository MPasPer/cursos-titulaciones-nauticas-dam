<label>Estado de la consulta
<select name="estado" required>
@foreach(['pendiente'=>'Pendiente','resuelta'=>'Resuelta'] as $clave=>$nombreEstado)
<option value="{{ $clave }}" @selected(old('estado',$ficha?->estado_consulta ?? 'pendiente') === $clave)>{{ $nombreEstado }}</option>
@endforeach
</select></label>
<label>Respuesta propuesta o resultado <textarea rows="4" maxlength="4000" name="resultado">{{ old('resultado',$ficha?->resultado) }}</textarea></label>
<p>Puedes anotar una propuesta y mantener la consulta pendiente. Para resolverla, indica la respuesta.</p>
