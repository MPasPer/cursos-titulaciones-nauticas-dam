<dl><dt>Lugar principal de teoría</dt><dd>{{ $centro ?? 'Pendiente de seleccionar centro principal' }}</dd>
<dt>Instructor principal</dt><dd>{{ $equipo['docentes']->pluck('instructor')->filter()->implode(', ') ?: 'Pendiente de asignar' }}</dd>
<dt>Alumnado incorporado ({{ $equipo['alumnado']->count() }})</dt>
@forelse($equipo['alumnado'] as $alumno)<dd>{{ $alumno->nombre }}</dd>@empty<dd>Aún no hay alumnos incorporados.</dd>@endforelse</dl>
