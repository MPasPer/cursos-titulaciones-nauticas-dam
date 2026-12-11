# DC-022 — Localización contextual de la realización de prácticas

**Descripción:** Define la vista estructural de la localización contextual de una ActaPractica y de sus posibles TramoActaPractica, reutilizando el Centro contextual del Acta y diferenciándolo de LugarPractica como localización específica.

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
| Identificador | DC-022 |
| Versión | 1.7 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-19 |

## 1. Alcance y referencias

2 clases propias (LugarPractica, TramoActaPractica), 49 atributos y 13 asociaciones del alcance documental. Las clases referenciadas conservan sus perfiles responsables. La definición de este diseño no acredita su implementación.

DC-003, DC-009 y DC-011 definen las realizaciones, participaciones y Centros; DC-018 y DC-025 los mecanismos transversales.

## 2. Clases y atributos

### 2.1. LugarPractica

**Paquete propietario:** RecursosLogistica.

> Representa un lugar funcional identificable utilizado cuando una realización de práctica o uno de sus tramos necesita conservar una localización específica. Permanece diferenciado del Centro organizativo del curso, aunque ambos puedan coincidir físicamente. Su naturaleza puede clasificarse mediante Tipo de forma extensible. No se restringe conceptualmente a una dirección, aula, puerto o instalación concreta. Conserva identidad, ubicación, procedencia, condiciones y características conocidas. Capacidad, clasificación o servicios declarados no acreditan aptitud o disponibilidad para una actividad; contactos y localización transversal son opcionales.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| descripcion | string | 0..1 | — | — |
| contexto_localizacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| capacidad_referencia | decimal | 0..1 | — | — |
| unidad_capacidad | string | 0..1 | — | — |
| contexto_capacidad | string | 0..1 | — | — |
| contexto_servicios | string | 0..1 | — | — |
| condiciones_utilizacion | string | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_condiciones | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| direcciones | Direccion | 0..* | — | ReadOnly, Derived, Unique de colección |
| emails | Email | 0..* | — | ReadOnly, Derived, Unique de colección |
| telefonos | Telefono | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### LugarPractica.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### LugarPractica.codigo

> Referencia funcional del lugar cuando exista, con ámbito interpretable. No clave global obligatoria o criterio suficiente de identidad/equivalencia.

#### LugarPractica.nombre

> Denominación legible del lugar funcional. Homónimos o nombres coincidentes no autorizan duplicación, fusión o reconocimiento de identidad.

#### LugarPractica.descripcion

> Descripción complementaria del lugar y sus características conocidas, sin sustituir identidad, ubicación o fuentes.

#### LugarPractica.contexto_localizacion

> Necesidad y alcance de esta localización funcional específica, distintos de la referencia ordinaria del Centro. Permite interpretar zona, función y correspondencia del lugar sin crear una identidad por cada aula, práctica o alumno cuando no sea necesaria.

#### LugarPractica.referencia_condiciones

> Referencia interpretable a las condiciones conocidas de utilización del lugar, con alcance, sujetos, responsables y momentos pertinentes. La adecuación se comprueba para una actividad concreta y no se acredita por registrar la identidad.

#### LugarPractica.referencia_fuente

> Procedencia identificable de identidad, ubicación y características conservadas, con precisión y alcance suficientes para interpretarlas. No implica vigencia o autorización universal.

#### LugarPractica.capacidad_referencia

> Capacidad conocida conforme a unidad, criterio, fuente y condiciones identificados. No aforo universal, ocupación real o capacidad admisible para cualquier actividad. Desconocido no se sustituye por cero.

#### LugarPractica.unidad_capacidad

> Unidad o criterio con el que se interpreta capacidad_referencia cuando se informe. No deducir personas, plazas, embarcaciones o superficie por el nombre o categoría del lugar.

#### LugarPractica.contexto_capacidad

> Significado, procedencia, precisión y condiciones de la capacidad conservada, diferenciando valor aproximado, declarado o admitido cuando corresponda. No sustituye la comprobación exigible para un uso concreto.

#### LugarPractica.contexto_servicios

> Alcance y límites de los servicios declarados cuando existan, diferenciando oferta general, condiciones y disponibilidad para un uso. Una clasificación de servicio no conserva reserva, cantidad, contrato, estado o utilización física.

#### LugarPractica.condiciones_utilizacion

> Condiciones particulares conocidas del lugar cuando requieran detalle propio, sin equipararlas a autorización o aptitud universal. Su información debe mantenerse pertinente para la actividad y periodo considerados.

#### LugarPractica.fundamento_registro

> Fundamento suficiente de la necesidad funcional, identidad e información admitidas al conservar el lugar o reconocer un equivalente completo. No acredita asignación, utilización, presentación o resultado académico.

#### LugarPractica.limites_conservacion

> Alcance y límites conocidos de información e historia conservadas del lugar. Los usos anteriores deben interpretarse con ubicación y condiciones pertinentes, sin depender sólo de una ficha actual mutable.

#### LugarPractica.incidencias

> Incidencias generales conocidas del lugar con alcance interpretable. Su ausencia no demuestra disponibilidad, seguridad o aptitud para la actividad.

#### LugarPractica.fechas_condiciones

> Colección derivada de Fechas cuyo único elemento asociado es este LugarPractica. Uso inicial 222922 para inicio y fin de aplicabilidad de condiciones generales conocidas cuando precisen temporalidad, con Tipo, fuente, precisión y contexto propios. No fechas de reserva, comunicación, práctica o tramo, ni prueba de disponibilidad o aptitud.

#### LugarPractica.direcciones

> Colección derivada de Direccion cuyo único elemento asociado es este LugarPractica. Cada Direccion conserva exactamente un Tipo funcional principal según el uso 140000, padre explícito 100. Opciones iniciales: 1400000001 Principal; 1400000002 Fiscal; 1400000003 Comercial; 1400000004 Envío; 1400000005 Residencia; 1400000006 Centro de formación; 1400000007 Puerto de amarre. La admisión depende del contexto y finalidad de LugarPractica; pertenecer al grupo no hace aplicables todas sus opciones. Se permiten varios elementos del mismo Tipo, sin unicidad por propietario y Tipo ni un elemento obligatorio por opción. Principal no establece por sí solo unicidad o preferencia efectiva. Conserva la localización física o referencia funcional de ubicación mediante los datos pertinentes de Direccion y referencia_localizacion, también para zonas marítimas, portuarias o ubicaciones sin domicilio postal. La información debe bastar para identificar, localizar o referenciar el lugar al registrarlo en su alcance; 0..* no acredita completitud si falta una referencia esencial. contexto_localizacion conserva función y alcance sin duplicar el dato físico. No comparte instancias con Centro, LugarExamen o BuqueBase por coincidencia espacial ni copia sus direcciones. La dirección actual no reconstruye por sí sola la localización de realizaciones o tramos anteriores.

#### LugarPractica.emails

> Colección derivada de Email cuyo único elemento asociado es este LugarPractica. Cada Email conserva exactamente un Tipo funcional principal según el uso 130000, padre explícito 100. Opciones iniciales: 1300000001 Principal; 1300000002 Personal; 1300000003 Profesional; 1300000004 Académico; 1300000005 Notificaciones; 1300000006 Facturación. La admisión depende del contexto y finalidad de LugarPractica; pertenecer al grupo no hace aplicables todas sus opciones. Se permiten varios elementos del mismo Tipo, sin unicidad por propietario y Tipo ni un elemento obligatorio por opción. Principal no establece por sí solo unicidad o preferencia efectiva. Conserva medios propios del lugar; los personales corresponden a Persona. No hereda ni copia automáticamente medios de Centro, Empresa o personas de contacto. La elección para una comunicación exige contexto y condiciones aplicables. Su existencia no acredita verificación, consentimiento, autorización de envío o contacto efectivo.

#### LugarPractica.telefonos

> Colección derivada de Telefono cuyo único elemento asociado es este LugarPractica. Cada Telefono conserva exactamente un Tipo funcional principal según el uso 130100, padre explícito 100. Opciones iniciales: 1301000001 Principal; 1301000002 Móvil; 1301000003 Fijo; 1301000004 Oficina; 1301000005 Emergencia; 1301000006 Fax. La admisión depende del contexto y finalidad de LugarPractica; pertenecer al grupo no hace aplicables todas sus opciones. Se permiten varios elementos del mismo Tipo, sin unicidad por propietario y Tipo ni un elemento obligatorio por opción. Principal no establece por sí solo unicidad o preferencia efectiva. Conserva medios propios del lugar; los personales corresponden a Persona. No hereda ni copia automáticamente medios de Centro, Empresa o personas de contacto. La elección para una comunicación exige contexto y condiciones aplicables. Su existencia no acredita titularidad, consentimiento, disponibilidad del lugar o contacto efectivo.

#### LugarPractica.enlaces

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

#### LugarPractica.observaciones

> Información complementaria pertinente del registro. No sustituye identidad, fuentes, condiciones, localización, hechos o fundamento.

#### LugarPractica.activo

> Disponibilidad operativa del registro LugarPractica, inicialmente verdadera. No acredita aptitud o disponibilidad para una actividad, ejecución, aplicabilidad temporal o validez académica. Desactivar no borra historia ni cambia otros registros en cascada; tampoco informa deleted_at o finaliza hechos automáticamente.

#### LugarPractica.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### LugarPractica.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### LugarPractica.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.2. TramoActaPractica

**Paquete propietario:** Practicas.

> Representa una parte diferenciada de una ActaPractica cuando esa parte necesita conservar identidad o información contextual propia. Cada TramoActaPractica pertenece exactamente a una ActaPractica. Su utilización es opcional y no obliga a subdividir todas las realizaciones. No equivale a ContenidoPractica ni sustituye la identidad de ActaPractica. Conserva fundamento del desglose, condiciones, previsión y hechos propios con Fechas y duración cuando consten. Su lugar específico es opcional y se resuelve por contexto sin copiar automáticamente información del padre o crear asociaciones directas con Centro.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| descripcion | string | 0..1 | — | — |
| contexto_tramo | string | 1 | — | — |
| fundamento_desglose | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| orden | int | 1 | 0 | — |
| contexto_prevision | string | 0..1 | — | — |
| contexto_realizacion | string | 0..1 | — | — |
| duracion_prevista_horas | decimal | 0..1 | — | — |
| duracion_realizada_horas | decimal | 0..1 | — | — |
| realizacion_completa | boolean | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_tramo | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### TramoActaPractica.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### TramoActaPractica.codigo

> Referencia funcional del tramo cuando exista, interpretable dentro de su contexto. No número universal, clave global o identificador del contenido previsto.

#### TramoActaPractica.nombre

> Denominación legible de la parte diferenciada de la realización. No implica que se haya ejecutado ni que todas las prácticas deban dividirse del mismo modo.

#### TramoActaPractica.descripcion

> Explicación complementaria de la parte diferenciada, sin sustituir fundamento del desglose, condiciones, fuentes o hechos.

#### TramoActaPractica.contexto_tramo

> Objeto, alcance y circunstancias que distinguen esta parte de su única ActaPractica. No equivale a ContenidoPractica, evento de agenda, práctica independiente o combinación de varias realizaciones.

#### TramoActaPractica.fundamento_desglose

> Necesidad funcional de conservar identidad o información propia en esta parte, como temporalidad, duración o localización diferenciada. No se crea un tramo sólo por conveniencia gráfica, por cada contenido o para completar una cuota de sesiones.

#### TramoActaPractica.referencia_condiciones

> Referencia interpretable a condiciones de la parte y su relación con las de la realización, identificando alcance, sujeto, momento y efecto cuando corresponda. No copiar automáticamente condiciones del padre ni suponer que bastan para todo tramo.

#### TramoActaPractica.referencia_fuente

> Procedencia identificable del desglose, condiciones, planificación y hechos conservados del tramo, con alcance suficiente para interpretarlos. No acredita realización o validez por sí sola.

#### TramoActaPractica.orden

> Orden de presentación del tramo dentro de su realización, inicialmente cero. No secuencia temporal, dependencia entre partes, prioridad normativa o unicidad de posición.

#### TramoActaPractica.contexto_prevision

> Condiciones y hechos previstos de organización de esta parte cuando existan, diferenciados de ejecución real. No reserva, asignación o utilización efectiva de recursos por la mera previsión.

#### TramoActaPractica.contexto_realizacion

> Hechos efectivamente conocidos de esta parte con alcance y límites suficientes para interpretarlos. No sustituye participaciones individuales, intervenciones de Instructor, recursos efectivos o evidencias que requieran representación propia.

#### TramoActaPractica.duracion_prevista_horas

> Duración propuesta del tramo en horas, con significado y base de cómputo identificados cuando conste. No tiempo realizado, horas-persona o duración acreditada a un alumno.

#### TramoActaPractica.duracion_realizada_horas

> Duración efectivamente sustentada de esta parte en horas, conforme a fuentes y criterio de cómputo interpretables. No suma automática de intervalos simultáneos, tiempo individual reconocido o remuneración.

#### TramoActaPractica.realizacion_completa

> Indica cuando esté determinado que esta parte se desarrolló completamente conforme al alcance considerado. Ausencia significa no determinado; no expresa superación académica, asistencia de todos los alumnos o realización completa de la ActaPractica por sí sola.

#### TramoActaPractica.fundamento_registro

> Fundamento suficiente de la planificación o hechos registrados de esta parte y de sus límites. No convierte previsión en ejecución ni satisface automáticamente condiciones del conjunto.

#### TramoActaPractica.limites_conservacion

> Alcance y límites conocidos de información e historia conservadas del tramo, incluida su pertenencia, lugar aplicable y condiciones relevantes. Texto, timestamps o referencias actuales no implementan por sí solos recuperación histórica.

#### TramoActaPractica.incidencias

> Incidencias pertinentes de esta parte y sus consecuencias conocidas. No trasladarlas automáticamente a todos los tramos o alumnos ni fabricar una valoración académica.

#### TramoActaPractica.fechas_tramo

> Colección derivada de Fechas cuyo único elemento asociado es este TramoActaPractica. Uso inicial 222923 para inicio/fin previstos y efectivos, con Tipo, fuente, precisión y contexto propios. No hereda las Fechas de la realización, calcula horas individuales o demuestra participación y cumplimiento.

#### TramoActaPractica.enlaces

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

#### TramoActaPractica.observaciones

> Información complementaria pertinente del registro. No sustituye identidad, fuentes, condiciones, localización, hechos o fundamento.

#### TramoActaPractica.activo

> Disponibilidad operativa del registro TramoActaPractica, inicialmente verdadera. No acredita aptitud o disponibilidad para una actividad, ejecución, aplicabilidad temporal o validez académica. Desactivar no borra historia ni cambia otros registros en cascada; tampoco informa deleted_at o finaliza hechos automáticamente.

#### TramoActaPractica.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### TramoActaPractica.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### TramoActaPractica.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 3. Asociaciones

Cada multiplicidad corresponde a la clase junto a su extremo. Los nombres breves se identifican también por sus extremos para distinguir las asociaciones homónimas.

### 3.1. centroParticipante — Centro / ActaCentro

**Propietario:** Organizacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Centro | centro | 1 |
| ActaCentro | participaciones_actas | 0..* |

> Relaciona un Centro con sus participaciones contextuales en Actas. Cada ActaCentro corresponde exactamente a un Centro y un Centro puede conservar cero o múltiples participaciones en distintas Actas.

### 3.2. practicasActa — Acta / ActaPractica

**Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Acta | acta | 1 |
| ActaPractica | realizaciones_practica | 0..* |

> Relaciona cada ActaPractica con el Acta en cuyo contexto se organiza y realiza. Cada ActaPractica pertenece exactamente a un Acta y un Acta puede contener cero o múltiples realizaciones de práctica.

### 3.3. centrosActa — Acta / ActaCentro

**Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Acta | acta | 1 |
| ActaCentro | centros_participantes | 0..* |

> Relaciona un Acta con las participaciones contextuales de Centros. Cada ActaCentro pertenece exactamente a un Acta y un Acta puede disponer de cero o múltiples participaciones de Centro con funciones diferenciadas.
> 
> Restricción funcional exacta:
> Toda Acta debe disponer exactamente de un ActaCentro cuya función sea Centro principal. Esta obligatoriedad es una restricción sobre la clasificación funcional de los ActaCentro del Acta y no modifica las multiplicidades generales Acta 1 — 0..* ActaCentro ni crea una asociación directa Acta — Centro.

### 3.4. lugarPractica — ActaPractica / LugarPractica

**Propietario:** Practicas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| ActaPractica | realizaciones_practica | 0..* |
| LugarPractica | lugar_practica | 0..1 |

> Relaciona una ActaPractica con su LugarPractica específico cuando la realización necesita identificar una localización propia. Cada ActaPractica puede carecer de LugarPractica específico o utilizar exactamente uno, mientras un LugarPractica puede ser utilizado por cero o múltiples ActaPractica. Si no existe lugar específico, la localización funcional se resuelve mediante la referencia organizativa aplicable del Acta.

### 3.5. tramosPractica — ActaPractica / TramoActaPractica

**Propietario:** Practicas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| ActaPractica | acta_practica | 1 |
| TramoActaPractica | tramos | 0..* |

> Relaciona una ActaPractica con sus partes diferenciadas cuando la realización necesita conservar granularidad contextual propia. Cada TramoActaPractica pertenece exactamente a una ActaPractica y una ActaPractica puede no necesitar tramos o disponer de múltiples tramos.

### 3.6. lugarTramo — TramoActaPractica / LugarPractica

**Propietario:** Practicas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| TramoActaPractica | tramos_practica | 0..* |
| LugarPractica | lugar_practica | 0..1 |

> Relaciona un TramoActaPractica con su LugarPractica específico cuando esa parte necesita una localización propia. Cada tramo puede carecer de lugar específico o utilizar exactamente uno, mientras un LugarPractica puede ser utilizado por cero o múltiples tramos. Si el tramo no define lugar propio, se aplica el lugar específico de ActaPractica y, en su ausencia, la referencia organizativa aplicable del Acta.

### 3.7. naturalezaTramo — TramoActaPractica / Tipo

**Propietario:** Practicas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| TramoActaPractica | tramos_por_naturaleza | 0..* |
| Tipo | naturaleza_tramo | 0..1 |

> Clasifica TramoActaPractica por naturaleza_tramo mediante Tipo, con uso inicial 211320 y selección contextual admisible. La ausencia no elige valor por defecto ni representa información negativa. Cada clasificación conserva el significado de este elemento y no se hereda automáticamente del padre; una etiqueta no acredita capacidad, realización, disponibilidad, autorización o validez académica.

### 3.8. modalidadPrevista — TramoActaPractica / Tipo

**Propietario:** Practicas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| TramoActaPractica | tramos_por_modalidad_prevista | 0..* |
| Tipo | modalidad_prevista | 0..1 |

> Clasifica TramoActaPractica por modalidad_prevista mediante Tipo, con uso inicial 211310 y selección contextual admisible. La ausencia no elige valor por defecto ni representa información negativa. Cada clasificación conserva el significado de este elemento y no se hereda automáticamente del padre; una etiqueta no acredita capacidad, realización, disponibilidad, autorización o validez académica.

### 3.9. modalidadEfectiva — TramoActaPractica / Tipo

**Propietario:** Practicas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| TramoActaPractica | tramos_por_modalidad_efectiva | 0..* |
| Tipo | modalidad_efectiva | 0..1 |

> Clasifica TramoActaPractica por modalidad_efectiva mediante Tipo, con uso inicial 211310 y selección contextual admisible. La ausencia no elige valor por defecto ni representa información negativa. Cada clasificación conserva el significado de este elemento y no se hereda automáticamente del padre; una etiqueta no acredita capacidad, realización, disponibilidad, autorización o validez académica.

### 3.10. estado — TramoActaPractica / Tipo

**Propietario:** Practicas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| TramoActaPractica | tramos_por_estado | 0..* |
| Tipo | estado | 0..1 |

> Clasifica TramoActaPractica por estado mediante Tipo, con uso inicial 200005 y selección contextual admisible. La ausencia no elige valor por defecto ni representa información negativa. Cada clasificación conserva el significado de este elemento y no se hereda automáticamente del padre; una etiqueta no acredita capacidad, realización, disponibilidad, autorización o validez académica.

### 3.11. tipoUbicacion — LugarPractica / Tipo

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| LugarPractica | lugares_por_ubicacion | 0..* |
| Tipo | tipo_ubicacion | 0..1 |

> Clasifica LugarPractica por tipo_ubicacion mediante Tipo, con uso inicial 313000 y selección contextual admisible. La ausencia no elige valor por defecto ni representa información negativa. Cada clasificación conserva el significado de este elemento y no se hereda automáticamente del padre; una etiqueta no acredita capacidad, realización, disponibilidad, autorización o validez académica.

### 3.12. infraestructura — LugarPractica / Tipo

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| LugarPractica | lugares_por_infraestructura | 0..* |
| Tipo | infraestructura | 0..1 |

> Clasifica LugarPractica por infraestructura mediante Tipo, con uso inicial 313001 y selección contextual admisible. La ausencia no elige valor por defecto ni representa información negativa. Cada clasificación conserva el significado de este elemento y no se hereda automáticamente del padre; una etiqueta no acredita capacidad, realización, disponibilidad, autorización o validez académica.

### 3.13. serviciosDeclarados — LugarPractica / Tipo

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| LugarPractica | lugares_por_servicio | 0..* |
| Tipo | servicios_declarados | 0..* |

> Clasifica LugarPractica por servicios_declarados mediante Tipo, con uso inicial 313100 y selección contextual admisible. La ausencia no elige valor por defecto ni representa información negativa. Cada clasificación conserva el significado de este elemento y no se hereda automáticamente del padre; una etiqueta no acredita capacidad, realización, disponibilidad, autorización o validez académica. Conserva categorías de servicios declarados, sin generar inventario, reservas o utilización efectiva.

## 4. Contratos y restricciones

### Identidad funcional y necesidad

LugarPractica es una identidad reutilizable específica cuando la referencia ordinaria del Centro no basta para el significado funcional, no una identidad por cada aula, sala, práctica, Acta o alumno. No se exige Acta/ActaPractica/Tramo previos para su registro autónomo CU-065. Centro, LugarExamen, BuqueBase y LugarPractica conservan funciones diferentes aunque coincidan físicamente; no se fusionan o convierten por nombre/dirección iguales. No pertenencia obligatoria a Empresa o Centro, propiedad, coordenadas, postal, aforo o código global universales.

Identidad/equivalencia requieren correspondencia funcional, información y alcance suficientes, no simple coincidencia de etiqueta o ubicación. No duplicar para completar/reactivar/fusionar una identidad existente con datos insuficientes: mantenimiento responsable conserva actuación propia. Código sin UK global impuesta. No subclases por naturaleza del lugar o superclase Recurso.

TramoActaPractica es opcional y pertenece exactamente a una ActaPractica cuando una parte necesita identidad o información propia. No ContenidoPractica, nueva práctica independiente, EventoCalendario o combinación de varias realizaciones. Un contenido de programa no genera un tramo; orden no es precedencia temporal o unicidad. No se exige mínimo universal de tramos, subdivisión de toda realización o tramo por alumno. Su identidad/equivalencia y alcance se concretan antes de operaciones dependientes, sin FK/UK históricas importadas.

### Resolución de localización e historia

La localización aplicable se determina por **LugarPractica específico del tramo → LugarPractica específico de ActaPractica → referencia organizativa del Centro aplicable al Acta mediante ActaCentro**. Es resolución funcional, no herencia UML, copia de FK o nueva asociación directa tramo/realización–Centro. Ausencia de lugar específico no significa ausencia de ubicación. Tampoco convierte en válida una referencia esencial desconocida: debe ser suficiente para la necesidad y las fuentes del caso.

Toda Acta conserva exactamente un ActaCentro principal por su función responsable, sin atributo duplicado o nueva multiplicidad en las asociaciones troncales. Los perfiles de Acta, ActaCentro, Centro y ActaPractica ya cerrados se preservan, con sus descripciones generales. La semántica contextual adicional de esta vista no autoriza sobrescribirlos.

Lugar previsto, compatible, reservado/asignado, comunicado administrativamente y efectivamente utilizado son hechos distintos. Una relación actual a LugarPractica o la cascada aplicada a los datos actuales no conserva por sí sola qué ubicación sustentó una actuación anterior. Deben poder recuperarse los valores/referencias pertinentes y sus cambios sin reescribir el pasado. Cambio del Centro principal, lugar del padre, nombre, Dirección, condiciones o contacto no modifica retroactivamente el lugar efectivo de tramos o realizaciones anteriores. El perfil no declara implementada esa recuperación por un string, timestamps, Enlace o Auditoria; requiere diseño/validación antes de operaciones dependientes.

La realización ordinaria y cada tramo mantienen 0..1 LugarPractica específico. Si se necesita multilugar con partes de identidad real, utilizar varios tramos conforme a fuentes, no N:M ordinaria, duplicados ficticios, varios lugares simultáneos en una propiedad singular o recuperación de ActaLugarPractica. La simultaneidad/orden de partes debe sustentarse por condiciones; no solape permitido/prohibido universal o cronología por orden.

### Características, capacidad y servicios

LugarPractica conserva datos conocidos y sus fuentes, sin alta equivalente a aptitud. capacidad_referencia requiere unidad/contexto/fuente interpretables; decimal conserva magnitud conocida sin imponer personas como unidad universal. Si representa personas/plazas indivisibles, respetar integralidad del caso. Valor conocido no negativo, ausencia no cero; capacidad aproximada/declarada no es ocupación real o admisible para toda actividad. No cálculo de aforo o seguridad normativa por categoría.

Ubicación e infraestructura son clasificaciones descriptivas distintas y pueden solaparse físicamente; seleccionar la opción pertinente en cada papel opcional sin afirmar que una sola hoja agota toda naturaleza del lugar. Servicios son categorías declaradas en conjunto, no inventario físico, reserva, estado, cantidad, autorización o uso efectivo. contexto_servicios y condiciones_utilizacion no implementan la evidencia verificable que un uso concreto pueda requerir. Registrar no valida disponibilidad/adecuación: RF-CEN-005/RN-CEN-005, CU-011 y procesos responsables consideran actividad, periodo, condiciones, instalaciones y facultades reales cuando procedan.

### Fechas, duraciones y hechos del tramo

LugarPractica.fechas_condiciones conserva temporalidad de condiciones generales conocidas cuando la necesiten, no programación de toda actividad o reserva de instalaciones. Cada Fecha debe identificar significado y contexto suficientes para interpretar a qué condición se refiere. Su fin desconocido no se convierte en vigencia indefinida ni se usa el periodo general como disponibilidad para una práctica. No importar Fechas del Centro o de usos anteriores.

TramoActaPractica.fechas_tramo distingue inicio/fin previstos y efectivos, con fuente/naturaleza/precisión/contexto propios. No Fecha obligatoria de cada opción, unicidad por Tipo o emparejamiento de episodios diferentes. Comparar límites sólo si son compatibles; no inventar horas a partir de un día/mes o duración por simple diferencia de extremos sin criterio suficiente. EventoCalendario puede planificar un tramo, no sustituir el hecho funcional o generar ejecución automática.

Duración prevista y realizada de una parte no son horas-persona recibidas, reconocidas o remuneradas. No sumar automáticamente todos los tramos al padre, contar dos veces intervalos simultáneos o copiar duración del padre a cada parte. Si se necesitan totales, concretar cobertura, exhaustividad/no duplicidad, reglas y fuentes antes de calcular. Más tiempo real que previsto no se trunca o declara inválido por una regla inexistente. Valores sustentados no negativos; desconocido no cero.

realizacion_completa corresponde al alcance de la parte, no demuestra realización completa del conjunto o superación de alumnos. Naturaleza, modalidad prevista/efectiva y estado son dimensiones descriptivas, no permisos o capacidades. No heredar clasificaciones del padre automáticamente; estado realizado/revisado no satisface una condición académica por sí solo.

### Contactos, actores y recursos de las partes

Direccion/Email/Telefono múltiples y opcionales de LugarPractica se obtienen por su único elemento asociado conforme a DC-025/RN-CON-003 y CU-065. No herencia Contacto, instancia compartida con Centro o correo de autenticación por analogía. Contacto conservado no acredita verificación, consentimiento o comunicación efectiva. Tramo no recibe contactos del lugar o participantes como si fueran propios.

DOM-003 §8.7 permite que una parte necesite Instructor, recursos, participantes o evidencias diferenciadas. **Este perfil delimita atributos, temporalidad y localización**, sin declarar construidos vínculos de esos sujetos al tramo: no se asignan ni prueban participación por contexto_realizacion. Cuando una operación necesite atribución específica, deben concretarse relaciones y hechos responsables antes de registrar o usar esa evidencia. No duplicar automáticamente participaciones de Acta/ActaPractica, inventar una relación universal de recurso o computar horas de Alumno/Instructor desde la mera existencia del tramo. La omisión es explícita y condiciona las operaciones que dependan de esa capacidad.

### Conservación y operaciones pendientes

Activo es disponibilidad operativa del registro, distinto de aptitud, realización, periodo o validez. Desactivar no elimina historia, desactiva el padre/recurso o borra participaciones/resultados en cascada; no informa deleted_at. Deben recuperarse condiciones, pertenencia y ubicación aplicables al hecho histórico, independientemente de Auditoria y de la ficha actual. limites_conservacion o incidencias no satisfacen una obligación esencial de conservación por anotarla.

No se incorporan operaciones UML, CRUD, permisos, datos, código o mapeo de persistencia. Antes de operaciones dependientes: identidad/equivalencia, necesidad de localización/desglose, selección contextual, validadores de precisión/intervalos/cómputo, atribuciones específicas necesarias, integridad de referencias y recuperación histórica suficiente. El perfil no da por implementadas reserva, comunicación administrativa, validación de uso o automatización académica. Las reservas no son soluciones definitivas ni autorizan actuaciones con información esencial insuficiente.

## 5. Catálogos del perfil

La selección de Tipo depende del uso y de Configuracion efectiva, diferenciada de los permisos. Los códigos siguientes documentan opciones iniciales; no acreditan su carga en la base de datos.

| Código de Tipo de Fecha | Significado |
|---|---|
| 2229220001 | Inicio de aplicabilidad de condiciones del lugar |
| 2229220002 | Fin de aplicabilidad de condiciones del lugar |

| Código de Tipo | Significado inicial |
|---|---|
| 1400000001 | Principal |
| 1400000002 | Fiscal |
| 1400000003 | Comercial |
| 1400000004 | Envío |
| 1400000005 | Residencia |
| 1400000006 | Centro de formación |
| 1400000007 | Puerto de amarre |

| Código de Tipo | Significado inicial |
|---|---|
| 1300000001 | Principal |
| 1300000002 | Personal |
| 1300000003 | Profesional |
| 1300000004 | Académico |
| 1300000005 | Notificaciones |
| 1300000006 | Facturación |

| Código de Tipo | Significado inicial |
|---|---|
| 1301000001 | Principal |
| 1301000002 | Móvil |
| 1301000003 | Fijo |
| 1301000004 | Oficina |
| 1301000005 | Emergencia |
| 1301000006 | Fax |

| Código de Tipo de Fecha | Significado |
|---|---|
| 2229230001 | Inicio previsto del tramo |
| 2229230002 | Fin previsto del tramo |
| 2229230003 | Inicio efectivo del tramo |
| 2229230004 | Fin efectivo del tramo |

| Código de Tipo | Significado inicial |
|---|---|
| 3130000001 | puerto |
| 3130000002 | darsena |
| 3130000003 | playa |
| 3130000004 | mar_abierto |
| 3130000005 | ria |
| 3130000006 | embalse |
| 3130000007 | canal |
| 3130000008 | ubicacion_terrestre |

| Código de Tipo | Significado inicial |
|---|---|
| 3130010001 | puerto_deportivo |
| 3130010002 | club_nautico |
| 3130010003 | rampa |
| 3130010004 | playa_varada |
| 3130010005 | fondeadero |

| Código de Tipo | Significado inicial |
|---|---|
| 3131000001 | amarre |
| 3131000002 | agua |
| 3131000003 | electricidad |
| 3131000004 | combustible |
| 3131000005 | grua |
| 3131000006 | varadero |

| Código de Tipo | Significado inicial |
|---|---|
| 2113200001 | sesion |
| 2113200002 | singladura |
| 2113200003 | guardia |
| 2113200004 | componente_teorico |
| 2113200005 | componente_practico |
| 2113200006 | simulacion |
| 2113200007 | otro_componente |

| Código de Tipo | Significado inicial |
|---|---|
| 2113100001 | presencial |
| 2113100002 | semipresencial |
| 2113100003 | intensiva |
| 2113100004 | ordinaria |
| 2113100005 | complementaria |
| 2113100006 | recuperacion |

| Código de Tipo | Significado inicial |
|---|---|
| 2000050001 | planificada |
| 2000050002 | realizada |
| 2000050003 | pendiente |
| 2000050004 | anulada |
| 2000050005 | revisada |

## 6. Correspondencia y verificación

Contraste documental con `cursos.xmi` del 19 de noviembre de 2026: las descripciones de 2 clases, 49 atributos y 13 asociaciones coinciden con las fuentes vigentes. Tipos, multiplicidades y propiedades de las tablas se obtienen de esa exportación. No se ha modificado el modelo por esta transferencia.

Los JPG conservan comprobación visual independiente. El cierre documental no acredita un ERD validado, tablas creadas, controles ejecutados, permisos probados ni persistencia histórica implementada. La clasificación tipoFecha de DC-018 está comprobada en cursos(1).xmi, con propietario Tiempo conforme a la decisión vigente.
