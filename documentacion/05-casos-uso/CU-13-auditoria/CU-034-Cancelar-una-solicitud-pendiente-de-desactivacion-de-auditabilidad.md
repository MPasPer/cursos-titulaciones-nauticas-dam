# CU-034 — Cancelar una solicitud pendiente de desactivación de auditabilidad

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-034 — Cancelar una solicitud pendiente de desactivación de auditabilidad |
| **Identificador** | CU-034 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-07 |
| **Última revisión** | 2026-10-07 |
| **Descripción** | Permite al Administrador del Sistema autorizado cancelar una solicitud pendiente de desactivación de auditabilidad cuando las reglas responsables lo permitan, conservando la cancelación y sus antecedentes, manteniendo la auditabilidad exigible y preservando las Auditorias anteriores sin revertir una desactivación ya aplicada. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-031 · CU-032 · CU-033 · CU-034 · DA-033 |
| **Dependencias** | RF-AUD-007/002 · RN-AUD-012/013/014/020 · RN-CFG-001/008 · DOM-003 §§12.13/12.15–12.16 |
| **Palabras clave** | auditabilidad, cancelación, solicitud pendiente, Administrador del Sistema, Auditoria, Configuracion, Tipo, protección, histórico |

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

Cancelar de forma protegida una solicitud pendiente de desactivación de auditabilidad cuya cancelación sea admisible, conservando su identidad, antecedentes y trazabilidad y manteniendo la auditabilidad exigible del ámbito.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-13-auditoria |
| Actor principal | Administrador del Sistema bajo contexto administrativo y autorización efectiva específicos |
| Actores secundarios | Ninguno confirmado |
| Resultados | Solicitud pendiente cancelada; o cancelación no realizada con motivo y situación efectiva preservada |

El inventario identifica este candidato. RF-AUD-007, RN-AUD-013/020 y DOM-003 §12.15 reconocen la cancelación y exigen trazabilidad y protección. RN-AUD-012 aporta la responsabilidad administrativa. Cancelar tiene disparador y resultado propios, distintos de solicitar desactivación en CU-031, refrendar/aplicar en CU-032 o activar en CU-033; no es borrar un registro interno ni duplicar esos objetivos.

## 2. Alcance y fronteras

Incluye identificar solicitud y ámbito, comprobar autorización, recuperar condición pendiente, reglas e histórico, precisar alcance y fundamentos de cancelación, validar admisibilidad, conservar cancelación válida y antecedentes y comunicar resultado. La solicitud queda identificable como cancelada, sin eliminar sus hechos funcionales.

Solo alcanza una solicitud aún pendiente cuya cancelación esté permitida por reglas responsables. Una solicitud ya aplicada no vuelve a pendiente ni se convierte en cancelada para revertir sus efectos. Una solicitud ya cancelada o no identificable como cancelable no genera otra cancelación válida; se conserva el motivo y se comunica su situación real sin duplicar efectos. No se inventa una operación general de reapertura o reanudación.

Puede existir un refrendo previo sin aplicación efectiva. Su hecho y fundamentos se conservan, sin borrarlos o afirmar que nunca ocurrieron. No se presume que toda solicitud refrendada sea cancelable: su admisibilidad debe determinarse por las reglas responsables. La cancelación válida impide tratar esa solicitud como pendiente apta para completar la desactivación; no redefine el significado histórico del refrendo ni crea una política técnica universal de concurrencia.

La cancelación no reduce silenciosamente la trazabilidad. La auditabilidad exigible se mantiene; no se activa un ámbito previamente apagado para simular cancelación de una desactivación ya aplicada. Granularidad, representación de política y mecanismos siguen pendientes de diseño. No se inventan clases, atributos, periodo numérico, temporizador, caducidad, dos administradores distintos o el mismo periodo de seguridad para cancelar. Las condiciones adicionales siguen en sus fuentes responsables.

Cuando falten reglas, ámbito o antecedentes imprescindibles no se afirma cancelación válida. El conjunto de cancelación, fundamentos, protección y trazabilidad debe ser íntegro e interpretable; la política no puede impedir conservar sus propios cambios. Los pasos del DA no prescriben transacción, rollback o formato técnico ni autorizan borrar solicitud o Auditorias.

Auditorias anteriores y hechos funcionales conservan identidad y significado. La cancelación y sus antecedentes no se representan exclusivamente mediante Auditoria ni se exige auditoría recursiva de sus registros. Clasificaciones de acción, origen y resultado mediante Tipo mantienen apartados generales diferenciados y hojas admisibles extensibles, sin listas cerradas o código por opción; el catálogo completo conserva su pendiente centralizado.

Quedan fuera solicitar nueva desactivación, refrendar o aplicar, activar auditabilidad, revertir desactivación efectiva, consultar Auditorias, eliminar registros, mantener toda la configuración o cambiar la Configuracion asignada a Empresa. No se deriva include/extend de compartir solicitud o secuencia temporal.

## 3. Disparador y precondiciones

**Disparador:** Administrador del Sistema solicita cancelar una solicitud pendiente de desactivación de auditabilidad.

Debe existir una referencia identificable a la solicitud y contexto administrativo para comprobar autorización. Condición pendiente, suficiencia, compatibilidad de antecedentes y admisibilidad se comprueban durante el recorrido; no se presumen por iniciar la actuación.

## 4. Flujo principal

1. Administrador solicita cancelación e identifica solicitud previa.
2. Sistema identifica solicitud y ámbito y comprueba autorización específica.
3. Sistema recupera condición de solicitud, auditabilidad exigible, reglas y antecedentes, incluido refrendo previo cuando exista, y comprueba suficiencia.
4. Administrador precisa alcance y fundamentos de cancelación.
5. Sistema valida que la solicitud sigue pendiente y puede cancelarse conforme a reglas responsables, sin revertir efectos ya aplicados ni borrar antecedentes.
6. Sistema conserva la cancelación válida como nuevo hecho funcional sobre la solicitud identificada.
7. Sistema conserva fundamentos, motivo y antecedentes y mantiene auditabilidad exigible del ámbito.
8. Sistema conserva trazabilidad protegida de qué se canceló, cuándo, sobre qué ámbito y qué Administrador intervino.
9. Sistema comunica solicitud cancelada y ausencia de desactivación por esta actuación, sin afirmar borrado del histórico o reversión de efectos anteriores.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Sin autorización | No cancelar; conservar protección y motivo, limitando información comunicada |
| Solicitud, ámbito, condición o reglas insuficientes | No afirmar cancelación válida; conservar motivo y situación efectiva |
| Solicitud ya aplicada | No revertir desactivación ni reactivar automáticamente; comunicar que no se cancela como pendiente |
| Solicitud ya cancelada u otro antecedente incompatible | No duplicar cancelación o revivir solicitud; conservar motivo y antecedentes |
| Refrendo previo sin aplicación | Conservar el hecho; determinar cancelabilidad según reglas responsables, sin permiso o prohibición universales inventados |
| Cancelación no admitida o conservación esencial imposible | No presentar la actuación como cancelación satisfactoria ni reducir protección |

Las tres negativas del DA confluyen en cancelación no realizada. No realizar la cancelación no desactiva auditabilidad ni elimina hechos anteriores. No se impone una política universal de reintentos.

Una incidencia posterior de comunicación no revierte por sí sola una cancelación válidamente conservada; se distingue resultado real e incidencia. Si hay resultado indeterminado se conserva y comunica su alcance sin afirmar éxito ficticio o exigir rollback técnico.

## 6. Postcondiciones e histórico

Con cancelación válida: solicitud identificable como cancelada, fundamentos y antecedentes conservados y auditabilidad exigible mantenida; esa solicitud no se utiliza como pendiente válida para completar su desactivación. Un refrendo previo conserva su significado como hecho anterior.

Sin cancelación: no se afirma nuevo hecho de cancelación; solicitud y situación efectiva previas permanecen interpretables, con motivo y trazabilidad exigibles. Si ya estaba aplicada no se revierte ni se reactiva el ámbito automáticamente.

Ningún resultado elimina, oculta o reinterpreta Auditorias anteriores ni sustituye histórico funcional por un registro de Auditoria.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| RF-AUD-007 | Cancelación o falta de efectividad con trazabilidad, dentro de política protegida |
| RN-AUD-012/013/014 | Responsabilidad administrativa, trazabilidad de política e histórico inalterable |
| RN-AUD-020 | Cancelación no reduce silenciosamente la trazabilidad; auditabilidad exigible mantenida |
| RN-CFG-001/008 | Límites superiores de variación de política |
| DOM-003 §§12.13/12.15–12.16 | Clasificaciones Tipo, cancelación protegida y separación de histórico funcional y Auditoria |
| RF-AUD-002 | Contenido contextual de trazabilidad |
| CU-031/032/033 | Fronteras de solicitud, refrendo/aplicación y activación |
| CU-000 §9.5 bis | Actor canónico Administrador del Sistema bajo autorización específica |

No se confirma PRC directo específico. Se reconoce el significado funcional respaldado por RF/RN/DOM; las condiciones detalladas de cancelabilidad no se presentan como reglas ya definidas ni se inventan por completar el flujo.

**Nombre UML:** Cancelar una solicitud pendiente de desactivación de auditabilidad.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema autorizado cancelar una solicitud pendiente de desactivación de auditabilidad cuando las reglas responsables lo permitan, conservando la cancelación y sus antecedentes, manteniendo la auditabilidad exigible y preservando las Auditorias anteriores sin revertir una desactivación ya aplicada.

**Association Administrador del Sistema → Cancelar una solicitud pendiente de desactivación de auditabilidad — Documentation exacta:**

> Administrador del Sistema solicita y precisa la cancelación de una solicitud pendiente de desactivación bajo contexto administrativo y autorización efectiva específicos, sin que cancelar implique borrar antecedentes, reducir auditabilidad o revertir un cambio ya aplicado.

DA-033 justificado por autorización, suficiencia, admisibilidad, conservación de antecedentes y resultado protegido. DS evaluado conforme a DS-000 §5: sin colaboración temporal adicional confirmada para esta actuación conceptual; no se reserva número. Use Case y Association se materializarán en futura vista temática útil, sin UCD aislado.

## 8. Aceptación y estado

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-07. Contraste material cerrado el 2026-10-07 mediante imagen DA-033 — Cancelar una solicitud pendiente de desactivación de auditabilidad.jpg y fav(7).xmi: 18 nodos, dos particiones, 20 Control Flows, tres Decision Nodes y un Merge Node. Nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Revisión visual conforme y sin cambios necesarios en Visual Paradigm.

DA-033 y guía DA también 1.0 Consolidados. Guía CU 0.1 En elaboración con revisión documental completada, pendiente materialización y contraste en futura vista temática. No quedan pendientes esenciales que impidan comprender el objetivo delimitado; las condiciones detalladas y representación de política conservan pendientes propios de diseño.

## 9. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.2 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; esta consolidación no las cierra.

RF-AUD-007 y RN-AUD-013/020 reconocen cancelación y exigen trazabilidad y protección. RN-AUD-012/014 y RN-CFG-001/008 mantienen responsabilidad administrativa, histórico y límites superiores. DOM-003 §§12.13/12.15–12.16 distingue clasificaciones Tipo, política e histórico funcional. Cancelar una solicitud pendiente no borra antecedentes ni revierte una desactivación ya aplicada. Las condiciones detalladas de cancelabilidad, granularidad y representación mantienen responsabilidad y pendientes de diseño; cuando falta contexto esencial no se afirma cancelación válida.

Evaluados **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: cancelar solicitud pendiente admisible con conservación y protección, o comunicar impedimento. |
| 2 | existe un actor externo justificable; | Conforme | Administrador del Sistema inicia y precisa la actuación desde fuera del Sistema. |
| 3 | el actor principal está correctamente identificado; | Conforme | RF-AUD-007 y RN-AUD-012 justifican responsabilidad administrativa con autorización específica. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §1 no confirma actores secundarios ni inventa participantes externos. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Administrador no representa Auditoria, permiso, Configuracion o componente. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1–3 y guía separan papel administrativo, Persona, identidad y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 diferencia cancelación de solicitud, refrendo/aplicación y activación en CU-031/032/033. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Identificación, comprobaciones y trazabilidad son pasos de un único objetivo de cancelación. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No agrupa consulta, investigación o mantenimiento completo de política. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 limita actuación a solicitud pendiente y cancelable, sin borrado o reversión de aplicación. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Administrador solicita cancelar una solicitud pendiente identificada. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3 exige referencia identificable y contexto; pendiente y admisibilidad se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 identifica, comprueba, recupera, precisa, valida, conserva y comunica cancelación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 contempla antecedentes, refrendo previo y situaciones previas interpretables sin duplicar efectos. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 separa impedimentos de cancelación válida; sin éxito por conservación esencial imposible. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 distingue solicitud cancelada de ausencia de nueva cancelación y mantiene protección. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6 permiten comprender cancelación realizada y no realizada sin confundir intento con resultado. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 remite a RN-AUD-012/013/014/020 y RN-CFG-001/008 como fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-AUD-007 respalda cancelación protegida; RF-AUD-002 aporta contexto de trazabilidad. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §7 declara ausencia de PRC directo confirmado; no fuerza otro proceso como propietario. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Auditabilidad, Auditoria, Configuracion y Tipo conservan su significado sin clases nuevas. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §2 conserva hechos de solicitud y refrendo; Auditoria no sustituye histórico funcional. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §§4–5 comunican resultado real; incidente posterior no revierte por sí solo cancelación válida. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §1 y tabla §7 justifican existencia, Actor, cancelación y protección con RF/RN/DOM. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Tabla §7 identifica aportaciones sin reproducir íntegramente fuentes. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §2 separa fronteras funcionales y relaciones UML; compartir solicitud no crea relación. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido: no hay relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido: no hay relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §2 y guía no deducen include/extend de secuencia entre solicitud, refrendo y cancelación. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Solo Association Administrador–Use Case justificada; sin enlaces decorativos. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin framework, API, transacción, rollback o clase técnica prescritos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes bastan; no se usa histórico como autoridad semántica. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No se trasladan identificadores, actores o comportamientos históricos automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Texto activo comprende objetivo sin consultar documentación anterior. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7 evalúa futura vista temática útil; no impone UCD aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-033 justificado por tres controles, convergencia de impedimentos y dos resultados. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7 evalúa DS conforme a DS-000 §5: sin colaboración temporal adicional confirmada. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Ausencia de DS justificada por valor actual insuficiente; no se reserva número. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Solicitud, Tipo y auditabilidad no se transforman automáticamente en actores o clases. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU reutiliza Actor Administrador del Sistema y su Documentation canónica. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU pide crear o reutilizar Use Case en futuras vistas sin duplicación conceptual. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation de caso y Association coincide con guía; DA y modelo contrastados sin diferencias. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación: no hay modificación sobre CU consolidado que propague impacto. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado con cierre CU-034 y pendiente material de guía CU. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase En revisión persistida; primera consolidación 1.0 según NOM-001 §14.4. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Nombres y Documentation legibles sin referencias internas; terminología de fuentes vigente. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Condiciones detalladas de cancelabilidad no se inventan; sin contexto esencial no se afirma cancelación válida. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad y responsabilidad estables; Tipo mantiene apartados generales y hojas extensibles sin código por opción. |

Revisión global cerrada sin modificar alcance, Actor o Documentation.
