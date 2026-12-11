# CU-036 — Programar una Notificacion pendiente

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-036 — Programar una Notificacion pendiente |
| **Identificador** | CU-036 |
| **Versión** | 1.1 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-08 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Permite al Gestor autorizado establecer o ajustar la programación de una Notificacion existente y pendiente, conservando condiciones temporales interpretables e histórico relevante, sin equiparar programación con realización de la comunicación. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · DA-035 |
| **Dependencias** | RF-NOT-004 · RN-NOT-004/006 · RF-CAL-001/005/006/007 · RN-CAL-007 · PRC-014 §§7.6/8.18–8.22/9.18–9.23 · DOM-003 §§10.13–10.14 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | Notificacion, programación, Fecha, Tipo, Gestor, pendiente, histórico, EventoCalendario |

---

## Índice

- [10. Cambio vigente de actor y dependencias](#10-cambio-vigente-de-actor-y-dependencias)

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

Establecer o ajustar las condiciones temporales para realizar posteriormente una Notificacion existente y pendiente, con significado funcional suficiente y sin ejecutar la comunicación durante esta actuación.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-12-notificaciones |
| Actor principal | Gestor con autorización efectiva en el ámbito identificado |
| Actores secundarios | Ninguno confirmado en la programación delimitada |
| Resultados | Programación conservada; ausencia de cambio; programación no realizada por impedimento |

El actor vigente para este objetivo es Gestor, por decisión expresa del responsable de 19 de noviembre de 2026. Las referencias anteriores que atribuían la actuación a Gestor conservan valor de antecedente; no justifican el actor actual.

## 2. Alcance y fronteras

El Gestor delimita las comunicaciones y actúa bajo autorización efectiva en el ámbito de la Empresa. Usuario identifica el acceso y no sustituye el papel funcional de Gestor en este objetivo. El mantenimiento de preferencias y el acceso al registro de Persona de esta actuación corresponden al Gestor; no se habilita autoservicio por ser titular o destinatario. Las actuaciones automáticas del Sistema se sujetan a las indicaciones del Gestor y a Configuracion vigente; no autorizan ampliar destinatarios, contenido, canales o alcance por iniciativa propia. El Sistema no es Actor externo de sí mismo. El recorrido solicitado por el Gestor coexiste con la automatización ya prevista mediante PlantillaNotificacion, Recordatorio y condiciones funcionales. El Gestor puede dejar indicaciones para avisar o recordar Fechas, lugares y circunstancias de cursos, prácticas y exámenes; el Sistema genera, programa o realiza la comunicación cuando se cumplen las condiciones aplicables, sin exigir una nueva intervención manual para cada aviso autorizado. La plantilla aporta contenido reutilizable; Recordatorio y las reglas aportan condiciones de activación o planificación, y Notificacion conserva la comunicación concreta. Se debe comprobar la cobertura y coherencia de estos recorridos existentes, no crear de nuevo la funcionalidad automática.

Incluye identificar Notificacion y ámbito, comprobar autorización, recuperar contexto y reglas vigentes, comprobar que la comunicación objeto de programación sigue pendiente, precisar propuesta temporal, resolver su significado, validar admisibilidad y coherencia, comparar con programación existente, conservar programación e histórico relevante y comunicar resultado. Programación inicial y ajuste temporal son recorridos del mismo objetivo. Ausencia de cambio exige equivalencia funcional con una programación ya existente; no se deduce solo de que coincida un valor de fecha.

Se parte de Notificacion existente. Generar una Notificacion corresponde a CU-035; programar la generación futura de una Notificacion todavía inexistente queda pendiente propio. Tampoco se mantiene Recordatorio, reprograma EventoCalendario o hecho de origen ni administra reglas automáticas. La programación puede depender de esos conceptos sin exigir que todos existan en cada actuación.

Las condiciones podrán proceder de Fecha, EventoCalendario, Recordatorio, Configuracion, regla funcional u otra condición temporal aplicable. Cuando una condición configurable deba resolverse, se aplica Configuracion efectiva de Empresa y fallback a la general 1 en los términos de DOM-003; esta actuación no edita perfiles. Si una regla determina una condición, la propuesta de Gestor no la sustituye arbitrariamente.

Los momentos previstos se representan mediante Fecha cuando corresponda y su significado mediante Tipo. Se mantiene precisión exigible, incluida hora cuando resulte necesaria. No se reduce la planificación a una única fecha genérica ni se confunden envío previsto, plazo u otro momento aplicable con envío efectivo. No existe unicidad funcional general entre concepto y Tipo de Fecha: podrán conservarse Fechas del mismo Tipo para hechos históricos distintos. La Fecha aplicable se determina por Tipo, valor temporal, estado cuando corresponda y reglas del contexto; no solo por estado o por ser la última incorporada. Las marcas temporales técnicas no sustituyen estas Fechas funcionales. Una condición todavía no resoluble a un instante concreto no se convierte en una fecha inventada: solo es admisible si las reglas permiten conservar e interpretar esa condición de programación.

Tipo conserva apartados diferenciados para significados temporales, clasificación de comunicación y estados; las selecciones utilizan hojas admisibles del apartado correspondiente. Las nuevas distinciones compatibles podrán incorporarse sin código por cada futura opción; no se impone lista cerrada ni se confunden esas hojas con nuevas clases. La extensibilidad del catálogo no elimina la validación del significado y la regla funcional aplicables.

La programación no exige por sí sola canal efectivo ya resuelto y no impone un canal o momento común a todos los destinatarios. Cualquier condición individual imprescindible para interpretar el alcance debe estar resuelta o provocar impedimento; no se inventa una nueva cardinalidad ni una política de programación individual por este caso. Se conserva el alcance temporal autorizado y admisible según las reglas responsables. Los estados no acreditan envío, entrega, lectura o confirmación.

La situación pendiente se comprueba para el alcance que se pretende programar. Si existen hechos de comunicación ya realizados, permanecen históricos e inalterados; no se devuelve automáticamente toda la Notificacion a una situación pendiente. Un intento fallido no equivale a entrega ni permite deducir por sí solo que puede reprogramarse: se aplica la regla responsable. No se ejecuta aquí reintento alguno.

Se comprueba contexto vigente para evitar conservar una programación inválida. Si un cambio del origen exige resolver validez, contenido, destinatarios, cancelación o sustitución antes de programar, se impide el resultado hasta disponer de contexto suficiente. No se afirma que esta actuación cierre toda revisión del origen. Si el ajuste temporal sigue siendo admisible y conserva la misma Notificacion, puede continuar. Acontecimientos distintos no se fusionan automáticamente para reducir comunicaciones.

Quedan fuera envío, espera hasta vencimiento, ejecución de tareas programadas, resolución final de canal y destino, intento, entrega, lectura y confirmación. No se contacta un servicio externo para conservar esta programación conceptual. No se prescriben temporizadores, colas, trabajos de infraestructura, transacciones ni rollback. Compartir fuentes con otros casos no justifica include/extend.

## 3. Disparador y precondiciones

**Disparador:** Gestor solicita establecer o ajustar la programación de una Notificacion identificable.

Debe existir contexto de acceso y referencia suficiente para iniciar su identificación. Existencia, autorización, suficiencia, situación pendiente y admisibilidad se comprueban durante el recorrido; iniciar la solicitud no los acredita. No se requiere que exista programación anterior ni que la comunicación se haya intentado.

## 4. Flujo principal

1. Gestor solicita programación de una Notificacion.
2. Sistema identifica Notificacion y ámbito y comprueba autorización efectiva específica.
3. Sistema recupera contexto, planificación anterior si existe, reglas y dependencias temporales, y comprueba suficiencia.
4. Sistema comprueba situación pendiente y alcance que puede programarse sin modificar hechos realizados.
5. Gestor precisa condiciones temporales propuestas dentro del contexto permitido.
6. Sistema resuelve condiciones aplicables, significados de Fecha mediante Tipo y dependencias necesarias.
7. Sistema valida coherencia temporal, contexto vigente, identidad de la comunicación y admisibilidad de conservación.
8. Sistema compara propuesta interpretada con programación existente y determina si procede un cambio.
9. Cuando procede, Sistema conserva la programación interpretada y la planificación anterior relevante.
10. Sistema conserva alcance, contexto e histórico funcional y trazabilidad exigibles.
11. Sistema comunica programación conservada y límites del resultado, sin afirmar ejecución de la comunicación.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Falta de autorización | No programar; conservar y comunicar impedimento dentro del alcance informativo permitido |
| Notificacion inexistente o contexto esencial insuficiente | No generar ni inventar antecedentes; impedir programación solicitada |
| Comunicación ya realizada o alcance no pendiente/admisible | No alterar histórico ni regresar estados automáticamente; comunicar impedimento |
| Condición temporal incompatible, imprecisa o esencial sin resolver | No fabricar Fecha, plazo o regla; impedir conservación satisfactoria |
| Cambio del origen pendiente de revisión esencial | No cancelar ni sustituir automáticamente; comunicar impedimento y dependencia pendiente |
| Propuesta funcionalmente equivalente a programación existente | Conservar contexto de ausencia de cambio; no crear planificación distinta o duplicada |
| Conservación esencial fallida, parcial o indeterminada | Informar alcance real o indeterminado, sin afirmar programación completa ni borrar automáticamente hechos válidos |

El recorrido de ausencia de cambio sustituye los pasos de conservación de nueva programación por conservación de contexto y comunicación de programación sin cambios. No existe ese resultado si no había una programación equivalente.

La validación debe seguir siendo coherente hasta conservar. Si la comunicación deja de estar pendiente o cambia una condición esencial durante la actuación, no se declara éxito sobre un contexto obsoleto. No se impone mecanismo técnico de concurrencia. Una incidencia al informar no elimina programación válidamente conservada. La trazabilidad no sustituye al histórico funcional ni requiere auditoría recursiva.

## 6. Postcondiciones e histórico

**Programación conservada:** condiciones temporales y Fechas previstas aplicables interpretables, significado y alcance conservados, planificación anterior relevante disponible. No se afirma comunicación realizada.

**Ausencia de cambio:** permanece programación funcionalmente equivalente; se conserva contexto de la actuación sin duplicar hechos previstos.

**Impedimento:** no se afirma programación completa ni se inventa fecha. Se conserva motivo, alcance real y trazabilidad exigible; ante conservación parcial o indeterminación se informa esa situación. Los hechos realizados no se modifican y una programación previa no se elimina por el mero fallo de la solicitud.

Cambios posteriores de Tipo, reglas, Configuracion, plantilla o hecho de origen no reinterpretan retrospectivamente el histórico. La ejecución futura deberá comprobar las condiciones que correspondan en ese momento; éxito de programación no garantiza validez perpetua ni comunicación efectiva.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| RF-NOT-004; RN-NOT-004 | Programación en función de Fecha, EventoCalendario u otra condición temporal |
| PRC-014 §§7.6/8.18–8.21/9.18–9.22 | Condiciones, momentos previstos y separación de ejecución; actor precisado por la decisión vigente |
| RN-NOT-006; PRC-014 §§8.20/9.20–9.23 | Revisión ante cambios del origen y fronteras de actualización, cancelación y sustitución |
| RF-CAL-001/006/007 | Significado, precisión, multiplicidad e histórico de Fechas |
| RF-CAL-005; RN-CAL-007 | Revisión de dependencias al reprogramar, sin efecto automático universal |
| DOM-003 §§10.13–10.14 | Diferenciación de Recordatorio, regla automática y Notificacion; Configuracion efectiva |
| RN-SEG-001; RN-AUD-001/002/003 | Autorización específica e histórico/trazabilidad exigibles |

DA-035 justificado por controles de autorización, contexto, situación pendiente y admisibilidad, y tres resultados. DS evaluado conforme a DS-000 §5: esta unidad conserva programación en una actuación de Gestor, sin ejecución asíncrona representada, servicio externo ni colaboración temporal adicional confirmada. El momento futuro pertenece al resultado y no es una espera en la interacción. No se crea ni reserva DS; reevaluar cuando ejecución o colaboración posterior aporten valor. Vista de casos de uso diferida a agrupamiento útil.

**Nombre UML:** Programar una Notificacion pendiente.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado establecer o ajustar la programación de una Notificacion existente y pendiente, conservando condiciones temporales interpretables e histórico relevante, sin equiparar programación con realización de la comunicación.

**Association Gestor → Programar una Notificacion pendiente — Documentation exacta:**

> Gestor solicita y precisa condiciones de programación de una Notificacion pendiente bajo autorización efectiva y contexto específicos, sin que su intervención implique permiso universal ni realización de la comunicación.

## 8. Aceptación y estado

**Estado vigente:** En revisión por cambio funcional de actor. Las verificaciones y cierres fechados anteriores que se conservan a continuación corresponden a la versión previa; no acreditan la adaptación actual de DA/DS o del XMI.


1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-08. Contraste material cerrado el 2026-10-08 con imagen DA-035 — Programar una Notificacion pendiente.jpg y fav(10).xmi: 23 nodos, dos particiones, 27 Control Flows, cinco Decision Nodes y un Merge Node. Nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y diez guardas conformes. Cuatro impedimentos confluyen al Merge y las tres comunicaciones de resultado llegan a Fin. Imagen legible y cruces diferenciados mediante saltos. Sin diferencias ni cambios pendientes en Visual Paradigm.

DA-035 y guía DA también 1.0 Consolidados. Guía CU 0.1 En elaboración con revisión documental completada, pendiente materialización y contraste en futura vista temática. No quedan pendientes esenciales del objetivo delimitado. Programación no equivale a comunicación efectiva ni cierra revisión integral del origen.

## 9. Revisión global y primera consolidación

**Registro histórico:** se conserva la revisión de su fecha. Las atribuciones a Usuario y los cierres materiales de esa revisión no sustituyen el criterio vigente de Gestor ni acreditan su propagación.


Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, PRC-014 §§7.6/8.18–8.22/9.18–9.23, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 §§10.13–10.14 (1.3 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; esta consolidación no las cierra.

RF-NOT-004 y RN-NOT-004 respaldan programación; PRC-014 aporta Usuario, condiciones y momentos previstos. RF-CAL-001/006/007 diferencia significado, precisión, multiplicidad, histórico y Fecha aplicable. RF-CAL-005, RN-CAL-007 y RN-NOT-006 exigen valorar dependencias afectadas, sin modificación o cancelación automática universal. DOM-003 diferencia Recordatorio, regla automática y Notificacion y mantiene Configuracion efectiva. RN-SEG-001 y RN-AUD-001/002/003 respaldan autorización e histórico/trazabilidad exigibles.

Programación inicial y ajuste temporal conservan un mismo objetivo; generación futura sin Notificacion existente, revisión integral del origen y realización efectiva mantienen pendientes propios. Tipo conserva apartados diferenciados y hojas admisibles extensibles sin código por cada futura opción compatible. La ausencia de cambio requiere programación existente equivalente; parcialidad o indeterminación no acreditan éxito. El momento futuro no se representa como espera en una interacción.

Evaluados **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: establecer o ajustar programación de Notificacion pendiente. |
| 2 | existe un actor externo justificable; | Conforme | PRC-014 §7.6 respalda Usuario que modifica comunicación pendiente. |
| 3 | el actor principal está correctamente identificado; | Conforme | Usuario bajo autorización efectiva; sin actor exclusivo inventado. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Ningún participante externo secundario confirmado en conservar programación. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Recordatorio, EventoCalendario y Sistema no se convierten en actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1–3 y guía separan Usuario, Persona, función y autorización. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa CU-035, revisión integral, envío y mantenimiento de Recordatorio. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Condiciones, Fechas, comparación e histórico son pasos del mismo objetivo. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No reproduce todo PRC-014 ni absorbe cancelación o ejecución. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita Notificacion existente y programación temporal admisible. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud de establecer o ajustar programación identificable. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3 conserva contexto previo y deja comprobaciones en recorrido. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 identifica, valida, compara, conserva y comunica programación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: ausencia de cambio válida con programación equivalente existente. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 distingue impedimentos de autorización, contexto, situación pendiente y admisibilidad. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: programación conservada, ausencia de cambio e impedimento sin envío ficticio. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6 derivan tres resultados; parcialidad no se presenta como éxito. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 referencia RN-NOT, RN-CAL, RN-SEG y RN-AUD responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-NOT-004 respalda programación; RF-CAL-001/005/006/007 aporta contexto temporal. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-014 aporta condiciones y actualización pendiente, sin equivaler al CU. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Fecha, Tipo, Recordatorio y Notificacion mantienen significados diferenciados. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §§5–6: histórico funcional independiente de Auditoria complementaria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 comunica resultado al Usuario; no realiza comunicación a destinatarios. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.43–26.44, RF-NOT-004 y PRC-014 justifican objetivo. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Tabla §7 identifica aportaciones sin duplicar las fuentes completas. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §2 y guía distinguen dependencia funcional de relación UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido: no existe relación de esta clase que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido: no existe relación de esta clase que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Generación anterior no implica include ni otra relación temporal UML. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Solo Association Usuario–Use Case justificada en guía. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | No se imponen framework, endpoints, colas, trabajos o transacciones. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Documentación histórica no se utiliza como autoridad de este objetivo. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No se incorporan automáticamente elementos o comportamientos históricos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Fuente activa y guías autosuficientes sin consultar versiones anteriores. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7 evalúa vista temática futura; no se crea UCD aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-035 justificado por controles y tres resultados. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado conforme a DS-000 §5 en §7. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Ausencia de DS justificada: conservar programación no ejecuta espera asíncrona. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Fecha y regla temporal no se transforman automáticamente en actores o clases. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Usuario con Documentation general canónica. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige reutilizar Use Case sin duplicación por vista. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation de caso y Association coincide con guía; DA material conforme. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación: no se modifica un CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU actualizado a Consolidado y conserva pendiente material de guía CU. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase En revisión persistida y cierre 1.0 conforme a NOM-001. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Conceptos y significados temporales diferenciados; nombres legibles. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin cuestiones esenciales abiertas del alcance delimitado; condiciones insuficientes impiden éxito. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad estable y Tipo extensible sin código por opción compatible. |

Revisión global cerrada sin modificar alcance, Actor o Documentation.

## 10. Cambio vigente de actor y dependencias

**2026-11-19 — Versión 1.1, En revisión.** Actor, disparador, flujo solicitado, descripción y Association de §7 adaptados a Gestor. Se conservan objetivo, identidad, controles, resultados y límites del hecho. No se sustituye globalmente el Actor Usuario compartido en Visual Paradigm.

La decisión del responsable prevalece sobre la atribución previa a Usuario en las fuentes citadas. Pendiente armonizar PRC-014 y las referencias RF/RN afectadas, así como DA y DS indicados en la guía de ajuste. La revisión histórica no se reescribe como si hubiera comprobado esta decisión. Se reconoce la base de automatización ya modelada en DC-026 y PRC-014; su presencia documental no acredita ejecución técnica implantada.

Aplicación y dependencias (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/Ajuste-Actores-Comunicaciones.md`).
