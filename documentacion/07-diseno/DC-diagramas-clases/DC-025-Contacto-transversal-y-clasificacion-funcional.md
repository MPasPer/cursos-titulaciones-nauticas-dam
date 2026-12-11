# DC-025 — Contacto transversal y clasificación funcional

**Descripción:** Define la vista estructural responsable de Direccion, Email y Telefono como mecanismos transversales de contacto y localización, su clasificación funcional obligatoria mediante Tipo y el inventario abierto de elementos asociados actualmente identificados.

**Entrega provisional para revisión del tutor — no definitiva.**

## Índice

1. [Alcance y referencias](#1-alcance-y-referencias)
2. [Clases y atributos](#2-clases-y-atributos)
3. [Asociaciones](#3-asociaciones)
4. [Contratos y restricciones](#4-contratos-y-restricciones)
5. [Catálogos del perfil](#5-catálogos-del-perfil)
6. [Correspondencia y verificación](#6-correspondencia-y-verificación)

| Campo | Valor |
|---|---|
| Identificador | DC-025 |
| Versión | 1.2 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-19 |

## 1. Alcance y referencias

3 clases propias (Direccion, Email, Telefono), 38 atributos y 4 asociaciones del alcance documental. Las clases referenciadas conservan sus perfiles responsables. La definición de este diseño no acredita su implementación.

DC-016 y DC-031 definen clasificación y selección contextual; CU-058/CU-082 el registro y modificación autorizados. Las referencias nominales identifican responsabilidades y no acreditan inclusión de todas sus fichas en la entrega.

## 2. Clases y atributos

### 2.1. Direccion

**Paquete propietario:** Contacto.

> Conserva una dirección postal o localización funcional con identidad propia para un único elemento asociado admitido. Mantiene sus componentes conocidos y exactamente un Tipo funcional principal; la denominación de vía puede clasificarse opcionalmente mediante otro uso de Tipo. Su modificación conserva la identidad y la interpretación de usos anteriores. No acredita residencia, propiedad, coordenadas o disponibilidad y no sustituye LugarPractica, LugarExamen, BuqueBase o Enlace.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| entidad_type | string | 1 | — | ReadOnly |
| entidad_id | long | 1 | — | ReadOnly |
| via | string | 0..1 | — | — |
| numero | string | 0..1 | — | — |
| bloque | string | 0..1 | — | — |
| portal | string | 0..1 | — | — |
| piso | string | 0..1 | — | — |
| puerta | string | 0..1 | — | — |
| codigo_postal | string | 0..1 | — | — |
| localidad | string | 0..1 | — | — |
| provincia | string | 0..1 | — | — |
| pais | string | 0..1 | — | — |
| referencia_localizacion | string | 0..1 | — | — |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### Direccion.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### Direccion.entidad_type

> Discriminador estable del elemento asociado al que pertenece este dato de contacto. Forma con entidad_id una referencia polimórfica obligatoria a un único registro admitido para el mecanismo. No es un Tipo funcional ni una clave foránea convencional; no se cambia para reasignar el contacto.

#### Direccion.entidad_id

> Identificador interno del elemento asociado, interpretado conjuntamente con entidad_type. Debe corresponder a un registro existente y admitido para este mecanismo; no identifica por sí solo una tabla destino ni permite compartir una instancia entre elementos diferentes.

#### Direccion.via

> Nombre conocido de la vía o del acceso que forma parte de la dirección. Se conserva como texto sin inventarlo para localizaciones que carezcan de una vía identificada. No incluye por obligación el tipo de vía, que se clasifica separadamente cuando se conoce.

#### Direccion.numero

> Número o designación de acceso conservado como texto, para admitir letras, intervalos u otras denominaciones reales. No se convierte en un entero ni se inventa un número para completar una dirección.

#### Direccion.bloque

> Identificación del bloque cuando forme parte de la dirección conocida. Su ausencia no se sustituye por una designación ficticia.

#### Direccion.portal

> Identificación del portal o entrada cuando corresponda a la dirección conocida. Se distingue del número de vía y del bloque.

#### Direccion.piso

> Identificación del piso o nivel cuando corresponda a la dirección conocida. Se conserva como texto para admitir denominaciones reales, sin imponer numeración entera.

#### Direccion.puerta

> Identificación de la puerta o unidad interior cuando corresponda a la dirección conocida. No acredita por sí sola residencia o pertenencia real.

#### Direccion.codigo_postal

> Código postal conocido conservado como texto, incluidos ceros iniciales y caracteres admitidos en su ámbito. Para España se comprueba el formato y se consulta una fuente postal adecuada para proponer localidad y provincia editables. Una respuesta no disponible o sin coincidencia no acredita por sí sola inexistencia; la consulta tampoco prueba residencia, titularidad o suficiencia de toda la dirección.

#### Direccion.localidad

> Localidad o población conservada de la dirección. Para España puede proponerse a partir de la consulta del código postal, antes de su cumplimentación, y permanece editable por quien tenga autorización. Si existen varias localidades se ofrece elección, sin escoger la primera. Municipio y población no se equiparan cuando la fuente los distingue; no se deduce de la Empresa o del Usuario.

#### Direccion.provincia

> Provincia, región o división territorial conservada cuando corresponda al ámbito de la dirección. Para España puede proponerse mediante la consulta del código postal y permanece editable por quien tenga autorización. Una modificación manual no se sobrescribe silenciosamente y no se presenta como coincidencia confirmada con la fuente si ya difiere de su respuesta.

#### Direccion.pais

> País conocido de la dirección o localización, conservado como denominación textual en este perfil. No se deduce del idioma, Usuario o Empresa. Una codificación territorial futura requerirá un contrato de catálogo y migración explícitos.

#### Direccion.referencia_localizacion

> Descripción identificable de la ubicación cuando no baste una dirección postal estructurada, por ejemplo acceso, instalación o punto de encuentro. No es un Enlace ni acredita coordenadas, residencia o disponibilidad; debe ser suficiente para la finalidad concreta junto a los demás datos conocidos.

#### Direccion.observaciones

> Anotaciones complementarias de este dato de contacto y de sus límites conocidos. No sustituyen el valor, clasificación, pertenencia o conservación histórica exigibles, ni acreditan verificación o autorización para comunicarse.

#### Direccion.activo

> Disponibilidad operativa de este dato de contacto, inicialmente true. Al desactivarlo se conservan identidad, pertenencia, datos y usos históricos y deja de ofrecerse para nuevos usos ordinarios, salvo consultas específicas autorizadas. No desactiva al elemento asociado, acredita un canal o informa deleted_at.

#### Direccion.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### Direccion.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### Direccion.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.2. Email

**Paquete propietario:** Contacto.

> Conserva una dirección de correo electrónico con identidad propia para un único elemento asociado admitido y exactamente un Tipo funcional principal. Puede coexistir con otros correos del mismo elemento; compartir el valor no fusiona identidades. Mantiene interpretación histórica al modificarse y no sustituye el email de autenticación de Usuario, las preferencias, la verificación o la autorización efectiva de comunicaciones.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| entidad_type | string | 1 | — | ReadOnly |
| entidad_id | long | 1 | — | ReadOnly |
| email | string | 1 | — | — |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### Email.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### Email.entidad_type

> Discriminador estable del elemento asociado al que pertenece este dato de contacto. Forma con entidad_id una referencia polimórfica obligatoria a un único registro admitido para el mecanismo. No es un Tipo funcional ni una clave foránea convencional; no se cambia para reasignar el contacto.

#### Email.entidad_id

> Identificador interno del elemento asociado, interpretado conjuntamente con entidad_type. Debe corresponder a un registro existente y admitido para este mecanismo; no identifica por sí solo una tabla destino ni permite compartir una instancia entre elementos diferentes.

#### Email.email

> Dirección de correo electrónico conservada como dato de contacto del elemento asociado. Se comprueba su formato con el criterio técnico adoptado y su admisibilidad contextual; un formato válido no acredita titularidad, acceso, verificación, consentimiento o éxito de envío. No sustituye ni modifica automáticamente el email de autenticación de Usuario.

#### Email.observaciones

> Anotaciones complementarias de este dato de contacto y de sus límites conocidos. No sustituyen el valor, clasificación, pertenencia o conservación histórica exigibles, ni acreditan verificación o autorización para comunicarse.

#### Email.activo

> Disponibilidad operativa de este dato de contacto, inicialmente true. Al desactivarlo se conservan identidad, pertenencia, datos y usos históricos y deja de ofrecerse para nuevos usos ordinarios, salvo consultas específicas autorizadas. No desactiva al elemento asociado, acredita un canal o informa deleted_at.

#### Email.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### Email.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### Email.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.3. Telefono

**Paquete propietario:** Contacto.

> Conserva un número o destino telefónico y su extensión cuando corresponda, con identidad propia para un único elemento asociado admitido y exactamente un Tipo funcional principal. Permite múltiples contactos y conserva la interpretación de usos anteriores al modificarse. La existencia o clasificación del número no acredita titularidad, capacidad técnica de canal, preferencia o autorización para comunicarse.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| entidad_type | string | 1 | — | ReadOnly |
| entidad_id | long | 1 | — | ReadOnly |
| numero | string | 1 | — | — |
| extension | string | 0..1 | — | — |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### Telefono.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### Telefono.entidad_type

> Discriminador estable del elemento asociado al que pertenece este dato de contacto. Forma con entidad_id una referencia polimórfica obligatoria a un único registro admitido para el mecanismo. No es un Tipo funcional ni una clave foránea convencional; no se cambia para reasignar el contacto.

#### Telefono.entidad_id

> Identificador interno del elemento asociado, interpretado conjuntamente con entidad_type. Debe corresponder a un registro existente y admitido para este mecanismo; no identifica por sí solo una tabla destino ni permite compartir una instancia entre elementos diferentes.

#### Telefono.numero

> Número o destino telefónico conservado como texto, con prefijo y contexto territorial cuando sean necesarios para interpretarlo. Mantiene signos y ceros significativos; no se trata como un entero ni se presupone un país. Su formato no acredita titularidad, disponibilidad, capacidad de un canal o autorización de comunicación.

#### Telefono.extension

> Extensión telefónica conocida cuando sea necesaria para alcanzar el destino. Se conserva separada del número y participa en la comparación contextual cuando corresponda; no se concatena ni se elimina silenciosamente al normalizar.

#### Telefono.observaciones

> Anotaciones complementarias de este dato de contacto y de sus límites conocidos. No sustituyen el valor, clasificación, pertenencia o conservación histórica exigibles, ni acreditan verificación o autorización para comunicarse.

#### Telefono.activo

> Disponibilidad operativa de este dato de contacto, inicialmente true. Al desactivarlo se conservan identidad, pertenencia, datos y usos históricos y deja de ofrecerse para nuevos usos ordinarios, salvo consultas específicas autorizadas. No desactiva al elemento asociado, acredita un canal o informa deleted_at.

#### Telefono.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### Telefono.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### Telefono.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 3. Asociaciones

Cada multiplicidad corresponde a la clase junto a su extremo. Los nombres breves se identifican también por sus extremos para distinguir las asociaciones homónimas.

### 3.1. tipoDireccion — Direccion / Tipo

**Propietario:** Contacto.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Direccion | direcciones_por_tipo | 0..* |
| Tipo | tipo_direccion | 1 |

> Clasifica cada Direccion mediante exactamente un Tipo funcional principal. Grupo inicial de este uso: 140000 — Uso de la dirección; valores iniciales admitidos: 1400000001, 1400000002, 1400000003, 1400000004, 1400000005, 1400000006, 1400000007. La admisión depende del elemento asociado, finalidad y Configuracion; no se determina por prefijo o nivel fijo. Un Tipo puede clasificar cero o múltiples instancias. La categoría principal no impone unicidad, preferencia, verificación o autorización de comunicación.

### 3.2. tipoVia — Direccion / Tipo

**Propietario:** Contacto.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Direccion | direcciones_por_tipo_via | 0..* |
| Tipo | tipo_via | 0..1 |

> Clasifica opcionalmente la denominación de vía de una Direccion cuando esté conocida y sea aplicable. Grupo inicial: 140100 — Denominación de vía; valores iniciales admitidos: 1401000001, 1401000002, 1401000003, 1401000004, 1401000005, 1401000006, 1401000007, 1401000008. Este uso no sustituye la clasificación funcional principal ni obliga a tener vía, número o una estructura postal universal. La pertenencia al grupo se resuelve por el uso y reglas contextuales, no por un nivel fijo o prefijo.

### 3.3. tipoEmail — Email / Tipo

**Propietario:** Contacto.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Email | emails_por_tipo | 0..* |
| Tipo | tipo_email | 1 |

> Clasifica cada Email mediante exactamente un Tipo funcional principal. Grupo inicial de este uso: 130000 — Uso del email; valores iniciales admitidos: 1300000001, 1300000002, 1300000003, 1300000004, 1300000005, 1300000006. La admisión depende del elemento asociado, finalidad y Configuracion; no se determina por prefijo o nivel fijo. Un Tipo puede clasificar cero o múltiples instancias. La categoría principal no impone unicidad, preferencia, verificación o autorización de comunicación.

### 3.4. tipoTelefono — Telefono / Tipo

**Propietario:** Contacto.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Telefono | telefonos_por_tipo | 0..* |
| Tipo | tipo_telefono | 1 |

> Clasifica cada Telefono mediante exactamente un Tipo funcional principal. Grupo inicial de este uso: 130100 — Uso del teléfono; valores iniciales admitidos: 1301000001, 1301000002, 1301000003, 1301000004, 1301000005, 1301000006. La admisión depende del elemento asociado, finalidad y Configuracion; no se determina por prefijo o nivel fijo. Un Tipo puede clasificar cero o múltiples instancias. La categoría principal no impone unicidad, preferencia, verificación o autorización de comunicación.

## 4. Contratos y restricciones

### 4.1. Integridad, modificación e histórico

1. Cada contacto pertenece a un único elemento existente admitido para su mecanismo. entidad_type/entidad_id son obligatorios conjuntamente e inmutables tras el alta. Adoptado para este perfil el mecanismo polimórfico recuperado y adaptado del histórico, conforme a NOM-003; no son FK convencionales hacia varias tablas. El registro lógico de discriminadores estables está definido en §4.3; implementar y comprobar su resolución y validación de existencia antes de persistencia ejecutable.
2. Se mantiene exactamente un Tipo funcional principal, con grupos de DOM-004 §25 y reglas de DC-031. Disponibilidad de un nodo no acredita selección universal. El Tipo de vía es una segunda función opcional propia de Direccion; no convierte un contacto en dos clasificaciones principales.
3. Los componentes postales de Direccion son opcionales individualmente: el contrato del contexto exige un conjunto suficiente. Debe existir al menos un contenido sustantivo entre via y referencia_localizacion, más los componentes que el uso requiera. Observaciones o sólo provincia/país no sustituyen una localización. Una dirección postal para un trámite puede exigir vía, localidad, código postal y país; una ubicación funcional puede tener otra suficiencia. No registro vacío ni estructura nacional universal.
4. Email.email y Telefono.numero son obligatorios y no pueden quedar en blanco. Su formato se valida con la política técnica elegida; no inventar un formato universal o comprobación externa en esta fase. Conservar el valor aportado y limitar normalización a lo expresamente seguro. No convertir todo email a minúsculas sin distinguir sus componentes; no eliminar prefijo, ceros o extensión del teléfono.
5. La comparación de equivalencia se realiza en el mismo elemento, mecanismo, Tipo, valores y condiciones pertinentes. Compartir valor entre elementos distintos es legítimo cuando el contexto lo admite y no justifica fusión. No UK global por email, número, dirección, elemento/Tipo o condición de principal. La detección de equivalencia debe contemplar diferencias significativas y revalidación antes de crear/modificar.
6. activo=true al alta; false retira disponibilidad ordinaria y conserva identidad/histórico. No cascadas a Persona, Usuario, Empresa, Centro u otros registros. deleted_at no se informa al desactivar ni habilita borrado funcional de evidencia. Categoría Tipo denominada principal no se sincroniza automáticamente con preferencias.
7. No se recuperan es_principal, verificado o permite_notificaciones como banderas universales de este perfil. Principal/preferente depende de función y proceso; verificar exige alcance/evidencia y mantenerlo exige un objetivo responsable; la autorización de comunicación considera preferencias, contexto y capacidades. Añadirlos más adelante requiere una responsabilidad y regla expresas, no un checkbox por copia. La ausencia no equivale a verificado o autorizado.
8. CU-058 conserva Gestor para registro; CU-082 mantiene Usuario para modificación, incluyendo Gestor/Alumno/Instructor bajo autorización efectiva. Este detalle no amplía permisos por propietario o papel, ni concede consulta de Auditoria, reservada al Administrador del Sistema.
9. La modificación autorizada mantiene la misma identidad, mecanismo y elemento asociado. Se conservan valores y clasificación anteriores cuando sean necesarios para interpretar usos, más actor, actuación y contexto exigibles. No aplicar a estos contactos la inmutabilidad del valor temporal de Fecha o crear otra identidad automáticamente en cada edición: CU-082 permite cambiar la misma instancia.
10. Antes de ejecutar modificaciones se debe construir/verificar un histórico auxiliar por mecanismo, con identidad y versión por contacto, referencia al mismo registro, instantánea de datos/Tipo/activo, actuación y actor cuando exista, y contexto temporal suficiente. Las comunicaciones/documentos conservados referenciarán versión o instantánea del destino efectivamente usado cuando se necesite; un enlace sólo a la fila mutable no preserva ese dato. Auditoria y updated_at no sustituyen ese histórico.
11. No se crean clases de historial por analogía en esta vista. Las estructuras técnicas de versiones y restricciones se completan en datos; conservar una versión no implica una nueva Persona, otro contacto o un nuevo propietario. No reescribir destinos históricos o comunicaciones al modificar contacto; tampoco sincronizar Usuario.email automáticamente.
12. La equivalencia, confirmación y revalidación de CU-082 se mantienen antes de aplicar; si hubo cambio relevante no reutilizar confirmación previa. Conservar resultado real y sus límites: ni éxito íntegro con histórico incompleto ni rollback/reintento supuestos. Definir concurrencia y conservación conjunta antes de escrituras ejecutables.
13. No métodos UML, getters/setters o CRUD automáticos por importar el histórico. El formateo y validadores se ubicarán en responsabilidades de implementación justificadas. No mensajes, geocodificación, OTP, proveedor o canal materializados por guardar contacto.
14. El mapeo lógico prevé id y campos comunes, referencia polimórfica e índices según consulta, FK de clasificación y tipo de vía opcional. No duplicar en UML las asociaciones con escalares *_id. Los discriminadores lógicos se fijan en §4.3; tipo SQL, longitudes, cotejamiento, índices, restricciones y aplicación técnica del registro se concretan con el motor y patrones reales, no con Unique de colección. La carga de los catálogos y usos no se ejecuta por definirlos.

### 4.2. Ayuda por código postal de España

1. En el formulario, identificar el país aplicable y presentar **código postal → localidad/población → provincia**. La secuencia de pantalla no depende del orden de atributos en el Model Explorer. La ayuda automática se aplica cuando el país es España conocido; no se deduce ese país de la Empresa, Usuario o número introducido. Para otros países se conserva el tratamiento contextual existente.
2. Para España, tratar el código como texto de cinco cifras, preservando ceros iniciales. Comprobar formato antes de consultar. Cumplir el patrón no acredita que exista o corresponda a una localidad. Consultar el código exacto en una fuente apropiada y comprobar correspondencia de país/código; no aceptar una sugerencia aproximada de otro código como validación.
3. Si se obtiene una única correspondencia suficiente, proponer localidad y provincia. Si hay varias localidades válidas, presentar opciones y permitir elección; no seleccionar silenciosamente la primera. Si sólo se conoce municipio u otra unidad, mostrar su alcance real sin declararlo población concreta. La respuesta puede completar sólo los campos que respalde.
4. Localidad y provincia permanecen editables bajo los permisos actuales; la propuesta no impone un bloqueo. No sobrescribir una edición manual o datos previos al recibir una respuesta tardía. Si se cambia país/código mientras la consulta sigue pendiente, descartar la respuesta obsoleta. Si cambia el código después de rellenar los campos, volver a comprobar y señalar la correspondencia pendiente sin mantener una confirmación del código anterior.
5. Distinguir formato incorrecto, coincidencia encontrada, varias opciones, ausencia de coincidencias, fuente no disponible y discrepancia manual. Una ausencia de coincidencias o fallo de red no demuestra por sí sola inexistencia. Permitir cumplimentación manual sin bloqueo provocado únicamente por indisponibilidad del servicio; las reglas esenciales del trámite siguen vigentes. No afirmar validación completa cuando sólo se conoce el formato o se ha editado la propuesta.
6. Una modificación manual se conserva como dato elegido, aunque difiera de la propuesta; se informa la discrepancia cuando sea relevante, sin revertirla automáticamente. La comprobación de existencia del código y la correspondencia de la terna código/localidad/provincia son verificaciones distintas. Ninguna acredita residencia, titularidad, entrega o geocodificación.
7. La consulta se configura como ayuda de implementación, no como una nueva Class, un permiso o un método UML automático. Se mantienen 38 atributos y cuatro asociaciones. Fuente, instante y alcance de la consulta, candidatos propuestos y selección/edición se registrarán en el contexto técnico de la actuación cuando sea exigible, sin convertirlos en campos funcionales universales o perder la instantánea histórica de la dirección.
8. Antes de implementar, seleccionar proveedor y contrato de consulta con cobertura, actualización, acceso, condiciones y límites conocidos. Consulta mínima por país/código; no enviar nombre, identificación personal o dirección completa para esta ayuda. No copiar datos masivamente o automatizar un buscador humano como si fuese una API autorizada. Una prueba de conexión no acredita cobertura completa ni un acuerdo de disponibilidad.

**Criterios de comprobación futuros de esta ayuda:** CP español con cero inicial, formato incorrecto, código exacto frente a coincidencia aproximada, única/múltiples localidades, municipio sin población, sin coincidencias, caída/timeout, cambio de país/CP durante la consulta, edición manual antes/después de la respuesta y conservación histórica. No pruebas ejecutadas.

### 4.3. Registro de elementos asociados

#### Registro inicial por mecanismo

| Elemento asociado | Valor lógico estable | Direccion | Email | Telefono |
|---|---|---|---|---|
| Persona | persona | Admitido | Admitido | Admitido |
| Empresa | empresa | Admitido | Admitido | Admitido |
| Centro | centro | Admitido | Admitido | Admitido |
| LugarExamen | lugar_examen | Admitido | Admitido | Admitido |
| LugarPractica | lugar_practica | Admitido | Admitido | Admitido |
| BuqueBase | buque_base | Admitido | No admitido inicialmente | No admitido inicialmente |
| Vehiculo | vehiculo | Admitido | No admitido inicialmente | No admitido inicialmente |
| Remolque | remolque | Admitido | No admitido inicialmente | No admitido inicialmente |
| Desplazamiento | desplazamiento | Admitido | No admitido inicialmente | No admitido inicialmente |
| EventoCalendario | evento_calendario | Admitido | No admitido inicialmente | No admitido inicialmente |
| Buque | buque | No admitido inicialmente | No admitido inicialmente | Admitido |

Los valores lógicos son discriminadores estables del registro, no códigos de Tipo, nombres de tabla, nombres de clase resueltos dinámicamente o opciones libres de un formulario. El usuario identifica el elemento por su nombre funcional; el sistema obtiene el discriminador del contexto permitido. La decisión de persistencia polimórfica ya adoptada no se reabre; este registro no fija ORM, motor, tabla o índice.

La pertenencia a Persona se reutiliza desde Alumno e Instructor; no registrar otra propiedad de contacto por esos papeles. PersonaContacto identifica un vínculo y no es propietario de medios personales. La admisión en un mecanismo no se propaga a los otros: Buque admite Telefono, pero no se habilitan Direccion o Email por analogía.

Una ampliación requiere clase y finalidad justificadas, fuente responsable, pertenencia, ámbito, selección e histórico definidos; después se añade expresamente la pareja mecanismo/elemento. No habilitar un nombre recibido en una petición o un prefijo de código como admisión suficiente. No renombrar un discriminador en uso sin correspondencia conservada y tratamiento específico de los datos anteriores.

#### Identificación y resolución

1. entidad_type y entidad_id forman juntos una referencia obligatoria a exactamente un registro de una clase admitida para el mecanismo. Ninguno por separado identifica el elemento; tampoco el nombre visible o un número que coincida en distintas clases.
2. Resolver únicamente contra el registro de admisión del mecanismo. Discriminador desconocido, combinación no admitida, referencia ausente, inexistente o ambigua impiden la propuesta; no probar otras clases hasta encontrar el mismo id ni construir destinos desde texto libre.
3. Una referencia existente no concede autorización. Antes de consultar o escribir se comprueba el alcance real de esa actuación sobre el elemento y sus datos. No se presupone una Empresa propietaria universal o acceso entre Empresas por coincidir el mecanismo.
4. La creación ordinaria utiliza elementos disponibles para esa actuación y revalida referencia, mecanismo, Tipo, datos, equivalencia y autorización antes de crear. Un contexto específico de importación o histórico conserva reglas propias: no reactivar registros automáticamente para admitirlos.
5. El par se fija al crear la instancia. Modificar sus valores para transferirla a otro elemento está fuera de la modificación del contacto: otra pertenencia requiere otra instancia y actuación responsable. El mismo valor de correo, teléfono o dirección puede existir en instancias de elementos distintos sin compartir propiedad.
6. Desactivar o eliminar lógicamente un elemento no reasigna, cambia o borra en cascada sus contactos por este contrato. La recuperación histórica conserva identidad y significado de la referencia según autorización y conservación aplicables; el filtro de disponibilidad ordinaria no convierte el hecho histórico en referencia a otro propietario.

#### Equivalencia y revalidación

La comparación comienza por la identidad conjunta del elemento y el mecanismo. Tipo funcional, valores y condiciones pertinentes completan la equivalencia; no clave única global del valor o de elemento/Tipo. Principal no limita por sí solo cuántas instancias existen. Si aparece un equivalente completo o cambia el contexto durante la propuesta, revalidar antes de persistir, conservando la salida funcional de Registrar un dato de contacto. El mecanismo técnico de concurrencia se cerrará en el diseño de datos y operaciones; esta regla no acredita una transacción o validador ejecutado.

#### Casos de aceptación para la fase ejecutable

| Caso | Resultado exigido |
|---|---|
| Mismo identificador numérico existente en Persona y Empresa | Resolver sólo la clase indicada por el discriminador admitido; no equivalencia por número. |
| Discriminador desconocido o referencia incompleta | Impedir la propuesta sin búsqueda de otra clase o destino ficticio. |
| Email atribuido directamente a Buque | No admitido por el registro inicial; no crear una capacidad por analogía. |
| Telefono de Buque o Direccion de BuqueBase | Pareja admitida; aún requiere existencia, alcance, Tipo, datos y condiciones suficientes. |
| Mismo correo en Persona y Empresa | Instancias diferentes pueden ser admisibles; no compartir la propiedad ni imponer unicidad global. |
| Cambio de propietario mediante edición de entidad_type/entidad_id | Impedir reasignación de la misma instancia. |
| Elemento inactivo en selección ordinaria frente a una consulta histórica autorizada | Aplicar reglas del contexto sin reactivar ni perder referencias históricas. |
| Equivalente o cambio esencial surgido antes del alta | Revalidar y no crear con la propuesta anterior sin sustento. |

Casos documentados, todavía no ejecutados. El cierre documental no acredita carga del registro, resolución técnica, permisos, pruebas o integración postal. Los valores históricos que no coincidan con este registro requerirán correspondencia explícita en su importación, sin aceptación silenciosa de alias.

## 5. Catálogos del perfil

La selección de Tipo depende del uso y de Configuracion efectiva, diferenciada de los permisos. Los códigos siguientes documentan opciones iniciales; no acreditan su carga en la base de datos.

Los usos se indican en las descripciones de las asociaciones y en DOM-004/DC-031.

## 6. Correspondencia y verificación

Contraste documental con `cursos.xmi` del 19 de noviembre de 2026: las descripciones de 3 clases, 38 atributos y 4 asociaciones coinciden con las fuentes vigentes. Tipos, multiplicidades y propiedades de las tablas se obtienen de esa exportación. No se ha modificado el modelo por esta transferencia.

Los JPG conservan comprobación visual independiente. El cierre documental no acredita un ERD validado, tablas creadas, controles ejecutados, permisos probados ni persistencia histórica implementada. La clasificación tipoFecha de DC-018 está comprobada en cursos(1).xmi, con propietario Tiempo conforme a la decisión vigente.
