# DA-050 — Cambiar el Centro principal de un Acta

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-050 — Cambiar el Centro principal de un Acta.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-050 — Cambiar el Centro principal de un Acta |
| **Identificador** | DA-050 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-13 |
| **Última revisión** | 2026-10-13 |
| **Descripción** | Representa el cambio de Centro principal de un Acta, diferenciando referencia válida, propuesta conjunta admisible, equivalencia, confirmación, revalidación y conservación del principal único e histórico, sin borrar otras funciones de los Centros. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-048 · CU-049 · CU-050 · CU-051 · DA-050 |
| **Dependencias** | RF-ACT-005 · RF-CEN-002/003 · RN-ACT-005/007 · RN-CEN-002/003 · RN-CEN-001/004/006 como fronteras · RN-SEG-001 · RN-AUD-001/002/003 · DOM-003 §§7.3–7.6 y §§7.2/7.7/7.8 como fronteras |
| **Palabras clave** | Acta, Centro principal, ActaCentro, principal único, Tipo, sustitución, confirmación, histórico |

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

Nivel funcional o conceptual derivado de [CU-051](../../../05-casos-uso/CU-05-actas/CU-051-Cambiar-el-Centro-principal-de-un-Acta.md).

**Documentation exacta del diagrama:**

> Representa el cambio de Centro principal de un Acta, diferenciando referencia válida, propuesta conjunta admisible, equivalencia, confirmación, revalidación y conservación del principal único e histórico, sin borrar otras funciones de los Centros.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa propuesta conjunta de cambio de Centro principal y confirma o no confirma esa propuesta bajo responsabilidad de gestión y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa identificación, recuperación del conjunto y principal, valoración y presentación de propuesta, revalidación, sustitución sustentada y conservación de principal único e histórico sin alterar automáticamente otras funciones.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una actuación para cambiar el Centro principal de un Acta bajo contexto de gestión verificable. | N02 — Solicitar cambio de Centro principal |
| N02 | Gestor · Action | Solicitar cambio de Centro principal | Solicita un cambio organizativo del Centro principal de un Acta existente sin crear identidades, modificar adscripción o editar libremente todas sus participaciones. | N03 — Identificar Acta y contexto de acceso |
| N03 | Sistema · Action | Identificar Acta y contexto de acceso | Identifica Acta y contexto de acceso necesarios para comprobar autorización específica, sin inferirla de la mera identidad del Gestor. | N04 — ¿Está autorizado el cambio de Centro principal? |
| N04 | Sistema · Decision Node | ¿Está autorizado el cambio de Centro principal? | Distingue autorización específica para el cambio solicitado de ausencia o indeterminación de autorización, sin conceder permiso universal de gestión. | [sí] N05 — Recuperar participaciones y principal establecido; [no] N26 — Reunir impedimentos de cambio principal |
| N05 | Sistema · Action | Recuperar participaciones y principal establecido | Recupera conjunto de participaciones y principal efectivo establecido, antecedentes y restricciones pertinentes, sin inferir principalidad de dirección, Plantilla o adscripción empresarial. | N06 — ¿Es suficiente la referencia de principalidad? |
| N06 | Sistema · Decision Node | ¿Es suficiente la referencia de principalidad? | Comprueba contexto esencial interpretable con un principal establecido único; ausencia, multiplicidad o indeterminación impide esta sustitución sin reparación automática. | [sí] N07 — Precisar propuesta conjunta de cambio principal; [no] N26 — Reunir impedimentos de cambio principal |
| N07 | Gestor · Action | Precisar propuesta conjunta de cambio principal | Precisa Centro sustituto, transición de principalidad, participaciones afectadas, fundamento y alcance pertinentes, sin retirar principal sin sustituto o borrar otras funciones. | N08 — Valorar propuesta y conjunto de participaciones |
| N08 | Sistema · Action | Valorar propuesta y conjunto de participaciones | Valora referencia y propuesta conjunta, función principal mediante clasificación admisible, restricciones y principal resultante único, sin fusión de funciones por coincidencia de pareja. | N09 — ¿Es admisible la propuesta conjunta de principalidad? |
| N09 | Sistema · Decision Node | ¿Es admisible la propuesta conjunta de principalidad? | Comprueba cambio organizativo permitido y sustentado en todo su alcance, con un principal resultante y otras funciones independientes preservadas, sin aceptar parte aislada de propuesta insuficiente. | [sí] N10 — ¿Ya está conservada la situación principal equivalente?; [no] N26 — Reunir impedimentos de cambio principal |
| N10 | Sistema · Decision Node | ¿Ya está conservada la situación principal equivalente? | Comprueba mismo Acta y principal, función, fundamento, alcance y contexto completos; coincidencia de Centro o etiqueta no acredita equivalencia ni autoriza otra edición libre. | [sí] N11 — Conservar trazabilidad de principal equivalente; [no] N12 — Presentar propuesta concreta de cambio principal |
| N11 | Sistema · Action | Conservar trazabilidad de principal equivalente | Conserva trazabilidad de la solicitud y alcance anterior completo verificado sin otro principal o sustitución ficticia. | N20 — Reunir situación principal conservada |
| N12 | Sistema · Action | Presentar propuesta concreta de cambio principal | Presenta principal anterior y propuesto, transición conjunta, fundamento y efectos conocidos para confirmar ese cambio concreto, sin aplicarlo todavía. | N13 — Confirmar o no confirmar cambio principal propuesto |
| N13 | Gestor · Action | Confirmar o no confirmar cambio principal propuesto | Expresa confirmación o no confirmación de la propuesta concreta presentada sin sustituir autorización o admisibilidad ni aplicar por esa respuesta la sustitución. | N14 — ¿Se confirma el cambio principal propuesto? |
| N14 | Gestor · Decision Node | ¿Se confirma el cambio principal propuesto? | Distingue confirmación explícita de esa propuesta de no confirmación dentro de la actuación actual, sin espera indefinida o aprobación de otro Actor. | [sí] N15 — Revalidar conjunto y propuesta de cambio principal; [no] N24 — Conservar no confirmación de cambio principal |
| N15 | Sistema · Action | Revalidar conjunto y propuesta de cambio principal | Después de confirmar y antes de aplicar, comprueba Acta, conjunto y principal de referencia, participaciones afectadas, propuesta, autorización y condiciones actuales sin sobrescribir cambios intervenidos. | N16 — ¿Sigue siendo admisible la sustitución confirmada? |
| N16 | Sistema · Decision Node | ¿Sigue siendo admisible la sustitución confirmada? | Comprueba continuidad de referencia y propuesta conjunta confirmada; cambio relevante o indeterminación esencial impide aplicar esa sustitución. | [sí] N17 — Efectuar sustitución principal sustentada; [no] N26 — Reunir impedimentos de cambio principal |
| N17 | Sistema · Action | Efectuar sustitución principal sustentada | Efectúa cese de principalidad efectiva anterior y designación de la nueva como resultado conjunto sustentado, sin afirmar válidos cero o dos principales ni eliminar otras funciones automáticamente. | N18 — Conservar principalidad resultante y fundamento |
| N18 | Sistema · Action | Conservar principalidad resultante y fundamento | Conserva función principal resultante mediante participación contextual y clasificación pertinentes, fundamento y alcance, sin presentar propuesta como conservación completa. | N19 — Conservar antecedente e histórico de principalidad |
| N19 | Sistema · Action | Conservar antecedente e histórico de principalidad | Conserva significado del principal anterior y transición independientes de Auditoria, sin borrar antecedente, reetiquetar pasado o contarlo como segundo principal vigente. | N20 — Reunir situación principal conservada |
| N20 | Sistema · Merge Node | Reunir situación principal conservada | Reúne situación cambiada o equivalente como alternativas sin concurrencia, antes de comprobar conservación exigible del conjunto. | N21 — ¿Se ha conservado el alcance principal exigible? |
| N21 | Sistema · Decision Node | ¿Se ha conservado el alcance principal exigible? | Comprueba principal resultante único conocido, función, fundamento, alcance e histórico o trazabilidad exigibles, diferenciando completitud de parcialidad, fallo o indeterminación. | [sí] N22 — Comunicar principalidad y alcance conservados; [no] N23 — Comunicar límites de conservación de principalidad |
| N22 | Sistema · Action | Comunicar principalidad y alcance conservados | Comunica principal cambiado o situación equivalente y alcance realmente conservados, sin afirmar cambios de adscripción, otras funciones o hechos académicos. | N29 — Fin |
| N23 | Sistema · Action | Comunicar límites de conservación de principalidad | Comunica alcance conocido y límites esenciales sin declarar sustitución completa, principalidad válida no comprobada, ausencia absoluta de cambios o rollback automático. | N29 — Fin |
| N24 | Sistema · Action | Conservar no confirmación de cambio principal | Conserva respuesta y trazabilidad permitidas de no confirmación sin ejecutar esa propuesta, borrar principal anterior o tratar rechazo como reversión de cambio aplicado. | N25 — Comunicar cambio principal no confirmado |
| N25 | Sistema · Action | Comunicar cambio principal no confirmado | Comunica que la propuesta no fue confirmada y no se ejecuta en esta actuación, sin confundir respuesta con impedimento o fallo de conservación. | N29 — Fin |
| N26 | Sistema · Merge Node | Reunir impedimentos de cambio principal | Reúne falta de autorización, referencia insuficiente, propuesta inadmisible o pérdida de admisibilidad tras confirmación como alternativas previas a la sustitución. | N27 — Conservar motivo de cambio principal impedido |
| N27 | Sistema · Action | Conservar motivo de cambio principal impedido | Conserva motivo y trazabilidad permitidos sin ejecutar sustitución solicitada, reparar automáticamente conjunto desconocido o revelar información no autorizada. | N28 — Comunicar cambio de Centro principal impedido |
| N28 | Sistema · Action | Comunicar cambio de Centro principal impedido | Comunica impedimento y límites permitidos de esta actuación sin atribuir sustitución no comprobada o modificación de otras participaciones. | N29 — Fin |
| N29 | Sistema · Activity Final Node | Fin | Finaliza con principalidad y alcance conservados, límites de conservación, propuesta no confirmada o cambio impedido sin extender resultado a otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Siete decisiones: autorización, suficiencia de referencia única, admisibilidad conjunta, equivalencia, confirmación, continuidad de admisibilidad y conservación exigible. Confirmación y decisión de confirmar pertenecen a Gestor; revalidación y sustitución a Sistema. Valorar principal anterior/propuesto y conjunto antes de aplicar; no afirmar como válido resultado parcial con cero o dos principales.

Dos Merge: cambiado/equivalente en paso 20; cuatro impedimentos de 4/6/9/16 en paso 26. No confirmación sigue 24/25, distinta de fallo o impedimento. Cuatro comunicaciones de 22/23/25/28 alcanzan Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle o espera futura. Antecedente histórico no es segundo principal vigente.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-13:** CU-051, DA-050 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. No se declara cubierta gestión completa de Acta/Centro, reparación global de principalidad o edición libre de todas las participaciones. DS evaluado sin nuevo identificador; futura vista CU pendiente. Fuente en 02-gestion-academica; guía por tipo.


### 4.1. Cierre del contraste material

**Contraste material cerrado 2026-10-13:** imagen DA-050 — Cambiar el Centro principal de un Acta.jpg y fav(6).xmi de esta entrega. Ambos archivos se han leído correctamente. Comprobados 29 nodos, dos particiones, 35 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas coinciden con fuente y guía. Sin referencias repetidas a elementos representados ni nombres añadidos a los Control Flows. Sin diferencias pendientes.

Gestor contiene Inicio, Solicitar cambio de Centro principal, Precisar propuesta conjunta de cambio principal, Confirmar o no confirmar cambio principal propuesto y ¿Se confirma el cambio principal propuesto? La Action y Decision Node de pasos 13/14 están dentro de Gestor tanto gráficamente como por pertenencia real en XMI. Sistema contiene todos los demás nodos; Presentar propuesta concreta de cambio principal (12), Revalidar conjunto y propuesta de cambio principal (15), su decisión (16) y Efectuar sustitución principal sustentada (17) permanecen en Sistema.

Confirmación positiva lleva a revalidación antes de sustituir; no confirmación sigue 24/25 sin ejecutar propuesta. Equivalencia completa desde 11 y situación cambiada desde 19 convergen en Merge 20. Cuatro impedimentos desde 4/6/9/16 convergen en Merge 26. Cuatro comunicaciones de 22/23/25/28 llegan al Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle o espera futura.

Imagen legible con nombres completos, guardas visibles y cruces diferenciados de convergencias UML. Recorrido de no confirmación diferenciado de revalidación e impedimento; no ajustes gráficos o estructurales necesarios. Comprobación de referencia única y propuesta conjunta precede a confirmación/aplicación; conservación final distingue alcance completo de límites. No se altera contenido funcional, principalidad única e histórico o separación de otras funciones y adscripciones.

Fuente, CU y guía mantienen 0.1 En elaboración. Pendientes revisión formal/global, fase En revisión y primera consolidación. Guía CU con materialización/contraste en futura vista temática pendiente independiente. DS reevaluado sin nuevo identificador: no se introduce colaboración temporal adicional confirmada respecto del recorrido documentado. El sufijo fav(6).xmi no constituye por sí solo error de nomenclatura. No quedan cambios pendientes en Visual Paradigm para este DA.


**Cierre formal 2026-10-13:** fase En revisión completada; 1.0 Consolidado. Los estados de registros anteriores reflejan etapas previas y quedan sustituidos por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-13 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión guardada antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces, rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental y material diferenciadas.

RF-ACT-005/RN-ACT-007 respalda concreción organizativa permitida, sin eludir obligaciones superiores. RF-CEN-002/003, RN-ACT-005/RN-CEN-002/003 y DOM-003 §§7.3–7.6 sustenta participación contextual y principal único mediante ActaCentro/Tipo, sin referencia adicional Acta–Centro. Las fuentes no detallan un procedimiento completo de sustitución: propuesta conjunta, confirmación, revalidación y conservación constituyen concreción de CU-051, no permiso universal deducido de cardinalidad o modificación de Plantilla.

Acta existente y referencia con principal establecido único e interpretable; Centro sustituto existente. Principal ausente, múltiple o indeterminable impide este cambio afirmativo sin elección arbitraria, creación de otro primero o reparación automática. Propuesta conjunta precisa principal anterior/propuesto, participaciones afectadas, transición, fundamento y alcance. Cese anterior y nueva designación forman un resultado coherente con un principal efectivo; no aplicar parte aceptable aislada de propuesta insuficiente ni presentar cero/dos principales como resultado válido.

Antecedente conserva significado de principal anterior sin contarlo como segundo principal vigente o reetiquetar pasado. Distinción funcional de contexto efectivo y antecedente no impone clases, atributos o técnica de versionado. No programación futura o rectificación retroactiva como edición libre. Nueva designación puede conservar participación contextual mínima aunque Centro no participe previamente, sin include obligatorio de CU-049. Si ya tiene otra función, no fusionar por pareja Acta/Centro ni convertirla automáticamente en principal. Cese de principalidad no elimina otras funciones del Centro anterior ni asigna otra por defecto. DOM-003 §7.5 conserva funciones diferenciadas; autorización de cambio principal no concede edición general de participaciones.

Gestor canónico según CU-000 §9.5 bis bajo autorización específica RN-SEG-001; Acta, Centro y Empresa sujetos/contexto. No Actor nuevo, PRC específico o aprobador adicional inventados. Restricciones reales se comprueban sin reapertura automática o prohibición absoluta de toda evolución posterior. Centro externo o sin Empresa no se excluye por esa sola condición; no igualdad empresarial universal, propiedad jurídica, disponibilidad física o documento obligatorio inventados. Información esencial desconocida no acredita admisibilidad.

Principalidad siempre clasificada mediante apartado semántico de función Centro en Acta y hoja admisible de Tipo, separados de adscripción o lugar. Apartados generales/hojas seleccionables diferenciados y compatibles futuras ampliables sin código por hoja; etiqueta nueva no implementa regla, permiso o capacidad normativa. No clase asociativa por función. Tipo posterior no reinterpreta principalidad histórica.

Equivalencia completa considera Acta/principal, participación, función, fundamento, alcance y contexto; identidad o etiqueta sola no basta. Reiteración completa conserva trazabilidad sin otro principal o sustitución ficticia. Otra edición del mismo Centro no se incorpora como rectificación encubierta o mantenimiento libre. Propuesta concreta presentada se confirma por Gestor; no confirmación sigue recorrido propio y no ejecuta esa propuesta. Confirmar no aplica todavía ni elude autorización. Después de confirmar, Sistema revalida Acta, conjunto/principal de referencia, participaciones, propuesta, autorización y condiciones antes de sustituir. Cambio relevante o indeterminación impide aplicación de lo confirmado sin sobrescritura silenciosa. Sin bucle, espera futura, transacción o bloqueo técnico impuestos.

RN-AUD-001/002/003 conserva transición, principal resultante, antecedente, fundamento y alcance independientes de Auditoria y de cambios de Tipo, Centro, Empresa, Configuracion o Plantilla. Fechas pertinentes mantienen naturaleza/precisión conocidas sin fecha ficticia o timestamp universal. Propuesta, confirmación, aplicación y conservación diferenciadas. Comprobar principal resultante único conocido y conservación exigible; parcialidad, fallo o indeterminación no acredita cambio completo. Comunicar límite no satisface obligación esencial ni valida principalidad indeterminada. No ausencia absoluta de cambios, rollback o reparación automática presumidos ante fallo; conservar información válida conocida.

Cambio no modifica automáticamente adscripción, Empresa responsable del Acta, otras funciones/participaciones, condiciones, planificación, recursos o hechos académicos anteriores. Identificar efectos conocidos sin afirmar ejecución de otras actuaciones. Principal no acredita uso físico o habilitación universal de lugar; Plantilla sólo aporta previsión inicial y cambios posteriores no sustituyen principal de Actas creadas. CU-009 determinación inicial, CU-049 participación genérica, CU-050 adscripción y CU-048 condiciones conservan fronteras; no include/extend por compartir contexto. Gestión general, reparación global, retirada sin sustituto, edición de todas las funciones, lugares, actividades, cierre/reapertura o economía/comunicaciones automáticas fuera de alcance.

DA-050 justificado por referencia/conjunto, propuesta conjunta, equivalencia, confirmación y revalidación, sustitución e histórico y resultados distintos. Guía con 29 pasos, Documentation junto a elemento y 35 conexiones al existir ambos extremos, por nombre/referencia auxiliar; códigos fuera de nombres/descripciones UML. Gestor contiene Inicio, solicitud, precisión y confirmación/decisión; Sistema las otras responsabilidades. Sin Fork/Join, bucle o espera. Criterio DA 25 conforme por no confirmación voluntaria diferenciada de fallo/impedimento, sin cancelación de sustitución aplicada.

DS reevaluado tras materialización conforme a DS-000 §§5/6.1: transición conjunta y orden confirmar–revalidar–sustituir significativos y explícitos en DA, sin colaboración temporal adicional suficientemente definida para otro diagrama ahora. Ausencia de sistema externo no lo excluye; reevaluar ante responsabilidades con mensajes relevantes o interacción directa. Sin identificador reservado. Guía CU revisada documentalmente con Actor/Use Case/Association coincidentes, sin acreditar materialización en futura vista temática.

Rutas verificadas: CU en CU-05-actas, DA en 02-gestion-academica y guías por tipo. Índices coordinados, 50 DA en ocho grupos y 19 en gestión académica; no carpeta nueva, renumeración o cambio de paquetes UML. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. No se modifica esos estados ni se inicia clases, datos o implementación. Sin pendiente esencial del cambio delimitado.

Contraste material cerrado 2026-10-13 mediante imagen DA-050 — Cambiar el Centro principal de un Acta.jpg y fav(6).xmi: 29 nodos, dos particiones, 35 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Confirmación/decisión (13/14) realmente contenidas en Gestor; presentación (12), revalidación (15/16) y sustitución (17) en Sistema. Merge 20 recibe 11/19; Merge 26 impedimentos de 4/6/9/16. No confirmación sigue 24/25; cuatro comunicaciones de 22/23/25/28 llegan al Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible y XMI sin diferencias; sin cambios pendientes en Visual Paradigm.

Este cierre sustituye los estados y pendientes anteriores de esta unidad; se conservan registros materiales como antecedentes. Nombres, Documentation, particiones y conexiones permanecen; actualización documental sin reconstrucción del diagrama.

Evaluados **43 criterios: 40 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Referencia única, propuesta conjunta, confirmación y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-051 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-051 §7 identifica RF/RN/DOM y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes actuales contrastadas; no se incorpora comportamiento histórico automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel de análisis coherente, sin estructura técnica de histórico o sustitución impuesta. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen precisar, valorar, confirmar, revalidar, sustituir y conservar. |
| 8 | la granularidad resulta coherente; | Conforme | 29 nodos; transición conjunta sin duplicar recorrido por Centro o función. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de diagrama, particiones y nodos coincide en fav(6).xmi. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incorpora Documentation exacta junto al elemento en cada paso. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Siete decisiones: autorización, referencia suficiente, admisibilidad conjunta, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-051 §2 concreta controles dentro de RF-ACT-005 y restricciones RF-CEN-002/003. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Catorce guardas sí/no semánticas y coincidentes en XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation legibles sin referencias N01/N29. |
| 15 | las alternativas relevantes están representadas; | Conforme | Cambio/equivalencia, no confirmación, impedimento y conservación limitada representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Merge 20 reúne cambiado/equivalente; Merge 26 cuatro impedimentos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join; no concurrencia definida que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge diferenciados de sincronización y Fin ordinario compartido. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia, bloqueo o transacción técnica anticipados. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Confirmación y decisión en Gestor; presentación, revalidación y sustitución en Sistema. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones conceptuales no imponen clases, servicios o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía reutiliza Gestor; partición DA no duplica Actor por objetivo. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Acta/Centro/Empresa sujetos; sin Actores o aprobador adicional inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Referencia desconocida, propuesta inadmisible y pérdida de sustento impiden cambio; conservación limitada diferenciada. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | No confirmación voluntaria 24/25 diferenciada de fallo o impedimento, sin reversión de sustitución aplicada. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No interrupción definida; cuatro comunicaciones llegan a Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Cuatro resultados derivan de recorrido y conservación realmente comprobada. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud, propuesta y confirmación no acreditan sustitución completa. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Principal de referencia, propuesta, aplicación y antecedente históricos diferenciados. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de conservación/comunicación no borra histórico ni demuestra ausencia absoluta de cambios. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin rollback, versionado técnico, clase física o transacción impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM trazables; sin PRC inventado y DS evaluado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 29 pasos y 35 conexiones; Documentation exacta y extremos por nombre/referencia auxiliar. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía secuencial por referencia/propuesta, confirmación, sustitución/conservación y convergencias. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible, nombres completos, guardas visibles y cruces diferenciados de convergencias. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No existen notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(6).xmi verifica estructura, tipos, Documentation, pertenencias, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen complementa XMI; ambos contrastes registrados en §4.1. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente y modelo representan mismo cambio principal conjunto e histórico. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen y fav(6).xmi de entrega 2026-10-13 identificados en §4.1. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara referencia/conjunto, confirmar–revalidar–sustituir y conservación de principal único. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-050 estable en 02-gestion-academica, con nombre e identificador independientes del CU. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA y seguimiento coordinados con Consolidado; 50 DA en ocho grupos. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
