<dialog id="ayuda-recorrido" aria-labelledby="titulo-ayuda-recorrido" style="box-sizing:border-box;width:min(34rem,92vw);max-height:80vh;overflow:auto">
    <h2 id="titulo-ayuda-recorrido">Ayuda · @yield('titulo')</h2>
    @if(request()->routeIs('acceso.panel'))
        <p>El menú reúne los apartados disponibles para tu cuenta en la empresa actual. Para localizar un curso, abre Actas y elige Actas.</p>
    @elseif(request()->routeIs('actas.buscar-codigo'))
        <p>Pulsa la lupa para buscar por código interno. Puedes limitar el resultado por estado. Pulsa «Buscar» y abre el nombre del Acta en la fila que corresponda.</p>
        <p>El botón de ordenación permite elegir la columna y el sentido. El botón de añadir abre la preparación de un Acta.</p>
    @else
        <p>Comprueba el código interno en la cabecera. En «En este Acta» elige el grupo que quieras consultar. En Identificación encontrarás el título, el ejercicio y el estado.</p>
        <h3>Prácticas</h3>
        <p>Elige «Prácticas» para ver las sesiones de este curso. La columna «Nº alumnos» indica el alumnado de cada práctica. «Recurso» muestra el primer recurso asociado cuando lo hay. El buque se asigna a través de la práctica que lo utiliza.</p>
    @endif
    <button type="button" autofocus>Cerrar ayuda</button>
</dialog>
<script defer src="{{ asset('js/ayuda-recorrido.js') }}"></script>
