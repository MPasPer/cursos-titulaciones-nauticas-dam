# DC-003 — Núcleo académico

**Ajuste documental — 22/11/2026.** Las reglas de planificación y catálogo de lugares de esta revisión sustituyen las exigencias anteriores incompatibles. Los registros de revisión previos se conservan como evidencia histórica, no como verificación del ajuste actual. Se conserva el estado de la base; no se acredita una nueva ejecución SQL ni una revisión material del modelo.

**Versión:** 1.5 · **Estado:** Consolidado · **Edición documental:** 2026-11-19

**Autor:** Miguel Ángel Pastora Pereila

## Índice


- [11. Referencia de lugar previsto del Acta — 2026-11-22](#11-referencia-de-lugar-previsto-del-acta--2026-11-22)
- [1. Propósito y alcance](#1-propósito-y-alcance)
- [2. Fuentes y relaciones documentales](#2-fuentes-y-relaciones-documentales)
- [3. Propiedad y clases relacionadas](#3-propiedad-y-clases-relacionadas)
- [4. Perfiles completos](#4-perfiles-completos)
- [5. Asociaciones y Documentation](#5-asociaciones-y-documentation)
- [6. Contratos de integridad y evolución](#6-contratos-de-integridad-y-evolución)
- [7. Alcance documental](#7-alcance-documental)

## 1. Propósito y alcance

Detallar Acta y AlumnoActa sobre el núcleo ya creado, después de las definiciones académicas de DC-005/006/008/013. Preparación y decisión distintas de existencia; incorporación distinta de hechos académicos/económicos posteriores. Titulo, Alumno y Empresa conservan sus perfiles cerrados; no se reintroduce la antigua descripción de Titulo anterior a DC-005. Sin nueva clase por Estado o traslado mediante cambio del Acta de la misma participación.

## 2. Fuentes y relaciones documentales

DOM-003, DOM-004, DC-000, DC-001 y DC-002; CU-008, CU-009 y CU-021; PRC-002, PRC-003 y PRC-017; convenciones NOM-002 y NOM-003. Los contratos de preparación, incorporación, cierre y determinación individual se desarrollan en esta ficha. Las referencias a fichas no incluidas expresan trazabilidad del diseño.

## 3. Propiedad y clases relacionadas

Acta y AlumnoActa son clases concretas del paquete Academico::Actas. Titulo mantiene su responsabilidad en Titulaciones, Alumno en Personas y Empresa en Organizacion. Las relaciones de centros, prácticas, teoría, convocatorias, seguridad, economía y traslados se describen en sus respectivas vistas.

**Descripción de Actas:**

> Agrupa los clasificadores responsables de la organización concreta de Actas y de las participaciones y relaciones contextuales que nacen dentro de ellas. En esta vista contiene Acta y AlumnoActa.

## 4. Perfiles completos

### 4.1. Acta

**Descripción de la clase:**

> Representa el contexto académico concreto organizado para la obtención de un Titulo. Cada Acta corresponde a un único Titulo, dispone de una Empresa responsable y puede contener múltiples participaciones individuales mediante AlumnoActa.

| Atributo | Tipo | Multiplicidad | Inicial | Marcas |
| --- | --- | --- | --- | --- |
| id | long | 1 | vacío | ReadOnly, Identificación |
| referencia | string | 1 | vacío | ninguna |
| ejercicio_referencia | int | 1 | vacío | ninguna |
| codigo | string | 0..1 | vacío | ninguna |
| nombre | string | 1 | vacío | ninguna |
| descripcion | string | 0..1 | vacío | ninguna |
| motivo_iniciativa | string | 0..1 | vacío | ninguna |
| procedencia_iniciativa | string | 0..1 | vacío | ninguna |
| decision_realizacion | boolean | 0..1 | vacío | ninguna |
| fundamento_decision | string | 0..1 | vacío | ninguna |
| preparacion_consolidada | boolean | 1 | false | ninguna |
| contexto_condiciones | string | 0..1 | vacío | ninguna |
| referencia_condiciones | string | 0..1 | vacío | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |
| fechas_acta | Fecha | 0..* | vacío | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | vacío | ReadOnly, Derived, Unique de colección |

**Acta.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**Acta.referencia — Descripción:**

> Referencia funcional del Acta dentro de la Empresa responsable y ejercicio_referencia. No admite blanco y debe distinguir el Acta en ese ámbito tras la normalización acordada. Se conserva para interpretar documentos e histórico; no se reutiliza para otra identidad dentro del mismo ámbito. No es el id. La marca Unique de colección UML no configura esta clave funcional.

**Acta.ejercicio_referencia — Descripción:**

> Ejercicio anual utilizado para distinguir la referencia funcional del Acta dentro de la Empresa. Se informa expresamente conforme al criterio de numeración y no se deduce del año actual, created_at, comienzo del curso o fecha de examen. No es una Fecha de realización ni determina vigencia o cierre; un curso puede abarcar varios años sin cambiar su referencia por ello.

**Acta.codigo — Descripción:**

> Código interno auxiliar opcional cuando la Empresa lo utilice. Si se informa debe distinguir el registro en el ámbito responsable tras normalización; no sustituye id o la referencia funcional anual ni se deduce automáticamente del nombre o Titulo.

**Acta.nombre — Descripción:**

> Denominación descriptiva del Acta. No admite blanco; no es clave única global, prueba de preparación suficiente, fecha de realización o convocatoria oficial.

**Acta.descripcion — Descripción:**

> Descripción ampliada del alcance concreto del Acta. No sustituye condiciones, fuentes, decisión del Gestor o histórico y no implica que se haya impartido formación o constituido participaciones.

**Acta.motivo_iniciativa — Descripción:**

> Motivo funcional por el que se considera realizar el Acta cuando deba conservarse. Admite causas actuales o futuras sin clasificación cerrada obligatoria. Su ausencia no fabrica un motivo ni constituye por sí sola una decisión de realizarla.

**Acta.procedencia_iniciativa — Descripción:**

> Referencia descriptiva a la procedencia de la iniciativa cuando sea necesaria para interpretarla. No convierte automáticamente al proponente en actor UML, Usuario responsable o autoridad, ni exige crear una entidad por cada origen futuro.

**Acta.decision_realizacion — Descripción:**

> Decisión funcional conservada de realizar o no realizar el Acta: true expresa decisión positiva y false negativa, cuando la decisión exista. Ausencia significa decisión no determinada aquí, no una negativa. La valoración del Sistema no decide por el Gestor y una decisión positiva no elude impedimentos obligatorios ni acredita preparación suficiente.

**Acta.fundamento_decision — Descripción:**

> Fundamento y límites de la decisión de realización cuando deban conservarse. Debe ser suficiente con el contexto valorado y las fuentes responsables; no concede permiso para ignorar una obligación ni prueba éxito de preparación por ser un texto informado.

**Acta.preparacion_consolidada — Descripción:**

> Indica que se ha conservado una preparación suficiente y coherente para el contexto concreto validado conforme al proceso responsable. Inicialmente false; sólo el resultado válido del proceso puede establecer true. No equivale a Acta existente, activa o abierta. Una revisión esencial requiere revalidar el contexto antes de mantener la afirmación de suficiencia y conservar su versión anterior; esta marca no sustituye fuentes, condiciones o comprobaciones.

**Acta.contexto_condiciones — Descripción:**

> Contexto concreto del Acta, con alcance y condiciones suficientes cuando su preparación se consolide. Puede estar todavía ausente durante el contexto inicial; no se usa esa ausencia como condición válida por defecto. No es un depósito que sustituya todas las relaciones responsables o un motor de reglas por texto libre.

**Acta.referencia_condiciones — Descripción:**

> Referencia trazable al conjunto y versión de condiciones y fuentes aplicados al Acta cuando corresponda. Debe ser suficiente al consolidar preparación; no se sustituye por la consulta de condiciones actuales del Titulo. La referencia documental no implementa por sí sola la conservación recuperable que debe construirse antes de escrituras reales.

**Acta.observaciones — Descripción:**

> Anotaciones complementarias del registro. No sustituyen identidad, fuentes, contexto, autorización o conservación histórica y no acreditan preparación, situación académica o pago.

**Acta.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. False retira nuevos usos ordinarios salvo actuaciones específicas autorizadas, conservando identidad, relaciones e histórico. No significa cierre, baja de participación, aprobación, preparación o eliminación; no modifica otros registros en cascada y no informa deleted_at.

**Acta.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**Acta.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Acta.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**Acta.fechas_acta — Descripción:**

> Colección derivada de las Fechas funcionales cuyo elemento asociado es el Acta. Grupo inicial 222000 — Fechas del ciclo de vida del acta; para este uso se admiten 2220000001 inicio, 2220000002 fin, 2220000007 cierre, 2220000008 reapertura, 2220000009 cancelacion, 2220000010 limite_matricula, 2220000011 decisión de realización y 2220000012 consolidación de preparación. Hechos/contextos distintos se distinguen sin imponer todas las fechas o elegir automáticamente la última. No incluye aprobados individuales, fecha efectiva de examen o calendario detallado de actividades.

**Acta.enlaces — Descripción:**

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Permite localizar referencias pertinentes sin URL escalar o clasificación de Tipo usada como si fuera documento concreto. Cada Enlace mantiene su propia identidad y clasificación; accesibilidad no acredita autenticidad, aplicación o suficiencia. Documento externo no se modifica desde este registro ni exige actuación si cambia su contenido sin cambiar el enlace.

### 4.2. AlumnoActa

**Descripción de la clase:**

> Representa la participación contextual e individual de un Alumno en una Acta determinada. Conserva identidad conceptual propia y permite interpretar y mantener de forma independiente su recorrido académico, requisitos, prácticas, evaluación, documentación, Fechas, situación académica, economía, reconocimientos y demás circunstancias aplicables dentro de esa Acta.

| Atributo | Tipo | Multiplicidad | Inicial | Marcas |
| --- | --- | --- | --- | --- |
| id | long | 1 | vacío | ReadOnly, Identificación |
| codigo_expediente | string | 0..1 | vacío | ninguna |
| contexto_incorporacion | string | 1 | vacío | ninguna |
| referencia_condiciones | string | 1 | vacío | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |
| fechas_participacion | Fecha | 0..* | vacío | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | vacío | ReadOnly, Derived, Unique de colección |

**AlumnoActa.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**AlumnoActa.codigo_expediente — Descripción:**

> Referencia funcional opcional del expediente individual dentro del Acta. Cuando se informe debe distinguir la participación en ese ámbito tras normalización, sin sustituir id o datos de Persona/Alumno. No cambia la identidad de la participación al trasladar: el destino conserva otro AlumnoActa con trazabilidad al origen.

**AlumnoActa.contexto_incorporacion — Descripción:**

> Contexto suficiente de la incorporación concreta del Alumno al Acta y de las condiciones que fueron realmente aplicables. No admite blanco; no acredita satisfacción posterior de todos los requisitos, prácticas, exámenes o condiciones económicas. La identidad personal permanece en Persona y la trayectoria general en Alumno.

**AlumnoActa.referencia_condiciones — Descripción:**

> Referencia trazable suficiente al conjunto y versión de condiciones aplicables a esta incorporación. No admite blanco ni se reconstruye automáticamente desde el estado actual del Acta o Titulo. No sustituye el mecanismo recuperable de versiones/evidencias que debe construirse y verificarse antes de escrituras reales.

**AlumnoActa.observaciones — Descripción:**

> Anotaciones complementarias del registro. No sustituyen identidad, fuentes, contexto, autorización o conservación histórica y no acreditan preparación, situación académica o pago.

**AlumnoActa.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. False retira nuevos usos ordinarios salvo actuaciones específicas autorizadas, conservando identidad, relaciones e histórico. No significa cierre, baja de participación, aprobación, preparación o eliminación; no modifica otros registros en cascada y no informa deleted_at.

**AlumnoActa.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**AlumnoActa.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**AlumnoActa.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**AlumnoActa.fechas_participacion — Descripción:**

> Colección derivada de las Fechas funcionales cuyo elemento asociado es esta participación. Grupo inicial 222300 — Fechas de matrícula y expediente académico; para este uso se admiten 2223000002 caducidad cuando corresponda al contexto de participación, 2223000004 alta_inscripcion y 2223000005 baja_inscripcion. Las fechas de examen, práctica, expedición o entrega y sus cambios se conservan en sus elementos responsables. No una fecha de cada Tipo obligatoria, prevalencia universal sobre otras entidades o sustitución de timestamps.

**AlumnoActa.enlaces — Descripción:**

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Permite localizar referencias pertinentes sin URL escalar o clasificación de Tipo usada como si fuera documento concreto. Cada Enlace mantiene su propia identidad y clasificación; accesibilidad no acredita autenticidad, aplicación o suficiencia. Documento externo no se modifica desde este registro ni exige actuación si cambia su contenido sin cambiar el enlace.

## 5. Asociaciones y Documentation

### 5.1. Acta–Titulo: titulo

**Nombre de asociación:** `tituloActa`. **Extremos:** Acta: `actas` [0..*]; Titulo: `titulo` [1].


Asociación descrita en esta ficha. Propietario Actas. Asociación ordinaria sin agregación ni composición; la representación de navegación no añade otra relación.

| Extremo que apunta a | Rol | Multiplicidad |
| --- | --- | --- |
| Titulo | titulo | 1 |
| Acta | actas | 0..* |

**Descripción:**

> Relaciona cada Acta con el Titulo para cuya obtención se organiza. Un Titulo puede disponer de cero o múltiples Actas y cada Acta corresponde exactamente a un Titulo.

### 5.2. Acta–Empresa: empresa

**Nombre de asociación:** `empresaResponsable`. **Extremos:** Acta: `actas_responsables` [0..*]; Empresa: `empresa` [1].


Asociación descrita en esta ficha. Propietario Actas. Asociación ordinaria sin agregación ni composición; la representación de navegación no añade otra relación.

| Extremo que apunta a | Rol | Multiplicidad |
| --- | --- | --- |
| Empresa | empresa | 1 |
| Acta | actas_responsables | 0..* |

**Descripción:**

> Relaciona cada Acta con la Empresa que asume su responsabilidad organizativa. Una Empresa puede ser responsable de cero o múltiples Actas y cada Acta corresponde exactamente a una Empresa. La asociación no implica propiedad de Centros, Buques, lugares ni relación laboral con los Instructores participantes.

### 5.3. AlumnoActa–Acta: acta

**Nombre de asociación:** `participacionesActa`. **Extremos:** AlumnoActa: `participaciones` [0..*]; Acta: `acta` [1].


Asociación descrita en esta ficha. Propietario Actas. Asociación ordinaria sin agregación ni composición; la representación de navegación no añade otra relación.

| Extremo que apunta a | Rol | Multiplicidad |
| --- | --- | --- |
| Acta | acta | 1 |
| AlumnoActa | participaciones | 0..* |

**Descripción:**

> Relaciona un Acta con las participaciones individuales constituidas en ella. Un Acta puede disponer de cero o múltiples AlumnoActa y cada AlumnoActa pertenece exactamente a una Acta. La Acta asociada forma parte del contexto conceptual de la participación y no debe modificarse para representar un traslado.

### 5.4. AlumnoActa–Alumno: alumno

**Nombre de asociación:** `alumnoParticipante`. **Extremos:** AlumnoActa: `participaciones_actas` [0..*]; Alumno: `alumno` [1].


Asociación descrita en esta ficha. Propietario Actas. Asociación ordinaria sin agregación ni composición; la representación de navegación no añade otra relación.

| Extremo que apunta a | Rol | Multiplicidad |
| --- | --- | --- |
| Alumno | alumno | 1 |
| AlumnoActa | participaciones_actas | 0..* |

**Descripción:**

> Relaciona un Alumno con sus participaciones académicas en Actas. Un Alumno puede disponer de cero o múltiples AlumnoActa y cada AlumnoActa corresponde exactamente a un Alumno. Las distintas participaciones deberán conservarse independientemente para reconstruir su trayectoria académica.

### 5.5. Acta–Tipo: estado_acta

**Nombre de asociación:** `estadoActa`. **Extremos:** Acta: `actas_por_estado` [0..*]; Tipo: `estado_acta` [1].


Asociación descrita en esta ficha. Propietario Actas. Asociación ordinaria sin agregación ni composición; la representación de navegación no añade otra relación.

| Extremo que apunta a | Rol | Multiplicidad |
| --- | --- | --- |
| Tipo | estado_acta | 1 |
| Acta | actas_por_estado | 0..* |

**Descripción:**

> Clasifica el seguimiento administrativo del Acta mediante exactamente un Tipo del grupo inicial 200000 — Estados de Acta: 2000000001 borrador, 2000000002 abierta, 2000000003 cerrada, 2000000004 cancelada y 2000000005 suspendida. Son estados funcionales de recorrido, distintos de activo, decisión del Gestor y preparación suficiente. Las etiquetas no prueban validez o autorizan transiciones; su elección exige el proceso y contexto responsables, sin estado inicial automático por esta relación.

### 5.6. AlumnoActa–Tipo: estado_participacion

**Nombre de asociación:** `estadoParticipacion`. **Extremos:** AlumnoActa: `participaciones_por_estado` [0..*]; Tipo: `estado_participacion` [1].


Asociación descrita en esta ficha. Propietario Actas. Asociación ordinaria sin agregación ni composición; la representación de navegación no añade otra relación.

| Extremo que apunta a | Rol | Multiplicidad |
| --- | --- | --- |
| Tipo | estado_participacion | 1 |
| AlumnoActa | participaciones_por_estado | 0..* |

**Descripción:**

> Clasifica el seguimiento administrativo de la participación con exactamente un Tipo. Grupo inicial 200003 — Estados de Alumno en un Acta; se usan 2000030001 Incorporado, 2000030002 En curso, 2000030003 Finalizado y 2000030004 Baja, precisando las denominaciones históricas matriculado y activo. La hoja histórica 2000030005 suspenso queda fuera de este uso administrativo. No es Resultado académico, disponibilidad activo o autorización de una actuación y no crea preinscripciones antes de la incorporación válida.

### 5.7. Acta–Normativa: normativas_referenciadas

**Nombre de asociación:** `normativasActa`. **Extremos:** Acta: `actas_referenciadas` [0..*]; Normativa: `normativas_referenciadas` [0..*].


Asociación descrita en esta ficha. Propietario Actas. Asociación ordinaria sin agregación ni composición; la representación de navegación no añade otra relación.

| Extremo que apunta a | Rol | Multiplicidad |
| --- | --- | --- |
| Normativa | normativas_referenciadas | 0..* |
| Acta | actas_referenciadas | 0..* |

**Descripción:**

> Relaciona el Acta con disposiciones pertinentes para interpretar sus condiciones concretas cuando proceda. Ambos extremos admiten cero o múltiples registros; la relación no prueba aplicabilidad ni copia automáticamente las fuentes actuales del Titulo. Se conservan el conjunto, versión y fundamento realmente utilizados. No datos propios de combinación ocultos en la asociación; si fueran necesarios se revisaría primero su concepto.

## 6. Contratos de integridad y evolución

1. Acta tiene exactamente un Titulo y una Empresa; AlumnoActa exactamente un Acta y un Alumno. Participación con identidad propia, no N:M simple. No duplicar las asociaciones con FK escalares o la identidad personal. Preservar los propietarios actuales de las cuatro relaciones troncales; no nueva relación Alumno–Titulo redundante.
2. Acta/Alumno de una participación forman su contexto estable. Traslado conserva origen y crea otro AlumnoActa de destino mediante AlumnoActaTraslado, mismo Alumno y Actas diferentes según las reglas; no reasignar el mismo registro o borrar el origen. Aprovechamiento/reconocimiento conserva referencia al antecedente original, sin duplicar realización o pago.
3. No segunda incorporación equivalente para mismo Alumno/Acta. El histórico propone UK del par: se conserva como candidata de datos y se concretará con reglas de identidad/reincorporación antes de generar. No inventar nueva participación por cambiar estado o reactivar, ni borrar antecedentes para eludir duplicados. CU-008 exige incorporación válida y permite constituir Alumno a partir de Persona en ese momento; no fuerza alta previa universal de Alumno o autoalta abierta.
4. Se adopta referencia funcional única en Empresa+ejercicio_referencia+referencia, conservando la referencia anual histórica y haciendo explícito el ejercicio. Es decisión actual de representación ante la ambigüedad histórica entre referencia global y anual, no requisito legal o confirmación verbal atribuida al responsable. Ejercicio no se deduce de Fecha/created_at y no cambia al cruzar de año. Valores completos normalizados, no blancos y sin reutilización de identidad; código auxiliar opcional no reemplaza referencia. Codigo_expediente distingue valores informados dentro del Acta. Índices físicos/normalización se concretarán antes de generar.
5. Acta existente no es preparada. Decision_realizacion opcional true/false/ausente diferencia decisión de valoración y permite no realización sin desactivar/borrar. Preparacion_consolidada=false al inicio; true sólo por proceso válido, decisión positiva, condiciones/fuentes/configuración/contexto suficientes e impedimentos obligatorios resueltos. Centro principal y otras relaciones responsables se comprueban en su ámbito, sin inventar aquí una FK directa o aforo. Una valoración económica desfavorable no es impedimento universal ni el Sistema decide por el Gestor.
6. Motivo/procedencia son textos contextuales sin catálogo cerrado o actor secundario por cada origen. No crear propuesta alternativa silenciosa, realización, participación, obligación, Pago o planificación detallada por preparar Acta. Decisión, fundamento, Fechas y contexto deben conservarse de forma suficiente; revision esencial exige revalidar antes de mantener preparación consolidada y conservar versión anterior. Campo true no prueba ejecución de controles.
7. Contexto_condiciones/referencia_condiciones pueden faltar al crear un contexto inicial, pero deben ser suficientes al consolidar preparación. En incorporación, contexto_incorporacion/referencia_condiciones son obligatorios y no blancos; se usa Acta válida/suficientemente preparada y sólo prerrequisitos exigibles en ese momento. No satisfacer automáticamente todos los requisitos posteriores o conceder derechos por estado/etiqueta.
8. Estado_acta 200000 distinto de decisión, preparación y activo; estado_participacion 200003 distinto de Resultado y de la reserva histórica 200001 para preinscripción/matrícula previa. Suspenso no es estado administrativo. Las opciones describen recorrido sin autorizar transiciones o abrir matrículas por simple etiqueta; no valores numéricos iniciales de Tipo en el atributo. Las actuaciones mantienen autorización efectiva y fuentes propias.
9. Fechas derivadas usan Fecha con único elemento asociado, Tipo, precisión y contexto. Selección de opciones por ámbito, no obligación de todas, UK universal o elección de última. La antigua prevalencia de fecha_examen de AlumnoActa no se aplica universalmente: convocatoria/participación efectiva y cambios tienen elementos responsables DC-012. Fechas de Acta, actividad, práctica, examen, título/documento y participación no se mezclan por proximidad. Inicio/fin suficientes cuando sean necesarios, no valores ficticios para todo contexto inicial.
10. Enlaces son consultas del mecanismo transversal, no columnas URL o Tipo con BOE convertido en documento. Referencia normativa N:M potencial no prueba aplicabilidad, no copia el Titulo actual y no oculta datos propios de combinación. Documentación, condiciones y hechos se conservan por sus ámbitos; número de título y expedición no son atributo de la matrícula por copiar el histórico.
11. Forma de pago pertenece a Pago; importes pagados, pendientes, obligaciones y situación económica se interpretan desde hechos económicos y moneda/contexto responsables. No escalares económicos editables o estado_pago genérico en estas clases por importar el histórico. Los datos recuperados se derivan al bloque económico, no se declaran implementados ni eliminados por omisión. Resultado de Examen no equivale a situación académica final de AlumnoActa; la determinación de CU-020 sigue su fase, sin aprobado/exento por copiar 200010 aquí.
12. Activo=true al crear ambos registros expresa disponibilidad. False no cierra Acta o da de baja participación, no elimina contexto ni marca deleted_at; sin cascadas desde Empresa/Titulo/Alumno/Acta. Cierre general, preparación y situación académica individual son distintos: CU-021 no cierra o aprueba participantes por cambiar una etiqueta, ni obliga por analogía a tener alumnos o saldo cero si las fuentes no lo exigen en el contexto.
13. Antes de escrituras se construirán/verificarán versiones o instantáneas recuperables de condiciones generales/concretas/individuales, propuesta confirmada, fuentes, referencias y hechos usados, con enlaces estables entre ellos. No basta string, puntero a fila mutable, updated_at o Auditoria. Las marcas de contexto son referencias documentales, no mecanismo de versiones ejecutado. Auditoria sólo consultable por Administrador del Sistema; registro/consulta y autorización de actuación son responsabilidades diferentes.
14. No operaciones CRUD, clases por estado, actor universal, particionamiento físico o índice por copiar el histórico. Sus catorce métodos aportan intenciones de validación/consulta contrastadas, no operaciones ejecutables de este bloque. Datos, reglas de incorporación/preparación/cierre, economía, resultados y conservación se implementarán/verificarán antes de uso; ningún XML de clases acredita esos controles. 

### 6.1. Acta — contrato funcional de creación y preparación

**Fuente responsable: Crear y preparar un Acta, §§7/10.** Este contrato concreta comprobaciones y efectos del proceso sobre Acta; no declara un método público de la entidad ni asigna toda la coordinación a Acta. La firma y responsabilidad técnica se decidirán al diseñar las operaciones. No basta un Boolean de «puede abrirse» para conservar el contexto de la decisión.

| Parte del contrato | Condición o efecto |
| --- | --- |
| Inicio | Gestor plantea crear y preparar un Acta bajo facultad y ámbito aplicables; Titulo y contexto organizativo inicial permiten constituir identidad. La creación inicial no acredita preparación. |
| Identidad | id estable y referencia funcional en Empresa + ejercicio_referencia + referencia. No obtener el ejercicio de created_at, de la fecha actual o del comienzo del curso; cruzar de año no cambia por sí solo la identidad. Conservar referencias anteriores si una actuación autorizada altera datos relevantes.  Comparación y referencias según §6.9. |
| Información para valorar | Recuperar condiciones generales del Titulo, Normativa y Configuracion efectivas; concretar condiciones del Acta, Centro principal exigible y previsiones pertinentes para teoría, prácticas, Examen y recursos. No exigir materialización anticipada de todos los hechos futuros.  Aplicar §6.7 para funciones/modalidades y datos exigibles. |
| Impedimentos | Comprobar incumplimientos obligatorios y suficiencia del contexto; un criterio económico desfavorable no es impedimento universal. No reducir condiciones obligatorias que sigan siendo aplicables por su fuente; determinar primero la aplicabilidad conforme a §6.7. |
| Decisión | Corresponde al Gestor, con fundamento y contexto interpretables cuando procedan. La política de viabilidad de la Empresa puede perseguir objetivos económicos o formativos/institucionales; el Sistema no impone un beneficio positivo universal. |
| Consolidación | preparacion_consolidada sólo puede quedar true tras decisión positiva y comprobación suficiente/coherente de condiciones, fuentes y previsiones. Revalidar lo relevante antes de consolidar; cambio esencial no permite conservar por inercia una valoración anterior. |
| Conservación | Conservar decisión, alcance, fuentes y contexto concreto e histórico realmente utilizados, con referencias recuperables; no únicamente apuntar a la versión actual mutable del Titulo o Configuracion.  Garantía de reconstrucción y comprobación en §6.10. |

| Salida funcional | Postcondición exigida |
| --- | --- |
| Acta preparada | Acta identificable, contexto obligatorio suficiente, decisión positiva y preparación consolidada; habilita sólo los procesos posteriores que exigen esta condición y sus propias comprobaciones. |
| Decisión de no realizar | La preparación no queda consolidada ni habilita procesos que la presuponen; conservar el contexto pertinente del hecho. No desactivar, eliminar o cerrar por equivalencia de significado. |
| Preparación pendiente | Puede existir Acta sin preparación suficiente; no presentarla como lista para posteriores procesos. Puede continuar la preparación cuando se resuelva la insuficiencia según la fuente responsable. |

Estas salidas no son nuevos valores de Tipo ni implican un atributo de resultado adicional. Preparar Acta no crea AlumnoActa, prácticas realizadas, participación efectiva en Examen, Resultado académico, obligaciones, pagos o apuntes, ni cierra el Acta.

### 6.2. AlumnoActa — contrato funcional de incorporación ordinaria

**Fuente responsable: Incorporar un Alumno a un Acta, §§7/8/10.** Usuario es el actor de la solicitud; sus papeles personales no sustituyen la autorización efectiva. No exigir Gestor para toda incorporación ni interpretar que el mismo Usuario y el Alumno deban ser siempre la misma Persona. Este contrato no implementa autoservicio o permisos todavía no definidos.

| Parte del contrato | Condición o efecto |
| --- | --- |
| Sujeto | Identificar Persona y condición académica: reutilizar Alumno existente o constituir su condición inicial como parte de una incorporación válida, con datos y facultad suficientes. Si falta Persona, el alta complementaria responsable conserva su objetivo y autorización; no identidad ficticia para continuar. |
| Destino | Acta inequívoca, válida, suficientemente preparada y que admita incorporaciones en ese momento. El flag de preparación o la etiqueta de Estado no dispensan de las demás comprobaciones. |
| Condiciones | Resolver condiciones concretas y sólo los prerrequisitos exigibles al incorporar. No exigir por anticipado todos los requisitos, prácticas, exámenes o cumplimientos económicos posteriores.  Aplicar §6.7 para funciones/modalidades y datos exigibles. |
| Equivalencia | Determinar si existe exactamente la misma participación funcional del mismo Alumno en el Acta; si existe, no crear otra ni modificarla para simular incorporación nueva. Un antecedente con otro significado debe esclarecerse antes de tratarlo como incorporación ordinaria.  Aplicar la comprobación y los límites de §6.8; el par no decide por sí solo el significado de cualquier antecedente. |
| Frontera | Confirmar que la solicitud no es traslado, rectificación, continuación, cambio de titulación u otro objetivo específico. No ejecutar otro proceso bajo la etiqueta de incorporación. |
| Revalidación | Antes de constituir el resultado, comprobar de nuevo sujeto, facultad, datos, destino, condiciones y participación equivalente. El orden físico de escrituras, transacción y control de concurrencia corresponden al diseño técnico posterior. |
| Resultado consolidable | AlumnoActa propio con un Acta y un Alumno, contexto_incorporacion y referencia_condiciones suficientes y no blancos, Fechas pertinentes e histórico interpretable. Conservar participaciones anteriores independientes e inalteradas.  Comparación y referencias según §6.9.  Garantía de reconstrucción y comprobación en §6.10. |

| Única salida final admitida por CU-008 | Postcondición exigida |
| --- | --- |
| Incorporación realizada | Incorporación válida consolidada, contexto individual y trazabilidad conservados; sólo entonces la condición inicial de Alumno se considera completada si era parte del recorrido. |
| Incorporación no realizada | No nuevo AlumnoActa ficticio o no consolidado; mantener el significado de participaciones preexistentes y conservar la trazabilidad pertinente de la solicitud. Una participación equivalente ya existente produce esta salida respecto de la nueva solicitud. |

No hay resultado final «Incorporación pendiente» o «Incorporación indeterminada». Una acreditación previa u otro objetivo complementario puede dejar sin consolidar el recorrido, pero al concluir funcionalmente debe utilizar una de las dos salidas anteriores. Una incidencia técnica no autoriza afirmar realización sin comprobar su postcondición ni inventar otro estado funcional.

La identidad de AlumnoActa no se obtiene sólo del código de expediente ni se cambia reasignando Acta/Alumno. No se aprueba una UK física universal Alumno + Acta: antes de generarla deben resolverse los significados de participación/reincorporación admitidos por sus fuentes. Cuando codigo_expediente se informa, su distinción se valora dentro del Acta; su ausencia no se sustituye con un código ficticio. La normalización y controles físicos de claves siguen pendientes del diseño de datos, sin cambiar la clave funcional de Acta ya adoptada.

La incorporación no satisface automáticamente requisitos posteriores, reconocimiento, prácticas, evaluación, economía o titulación. Sus responsabilidades permanecen en los procesos y elementos ya definidos. Tampoco constituye una notificación independiente por comunicar al Usuario el resultado del caso.

### 6.3. Casos de aceptación y límites ejecutables

| Caso | Comportamiento exigido |
| --- | --- |
| Existe Acta inicial pero faltan condiciones esenciales | Preparación pendiente; no declarar Acta preparada por existir una fila o activo=true. |
| Gestor decide no realizar | Conservar contexto pertinente y preparación no consolidada; no asimilar la decisión a borrado o cierre. |
| Resultado económico previsto desfavorable sin impedimento obligatorio | Mantener la decisión del Gestor según objetivos y política de Empresa; no bloqueo económico universal. |
| Cambian condiciones/fuentes relevantes antes de consolidar preparación | Revalidar suficiencia y la propuesta aplicable; no trasladar automáticamente la decisión anterior a otro contexto. |
| Cambia el año natural de un Acta ya identificada | Mantener el ejercicio de referencia propio salvo actuación responsable; no renumeración automática por fecha actual. |
| Existe exactamente la misma participación Alumno/Acta | Incorporación no realizada para la nueva solicitud, sin otro AlumnoActa o reescritura del existente. |
| Persona conocida sin Alumno previo | No impedir sólo por esa ausencia; constituir condición inicial únicamente con incorporación válida y facultad/datos suficientes. |
| Se necesita acreditar previamente una condición de acceso | No fingir cumplimiento o AlumnoActa de destino; completar el objetivo responsable y resolver el resultado de CU-008 conforme a su fuente. |
| La solicitud es traslado o continuación | No consolidar como incorporación ordinaria ni reasignar el origen. |
| Se detecta información insuficiente sobre conservación del resultado | No declarar postcondiciones satisfechas por timestamps, etiquetas o Auditoria; tratar el alcance real conforme a la fuente, sin rollback o ausencia de efectos supuestos. |
| Control económico no utilizado sin dependencia específica para preparar/incorporar | No exigir datos exclusivos ni Pago ficticio; no acreditar saldo cero o viabilidad completa por esa ausencia. |
| Control de Buques deshabilitado, pero condición material de práctica aún aplicable | No exigir ficha por el módulo desactivado; mantener y comprobar la condición de realización por su fuente, o declarar el límite/impedimento real. |
| Opción esencial de configuración ausente o inválida | No tratarla como false ni continuar inventando condiciones. |
| Cambio esencial de opciones antes de consolidar preparación/incorporación | Revalidar la propuesta y condiciones del uso; no aplicar automáticamente la validación anterior. |

Casos revisados documentalmente, no pruebas ejecutadas. Antes de escrituras: cerrar normalización y restricciones de claves, representación y versión de condiciones, revalidación bajo concurrencia, conservación conjunta del resultado y su histórico, ámbito/autorización y manejo de incidencias. La definición no acredita esos mecanismos ni autoriza crear métodos CRUD en bloque. Los cierres materiales previos y el límite del antiguo XMI inaccesible se conservan.

### 6.4. Acta — contrato funcional de cierre general

**Fuente responsable: CU-021 — Cerrar un Acta, §§1–7.** Actor: Gestor bajo autorización efectiva para el cierre concreto. El contrato delimita el proceso sobre Acta; no añade un método a la entidad, una clase de cierre o una transición universal por editar Tipo. La actuación no exige como precondición que todos los alumnos estén aptos o que ya se sepa que el Acta es cerrable.

| Parte del contrato | Comprobación o efecto exigido |
| --- | --- |
| Identificación y facultad | Resolver inequívocamente Acta y autorización de la actuación; no modificar su situación ante un impedimento protegido. |
| Cierre previo | Contrastar el hecho funcional previo con Estado y contexto. Cierre coherente ya existente se informa sin duplicarlo. Estado cerrado sin fundamento reconstruible, o hecho de cierre con Estado incompatible, requiere tratar la inconsistencia; no otro cierre o reapertura implícitos. |
| Contexto histórico | Recuperar condiciones y configuración aplicables al recorrido, actividades previstas y realmente desarrolladas, cambios válidos y Fechas pertinentes. La configuración actual no reinterpreta el pasado. |
| Exigibilidad | Distinguir una actividad no exigible, cancelada o sustituida con fundamento de una actividad obligatoria pendiente o de información esencial desconocida. No toda ausencia de dato es impedimento.  Aplicar §6.7 para funciones/modalidades y datos exigibles. |
| Contexto individual | Consumir situaciones académicas sólo cuando las reglas lo requieran para interpretar el cierre. No determinarlas de nuevo dentro del cierre ni modificar participaciones para hacerlo posible. |
| Economía | Consultar y aplicar sólo una dependencia económica explícita. No exigir pago universal ni confundir deuda con finalización general. |
| Procedencia del cierre | Con información esencial suficiente y coherente, comprobar finalización del recorrido conforme a sus condiciones. Las incidencias no impeditivas conservan su explicación sin bloqueo universal. |
| Fecha funcional | Gestor indica la Fecha funcional de cierre y se comprueba su significado/coherencia con los hechos pertinentes. No utilizar created_at/updated_at como sustitutos o corregir Fechas anteriores para permitir el cierre. |
| Formalización | Conservar cierre, Fecha funcional, resultado y Estado cuando corresponda como consecuencia del hecho, junto con contexto y fundamento histórico reconstruibles. La etiqueta de Estado no produce el cierre por sí sola.  Garantía de reconstrucción y comprobación en §6.10. |

| Salida funcional | Postcondición |
| --- | --- |
| Cierre formalizado y comunicado | Cierre interpretable desde Acta, condiciones, recorrido, cambios relevantes y Fecha funcional; autor cuando corresponda. Situaciones individuales independientes. |
| Cierre previo informado | Se mantiene el hecho original y su contexto, sin otro cierre ordinario o nueva Fecha que lo sustituya. |
| Cierre no realizado | Conservar motivo cuando proceda, sin cierre efectivo ficticio ni alteración de actividades, situaciones individuales o Fechas para lograrlo. Una actuación posterior vuelve a someterse a las comprobaciones responsables. |

Cerrar Acta no equivale a desactivar su registro, aprobar o finalizar todos sus AlumnoActa, cobrar, expedir Títulos o cancelar/reabrir después. Auditoria complementa el fundamento del cierre y no lo sustituye. No se define aquí reintento técnico, transacción, rollback o estrategia física de conservación.

### 6.5. AlumnoActa — contrato funcional de determinación académica

**Fuente responsable: CU-020 — Determinar la situación académica de un AlumnoActa, §§1–7.** Actor: Gestor autorizado para la actuación individual. Existe una participación identificable; no se exige cierre del Acta ni satisfacción previa de todas las condiciones. Este contrato no asigna a AlumnoActa un método booleano estaApto suficiente para representar toda la determinación.

| Parte del contrato | Comprobación o efecto exigido |
| --- | --- |
| Inicio | Recuperar contexto individual y comprobar autorización, Titulo interpretable y fuentes suficientes para iniciar. El impedimento de inicio no se comunica como conclusión académica desfavorable. |
| Condiciones | Identificar condiciones potenciales desde las fuentes y determinar para cada una su aplicabilidad temporal, normativa y contextual. Condición no aplicable no es incumplida.  Aplicar §6.7 sin convertir falta de detalle inaplicable en incumplimiento. |
| Hechos | Comprobar hechos/evidencias válidos y su procedencia: requisitos, prácticas, Examen, reconocimiento y demás ámbitos sólo cuando correspondan. La información general del Acta o Titulo no acredita hechos individuales. |
| Examen | Participar en convocatoria no prueba presentación o superación. Resultado general válido puede ser suficiente sin detalle por módulos/materias si las reglas lo admiten; no exigir artificialmente esos resultados. |
| Antecedentes | No inferir reconocimiento por semejanza ni trasladar automáticamente conclusiones de otra participación. Utilizar antecedente sólo con aplicabilidad y reconocimiento/acreditación cuando sean exigibles. |
| Limitaciones | Diferenciar condición pendiente, no satisfecha, no aplicable e información insuficiente/incoherente; conservar causa y fundamento. El desconocimiento no se transforma en incumplimiento ni satisfacción. |
| Síntesis | Recorrer el conjunto pertinente, comprobar coherencia y obtener únicamente la síntesis justificable. Si no es globalmente fiable, delimitar la parte interpretable y sus límites sin declarar situación final. |
| Carácter final | Determinarlo según condiciones y reglas, no por una etiqueta administrativa. Final no significa necesariamente favorable; durante el recorrido puede existir síntesis fiable no final. |
| Conservación | Poder reconstruir participación, contexto, condiciones consideradas, aplicabilidad, hechos y reglas usados, síntesis y límites. Preservar determinaciones históricas cuando corresponda sin borrar su significado ante un hecho o revisión posterior válidos.  Garantía de reconstrucción y comprobación en §6.10. |

| Salida funcional | Alcance comunicado |
| --- | --- |
| Determinación fiable, final o no final | Síntesis sustentada con fundamentos y carácter final/no final explícito. No implica expedición del Titulo o cierre de Acta. |
| Síntesis parcial con limitaciones | Parte válida interpretable y qué impide concluir globalmente; no conclusión final ficticia. |
| Impedimento de inicio comunicado | Causa permitida sin evaluación artificial ni declaración de situación académica. |

Estas distinciones no crean clase, enumeración o atributo editable de situación académica, ni nuevos valores de estado_participacion. Economía permanece separada salvo regla específica de dependencia. No se modifican Resultados, Fechas, realizaciones, reconocimientos o acreditaciones para producir una conclusión; el cumplimiento posterior no cambia retroactivamente el momento exigido para un prerrequisito.

### 6.6. Casos de aceptación del cierre y la determinación académica

| Caso | Comportamiento exigido |
| --- | --- |
| Acta con cierre previo coherente | Informar el existente sin duplicar cierre ni Fecha funcional. |
| Estado cerrado sin hecho de cierre reconstruible | Tratar inconsistencia, no cerrar otra vez, reabrir o fabricar fundamento. |
| AlumnoActa pendiente o desfavorable al finalizar el recorrido general | No bloquear automáticamente el cierre ni cambiar la situación individual; comprobar dependencias reales. |
| Deuda sin dependencia económica explícita para cerrar | No convertirla en condición universal de cierre ni ejecutar cobro por el proceso. |
| Actividad válidamente cancelada, sustituida o no exigible | Interpretar su significado histórico; no ausencia tratada automáticamente como incumplimiento. |
| Fecha funcional de cierre incompatible con hechos necesarios | No formalizar incoherencia ni alterar Fechas anteriores para salvarla. |
| Condición académica no aplicable frente a condición desconocida | Mantener causas distintas; ninguna acredita por sí sola incumplimiento o conclusión favorable. |
| Resultado general suficiente según reglas, sin detalle de módulo/materia | No fabricar exigencia de detalle o condición pendiente artificial. |
| Síntesis fiable pero recorrido aún evolutivo | Comunicar determinación no final; no forzar cierre del Acta o superación final. |
| Información esencial insuficiente para síntesis global | Comunicar parte interpretable y limitaciones o impedimento de inicio según el punto del recorrido; no situación final ficticia. |
| Modalidad de resultado general válida sin módulos/materias | No exigir resultados de detalle ficticios; comprobar condiciones aplicables antes de sintetizar. |
| Cierre con control opcional deshabilitado y sin dependencia específica vigente | No bloquear sólo por sus datos exclusivos ausentes; comprobar los demás requisitos reales del cierre. |
| Deshabilitación posterior a cierre o determinación conservados | Mantener hecho, fundamento y condiciones aplicadas; no reescribirlo, borrarlo o darlo por inexistente. |
| Auditoria no utilizada al determinar o cerrar | Conservar histórico funcional exigible sin Auditoria ficticia. |

Casos revisados documentalmente, no pruebas ejecutadas. Antes de operar: concretar fuentes/versiones y referencia al conjunto considerado, persistencia/recuperación del cierre y determinaciones, coherencia con Estado y Fechas, autorización/ámbito, concurrencia y tratamiento de incidencias. Las firmas, responsabilidades técnicas y estructuras físicas no quedan decididas por estos contratos.

### 6.7. Aplicabilidad contextual común a los contratos del núcleo

**Fuentes responsables:** [DC-002 §§5–6.2](DC-002-Organizacion-y-Configuracion.md#52-ámbitos-opcionales-obligatoriedad-contextual-y-presentación), RN-CFG-001/002/008 y RF-CFG-001/002/004; CU-009, CU-008, CU-021 y CU-020 conservan sus objetivos y resultados. Este contrato concreta cuándo se exige la información; no añade un estado, método, relación o atributo a Acta/AlumnoActa.

| Comprobación compartida | Regla del contrato |
| --- | --- |
| Ámbito y momento | Identificar Empresa, actuación y modalidad antes de determinar datos exigibles. Las condiciones de preparación, incorporación, cierre y determinación individual no se intercambian por compartir Acta. |
| Configuracion efectiva | Resolver las opciones conocidas pertinentes conforme a DC-002: particularización válida o general aplicable; false y cero válidos no son ausencia. Opción esencial ausente, inválida o no interpretable no acredita función deshabilitada ni autoriza completar con un valor ficticio. No exigir claves ajenas al uso. |
| Información exclusiva de una función | Si la función está efectivamente deshabilitada o la modalidad no usa el dato, su ausencia no impide una actuación ajena a ese ámbito. No solicitarlo, validarlo como obligatorio o crear filas/relaciones, cero o cadenas vacías para eludir su falta. Una acción propia del ámbito deshabilitado tampoco queda habilitada por omitir sus datos. |
| Condiciones independientes | Identidad de Acta/AlumnoActa, integridad común y condiciones normativas, académicas u operativas que sigan siendo aplicables conservan su exigencia. Desactivar control de Buques no prueba que una práctica se realizó o que desapareció una condición material de su realización. Si una condición esencial sigue siendo exigible y no puede comprobarse, conservar el impedimento o límite del proceso responsable. |
| Habilitación y facultad | Permiso no activa una función; función habilitada no concede permiso. Las operaciones genéricas del núcleo pueden continuar sólo si su propio contrato se satisface, sin ejecutar indirectamente una función deshabilitada. Presentación/idioma no alteran la validez de una propuesta. |
| Detalle evaluativo | Exigir módulos/materias o únicamente resultado general según modalidad y condiciones realmente aplicables. No fabricar detalle, resultados o aprobado por no usar esa función. Una exigencia normativa no desaparece por elegir una modalidad incompatible. |
| Dependencia económica | No bloquear preparación, incorporación o cierre por falta de datos exclusivos de un control económico no utilizado, salvo dependencia explícita que siga siendo aplicable. No deducir saldo cero, rentabilidad, Pago o satisfacción. Si la operación requerida es económica, utilizar su objetivo responsable y sus propias habilitaciones; no producir el hecho desde el núcleo. |
| Revalidación y cambios | Revalidar antes de conservar una propuesta si cambiaron opciones o condiciones relevantes. Un cambio esencial no mantiene por inercia la validación anterior. Deshabilitar no borra, cancela o reescribe automáticamente preparación, cierre, participaciones o determinaciones ya conservadas. |
| Histórico y conservación | Conservar las condiciones efectivamente utilizadas, su ámbito, procedencia y referencias suficientes cuando sean necesarias para reconstruir el resultado. Lo histórico no se reevalúa silenciosamente con la configuración actual. Auditoria no sustituye esta conservación; deshabilitarla no elimina su necesidad. |

La obligación contextual de un dato no se deriva directamente de obligatorio_en_general de ParametroConfiguracion: éste pertenece al contrato de configuración general. Tampoco justifica volver opcionales todos los atributos esenciales de una entidad realmente registrada. La ausencia legítima de un elemento de un ámbito no obliga a crear ese elemento incompleto. Persistencia/validación física y mecanismos de revisión coherente conservan su fase de diseño; no se crea un esquema distinto por Empresa ni una migración al cambiar una opción.

### 6.8. Identidad y equivalencia de AlumnoActa antes de reincorporación

**Fuentes responsables:** CU-008 §7 paso 11 y A3/A4; RN-ALU-001/002/003; CU-006 y RN-ALU-004/005 para traslado; CU-007 y RN-ALU-006/007 para cambio de titulación. Este contrato concreta la comprobación ya exigida por §6.2; no define una nueva modalidad de matrícula, baja o reincorporación ni un resultado adicional de CU-008.

| Dimensión | Comprobación y límite |
| --- | --- |
| Identidad de la participación | AlumnoActa conserva id propio y referencias estables a un Alumno y un Acta. La identidad no se obtiene sólo de codigo_expediente, nombre personal, Titulo o etiqueta administrativa. Identificar primero los elementos concretos; coincidencias de nombre o documento no autorizan fusionar Personas/Alumnos dentro de este contrato. |
| Par Alumno–Acta | Sirve para localizar antecedentes candidatos de la misma participación, no para concluir automáticamente que cualquier fila del par representa exactamente el mismo hecho ni para permitir otra. Actas distintas, aunque compartan Titulo o denominación, constituyen contextos distintos y no se sustituyen entre sí. |
| Significado funcional | Contrastar qué incorporación o participación representa el antecedente y qué solicita la nueva actuación, con contexto_incorporacion, referencia_condiciones, Fechas, procedencia y relaciones responsables cuando sean pertinentes. No comparar textos libres como si su igualdad o diferencia decidiera identidad. No crear un nuevo campo, hash o clave por cada dato usado en la comprobación. |
| Antecedente equivalente comprobado | No crear otro AlumnoActa, reasignar, reactivar o editar el existente para simular una nueva incorporación. CU-008 comunica Incorporación no realizada respecto de esa nueva solicitud, manteniendo la participación previa y su significado; consultar su detalle conserva su propia autorización. |
| Antecedente de otro hecho o contexto | Identificar su significado y la fuente que permite o impide continuar. La diferencia aparente no es autorización suficiente de una nueva incorporación. Si es traslado, cambio de titulación, continuación, rectificación o cualquier objetivo específico, conservar esa frontera y no resolverlo como alta ordinaria. No se fija aquí una política general de segunda incorporación en la misma Acta. |
| Antecedente ambiguo, incompleto o varios equivalentes aparentes | No elegir el último, primero o activo por rutina; no fusionar, eliminar o modificar hechos para despejar la duda. Esclarecer identidad y significado mediante la actuación responsable antes de autorizar la propuesta. No afirmar inexistencia por información inaccesible, búsqueda incompleta o falta de facultad para ver antecedentes. La comprobación no concede acceso a datos protegidos. |
| Estado y disponibilidad | Un cambio de estado_participacion, activo, deleted_at, codigo_expediente o anotaciones no establece por sí solo una nueva participación ni invalida la anterior. Considerar los antecedentes conservados pertinentes dentro de la comprobación autorizada; no omitirlos sólo por no formar parte de la lista ordinaria de registros activos. No permiso de restauración, baja o borrado por este contrato. |
| Traslado y cambio de titulación | CU-006 conserva origen y constituye su destino propio según sus condiciones, con el mismo Alumno y Actas distintas; no mueve el id del origen. CU-007 conserva el contexto previo y constituye el que corresponda al nuevo Titulo conforme a su fuente; no sustituye una participación histórica. Ninguno evita comprobar el significado de antecedentes pertinentes o concede aprovechamientos automáticos. |
| Revalidación y repetición | Antes de conservar una incorporación, repetir la comprobación pertinente sobre sujeto, destino, significado, facultad y antecedentes que pudieran haber cambiado. Si ya se comprueba la misma participación, no crear otra por repetir la solicitud. Una respuesta perdida o resultado técnico no verificable no prueban ausencia del registro ni autorizan reintento ciego; no inventar un tercer resultado funcional de CU-008 o garantizar rollback. |
| Restricción de datos pendiente | Mantener la unicidad funcional: no dos registros que representen exactamente la misma participación. La UK física candidata Alumno + Acta no se aprueba universalmente ni se descarta por este análisis. Su elección requiere política confirmada para los contextos efectivamente admitidos, tratamiento del histórico y mecanismo de comprobación bajo concurrencia. Configuracion no crea esa política sin contrato responsable ni habilita duplicados. |

**Límite de decisión:** el contrato permite comprobar y preservar identidades, y rechaza la duplicación de una participación inequívocamente existente. No resuelve por analogía si la Empresa permitirá en el futuro una segunda participación funcional distinta del mismo Alumno en la misma Acta, ni cómo se tramitaría. Ese supuesto necesita finalidad, autorización, condiciones y recorrido propios antes de aceptar una nueva escritura. No es un permiso ya concedido ni una prohibición universal inferida de la clave candidata.

| Escenario documental | Comportamiento exigido |
| --- | --- |
| Se repite una solicitud de la misma participación conservada | No otro AlumnoActa; mantener el resultado de CU-008 respecto de la nueva solicitud y el antecedente intacto. |
| Mismo par con codigo_expediente, anotación o Estado distintos | No deducir nueva participación de esa diferencia; contrastar su significado. |
| Participación previa inactiva o eliminada lógicamente | No ignorar el antecedente ni reactivarlo/duplicarlo por rutina; autorización y actuación responsables. |
| Otra Acta del mismo Titulo | Mantener identidad distinta del contexto; no confundir con antecedente del mismo Acta ni asumir incorporación autorizada. |
| Mismo par con otro contexto alegado pero sin fuente suficiente | No autorizar segunda incorporación por la alegación; esclarecer el supuesto y su recorrido responsable. |
| Varios antecedentes aparentemente equivalentes | Tratar la inconsistencia sin elegir el último o fusionar/eliminar automáticamente. |
| El antecedente no es visible al solicitante | No revelar datos protegidos ni inferir que no existe; la decisión de integridad requiere comprobación autorizada suficiente. |
| Se consolida otra participación equivalente mientras se prepara la propuesta | Revalidar y no duplicar; mecanismo de concurrencia pendiente, sin transacción o bloqueo fijados aquí. |
| Se informa traslado o cambio de titulación | Mantener objetivo e identidades responsables, sin reasignar el registro de origen para simular destino. |

Casos revisados sobre contratos, no pruebas de aplicación ejecutadas. La política de contextos múltiples/reincorporación permanece explícita; antes de diseñar la restricción física deberá resolverse para los usos que realmente se admitan. Identidad funcional y conservación histórica no se delegan exclusivamente en una etiqueta, un índice técnico o Auditoria.

### 6.9. Referencias funcionales, comparación y normalización

**Base responsable:** atributos de §4 y contratos §6 puntos 3/4 y §§6.1/6.2/6.8. DC-002 §§5/5.1 gobierna cualquier elección configurable de comparación cuando su contrato esté definido. Se distingue identidad técnica, referencia funcional y representación legible. Este apartado no establece formato oficial, numerador automático, algoritmo de normalización, parámetros nuevos o restricciones físicas.

| Dato o ámbito | Contrato de distinción |
| --- | --- |
| Acta.id y AlumnoActa.id | Identidades internas estables; no se sustituyen por referencia, código, nombre, número de documento personal o posición en una lista. Desactivación/eliminación lógica no permiten reutilizarlas. |
| Acta.referencia | Obligatoria, no blanca y distinta dentro del conjunto **Empresa responsable + ejercicio_referencia + referencia** conforme a la comparación admitida. Empresa se identifica por su entidad concreta, no por su nombre visible. La misma referencia en otra Empresa o ejercicio no constituye por sí sola colisión de esa clave funcional. |
| Acta.ejercicio_referencia | Se informa expresamente conforme al criterio de numeración, con interpretación anual suficiente. No se obtiene cortando un prefijo de referencia ni desde created_at o el año actual. Un curso que cruza de año no cambia por ello su referencia/ejercicio. El rango válido y la representación física se concretan en su fase; no se inventa un valor para suplir ausencia. |
| Acta.codigo | Auxiliar opcional. Si se utiliza debe distinguir el registro dentro de su ámbito responsable, pero el perfil vigente no fija que dicho ámbito sea necesariamente Empresa, Empresa/ejercicio o todo el Sistema. Determinarlo antes de un uso que dependa de su unicidad; no copiar automáticamente el ámbito de referencia ni convertir codigo en sustituto obligatorio. |
| AlumnoActa.codigo_expediente | Opcional; cuando se informa distingue la participación **dentro del Acta concreta** conforme a la comparación admitida. Igual código en otra Acta no colisiona por esa regla. Código distinto no demuestra otra participación funcional ni autoriza el duplicado que impide §6.8. |
| Nombres y referencias de condiciones | nombre es descriptivo, no clave global. referencia_condiciones remite al contexto/versiones responsables; no se interpreta como código único de Acta o expediente ni se somete por analogía al formato de éstos. |

**Contrato común de comparación.** Una misma referencia completa y un mismo ámbito deben producir una comparación coherente en captura, comprobación, búsqueda responsable e integridad al conservar. No usar sólo prefijo, subcadena, etiqueta traducida, nombre del Centro o valor truncado. La comparación de unicidad no depende de qué registros se muestran en la pantalla ni de que el solicitante pueda consultar su detalle. El tratamiento autorizado del conflicto no revela antecedentes protegidos.

La política de normalización deberá determinar expresamente las transformaciones admitidas y su significado para cada dato: espacios, mayúsculas/minúsculas, signos, separadores y demás variantes pertinentes. No equiparar silenciosamente `001` con `1`, eliminar guiones/espacios o cambiar caracteres por una conveniencia de búsqueda. Tampoco imponer lo contrario como regla definitiva sin contrato. Las longitudes, caracteres permitidos, comparación del motor e índices físicos se fijarán después de esa decisión funcional, no al revés. El dato conservado y la representación usada para comparar deben permitir interpretar la referencia y su procedencia cuando sea necesario, sin obligar aquí a una columna adicional.

**Ausencia y dato inválido.** Ausencia legítima de codigo o codigo_expediente no se completa con `0`, un id, un nombre o un código generado para simular información. Una cadena informada que carezca de contenido significativo no acredita un código válido; su tratamiento como error de captura o ausencia opcional debe ser explícito en el contrato del campo. Para referencia, ejercicio y demás datos obligatorios no se admite eludir su falta mediante un valor de sustitución. Un valor válido que contenga ceros no se descarta sólo por esa representación.

**Histórico, cambios y colisiones.** Una referencia de Acta ya utilizada no se reasigna a otra identidad dentro del mismo ámbito por desactivar o eliminar lógicamente el registro. La comprobación considera antecedentes conservados pertinentes y no sólo los activos visibles. Esta regla de referencia no crea por analogía otra política de reutilización de codigo o codigo_expediente, cuyos usos deben preservar la interpretación histórica. Cambiar un código o corregir una referencia no cambia id ni reasigna Alumno/Acta; la actuación requiere facultad, fuente y conservación suficientes. No se crea por este apartado un objetivo genérico de renumeración o edición libre.

Si una política de comparación cambia, comprobar sus efectos sobre los valores y ámbitos existentes antes de aceptarla en el uso dependiente. Una colisión nueva exige tratamiento responsable; no renombrar, fusionar, eliminar o reinterpretar automáticamente hechos anteriores. Conservar lo necesario para reconstruir las referencias efectivamente utilizadas. Configuracion centraliza las elecciones que se admitan variar, con definición, ámbito, revisión y permisos; no se habilita aquí texto ejecutable, una clave arbitraria o una fórmula libre de normalización.

| Escenario documental | Comprobación exigida |
| --- | --- |
| Misma referencia, misma Empresa y ejercicio | Comprobar colisión completa según política admitida; no crear otra identidad para eludirla. |
| Misma referencia en otra Empresa o ejercicio | No rechazar sólo por coincidencia global; mantener su ámbito funcional. |
| Acta atraviesa el cambio de año natural | Conservar ejercicio y referencia propios; no renumeración automática. |
| Mismo codigo_expediente en Actas distintas | Valorar cada ámbito concreto, sin unicidad global inventada. |
| Código distinto para la misma participación | Mantener comprobación de equivalencia; la diferencia no autoriza otro AlumnoActa. |
| Código auxiliar o expediente opcionales ausentes | No crear un sustituto ficticio; no forzar su uso por una clave técnica propuesta. |
| `001` y `1`, o variantes de espacios/mayúsculas | Resolver conforme a una política definida antes de declarar igualdad o diferencia determinantes. |
| Referencia de Acta previa inactiva o eliminada lógicamente | No reutilizarla para otra identidad del mismo ámbito ni ignorarla por el filtro de activos. |
| Cambio de política hace coincidir valores antes distintos | No aplicar fusión, renumeración o eliminación automáticas; determinar efecto y actuación responsables. |
| Colisión con un antecedente protegido | Comprobar integridad con autorización suficiente, sin comunicar datos fuera del permiso. |

**Pendientes previos al uso dependiente:** política concreta de normalización por dato, ámbito definitivo de Acta.codigo, reglas de captura, tratamiento de correcciones y comparación coherente al conservar bajo concurrencia. La referencia funcional anual y el ámbito del expediente ya están definidos; estos pendientes no se presentan como decisiones resueltas ni impiden comprender el perfil documental actual. La UK candidata Alumno + Acta mantiene el límite de §6.8. No esquema, migración o motor de datos generado; casos revisados documentalmente, no pruebas de aplicación.

### 6.10. Conservación recuperable del contexto y las condiciones utilizadas

**Fuentes responsables:** RN-AUD-001/002, RN-CFG-002, RF-AUD-001 y RF-CFG-002, junto a CU-009/008/021/020 y los contratos §§6.1–6.9. Se concreta la garantía ya exigida en §6 punto 13. «Conjunto conservado» designa información funcional vinculada e interpretable; no una nueva clase, tabla o formato de archivo.

| Información que debe poder reconstruirse cuando sea necesaria para interpretar el resultado |
| --- |
| Identidad del Acta y ámbito responsable, alcance de la valoración, condiciones concretas y fuentes/versiones utilizadas, previsiones pertinentes, impedimentos y límites considerados, decisión del Gestor y fundamento conservado, Fechas funcionales pertinentes y resultado de preparación. Existencia, decisión y preparación suficiente permanecen distintas. |
| Sujeto y Acta identificados, participación constituida cuando el resultado lo acredita, condiciones/prerrequisitos exigibles en ese momento, hechos/evidencias y comprobaciones pertinentes de acceso, aplicabilidad, equivalencia y naturaleza ordinaria, contexto individual y referencias de condiciones, Fechas funcionales pertinentes y resultado propio de CU-008. No satisfacción posterior de todos los requisitos inferida de la incorporación. |
| Acta y cierre identificables, recorrido general considerado, condiciones y cambios válidos pertinentes, hechos que sustentan finalización, dependencias aplicables, incidencias/límites interpretados, Fecha funcional de cierre, fundamento y Estado cuando sea consecuencia del hecho. No se sustituye por una etiqueta de cerrado o por los resultados individuales. |
| Participación y alcance de determinación, conjunto de condiciones consideradas y su aplicabilidad, hechos/evidencias/reconocimientos válidos y reglas utilizados, condiciones no aplicables/pendientes/no satisfechas y límites de información diferenciados, síntesis y carácter final/no final cuando pueda concluirse. Una nueva evaluación no reescribe el fundamento de una determinación anterior. |

**Vinculación suficiente.** Debe poder determinarse qué información pertenece a qué actuación, contexto y resultado, con los antecedentes pertinentes cuando existan. Cada referencia debe conducir al contenido o versión que realmente se utilizó, o éste debe poder reconstruirse mediante datos conservados suficientes. Tener un identificador de fuente que sólo lleva a su fila actual mutable no satisface esa garantía. Tampoco la satisfacen por sí solos texto narrativo, campos referencia_condiciones, Enlace, created_at/updated_at o registros de Auditoria. La autoría funcional se conserva cuando el recorrido o la regla la requieren; no se añade una exigencia universal de Gestor a actuaciones cuyo actor responsable es otro.

**Contenido proporcionado al uso.** Conservar las condiciones, valores y partes relevantes que sustentaron la actuación, con procedencia y significado suficientes. No se exige clonar íntegramente cada Titulo, Configuracion, Normativa o base de datos por cada hecho. El diseño puede conservar versiones estables o materializar lo necesario conforme a la fuente responsable; este contrato no elige entre esas estrategias. Distinguir lo conocido, lo no aplicable, lo pendiente y lo no verificable cuando afecten a la interpretación, sin inventar una nueva clasificación editable o un valor de Tipo.

**Configuracion y coherencia.** Cuando opciones, modalidad o política de cálculo influyan en la actuación, conservar lo efectivamente aplicado y su procedencia/revisión pertinentes según DC-002 y RN-CFG-002. Resolver valores actuales al consultar el pasado no reconstruye el contexto original. No combinar silenciosamente condiciones de revisiones incompatibles para afirmar que la propuesta confirmada se conserva íntegra. Un cambio esencial entre valoración y conservación exige la revalidación del proceso responsable. La información que no intervino en la actuación no se incorpora por rutina.

**Comprobación del resultado.** Antes de acreditar la postcondición, comprobar que el hecho y las piezas que su propio contrato exige están conservados, vinculados y recuperables con significado suficiente. Un flag, respuesta de interfaz o apunte de Auditoria no demuestra por sí solo esa suficiencia. Si falta una pieza esencial o el resultado no es verificable, delimitar lo comprobado y tratar la incidencia según el caso responsable; no fabricar éxito, ausencia de efectos, reversión o reintento automático. Se mantienen los resultados funcionales de CU-008 y las distinciones de §§6.2/6.8: no se crea un tercer resultado de incorporación por esta comprobación.

**Consulta y evolución.** Consultar el hecho pasado mantiene su contexto conservado y acceso autorizado, sin recalcularlo o reinterpretarlo silenciosamente con fuentes actuales. Si procede una revisión, corrección, traslado o cambio posterior, conservar su propia identidad/fundamento y la relación con el antecedente cuando sea necesaria. No modificar retroactivamente hechos anteriores para que satisfagan una condición conocida después. Una limitación posterior de acceso no borra el hecho ni autoriza revelar el contexto protegido; comunicar sólo el alcance permitido.

**Fuentes externas y referencias.** Identificar y conservar lo necesario para justificar las condiciones realmente aplicadas sin convertir este contrato en obligación de editar documentos externos o duplicarlos íntegramente. Un documento externo que cambie manteniendo su enlace no exige por sí solo una modificación ordinaria de ese Enlace; su dirección actual tampoco prueba cuál era el contenido usado en una actuación anterior. La conservación suficiente de la condición o evidencia pertinente se resuelve en su ámbito documental, no fingiendo que la URL conserva versiones.

**Auditoria y deshabilitación.** El histórico funcional anterior permanece independiente de que Auditoria estuviera habilitada o de que después se deje de utilizar una función opcional. No generar Auditoria ficticia, borrar decisiones o reescribir contextos por una deshabilitación. Auditoria mantiene consulta propia autorizada sólo al Administrador del Sistema; esa restricción no convierte todo acceso legítimo a hechos académicos en consulta administrativa de Auditoria.

| Escenario documental | Garantía exigida |
| --- | --- |
| Cambian condiciones del Titulo después de preparar un Acta | Recuperar las condiciones utilizadas y su procedencia, sin sustituirlas por las actuales. |
| Se modifica Configuracion tras una incorporación | Mantener valores/modalidad aplicados cuando sean relevantes para interpretarla; no reevaluación histórica silenciosa. |
| Hay referencia_condiciones informada pero sólo apunta a una fila mutable | No acreditar conservación recuperable únicamente por existir el texto de referencia. |
| Se conserva el flag de preparación o Estado de cierre, pero falta fundamento esencial | No declarar satisfecho el conjunto exigible por ese dato aislado. |
| Se produce una determinación posterior con nuevas evidencias | Conservar su contexto y antecedente pertinentes; no cambiar retroactivamente el fundamento de la anterior. |
| Cambia una condición esencial mientras se conserva la propuesta | Revalidar el conjunto relevante; no mezclar revisiones incompatibles como si fueran la propuesta confirmada. |
| El resultado de conservación no puede comprobarse | Comunicar sólo lo conocido conforme al caso; no ausencia de efectos o repetición segura supuestas. |
| Auditoria estaba deshabilitada | Mantener histórico funcional suficiente sin simular que se generó Auditoria. |
| Documento externo cambia sin modificar la URL | No exigir edición del enlace sólo por ese hecho; tampoco usar la URL actual como prueba de la versión usada. |

Casos revisados documentalmente, no pruebas ejecutables de conservación. Permanecen para diseño y verificación antes de escrituras reales: representación estable de versiones/materializaciones y vínculos, resolución y recuperación suficientes, autorización, coherencia del conjunto bajo concurrencia y tratamiento de fallos. No se declara que los atributos del perfil actual o el XMI implementen estos mecanismos; no nuevo almacenamiento, clase de contexto, transacción o algoritmo elegidos por este contrato.

## 7. Alcance documental

Esta ficha contiene el diseño consolidado de dos clases, 31 atributos propios y siete asociaciones. Los escenarios son especificaciones de aceptación; no acreditan pruebas de software ejecutadas. La realización física de las restricciones y la conservación del contexto se verifica en la implementación y en el modelo de datos.

## 11. Referencia de lugar previsto del Acta — 2026-11-22

El catálogo de lugares se amplía según las necesidades de las Actas y las participaciones y permite reutilizar identidades. No se exige precargar todos los lugares ni mantener una relación exhaustiva de sedes por convocatoria. La convocatoria y el lugar previstos del Acta son opcionales y modificables por el Gestor sin historial obligatorio de sus previsiones anteriores. Cada participación conserva su convocatoria y lugar propios; cambiar la previsión no los modifica, y otra convocatoria real se registra como otra participación sin borrar la anterior ni sus Resultados. La validez de un lugar para una convocatoria se comprueba con la información oficial o evidencia pertinente; no se deduce de su mera presencia en el catálogo. Lugar físico y Administración convocante no son equivalentes. No se reconoce automáticamente un aprobado parcial por coincidencia de lugar o territorio.

La asociación de lugar previsto se define y presenta en DC-020, reutilizando Acta del núcleo académico. No crear otra clase Acta ni una segunda asociación al mostrarla en otra vista.

### Asociación Acta — LugarExamen: lugar previsto

Reutilizar ambas clases. Asociación ordinaria, sin agregación ni composición. Propietario: Actas. Nombre: `lugarExamenPrevisto`.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| LugarExamen | lugar_examen_previsto | 0..1 |
| Acta | actas_con_prevision | 0..* |

**Documentation exacta:**

> Relaciona un Acta con el LugarExamen que sirve como previsión organizativa. Cada Acta puede tener cero o un lugar previsto y un LugarExamen puede ser previsto por cero o múltiples Actas. El Gestor puede establecer, cambiar o retirar esta previsión sin obligación de conservar sus valores anteriores. La relación no asigna lugares a participaciones individuales ni modifica sus lugares o Resultados.

La FK actas.lugar_examen_previsto_id materializa esta asociación. No se añade un atributo escalar UML que duplique el extremo de asociación. La construcción y el contraste de la ampliación se registran en DC-020.
