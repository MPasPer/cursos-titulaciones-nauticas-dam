# CU-080 — Definir y mantener previsiones docentes en una Plantilla de Acta

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-080 — Definir y mantener previsiones docentes en una Plantilla de Acta |
| **Identificador** | CU-080 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-21 |
| **Última revisión** | 2026-10-21 |
| **Descripción** | Permite al Gestor autorizado definir o revisar previsiones docentes reutilizables mediante PlantillaActividadTeorica dentro de una Plantilla de Acta, comprobando pertenencia, coherencia y condiciones aplicables, con confirmación y conservación, sin crear actividades concretas, reservar recursos, acreditar realización o modificar automáticamente Actas existentes. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · CU-009 · CU-045 · CU-079 · CU-080 · DA-079 |
| **Dependencias** | RF-FOR-006 · RN-FOR-003/005 · RN-ACT-003 · RN-CFG-002 · RN-AUD-001 · DOM-003 §6.12 |
| **Palabras clave** | Plantilla de Acta, PlantillaActividadTeorica, previsión docente, duración, planificación relativa, perfil docente, histórico |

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
- [14. Auditoría](#14-auditoría)
- [15. Notificaciones y comunicaciones](#15-notificaciones-y-comunicaciones)
- [16. Conceptos del dominio implicados](#16-conceptos-del-dominio-implicados)
- [17. Relaciones con otros casos de uso](#17-relaciones-con-otros-casos-de-uso)
- [18. Correspondencia UML canónica](#18-correspondencia-uml-canónica)
- [19. Criterios de aceptación](#19-criterios-de-aceptación)
- [20. Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)
- [21. Revisión formal y global](#21-revisión-formal-y-global)

---

## 1. Propósito

Disponer de previsiones de organización docente reutilizables dentro de una Plantilla de Acta. Definición inicial y revisión de PlantillaActividadTeorica comparten objetivo; el resultado no es una actividad concreta ni impartición.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo funcional | CU-05-actas |
| Actor principal | Gestor con autorización efectiva para la plantilla y la actuación |
| Actores secundarios | Ninguno confirmado |
| Prioridad | P2, inventario §16.6 |
| Proceso principal | No se identifica un PRC específico de mantenimiento de previsiones |
| Requisito nuclear | RF-FOR-006 |
| Resultado | Previsión conservada, no confirmación, impedimento o límites de conservación |

Selección delimitada en inventario §26.293, retomada tras §26.297 e inicio §26.298. No duplica la utilización opcional de plantilla de CU-009: mantiene el contenido reutilizable que aquella actuación puede utilizar.

## 3. Alcance

Identificar Plantilla de Acta y previsión, comprobar autorización/contexto, definir o revisar elementos docentes pertinentes, valorar coherencia, presentar propuesta, confirmar, revalidar, conservar y comunicar el resultado.

Cada PlantillaActividadTeorica pertenece a exactamente una Plantilla de Acta. La plantilla puede contener cero o múltiples previsiones, sin número universal de sesiones. Se trabaja con la identidad de la previsión identificada; nombres iguales no obligan a fusionar elementos distintos o a crear duplicados para eludir mantenimiento.

La previsión podrá expresar ProgramaTeorico, ContenidoTeorico, duración prevista, número o patrón de sesiones, planificación relativa al inicio del futuro Acta, modalidad, Instructor o perfil/capacitación prevista, Centro/lugar/medio, recursos, condiciones y observaciones. Se exige sólo la información necesaria para interpretar la finalidad concreta. No se obliga a rellenar todos los elementos, aportar un programa detallado, identificar Instructor o fijar fechas y recursos concretos en toda previsión. Las referencias aportadas deben ser compatibles con el contexto pertinente.

La planificación relativa conserva su significado sin inventar fechas del Acta; la duración prevista no acredita duración efectivamente impartida, horas-persona o cumplimiento individual. Identificar un Instructor, un perfil o recursos no acredita intervención, capacitación comprobada para toda actividad futura, disponibilidad, asignación o reserva. Las condiciones obligatorias aplicables no se eluden mediante una plantilla.

Modificar la previsión no cambia automáticamente Actas o ActividadTeorica ya constituidas. Su utilización posterior requiere comprobaciones del contexto de destino y la actividad conserva identidad y condiciones propias. No se obliga a que toda actividad teórica proceda de una plantilla ni se reproduce toda la Configuracion efectiva de Empresa.

Fuera de alcance: crear o mantener la Plantilla de Acta como objetivo general, mantener ProgramaTeorico o ContenidoTeorico (CU-079), preparar un Acta (CU-009), calendarizar actividades concretas, asignar o reservar recursos (CU-011), registrar impartición (CU-045), participación, acreditación, evaluación y obtención de Titulo. No se incorpora baja/reactivación como ciclo independiente ni se diseñan clases, tablas o implementación.

## 4. Actores

Gestor conforme a CU-000 §9.5 bis, sin autorización universal por su denominación.

**Documentation canónica del Actor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

Sin actores secundarios externos confirmados. Instructor, Plantilla, ProgramaTeorico y recursos son referencias o sujetos, no actores de este caso por aparecer en una previsión.

## 5. Disparador

El Gestor necesita establecer o revisar una previsión docente que pueda reutilizarse al preparar futuras Actas.

## 6. Precondiciones

Existe Plantilla de Acta identificable y contexto de identidad del Gestor verificable. Para revisar una previsión existe una definición anterior recuperable. No se exige un Acta de destino, Instructor concreto o recursos disponibles. Autorización, pertenencia, suficiencia y compatibilidad se comprueban en el recorrido.

## 7. Flujo principal

1. Gestor identifica Plantilla de Acta y solicita definir o revisar una previsión docente.
2. Sistema identifica contexto y comprueba autorización efectiva para la actuación.
3. Sistema recupera plantilla, referencias y condiciones pertinentes y comprueba suficiencia del contexto y pertenencia cuando corresponda.
4. Sistema distingue primera definición de revisión; prepara contexto inicial o recupera previsión anterior.
5. Gestor precisa finalidad y elementos docentes/organizativos pertinentes, distinguiendo referencias, necesidades y previsiones.
6. Sistema valora suficiencia, coherencia temporal y semántica, referencias y condiciones obligatorias aplicables y preservación de los contextos existentes.
7. Sistema presenta propuesta comprobada y límites de su futura utilización; Gestor confirma.
8. Sistema revalida propuesta, pertenencia, contexto y autorización antes de conservar; un cambio esencial impide aplicar la propuesta anterior.
9. Sistema conserva previsión y evolución/trazabilidad necesarias sin modificar automáticamente Actas o actividades existentes.
10. Sistema comprueba resultado esencial y comunica previsión y alcance conservados.

No se ejecuta el uso de la plantilla ni se repite automáticamente una modificación indeterminada. Una propuesta distinta necesita comprobación y confirmación propias. Sin mecanismo de bloqueo o almacenamiento físico impuesto.

## 8. Flujos alternativos

| ID | Origen y recorrido |
| --- | --- |
| A1 | Paso 4: primera definición, preparar nueva previsión dentro de plantilla existente; continuar en 5 sin antecedentes ficticios. |
| A2 | Paso 4: revisión, recuperar identidad y definición anterior; continuar en 5. |
| A3 | Paso 5: programa/contenidos detallados no necesarios, omitir detalle sin inventarlo; continuar en 6. |
| A4 | Paso 5: Instructor no determinado, expresar perfil/capacitación cuando resulte suficiente; continuar en 6. |
| A5 | Paso 5: planificación relativa y recursos no concretados, conservar significado y necesidades sin fechas/reservas ficticias; continuar en 6. |
| A6 | Paso 7: no confirmación, comunicar finalización sin aplicar la propuesta; termina. |

## 9. Excepciones

| ID | Origen, impedimento y resultado |
| --- | --- |
| E1 | Paso 2: autorización insuficiente, conservar motivo permitido y comunicar impedimento. |
| E2 | Paso 3: plantilla/contexto insuficientes o pertenencia incorrecta, no crear plantilla, transferir previsión ni inventar referencias; impedir propuesta. |
| E3 | Paso 6: información esencial contradictoria o insuficiente, referencias incompatibles o condición obligatoria incumplida; no conservar propuesta como admisible. |
| E4 | Paso 8: cambio esencial o indeterminación de propuesta/contexto revalidados, impedir propuesta anterior sin sustituirla silenciosamente. |
| E5 | Pasos 9–10: conservación parcial, fallida o indeterminada, comunicar alcance real y límites sin afirmar éxito completo, rollback o ausencia absoluta de efectos. |

Los impedimentos previos conservan definición válida anterior; fallar al comunicar no borra datos válidamente conservados ni acredita entrega.

## 10. Postcondiciones

**Éxito:** previsión conservada en su Plantilla de Acta con contenido y contexto interpretables y trazabilidad/evolución necesarias. Utilización posterior sujeta a comprobación del destino.

**No confirmación/impedimento previo:** no se aplica propuesta ni se sustituye definición anterior válida.

**Límites de conservación:** se distingue lo conocido conservado de aquello que no puede afirmarse, sin repetición automática.

No se crea Acta o ActividadTeorica concreta ni se acredita disponibilidad, reserva, intervención, impartición, asistencia o cumplimiento. Las actividades ya constituidas conservan identidad y condiciones propias.

## 11. Reglas de negocio relacionadas

| Reglas | Aplicación |
| --- | --- |
| RN-FOR-003/005 | Previsión y realización diferenciadas; significado propio de las magnitudes temporales |
| RN-ACT-003 | Condiciones de Acta preservadas frente a cambios posteriores de fuentes |
| RN-CFG-002 | Contexto histórico de valores de Configuracion sin duplicación íntegra obligatoria |
| RN-AUD-001/002 | Histórico funcional interpretable e independiente de Auditoria |
| RN-NOR-006 | Una adaptación por plantilla no elude obligaciones superiores aplicables |

No se crean RN duplicadas para este objetivo.

## 12. Requisitos funcionales relacionados

RF-FOR-006 nuclear. RF-FOR-004 contextual para magnitudes temporales. RF-FOR-005 y CU-079 definen programa; RF-FOR-002/003 y CU-045 corresponden a realización/participación. Definir previsión no afirma esos resultados.

## 13. Procesos relacionados

No se inventa PRC de mantenimiento docente. PRC-002 y CU-009 aportan el contexto posterior de preparación de Acta, sin incluir su recorrido completo ni convertirlo en proceso principal de este mantenimiento.

## 14. Auditoría

Conservar actuación y cambio interpretables según reglas: responsable, origen, contenido y contexto pertinente. Auditoria complementa el histórico y no determina por sí sola las condiciones de una actividad existente. Sin activar auditoría universal o imponer registros físicos.

## 15. Notificaciones y comunicaciones

Comunicar al Gestor previsión y alcance conservados, no confirmación, impedimento o límites. No envío externo automático o destinatario secundario confirmado. Fallo de comunicación no revierte la conservación válida.

## 16. Conceptos del dominio implicados

Plantilla de Acta, PlantillaActividadTeorica, ProgramaTeorico, ContenidoTeorico, Fecha, Instructor/perfil y recursos pertinentes; Acta/ActividadTeorica como frontera de utilización posterior. DOM-003 §6.12 gobierna el significado; no se añaden clases, atributos, métodos o tablas.

## 17. Relaciones con otros casos de uso

| Caso | Relación funcional | Relación UML |
| --- | --- | --- |
| CU-009 | Utiliza opcionalmente la plantilla para preparar Acta; no la mantiene como objetivo | Sin include/extend confirmado |
| CU-079 | Define programa y contenidos que pueden referenciarse | Sin include/extend confirmado |
| CU-045 | Registra impartición efectiva, distinta de previsión reutilizable | Sin include/extend confirmado |

Compartir referencias o ejecutarse después no justifica relaciones UML.

## 18. Correspondencia UML canónica

**Use Case:** Definir y mantener previsiones docentes en una Plantilla de Acta.

**Documentation exacta:**

> Permite al Gestor autorizado definir o revisar previsiones docentes reutilizables mediante PlantillaActividadTeorica dentro de una Plantilla de Acta, comprobando pertenencia, coherencia y condiciones aplicables, con confirmación y conservación, sin crear actividades concretas, reservar recursos, acreditar realización o modificar automáticamente Actas existentes.

**Actor:** Gestor canónico de §4.

**Association:** Gestor — Definir y mantener previsiones docentes en una Plantilla de Acta, sin nombre visible.

**Documentation exacta:**

> El Gestor solicita y precisa las previsiones docentes de una Plantilla de Acta, confirma o no confirma la propuesta comprobada y recibe su alcance conservado o los límites e impedimentos dentro de su autorización efectiva.

Sin include, extend o generalización confirmados. Futura vista temática útil, sin UCD individual impuesto. [DA-079](../../07-diseno/DA-diagramas-actividad/02-gestion-academica/DA-079-Definir-y-mantener-previsiones-docentes-en-una-Plantilla-de-Acta.md) se justifica por definición/revisión, comprobaciones, confirmación y resultados. DS evaluado según DS-000 §§5/6.1: no se identifica colaboración temporal adicional que añada valor suficiente frente a CU/DA; no se reserva DS. Reevaluar si aparecen participantes/intercambios necesarios.

Guía separada: CU-080-Implementacion-Visual-Paradigm.md (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-080-Implementacion-Visual-Paradigm.md`).

## 19. Criterios de aceptación

1. Cada previsión pertenece a exactamente una Plantilla de Acta identificada; revisión recupera su identidad anterior.
2. Sólo se exige información pertinente; no Instructor concreto, fechas absolutas, recursos disponibles o detalle universal.
3. Magnitudes temporales y referencias conservan significado y coherencia, sin acreditar hechos.
4. Autorización y admisibilidad comprobadas antes de confirmación y revalidadas antes de conservar.
5. No confirmación e impedimento previos no aplican propuesta.
6. Conservación incompleta o indeterminada se comunica como límite sin rollback o repetición automática.
7. Actas y actividades constituidas no cambian automáticamente por modificar plantilla.
8. No se crea actividad concreta, reserva, intervención, impartición, asistencia o cumplimiento.
9. Fuente, DA, guías e índices coinciden en nombres, Documentation, flujos, rutas y estado.

## 20. Cuestiones abiertas y estado funcional

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.301 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales del documento; futura vista CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado. Sin impedimentos esenciales conocidos; guardar esta fase antes de decidir primera consolidación. Futura vista temática CU independiente.

**Antecedente de preparación y contraste material:**

**0.1 — En elaboración.** Delimitación y comprobación documental inicial realizadas. Pendientes revisión formal CU-000 §25, revisión global ARQ-000 §21.18 y fase En revisión antes de primera consolidación. Guía CU con materialización/contraste en futura vista temática independiente. Construcción y contraste material del DA cerrados (§26.299), sin ajustes pendientes. No se declara revisión formal completa ni materialización de los elementos CU.

**Contraste material cerrado 2026-10-21 (§26.299):** revisados visualmente **DA-079 — Definir y mantener previsiones docentes en una Plantilla de Acta.jpg** y estructuralmente **fav(20261021-183243).xmi** frente a la fuente canónica y la guía. Coinciden **27 nodos, dos particiones, 33 flujos, siete decisiones, dos Merge Nodes y catorce guardas**. Conformes nombres, tipos y marcadores de decisión/convergencia, pertenencias a particiones, Documentation del diagrama/particiones/nodos, guardas y extremos semánticos y gráficos. Documentation de Fin comprobada en XMI sin exigir su visibilidad en la imagen.

La imagen permite seguir primera definición/revisión, confirmación/no confirmación, impedimentos y límites de conservación. Nombres completos, guardas visibles y cruces con puentes distinguibles de conexiones reales. Convergencias y cuatro comunicaciones alternativas hacia el mismo Fin legibles. Actions con una entrada y una salida; sin sincronización o repetición automática. Sin diferencias materiales o ajustes pendientes en Visual Paradigm.

CU-080, DA-079 y guía DA mantienen **0.1 En elaboración**. Pendientes revisión formal CU-000 §25/DA-000 §19, revisión global ARQ-000 §21.18 y fase En revisión antes de primera consolidación. Guía CU **0.1 En elaboración**, con futura materialización/contraste en vista temática útil independiente; el XMI del DA no acredita Actor, Use Case o Association. DS sin nuevo identificador.

## 21. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: objetivo de mantenimiento reutilizable, Gestor canónico autorizado, sin actores secundarios ficticios o recursos convertidos en actores. |
| 7–10 | Conforme | CU §§2–3/17: no duplica utilización CU-009, impartición CU-045 o programa CU-079; definición inicial/revisión entregan el mismo resultado. |
| 11–17 | Conforme | CU §§5–10: disparador, precondiciones previas, controles en flujo, seis alternativas, cinco excepciones y cuatro resultados compatibles. |
| 18–21 | Conforme | CU §§11–13/16: RF-FOR-006, reglas vigentes y DOM-003 §6.12; PRC-002 sólo contextual, sin PRC docente inventado. |
| 22–25 | Conforme | CU §§14–15: histórico independiente de Auditoria, comunicaciones del alcance real y fuentes referenciadas sin duplicación íntegra. |
| 26 | Conforme | Relaciones funcionales y UML diferenciadas en CU §17. |
| 27–28 | No aplicable | No hay include/extend confirmados; justificación de ausencia en CU §§17–18. |
| 29–34 | Conforme | No relaciones por orden temporal, tecnología o traslación automática de históricos; fuente autocontenida. |
| 35–39 | Conforme | CU §18: UCD temático futuro, DA útil y contrastado, DS reevaluado sin colaboración adicional suficiente; no UML automático por elemento textual. |
| 40–42 | Conforme en alcance documental | Actor, Use Case y Association cotejados con guía CU. La reutilización/materialización futuras siguen pendientes de contraste propio; no se atribuyen al XMI del DA. |
| 43 | No aplicable | Primera consolidación; no cambio sobre un CU ya consolidado. |
| 44–48 | Conforme | Índices/estados coordinados, terminología estable, sin cuestión funcional esencial conocida que impida consolidar; identidad y evolución conservables. |

**Balance:** 48 criterios; 45 conformes y tres no aplicables (27/28/43).

**Fuentes contrastadas:** RF-FOR-006 y contexto RF-FOR-002/003/004/005; DOM-003 §§6.11–6.13; RN-FOR-003/005, RN-ACT-003, RN-CFG-002, RN-AUD-001/002 y RN-NOR-006. Fronteras CU-009 §3.3, CU-045 y CU-079; PRC-002 contextual. CU-000 §§9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. Sin modificar las fuentes ni consolidar globalmente DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna, coherencia entre documentos, referencias, enlaces/rutas locales del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas: 17 aspectos comprobados. Escenarios: primera definición, revisión, perfil sin Instructor concreto, detalle no necesario, planificación relativa, recursos no concretados, no confirmación, impedimento y conservación limitada. Sin datos oficiales inventados o carga ejecutada. No se declara comprobación universal de enlaces web o rutas históricas.

**Revisión formal y global 2026-10-21 (§26.300):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 40 conformes y tres no aplicables (17/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.299; no se requieren cambios funcionales, nombres, Documentation o conexiones del modelo.

CU-080, DA-079 y guía DA pasan a **0.1 — En revisión** para guardar una fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración**: revisión documental completada y materialización/contraste en futura vista temática útil pendientes de forma independiente. No se declara todavía primera consolidación.

**Primera consolidación 2026-10-21 (§26.301):** CU-080, DA-079 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.300), contraste material cerrado (§26.299) y revisión global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno conformes; sin pendientes esenciales conocidos dentro del alcance consolidado.

Guía CU mantiene **0.1 — En elaboración** por materialización/contraste en futura vista temática útil pendientes; revisión documental cerrada. No se exige UCD individual ni DS adicional. Sin cambios funcionales, de nombres, Documentation, guardas o conexiones respecto del modelo material contrastado.

**Revisión global ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna, coherencia entre documentos, referencias, enlaces/rutas locales del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas: 17 aspectos comprobados. Escenarios: primera definición, revisión, perfil sin Instructor concreto, detalle no necesario, planificación relativa, recursos no concretados, no confirmación, impedimento y conservación limitada. Sin datos oficiales inventados o carga ejecutada. No se declara comprobación universal de enlaces web o rutas históricas.

Dictamen final: responsabilidad, alcance, fuentes, comportamiento, contexto e histórico, guías e índices coordinados. No consolidación global implícita de DOM-002/RF-000 ni de una carga o implementación.
