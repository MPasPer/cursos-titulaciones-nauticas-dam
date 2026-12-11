# DC-021 — Base física e histórica del Buque

**Descripción:** Define el perfil de BuqueBase con ubicación y temporalidad propias, final abierto conocido, condiciones, clasificación y colecciones transversales, separado del Centro de referencia y de la utilización efectiva.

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
| Identificador | DC-021 |
| Versión | 1.1 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-19 |

## 1. Alcance

Perfil de BuqueBase, en RecursosLogistica, con 21 atributos propios. Las clases relacionadas conservan sus perfiles responsables. El diseño documentado y su realización técnica tienen verificaciones diferenciadas.

## 2. Clase y atributos

### 2.1. BuqueBase

> Representa el lugar o punto desde el que un Buque se encuentra disponible o inicia habitualmente su utilización durante un periodo determinado. Conserva identidad contextual propia para mantener la evolución histórica de las bases del Buque. No equivale necesariamente a puerto, Centro de referencia, LugarPractica ni lugar efectivo de una actividad concreta, aunque pueda coincidir físicamente con alguno de ellos. Cada BuqueBase corresponde exactamente a un Buque y un Buque puede disponer de múltiples BuqueBase a lo largo del tiempo. Conserva localización y condiciones suficientes para interpretar un episodio de aplicabilidad, distinguiendo final abierto conocido de final desconocido. La clasificación, Dirección o base actual no acreditan disponibilidad, propiedad o utilización; los cambios deben conservar la interpretación histórica pertinente.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| descripcion | string | 0..1 | — | — |
| contexto_base | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| contexto_temporal | string | 1 | — | — |
| fin_abierto | boolean | 0..1 | — | — |
| condiciones_concurrencia | string | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_aplicacion | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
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

> Referencia funcional de la base contextual cuando exista, con ámbito interpretable. No código de puerto obligatorio, identidad global de ubicación o clave única por Buque.

### 2.4. nombre

> Denominación legible de este contexto de base física. Coincidencia de nombre con otro registro, Centro o lugar no demuestra identidad o equivalencia.

### 2.5. descripcion

> Descripción complementaria de la base física, sin sustituir localización, condiciones, periodo o fuentes.

### 2.6. contexto_base

> Objeto, alcance y circunstancias que permiten interpretar este lugar como base física de este Buque para un periodo concreto. No acredita propiedad, disponibilidad para cualquier actividad, asignación a Acta, traslado realizado o utilización efectiva.

### 2.7. referencia_condiciones

> Referencia interpretable a las condiciones aplicables a esta base y periodo, con sujeto, responsable, momento y efecto cuando corresponda. No sustituye su comprobación ni crea una FK.

### 2.8. referencia_fuente

> Procedencia identificable de ubicación, temporalidad, condiciones y alcance registrados, con precisión suficiente para interpretar y contrastar su aplicabilidad. No acredita por sí sola vigencia universal o aptitud para una actividad.

### 2.9. contexto_temporal

> Significado y alcance del periodo de aplicabilidad de esta base, distinguiendo propuesta futura, aplicabilidad sustentada y hecho histórico, con referencias y precisión suficientes. Define el episodio interpretado por fechas_aplicacion y fin_abierto; no demuestra un traslado físico ni implementa reconstrucción histórica.

### 2.10. fin_abierto

> Indica cuando esté determinado que el periodo tiene un final abierto conocido y sustentado. true no significa desconocimiento ni vigencia perpetua; false exige un límite de fin conocido interpretable. Ausencia significa no determinado, no false. Debe ser coherente con las Fechas y condiciones; no autoriza inventar un extremo o dar por completa una temporalidad esencial insuficiente.

### 2.11. condiciones_concurrencia

> Condiciones y fundamento que permiten valorar la aplicabilidad simultánea con otras bases cuando sea pertinente. No crea una exclusividad universal o un permiso general de solapamiento; la falta de regla esencial impide declarar admisible el caso.

### 2.12. fundamento_registro

> Fundamento suficiente del establecimiento, cambio o finalización de aplicabilidad conservados y de su alcance. No acredita por sí solo confirmación, autorización, disponibilidad o utilización; una equivalencia completa no requiere crear otro cambio ficticio.

### 2.13. limites_conservacion

> Alcance y límites conocidos de la información e historia conservadas para reconstruir qué base correspondía a cada periodo. No satisface mediante texto una obligación esencial de recuperación ni permite reinterpretar hechos anteriores por la ubicación actual.

### 2.14. incidencias

> Incidencias pertinentes de ubicación, temporalidad, condiciones o conservación en este contexto. Ausencia de incidencias no demuestra coherencia, disponibilidad o completitud; un límite esencial conocido no se da por resuelto al anotarlo.

### 2.15. fechas_aplicacion

> Colección derivada de Fechas cuyo único elemento asociado es esta BuqueBase. Uso inicial 222921 para inicio y fin del periodo de aplicabilidad, con Tipo, naturaleza, fuente, precisión y contexto propios. Un límite futuro no prueba cambio ya efectivo; la ausencia de Fecha de fin no distingue por sí sola final abierto conocido de información desconocida, que deben interpretarse con fin_abierto y contexto_temporal. No hereda Fechas de Buque, Centro, asignación o utilización.

### 2.16. direcciones

> Colección derivada de Direccion cuyo único elemento asociado es esta BuqueBase. Cada Direccion conserva exactamente un Tipo funcional principal según el uso 140000, padre explícito 100. Opciones iniciales: 1400000001 Principal; 1400000002 Fiscal; 1400000003 Comercial; 1400000004 Envío; 1400000005 Residencia; 1400000006 Centro de formación; 1400000007 Puerto de amarre. La admisión depende de la función y alcance de esta base; pertenecer al grupo no hace aplicables todas sus opciones. Se admiten varias Direcciones del mismo Tipo, sin unicidad por propietario y Tipo ni una instancia obligatoria por opción. Principal no establece por sí solo unicidad o preferencia efectiva, ni Puerto de amarre exige que toda base sea un puerto. Conserva los datos físicos de ubicación mediante los componentes pertinentes de Direccion y referencia_localizacion cuando la dirección no sea postal, sin atributo escalar paralelo en BuqueBase. contexto_base conserva función, circunstancias y alcance del episodio del Buque. La colección es opcional: no impone una Direccion para toda base; la suficiencia de localización o referencias se comprueba según la necesidad y las fuentes, sin dar por completo un caso con información esencial desconocida. No comparte instancias con Buque, Centro u otros lugares por coincidencia física, ni copia automáticamente sus direcciones. La dirección actual no reconstruye por sí sola la ubicación histórica de cada periodo ni acredita disponibilidad o utilización.

### 2.17. enlaces

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

### 2.18. observaciones

> Información complementaria pertinente de la base contextual. No sustituye ubicación suficiente, condiciones, fuente, periodo o fundamento.

### 2.19. activo

> Disponibilidad operativa del registro de base, inicialmente verdadera. No equivale a aplicabilidad temporal, base actual única o disponibilidad/adecuación del Buque para una actividad. Desactivar no borra historia ni finaliza automáticamente periodos; tampoco informa deleted_at o modifica Buque u otros registros en cascada.

### 2.20. created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

### 2.21. updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

### 2.22. deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 3. Asociaciones

Cada multiplicidad se indica junto a la clase de su extremo.

### 3.1. basesBuque

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Buque | buque | 1 |
| BuqueBase | bases_fisicas | 0..* |

> Relaciona cada BuqueBase con el único Buque al que corresponde y permite que un Buque conserve cero o múltiples bases físicas a lo largo del tiempo. La multiplicidad no implica que varias bases sean simultáneamente aplicables y un cambio posterior de base no debe reinterpretar retroactivamente Actas, prácticas, desplazamientos o utilizaciones históricas del Buque.

### 3.2. claseBase

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| BuqueBase | bases_por_clase | 0..* |
| Tipo | clase_base | 0..1 |

> Clasifica opcionalmente BuqueBase por la clase descriptiva de ubicación mediante Tipo, uso inicial 313200. Cada base puede tener cero o un Tipo en este papel y un Tipo puede clasificar cero o múltiples bases. Puerto, marina, instalación, almacén, ubicación terrestre, Centro coincidente y otro lugar descrito no sustituyen la ubicación concreta, crean un Centro o acreditan disponibilidad, aptitud o uso efectivo.

## 4. Contratos y restricciones

### Identidad contextual y pertenencia

Cada BuqueBase corresponde exactamente a un Buque y conserva un contexto de ubicación y episodio de aplicabilidad interpretables. El lugar físico por sí solo no es la identidad de esta relación temporal: nombre, código, Dirección o Centro coincidentes no bastan para reconocer equivalencia, fusionar o reasignar la base a otro Buque. El mismo lugar puede aparecer en contextos temporales distintos si existen hechos y condiciones que lo justifiquen; no UK universal por Buque o ubicación, ni alta duplicada para aparentar un cambio. CU-059 requiere equivalencia actual completa antes de decidir mantenimiento nuevo; un antecedente finalizado no se reactiva automáticamente para evitar otro contexto cuando corresponda.

La asociación no es composición y no autoriza borrar el histórico al desactivar Buque o base. No se obliga a todo Buque a disponer de una base activa actual. Ausencia conocida difiere de desconocimiento; no crear Buque, Centro, puerto o lugar ficticios para completar datos. La referencia a Buque y las condiciones se conservan sin modificar el perfil recién cerrado de DC-011.

### Ubicación y Direccion

Los datos físicos de ubicación se conservan mediante Direccion y sus componentes pertinentes, incluida referencia_localizacion cuando no baste una dirección postal estructurada; BuqueBase no conserva un escalar físico paralelo. contexto_base aporta la función, circunstancias y alcance del episodio. Localización o referencias deben ser suficientes según la necesidad, sin obligar una Direccion para toda base ni imponer coordenadas, puerto normalizado, postal o geocodificador universales. Si el contexto necesita una referencia externa verificable, debe cerrarse su integridad antes de operar; un texto o Enlace no la implementa. La clasificación describe la base, no identifica por sí sola el lugar.

Direcciones se obtienen por el único elemento asociado admitido por DC-025/RN-CON-003. No herencia de Contacto, asociación directa nueva, FK o teléfonos/correos por analogía; BuqueBase está admitida para Direccion, no se amplían otros mecanismos por esa pertenencia. La instancia no se comparte o reasigna a Centro/Buque aunque coincidan físicamente. La ubicación actual o una Dirección mutable no bastan para reconstruir qué lugar sustentó cada periodo; deben preservarse valores/referencias pertinentes con significado propio. La integración postal ya prevista en DC-025 conserva su fase, sin consulta o servicio externo elegido por este perfil.

### Periodo, final abierto e información desconocida

fechas_aplicacion conserva inicio/fin de aplicabilidad con significado, naturaleza, precisión y fuente, no el momento técnico de guardar. contexto_temporal delimita el episodio al que corresponde fin_abierto; no usar un booleano para resumir finales distintos de múltiples episodios. Si deben conservarse aplicaciones separadas, deben distinguirse sin reescribir las anteriores o mezclar sus límites.

fin_abierto=true declara un final abierto conocido y sustentado en ese contexto; no fabrica vigencia indefinida, unicidad de base actual o disponibilidad. fin_abierto=false requiere un límite conocido interpretable; ausencia significa no determinado. No poner true automáticamente porque falte una Fecha de fin, ni false por defecto. Una Fecha de fin incompatible con periodo abierto requiere resolver significado/contexto, no borrarla silenciosamente o ignorarla. Los controles se concretarán antes de operaciones; el atributo por sí solo no los ejecuta.

La colección 0..* no autoriza conservar como completo un periodo esencial indeterminado. CU-059 exige información suficiente para el alcance: cuando falte, impedir la propuesta afirmativa sin fabricar extremos, precisión, duración o zona horaria. Un periodo abierto es admisible sólo si lo sustentan información y reglas. Comparar comienzo y fin requiere episodio, naturaleza y precisión compatibles; no imponer instante exacto o duración por diferencia de días si la fuente no lo permite.

Puede conservarse aplicabilidad futura sustentada, diferenciada de propuesta no confirmada y de cambio físico ya producido. Una Fecha futura no demuestra que el Buque se haya trasladado, ni programa evento o espera técnica automática. No se añade EventoCalendario por analogía. Un cambio de base no crea Desplazamiento, asignación o uso efectivo.

### Varias bases y simultaneidad

Buque 1 — 0..* BuqueBase permite historia de bases, no simultaneidad libre ni exclusividad universal. Valorar efectos y periodos afectados como conjunto, con las condiciones funcionales pertinentes. Falta de regla esencial impide afirmar admisibilidad, sin recortar intervalos, cerrar todas las bases previas o inventar una prohibición/permiso. condiciones_concurrencia conserva fundamento conocido, no una nueva regla ejecutable o facultad del Gestor por texto.

Finalizar aplicabilidad conserva antecedente y periodo; no obliga a una base sustituta. Cerrar un periodo no equivale a desactivar la ficha, borrar o informar deleted_at. Activo es disponibilidad operativa del registro y no determina vigencia temporal. Ninguna categoría o periodo de base prueba activo funcional, disponibilidad y adecuación del Buque para un compromiso de actividad; CU-096 conserva esa comprobación.

### Centro y otras responsabilidades

Centro de referencia de Buque es la relación organizativa opcional ya cerrada en DC-011; no se cambia al mantener base física. Una base puede coincidir con un Centro, LugarPractica o LugarExamen sin fusionar funciones ni crear sus relaciones por coincidencia. No propiedad jurídica, capacidad, aptitud o permiso de uso por identidad del lugar.

La fuente inicial de DC-021 no fija cardinalidad de una asociación específica BuqueBase–Centro y CU-059 no la cierra. Se mantiene excluida: no se supone 0..1 ni N:M, no se sustituye por centro_id, ni se afirma que clase_base=centro_coincidente identifique un Centro concreto. Cuando una operación necesite conservar o recorrer Centros vinculados a una base, deberá concretarse significado, cardinalidades y referencia verificable en fuentes responsables antes de construir esa relación. Es una reserva explícita de esa capacidad condicionada, no un vínculo implementado con texto.

ActaBuque conserva asignación; LugarPractica/LugarExamen y sus relaciones conservan ubicación efectiva. Cambiar ubicación o base actual no reinterpreta Actas, prácticas, Desplazamientos o resultados previos. No nuevos recursos o jerarquías universales, contabilidad, mantenimiento técnico o comunicación automática por esta vista.

### Historia recuperable y operaciones

Antes de aplicar establecimiento/cambio/finalización deben conservarse contexto, condiciones, significado, periodos y referencias pertinentes para reconstruir qué base correspondía, sin depender de Auditoria o del estado actual. No copia íntegra/versionado universal impuesto, pero un historial técnico o referencia mutable insuficientes no acreditan la garantía. limites_conservacion e incidencias no satisfacen una obligación esencial de recuperación por anotarla.

No se incorporan operaciones UML, CRUD, validadores ejecutados, datos, código, políticas o mapeo de persistencia. Antes de operaciones dependientes: identidad/equivalencia y correspondencia de ubicación, selección contextual, coherencia de fechas/final abierto, admisibilidad conjunta de periodos y concurrencia, referencias verificables cuando se necesiten y recuperación histórica. Confirmación/revalidación de CU-059 y sus desenlaces no se dan por ejecutados por construir el perfil. El detalle es construible dentro del alcance delimitado; las reservas no se presentan como soluciones definitivas.

## 5. Catálogos del perfil

La selección de Tipo se resuelve por uso y Configuracion efectiva, diferenciada de los permisos de acceso. Los siguientes códigos documentales no acreditan carga de datos.

| Código de Tipo de Fecha | Significado |
|---|---|
| 2229210001 | Inicio de aplicabilidad de la base |
| 2229210002 | Fin de aplicabilidad de la base |

| Código de Tipo | Significado inicial |
|---|---|
| 1400000001 | Principal |
| 1400000002 | Fiscal |
| 1400000003 | Comercial |
| 1400000004 | Envío |
| 1400000005 | Residencia |
| 1400000006 | Centro de formación |
| 1400000007 | Puerto de amarre |

| Código de Tipo | Clase de ubicación |
|---|---|
| 3132000001 | puerto |
| 3132000002 | marina |
| 3132000003 | instalacion |
| 3132000004 | almacen |
| 3132000005 | ubicacion_terrestre |
| 3132000006 | centro_coincidente |
| 3132000007 | otro_lugar_descrito |

## 6. Correspondencia y verificación

Las descripciones de la clase, sus 21 atributos y 2 asociaciones presentes en `cursos.xmi` coinciden con las fichas fuente. Los tipos, multiplicidades y propiedades de la tabla se han leído de esa exportación; esta revisión no certifica el ERD, SQL, ejecución de validadores o imágenes actualizadas.

No se requiere modificar estas clases por su transferencia documental.
