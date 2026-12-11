# DC-030 — Traslado entre participaciones AlumnoActa

**Descripción:** Define la vista estructural de `AlumnoActaTraslado` como relación histórica con identidad propia entre dos participaciones `AlumnoActa` del mismo Alumno, diferenciando inequívocamente origen y destino y preservando el histórico funcional del traslado.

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
| Identificador | DC-030 |
| Versión | 1.5 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-19 |

## 1. Alcance y referencias

1 clases propias (AlumnoActaTraslado), 27 atributos y 2 asociaciones del alcance documental. Las clases referenciadas conservan sus perfiles responsables. La definición de este diseño no acredita su implementación.

DC-000 define los criterios comunes; DC-016, DC-018, DC-025 y DC-031 los mecanismos transversales. Las referencias nominales identifican responsabilidades sin acreditar implementación.

## 2. Clases y atributos

### 2.1. AlumnoActaTraslado

**Paquete propietario:** Actas.

> Representa la relación histórica con identidad funcional propia producida cuando un mismo Alumno pasa desde un AlumnoActa de origen a un nuevo AlumnoActa de destino correspondiente a otra Acta. Cada AlumnoActaTraslado identifica exactamente una participación de origen y una de destino, ambas del mismo Alumno y pertenecientes a Actas diferentes. Conserva el significado histórico del traslado sin modificar retroactivamente el AlumnoActa de origen, sin convertir el destino en una copia indiscriminada y sin implicar por sí mismo reconocimiento automático de antecedentes, consecuencias económicas, documentales o académicas. Puede conservar mediante los mecanismos transversales aplicables sus Fechas, motivo, Estado, Documento, observaciones y demás circunstancias relevantes. El perfil conserva condiciones y fuentes aplicadas, fundamento de efectividad, contexto de antecedentes/consecuencias y Fechas propias sin duplicar hechos de origen o destino. Las referencias recuperables no implementan por sí solas integridad de consecuencias o una cadena de rectificaciones; los traslados sucesivos conservan identidad independiente.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| referencia | string | 0..1 | — | — |
| contexto_traslado | string | 1 | — | — |
| contexto_origen | string | 1 | — | — |
| contexto_destino | string | 1 | — | — |
| motivo | string | 0..1 | — | — |
| referencia_solicitud | string | 0..1 | — | — |
| referencia_autorizacion | string | 0..1 | — | — |
| referencia_gestion | string | 0..1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| fundamento_traslado | string | 1 | — | — |
| referencia_antecedentes | string | 0..1 | — | — |
| contexto_aprovechamiento | string | 0..1 | — | — |
| contexto_academico | string | 0..1 | — | — |
| contexto_economico | string | 0..1 | — | — |
| referencia_consecuencias | string | 0..1 | — | — |
| referencia_historico | string | 0..1 | — | — |
| fechas_traslado | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### AlumnoActaTraslado.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### AlumnoActaTraslado.referencia

> Referencia funcional del traslado en su ámbito cuando exista. No clave única universal, solicitud autónoma o identidad de AlumnoActa de origen/destino.

#### AlumnoActaTraslado.contexto_traslado

> Contexto funcional suficiente del traslado efectivo, con finalidad y alcance interpretables. La relación consolidada no representa una solicitud pendiente ni un traslado no realizado.

#### AlumnoActaTraslado.contexto_origen

> Condiciones relevantes del contexto de origen necesarias para interpretar históricamente el traslado. No copia íntegra de la participación ni una segunda identidad: origen se determina por su asociación estable.

#### AlumnoActaTraslado.contexto_destino

> Condiciones relevantes del contexto de destino aplicadas al traslado. El destino conserva identidad propia y sus condiciones; no se reconstruye copiando automáticamente el origen o leyendo sólo la configuración actual.

#### AlumnoActaTraslado.motivo

> Causa funcional conocida que justifica el traslado cuando corresponda. Si es exigible debe ser suficiente antes de realizarlo. No catálogo cerrado, Estado o cambio de titulación encubierto.

#### AlumnoActaTraslado.referencia_solicitud

> Referencia recuperable al antecedente de solicitud cuando exista y deba conservarse. No nueva clase SolicitudTraslado ni solicitud que por sí sola demuestre efectividad.

#### AlumnoActaTraslado.referencia_autorizacion

> Referencia recuperable a autorización o comprobación pertinente cuando corresponda, con procedencia y ámbito. No permiso concedido por conservar texto ni equivalencia automática entre autorización y efectividad.

#### AlumnoActaTraslado.referencia_gestion

> Referencia contextual recuperable al Usuario actor o proceso que gestionó la actuación cuando deba conocerse. No nueva asociación Usuario, identificación del Alumno desde el actor o sustituto del histórico por Auditoria.

#### AlumnoActaTraslado.referencia_condiciones

> Referencia recuperable a condiciones funcionales, normativas y de autorización aplicadas al traslado, con alcance identificable. Sus cambios posteriores no reinterpretan automáticamente el hecho ya producido.

#### AlumnoActaTraslado.referencia_fuente

> Procedencia identificable y recuperable de la información del traslado, diferenciando comprobación, declaración y hecho determinado. No validez o integridad acreditadas por registrar una referencia.

#### AlumnoActaTraslado.fundamento_traslado

> Fundamento suficiente de la procedencia y efectividad del traslado entre participaciones del mismo Alumno y Actas diferentes dentro del contexto permitido. No Resultado realizado fabricado a partir de una solicitud.

#### AlumnoActaTraslado.referencia_antecedentes

> Referencia recuperable al conjunto pertinente de antecedentes examinados y a su procedencia cuando corresponda. No vinculación heterogénea controlada implementada por string o copia de todos los hechos del origen.

#### AlumnoActaTraslado.contexto_aprovechamiento

> Contexto suficiente de la evaluación de antecedentes y alcance de su aprovechamiento, distinguiendo potencialmente aprovechable, válido, aplicable y reconocido cuando sea necesario. No reconocimiento automático por existir traslado.

#### AlumnoActaTraslado.contexto_academico

> Contexto conocido de las consecuencias académicas y de las condiciones de destino cuando deba conservarse. No copia de situación académica del origen ni valoración autoritativa paralela de AlumnoActa.

#### AlumnoActaTraslado.contexto_economico

> Contexto conocido de las consecuencias económicas derivadas cuando corresponda. Sus hechos conservan identidad en ObligacionEconomica, Pago, PagoObligacion, ApunteContable y ApunteCausante; no saldo o Pago copiado.

#### AlumnoActaTraslado.referencia_consecuencias

> Referencia recuperable a hechos o resultados responsables de consecuencias académicas, documentales o económicas cuando corresponda. No integridad heterogénea, reconocimiento o efecto ejecutado por ser texto.

#### AlumnoActaTraslado.referencia_historico

> Referencia recuperable a antecedentes y evolución funcional necesarios para interpretar este traslado y otros sucesivos cuando proceda. No cadena controlada, reversión o histórico completo implementados por string.

#### AlumnoActaTraslado.fechas_traslado

> Fechas funcionales propias de AlumnoActaTraslado. Uso 222937, padre explícito 220: 2229370001 Solicitud de traslado; 2229370002 Autorización del traslado; 2229370003 Resolución del traslado; 2229370004 Efectividad del traslado. Cada Fecha conserva único elemento asociado, Tipo, naturaleza, precisión, fuente y episodio. No una Fecha obligatoria por hoja ni unicidad por Tipo; solicitud, autorización, resolución y efectividad no se heredan de AlumnoActa o created_at.

#### AlumnoActaTraslado.limites_conservacion

> Alcance y límites conocidos de información e histórico conservados. Texto, Estado, Auditoria, Enlace y timestamps no sustituyen los hechos del traslado o de sus consecuencias.

#### AlumnoActaTraslado.incidencias

> Incidencias conocidas y alcance de su información. Ausencia no demuestra validez de todos los antecedentes, coherencia global o inexistencia de efectos posteriores.

#### AlumnoActaTraslado.enlaces

> Referencias documentales y evidencias propias del traslado mediante Enlace, conservando su único elemento asociado. No clase TrasladoDocumento, autenticidad acreditada por URL o copia del Documento del origen.

#### AlumnoActaTraslado.observaciones

> Información complementaria pertinente al traslado, sin sustituir origen, destino, fundamento, condiciones, efectividad o referencias esenciales.

#### AlumnoActaTraslado.activo

> Disponibilidad operativa del registro en los usos admitidos. Desactivar no elimina el traslado histórico, revierte su efecto, borra participaciones o convierte el hecho en no realizado.

#### AlumnoActaTraslado.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### AlumnoActaTraslado.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### AlumnoActaTraslado.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 3. Asociaciones

Cada multiplicidad corresponde a la clase junto a su extremo. Los nombres breves se identifican también por sus extremos para distinguir las asociaciones homónimas.

### 3.1. origen — AlumnoActa / AlumnoActaTraslado

**Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoActa | origen | 1 |
| AlumnoActaTraslado | traslados_de_origen | 0..* |

> Relaciona cada AlumnoActaTraslado con el AlumnoActa que desempeña la función de origen. Cada traslado debe identificar exactamente un origen y un AlumnoActa puede intervenir como origen en cero o múltiples traslados históricos. La relación no modifica la Acta a la que pertenece la participación de origen ni elimina su histórico funcional.

### 3.2. destino — AlumnoActa / AlumnoActaTraslado

**Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoActa | destino | 1 |
| AlumnoActaTraslado | traslados_de_destino | 0..* |

> Relaciona cada AlumnoActaTraslado con el AlumnoActa que desempeña la función de destino. Cada traslado debe identificar exactamente un destino y un AlumnoActa puede intervenir como destino en cero o múltiples traslados históricos. El destino constituye una participación independiente y no una copia indiscriminada del AlumnoActa de origen.

## 4. Contratos y restricciones

### 4.1. Contratos e invariantes del traslado

**Dos participaciones, mismo Alumno y Actas diferentes.** Las asociaciones identifican un origen y un destino exactos. Deben corresponder al mismo Alumno, a Actas diferentes y a un traslado admitido por las condiciones funcionales. No hace falta guardar Alumno/Acta como FK escalares o asociaciones adicionales: se determinan desde los dos AlumnoActa. El origen conserva su Acta, identidad, participación e histórico; el destino es independiente y no sustituye al origen. Comprobar el contexto permitido de titulación: si corresponde a un cambio de Titulo, seguir su responsabilidad específica, sin ocultarlo como traslado ordinario.

**Participación previa en destino.** CU-006 §8.9 exige analizar equivalencia y significado: hecho equivalente, participación diferente legítima, traslado previo, histórico distinto o incoherencia. No imponer una unicidad universal Alumno–Acta o un traslado por origen desde este perfil ni reutilizar una participación previa arbitrariamente. Sólo impedir duplicidad funcional injustificada. Antes de escrituras dependientes, cerrar identidad/equivalencia y protección frente a concurrencia; un doble envío no debe crear un segundo traslado del mismo hecho por defecto.

**Efectividad y coherencia.** AlumnoActaTraslado consolidado expresa un traslado efectivo. Se respeta el orden funcional de CU-006/DA-005/DS-006: preparar contexto y participaciones, determinar efectividad, comprobar coherencia global, conservar trazabilidad y comunicar Resultado. Las actuaciones preparatorias no acreditan realizado; mientras el caso no termine correctamente no deben aparecer traslado consolidado o destino definitivo injustificados. Un recorrido no realizado conserva los hechos previos pertinentes mediante sus mecanismos responsables; no se representa con una fila de traslado fallido ni se introduce un tercer Resultado final Traslado indeterminado. Los dos Resultados del CU siguen realizado/no realizado. El UML no implementa transacciones, recuperación o reversión: cerrar materialización/atomicidad y tratamiento de fallos antes de ejecutar escrituras.

**Condiciones y motivo.** Fundamento, condiciones y fuentes deben ser suficientes antes de considerar el hecho válido. La causa se conserva cuando corresponda y debe resolverse si es exigible; no motivos enumerados inventados desde otros grupos. No introducir Estado de AlumnoActaTraslado o motivos mediante Tipo sin fuente/contrato suficientemente definidos. La fase narrativa de solicitud o evaluación no es estado automático del traslado ni del AlumnoActa. No fabricar un flag efectivo, booleano aprobado o Resultado calculado sólo de activo.

**Antecedentes y reconocimiento.** Distinguir potencialmente aprovechable, válido, vigente, aplicable al destino, reconocido cuando corresponda y efectivamente utilizado. Examinar cada antecedente pertinente; no copiar automáticamente prácticas, formación, requisitos, calificaciones, cumplimiento, pagos, documentos o situación académica del origen. Cuando haga falta, Reconocimiento y CumplimientoRequisito conservan su identidad, decisión y procedencia. El nuevo contexto académico se determina desde condiciones reales y hechos admitidos, sin falso estado académico copiado del origen. La ausencia de antecedentes aprovechables puede permitir un traslado válido: no crear un reconocimiento vacío.

**Consecuencias económicas/documentales.** ObligacionEconomica, Pago, PagoObligacion, ApunteContable y ApunteCausante conservan sus hechos y antecedentes, incluido el vínculo pertinente al traslado como causante cuando proceda. No copiar dinero, satisfacer deudas o producir devolución/compensación por existir el traslado. DC-027 conserva sus contratos previos a operaciones y el criterio de viabilidad por Empresa/CU-009. Documento externo no se modifica; Enlace relaciona evidencia propia con su único elemento asociado. Utilizar un documento del origen en destino requiere la relación o reconocimiento correspondiente, no duplicar su identidad ni demostrar validez por URL. Un cambio de contenido externo con el mismo enlace no exige actuación por defecto.

**Referencias e histórico.** referencia_gestion/solicitud/autorizacion/antecedentes/consecuencias/historico expresan procedencia recuperable, no vínculos controlados implementados por string. Antes de operaciones que dependan de ellos, concretar identificación, existencia, equivalencia, integridad, ámbito y recuperación suficientes, incluidos antecedentes examinados, decisión y efectos. No sustituir relaciones del dominio por un texto libre o un resumen de contexto; no declarar el histórico completo implementado por esas referencias. Usuario actor/proceso de gestión no se confunde con el Alumno; Auditoria complementa, con su consulta exclusiva del Administrador del Sistema, y no reemplaza el hecho funcional.

Los traslados sucesivos conservan identidades independientes; no reasignar los extremos de un traslado anterior para simular uno posterior. La corrección de un hecho consolidado debe conservar antecedente y actuación nueva cuando sea admisible. No nueva autorrelación de reversión/continuación sin necesidad y contrato suficientes. Antes de operaciones de corrección resolver representación y efectos recuperables sin sobrescribir el histórico. activo/updated_at/deleted_at son metadatos técnicos del registro conforme al patrón común: no autorización para borrar el hecho histórico, deshacer traslado o alterar origen/destino. No aplicar automáticamente cambios de disponibilidad a las participaciones por el mero traslado.

**Temporalidad propia.** DOM-003 §4.3 y PRC-008 §§2.14/7.6 justifican solicitud, autorización, resolución y efectividad; se concretan en 222937 bajo 220. Cada Fecha pertenece funcionalmente al traslado y conserva Tipo, naturaleza, precisión, fuente y episodio. No una Fecha por hoja obligatoria ni unicidad propietario/Tipo. No inferir efectividad de solicitud/autorización o usar created_at como fecha funcional. La Fecha de actividad, examen, reconocimiento o Pago sigue en su propio hecho; no se traslada al vínculo histórico. No duplicar Fecha de incorporación o salida de los AlumnoActa por confundir propietarios.

Si sólo se conoce precisión parcial, conservarla sin inventar hora o afirmar orden temporal absoluto. Las condiciones de eficacia/retroactividad se resuelven según fuentes aplicables antes de operar, no por una secuencia universal de códigos. Una resolución conocida no equivale a autorización ni a efectividad; las cuatro opciones describen hechos distintos y no un procedimiento obligatorio de cuatro pasos. No código de inicio/fin laboral o periodo de contactos.

**Contactos y restantes fases.** Medios múltiples en Persona o propietario admitido y vínculo organizativo PersonaContacto mantienen sus fuentes y cierres. El lote concreto de contactos/localización ya está cerrado; este contrato no añade contactos o periodo laboral obligatorio por el traslado. No reabrir perfiles conformes por esta precisión.

No operaciones UML, SQL/ORM, FK/índices, código, motores o persistencia decididos. El perfil construido conserva su cierre material; este contrato no acredita transferencia ejecutable, validadores, reconocimiento, escrituras económicas o consultas históricas implementados. Los pendientes esenciales se cierran antes de ejecutar comportamientos dependientes, sin completar datos desconocidos con valores ficticios.

#### 13.4.1. Punto de consolidación, resultados y aceptación

**Fuente responsable: CU-006 — Trasladar un Alumno entre Actas, versión 1.0 Consolidada, §§6–10.** Este detalle concreta la unidad funcional que debe quedar coherente, no un método UML ni una transacción ya diseñada. Las invariantes anteriores se conservan sin repetirse aquí.

| Punto del contrato | Comprobación y alcance |
|---|---|
| Inicio de solicitud | Gestor puede iniciar una solicitud identificable. Existencia, correspondencia, Actas diferentes, causa cuando sea exigible, autorización y condiciones de destino se comprueban durante el recorrido; no se presuponen satisfechas para iniciarlo. |
| Contexto de la propuesta | Identificar Alumno, participación de origen, Acta de origen y destino, naturaleza del objetivo y condiciones/fuentes aplicables. Otro Alumno, mismo Acta o cambio de titulación no se resuelven modificando el origen o simulando traslado ordinario. |
| Participación previa en destino | Examinar su significado: mismo hecho, participación diferente legítima, traslado previo, histórico distinto o incoherencia. Sólo la duplicidad funcional injustificada impide crear el destino nuevo; no UK universal Alumno–Acta ni reutilización arbitraria del existente. |
| Constitución del destino | El nuevo AlumnoActa se constituye bajo el traslado conforme a CU-006; no ejecutar automáticamente la incorporación ordinaria de CU-008 ni trasladar sus salidas como si fuesen las de este proceso. Mantener el mismo Alumno y otra Acta con contexto propio. |
| Dependencias | Reconocimiento, validación documental, consecuencias económicas y determinación académica intervienen sólo cuando procedan, con sus propios resultados y trazabilidad. La ausencia de una dependencia no exigible no exige crear un hecho vacío. |
| Efectividad y coherencia | Determinar efectividad y comprobar después coherencia global de participaciones, vínculo, Fechas y consecuencias pertinentes, conforme al orden funcional del CU. Crear el destino o el vínculo no demuestra por sí solo traslado realizado. |
| Unidad del resultado | Sólo comunicar Traslado realizado cuando el origen permanezca íntegro, el destino nuevo y el vínculo sean coherentes y se conserve la trazabilidad/histórico exigibles. El diseño técnico debe garantizar esa conservación conjunta antes de ejecutar; el contrato no acredita atomicidad implementada. |
| Actuación no completada | No presentar destino definitivo injustificado, vínculo de traslado consolidado falso o consecuencias dependientes de una efectividad inexistente. Conservar los hechos previos pertinentes mediante sus mecanismos; no fila de traslado fallido, tercer resultado o reversión automática supuestos. |

| Resultado final de CU-006 | Postcondición observable |
|---|---|
| Traslado realizado | Mismo Alumno, participaciones independientes en Actas diferentes, origen íntegro, nuevo destino y vínculo explícito, efectividad y coherencia global comprobadas, antecedentes y consecuencias interpretables e histórico necesario conservado. No exige aprovechar todos los antecedentes, consecuencia económica o situación académica concreta. |
| Traslado no realizado | Origen íntegro y ausencia de traslado efectivo ficticio; sin nueva participación definitiva injustificada. Conservar lo que funcionalmente proceda del recorrido, sin afirmar automáticamente ausencia de efectos, rollback o reparación. |

La comunicación ordinaria al Gestor no crea por sí sola Notificacion. Estado, cuando corresponda conforme a su fuente, no habilita un catálogo nuevo del traslado en esta vista. La firma, responsabilidad técnica, identificación de solicitudes repetidas, control de concurrencia y recuperación ante fallos requieren diseño posterior; no se prescriben algoritmos o claves físicas por esta tabla.

| Caso de aceptación | Resultado exigido |
|---|---|
| Origen de otro Alumno, origen inexistente o Acta de destino inexistente | No fabricar participación o identidad para continuar; no traslado realizado. |
| Origen y destino son la misma Acta | No crear el vínculo para simular traslado; determinar el objetivo real. |
| El destino tiene una participación previa legítima distinta | Valorar el significado, no rechazar por el mero par Alumno–Acta ni reutilizar ese registro arbitrariamente. |
| La nueva participación sería duplicidad funcional injustificada | Impedir la duplicación; no otra participación o traslado del mismo hecho por doble solicitud. |
| Ningún antecedente aprovechable | Puede realizarse traslado si se cumplen las demás condiciones; no reconocimiento vacío. |
| Antecedente válido en origen, no aplicable al destino | Conservarlo en origen sin copiarlo o producir efecto en destino. |
| Falta reconocimiento exigible de un antecedente | No utilizarlo como satisfacción; tratar el resultado del reconocimiento y valorar las restantes condiciones del traslado. |
| No existen consecuencias económicas aplicables | No generar obligaciones, pagos o apuntes artificiales; conservar hechos económicos anteriores. |
| Se creó contexto preparatorio pero no se acredita efectividad/coherencia | No informar Traslado realizado ni dejar vínculo consolidado falso; tratamiento técnico de conservación/recuperación pendiente. |
| Traslados sucesivos | Nuevos hechos con identidad y participaciones responsables; no reasignar los extremos del traslado anterior. |

Casos revisados documentalmente, no pruebas ejecutadas. Referencias controladas, conservación recuperable, autorización por ámbito, revalidación bajo concurrencia y tratamiento de fallos deben concretarse y probarse antes de escrituras dependientes. El cierre documental no acredita un traslado ejecutable o integra automáticamente los otros procesos.

## 5. Catálogos del perfil

La selección de Tipo depende del uso y de Configuracion efectiva, diferenciada de los permisos. Los códigos siguientes documentan opciones iniciales; no acreditan su carga en la base de datos.

| Código funcional | Opción inicial |
|---|---|
| 2229370001 | Solicitud de traslado |
| 2229370002 | Autorización del traslado |
| 2229370003 | Resolución del traslado |
| 2229370004 | Efectividad del traslado |

## 6. Correspondencia y verificación

Contraste documental con `cursos(1).xmi` del 19 de noviembre de 2026: las descripciones de 1 clases, 27 atributos y 2 asociaciones coinciden con las fuentes vigentes. Tipos, multiplicidades y propiedades de las tablas se obtienen de esa exportación. No se ha modificado el modelo por esta transferencia.

Los JPG conservan comprobación visual independiente. El cierre documental no acredita un ERD validado, tablas creadas, controles ejecutados, permisos probados ni persistencia histórica implementada. La asociación tipoFecha de DC-018 está presente en cursos(1).xmi, con propietario Tiempo conforme a la decisión vigente.
