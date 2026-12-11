# DA-029 — Mantener las preferencias de comunicación de una Persona

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-029 — Mantener las preferencias de comunicación de una Persona |
| **Identificador** | DA-029 |
| **Versión** | 1.3 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-05 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Representa el mantenimiento de preferencias de comunicación por Gestor autorizado o por Usuario para su propia Persona cuando la Empresa habilita la autogestión, comprobando modalidad, habilitación, vinculación, autorización, contexto y validez, y conservando cambios o comunicando ausencia de cambio e impedimentos. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · PRC-014 · CU-030 · DA-029 |
| **Dependencias** | RF-NOT-003 · RN-NOT-008/003/009 · RN-CFG-001/007/008 · DOM-003 §§10.15–10.16 · PRC-014 §2.5 |
| **Palabras clave** | Persona, Usuario, PreferenciaComunicacion, Configuracion, Empresa, Tipo, preferencias, comunicaciones, histórico |

**Contraste material — 2026-11-19:** imagen y elementos del diagrama comprobados con `cursos(9).xmi` y la guía actualizada, sin diferencias que requieran corrección. Se conserva el estado funcional de la ficha; las instrucciones de cambio y registros posteriores describen sus antecedentes.

[Ver imagen vigente](<../../imagenes/diagramas-actividad/DA-029 — Mantener las preferencias de comunicación de una Persona.jpg>).

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Alcance y particiones

**Cambio vigente:** conservar los 23 nodos, las cinco decisiones, los dos Merge y los 27 flujos. Renombrar solo la partición humana de DA-029 como Solicitante; no renombrar el Actor Usuario del modelo. Mantener en ella Inicio, Solicitar mantenimiento de preferencias y Precisar preferencias de comunicación propuestas. El resto permanece en Sistema. Actualizar Documentation de diagrama, partición y nodos indicados en la guía de cambios. La habilitación de autogestión se consulta antes de presentar preferencias y se revalida al validar la propuesta.

Nivel funcional o conceptual derivado de [CU-030](../../../05-casos-uso/CU-12-notificaciones/CU-030-Mantener-las-preferencias-de-comunicacion-de-una-Persona.md). No representa envío, selección final de canal, edición de Empresa o almacenamiento técnico.

**Documentation exacta del diagrama:**

> Representa el mantenimiento de preferencias de comunicación por Gestor autorizado o por Usuario para su propia Persona cuando la Empresa habilita la autogestión, comprobando modalidad, habilitación, vinculación, autorización, contexto y validez, y conservando cambios o comunicando ausencia de cambio e impedimentos.

**Partición Solicitante — Documentation exacta:**

> Representa alternativamente al Gestor autorizado que mantiene preferencias dentro de su ámbito de gestión o al Usuario que mantiene únicamente las de su Persona vinculada cuando la Empresa habilita la autogestión y la autorización lo permite. No exige participación conjunta ni define un Actor UML adicional.

**Partición Sistema — Documentation exacta:**

> Representa comprobación de autorización y contexto, recuperación de configuración y preferencias, validación, conservación de particularizaciones y trazabilidad y comunicación del resultado.

## 2. Nodos y recorrido canónico

Las referencias auxiliares sirven solo para trazabilidad; no incorporarlas a nombres ni Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Solicitante · Initial Node | Inicio | Inicia una actuación de mantenimiento de preferencias personales de comunicación. | N02 — Solicitar mantenimiento de preferencias |
| N02 | Solicitante · Action | Solicitar mantenimiento de preferencias | Solicita mantenimiento en modalidad de gestión o autogestión propia y aporta el contexto pertinente, sin poder elegir una Persona ajena ni asumir el papel de Gestor para eludir restricciones. | N03 — Identificar Persona y ámbito de mantenimiento |
| N03 | Sistema · Action | Identificar Persona y ámbito de mantenimiento | Determina Persona, Empresa responsable, modalidad y ámbito; identifica el Usuario de acceso y obtiene la habilitación efectiva de autogestión y la vinculación Usuario–Persona cuando esa modalidad corresponde, antes de presentar preferencias. | N04 — ¿Está autorizado el mantenimiento de preferencias? |
| N04 | Sistema · Decision Node | ¿Está autorizado el mantenimiento de preferencias? | Comprueba autorización específica y ámbito en la modalidad de gestión. En autogestión exige además habilitación efectiva de la Empresa y vinculación inequívoca del Usuario con la propia Persona. Una condición esencial ausente, denegada o indeterminada conduce al impedimento, sin divulgar preferencias. | [sí] N05 — Recuperar configuración y preferencias personales; [no] N20 — Reunir impedimentos de mantenimiento |
| N05 | Sistema · Action | Recuperar configuración y preferencias personales | Recupera configuración efectiva de Empresa, reglas y particularizaciones personales existentes, distinguiendo valores propios y valores generales aplicables. | N06 — ¿Es suficiente el contexto de mantenimiento? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de mantenimiento? | Determina si Persona, ámbito, configuración efectiva y reglas necesarias permiten interpretar y validar una propuesta de mantenimiento. | [sí] N07 — ¿Existen preferencias personales materializadas?; [no] N20 — Reunir impedimentos de mantenimiento |
| N07 | Sistema · Decision Node | ¿Existen preferencias personales materializadas? | Comprueba si existe el conjunto personal de preferencias de comunicación de la Persona, sin crear instancias separadas por canal, clasificación o Empresa. | [sí] N09 — Presentar particularizaciones existentes; [no] N08 — Preparar valores iniciales de preferencias |
| N08 | Sistema · Action | Preparar valores iniciales de preferencias | Prepara valores iniciales desde la configuración efectiva cuando no hay preferencias materializadas, sin conservar automáticamente una copia de los valores generales. | N10 — Reunir propuesta inicial de mantenimiento |
| N09 | Sistema · Action | Presentar particularizaciones existentes | Presenta las particularizaciones del conjunto personal existente y distingue los valores que siguen procediendo de configuración efectiva. | N10 — Reunir propuesta inicial de mantenimiento |
| N10 | Sistema · Merge Node | Reunir propuesta inicial de mantenimiento | Reúne alternativamente la preparación inicial o la presentación de preferencias existentes antes de precisar la propuesta. | N11 — Precisar preferencias de comunicación propuestas |
| N11 | Solicitante · Action | Precisar preferencias de comunicación propuestas | Precisa particularizaciones por clasificación y canal dentro de la modalidad y ámbito autorizados, distinguiendo condiciones propias y valores generales, sin modificar preferencias ajenas o condiciones de otros ámbitos. | N12 — Validar preferencias propuestas |
| N12 | Sistema · Action | Validar preferencias propuestas | Revalida modalidad, autorización y ámbito y, en autogestión, habilitación efectiva y vinculación con la propia Persona; valida clasificaciones, coherencia, límites y obligaciones superiores antes de determinar cambios conservables. | N13 — ¿Es válida la propuesta de preferencias? |
| N13 | Sistema · Decision Node | ¿Es válida la propuesta de preferencias? | Determina si la propuesta y las condiciones revalidadas permiten conservar el cambio. Si se revocó autorización o habilitación, cambió el ámbito o dejó de comprobarse la vinculación, impide conservar sin presentar la propuesta como válida. | [sí] N14 — ¿Hay cambios personales que conservar?; [no] N20 — Reunir impedimentos de mantenimiento |
| N14 | Sistema · Decision Node | ¿Hay cambios personales que conservar? | Distingue una propuesta válida que cambia particularizaciones de una situación sin diferencias que conservar, sin exigir materialización por copiar valores generales. | [sí] N15 — Conservar particularizaciones personales válidas; [no] N18 — Mantener preferencias sin cambios |
| N15 | Sistema · Action | Conservar particularizaciones personales válidas | Conserva las particularizaciones necesarias en el conjunto personal único, respetando condiciones no afectadas y valores generales para lo no particularizado, sin alterar comunicaciones históricas. | N16 — Conservar trazabilidad del mantenimiento |
| N16 | Sistema · Action | Conservar trazabilidad del mantenimiento | Conserva la trazabilidad exigible del mantenimiento y su alcance sin sustituir el resultado funcional ni reinterpretar comunicaciones realizadas. | N17 — Comunicar preferencias mantenidas |
| N17 | Sistema · Action | Comunicar preferencias mantenidas | Comunica mantenimiento realizado y alcance, distinguiendo particularizaciones y valores procedentes de configuración, sin afirmar envío o canal efectivo universal. | N23 — Fin |
| N18 | Sistema · Action | Mantener preferencias sin cambios | Conserva la situación personal previa, incluida su ausencia de materialización, cuando la propuesta válida no requiere cambios. | N19 — Comunicar ausencia de cambio en preferencias |
| N19 | Sistema · Action | Comunicar ausencia de cambio en preferencias | Comunica que no se han modificado las preferencias y mantiene la trazabilidad exigible de la actuación sin crear particularizaciones innecesarias. | N23 — Fin |
| N20 | Sistema · Merge Node | Reunir impedimentos de mantenimiento | Reúne alternativamente falta de habilitación, vinculación o autorización exigibles, contexto insuficiente o propuesta inválida para finalizar sin conservar cambios de la propuesta. | N21 — Conservar motivo de mantenimiento no realizado |
| N21 | Sistema · Action | Conservar motivo de mantenimiento no realizado | Conserva el motivo y la trazabilidad exigible del impedimento, manteniendo la situación personal previa sin registrar la propuesta como válida. | N22 — Comunicar mantenimiento no realizado |
| N22 | Sistema · Action | Comunicar mantenimiento no realizado | Comunica impedimento y alcance permitido de la información, sin afirmar mantenimiento válido ni divulgar información no autorizada. | N23 — Fin |
| N23 | Sistema · Activity Final Node | Fin | Finaliza con preferencias mantenidas, ausencia de cambio o mantenimiento no realizado. | Sin salida |

## 3. Decisiones y convergencias

Cinco decisiones: autorización, suficiencia, existencia de preferencias materializadas, validez y existencia de cambio. Las ramas de existencia convergen en Reunir propuesta inicial de mantenimiento. Las negativas de autorización, suficiencia y validez convergen en Reunir impedimentos de mantenimiento. Ambos son Merge Nodes de alternativas, no Join Nodes de sincronización. No hay concurrencia ni Fork.

Hay tres resultados: mantenimiento realizado, ausencia de cambio y mantenimiento no realizado; los tres finalizan en Fin. Cada Action dispone de una entrada. Inicio no tiene entrada y Fin no tiene salida. Los caminos de preparación no materializan preferencias por sí solos. La conservación es conceptual e íntegra, sin prescribir transacciones ni admitir éxito ante fallos esenciales.

Una incidencia posterior de trazabilidad o comunicación del resultado no revierte por sí sola las particularizaciones válidamente conservadas. Debe distinguirse el resultado efectivo de la incidencia y comunicarse su alcance cuando corresponda; una falta esencial que impida conservación íntegra e interpretable no se presenta como mantenimiento satisfactorio. Esta precisión no añade política técnica de reintentos ni altera el recorrido conceptual.

## 4. Estado y correspondencia material

**Contraste material vigente — 2026-11-19:** cursos(8).xmi y los JPG aportados confirman la variante. La vista tiene Gestor y Usuario, tres casos y cuatro asociaciones; Usuario solo participa en preferencias propias habilitadas por Empresa y autorizadas. DA-029 conserva 23 nodos, dos particiones y 27 flujos. Nombres, descripciones, pertenencias, extremos y guardas coinciden con las guías; imágenes legibles. No se requieren más cambios en estos dos diagramas. En revisión se mantiene por la revisión transversal pendiente del bloque, no por diferencias materiales de esta variante.

![DA-029](<../../imagenes/diagramas-actividad/DA-029 — Mantener las preferencias de comunicación de una Persona.jpg>)

Los cierres anteriores conservados a continuación documentan sus respectivas versiones.

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-06.

Contraste material cerrado mediante imagen DA-029 — Mantener las preferencias de comunicación de una Persona.jpg y corrección confirmada en fav(20261006-145249).xmi: 23 nodos, dos particiones, 27 Control Flows, cinco Decision Nodes y dos Merge Nodes. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes, sin diferencias. Precisar preferencias de comunicación propuestas pertenece a Usuario. Revisión visual de imagen previa y corrección estructural por nuevo XMI, sin afirmar recepción de imagen actualizada. No quedan cambios necesarios en Visual Paradigm.

CU-030 y guía DA también 1.0 Consolidados; guía CU con contraste futuro pendiente. DS evaluado sin nuevo identificador.

## 5. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.2 Consolidado), PRC-014 §2.5, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; la consolidación de esta unidad no las cierra.

RF-NOT-003 y RN-NOT-008 respaldan inicialización y modificación por la propia Persona o Usuario autorizado. DOM-003 §§10.15–10.16 separa conjunto personal, configuración efectiva y resolución posterior de canal. RN-CFG-001/007/008 preservan límites superiores y fallback; RN-NOT-009 conserva interpretación histórica. PRC-014 §2.5 es elemento asociado de preferencias, no un procedimiento completo de su mantenimiento.

Evaluados **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Decisiones de acceso, contexto, existencia, validez y cambio justifican representación de flujo. |
| 2 | dispone de una fuente principal identificada; | Conforme | CU-030 es fuente principal enlazada en §1. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | RF-NOT-003 y RN-NOT-008 directos; PRC-014 elemento asociado y DOM/configuración contextuales identificados. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Sin traslados históricos automáticos; fuentes vigentes responsables utilizadas. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | No introduce clases técnicas, persistencia o mecanismos de envío. |
| 7 | las actividades tienen un significado claro; | Conforme | Nombres expresan solicitud, preparación, propuesta, validación, conservación y comunicación. |
| 8 | la granularidad resulta coherente; | Conforme | 23 nodos distinguen decisiones relevantes sin crear un nodo por opción de canal. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Tabla canónica y XMI confirman Documentation exacta de cada nodo. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incorpora Documentation junto al paso de creación, no al final de un inventario separado. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Cinco decisiones reales: autorización, suficiencia, existencia, validez y cambio. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-030 §§3–5 y RF/RN/DOM justifican condiciones de cada decisión. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Diez guardas sí/no en extremos correctos conforme al XMI corregido. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y descripciones legibles sin códigos auxiliares; referencias solo en tablas documentales. |
| 15 | las alternativas relevantes están representadas; | Conforme | Inicialización/recuperación, cambio/sin cambio e impedimentos representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Dos Merge Nodes reúnen alternativas de preparación y de impedimento. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | No hay concurrencia ni Fork/Join que deban evaluarse. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Ambos Merge son convergencias alternativas, sin sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Recorrido secuencial conceptual; no anticipa paralelismo técnico. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Usuario solicita y precisa; Sistema recupera, valida y conserva. Pertenencia de Precisar corregida y confirmada. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Usuario y Sistema son particiones de responsabilidad, no clases o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía reutiliza Actor Usuario cuando se materialice el CU; partición no duplica al Actor. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Sin actores nuevos, servicios, componentes de envío o clases técnicas inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Tres negativas de acceso, suficiencia y validez convergen antes del resultado no realizado. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Sin cancelación funcional definida que deba distinguirse en este alcance. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción funcional definida; finales ordinarios mediante Fin. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Tres resultados derivados de los recorridos: mantenidas, sin cambio y no realizado. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud/propuesta no son conservación válida; controles anteriores a conservar. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Situación previa se conserva sin cambio o impedimento; propuesta separada de particularizaciones mantenidas. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | CU-030 §5 y DA §3 precisan que incidencias transversales posteriores no revierten resultado válido; fallo esencial no se comunica como éxito. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin transacciones, rollback técnico, JSON o automatismo de envío impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | Trazabilidad de DA a CU-030 y aportaciones RF/RN/DOM/PRC suficientes; no fuerza ADR o DS. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 23 pasos con tipo, partición, nombre, Documentation y entradas por nombres; autoridad canónica conservada. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía permite construir por bloques de acceso, preparación, propuesta, resultado e impedimento. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen revisada permite seguir decisiones, convergencias y tres resultados; pertenencia corregida confirmada en XMI. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML añadidas; el comportamiento queda expresado estructuralmente. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI corregido confirma 23 nodos, dos particiones y 27 flujos sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen previa para revisión visual y nuevo XMI para corrección; no se afirma imagen nueva. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y XMI coinciden en nombres, descripciones, tipos, pertenencias, extremos y guardas. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen y ambos XMI identificados como evidencia de materialización y corrección. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara inicialización y conservación, ausencia de cambio e impedimentos respecto del texto. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-029 y título estables, guía y enlaces permiten localizar la unidad. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario lógico actualizados con estado consolidado y contraste cerrado. |

Nombres, tipos, Documentation, particiones, conexiones y guardas permanecen íntegros. La precisión de incidencias posteriores no requiere reconstruir el diagrama.


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados. Los contrastes con imágenes/XMI anteriores corresponden a los textos de la versión entonces revisada. Pendiente trasladar los nuevos nombres y Documentation a los elementos ya materializados y contrastar su correspondencia textual; para elementos aún no construidos, utilizar esta versión. No se modifican estructuras o conexiones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.

**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
