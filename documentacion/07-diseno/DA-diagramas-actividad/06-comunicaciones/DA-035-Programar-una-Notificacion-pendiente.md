# DA-035 — Programar una Notificacion pendiente

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-035 — Programar una Notificacion pendiente |
| **Identificador** | DA-035 |
| **Versión** | 1.1 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-08 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Representa la programación de una Notificacion pendiente mediante controles de autorización, contexto, situación pendiente y admisibilidad temporal, diferenciando programación conservada, ausencia de cambio e impedimento. El recorrido solicitado corresponde al Gestor autorizado en el ámbito de gestión pertinente. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · DA-035 |
| **Dependencias** | RF-NOT-004 · RN-NOT-004/006 · RF-CAL-001/005/006/007 · RN-CAL-007 · PRC-014 §§7.6/8.18–8.22/9.18–9.23 · DOM-003 §§10.13–10.14 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | Notificacion, programación, Fecha, Tipo, Gestor, pendiente, histórico, EventoCalendario |

---

**Contraste material — 2026-11-19:** imagen y elementos del diagrama comprobados con `cursos(9).xmi` y la guía actualizada, sin diferencias que requieran corrección. Se conserva el estado funcional de la ficha; las instrucciones de cambio y registros posteriores describen sus antecedentes.

[Ver imagen vigente](<../../imagenes/diagramas-actividad/DA-035 — Programar una Notificacion pendiente.jpg>).

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Este diagrama representa el recorrido solicitado por el Gestor autorizado. La automatización existente mediante PlantillaNotificacion, Recordatorio y reglas conserva las indicaciones del Gestor y las condiciones vigentes; no exige una nueva solicitud humana por cada ejecución automática autorizada. El Sistema no se representa como Actor externo de sí mismo. Este ajuste no declara contrastada una nueva variante automática ni introduce repetición por incertidumbre.

Nivel funcional o conceptual derivado de [CU-036](../../../05-casos-uso/CU-12-notificaciones/CU-036-Programar-una-Notificacion-pendiente.md). Establecimiento o ajuste temporal de Notificacion existente y pendiente; sin envío ni espera futura.

**Documentation exacta del diagrama:**

> Representa la programación de una Notificacion pendiente mediante controles de autorización, contexto, situación pendiente y admisibilidad temporal, diferenciando programación conservada, ausencia de cambio e impedimento. El recorrido solicitado corresponde al Gestor autorizado en el ámbito de gestión pertinente.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita y precisa condiciones temporales de programación mediante identidad de acceso y autorización efectiva específicas.

**Partición Sistema — Documentation exacta:**

> Representa comprobaciones temporales, conservación de programación e histórico y comunicación del resultado, sin realizar la comunicación programada.

## 2. Nodos y recorrido canónico

Referencias auxiliares solo documentales; nombres y Documentation son independientes de ellas.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una actuación para establecer o ajustar la programación de una Notificacion identificable. | N02 — Solicitar programación de Notificacion |
| N02 | Gestor · Action | Solicitar programación de Notificacion | Solicita programar una Notificacion existente o ajustar su programación, sin solicitar por ello su envío inmediato. | N03 — Identificar Notificacion y ámbito de programación |
| N03 | Sistema · Action | Identificar Notificacion y ámbito de programación | Identifica la Notificacion y el ámbito funcional necesarios para comprobar autorización y alcance temporal. | N04 — ¿Está autorizada la programación solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la programación solicitada? | Comprueba autorización efectiva específica para programar la comunicación en el ámbito identificado. | [sí] N05 — Recuperar contexto y reglas temporales; [no] N20 — Reunir impedimentos de programación |
| N05 | Sistema · Action | Recuperar contexto y reglas temporales | Recupera contexto vigente, planificación existente y reglas o dependencias necesarias para interpretar la propuesta temporal. | N06 — ¿Es suficiente el contexto de programación? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de programación? | Determina si existen antecedentes y reglas esenciales suficientes, sin inventar Notificacion, Fecha o condiciones. | [sí] N07 — Comprobar situación pendiente de la comunicación; [no] N20 — Reunir impedimentos de programación |
| N07 | Sistema · Action | Comprobar situación pendiente de la comunicación | Comprueba el alcance pendiente que puede programarse, manteniendo diferenciados los hechos de comunicación ya realizados. | N08 — ¿Permanece pendiente el alcance que se pretende programar? |
| N08 | Sistema · Decision Node | ¿Permanece pendiente el alcance que se pretende programar? | Distingue comunicación pendiente de hechos realizados o alcance que no puede programarse sin alterar su histórico. | [sí] N09 — Precisar condiciones temporales propuestas; [no] N20 — Reunir impedimentos de programación |
| N09 | Gestor · Action | Precisar condiciones temporales propuestas | Precisa condiciones temporales dentro del contexto permitido, sin sustituir arbitrariamente reglas responsables. | N10 — Resolver condiciones temporales aplicables |
| N10 | Sistema · Action | Resolver condiciones temporales aplicables | Resuelve condiciones y Fechas previstas cuando corresponda, con hojas admisibles de sus apartados de Tipo y precisión exigible. | N11 — Validar propuesta de programación |
| N11 | Sistema · Action | Validar propuesta de programación | Valida contexto vigente, coherencia temporal, identidad y conservación admisible de la programación sin modificar hechos realizados. | N12 — ¿Es admisible la programación propuesta? |
| N12 | Sistema · Decision Node | ¿Es admisible la programación propuesta? | Determina si puede conservarse programación interpretable o existe condición esencial incompatible o pendiente de resolver. | [sí] N13 — Comparar con programación existente; [no] N20 — Reunir impedimentos de programación |
| N13 | Sistema · Action | Comparar con programación existente | Compara significado, condiciones y alcance de la propuesta con la programación existente, sin limitarse a igualdad de un valor de fecha. | N14 — ¿Procede conservar un cambio de programación? |
| N14 | Sistema · Decision Node | ¿Procede conservar un cambio de programación? | Distingue programación inicial o ajuste efectivo de una propuesta funcionalmente equivalente a programación ya existente. | [sí] N15 — Conservar programación interpretada; [no] N18 — Conservar contexto de ausencia de cambio |
| N15 | Sistema · Action | Conservar programación interpretada | Conserva condiciones temporales y Fechas previstas aplicables, manteniendo planificación anterior relevante sin afirmar ejecución. | N16 — Conservar contexto y trazabilidad de programación |
| N16 | Sistema · Action | Conservar contexto y trazabilidad de programación | Conserva alcance, antecedentes e histórico funcional y trazabilidad exigibles de la programación realizada. | N17 — Comunicar programación conservada |
| N17 | Sistema · Action | Comunicar programación conservada | Comunica programación conservada y sus límites, sin afirmar envío, entrega o realización de la comunicación. | N23 — Fin |
| N18 | Sistema · Action | Conservar contexto de ausencia de cambio | Conserva contexto de equivalencia con programación existente sin duplicar hechos previstos ni alterar histórico. | N19 — Comunicar programación sin cambios |
| N19 | Sistema · Action | Comunicar programación sin cambios | Comunica que la programación existente permanece sin cambios funcionales por esta actuación. | N23 — Fin |
| N20 | Sistema · Merge Node | Reunir impedimentos de programación | Reúne alternativas de falta de autorización, contexto insuficiente, alcance no pendiente o propuesta inadmisible, sin concurrencia. | N21 — Conservar motivo y alcance de programación impedida |
| N21 | Sistema · Action | Conservar motivo y alcance de programación impedida | Conserva motivo, alcance real y trazabilidad exigible del impedimento, sin afirmar éxito ni borrar programación previa por el fallo de la solicitud. | N22 — Comunicar programación no realizada |
| N22 | Sistema · Action | Comunicar programación no realizada | Comunica impedimento y alcance real dentro de la información permitida, sin inventar programación o ejecución. | N23 — Fin |
| N23 | Sistema · Activity Final Node | Fin | Finaliza con programación conservada, ausencia de cambio o impedimento, manteniendo histórico y límites del resultado. | Sin salida |

## 3. Decisiones y convergencias

Cinco decisiones: autorización, suficiencia de contexto, situación pendiente, admisibilidad y cambio efectivo. Las cuatro negativas de los primeros controles confluyen en Reunir impedimentos de programación, Merge y no Join. La negativa del control de cambio corresponde a programación existente equivalente, sin duplicación.

Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. No se representa concurrencia, bucle, espera hasta vencimiento o realización de envío. No crear Timer ni rama por cada hoja de Tipo. Las condiciones previstas son parte del resultado conservado.

Contexto vigente y admisibilidad incluyen las dependencias esenciales para esta programación. Una revisión del origen que deba resolverse antes de programar conduce a impedimento; este DA no incorpora actualización general, cancelación o sustitución. Una programación anterior no se borra por falta de autorización o fallo de la solicitud. Hechos realizados conservan histórico.

La conservación debe mantener coherencia hasta concluir. Fallo esencial, parcialidad o indeterminación se tratan conforme a CU-036 §5, comunicando alcance real y sin afirmar programación completa. No se prescribe transacción o rollback ni se multiplica el DA con ramas de infraestructura. Incidencia posterior al informar no elimina una programación válida.

## 4. Estado y correspondencia material

**Situación vigente — 2026-11-19:** En revisión. Especificación y guía armonizadas; aplicar únicamente los cambios de la guía conjunta y aportar XMI y JPG actualizados. Los contrastes siguientes son antecedentes de la versión anterior y no acreditan estos cambios. Se conserva la topología y la precisión compatible del reintento cuando corresponda.

### Antecedentes de contraste y consolidación


1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-08.

Contraste material cerrado el 2026-10-08 con imagen DA-035 — Programar una Notificacion pendiente.jpg y fav(10).xmi: 23 nodos, dos particiones, 27 Control Flows, cinco Decision Nodes y un Merge Node. Nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y diez guardas conformes. Cuatro impedimentos confluyen al Merge y las tres comunicaciones de resultado llegan a Fin. Imagen legible y cruces diferenciados mediante saltos. Sin diferencias ni cambios pendientes en Visual Paradigm. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida.

CU-036 y guía DA también 1.0 Consolidados; guía CU con materialización futura pendiente. DS evaluado sin nuevo identificador.

## 5. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, PRC-014 §§7.6/8.18–8.22/9.18–9.23, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 §§10.13–10.14 (1.3 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; esta consolidación no las cierra.

RF-NOT-004 y RN-NOT-004 respaldan programación; PRC-014 aporta Usuario, condiciones y momentos previstos. RF-CAL-001/006/007 diferencia significado, precisión, multiplicidad, histórico y Fecha aplicable. RF-CAL-005, RN-CAL-007 y RN-NOT-006 exigen valorar dependencias afectadas, sin modificación o cancelación automática universal. DOM-003 diferencia Recordatorio, regla automática y Notificacion y mantiene Configuracion efectiva. RN-SEG-001 y RN-AUD-001/002/003 respaldan autorización e histórico/trazabilidad exigibles.

Programación inicial y ajuste temporal conservan un mismo objetivo; generación futura sin Notificacion existente, revisión integral del origen y realización efectiva mantienen pendientes propios. Tipo conserva apartados diferenciados y hojas admisibles extensibles sin código por cada futura opción compatible. La ausencia de cambio requiere programación existente equivalente; parcialidad o indeterminación no acreditan éxito. El momento futuro no se representa como espera en una interacción.

Evaluados **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Controles y tres resultados justifican representación de actividad. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-036 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | PRC-014, RF/RN y DOM identificados en dependencias y CU §7. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes vigentes; sin traslado automático desde histórico. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel no impone mecanismos técnicos para ejecutar programación. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones diferencian solicitud, contexto, propuesta, comparación y conservación. |
| 8 | la granularidad resulta coherente; | Conforme | 23 nodos sin representar cada hoja de Tipo ni evento de infraestructura. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de diagrama, particiones y nodos conforme en fav(10).xmi. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incluye Documentation exacta junto al paso de cada elemento. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Cinco decisiones reales: autorización, contexto, situación pendiente, admisibilidad y cambio. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2–5, RF-NOT-004 y PRC-014 respaldan decisiones. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Diez guardas sí/no conformes en el XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation no incluyen códigos internos de referencias auxiliares. |
| 15 | las alternativas relevantes están representadas; | Conforme | Programación inicial/ajuste, ausencia de cambio e impedimento diferenciados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Un Merge reúne cuatro impedimentos funcionales alternativos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | No hay Fork/Join ni concurrencia que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge alternativo no sincroniza actuaciones. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | No se anticipa concurrencia o ejecución futura dentro de esta actividad. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Usuario solicita y precisa; Sistema comprueba y conserva; pertenencias conformes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones representan responsabilidades sin introducir clases. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU reutiliza Actor Usuario; partición mantiene descripción contextual. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Sin servicio externo, Timer o actor inventado por condición temporal. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Cuatro impedimentos estructurales al Merge; fallo parcial/indeterminado tratado en CU §5 y DA §3. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | No se cancela comunicación en esta unidad; impedimento no es cancelación. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; Fin representa finalización ordinaria. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Las tres comunicaciones de resultado derivan de ramas explícitas. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitar o precisar condiciones no equivale a conservar programación. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | §3 y CU §6 mantienen programación efectiva previa y hechos realizados frente a intento. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Incidencia posterior al informar no elimina programación válida. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin colas, temporizadores, transacciones o ejecución técnica anticipados. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/PRC/RF/RN/DOM y marcos suficientes; sin DS o ADR forzado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: 23 pasos, 27 conexiones, tipo, partición, Documentation y extremos por nombres. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía ordena controles, propuesta, comparación y resultados; conexiones cuando extremos existen. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen revisada: recorridos legibles y cruces diferenciados con saltos. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(10).xmi confirma 23 nodos, dos particiones y 27 flujos sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen adjunta revisada junto con comprobación estructural XMI. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y modelo conformes en nombres, tipos, Documentation y conexiones. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-035 y fav(10).xmi identificados como evidencias del contraste. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara controles y diferencia programar de realizar comunicación futura. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-035 y nombre estables con enlaces a fuente CU y guía. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con estado y cierre material. |

Revisión conserva nombres, tipos, Documentation, pertenencias y conexiones. No requiere cambios adicionales en Visual Paradigm.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.

**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
