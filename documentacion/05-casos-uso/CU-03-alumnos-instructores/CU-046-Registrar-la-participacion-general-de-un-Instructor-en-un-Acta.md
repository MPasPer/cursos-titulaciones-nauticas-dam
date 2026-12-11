# CU-046 — Registrar la participación general de un Instructor en un Acta

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-046 — Registrar la participación general de un Instructor en un Acta |
| **Identificador** | CU-046 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-10 |
| **Última revisión** | 2026-10-10 |
| **Descripción** | Permite al Gestor autorizado registrar la participación general de un Instructor en un Acta y su función contextual, conservando fundamento e histórico sin atribuirle automáticamente participación en otras actividades, capacitación universal o permisos de seguridad. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-011 · CU-014 · CU-021 · CU-045 · CU-046 · DA-045 |
| **Dependencias** | RF-INS-001; RF-INS-002 cuando corresponda; RN-INS-001/002/003/004/005 · RN-SEG-001/004 · RN-AUD-001/002/003 · DOM-003 §§5.5–5.7 |
| **Palabras clave** | Instructor, Acta, función, participación general, capacitación contextual, Tipo, histórico |

---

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

Dejar registrada una participación general de Instructor en un Acta concreta, con su función y alcance sustentados, preservando identidad contextual e histórico.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-03-alumnos-instructores |
| Actor principal | Gestor bajo autorización específica para registro de participación general |
| Actores secundarios | Ninguno obligatorio confirmado |
| Resultados | Participación nueva o equivalente y alcance conservados; límites de conservación; registro impedido |

Selección en inventario §26.95 e inicio §26.96. RF-INS-001 y RN-INS-001 fundamentan participación contextual; DOM-003 §5.6.1 concreta la participación general. Gestor conforme a CU-000 §9.5 bis. Instructor es sujeto del dominio y no Actor interactivo por la sola condición profesional. No se inventa PRC específico ni interacción directa del Instructor.

## 2. Alcance y fronteras

Identificar Acta e Instructor, comprobar autorización, recuperar contexto y antecedentes, precisar función general y alcance, valorar admisibilidad, distinguir equivalencia completa de novedad legítima, conservar participación, fundamentos e histórico, comprobar conservación exigible y comunicar resultado y límites.

**Identidad y contexto:** ActaInstructor corresponde exactamente a un Acta y un Instructor según DOM-003 §5.6.1. Utilizar identidades existentes e identificables sin duplicar Persona ni crear otra especialización o Acta. Existencia de Instructor, habilitación, participación y autorización de quien registra son conceptos diferentes. No exigir vinculación con Usuario para registrar una función del dominio, ni crear cuentas o Roles. Las participaciones contextuales mantienen independencia según §5.7.

**Función general:** precisar qué función se registra en el contexto general del Acta y el alcance que permite interpretarla. No identificar participación general con una actividad concreta, atención individual o recurso reservado. Si la solicitud sólo pretende asignar Instructor como Recurso de una actividad, pertenece a CU-011; no duplicar su objetivo aquí. Considerar Instructor en preparación CU-009 no prueba por sí solo que exista esta participación registrada.

La función procede del apartado semántico pertinente de Tipo y de una hoja admisible para participación general de Instructor en Acta. Principal, apoyo o coordinación son ejemplos abiertos, no catálogo obligatorio. Una hoja de otro apartado o función no interpretable no se admite por compartir una etiqueta. El apartado establece significado y opciones seleccionables; futuras hojas compatibles pueden añadirse sin código por hoja. Etiqueta nueva no crea capacidad normativa, permiso de acceso o ejecución automática. Si falta contexto esencial de la función, no fabricar una clasificación válida.

**Condiciones:** comprobar reglas pertinentes de Acta, identidad y función, fundamento, incompatibilidades conocidas y condiciones obligatorias. RF-INS-002 y RN-INS-002/003/004/005 se aplican cuando la función o las actividades realmente asociadas exijan capacitación. No imponer una titulación, vigencia, número de docentes o reserva universal para toda función general; no asumir capacidad universal por ser Instructor. Cuando una capacitación sea exigible, comprobar alcance y vigencia en el momento pertinente; información desconocida no acredita cumplimiento. La función general no sustituye las comprobaciones de cada actividad futura.

Precisar naturaleza y Fechas pertinentes cuando sean necesarias para interpretar la participación, sin deducir intervención real desde previsión ni inventar duración, horas-persona o asistencia. Fecha y Tipo conservan significado y precisión conocidos; timestamp técnico no sustituye obligatoriamente Fecha funcional. Acta existente o cerrada no autoriza automáticamente registro, reapertura o reinterpretación de histórico: aplicar las restricciones reales y conservar motivo permitido ante impedimento. No habilitar un cambio retroactivo incompatible o autorización retrospectiva de actividad prohibida.

**Admisibilidad y fundamento:** el registro debe identificar una función general sustentada y legítima dentro del alcance autorizado. Condición obligatoria incumplida o esencial no interpretable impide afirmar un registro válido. Documentar el motivo no satisface esa condición. No borrar antecedentes válidos o afirmar que nada ocurrió fuera del Sistema por impedir este registro. Un hecho material de intervención en Practica o formación teórica debe conservarse desde su objetivo responsable y con sus límites; este CU no lo registra indirectamente como función general para eludir sus condiciones.

**Equivalencia y novedad:** verificar identidad, función, contexto temporal pertinente, fundamento y demás alcance exigible. Mismo Instructor y Acta no bastan para equivalencia; funciones distintas conservan significado propio, sin imponer una regla de unicidad por pareja o permitir multiplicidades incompatibles con las condiciones reales. Información nueva compatible se conserva en el contexto correcto sin duplicar una participación equivalente ni sobrescribir silenciosamente su interpretación anterior. Cambio incompatible, sustitución o finalización con objetivo propio no se incorpora como edición libre del registro.

**Conservación:** conservar función, contexto, fundamento y trazabilidad/histórico exigibles, también cuando una solicitud reiterada no aporte novedad. Cambios posteriores de Tipo, capacitación, Acta, Normativa o Configuracion no reinterpretan automáticamente el significado anterior. Auditoria complementa histórico funcional; no lo sustituye. Registro material parcial, fallido o indeterminado no se comunica como alcance completo. Fallo al informar o conservar trazabilidad no borra información válida ya conservada. No se impone transacción técnica, rollback o estructura de atributos.

**Independencia y exclusiones:** la participación general no implica intervenir en todas las prácticas, impartir formación, atender a todos los alumnos o asumir funciones en otro Acta. ActaPracticaInstructor, ActividadTeoricaInstructor y AlumnoActaInstructor mantienen sus contextos propios y no exigen universalmente ActaInstructor. CU-014 y CU-045 conservan intervención efectiva, y CU-011 asignación de recursos. No crear Persona/Instructor, mantener capacitación profesional completa, programar actividades, registrar docencia, acreditar cumplimiento, modificar Resultados de Examen o Titulo, cerrar/reabrir Acta o cambiar permisos. Consecuencias económicas corresponden al modelo general: registro no crea automáticamente retribución, ObligacionEconomica, Pago o compensación. Compartir contexto no impone include/extend.

## 3. Disparador y precondiciones

Gestor necesita registrar una participación general del Instructor en el Acta o aportar información contextual nueva compatible sobre esa participación.

Acta e Instructor existentes e identificables, y contexto de acceso verificable. Autorización, suficiencia, función y condiciones se comprueban durante el flujo; no se presuponen cumplidas por la mera existencia de las identidades. No se exige intervención docente ya realizada o un Usuario asociado al Instructor.

## 4. Flujo principal

1. Gestor solicita registro; Sistema identifica Acta e Instructor y comprueba autorización específica.
2. Sistema recupera contexto, condiciones y participaciones anteriores y comprueba suficiencia.
3. Gestor precisa función general y alcance sustentados.
4. Sistema valora función, fundamentos y condiciones aplicables y comprueba admisibilidad.
5. Sistema comprueba equivalencia completa. Ante información equivalente conserva trazabilidad exigible sin duplicar participación.
6. Ante novedad legítima, Sistema registra participación general sustentada, conserva función/contexto/fundamentos y preserva histórico.
7. Sistema reúne registro nuevo o existente y comprueba conservación del alcance exigible.
8. Sistema comunica participación y alcance conservados o límites de conservación.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Sin autorización o identidad/contexto esencial insuficientes | Impedir registro solicitado y conservar motivo dentro del alcance permitido |
| Función inadmisible, incompatible o no interpretable | No inventar función válida ni usar hojas de otro apartado de Tipo |
| Capacitación exigible incumplida o desconocida | No afirmar cumplimiento ni admitir por defecto; comunicar motivo o límite pertinente |
| Ninguna capacitación específica exigible para la función general | No inventar condición; mantener controles reales y futuros por actividad |
| Participación completa equivalente ya conservada | Conservar trazabilidad exigible de la solicitud y alcance anterior verificado |
| Mismo Instructor/Acta con función o alcance diferentes | Valorar significado y reglas; no fusionar por pareja o etiqueta |
| Novedad compatible sobre una participación identificable | Conservar contexto nuevo y antecedente interpretable sin duplicación o sobrescritura silenciosa |
| Solicitud sólo de asignación como Recurso | Mantener cobertura de CU-011; no registrar otro objetivo general por mera asignación |
| Fallo, parcialidad o indeterminación esencial de conservación | Comunicar alcance real; mantener registros válidos ya conservados |

No se incorpora cancelación, sustitución o finalización genérica como recorrido libre. Las tres comunicaciones finales no acreditan intervención en otras actividades.

## 6. Postcondiciones e histórico

**Participación y alcance conservados:** participación general nueva legítima o completa equivalente verificable, función, contexto, fundamentos e histórico/trazabilidad exigibles conservados, sin otra función o actividad inferida.

**Límites de conservación:** se comunica qué queda sustentado/conservado y qué parte esencial no puede afirmarse, sin acreditar registro completo ni borrar información válida.

**Registro impedido:** no se crea participación general afirmativa sin fundamento o admisibilidad; motivo permitido y antecedentes válidos conservados. Impedimento no acredita que el Instructor no haya intervenido materialmente fuera de este registro.

No se otorgan permisos, modifica capacitación profesional, registra impartición o participación en Practica, acredita cumplimiento académico ni genera automáticamente obligación económica o retribución. Histórico permite interpretar función y contexto sin reconstruirlos desde etiquetas o condiciones actuales modificadas.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| RF-INS-001; RN-INS-001 | Participación de Instructor contextual |
| DOM-003 §§5.5, 5.6 y 5.6.1 | Especialización diferenciada; participación general ActaInstructor y función propia |
| DOM-003 §§5.6.2/5.6.3/5.7; §6.16 Participación del Instructor en ActividadTeorica | Atención individual, práctica y docencia efectivas separadas e independencia de contextos |
| RF-INS-002; RN-INS-002/003/004/005 | Capacitación, alcance y vigencia cuando resulten exigibles |
| CU-000 §9.5 bis; RN-SEG-001/004 | Gestor autorizado; función del dominio distinta de Rol |
| RN-AUD-001/002/003 | Histórico y trazabilidad contextual |
| DOM-003 §5.6.4; CU-009/011/014/021/045 | Fronteras organizativas, docentes y económicas |

DA-045 se justifica por contexto, función/admisibilidad, equivalencia y conservación. DS evaluado conforme a DS-000 §§5/6.1: no se confirma intercambio temporal adicional cuya representación aporte claridad suficiente; los controles y alternativas quedan delimitados en DA. Sin nuevo DS ni identificador reservado. Reevaluar ante colaboración directa de Instructor, comprobación externa interactiva o responsabilidades con mensajes significativos; ausencia de sistema externo no impide por sí sola un DS útil. UCD diferido a futura vista temática útil.

**Nombre UML:** Registrar la participación general de un Instructor en un Acta.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado registrar la participación general de un Instructor en un Acta y su función contextual, conservando fundamento e histórico sin atribuirle automáticamente participación en otras actividades, capacitación universal o permisos de seguridad.

**Association Gestor → Registrar la participación general de un Instructor en un Acta — Documentation exacta:**

> Gestor solicita y precisa el registro de una función general de Instructor en un Acta bajo autorización específica y recibe su alcance, sin que la participación conceda permisos o acredite intervención en todas las actividades.

## 8. Aceptación y estado

**Primera consolidación 2026-10-10:** CU-046, DA-045 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. No se declara cubierta toda gestión de Instructores o participación contextual.

Contraste material cerrado mediante imagen DA-045 — Registrar la participación general de un Instructor en un Acta.jpg y fav(20261010-214409).xmi: 22 nodos, dos particiones, 26 Control Flows, cinco Decision Nodes, dos Merge Nodes y diez guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Gestor contiene Inicio, solicitud y precisión de función general; Sistema conserva las demás responsabilidades. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Tres comunicaciones alcanzan Fin. Imagen y XMI revisados de forma complementaria; sin cambios materiales necesarios en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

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
Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: registrar función general de Instructor en Acta concreta. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo conforme a CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1 identifica Gestor autorizado para registro de participación general. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin intervención externa directa confirmada de Instructor. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Valoración, histórico y conservación son responsabilidades del Sistema, no Actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 distingue Persona, Instructor, Usuario, función contextual y autorización. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa preparación CU-009, recurso CU-011, Practica CU-014 y docencia CU-045. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | No crea un CU por función, hoja de Tipo o condición de capacitación. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No incorpora mantenimiento profesional, finalización o actividades independientes. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita participación general sustentada y legítima en Acta existente. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Gestor solicita registro o aporta novedad contextual compatible. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Acta e Instructor identificables y acceso verificable; autorización se comprueba en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena identificación, contexto, función, admisibilidad, equivalencia y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 recoge equivalencia, novedad compatible y ausencia de capacitación específica exigible. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 diferencia impedimento previo y fallo, parcialidad o indeterminación de conservación. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 distingue alcance conservado, límites e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Los tres resultados derivan de admisibilidad y conservación efectiva. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 refiere RN-INS, RN-SEG y RN-AUD desde DOM-002. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-INS-001 fundamenta participación; RF-INS-002 se aplica sólo cuando corresponda. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | No inventa PRC específico ni equipara registro con asignación o docencia. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | DOM-003 §§5.5–5.7 diferencia especialización y participaciones contextuales. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Auditoria complementa histórico funcional sin sustituirlo ni convertirse en Actor. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 comunica al Gestor alcance real y motivos permitidos, sin crear Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.95/26.96 y RF-INS-001 explican selección y existencia. |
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
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-045 justificado por contexto, función, equivalencia y conservación exigible. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS reevaluado conforme a DS-000 §§5/6.1 tras contraste material. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | No hay intercambio temporal adicional confirmado con valor suficiente para nuevo DS. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | No convierte cada concepto del texto en clase, Tipo o participante UML. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Gestor con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige crear o reutilizar el mismo Use Case y Association en futuras vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation CU/Association coincide en guía; DA coincide con imagen/XMI. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no es cambio de un CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice general actualizado a Consolidado, con pendiente material de futura vista diferenciado. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de primera consolidación 1.0. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Terminología canónica; códigos auxiliares fuera de nombres y Documentation UML. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin cuestión esencial abierta dentro del registro general delimitado. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad, función, contexto y fundamento conservados para evolución compatible. |
