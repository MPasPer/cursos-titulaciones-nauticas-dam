# DA-033 — Cancelar una solicitud pendiente de desactivación de auditabilidad

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-033 — Cancelar una solicitud pendiente de desactivación de auditabilidad.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-033 — Cancelar una solicitud pendiente de desactivación de auditabilidad |
| **Identificador** | DA-033 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-07 |
| **Última revisión** | 2026-10-07 |
| **Descripción** | Representa la cancelación protegida de una solicitud pendiente de desactivación de auditabilidad mediante controles de autorización, contexto y admisibilidad, conservación de resultado y antecedentes y mantenimiento de auditabilidad exigible, con comunicación de cancelación realizada o impedimento. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-031 · CU-032 · CU-033 · CU-034 · DA-033 |
| **Dependencias** | RF-AUD-007/002 · RN-AUD-012/013/014/020 · RN-CFG-001/008 · DOM-003 §§12.13/12.15–12.16 |
| **Palabras clave** | auditabilidad, cancelación, solicitud pendiente, Administrador del Sistema, Auditoria, Configuracion, Tipo, protección, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-034](../../../05-casos-uso/CU-13-auditoria/CU-034-Cancelar-una-solicitud-pendiente-de-desactivacion-de-auditabilidad.md). Representa cancelación de una solicitud pendiente, no borrado de antecedentes o reversión de desactivación efectiva.

**Documentation exacta del diagrama:**

> Representa la cancelación protegida de una solicitud pendiente de desactivación de auditabilidad mediante controles de autorización, contexto y admisibilidad, conservación de resultado y antecedentes y mantenimiento de auditabilidad exigible, con comunicación de cancelación realizada o impedimento.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita y precisa la cancelación de una solicitud pendiente de desactivación bajo contexto administrativo y autorización efectiva específicos.

**Partición Sistema — Documentation exacta:**

> Representa controles de cancelación, conservación de resultado y antecedentes, mantenimiento de auditabilidad exigible y trazabilidad protegida.

## 2. Nodos y recorrido canónico

Referencias auxiliares solo documentales, fuera de nombres y Documentation. Cada salida incluye nombre de destino.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una actuación administrativa para cancelar una solicitud pendiente de desactivación de auditabilidad. | N02 — Solicitar cancelación de desactivación pendiente |
| N02 | Administrador del Sistema · Action | Solicitar cancelación de desactivación pendiente | Solicita cancelar una solicitud pendiente e identifica su antecedente, sin afirmar cancelación realizada ni reversión de efectos anteriores. | N03 — Identificar solicitud y ámbito de cancelación |
| N03 | Sistema · Action | Identificar solicitud y ámbito de cancelación | Identifica solicitud previa, ámbito y contexto administrativo necesarios para comprobar la cancelación. | N04 — ¿Está autorizada la cancelación solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la cancelación solicitada? | Comprueba autorización administrativa efectiva y específica para cancelar la solicitud identificada, sin presumir permiso universal. | [sí] N05 — Recuperar solicitud y antecedentes de cancelación; [no] N15 — Reunir impedimentos de cancelación |
| N05 | Sistema · Action | Recuperar solicitud y antecedentes de cancelación | Recupera condición de solicitud, auditabilidad exigible, reglas responsables y antecedentes, incluido refrendo previo cuando exista, sin reinterpretarlos. | N06 — ¿Es suficiente el contexto de cancelación? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de cancelación? | Determina si solicitud, ámbito, condición, reglas y antecedentes imprescindibles permiten valorar cancelación sin inventar condiciones. | [sí] N07 — Precisar alcance y fundamentos de cancelación; [no] N15 — Reunir impedimentos de cancelación |
| N07 | Administrador del Sistema · Action | Precisar alcance y fundamentos de cancelación | Precisa la solicitud que se pretende cancelar y fundamentos suficientes para interpretar la actuación, sin ampliar efectos o borrar antecedentes. | N08 — Validar cancelación de solicitud pendiente |
| N08 | Sistema · Action | Validar cancelación de solicitud pendiente | Valida condición pendiente, cancelabilidad según reglas responsables, compatibilidad de antecedentes y conservación íntegra, sin revertir una desactivación ya aplicada. | N09 — ¿Es admisible cancelar la solicitud pendiente? |
| N09 | Sistema · Decision Node | ¿Es admisible cancelar la solicitud pendiente? | Determina si puede conservarse una cancelación válida de la solicitud pendiente sin incumplir reglas responsables, borrar antecedentes o reducir protección. | [sí] N10 — Conservar cancelación válida de solicitud; [no] N15 — Reunir impedimentos de cancelación |
| N10 | Sistema · Action | Conservar cancelación válida de solicitud | Conserva la cancelación como nuevo hecho funcional de la solicitud identificada, que deja de ser pendiente válida para completar la desactivación, sin eliminar sus antecedentes. | N11 — Conservar fundamentos y antecedentes de cancelación |
| N11 | Sistema · Action | Conservar fundamentos y antecedentes de cancelación | Conserva motivo, fundamentos y antecedentes de solicitud y refrendo previo cuando exista, sin afirmar que esos hechos nunca ocurrieron. | N12 — Mantener auditabilidad exigible del ámbito |
| N12 | Sistema · Action | Mantener auditabilidad exigible del ámbito | Mantiene auditabilidad exigible ante la cancelación de una desactivación pendiente, sin reducir trazabilidad ni simular reversión de una desactivación anterior aplicada. | N13 — Conservar trazabilidad protegida de cancelación |
| N13 | Sistema · Action | Conservar trazabilidad protegida de cancelación | Conserva qué se canceló, cuándo, sobre qué ámbito y qué Administrador intervino, sin permitir que la política impida su propia trazabilidad. | N14 — Comunicar solicitud cancelada |
| N14 | Sistema · Action | Comunicar solicitud cancelada | Comunica cancelación válidamente conservada y protección mantenida, sin afirmar eliminación del histórico o reversión de una desactivación aplicada. | N18 — Fin |
| N15 | Sistema · Merge Node | Reunir impedimentos de cancelación | Reúne alternativamente falta de autorización, contexto insuficiente o cancelación inadmisible antes de concluir sin nueva cancelación. | N16 — Conservar motivo de cancelación no realizada |
| N16 | Sistema · Action | Conservar motivo de cancelación no realizada | Conserva motivo y trazabilidad exigible de actuación impedida, preservando solicitud, antecedentes y situación efectiva sin reversión o reactivación automática. | N17 — Comunicar cancelación no realizada |
| N17 | Sistema · Action | Comunicar cancelación no realizada | Comunica motivo y resultado real dentro del alcance de información permitido, sin afirmar nueva cancelación o desactivación. | N18 — Fin |
| N18 | Sistema · Activity Final Node | Fin | Finaliza con solicitud pendiente cancelada o cancelación no realizada, conservando antecedentes, protección exigible e histórico. | Sin salida |

## 3. Decisiones y convergencias

Tres decisiones: autorización, suficiencia y admisibilidad de cancelación. Sus negativas convergen en Reunir impedimentos de cancelación, un Merge Node con una salida, sin sincronización o concurrencia. Cada Action tiene una entrada; Inicio sin entrada y Fin sin salida.

Cancelación, antecedentes, protección y trazabilidad forman un conjunto funcional íntegro, sin imponer transacción o rollback. Mantener auditabilidad expresa protección ante una solicitud pendiente cancelada, no reactivación de una desactivación ya aplicada. Solicitud previa y refrendo válido conservan significado histórico.

Una solicitud ya aplicada no recorre la rama de cancelación válida; una ya cancelada no genera nueva cancelación. La rama de impedimento preserva situación real y no revierte efectos automáticamente. Cancelabilidad de una solicitud refrendada se determina según reglas responsables, sin permiso o prohibición universal inventados.

Incidencias posteriores de comunicación no revierten por sí solas resultado válido; faltas esenciales o resultado indeterminado se interpretan conforme a CU-034 §5 sin comunicar éxito ficticio.

## 4. Estado y correspondencia material

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-07.

Contraste material cerrado el 2026-10-07 mediante imagen DA-033 — Cancelar una solicitud pendiente de desactivación de auditabilidad.jpg y fav(7).xmi: 18 nodos, dos particiones, 20 Control Flows, tres Decision Nodes y un Merge Node. Nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Revisión visual conforme y sin cambios necesarios en Visual Paradigm. Cada Action tiene una entrada; Inicio no tiene entrada y Fin no tiene salida.

CU-034 y guía DA también 1.0 Consolidados; guía CU con materialización futura pendiente. DS evaluado sin nuevo identificador.

## 5. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.2 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; esta consolidación no las cierra.

RF-AUD-007 y RN-AUD-013/020 reconocen cancelación y exigen trazabilidad y protección. RN-AUD-012/014 y RN-CFG-001/008 mantienen responsabilidad administrativa, histórico y límites superiores. DOM-003 §§12.13/12.15–12.16 distingue clasificaciones Tipo, política e histórico funcional. Cancelar una solicitud pendiente no borra antecedentes ni revierte una desactivación ya aplicada. Las condiciones detalladas de cancelabilidad, granularidad y representación mantienen responsabilidad y pendientes de diseño; cuando falta contexto esencial no se afirma cancelación válida.

Evaluados **43 criterios de DA-000 §19: 40 conformes y tres no aplicables** (17, 26 y 36), con evidencia individual. El criterio 25 es aplicable: la cancelación válida, objetivo del caso, se distingue de impedimentos y fallos.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Tres controles y dos resultados justifican Activity Diagram. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica y enlaza CU-034 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Dependencias y CU §7 distinguen RF/RN directos y contexto DOM/configuración sin PRC forzado. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Se utilizan fuentes vigentes, sin traslado automático de históricos. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara representación funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel no prescribe política física, periodo para cancelar o mecanismo técnico. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones separan solicitud, ámbito, fundamentos, validación, cancelación y conservación. |
| 8 | la granularidad resulta coherente; | Conforme | 18 nodos suficientes sin nodos por cada hoja Tipo o detalle técnico. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation exacta de nodos contrastada con fav(7).xmi sin diferencias. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incluye Documentation junto a cada paso de creación. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Tres decisiones reales: autorización, contexto suficiente y admisibilidad. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-034 §§2–5 y RF/RN responsables justifican las comprobaciones. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Seis guardas sí/no contrastadas en extremos correctos. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation sin identificadores auxiliares N01–N18. |
| 15 | las alternativas relevantes están representadas; | Conforme | Cancelación válida diferenciada de falta de autorización, contexto o admisibilidad. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Merge reúne tres impedimentos con una salida. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join ni concurrencia que deban evaluarse. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge expresa alternativas y no sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin paralelismo técnico ni esperas impuestas. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Administrador solicita y precisa; Sistema asume comprobaciones y conservación; XMI conforme. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones expresan responsabilidades y no clases o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU reutiliza Actor canónico; partición contextual no crea otro Actor. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | No se inventa segundo administrador, temporizador, servicio o clase de solicitud. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Tres negativas convergen en conservación de motivo y comunicación de no realización. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | Cancelación válida es objetivo explícito; impedimentos y conservación esencial imposible no se interpretan como cancelación satisfactoria. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; Fin representa finalización ordinaria. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Cancelación realizada y no realizada se derivan de los recorridos. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitar o precisar cancelación no implica resultado válido; controles preceden a conservación. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Situación efectiva y solicitud ya aplicada se distinguen del intento, sin reversión ni reactivación automática. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | §3 y CU §5 distinguen incidencia de comunicación, faltas esenciales e indeterminación sin éxito ficticio. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin transacción, rollback, periodo, clases o formato impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM y marcos suficientes; no fuerza PRC, ADR o DS. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 18 pasos con tipo, partición, nombre, Documentation y extremos por nombres. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Construcción secuencial desde acceso hasta resultado e impedimento, conectando al crear destinos. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen revisada: controles, Merge y dos ramas finales legibles; cruces de líneas no añaden uniones UML. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que deban evaluarse. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(7).xmi confirma 18 nodos, dos particiones y 20 flujos sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen y XMI revisados de forma complementaria. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y modelo coinciden en nombres, tipos, Documentation, pertenencias, extremos y guardas. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-033 y fav(7).xmi identificados como evidencias del contraste. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara cancelación válida frente a impedimento y protección mantenida. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-033 y título estables con enlaces a CU y guía. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con cierre y contraste completo. |

La revisión conserva nombres, tipos, Documentation, pertenencias y conexiones. No requiere cambios en Visual Paradigm.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
