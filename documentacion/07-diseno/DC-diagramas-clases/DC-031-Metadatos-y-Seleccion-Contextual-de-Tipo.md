# DC-031 — Metadatos y selección contextual de Tipo

**Descripción:** Define metadatos de procedencia, límites de actuación y selección contextual de Tipo por uso y Configuracion, con contrato integral para su materialización.

**Entrega provisional para revisión del tutor — no definitiva.**

**Corrección compatible — 2026-11-21:** versión 1.8 Consolidado. Corregidas cinco menciones que intercambiaban modo y criterio en los contratos abreviados: modo conserva valores_finales/agrupaciones/mixto y criterio_inclusion conserva rama_admisible/nodos_explicitos. No cambios de clases, atributos, asociaciones, opciones o precedencia. La estructura física y las pruebas del bloque 06 constan en [Registro de revisión de clasificación contextual](../../08-datos/Modelo-de-Datos.md); ese cierre no acredita todavía un resolutor de selección o autorización funcional.

## Índice

1. [Alcance y referencias](#1-alcance-y-referencias)
2. [Clases y atributos](#2-clases-y-atributos)
3. [Asociaciones](#3-asociaciones)
4. [Contratos y restricciones](#4-contratos-y-restricciones)
5. [Catálogos del perfil](#5-catálogos-del-perfil)
6. [Correspondencia y verificación](#6-correspondencia-y-verificación)

| Campo | Valor |
|---|---|
| Identificador | DC-031 |
| Versión | 1.8 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-21 |

## 1. Alcance y referencias

6 clases propias (ProcedenciaTipo, PoliticaTipo, ReglaPoliticaTipo, UsoTipo, SeleccionTipoConfiguracion, ReglaSeleccionTipo), 58 atributos y 13 asociaciones del alcance documental. Las clases referenciadas conservan sus perfiles responsables. La definición de este diseño no acredita su implementación.

DC-000 define los criterios comunes; DC-016, DC-018, DC-025 y DC-031 los mecanismos transversales. Las referencias nominales identifican responsabilidades sin acreditar implementación.

## 2. Clases y atributos

### 2.1. ProcedenciaTipo

**Paquete propietario:** ConfiguracionTipo.

> Conserva una evidencia identificada de incorporación o respaldo de un nodo de Tipo, con su fuente, fundamento y contexto conocido. Distingue procedencia de disponibilidad, protección y autorización; una referencia externa no acredita por sí sola autenticidad o vigencia.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| modalidad_incorporacion | string | 1 | — | ReadOnly |
| referencia_fuente | string | 1 | — | ReadOnly |
| version_fuente | string | 0..1 | — | ReadOnly |
| codigo_en_fuente | string | 0..1 | — | ReadOnly |
| fundamento | string | 1 | — | ReadOnly |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### ProcedenciaTipo.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### ProcedenciaTipo.modalidad_incorporacion

> Modalidad de la incorporación acreditada: base o extension. Distingue cómo se incorporó el nodo de la naturaleza de su fuente; no determina protección, propiedad empresarial o seleccionabilidad. Valores admitidos: base, extension.

#### ProcedenciaTipo.referencia_fuente

> Referencia no vacía que permite identificar la definición reproducible, documento o fuente que respalda esta evidencia. No contiene un identificador ficticio ni acredita por sí sola la validez de una fuente externa.

#### ProcedenciaTipo.version_fuente

> Versión o referencia temporal de la fuente cuando se conoce y resulta pertinente. Permanece ausente si no está acreditada; no se inventa una versión para completar la evidencia.

#### ProcedenciaTipo.codigo_en_fuente

> Referencia textual del nodo en la fuente cuando exista. Conserva ceros significativos y se distingue del codigo actual de Tipo y de las reservas de códigos anteriores.

#### ProcedenciaTipo.fundamento

> Explicación no vacía del respaldo y alcance conocido de esta evidencia. No se sobrescribe para ocultar una corrección; una nueva evidencia conserva la anterior y su relación interpretable.

#### ProcedenciaTipo.activo

> Indica la disponibilidad operativa de este registro según su responsabilidad. Se crea activo por defecto; su retirada o desactivación requiere una actuación autorizada y conserva identidad, contexto e histórico. No concede permisos ni elimina automáticamente datos asociados.

#### ProcedenciaTipo.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### ProcedenciaTipo.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### ProcedenciaTipo.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.2. PoliticaTipo

**Paquete propietario:** ConfiguracionTipo.

> Identifica un conjunto explícito y reutilizable de límites para actuaciones sobre nodos de Tipo o particularizaciones de un uso. Sus reglas condicionan operaciones concretas sin conceder permisos al Usuario ni sustituir obligaciones, impacto o conservación histórica.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| clave | string | 1 | — | ReadOnly |
| nombre | string | 1 | — | — |
| descripcion | string | 0..1 | — | — |
| fundamento | string | 1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### PoliticaTipo.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### PoliticaTipo.clave

> Clave textual estable y única de la política, incluidos registros retirados. Identifica su responsabilidad y no representa un nodo de Tipo ni un permiso de acceso.

#### PoliticaTipo.nombre

> Denominación comprensible de la política para identificar sus límites y ámbito de aplicación. No tiene unicidad global por nombre ni habilita operaciones por su etiqueta.

#### PoliticaTipo.descripcion

> Explicación de la política y de sus diferencias respecto de otras cuando sea necesaria. No sustituye las reglas por operación, sus permisos exigibles o los controles de impacto.

#### PoliticaTipo.fundamento

> Referencia o justificación no vacía de los límites que establece la política. Una modificación debe valorar todos sus nodos y usos asociados y conservar el significado anterior.

#### PoliticaTipo.activo

> Indica la disponibilidad operativa de este registro según su responsabilidad. Se crea activo por defecto; su retirada o desactivación requiere una actuación autorizada y conserva identidad, contexto e histórico. No concede permisos ni elimina automáticamente datos asociados.

#### PoliticaTipo.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### PoliticaTipo.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### PoliticaTipo.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.3. ReglaPoliticaTipo

**Paquete propietario:** ConfiguracionTipo.

> Determina para una política y una operación si ésta es admisible bajo su fundamento y demás condiciones. Los permisos asociados son requisitos de autorización, no asignaciones. La falta de una regla o de información esencial no habilita la actuación.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| operacion | string | 1 | — | ReadOnly |
| permitida | boolean | 1 | — | — |
| fundamento | string | 1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### ReglaPoliticaTipo.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### ReglaPoliticaTipo.operacion

> Operación identificada del mecanismo a la que se aplica esta regla, dentro del vocabulario admitido. Es estable para la identidad de la regla; una etiqueta nueva no incorpora comportamiento ejecutable ni concede un permiso. Valores admitidos: crear_hijo, editar_nombre, editar_descripcion, reordenar, cambiar_disponibilidad, mover_origen, mover_destino, recodificar, eliminar, cambiar_anclaje, cambiar_modo, cambiar_funcion, cambiar_inclusion, cambiar_disponibilidad_local, cambiar_prioridad, cambiar_propuesta.

#### ReglaPoliticaTipo.permitida

> Indica si la política admite esta operación, sujeta a autorización efectiva, condiciones e impacto. Debe informarse expresamente, sin valor inicial permisivo. Una decisión afirmativa no sustituye los permisos ni las obligaciones superiores.

#### ReglaPoliticaTipo.fundamento

> Justificación no vacía de la decisión para esta operación. Debe permitir interpretar sus condiciones y límites sin convertir la descripción en un programa o asumir una política ausente.

#### ReglaPoliticaTipo.activo

> Indica la disponibilidad operativa de este registro según su responsabilidad. Se crea activo por defecto; su retirada o desactivación requiere una actuación autorizada y conserva identidad, contexto e histórico. No concede permisos ni elimina automáticamente datos asociados.

#### ReglaPoliticaTipo.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### ReglaPoliticaTipo.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### ReglaPoliticaTipo.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.4. UsoTipo

**Paquete propietario:** ConfiguracionTipo.

> Identifica una clasificación utilizada por un concepto, relación, campo u operación con contrato responsable propio. Permite resolver entrada, función y opciones por contexto sin crear otra clase Tipo ni deducir el comportamiento desde el nombre del campo o de una hoja.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| clave | string | 1 | — | ReadOnly |
| nombre | string | 1 | — | — |
| descripcion | string | 1 | — | — |
| referencia_contrato | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### UsoTipo.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### UsoTipo.clave

> Clave textual estable y única que identifica el uso de clasificación y su contrato registrado. No es un codigo de Tipo, una instrucción SQL o un nombre de campo que habilite consultas arbitrarias.

#### UsoTipo.nombre

> Denominación comprensible de la clasificación y de su contexto de uso. No convierte una función o una hoja en una clase ni identifica globalmente el registro por su nombre.

#### UsoTipo.descripcion

> Explicación no vacía de qué se clasifica y cómo se distingue este uso de otros. La admisibilidad depende también de su contrato responsable y de la selección efectiva.

#### UsoTipo.referencia_contrato

> Referencia identificable al contrato responsable registrado para este uso. Su contenido textual no se ejecuta como código; el comportamiento debe estar soportado antes de habilitar el uso.

#### UsoTipo.referencia_condiciones

> Referencia no vacía a las condiciones obligatorias, cardinalidades y límites del uso que no puede eludir una particularización. No permite editar reglas normativas mediante una etiqueta.

#### UsoTipo.activo

> Indica la disponibilidad operativa de este registro según su responsabilidad. Se crea activo por defecto; su retirada o desactivación requiere una actuación autorizada y conserva identidad, contexto e histórico. No concede permisos ni elimina automáticamente datos asociados.

#### UsoTipo.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### UsoTipo.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### UsoTipo.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.5. SeleccionTipoConfiguracion

**Paquete propietario:** ConfiguracionTipo.

> Conserva contenido propio de selección de Tipo para un único uso en una única Configuracion. Distingue componentes informados de los heredados desde la general y permite combinar reglas contextuales sin duplicar el catálogo o convertir la resolución efectiva en otra entidad.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| modo | string | 0..1 | — | — |
| criterio_inclusion | string | 0..1 | — | — |
| admitir_anclaje | boolean | 0..1 | — | — |
| fundamento | string | 1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### SeleccionTipoConfiguracion.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### SeleccionTipoConfiguracion.modo

> Modo propio de selección: valores_finales, agrupaciones o mixto. La ausencia permite resolver desde la general cuando corresponda; un valor informado inválido impide afirmar una resolución válida. Valores admitidos: valores_finales, agrupaciones, mixto.

#### SeleccionTipoConfiguracion.criterio_inclusion

> Criterio propio para formar candidatos: rama_admisible o nodos_explicitos. La lista explícita exige inclusión positiva de alcance nodo; estar vacía no equivale a heredar todo el catálogo. Valores admitidos: rama_admisible, nodos_explicitos.

#### SeleccionTipoConfiguracion.admitir_anclaje

> Decisión propia sobre admitir el anclaje como candidato cuando las demás condiciones lo permitan. false es contenido informado; la ausencia se resuelve según la general y no constituye una decisión negativa implícita.

#### SeleccionTipoConfiguracion.fundamento

> Justificación no vacía del contenido propio, su origen y alcance conocidos. Permite distinguir una particularización expresa de un resultado heredado equivalente en apariencia.

#### SeleccionTipoConfiguracion.activo

> Indica la disponibilidad operativa de este registro según su responsabilidad. Se crea activo por defecto; su retirada o desactivación requiere una actuación autorizada y conserva identidad, contexto e histórico. No concede permisos ni elimina automáticamente datos asociados.

#### SeleccionTipoConfiguracion.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### SeleccionTipoConfiguracion.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### SeleccionTipoConfiguracion.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.6. ReglaSeleccionTipo

**Paquete propietario:** ConfiguracionTipo.

> Conserva propiedades de selección para un nodo o su descendencia dentro de un uso y perfil determinados. Su función, inclusión, disponibilidad, prioridad y propuesta se resuelven por contexto y presencia, sin alterar la identidad o disponibilidad maestra del Tipo.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| alcance | string | 1 | — | ReadOnly |
| funcion | string | 0..1 | — | — |
| inclusion | string | 0..1 | — | — |
| disponible | boolean | 0..1 | — | — |
| prioridad | int | 0..1 | — | — |
| propuesta | boolean | 0..1 | — | — |
| fundamento | string | 1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### ReglaSeleccionTipo.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### ReglaSeleccionTipo.alcance

> Ámbito estable de aplicación de esta regla: nodo para la referencia concreta o descendientes para sus descendientes reales, excluida la referencia. No se deduce del prefijo del codigo ni de una profundidad fija. Valores admitidos: nodo, descendientes.

#### ReglaSeleccionTipo.funcion

> Función propia para este uso: agrupador, valor o ambos. La ausencia conserva la fuente aplicable según la resolución; no se infiere función por ser hoja o estar activo. Valores admitidos: agrupador, valor, ambos.

#### ReglaSeleccionTipo.inclusion

> Decisión propia incluir o excluir candidatos dentro del criterio y condiciones del uso. No cambia la función del nodo ni prevalece sobre obligaciones superiores o una falta de admisibilidad. Valores admitidos: incluir, excluir.

#### ReglaSeleccionTipo.disponible

> Disponibilidad local propia para esta regla y uso. false es una restricción informada; true no reactiva un Tipo maestro indisponible ni concede autorización o validez contextual.

#### ReglaSeleccionTipo.prioridad

> Prioridad contextual propia no negativa; los valores mayores se presentan antes, con cero como prioridad neutra informada. A igualdad se utiliza orden de Tipo y después su identificador. No sustituye condiciones o calificaciones.

#### ReglaSeleccionTipo.propuesta

> Decisión propia sobre proponer el nodo concreto ya admisible. true propone y false retira una propuesta heredada; la ausencia no selecciona un valor ficticio. Sólo se informa para alcance nodo y respeta la cardinalidad del uso.

#### ReglaSeleccionTipo.fundamento

> Justificación no vacía de las propiedades propias de esta regla y de sus límites. No sustituye una función, modo o referencia esencial desconocidos ni permite reinterpretar hechos anteriores.

#### ReglaSeleccionTipo.activo

> Indica la disponibilidad operativa de este registro según su responsabilidad. Se crea activo por defecto; su retirada o desactivación requiere una actuación autorizada y conserva identidad, contexto e histórico. No concede permisos ni elimina automáticamente datos asociados.

#### ReglaSeleccionTipo.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### ReglaSeleccionTipo.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### ReglaSeleccionTipo.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 3. Asociaciones

Cada multiplicidad corresponde a la clase junto a su extremo. Los nombres breves se identifican también por sus extremos para distinguir las asociaciones homónimas.

### 3.1. tipoReferenciado — ProcedenciaTipo / Tipo

**Propietario:** ConfiguracionTipo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| ProcedenciaTipo | procedencias | 0..* |
| Tipo | tipo | 1 |

> Relaciona cada evidencia con el único Tipo al que corresponde, conservando su identidad y contexto. Las evidencias anteriores no se trasladan a otro nodo para reparar una procedencia desconocida o cambiar su significado.

### 3.2. autorProcedencia — ProcedenciaTipo / Usuario

**Propietario:** ConfiguracionTipo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| ProcedenciaTipo | procedencias_tipo_registradas | 0..* |
| Usuario | autor | 0..1 |

> Identifica al Usuario autor de la incorporación o registro de la evidencia cuando sea conocido. Su ausencia no se completa con una identidad ficticia; la autoría no prueba autorización ni sustituye el fundamento.

### 3.3. empresaOrigen — ProcedenciaTipo / Empresa

**Propietario:** ConfiguracionTipo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| ProcedenciaTipo | procedencias_tipo_origen | 0..* |
| Empresa | empresa_origen | 0..1 |

> Conserva la Empresa de origen de una evidencia cuando corresponda. Expresa procedencia y no propiedad exclusiva del Tipo, aislamiento, permisos o disponibilidad automática para esa Empresa.

### 3.4. tiposRegulados — PoliticaTipo / Tipo

**Propietario:** ConfiguracionTipo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| PoliticaTipo | politica | 0..1 |
| Tipo | tipos_regulados | 0..* |

> Relaciona una política explícita con los nodos cuyos límites regula. Cada Tipo tiene cero o una política de esta responsabilidad; la ausencia no habilita actuaciones y mover un nodo no sustituye automáticamente su política.

### 3.5. reglasPolitica — ReglaPoliticaTipo / PoliticaTipo

**Propietario:** ConfiguracionTipo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| ReglaPoliticaTipo | reglas | 0..* |
| PoliticaTipo | politica | 1 |

> Relaciona cada regla con su única política. La pareja política y operación es única, incluidos registros retirados; no se crean reglas paralelas para resolver decisiones incompatibles por su orden de consulta.

### 3.6. permisosRequeridos — ReglaPoliticaTipo / Permiso

**Propietario:** ConfiguracionTipo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| ReglaPoliticaTipo | reglas_politica_tipo | 0..* |
| Permiso | permisos_requeridos | 0..* |

> Referencia Permisos reales exigidos conjuntamente para la operación en su ámbito efectivo. No los asigna al Usuario ni sustituye los demás controles. Una regla permisiva necesita una correspondencia de autorización específica completa; su ausencia no autoriza la ejecución.

### 3.7. politicaUso — UsoTipo / PoliticaTipo

**Propietario:** ConfiguracionTipo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| UsoTipo | usos_regulados | 0..* |
| PoliticaTipo | politica_particularizacion | 0..1 |

> Identifica la política explícita aplicable a la particularización de este uso. Una política compartida exige valorar todos los usos afectados; su ausencia impide mantener contenido sin respaldo y no concede libertad de edición.

### 3.8. parametrosUso — UsoTipo / ParametroConfiguracion

**Propietario:** ConfiguracionTipo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| UsoTipo | uso_valores_tipo | 0..1 |
| ParametroConfiguracion | parametros_vinculados | 0..* |

> Vincula el uso de selección con parámetros cuyo contenido es una referencia a Tipo. Para cada parámetro de esa clase debe existir un uso coherente; para otras clases de contenido queda ausente. El anclaje general del parámetro y la general del uso deben ser compatibles; las particularizaciones válidas resuelven la entrada efectiva sin duplicar autoridades.

### 3.9. seleccionesConfiguracion — SeleccionTipoConfiguracion / Configuracion

**Propietario:** ConfiguracionTipo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| SeleccionTipoConfiguracion | selecciones_tipo | 0..* |
| Configuracion | configuracion | 1 |

> Relaciona cada selección propia con su único perfil de Configuracion. La pareja perfil y uso es única; compartir perfil entre Empresas comparte este contenido, sin otra asignación o capa empresarial automática.

### 3.10. usoSeleccion — SeleccionTipoConfiguracion / UsoTipo

**Propietario:** ConfiguracionTipo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| SeleccionTipoConfiguracion | selecciones | 0..* |
| UsoTipo | uso | 1 |

> Identifica el único contrato de uso al que pertenece la selección. Sus componentes y reglas se valoran conjuntamente con las condiciones no eludibles del uso, sin reutilizar una particularización para cualquier campo por su parecido.

### 3.11. anclaje — SeleccionTipoConfiguracion / Tipo

**Propietario:** ConfiguracionTipo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| SeleccionTipoConfiguracion | anclajes_seleccion | 0..* |
| Tipo | anclaje | 0..1 |

> Referencia la entrada propia al subárbol de selección cuando se informa. Ausencia admite resolución general según el contrato; un anclaje informado inválido no se ignora. Cambiar esta referencia no mueve ni recodifica nodos.

### 3.12. reglasSeleccion — ReglaSeleccionTipo / SeleccionTipoConfiguracion

**Propietario:** ConfiguracionTipo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| ReglaSeleccionTipo | reglas | 0..* |
| SeleccionTipoConfiguracion | seleccion | 1 |

> Relaciona cada regla de selección con el contenido propio de su perfil y uso. Se conserva una identidad por Tipo y alcance en esa selección; retirar contenido propio exige valorar el resultado heredado y conservar el contexto anterior.

### 3.13. tipoSeleccionado — ReglaSeleccionTipo / Tipo

**Propietario:** ConfiguracionTipo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| ReglaSeleccionTipo | reglas_seleccion | 0..* |
| Tipo | tipo | 1 |

> Identifica el nodo de referencia al que se aplica la regla o desde el que se toma su descendencia real. La función y propiedades son contextuales; esta relación no crea un árbol paralelo ni cambia el Tipo maestro.

## 4. Contratos y restricciones

### 4.1. Identidad, integridad y resolución

#### 4.1.1. Identidad y campos comunes

Las seis clases son concretas, con atributos propios privados y de instancia. id es Long [1], Identification y Read Only; created_at Read Only. Las cuatro descripciones técnicas comunes se copian exactamente de los perfiles cerrados. Sólo activo tiene inicial true en cada clase: seis defaults true en total; permitida es obligatoria sin literal y los Boolean opcionales conservan ausencia distinta de false. No now(), NULL o auto_increment en Initial Value.

Los cinco datos de evidencia de ProcedenciaTipo son Read Only: se informan al crear y no se reescriben para ocultar una corrección; una evidencia posterior conserva la anterior. clave de PoliticaTipo/UsoTipo, operacion y alcance también son Read Only por ser referencias estables de su registro. La pertenencia de una evidencia, regla o selección no se traslada arbitrariamente a otro propietario: se conserva su identidad semántica. El campo activo común no autoriza retirada ni altera hechos previos; deleted_at mantiene su significado técnico y no es una orden de baja.

Unicidades a realizar: PoliticaTipo.clave, UsoTipo.clave, (politica, operacion), (configuracion, uso), (seleccion, tipo, alcance) y parejas de la relación con Permiso. Incluyen registros retirados para reutilizar/reactivar la identidad cuando corresponda. El nombre visible no tiene UK universal. No usar Unique del atributo UML para expresar esas restricciones físicas.

#### 4.1.2. Evidencia, política y autorización

ProcedenciaTipo conserva una evidencia y su fuente identificable, sin actor/Empresa ficticios o fuente declarada válida por su URL. Puede haber varias evidencias del mismo Tipo. Empresa de origen no implica aislamiento o propiedad exclusiva. Antes de actuar, el conjunto debe acreditar procedencia suficiente para el alcance, sin deducirla de activo o de una sola etiqueta.

Tipo y UsoTipo pueden carecer de política al definir el modelo; eso no concede permiso de administración o particularización. Una regla ausente, retirada o insuficiente no admite la operación. Una regla permitida exige permisos reales y correspondencia de autorización específica completa: no lista vacía como acceso libre ni nuevos permisos ficticios. Los permisos referenciados se exigen conjuntamente y se comprueban en el ámbito real con los controles generales y el actor responsable. La política limita una actuación autorizada; no la autoriza por sí sola.

Crear un hijo examina la política del padre y las condiciones de rama; el nodo nuevo recibe una política explícita sustentada. Mover examina origen/destino, descendientes y referencias, sin cambiar automáticamente la política del nodo ni su codigo. Eliminar examina dependencias e historia aunque la regla lo permita. Una desactivación alternativa requiere su actuación válida: no se ejecuta por cambiar el resultado de una solicitud de eliminación.

Las obligaciones del contrato, las condiciones normativas y la conservación histórica no se almacenan como opciones libremente anulables de una Configuracion. Los textos de referencia identifican su fuente; no se ejecutan como código o SQL. La consulta/selección ordinaria y el mantenimiento administrativo tienen controles distintos; la falta de política de mantenimiento no borra hechos ni crea una autorización de consulta.

#### 4.1.3. Perfil, presencia y datos esenciales

Una selección pertenece a una Configuracion y a un UsoTipo. General se reconoce por codigo textual 1, no por su id interno. Una Empresa sólo tiene la Configuracion asignada ya definida; si es específica, se usan sus propiedades válidas informadas y se resuelven las ausentes desde la general. No otra Configuracion efectiva persistente, cadena arbitraria de perfiles o fallback superior de la general.

Para la general de un uso activo deben estar determinados anclaje, modo, criterio y admitir_anclaje, más funciones/reglas suficientes. false es válido como decisión sobre el anclaje. En la específica, null representa ausencia propia donde esté permitido; false y 0 son datos presentes. Un contenido propio inválido o prohibido bloquea una resolución afirmativa, sin ignorarlo para obtener otro desde general. Uso, perfil y referencias deben ser válidos en su contexto.

Una SeleccionTipoConfiguracion propia debe aportar al menos un componente o una regla activa propia; una fila vacía con sólo fundamento no crea una particularización. Una ReglaSeleccionTipo debe informar al menos una de funcion/inclusion/disponible/prioridad/propuesta, además de sus claves y fundamento; false y 0 cuentan como contenido. No usar registros vacíos para representar herencia.

La retirada de una propiedad/régimen propios se revalida como actuación y examina el resultado general. Igual resultado visible no acredita equivalencia si cambia origen propio/heredado, anclaje, reglas o dependencia futura. Los contenidos inactivos/retirados conservan el significado anterior, pero su retirada no se deduce de una bandera modificada fuera del procedimiento responsable.

#### 4.1.4. Superposición y especificidad

Primero se combinan general y específica por la misma clave (Tipo de referencia, alcance) y por propiedad informada. Después, para cada candidato se recorren las reglas de alcance descendientes de sus antecesores dentro del anclaje efectivo, de más lejano a más próximo, y finalmente su regla nodo. Cada posición sustituye sólo propiedades presentes. descendientes excluye el propio nodo de referencia; nodo sólo lo incluye a él.

Esta precedencia preserva una excepción general concreta frente a una regla específica más amplia; cambiarla exige una particularización explícita de su clave/propiedad permitida. Padre único y UK impiden empates de posición; ambigüedad o información esencial indeterminada impide afirmar éxito. Se documenta como decisión de diseño, sin atribuir el algoritmo literal al CU.

Cambiar de anclaje exige revalidar todo el conjunto de reglas, propuestas y referencias afectadas; una regla que queda fuera no se descarta o traslada silenciosamente. La política y los contratos se valoran sobre la combinación completa antes de aplicarla.

#### 4.1.5. Función, inclusión, disponibilidad y propuesta

La función se determina mediante declaraciones de rama y excepciones para el uso, nunca por código, nombre, orden o profundidad. Un nuevo agrupador debe declararse como tal en los usos afectados, incluso si está vacío. Declarar una opción legítima incluye sus datos funcionales y condiciones; no programar una enumeración cerrada de hojas por campo. La ausencia esencial de función no se presenta como selección completa ni se repara ofreciendo cualquier nodo.

En rama_admisible los candidatos proceden de la rama y sus condiciones. En nodos_explicitos se exige inclusión positiva efectiva en una regla nodo, no por una inclusión amplia de descendencia. Lista vacía informada es un conjunto sin candidatos, no ausencia ni catálogo completo. Crear una hoja no la incorpora automáticamente a esa lista; cambios expresos de inclusiones generales pueden afectar perfiles dependientes y requieren valorar el alcance. Las inclusiones efectivas pueden ser propias o heredadas. Una exclusión resultante tras la precedencia elimina al candidato; una inclusión nunca elude obligaciones superiores.

valores_finales exige terminalidad real y función valor/ambos, además de condiciones; un agrupador vacío no pasa a ser valor. agrupaciones admite agrupadores/ambos permitidos, incluso vacíos cuando proceda. mixto distingue las funciones y sólo admite nodos con descendientes según contrato. admitir_anclaje=true permite considerar la entrada, sin hacerla suficiente o admisible automáticamente.

Una disponibilidad local true no reactiva un Tipo maestro indisponible. Si no hay restricción local informada/resuelta, no se añade una restricción ficticia; las condiciones del contrato y de la disponibilidad maestra siguen siendo obligatorias. No cascada global sobre descendientes o hechos. Las reglas de antecesores se aplican cuando correspondan al uso, sin suponer universalmente que activo de la raíz y del nodo sean el mismo dato.

prioridad es Integer no negativo, sin literal inicial; mayor se muestra antes, luego orden de Tipo ascendente e id como desempate. Una prioridad ausente es neutra sólo para presentación, distinta del origen explícito prioridad=0. No altera admisibilidad o calificaciones. propuesta sólo se informa en alcance nodo y para candidatos admisibles; false retira la propuesta heredada y null conserva su fuente. Una ausencia total de propuestas no elige el primer Tipo. La cardinalidad y la actuación responsable deciden qué puede proponerse/seleccionarse; no hay selección ficticia ni hecho académico creado por propuesta.

#### 4.1.6. Parámetros y usos

Los parámetros de clase RefTipo deben tener UsoTipo coherente mediante uso_valores_tipo; los de otros contenidos no lo tienen. El grupo_valores_tipo existente permanece como anclaje general inicial declarado, que debe coincidir con la definición general del uso para ese parámetro. La entrada particularizada válida se resuelve para el perfil sin reescribir el parámetro. Divergencia general o contrato esencial desconocido impide resolver, sin seleccionar entre dos autoridades por preferencia.

Un uso puede vincular varios parámetros sólo si sus contratos y anclaje general son compatibles; no duplicar el mismo uso con claves alternativas por conveniencia. La relación es de datos y no ejecuta un nombre de propiedad. ValorConfiguracion conserva su contenido ordinario tipado; no se guarda el conjunto de reglas en valor_texto ni se convierte UsoTipo en otro valor de parámetro. Ninguno de estos vínculos asigna Roles/Permisos o participantes efectivos.

#### 4.1.7. Conservación y fronteras funcionales

La reserva técnica de códigos actuales/retirados, la reconstrucción del significado aplicado y los históricos por familia de cambio deben realizarse antes de sus escrituras. Tipo.codigo y los nueve atributos existentes no cambian por este DC. Una UK actual, updated_at o Auditoria no bastan para conservar códigos retirados, estructura anterior, contexto o contenido efectivo aplicado. El registro de reservas requiere una garantía coordinada frente a todos los escritores; no se afirma que dos UK separadas impidan colisiones cruzadas.

Los hechos conservan las referencias/valores suficientes de su resolución cuando deban interpretarse después. No copia íntegra universal obligatoria del catálogo, reparación automática, éxito por coincidencia parcial o rollback presumido. Los históricos auxiliares y reservas se tiparán en la fase física con motor/versiones conocidos; no se inventa una clase por cada campo ni se sustituye el modelo operativo por JSON opaco.

CU-022 administra nodos, CU-052 particulariza selección específica, CU-053 actualiza catálogo y CU-054 provisiona su base conforme a sus límites. Este diseño no crea mantenimiento libre de políticas o selección general, no atribuye ese objetivo a CU-076 y no ejecuta esas actuaciones al crear las clases. Su definición inicial y futuros cambios necesitan fuente/responsabilidad funcional suficiente antes de implementarse. Las políticas iniciales y permisos no se inventan para completar una carga. Se mantiene la separación de propuesta, confirmación, revalidación y resultado conservado donde el CU las exige.

### 4.2. Correspondencia inicial con los usos vigentes

Se fijan 19 claves de uso de los perfiles ya detallados: trece de DC-001, Centro.tipo_centro, ParametroConfiguracion.tipo_valor y los cuatro parámetros RefTipo. Son datos documentales de arranque, no UsoTipo/SeleccionTipoConfiguracion cargados. No nuevos códigos Tipo, notas por grupo o clases por opciones. Las seis colecciones de Fecha conservan el mecanismo polimórfico; no crean asociaciones de propietario a Fecha adicionales.

| Clave estable de UsoTipo | Elemento asociado | Anclaje general inicial | Opciones/condiciones |
|---|---|---|---|
| persona.tipo_documento | Persona.tipo_documento | 120000 — Documentos aceptados para identificación | 1200000001 DNI; 1200000002 NIE; 1200000003 Pasaporte |
| persona.sexo | Persona.sexo | 110100 — Sexo registrado | 1101000001 Hombre; 1101000002 Mujer |
| usuario.situacion_acceso | Usuario.situacion_acceso | 610001 — Situación adicional de acceso | 6100010004 Pendiente; 6100010005 Suspendido |
| usuario_rol.tipo_ambito | UsuarioRol.tipo_ambito | 613000 — Clases de ámbito de asignación | 6130000001 General; 6130000002 Empresa; 6130000003 Centro; 6130000004 Acta |
| permiso_rol.tipo_ambito | PermisoRol.tipo_ambito | 613000 — Clases de ámbito de asignación | 6130000001 General; 6130000002 Empresa; 6130000003 Centro; 6130000004 Acta |
| usuario_rol.origen | UsuarioRol.origen | 613100 — Orígenes de asignación | 6131000001 Manual; 6131000002 Automática del Rol por defecto |
| permiso_rol.origen | PermisoRol.origen | 613100 — Orígenes de asignación | 6131000001 Manual |
| persona.fechas_personales | Persona.fechas_personales | 222200 — Fechas personales | 2222000001 Nacimiento; 2222000002 Alta personal; 2222000003 Baja personal |
| alumno.fechas_academicas | Alumno.fechas_academicas | 222201 — Fechas de la ficha de Alumno | 2222010001 Constitución de la condición de Alumno; 2222010002 Baja de la condición de Alumno; 2222010003 Reactivación de la condición de Alumno |
| instructor.fechas_docentes | Instructor.fechas_docentes | 222700 — Fechas de la ficha de Instructor | 2227000001 Alta de Instructor; 2227000002 Baja de Instructor; 2227000007 Reactivación de Instructor |
| usuario.fechas_acceso | Usuario.fechas_acceso | 222903 — Fechas funcionales de Usuario | 2229030001 Alta de Usuario; 2229030002 Baja de Usuario; 2229030003 Reactivación de Usuario |
| usuario_rol.fechas_asignacion | UsuarioRol.fechas_asignacion | 222902 — Fechas de asignaciones de seguridad | 2229020001 Constitución de la asignación; 2229020002 Inicio de vigencia; 2229020003 Fin de vigencia; 2229020004 Modificación de condiciones; 2229020005 Baja de la asignación; 2229020006 Reactivación de la asignación |
| permiso_rol.fechas_asignacion | PermisoRol.fechas_asignacion | 222902 — Fechas de asignaciones de seguridad | 2229020001 Constitución de la asignación; 2229020002 Inicio de vigencia; 2229020003 Fin de vigencia; 2229020004 Modificación de condiciones; 2229020005 Baja de la asignación; 2229020006 Reactivación de la asignación |
| centro.tipo_centro | Centro.tipo_centro | 311000 — Modalidades de centro | 3110000001–0006, con significado y condiciones de DOM-004 §23.1 |
| parametro_configuracion.tipo_valor | ParametroConfiguracion.tipo_valor | 011400 — Clases de valor configurable | Las diez clases de DOM-004 §23.2; no numero/fecha/json agregados históricos |
| parametro.presentacion.idioma.valor_tipo | ValorConfiguracion.valor_tipo para presentacion.idioma | 012100 — Idiomas | Según DOM-004 §23.3 y el contrato del parámetro; sin referencias ficticias |
| parametro.presentacion.formato_fecha.valor_tipo | ValorConfiguracion.valor_tipo para presentacion.formato_fecha | 011220 — Formatos de fecha | Según DOM-004 §23.3 y el contrato del parámetro; sin referencias ficticias |
| parametro.comunicacion.prioridad_por_defecto.valor_tipo | ValorConfiguracion.valor_tipo para comunicacion.prioridad_por_defecto | 511200 — Prioridad | Según DOM-004 §23.3 y el contrato del parámetro; sin referencias ficticias |
| parametro.calendario.recurrencia_por_defecto.valor_tipo | ValorConfiguracion.valor_tipo para calendario.recurrencia_por_defecto | 510100 — Recurrencia | Según DOM-004 §23.3 y el contrato del parámetro; sin referencias ficticias |

Las claves de uso identifican contextos y no son códigos de Tipo. La relación padre, las referencias de procedencia y los anclajes son referencias estructurales, no otros usos finales que requieran artificialmente clasificarse mediante un nuevo Tipo. Para los cuatro parámetros RefTipo iniciales y los siete adicionales de §4.2.1 se documenta la vinculación con sus claves existentes; grupo_valores_tipo coincide con su anclaje general, no es una segunda asignación empresarial.

Estos usos parten de valores finales y admisión contextual de sus opciones documentadas. No se inventa una política permisiva o particularización universal: el contrato y datos legítimos deben determinar entradas, restricciones, función y límites antes de ofrecer opciones. Las reservas/exclusiones de DOM-004 no desaparecen al registrar UsoTipo. Nuevas opciones y usos se amplían con sus contratos; registrar una clave no habilita otro validador, permiso o canal.

#### 4.2.1. Correspondencias de los siete parámetros RefTipo adicionales

**Coordinación compatible — 2026-11-16.** Los siete parámetros de DC-002 §14.3.1 se vinculan mediante ParametroConfiguracion.uso_valores_tipo con los usos siguientes. Los agrupadores y sus opciones se conservan exclusivamente en DOM-004 §54; esta tabla fija correspondencias, no nuevas clasificaciones, atributos o asociaciones.

| ParametroConfiguracion.clave | UsoTipo.clave | Anclaje general, coincidente con grupo_valores_tipo |
|---|---|---|
| evaluacion.modalidad_registro_resultados | parametro.evaluacion.modalidad_registro_resultados.valor_tipo | cfg-resultados-modalidad |
| economia.iva.modalidad_importes | parametro.economia.iva.modalidad_importes.valor_tipo | cfg-iva-importes |
| economia.gastos_fijos.modalidad | parametro.economia.gastos_fijos.modalidad.valor_tipo | cfg-gastos-fijos-modalidad |
| economia.gastos_fijos.base_porcentaje | parametro.economia.gastos_fijos.base_porcentaje.valor_tipo | cfg-gastos-fijos-base |
| presentacion.forma_componentes | parametro.presentacion.forma_componentes.valor_tipo | cfg-presentacion-formas |
| presentacion.disposicion | parametro.presentacion.disposicion.valor_tipo | cfg-presentacion-disposicion |
| presentacion.nivel_detalle | parametro.presentacion.nivel_detalle.valor_tipo | cfg-presentacion-detalle |

Para cada uso se define el contrato general de selección: modo=valores_finales, criterio_inclusion=rama_admisible y admitir_anclaje=false. Su rama es únicamente la del anclaje de la fila. El agrupador no es seleccionable y la opción debe conservar su función final, disponibilidad y admisibilidad contextual. Cada contenido aplicable selecciona un único Tipo; no se fija valor inicial, prioridad, propuesta ni selección por posición. Las opciones iniciales son las de DOM-004 §54; una ampliación exige significado, admisión y un componente que realmente aplique la opción, sin que dar de alta un Tipo implemente una capacidad.

La definición general y su eventual particularización se resuelven conforme a §§4.1.3–4.1.6, sin dos autoridades para el anclaje. La ausencia permitida de un contenido se diferencia del contenido inválido o prohibido: éste impide resolver y no se descarta para recurrir a otro valor. false y 0 conservan su condición de valores presentes cuando correspondan a otros parámetros. La aplicabilidad y obligatoriedad condicional permanecen en DC-002 §14.3.1: los usos de IVA y gastos fijos sólo se exigen en los tratamientos que los necesitan; la base porcentual sólo en su modalidad aplicable. Las opciones de presentación no conceden permisos ni cambian el significado del dato.

Las claves identifican usos; las referencias cfg-* identifican los Tipo ya documentados, sin representar identificadores físicos nuevos. Este bloque añade siete correspondencias a las diecinueve iniciales. Las ampliaciones de §§4.2.2–4.2.3 incorporan los usos del Resultado general y del núcleo académico; el recuento vigente se delimita al cierre de §4.2.5; no constituyen el catálogo completo de usos del proyecto. No se acreditan registros cargados, perfiles empresariales asignados, resolutores implementados o migraciones. Se mantienen las reglas de historia, política y autorización de §10. Sin cambios en Documentation UML ni trabajo de reconstrucción en Visual Paradigm.

#### 4.2.2. Usos del Resultado general de Examen

**Coordinación compatible — 2026-11-16.** DC-012 §§13–14 y DOM-004 §55 ya definen y cierran el perfil de AlumnoExamenGeneral. Se incorporan aquí sus dos claves estables de UsoTipo y el contrato general inicial de selección. Se reutilizan los Tipo existentes; no nuevas clases, asociaciones, hojas o códigos. No son parámetros RefTipo de DC-002 y no requieren vincular uso_valores_tipo a un ParametroConfiguracion ficticio.

| UsoTipo.clave | Elemento asociado | Anclaje general inicial | Nodos finales admitidos inicialmente |
|---|---|---|---|
| alumno_examen_general.resultado | Asociación AlumnoExamenGeneral–Tipo, rol resultado | 200010 — Resultado de Examen | 2000100001 apto; 2000100002 no_apto; 2000100003 pendiente únicamente como valoración provisional expresamente sustentada. |
| alumno_examen_general.fechas_resultado | Clasificación de cada Fecha cuyo elemento asociado sea AlumnoExamenGeneral | 222800 — Fechas de evaluación | 2228000008 Publicación de Resultado; 2228000014 Determinación de valoración general de Examen. |

Para estos dos usos: modo=valores_finales, criterio_inclusion=nodos_explicitos y admitir_anclaje=false. La selección general inicial enumera los nodos de su fila, sin admitir todos los descendientes del agrupador. El anclaje se conserva como referencia estructural y no es valor seleccionable. Una particularización empresarial debe respetar el contrato funcional del uso: no puede convertir una categoría incompatible en calificación o una Fecha ajena en Fecha de este hecho. Se aplican §§4.1.2–4.1.5 y §4.1.7 para política, Configuracion, función, disponibilidad, autorización e histórico; no se atribuye prioridad, propuesta o permiso por defecto. No se declaran entradas SeleccionTipoConfiguracion/ReglaSeleccionTipo cargadas.

**Calificación y ausencia.** El rol resultado mantiene su multiplicidad del perfil DC-012 y puede permanecer sin valoración cuando el seguimiento esté justificado. La ausencia no selecciona pendiente, no_apto, apto o cero. pendiente sólo se admite cuando existe una valoración expresamente provisional con fuente y fundamento; no es un Estado general de participación. 2000100004 no_presentado y 2000100005 exento se conservan en su catálogo, pero quedan fuera de este uso como calificaciones obtenidas. La habilitación del control y un permiso de registro no producen una valoración ni sustituyen sus condiciones académicas.

**Fechas funcionales.** La selección determina el Tipo de cada Fecha, no obliga a crear la colección ni una Fecha por opción. Se mantienen 0..* Fechas conocidas y el mecanismo transversal de elemento asociado único. No hay unicidad universal por Tipo: la unicidad de colección no impide varias Fechas de la misma función cuando los hechos y su contexto las distinguen. Fecha de realización del examen, Fechas de revisión y timestamps conservan sus propietarios y significado; no se copian ni reasignan al general. Un evento de calendario no se crea por clasificar una Fecha.

Los dos usos son independientes: informar una Fecha de publicación no demuestra calificación ni crea la Fecha de valoración; informar resultado no inventa su Fecha. Conservar lo que la fuente sustenta y distinguir valoración general, puntuación, publicación, revisión y situación académica final. Una opción nueva necesita justificación funcional, correspondencia y soporte antes de ampliar la selección; crear un Tipo o activar una rama no implementa ese uso.

| Caso de aceptación documental | Resultado exigido |
|---|---|
| General con seguimiento justificado y sin valoración | No asignar un Tipo de resultado automáticamente. |
| Valoración provisional acreditada | Admitir pendiente con su fuente y fundamento; no hacerlo por dato ausente. |
| No presentación o exención | Mantener su hecho responsable; no registrarlas como calificación de este uso. |
| Selección de otra hoja de 200010 o 222800 | No admitirla por pertenecer al mismo agrupador; requiere ampliación fundada del uso. |
| Publicación conocida y valoración temporal no conocida | Conservar sólo la Fecha sustentada; no inventar la otra. |
| Fechas de revisión o realización en la fuente | Consultarlas en su contexto; no reasignarlas automáticamente al general. |
| Varias Fechas de la misma función con contexto legítimo | No rechazarlas mediante una unicidad universal por Tipo no definida. |
| Configuracion o disponibilidad posterior distintas | Preservar la interpretación histórica; revalidar un nuevo uso sin reescribir el hecho anterior. |

#### 4.2.3. Usos del núcleo académico de Acta y AlumnoActa

**Coordinación compatible — 2026-11-16.** Se incorporan a este inventario las cuatro claves ya definidas en DOM-004 §30.3 para el perfil Consolidado de DC-003. El catálogo y el significado de las opciones permanecen en DOM-004 §§30.1–30.2. No nuevos códigos, asociaciones, atributos, parámetros RefTipo o clases de Estado.

| UsoTipo.clave | Elemento asociado | Anclaje general inicial | Nodos finales admitidos inicialmente |
|---|---|---|---|
| acta.estado_acta | Acta.estado_acta | 200000 | 2000000001, 2000000002, 2000000003, 2000000004, 2000000005 — Borrador, Abierta, Cerrada, Cancelada y Suspendida |
| alumno_acta.estado_participacion | AlumnoActa.estado_participacion | 200003 | 2000030001, 2000030002, 2000030003, 2000030004 — Incorporado, En curso, Finalizado y Baja |
| acta.fechas_acta | Tipo de cada Fecha de Acta | 222000 | 2220000001, 2220000002, 2220000007, 2220000008, 2220000009, 2220000010, 2220000011, 2220000012 — Inicio, Fin, Cierre, Reapertura, Cancelación, Límite de matrícula, Decisión de realización y Consolidación de preparación |
| alumno_acta.fechas_participacion | Tipo de cada Fecha de AlumnoActa | 222300 | 2223000002, 2223000004, 2223000005 — Caducidad de condiciones de participación, Alta de inscripción y Baja de inscripción |

Para los cuatro usos: modo=valores_finales, criterio_inclusion=nodos_explicitos y admitir_anclaje=false. Las entradas generales iniciales enumeran únicamente los nodos de su fila. Compartir agrupador no admite otra hoja; una ampliación requiere significado, condiciones y soporte del uso antes de operar. Se aplican §§4.1.2–4.1.5/4.1.7 para política, selección contextual, disponibilidad, autorización y conservación; sin prioridad, propuesta, valor inicial o permiso impuestos. No se vinculan a un ParametroConfiguracion ficticio ni se declaran registros cargados.

**Estados administrativos.** Los dos roles conservan exactamente un Tipo según DC-003. Esa obligatoriedad no justifica informar Borrador o Incorporado por defecto: la actuación responsable debe determinar el estado sustentado. Abierta no acredita por sí sola preparación suficiente, decisión positiva o matrícula abierta; Borrador no equivale a inactivo. Finalizado no significa apto ni determina la situación académica final. 2000030005 Suspenso queda fuera del estado administrativo, conservando su procedencia histórica. El grupo 200001 pertenece a inscripción/preinscripción previa y no sustituye la participación válida. La admisión de un Tipo en la lista no autoriza una transición; creación, incorporación, cierre, baja, suspensión o reapertura mantienen sus procedimientos y facultades, sin nuevas actuaciones habilitadas por esta tabla.

**Temporalidad por propietario.** Las dos colecciones conservan 0..* Fechas y el mecanismo transversal de único elemento asociado. Seleccionar una función temporal no obliga a crear una Fecha de cada hoja, ni impone unicidad por Tipo o establece orden por código. Inicio y fin se interpretan en el mismo contexto cuando correspondan; no escoger arbitrariamente la última Fecha. Caducidad 2223000002 se limita a condiciones de participación, sin atribuirle caducidad de titulación o Documento. Las Fechas de examen, convocatoria, práctica, expedición, entrega y revisión permanecen en sus hechos responsables. No se copian al núcleo ni se impone su precedencia por cercanía o igualdad de etiquetas.

**Separación de hechos.** Estado, disponibilidad, preparación, decisión de realización, cierre y determinación académica conservan significado propio. Cambiar activo no crea un cierre, baja o nueva participación; seleccionar Cerrada no acredita por sí solo que se realizó CU-021. Una Fecha de consolidación tampoco prueba la suficiencia de la preparación. Los hechos, fuentes y condiciones utilizados deben conservarse y recuperarse conforme a DC-003 §6.10; leer el Estado o la configuración actuales no reconstruye el pasado.

| Caso de aceptación documental | Resultado exigido |
|---|---|
| Acta con estado Abierta | No inferir preparación suficiente, autorización de matrícula o decisión positiva. |
| Participación Finalizada | No convertirla en apto ni en situación académica final. |
| Propuesta de Suspenso como estado_participacion | No admitirla en este uso administrativo; conservar el hecho evaluativo en su lugar responsable. |
| Uso de un estado de preinscripción para AlumnoActa | No sustituir la identidad y estado de una participación válida por el grupo 200001. |
| Rol obligatorio sin estado sustentado por la actuación | No completar con la primera opción o con un valor inicial inventado; resolver la insuficiencia antes de conservar válidamente. |
| Acta sin Fecha de cierre conocida | No crear una Fecha ficticia por existir la opción o una etiqueta de Estado. |
| Caducidad de titulación o fecha de examen | Conservarlas en el hecho propietario; no copiarlas como caducidad o Fecha de participación. |
| Fecha de inicio y fin de contextos diferentes | No emparejarlas ni escoger la última automáticamente. |
| Cambio de activo o disponibilidad de Tipo | No producir una transición académica o borrar la interpretación histórica. |

#### 4.2.4. Usos de realización, participación y docencia en teoría y prácticas

**Coordinación compatible — 2026-11-16.** Se incorporan los siete usos de DOM-004 §31.2 (DC-007) y los nueve de §32.4 (DC-009). Se conservan sus claves, anclajes, opciones y límites. Las tablas siguientes remiten al catálogo responsable y no repiten sus nombres, significados o jerarquía. No nuevas opciones, parámetros RefTipo, clases o asociaciones.

#### 4.2.4.1. Teoría — DC-007

| UsoTipo.clave | Anclaje general inicial | Selección general inicial por nodos explícitos |
|---|---|---|
| actividad_teorica.estado_actividad | 200006 | DOM-004 §31.1: cinco estados de actividad |
| actividad_teorica.modalidad_prevista | 211640 | DOM-004 §31.1: tres modalidades de teoría |
| actividad_teorica.modalidad_efectiva | 211640 | DOM-004 §31.1: tres modalidades de teoría |
| actividad_teorica_instructor.funcion_docente | 211401 | DOM-004 §32.3: cinco funciones docentes, reutilizadas en teoría conforme a §31 |
| actividad_teorica.fechas_actividad | 222020 | DOM-004 §31.1: seis funciones temporales de actividad |
| alumno_acta_actividad_teorica.fechas_participacion | 222021 | DOM-004 §31.1: dos funciones temporales individuales |
| actividad_teorica_instructor.fechas_intervencion | 222022 | DOM-004 §31.1: dos funciones temporales de intervención |

#### 4.2.4.2. Prácticas — DC-009

| UsoTipo.clave | Anclaje general inicial | Selección general inicial por nodos explícitos |
|---|---|---|
| acta_practica.estado_realizacion | 200005 | DOM-004 §32.3: cinco estados de realización |
| acta_practica.modalidad_prevista | 211310 | DOM-004 §32.3: seis modalidades de práctica |
| acta_practica.modalidad_efectiva | 211310 | DOM-004 §32.3: seis modalidades de práctica |
| alumno_acta_practica.estado_participacion | 200007 | DOM-004 §32.1: tres estados de participación efectiva |
| alumno_acta_practica.resultado | 200011 | DOM-004 §32.3: sólo 2000110001, 2000110002 y 2000110003, bajo sus condiciones |
| acta_practica_instructor.funcion_docente | 211401 | DOM-004 §32.3: cinco funciones docentes, reutilizadas en teoría conforme a §31 |
| acta_practica.fechas_realizacion | 222400 | DOM-004 §32.2: sólo 2224000001–0003 y 2224000006–0011 |
| alumno_acta_practica.fechas_participacion | 222401 | DOM-004 §32.1: cinco funciones temporales individuales |
| acta_practica_instructor.fechas_intervencion | 222402 | DOM-004 §32.1: dos funciones temporales docentes |

#### 4.2.4.3. Contrato común y límites por responsabilidad

Para los dieciséis usos: modo=valores_finales, criterio_inclusion=nodos_explicitos y admitir_anclaje=false. Cada selección general inicial enumera los valores finales de la fuente indicada en su fila, sin admitir toda la rama por pertenencia al agrupador. Los intervalos de 222400 designan los códigos explícitos ya enumerados por DOM-004 §32.2; no una regla basada en prefijos o profundidad. Los demás parámetros de selección, política, particularización, disponibilidad, autorización e historia conservan §§4.1.2–4.1.5/4.1.7. No prioridad, propuesta, valor inicial o permiso de arranque impuestos. No registros cargados por estas definiciones.

Los roles hacia Tipo mantienen 0..1 y las colecciones de Fecha mantienen 0..*, según DOM-004 §§31.2/32.4 y sus perfiles. Ausencia permitida de clasificación no demuestra ausencia del hecho, ni evita aportar contenido que resulte necesario en la actuación concreta. No se toma la primera opción para completar datos, no se deriva una modalidad efectiva de la prevista y no se sustituye una selección inválida por un valor aparentemente disponible.

**Teoría.** Estado de actividad, modalidad prevista, modalidad efectiva y función docente conservan finalidades diferentes. Una actividad Finalizada no acredita impartición, asistencia o cumplimiento académico individual. La función docente pertenece a la intervención concreta; no concede Rol, Permiso, capacitación o responsabilidad general sobre todo el Acta. Las Fechas de actividad, participación individual e intervención docente tienen propietarios distintos; no se copian automáticamente de una a otra ni se calculan horas mediante una fórmula universal a partir de un intervalo.

**Prácticas.** ActaPractica conserva el hecho colectivo; AlumnoActaPractica sólo participación efectiva y ActaPracticaInstructor su intervención docente. No crear una participación ficticia para representar previsión, ausencia, no presentación, exención o reconocimiento. El Estado colectivo 200005, el de participación 200007 y el Resultado 200011 son independientes: Finalizada no significa apto; Interrumpida presupone participación material; validada no se transforma en FK o calificación. 2000110004 No presentado y 2000110005 Exento quedan excluidos del resultado de participación efectiva; se conserva su procedencia y el mecanismo responsable que requieran. 2000110003 Pendiente sólo representa una situación evaluativa conocida, no falta de Resultado.

**Modalidades y Fechas.** Las opciones de 211310 sólo se admiten cuando sean pertinentes a la dimensión y contexto conservados; no constituyen un régimen universal completo ni alternativas intercambiables por posición. Previsión, confirmación y realización efectiva se conservan separadas: una Fecha confirmada no demuestra el inicio o fin efectivos. Las Fechas individuales de evaluación, validación o caducidad de efectos usan 222401 cuando procedan; no se duplican desde la realización colectiva. Cada Fecha conserva elemento asociado único, función, precisión, fuente y contexto; no se exige una de cada hoja, unicidad universal por Tipo, la última Fecha o emparejar periodos distintos. Cancelar o finalizar no borra hechos parciales ni equivale a cambiar activo.

Una particularización puede limitar opciones admisibles en su contexto, pero no cambiar su significado, convertir previsión en ejecución, crear cumplimiento o eludir una obligación independiente aplicable. Habilitación de la función, disponibilidad del Tipo, permiso y suficiencia del contexto son comprobaciones distintas. La representación histórica debe recuperar lo realmente utilizado; las opciones o configuraciones actuales no reescriben actuaciones anteriores. Ampliar una lista requiere fundamento y soporte antes de operar; no crea capacidades por dar de alta un Tipo.

#### 4.2.4.4. Aceptación documental y cierre compatible

| Caso | Resultado exigido |
|---|---|
| Modalidad prevista sin hechos efectivos | No copiarla como modalidad efectiva ni acreditar impartición o realización. |
| Actividad teórica Finalizada | No generar asistencia, horas o cumplimiento individual por la etiqueta. |
| Intervención con función Principal o Evaluador | Conservar su alcance docente; no conceder permisos o capacitación por esa selección. |
| Práctica colectiva Realizada con Alumno sin participación efectiva | No fabricar AlumnoActaPractica o un Resultado individual. |
| Participación práctica Finalizada o validada | No convertir automáticamente Estado o validación en apto. |
| Resultado ausente, No presentado o Exento | No completar con Pendiente o crear una participación ficticia; mantener el hecho y procedimiento responsables. |
| Inicio/fin confirmados de práctica | No tratarlos como efectivos sin fundamento del hecho. |
| Evaluación, validación o caducidad individual | Conservar su propietario y alcance; no copiar fechas colectivas o imponer caducidad universal. |
| Fechas de contextos distintos o con precisión parcial | No emparejarlas ni completar componentes desconocidos para calcular una duración ficticia. |
| Cancelación, cambio de activo o nueva particularización | Mantener hechos parciales e interpretación histórica; no modificar resultados anteriores en cascada. |

#### 4.2.5. Usos de convocatoria, resultados parciales y revisión de Examen

**Coordinación compatible — 2026-11-16.** Se incorporan las doce claves ya definidas en DOM-004 §§33.3/34.3/35.3. Sus perfiles corresponden a DC-012, DC-014 y DC-015; el Resultado general ya coordinado en §4.2.2 se conserva sin duplicarlo. Las tablas remiten al catálogo responsable; no nuevas opciones, parámetros, clases, asociaciones o estados de revisión.

#### 4.2.5.1. Convocatoria y participación — DC-012

| UsoTipo.clave | Anclaje general inicial | Selección general inicial por nodos explícitos |
|---|---|---|
| titulo_convocatoria_examen.tipo_convocatoria | 230500 | DOM-004 §33.2: seis hojas iniciales, sólo con fuente y contexto suficientes |
| titulo_convocatoria_examen.estado_convocatoria | 200008 | DOM-004 §33.1: Publicada, Modificada y Anulada |
| alumno_acta_convocatoria.estado_participacion | 200009 | DOM-004 §33.1: En tramitación, Tramitación completada y Retirada |
| alumno_acta_convocatoria.situacion_admision | 200012 | DOM-004 §33.1: Provisional, Definitiva y No admitida |
| titulo_convocatoria_examen.fechas_convocatoria | 230400 | DOM-004 §33.2: 2304000001 y 2304000003–0012; excluida 2304000002 en este uso |
| alumno_acta_convocatoria.fechas_participacion | 222023 | DOM-004 §33.1: diez funciones temporales individuales |

#### 4.2.5.2. Resultados parciales — DC-014

| UsoTipo.clave | Anclaje general inicial | Selección general inicial por nodos explícitos |
|---|---|---|
| alumno_examen_modulo.resultado | 200010 | DOM-004 §34.1: 2000100001/0002; 2000100003 sólo provisional sustentado |
| alumno_examen_materia.resultado | 200010 | DOM-004 §34.1: 2000100001/0002; 2000100003 sólo provisional sustentado |
| alumno_examen_modulo.fechas_resultado | 222800 | DOM-004 §34.2: 2228000001, 2228000003, 2228000004, 2228000008, 2228000009 |
| alumno_examen_materia.fechas_resultado | 222800 | DOM-004 §34.2: 2228000002, 2228000006, 2228000007, 2228000008, 2228000009 |

#### 4.2.5.3. Revisión de Resultados — DC-015

| UsoTipo.clave | Anclaje general inicial | Selección general inicial por nodos explícitos |
|---|---|---|
| revision_resultado_examen.tipo_revision | 230900 | DOM-004 §35.1: cinco naturalezas de actuación, sin efecto favorable inferido |
| revision_resultado_examen.fechas_revision | 222800 | DOM-004 §35.2: 2228000005, 2228000010, 2228000011, 2228000012, 2228000013 |

#### 4.2.5.4. Selección y fronteras de interpretación

Para los doce usos: modo=valores_finales, criterio_inclusion=nodos_explicitos y admitir_anclaje=false. Cada selección general inicial enumera los nodos finales admitidos por su fila; no todos los descendientes del anclaje. Los intervalos sólo identifican códigos enumerados en DOM-004, sin regla de prefijo o profundidad. Cada clave conserva su selección propia aunque comparta anclaje con otro uso. En particular, 222800 no permite unir los subconjuntos de general, módulo, materia y revisión; se mantienen §§4.2.2/4.2.5 y sus propietarios. Las particularizaciones respetan esas responsabilidades y los contratos de §§4.1.2–4.1.5/4.1.7. No prioridad, propuesta, valor inicial, permiso o datos cargados impuestos.

**Convocatoria y participación.** Los roles conservan 0..1 y las colecciones 0..*, según DOM-004 §33.3. La categoría de convocatoria no expresa necesariamente todas sus dimensiones; no otorga competencia jurídica, exención o dispensa. La situación oficial de convocatoria, el seguimiento administrativo individual, la admisión, la intención, la inscripción y la presentación son distintos. Publicada no significa inscripción abierta; admisión Definitiva no demuestra presentación ni superación. Tipo no calcula los Boolean de AlumnoActaConvocatoria ni sustituye sus hechos. En 230400 se excluye la hoja Eximente para este uso, conservando su procedencia y responsabilidad propia. Las Fechas de convocatoria y de participación individual no se copian entre sí.

**Resultados parciales.** Se conservan valoraciones 0..1 y Fechas 0..* de DOM-004 §34.3. apto/no_apto requieren fuente, escala y significado suficientes; no equivalencia automática de aprobado y apto. pendiente sólo representa una valoración expresamente provisional sustentada, nunca ausencia. no_presentado y exento quedan fuera de estas calificaciones sin borrarlos del catálogo. Un resultado de módulo o materia no produce por selección un Resultado general, situación académica final o reconocimiento. La aplicación de conservación de aprobado requiere su actuación y condiciones responsables: clasificar la Fecha de su determinación no ejecuta ese efecto.

**Revisión.** La naturaleza 230900 clasifica la actuación; no expresa resolución, autorización o efecto. Alegación no prueba decisión favorable; Anulación de pregunta no aplica un cálculo automáticamente; Otra rectificación no permite ocultar una naturaleza esencial desconocida. Una petición pendiente no acredita resolución. La revisión registrada con fundamento y efectos sustentados sigue CU-018/DA-017; no se reabre su cobertura funcional por este ajuste de selección. Resolución, aplicación de efecto y finalización pueden corresponder a momentos diferentes. Fechas de revisión pertenecen a RevisionResultadoExamen y no sustituyen el histórico por trasladarlas a un Resultado. La revisión del general mantiene la identidad y evolución del hecho conforme a DC-012; no crea otro examen o participación por seleccionar una categoría.

**Temporalidad y contexto.** Toda Fecha conserva propietario único, función, fuente, precisión y contexto recuperable. No se exige una de cada hoja, unicidad universal por Tipo, orden por código, emparejamiento de periodos distintos o elección automática de la última. Falta de límite no demuestra caducidad indefinida; una regla por número de convocatorias no se convierte artificialmente en Fecha. Fecha de publicación, de valoración, de participación, de revisión y timestamp conservan finalidades diferentes. Un cambio de disponibilidad, Configuracion o catálogo no reescribe la interpretación histórica. Permisos, habilitación, disponibilidad y suficiencia contextual se comprueban por separado; no se selecciona una hoja para salvar un impedimento esencial.

#### 4.2.5.5. Aceptación documental y cierre compatible

| Caso | Resultado exigido |
|---|---|
| Convocatoria Publicada | No inferir apertura de inscripción, competencia jurídica o admisión individual. |
| Admisión Definitiva o tramitación completada | No inferir presentación, calificación o superación. |
| Sin clasificación opcional sustentada | Mantener ausencia cuando sea admisible; no seleccionar la primera hoja o inventar el hecho. |
| Parcial con valoración provisional documentada | Admitir pendiente con su significado y fuente; no hacerlo por dato ausente. |
| No presentación o exención | Conservar su hecho responsable; no registrarlas como calificación obtenida de módulo/materia. |
| Mismo anclaje 222800 para varios propietarios | Resolver el subconjunto del uso concreto, sin unir fechas de general, módulo, materia o revisión. |
| Fecha de determinación de conservación de aprobado | No tratarla como aplicación efectiva de conservación por esa clasificación sola. |
| Alegación pendiente o naturaleza Anulación de pregunta | No afirmar resolución favorable o cambio de puntuación aplicado. |
| Resolución conocida y efecto posterior no acreditado | Conservar la distinción; no fabricar Fecha ni efecto de aplicación. |
| Cambio posterior de opciones o revisión de valoración | Conservar condiciones, hechos y evolución recuperables; no generar otra participación o reconstruir desde la fila actual. |

## 5. Catálogos del perfil

La selección de Tipo depende del uso y de Configuracion efectiva, diferenciada de los permisos. Los códigos siguientes documentan opciones iniciales; no acreditan su carga en la base de datos.

Los usos se indican en las descripciones de las asociaciones y en DOM-004/DC-031.

## 6. Correspondencia y verificación

Contraste documental con `cursos(1).xmi` del 19 de noviembre de 2026: las descripciones de 6 clases, 58 atributos y 13 asociaciones coinciden con las fuentes vigentes. Tipos, multiplicidades y propiedades de las tablas se obtienen de esa exportación. No se ha modificado el modelo por esta transferencia.

Los JPG conservan comprobación visual independiente. El cierre documental no acredita un ERD validado, tablas creadas, controles ejecutados, permisos probados ni persistencia histórica implementada. La asociación tipoFecha de DC-018 está presente en cursos(1).xmi, con propietario Tiempo conforme a la decisión vigente.
