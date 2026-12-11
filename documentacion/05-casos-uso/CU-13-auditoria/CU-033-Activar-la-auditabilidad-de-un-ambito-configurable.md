# CU-033 — Activar la auditabilidad de un ámbito configurable

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-033 — Activar la auditabilidad de un ámbito configurable |
| **Identificador** | CU-033 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-07 |
| **Última revisión** | 2026-10-07 |
| **Descripción** | Permite al Administrador del Sistema autorizado activar la auditabilidad de un elemento o ámbito configurable dentro de los límites responsables, conservando el resultado y su trazabilidad protegida y preservando las Auditorias anteriores, sin duplicar una activación ya efectiva ni cancelar automáticamente solicitudes de desactivación. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-031 · CU-032 · CU-033 · DA-032 |
| **Dependencias** | RF-AUD-007/002 · RN-AUD-012/013/014 · RN-CFG-001/008 · DOM-003 §§12.13/12.15–12.16 |
| **Palabras clave** | auditabilidad, activación, Administrador del Sistema, Auditoria, Configuracion, Tipo, protección, histórico |

---

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas e impedimentos](#5-alternativas-e-impedimentos)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Revisión global y primera consolidación](#9-revisión-global-y-primera-consolidación)

---

## 1. Objetivo y selección

Activar de forma protegida y trazable la auditabilidad de un elemento o ámbito configurable cuya variación esté permitida, o reconocer que ya está activa sin duplicar efectos. El Administrador recibe el resultado efectivo de su actuación.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-13-auditoria |
| Actor principal | Administrador del Sistema bajo contexto administrativo y autorización efectiva específicos |
| Actores secundarios | Ninguno confirmado |
| Resultados | Auditabilidad activada; ya activa sin nuevo cambio; o activación no realizada por impedimento |

La capacidad identificada como candidata en el inventario justifica este objetivo. RF-AUD-007 exige expresamente activación protegida y trazable, y RN-AUD-012/013/014 aportan responsabilidad administrativa y preservación histórica. No se inicia por numeración ni se duplica la solicitud de desactivación de CU-031 o el refrendo y aplicación de CU-032.

## 2. Alcance y fronteras

Incluye identificar elemento o ámbito y contexto, comprobar autorización, recuperar auditabilidad y antecedentes, precisar activación pretendida, validar admisibilidad y valorar si hace falta modificar la situación efectiva. Conserva el resultado y su trazabilidad protegida y comunica activación, ausencia de cambio o impedimento.

Solo se modifica un ámbito cuya variación esté permitida por reglas funcionales, normativas y de seguridad. La condición de Administrador no implica permiso universal. No se reduce ningún requisito superior ni se alteran otros ámbitos mediante una activación genérica.

RF-AUD-007 no impone a la activación el mismo periodo de seguridad requerido para desactivar. Por tanto no se traslada automáticamente la secuencia de solicitud inicial, espera y refrendo de CU-031/CU-032 a este CU. Esto tampoco elimina condiciones de protección adicionales que establezcan las fuentes responsables. La granularidad y representación concreta de la política siguen pendientes de diseño; no se inventan duración, mecanismo, atributo, clase Auditable o ConfiguracionAuditoria.

Se precisa alcance suficiente para interpretar qué cambia y cuándo, y qué Administrador interviene. Una regla o antecedente imprescindible indeterminado impide afirmar activación válida. El conjunto de cambio, resultado y trazabilidad exigible debe conservarse de forma íntegra y protegida, sin prescribir transacción, rollback o formato técnico. La política no puede impedir conservar la trazabilidad de su propia activación, incluso si antes el ámbito no era auditable.

Un ámbito ya auditable no se activa de nuevo ni se comunica como nuevo cambio. Pueden existir solicitudes previas de desactivación: se interpretan según reglas responsables, sin cancelarlas, refrendarlas, sustituirlas o reiniciar sus periodos automáticamente. Este CU no define política universal de concurrencia o prioridad entre actuaciones.

Activar produce únicamente efectos futuros permitidos. No reconstruye ni fabrica Auditorias de actuaciones pasadas ni modifica, elimina, oculta o reinterpreta las ya registradas. El histórico funcional permanece en sus hechos propios; Auditoria lo complementa y no se exige auditoría recursiva de sus registros.

Clasificaciones de acción, origen y resultado de Auditoria mediante Tipo mantienen apartados generales diferenciados y hojas admisibles extensibles, sin listas de opciones cerradas ni código por opción. El catálogo completo conserva su pendiente centralizado.

Quedan fuera desactivar, solicitar o refrendar desactivación, cancelar solicitudes, consultar Auditorias, mantener toda la configuración y cambiar la Configuracion asignada a Empresa de CU-023. No se deduce include/extend con otros CU por relación temporal o compartir auditabilidad.

## 3. Disparador y precondiciones

**Disparador:** Administrador del Sistema solicita activar la auditabilidad de un elemento o ámbito configurable.

Debe poder identificarse ámbito y contexto administrativo para comprobar autorización y recuperar situación y reglas responsables. Autorización, suficiencia, admisibilidad y necesidad de cambio se comprueban en el recorrido; no se presume auditabilidad desactivada por iniciar la actuación.

## 4. Flujo principal

1. Administrador solicita activación e identifica elemento o ámbito pretendido.
2. Sistema identifica ámbito y contexto y comprueba autorización específica.
3. Sistema recupera auditabilidad efectiva, reglas responsables y antecedentes y comprueba suficiencia.
4. Administrador precisa alcance y fundamentos de la activación pretendida.
5. Sistema valida admisibilidad, límites superiores, compatibilidad de antecedentes y conservación íntegra exigible.
6. Sistema valora la situación actual y determina que es necesario activar auditabilidad.
7. Sistema aplica exclusivamente la activación permitida y conserva resultado y alcance futuro.
8. Sistema conserva trazabilidad protegida de qué se solicitó y aplicó, cuándo, sobre qué ámbito y qué Administrador intervino, diferenciando situación previa y posterior cuando corresponda.
9. Sistema comunica activación efectivamente realizada, sin reinterpretar Auditorias anteriores ni cancelar solicitudes previas automáticamente.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Ya auditable dentro del alcance admisible | No duplicar activación; conservar ausencia de cambio y trazabilidad exigible y comunicar auditabilidad ya activa |
| Sin autorización | No modificar; conservar motivo y protección previa, sin divulgar información no autorizada |
| Ámbito, reglas o antecedentes esenciales insuficientes | No afirmar admisibilidad ni activación válida; conservar motivo y situación efectiva |
| Activación pretendida no admisible | No modificar ámbito ni obligaciones superiores; comunicar motivo |
| Solicitud previa de desactivación | Interpretar según reglas responsables, sin cancelación, refrendo, sustitución o reinicio temporal automáticos |

Las tres negativas previas confluyen en activación no realizada. Ya activa es una alternativa válida sin nuevo cambio, distinta de impedimento. No se crea una política universal de reintentos.

Una falta esencial que impida conservación íntegra no se comunica como activación satisfactoria. Una incidencia posterior de comunicación no revierte por sí sola una activación válidamente conservada; debe distinguirse el resultado real de la incidencia. Si hay resultado indeterminado se conserva y comunica su alcance sin presentar éxito ficticio o un rollback técnico obligatorio.

## 6. Postcondiciones e histórico

Con nueva activación: ámbito auditable dentro del alcance permitido y resultado y trazabilidad interpretables. Sin cambio por estar ya activo: auditabilidad previa mantenida y ausencia de nuevo efecto comunicada. Con impedimento: situación efectiva previa preservada, con motivo y trazabilidad exigibles.

Ningún resultado cancela automáticamente una solicitud de desactivación ni reinterpreta sus antecedentes. Auditorias anteriores y hechos funcionales conservan su significado; activar no implica auditar retroactivamente actuaciones anteriores.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| RF-AUD-007 | Activación protegida y trazable sin imponer el mismo periodo de seguridad de desactivación |
| RN-AUD-012/013/014 | Actor administrativo, trazabilidad de política y conservación de Auditorias anteriores |
| RN-CFG-001/008 | Límites de configuración y obligaciones superiores |
| DOM-003 §§12.13/12.15–12.16 | Clasificaciones Tipo, activación protegida e histórico funcional diferenciado de Auditoria |
| RF-AUD-002 | Contenido contextual de trazabilidad |
| CU-031 y CU-032 | Fronteras de solicitud de desactivación y refrendo/aplicación, sin reproducción dentro de la activación |
| CU-000 §9.5 bis | Actor canónico Administrador del Sistema bajo autorización específica |

No se confirma PRC directo específico; el respaldo explícito de RF/RN/DOM justifica la capacidad sin forzar correspondencia con un proceso ajeno.

**Nombre UML:** Activar la auditabilidad de un ámbito configurable.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema autorizado activar la auditabilidad de un elemento o ámbito configurable dentro de los límites responsables, conservando el resultado y su trazabilidad protegida y preservando las Auditorias anteriores, sin duplicar una activación ya efectiva ni cancelar automáticamente solicitudes de desactivación.

**Association Administrador del Sistema → Activar la auditabilidad de un ámbito configurable — Documentation exacta:**

> Administrador del Sistema solicita y precisa una activación de auditabilidad bajo contexto administrativo y autorización efectiva específicos, sin que su papel habilite cualquier cambio o la cancelación automática de una solicitud previa de desactivación.

DA-032 justificado por autorización, suficiencia, admisibilidad y cambio necesario, tres resultados y protección histórica. DS evaluado conforme a DS-000 §5: sin colaboración temporal adicional confirmada para esta actuación conceptual; no se reserva número. Use Case y Association se materializarán en futura vista temática útil, sin UCD aislado.

## 8. Aceptación y estado

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-07. DA-032 y guía DA también 1.0 Consolidados. Contraste material cerrado mediante imagen DA-032 — Activar la auditabilidad de un ámbito configurable.jpg y fav(6).xmi: 21 nodos, dos particiones, 24 Control Flows, cuatro Decision Nodes y un Merge Node. Nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y guardas conformes, sin diferencias. Cada Action tiene una entrada; Inicio no tiene entrada y Fin no tiene salida. Revisión visual y estructural conformes: activación efectiva, ya activa sin cambio e impedimento diferenciados. No quedan cambios necesarios en Visual Paradigm.

No quedan pendientes esenciales del objetivo delimitado. Activación protegida, ya activa sin cambio e impedimento permanecen diferenciados; solicitudes y Auditorias anteriores conservan su significado. Guía CU 0.1 En elaboración con revisión documental completada; pendientes materialización y contraste en futura vista temática. Granularidad y representación de la política conservan pendientes propios de diseño.

## 9. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.2 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; esta consolidación no las cierra.

RF-AUD-007 distingue activación protegida de desactivación diferida sin imponer el mismo periodo. RN-AUD-012/013/014 reservan responsabilidad administrativa, trazabilidad de política e histórico inalterable. RN-CFG-001/008 preservan límites superiores. DOM-003 §§12.13/12.15–12.16 diferencia clasificaciones Tipo e histórico funcional de Auditoria. La activación no cancela automáticamente solicitudes anteriores ni añade Auditorias retroactivas. Granularidad y representación de la política mantienen pendientes de diseño.

Evaluados **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: activación protegida de ámbito configurable con resultado efectivo, ya activo sin cambio o impedimento. |
| 2 | existe un actor externo justificable; | Conforme | Administrador del Sistema solicita y precisa la activación desde fuera del Sistema. |
| 3 | el actor principal está correctamente identificado; | Conforme | RF-AUD-007 y RN-AUD-012 reservan actuación administrativa bajo autorización específica. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §1 no confirma secundarios; no añade segundo administrador, servicio o temporizador. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Actor administrativo no es Auditoria, Configuracion, permiso ni componente. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1–3 y guía separan Persona, papel administrativo, identidad y autorización efectiva por ámbito. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 diferencia activación de CU-031/032, cancelación, consulta y CU-023 de asignación de Configuracion. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Resultado propio de activación; validación, recuperación y trazabilidad son pasos del mismo objetivo. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No agrupa toda política de auditabilidad ni actuaciones de solicitud, refrendo y cancelación. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita ámbito permitido, protección, ausencia de duplicación e histórico. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Administrador solicita activar auditabilidad de elemento o ámbito configurable. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3 requiere ámbito identificable y contexto; autorización, suficiencia, admisibilidad y necesidad se comprueban en el flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 identifica, comprueba, recupera, precisa, valida, valora, activa, conserva y comunica. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: ya auditable es alternativa válida sin nuevo cambio; solicitudes anteriores se interpretan sin efectos automáticos. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 distingue falta de autorización, contexto e inadmisibilidad de la alternativa ya activa. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 diferencia activación efectiva, mantenimiento de auditabilidad previa y preservación ante impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6 permiten comprender los tres resultados y su trazabilidad sin convertir intento en éxito. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 remite a RN-AUD-012/013/014 y RN-CFG-001/008 como fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-AUD-007 respalda activación protegida; RF-AUD-002 contenido contextual de trazabilidad. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §7 declara ausencia de PRC directo confirmado; no atribuye procedimiento a un proceso ajeno. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Auditabilidad, Auditoria, Configuracion y Tipo conservan significado canónico; sin clases nuevas. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §2 separa histórico funcional de Auditoria y excluye recursión obligatoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 y §5 incluyen comunicación de activación, ya activa e impedimento; incidencia posterior diferenciada. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §1 y tabla §7 justifican capacidad, Actor y protección con RF/RN/DOM. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Tabla §7 identifica aportaciones sin duplicar íntegramente las fuentes. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §2 no deriva relaciones UML de compartir ámbito de política o relación temporal. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido: no hay relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido: no hay relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §2 y guía no deducen include/extend de solicitud, refrendo, activación y cancelación. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Solo Association Administrador–Use Case justificada; sin conexiones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin framework, API, transacción, rollback o representación de Configuracion impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | No se utiliza documentación histórica para imponer comportamiento; respaldo vigente suficiente. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No se incorporan identificadores, actores o relaciones anteriores automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Texto y fuentes activas permiten comprender el objetivo sin documentación histórica. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7 evalúa futura vista temática útil; no crea UCD aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | §7 justifica DA-032 por cuatro controles y tres resultados; materialización contrastada. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado conforme a DS-000 §5: sin colaboración temporal adicional confirmada. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Ausencia de DS justificada por valor actual insuficiente; no se reserva número. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Ámbito, auditabilidad y Tipo no se convierten automáticamente en actores o clases UML. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU exige reutilizar Administrador del Sistema y su Documentation canónica en futura vista. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU exige crear o reutilizar el caso sin duplicar concepto entre vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation de caso y Association coincide con guía; DA, guía y fav(6).xmi conformes. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no hay cambio sobre un caso consolidado que propague impacto. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a CU-033 Consolidado, con guía CU pendiente de materialización futura. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida según ARQ-000 §21.18; primera consolidación 1.0 según NOM-001 §14.4. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Terminología coherente con dominio; nombres y Documentation sin identificadores auxiliares. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Granularidad y representación de política pendientes de diseño, sin impedir comprender activación protegida; no se inventa periodo universal. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad y responsabilidades estables; hojas Tipo extensibles sin código por opción. |

Revisión global completada sin modificar alcance, Actor o Documentation. Estado y versión conforme a NOM-001 tras fase diferenciada y persistida requerida por ARQ-000.
