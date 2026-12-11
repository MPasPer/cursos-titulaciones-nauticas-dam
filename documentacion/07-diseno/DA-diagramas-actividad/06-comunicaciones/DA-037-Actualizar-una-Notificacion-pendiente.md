# DA-037 — Actualizar una Notificacion pendiente

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-037 — Actualizar una Notificacion pendiente |
| **Identificador** | DA-037 |
| **Versión** | 1.1 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-08 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Representa la actualización de una Notificacion pendiente con controles de autorización, contexto, situación pendiente y admisibilidad de propuesta, diferenciando actualización conservada, ausencia de cambio e impedimento sin reinterpretar hechos realizados. La propuesta y su conservación se limitan a las modificaciones autorizadas conforme a las indicaciones vigentes del Gestor. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · CU-037 · CU-038 · DA-037 |
| **Dependencias** | PRC-014 §§7.6/8.21/9.22 · RF-NOT-002/004/005/007 · RN-NOT-002/003/005/006/007/009/010/011 · DOM-003 §§10.10–10.11 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | Notificacion, actualización, destinatarios, canal previsto, histórico, identidad, Tipo, pendiente |

---

**Contraste material — 2026-11-19:** imagen y elementos del diagrama comprobados con `cursos(9).xmi` y la guía actualizada, sin diferencias que requieran corrección. Se conserva el estado funcional de la ficha; las instrucciones de cambio y registros posteriores describen sus antecedentes.

[Ver imagen vigente](<../../imagenes/diagramas-actividad/DA-037 — Actualizar una Notificacion pendiente.jpg>).

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Alcance y particiones

El Usuario únicamente propone y aplica modificaciones admitidas por la gestión para esa Notificacion. Contenido, destinatarios, canales y condiciones se ajustan a los límites e indicaciones vigentes del Gestor y a las reglas aplicables. Si una propuesta requiere redefinir el mensaje o el conjunto de destinatarios fuera de esos límites, se impide esa actualización; corresponde al Gestor resolverla mediante el objetivo pertinente. No se exige aprobación manual adicional para cada cambio ya autorizado.

Nivel funcional o conceptual derivado de [CU-038](../../../05-casos-uso/CU-12-notificaciones/CU-038-Actualizar-una-Notificacion-pendiente.md). Actualización de la misma comunicación pendiente con histórico común e individual preservado.

**Documentation exacta del diagrama:**

> Representa la actualización de una Notificacion pendiente con controles de autorización, contexto, situación pendiente y admisibilidad de propuesta, diferenciando actualización conservada, ausencia de cambio e impedimento sin reinterpretar hechos realizados. La propuesta y su conservación se limitan a las modificaciones autorizadas conforme a las indicaciones vigentes del Gestor.

**Partición Usuario — Documentation exacta:**

> Representa al Usuario que solicita y precisa una actualización dentro de la autorización específica y los límites de contenido, destinatarios y condiciones establecidos por la gestión, sin acceso general a Persona.

**Partición Sistema — Documentation exacta:**

> Representa comprobaciones, validación y conservación común e individual de la actualización y comunicación de resultados, sin realizar el envío.

## 2. Nodos y recorrido canónico

Referencias auxiliares solo documentales; nombres y Documentation son independientes de ellas.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Usuario · Initial Node | Inicio | Inicia una actuación para actualizar una Notificacion identificable dentro de su alcance pendiente. | N02 — Solicitar actualización de Notificacion pendiente |
| N02 | Usuario · Action | Solicitar actualización de Notificacion pendiente | Solicita actualizar una Notificacion pendiente sin afirmar admisibilidad, cambio realizado o comunicación efectiva. | N03 — Identificar Notificacion y ámbito de actualización |
| N03 | Sistema · Action | Identificar Notificacion y ámbito de actualización | Identifica Notificacion y ámbito necesarios para comprobar autorización y alcance funcional de actualización. | N04 — ¿Está autorizada la actualización solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la actualización solicitada? | Comprueba autorización efectiva específica para actualizar la comunicación en el ámbito de Empresa identificado y los límites de modificación permitidos por la gestión, sin conceder acceso general a Persona. | [sí] N05 — Recuperar contexto y antecedentes de actualización; [no] N21 — Reunir impedimentos de actualización |
| N05 | Sistema · Action | Recuperar contexto y antecedentes de actualización | Recupera contexto vigente, límites e indicaciones del Gestor, reglas y antecedentes comunes e individuales necesarios, sin reconstruir histórico desde condiciones modificadas. | N06 — ¿Es suficiente el contexto de actualización? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de actualización? | Determina si existen antecedentes y reglas esenciales suficientes para preparar actualización sin inventar datos o destinatarios. | [sí] N07 — Comprobar alcance pendiente de actualización; [no] N21 — Reunir impedimentos de actualización |
| N07 | Sistema · Action | Comprobar alcance pendiente de actualización | Comprueba alcance todavía pendiente que puede actualizarse sin alterar contenido o hechos individuales ya realizados. | N08 — ¿Permanece pendiente el alcance que se pretende actualizar? |
| N08 | Sistema · Decision Node | ¿Permanece pendiente el alcance que se pretende actualizar? | Distingue alcance pendiente de comunicación realizada o alcance que no admite actualización sin reinterpretar histórico. | [sí] N09 — Precisar propuesta de actualización; [no] N21 — Reunir impedimentos de actualización |
| N09 | Usuario · Action | Precisar propuesta de actualización | Precisa únicamente modificaciones de contenido, destinatarios y condiciones permitidas por la gestión y su autorización, sin redefinir libremente el mensaje ni acceder al registro general de Persona. | N10 — Resolver propuesta y condiciones aplicables |
| N10 | Sistema · Action | Resolver propuesta y condiciones aplicables | Resuelve significado de propuesta y condiciones comunes, individuales y temporales asociadas cuando correspondan, mediante reglas y hojas admisibles de Tipo. | N11 — Validar conjunto de actualización |
| N11 | Sistema · Action | Validar conjunto de actualización | Revalida autorización y límites vigentes de gestión, necesidad continuada, misma identidad y coherencia de contenido, destinatarios, condiciones e histórico antes de conservar, sin alterar hechos realizados. | N12 — ¿Es admisible la actualización propuesta? |
| N12 | Sistema · Decision Node | ¿Es admisible la actualización propuesta? | Determina si puede conservarse una actualización coherente de la misma comunicación pendiente dentro del alcance solicitado y autorizado; una propuesta que excede los límites de gestión conduce al impedimento existente. | [sí] N13 — Comparar propuesta con contexto existente; [no] N21 — Reunir impedimentos de actualización |
| N13 | Sistema · Action | Comparar propuesta con contexto existente | Compara propuesta interpretada con contexto existente para distinguir cambio funcional de equivalencia, sin limitarse a un dato aislado. | N14 — ¿Procede conservar un cambio de actualización? |
| N14 | Sistema · Decision Node | ¿Procede conservar un cambio de actualización? | Distingue cambio admisible de propuesta funcionalmente equivalente al contexto conservado. | [sí] N15 — Conservar actualización de la Notificacion; [no] N19 — Conservar contexto de ausencia de cambio |
| N15 | Sistema · Action | Conservar actualización de la Notificacion | Conserva actualización admisible de la misma Notificacion y su contexto común, sin reinterpretar contenido anterior o afirmar envío. | N16 — Conservar contextos individuales afectados |
| N16 | Sistema · Action | Conservar contextos individuales afectados | Conserva alcance futuro y contextos individuales afectados, manteniendo estados propios y hechos históricos sin borrar antecedentes por excluir destinatarios de la propuesta. | N17 — Conservar histórico y trazabilidad de actualización |
| N17 | Sistema · Action | Conservar histórico y trazabilidad de actualización | Conserva antecedentes e histórico común e individual y trazabilidad exigibles sin sustituir información funcional por Auditoria. | N18 — Comunicar actualización conservada |
| N18 | Sistema · Action | Comunicar actualización conservada | Comunica actualización completa y sus límites, sin afirmar resolución del canal efectivo o realización de comunicación. | N24 — Fin |
| N19 | Sistema · Action | Conservar contexto de ausencia de cambio | Conserva contexto de equivalencia funcional sin duplicar actualización ni alterar histórico existente. | N20 — Comunicar actualización sin cambios |
| N20 | Sistema · Action | Comunicar actualización sin cambios | Comunica que el contexto de la Notificacion permanece sin cambios funcionales por esta actuación. | N24 — Fin |
| N21 | Sistema · Merge Node | Reunir impedimentos de actualización | Reúne alternativas de falta de autorización, contexto insuficiente, alcance no pendiente o conjunto inadmisible, sin concurrencia. | N22 — Conservar motivo y alcance de actualización impedida |
| N22 | Sistema · Action | Conservar motivo y alcance de actualización impedida | Conserva motivo, alcance real y trazabilidad exigible del impedimento sin borrar hechos válidos o presentar preparación parcial como actualización completa. | N23 — Comunicar actualización no realizada |
| N23 | Sistema · Action | Comunicar actualización no realizada | Comunica impedimento y alcance real dentro de la información permitida, sin inventar actualización o comunicación efectiva. | N24 — Fin |
| N24 | Sistema · Activity Final Node | Fin | Finaliza con actualización conservada, ausencia de cambio o impedimento, manteniendo identidad, histórico y límites del resultado. | Sin salida |

## 3. Decisiones y convergencias

Cinco decisiones: autorización, suficiencia de contexto, alcance pendiente, admisibilidad y cambio efectivo. Las cuatro negativas de los primeros controles confluyen en Reunir impedimentos de actualización, Merge y no Join. La negativa de cambio corresponde a propuesta funcionalmente equivalente y ausencia de nueva actualización.

Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. No se representa concurrencia, bucle o envío. Conservar actualización de la Notificacion y Conservar contextos individuales afectados son responsabilidades coherentes del conjunto, no dos resultados independientes: la conservación individual insuficiente no acredita actualización completa. No se inventa transacción o rollback.

Necesidad continuada, identidad y coherencia del conjunto se comprueban antes de conservar. Exclusión de destinatario del alcance futuro no borra hechos previos ni cambia identidad del registro histórico. Canal previsto y efectivo diferenciados; actualizar previsión no afirma envío o resolución efectiva. La propuesta exclusivamente temporal mantiene frontera de CU-036; condiciones temporales necesarias para actualización más amplia deben quedar resueltas coherentemente.

Fallo esencial, parcialidad o indeterminación durante conservación se tratan conforme a CU-038 §5, comunicando alcance real sin éxito ficticio. El DA representa impedimentos funcionales, sin multiplicar ramas de infraestructura. Incidencia posterior al informar no elimina actualización válida. Cancelación, generación distinta y sustitución mantienen alcance posterior; actualización no cambia el hecho de origen.

## 4. Estado y correspondencia material

**Situación vigente — 2026-11-19:** En revisión. Especificación y guía armonizadas; aplicar únicamente los cambios de la guía conjunta y aportar XMI y JPG actualizados. Los contrastes siguientes son antecedentes de la versión anterior y no acreditan estos cambios. Se conserva la topología y la precisión compatible del reintento cuando corresponda.

### Antecedentes de contraste y consolidación


1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-08.

Contraste material cerrado el 2026-10-08 mediante imagen previa DA-037 — Actualizar una Notificacion pendiente.jpg y nueva exportación fav(20261008-102503).xmi: 24 nodos, dos particiones, 28 Control Flows, cinco Decision Nodes y un Merge Node. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y diez guardas conformes. Confirmadas guarda [sí] del control de suficiencia y Documentation del control de alcance pendiente. Cuatro impedimentos confluyen al Merge; actualización conservada, ausencia de cambio e impedimento tienen comunicaciones diferenciadas hacia Fin. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Imagen previa legible, con cruces diferenciados mediante saltos; XMI nuevo confirma correcciones y estructura interna. Sin diferencias ni cambios pendientes en Visual Paradigm.

CU-038 y guía DA también 1.0 Consolidados; guía CU con materialización futura pendiente. DS evaluado sin nuevo identificador.

## 5. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, PRC-014 §§7.6/8.20–8.22/9.22, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.3 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; este cierre no las consolida.

PRC-014 contempla Usuario que modifica comunicación pendiente, actualización cuando continúa la necesidad y cambio que conserva identidad funcional. RF-NOT-004 y RN-NOT-006 respaldan dependencias de revisión; no se exige dictamen previo materializado de CU-037. RF-NOT-002/005/007 y RN-NOT-002/005/007/009/010/011 conservan clasificación, estados propios, plantilla y contextos individuales. DOM-003 §§10.10–10.11 distingue preparación con cero destinatarios de materialización efectiva con uno o varios; cada contexto corresponde a una Notificacion y un destinatario.

Canal sugerido, previsto y efectivo permanecen diferenciados conforme a RN-NOT-003/010 y DOM-003 §10.11; el canal efectivo debe resolverse antes de comunicar, sin exigirlo siempre antes de actualizar. Propuesta exclusivamente temporal mantiene CU-036. Condiciones temporales necesarias para un conjunto más amplio se resuelven coherentemente según Fecha, Tipo y RF-CAL-001/006/007, sin segundo cambio autónomo ficticio. Nueva identidad mantiene generación CU-035 y tratamiento propio de la anterior. Cancelación y sustitución no se aplican dentro de esta actualización.

RN-SEG-001 y RN-AUD-001/002/003 respaldan autorización específica, histórico funcional y trazabilidad. Exclusión futura de destinatarios no borra antecedentes; actualización de plantilla o contactos no reinterpreta contenido, destino o hechos anteriores. Conservar contexto común e individual constituye un conjunto: parcialidad, fallo esencial o indeterminación no acreditan actualización completa ni justifican borrado automático. Incidencia posterior al informar no elimina actualización válida. Tipo conserva apartados diferenciados y hojas ampliables sin código por cada opción futura compatible.

Evaluados **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Controles, validación y conservación común/individual y tres resultados justifican diagrama. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-038 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Dependencias y CU §7 identifican procesos, RF/RN, dominio y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes vigentes; sin traslado histórico automático. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Sin prescripción de implementación física; compatible con madurez de fuentes. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen identificación, propuesta, validación, comparación y conservación. |
| 8 | la granularidad resulta coherente; | Conforme | 24 nodos, sin una acción por cada campo, destinatario o posible Tipo. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de nodos, particiones y diagrama conforme en XMI corregido. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incluye Documentation exacta junto a cada elemento al crearlo. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Cinco decisiones: autorización, suficiencia, alcance pendiente, admisibilidad y cambio. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2–5 y PRC-014 §§8.21/9.22 respaldan condiciones y límites. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Diez guardas sí/no completas; suficiencia corregida y confirmada en nuevo XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation independientes de identificadores auxiliares. |
| 15 | las alternativas relevantes están representadas; | Conforme | Tres resultados: actualización conservada, ausencia de cambio e impedimento. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Un Merge reúne cuatro impedimentos alternativos; no combina conservaciones parciales como éxitos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join ni concurrencia que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge reúne alternativas; no representa sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | No se prescribe mecanismo técnico de concurrencia. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Usuario solicita y precisa; Sistema comprueba, valida y conserva; pertenencias conformes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones representan responsabilidades funcionales, sin imponer clases. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU reutiliza Usuario canónico; partición documenta su responsabilidad específica. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Sin nuevos Actores, servicios externos o clases técnicas artificiales. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Cuatro impedimentos al Merge; conservación esencial fallida/parcial/indeterminada explicitada en CU §5 y DA §3. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Sin cancelación en el recorrido: su aplicación queda fuera del alcance, según CU §2 y DA §3. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción: Fin representa finalización ordinaria. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Tres recorridos terminan en comunicaciones diferenciadas del resultado y Fin. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitar, validar o preparar no acredita conservación completa de actualización. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | §3 y CU §§2/5/6 distinguen hechos realizados de alcance pendiente, intento y actualización conservada. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Incidencia posterior al informar no elimina actualización válidamente conservada. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin transacción, rollback, Timer, cola o mecanismo físico anticipado. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | Trazabilidad CU/PRC/RF/RN/DOM suficiente; DS evaluado sin imponer correspondencia. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 24 pasos y 28 conexiones con tipo, partición y Documentation exacta junto al elemento. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Construcción secuencial; conexiones al disponer de ambos extremos, sin buscar descripciones externas. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen previa revisada: tres resultados legibles y cruces diferenciados mediante saltos. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI corregido confirma 24 nodos, dos particiones y 28 flujos sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen previa comprueba legibilidad; XMI nuevo confirma correcciones y estructura interna. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y materialización concordantes en nombres, tipos, Documentation, particiones y conexiones. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-037 y fav(20261008-102503).xmi identificados como evidencias complementarias. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara validación del conjunto, conservación común/individual y ausencia de cambio frente a impedimento. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-037 y nombre estables; enlaces a fuente CU y guía. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con cierre y estado documental. |

Revisión conserva nombres, tipos, Documentation, pertenencias y conexiones. No requiere cambios adicionales en Visual Paradigm.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.

**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
