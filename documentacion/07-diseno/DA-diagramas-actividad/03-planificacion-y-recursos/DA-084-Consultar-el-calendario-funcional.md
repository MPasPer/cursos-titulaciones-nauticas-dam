# DA-084 — Consultar el calendario funcional

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-084 — Consultar el calendario funcional.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-084 — Consultar el calendario funcional |
| **Identificador** | DA-084 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-22 |
| **Última revisión** | 2026-10-22 |
| **Descripción** | Representa la consulta protegida del calendario mediante autorización, criterios admisibles, recuperación e interpretación temporal de fuentes, distinción de coincidencias, vacío y límites, revalidación y trazabilidad exigible, sin modificar hechos o planificaciones. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · PRC-010 · CU-010 · CU-011 · CU-085 · DA-084 |
| **Dependencias** | RF-CAL-008 · RN-CAL-016 · RN-CAL-001–015 según contexto · RN-SEG-001 · RN-AUD-001/002 |
| **Palabras clave** | calendario, Fecha, EventoCalendario, consulta, Usuario, autorización, alcance, precisión, límites |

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

Nivel funcional o conceptual de [CU-085](../../../05-casos-uso/CU-11-calendario/CU-085-Consultar-el-calendario-funcional.md).

Usuario canónico según CU-000 §§9.4/9.5 bis: acceso directo a una visión temporal permitida. Gestor, Alumno o Instructor pueden actuar mediante la cuenta cuando dispongan de autorización para actuación, ámbito y contenido. Cuenta, función, titularidad o participación no conceden consulta universal. No se crean actores por permiso ni se cambia el Actor Gestor de CU-010.

**Documentation exacta del diagrama:**

> Representa la consulta protegida del calendario mediante autorización, criterios admisibles, recuperación e interpretación temporal de fuentes, distinción de coincidencias, vacío y límites, revalidación y trazabilidad exigible, sin modificar hechos o planificaciones.

**Partición Usuario — Documentation exacta:**

> Representa al Usuario que solicita la visión temporal, precisa finalidad y criterios pertinentes y recibe únicamente información y límites autorizados.

**Partición Sistema — Documentation exacta:**

> Representa la delimitación autorizada, recuperación e interpretación de Fechas, eventos y contextos de origen, preparación y revalidación de respuesta y conservación de trazabilidad realmente exigible sin modificar fuentes.

## 2. Nodos y recorrido canónico

Referencias auxiliares fuera de Name y Documentation.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Usuario · Initial Node | Inicio | Inicia una solicitud de consulta temporal de hechos y planificaciones existentes. | N02 — Solicitar consulta del calendario |
| N02 | Usuario · Action | Solicitar consulta del calendario | Solicita una visión temporal con finalidad y contexto identificables, sin proponer modificaciones de hechos o planificación. | N03 — Determinar contexto y autorización de consulta |
| N03 | Sistema · Action | Determinar contexto y autorización de consulta | Determina identidad de acceso, actuación y ámbito inicial permitido; Usuario, función o participación no conceden acceso universal a información temporal. | N04 — ¿Está autorizada la consulta en el contexto solicitado? |
| N04 | Sistema · Decision Node | ¿Está autorizada la consulta en el contexto solicitado? | Comprueba autorización efectiva sobre actuación y ámbito antes de recuperar o presentar información temporal protegida. | [sí] N05 — Precisar finalidad y criterios pertinentes; [no] N20 — Reunir impedimentos de consulta |
| N05 | Usuario · Action | Precisar finalidad y criterios pertinentes | Precisa finalidad, intervalo o contextos relevantes de actividad, participación, recursos o lugares cuando proceda, sin exigir todos los criterios o una interfaz universal. | N06 — Valorar criterios y ámbito permitido |
| N06 | Sistema · Action | Valorar criterios y ámbito permitido | Comprueba interpretación y admisibilidad de criterios y delimita fuentes y contenido autorizados; filtros o relaciones no amplían derechos ni sustituyen silenciosamente la consulta solicitada. | N07 — ¿Son admisibles los criterios y el ámbito de consulta? |
| N07 | Sistema · Decision Node | ¿Son admisibles los criterios y el ámbito de consulta? | Comprueba criterios y ámbito suficientemente interpretables y permitidos para ejecutar la consulta; ambigüedad esencial o petición inadmisible impiden ese recorrido. | [sí] N08 — Recuperar información temporal y contexto autorizados; [no] N20 — Reunir impedimentos de consulta |
| N08 | Sistema · Action | Recuperar información temporal y contexto autorizados | Recupera Fechas, eventos y contexto de origen pertinentes dentro del ámbito permitido, sin copiar todas las Fechas, crear EventoCalendario o ampliar acceso por relaciones. | N09 — Interpretar significado temporal y alcance de las fuentes |
| N09 | Sistema · Action | Interpretar significado temporal y alcance de las fuentes | Distingue Tipo, precisión, procedencia y función prevista, confirmada, reprogramada, cancelada o efectiva cuando consten; reconoce límites sin inventar horas o pasado y sin duplicar realizaciones por varias Fechas o eventos de un origen. | N10 — ¿Es suficientemente fiable el alcance efectivamente consultado? |
| N10 | Sistema · Decision Node | ¿Es suficientemente fiable el alcance efectivamente consultado? | Comprueba recuperación, interpretación y cobertura suficientes para distinguir coincidencias y ausencia fundada; fallo, parcialidad o significado esencial desconocido conducen a límites, no a vacío o disponibilidad. | [sí] N11 — ¿Existen coincidencias en el alcance consultado?; [no] N15 — Delimitar información temporal y límites conocidos |
| N11 | Sistema · Decision Node | ¿Existen coincidencias en el alcance consultado? | Distingue información temporal pertinente de consulta fiable sin coincidencias, sólo en criterios y ámbito realmente consultados. | [sí] N12 — Delimitar coincidencias y significado temporal permitido; [no] N13 — Delimitar consulta sin coincidencias |
| N12 | Sistema · Action | Delimitar coincidencias y significado temporal permitido | Delimita entradas autorizadas con origen, función temporal, precisión y contexto pertinentes, sin confundir planificación con realización, multiplicidad con hechos independientes o presentación con disponibilidad. | N14 — Reunir resultado y alcance de consulta |
| N13 | Sistema · Action | Delimitar consulta sin coincidencias | Delimita ausencia fundada de entradas dentro de criterios y alcance consultados, sin demostrar inexistencia de actividad, planificación universal o disponibilidad de personas, recursos o lugares. | N14 — Reunir resultado y alcance de consulta |
| N14 | Sistema · Merge Node | Reunir resultado y alcance de consulta | Reúne alternativamente coincidencias, ausencia fundada o información limitada antes de revalidar respuesta, sin sincronizar recorridos concurrentes o equiparar sus alcances. | N16 — Revalidar autorización y vigencia de la respuesta |
| N15 | Sistema · Action | Delimitar información temporal y límites conocidos | Delimita parte interpretable y límites de recuperación, precisión, significado o cobertura sin inventar horas, vacío, disponibilidad o información fuera de autorización. | N14 — Reunir resultado y alcance de consulta |
| N16 | Sistema · Action | Revalidar autorización y vigencia de la respuesta | Revalida ámbito y contenido permitido y vigencia suficiente de la respuesta antes de presentar coincidencias, ausencia o límites; no impone instantánea física o bloqueo técnico. | N17 — ¿Puede presentarse una respuesta vigente y autorizada? |
| N17 | Sistema · Decision Node | ¿Puede presentarse una respuesta vigente y autorizada? | Comprueba que la respuesta preparada sigue siendo sustentable y protegida; cambio esencial de contexto o autorización impide presentarla como actual, íntegra o permitida. | [sí] N18 — Conservar fundamento y trazabilidad exigibles; [no] N20 — Reunir impedimentos de consulta |
| N18 | Sistema · Action | Conservar fundamento y trazabilidad exigibles | Conserva únicamente fundamento, alcance y trazabilidad realmente exigibles para la consulta/respuesta, sin modificar Fechas o eventos ni imponer Auditoria o registro por entrada. | N19 — ¿Está satisfecha la trazabilidad exigible de la consulta? |
| N19 | Sistema · Decision Node | ¿Está satisfecha la trazabilidad exigible de la consulta? | Comprueba obligaciones aplicables, que pueden estar satisfechas sin registro adicional si no se exige; parcialidad, fallo o indeterminación esencial no acreditan finalización íntegra. | [sí] N23 — Comunicar resultado temporal y su alcance; [no] N24 — Comunicar límites de trazabilidad de la consulta |
| N20 | Sistema · Merge Node | Reunir impedimentos de consulta | Reúne alternativamente autorización inicial insuficiente, criterios/ámbito inadmisibles e imposibilidad de respuesta vigente/autorizada, sin sincronización. | N21 — Conservar motivo permitido del impedimento |
| N21 | Sistema · Action | Conservar motivo permitido del impedimento | Conserva motivo y trazabilidad permitidos y exigibles del impedimento sin modificar fuentes o revelar contenido protegido; límites conocidos se incluyen en respuesta. | N22 — Comunicar consulta impedida |
| N22 | Sistema · Action | Comunicar consulta impedida | Comunica impedimento permitido y límites conocidos sin presentar entradas protegidas o convertir falta de acceso en consulta sin coincidencias. | N25 — Fin |
| N23 | Sistema · Action | Comunicar resultado temporal y su alcance | Comunica coincidencias con significado temporal, ausencia fundada o información limitada según el recorrido, con criterios, alcance y límites permitidos, sin afirmar disponibilidad o realización por la presentación. | N25 — Fin |
| N24 | Sistema · Action | Comunicar límites de trazabilidad de la consulta | Comunica alcance conocido y trazabilidad exigible no satisfecha o indeterminada, sin éxito íntegro ficticio, repetición automática o rollback supuesto y sin modificar fuentes consultadas. | N25 — Fin |
| N25 | Sistema · Activity Final Node | Fin | Finaliza con coincidencias, ausencia fundada, información limitada, límites de trazabilidad o impedimento comunicados, sin crear o modificar hechos, planificación o disponibilidad. | Sin salida |

## 3. Flujos y convergencias

| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar consulta del calendario | Sin guarda |
| N02 — Solicitar consulta del calendario | N03 — Determinar contexto y autorización de consulta | Sin guarda |
| N03 — Determinar contexto y autorización de consulta | N04 — ¿Está autorizada la consulta en el contexto solicitado? | Sin guarda |
| N04 — ¿Está autorizada la consulta en el contexto solicitado? | N05 — Precisar finalidad y criterios pertinentes | sí |
| N04 — ¿Está autorizada la consulta en el contexto solicitado? | N20 — Reunir impedimentos de consulta | no |
| N05 — Precisar finalidad y criterios pertinentes | N06 — Valorar criterios y ámbito permitido | Sin guarda |
| N06 — Valorar criterios y ámbito permitido | N07 — ¿Son admisibles los criterios y el ámbito de consulta? | Sin guarda |
| N07 — ¿Son admisibles los criterios y el ámbito de consulta? | N08 — Recuperar información temporal y contexto autorizados | sí |
| N07 — ¿Son admisibles los criterios y el ámbito de consulta? | N20 — Reunir impedimentos de consulta | no |
| N08 — Recuperar información temporal y contexto autorizados | N09 — Interpretar significado temporal y alcance de las fuentes | Sin guarda |
| N09 — Interpretar significado temporal y alcance de las fuentes | N10 — ¿Es suficientemente fiable el alcance efectivamente consultado? | Sin guarda |
| N10 — ¿Es suficientemente fiable el alcance efectivamente consultado? | N11 — ¿Existen coincidencias en el alcance consultado? | sí |
| N10 — ¿Es suficientemente fiable el alcance efectivamente consultado? | N15 — Delimitar información temporal y límites conocidos | no |
| N11 — ¿Existen coincidencias en el alcance consultado? | N12 — Delimitar coincidencias y significado temporal permitido | sí |
| N11 — ¿Existen coincidencias en el alcance consultado? | N13 — Delimitar consulta sin coincidencias | no |
| N12 — Delimitar coincidencias y significado temporal permitido | N14 — Reunir resultado y alcance de consulta | Sin guarda |
| N13 — Delimitar consulta sin coincidencias | N14 — Reunir resultado y alcance de consulta | Sin guarda |
| N15 — Delimitar información temporal y límites conocidos | N14 — Reunir resultado y alcance de consulta | Sin guarda |
| N14 — Reunir resultado y alcance de consulta | N16 — Revalidar autorización y vigencia de la respuesta | Sin guarda |
| N16 — Revalidar autorización y vigencia de la respuesta | N17 — ¿Puede presentarse una respuesta vigente y autorizada? | Sin guarda |
| N17 — ¿Puede presentarse una respuesta vigente y autorizada? | N18 — Conservar fundamento y trazabilidad exigibles | sí |
| N17 — ¿Puede presentarse una respuesta vigente y autorizada? | N20 — Reunir impedimentos de consulta | no |
| N18 — Conservar fundamento y trazabilidad exigibles | N19 — ¿Está satisfecha la trazabilidad exigible de la consulta? | Sin guarda |
| N19 — ¿Está satisfecha la trazabilidad exigible de la consulta? | N23 — Comunicar resultado temporal y su alcance | sí |
| N19 — ¿Está satisfecha la trazabilidad exigible de la consulta? | N24 — Comunicar límites de trazabilidad de la consulta | no |
| N20 — Reunir impedimentos de consulta | N21 — Conservar motivo permitido del impedimento | Sin guarda |
| N21 — Conservar motivo permitido del impedimento | N22 — Comunicar consulta impedida | Sin guarda |
| N22 — Comunicar consulta impedida | N25 — Fin | Sin guarda |
| N23 — Comunicar resultado temporal y su alcance | N25 — Fin | Sin guarda |
| N24 — Comunicar límites de trazabilidad de la consulta | N25 — Fin | Sin guarda |

Comprobar 25 nodos, dos particiones, 30 flujos, seis decisiones, dos Merge y 12 guardas. Cada Action tiene una entrada y una salida; decisiones con una entrada y salidas sí/no excluyentes. N14 reúne tres resultados alternativos y N20 tres impedimentos. Tres comunicaciones terminales hacia Fin. Sin Fork/Join o bucles; todos los nodos alcanzables y con recorrido hasta Fin.

## 4. Correspondencia y aceptación

CU-085 §7 pasos 1–4: N02–N07; pasos 5–7: N08–N10; paso 8: N11–N15; paso 9: N16/N17; pasos 10–12: N18/N19/N23/N24. A1 en N13; A2 y E3 en N15; A4 puede satisfacer N19 sin registro adicional. E1/E2/E4 confluyen N20–N22; E5 en N24.

N09 interpreta información recuperada y sus límites, sin afirmar suficiencia universal; N10 impide pasar a ausencia fundada con base insuficiente. N23 conserva explícita distinción de los tres resultados de N14. N15 puede situarse sobre o al lado de N14 para facilitar recorrido, sin interpretar la referencia posterior como vuelta obligatoria. No se crea EventoCalendario para leer Fecha ni se altera fuente al consultar.

## 5. Estado y pendientes

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.332 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales conocidos en este alcance; futura vista temática CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.330. Sin pendientes esenciales conocidos; fase diferenciada que debe guardarse antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste:**

**0.1 — En elaboración.** Comprobación documental inicial realizada; construcción/contraste visual y XMI del DA cerrados (§26.330); revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18 pendientes. Primera consolidación requiere fase En revisión guardada. Futura vista CU y contraste independientes; modelo DA construido y contrastado; elementos CU no declarados materializados.

Guía DA (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-084-Implementacion-Visual-Paradigm.md`). Documentation de Fin verificable en XMI sin exigir visibilidad en imagen; XMI no sustituye revisión visual.

**Contraste material cerrado 2026-10-22 (§26.330).** Inspeccionados visualmente **DA-084 — Consultar el calendario funcional.jpg** y estructuralmente **fav(8).xmi** frente a fuente y guía. Coinciden **25 nodos, dos particiones, 30 flujos, seis decisiones, dos Merge y 12 guardas**. Nombres, tipos y marcadores de decisión/convergencia, pertenencias, Documentation del diagrama/particiones/nodos, guardas y extremos semánticos y gráficos conformes. Documentation de Fin comprobada en XMI sin exigir su visibilidad en imagen.

Imagen legible: información temporal interpretada antes de comprobar fiabilidad; coincidencias, ausencia fundada y límites confluyen alternativamente en N14 antes de revalidar. N20 reúne tres impedimentos y mantiene respuesta separada de consulta sin coincidencias. Tres comunicaciones terminales llegan al mismo Fin. Cada Action tiene una entrada y una salida, decisiones con ramas sí/no; cruces con puentes diferenciados de conexiones. Sin bucles o sincronización impuestos. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

Usuario y ámbito/contenido autorizados conservados; consulta distinta de modificación de planificación o hechos. La respuesta mantiene significado temporal, precisión, origen y límites; ausencia de coincidencias no acredita disponibilidad o inexistencia universal de actividad. Sin cambios funcionales nuevos o DS adicional.

CU-085, DA-084 y guía DA mantienen **0.1 — En elaboración**. Pendientes revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y fase En revisión guardada antes de primera consolidación. Guía CU mantiene materialización/contraste futuro en vista temática útil independiente; el XMI del DA no acredita Actor, Use Case o Association.

## 6. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | Fuente CU-085 y fuentes RN/RF/dominio/contextuales identificadas; nivel funcional/conceptual y apoyo histórico sin importación automática. |
| 7–10 | Conforme | 25 nodos con significado y Documentation; granularidad clara de recuperación, interpretación, valoración y respuesta; guía con 25 pasos y copia controlada junto al elemento. |
| 11–16 | Conforme | Seis decisiones, 12 guardas sí/no excluyentes; coincidencias, ausencia y límites diferenciados. N14 Merge de tres resultados y N20 Merge de tres impedimentos. |
| 17 | No aplicable | Sin concurrencia que exija Fork/Join. |
| 18–24 | Conforme | Convergencias alternativas y particiones Usuario/Sistema claras; sin actores/clases/componentes técnicos nuevos, E1–E5 representadas. |
| 25–26 | No aplicable | Sin cancelación funcional o interrupción UML específica en la consulta; cancelación de planificación es información posible de la fuente, no actuación de este CU. |
| 27–31 | Conforme | N10 no convierte parcialidad/fallo en vacío; N13 no confirma disponibilidad; N16/N17 protegen vigencia/autorización y N19/N24 distingue trazabilidad exigible sin modificar fuentes. |
| 32–34 | Conforme | Fuentes suficientes; guía con propietario Activity, partición, tipo, nombre y Documentation adyacente, 30 flujos al existir extremos y tres comprobaciones progresivas. |
| 35 | Conforme | Imagen §26.330 inspeccionada: resultados, impedimentos, guardas y tres comunicaciones a Fin legibles; puentes distinguen cruces y conexiones. |
| 36 | No aplicable | Sin notas UML que sustituyan comportamiento. |
| 37–40 | Conforme | fav(8).xmi y revisión visual §26.330 confirman nombres, tipos, marcadores, pertenencias, Documentation, guardas y extremos semánticos/gráficos. |
| 41–43 | Conforme | DA aclara controles, interpretación y resultados; identificador/rutas estables y estado reflejado en inventario de familia. |

**Balance:** 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36).

**Veinte comprobaciones específicas:**

1. Conforme: Usuario canónico bajo autorización efectiva de actuación, ámbito y contenido.
2. Conforme: Gestor, Alumno o Instructor no obtienen acceso universal por función o titularidad.
3. Conforme: Criterios pertinentes sin exigir todos o imponer interfaz temporal universal.
4. Conforme: Consulta de planificación integrada como finalidad, distinta de CU-010.
5. Conforme: Recuperación sólo de Fechas, eventos y origen pertinentes/autorizados.
6. Conforme: No EventoCalendario obligatorio por cada Fecha ni copia de todas las Fechas del Sistema.
7. Conforme: Identidad de origen conservada: varias Fechas/eventos no son realizaciones distintas por multiplicidad.
8. Conforme: Previsión, confirmación, reprogramación, cancelación y realización diferenciadas cuando consten.
9. Conforme: Tipo, precisión, oficialidad y variaciones individuales interpretados por contexto.
10. Conforme: Sin horas ficticias, Estado como único selector de última Fecha o pasado reconstruido desde última previsión.
11. Conforme: Recuperación/cobertura insuficiente produce límites, no vacío fundado.
12. Conforme: Ausencia de coincidencias limitada a criterios y ámbito realmente consultados.
13. Conforme: Ausencia de entrada no acredita disponibilidad, asignación o inexistencia universal de actividad.
14. Conforme: Coincidencia o relación no revela contenido, identificadores o recuentos fuera de derechos.
15. Conforme: Revalidación de autorización y vigencia antes de toda respuesta, incluidos vacío y límites.
16. Conforme: Cambio esencial impide presentar respuesta preparada como actual, íntegra o permitida.
17. Conforme: Fundamento y trazabilidad sólo exigibles, sin Auditoria recursiva o registro por entrada.
18. Conforme: Límites de trazabilidad diferenciados sin éxito íntegro, rollback o repetición supuestos.
19. Conforme: Consulta no modifica fuentes, reprograma, asigna, realiza, envía o sincroniza.
20. Conforme: Auditoria administrativa exclusiva y decisión de documento externo con enlace estable conservadas.


**Fuentes contrastadas:** RF-CAL-008, RN-CAL-016, mecanismos RF-CAL-001–007 y RN-CAL-001–015 pertinentes; RN-SEG-001 y RN-AUD-001/002; DOM-003 §§10.2/10.3. PRC-010 §§7.3/7.4 y CU-010 §3 delimitan planificación, identidad y contexto sin atribuirles consulta global antes detallada. DOM-004 §13.7 e inventario histórico usados sólo como contraste de clasificación/antecedentes en §26.328. CU-000 §§9.4/9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. Sin nuevos RF/RN o consolidación global implícita de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** comprobados propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios: autorizado/impedido, criterios inadmisibles, coincidencias, ausencia fundada, recuperación o interpretación limitada, precisión incompleta, varios eventos/Fechas del mismo origen, revalidación insuficiente y trazabilidad exigible/no exigible/insuficiente. Sin contradicción esencial conocida; no se declara revisión universal de rutas históricas o enlaces externos ajenos al conjunto.

**Revisión formal y global 2026-10-22 (§26.331):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 39 conformes y cuatro no aplicables (17/25/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.330; no se requieren cambios de nombres, Documentation, guardas o conexiones.

CU-085, DA-084 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración** con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-22 (§26.332):** CU-085, DA-084 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.331), contraste material cerrado (§26.330) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno revisados, sin pendientes esenciales conocidos en el alcance consolidado.

Actor **Usuario** bajo autorización efectiva de actuación, ámbito y contenido. Visión temporal pertinente de hechos y planificaciones con significado, precisión y contexto de origen conservados; coincidencias, ausencia fundada, información limitada e impedimentos diferenciados. Se mantienen 25 nodos, dos particiones, 30 flujos y 12 guardas, seis decisiones y dos Merge. Sin cambios de nombres, Documentation, guardas o conexiones respecto del modelo material contrastado.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido o DS adicional reservado. CU-010 conserva planificación/reprogramación y CU-011 asignación; consultar no modifica fuentes ni acredita disponibilidad o realización por mera presentación. La consulta de Auditoria sigue exclusiva del Administrador del Sistema y la precisión §26.322 sobre documento externo con enlace estable permanece intacta.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas revisados conforme a ARQ-000 §21.18. RF-CAL-008, RN-CAL-016, mecanismos temporales RF-CAL-001–007/RN-CAL-001–015 pertinentes, RN-SEG-001, RN-AUD-001/002, DOM-003 §§10.2/10.3 y frontera CU-010/PRC-010 permanecen compatibles. Usuario canónico y consulta protegida, precisión y multiplicidad sin hechos ficticios, ausencia limitada al ámbito y cobertura suficientes, respuesta vigente/autorizada y trazabilidad sólo exigible. Sin nueva planificación, asignación, realización o sincronización técnica. Sin contradicción esencial conocida; fuentes, cabeceras, índices y guías coordinados. Primera versión 1.0 conforme a NOM-001 §14.4.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
