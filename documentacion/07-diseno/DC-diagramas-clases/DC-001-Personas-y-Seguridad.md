# DC-001 — Personas y seguridad

**Versión:** 1.1 · **Estado:** Consolidado · **Edición documental:** 2026-11-19

**Autor:** Miguel Ángel Pastora Pereila

## Índice

- [1. Objeto y alcance](#1-objeto-y-alcance)
- [2. Paquetes y clases](#2-paquetes-y-clases)
- [3. Generalizaciones](#3-generalizaciones)
- [4. Perfiles de clases y atributos](#4-perfiles-de-clases-y-atributos)
- [5. Asociaciones y descripciones](#5-asociaciones-y-descripciones)
- [6. Origen, ámbito y vigencia](#6-origen-ámbito-y-vigencia)
- [7. Contactos personales](#7-contactos-personales)
- [8. Persistencia lógica e integridad](#8-persistencia-lógica-e-integridad)
- [9. Validación](#9-validación)
- [10. Clasificaciones iniciales](#10-clasificaciones-iniciales)
- [11. Disponibilidad y alcance documental](#11-disponibilidad-y-alcance-documental)

## 1. Objeto y alcance

`DC-001 — Personas y seguridad` constituye la primera vista estructural activa de la familia `DC`.

Su finalidad es representar de forma suficientemente pequeña pero significativa:

* la identidad personal común mediante `Persona`;
* las especializaciones estables `Alumno` e `Instructor`;
* la separación entre identidad personal e identidad de acceso mediante `Usuario`;
* la asignación de Roles mediante `UsuarioRol`;
* la asignación de Permisos mediante `PermisoRol`;
* y las multiplicidades estructurales necesarias para interpretar estas responsabilidades.

Esta primera vista se utilizará además para validar en la práctica `DC-000` antes de ampliar sistemáticamente la familia de diagramas de clases.

### 1.1. Incluido

La vista utilizará el contenedor técnico `Clases` en Visual Paradigm 17 para reunir los paquetes conceptuales del modelo estructural y mantenerlos separados de diagramas, actores y otros artefactos UML. `Clases` no constituye un paquete conceptual del dominio ni altera la propiedad conceptual definida por D8.

Dentro de `Clases`, la vista incluirá los elementos UML siguientes:

**Paquete `Personas`**

* `Persona`;
* `Alumno`;
* `Instructor`.

**Paquete `Seguridad`**

* `Usuario`;
* `Rol`;
* `Permiso`;
* `UsuarioRol`;
* `PermisoRol`.

También mostrará:

* las generalizaciones de Persona;
* la asociación opcional `Persona`–`Usuario`;
* las asociaciones que materializan `UsuarioRol`;
* las asociaciones que materializan `PermisoRol`;
* y sus multiplicidades conceptuales.

### 1.2. Fuera de alcance

La vista inicial no incorporaba atributos ni operaciones. Para la ampliación actual sólo se prepara el bloque de atributos de §15. Continúan fuera de alcance:

* operaciones;
* credenciales concretas;
* mecanismos de autenticación técnica;
* sesiones;
* `Auditoria`;
* `Fecha`;
* `Tipo`;
* asociaciones transversales de contacto;
* asignaciones de funciones académicas;
* tablas, PK, FK, índices o constraints;
* clases técnicas, servicios, controladores o repositorios.

La omisión visual de estos elementos no elimina sus responsabilidades del modelo global.

## 2. Paquetes y clases

### 2.1. Contenedor técnico `Clases`

En Visual Paradigm 17, los paquetes conceptuales de esta vista se ubicarán dentro del paquete técnico `Clases`.

`Clases` se utiliza exclusivamente para organizar el Model Explorer y separar los elementos estructurales del modelo respecto de diagramas, actores y otros artefactos UML. No introduce una responsabilidad del dominio, no modifica la semántica de los paquetes conceptuales y no sustituye la organización definida por D8.

Por tanto, las ubicaciones físicas de esta vista serán:

* `Clases::Personas`;
* `Clases::Seguridad`.

A efectos conceptuales, `Personas` y `Seguridad` continúan siendo paquetes raíz del modelo de clases.

### 2.2. Paquete `Personas`

Propietario de:

* `Persona`;
* `Alumno`;
* `Instructor`.

`Persona` representa la identidad personal común. `Alumno` e `Instructor` representan especializaciones estables de Persona.

### 2.3. Paquete `Seguridad`

Propietario de:

* `Usuario`;
* `Rol`;
* `Permiso`;
* `UsuarioRol`;
* `PermisoRol`.

`Usuario` representa identidad de acceso y se mantiene diferenciado de Persona. `Rol` y `Permiso` pertenecen exclusivamente al ámbito de autorización. `UsuarioRol` y `PermisoRol` conservan responsabilidades propias de las asignaciones.

## 3. Generalizaciones

Se representarán exactamente dos generalizaciones:

`Persona <|-- Alumno`

`Persona <|-- Instructor`

No se marcará `Persona` como abstracta. El dominio permite que exista una Persona sin que deba ser necesariamente Alumno o Instructor.

No se crearán especializaciones adicionales para funciones contextuales.

## 4. Perfiles de clases y atributos

El perfil comprende ocho clases y 73 atributos propios. Las propiedades comunes heredadas no se redeclaran en las especializaciones. Los campos físicos de cada fila se concretan en el modelo de datos.

### Persona

> Representa a una persona física identificada dentro del dominio y concentra la información personal común. Puede existir sin ser Alumno o Instructor y sin disponer de Usuario.

| Atributo | Tipo | Multiplicidad |
| --- | --- | --- |
| id | long | 1 |
| numero_documento | string | 1 |
| nombre | string | 1 |
| primer_apellido | string | 1 |
| segundo_apellido | string | 0..1 |
| fechas_personales | Fecha | 0..* |
| direcciones | Direccion | 0..* |
| emails | Email | 0..* |
| telefonos | Telefono | 0..* |
| observaciones | string | 0..1 |
| activo | boolean | 1 |
| created_at | datetime | 1 |
| updated_at | datetime | 1 |
| deleted_at | datetime | 0..1 |

**Persona.id**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

- **ReadOnly:** marcar.
- **Identificación:** marcar.

**Persona.numero_documento**

> Número del documento identificativo principal de Persona, conservado como texto para mantener letras y ceros iniciales. Junto con el Tipo de documento identifica de forma única a Persona en el Sistema, también entre registros inactivos o eliminados lógicamente. Su formato, normalización y, cuando proceda, letra o dígito de control se validan según el Tipo aplicable antes de aceptar el dato; no sustituye el identificador interno ni almacena la imagen o evidencia del documento.

**Persona.nombre**

> Nombre personal de la Persona física, conservado como información común de su identidad. Es obligatorio en la ficha personal completa de este primer bloque de detalle y debe contener un valor informado; no constituye por sí solo prueba de identidad ni identificador único.

**Persona.primer_apellido**

> Primer apellido de la Persona física. Es obligatorio y debe estar informado. Se conserva en Persona sin duplicarlo en Alumno, Instructor o Usuario; no constituye por sí solo prueba de identidad ni identificador único.

**Persona.segundo_apellido**

> Segundo apellido de la Persona física cuando forme parte de la información personal admitida. Es opcional e independiente de la existencia de especialización o cuenta de Usuario; no se exige para todas las estructuras de nombre personal.

**Persona.fechas_personales**

> Colección derivada de las Fechas funcionales asociadas a esta instancia de Persona, para hechos personales como nacimiento o alta personal. Cada Fecha pertenece a un único elemento y tiene un Tipo que identifica el significado; pueden coexistir varias del mismo Tipo para hechos distintos. La colección no es una columna ni una FK por cada significado y no se modifica como un atributo escalar. Grupo Tipo inicial de las Fechas de esta colección: 222200 — Fechas personales. Valores iniciales admitidos: 2222000001, 2222000002, 2222000003. No se exige crear una Fecha de cada Tipo ni se admiten timestamps técnicos por esta clasificación.

- **Único:** marcar.
- **Derivado:** marcar.
- **ReadOnly:** marcar.

**Persona.direcciones**

> Colección derivada de Direcciones cuyo único elemento asociado es esta Persona, reutilizadas en sus diferentes papeles y vínculos sin duplicar la identidad personal. Cada Direccion conserva su Tipo funcional principal según el uso 140000, padre 100, y los datos de localización pertinentes. Opciones iniciales del uso: 1400000001 Principal; 1400000002 Fiscal; 1400000003 Comercial; 1400000004 Envío; 1400000005 Residencia; 1400000006 Centro de formación; 1400000007 Puerto de amarre. Sólo se admiten las opciones adecuadas al contexto de Persona; pertenecer al grupo no autoriza su selección universal. Puede haber varias direcciones de la misma función cuando su contexto lo admita; no se copian a Alumno, Instructor o entidades para las que actúe como contacto. No impone una dirección obligatoria, preferida por defecto o única por Tipo.

- **Único:** marcar.
- **Derivado:** marcar.
- **ReadOnly:** marcar.

**Persona.emails**

> Colección derivada de Email cuyo único elemento asociado es esta Persona. Cada Email tiene exactamente un Tipo funcional principal según el uso 130000, padre 100. Opciones iniciales: 1300000001 Principal; 1300000002 Personal; 1300000003 Profesional; 1300000004 Académico; 1300000005 Notificaciones; 1300000006 Facturación, según admisión contextual. Pueden coexistir varios correos de la misma función. Los vínculos de persona de contacto podrán utilizar referencias a estos medios sin copiarlos o cambiar su pertenencia. No se sincroniza automáticamente Usuario.email ni se acredita autorización, preferencia efectiva o éxito de comunicación por conservar el dato.

- **Único:** marcar.
- **Derivado:** marcar.
- **ReadOnly:** marcar.

**Persona.telefonos**

> Colección derivada de Telefono cuyo único elemento asociado es esta Persona. Permite conservar varios números y extensiones, incluso del mismo Tipo funcional principal del uso 130100, padre 100, según sus valores y contexto. Opciones iniciales: 1301000001 Principal; 1301000002 Móvil; 1301000003 Fijo; 1301000004 Oficina; 1301000005 Emergencia; 1301000006 Fax, según admisión contextual. Se reutilizan desde las actuaciones y vínculos pertinentes sin otro teléfono escalar por puesto o copia a Empresa, Centro, Alumno o Instructor. Un número registrado no acredita titularidad, capacidad de canal, disponibilidad o autorización para contactar; Principal no obliga a un número único o preferido por defecto.

- **Único:** marcar.
- **Derivado:** marcar.
- **ReadOnly:** marcar.

**Persona.observaciones**

> Anotación complementaria de información personal común de la Persona, cuando sea pertinente y esté admitida. No sustituye identificación estructurada, contactos, documentación, datos académicos o docentes, fundamento de una actuación ni histórico funcional.

**Persona.activo**

> Indica la disponibilidad operativa de la Persona. Se inicializa a verdadero al crearla. Las consultas, informes y documentos ordinarios excluyen Personas inactivas; su consulta expresa y la conservación de referencias en documentación histórica mantienen el acceso que corresponda. Su desactivación conserva la identidad, los datos, las relaciones y el histórico; no elimina el registro ni desactiva por sí sola Usuario, Alumno, Instructor o participaciones. No sustituye autorización, vigencia o estados funcionales específicos.

- **Initial value:** true.

**Persona.created_at**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

- **ReadOnly:** marcar.

**Persona.updated_at**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Persona.deleted_at**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.
### Alumno

> Especialización de Persona que representa la condición y responsabilidades propias del alumno dentro del dominio académico, sin duplicar la identidad personal común.

**Propietario:** Clases::Personas::Alumno.

| Atributo | Tipo lógico | Multiplicidad | Valor inicial literal | Modificadores adicionales |
| --- | --- | --- | --- | --- |
| observaciones_academicas | String | 0..1 | sin valor | ninguno |
| codigo_alumno | String | 0..1 | sin valor | ninguno |
| activo | Boolean | 1 | true | ninguno |
| fechas_academicas | Fecha | 0..* | sin valor | derived, readOnly, Unique de colección |

**Descripción de Alumno.observaciones_academicas:**

> Anotación complementaria de información académica propia de la condición de Alumno, cuando sea pertinente y esté admitida. No duplica la información personal común de Persona ni sustituye matrículas, resultados, requisitos, evidencias o histórico académico estructurado.

**Descripción de Alumno.codigo_alumno:**

> Referencia opcional de la ficha de Alumno, distinta de la identidad interna heredada de Persona. Si se informa debe identificar una única ficha académica dentro del Sistema, incluidos los registros inactivos. Su ausencia no impide constituir la condición de Alumno mediante una incorporación válida.

**Descripción de Alumno.activo:**

**Propiedad propia privada de Alumno, distinta de Persona::activo.** Sin redefinición de la propiedad de Persona.

> Indica la disponibilidad operativa de la condición académica de Alumno y se inicializa a verdadero. Puede desactivarse sin desactivar Persona, Instructor o Usuario. Conserva la ficha, sus participaciones y el histórico; no equivale a anular matrículas o resultados ni acredita que una incorporación concreta sea admisible.

**Descripción de Alumno.fechas_academicas:**

> Colección derivada de las Fechas funcionales asociadas a esta instancia de Alumno, para hechos propios de la condición académica, distintos de las Fechas de cada matrícula. Cada Fecha pertenece a un único elemento y tiene un Tipo que identifica el significado; pueden coexistir varias del mismo Tipo para hechos distintos. La colección no es una columna ni una FK por cada significado y no se modifica como un atributo escalar. Grupo Tipo inicial de las Fechas de esta colección: 222201 — Fechas de la ficha de Alumno. Valores iniciales admitidos: 2222010001, 2222010002, 2222010003. No se exige crear una Fecha de cada Tipo ni se admiten timestamps técnicos por esta clasificación.

Los datos comunes de Persona son heredados; no recrearlos aquí. La disponibilidad propia y los timestamps físicos de la extensión se mapean según §8.
### Instructor

> Especialización de Persona que representa la función profesional formativa y la información específica necesaria para determinar su capacitación y participación en actividades, sin duplicar la identidad personal común.

**Propietario:** Clases::Personas::Instructor.

| Atributo | Tipo lógico | Multiplicidad | Valor inicial literal | Modificadores adicionales |
| --- | --- | --- | --- | --- |
| observaciones_docentes | String | 0..1 | sin valor | ninguno |
| codigo_instructor | String | 0..1 | sin valor | ninguno |
| activo | Boolean | 1 | true | ninguno |
| fechas_docentes | Fecha | 0..* | sin valor | derived, readOnly, Unique de colección |

**Descripción de Instructor.observaciones_docentes:**

> Anotación complementaria de información docente propia de la condición de Instructor, cuando sea pertinente y esté admitida. No duplica la información personal común de Persona ni sustituye capacitación, acreditaciones, asignaciones, requisitos, evidencias o histórico docente estructurado.

**Descripción de Instructor.codigo_instructor:**

> Referencia opcional de la ficha de Instructor, distinta de la identidad interna heredada de Persona. Si se informa debe identificar una única ficha docente dentro del Sistema, incluidos los registros inactivos. No acredita capacitación ni sustituye documentos, requisitos o asignaciones.

**Descripción de Instructor.activo:**

**Propiedad propia privada de Instructor, distinta de Persona::activo.** Sin redefinición de la propiedad de Persona.

> Indica la disponibilidad operativa de la condición de Instructor y se inicializa a verdadero. Puede desactivarse sin desactivar Persona, Alumno o Usuario. Conserva la ficha, sus intervenciones y el histórico; no anula actuaciones previas ni sustituye las condiciones de capacitación y participación exigibles.

**Descripción de Instructor.fechas_docentes:**

> Colección derivada de las Fechas funcionales asociadas a esta instancia de Instructor, para hechos propios de la condición docente, distintos de las Fechas de cada intervención. Cada Fecha pertenece a un único elemento y tiene un Tipo que identifica el significado; pueden coexistir varias del mismo Tipo para hechos distintos. La colección no es una columna ni una FK por cada significado y no se modifica como un atributo escalar. Grupo Tipo inicial de las Fechas de esta colección: 222700 — Fechas de la ficha de Instructor. Valores iniciales admitidos: 2227000001, 2227000002, 2227000007. No se exige crear una Fecha de cada Tipo ni se admiten timestamps técnicos por esta clasificación.

Los datos comunes de Persona son heredados; no recrearlos aquí. La disponibilidad propia y los timestamps físicos de la extensión se mapean según §8.
### Usuario

> Representa una identidad de acceso y actuación dentro del Sistema. Se mantiene conceptualmente separado de Persona y puede existir sin Persona asociada cuando corresponda a una identidad técnica o de sistema. Todo Usuario debe disponer de al menos un Rol válido mediante UsuarioRol.

**Propietario:** Clases::Seguridad::Usuario.

| Atributo | Tipo lógico | Multiplicidad | Valor inicial literal | Modificadores adicionales |
| --- | --- | --- | --- | --- |
| username | String | 0..1 | sin valor | ninguno |
| email | String | 0..1 | sin valor | ninguno |
| es_sistema | Boolean | 1 | false | ninguno |
| observaciones | String | 0..1 | sin valor | ninguno |
| activo | Boolean | 1 | true | ninguno |
| id | Long | 1 | sin valor | readOnly, isID |
| created_at | DateTime | 1 | sin valor | readOnly |
| updated_at | DateTime | 1 | sin valor | ninguno |
| deleted_at | DateTime | 0..1 | sin valor | ninguno |
| password_hash | String | 1 | sin valor | ninguno |
| ultimo_acceso_at | DateTime | 0..1 | sin valor | ninguno |
| email_verificado_at | DateTime | 0..1 | sin valor | ninguno |
| intentos_fallidos | Integer | 1 | 0 | ninguno |
| bloqueado_hasta | DateTime | 0..1 | sin valor | ninguno |
| fechas_acceso | Fecha | 0..* | sin valor | derived, readOnly, Unique de colección |

**Descripción de Usuario.username:**

> Nombre de acceso opcional de la identidad Usuario. Cuando se informa, identifica una única cuenta en el Sistema, incluso si está inactiva. No procede del nombre de Persona ni determina Roles o Permisos. En este diseño inicial debe conservarse al menos username o email, sin aceptar un identificador ambiguo como prueba de autenticación.

**Descripción de Usuario.email:**

> Dirección de correo opcional utilizada como identificador de acceso de la cuenta Usuario. Cuando se informa, identifica una única cuenta en el Sistema, incluso si está inactiva. Se distingue de los correos de contacto de Persona y no se sincroniza con ellos automáticamente. En este diseño inicial debe conservarse al menos username o email; informar la dirección no acredita su titularidad ni sustituye la autenticación.

**Descripción de Usuario.es_sistema:**

> Indica que la identidad Usuario corresponde a una cuenta técnica del Sistema. Su valor inicial es falso para un alta ordinaria; una cuenta técnica debe identificarse expresamente mediante su procedimiento autorizado. No atribuye privilegios, no sustituye Persona o actor real y no prueba por sí solo que una actuación sea automática. La cuenta sigue sujeta a disponibilidad, credenciales y asignaciones válidas.

**Descripción de Usuario.observaciones:**

> Anotación complementaria de la identidad de acceso Usuario, cuando sea pertinente y esté admitida. No duplica los datos personales de Persona ni sustituye credenciales, condiciones de acceso, asignaciones, fundamento de actuaciones o histórico de seguridad. No contiene contraseñas, tokens u otros secretos.

**Descripción de Usuario.activo:**

> Indica la disponibilidad operativa de la identidad Usuario. Se inicializa a verdadero al crearla. Su valor verdadero no acredita autenticación ni autorización; se requieren las condiciones de acceso y las asignaciones válidas aplicables. La desactivación conserva identidad, relaciones e histórico y no desactiva por sí sola la Persona asociada ni elimina sus asignaciones. Los usos ordinarios excluyen Usuarios inactivos; se conservan su consulta expresa y las referencias históricas autorizadas.

**Descripción de Usuario.id:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**Descripción de Usuario.created_at:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**Descripción de Usuario.updated_at:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Descripción de Usuario.deleted_at:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**Descripción de Usuario.password_hash:**

> Representación verificable mediante hash adaptativo de la contraseña de la cuenta local Usuario. La genera y sustituye exclusivamente el mecanismo autorizado de credenciales; no conserva la contraseña en claro ni un cifrado reversible. No tiene valor inicial ni se muestra en informes o comunicaciones. Su existencia no acredita por sí sola una autenticación válida.

**Descripción de Usuario.ultimo_acceso_at:**

> Instante técnico del último inicio de sesión satisfactorio de esta cuenta Usuario. Permanece ausente antes del primero y no se actualiza por fallos, consultas o mera actividad de una sesión. No sustituye la trazabilidad de accesos.

**Descripción de Usuario.email_verificado_at:**

> Instante técnico de verificación de la dirección de acceso actualmente conservada en Usuario.email, cuando el mecanismo correspondiente esté habilitado. Permanece ausente si no hay dirección o verificación válida; un cambio de dirección invalida la verificación anterior para el nuevo valor. No impone correo o verificación universales.

**Descripción de Usuario.intentos_fallidos:**

> Contador no negativo de fallos de autenticación de esta cuenta en la ventana definida por la política de acceso. Se inicializa a cero. Su actualización, reinicio y efectos se rigen por esa política; no fija un umbral de bloqueo ni sustituye el histórico de accesos.

**Descripción de Usuario.bloqueado_hasta:**

> Límite técnico de un bloqueo temporal de autenticación cuando la política aplicable lo establezca. Antes de ese instante la cuenta no puede autenticarse por ese mecanismo. Su ausencia o vencimiento no acredita disponibilidad, credenciales válidas o autorización y no sustituye una suspensión administrativa.

**Descripción de Usuario.fechas_acceso:**

> Colección derivada de las Fechas funcionales asociadas a esta instancia de Usuario, para hechos funcionales de la identidad de acceso, distintos de los timestamps técnicos. Cada Fecha pertenece a un único elemento y tiene un Tipo que identifica el significado; pueden coexistir varias del mismo Tipo para hechos distintos. La colección no es una columna ni una FK por cada significado y no se modifica como un atributo escalar. Grupo Tipo inicial de las Fechas de esta colección: 222903 — Fechas funcionales de Usuario. Valores iniciales admitidos: 2229030001, 2229030002, 2229030003. No se exige crear una Fecha de cada Tipo ni se admiten timestamps técnicos por esta clasificación.
### Rol

> Representa un conjunto de capacidades de autorización asignable a Usuarios. Su significado pertenece exclusivamente a seguridad y no debe utilizarse para representar funciones contextuales del dominio.

**Propietario:** Clases::Seguridad::Rol.

| Atributo | Tipo lógico | Multiplicidad | Valor inicial literal | Modificadores adicionales |
| --- | --- | --- | --- | --- |
| codigo | String | 1 | sin valor | ninguno |
| nombre | String | 1 | sin valor | ninguno |
| es_sistema | Boolean | 1 | false | ninguno |
| descripcion | String | 0..1 | sin valor | ninguno |
| activo | Boolean | 1 | true | ninguno |
| id | Long | 1 | sin valor | readOnly, isID |
| created_at | DateTime | 1 | sin valor | readOnly |
| updated_at | DateTime | 1 | sin valor | ninguno |
| deleted_at | DateTime | 0..1 | sin valor | ninguno |

**Descripción de Rol.codigo:**

> Referencia funcional textual del Rol, obligatoria y única dentro del catálogo de Roles del Sistema. Se mantiene diferenciada de su identificador interno y de su nombre visible. No se reutiliza para otro Rol al desactivarlo ni determina permisos, ámbito o vigencia por su escritura.

**Descripción de Rol.nombre:**

> Denominación visible del Rol, obligatoria y con valor informado. Permite reconocer su significado funcional, pero no constituye por sí sola su identidad única ni concede capacidades a un Usuario.

**Descripción de Rol.es_sistema:**

> Indica que la definición del Rol está reservada al mantenimiento controlado del Sistema. Su valor inicial es falso para una definición ordinaria. La reserva protege su identidad y significado frente al mantenimiento ordinario; no concede Permisos, no determina que sea el Rol por defecto y no permite omitir autorización, ámbito o vigencia en sus asignaciones.

**Descripción de Rol.descripcion:**

> Explicación complementaria de la finalidad del Rol y de su significado funcional. No sustituye los Permisos y condiciones de sus asignaciones ni configura por texto una autorización.

**Descripción de Rol.activo:**

> Indica la disponibilidad operativa del Rol. Se inicializa a verdadero al crearlo. No acredita una asignación válida ni autorización efectiva. Su desactivación conserva las asignaciones y el histórico y exige valorar las garantías de acceso, incluida la cobertura del Rol por defecto cuando corresponda. Los usos ordinarios excluyen Roles inactivos; se conservan su consulta expresa y las referencias históricas autorizadas.

**Descripción de Rol.id:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**Descripción de Rol.created_at:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**Descripción de Rol.updated_at:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Descripción de Rol.deleted_at:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.
### Permiso

> Representa una capacidad concreta de acceso o actuación que puede concederse a un Rol. Un Permiso expresa autorización para intentar una operación y no sustituye las reglas de negocio que determinan si la operación es funcionalmente válida.

**Propietario:** Clases::Seguridad::Permiso.

| Atributo | Tipo lógico | Multiplicidad | Valor inicial literal | Modificadores adicionales |
| --- | --- | --- | --- | --- |
| codigo | String | 1 | sin valor | ninguno |
| nombre | String | 1 | sin valor | ninguno |
| es_sistema | Boolean | 1 | false | ninguno |
| descripcion | String | 0..1 | sin valor | ninguno |
| activo | Boolean | 1 | true | ninguno |
| id | Long | 1 | sin valor | readOnly, isID |
| created_at | DateTime | 1 | sin valor | readOnly |
| updated_at | DateTime | 1 | sin valor | ninguno |
| deleted_at | DateTime | 0..1 | sin valor | ninguno |

**Descripción de Permiso.codigo:**

> Referencia funcional textual del Permiso, obligatoria y única dentro del catálogo de Permisos del Sistema. Se mantiene diferenciada de su identificador interno y de su nombre visible. No se reutiliza para otro Permiso al desactivarlo ni convierte su escritura en una regla de negocio o una concesión de capacidad.

**Descripción de Permiso.nombre:**

> Denominación visible del Permiso, obligatoria y con valor informado. Expresa la capacidad concreta que representa, sin constituir por sí sola su identidad única, una concesión o una regla de validez del dominio.

**Descripción de Permiso.es_sistema:**

> Indica que la definición del Permiso está reservada al mantenimiento controlado del Sistema. Su valor inicial es falso para una definición ordinaria. La reserva protege la identidad y el significado de la capacidad; no concede esa capacidad ni permite omitir asignaciones, autorización, ámbito, vigencia o reglas de negocio.

**Descripción de Permiso.descripcion:**

> Explicación complementaria de la capacidad concreta representada por el Permiso y sus límites funcionales. No sustituye las asignaciones, el ámbito, las condiciones de autorización o las reglas de negocio aplicables.

**Descripción de Permiso.activo:**

> Indica la disponibilidad operativa del Permiso. Se inicializa a verdadero al crearlo. No concede por sí solo una capacidad ni sustituye su asignación válida y las condiciones de autorización. Su desactivación conserva identidad, asignaciones e histórico. Los usos ordinarios excluyen Permisos inactivos; se conservan su consulta expresa y las referencias históricas autorizadas.

**Descripción de Permiso.id:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**Descripción de Permiso.created_at:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**Descripción de Permiso.updated_at:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Descripción de Permiso.deleted_at:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.
### UsuarioRol

> Representa la asignación de un Rol a un Usuario como responsabilidad relacional con información propia. Cada UsuarioRol vincula exactamente un Usuario con exactamente un Rol y puede conservar vigencia, Estado, ámbito, origen, Fechas y trazabilidad de la asignación.

**Propietario:** Clases::Seguridad::UsuarioRol.

| Atributo | Tipo lógico | Multiplicidad | Valor inicial literal | Modificadores adicionales |
| --- | --- | --- | --- | --- |
| observaciones | String | 0..1 | sin valor | ninguno |
| activo | Boolean | 1 | true | ninguno |
| id | Long | 1 | sin valor | readOnly, isID |
| created_at | DateTime | 1 | sin valor | readOnly |
| updated_at | DateTime | 1 | sin valor | ninguno |
| deleted_at | DateTime | 0..1 | sin valor | ninguno |
| referencia_origen | String | 0..1 | sin valor | ninguno |
| fundamento | String | 0..1 | sin valor | ninguno |
| fechas_asignacion | Fecha | 0..* | sin valor | derived, readOnly, Unique de colección |

**Descripción de UsuarioRol.observaciones:**

> Anotación complementaria de la asignación concreta de un Rol a un Usuario. No sustituye el ámbito, la vigencia, el origen, el actor real, el fundamento exigible ni el histórico estructurado de la asignación.

**Descripción de UsuarioRol.activo:**

> Indica la disponibilidad operativa de esta asignación de Rol a Usuario. Se inicializa a verdadero al crearla. La aplicabilidad exige además ámbito, vigencia, sujetos y condiciones válidos; una asignación futura no concede capacidades actuales por este valor. La baja conserva la relación y su histórico y debe garantizar la cobertura por defecto exigible. Los usos ordinarios excluyen asignaciones inactivas; se conservan su consulta expresa y las referencias históricas autorizadas.

**Descripción de UsuarioRol.id:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**Descripción de UsuarioRol.created_at:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**Descripción de UsuarioRol.updated_at:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Descripción de UsuarioRol.deleted_at:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**Descripción de UsuarioRol.referencia_origen:**

> Referencia interpretable del proceso, configuración aplicada u otro antecedente que originó UsuarioRol, cuando sea necesaria. Complementa la clasificación de origen y el asignador inicial; no permite reconstruir el pasado sólo desde la configuración actual ni sustituye la conservación del actor real.

**Descripción de UsuarioRol.fundamento:**

> Justificación de la constitución de UsuarioRol cuando sea exigible por la actuación responsable. Se conserva diferenciada de observaciones y no reemplaza ámbito, Fechas, origen, autorización o evidencia estructurada. Las actuaciones posteriores conservan su propio fundamento en el histórico sin sobrescribir el original.

**Descripción de UsuarioRol.fechas_asignacion:**

> Colección derivada de las Fechas funcionales asociadas a esta instancia de UsuarioRol, para constitución, vigencia, modificación, baja o reactivación de la asignación de Rol. Cada Fecha pertenece a un único elemento y tiene un Tipo que identifica el significado; pueden coexistir varias del mismo Tipo para hechos distintos. La colección no es una columna ni una FK por cada significado y no se modifica como un atributo escalar. Grupo Tipo inicial de las Fechas de esta colección: 222902 — Fechas de asignaciones de seguridad. Valores iniciales admitidos: 2229020001, 2229020002, 2229020003, 2229020004, 2229020005, 2229020006. No se exige crear una Fecha de cada Tipo ni se admiten timestamps técnicos por esta clasificación.
### PermisoRol

> Representa la asignación de un Permiso a un Rol como responsabilidad relacional con información propia. Cada PermisoRol vincula exactamente un Rol con exactamente un Permiso y puede conservar vigencia, Estado, ámbito, origen, Fechas y trazabilidad de la asignación.

**Propietario:** Clases::Seguridad::PermisoRol.

| Atributo | Tipo lógico | Multiplicidad | Valor inicial literal | Modificadores adicionales |
| --- | --- | --- | --- | --- |
| observaciones | String | 0..1 | sin valor | ninguno |
| activo | Boolean | 1 | true | ninguno |
| id | Long | 1 | sin valor | readOnly, isID |
| created_at | DateTime | 1 | sin valor | readOnly |
| updated_at | DateTime | 1 | sin valor | ninguno |
| deleted_at | DateTime | 0..1 | sin valor | ninguno |
| referencia_origen | String | 0..1 | sin valor | ninguno |
| fundamento | String | 0..1 | sin valor | ninguno |
| fechas_asignacion | Fecha | 0..* | sin valor | derived, readOnly, Unique de colección |

**Descripción de PermisoRol.observaciones:**

> Anotación complementaria de la asignación concreta de un Permiso a un Rol. No sustituye el ámbito, la vigencia, el origen, el actor real, el fundamento exigible ni el histórico estructurado de la asignación.

**Descripción de PermisoRol.activo:**

> Indica la disponibilidad operativa de esta asignación de Permiso a Rol. Se inicializa a verdadero al crearla. La aplicabilidad exige además ámbito, vigencia, sujetos y condiciones válidos; una asignación futura no concede capacidades actuales por este valor. La baja conserva la relación y su histórico, sin modificar otras asignaciones ni reescribir autorizaciones pasadas. Los usos ordinarios excluyen asignaciones inactivas; se conservan su consulta expresa y las referencias históricas autorizadas.

**Descripción de PermisoRol.id:**

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

**Descripción de PermisoRol.created_at:**

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

**Descripción de PermisoRol.updated_at:**

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

**Descripción de PermisoRol.deleted_at:**

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

**Descripción de PermisoRol.referencia_origen:**

> Referencia interpretable del proceso, configuración aplicada u otro antecedente que originó PermisoRol, cuando sea necesaria. Complementa la clasificación de origen y el asignador inicial; no permite reconstruir el pasado sólo desde la configuración actual ni sustituye la conservación del actor real.

**Descripción de PermisoRol.fundamento:**

> Justificación de la constitución de PermisoRol cuando sea exigible por la actuación responsable. Se conserva diferenciada de observaciones y no reemplaza ámbito, Fechas, origen, autorización o evidencia estructurada. Las actuaciones posteriores conservan su propio fundamento en el histórico sin sobrescribir el original.

**Descripción de PermisoRol.fechas_asignacion:**

> Colección derivada de las Fechas funcionales asociadas a esta instancia de PermisoRol, para constitución, vigencia, modificación, baja o reactivación de la asignación de Permiso. Cada Fecha pertenece a un único elemento y tiene un Tipo que identifica el significado; pueden coexistir varias del mismo Tipo para hechos distintos. La colección no es una columna ni una FK por cada significado y no se modifica como un atributo escalar. Grupo Tipo inicial de las Fechas de esta colección: 222902 — Fechas de asignaciones de seguridad. Valores iniciales admitidos: 2229020001, 2229020002, 2229020003, 2229020004, 2229020005, 2229020006. No se exige crear una Fecha de cada Tipo ni se admiten timestamps técnicos por esta clasificación.

## 5. Asociaciones y descripciones

### Asociación `Persona` — `Usuario`

**Nombre de asociación:** `cuentaPersona`. **Extremos:** Persona: `persona` [0..1]; Usuario: `usuario` [0..1].


**Documentation:**

> Vincula opcionalmente identidad personal e identidad de acceso. Un Usuario puede existir sin Persona y una Persona puede existir sin Usuario. Cuando existe vinculación, cada extremo se relaciona como máximo con una instancia del otro.

### Asociación `Usuario` — `UsuarioRol`

**Nombre de asociación:** `rolesUsuario`. **Extremos:** Usuario: `usuario` [1]; UsuarioRol: `asignaciones_roles` [1..*].


**Documentation:**

> Relaciona un Usuario con sus asignaciones de Rol. Todo Usuario debe disponer de al menos una asignación válida mediante UsuarioRol.

### Asociación `Rol` — `UsuarioRol`

**Nombre de asociación:** `rolAsignado`. **Extremos:** Rol: `rol` [1]; UsuarioRol: `asignaciones_usuarios` [0..*].


**Documentation:**

> Relaciona un Rol con las asignaciones de dicho Rol a Usuarios. Un Rol puede no estar asignado todavía o estar asignado a múltiples Usuarios mediante UsuarioRol.

### Asociación `Rol` — `PermisoRol`

**Nombre de asociación:** `permisosRol`. **Extremos:** Rol: `rol` [1]; PermisoRol: `asignaciones_permisos` [0..*].


**Documentation:**

> Relaciona un Rol con las asignaciones de Permiso que integran sus capacidades de autorización.

### Asociación `Permiso` — `PermisoRol`

**Nombre de asociación:** `permisoAsignado`. **Extremos:** Permiso: `permiso` [1]; PermisoRol: `asignaciones_roles` [0..*].


**Documentation:**

> Relaciona un Permiso con las asignaciones mediante las que puede formar parte de distintos Roles.

### Usuario asignador

Se representa el Usuario que estableció la asignación, cuando sea identificable. No se reutiliza como asignador la relación Usuario–UsuarioRol que identifica al destinatario y tiene multiplicidad 1 junto a Usuario. Se representan dos asociaciones ordinarias, sin agregación/composición, sin navegabilidad explícita; paquete propietario Seguridad. Roles en snake_case distinguen responsabilidades. Si un mismo Usuario es asignador y destinatario y está autorizado, ambas referencias pueden coincidir: no se impone otro actor universal.

| Asociación | Multiplicidad junto a Usuario | Rol junto a Usuario | Multiplicidad junto a la asignación | Rol junto a la asignación |
| --- | --- | --- | --- | --- |
| Usuario — UsuarioRol, autoría inicial | 0..1 | asignador | 0..* | asignaciones_roles_realizadas |
| Usuario — PermisoRol, autoría inicial | 0..1 | asignador | 0..* | asignaciones_permisos_realizadas |

Cada asignación tiene a lo sumo un Usuario asignador inicial identificado; un Usuario puede haber establecido muchas asignaciones o ninguna. La opcionalidad permite origen automático o un antecedente cuyo asignador no exista como cuenta identificable, siempre que se conserven origen, fundamento y límites exigibles; no dispensa identificar al actor cuando existe y es requerido. Lo desconocido esencial para una nueva actuación impide su completitud según el CU. No sobrescribir este asignador para fingir que fue el autor original de cada modificación/baja/reactivación: las actuaciones posteriores conservan autoría/origen y Fechas en su histórico propio. Auditoria complementa, no sustituye esa responsabilidad.

**Descripción de la asociación Usuario — UsuarioRol (asignador):**

**Nombre de asociación:** `asignadorRol`. **Extremos:** Usuario: `asignador` [0..1]; UsuarioRol: `asignaciones_roles_realizadas` [0..*].


> Relaciona una asignación de Rol con el Usuario que la estableció cuando existe un asignador identificable. Distingue al asignador del Usuario destinatario. La ausencia de asignador sólo es admisible con origen y trazabilidad suficientes; no autoriza inventar una cuenta ni perder al actor real. Las modificaciones, bajas y reactivaciones conservan su autoría en su histórico propio.

**Descripción de la asociación Usuario — PermisoRol (asignador):**

**Nombre de asociación:** `asignadorPermiso`. **Extremos:** Usuario: `asignador` [0..1]; PermisoRol: `asignaciones_permisos_realizadas` [0..*].


> Relaciona una asignación de Permiso a Rol con el Usuario que la estableció cuando existe un asignador identificable. La ausencia de asignador sólo es admisible con origen y trazabilidad suficientes; no autoriza inventar una cuenta ni perder al actor real. Las modificaciones, bajas y reactivaciones conservan su autoría en su histórico propio.

### Contexto y clasificación

La identificación principal de Persona se compone de **numero_documento String [1]** y **tipo_documento Tipo [1]**. **sexo Tipo [1]** completa los datos personales del perfil inicial, recuperando su obligatoriedad histórica y la necesidad indicada por el responsable. No se fija sexo ni tipo documental por defecto. Las relaciones tipadas se implementarán como **tipo_documento_id** y **sexo_id**, FK a Tipo; no añadir además atributos UML Long con las mismas FK. Cada uso selecciona su rama/valores admisibles y la Configuracion efectiva, sin aceptar cualquier Tipo.

La clave alternativa documental es **(tipo_documento_id, numero_documento normalizado)**, única en el Sistema e incluyendo registros inactivos y eliminados lógicamente. El número aislado no se presume único entre diferentes Tipos. Conservar su representación textual y validar/normalizar según el Tipo antes de comparar; no suprimir letras o ceros iniciales ni inventar una longitud universal. El diseño de datos debe hacer efectiva la unicidad normalizada bajo concurrencia. id sigue siendo la PK interna autogenerada. No marcar Identificación o Unique del atributo UML para simular esta UK compuesta.

La referencia principal permite identificar a Persona; no sustituye su evidencia documental, control de vigencia o Documentos adicionales. La coexistencia de otros documentos se gestiona en el bloque responsable. Un cambio del documento principal conserva identidad interna y trazabilidad, sin reasignar la identidad de Persona ni reconstruir participaciones históricas desde datos actuales. No se atribuye ya al modelo soporte de varios números principales simultáneos. Para pasaportes donde un Tipo/numero no distinga emisores, deberá precisarse el emisor antes de admitir colisiones; no se inventa en este perfil una ampliación ya construida.

**Persona — Tipo, uso tipo_documento:** Asociación ordinaria, paquete Personas; junto a Tipo: tipo_documento [1]; junto a Persona: personas_por_tipo_documento [0..*]. Sin agregación/composición ni flechas explícitas.

**Nombre de asociación:** `tipoDocumento`. **Extremos:** Persona: `personas_por_tipo_documento` [0..*]; Tipo: `tipo_documento` [1].


> Clasifica el documento identificativo principal de Persona mediante un Tipo admitido para este uso. El repertorio inicial incluye DNI, NIE y Pasaporte y puede ampliarse mediante el catálogo y sus reglas. Cada Persona tiene un Tipo de documento principal; la combinación con numero_documento es única en el Sistema y no acredita por sí sola autenticidad, vigencia o cumplimiento de requisitos. Grupo Tipo inicial: 120000 — Documentos aceptados para identificación. Valores iniciales admitidos para este uso: 1200000001, 1200000002, 1200000003. La pertenencia y admisión se validan mediante la jerarquía y las reglas del uso, no por el prefijo del código.

**Persona — Tipo, uso sexo:** Asociación ordinaria, paquete Personas; junto a Tipo: sexo [1]; junto a Persona: personas_por_sexo [0..*]. Sin agregación/composición ni flechas explícitas.

**Nombre de asociación:** `sexo`. **Extremos:** Persona: `personas_por_sexo` [0..*]; Tipo: `sexo` [1].


> Clasifica el sexo registrado de Persona mediante un Tipo admitido para este uso, necesario para cumplimentar la documentación que lo exige. El repertorio inicial incluye Hombre y Mujer y puede ampliarse mediante el catálogo y las reglas aplicables. El valor debe ser informado de forma válida; no se deduce del nombre o del documento ni se establece uno por defecto. Grupo Tipo inicial: 110100 — Sexo registrado. Valores iniciales admitidos para este uso: 1101000001, 1101000002. La pertenencia y admisión se validan mediante la jerarquía y las reglas del uso, no por el prefijo del código.

**Usuario — Tipo, uso situacion_acceso:** Asociación ordinaria, paquete Seguridad; extremo junto a Tipo: 0..1, rol situacion_acceso; extremo junto a Usuario: 0..*, rol usuarios_con_situacion. Sin agregación/composición ni navegabilidad explícita. No duplicar un atributo FK Long.

**Nombre de asociación:** `situacionAcceso`. **Extremos:** Usuario: `usuarios_con_situacion` [0..*]; Tipo: `situacion_acceso` [0..1].


> Clasifica una restricción administrativa adicional de acceso de Usuario cuando exista, como pendiente o suspendido. La ausencia significa que no consta esa restricción adicional, no que la cuenta esté autenticada. No duplica activo/inactivo ni el bloqueo temporal representado por bloqueado_hasta; las condiciones de acceso siguen comprobándose separadamente. Grupo Tipo inicial: 610001 — Situación adicional de acceso. Valores iniciales admitidos para este uso: 6100010004, 6100010005. La pertenencia y admisión se validan mediante la jerarquía y las reglas del uso, no por el prefijo del código.

**UsuarioRol — Tipo, uso tipo_ambito:** Asociación ordinaria, paquete Seguridad; extremo junto a Tipo: 1, rol tipo_ambito; extremo junto a UsuarioRol: 0..*, rol asignaciones_roles_por_tipo_ambito. Sin agregación/composición ni navegabilidad explícita. No duplicar un atributo FK Long.

**Nombre de asociación:** `tipoAmbito`. **Extremos:** UsuarioRol: `asignaciones_roles_por_tipo_ambito` [0..*]; Tipo: `tipo_ambito` [1].


> Determina la clase de ámbito de UsuarioRol: general, Empresa, Centro o Acta en el perfil inicial. No se concede alcance general por una referencia ausente. El Tipo clasifica el ámbito; la entidad concreta se conserva en la relación correspondiente y debe satisfacer la exclusión y coherencia de referencias del contrato. Grupo Tipo inicial: 613000 — Clases de ámbito de asignación. Valores iniciales admitidos para este uso: 6130000001, 6130000002, 6130000003, 6130000004. La pertenencia y admisión se validan mediante la jerarquía y las reglas del uso, no por el prefijo del código.

**UsuarioRol — Tipo, uso origen:** Asociación ordinaria, paquete Seguridad; extremo junto a Tipo: 1, rol origen; extremo junto a UsuarioRol: 0..*, rol asignaciones_roles_por_origen. Sin agregación/composición ni navegabilidad explícita. No duplicar un atributo FK Long.

**Nombre de asociación:** `origen`. **Extremos:** UsuarioRol: `asignaciones_roles_por_origen` [0..*]; Tipo: `origen` [1].


> Clasifica el origen inicial de UsuarioRol según la actuación admitida. Se distingue de su Usuario asignador, del solicitante y de actores de cambios posteriores. El origen manual exige asignador identificable; un origen automático sólo se admite con proceso y trazabilidad responsables, sin fabricar una cuenta. Grupo Tipo inicial: 613100 — Orígenes de asignación. Valores iniciales admitidos para este uso: 6131000001, 6131000002. La pertenencia y admisión se validan mediante la jerarquía y las reglas del uso, no por el prefijo del código.

**UsuarioRol — Empresa, uso empresa_ambito:** Asociación ordinaria, paquete Seguridad; extremo junto a Empresa: 0..1, rol empresa_ambito; extremo junto a UsuarioRol: 0..*, rol asignaciones_roles_en_ambito. Sin agregación/composición ni navegabilidad explícita. No duplicar un atributo FK Long.

**Nombre de asociación:** `ambitoEmpresa`. **Extremos:** UsuarioRol: `asignaciones_roles_en_ambito` [0..*]; Empresa: `empresa_ambito` [0..1].


> Referencia la instancia de Empresa que delimita UsuarioRol cuando su tipo de ámbito sea Empresa. En ese caso debe estar informada y las otras referencias de ámbito deben estar ausentes. No extiende capacidades a otras entidades ni acredita por sí sola autorización efectiva; el contexto e histórico de la asignación se conservan.

**UsuarioRol — Centro, uso centro_ambito:** Asociación ordinaria, paquete Seguridad; extremo junto a Centro: 0..1, rol centro_ambito; extremo junto a UsuarioRol: 0..*, rol asignaciones_roles_en_ambito. Sin agregación/composición ni navegabilidad explícita. No duplicar un atributo FK Long.

**Nombre de asociación:** `ambitoCentro`. **Extremos:** UsuarioRol: `asignaciones_roles_en_ambito` [0..*]; Centro: `centro_ambito` [0..1].


> Referencia la instancia de Centro que delimita UsuarioRol cuando su tipo de ámbito sea Centro. En ese caso debe estar informada y las otras referencias de ámbito deben estar ausentes. No extiende capacidades a otras entidades ni acredita por sí sola autorización efectiva; el contexto e histórico de la asignación se conservan.

**UsuarioRol — Acta, uso acta_ambito:** Asociación ordinaria, paquete Seguridad; extremo junto a Acta: 0..1, rol acta_ambito; extremo junto a UsuarioRol: 0..*, rol asignaciones_roles_en_ambito. Sin agregación/composición ni navegabilidad explícita. No duplicar un atributo FK Long.

**Nombre de asociación:** `ambitoActa`. **Extremos:** UsuarioRol: `asignaciones_roles_en_ambito` [0..*]; Acta: `acta_ambito` [0..1].


> Referencia la instancia de Acta que delimita UsuarioRol cuando su tipo de ámbito sea Acta. En ese caso debe estar informada y las otras referencias de ámbito deben estar ausentes. No extiende capacidades a otras entidades ni acredita por sí sola autorización efectiva; el contexto e histórico de la asignación se conservan.

**PermisoRol — Tipo, uso tipo_ambito:** Asociación ordinaria, paquete Seguridad; extremo junto a Tipo: 1, rol tipo_ambito; extremo junto a PermisoRol: 0..*, rol asignaciones_permisos_por_tipo_ambito. Sin agregación/composición ni navegabilidad explícita. No duplicar un atributo FK Long.

**Nombre de asociación:** `tipoAmbito`. **Extremos:** PermisoRol: `asignaciones_permisos_por_tipo_ambito` [0..*]; Tipo: `tipo_ambito` [1].


> Determina la clase de ámbito de PermisoRol: general, Empresa, Centro o Acta en el perfil inicial. No se concede alcance general por una referencia ausente. El Tipo clasifica el ámbito; la entidad concreta se conserva en la relación correspondiente y debe satisfacer la exclusión y coherencia de referencias del contrato. Grupo Tipo inicial: 613000 — Clases de ámbito de asignación. Valores iniciales admitidos para este uso: 6130000001, 6130000002, 6130000003, 6130000004. La pertenencia y admisión se validan mediante la jerarquía y las reglas del uso, no por el prefijo del código.

**PermisoRol — Tipo, uso origen:** Asociación ordinaria, paquete Seguridad; extremo junto a Tipo: 1, rol origen; extremo junto a PermisoRol: 0..*, rol asignaciones_permisos_por_origen. Sin agregación/composición ni navegabilidad explícita. No duplicar un atributo FK Long.

**Nombre de asociación:** `origen`. **Extremos:** PermisoRol: `asignaciones_permisos_por_origen` [0..*]; Tipo: `origen` [1].


> Clasifica el origen inicial de PermisoRol según la actuación admitida. Se distingue de su Usuario asignador, del solicitante y de actores de cambios posteriores. El origen manual exige asignador identificable; un origen automático sólo se admite con proceso y trazabilidad responsables, sin fabricar una cuenta. Grupo Tipo inicial: 613100 — Orígenes de asignación. Valores iniciales admitidos para este uso: 6131000001. La pertenencia y admisión se validan mediante la jerarquía y las reglas del uso, no por el prefijo del código.

**PermisoRol — Empresa, uso empresa_ambito:** Asociación ordinaria, paquete Seguridad; extremo junto a Empresa: 0..1, rol empresa_ambito; extremo junto a PermisoRol: 0..*, rol asignaciones_permisos_en_ambito. Sin agregación/composición ni navegabilidad explícita. No duplicar un atributo FK Long.

**Nombre de asociación:** `ambitoEmpresa`. **Extremos:** PermisoRol: `asignaciones_permisos_en_ambito` [0..*]; Empresa: `empresa_ambito` [0..1].


> Referencia la instancia de Empresa que delimita PermisoRol cuando su tipo de ámbito sea Empresa. En ese caso debe estar informada y las otras referencias de ámbito deben estar ausentes. No extiende capacidades a otras entidades ni acredita por sí sola autorización efectiva; el contexto e histórico de la asignación se conservan.

**PermisoRol — Centro, uso centro_ambito:** Asociación ordinaria, paquete Seguridad; extremo junto a Centro: 0..1, rol centro_ambito; extremo junto a PermisoRol: 0..*, rol asignaciones_permisos_en_ambito. Sin agregación/composición ni navegabilidad explícita. No duplicar un atributo FK Long.

**Nombre de asociación:** `ambitoCentro`. **Extremos:** PermisoRol: `asignaciones_permisos_en_ambito` [0..*]; Centro: `centro_ambito` [0..1].


> Referencia la instancia de Centro que delimita PermisoRol cuando su tipo de ámbito sea Centro. En ese caso debe estar informada y las otras referencias de ámbito deben estar ausentes. No extiende capacidades a otras entidades ni acredita por sí sola autorización efectiva; el contexto e histórico de la asignación se conservan.

**PermisoRol — Acta, uso acta_ambito:** Asociación ordinaria, paquete Seguridad; extremo junto a Acta: 0..1, rol acta_ambito; extremo junto a PermisoRol: 0..*, rol asignaciones_permisos_en_ambito. Sin agregación/composición ni navegabilidad explícita. No duplicar un atributo FK Long.

**Nombre de asociación:** `ambitoActa`. **Extremos:** PermisoRol: `asignaciones_permisos_en_ambito` [0..*]; Acta: `acta_ambito` [0..1].


> Referencia la instancia de Acta que delimita PermisoRol cuando su tipo de ámbito sea Acta. En ese caso debe estar informada y las otras referencias de ámbito deben estar ausentes. No extiende capacidades a otras entidades ni acredita por sí sola autorización efectiva; el contexto e histórico de la asignación se conservan.

## 6. Origen, ámbito y vigencia

Cada asignación tendrá origen tipado y tipo de ámbito obligatorios, sin default que otorgue silenciosamente alcance general. Las referencias físicas se obtienen de asociaciones, no de otros atributos Long añadidos al UML. Se soportan inicialmente general, Empresa, Centro y Acta, contextos ya contemplados por PRC-016 §§6.12–6.14; los demás contextos de §6.15 se conservan como ampliación explícita, sin fingir soporte actual. Tipo clasifica la clase de ámbito; no reemplaza a Empresa/Centro/Acta ni convierte una descripción en un ámbito con identidad.

| Clase de ámbito explícita | Empresa | Centro | Acta | Interpretación |
| --- | --- | --- | --- | --- |
| general | ausente | ausente | ausente | alcance general expresamente propuesto y autorizado; no inferido de tres NULL |
| Empresa | una | ausente | ausente | sólo la Empresa referida |
| Centro | ausente | uno | ausente | sólo el Centro referido, sin deducir toda su Empresa |
| Acta | ausente | ausente | una | sólo el Acta referida, sin deducir todos los Acta de su Empresa |

Una clase/entidad incompatible, dos referencias simultáneas, ausencia esencial o Tipo no admitido impiden la propuesta. No se guardan simultáneamente Empresa derivada de Centro/Acta como otro ámbito independiente: sería una fuente de contradicción. Para el tipo general la facultad de concederlo sigue siendo específica; no nace de Configuracion ni del Boolean activo. El contexto de alta o del Rol por defecto deberá producir ámbito y referencias suficientes antes de conservar el conjunto.

**Origen inicial:** manual y asignación automática del Rol por defecto son usos del perfil. Manual exige Usuario asignador real; el automático por defecto sólo se admite en UsuarioRol y bajo CU-074/garantía responsable, conservando solicitante y origen sin inventar cuenta. PermisoRol inicial usa origen manual bajo sus facultades; otros automatismos/importaciones sólo se habilitarán con procedimiento y reglas propios. referencia_origen complementa la identificación del proceso/configuración aplicada, sin reconstruir historia desde Configuracion actual. fundamento es la causa de constitución cuando se exija; las actuaciones posteriores conservan la suya y no sobrescriben la original.

**Fechas funcionales:** las seis colecciones derivadas consultan Fecha mediante su mecanismo polimórfico vigente, por la instancia real de la clase propietaria. No son columnas, tablas adicionales o FK hacia todas las clases. Cada Fecha tiene un Tipo y un único elemento asociado; pueden existir varias del mismo Tipo. Identidad, asignación, inicio de vigencia, fin, cambio, baja y reactivación conservan significados distintos. Para Alumno/Instructor, las fechas propias se consultan sobre su ficha de extensión, no se mezclan con las de Persona heredada. Tipo/Fecha siguen siendo las clases únicas existentes.

La vigencia no se comprueba eligiendo ciegamente la última Fecha de cada Tipo: cada versión/actuación debe conservar su asociación de hechos y condiciones. Los extremos, inclusión/exclusión y precisión se determinan por regla responsable; falta esencial impide anunciar aplicabilidad. La autorización efectiva se deriva de cadenas aplicables, no de contar registros con activo=true o del formato del codigo.

La equivalencia de asignaciones se evalúa por identidad de sujetos, clase/entidad de ámbito, condiciones, efecto/vigencia y estado relevante. Un caso de uso puede reconocer equivalente completo o reactivar la misma relación; no crear nuevas identidades por cada transición ni imponer una UK perpetua por pareja que destruya el histórico. La garantía por defecto sigue vigente y no se satisface contando relaciones sólo históricas/futuras.

## 7. Contactos personales

Cada Direccion/Email/Telefono conserva un único elemento asociado mediante el mecanismo consolidado; el Tipo funcional principal pertenece a cada dato de contacto, no a una clasificación nueva de Persona. Son colecciones 0..*, Único/Derivado/ReadOnly. Único distingue identidades dentro de la colección, no impone un dato por Tipo, un valor único global o una preferencia. Se permiten varias instancias del mismo Tipo según contexto; una misma Persona puede tener dos móviles o correos profesionales distintos. Compartir un valor con otra Persona/organización no implica compartir la misma instancia o fusionar propietarios.

La presentación ReadOnly no impide mantener los medios mediante sus actuaciones autorizadas. Usuario con permiso efectivo y ámbito adecuado puede actuar; no se reserva universalmente al Gestor. No cambiar entidad_type/entidad_id para transferir una instancia a otro propietario. La desactivación de un contacto conserva su pertenencia e histórico, no desactiva Persona ni modifica automáticamente destinos históricos de NotificacionDestinatario. El histórico de comunicaciones conserva el destino realmente usado, aunque después cambien los medios maestros. Las consultas ordinarias aplican disponibilidad conforme al mecanismo; una consulta histórica autorizada conserva el acceso pertinente.

Usuario.email conserva su función de autenticación; no reemplazarlo o sincronizarlo automáticamente. Datos de contacto no acreditan titularidad, consentimiento, canal disponible o envío satisfactorio. PreferenciaComunicacion conserva sus reglas y particularizaciones; el Tipo Principal no decide automáticamente el destino efectivo. Conservar dato aportado, normalización segura, contexto y extensión; no UK global de email/teléfono ni unicidad Persona/Tipo.

La suficiencia de Direccion depende del contexto: no imponer dirección postal completa a toda Persona ni registros vacíos. El orden y ayuda postal, incluida la posible asistencia para códigos de España, sigue en la responsabilidad de Direccion y su fase de integración; no se incorpora aquí un proveedor, algoritmo o consulta externa. Fecha conserva precisión parcial y dueño; no usar fechas_personales como antigüedad del puesto o asumir alta/baja laboral por este bloque.

PersonaContacto representa el vínculo contextual con la organización; su detalle corresponde a DC-032. Sus funciones no equivalen a Roles de seguridad y los medios personales se consultan sin copiarlos.

Antes de operaciones dependientes siguen por concretar y probar registro de discriminadores admitidos, existencia/pertenencia y acceso de referencias, equivalencia contextual, conservación de usos históricos y selección efectiva de medios. La colección UML no implementa por sí sola esas garantías. No código, SQL/ORM, índices, infraestructura o validación externa ejecutados.

## 8. Persistencia lógica e integridad

Este perfil fija correspondencia lógica, no motor/versiones, ERD configurado o DDL ejecutable. Long representa entero de identidad con capacidad de 64 bits; Integer contador entero no negativo; DateTime instante técnico conservado en UTC; String texto. Tipo SQL, longitud/cotejamiento, precisión temporal, generación e índices se completan y contrastan en ERD antes de generar. No introducir límites de nombres, códigos o texto por inventar un VARCHAR uniforme. La guía de atributos no equivale a haber configurado PK/FK/defaults SQL en otro editor.

| Clase / tabla de referencia | Identidad y datos propios | Campos técnicos de fila y relaciones |
| --- | --- | --- |
| Persona / personas | id generado; nombre/apellidos/observaciones y activo | created_at/updated_at/deleted_at propios; la identificación principal: numero_documento y relaciones tipo_documento/sexo; evidencias y contactos mantienen sus mecanismos propios |
| Alumno / alumnos | id PK/FK = personas.id, sin autoincremento ni persona_id extra; codigo_alumno y observaciones_academicas | activo propio se mapea a activo de su fila; created_at/updated_at/deleted_at de esta fila son independientes de los de Persona, aunque no se redeclaren como miembros heredados |
| Instructor / instructores | id PK/FK = personas.id; codigo_instructor y observaciones_docentes | activo propio se mapea a activo de su fila; timestamps propios de fila; no JSON de certificaciones ni especialidad única por defecto |
| Usuario / usuarios | id propio; identificadores y perfil local de credenciales/control | campos comunes; persona_id opcional y único cuando informado; situacion_acceso_id opcional; ninguna FK Usuario–Empresa universal |
| Rol / roles | id propio; codigo/nombre/descripcion/es_sistema/activo | campos comunes; uk_roles_codigo incluye inactivos; sin tipo_rol_id paralelo para duplicar Rol |
| Permiso / permisos | id propio; codigo/nombre/descripcion/es_sistema/activo | campos comunes; uk_permisos_codigo; slug/modulo/accion/bloque temático reservados mientras no aporten una responsabilidad distinta |
| UsuarioRol / usuario_rol | id propio; activo, observaciones, referencia_origen, fundamento | campos comunes; usuario_id, rol_id obligatorios; asignado_por_usuario_id opcional; origen_id, tipo_ambito_id obligatorios; empresa_ambito_id/centro_ambito_id/acta_ambito_id opcionales bajo exclusión explícita |
| PermisoRol / permiso_rol | id propio; activo, observaciones, referencia_origen, fundamento | campos comunes; rol_id, permiso_id obligatorios; asignado_por_usuario_id opcional; origen_id, tipo_ambito_id obligatorios; las tres referencias de ámbito bajo la misma exclusión |

Los nombres usuario_rol/permiso_rol se conservan como referencias históricas de estas entidades, no nuevas tablas ya creadas. Constraints con prefijos pk_/fk_/uk_/chk_ y nombres de tabla según NOM-003. Diseñar índices para accesos reales y FK/equivalencia, sin importar los idx_permiso_rol copiados erróneamente en la ficha histórica de UsuarioRol. Las relaciones históricas no se borran en cascada por desactivar un sujeto. La existencia de deleted_at no crea por sí sola CU o facultad de eliminar; el mantenimiento ordinario sigue siendo activo.

**UK y comprobaciones del perfil:** codigo único de Rol/Permiso; codigo_alumno/codigo_instructor únicos cuando informados; username/email únicos informados y condición conjunta; referencia Persona única informada; contador >= 0; coherencia de email_verificado_at con el email actual; origen manual/asignador y origen por defecto/UsuarioRol; ámbito exclusivo y referencia correcta. La validación de aplicación y la realización de datos deben ser coherentes bajo concurrencia. Las UK incluyen inactivos y eliminados lógicamente para no liberar identidades por un filtro.

**Histórico de asignaciones:** antes de implementar cambios se requiere conservar versiones/actuaciones inmutables de UsuarioRol y PermisoRol, además del estado actual. Se prevén estructuras auxiliares de datos usuario_rol_historial y permiso_rol_historial, sin inventar clases de dominio nuevas para esta vista. Cada registro tendrá identidad, FK a la misma asignación, número de versión único por asignación, actor opcional identificado cuando exista, origen de la actuación, referencia/fundamento pertinentes, instantánea de condiciones/ámbito/activo y referencia a la Fecha funcional de la actuación. La Fecha pertenece a la asignación, no se convierte el historial técnico en otro propietario ficticio. Las instantáneas mantienen valores y referencias interpretables, sin reescribir el asignador inicial ni reconstruir versiones desde la fila actual.

Las estructuras de histórico no habilitan borrado/edición ordinarios; los timestamps de registro no sustituyen su Fecha funcional. Los campos comunes de NOM-003 se aplican o se exceptúan expresamente cuando su mutabilidad carezca de sentido: no mover el indicador de la asignación a un activo técnico de la versión sin distinguirlos. El mapeo exacto de instantáneas y restricciones debe quedar construido/verificado en la fase de datos antes de afirmar conservación implementada. Auditoria complementa estas versiones y no las sustituye; no se generan aquí tablas o transacciones sobre una base real.

**Interfaces de otros bloques:** la identificación principal se incorpora a Persona; las evidencias y documentos adicionales mantienen su responsabilidad en gestión documental; capacitación y especialidades de Instructor requieren evidencias/requisitos y catálogo aplicable, no certificaciones JSON ni una única FK elegida entre códigos históricos contradictorios. Estado civil sigue en reserva; sexo forma parte del perfil actual de Persona. Esas responsabilidades se mantienen enlazadas y no se absorben en los ocho registros para dar una falsa completitud. Las operaciones de clase siguen su revisión funcional propia; no se generan accesores/CRUD por rutina.

## 9. Validación

**Requisito confirmado por el responsable, 2026-10-29:** la programación comprobará la corrección y validez verificable de los datos, además de su presencia. Para el código identificativo de Persona se entiende la referencia documental introducida por el usuario (tipo_documento y numero_documento), distinta de id generado por el sistema.

| Dato | Validación exigida al implementar |
| --- | --- |
| Número documental y Tipo | Tipo admitido para ese uso; contenido no vacío; formato, longitud y caracteres según Tipo; normalización definida sin perder información; cálculo/comprobación de letra o dígito de control cuando ese esquema lo tenga; búsqueda de duplicados por la clave documental compuesta. DNI y NIE requieren sus comprobaciones correspondientes; no aplicar su algoritmo a Pasaporte u otros Tipos. |
| Pasaporte y futuros documentos | Reglas propias de su esquema y, cuando sea necesario, emisor/país. No afirmar verificación completa de cualquier pasaporte sólo por longitud o una expresión regular; incorporar la información/regla necesaria antes de ofrecer una comprobación que dependa de ella. Una opción nueva de Tipo no habilita por sí sola un algoritmo nuevo. |
| Fechas funcionales | Formato y precisión admitidos, fecha de calendario existente (incluidos días del mes y años bisiestos), límites y coherencia cronológica según significado y proceso. Nacimiento no posterior a la fecha de referencia; una fecha planificada puede ser futura. Inicio/fin deben respetar la relación establecida por su regla; no imponer la misma restricción a todas las Fechas. No inventar día/mes para una precisión no informada. |
| Timestamps técnicos | Generación/control por el sistema, formato y zona/precisión coherentes; orden y significado según la actuación. No permitir que un dato de formulario sustituya automáticamente created_at/updated_at ni que la desactivación informe deleted_at. |
| Otros datos verificables | Obligatoriedad, tipo, rango, formato, selección admisible de Tipo, referencias existentes y accesibles, unicidad y coherencia entre campos. Ejemplos: contador no negativo, exclusión de ámbito y correspondencia del valor con la rama aplicable; las reglas específicas se documentan con su clase/proceso. |

La interfaz facilitará la introducción y mostrará mensajes comprensibles junto al dato; **el servidor repetirá las comprobaciones responsables**, también en API, importaciones y otros canales, antes de aceptar/persistir la actuación. Las restricciones realizables de base de datos (FK, UK y checks aplicables) complementarán la validación y protegerán su coherencia bajo concurrencia. No se declara implementado ningún control por describirlo aquí.

Una comprobación estructural o de control correcta no acredita por sí sola que el documento exista, pertenezca a esa Persona o esté vigente. La verificación de evidencia y requisitos del organismo se mantiene en el proceso responsable. Si falta información para una validación exigible, el sistema no la anunciará como superada; indicará qué dato o revisión falta y seguirá la regla de admisión de la actuación.

La guía y pruebas de implementación deberán recoger valores válidos, formatos/caracteres o controles incorrectos, duplicados tras normalización, ausencias obligatorias, fechas imposibles y límites/relaciones temporales relevantes. No se añaden ahora métodos UML genéricos, nuevos CU o algoritmos concretos sin estudiar la responsabilidad y la fuente aplicable.

## 10. Clasificaciones iniciales

Los códigos se conservan como texto, son únicos en el catálogo y no se reutilizan para otro significado. Su identidad de registro se mantiene por su clave interna; los dígitos no determinan el padre, nivel o admisión. Se pueden añadir valores y grupos sin recodificar los existentes. Una recodificación excepcional exige correspondencia e histórico, revisión de referencias/Configuracion y documentación; no se realiza silenciosamente ni por mover un nodo. La ampliación debe contrastar colisiones con el registro completo, incluidos códigos retirados o reservados con significado previo.

Los tres grupos de familia y diez grupos de uso son agrupadores **no seleccionables** en estos usos de valores finales. Todas las hojas de las tablas siguientes son valores iniciales admitidos, sujetos a sus condiciones y Configuracion efectiva; su disponibilidad no ejecuta actuaciones ni concede autorizaciones. No hay valor por defecto en las relaciones de DC-001. Los Tipos retirados de selección se conservan interpretables en referencias anteriores.

| Elemento / uso | Grupo Tipo inicial | Valores iniciales admitidos |
| --- | --- | --- |
| Persona.tipo_documento | 120000 — Documentos aceptados para identificación | 1200000001 DNI; 1200000002 NIE; 1200000003 Pasaporte |
| Persona.sexo | 110100 — Sexo registrado | 1101000001 Hombre; 1101000002 Mujer |
| Usuario.situacion_acceso | 610001 — Situación adicional de acceso | 6100010004 Pendiente; 6100010005 Suspendido |
| UsuarioRol.tipo_ambito | 613000 — Clases de ámbito de asignación | 6130000001 General; 6130000002 Empresa; 6130000003 Centro; 6130000004 Acta |
| PermisoRol.tipo_ambito | 613000 — Clases de ámbito de asignación | 6130000001 General; 6130000002 Empresa; 6130000003 Centro; 6130000004 Acta |
| UsuarioRol.origen | 613100 — Orígenes de asignación | 6131000001 Manual; 6131000002 Automática del Rol por defecto |
| PermisoRol.origen | 613100 — Orígenes de asignación | 6131000001 Manual |
| Persona.fechas_personales | 222200 — Fechas personales | 2222000001 Nacimiento; 2222000002 Alta personal; 2222000003 Baja personal |
| Alumno.fechas_academicas | 222201 — Fechas de la ficha de Alumno | 2222010001 Constitución de la condición de Alumno; 2222010002 Baja de la condición de Alumno; 2222010003 Reactivación de la condición de Alumno |
| Instructor.fechas_docentes | 222700 — Fechas de la ficha de Instructor | 2227000001 Alta de Instructor; 2227000002 Baja de Instructor; 2227000007 Reactivación de Instructor |
| Usuario.fechas_acceso | 222903 — Fechas funcionales de Usuario | 2229030001 Alta de Usuario; 2229030002 Baja de Usuario; 2229030003 Reactivación de Usuario |
| UsuarioRol.fechas_asignacion | 222902 — Fechas de asignaciones de seguridad | 2229020001 Constitución de la asignación; 2229020002 Inicio de vigencia; 2229020003 Fin de vigencia; 2229020004 Modificación de condiciones; 2229020005 Baja de la asignación; 2229020006 Reactivación de la asignación |
| PermisoRol.fechas_asignacion | 222902 — Fechas de asignaciones de seguridad | 2229020001 Constitución de la asignación; 2229020002 Inicio de vigencia; 2229020003 Fin de vigencia; 2229020004 Modificación de condiciones; 2229020005 Baja de la asignación; 2229020006 Reactivación de la asignación |

Fuente de las 31 hojas con significado/procedencia y padres: [DOM-004 §22](../../02-dominio/DOM-004-Catalogo-Funcional-Tipo-y-Elementos-Asociados.md). Los códigos de grupo/valores ya están incorporados en las Descripciones exactas de §4/5. No se crean instancias de Tipo ni nuevas clases para representar estas hojas en DC-001.

## 11. Disponibilidad y alcance documental

Persona, Alumno e Instructor mantienen propiedades privadas propias llamadas activo, con valor inicial true, sin redefinición. Desactivar una condición no desactiva automáticamente las otras ni elimina su histórico. La habilitación funcional de Configuracion y la autorización efectiva de Usuario conservan responsabilidades distintas.

Esta ficha describe veinte asociaciones y dos generalizaciones. Su consolidación documental no acredita restricciones físicas, autorización o pruebas ya ejecutadas.
