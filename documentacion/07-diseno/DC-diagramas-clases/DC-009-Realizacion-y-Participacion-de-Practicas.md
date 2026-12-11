# DC-009 — Realización y participación de prácticas

**Entrega provisional para revisión del tutor — no definitiva.**

## Índice

1. [Propósito y alcance](#1-propósito-y-alcance)
2. [Referencias del diseño](#2-referencias-del-diseño)
3. [Modelo y propiedad](#3-modelo-y-propiedad)
4. [Perfiles completos](#4-perfiles-completos)
5. [Asociaciones del alcance y descripciones](#5-asociaciones-del-alcance-y-descripciones)
6. [Contratos de integridad, evolución y límites](#6-contratos-de-integridad-evolución-y-límites)
7. [Relaciones compartidas fuera del alcance](#7-relaciones-compartidas-fuera-del-alcance)
8. [Alcance de verificación](#8-alcance-de-verificación)

| Campo | Valor |
|---|---|
| Descripción | Perfil integral de la realización de práctica, participación efectiva y actuación docente, con condiciones, magnitudes, evaluación, validación e histórico diferenciados. |
| Documento | DC-009 — Realización y participación de prácticas |
| Identificador | DC-009 |
| Versión | 1.1 |
| Estado | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Fecha de creación | 2026-09-14 |
| Última revisión | 2026-11-19 |
| Documentos relacionados | DC-000/001/003/004/007/008/009/017/018/022/028/031, DOM-003/004, RF-000, DOM-002, CU-014, PRC-004, NOM-003/004, ARQ-000 |
| Ubicación lógica | documentacion/07-diseno/DC-diagramas-clases/DC-009-Realizacion-y-Participacion-de-Practicas.md |


## 1. Propósito y alcance

Detallar ActaPractica, AlumnoActaPractica y ActaPracticaInstructor sobre clases existentes. Reutilizar Acta/AlumnoActa, Instructor, Practica/ContenidoPractica y Tipo/Fecha/Enlace sin copiar sus perfiles. Mantener separación entre definición, exigencia, previsión, hecho material, participación, Resultado, validez y efectos. Las tres relaciones externas de LugarPractica, TramoActaPractica y RealizacionPracticaCombinada siguen sus vistas responsables; este perfil no cierra el detalle logístico global.

## 2. Referencias del diseño

DOM-003 y DOM-004; RF-PRA-002–005/008–010 y RN-PRA-003–018; CU-014 y PRC-004; DC-001, DC-003, DC-008, DC-017 y DC-022. Las fuentes distinguen ejecución material, participación, validación y efectos académicos.

## 3. Modelo y propiedad

| Clase | Paquete propietario |
|---|---|
| ActaPractica | Practicas |
| AlumnoActaPractica | Practicas |
| ActaPracticaInstructor | Practicas |

**Descripción del paquete:**

> Agrupa los clasificadores responsables de la definición, exigencia, previsión, realización y participación de prácticas y cursos gestionados mediante el mecanismo común de Practica. Mantiene diferenciadas la Practica reutilizable, su exigencia mediante TituloPractica, su composición interna, su materialización en un Acta y la participación individual.

## 4. Perfiles completos

### 4.1. ActaPractica

**Clase — Descripción, conservar:**

> Representa una realización concreta de una Practica dentro del contexto de un Acta. Conserva la identidad y la información común de la realización, pudiendo contextualizar Fechas, duración, Estado, LugarPractica, recursos, condiciones particulares, observaciones e incidencias cuando corresponda, sin confundirse con la Practica reutilizable, la exigencia TituloPractica, la previsión PlantillaPractica ni la participación individual AlumnoActaPractica.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | vacío | ReadOnly, Identificación |
| codigo | string | 0..1 | vacío | ninguna |
| nombre | string | 1 | vacío | ninguna |
| descripcion | string | 0..1 | vacío | ninguna |
| contexto_condiciones | string | 1 | vacío | ninguna |
| referencia_condiciones | string | 1 | vacío | ninguna |
| contexto_prevision | string | 0..1 | vacío | ninguna |
| referencia_recursos_asignados | string | 0..1 | vacío | ninguna |
| contexto_realizacion | string | 0..1 | vacío | ninguna |
| duracion_prevista_horas | decimal | 0..1 | vacío | ninguna |
| duracion_realizada_horas | decimal | 0..1 | vacío | ninguna |
| realizacion_completa | boolean | 0..1 | vacío | ninguna |
| fundamento_registro | string | 0..1 | vacío | ninguna |
| limites_conservacion | string | 0..1 | vacío | ninguna |
| limites_efectos | string | 0..1 | vacío | ninguna |
| incidencias | string | 0..1 | vacío | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |
| fechas_realizacion | Fecha | 0..* | vacío | Derived, ReadOnly, Unique de colección |
| enlaces | Enlace | 0..* | vacío | Derived, ReadOnly, Unique de colección |

**ActaPractica.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**ActaPractica.codigo — Descripción:**

> Referencia auxiliar opcional de la realización dentro del Acta. Cuando se informe debe distinguir el mismo hecho en ese ámbito tras normalización y no admitir blanco. No sustituye id; reprogramar o completar información del mismo hecho no crea otra identidad ni permite reutilizar la referencia para una realización distinta.

**ActaPractica.nombre — Descripción:**

> Denominación descriptiva de la realización concreta. No admite blanco ni es clave única global. No sustituye la identidad de Practica o TituloPractica y no demuestra ejecución, participación individual o satisfacción académica.

**ActaPractica.descripcion — Descripción:**

> Descripción ampliada del alcance de la realización o curso gestionado mediante Practica. Sus componentes teóricos o de simulación conservan ese contexto; no se convierten automáticamente en formación teórica general, nuevas Practica o tramos con identidad propia.

**ActaPractica.contexto_condiciones — Descripción:**

> Contexto suficiente de las condiciones aplicables a la realización, con sujetos responsables, momento de exigibilidad y efectos cuando sean pertinentes. No admite blanco; distingue preparación, inicio, desarrollo, validación y efectos posteriores. Una condición pendiente no implica por sí sola impedimento de realización ni sustituye los mecanismos de su ámbito.

**ActaPractica.referencia_condiciones — Descripción:**

> Referencia trazable suficiente al conjunto y versión de condiciones, fuentes y definición usados. No admite blanco ni se reconstruye sólo desde Practica, Titulo, plantilla, Normativa o Configuracion actuales. Debe permitir interpretar el contexto conservado mediante versiones o instantáneas recuperables que se construirán antes de escrituras reales.

**ActaPractica.contexto_prevision — Descripción:**

> Contexto organizativo previsto, con lugar o medio, recursos, distribución y referencias de origen cuando procedan. Puede diferenciar lo previsto, reservado o comunicado de lo realmente utilizado; no prueba utilización o realización. No impone plantilla, planificación previa, Buque, Instructor o LugarPractica específico universales.

**ActaPractica.referencia_recursos_asignados — Descripción:**

> Referencia suficiente a asignaciones o reservas responsables cuando deban conservarse, con recursos y contexto identificables. No prueba uso efectivo ni transfiere aquí el mantenimiento general de recursos. La representación concreta de las relaciones de utilización se revisará en su ámbito; una cadena sin referencia resoluble no cumple esa necesidad.

**ActaPractica.contexto_realizacion — Descripción:**

> Condiciones realmente utilizadas y cambios relevantes: lugar o medio, recursos, distribución y circunstancias con referencias suficientes cuando corresponda. Puede faltar antes del hecho material. No se obtiene copiando previsión o asignación y no sustituye la relación contextual responsable de Buque, lugar, tramos o ejecución combinada mediante texto inespecífico.

**ActaPractica.duracion_prevista_horas — Descripción:**

> Duración prevista de esta realización, en horas decimales y no negativa si se informa. Ausencia no es cero. No es mínimo normativo, duración de la Practica reutilizable o duración efectiva; su modificación conserva la previsión anterior cuando resulte necesaria para el histórico.

**ActaPractica.duracion_realizada_horas — Descripción:**

> Duración materialmente desarrollada de esta realización, en horas decimales y no negativa cuando sea conocida. Cero requiere fundamento, nunca ausencia de datos. No se deduce universalmente de extremos temporales, duración prevista, suma de docentes, tramos solapados o tiempo de ejecución combinada; conserva distribución, descansos y criterio cuando sean relevantes.

**ActaPractica.realizacion_completa — Descripción:**

> Sobre un hecho material sustentado, true expresa que se completó su alcance aplicable y false que fue parcial. Ausencia significa que aquí no se determina completitud, no inexistencia. No demuestra validez funcional, completitud de conservación, participación de todos, Resultado favorable o satisfacción de TituloPractica.

**ActaPractica.fundamento_registro — Descripción:**

> Fundamento del hecho efectivo que se conserva, con procedencia, alcance y referencias de evidencia pertinentes cuando corresponda; puede faltar mientras sólo exista organización prevista. No acredita validez académica por ser un texto ni sustituye evidencia y conservación recuperable. Una realización material con incidencia se mantiene fiel a lo ocurrido, con sus efectos delimitados.

**ActaPractica.limites_conservacion — Descripción:**

> Limitaciones conocidas de los datos o del conjunto exigible que se ha podido conservar. Su ausencia no certifica completitud. Describir un dato faltante no satisface la obligación de conservarlo si es esencial; un límite individual no borra hechos válidos ya registrados.

**ActaPractica.limites_efectos — Descripción:**

> Efectos limitados o pendientes y su fundamento cuando sean necesarios para interpretar el registro: validez, evaluación, satisfacción, certificación u otro efecto identificado. No equivale a borrar un hecho ocurrido ni convierte una condición pendiente en impedimento universal. Los efectos se determinan desde las reglas responsables, no por este texto aislado.

**ActaPractica.incidencias — Descripción:**

> Circunstancias e incidencias pertinentes para interpretar lo ocurrido y las condiciones aplicadas. Su registro no implica automáticamente inexistencia, invalidez total, ausencia o anulación, ni autoriza modificar libremente el histórico. Las causas y efectos se conservan en su ámbito responsable.

**ActaPractica.observaciones — Descripción:**

> Anotaciones complementarias del registro. No sustituyen identidad, contexto, fundamento, autorización, evidencia o conservación histórica y no acreditan realización, aptitud, reconocimiento, certificación, visado o retribución.

**ActaPractica.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. False retira nuevos usos ordinarios salvo actuaciones específicas autorizadas, conservando identidad, relaciones e histórico. No significa cancelación, ausencia, invalidación, finalización, aprobado o eliminación; no modifica otros registros en cascada ni informa deleted_at.

**ActaPractica.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**ActaPractica.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**ActaPractica.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**ActaPractica.fechas_realizacion — Descripción:**

> Colección derivada de Fechas cuyo elemento asociado es esta realización. Grupo inicial 222400 — Fechas del ciclo de vida de la práctica; para este uso se admiten 2224000001 Inicio efectivo, 2224000002 Fin efectivo, 2224000003 Realización, 2224000006 Inicio previsto, 2224000007 Fin previsto, 2224000008 Inicio confirmado, 2224000009 Fin confirmado, 2224000010 Cancelación y 2224000011 Reprogramación. Confirmación o previsión no acreditan ejecución. Contextos y periodos diferenciados, sin imponer todas las Fechas o una por Tipo.

**ActaPractica.enlaces — Descripción:**

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

### 4.2. AlumnoActaPractica

**Clase — Descripción, conservar:**

> Representa la participación y, cuando corresponda, el Resultado individual de un AlumnoActa respecto de una ActaPractica concreta. Puede conservar asistencia, participación, Estado, duración reconocida, incidencias, observaciones, validación y demás información individual necesaria, sin implicar automáticamente la satisfacción de una TituloPractica.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | vacío | ReadOnly, Identificación |
| contexto_participacion | string | 1 | vacío | ninguna |
| referencia_condiciones | string | 1 | vacío | ninguna |
| fundamento_registro | string | 1 | vacío | ninguna |
| duracion_prevista_individual_horas | decimal | 0..1 | vacío | ninguna |
| duracion_realizada_horas | decimal | 0..1 | vacío | ninguna |
| duracion_reconocida_horas | decimal | 0..1 | vacío | ninguna |
| fundamento_duracion_reconocida | string | 0..1 | vacío | ninguna |
| puntuacion | decimal | 0..1 | vacío | ninguna |
| escala_puntuacion | string | 0..1 | vacío | ninguna |
| criterio_evaluacion | string | 0..1 | vacío | ninguna |
| fundamento_resultado | string | 0..1 | vacío | ninguna |
| validada | boolean | 0..1 | vacío | ninguna |
| fundamento_validacion | string | 0..1 | vacío | ninguna |
| limites_conservacion | string | 0..1 | vacío | ninguna |
| limites_efectos | string | 0..1 | vacío | ninguna |
| incidencias | string | 0..1 | vacío | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |
| fechas_participacion | Fecha | 0..* | vacío | Derived, ReadOnly, Unique de colección |
| enlaces | Enlace | 0..* | vacío | Derived, ReadOnly, Unique de colección |

**AlumnoActaPractica.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**AlumnoActaPractica.contexto_participacion — Descripción:**

> Contexto suficiente de la participación efectiva del AlumnoActa en esta realización concreta, con alcance de asistencia, hechos individuales y condiciones pertinentes. No admite blanco. No representa mera previsión, ausencia total, exención o reconocimiento de un antecedente; la información común de lugar, recursos o docentes permanece en la realización responsable.

**AlumnoActaPractica.referencia_condiciones — Descripción:**

> Referencia trazable suficiente a las condiciones individuales realmente comprobadas en el momento funcional pertinente. No admite blanco; las circunstancias pueden cambiar desde la incorporación al Acta y deben reevaluarse cuando afecten a la actuación. Conservar cada contexto utilizado no significa congelar la situación futura ni reconstruir el pasado desde valores actuales.

**AlumnoActaPractica.fundamento_registro — Descripción:**

> Fundamento suficiente y no blanco de la participación efectiva que se conserva, con procedencia, alcance y referencias de evidencia pertinentes. No acredita validez académica por ser un texto ni sustituye evidencia y conservación recuperable. Una realización material con incidencia se mantiene fiel a lo ocurrido, con sus efectos delimitados.

**AlumnoActaPractica.duracion_prevista_individual_horas — Descripción:**

> Previsión temporal específica del participante cuando difiera o necesite conservarse con significado propio, en horas decimales no negativas. No duplica obligatoriamente la previsión colectiva ni constituye una participación efectiva por sí sola. Ausencia no es cero; no se usa para crear un registro ficticio de quien no participó.

**AlumnoActaPractica.duracion_realizada_horas — Descripción:**

> Tiempo individual materialmente realizado y sustentado, en horas decimales no negativas. No se copia automáticamente de la realización colectiva o del tiempo de Instructor. Ausencia no es cero; conserva el alcance individual y no determina por sí solo horas reconocidas, Resultado o satisfacción académica.

**AlumnoActaPractica.duracion_reconocida_horas — Descripción:**

> Duración individual que se admite como acreditable dentro del alcance y condiciones de esta participación, en horas decimales no negativas. No se identifica automáticamente con el tiempo material realizado, horas certificadas o reconocimiento de un antecedente de otra realización. Requiere fundamento_duracion_reconocida suficiente si se informa; ausencia no es cero.

**AlumnoActaPractica.fundamento_duracion_reconocida — Descripción:**

> Fundamento suficiente y no blanco cuando exista duracion_reconocida_horas: criterio, condiciones, alcance y versión o evidencia que permiten interpretarla. No regla universal de conversión o de equivalencia, ni derecho académico por el mero dato. Si difiere del tiempo realizado debe poder explicarse de forma válida sin modificar el hecho original.

**AlumnoActaPractica.puntuacion — Descripción:**

> Valor numérico de una evaluación individual cuando sea aplicable y esté sustentado. Ausencia no es cero. Exige escala_puntuacion y criterio_evaluacion suficientes; no rango universal, umbral de aprobado o conversión desde un orden de Tipo. No determina por sí sola aptitud, validación o satisfacción de una exigencia.

**AlumnoActaPractica.escala_puntuacion — Descripción:**

> Descripción suficiente de la escala que da significado a puntuacion: unidades, rango, sentido y precisión o referencia estable pertinente. Obligatoria y no blanca cuando se informe puntuacion. Se conserva su contexto o versión; no se sustituye por la escala actual ni por una etiqueta sin criterio interpretable.

**AlumnoActaPractica.criterio_evaluacion — Descripción:**

> Criterio de evaluación aplicado, con su alcance y versión o fuente suficiente cuando corresponda. Obligatorio para interpretar una puntuación y suficiente para las afirmaciones evaluativas realizadas. No fabrica un umbral normativo, Resultado o evaluación donde no sean exigibles.

**AlumnoActaPractica.fundamento_resultado — Descripción:**

> Fundamento suficiente del Resultado conservado cuando exista: hecho evaluativo, criterio, contexto y referencias de evidencia pertinentes. Debe bastar para interpretar la valoración, incluida una valoración pendiente expresamente conocida. No equivale a que el Resultado esté validado o satisfaga cualquier TituloPractica.

**AlumnoActaPractica.validada — Descripción:**

> True expresa validación favorable comprobada de esta participación para el contexto y alcance identificados; false que una comprobación efectuada no permite validarla en ese alcance. Ausencia significa validación no determinada aquí, nunca false por defecto. Requiere fundamento_validacion suficiente cuando se informe y no sustituye Resultado, certificación, reconocimiento o satisfacción de toda exigencia.

**AlumnoActaPractica.fundamento_validacion — Descripción:**

> Fundamento suficiente y no blanco cuando validada esté determinada: comprobaciones, condiciones, momento de exigibilidad, alcance y efectos de la decisión. Una validación posterior preserva la anterior que deba interpretarse; no autoriza regularizar una condición que debía ser previa ni borra un hecho material con incidencia.

**AlumnoActaPractica.limites_conservacion — Descripción:**

> Limitaciones conocidas de los datos o del conjunto exigible que se ha podido conservar. Su ausencia no certifica completitud. Describir un dato faltante no satisface la obligación de conservarlo si es esencial; un límite individual no borra hechos válidos ya registrados.

**AlumnoActaPractica.limites_efectos — Descripción:**

> Efectos limitados o pendientes y su fundamento cuando sean necesarios para interpretar el registro: validez, evaluación, satisfacción, certificación u otro efecto identificado. No equivale a borrar un hecho ocurrido ni convierte una condición pendiente en impedimento universal. Los efectos se determinan desde las reglas responsables, no por este texto aislado.

**AlumnoActaPractica.incidencias — Descripción:**

> Circunstancias e incidencias pertinentes para interpretar lo ocurrido y las condiciones aplicadas. Su registro no implica automáticamente inexistencia, invalidez total, ausencia o anulación, ni autoriza modificar libremente el histórico. Las causas y efectos se conservan en su ámbito responsable.

**AlumnoActaPractica.observaciones — Descripción:**

> Anotaciones complementarias del registro. No sustituyen identidad, contexto, fundamento, autorización, evidencia o conservación histórica y no acreditan realización, aptitud, reconocimiento, certificación, visado o retribución.

**AlumnoActaPractica.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. False retira nuevos usos ordinarios salvo actuaciones específicas autorizadas, conservando identidad, relaciones e histórico. No significa cancelación, ausencia, invalidación, finalización, aprobado o eliminación; no modifica otros registros en cascada ni informa deleted_at.

**AlumnoActaPractica.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**AlumnoActaPractica.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**AlumnoActaPractica.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**AlumnoActaPractica.fechas_participacion — Descripción:**

> Colección derivada de Fechas cuyo elemento asociado es esta participación efectiva. Grupo inicial 222401 — Fechas de participación individual en práctica: 2224010001 Inicio efectivo, 2224010002 Fin efectivo, 2224010003 Evaluación, 2224010004 Validación y 2224010005 Caducidad de efectos cuando proceda. No impone todas las Fechas, caducidad universal o una única por Tipo. Mantiene contextos, revisiones y periodos; no copia datos colectivos sin necesidad individual.

**AlumnoActaPractica.enlaces — Descripción:**

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

### 4.3. ActaPracticaInstructor

**Clase — Descripción, conservar:**

> Representa la intervención concreta de un Instructor en una ActaPractica con responsabilidad e información propias. Puede conservar función, responsabilidad, duración, participación efectiva, observaciones y demás circunstancias necesarias para interpretar la intervención docente, manteniéndose diferenciada de ActaInstructor y AlumnoActaInstructor.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | vacío | ReadOnly, Identificación |
| contexto_intervencion | string | 1 | vacío | ninguna |
| referencia_condiciones | string | 1 | vacío | ninguna |
| responsabilidad | string | 0..1 | vacío | ninguna |
| intervencion_efectiva | boolean | 0..1 | vacío | ninguna |
| duracion_intervencion_horas | decimal | 0..1 | vacío | ninguna |
| fundamento_registro | string | 0..1 | vacío | ninguna |
| limites_conservacion | string | 0..1 | vacío | ninguna |
| limites_efectos | string | 0..1 | vacío | ninguna |
| incidencias | string | 0..1 | vacío | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |
| fechas_intervencion | Fecha | 0..* | vacío | Derived, ReadOnly, Unique de colección |
| enlaces | Enlace | 0..* | vacío | Derived, ReadOnly, Unique de colección |

**ActaPracticaInstructor.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**ActaPracticaInstructor.contexto_intervencion — Descripción:**

> Contexto suficiente de la intervención concreta del Instructor en esta realización, distinguiendo previsión y actuación efectiva cuando proceda. No admite blanco ni presupone función general en todo el Acta, tutoría individual, relación laboral o permiso de acceso.

**ActaPracticaInstructor.referencia_condiciones — Descripción:**

> Referencia trazable suficiente a las condiciones, capacitación, habilitación y fuentes que deban interpretarse en esta intervención. No admite blanco. La situación del Instructor se comprueba para el momento y alcance aplicables; no se acredita por la función seleccionada ni se reconstruye sólo desde su capacitación actual.

**ActaPracticaInstructor.responsabilidad — Descripción:**

> Responsabilidad concreta asumida en la intervención cuando deba conservarse, con alcance y referencia suficientes. No implica principalidad universal, facultad de seguridad, obligación laboral o capacidad de validar cualquier Resultado. No copia automáticamente el indicador histórico de responsable general del Acta.

**ActaPracticaInstructor.intervencion_efectiva — Descripción:**

> True expresa intervención docente efectivamente sustentada y false que consta que no intervino en el alcance identificado. Ausencia significa hecho no determinado, no ausencia efectiva. La asignación, previsión o condición de Instructor no la prueban; una intervención parcial se conserva con su contexto y límites reales.

**ActaPracticaInstructor.duracion_intervencion_horas — Descripción:**

> Tiempo individual de intervención del Instructor, en horas decimales no negativas cuando se conozca. Ausencia no es cero ni copia de la duración colectiva. Las horas-persona de docentes simultáneos no multiplican tiempo recibido y las de una ejecución combinada no se suman sin criterio o se imputan íntegramente a cada práctica por defecto; no generan retribución automática.

**ActaPracticaInstructor.fundamento_registro — Descripción:**

> Fundamento del hecho efectivo que se conserva, con procedencia, alcance y referencias de evidencia pertinentes cuando corresponda; puede faltar mientras sólo exista organización prevista. No acredita validez académica por ser un texto ni sustituye evidencia y conservación recuperable. Una realización material con incidencia se mantiene fiel a lo ocurrido, con sus efectos delimitados.

**ActaPracticaInstructor.limites_conservacion — Descripción:**

> Limitaciones conocidas de los datos o del conjunto exigible que se ha podido conservar. Su ausencia no certifica completitud. Describir un dato faltante no satisface la obligación de conservarlo si es esencial; un límite individual no borra hechos válidos ya registrados.

**ActaPracticaInstructor.limites_efectos — Descripción:**

> Efectos limitados o pendientes y su fundamento cuando sean necesarios para interpretar el registro: validez, evaluación, satisfacción, certificación u otro efecto identificado. No equivale a borrar un hecho ocurrido ni convierte una condición pendiente en impedimento universal. Los efectos se determinan desde las reglas responsables, no por este texto aislado.

**ActaPracticaInstructor.incidencias — Descripción:**

> Circunstancias e incidencias pertinentes para interpretar lo ocurrido y las condiciones aplicadas. Su registro no implica automáticamente inexistencia, invalidez total, ausencia o anulación, ni autoriza modificar libremente el histórico. Las causas y efectos se conservan en su ámbito responsable.

**ActaPracticaInstructor.observaciones — Descripción:**

> Anotaciones complementarias del registro. No sustituyen identidad, contexto, fundamento, autorización, evidencia o conservación histórica y no acreditan realización, aptitud, reconocimiento, certificación, visado o retribución.

**ActaPracticaInstructor.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. False retira nuevos usos ordinarios salvo actuaciones específicas autorizadas, conservando identidad, relaciones e histórico. No significa cancelación, ausencia, invalidación, finalización, aprobado o eliminación; no modifica otros registros en cascada ni informa deleted_at.

**ActaPracticaInstructor.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**ActaPracticaInstructor.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**ActaPracticaInstructor.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**ActaPracticaInstructor.fechas_intervencion — Descripción:**

> Colección derivada de Fechas cuyo elemento asociado es esta intervención de Instructor. Grupo inicial 222402 — Fechas de intervención docente en práctica: 2224020001 Inicio efectivo y 2224020002 Fin efectivo. Periodos identificables con precisión y contexto conocidos; sin extremos ficticios, fecha de cada Tipo obligatoria o unicidad universal. No sustituye fechas de capacitación, función general, seguridad o realización colectiva.

**ActaPracticaInstructor.enlaces — Descripción:**

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

## 5. Asociaciones del alcance y descripciones

### 5.1. ActaPractica–Acta: acta

**Nombre de asociación:** `practicasActa`. **Propietario:** Actas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Acta | acta | 1 |
| ActaPractica | realizaciones_practica | 0..* |

**Descripción:**

> Relaciona cada ActaPractica con el Acta en cuyo contexto se organiza y realiza. Cada ActaPractica pertenece exactamente a un Acta y un Acta puede contener cero o múltiples realizaciones de práctica.

### 5.2. ActaPractica–Practica: practica

**Nombre de asociación:** `practicaRealizada`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Practica | practica | 1 |
| ActaPractica | realizaciones | 0..* |

**Descripción:**

> Relaciona cada ActaPractica con la Practica reutilizable que se materializa en dicha realización. Cada ActaPractica corresponde exactamente a una Practica y una Practica puede disponer de cero o múltiples realizaciones.

### 5.3. ActaPractica–ContenidoPractica: contenidos_desarrollados

**Nombre de asociación:** `contenidosDesarrollados`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| ContenidoPractica | contenidos_desarrollados | 0..* |
| ActaPractica | realizaciones_practica | 0..* |

**Descripción:**

> Relaciona las realizaciones concretas con los contenidos internos efectivamente desarrollados. Una ActaPractica puede desarrollar cero o múltiples ContenidoPractica y un ContenidoPractica puede desarrollarse en cero o múltiples ActaPractica. La asociación no convierte la definición de contenido en realización ni implica por sí misma cumplimiento individual.

### 5.4. AlumnoActaPractica–AlumnoActa: alumno_acta

**Nombre de asociación:** `practicasAlumno`. **Propietario:** Actas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| AlumnoActa | alumno_acta | 1 |
| AlumnoActaPractica | participaciones_practicas | 0..* |

**Descripción:**

> Relaciona un AlumnoActa con sus participaciones individuales en realizaciones de práctica. Cada AlumnoActaPractica corresponde exactamente a un AlumnoActa y un AlumnoActa puede conservar cero o múltiples participaciones.

### 5.5. AlumnoActaPractica–ActaPractica: acta_practica

**Nombre de asociación:** `participacionPractica`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| ActaPractica | acta_practica | 1 |
| AlumnoActaPractica | participaciones_individuales | 0..* |

**Descripción:**

> Relaciona una ActaPractica con las participaciones individuales producidas en su contexto. Cada AlumnoActaPractica corresponde exactamente a una ActaPractica y una realización puede disponer de cero o múltiples participaciones individuales.

### 5.6. ActaPracticaInstructor–ActaPractica: acta_practica

**Nombre de asociación:** `docenciaPractica`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| ActaPractica | acta_practica | 1 |
| ActaPracticaInstructor | intervenciones_docentes | 0..* |

**Descripción:**

> Relaciona una ActaPractica con las intervenciones concretas de Instructores. Cada ActaPracticaInstructor corresponde exactamente a una ActaPractica y una realización puede conservar cero o múltiples intervenciones docentes.

### 5.7. ActaPracticaInstructor–Instructor: instructor

**Nombre de asociación:** `instructorPractica`. **Propietario:** Personas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Instructor | instructor | 1 |
| ActaPracticaInstructor | intervenciones_practicas | 0..* |

**Descripción:**

> Relaciona un Instructor con sus intervenciones concretas en realizaciones de práctica. Cada ActaPracticaInstructor corresponde exactamente a un Instructor y un Instructor puede conservar cero o múltiples intervenciones.

### 5.8. ActaPractica–Tipo: estado_realizacion

**Nombre de asociación:** `estadoRealizacion`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | estado_realizacion | 0..1 |
| ActaPractica | realizaciones_practica_por_estado | 0..* |

**Descripción:**

> Clasifica opcionalmente el seguimiento de esta realización mediante Tipo del grupo inicial 200005 — Estados de Práctica: 2000050001 Planificada, 2000050002 Realizada, 2000050003 Pendiente, 2000050004 Anulada y 2000050005 Revisada. La etiqueta no demuestra ejecución íntegra, validez, participación individual o satisfacción de una exigencia. No estado inicial automático; anulación o revisión no borran hechos materiales y activo es disponibilidad independiente.

### 5.9. ActaPractica–Tipo: modalidad_prevista

**Nombre de asociación:** `modalidadPrevista`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | modalidad_prevista | 0..1 |
| ActaPractica | realizaciones_por_modalidad_prevista | 0..* |

**Descripción:**

> Identifica opcionalmente la modalidad organizativa prevista mediante Tipo del grupo inicial 211310 — Modalidades disponibles de práctica: 2113100001 Presencial, 2113100002 Semipresencial, 2113100003 Intensiva, 2113100004 Ordinaria, 2113100005 Complementaria y 2113100006 Recuperación. Sólo se selecciona una opción pertinente y admisible; las opciones describen dimensiones distintas y no agotan las condiciones del contexto. No se convierte previsión en utilización efectiva ni se impone una modalidad o régimen normativo por etiqueta.

### 5.10. ActaPractica–Tipo: modalidad_efectiva

**Nombre de asociación:** `modalidadEfectiva`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | modalidad_efectiva | 0..1 |
| ActaPractica | realizaciones_por_modalidad_efectiva | 0..* |

**Descripción:**

> Identifica opcionalmente la modalidad realmente utilizada mediante Tipo del grupo inicial 211310 — Modalidades disponibles de práctica: 2113100001 Presencial, 2113100002 Semipresencial, 2113100003 Intensiva, 2113100004 Ordinaria, 2113100005 Complementaria y 2113100006 Recuperación. Se determina desde hechos sustentados y no se copia automáticamente de la previsión o la exigencia del Titulo. No prueba validez del régimen, suficiencia de descansos o cumplimiento; el contexto conserva las dimensiones, cambios y versión aplicables.

### 5.11. AlumnoActaPractica–Tipo: estado_participacion

**Nombre de asociación:** `estadoParticipacion`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | estado_participacion | 0..1 |
| AlumnoActaPractica | participaciones_practicas_por_estado | 0..* |

**Descripción:**

> Clasifica opcionalmente el recorrido de una participación efectiva mediante Tipo del grupo inicial 200007 — Estados de participación práctica: 2000070001 En curso, 2000070002 Finalizada y 2000070003 Interrumpida. No representa alumno previsto que no participó, Resultado, validación, disponibilidad o satisfacción académica. Finalizada no equivale a apta; no etiqueta inicial automática ni duplicación de la participación por cambiar estado.

### 5.12. AlumnoActaPractica–Tipo: resultado

**Nombre de asociación:** `resultado`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | resultado | 0..1 |
| AlumnoActaPractica | participaciones_practicas_por_resultado | 0..* |

**Descripción:**

> Conserva opcionalmente la valoración individual mediante Tipo del grupo inicial 200011 — Resultados de Práctica; para este uso se admiten 2000110001 Apto, 2000110002 No apto y 2000110003 Pendiente. Pendiente es una situación evaluativa expresamente conocida, no falta de dato convertida en Resultado. No presentado y Exento conservan su procedencia histórica y quedan fuera de este uso de participación efectiva. La selección exige fundamento; no acredita validación, certificación o satisfacción automática de TituloPractica.

### 5.13. ActaPracticaInstructor–Tipo: funcion_docente

**Nombre de asociación:** `funcionDocente`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | funcion_docente | 0..1 |
| ActaPracticaInstructor | intervenciones_practicas_por_funcion | 0..* |

**Descripción:**

> Clasifica opcionalmente la función concreta del Instructor mediante Tipo del grupo inicial 211401 — Instructor por rol funcional: 2114010001 Principal, 2114010002 Coordinador, 2114010003 Evaluador, 2114010004 Auxiliar y 2114010005 Tutor. Sólo la función pertinente y sustentada; no obliga a principal universal ni crea capacitación, permiso, función general de Acta, valoración o retribución por selección. Se conserva la responsabilidad concreta de la intervención.

## 6. Contratos de integridad, evolución y límites

1. ActaPractica tiene exactamente un Acta y una Practica. AlumnoActaPractica relaciona exactamente un AlumnoActa con la realización en que participó realmente; ActaPracticaInstructor relaciona exactamente una realización con un Instructor. No FK escalares paralelas. Comprobar correspondencia del Acta y del contexto individual; no aceptar participación de otra Acta por coincidir Practica ni reasignar extremos para un traslado o reconocimiento. Un supuesto diferente requiere fuente responsable suficiente, no un permiso genérico de la asociación.
2. ActaPractica puede ser organizada antes de ejecutarse, pero estado, modalidad, calendario, confirmación, asignación o activo no demuestran ejecución. Realizacion_completa sólo se informa sobre hecho sustentado: true íntegro, false parcial, ausencia no determinada. Las condiciones distinguen sujeto, responsable, momento de exigibilidad, posible regularización y efecto; un Requisito pendiente no es veto universal. Conservar el hecho material con incidencia no lo declara válido ni autoriza retrospectivamente un incumplimiento impeditivo.
3. AlumnoActaPractica se constituye para participación efectiva sustentada, con contexto, referencia_condiciones y fundamento_registro suficientes y no blancos. No fila ficticia por previsión, ausencia total, alumno no presentado, exención o antecedente reconocido. La ausencia/incidencia/previsión exigible sigue su mecanismo responsable; no se pierde esa necesidad por excluirla de la participación efectiva. Si el alumno participa después, vincular la realización real correspondiente sin borrar su historia o cambiar la participación anterior de realización.
4. Las circunstancias del alumno se reevalúan cuando afectan a la realización, validación o efecto; no quedan congeladas al incorporarse al Acta. Conservar qué condiciones se usaron en cada actuación no impide nueva comprobación con hechos posteriores. No reconstruir el pasado consultando sólo Acta, Practica, Titulo, Instructor, Normativa o Configuracion actuales. Un incumplimiento de condición previa no se corrige retroactivamente por cumplirla después.
5. Evitar duplicados equivalentes de realización, participación o intervención. Cambios de estado, nueva puntuación, reprogramación o solicitud reiterada no crean otra identidad automáticamente. Código opcional distingue valores informados en el Acta tras normalización; no blanco si existe. La clave física, normalización, equivalencia y posibles periodos/funciones de intervención se concretarán antes de datos, sin imponer UK universal a pares por copiar el histórico.
6. Duraciones en horas decimales y no negativas; ausencia no cero y cero sólo con fundamento. Separar duración prevista/material de realización, previsión individual específica, duración individual material, horas reconocidas/acreditables y horas-persona de Instructor. No copiar duraciones colectivas a cada alumno o multiplicarlas por docentes simultáneos. Horas reconocidas requieren fundamento suficiente; diferencias con tiempo material deben ser explicables por condiciones/criterio válidos, no por una fórmula universal. No horas certificadas por el mero atributo.
7. Cuando importen distribución interna, descansos, singladuras, guardias, simulación, límites por sesión o periodos, no validarlos únicamente con una suma total. TramoActaPractica se usa sólo si la granularidad necesita identidad/histórico propios, según su fuente. No nueva sesión por cada intervalo o frase de programa. Fechas incompletas, pausas y solapamientos requieren criterio explícito antes de calcular; no suma automática de tramos solapados o de ejecuciones combinadas.
8. Puntuacion exige escala_puntuacion y criterio_evaluacion suficientes y no blancos; validar rango, unidades, precisión y sentido contra esa escala, sin escoger 0–10, umbral o redondeo por costumbre. Resultado opcional exige fundamento_resultado; no todas las prácticas requieren evaluación. Apto/No apto/Pendiente de 2000110001–0003 no son satisfacción, título, certificación o validación automática. Pendiente no sustituye un dato desconocido; No presentado/Exento de procedencia histórica quedan fuera del uso efectivo, sin eliminarlos del catálogo.
9. Validada es Boolean opcional sin inicial, manteniendo la intención histórica de validación y diferenciando true, false y ausencia. Ambos valores determinados requieren fundamento_validacion suficiente con contexto/momento/alcance; false es comprobación no favorable, no desconocimiento. Validación puede tener efectos limitados y no equivale a Resultado favorable o satisfacción de cualquier TituloPractica. Conservación de decisiones/revisiones anteriores antes de sobrescribir es obligación, no implementación acreditada por updated_at o strings.
10. Estado_realizacion 200005 y estado_participacion 200007 son dimensiones distintas de activo, Resultado y validada. Una participación puede finalizar sin valoración favorable o quedar interrumpida después de participación real. Anulación, invalidación, rectificación o desactivación conservan hechos y sus límites de efectos. No booleano finalizada duplicado por copiar teoría ni selección automática de Tipo por ausencia, posición, prefijo o valor inicial.
11. Instructor, su función, responsabilidad y participación efectiva son contextuales. No intervención efectiva por asignación general, habilitación por etiqueta, función general en todo el Acta por intervenir aquí o docente universal obligatorio. Mantener independientes ActaInstructor, AlumnoActaInstructor y ActaPracticaInstructor. Una consecuencia económica sólo se interpreta en el modelo económico mediante su causante cuando corresponda; no obligación o retribución automática por horas o responsabilidad.
12. Modalidades 211310 se reutilizan con selección opcional pertinente; sus seis hojas mezclan dimensiones organizativas, por lo que ninguna etiqueta sustituye contexto, régimen, descansos o cumplimiento. Modalidad efectiva procede de hechos, no copia de prevista o de TituloPractica. Funcion_docente usa 211401 con admisión contextual, no ramas históricas 214000/214001/214002 importadas sin correspondencia. No nuevo código, capacidad jurídica o regla ejecutable por añadir hoja.
13. Conservar asociación potencial N:M con ContenidoPractica efectivamente desarrollado; no programa entero realizado por existir una referencia ni copia de ContenidoTeorico. Detalle puede faltar cuando no sea exigible. Si la combinación requiere duración, orden, cobertura, incidencia o evidencia propias, revisar su representación antes de ocultar datos en la asociación simple. No TituloPractica directo o PracticaTipo duplicado por las dos alternativas históricas pendientes; satisfacción/reconocimiento conservan antecedentes y responsabilidad propia.
14. Localización según DC-022: LugarPractica específico de ActaPractica 0..1; si falta, referencia suficiente mediante Acta–ActaCentro–Centro. No Centro principal estable de Empresa, aforo universal, espacio interno obligatorio o N:M de lugares por excepción multilugar. Tramo puede aportar lugar propio, con fallback a lugar de ActaPractica y después Centro. Lugar previsto/asignado/comunicado/efectivo y cambios deben poder reconstruirse; cambiar el vínculo actual no basta para conservarlos. No duplicar lugares colectivos en cada alumno.
15. DC-017 mantiene realización combinada con dos o más ActaPractica, cada una con cero o una combinación. Conservar identidad, Practica, participación, condiciones y efectos de cada una. Coincidencia temporal no obliga a combinación; ejecución compartida no crea realizaciones ficticias ni dobla tiempos o satisfacción académica. Tres asociaciones externas existentes de localización/tramos/combinación quedan intactas en este bloque y se revisan en sus vistas responsables, sin ampliar sus clases por analogía.
16. Recurso previsto, asignado/reservado y utilizado son distintos; desplazamiento no es uso formativo de Buque, Vehiculo o Remolque. Contextos y referencias de recursos deben ser suficientes y resolubles, sin convertir texto inespecífico en relación ejecutable. Este bloque no cierra el detalle estructural de utilización de Buque, otras relaciones logísticas, ausencias/previsiones sin participación efectiva o actuaciones preparatorias con identidad propia: revisar sus mecanismos responsables antes de generación/uso real. No clase universal ActuacionPreparatoria o recurso por copiar un nombre. Condiciones de seguro, autorización, comunicación o pago no se imputan artificialmente al alumno.
17. Fechas derivadas con único elemento asociado, Tipo, significado, precisión y contexto. Previstas/confirmadas/efectivas distintas; no todas obligatorias, única por Tipo o última por defecto. No emparejar inicio/fin de versiones o periodos diferentes, completar componentes ficticios, imponer caducidad universal o usar timestamps como Fechas funcionales. Evaluación/validación y caducidad individual se conservan con su participante; la definición general de Practica mantiene otras Fechas responsables.
18. Enlaces localizan evidencia/documentación sin demostrar autenticidad, aplicabilidad o suficiencia; no sustituyen Documento, Acreditacion o CumplimientoRequisito. Las comunicaciones, certificación, visado y satisfacción mantienen sus fuentes; no Resultado de Examen o emisión de Titulo por este registro. No duplicar la realización histórica para reconocerla en destino. Auditoria sólo consultable por Administrador del Sistema y complementaria del histórico funcional.
19. Activo=true expresa disponibilidad; false no anula, invalida, finaliza o elimina hechos y no informa deleted_at ni modifica otros registros en cascada. Antes de escrituras/decisiones reales construir y verificar conservación recuperable de condiciones, recursos, ubicaciones, tiempos, hechos y decisiones, con referencias estables. Contexto, referencia_condiciones, updated_at y Auditoria no la ejecutan. Limites_conservacion no certifica completitud al estar vacío; describir el dato faltante no satisface una obligación esencial. Un fallo individual no borra registros válidos de otros participantes.
20. Alcance construido de esta ampliación: tres perfiles completos y trece asociaciones visibles; no todas las responsabilidades globales de prácticas o recursos quedan detalladas. No métodos CRUD, estereotipo particionable, motor/DDL/UK físicos, algoritmos académicos, cargas o regla legal nueva acreditados. 

## 7. Relaciones compartidas fuera del alcance

Conservar identidad, propietario, extremos, multiplicidades, roles actuales y Documentation de las siguientes relaciones. No se añaden a las trece de la ampliación ni se redefinen desde esta fuente; se verifican como dependencias.

| Relación responsable | ID | Multiplicidades y vista |
|---|---|---|
| ActaPractica–LugarPractica | b5BNJQWGAqAkAwzy | Lugar específico 0..1; inversa 0..*; DC-022 |
| ActaPractica–TramoActaPractica | b.rNJQWGAqAkAw0S | Una realización por tramo; cero o múltiples tramos; DC-022 |
| RealizacionPracticaCombinada–ActaPractica | blr1hQWGAqAkAzMp | Dos o más realizaciones por combinación; cero o una combinación por realización; DC-017 |

Los perfiles de LugarPractica, TramoActaPractica, RealizacionPracticaCombinada y las relaciones logísticas de uso de recursos mantienen su detalle pendiente o alcance propio; no quedan implementados por estas tres clases. Evitar alterar las vistas previas al ampliar clases compartidas.


## 8. Alcance de verificación

Contraste documental con `cursos.xmi`, realizado el 19 de noviembre de 2026: 3 clases, 64 atributos propios y 13 asociaciones del alcance. Se comprobaron nombres y tipos de atributos, multiplicidades, descripciones, propiedades UML indicadas y valores iniciales; en las asociaciones, nombres actuales, roles, multiplicidades y descripciones. El modelo no se modificó durante esta revisión.

El estado Consolidado corresponde al diseño documentado. Este contraste no acredita tablas creadas, corrección del ERD, mecanismos históricos ejecutables ni pruebas funcionales. Las imágenes mantienen su revisión independiente. Las referencias a otros documentos identifican dependencias y no implican que todos estén incluidos en esta entrega provisional.
