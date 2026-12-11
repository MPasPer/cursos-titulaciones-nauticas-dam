# Vista de casos de uso — Intentos e información posterior de comunicaciones

**Descripción:** Agrupa la realización de un intento individual, la evaluación de la procedencia de un reintento y el registro de información posterior, diferenciando actuaciones, decisiones y conocimiento de hechos sin imponer repetición automática.

**Versión:** 0.3 · **Estado:** En revisión · **Fecha:** 2026-11-19.

## Índice

1. [Alcance](#1-alcance)
2. [Actor](#2-actor)
3. [Objetivos](#3-objetivos)
4. [Asociaciones](#4-asociaciones)
5. [Límites y trazabilidad](#5-límites-y-trazabilidad)

## 1. Alcance

Agrupa la realización de un intento individual, la evaluación de la procedencia de un reintento y el registro de información posterior, diferenciando actuaciones, decisiones y conocimiento de hechos sin imponer repetición automática.

Vista y descripciones contrastadas con cursos(5).xmi y su exportación gráfica el 19 de noviembre de 2026.

![Intentos e información posterior de comunicaciones](<../imagenes/diagramas-casos-uso/Intentos e información posterior de comunicaciones.jpg>)

La revisión material es conforme. El estado En revisión conserva pendiente la armonización transversal de responsabilidades en las fuentes funcionales y diagramas dependientes del bloque.

## 2. Actor

**Gestor.** Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 3. Objetivos

| Código | Nombre UML | Descripción |
|---|---|---|
| CU-040 | Realizar un intento de comunicación a un destinatario | Permite al Gestor autorizado realizar una actuación individual de comunicación sobre una Notificacion y conservar la información conocida o incierta del intento, diferenciando impedimento previo, hechos realizados y límites de conservación sin inferir entrega o reintento. |
| CU-041 | Determinar si procede un reintento de comunicación a un destinatario | Permite al Gestor autorizado evaluar la procedencia de un reintento para una comunicación individual y conservar la determinación, sus fundamentos y límites, sin realizar otro intento ni convertir incertidumbre en fallo confirmado. |
| CU-042 | Registrar información posterior de una comunicación a un destinatario | Permite al Gestor autorizado registrar información conocida después de una actuación de comunicación individual, con fundamento suficiente e histórico preservado, diferenciando hechos, ausencia de novedad y límites sin realizar otro intento. |

## 4. Asociaciones

| Extremos | Descripción |
|---|---|
| Gestor — Realizar un intento de comunicación a un destinatario | Gestor solicita y recibe el resultado de una actuación individual de comunicación bajo autorización efectiva específica, sin que su participación implique permiso universal, entrega acreditada o repetición automática. |
| Gestor — Determinar si procede un reintento de comunicación a un destinatario | Gestor solicita y recibe una determinación sobre un posible reintento bajo autorización específica, sin que la evaluación implique ejecución, entrega o permiso permanente para una actuación posterior. |
| Gestor — Registrar información posterior de una comunicación a un destinatario | Gestor aporta y recibe el alcance del registro de información posterior bajo autorización específica, sin que la solicitud acredite los hechos comunicados o provoque una nueva actuación de comunicación. |

## 5. Límites y trazabilidad

El Gestor delimita las comunicaciones y actúa bajo autorización efectiva en el ámbito de la Empresa. Usuario identifica el acceso y no sustituye el papel funcional de Gestor en este objetivo. El mantenimiento de preferencias y el acceso al registro de Persona de esta actuación corresponden al Gestor; no se habilita autoservicio por ser titular o destinatario. Las actuaciones automáticas del Sistema se sujetan a las indicaciones del Gestor y a Configuracion vigente; no autorizan ampliar destinatarios, contenido, canales o alcance por iniciativa propia. El Sistema no es Actor externo de sí mismo. El recorrido solicitado por el Gestor coexiste con la automatización ya prevista mediante PlantillaNotificacion, Recordatorio y condiciones funcionales. El Gestor puede dejar indicaciones para avisar o recordar Fechas, lugares y circunstancias de cursos, prácticas y exámenes; el Sistema genera, programa o realiza la comunicación cuando se cumplen las condiciones aplicables, sin exigir una nueva intervención manual para cada aviso autorizado. La plantilla aporta contenido reutilizable; Recordatorio y las reglas aportan condiciones de activación o planificación, y Notificacion conserva la comunicación concreta. Se debe comprobar la cobertura y coherencia de estos recorridos existentes, no crear de nuevo la funcionalidad automática.

Una frontera Sistema contiene los objetivos; el actor Gestor permanece fuera. Las asociaciones expresan participación, sin nombre visible, sin orden de ejecución y sin autorización universal. No se definen relaciones include, extend ni generalización entre estos objetivos. Los objetos del dominio no constituyen actores por aparecer en sus nombres.

La habilitación de funciones y exigibilidad contextual se resuelven mediante Configuracion, separadas de los permisos. No se exige información de funciones deshabilitadas ni se deriva permiso de su habilitación. La agrupación no modifica las especificaciones funcionales ni sus estados.

La generación, programación, realización de un intento, entrega, lectura y confirmación conservan significados distintos. El canal efectivo y el destino se resuelven antes de actuar conforme a las reglas aplicables. Un reintento solicitado admisible pertenece al intento individual; evaluar su procedencia no lo ejecuta. La incertidumbre no acredita fallo ni permite repetir automáticamente. El histórico no se reconstruye con preferencias, contactos o plantillas actuales. No se añade proveedor ni destinatario como Actor sin una participación externa confirmada por la fuente funcional.

Fuentes funcionales: CU-040 §7, CU-041 §7, CU-042 §7. Los códigos identifican sus documentos responsables; no se incluyen en los nombres o descripciones UML.

[Índice de vistas](README.md).