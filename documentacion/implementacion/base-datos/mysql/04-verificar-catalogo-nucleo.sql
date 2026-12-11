-- Verificación de los 94 nodos del núcleo; no exige que sea todo el catálogo.
USE `cursos_nauticos_instalacion`;
WITH esperados AS (
SELECT '100' AS codigo, NULL AS padre_codigo, 'Personas y contacto' AS nombre, 'agrupador de familia' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '220' AS codigo, NULL AS padre_codigo, 'Uso de recursos y temporalidad' AS nombre, 'agrupador de familia' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '600' AS codigo, NULL AS padre_codigo, 'Acceso y referencias de seguridad' AS nombre, 'agrupador de familia' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '200' AS codigo, NULL AS padre_codigo, 'Estado y Resultado' AS nombre, 'Agrupador inicial de navegación; no es una opción de selección final.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §11. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '210' AS codigo, NULL AS padre_codigo, 'Formación' AS nombre, 'Agrupador inicial de navegación; no es una opción de selección final.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §11. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '310' AS codigo, NULL AS padre_codigo, 'Centros y lugares' AS nombre, 'Agrupador inicial de navegación; no es una opción de selección final.' AS descripcion, 6 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §11. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '120000' AS codigo, '100' AS padre_codigo, 'Documentos aceptados para identificación' AS nombre, 'agrupador de uso' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '110100' AS codigo, '100' AS padre_codigo, 'Sexo registrado' AS nombre, 'agrupador de uso' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '200000' AS codigo, '200' AS padre_codigo, 'Estados de Acta' AS nombre, 'Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '200003' AS codigo, '200' AS padre_codigo, 'Estados de participación del AlumnoActa' AS nombre, 'Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '211120' AS codigo, '210' AS padre_codigo, 'Naturaleza de la entrada académica' AS nombre, 'Nuevo para distinguir naturaleza, no denominaciones concretas' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '211110' AS codigo, '210' AS padre_codigo, 'Niveles disponibles' AS nombre, 'Reutilizado; descripción sin efectos de habilitación' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222200' AS codigo, '220' AS padre_codigo, 'Fechas personales' AS nombre, 'agrupador de uso' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222201' AS codigo, '220' AS padre_codigo, 'Fechas de la ficha de Alumno' AS nombre, 'agrupador de uso' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222700' AS codigo, '220' AS padre_codigo, 'Fechas de la ficha de Instructor' AS nombre, 'agrupador de uso' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222903' AS codigo, '220' AS padre_codigo, 'Fechas funcionales de Usuario' AS nombre, 'agrupador de uso' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222902' AS codigo, '220' AS padre_codigo, 'Fechas de asignaciones de seguridad' AS nombre, 'agrupador de uso' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222100' AS codigo, '220' AS padre_codigo, 'Fechas del ciclo de vida del título' AS nombre, 'Reutilizado; dos adiciones para aplicación de la definición' AS descripcion, 6 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222904' AS codigo, '220' AS padre_codigo, 'Fechas de Normativa' AS nombre, 'Nuevo para el elemento asociado Normativa' AS descripcion, 7 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222000' AS codigo, '220' AS padre_codigo, 'Fechas del Acta' AS nombre, 'Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.' AS descripcion, 8 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222300' AS codigo, '220' AS padre_codigo, 'Fechas de participación del AlumnoActa' AS nombre, 'Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.' AS descripcion, 9 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '311000' AS codigo, '310' AS padre_codigo, 'Modalidades de centro' AS nombre, 'Agrupador descriptivo; no acredita propiedad jurídica ni función en un Acta.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '610001' AS codigo, '600' AS padre_codigo, 'Situación adicional de acceso' AS nombre, 'agrupador de uso' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '613000' AS codigo, '600' AS padre_codigo, 'Clases de ámbito de asignación' AS nombre, 'agrupador de uso' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '613100' AS codigo, '600' AS padre_codigo, 'Orígenes de asignación' AS nombre, 'agrupador de uso' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '1101000001' AS codigo, '110100' AS padre_codigo, 'Hombre' AS nombre, 'Valor registrado para el uso documental de sexo; alias histórico masculino.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '1101000002' AS codigo, '110100' AS padre_codigo, 'Mujer' AS nombre, 'Valor registrado para el uso documental de sexo; alias histórico femenino.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '1200000001' AS codigo, '120000' AS padre_codigo, 'DNI' AS nombre, 'Documento Nacional de Identidad; validación de formato y control correspondiente.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '1200000002' AS codigo, '120000' AS padre_codigo, 'NIE' AS nombre, 'Número de Identificación de Extranjero; validación de formato y control correspondiente.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '1200000003' AS codigo, '120000' AS padre_codigo, 'Pasaporte' AS nombre, 'Identificación mediante pasaporte; reglas según esquema y emisor cuando sean necesarios.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000000001' AS codigo, '200000' AS padre_codigo, 'Borrador' AS nombre, 'Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000000002' AS codigo, '200000' AS padre_codigo, 'Abierta' AS nombre, 'Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000000003' AS codigo, '200000' AS padre_codigo, 'Cerrada' AS nombre, 'Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000000004' AS codigo, '200000' AS padre_codigo, 'Cancelada' AS nombre, 'Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000000005' AS codigo, '200000' AS padre_codigo, 'Suspendida' AS nombre, 'Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000030001' AS codigo, '200003' AS padre_codigo, 'Incorporado' AS nombre, 'Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000030002' AS codigo, '200003' AS padre_codigo, 'En curso' AS nombre, 'Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000030003' AS codigo, '200003' AS padre_codigo, 'Finalizado' AS nombre, 'Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000030004' AS codigo, '200003' AS padre_codigo, 'Baja' AS nombre, 'Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111100001' AS codigo, '211110' AS padre_codigo, 'Básico' AS nombre, 'Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111100002' AS codigo, '211110' AS padre_codigo, 'Intermedio' AS nombre, 'Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111100003' AS codigo, '211110' AS padre_codigo, 'Avanzado' AS nombre, 'Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111100004' AS codigo, '211110' AS padre_codigo, 'Profesional' AS nombre, 'Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111100005' AS codigo, '211110' AS padre_codigo, 'Especializado' AS nombre, 'Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111200001' AS codigo, '211120' AS padre_codigo, 'Título' AS nombre, 'Naturaleza de la entrada, no titulación obtenida por una Persona' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111200002' AS codigo, '211120' AS padre_codigo, 'Licencia' AS nombre, 'Naturaleza diferenciada; no se convierte en Título por el nombre técnico de la clase' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000001' AS codigo, '222000' AS padre_codigo, 'Inicio' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000002' AS codigo, '222000' AS padre_codigo, 'Fin' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000007' AS codigo, '222000' AS padre_codigo, 'Cierre' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000008' AS codigo, '222000' AS padre_codigo, 'Reapertura' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000009' AS codigo, '222000' AS padre_codigo, 'Cancelación' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000010' AS codigo, '222000' AS padre_codigo, 'Límite de matrícula' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 6 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000011' AS codigo, '222000' AS padre_codigo, 'Decisión de realización' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 7 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000012' AS codigo, '222000' AS padre_codigo, 'Consolidación de preparación' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 8 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2221000005' AS codigo, '222100' AS padre_codigo, 'Inicio de aplicación de la definición' AS nombre, 'Hecho de aplicación de una versión/alcance del catálogo, no expedición individual' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2221000006' AS codigo, '222100' AS padre_codigo, 'Fin de aplicación de la definición' AS nombre, 'Fin de esa versión/alcance, no caducidad de una titulación individual' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222000001' AS codigo, '222200' AS padre_codigo, 'Nacimiento' AS nombre, 'Hecho de nacimiento de Persona con precisión y validación exigibles al contexto.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222000002' AS codigo, '222200' AS padre_codigo, 'Alta personal' AS nombre, 'Hecho funcional de alta personal cuando el proceso deba conservarlo; distinto de created_at.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222000003' AS codigo, '222200' AS padre_codigo, 'Baja personal' AS nombre, 'Hecho funcional de baja de Persona, sin borrar identidad ni participaciones.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222010001' AS codigo, '222201' AS padre_codigo, 'Constitución de la condición de Alumno' AS nombre, 'Hecho de constitución válida de la ficha académica; inicialmente procede de incorporación a AlumnoActa.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222010002' AS codigo, '222201' AS padre_codigo, 'Baja de la condición de Alumno' AS nombre, 'Hecho funcional de desactivación de la ficha académica, independiente de Persona y de participaciones históricas.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222010003' AS codigo, '222201' AS padre_codigo, 'Reactivación de la condición de Alumno' AS nombre, 'Hecho funcional de reactivación académica mediante actuación autorizada; no nueva identidad.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2223000002' AS codigo, '222300' AS padre_codigo, 'Caducidad' AS nombre, 'Fecha de participación en AlumnoActa. Caducidad sólo de sus condiciones, no de una titulación. Propietario y contexto propios.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2223000004' AS codigo, '222300' AS padre_codigo, 'Alta de inscripción' AS nombre, 'Fecha de participación en AlumnoActa. Caducidad sólo de sus condiciones, no de una titulación. Propietario y contexto propios.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2223000005' AS codigo, '222300' AS padre_codigo, 'Baja de inscripción' AS nombre, 'Fecha de participación en AlumnoActa. Caducidad sólo de sus condiciones, no de una titulación. Propietario y contexto propios.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2227000001' AS codigo, '222700' AS padre_codigo, 'Alta de Instructor' AS nombre, 'Hecho funcional de constitución de la condición docente.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2227000002' AS codigo, '222700' AS padre_codigo, 'Baja de Instructor' AS nombre, 'Hecho funcional de desactivación docente, independiente de Persona y de intervenciones históricas.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2227000007' AS codigo, '222700' AS padre_codigo, 'Reactivación de Instructor' AS nombre, 'Hecho funcional de reactivación docente mediante actuación autorizada, sin nueva identidad.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020001' AS codigo, '222902' AS padre_codigo, 'Constitución de la asignación' AS nombre, 'Hecho de asignación inicial; distinto del instante técnico de persistencia y del comienzo de vigencia.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020002' AS codigo, '222902' AS padre_codigo, 'Inicio de vigencia' AS nombre, 'Inicio funcional del periodo/condiciones de una versión de la asignación.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020003' AS codigo, '222902' AS padre_codigo, 'Fin de vigencia' AS nombre, 'Fin funcional del periodo/condiciones de una versión de la asignación.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020004' AS codigo, '222902' AS padre_codigo, 'Modificación de condiciones' AS nombre, 'Hecho funcional de modificación que conserva versión, actor y condiciones anteriores.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020005' AS codigo, '222902' AS padre_codigo, 'Baja de la asignación' AS nombre, 'Hecho funcional de desactivación autorizado, conservando la misma relación y la cobertura por defecto exigible.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020006' AS codigo, '222902' AS padre_codigo, 'Reactivación de la asignación' AS nombre, 'Hecho funcional de reactivación autorizado de la misma asignación, con condiciones y versión conservadas.' AS descripcion, 6 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229030001' AS codigo, '222903' AS padre_codigo, 'Alta de Usuario' AS nombre, 'Hecho funcional de constitución de la identidad de acceso cuando deba conservarse; distinto de created_at.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229030002' AS codigo, '222903' AS padre_codigo, 'Baja de Usuario' AS nombre, 'Hecho funcional de desactivación de la cuenta, distinto de bloqueo temporal o simple fallo de autenticación.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229030003' AS codigo, '222903' AS padre_codigo, 'Reactivación de Usuario' AS nombre, 'Hecho funcional de recuperación autorizada de la disponibilidad de la misma cuenta.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229040001' AS codigo, '222904' AS padre_codigo, 'Publicación' AS nombre, 'Fecha de publicación de la disposición o redacción con contexto conocido' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229040002' AS codigo, '222904' AS padre_codigo, 'Inicio de vigencia' AS nombre, 'Inicio temporal según alcance; no aplicabilidad automática de todos los artículos' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229040003' AS codigo, '222904' AS padre_codigo, 'Fin de vigencia' AS nombre, 'Fin temporal según alcance; no borrar las aplicaciones históricas' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000001' AS codigo, '311000' AS padre_codigo, 'Propio' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000002' AS codigo, '311000' AS padre_codigo, 'Colaborador' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000003' AS codigo, '311000' AS padre_codigo, 'Externo' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000004' AS codigo, '311000' AS padre_codigo, 'Temporal' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000005' AS codigo, '311000' AS padre_codigo, 'Administrativo' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000006' AS codigo, '311000' AS padre_codigo, 'Operativo' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 6 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6100010004' AS codigo, '610001' AS padre_codigo, 'Pendiente' AS nombre, 'Restricción pendiente de la actuación indicada por el proceso; no impone por sí sola verificación de email.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6100010005' AS codigo, '610001' AS padre_codigo, 'Suspendido' AS nombre, 'Restricción administrativa de acceso que requiere actuación y facultad responsables.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6130000001' AS codigo, '613000' AS padre_codigo, 'General' AS nombre, 'Ámbito general expresamente declarado y autorizado; no se infiere de referencias ausentes.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6130000002' AS codigo, '613000' AS padre_codigo, 'Empresa' AS nombre, 'La asignación queda delimitada por la Empresa referida.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6130000003' AS codigo, '613000' AS padre_codigo, 'Centro' AS nombre, 'La asignación queda delimitada por el Centro referido.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6130000004' AS codigo, '613000' AS padre_codigo, 'Acta' AS nombre, 'La asignación queda delimitada por el Acta referida.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6131000001' AS codigo, '613100' AS padre_codigo, 'Manual' AS nombre, 'Asignación constituida mediante actuación autorizada con Usuario asignador real identificado.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6131000002' AS codigo, '613100' AS padre_codigo, 'Automática del Rol por defecto' AS nombre, 'Asignación UsuarioRol por el procedimiento de alta y la Configuracion efectiva, con origen/solicitante trazables; no aplicable inicialmente a PermisoRol.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
)
SELECT 94 AS nodos_esperados, COUNT(t.id) AS nodos_presentes,
 SUM(CASE WHEN t.id IS NOT NULL AND (BINARY t.nombre <=> BINARY s.nombre)
      AND (BINARY t.descripcion <=> BINARY s.descripcion)
      AND t.orden=s.orden AND t.activo=1 AND t.deleted_at IS NULL AND t.politica_id IS NULL
      AND (BINARY p.codigo <=> BINARY s.padre_codigo) THEN 1 ELSE 0 END) AS nodos_coincidentes
 FROM esperados s LEFT JOIN tipos t ON t.codigo=s.codigo LEFT JOIN tipos p ON p.id=t.padre_id;
WITH esperados AS (
SELECT '100' AS codigo, NULL AS padre_codigo, 'Personas y contacto' AS nombre, 'agrupador de familia' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '220' AS codigo, NULL AS padre_codigo, 'Uso de recursos y temporalidad' AS nombre, 'agrupador de familia' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '600' AS codigo, NULL AS padre_codigo, 'Acceso y referencias de seguridad' AS nombre, 'agrupador de familia' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '200' AS codigo, NULL AS padre_codigo, 'Estado y Resultado' AS nombre, 'Agrupador inicial de navegación; no es una opción de selección final.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §11. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '210' AS codigo, NULL AS padre_codigo, 'Formación' AS nombre, 'Agrupador inicial de navegación; no es una opción de selección final.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §11. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '310' AS codigo, NULL AS padre_codigo, 'Centros y lugares' AS nombre, 'Agrupador inicial de navegación; no es una opción de selección final.' AS descripcion, 6 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §11. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '120000' AS codigo, '100' AS padre_codigo, 'Documentos aceptados para identificación' AS nombre, 'agrupador de uso' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '110100' AS codigo, '100' AS padre_codigo, 'Sexo registrado' AS nombre, 'agrupador de uso' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '200000' AS codigo, '200' AS padre_codigo, 'Estados de Acta' AS nombre, 'Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '200003' AS codigo, '200' AS padre_codigo, 'Estados de participación del AlumnoActa' AS nombre, 'Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '211120' AS codigo, '210' AS padre_codigo, 'Naturaleza de la entrada académica' AS nombre, 'Nuevo para distinguir naturaleza, no denominaciones concretas' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '211110' AS codigo, '210' AS padre_codigo, 'Niveles disponibles' AS nombre, 'Reutilizado; descripción sin efectos de habilitación' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222200' AS codigo, '220' AS padre_codigo, 'Fechas personales' AS nombre, 'agrupador de uso' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222201' AS codigo, '220' AS padre_codigo, 'Fechas de la ficha de Alumno' AS nombre, 'agrupador de uso' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222700' AS codigo, '220' AS padre_codigo, 'Fechas de la ficha de Instructor' AS nombre, 'agrupador de uso' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222903' AS codigo, '220' AS padre_codigo, 'Fechas funcionales de Usuario' AS nombre, 'agrupador de uso' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222902' AS codigo, '220' AS padre_codigo, 'Fechas de asignaciones de seguridad' AS nombre, 'agrupador de uso' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222100' AS codigo, '220' AS padre_codigo, 'Fechas del ciclo de vida del título' AS nombre, 'Reutilizado; dos adiciones para aplicación de la definición' AS descripcion, 6 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222904' AS codigo, '220' AS padre_codigo, 'Fechas de Normativa' AS nombre, 'Nuevo para el elemento asociado Normativa' AS descripcion, 7 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222000' AS codigo, '220' AS padre_codigo, 'Fechas del Acta' AS nombre, 'Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.' AS descripcion, 8 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222300' AS codigo, '220' AS padre_codigo, 'Fechas de participación del AlumnoActa' AS nombre, 'Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.' AS descripcion, 9 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '311000' AS codigo, '310' AS padre_codigo, 'Modalidades de centro' AS nombre, 'Agrupador descriptivo; no acredita propiedad jurídica ni función en un Acta.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '610001' AS codigo, '600' AS padre_codigo, 'Situación adicional de acceso' AS nombre, 'agrupador de uso' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '613000' AS codigo, '600' AS padre_codigo, 'Clases de ámbito de asignación' AS nombre, 'agrupador de uso' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '613100' AS codigo, '600' AS padre_codigo, 'Orígenes de asignación' AS nombre, 'agrupador de uso' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '1101000001' AS codigo, '110100' AS padre_codigo, 'Hombre' AS nombre, 'Valor registrado para el uso documental de sexo; alias histórico masculino.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '1101000002' AS codigo, '110100' AS padre_codigo, 'Mujer' AS nombre, 'Valor registrado para el uso documental de sexo; alias histórico femenino.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '1200000001' AS codigo, '120000' AS padre_codigo, 'DNI' AS nombre, 'Documento Nacional de Identidad; validación de formato y control correspondiente.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '1200000002' AS codigo, '120000' AS padre_codigo, 'NIE' AS nombre, 'Número de Identificación de Extranjero; validación de formato y control correspondiente.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '1200000003' AS codigo, '120000' AS padre_codigo, 'Pasaporte' AS nombre, 'Identificación mediante pasaporte; reglas según esquema y emisor cuando sean necesarios.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000000001' AS codigo, '200000' AS padre_codigo, 'Borrador' AS nombre, 'Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000000002' AS codigo, '200000' AS padre_codigo, 'Abierta' AS nombre, 'Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000000003' AS codigo, '200000' AS padre_codigo, 'Cerrada' AS nombre, 'Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000000004' AS codigo, '200000' AS padre_codigo, 'Cancelada' AS nombre, 'Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000000005' AS codigo, '200000' AS padre_codigo, 'Suspendida' AS nombre, 'Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000030001' AS codigo, '200003' AS padre_codigo, 'Incorporado' AS nombre, 'Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000030002' AS codigo, '200003' AS padre_codigo, 'En curso' AS nombre, 'Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000030003' AS codigo, '200003' AS padre_codigo, 'Finalizado' AS nombre, 'Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000030004' AS codigo, '200003' AS padre_codigo, 'Baja' AS nombre, 'Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111100001' AS codigo, '211110' AS padre_codigo, 'Básico' AS nombre, 'Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111100002' AS codigo, '211110' AS padre_codigo, 'Intermedio' AS nombre, 'Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111100003' AS codigo, '211110' AS padre_codigo, 'Avanzado' AS nombre, 'Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111100004' AS codigo, '211110' AS padre_codigo, 'Profesional' AS nombre, 'Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111100005' AS codigo, '211110' AS padre_codigo, 'Especializado' AS nombre, 'Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111200001' AS codigo, '211120' AS padre_codigo, 'Título' AS nombre, 'Naturaleza de la entrada, no titulación obtenida por una Persona' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111200002' AS codigo, '211120' AS padre_codigo, 'Licencia' AS nombre, 'Naturaleza diferenciada; no se convierte en Título por el nombre técnico de la clase' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000001' AS codigo, '222000' AS padre_codigo, 'Inicio' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000002' AS codigo, '222000' AS padre_codigo, 'Fin' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000007' AS codigo, '222000' AS padre_codigo, 'Cierre' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000008' AS codigo, '222000' AS padre_codigo, 'Reapertura' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000009' AS codigo, '222000' AS padre_codigo, 'Cancelación' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000010' AS codigo, '222000' AS padre_codigo, 'Límite de matrícula' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 6 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000011' AS codigo, '222000' AS padre_codigo, 'Decisión de realización' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 7 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000012' AS codigo, '222000' AS padre_codigo, 'Consolidación de preparación' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 8 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2221000005' AS codigo, '222100' AS padre_codigo, 'Inicio de aplicación de la definición' AS nombre, 'Hecho de aplicación de una versión/alcance del catálogo, no expedición individual' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2221000006' AS codigo, '222100' AS padre_codigo, 'Fin de aplicación de la definición' AS nombre, 'Fin de esa versión/alcance, no caducidad de una titulación individual' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222000001' AS codigo, '222200' AS padre_codigo, 'Nacimiento' AS nombre, 'Hecho de nacimiento de Persona con precisión y validación exigibles al contexto.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222000002' AS codigo, '222200' AS padre_codigo, 'Alta personal' AS nombre, 'Hecho funcional de alta personal cuando el proceso deba conservarlo; distinto de created_at.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222000003' AS codigo, '222200' AS padre_codigo, 'Baja personal' AS nombre, 'Hecho funcional de baja de Persona, sin borrar identidad ni participaciones.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222010001' AS codigo, '222201' AS padre_codigo, 'Constitución de la condición de Alumno' AS nombre, 'Hecho de constitución válida de la ficha académica; inicialmente procede de incorporación a AlumnoActa.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222010002' AS codigo, '222201' AS padre_codigo, 'Baja de la condición de Alumno' AS nombre, 'Hecho funcional de desactivación de la ficha académica, independiente de Persona y de participaciones históricas.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222010003' AS codigo, '222201' AS padre_codigo, 'Reactivación de la condición de Alumno' AS nombre, 'Hecho funcional de reactivación académica mediante actuación autorizada; no nueva identidad.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2223000002' AS codigo, '222300' AS padre_codigo, 'Caducidad' AS nombre, 'Fecha de participación en AlumnoActa. Caducidad sólo de sus condiciones, no de una titulación. Propietario y contexto propios.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2223000004' AS codigo, '222300' AS padre_codigo, 'Alta de inscripción' AS nombre, 'Fecha de participación en AlumnoActa. Caducidad sólo de sus condiciones, no de una titulación. Propietario y contexto propios.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2223000005' AS codigo, '222300' AS padre_codigo, 'Baja de inscripción' AS nombre, 'Fecha de participación en AlumnoActa. Caducidad sólo de sus condiciones, no de una titulación. Propietario y contexto propios.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2227000001' AS codigo, '222700' AS padre_codigo, 'Alta de Instructor' AS nombre, 'Hecho funcional de constitución de la condición docente.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2227000002' AS codigo, '222700' AS padre_codigo, 'Baja de Instructor' AS nombre, 'Hecho funcional de desactivación docente, independiente de Persona y de intervenciones históricas.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2227000007' AS codigo, '222700' AS padre_codigo, 'Reactivación de Instructor' AS nombre, 'Hecho funcional de reactivación docente mediante actuación autorizada, sin nueva identidad.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020001' AS codigo, '222902' AS padre_codigo, 'Constitución de la asignación' AS nombre, 'Hecho de asignación inicial; distinto del instante técnico de persistencia y del comienzo de vigencia.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020002' AS codigo, '222902' AS padre_codigo, 'Inicio de vigencia' AS nombre, 'Inicio funcional del periodo/condiciones de una versión de la asignación.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020003' AS codigo, '222902' AS padre_codigo, 'Fin de vigencia' AS nombre, 'Fin funcional del periodo/condiciones de una versión de la asignación.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020004' AS codigo, '222902' AS padre_codigo, 'Modificación de condiciones' AS nombre, 'Hecho funcional de modificación que conserva versión, actor y condiciones anteriores.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020005' AS codigo, '222902' AS padre_codigo, 'Baja de la asignación' AS nombre, 'Hecho funcional de desactivación autorizado, conservando la misma relación y la cobertura por defecto exigible.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020006' AS codigo, '222902' AS padre_codigo, 'Reactivación de la asignación' AS nombre, 'Hecho funcional de reactivación autorizado de la misma asignación, con condiciones y versión conservadas.' AS descripcion, 6 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229030001' AS codigo, '222903' AS padre_codigo, 'Alta de Usuario' AS nombre, 'Hecho funcional de constitución de la identidad de acceso cuando deba conservarse; distinto de created_at.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229030002' AS codigo, '222903' AS padre_codigo, 'Baja de Usuario' AS nombre, 'Hecho funcional de desactivación de la cuenta, distinto de bloqueo temporal o simple fallo de autenticación.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229030003' AS codigo, '222903' AS padre_codigo, 'Reactivación de Usuario' AS nombre, 'Hecho funcional de recuperación autorizada de la disponibilidad de la misma cuenta.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229040001' AS codigo, '222904' AS padre_codigo, 'Publicación' AS nombre, 'Fecha de publicación de la disposición o redacción con contexto conocido' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229040002' AS codigo, '222904' AS padre_codigo, 'Inicio de vigencia' AS nombre, 'Inicio temporal según alcance; no aplicabilidad automática de todos los artículos' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229040003' AS codigo, '222904' AS padre_codigo, 'Fin de vigencia' AS nombre, 'Fin temporal según alcance; no borrar las aplicaciones históricas' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000001' AS codigo, '311000' AS padre_codigo, 'Propio' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000002' AS codigo, '311000' AS padre_codigo, 'Colaborador' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000003' AS codigo, '311000' AS padre_codigo, 'Externo' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000004' AS codigo, '311000' AS padre_codigo, 'Temporal' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000005' AS codigo, '311000' AS padre_codigo, 'Administrativo' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000006' AS codigo, '311000' AS padre_codigo, 'Operativo' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 6 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6100010004' AS codigo, '610001' AS padre_codigo, 'Pendiente' AS nombre, 'Restricción pendiente de la actuación indicada por el proceso; no impone por sí sola verificación de email.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6100010005' AS codigo, '610001' AS padre_codigo, 'Suspendido' AS nombre, 'Restricción administrativa de acceso que requiere actuación y facultad responsables.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6130000001' AS codigo, '613000' AS padre_codigo, 'General' AS nombre, 'Ámbito general expresamente declarado y autorizado; no se infiere de referencias ausentes.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6130000002' AS codigo, '613000' AS padre_codigo, 'Empresa' AS nombre, 'La asignación queda delimitada por la Empresa referida.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6130000003' AS codigo, '613000' AS padre_codigo, 'Centro' AS nombre, 'La asignación queda delimitada por el Centro referido.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6130000004' AS codigo, '613000' AS padre_codigo, 'Acta' AS nombre, 'La asignación queda delimitada por el Acta referida.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6131000001' AS codigo, '613100' AS padre_codigo, 'Manual' AS nombre, 'Asignación constituida mediante actuación autorizada con Usuario asignador real identificado.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6131000002' AS codigo, '613100' AS padre_codigo, 'Automática del Rol por defecto' AS nombre, 'Asignación UsuarioRol por el procedimiento de alta y la Configuracion efectiva, con origen/solicitante trazables; no aplicable inicialmente a PermisoRol.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
)
SELECT s.codigo,s.nombre AS nombre_esperado,t.nombre AS nombre_en_bd,s.padre_codigo,p.codigo AS padre_en_bd
 FROM esperados s LEFT JOIN tipos t ON t.codigo=s.codigo LEFT JOIN tipos p ON p.id=t.padre_id
 WHERE t.id IS NULL OR NOT ((BINARY t.nombre <=> BINARY s.nombre)
      AND (BINARY t.descripcion <=> BINARY s.descripcion)
      AND t.orden=s.orden AND t.activo=1 AND t.deleted_at IS NULL AND t.politica_id IS NULL
      AND (BINARY p.codigo <=> BINARY s.padre_codigo));
WITH esperados AS (
SELECT '100' AS codigo, NULL AS padre_codigo, 'Personas y contacto' AS nombre, 'agrupador de familia' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '220' AS codigo, NULL AS padre_codigo, 'Uso de recursos y temporalidad' AS nombre, 'agrupador de familia' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '600' AS codigo, NULL AS padre_codigo, 'Acceso y referencias de seguridad' AS nombre, 'agrupador de familia' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '200' AS codigo, NULL AS padre_codigo, 'Estado y Resultado' AS nombre, 'Agrupador inicial de navegación; no es una opción de selección final.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §11. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '210' AS codigo, NULL AS padre_codigo, 'Formación' AS nombre, 'Agrupador inicial de navegación; no es una opción de selección final.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §11. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '310' AS codigo, NULL AS padre_codigo, 'Centros y lugares' AS nombre, 'Agrupador inicial de navegación; no es una opción de selección final.' AS descripcion, 6 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §11. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '120000' AS codigo, '100' AS padre_codigo, 'Documentos aceptados para identificación' AS nombre, 'agrupador de uso' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '110100' AS codigo, '100' AS padre_codigo, 'Sexo registrado' AS nombre, 'agrupador de uso' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '200000' AS codigo, '200' AS padre_codigo, 'Estados de Acta' AS nombre, 'Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '200003' AS codigo, '200' AS padre_codigo, 'Estados de participación del AlumnoActa' AS nombre, 'Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '211120' AS codigo, '210' AS padre_codigo, 'Naturaleza de la entrada académica' AS nombre, 'Nuevo para distinguir naturaleza, no denominaciones concretas' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '211110' AS codigo, '210' AS padre_codigo, 'Niveles disponibles' AS nombre, 'Reutilizado; descripción sin efectos de habilitación' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222200' AS codigo, '220' AS padre_codigo, 'Fechas personales' AS nombre, 'agrupador de uso' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222201' AS codigo, '220' AS padre_codigo, 'Fechas de la ficha de Alumno' AS nombre, 'agrupador de uso' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222700' AS codigo, '220' AS padre_codigo, 'Fechas de la ficha de Instructor' AS nombre, 'agrupador de uso' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222903' AS codigo, '220' AS padre_codigo, 'Fechas funcionales de Usuario' AS nombre, 'agrupador de uso' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222902' AS codigo, '220' AS padre_codigo, 'Fechas de asignaciones de seguridad' AS nombre, 'agrupador de uso' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222100' AS codigo, '220' AS padre_codigo, 'Fechas del ciclo de vida del título' AS nombre, 'Reutilizado; dos adiciones para aplicación de la definición' AS descripcion, 6 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222904' AS codigo, '220' AS padre_codigo, 'Fechas de Normativa' AS nombre, 'Nuevo para el elemento asociado Normativa' AS descripcion, 7 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222000' AS codigo, '220' AS padre_codigo, 'Fechas del Acta' AS nombre, 'Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.' AS descripcion, 8 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '222300' AS codigo, '220' AS padre_codigo, 'Fechas de participación del AlumnoActa' AS nombre, 'Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.' AS descripcion, 9 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '311000' AS codigo, '310' AS padre_codigo, 'Modalidades de centro' AS nombre, 'Agrupador descriptivo; no acredita propiedad jurídica ni función en un Acta.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '610001' AS codigo, '600' AS padre_codigo, 'Situación adicional de acceso' AS nombre, 'agrupador de uso' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '613000' AS codigo, '600' AS padre_codigo, 'Clases de ámbito de asignación' AS nombre, 'agrupador de uso' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '613100' AS codigo, '600' AS padre_codigo, 'Orígenes de asignación' AS nombre, 'agrupador de uso' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '1101000001' AS codigo, '110100' AS padre_codigo, 'Hombre' AS nombre, 'Valor registrado para el uso documental de sexo; alias histórico masculino.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '1101000002' AS codigo, '110100' AS padre_codigo, 'Mujer' AS nombre, 'Valor registrado para el uso documental de sexo; alias histórico femenino.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '1200000001' AS codigo, '120000' AS padre_codigo, 'DNI' AS nombre, 'Documento Nacional de Identidad; validación de formato y control correspondiente.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '1200000002' AS codigo, '120000' AS padre_codigo, 'NIE' AS nombre, 'Número de Identificación de Extranjero; validación de formato y control correspondiente.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '1200000003' AS codigo, '120000' AS padre_codigo, 'Pasaporte' AS nombre, 'Identificación mediante pasaporte; reglas según esquema y emisor cuando sean necesarios.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000000001' AS codigo, '200000' AS padre_codigo, 'Borrador' AS nombre, 'Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000000002' AS codigo, '200000' AS padre_codigo, 'Abierta' AS nombre, 'Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000000003' AS codigo, '200000' AS padre_codigo, 'Cerrada' AS nombre, 'Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000000004' AS codigo, '200000' AS padre_codigo, 'Cancelada' AS nombre, 'Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000000005' AS codigo, '200000' AS padre_codigo, 'Suspendida' AS nombre, 'Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000030001' AS codigo, '200003' AS padre_codigo, 'Incorporado' AS nombre, 'Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000030002' AS codigo, '200003' AS padre_codigo, 'En curso' AS nombre, 'Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000030003' AS codigo, '200003' AS padre_codigo, 'Finalizado' AS nombre, 'Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2000030004' AS codigo, '200003' AS padre_codigo, 'Baja' AS nombre, 'Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111100001' AS codigo, '211110' AS padre_codigo, 'Básico' AS nombre, 'Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111100002' AS codigo, '211110' AS padre_codigo, 'Intermedio' AS nombre, 'Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111100003' AS codigo, '211110' AS padre_codigo, 'Avanzado' AS nombre, 'Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111100004' AS codigo, '211110' AS padre_codigo, 'Profesional' AS nombre, 'Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111100005' AS codigo, '211110' AS padre_codigo, 'Especializado' AS nombre, 'Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111200001' AS codigo, '211120' AS padre_codigo, 'Título' AS nombre, 'Naturaleza de la entrada, no titulación obtenida por una Persona' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2111200002' AS codigo, '211120' AS padre_codigo, 'Licencia' AS nombre, 'Naturaleza diferenciada; no se convierte en Título por el nombre técnico de la clase' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000001' AS codigo, '222000' AS padre_codigo, 'Inicio' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000002' AS codigo, '222000' AS padre_codigo, 'Fin' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000007' AS codigo, '222000' AS padre_codigo, 'Cierre' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000008' AS codigo, '222000' AS padre_codigo, 'Reapertura' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000009' AS codigo, '222000' AS padre_codigo, 'Cancelación' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000010' AS codigo, '222000' AS padre_codigo, 'Límite de matrícula' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 6 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000011' AS codigo, '222000' AS padre_codigo, 'Decisión de realización' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 7 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2220000012' AS codigo, '222000' AS padre_codigo, 'Consolidación de preparación' AS nombre, 'Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.' AS descripcion, 8 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2221000005' AS codigo, '222100' AS padre_codigo, 'Inicio de aplicación de la definición' AS nombre, 'Hecho de aplicación de una versión/alcance del catálogo, no expedición individual' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2221000006' AS codigo, '222100' AS padre_codigo, 'Fin de aplicación de la definición' AS nombre, 'Fin de esa versión/alcance, no caducidad de una titulación individual' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222000001' AS codigo, '222200' AS padre_codigo, 'Nacimiento' AS nombre, 'Hecho de nacimiento de Persona con precisión y validación exigibles al contexto.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222000002' AS codigo, '222200' AS padre_codigo, 'Alta personal' AS nombre, 'Hecho funcional de alta personal cuando el proceso deba conservarlo; distinto de created_at.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222000003' AS codigo, '222200' AS padre_codigo, 'Baja personal' AS nombre, 'Hecho funcional de baja de Persona, sin borrar identidad ni participaciones.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222010001' AS codigo, '222201' AS padre_codigo, 'Constitución de la condición de Alumno' AS nombre, 'Hecho de constitución válida de la ficha académica; inicialmente procede de incorporación a AlumnoActa.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222010002' AS codigo, '222201' AS padre_codigo, 'Baja de la condición de Alumno' AS nombre, 'Hecho funcional de desactivación de la ficha académica, independiente de Persona y de participaciones históricas.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2222010003' AS codigo, '222201' AS padre_codigo, 'Reactivación de la condición de Alumno' AS nombre, 'Hecho funcional de reactivación académica mediante actuación autorizada; no nueva identidad.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2223000002' AS codigo, '222300' AS padre_codigo, 'Caducidad' AS nombre, 'Fecha de participación en AlumnoActa. Caducidad sólo de sus condiciones, no de una titulación. Propietario y contexto propios.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2223000004' AS codigo, '222300' AS padre_codigo, 'Alta de inscripción' AS nombre, 'Fecha de participación en AlumnoActa. Caducidad sólo de sus condiciones, no de una titulación. Propietario y contexto propios.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2223000005' AS codigo, '222300' AS padre_codigo, 'Baja de inscripción' AS nombre, 'Fecha de participación en AlumnoActa. Caducidad sólo de sus condiciones, no de una titulación. Propietario y contexto propios.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2227000001' AS codigo, '222700' AS padre_codigo, 'Alta de Instructor' AS nombre, 'Hecho funcional de constitución de la condición docente.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2227000002' AS codigo, '222700' AS padre_codigo, 'Baja de Instructor' AS nombre, 'Hecho funcional de desactivación docente, independiente de Persona y de intervenciones históricas.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2227000007' AS codigo, '222700' AS padre_codigo, 'Reactivación de Instructor' AS nombre, 'Hecho funcional de reactivación docente mediante actuación autorizada, sin nueva identidad.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020001' AS codigo, '222902' AS padre_codigo, 'Constitución de la asignación' AS nombre, 'Hecho de asignación inicial; distinto del instante técnico de persistencia y del comienzo de vigencia.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020002' AS codigo, '222902' AS padre_codigo, 'Inicio de vigencia' AS nombre, 'Inicio funcional del periodo/condiciones de una versión de la asignación.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020003' AS codigo, '222902' AS padre_codigo, 'Fin de vigencia' AS nombre, 'Fin funcional del periodo/condiciones de una versión de la asignación.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020004' AS codigo, '222902' AS padre_codigo, 'Modificación de condiciones' AS nombre, 'Hecho funcional de modificación que conserva versión, actor y condiciones anteriores.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020005' AS codigo, '222902' AS padre_codigo, 'Baja de la asignación' AS nombre, 'Hecho funcional de desactivación autorizado, conservando la misma relación y la cobertura por defecto exigible.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229020006' AS codigo, '222902' AS padre_codigo, 'Reactivación de la asignación' AS nombre, 'Hecho funcional de reactivación autorizado de la misma asignación, con condiciones y versión conservadas.' AS descripcion, 6 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229030001' AS codigo, '222903' AS padre_codigo, 'Alta de Usuario' AS nombre, 'Hecho funcional de constitución de la identidad de acceso cuando deba conservarse; distinto de created_at.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229030002' AS codigo, '222903' AS padre_codigo, 'Baja de Usuario' AS nombre, 'Hecho funcional de desactivación de la cuenta, distinto de bloqueo temporal o simple fallo de autenticación.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229030003' AS codigo, '222903' AS padre_codigo, 'Reactivación de Usuario' AS nombre, 'Hecho funcional de recuperación autorizada de la disponibilidad de la misma cuenta.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229040001' AS codigo, '222904' AS padre_codigo, 'Publicación' AS nombre, 'Fecha de publicación de la disposición o redacción con contexto conocido' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229040002' AS codigo, '222904' AS padre_codigo, 'Inicio de vigencia' AS nombre, 'Inicio temporal según alcance; no aplicabilidad automática de todos los artículos' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '2229040003' AS codigo, '222904' AS padre_codigo, 'Fin de vigencia' AS nombre, 'Fin temporal según alcance; no borrar las aplicaciones históricas' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000001' AS codigo, '311000' AS padre_codigo, 'Propio' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000002' AS codigo, '311000' AS padre_codigo, 'Colaborador' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000003' AS codigo, '311000' AS padre_codigo, 'Externo' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000004' AS codigo, '311000' AS padre_codigo, 'Temporal' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000005' AS codigo, '311000' AS padre_codigo, 'Administrativo' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 5 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '3110000006' AS codigo, '311000' AS padre_codigo, 'Operativo' AS nombre, 'Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.' AS descripcion, 6 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6100010004' AS codigo, '610001' AS padre_codigo, 'Pendiente' AS nombre, 'Restricción pendiente de la actuación indicada por el proceso; no impone por sí sola verificación de email.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6100010005' AS codigo, '610001' AS padre_codigo, 'Suspendido' AS nombre, 'Restricción administrativa de acceso que requiere actuación y facultad responsables.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6130000001' AS codigo, '613000' AS padre_codigo, 'General' AS nombre, 'Ámbito general expresamente declarado y autorizado; no se infiere de referencias ausentes.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6130000002' AS codigo, '613000' AS padre_codigo, 'Empresa' AS nombre, 'La asignación queda delimitada por la Empresa referida.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6130000003' AS codigo, '613000' AS padre_codigo, 'Centro' AS nombre, 'La asignación queda delimitada por el Centro referido.' AS descripcion, 3 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6130000004' AS codigo, '613000' AS padre_codigo, 'Acta' AS nombre, 'La asignación queda delimitada por el Acta referida.' AS descripcion, 4 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6131000001' AS codigo, '613100' AS padre_codigo, 'Manual' AS nombre, 'Asignación constituida mediante actuación autorizada con Usuario asignador real identificado.' AS descripcion, 1 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
UNION ALL
SELECT '6131000002' AS codigo, '613100' AS padre_codigo, 'Automática del Rol por defecto' AS nombre, 'Asignación UsuarioRol por el procedimiento de alta y la Configuracion efectiva, con origen/solicitante trazables; no aplicable inicialmente a PermisoRol.' AS descripcion, 2 AS orden, 'Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.' AS fundamento
)
SELECT s.codigo, COUNT(pr.id) AS procedencias_exactas
 FROM esperados s LEFT JOIN tipos t ON t.codigo=s.codigo
 LEFT JOIN procedencias_tipo pr ON pr.tipo_id=t.id
 AND pr.modalidad_incorporacion='base' AND BINARY pr.referencia_fuente=BINARY 'DOM-004 1.49; carga-tecnica-nucleo-20261124-v1'
 AND BINARY pr.version_fuente=BINARY '1.49' AND BINARY pr.codigo_en_fuente=BINARY s.codigo
 AND BINARY pr.fundamento=BINARY s.fundamento AND pr.activo=1 AND pr.deleted_at IS NULL
 AND pr.autor_id IS NULL AND pr.empresa_origen_id IS NULL
 GROUP BY s.codigo HAVING COUNT(pr.id)<>1;
SELECT 'empresas' AS tabla, COUNT(*) AS registros FROM empresas
UNION ALL SELECT 'titulos',COUNT(*) FROM titulos
UNION ALL SELECT 'usuarios',COUNT(*) FROM usuarios
UNION ALL SELECT 'personas',COUNT(*) FROM personas
UNION ALL SELECT 'alumnos',COUNT(*) FROM alumnos
UNION ALL SELECT 'actas',COUNT(*) FROM actas;
