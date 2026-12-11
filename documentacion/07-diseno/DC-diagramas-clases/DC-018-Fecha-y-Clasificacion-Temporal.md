# DC-018 — Fecha y clasificación temporal

**Descripción:** Perfil Consolidado de Fecha: atributos, precisión temporal, clasificación y rectificación, con conservación de la base estructural inicial.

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
| Identificador | DC-018 |
| Versión | 1.2 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-19 |

## 1. Alcance

Perfil de Fecha, en Tiempo, con 19 atributos propios. Las clases relacionadas conservan sus perfiles responsables. El diseño documentado y su realización técnica tienen verificaciones diferenciadas.

## 2. Clase y atributos

### 2.1. Fecha

> Representa un hecho temporal funcional perteneciente a un único elemento asociado y clasificado por exactamente un Tipo. Conserva únicamente los componentes temporales conocidos, su origen y contexto cuando corresponda y las referencias necesarias para interpretar rectificaciones. Permite múltiples hechos del mismo Tipo, sin sustituir automáticamente los anteriores. Su disponibilidad operativa no equivale a vigencia y sus marcas técnicas no sustituyen el valor funcional.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| entidad_type | string | 1 | — | ReadOnly |
| entidad_id | long | 1 | — | ReadOnly |
| anio | int | 1 | — | ReadOnly |
| mes | int | 0..1 | — | ReadOnly |
| dia | int | 0..1 | — | ReadOnly |
| hora | int | 0..1 | — | ReadOnly |
| minuto | int | 0..1 | — | ReadOnly |
| segundo | int | 0..1 | — | ReadOnly |
| zona_horaria | string | 0..1 | — | ReadOnly |
| desfase_utc_minutos | int | 0..1 | — | ReadOnly |
| origen_oficial | boolean | 0..1 | — | ReadOnly |
| referencia_origen | string | 0..1 | — | ReadOnly |
| referencia_contexto | string | 0..1 | — | ReadOnly |
| descripcion | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

### 2.2. id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

### 2.3. entidad_type

> Discriminador estable del elemento al que pertenece la Fecha. Forma con entidad_id una referencia polimórfica obligatoria a un único registro admitido. No es un Tipo funcional, un nombre de presentación ni una clave foránea convencional; su valor debe resolverse mediante un registro controlado de clases admitidas.

### 2.4. entidad_id

> Identificador interno del elemento asociado, interpretado conjuntamente con entidad_type. El elemento debe existir y estar admitido para este uso de Fecha. No identifica por sí solo una tabla destino ni permite cambiar la Fecha a otro propietario.

### 2.5. anio

> Año conocido del hecho temporal, expresado como entero positivo del calendario gregoriano. Es el componente obligatorio del valor; los componentes posteriores sólo se informan cuando se conocen. La precisión requerida por cada uso puede impedir utilizar un dato conocido únicamente por año.

### 2.6. mes

> Mes conocido del hecho temporal, entre 1 y 12. Su ausencia conserva un valor conocido únicamente por año; no se sustituye por enero. Si existe día, este componente es obligatorio.

### 2.7. dia

> Día conocido del hecho temporal, válido para su año y mes, incluidos los años bisiestos. Requiere mes. Su ausencia conserva la precisión de año o mes y no se sustituye por el primer día. La existencia de hora requiere una fecha de calendario completa.

### 2.8. hora

> Hora conocida del hecho temporal, entre 0 y 23, sobre una fecha de calendario completa. Su ausencia significa hora desconocida o no aplicable y no equivale a medianoche. No se informa a partir de created_at ni de la hora de consulta.

### 2.9. minuto

> Minuto conocido del hecho temporal, entre 0 y 59. Requiere hora y fecha completa. Su ausencia conserva precisión de hora y no equivale al minuto cero; cuando se conoce el minuto cero se conserva expresamente el valor 0.

### 2.10. segundo

> Segundo conocido del hecho temporal, entre 0 y 59 en el perfil inicial. Requiere minuto, hora y fecha completa. Su ausencia conserva precisión de minuto y no equivale al segundo cero. No se admiten fracciones o segundos intercalares mediante redondeo o normalización silenciosa.

### 2.11. zona_horaria

> Identificador de la zona horaria conocida del momento local, cuando existe hora sobre una fecha completa. Se valida contra el repertorio técnico adoptado en implementación y se conserva su interpretación histórica. No se deduce de la zona del equipo ni del Usuario al consultar; su ausencia no atribuye UTC al dato.

### 2.12. desfase_utc_minutos

> Desfase conocido respecto de UTC, expresado en minutos con signo para la fecha y hora conservadas. Requiere hora y fecha completa; 0 significa desfase UTC conocido y ausencia significa desconocido. Cuando también existe zona_horaria debe ser compatible con ella y desambiguar la hora repetida cuando proceda. No se calcula usando el desfase actual de la zona.

### 2.13. origen_oficial

> Indica, cuando está acreditado, si el hecho temporal procede de una autoridad competente: true identifica origen oficial y false origen organizativo. La ausencia indica origen no determinado, no organizativo. Este dato binario no identifica por sí solo a la autoridad, no acredita autenticidad ni autoriza modificar una Fecha oficial.

### 2.14. referencia_origen

> Referencia estable e interpretable a la disposición, comunicación, documento o actuación que respalda el origen del hecho temporal. No acredita autenticidad por ser un texto o un enlace y no sustituye la conservación de la evidencia exigida por el proceso. El origen oficial requiere respaldo verificable, aquí y en el contexto responsable.

### 2.15. referencia_contexto

> Referencia estable al contexto o versión funcional del elemento asociado al que pertenece el hecho temporal. Es obligatoria cuando deben distinguirse versiones, periodos o actuaciones del mismo elemento. Debe resolverse sin ambigüedad dentro de ese propietario y conservar su interpretación histórica; no es una nota libre ni permite reconstruir una versión desde el estado actual.

### 2.16. descripcion

> Explicación complementaria del hecho temporal o de sus límites conocidos. No sustituye los componentes del valor, su clasificación, el elemento asociado o las referencias de origen y contexto. Su modificación no permite alterar silenciosamente el significado o la evidencia histórica del hecho.

### 2.17. activo

> Disponibilidad operativa de esta Fecha, inicialmente true. Al desactivarla se conserva su identidad, valor, clasificación, referencias y usos históricos; deja de ofrecerse para nuevos usos ordinarios salvo consultas específicas autorizadas. No determina por sí sola caducidad, vigencia, anulación del hecho, orden temporal o aplicabilidad, ni modifica automáticamente al elemento asociado.

### 2.18. created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

### 2.19. updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

### 2.20. deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 3. Asociaciones

Cada multiplicidad se indica junto a la clase de su extremo.

### 3.1. rectificacionFecha

**Propietario:** Tiempo.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Fecha | rectificada | 0..1 |
| Fecha | rectificaciones | 0..* |

> Relaciona una Fecha de rectificación con la Fecha anterior cuyo dato corrige expresamente. Cada rectificación puede señalar como máximo un antecedente y cada antecedente puede conservar cero o múltiples rectificaciones históricas. Ambas Fechas deben pertenecer al mismo elemento, Tipo y contexto funcional; no se admiten autorreferencias o ciclos. La relación conserva la corrección sin sobrescribir el antecedente ni determinar por sí sola cuál resulta aplicable; no representa toda reprogramación, hecho posterior o cambio de versión.

### 3.2. Clasificación de Fecha

**Nombre:** `tipoFecha`. **Propietario:** Tiempo. Asociación ordinaria, sin agregación/composición.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | tipo_fecha | 1 |
| Fecha | fechas_por_tipo | 0..* |

> Clasifica cada Fecha mediante exactamente un Tipo que determina su significado funcional en el elemento y contexto asociados. Un Tipo puede clasificar cero o múltiples Fechas. El grupo y los valores admisibles dependen del uso documentado: por ejemplo 222200 para Fechas personales, 222201 para la condición de Alumno, 222700 para Instructor, 222903 para Usuario y 222902 para asignaciones de seguridad. No se selecciona por prefijo o nivel fijo ni se impone unicidad general por elemento y Tipo.

Esta relación está presente en cursos(1).xmi, con propietario Tiempo conforme a la responsabilidad funcional de Fecha.

## 4. Contratos y restricciones

1. Los componentes forman una secuencia sin saltos: anio; anio/mes; anio/mes/dia; los anteriores más hora; más minuto; más segundo. Ningún componente posterior puede existir sin los anteriores. La presencia, incluida la cifra 0 en hora/minuto/segundo, determina la precisión; no se añade un Tipo de precisión ni una bandera redundante.
2. Calendario gregoriano con año positivo, mes 1–12, día válido y horas 0–23/minutos y segundos 0–59. El rango efectivo de almacenamiento se fijará con el motor; no aceptar silenciosamente valores fuera de su capacidad. Segundos intercalares, fracciones y otras escalas necesitan ampliación explícita si una fuente los exige.
3. Los componentes no informados permanecen ausentes. No rellenarlos con 1, 0, fecha actual o valores de timestamps técnicos. Un cero expresamente conocido es dato, no ausencia. Una regla que exige día completo o momento inequívoco rechaza una precisión insuficiente; aceptar año/mes en el mecanismo no lo hace válido para todas las operaciones.
4. Zona/desfase sólo se informan si existe hora sobre fecha completa. Desfase 0 conocido difiere de ausente. El repertorio de zonas, reglas históricas y rango de desfases se concretan con la plataforma. Hora local inexistente se rechaza; una hora repetida requiere desambiguación cuando se necesita un instante. Zona sin desfase puede bastar si resuelve unívocamente el dato; desconocimiento no se convierte en UTC.
5. La comparación de valores parciales no inventa un orden exacto: si la precisión o la zona no permiten decidir una condición, el resultado es indeterminado y se aplica la regla responsable. No calcular edad exacta, expiración o autorización temporal con precisión insuficiente.
6. entidad_type y entidad_id son conjuntamente obligatorios, con discriminador admitido, registro existente y propietario compatible. No son FK hacia múltiples tablas. Los valores estables del discriminador se fijan antes de persistencia ejecutable y no se usan nombres visibles de clase como contrato accidental.
7. Cada Fecha tiene un Tipo por la asociación única. El propietario/uso y su Configuracion determinan los valores admitidos conforme a DOM-004 y DC-031; la relación general no concede acceso a cualquier nodo del catálogo. Los significados de DC-001 mantienen sus códigos; otros bloques completarán sus usos.
8. referencia_contexto se exige si hay versiones o periodos distintos en el mismo propietario. Su esquema de resolución debe estar definido por el perfil del elemento asociado antes de guardar datos. Para UsuarioRol/PermisoRol se corresponde con la versión/actuación de su histórico, conservando la Fecha como perteneciente a la asignación. La instantánea conserva las referencias de inicio, fin y actuación correspondientes; una sola etiqueta o seleccionar la última Fecha por Tipo no bastan.
9. Inicio y fin son Fechas separadas con Tipo y mismo contexto/versión cuando formen un periodo. Límites abiertos/cerrados, extremo ausente y precisión exigida se determinan por la regla responsable. No añadir fecha_inicio/fecha_fin universalmente a Fecha ni emparejar por proximidad o mayor id.
10. origen_oficial es un dato binario de procedencia con ausencia significativa, no una lista ampliable de clases de autoridad. true requiere referencia de respaldo verificable; false no concede facultad de alteración. La identificación de autoridad y Documento se conserva por la evidencia/contexto responsable; el texto de referencia no crea una FK ni acredita autenticidad.
11. Las modificaciones de valor, propietario, Tipo, origen o contexto de un hecho conservado no se efectúan mediante sobrescritura ordinaria. Una rectificación genera una nueva Fecha con vínculo explícito al antecedente y el fundamento/evidencia de la actuación. El proceso conserva actor y trazabilidad cuando sean exigibles. Las propiedades inmutables se marcan ReadOnly; esto no implementa protección en la base.
12. La relación rectificada/rectificaciones exige mismo propietario, Tipo y contexto; no ciclos ni vínculo consigo misma. Varias rectificaciones históricas son posibles, pero dos propuestas incompatibles no se resuelven automáticamente por fecha de creación. Revalidar el antecedente y la actuación de forma atómica; conservar el conflicto o impedir la operación si no es determinable. Una nueva versión/reprogramación no es automáticamente una rectificación del hecho previo.
13. activo=true al alta expresa disponibilidad; no Estado funcional universal. La situación prevista/confirmada/efectiva o anulación, cuando necesaria, procede del Tipo del hecho y de la actuación/contexto responsable conservados, sin deducirse sólo de activo. No inventar una máquina de Estados universal o duplicar este dato. Si un uso necesita una clasificación adicional persistente de situación se detallará en su bloque con catálogo y reglas, antes de implementarlo.
14. Las consultas ordinarias excluyen Fechas no disponibles o eliminadas lógicamente; las históricas autorizadas conservan su interpretación y relaciones. Ninguna nueva Fecha desactiva, borra o sustituye automáticamente otra del mismo Tipo. La vista aplicable exige regla contextual completa, no contar filas activas o elegir mayor id/updated_at.
15. id y timestamps usan las descripciones comunes. created_at/updated_at son instantes técnicos controlados por el sistema; no crean componentes del hecho. deleted_at no se informa al desactivar ni habilita borrado funcional de evidencias. No establecer UK universal por propietario/Tipo o valor.

## 5. Catálogos del perfil

La selección de Tipo se resuelve por uso y Configuracion efectiva, diferenciada de los permisos de acceso. Los siguientes códigos documentales no acreditan carga de datos.

Los significados y usos se conservan junto a las descripciones de los elementos y en DOM-004/DC-031; no se incorpora otro catálogo por esta ficha.

## 6. Correspondencia y verificación

Las descripciones de la clase, sus 19 atributos y 2 asociaciones presentes en `cursos(1).xmi` coinciden con las fichas fuente. Los tipos, multiplicidades y propiedades de la tabla se han leído de esa exportación; esta revisión no certifica el ERD, SQL, ejecución de validadores o imágenes actualizadas.

La clasificación tipoFecha y la autorrelación rectificacionFecha están presentes y documentadas con sus roles, multiplicidades y descripciones. La diferencia de correspondencia queda resuelta; no se requiere cambio del modelo.
