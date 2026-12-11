# DC-032 — Personas de contacto y funciones contextuales

**Descripción:** Define PersonaContacto completo, su Persona y elemento asociado, funciones mediante Tipo y medios múltiples en Persona, sin temporalidad laboral obligatoria.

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
| Identificador | DC-032 |
| Versión | 1.1 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-19 |

## 1. Alcance y referencias

1 clases propias (PersonaContacto), 13 atributos y 2 asociaciones del alcance documental. Las clases referenciadas conservan sus perfiles responsables. La definición de este diseño no acredita su implementación.

DC-000 define los criterios comunes; DC-016, DC-018, DC-025 y DC-031 los mecanismos transversales. Las referencias nominales identifican responsabilidades sin acreditar implementación.

## 2. Clases y atributos

### 2.1. PersonaContacto

**Paquete propietario:** Organizacion.

> Representa el vínculo contextual de una Persona existente como persona de contacto de un único elemento asociado admitido. Una misma Persona puede mantener vínculos con varias Empresas o Centros y desempeñar cero o múltiples funciones conocidas en cada uno, sin duplicar su identidad ni sus medios. El puesto o función se clasifica mediante Tipo en el vínculo y no mediante Rol de permisos o un cargo global de Persona. Empresa y Centro son los contextos iniciales; la referencia conjunta entidad_type/entidad_id conserva un único elemento asociado. Las direcciones, correos y teléfonos pertenecen a Persona y pueden ser múltiples, incluso del mismo Tipo; este vínculo no se convierte en su propietario ni copia valores. No exige relación laboral o periodo de inicio/fin; los cambios se mantienen cuando se comunican, preservando los hechos históricos mediante sus actuaciones responsables.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| entidad_type | string | 1 | — | ReadOnly |
| entidad_id | long | 1 | — | ReadOnly |
| contexto_contacto | string | 1 | — | — |
| referencia_fuente | string | 0..1 | — | — |
| responsabilidad | string | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### PersonaContacto.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### PersonaContacto.entidad_type

> Discriminador estable del elemento asociado para el que esta Persona actúa como contacto. Se interpreta conjuntamente con entidad_id y no es un Tipo de puesto ni una clasificación personal. Registro inicial admitido: empresa identifica Empresa; centro identifica Centro. Cada vínculo corresponde a un único elemento existente y admitido. Se fija al constituirlo y no se cambia para trasladar el vínculo a otro elemento; nuevas clases asociadas requieren admisión y contrato explícitos. No es nombre de tabla elegido por el usuario ni FK convencional hacia varias tablas.

#### PersonaContacto.entidad_id

> Identificador interno del elemento asociado, interpretado exclusivamente junto con entidad_type. Debe identificar un registro existente y admitido de Empresa o Centro según el discriminador inicial. No identifica a la Persona del vínculo ni a uno de sus medios. Se conserva para mantener identidad contextual e histórico; no se modifica para reasignar el vínculo. La existencia y el ámbito de acceso deben comprobarse antes de aceptar o utilizar la referencia.

#### PersonaContacto.contexto_contacto

> Contexto funcional informado que explica para qué se conserva este vínculo de Persona con el elemento asociado y sus límites de uso. Debe contener información suficiente, sin sustituir la Persona, la referencia al elemento asociado o las funciones clasificadas. No es un puesto libre alternativo, una autorización de comunicación o un dato para multiplicar vínculos equivalentes cambiando sólo la redacción.

#### PersonaContacto.referencia_fuente

> Referencia recuperable a la comunicación o fuente conocida por la que se identificó o actualizó a esta Persona como contacto del elemento asociado. Su ausencia no obliga a inventar documentación. El texto no acredita por sí solo la fuente, la existencia del vínculo o un histórico completo; la actuación conserva la evidencia exigible según su contexto.

#### PersonaContacto.responsabilidad

> Precisiones conocidas sobre alcance de atención, asuntos o límites de responsabilidad de la Persona dentro de este vínculo. Complementa las funciones mediante Tipo sin sustituirlas por un cargo libre, atribuir representación legal, exigir relación laboral o conceder permisos de Usuario. Puede permanecer ausente si no se conoce.

#### PersonaContacto.fundamento_registro

> Fundamento informado para conservar o mantener este vínculo contextual de persona de contacto conforme a las condiciones aplicables. Identifica la razón de su registro sin convertir el hecho de estar registrado en autorización universal para contactar, acreditar cargo contractual o suplir la comprobación del elemento asociado y de la Persona.

#### PersonaContacto.limites_conservacion

> Límites o condiciones conocidos de conservación y uso de este vínculo. No fijan por defecto la duración laboral del puesto, una fecha de cese o un plazo legal universal. La política aplicable y la actuación responsable determinan conservación e histórico; no autorizan a borrar destinos de comunicaciones previas.

#### PersonaContacto.observaciones

> Anotaciones complementarias del vínculo contextual de persona de contacto. No sustituyen identidad de Persona, referencia controlada al elemento asociado, funciones, medios personales o fundamento exigibles. No almacenar aquí un teléfono/email escalar alternativo o fechas laborales obligatorias.

#### PersonaContacto.activo

> Disponibilidad operativa de este vínculo de persona de contacto, inicialmente true. Al comunicar que deja de ser el contacto pertinente puede desactivarse mediante actuación autorizada, conservando identidad y referencias históricas. No desactiva Persona, sus medios u otros vínculos; no expresa un contrato laboral vigente, autorización para comunicarse o fecha de finalización. No informa deleted_at por desactivación.

#### PersonaContacto.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### PersonaContacto.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### PersonaContacto.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 3. Asociaciones

Cada multiplicidad corresponde a la clase junto a su extremo. Los nombres breves se identifican también por sus extremos para distinguir las asociaciones homónimas.

### 3.1. personaContacto — PersonaContacto / Persona

**Propietario:** Organizacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| PersonaContacto | vinculos_contacto | 0..* |
| Persona | persona | 1 |

> Relaciona cada PersonaContacto con exactamente una Persona existente. Una Persona puede participar en cero o múltiples vínculos de contacto para elementos asociados diferentes; las funciones se contextualizan en cada vínculo. No crea otra identidad por organización o puesto y no copia los medios personales. La Persona del vínculo se fija al constituirlo; un cambio de persona requiere un vínculo correspondiente, sin reinterpretar históricamente el anterior.

### 3.2. funcionesContacto — PersonaContacto / Tipo

**Propietario:** Organizacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| PersonaContacto | vinculos_contacto_por_funcion | 0..* |
| Tipo | funciones_contacto | 0..* |

> Clasifica cero o múltiples funciones o puestos conocidos en cada PersonaContacto mediante Tipo. Uso 130300, padre explícito 100: 1303000001 Dirección; 1303000002 Administración; 1303000003 Secretaría; 1303000004 Coordinación formativa; 1303000005 Gestión académica; 1303000006 Gestión documental; 1303000007 Gestión económica; 1303000008 Atención general. Cada Tipo admitido puede clasificar cero o múltiples vínculos. La ausencia de funciones es válida si se desconoce el puesto; no se inventa una etiqueta ni se impone un cargo contractual. Las funciones no conceden permisos de Usuario, no son el Tipo principal de un medio y no se repiten dentro del mismo conjunto por duplicación de la misma opción.

## 4. Contratos y restricciones

### 4.1. Contrato completo y decisiones de representación

**Ubicación de la clase:** Clases::Organizacion. Representa un vínculo organizativo de una Persona y no un nuevo dato de Direccion/Email/Telefono; se reutiliza Organizacion sin nuevos paquetes. Los medios conservan Transversales::Contacto. Una Persona obligatoria por vínculo; un único elemento asociado obligatorio y verificable. Se adopta para esta referencia el patrón polimórfico ya utilizado en los mecanismos transversales, sin superclase artificial y sin líneas a cada posible destino. La pareja entidad_type/entidad_id no es una FK convencional contra varias tablas ni una decisión de motor, índice o mapeo ORM. Su validez deberá implementarse antes de operaciones dependientes.

| Discriminador estable inicial | Clase admitida | Interpretación de entidad_id |
|---|---|---|
| empresa | Empresa | Identidad de una Empresa existente |
| centro | Centro | Identidad de un Centro existente |

Los tokens son valores del registro de discriminadores, no códigos de Tipo o nombres físicos de tabla editables por el usuario. Son obligatorios conjuntamente; no vacíos, ni registro ausente, ni referencia por coincidencia de nombre. No inferir la clase por un número de id compartido entre tablas. Persona y elemento asociado se fijan al constituir el vínculo: otra Persona u organización exige otro vínculo; no reasignar los extremos para reinterpretar comunicaciones previas. Una nueva clase asociada requiere justificar necesidad y cerrar admisión, propiedad, selección e integridad antes de utilizarla. LugarExamen/LugarPractica/BuqueBase u otros conceptos no se habilitan automáticamente.

**Multiplicidad y equivalencia.** Cero o múltiples Personas de contacto por Empresa/Centro y cero o múltiples vínculos por Persona. Para la misma Persona y el mismo elemento asociado se utiliza un único vínculo operativo activo; sus varias funciones se conservan en la asociación múltiple con Tipo, sin duplicar Persona ni crear una fila por función. Antes de constituir o reactivar, resolver equivalencia y concurrencia para impedir vínculos activos equivalentes. No convertirlo ahora en UK física universal que impida conservar registros inactivos/históricos. Cambiar la redacción de contexto_contacto no justifica un duplicado. La actualización comunicada de funciones conserva la identidad del vínculo cuando no cambian Persona/elemento; la trazabilidad de actuaciones y comunicaciones conserva lo que resulte exigible, sin inventar periodos laborales o un historial ejecutado por updated_at.

**Funciones o puestos.** Cardinalidad 0..*: puede desconocerse el puesto, y una misma Persona puede atender varias funciones para una Empresa y otras diferentes para un Centro. No funciones obligatorias inventadas o valor desconocido. Una función se incluye una vez en el conjunto; el catálogo es ampliable mediante Tipo/DC-031. Un cambio comunicado actualiza funciones por la actuación autorizada; no altera las de otros vínculos. No cargo global de Persona, Rol de seguridad, función docente o Tipo del teléfono. La asociación de Tipo del medio conserva exactamente un Tipo principal conforme a DC-025; la clasificación múltiple de este vínculo es otra responsabilidad.

**Medios y selección efectiva.** Todos los medios pertenecen a Persona; pueden existir dos móviles, varios emails profesionales o direcciones del mismo Tipo. El vínculo no tiene teléfono/email escalar, colecciones propias de medios o referencias preferentes añadidas por defecto. Para comunicarse se consultan los medios de su Persona y se aplican ámbito, condiciones y preferencias vigentes; no se ofrecen indiscriminadamente todos los medios a cualquier usuario por compartir un vínculo. Si un proceso necesita seleccionar un subconjunto persistente para este contexto, deberá cerrar su representación y verificar pertenencia a esa misma Persona, disponibilidad y admisión antes de construirlo. No copiar datos o crear un segundo propietario como atajo.

Empresa/Centro mantienen sus medios generales propios y responsable. La persona de contacto puede coincidir con responsable, pero ni se deduce ese papel de las funciones ni se sustituye la relación actual. Un mismo teléfono puede tener el mismo valor en diferentes propietarios legítimos, sin compartir instancia o fusionar identidades. La comunicación individual conserva su destinatario y destino usados, aunque después cambien puestos, medios o vínculos.

**Sin temporalidad laboral obligatoria.** No fechas de inicio/fin previstas, duración laboral, renovación, antigüedad o colección Fecha por defecto. Los cambios se mantienen cuando se comunican. activo indica disponibilidad de este vínculo, no empleo vigente, permiso o confirmación automática de contacto. Desactivarlo conserva Persona, medios y otros vínculos; no borrado ordinario o deleted_at automático. Metadatos técnicos no sustituyen los hechos históricos ni autorizan reasignar el vínculo.

**Frontera ejecutable.** Antes de datos reales, concretar y probar discriminadores/existencia/pertenencia, ámbito y autorización, equivalencia/concurrencia, selección admisible de funciones y medios, conservación y reconstrucción de lo comunicado. La ficha no acredita validador, API, consulta derivada o catálogo cargados. Auditoria complementa y sigue siendo consultable sólo por Administrador del Sistema en ámbito autorizado; no sustituye el destinatario/destino histórico ni el mantenimiento funcional. Sin SQL/ORM, algoritmos externos, superclases o servicios añadidos. Cierres DC-001 0.28/guía 1.27 y DC-002 anterior conservados; únicamente esta ampliación queda pendiente.

### 4.2. Colecciones de Empresa y Centro

Las colecciones derivadas personas_contacto de Empresa y Centro ya forman parte de sus perfiles en DC-002. No crean asociaciones ordinarias adicionales ni duplican los medios personales.

#### Empresa.personas_contacto

Tipo PersonaContacto; multiplicidad 0..*; Derived, ReadOnly y Unique de colección.

> Colección derivada de vínculos PersonaContacto cuyo único elemento asociado es esta Empresa, identificados por entidad_type=empresa y entidad_id correspondiente a su identidad. Cada vínculo referencia exactamente una Persona y conserva sus funciones conocidas en ese contexto; puede haber varios vínculos de Personas diferentes. No devuelve copias de Persona ni incluye automáticamente contactos de otros elementos, aunque coincidan nombres o exista adscripción organizativa. Los medios personales se consultan en la Persona de cada vínculo y los medios generales del elemento asociado permanecen en sus colecciones propias. No sustituye responsable, acredita representación legal o concede autorización de comunicación.

#### Centro.personas_contacto

Tipo PersonaContacto; multiplicidad 0..*; Derived, ReadOnly y Unique de colección.

> Colección derivada de vínculos PersonaContacto cuyo único elemento asociado es este Centro, identificados por entidad_type=centro y entidad_id correspondiente a su identidad. Cada vínculo referencia exactamente una Persona y conserva sus funciones conocidas en ese contexto; puede haber varios vínculos de Personas diferentes. No devuelve copias de Persona ni incluye automáticamente contactos de otros elementos, aunque coincidan nombres o exista adscripción organizativa. Los medios personales se consultan en la Persona de cada vínculo y los medios generales del elemento asociado permanecen en sus colecciones propias. No sustituye responsable, acredita representación legal o concede autorización de comunicación.

## 5. Catálogos del perfil

La selección de Tipo depende del uso y de Configuracion efectiva, diferenciada de los permisos. Los códigos siguientes documentan opciones iniciales; no acreditan su carga en la base de datos.

| Código funcional | Opción inicial |
|---|---|
| 1303000001 | Dirección |
| 1303000002 | Administración |
| 1303000003 | Secretaría |
| 1303000004 | Coordinación formativa |
| 1303000005 | Gestión académica |
| 1303000006 | Gestión documental |
| 1303000007 | Gestión económica |
| 1303000008 | Atención general |

## 6. Correspondencia y verificación

Contraste documental con `cursos(1).xmi` del 19 de noviembre de 2026: las descripciones de 1 clases, 13 atributos y 2 asociaciones coinciden con las fuentes vigentes. Tipos, multiplicidades y propiedades de las tablas se obtienen de esa exportación. No se ha modificado el modelo por esta transferencia.

Los JPG conservan comprobación visual independiente. El cierre documental no acredita un ERD validado, tablas creadas, controles ejecutados, permisos probados ni persistencia histórica implementada. La asociación tipoFecha de DC-018 está presente en cursos(1).xmi, con propietario Tiempo conforme a la decisión vigente.
