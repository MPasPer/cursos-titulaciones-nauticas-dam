# DA-052 — Actualizar el catálogo base de Tipo

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-052 — Actualizar el catálogo base de Tipo.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-052 — Actualizar el catálogo base de Tipo |
| **Identificador** | DA-052 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-13 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Representa la actualización posterior del catálogo base de Tipo, diferenciando definición y alcance, identidad y duplicidad contextual, coherencia de propuesta, equivalencia, confirmación, revalidación y conservación de catálogo, extensiones e histórico. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-022 · CU-023 · CU-052 · CU-053 · DA-052 |
| **Dependencias** | RF-CFG-005/006/007 · RN-CFG-001/002/009/010/011/012/013/014 · RN-SEG-001 · RN-AUD-001/002/003 · DOM-003 §§12.5.2–12.5.7 |
| **Palabras clave** | Tipo, catálogo base, actualización repetible, identidad funcional, ramas, duplicidad contextual, extensiones, elemento asociado, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Revisión visual y contraste XMI](#41-revisión-visual-y-contraste-xmi)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-053](../../../05-casos-uso/CU-09-tipos-configuracion/CU-053-Actualizar-el-catalogo-base-de-Tipo.md).

**Documentation exacta del diagrama:**

> Representa la actualización posterior del catálogo base de Tipo, diferenciando definición y alcance, identidad y duplicidad contextual, coherencia de propuesta, equivalencia, confirmación, revalidación y conservación de catálogo, extensiones e histórico.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita y precisa alcance y fundamento de una actualización del catálogo base, y confirma o no confirma la propuesta concreta bajo responsabilidad administrativa y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa identificación y recuperación de definición y catálogo, comparación de identidades, valoración conjunta, presentación y revalidación, aplicación sustentada y conservación de resultado, extensiones e histórico.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una actuación administrativa de actualización posterior del catálogo base de Tipo bajo contexto verificable. | N02 — Solicitar actualización del catálogo base de Tipo |
| N02 | Administrador del Sistema · Action | Solicitar actualización del catálogo base de Tipo | Solicita actualizar un catálogo base existente desde una definición reproducible, sin provisión inicial o elección de mecanismo técnico. | N03 — Identificar catálogo, definición y alcance inicial |
| N03 | Sistema · Action | Identificar catálogo, definición y alcance inicial | Identifica instalación, catálogo base existente, definición propuesta y alcance inicial para comprobar acceso específico, sin deducir autorización de la mera identidad administrativa. | N04 — ¿Está autorizada la actualización del catálogo? |
| N04 | Sistema · Decision Node | ¿Está autorizada la actualización del catálogo? | Distingue autorización específica para el alcance real de ausencia o indeterminación, sin permiso universal sobre ramas, elementos asociados o Empresas. | [sí] N05 — Recuperar definición y contexto del catálogo; [no] N28 — Reunir impedimentos de actualización |
| N05 | Sistema · Action | Recuperar definición y contexto del catálogo | Recupera definición reproducible, estado actual, identidades, ramas, políticas, elementos asociados y referencias pertinentes, sin copiar automáticamente taxonomía histórica o inventar contexto. | N06 — ¿Es suficiente el contexto para valorar la actualización? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto para valorar la actualización? | Comprueba catálogo existente y definición identificados e información esencial suficiente para el alcance y sus dependencias, sin declarar completado todo el catálogo documental. | [sí] N07 — Precisar alcance y fundamento de actualización; [no] N28 — Reunir impedimentos de actualización |
| N07 | Administrador del Sistema · Action | Precisar alcance y fundamento de actualización | Precisa alcance de ramas y cambios propuestos desde la definición reproducible y su fundamento, sin convertir solicitud acotada en edición libre de todo Tipo. | N08 — Comparar identidades y diferencias del catálogo |
| N08 | Sistema · Action | Comparar identidades y diferencias del catálogo | Compara identidades funcionales, pertenencia y significado y determina diferencias propuestas; etiquetas iguales en ramas diferentes no se fusionan ni se tratan como duplicados globales. | N09 — ¿Son coherentes las identidades y la duplicidad contextual? |
| N09 | Sistema · Decision Node | ¿Son coherentes las identidades y la duplicidad contextual? | Comprueba referencias estándar interpretables y ausencia de duplicación de la misma opción en su ámbito; coincidencia de etiqueta entre ramas no impide actualización, pero identidad o significado ambiguos sí. | [sí] N10 — Valorar admisibilidad conjunta e impacto de actualización; [no] N28 — Reunir impedimentos de actualización |
| N10 | Sistema · Action | Valorar admisibilidad conjunta e impacto de actualización | Valora políticas, protección, dependencias, elementos asociados, extensiones y particularizaciones pertinentes e histórico del conjunto, sin borrar por omisión o admitir sólo componentes aislados por defecto. | N11 — ¿Es admisible el conjunto de actualización? |
| N11 | Sistema · Decision Node | ¿Es admisible el conjunto de actualización? | Comprueba sustento conjunto y alcance autorizado preservando identidades, extensiones válidas y referencias históricas; información esencial desconocida o componente incompatible impide aplicar la propuesta. | [sí] N12 — ¿Ya está conservado el resultado equivalente completo?; [no] N28 — Reunir impedimentos de actualización |
| N12 | Sistema · Decision Node | ¿Ya está conservado el resultado equivalente completo? | Comprueba resultado actual completo por identidad, significado, estructura, propiedades y alcance pertinentes; igual etiqueta, cantidad o declaración previa de éxito no basta. | [sí] N13 — Conservar trazabilidad de actualización equivalente; [no] N14 — Presentar propuesta y efectos de actualización |
| N13 | Sistema · Action | Conservar trazabilidad de actualización equivalente | Conserva solicitud y resultado equivalente completo verificado sin recrear nodos estándar, fusionar etiquetas entre ramas o producir un cambio ficticio. | N22 — Reunir catálogo actualizado o equivalente |
| N14 | Sistema · Action | Presentar propuesta y efectos de actualización | Presenta definición, propuesta concreta, diferencias, alcance y efectos conocidos en nodos, elementos asociados y extensiones pertinentes para confirmar ese conjunto sin aplicarlo todavía. | N15 — Confirmar o no confirmar actualización propuesta |
| N15 | Administrador del Sistema · Action | Confirmar o no confirmar actualización propuesta | Expresa confirmación o no confirmación de la propuesta y su alcance concretos sin aplicar por esa respuesta ni eludir política, protección o autorización. | N16 — ¿Se confirma la actualización propuesta? |
| N16 | Administrador del Sistema · Decision Node | ¿Se confirma la actualización propuesta? | Distingue confirmación explícita de esa propuesta de no confirmación dentro de la actuación actual, sin aprobador externo o espera indefinida. | [sí] N17 — Revalidar definición, referencia y condiciones de actualización; [no] N26 — Conservar no confirmación de actualización |
| N17 | Sistema · Action | Revalidar definición, referencia y condiciones de actualización | Después de confirmar y antes de aplicar, comprueba definición, catálogo, identidades, políticas, dependencias, usos, extensiones, particularizaciones pertinentes y autorización actuales. | N18 — ¿Sigue siendo admisible la actualización confirmada? |
| N18 | Sistema · Decision Node | ¿Sigue siendo admisible la actualización confirmada? | Comprueba continuidad de propuesta, referencia y alcance confirmado; cambio relevante o indeterminación esencial impide aplicar sin ampliar alcance o sobrescribir cambios intervenidos. | [sí] N19 — Aplicar actualización permitida y sustentada; [no] N28 — Reunir impedimentos de actualización |
| N19 | Sistema · Action | Aplicar actualización permitida y sustentada | Aplica únicamente el conjunto confirmado y todavía admisible, incorporando o ajustando nodos estándar permitidos sin duplicar referencias ni atribuir atomicidad técnica universal. | N20 — Conservar resultado y fundamento de actualización |
| N20 | Sistema · Action | Conservar resultado y fundamento de actualización | Conserva catálogo resultante, identidades, diferencias, definición, fundamento y alcance pertinentes, distinguiendo propuesta y aplicación de resultado completo comprobado. | N21 — Preservar extensiones e interpretación histórica |
| N21 | Sistema · Action | Preservar extensiones e interpretación histórica | Preserva extensiones legítimas y referencias o valores históricos exigibles independientemente de Auditoria, sin reutilizar identidades, reetiquetar hechos o borrar por ausencia en la definición estándar. | N22 — Reunir catálogo actualizado o equivalente |
| N22 | Sistema · Merge Node | Reunir catálogo actualizado o equivalente | Reúne resultado actualizado o equivalente como alternativas sin concurrencia antes de comprobar conservación exigible del alcance. | N23 — ¿Se ha conservado el alcance de actualización exigible? |
| N23 | Sistema · Decision Node | ¿Se ha conservado el alcance de actualización exigible? | Comprueba resultado, identidad, fundamento, extensiones e histórico o trazabilidad exigibles, diferenciando completitud de parcialidad, fallo o indeterminación esenciales. | [sí] N24 — Comunicar catálogo y alcance conservados; [no] N25 — Comunicar límites de conservación de actualización |
| N24 | Sistema · Action | Comunicar catálogo y alcance conservados | Comunica actualización o equivalencia y alcance realmente conservados, sin permiso universal, duplicación estándar o modificación automática de hechos anteriores. | N31 — Fin |
| N25 | Sistema · Action | Comunicar límites de conservación de actualización | Comunica alcance conocido y límites esenciales sin afirmar actualización completa, ausencia absoluta de cambios, rollback o reparación automática. | N31 — Fin |
| N26 | Sistema · Action | Conservar no confirmación de actualización | Conserva respuesta y trazabilidad permitidas de no confirmación sin ejecutar la propuesta ni tratarla como reversión de cambios ya aplicados. | N27 — Comunicar actualización no confirmada |
| N27 | Sistema · Action | Comunicar actualización no confirmada | Comunica que la propuesta no fue confirmada y no se ejecuta en esta actuación, sin confundir respuesta con impedimento o fallo de conservación. | N31 — Fin |
| N28 | Sistema · Merge Node | Reunir impedimentos de actualización | Reúne falta de autorización, contexto insuficiente, identidad o duplicidad contextual incoherentes, conjunto inadmisible o pérdida de sustento tras confirmar como alternativas previas a aplicación. | N29 — Conservar motivo de actualización impedida |
| N29 | Sistema · Action | Conservar motivo de actualización impedida | Conserva motivo y trazabilidad permitidos sin aplicar la propuesta, inventar contexto o fusionar, recodificar y reparar automáticamente nodos. | N30 — Comunicar actualización impedida |
| N30 | Sistema · Action | Comunicar actualización impedida | Comunica impedimento y límites permitidos sin afirmar catálogo actualizado o provisión inicial realizada. | N31 — Fin |
| N31 | Sistema · Activity Final Node | Fin | Finaliza con catálogo y alcance conservados, límites de conservación, propuesta no confirmada o actualización impedida sin extender resultado a otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Ocho decisiones: autorización, suficiencia, identidad/duplicidad contextual, admisibilidad conjunta, equivalencia completa, confirmación, continuidad de admisibilidad y conservación exigible. Comparación de identidades y valoración conjunta se distinguen. Etiqueta igual entre ramas no constituye duplicado; dos opciones que duplican la misma opción en su ámbito no se admiten. No correspondencias automáticas por nombre o ruta.

Administrador del Sistema contiene Inicio, solicitud, precisión de alcance y confirmación con decisión de confirmar en pasos 15/16. Sistema contiene los demás nodos: presentación en 14, revalidación en 17/18 y aplicación en 19. Dos Merge: actualizado/equivalente en 22, desde 13/21; impedimentos en 28 desde guardas no de 4/6/9/11/18. No confirmación sigue 26/27; cuatro comunicaciones 24/25/27/30 alcanzan Fin 31.

Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle por nodo o espera futura. Propuesta conjunta funcional sin algoritmo técnico, atomicidad física o importación impuestos. Extensiones legítimas e interpretación histórica conservadas; parcialidad no equivale a resultado completo.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-13:** CU-053, DA-052 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Catálogo documental completo y provisión inicial conservan sus pendientes independientes.


### 4.1. Revisión visual y contraste XMI

**Contraste material cerrado 2026-10-13:** imagen DA-052 — Actualizar el catálogo base de Tipo.jpg y fav(9).xmi de esta entrega. Confirmados 31 nodos, dos particiones, 38 Control Flows, ocho Decision Nodes, dos Merge Nodes y dieciséis guardas. Nombres, tipos, Documentation exacta de diagrama, particiones y nodos, pertenencias, extremos y guardas coinciden con fuente y guía; sin diferencias pendientes. Flujos sin nombre, guardas sí/no y sin elementos estructurales adicionales o duplicados.

Administrador del Sistema contiene Inicio, solicitud, precisión de alcance y confirmación/decisión en pasos 1/2/7/15/16, tanto visualmente como por pertenencia real en XMI. Sistema contiene los demás nodos: presentación 14, revalidación 17/18 y aplicación 19. Comparación de identidad/duplicidad contextual en 8/9 separada de admisibilidad conjunta en 10/11. Merge 22 recibe equivalente/modificado desde 13/21; Merge 28 reúne impedimentos desde 4/6/9/11/18. No confirmación sigue 26/27.

Las cuatro comunicaciones terminales de pasos 24/25/27/30 llegan al mismo Fin 31 mediante Control Flows sin nombre ni guarda. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle o espera. Imagen legible, nombres completos y guardas visibles, con cruces diferenciados de convergencias y recorridos identificables. No se requieren ajustes gráficos o estructurales.

Documentation mantiene etiquetas iguales admisibles entre ramas distintas, sin fusión o duplicidad global; se distingue duplicación de la misma opción dentro de su ámbito. Conserva identidad funcional, actualización repetible, políticas/elementos asociados, extensiones válidas e interpretación histórica. Propuesta, confirmación, aplicación y conservación diferenciadas; parcialidad no acredita completitud y no se impone mecanismo técnico de actualización.

CU, fuente DA y guía DA permanecen 0.1 En elaboración. Pendientes revisión formal/global, fase En revisión persistida y primera consolidación. Guía CU con materialización/contraste en futura vista temática pendiente independiente. DS reevaluado sin nueva colaboración temporal que justifique otro identificador; ausencia de sistema externo no constituye el motivo único. No quedan cambios pendientes en Visual Paradigm para este DA. XMI e imagen se conservan como evidencias aportadas, sin modificación.


**Cierre formal 2026-10-13:** fase En revisión completada; 1.0 Consolidado. Registros anteriores reflejan etapas previas sustituidas por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-13 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión guardada antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces y rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales evaluados individualmente con evidencia; comprobación documental diferenciada de materialización futura de CU.

RF-CFG-007 y RN-CFG-011/012 sustenta actualización posterior repetible del catálogo base desde definición reproducible. Su resultado conserva identidad de nodos referenciados, extensiones admitidas e interpretación histórica. El procedimiento administrativo, presentación de propuesta, confirmación y revalidación se concreta en CU-053; no se atribuye al RF un recorrido ya detallado. Provisión inicial y definición documental completa P2 quedan fuera; definición suficiente para el alcance solicitado y dependencias es control del recorrido, sin inventar contenido faltante o copiar taxonomía histórica. Las fuentes permiten incorporar estándares o ajustar elementos sólo dentro de protección y administración aplicables; no edición libre de todo Tipo.

Administrador del Sistema canónico bajo autorización específica RN-SEG-001 para alcance real, con responsabilidad expresa de este CU según CU-000 §9.5 bis. Catálogo, definición, instalación, Tipo, Configuracion y elementos asociados son contexto/sujetos; no Actores, PRC o aprobadores adicionales inventados. CU-022 mantiene actuación individual sobre nodo y excluye actualización masiva; CU-023 cambia asignación; CU-052 particulariza perfil. No include/extend por compartir referencias ni ejecución automática de esos objetivos.

Tipo único y jerárquico autorreferenciado sin Grupo/Subgrupo activos. DOM-003 §§12.5.2–12.5.6 diferencia codigo funcional de clave técnica, profundidad, orden y ruta. No parsing o formato definitivo de codigo impuestos. Comparación por identidad y significado sustentados, sin correspondencia automática por etiqueta o ruta. Identidad ambigua, significado contradictorio o duplicación de la misma referencia estándar impide propuesta coherente; no fusión, recodificación o reparación automática. Repetición verifica resultado actual completo y conserva trazabilidad sin recrear estándares. Coincidencia parcial, cantidad o declaración previa de éxito no acredita equivalencia.

Precisión del usuario conservada: «Pendiente» puede aparecer como hoja distinta en Estados de Inscripción, Estados de pago y Estados de Factura. Cada nodo tiene identidad, significado y elementos asociados propios; coincidencia entre ramas no es duplicidad global. Dentro de cada ámbito de selección no habrá dos opciones que dupliquen la misma opción. La selección refiere nodo/contexto, no sólo texto visible. Ejemplos ilustrativos sin declarar creadas esas ramas ni diseñar restricción física por nombre/padre. Las descripciones explican contexto sin códigos auxiliares. NOM-002 exige reutilizar el mismo concepto UML; no obliga a fusionar conceptos distintos por nombre igual.

RF-CFG-005/006, RN-CFG-009/010/013/014 y DOM-003 mantiene política de rama, protección, origen, editabilidad, disponibilidad y validez contextual diferenciados. Agrupadores y hojas admitidas, nodos con descendientes sólo cuando el contrato lo prevea; no profundidad universal o disponibilidad como permiso. Propuesta conjunta valora dependencias, elementos asociados y particularizaciones pertinentes incluso fuera del subconjunto solicitado cuando sean esenciales. Componente esencial incompatible o desconocido impide aplicar el conjunto; no ejecutar sólo partes aceptables por defecto. Extensión legítima no recogida en definición estándar se conserva; omisión no autoriza borrar. No sobrescribir particularizaciones/asignaciones al actualizar base.

Clasificaciones generales, ramas, elementos asociados/campos, agrupadores y opciones con descripciones diferenciadas. Hojas compatibles futuras incorporables por catálogo/reglas declaradas a selecciones sin código por opción; conjunto inicial abierto. Añadir descendientes a hoja utilizada exige valorar selección futura sin reinterpretar pasado. Etiqueta nueva no implementa regla, permiso o capacidad nueva. Catálogo completo P2 y nuevas funcionalidades mantienen sus responsabilidades documentales.

Ante cambios admisibles, presentar definición/referencia, diferencias, efectos y alcance para confirmación administrativa. No confirmación conserva respuesta sin ejecutar, distinta de fallo o reversión. Confirmar no aplica todavía. Antes de aplicar, revalidar definición, catálogo, identidades, política, dependencias, usos/elementos asociados, extensiones/particularizaciones pertinentes, alcance y autorización. Cambio relevante o indeterminación impide aplicar esa propuesta, sin ampliar alcance, sustituirla o sobrescribir cambios intervenidos. Propuesta y dependencias se valoran funcionalmente como conjunto, sin bucle por nodo, espera, bloqueo, atomicidad física o algoritmo técnico impuestos.

RN-CFG-001/002/012/013/014 y RN-AUD-001/002/003 preserva identidad, fundamento, extensiones e histórico funcional independiente de Auditoria y catálogo actual. Referencias/valores suficientes sin copiar o versionar íntegramente por obligación universal. Fechas con naturaleza y precisión pertinente, sin timestamp universal. Propuesta, confirmación, aplicación y conservación distinguidas; verificar resultado realmente conservado. Parcialidad, fallo o indeterminación no acredita actualización completa; informar un límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación automática. No borrar, recalcular, reetiquetar o invalidar hechos históricos; identificar efectos sin ejecutar otras actuaciones.

DA-052 conserva ocho decisiones, dos Merge y cuatro resultados terminales. Guía de 31 pasos con Documentation exacta junto al elemento y 38 conexiones al disponer de extremos, por referencia auxiliar y nombre completo. Códigos fuera de nombres/descripciones UML. Criterio DA 25 conforme por no confirmación voluntaria separada de fallo/impedimento, sin reversión de contenido aplicado. Sin Fork/Join, interrupción o notas UML que evaluar. Revisión visual y XMI cerradas, sin ajustes de modelo.

DS reevaluado según DS-000 §§5/6.1: solicitud, presentación, confirmación y resultado entre Actor y responsabilidad funcional, con comparación, valoración conjunta y conservación ordenadas en DA. No colaboración temporal adicional suficientemente definida ahora; no crear lifelines técnicas para justificar otro diagrama. Ausencia de sistema externo no excluye DS. Reevaluar ante responsabilidades/mensajes o tratamiento parcial que aporte explicación temporal adicional; sin nuevo identificador. Guía CU revisada documentalmente con Actor, Use Case, Association y Documentation coincidentes, sin acreditar su materialización futura.

Rutas comprobadas: CU-09-tipos-configuracion, DA 04-tipos-y-configuracion, guías por tipo. Índices y panel coordinados: 52 DA en ocho grupos, cuatro en tipos/configuración. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. Cierres anteriores y fuentes responsables conservados; sin nueva carpeta, renumeración, agrupamientos, clases, datos o implementación. Fuera provisión inicial, catálogo completo P2, políticas ausentes, edición/asignación de perfiles, permisos o capacidades nuevos y hechos académicos/económicos. Ningún pendiente esencial impide comprender el objetivo delimitado.

Contraste material cerrado con imagen DA-052 — Actualizar el catálogo base de Tipo.jpg y fav(9).xmi: 31 nodos, dos particiones, 38 Control Flows, ocho decisiones, dos Merge y dieciséis guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Confirmación/decisión 15/16 contenidas realmente en Administrador del Sistema; presentación 14, revalidación 17/18 y aplicación 19 en Sistema. Merge 22 recibe 13/21; Merge 28 reúne impedimentos de 4/6/9/11/18. No confirmación sigue 26/27; cuatro comunicaciones 24/25/27/30 llegan al Fin 31. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible y XMI sin diferencias; sin cambios pendientes en Visual Paradigm.

Este cierre sustituye estados y pendientes anteriores de esta unidad; registros materiales permanecen como antecedentes. Nombres, Documentation, particiones y conexiones conservados. Actualización documental sin reconstrucción del diagrama.

Evaluados **43 criterios: 40 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Comparación de identidades, admisibilidad conjunta y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-053 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-053 §7 identifica RF/RN/DOM y marcos aplicables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes actuales contrastadas; ninguna construcción histórica importada automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel de análisis sin mecanismo de persistencia/actualización impuesto. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen solicitar, comparar, valorar, confirmar, revalidar, aplicar y conservar. |
| 8 | la granularidad resulta coherente; | Conforme | 31 nodos; comparación de identidad y valoración conjunta separadas, sin acción por cada nodo Tipo. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de diagrama, particiones y nodos coincide en fav(9).xmi. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incluye Documentation exacta junto a cada elemento al crearlo. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Ocho decisiones: autorización, suficiencia, identidad, admisibilidad, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-053 §2 concreta controles sustentados por RF-CFG-007 y RN-CFG-011/012/013/014. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Dieciséis guardas sí/no corresponden a condiciones y coinciden en XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres/Documentation legibles sin códigos auxiliares de guía. |
| 15 | las alternativas relevantes están representadas; | Conforme | Nuevo/equivalente, no confirmación, impedimento y conservación limitada representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Merge 22 recibe actualizado/equivalente; Merge 28 recibe cinco impedimentos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join: no concurrencia definida que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge como convergencias alternativas, sin sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia, bloqueo o transacción técnica anticipados. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Confirmación/decisión en Administrador; presentación/revalidación/aplicación en Sistema. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones conceptuales no imponen clases, servicios o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Administrador canónico reutilizado; partición no crea Actor administrativo distinto por objetivo. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Catálogo, definición, Tipo, instalación y elemento asociado no se convierten en Actores nuevos. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Identidad/conflicto, contexto insuficiente, conjunto inadmisible y pérdida de sustento impiden; límites diferenciados. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | No confirmación voluntaria 26/27 distinta de fallo o impedimento; no reversión de contenido aplicado. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida: cuatro comunicaciones llegan al Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Resultados derivados de admisibilidad, equivalencia, confirmación y conservación comprobada. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Intento, propuesta y confirmación no acreditan actualización completa. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Referencia actual, diferencias propuestas y resultado aplicado/conservado diferenciados. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de conservación/comunicación no borra lo válido ni reinterpreta histórico. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin atomicidad física, rollback, importación o algoritmos impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM trazables; DS evaluado y sin PRC inventado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 31 pasos con Documentation y 38 conexiones por nombre completo de extremos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Construcción progresiva por contexto, comparación, admisibilidad, confirmación y conservación/convergencias. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible, guardas visibles, cruces diferenciados y cuatro llegadas al Fin. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(9).xmi comprueba tipos, Documentation, pertenencias, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Revisión visual de imagen complementa XMI y se registra en §4.1. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente y modelo coinciden: 31 nodos, dos particiones, 38 flujos. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen y fav(9).xmi identificados en §4.1 y guía §3.1. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara duplicidad contextual frente a etiqueta repetida, conjunto admisible y conservación exigible. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-052 estable en 04-tipos-y-configuracion con identidad propia. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados a Consolidado: 52 DA, ocho grupos, cuatro en tipos/configuración. |


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados. Los contrastes con imágenes/XMI anteriores corresponden a los textos de la versión entonces revisada. Pendiente trasladar los nuevos nombres y Documentation a los elementos ya materializados y contrastar su correspondencia textual; para elementos aún no construidos, utilizar esta versión. No se modifican estructuras o conexiones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
