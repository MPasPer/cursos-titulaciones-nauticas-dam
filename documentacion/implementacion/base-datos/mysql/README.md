# Instalación MySQL consolidada

[Instalar la versión local del tribunal](demo/README.md)


**Descripción:** Instalación completa de la estructura del modelo en una base nueva, con una guía, tres archivos SQL de estructura y dos de catálogo inicial. Reemplaza la secuencia de ampliaciones para nuevas instalaciones; no modifica la base de trabajo ya creada.

**Versión:** 1.0 preparada · **Estado:** En revisión · **Fecha:** 2026-11-24.

## Contenido y orden

| Archivo | Función |
|---|---|
| [00-crear-base-nueva.sql](00-crear-base-nueva.sql) | Crea exclusivamente `cursos_nauticos_instalacion`. Si ya existe, produce error y se debe detener la ejecución. |
| [01-instalar-estructura.sql](01-instalar-estructura.sql) | Un único bloque ejecutable: 132 tablas con índices y CHECK, después 362 FK y finalmente los dos triggers de auditoría. |
| [02-verificar-instalacion.sql](02-verificar-instalacion.sql) | Reúne las seis comprobaciones conjuntas: entorno, columnas, FK, índices/restricciones, huérfanos y disponibilidad del núcleo Acta. |

La carga inicial parcial de Tipo se añade en 03/04. Empresas, títulos concretos y usuarios siguen pendientes; no cargar filas ficticias para obtener recuentos positivos.

## Preparación

La estructura procede del volcado aportado de MySQL **8.4.13**, no de una conversión desde otro motor. Utiliza InnoDB, utf8mb4 y `utf8mb4_es_0900_ai_ci`, además de los cotejamientos específicos de columnas conservados del original. No se acredita compatibilidad con MariaDB ni versiones anteriores.

Conectar desde DataGrip a la instancia elegida. El puerto 3316 corresponde al entorno de trabajo original; cada instalación debe usar su conexión real. No hay contraseñas, usuarios ni permisos precargados. La cuenta de instalación debe poder crear la base, tablas y triggers; no debe confundirse con la futura cuenta de aplicación.

El nombre de destino es **`cursos_nauticos_instalacion`** y aparece en los tres SQL. Para otro nombre, sustituirlo coherentemente en todos antes de ejecutar. Elegir un nombre NUEVO. Nunca sustituirlo por `cursos_nauticos_pruebas` para repetir la instalación sobre el trabajo existente.

## Ejecución

1. Ejecutar 00 completo. Continuar sólo si la creación terminó correctamente.
2. Ejecutar 01 completo y detener ante el primer error. Los tres apartados pertenecen a la misma instalación; no repetir ni saltar tablas selectivamente.
3. Ejecutar 02 completo. Examinar cada conjunto de resultados, no sólo el mensaje final del cliente.

La instalación no incluye DROP, TRUNCATE, desactivación de claves foráneas, datos ni un DEFINER ligado al ordenador del autor. Los triggers se crean con el contexto de la cuenta instaladora. No se usa IF NOT EXISTS para ocultar un esquema distinto.

El DDL puede dejar una instalación parcial si falla. En ese caso conservar el error y revisar la base nueva antes de cualquier recuperación; no presuponer una reversión automática ni reejecutar contra la base de trabajo.

## Resultados esperados

- 132 tablas, 1.984 columnas y 362 FK; todas las tablas InnoDB.
- Diferencias de tablas, columnas y FK: sin filas.
- Índices, CHECK y triggers: listados informativos. CHECK sin aplicar: sin filas. Las dos UK contextuales examinadas deben aparecer correctas.
- Huérfanos: sin filas.
- Los dos triggers de auditoría deben existir: `trg_aud_no_update` y `trg_aud_no_delete`.
- Empresas, títulos, tipos, usuarios, personas, alumnos y actas: cero registros mientras no se realice la carga inicial. No es un fallo.

02 conserva los límites del contraste original: tipos/nulabilidad y relaciones se comparan nominalmente; no certifica por sí solo todos los defaults, expresiones CHECK, permisos, reglas polimórficas o funcionales.

## Evidencia y límites

El responsable confirmó las comprobaciones por bloques y la revisión conjunta en la base original. El volcado aportado contiene 132 tablas y los dos triggers, sin INSERT. La transformación consolidada mantiene las definiciones físicas del volcado; las FK se separan únicamente para crearlas después de todas las tablas.

Se ha revisado estáticamente la correspondencia de la nueva instalación. **Esta nueva secuencia todavía necesita ejecutarse en MySQL en una base vacía.** Tampoco está acreditada la restauración de la copia ni el recorrido de aplicación. No presentar el paquete como una aplicación terminada.

Las futuras modificaciones tendrán migraciones propias: este instalador representa la línea base del 24-11-2026 y no sustituye un sistema de actualización de bases con datos.

## Carga técnica parcial del núcleo

Tras comprobar 00–02 en la base nueva, ejecutar [03-cargar-catalogo-nucleo.sql](03-cargar-catalogo-nucleo.sql) y [04-verificar-catalogo-nucleo.sql](04-verificar-catalogo-nucleo.sql). Ambos usan `cursos_nauticos_instalacion`.

[Alcance, precauciones de ejecución y resultados](../../../08-datos/catalogos/README.md): 94 nodos de Tipo y 94 procedencias; no incluye cuentas, empresas ni títulos concretos. Es inicialización técnica preparatoria, no implementación del CU de provisión.
