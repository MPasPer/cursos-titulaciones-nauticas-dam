# DA-046 — Registrar la participación individual de un Instructor respecto de un AlumnoActa

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-046 — Registrar la participación individual de un Instructor respecto de un AlumnoActa.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-046 — Registrar la participación individual de un Instructor respecto de un AlumnoActa |
| **Identificador** | DA-046 |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Coordinación de Configuracion** | Cerrada — contraste material y revisión compatible conformes |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-11 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Representa el registro de una función individual de Instructor respecto de un AlumnoActa, diferenciando autorización, contexto, admisibilidad, equivalencia y conservación exigible, sin inferir participación general o actuaciones materiales en otras actividades. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-008 · CU-011 · CU-014 · CU-020 · CU-045 · CU-046 · CU-047 · DA-046 |
| **Dependencias** | RF-INS-001; RF-INS-002 cuando corresponda; RF-ALU-001 como contexto · RN-INS-001/002/003/004/005 · RN-SEG-001/004 · RN-AUD-001/002/003 · DOM-003 §§5.4–5.7 |
| **Palabras clave** | Instructor, AlumnoActa, participación individual, función contextual, Tipo, capacitación, histórico |

---

**Situación vigente — 2026-11-14:** coordinación de Configuracion de CU-017/DA-016 y CU-047/DA-046 cerrada tras confirmar fav(20261114-191637).xmi: seis comentarios corregidos y **54 descripciones conformes en texto/HTML**. DA-016 conserva 26 nodos/34 flujos/15 guardas; DA-046, 22 nodos/26 flujos/10 guardas. Fuentes CU/DA y guías DA **1.2 Consolidadas**, revisión compatible cerrada; sin otro cambio de Visual Paradigm. Siguiente: coordinar recursos/economía y delimitar registro de combustible. Inventario §26.655; plan §181.

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Cierre del contraste material](#41-cierre-del-contraste-material)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-047](../../../05-casos-uso/CU-03-alumnos-instructores/CU-047-Registrar-la-participacion-individual-de-un-Instructor-respecto-de-un-AlumnoActa.md).

**Documentation exacta del diagrama:**

> Representa el registro de una función individual de Instructor respecto de un AlumnoActa, diferenciando autorización, contexto, admisibilidad, equivalencia y conservación exigible, sin inferir participación general o actuaciones materiales en otras actividades.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa función individual de Instructor respecto de un AlumnoActa bajo responsabilidad de gestión y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa identificación contextual, valoración de función y condiciones, registro individual y conservación de histórico y alcance sin extenderlo a otros alumnos o actividades.

## 2. Nodos y recorrido canónico

**Documentation confirmada — 2026-11-14:** el texto de este elemento coincide en texto y HTML con el XMI actualizado; sin modificación adicional de nombre, tipo, partición, flujos o guardas.

Referencias auxiliares sólo documentales; nombres y Documentation independientes.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud de registro de función individual de Instructor respecto de un AlumnoActa identificable. | N02 — Solicitar registro de participación individual |
| N02 | Gestor · Action | Solicitar registro de participación individual | Solicita registrar una función de Instructor respecto de un AlumnoActa sin afirmar atención a otros alumnos o sesiones efectivamente realizadas. | N03 — Identificar AlumnoActa e Instructor |
| N03 | Sistema · Action | Identificar AlumnoActa e Instructor | Identifica AlumnoActa, su Acta e Instructor existentes sin confundir otra participación del mismo Alumno, duplicar identidades o exigir Usuario asociado al sujeto. | N04 — ¿Está autorizado el registro de participación individual? |
| N04 | Sistema · Decision Node | ¿Está autorizado el registro de participación individual? | Comprueba autorización efectiva del Gestor para registrar la función individual en el ámbito solicitado, distinta de capacitación o permisos del Instructor. | [sí] N05 — Recuperar contexto y participaciones individuales; [no] N19 — Reunir impedimentos previos al registro individual |
| N05 | Sistema · Action | Recuperar contexto y participaciones individuales | Recupera condiciones, Configuracion efectiva de la Empresa y participaciones anteriores del AlumnoActa e Instructor. Comprueba la habilitación de la atención individual sin inferirla de matrícula, función general, coincidencia en actividades o permisos del Gestor. | N06 — ¿Es suficiente el contexto individual? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto individual? | Comprueba identidades y contexto esenciales interpretables y la habilitación efectiva de atención individual antes de precisar la función. Si ese uso está deshabilitado o su configuración esencial no puede resolverse, impide este registro sin exigir una relación ficticia ni negar el histórico válido. | [sí] N07 — Precisar función individual y alcance; [no] N19 — Reunir impedimentos previos al registro individual |
| N07 | Gestor · Action | Precisar función individual y alcance | Precisa función, fundamentos y alcance sustentados respecto del AlumnoActa sin deducir sesiones, asistencia, duración o función sobre otros alumnos. | N08 — Valorar función y condiciones individuales |
| N08 | Sistema · Action | Valorar función y condiciones individuales | Valora función y clasificación pertinente cuando corresponda, fundamento y condiciones obligatorias; capacitación o participación general sólo cuando una regla aplicable las exija. | N09 — ¿Es admisible el registro de participación individual? |
| N09 | Sistema · Decision Node | ¿Es admisible el registro de participación individual? | Comprueba función y registro legítimos e interpretables sin dar por cumplida condición esencial desconocida, eludir prohibición o autorizar retrospectivamente otras actuaciones. | [sí] N10 — ¿Está conservada una participación individual equivalente completa?; [no] N19 — Reunir impedimentos previos al registro individual |
| N10 | Sistema · Decision Node | ¿Está conservada una participación individual equivalente completa? | Comprueba Instructor, AlumnoActa, función, contexto temporal pertinente, fundamento y alcance exigible conservados, sin decidir equivalencia sólo por pareja o etiqueta. | [sí] N11 — Conservar trazabilidad de participación individual existente; [no] N12 — Registrar participación individual sustentada |
| N11 | Sistema · Action | Conservar trazabilidad de participación individual existente | Conserva trazabilidad exigible de solicitud y alcance anterior verificado sin duplicar participación ni presentar información no comprobada como recién registrada. | N15 — Reunir registro individual nuevo o existente |
| N12 | Sistema · Action | Registrar participación individual sustentada | Registra función individual legítima o novedad compatible en el contexto correcto sin duplicar identidad o crear automáticamente participación general del Instructor. | N13 — Conservar función y fundamentos individuales |
| N13 | Sistema · Action | Conservar función y fundamentos individuales | Conserva función, alcance, datos y fundamentos exigibles con significado propio sin convertirlos en permiso, sesión material o prueba de atención a otros alumnos. | N14 — Conservar histórico de participación individual |
| N14 | Sistema · Action | Conservar histórico de participación individual | Preserva antecedentes y contexto de interpretación sin sobrescribir silenciosamente histórico o reinterpretarlo desde Tipo, capacitación o condiciones actuales modificados. | N15 — Reunir registro individual nuevo o existente |
| N15 | Sistema · Merge Node | Reunir registro individual nuevo o existente | Reúne novedad conservada o participación individual equivalente anterior como alternativas antes de comprobar alcance exigible, sin concurrencia. | N16 — ¿Se ha conservado el alcance individual exigible? |
| N16 | Sistema · Decision Node | ¿Se ha conservado el alcance individual exigible? | Comprueba participación, función, contexto, fundamento e histórico o trazabilidad exigibles sin equiparar descripción de límites con conservación de un dato esencial ausente. | [sí] N17 — Comunicar participación individual y alcance conservados; [no] N18 — Comunicar límites de conservación individual |
| N17 | Sistema · Action | Comunicar participación individual y alcance conservados | Comunica función individual nueva o equivalente realmente conservada y su alcance sin atribuir sesiones realizadas, cumplimiento académico, atención a otros alumnos o retribución automática. | N22 — Fin |
| N18 | Sistema · Action | Comunicar límites de conservación individual | Comunica fallo, parcialidad o indeterminación esencial de conservación sin borrar información válida o declarar registro completo no sustentado. | N22 — Fin |
| N19 | Sistema · Merge Node | Reunir impedimentos previos al registro individual | Reúne falta de autorización, contexto individual insuficiente o registro inadmisible como alternativas previas, sin concurrencia. | N20 — Conservar motivo de impedimento individual |
| N20 | Sistema · Action | Conservar motivo de impedimento individual | Conserva motivo y trazabilidad permitidos sin crear función individual ficticia, eludir condiciones o revelar información no autorizada. | N21 — Comunicar registro individual impedido |
| N21 | Sistema · Action | Comunicar registro individual impedido | Comunica impedimento y límites permitidos sin afirmar que no hubo atención material fuera del registro o alterar participaciones anteriores válidas. | N22 — Fin |
| N22 | Sistema · Activity Final Node | Fin | Finaliza con función individual y alcance conservados, límites de conservación o registro impedido sin atribuir otras funciones, sesiones, actividades o permisos. | Sin salida |

## 3. Decisiones y convergencias

Cinco decisiones: autorización, suficiencia contextual, admisibilidad, equivalencia completa y conservación exigible. Clasificación de función, cuando corresponda, exige apartado semántico pertinente y hoja admisible; capacitación sólo según condiciones reales, sin aceptar condición esencial desconocida como satisfecha. Equivalencia no se decide por pareja Instructor/AlumnoActa o etiqueta.

Dos Merge: registro nuevo/existente en paso 15 y tres impedimentos previos en paso 19. No Fork, Join, bucle o espera futura. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Las tres comunicaciones alcanzan Fin. Función individual no requiere universalmente ActaInstructor ni acredita sesiones o atención a otros alumnos; no sustituye asignación como Recurso de CU-011.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-12:** CU-047, DA-046 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. No se declara cubierta toda atención individual o gestión de Instructores.


### 4.1. Cierre del contraste material

**Contraste material cerrado 2026-10-12:** imagen DA-046 — Registrar la participación individual de un Instructor respecto de un AlumnoActa.jpg y `fav(20261012-164652).xmi`. Coinciden 22 nodos, dos particiones, 26 Control Flows, cinco Decision Nodes, dos Merge Nodes y diez guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas sin diferencias detectadas. Gestor contiene Inicio, solicitud y precisión de función individual; Sistema conserva las demás responsabilidades. Cada Action dispone de una entrada; Inicio no tiene entradas y Fin no tiene salidas. Tres comunicaciones alcanzan el único Activity Final Node.

Imagen y XMI se revisaron de forma complementaria. La disposición permite seguir impedimentos previos, registro nuevo/equivalente y conservación exigible. Los tramos compartidos y cruces se contrastaron con los extremos y guardas del XMI; no se infiere conexión por proximidad visual. No quedan ajustes materiales necesarios en Visual Paradigm para este DA.

Fuente y guía permanecen 0.1 En elaboración; la revisión formal/global sigue pendiente. Este cierre material no equivale a primera consolidación. Se mantiene la evaluación sin nuevo DS conforme a DS-000 §§5/6.1, sin reservar identificador; el modelo aportado no introduce colaboración temporal adicional confirmada. La futura vista CU conserva pendiente propio.


**Cierre formal 2026-10-12:** fase En revisión completada; 1.0 Consolidado. Los estados anteriores del registro material reflejan etapas previas y quedan sustituidos por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-12 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 y NOM-004. Fase 0.1 En revisión guardada antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia entre fuentes/guías/modelo, referencias, rutas, dependencias, terminología, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual.

RF-INS-001 y RN-INS-001 fundamentan registro contextual del Instructor. DOM-003 §5.6.2 precisa AlumnoActaInstructor: cada relación vincula exactamente un AlumnoActa y un Instructor y conserva función individual propia. RF-ALU-001 y DOM-003 §5.4 mantienen el contexto de participación académica concreto: la función no se extiende a toda la trayectoria del Alumno o a otra matrícula. DOM-003 §5.5 diferencia Instructor, identidad personal, capacitación y participación. No crear identidades o especializaciones duplicadas ni exigir cuenta de Usuario a los sujetos.

DOM-003 §§5.6.2/5.7 no exige ActaInstructor universal para atención individual. Si una regla específica requiere participación general, comprobarla dentro de su ámbito sin crearla automáticamente. Función respecto de un AlumnoActa no atribuye función sobre otros alumnos, prácticas, Actas o actividades. Registrar tutoría, seguimiento, apoyo o evaluación como función no acredita que una sesión, intervención docente o Resultado material haya ocurrido. Los ejemplos de función permanecen abiertos.

Cuando corresponda clasificación mediante Tipo, elegir apartado semántico pertinente y hoja admisible de función individual. No aceptar hojas de función general o práctica por coincidencia de etiqueta. Apartados y opciones seleccionables diferenciados; nuevas hojas compatibles sin código por hoja, sin que una etiqueta implemente nueva regla, permiso o capacidad normativa. No imponer clasificación universal cuando la fuente sólo la contempla según contexto. RN-SEG-004 separa función de Rol de seguridad. Gestor canónico conforme a CU-000 §9.5 bis bajo autorización específica RN-SEG-001; Instructor y Alumno no se convierten en Actores por ser sujetos del registro.

RF-INS-002 y RN-INS-002/003/004/005 exige capacitación, alcance y vigencia cuando función o actividad asociada lo requieran. No imponer titulación, periodicidad, duración, exclusividad, número de tutores o disponibilidad universal. Condición esencial desconocida no acredita cumplimiento; vigencia actual no demuestra vigencia histórica. Registro legítimo no elude prohibición ni autoriza retrospectivamente otra actuación. Restricciones de Acta y contexto se interpretan según reglas reales sin reapertura automática. Impedimento de registro no afirma ausencia de toda atención material fuera del Sistema.

Equivalencia completa considera Instructor, AlumnoActa, función, contexto temporal pertinente, fundamento y alcance exigible; pareja o etiqueta no bastan. Funciones diferentes no se fusionan automáticamente ni se impone unicidad por pareja. Novedad compatible se conserva en contexto correcto sin duplicar identidad o sobrescribir silenciosamente significado anterior. Sustitución, finalización o rectificación incompatible no se incorpora como edición libre. Fechas funcionales conservan naturaleza y precisión conocidas; no sesión, asistencia, horas-persona, duración o timestamp técnico universales inventados.

RN-AUD-001/002/003 mantiene histórico funcional interpretable e independiente de Auditoria. Cambios de Tipo, función, capacitación, Normativa, Configuracion o contexto no reinterpretan automáticamente antecedentes. Auditoria complementa información funcional. Conservar descripción de límites no equivale a conservar un hecho esencial exigible. Parcialidad, fallo o indeterminación esenciales se comunican como límites; fallos de comunicación o conservación no borran registros válidos. No transacción, rollback o atributo físico impuestos.

CU-008 incorpora AlumnoActa; CU-011 asigna recursos; CU-014 registra realización de Practica e intervenciones efectivas; CU-045 conserva impartición, ActividadTeoricaInstructor y AlumnoActaActividadTeorica; CU-046 registra función general; CU-020 determina situación académica. Coincidencia de docente y alumno en actividad no genera función individual. No duplicar estos objetivos ni añadir include/extend por contexto común. No diario de sesiones, asistencia, Resultados de Examen, cumplimiento, emisión de Titulo, cierre/reapertura o permisos como objetivos adicionales. DOM-003 §5.6.4 permite consecuencias económicas contextualizadas, pero el registro no genera automáticamente retribución, ObligacionEconomica o Pago.

DA-046 representa cinco decisiones, dos Merge y tres comunicaciones finales, sin concurrencia, bucle o interrupción añadidos. Guía de 22 pasos incluye Documentation exacta junto a cada elemento y conexiones al existir ambos extremos, con referencia auxiliar y nombre. Nombres y Documentation UML independientes de códigos. DS reevaluado tras materialización según DS-000 §§5/6.1: no intercambio temporal adicional confirmado con valor suficiente frente al recorrido y controles del DA. No se descarta sólo por ausencia de sistema externo; reevaluar ante colaboración directa, evidencia externa interactiva o responsabilidades con mensajes relevantes. Sin identificador reservado; futura vista CU mantiene pendiente propio.

Rutas conforme a NOM-001 §10.9 y NOM-004 §10.4: CU-03-alumnos-instructores, DA en 02-gestion-academica y guías por tipo. Índices y seguimiento coordinados. Corregida una frase editorial de guía CU §3: función general pasa a función individual; no cambia nombre, Documentation o Association UML. Guía CU con revisión documental completada, pendiente de materialización/contraste en futura vista temática. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado; no se modifican por este cierre. Sin pendientes esenciales dentro del objetivo delimitado. No se inicia clases, datos o implementación.

Contraste material cerrado mediante imagen DA-046 — Registrar la participación individual de un Instructor respecto de un AlumnoActa.jpg y fav(20261012-164652).xmi: 22 nodos, dos particiones, 26 Control Flows, cinco Decision Nodes, dos Merge Nodes y diez guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Gestor contiene Inicio, solicitud y precisión de función individual; Sistema conserva las demás responsabilidades. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Tres comunicaciones alcanzan Fin. Imagen y XMI revisados de forma complementaria; sin cambios materiales necesarios en Visual Paradigm.

El cierre conserva nombres, Documentation, particiones y conexiones. Las actualizaciones de evidencias, estados, seguimiento y comprobación editorial no requieren reconstrucción del diagrama.
Evaluados **43 criterios: 39 conformes y cuatro no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Contexto, función, equivalencia y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-047 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-047 §7 identifica RF, RN, DOM y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes actuales contrastadas; no incorpora comportamiento histórico automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Representación de análisis coherente, sin solución técnica anticipada. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen solicitud, precisión, valoración, registro y comunicación. |
| 8 | la granularidad resulta coherente; | Conforme | 22 nodos; no acción separada por hoja, Instructor o condición normativa. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation exacta de diagrama, particiones y 22 nodos coincide en XMI. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incorpora Documentation exacta junto al elemento en cada paso. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Cinco decisiones: autorización, suficiencia, admisibilidad, equivalencia y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-047 §§2/5, RF-INS/RN-INS y DOM-003 sustentan condiciones. |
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
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Instructor y Alumno sujetos del dominio; sin Actores o servicios nuevos inventados. |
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
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-046 y fav(20261012-164652).xmi identificados en §4.1. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara equivalencia completa, tres impedimentos y conservación exigible. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | Identificador global DA-046 y ruta 02-gestion-academica conservados. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con cierre formal y Consolidado. |

**Coordinación cerrada — 2026-11-14:** 25 Documentation conformes en texto/HTML —diagrama, dos particiones y 22 nodos—; 26 flujos y 10 guardas conformes a la fuente. Los 2 comentarios previstos coinciden; no falta otro comentario o conexión. **1.2 — Consolidado**, sin reconstrucción ni exportación adicional requerida.

**Evidencia leída sin modificar:** fav(20261114-191637).xmi, SHA-256 746677839d477db2457954891efe996862a306f367f31ea9d48c80eed6e24bef. Comparación con fav(20261114-173623).xmi en los dos DA: sólo cambian los seis comentarios previstos; nodos, tipos/marcadores, pertenencia, extremos, guardas y disposición de figuras/conectores conservados. El exportador actualiza metadatos de lienzo/referencia de partición; no son cambios de recorrido o disposición. Las imágenes ya revisadas conservan su alcance visual; no se exige otra imagen por esta corrección sólo de Documentation.

**Revisión compatible del alcance:** propósito y frontera conservados; modalidad y detalle coherentes con CU-017 y su combinación compatible, o habilitación individual separada de permisos conforme a CU-047; descripciones fuente/guía idénticas, tipos y decisiones coherentes, datos condicionales sin hechos ficticios, histórico y resultados preservados. Referencias a DC-002 y DOM-004, índices, estados, versiones, fechas y pendientes coordinados. El cierre no implementa validadores o pantallas ni revisa por arrastre otros diagramas del XMI.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
