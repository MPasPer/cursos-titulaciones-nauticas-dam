# DA-036 — Revisar una Notificacion pendiente ante cambios del origen

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-036 — Revisar una Notificacion pendiente ante cambios del origen.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-036 — Revisar una Notificacion pendiente ante cambios del origen |
| **Identificador** | DA-036 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-08 |
| **Última revisión** | 2026-10-08 |
| **Descripción** | Representa la revisión de una Notificacion pendiente con controles de autorización, contexto y situación pendiente, contraste del origen y determinación de actuaciones, diferenciando revisión determinada e impedimento sin aplicar automáticamente sus efectos. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · CU-037 · DA-036 |
| **Dependencias** | RF-NOT-004 · RN-NOT-006/007 · RF-CAL-005 · RN-CAL-007 · PRC-014 §§7.6/8.20–8.22/9.20–9.23 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | Notificacion, revisión, origen, pendiente, validez, actualización, cancelación, sustitución, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-037](../../../05-casos-uso/CU-12-notificaciones/CU-037-Revisar-una-Notificacion-pendiente-ante-cambios-del-origen.md). Revisión solicitada para determinar efectos sobre alcance pendiente; sin aplicar automáticamente actualización, cancelación o sustitución.

**Documentation exacta del diagrama:**

> Representa la revisión de una Notificacion pendiente con controles de autorización, contexto y situación pendiente, contraste del origen y determinación de actuaciones, diferenciando revisión determinada e impedimento sin aplicar automáticamente sus efectos.

**Partición Usuario — Documentation exacta:**

> Representa a quien solicita y precisa el contexto de revisión mediante identidad de acceso y autorización efectiva específicas.

**Partición Sistema — Documentation exacta:**

> Representa comprobaciones, contraste del origen, determinación y conservación de efectos y comunicación del resultado, sin aplicar automáticamente actuaciones posteriores.

## 2. Nodos y recorrido canónico

Referencias auxiliares solo documentales; nombres y Documentation son independientes de ellas.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Usuario · Initial Node | Inicio | Inicia una actuación para revisar una Notificacion identificable frente al contexto vigente de su origen. | N02 — Solicitar revisión de Notificacion pendiente |
| N02 | Usuario · Action | Solicitar revisión de Notificacion pendiente | Solicita revisar una Notificacion pendiente sin afirmar que su origen ha cambiado o que la comunicación siga siendo válida. | N03 — Identificar Notificacion y ámbito de revisión |
| N03 | Sistema · Action | Identificar Notificacion y ámbito de revisión | Identifica Notificacion y ámbito necesarios para comprobar autorización y alcance funcional de la revisión. | N04 — ¿Está autorizada la revisión solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la revisión solicitada? | Comprueba autorización efectiva específica para revisar la comunicación en el ámbito identificado. | [sí] N05 — Recuperar antecedentes y contexto vigente; [no] N19 — Reunir impedimentos de revisión |
| N05 | Sistema · Action | Recuperar antecedentes y contexto vigente | Recupera antecedentes conservados, contexto vigente del origen y reglas responsables sin reconstruir histórico desde condiciones modificadas. | N06 — ¿Es suficiente el contexto de revisión? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de revisión? | Comprueba suficiencia de antecedentes y reglas esenciales para contrastar el origen sin inventar contexto. | [sí] N07 — Comprobar alcance pendiente de revisión; [no] N19 — Reunir impedimentos de revisión |
| N07 | Sistema · Action | Comprobar alcance pendiente de revisión | Comprueba el alcance todavía pendiente que puede revisarse sin alterar hechos de comunicación realizados. | N08 — ¿Permanece pendiente el alcance que se pretende revisar? |
| N08 | Sistema · Decision Node | ¿Permanece pendiente el alcance que se pretende revisar? | Distingue alcance pendiente de comunicación realizada o alcance que no admite revisión sin reinterpretar histórico. | [sí] N09 — Precisar contexto de revisión solicitado; [no] N19 — Reunir impedimentos de revisión |
| N09 | Usuario · Action | Precisar contexto de revisión solicitado | Precisa contexto de la revisión dentro de la información permitida, sin inventar ni modificar hechos del origen. | N10 — Contrastar origen vigente y antecedentes conservados |
| N10 | Sistema · Action | Contrastar origen vigente y antecedentes conservados | Contrasta contexto vigente del origen y antecedentes conservados e identifica diferencias relevantes para la comunicación pendiente. | N11 — ¿Existe un cambio relevante del origen? |
| N11 | Sistema · Decision Node | ¿Existe un cambio relevante del origen? | Distingue cambio relevante del origen de ausencia de cambio; esta ausencia no acredita por sí sola continuidad de validez. | [sí] N12 — Valorar efectos del cambio sobre la comunicación; [no] N13 — Valorar continuidad sin cambio relevante |
| N12 | Sistema · Action | Valorar efectos del cambio sobre la comunicación | Valora continuidad, actualización, reprogramación, cancelación o sustitución y su alcance, incluyendo efectos compatibles cuando correspondan. | N14 — Reunir valoraciones de la comunicación pendiente |
| N13 | Sistema · Action | Valorar continuidad sin cambio relevante | Valora continuidad de la comunicación pendiente conforme a contexto y reglas actuales, sin deducir validez automática de ausencia de cambio. | N14 — Reunir valoraciones de la comunicación pendiente |
| N14 | Sistema · Merge Node | Reunir valoraciones de la comunicación pendiente | Reúne valoración por cambio o ausencia de cambio antes de determinar una conclusión interpretable, sin sincronización. | N15 — ¿Puede determinarse la actuación aplicable? |
| N15 | Sistema · Decision Node | ¿Puede determinarse la actuación aplicable? | Comprueba que la valoración permite determinar continuidad o actuaciones necesarias con fundamento y alcance suficientes, sin decisión arbitraria. | [sí] N16 — Conservar efecto y actuaciones necesarias; [no] N19 — Reunir impedimentos de revisión |
| N16 | Sistema · Action | Conservar efecto y actuaciones necesarias | Conserva fundamento, efecto y alcance de la revisión, diferenciando actuaciones necesarias de actualización, reprogramación, cancelación o sustitución todavía no aplicadas. | N17 — Conservar contexto y trazabilidad de revisión |
| N17 | Sistema · Action | Conservar contexto y trazabilidad de revisión | Conserva contexto contrastado, antecedentes e histórico funcional y trazabilidad exigibles sin sustituirlos por Auditoria. | N18 — Comunicar resultado y límites de revisión |
| N18 | Sistema · Action | Comunicar resultado y límites de revisión | Comunica determinación y actuaciones pendientes, sin afirmar corrección o ejecución de la comunicación que no se han realizado. | N22 — Fin |
| N19 | Sistema · Merge Node | Reunir impedimentos de revisión | Reúne alternativas de falta de autorización, contexto insuficiente, alcance no pendiente o efecto no determinable, sin concurrencia. | N20 — Conservar motivo y alcance de revisión impedida |
| N20 | Sistema · Action | Conservar motivo y alcance de revisión impedida | Conserva motivo, alcance real y trazabilidad exigible del impedimento sin borrar contexto válido o afirmar revisión completa. | N21 — Comunicar revisión no determinada |
| N21 | Sistema · Action | Comunicar revisión no determinada | Comunica impedimento y alcance real dentro de la información permitida, sin inventar conclusión o validez de la comunicación. | N22 — Fin |
| N22 | Sistema · Activity Final Node | Fin | Finaliza con revisión determinada o impedimento, conservando histórico y distinción entre efectos determinados y actuaciones aplicadas. | Sin salida |

## 3. Decisiones y convergencias

Cinco decisiones: autorización, suficiencia de contexto, alcance pendiente, cambio relevante y determinación de actuación. Reunir valoraciones de la comunicación pendiente reúne alternativas de cambio o ausencia de cambio; Reunir impedimentos de revisión recibe negativas de autorización, suficiencia, situación pendiente y determinación. Ambos son Merge, no Join.

La ausencia de cambio lleva a valorar continuidad con reglas actuales, sin afirmar validez automática. Un cambio puede mantener validez o requerir efectos compatibles. El control de determinación impide concluir cuando faltan condiciones esenciales. No se representa una rama exclusiva por cada efecto, porque la valoración puede conservar varios compatibles; el resultado los mantiene diferenciados y suficientemente interpretables.

Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. No hay concurrencia, bucle, espera futura o envío. Los efectos se determinan y conservan, sin aplicar automáticamente actualización, reprogramación, cancelación o sustitución. Cancelación necesaria no es cancelación realizada ni un fallo de revisión por sí misma. La ejecución de esas actuaciones mantiene alcance posterior.

La conservación debe mantener coherencia hasta concluir. Fallo esencial, parcialidad o indeterminación se tratan conforme a CU-037 §5, comunicando alcance real y sin afirmar determinación completa. No se prescriben transacción, rollback o ramas por cada fallo técnico. Incidencia posterior al informar no elimina una determinación válida. Histórico realizado inalterado y origen sin modificación por esta actuación.

## 4. Estado y correspondencia material

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-08.

Contraste material cerrado el 2026-10-08 con imagen DA-036 — Revisar una Notificacion pendiente ante cambios del origen.jpg y fav(20261008-092105).xmi: 22 nodos, dos particiones, 26 Control Flows, cinco Decision Nodes y dos Merge Nodes. Nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y diez guardas conformes. Cambio y ausencia de cambio pasan por valoraciones que confluyen al Merge previo a determinar actuación; cuatro impedimentos al otro Merge. Las dos comunicaciones de resultado llegan a Fin. Imagen legible; XMI confirma cruces de trazado sin conexiones adicionales. Sin diferencias ni cambios pendientes en Visual Paradigm. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida.

CU-037 y guía DA también 1.0 Consolidados; guía CU con materialización futura pendiente. DS evaluado sin nuevo identificador.

## 5. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, PRC-014 §§7.6/8.20–8.22/9.20–9.23, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.3 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; esta consolidación no las cierra.

RF-NOT-004 y RN-NOT-006 respaldan revisión y determinación de efectos; PRC-014 diferencia contraste, continuidad, actualización, reprogramación, cancelación, sustitución e identidad de comunicación. El papel de Usuario que solicita revisión se deriva transparentemente de PRC-014 §7.6 y necesidad funcional, sin presentar el caso como solicitud literal del proceso. RF-CAL-005 y RN-CAL-007 exigen revisar dependencias afectadas sin modificación o cancelación universal automática. RN-NOT-007 y RN-AUD-001/002 conservan histórico frente a plantilla o condiciones modificadas e independencia de Auditoria; RN-SEG-001 y RN-AUD-003 respaldan autorización y trazabilidad exigibles.

Revisión determinada no equivale a efectos aplicados. Actualización y cancelación mantienen pendientes explícitos; CU-036 conserva programación y CU-035 generación. Ausencia de cambio no demuestra validez automática; efectos compatibles pueden conservarse conjuntamente. Tipo mantiene apartados diferenciados y hojas extensibles sin código por cada futura opción compatible. No se inventa clase de dictamen, catálogo cerrado o habilitación de ejecución. Parcialidad e indeterminación no acreditan revisión completa.

Evaluados **43 criterios de DA-000 §19: 40 conformes y tres no aplicables** (17, 26 y 36), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Controles, dos valoraciones alternativas y determinación de efectos aportan claridad. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-037 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Dependencias y CU §7 identifican PRC-014, RF/RN y dominio responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes vigentes, sin traslado histórico automático. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Sin mecanismo físico de dictamen o ejecución anticipada. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen contraste, valoración, determinación y conservación. |
| 8 | la granularidad resulta coherente; | Conforme | 22 nodos sin uno por cada dato o efecto compatible. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation del diagrama, particiones y nodos conforme en XMI. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incluye Documentation exacta junto a cada paso. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Cinco decisiones: autorización, suficiencia, pendiente, cambio y determinación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2–5, RN-NOT-006 y PRC-014 justifican condiciones. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Diez guardas sí/no semánticas y conformes en exportación. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation independientes de códigos auxiliares. |
| 15 | las alternativas relevantes están representadas; | Conforme | Cambio y ausencia de cambio se valoran; efectos compatibles no se fuerzan excluyentes. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Dos Merge: valoraciones alternativas e impedimentos funcionales. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join ni concurrencia que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge alternativos no representan sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | No se anticipa concurrencia ni mecanismo técnico de ejecución. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Usuario solicita y precisa; Sistema contrasta y conserva; pertenencias conformes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones representan responsabilidades sin imponer clases. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU reutiliza Usuario canónico; partición conserva contexto propio. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Sin Actores de origen, servicios externos o clase artificial de dictamen. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Cuatro negativas funcionales al Merge; fallo esencial/indeterminado tratado en CU §5 y DA §3. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | Conforme: cancelar como actuación necesaria se distingue de fallo de revisión y de cancelación ya aplicada, según DA §3 y CU §§2/5/6. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; Fin representa finalización ordinaria. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Revisión determinada o impedimento derivables del recorrido. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitar, contrastar o valorar no equivale a conclusión conservada ni efectos aplicados. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Comunicación y programación efectivas previas diferenciadas del intento de revisión. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Incidencia posterior al informar no elimina conclusión válidamente conservada. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin colas, Timer, transacción o ejecución técnica anticipados. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | Trazabilidad CU/PRC/RF/RN y marcos suficiente; sin forzar DS o ADR. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: 22 pasos, 26 conexiones, tipo, partición y Documentation junto al elemento. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Construcción por controles, valoraciones, determinación y resultados; conexiones con extremos disponibles. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen revisada: ramas de valoración y resultados legibles; XMI confirma cruces sin conexión añadida. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | Exportación confirma 22 nodos, dos particiones y 26 flujos sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen y XMI revisados complementariamente. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y modelo conformes en nombres, tipos, descripciones y conexiones. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-036 y fav(20261008-092105).xmi identificados como evidencias. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara revisión completa frente a aplicación de efectos y ausencia de cambio frente a validez. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-036 y nombre estables con enlaces a fuente CU y guía. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con revisión y cierre. |

El criterio 25 es aplicable: cancelación determinada como actuación necesaria no es fallo de revisión ni cancelación efectivamente aplicada, según CU §§2/5/6 y DA §3.

Revisión conserva nombres, tipos, Documentation, pertenencias y conexiones. No requiere cambios adicionales en Visual Paradigm.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
