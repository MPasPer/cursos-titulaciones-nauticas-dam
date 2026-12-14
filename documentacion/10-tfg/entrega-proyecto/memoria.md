# Formación náutica deportiva

**Memoria del proyecto intermodular de Desarrollo de Aplicaciones Multiplataforma**

|                         |                              |
|-------------------------|------------------------------|
| Autor                   | Miguel Ángel Pastora Pereila |
| Centro                  | IES Portada Alta             |
| Curso académico         | 2024–2027                    |
| Empresa de demostración | Aula Náutica de la Dársena   |
| Versión de la memoria   | Entrega académica            |
| Fecha de revisión       | 11 de diciembre de 2026      |

## Índice

1. [Introducción](#1-introducción)
2. [Objetivos del proyecto](#2-objetivos-del-proyecto)
3. [Planificación del proyecto](#3-planificación-del-proyecto)
4. [Análisis y diseño del sistema](#4-análisis-y-diseño-del-sistema)
5. [Especificaciones del sistema](#5-especificaciones-del-sistema)
6. [Especificaciones del software](#6-especificaciones-del-software)
7. [Código fuente relevante](#7-código-fuente-relevante)
8. [Conclusiones del proyecto](#8-conclusiones-del-proyecto)
9. [Apéndices](#9-apéndices)
10. [Bibliografía y fuentes](#10-bibliografía-y-fuentes)

## 1. Introducción

Cuando un Gestor retoma la preparación de un curso de náutica deportiva, necesita saber quién está inscrito, qué prácticas tiene previstas y con qué instructor, centro o buque cuenta. A veces ya atiende a los primeros alumnos cuando aún desconoce la fecha de inicio o la referencia que asignará el organismo competente. *Formación náutica deportiva* parte de esa forma de trabajar, que conocí en el entorno federativo de Málaga.

Hace más de tres años desarrollé una aplicación en Microsoft Access que se utilizó durante un tiempo en ese entorno. Dos formularios permitían consultar la misma actividad desde puntos de partida distintos. En «Usuarios en un Acta» se elegía el curso para ver sus inscritos. En «Actas x Usuario» se comenzaba por la persona para recuperar sus cursos y prácticas. Esta experiencia orientó el diseño de este proyecto y la decisión de conservar un código interno que el Gestor pueda utilizar desde el primer día.

El proyecto que me propongo desarrollar es una aplicación de gestión de la formación náutica para ordenador, tableta y móvil. Los distintos clientes podrán utilizar lenguajes distintos y compartirán una base de datos MySQL, un modelo de dominio y unas reglas de gestión. Para DAM he elegido una primera parte que se pueda ejecutar de principio a fin: el trabajo del Gestor con un Acta. El curso reúne personas, actividades, recursos y documentos, de modo que permite comprobar en una sola operación si las decisiones del diseño funcionan juntas.

La entrega académica emplea la empresa ficticia **Aula Náutica de la Dársena**. En el recorrido comprobado en el portátil, el Gestor entra en su empresa, localiza el Acta CY-DIC-2026-MLG y consulta el alumnado, las prácticas y los recursos asignados. El Administrador del Sistema configura las empresas, las cuentas y sus permisos.

El diseño también abarca exámenes, acreditaciones, comunicaciones y gestión económica. El capítulo 2 delimita los objetivos y el capítulo 6 muestra las operaciones verificadas en la versión de demostración. Los conceptos de Acta, Persona y participación académica se desarrollan en el [anexo A, dominio y vocabulario](../Mapa-de-Anexos.md#a-dominio-y-vocabulario).

## 2. Objetivos del proyecto

El objetivo general es diseñar y desarrollar un sistema multiplataforma para coordinar el ciclo formativo de una academia náutica. Su estructura es común aunque cada cliente se programe con las herramientas de su plataforma. Una persona conserva su identidad, una inscripción pertenece a un Acta y una práctica conserva su instructor y sus recursos con independencia del dispositivo desde el que se consulten.

El objetivo concreto de la entrega DAM es demostrar ese principio en la aplicación web: entrar como Gestor, localizar un curso de su empresa y consultar sus participantes y recursos. El código de curso que se usa en la demostración permite seguir el mismo ejemplo en el modelo, la base de datos, la interfaz y las pruebas.

El diseño recoge los siguientes objetivos específicos.

- Organizar la preparación de Actas y la incorporación del alumnado, conservando la información necesaria para interpretar cada participación.
- Representar las condiciones formativas, prácticas, requisitos y resultados que intervienen en el recorrido académico.
- Describir la planificación de actividades, la asignación de recursos y los procesos de examen.
- Integrar los contextos documentales, de comunicación y económicos necesarios para la gestión.
- Delimitar las responsabilidades de los actores y la aplicación de configuración y permisos.
- Llevar el control de los tiempos generados por las actividades para el seguimiento de la gestión en un calendario.
- Mantener documentación trazable y comprensible para construir, revisar y ampliar el sistema.

El recorrido verificado en el portátil concreta estos objetivos en el trabajo del Gestor. Dentro de su empresa, localiza un curso por su código interno, abre la ficha y consulta los alumnos inscritos, las prácticas y los recursos asignados. Las figuras 6.1 y 6.2 muestran este recorrido para el curso de Capitán de Yate de diciembre de 2026.

El catálogo distingue Administrador del Sistema, Gestor y Usuario. Las fichas funcionales describen quién puede realizar cada operación, sus condiciones y su resultado. Véanse el [anexo B, requisitos y reglas](../Mapa-de-Anexos.md#b-requisitos-y-reglas) y el [anexo C, procesos y casos de uso](../Mapa-de-Anexos.md#c-procesos-y-casos-de-uso).

## 3. Planificación del proyecto

### Fases y seguimiento

Preparé el diagrama de Gantt en Microsoft Project y lo remití al tutor junto con el resumen revisado del proyecto. El análisis se situó en la primera semana de junio de 2026. El diseño comenzó el 6 de junio y se prolongó hasta el 30 de noviembre. La planificación del desarrollo comenzó el 4 de noviembre, mientras aún se revisaban el modelo y los diagramas. Ese solapamiento permitió contrastar las relaciones previstas con las que necesitaba la aplicación. [Diagrama de Gantt del proyecto](imagenes/gantt.pdf).

El Gantt sitúa la preparación de la memoria y de la exposición junto a las tareas técnicas de noviembre y diciembre. El capítulo 6 recoge los resultados comprobados en ese periodo, entre ellos el acceso desde el portátil y la consulta de las prácticas de un Acta. El calendario académico que acompaña ese capítulo ilustra la programación de cursos de la academia.

### Estimación de dedicación y gastos

En el documento de avance del 4 de noviembre de 2026 estimé **2.040 horas** de dedicación a la versión que estaba desarrollando. Para obtener esa aproximación tomé seis meses de treinta días, desconté diez días y apliqué una media de doce horas por día trabajado. Las versiones anteriores quedaron fuera de ese cálculo.

En ese mismo documento estimé en **13,56 € mensuales** el gasto asociado al dominio. El bono compartido seguía pendiente de reparto y el trabajo propio carecía de una tarifa horaria asignada. La memoria conserva ambas estimaciones con el alcance y la fecha en que se formularon.

### Organización del trabajo

Los documentos de dominio y requisitos definen los conceptos y las reglas de gestión. Los procesos y casos de uso describen el trabajo del Gestor. Para comprobar cómo se representa una operación en la aplicación, se puede seguir su ficha hasta el diagrama de actividad, las clases y las relaciones de datos que intervienen. El capítulo 9 reúne los accesos para seguir, por ejemplo, la incorporación de un alumno a un Acta.

Los estados «En elaboración», «En revisión» y «Consolidado» indican el grado de revisión de cada documento. Para revisar un diagrama contrasté su representación gráfica con los elementos y descripciones del modelo de Visual Paradigm. El proyecto de desarrollo conserva los materiales de autoría y el histórico. La copia académica reúne la selección de documentos y la publicación navegable que puede consultar el tutor.

## 4. Análisis y diseño del sistema

### De la necesidad del Gestor al caso de uso

El análisis reúne 17 procesos y 102 casos de uso. Los procesos siguen el curso desde su preparación hasta el cierre e incluyen las actividades formativas, los requisitos, los recursos y los resultados. Las 25 vistas agrupadas de casos de uso representan los 102 objetivos y sus 104 asociaciones con actores. Los requisitos y las reglas describen en qué condiciones puede intervenir cada actor. [Anexo B, requisitos y reglas](../Mapa-de-Anexos.md#b-requisitos-y-reglas).

La incorporación de un alumno permite seguir una decisión desde el análisis hasta el diseño. El proceso **PRC-003** sitúa la incorporación dentro del recorrido académico. El caso de uso **CU-008** precisa el objetivo y las condiciones de la operación. El diagrama de actividad **DA-007** permite seguir las decisiones que conducen a registrar la participación de esa persona en un Acta determinada. Las tres fichas y el diagrama publicado están reunidos en el [anexo C, procesos y casos de uso](../Mapa-de-Anexos.md#c-procesos-y-casos-de-uso).

### Del modelo a las consultas

Una Persona conserva sus datos de identificación y contacto. Cuando participa como Alumno, su código académico se conserva entre cursos. **AlumnoActa** representa cada incorporación y relaciona al alumno con un Acta concreta. El expediente y el estado de participación pertenecen a esa relación. Así, cuando una persona comienza otro curso, su nueva incorporación puede tener un estado distinto y se conserva la anterior.

Esta decisión permite recuperar las dos consultas de Access. Desde el Acta se recorren sus incorporaciones para obtener el alumnado. Desde el alumno se consultan sus incorporaciones para recuperar los cursos en los que ha participado. En la ficha se sigue otra relación para consultar un recurso: el buque queda asociado al curso a través de la práctica que lo utiliza. El capítulo 6 muestra un ejemplo con el buque Bahía Seis.

El diseño incluye las fichas de clases DC-000 a DC-032, 101 fichas de actividad y 22 de secuencia. Para examinar el ejemplo anterior, el lector puede abrir el diagrama de entidad-relación de Actas en la [publicación de Visual Paradigm](../../07-diseno/visual-paradigm/publicacion/index.html). El [anexo D, diseño UML](../Mapa-de-Anexos.md#d-diseño-uml) da acceso a las fichas y a las imágenes a tamaño legible. La vista general DC-000 continúa en elaboración.

El modelo de datos y su diccionario describen las relaciones previstas. La aplicación ya utiliza una base física en el PC y en el portátil. Queda por contrastar cada tabla auxiliar incorporada durante el desarrollo con las clases, las relaciones y las operaciones que dependen de ella. El [anexo E, modelo de datos](../Mapa-de-Anexos.md#e-modelo-de-datos) reúne el modelo, el diccionario y los diagramas.

### El ciclo completo que recoge el diseño

El catálogo de 17 procesos sigue al alumno desde las condiciones de acceso a un título hasta el cierre del Acta. La siguiente relación sitúa las partes que intervienen antes y después de la ficha mostrada al tribunal. [Catálogo de procesos y fichas individuales](../../04-procesos/README.md).

| Parte del ciclo | Qué necesita hacer la academia | Desarrollo que se presenta |
|---|---|---|
| Titulación, curso y matrícula | Definir requisitos, abrir un Acta e incorporar a una persona conservando el historial de sus cursos. | La web incluye preparación de Actas, directorio y gestión de alumnado. En el portátil se ha comprobado el acceso a la ficha del curso. |
| Docencia y recursos | Coordinar teoría, prácticas, instructores, centros y buques. Reprogramar una clase puede afectar a varios de ellos. | La ficha muestra las actividades y asignaciones, incluido el buque de una práctica. El diseño amplía el recorrido al calendario, los desplazamientos y las incidencias. |
| Evaluación y trayectoria | Reconocer antecedentes, gestionar convocatorias, determinar la situación académica y resolver traslados o cambios de titulación antes del cierre. | Los procesos PRC-005 a PRC-009 y PRC-017 describen estas decisiones. Su ejecución integral queda para una fase posterior. |
| Evidencias y comunicaciones | Vincular un documento a un requisito y comunicar al destinatario una decisión o un cambio de actividad. | La web incorpora archivo documental. La acreditación completa y los avisos individuales o por grupo forman parte del recorrido diseñado. |
| Gestión económica y seguridad | Seguir obligaciones y pagos y limitar qué puede consultar o modificar cada actor en cada empresa. | La sesión, el ámbito de empresa y la auditoría intervienen en el acceso web. PRC-015 documenta la gestión económica; la integración de cobros queda prevista. |

## 5. Especificaciones del sistema

La aplicación web centraliza en el servidor las comprobaciones de acceso y ofrece al Gestor una interfaz que puede utilizar desde el navegador. El PC de desarrollo y el portátil de demostración utilizan Windows. En el portátil se verificó el recorrido con la aplicación y la base de datos ejecutándose en el propio equipo.

| Componente | Función en el proyecto |
|---|---|
| PHP 8.6 y Laravel 13.44.1 | El servidor recibe la petición, recupera la sesión y comprueba el acceso del usuario a la empresa. El controlador valida los datos antes de ejecutar la operación. |
| MySQL 8.4 | La base relacional conserva los vínculos entre Actas, alumnos, prácticas y recursos. Laravel utiliza PDO para consultar las tablas y vistas con una cuenta técnica. |
| Blade, HTML y CSS | Blade presenta los datos de la ficha. Las reglas de estilo adaptan la cabecera y los controles al espacio disponible. En una pantalla estrecha, el formulario de acceso pasa a una columna. |
| SQLite y PHPUnit | Las pruebas de Laravel utilizan SQLite para reproducir casos de éxito y rechazo. El recorrido con MySQL en el portátil permite comprobar además las vistas y los permisos de la instalación. |

### Una base común para distintos dispositivos

La web concentra el acceso a MySQL en el servidor Laravel/PHP. El navegador presenta los datos mediante Blade, HTML y CSS. El mismo principio guiará al cliente móvil previsto: solicitar las operaciones al servidor, que identifica al usuario, comprueba su empresa y aplica las reglas comunes antes de acceder a los datos. Así, una práctica ya vinculada al Acta podrá consultarse desde otro dispositivo con la misma identidad y las mismas asignaciones.

El anteproyecto contempla Android con Kotlin y componentes Java cuando se justifiquen. La elección definitiva de esos componentes sigue abierta. Para las operaciones que se autoricen sin conexión, los requisitos prevén conservar la actuación pendiente, resolver conflictos al recuperar la conexión y evitar duplicidades al reintentar un envío. La ejecución comprobada corresponde a la web en ordenador. La prueba física en móvil y tableta, el cliente móvil y la sincronización tienen su propia validación pendiente. [Requisitos no funcionales](../../03-requisitos/RNF-000-Marco-y-Catalogo-de-Requisitos-No-Funcionales.md) y [entornos, herramientas y dependencias](../../06-arquitectura/Entornos-Herramientas-y-Dependencias.md).

### Instalación y acceso

El portátil utiliza PHP independiente de XAMPP y una instancia local de MySQL en el puerto 3316. El Gestor se identifica con su cuenta de la aplicación. Laravel utiliza sus propias credenciales para conectarse a MySQL. Para la demostración se amplió la lectura de la cuenta técnica sobre el esquema local. Una implantación en otra entidad requerirá revisar esas concesiones según las operaciones autorizadas. El arranque del servidor y las comprobaciones de acceso están descritos en el [manual de instalación y configuración](../manuales/Manual-de-Instalacion-y-Configuracion.md).

El recorrido verificado corresponde al PC y al portátil de desarrollo y demostración. Las pruebas disponibles no permiten fijar requisitos mínimos de procesador, memoria o almacenamiento. La comprobación de la interfaz en móviles y tabletas físicos queda pendiente. La elección de Java para un desarrollo móvil posterior sigue abierta.

## 6. Especificaciones del software

El [manual de uso del Gestor](../manuales/Ayuda-del-recorrido-del-Gestor.md) describe la navegación por empresa, escritorio, directorio y ficha. Las condiciones de acceso del servidor también se aplican si se solicita directamente una dirección de la aplicación. En la búsqueda, una sesión ausente conduce al formulario de acceso y una cuenta sin acceso a la empresa recibe una denegación.

El [calendario académico de diciembre de 2026](imagenes/Calendario-academico-diciembre-2026.pdf) ilustra la programación de Aula Náutica de la Dársena. En una vista de 24 horas por día se distinguen las clases de PER y CY, la práctica de radio, el examen de PER y una reunión de coordinación. El sombreado de los festivos permite al Gestor detectar que las clases de los días 7 y 8 coinciden con jornadas festivas.

### Del directorio a la ficha del Acta

![Directorio de Actas de Aula Náutica de la Dársena](imagenes/buscar_actas.webp)

*Figura 6.1. El Gestor identifica el curso de Capitán de Yate por su código interno CY-DIC-2026-MLG. La fila muestra el ejercicio 2026 y el estado «Abierta». El enlace del nombre permite abrir la ficha.*

![Prácticas, teoría y alumnos del Acta CY-DIC-2026-MLG](imagenes/ficha_acta.webp)

*Figura 6.2. En la misma ficha se puede consultar quién imparte cada práctica, dónde se realiza y cuántos alumnos tiene asignados. La práctica de radio en EVPM - Sacaba tiene dos alumnos y la práctica de maniobra y motor tiene asignado el buque Bahía Seis.*

![Aviso bajo el campo Código interno al preparar un Acta](imagenes/validacion.webp)

*Figura 6.3. Al salir del campo Código interno con el valor CY-DIC-2026-MLG, el Gestor recibe el aviso «El código interno ya existe en un Acta de esta empresa.» Puede corregirlo antes de guardar el curso.*

### Verificación de la versión local

| Evidencia | Resultado acreditado | Qué demuestra |
|---|---|---|
| Pruebas de funcionalidad de Laravel con SQLite | 168 pruebas superadas en el portátil | Se comprueban casos de éxito y rechazo. En el alta de un Acta, un fallo de auditoría revierte la operación. |
| Recorrido web con MySQL en el portátil | Acceso como Gestor, búsqueda por código, apertura de CY-DIC-2026-MLG y consulta de prácticas | Se han probado en conjunto el navegador, el servidor, los permisos y las vistas que utiliza ese recorrido. |
| Recuperación de la vista del resumen | Se creó la vista 94, se comprobó su lectura y se concedió acceso a la aplicación | La restauración en el segundo equipo reveló una incidencia de alias de columnas que las pruebas con SQLite no cubrían. |
| Contraste documental anterior | DA-029, DA-034, DA-035, DA-037, DA-039, DA-040, DA-041 y DS-017 contrastados con el XMI y las imágenes del bloque | Evidencia de revisión de esos diagramas. La reconciliación global entre clases, ER y base física sigue pendiente. |

### Aplicación de lo aprendido en DAM

La figura 6.3 recoge un ejemplo de Desarrollo de interfaces. Al preparar un Acta, el Gestor puede escribir un código que reconoce y utiliza a diario. Cuando sale del campo, el formulario consulta si ese código ya existe en la empresa. El aviso aparece junto al valor introducido, de modo que el Gestor sabe qué debe corregir y puede continuar en la misma pantalla.

En este ejemplo confluyen la interfaz web, la petición al servidor y la consulta a los datos de la empresa. El capítulo 7 permite seguir esos componentes en otra operación habitual, la búsqueda de un Acta. La exposición desarrolla su relación con los módulos de DAM.

El código interno modificable es una decisión propia del proyecto. El Gestor puede localizar el curso incluso mientras espera la referencia oficial. También puede incorporar alumnos al borrador mientras se concreta la fecha de inicio. Ambas decisiones responden al orden en que suele llegar la información a la academia.

## 7. Código fuente relevante

La consulta de Actas permite seguir una operación desde el navegador hasta los datos. El Gestor abre el directorio, despliega la lupa e introduce una parte del código interno. Puede filtrar por estado y ordenar por código, nombre, referencia, ejercicio o estado. La vista conserva los filtros al cambiar de página y presenta hasta quince Actas por página. El enlace del nombre abre la ficha. En Prácticas puede consultar el número de alumnos y el primer recurso asociado cuando existe.

| Componente de la aplicación | Responsabilidad comprobada en el código |
|---|---|
| [Controlador de búsqueda](../../../aplicacion/app/Http/Controllers/BuscarActasController.php) | Recupera la identidad de la sesión, comprueba el acceso a la empresa y valida los campos y sentidos de ordenación permitidos. |
| Consulta del directorio en ese controlador | Filtra la vista por usuario y empresa. Vincula el texto de búsqueda como parámetro y trata el guion bajo y el porcentaje como caracteres literales del código. |
| [Vista del directorio](../../../aplicacion/resources/views/actas/buscar-codigo.blade.php) | Presenta los filtros, el orden y las filas con el acceso a la ficha. |
| [Controlador de la ficha](../../../aplicacion/app/Http/Controllers/FechasActaController.php) | Recupera, entre otros datos, los tipos de referencia de fechas y el resumen del Acta dentro del ámbito seleccionado. |

El código fuente y la documentación se mantienen en el repositorio del proyecto en GitHub. Las rutas relativas de este capítulo permiten consultar los mismos componentes en la copia del proyecto. [Repositorio público del proyecto DAM](https://github.com/MPasPer/cursos-titulaciones-nauticas-dam).

## 8. Conclusiones del proyecto

La aplicación de Access permitía averiguar quién estaba inscrito en un curso y en qué cursos había participado una persona. Conservar ambas consultas orientó el diseño de la aplicación web. La relación AlumnoActa permite mantener una sola ficha de alumno y registrar por separado su participación en cada curso. En el Acta CY-DIC-2026-MLG el Gestor puede ver, además, qué práctica tiene dos alumnos asignados y cuál utiliza el buque Bahía Seis.

La puesta en marcha en el portátil aportó una lección de implantación. Las 168 pruebas automatizadas se superaron con SQLite, pero al abrir la ficha con MySQL fue necesario recuperar una vista y ajustar permisos de lectura. Tras resolverlo, pude entrar como Gestor, localizar el Acta y consultar sus prácticas. Probar con la cuenta, el motor y los datos de la demostración permitió comprobar el recorrido en las condiciones en que se utilizará.

El resultado de DAM es un primer recorrido operativo sobre el que continuar el proyecto multiplataforma. Al incorporar otro cliente, la comprobación será concreta: el mismo Gestor deberá encontrar el mismo curso y sus asignaciones dentro del ámbito de su empresa.

La siguiente revisión técnica abordará la correspondencia entre las clases de Visual Paradigm, los diagramas de entidad-relación y las tablas auxiliares empleadas durante el desarrollo. Entre las ampliaciones previstas están la reutilización de cursos completos mediante plantillas, las notificaciones al cambiar una actividad del calendario, el pago desde la aplicación y el intercambio de datos con organismos oficiales.

## 9. Apéndices

El [mapa de anexos](../Mapa-de-Anexos.md) da acceso a los documentos de dominio, requisitos, procesos, casos de uso, diagramas y manuales en sus carpetas de origen. El [estado de evidencias](../Estado-de-Evidencias-Entrega.md) recoge las comprobaciones realizadas y su alcance.

| Consulta | Documento o apartado |
|---|---|
| ¿Cómo se planificó el desarrollo del proyecto? | Capítulo 3 y [diagrama de Gantt](imagenes/gantt.pdf). |
| ¿Qué reglas intervienen cuando se incorpora un alumno a un Acta? | [Requisitos y reglas](../Mapa-de-Anexos.md#b-requisitos-y-reglas) y [procesos y casos de uso](../Mapa-de-Anexos.md#c-procesos-y-casos-de-uso). |
| ¿Cómo se relacionan el alumno y el Acta en el modelo? | [Publicación de Visual Paradigm](../../07-diseno/visual-paradigm/publicacion/index.html) y [modelo y diccionario de datos](../Mapa-de-Anexos.md#e-modelo-de-datos). |
| ¿Cómo se prepara el entorno y cómo llega el Gestor a la ficha? | [Manual de instalación](../manuales/Manual-de-Instalacion-y-Configuracion.md) y [ayuda del Gestor](../manuales/Ayuda-del-recorrido-del-Gestor.md). |
| ¿Cómo se distribuyen clases, prácticas y exámenes a lo largo del mes? | [Ejemplo de calendario académico de diciembre de 2026](imagenes/Calendario-academico-diciembre-2026.pdf). |
| ¿Qué se ha comprobado en la aplicación? | [Capítulo 6, figuras 6.1 a 6.3](#del-directorio-a-la-ficha-del-acta) y [resultados de la versión local](#verificación-de-la-versión-local). |

## 10. Bibliografía y fuentes

### Documentación académica

- IES Portada Alta. *Proyecto Intermodular*. Guía de estructura de la memoria y de contenido de los capítulos de diseño, especificaciones y código fuente.
- IES Portada Alta. *Estudio de la situación de partida*. Guía para describir la necesidad original, el contexto de uso y los antecedentes del proyecto.
- IES Portada Alta. *Rúbrica proyecto integrado y requisitos*. Criterios de evaluación y composición de la entrega.
- Pastora Pereila, Miguel Ángel (6 de noviembre de 2026). *Criterios de entrega del TFG — Respuesta del tutor*. Registro de las orientaciones sobre la extensión de la memoria, la consulta de diagramas y el acceso al código.

### Fuentes del proyecto

- Pastora Pereila, Miguel Ángel. Aplicación de gestión náutica desarrollada en Microsoft Access. Los formularios «Usuarios en un Acta» y «Actas x Usuario» constituyen el antecedente de las consultas descritas en los capítulos 1 y 4.
- Pastora Pereila, Miguel Ángel (4 de noviembre de 2026). *Avance y planificación del proyecto FAVM*. Fuente de las estimaciones históricas de dedicación y gastos del capítulo 3. La planificación por fases se consulta en el [diagrama de Gantt](imagenes/gantt.pdf).
- Pastora Pereila, Miguel Ángel. Modelo del proyecto en Visual Paradigm y documentación de análisis y diseño. El mapa reúne los procesos, casos de uso y fichas que sustentan el recorrido académico. [Mapa de anexos](../Mapa-de-Anexos.md) y [publicación de los diagramas](../../07-diseno/visual-paradigm/publicacion/index.html).
- Pastora Pereila, Miguel Ángel. *Formación náutica deportiva*. Código fuente y documentación de la aplicación web. El registro de evidencias recoge las comprobaciones de la versión local. [Repositorio del proyecto](https://github.com/MPasPer/cursos-titulaciones-nauticas-dam) y [estado de evidencias](../Estado-de-Evidencias-Entrega.md).

## Actualización de la ficha del Acta y de las pruebas

**Consulta del curso.** En Buscar Actas se muestran inicialmente las abiertas. El Gestor puede buscar en todos los campos del directorio o elegir uno. Al abrir CY-DIC-2026-MLG puede consultar el centro asignado a cada actividad, sus instructores y el alumnado. El documento identificativo facilita la búsqueda del alumno.

**Calendario del Acta.** Debajo de Normativas aparece el calendario del curso abierto. En el sobremesa se ha comprobado la apertura de la ficha, las asignaciones de Centros y la visualización de Normativas y del calendario. El calendario académico de diciembre del capítulo 6 ilustra la planificación conjunta de varios cursos.

**Pruebas automatizadas.** La entrega reúne 178 métodos de prueba de PHPUnit. A los 168 anteriores se incorporan nueve sobre personas, docencia, búsqueda y asignaciones, y uno que abre la ficha con y sin normativas vinculadas y comprueba que después aparece el calendario. La ejecución de las 168 pruebas en el portátil corresponde a la versión anterior.
