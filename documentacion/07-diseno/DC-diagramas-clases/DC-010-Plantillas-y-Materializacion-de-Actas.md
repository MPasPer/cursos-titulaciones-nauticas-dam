# DC-010 — Plantillas y materialización de Actas

**Descripción:** Define PlantillaActa, PlantillaPractica, PlantillaRecurso y sus contratos, relaciones y límites de interpretación.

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
| Identificador | DC-010 |
| Versión | 1.1 |
| Estado | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Fecha de creación | 2026-09-14 |
| Última revisión | 2026-11-19 |

## 1. Alcance

3 clases propias, 59 atributos y 8 asociaciones en el alcance de esta ficha. Las clases referenciadas mantienen su identidad y sus perfiles responsables. La definición documental distingue las condiciones funcionales de su implementación técnica.

## 2. Referencias del diseño

DOM-003 y DOM-004; CU-009, CU-080 y PRC-002; DC-003, DC-005, DC-008, DC-009, DC-018, DC-019 y DC-031. Las referencias identifican dependencias del diseño; no implican que todas sus fichas formen parte de esta entrega.

## 3. Clases y atributos

### 3.1. PlantillaActa

**Paquete propietario:** Actas.

> Representa una definición reutilizable destinada a facilitar la preparación y creación de Actas. Puede ser genérica o estar asociada como máximo a un Titulo y puede actuar como origen de múltiples Actas, sin constituir un hecho ocurrido ni mantener dependencia dinámica sobre las Actas ya materializadas. Conserva contexto, condiciones y fuentes de la propuesta; cada Acta debe determinar su contexto propio y conservar la procedencia pertinente sin recibir modificaciones posteriores automáticas.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| descripcion | string | 0..1 | — | — |
| contexto_reutilizacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| condiciones_materializacion | string | 1 | — | — |
| contexto_planificacion | string | 0..1 | — | — |
| condiciones_adaptacion | string | 0..1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

**PlantillaActa.id**


   > Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**ReadOnly:** true.
**Identificación:** true.

**PlantillaActa.codigo**


   > Referencia funcional de la plantilla cuando exista, interpretable dentro de su ámbito. No impone unicidad global ni sustituye su identidad interna.


**PlantillaActa.nombre**


   > Denominación legible de la definición reutilizable. No identifica un Acta concreta ni implica que exista una convocatoria o realización.


**PlantillaActa.descripcion**


   > Explicación complementaria del propósito y contenido reutilizable de la plantilla.


**PlantillaActa.contexto_reutilizacion**


   > Ámbito y finalidad en los que se propone reutilizar la plantilla, indicando las condiciones relevantes para interpretar su aplicación. Puede ser genérica o específica de un único Titulo; no acredita preparación suficiente de una futura Acta.


**PlantillaActa.referencia_condiciones**


   > Referencia interpretable al conjunto de condiciones aplicables a esta definición, con contexto suficiente para identificar sujeto, responsable, momento y efecto cuando corresponda. No equivale a una FK ni sustituye la evaluación de condiciones de cada Acta.


**PlantillaActa.referencia_fuente**


   > Procedencia identificable de los valores y condiciones reutilizables. Debe permitir interpretar su alcance y las referencias pertinentes; una mención genérica no acredita vigencia normativa o admisibilidad para cualquier Acta.


**PlantillaActa.condiciones_materializacion**


   > Criterios y límites para utilizar esta definición como propuesta inicial, distinguir valores propuestos de conceptos referenciados y relaciones a crear, y determinar qué condiciones deben concretarse en el Acta. No ordena crear automáticamente asignaciones o hechos efectivos.


**PlantillaActa.contexto_planificacion**


   > Orientaciones temporales reutilizables y su referencia funcional cuando existan. Una regla relativa no es una fecha de calendario; la programación concreta se determina para cada Acta con su contexto y condiciones.


**PlantillaActa.condiciones_adaptacion**


   > Cambios de la propuesta permitidos o sujetos a comprobación al preparar el Acta. La ausencia de información no equivale a libertad ilimitada ni a prohibición general; no cambia autorizaciones o condiciones obligatorias.


**PlantillaActa.limites_conservacion**


   > Alcance y límites conocidos de la definición y de su evolución conservada. Debe poder recuperarse el contexto utilizado al materializar cada Acta; este campo no implementa por sí solo versiones o instantáneas históricas.


**PlantillaActa.incidencias**


   > Incidencias pertinentes de la definición o de su reutilización conocidas en este contexto. No sustituyen incidencias ni decisiones propias de las Actas resultantes.


**PlantillaActa.enlaces**

**Único:** marcado — colección.

   > Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

**Derivado:** true.
**ReadOnly:** true.

**PlantillaActa.observaciones**


   > Información complementaria pertinente de la previsión reutilizable. No sustituye condiciones, fuentes, referencias o decisiones de materialización.


**PlantillaActa.activo**


   > Disponibilidad operativa de PlantillaActa para nuevas propuestas, inicialmente verdadera. Desactivar no borra su historia, cambia las Actas ya materializadas ni acredita ejecución o validez; no informa deleted_at ni desactiva elementos relacionados en cascada.


**PlantillaActa.created_at**


   > Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**ReadOnly:** true.

**PlantillaActa.updated_at**


   > Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.


**PlantillaActa.deleted_at**


   > Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.


### 3.2. PlantillaPractica

**Paquete propietario:** Practicas.

> Representa la previsión reutilizable de una Practica dentro de una PlantillaActa. Relaciona exactamente una PlantillaActa con exactamente una Practica y puede conservar obligatoriedad prevista, duración, número de sesiones, orden, planificación relativa, LugarPractica previsto, condiciones, observaciones y demás valores necesarios para preparar posteriormente un ActaPractica, sin representar una realización efectiva. La planificación relativa no fija por sí sola Fechas de calendario y la previsión de recursos conserva sus referencias y condiciones propias.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| contexto_prevision | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| finalidad | string | 0..1 | — | — |
| obligatoria_prevista | boolean | 0..1 | — | — |
| duracion_prevista_horas | decimal | 0..1 | — | — |
| numero_sesiones | int | 0..1 | — | — |
| orden | int | 1 | 0 | — |
| contexto_planificacion | string | 0..1 | — | — |
| dias_desde_inicio | int | 0..1 | — | — |
| hora_prevista | string | 0..1 | — | — |
| condiciones_adaptacion | string | 0..1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

**PlantillaPractica.id**


   > Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**ReadOnly:** true.
**Identificación:** true.

**PlantillaPractica.contexto_prevision**


   > Finalidad y contexto de esta inclusión concreta de una Practica en una PlantillaActa. Conserva identidad propia y no equivale a una realización ni obliga por su existencia a todos los alumnos.


**PlantillaPractica.referencia_condiciones**


   > Referencia interpretable a las condiciones de la previsión de práctica, distinguiendo su aplicación a la organización, la realización o un participante. La obligatoriedad contextual no se extiende automáticamente a todos los AlumnoActa.


**PlantillaPractica.referencia_fuente**


   > Procedencia identificable de la previsión y sus condiciones, suficiente para interpretar el ámbito y verificar su aplicación al preparar una Acta.


**PlantillaPractica.finalidad**


   > Finalidad contextual de incluir esta práctica cuando requiera explicación propia. No clasifica por texto como si fuera una selección de Tipo ni sustituye la Practica referenciada; el eventual clasificador específico requiere catálogo y selección definidos.


**PlantillaPractica.obligatoria_prevista**


   > Indica, cuando esté determinado, si la inclusión de la práctica se propone como obligatoria en el contexto y para el sujeto identificados por sus condiciones. Ausencia significa no determinado; false no permite omitir un requisito obligatorio aplicable.


**PlantillaPractica.duracion_prevista_horas**


   > Duración propuesta en horas para la futura realización, cuando conste y tenga significado definido. No duración realizada, suma de participaciones u horas académicamente reconocidas.


**PlantillaPractica.numero_sesiones**


   > Número de sesiones propuesto cuando se conozca. No crea sesiones ni equivale a sesiones efectivamente celebradas; el detalle de cada sesión requiere planificación propia.


**PlantillaPractica.orden**


   > Orden de presentación de la previsión dentro de su PlantillaActa, inicialmente cero. No impone precedencia temporal, prioridad normativa o unicidad de posición.


**PlantillaPractica.contexto_planificacion**


   > Regla temporal relativa y referencia de la futura Acta, con día o periodo, zona horaria cuando sea pertinente y condiciones de aplicación. Un único desplazamiento u hora no representa por sí solo una planificación de varias sesiones.


**PlantillaPractica.dias_desde_inicio**


   > Desplazamiento propuesto en días de calendario respecto al inicio de la futura Acta, cuando esa referencia sea aplicable y esté suficientemente definida. Cero corresponde al día de inicio; un valor negativo sólo es admisible si el contexto lo permite. No es una Fecha ni una duración lectiva.


**PlantillaPractica.hora_prevista**


   > Hora local propuesta y su contexto interpretable cuando exista, sin inventar fecha absoluta o precisión desconocida. Debe resolverse con la referencia temporal y zona aplicables; no demuestra comienzo efectivo.


**PlantillaPractica.condiciones_adaptacion**


   > Condiciones para confirmar, ajustar o sustituir esta previsión al preparar un ActaPractica. No otorga autorización por sí misma ni convierte una obligación contextual en una opción libre.


**PlantillaPractica.limites_conservacion**


   > Límites de la información e historia conservadas de la previsión. El ActaPractica materializado debe mantener sus propias condiciones y el contexto de origen pertinente sin depender de modificaciones posteriores de esta previsión.


**PlantillaPractica.incidencias**


   > Incidencias pertinentes de la previsión de práctica y su posible adaptación; no hechos, resultados o incidencias individuales de realización.


**PlantillaPractica.enlaces**

**Único:** marcado — colección.

   > Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

**Derivado:** true.
**ReadOnly:** true.

**PlantillaPractica.observaciones**


   > Información complementaria pertinente de la previsión reutilizable. No sustituye condiciones, fuentes, referencias o decisiones de materialización.


**PlantillaPractica.activo**


   > Disponibilidad operativa de PlantillaPractica para nuevas propuestas, inicialmente verdadera. Desactivar no borra su historia, cambia las Actas ya materializadas ni acredita ejecución o validez; no informa deleted_at ni desactiva elementos relacionados en cascada.


**PlantillaPractica.created_at**


   > Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**ReadOnly:** true.

**PlantillaPractica.updated_at**


   > Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.


**PlantillaPractica.deleted_at**


   > Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.


**Fecha y planificación relativa:** dias_desde_inicio es int y hora_prevista es string con contexto; ninguno se configura como Fecha. No se crea fechas_planificacion por analogía ni se asigna un código 222xxx a un desplazamiento. Véase §5 para el tratamiento explícito del antecedente TituloPlantillaFecha.


### 3.3. PlantillaRecurso

**Paquete propietario:** Actas.

> Representa la previsión reutilizable de un recurso dentro de una PlantillaActa con responsabilidad propia. Puede conservar finalidad, prioridad, obligatoriedad, orden, cantidad, condiciones, observaciones y demás características de la previsión. Puede ser general para toda la PlantillaActa o quedar contextualizado en una única PlantillaPractica, sin implicar asignación ni uso efectivo del recurso. Tipo de recurso y uso previsto son clasificaciones contextuales diferenciadas de la identidad del recurso; las referencias heterogéneas y la asignación efectiva conservan sus fases responsables.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| contexto_prevision | string | 1 | — | — |
| referencia_recurso | string | 0..1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| finalidad | string | 0..1 | — | — |
| prioridad | string | 0..1 | — | — |
| obligatoria_prevista | boolean | 0..1 | — | — |
| orden | int | 1 | 0 | — |
| cantidad | decimal | 0..1 | — | — |
| unidad_cantidad | string | 0..1 | — | — |
| condiciones_adaptacion | string | 0..1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

**PlantillaRecurso.id**


   > Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**ReadOnly:** true.
**Identificación:** true.

**PlantillaRecurso.contexto_prevision**


   > Necesidad y ámbito de la previsión de recurso, general de una PlantillaActa o específica de una única PlantillaPractica de esa misma plantilla. No demuestra reserva, disponibilidad, asignación o utilización.


**PlantillaRecurso.referencia_recurso**


   > Referencia funcional interpretable al recurso concreto propuesto, cuando se haya identificado, distinguiéndolo de su clase funcional. Su representación e integridad heterogéneas siguen pendientes del diseño responsable; un texto no sustituye un vínculo verificable ni acredita existencia o disponibilidad.


**PlantillaRecurso.referencia_condiciones**


   > Referencia interpretable a las condiciones de esta previsión, su sujeto, responsable, momento y efecto cuando proceda. Deben comprobarse para el Acta concreta; no implican condiciones idénticas para todos los recursos o actividades.


**PlantillaRecurso.referencia_fuente**


   > Procedencia identificable de la necesidad, condiciones y propuesta del recurso, con alcance suficiente para interpretar su reutilización. No certifica disponibilidad o autorización de uso.


**PlantillaRecurso.finalidad**


   > Explicación de para qué se propone el recurso en este contexto, cuando se necesite. Complementa la selección de uso previsto sin crear valores de catálogo por texto ni acreditar el hecho efectivo.


**PlantillaRecurso.prioridad**


   > Criterio de preferencia de esta propuesta frente a otras cuando esté definido. Debe ser interpretable y coherente con el uso previsto; no es una prioridad numérica universal ni una orden de asignación.


**PlantillaRecurso.obligatoria_prevista**


   > Carácter obligatorio conocido de la necesidad de recurso dentro del contexto identificado. Ausencia significa no determinado; false no revoca una obligación aplicable. Debe ser coherente con el significado de uso_previsto cuando éste describa obligatoriedad.


**PlantillaRecurso.orden**


   > Orden de presentación de la propuesta dentro de su contexto, inicialmente cero. No implica prioridad, secuencia de utilización o unicidad.


**PlantillaRecurso.cantidad**


   > Cantidad prevista cuando tenga sentido y unidad identificada. No cantidad efectivamente reservada o utilizada ni número de personas por defecto.


**PlantillaRecurso.unidad_cantidad**


   > Unidad o criterio con que se interpreta cantidad cuando se informe. No deducir horas, unidades físicas, plazas o sesiones por el nombre de la clase de recurso.


**PlantillaRecurso.condiciones_adaptacion**


   > Condiciones para confirmar o sustituir la propuesta al preparar el Acta, preservando las restricciones obligatorias. No confiere permisos ni permite modificar libremente recursos o hechos ya materializados.


**PlantillaRecurso.limites_conservacion**


   > Alcance y límites de la propuesta y su historia conservada, incluida la procedencia pertinente al materializar. No garantiza recuperación histórica mediante texto ni cambia asignaciones de Actas ya creadas.


**PlantillaRecurso.incidencias**


   > Incidencias propias de esta previsión de recurso. La falta de confirmación debe distinguirse de indisponibilidad acreditada y de una incidencia efectiva de utilización.


**PlantillaRecurso.enlaces**

**Único:** marcado — colección.

   > Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

**Derivado:** true.
**ReadOnly:** true.

**PlantillaRecurso.observaciones**


   > Información complementaria pertinente de la previsión reutilizable. No sustituye condiciones, fuentes, referencias o decisiones de materialización.


**PlantillaRecurso.activo**


   > Disponibilidad operativa de PlantillaRecurso para nuevas propuestas, inicialmente verdadera. Desactivar no borra su historia, cambia las Actas ya materializadas ni acredita ejecución o validez; no informa deleted_at ni desactiva elementos relacionados en cascada.


**PlantillaRecurso.created_at**


   > Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**ReadOnly:** true.

**PlantillaRecurso.updated_at**


   > Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.


**PlantillaRecurso.deleted_at**


   > Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.


**Clasificaciones, no atributos escalares:** tipo_recurso y uso_previsto se configuran mediante las dos asociaciones con Tipo de §4. No añadir tipo_recurso_id, uso_id, recurso_type o recurso_id como atributos UML.


## 4. Asociaciones

Los roles y multiplicidades se indican junto a la clase del extremo.

### 4.1. plantillasTitulo

**Nombre de asociación:** `plantillasTitulo`. **Propietario:** Titulaciones.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Titulo | titulo | 0..1 |
| PlantillaActa | plantillas_acta | 0..* |

**Descripción:**

> Relaciona opcionalmente una PlantillaActa con el Titulo para el que se ha definido específicamente. Cada PlantillaActa puede corresponder a cero o un Titulo y un Titulo puede disponer de cero o múltiples PlantillaActa. La ausencia de Titulo permite mantener plantillas genéricas reutilizables.


### 4.2. plantillaOrigen

**Nombre de asociación:** `plantillaOrigen`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| PlantillaActa | plantilla_origen | 0..1 |
| Acta | actas_materializadas | 0..* |

**Descripción:**

> Conserva la procedencia de un Acta creado a partir de una PlantillaActa. Cada Acta puede tener cero o una PlantillaActa de origen y una PlantillaActa puede utilizarse para crear cero o múltiples Actas. La relación no establece dependencia dinámica posterior entre plantilla y Acta materializada.


### 4.3. practicasPrevistas

**Nombre de asociación:** `practicasPrevistas`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| PlantillaActa | plantilla_acta | 1 |
| PlantillaPractica | practicas_previstas | 0..* |

**Descripción:**

> Relaciona una PlantillaActa con las previsiones de Practica que forman parte de su organización reutilizable. Cada PlantillaPractica pertenece exactamente a una PlantillaActa y una PlantillaActa puede disponer de cero o múltiples PlantillaPractica.


### 4.4. recursosPrevistos

**Nombre de asociación:** `recursosPrevistos`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| PlantillaActa | plantilla_acta | 1 |
| PlantillaRecurso | recursos_previstos | 0..* |

**Descripción:**

> Relaciona una PlantillaActa con las previsiones de recursos definidas para su preparación reutilizable. Cada PlantillaRecurso pertenece exactamente a una PlantillaActa y una PlantillaActa puede disponer de cero o múltiples PlantillaRecurso.


### 4.5. practicaPrevista

**Nombre de asociación:** `practicaPrevista`. **Propietario:** Practicas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Practica | practica | 1 |
| PlantillaPractica | previsiones_plantilla | 0..* |

**Descripción:**

> Relaciona cada PlantillaPractica con la Practica reutilizable prevista. Cada PlantillaPractica corresponde exactamente a una Practica y una Practica puede formar parte de cero o múltiples PlantillaActa mediante diferentes PlantillaPractica.


### 4.6. recursosPrevistos

**Nombre de asociación:** `recursosPrevistos`. **Propietario:** Practicas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| PlantillaPractica | plantilla_practica | 0..1 |
| PlantillaRecurso | recursos_previstos | 0..* |

**Descripción:**

> Permite contextualizar opcionalmente un PlantillaRecurso en una PlantillaPractica concreta. Cada PlantillaRecurso puede pertenecer a cero o una PlantillaPractica y una PlantillaPractica puede disponer de cero o múltiples PlantillaRecurso específicos. Cuando exista la relación, ambos elementos deben pertenecer a la misma PlantillaActa.


### 4.7. tipoRecurso

**Nombre de asociación:** `tipoRecurso`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | tipo_recurso | 0..1 |
| PlantillaRecurso | previsiones_recurso_por_tipo | 0..* |

**Descripción:**

> Clasifica opcionalmente PlantillaRecurso por su clase funcional del recurso propuesto mediante Tipo, con uso inicial 211500 y selección contextual admisible. Cada previsión puede tener cero o un Tipo en este papel y un Tipo puede clasificar cero o múltiples previsiones. No identifica por sí sola un recurso concreto ni acredita disponibilidad, asignación o uso efectivo.


### 4.8. usoPrevisto

**Nombre de asociación:** `usoPrevisto`. **Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | uso_previsto | 0..1 |
| PlantillaRecurso | previsiones_recurso_por_uso | 0..* |

**Descripción:**

> Clasifica opcionalmente PlantillaRecurso por su función o carácter previsto del recurso mediante Tipo, con uso inicial 211501 y selección contextual admisible. Cada previsión puede tener cero o un Tipo en este papel y un Tipo puede clasificar cero o múltiples previsiones. No identifica por sí sola un recurso concreto ni acredita disponibilidad, asignación o uso efectivo.

**Opciones de clasificación de PlantillaRecurso**

| Uso | Grupo vigente | Opciones iniciales |
|---|---|---|
| PlantillaRecurso.tipo_recurso | 211500 | 2115000001 centro; 2115000002 instructor; 2115000003 buque; 2115000004 lugar_practica; 2115000005 lugar_examen |
| PlantillaRecurso.uso_previsto | 211501 | 2115010001 obligatorio; 2115010002 opcional; 2115010003 recomendado; 2115010004 principal; 2115010005 secundario; 2115010006 alternativo; 2115010007 examen; 2115010008 practica |

Son correspondencias vigentes de DOM-004, no códigos nuevos ni Initial value. Los agrupadores no se seleccionan como valores finales por su longitud o nivel histórico. El selector contextual de DC-031 determina opciones admisibles. Un uso es una etiqueta principal pertinente: obligatorio, principal y práctica expresan dimensiones distintas y no forman una descripción exhaustiva por elegir una sola hoja. finalidad, prioridad, obligatoria_prevista y condiciones deben ser coherentes; una etiqueta no sustituye su evaluación. Un tipo ausente no elige centro por defecto. Vehiculo, Remolque y otros recursos admitidos por DOM-003 no se fuerzan a una de las cinco hojas: requieren clasificación contextual ampliada antes de una selección real que la necesite.

La multiplicidad 0..1 permite conservar una previsión aún no clasificada; antes de operaciones que dependan de la clase o uso deberá resolverse la información necesaria. No se copia la obligatoriedad histórica de tipo_recurso_id como obligación universal de toda previsión en elaboración.

## 5. Contratos y restricciones

#### Materialización e historia

PlantillaActa puede ser genérica o específica de un Titulo; la relación con Acta conserva origen opcional. Crear un Acta desde ella propone valores: no acredita suficiencia de preparación, decisión del Gestor, ejecución o cumplimiento. Antes de materializar debe distinguirse qué se propone, qué concepto independiente se referencia, qué relación propia del Acta se crea, qué condición se adapta y cuál debe conservarse históricamente. Cambios posteriores de plantillas, prácticas, recursos o catálogos no reescriben el contexto usado por el Acta. Un enlace a una plantilla mutable, timestamps, Auditoria o limites_conservacion no implementan esa recuperación. Representación de versiones/contexto y validadores conservan su fase antes de operaciones dependientes.

#### Pertenencia de las previsiones y recursos

Cada PlantillaPractica pertenece a una PlantillaActa y referencia una Practica; cada PlantillaRecurso pertenece a una PlantillaActa y puede referenciar como máximo una PlantillaPractica de esa misma plantilla. Ausencia de práctica significa previsión general. No usar la misma instancia de PlantillaRecurso para varias prácticas: el recurso real puede ser el mismo, con previsiones distintas y condiciones propias. No UK universal por pareja plantilla/práctica o recurso/uso: pueden existir contextos diferentes que deben distinguirse sin duplicidad accidental. Identidad y equivalencia se concretarán antes de operaciones.

La referencia funcional al recurso y los enlaces conservan intención y procedencia; no sustituyen el mecanismo verificable para recursos heterogéneos. No superclase Recurso, par recurso_type/recurso_id, FK o cascada física. La selección concreta debe comprobar existencia, identidad, ámbito y condiciones; disponibilidad se confirma para el contexto del Acta. LugarPractica previsto se trata como previsión de recurso específica de la práctica, con 2115000004 cuando corresponda, no como un lugar efectivo ni una cadena que resuelva su integridad. Centro/Instructor/Buque/Vehiculo/Remolque y lugares mantienen sus clases responsables; previsiones genéricas no se convierten automáticamente en ActaCentro/ActaInstructor/ActaBuque ni utilización logística.

#### Planificación relativa, Fecha y antecedente histórico

DOM-003 §6.8 permite día/periodo relativo y hora propuesta sin fecha absoluta. dias_desde_inicio se aplica al inicio de la futura Acta, con referencia interpretable; no sumar por defecto 24 horas a instantes para representar días de calendario. Si no se conoce el inicio o su precisión es insuficiente, no fabricar un instante. hora_prevista requiere contexto de zona y condiciones de resolución; no programación confirmada. numero_sesiones no crea sesiones ni permite que una sola pareja día/hora represente todo el calendario.

No se ha justificado en este perfil una colección Fecha propia de las tres clases. Por ello **no hay código de uso de Fecha nuevo ni omitido**. TituloPlantillaFecha histórico contenía reglas de generación y fechas fijas; no se equipara a Fecha ni se introduce aquella clase sólo por recuperarla del histórico. Sus referencias 222900 y 230400 se conservan como evidencia histórica, no como códigos autorizados para una nueva colección. Fechas concretas de Acta/ActaPractica conservan sus usos ya detallados en DC-003/DC-009.

**Pendiente explícito antes de automatizar planificación de plantillas:** precisar la entidad/regla que conserve múltiples hitos reutilizables, su tipo, referencia relativa o fecha fija justificada, obligatoriedad, posibilidad de adaptación, procedencia y materialización. Esto requiere decisión estructural concreta coordinada con Fecha/DC-018 y calendario/DC-019, no queda resuelto por contexto_planificacion, dias_desde_inicio o Enlace. Cuando se justifique una colección Fecha se documentarán junto a ella uso, padre explícito y hojas admisibles, como en los bloques anteriores. No generar fechas oficiales por la existencia de una plantilla.

#### Valores, cantidades y clasificación

Duraciones propuestas y cantidades conocidas deben ser no negativas y coherentes con su unidad; numero_sesiones, cuando describa sesiones previstas, es entero positivo. Ausencia no se sustituye por cero o false; cero inicial de orden es sólo presentación. Una previsión no representa sesiones realizadas, horas individuales reconocidas o una obligación de todos los alumnos. Los controles y mensajes requieren operaciones propias, no están implementados por estas fichas.

Finalidad de PlantillaPractica queda explicada de forma contextual: DOM-003 permite un Tipo cuando corresponda, pero el catálogo actual no define un uso propio de finalidad de inclusión. No reutilizar 211300 (naturaleza de Practica) o 211310 (modalidad) como si fuesen esa finalidad. Si una operación requiere seleccionarla, concretar su catálogo y asociación antes de admitirla. Esta delimitación no elimina la responsabilidad ni autoriza selección libre por texto.

#### Fronteras y operaciones

PlantillaActividadTeorica/CU-080 conserva previsión docente propia; no se absorbe en PlantillaRecurso o PlantillaPractica. Economía, precios/tasas, estados de pago y selección de plantilla predeterminada mantienen su fase y contexto. No se importan es_predeterminada, estados iniciales obligatorios o booleanos de generación automática por inercia histórica. Las propuestas de estado no ejecutan transiciones ni acreditan pagos.

No se añaden operaciones UML, CRUD, validadores ejecutados, código, datos o permisos. Antes de operar deben resolverse referencias heterogéneas, recuperación del contexto materializado, planificación reutilizable con múltiples hitos cuando se necesite, clasificación/selección contextual y reglas de equivalencia/adaptación. Se detalla el perfil delimitado de las tres clases, no se declara terminada toda la automatización de plantillas.

## 6. Descripción del diagrama

> Vista del perfil de PlantillaActa, PlantillaPractica y PlantillaRecurso como definiciones reutilizables de preparación, con origen opcional de Acta, previsiones de prácticas y recursos y clasificación contextual del recurso. Distingue planificación relativa, materialización, asignación y uso efectivo; conserva la independencia histórica del Acta y no decide persistencia o referencias heterogéneas.

## 7. Alcance de verificación

Contraste con `cursos.xmi` del 19 de noviembre de 2026: 3 clases, 59 atributos propios y 8 asociaciones del alcance. Coinciden los nombres, tipos, multiplicidades y descripciones de los atributos; las asociaciones conservan roles, multiplicidades y descripciones, y se documentan con sus nombres actuales. Las propiedades UML del perfil se leen de la exportación contrastada. No se ha modificado el modelo durante esta revisión.

La consolidación corresponde al diseño documentado. No acredita generación correcta del ERD, tablas creadas, persistencia histórica, validadores ejecutados o pruebas funcionales. Los JPG mantienen su comprobación visual independiente.
