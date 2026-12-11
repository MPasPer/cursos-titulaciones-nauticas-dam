# Vista de casos de uso — Resultados y consulta de comunicaciones

**Descripción:** Agrupa la determinación del Resultado final individual, la visión agregada de Resultados y la consulta de comunicaciones, conservando ámbito, cobertura y límites sin modificar hechos por la mera consulta ni equiparar ausencia de Resultado con fallo.

**Versión:** 0.3 · **Estado:** En revisión · **Fecha:** 2026-11-19.

## Índice

1. [Alcance](#1-alcance)
2. [Actor](#2-actor)
3. [Objetivos](#3-objetivos)
4. [Asociaciones](#4-asociaciones)
5. [Límites y trazabilidad](#5-límites-y-trazabilidad)

## 1. Alcance

Agrupa la determinación del Resultado final individual, la visión agregada de Resultados y la consulta de comunicaciones, conservando ámbito, cobertura y límites sin modificar hechos por la mera consulta ni equiparar ausencia de Resultado con fallo.

Vista y descripciones contrastadas con cursos(5).xmi y su exportación gráfica el 19 de noviembre de 2026.

![Resultados y consulta de comunicaciones](<../imagenes/diagramas-casos-uso/Resultados y consulta de comunicaciones.jpg>)

La revisión material es conforme. El estado En revisión conserva pendiente la armonización transversal de responsabilidades en las fuentes funcionales y diagramas dependientes del bloque.

## 2. Actor

**Usuario.** Actor funcional externo que interactúa con el Sistema mediante una identidad de acceso cuando el objetivo representado requiere su participación directa, manteniéndose diferenciado de la Persona, de los papeles funcionales que pueda desempeñar y de la autorización efectiva aplicable a cada actuación.

## 3. Objetivos

| Código | Nombre UML | Descripción |
|---|---|---|
| CU-043 | Determinar el Resultado final de una comunicación a un destinatario | Permite al Usuario autorizado determinar y conservar el Resultado final individual cuando el recorrido haya concluido y existan fundamentos suficientes, diferenciando recorrido abierto, límites de conocimiento y límites de conservación sin realizar otro intento. |
| CU-044 | Determinar una visión agregada de los Resultados de comunicación | Permite al Usuario autorizado obtener una visión conjunta sustentada de los Resultados individuales de una Notificacion, precisando ámbito, cobertura y límites sin sustituirlos ni presentar un alcance menor como totalidad. |
| CU-086 | Consultar comunicaciones | Permite al Usuario autorizado buscar comunicaciones conservadas y consultar su detalle e histórico funcional dentro del ámbito permitido, diferenciando coincidencias, ausencia fundada, información limitada e impedimentos sin ejecutar envíos o modificar estados, Resultados o hechos históricos. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Usuario — Determinar el Resultado final de una comunicación a un destinatario | Usuario solicita y recibe el alcance de una determinación individual bajo autorización específica, sin que su solicitud concluya por sí misma el recorrido, acredite entrega o provoque otra actuación de comunicación. |
| Usuario — Determinar una visión agregada de los Resultados de comunicación | Usuario solicita y recibe una visión conjunta dentro del ámbito autorizado, con cobertura y límites explícitos, sin que la solicitud acredite éxito total, concluya recorridos o realice otra comunicación. |
| Usuario — Consultar comunicaciones | El Usuario solicita buscar comunicaciones o consultar un detalle identificado, precisa criterios y alcance y recibe únicamente información y límites autorizados o el impedimento correspondiente. |

## 5. Límites y trazabilidad

**Ámbito de Usuario:** la autorización efectiva debe cubrir la actuación concreta, la Empresa y el alcance solicitado. Habilitar una función en Configuracion no concede permiso ni extiende el acceso a otra Empresa. La participación en este objetivo no da acceso general al registro de Persona ni permite delimitar libremente mensajes o destinatarios; se mantienen las condiciones e indicaciones del Gestor y las reglas responsables. La condición de destinatario o titular tampoco sustituye la autorización.

**CU-043:** Se determinan y conservan únicamente el Resultado y los fundamentos admisibles del contexto individual autorizado. Esta actuación no permite registrar hechos externos nuevos, elegir un Resultado sin fundamento o modificar contenido y destinatarios.

**CU-044:** La visión agregada utiliza exclusivamente el ámbito autorizado y presenta cobertura y límites sin revelar identidades, recuentos o hechos protegidos. Obtener un agregado no habilita mantener Personas, modificar comunicaciones o acceder a Auditoria.

**CU-086:** La consulta conserva sus controles de actuación, ámbito, detalle y respuesta. Consultar comunicaciones no habilita mantenimiento de Persona, contenido o destinatarios ni acceso a Auditoria; la identidad vinculada no amplía permisos.

Una frontera Sistema contiene los objetivos; el actor Usuario permanece fuera. Las asociaciones expresan participación, sin nombre visible, sin orden de ejecución y sin autorización universal. No se definen relaciones include, extend ni generalización entre estos objetivos. Los objetos del dominio no constituyen actores por aparecer en sus nombres.

La habilitación de funciones y exigibilidad contextual se resuelven mediante Configuracion, separadas de los permisos. No se exige información de funciones deshabilitadas ni se deriva permiso de su habilitación. La agrupación no modifica las especificaciones funcionales ni sus estados.

La generación, programación, realización de un intento, entrega, lectura y confirmación conservan significados distintos. El canal efectivo y el destino se resuelven antes de actuar conforme a las reglas aplicables. Un reintento solicitado admisible pertenece al intento individual; evaluar su procedencia no lo ejecuta. La incertidumbre no acredita fallo ni permite repetir automáticamente. El histórico no se reconstruye con preferencias, contactos o plantillas actuales. No se añade proveedor ni destinatario como Actor sin una participación externa confirmada por la fuente funcional.

Fuentes funcionales: CU-043 §7, CU-044 §7, CU-086 §18. Los códigos identifican sus documentos responsables; no se incluyen en los nombres o descripciones UML.

[Índice de vistas](README.md).

**Revisión documental acotada — 2026-11-19:** ámbito de las fichas funcionales revisado. Nombres, actores, asociaciones y Documentation UML de esta vista permanecen iguales; no se requiere reconstrucción ni nueva imagen por esta precisión. La armonización material de los DA/DS sigue pendiente. Las fichas funcionales completas aún no se incorporan por esta actualización.
