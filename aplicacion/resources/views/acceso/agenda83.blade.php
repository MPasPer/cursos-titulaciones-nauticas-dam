<dialog id="agenda83" aria-labelledby="titAgenda83" data-url="{{ route('agenda.datos') }}">
<div class="controles83"><h2 id="titAgenda83">Mi calendario</h2><button type="button" data-cerrar>Cerrar</button></div>
<div class="controles83"><label>Vista <select data-vista><option>Día</option><option>Semana</option><option selected>Mes</option><option value="Trimestre">Tres meses</option></select></label>
<button type="button" data-paso="-1" aria-label="Periodo anterior">←</button><button type="button" data-hoy>Hoy</button><button type="button" data-paso="1" aria-label="Periodo siguiente">→</button></div>
<p role="status" data-estado></p><div data-periodo></div>
<details><summary>Ayuda del calendario</summary><p>Cada color identifica un tipo de tarea asignada. Puedes cambiar tus colores en Configuración → Mis preferencias. Las horas corresponden a las registradas en el evento.</p><ul data-leyenda></ul></details>
</dialog><link rel="stylesheet" href="{{ asset('css/agenda83.css') }}"><script defer src="{{ asset('js/agenda83.js') }}"></script>
