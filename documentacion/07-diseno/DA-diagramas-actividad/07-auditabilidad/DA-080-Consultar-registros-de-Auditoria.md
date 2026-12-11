# DA-080 — Consultar registros de Auditoria

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-080 — Consultar registros de Auditoria.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-080 — Consultar registros de Auditoria |
| **Identificador** | DA-080 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-21 |
| **Última revisión** | 2026-10-21 |
| **Descripción** | Representa una consulta protegida de Auditoria mediante autorización, criterios admisibles, recuperación de información permitida, distinción de coincidencias, vacío y límites, revalidación y trazabilidad exigible antes de comunicar, sin modificar registros o ampliar permisos por correlación. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-031 · CU-032 · CU-033 · CU-034 · CU-081 · DA-080 |
| **Dependencias** | RF-AUD-009 · RN-AUD-021 · RN-SEG-001 · RN-AUD-002/008/009/010/011/014/015/016/017 · DOM-003 §§12.12–12.14 |
| **Palabras clave** | Auditoria, consulta, autorización, ámbito, criterios, coincidencias, correlación, límites |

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

Nivel funcional o conceptual de [CU-081](../../../05-casos-uso/CU-13-auditoria/CU-081-Consultar-registros-de-Auditoria.md), sin concurrencia o componentes técnicos nuevos.

**Documentation exacta del diagrama:**

> Representa una consulta protegida de Auditoria mediante autorización, criterios admisibles, recuperación de información permitida, distinción de coincidencias, vacío y límites, revalidación y trazabilidad exigible antes de comunicar, sin modificar registros o ampliar permisos por correlación.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa al Administrador del Sistema, único actor habilitado para solicitar y precisar la consulta de Auditoria, que recibe únicamente información y límites permitidos por su autorización efectiva en el ámbito administrativo correspondiente.

**Partición Sistema — Documentation exacta:**

> Representa la determinación del ámbito autorizado, comprobación de criterios, recuperación y delimitación de registros, revalidación y trazabilidad exigible y comunicación del alcance sin modificar Auditorias.

## 2. Nodos y recorrido canónico

Referencias auxiliares fuera de Name y Documentation UML.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una solicitud de consulta protegida de registros de Auditoria ya conservados. | N02 — Solicitar consulta de Auditoria |
| N02 | Administrador del Sistema · Action | Solicitar consulta de Auditoria | Solicita conocer actuaciones auditadas con una finalidad y contexto identificables, sin asumir acceso universal por disponer de una cuenta. | N03 — Determinar contexto y autorización de consulta |
| N03 | Sistema · Action | Determinar contexto y autorización de consulta | Determina identidad y contexto administrativo del solicitante para comprobar su condición de Administrador del Sistema, distintos del Usuario actor que pueda figurar en los registros históricos. | N04 — ¿Está autorizada la consulta en el contexto solicitado? |
| N04 | Sistema · Decision Node | ¿Está autorizada la consulta en el contexto solicitado? | Comprueba que el solicitante actúa como Administrador del Sistema y dispone de autorización efectiva para el ámbito y contenido solicitados antes de recuperar información protegida; una cuenta o un permiso genérico de otro actor no habilitan esta consulta. | [sí] N05 — Precisar criterios pertinentes de consulta; [no] N19 — Reunir impedimentos de consulta |
| N05 | Administrador del Sistema · Action | Precisar criterios pertinentes de consulta | Precisa criterios necesarios según finalidad, como elemento, actuación, contexto temporal, origen o Usuario actor cuando proceda; no se exige completarlos todos. | N06 — Valorar criterios y ámbito permitido |
| N06 | Sistema · Action | Valorar criterios y ámbito permitido | Comprueba interpretación de criterios y delimita ámbito autorizado; filtros y relaciones no amplían derechos ni justifican otra búsqueda elegida silenciosamente. | N07 — ¿Son admisibles los criterios y el ámbito de consulta? |
| N07 | Sistema · Decision Node | ¿Son admisibles los criterios y el ámbito de consulta? | Comprueba criterios suficientemente interpretables y ámbito permitido antes de recuperar registros; ambigüedad esencial o solicitud inadmisible impiden ejecutar la consulta. | [sí] N08 — Recuperar registros y detalle autorizados; [no] N19 — Reunir impedimentos de consulta |
| N08 | Sistema · Action | Recuperar registros y detalle autorizados | Recupera coincidencias y contenido permitido dentro del alcance autorizado; utiliza correlación conservada pertinente sin ampliar permisos o inferirla por semejanza, distinguiendo actor histórico opcional, origen, acción y cambios cuando existan. | N09 — ¿Puede interpretarse con fiabilidad el alcance consultado? |
| N09 | Sistema · Decision Node | ¿Puede interpretarse con fiabilidad el alcance consultado? | Comprueba suficiencia de recuperación y cobertura para interpretar la consulta; fallo, parcialidad o indeterminación no permiten afirmar conjunto vacío o completo. | [sí] N10 — ¿Existen coincidencias en el alcance consultado?; [no] N14 — Delimitar información y límites conocidos |
| N10 | Sistema · Decision Node | ¿Existen coincidencias en el alcance consultado? | Distingue coincidencias autorizadas de consulta fiable sin coincidencias; se alcanza sólo cuando el alcance efectivamente consultado es interpretable. | [sí] N11 — Delimitar coincidencias y detalle permitido; [no] N12 — Delimitar consulta sin coincidencias |
| N11 | Sistema · Action | Delimitar coincidencias y detalle permitido | Delimita registros y detalle disponibles con criterios y alcance real, sin revelar información protegida o declarar reconstrucción completa de la actuación por correlación. | N13 — Reunir resultado y alcance de la consulta |
| N12 | Sistema · Action | Delimitar consulta sin coincidencias | Identifica ausencia de coincidencias dentro de criterios y alcance efectivamente consultados, sin demostrar ausencia histórica de actuaciones o inexistencia de otros registros. | N13 — Reunir resultado y alcance de la consulta |
| N13 | Sistema · Merge Node | Reunir resultado y alcance de la consulta | Reúne alternativamente coincidencias, consulta sin coincidencias o resultado limitado antes de revalidar su presentación; no sincroniza recorridos concurrentes. | N15 — Revalidar autorización y contenido de respuesta |
| N14 | Sistema · Action | Delimitar información y límites conocidos | Delimita parte interpretable y límites de cobertura o recuperación sin convertir fallo en vacío, afirmar resultado íntegro o revelar existencia y contenido fuera de autorización. | N13 — Reunir resultado y alcance de la consulta |
| N15 | Sistema · Action | Revalidar autorización y contenido de respuesta | Revalida ámbito y contenido antes de presentar cualquier resultado, incluido vacío o límites, para que la respuesta no revele registros, referencias o recuentos fuera de autorización. | N16 — ¿Puede presentarse una respuesta dentro del ámbito autorizado? |
| N16 | Sistema · Decision Node | ¿Puede presentarse una respuesta dentro del ámbito autorizado? | Comprueba suficiencia de autorización y protección de la respuesta preparada; cambio relevante o indeterminación esencial impiden presentar información recuperada fuera de derechos actuales. | [sí] N17 — Conservar trazabilidad exigible de la consulta; [no] N19 — Reunir impedimentos de consulta |
| N17 | Sistema · Action | Conservar trazabilidad exigible de la consulta | Conserva únicamente trazabilidad requerida por reglas aplicables sobre actuación y alcance; no impone Auditoria recursiva universal ni modifica registros consultados. | N18 — ¿Está satisfecha la trazabilidad exigible de la consulta? |
| N18 | Sistema · Decision Node | ¿Está satisfecha la trazabilidad exigible de la consulta? | Comprueba obligaciones efectivamente aplicables, considerándolas satisfechas sin nuevo registro cuando no se exige trazabilidad adicional; fallo o indeterminación de una obligación esencial no acreditan finalización íntegra. | [sí] N22 — Comunicar resultado y alcance de consulta; [no] N23 — Comunicar límites de trazabilidad de la consulta |
| N19 | Sistema · Merge Node | Reunir impedimentos de consulta | Reúne alternativamente falta de autorización inicial, criterios o ámbito inadmisibles e imposibilidad de presentación protegida, sin sincronización. | N20 — Conservar motivo permitido del impedimento |
| N20 | Sistema · Action | Conservar motivo permitido del impedimento | Conserva motivo y trazabilidad permitidos del impedimento sin modificar Auditorias o política, ni exponer existencia, detalles o recuentos protegidos. | N21 — Comunicar consulta impedida |
| N21 | Sistema · Action | Comunicar consulta impedida | Comunica impedimento dentro de la información permitida, sin presentar registros protegidos ni transformar el impedimento en consulta sin coincidencias. | N24 — Fin |
| N22 | Sistema · Action | Comunicar resultado y alcance de consulta | Comunica explícitamente coincidencias y detalle permitido, consulta sin coincidencias o información limitada según el recorrido, con criterios, alcance y límites conocidos; no acredita hechos del dominio o completitud histórica. | N24 — Fin |
| N23 | Sistema · Action | Comunicar límites de trazabilidad de la consulta | Comunica alcance conocido y obligación de trazabilidad no satisfecha o indeterminada sin declarar consulta íntegramente completada o entrega de datos no autorizados; no repite automáticamente la actuación. | N24 — Fin |
| N24 | Sistema · Activity Final Node | Fin | Finaliza con resultado de consulta autorizado, límites o impedimento comunicados, sin modificar registros ni política o acreditar por sí mismo cumplimiento e histórico completo. | Sin salida |

## 3. Flujos y convergencias

| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar consulta de Auditoria | Sin guarda |
| N02 — Solicitar consulta de Auditoria | N03 — Determinar contexto y autorización de consulta | Sin guarda |
| N03 — Determinar contexto y autorización de consulta | N04 — ¿Está autorizada la consulta en el contexto solicitado? | Sin guarda |
| N04 — ¿Está autorizada la consulta en el contexto solicitado? | N05 — Precisar criterios pertinentes de consulta | sí |
| N04 — ¿Está autorizada la consulta en el contexto solicitado? | N19 — Reunir impedimentos de consulta | no |
| N05 — Precisar criterios pertinentes de consulta | N06 — Valorar criterios y ámbito permitido | Sin guarda |
| N06 — Valorar criterios y ámbito permitido | N07 — ¿Son admisibles los criterios y el ámbito de consulta? | Sin guarda |
| N07 — ¿Son admisibles los criterios y el ámbito de consulta? | N08 — Recuperar registros y detalle autorizados | sí |
| N07 — ¿Son admisibles los criterios y el ámbito de consulta? | N19 — Reunir impedimentos de consulta | no |
| N08 — Recuperar registros y detalle autorizados | N09 — ¿Puede interpretarse con fiabilidad el alcance consultado? | Sin guarda |
| N09 — ¿Puede interpretarse con fiabilidad el alcance consultado? | N10 — ¿Existen coincidencias en el alcance consultado? | sí |
| N09 — ¿Puede interpretarse con fiabilidad el alcance consultado? | N14 — Delimitar información y límites conocidos | no |
| N10 — ¿Existen coincidencias en el alcance consultado? | N11 — Delimitar coincidencias y detalle permitido | sí |
| N10 — ¿Existen coincidencias en el alcance consultado? | N12 — Delimitar consulta sin coincidencias | no |
| N11 — Delimitar coincidencias y detalle permitido | N13 — Reunir resultado y alcance de la consulta | Sin guarda |
| N12 — Delimitar consulta sin coincidencias | N13 — Reunir resultado y alcance de la consulta | Sin guarda |
| N14 — Delimitar información y límites conocidos | N13 — Reunir resultado y alcance de la consulta | Sin guarda |
| N13 — Reunir resultado y alcance de la consulta | N15 — Revalidar autorización y contenido de respuesta | Sin guarda |
| N15 — Revalidar autorización y contenido de respuesta | N16 — ¿Puede presentarse una respuesta dentro del ámbito autorizado? | Sin guarda |
| N16 — ¿Puede presentarse una respuesta dentro del ámbito autorizado? | N17 — Conservar trazabilidad exigible de la consulta | sí |
| N16 — ¿Puede presentarse una respuesta dentro del ámbito autorizado? | N19 — Reunir impedimentos de consulta | no |
| N17 — Conservar trazabilidad exigible de la consulta | N18 — ¿Está satisfecha la trazabilidad exigible de la consulta? | Sin guarda |
| N18 — ¿Está satisfecha la trazabilidad exigible de la consulta? | N22 — Comunicar resultado y alcance de consulta | sí |
| N18 — ¿Está satisfecha la trazabilidad exigible de la consulta? | N23 — Comunicar límites de trazabilidad de la consulta | no |
| N19 — Reunir impedimentos de consulta | N20 — Conservar motivo permitido del impedimento | Sin guarda |
| N20 — Conservar motivo permitido del impedimento | N21 — Comunicar consulta impedida | Sin guarda |
| N21 — Comunicar consulta impedida | N24 — Fin | Sin guarda |
| N22 — Comunicar resultado y alcance de consulta | N24 — Fin | Sin guarda |
| N23 — Comunicar límites de trazabilidad de la consulta | N24 — Fin | Sin guarda |

Seis decisiones con sí/no excluyentes: doce guardas. N13 reúne tres resultados alternativos y N19 tres impedimentos; no Fork/Join. Todas las Actions tienen una entrada y una salida. N14 → N13 es convergencia alternativa, sin bucle; el orden de referencias no obliga a situar N14 debajo de N13.

## 4. Correspondencia y aceptación

CU-081 §7 pasos 1–3 corresponden a N02–N07; paso 4 a N08; pasos 5–6 a N09–N14; paso 7 a N15–N16; paso 8 a N17–N18 y paso 9 a N22. E1/E2/E4 llegan a N19–N21; E3 se delimita en N14 y E5 en N23. A5 permite satisfacer N18 sin nuevo registro cuando no se exige.

Comprobar 24 nodos, dos particiones, 29 flujos, seis decisiones, dos Merge y doce guardas. Todos alcanzables y con recorrido hasta Fin. N22 comunica diferenciadamente coincidencias, vacío o límites ya delimitados; no convierte esos tres resultados en éxito íntegro universal. No hay confirmación de cambios porque la consulta no modifica los registros.

## 5. Estado y pendientes

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.308 después de fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales; consulta exclusiva del Administrador del Sistema y futura vista CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final; contraste material cerrado y consulta exclusivamente administrativa. Guardar esta fase antes de decidir primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste material:**

**0.1 — En elaboración.** Comprobación documental inicial realizada; revisión formal DA-000 §19/global ARQ-000 §21.18 pendientes. Construcción y contraste visual/XMI cerrados (§26.306), sin ajustes pendientes. Primera consolidación requiere fase En revisión previa.

Guía de construcción (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-080-Implementacion-Visual-Paradigm.md`). Documentation de Fin contrastable en XMI sin exigir su visibilidad en imagen; XMI no sustituye revisión visual.

**Contraste material cerrado 2026-10-21 (§26.306):** revisados visualmente **DA-080 — Consultar registros de Auditoria.jpg** y estructuralmente **fav(1).xmi** frente a fuente y guía corregidas según §26.305. Coinciden **24 nodos, dos particiones, 29 flujos, seis decisiones, dos Merge Nodes y doce guardas**. Nombres, tipos y marcadores de decisión/convergencia, pertenencias, Documentation del diagrama/particiones/nodos, guardas y extremos semánticos y gráficos conformes. Incluida Documentation de Fin, comprobada en XMI sin exigir que aparezca en la imagen.

La partición **Administrador del Sistema** y las Documentation de contexto/autorización coinciden con la consulta exclusivamente administrativa. La identidad de acceso y el Usuario actor histórico opcional conservan significado propio. Imagen legible: coincidencias, consulta sin coincidencias y límites confluyen antes de revalidar respuesta; tres impedimentos convergen por separado. Cruces con puentes diferenciados de conexiones; tres comunicaciones terminales hacia el mismo Fin identificables. Cada Action tiene una entrada y una salida, sin sincronización o repetición automática. Sin diferencias materiales o ajustes pendientes en Visual Paradigm.

CU-081, DA-080 y guía DA mantienen **0.1 En elaboración**. Pendientes revisión formal CU-000 §25/DA-000 §19, revisión global ARQ-000 §21.18 y fase En revisión antes de primera consolidación. Guía CU **0.1 En elaboración** por futura materialización/contraste en vista temática útil independiente; el XMI del DA no acredita Actor, Use Case o Association. DS sin nuevo identificador.

## 6. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | DA §1 y CU-081 identifican fuente, utilidad, fuentes contextuales y nivel conceptual, sin importación histórica automática. |
| 7–10 | Conforme | 24 nodos con significado/Documentation claros, granularidad por responsabilidad y copia controlada junto a cada paso de guía; contraste cerrado §26.306. |
| 11–16 | Conforme | Seis decisiones y doce guardas excluyentes; coincidencias/vacío/límites distintos e impedimentos; N13 y N19 son Merge de alternativas. |
| 17 | No aplicable | Sin Fork/Join o concurrencia que sincronizar. |
| 18–24 | Conforme | Convergencias y particiones administrativas claras; sin clases/actores artificiales. Impedimentos, límites y fallo de trazabilidad explícitos, sin concurrencia técnica inventada. |
| 25–26 | No aplicable | No se representa cancelación funcional ni interrupción UML específicas en esta consulta; no se añaden por completar un criterio. |
| 27–31 | Conforme | Recuperar no implica consulta íntegra: N09/N10 distinguen alcance fiable, vacío y límites; N15/N16 protegen respuesta y N17/N18 trazabilidad, sin mutar Auditorias o suponer rollback. |
| 32–34 | Conforme | Fuentes activas y guías trazables; 24 pasos, propiedades/Documentation y conexiones con extremos disponibles, tres comprobaciones progresivas. |
| 35 | Conforme | Imagen inspeccionada §26.306: nombres, guardas, ramas y cruces con puentes legibles; tres comunicaciones terminales diferenciadas. |
| 36 | No aplicable | No notas UML que sustituyan comportamiento. |
| 37–40 | Conforme | fav(1).xmi de §26.306 y revisión visual independiente: tipos, nombres, Documentation, particiones, guardas y extremos semánticos/gráficos coinciden. |
| 41–43 | Conforme | DA aclara controles y resultados; identidad y rutas estables, existencia/estado reflejados en índice. |

**Balance:** 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36).

**Veinte comprobaciones específicas:**

1. Conforme: Consulta exclusivamente del Administrador del Sistema según decisión §26.305.
2. Conforme: Autorización efectiva por ámbito, registros y contenido además de condición administrativa.
3. Conforme: Solicitante distinto del Usuario actor histórico opcional.
4. Conforme: Criterios pertinentes sin exigir todos los campos o Usuario actor en todos los registros.
5. Conforme: Consulta por elemento como delimitación del mismo objetivo.
6. Conforme: Recuperación limitada a registros y detalle permitidos.
7. Conforme: Correlación conservada y pertinente, sin inferirla por semejanza.
8. Conforme: Filtros, enlaces y correlación no amplían derechos de acceso.
9. Conforme: No revelación de existencia, identificadores, recuentos o contenido fuera de autorización.
10. Conforme: Coincidencias, consulta vacía, límites e impedimento diferenciados.
11. Conforme: Fallo o cobertura insuficiente no equivalen a conjunto vacío o completo.
12. Conforme: Consulta vacía limitada a criterios y alcance efectivamente consultados.
13. Conforme: Revalidación de autorización/protección antes de presentar todos los tipos de respuesta.
14. Conforme: Trazabilidad sólo cuando es exigible, sin Auditoria recursiva universal.
15. Conforme: Obligación no aplicable no genera registro artificial en N18.
16. Conforme: Fallo o indeterminación de trazabilidad esencial comunicado como límite.
17. Conforme: No modificación/eliminación de Auditorias ni cambio de política.
18. Conforme: Consulta no acredita hechos, cumplimiento o reconstrucción histórica completa.
19. Conforme: Fallos de comunicación no prueban recepción ni revierten conservación válida.
20. Conforme: Sin confirmaciones de cambios, reintentos automáticos, tecnología, clases o implementación añadidos.

**Contraste transversal:** RF-AUD-009 y fronteras RF-AUD-002/005/006/007/008; RN-AUD-021, RN-SEG-001 y RN-AUD-002/008/009/010/011/012/014/015/016/017; DOM-003 §§12.12–12.14. Exclusividad administrativa de §26.305 respetada sin convertir el Usuario actor histórico en Actor de consulta. CU-000 §§9.4/9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002 y NOM-004 §§10–10.4, ARQ-000 §21.18. Sin PRC de consulta identificado ni nuevas relaciones UML por dependencia de información.

**Revisión global ARQ-000 §21.18:** comprobados propósito, alcance, estructura, coherencia interna, coherencia con otras fuentes, referencias, enlaces/rutas locales del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas: 17 aspectos. Escenarios: administrador autorizado, otro contexto no habilitado, criterios inadmisibles, coincidencias, consulta vacía, recuperación limitada, cambio de autorización y trazabilidad no exigible o insuficiente. Sin ejemplos que aparenten registros reales. No se declara comprobación universal de enlaces web o rutas históricas ajenas al alcance.

**Revisión formal y global 2026-10-21 (§26.307):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 39 conformes y cuatro no aplicables (17/25/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados, sin impedimentos esenciales conocidos. Contraste material cerrado §26.306 y exclusividad del Administrador del Sistema §26.305 confirmados. Sin nuevas correcciones funcionales o del modelo.

CU-081, DA-080 y guía DA pasan a **0.1 — En revisión** para guardar una fase diferenciada antes de primera consolidación. Guía CU mantiene **0.1 — En elaboración** con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-21 (§26.308):** CU-081, DA-080 y guía DA alcanzan **1.0 — Consolidado** tras fase **0.1 En revisión guardada** (§26.307), contraste material cerrado (§26.306) y revisión global final. Consulta exclusiva del **Administrador del Sistema**, con autorización efectiva para ámbito y contenido. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno conformes; sin pendientes esenciales conocidos en el alcance consolidado.

Guía CU mantiene **0.1 — En elaboración** por futura materialización/contraste en vista temática útil pendientes; revisión documental cerrada. Sin UCD individual exigido o nuevo DS, y sin cambios de nombres, Documentation, guardas o conexiones respecto del modelo material contrastado.

**Revisión global ARQ-000 §21.18:** comprobados propósito, alcance, estructura, coherencia interna, coherencia con otras fuentes, referencias, enlaces/rutas locales del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas: 17 aspectos. Escenarios: administrador autorizado, otro contexto no habilitado, criterios inadmisibles, coincidencias, consulta vacía, recuperación limitada, cambio de autorización y trazabilidad no exigible o insuficiente. Sin ejemplos que aparenten registros reales. No se declara comprobación universal de enlaces web o rutas históricas ajenas al alcance.

Dictamen final: responsabilidad, protección, ámbitos/resultados, correlación, inmutabilidad e histórico, fuentes, guías e índices coordinados. Consolidación documental de estos elementos; no consolidación global implícita de DOM-002/RF-000, de una implementación o de datos.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
