# DA-034 — Generar una Notificacion

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-034 — Generar una Notificacion |
| **Identificador** | DA-034 |
| **Versión** | 1.1 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-07 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Representa la generación de una Notificacion con controles de autorización, contexto, necesidad y admisibilidad, preparación de contenido y destinatarios, conservación individual y comunicación del resultado, diferenciando generación realizada, ausencia de necesidad e impedimento. El recorrido solicitado corresponde al Gestor autorizado en el ámbito de gestión pertinente. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-030 · CU-035 · DA-034 |
| **Dependencias** | PRC-014 §§2.1/7.6/8.1–8.8/10.1–10.3/10.13–10.16 · RF-NOT-001/002/007 · RN-NOT-001/002/005/007/010/011 · RN-SEG-001 · RN-AUD-001/002/003 · DOM-003 §§10.10–10.11/10.16 |
| **Palabras clave** | Notificacion, generación, Gestor, destinatarios, contenido, PlantillaNotificacion, Tipo, histórico, comunicación |

---

**Contraste material — 2026-11-19:** imagen y elementos del diagrama comprobados con `cursos(9).xmi` y la guía actualizada, sin diferencias que requieran corrección. Se conserva el estado funcional de la ficha; las instrucciones de cambio y registros posteriores describen sus antecedentes.

[Ver imagen vigente](<../../imagenes/diagramas-actividad/DA-034 — Generar una Notificacion.jpg>).

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Este diagrama representa el recorrido solicitado por el Gestor autorizado. La automatización existente mediante PlantillaNotificacion, Recordatorio y reglas conserva las indicaciones del Gestor y las condiciones vigentes; no exige una nueva solicitud humana por cada ejecución automática autorizada. El Sistema no se representa como Actor externo de sí mismo. Este ajuste no declara contrastada una nueva variante automática ni introduce repetición por incertidumbre.

Nivel funcional o conceptual derivado de [CU-035](../../../05-casos-uso/CU-12-notificaciones/CU-035-Generar-una-Notificacion.md). Generación materializada, sin envío, con contexto individual por destinatario.

**Documentation exacta del diagrama:**

> Representa la generación de una Notificacion con controles de autorización, contexto, necesidad y admisibilidad, preparación de contenido y destinatarios, conservación individual y comunicación del resultado, diferenciando generación realizada, ausencia de necesidad e impedimento. El recorrido solicitado corresponde al Gestor autorizado en el ámbito de gestión pertinente.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita y precisa la generación de una Notificacion mediante identidad de acceso y autorización efectiva específicas.

**Partición Sistema — Documentation exacta:**

> Representa comprobaciones de generación, preparación de contenido y destinatarios, conservación individual y comunicación de resultados sin envío.

## 2. Nodos y recorrido canónico

Referencias auxiliares solo documentales; nombres y Documentation son independientes de ellas.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una actuación para generar una Notificacion vinculada a una necesidad de comunicación identificable. | N02 — Solicitar generación de Notificacion |
| N02 | Gestor · Action | Solicitar generación de Notificacion | Solicita generar una Notificacion e identifica la necesidad, sin afirmar envío o entrega. | N03 — Identificar necesidad y ámbito de comunicación |
| N03 | Sistema · Action | Identificar necesidad y ámbito de comunicación | Identifica necesidad y contexto funcional necesarios para valorar generación y autorización. | N04 — ¿Está autorizada la generación solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la generación solicitada? | Comprueba autorización efectiva específica para generar en el contexto identificado, sin presumir permiso universal para comunicar. | [sí] N05 — Recuperar contexto y reglas de generación; [no] N24 — Reunir impedimentos de generación |
| N05 | Sistema · Action | Recuperar contexto y reglas de generación | Recupera información del hecho, origen cuando sea necesario y reglas responsables para interpretar la generación. | N06 — ¿Es suficiente el contexto de generación? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de generación? | Determina si existe contexto esencial suficiente para preparar contenido y destinatarios sin inventar antecedentes. | [sí] N07 — Precisar contenido y destinatarios propuestos; [no] N24 — Reunir impedimentos de generación |
| N07 | Gestor · Action | Precisar contenido y destinatarios propuestos | Precisa contenido y destinatarios propuestos dentro del contexto permitido, sin modificar el hecho de origen. | N08 — Valorar necesidad de comunicación |
| N08 | Sistema · Action | Valorar necesidad de comunicación | Valora necesidad y obligaciones aplicables, sin deducirlas de plantilla, contacto o posibilidad técnica. | N09 — ¿Existe necesidad de comunicación? |
| N09 | Sistema · Decision Node | ¿Existe necesidad de comunicación? | Distingue comunicación necesaria conforme a reglas de ausencia válida de necesidad, sin generar por mera posibilidad técnica. | [sí] N10 — Resolver clasificación y plantilla aplicables; [no] N22 — Conservar ausencia de necesidad de comunicación |
| N10 | Sistema · Action | Resolver clasificación y plantilla aplicables | Resuelve clasificación y estado general mediante hojas admisibles de sus apartados de Tipo, y plantilla aplicable cuando corresponda. | N11 — Preparar contenido y destinatarios admisibles |
| N11 | Sistema · Action | Preparar contenido y destinatarios admisibles | Prepara contenido suficiente y uno o varios destinatarios válidos, con datos de plantilla cuando corresponda y sin imponer canal común. | N12 — Validar conjunto de generación |
| N12 | Sistema · Action | Validar conjunto de generación | Valida contenido, clasificación, plantilla pertinente, destinatarios y conservación coherente del conjunto, sin equiparar generación y envío. | N13 — ¿Es admisible generar la Notificacion? |
| N13 | Sistema · Decision Node | ¿Es admisible generar la Notificacion? | Determina si puede conservarse el conjunto validado con contenido, antecedentes y contextos individuales interpretables. | [sí] N14 — Generar Notificacion con contexto conservado; [no] N24 — Reunir impedimentos de generación |
| N14 | Sistema · Action | Generar Notificacion con contexto conservado | Genera Notificacion conservando contenido, clasificación y estado general, y origen y plantilla cuando corresponda, sin afirmar envío. | N15 — Reunir recorrido de materialización individual |
| N15 | Sistema · Merge Node | Reunir recorrido de materialización individual | Reúne entrada inicial y retorno alternativo del tratamiento individual antes de comprobar destinatarios pendientes, sin sincronización. | N16 — ¿Quedan destinatarios por materializar? |
| N16 | Sistema · Decision Node | ¿Quedan destinatarios por materializar? | Comprueba si queda algún destinatario validado sin su contexto individual dentro del conjunto de generación. | [sí] N17 — Identificar siguiente destinatario validado; [no] N20 — Conservar contexto y trazabilidad de generación |
| N17 | Sistema · Action | Identificar siguiente destinatario validado | Identifica un único destinatario pendiente perteneciente al conjunto validado, sin sustituirlo por otro supuesto. | N18 — Materializar contexto individual del destinatario |
| N18 | Sistema · Action | Materializar contexto individual del destinatario | Materializa contexto propio del destinatario en la Notificacion, sin agrupar destinatarios o inventar entrega, lectura o confirmación. | N19 — Conservar estado individual de comunicación |
| N19 | Sistema · Action | Conservar estado individual de comunicación | Conserva estado vigente mediante hoja admisible de su apartado de Tipo; canal efectivo y resultado pueden no existir todavía. | N15 — Reunir recorrido de materialización individual |
| N20 | Sistema · Action | Conservar contexto y trazabilidad de generación | Conserva contenido, antecedentes, contextos individuales e histórico funcional y trazabilidad exigibles, sin reemplazarlos por Auditoria. | N21 — Comunicar Notificacion generada |
| N21 | Sistema · Action | Comunicar Notificacion generada | Comunica generación completa y sus límites, sin afirmar envío, entrega, lectura o confirmación. | N27 — Fin |
| N22 | Sistema · Action | Conservar ausencia de necesidad de comunicación | Conserva motivo de ausencia de necesidad sin generar por mera disponibilidad técnica ni tratarla por sí sola como error. | N23 — Comunicar generación innecesaria |
| N23 | Sistema · Action | Comunicar generación innecesaria | Comunica ausencia válida de necesidad y que no se ha generado una Notificacion por esta actuación. | N27 — Fin |
| N24 | Sistema · Merge Node | Reunir impedimentos de generación | Reúne alternativas de falta de autorización, contexto insuficiente o conjunto inadmisible, sin concurrencia. | N25 — Conservar motivo y alcance de generación impedida |
| N25 | Sistema · Action | Conservar motivo y alcance de generación impedida | Conserva motivo, situación real y trazabilidad exigible del impedimento, sin comunicar preparación parcial como generación completa. | N26 — Comunicar generación no realizada |
| N26 | Sistema · Action | Comunicar generación no realizada | Comunica impedimento y alcance real dentro de la información permitida, sin inventar generación o envío. | N27 — Fin |
| N27 | Sistema · Activity Final Node | Fin | Finaliza con generación completa, ausencia de necesidad o impedimento, conservando histórico y límites del resultado. | Sin salida |

## 3. Decisiones y convergencias

Cinco decisiones: autorización, suficiencia, necesidad, admisibilidad y destinatarios pendientes. Las tres negativas de autorización, suficiencia y admisibilidad convergen en Reunir impedimentos de generación. Ausencia de necesidad es resultado válido separado.

Reunir recorrido de materialización individual es Merge de entrada inicial y retorno del bucle, no Join. La negativa de destinatarios pendientes termina la iteración; cada pasada materializa el siguiente destinatario del conjunto validado. No se representa paralelismo ni envío. Cada Action tiene una entrada; Inicio sin entrada y Fin sin salida.

La validación y conservación del conjunto son responsabilidades funcionales coherentes; no se prescribe transacción o rollback. Si la conservación esencial falla o queda indeterminada se aplica CU-035 §5: no se afirma resultado completo y se comunica alcance real. El DA expresa recorrido ordinario e impedimentos funcionales, sin añadir ramas técnicas por cada fallo de infraestructura. Un incidente posterior de comunicación del resultado no borra una generación válida.

Canal efectivo y resultado individual pueden faltar al generar; estado individual vigente es obligatorio. Tipo mantiene apartados diferenciados y hojas extensibles sin nodo por opción. Ausencia de plantilla permite continuar solo cuando reglas permiten contenido suficiente. Hecho de origen, plantilla histórica y contenido conservado no se reinterpretan retrospectivamente.

## 4. Estado y correspondencia material

**Situación vigente — 2026-11-19:** En revisión. Especificación y guía armonizadas; aplicar únicamente los cambios de la guía conjunta y aportar XMI y JPG actualizados. Los contrastes siguientes son antecedentes de la versión anterior y no acreditan estos cambios. Se conserva la topología y la precisión compatible del reintento cuando corresponda.

### Antecedentes de contraste y consolidación


1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-08.

Contraste material cerrado el 2026-10-08 con la imagen DA-034 — Generar una Notificacion.jpg y fav(9).xmi corregido: 27 nodos, dos particiones, 31 Control Flows, cinco Decision Nodes y dos Merge Nodes. Nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Guarda [no] de ¿Existe necesidad de comunicación? hacia Conservar ausencia de necesidad de comunicación confirmada; retorno del bucle al Merge previo correcto. Sin cambios pendientes en Visual Paradigm. Cada Action tiene una entrada; Inicio sin entrada y Fin sin salida.

CU-035 y guía DA también 1.0 Consolidados; guía CU con materialización futura pendiente. DS evaluado sin nuevo identificador.

## 5. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, PRC-014 §§2.1/7.6/8.1–8.8/10.1–10.3/10.13–10.16, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.3 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión mantienen su estado; esta consolidación no las cierra.

PRC-014 respalda generación y Actor Usuario; RF-NOT-001/002/007 y RN-NOT-001/002/005/007/010/011 aportan origen, destinatarios, clasificación, estados e histórico. RN-NOT-003 y DOM-003 §§10.11/10.16 permiten canal todavía no resuelto al generar, con resolución obligatoria antes de comunicación efectiva. Tipo mantiene apartados generales diferenciados y hojas extensibles sin código por opción. Ausencia de necesidad es alternativa válida; preparación parcial no se presenta como generación completa. RN-SEG-001 y RN-AUD-001/002/003 mantienen autorización e histórico/trazabilidad exigibles.

Evaluados **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Controles, repetición individual y tres resultados aportan claridad. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-035 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | PRC-014, RF/RN y DOM identificados en dependencias y CU §7. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes vigentes, sin traslado histórico automático. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Sin mecanismos físicos o técnicos impuestos. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones separan necesidad, propuesta, preparación, generación y contextos individuales. |
| 8 | la granularidad resulta coherente; | Conforme | 27 nodos suficientes, sin nodo por hoja Tipo o canal. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de diagrama, particiones y nodos conforme en fav(9).xmi. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incluye Documentation junto a cada paso de creación. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Cinco decisiones reales: autorización, contexto, necesidad, admisibilidad y destinatarios pendientes. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2–5 y PRC-014/RN-NOT justifican controles y bucle. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Diez guardas sí/no conformes; corregida negativa de necesidad en fav(9).xmi. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation sin identificadores N01–N27. |
| 15 | las alternativas relevantes están representadas; | Conforme | Ausencia válida de necesidad separada de impedimento y generación completa. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Dos Merge: entrada/retorno del bucle y convergencia de tres impedimentos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join ni concurrencia que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Convergencias alternativas sin sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Iteración secuencial no impone concurrencia técnica. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Usuario solicita y precisa; Sistema trata el resto; pertenencias conformes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones representan responsabilidades sin convertirlas en clases. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU reutiliza Usuario canónico; partición mantiene contexto propio. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Sin servicios externos, temporizadores o actores inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Tres negativas funcionales al Merge; conservación parcial/indeterminada tratada en CU §5 y DA §3. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | No hay cancelación en este recorrido; no necesidad no se interpreta como cancelación. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; Fin representa finalización ordinaria. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Tres resultados derivables de las ramas y comunicaciones. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud y preparación no equivalen a generación completa. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Estados conservados y preparación real separados del intento y de entrega. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | CU §5 y DA §3 distinguen incidencia posterior de comunicación y resultado válido. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin transacciones, rollback o envío anticipados. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/PRC/RF/RN/DOM y marcos suficientes; no fuerza ADR o DS. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 27 pasos, 31 conexiones, tipo/partición/Documentation y extremos por nombres. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Construcción por controles, preparación, bucle y resultados; retorno se conecta al crear su origen. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen revisada: ramas finales y bucle claros; cruces con saltos diferenciados. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(9).xmi confirma 27 nodos, dos particiones y 31 flujos sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen previa y nueva exportación corregida utilizadas de forma complementaria. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y modelo conformes en tipos, nombres, descripciones, pertenencias y flujos. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-034 y fav(9).xmi identificados como evidencias del contraste. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara generación sin envío y conservación individual por destinatario. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-034 y título estables con enlaces a CU y guía. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con consolidación y contraste cerrado. |

Revisión conserva nombres, tipos, Documentation, pertenencias y conexiones. Modelo corregido y sin cambios adicionales en Visual Paradigm.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.

**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
