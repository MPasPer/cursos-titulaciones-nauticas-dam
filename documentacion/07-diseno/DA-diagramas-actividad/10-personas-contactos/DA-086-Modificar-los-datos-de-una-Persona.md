# DA-086 — Modificar los datos de una Persona

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-086 — Modificar los datos de una Persona.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-086 — Modificar los datos de una Persona |
| **Identificador** | DA-086 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-23 |
| **Última revisión** | 2026-10-24 |
| **Descripción** | Representa la modificación autorizada de datos comunes de la misma Persona mediante recuperación e identificación inequívoca, propuesta admisible, equivalencia, confirmación, revalidación y conservación del cambio e histórico exigible, sin fusionar identidades o reasignar relaciones. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · CU-075 · CU-082 · CU-074 · CU-087 · DA-086 |
| **Dependencias** | RF-PER-003 · RN-PER-003 · RF-PER-001/002 · RN-PER-001/002 · RN-SEG-001/004 · RN-AUD-001/002/003 |
| **Palabras clave** | Persona, datos comunes, identidad, corrección, Gestor, fundamento, histórico |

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

Nivel funcional o conceptual de [CU-087](../../../05-casos-uso/CU-02-personas-contactos/CU-087-Modificar-los-datos-de-una-Persona.md).

Gestor canónico de gestión ordinaria según CU-000 §9.5 bis, bajo autorización efectiva de actuación, Persona, datos y ámbito. Su condición no concede permiso universal. Identidad personal, función y acceso siguen diferenciados; el Actor Usuario de CU-082 para contacto no se extiende automáticamente a todos los datos personales.

**Documentation exacta del diagrama:**

> Representa la modificación autorizada de datos comunes de la misma Persona mediante recuperación e identificación inequívoca, propuesta admisible, equivalencia, confirmación, revalidación y conservación del cambio e histórico exigible, sin fusionar identidades o reasignar relaciones.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita modificar datos comunes de una Persona existente, precisa propuesta y fundamento y confirma o descarta la propuesta bajo facultad específica.

**Partición Sistema — Documentation exacta:**

> Representa la autorización, recuperación de Persona y contexto, comprobación de identidad y propuesta, equivalencia, presentación y revalidación, conservación exigible y comunicación del resultado real sin alterar otras actuaciones.

## 2. Nodos y recorrido canónico

Referencias auxiliares fuera de Name y Documentation UML.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud de corrección o actualización de datos comunes de una Persona existente. | N02 — Solicitar modificación de datos de Persona |
| N02 | Gestor · Action | Solicitar modificación de datos de Persona | Identifica la Persona y el contexto y solicita corregir o actualizar información común sin sustituir a la persona física o reasignar sus relaciones. | N03 — Determinar contexto y autorización |
| N03 | Sistema · Action | Determinar contexto y autorización | Determina identidad de acceso, actuación, Persona, datos y ámbito y autorización efectiva; la condición de Gestor no concede acceso universal. | N04 — ¿Está autorizada la modificación solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la modificación solicitada? | Comprueba facultad específica sobre actuación, Persona, datos y ámbito antes de recuperar o presentar información protegida. | [sí] N05 — Recuperar Persona y antecedentes permitidos; [no] N24 — Reunir impedimentos previos |
| N05 | Sistema · Action | Recuperar Persona y antecedentes permitidos | Recupera información común conservada y contexto e histórico pertinentes dentro de autorización, manteniendo identidad y relaciones de Persona sin exigir cuenta o especialización previa. | N06 — ¿Puede identificarse inequívocamente la Persona y su contexto? |
| N06 | Sistema · Decision Node | ¿Puede identificarse inequívocamente la Persona y su contexto? | Comprueba recuperación e interpretación suficientes de la misma persona física y contexto; ausencia, conflicto o ambigüedad esenciales no autorizan seleccionar otra identidad o duplicarla. | [sí] N07 — Precisar propuesta y fundamento del cambio; [no] N24 — Reunir impedimentos previos |
| N07 | Gestor · Action | Precisar propuesta y fundamento del cambio | Precisa datos comunes que propone corregir o actualizar, fundamento y alcance pertinentes según fuentes responsables, sin imponer datos obligatorios universales o modificar otras actuaciones. | N08 — Valorar propuesta, identidad e histórico |
| N08 | Sistema · Action | Valorar propuesta, identidad e histórico | Comprueba suficiencia, admisibilidad, correspondencia con la misma persona física e histórico preservable; coincidencia de nombre, documento o contacto no basta ni habilita fusión o sustitución. | N09 — ¿Es admisible la propuesta para la misma Persona? |
| N09 | Sistema · Decision Node | ¿Es admisible la propuesta para la misma Persona? | Comprueba propuesta compatible con identidad física, información común admitida y significado histórico; conflicto o indeterminación esenciales impiden el cambio sin reasignar relaciones. | [sí] N10 — ¿Está conservado de forma equivalente el resultado pretendido?; [no] N24 — Reunir impedimentos previos |
| N10 | Sistema · Decision Node | ¿Está conservado de forma equivalente el resultado pretendido? | Comprueba equivalencia íntegra de propuesta, datos, fundamento pertinente y alcance para la misma Persona; coincidencia parcial no justifica reconocer resultado completo. | [sí] N20 — Revalidar equivalencia y autorización de respuesta; [no] N11 — Presentar cambios y efectos para confirmación |
| N11 | Sistema · Action | Presentar cambios y efectos para confirmación | Presenta información anterior pertinente, propuesta, fundamento y efectos del cambio común para confirmar, sin afirmar rectificación de documentos o hechos anteriores. | N12 — ¿Confirma la propuesta presentada? |
| N12 | Gestor · Decision Node | ¿Confirma la propuesta presentada? | El Gestor confirma o descarta la propuesta concreta presentada; no confirmación impide aplicarla. | [sí] N13 — Revalidar propuesta, identidad y autorización; [no] N23 — Comunicar propuesta no confirmada |
| N13 | Sistema · Action | Revalidar propuesta, identidad y autorización | Revalida autorización, misma Persona, información anterior, fundamento, condiciones e histórico de la propuesta confirmada antes de aplicar; no usa esa confirmación para otra propuesta. | N14 — ¿Sigue siendo aplicable la propuesta confirmada? |
| N14 | Sistema · Decision Node | ¿Sigue siendo aplicable la propuesta confirmada? | Comprueba vigencia conjunta de facultad, identidad, datos anteriores y condiciones de la propuesta antes de intentar conservar el cambio; cambio esencial impide usar la propuesta anterior. | [sí] N15 — Conservar modificación e histórico exigible; [no] N24 — Reunir impedimentos previos |
| N15 | Sistema · Action | Conservar modificación e histórico exigible | Conserva cambio real, datos comunes resultantes, alcance, fundamento, actor u origen y Fechas e histórico exigibles; mantiene identidad y relaciones sin reescribir hechos anteriores ni presuponer atomicidad técnica. | N16 — ¿Está comprobada la conservación exigible? |
| N16 | Sistema · Decision Node | ¿Está comprobada la conservación exigible? | Comprueba cambio y datos resultantes, fundamento, alcance e histórico y trazabilidad realmente exigibles; parcialidad, fallo o indeterminación no acreditan modificación completa. | [sí] N17 — Comunicar modificación conservada; [no] N18 — Delimitar conservación y límites conocidos |
| N17 | Sistema · Action | Comunicar modificación conservada | Comunica corrección o actualización conservada y alcance para la misma Persona, sin afirmar cambio de contacto, función, participación, documentación o acceso. | N27 — Fin |
| N18 | Sistema · Action | Delimitar conservación y límites conocidos | Determina alcance real tras intentar conservar, incluidos cambios conocidos y obligaciones no satisfechas o indeterminadas, sin suponer ausencia de efectos o rollback. | N19 — Comunicar resultado limitado de conservación |
| N19 | Sistema · Action | Comunicar resultado limitado de conservación | Comunica hechos y límites conocidos del intento sin éxito íntegro, repetición automática o reversión supuestos; no lo equipara a impedimento previo. | N27 — Fin |
| N20 | Sistema · Action | Revalidar equivalencia y autorización de respuesta | Revalida facultad, misma Persona y equivalencia vigente de datos y alcance antes de reconocerla, sin aplicar otro cambio ficticio. | N21 — ¿Puede reconocerse el resultado equivalente vigente? |
| N21 | Sistema · Decision Node | ¿Puede reconocerse el resultado equivalente vigente? | Comprueba autorización de respuesta y equivalencia íntegra vigente para la misma Persona; si no pueden sostenerse impide concluir equivalencia y no aplica propuesta. | [sí] N22 — Comunicar equivalencia sin nuevo cambio; [no] N24 — Reunir impedimentos previos |
| N22 | Sistema · Action | Comunicar equivalencia sin nuevo cambio | Comunica resultado pretendido ya conservado de forma íntegramente equivalente y vigente, sin afirmar nueva modificación de datos comunes. | N27 — Fin |
| N23 | Sistema · Action | Comunicar propuesta no confirmada | Comunica propuesta no aplicada por no confirmación, sin afirmar baja, reversión o modificación de Persona. | N27 — Fin |
| N24 | Sistema · Merge Node | Reunir impedimentos previos | Reúne alternativamente facultad insuficiente, identidad o contexto no interpretables, propuesta inadmisible y revalidación insuficiente, sin sincronizar recorridos concurrentes. | N25 — Conservar motivo permitido del impedimento |
| N25 | Sistema · Action | Conservar motivo permitido del impedimento | Conserva motivo y trazabilidad permitidos y exigibles sin aplicar propuesta o revelar datos protegidos; límites conocidos se incluyen en respuesta. | N26 — Comunicar modificación impedida |
| N26 | Sistema · Action | Comunicar modificación impedida | Comunica impedimento permitido y límites conocidos sin aplicar propuesta, reconocer equivalencia no comprobada o exponer información fuera de autorización. | N27 — Fin |
| N27 | Sistema · Activity Final Node | Fin | Finaliza con modificación conservada, equivalencia sin cambio, no confirmación, impedimento previo o conservación limitada comunicados, manteniendo la misma Persona física y el significado histórico sin alterar otras actuaciones. | Sin salida |

## 3. Flujos y convergencias

| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar modificación de datos de Persona | Sin guarda |
| N02 — Solicitar modificación de datos de Persona | N03 — Determinar contexto y autorización | Sin guarda |
| N03 — Determinar contexto y autorización | N04 — ¿Está autorizada la modificación solicitada? | Sin guarda |
| N04 — ¿Está autorizada la modificación solicitada? | N05 — Recuperar Persona y antecedentes permitidos | sí |
| N04 — ¿Está autorizada la modificación solicitada? | N24 — Reunir impedimentos previos | no |
| N05 — Recuperar Persona y antecedentes permitidos | N06 — ¿Puede identificarse inequívocamente la Persona y su contexto? | Sin guarda |
| N06 — ¿Puede identificarse inequívocamente la Persona y su contexto? | N07 — Precisar propuesta y fundamento del cambio | sí |
| N06 — ¿Puede identificarse inequívocamente la Persona y su contexto? | N24 — Reunir impedimentos previos | no |
| N07 — Precisar propuesta y fundamento del cambio | N08 — Valorar propuesta, identidad e histórico | Sin guarda |
| N08 — Valorar propuesta, identidad e histórico | N09 — ¿Es admisible la propuesta para la misma Persona? | Sin guarda |
| N09 — ¿Es admisible la propuesta para la misma Persona? | N10 — ¿Está conservado de forma equivalente el resultado pretendido? | sí |
| N09 — ¿Es admisible la propuesta para la misma Persona? | N24 — Reunir impedimentos previos | no |
| N10 — ¿Está conservado de forma equivalente el resultado pretendido? | N20 — Revalidar equivalencia y autorización de respuesta | sí |
| N10 — ¿Está conservado de forma equivalente el resultado pretendido? | N11 — Presentar cambios y efectos para confirmación | no |
| N11 — Presentar cambios y efectos para confirmación | N12 — ¿Confirma la propuesta presentada? | Sin guarda |
| N12 — ¿Confirma la propuesta presentada? | N13 — Revalidar propuesta, identidad y autorización | sí |
| N12 — ¿Confirma la propuesta presentada? | N23 — Comunicar propuesta no confirmada | no |
| N13 — Revalidar propuesta, identidad y autorización | N14 — ¿Sigue siendo aplicable la propuesta confirmada? | Sin guarda |
| N14 — ¿Sigue siendo aplicable la propuesta confirmada? | N15 — Conservar modificación e histórico exigible | sí |
| N14 — ¿Sigue siendo aplicable la propuesta confirmada? | N24 — Reunir impedimentos previos | no |
| N15 — Conservar modificación e histórico exigible | N16 — ¿Está comprobada la conservación exigible? | Sin guarda |
| N16 — ¿Está comprobada la conservación exigible? | N17 — Comunicar modificación conservada | sí |
| N16 — ¿Está comprobada la conservación exigible? | N18 — Delimitar conservación y límites conocidos | no |
| N18 — Delimitar conservación y límites conocidos | N19 — Comunicar resultado limitado de conservación | Sin guarda |
| N20 — Revalidar equivalencia y autorización de respuesta | N21 — ¿Puede reconocerse el resultado equivalente vigente? | Sin guarda |
| N21 — ¿Puede reconocerse el resultado equivalente vigente? | N22 — Comunicar equivalencia sin nuevo cambio | sí |
| N21 — ¿Puede reconocerse el resultado equivalente vigente? | N24 — Reunir impedimentos previos | no |
| N24 — Reunir impedimentos previos | N25 — Conservar motivo permitido del impedimento | Sin guarda |
| N25 — Conservar motivo permitido del impedimento | N26 — Comunicar modificación impedida | Sin guarda |
| N17 — Comunicar modificación conservada | N27 — Fin | Sin guarda |
| N19 — Comunicar resultado limitado de conservación | N27 — Fin | Sin guarda |
| N22 — Comunicar equivalencia sin nuevo cambio | N27 — Fin | Sin guarda |
| N23 — Comunicar propuesta no confirmada | N27 — Fin | Sin guarda |
| N26 — Comunicar modificación impedida | N27 — Fin | Sin guarda |

Comprobar 27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas. Cada Action con una entrada y una salida. Ocho decisiones con una entrada y salidas sí/no excluyentes. N24 reúne cinco impedimentos alternativos; no Fork/Join. Cinco comunicaciones terminales al mismo Fin; todos los nodos alcanzables y con recorrido hasta Fin. Sin bucle automático.

## 4. Correspondencia y aceptación

CU-087 §7 pasos 1–3: N02–N06; pasos 4–6: N07–N10; pasos 7–9: N11–N14; pasos 10–12: N15–N17. A1: N20–N22; A2: N23; E1–E4: N24–N26; E5: N18–N19.

N08/N09 comprueban correspondencia con la misma persona física como parte de admisibilidad; semejanza de nombre/documento/contacto no prueba identidad. N13/N14 y N20/N21 revalidan Persona, datos y autorización antes de cambio o equivalencia. No confirmación/impedimento previo no aplican propuesta; límites posteriores no garantizan ausencia de efectos. Cinco desenlaces sin fusión, sustitución, reasignación o rectificación automática de otros hechos.

## 5. Estado y pendientes

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.344 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales conocidos en este alcance; futura vista temática CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.342. Sin pendientes esenciales conocidos; esta fase se guarda antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste (estados de fases anteriores):**

**Primer contraste material 2026-10-24 (§26.341): una guarda pendiente.** Inspeccionados visualmente **DA-086 — Modificar los datos de una Persona.jpg** y estructuralmente **fav(20261024-163040).xmi** frente a fuente y guía. Coinciden **27 nodos, dos particiones y 34 flujos**. Nombres, tipos y marcadores, pertenencias, Documentation del diagrama, particiones y los 27 nodos —incluida Fin—, y extremos semánticos/gráficos conformes. Se conservan ocho decisiones y un Merge; hay **15 guardas de las 16 previstas**.

**Único ajuste en Visual Paradigm:** añadir **Guard = sí** al Control Flow desde **N21 — ¿Puede reconocerse el resultado equivalente vigente?** hasta **N22 — Comunicar equivalencia sin nuevo cambio**. Los extremos son correctos; el flujo existe, pero su guarda está vacía en el XMI y ausente en la imagen. Mantener la rama no hacia N24 — Reunir impedimentos previos. No crear otro flujo ni cambiar el recorrido.

La imagen muestra nombres completos y permite seguir modificación, equivalencia, no confirmación, impedimentos y conservación limitada. N24 reúne cinco impedimentos alternativos; cinco comunicaciones terminales llegan al mismo Fin. Actions con una entrada y una salida; puentes distinguen cruces y conexiones, sin bucle o sincronización impuestos. No otros ajustes materiales detectados.

CU-087, DA-086 y ambas guías mantienen **0.1 — En elaboración**. Contraste material abierto hasta comprobar la guarda en imagen/XMI corregidos; revisión formal/global y primera consolidación posteriores. No cambio de fuente funcional, Documentation o conexiones. Futura vista CU independiente; sin DS adicional reservado.

**Contraste material cerrado 2026-10-24 (§26.342):** inspeccionados visualmente **DA-086 — Modificar los datos de una Persona(1).jpg** y estructuralmente **fav(20261024-163309).xmi** frente a fuente y guía. La guarda **sí** en **N21 — ¿Puede reconocerse el resultado equivalente vigente? → N22 — Comunicar equivalencia sin nuevo cambio** aparece en imagen y XMI. Resuelto el único ajuste de §26.341.

Coinciden **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Nombres, tipos y marcadores, pertenencias, Documentation del diagrama, particiones y los 27 nodos —incluido Fin—, guardas y extremos semánticos/gráficos conformes. Sin diferencias materiales pendientes en Visual Paradigm.

La imagen permite seguir modificación, equivalencia revalidada, no confirmación, impedimentos y conservación limitada. N24 reúne cinco impedimentos alternativos y cinco comunicaciones terminales llegan al mismo Fin. Nombres completos, guardas legibles y cruces con puentes diferenciados de conexiones; Actions con una entrada y una salida, sin bucles o sincronización impuestos. El modelo mantiene la misma Persona física y el significado histórico sin ejecutar otras actuaciones.

CU-087, DA-086 y ambas guías mantienen **0.1 — En elaboración**. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18, con fase En revisión guardada antes de primera consolidación. Futura materialización y contraste de vista CU independientes; no acreditados por el DA. Sin DS adicional reservado.

**0.1 — En elaboración.** Contraste material cerrado (§26.342), sin diferencias pendientes en Visual Paradigm. Revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y primera consolidación pendientes; esta última requiere fase En revisión guardada. Futura vista CU y contraste independientes.

Guía DA (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-086-Implementacion-Visual-Paradigm.md`). Documentation de Fin verificable en XMI sin exigir visibilidad en imagen; XMI no sustituye revisión visual.

## 6. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU-087, RN/RF y dominio identificados; necesidad de controles/desenlaces y nivel funcional o conceptual coherentes, histórico sólo apoyo. |
| 7–10 | Conforme | 27 nodos con significado, granularidad y Documentation; guía secuencial con copia exacta junto a cada elemento. |
| 11–16 | Conforme | Ocho decisiones y 16 guardas sí/no excluyentes. Identidad, admisibilidad, equivalencia, confirmación y revalidaciones con fundamento; N24 Merge de cinco impedimentos alternativos. |
| 17 | No aplicable | Sin concurrencia que justifique Fork/Join. |
| 18–24 | Conforme | Convergencia alternativa y particiones Gestor/Sistema claras; sin clases, servicios o participantes nuevos. E1–E5 representadas. |
| 25 | Conforme | No confirmación de propuesta N12 → N23 diferenciada de impedimentos y fallos posteriores; no equivale a baja de Persona o reversión. |
| 26 | No aplicable | Sin interrupción UML específica exigida en el alcance. |
| 27–31 | Conforme | N15/N16 separan intento de conservación de modificación completa; N18/N19 comunica límites sin rollback. N20/N21 revalida equivalencia; N23 no aplica propuesta. Sin cambiar otras actuaciones o introducir diseño técnico. |
| 32–34 | Conforme | Fuentes trazables; guía con propietario Activity, partición, tipo, nombre y Documentation. 34 flujos con extremos disponibles y tres comprobaciones progresivas. |
| 35 | Conforme | Imagen §26.342: nombres completos, ocho decisiones, ramas y cinco comunicaciones a Fin legibles; puentes distinguen cruces de conexiones. |
| 36 | No aplicable | Sin notas UML que sustituyan comportamiento. |
| 37–40 | Conforme | Imagen y fav(20261024-163309).xmi en §26.342: nodos, tipos/marcadores, pertenencias, Documentation, guardas y extremos semánticos/gráficos coinciden. Fin documentado y guarda sí N21 → N22 corregida. |
| 41–43 | Conforme | DA aclara controles, equivalencia/no confirmación y límites; identificador/rutas estables e inventario de familia actualizado. |

**Balance:** 43 criterios, 40 conformes y tres no aplicables (17/26/36).

**Veinte comprobaciones específicas:**

1. Conforme: Gestor canónico con facultad de actuación, Persona, datos y ámbito.
2. Conforme: Persona física existente sin exigir Alumno, Instructor o Usuario previos.
3. Conforme: Referencia recuperada e identidad inequívoca antes de admitir propuesta.
4. Conforme: Datos comunes admitidos y fundamento pertinentes sin catálogo técnico u obligación universal de documento/contacto/cuenta.
5. Conforme: Cambiar un dato identificativo no sustituye a la persona física representada.
6. Conforme: Semejanza de nombre, documento o contacto no prueba identidad.
7. Conforme: Conflicto o indeterminación esenciales impiden, sin fusión, duplicación o reasignación.
8. Conforme: Equivalencia íntegra de información y alcance sin modificación ficticia.
9. Conforme: Equivalencia revalidada antes de comunicar; guarda sí N21 → N22 conforme.
10. Conforme: Propuesta y efectos presentados antes de confirmar.
11. Conforme: No confirmación conserva propuesta no aplicada, distinta de fallo posterior.
12. Conforme: Propuesta confirmada revalidada con autorización, Persona, datos anteriores, fundamento y condiciones.
13. Conforme: Cambio esencial no permite aplicar otro resultado con confirmación previa.
14. Conforme: Conservación real de cambio, datos resultantes, alcance, actor/origen, Fechas e histórico exigibles.
15. Conforme: Parcialidad o incertidumbre no acreditan modificación íntegra, ausencia de efectos o reversión.
16. Conforme: Información común vigente utilizable sin duplicación en especializaciones o congelación universal de vistas.
17. Conforme: Hechos y documentación anteriores no reinterpretados o rectificados automáticamente desde datos actuales.
18. Conforme: Contacto, Documento/Enlace, especializaciones, participaciones, vínculo Usuario y seguridad mantienen objetivos propios.
19. Conforme: Entrada contextual no completa ni autoriza el trabajo de origen; sin autoservicio general por analogía con CU-082.
20. Conforme: Histórico independiente de Auditoria, cuya consulta sigue exclusivamente administrativa; sin versionado físico o carga técnica impuestos.


**Fuentes contrastadas:** RN-PER-003/RF-PER-003 y RN-PER-001/002, RF-PER-001/002; RN-SEG-001/004, RN-AUD-001/002/003 y RN-CAL-001/002 pertinentes; DOM-003 §§5.1/5.2. CU-075 conserva alta y frontera de edición, CU-082 contacto y CU-074 acceso; ningún Actor/modelo consolidado cambia. Antecedente Relaciones_Unificadas, Clase 33 §§6.1–6.5, contrastado en §26.339 sólo como apoyo; no procedimiento completo antiguo, atributos, obligaciones o personas jurídicas importados. CU-000 §§9.4/9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. Sin nuevo PRC/RN/RF o consolidación global implícita de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna, coherencia con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios: facultad insuficiente, Persona no recuperable o ambigua, datos identificativos corregibles de la misma persona, propuesta insuficiente/conflictiva, equivalencia vigente/no vigente, confirmación/no confirmación, cambio esencial antes de aplicar, modificación comprobada y conservación parcial/fallida/indeterminada, entrada contextual y usos actuales/históricos. Sin contradicción esencial conocida; no revisión universal de enlaces históricos o externos ajenos al conjunto.

**Revisión formal y global 2026-10-24 (§26.343):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 40 conformes y tres no aplicables (17/26/36)**. Criterio DA 25 conforme por no confirmación voluntaria diferenciada de fallos. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.342; sin cambios de nombres, Documentation, guardas o conexiones.

CU-087, DA-086 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-24 (§26.344):** CU-087, DA-086 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.343), contraste material cerrado (§26.342) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36), con criterio 25 conforme por no confirmación diferenciada de fallos. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin pendientes esenciales conocidos en el alcance consolidado.

Actor **Gestor** bajo facultad específica de actuación, Persona, datos y ámbito. Corrección o actualización de datos comunes de la misma persona física, conservando identidad y relaciones. Cinco desenlaces: modificación conservada, equivalencia sin cambio, no confirmación, impedimento previo y conservación limitada. Se mantienen **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Sin cambios de nombres, Documentation, guardas o conexiones respecto de imagen corregida y fav(20261024-163309).xmi; guarda sí N21 → N22 y Documentation de Fin conformes.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido o DS adicional reservado. No alta, fusión, sustitución de identidad o reasignación de relaciones; contacto, documentación, especializaciones, participaciones y seguridad mantienen sus objetivos propios. Los datos vigentes son reutilizables sin duplicación en especializaciones; hechos anteriores conservan su significado sin rectificación automática o reconstrucción desde valores actuales. Auditoria sigue consultable exclusivamente por Administrador del Sistema.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas revisados conforme a ARQ-000 §21.18. RN-PER-003/RF-PER-003 y RN-PER-001/002, RF-PER-001/002, RN-SEG-001/004, RN-AUD-001/002/003, RN-CAL-001/002 pertinentes y DOM-003 §§5.1/5.2 permanecen compatibles; fronteras CU-075, CU-082 y CU-074 preservadas. Gestor con facultad específica, identidad física inequívoca y propuesta sustentada; semejanza de datos no prueba identidad. Equivalencia y propuesta confirmada revalidadas antes de respuesta o cambio; no confirmación e impedimento previo no aplican propuesta. Conservación exigible comprobada antes de modificación completa, con parcialidad/fallo/indeterminación diferenciados sin rollback o repetición automática supuestos. Histórico independiente de Auditoria, sin atributos, validaciones antiguas o versionado físico universal impuestos. Sin contradicción esencial conocida; fuente, cabeceras, guías e índices coordinados. Primera versión 1.0 conforme a NOM-001 §14.4.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
