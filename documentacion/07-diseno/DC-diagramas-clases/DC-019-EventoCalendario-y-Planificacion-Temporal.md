# DC-019 — EventoCalendario y planificación temporal

**Descripción:** Define el perfil completo de EventoCalendario como contexto de planificación y coordinación, con naturaleza, recurrencia, Estado, Fechas y localizaciones propias, separado del hecho planificado y su realización efectiva.

**Entrega provisional para revisión del tutor — no definitiva.**

## Índice

1. [Alcance](#1-alcance)
2. [Clase y atributos](#2-clase-y-atributos)
3. [Asociaciones](#3-asociaciones)
4. [Contratos y restricciones](#4-contratos-y-restricciones)
5. [Catálogos del perfil](#5-catálogos-del-perfil)
6. [Correspondencia y verificación](#6-correspondencia-y-verificación)

| Campo | Valor |
|---|---|
| Identificador | DC-019 |
| Versión | 1.1 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-19 |

## 1. Alcance

Perfil de EventoCalendario, en Tiempo, con 29 atributos propios. Las clases relacionadas conservan sus perfiles responsables. El diseño documentado y su realización técnica tienen verificaciones diferenciadas.

## 2. Clase y atributos

### 2.1. EventoCalendario

> Representa el contexto operativo de planificación y coordinación de un acontecimiento con identidad propia en el calendario. Conserva denominación, condiciones y fuentes, duraciones conocidas, recurrencia descriptiva, localizaciones mediante Direccion y Fechas funcionales propias, diferenciando previsión, confirmación, reprogramación y hechos efectivos del contexto del evento. No sustituye la actividad o hecho planificado, sus Fechas o realización efectiva, ni crea automáticamente recursos asignados, reservas, ocurrencias recurrentes o comunicaciones. Sus cambios relevantes requieren antecedentes recuperables e independientes de Auditoria.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| titulo | string | 1 | — | — |
| descripcion | string | 0..1 | — | — |
| contexto_planificacion | string | 1 | — | — |
| referencia_hecho_planificado | string | 0..1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| fundamento_registro | string | 1 | — | — |
| todo_el_dia | boolean | 0..1 | — | — |
| duracion_prevista_minutos | decimal | 0..1 | — | — |
| duracion_confirmada_minutos | decimal | 0..1 | — | — |
| contexto_duracion | string | 0..1 | — | — |
| contexto_recurrencia | string | 0..1 | — | — |
| referencia_regla_recurrencia | string | 0..1 | — | — |
| contexto_localizacion | string | 0..1 | — | — |
| contexto_participantes | string | 0..1 | — | — |
| contexto_recursos | string | 0..1 | — | — |
| contexto_reprogramacion | string | 0..1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_planificacion | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| direcciones | Direccion | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

### 2.2. id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

### 2.3. codigo

> Referencia funcional del evento cuando exista, interpretable en su ámbito. No identidad universal de actividad, serie recurrente o calendario externo.

### 2.4. titulo

> Título visible y no vacío del evento, recuperado del histórico como denominación legible. No referencia a la clase Titulo ni clave única global.

### 2.5. descripcion

> Descripción complementaria del acontecimiento y su organización temporal, sin sustituir referencias al hecho planificado, condiciones o localizaciones transversales.

### 2.6. contexto_planificacion

> Contexto suficiente para identificar el evento y su función operativa, con alcance propio y distinción respecto de la actividad o hecho planificado. Puede existir planificación administrativa con identidad propia sin duplicar un concepto del dominio.

### 2.7. referencia_hecho_planificado

> Referencia verificable al hecho o contexto que origina la planificación cuando exista, con naturaleza y ámbito interpretables. No vínculo heterogéneo controlado implementado por texto ni copia de la actividad; su representación e integridad deben cerrarse antes de usos que dependan de ellas.

### 2.8. referencia_condiciones

> Referencia recuperable a condiciones conocidas de planificación, confirmación o modificación, con alcance y procedencia interpretables. No reserva, validación de recursos, autorización o comunicación realizada por anotarlas.

### 2.9. referencia_fuente

> Procedencia identificable y recuperable de la planificación y sus hechos conocidos, diferenciando propuestas, confirmaciones y datos efectivos propios del evento. No carácter oficial por registrar una fuente.

### 2.10. fundamento_registro

> Fundamento suficiente para conservar este evento con identidad propia o reconocer su equivalencia. Una Fecha existente, una recurrencia o una actividad no obligan por sí solas a crear un evento.

### 2.11. todo_el_dia

> Indica si la planificación se expresa para día completo cuando se conozca. Vacío expresa indeterminación; true no significa ocupación efectiva de todos los recursos, duración fija de 24 horas o generación de horas ficticias de inicio y fin.

### 2.12. duracion_prevista_minutos

> Duración prevista conocida del contexto de planificación, en minutos, con precisión y alcance interpretables. No horas académicas reconocidas, duración efectiva de la actividad o diferencia automática de Fechas parciales.

### 2.13. duracion_confirmada_minutos

> Duración confirmada conocida de la organización del evento, en minutos. No sobrescribe la previsión conservada ni demuestra ejecución efectiva.

### 2.14. contexto_duracion

> Alcance, precisión, procedencia y supuestos conocidos de las duraciones. Diferenciar duración de actividad, ventana de calendario y periodo completo de compromiso de recursos; no rellenar un valor desconocido con cero.

### 2.15. contexto_recurrencia

> Contexto conocido de una modalidad recurrente: alcance, patrón, límites y excepciones cuando resulten necesarios. No algoritmo ejecutable, secuencia de ocurrencias creada o sustituto de sus hechos propios.

### 2.16. referencia_regla_recurrencia

> Referencia verificable a la regla de recurrencia admitida cuando exista, con procedencia y ámbito. La etiqueta diario, mensual o personalizado no especifica por sí sola zona horaria, límites, excepciones o criterio de generación.

### 2.17. contexto_localizacion

> Contexto operativo para interpretar qué localización planificada o confirmada resulta aplicable. No dirección física escalar ni copia automática del lugar efectivo del hecho planificado.

### 2.18. contexto_participantes

> Contexto conocido de necesidades o condiciones de participación en la planificación. No identifica por texto un conjunto controlado de Personas, asigna funciones o acredita participación efectiva.

### 2.19. contexto_recursos

> Contexto conocido de necesidades y condiciones de recursos del evento. No reserva, asignación, disponibilidad comprobada o combinación histórica implementada mediante una descripción.

### 2.20. contexto_reprogramacion

> Motivo, alcance y consecuencias conocidas de una revisión de planificación. No secuencia de versiones o historial completo por disponer de un campo actual; conservar antecedentes antes de modificar hechos significativos.

### 2.21. limites_conservacion

> Alcance y límites conocidos del histórico de planificación conservado. No delegar exclusivamente en Auditoria, Enlace o timestamps la recuperación de previsiones, confirmaciones y cambios anteriores.

### 2.22. incidencias

> Incidencias conocidas del contexto de planificación y consecuencias interpretables. Ausencia no demuestra disponibilidad, compatibilidad o realización sin incidencias.

### 2.23. fechas_planificacion

> Fechas funcionales propias del evento. Uso 222929, padre 220: 2229290001 Inicio previsto; 2229290002 Fin previsto; 2229290003 Inicio confirmado; 2229290004 Fin confirmado; 2229290005 Inicio efectivo del contexto del evento; 2229290006 Fin efectivo del contexto del evento; 2229290007 Cancelación; 2229290008 Reprogramación. Cada Fecha conserva elemento asociado único, Tipo, naturaleza, precisión, fuente y episodio. No copiar o sustituir Fechas del hecho planificado ni imponer una de cada hoja o unicidad por Tipo.

### 2.24. direcciones

> Localizaciones propias de la organización del evento mediante Direccion, con propietario único y exactamente un Tipo funcional principal por instancia. Uso 140300, padre 100: 1403000001 localizacion_planificada; 1403000002 localizacion_confirmada. Admite varias del mismo Tipo con contexto suficiente; no campo ubicacion paralelo, segunda clasificación funcional o copia del lugar efectivo de otra actividad.

### 2.25. enlaces

> Referencias documentales y evidencias propias del evento mediante el mecanismo transversal. No acredita confirmación, autorización, comunicación realizada o conservación suficiente de versiones por registrar un enlace.

### 2.26. observaciones

> Información complementaria pertinente al evento. No sustituye sus Fechas, Direcciones, condiciones, hecho planificado o hechos necesarios para interpretar reprogramaciones.

### 2.27. activo

> Disponibilidad operativa del registro en los usos admitidos. No Estado de realización, vigencia funcional o disponibilidad de recursos; desactivar no cancela hechos, borra historia o detiene automáticamente comunicaciones.

### 2.28. created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

### 2.29. updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

### 2.30. deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 3. Asociaciones

Cada multiplicidad se indica junto a la clase de su extremo.

### 3.1. tipoEvento

**Propietario:** Tiempo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| EventoCalendario | eventos_por_tipo | 0..* |
| Tipo | tipo_evento | 1 |

> Determina la naturaleza descriptiva del evento mediante exactamente un Tipo de las ramas iniciales de formación o administrativas admitidas. No convierte recordatorio en la clase Recordatorio, mantenimiento en actuación ejecutada ni festivo en indisponibilidad automática. Usos 510000, 510001, padre explícito 500. Opciones iniciales: 5100000001 administrativo; 5100000002 formativo; 5100000003 evaluación; 5100000004 práctica; 5100000005 recordatorio; 5100010001 reunion; 5100010002 mantenimiento; 5100010003 festivo; 5100010004 cierre; 5100010005 asamblea. Agrupadores no son valores finales ni Initial value.

### 3.2. recurrencia

**Propietario:** Tiempo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| EventoCalendario | eventos_por_recurrencia | 0..* |
| Tipo | recurrencia | 0..1 |

> Describe opcionalmente la modalidad de recurrencia del evento. No ejecuta un planificador ni genera ocurrencias, Fechas o Notificaciones. La ausencia de valor no se interpreta automáticamente como unico; resolver Configuracion efectiva y condiciones antes de utilizar una regla. Usos 510100, padre explícito 500. Opciones iniciales: 5101000001 unico; 5101000002 diario; 5101000003 semanal; 5101000004 mensual; 5101000005 anual; 5101000006 personalizado. Agrupadores no son valores finales ni Initial value.

### 3.3. estado

**Propietario:** Tiempo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| EventoCalendario | eventos_por_estado | 0..* |
| Tipo | estado | 0..1 |

> Clasifica opcionalmente la situación del evento en su propio contexto con hechos suficientes. No Estado de Notificacion o resultado del hecho planificado; finalizar o cancelar el evento no modifica automáticamente dicha actividad ni borra antecedentes. Usos 510200, padre explícito 500. Opciones iniciales: 5102000001 programado; 5102000002 en curso; 5102000003 finalizado; 5102000004 cancelado; 5102000005 aplazado. Agrupadores no son valores finales ni Initial value.

## 4. Contratos y restricciones

### Evento, hecho planificado y referencia de origen

EventoCalendario conserva su propia identidad y contexto de coordinación; no es supertipo, copia o propietario de ActaPractica, convocatoria, Desplazamiento u otro hecho. Una Fecha no exige evento y un evento no exige una actividad duplicada. Puede existir un acontecimiento administrativo con identidad propia. titulo conserva la denominación histórica; no se añade nombre redundante ni se confunde con Titulo náutico.

referencia_hecho_planificado permite conservar una referencia verificable cuando haya un hecho originario; **no implementa una relación heterogénea controlada por ser string**. Su representación técnica, cardinalidad suficiente para los casos admitidos, integridad y recuperación deberán cerrarse antes de operaciones que necesiten esa vinculación. Se conserva el pendiente de la base sin recuperarlo como entidad_type/entidad_id por inercia ni dibujar conexiones a todas las clases. No declarar una actividad enlazada sólo por texto.

El perfil delimitado no construye asociaciones concretas de participantes, recursos o lugares físicos del hecho planificado. contexto_participantes/contexto_recursos describen necesidades y condiciones, sin conjuntos controlados, reservas, asignación, disponibilidad calculada o hechos efectivos. Antes de operaciones que necesiten identidades/roles/periodos específicos deben resolverse en su responsabilidad, con representación suficiente, sin usar listas ambiguas de texto.

### Naturaleza, Estado y recurrencia

tipo_evento utiliza exactamente un Tipo descriptivo admitido de **510000 o 510001**, ambos con padre explícito **500** en la coordinación actual. Las ramas existentes conservan códigos/opciones; su solapamiento nominal se resuelve por significado y contexto, no por seleccionar simultáneamente dos naturalezas. La hoja recordatorio es una naturaleza de evento, no crea Recordatorio; mantenimiento no demuestra actuación ejecutada y festivo no bloquea automáticamente recursos. **510002 permanece reservado**, sin hojas recuperadas o inventadas por su mención histórica.

Estado es opcional conforme a DOM-003/PRC-010 cuando la situación esté conocida y sea necesaria; se usa **510200**, padre **500**, y no **511300**, correspondiente a notificaciones. programado, en curso, finalizado, cancelado y aplazado describen el contexto del evento, con fundamento suficiente. Finalizar un evento no finaliza una práctica, acredita presentación a examen o realiza un traslado. Cancelar/aplazar conserva los antecedentes y provoca revisión de dependencias afectadas; no cancela automáticamente actividad, recursos, recordatorios o comunicaciones.

recurrencia es opcional y descriptiva, uso **510100**, padre **500**. Una hoja diario/mensual/personalizado no constituye regla ejecutable. contexto_recurrencia/referencia_regla_recurrencia conservan lo conocido; antes de generar ocurrencias deben precisarse patrón, zona horaria cuando proceda, límites, excepciones, identidad de ocurrencias y criterio ante cambios de serie. No se añade una clase Serie/Recurrencia ni un motor por disponer de una etiqueta. La Configuracion efectiva de recurrencia_por_defecto se resuelve por DC-031/DOM-004, no como Initial value fijo en la asociación ni interpretando toda ausencia como unico.

### Tiempo, duración y día completo

Fechas propias del evento mediante **fechas_planificacion**, uso **222929**, padre **220**: inicio/fin previstos, confirmados y efectivos del contexto del evento, cancelación y reprogramación. No una Fecha obligatoria de cada Tipo, unicidad elemento/Tipo, sustitución de created_at/updated_at o copia automática de las Fechas de la actividad. Las Fechas oficiales del hecho planificado conservan su responsabilidad y no cambian por reprogramar organizativamente.

Cada Fecha tiene elemento asociado único, Tipo, naturaleza, precisión, fuente y contexto/episodio suficientes. Varias del mismo Tipo permiten antecedentes, pero no implementan por sí solas una secuencia completa de revisiones. Distinguir versión/alcance y resolver qué hechos son aplicables antes de comparar. Sólo comparar inicio/fin del mismo periodo con precisión compatible; no inventar hora o duración de una fecha parcial ni tratar fin desconocido como infinito. Fechas efectivas del evento no acreditan ejecución académica/logística del hecho originario.

Duraciones previstas/confirmadas son magnitudes conocidas, no negativas y con precisión/contexto suficientes. Cero sólo expresa un hito instantáneo sustentado, no un valor desconocido. Vacío significa desconocimiento; no sustituir por cero o restar Fechas parciales sin regla. Una duración confirmada no borra la prevista, no representa horas reconocidas de Alumno y no define el periodo completo de compromiso de un recurso. todo_el_dia es opcional: true expresa planificación por día completo, no 24 horas universales, horas ficticias, ocupación exclusiva o reconocimiento académico. Antes de cálculo/intercambio temporal deben cerrarse zonas horarias, límites de día y precisión aplicables.

### Localización y contactos: criterio actual

La localización propia se representa mediante **direcciones: Direccion 0..***; no se incorpora ubicacion, origen/destino postal o dirección física alternativa. Direccion.referencia_localizacion permite posiciones no postales. contexto_localizacion conserva sólo condiciones de interpretación y no duplica la dirección.

Cada Direccion pertenece a un único elemento asociado y tiene exactamente un Tipo funcional principal. Uso **140300**, padre **100**, con localizacion_planificada/localizacion_confirmada dentro de la clasificación existente; **no segunda relación funcional de Direccion con Tipo**. Las opciones generales 140000 no se ofrecen por defecto cuando la función requerida sea la aquí definida. Varias del mismo Tipo son admisibles con contexto suficiente para distinguir alternativas o antecedentes; no UK propietario/Tipo o elección automática de la primera.

No copiar ni reasignar al evento las Direcciones cuyo propietario sea Persona, Centro, recurso o actividad. Si una localización del evento se obtiene de ellas, conservar procedencia y significado propio sin alterar las otras instancias. Confirmación no acredita uso efectivo del lugar y no genera reserva; los cambios del lugar actual no reescriben planificación histórica.

No se justifica Email/Telefono propio o PersonaContacto para este perfil. Los medios personales de participantes pertenecen a Persona y los contactos organizativos conservan el vínculo responsable, sin periodo laboral obligatorio. Si una operación necesita seleccionar destinatario/medio, resolverlo en su mecanismo responsable antes de ejecutar; no cadenas personales de contacto en el evento.

### Comunicación e histórico

El booleano histórico generar_notificaciones **no se recupera como permiso o automatismo universal**. Crear/modificar/cancelar/reprogramar puede originar necesidades de comunicación conforme a PRC-014/DC-026; reglas, configuración, preferencias, facultades, destinatarios, canales e intentos requieren tratamiento propio. No crear Notificacion o Recordatorio al clasificar un evento, ni equiparar generado, enviado, entregado o leído. El origen de una comunicación podrá referenciar el evento conforme al mecanismo responsable, sin restaurar preventivamente la antigua relación rígida 1:N.

La disponibilidad y la autorización de comunicación no se deducen de un booleano; este perfil no incorpora operaciones UML.

Una reprogramación significativa conserva planificación inicial, nuevas previsiones, motivo cuando sea necesario, secuencia y elementos afectados antes de modificar datos. No sobrescribir retrospectivamente confirmaciones o hechos efectivos. contexto_reprogramacion, colecciones Fecha y Enlace, activo y timestamps **no implementan versiones suficientes por sí solos**. Cerrar el mecanismo recuperable de conservación/integridad antes de escrituras dependientes, sin delegar todo a Auditoria. Cambiar tipos, lugares o recursos actuales no reinterpreta antecedentes.

Antes de operaciones: identidad/equivalencia, relación con el hecho originario cuando se necesite, sujetos/recursos/localización aplicables, reglas temporales/recurrencia, revisión de dependencias, condiciones y disponibilidad, permisos/Configuracion y recuperación histórica suficiente. Los límites anteriores no autorizan continuar con información esencial indeterminada. No código, tareas programadas, datos de catálogo, validadores o gestión operativa ejecutados por documentar este perfil.

## 5. Catálogos del perfil

La selección de Tipo se resuelve por uso y Configuracion efectiva, diferenciada de los permisos de acceso. Los siguientes códigos documentales no acreditan carga de datos.

| Código funcional | Opción inicial |
|---|---|
| 2229290001 | Inicio previsto |
| 2229290002 | Fin previsto |
| 2229290003 | Inicio confirmado |
| 2229290004 | Fin confirmado |
| 2229290005 | Inicio efectivo del contexto del evento |
| 2229290006 | Fin efectivo del contexto del evento |
| 2229290007 | Cancelación |
| 2229290008 | Reprogramación |

| Código funcional | Opción inicial |
|---|---|
| 1403000001 | localizacion_planificada |
| 1403000002 | localizacion_confirmada |

| Código funcional | Opción inicial |
|---|---|
| 5100000001 | administrativo |
| 5100000002 | formativo |
| 5100000003 | evaluación |
| 5100000004 | práctica |
| 5100000005 | recordatorio |

| Código funcional | Opción inicial |
|---|---|
| 5100010001 | reunion |
| 5100010002 | mantenimiento |
| 5100010003 | festivo |
| 5100010004 | cierre |
| 5100010005 | asamblea |

| Código funcional | Opción inicial |
|---|---|
| 5101000001 | unico |
| 5101000002 | diario |
| 5101000003 | semanal |
| 5101000004 | mensual |
| 5101000005 | anual |
| 5101000006 | personalizado |

| Código funcional | Opción inicial |
|---|---|
| 5102000001 | programado |
| 5102000002 | en curso |
| 5102000003 | finalizado |
| 5102000004 | cancelado |
| 5102000005 | aplazado |

## 6. Correspondencia y verificación

Las descripciones de la clase, sus 29 atributos y 3 asociaciones presentes en `cursos.xmi` coinciden con las fichas fuente. Los tipos, multiplicidades y propiedades de la tabla se han leído de esa exportación; esta revisión no certifica el ERD, SQL, ejecución de validadores o imágenes actualizadas.

No se requiere modificar estas clases por su transferencia documental.
