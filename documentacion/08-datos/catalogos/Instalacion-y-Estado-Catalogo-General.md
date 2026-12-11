# Catálogo general de Tipo

**Descripción.** Estado de la instalación del catálogo funcional, preparado a partir de DOM-004 1.49. Este documento acompaña al código de entrega y permite reproducir la comprobación en otro equipo.

| Fase | Evidencia |
|---|---|
| Ordenador principal | Miguel Ángel confirmó 94 tipos en `cursos_nauticos_pruebas`, puerto 3316. Antes de la ampliación obtuvo 0 familias, 0 grupos y 0 acciones en el diagnóstico de auditoría. |
| Carga general preparada | 1099 nodos previstos, con 902 valores y 197 agrupadores, incluidas 13 familias raíz. El manifiesto conserva los 94 nodos del núcleo. |
| Prueba de instalación en MySQL | 24-11-2026. Diagnóstico previo 1.099 esperados, 94 coincidentes, 1.005 pendientes y 0 conflictos. Miguel Ángel confirma ejecución correcta del 06 rectificado y total_tipos = 1099 en el 05 posterior, en el ordenador principal. |
| Presentación | La pantalla inicial se verificó en el ordenador. El portátil y el despliegue web tienen comprobaciones propias pendientes. |

## Instalar desde DataGrip

1. Usa el proyecto DataGrip `proyecto_FAVM` y una **consola nueva de la conexión de administración** que ya utilizaste para crear la base. En el ordenador el destino es `127.0.0.1:3316`. La cuenta Laravel `cursos_app` conserva su permiso de lectura. Se necesitan tablas temporales para el diagnóstico y permisos de rutina e inserción para la carga.
2. Ejecuta **05-diagnosticar-catalogo-general.sql** como archivo SQL completo, en dialecto MySQL, en una sesión dedicada. Aparecen un resumen, los códigos que requieren revisión, los conflictos de nombre dentro del mismo padre y el total actual. Con los 94 iniciales intactos se esperan **1099 esperados, 94 coincidentes, 1005 pendientes, 0 conflictos** y ambas listas de incidencias vacías. Si ya aplicaste las diez entradas de auditoría, espera 104 coincidentes y 995 pendientes. Un total mayor puede incluir extensiones locales.
3. Si hay diferencias o algún nombre en conflicto, conserva los resultados y revisa los registros indicados antes de aplicar. Si todo coincide, guarda una copia SQL actual de la base con el procedimiento de tu manual de instalación. Con el esquema ya instalado, ejecuta **06-cargar-catalogo-general.sql** entero mediante *Run SQL Script*, en una sola sesión, con detención al primer error. En caso de error conserva el primer mensaje. El procedimiento revierte sus inserciones si no completa la verificación. Un error posterior a COMMIT puede referirse a la limpieza de la rutina. Abre una consola nueva y repite el diagnóstico antes de reintentar. Si la rutina auxiliar ya existe, comprueba su definición y origen antes de retirarla.
4. Repite el **05**. Cierre esperado: **1099 coincidentes, 0 pendientes, 0 conflictos**, listas vacías. El total será 1099 si la base solo contiene el catálogo de la entrega. El 06 puede repetirse tras una ejecución completa y debe indicar cero inserciones con el mismo manifiesto. Anota equipo, fecha y resultados.
5. En otra instalación, revisa la conexión y la línea `USE` de ambos archivos para la base real. Ejecuta primero la instalación de la estructura si el destino es nuevo. El 06 incluye también el núcleo inicial y conserva su procedencia. Los scripts 03/04 continúan disponibles para reproducir la fase de 94 nodos. Con esta versión el paquete de diez tipos para acceso ya queda cubierto.

La instalación conserva las filas equivalentes y sus identificadores, además de los códigos ajenos al manifiesto. Si un código previsto existe con otra definición, política o procedencia, aparece para revisión. El catálogo identifica vocabulario. Las selecciones de cada uso, las políticas, los roles y el registro de auditoría tienen sus propios contratos y pruebas.

**Siguiente fase.** Tras confirmar la carga, retomar el inicio y cierre de sesión sobre `usuarios` con auditoría obligatoria. La autorización para operar con Actas se comprobará en su propio recorrido.
