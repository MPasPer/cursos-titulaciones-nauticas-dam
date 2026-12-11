# DC-005 — Titulaciones y normativa

**Entrega provisional para revisión del tutor — no definitiva.**

## Índice

1. [Propósito](#1-propósito)
2. [Alcance y modelo](#2-alcance-y-modelo)
3. [Referencias del diseño](#3-referencias-del-diseño)
4. [Paquetes y referencias](#4-paquetes-y-referencias)
5. [Asociaciones y multiplicidades](#5-asociaciones-y-multiplicidades)
6. [Decisiones y límites](#6-decisiones-y-límites)
7. [Descripciones de clases, paquete y diagrama](#7-descripciones-de-clases-paquete-y-diagrama)
8. [Perfil integral de Titulo](#8-perfil-integral-de-titulo)
9. [Perfil integral de Normativa](#9-perfil-integral-de-normativa)
10. [Integridad e interpretación histórica](#10-integridad-e-interpretación-histórica)
11. [Alcance de verificación](#11-alcance-de-verificación)

| Campo | Valor |
|---|---|
| **Documento** | Titulaciones y normativa |
| **Identificador** | DC-005 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-09-14 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Perfil de las entradas académicas reguladas y sus referencias normativas, conservando identidad, naturaleza, temporalidad e histórico. |
| **Documentos relacionados** | DC-000/001/003/004/016/018/028/031, DOM-003/004, IFNT-FAVM, PRC-001/002, NOM-003/004, ARQ-000 |


## 1. Propósito

Identificar las entradas del catálogo académico regulado y las disposiciones que fundamentan sus condiciones, diferenciando relación normativa potencial, aplicabilidad contextual y obtención individual. La naturaleza conserva título/licencia sin convertir todas las entradas en títulos por comodidad. Se define el perfil completo de cada clase, no las condiciones de todos los programas o el catálogo legal definitivo.

## 2. Alcance y modelo

Dos clases del paquete Academico::Titulaciones: Titulo y Normativa. El perfil contiene 27 atributos y tres asociaciones. Las colecciones derivadas reutilizan Fecha y Enlace por sus mecanismos transversales.

## 3. Referencias del diseño

DOM-003 y DOM-004; PRC-001 y PRC-002; IFNT-FAVM; DC-000, DC-004, DC-016 y DC-018; NOM-003 y NOM-004. Estas fuentes distinguen definición regulada, clasificación, temporalidad y condiciones de obtención.

## 4. Paquetes y referencias

Clases::Academico::Titulaciones contiene Titulo y Normativa. Tipo pertenece a Transversales::Clasificacion, Fecha a Transversales::Tiempo y Enlace a Transversales::GestionDocumental. Conservar Documentation y atributos de esas tres referencias. No otra clase por naturaleza, versión de norma o fecha.

## 5. Asociaciones y multiplicidades

### 5.1. normativasTitulo

**Nombre de asociación:** `normativasTitulo`. **Propietario:** Titulaciones.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Titulo | titulos_relacionados | 0..* |
| Normativa | normativas_relacionadas | 0..* |

**Descripción:**

> Relaciona Titulo y Normativa como fundamentación o condicionamiento normativo potencial. Una entrada académica puede relacionarse con cero o múltiples disposiciones y una disposición con cero o múltiples entradas. La asociación no contiene datos propios de aplicación ni acredita por sí sola vigencia o aplicabilidad; las condiciones y contextos conservados determinan el efecto, sin trasladar cambios retroactivos a Actas anteriores.

### 5.2. naturaleza

**Nombre de asociación:** `naturaleza`. **Propietario:** Titulaciones.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Titulo | entradas_por_naturaleza | 0..* |
| Tipo | naturaleza | 1 |

**Descripción:**

> Clasifica la naturaleza de la entrada académica mediante exactamente un Tipo. Grupo inicial 211120 — Naturaleza de la entrada académica; valores 2111200001 Título y 2111200002 Licencia. El nombre técnico de la clase Titulo no convierte una licencia en título ni la etiqueta crea una nueva titulación, requisitos o atribuciones. Un Tipo puede clasificar cero o múltiples entradas; la selección debe respetar la identidad y fuente oficial.

### 5.3. nivelDescriptivo

**Nombre de asociación:** `nivelDescriptivo`. **Propietario:** Titulaciones.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Titulo | titulos_por_nivel | 0..* |
| Tipo | nivel_descriptivo | 0..1 |

**Descripción:**

> Clasifica opcionalmente el nivel descriptivo de Titulo mediante Tipo. Grupo inicial 211110 — Niveles disponibles; valores 2111100001 Básico, 2111100002 Intermedio, 2111100003 Avanzado, 2111100004 Profesional y 2111100005 Especializado. La clasificación no acredita habilitación profesional, dificultad calculada, jerarquía legal, prerrequisito o exigencia de título previo. No se asigna un nivel por defecto o por la posición de otra entrada.

## 6. Decisiones y límites

La base N:M inicial conserva su semántica: relación no equivale a aplicabilidad. No una clase intermedia mientras no haya información propia de combinación. Las Fechas derivadas y referencias web se reutilizan por sus mecanismos; no URL duplicada, FK por cada fecha, clase NormativaAplicable o depósito libre de condiciones en textos. Identidad/códigos internos no sustituyen referencias oficiales. Atribuciones/ámbito descriptivos no se ejecutan como reglas.

## 7. Descripciones de clases, paquete y diagrama

**Paquete Titulaciones — Descripción:**

> Agrupa los clasificadores responsables de la definición de las titulaciones y de su marco académico regulado. Incluye Titulo como finalidad académica general y Normativa como disposición que puede fundamentar o condicionar sus condiciones de obtención, sin limitar las relaciones transversales de Normativa con otros ámbitos.

**Clase Titulo — Descripción:**

> Representa una entrada del catálogo académico regulado y sus condiciones generales, conservando explícitamente su naturaleza de título o licencia sin equipararlas. Mantiene identidad, denominación, atribuciones documentadas y referencias históricas, diferenciadas de la oferta comercial de Empresa y de la obtención individual. Puede dar lugar a múltiples Actas; un cambio posterior no modifica automáticamente las condiciones aplicadas a hechos anteriores.

**Clase Normativa — Descripción:**

> Representa una disposición normativa identificable con referencia oficial y versión o alcance conocidos cuando sean necesarios. Conserva referencias a sus fuentes y Fechas funcionales y puede fundamentar distintas entradas académicas sin resultar aplicable automáticamente. Su disponibilidad operativa, consulta o relación con un Titulo no sustituyen vigencia, ámbito y condiciones del contexto ni permiten reinterpretar hechos históricos.

**Diagrama DC-005 — Titulaciones y normativa — Descripción:**

> Vista del catálogo académico regulado y sus referencias normativas, con los perfiles de Titulo y Normativa, identidad, datos documentales, disponibilidad y Fechas derivadas. Conserva la relación normativa N:M potencial y diferencia naturaleza de título/licencia y nivel descriptivo mediante Tipo. Reutiliza Fecha y Enlace sin duplicar sus mecanismos o convertir referencias y textos en reglas automáticas de obtención o aplicabilidad.

## 8. Perfil integral de Titulo

| Atributo | Tipo lógico | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | vacío | ReadOnly, Identificación |
| codigo | string | 0..1 | vacío | ninguna |
| nombre | string | 1 | vacío | ninguna |
| abreviatura | string | 0..1 | vacío | ninguna |
| descripcion | string | 0..1 | vacío | ninguna |
| atribuciones | string | 0..1 | vacío | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |
| fechas_definicion | Fecha | 0..* | vacío | ReadOnly, Derived, Unique de colección |

**Titulo.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**Titulo.codigo — Descripción:**

> Código interno de referencia del registro cuando se utilice. Debe ser único en su catálogo entre valores informados según la normalización acordada y no se reutiliza para otra identidad. No sustituye el identificador interno, la denominación oficial o una referencia de la autoridad competente; Unique de colección UML no configura esa restricción.

**Titulo.nombre — Descripción:**

> Denominación oficial o reconocida de la entrada del catálogo académico, conservando su naturaleza de título o licencia según la autoridad competente. No se inventa una titulación por modificar el texto ni se deduce la identidad desde una hoja de Tipo. Las rectificaciones o cambios respaldados conservan su procedencia e histórico.

**Titulo.abreviatura — Descripción:**

> Abreviatura reconocible de la entrada académica cuando exista. No es por sí sola identidad única, jerarquía de acceso, capacidad, condición de obtención o acreditación individual.

**Titulo.descripcion — Descripción:**

> Descripción general de la entrada académica y su alcance conocido. No sustituye requisitos, prácticas, formación, evaluación o documentación estructurados ni convierte una explicación en una regla automática.

**Titulo.atribuciones — Descripción:**

> Síntesis documental de las atribuciones respaldadas por la autoridad competente, distinguiendo las básicas de las complementarias cuando corresponda. No acredita su obtención por una Persona ni habilita por sí sola una actividad; el detalle, fuente, ámbito y vigencia responsables deben conservarse sin reinterpretar hechos anteriores.

**Titulo.observaciones — Descripción:**

> Anotaciones complementarias de la representación del registro y de sus límites conocidos. No sustituyen fuente, requisitos, ámbito, vigencia, autorización o conservación histórica exigibles.

**Titulo.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. Su desactivación conserva identidad, relaciones y usos históricos y lo retira de nuevos usos ordinarios salvo actuaciones específicas autorizadas. No determina validez académica, vigencia normativa o aplicabilidad histórica, no modifica otros registros ni informa deleted_at.

**Titulo.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**Titulo.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Titulo.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**Titulo.fechas_definicion — Descripción:**

> Colección derivada de las Fechas funcionales de esta entrada del catálogo académico, conservadas por el mecanismo polimórfico de Fecha. Grupo inicial 222100 — Fechas del ciclo de vida del título; para este uso se admiten 2221000005 Inicio de aplicación de la definición y 2221000006 Fin de aplicación de la definición. Cada hecho conserva su contexto o versión y precisión suficiente, sin imponer una fecha de cada Tipo ni elegir automáticamente la última. No contiene expedición, renovación o caducidad de una titulación individual y no sustituye timestamps técnicos.

## 9. Perfil integral de Normativa

| Atributo | Tipo lógico | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | vacío | ReadOnly, Identificación |
| codigo | string | 0..1 | vacío | ninguna |
| denominacion | string | 1 | vacío | ninguna |
| referencia_oficial | string | 1 | vacío | ReadOnly |
| organismo_emisor | string | 0..1 | vacío | ninguna |
| ambito | string | 0..1 | vacío | ninguna |
| version_fuente | string | 0..1 | vacío | ninguna |
| descripcion | string | 0..1 | vacío | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |
| fechas_normativas | Fecha | 0..* | vacío | ReadOnly, Derived, Unique de colección |
| enlaces_normativos | Enlace | 0..* | vacío | ReadOnly, Derived, Unique de colección |

**Normativa.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**Normativa.codigo — Descripción:**

> Código interno de referencia del registro cuando se utilice. Debe ser único en su catálogo entre valores informados según la normalización acordada y no se reutiliza para otra identidad. No sustituye el identificador interno, la denominación oficial o una referencia de la autoridad competente; Unique de colección UML no configura esa restricción.

**Normativa.denominacion — Descripción:**

> Denominación identificable de la disposición o fuente normativa conservada. Se mantiene diferenciada de la referencia oficial y de la versión consultada. No determina por sí sola que la disposición resulte aplicable al contexto.

**Normativa.referencia_oficial — Descripción:**

> Referencia suficiente y estable de la disposición, como identificador oficial o cita de publicación inequívoca. Identifica la misma disposición con independencia del formato o dirección web de consulta; no se cambia para reasignar el registro a otra norma. Su existencia no prueba vigencia o aplicabilidad.

**Normativa.organismo_emisor — Descripción:**

> Denominación conocida de la autoridad u organismo emisor de la disposición. Es información descriptiva respaldada por la fuente; no crea una autoridad, permiso, actor o competencia territorial por el mero texto.

**Normativa.ambito — Descripción:**

> Descripción conocida del ámbito territorial, material o funcional de la disposición. No es una regla ejecutable de aplicabilidad ni sustituye condiciones y referencias contextuales; una descripción incompleta no permite afirmar que la norma resulte aplicable.

**Normativa.version_fuente — Descripción:**

> Identificación de la edición, redacción o versión de la fuente normativa consultada cuando sea conocida o exigible. Se conserva con su referencia y evidencia; no se deduce de updated_at ni equivale a fecha de publicación o entrada en vigor. Una consulta posterior no reemplaza silenciosamente la versión que fundamentó hechos anteriores.

**Normativa.descripcion — Descripción:**

> Síntesis documental del contenido o efecto relevante de la disposición, sin sustituir su texto oficial, condiciones estructuradas o comprobación contextual. Su mantenimiento no modifica el contenido del documento externo ni acredita aplicabilidad.

**Normativa.observaciones — Descripción:**

> Anotaciones complementarias de la representación del registro y de sus límites conocidos. No sustituyen fuente, requisitos, ámbito, vigencia, autorización o conservación histórica exigibles.

**Normativa.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. Su desactivación conserva identidad, relaciones y usos históricos y lo retira de nuevos usos ordinarios salvo actuaciones específicas autorizadas. No determina validez académica, vigencia normativa o aplicabilidad histórica, no modifica otros registros ni informa deleted_at.

**Normativa.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**Normativa.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Normativa.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**Normativa.fechas_normativas — Descripción:**

> Colección derivada de las Fechas funcionales de esta Normativa, conservadas por el mecanismo polimórfico de Fecha. Grupo inicial 222904 — Fechas de Normativa; valores 2229040001 Publicación, 2229040002 Inicio de vigencia y 2229040003 Fin de vigencia. Pueden coexistir hechos del mismo Tipo con distinto contexto o versión. Una vigencia parcial o transitoria exige identificar su alcance; no se impone una fecha universal ni se determina aplicabilidad sólo por comparar fechas o activo.

**Normativa.enlaces_normativos — Descripción:**

> Colección derivada de los Enlaces cuyo elemento asociado es esta Normativa y que permiten localizar sus fuentes o recursos de consulta. Cada Enlace conserva su propia identidad, clasificación y referencia; no se crea una columna URL editable duplicada en Normativa ni una asociación física por cada fuente. La clasificación contextual de fuente puede utilizar 230600 — Tipo de referencia normativa conforme al contrato de Enlace; valores iniciales 2306000001, 2306000002, 2306000003, 2306000004 y 2306000005. Un enlace accesible no acredita autenticidad, vigencia o aplicabilidad; su cambio no reescribe la referencia o evidencia histórica utilizada.

## 10. Integridad e interpretación histórica

1. La identidad de catálogo se separa de la obtención individual, Documento/tarjeta y habilitación complementaria. En este perfil el nombre técnico Titulo agrupa entradas reguladas de naturaleza explícita; una licencia no se denomina título por el nombre de la clase. No crear una fila de título por cada Alumno, Acta o hoja de Tipo.
2. Conforme a IFNT-FAVM §7.1 y PRC-001 §8.1, preparar el catálogo oficial completo del ámbito del proyecto con documentación, atribuciones y exigencias antes de la carga inicial. No altas libres de titulaciones por Empresa o Gestor. El mantenimiento autorizado representa cambios de autoridad o rectificaciones trazables; no decide nuevas atribuciones. Este bloque no ejecuta la carga ni da por completos los pendientes de IFNT.
3. Los datos obligatorios no admiten blancos. Codigo es opcional, con UK lógica en cada catálogo para valores informados tras la normalización acordada; id es la identidad interna y no se reutiliza. Nombre/abreviatura o referencia web no se usan como clave global por coincidencia textual. Tipo SQL, cotejamiento, longitudes y tratamiento de NULL se concretan antes de generar datos.
4. No tipo_titulo_id con una hoja PNB/PER como sustituto de Titulo: las ramas 211100/211101 contienen referencias históricas a conceptos propios. Naturaleza usa 211120, no la denominación concreta; nivel_descriptivo usa 211110, no el código contradictorio 211100 de algunas fichas antiguas. Ningún nivel descriptivo determina requisitos o habilitación.
5. No importar precio_base, duracion_horas, requiere_practicas o requiere_examen como escalares universales. Precio/oferta pertenece al contexto comercial; duración y exigencia a condiciones, programa, TituloPractica y estructura evaluativa. No derivar false por ausencia de filas aún sin detallar ni sumar duraciones por analogía. La comprobación contextual será indeterminada si faltan condiciones esenciales.
6. Atribuciones, descripcion y ambito son síntesis documentales, no algoritmos de admisión. Condiciones oficiales se detallan con Requisito/Prerrequisito, TituloPractica, programas y evaluación en sus bloques responsables, con fuente y versión. Cada proceso aplica sus reglas y permite únicamente adaptación dentro de lo admisible; no se modifica el marco oficial desde Configuracion comercial.
7. referencia_oficial identifica una disposición y es estable; un cambio de norma no reasigna esa identidad. Version_fuente identifica la redacción consultada cuando proceda. Corregir metadatos o añadir otra redacción exige conservar antecedentes/evidencia; no duplicar la norma sólo por otra URL ni actualizar silenciosamente el soporte que fundamentó Actas anteriores.
8. Las Fechas derivadas usan Fecha con único elemento asociado, Tipo y contexto/versión. No columnas de calendario duplicadas, una fecha por hoja obligatoria o UK universal por elemento/Tipo. Publicación, vigencia y aplicación tienen significados distintos. Temporalidad parcial/transitoria requiere alcance preciso; una fecha ausente o imprecisa no acredita aplicabilidad. No emparejar inicios/fines de versiones distintas o elegir ciegamente la última Fecha.
9. Las Fechas de expedición, renovación o caducidad individual no pertenecen a la definición de Titulo; sus antecedentes históricos se conservan para el contexto personal/documental responsable. Las nuevas opciones 2221000005/0006 describen aplicación de la definición, no la vida de un título obtenido. Timestamps técnicos se mantienen diferenciados.
10. Enlace conserva la localización de consulta y su elemento asociado Normativa; la colección es una consulta del mecanismo transversal, no una URL escalar duplicada ni permiso para editar documentos externos. La naturaleza y resolución técnica de ese mecanismo se completan en DC-028/datos antes de escrituras. No se crean Documento o enlaces ficticios para rellenar una norma cuya referencia es suficiente sin recurso web.
11. Titulo–Normativa sigue N:M simple sin datos propios de combinación: no TituloNormativa o NormativaAplicable por analogía. No guardar territorio, vigencia o excepciones del vínculo mediante textos ocultos en la asociación. Si una combinación concreta necesita identidad/información propia, revisar primero el diseño conceptual. Las condiciones aplicadas y su fuente se conservan en el contexto responsable, no se reconstruyen desde la relación actual.
12. Antes de escrituras, construir/verificar versiones o instantáneas de las definiciones y de las fuentes utilizadas, más referencias estables a condiciones/ámbito/Fechas y evidencia. Acta y decisiones académicas conservarán la versión y fundamento aplicados; no basta referenciar filas mutables, updated_at o Auditoria. Los cambios de relación también deben poder interpretarse históricamente. No se generan aquí clases de historial o tablas ejecutadas.
13. Activo=true al alta expresa disponibilidad operativa; false retira nuevos usos ordinarios y conserva identidad, relaciones e histórico. Norma inactiva no equivale a derogada y activa no equivale a aplicable. No cascadas a Acta, participaciones o resultados y no informar deleted_at por desactivar. Consulta histórica autorizada conserva el significado anterior.
14. No operaciones UML, getters/setters, motor de reglas, extractor legal o proveedor externo por completar atributos. Carga oficial, validación normativa actual, pruebas, permisos y decisiones de aplicación mantienen sus fuentes/fases.



## 11. Alcance de verificación

Contraste documental con `cursos.xmi`, realizado el 19 de noviembre de 2026: 2 clases, 27 atributos propios y 3 asociaciones del alcance. Se comprobaron nombres y tipos de atributos, multiplicidades, descripciones, propiedades UML indicadas y valores iniciales; en las asociaciones, nombres actuales, roles, multiplicidades y descripciones. El modelo no se modificó durante esta revisión.

El estado Consolidado corresponde al diseño documentado. Este contraste no acredita tablas creadas, corrección del ERD, mecanismos históricos ejecutables ni pruebas funcionales. Las imágenes mantienen su revisión independiente. Las referencias a otros documentos identifican dependencias y no implican que todos estén incluidos en esta entrega provisional.
