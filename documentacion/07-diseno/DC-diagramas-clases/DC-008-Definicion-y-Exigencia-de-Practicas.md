# DC-008 — Definición y exigencia de prácticas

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
| Documento | DC-008 — Definición y exigencia de prácticas |
| Identificador | DC-008 |
| Versión | 1.1 |
| Estado | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Fecha de creación | 2026-09-14 |
| Última revisión | 2026-11-19 |
| Descripción | Perfil integral de definición, exigencia y composición de prácticas, con descripciones junto a cada elemento. |
| Documentos relacionados | DC-000/004/005/006/008/009/010/016/018, DOM-003/004, PRC-001, CU-019, NOM-003/004, ARQ-000 |


## 1. Propósito y alcance

Completar Practica, TituloPractica, ProgramaPractica y ContenidoPractica sobre el modelo único existente. Separa actividad reutilizable, exigencia contextual, composición interna, previsión, realización, participación y reconocimiento/cumplimiento. Las referencias Titulo/Tipo/Normativa/Fecha mantienen perfiles y paquetes.

## 2. Referencias del diseño

DOM-003 y DOM-004; PRC-001 y CU-019; DC-000, DC-004, DC-005, DC-006, DC-016 y DC-018; NOM-003 y NOM-004. Las fuentes distinguen práctica reutilizable, exigencia por titulación y composición interna.

## 3. Modelo y propiedad

| Clase | Paquete propietario |
|---|---|
| Practica | Practicas |
| TituloPractica | Practicas |
| ProgramaPractica | Practicas |
| ContenidoPractica | Practicas |

**Descripción del paquete:**

> Agrupa los clasificadores responsables de la definición, exigencia, previsión, realización y participación de prácticas y cursos gestionados mediante el mecanismo común de Practica. Mantiene diferenciadas la Practica reutilizable, su exigencia mediante TituloPractica, su composición interna, su materialización en un Acta y la participación individual.

## 4. Perfiles completos

### 4.1. Practica

**Clase — Descripción, conservar:**

> Representa la definición funcional reutilizable de una actividad formativa práctica o de un curso tratado por el dominio mediante el mecanismo común de prácticas. Expresa qué actividad puede exigirse, planificarse, realizarse o reconocerse, sin representar por sí sola su exigencia para un Titulo ni una realización concreta.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | vacío | ReadOnly, Identificación |
| codigo | string | 0..1 | vacío | ninguna |
| nombre | string | 1 | vacío | ninguna |
| descripcion | string | 0..1 | vacío | ninguna |
| horas_base | decimal | 0..1 | vacío | ninguna |
| requiere_buque | boolean | 0..1 | vacío | ninguna |
| requiere_instructor | boolean | 0..1 | vacío | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |

**Practica.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**Practica.codigo — Descripción:**

> Referencia funcional opcional de la Practica, única entre valores informados de su catálogo tras la normalización acordada. No se reutiliza para otra identidad y no se deduce de su clasificación o posición. Unique de colección UML no configura esa restricción.

**Practica.nombre — Descripción:**

> Denominación funcional de la actividad reutilizable, que puede ser una práctica o un curso gestionado mediante el mecanismo común de Practica. No es una hoja de Tipo, una exigencia de Titulo o una realización individual; no se exige nombre único global por coincidencia textual.

**Practica.descripcion — Descripción:**

> Descripción de la finalidad y alcance de la actividad reutilizable. No sustituye condiciones normativas, programa aplicable, exigencia de un Titulo o hechos de realización. La categoría seleccionada no determina por sí sola todo su contenido.

**Practica.horas_base — Descripción:**

> Duración general de referencia conocida de la actividad, expresada en horas decimales exactas y mayor que cero cuando se informe. No es duración realizada ni sustituye la duración exigida por TituloPractica o las condiciones aplicables. Ausencia significa duración no expresada aquí, no cero; un mínimo oficial no puede reducirse por copiar este dato o por una preferencia comercial.

**Practica.requiere_buque — Descripción:**

> Indicación general conocida de necesidad de Buque para esta actividad. True o false sólo se informan con fundamento suficiente; ausencia no equivale a false. No asigna el recurso, prueba su disponibilidad o habilitación ni sustituye las condiciones completas. Una condición particular no puede reducir una obligación superior aplicable; una referencia general no impide requisitos adicionales del contexto.

**Practica.requiere_instructor — Descripción:**

> Indicación general conocida de necesidad de Instructor para esta actividad. True o false sólo se informan con fundamento suficiente; ausencia no equivale a false. No asigna el recurso, prueba su disponibilidad o habilitación ni sustituye las condiciones completas. Una condición particular no puede reducir una obligación superior aplicable; una referencia general no impide requisitos adicionales del contexto.

**Practica.observaciones — Descripción:**

> Anotaciones complementarias del registro. No sustituyen condiciones, fuente, aplicación, autorización o conservación histórica exigibles ni acreditan realización o cumplimiento individual.

**Practica.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. Su desactivación retira nuevos usos ordinarios salvo actuaciones específicas autorizadas y conserva identidad, relaciones e histórico. No determina vigencia normativa, realización o satisfacción individual, no desactiva otros registros en cascada y no informa deleted_at.

**Practica.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**Practica.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Practica.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 4.2. TituloPractica

**Clase — Descripción, conservar:**

> Representa la exigencia contextual de una Practica como parte de las condiciones de obtención de un Titulo. Relaciona exactamente un Titulo con exactamente una Practica y puede conservar obligatoriedad, duración exigida, condiciones, vigencia, orden, Normativa relacionada, condiciones de reconocimiento, equivalencias, observaciones y demás información propia de la exigencia, sin representar una realización concreta.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | vacío | ReadOnly, Identificación |
| obligatoria | boolean | 0..1 | vacío | ninguna |
| horas_requeridas | decimal | 0..1 | vacío | ninguna |
| condiciones | string | 1 | vacío | ninguna |
| contexto_aplicacion | string | 1 | vacío | ninguna |
| referencia_fuente | string | 1 | vacío | ninguna |
| version_fuente | string | 0..1 | vacío | ninguna |
| condiciones_reconocimiento | string | 0..1 | vacío | ninguna |
| equivalencias | string | 0..1 | vacío | ninguna |
| requiere_buque | boolean | 0..1 | vacío | ninguna |
| requiere_instructor | boolean | 0..1 | vacío | ninguna |
| orden | int | 1 | 0 | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |
| fechas_exigencia | Fecha | 0..* | vacío | ReadOnly, Derived, Unique de colección |

**TituloPractica.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**TituloPractica.obligatoria — Descripción:**

> Indicación conocida del carácter obligatorio de esta exigencia dentro del contexto de aplicación expresado. True sólo para la obligatoriedad que corresponde en ese contexto; false no elimina condiciones oficiales o convierte la actividad en irrelevante. Ausencia no equivale a false: se utiliza cuando el carácter requiere determinación contextual o aún no está establecido, y no permite declarar válido un conjunto con obligatoriedad esencial indeterminada.

**TituloPractica.horas_requeridas — Descripción:**

> Duración exigida en este contexto, expresada en horas decimales exactas y mayor que cero cuando se informe. No representa horas realizadas ni se obtiene automáticamente de horas_base. Si la condición exige duración y falta un valor o un fundamento suficiente, no se considera determinado su cumplimiento. No redondear a la baja un mínimo ni sumar duraciones de componentes que se solapan.

**TituloPractica.condiciones — Descripción:**

> Contenido interpretable de la exigencia que relaciona Titulo y Practica, con las obligaciones y alternativas justificadas. No admite blanco, no acredita satisfacción individual ni convierte el texto en un algoritmo de validación. Las reglas automatizables deberán formalizarse y verificarse antes de usarlas para decisiones.

**TituloPractica.contexto_aplicacion — Descripción:**

> Ámbito y contexto suficientes para interpretar qué exige esta relación y a qué situaciones se aplica. Se coordina con fuentes, versión y Fechas funcionales; no basta la coincidencia de Titulo y Practica o una marca activo. Si un dato esencial de aplicación es incierto, no se declara aplicable la exigencia.

**TituloPractica.referencia_fuente — Descripción:**

> Referencia trazable suficiente al fundamento de esta exigencia y de sus condiciones. Se coordina con Normativa cuando proceda y no admite blanco. No es una URL editable duplicada ni prueba por sí sola vigencia, autoridad o aplicabilidad; no se inventa una disposición para rellenar el campo.

**TituloPractica.version_fuente — Descripción:**

> Edición, redacción o versión de las fuentes utilizada por esta exigencia cuando sea conocida o necesaria. No se deduce de updated_at y no sustituye conservar las condiciones y evidencias aplicadas a contextos históricos.

**TituloPractica.condiciones_reconocimiento — Descripción:**

> Condiciones bajo las que una realización histórica, acreditación externa u otro antecedente podría satisfacer la exigencia. Su ausencia no concede reconocimiento ni lo prohíbe automáticamente. La decisión individual y la trazabilidad a su antecedente pertenecen al mecanismo de reconocimiento responsable.

**TituloPractica.equivalencias — Descripción:**

> Referencia documental a equivalencias admitidas y sus condiciones, fuente y contexto cuando existan. No crea una igualdad universal entre prácticas, no duplica el hecho histórico original y no ejecuta reconocimiento automático. La automatización requerirá representación verificable y trazabilidad antes de producir efectos individuales.

**TituloPractica.requiere_buque — Descripción:**

> Indicación conocida de necesidad de Buque en el contexto de esta exigencia. True o false sólo se informan con fundamento suficiente; ausencia no equivale a false. No asigna el recurso, prueba su disponibilidad o habilitación ni sustituye las condiciones completas. Una condición particular no puede reducir una obligación superior aplicable; una referencia general no impide requisitos adicionales del contexto.

**TituloPractica.requiere_instructor — Descripción:**

> Indicación conocida de necesidad de Instructor en el contexto de esta exigencia. True o false sólo se informan con fundamento suficiente; ausencia no equivale a false. No asigna el recurso, prueba su disponibilidad o habilitación ni sustituye las condiciones completas. Una condición particular no puede reducir una obligación superior aplicable; una referencia general no impide requisitos adicionales del contexto.

**TituloPractica.orden — Descripción:**

> Orden de presentación de las exigencias del mismo Titulo, inicialmente 0. Admite empates con desempate estable en la presentación; no es código, secuencia obligatoria, prioridad normativa o condición de reconocimiento.

**TituloPractica.observaciones — Descripción:**

> Anotaciones complementarias del registro. No sustituyen condiciones, fuente, aplicación, autorización o conservación histórica exigibles ni acreditan realización o cumplimiento individual.

**TituloPractica.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. Su desactivación retira nuevos usos ordinarios salvo actuaciones específicas autorizadas y conserva identidad, relaciones e histórico. No determina vigencia normativa, realización o satisfacción individual, no desactiva otros registros en cascada y no informa deleted_at.

**TituloPractica.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**TituloPractica.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**TituloPractica.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**TituloPractica.fechas_exigencia — Descripción:**

> Colección derivada de las Fechas funcionales cuyo elemento asociado es esta TituloPractica. Grupo inicial 222906 — Fechas de exigencia de práctica; valores 2229060001 Inicio de aplicación de la exigencia y 2229060002 Fin de aplicación de la exigencia. Cada hecho conserva fuente, precisión y contexto o versión suficientes. No impone una Fecha de cada Tipo, no empareja versiones distintas y no sustituye fechas de realización o timestamps.

### 4.3. ProgramaPractica

**Clase — Descripción, conservar:**

> Representa la definición estructurada de la composición interna de una Practica cuando dicha granularidad sea necesaria para planificar, realizar, demostrar, evaluar, certificar o conservar su histórico. Cada ProgramaPractica pertenece a una única Practica y no representa por sí mismo una realización efectiva.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | vacío | ReadOnly, Identificación |
| codigo | string | 0..1 | vacío | ninguna |
| nombre | string | 1 | vacío | ninguna |
| finalidad | string | 1 | vacío | ninguna |
| contexto_aplicacion | string | 1 | vacío | ninguna |
| procedencia | string | 1 | vacío | ninguna |
| version_fuente | string | 0..1 | vacío | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |
| fechas_definicion | Fecha | 0..* | vacío | ReadOnly, Derived, Unique de colección |

**ProgramaPractica.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**ProgramaPractica.codigo — Descripción:**

> Referencia funcional opcional del registro. Cuando se informe debe ser única dentro de su Practica para ProgramaPractica o de su ProgramaPractica para ContenidoPractica, tras la normalización acordada; no se reutiliza para otra identidad. No es ruta, nivel jerárquico o nombre único global y Unique de colección UML no configura una UK SQL.

**ProgramaPractica.nombre — Descripción:**

> Denominación del programa o nodo docente que permite reconocerlo dentro de su contexto. No se exige unicidad global del nombre, no acredita oficialidad y no convierte el elemento en una actividad impartida o unidad de Examen.

**ProgramaPractica.finalidad — Descripción:**

> Finalidad de estructurar la composición interna de la Practica con identidad y trazabilidad suficientes para planificar, demostrar, evaluar, certificar o conservar su histórico cuando sea necesario. No obliga a crear un nodo por cada punto descriptivo de una norma o manual y no acredita realización.

**ProgramaPractica.contexto_aplicacion — Descripción:**

> Contexto suficiente para interpretar alcance, fuentes y aplicación de la composición interna de la Practica, incluidas decisiones organizativas justificadas cuando procedan. No es una realización, permiso o algoritmo por texto libre. Si falta información esencial no se usa como programa aplicable ni se altera una obligación oficial.

**ProgramaPractica.procedencia — Descripción:**

> Descripción trazable de las fuentes y del fundamento de la organización docente del programa, distinguiendo lo respaldado por autoridad y las decisiones de organización o preparación adicional. Se coordina con Normativa cuando sea necesaria; no se fabrica una disposición para justificar decisiones de Empresa ni se presume fuente suficiente por rellenar el campo.

**ProgramaPractica.version_fuente — Descripción:**

> Referencia de la edición o versión de las fuentes utilizada por esta definición cuando sea conocida o exigible. No es un contador de updated_at ni sustituye referencias estables y conservación de las versiones de programa y contenidos que fundamentaron hechos anteriores.

**ProgramaPractica.observaciones — Descripción:**

> Anotaciones complementarias del registro. No sustituyen condiciones, fuente, aplicación, autorización o conservación histórica exigibles ni acreditan realización o cumplimiento individual.

**ProgramaPractica.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. Su desactivación retira nuevos usos ordinarios salvo actuaciones específicas autorizadas y conserva identidad, relaciones e histórico. No determina vigencia normativa, realización o satisfacción individual, no desactiva otros registros en cascada y no informa deleted_at.

**ProgramaPractica.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**ProgramaPractica.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**ProgramaPractica.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**ProgramaPractica.fechas_definicion — Descripción:**

> Colección derivada de las Fechas funcionales cuyo elemento asociado es este ProgramaPractica. Grupo inicial 222907 — Fechas de definición del programa de práctica; valores 2229070001 Inicio de aplicación de la definición y 2229070002 Fin de aplicación de la definición. Contexto, versión y precisión permiten interpretar cada hecho. No impone ambas fechas ni elige automáticamente la última; no contiene horarios de ActaPractica o sustituye timestamps.

### 4.4. ContenidoPractica

**Clase — Descripción, conservar:**

> Representa un nodo estructurado de ProgramaPractica que puede corresponder a un bloque, ámbito, contenido, objetivo, ejercicio, actuación u otra unidad interna que necesite identidad funcional. Puede organizarse jerárquicamente con profundidad variable y no debe identificarse automáticamente con ContenidoTeorico.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML |
|---|---|---|---|---|
| id | long | 1 | vacío | ReadOnly, Identificación |
| codigo | string | 0..1 | vacío | ninguna |
| nombre | string | 1 | vacío | ninguna |
| descripcion | string | 0..1 | vacío | ninguna |
| orden | int | 1 | 0 | ninguna |
| referencia_fuente | string | 0..1 | vacío | ninguna |
| observaciones | string | 0..1 | vacío | ninguna |
| activo | boolean | 1 | true | ninguna |
| created_at | datetime | 1 | vacío | ReadOnly |
| updated_at | datetime | 1 | vacío | ninguna |
| deleted_at | datetime | 0..1 | vacío | ninguna |

**ContenidoPractica.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**ContenidoPractica.codigo — Descripción:**

> Referencia funcional opcional del registro. Cuando se informe debe ser única dentro de su Practica para ProgramaPractica o de su ProgramaPractica para ContenidoPractica, tras la normalización acordada; no se reutiliza para otra identidad. No es ruta, nivel jerárquico o nombre único global y Unique de colección UML no configura una UK SQL.

**ContenidoPractica.nombre — Descripción:**

> Denominación del programa o nodo docente que permite reconocerlo dentro de su contexto. No se exige unicidad global del nombre, no acredita oficialidad y no convierte el elemento en una actividad impartida o unidad de Examen.

**ContenidoPractica.descripcion — Descripción:**

> Descripción del contenido o de la función organizativa del nodo con el detalle necesario según su finalidad. Su ausencia sólo es admisible si nombre, clasificación, fuente y contexto restantes permiten interpretarlo suficientemente; el texto no altera obligaciones oficiales ni acredita impartición.

**ContenidoPractica.orden — Descripción:**

> Orden de presentación entre nodos hermanos del mismo ProgramaPractica, incluidos sus nodos raíz. Inicialmente 0; admite empates con desempate estable en la presentación. No es código, nivel jerárquico, precedencia obligatoria ni duración.

**ContenidoPractica.referencia_fuente — Descripción:**

> Referencia específica al apartado, documento, edición o decisión que fundamenta el nodo cuando sea necesaria para distinguir su procedencia. Puede precisar las fuentes del programa sin crear una disposición ficticia o URL duplicada. Oficial requiere respaldo suficiente; la ausencia no se interpreta automáticamente como contenido adicional.

**ContenidoPractica.observaciones — Descripción:**

> Anotaciones complementarias del registro. No sustituyen condiciones, fuente, aplicación, autorización o conservación histórica exigibles ni acreditan realización o cumplimiento individual.

**ContenidoPractica.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. Su desactivación retira nuevos usos ordinarios salvo actuaciones específicas autorizadas y conserva identidad, relaciones e histórico. No determina vigencia normativa, realización o satisfacción individual, no desactiva otros registros en cascada y no informa deleted_at.

**ContenidoPractica.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**ContenidoPractica.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**ContenidoPractica.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 5. Asociaciones y descripciones

### 5.1. TituloPractica–Titulo: titulo

**Nombre de asociación:** `tituloExigencia`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Titulo | titulo | 1 |
| TituloPractica | exigencias_practicas | 0..* |

**Descripción:**

> Relaciona un Titulo con las exigencias de Practica que forman parte de sus condiciones de obtención. Cada TituloPractica corresponde exactamente a un Titulo y un Titulo puede disponer de cero o múltiples exigencias de práctica.

### 5.2. TituloPractica–Practica: practica

**Nombre de asociación:** `practicaExigida`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Practica | practica | 1 |
| TituloPractica | exigencias_por_titulo | 0..* |

**Descripción:**

> Relaciona una Practica con las exigencias mediante las que puede formar parte de las condiciones de distintos Títulos. Cada TituloPractica corresponde exactamente a una Practica y una Practica puede no estar exigida o estarlo mediante múltiples TituloPractica.

### 5.3. ProgramaPractica–Practica: practica

**Nombre de asociación:** `programasPractica`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Practica | practica | 1 |
| ProgramaPractica | programas_practica | 0..* |

**Descripción:**

> Relaciona cada ProgramaPractica con la Practica cuya composición interna define. Cada ProgramaPractica pertenece exactamente a una Practica y una Practica puede disponer de cero o múltiples programas en contextos o vigencias diferentes.

### 5.4. ContenidoPractica–ProgramaPractica: programa

**Nombre de asociación:** `contenidosPrograma`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| ProgramaPractica | programa | 1 |
| ContenidoPractica | contenidos | 0..* |

**Descripción:**

> Relaciona cada ContenidoPractica con el ProgramaPractica cuya estructura interna integra. Cada ContenidoPractica pertenece exactamente a un ProgramaPractica y un programa puede contener cero o múltiples contenidos estructurados.

### 5.5. ContenidoPractica–ContenidoPractica: padre

**Nombre de asociación:** `jerarquiaContenidos`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| ContenidoPractica | padre | 0..1 |
| ContenidoPractica | hijos | 0..* |

**Descripción:**

> Organiza ContenidoPractica en una jerarquía flexible con cero o un padre y cero o múltiples hijos, todos del mismo ProgramaPractica. Se impiden autopadre y ciclos directos o indirectos. No impone profundidad, clases por nivel o herencia de oficialidad. Cambiar el padre no cambia silenciosamente la identidad, programa o interpretación histórica del nodo.

### 5.6. Practica–Tipo: tipo_practica

**Nombre de asociación:** `tipoPractica`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | tipo_practica | 1 |
| Practica | practicas_por_tipo | 0..* |

**Descripción:**

> Clasifica la naturaleza funcional de Practica mediante exactamente un Tipo. Grupo inicial 211300 — Tipos disponibles de práctica; valores 2113000001 radio, 2113000002 motor, 2113000003 vela, 2113000004 navegacion, 2113000005 seguridad, 2113000006 maniobra y 2113000007 carta. La clasificación no sustituye la actividad con identidad propia, determina todas sus condiciones o acredita realización. El catálogo puede ampliarse conforme al uso y Configuracion, sin crear una clase por cada valor.

### 5.7. TituloPractica–Tipo: modalidad

**Nombre de asociación:** `modalidad`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | modalidad | 0..1 |
| TituloPractica | exigencias_por_modalidad | 0..* |

**Descripción:**

> Clasifica opcionalmente la modalidad contextual de la exigencia. Grupo inicial 211310 — Modalidades disponibles de práctica; valores 2113100001 presencial, 2113100002 semipresencial, 2113100003 intensiva, 2113100004 ordinaria, 2113100005 complementaria y 2113100006 recuperacion. Son alternativas históricas de dimensiones distintas: sólo se selecciona la opción pertinente y permitida por el contexto; no se deducen compatibilidad o combinaciones por la etiqueta ni se reducen obligaciones oficiales. Ausencia no elige una modalidad por defecto.

### 5.8. TituloPractica–Normativa: normativas_referenciadas

**Nombre de asociación:** `normativasExigencia`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Normativa | normativas_referenciadas | 0..* |
| TituloPractica | exigencias_practicas_referenciadas | 0..* |

**Descripción:**

> Relaciona TituloPractica con las disposiciones necesarias para interpretar sus fuentes y aplicación. Ambas partes pueden referenciar cero o múltiples registros; la relación no acredita vigencia o aplicabilidad, no copia automáticamente las fuentes de Titulo y no oculta datos propios de combinación. Se conserva el fundamento y versión utilizados por cada contexto; no se fabrica una disposición para toda decisión organizativa.

### 5.9. ProgramaPractica–Normativa: normativas_referenciadas

**Nombre de asociación:** `normativasPrograma`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Normativa | normativas_referenciadas | 0..* |
| ProgramaPractica | programas_practica_referenciados | 0..* |

**Descripción:**

> Relaciona ProgramaPractica con las disposiciones necesarias para interpretar sus fuentes y aplicación. Ambas partes pueden referenciar cero o múltiples registros; la relación no acredita vigencia o aplicabilidad, no copia automáticamente las fuentes de Titulo y no oculta datos propios de combinación. Se conserva el fundamento y versión utilizados por cada contexto; no se fabrica una disposición para toda decisión organizativa.

### 5.10. ContenidoPractica–Tipo: funcion_nodo

**Nombre de asociación:** `funcionNodo`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | funcion_nodo | 0..1 |
| ContenidoPractica | contenidos_practica_por_funcion | 0..* |

**Descripción:**

> Clasifica opcionalmente la función de ContenidoPractica. Grupo inicial 211620 — Función del nodo de contenido de práctica; valores 2116200001 Bloque, 2116200002 Ámbito, 2116200003 Contenido, 2116200004 Objetivo, 2116200005 Ejercicio, 2116200006 Actuación y 2116200007 Otra función. Las etiquetas no fijan profundidad, identidad por nivel o correspondencia con ContenidoTeorico. Crear un nodo exige una necesidad funcional de identidad y trazabilidad, no sólo un punto descriptivo.

### 5.11. ContenidoPractica–Tipo: naturaleza_contenido

**Nombre de asociación:** `naturalezaContenido`. **Propietario:** Practicas. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | naturaleza_contenido | 1 |
| ContenidoPractica | contenidos_practica_por_naturaleza | 0..* |

**Descripción:**

> Distingue la naturaleza de ContenidoPractica mediante exactamente un Tipo. Grupo inicial 211630 — Naturaleza del contenido de práctica; valores 2116300001 Contenido oficial, 2116300002 Organización de la actividad, 2116300003 Preparación adicional y 2116300004 Agrupación mixta. Oficial requiere fuente suficiente; Agrupación mixta sólo agrupa componentes diferenciados y no encubre contenido indivisible incierto. No hereda oficialidad por el padre ni convierte componentes teóricos de la Practica en formación teórica general del Titulo.

## 6. Contratos de integridad y evolución

1. Practica es actividad reutilizable y sucede al concepto histórico PracticaTipo, sin crear otra clase o confundirlo con Tipo. TituloPractica es clase ordinaria con datos propios, no N:M simple. Cada exigencia tiene un Titulo y una Practica; ni definición ni exigencia acreditan realización, participación, Resultado o reconocimiento.
2. La pertenencia de cada programa a una Practica y de cada contenido a un programa es exacta. Padre e hijos del mismo programa; prohibidos autopadre y ciclos. Profundidad variable y ninguna clase por nivel. Nodo sólo si necesita identidad/trazabilidad funcional; un componente teórico propio de la práctica no se transforma en ContenidoTeorico.
3. Clasificación por Tipo separada de identidad. Naturaleza general de Practica usa 211300; modalidad contextual de TituloPractica usa 211310. No códigos obsoletos 213000/213100 o nivel fijo 5. Las opciones históricas de modalidad mezclan dimensiones; seleccionar sólo lo pertinente, no usar una etiqueta como definición exhaustiva de todas las condiciones o inferir combinaciones.
4. Codigo es opcional y único entre valores informados en catálogo Practica, dentro de Practica para programa y dentro de programa para contenido, tras normalización. No nombres únicos globales o ruta jerárquica. No trasladar automáticamente la UK histórica Titulo+Practica: pueden existir contextos/ediciones diferentes. Impedir duplicidad efectiva del mismo alcance tras valorar identidad, condiciones, fuente y periodo; no una regla SQL universal que elimine variantes históricas.
5. Horas_base y horas_requeridas usan decimal existente, horas exactas positivas cuando estén informadas; ausente no es cero. Duración base no impone mínimo ni satisface la duración exigida. No copiar, sumar solapamientos o redondear a la baja; si la fuente precisa horas por componentes, simultaneidad u otras condiciones, conservarlas de forma verificable antes de automatizar cumplimiento. Precisión/escala físicas se cerrarán antes de generar; no codificar minutos como fracción decimal de hora sin conversión explícita.
6. Obligatoriedad y necesidad de recursos se adaptan del histórico como booleanos opcionales sin valor inicial. Ausente no es false y puede exigir determinación contextual. False no autoriza reducir una obligación superior aplicable; las condiciones particulares pueden añadir exigencias. Antes de declarar válida/aplicable una definición deben conocerse los datos esenciales. No se asigna Buque/Instructor o acredita habilitación con estas marcas.
7. Condiciones, contexto_aplicacion y referencia_fuente de TituloPractica son obligatorios y no admiten blanco. Textos documentan fundamento y límites, no constituyen por sí solos reglas ejecutables. Version_fuente identifica edición/redacción, no contador de cambio técnico. Normativa N:M potencial no prueba aplicabilidad y no copia las fuentes de Titulo. Datos propios de una combinación exigirían revisar su concepto, no ocultarlos en Documentation de Association.
8. Condiciones_reconocimiento y equivalencias son referencias documentales, no decisiones individuales o permisos automáticos. Ausencia no concede ni prohíbe reconocimiento por sí sola. Satisfacción puede apoyarse en realización actual/histórica, acreditación externa o antecedente admitido; conservar referencia al hecho original sin duplicarlo. Ese detalle pertenece al bloque responsable DC-004 y realizaciones posteriores.
9. Fechas_exigencia y fechas_definicion son colecciones derivadas de Fecha con un único elemento asociado, no columnas duplicadas o relaciones físicas adicionales. Grupos 222906 y 222907 diferenciados. Admitir varios hechos del mismo Tipo con contexto/versión; no emparejar versiones distintas, elegir ciegamente la última o tratar fechas ausentes como vigencia probada.
10. ProgramaPractica mantiene finalidad, procedencia, aplicación y versión de fuente suficientes. Organización adicional no altera obligaciones oficiales. La naturaleza de cada contenido se identifica con fuente suficiente; agrupación mixta sólo organiza componentes distinguidos, no oculta incertidumbre. Sin herencia automática de naturaleza y sin crear un nodo por cada frase de un manual. La fuente exacta del nodo puede precisarse por referencia_fuente.
11. Activo=true al alta; false retira nuevos usos ordinarios conservando histórico. No cascadas desde Titulo, Practica, Tipo, programa o Normativa. Un hijo disponible bajo padre inactivo exige interpretación explícita para nuevos usos; no promoción automática a raíz. Deleted_at distinto de desactivar y sin facultad de eliminación por existir el atributo. Orden=0 inicialmente, admite empates y no define secuencia obligatoria.
12. Antes de escrituras se construirá/verificará conservación recuperable de versiones o instantáneas de definiciones, exigencias, programas, nodos, relaciones, fuentes y jerarquías usadas por Actas/decisiones, con referencias estables a su contexto. No basta updated_at o Auditoria, ni se recalcula el histórico con filas actuales. Cambiar condiciones exige fundamento de autoridad cuando corresponda y no altera automáticamente hechos anteriores.
13. El precio histórico de TituloPractica se separa del requisito académico; el contexto comercial responsable se detallará en su fase. No precio, recurso o método CRUD por copiar toda ficha antigua. Los métodos históricos se conservan como intenciones de validación en el estudio, sin operaciones UML ejecutables añadidas. Ningún atributo concede autorización; CU-019/PRC-001 gobiernan definición/revisión de exigencias bajo autorización, coherencia y confirmación.
14. Tipo SQL, longitudes, índices, UK/contextos temporales, precisión, versiones y reglas verificables se concretan antes de implementar/generar datos. Escenarios de duración desconocida, modalidad incompatible, ciclos, cambio de fuente o conservación parcial son criterios futuros de verificación. No se certifican datos legales, carga inicial, integración, prueba de cumplimiento o realización con este diagrama.


## 7. Alcance de verificación

Contraste documental con `cursos.xmi`, realizado el 19 de noviembre de 2026: 4 clases, 54 atributos propios y 11 asociaciones del alcance. Se comprobaron nombres y tipos de atributos, multiplicidades, descripciones, propiedades UML indicadas y valores iniciales; en las asociaciones, nombres actuales, roles, multiplicidades y descripciones. El modelo no se modificó durante esta revisión.

El estado Consolidado corresponde al diseño documentado. Este contraste no acredita tablas creadas, corrección del ERD, mecanismos históricos ejecutables ni pruebas funcionales. Las imágenes mantienen su revisión independiente. Las referencias a otros documentos identifican dependencias y no implican que todos estén incluidos en esta entrega provisional.
