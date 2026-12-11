# Vista de casos de uso — Preferencias y preparación de comunicaciones

**Descripción:** Agrupa el mantenimiento de preferencias por Gestor o por Usuario en autogestión propia habilitada por Empresa, junto con la generación y programación de Notificaciones por Gestor, conservando autorización y límites de cada objetivo sin equiparar preparación con realización de la comunicación.

**Versión:** 0.5 · **Estado:** En revisión · **Fecha:** 2026-11-19.

## Índice

1. [Alcance](#1-alcance)
2. [Actor](#2-actor)
3. [Objetivos](#3-objetivos)
4. [Asociaciones](#4-asociaciones)
5. [Límites y trazabilidad](#5-límites-y-trazabilidad)

## 1. Alcance

Agrupa el mantenimiento de preferencias por Gestor o por Usuario en autogestión propia habilitada por Empresa, junto con la generación y programación de Notificaciones por Gestor, conservando autorización y límites de cada objetivo sin equiparar preparación con realización de la comunicación.

Vista y descripciones contrastadas con cursos(8).xmi y la exportación gráfica de la variante de autogestión el 19 de noviembre de 2026.

![Preferencias y preparación de comunicaciones](<../imagenes/diagramas-casos-uso/Preferencias y preparación de comunicaciones.jpg>)

Contraste material conforme: dos actores, tres casos y cuatro asociaciones. Usuario participa únicamente en el mantenimiento de sus propias preferencias bajo habilitación y autorización específicas. La imagen ya representa esta variante. El estado En revisión conserva pendiente la armonización transversal del resto del bloque.

## 2. Actor

**Gestor.** Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

**Usuario.** Actor funcional externo que interactúa con el Sistema mediante una identidad de acceso cuando el objetivo representado requiere su participación directa, manteniéndose diferenciado de la Persona, de los papeles funcionales que pueda desempeñar y de la autorización efectiva aplicable a cada actuación.

## 3. Objetivos

| Código | Nombre UML | Descripción |
|---|---|---|
| CU-030 | Mantener las preferencias de comunicación de una Persona | Permite al Gestor autorizado mantener las preferencias de comunicación de una Persona y, cuando la Empresa habilite la autogestión, a la propia Persona mantenerlas mediante su Usuario autorizado y vinculado, conservando particularizaciones por clasificación y canal dentro de los límites aplicables, usando la configuración efectiva para valores no particularizados y preservando las comunicaciones históricas. |
| CU-035 | Generar una Notificacion | Permite al Gestor autorizado generar una Notificacion cuando exista una necesidad de comunicación válida, conservando origen cuando corresponda, clasificación, contenido y contexto individual de sus destinatarios, sin interpretar la generación como envío, entrega, lectura o confirmación. |
| CU-036 | Programar una Notificacion pendiente | Permite al Gestor autorizado establecer o ajustar la programación de una Notificacion existente y pendiente, conservando condiciones temporales interpretables e histórico relevante, sin equiparar programación con realización de la comunicación. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Mantener las preferencias de comunicación de una Persona | Gestor solicita y precisa el mantenimiento de preferencias de comunicación de una Persona dentro de su ámbito de gestión bajo autorización efectiva específica, sin que su identidad o papel funcional impliquen permiso universal ni que el mantenimiento realice una comunicación. |
| Gestor — Generar una Notificacion | Gestor solicita y precisa la generación de una Notificacion bajo autorización efectiva y contexto específicos, sin que su intervención implique permiso universal para comunicar o que los destinatarios participen directamente en la actuación. |
| Gestor — Programar una Notificacion pendiente | Gestor solicita y precisa condiciones de programación de una Notificacion pendiente bajo autorización efectiva y contexto específicos, sin que su intervención implique permiso universal ni realización de la comunicación. |
| Usuario — Mantener las preferencias de comunicación de una Persona | Usuario solicita y precisa únicamente sus propias preferencias de comunicación cuando la Empresa habilita la autogestión y se comprueban su autorización y vinculación con la Persona, sin acceder a preferencias ajenas ni delimitar mensajes o destinatarios. |

## 5. Límites y trazabilidad

El Gestor delimita las comunicaciones y actúa bajo autorización efectiva en el ámbito de la Empresa. Usuario identifica el acceso y no sustituye el papel funcional de Gestor en este objetivo. El mantenimiento de preferencias y el acceso al registro de Persona de esta actuación corresponden al Gestor; no se habilita autoservicio por ser titular o destinatario. Las actuaciones automáticas del Sistema se sujetan a las indicaciones del Gestor y a Configuracion vigente; no autorizan ampliar destinatarios, contenido, canales o alcance por iniciativa propia. El Sistema no es Actor externo de sí mismo. El recorrido solicitado por el Gestor coexiste con la automatización ya prevista mediante PlantillaNotificacion, Recordatorio y condiciones funcionales. El Gestor puede dejar indicaciones para avisar o recordar Fechas, lugares y circunstancias de cursos, prácticas y exámenes; el Sistema genera, programa o realiza la comunicación cuando se cumplen las condiciones aplicables, sin exigir una nueva intervención manual para cada aviso autorizado. La plantilla aporta contenido reutilizable; Recordatorio y las reglas aportan condiciones de activación o planificación, y Notificacion conserva la comunicación concreta. Se debe comprobar la cobertura y coherencia de estos recorridos existentes, no crear de nuevo la funcionalidad automática.

Una frontera Sistema contiene los objetivos; el actor Gestor permanece fuera. Las asociaciones expresan participación, sin nombre visible, sin orden de ejecución y sin autorización universal. No se definen relaciones include, extend ni generalización entre estos objetivos. Los objetos del dominio no constituyen actores por aparecer en sus nombres.

La habilitación de funciones y exigibilidad contextual se resuelven mediante Configuracion, separadas de los permisos. No se exige información de funciones deshabilitadas ni se deriva permiso de su habilitación. La agrupación no modifica las especificaciones funcionales ni sus estados.

La generación, programación, realización de un intento, entrega, lectura y confirmación conservan significados distintos. El canal efectivo y el destino se resuelven antes de actuar conforme a las reglas aplicables. Un reintento solicitado admisible pertenece al intento individual; evaluar su procedencia no lo ejecuta. La incertidumbre no acredita fallo ni permite repetir automáticamente. El histórico no se reconstruye con preferencias, contactos o plantillas actuales. No se añade proveedor ni destinatario como Actor sin una participación externa confirmada por la fuente funcional.

Fuentes funcionales: CU-030 §7, CU-035 §7, CU-036 §7. Los códigos identifican sus documentos responsables; no se incluyen en los nombres o descripciones UML.

[Índice de vistas](README.md).