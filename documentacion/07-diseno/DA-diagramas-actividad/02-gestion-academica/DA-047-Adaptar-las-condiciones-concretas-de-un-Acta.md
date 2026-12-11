# DA-047 — Adaptar las condiciones concretas de un Acta

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-047 — Adaptar las condiciones concretas de un Acta.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-047 — Adaptar las condiciones concretas de un Acta |
| **Identificador** | DA-047 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-12 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Representa la valoración, confirmación, revalidación y conservación de una adaptación permitida de condiciones concretas de un Acta, distinguiendo equivalencia, no confirmación, impedimento y límites de conservación. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · PRC-002 · CU-009 · CU-010 · CU-011 · CU-019 · CU-020 · CU-021 · CU-023 · CU-048 · DA-047 |
| **Dependencias** | RF-ACT-002/005 · RF-NOR-004 · RN-ACT-002/003/007 · RN-NOR-004/006/007 · RN-CFG-001/002 · RN-AUD-001/002/003 · RN-SEG-001 · DOM-003 §6.16, Condiciones generales y condiciones concretas del Acta |
| **Palabras clave** | Acta, adaptación, condiciones concretas, mínimos, aplicación temporal, confirmación, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Cierre del contraste material](#41-cierre-del-contraste-material)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-048](../../../05-casos-uso/CU-05-actas/CU-048-Adaptar-las-condiciones-concretas-de-un-Acta.md).

**Documentation exacta del diagrama:**

> Representa la valoración, confirmación, revalidación y conservación de una adaptación permitida de condiciones concretas de un Acta, distinguiendo equivalencia, no confirmación, impedimento y límites de conservación.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa adaptación, y decide sobre propuesta comprobada bajo responsabilidad de gestión y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa identificación, recuperación histórica, valoración, presentación, revalidación, aplicación permitida y conservación de condiciones y alcance sin reinterpretación automática del pasado.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud de adaptación de condiciones concretas de un Acta existente. | N02 — Solicitar adaptación de condiciones |
| N02 | Gestor · Action | Solicitar adaptación de condiciones | Solicita concretar o adaptar condiciones del Acta dentro del margen permitido, sin dejar sin efecto obligaciones superiores. | N03 — Identificar Acta y alcance solicitado |
| N03 | Sistema · Action | Identificar Acta y alcance solicitado | Identifica Acta existente y alcance solicitado sin crear otra Acta o confundir adaptación concreta con definición general del Titulo. | N04 — ¿Está autorizada la adaptación? |
| N04 | Sistema · Decision Node | ¿Está autorizada la adaptación? | Comprueba autorización efectiva del Gestor para adaptar condiciones en el ámbito solicitado, distinta de admisibilidad normativa de la propuesta. | [sí] N05 — Recuperar condiciones anteriores y fuentes; [no] N26 — Reunir impedimentos de adaptación |
| N05 | Sistema · Action | Recuperar condiciones anteriores y fuentes | Recupera condiciones, fundamentos históricos y fuentes pertinentes sin sustituir interpretación anterior por valores actuales modificados. | N06 — ¿Es suficiente el contexto de adaptación? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de adaptación? | Comprueba condiciones anteriores, fuentes y aplicación suficientemente interpretables; información esencial desconocida no acredita contexto válido. | [sí] N07 — Precisar propuesta y aplicación; [no] N26 — Reunir impedimentos de adaptación |
| N07 | Gestor · Action | Precisar propuesta y aplicación | Precisa condiciones propuestas, fundamento, diferencias y alcance temporal y funcional pertinentes sin afirmar que la adaptación ya esté aplicada. | N08 — Valorar límites y coherencia de la propuesta |
| N08 | Sistema · Action | Valorar límites y coherencia de la propuesta | Valora variación permitida, obligaciones superiores, coherencia y efectos conocidos del conjunto sin admitir sólo partes de una propuesta esencialmente indeterminada. | N09 — ¿Es admisible la propuesta conjunta? |
| N09 | Sistema · Decision Node | ¿Es admisible la propuesta conjunta? | Comprueba propuesta permitida, coherente e interpretable sin reducir mínimos, eludir obligaciones o aceptar condiciones adicionales por ser más exigentes sin permiso aplicable. | [sí] N10 — ¿Está conservado un alcance equivalente completo?; [no] N26 — Reunir impedimentos de adaptación |
| N10 | Sistema · Decision Node | ¿Está conservado un alcance equivalente completo? | Comprueba condiciones, fundamento, ámbito y aplicación ya conservados, sin equivalencia por etiqueta o valores aislados y sin descartar novedad temporal. | [sí] N11 — Conservar trazabilidad de condiciones equivalentes; [no] N12 — Presentar diferencias y aplicación de la propuesta |
| N11 | Sistema · Action | Conservar trazabilidad de condiciones equivalentes | Conserva trazabilidad exigible de solicitud y alcance anterior verificado sin aplicar otra adaptación o presentar condiciones previas como nuevas. | N20 — Reunir adaptación o condiciones equivalentes |
| N12 | Sistema · Action | Presentar diferencias y aplicación de la propuesta | Presenta propuesta comprobada, diferencias, fundamento, aplicación y efectos conocidos para decidir sin afirmar aplicación o ejecución de efectos pendientes. | N13 — Decidir sobre la propuesta comprobada |
| N13 | Gestor · Action | Decidir sobre la propuesta comprobada | Decide confirmar o no confirmar la propuesta presentada sin que su decisión permita eludir una obligación superior aplicable. | N14 — ¿Se confirma la propuesta? |
| N14 | Gestor · Decision Node | ¿Se confirma la propuesta? | Distingue confirmación de no confirmación; ausencia de confirmación no aplica la propuesta ni equivale a fallo funcional. | [sí] N15 — Revalidar contexto y propuesta confirmada; [no] N24 — Conservar no confirmación de la propuesta |
| N15 | Sistema · Action | Revalidar contexto y propuesta confirmada | Comprueba continuidad de autorización, condiciones de referencia, propuesta confirmada, límites y aplicación antes de actuar, sin aplicar contenido distinto del presentado. | N16 — ¿Sigue siendo admisible la propuesta confirmada? |
| N16 | Sistema · Decision Node | ¿Sigue siendo admisible la propuesta confirmada? | Comprueba que la propuesta permanece sustentada y compatible; cambio relevante o indeterminación esencial impide aplicar sin nueva valoración. | [sí] N17 — Aplicar adaptación sustentada; [no] N26 — Reunir impedimentos de adaptación |
| N17 | Sistema · Action | Aplicar adaptación sustentada | Aplica exclusivamente adaptación confirmada y aún admisible dentro del alcance permitido, sin recalcular hechos anteriores o ejecutar otros objetivos automáticamente. | N18 — Conservar fuentes y alcance temporal |
| N18 | Sistema · Action | Conservar fuentes y alcance temporal | Conserva condiciones, fuentes, fundamento, ámbito y momento de aplicación pertinentes sin exigir versionado técnico o copia íntegra de Configuracion. | N19 — Conservar histórico y efectos pendientes |
| N19 | Sistema · Action | Conservar histórico y efectos pendientes | Preserva significado de condiciones anteriores y nuevas y efectos que requieran revisión por otros objetivos, sin comunicarlos como ya realizados. | N20 — Reunir adaptación o condiciones equivalentes |
| N20 | Sistema · Merge Node | Reunir adaptación o condiciones equivalentes | Reúne adaptación nueva y condiciones completas equivalentes como alternativas antes de comprobar alcance conservado, sin sincronización concurrente. | N21 — ¿Se ha conservado el alcance exigible? |
| N21 | Sistema · Decision Node | ¿Se ha conservado el alcance exigible? | Comprueba condiciones realmente aplicadas o equivalentes, fundamento, aplicación e histórico o trazabilidad exigibles sin equiparar confirmación con conservación completa. | [sí] N22 — Comunicar condiciones y alcance conservados; [no] N23 — Comunicar límites de adaptación y conservación |
| N22 | Sistema · Action | Comunicar condiciones y alcance conservados | Comunica adaptación efectiva o condiciones equivalentes verificadas y alcance conservado, sin reinterpretar hechos anteriores o acreditar cumplimiento individual. | N29 — Fin |
| N23 | Sistema · Action | Comunicar límites de adaptación y conservación | Comunica alcance conocido, parcialidad o indeterminación esencial sin declarar aplicación completa, ausencia absoluta de cambios o rollback automático. | N29 — Fin |
| N24 | Sistema · Action | Conservar no confirmación de la propuesta | Conserva trazabilidad permitida de no confirmación y continuidad del contexto anterior sin aplicar propuesta ni presentarla como condiciones vigentes. | N25 — Comunicar continuidad sin aplicar propuesta |
| N25 | Sistema · Action | Comunicar continuidad sin aplicar propuesta | Comunica no aplicación de propuesta no confirmada y continuidad conocida de condiciones anteriores, sin tratar la decisión como fallo. | N29 — Fin |
| N26 | Sistema · Merge Node | Reunir impedimentos de adaptación | Reúne falta de autorización, contexto insuficiente, propuesta inadmisible o pérdida de admisibilidad tras confirmación como alternativas, sin concurrencia. | N27 — Conservar motivo de impedimento de adaptación |
| N27 | Sistema · Action | Conservar motivo de impedimento de adaptación | Conserva motivo y trazabilidad permitidos sin aplicar propuesta, borrar condiciones válidas o revelar información no autorizada. | N28 — Comunicar adaptación impedida |
| N28 | Sistema · Action | Comunicar adaptación impedida | Comunica impedimento y límites permitidos conservando antecedentes válidos, sin afirmar que la propuesta fue aplicada o que todo el histórico carece de validez. | N29 — Fin |
| N29 | Sistema · Activity Final Node | Fin | Finaliza con alcance conservado, no confirmación, impedimento o límites de conservación sin atribuir otras actuaciones automáticas. | Sin salida |

## 3. Decisiones y convergencias

Siete decisiones: autorización, suficiencia, admisibilidad conjunta, equivalencia completa, confirmación, continuidad de admisibilidad y conservación exigible. Confirmación pertenece a Gestor; controles normativos y conservación a Sistema. Propuesta más exigente no se admite automáticamente; revalidación después de confirmación y antes de aplicación.

Dos Merge: adaptación/equivalencia en paso 20; cuatro impedimentos de pasos 4, 6, 9 y 16 en paso 26. No confirmación sigue pasos 24/25, distinta de impedimento o fallo. Cuatro comunicaciones de pasos 22, 23, 25 y 28 alcanzan Fin del paso 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle o espera indefinida. Preservar histórico y distinguir efecto pendiente de aplicado.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-13:** CU-048, DA-047 y guía DA 1.0 Consolidados tras fase 0.1 En revisión guardada, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). El criterio DA 25 se evalúa conforme por la no confirmación voluntaria separada de fallos, sin introducir cancelación de cambios ya aplicados. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. No se declara cubierto todo mantenimiento de Acta o interpretación normativa.


### 4.1. Cierre del contraste material

**Contraste material cerrado 2026-10-13:** imagen DA-047 — Adaptar las condiciones concretas de un Acta.jpg y `fav(1).xmi` aportados el 2026-10-13. Coinciden 29 nodos, dos particiones, 35 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas sin diferencias detectadas. Gestor contiene Inicio, solicitud, precisión de propuesta, decisión y confirmación; Sistema conserva las demás responsabilidades. Revalidación tras confirmación y antes de aplicación conforme. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida.

Merge del paso 20 reúne equivalencia y adaptación; Merge del paso 26 reúne cuatro impedimentos previos a aplicación. No confirmación sigue pasos 24/25 sin confluir en impedimento. Las cuatro comunicaciones de pasos 22, 23, 25 y 28 alcanzan el único Activity Final Node del paso 29. Imagen y XMI revisados de forma complementaria; cruces diferenciados de conexiones mediante puentes y contraste de extremos. La disposición permite seguir alternativas y salidas sin ambigüedad relevante. No quedan ajustes materiales necesarios en Visual Paradigm.

Se identifica esta entrega por fecha y título del DA; el nombre `fav(1).xmi` no implica error de nomenclatura o duplicación conceptual. Archivo de esta entrega: libfile_7be6bc8d567081918958997efe342bfb; imagen: libfile_5be88428a87c8191bfb5f2f266b81e2a. Estas referencias sólo identifican evidencias y no forman parte de nombres o Documentation UML.

Fuente y guía permanecen 0.1 En elaboración; revisión formal/global pendiente. Cierre material no equivale a primera consolidación. DS reevaluado sin nuevo identificador según DS-000 §§5/6.1: la representación recibida no introduce colaboración temporal adicional confirmada; ausencia de sistema externo no lo excluye por sí sola. Futura vista CU conserva pendiente propio.


**Cierre formal 2026-10-13:** fase En revisión completada; 1.0 Consolidado. Los estados anteriores del registro material reflejan etapas previas y quedan sustituidos por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-13 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 y NOM-004. Fase 0.1 En revisión guardada antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces, rutas, dependencias, terminología, estados, fechas, trazabilidad y pendientes. Criterios literales con evidencia individual.

RF-ACT-005/RN-ACT-007 fundamenta adaptación de condiciones organizativas o adicionales dentro del margen permitido. RF-ACT-002/RN-ACT-002/003 exige conservar condiciones concretas y sus referencias. RF-NOR-004/RN-NOR-006/007 protege mínimos y obligaciones superiores: decisión humana, Plantilla o Configuracion no permite reducir, eliminar, convertir en opcional o eludir lo que siga siendo obligatorio. Más exigente sólo admisible cuando permitido y coherente. Condición esencial desconocida no acredita conformidad. Una fuente nueva puede alterar obligaciones según su aplicación real; adaptación no modifica Normativa como autoridad o reescribe el pasado automáticamente.

RN-CFG-001 permite variar sólo aspectos admitidos. RN-CFG-002 conserva valores o referencias históricas suficientes sin copia/versionado íntegro universal. Condiciones adicionales de Centro no presuponen Configuracion propia según RN-NOR-007. DOM-003 contiene dos §6.16: se utiliza el titulado Condiciones generales y condiciones concretas del Acta; no se modifica numeración del marco en este cierre. Histórico permite conocer condiciones aplicables al Acta y participantes en su momento.

CU-009 y PRC-002 crean y preparan Acta inicialmente; adaptación dentro de esa preparación permanece en su recorrido. CU-019 define/revisa condiciones generales y excluye adaptación concreta; CU-023 cambia asignación de Configuracion de Empresa. Este objetivo actúa sobre contexto ya establecido sin crear otra Acta ni duplicar dichos casos. CU-010 reprograma, CU-011 asigna recursos, CU-020 sintetiza situación y CU-021 cierra; adaptación no absorbe sus actuaciones. No inventar PRC específico posterior, include/extend o Actor por fuente. Gestor canónico conforme a CU-000 §9.5 bis bajo autorización específica RN-SEG-001; sin facultad universal de adaptación.

Precisar propuesta, fundamento, diferencias, ámbito y aplicación antes de valorar conjunto. Componentes válidos no permiten aplicar automáticamente subconjunto de una propuesta esencialmente inadmisible o indeterminada; otro alcance requiere propuesta y valoración propias. Equivalencia completa exige mismas condiciones, fuentes/fundamento, ámbito y aplicación conservados: mismo valor o etiqueta no bastan, y novedad temporal no se descarta. Rama equivalente conserva trazabilidad y alcance anterior verificado sin adaptación ficticia.

Presentar diferencias y efectos antes de decisión del Gestor. No confirmación voluntaria conserva continuidad sin aplicar propuesta y sigue salida propia, distinta de impedimento o fallo; no se inventa cancelación de adaptación ya aplicada. Confirmación no acredita aplicación ni permite eludir mínimo. Revalidar continuidad de autorización, referencia, contenido confirmado, límites y aplicación antes de actuar. Cambio relevante o indeterminación esencial impide aplicación y requiere otra valoración; no aplicar contenido diferente de lo presentado y confirmado. No se impone bloqueo, transacción o bucle de edición.

Conservar adaptación legítima y significado anterior mediante condiciones, fuentes, ámbito y momento pertinentes. Cambios de Titulo, Normativa, Configuracion, Plantilla, Empresa o Centro no activan adaptación automática. Restricciones reales de cierre y contexto se comprueban sin reapertura automática o prohibición absoluta de toda evolución. Identificar efectos que deban revisar objetivos elementos asociados, sin afirmar que ya se ejecutaron ni recalcular automáticamente hechos, acreditaciones, reconocimientos o Resultados anteriores. Tipo sólo clasifica cuando procede, con apartados y hojas admisibles diferenciados; ampliación compatible sin código por hoja no implementa regla normativa o cálculo nuevo.

RN-AUD-001/002/003 mantiene histórico independiente de Auditoria y trazabilidad pertinente. Verificar alcance efectivamente aplicado/conservado, fundamento e histórico exigibles. Parcialidad, fallo o indeterminación no acreditan conservación completa aunque haya confirmación; documentar límite no satisface obligación esencial ausente. No afirmar ausencia absoluta de cambios o rollback cuando hay efectos conocidos o desconocidos. Fallo de comunicación/trazabilidad no borra información válida. Sin versión técnica, almacenamiento o atributo físico impuesto.

DA-047 representa siete decisiones, dos Merge y cuatro comunicaciones finales. Guía de 29 pasos incluye Documentation exacta junto al elemento y 35 conexiones al existir ambos extremos, con nombre y referencia auxiliar; códigos fuera de nombres y Documentation UML. Confirmación en Gestor y revalidación posterior en Sistema. Sin Fork/Join, bucle o espera indefinida. DS reevaluado tras materialización conforme a DS-000 §§5/6.1: orden explícito en DA y sin intercambio adicional confirmado de valor suficiente para otro diagrama. Ausencia de sistema externo no lo excluye; reevaluar al precisar responsabilidades con mensajes significativos. Sin identificador reservado. Futura vista CU pendiente independiente.

Rutas conforme a NOM-001 §10.9 y NOM-004 §10.4: fuente CU en CU-05-actas, DA en 02-gestion-academica y guías por tipo. Índices generales y seguimiento coordinados. Nombres, Documentation, pertenencias y conexiones permanecen. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado; no se modifican por este cierre. Sin pendiente esencial del objetivo delimitado; no se inicia clases, datos o implementación.

Contraste material cerrado mediante imagen DA-047 — Adaptar las condiciones concretas de un Acta.jpg y fav(1).xmi aportados el 2026-10-13: 29 nodos, dos particiones, 35 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Confirmación pertenece a Gestor; revalidación en Sistema después de confirmación y antes de aplicación. Merge 20 reúne adaptación/equivalencia; Merge 26 reúne cuatro impedimentos. No confirmación sigue 24/25; cuatro comunicaciones llegan al Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen y XMI revisados de forma complementaria; sin cambios materiales necesarios en Visual Paradigm.

El cierre incorpora evidencias, estados y seguimiento sin reconstrucción del diagrama.
Evaluados **43 criterios: 40 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Confirmación, revalidación, límites y conservación justifican diagrama. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-048 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-048 §7 identifica RF, RN, DOM y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes vigentes contrastadas; histórico no incorpora reglas automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Análisis sin arquitectura técnica prematura. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen propuesta, valoración, decisión, aplicación y conservación. |
| 8 | la granularidad resulta coherente; | Conforme | 29 nodos; sin nodo por condición, atributo o mínimo. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation exacta de diagrama, particiones y nodos coincide en XMI. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | 29 pasos con Documentation junto al propio elemento. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Siete decisiones de autorización, suficiencia, admisibilidad, equivalencia, confirmación, revalidación y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-048 §§2/5 y RF-ACT/RN-ACT/NOR/CFG justifican controles. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Catorce guardas sí/no semánticas y coincidentes en XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Referencias N01/N29 sólo auxiliares fuera de nombres y Documentation. |
| 15 | las alternativas relevantes están representadas; | Conforme | Equivalencia, adaptación, no confirmación, impedimentos y límites representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Dos Merge reúnen alternativas nuevo/equivalente y cuatro impedimentos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork o Join; no concurrencia definida. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge no sincroniza concurrencia; Fin ordinario compartido. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Revalidación funcional sin bloqueo, transacción o algoritmo concurrente impuestos. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor solicita, precisa y decide; Sistema valora, revalida y conserva. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones no imponen clases, componentes o servicios. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Actor Gestor se reutiliza en guía CU; partición DA no lo duplica. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Normativa y Configuracion no son Actores; sin órganos o servicios inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Impedimentos previos a aplicar y conservación parcial/fallida/indeterminada diferenciados. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | No confirmación voluntaria deja propuesta sin aplicar y sigue salida propia, distinta de fallo; no se añade cancelación de cambios ya aplicados. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción específica; cuatro comunicaciones alcanzan Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Cuatro resultados corresponden a decisión, admisibilidad y alcance real. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Propuesta o confirmación no acreditan adaptación aplicada o conservación completa. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Condiciones efectivas distinguidas de propuesta y tentativa de adaptación. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de trazabilidad o comunicación no borra condiciones válidas o presume rollback. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin diseño de almacenamiento, atributo técnico, bloqueo o rollback. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM suficientes; PRC-002 contextual y DS evaluado sin número reservado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 29 pasos y 35 conexiones con extremos por referencia/nombre y Documentation junto a nodo. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Bloques de fuentes, propuesta, decisión/revalidación, aplicación y salidas; conexiones cuando existen extremos. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen permite seguir ramas; puentes y XMI distinguen cruces de conexiones. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI confirma nodos, tipos, pertenencias, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Revisión visual realizada además del XMI. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y diagrama material representan mismo comportamiento sin corrección pendiente. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen y fav(1).xmi de entrega 2026-10-13 identificados en §4.1. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara confirmación humana, revalidación y alcance aplicado frente a propuesta. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-047 y ruta 02-gestion-academica conservan identificación estable. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con cierre formal y estado. |


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados. Los contrastes con imágenes/XMI anteriores corresponden a los textos de la versión entonces revisada. Pendiente trasladar los nuevos nombres y Documentation a los elementos ya materializados y contrastar su correspondencia textual; para elementos aún no construidos, utilizar esta versión. No se modifican estructuras o conexiones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
