# DA-038 — Cancelar una Notificacion pendiente

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-038 — Cancelar una Notificacion pendiente.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-038 — Cancelar una Notificacion pendiente |
| **Identificador** | DA-038 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-08 |
| **Última revisión** | 2026-10-08 |
| **Descripción** | Representa la cancelación del alcance pendiente de una Notificacion mediante controles de autorización, contexto y admisibilidad, con resultados diferenciados y conservación de hechos históricos. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · CU-037 · CU-038 · CU-039 · DA-038 |
| **Dependencias** | PRC-014 §§7.6/8.22/9.23 · RF-NOT-002/004/005/007 · RN-NOT-002/005/006/009/010/011 · DOM-003 §§10.10–10.13 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | Notificacion, cancelación, pendiente, destinatarios, histórico, Tipo, autorización |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-039](../../../05-casos-uso/CU-12-notificaciones/CU-039-Cancelar-una-Notificacion-pendiente.md). Cancelación del alcance pendiente de la misma comunicación, con hechos realizados preservados.

**Documentation exacta del diagrama:**

> Representa la cancelación del alcance pendiente de una Notificacion mediante controles de autorización, contexto y admisibilidad, con resultados diferenciados y conservación de hechos históricos.

**Partición Usuario — Documentation exacta:**

> Representa a quien solicita y precisa causa y alcance de cancelación mediante identidad de acceso y autorización efectiva específicas.

**Partición Sistema — Documentation exacta:**

> Representa comprobaciones, validación y conservación de cancelación y contextos individuales e histórico y comunicación de resultados, sin realizar envío o retirada externa.

## 2. Nodos y recorrido canónico

Referencias auxiliares solo documentales; nombres y Documentation independientes de ellas.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Usuario · Initial Node | Inicio | Inicia una actuación para cancelar el alcance pendiente de una Notificacion identificable. | N02 — Solicitar cancelación de Notificacion pendiente |
| N02 | Usuario · Action | Solicitar cancelación de Notificacion pendiente | Solicita cancelación sin afirmar causa admisible, cancelación aplicada o retirada de comunicación realizada. | N03 — Identificar Notificacion y ámbito de cancelación |
| N03 | Sistema · Action | Identificar Notificacion y ámbito de cancelación | Identifica Notificacion y ámbito necesarios para comprobar autorización y alcance de la cancelación solicitada. | N04 — ¿Está autorizada la cancelación solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la cancelación solicitada? | Comprueba autorización efectiva específica para cancelar en el ámbito identificado. | [sí] N05 — Recuperar contexto y antecedentes de cancelación; [no] N20 — Reunir impedimentos de cancelación |
| N05 | Sistema · Action | Recuperar contexto y antecedentes de cancelación | Recupera situación vigente, reglas y antecedentes comunes e individuales necesarios sin reinterpretar hechos realizados. | N06 — ¿Es suficiente el contexto de cancelación? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de cancelación? | Determina si existen antecedentes esenciales suficientes para interpretar situación y ámbito sin inventar datos o destinatarios. | [sí] N07 — Comprobar situación del alcance solicitado; [no] N20 — Reunir impedimentos de cancelación |
| N07 | Sistema · Action | Comprobar situación del alcance solicitado | Comprueba situación del mismo alcance para distinguir cancelación previa, ámbito todavía pendiente y comunicación realizada. | N08 — ¿Está ya cancelado el alcance solicitado? |
| N08 | Sistema · Decision Node | ¿Está ya cancelado el alcance solicitado? | Determina si los antecedentes confirman cancelación conservada del mismo ámbito sin deducirla solo de un estado aislado. | [sí] N18 — Conservar contexto de alcance ya cancelado; [no] N09 — ¿Permanece pendiente el alcance que se pretende cancelar? |
| N09 | Sistema · Decision Node | ¿Permanece pendiente el alcance que se pretende cancelar? | Distingue alcance pendiente admisible de hechos realizados o ámbito que no admite cancelación sin reinterpretar histórico. | [sí] N10 — Precisar causa y alcance de cancelación; [no] N20 — Reunir impedimentos de cancelación |
| N10 | Usuario · Action | Precisar causa y alcance de cancelación | Precisa causa y alcance coherentes de cancelación sin que la solicitud sustituya reglas o autorización. | N11 — Resolver causa y efectos de cancelación |
| N11 | Sistema · Action | Resolver causa y efectos de cancelación | Resuelve causa válida y efectos comunes e individuales sobre alcance futuro mediante reglas y hojas admisibles de Tipo. | N12 — Validar conjunto de cancelación |
| N12 | Sistema · Action | Validar conjunto de cancelación | Valida causa vigente y coherencia común e individual del conjunto, preservando hechos realizados y alcance histórico. | N13 — ¿Es admisible la cancelación propuesta? |
| N13 | Sistema · Decision Node | ¿Es admisible la cancelación propuesta? | Determina si puede conservarse cancelación coherente del alcance pendiente sin alterar hechos históricos. | [sí] N14 — Conservar cancelación de la Notificacion; [no] N20 — Reunir impedimentos de cancelación |
| N14 | Sistema · Action | Conservar cancelación de la Notificacion | Conserva cancelación admisible del alcance pendiente de la misma Notificacion sin borrar antecedentes o afirmar retirada de comunicaciones. | N15 — Conservar contextos individuales afectados |
| N15 | Sistema · Action | Conservar contextos individuales afectados | Conserva efectos admisibles sobre alcance futuro y estados propios de destinatarios sin uniformar resultados ni alterar hechos realizados. | N16 — Conservar histórico y trazabilidad de cancelación |
| N16 | Sistema · Action | Conservar histórico y trazabilidad de cancelación | Conserva causa, ámbito, antecedentes e histórico común e individual y trazabilidad exigibles sin sustituirlos por Auditoria. | N17 — Comunicar cancelación conservada |
| N17 | Sistema · Action | Comunicar cancelación conservada | Comunica cancelación completa y sus límites sin afirmar reversión del origen o inexistencia de comunicación histórica. | N23 — Fin |
| N18 | Sistema · Action | Conservar contexto de alcance ya cancelado | Conserva contexto de cancelación previa del mismo ámbito sin duplicar el hecho funcional o reactivar comunicación. | N19 — Comunicar alcance ya cancelado |
| N19 | Sistema · Action | Comunicar alcance ya cancelado | Comunica que el mismo alcance estaba ya cancelado y no se ha conservado una nueva cancelación. | N23 — Fin |
| N20 | Sistema · Merge Node | Reunir impedimentos de cancelación | Reúne falta de autorización, contexto insuficiente, alcance no pendiente o conjunto inadmisible como alternativas sin concurrencia. | N21 — Conservar motivo y alcance de cancelación impedida |
| N21 | Sistema · Action | Conservar motivo y alcance de cancelación impedida | Conserva motivo, situación real y trazabilidad exigible sin presentar fallo, parcialidad o indeterminación como cancelación completa. | N22 — Comunicar cancelación no realizada |
| N22 | Sistema · Action | Comunicar cancelación no realizada | Comunica impedimento y alcance real dentro de la información permitida sin afirmar cancelación aplicada. | N23 — Fin |
| N23 | Sistema · Activity Final Node | Fin | Finaliza con cancelación conservada, alcance ya cancelado o impedimento, preservando identidad e histórico. | Sin salida |

## 3. Decisiones y convergencias

Cinco decisiones: autorización, suficiencia, alcance ya cancelado, alcance pendiente y admisibilidad. La rama [sí] de ¿Está ya cancelado el alcance solicitado? conduce a conservar contexto de cancelación previa; [no] comprueba situación pendiente. Las negativas de autorización, suficiencia, pendiente y admisibilidad confluyen en Reunir impedimentos de cancelación, Merge y no Join.

Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Tres comunicaciones de resultado alcanzan Fin. Cancelación conservada no equivale a fallo de la solicitud; ya cancelado no representa una nueva cancelación. La ausencia de alcance pendiente, por sí sola, no demuestra cancelación previa. No se representa concurrencia, bucle, envío, retirada externa o reactivación.

Conservar cancelación de la Notificacion y Conservar contextos individuales afectados son responsabilidades de un conjunto: conservación parcial o indeterminada no acredita cancelación completa. Se aplican CU-039 §§2/5/6 y sus límites durante conservación sin imponer transacción o rollback. Incidencia posterior al informar no elimina cancelación válida. El DA representa controles funcionales sin multiplicar ramas de infraestructura.

Estados propios e histórico común e individual preservados; el alcance futuro cancelado no se trata como disponible para comunicación. Los hechos realizados no se retiran ni se convierte la cancelación en resultado ficticio de entrega. Cambios de origen no cancelan automáticamente todas las comunicaciones relacionadas ni el Recordatorio. Revisión determinada por CU-037 no equivale a cancelación aplicada.

## 4. Estado y correspondencia material

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-08.

Contraste material cerrado el 2026-10-08 mediante imagen previa DA-038 — Cancelar una Notificacion pendiente.jpg y nueva exportación fav(1).xmi: 23 nodos, dos particiones, 27 Control Flows, cinco Decision Nodes y un Merge Node. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y diez guardas conformes. Confirmada Documentation de Comunicar alcance ya cancelado. Cuatro impedimentos confluyen al Merge; cancelación conservada, alcance ya cancelado e impedimento tienen comunicaciones diferenciadas hacia Fin. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Imagen previa legible, con cruces diferenciados mediante saltos; nuevo XMI confirma corrección y estructura interna. Sin diferencias ni cambios pendientes en Visual Paradigm.

CU-039 y guía DA también 1.0 Consolidados; guía CU con materialización futura pendiente. DS evaluado sin nuevo identificador.

## 5. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, PRC-014 §§7.6/8.22/9.23, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.3 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; este cierre no las consolida.

PRC-014 §§8.22/9.23 contempla aplicación de cancelación por causa válida y conservación relevante. Usuario se deriva transparentemente de §7.6 para modificar pendientes y ejecutar actuaciones autorizadas, sin atribuir solicitud literal a aquellos apartados. RF-NOT-004 y RN-NOT-006 respaldan revisión de efectos del origen, sin cancelación automática de todas las comunicaciones por cualquier cambio. La conclusión de CU-037 puede aportar antecedente, sin dictamen previo materializado obligatorio ni include. CU-035/036/038 conservan generación, programación y actualización.

RF-NOT-002/005/007, RN-NOT-002/005/009/010/011 y DOM-003 §§10.10–10.11 conservan contexto individual, clasificación, estados y resultados propios. Preparación con cero destinatarios y materialización efectiva con uno o varios permanecen diferenciadas; cancelar no inventa o borra destinatarios ni uniforma sus resultados. Solo se cancela alcance futuro admisible; intentos, destinos, entregas y demás hechos realizados permanecen históricos. Estado general y estados individuales deben ser coherentes con el alcance real, sin resultados ficticios de comunicación.

Alcance ya cancelado requiere antecedentes del mismo ámbito y no solo estado aislado; no produce otra cancelación ni reactivación. Impedimento, fallo esencial, parcialidad o indeterminación no acreditan cancelación completa. Cancelación aplicada significa que el alcance cancelado deja de estar disponible para comunicación futura conforme a reglas; conservar propuesta o motivo no basta. No se garantiza detención técnica de un intento iniciado o retirada externa. Fechas y programación anteriores conservan antecedentes interpretables. DOM-003 §10.13 mantiene Recordatorio diferenciado; cancelar esta Notificacion no cancela automáticamente Recordatorio, origen u otras comunicaciones.

RN-SEG-001 y RN-AUD-001/002/003 respaldan autorización específica, histórico funcional y trazabilidad. Auditoria complementa los hechos, sin sustituirlos. Incidencia posterior al informar no elimina cancelación válida. Cambios posteriores de contactos, plantilla, Tipo, reglas o Configuracion no reinterpretan histórico. Tipo conserva apartados diferenciados y hojas ampliables sin código por cada futura opción compatible. No se prescribe Timer, cola, transacción, rollback o clase Cancelacion.

Evaluados **43 criterios de DA-000 §19: 40 conformes y tres no aplicables** (17, 26 y 36), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Controles, distinción de cancelación previa y validación del conjunto justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-039 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Dependencias y CU §7 identifican PRC-014, RF/RN, DOM y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes vigentes, sin traslado histórico automático. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Sin mecanismo de retirada, detención de intento o implementación física anticipado. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen identificación, situación, causa, validación y conservación. |
| 8 | la granularidad resulta coherente; | Conforme | 23 nodos; no hay uno por cada causa, estado o destinatario. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de todos los nodos, particiones y diagrama conforme en XMI corregido. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incorpora Documentation exacta junto a cada paso al crear elemento. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Cinco decisiones: autorización, suficiencia, ya cancelado, pendiente y admisibilidad. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2–5 y PRC-014 §§8.22/9.23 respaldan decisiones y límites. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Diez guardas sí/no semánticas y completas, confirmadas en XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation independientes de identificadores auxiliares. |
| 15 | las alternativas relevantes están representadas; | Conforme | Tres resultados: cancelación conservada, alcance ya cancelado e impedimento. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Un Merge reúne cuatro impedimentos alternativos; no convierte parciales en cancelación completa. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join ni concurrencia que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge de alternativas no representa sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | No se anticipa bloqueo o mecanismo técnico de concurrencia. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Usuario solicita y precisa; Sistema comprueba, valida y conserva; pertenencias conformes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones expresan responsabilidades, sin imponer clases o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU reutiliza Usuario canónico; partición documenta responsabilidad específica de cancelación. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Sin nuevos Actores, servicios externos o clase Cancelacion artificial. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Cuatro impedimentos al Merge; fallo esencial, parcialidad e indeterminación explicitados en CU §5 y DA §3. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | Cancelación aplicada, cancelación previa y fallo/impedimento diferenciados por ramas y comunicaciones propias. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; Fin representa finalización ordinaria. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Tres recorridos conducen a comunicaciones diferenciadas y Fin. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitar o validar no acredita cancelación conservada ni retirada de comunicación. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | CU §§2/5/6 y DA §3 distinguen alcance vigente cancelado, intento de actuación y hechos realizados. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Incidencia posterior al informar no elimina cancelación válidamente conservada. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin Timer, cola, transacción, rollback o retirada externa técnica anticipados. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | Trazabilidad CU/PRC/RF/RN/DOM suficiente; DS evaluado sin correspondencia obligatoria. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: 23 pasos y 27 conexiones con tipo, partición y Documentation exacta junto a elemento. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Construcción secuencial por controles, validación y resultados; conectar con extremos disponibles. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen revisada: tres resultados legibles y cruces diferenciados mediante saltos. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | Nuevo XMI confirma 23 nodos, dos particiones y 27 flujos sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen previa aporta comprobación visual; XMI corregido comprueba estructura y Documentation. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y materialización concordantes en nombres, tipos, descripciones, pertenencias y conexiones. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-038 y nueva exportación fav(1).xmi identificadas como evidencias complementarias. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara cancelación completa, ya cancelado e impedimento y conserva responsabilidad común/individual. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-038 y nombre estables con enlaces a fuente CU y guía. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con revisión y cierre. |

Revisión conserva nombres, tipos, Documentation, pertenencias y conexiones. No requiere cambios adicionales en Visual Paradigm.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
