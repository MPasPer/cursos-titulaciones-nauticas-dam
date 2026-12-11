# CU-085 — Consultar el calendario funcional

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-085 — Consultar el calendario funcional |
| **Identificador** | CU-085 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-22 |
| **Última revisión** | 2026-10-22 |
| **Descripción** | Permite al Usuario autorizado consultar una visión temporal de hechos y planificaciones pertinentes, con criterios y alcance interpretables, distinguiendo coincidencias, consulta sin coincidencias, límites e impedimentos sin modificar fuentes o deducir realización y disponibilidad de la mera presentación. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · PRC-010 · CU-010 · CU-011 · CU-085 · DA-084 |
| **Dependencias** | RF-CAL-008 · RN-CAL-016 · RN-CAL-001–015 según contexto · RN-SEG-001 · RN-AUD-001/002 |
| **Palabras clave** | calendario, Fecha, EventoCalendario, consulta, Usuario, autorización, alcance, precisión, límites |

---

## Índice

- [1. Propósito](#1-propósito)
- [2. Identificación funcional](#2-identificación-funcional)
- [3. Alcance](#3-alcance)
- [4. Actores](#4-actores)
- [5. Disparador](#5-disparador)
- [6. Precondiciones](#6-precondiciones)
- [7. Flujo principal](#7-flujo-principal)
- [8. Flujos alternativos](#8-flujos-alternativos)
- [9. Excepciones](#9-excepciones)
- [10. Postcondiciones](#10-postcondiciones)
- [11. Reglas de negocio relacionadas](#11-reglas-de-negocio-relacionadas)
- [12. Requisitos funcionales relacionados](#12-requisitos-funcionales-relacionados)
- [13. Procesos relacionados](#13-procesos-relacionados)
- [14. Auditoría y trazabilidad](#14-auditoría-y-trazabilidad)
- [15. Comunicaciones y resultados](#15-comunicaciones-y-resultados)
- [16. Conceptos del dominio relacionados](#16-conceptos-del-dominio-relacionados)
- [17. Relaciones con otros casos de uso](#17-relaciones-con-otros-casos-de-uso)
- [18. Representación UML canónica](#18-representación-uml-canónica)
- [19. Criterios de aceptación](#19-criterios-de-aceptación)
- [20. Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)
- [21. Revisión formal y global](#21-revisión-formal-y-global)

---

## 1. Propósito

Conocer conjuntamente la información temporal pertinente y permitida de hechos y planificaciones sin solicitar su creación o modificación. Consulta de planificación es una finalidad de esta visión; no otro CU por filtro, actividad o presentación.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-11-calendario |
| Actor principal | Usuario |
| Actores secundarios | Ninguno confirmado |
| Requisito nuclear | RF-CAL-008 |
| Regla nuclear | RN-CAL-016 |
| Proceso específico | No nuevo PRC confirmado; PRC-010 contextual |
| Resultado | Coincidencias, consulta fundada sin coincidencias, información limitada/indeterminada o impedimento; límites de trazabilidad diferenciados |

Selección y respaldo §26.328; inicio §26.329.

## 3. Alcance

Una solicitud con finalidad, criterios y ámbito interpretables y autorizados. Criterios como intervalo, actividad, participación, recurso o lugar se precisan cuando aportan sentido al objetivo, sin exigirlos todos ni imponer vista diaria/mensual, interfaz o filtros técnicos universales. La consulta no es necesariamente una agenda personal ni acceso a todos los datos de Empresa.

Recuperar información pertinente de Fecha, EventoCalendario y contexto de origen. No todas las Fechas aparecen en cualquier consulta, ni cada Fecha requiere EventoCalendario. Varias Fechas o eventos relacionados con el mismo hecho pueden representar funciones o coordinaciones distintas; no se fusionan identidades por nombre o proximidad ni se cuentan como realizaciones independientes por multiplicidad. No se elimina información válida sólo por pertenecer al mismo origen.

Distinguir previsión, confirmación, reprogramación, cancelación y realización efectiva cuando estén conservadas y sean relevantes; Estado de Fecha no determina por sí solo última/vigente/aplicable. Respetar Tipo, precisión, Fechas oficiales/organizativas, variaciones individuales y contexto. No completar horas o intervalos ficticios, reconstruir pasado desde la última planificación o asumir persistencia de instantáneas. Si falta contexto esencial para comparar tiempos, indicar límite sin ordenación o conclusión precisa infundadas.

Un conjunto vacío suficientemente sustentado sólo significa ausencia de coincidencias en el alcance consultado. Fallo, recuperación parcial o cobertura desconocida no equivalen a vacío, ausencia de actividad o disponibilidad. Una coincidencia no da acceso automático a participantes, recursos o fuentes relacionadas. No revelar existencia, identificadores, recuentos o contenido fuera de autorización, incluidos límites protegidos.

Fuera: planificar/reprogramar/cancelar, asignar recursos, resolver conflictos automáticamente, realizar actividades, crear Fecha/evento, editar Estado, generar/enviar Recordatorio o Notificacion, sincronizar/exportar agendas, certificar disponibilidad o realizar informe universal. Sin diseño técnico, clases o carga.

## 4. Actores

Usuario canónico según CU-000 §§9.4/9.5 bis: acceso directo a una visión temporal permitida. Gestor, Alumno o Instructor pueden actuar mediante la cuenta cuando dispongan de autorización para actuación, ámbito y contenido. Cuenta, función, titularidad o participación no conceden consulta universal. No se crean actores por permiso ni se cambia el Actor Gestor de CU-010.

**Documentation exacta del Actor Usuario:**

> Actor funcional externo que interactúa con el Sistema mediante una identidad de acceso cuando el objetivo representado requiere su participación directa, manteniéndose diferenciado de la Persona, de los papeles funcionales que pueda desempeñar y de la autorización efectiva aplicable a cada actuación.

Fecha, EventoCalendario, actividad y recursos no son actores por aparecer en la información. No participación externa de proveedor de agenda sin interacción responsable confirmada.

## 5. Disparador

El Usuario solicita una visión temporal para una finalidad y contexto identificables, sin proponer cambio de planificación. La entrada desde otra vista o proceso no amplía la autorización.

## 6. Precondiciones

1. Identidad de acceso y contexto identificables.
2. Finalidad y referencias iniciales suficientes para precisar criterios y ámbito.
3. Fuentes temporales responsables identificables para iniciar valoración.

Autorización, criterios, cobertura, interpretación y coincidencias se comprueban en el recorrido; no se presume existencia de eventos ni respuesta completa.

## 7. Flujo principal

1. El Usuario solicita consultar el calendario.
2. El Sistema determina contexto, identidad de acceso y autorización de actuación y ámbito inicial.
3. El Usuario precisa finalidad y criterios pertinentes.
4. El Sistema comprueba interpretación y admisibilidad de criterios y delimita ámbito/contenido permitido.
5. Recupera información temporal y contexto de origen autorizados.
6. Interpreta funciones y precisión temporal, procedencia, relaciones y alcance de las fuentes, distinguiendo límites y multiplicidad funcional.
7. Comprueba fiabilidad suficiente del alcance efectivamente consultado.
8. Distingue coincidencias autorizadas de consulta fundada sin coincidencias y prepara información y alcance pertinentes. Si falta suficiencia, delimita parte conocida y límites.
9. Revalida autorización, vigencia suficiente y protección del contenido de respuesta.
10. Conserva únicamente fundamento y trazabilidad realmente exigibles.
11. Comprueba satisfacción de esas obligaciones.
12. Comunica resultado, alcance y límites autorizados; si la conservación esencial es insuficiente, comunica sus límites sin finalización íntegra ficticia.

## 8. Flujos alternativos

**A1 — Sin coincidencias (paso 8):** consulta suficientemente fiable sin entradas pertinentes; comunicar criterios y alcance real sin acreditar ausencia universal de actividad o disponibilidad.

**A2 — Información limitada (pasos 5–8):** delimitar parte interpretable e insuficiencia de recuperación, significado o cobertura; no convertirla en vacío o respuesta íntegra.

**A3 — Fines de consulta:** planificación, hechos temporales efectivos u otro alcance permitido del calendario utilizan el mismo objetivo con contexto y autorización. No un CU por intervalo o vista.

**A4 — Trazabilidad no exigible:** obligación satisfecha sin crear registro adicional cuando no existe exigencia, evitando Auditoria recursiva universal.

**A5 — Otra consulta:** ajuste de criterios o reiteración posterior como nueva solicitud en su contexto, sin bucle automático de recarga/recálculo.

## 9. Excepciones

**E1:** autorización inicial insuficiente: impedir sin recuperar o revelar datos protegidos.

**E2:** criterios o ámbito inadmisibles/esencialmente ambiguos: comunicar impedimento sin ejecutar otra consulta elegida silenciosamente.

**E3:** recuperación, cobertura o interpretación temporal insuficientes: informar límites permitidos; no inventar Fecha, hora, realización, ausencia de actividad o disponibilidad.

**E4:** autorización o contexto cambian esencialmente antes de responder: impedir respuesta protegida o no vigente; no presentar información preparada como actual e íntegra por inercia.

**E5:** trazabilidad exigible parcial/fallida/indeterminada: comunicar alcance conocido y obligación no satisfecha sin éxito íntegro, repetición automática o rollback supuesto. No modifica los hechos consultados. Fallo de comunicación no acredita recepción ni revierte lo válidamente conservado.

## 10. Postcondiciones

**Coincidencias:** información autorizada con contexto, funciones temporales, alcance y límites pertinentes comunicados.

**Sin coincidencias:** ausencia de entradas en criterios/alcance efectivamente consultados con fundamento suficiente, sin garantía general de disponibilidad.

**Información limitada:** parte conocida y límites explícitos, sin totalidad o vacío ficticios.

**Impedimento:** no se presenta información fuera de autorización o consulta diferente.

**Trazabilidad limitada:** obligación no satisfecha diferenciada del contenido conocido. Ningún resultado modifica planificación o hechos.

## 11. Reglas de negocio relacionadas

RN-CAL-016 nuclear; RN-CAL-001–015 según contexto: significado funcional, precisión, oficialidad, individualidad, planificación e histórico y Fecha aplicable. RN-SEG-001: protección efectiva; RN-AUD-001/002: histórico y trazabilidad. No nuevas reglas temporales o de disponibilidad derivadas de presentación.

## 12. Requisitos funcionales relacionados

RF-CAL-008 nuclear; RF-CAL-001–007 sustentan mecanismos temporales y fronteras de planificación. Consulta no ejecuta reprogramación o modificación de Fechas por referenciar esos requisitos.

## 13. Procesos relacionados

PRC-010 §§7.3/7.4 contextualiza EventoCalendario y origen funcional; no se atribuye al proceso un procedimiento completo de consulta transversal previamente detallado. No PRC nuevo confirmado; las actividades conservan sus procesos de realización propios.

## 14. Auditoría y trazabilidad

Conservar sólo fundamento, alcance y trazabilidad exigibles de consulta/respuesta o impedimento, sin imponer un registro por cada entrada o Auditoria recursiva. Histórico funcional de Fecha y actividad distinto de acceso a Auditoria. Consultarla sigue exclusivamente reservado al Administrador del Sistema; Usuario no adquiere esa facultad por acceder al calendario.

## 15. Comunicaciones y resultados

La respuesta distingue coincidencias, ausencia fundada, información limitada e impedimento, más límites de trazabilidad. No confirma disponibilidad/realización, no envía comunicaciones externas ni modifica recordatorios. Condición temporal conservada no equivale a evento ejecutado; ausencia de entrada no concede reserva, asignación o derecho de uso.

## 16. Conceptos del dominio relacionados

Calendario como visión transversal, Fecha, Tipo, EventoCalendario, actividad y contexto de origen, participantes, recursos y lugares pertinentes. DOM-003 §§10.2/10.3 conserva identidad de cada origen y planificación distinta de realización. No clase nueva de consulta, agenda o superclase de actividad.

## 17. Relaciones con otros casos de uso

CU-010 conserva planificación/reprogramación; CU-011 asignación. CU-085 obtiene visión sin proponer esas actuaciones; no renombra o modifica sus Actores/modelos. Objetivos de realización y comunicación conservan fronteras. Sin include/extend/generalización por compartir datos o secuencia.

## 18. Representación UML canónica

**Use Case — Name:** Consultar el calendario funcional

**Documentation exacta:**

> Permite al Usuario autorizado consultar una visión temporal de hechos y planificaciones pertinentes, con criterios y alcance interpretables, distinguiendo coincidencias, consulta sin coincidencias, límites e impedimentos sin modificar fuentes o deducir realización y disponibilidad de la mera presentación.

**Actor:** Usuario canónico de §4.

**Association:** Usuario — Consultar el calendario funcional, sin nombre visible.

**Documentation exacta:**

> El Usuario solicita la consulta, precisa su finalidad y criterios pertinentes y recibe información temporal, alcance y límites permitidos o el impedimento, sin cambiar la planificación.

[DA-084](../../07-diseno/DA-diagramas-actividad/03-planificacion-y-recursos/DA-084-Consultar-el-calendario-funcional.md) justificado por autorización, criterios, interpretación de fuentes, coincidencias/vacío/límites y respuesta protegida. DS evaluado según DS-000 §§5/6.1: no hay colaboración temporal adicional suficientemente definida que aporte valor frente a CU/DA; sin sistema de agenda externo o servicio nuevo para justificar participantes. Sin DS reservado; reevaluar si aparece interacción responsable nueva.

Guía CU (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-085-Implementacion-Visual-Paradigm.md`). Futura vista temática útil, sin UCD individual impuesto.

## 19. Criterios de aceptación

1. Actor Usuario y autorización por ámbito/contenido.
2. Criterios interpretables sin todos los filtros universales.
3. Fecha/evento/origen diferenciados; multiplicidad no duplica realizaciones.
4. Significado temporal y precisión preservados sin horas o reconstrucción histórica ficticias.
5. Coincidencias/vacío/límites/impedimento diferenciados; vacío no confirma disponibilidad.
6. Revalidación de autorización y vigencia antes de presentar.
7. Trazabilidad sólo exigible y límites comunicados con alcance real.
8. No modificación de fuentes, reprogramación, asignación o realización por consultar.
9. Fuente y guía coordinadas; contraste material cerrado §26.330.
10. Revisión formal/global completada §26.331; fase En revisión guardada antes de primera consolidación.

## 20. Cuestiones abiertas y estado funcional

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.332 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales conocidos en este alcance; futura vista temática CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.330. Sin pendientes esenciales conocidos; fase diferenciada que debe guardarse antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste:**

**0.1 — En elaboración.** Comprobación documental inicial realizada; construcción/contraste visual y XMI del DA cerrados (§26.330); revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18 pendientes. Primera consolidación requiere fase En revisión guardada. Futura vista CU y contraste independientes; modelo DA construido y contrastado; elementos CU no declarados materializados.

**Contraste material cerrado 2026-10-22 (§26.330).** Inspeccionados visualmente **DA-084 — Consultar el calendario funcional.jpg** y estructuralmente **fav(8).xmi** frente a fuente y guía. Coinciden **25 nodos, dos particiones, 30 flujos, seis decisiones, dos Merge y 12 guardas**. Nombres, tipos y marcadores de decisión/convergencia, pertenencias, Documentation del diagrama/particiones/nodos, guardas y extremos semánticos y gráficos conformes. Documentation de Fin comprobada en XMI sin exigir su visibilidad en imagen.

Imagen legible: información temporal interpretada antes de comprobar fiabilidad; coincidencias, ausencia fundada y límites confluyen alternativamente en N14 antes de revalidar. N20 reúne tres impedimentos y mantiene respuesta separada de consulta sin coincidencias. Tres comunicaciones terminales llegan al mismo Fin. Cada Action tiene una entrada y una salida, decisiones con ramas sí/no; cruces con puentes diferenciados de conexiones. Sin bucles o sincronización impuestos. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

Usuario y ámbito/contenido autorizados conservados; consulta distinta de modificación de planificación o hechos. La respuesta mantiene significado temporal, precisión, origen y límites; ausencia de coincidencias no acredita disponibilidad o inexistencia universal de actividad. Sin cambios funcionales nuevos o DS adicional.

CU-085, DA-084 y guía DA mantienen **0.1 — En elaboración**. Pendientes revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y fase En revisión guardada antes de primera consolidación. Guía CU mantiene materialización/contraste futuro en vista temática útil independiente; el XMI del DA no acredita Actor, Use Case o Association.

## 21. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: consulta transversal reconocible y Usuario canónico; cuenta, Persona, función y autorización diferenciadas; sin recursos, Fecha o proveedor como actores. |
| 7–10 | Conforme | CU §§2–3/17: lectura temporal distinta de planificación CU-010 y asignación CU-011; planificación como finalidad de consulta, sin otro CU por filtro o vista. |
| 11–17 | Conforme | CU §§5–10: inicio coherente, precondiciones previas y controles durante recorrido; cinco alternativas y cinco excepciones, coincidencias/ausencia/límites/impedimento y trazabilidad limitada con postcondiciones coherentes. |
| 18–21 | Conforme | RF-CAL-008, RN-CAL-016 y mecanismos temporales responsables; DOM-003 §§10.2/10.3 y PRC-010 §§7.3/7.4 contextuales, sin nuevo PRC artificial. |
| 22–25 | Conforme | CU §§11–16: Auditoria distinta de histórico y acceso reservado; respuesta con significado temporal, precisión, alcance y límites; fuentes referenciadas sin copia íntegra. |
| 26 | Conforme | CU §17 distingue relación funcional de relación UML; compartir información no impone dependencia de ejecución. |
| 27–28 | No aplicable | Sin include/extend confirmados ni necesarios para justificar la consulta; no conexiones por secuencia o filtros. |
| 29–34 | Conforme | Sin relaciones ornamentales, tecnología, agendas externas o interfaz impuestas; históricos sólo apoyo de §26.328 y fuente activa autocontenida. |
| 35–39 | Conforme | CU §18: futura vista temática útil, DA justificado por controles/resultados y contrastado; DS evaluado sin colaboración temporal adicional suficiente. |
| 40–42 | Conforme en alcance documental | Actor Usuario, Use Case y Association con Documentation cotejados con guía; reutilización/contraste material en futura vista CU pendientes explícitos e independientes del XMI DA. |
| 43 | No aplicable | Primera consolidación de CU nuevo, sin modificación de un CU ya consolidado. |
| 44–48 | Conforme | Identidad, nombres, términos, índices y fase documental coordinados; sin cuestión esencial conocida, evolución conserva responsabilidad y trazabilidad. |

**Balance:** 48 criterios, 45 conformes y tres no aplicables (27/28/43).

**Fuentes contrastadas:** RF-CAL-008, RN-CAL-016, mecanismos RF-CAL-001–007 y RN-CAL-001–015 pertinentes; RN-SEG-001 y RN-AUD-001/002; DOM-003 §§10.2/10.3. PRC-010 §§7.3/7.4 y CU-010 §3 delimitan planificación, identidad y contexto sin atribuirles consulta global antes detallada. DOM-004 §13.7 e inventario histórico usados sólo como contraste de clasificación/antecedentes en §26.328. CU-000 §§9.4/9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. Sin nuevos RF/RN o consolidación global implícita de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** comprobados propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios: autorizado/impedido, criterios inadmisibles, coincidencias, ausencia fundada, recuperación o interpretación limitada, precisión incompleta, varios eventos/Fechas del mismo origen, revalidación insuficiente y trazabilidad exigible/no exigible/insuficiente. Sin contradicción esencial conocida; no se declara revisión universal de rutas históricas o enlaces externos ajenos al conjunto.

**Revisión formal y global 2026-10-22 (§26.331):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 39 conformes y cuatro no aplicables (17/25/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.330; no se requieren cambios de nombres, Documentation, guardas o conexiones.

CU-085, DA-084 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración** con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-22 (§26.332):** CU-085, DA-084 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.331), contraste material cerrado (§26.330) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno revisados, sin pendientes esenciales conocidos en el alcance consolidado.

Actor **Usuario** bajo autorización efectiva de actuación, ámbito y contenido. Visión temporal pertinente de hechos y planificaciones con significado, precisión y contexto de origen conservados; coincidencias, ausencia fundada, información limitada e impedimentos diferenciados. Se mantienen 25 nodos, dos particiones, 30 flujos y 12 guardas, seis decisiones y dos Merge. Sin cambios de nombres, Documentation, guardas o conexiones respecto del modelo material contrastado.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido o DS adicional reservado. CU-010 conserva planificación/reprogramación y CU-011 asignación; consultar no modifica fuentes ni acredita disponibilidad o realización por mera presentación. La consulta de Auditoria sigue exclusiva del Administrador del Sistema y la precisión §26.322 sobre documento externo con enlace estable permanece intacta.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas revisados conforme a ARQ-000 §21.18. RF-CAL-008, RN-CAL-016, mecanismos temporales RF-CAL-001–007/RN-CAL-001–015 pertinentes, RN-SEG-001, RN-AUD-001/002, DOM-003 §§10.2/10.3 y frontera CU-010/PRC-010 permanecen compatibles. Usuario canónico y consulta protegida, precisión y multiplicidad sin hechos ficticios, ausencia limitada al ámbito y cobertura suficientes, respuesta vigente/autorizada y trazabilidad sólo exigible. Sin nueva planificación, asignación, realización o sincronización técnica. Sin contradicción esencial conocida; fuentes, cabeceras, índices y guías coordinados. Primera versión 1.0 conforme a NOM-001 §14.4.
