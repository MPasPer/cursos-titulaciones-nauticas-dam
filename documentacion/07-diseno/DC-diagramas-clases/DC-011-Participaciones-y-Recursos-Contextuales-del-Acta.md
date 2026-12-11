# DC-011 — Participaciones y recursos contextuales del Acta

**Descripción:** Define ActaInstructor, AlumnoActaInstructor, ActaCentro, ActaBuque, Buque y sus contratos, relaciones y límites de interpretación.

**Entrega provisional para revisión del tutor — no definitiva.**

## Índice

1. [Alcance](#1-alcance)
2. [Referencias del diseño](#2-referencias-del-diseño)
3. [Clases y atributos](#3-clases-y-atributos)
4. [Asociaciones](#4-asociaciones)
5. [Contratos y restricciones](#5-contratos-y-restricciones)
6. [Descripción del diagrama](#6-descripción-del-diagrama)
7. [Alcance de verificación](#7-alcance-de-verificación)

| Campo | Valor |
|---|---|
| Identificador | DC-011 |
| Versión | 1.1 |
| Estado | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Fecha de creación | 2026-09-14 |
| Última revisión | 2026-11-19 |

## 1. Alcance

5 clases propias, 94 atributos y 23 asociaciones en el alcance de esta ficha. Las clases referenciadas mantienen su identidad y sus perfiles responsables. La definición documental distingue las condiciones funcionales de su implementación técnica.

## 2. Referencias del diseño

DOM-003 y DOM-004; CU-060, CU-088 y CU-096; DC-001, DC-002, DC-003, DC-021, DC-023, DC-024, DC-025, DC-026 y DC-032. Las referencias identifican dependencias del diseño; no implican que todas sus fichas formen parte de esta entrega.

## 3. Clases y atributos

### 3.1. ActaInstructor

**Paquete propietario:** Actas.

> Representa la participación general de un Instructor dentro del contexto de un Acta como responsabilidad relacional con información propia. Cada ActaInstructor vincula exactamente un Acta con exactamente un Instructor y puede conservar función, responsabilidad, Fechas, duración, observaciones y demás circunstancias necesarias para interpretar dicha participación. Conserva condiciones, fuentes, previsión y hechos de participación diferenciados, sin sustituir intervenciones de actividades concretas, horas recibidas por alumnos o autorización de seguridad.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| contexto_participacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| responsabilidad | string | 0..1 | — | — |
| es_responsable | boolean | 0..1 | — | — |
| horas_previstas | decimal | 0..1 | — | — |
| horas_realizadas | decimal | 0..1 | — | — |
| contexto_horas | string | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_participacion | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

**ActaInstructor.id**


   > Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**ReadOnly:** true.
**Identificación:** true.

**ActaInstructor.contexto_participacion**


   > Objeto y alcance de la participación general de este Instructor en esta Acta, con función y circunstancias interpretables. No sustituye atención individual o intervención en una actividad concreta.


**ActaInstructor.referencia_condiciones**


   > Referencia interpretable a las condiciones aplicables a esta participación o asignación, con sujeto, responsable, momento exigible y efecto cuando proceda. No sustituye su comprobación ni crea una FK.


**ActaInstructor.referencia_fuente**


   > Procedencia identificable de las condiciones, información y alcance conservados, suficiente para interpretar esta relación en su contexto. No demuestra por sí sola vigencia o admisibilidad para cualquier actividad.


**ActaInstructor.responsabilidad**


   > Contenido y límites de la responsabilidad asumida cuando corresponda, distinto de facultades de acceso y de haber impartido efectivamente una actividad.


**ActaInstructor.es_responsable**


   > Indica cuando esté determinado si esta participación asume la responsabilidad identificada por sus condiciones. Ausencia significa no determinado; no se impone un único responsable universal ni se concede autorización por marcarlo. Debe ser coherente con la función seleccionada.


**ActaInstructor.horas_previstas**


   > Horas propuestas para esta participación general, cuando exista una base de cálculo identificada. No horas realizadas, recibidas por cada alumno o remuneración.


**ActaInstructor.horas_realizadas**


   > Horas de participación general efectivamente sustentadas conforme al contexto de cómputo. No sumar automáticamente intervenciones teóricas, prácticas, tutorías o intervalos simultáneos ni sustituir horas individuales del alumno.


**ActaInstructor.contexto_horas**


   > Criterio, alcance y fuentes para interpretar las horas previstas o realizadas, incluyendo qué tareas se cuentan y cómo se evitan duplicidades. Es necesario cuando sin él el valor no pueda interpretarse; no implementa un cálculo ejecutado.


**ActaInstructor.fundamento_registro**


   > Fundamento suficiente de la participación y del alcance registrado. No acredita capacitación, realización, derecho económico o preparación suficiente del Acta por su sola existencia.


**ActaInstructor.limites_conservacion**


   > Alcance y límites conocidos de la información e historia conservadas de esta relación. Cambios posteriores no deben reinterpretar actuaciones anteriores; este campo no implementa por sí solo la recuperación de estados o periodos históricos.


**ActaInstructor.incidencias**


   > Incidencias pertinentes de esta relación y su contexto. No se extienden automáticamente a todos los participantes o actividades ni sustituyen decisiones de otros responsables.


**ActaInstructor.fechas_participacion**

**Único:** marcado — colección.

   > Colección derivada de Fechas cuyo único elemento asociado es esta relación, uso inicial 222917 para participación general del Instructor en el Acta. Cada Fecha conserva Tipo, fuente, precisión y contexto propios. Distingue previsión de hecho efectivo; no representa automáticamente ejecución docente, uso físico, horas recibidas o validez. No hereda las Fechas del Acta, Instructor, AlumnoActa, Centro o Buque.

**Derivado:** true.
**ReadOnly:** true.

**Códigos de Fecha — ActaInstructor.fechas_participacion:** uso/agrupador **222917**, padre explícito **220**.

| Código de Tipo de Fecha | Significado |
|---|---|
| 2229170001 | Asignación de la participación |
| 2229170002 | Inicio previsto de participación |
| 2229170003 | Fin previsto de participación |
| 2229170004 | Inicio efectivo de participación |
| 2229170005 | Fin efectivo de participación |

El grupo no es valor final ni Valor inicial de la colección. Seleccionar sólo hechos admisibles con fuente, contexto y precisión propios, sin una Fecha obligatoria de cada opción. No unicidad por Tipo, emparejamiento de episodios distintos o hora exacta inventada a partir de un día/mes.

**ActaInstructor.enlaces**

**Único:** marcado — colección.

   > Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

**Derivado:** true.
**ReadOnly:** true.

**ActaInstructor.observaciones**


   > Información complementaria pertinente de la relación, sin sustituir condiciones, fuentes, función, Fechas o fundamento.


**ActaInstructor.activo**


   > Disponibilidad operativa del registro ActaInstructor, inicialmente verdadera. No equivale a vigencia temporal, intervención efectivamente realizada, disponibilidad del recurso o aptitud para usarlo. Desactivar no elimina el histórico, informa deleted_at ni modifica otros registros en cascada.


**ActaInstructor.created_at**


   > Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**ReadOnly:** true.

**ActaInstructor.updated_at**


   > Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.


**ActaInstructor.deleted_at**


   > Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.


**Clasificación mediante asociaciones:** funcion — 211401. No añadir FK escalares a Tipo.


### 3.2. AlumnoActaInstructor

**Paquete propietario:** Actas.

> Representa la participación de un Instructor respecto de un AlumnoActa concreto como responsabilidad relacional con información propia. Cada AlumnoActaInstructor vincula exactamente un AlumnoActa con exactamente un Instructor y puede conservar función individual, seguimiento, tutoría, apoyo, evaluación, supervisión, Fechas, observaciones y demás circunstancias aplicables, sin requerir necesariamente ActaInstructor. Conserva condiciones, responsabilidad y contexto temporal propios; función y principalidad contextual no crean participación general, calificación o facultades de acceso.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| contexto_atencion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| responsabilidad | string | 0..1 | — | — |
| es_principal | boolean | 0..1 | — | — |
| contexto_seguimiento | string | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_atencion | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

**AlumnoActaInstructor.id**


   > Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**ReadOnly:** true.
**Identificación:** true.

**AlumnoActaInstructor.contexto_atencion**


   > Objeto y alcance de la atención individual de este Instructor a este AlumnoActa, distinguiendo seguimiento, tutoría, apoyo, evaluación u otra función pertinente. No exige por defecto participación general del Instructor en el Acta.


**AlumnoActaInstructor.referencia_condiciones**


   > Referencia interpretable a las condiciones aplicables a esta participación o asignación, con sujeto, responsable, momento exigible y efecto cuando proceda. No sustituye su comprobación ni crea una FK.


**AlumnoActaInstructor.referencia_fuente**


   > Procedencia identificable de las condiciones, información y alcance conservados, suficiente para interpretar esta relación en su contexto. No demuestra por sí sola vigencia o admisibilidad para cualquier actividad.


**AlumnoActaInstructor.responsabilidad**


   > Responsabilidad individual asumida y sus límites cuando exista. No equivale a un Resultado académico o permiso de acceso.


**AlumnoActaInstructor.es_principal**


   > Indica cuando esté determinado el carácter principal de esta atención individual en el ámbito definido por sus condiciones. No impone un principal universal o una dependencia de ActaInstructor; ausencia significa no determinado y debe ser coherente con función y responsabilidad.


**AlumnoActaInstructor.contexto_seguimiento**


   > Información pertinente para interpretar el seguimiento o atención, distinguiendo lo previsto de las actuaciones realmente conocidas. No sustituye hechos evaluativos o académicos propios, ni implanta un historial de actuaciones mediante texto.


**AlumnoActaInstructor.fundamento_registro**


   > Fundamento suficiente para conservar esta atención individual y su alcance. Capacitación y condiciones se comprueban para la función y momento correspondientes, sin trasladarlas por una asignación general distinta.


**AlumnoActaInstructor.limites_conservacion**


   > Alcance y límites conocidos de la información e historia conservadas de esta relación. Cambios posteriores no deben reinterpretar actuaciones anteriores; este campo no implementa por sí solo la recuperación de estados o periodos históricos.


**AlumnoActaInstructor.incidencias**


   > Incidencias pertinentes de esta relación y su contexto. No se extienden automáticamente a todos los participantes o actividades ni sustituyen decisiones de otros responsables.


**AlumnoActaInstructor.fechas_atencion**

**Único:** marcado — colección.

   > Colección derivada de Fechas cuyo único elemento asociado es esta relación, uso inicial 222918 para atención individual del Instructor al AlumnoActa. Cada Fecha conserva Tipo, fuente, precisión y contexto propios. Distingue previsión de hecho efectivo; no representa automáticamente ejecución docente, uso físico, horas recibidas o validez. No hereda las Fechas del Acta, Instructor, AlumnoActa, Centro o Buque.

**Derivado:** true.
**ReadOnly:** true.

**Códigos de Fecha — AlumnoActaInstructor.fechas_atencion:** uso/agrupador **222918**, padre explícito **220**.

| Código de Tipo de Fecha | Significado |
|---|---|
| 2229180001 | Asignación de atención individual |
| 2229180002 | Inicio previsto de atención |
| 2229180003 | Fin previsto de atención |
| 2229180004 | Inicio efectivo de atención |
| 2229180005 | Fin efectivo de atención |

El grupo no es valor final ni Valor inicial de la colección. Seleccionar sólo hechos admisibles con fuente, contexto y precisión propios, sin una Fecha obligatoria de cada opción. No unicidad por Tipo, emparejamiento de episodios distintos o hora exacta inventada a partir de un día/mes.

**AlumnoActaInstructor.enlaces**

**Único:** marcado — colección.

   > Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

**Derivado:** true.
**ReadOnly:** true.

**AlumnoActaInstructor.observaciones**


   > Información complementaria pertinente de la relación, sin sustituir condiciones, fuentes, función, Fechas o fundamento.


**AlumnoActaInstructor.activo**


   > Disponibilidad operativa del registro AlumnoActaInstructor, inicialmente verdadera. No equivale a vigencia temporal, intervención efectivamente realizada, disponibilidad del recurso o aptitud para usarlo. Desactivar no elimina el histórico, informa deleted_at ni modifica otros registros en cascada.


**AlumnoActaInstructor.created_at**


   > Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**ReadOnly:** true.

**AlumnoActaInstructor.updated_at**


   > Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.


**AlumnoActaInstructor.deleted_at**


   > Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.


**Clasificación mediante asociaciones:** funcion_individual — 211401. No añadir FK escalares a Tipo.


### 3.3. ActaCentro

**Paquete propietario:** Actas.

> Representa la participación contextual de un Centro dentro de un Acta como responsabilidad relacional con información propia. Cada ActaCentro vincula exactamente un Acta con exactamente un Centro y puede conservar la función desempeñada, Fechas, observaciones y demás circunstancias necesarias, manteniéndose separada de la adscripción organizativa Empresa–Centro. Cada registro conserva su función mediante Tipo; la función principal identifica el único Centro principal de cada Acta, sin booleano o referencia directa redundantes. Sus Fechas y condiciones no determinan por sí solas el lugar efectivo de una actividad.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| contexto_participacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| contexto_planificacion | string | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_participacion | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

**ActaCentro.id**


   > Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**ReadOnly:** true.
**Identificación:** true.

**ActaCentro.contexto_participacion**


   > Objeto y alcance de la participación funcional de este Centro en esta Acta. Un mismo Centro puede tener participaciones diferenciadas por función y contexto; no expresa su adscripción a una Empresa o ubicación efectiva de una actividad.


**ActaCentro.referencia_condiciones**


   > Referencia interpretable a las condiciones aplicables a esta participación o asignación, con sujeto, responsable, momento exigible y efecto cuando proceda. No sustituye su comprobación ni crea una FK.


**ActaCentro.referencia_fuente**


   > Procedencia identificable de las condiciones, información y alcance conservados, suficiente para interpretar esta relación en su contexto. No demuestra por sí sola vigencia o admisibilidad para cualquier actividad.


**ActaCentro.contexto_planificacion**


   > Previsiones organizativas de la participación cuando existan, diferenciadas de su confirmación o ejecución y de la ubicación real de cada práctica o examen.


**ActaCentro.fundamento_registro**


   > Fundamento suficiente de la participación funcional y condiciones conservadas. Centro principal se determina exclusivamente mediante la clasificación de esta relación; no por este texto, orden, adscripción o mera coincidencia física.


**ActaCentro.limites_conservacion**


   > Alcance y límites conocidos de la información e historia conservadas de esta relación. Cambios posteriores no deben reinterpretar actuaciones anteriores; este campo no implementa por sí solo la recuperación de estados o periodos históricos.


**ActaCentro.incidencias**


   > Incidencias pertinentes de esta relación y su contexto. No se extienden automáticamente a todos los participantes o actividades ni sustituyen decisiones de otros responsables.


**ActaCentro.fechas_participacion**

**Único:** marcado — colección.

   > Colección derivada de Fechas cuyo único elemento asociado es esta relación, uso inicial 222919 para participación funcional del Centro en el Acta. Cada Fecha conserva Tipo, fuente, precisión y contexto propios. Distingue previsión de hecho efectivo; no representa automáticamente ejecución docente, uso físico, horas recibidas o validez. No hereda las Fechas del Acta, Instructor, AlumnoActa, Centro o Buque.

**Derivado:** true.
**ReadOnly:** true.

**Códigos de Fecha — ActaCentro.fechas_participacion:** uso/agrupador **222919**, padre explícito **220**.

| Código de Tipo de Fecha | Significado |
|---|---|
| 2229190001 | Asignación de la participación |
| 2229190002 | Inicio previsto de participación |
| 2229190003 | Fin previsto de participación |
| 2229190004 | Inicio efectivo de participación |
| 2229190005 | Fin efectivo de participación |

El grupo no es valor final ni Valor inicial de la colección. Seleccionar sólo hechos admisibles con fuente, contexto y precisión propios, sin una Fecha obligatoria de cada opción. No unicidad por Tipo, emparejamiento de episodios distintos o hora exacta inventada a partir de un día/mes.

**ActaCentro.enlaces**

**Único:** marcado — colección.

   > Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

**Derivado:** true.
**ReadOnly:** true.

**ActaCentro.observaciones**


   > Información complementaria pertinente de la relación, sin sustituir condiciones, fuentes, función, Fechas o fundamento.


**ActaCentro.activo**


   > Disponibilidad operativa del registro ActaCentro, inicialmente verdadera. No equivale a vigencia temporal, intervención efectivamente realizada, disponibilidad del recurso o aptitud para usarlo. Desactivar no elimina el histórico, informa deleted_at ni modifica otros registros en cascada.


**ActaCentro.created_at**


   > Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**ReadOnly:** true.

**ActaCentro.updated_at**


   > Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.


**ActaCentro.deleted_at**


   > Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.


**Clasificación mediante asociaciones:** funcion — 211510. No añadir FK escalares a Tipo.


### 3.4. ActaBuque

**Paquete propietario:** Actas.

> Representa la asignación contextual de un Buque a un Acta durante un periodo y para una finalidad determinada. Cada ActaBuque vincula exactamente un Acta con exactamente un Buque y puede conservar finalidad, Fechas, Estado, condiciones, comprobaciones, observaciones y demás información propia de la asignación, sin implicar por sí sola utilización efectiva del Buque. Distingue el periodo completo de compromiso, condiciones y comprobaciones del uso considerado de la existencia de la asignación, la situación general del Buque y su utilización física efectiva.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| contexto_asignacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| contexto_compromiso | string | 1 | — | — |
| condiciones_utilizacion | string | 0..1 | — | — |
| referencia_comprobacion | string | 0..1 | — | — |
| fundamento_asignacion | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_asignacion | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

**ActaBuque.id**


   > Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**ReadOnly:** true.
**Identificación:** true.

**ActaBuque.contexto_asignacion**


   > Necesidad y finalidad para las que este Buque queda asignado a esta Acta, con alcance identificable. La asignación no acredita utilización efectiva o disponibilidad y adecuación para todo momento futuro.


**ActaBuque.referencia_condiciones**


   > Referencia interpretable a las condiciones aplicables a esta participación o asignación, con sujeto, responsable, momento exigible y efecto cuando proceda. No sustituye su comprobación ni crea una FK.


**ActaBuque.referencia_fuente**


   > Procedencia identificable de las condiciones, información y alcance conservados, suficiente para interpretar esta relación en su contexto. No demuestra por sí sola vigencia o admisibilidad para cualquier actividad.


**ActaBuque.contexto_compromiso**


   > Periodo y alcance completo de compromiso para el uso considerado, con referencia y precisión suficientes para comprobar las condiciones exigibles. Incluir preparación, traslados, utilización, regreso u otras fases sólo cuando las fuentes del caso lo requieran; no inventar duraciones o intervalos desconocidos.


**ActaBuque.condiciones_utilizacion**


   > Condiciones particulares del uso previsto y sus límites cuando requieran detalle propio. Deben distinguirse de características generales del Buque y comprobarse en los momentos funcionales exigidos.


**ActaBuque.referencia_comprobacion**


   > Referencia interpretable a la comprobación pertinente de activo, disponibilidad y adecuación, con actividad, función, periodo, fuentes, alcance y límites identificables. No es un resultado universal reutilizable, un vínculo técnico ya resuelto ni un booleano de validado.


**ActaBuque.fundamento_asignacion**


   > Fundamento suficiente de la asignación, condiciones y alcance conservados. Una respuesta favorable limitada o anterior no garantiza utilización futura ni autoriza omitir la revalidación que corresponda.


**ActaBuque.limites_conservacion**


   > Alcance y límites conocidos de la información e historia conservadas de esta relación. Cambios posteriores no deben reinterpretar actuaciones anteriores; este campo no implementa por sí solo la recuperación de estados o periodos históricos.


**ActaBuque.incidencias**


   > Incidencias pertinentes de esta relación y su contexto. No se extienden automáticamente a todos los participantes o actividades ni sustituyen decisiones de otros responsables.


**ActaBuque.fechas_asignacion**

**Único:** marcado — colección.

   > Colección derivada de Fechas cuyo único elemento asociado es esta relación, uso inicial 222920 para asignación contextual del Buque al Acta. Cada Fecha conserva Tipo, fuente, precisión y contexto propios. Distingue previsión de hecho efectivo; no representa automáticamente ejecución docente, uso físico, horas recibidas o validez. No hereda las Fechas del Acta, Instructor, AlumnoActa, Centro o Buque.

**Derivado:** true.
**ReadOnly:** true.

**Códigos de Fecha — ActaBuque.fechas_asignacion:** uso/agrupador **222920**, padre explícito **220**.

| Código de Tipo de Fecha | Significado |
|---|---|
| 2229200001 | Asignación del Buque |
| 2229200002 | Inicio del periodo asignado |
| 2229200003 | Fin del periodo asignado |
| 2229200004 | Finalización de la asignación |

El grupo no es valor final ni Valor inicial de la colección. Seleccionar sólo hechos admisibles con fuente, contexto y precisión propios, sin una Fecha obligatoria de cada opción. No unicidad por Tipo, emparejamiento de episodios distintos o hora exacta inventada a partir de un día/mes.

**ActaBuque.enlaces**

**Único:** marcado — colección.

   > Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

**Derivado:** true.
**ReadOnly:** true.

**ActaBuque.observaciones**


   > Información complementaria pertinente de la relación, sin sustituir condiciones, fuentes, función, Fechas o fundamento.


**ActaBuque.activo**


   > Disponibilidad operativa del registro ActaBuque, inicialmente verdadera. No equivale a vigencia temporal, intervención efectivamente realizada, disponibilidad del recurso o aptitud para usarlo. Desactivar no elimina el histórico, informa deleted_at ni modifica otros registros en cascada.


**ActaBuque.created_at**


   > Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**ReadOnly:** true.

**ActaBuque.updated_at**


   > Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.


**ActaBuque.deleted_at**


   > Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.


**Clasificación mediante asociaciones:** uso_previsto — 221000, estado_asignacion — 200021. No añadir FK escalares a Tipo.


### 3.5. Buque

**Paquete propietario:** RecursosLogistica.

> Representa una embarcación identificada dentro del dominio que puede participar como recurso en prácticas, Actas, desplazamientos u otras actividades permitidas. Su identidad y características propias se mantienen independientemente de sus asignaciones contextuales, bases, lugares de utilización o participaciones históricas. Conserva identidad, características, procedencia y clasificaciones contextuales conocidas. Su registro o categoría no acredita propiedad, disponibilidad o aptitud; Centro de referencia, base física, asignación y uso efectivo son responsabilidades diferentes.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| matricula | string | 0..1 | — | — |
| modelo | string | 0..1 | — | — |
| fabricante | string | 0..1 | — | — |
| eslora_metros | decimal | 0..1 | — | — |
| manga_metros | decimal | 0..1 | — | — |
| capacidad_personas | int | 0..1 | — | — |
| descripcion | string | 0..1 | — | — |
| referencia_identidad | string | 1 | — | — |
| contexto_recurso | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| contexto_equipamiento | string | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| telefonos | Telefono | 0..* | — | ReadOnly, Derived, Unique de colección |
| fechas_tecnicas | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

#### Buque.id

- **Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

- **ReadOnly:** true.
- **Identificación:** true.

#### Buque.codigo

- **Descripción:**

> Referencia funcional interna de la embarcación cuando exista, con ámbito interpretable. No matrícula oficial ni unicidad global impuesta.


#### Buque.nombre

- **Descripción:**

> Denominación legible de la embarcación. Su coincidencia con otra no demuestra identidad ni autoriza fusión o alta duplicada.


#### Buque.matricula

- **Descripción:**

> Matrícula o referencia oficial conocida de la embarcación, cuando exista y su significado y fuente estén determinados. No se exige universalmente ni acredita inscripción, titularidad o identidad inequívoca por sí sola.


#### Buque.modelo

- **Descripción:**

> Modelo conocido de la embarcación cuando sea pertinente. No confundir con naturaleza estructural o afirmar capacidades por la denominación.


#### Buque.fabricante

- **Descripción:**

> Fabricante conocido cuando proceda. No sustituye identidad del Buque, fuente de características o comprobación técnica.


#### Buque.eslora_metros

- **Descripción:**

> Eslora conocida expresada en metros con criterio de medida y procedencia interpretables. No se deduce del tipo o modelo ni se presume un límite normativo universal.


#### Buque.manga_metros

- **Descripción:**

> Manga conocida expresada en metros con criterio de medida y procedencia interpretables. No acredita por sí sola compatibilidad con transporte, remolque o instalación.


#### Buque.capacidad_personas

- **Descripción:**

> Capacidad de personas conocida conforme a fuente y condiciones identificadas. Debe distinguirse la capacidad declarada o autorizada del número efectivo de ocupantes; no se deduce de tipo, eslora o número de alumnos.


#### Buque.descripcion

- **Descripción:**

> Descripción complementaria de la embarcación y características pertinentes, sin sustituir identidad, condiciones o fuentes.


#### Buque.referencia_identidad

- **Descripción:**

> Referencia y contexto suficientes para distinguir la embarcación real y contrastar antecedentes autorizados. No exige matrícula, propietario o documento universales; nombre, ubicación o categoría coincidentes no bastan para reconocer identidad.


#### Buque.contexto_recurso

- **Descripción:**

> Ámbito y características pertinentes para interpretar esta identidad reutilizable como posible recurso. El alta no es inscripción oficial, autorización de uso, reserva, disponibilidad o aptitud universal.


#### Buque.referencia_condiciones

- **Descripción:**

> Referencia interpretable a las condiciones generales conocidas de la ficha y su alcance. Las condiciones aplicables a un uso deben determinarse para la actividad, función, periodo y momento correspondientes.


#### Buque.referencia_fuente

- **Descripción:**

> Procedencia identificable de la identidad y características registradas, con alcance y precisión suficientes para contrastarlas. No permite completar por analogía datos desconocidos ni acredita vigencia universal.


#### Buque.contexto_equipamiento

- **Descripción:**

> Contexto y límites de las categorías de equipamiento o áreas técnicas declaradas, cuando existan. Las asociaciones de clasificación no representan cantidades, unidades físicas, estado de cada equipo, inspecciones o cumplimiento; esas necesidades requieren diseño responsable antes de operar con ellas.


#### Buque.fundamento_registro

- **Descripción:**

> Fundamento suficiente del registro de identidad e información admitida, con alcance interpretable. No demuestra por sí solo disponibilidad, adecuación, propiedad o validación para ninguna actividad.


#### Buque.limites_conservacion

- **Descripción:**

> Alcance y límites conocidos de información e historia conservadas del Buque. La ficha actual no reescribe características usadas en hechos anteriores; texto, timestamps o Auditoria no implementan recuperación histórica suficiente.


#### Buque.incidencias

- **Descripción:**

> Incidencias generales conocidas de la embarcación, con alcance interpretable. No fabricar inactividad o aptitud por ausencia de incidencias ni sustituir comprobaciones particulares.


#### Buque.fechas_tecnicas

- **Único:** true.
- **Descripción:**

> Colección derivada de Fechas cuyo único elemento asociado es este Buque. Uso inicial 222600: última revisión, próxima revisión, mantenimiento, varada, seguro e ITB, sólo cuando consten con Tipo, fuente, precisión y significado propios. Una próxima revisión es previsión; una Fecha de seguro o ITB no demuestra por sí sola cobertura, resultado favorable o aptitud. No sustituye fechas de asignación, base o utilización.

- **Derivado:** true.
- **ReadOnly:** true.

**Uso existente 222600; padre explícito 220. Opciones iniciales:**

| Código funcional | Opción |
|---|---|
| 2226000001 | Última revisión |
| 2226000002 | Próxima revisión |
| 2226000003 | Mantenimiento |
| 2226000004 | Varada |
| 2226000005 | Seguro |
| 2226000006 | ITB |

Agrupador no seleccionable como valor final. Elegir sólo opciones admitidas para el contexto; no una instancia obligatoria por hoja o unicidad propietario/Tipo. Este perfil no acredita una carga de datos ejecutada.

#### Buque.enlaces

- **Único:** true.
- **Descripción:**

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

- **Derivado:** true.
- **ReadOnly:** true.

#### Buque.telefonos

- **Único:** true.
- **Descripción:**

> Colección derivada de Telefono cuyo único elemento asociado es este Buque, conforme al mecanismo transversal de contacto. Cada Telefono conserva número, extensión cuando corresponda y exactamente un Tipo funcional principal según el uso 130100, padre explícito 100. Opciones iniciales: 1301000001 Principal; 1301000002 Móvil; 1301000003 Fijo; 1301000004 Oficina; 1301000005 Emergencia; 1301000006 Fax, sólo cuando sean admitidas para el contexto del Buque. Permite varios números del mismo Tipo sin imponer un teléfono obligatorio, uno único por función o preferencia efectiva por la categoría Principal. Representa medios propios de contacto del recurso; no copia o reasigna los teléfonos personales de Instructor, Persona o personas de contacto, ni los generales de Empresa o Centro. La existencia del número no acredita titularidad, capacidad de canal, disponibilidad del Buque, aptitud o autorización para comunicarse. Los medios mantienen su pertenencia e histórico mediante las actuaciones responsables.

- **Derivado:** true.
- **ReadOnly:** true.

**Uso existente 130100; padre explícito 100. Opciones iniciales:**

| Código funcional | Opción |
|---|---|
| 1301000001 | Principal |
| 1301000002 | Móvil |
| 1301000003 | Fijo |
| 1301000004 | Oficina |
| 1301000005 | Emergencia |
| 1301000006 | Fax |

Agrupador no seleccionable como valor final. Elegir sólo opciones admitidas para el contexto; no una instancia obligatoria por hoja o unicidad propietario/Tipo. Este perfil no acredita una carga de datos ejecutada.

#### Buque.observaciones

- **Descripción:**

> Información complementaria pertinente de la embarcación. No sustituye fuente, identidad, condiciones, características o comprobaciones.


#### Buque.activo

- **Valor inicial:** true.
- **Descripción:**

> Disponibilidad operativa de la ficha del Buque, inicialmente verdadera para el registro admitido. No acredita por sí sola la condición funcional de activo exigible en cualquier momento, disponibilidad para un compromiso, adecuación, situación técnica o permiso de uso. Desactivar no borra historia, informa deleted_at ni termina asignaciones en cascada.


#### Buque.created_at

- **Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

- **ReadOnly:** true.

#### Buque.updated_at

- **Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.


#### Buque.deleted_at

- **Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.


## 4. Asociaciones

Los roles y multiplicidades se indican junto a la clase del extremo.

### 4.1. instructoresActa

**Nombre de asociación:** `instructoresActa`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Acta | acta | 1 |
| ActaInstructor | participaciones_instructores | 0..* |

**Descripción:**

> Relaciona un Acta con las participaciones generales de Instructores producidas en su contexto. Cada ActaInstructor pertenece exactamente a un Acta y un Acta puede disponer de cero o múltiples participaciones generales de Instructor.


### 4.2. instructorActa

**Nombre de asociación:** `instructorActa`. **Propietario:** Personas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Instructor | instructor | 1 |
| ActaInstructor | participaciones_actas | 0..* |

**Descripción:**

> Relaciona un Instructor con sus participaciones generales en Actas. Cada ActaInstructor corresponde exactamente a un Instructor y un Instructor puede conservar cero o múltiples participaciones en diferentes Actas.


### 4.3. atencionesAlumno

**Nombre de asociación:** `atencionesAlumno`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoActa | alumno_acta | 1 |
| AlumnoActaInstructor | atenciones_instructores | 0..* |

**Descripción:**

> Relaciona un AlumnoActa con las participaciones individualizadas de Instructor producidas en su contexto. Cada AlumnoActaInstructor pertenece exactamente a un AlumnoActa y un AlumnoActa puede disponer de cero o múltiples participaciones individualizadas.


### 4.4. instructorAlumno

**Nombre de asociación:** `instructorAlumno`. **Propietario:** Personas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Instructor | instructor | 1 |
| AlumnoActaInstructor | atenciones_individuales | 0..* |

**Descripción:**

> Relaciona un Instructor con sus participaciones respecto de AlumnoActa concretos. Cada AlumnoActaInstructor corresponde exactamente a un Instructor y un Instructor puede conservar cero o múltiples participaciones individualizadas.


### 4.5. centrosActa

**Nombre de asociación:** `centrosActa`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Acta | acta | 1 |
| ActaCentro | centros_participantes | 0..* |

**Descripción:**

> Relaciona un Acta con las participaciones contextuales de Centros. Cada ActaCentro pertenece exactamente a un Acta y un Acta puede disponer de cero o múltiples participaciones de Centro con funciones diferenciadas.
>
> Restricción funcional exacta:
> Toda Acta debe disponer exactamente de un ActaCentro cuya función sea Centro principal. Esta obligatoriedad es una restricción sobre la clasificación funcional de los ActaCentro del Acta y no modifica las multiplicidades generales Acta 1 — 0..* ActaCentro ni crea una asociación directa Acta — Centro.


### 4.6. centroParticipante

**Nombre de asociación:** `centroParticipante`. **Propietario:** Organizacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Centro | centro | 1 |
| ActaCentro | participaciones_actas | 0..* |

**Descripción:**

> Relaciona un Centro con sus participaciones contextuales en Actas. Cada ActaCentro corresponde exactamente a un Centro y un Centro puede conservar cero o múltiples participaciones en distintas Actas.


### 4.7. buquesActa

**Nombre de asociación:** `buquesActa`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Acta | acta | 1 |
| ActaBuque | buques_asignados | 0..* |

**Descripción:**

> Relaciona un Acta con las asignaciones contextuales de Buques. Cada ActaBuque pertenece exactamente a un Acta y un Acta puede disponer de cero o múltiples asignaciones de Buque.


### 4.8. buqueAsignado

**Nombre de asociación:** `buqueAsignado`. **Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Buque | buque | 1 |
| ActaBuque | asignaciones_actas | 0..* |

**Descripción:**

> Relaciona un Buque con sus asignaciones contextuales a Actas. Cada ActaBuque corresponde exactamente a un Buque y un Buque puede conservar cero o múltiples asignaciones a lo largo del tiempo.


### 4.9. funcion

**Nombre de asociación:** `funcion`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | funcion | 0..1 |
| ActaInstructor | participaciones_generales_por_funcion | 0..* |

**Descripción:**

> Clasifica ActaInstructor por funcion mediante Tipo, con uso inicial 211401 y selección contextual admisible. La ausencia no selecciona valor por defecto ni convierte información desconocida en un hecho negativo. No acredita por etiqueta facultad de acceso, disponibilidad, cumplimiento o utilización efectiva.

**Uso inicial: 211401. Opciones junto a esta asociación:**

| Código de Tipo | Nombre y significado contextual |
|---|---|
| 2114010001 | principal |
| 2114010002 | coordinador |
| 2114010003 | evaluador |
| 2114010004 | auxiliar |
| 2114010005 | tutor |
| 2114010006 | colaborador |
| 2114010007 | seguimiento |
| 2114010008 | supervision |
| 2114010009 | responsabilidad_individual |

**Selección general inicial:** principal, coordinador, colaborador y auxiliar/apoyo cuando correspondan. Evaluador/tutor u otras funciones sólo si describen una responsabilidad general real admitida; no trasladar automáticamente una función individual, especialidad 211400 o intervención concreta.

### 4.10. funcionIndividual

**Nombre de asociación:** `funcionIndividual`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | funcion_individual | 0..1 |
| AlumnoActaInstructor | atenciones_por_funcion | 0..* |

**Descripción:**

> Clasifica AlumnoActaInstructor por funcion_individual mediante Tipo, con uso inicial 211401 y selección contextual admisible. La ausencia no selecciona valor por defecto ni convierte información desconocida en un hecho negativo. No acredita por etiqueta facultad de acceso, disponibilidad, cumplimiento o utilización efectiva.

**Uso inicial: 211401. Opciones junto a esta asociación:**

| Código de Tipo | Nombre y significado contextual |
|---|---|
| 2114010001 | principal |
| 2114010002 | coordinador |
| 2114010003 | evaluador |
| 2114010004 | auxiliar |
| 2114010005 | tutor |
| 2114010006 | colaborador |
| 2114010007 | seguimiento |
| 2114010008 | supervision |
| 2114010009 | responsabilidad_individual |

**Selección individual inicial:** seguimiento, tutor, auxiliar/apoyo, evaluador, supervisión y responsabilidad individual según necesidad. No seleccionarlos todos por defecto ni exigir participación general. Los valores de coordinación/general sólo se admiten si una condición particular los justifica; el grupo compartido no concede admisibilidad universal.

### 4.11. funcion

**Nombre de asociación:** `funcion`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | funcion | 1 |
| ActaCentro | participaciones_centros_por_funcion | 0..* |

**Descripción:**

> Clasifica ActaCentro por funcion mediante Tipo, con uso inicial 211510 y selección contextual admisible. Cada registro conserva una función para interpretar su participación. No acredita por etiqueta facultad de acceso, disponibilidad, cumplimiento o utilización efectiva.

**Uso inicial: 211510. Opciones junto a esta asociación:**

| Código de Tipo | Nombre y significado contextual |
|---|---|
| 2115100001 | organizador |
| 2115100002 | impartidor |
| 2115100003 | administrativo |
| 2115100004 | colaborador |
| 2115100005 | puerto_base |
| 2115100006 | referencia |
| 2115100007 | principal |

**Principalidad:** 2115100007 identifica Centro principal. 2115100005 puerto_base se conserva como referencia histórica de función logística y no se admite en este selector de participación académica; no sustituye BuqueBase. Referencia, organizador o impartidor no significan principal automáticamente.

### 4.12. usoPrevisto

**Nombre de asociación:** `usoPrevisto`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | uso_previsto | 0..1 |
| ActaBuque | asignaciones_buque_por_uso | 0..* |

**Descripción:**

> Clasifica ActaBuque por uso_previsto mediante Tipo, con uso inicial 221000 y selección contextual admisible. La ausencia no selecciona valor por defecto ni convierte información desconocida en un hecho negativo. No acredita por etiqueta facultad de acceso, disponibilidad, cumplimiento o utilización efectiva.

**Uso inicial: 221000. Opciones junto a esta asociación:**

| Código de Tipo | Nombre y significado contextual |
|---|---|
| 2210000001 | principal |
| 2210000002 | apoyo |
| 2210000003 | practica |
| 2210000004 | seguridad |
| 2210000005 | reserva |

### 4.13. estadoAsignacion

**Nombre de asociación:** `estadoAsignacion`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | estado_asignacion | 0..1 |
| ActaBuque | asignaciones_buque_por_estado | 0..* |

**Descripción:**

> Clasifica ActaBuque por estado_asignacion mediante Tipo, con uso inicial 200021 y selección contextual admisible. La ausencia no selecciona valor por defecto ni convierte información desconocida en un hecho negativo. No acredita por etiqueta facultad de acceso, disponibilidad, cumplimiento o utilización efectiva.

**Uso inicial: 200021. Opciones junto a esta asociación:**

| Código de Tipo | Nombre y significado contextual |
|---|---|
| 2000210001 | asignada |
| 2000210002 | finalizada |
| 2000210003 | sustituida |

**Estado de la relación:** asignada significa asignación establecida en su alcance; finalizada conserva su terminación; sustituida identifica una asignación reemplazada con procedencia recuperable. No dato inicial automático, transición ejecutada, borrado, confirmación de disponibilidad o ejecución efectiva. Una mera propuesta no confirmada no se registra como asignación establecida por esta etiqueta.

### 4.14. tipoBuque

**Nombre de asociación:** `tipoBuque`. **Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | tipo_buque | 0..1 |
| Buque | buques_por_tipo_buque | 0..* |

**Descripción:**

> Clasifica Buque por tipo_buque mediante Tipo, con uso inicial 301000 y selección contextual admisible. La ausencia no selecciona valor por defecto ni convierte información desconocida en un hecho negativo. No acredita por etiqueta facultad de acceso, disponibilidad, cumplimiento o utilización efectiva.

**Uso inicial: 301000. Opciones junto a esta asociación:**

| Código de Tipo | Nombre y significado contextual |
|---|---|
| 3010000001 | velero |
| 3010000002 | lancha_motora |
| 3010000003 | catamaran |
| 3010000004 | yate |
| 3010000005 | neumatica |
| 3010000006 | auxiliar |

### 4.15. usoDescriptivo

**Nombre de asociación:** `usoDescriptivo`. **Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | uso_descriptivo | 0..1 |
| Buque | buques_por_uso_descriptivo | 0..* |

**Descripción:**

> Clasifica Buque por uso_descriptivo mediante Tipo, con uso inicial 301001 y selección contextual admisible. La ausencia no selecciona valor por defecto ni convierte información desconocida en un hecho negativo. No acredita por etiqueta facultad de acceso, disponibilidad, cumplimiento o utilización efectiva.

**Uso inicial: 301001. Opciones junto a esta asociación:**

| Código de Tipo | Nombre y significado contextual |
|---|---|
| 3010010001 | escuela |
| 3010010002 | competicion |
| 3010010003 | recreo |
| 3010010004 | profesional |

### 4.16. propulsion

**Nombre de asociación:** `propulsion`. **Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | propulsion | 0..1 |
| Buque | buques_por_propulsion | 0..* |

**Descripción:**

> Clasifica Buque por propulsion mediante Tipo, con uso inicial 301100 y selección contextual admisible. La ausencia no selecciona valor por defecto ni convierte información desconocida en un hecho negativo. No acredita por etiqueta facultad de acceso, disponibilidad, cumplimiento o utilización efectiva.

**Uso inicial: 301100. Opciones junto a esta asociación:**

| Código de Tipo | Nombre y significado contextual |
|---|---|
| 3011000001 | vela |
| 3011000002 | motor_diesel |
| 3011000003 | motor_gasolina |
| 3011000004 | electrico |
| 3011000005 | hibrido |
| 3011000006 | mixto_vela_motor |

### 4.17. estadoOperativo

**Nombre de asociación:** `estadoOperativo`. **Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | estado_operativo | 0..1 |
| Buque | buques_por_estado_operativo | 0..* |

**Descripción:**

> Clasifica Buque por estado_operativo mediante Tipo, con uso inicial 304000 y selección contextual admisible. La ausencia no selecciona valor por defecto ni convierte información desconocida en un hecho negativo. No acredita por etiqueta facultad de acceso, disponibilidad, cumplimiento o utilización efectiva.

**Uso inicial: 304000. Opciones junto a esta asociación:**

| Código de Tipo | Nombre y significado contextual |
|---|---|
| 3040000001 | operativo |
| 3040000002 | mantenimiento |
| 3040000003 | averiado |
| 3040000004 | baja_temporal |
| 3040000005 | retirado |

### 4.18. equipamientoSeguridad

**Nombre de asociación:** `equipamientoSeguridad`. **Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | equipamiento_seguridad | 0..* |
| Buque | buques_por_equipamiento_seguridad | 0..* |

**Descripción:**

> Clasifica Buque por equipamiento_seguridad mediante Tipo, con uso inicial 302000 y selección contextual admisible. La ausencia no selecciona valor por defecto ni convierte información desconocida en un hecho negativo. No acredita por etiqueta facultad de acceso, disponibilidad, cumplimiento o utilización efectiva. Conserva categorías descriptivas, sin generar unidades físicas, inventario, cantidades o mantenimiento ejecutado.

**Uso inicial: 302000. Opciones junto a esta asociación:**

| Código de Tipo | Nombre y significado contextual |
|---|---|
| 3020000001 | chalecos_salvavidas |
| 3020000002 | aros_salvavidas |
| 3020000003 | bengalas |
| 3020000004 | extintor |
| 3020000005 | botiquin |
| 3020000006 | balsa_salvavidas |
| 3020000007 | reflector_radar |

Cada selección representa una categoría declarada, no unidades físicas, cantidades, existencia comprobada o condición de un equipo.

### 4.19. equipamientoNavegacion

**Nombre de asociación:** `equipamientoNavegacion`. **Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | equipamiento_navegacion | 0..* |
| Buque | buques_por_equipamiento_navegacion | 0..* |

**Descripción:**

> Clasifica Buque por equipamiento_navegacion mediante Tipo, con uso inicial 302001 y selección contextual admisible. La ausencia no selecciona valor por defecto ni convierte información desconocida en un hecho negativo. No acredita por etiqueta facultad de acceso, disponibilidad, cumplimiento o utilización efectiva. Conserva categorías descriptivas, sin generar unidades físicas, inventario, cantidades o mantenimiento ejecutado.

**Uso inicial: 302001. Opciones junto a esta asociación:**

| Código de Tipo | Nombre y significado contextual |
|---|---|
| 3020010001 | gps |
| 3020010002 | vhf |
| 3020010003 | radar |
| 3020010004 | ais |
| 3020010005 | sonda |
| 3020010006 | compas |
| 3020010007 | cartas_nauticas |

Cada selección representa una categoría declarada, no unidades físicas, cantidades, existencia comprobada o condición de un equipo.

### 4.20. equipamientoFondeo

**Nombre de asociación:** `equipamientoFondeo`. **Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | equipamiento_fondeo | 0..* |
| Buque | buques_por_equipamiento_fondeo | 0..* |

**Descripción:**

> Clasifica Buque por equipamiento_fondeo mediante Tipo, con uso inicial 302002 y selección contextual admisible. La ausencia no selecciona valor por defecto ni convierte información desconocida en un hecho negativo. No acredita por etiqueta facultad de acceso, disponibilidad, cumplimiento o utilización efectiva. Conserva categorías descriptivas, sin generar unidades físicas, inventario, cantidades o mantenimiento ejecutado.

**Uso inicial: 302002. Opciones junto a esta asociación:**

| Código de Tipo | Nombre y significado contextual |
|---|---|
| 3020020001 | ancla_principal |
| 3020020002 | ancla_auxiliar |
| 3020020003 | cabo_fondeo |
| 3020020004 | cadena_fondeo |

Cada selección representa una categoría declarada, no unidades físicas, cantidades, existencia comprobada o condición de un equipo.

### 4.21. equipamientoAdicional

**Nombre de asociación:** `equipamientoAdicional`. **Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | equipamiento_adicional | 0..* |
| Buque | buques_por_equipamiento_adicional | 0..* |

**Descripción:**

> Clasifica Buque por equipamiento_adicional mediante Tipo, con uso inicial 302100 y selección contextual admisible. La ausencia no selecciona valor por defecto ni convierte información desconocida en un hecho negativo. No acredita por etiqueta facultad de acceso, disponibilidad, cumplimiento o utilización efectiva. Conserva categorías descriptivas, sin generar unidades físicas, inventario, cantidades o mantenimiento ejecutado.

**Uso inicial: 302100. Opciones junto a esta asociación:**

| Código de Tipo | Nombre y significado contextual |
|---|---|
| 3021000001 | piloto_automatico |
| 3021000002 | molinete_electrico |
| 3021000003 | furling_velas |
| 3021000004 | winches_electricos |
| 3021000005 | generador |

Cada selección representa una categoría declarada, no unidades físicas, cantidades, existencia comprobada o condición de un equipo.

### 4.22. areasTecnicas

**Nombre de asociación:** `areasTecnicas`. **Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | areas_tecnicas | 0..* |
| Buque | buques_por_areas_tecnicas | 0..* |

**Descripción:**

> Clasifica Buque por areas_tecnicas mediante Tipo, con uso inicial 303100 y selección contextual admisible. La ausencia no selecciona valor por defecto ni convierte información desconocida en un hecho negativo. No acredita por etiqueta facultad de acceso, disponibilidad, cumplimiento o utilización efectiva. Conserva categorías descriptivas, sin generar unidades físicas, inventario, cantidades o mantenimiento ejecutado.

**Uso inicial: 303100. Opciones junto a esta asociación:**

| Código de Tipo | Nombre y significado contextual |
|---|---|
| 3031000001 | casco |
| 3031000002 | motor |
| 3031000003 | velas |
| 3031000004 | aparejo |
| 3031000005 | electrica |
| 3031000006 | electronica |
| 3031000007 | fontaneria |
| 3031000008 | gobierno_timon |

Cada selección representa una categoría declarada, no unidades físicas, cantidades, existencia comprobada o condición de un equipo.

### 4.23. centroReferencia

**Nombre de asociación:** `centroReferencia`. **Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Centro | centro_referencia | 0..1 |
| Buque | buques_referenciados | 0..* |

**Descripción:**

> Relaciona opcionalmente un Buque con su único Centro de referencia organizativa actual. Cada Buque puede tener cero o un Centro de referencia y un Centro puede ser referencia de cero o múltiples Buques. No representa propiedad, amarre o base física, disponibilidad, asignación o utilización efectiva. La ausencia conocida se distingue del desconocimiento y los cambios deben conservar el contexto histórico pertinente sin reinterpretar hechos anteriores.

Los agrupadores no son valores finales, ni se impone nivel 5 o profundidad por longitud del código. Opciones distintas pueden compartir denominación en ramas diferentes con identidad contextual propia. Función no equivale a Rol/Permiso, capacitación del Instructor, obligación normativa o disponibilidad de recurso. El catálogo inicial es ampliable conforme a DC-031/Configuracion y reglas responsables, sin hardcode por opción. Ausencia de clasificación no selecciona una categoría ni demuestra un estado negativo. La función de ActaCentro es 1 porque constituye el significado de cada participación; el resto de clasificadores singulares es 0..1 contextual, sin importar obligatoriedad histórica universal.

## 5. Contratos y restricciones

### 5.1. Participaciones y recurso

#### Identidad y conservación

Cada participación/asignación mantiene identidad propia y los extremos de la base. ActaInstructor no sustituye AlumnoActaInstructor, ActividadTeoricaInstructor o ActaPracticaInstructor. La atención individual no requiere participación general salvo condición específica, y no se crea vínculo obligatorio entre ambas. Un mismo Instructor/Centro/Buque puede tener relaciones distintas por función, periodo o contexto: no UK universal por pareja de extremos ni duplicidad por simple coincidencia de nombres. La equivalencia y admisibilidad deben resolverse antes de operaciones.

La ficha actual, activo, timestamps, enlaces o Auditoria no conservan por sí solos qué función, condiciones, capacidad, periodo y características sustentaron una actuación anterior. Se requiere representación recuperable de cambios y validadores antes de operaciones dependientes. Desactivar una relación no desactiva Acta, AlumnoActa, Instructor, Centro o Buque, ni elimina hechos académicos; terminar el periodo no informa deleted_at automáticamente. La disponibilidad operativa del registro se distingue de vigencia funcional, validez de asignación y condición de activo suficiente para un uso.

#### Instructor, responsabilidad y horas

Funcion de participación, papel de Instructor, especialidad/capacitación y facultad de acceso son dimensiones distintas. es_responsable y es_principal conservan información contextual conocida, sin crear unicidad universal ni copiarse desde la condición general de Instructor. Deben ser coherentes con función y responsabilidad: no principal y false responsable cuando ambos describan precisamente la misma responsabilidad. Un bool ausente no significa false. Ninguno acredita intervención o autorización; si una condición exige capacitación, comprobarla para función y momentos pertinentes.

Horas previstas y realizadas de ActaInstructor describen sólo el trabajo general definido por contexto_horas. No suma automática de teoría, prácticas, tutorías, tiempos simultáneos, horas-persona u horas recibidas por alumnos; no genera retribución. Sólo valores sustentados no negativos y criterio de cómputo suficiente. Más horas realizadas que previstas no constituye por sí mismo una infracción o regla de máximo: conserva el hecho y su contexto. No calcular pendientes por resta y truncado a cero sin contrato responsable. AlumnoActaInstructor no recibe una duración académica por analogía, ni una función evaluadora crea por sí sola un Resultado.

#### Centro principal y funciones

Cada Acta debe disponer exactamente de un ActaCentro clasificado como principal, función 2115100007. Es una restricción del conjunto, sin cambiar las multiplicidades troncales 1/0..*. No añadir es_principal en ActaCentro o referencia directa Acta–Centro. Un Centro puede desempeñar varias funciones mediante participaciones distintas; principal no se deduce de ser organizador, referencia, propiedad de Empresa u orden de creación. Durante preparación, una carencia sigue siendo pendiente: no declarar conforme la exigencia antes de materializar la relación responsable. No crear Centro ficticio o principal adicional para resolverla.

Puerto base histórico no define Centro principal ni ubicación actual del Buque. Centro de referencia organizativo de Buque, BuqueBase y localización efectiva de prácticas/examen conservan responsabilidades propias; no reasignarlos por cambiar la función de ActaCentro. Un Centro puede participar aunque no pertenezca a la Empresa responsable si las reglas lo admiten. El perfil no crea, elimina o reasigna Empresas/Centros automáticamente.

#### Asignación de Buque y comprobación de uso

ActaBuque expresa asignación para una finalidad y periodo, sin utilización física efectiva. referencia_comprobacion identifica la comprobación pertinente y su alcance, no crea una clase universal de validación ni resuelve su integridad con texto. CU-096 diferencia condición funcional de activo, disponibilidad para todo el compromiso y adecuación de uso; una conclusión limitada o antigua no acredita respuesta integral favorable. La fecha de consulta no sustituye los momentos exigibles. Revalidar antes de aplicar cuando cambien hechos esenciales; ausencia de conflicto conocido no demuestra disponibilidad suficiente.

Considerar preparación, traslados, uso, regreso o reacondicionamiento sólo cuando las fuentes los hagan exigibles; no inventar duración o margen para completar un intervalo. Solape temporal sólo se interpreta con mismo Buque, función, compromiso, precisión y condiciones compatibles: no bloquear universalmente por cualquier solape ni dar por disponible porque falte fin conocido. La ejecución de esos controles y la conservación de la comprobación requieren fase propia antes de operar. Finalizar/sustituir conserva periodo y causa, no borra la asignación ni modifica automáticamente planificación, Desplazamiento o práctica. Estado de asignación es distinto de estado_operativo de Buque y de activo de cualquiera de los registros.

#### Buque: ficha, clasificación y equipamiento

La identidad existe independientemente de Acta, Instructor, Centro o base. CU-088 distingue alta nueva de reconocimiento inequívoco del existente, sin duplicar por antecedentes incompletos o modificar otro registro para forzar coincidencia. Matrícula, propiedad, modelo o nombre no acreditan por sí solos identidad. No matrícula, propietario, documento, Centro, contacto o base universales. Código/matrícula sin UK global impuesta; identidad/equivalencia se concretan antes de alta ejecutable.

Eslora y manga se expresan en metros, con fuente y criterio de medida; capacidad_personas requiere naturaleza/condiciones de capacidad interpretables. Valores conocidos no negativos; desconocido no se transforma en cero. No capacidad admisible, equipo exigido o compatibilidad legal deducidos de una categoría. Uso descriptivo del Buque no equivale a uso_previsto de una asignación. Naturaleza estructural conserva categorías históricas mixtas como repertorio inicial: elegir la pertinente sin afirmar que una sola hoja describe todas las dimensiones.

Equipamiento de seguridad/navegación/fondeo/adicional y áreas técnicas son conjuntos de categorías declaradas en la ficha, sin crear unidades físicas, cantidades, verificaciones, certificados o tareas de mantenimiento. El nombre histórico obligatorio del grupo no obliga a todas las embarcaciones. Si una condición exige probar un equipo concreto, cantidad, estado, revisión o cobertura, deberá diseñarse y conservarse la evidencia contextual responsable; estas asociaciones o contexto_equipamiento no lo implementan. No declarar aptitud por tener seleccionadas las hojas. Modalidad de mantenimiento 303000 sigue en reserva; no entidad o procedimiento inventado.

La relación organizativa Buque–Centro es opcional y singular, distinta de amarre y propiedad. BuqueBase/DC-021 conserva evolución de base, DC-023 compatibilidades potenciales y DC-024 desplazamiento y uso logístico. No se incorporan a la ficha como FK o campos de texto sustitutos. Los cuatro vínculos externos de los elementos del bloque se conservan tal como están; no se detallan sus clases propietarias por arrastre.

#### Fecha, precisión y hechos

Cada colección Fecha conserva hechos propios mediante DC-018, con código de uso, padre explícito y hojas junto a su ficha. Fechas previstas no prueban participación o uso efectivos. Inicio/fin de una participación o periodo asignado no son horas de clase ni horas reconocidas. Comparar límites sólo si su significado, episodio, precisión y contexto son compatibles; no unir comienzos y fines de hechos distintos ni imponer hora a una Fecha parcial. No herencia temporal desde Acta o desde la ficha del recurso.

222917/222918/222919 distinguen participación general, atención individual y Centro; el histórico usaba 222900 genérico o 222700 de la ficha de Instructor. No reutilizar esos códigos como si fueran el nuevo uso. 222920 conserva asignación y periodo del Buque sin representar utilización. 222600 conserva Fechas técnicas conocidas de Buque; última/próxima revisión, seguro o ITB no aportan por sí solos resultado favorable, cobertura, vigencia o aptitud. Mantenimiento, documentos y bases tienen responsabilidad propia, sin añadir procedimientos o obligaciones por un código.

#### Antes de operaciones y cierre

No operaciones UML, CRUD, permisos, código, datos, migraciones o validadores declarados ejecutados. Antes de actuaciones dependientes resolver identidad/equivalencia, principalidad de Centro, coherencia de funciones/booleanos y cómputo de horas, selección contextual, representación recuperable de cambios/periodos, referencias verificables de comprobaciones, y las evidencias técnicas necesarias para un uso. Las reservas se registran expresamente; no declarar terminada la automatización de recursos por construir este perfil delimitado.

### 5.2. Contacto de Buque

Cada Telefono tiene un único elemento asociado y exactamente un Tipo funcional principal, sin fijar un número máximo o uno por función. Puede haber varios móviles o destinos del mismo Tipo en este Buque si su contexto lo admite. Compartir un valor con otro propietario no significa compartir la misma instancia o reasignarla; no UK global por número o por propietario/Tipo. Número y extensión conservan texto/contexto pertinentes conforme a DC-025; la colección derivada no se edita como un escalar.

ReadOnly sólo afecta a la consulta derivada, no impide actuaciones autorizadas sobre Telefono. Un Usuario con permiso y ámbito efectivos puede mantenerlo; no restricción universal al Gestor. Desactivar un teléfono conserva pertenencia y usos históricos, sin desactivar Buque o cambiar automáticamente otros contactos. La consulta ordinaria respeta disponibilidad según el mecanismo; el histórico conserva el acceso autorizado y el destino realmente usado en las comunicaciones.

El medio de contacto propio de Buque se diferencia del teléfono personal del Instructor, una Persona que atiende una actividad o la centralita general de Empresa/Centro. Si se necesita contactar con una Persona se utiliza su identidad y sus medios, sin copiarlos a Buque para suplir la relación funcional. PersonaContacto admite inicialmente Empresa/Centro; Buque no se incorpora a ese registro por analogía. Tampoco se añaden Direccion o Email a Buque, nuevas frecuencias/canales de radio, un contacto obligatorio o un catálogo nuevo por esta preparación.

La clase sigue diferenciando Centro de referencia organizativa, base física, compatibilidad, disponibilidad, asignación y uso efectivo. Un teléfono registrado o la etiqueta de Tipo no acreditan disponibilidad, aptitud, propiedad, emergencia atendida, capacidad de canal, consentimiento o autorización para contactar. Las preferencias y la selección del medio efectivo mantienen su mecanismo y contexto; Principal no significa preferido universal. No sincronizar medios de Persona u organización al asignar Buque a un Acta.

La temporalidad de revisión/mantenimiento/seguro/ITB sigue en fechas_tecnicas, uso 222600 padre 220, con las seis opciones junto a la colección. No nuevas Fechas o códigos por añadir telefonos, no usar created_at como fecha funcional ni interpretar una próxima revisión como revisión realizada o fecha de seguro como cobertura probada. Enlace conserva su responsabilidad documental; no cambio por el nombre localizacion o por compartir URL.

Antes de operaciones dependientes se concretan y comprueban discriminadores admitidos, existencia/pertenencia, autorización, equivalencia contextual, selección de medios y conservación recuperable de los usos. Las colecciones UML no implementan esos mecanismos por sí solas. Se mantienen las responsabilidades de DC-025/DC-026, el histórico del recurso y la consulta de Auditoria exclusiva del Administrador del Sistema en ámbito autorizado. Sin código, proveedor externo, SQL/ORM, FK/índices o reglas físicas nuevos.

## 6. Descripción del diagrama

> Vista del perfil de participaciones generales e individuales del Instructor, participación funcional de Centro y asignación contextual de Buque al Acta, con identidad reutilizable del Buque y clasificación por Tipo. Distingue condiciones, Fechas, planificación, asignación, disponibilidad, adecuación y utilización efectiva; conserva la independencia de las participaciones y no decide persistencia o cálculos académicos/económicos.

## 7. Alcance de verificación

Contraste con `cursos.xmi` del 19 de noviembre de 2026: 5 clases, 94 atributos propios y 23 asociaciones del alcance. Coinciden los nombres, tipos, multiplicidades y descripciones de los atributos; las asociaciones conservan roles, multiplicidades y descripciones, y se documentan con sus nombres actuales. Las propiedades UML del perfil se leen de la exportación contrastada. No se ha modificado el modelo durante esta revisión.

La consolidación corresponde al diseño documentado. No acredita generación correcta del ERD, tablas creadas, persistencia histórica, validadores ejecutados o pruebas funcionales. Los JPG mantienen su comprobación visual independiente.
