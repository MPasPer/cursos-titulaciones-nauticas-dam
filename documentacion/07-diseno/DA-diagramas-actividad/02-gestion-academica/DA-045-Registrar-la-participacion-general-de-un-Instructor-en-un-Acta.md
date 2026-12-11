# DA-045 — Registrar la participación general de un Instructor en un Acta

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-045 — Registrar la participación general de un Instructor en un Acta.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-045 — Registrar la participación general de un Instructor en un Acta |
| **Identificador** | DA-045 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-10 |
| **Última revisión** | 2026-10-10 |
| **Descripción** | Representa el registro de una participación general de Instructor en Acta, diferenciando autorización, contexto, función admisible, información equivalente y conservación exigible, sin inferir intervención efectiva en otras actividades. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-011 · CU-014 · CU-021 · CU-045 · CU-046 · DA-045 |
| **Dependencias** | RF-INS-001; RF-INS-002 cuando corresponda; RN-INS-001/002/003/004/005 · RN-SEG-001/004 · RN-AUD-001/002/003 · DOM-003 §§5.5–5.7 |
| **Palabras clave** | Instructor, Acta, función, participación general, capacitación contextual, Tipo, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Cierre del contraste material](#41-cierre-del-contraste-material)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-046](../../../05-casos-uso/CU-03-alumnos-instructores/CU-046-Registrar-la-participacion-general-de-un-Instructor-en-un-Acta.md).

**Documentation exacta del diagrama:**

> Representa el registro de una participación general de Instructor en Acta, diferenciando autorización, contexto, función admisible, información equivalente y conservación exigible, sin inferir intervención efectiva en otras actividades.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa participación general y función contextual de Instructor en Acta bajo responsabilidad de gestión y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa identificación, valoración de función y condiciones, registro contextual y conservación de histórico y alcance, sin extender la participación general a otras actividades.

## 2. Nodos y recorrido canónico

Referencias auxiliares sólo documentales; nombres y Documentation independientes.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud de registro de participación general de un Instructor en un Acta identificable. | N02 — Solicitar registro de participación general |
| N02 | Gestor · Action | Solicitar registro de participación general | Solicita registrar una función general de Instructor dentro de un Acta sin afirmar intervención en otras actividades o autorización universal. | N03 — Identificar Acta e Instructor |
| N03 | Sistema · Action | Identificar Acta e Instructor | Identifica Acta e Instructor existentes y alcance solicitado sin duplicar Persona, crear otra especialización o exigir identidad de acceso al Instructor. | N04 — ¿Está autorizado el registro de participación? |
| N04 | Sistema · Decision Node | ¿Está autorizado el registro de participación? | Comprueba autorización efectiva del Gestor para registrar la participación general dentro del ámbito solicitado, distinta de capacidad o permisos del Instructor. | [sí] N05 — Recuperar contexto y participaciones anteriores; [no] N19 — Reunir impedimentos previos al registro |
| N05 | Sistema · Action | Recuperar contexto y participaciones anteriores | Recupera contexto del Acta, condiciones pertinentes y participaciones anteriores sin inferir función general de planificación, recursos o docencia efectiva. | N06 — ¿Es suficiente el contexto de participación? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de participación? | Comprueba identidad y contexto esenciales interpretables antes de precisar una función general, sin inventar antecedentes o considerar suficiente la mera existencia del Acta. | [sí] N07 — Precisar función general y alcance; [no] N19 — Reunir impedimentos previos al registro |
| N07 | Gestor · Action | Precisar función general y alcance | Precisa función contextual sustentada, fundamentos y datos exigibles sin deducir intervención docente, asistencia, duración o participación en todas las actividades. | N08 — Valorar función y condiciones aplicables |
| N08 | Sistema · Action | Valorar función y condiciones aplicables | Valora apartado y hoja admisibles de Tipo, contexto, fundamento y condiciones obligatorias, incluida capacitación contextual y vigencia cuando sean exigibles. | N09 — ¿Es admisible el registro de participación general? |
| N09 | Sistema · Decision Node | ¿Es admisible el registro de participación general? | Comprueba función y registro legítimos e interpretables sin dar por cumplida una condición esencial desconocida, eludir una prohibición o autorizar retrospectivamente otras actividades. | [sí] N10 — ¿Está conservada una participación equivalente completa?; [no] N19 — Reunir impedimentos previos al registro |
| N10 | Sistema · Decision Node | ¿Está conservada una participación equivalente completa? | Comprueba identidad, función, contexto temporal pertinente, fundamento y alcance exigible ya conservados, sin decidir equivalencia sólo por mismo Instructor y Acta o etiqueta. | [sí] N11 — Conservar trazabilidad de participación existente; [no] N12 — Registrar participación general sustentada |
| N11 | Sistema · Action | Conservar trazabilidad de participación existente | Conserva trazabilidad exigible de solicitud y alcance anterior verificado sin duplicar participación ni presentar información no comprobada como recién registrada. | N15 — Reunir registro nuevo o existente |
| N12 | Sistema · Action | Registrar participación general sustentada | Registra participación general legítima o novedad compatible dentro del contexto correcto, sin duplicar identidad ni extenderla automáticamente a otros contextos. | N13 — Conservar función y fundamentos contextuales |
| N13 | Sistema · Action | Conservar función y fundamentos contextuales | Conserva función, alcance, datos y fundamento exigibles con significado propio, sin convertirla en permiso de seguridad o prueba de docencia efectiva. | N14 — Conservar histórico de participación general |
| N14 | Sistema · Action | Conservar histórico de participación general | Preserva antecedentes y contexto de interpretación sin sobrescribir silenciosamente histórico o reinterpretarlo desde Tipo, capacitación o condiciones actuales modificados. | N15 — Reunir registro nuevo o existente |
| N15 | Sistema · Merge Node | Reunir registro nuevo o existente | Reúne información nueva conservada o participación completa equivalente anterior como alternativas antes de comprobar conservación exigible, sin concurrencia. | N16 — ¿Se ha conservado el alcance exigible? |
| N16 | Sistema · Decision Node | ¿Se ha conservado el alcance exigible? | Comprueba participación, función, fundamento e histórico o trazabilidad exigibles sin equiparar una descripción de límites con satisfacción de una obligación esencial ausente. | [sí] N17 — Comunicar participación general y alcance conservados; [no] N18 — Comunicar límites de conservación de participación |
| N17 | Sistema · Action | Comunicar participación general y alcance conservados | Comunica registro nuevo o equivalente realmente conservado y su alcance, sin atribuir al Instructor intervención en todas las actividades, capacitación universal o retribución automática. | N22 — Fin |
| N18 | Sistema · Action | Comunicar límites de conservación de participación | Comunica fallo, parcialidad o indeterminación esencial de conservación sin borrar información válida o declarar registro completo no sustentado. | N22 — Fin |
| N19 | Sistema · Merge Node | Reunir impedimentos previos al registro | Reúne falta de autorización, contexto esencial insuficiente o registro general inadmisible como alternativas previas, sin concurrencia. | N20 — Conservar motivo de impedimento de participación |
| N20 | Sistema · Action | Conservar motivo de impedimento de participación | Conserva motivo y trazabilidad permitidos sin crear participación general ficticia, eludir condiciones o revelar información no autorizada. | N21 — Comunicar registro de participación impedido |
| N21 | Sistema · Action | Comunicar registro de participación impedido | Comunica impedimento y límites permitidos sin afirmar que no hubo intervención material fuera del registro o alterar participaciones anteriores válidas. | N22 — Fin |
| N22 | Sistema · Activity Final Node | Fin | Finaliza con participación general y alcance conservados, límites de conservación o registro impedido, sin atribuir otras funciones, actividades o permisos. | Sin salida |

## 3. Decisiones y convergencias

Cinco decisiones: autorización, suficiencia contextual, admisibilidad, equivalencia completa y conservación exigible. Función válida exige apartado semántico pertinente y hoja admisible; capacitación sólo según condiciones reales, sin aceptar condición esencial desconocida como satisfecha. Equivalencia no se decide por pareja Instructor/Acta o etiqueta.

Dos Merge: registro nuevo/existente en paso 15 y tres impedimentos previos en paso 19. No Fork, Join, bucle o espera futura. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Las tres comunicaciones alcanzan Fin. El registro general no representa por sí solo intervención efectiva en otras actividades ni asignación como Recurso de CU-011.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-10:** CU-046, DA-045 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. No se declara cubierta toda gestión de Instructores o participación contextual.


### 4.1. Cierre del contraste material

**Contraste material cerrado 2026-10-10:** imagen DA-045 — Registrar la participación general de un Instructor en un Acta.jpg y `fav(20261010-214409).xmi`. Coinciden 22 nodos, dos particiones, 26 Control Flows, cinco Decision Nodes, dos Merge Nodes y diez guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas sin diferencias detectadas. Gestor contiene Inicio, solicitud y precisión de función general; Sistema conserva las demás responsabilidades. Cada Action dispone de una entrada; Inicio no tiene entradas y Fin no tiene salidas. Tres comunicaciones alcanzan el único Activity Final Node.

Imagen y XMI se revisaron de forma complementaria. La disposición permite seguir impedimentos previos, registro nuevo/equivalente y conservación exigible. Los tramos compartidos y cruces se contrastaron con los extremos y guardas del XMI; no se infiere conexión por proximidad visual. No quedan ajustes materiales necesarios en Visual Paradigm para este DA.

Fuente y guía permanecen 0.1 En elaboración; la revisión formal/global sigue pendiente. Este cierre material no equivale a primera consolidación. Se mantiene la evaluación sin nuevo DS conforme a DS-000 §§5/6.1, sin reservar identificador; el modelo aportado no introduce colaboración temporal adicional confirmada. La futura vista CU conserva pendiente propio.


**Cierre formal 2026-10-10:** fase En revisión completada; 1.0 Consolidado. Los estados anteriores del registro material reflejan etapas previas y quedan sustituidos por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-10 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 y NOM-004. Fase 0.1 En revisión guardada antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, rutas, dependencias, terminología, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual.

RF-INS-001 y RN-INS-001 fundamentan participación contextual. DOM-003 §§5.5/5.6.1 diferencia especialización Instructor de ActaInstructor: cada participación general relaciona exactamente un Acta y un Instructor y conserva función propia. Compartir pareja no determina equivalencia. No imponer unicidad por pareja ni fusionar funciones distintas; las condiciones reales determinan compatibilidad. Identidades existentes no requieren cuenta de Usuario asociada al Instructor.

Función clasificada mediante apartado semántico pertinente y hoja admisible de Tipo. Ejemplos de funciones no forman enumeración cerrada. Futuras hojas compatibles pueden incorporarse sin código por hoja; una etiqueta nueva no implementa reglas, habilitación, permisos o capacidades nuevas. Clasificación contextual distinta de Rol conforme a RN-SEG-004. Gestor canónico conforme a CU-000 §9.5 bis, con autorización efectiva específica RN-SEG-001; Instructor no se crea como Actor sólo por ser sujeto del registro.

RF-INS-002 y RN-INS-002/003/004/005 se aplican cuando la función o actividad realmente asociada exige capacitación. No exigir titulación o vigencia universal para cualquier función general. Cuando sean exigibles, comprobar alcance y momento pertinente; condición esencial desconocida no equivale a cumplimiento. El registro general no sustituye validación de actividades futuras ni permite autorización retrospectiva incompatible. Acta cerrada no implica reapertura automática: respetar restricciones responsables y comunicar motivo permitido.

DOM-003 §§5.6.2/5.6.3/5.7 mantiene independencia de atención individual, práctica y función general. Participación general no implica todas las actividades ni se exige universalmente para intervenir en una actividad concreta. CU-009 prepara Acta y puede considerar Instructores sin acreditar automáticamente esta participación. CU-011 cubre asignación como Recurso y comprobación contextual; solicitud sólo de asignación conserva ese objetivo. CU-014 y CU-045 conservan intervención efectiva en Practica y formación teórica. No duplicar dichos objetivos, imponer include/extend o inventar PRC específico.

Admisibilidad exige función general legítima, contexto y fundamento suficientes. Conservar un motivo no satisface condición esencial. Impedimento de este registro no prueba ausencia material de cualquier actuación del Instructor. Hechos docentes o prácticos tienen fuente responsable propia: no registrarlos indirectamente como función general para eludir condiciones. Sin creación de Persona/Instructor, mantenimiento completo de capacitación, cambio libre de función incompatible, sustitución o finalización genérica, realización docente, determinación académica, cierre/reapertura o modificación de permisos.

Equivalencia completa considera identidad, función, contexto temporal pertinente, fundamento y alcance exigible. Ante información compatible nueva, conservar contexto correcto sin duplicar identidad ni sobrescribir silenciosamente antecedentes. Mismo Acta/Instructor o igual etiqueta no justifican descartar novedad. Fechas funcionales conservan naturaleza y precisión conocidas mediante Fecha y Tipo cuando proceda; no imponer timestamp técnico o duración universal.

RN-AUD-001/002/003 conserva significado histórico independiente de Auditoria. Cambios de Tipo, capacitación, Normativa, Configuracion o Acta no reinterpretan antecedentes automáticamente. Auditoria complementa histórico funcional y conserva trazabilidad necesaria. Conservación parcial, fallida o indeterminada no se comunica como alcance completo; describir límites no equivale a conservar un dato esencial exigible. Fallo al comunicar o conservar una parte no borra información válida. Sin rollback o transacción técnica impuestos.

DOM-003 §5.6.4 mantiene consecuencias económicas separadas: participación puede originarlas, pero este registro no genera automáticamente retribución, ObligacionEconomica, Pago o compensación. No se presupone importe en la relación funcional. Información necesaria conserva origen contextual para posterior tratamiento económico responsable.

DA-045 representa cinco decisiones, dos Merge y tres comunicaciones finales, sin concurrencia, bucle o interrupción añadidos. Guía de 22 pasos permite crear cada nodo y Documentation juntos, y conectar cuando existen ambos extremos identificados por nombre y referencia auxiliar. No hay códigos auxiliares en nombres o Documentation UML. Convergencias alternativas diferenciadas de sincronización. DS reevaluado tras materialización: no se confirma intercambio temporal adicional cuya representación aporte suficiente claridad. Ausencia de sistema externo no lo excluye por sí sola; reevaluar ante colaboración directa, comprobación externa interactiva o responsabilidades con mensajes relevantes. Sin identificador reservado.

Rutas conforme a NOM-001 §10.9 y NOM-004 §10.4: fuente CU en CU-03-alumnos-instructores; fuente DA en 02-gestion-academica; guías en sus carpetas por tipo. Índices generales y seguimiento central coordinados. La revisión documental de guía CU queda completada sin acreditar creación de Use Case/Association en futura vista temática. RF-000 y DOM-002 mantienen sus estados En revisión y DOM-003 Consolidado; no se modifican por este cierre. Sin pendiente esencial del objetivo delimitado; no se inicia diseño de clases, datos o implementación.

Contraste material cerrado mediante imagen DA-045 — Registrar la participación general de un Instructor en un Acta.jpg y fav(20261010-214409).xmi: 22 nodos, dos particiones, 26 Control Flows, cinco Decision Nodes, dos Merge Nodes y diez guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Gestor contiene Inicio, solicitud y precisión de función general; Sistema conserva las demás responsabilidades. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Tres comunicaciones alcanzan Fin. Imagen y XMI revisados de forma complementaria; sin cambios materiales necesarios en Visual Paradigm.

El cierre conserva nombres, Documentation, particiones y conexiones. Cambios documentales de evidencias, estados y seguimiento sin reconstrucción del diagrama.
Evaluados **43 criterios: 39 conformes y cuatro no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Contexto, función, equivalencia y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-046 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-046 §7 identifica RF, RN, DOM y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes actuales contrastadas; no incorpora comportamiento histórico automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Representación de análisis coherente, sin solución técnica anticipada. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen solicitud, precisión, valoración, registro y comunicación. |
| 8 | la granularidad resulta coherente; | Conforme | 22 nodos; no acción separada por hoja, Instructor o condición normativa. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation exacta de diagrama, particiones y 22 nodos coincide en XMI. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incorpora Documentation exacta junto al elemento en cada paso. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Cinco decisiones: autorización, suficiencia, admisibilidad, equivalencia y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-046 §§2/5, RF-INS/RN-INS y DOM-003 sustentan condiciones. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Diez guardas sí/no comprensibles y coincidentes en XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation sin referencias auxiliares N01/N22. |
| 15 | las alternativas relevantes están representadas; | Conforme | Nuevo, equivalente, impedido y conservación limitada representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Dos Merge reúnen alternativas: nuevo/existente e impedimentos previos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork o Join; no concurrencia definida. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge diferenciados de sincronización; Fin ordinario compartido. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia o mecanismo técnico de bloqueo anticipado. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor solicita y precisa función; Sistema valora, registra y conserva. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones conceptuales no imponen servicios, clases o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU reutiliza Gestor; partición del DA no duplica el Actor. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Instructor es sujeto del dominio; sin nuevos Actores o servicios inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Falta de autorización, contexto o admisibilidad y fallo esencial conservativo diferenciados. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | No se define cancelación dentro del registro delimitado. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No se define interrupción; tres comunicaciones alcanzan Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Tres resultados coherentes con admisibilidad y alcance realmente conservado. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud o registro parcial no acreditan conservación completa ni otras intervenciones. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Participación conservada distinguida de intento, previsión y actividad efectiva. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo conservativo o al comunicar no borra participaciones válidas anteriores. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin rollback, transacción, atributos técnicos o clases de implementación. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM trazables; DS evaluado sin nuevo identificador. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 22 pasos y 26 conexiones; Documentation junto al nodo y extremos por código y nombre. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Construcción secuencial por contexto, registro/convergencias y conservación. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen revisada: alternativas y tres llegadas a Fin seguibles; cruces contrastados con XMI. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No existen notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI confirma estructura, tipos, pertenencias, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Revisión visual complementaria al XMI ya registrada en §4.1. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía e imagen/XMI representan mismo comportamiento sin corrección pendiente. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-045 y fav(20261010-214409).xmi identificados en §4.1. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara equivalencia completa, tres impedimentos y conservación exigible. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | Identificador global DA-045 y ruta 02-gestion-academica conservados. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con cierre formal y Consolidado. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
