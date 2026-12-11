# CU-047 — Registrar la participación individual de un Instructor respecto de un AlumnoActa

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-047 — Registrar la participación individual de un Instructor respecto de un AlumnoActa |
| **Identificador** | CU-047 |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-11 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Permite al Gestor autorizado registrar la función individual de un Instructor respecto de un AlumnoActa, conservando contexto, fundamento e histórico sin extenderla a otros alumnos o actividades ni acreditar intervenciones efectivas o permisos de seguridad. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-008 · CU-011 · CU-014 · CU-020 · CU-045 · CU-046 · CU-047 · DA-046 |
| **Dependencias** | RF-INS-001; RF-INS-002 cuando corresponda; RF-ALU-001 como contexto · RN-INS-001/002/003/004/005 · RN-SEG-001/004 · RN-AUD-001/002/003 · DOM-003 §§5.4–5.7 |
| **Palabras clave** | Instructor, AlumnoActa, participación individual, función contextual, Tipo, capacitación, histórico |

---

**Situación vigente — 2026-11-14:** coordinación de Configuracion de CU-017/DA-016 y CU-047/DA-046 cerrada tras confirmar fav(20261114-191637).xmi: seis comentarios corregidos y **54 descripciones conformes en texto/HTML**. DA-016 conserva 26 nodos/34 flujos/15 guardas; DA-046, 22 nodos/26 flujos/10 guardas. Fuentes CU/DA y guías DA **1.2 Consolidadas**, revisión compatible cerrada; sin otro cambio de Visual Paradigm. Siguiente: coordinar recursos/economía y delimitar registro de combustible. Inventario §26.655; plan §181.

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas y límites](#5-alternativas-y-límites)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Revisión formal, global y primera consolidación](#9-revisión-formal-global-y-primera-consolidación)

---

## 1. Objetivo y selección

Dejar registrada la función individual de un Instructor respecto de un AlumnoActa concreto, con contexto y fundamento sustentados, conservando su significado e histórico.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-03-alumnos-instructores |
| Actor principal | Gestor bajo autorización específica para registro de participación individual |
| Actores secundarios | Ninguno obligatorio confirmado |
| Resultados | Participación individual nueva o equivalente y alcance conservados; límites de conservación; registro impedido |

Selección en inventario §26.99 e inicio §26.100. RF-INS-001 y RN-INS-001 fundamentan participación contextual; DOM-003 §5.6.2 concreta la función individual AlumnoActaInstructor. Gestor conforme a CU-000 §9.5 bis. Instructor y Alumno son sujetos del dominio; no se inventa interacción directa, Actor especializado o PRC específico.

## 2. Alcance y fronteras

**Coordinación confirmada — 2026-11-14:** DA-046 y guía 1.2 Consolidados, dos comentarios de contexto/habilitación corregidos; 25 descripciones de diagrama/particiones/nodos conformes en texto/HTML, 22 nodos, 26 flujos y diez guardas conservados. No modificación adicional de Visual Paradigm.

Identificar AlumnoActa, su contexto e Instructor; comprobar autorización y suficiencia; precisar función individual y alcance; valorar condiciones y admisibilidad; distinguir participación completa equivalente de novedad compatible; conservar función, fundamentos e histórico; comprobar alcance exigible y comunicar resultado y límites.

**Habilitación por Empresa.** Resolver el uso de atención individual desde Configuracion, conforme a [DC-002 §14.3.1](../../07-diseno/DC-diagramas-clases/DC-002-Organizacion-y-Configuracion.md). Si está deshabilitado no se ofrece esta actuación ordinaria; una solicitud directa se impide antes de pedir la función individual. La ausencia o invalidez de configuración esencial no se interpreta como habilitación. Tener permiso no activa el uso; activarlo no concede permisos. No exigir AlumnoActaInstructor para otros objetivos sólo por existir el concepto, ni eliminar las participaciones históricas. La función general y capacitación conservan su condición propia.

**Identidades y contexto:** AlumnoActaInstructor relaciona exactamente un AlumnoActa con exactamente un Instructor conforme a DOM-003 §5.6.2. AlumnoActa e Instructor deben existir e identificarse. Recuperar el Acta y la participación académica concretos sin confundir otra matrícula del mismo Alumno, duplicar Persona o crear especializaciones y matrículas nuevas. RF-ALU-001 y DOM-003 §5.4 mantienen independientes las participaciones académicas. No exigir Usuario asociado al Alumno o Instructor; identidad, función del dominio, capacitación y autorización del Gestor son conceptos distintos.

**Función individual:** precisar qué función se registra respecto de ese AlumnoActa y qué alcance la sustenta. Seguimiento, tutoría, apoyo, evaluación, supervisión o responsabilidad individual son ejemplos abiertos, no catálogo obligatorio. Función no equivale a sesión material ya realizada, asistencia a clase, intervención en Practica o Resultado académico. No incorporar diario de cada contacto, sesión o evaluación como objetivo adicional por la sola existencia de la relación.

Cuando la función se clasifique mediante Tipo, utilizar el apartado semántico pertinente para función individual de Instructor respecto de AlumnoActa y una hoja admisible. Distinguir apartado general y opciones seleccionables: no aceptar hojas de función general o práctica por igual etiqueta. Futuras hojas compatibles pueden ampliarse sin código por hoja; etiqueta nueva no implementa capacidades, reglas normativas, permisos o actuaciones automáticas. Función esencial no interpretable o clasificación exigible ausente impide afirmar registro válido. No convertir cualquier dato contextual en Tipo ni imponer clasificación si la fuente responsable no la exige para ese contexto.

**Independencia:** no exigir universalmente ActaInstructor para registrar AlumnoActaInstructor. Si una regla específica exige participación general, comprobarla en su ámbito, sin crearla automáticamente. Esta función no se extiende a otros alumnos, Actas, prácticas o actividades conforme a DOM-003 §5.7. Especialización Instructor no acredita función individual, y función general del Acta no la genera por defecto. La función se representa mediante conceptos y clasificaciones del dominio; Rol se reserva a seguridad según RN-SEG-004.

**Condiciones y admisibilidad:** valorar pertenencia e identidad contextual, función, alcance autorizado, fundamento, restricciones temporales e incompatibilidades aplicables. RF-INS-002 y RN-INS-002/003/004/005 aportan capacitación, alcance y vigencia cuando la función o actividad realmente asociada lo exijan. No imponer titulación, periodicidad de atención, duración, exclusividad, número de tutores o disponibilidad universal. Capacitación exigible desconocida no acredita cumplimiento; comprobar momento pertinente y no sustituir vigencia histórica por vigencia actual. Función individual no sustituye comprobaciones de cada actividad futura.

Registro legítimo no elude prohibiciones ni autoriza retrospectivamente otra actuación. Acta cerrada u otra restricción se interpreta conforme a reglas reales, sin reapertura automática o prohibición general inventada de toda información posterior. Identidad, contexto o condición esencial insuficientes impiden afirmar participación válida. Conservar un motivo no satisface la condición obligatoria ausente. Impedir este registro no acredita ausencia de toda atención material fuera del Sistema ni borra antecedentes válidos.

**Equivalencia y novedad:** comprobar Instructor, AlumnoActa, función, contexto temporal pertinente, fundamento y demás alcance exigible. Misma pareja o etiqueta no bastan para equivalencia. Funciones diferentes mantienen significado propio sin imponer unicidad por pareja ni permitir incompatibilidades contrarias a condiciones reales. Novedad compatible sobre contexto identificado se conserva sin duplicar identidad ni sobrescribir silenciosamente el significado anterior. Sustitución, finalización o rectificación incompatible con objetivo propio no se incluye como edición libre del registro. Solicitud equivalente conserva trazabilidad exigible y alcance anterior verificado.

**Fechas e histórico:** conservar naturaleza temporal pertinente y Fechas funcionales con significado y precisión conocidos cuando sean necesarias para interpretar la función. No inventar sesiones, asistencia, horas-persona, duración universal o timestamp técnico obligatorio. RN-AUD-001/002/003 exige histórico funcional interpretable e independiente de Auditoria. Cambios posteriores de función, Tipo, capacitación, Normativa, Configuracion o contexto no reinterpretan automáticamente participaciones anteriores.

**Conservación:** verificar función, contexto, fundamentos e histórico/trazabilidad exigibles. Registro parcial, fallido o indeterminado no se comunica como conservación completa. Documentar un límite no equivale a conservar un hecho esencial exigible. Fallo al comunicar o conservar una parte no elimina información válida anterior o ya registrada; comunicar alcance permitido sin inventar satisfacción. No imponer transacción, rollback o estructura de atributos.

**Fronteras:** CU-008 incorpora AlumnoActa; CU-011 asigna recursos; CU-014 conserva realización de Practica y participación contextual efectiva; CU-045 conserva ActividadTeoricaInstructor y AlumnoActaActividadTeorica; CU-046 conserva función general en Acta; CU-020 determina situación académica. Coincidencia de Instructor y Alumno en clase o práctica no genera tutoría individual. Solicitud sólo de asignación de recursos utiliza CU-011. Compartir identidades no fusiona relaciones ni impone include/extend.

No crear Persona, Alumno, Instructor o matrícula; mantener capacitación profesional completa; crear participación general; programar o registrar sesiones efectivas, asistencia o docencia; registrar o revisar Resultados de Examen; acreditar cumplimiento, determinar situación completa, emitir Titulo, cerrar/reabrir Acta o cambiar permisos. DOM-003 §5.6.4 mantiene consecuencias económicas separadas: la función puede originarlas, pero su registro no genera automáticamente retribución, ObligacionEconomica, Pago o compensación.

## 3. Disparador y precondiciones

Gestor necesita registrar una función individual de Instructor respecto de un AlumnoActa o aportar información contextual nueva compatible sobre esa función.

AlumnoActa e Instructor existentes e identificables, y contexto de acceso verificable. Autorización, suficiencia, función y condiciones se comprueban durante el flujo; no se presuponen cumplidas por la existencia de las identidades. No se exige ActaInstructor universal, Usuario asociado al sujeto o sesión de atención ya realizada.

## 4. Flujo principal

1. Gestor solicita registro; Sistema identifica AlumnoActa, contexto e Instructor y comprueba autorización específica.
2. Sistema recupera contexto, condiciones, configuración efectiva y participaciones individuales anteriores. Comprueba habilitación y suficiencia antes de pedir la función individual; un uso deshabilitado sigue el impedimento previo sin alterar antecedentes.
3. Gestor precisa función individual, fundamento y alcance sustentados.
4. Sistema valora función y condiciones aplicables, incluida dependencia de participación general sólo cuando una regla específica la exija, y comprueba admisibilidad.
5. Sistema comprueba equivalencia completa; si existe, conserva trazabilidad exigible y alcance anterior verificado sin duplicar participación.
6. Ante novedad legítima compatible, Sistema registra participación individual sustentada y conserva función, fundamentos e histórico.
7. Sistema reúne registro nuevo o existente y comprueba conservación del alcance exigible.
8. Sistema comunica participación individual y alcance conservados o límites esenciales de conservación.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Atención individual deshabilitada o configuración esencial no resoluble | Impedir este registro antes de precisar función; no crear relación ficticia ni borrar el histórico |
| Sin autorización o identidades/contexto esenciales insuficientes | Impedir registro y conservar motivo permitido, sin revelar información no autorizada |
| Instructor sin ActaInstructor y ninguna regla exige participación general | Continuar sin crear o exigir función general ficticia |
| Regla específica exige contexto o participación general no acreditados | No considerar cumplida esa condición; conservar motivo permitido |
| Función inadmisible, incompatible o no interpretable | No inventar función válida o aceptar clasificación ajena por etiqueta |
| Capacitación exigible incumplida o desconocida | No admitir por defecto ni afirmar cumplimiento |
| Ninguna capacitación específica exigible para la función | No inventar condición; mantener comprobaciones reales por actividad |
| Participación completa equivalente ya conservada | Conservar trazabilidad exigible y alcance anterior verificado |
| Misma pareja con función o alcance diferentes | Valorar significado y condiciones sin fusión o unicidad automática |
| Novedad compatible sobre contexto identificable | Conservar contexto nuevo y antecedente interpretable sin duplicación |
| Solicitud sólo de recurso, docencia o participación en Practica | Mantener cobertura del objetivo responsable; no fabricar función individual |
| Fallo, parcialidad o indeterminación esencial de conservación | Comunicar alcance real y preservar información válida |

No se incorpora cancelación, sustitución o finalización genérica como recorrido libre. Tres comunicaciones finales no acreditan sesiones realizadas, atención a otros alumnos o cumplimiento académico.

## 6. Postcondiciones e histórico

**Participación y alcance conservados:** función individual nueva legítima o participación completa equivalente verificable, ligada al AlumnoActa e Instructor correctos, con contexto, fundamentos e histórico/trazabilidad exigibles conservados.

**Límites de conservación:** alcance realmente sustentado/conservado y parte esencial no afirmable comunicados sin acreditar completitud ni borrar información válida.

**Registro impedido:** no se crea participación afirmativa sin fundamento o admisibilidad; motivo permitido y antecedentes válidos conservados. No se deduce inexistencia de toda atención material fuera de este registro.

No se crean participaciones generales, permisos, capacitación, sesiones efectivas, Resultados académicos o obligaciones económicas automáticamente. Histórico permite interpretar función y contexto sin reconstruirlos desde clasificaciones o condiciones actuales modificadas.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| RF-INS-001; RN-INS-001 | Participación contextual del Instructor |
| RF-CFG-001/004; RN-CFG-008; DC-002 §§14.2.2/14.3.1 | Habilitación de atención individual por Empresa, separada de Roles/Permisos y de la función general |
| DOM-003 §§5.5/5.6.2 | Especialización distinta de función individual AlumnoActaInstructor |
| RF-ALU-001; DOM-003 §5.4 | Identidad y participaciones académicas independientes |
| DOM-003 §§5.6.1/5.6.3/5.7 | Independencia frente a participación general, práctica y otros alumnos |
| RF-INS-002; RN-INS-002/003/004/005 | Capacitación, alcance y vigencia cuando exigibles |
| CU-000 §9.5 bis; RN-SEG-001/004 | Gestor autorizado y función del dominio distinta de Rol |
| RN-AUD-001/002/003 | Histórico y trazabilidad contextual |
| DOM-003 §5.6.4; CU-008/011/014/020/045/046 | Fronteras académicas, docentes, organizativas y económicas |

DA-046 se justifica por contexto individual, función/admisibilidad, equivalencia y conservación. DS evaluado conforme a DS-000 §§5/6.1: no se confirma intercambio temporal adicional que aporte claridad suficiente frente al recorrido y controles del DA. Sin nuevo DS ni identificador reservado; reevaluar ante interacción directa, comprobación externa interactiva o responsabilidades con mensajes relevantes. Ausencia de sistema externo no impide por sí sola un DS útil. UCD diferido a futura vista temática útil.

**Nombre UML:** Registrar la participación individual de un Instructor respecto de un AlumnoActa.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado registrar la función individual de un Instructor respecto de un AlumnoActa, conservando contexto, fundamento e histórico sin extenderla a otros alumnos o actividades ni acreditar intervenciones efectivas o permisos de seguridad.

**Association Gestor → Registrar la participación individual de un Instructor respecto de un AlumnoActa — Documentation exacta:**

> Gestor solicita y precisa una función individual de Instructor respecto de un AlumnoActa bajo autorización específica y recibe el alcance conservado o sus límites, sin que el registro atribuya funciones sobre otros alumnos o conceda permisos.

## 8. Aceptación y estado

**Primera consolidación 2026-10-12:** CU-047, DA-046 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. No se declara cubierta toda atención individual o gestión de Instructores.

Contraste material cerrado mediante imagen DA-046 — Registrar la participación individual de un Instructor respecto de un AlumnoActa.jpg y fav(20261012-164652).xmi: 22 nodos, dos particiones, 26 Control Flows, cinco Decision Nodes, dos Merge Nodes y diez guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Gestor contiene Inicio, solicitud y precisión de función individual; Sistema conserva las demás responsabilidades. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Tres comunicaciones alcanzan Fin. Imagen y XMI revisados de forma complementaria; sin cambios materiales necesarios en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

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
Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: registrar función individual de Instructor respecto de AlumnoActa concreto. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo conforme a CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1 identifica Gestor autorizado para registro de participación individual. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Instructor y Alumno son sujetos del dominio, sin interacción externa directa confirmada. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Valoración, histórico y conservación son responsabilidades del Sistema, no Actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 distingue Persona, Alumno, AlumnoActa, Instructor, Usuario, función y autorización. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa incorporación CU-008, recursos CU-011, Practica CU-014, docencia CU-045 y función general CU-046. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | No crea un CU por función, hoja de Tipo o condición de capacitación. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No incorpora mantenimiento profesional, finalización o actividades independientes. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita función individual sustentada y legítima en AlumnoActa existente. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Gestor solicita registro o aporta novedad contextual compatible. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | AlumnoActa e Instructor identificables y acceso verificable; autorización se comprueba en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena identificación, contexto, función, admisibilidad, equivalencia y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 contempla equivalencia, novedad y ausencia de exigencia de ActaInstructor o capacitación específica. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 diferencia impedimento previo y fallo, parcialidad o indeterminación de conservación. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 distingue alcance conservado, límites e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Los tres resultados derivan de admisibilidad y conservación efectiva. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 refiere RN-INS, RN-SEG y RN-AUD desde DOM-002. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-INS-001 sustenta participación; RF-INS-002 condicionado; RF-ALU-001 aporta contexto académico. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | No inventa PRC específico ni equipara registro con asignación o docencia. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | DOM-003 §§5.4–5.7 diferencia identidad, especializaciones y participaciones independientes. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Auditoria complementa histórico funcional sin sustituirlo ni convertirse en Actor. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 comunica al Gestor alcance real y motivos permitidos, sin crear Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.99/26.100 y RF-INS-001 explican selección y existencia. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7 identifica aportación de fuentes sin reproducirlas íntegramente. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §2/7 distingue contexto funcional de Association Actor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Registro y futuras actuaciones no imponen relación UML por orden temporal. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association Gestor justificada por solicitud, precisión y recepción del resultado. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin framework, endpoint, atributo físico, transacción o clase técnica impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes sustentan objetivo; histórico sólo podría apoyar contraste. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No traslada automáticamente Actor, relación o comportamiento histórico. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensión completa mediante fuentes vigentes sin documentación antigua. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-046 justificado por contexto, función, equivalencia y conservación exigible. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS reevaluado conforme a DS-000 §§5/6.1 tras contraste material. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | No hay intercambio temporal adicional confirmado con valor suficiente para nuevo DS. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | No convierte cada concepto del texto en clase, Tipo o participante UML. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Gestor con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige crear o reutilizar el mismo Use Case y Association en futuras vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation CU/Association coincide en guía; frase editorial de comprobación corregida sin cambio UML; DA conforme a imagen/XMI. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no es cambio de un CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice general actualizado a Consolidado, con pendiente material de futura vista diferenciado. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de primera consolidación 1.0. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Terminología canónica; corregida función general por individual en comprobación de guía CU, sin códigos auxiliares en Documentation UML. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin cuestión esencial abierta dentro del registro individual delimitado. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad, función, contexto y fundamento conservados para evolución compatible. |
