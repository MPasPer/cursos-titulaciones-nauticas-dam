# DC-029 — Auditoria y trazabilidad de actuaciones

**Descripción:** Define la vista estructural de Auditoria como mecanismo transversal e inmutable de trazabilidad de actuaciones relevantes, reutilizando Usuario y Tipo y manteniendo diferenciados el registro de auditoría, el histórico funcional y las decisiones físicas de persistencia.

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
| Identificador | DC-029 |
| Versión | 1.4 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-19 |

## 1. Alcance y referencias

1 clases propias (Auditoria), 18 atributos y 4 asociaciones del alcance documental. Las clases referenciadas conservan sus perfiles responsables. La definición de este diseño no acredita su implementación.

DC-000 define los criterios comunes; DC-016, DC-018, DC-025 y DC-031 los mecanismos transversales. Las referencias nominales identifican responsabilidades sin acreditar implementación.

## 2. Clases y atributos

### 2.1. Auditoria

**Paquete propietario:** Auditoria.

> Representa el registro transversal, histórico e inmutable de una actuación relevante realizada sobre un elemento principal del Sistema o del dominio. Permite determinar qué actuación se realizó, sobre qué elemento, cuál fue su origen, qué Usuario intervino cuando exista y cuál fue su Resultado cuando corresponda. Cuando la actuación produzca cambios cuya reconstrucción resulte relevante, conserva información suficiente para conocer la situación o los valores anteriores y posteriores afectados, pudiendo una misma actuación comprender varios cambios relacionados. Una Auditoria registrada no puede modificarse ni eliminarse y no constituye un log técnico de toda operación interna. Complementa la trazabilidad y el histórico funcional, pero no sustituye los conceptos y relaciones responsables de conservar los hechos del dominio. El perfil conserva referencias interpretables del elemento, origen y correlación y un contrato lógico de cambios relevantes. Sus atributos son de solo lectura tras la creación; no activo, updated_at o deleted_at, consulta general para otros actores o histórico funcional sustituido. La representación técnica de referencias, tiempos, correlación y protección inmutable permanece en sus fases responsables.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| referencia_elemento | string | 1 | — | ReadOnly |
| contexto_actuacion | string | 1 | — | ReadOnly |
| referencia_origen | string | 1 | — | ReadOnly |
| referencia_actor | string | 0..1 | — | ReadOnly |
| referencia_correlacion | string | 0..1 | — | ReadOnly |
| referencia_antecedente | string | 0..1 | — | ReadOnly |
| cambios | string | 0..1 | — | ReadOnly |
| contexto_cambio | string | 0..1 | — | ReadOnly |
| contexto_temporal | string | 0..1 | — | ReadOnly |
| referencia_condiciones | string | 1 | — | ReadOnly |
| referencia_fuente | string | 1 | — | ReadOnly |
| referencia_politica | string | 0..1 | — | ReadOnly |
| contexto_autorizacion | string | 0..1 | — | ReadOnly |
| fundamento_registro | string | 1 | — | ReadOnly |
| limites_conservacion | string | 0..1 | — | ReadOnly |
| incidencias | string | 0..1 | — | ReadOnly |
| observaciones | string | 0..1 | — | ReadOnly |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### Auditoria.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### Auditoria.referencia_elemento

> Referencia verificable a exactamente un elemento principal auditado, con clase o naturaleza, registro concreto y ámbito interpretables. Su identidad histórica no se pierde por baja o cambio posterior. El string no implementa integridad heterogénea ni crea una superclase Auditable.

#### Auditoria.contexto_actuacion

> Descripción suficiente de la actuación concreta y del alcance conservado, diferenciada de su clasificación principal. Una Auditoria puede recoger varios cambios de la misma actuación sobre el mismo elemento, sin convertirse en log de toda operación técnica.

#### Auditoria.referencia_origen

> Procedencia recuperable de la actuación: proceso, tarea, integración, fuente u otro origen concreto cuando corresponda. Complementa el Tipo de origen y no inventa un Usuario Sistema para actuaciones automáticas.

#### Auditoria.referencia_actor

> Referencia contextual recuperable al Usuario actor conocido cuando resulte necesaria para interpretar históricamente la actuación. Complementa la asociación actor, sin sustituir una cuenta conocida por texto, crear otra identidad o confundir actor con elemento auditado.

#### Auditoria.referencia_correlacion

> Referencia funcional recuperable que permite reconocer otras Auditorias de una misma operación cuando exista correlación suficiente. No identificador técnico de transacción, asociación controlada implementada o permiso para ver registros de otro ámbito.

#### Auditoria.referencia_antecedente

> Referencia verificable a la actuación o registro previo al que se refiere una rectificación cuando exista. La nueva Auditoria no modifica, revierte por sí sola ni elimina el registro anterior.

#### Auditoria.cambios

> Contenido lógico estructurado de cambios relevantes de una única actuación sobre el elemento principal, serializado en string según el contrato de este perfil. Conserva antes/después distinguiendo valor conocido, ausencia, desconocimiento, no aplicación u omisión protegida. No JSON físico ni copia íntegra del elemento por defecto.

#### Auditoria.contexto_cambio

> Contexto suficiente para interpretar los cambios conservados, su alcance, representación y límites. No sustituye el histórico funcional ni afirma que un Resultado de auditoría sea cumplimiento del dominio.

#### Auditoria.contexto_temporal

> Contexto temporal conocido necesario para interpretar o correlacionar la actuación, con procedencia y precisión identificables. No timestamp técnico implementado por texto, hora inventada, orden causal demostrado o colección Fecha funcional por analogía.

#### Auditoria.referencia_condiciones

> Referencia recuperable a condiciones aplicables al registro y a la interpretación de la actuación, con alcance identificable. No autorización concedida por conservar una referencia.

#### Auditoria.referencia_fuente

> Procedencia identificable y recuperable de la información auditada, distinguiendo datos conocidos y límites de observación. No autenticidad, completitud o ausencia de otros hechos acreditadas por registrar una fuente.

#### Auditoria.referencia_politica

> Referencia recuperable a la política de auditabilidad efectivamente aplicable al registrar la actuación cuando corresponda. No copia de toda Configuracion, nueva clase de política o desactivación de auditabilidad desde esta Auditoria.

#### Auditoria.contexto_autorizacion

> Contexto recuperable de autorización pertinente a la actuación cuando sea necesario interpretarlo, sin copiar credenciales o conceder acceso de consulta por figurar como actor.

#### Auditoria.fundamento_registro

> Fundamento suficiente de la relevancia auditable y de la información conservada. Una Auditoria registrada queda inmutable; el registro no implementa por sí solo protección técnica o integridad de sus referencias.

#### Auditoria.limites_conservacion

> Alcance y límites conocidos de datos y evidencias conservados en este registro. No plazo de borrado, autorización para eliminar u ocultar Auditorias anteriores o sustituto de la política técnica pendiente.

#### Auditoria.incidencias

> Incidencias conocidas y límites de captura o interpretación conservados al registrar la actuación. No estado editable posterior, ausencia de error como prueba de éxito o mecanismo para completar el registro después.

#### Auditoria.observaciones

> Información complementaria pertinente conocida en el momento de registro, sin actualización posterior del registro inmutable ni almacenamiento libre de secretos.

## 3. Asociaciones

Cada multiplicidad corresponde a la clase junto a su extremo. Los nombres breves se identifican también por sus extremos para distinguir las asociaciones homónimas.

### 3.1. actor — Usuario / Auditoria

**Propietario:** Seguridad.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Usuario | actor | 0..1 |
| Auditoria | auditorias_originadas | 0..* |

> Relaciona una Auditoria con el Usuario actor cuando la actuación haya sido realizada mediante una cuenta identificable. Cada Auditoria puede disponer de cero o un Usuario actor y un Usuario puede originar cero o múltiples Auditorias. La ausencia de Usuario permite representar actuaciones automáticas y no elimina la obligación de conservar suficientemente el origen de la actuación.

### 3.2. accionAuditoria — Tipo / Auditoria

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | accion_auditoria | 1 |
| Auditoria | auditorias_por_accion | 0..* |

> Relaciona cada Auditoria con el Tipo que clasifica la acción principal realizada. Cada Auditoria debe disponer de exactamente una acción principal y un Tipo puede clasificar cero o múltiples Auditorias. La clasificación permanece extensible y no convierte las posibles acciones en clases independientes. Uso 011000, padre explícito 010. Opciones iniciales: 0110000001 created; 0110000002 updated; 0110000003 deleted; 0110000004 restored; 0110000005 login; 0110000006 logout; 0110000007 failed_login; 0110000008 password_change; 0110000009 export; 0110000010 import. Agrupador no seleccionable como valor final ni Initial value. La clasificación conserva el significado de la actuación observada y no sustituye sus hechos, autorización o Resultado funcional.

### 3.3. origenAuditoria — Tipo / Auditoria

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | origen_auditoria | 1 |
| Auditoria | auditorias_por_origen | 0..* |

> Relaciona cada Auditoria con el Tipo que clasifica el origen de la actuación. Cada Auditoria debe disponer de exactamente un origen y un Tipo puede clasificar cero o múltiples Auditorias. El origen permite interpretar actuaciones humanas, automáticas, programadas, administrativas, importadas, sincronizadas o procedentes de integraciones sin inventar un Usuario técnico obligatorio. Uso 011300, padre explícito 010. Opciones iniciales: 0113000001 usuario; 0113000002 automatico; 0113000003 programado; 0113000004 integracion; 0113000005 importacion; 0113000006 sincronizacion; 0113000007 administracion. Agrupador no seleccionable como valor final ni Initial value. La clasificación conserva el significado de la actuación observada y no sustituye sus hechos, autorización o Resultado funcional.

### 3.4. resultadoAuditoria — Tipo / Auditoria

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | resultado_auditoria | 0..1 |
| Auditoria | auditorias_por_resultado | 0..* |

> Relaciona una Auditoria con el Tipo que clasifica separadamente su Resultado cuando dicho desenlace resulte necesario para interpretar la actuación. Cada Auditoria puede disponer de cero o un Resultado de Auditoria y un Tipo puede clasificar cero o múltiples Auditorias. El Resultado no sustituye los resultados funcionales propios de los conceptos del dominio. Uso 011800, padre explícito 010. Opciones iniciales: 0118000001 realizado; 0118000002 no_realizado; 0118000003 parcial; 0118000004 indeterminado. Agrupador no seleccionable como valor final ni Initial value. La clasificación conserva el significado de la actuación observada y no sustituye sus hechos, autorización o Resultado funcional.

## 4. Contratos y restricciones

### 4.1. Contratos de registro, consulta y gobierno

**Identidad y referencias.** Cada Auditoria identifica exactamente un elemento principal, con clase/naturaleza y registro concretos interpretables. No confundirlo con Usuario actor, origen o solicitante de consulta. Una operación con varios elementos puede producir varias Auditorias; la correlación relaciona la actuación, no crea permiso de consulta ni sustituye relaciones del dominio. referencia_elemento/actor/origen/correlacion/antecedente no implementan vínculos heterogéneos controlados por ser strings. Antes de operaciones dependientes: cerrar identificación, admisibilidad, equivalencia, integridad, ámbito, recuperación histórica y correlación suficientes. Un Usuario conocido se conserva en actor; no hacerlo desaparecer por baja, SET NULL histórico o lectura desde una cuenta actualmente cambiada. Actuación automática no obliga a crear Usuario Sistema.

**Inmutabilidad.** Las dieciocho propiedades se declaran ReadOnly y no se introducen flags activo o marcas updated_at/deleted_at que sugieran modificación/borrado. La restricción también protege clasificaciones y relaciones: no reasignar actor, origen, elemento, Resultado o cambios de una Auditoria ya registrada. ReadOnly en UML no demuestra almacenamiento protegido, permisos de escritura, integridad o transacciones ejecutadas. Antes de registro real concretar inicialización completa, validaciones, atomicidad y garantías de inmutabilidad. Si una actuación evoluciona o se rectifica, conservar el nuevo hecho/registro correspondiente, sin completar retroactivamente una Auditoria pendiente. No mezclar ciclo mutable de la actuación con registro inmutable.

**Cambio e histórico funcional.** Auditoria complementa, no sustituye, los hechos de Pago, AlumnoActaTraslado, reconocimiento, participación, seguridad u otros. No capturar un cambio por cada modificación física sin relevancia funcional. Cambios anteriores/posteriores se expresan por el contrato lógico junto al atributo; no copia indiscriminada del elemento o datos de credenciales. contexto_autorizacion no concede acceso; referencia_politica conserva procedencia cuando sea relevante sin aplicar una política actual al pasado. Antecedentes y correlación necesitan diseño suficiente antes de poder reconstruir operaciones.

**Acción, origen y Resultado.** Acciones iniciales 011000 se reutilizan de forma contextual: created/updated describen acciones sobre el elemento auditado, no modificación de la Auditoria; deleted conserva el significado de baja/desactivación o hecho observado según contexto, sin autorizar borrado físico; restored no crea capacidad de restaurar no definida por el dominio. failed_login identifica el intento fallido de acceso específico, sin exigir registrar secretos o un Usuario ficticio. export/import no crean capacidades de exportación/importación universales. Clasificar un hecho no lo ejecuta.

Origen 011300 concreto y obligatorio, sin deducirlo únicamente de tener o no actor. programado, integración, importación, sincronización o administración pueden tener procedencia humana o cuentas conocidas que deben conservarse cuando correspondan. Elegir la clasificación principal según el hecho observado y conservar matices en referencia_origen/contexto_actuacion. Resultado 011800 opcional: realizado, no_realizado, parcial, indeterminado con hechos suficientes. No ausencia como no_realizado, ni error como ausencia de efectos, ni realizado como requisito académico satisfecho. El Resultado de Auditoria no reemplaza desenlaces del dominio.

La rama histórica 011100 mezcla etiquetas y descripciones técnicas —warning asociado a error interno e info a advertencias/efectos parciales—. Se preserva como evidencia, sin ofrecerla indistintamente con 011800 en resultado_auditoria. success puede orientar realizado sólo si se confirma alcance; invalid/unauthorized orientan rechazo conforme al hecho, sin negar efectos anteriores; warning requiere determinar si hubo efectos o incertidumbre; info no equivale universalmente a parcial. Sin conversión automática entre etiquetas.

**Consulta protegida.** RF-AUD-009/RN-AUD-021 reservan exclusivamente la consulta al Administrador del Sistema en su contexto y con autorización efectiva específica de ámbito/contenido. Gestor, Instructor, Alumno u otro Usuario no obtiene acceso por ser actor, conocer el elemento, administrar otra actuación o disponer de permiso genérico. La condición administrativa tampoco da acceso universal. Comprobar alcance antes de recuperar/presentar; correlación y búsquedas no amplían permisos. Distinguir coincidencias, ausencia de coincidencias dentro de lo consultado, impedimento y resultado limitado/indeterminado. Consulta vacía no demuestra ausencia histórica de actuaciones; no modificar Auditorias al consultar. No se crea una nueva clase o permiso genérico desde este diagrama.

**Auditabilidad y Configuracion.** Sólo el Administrador del Sistema determina ámbitos configurables dentro de límites superiores. Desactivación diferida: solicitud, periodo de seguridad prudencial y refrendo válido posterior; mientras no se perfeccione continúa auditándose. Solicitud, refrendo, cancelación/inefectividad y cambio efectivo conservan trazabilidad. No duración inventada, desactivación inmediata, hueco de auditoría u ocultación de registros previos por configuración. DC-031/Configuracion mantienen su contrato y pendientes de la política; referencia_politica no añade una clase ConfiguracionAuditoria ni una asociación nueva de configuración por registro. Antes de administrar cambios efectivos cerrar representación, granularidad, periodo y refrendo conforme a sus fuentes. Activación protegida no recibe automáticamente el mismo periodo.

**Tiempo, evidencias y medios.** El vigente diferencia marcas técnicas del registro y Fecha funcional. No se ha concretado aquí un hecho funcional propio que justifique una colección Fecha: no se crean usos/hojas Fecha por analogía. Los antiguos fecha_hora/created_at se tratan como necesidad de determinar cuándo se produjo y registró la actuación, pero no se recuperan timestamps técnicos en esta fase ni se esconden dentro de una Fecha funcional. contexto_temporal no implementa ese reloj u orden causal. Antes de registro/consulta temporal resolver instante de actuación y de registro cuando difieran, procedencia, precisión/zona y correlación necesarios; no inventar hora o cronología desde orden de ID.

Sin colección Enlace o contacto por rutina. Auditoria no es un nuevo propietario maestro de Direccion/Email/Telefono ni PersonaContacto. Los medios siguen en Persona u otro propietario admitido y la baja no destruye identidad/histórico. Si una actuación futura necesita contenido documental, conservar referencia/representación autorizada y recuperable sin modificar Documento externo o copiar datos completos innecesarios. La inmutabilidad del registro no demuestra que un enlace externo mutable conserve la misma evidencia. El lote anterior de contactos/localización permanece diferido.

**Diseño posterior.** No se restauran Auditable/AuditObserver/AuditService, estereotipo particionable, IP/user_agent, SQL/JSON físico, motor, librería o índices. Se mantiene la necesidad de dimensionar particionamiento/archivado/protección antes del diseño técnico, sin declarar borrado/ocultación permitido por alto volumen. Auditoria no se audita recursivamente por defecto; resolver protección de infraestructura sin cadena infinita. Este perfil no implementa registro, validación, consultas o gobierno de auditabilidad; los pendientes esenciales se resuelven antes de operaciones dependientes, no se rellenan con datos ficticios.

## 5. Catálogos del perfil

La selección de Tipo depende del uso y de Configuracion efectiva, diferenciada de los permisos. Los códigos siguientes documentan opciones iniciales; no acreditan su carga en la base de datos.

| Código funcional | Opción inicial |
|---|---|
| 0110000001 | created |
| 0110000002 | updated |
| 0110000003 | deleted |
| 0110000004 | restored |
| 0110000005 | login |
| 0110000006 | logout |
| 0110000007 | failed_login |
| 0110000008 | password_change |
| 0110000009 | export |
| 0110000010 | import |

| Código funcional | Opción inicial |
|---|---|
| 0113000001 | usuario |
| 0113000002 | automatico |
| 0113000003 | programado |
| 0113000004 | integracion |
| 0113000005 | importacion |
| 0113000006 | sincronizacion |
| 0113000007 | administracion |

| Código funcional | Opción inicial |
|---|---|
| 0118000001 | realizado |
| 0118000002 | no_realizado |
| 0118000003 | parcial |
| 0118000004 | indeterminado |

## 6. Correspondencia y verificación

Contraste documental con `cursos(1).xmi` del 19 de noviembre de 2026: las descripciones de 1 clases, 18 atributos y 4 asociaciones coinciden con las fuentes vigentes. Tipos, multiplicidades y propiedades de las tablas se obtienen de esa exportación. No se ha modificado el modelo por esta transferencia.

Los JPG conservan comprobación visual independiente. El cierre documental no acredita un ERD validado, tablas creadas, controles ejecutados, permisos probados ni persistencia histórica implementada. La asociación tipoFecha de DC-018 está presente en cursos(1).xmi, con propietario Tiempo conforme a la decisión vigente.
