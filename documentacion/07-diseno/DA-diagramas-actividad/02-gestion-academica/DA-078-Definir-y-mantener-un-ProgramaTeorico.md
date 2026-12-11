# DA-078 — Definir y mantener un ProgramaTeorico

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-078 — Definir y mantener un ProgramaTeorico.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-078 — Definir y mantener un ProgramaTeorico |
| **Identificador** | DA-078 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-20 |
| **Última revisión** | 2026-10-21 |
| **Descripción** | Representa la definición inicial o revisión de un ProgramaTeorico mediante autorización, recuperación de contexto, organización de contenidos, comprobación de obligaciones e histórico, confirmación, revalidación y conservación, distinguiendo resultado conservado, límites, no confirmación e impedimento. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · CU-019 · CU-009 · CU-045 · CU-079 · DA-078 |
| **Dependencias** | RF-FOR-005 · RN-FOR-001/002/006 · RN-TIT-002/004 · RN-NOR-001/002/004/006 · RN-AUD-001 · DOM-003 §6.11 |
| **Palabras clave** | ProgramaTeorico, ContenidoTeorico, Titulo, formación, contenido oficial, preparación adicional, histórico |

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

Nivel funcional o conceptual derivado de [CU-079](../../../05-casos-uso/CU-04-titulos/CU-079-Definir-y-mantener-un-ProgramaTeorico.md). Sin concurrencia o componentes internos nuevos.

**Documentation exacta del diagrama:**

> Representa la definición inicial o revisión de un ProgramaTeorico mediante autorización, recuperación de contexto, organización de contenidos, comprobación de obligaciones e histórico, confirmación, revalidación y conservación, distinguiendo resultado conservado, límites, no confirmación e impedimento.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita y precisa el programa y sus contenidos y confirma o no confirma la propuesta dentro del contexto autorizado.

**Partición Sistema — Documentation exacta:**

> Representa la identificación del Titulo y programa, recuperación de fuentes, comprobación de coherencia y aplicación, preservación histórica y conservación y comunicación del resultado.

## 2. Nodos y recorrido canónico

Referencias auxiliares fuera de Name y Documentation UML.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia la definición o revisión de un programa de formación teórica correspondiente a un Titulo. | N02 — Solicitar definición o revisión del programa |
| N02 | Gestor · Action | Solicitar definición o revisión del programa | Solicita definir o revisar un ProgramaTeorico e identifica Titulo, finalidad de la actuación y programa anterior cuando corresponda. | N03 — Identificar Titulo y contexto de actuación |
| N03 | Sistema · Action | Identificar Titulo y contexto de actuación | Identifica Titulo, actuación pretendida y contexto del Gestor sin presuponer autorización ni inventar un programa anterior. | N04 — ¿Está autorizada la actuación sobre el programa? |
| N04 | Sistema · Decision Node | ¿Está autorizada la actuación sobre el programa? | Comprueba autorización efectiva para definir o revisar el programa dentro del ámbito solicitado; la condición de Gestor no concede permiso universal. | [sí] N05 — Recuperar fuentes y contexto del programa; [no] N24 — Reunir impedimentos del programa |
| N05 | Sistema · Action | Recuperar fuentes y contexto del programa | Recupera información pertinente del Titulo, fuentes necesarias según naturaleza del contenido y antecedentes disponibles; no exige una fuente normativa para toda organización adicional de Empresa. | N06 — ¿Es suficiente el contexto para definir o revisar? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto para definir o revisar? | Comprueba que Titulo, finalidad, fuentes y antecedentes necesarios permiten interpretar la actuación; una revisión requiere programa anterior recuperable y no una identidad supuesta. | [sí] N07 — ¿Qué actuación se solicita sobre el programa?; [no] N24 — Reunir impedimentos del programa |
| N07 | Sistema · Decision Node | ¿Qué actuación se solicita sobre el programa? | Distingue primera definición de revisión sobre un programa identificable; ambas persiguen conservar una organización formativa interpretable. | [primera definición] N08 — Preparar definición inicial del programa; [revisión] N09 — Recuperar programa y contexto anterior |
| N08 | Sistema · Action | Preparar definición inicial del programa | Prepara la definición inicial asociada al Titulo, sin crear antecedentes ficticios ni conservar todavía una propuesta no confirmada. | N10 — Reunir contexto inicial o de revisión |
| N09 | Sistema · Action | Recuperar programa y contexto anterior | Recupera la identidad del programa y su definición anterior para revisar su organización conservando la interpretación de los usos históricos. | N10 — Reunir contexto inicial o de revisión |
| N10 | Sistema · Merge Node | Reunir contexto inicial o de revisión | Reúne alternativamente el contexto de primera definición o el programa anterior recuperado; no sincroniza recorridos concurrentes. | N11 — Precisar programa y organización de contenidos |
| N11 | Gestor · Action | Precisar programa y organización de contenidos | Precisa finalidad, procedencia, aplicación y contenidos pertinentes, con jerarquía cuando corresponda; distingue contenido oficial de preparación adicional y no convierte contenidos en estructura de Examen. | N12 — Valorar coherencia, obligaciones e histórico |
| N12 | Sistema · Action | Valorar coherencia, obligaciones e histórico | Valora suficiencia según finalidad, pertenencia de contenidos, jerarquía sin ciclos y referencias compatibles, obligaciones aplicables y conservación de interpretación histórica; no impone número positivo de contenidos ni profundidad universal. | N13 — ¿Es admisible la propuesta del programa? |
| N13 | Sistema · Decision Node | ¿Es admisible la propuesta del programa? | Comprueba propuesta coherente, fuentes suficientes según su naturaleza, obligaciones respetadas e interpretación histórica preservable; no acepta cambios discrecionales de exigencias oficiales. | [sí] N14 — Presentar propuesta y aplicación del programa; [no] N24 — Reunir impedimentos del programa |
| N14 | Sistema · Action | Presentar propuesta y aplicación del programa | Presenta programa, contenidos, diferencias pertinentes, procedencia y aplicación comprobadas antes de confirmar, explicando que no se actualizan automáticamente actividades existentes. | N15 — Confirmar o no confirmar la propuesta |
| N15 | Gestor · Action | Confirmar o no confirmar la propuesta | Expresa confirmación o no confirmación de la propuesta concreta presentada; confirmar no acredita todavía conservación, impartición o cumplimiento individual. | N16 — ¿Se confirma la propuesta del programa? |
| N16 | Gestor · Decision Node | ¿Se confirma la propuesta del programa? | Distingue confirmación expresa de no confirmación dentro de esta actuación, sin espera indefinida o aprobación externa inventada. | [sí] N17 — Revalidar propuesta y contexto del programa; [no] N23 — Comunicar propuesta no confirmada |
| N17 | Sistema · Action | Revalidar propuesta y contexto del programa | Revalida propuesta confirmada, identidad y definición anterior cuando corresponda, fuentes, autorización y preservación histórica antes de conservar; no sustituye silenciosamente la propuesta por otra. | N18 — ¿Sigue siendo admisible la propuesta confirmada? |
| N18 | Sistema · Decision Node | ¿Sigue siendo admisible la propuesta confirmada? | Comprueba que la propuesta concreta y el contexto esencial siguen siendo compatibles; un cambio relevante o indeterminación impide aplicar esa propuesta sin una nueva valoración y confirmación. | [sí] N19 — Conservar programa, contenidos y evolución; [no] N24 — Reunir impedimentos del programa |
| N19 | Sistema · Action | Conservar programa, contenidos y evolución | Conserva la definición confirmada y aún admisible, contenidos pertinentes, procedencia, aplicación y evolución suficiente para interpretar usos históricos; no modifica automáticamente actividades existentes ni impone versionado físico. | N20 — ¿Se ha conservado el resultado exigible del programa? |
| N20 | Sistema · Decision Node | ¿Se ha conservado el resultado exigible del programa? | Comprueba programa, contenidos pertinentes, aplicación y evolución histórica exigibles; conservación parcial, fallida o indeterminada de un componente esencial no acredita resultado completo. | [sí] N21 — Comunicar programa y alcance conservados; [no] N22 — Comunicar límites de conservación del programa |
| N21 | Sistema · Action | Comunicar programa y alcance conservados | Comunica programa y alcance efectivamente conservados sin acreditar impartición, asistencia, evaluación, cumplimiento individual u obtención de Titulo. | N27 — Fin |
| N22 | Sistema · Action | Comunicar límites de conservación del programa | Comunica alcance conocido y componentes esenciales no conservados o indeterminados, sin afirmar resultado completo, ausencia absoluta de efectos o reversión automática; no repite la modificación. | N27 — Fin |
| N23 | Sistema · Action | Comunicar propuesta no confirmada | Comunica finalización sin aplicar la propuesta no confirmada, conservando antecedentes válidos y trazabilidad permitida de la actuación. | N27 — Fin |
| N24 | Sistema · Merge Node | Reunir impedimentos del programa | Reúne alternativamente impedimentos de autorización, contexto, admisibilidad o revalidación antes de comunicar el resultado; no representa sincronización. | N25 — Conservar motivo del impedimento |
| N25 | Sistema · Action | Conservar motivo del impedimento | Conserva motivo y trazabilidad permitidos del impedimento sin aplicar la propuesta ni alterar antecedentes válidos; no fabrica fuentes, contenidos o autorización. | N26 — Comunicar definición o revisión impedida |
| N26 | Sistema · Action | Comunicar definición o revisión impedida | Comunica el impedimento y alcance permitido al Gestor sin afirmar programa nuevo o revisado ni revelar información fuera de su autorización. | N27 — Fin |
| N27 | Sistema · Activity Final Node | Fin | Finaliza esta actuación con programa conservado, límites de conservación, no confirmación o impedimento; no afirma por sí mismo éxito ni cumplimiento académico. | Sin salida |

## 3. Flujos y convergencias

| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar definición o revisión del programa | Sin guarda |
| N02 — Solicitar definición o revisión del programa | N03 — Identificar Titulo y contexto de actuación | Sin guarda |
| N03 — Identificar Titulo y contexto de actuación | N04 — ¿Está autorizada la actuación sobre el programa? | Sin guarda |
| N04 — ¿Está autorizada la actuación sobre el programa? | N05 — Recuperar fuentes y contexto del programa | sí |
| N04 — ¿Está autorizada la actuación sobre el programa? | N24 — Reunir impedimentos del programa | no |
| N05 — Recuperar fuentes y contexto del programa | N06 — ¿Es suficiente el contexto para definir o revisar? | Sin guarda |
| N06 — ¿Es suficiente el contexto para definir o revisar? | N07 — ¿Qué actuación se solicita sobre el programa? | sí |
| N06 — ¿Es suficiente el contexto para definir o revisar? | N24 — Reunir impedimentos del programa | no |
| N07 — ¿Qué actuación se solicita sobre el programa? | N08 — Preparar definición inicial del programa | primera definición |
| N07 — ¿Qué actuación se solicita sobre el programa? | N09 — Recuperar programa y contexto anterior | revisión |
| N08 — Preparar definición inicial del programa | N10 — Reunir contexto inicial o de revisión | Sin guarda |
| N09 — Recuperar programa y contexto anterior | N10 — Reunir contexto inicial o de revisión | Sin guarda |
| N10 — Reunir contexto inicial o de revisión | N11 — Precisar programa y organización de contenidos | Sin guarda |
| N11 — Precisar programa y organización de contenidos | N12 — Valorar coherencia, obligaciones e histórico | Sin guarda |
| N12 — Valorar coherencia, obligaciones e histórico | N13 — ¿Es admisible la propuesta del programa? | Sin guarda |
| N13 — ¿Es admisible la propuesta del programa? | N14 — Presentar propuesta y aplicación del programa | sí |
| N13 — ¿Es admisible la propuesta del programa? | N24 — Reunir impedimentos del programa | no |
| N14 — Presentar propuesta y aplicación del programa | N15 — Confirmar o no confirmar la propuesta | Sin guarda |
| N15 — Confirmar o no confirmar la propuesta | N16 — ¿Se confirma la propuesta del programa? | Sin guarda |
| N16 — ¿Se confirma la propuesta del programa? | N17 — Revalidar propuesta y contexto del programa | sí |
| N16 — ¿Se confirma la propuesta del programa? | N23 — Comunicar propuesta no confirmada | no |
| N17 — Revalidar propuesta y contexto del programa | N18 — ¿Sigue siendo admisible la propuesta confirmada? | Sin guarda |
| N18 — ¿Sigue siendo admisible la propuesta confirmada? | N19 — Conservar programa, contenidos y evolución | sí |
| N18 — ¿Sigue siendo admisible la propuesta confirmada? | N24 — Reunir impedimentos del programa | no |
| N19 — Conservar programa, contenidos y evolución | N20 — ¿Se ha conservado el resultado exigible del programa? | Sin guarda |
| N20 — ¿Se ha conservado el resultado exigible del programa? | N21 — Comunicar programa y alcance conservados | sí |
| N20 — ¿Se ha conservado el resultado exigible del programa? | N22 — Comunicar límites de conservación del programa | no |
| N21 — Comunicar programa y alcance conservados | N27 — Fin | Sin guarda |
| N22 — Comunicar límites de conservación del programa | N27 — Fin | Sin guarda |
| N23 — Comunicar propuesta no confirmada | N27 — Fin | Sin guarda |
| N24 — Reunir impedimentos del programa | N25 — Conservar motivo del impedimento | Sin guarda |
| N25 — Conservar motivo del impedimento | N26 — Comunicar definición o revisión impedida | Sin guarda |
| N26 — Comunicar definición o revisión impedida | N27 — Fin | Sin guarda |

Control Flows sin nombre; guardas sólo en salidas de decisiones. Siete decisiones con dos alternativas excluyentes cada una: catorce guardas. N10 reúne dos alternativas; N24 cuatro impedimentos. No Fork o Join. Cada Action tiene una única entrada; las cuatro comunicaciones terminales llegan al mismo Activity Final Node sin sincronización.

## 4. Correspondencia y aceptación

CU-079 §7 pasos 1–3 corresponden a N02–N06; paso 4 a N07–N10; pasos 5–6 a N11–N13; paso 7 a N14–N16; paso 8 a N17–N18; pasos 9–10 a N19–N22. A6 llega a N23 y las excepciones previas a N24–N26. E5 se distingue mediante N20–N22. Fin común no expresa éxito universal.

Comprobar 27 nodos, dos particiones, 33 flujos, siete decisiones, dos Merge Nodes y catorce guardas. Todos los nodos alcanzables desde Inicio y con recorrido hasta Fin; ningún bucle o actuación repetida automáticamente. N19 representa conservación pretendida y N20 comprueba el resultado, sin asumir atomicidad o rollback.

## 5. Estado y pendientes

**Estado vigente: 1.0 — Consolidado.** Cierre de alcance y revisión global final §26.297, tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales del documento. La futura vista temática CU mantiene su tratamiento independiente.

**Histórico de preparación y contraste:**

**0.1 — En revisión.** Revisión formal/global completada en §6; contraste material cerrado (§26.295). Fase diferenciada previa a primera consolidación, sin pendientes esenciales conocidos. La revisión de la futura vista CU sigue independiente.

Guía: DA-078-Implementacion-Visual-Paradigm.md (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-078-Implementacion-Visual-Paradigm.md`).

**Evidencia de la fase material anterior:**

**Contraste material cerrado 2026-10-21 (§26.295):** revisados visualmente **DA-078 — Definir y mantener un ProgramaTeorico.jpg** y estructuralmente **fav(10).xmi** frente a fuente y guía. Coinciden **27 nodos, dos particiones, 33 flujos, siete decisiones, dos Merge Nodes y catorce guardas**. Tipos UML y marcadores de decisión/convergencia, nombres, Documentation de diagrama/particiones/nodos, pertenencia a particiones, extremos semánticos y gráficos y guardas conformes. Incluida Documentation de Fin comprobada en XMI, sin exigir que sea visible en imagen.

Imagen legible: primera definición/revisión, no confirmación, impedimentos y límites de conservación distinguibles; nombres completos y guardas visibles. Cruces con puentes diferenciados de conexiones; convergencias y las cuatro comunicaciones terminales hacia Fin se siguen sin ambigüedad relevante. Cada Action conserva una entrada y una salida, sin sincronización o repetición automática. Sin diferencias materiales o ajustes pendientes en Visual Paradigm.

CU-079, DA-078 y guía DA mantienen **0.1 En elaboración**. Pendientes revisión formal CU-000 §25/DA-000 §19, revisión global ARQ-000 §21.18 y fase En revisión antes de primera consolidación. Guía CU **0.1 En elaboración** con materialización/contraste en futura vista temática útil independiente; el XMI del DA no acredita Actor, Use Case o Association. DS sin nuevo identificador.

## 6. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | DA §1 y CU-079 identifican necesidad, fuentes y nivel conceptual. No se importa un comportamiento histórico por precedente. |
| 7–10 | Conforme | DA §2: nombres, granularidad y Documentation de todos los nodos; guía secuencial con copia controlada junto a cada elemento, contrastada con XMI. |
| 11–16 | Conforme | Siete decisiones, catorce guardas excluyentes; definición/revisión, no confirmación e impedimentos explícitos; N10/N24 son convergencias alternativas. |
| 17 | No aplicable | No existen Fork/Join ni concurrencia que sincronizar. |
| 18–25 | Conforme | Convergencias y dos responsabilidades distintas; no clases/actores nuevos. Impedimentos y no confirmación separados de fallos; sin concurrencia técnica inventada. |
| 26 | No aplicable | No hay interrupciones UML específicas; Fin termina esta actuación. |
| 27–31 | Conforme | N19–N22 distinguen conservación pretendida de resultado suficiente; límites, comunicación e histórico sin rollback o repetición automática. |
| 32–34 | Conforme | Fuentes activas y CU trazables; guía completa con orden, tipos, particiones, Documentation y conexiones por extremos disponibles; tres comprobaciones progresivas. |
| 35 | Conforme | Imagen revisada en §26.295: nombres y guardas legibles, recorridos y cruces con puentes distinguibles. |
| 36 | No aplicable | No se han utilizado notas UML para suplir comportamiento. |
| 37–40 | Conforme | fav(10).xmi cotejado en §26.295: tipos, particiones, nodos, Documentation, guardas y extremos semánticos/gráficos; imagen inspeccionada por separado. |
| 41–43 | Conforme | DA aclara alternativas y resultados; identidad y rutas estables; fila y estado actualizados en índice DA. |

**Balance:** 43 criterios, 40 conformes y tres no aplicables (17/26/36).

**Veinte comprobaciones específicas:**

1. Conforme: Un Titulo por ProgramaTeorico; primera definición y revisión conservan identidad interpretable.
2. Conforme: ContenidoTeorico no se identifica con módulos o materias de Examen.
3. Conforme: No se exige curso impartido por academia por existir temario oficial.
4. Conforme: Contenido oficial separado de preparación adicional de Empresa.
5. Conforme: Fuentes necesarias según naturaleza, sin Normativa ficticia para toda decisión organizativa.
6. Conforme: Jerarquía opcional y profundidad variable; coherencia sin ciclos ni referencias incompatibles.
7. Conforme: Sin número positivo universal de contenidos contrario a DOM-003 §6.11.
8. Conforme: Autorización específica comprobada al inicio y en revalidación.
9. Conforme: Definición inicial sin antecedentes ficticios; revisión con contexto previo recuperable.
10. Conforme: Propuesta y alcance presentados antes de confirmación expresa.
11. Conforme: No confirmación termina sin aplicar propuesta.
12. Conforme: Cambio esencial en revalidación impide la propuesta anterior; no sustitución silenciosa.
13. Conforme: Obligaciones oficiales no se modifican discrecionalmente por Empresa.
14. Conforme: Histórico preservado sin actualización automática de actividades.
15. Conforme: Conservación pretendida no equivale a resultado íntegro comprobado.
16. Conforme: Límites conocidos no acreditan ausencia absoluta de efectos o rollback.
17. Conforme: No se repite automáticamente una modificación de resultado indeterminado.
18. Conforme: Comunicación separada de conservación y sin destinatarios externos inventados.
19. Conforme: No impartición, asistencia, evaluación, cumplimiento o Titulo acreditados.
20. Conforme: Fronteras CU-019/009/045 y previsiones de plantilla preservadas; sin diseño estructural o implementación.

**Contraste transversal actual:** RF-FOR-005 y fronteras RF-FOR-001/002/003/006; RN-FOR-001/002/006, RN-TIT-002/004, RN-NOR-001/002/004/006 y RN-AUD-001/002/003; DOM-003 §§6.11–6.13; PRC-001 como frontera contextual; CU-019/009/045; CU-000 §§9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002 y NOM-004 §§10–10.4; ARQ-000 §21.18. Sin modificación de sus fuentes ni consolidación global implícita de DOM-002/RF-000.

**Revisión global de gobierno:** comprobados los 17 aspectos de ARQ-000 §21.18: propósito, alcance, estructura, coherencia interna, coherencia con otras fuentes, referencias, enlaces y rutas locales del conjunto, dependencias, terminología, pendientes, ejemplos o escenarios, estado, versión, fecha de revisión, trazabilidad, normas aplicables, ubicaciones activas. Escenarios revisados: definición inicial, revisión, preparación adicional, jerarquía no necesaria, cambio de fuente, no confirmación, impedimento y conservación limitada. Sin ejemplos que se presenten como datos oficiales o carga ejecutada. Se comprobaron enlaces locales de los cuatro documentos y las entradas nuevas de índices/inventario; no se declara verificación universal de enlaces web o rutas históricas del repositorio.

**Revisión formal y global 2026-10-21 (§26.296):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 40 conformes y tres no aplicables (17/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.295, sin cambios funcionales o UML adicionales.

CU-079, DA-078 y guía DA pasan a **0.1 En revisión** para guardar la fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 En elaboración**: revisión documental completada, materialización/contraste en futura vista temática útil pendientes de manera independiente. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-21 (§26.297):** CU-079, DA-078 y guía DA alcanzan **1.0 — Consolidado** tras fase **0.1 En revisión guardada** (§26.296), contraste material cerrado (§26.295) y revisión global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno conformes, sin pendientes esenciales conocidos para el alcance consolidado.

Guía CU mantiene **0.1 — En elaboración** por materialización/contraste en futura vista temática útil pendientes; revisión documental cerrada. No se requiere un UCD individual ni otro DS por este cierre. Sin modificaciones funcionales, de nombres, Documentation, guardas o conexiones del modelo material contrastado.

**Revisión global de gobierno:** comprobados los 17 aspectos de ARQ-000 §21.18: propósito, alcance, estructura, coherencia interna, coherencia con otras fuentes, referencias, enlaces y rutas locales del conjunto, dependencias, terminología, pendientes, ejemplos o escenarios, estado, versión, fecha de revisión, trazabilidad, normas aplicables, ubicaciones activas. Escenarios revisados: definición inicial, revisión, preparación adicional, jerarquía no necesaria, cambio de fuente, no confirmación, impedimento y conservación limitada. Sin ejemplos que se presenten como datos oficiales o carga ejecutada. Se comprobaron enlaces locales de los cuatro documentos y las entradas nuevas de índices/inventario; no se declara verificación universal de enlaces web o rutas históricas del repositorio.

Dictamen final: propósito, responsabilidad, fronteras, fuentes y aplicación, comportamiento y resultados, preservación histórica, terminología, estructura, guías y rutas coordinados. La revisión formal no requiere cambiar el modelo material contrastado. Consolidar estos documentos no consolida globalmente RF-000 o DOM-002.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
