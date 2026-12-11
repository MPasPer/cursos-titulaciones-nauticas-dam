# CU-081 — Consultar registros de Auditoria

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-081 — Consultar registros de Auditoria |
| **Identificador** | CU-081 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-21 |
| **Última revisión** | 2026-10-21 |
| **Descripción** | Permite exclusivamente al Administrador del Sistema con autorización efectiva consultar registros de Auditoria y su detalle permitido dentro de un ámbito y criterios interpretables, distinguiendo coincidencias, consulta sin coincidencias, impedimentos y límites, sin modificar registros, cambiar auditabilidad o acreditar por sí mismo hechos del dominio. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-031 · CU-032 · CU-033 · CU-034 · CU-081 · DA-080 |
| **Dependencias** | RF-AUD-009 · RN-AUD-021 · RN-SEG-001 · RN-AUD-002/008/009/010/011/014/015/016/017 · DOM-003 §§12.12–12.14 |
| **Palabras clave** | Auditoria, consulta, autorización, ámbito, criterios, coincidencias, correlación, límites |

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

Conocer información de actuaciones auditadas ya conservadas, con detalle y contexto interpretables dentro del ámbito autorizado. La búsqueda y la lectura del detalle pertinente forman un mismo objetivo; consultar por elemento no crea otro CU por cada criterio.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo funcional | CU-13-auditoria |
| Actor principal | Administrador del Sistema con autorización efectiva de consulta para el ámbito y contenido |
| Actores secundarios | Ninguno confirmado |
| Prioridad | P1/P2, inventario §16.14 |
| Proceso principal | No se identifica un PRC específico de consulta de Auditoria |
| Requisito nuclear | RF-AUD-009 |
| Resultado | Consulta con coincidencias, sin coincidencias, limitada/indeterminada o impedida |

Selección y fuentes en inventario §26.303; inicio §26.304. La existencia de registro automático y de administración de auditabilidad no absorbía esta consulta protegida.

## 3. Alcance

Identificar finalidad, ámbito y criterios; comprobar autorización; delimitar información permitida; recuperar registros y detalle disponible; interpretar origen, elemento, acción, desenlace y cambios cuando existan; utilizar correlaciones conservadas pertinentes; revalidar respuesta y comunicar alcance y límites.

Los criterios pueden referirse a elemento, actuación, contexto temporal, origen o Usuario actor cuando proceda; no se exige completarlos todos, un formato físico o un Usuario actor en todas las Auditorias. La identidad del solicitante es distinta del Usuario actor que pueda constar en un registro. No se confunden marcas temporales técnicas con Fecha funcional.

La autorización delimita registros y contenido antes de recuperarlos o presentarlos; ningún filtro, enlace o correlación amplía permisos. Una coincidencia permitida no da acceso automático a registros relacionados. No se comunican existencia, identificadores, recuentos o detalles de registros protegidos fuera del ámbito permitido. La consulta general no se convierte en autorización sobre todas las Empresas, ámbitos o elementos.

Consulta completada sin coincidencias significa sólo ausencia de coincidencias dentro de criterios y alcance efectivamente consultados. Fallo de recuperación, cobertura insuficiente o resultado indeterminado no equivalen a conjunto vacío. Una respuesta limitada podrá conservar la parte interpretable, indicando sus límites sin presentarla como resultado íntegro o reconstrucción histórica completa.

Una correlación se utiliza sólo si está conservada y es pertinente, respetando autorización de cada registro y sin inferirla por mera similitud de nombres o Fechas. No se exige recuperar todos los registros del Sistema, una instantánea técnica o un agregado persistente. Ajustar criterios para otra búsqueda es una nueva solicitud, sin bucle de reintento automático.

Fuera de alcance: modificar/eliminar Auditorias, cambiar política de auditabilidad (CU-031/032/033/034), reconstruir registros inexistentes, resolver una investigación completa, rectificar hechos, exportar informes, acreditar cumplimiento o sustituir histórico/evidencia funcional. La consulta no concede permisos ni crea Roles. No se inicia diseño de clases, almacenamiento, particionamiento o implementación.

## 4. Actores

**Administrador del Sistema** canónico según CU-000 §9.5 bis. La decisión funcional expresa del autor reserva exclusivamente a este actor la consulta de Auditoria, recogida en RN-AUD-021 y RF-AUD-009. Una misma persona que actúe como Gestor u otro actor deberá utilizar el contexto de Administrador del Sistema para consultar; disponer de una cuenta o de permisos genéricos no habilita por sí mismo esta actuación. La condición administrativa tampoco sustituye la autorización efectiva para el ámbito y contenido concretos.

**Documentation canónica del Actor:**

> Actor funcional externo que actúa bajo el contexto administrativo correspondiente para iniciar y realizar actuaciones de administración del Sistema que requieran dicha responsabilidad, sin que su condición implique por sí misma autorización universal ni equivalencia con otros papeles funcionales que pueda desempeñar la misma persona.

Sin actores secundarios confirmados. Auditoria, elemento auditado, Usuario actor de una actuación histórica y mecanismos internos no son actores por figurar en los registros. Reutilizar el Actor Administrador del Sistema sin crear una variante por permiso.

## 5. Disparador

El Administrador del Sistema solicita conocer registros de Auditoria y su detalle autorizado para una finalidad y ámbito identificables.

## 6. Precondiciones

Existe contexto de identidad de acceso verificable del solicitante; su condición de Administrador del Sistema y la autorización concreta se comprueban durante el recorrido. No se exige que existan coincidencias o que la consulta sea admisible; autorización, criterios, disponibilidad de información y suficiencia se comprueban durante el recorrido.

## 7. Flujo principal

1. Administrador del Sistema solicita consulta y expresa finalidad y contexto.
2. Sistema determina contexto administrativo y comprueba condición de Administrador del Sistema y autorización efectiva de consulta.
3. Administrador del Sistema precisa criterios pertinentes; Sistema comprueba interpretación y ámbito admisible antes de recuperar información protegida.
4. Sistema recupera coincidencias y detalle permitido dentro del alcance autorizado, utilizando correlación conservada sólo cuando corresponda.
5. Sistema comprueba si la consulta proporciona fundamento suficiente para interpretar su alcance. Distingue consulta completada con coincidencias, sin coincidencias y resultado limitado o indeterminado.
6. Sistema delimita respuesta y fundamento según el resultado, sin afirmar existencia o contenido protegido fuera de autorización.
7. Sistema revalida autorización, alcance y contenido antes de presentar; si no puede sostener una respuesta protegida, comunica impedimento sin revelar registros.
8. Sistema conserva la trazabilidad de consulta que sea exigible según reglas aplicables y comprueba su suficiencia. No genera Auditoria recursiva universal.
9. Sistema comunica el resultado autorizado, criterios, alcance efectivamente consultado y límites conocidos, diferenciando los resultados.

No se exige confirmación adicional para una consulta admisible que no modifica registros. No se implementa bloqueo, transacción, paginación o espera técnica.

## 8. Flujos alternativos

| ID | Origen y recorrido |
| --- | --- |
| A1 | Paso 3, consulta por elemento u otro criterio pertinente: delimitar mismo objetivo y continuar en 4 sin otro CU. |
| A2 | Paso 4, hay correlación conservada pertinente: utilizar sólo registros/detalles permitidos; continuar en 5 sin afirmar reconstrucción completa. |
| A3 | Paso 5, consulta fiable sin coincidencias: delimitar resultado vacío dentro del ámbito efectivamente consultado y continuar en 7. |
| A4 | Paso 5, información/cobertura insuficiente o indeterminada: delimitar parte interpretable y límites conocidos; continuar en 7, sin convertir fallo en vacío. |
| A5 | Paso 8, no hay trazabilidad adicional exigible: considerar satisfecha la obligación aplicable sin inventar registros; continuar en 9. |

## 9. Excepciones

| ID | Origen y efecto |
| --- | --- |
| E1 | Paso 2, falta autorización: reunir impedimento y conservar motivo/trazabilidad permitidos; comunicar sin existencia o detalle protegido. |
| E2 | Paso 3, criterios/ámbito esenciales ambiguos o inadmisibles: no ejecutar consulta indeterminada, ampliar ámbito o elegir otra búsqueda silenciosamente; comunicar impedimento. |
| E3 | Pasos 4–5, fallo o resultado incompleto: seguir A4 sin afirmar ausencia de registros o resultado completo. |
| E4 | Paso 7, cambio de autorización/contexto o imposibilidad de asegurar contenido permitido: impedir presentación protegida, aunque exista recuperación previa; comunicar alcance permitido. |
| E5 | Paso 8, trazabilidad exigible insuficiente o indeterminada: comunicar límite de la actuación sin declarar consulta íntegramente completada ni exponer datos no autorizados. |

Comunicación fallida no prueba recepción ni revierte hechos conservados. Los impedimentos no modifican Auditorias o política; tampoco justifican inventar registros o reintentar automáticamente.

## 10. Postcondiciones

**Con coincidencias:** información permitida comunicada con alcance, criterios y límites, sin afirmar completitud del histórico fuera de consulta.

**Sin coincidencias:** consulta completada sobre alcance interpretable sin resultados permitidos coincidentes; no prueba de ausencia histórica de actuaciones.

**Limitada/indeterminada:** parte interpretable y límites comunicados sin resultado íntegro, vacío ficticio o revelación protegida. Si el límite afecta a trazabilidad exigible, se expresa separadamente.

**Impedida:** no se presenta información protegida, se conserva motivo permitido y se comunica impedimento.

En todos los casos registros auditados y política no se modifican; no se acredita cumplimiento, validez de hechos o reconstrucción completa del dominio.

## 11. Reglas de negocio relacionadas

| Reglas | Aplicación |
| --- | --- |
| RN-AUD-021 y RN-SEG-001 | Consulta protegida, ámbito y contenido bajo autorización efectiva |
| RN-AUD-002/008/017 | Auditoria distinta de histórico y evidencia funcional |
| RN-AUD-009/010/015 | Usuario actor histórico opcional, cambios conservados y correlación interpretables |
| RN-AUD-011/014 | Inmutabilidad y preservación frente a cambios de auditabilidad |
| RN-AUD-016 | Trazabilidad sin recursividad universal |

RN-AUD-012 reserva la administración de política; RN-AUD-021 establece además la exclusividad de consulta del Administrador del Sistema. Ambas actuaciones mantienen autorización y objetivo propios.

## 12. Requisitos funcionales relacionados

RF-AUD-009 nuclear. RF-AUD-002/005/006/008 aportan registro, cambios, inmutabilidad y correlación disponibles; no son actuaciones que la consulta deba ejecutar como nuevos hechos. RF-AUD-007 delimita administración de política fuera de alcance.

## 13. Procesos relacionados

No se identifica PRC específico que deba inventarse para completar la ficha. Los procesos productores de hechos aportan registros consultables cuando corresponda sin ejecutarse por esta consulta.

## 14. Auditoría

Conservar trazabilidad de la propia consulta sólo cuando las reglas aplicables la exijan, con alcance y límites interpretables. No se somete Auditoria a una cadena recursiva de Auditorias. La infraestructura y su protección excepcional permanecen fuera del diseño funcional de este CU.

## 15. Notificaciones y comunicaciones

Responder al Administrador del Sistema con coincidencias, vacío, límites o impedimento y con información permitida de alcance. No envío externo, destinatario secundario o Notificacion automática confirmados. Un límite no puede comunicar recuentos o detalles que amplíen derechos.

## 16. Conceptos del dominio implicados

Auditoria, identidad de acceso del Administrador del Sistema solicitante distinta de Usuario actor histórico opcional, elemento auditado, origen, acción, desenlace, cambios y correlación cuando existan. Rol/Permiso condicionan autorización. DOM-003 §§12.12–12.14 aporta significado; sin nuevas clases, atributos, métodos o tablas.

## 17. Relaciones con otros casos de uso

| Casos | Frontera funcional | Relación UML |
| --- | --- | --- |
| CU-031/032/033/034 | Gestión de auditabilidad distinta de consulta de registros | Sin include/extend confirmado |
| CU productores de actuaciones auditadas | Pueden aportar información existente sin ejecutarse otra vez | Sin include/extend por esa dependencia |

Investigación, informes/exportaciones o mantenimiento de permisos requieren objetivos propios; no se incluyen por afinidad temática.

## 18. Correspondencia UML canónica

**Use Case:** Consultar registros de Auditoria.

**Documentation exacta:**

> Permite exclusivamente al Administrador del Sistema con autorización efectiva consultar registros de Auditoria y su detalle permitido dentro de un ámbito y criterios interpretables, distinguiendo coincidencias, consulta sin coincidencias, impedimentos y límites, sin modificar registros, cambiar auditabilidad o acreditar por sí mismo hechos del dominio.

**Actor:** Administrador del Sistema canónico de §4.

**Association:** Administrador del Sistema — Consultar registros de Auditoria, sin nombre visible.

**Documentation exacta:**

> El Administrador del Sistema solicita la consulta, precisa su finalidad y criterios dentro del ámbito permitido y recibe información autorizada y su alcance o los impedimentos y límites conocidos.

Sin include, extend o generalización confirmados; futura vista temática útil sin UCD individual impuesto. [DA-080](../../07-diseno/DA-diagramas-actividad/07-auditabilidad/DA-080-Consultar-registros-de-Auditoria.md) justificado por autorización, suficiencia, coincidencias/vacío/límites y presentación protegida. DS evaluado según DS-000 §§5/6.1: sin colaboración temporal adicional que añada suficiente valor frente a CU/DA; no DS reservado. Reevaluar si cambia la interacción.

Guía: CU-081-Implementacion-Visual-Paradigm.md (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-081-Implementacion-Visual-Paradigm.md`).

## 19. Criterios de aceptación

1. Consulta exclusiva del Administrador del Sistema, con condición administrativa y autorización por ámbito, registros y contenido comprobadas antes de recuperar/presentar información protegida.
2. Criterios y correlación no amplían permisos; solicitante y Usuario actor histórico distintos.
3. Coincidencias, vacío, impedimento y límites expresan resultados diferentes y sustentados.
4. Fallo/cobertura insuficiente no se convierten en resultado vacío o completo.
5. No se modifican registros o política ni se inventan Auditorias.
6. Ausencia de coincidencias no acredita ausencia histórica, cumplimiento o validez del hecho.
7. Revalidación impide respuesta protegida si contexto/permiso dejan de ser suficientes.
8. Trazabilidad exigible comprobada sin recursividad universal; límites comunicados con alcance real.
9. Fuente, guías, diagrama e índices coordinados; sin dependencia técnica prematura.

## 20. Cuestiones abiertas y estado funcional

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.308 después de fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales; consulta exclusiva del Administrador del Sistema y futura vista CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final; contraste material cerrado y consulta exclusivamente administrativa. Guardar esta fase antes de decidir primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste material:**

**0.1 — En elaboración.** Comprobación documental inicial realizada; revisión formal CU-000 §25, global ARQ-000 §21.18 y fase En revisión pendientes antes de primera consolidación. Guía CU con materialización/contraste futuro independientes. Construcción y contraste material del DA cerrados (§26.306), sin ajustes pendientes. No se declara revisión formal completa ni materialización de los elementos CU.

**Contraste material cerrado 2026-10-21 (§26.306):** revisados visualmente **DA-080 — Consultar registros de Auditoria.jpg** y estructuralmente **fav(1).xmi** frente a fuente y guía corregidas según §26.305. Coinciden **24 nodos, dos particiones, 29 flujos, seis decisiones, dos Merge Nodes y doce guardas**. Nombres, tipos y marcadores de decisión/convergencia, pertenencias, Documentation del diagrama/particiones/nodos, guardas y extremos semánticos y gráficos conformes. Incluida Documentation de Fin, comprobada en XMI sin exigir que aparezca en la imagen.

La partición **Administrador del Sistema** y las Documentation de contexto/autorización coinciden con la consulta exclusivamente administrativa. La identidad de acceso y el Usuario actor histórico opcional conservan significado propio. Imagen legible: coincidencias, consulta sin coincidencias y límites confluyen antes de revalidar respuesta; tres impedimentos convergen por separado. Cruces con puentes diferenciados de conexiones; tres comunicaciones terminales hacia el mismo Fin identificables. Cada Action tiene una entrada y una salida, sin sincronización o repetición automática. Sin diferencias materiales o ajustes pendientes en Visual Paradigm.

CU-081, DA-080 y guía DA mantienen **0.1 En elaboración**. Pendientes revisión formal CU-000 §25/DA-000 §19, revisión global ARQ-000 §21.18 y fase En revisión antes de primera consolidación. Guía CU **0.1 En elaboración** por futura materialización/contraste en vista temática útil independiente; el XMI del DA no acredita Actor, Use Case o Association. DS sin nuevo identificador.

## 21. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: objetivo único, Administrador del Sistema exclusivo y canónico, autorización concreta independiente de cuenta y Usuario actor histórico; sin actor secundario artificial. |
| 7–10 | Conforme | CU §§2–3/17: consulta y detalle de registros diferenciados de política CU-031/032/033/034, investigación, exportación y hechos del dominio; consulta por elemento como criterio. |
| 11–17 | Conforme | CU §§5–10: precondiciones previas, controles en flujo, cinco alternativas y cinco excepciones, coincidencias/vacío/límites/impedimento con postcondiciones coherentes. |
| 18–21 | Conforme | RF-AUD-009, RN-AUD-021/RN-SEG-001 y conceptos DOM-003 §§12.12–12.14 sustentan consulta, protección e interpretación; sin PRC inventado. |
| 22–25 | Conforme | CU §§11–16: Auditoria distinta de evidencia e histórico, comunicación de alcance y límites protegidos y trazabilidad referenciada sin duplicar fuentes. |
| 26 | Conforme | CU §17 diferencia relación funcional de relación UML. |
| 27–28 | No aplicable | No existen include/extend confirmados; ausencia justificada por los objetivos y fuentes. |
| 29–34 | Conforme | No conexiones por orden temporal, tecnología o copia automática de históricos; el objetivo se entiende sin documentos antiguos. |
| 35–39 | Conforme | CU §18: futura vista UCD útil, DA justificado y contrastado, DS evaluado sin valor adicional suficiente; sin conversión mecánica de todo texto a UML. |
| 40–42 | Conforme en alcance documental | Actor Administrador del Sistema, Use Case y Association con Documentation cotejada con guía CU; materialización/reutilización en futura vista pendientes expresamente, sin atribuirlas al XMI del DA. |
| 43 | No aplicable | Primera consolidación; no modificación de un CU anteriormente consolidado. |
| 44–48 | Conforme | Índices y ciclo documental coordinados, terminología consistente, sin cuestiones esenciales conocidas; identidad y responsabilidad conservables. |

**Balance:** 48 criterios, 45 conformes y tres no aplicables (27/28/43).

**Contraste transversal:** RF-AUD-009 y fronteras RF-AUD-002/005/006/007/008; RN-AUD-021, RN-SEG-001 y RN-AUD-002/008/009/010/011/012/014/015/016/017; DOM-003 §§12.12–12.14. Exclusividad administrativa de §26.305 respetada sin convertir el Usuario actor histórico en Actor de consulta. CU-000 §§9.4/9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002 y NOM-004 §§10–10.4, ARQ-000 §21.18. Sin PRC de consulta identificado ni nuevas relaciones UML por dependencia de información.

**Revisión global ARQ-000 §21.18:** comprobados propósito, alcance, estructura, coherencia interna, coherencia con otras fuentes, referencias, enlaces/rutas locales del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas: 17 aspectos. Escenarios: administrador autorizado, otro contexto no habilitado, criterios inadmisibles, coincidencias, consulta vacía, recuperación limitada, cambio de autorización y trazabilidad no exigible o insuficiente. Sin ejemplos que aparenten registros reales. No se declara comprobación universal de enlaces web o rutas históricas ajenas al alcance.

**Revisión formal y global 2026-10-21 (§26.307):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 39 conformes y cuatro no aplicables (17/25/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados, sin impedimentos esenciales conocidos. Contraste material cerrado §26.306 y exclusividad del Administrador del Sistema §26.305 confirmados. Sin nuevas correcciones funcionales o del modelo.

CU-081, DA-080 y guía DA pasan a **0.1 — En revisión** para guardar una fase diferenciada antes de primera consolidación. Guía CU mantiene **0.1 — En elaboración** con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-21 (§26.308):** CU-081, DA-080 y guía DA alcanzan **1.0 — Consolidado** tras fase **0.1 En revisión guardada** (§26.307), contraste material cerrado (§26.306) y revisión global final. Consulta exclusiva del **Administrador del Sistema**, con autorización efectiva para ámbito y contenido. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno conformes; sin pendientes esenciales conocidos en el alcance consolidado.

Guía CU mantiene **0.1 — En elaboración** por futura materialización/contraste en vista temática útil pendientes; revisión documental cerrada. Sin UCD individual exigido o nuevo DS, y sin cambios de nombres, Documentation, guardas o conexiones respecto del modelo material contrastado.

**Revisión global ARQ-000 §21.18:** comprobados propósito, alcance, estructura, coherencia interna, coherencia con otras fuentes, referencias, enlaces/rutas locales del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas: 17 aspectos. Escenarios: administrador autorizado, otro contexto no habilitado, criterios inadmisibles, coincidencias, consulta vacía, recuperación limitada, cambio de autorización y trazabilidad no exigible o insuficiente. Sin ejemplos que aparenten registros reales. No se declara comprobación universal de enlaces web o rutas históricas ajenas al alcance.

Dictamen final: responsabilidad, protección, ámbitos/resultados, correlación, inmutabilidad e histórico, fuentes, guías e índices coordinados. Consolidación documental de estos elementos; no consolidación global implícita de DOM-002/RF-000, de una implementación o de datos.
