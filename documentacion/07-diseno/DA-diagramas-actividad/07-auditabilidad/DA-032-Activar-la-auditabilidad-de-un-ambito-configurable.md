# DA-032 — Activar la auditabilidad de un ámbito configurable

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-032 — Activar la auditabilidad de un ámbito configurable.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-032 — Activar la auditabilidad de un ámbito configurable |
| **Identificador** | DA-032 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-07 |
| **Última revisión** | 2026-10-07 |
| **Descripción** | Representa la activación protegida de auditabilidad mediante comprobaciones de autorización, contexto, admisibilidad y necesidad de cambio, diferenciando activación efectiva, auditabilidad ya activa e impedimento y conservando trazabilidad e histórico. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-031 · CU-032 · CU-033 · DA-032 |
| **Dependencias** | RF-AUD-007/002 · RN-AUD-012/013/014 · RN-CFG-001/008 · DOM-003 §§12.13/12.15–12.16 |
| **Palabras clave** | auditabilidad, activación, Administrador del Sistema, Auditoria, Configuracion, Tipo, protección, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-033](../../../05-casos-uso/CU-13-auditoria/CU-033-Activar-la-auditabilidad-de-un-ambito-configurable.md). No impone a activación el periodo de seguridad de desactivación ni representa cancelación de solicitudes previas.

**Documentation exacta del diagrama:**

> Representa la activación protegida de auditabilidad mediante comprobaciones de autorización, contexto, admisibilidad y necesidad de cambio, diferenciando activación efectiva, auditabilidad ya activa e impedimento y conservando trazabilidad e histórico.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita y precisa una activación de auditabilidad bajo contexto administrativo y autorización efectiva específicos.

**Partición Sistema — Documentation exacta:**

> Representa controles de activación, determinación de necesidad de cambio y conservación protegida de resultados, trazabilidad y antecedentes.

## 2. Nodos y recorrido canónico

Referencias auxiliares solo documentales, fuera de nombres y Documentation. Cada salida incluye nombre de destino.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una actuación administrativa para activar auditabilidad de un elemento o ámbito configurable. | N02 — Solicitar activación de auditabilidad |
| N02 | Administrador del Sistema · Action | Solicitar activación de auditabilidad | Solicita activar la auditabilidad e identifica el elemento o ámbito pretendido, sin presumir autorización ni cambio realizado. | N03 — Identificar ámbito de activación |
| N03 | Sistema · Action | Identificar ámbito de activación | Identifica ámbito y contexto administrativo necesarios para comprobar la activación solicitada. | N04 — ¿Está autorizada la activación de auditabilidad? |
| N04 | Sistema · Decision Node | ¿Está autorizada la activación de auditabilidad? | Comprueba autorización administrativa efectiva y específica para activar auditabilidad en el ámbito identificado, sin presumir permiso universal. | [sí] N05 — Recuperar auditabilidad y antecedentes de activación; [no] N18 — Reunir impedimentos de activación |
| N05 | Sistema · Action | Recuperar auditabilidad y antecedentes de activación | Recupera auditabilidad efectiva, reglas responsables y antecedentes pertinentes, incluidas solicitudes previas cuando corresponda, sin reinterpretarlos. | N06 — ¿Es suficiente el contexto de activación? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de activación? | Determina si ámbito, situación efectiva, reglas y antecedentes imprescindibles permiten valorar la activación sin inventar condiciones. | [sí] N07 — Precisar alcance y fundamentos de activación; [no] N18 — Reunir impedimentos de activación |
| N07 | Administrador del Sistema · Action | Precisar alcance y fundamentos de activación | Precisa alcance y fundamentos de la activación pretendida sin ampliar silenciosamente el ámbito ni cancelar solicitudes anteriores. | N08 — Validar activación pretendida |
| N08 | Sistema · Action | Validar activación pretendida | Valida ámbito configurable, límites superiores, protección, compatibilidad de antecedentes y conservación íntegra del resultado y trazabilidad exigibles. | N09 — ¿Es admisible la activación pretendida? |
| N09 | Sistema · Decision Node | ¿Es admisible la activación pretendida? | Determina si la activación está permitida y puede conservarse protegida sin incumplir reglas superiores o reinterpretar antecedentes. | [sí] N10 — Valorar necesidad de activar auditabilidad; [no] N18 — Reunir impedimentos de activación |
| N10 | Sistema · Action | Valorar necesidad de activar auditabilidad | Valora la situación efectiva del ámbito y si la activación admisible requiere un cambio real, sin duplicar auditabilidad ya activa. | N11 — ¿Es necesario activar la auditabilidad? |
| N11 | Sistema · Decision Node | ¿Es necesario activar la auditabilidad? | Distingue un ámbito que requiere activación de otro ya auditable dentro del alcance solicitado y admisible. | [sí] N12 — Aplicar activación permitida; [no] N16 — Conservar ausencia de cambio y trazabilidad |
| N12 | Sistema · Action | Aplicar activación permitida | Activa exclusivamente la auditabilidad permitida dentro del conjunto de conservación protegido, sin modificar otros ámbitos o cancelar solicitudes automáticamente. | N13 — Conservar resultado y alcance de activación |
| N13 | Sistema · Action | Conservar resultado y alcance de activación | Conserva activación efectivamente realizada y su alcance futuro, diferenciando situación previa y posterior y preservando Auditorias anteriores. | N14 — Conservar trazabilidad protegida de activación |
| N14 | Sistema · Action | Conservar trazabilidad protegida de activación | Conserva qué se solicitó y aplicó, cuándo, sobre qué ámbito y qué Administrador intervino, sin permitir que la política impida trazar su propia activación. | N15 — Comunicar auditabilidad activada |
| N15 | Sistema · Action | Comunicar auditabilidad activada | Comunica activación efectivamente realizada y alcance, sin afirmar efectos retroactivos o cancelación automática de solicitudes anteriores. | N21 — Fin |
| N16 | Sistema · Action | Conservar ausencia de cambio y trazabilidad | Conserva que el ámbito ya era auditable y no hubo nueva activación, con motivo y trazabilidad exigibles, sin reinterpretar solicitudes anteriores. | N17 — Comunicar auditabilidad ya activa |
| N17 | Sistema · Action | Comunicar auditabilidad ya activa | Comunica auditabilidad ya activa dentro del alcance admisible y ausencia de nuevo cambio, diferenciándolo de activación realizada e impedimento. | N21 — Fin |
| N18 | Sistema · Merge Node | Reunir impedimentos de activación | Reúne alternativamente falta de autorización, contexto insuficiente o activación inadmisible antes de concluir sin modificación. | N19 — Conservar motivo de activación no realizada |
| N19 | Sistema · Action | Conservar motivo de activación no realizada | Conserva motivo y trazabilidad exigible de la activación impedida y preserva situación efectiva y antecedentes sin cancelar solicitudes automáticamente. | N20 — Comunicar activación no realizada |
| N20 | Sistema · Action | Comunicar activación no realizada | Comunica impedimento y alcance de información permitido, sin afirmar activación válida ni ausencia de cambio por estar ya auditable. | N21 — Fin |
| N21 | Sistema · Activity Final Node | Fin | Finaliza con auditabilidad activada, ya activa sin nuevo cambio o activación no realizada, conservando resultado, protección exigible e histórico. | Sin salida |

## 3. Decisiones y convergencias

Cuatro decisiones: autorización, suficiencia, admisibilidad y necesidad de activar. Las tres primeras negativas convergen en Reunir impedimentos de activación, un Merge Node de alternativas con una salida; no es Join ni existe concurrencia. La negativa de necesidad lleva a ausencia de cambio porque el ámbito ya es auditable, no a impedimento. Cada Action tiene una entrada; Inicio sin entrada y Fin sin salida.

Activación, resultado y trazabilidad representan un conjunto funcional íntegro y protegido; no se prescribe transacción ni se permite aplicar cambio sin conservar garantías. El registro de política debe poder trazarse aunque antes el ámbito no fuese auditable. La ausencia de cambio conserva trazabilidad exigible y no cancela solicitudes pendientes.

Incidencia posterior de comunicación no revierte por sí sola un resultado válido; falta esencial o resultado indeterminado se interpreta conforme a CU-033 §5 sin comunicar éxito ficticio. Activación no añade Auditorias retroactivas ni reinterpreta las anteriores. No se trasladan automáticamente espera y refrendo de desactivación a este flujo.

## 4. Estado y correspondencia material

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-07.

Contraste material cerrado mediante imagen DA-032 — Activar la auditabilidad de un ámbito configurable.jpg y fav(6).xmi: 21 nodos, dos particiones, 24 Control Flows, cuatro Decision Nodes y un Merge Node. Nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y guardas conformes, sin diferencias. Cada Action tiene una entrada; Inicio no tiene entrada y Fin no tiene salida. Revisión visual y estructural conformes: activación efectiva, ya activa sin cambio e impedimento diferenciados. No quedan cambios necesarios en Visual Paradigm.

CU-033 y guía DA también 1.0 Consolidados; guía CU con materialización futura pendiente. DS evaluado sin nuevo identificador.

## 5. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.2 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; esta consolidación no las cierra.

RF-AUD-007 distingue activación protegida de desactivación diferida sin imponer el mismo periodo. RN-AUD-012/013/014 reservan responsabilidad administrativa, trazabilidad de política e histórico inalterable. RN-CFG-001/008 preservan límites superiores. DOM-003 §§12.13/12.15–12.16 diferencia clasificaciones Tipo e histórico funcional de Auditoria. La activación no cancela automáticamente solicitudes anteriores ni añade Auditorias retroactivas. Granularidad y representación de la política mantienen pendientes de diseño.

Evaluados **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Cuatro controles y tres resultados justifican diagrama de flujo. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-033 como fuente principal con enlace relativo. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Dependencias y CU §7 identifican RF/RN directos y DOM/configuración contextuales; sin PRC forzado. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes activas utilizadas sin traslado histórico automático. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel coherente sin clases de política, mecanismos técnicos o periodos impuestos. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen solicitud, ámbito, fundamentos, validación, cambio y conservación. |
| 8 | la granularidad resulta coherente; | Conforme | 21 nodos suficientes para decisiones y tres resultados sin nodo por opción Tipo. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Tabla canónica y fav(6).xmi confirman Documentation exacta de nodos. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incorpora Documentation junto a cada paso, sin buscarla en otros apartados. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Cuatro decisiones reales: autorización, suficiencia, admisibilidad y necesidad de activar. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-033 §§2–5 y RF-AUD-007/RN-AUD responsables justifican los controles. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Ocho guardas sí/no en extremos correctos según imagen y fav(6).xmi. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation legibles sin N01–N21 ni códigos internos. |
| 15 | las alternativas relevantes están representadas; | Conforme | Tres impedimentos y alternativa ya activa diferenciados de activación efectiva. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Merge reúne tres negativas de autorización, suficiencia y admisibilidad con una salida. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join o concurrencia que deban evaluarse. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge es convergencia alternativa, no sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin paralelismo técnico ni espera impuesta por desactivación. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Administrador solicita y precisa; Sistema trata el resto. Imagen y XMI confirman pertenencias. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones representan responsabilidades, no clases o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Actor administrativo canónico reutilizable en futura vista CU; partición no crea otro Actor. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Sin segundo administrador, temporizador, clase o servicio inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Falta de autorización, contexto insuficiente e inadmisibilidad convergen a activación no realizada. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Cancelación de solicitudes anteriores fuera de alcance; no se deriva de ninguna rama. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; Fin expresa finalización ordinaria con tres resultados. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Activación, ya activa sin cambio e impedimento se derivan del recorrido. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud y propuesta no constituyen activación válida; controles preceden al cambio. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Valorar necesidad distingue situación efectiva previa e intento; ámbito ya auditable no se activa de nuevo. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | §3 y CU §5 separan incidente posterior de comunicación del resultado válido y exigen interpretar faltas esenciales o indeterminación real. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin transacciones, rollback, auditoría retroactiva o cancelación automática. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | Trazabilidad suficiente a CU/RF/RN/DOM y marcos; no fuerza PRC, ADR o DS. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía de 21 pasos con tipo, partición, nombre, Documentation y conexiones por ambos nombres. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Construcción secuencial por acceso, propuesta, necesidad, resultados e impedimento. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen revisada permite seguir controles, convergencia y tres salidas finales sin ambigüedades relevantes. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML; comportamiento representado estructuralmente. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(6).xmi confirma 21 nodos, dos particiones y 24 flujos sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen y XMI revisados de forma complementaria, sin sustituir revisión visual por XML. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y modelo coinciden en nombres, tipos, Documentation, pertenencias, extremos y guardas. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-032 y fav(6).xmi identificados como evidencias contrastadas frente a fuente y guía. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara activación efectiva frente a ausencia de cambio y actuación impedida. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-032 y título estables con enlaces a fuente y guía. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con Consolidado y contraste completo. |

La revisión global conserva íntegros nombres, tipos, Documentation, pertenencias y conexiones. Distinción entre activación efectiva, ya activa e impedimento expresada en recorrido; no requiere reconstrucción del modelo.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
