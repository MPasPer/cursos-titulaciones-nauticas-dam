# DA-081 — Modificar un dato de contacto

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-081 — Modificar un dato de contacto.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-081 — Modificar un dato de contacto |
| **Identificador** | DA-081 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-21 |
| **Última revisión** | 2026-10-22 |
| **Descripción** | Representa la modificación autorizada de un contacto existente mediante recuperación del contexto, propuesta admisible, equivalencia, confirmación, revalidación y conservación del cambio y su histórico exigible, sin reasignar la identidad o reinterpretar usos anteriores. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · CU-058 · CU-030 · CU-082 · DA-081 |
| **Dependencias** | RF-CON-001 · RN-CON-001/002/003/004 · RN-SEG-001 · RN-AUD-001/002 · RN-CFG-009 |
| **Palabras clave** | contacto, Direccion, Email, Telefono, Usuario, autorización, modificación, histórico |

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

Nivel funcional o conceptual de [CU-082](../../../05-casos-uso/CU-02-personas-contactos/CU-082-Modificar-un-dato-de-contacto.md).

El actor es Usuario: pueden intervenir Gestor, Alumno e Instructor mediante su identidad de acceso cuando dispongan de autorización efectiva para modificar el contacto y actuar sobre su elemento asociado. La condición de Usuario, el papel desempeñado o ser la Persona a la que corresponde un contacto no conceden por sí solos autorización universal o automática.

**Documentation exacta del diagrama:**

> Representa la modificación autorizada de un contacto existente mediante recuperación del contexto, propuesta admisible, equivalencia, confirmación, revalidación y conservación del cambio y su histórico exigible, sin reasignar la identidad o reinterpretar usos anteriores.

**Partición Usuario — Documentation exacta:**

> Representa al Usuario que solicita modificar un contacto, precisa la propuesta y confirma o descarta los cambios dentro de su autorización efectiva, pudiendo desempeñar funciones de Gestor, Alumno o Instructor.

**Partición Sistema — Documentation exacta:**

> Representa la autorización, recuperación y validación del contacto y su contexto, presentación y revalidación de la propuesta, conservación del resultado e histórico exigible y comunicación del alcance real.

## 2. Nodos y recorrido canónico

Referencias auxiliares fuera de Name y Documentation UML.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Usuario · Initial Node | Inicio | Inicia una solicitud de modificación de un contacto existente. | N02 — Solicitar modificación del contacto |
| N02 | Usuario · Action | Solicitar modificación del contacto | Identifica el contacto y su elemento asociado y solicita modificar el contenido pertinente, sin proponer otra identidad silenciosamente. | N03 — Determinar contexto y autorización |
| N03 | Sistema · Action | Determinar contexto y autorización | Determina identidad de acceso, contacto, elemento asociado y autorización efectiva de modificación; Usuario puede desempeñar funciones de Gestor, Alumno o Instructor sin autorización universal por ese papel. | N04 — ¿Está autorizada la modificación solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la modificación solicitada? | Comprueba autorización sobre la actuación, el contacto y el elemento asociado antes de recuperar o presentar contenido protegido. | [sí] N05 — Recuperar contacto y contexto pertinente; [no] N24 — Reunir impedimentos previos |
| N05 | Sistema · Action | Recuperar contacto y contexto pertinente | Recupera contenido, identidad, mecanismo, pertenencia, Tipo funcional y contexto histórico pertinentes de la instancia existente. | N06 — ¿Puede interpretarse el contacto y su contexto? |
| N06 | Sistema · Decision Node | ¿Puede interpretarse el contacto y su contexto? | Comprueba recuperación suficiente e identidad, mecanismo y único elemento asociado interpretables para modificar la misma instancia; un fallo no autoriza elegir otra. | [sí] N07 — Precisar propuesta de modificación; [no] N24 — Reunir impedimentos previos |
| N07 | Usuario · Action | Precisar propuesta de modificación | Precisa contenido propuesto y clasificación funcional principal cuando proceda para la misma instancia; no reasigna el elemento asociado ni transforma el mecanismo. | N08 — Valorar propuesta e histórico exigible |
| N08 | Sistema · Action | Valorar propuesta e histórico exigible | Comprueba conjuntamente información suficiente según mecanismo y función, compatibilidad, Tipo principal admisible y preservación de usos anteriores sin imponer verificación externa universal. | N09 — ¿Es admisible la propuesta para la misma instancia? |
| N09 | Sistema · Decision Node | ¿Es admisible la propuesta para la misma instancia? | Comprueba suficiencia y compatibilidad para conservar identidad, mecanismo, pertenencia y significado histórico; una instancia distinta requiere otro objetivo. | [sí] N10 — ¿Está conservado de forma equivalente el resultado pretendido?; [no] N24 — Reunir impedimentos previos |
| N10 | Sistema · Decision Node | ¿Está conservado de forma equivalente el resultado pretendido? | Comprueba equivalencia íntegra del resultado actual para la misma identidad, mecanismo, elemento asociado, clasificación y contexto; coincidencia de valores con otro contacto no basta. | [sí] N20 — Revalidar equivalencia y autorización de respuesta; [no] N11 — Presentar cambios y efectos para confirmación |
| N11 | Sistema · Action | Presentar cambios y efectos para confirmación | Presenta contenido anterior y propuesta permitidos y efectos pertinentes, incluida clasificación si cambia, sin afirmar verificación externa o alteración de usos históricos. | N12 — ¿Confirma la propuesta presentada? |
| N12 | Usuario · Decision Node | ¿Confirma la propuesta presentada? | El Usuario confirma o descarta la propuesta concreta presentada; la no confirmación impide aplicarla. | [sí] N13 — Revalidar propuesta y autorización antes de aplicar; [no] N23 — Comunicar propuesta no confirmada |
| N13 | Sistema · Action | Revalidar propuesta y autorización antes de aplicar | Revalida autorización, contacto y contexto y que la propuesta confirmada sigue siendo aplicable; no aplica un resultado distinto usando la confirmación anterior. | N14 — ¿Sigue siendo aplicable la propuesta confirmada? |
| N14 | Sistema · Decision Node | ¿Sigue siendo aplicable la propuesta confirmada? | Comprueba vigencia conjunta de autorización, identidad, pertenencia, mecanismo, propuesta e histórico antes de intentar conservar el cambio. | [sí] N15 — Conservar modificación e histórico exigible; [no] N24 — Reunir impedimentos previos |
| N15 | Sistema · Action | Conservar modificación e histórico exigible | Conserva contenido resultante, cambio, fundamento histórico y trazabilidad exigibles sin reinterpretar destinos, preferencias, comunicaciones o Resultados anteriores; no se presupone atomicidad técnica. | N16 — ¿Está comprobada la conservación exigible? |
| N16 | Sistema · Decision Node | ¿Está comprobada la conservación exigible? | Comprueba contenido resultante y conservación del cambio, fundamento histórico y trazabilidad efectivamente exigibles; parcialidad, fallo o indeterminación no acreditan éxito íntegro. | [sí] N17 — Comunicar modificación conservada; [no] N18 — Delimitar conservación y límites conocidos |
| N17 | Sistema · Action | Comunicar modificación conservada | Comunica modificación conservada y alcance pertinente, manteniendo identidad, mecanismo y elemento asociado; no acredita titularidad, consentimiento o disponibilidad ni habilita un canal. | N27 — Fin |
| N18 | Sistema · Action | Delimitar conservación y límites conocidos | Determina el alcance conocido tras el intento de conservación, incluida parte conservada o indeterminada y obligaciones no satisfechas, sin suponer rollback o ausencia de cambios. | N19 — Comunicar resultado limitado de conservación |
| N19 | Sistema · Action | Comunicar resultado limitado de conservación | Comunica alcance y límites reales del intento sin éxito íntegro ficticio, repetición automática o reversión supuesta; distingue este resultado de un impedimento previo. | N27 — Fin |
| N20 | Sistema · Action | Revalidar equivalencia y autorización de respuesta | Revalida autorización y que el resultado equivalente sigue vigente para la misma instancia antes de reconocerlo, sin aplicar modificación o generar un cambio ficticio. | N21 — ¿Puede reconocerse el resultado equivalente vigente? |
| N21 | Sistema · Decision Node | ¿Puede reconocerse el resultado equivalente vigente? | Comprueba autorización de respuesta y vigencia de la equivalencia; si no puede sostenerse, impide concluir equivalencia y no aplica la propuesta. | [sí] N22 — Comunicar equivalencia sin nuevo cambio; [no] N24 — Reunir impedimentos previos |
| N22 | Sistema · Action | Comunicar equivalencia sin nuevo cambio | Comunica que el resultado pretendido ya estaba conservado de forma equivalente y vigente, sin afirmar que se haya ejecutado una nueva modificación. | N27 — Fin |
| N23 | Sistema · Action | Comunicar propuesta no confirmada | Comunica que la propuesta no se ha aplicado por no confirmación, sin afirmar baja, reversión o cambio del contacto. | N27 — Fin |
| N24 | Sistema · Merge Node | Reunir impedimentos previos | Reúne alternativamente falta de autorización, contexto no interpretable, propuesta inadmisible o revalidación insuficiente, sin sincronizar recorridos concurrentes. | N25 — Conservar motivo permitido del impedimento |
| N25 | Sistema · Action | Conservar motivo permitido del impedimento | Conserva motivo y trazabilidad permitidos y exigibles del impedimento sin aplicar la propuesta o revelar contenido protegido; cualquier límite conocido se incluye en la respuesta. | N26 — Comunicar modificación impedida |
| N26 | Sistema · Action | Comunicar modificación impedida | Comunica motivo permitido y límites conocidos sin aplicar la propuesta, reconocer equivalencia no comprobada o exponer información fuera de autorización. | N27 — Fin |
| N27 | Sistema · Activity Final Node | Fin | Finaliza con modificación conservada, equivalencia sin cambio, no confirmación, impedimento previo o conservación limitada comunicados, manteniendo diferenciados sus efectos reales. | Sin salida |

## 3. Flujos y convergencias

| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar modificación del contacto | Sin guarda |
| N02 — Solicitar modificación del contacto | N03 — Determinar contexto y autorización | Sin guarda |
| N03 — Determinar contexto y autorización | N04 — ¿Está autorizada la modificación solicitada? | Sin guarda |
| N04 — ¿Está autorizada la modificación solicitada? | N05 — Recuperar contacto y contexto pertinente | sí |
| N04 — ¿Está autorizada la modificación solicitada? | N24 — Reunir impedimentos previos | no |
| N05 — Recuperar contacto y contexto pertinente | N06 — ¿Puede interpretarse el contacto y su contexto? | Sin guarda |
| N06 — ¿Puede interpretarse el contacto y su contexto? | N07 — Precisar propuesta de modificación | sí |
| N06 — ¿Puede interpretarse el contacto y su contexto? | N24 — Reunir impedimentos previos | no |
| N07 — Precisar propuesta de modificación | N08 — Valorar propuesta e histórico exigible | Sin guarda |
| N08 — Valorar propuesta e histórico exigible | N09 — ¿Es admisible la propuesta para la misma instancia? | Sin guarda |
| N09 — ¿Es admisible la propuesta para la misma instancia? | N10 — ¿Está conservado de forma equivalente el resultado pretendido? | sí |
| N09 — ¿Es admisible la propuesta para la misma instancia? | N24 — Reunir impedimentos previos | no |
| N10 — ¿Está conservado de forma equivalente el resultado pretendido? | N20 — Revalidar equivalencia y autorización de respuesta | sí |
| N10 — ¿Está conservado de forma equivalente el resultado pretendido? | N11 — Presentar cambios y efectos para confirmación | no |
| N11 — Presentar cambios y efectos para confirmación | N12 — ¿Confirma la propuesta presentada? | Sin guarda |
| N12 — ¿Confirma la propuesta presentada? | N13 — Revalidar propuesta y autorización antes de aplicar | sí |
| N12 — ¿Confirma la propuesta presentada? | N23 — Comunicar propuesta no confirmada | no |
| N13 — Revalidar propuesta y autorización antes de aplicar | N14 — ¿Sigue siendo aplicable la propuesta confirmada? | Sin guarda |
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

Comprobar 27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas. Cada Action tiene una entrada y una salida. Las decisiones tienen una entrada y dos salidas excluyentes sí/no. N24 reúne cinco impedimentos alternativos; no Fork/Join. Cinco comunicaciones terminales llegan al mismo Fin. Todos los nodos son alcanzables desde Inicio y alcanzan Fin; no se impone bucle automático.

## 4. Correspondencia y aceptación

CU-082 §7: pasos 1–3 en N02–N06; pasos 4–6 en N07–N10; pasos 7–9 en N11–N14; pasos 10–12 en N15–N17. A1 en N20–N22, A2 en N23, E1/E2/E3/E4 en N24–N26 y E5 en N18–N19. N16 sólo permite éxito si está satisfecha la conservación realmente exigible. N21 revalida equivalencia sin modificación.

La no confirmación y los impedimentos previos no aplican la propuesta; N18/N19 no presuponen ausencia de cambios tras intentar conservar. No se envían comunicaciones ni se cambia de elemento asociado o mecanismo. No se abre Auditoria al Usuario. No se confirma un DS adicional.

## 5. Estado y pendientes

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.315 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales conocidos en este alcance; futura vista temática CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.313. Sin pendientes esenciales conocidos; fase diferenciada que debe guardarse antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste:**

**0.1 — En elaboración.** Comprobación documental inicial realizada; construcción y contraste visual/XMI del DA cerrados (§26.313); revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18 pendientes. Primera consolidación requiere fase En revisión guardada. Modelo DA construido y contrastado; no se declara materialización de los elementos CU. La futura vista temática CU y su contraste son independientes.

Guía de construcción (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-081-Implementacion-Visual-Paradigm.md`). Documentation de Fin contrastable en XMI sin exigir visibilidad en imagen; XMI no sustituye revisión visual.

**Contraste material 2026-10-22 (§26.311): pendiente de tres correcciones.** Abiertos e inspeccionados **DA-081 — Modificar un dato de contacto.jpg** y **fav(2).xmi**, pese al aviso inicial de ruta inexistente. Nombres, tipos y marcadores UML, particiones y pertenencias, Documentation del diagrama/particiones/27 nodos —incluido Fin— y correspondencia de extremos gráficos con semánticos conformes. La fuente exige **34 flujos y 16 guardas**; la exportación contiene **32 flujos y 15 guardas**.

| Ajuste | Origen | Destino correcto | Guarda |
| --- | --- | --- | --- |
| Añadir | N10 — ¿Está conservado de forma equivalente el resultado pretendido? | N20 — Revalidar equivalencia y autorización de respuesta | sí |
| Añadir | N17 — Comunicar modificación conservada | N27 — Fin | Sin guarda |
| Corregir destino del flujo existente | N19 — Comunicar resultado limitado de conservación | N27 — Fin | Sin guarda |

Retirar la conexión N19 → N20: un resultado limitado tras intentar conservar no debe continuar como reconocimiento de equivalencia sin cambio. La rama sí de N10 debe llegar directamente a N20. Cada comunicación terminal debe llegar a Fin; N17 no puede quedar sin salida. Tras estos ajustes deben resultar 27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas, con cinco entradas a Fin. Solicitar nueva imagen y XMI para comprobar ajustes y legibilidad; no se declara contraste cerrado.

CU-082, DA-081 y guía DA mantienen **0.1 — En elaboración**. Pendientes cierre material, revisión formal/global y fase En revisión guardada antes de primera consolidación. Guía CU mantiene su futura vista temática independiente. Actor Usuario y alcance funcional sin cambios; no se reserva DS nuevo.

**Segundo contraste material 2026-10-22 (§26.312): conexiones corregidas; una guarda pendiente.** Inspeccionados **DA-081 — Modificar un dato de contacto(1).jpg** y **fav(3).xmi** frente a fuente y guía. Los tres ajustes de §26.311 están resueltos: N10 conecta a N20; N17 y N19 conectan a N27 — Fin; eliminada N19 → N20. Coinciden 27 nodos, dos particiones y 34 flujos, sus extremos semánticos/gráficos, nombres, tipos, pertenencias y Documentation, incluida la de Fin. Cinco comunicaciones terminales llegan al mismo Fin; imagen legible con cruces y puentes diferenciados.

**Única diferencia pendiente:** introducir **sí** en la propiedad **Guard** del Control Flow desde **N10 — ¿Está conservado de forma equivalente el resultado pretendido?** hacia **N20 — Revalidar equivalencia y autorización de respuesta**, sin corchetes literales y sin usar Name como sustituto. La conexión existe, pero su guarda está vacía en el XMI y no figura en la imagen. Se mantienen 34 flujos; las guardas deberán pasar de 15 a 16. No es sólo un ajuste de visibilidad.

Este resultado sustituye los tres pendientes materiales de §26.311 por esa única guarda. Contraste todavía abierto; aportar nueva imagen y XMI tras corregirla. CU-082, DA-081 y guía DA mantienen **0.1 — En elaboración**; revisión formal/global y fase En revisión previas a primera consolidación pendientes. Fuente y guía ya contienen la guarda correcta, sin cambio funcional o de actor. Guía CU con materialización temática independiente; sin nuevo DS.

**Contraste material cerrado 2026-10-22 (§26.313).** Inspeccionados visualmente **DA-081 — Modificar un dato de contacto(2).jpg** y estructuralmente **fav(5).xmi** frente a fuente y guía. Confirmada la guarda **sí** de N10 — ¿Está conservado de forma equivalente el resultado pretendido? hacia N20 — Revalidar equivalencia y autorización de respuesta, visible en la imagen y conservada como Guard en el XMI. Los ajustes de §26.311 y §26.312 están resueltos.

Coinciden **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Nombres, tipos y marcadores de decisión/convergencia, pertenencias, Documentation del diagrama/particiones/nodos, guardas y extremos semánticos y gráficos conformes. Documentation de Fin comprobada en XMI sin exigir visibilidad en imagen. Cada Action tiene una entrada y una salida; las ocho decisiones tienen ramas sí/no excluyentes; cinco impedimentos convergen alternativamente y cinco comunicaciones terminales llegan al mismo Fin. Imagen legible con cruces y puentes distinguibles de conexiones; sin bucles o sincronización impuestos. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

Actor **Usuario** conservado, con Gestor, Alumno e Instructor bajo autorización efectiva; sin acceso general a Auditoria. Identidad, mecanismo y elemento asociado mantenidos; equivalencia sin cambio, no confirmación, impedimento previo y conservación limitada diferenciados. Sin cambio funcional nuevo o DS adicional.

CU-082, DA-081 y guía DA mantienen **0.1 — En elaboración**. Pendientes revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y fase En revisión guardada antes de primera consolidación. Guía CU conserva futura materialización/contraste en vista temática útil independiente; el XMI del DA no acredita sus elementos UML. Este cierre sustituye los pendientes materiales de §26.311 y §26.312; no declara revisión formal completada.

## 6. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU-082 y RN/RF identificados; DA funcional/conceptual justificado por controles y desenlaces; históricos sólo apoyo de selección §26.309. |
| 7–10 | Conforme | 27 nodos con nombres y Documentation claros; 27 pasos de guía y copias controladas junto al elemento. |
| 11–16 | Conforme | Ocho decisiones y 16 guardas sí/no excluyentes; equivalencia, confirmación y excepciones representadas; N24 es Merge de cinco alternativas. |
| 17 | No aplicable | Sin Fork/Join o concurrencia que sincronizar. |
| 18–24 | Conforme | Convergencia alternativa, responsabilidades Usuario/Sistema claras, sin clases/actores técnicos; E1–E5 representadas. |
| 25 | Conforme | N12/no → N23 representa propuesta no confirmada, distinta de impedimento previo o conservación parcial/fallida/indeterminada. |
| 26 | No aplicable | Sin interrupción UML específica; no confirmación y excepciones terminan por recorridos ordinarios explícitos. |
| 27–31 | Conforme | N15/N16 no convierten intento en éxito; N18/N19 delimitan alcance conservado sin rollback supuesto. Fallo de respuesta no demuestra recepción ni revierte contenido ya conservado. |
| 32–34 | Conforme | Trazabilidad suficiente; guía con cabecera, índice, propietario, partición, tipo, nombre, Documentation y 34 flujos creados al existir ambos extremos; comprobaciones por bloques. |
| 35 | Conforme | Imagen de §26.313 inspeccionada: guardas y recorridos legibles, cruces con puentes distinguibles; cinco comunicaciones al mismo Fin. |
| 36 | No aplicable | Sin notas UML que sustituyan comportamiento. |
| 37–40 | Conforme | fav(5).xmi y revisión visual §26.313: nombres, tipos, marcadores, Documentation, pertenencias, guardas y extremos coinciden con la fuente. |
| 41–43 | Conforme | Decisiones y desenlaces aclaran texto; localización estable, índice refleja existencia y fase En revisión. |

**Balance:** 43 criterios, 40 conformes y tres no aplicables (17/26/36).

**Veinte comprobaciones específicas:**

1. Conforme: Usuario canónico; Gestor, Alumno e Instructor sujetos a autorización efectiva.
2. Conforme: Autorización por contacto, elemento asociado y actuación; sin acceso universal o automático por titularidad.
3. Conforme: Contacto existente y exactamente un elemento asociado admitido.
4. Conforme: Identidad y naturaleza Direccion/Email/Telefono conservadas.
5. Conforme: Tipo funcional principal único y compatible, jerarquía abierta y contextual.
6. Conforme: Cambio de clasificación admisible preserva interpretación anterior pertinente.
7. Conforme: Información suficiente según mecanismo y función, sin formato postal universal.
8. Conforme: Propuesta no crea otra identidad ni reasigna, fusiona, retira o reactiva.
9. Conforme: Coincidencia de valores con otros contactos no acredita equivalencia.
10. Conforme: Equivalencia íntegra revalidada antes de comunicar sin cambio ficticio.
11. Conforme: Contenido anterior, propuesta y efectos pertinentes presentados para confirmación.
12. Conforme: No confirmación sin aplicar la propuesta; distinta de fallo.
13. Conforme: Autorización y contexto revalidados antes de aplicar la propuesta confirmada.
14. Conforme: Cambio de contexto no autoriza aplicar otra propuesta silenciosamente.
15. Conforme: Contenido resultante, cambio, histórico y trazabilidad exigibles comprobados.
16. Conforme: Conservación parcial/fallida/indeterminada delimitada sin éxito íntegro ficticio.
17. Conforme: Sin rollback supuesto, reintento automático o garantía de ausencia de cambios tras intentar conservar.
18. Conforme: Histórico funcional independiente de Auditoria; sin reescritura de destinos, preferencias, comunicaciones o Resultados.
19. Conforme: Sin acreditar titularidad, residencia, accesibilidad, consentimiento o habilitación de canal.
20. Conforme: Auditoria consultable sólo por Administrador del Sistema; modificación no amplía ese acceso.


**Fuentes contrastadas:** RN-CON-001/002/003/004 y RF-CON-001; DOM-003 §3.7 y fronteras CU-058/CU-030; RN-SEG-001, RN-AUD-001/002, RN-CFG-009 y RF-NOT-003. Decisión del autor §26.310 sobre Usuario respetada. CU-000 §§9.4/9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. No se altera el actor del registro CU-058 ni se declara consolidación global de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** comprobados propósito, alcance, estructura, coherencia interna, coherencia con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios: Usuario autorizado en las funciones admitidas, falta de autorización, contexto no interpretable, propuesta inadmisible, equivalencia vigente o perdida, propuesta confirmada/no confirmada, revalidación insuficiente y conservación completa/parcial/fallida/indeterminada. Sin contradicción esencial conocida; no se afirma validación universal de rutas históricas o enlaces externos ajenos al conjunto.

**Revisión formal y global 2026-10-22 (§26.314):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 40 conformes y tres no aplicables (17/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.313; no se requieren cambios de nombres, Documentation, guardas o conexiones.

CU-082, DA-081 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración** con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-22 (§26.315):** CU-082, DA-081 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.314), contraste material cerrado (§26.313) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno revisados, sin pendientes esenciales conocidos dentro del alcance consolidado.

Actor **Usuario**, permitiendo Gestor, Alumno e Instructor bajo autorización efectiva para la actuación, contacto y elemento asociado. Identidad, mecanismo, pertenencia y significado histórico conservados; propuesta, equivalencia sin cambio, confirmación, revalidación y conservación limitada diferenciados. Se mantienen 27 nodos, dos particiones, 34 flujos y 16 guardas. Sin cambios de nombres, Documentation o conexiones respecto del modelo material contrastado.

Guía CU mantiene **0.1 — En elaboración** con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido ni DS adicional reservado. Esta consolidación no modifica el actor de registro CU-058 ni amplía la consulta de Auditoria, exclusiva del Administrador del Sistema.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces y rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas revisados conforme a ARQ-000 §21.18. RN-CON-001/002/003/004, RF-CON-001, DOM-003 §3.7 y fronteras de CU-058/CU-030 permanecen compatibles. Confirmación y revalidación previas al cambio, preservación histórica independiente de Auditoria y comunicación del alcance real sin rollback o reintento automático. Sin contradicción esencial conocida. Cabeceras, índices, criterios y guías coordinados; primera versión 1.0 conforme a NOM-001 §14.4.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
