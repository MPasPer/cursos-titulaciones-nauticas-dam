# DA-044 — Registrar la impartición de una ActividadTeorica

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-044 — Registrar la impartición de una ActividadTeorica.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-044 — Registrar la impartición de una ActividadTeorica |
| **Identificador** | DA-044 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-09 |
| **Última revisión** | 2026-10-10 |
| **Descripción** | Representa comprobación del registro docente, diferenciación de información ya conservada, tratamiento de participaciones exigibles y conservación del alcance real sin equiparar impartición, asistencia y cumplimiento. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-010 · CU-011 · CU-013 · CU-014 · CU-019 · CU-020 · CU-021 · CU-045 · DA-044 |
| **Dependencias** | RF-FOR-002/003/004 · RN-FOR-001/002/003/004/005/006 · DOM-003 §§6.11–6.16 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | impartición, ActividadTeorica, Acta, participación, Instructor, duración, histórico, Tipo |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)
  - [4.1. Contraste de la primera construcción y valoración del DS](#41-contraste-de-la-primera-construcción-y-valoración-del-ds)
  - [4.2. Cierre del contraste material corregido](#42-cierre-del-contraste-material-corregido)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-045](../../../05-casos-uso/CU-05-actas/CU-045-Registrar-la-imparticion-de-una-ActividadTeorica.md).

**Documentation exacta del diagrama:**

> Representa comprobación del registro docente, diferenciación de información ya conservada, tratamiento de participaciones exigibles y conservación del alcance real sin equiparar impartición, asistencia y cumplimiento.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa registro docente y participación individual bajo responsabilidad de gestión y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa validación, registro de impartición y participaciones exigibles y conservación de histórico y alcance real sin acreditar automáticamente cumplimiento.

## 2. Nodos y recorrido canónico

Referencias auxiliares sólo documentales; nombres y Documentation independientes.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud de registro de impartición teórica en un Acta identificable. | N02 — Solicitar registro de impartición teórica |
| N02 | Gestor · Action | Solicitar registro de impartición teórica | Solicita registrar hecho docente y alcance pertinente sin acreditar impartición, asistencia o cumplimiento por la solicitud. | N03 — Identificar Acta y ámbito de registro |
| N03 | Sistema · Action | Identificar Acta y ámbito de registro | Identifica Acta y contexto necesarios para comprobar autorización específica del registro docente. | N04 — ¿Está autorizado el registro docente? |
| N04 | Sistema · Decision Node | ¿Está autorizado el registro docente? | Comprueba autorización efectiva del Gestor para registrar hecho docente y tratar participación dentro del ámbito requerido. | [sí] N05 — Recuperar contexto docente y condiciones; [no] N27 — Reunir impedimentos previos al registro docente |
| N05 | Sistema · Action | Recuperar contexto docente y condiciones | Recupera actividad identificable, antecedentes y condiciones aplicables sin deducir impartición de planificación o datos actuales cambiados. | N06 — ¿Es suficiente el contexto docente? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto docente? | Comprueba contexto esencial interpretable para registrar sin exigir previsión materializada, plantilla o cumplimiento académico previos. | [sí] N07 — Precisar impartición y condiciones reales; [no] N27 — Reunir impedimentos previos al registro docente |
| N07 | Gestor · Action | Precisar impartición y condiciones reales | Precisa hecho ocurrido, fundamento, alcance y condiciones efectivas pertinentes sin sustituirlas por previsiones o fabricar datos faltantes. | N08 — Validar fundamento y contexto de impartición |
| N08 | Sistema · Action | Validar fundamento y contexto de impartición | Valora sustento, coherencia y alcance legítimo del registro, diferenciando hecho parcial o con incidencia de validez académica y cumplimiento. | N09 — ¿Es admisible el registro de impartición? |
| N09 | Sistema · Decision Node | ¿Es admisible el registro de impartición? | Comprueba posibilidad de registro fiel e interpretable sin autorizar retrospectivamente el hecho o negar automáticamente un hecho material por una incidencia. | [sí] N10 — ¿Está conservada información equivalente completa?; [no] N27 — Reunir impedimentos previos al registro docente |
| N10 | Sistema · Decision Node | ¿Está conservada información equivalente completa? | Comprueba mismo hecho, contexto, fundamento, alcance y participaciones exigibles ya conservados, sin decidir equivalencia sólo por estado o etiqueta. | [sí] N11 — Conservar trazabilidad de registro ya existente; [no] N12 — Registrar impartición sustentada |
| N11 | Sistema · Action | Conservar trazabilidad de registro ya existente | Conserva trazabilidad exigible y alcance anterior verificable sin duplicar actividad o presentar información no comprobada como recién registrada. | N23 — Reunir registro nuevo o existente |
| N12 | Sistema · Action | Registrar impartición sustentada | Registra hecho docente y alcance sustentados en su contexto propio, conservando novedad real sin duplicar identidad o afirmar formación íntegra injustificada. | N13 — Conservar intervención docente y condiciones efectivas |
| N13 | Sistema · Action | Conservar intervención docente y condiciones efectivas | Conserva condiciones e intervención docente exigibles, diferenciando asignación, intervención, duración efectiva y horas-persona de Instructor. | N14 — Preparar comprobación de participaciones |
| N14 | Sistema · Merge Node | Preparar comprobación de participaciones | Reúne entrada inicial y avance después de tratar un contexto individual antes de comprobar participaciones pendientes, sin concurrencia. | N15 — ¿Quedan participaciones exigibles por tratar? |
| N15 | Sistema · Decision Node | ¿Quedan participaciones exigibles por tratar? | Comprueba contextos individuales pendientes de esta solicitud sin equiparar agotamiento de elementos conocidos con conocimiento completo del conjunto exigible. | [sí] N16 — Precisar participación efectiva individual; [no] N22 — Conservar histórico y trazabilidad de impartición |
| N16 | Gestor · Action | Precisar participación efectiva individual | Precisa información sustentada de un contexto individual identificado sin deducir asistencia de matrícula o inventar ausencia por dato faltante. | N17 — Valorar participación y fundamento individual |
| N17 | Sistema · Action | Valorar participación y fundamento individual | Valora pertenencia, autorización, fundamento y alcance de participación, diferenciando previsión, asistencia, finalización y cumplimiento. | N18 — ¿Es admisible el registro de participación? |
| N18 | Sistema · Decision Node | ¿Es admisible el registro de participación? | Comprueba posibilidad de conservar participación individual sustentada con significado propio sin crear matrícula o cumplimiento ficticios. | [sí] N19 — Conservar participación efectiva sustentada; [no] N20 — Precisar y conservar límites de participación |
| N19 | Sistema · Action | Conservar participación efectiva sustentada | Conserva información individual exigible y su fundamento sin duplicar participación ni declarar cumplimiento formativo automático. | N21 — Reunir tratamiento individual y avanzar |
| N20 | Sistema · Action | Precisar y conservar límites de participación | Conserva razón y alcance permitido de información individual insuficiente o incompatible sin registrar presencia o ausencia ficticia y sin borrar hechos válidos. | N21 — Reunir tratamiento individual y avanzar |
| N21 | Sistema · Merge Node | Reunir tratamiento individual y avanzar | Reúne participación sustentada o límites conocidos y da por tratado ese contexto en la solicitud para avanzar, sin repetirlo indefinidamente o imponer atributo físico. | N14 — Preparar comprobación de participaciones |
| N22 | Sistema · Action | Conservar histórico y trazabilidad de impartición | Conserva antecedentes, contexto docente, Fechas pertinentes y límites del conjunto tratado sin reinterpretar hechos históricos o afirmar cobertura no establecida. | N23 — Reunir registro nuevo o existente |
| N23 | Sistema · Merge Node | Reunir registro nuevo o existente | Reúne alcance nuevo conservado o información anterior equivalente como alternativas antes de comprobar conservación global, sin concurrencia. | N24 — ¿Se ha conservado el alcance exigible? |
| N24 | Sistema · Decision Node | ¿Se ha conservado el alcance exigible? | Comprueba conjunto esencial de hecho, condiciones, participaciones e histórico, sin equiparar límites documentados con satisfacción de una obligación esencial todavía ausente. | [sí] N25 — Comunicar registro docente y alcance conservados; [no] N26 — Comunicar límites de conservación docente |
| N25 | Sistema · Action | Comunicar registro docente y alcance conservados | Comunica información realmente conservada y alcance de impartición, diferenciando registro nuevo o existente, parcialidad del hecho y cumplimiento académico no determinado. | N30 — Fin |
| N26 | Sistema · Action | Comunicar límites de conservación docente | Comunica fallo, parcialidad o indeterminación esencial del conjunto conservado sin borrar impartición o participaciones válidas ya registradas. | N30 — Fin |
| N27 | Sistema · Merge Node | Reunir impedimentos previos al registro docente | Reúne falta de autorización, contexto esencial insuficiente o registro afirmativo no admisible antes de registrar, sin concurrencia. | N28 — Conservar motivo de impedimento docente |
| N28 | Sistema · Action | Conservar motivo de impedimento docente | Conserva motivo y trazabilidad exigibles dentro del alcance permitido sin fabricar impartición o acceder a datos no autorizados. | N29 — Comunicar registro docente impedido |
| N29 | Sistema · Action | Comunicar registro docente impedido | Comunica impedimento y límites permitidos sin afirmar que nada ocurrió fuera del Sistema o alterar registros anteriores válidos. | N30 — Fin |
| N30 | Sistema · Activity Final Node | Fin | Finaliza con registro y alcance conservados, límites esenciales de conservación o impedimento, sin acreditar cumplimiento individual o alterar cierre del Acta. | Sin salida |

## 3. Decisiones y convergencias

Siete decisiones: autorización, contexto, admisibilidad de registro, equivalencia completa ya conservada, participaciones exigibles pendientes, admisibilidad individual y conservación global. La equivalencia exige todo alcance pertinente ya conservado; aporte individual nuevo no queda descartado por misma etiqueta. Rama existente conserva trazabilidad antes del Merge global; rama nueva registra hecho y condiciones antes de tratar participaciones.

Cuatro Merge: entrada inicial/avance del bucle; participación sustentada/límite individual; registro nuevo/existente; y tres impedimentos previos. No Join ni Fork. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Tres comunicaciones finales alcanzan Fin.

El bucle vuelve desde Reunir tratamiento individual y avanzar a Preparar comprobación de participaciones. Cada contexto sustentado o limitado se da por tratado en esta solicitud; no bucle de repetición del mismo registro ni espera de evidencia futura. Agotar elementos conocidos no acredita conjunto exigible completo. El [no] individual permite conservar límite sin fabricar participación; si falta hecho esencial, la conservación global no se declara suficiente.

Admisibilidad de registro no borra hecho material por incidencia ni acredita validez normativa. Registro conservado de impartición parcial no implica totalidad; asistencia no implica cumplimiento. La validación global interpreta obligaciones exigibles y alcance real conforme a CU-045. No se determina situación académica o modifica cierre de Acta.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-10:** CU-045, DA-044 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. No se declara cubierto todo el ciclo docente.


### 4.1. Contraste de la primera construcción y valoración del DS

**Contraste material 2026-10-10:** imagen DA-044 y `fav(20261009-231600).xmi`. Coinciden nombres y tipos de 30 nodos, 36 Control Flows, catorce guardas, siete decisiones, cuatro Merge, Documentation del diagrama y de las particiones, y el resto de Documentation de nodos. Dos ajustes pendientes en Visual Paradigm:

1. Paso 16, **Precisar participación efectiva individual**: pertenece a Gestor según la fuente y guía; actualmente figura en Sistema. Mover el elemento a Gestor y comprobar también su pertenencia de modelo, conservando conexiones y Documentation.
2. Paso 21, **Reunir tratamiento individual y avanzar**: la Documentation está vacía. Introducir exactamente:

> Reúne participación sustentada o límites conocidos y da por tratado ese contexto en la solicitud para avanzar, sin repetirlo indefinidamente o imponer atributo físico.

Tras corregir, aportar XMI actualizado para comprobar pertenencia y Documentation; imagen actualizada para verificar la posición del paso 16. No cambiar nombres, guardas ni extremos por estos ajustes. La coincidencia estructural no sustituye la revisión formal pendiente.

**Evaluación de DS:** se mantiene sin nuevo DS conforme a DS-000 §§5/6.1. El DA representa decisiones, conservación docente, tratamiento individual y límites del conjunto. La imagen/XMI no incorpora una colaboración temporal adicional cuya representación mediante mensajes aporte claridad suficiente. Gestor aporta hechos y Sistema los valida/conserva; Instructor y AlumnoActa son sujetos del dominio y no se convierten por ello en interlocutores. La separación de responsabilidades conceptuales puede justificar posteriormente un DS si permite precisar interacciones relevantes; la ausencia de un sistema externo no constituye por sí sola motivo para descartarlo. No se reserva identificador ni se considera cerrado el diseño futuro.


### 4.2. Cierre del contraste material corregido

**Contraste material cerrado 2026-10-10:** imagen DA-044 actualizada y `fav(20261009-233945).xmi`. Precisar participación efectiva individual figura en Gestor tanto en la imagen como en la pertenencia del modelo. Reunir tratamiento individual y avanzar contiene la Documentation exacta prevista. Coinciden 30 nodos, dos particiones, 36 Control Flows, siete decisiones, cuatro Merge y catorce guardas; nombres, tipos, Documentation de todos los nodos, diagrama y particiones, pertenencias, extremos y guardas sin diferencias detectadas. Cada Action conserva una entrada; Inicio no tiene entrada y Fin no tiene salida. Los cambios de disposición mantienen el recorrido.

Este contraste cierra los dos ajustes de la primera construcción, sin modificar comportamiento, nombres o Documentation canónicos. Fuente y guía permanecen 0.1 En elaboración: la revisión formal y transversal está pendiente y el contraste material no equivale a consolidación. Se mantiene la valoración sin nuevo DS de la primera revisión; no se reserva identificador. Próximo trabajo: revisión conforme a CU-000, DA-000 y marcos vigentes, con fase En revisión persistida antes del cierre global.


**Cierre formal 2026-10-10:** fase En revisión completada; 1.0 Consolidado conforme a §5. Los estados de §4.1/4.2 reflejan etapas previas y quedan sustituidos por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-10 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 y NOM-004. La fase 0.1 En revisión quedó guardada antes de consolidar. Comprobados propósito, alcance, coherencia interna y entre fuente/DA/guías, estructura, referencias, enlaces, rutas, dependencias, terminología, estados, fechas, trazabilidad y pendientes. Los criterios se conservan literalmente con evidencia individual.

RF-FOR-002 y RN-FOR-003 fundamentan conservar realización docente relevante diferenciada de planificación. RF-FOR-003/RN-FOR-004 y DOM-003 §6.15 fundamentan participación individual contextual sin equiparar matrícula, previsión, asistencia, finalización o cumplimiento. RF-FOR-004/RN-FOR-005 separan duración efectiva, prevista, horas-persona de Instructor e individual acreditable; intervenciones simultáneas no multiplican duración recibida. RF-FOR-001 y RN-FOR-001/002/006 delimitan naturaleza contextual y separación del Examen. No se deduce normativa nueva de una etiqueta.

DOM-003 §§6.11/6.12 distinguen definición y previsión de ActividadTeorica §6.13. Actividad concreta pertenece a un Acta y conserva identidad y contexto propios; puede identificarse o constituirse sin planificación previa universal. No duplicar un hecho ni crear otra Acta. §6.14 permite ausencia de detalle de contenido cuando no sea necesario; no imponer programa, plantilla o contenido detallado universal. ActividadTeoricaInstructor se cita mediante el primer §6.16, Participación del Instructor en ActividadTeorica, porque la fuente contiene otro encabezado 6.16; no se modifica ese marco durante este cierre.

Gestor corresponde a CU-000 §9.5 bis bajo autorización específica conforme a RN-SEG-001. Instructor y Alumno son sujetos del dominio sin participación externa directa confirmada. Se conserva la diferencia entre admisibilidad de un registro fiel y validez académica del hecho: una realización parcial o con incidencia puede registrarse con alcance legítimo, sin certificar integridad o autorizarla retrospectivamente. Hecho esencial no sustentado impide registro afirmativo; información ausente no demuestra no realización o ausencia individual.

El bucle individual trata cada contexto exigible, conserva participación sustentada o límite permitido y avanza sin repetir indefinidamente ni imponer atributo físico. Agotar lista conocida no acredita que el conjunto exigible esté establecido. Conservar la descripción de un dato faltante no satisface una obligación de conservar ese hecho cuando sea esencial. Ausencia efectiva conocida se distingue de dato desconocido. La participación no declara automáticamente cumplimiento, aptitud, Examen o Titulo; CU-013 y CU-020 conservan acreditación y situación académica.

Equivalencia completa exige mismo hecho, contexto, fundamento, alcance y participaciones exigibles ya conservados. Información individual nueva no se descarta por igual etiqueta. Conservar novedad sin duplicar identidad ni sobrescribir silenciosamente contexto previo; no habilitar edición libre o reversión de histórico. Cambios posteriores de programa, plantilla, condiciones, Normativa, Tipo, Configuracion o recursos no reinterpretan hechos anteriores. RN-AUD-001/002/003 preservan histórico y trazabilidad; Auditoria complementa información funcional. Fallo individual o al informar no borra registros válidos.

La conservación global comprueba conjunto esencial exigible de hecho, condiciones, intervenciones/participaciones e histórico. Conservar plenamente un hecho parcial no equivale a formación completa; límite de validez académica no equivale a fallo de registro. Obligación esencial incumplida o indeterminada se comunica como límite sin afirmar completitud. Fechas pertinentes conservan significado y precisión conocida mediante Fecha/Tipo cuando proceda. Tipo mantiene apartados semánticos y hojas seleccionables diferenciados; nuevas opciones compatibles sin código por hoja, sin convertir una etiqueta en nueva capacidad o regla normativa.

CU-009 prepara Acta, CU-010 planifica, CU-011 asigna recursos, CU-014 registra Practica, CU-019 define condiciones, CU-013 acredita, CU-020 determina situación y CU-021 cierra. Compartir contexto no impone include/extend ni convierte este registro en sus objetivos completos. No reabre o cierra Acta automáticamente, realiza Examen, genera comunicaciones o diseña programas/plantillas. No se declara cubierto todo RF-FOR, toda participación autónoma o toda formación.

DA-044 justificado por siete decisiones, cuatro Merge, tratamiento individual y tres comunicaciones finales. Guía secuencial mantiene 30 pasos, Documentation exacta junto a cada nodo y conexiones cuando existen ambos extremos identificados por nombre y referencia auxiliar; códigos fuera de nombres y Documentation UML. DS reevaluado después de materializar conforme a DS-000 §§5/6.1: no hay colaboración temporal adicional confirmada que aporte claridad suficiente. No se descarta por ausencia de sistema externo, ni se crea por número de ramas; reevaluar ante interacción directa, evidencia externa interactiva o responsabilidades con mensajes relevantes. Sin identificador reservado.

Las rutas quedan conforme a NOM-001 §10.9, NOM-004 §10.4 e inventario §3.1: fuente DA en 02-gestion-academica, guías por tipo. Se conserva numeración global. Revisión documental de guía CU completada, sin acreditar materialización de la futura vista temática. RF-000 y DOM-002 mantienen sus estados En revisión y DOM-003 Consolidado; no se alteran por este cierre. Sin pendientes esenciales del objetivo delimitado. No se inicia clases, datos o implementación.

Contraste material cerrado mediante imagen DA-044 actualizada y fav(20261009-233945).xmi: 30 nodos, dos particiones, 36 Control Flows, siete Decision Nodes, cuatro Merge Nodes y catorce guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Precisar participación efectiva individual pertenece a Gestor; Reunir tratamiento individual y avanzar tiene Documentation exacta. Cada Action dispone de una entrada; Inicio ninguna y Fin sin salida. Imagen y XMI revisados de forma complementaria. No quedan cambios materiales necesarios en Visual Paradigm para este DA.

El cierre conserva Actor, nombres, Documentation, particiones y conexiones. Los cambios documentales incorporan evidencias, estados y seguimiento; no requieren reconstruir el diagrama.
Evaluados **43 criterios: 39 conformes y cuatro no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Fundamento, novedad, bucle individual y alcance conservado justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-045 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-045 §7 identifica RF, RN, DOM y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | No traslada automáticamente comportamiento histórico; contraste con fuentes actuales. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel de análisis coherente, sin imponer diseño técnico nuevo. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen aporte de hechos, validación, conservación y comunicación. |
| 8 | la granularidad resulta coherente; | Conforme | 30 nodos; no nodo separado por cada alumno, Instructor o modalidad. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de diagrama, particiones y 30 nodos coincide en XMI corregido. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incluye Documentation exacta junto al elemento de cada paso. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Siete decisiones sobre autorización, contexto, registro, equivalencia, participaciones y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-045 §§2/5 y RF-FOR/RN-FOR sustentan condiciones y límites. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Catorce guardas sí/no comprensibles y coincidentes en XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation sin referencias auxiliares N01/N30. |
| 15 | las alternativas relevantes están representadas; | Conforme | Información equivalente, novedad, participación sustentada o límites representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Cuatro Merge reúnen alternativas o entrada inicial/retorno del bucle, sin concurrencia. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork o Join; no concurrencia definida. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge diferenciados de sincronización; Fin ordinario compartido. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin mecanismo técnico de concurrencia o bloqueo. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor solicita y precisa hechos; Sistema valida y conserva; paso 16 corregido. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones conceptuales no imponen clase, componente o servicio. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Gestor canónico se reutiliza en guía CU; partición no duplica el Actor UML. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Instructor y AlumnoActa sujetos del dominio; no nuevos Actores o servicios. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Impedimento previo y conservación parcial/fallida/indeterminada distinguidos. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Sin cancelación definida en el objetivo delimitado. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; comunicaciones alcanzan Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Tres resultados coherentes con alcance y obligaciones realmente satisfechas. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud y registro parcial no acreditan impartición completa ni cumplimiento. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Hecho conservado, previsión y validez académica diferenciados; estado no prueba realización. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo individual o de comunicación no borra impartición y participaciones válidas. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin clase nueva, rollback, transacción o atributo técnico de recorrido. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | Trazabilidad CU/RF/RN/DOM suficiente; DS evaluado sin nuevo identificador. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía de 30 pasos y 36 conexiones; Documentation junto a nodo y extremos por código/nombre. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Bloques de contexto, novedad, bucle y conservación; conexiones al existir ambos extremos. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen corregida legible; cruces de flujos diferenciados y contrastados con XMI. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No existen notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI corregido confirma nodos, tipos, extremos, guardas y pertenencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen corregida revisada además del contraste estructural. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente y modelo coinciden tras corregir paso 16 y Documentation del paso 21. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen y XMI originales/corregidos identificados en §4.1/4.2. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara bucle con avance, límites individuales y conservación del conjunto exigible. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-044 mantiene identidad global y ubicación 02-gestion-academica. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con estado y cierre material/formal. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
