<div style="overflow:auto"><table><thead><tr><th>Fecha</th><th>Solicitud</th><th>Estado</th><th>Respuesta</th></tr></thead><tbody>
@forelse($consultas as $consulta)<tr><td><a href="{{ route('personas.ficha',$origen+['id'=>$consulta->id,'modo'=>'consulta']+request()->only('buscar','estado_lista','page')) }}">{{ $consulta->fecha_solicitud }}</a></td><td style="white-space:pre-wrap">{{ $consulta->pendiente ?: 'Sin asunto anotado' }}</td><td>{{ ucfirst($consulta->estado_consulta) }}</td><td style="white-space:pre-wrap">{{ $consulta->resultado ?: 'Pendiente de respuesta' }}</td></tr>
@empty<tr><td colspan="4">Sin consultas registradas.</td></tr>@endforelse
</tbody></table></div>
