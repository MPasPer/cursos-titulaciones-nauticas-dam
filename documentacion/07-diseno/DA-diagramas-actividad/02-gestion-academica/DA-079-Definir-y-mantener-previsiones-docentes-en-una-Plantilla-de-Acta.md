# DA-079 — Definir y mantener previsiones docentes en una Plantilla de Acta

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-079 — Definir y mantener previsiones docentes en una Plantilla de Acta.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-079 — Definir y mantener previsiones docentes en una Plantilla de Acta |
| **Identificador** | DA-079 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-21 |
| **Última revisión** | 2026-10-21 |
| **Descripción** | Representa la definición inicial o revisión de una previsión docente reutilizable de una Plantilla de Acta mediante autorización, contexto, propuesta, comprobación de coherencia y condiciones, confirmación, revalidación y conservación, distinguiendo éxito, no confirmación, impedimentos y límites sin crear actividades concretas ni reservas. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · CU-009 · CU-045 · CU-079 · CU-080 · DA-079 |
| **Dependencias** | RF-FOR-006 · RN-FOR-003/005 · RN-ACT-003 · RN-CFG-002 · RN-AUD-001 · DOM-003 §6.12 |
| **Palabras clave** | Plantilla de Acta, PlantillaActividadTeorica, previsión docente, duración, planificación relativa, perfil docente, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Flujos y convergencias](#3-flujos-y-convergencias)
- [4. Correspondencia y aceptación](#4-correspondencia-y-aceptación)
- [5. Estado y pendientes](#5-estado-y-pendientes)
- [6. Revisión formal y global](#6-revisión-formal-y-global)

---

## 1. Alcance y particiones

Nivel funcional o conceptual de [CU-080](../../../05-casos-uso/CU-05-actas/CU-080-Definir-y-mantener-previsiones-docentes-en-una-Plantilla-de-Acta.md), sin concurrencia o nuevos componentes.

**Documentation exacta del diagrama:**

> Representa la definición inicial o revisión de una previsión docente reutilizable de una Plantilla de Acta mediante autorización, contexto, propuesta, comprobación de coherencia y condiciones, confirmación, revalidación y conservación, distinguiendo éxito, no confirmación, impedimentos y límites sin crear actividades concretas ni reservas.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita y precisa una previsión docente reutilizable de la Plantilla de Acta y confirma o no confirma la propuesta bajo autorización efectiva.

**Partición Sistema — Documentation exacta:**

> Representa la recuperación de plantilla y previsión, comprobación de pertenencia, contexto y coherencia, conservación y comunicación del alcance sin modificar automáticamente actividades existentes.

## 2. Nodos y recorrido canónico

Referencias auxiliares fuera de Name y Documentation UML.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia la definición o revisión de una previsión docente reutilizable de una Plantilla de Acta existente. | N02 — Solicitar definición o revisión de la previsión |
| N02 | Gestor · Action | Solicitar definición o revisión de la previsión | Identifica Plantilla de Acta y solicita definir o revisar una previsión docente, indicando la previsión anterior cuando corresponda. | N03 — Identificar plantilla y contexto de actuación |
| N03 | Sistema · Action | Identificar plantilla y contexto de actuación | Identifica plantilla, actuación y contexto del Gestor sin crear otra plantilla o deducir autorización universal. | N04 — ¿Está autorizada la actuación sobre la previsión? |
| N04 | Sistema · Decision Node | ¿Está autorizada la actuación sobre la previsión? | Comprueba autorización efectiva para definir o revisar previsiones docentes en la plantilla y el ámbito solicitados. | [sí] N05 — Recuperar plantilla y condiciones pertinentes; [no] N24 — Reunir impedimentos de la previsión |
| N05 | Sistema · Action | Recuperar plantilla y condiciones pertinentes | Recupera contexto de plantilla, referencias, condiciones aplicables y antecedentes pertinentes sin crear un Acta de destino o exigir disponibilidad actual de recursos. | N06 — ¿Es suficiente el contexto de la previsión? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de la previsión? | Comprueba plantilla identificable, contexto suficiente y pertenencia correcta; una revisión requiere previsión anterior recuperable sin trasladarla o inventarla. | [sí] N07 — ¿Qué actuación se solicita sobre la previsión?; [no] N24 — Reunir impedimentos de la previsión |
| N07 | Sistema · Decision Node | ¿Qué actuación se solicita sobre la previsión? | Distingue primera definición de revisión de una previsión identificable dentro de la plantilla; ambas persiguen organización docente reutilizable. | [primera definición] N08 — Preparar definición inicial de la previsión; [revisión] N09 — Recuperar previsión y contexto anterior |
| N08 | Sistema · Action | Preparar definición inicial de la previsión | Prepara nueva previsión perteneciente a la plantilla existente sin antecedentes ficticios ni conservación de una propuesta no confirmada. | N10 — Reunir contexto inicial o de revisión |
| N09 | Sistema · Action | Recuperar previsión y contexto anterior | Recupera identidad, pertenencia y contenido anterior de la previsión para su revisión, conservando contexto necesario sin modificar actividades existentes. | N10 — Reunir contexto inicial o de revisión |
| N10 | Sistema · Merge Node | Reunir contexto inicial o de revisión | Reúne alternativamente definición inicial o previsión anterior recuperada; no sincroniza recorridos concurrentes. | N11 — Precisar elementos docentes y organizativos previstos |
| N11 | Gestor · Action | Precisar elementos docentes y organizativos previstos | Precisa finalidad y elementos pertinentes: programa o contenidos cuando se necesitan, duración, sesiones, planificación relativa, modalidad, Instructor o perfil, lugar, medios, recursos y condiciones; distingue necesidades y referencias de hechos o reservas. | N12 — Valorar coherencia y condiciones de la previsión |
| N12 | Sistema · Action | Valorar coherencia y condiciones de la previsión | Valora suficiencia según finalidad, pertenencia, referencias compatibles, coherencia temporal y magnitudes, obligaciones aplicables y preservación histórica; no exige todos los elementos, Instructor concreto o recursos disponibles universalmente. | N13 — ¿Es admisible la propuesta de previsión? |
| N13 | Sistema · Decision Node | ¿Es admisible la propuesta de previsión? | Comprueba propuesta suficiente y coherente con la plantilla y condiciones aplicables; una previsión no elude obligaciones ni acredita disponibilidad, intervención o realización. | [sí] N14 — Presentar previsión y límites de utilización; [no] N24 — Reunir impedimentos de la previsión |
| N14 | Sistema · Action | Presentar previsión y límites de utilización | Presenta propuesta y diferencias pertinentes antes de confirmar, indicando que su utilización posterior requiere comprobaciones del Acta de destino y no altera automáticamente actividades ya constituidas. | N15 — Confirmar o no confirmar la previsión |
| N15 | Gestor · Action | Confirmar o no confirmar la previsión | Expresa confirmación o no confirmación de la propuesta concreta presentada sin acreditar todavía conservación o utilización efectiva. | N16 — ¿Se confirma la propuesta de previsión? |
| N16 | Gestor · Decision Node | ¿Se confirma la propuesta de previsión? | Distingue confirmación expresa de no confirmación dentro de esta actuación, sin espera indefinida o aprobación adicional inventada. | [sí] N17 — Revalidar propuesta y contexto de la previsión; [no] N23 — Comunicar previsión no confirmada |
| N17 | Sistema · Action | Revalidar propuesta y contexto de la previsión | Revalida propuesta confirmada, pertenencia, definición anterior cuando corresponda, referencias, condiciones y autorización antes de conservar; no sustituye silenciosamente el contenido confirmado. | N18 — ¿Sigue siendo admisible la previsión confirmada? |
| N18 | Sistema · Decision Node | ¿Sigue siendo admisible la previsión confirmada? | Comprueba que propuesta y contexto esencial siguen siendo compatibles; cambio relevante o indeterminación impide aplicar la propuesta anterior sin nueva valoración y confirmación. | [sí] N19 — Conservar previsión y evolución necesaria; [no] N24 — Reunir impedimentos de la previsión |
| N19 | Sistema · Action | Conservar previsión y evolución necesaria | Conserva previsión confirmada y aún admisible dentro de su plantilla, con contexto y evolución necesarios; no crea Acta o actividad concreta ni actualiza automáticamente las existentes. | N20 — ¿Se ha conservado el resultado exigible de la previsión? |
| N20 | Sistema · Decision Node | ¿Se ha conservado el resultado exigible de la previsión? | Comprueba identidad, pertenencia, contenido pertinente y contexto histórico o trazabilidad exigibles; parcialidad, fallo o indeterminación esencial no acreditan resultado completo. | [sí] N21 — Comunicar previsión y alcance conservados; [no] N22 — Comunicar límites de conservación de la previsión |
| N21 | Sistema · Action | Comunicar previsión y alcance conservados | Comunica previsión y alcance efectivamente conservados, sujetos a comprobación posterior de destino, sin afirmar disponibilidad, reserva, intervención, impartición, asistencia o cumplimiento. | N27 — Fin |
| N22 | Sistema · Action | Comunicar límites de conservación de la previsión | Comunica alcance conocido y componentes esenciales no conservados o indeterminados sin éxito completo, ausencia absoluta de efectos o rollback automático; no repite la modificación. | N27 — Fin |
| N23 | Sistema · Action | Comunicar previsión no confirmada | Comunica finalización sin aplicar la propuesta no confirmada, conservando antecedentes válidos y trazabilidad permitida. | N27 — Fin |
| N24 | Sistema · Merge Node | Reunir impedimentos de la previsión | Reúne alternativamente impedimentos de autorización, contexto, admisibilidad o revalidación antes de comunicar, sin sincronización. | N25 — Conservar motivo del impedimento |
| N25 | Sistema · Action | Conservar motivo del impedimento | Conserva motivo y trazabilidad permitidos sin aplicar la propuesta ni alterar antecedentes válidos, crear plantilla, trasladar previsión o inventar referencias. | N26 — Comunicar definición o revisión impedida |
| N26 | Sistema · Action | Comunicar definición o revisión impedida | Comunica al Gestor impedimento y alcance permitido sin afirmar una previsión nueva o revisada ni revelar información fuera de autorización. | N27 — Fin |
| N27 | Sistema · Activity Final Node | Fin | Finaliza esta actuación con previsión conservada, límites, no confirmación o impedimento; no afirma por sí mismo éxito, actividad concreta o cumplimiento académico. | Sin salida |

## 3. Flujos y convergencias

| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar definición o revisión de la previsión | Sin guarda |
| N02 — Solicitar definición o revisión de la previsión | N03 — Identificar plantilla y contexto de actuación | Sin guarda |
| N03 — Identificar plantilla y contexto de actuación | N04 — ¿Está autorizada la actuación sobre la previsión? | Sin guarda |
| N04 — ¿Está autorizada la actuación sobre la previsión? | N05 — Recuperar plantilla y condiciones pertinentes | sí |
| N04 — ¿Está autorizada la actuación sobre la previsión? | N24 — Reunir impedimentos de la previsión | no |
| N05 — Recuperar plantilla y condiciones pertinentes | N06 — ¿Es suficiente el contexto de la previsión? | Sin guarda |
| N06 — ¿Es suficiente el contexto de la previsión? | N07 — ¿Qué actuación se solicita sobre la previsión? | sí |
| N06 — ¿Es suficiente el contexto de la previsión? | N24 — Reunir impedimentos de la previsión | no |
| N07 — ¿Qué actuación se solicita sobre la previsión? | N08 — Preparar definición inicial de la previsión | primera definición |
| N07 — ¿Qué actuación se solicita sobre la previsión? | N09 — Recuperar previsión y contexto anterior | revisión |
| N08 — Preparar definición inicial de la previsión | N10 — Reunir contexto inicial o de revisión | Sin guarda |
| N09 — Recuperar previsión y contexto anterior | N10 — Reunir contexto inicial o de revisión | Sin guarda |
| N10 — Reunir contexto inicial o de revisión | N11 — Precisar elementos docentes y organizativos previstos | Sin guarda |
| N11 — Precisar elementos docentes y organizativos previstos | N12 — Valorar coherencia y condiciones de la previsión | Sin guarda |
| N12 — Valorar coherencia y condiciones de la previsión | N13 — ¿Es admisible la propuesta de previsión? | Sin guarda |
| N13 — ¿Es admisible la propuesta de previsión? | N14 — Presentar previsión y límites de utilización | sí |
| N13 — ¿Es admisible la propuesta de previsión? | N24 — Reunir impedimentos de la previsión | no |
| N14 — Presentar previsión y límites de utilización | N15 — Confirmar o no confirmar la previsión | Sin guarda |
| N15 — Confirmar o no confirmar la previsión | N16 — ¿Se confirma la propuesta de previsión? | Sin guarda |
| N16 — ¿Se confirma la propuesta de previsión? | N17 — Revalidar propuesta y contexto de la previsión | sí |
| N16 — ¿Se confirma la propuesta de previsión? | N23 — Comunicar previsión no confirmada | no |
| N17 — Revalidar propuesta y contexto de la previsión | N18 — ¿Sigue siendo admisible la previsión confirmada? | Sin guarda |
| N18 — ¿Sigue siendo admisible la previsión confirmada? | N19 — Conservar previsión y evolución necesaria | sí |
| N18 — ¿Sigue siendo admisible la previsión confirmada? | N24 — Reunir impedimentos de la previsión | no |
| N19 — Conservar previsión y evolución necesaria | N20 — ¿Se ha conservado el resultado exigible de la previsión? | Sin guarda |
| N20 — ¿Se ha conservado el resultado exigible de la previsión? | N21 — Comunicar previsión y alcance conservados | sí |
| N20 — ¿Se ha conservado el resultado exigible de la previsión? | N22 — Comunicar límites de conservación de la previsión | no |
| N21 — Comunicar previsión y alcance conservados | N27 — Fin | Sin guarda |
| N22 — Comunicar límites de conservación de la previsión | N27 — Fin | Sin guarda |
| N23 — Comunicar previsión no confirmada | N27 — Fin | Sin guarda |
| N24 — Reunir impedimentos de la previsión | N25 — Conservar motivo del impedimento | Sin guarda |
| N25 — Conservar motivo del impedimento | N26 — Comunicar definición o revisión impedida | Sin guarda |
| N26 — Comunicar definición o revisión impedida | N27 — Fin | Sin guarda |

Control Flows sin nombre. Siete decisiones, catorce guardas; N10 reúne primera definición/revisión y N24 cuatro impedimentos. Sin Fork/Join. Cada Action tiene una entrada y una salida; las cuatro comunicaciones terminales llegan al mismo Activity Final Node sin sincronización.

## 4. Correspondencia y aceptación

CU-080 §7 pasos 1–3 corresponden a N02–N06; paso 4 a N07–N10; pasos 5–6 a N11–N13; paso 7 a N14–N16; paso 8 a N17–N18; pasos 9–10 a N19–N22. A6 va a N23; impedimentos E1–E4 a N24–N26 y E5 a N20–N22. Fin no expresa éxito universal.

Comprobar 27 nodos, dos particiones, 33 flujos, siete decisiones, dos Merge Nodes y catorce guardas. Todos alcanzables y con salida hasta Fin, sin bucles. Referencias y magnitudes temporales previstas no acreditan hechos efectivos. La actividad concreta posterior permanece fuera del recorrido.

## 5. Estado y pendientes

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.301 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales del documento; futura vista CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado. Sin impedimentos esenciales conocidos; guardar esta fase antes de decidir primera consolidación. Futura vista temática CU independiente.

**Antecedente de preparación y contraste material:**

**0.1 — En elaboración.** Comprobación documental inicial realizada; revisión formal DA-000 §19, global ARQ-000 §21.18 pendientes. Construcción y contraste visual/XMI cerrados (§26.299), sin ajustes materiales pendientes. Primera consolidación requiere fase En revisión y revisión global diferenciadas.

Guía de construcción (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-079-Implementacion-Visual-Paradigm.md`). La Documentation de Fin puede contrastarse en XMI sin exigir que sea visible en imagen; XMI no sustituye revisión visual.

**Contraste material cerrado 2026-10-21 (§26.299):** revisados visualmente **DA-079 — Definir y mantener previsiones docentes en una Plantilla de Acta.jpg** y estructuralmente **fav(20261021-183243).xmi** frente a la fuente canónica y la guía. Coinciden **27 nodos, dos particiones, 33 flujos, siete decisiones, dos Merge Nodes y catorce guardas**. Conformes nombres, tipos y marcadores de decisión/convergencia, pertenencias a particiones, Documentation del diagrama/particiones/nodos, guardas y extremos semánticos y gráficos. Documentation de Fin comprobada en XMI sin exigir su visibilidad en la imagen.

La imagen permite seguir primera definición/revisión, confirmación/no confirmación, impedimentos y límites de conservación. Nombres completos, guardas visibles y cruces con puentes distinguibles de conexiones reales. Convergencias y cuatro comunicaciones alternativas hacia el mismo Fin legibles. Actions con una entrada y una salida; sin sincronización o repetición automática. Sin diferencias materiales o ajustes pendientes en Visual Paradigm.

CU-080, DA-079 y guía DA mantienen **0.1 En elaboración**. Pendientes revisión formal CU-000 §25/DA-000 §19, revisión global ARQ-000 §21.18 y fase En revisión antes de primera consolidación. Guía CU **0.1 En elaboración**, con futura materialización/contraste en vista temática útil independiente; el XMI del DA no acredita Actor, Use Case o Association. DS sin nuevo identificador.

## 6. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | DA §1, CU-080 y fuentes directas identifican necesidad, nivel conceptual y madurez; sin importación histórica automática. |
| 7–10 | Conforme | 27 nodos con nombres y Documentation claros; granularidad por responsabilidad y guía autocontenida, contrastada en §26.299. |
| 11–16 | Conforme | Siete decisiones con catorce guardas excluyentes; primera definición/revisión y resultados diferenciados; dos Merge explícitos. |
| 17 | No aplicable | Sin Fork/Join o concurrencia que sincronizar. |
| 18–25 | Conforme | Particiones Gestor/Sistema y convergencias alternativas; no clases nuevas. No confirmación separada de impedimentos/fallos; sin concurrencia técnica inventada. |
| 26 | No aplicable | No interrupciones UML específicas; Fin termina esta actuación. |
| 27–31 | Conforme | Conservación pretendida N19 y comprobada N20 distintas; límites N22, comunicación e histórico sin rollback o repetición automática. |
| 32–34 | Conforme | Trazabilidad activa, guía secuencial con propiedades/Documentation y conexiones al existir extremos; tres comprobaciones progresivas. |
| 35 | Conforme | Imagen inspeccionada §26.299: nombres, guardas, ramas, cruces y cuatro comunicaciones hacia Fin legibles. |
| 36 | No aplicable | No notas UML que sustituyan comportamiento. |
| 37–40 | Conforme | fav(20261021-183243).xmi y revisión visual independiente §26.299: tipos, pertenencias, Documentation y extremos semánticos/gráficos coinciden. |
| 41–43 | Conforme | DA añade claridad a alternativas/controles, identidad y rutas estables y existencia/estado reflejados en índice. |

**Balance:** 43 criterios; 40 conformes y tres no aplicables (17/26/36).

**Veinte comprobaciones específicas:**

1. Conforme: Pertenencia de cada previsión a exactamente una Plantilla de Acta.
2. Conforme: Cero o múltiples previsiones por plantilla, sin número universal de sesiones.
3. Conforme: Primera definición y revisión de identidad anterior diferenciadas.
4. Conforme: Programa y detalle de contenidos opcionales según finalidad.
5. Conforme: Instructor concreto o perfil/capacitación admitidos cuando corresponde.
6. Conforme: Necesidad de recursos distinta de disponibilidad, asignación y reserva.
7. Conforme: Planificación relativa sin inventar fechas concretas del futuro Acta.
8. Conforme: Duración prevista distinta de impartición, horas-persona y cumplimiento individual.
9. Conforme: Referencias aportadas compatibles con contexto, sin exigir todos los elementos.
10. Conforme: Condiciones obligatorias no eludibles mediante plantilla.
11. Conforme: Autorización efectiva inicial y revalidada para la propuesta concreta.
12. Conforme: Propuesta y límites presentados antes de confirmación.
13. Conforme: Cambio esencial o indeterminación en revalidación impide propuesta anterior.
14. Conforme: No confirmación e impedimento previo sin aplicar la propuesta.
15. Conforme: Histórico suficiente sin copiar íntegramente toda Configuracion.
16. Conforme: Actas y actividades existentes conservan condiciones e identidad propias.
17. Conforme: Conservación parcial, fallida o indeterminada no equivale a éxito íntegro.
18. Conforme: Sin rollback, ausencia absoluta de efectos o repetición automática supuestos.
19. Conforme: Comunicación diferenciada de conservación y sin envíos externos inventados.
20. Conforme: Fronteras con CU-009/045/079, plantilla general y recursos preservadas; sin implementación.

**Fuentes contrastadas:** RF-FOR-006 y contexto RF-FOR-002/003/004/005; DOM-003 §§6.11–6.13; RN-FOR-003/005, RN-ACT-003, RN-CFG-002, RN-AUD-001/002 y RN-NOR-006. Fronteras CU-009 §3.3, CU-045 y CU-079; PRC-002 contextual. CU-000 §§9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. Sin modificar las fuentes ni consolidar globalmente DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna, coherencia entre documentos, referencias, enlaces/rutas locales del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas: 17 aspectos comprobados. Escenarios: primera definición, revisión, perfil sin Instructor concreto, detalle no necesario, planificación relativa, recursos no concretados, no confirmación, impedimento y conservación limitada. Sin datos oficiales inventados o carga ejecutada. No se declara comprobación universal de enlaces web o rutas históricas.

**Revisión formal y global 2026-10-21 (§26.300):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 40 conformes y tres no aplicables (17/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.299; no se requieren cambios funcionales, nombres, Documentation o conexiones del modelo.

CU-080, DA-079 y guía DA pasan a **0.1 — En revisión** para guardar una fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración**: revisión documental completada y materialización/contraste en futura vista temática útil pendientes de forma independiente. No se declara todavía primera consolidación.

**Primera consolidación 2026-10-21 (§26.301):** CU-080, DA-079 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.300), contraste material cerrado (§26.299) y revisión global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno conformes; sin pendientes esenciales conocidos dentro del alcance consolidado.

Guía CU mantiene **0.1 — En elaboración** por materialización/contraste en futura vista temática útil pendientes; revisión documental cerrada. No se exige UCD individual ni DS adicional. Sin cambios funcionales, de nombres, Documentation, guardas o conexiones respecto del modelo material contrastado.

**Revisión global ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna, coherencia entre documentos, referencias, enlaces/rutas locales del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas: 17 aspectos comprobados. Escenarios: primera definición, revisión, perfil sin Instructor concreto, detalle no necesario, planificación relativa, recursos no concretados, no confirmación, impedimento y conservación limitada. Sin datos oficiales inventados o carga ejecutada. No se declara comprobación universal de enlaces web o rutas históricas.

Dictamen final: responsabilidad, alcance, fuentes, comportamiento, contexto e histórico, guías e índices coordinados. No consolidación global implícita de DOM-002/RF-000 ni de una carga o implementación.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
