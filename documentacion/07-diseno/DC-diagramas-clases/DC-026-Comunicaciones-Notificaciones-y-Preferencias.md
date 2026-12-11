# DC-026 — Comunicaciones, notificaciones y preferencias

**Descripción:** Define el perfil completo de las cinco clases de comunicaciones, separando contenido reutilizable/concreto, estados generales e individuales, canales/destinos/resultados por destinatario y reglas personales estructuradas, con Fechas e histórico propios.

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
| Identificador | DC-026 |
| Versión | 1.1 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-19 |

## 1. Alcance y referencias

5 clases propias (PlantillaNotificacion, Notificacion, NotificacionDestinatario, Recordatorio, PreferenciaComunicacion), 110 atributos y 15 asociaciones del alcance documental. Las clases referenciadas conservan sus perfiles responsables. La definición de este diseño no acredita su implementación.

DC-000 define los criterios comunes; DC-016, DC-018, DC-025 y DC-031 los mecanismos transversales. Las referencias nominales identifican responsabilidades sin acreditar implementación.

## 2. Clases y atributos

### 2.1. PlantillaNotificacion

**Paquete propietario:** Comunicaciones.

> Representa una definición reutilizable utilizada como base para generar cero o múltiples Notificaciones. Cada PlantillaNotificacion debe disponer de una clasificación funcional principal de comunicación mediante exactamente un Tipo y puede disponer de un canal sugerido mediante cero o un Tipo. El canal sugerido constituye una entrada para la resolución posterior y no obliga al canal previsto o efectivo de cada destinatario. Las modificaciones posteriores de la plantilla no deben reinterpretar las Notificaciones históricas ya materializadas.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| descripcion | string | 0..1 | — | — |
| asunto | string | 0..1 | — | — |
| cuerpo | string | 1 | — | — |
| variables_permitidas | string | 0..1 | — | — |
| version_contenido | string | 0..1 | — | — |
| contexto_reutilizacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### PlantillaNotificacion.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### PlantillaNotificacion.codigo

> Referencia funcional de la plantilla en su ámbito cuando exista; no clave única global, selección por defecto o autorización de uso.

#### PlantillaNotificacion.nombre

> Denominación legible y no vacía de la definición reutilizable, sin clave única global por nombre.

#### PlantillaNotificacion.descripcion

> Descripción del alcance de reutilización de esta plantilla y sus condiciones conocidas.

#### PlantillaNotificacion.asunto

> Asunto base cuando sea pertinente al canal o contenido; no obligatorio para todos los canales.

#### PlantillaNotificacion.cuerpo

> Contenido base reutilizable, con variables declaradas cuando proceda. No código ejecutable, comunicación concreta ya generada o contenido válido automáticamente para cualquier canal.

#### PlantillaNotificacion.variables_permitidas

> Declaración lógica estructurada de variables admisibles, serializada en string según el contrato del perfil. Identifica nombre, tipo y obligatoriedad, sin expresiones ejecutables o acceso arbitrario a datos.

#### PlantillaNotificacion.version_contenido

> Referencia legible de la versión de contenido conocida. No implementa versiones inmutables o reconstrucción histórica por disponer de una etiqueta.

#### PlantillaNotificacion.contexto_reutilizacion

> Finalidad y alcance de uso de la plantilla, diferenciados de la identidad de la comunicación concreta o del canal efectivo de cada destinatario.

#### PlantillaNotificacion.referencia_condiciones

> Referencia recuperable a condiciones conocidas aplicables a esta definición, hecho o particularización, con alcance y procedencia interpretables. No autorización, configuración efectiva o cumplimiento acreditado por anotar una referencia.

#### PlantillaNotificacion.referencia_fuente

> Procedencia identificable y recuperable de la información conservada; permite distinguir propuesta, declaración y hecho conocido, sin atribuir oficialidad o suficiencia por registrar una fuente.

#### PlantillaNotificacion.fundamento_registro

> Fundamento suficiente para conservar esta definición reutilizable o reconocer su equivalencia, sin generarla o elegirla como predeterminada por defecto.

#### PlantillaNotificacion.limites_conservacion

> Alcance y límites conocidos de información e histórico conservados. Los valores actuales, Auditoria, Enlace y timestamps no sustituyen antecedentes funcionales recuperables.

#### PlantillaNotificacion.incidencias

> Incidencias conocidas de este elemento y consecuencias interpretables. Ausencia no demuestra ejecución, entrega, lectura, aceptación o condiciones satisfechas.

#### PlantillaNotificacion.enlaces

> Referencias documentales y evidencias propias de este elemento mediante Enlace, conservando su único elemento asociado. No prueba suficiente de entrega, consentimiento o histórico íntegro por disponer de una URL.

#### PlantillaNotificacion.observaciones

> Información complementaria pertinente al elemento; no sustituye identidad, contenido, destinatario, condiciones o hechos históricos esenciales.

#### PlantillaNotificacion.activo

> Disponibilidad operativa del registro en los usos admitidos. Desactivar no cancela automáticamente comunicaciones, borra historia, elimina destinatarios o acredita un resultado.

#### PlantillaNotificacion.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### PlantillaNotificacion.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### PlantillaNotificacion.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.2. Notificacion

**Paquete propietario:** Comunicaciones.

> Representa una comunicación concreta generada, programada o registrada por el sistema y posee ciclo de vida propio. Cada Notificacion debe disponer de exactamente un Tipo que determine su clasificación funcional de comunicación y exactamente un Tipo que determine su estado general vigente. Puede existir antes de materializar destinatarios, puede originarse desde una PlantillaNotificacion, Recordatorio u otro hecho funcional y puede disponer de Fechas funcionales conforme al mecanismo transversal de Fecha. Su estado general no sustituye los estados, canales, destinos ni resultados individuales conservados mediante NotificacionDestinatario.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| asunto | string | 0..1 | — | — |
| contenido | string | 0..1 | — | — |
| referencia_contenido | string | 0..1 | — | — |
| variables_utilizadas | string | 0..1 | — | — |
| motivo | string | 0..1 | — | — |
| referencia_origen | string | 0..1 | — | — |
| contexto_comunicacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| referencia_configuracion | string | 0..1 | — | — |
| contexto_generacion | string | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| fechas_comunicacion | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### Notificacion.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### Notificacion.codigo

> Referencia funcional de la comunicación concreta en su ámbito, cuando exista; no identidad global, de intento o de destinatario.

#### Notificacion.asunto

> Asunto común generado cuando proceda. Un canal sin asunto no obliga a fabricarlo.

#### Notificacion.contenido

> Contenido común concreto generado o registrado cuando se conozca. Un borrador puede no tenerlo; antes de comunicar debe existir contenido suficiente, conservado sin reinterpretarlo desde una plantilla mutable.

#### Notificacion.referencia_contenido

> Referencia verificable al contenido común cuando no se conserve íntegramente aquí, con integridad y recuperación suficientes antes del uso. No contenido histórico acreditado por una URL mutable.

#### Notificacion.variables_utilizadas

> Valores comunes utilizados al materializar el contenido, como representación lógica estructurada. No datos personales de todos los destinatarios por rutina ni acceso dinámico a datos cambiantes para reconstruir el pasado.

#### Notificacion.motivo

> Motivo conocido de la comunicación; no modifica o acredita el hecho del dominio que la origina.

#### Notificacion.referencia_origen

> Referencia verificable al hecho o contexto originario cuando exista, con naturaleza y ámbito interpretables. No relación heterogénea controlada implementada por string.

#### Notificacion.contexto_comunicacion

> Contexto y alcance comunes de esta comunicación, independientes de plantilla, recordatorio, ciclo individual y destino de contacto.

#### Notificacion.referencia_condiciones

> Referencia recuperable a condiciones conocidas aplicables a esta definición, hecho o particularización, con alcance y procedencia interpretables. No autorización, configuración efectiva o cumplimiento acreditado por anotar una referencia.

#### Notificacion.referencia_fuente

> Procedencia identificable y recuperable de la información conservada; permite distinguir propuesta, declaración y hecho conocido, sin atribuir oficialidad o suficiencia por registrar una fuente.

#### Notificacion.referencia_configuracion

> Referencia recuperable a la Configuracion efectiva que influyó en decisiones comunes cuando deba conservarse. No copiar íntegramente parámetros por defecto o resolverlos desde su valor actual para el histórico.

#### Notificacion.contexto_generacion

> Condiciones y circunstancias conocidas de generación o registro del contenido común. Generar no equivale a intentar enviar, entregar, leer o confirmar.

#### Notificacion.fundamento_registro

> Fundamento suficiente para conservar esta comunicación y sus hechos conocidos. No autorización de comunicación inferida de la existencia del registro.

#### Notificacion.fechas_comunicacion

> Fechas funcionales propias de Notificacion. Uso 222930, padre 220: 2229300001 Generación conocida; 2229300002 Programación general; 2229300003 Cancelación general. Cada Fecha conserva elemento asociado único, Tipo, naturaleza, precisión, fuente y episodio. No una instancia por hoja obligatoria o unicidad por Tipo; no sustituye el histórico de intentos o copia Fechas del hecho originario.

#### Notificacion.limites_conservacion

> Alcance y límites conocidos de información e histórico conservados. Los valores actuales, Auditoria, Enlace y timestamps no sustituyen antecedentes funcionales recuperables.

#### Notificacion.incidencias

> Incidencias conocidas de este elemento y consecuencias interpretables. Ausencia no demuestra ejecución, entrega, lectura, aceptación o condiciones satisfechas.

#### Notificacion.enlaces

> Referencias documentales y evidencias propias de este elemento mediante Enlace, conservando su único elemento asociado. No prueba suficiente de entrega, consentimiento o histórico íntegro por disponer de una URL.

#### Notificacion.observaciones

> Información complementaria pertinente al elemento; no sustituye identidad, contenido, destinatario, condiciones o hechos históricos esenciales.

#### Notificacion.activo

> Disponibilidad operativa del registro en los usos admitidos. Desactivar no cancela automáticamente comunicaciones, borra historia, elimina destinatarios o acredita un resultado.

#### Notificacion.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### Notificacion.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### Notificacion.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.3. NotificacionDestinatario

**Paquete propietario:** Comunicaciones.

> Representa la materialización contextual e histórica de una Notificacion para un único destinatario funcional. Cada NotificacionDestinatario pertenece a exactamente una Notificacion y debe conservar la información individual necesaria para interpretar la comunicación, incluyendo estado de comunicación vigente obligatorio, canal previsto cuando resulte aplicable, canal efectivo cuando haya sido resuelto, resultado vigente o consolidado cuando exista, destino utilizado, Fechas, intentos, errores, reintentos y demás hechos relevantes. El destinatario puede ser de naturaleza heterogénea y no se confunde con el dato de contacto utilizado.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| referencia_destinatario | string | 1 | — | — |
| contexto_destinatario | string | 1 | — | — |
| referencia_medio_contacto | string | 0..1 | — | — |
| destino_previsto | string | 0..1 | — | — |
| destino_utilizado | string | 0..1 | — | — |
| contexto_seleccion | string | 0..1 | — | — |
| referencia_configuracion | string | 0..1 | — | — |
| referencia_preferencias | string | 0..1 | — | — |
| contenido_individual | string | 0..1 | — | — |
| referencia_contenido | string | 0..1 | — | — |
| numero_intentos | int | 0..1 | — | — |
| error_mensaje | string | 0..1 | — | — |
| lectura_confirmada | boolean | 0..1 | — | — |
| confirmacion_recibida | boolean | 0..1 | — | — |
| referencia_historico | string | 0..1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| fundamento_materializacion | string | 1 | — | — |
| fechas_destinatario | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### NotificacionDestinatario.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### NotificacionDestinatario.referencia_destinatario

> Referencia verificable a exactamente un destinatario funcional, con naturaleza, ámbito e identidad interpretables. No se confunde con su Email, Telefono, Direccion, Usuario o papel contextual y no implementa integridad heterogénea por ser texto.

#### NotificacionDestinatario.contexto_destinatario

> Contexto por el que la comunicación corresponde a este destinatario y alcance de su materialización. Una Persona no se duplica por actuar como Alumno, Instructor u otro papel.

#### NotificacionDestinatario.referencia_medio_contacto

> Referencia verificable al medio de contacto seleccionado cuando corresponda, conservando su propietario y procedencia. No segundo propietario de Email/Telefono/Direccion ni vínculo a un medio actual como sustituto del destino histórico.

#### NotificacionDestinatario.destino_previsto

> Valor o localizador de destino previsto, conservado sólo cuando sea relevante, con canal y contexto interpretables. No dato maestro nuevo de contacto ni destino utilizado inferido de la previsión.

#### NotificacionDestinatario.destino_utilizado

> Valor o localizador de destino efectivamente usado en el hecho individual vigente identificado por contexto y Fechas. Es un dato histórico de comunicación, no un medio maestro duplicado; varios intentos/destinos requieren historia suficiente antes de sobrescribirlo.

#### NotificacionDestinatario.contexto_seleccion

> Fundamento y condiciones conocidas de selección individual de canal/destino, incluidos cambios respecto de la previsión. No ejecución, entrega o facultad acreditada por texto.

#### NotificacionDestinatario.referencia_configuracion

> Referencia recuperable al contexto de Configuracion efectiva aplicado al destinatario cuando sea necesario para interpretar la decisión histórica.

#### NotificacionDestinatario.referencia_preferencias

> Referencia recuperable a particularizaciones y restricciones personales realmente aplicadas cuando sean relevantes; una preferencia actual mutable no demuestra cuál se utilizó antes.

#### NotificacionDestinatario.contenido_individual

> Contenido individual materializado cuando difiera del común y deba conservarse para interpretar qué se comunicó. No se reconstruye retroactivamente desde datos actuales de Persona o plantilla.

#### NotificacionDestinatario.referencia_contenido

> Referencia verificable al contenido individual conservado cuando no se guarde íntegramente aquí; debe permitir recuperación suficiente antes de operar.

#### NotificacionDestinatario.numero_intentos

> Número conocido de intentos individuales realizados en el alcance conservado, no negativo. Vacío significa conocimiento insuficiente; cero sólo si se conoce ausencia de intentos. No crea intentos, prueba entrega o sustituye su historia.

#### NotificacionDestinatario.error_mensaje

> Información conocida del error individual vigente con alcance y episodio interpretables. No historial completo de errores, resultado universal o prueba de ausencia de entrega.

#### NotificacionDestinatario.lectura_confirmada

> Conocimiento explícito de lectura en el alcance individual conservado cuando el canal permita acreditarla. Vacío expresa indeterminación; entrega o ausencia de error no permiten inferir true.

#### NotificacionDestinatario.confirmacion_recibida

> Conocimiento explícito de confirmación de la comunicación cuando resulte aplicable y exista fundamento. No se infiere de envío, entrega o lectura.

#### NotificacionDestinatario.referencia_historico

> Referencia recuperable al conjunto de hechos de intentos, reintentos, canales, destinos, contenido y resultados cuando corresponda. No historial implementado por registrar una referencia; cerrar su representación e integridad antes de escrituras dependientes.

#### NotificacionDestinatario.referencia_condiciones

> Referencia recuperable a condiciones conocidas aplicables a esta definición, hecho o particularización, con alcance y procedencia interpretables. No autorización, configuración efectiva o cumplimiento acreditado por anotar una referencia.

#### NotificacionDestinatario.referencia_fuente

> Procedencia identificable y recuperable de la información conservada; permite distinguir propuesta, declaración y hecho conocido, sin atribuir oficialidad o suficiencia por registrar una fuente.

#### NotificacionDestinatario.fundamento_materializacion

> Fundamento suficiente de la materialización para este destinatario y sus hechos conocidos. No autorización de envío inferida de tener contacto o ser destinatario.

#### NotificacionDestinatario.fechas_destinatario

> Fechas funcionales propias de NotificacionDestinatario. Uso 222931, padre 220: 2229310001 Materialización; 2229310002 Programación individual; 2229310003 Intento de comunicación; 2229310004 Envío conocido; 2229310005 Entrega conocida; 2229310006 Lectura conocida; 2229310007 Confirmación conocida; 2229310008 Resultado conocido; 2229310009 Cancelación individual. Cada Fecha conserva elemento asociado único, Tipo, naturaleza, precisión, fuente y episodio. No una instancia por hoja obligatoria o unicidad por Tipo; no sustituye el histórico de intentos o copia Fechas del hecho originario.

#### NotificacionDestinatario.limites_conservacion

> Alcance y límites conocidos de información e histórico conservados. Los valores actuales, Auditoria, Enlace y timestamps no sustituyen antecedentes funcionales recuperables.

#### NotificacionDestinatario.incidencias

> Incidencias conocidas de este elemento y consecuencias interpretables. Ausencia no demuestra ejecución, entrega, lectura, aceptación o condiciones satisfechas.

#### NotificacionDestinatario.enlaces

> Referencias documentales y evidencias propias de este elemento mediante Enlace, conservando su único elemento asociado. No prueba suficiente de entrega, consentimiento o histórico íntegro por disponer de una URL.

#### NotificacionDestinatario.observaciones

> Información complementaria pertinente al elemento; no sustituye identidad, contenido, destinatario, condiciones o hechos históricos esenciales.

#### NotificacionDestinatario.activo

> Disponibilidad operativa del registro en los usos admitidos. Desactivar no cancela automáticamente comunicaciones, borra historia, elimina destinatarios o acredita un resultado.

#### NotificacionDestinatario.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### NotificacionDestinatario.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### NotificacionDestinatario.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.4. Recordatorio

**Paquete propietario:** Comunicaciones.

> Representa la planificación de una acción futura destinada a advertir sobre una Fecha, plazo, circunstancia o hecho funcional. Mantiene identidad propia diferenciada de Notificacion, Fecha y EventoCalendario, puede disponer de Fechas funcionales y puede generar cero o múltiples Notificaciones. Su origen funcional puede ser heterogéneo y extensible sin crear una superclase artificial para todos los conceptos recordables. La modificación o cancelación posterior de un Recordatorio no elimina las Notificaciones históricas ya generadas.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| descripcion | string | 0..1 | — | — |
| referencia_origen | string | 0..1 | — | — |
| contexto_recordatorio | string | 1 | — | — |
| referencia_regla | string | 0..1 | — | — |
| condicion_activacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| contexto_planificacion | string | 0..1 | — | — |
| contexto_cancelacion | string | 0..1 | — | — |
| referencia_configuracion | string | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| fechas_recordatorio | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### Recordatorio.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### Recordatorio.codigo

> Referencia funcional del recordatorio cuando exista, sin identidad global de comunicación, evento o regla.

#### Recordatorio.nombre

> Denominación legible y no vacía de la actuación futura de aviso; no Notificacion ya generada.

#### Recordatorio.descripcion

> Descripción complementaria de lo que debe recordarse, sin reemplazar hecho originario, condiciones o Fechas.

#### Recordatorio.referencia_origen

> Referencia verificable al origen heterogéneo cuando sea necesario para interpretar lo recordado. No conexión estructural controlada a cualquier clase implementada por string.

#### Recordatorio.contexto_recordatorio

> Contexto suficiente para interpretar qué se debe recordar y con qué alcance, conservando identidad propia respecto de Notificacion, EventoCalendario y Fecha.

#### Recordatorio.referencia_regla

> Referencia verificable a la regla admitida de activación o recurrencia cuando exista. Una frecuencia no implementa motor de tareas o permiso para comunicar.

#### Recordatorio.condicion_activacion

> Condiciones conocidas de aplicabilidad de la actuación futura, con fuentes y límites interpretables. No ejecuta comprobaciones ni genera una Notificacion por estar informado.

#### Recordatorio.referencia_condiciones

> Referencia recuperable a condiciones conocidas aplicables a esta definición, hecho o particularización, con alcance y procedencia interpretables. No autorización, configuración efectiva o cumplimiento acreditado por anotar una referencia.

#### Recordatorio.referencia_fuente

> Procedencia identificable y recuperable de la información conservada; permite distinguir propuesta, declaración y hecho conocido, sin atribuir oficialidad o suficiencia por registrar una fuente.

#### Recordatorio.contexto_planificacion

> Circunstancias conocidas de programación y recurrencia del aviso. La Fecha del origen sigue perteneciendo a su hecho responsable; no copia contradictoria de un vencimiento oficial.

#### Recordatorio.contexto_cancelacion

> Fundamento y alcance de una cancelación o retirada futura cuando exista. No borra Notificaciones ya generadas ni acredita que nunca hubo actuación.

#### Recordatorio.referencia_configuracion

> Referencia recuperable a la Configuracion efectiva que condiciona el recordatorio cuando deba conservarse.

#### Recordatorio.fundamento_registro

> Fundamento suficiente para conservar esta actuación futura, sin crear avisos o eventos de calendario automáticamente.

#### Recordatorio.fechas_recordatorio

> Fechas funcionales propias de Recordatorio. Uso 222932, padre 220: 2229320001 Planificación de actuación; 2229320002 Activación conocida; 2229320003 Generación conocida de aviso; 2229320004 Cancelación; 2229320005 Fin de aplicabilidad. Cada Fecha conserva elemento asociado único, Tipo, naturaleza, precisión, fuente y episodio. No una instancia por hoja obligatoria o unicidad por Tipo; no sustituye el histórico de intentos o copia Fechas del hecho originario.

#### Recordatorio.limites_conservacion

> Alcance y límites conocidos de información e histórico conservados. Los valores actuales, Auditoria, Enlace y timestamps no sustituyen antecedentes funcionales recuperables.

#### Recordatorio.incidencias

> Incidencias conocidas de este elemento y consecuencias interpretables. Ausencia no demuestra ejecución, entrega, lectura, aceptación o condiciones satisfechas.

#### Recordatorio.enlaces

> Referencias documentales y evidencias propias de este elemento mediante Enlace, conservando su único elemento asociado. No prueba suficiente de entrega, consentimiento o histórico íntegro por disponer de una URL.

#### Recordatorio.observaciones

> Información complementaria pertinente al elemento; no sustituye identidad, contenido, destinatario, condiciones o hechos históricos esenciales.

#### Recordatorio.activo

> Disponibilidad operativa del registro en los usos admitidos. Desactivar no cancela automáticamente comunicaciones, borra historia, elimina destinatarios o acredita un resultado.

#### Recordatorio.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### Recordatorio.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### Recordatorio.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.5. PreferenciaComunicacion

**Paquete propietario:** Comunicaciones.

> Representa el único conjunto estructurado opcional de particularizaciones personales de comunicación de una Persona, con reglas lógicas serializadas que pueden abarcar múltiples clasificaciones, canales y condiciones. Los valores ausentes se resuelven desde Configuracion efectiva; una preferencia aplicable prevalece dentro de los límites permitidos, sin habilitar capacidades desactivadas o contradecir obligaciones superiores. Sus cambios afectan al futuro y no reinterpretan comunicaciones históricas. No se crean instancias por combinación, datos maestros de contacto o una identidad distinta de Persona; la persistencia física de las reglas permanece separada del contrato lógico.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| contexto_preferencias | string | 1 | — | — |
| reglas | string | 1 | — | — |
| referencia_configuracion_base | string | 0..1 | — | — |
| fundamento_particularizacion | string | 0..1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### PreferenciaComunicacion.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### PreferenciaComunicacion.contexto_preferencias

> Ámbito y contexto personal de las particularizaciones de esta Persona, con condiciones y procedencia interpretables. No múltiples instancias por clasificación/canal ni Configuracion maestra de Empresa.

#### PreferenciaComunicacion.reglas

> Contenido lógico estructurado de las particularizaciones, serializado en string como JSON conforme al contrato del perfil: version=1 y reglas por clasificaciones de comunicación, canales y condiciones. No texto libre ejecutable, permisos concedidos o columna física JSON decidida por el tipo UML.

#### PreferenciaComunicacion.referencia_configuracion_base

> Referencia recuperable a la Configuracion efectiva que sustentó la inicialización cuando sea relevante. Mantener sólo particularizaciones personales; no copia permanente de todos los valores por defecto.

#### PreferenciaComunicacion.fundamento_particularizacion

> Fundamento conocido de las particularizaciones y de su mantenimiento autorizado. No acredita por sí solo consentimiento, habilitación de canal o obligación superior.

#### PreferenciaComunicacion.referencia_condiciones

> Referencia recuperable a condiciones conocidas aplicables a esta definición, hecho o particularización, con alcance y procedencia interpretables. No autorización, configuración efectiva o cumplimiento acreditado por anotar una referencia.

#### PreferenciaComunicacion.referencia_fuente

> Procedencia identificable y recuperable de la información conservada; permite distinguir propuesta, declaración y hecho conocido, sin atribuir oficialidad o suficiencia por registrar una fuente.

#### PreferenciaComunicacion.fundamento_registro

> Fundamento suficiente para materializar este único conjunto de particularizaciones para la Persona; ausencia de conjunto o regla aplicable conserva fallback a Configuracion.

#### PreferenciaComunicacion.limites_conservacion

> Alcance y límites conocidos de información e histórico conservados. Los valores actuales, Auditoria, Enlace y timestamps no sustituyen antecedentes funcionales recuperables.

#### PreferenciaComunicacion.incidencias

> Incidencias conocidas de este elemento y consecuencias interpretables. Ausencia no demuestra ejecución, entrega, lectura, aceptación o condiciones satisfechas.

#### PreferenciaComunicacion.enlaces

> Referencias documentales y evidencias propias de este elemento mediante Enlace, conservando su único elemento asociado. No prueba suficiente de entrega, consentimiento o histórico íntegro por disponer de una URL.

#### PreferenciaComunicacion.observaciones

> Información complementaria pertinente al elemento; no sustituye identidad, contenido, destinatario, condiciones o hechos históricos esenciales.

#### PreferenciaComunicacion.activo

> Disponibilidad operativa del registro en los usos admitidos. Desactivar no cancela automáticamente comunicaciones, borra historia, elimina destinatarios o acredita un resultado.

#### PreferenciaComunicacion.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### PreferenciaComunicacion.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### PreferenciaComunicacion.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 3. Asociaciones

Cada multiplicidad corresponde a la clase junto a su extremo. Los nombres breves se identifican también por sus extremos para distinguir las asociaciones homónimas.

### 3.1. preferenciasComunicacion — Persona / PreferenciaComunicacion

**Propietario:** Personas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Persona | persona | 1 |
| PreferenciaComunicacion | preferencia_comunicacion | 0..1 |

> Relaciona una Persona con su conjunto estructurado de preferencias y particularizaciones personales de comunicación. Una Persona puede no disponer de PreferenciaComunicacion materializada o disponer como máximo de una. Cuando no exista una preferencia personal aplicable a una determinada clasificación, canal o condición, se utilizará la Configuracion efectiva de la Empresa. La preferencia personal aplicable prevalece sobre el valor general configurable dentro de los límites permitidos, pero no puede habilitar funciones o canales deshabilitados por la Configuracion efectiva ni contradecir reglas superiores obligatorias. La asociación no determina la futura representación física de las preferencias.

### 3.2. plantillaNotificacion — PlantillaNotificacion / Notificacion

**Propietario:** Comunicaciones.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| PlantillaNotificacion | plantilla | 0..1 |
| Notificacion | notificaciones_generadas | 0..* |

> Relaciona una Notificacion con la PlantillaNotificacion utilizada como base cuando exista. Cada Notificacion puede haberse generado sin plantilla o utilizar como máximo una PlantillaNotificacion, mientras una PlantillaNotificacion puede servir de base a cero o múltiples Notificaciones. La relación conserva el origen reutilizable de la comunicación sin hacer que cambios posteriores de la plantilla modifiquen retrospectivamente las Notificaciones ya materializadas.

### 3.3. destinatariosNotificacion — Notificacion / NotificacionDestinatario

**Propietario:** Comunicaciones.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Notificacion | notificacion | 1 |
| NotificacionDestinatario | destinatarios | 0..* |

> Relaciona una Notificacion con sus materializaciones individuales por destinatario. Cada NotificacionDestinatario pertenece a exactamente una Notificacion y una Notificacion puede disponer de cero o múltiples NotificacionDestinatario a lo largo de su ciclo de vida. La multiplicidad cero permite que la Notificacion exista antes de materializar destinatarios; cuando se materialice para comunicación efectiva deberá cumplir las reglas de negocio que exijan uno o varios destinatarios.

### 3.4. prioridad — Notificacion / Tipo

**Propietario:** Comunicaciones.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Notificacion | notificaciones_por_prioridad | 0..* |
| Tipo | prioridad | 0..1 |

> Clasifica opcionalmente la prioridad común de una Notificacion. Es criterio de orden o tratamiento, sin permiso de envío, entrega garantizada o sustitución de preferencias y obligaciones. Usos 511200, padre explícito 500. Opciones iniciales: 5112000001 baja; 5112000002 normal; 5112000003 alta; 5112000004 urgente; 5112000005 critica. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta comunicación o acredita un resultado.

### 3.5. recordatorioOrigen — Recordatorio / Notificacion

**Propietario:** Comunicaciones.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Recordatorio | recordatorio_origen | 0..1 |
| Notificacion | notificaciones_generadas | 0..* |

> Relaciona una Notificacion con el Recordatorio que la originó cuando corresponda. Cada Notificacion puede no proceder de Recordatorio o proceder de como máximo uno, mientras un Recordatorio puede generar cero o múltiples Notificaciones. Recordatorio y Notificacion mantienen identidades y ciclos de vida independientes.

### 3.6. finalidad — Recordatorio / Tipo

**Propietario:** Comunicaciones.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Recordatorio | recordatorios_por_finalidad | 0..* |
| Tipo | finalidad | 0..1 |

> Clasifica opcionalmente la finalidad contextual del Recordatorio. Una opción no crea el hecho recordado, acredita caducidad o implementa una capacidad automática. Usos 512000, 512001, 512002, 512003, padre explícito 500. Opciones iniciales: 5120000001 aviso_caducidad_acta; 5120000002 aviso_convocatoria_examen; 5120000003 aviso_modulo_aprobado; 5120010001 aviso_expedicion_titulo; 5120010002 aviso_caducidad_titulo; 5120020001 aviso_practica_programada; 5120020002 aviso_examen_practico; 5120030001 cumpleanos; 5120030002 aniversario; 5120030003 recordatorio. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta comunicación o acredita un resultado.

### 3.7. recurrencia — Recordatorio / Tipo

**Propietario:** Comunicaciones.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Recordatorio | recordatorios_por_recurrencia | 0..* |
| Tipo | recurrencia | 0..1 |

> Describe opcionalmente la modalidad de recurrencia del Recordatorio. No genera ocurrencias, Notificaciones o reintentos ni sustituye la regla, límites y excepciones admitidos. Usos 510100, padre explícito 500. Opciones iniciales: 5101000001 unico; 5101000002 diario; 5101000003 semanal; 5101000004 mensual; 5101000005 anual; 5101000006 personalizado. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta comunicación o acredita un resultado.

### 3.8. tipoComunicacion — Tipo / Notificacion

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | tipo_comunicacion | 1 |
| Notificacion | notificaciones_por_tipo | 0..* |

> Relaciona cada Notificacion con el Tipo que determina su clasificación funcional de comunicación. Cada Notificacion debe disponer de exactamente un Tipo como tipoComunicacion y un Tipo puede clasificar cero o múltiples Notificaciones. Esta clasificación expresa qué clase de comunicación es y permanece diferenciada del estado general de la Notificacion y de los canales utilizados por sus destinatarios. Usos 511400, padre explícito 500. Opciones iniciales: 5114000001 matricula; 5114000002 pagos; 5114000003 examenes; 5114000004 practicas; 5114000005 actas; 5114000006 titulos; 5114000007 sistema. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta comunicación o acredita un resultado.

### 3.9. estadoNotificacion — Tipo / Notificacion

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | estado_notificacion | 1 |
| Notificacion | notificaciones_por_estado | 0..* |

> Relaciona cada Notificacion con el Tipo que determina su estado general vigente dentro del ciclo de comunicación. Cada Notificacion debe disponer desde su existencia de exactamente un Tipo como estadoNotificacion y un Tipo puede clasificar cero o múltiples Notificaciones. El estado general no sustituye los estados ni resultados individuales de NotificacionDestinatario y su valor vigente no debe sobrescribir el histórico funcional necesario para reconstruir situaciones anteriores. Usos 511500, padre explícito 500. Opciones iniciales: 5115000001 borrador; 5115000002 pendiente; 5115000003 programada; 5115000004 en_curso; 5115000005 finalizada; 5115000006 cancelada. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta comunicación o acredita un resultado.

### 3.10. tipoComunicacion — Tipo / PlantillaNotificacion

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | tipo_comunicacion | 1 |
| PlantillaNotificacion | plantillas_por_tipo | 0..* |

> Relaciona cada PlantillaNotificacion con el Tipo que determina la clasificación funcional de comunicación para la que constituye una definición reutilizable. Cada PlantillaNotificacion debe disponer de exactamente un Tipo como tipoComunicacion y un Tipo puede clasificar cero o múltiples PlantillaNotificacion. Cuando una Notificacion se genere desde una plantilla, ambas clasificaciones deberán ser funcionalmente compatibles sin derivar retrospectivamente la clasificación histórica de la Notificacion desde el estado actual de la plantilla. Usos 511400, padre explícito 500. Opciones iniciales: 5114000001 matricula; 5114000002 pagos; 5114000003 examenes; 5114000004 practicas; 5114000005 actas; 5114000006 titulos; 5114000007 sistema. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta comunicación o acredita un resultado.

### 3.11. canalSugerido — Tipo / PlantillaNotificacion

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | canal_sugerido | 0..1 |
| PlantillaNotificacion | plantillas_por_canal | 0..* |

> Relaciona una PlantillaNotificacion con el Tipo que identifica su canal sugerido cuando exista. Cada PlantillaNotificacion puede disponer de cero o un canal sugerido y un Tipo puede ser utilizado por cero o múltiples PlantillaNotificacion. La sugerencia no constituye una obligación y debe someterse a la resolución posterior mediante Configuracion, PreferenciaComunicacion, restricciones, disponibilidad técnica, datos de contacto y reglas superiores. Usos 511100, padre explícito 500. Opciones iniciales: 5111000001 email; 5111000002 telefono; 5111000003 whatsapp; 5111000004 sms; 5111000005 push; 5111000006 correo_postal; 5111000007 presencial. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta comunicación o acredita un resultado.

### 3.12. canalPrevisto — Tipo / NotificacionDestinatario

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | canal_previsto | 0..1 |
| NotificacionDestinatario | destinatarios_por_canal_previsto | 0..* |

> Relaciona un NotificacionDestinatario con el Tipo que identifica el canal previsto individual cuando resulte necesario conservarlo. Cada NotificacionDestinatario puede disponer de cero o un canalPrevisto y un Tipo puede clasificar cero o múltiples previsiones. El canal previsto permanece diferenciado del canal sugerido por la plantilla y del canal efectivo finalmente resuelto. Usos 511100, padre explícito 500. Opciones iniciales: 5111000001 email; 5111000002 telefono; 5111000003 whatsapp; 5111000004 sms; 5111000005 push; 5111000006 correo_postal; 5111000007 presencial. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta comunicación o acredita un resultado.

### 3.13. canalEfectivo — Tipo / NotificacionDestinatario

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | canal_efectivo | 0..1 |
| NotificacionDestinatario | destinatarios_por_canal_efectivo | 0..* |

> Relaciona un NotificacionDestinatario con el Tipo que identifica el canal efectivo finalmente resuelto para la comunicación. Cada NotificacionDestinatario puede disponer de cero o un canalEfectivo mientras todavía no se haya resuelto o cuando no exista un canal válido aplicable; antes de realizar la comunicación deberá haberse resuelto el canal correspondiente. Un Tipo puede clasificar cero o múltiples canales efectivos. Usos 511100, padre explícito 500. Opciones iniciales: 5111000001 email; 5111000002 telefono; 5111000003 whatsapp; 5111000004 sms; 5111000005 push; 5111000006 correo_postal; 5111000007 presencial. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta comunicación o acredita un resultado.

### 3.14. estadoComunicacion — Tipo / NotificacionDestinatario

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | estado_comunicacion | 1 |
| NotificacionDestinatario | destinatarios_por_estado | 0..* |

> Relaciona cada NotificacionDestinatario con el Tipo que determina su estado de comunicación vigente. Cada NotificacionDestinatario debe disponer desde su materialización de exactamente un Tipo como estadoComunicacion y un Tipo puede clasificar cero o múltiples destinatarios. El estado vigente no sustituye Fechas, intentos, errores, reintentos ni demás hechos históricos necesarios para reconstruir la comunicación individual. Usos 511600, padre explícito 500. Opciones iniciales: 5116000001 pendiente; 5116000002 programada; 5116000003 en_curso; 5116000004 cancelada; 5116000005 finalizada. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta comunicación o acredita un resultado.

### 3.15. resultadoComunicacion — Tipo / NotificacionDestinatario

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | resultado_comunicacion | 0..1 |
| NotificacionDestinatario | destinatarios_por_resultado | 0..* |

> Relaciona un NotificacionDestinatario con el Tipo que determina su resultado de comunicación vigente o consolidado cuando exista. Cada NotificacionDestinatario puede disponer de cero o un resultadoComunicacion y un Tipo puede clasificar cero o múltiples resultados individuales. La ausencia de resultado puede ser válida mientras todavía no sea aplicable y el valor vigente o consolidado no debe sobrescribir el histórico funcional de resultados anteriores. Usos 511700, padre explícito 500. Opciones iniciales: 5117000001 realizado; 5117000002 no_realizado; 5117000003 indeterminado. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta comunicación o acredita un resultado.

## 4. Contratos y restricciones

### 4.1. Contratos lógicos de contenido estructurado

**Contrato lógico de variables — junto al elemento.** variables_permitidas es un array JSON lógico serializado en string, sin decidir columna física JSON. Cada entrada tiene nombre (string no vacío, único), tipo (string/boolean/int/decimal) y obligatoria (boolean). Puede tener descripcion legible. Los nombres identifican datos declarados; no expresiones, llamadas a funciones, rutas de acceso libres o código. Array vacío significa que no se declaran variables; ausencia expresa que no se conserva una declaración, y antes de generar un contenido con variables deberá resolverse la declaración aplicable.

variables_utilizadas es un objeto lógico nombre→valor de los datos comunes realmente materializados, validado contra la declaración aplicable y sus tipos. No sustituye personalización individual o copia todos los datos de Persona. Conservar la declaración/valores o referencia recuperable cuando sean necesarios para interpretar el contenido histórico. Los marcadores, representación/escape por canal y motor de contenido deben concretarse antes de generar; guardar estas estructuras no ejecuta sustituciones o evalúa código.

**Contrato lógico de reglas personales — junto a PreferenciaComunicacion.reglas.** Se concreta ahora una representación lógica JSON serializada en string; no se decide motor, columna física o esquema de persistencia. El documento tiene version=1 y reglas como array. Los códigos de Tipo se conservan como strings, sin derivar jerarquía de su longitud.

| Campo del contrato | Tipo lógico y presencia | Significado / validación |
|---|---|---|
| version | Entero obligatorio, 1 | Versión del contrato lógico, no versión de una comunicación o código Tipo |
| reglas | Array obligatorio | Puede estar vacío: no particularizaciones; no obliga a materializar preferencias vacías |
| reglas[].clasificaciones | Array no vacío de códigos Tipo | Hojas admitidas de 511400; no agrupadores o comodín implícito |
| reglas[].canales_permitidos | Array opcional de códigos Tipo | Hojas de 511100, sin duplicados. Vacío expresa ninguna autorización personal de canal opcional en ese alcance; no deshabilita una obligación superior |
| reglas[].canales_preferentes | Array opcional ordenado de códigos Tipo | Hojas de 511100 únicas, en orden personal explícito, sin habilitar capacidades. No implica marca Ordered del atributo UML string |
| reglas[].canales_excluidos | Array opcional de códigos Tipo | Exclusiones personales; no invalida restricciones superiores o crea permisos |
| reglas[].acepta_opcionales | Boolean opcional | Particularización para comunicaciones opcionales; no prueba de consentimiento o regla superior por sí sola |
| reglas[].prioridad | Código Tipo opcional | Hoja de 511200 dentro de los límites permitidos; no prioridad de seguridad o garantía de entrega |
| reglas[].horarios | Array opcional | Ventanas personales; cada una declara dias_semana (enteros 1=lunes a 7=domingo), desde/hasta HH:MM y zona_horaria identificable |

No claves duplicadas, campos desconocidos, códigos fuera de uso, valores null o expresiones evaluables. Campos omitidos heredan la resolución aplicable de Configuracion; omitir una particularización no equivale a excluir. Listas vacías se interpretan sólo según el campo declarado, sin inventar una opción de Tipo. Horarios vacíos no añaden restricción personal y no eliminan restricciones de Empresa o superiores.

Las clasificaciones de reglas no se solapan en esta versión: cada clasificación puede aparecer en una sola regla del conjunto, aunque una regla cubra varias. Así no hay prioridad tácita por posición o «última gana». Canales preferentes y excluidos son disjuntos; si se declaran permitidos, los preferentes pertenecen a ese conjunto y permitidos/excluidos no se contradicen. Ventanas con fin posterior a inicio en el mismo día; dividir un tramo que cruce medianoche. No duración universal de 24 horas o zona horaria inventada: resolver reglas temporales antes de ejecutar una selección horaria.

Esta versión admite particularizaciones explícitas por clasificaciones; no predicados arbitrarios, reglas por Empresa o combinaciones libres ocultas en texto. Una necesidad adicional exige evolucionar el contrato de forma compatible antes de usarla. Validar estructura y códigos antes de conservar reglas; definir resolución temporal/Configuracion y autorización antes de aplicar decisiones. La documentación no acredita que exista validador ejecutado.

La preferencia personal aplicable prevalece dentro de los límites de Configuracion efectiva de la Empresa responsable (con fallback general 1 cuando corresponda), disponibilidad técnica/destino y obligaciones superiores. No actualizar el catálogo maestro desde una preferencia, materializar una instancia por combinación o copiar todos los valores de Empresa. Cambios sólo al futuro, preservando el contexto realmente utilizado por comunicaciones anteriores. Si no hay Persona aplicable, no se fabrica una Persona desde Usuario para obtener preferencias.

**Códigos funcionales utilizados en este contenido estructurado:**

**Uso/agrupador 511400 — Clases funcionales de comunicación. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5114000001 | matricula |
| 5114000002 | pagos |
| 5114000003 | examenes |
| 5114000004 | practicas |
| 5114000005 | actas |
| 5114000006 | titulos |
| 5114000007 | sistema |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 511100 — Canales de comunicación. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5111000001 | email |
| 5111000002 | telefono |
| 5111000003 | whatsapp |
| 5111000004 | sms |
| 5111000005 | push |
| 5111000006 | correo_postal |
| 5111000007 | presencial |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 511200 — Prioridad de comunicación. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5112000001 | baja |
| 5112000002 | normal |
| 5112000003 | alta |
| 5112000004 | urgente |
| 5112000005 | critica |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

La decisión es lógica y concreta para el contenido de atributos string; no fija tablas, índices, columnas JSON, librería o lenguaje de ejecución. No añade Class/instancias PreferenciaComunicacion por regla ni asociaciones independientes a cada Tipo contenido en el documento. Las opciones del contrato se validan antes de guardar/aplicar; esta preparación no acredita código de validación ejecutado.

### 4.2. Contratos de comunicación, contactos e histórico

#### Identidades, contenido y selección

PlantillaNotificacion es definición reutilizable; Notificacion conserva contenido concreto común y NotificacionDestinatario su materialización personal cuando difiera. Un borrador puede carecer de contenido definitivo; antes de comunicar debe existir contenido suficiente, recuperable y pertinente al canal. Cambiar plantilla, variables o datos de Persona no reescribe lo comunicado. version_contenido es etiqueta, no versionado implementado.

La clasificación de plantilla y comunicación debe ser compatible en el contexto aplicado; una modificación de plantilla no reclasifica retrospectivamente sus comunicaciones. No recuperar es_predeterminada como selección universal: la plantilla aplicable y valores por defecto dependen de reglas/Configuracion, no de una bandera aislada. El canal sugerido es una entrada, no el canal obligatorio común de Notificacion. La prioridad 511200 es tratamiento/orden dentro de sus reglas, sin autorización o envío garantizado.

Notificacion y Recordatorio conservan referencias verificables de origen cuando sean necesarias; NotificacionDestinatario debe identificar exactamente un destinatario funcional. **Las referencias string no implementan integración heterogénea controlada.** Antes de operaciones que dependan de esa conexión, resolver representación, integridad, equivalencia y recuperación suficientes. No FK encubierta a Persona/EventoCalendario o superclases Notificable/Recordable/Destinatario por tener referencias de distintas naturalezas.

No se impone unicidad universal a Notificacion–destinatario: una materialización debe ser diferenciable por contexto, sin duplicados accidentales, y los reintentos no generan por defecto una nueva Notificacion o destinatario. Una Notificacion puede existir sin destinatarios; para materializar comunicación efectiva debe tener los necesarios, al menos uno según sus reglas.

#### Canal, destino y personas de contacto

Resolver por destinatario Configuracion efectiva, particularización personal aplicable o fallback, capacidades técnicas, destino pertinente y restricciones/obligaciones superiores antes de realizar la comunicación. Generación y materialización pueden preceder a esa resolución: canal_efectivo y resultado_comunicacion pueden estar ausentes; estado_comunicacion es obligatorio. No se inventa un canal o resultado para rellenar una ausencia.

Los datos maestros de contacto pertenecen a Persona, Empresa, Centro u otro propietario admitido, con multiplicidad y Tipo conforme a DC-025 y al criterio actualizado. Una Persona conserva su identidad por encima de Alumno/Instructor o papel contextual; Usuario no se fuerza a Persona ni a Email personal. No Direccion/Email/Telefono propios en estas cinco clases por rutina y no nombres/teléfonos de persona de contacto en cadenas alternativas.

**destino_previsto/destino_utilizado son hechos de planificación/comunicación individual**, con canal, contenido, episodio y procedencia identificables; no son datos maestros nuevos de contacto ni un segundo propietario de su registro. El valor efectivamente usado debe permanecer recuperable aunque cambie el medio actual. referencia_medio_contacto permite trazabilidad, pero no sustituye el valor histórico o autoriza su uso. Si se requiere una persona de contacto organizativa, preparar su vínculo completo con puesto/función contextual antes de utilizarlo, conservando medios múltiples en Persona y sin temporalidad laboral obligatoria. No se declara ese vínculo construido desde este bloque.

La modificación autorizada de contactos corresponde a su mantenimiento responsable; ninguna preferencia o materialización modifica automáticamente Persona o contacto. Tener un medio no acredita autorización de envío, consentimiento, preferencia o capacidad de canal.

#### Estados, resultados e intentos

511500 describe el ciclo general de Notificacion; 511600 el estado individual; 511700 el resultado individual conocido. Pendiente puede coexistir en grupos diferentes sin unificar significados. El Estado general no es agregación automática de todos los destinatarios ni un fallo individual demuestra fallo total. finalizada no acredita entrega, lectura o confirmación; cancelada conserva hechos ya producidos. Un resultado indeterminado es conocimiento de incertidumbre, distinto de ausencia de resultado todavía no aplicable.

Número de intentos no negativo y conocido, sin inicial 0 para fabricar historia: cero sólo cuando se conoce ausencia de intentos, vacío cuando no se puede determinar. Generación, programación, intento, envío, entrega, lectura y confirmación son hechos distintos; un fallo o ausencia de error no acredita entrega. Lectura/confirmación requieren su evidencia propia y canal capaz de conocerla. No se infiere false de no tener evidencia.

El valor vigente de canal/destino, contenido, error y resultado **no conserva por sí solo todos los intentos/reintentos**. Deben poder reconstruirse sus diferentes episodios, Fechas, destinos, canales, contenido y resultados cuando existan. referencia_historico y las Fechas apuntan a necesidad/antecedentes conocidos, no implementan esa estructura. Antes de operaciones que produzcan o modifiquen intentos hay que cerrar su representación e integridad suficientes; no se introduce preventivamente Intento/Reintento/Error como Class mientras no se concrete su necesidad y contrato completos. No sobrescribir destinos anteriores, simular un intento para completar registro o repetir automáticamente ante resultado incierto.

#### Recordatorio, Fechas y configuración

Recordatorio conserva qué se debe recordar, condiciones y cuándo; puede generar cero o múltiples Notificaciones sin ser una de ellas. Cambiar/cancelar recordatorio no borra comunicaciones ya generadas. Finalidades 512000–512003 y recurrencia 510100 no crean hechos, vencimientos oficiales, motores o avisos por elegir una hoja. Una modalidad recurrente necesita regla, periodo/episodio, límites y excepciones suficientes antes de generar ocurrencias; no se implementa un temporizador aquí. EventoCalendario sólo si hace falta coordinación operativa.

Fechas propias expresamente admitidas: Notificacion 222930, NotificacionDestinatario 222931 y Recordatorio 222932, todos con padre 220. Cada Fecha tiene propietario único, Tipo, naturaleza, precisión, fuente y episodio. No una de cada hoja obligatoria, unicidad por Tipo o copia automática de Fechas del hecho origen. La previsión común no es Fecha de envío individual; una Fecha de intento no identifica por sí sola todo su resultado/canal/destino. No comparar episodios o precisiones incompatibles, inventar hora, usar created_at como envío o programar desde fecha incompleta sin resolver aplicabilidad.

No colecciones de Fecha nuevas en PlantillaNotificacion o PreferenciaComunicacion por analogía. Su evolución histórica requiere conservación de versiones/reglas cuando sea necesaria, sin imponer periodos laborales a un vínculo de contacto. Enlace no prueba autenticidad, entrega o consentimiento ni implementa versiones por ser URL. Documento externo no se modifica desde el sistema y cambiar su contenido manteniendo enlace no exige actuación por defecto.

#### Conservación y límites previos a ejecución

Conservar contexto pertinente de Configuracion/preferencias, plantilla y contenido materializado cuando influyeron en una decisión; no copiar todo si otra representación recuperable suficiente lo resuelve. Cambios posteriores de catálogo, contacto, plantilla, reglas o Configuracion no reinterpretan el pasado. Auditoria sólo complementa; activo, timestamps, texto, Enlace y Estado no implementan histórico funcional. La consulta de Auditoria conserva su responsabilidad del Administrador del Sistema, sin otorgarla por una función de comunicación.

Antes de escrituras dependientes: identidad/equivalencia, integridad de referencias y reglas, contenido y variables, destinatarios/destinos, permisos/Configuracion, disponibilidad de canal, tiempos aplicables e histórico de cambios/intentos suficiente. No usar estos pendientes para continuar con información esencial indeterminada. La documentación y el UML no ejecutan envío, validadores, consultas externas o CRUD; código, proveedores y persistencia física permanecen en sus fases responsables.

## 5. Catálogos del perfil

La selección de Tipo depende del uso y de Configuracion efectiva, diferenciada de los permisos. Los códigos siguientes documentan opciones iniciales; no acreditan su carga en la base de datos.

| Código funcional | Opción inicial |
|---|---|
| 2229300001 | Generación conocida |
| 2229300002 | Programación general |
| 2229300003 | Cancelación general |

| Código funcional | Opción inicial |
|---|---|
| 2229310001 | Materialización |
| 2229310002 | Programación individual |
| 2229310003 | Intento de comunicación |
| 2229310004 | Envío conocido |
| 2229310005 | Entrega conocida |
| 2229310006 | Lectura conocida |
| 2229310007 | Confirmación conocida |
| 2229310008 | Resultado conocido |
| 2229310009 | Cancelación individual |

| Código funcional | Opción inicial |
|---|---|
| 2229320001 | Planificación de actuación |
| 2229320002 | Activación conocida |
| 2229320003 | Generación conocida de aviso |
| 2229320004 | Cancelación |
| 2229320005 | Fin de aplicabilidad |

| Código funcional | Opción inicial |
|---|---|
| 5114000001 | matricula |
| 5114000002 | pagos |
| 5114000003 | examenes |
| 5114000004 | practicas |
| 5114000005 | actas |
| 5114000006 | titulos |
| 5114000007 | sistema |

| Código funcional | Opción inicial |
|---|---|
| 5111000001 | email |
| 5111000002 | telefono |
| 5111000003 | whatsapp |
| 5111000004 | sms |
| 5111000005 | push |
| 5111000006 | correo_postal |
| 5111000007 | presencial |

| Código funcional | Opción inicial |
|---|---|
| 5112000001 | baja |
| 5112000002 | normal |
| 5112000003 | alta |
| 5112000004 | urgente |
| 5112000005 | critica |

| Código funcional | Opción inicial |
|---|---|
| 5115000001 | borrador |
| 5115000002 | pendiente |
| 5115000003 | programada |
| 5115000004 | en_curso |
| 5115000005 | finalizada |
| 5115000006 | cancelada |

| Código funcional | Opción inicial |
|---|---|
| 5116000001 | pendiente |
| 5116000002 | programada |
| 5116000003 | en_curso |
| 5116000004 | cancelada |
| 5116000005 | finalizada |

| Código funcional | Opción inicial |
|---|---|
| 5117000001 | realizado |
| 5117000002 | no_realizado |
| 5117000003 | indeterminado |

| Código funcional | Opción inicial |
|---|---|
| 5120000001 | aviso_caducidad_acta |
| 5120000002 | aviso_convocatoria_examen |
| 5120000003 | aviso_modulo_aprobado |

| Código funcional | Opción inicial |
|---|---|
| 5120010001 | aviso_expedicion_titulo |
| 5120010002 | aviso_caducidad_titulo |

| Código funcional | Opción inicial |
|---|---|
| 5120020001 | aviso_practica_programada |
| 5120020002 | aviso_examen_practico |

| Código funcional | Opción inicial |
|---|---|
| 5120030001 | cumpleanos |
| 5120030002 | aniversario |
| 5120030003 | recordatorio |

| Código funcional | Opción inicial |
|---|---|
| 5101000001 | unico |
| 5101000002 | diario |
| 5101000003 | semanal |
| 5101000004 | mensual |
| 5101000005 | anual |
| 5101000006 | personalizado |

## 6. Correspondencia y verificación

Contraste documental con `cursos(1).xmi` del 19 de noviembre de 2026: las descripciones de 5 clases, 110 atributos y 15 asociaciones coinciden con las fuentes vigentes. Tipos, multiplicidades y propiedades de las tablas se obtienen de esa exportación. No se ha modificado el modelo por esta transferencia.

Los JPG conservan comprobación visual independiente. El cierre documental no acredita un ERD validado, tablas creadas, controles ejecutados, permisos probados ni persistencia histórica implementada. La asociación tipoFecha de DC-018 está presente en cursos(1).xmi, con propietario Tiempo conforme a la decisión vigente.
