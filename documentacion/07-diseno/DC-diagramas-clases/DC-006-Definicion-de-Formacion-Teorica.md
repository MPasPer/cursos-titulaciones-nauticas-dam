# DC-006 — Definición de formación teórica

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
| Documento | DC-006 — Definición de formación teórica |
| Identificador | DC-006 |
| Versión | 1.1 |
| Estado | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Fecha de creación | 2026-09-14 |
| Última revisión | 2026-11-19 |
| Descripción | Perfil integral de ProgramaTeorico y ContenidoTeorico, con fuente, contexto, jerarquía, clasificación y conservación histórica. |
| Documentos relacionados | DC-000/005/006/007/016/018/031, DOM-003/004, CU-079, DA-078, NOM-003/004, ARQ-000 |


## 1. Propósito y alcance

Detallar la definición de formación teórica de un Titulo y sus nodos docentes, separada de la realización, participación, examen y obtención individual. Dos clases propias completas: ProgramaTeorico y ContenidoTeorico. Reutilizar Titulo, Tipo, Normativa, Empresa y Fecha; ninguna de esas clases se recrea o modifica por este bloque. La definición admite una organización flexible sin curso obligatorio por existir un temario.

## 2. Referencias del diseño

DOM-003 y DOM-004; CU-079 y DA-078; RF-FOR-005 y reglas de formación; DC-000, DC-005; NOM-003 y NOM-004. La definición de formación se mantiene separada de la realización docente y de la evaluación.

## 3. Modelo y propiedad

| Clase | Paquete propietario |
|---|---|
| ProgramaTeorico | FormacionTeorica |
| ContenidoTeorico | FormacionTeorica |

**Descripción del paquete:**

> Agrupa los clasificadores responsables de la definición, previsión, realización y participación de la formación teórica. Mantiene diferenciadas la definición académica mediante ProgramaTeorico y ContenidoTeorico, la previsión reutilizable, la realización docente concreta y la participación individual.

## 4. Perfiles completos

### 4.1. ProgramaTeorico

**Clase — Descripción:**

> Representa la definición académica estructurada de la formación teórica de exactamente un Titulo en un contexto determinado. Conserva finalidad, procedencia y aplicación suficientes y permite distinguir contenido oficial, organización docente y preparación adicional. Puede referenciar una Empresa organizadora y disposiciones cuando proceda, sin que definirlo acredite impartición, asistencia o cumplimiento. Su evolución debe conservar la interpretación de programas y contenidos utilizados por hechos anteriores.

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

**ProgramaTeorico.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**ProgramaTeorico.codigo — Descripción:**

> Referencia funcional opcional dentro de su ámbito. Cuando se informe debe distinguir el registro tras la normalización acordada y no se reutiliza para otra identidad. En ProgramaTeorico el ámbito es su Titulo; en ContenidoTeorico es su ProgramaTeorico, no sólo el padre. No se deriva de la posición del nodo y Unique de colección UML no configura esta restricción.

**ProgramaTeorico.nombre — Descripción:**

> Denominación del programa o nodo docente que permite reconocerlo dentro de su contexto. No se exige unicidad global del nombre, no acredita oficialidad y no convierte el elemento en una actividad impartida o unidad de Examen.

**ProgramaTeorico.finalidad — Descripción:**

> Finalidad académica u organizativa del programa para el Titulo al que pertenece. Distingue qué se pretende organizar de las condiciones oficiales de obtención; definir el programa no impone asistencia ni acredita impartición o cumplimiento individual.

**ProgramaTeorico.contexto_aplicacion — Descripción:**

> Contexto suficiente para interpretar el alcance del programa, sus destinatarios y condiciones de utilización cuando procedan. Se coordina con la Empresa organizadora si existe, fuentes y Fechas funcionales; no es un algoritmo de aplicabilidad ni una autorización por texto libre. Si falta información esencial no se utiliza como programa aplicable.

**ProgramaTeorico.procedencia — Descripción:**

> Descripción trazable de las fuentes y del fundamento de la organización docente del programa, distinguiendo lo respaldado por autoridad y las decisiones de organización o preparación adicional. Se coordina con Normativa cuando sea necesaria; no se fabrica una disposición para justificar decisiones de Empresa ni se presume fuente suficiente por rellenar el campo.

**ProgramaTeorico.version_fuente — Descripción:**

> Referencia de la edición o versión de las fuentes utilizada por esta definición cuando sea conocida o exigible. No es un contador de updated_at ni sustituye referencias estables y conservación de las versiones de programa y contenidos que fundamentaron hechos anteriores.

**ProgramaTeorico.observaciones — Descripción:**

> Anotaciones complementarias del registro. No sustituyen la fuente, finalidad, contexto de aplicación, naturaleza del contenido, autorización o conservación histórica exigibles.

**ProgramaTeorico.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. Al desactivarlo se conserva su identidad y contexto histórico y se retira de nuevos usos ordinarios salvo actuaciones específicas autorizadas. No acredita vigencia o aplicabilidad, no desactiva otros registros en cascada y no informa deleted_at.

**ProgramaTeorico.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**ProgramaTeorico.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**ProgramaTeorico.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**ProgramaTeorico.fechas_definicion — Descripción:**

> Colección derivada de las Fechas funcionales cuyo elemento asociado es este ProgramaTeorico. Grupo inicial 222905 — Fechas de definición del programa teórico; valores 2229050001 Inicio de aplicación de la definición y 2229050002 Fin de aplicación de la definición. Cada hecho conserva fuente, precisión y contexto o versión necesarios. No impone ambas fechas, no elige automáticamente la última y no sustituye horarios de actividades, timestamps o conservación de versiones.

### 4.2. ContenidoTeorico

**Clase — Descripción:**

> Representa un nodo con identidad propia dentro de exactamente un ProgramaTeorico. Puede organizarse con cero o un padre del mismo programa y múltiples hijos, sin ciclos ni profundidad fija. Su función y naturaleza se clasifican por separado, distinguiendo contenido oficial, organización docente, preparación adicional y agrupación mixta cuando corresponda. No se identifica automáticamente con módulos o materias de Examen ni acredita realización docente.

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

**ContenidoTeorico.id — Descripción:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**ContenidoTeorico.codigo — Descripción:**

> Referencia funcional opcional dentro de su ámbito. Cuando se informe debe distinguir el registro tras la normalización acordada y no se reutiliza para otra identidad. En ProgramaTeorico el ámbito es su Titulo; en ContenidoTeorico es su ProgramaTeorico, no sólo el padre. No se deriva de la posición del nodo y Unique de colección UML no configura esta restricción.

**ContenidoTeorico.nombre — Descripción:**

> Denominación del programa o nodo docente que permite reconocerlo dentro de su contexto. No se exige unicidad global del nombre, no acredita oficialidad y no convierte el elemento en una actividad impartida o unidad de Examen.

**ContenidoTeorico.descripcion — Descripción:**

> Descripción del contenido o de la función organizativa del nodo con el detalle necesario según su finalidad. Su ausencia sólo es admisible si nombre, clasificación, fuente y contexto restantes permiten interpretarlo suficientemente; el texto no altera obligaciones oficiales ni acredita impartición.

**ContenidoTeorico.orden — Descripción:**

> Orden de presentación entre nodos hermanos del mismo ProgramaTeorico, incluidos sus nodos raíz. Inicialmente 0; admite empates con desempate estable en la presentación. No es código, nivel jerárquico, precedencia obligatoria ni duración.

**ContenidoTeorico.referencia_fuente — Descripción:**

> Referencia específica al apartado, documento, edición o decisión que fundamenta el nodo cuando sea necesaria para distinguir su procedencia. Puede precisar las fuentes del programa sin crear una Normativa ficticia o URL duplicada. La selección Oficial exige respaldo identificable suficiente; la ausencia no se interpreta automáticamente como contenido adicional.

**ContenidoTeorico.observaciones — Descripción:**

> Anotaciones complementarias del registro. No sustituyen la fuente, finalidad, contexto de aplicación, naturaleza del contenido, autorización o conservación histórica exigibles.

**ContenidoTeorico.activo — Descripción:**

> Disponibilidad operativa del registro, inicialmente true. Al desactivarlo se conserva su identidad y contexto histórico y se retira de nuevos usos ordinarios salvo actuaciones específicas autorizadas. No acredita vigencia o aplicabilidad, no desactiva otros registros en cascada y no informa deleted_at.

**ContenidoTeorico.created_at — Descripción:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**ContenidoTeorico.updated_at — Descripción:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**ContenidoTeorico.deleted_at — Descripción:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 5. Asociaciones y descripciones

### 5.1. ProgramaTeorico–Titulo: titulo

**Nombre de asociación:** `tituloPrograma`. **Propietario:** FormacionTeorica. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Titulo | titulo | 1 |
| ProgramaTeorico | programas_teoricos | 0..* |

**Descripción:**

> Relaciona cada ProgramaTeorico con el Titulo al que pertenece su definición académica. Cada ProgramaTeorico corresponde exactamente a un Titulo y un Titulo puede disponer de cero o múltiples programas teóricos a lo largo del tiempo o en contextos diferentes.

### 5.2. ContenidoTeorico–ProgramaTeorico: programa

**Nombre de asociación:** `contenidosPrograma`. **Propietario:** FormacionTeorica. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| ProgramaTeorico | programa | 1 |
| ContenidoTeorico | contenidos | 0..* |

**Descripción:**

> Relaciona cada ContenidoTeorico con el ProgramaTeorico cuya estructura interna integra. Cada ContenidoTeorico pertenece exactamente a un ProgramaTeorico y un ProgramaTeorico puede contener cero o múltiples contenidos estructurados.

### 5.3. ContenidoTeorico–ContenidoTeorico: padre

**Nombre de asociación:** `jerarquiaContenidos`. **Propietario:** FormacionTeorica. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| ContenidoTeorico | padre | 0..1 |
| ContenidoTeorico | hijos | 0..* |

**Descripción:**

> Organiza ContenidoTeorico en una jerarquía de profundidad variable. Cada nodo puede tener cero o un padre y cero o múltiples hijos; padre e hijos deben pertenecer al mismo ProgramaTeorico. Se impiden autorreferencia y ciclos directos o indirectos. No se crean clases por nivel, no se hereda oficialidad por posición y cambiar de padre no cambia automáticamente la identidad o el programa del nodo.

### 5.4. ProgramaTeorico–Normativa: normativas_referenciadas

**Nombre de asociación:** `normativasPrograma`. **Propietario:** FormacionTeorica. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Normativa | normativas_referenciadas | 0..* |
| ProgramaTeorico | programas_referenciados | 0..* |

**Descripción:**

> Relaciona un ProgramaTeorico con las disposiciones necesarias para interpretar sus fuentes y aplicación. Ambas partes pueden relacionarse con cero o múltiples registros. No toda decisión organizativa requiere una disposición ni la relación acredita vigencia o aplicabilidad. No copia automáticamente las Normativas relacionadas con Titulo ni guarda datos propios de combinación; la fuente y versión utilizadas deben conservarse con el contexto responsable.

### 5.5. ProgramaTeorico–Empresa: empresa_organizadora

**Nombre de asociación:** `empresaOrganizadora`. **Propietario:** FormacionTeorica. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Empresa | empresa_organizadora | 0..1 |
| ProgramaTeorico | programas_organizados | 0..* |

**Descripción:**

> Identifica opcionalmente la Empresa cuya organización docente o preparación adicional contextualiza el ProgramaTeorico. Una Empresa puede organizar cero o múltiples programas; un programa puede no tener Empresa propia cuando represente una definición general. Cuando el programa incorpore decisiones docentes específicas de Empresa deberá identificarla y conservar el alcance correspondiente. La relación no concede autoridad para modificar obligaciones oficiales ni hace de todo programa una oferta comercial.

### 5.6. ContenidoTeorico–Tipo: funcion_nodo

**Nombre de asociación:** `funcionNodo`. **Propietario:** FormacionTeorica. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | funcion_nodo | 0..1 |
| ContenidoTeorico | contenidos_por_funcion | 0..* |

**Descripción:**

> Clasifica opcionalmente la función estructural de ContenidoTeorico. Grupo inicial 211600 — Función del nodo de contenido teórico; valores 2116000001 Bloque, 2116000002 Unidad, 2116000003 Tema, 2116000004 Apartado y 2116000005 Otra función. Las etiquetas no fijan profundidad, relaciones permitidas entre niveles o obligatoriedad y no convierten el nodo en una unidad de Examen. Un Tipo puede clasificar cero o múltiples nodos.

### 5.7. ContenidoTeorico–Tipo: naturaleza_contenido

**Nombre de asociación:** `naturalezaContenido`. **Propietario:** FormacionTeorica. Asociación simple, sin agregación ni composición.

| Extremo que apunta a | Rol | Multiplicidad |
|---|---|---|
| Tipo | naturaleza_contenido | 1 |
| ContenidoTeorico | contenidos_por_naturaleza | 0..* |

**Descripción:**

> Distingue la naturaleza de ContenidoTeorico mediante exactamente un Tipo. Grupo inicial 211610 — Naturaleza del contenido teórico; valores 2116100001 Contenido oficial, 2116100002 Organización docente, 2116100003 Preparación adicional y 2116100004 Agrupación mixta. Oficial requiere fuente suficiente y no nace de la etiqueta; Agrupación mixta sólo agrupa nodos diferenciados y no encubre contenido indivisible de naturaleza incierta. No se hereda la naturaleza por el padre y las decisiones de Empresa no alteran obligaciones oficiales. Un Tipo puede clasificar cero o múltiples nodos.

## 6. Contratos de integridad y evolución

1. Cada programa corresponde a un Titulo y cada contenido a un único programa. No duplicar las relaciones con FK escalares en esta vista. Las siete asociaciones de este alcance pertenecen a FormacionTeorica.
2. La jerarquía conserva padre 0..1 e hijos 0..*, ambos en el mismo programa. Prohibidos autopadre y ciclos indirectos. Mover un nodo exige validar todo el subárbol, fuentes e histórico; no cambia silenciosamente su programa ni sus usos docentes. No profundidad fija, herencia automática de naturaleza o unicidad por nombre.
3. Codigo es opcional; cuando se informe, único en el ámbito de Titulo para programa y de ProgramaTeorico para contenido, tras normalización. No UK global o por padre; el código no es ruta jerárquica. Orden=0 inicialmente, entre hermanos y raíces; admite empates, no implica duración o secuencia obligatoria.
4. La naturaleza del contenido se identifica explícitamente. Oficial exige fuente trazable; organización docente y preparación adicional no son exigencias oficiales. Agrupación mixta sólo para nodos organizadores cuyos componentes se distinguen, nunca para ocultar incertidumbre. Un programa puede mezclar naturalezas mediante nodos diferenciados sin herencia implícita. Si la naturaleza esencial no puede determinarse, no se valida el programa para su uso.
5. Empresa organizadora opcional para definiciones generales, exigible cuando haya organización/preparación específica de Empresa; identificar una sola Empresa de contexto no prohíbe reutilización por actuaciones autorizadas de otras empresas. Otro contexto propio requiere su definición trazable, no cambiar silenciosamente el existente o crear un programa por Acta. No Configuracion comercial que reduzca obligaciones oficiales.
6. Finalidad, procedencia y contexto_aplicacion son obligatorios y no admiten blanco. La fuente requerida depende de la naturaleza. Normativa N:M es referencia potencial simple y no acredita aplicabilidad o copia las referencias de Titulo. Si un vínculo necesita datos propios, revisar el concepto antes de añadir intermediarios. No se crea norma ficticia para toda organización docente.
7. Referencia_fuente de un nodo precisa el apartado o decisión cuando sea necesario; fuente/versión/contexto del programa pueden ser suficientes si lo identifican inequívocamente. Version_fuente no es la versión técnica del registro. No URL escalar universal: las localizaciones se gestionan mediante Enlace en su fase responsable. No declaración de que estas referencias textuales ejecutan un motor jurídico.
8. Fechas_definicion es una consulta derivada de Fecha polimórfica, con grupo 222905. Sin asociación física o columnas de inicio/fin duplicadas. Pueden coexistir Fechas del mismo Tipo con distinto contexto; no emparejar versiones distintas ni elegir automáticamente la última. Fecha ausente/imprecisa no acredita aplicabilidad. No horarios de ActividadTeorica en este perfil.
9. La evolución conserva identidad y contexto anterior según CU-079. Antes de escrituras se deberán construir/verificar versiones o instantáneas recuperables de programa, nodos, relaciones, fuentes, orden y jerarquía utilizados por hechos docentes, con referencias estables desde esos hechos. No basta apuntar a filas mutables, updated_at o Auditoria; no se implementa ese mecanismo al dibujar atributos ni se impone una técnica física concreta aquí.
10. Activo=true al alta en ambas clases; false retira nuevos usos ordinarios y conserva histórico. No cascadas desde Titulo, programa, Empresa, Tipo o Normativa; un hijo activo bajo padre inactivo exige presentación/contexto explícitos antes de nuevos usos y no se promociona a raíz automáticamente. Deleted_at distinto de desactivar; sólo actuación autorizada conforme a NOM-003.
11. ProgramaTeorico/ContenidoTeorico no acreditan impartición, horas, asistencia, evaluación, reconocimiento o cumplimiento individual. No equivalencia automática con módulos/materias de Examen. No duración, precio, flags requiere_examen/practicas o métodos CRUD universales importados de otros conceptos. La duración o materiales que un contexto necesite se detallarán con su fuente y nivel responsable antes de implementarlos.
12. Gestor autorizado define/revisa conforme CU-079 y DA-078; ningún atributo o enlace concede autorización. Revalidar fuentes, contexto, propuesta e interpretación histórica antes de conservar. No aplicar una propuesta diferente sin confirmación. No éxito completo ante conservación parcial o incierta. Son contratos para implementación/verificación futura, no pruebas ejecutadas por este bloque.


## 7. Alcance de verificación

Contraste documental con `cursos.xmi`, realizado el 19 de noviembre de 2026: 2 clases, 24 atributos propios y 7 asociaciones del alcance. Se comprobaron nombres y tipos de atributos, multiplicidades, descripciones, propiedades UML indicadas y valores iniciales; en las asociaciones, nombres actuales, roles, multiplicidades y descripciones. El modelo no se modificó durante esta revisión.

El estado Consolidado corresponde al diseño documentado. Este contraste no acredita tablas creadas, corrección del ERD, mecanismos históricos ejecutables ni pruebas funcionales. Las imágenes mantienen su revisión independiente. Las referencias a otros documentos identifican dependencias y no implican que todos estén incluidos en esta entrega provisional.
