# DC-017 — Realización combinada de prácticas

**Descripción:** Define la vista estructural de RealizacionPracticaCombinada como unidad organizativa contextual que permite representar la ejecución conjunta de dos o más ActaPractica sin fusionar sus identidades, condiciones, participaciones ni efectos académicos.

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
| Identificador | DC-017 |
| Versión | 1.1 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-19 |

## 1. Alcance

Perfil de RealizacionPracticaCombinada, en Practicas, con 19 atributos propios. Las clases relacionadas conservan sus perfiles responsables. El diseño documentado y su realización técnica tienen verificaciones diferenciadas.

## 2. Clase y atributos

### 2.1. RealizacionPracticaCombinada

> Representa una unidad organizativa contextual con identidad y trazabilidad propias utilizada cuando dos o más ActaPractica se desarrollan conjuntamente como una única ejecución material permitida por las condiciones aplicables. Conserva únicamente información común de organización, planificación y ejecución cuando corresponda, sin sustituir ni fusionar las ActaPractica participantes, sus condiciones, participaciones, Fechas y efectos académicos propios. La coincidencia temporal o disponibilidad de recursos no justifican por sí solas la combinación ni generan realizaciones ficticias o cumplimiento adicional.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| descripcion | string | 0..1 | — | — |
| contexto_combinacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| fundamento_combinacion | string | 1 | — | — |
| contexto_planificacion | string | 0..1 | — | — |
| contexto_ejecucion | string | 0..1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_comunes | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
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

> Referencia funcional de la unidad organizativa cuando exista. Su ámbito debe ser interpretable; no identificador universal por fecha, conjunto de prácticas o Acta ni sustituto de identidad estable.

### 2.4. nombre

> Denominación legible de la ejecución conjunta. No acredita por sí sola equivalencia, admisibilidad normativa o identidad del conjunto de realizaciones participantes.

### 2.5. descripcion

> Explicación complementaria de la organización compartida. No sustituye condiciones, fuentes, pertenencias o hechos propios de cada realización.

### 2.6. contexto_combinacion

> Organización material conjunta que justifica identidad y trazabilidad propias para dos o más realizaciones de práctica identificadas. Debe distinguir una ejecución funcionalmente conjunta de una mera coincidencia temporal; no fusiona las actividades o sus requisitos.

### 2.7. referencia_condiciones

> Referencia recuperable a las condiciones realmente aplicadas a la combinación y su contexto, manteniendo identificables las condiciones propias de cada realización participante. No reconstruye el pasado únicamente desde reglas actuales mutables.

### 2.8. referencia_fuente

> Procedencia suficiente y recuperable de las condiciones e información que sustentan la ejecución conjunta. No demuestra aplicabilidad o permiso normativo por una cadena o Enlace, ni autoriza una combinación concreta sin comprobar su contexto.

### 2.9. fundamento_combinacion

> Justificación suficiente de por qué estas realizaciones constituyen una unidad conjunta admisible en las condiciones aplicables. No acredita por sí sola realización efectiva, satisfacción de requisitos, participación individual o reconocimiento.

### 2.10. contexto_planificacion

> Información común prevista para coordinar la ejecución cuando exista. La previsión no prueba ejecución, reserva efectiva de recursos o participación; su evolución relevante debe quedar recuperable sin reescribir lo que realmente ocurrió.

### 2.11. contexto_ejecucion

> Hechos comunes efectivamente conocidos de la ejecución conjunta, con alcance y límites suficientes para distinguirlos de la previsión. No sustituye las realizaciones, condiciones, tiempos o resultados individuales ni considera completada toda actividad por un hecho común.

### 2.12. limites_conservacion

> Alcance y límites conocidos de la información común e histórica conservada. No subsana la falta de pertenencias, condiciones o hechos esenciales ni implementa por un texto la conservación recuperable de su evolución.

### 2.13. incidencias

> Incidencias comunes pertinentes a la organización o ejecución conjunta. Cada realización conserva las incidencias y consecuencias que le correspondan; una incidencia común no impone el mismo resultado académico a todos los participantes.

### 2.14. fechas_comunes

> Colección derivada de Fechas cuyo elemento asociado es esta realización combinada. Uso inicial 222916: inicio y fin previstos e inicio y fin efectivos de la ejecución conjunta cuando consten, con Tipo, fuente, precisión y contexto propios. No hereda ni sustituye las Fechas de cada práctica participante, ni calcula horas individuales o acredita cumplimiento.

### 2.15. enlaces

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

### 2.16. observaciones

> Información complementaria pertinente de la unidad organizativa. No sustituye fuentes, condiciones, pertenencias o justificación de la combinación.

### 2.17. activo

> Disponibilidad operativa de la unidad organizativa, inicialmente verdadera. Desactivar no elimina sus realizaciones participantes, borra pertenencias históricas, cambia ejecución o resultados, ni satisface o revoca requisitos. No informa deleted_at ni desactiva otras clases en cascada.

### 2.18. created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

### 2.19. updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

### 2.20. deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 3. Asociaciones

Cada multiplicidad se indica junto a la clase de su extremo.

### 3.1. practicasCombinadas

**Propietario:** Practicas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| RealizacionPracticaCombinada | realizacion_combinada | 0..1 |
| ActaPractica | realizaciones_practica | 2..* |

> Relaciona una realización combinada con las ActaPractica que participan en la ejecución conjunta. Cada RealizacionPracticaCombinada agrupa dos o más ActaPractica y cada ActaPractica puede no pertenecer a ninguna combinación o pertenecer como máximo a una. La asociación no fusiona las identidades de las prácticas participantes ni implica por sí misma cumplimiento académico adicional.

## 4. Contratos y restricciones

### Unidad conjunta y pertenencias

Una RealizacionPracticaCombinada requiere al menos dos ActaPractica reales y cada ActaPractica puede estar como máximo en una combinación. No se crea una combinación vacía, con un único miembro o con realizaciones ficticias para completar la multiplicidad. Una coincidencia temporal no acredita unidad funcional; contexto y fundamento deben justificarla. La asociación no lleva agregación/composición ni autoriza borrado en cascada.

Cada realización conserva Acta, Practica, condiciones, ejecución, intervenciones y participaciones individuales. No se impone que todas pertenezcan al mismo Acta sin fuente, ni se autoriza indiscriminadamente combinar actividades de Actas diferentes: la admisibilidad se determina por condiciones y fuentes del contexto. La pertenencia y su evolución relevante deben poder recuperarse históricamente; activo, timestamps o una referencia al conjunto actual no implementan esa garantía. Cambiar miembros no puede reescribir qué actividades se desarrollaron conjuntamente en una actuación anterior.

### Información común y hechos propios

Planificación común y ejecución efectiva son datos distintos. Fechas previstas no demuestran ejecución; Fechas comunes no se heredan ni copian automáticamente en ActaPractica, AlumnoActaPractica o la intervención docente. La colección temporal clasificada conserva sus propias fuentes, precisión y contexto. Si se comparan inicios/fines, han de pertenecer al mismo contexto y tener precisión suficiente; no emparejar episodios distintos ni inventar horas por límites imprecisos.

No duración conjunta escalar, suma de horas-persona o multiplicación de horas por número de prácticas. El tiempo individual realizado o reconocido y la suficiencia académica siguen en sus clases responsables. La combinación no acredita asistencia, resultado, satisfacción de TituloPractica, reconocimiento o certificación. Cada antecedente o certificado pertinente conserva su propia responsabilidad; no nueva clase de resultado o certificado por esta ampliación.

### Recursos, tramos y calendario

Las referencias narrativas a coordinación no representan recursos asignados o utilizados. Instructor, Buque, Centro, LugarPractica, Vehiculo y Remolque mantienen sus bloques propietarios, sin crear aquí una superclase Recurso, campos de sus claves o relaciones paralelas. La selección/asignación común de recursos requiere su diseño responsable antes de operar con ella; esta ficha no la declara resuelta por contexto_planificacion o contexto_ejecucion. TramoActaPractica y EventoCalendario conservan sus fases; no asociaciones nuevas por analogía.

### Conservación y condiciones de entrada a operaciones

Antes de operaciones dependientes deberán concretarse y comprobarse admisibilidad de la combinación, pertenencias con mínimo de dos y máximo de una por realización, identidad/equivalencia, aplicación de condiciones y fuentes, selección contextual de Fecha y recuperación de cambios históricos. No se presentan como implementados por strings, Auditoria, timestamps o enlaces. Disponibilidad operativa no equivale a realización completa o validez; desactivar la combinación no elimina la pertenencia histórica ni retira resultados individuales.

No método CRUD o de negocio incorporado automáticamente desde el recorrido de PRC-004. El perfil detalla atributos, contratos y una asociación; operaciones, representación histórica y mapeo de datos requieren fase propia. No nueva norma legal o combinación concreta certificada como permitida, Actor, permiso, dato o código ejecutado por definir este perfil.

## 5. Catálogos del perfil

La selección de Tipo se resuelve por uso y Configuracion efectiva, diferenciada de los permisos de acceso. Los siguientes códigos documentales no acreditan carga de datos.

| Código de Tipo de Fecha | Significado |
|---|---|
| 2229160001 | Inicio previsto de ejecución conjunta |
| 2229160002 | Fin previsto de ejecución conjunta |
| 2229160003 | Inicio efectivo de ejecución conjunta |
| 2229160004 | Fin efectivo de ejecución conjunta |

## 6. Correspondencia y verificación

Las descripciones de la clase, sus 19 atributos y 1 asociaciones presentes en `cursos.xmi` coinciden con las fichas fuente. Los tipos, multiplicidades y propiedades de la tabla se han leído de esa exportación; esta revisión no certifica el ERD, SQL, ejecución de validadores o imágenes actualizadas.

No se requiere modificar estas clases por su transferencia documental.
