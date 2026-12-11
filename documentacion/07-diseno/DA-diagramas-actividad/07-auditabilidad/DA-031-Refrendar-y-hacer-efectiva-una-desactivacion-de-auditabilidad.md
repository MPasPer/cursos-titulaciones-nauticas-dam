# DA-031 — Refrendar y hacer efectiva una desactivación de auditabilidad

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-031 — Refrendar y hacer efectiva una desactivación de auditabilidad.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-031 — Refrendar y hacer efectiva una desactivación de auditabilidad |
| **Identificador** | DA-031 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-06 |
| **Última revisión** | 2026-10-07 |
| **Descripción** | Representa la comprobación de una solicitud previa de desactivación de auditabilidad, su protección temporal, el refrendo administrativo y las condiciones de aplicación, diferenciando el cambio efectivo de los resultados sin nueva desactivación y conservando protección e histórico. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-032 · DA-031 |
| **Dependencias** | RF-AUD-007/002 · RN-AUD-012/013/014/018/019/020 · RN-CFG-001/008 · DOM-003 §§12.13/12.15–12.16 |
| **Palabras clave** | auditabilidad, solicitud, desactivación diferida, Administrador del Sistema, Auditoria, Configuracion, periodo de seguridad, refrendo, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-032](../../../05-casos-uso/CU-13-auditoria/CU-032-Refrendar-y-hacer-efectiva-una-desactivacion-de-auditabilidad.md). Representa la actuación posterior a la solicitud inicial; evalúa el periodo ya transcurrido sin introducir una espera técnica. Solicitud y refrendo no se ejecutan como una misma actuación.

**Documentation exacta del diagrama:**

> Representa la comprobación de una solicitud previa de desactivación de auditabilidad, su protección temporal, el refrendo administrativo y las condiciones de aplicación, diferenciando el cambio efectivo de los resultados sin nueva desactivación y conservando protección e histórico.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita y confirma el refrendo de una solicitud previa de desactivación de auditabilidad bajo contexto administrativo y autorización efectiva específicos.

**Partición Sistema — Documentation exacta:**

> Representa controles de solicitud, periodo, refrendo y aplicación, conservación de sus resultados y trazabilidad y preservación de protección e histórico.

## 2. Nodos y recorrido canónico

Las referencias auxiliares son documentales y no se incorporan a nombres ni Documentation. Cada salida incluye nombre de destino.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una actuación administrativa de refrendo y aplicación sobre una solicitud previa de desactivación de auditabilidad. | N02 — Solicitar refrendo y aplicación de desactivación |
| N02 | Administrador del Sistema · Action | Solicitar refrendo y aplicación de desactivación | Solicita refrendar y hacer efectiva una desactivación previamente solicitada e identifica su antecedente sin iniciar otra solicitud. | N03 — Identificar solicitud y ámbito de desactivación |
| N03 | Sistema · Action | Identificar solicitud y ámbito de desactivación | Identifica la solicitud previa, su ámbito y el contexto administrativo necesario para comprobar la actuación. | N04 — ¿Está autorizada la actuación de refrendo y aplicación? |
| N04 | Sistema · Decision Node | ¿Está autorizada la actuación de refrendo y aplicación? | Comprueba autorización administrativa efectiva y específica para refrendar y aplicar el cambio sobre el ámbito identificado, sin presumir permiso universal. | [sí] N05 — Recuperar solicitud, condiciones y antecedentes; [no] N20 — Reunir impedimentos de nueva desactivación |
| N05 | Sistema · Action | Recuperar solicitud, condiciones y antecedentes | Recupera contenido, fundamentos, periodo responsable, auditabilidad efectiva y antecedentes relevantes, conservando su significado histórico. | N06 — ¿Es suficiente el contexto de la solicitud previa? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de la solicitud previa? | Determina si la solicitud, el ámbito y las reglas y antecedentes imprescindibles permiten valorar refrendo y aplicación sin inventar condiciones. | [sí] N07 — Evaluar vigencia y periodo de seguridad; [no] N20 — Reunir impedimentos de nueva desactivación |
| N07 | Sistema · Action | Evaluar vigencia y periodo de seguridad | Evalúa vigencia de la solicitud y transcurso del periodo prudencial aplicable, sin interpretarlo como periodo cero o aplicar automáticamente el cambio. | N08 — ¿Puede refrendarse la solicitud previa? |
| N08 | Sistema · Decision Node | ¿Puede refrendarse la solicitud previa? | Comprueba que la solicitud puede ser refrendada después del periodo de seguridad aplicable y sin eludir protección o alterar silenciosamente su contenido. | [sí] N09 — Presentar solicitud y condiciones de refrendo; [no] N20 — Reunir impedimentos de nueva desactivación |
| N09 | Sistema · Action | Presentar solicitud y condiciones de refrendo | Presenta al Administrador el contenido y ámbito de la solicitud y las condiciones responsables para un refrendo informado y diferenciado del cambio efectivo. | N10 — Confirmar refrendo sobre la solicitud previa |
| N10 | Administrador del Sistema · Action | Confirmar refrendo sobre la solicitud previa | Confirma el refrendo del contenido y ámbito de la solicitud mediante el mecanismo responsable, sin ampliar su alcance ni presumir aplicación efectiva. | N11 — Validar refrendo administrativo |
| N11 | Sistema · Action | Validar refrendo administrativo | Valida correspondencia del refrendo con la solicitud y las condiciones temporales y funcionales responsables, sin inventar un mecanismo técnico. | N12 — ¿Es válido el refrendo administrativo? |
| N12 | Sistema · Decision Node | ¿Es válido el refrendo administrativo? | Determina si el refrendo puede conservarse como actuación posterior válida y distinguible de la solicitud inicial y de la aplicación efectiva. | [sí] N13 — Conservar refrendo válido y fundamentos; [no] N20 — Reunir impedimentos de nueva desactivación |
| N13 | Sistema · Action | Conservar refrendo válido y fundamentos | Conserva el refrendo válido y sus fundamentos como hecho distinguible, sin afirmar que la desactivación ya haya sido aplicada. | N14 — Evaluar condiciones actuales de aplicación |
| N14 | Sistema · Action | Evaluar condiciones actuales de aplicación | Evalúa condiciones actuales, límites superiores, antecedentes y conservación íntegra exigible antes de hacer efectivo el cambio, preservando protección mientras no se aplique. | N15 — ¿Puede hacerse efectiva la desactivación? |
| N15 | Sistema · Decision Node | ¿Puede hacerse efectiva la desactivación? | Comprueba que la aplicación del cambio está permitida y puede conservarse íntegramente con su trazabilidad protegida, sin crear un intervalo de actuaciones sin trazabilidad. | [sí] N16 — Hacer efectiva la desactivación permitida; [no] N20 — Reunir impedimentos de nueva desactivación |
| N16 | Sistema · Action | Hacer efectiva la desactivación permitida | Hace efectiva exclusivamente la desactivación válidamente refrendada y permitida, dentro del conjunto de conservación protegido y sin alterar Auditorias anteriores. | N17 — Conservar resultado y efectos de desactivación |
| N17 | Sistema · Action | Conservar resultado y efectos de desactivación | Conserva qué cambio fue realmente aplicado y su alcance futuro, diferenciando el efecto de la solicitud y el refrendo y preservando la interpretación histórica. | N18 — Conservar trazabilidad protegida de la actuación |
| N18 | Sistema · Action | Conservar trazabilidad protegida de la actuación | Conserva qué se refrendó y aplicó, cuándo, sobre qué ámbito y qué Administrador intervino, sin permitir que la política impida su propia trazabilidad. | N19 — Comunicar desactivación efectivamente aplicada |
| N19 | Sistema · Action | Comunicar desactivación efectivamente aplicada | Comunica la desactivación efectivamente aplicada y su alcance, diferenciándola de la solicitud inicial y del refrendo y manteniendo el histórico protegido. | N24 — Fin |
| N20 | Sistema · Merge Node | Reunir impedimentos de nueva desactivación | Reúne alternativamente los impedimentos de autorización, contexto, vigencia o periodo, refrendo y aplicación antes de concluir sin nueva desactivación. | N21 — Preservar protección y situación efectiva del ámbito |
| N21 | Sistema · Action | Preservar protección y situación efectiva del ámbito | Preserva la situación efectiva y la auditabilidad exigible mientras no haya refrendo y aplicación válidos, sin reactivar automáticamente una desactivación anterior válida. | N22 — Conservar motivo y hechos de actuación impedida |
| N22 | Sistema · Action | Conservar motivo y hechos de actuación impedida | Conserva motivo de falta de nueva aplicación y los hechos válidamente producidos, incluido el refrendo cuando exista, sin cancelarlos o borrarlos automáticamente. | N23 — Comunicar resultado sin nueva desactivación |
| N23 | Sistema · Action | Comunicar resultado sin nueva desactivación | Comunica el resultado real y motivo sin afirmar una nueva desactivación, diferenciando si existe refrendo válido conservado y limitando información según autorización. | N24 — Fin |
| N24 | Sistema · Activity Final Node | Fin | Finaliza con nueva desactivación efectivamente aplicada o sin nueva aplicación, conservando resultado, protección exigible y antecedentes históricos. | Sin salida |

## 3. Decisiones y convergencias

Cinco decisiones: autorización, suficiencia del contexto, posibilidad de refrendar después del periodo, validez del refrendo y posibilidad actual de aplicar el cambio. Sus negativas convergen en Reunir impedimentos de nueva desactivación, un Merge Node con una salida; no existe sincronización ni concurrencia. Cada Action tiene una entrada. Inicio no tiene entrada y Fin no tiene salida.

El recorrido conserva el refrendo antes de evaluar la aplicación: la negativa de aplicación no equivale a borrar un refrendo válido. Las negativas anteriores no crean ese hecho. Conservar motivo y hechos de actuación impedida y Comunicar resultado sin nueva desactivación deben interpretar qué ocurrió realmente en la rama recorrida.

Preservar protección y situación efectiva del ámbito mantiene auditabilidad exigible mientras no haya refrendo y aplicación válidos. No reactiva una desactivación anterior por intentar repetirla ni cancela solicitudes automáticamente. Periodo insuficiente o indeterminado impide refrendar; el tiempo transcurrido nunca ejecuta por sí solo la desactivación.

Hacer efectiva y conservar resultado/trazabilidad representan un conjunto funcional íntegro y protegido, no apagar la protección y auditar después sin garantías. No se prescribe transacción o rollback. Una incidencia posterior de comunicación no revierte automáticamente un resultado válido; cualquier falta esencial o resultado indeterminado debe interpretarse conforme a CU-032 §2, sin comunicar un éxito ficticio.

## 4. Estado y correspondencia material

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-07.

Contraste material cerrado mediante imagen DA-031 — Refrendar y hacer efectiva una desactivación de auditabilidad.jpg y corrección confirmada en fav(5).xmi: 24 nodos, dos particiones, 28 Control Flows, cinco Decision Nodes y un Merge Node. Nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y guardas conformes, sin diferencias. Cada Action tiene una entrada, Inicio no tiene entrada y Fin no tiene salida. Guarda [sí] de aplicación corregida y confirmada. La imagen previa acredita revisión visual; el nuevo XMI confirma la corrección estructural, sin afirmar recepción de imagen actualizada. No quedan cambios necesarios en Visual Paradigm.

CU-032 y guía DA también 1.0 Consolidados; guía CU con materialización futura pendiente. DS evaluado sin nuevo identificador.

## 5. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.2 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; esta consolidación no las cierra.

RF-AUD-007 y RN-AUD-012/013/014/018/019/020 sustentan autorización administrativa, periodo prudencial anterior al refrendo, protección mantenida hasta aplicación válida y conservación de Auditorias anteriores. DOM-003 §§12.13/12.15–12.16 diferencia clasificaciones Tipo e histórico funcional de Auditoria. RN-CFG-001/008 preservan límites superiores. Duración, granularidad y mecanismo siguen pendientes de diseño sin equivaler a periodo cero, refrendo automático o dos administradores obligatorios.

Evaluados **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Cinco controles y conservación distinguible de refrendo y efecto justifican el flujo. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-032 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Dependencias y CU §7 identifican RF/RN directos, DOM/configuración y antecedente CU-031, sin forzar PRC. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | No hay traslado automático de histórico; fuentes activas sustentan el comportamiento. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Representación coherente sin mecanismos de refrendo, temporizadores, persistencia o clases técnicas. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen solicitud posterior, periodo, confirmación, validación, refrendo y aplicación. |
| 8 | la granularidad resulta coherente; | Conforme | 24 nodos suficientes para cinco controles y dos salidas; no crea un nodo por opción Tipo. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Tabla canónica y fav(5).xmi confirman Documentation exacta de 24 nodos. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incorpora Documentation junto al paso de creación y conexiones junto al destino. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Cinco decisiones reales: autorización, suficiencia, posibilidad de refrendar, validez de refrendo y aplicación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-032 §§2–5, RF-AUD-007 y RN-AUD-018/019/020 justifican las condiciones. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Diez guardas sí/no confirmadas; guarda sí de aplicación corregida en fav(5).xmi. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation sin N01–N24 ni códigos internos; referencias solo documentales. |
| 15 | las alternativas relevantes están representadas; | Conforme | Cinco negativas convergen antes de resultado sin nueva desactivación, diferenciando hechos que ya ocurrieron. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Merge Node reúne alternativamente cinco impedimentos con una salida. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | No existe concurrencia o Fork/Join que deba evaluarse. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge representa convergencia alternativa, sin sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin paralelismo técnico ni espera dentro del recorrido. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Administrador solicita y confirma; Sistema controla y conserva. Imagen y XMI confirman pertenencias. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones expresan responsabilidades, no clases o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía reutiliza Actor administrativo canónico en futura vista CU; partición no duplica al Actor. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | No inventa segundo administrador, temporizador, clase o servicio sin respaldo. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Impedimentos de acceso, contexto, periodo/vigencia, refrendo y aplicación quedan representados. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Cancelación de otra solicitud fuera de alcance; un impedimento no se interpreta como cancelación. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No hay interrupción definida; Fin representa finalización ordinaria con dos resultados. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Cambio nuevo efectivamente aplicado o ausencia de nueva aplicación derivan del recorrido y hechos conservados. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Confirmar no constituye por sí solo refrendo válido, ni conservar refrendo implica aplicación automática. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | §3 y CU §2 distinguen intento, refrendo y situación efectiva; solicitud ya aplicada no se revive ni reactiva automáticamente. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | §3 y CU §2 separan incidencia posterior de comunicación de resultado válido y exigen interpretar fallos esenciales o indeterminación real. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin transacción, rollback, reanudación técnica o apagado provisional seguidos de trazabilidad sin garantías. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | Trazabilidad suficiente a CU/RF/RN/DOM y marcos; no fuerza PRC, ADR o DS. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía de 24 pasos con tipo, partición, nombre, Documentation y ambos extremos por nombres. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía secuencial permite construcción progresiva de controles, refrendo, aplicación e impedimentos. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen revisada: recorrido principal y negativas legibles, cruces con saltos y resultados diferenciados. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML; comportamiento expresado estructuralmente. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI corregido confirma 24 nodos, dos particiones y 28 flujos sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen previa para visual y nuevo XMI para corrección; no se afirma recepción de imagen actualizada. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y fav(5).xmi coinciden en nombres, tipos, Documentation, pertenencias, extremos y guardas. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-031, fav(3).xmi y fav(5).xmi identificados como evidencia inicial y corrección. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara que refrendo se conserva antes de evaluar aplicación y puede subsistir sin nueva desactivación. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-031 y título estables, guía y enlaces permiten localizarlo. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con Consolidado y contraste material completo. |

La revisión global conserva íntegros nombres, tipos, Documentation, pertenencias y conexiones. Distinción entre refrendo y aplicación expresada en recorrido y resultado de impedimento; no requiere reconstrucción del modelo.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
