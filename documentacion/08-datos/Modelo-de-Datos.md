# Modelo de datos

**Descripción:** Documento principal del modelo físico vigente, sus áreas, decisiones esenciales, fuentes y límites de implementación. Permite consultar el resultado sin recorrer las entregas incrementales.

**Versión:** 1.0 documental · **Estado:** En revisión · **Fecha:** 2026-11-24.

## Índice

- [Estado y alcance](#estado-y-alcance)
- [Organización funcional](#organización-funcional)
- [Decisiones comunes](#decisiones-comunes)
- [Reglas que necesitan implementación](#reglas-que-necesitan-implementación)
- [Consulta del detalle](#consulta-del-detalle)
- [Instalación y continuidad](#instalación-y-continuidad)

## Estado y alcance

El modelo contiene **132 tablas, 1.984 columnas y 362 claves foráneas**. La trazabilidad identifica 89 clases con tabla directa y 43 tablas auxiliares. El responsable confirma la creación por bloques y la revisión conjunta con los resultados previstos. El volcado entregado permite contrastar la estructura física y los dos triggers de auditoría.

La base todavía no contiene la carga inicial de Tipo ni datos maestros del recorrido Acta. Tener las tablas no equivale a tener una aplicación funcional ni a cubrir todas las reglas de escritura, seguridad o conservación histórica.

El objetivo de entrega es una aplicación accesible por Internet desde móvil y ordenador, con acceso autorizado y creación/consulta de Acta y sus datos principales. El resto se incorporará según el avance verificado. La cobertura del esquema no constituye una promesa de todos sus módulos para la primera entrega.

## Organización funcional

| Área | Contenido |
|---|---|
| Organización e identidad | Empresas, centros, personas, alumnos e instructores; identidad personal compartida donde corresponde. |
| Clasificación y configuración | Tipo jerárquico, usos, selección contextual, parámetros, valores y conservación de revisiones. |
| Seguridad | Usuarios, roles, permisos, asignaciones y antecedentes; identidad de acceso separada de Persona. |
| Contactos y tiempo | Direcciones, correos, teléfonos, vínculos de contacto, enlaces y fechas con propietario explícito. |
| Formación | Títulos, normativa, requisitos, programas y contenidos teóricos/prácticos. |
| Núcleo académico | Actas, incorporación de alumnos, intervenciones docentes y traslados entre actas. |
| Exámenes | Convocatorias, lugares, participaciones, resultados generales y parciales, revisiones. |
| Prácticas | Realización colectiva, contenidos, participación individual, instructores y tramos. |
| Recursos y movilidad | Lugares, buques, bases, vehículos, remolques, compatibilidades, asignaciones y desplazamientos. |
| Calendario y comunicaciones | Eventos, recordatorios, plantillas, notificaciones, destinatarios y preferencias. |
| Plantillas de acta | Datos reutilizables, previsiones de prácticas y recursos; procedencia opcional del acta. |
| Economía | Obligaciones, pagos, aplicaciones, apuntes, causantes, rectificaciones, efectos y antecedentes. |
| Auditoría | Actuaciones registradas, actor opcional, clasificación y protección frente a UPDATE/DELETE. |

La [procedencia de tablas](trazabilidad/Procedencia-de-Tablas.csv) identifica el bloque y script de origen de cada tabla. Es trazabilidad, no una obligación de instalar 30 bloques.

## Decisiones comunes

- Nombres de tablas y columnas en snake_case; FK con sufijo `_id`; claves y restricciones con sus prefijos documentados. Las definiciones exactas están en el diccionario y el SQL.
- Las identidades y FK usan BIGINT conforme al esquema. Alumno e Instructor comparten identidad con Persona; no se generan personas duplicadas ni otra identidad autónoma por ese papel.
- Las tablas puente simples conservan su clave compuesta cuando procede; no se les añaden id, activo o timestamps por rutina.
- `Tipo` es una jerarquía autorreferenciada. La FK garantiza existencia, pero no la rama admisible, terminalidad, ausencia de ciclos ni autorización de selección. Un nombre como «pendiente» puede existir en grupos diferentes.
- Ausencia, false y cero son conocimientos distintos. La nulabilidad y los defaults se conservan por columna; no se sustituyen indiscriminadamente por valores vacíos o cero.
- `activo`, `deleted_at` y el histórico funcional tienen responsabilidades diferentes. No todas las tablas llevan todos esos campos.
- `created_at` y `updated_at` son marcas técnicas; no sustituyen fechas funcionales ni una historia recuperable. Las sesiones de escritura temporal deben ajustarse a la política UTC.
- Los propietarios polimórficos usan `entidad_type` y `entidad_id`. Sus CHECK delimitan repertorios y formatos, pero no existe una FK SQL a varias tablas. La aplicación debe resolver identidad, existencia, ámbito y concurrencia.
- Las referencias textuales y los enlaces no implementan por sí solos integridad heterogénea, versionado ni preservación del contenido externo.
- Los booleanos se conservan en TINYINT con las restricciones previstas. Importes y duraciones usan tipos decimales exactos; su capacidad física no establece por sí sola redondeo, unidad ni validez funcional.
- Las claves únicas se aplican sólo en los ámbitos documentados. No se presupone unicidad universal para cada pareja de FK, código opcional o denominación.

## Reglas que necesitan implementación

| Ámbito | Distinción que debe conservarse |
|---|---|
| Acta y examen | Previsión, convocatoria efectiva, participación y resultado son hechos distintos. Cambiar una previsión no reescribe participaciones o resultados existentes. |
| Actividades y prácticas | Duración colectiva, de tramo, participación individual y horas reconocidas no se suman automáticamente ni acreditan entre sí realización o superación. |
| Recursos | Asignación, compatibilidad potencial, disponibilidad y uso efectivo son distintos. Compatibilidades Buque–Remolque y Remolque–Vehículo no validan transitivamente el conjunto. |
| Bases y lugares | Centro organizativo, base física y lugar efectivo de una actividad tienen propietarios y contexto temporal propios. |
| Plantillas | Una plantilla propone datos. Cambiarla no modifica hechos materializados; éstos deben conservar contexto, condiciones y versión aplicados. |
| Comunicaciones | Generar, intentar, enviar, entregar, leer y confirmar son hechos diferentes. Estado general y número de intentos no reconstruyen el historial individual. |
| Economía | Obligación, pago y aplicación son distintos; los saldos necesitan reglas conjuntas, efectos, moneda y concurrencia. Un efecto de rectificación debe tener exactamente un destino compatible; las FK opcionales no bastan para garantizarlo. |
| Auditoría | Los triggers impiden UPDATE/DELETE ordinarios y las FK son RESTRICT. No protegen frente a DDL privilegiado ni sustituyen permisos, validación completa de cambios o historia funcional. Consulta reservada al Administrador del Sistema con autorización de ámbito/contenido. |

Los contratos de DC-027 sobre referencias controladas, conjuntos, versiones, partes, historia, política monetaria y estimaciones conservan necesidades técnicas pendientes. Los CHECK de JSON comprueban el alcance expresado en el SQL; no acreditan la validación semántica completa de todos sus elementos.

## Consulta del detalle

- [Diccionario de columnas](diccionario/Diccionario-de-Columnas.csv): una fila por columna, definición SQL exacta y significado documental cuando existe. Una descripción vacía significa que no estaba disponible en los diccionarios parciales; no se inventa.
- [Relaciones físicas](diccionario/Relaciones-Fisicas.csv): las 362 FK con destinos y reglas.
- [Índices y restricciones](diccionario/Indices-y-Restricciones.csv): definición conservada por tabla, incluidos CHECK y claves.
- [Clases y tablas](trazabilidad/Clases-y-Tablas.csv): correspondencias vigentes.
- [Diagramas](diagramas/README.md): imágenes disponibles e índice por nombre. No reemplazan el SQL ni su validación.
- [Contratos](contratos/README.md): esquemas JSON recibidos y sus límites.
- [Validación](validacion/Estado-de-Validacion.md): evidencia disponible y comprobaciones pendientes.
- [Especificación lógica del recorrido inicial](especificacion/Modelo-Logico-Recorrido-Academico-Inicial.md): conserva contratos y decisiones del recorrido parcial anterior. Sus recuentos históricos no representan el modelo físico completo actual.
- [Diseño de clases](../07-diseno/DC-diagramas-clases/README.md), [dominio](../02-dominio/README.md) y [nomenclatura](../01-nomenclatura/NOM-003-Nomenclatura-de-Base-de-Datos.md): fuentes responsables de significado y reglas.

## Instalación y continuidad

[Guía de instalación MySQL](../implementacion/base-datos/mysql/README.md). La estructura se instala en un único SQL, precedido por la creación de una base nueva y seguido de la verificación conjunta.

Siguiente trabajo: probar esta instalación limpia, preparar catálogo y datos maestros identificados, comprobar recuperación y construir el recorrido de Acta. No ejecutar de nuevo la estructura sobre la base existente. No hay cambios funcionales de modelo por esta reorganización documental.

## Catálogo inicial preparado

[Carga técnica parcial del núcleo](catalogos/README.md): 94 nodos documentados y sus procedencias. Ejecución pendiente de confirmación; selección por uso, políticas y datos maestros todavía pendientes.
