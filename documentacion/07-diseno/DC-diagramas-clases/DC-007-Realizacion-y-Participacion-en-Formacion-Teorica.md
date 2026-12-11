# DC-007 — Realización y participación en formación teórica

**Entrega provisional para revisión del tutor — no definitiva.**

## Índice

1. [Propósito y alcance](#1-propósito-y-alcance)
2. [Referencias del diseño](#2-referencias-del-diseño)
3. [Modelo y propiedad](#3-modelo-y-propiedad)
4. [Perfiles completos](#4-perfiles-completos)
5. [Asociaciones y descripciones](#5-asociaciones-y-descripciones)
6. [Contratos de integridad y evolución](#6-contratos-de-integridad-y-evolución)
7. [Alcance de verificación](#7-alcance-de-verificación)

| Campo | Valor |
|---|---|
| Descripción | Perfil integral de la actividad teórica, la participación individual y la intervención docente, con previsión, hechos, magnitudes, fundamento y conservación diferenciados. |
| Documento | DC-007 — Realización y participación en formación teórica |
| Identificador | DC-007 |
| Versión | 1.1 |
| Estado | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Fecha de creación | 2026-09-14 |
| Última revisión | 2026-11-19 |
| Documentos relacionados | DC-000/001/003/006/007/016/018/028/031, DOM-003/004, RF-000, DOM-002, CU-045, NOM-003/004, ARQ-000 |
| Ubicación lógica | documentacion/07-diseno/DC-diagramas-clases/DC-007-Realizacion-y-Participacion-en-Formacion-Teorica.md |


## 1. Propósito y alcance

Tres clases existentes completas: ActividadTeorica, AlumnoActaActividadTeorica y ActividadTeoricaInstructor. Reutilizar Acta/AlumnoActa cerrados en DC-003, Instructor de DC-001, ContenidoTeorico de DC-006, Tipo, Fecha y Enlace. No repetir sus perfiles ni representar cumplimiento por asistencia. Sin nueva clase general de sesión, programa de examen o relaciones por analogía.

## 2. Referencias del diseño

DOM-003 y DOM-004; RF-000 y RN-FOR-001–006; CU-045, CU-008, CU-009, CU-020 y CU-021; DC-001, DC-003, DC-006; NOM-003 y NOM-004. Las clases distinguen actividad, participación e intervención docente.

## 3. Modelo y propiedad

| Clase | Paquete propietario |
|---|---|
| ActividadTeorica | FormacionTeorica |
| AlumnoActaActividadTeorica | FormacionTeorica |
| ActividadTeoricaInstructor | FormacionTeorica |

**Descripción del paquete:**

> Agrupa los clasificadores responsables de la definición, previsión, realización y participación de la formación teórica. Mantiene diferenciadas la definición académica mediante ProgramaTeorico y ContenidoTeorico, la previsión reutilizable, la realización docente concreta y la participación individual.

## 4. Perfiles completos

### 4.1. ActividadTeorica

**Clase — Descripción, conservar:**

> Representa una unidad concreta de realización docente teórica dentro de un Acta. Conserva la identidad del hecho docente planificado y, cuando corresponda, efectivamente impartido, manteniéndose diferenciada de ProgramaTeorico, EventoCalendario y Practica.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | vacío | ReadOnly, Identificación |
| codigo | string | 0..1 | vacío | ninguna |
| nombre | string | 1 | vacío | ninguna |
| descripcion | string | 0..1 | vacío | ninguna |
| contexto_condiciones | string | 1 | vacío | ninguna |
| referencia_condiciones | string | 1 | vacío | ninguna |
| contexto_previsto | string | 0..1 | vacío | ninguna |
| contexto_efectivo | string | 0..1 | vacío | ninguna |
| duracion_prevista_horas | decimal | 0..1 | vacío | ninguna |
| duracion_efectiva_horas | decimal | 0..1 | vacío | ninguna |
| imparticion_completa | boolean | 0..1 | vacío | ninguna |
| fundamento_registro | string | 0..1 | vacío | ninguna |
| limites_conservacion | string | 0..1 | vacío | ninguna |
| incidencias | string | 0..1 | vacío | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |
| fechas_actividad | Fecha | 0..* | vacío | Derived, ReadOnly, Unique de colección |
| enlaces | Enlace | 0..* | vacío | Derived, ReadOnly, Unique de colección |

**ActividadTeorica.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**ActividadTeorica.codigo — Descripción:**

> Referencia auxiliar opcional de la actividad dentro del Acta. Si se informa debe distinguir el hecho en ese ámbito tras la normalización acordada. No es el id ni se reutiliza para otra actividad; una reprogramación o nueva información del mismo hecho no obliga a crear otra identidad.

**ActividadTeorica.nombre — Descripción:**

> Denominación descriptiva de la actividad docente concreta. No admite blanco; no constituye clave única global ni demuestra que se haya impartido formación o trabajado todo el contenido relacionado.

**ActividadTeorica.descripcion — Descripción:**

> Descripción ampliada del propósito y alcance de la actividad. Distingue organización docente de Examen y de los componentes propios de una Practica; no acredita realización, asistencia o cumplimiento.

**ActividadTeorica.contexto_condiciones — Descripción:**

> Contexto suficiente de la unidad docente dentro de su Acta, con naturaleza, finalidad y condiciones aplicables. No admite blanco. Puede describir un contexto todavía previsto, que no se comunica como hecho impartido; las condiciones reales y sus cambios se conservan diferenciados de la previsión.

**ActividadTeorica.referencia_condiciones — Descripción:**

> Referencia trazable suficiente al conjunto y versión de fuentes y condiciones usados por la actividad. No admite blanco ni se reconstruye exclusivamente desde el Acta, programa, plantilla o Normativa actuales. El texto no implementa la conservación recuperable necesaria antes de escrituras reales.

**ActividadTeorica.contexto_previsto — Descripción:**

> Condiciones organizativas previstas que deban conservarse, incluidos lugar o medio, recursos y referencias de origen cuando correspondan. No demuestra su utilización efectiva ni exige planificación materializada previa. No duplica como datos maestros las identidades de Centro, recurso, programa o plantilla.

**ActividadTeorica.contexto_efectivo — Descripción:**

> Condiciones realmente utilizadas, con lugar o medio, recursos, cambios y referencias suficientemente identificados cuando sean relevantes. Puede faltar antes de la realización; al registrar impartición debe bastar para interpretar lo ocurrido. No se rellena copiando automáticamente la previsión ni sustituye relaciones responsables o instantáneas recuperables con texto inespecífico.

**ActividadTeorica.duracion_prevista_horas — Descripción:**

> Duración prevista de la actividad expresada en horas decimales, no negativa cuando exista. Ausencia significa magnitud no determinada, no cero. No es mínimo normativo, carga del Titulo, duración efectiva ni suma de horas-persona; una nueva previsión conserva la interpretación de la anterior cuando corresponda.

**ActividadTeorica.duracion_efectiva_horas — Descripción:**

> Duración de formación efectivamente impartida en esta actividad, en horas decimales y con fundamento suficiente cuando se informe. No negativa; cero sólo si describe fielmente el alcance conservado, nunca por ausencia de datos. Excluye duplicar intervalos o multiplicar tiempo por docentes simultáneos; no se deduce universalmente de extremos temporales, previsión o asistencia.

**ActividadTeorica.imparticion_completa — Descripción:**

> Cuando exista impartición sustentada, true afirma que su alcance previsto o aplicable quedó íntegramente impartido y false que fue parcial. Ausencia significa que aquí no se determina esa completitud, no una afirmación de no realización. Sólo se informa con fundamento y contexto suficientes; no acredita validez académica, conservación global completa o cumplimiento individual.

**ActividadTeorica.fundamento_registro — Descripción:**

> Fundamento interpretable del hecho conservado, con su procedencia, alcance y referencias suficientes cuando corresponda. Debe bastar para las afirmaciones efectivas que se registren; puede faltar mientras sólo exista previsión. No convierte una declaración sin respaldo en hecho válido ni sustituye la evidencia o su conservación recuperable.

**ActividadTeorica.limites_conservacion — Descripción:**

> Limitaciones conocidas de la información o del conjunto exigible que se ha podido conservar. Su ausencia no certifica completitud. Documentar un dato faltante no satisface la obligación de conservarlo cuando sea esencial; un límite individual no borra los hechos válidos ya conservados.

**ActividadTeorica.incidencias — Descripción:**

> Circunstancias e incidencias pertinentes para interpretar el alcance real del registro. Una incidencia puede limitar su valor sin borrar un hecho legítimamente conservado; no acredita por sí sola invalidez, ausencia, cancelación o incumplimiento ni habilita una corrección libre del histórico.

**ActividadTeorica.observaciones — Descripción:**

> Anotaciones complementarias del registro. No sustituyen identificación, contexto, fundamento, autorización, evidencia o conservación histórica ni acreditan impartición, asistencia, cumplimiento o retribución.

**ActividadTeorica.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. False retira nuevos usos ordinarios salvo actuaciones específicas autorizadas, conservando identidad, relaciones e histórico. No cancela o finaliza una actividad, confirma ausencia, anula una intervención ni informa deleted_at; no modifica otros registros en cascada.

**ActividadTeorica.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**ActividadTeorica.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**ActividadTeorica.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**ActividadTeorica.fechas_actividad — Descripción:**

> Colección derivada de Fechas cuyo elemento asociado es la actividad. Grupo inicial 222020 — Fechas de actividad teórica: 2220200001 Inicio previsto, 2220200002 Fin previsto, 2220200003 Inicio efectivo, 2220200004 Fin efectivo, 2220200005 Cancelación y 2220200006 Reprogramación. Se conservan significado, precisión, contexto y cambios; no todas son obligatorias ni únicas por Tipo. La planificación no acredita impartición ni la diferencia entre extremos equivale siempre a duración lectiva.

**ActividadTeorica.enlaces — Descripción:**

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Permite localizar fundamentos, evidencias o referencias pertinentes sin URL escalar ni copia de la identidad documental. La localización no acredita autenticidad, admisibilidad o suficiencia; no sustituye la evidencia funcional exigible. Un documento externo no se modifica desde aquí ni requiere actuación si cambia su contenido sin cambiar el enlace.

### 4.2. AlumnoActaActividadTeorica

**Clase — Descripción, conservar:**

> Representa la participación individual de un AlumnoActa en una ActividadTeorica concreta. Puede conservar asistencia, participación efectiva, duración o proporción individual, finalización, incidencias, observaciones y evidencia interna cuando resulte necesario, sin implicar automáticamente cumplimiento académico.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | vacío | ReadOnly, Identificación |
| contexto_participacion | string | 1 | vacío | ninguna |
| referencia_condiciones | string | 1 | vacío | ninguna |
| asistencia | boolean | 0..1 | vacío | ninguna |
| participacion_efectiva | boolean | 0..1 | vacío | ninguna |
| duracion_individual_horas | decimal | 0..1 | vacío | ninguna |
| proporcion_participacion | decimal | 0..1 | vacío | ninguna |
| base_proporcion | string | 0..1 | vacío | ninguna |
| finalizada | boolean | 0..1 | vacío | ninguna |
| fundamento_registro | string | 0..1 | vacío | ninguna |
| limites_conservacion | string | 0..1 | vacío | ninguna |
| incidencias | string | 0..1 | vacío | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |
| fechas_participacion | Fecha | 0..* | vacío | Derived, ReadOnly, Unique de colección |
| enlaces | Enlace | 0..* | vacío | Derived, ReadOnly, Unique de colección |

**AlumnoActaActividadTeorica.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**AlumnoActaActividadTeorica.contexto_participacion — Descripción:**

> Contexto suficiente de la participación individual en esta actividad y de su relación con el AlumnoActa. No admite blanco; distingue previsión de hechos efectivos y mantiene las condiciones individuales pertinentes. No crea una matrícula, reconoce otro antecedente ni acredita participación sólo por existir el registro.

**AlumnoActaActividadTeorica.referencia_condiciones — Descripción:**

> Referencia trazable suficiente al conjunto y versión de condiciones aplicables al contexto individual de participación. No admite blanco ni se reconstruye desde condiciones actuales que puedan haber cambiado. Su conservación interpretable debe permitir valorar después los hechos sin declarar aquí cumplimiento académico.

**AlumnoActaActividadTeorica.asistencia — Descripción:**

> Constatación sustentada de asistencia: true expresa asistencia en el alcance conocido y false ausencia efectiva comprobada para ese alcance. Ausencia de valor significa que no se determina aquí, nunca que faltó el alumno. No presupone asistencia total, participación efectiva, duración acreditable, finalización o cumplimiento; el contexto precisa el alcance y fundamento.

**AlumnoActaActividadTeorica.participacion_efectiva — Descripción:**

> Constatación sustentada de participación efectiva en el alcance individual: true cuando ocurrió y false cuando se acredita que no ocurrió. Ausencia significa información no determinada, no ausencia efectiva. Se distingue de asistencia física, matrícula y previsión; una combinación aparentemente contradictoria exige contexto suficiente, sin inventar implicaciones universales.

**AlumnoActaActividadTeorica.duracion_individual_horas — Descripción:**

> Duración individual sustentada de participación, expresada en horas decimales y no negativa. No se copia automáticamente de la duración de la actividad ni de las intervenciones docentes; ausencia no es cero. Debe conservar criterio y alcance para cualquier uso académico posterior, sin acreditar por sí sola una condición o equivalencia.

**AlumnoActaActividadTeorica.proporcion_participacion — Descripción:**

> Proporción individual sustentada expresada entre 0 y 1, incluidos ambos límites. Ausencia no es cero ni cien por cien. Cuando se informe exige base_proporcion suficiente, que identifique denominador, alcance y criterio; no se convierte automáticamente en horas, nota o umbral de cumplimiento.

**AlumnoActaActividadTeorica.base_proporcion — Descripción:**

> Identificación suficiente de la base y criterio utilizados para interpretar proporcion_participacion, con su contexto o versión. Obligatoria y no blanca cuando exista esa proporción. No se deduce de la duración actual de una actividad modificada ni convierte ratios con bases distintas en valores comparables.

**AlumnoActaActividadTeorica.finalizada — Descripción:**

> True expresa finalización individual sustentada en el alcance aplicable y false que consta que todavía no finalizó. Ausencia significa finalización no determinada, no false. Es distinta de fin de la actividad, asistencia, participación, aprobación, cumplimiento y cierre del Acta; no se establece automáticamente por una Fecha vencida.

**AlumnoActaActividadTeorica.fundamento_registro — Descripción:**

> Fundamento interpretable del hecho conservado, con su procedencia, alcance y referencias suficientes cuando corresponda. Debe bastar para las afirmaciones efectivas que se registren; puede faltar mientras sólo exista previsión. No convierte una declaración sin respaldo en hecho válido ni sustituye la evidencia o su conservación recuperable.

**AlumnoActaActividadTeorica.limites_conservacion — Descripción:**

> Limitaciones conocidas de la información o del conjunto exigible que se ha podido conservar. Su ausencia no certifica completitud. Documentar un dato faltante no satisface la obligación de conservarlo cuando sea esencial; un límite individual no borra los hechos válidos ya conservados.

**AlumnoActaActividadTeorica.incidencias — Descripción:**

> Circunstancias e incidencias pertinentes para interpretar el alcance real del registro. Una incidencia puede limitar su valor sin borrar un hecho legítimamente conservado; no acredita por sí sola invalidez, ausencia, cancelación o incumplimiento ni habilita una corrección libre del histórico.

**AlumnoActaActividadTeorica.observaciones — Descripción:**

> Anotaciones complementarias del registro. No sustituyen identificación, contexto, fundamento, autorización, evidencia o conservación histórica ni acreditan impartición, asistencia, cumplimiento o retribución.

**AlumnoActaActividadTeorica.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. False retira nuevos usos ordinarios salvo actuaciones específicas autorizadas, conservando identidad, relaciones e histórico. No cancela o finaliza una actividad, confirma ausencia, anula una intervención ni informa deleted_at; no modifica otros registros en cascada.

**AlumnoActaActividadTeorica.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**AlumnoActaActividadTeorica.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**AlumnoActaActividadTeorica.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**AlumnoActaActividadTeorica.fechas_participacion — Descripción:**

> Colección derivada de Fechas cuyo elemento asociado es la participación individual. Grupo inicial 222021 — Fechas de participación teórica: 2220210001 Inicio efectivo y 2220210002 Fin efectivo. Se conservan periodos y contextos distinguibles sin exigir ambos extremos, inventar precisión o imponer una sola Fecha por Tipo. No sustituye las Fechas de matrícula, actividad, Examen o cumplimiento.

**AlumnoActaActividadTeorica.enlaces — Descripción:**

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Permite localizar fundamentos, evidencias o referencias pertinentes sin URL escalar ni copia de la identidad documental. La localización no acredita autenticidad, admisibilidad o suficiencia; no sustituye la evidencia funcional exigible. Un documento externo no se modifica desde aquí ni requiere actuación si cambia su contenido sin cambiar el enlace.

### 4.3. ActividadTeoricaInstructor

**Clase — Descripción, conservar:**

> Representa la intervención concreta de un Instructor en una ActividadTeorica con responsabilidad e información propias. Puede conservar función, duración de intervención, observaciones, incidencias y demás información necesaria para interpretar la participación docente, sin confundirse con la participación general del Instructor en el Acta.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | vacío | ReadOnly, Identificación |
| contexto_intervencion | string | 1 | vacío | ninguna |
| referencia_condiciones | string | 1 | vacío | ninguna |
| intervencion_efectiva | boolean | 0..1 | vacío | ninguna |
| duracion_intervencion_horas | decimal | 0..1 | vacío | ninguna |
| fundamento_registro | string | 0..1 | vacío | ninguna |
| limites_conservacion | string | 0..1 | vacío | ninguna |
| incidencias | string | 0..1 | vacío | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |
| fechas_intervencion | Fecha | 0..* | vacío | Derived, ReadOnly, Unique de colección |
| enlaces | Enlace | 0..* | vacío | Derived, ReadOnly, Unique de colección |

**ActividadTeoricaInstructor.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**ActividadTeoricaInstructor.contexto_intervencion — Descripción:**

> Contexto suficiente de la intervención concreta del Instructor en esta actividad, con responsabilidad y condiciones pertinentes. No admite blanco y distingue previsión de actuación efectiva. No presupone vinculación general al Acta, relación laboral, permiso de acceso o capacidad docente por la mera existencia del registro.

**ActividadTeoricaInstructor.referencia_condiciones — Descripción:**

> Referencia trazable suficiente a las condiciones, capacitación y fuentes que deban poder interpretarse en esta intervención. No admite blanco. No acredita que el Instructor estuviera habilitado por sólo guardar el texto ni consulta exclusivamente su capacitación actual para reinterpretar el pasado; no implementa por sí sola versiones recuperables.

**ActividadTeoricaInstructor.intervencion_efectiva — Descripción:**

> True expresa intervención docente efectivamente sustentada y false que consta que no intervino en el alcance identificado. Ausencia significa hecho no determinado, no ausencia efectiva. La asignación previa o la condición de Instructor no la prueban; la función contextual y las condiciones reales deben permitir interpretar lo ocurrido.

**ActividadTeoricaInstructor.duracion_intervencion_horas — Descripción:**

> Tiempo individual de intervención de este Instructor, en horas decimales y no negativo cuando se conozca. Ausencia no es cero ni copia de la duración de la actividad. Sus horas-persona conservan alcance y periodos; varias intervenciones simultáneas no multiplican duración lectiva recibida ni crean automáticamente retribución.

**ActividadTeoricaInstructor.fundamento_registro — Descripción:**

> Fundamento interpretable del hecho conservado, con su procedencia, alcance y referencias suficientes cuando corresponda. Debe bastar para las afirmaciones efectivas que se registren; puede faltar mientras sólo exista previsión. No convierte una declaración sin respaldo en hecho válido ni sustituye la evidencia o su conservación recuperable.

**ActividadTeoricaInstructor.limites_conservacion — Descripción:**

> Limitaciones conocidas de la información o del conjunto exigible que se ha podido conservar. Su ausencia no certifica completitud. Documentar un dato faltante no satisface la obligación de conservarlo cuando sea esencial; un límite individual no borra los hechos válidos ya conservados.

**ActividadTeoricaInstructor.incidencias — Descripción:**

> Circunstancias e incidencias pertinentes para interpretar el alcance real del registro. Una incidencia puede limitar su valor sin borrar un hecho legítimamente conservado; no acredita por sí sola invalidez, ausencia, cancelación o incumplimiento ni habilita una corrección libre del histórico.

**ActividadTeoricaInstructor.observaciones — Descripción:**

> Anotaciones complementarias del registro. No sustituyen identificación, contexto, fundamento, autorización, evidencia o conservación histórica ni acreditan impartición, asistencia, cumplimiento o retribución.

**ActividadTeoricaInstructor.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. False retira nuevos usos ordinarios salvo actuaciones específicas autorizadas, conservando identidad, relaciones e histórico. No cancela o finaliza una actividad, confirma ausencia, anula una intervención ni informa deleted_at; no modifica otros registros en cascada.

**ActividadTeoricaInstructor.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**ActividadTeoricaInstructor.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**ActividadTeoricaInstructor.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**ActividadTeoricaInstructor.fechas_intervencion — Descripción:**

> Colección derivada de Fechas cuyo elemento asociado es esta intervención docente. Grupo inicial 222022 — Fechas de intervención docente teórica: 2220220001 Inicio efectivo y 2220220002 Fin efectivo. Permite periodos diferenciados con significado, precisión y contexto, sin extremos ficticios o unicidad universal por Tipo. No sustituye fechas de función general, capacitación, asignación de seguridad o actividad.

**ActividadTeoricaInstructor.enlaces — Descripción:**

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Permite localizar fundamentos, evidencias o referencias pertinentes sin URL escalar ni copia de la identidad documental. La localización no acredita autenticidad, admisibilidad o suficiencia; no sustituye la evidencia funcional exigible. Un documento externo no se modifica desde aquí ni requiere actuación si cambia su contenido sin cambiar el enlace.

## 5. Asociaciones y descripciones

### 5.1. ActividadTeorica–Acta: acta

**Nombre de asociación:** `actividadesActa`. **Propietario:** Actas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Acta | acta | 1 |
| ActividadTeorica | actividades_teoricas | 0..* |

**Descripción:**

> Relaciona cada ActividadTeorica con el Acta en cuyo contexto se organiza y realiza. Cada ActividadTeorica pertenece exactamente a un Acta y un Acta puede contener cero o múltiples actividades teóricas.

### 5.2. ActividadTeorica–ContenidoTeorico: contenidos_desarrollados

**Nombre de asociación:** `contenidosDesarrollados`. **Propietario:** FormacionTeorica. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| ContenidoTeorico | contenidos_desarrollados | 0..* |
| ActividadTeorica | actividades_teoricas | 0..* |

**Descripción:**

> Relaciona las actividades docentes concretas con los contenidos teóricos desarrollados. Una ActividadTeorica puede desarrollar cero o múltiples ContenidoTeorico y un ContenidoTeorico puede desarrollarse mediante cero o múltiples actividades. La asociación no transfiere identidad entre definición académica y realización docente.

### 5.3. AlumnoActaActividadTeorica–AlumnoActa: alumno_acta

**Nombre de asociación:** `actividadesAlumno`. **Propietario:** Actas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| AlumnoActa | alumno_acta | 1 |
| AlumnoActaActividadTeorica | participaciones_teoricas | 0..* |

**Descripción:**

> Relaciona un AlumnoActa con sus participaciones individuales en actividades teóricas. Cada AlumnoActaActividadTeorica corresponde exactamente a un AlumnoActa y un AlumnoActa puede conservar cero o múltiples participaciones.

### 5.4. AlumnoActaActividadTeorica–ActividadTeorica: actividad_teorica

**Nombre de asociación:** `participacionTeorica`. **Propietario:** FormacionTeorica. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| ActividadTeorica | actividad_teorica | 1 |
| AlumnoActaActividadTeorica | participaciones_individuales | 0..* |

**Descripción:**

> Relaciona una ActividadTeorica con las participaciones individuales producidas en su contexto. Cada AlumnoActaActividadTeorica corresponde exactamente a una ActividadTeorica y una actividad puede disponer de cero o múltiples participaciones individuales.

### 5.5. ActividadTeoricaInstructor–ActividadTeorica: actividad_teorica

**Nombre de asociación:** `docenciaTeorica`. **Propietario:** FormacionTeorica. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| ActividadTeorica | actividad_teorica | 1 |
| ActividadTeoricaInstructor | intervenciones_docentes | 0..* |

**Descripción:**

> Relaciona una ActividadTeorica con las intervenciones docentes concretas de Instructores. Cada ActividadTeoricaInstructor corresponde exactamente a una ActividadTeorica y una actividad puede conservar cero o múltiples intervenciones docentes.

### 5.6. ActividadTeoricaInstructor–Instructor: instructor

**Nombre de asociación:** `instructorTeoria`. **Propietario:** Personas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Instructor | instructor | 1 |
| ActividadTeoricaInstructor | intervenciones_teoricas | 0..* |

**Descripción:**

> Relaciona un Instructor con sus intervenciones concretas en actividades teóricas. Cada ActividadTeoricaInstructor corresponde exactamente a un Instructor y un Instructor puede conservar cero o múltiples intervenciones.

### 5.7. ActividadTeorica–Tipo: estado_actividad

**Nombre de asociación:** `estadoActividad`. **Propietario:** FormacionTeorica. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | estado_actividad | 0..1 |
| ActividadTeorica | actividades_teoricas_por_estado | 0..* |

**Descripción:**

> Clasifica opcionalmente el seguimiento organizativo de la actividad mediante Tipo. Grupo inicial 200006 — Estados de actividad teórica: 2000060001 Prevista, 2000060002 Reprogramada, 2000060003 En curso, 2000060004 Finalizada y 2000060005 Cancelada. No selecciona estado inicial automático ni acredita impartición, asistencia, completitud o cumplimiento. La cancelación o finalización no borra hechos parciales previos; activo expresa otra dimensión.

### 5.8. ActividadTeorica–Tipo: modalidad_prevista

**Nombre de asociación:** `modalidadPrevista`. **Propietario:** FormacionTeorica. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | modalidad_prevista | 0..1 |
| ActividadTeorica | actividades_por_modalidad_prevista | 0..* |

**Descripción:**

> Identifica opcionalmente la modalidad prevista mediante Tipo del grupo inicial 211640 — Modalidades de impartición teórica: 2116400001 Presencial, 2116400002 A distancia y 2116400003 Mixta. Describe previsión, no medio efectivo ni capacidad implementada. No toda actividad requiere selección y una etiqueta no impone asistencia, plataforma o régimen normativo; el contexto conserva dimensiones adicionales y cambios relevantes.

### 5.9. ActividadTeorica–Tipo: modalidad_efectiva

**Nombre de asociación:** `modalidadEfectiva`. **Propietario:** FormacionTeorica. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | modalidad_efectiva | 0..1 |
| ActividadTeorica | actividades_por_modalidad_efectiva | 0..* |

**Descripción:**

> Identifica opcionalmente la modalidad realmente utilizada mediante Tipo del grupo inicial 211640 — Modalidades de impartición teórica: 2116400001 Presencial, 2116400002 A distancia y 2116400003 Mixta. Se determina desde hechos sustentados, sin copiar automáticamente la modalidad prevista. La selección no demuestra impartición, validez académica o suficiencia del medio; el contexto y sus versiones conservan el alcance real.

### 5.10. ActividadTeoricaInstructor–Tipo: funcion_docente

**Nombre de asociación:** `funcionDocente`. **Propietario:** FormacionTeorica. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | funcion_docente | 0..1 |
| ActividadTeoricaInstructor | intervenciones_teoricas_por_funcion | 0..* |

**Descripción:**

> Clasifica opcionalmente la función concreta del Instructor en la actividad mediante Tipo. Grupo inicial 211401 — Instructor por rol funcional: 2114010001 Principal, 2114010002 Coordinador, 2114010003 Evaluador, 2114010004 Auxiliar y 2114010005 Tutor. Función docente, distinta del Rol de seguridad, capacitación o función general en Acta. No obliga a un principal universal, acredita intervención efectiva o genera evaluación de Examen; sólo se admite la función pertinente y sustentada.

## 6. Contratos de integridad y evolución

1. Actividad pertenece exactamente a un Acta; AlumnoActaActividadTeorica a exactamente un AlumnoActa y una actividad. Deben compartir Acta: no usar una matrícula de otra Acta o reasignarla para reconocer antecedentes. Instructor pertenece a su intervención, no a la identidad del alumno. Los propietarios se indican en §5.
2. Identidad del mismo hecho y contexto antes de registrar. Código opcional distingue valores informados dentro del Acta tras normalización; no blanco si se informa, no id, no UK SQL ya creada. Evitar duplicados equivalentes de actividad, participación o intervención. No nueva fila por cada cambio de estado, nueva duración, reprogramación o solicitud reiterada. Un par de extremos no impone una UK universal cuando haya funciones o periodos genuinamente distintos: concretar equivalencia y reincorporación antes de datos.
3. Contexto y referencia_condiciones son suficientes y no blancos en las tres clases. Contexto inicial puede ser previsto, sin exigir actividad planificada previa a registrar una impartición real. Para una afirmación efectiva se requieren fundamento y condiciones suficientes; no copiar actualidad de Acta, programa, Normativa, recursos o Instructor. El registro de un hecho fiel con incidencia no le concede validez académica retrospectiva ni autoriza incumplir obligaciones.
4. Contexto_previsto/contexto_efectivo conservan separadamente lugar/medio, recursos y cambios pertinentes con referencias suficientes. No son nuevos maestros ni un depósito inespecífico que sustituya evidencias, elementos identificables o relaciones responsables. Antes de usos automáticos debe concretarse/verificarse el acceso estable a esos contextos y recursos. No se impone Centro, aforo, número de docentes, plataforma o recurso universal. Modalidad prevista y efectiva son opcionales y no se copian entre sí.
5. Estado organizativo opcional no prueba impartición. Cancelada puede coexistir con hechos parciales anteriores que se conservan. Imparticion_completa sólo se informa sobre impartición sustentada: true íntegra, false parcial, ausencia sin determinación; no booleano false inicial. No exige completar todos los hechos individuales para afirmar qué ocurrió en la actividad; la completitud global de conservación se comprueba aparte.
6. Duraciones en horas decimales, no negativas si se informan. Ausencia no cero; un cero requiere significado y fundamento. Duracion_prevista_horas, duracion_efectiva_horas, duracion_individual_horas y duracion_intervencion_horas no se sustituyen entre sí. No mínimo normativo o carga del Titulo copiados, no duración efectiva igual a prevista por defecto, no suma de docentes simultáneos como duración recibida. Valores derivados de intervalos requieren criterio explícito, pausas y ausencia de doble cómputo; no fórmula universal implementada.
7. Proporcion_participacion entre 0 y 1 exige base_proporcion suficiente y no blanca: denominador, alcance, criterio y versión/contexto. No cálculo desde la duración actual mutable, conversión automática en porcentaje de cumplimiento, horas o nota. Diferencias de precisión, periodos o criterios se explican antes de comparar; no redondeo, escala física o umbral jurídico elegidos aquí. Duración individual no puede exceder sin justificación el ámbito temporal al que afirma referirse; una incoherencia no se corrige inventando datos.
8. Asistencia, participacion_efectiva, finalizada e intervencion_efectiva son opcionales sin inicial. True/false deben estar sustentados; ausencia no se sustituye por false. Asistencia física y participación a distancia pueden tener contextos distintos; no inventar implicaciones universales. False de asistencia sólo ausencia conocida del alcance identificado, no desconocimiento. Matrícula, programación, rol docente o Fecha vencida no completan estos campos.
9. No control individual detallado universal. El conjunto exigible de alumnos/intervenciones y su fundamento debe poder determinarse antes de afirmar conservación completa; recorrer todos los conocidos no prueba que la lista sea suficiente. Limites_conservacion informa una limitación, no certifica completitud al estar vacío. Un dato faltante documentado no satisface su conservación esencial. Un fallo individual no elimina hechos válidos de actividad u otros participantes; autorización de consulta/escritura sigue siendo contextual.
10. Contenidos_desarrollados conserva N:M simple con contenido efectivamente trabajado; no programa completo impartido, previsión de contenidos o clase asociativa automática. Puede faltar detalle cuando no sea exigible. Si la combinación necesitase duración, orden o cobertura propios, revisar su concepto antes de ocultar esos datos en una asociación simple. No ProgramaTeorico directo con multiplicidad inventada; contexto y contenidos deben ser pertinentes al Titulo/condiciones reales, sin exigir todo contenido del mismo programa universalmente.
11. Funcion_docente selecciona sólo función sustentada y pertinente del catálogo 211401, distinta de seguridad, capacitación, ActaInstructor o AlumnoActaInstructor. Las intervenciones concretas no requieren participación general previa universal. No retribución u obligación económica automática por función, duración o estado. Condiciones/capacitación aplicables conservadas con su alcance histórico; la función no crea habilitación ni Resultado de Examen.
12. Fechas derivadas por único elemento asociado, Tipo, precisión y contexto. Grupos específicos no exigen una de cada opción, extremos completos o una sola Fecha por Tipo. Distinguir previsión/efectividad, cambios y periodos; no emparejar inicio/fin de contextos distintos o elegir la última Fecha por defecto. No inventar componentes, timestamps funcionales duplicados, fecha efectiva por fecha técnica o nueva SesionTeorica por cada intervalo.
13. Enlaces localizan evidencias y referencias del elemento; no sustituyen Documento, Acreditacion o CumplimientoRequisito, ni autenticidad y suficiencia. Participación o impartición no constituye aprobación, Examen, situación académica CU-020, acreditación CU-013 o Titulo. Reconocer otro antecedente no duplica el hecho original en otra participación. La consulta de Auditoria queda reservada al Administrador del Sistema y no sustituye el histórico funcional.
14. Activo=true indica disponibilidad, no realización, finalización, ausencia, vigencia o eliminación; sin cascadas y sin informar deleted_at por desactivar. Conservar versiones/instantáneas recuperables de contextos, fuentes, previsiones y hechos realmente usados antes de escrituras o decisiones reales. Strings, updated_at y Auditoria no ejecutan esa conservación. Equivalencia completa exige mismo hecho, fundamento, alcance y conjunto exigible; una novedad no se ignora por igual etiqueta. Rectificación incompatible requiere proceso responsable, no edición libre que sobrescriba el pasado.
15. No código, DDL, particionamiento, operaciones CRUD, algoritmos de cumplimiento, certificación legal o carga de Tipo/UsoTipo ejecutados por esta definición documental. Las clasificaciones son selección contextual abierta, no capacidad nueva por hoja. 


## 7. Alcance de verificación

Contraste documental con `cursos.xmi`, realizado el 19 de noviembre de 2026: 3 clases, 55 atributos propios y 10 asociaciones del alcance. Se comprobaron nombres y tipos de atributos, multiplicidades, descripciones, propiedades UML indicadas y valores iniciales; en las asociaciones, nombres actuales, roles, multiplicidades y descripciones. El modelo no se modificó durante esta revisión.

El estado Consolidado corresponde al diseño documentado. Este contraste no acredita tablas creadas, corrección del ERD, mecanismos históricos ejecutables ni pruebas funcionales. Las imágenes mantienen su revisión independiente. Las referencias a otros documentos identifican dependencias y no implican que todos estén incluidos en esta entrega provisional.
