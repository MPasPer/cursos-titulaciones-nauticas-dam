# Carga técnica inicial del catálogo del núcleo

**Descripción:** Carga parcial reproducible de Tipo para preparar personas, seguridad, centros, títulos y el núcleo Acta, con procedencia documental por nodo. No implementa la provisión funcional completa CU-054.

**Versión:** 1.0 preparada · **Estado:** En revisión · **Fecha:** 2026-11-24.

## Alcance exacto

**94 nodos: 6 familias, 19 agrupadores de uso y 69 valores**, más 94 registros de procedencia. Fuente: DOM-004 1.49, especialmente §§10–11, 22, 23.1, 26.1 y 30. No se deducen padres ni funciones desde los dígitos.

Incluye el alcance completo de DC-001 definido en §22; naturaleza y niveles descriptivos de Titulo, Fechas de definición y Normativa de §26.1; modalidades de Centro de §23.1; estados y Fechas admitidos de Acta/AlumnoActa de §30. Las familias necesarias se incluyen expresamente.

No es el catálogo general completo. No incorpora automáticamente las 632 filas históricas, reservas ni conceptos propios. Se excluyen del uso inicial Persona las alternativas históricas no admitidas de documento/sexo; activo/inactivo/bloqueado no se duplican como situación adicional de acceso; Suspenso no se carga como estado administrativo de AlumnoActa.

La función agrupador/valor se documenta en el CSV y el fundamento de procedencia; no se añade una columna de seleccionabilidad global. Activo no concede selección o mantenimiento. `politica_id=NULL` no significa permiso: políticas y selección por uso quedan pendientes de una carga específica documentada. No se fabrican políticas, reglas de autorización, cuentas, roles, permisos, empresas, títulos concretos ni hechos académicos.

Esta es una inicialización técnica preparatoria de la base de desarrollo, fuera del flujo funcional CU-054. No se declara ejecutado ese CU ni sus comprobaciones de autorización y conservación. No crea una auditoría ficticia ni un Usuario sistema para atribuir el trabajo. La procedencia se conserva con autor/empresa ausentes y fuente conocida.

## Ejecución en la base actual

Desde **federacion-vela/documentacion/implementacion/base-datos/mysql/31-carga-inicial-nucleo/**:

1. `03-cargar-catalogo-nucleo.sql`, completo, en la conexión de MySQL 8.4 del puerto 3316 y la base `cursos_nauticos_pruebas`.
2. `04-verificar-catalogo-nucleo.sql`, completo, en esa misma base.

Los números 03/04 se mantienen para compartir la secuencia de instalación consolidada de Cursos. **No ejecutar de nuevo 00–02 ni recrear la base existente.** La copia de seguridad anterior ya conserva el estado sin datos; no es necesario restaurarla para esta carga.

Usar una consola dedicada, sin otra transacción pendiente, y una sola ejecución de carga a la vez. La cuenta requiere CREATE ROUTINE, EXECUTE, ALTER ROUTINE (para retirar el auxiliar), CREATE TEMPORARY TABLES, SELECT e INSERT sobre el alcance correspondiente. No conceder esos permisos a una futura cuenta web por rutina.

03 utiliza DELIMITER para un procedimiento auxiliar con manejador de error. Ejecutar el archivo completo con un cliente que reconozca ese delimitador, como el modo de ejecución de scripts del cliente MySQL. Si DataGrip devuelve un error de delimitador o permisos, conservar el mensaje y detenerse; no ejecutar fragmentos del cuerpo como consultas independientes.

El auxiliar `sp_carga_tipo_nucleo_20261124` se crea, se invoca y se elimina al terminar correctamente. No se reemplaza un procedimiento preexistente con ese nombre. Si falla y el cliente se detiene antes de retirarlo, puede quedar el auxiliar; revisar el error antes de repetir. Los datos se revierten mediante el manejador transaccional cuando se produce una excepción durante la carga; el DDL del auxiliar no forma parte de esa reversión.

## Resultado esperado

| Paso | Primera ejecución sobre el catálogo vacío |
|---|---|
| 03 | resultado OK; nodos_del_paquete=94; nodos_insertados=94; nodos_ya_equivalentes=0. |
| 04, primer resultado | nodos_esperados=94; nodos_presentes=94; nodos_coincidentes=94. |
| 04, diferencias | Sin filas. |
| 04, procedencias inexactas/duplicadas | Sin filas. |
| 04, datos maestros | Empresas, títulos, usuarios, personas, alumnos y actas siguen vacíos. Es lo previsto. |

Si se repite 03 sin cambios, debe devolver OK con cero inserciones y 94 equivalentes, sin duplicar identidades ni procedencias. No se fuerza id=1 ni se reinician AUTO_INCREMENT; la copia original ya conservaba secuencias avanzadas por pruebas anteriores.

El script no actualiza, recodifica, reactiva ni borra nodos. Una diferencia de nombre, descripción, padre, orden, estado o política bloquea la carga. Un nodo coincidente sin la procedencia exacta de este paquete también la bloquea; no se adopta silenciosamente como propio. Extensiones ajenas al alcance se conservan. La repetición técnica no sustituye la autorización o la conservación funcional de una provisión posterior.

## Uso desde Cursos

En Cursos, los archivos 03 y 04 se añaden al mismo directorio que 00–02 y apuntan a `cursos_nauticos_instalacion`. Se ejecutan sólo después de instalar y comprobar allí la estructura. Son dos destinos alternativos, no dos copias que deban ejecutarse sobre la misma base. No cambiar el USE sin identificar expresamente el destino.

## Validación y siguiente paso

Códigos, padres, nombres y alcance cotejados con DOM-004. Se han probado la jerarquía, inserción, repetición sin duplicados, conservación de extensiones, rechazo de seis tipos de conflicto, falta de procedencia y reversión de un fallo mediante un modelo relacional independiente en SQLite. Los INSERT literales y diagnósticos se han analizado sintácticamente para MySQL. **El procedimiento no se ha ejecutado aquí en un servidor MySQL**; esas pruebas no equivalen a su ejecución real.

Después de confirmar 03/04: preparar Configuracion general y selección de los usos requeridos, identificar los datos maestros de la organización y títulos desde sus fuentes, y continuar el entorno de aplicación. El hecho de que existan estados y naturaleza no habilita todavía la creación funcional de Acta.
