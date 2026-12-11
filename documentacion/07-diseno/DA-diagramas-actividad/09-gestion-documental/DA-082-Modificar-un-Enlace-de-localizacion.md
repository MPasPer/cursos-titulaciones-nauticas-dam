# DA-082 — Modificar un Enlace de localización

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-082 — Modificar un Enlace de localización.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-082 — Modificar un Enlace de localización |
| **Identificador** | DA-082 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-22 |
| **Última revisión** | 2026-10-22 |
| **Descripción** | Representa la modificación autorizada de un Enlace existente mediante recuperación y correspondencia contextual, propuesta admisible, equivalencia, confirmación, revalidación y conservación del cambio e histórico exigible, sin sustituir el recurso o reasignar el elemento asociado. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · CU-057 · CU-055 · CU-056 · CU-013 · CU-083 · DA-082 |
| **Dependencias** | RF-DOC-009/013 · RN-DOC-010/011/014/016/017 · RN-SEG-001 · RN-AUD-001/002/003 · RN-CFG-009 |
| **Palabras clave** | Enlace, localización, recurso, elemento asociado, Gestor, correspondencia, histórico |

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

Nivel funcional o conceptual de [CU-083](../../../05-casos-uso/CU-16-gestion-documental/CU-083-Modificar-un-Enlace-de-localizacion.md).

Gestor canónico de gestión ordinaria según CU-000 §9.5 bis, bajo autorización efectiva de actuación, Enlace y elemento asociado. Su condición no concede permiso universal ni acceso al recurso externo. No se exige Administrador del Sistema ni se propaga por analogía el Actor Usuario de modificación de contactos.

**Documentation exacta del diagrama:**

> Representa la modificación autorizada de un Enlace existente mediante recuperación y correspondencia contextual, propuesta admisible, equivalencia, confirmación, revalidación y conservación del cambio e histórico exigible, sin sustituir el recurso o reasignar el elemento asociado.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita modificar la localización de un Enlace existente, precisa la propuesta para el mismo recurso y la confirma o descarta bajo autorización efectiva.

**Partición Sistema — Documentation exacta:**

> Representa la autorización, recuperación del Enlace y su contexto, comprobación de correspondencia, suficiencia y función, presentación y revalidación de propuesta, conservación exigible y comunicación de alcance real.

## 2. Nodos y recorrido canónico

Referencias auxiliares fuera de Name y Documentation UML.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud de modificación de localización de un Enlace existente. | N02 — Solicitar modificación del Enlace |
| N02 | Gestor · Action | Solicitar modificación del Enlace | Identifica el Enlace y su contexto y solicita actualizar la localización del mismo recurso, sin reasignar el elemento asociado. | N03 — Determinar contexto y autorización |
| N03 | Sistema · Action | Determinar contexto y autorización | Determina identidad de acceso, actuación, Enlace y elemento asociado y autorización efectiva; la condición de Gestor no concede acceso universal o al recurso externo. | N04 — ¿Está autorizada la modificación solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la modificación solicitada? | Comprueba facultad de modificación de referencia y elemento asociado antes de recuperar o presentar información protegida. | [sí] N05 — Recuperar Enlace y contexto pertinente; [no] N24 — Reunir impedimentos previos |
| N05 | Sistema · Action | Recuperar Enlace y contexto pertinente | Recupera referencia anterior, identidad del Enlace, elemento asociado, recurso referido, función, Tipo y usos históricos pertinentes según modalidad y finalidad. | N06 — ¿Puede interpretarse el Enlace y su contexto? |
| N06 | Sistema · Decision Node | ¿Puede interpretarse el Enlace y su contexto? | Comprueba que referencia existente, elemento asociado, recurso referido y contexto pueden interpretarse suficientemente; un fallo no autoriza elegir otra instancia. | [sí] N07 — Precisar propuesta de localización; [no] N24 — Reunir impedimentos previos |
| N07 | Gestor · Action | Precisar propuesta de localización | Precisa nueva referencia del mismo recurso y clasificación funcional principal cuando proceda, sin sustituir recurso, reasignar o crear elementos. | N08 — Valorar correspondencia, propuesta e histórico |
| N08 | Sistema · Action | Valorar correspondencia, propuesta e histórico | Comprueba conjuntamente suficiencia, correspondencia con el mismo recurso, función, Tipo e histórico preservable; URL o nombre semejantes no acreditan identidad ni se exige verificación remota universal. | N09 — ¿Es admisible la propuesta para el mismo Enlace y recurso? |
| N09 | Sistema · Decision Node | ¿Es admisible la propuesta para el mismo Enlace y recurso? | Comprueba propuesta compatible con identidad, único elemento asociado, mismo recurso, clasificación y usos históricos; ambigüedad esencial o sustitución del recurso impiden modificar esta referencia. | [sí] N10 — ¿Está conservado de forma equivalente el resultado pretendido?; [no] N24 — Reunir impedimentos previos |
| N10 | Sistema · Decision Node | ¿Está conservado de forma equivalente el resultado pretendido? | Comprueba equivalencia íntegra de Enlace, elemento asociado, recurso, función, localización y condiciones pertinentes; coincidencia de ruta o etiqueta no basta. | [sí] N20 — Revalidar equivalencia y autorización de respuesta; [no] N11 — Presentar cambios y efectos para confirmación |
| N11 | Sistema · Action | Presentar cambios y efectos para confirmación | Presenta referencia anterior, propuesta de localización y clasificación si cambia, y efectos pertinentes para confirmación, sin afirmar acceso o validez probatoria. | N12 — ¿Confirma la propuesta presentada? |
| N12 | Gestor · Decision Node | ¿Confirma la propuesta presentada? | El Gestor confirma o descarta la propuesta concreta presentada; no confirmación impide aplicarla. | [sí] N13 — Revalidar propuesta, correspondencia y autorización; [no] N23 — Comunicar propuesta no confirmada |
| N13 | Sistema · Action | Revalidar propuesta, correspondencia y autorización | Revalida autorización, Enlace, elemento asociado, correspondencia del mismo recurso, clasificación y propuesta confirmada antes de aplicar; no utiliza una confirmación para otro resultado. | N14 — ¿Sigue siendo aplicable la propuesta confirmada? |
| N14 | Sistema · Decision Node | ¿Sigue siendo aplicable la propuesta confirmada? | Comprueba vigencia conjunta de autorización, contexto, correspondencia, propuesta e histórico antes de intentar conservar el cambio de localización. | [sí] N15 — Conservar modificación e histórico exigible; [no] N24 — Reunir impedimentos previos |
| N15 | Sistema · Action | Conservar modificación e histórico exigible | Conserva localización resultante, clasificación cuando proceda, cambio y fundamento histórico y trazabilidad exigibles, sin reescribir otras referencias, evidencias o conclusiones; no presupone atomicidad técnica. | N16 — ¿Está comprobada la conservación exigible? |
| N16 | Sistema · Decision Node | ¿Está comprobada la conservación exigible? | Comprueba resultado y conservación del cambio, histórico y trazabilidad efectivamente exigibles; parcialidad, fallo o indeterminación no acreditan modificación íntegramente conservada. | [sí] N17 — Comunicar modificación conservada; [no] N18 — Delimitar conservación y límites conocidos |
| N17 | Sistema · Action | Comunicar modificación conservada | Comunica actualización conservada y alcance pertinente para el mismo Enlace, elemento asociado y recurso, sin concluir accesibilidad, validez, aceptación o cumplimiento. | N27 — Fin |
| N18 | Sistema · Action | Delimitar conservación y límites conocidos | Determina alcance conocido tras intentar conservar, incluida parte conservada, obligaciones no satisfechas o indeterminación; sin suponer ausencia de efectos o rollback. | N19 — Comunicar resultado limitado de conservación |
| N19 | Sistema · Action | Comunicar resultado limitado de conservación | Comunica alcance y límites reales del intento sin éxito íntegro ficticio, repetición automática o reversión supuesta; no lo equipara a impedimento previo. | N27 — Fin |
| N20 | Sistema · Action | Revalidar equivalencia y autorización de respuesta | Revalida autorización y vigencia de equivalencia para el mismo Enlace, elemento asociado y recurso antes de reconocerla, sin nuevo cambio ficticio. | N21 — ¿Puede reconocerse el resultado equivalente vigente? |
| N21 | Sistema · Decision Node | ¿Puede reconocerse el resultado equivalente vigente? | Comprueba autorización de respuesta y equivalencia vigente, incluida correspondencia del recurso; si no se sostienen impide concluir equivalencia y no aplica propuesta. | [sí] N22 — Comunicar equivalencia sin nuevo cambio; [no] N24 — Reunir impedimentos previos |
| N22 | Sistema · Action | Comunicar equivalencia sin nuevo cambio | Comunica que el resultado pretendido ya estaba íntegramente conservado de forma equivalente y vigente, sin afirmar nueva modificación de referencia. | N27 — Fin |
| N23 | Sistema · Action | Comunicar propuesta no confirmada | Comunica que la propuesta no se ha aplicado por no confirmación, sin afirmar retirada, reversión o modificación del Enlace. | N27 — Fin |
| N24 | Sistema · Merge Node | Reunir impedimentos previos | Reúne alternativamente autorización insuficiente, contexto no interpretable, propuesta o correspondencia inadmisibles y revalidación insuficiente, sin sincronizar recorridos concurrentes. | N25 — Conservar motivo permitido del impedimento |
| N25 | Sistema · Action | Conservar motivo permitido del impedimento | Conserva motivo y trazabilidad permitidos y exigibles del impedimento sin aplicar propuesta o revelar información protegida; límites conocidos se incluyen en respuesta. | N26 — Comunicar modificación impedida |
| N26 | Sistema · Action | Comunicar modificación impedida | Comunica motivo permitido y límites conocidos sin aplicar propuesta, reconocer equivalencia no comprobada o exponer referencias fuera de autorización. | N27 — Fin |
| N27 | Sistema · Activity Final Node | Fin | Finaliza con modificación conservada, equivalencia sin cambio, no confirmación, impedimento previo o conservación limitada comunicados, sin sustituir el recurso o reinterpretar usos históricos. | Sin salida |

## 3. Flujos y convergencias

| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar modificación del Enlace | Sin guarda |
| N02 — Solicitar modificación del Enlace | N03 — Determinar contexto y autorización | Sin guarda |
| N03 — Determinar contexto y autorización | N04 — ¿Está autorizada la modificación solicitada? | Sin guarda |
| N04 — ¿Está autorizada la modificación solicitada? | N05 — Recuperar Enlace y contexto pertinente | sí |
| N04 — ¿Está autorizada la modificación solicitada? | N24 — Reunir impedimentos previos | no |
| N05 — Recuperar Enlace y contexto pertinente | N06 — ¿Puede interpretarse el Enlace y su contexto? | Sin guarda |
| N06 — ¿Puede interpretarse el Enlace y su contexto? | N07 — Precisar propuesta de localización | sí |
| N06 — ¿Puede interpretarse el Enlace y su contexto? | N24 — Reunir impedimentos previos | no |
| N07 — Precisar propuesta de localización | N08 — Valorar correspondencia, propuesta e histórico | Sin guarda |
| N08 — Valorar correspondencia, propuesta e histórico | N09 — ¿Es admisible la propuesta para el mismo Enlace y recurso? | Sin guarda |
| N09 — ¿Es admisible la propuesta para el mismo Enlace y recurso? | N10 — ¿Está conservado de forma equivalente el resultado pretendido? | sí |
| N09 — ¿Es admisible la propuesta para el mismo Enlace y recurso? | N24 — Reunir impedimentos previos | no |
| N10 — ¿Está conservado de forma equivalente el resultado pretendido? | N20 — Revalidar equivalencia y autorización de respuesta | sí |
| N10 — ¿Está conservado de forma equivalente el resultado pretendido? | N11 — Presentar cambios y efectos para confirmación | no |
| N11 — Presentar cambios y efectos para confirmación | N12 — ¿Confirma la propuesta presentada? | Sin guarda |
| N12 — ¿Confirma la propuesta presentada? | N13 — Revalidar propuesta, correspondencia y autorización | sí |
| N12 — ¿Confirma la propuesta presentada? | N23 — Comunicar propuesta no confirmada | no |
| N13 — Revalidar propuesta, correspondencia y autorización | N14 — ¿Sigue siendo aplicable la propuesta confirmada? | Sin guarda |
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

CU-083 §7 pasos 1–3: N02–N06; pasos 4–6: N07–N10; pasos 7–9: N11–N14; pasos 10–12: N15–N17. A1: N20–N22; A2: N23; E1–E4: N24–N26; E5: N18–N19.

N08/N09 comprueban correspondencia con el mismo recurso como parte de admisibilidad conjunta; no se sustituye por semejanza de URL o verificación técnica universal. N13/N14 y N20/N21 revalidan correspondencia y autorización antes de cambio o equivalencia. No confirmación/impedimento previo no aplican propuesta; límite posterior no garantiza ausencia de cambios. Cinco desenlaces diferenciados sin mover recursos o reescribir evidencias.

## 5. Estado y pendientes

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.320 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales conocidos en este alcance; futura vista temática CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.318. Sin pendientes esenciales conocidos; fase diferenciada que debe guardarse antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste:**

**0.1 — En elaboración.** Comprobación documental inicial realizada. Construcción/contraste visual y XMI del DA cerrados (§26.318); revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18 pendientes. Primera consolidación requiere fase En revisión guardada. Futura vista temática CU y su contraste independientes; modelo DA construido y contrastado; no se declara materialización de los elementos CU.

Guía DA (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-082-Implementacion-Visual-Paradigm.md`). Documentation de Fin verificable en XMI sin exigir visibilidad en imagen; XMI no sustituye revisión visual.

**Contraste material cerrado 2026-10-22 (§26.318).** Abiertos e inspeccionados visualmente **DA-082 — Modificar un Enlace de localización.jpg** y estructuralmente **fav(6).xmi** frente a fuente y guía, pese al aviso inicial de ruta inexistente. Coinciden **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Nombres, tipos y marcadores de decisión/convergencia, pertenencias, Documentation del diagrama/particiones/nodos, guardas y extremos semánticos y gráficos conformes. Documentation de Fin comprobada en XMI sin exigir visibilidad en imagen.

Imagen legible: Gestor/Sistema, decisiones con ramas sí/no, equivalencia separada de modificación, no confirmación distinta de impedimentos previos y límites de conservación. N24 reúne cinco impedimentos alternativos; cinco comunicaciones terminales llegan al mismo Fin. Cada Action tiene una entrada y una salida; cruces con puentes diferenciados de conexiones, sin bucles o sincronización impuestos. N10 → N20 conserva Guard sí; N17 y N19 llegan directamente a Fin. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

Se mantiene Gestor autorizado; correspondencia del mismo recurso, identidad del Enlace y elemento asociado preservados. El mantenimiento de localización no implica sustitución del recurso, movimiento de bytes o reescritura de usos históricos. Sin cambios funcionales nuevos o DS adicional.

CU-083, DA-082 y guía DA mantienen **0.1 — En elaboración**. Pendientes revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y fase En revisión guardada antes de primera consolidación. Guía CU mantiene futura materialización/contraste en vista temática útil independiente; el XMI del DA no acredita Actor, Use Case o Association.

## 6. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU-083 y fuentes RN/RF identificados; nivel funcional/conceptual, sin importar procedimiento histórico automáticamente; selección §26.316 justificada. |
| 7–10 | Conforme | 27 nodos con significado y Documentation completos; 27 pasos de construcción con copia controlada junto a cada elemento. |
| 11–16 | Conforme | Ocho decisiones y 16 guardas sí/no excluyentes; correspondencia/admisibilidad, equivalencia, confirmación, revalidación y conservación; N24 Merge de cinco alternativas. |
| 17 | No aplicable | Sin concurrencia real que requiera Fork/Join. |
| 18–24 | Conforme | Convergencia alternativa y responsabilidades Gestor/Sistema claras; sin clases/actores técnicos, E1–E5 representadas. |
| 25 | Conforme | N12/no → N23 distingue propuesta no confirmada de impedimento previo y conservación parcial/fallida/indeterminada. |
| 26 | No aplicable | Sin interrupción UML específica; alternativas y excepciones terminan por recorridos explícitos. |
| 27–31 | Conforme | Intento N15 no equivale a conservación acreditada N16; N18/N19 delimitan efectos reales sin rollback supuesto. Fallo de comunicación no prueba recepción ni revierte conservación válida. |
| 32–34 | Conforme | Fuentes trazables; 27 pasos de guía, tipo, propietario, partición, nombre y Documentation adyacentes; 34 flujos al existir extremos y comprobación por bloques. |
| 35 | Conforme | Imagen inspeccionada §26.318: recorridos/guardas legibles, puentes distintos de conexiones y cinco comunicaciones hacia Fin. |
| 36 | No aplicable | Sin notas UML que sustituyan comportamiento. |
| 37–40 | Conforme | fav(6).xmi y revisión visual §26.318: nombres, tipos, marcadores, pertenencias, Documentation, guardas y extremos semánticos/gráficos coinciden. |
| 41–43 | Conforme | Diagrama aclara controles y resultados; identificador/rutas estables, existencia y estado reflejados en índice. |

**Balance:** 43 criterios, 40 conformes y tres no aplicables (17/26/36).

**Veinte comprobaciones específicas:**

1. Conforme: Gestor canónico con autorización de actuación, Enlace y elemento asociado.
2. Conforme: Condición de Gestor no concede acceso universal ni al recurso externo.
3. Conforme: Misma identidad de Enlace y exactamente un elemento asociado.
4. Conforme: Nueva ubicación corresponde al mismo recurso según modalidad y finalidad.
5. Conforme: URL, ruta, etiqueta o nombre no acreditan identidad o equivalencia por semejanza.
6. Conforme: Correspondencia esencial ambigua o recurso distinto impiden este mantenimiento.
7. Conforme: No identidad documental o clave técnica universal exigidas a cada página o carpeta.
8. Conforme: Suficiencia y función contextual con Tipo principal compatible; catálogo y jerarquía abiertos.
9. Conforme: Cambio de clasificación admisible sin reinterpretar usos anteriores.
10. Conforme: Resultado equivalente íntegro revalidado antes de reconocerlo sin cambio ficticio.
11. Conforme: Referencia anterior, propuesta y efectos pertinentes presentados para confirmación.
12. Conforme: No confirmación sin aplicar propuesta y distinta de fallo posterior.
13. Conforme: Autorización, contexto, correspondencia y propuesta revalidados antes de aplicar.
14. Conforme: Confirmación anterior no justifica aplicar otra propuesta o recurso.
15. Conforme: Resultado, cambio, fundamento histórico y trazabilidad exigibles comprobados.
16. Conforme: Conservación parcial/fallida/indeterminada comunicada con alcance real.
17. Conforme: Sin suponer rollback, ausencia de efectos tras intento o reintento automático.
18. Conforme: Histórico independiente de Auditoria; no reescritura de Documento, evidencias, acreditaciones o Resultados.
19. Conforme: Sin descarga, movimiento, copia de bytes, permiso de acceso o validez/aceptación/cumplimiento automáticos.
20. Conforme: Consulta de Auditoria sólo para Administrador del Sistema; sin proveedor externo, clases o implementación añadidos.


**Fuentes contrastadas:** RF-DOC-013 y RF-DOC-009; RN-DOC-010/011/014/016/017, RN-SEG-001, RN-AUD-001/002/003 y RN-CFG-009; DOM-003 cierre D14. Fronteras CU-057/CU-055/CU-056/CU-013 y selección §26.316 conservadas. CU-000 §§9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. Sin cambio del registro o consolidación global implícita de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** comprobados propósito, alcance, estructura, coherencia interna, coherencia con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios: Gestor autorizado o impedido, contexto no interpretable, localización nueva del mismo recurso, referencia a recurso distinto o ambiguo, Tipo inadmisible, equivalencia vigente/perdida, propuesta confirmada/no confirmada, revalidación insuficiente y conservación completa/parcial/fallida/indeterminada. Sin contradicción esencial conocida; no se declara revisión universal de rutas históricas o enlaces externos ajenos al alcance.

**Revisión formal y global 2026-10-22 (§26.319):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 40 conformes y tres no aplicables (17/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.318; no se requieren cambios de nombres, Documentation, guardas o conexiones.

CU-083, DA-082 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración** con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-22 (§26.320):** CU-083, DA-082 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.319), contraste material cerrado (§26.318) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno revisados, sin pendientes esenciales conocidos en el alcance consolidado.

Actor **Gestor** con autorización efectiva de actuación, Enlace y elemento asociado. Actualización de localización del mismo recurso, con identidad y pertenencia conservadas; correspondencia, propuesta, equivalencia sin cambio, confirmación, revalidación y conservación limitada diferenciadas. Se mantienen 27 nodos, dos particiones, 34 flujos y 16 guardas. Sin cambios de nombres, Documentation, guardas o conexiones respecto del modelo material contrastado.

Guía CU mantiene **0.1 — En elaboración** con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido o nuevo DS reservado. CU-057 conserva el registro; la actualización no ejecuta CU-055/CU-056/CU-013, sustituye el recurso o reescribe evidencias y decisiones anteriores. La consulta de Auditoria sigue exclusiva del Administrador del Sistema.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces y rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas revisados conforme a ARQ-000 §21.18. RF-DOC-013/009, RN-DOC-010/011/014/016/017, DOM-003 D14 y fronteras de CU-057/CU-055/CU-056/CU-013 permanecen compatibles. Correspondencia del mismo recurso, confirmación y revalidación previas al cambio; histórico funcional independiente de Auditoria y alcance de conservación real, sin rollback o repetición automáticos. Sin contradicción esencial conocida; cabeceras, índices, fuentes y guías coordinados. Primera versión 1.0 conforme a NOM-001 §14.4.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
