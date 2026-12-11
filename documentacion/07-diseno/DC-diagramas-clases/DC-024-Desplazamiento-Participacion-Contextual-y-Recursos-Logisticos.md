# DC-024 — Desplazamiento, participación contextual y recursos logísticos

**Descripción:** Define el perfil completo del traslado y su participación personal contextual, con recursos previstos/efectivos diferenciados, localizaciones y Fechas transversales y conservación de su significado histórico.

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
| Identificador | DC-024 |
| Versión | 1.9 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-19 |

## 1. Alcance y referencias

2 clases propias (Desplazamiento, DesplazamientoPersona), 44 atributos y 12 asociaciones del alcance documental. Las clases referenciadas conservan sus perfiles responsables. La definición de este diseño no acredita su implementación.

DC-001 define Persona; DC-011 Buque; DC-023 Remolque/Vehiculo y compatibilidad; DC-018 y DC-025 los mecanismos transversales. DC-027 contiene los hechos económicos.

## 2. Clases y atributos

### 2.1. Desplazamiento

**Paquete propietario:** RecursosLogistica.

> Representa un traslado concreto previsto o realizado como hecho operativo con identidad propia. Conserva contexto y condiciones, localizaciones funcionales y Fechas mediante mecanismos transversales, participaciones personales y recursos previstos o efectivamente utilizados o transportados. Previsión y realización permanecen diferenciadas y sus hechos anteriores deben ser recuperables. No constituye un Recurso o EventoCalendario; un eventual regreso es otro traslado cuando deba conservarse. No se deducen compatibilidad, disponibilidad, asignación o realización por existir el registro.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| descripcion | string | 0..1 | — | — |
| contexto_traslado | string | 1 | — | — |
| motivo | string | 0..1 | — | — |
| referencia_causante | string | 0..1 | — | — |
| contexto_planificacion | string | 0..1 | — | — |
| contexto_realizacion | string | 0..1 | — | — |
| realizacion_completa | boolean | 0..1 | — | — |
| fundamento_realizacion | string | 0..1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| contexto_recursos | string | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_traslado | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| direcciones | Direccion | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### Desplazamiento.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### Desplazamiento.codigo

> Referencia funcional del traslado cuando exista, interpretable en su ámbito. No código único global, identidad de actividad causante o identificador de retorno.

#### Desplazamiento.nombre

> Denominación legible y no vacía del traslado. No clave única ni prueba de realización.

#### Desplazamiento.descripcion

> Descripción complementaria del alcance del traslado, sin copiar datos físicos de origen/destino o medios personales de contacto.

#### Desplazamiento.contexto_traslado

> Contexto suficiente para identificar el traslado funcionalmente relevante como hecho propio entre localizaciones, con alcance y diferenciación respecto de otros trayectos. Un eventual regreso conserva identidad propia.

#### Desplazamiento.motivo

> Motivo conocido por el que se necesita el traslado. No crea automáticamente un Acta, actividad, asignación o planificación.

#### Desplazamiento.referencia_causante

> Referencia verificable a la actividad o hecho que motiva el traslado, cuando exista, con naturaleza y ámbito interpretables. No clave foránea encubierta, copia de la actividad ni vínculo estructural a cualquier clase por texto.

#### Desplazamiento.contexto_planificacion

> Circunstancias e hipótesis de la previsión que deban conservarse, diferenciadas de los hechos efectivos. No sustituye recursos previstos, Direcciones o Fechas propias.

#### Desplazamiento.contexto_realizacion

> Circunstancias conocidas de lo ocurrido, su alcance y fuentes. No demuestra realización completa por existir texto o sustituye los elementos efectivamente participantes.

#### Desplazamiento.realizacion_completa

> Conocimiento explícito de si el traslado se realizó por completo en su alcance. Vacío expresa falta de determinación; false no demuestra inexistencia de ejecución parcial y true requiere fundamento suficiente.

#### Desplazamiento.fundamento_realizacion

> Fundamento verificable de hechos efectivos, realización parcial/completa o imposibilidad conocida. No conclusión favorable inferida de Estado, Fecha, asignación o ausencia de incidencias.

#### Desplazamiento.referencia_condiciones

> Referencia recuperable a las condiciones conocidas aplicables al traslado, con alcance, procedencia y consecuencias interpretables. No validación, reserva, autorización o disponibilidad acreditada por texto.

#### Desplazamiento.referencia_fuente

> Procedencia identificable y recuperable de la información del traslado y sus antecedentes; permite distinguir declaraciones, previsiones y hechos conocidos. No oficialidad por registrar una fuente.

#### Desplazamiento.contexto_recursos

> Contexto conocido de la composición prevista y efectiva y de las condiciones de sus recursos. No reemplaza las seis asociaciones, identifica parejas por una lista ambigua o implementa combinaciones múltiples mediante texto.

#### Desplazamiento.fundamento_registro

> Fundamento suficiente para conservar un traslado con identidad propia o reconocer su equivalencia, sin deducirlo de una reserva o cualquier movimiento físico.

#### Desplazamiento.limites_conservacion

> Alcance y límites conocidos de información e histórico conservados. No implementa versiones ni autoriza a usar información incompleta para reconstruir un traslado anterior.

#### Desplazamiento.incidencias

> Incidencias conocidas propias del traslado y consecuencias interpretables. Ausencia no acredita validez, disponibilidad o realización sin problemas.

#### Desplazamiento.fechas_traslado

> Fechas funcionales propias del traslado, diferenciando salida/llegada previstas y efectivas. Uso 222927, padre 220: 2229270001 Salida prevista; 2229270002 Llegada prevista; 2229270003 Salida efectiva; 2229270004 Llegada efectiva. Cada Fecha tiene un único elemento asociado, Tipo, naturaleza, precisión, fuente y contexto. No timestamps, EventoCalendario o periodo de mantenimiento del recurso.

#### Desplazamiento.direcciones

> Localizaciones funcionales propias del traslado mediante Direccion, con un único elemento asociado y exactamente un Tipo funcional principal por instancia. Uso 140200, padre 100: 1402000001 origen_previsto; 1402000002 destino_previsto; 1402000003 origen_efectivo; 1402000004 destino_efectivo. Varias del mismo Tipo son posibles si el contexto las distingue; no origen/destino inequívoco por tomar la primera ni duplicación en atributos físicos.

#### Desplazamiento.enlaces

> Referencias documentales y evidencias propias del traslado mediante el mecanismo transversal de Enlace. No acredita autenticidad, condiciones satisfechas, ejecución o histórico suficiente por conservar una URL.

#### Desplazamiento.observaciones

> Información complementaria pertinente al hecho o participación. No sustituye sujetos, recursos, localizaciones, Fechas, condiciones o evidencias esenciales.

#### Desplazamiento.activo

> Disponibilidad operativa del registro en los usos admitidos. Desactivar no cancela el traslado, borra historia, acredita finalización o modifica participaciones y recursos.

#### Desplazamiento.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### Desplazamiento.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### Desplazamiento.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.2. DesplazamientoPersona

**Paquete propietario:** RecursosLogistica.

> Representa la participación contextual de exactamente una Persona en exactamente un Desplazamiento, con función prevista y efectiva diferenciables mediante Tipo, condiciones, alcance, Fechas y conocimiento de previsión o intervención efectiva. Pueden coexistir varias participaciones de una misma pareja Persona–Desplazamiento cuando representen funciones, periodos o circunstancias diferenciables. No crea identidad personal, Rol de seguridad o vínculo laboral; los medios personales de contacto pertenecen a Persona y la intervención efectiva no borra la previsión.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| contexto_participacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| responsabilidad | string | 0..1 | — | — |
| prevista | boolean | 0..1 | — | — |
| efectiva | boolean | 0..1 | — | — |
| contexto_prevision | string | 0..1 | — | — |
| contexto_realizacion | string | 0..1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_participacion | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### DesplazamientoPersona.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### DesplazamientoPersona.contexto_participacion

> Contexto suficiente para distinguir la participación de esta Persona en este Desplazamiento, incluida función, periodo o circunstancia propia cuando corresponda. La pareja Persona–Desplazamiento no es identidad única por sí sola.

#### DesplazamientoPersona.referencia_condiciones

> Referencia recuperable a condiciones conocidas de esta participación, con alcance y procedencia interpretables. Clasificar como conductor no acredita autorización, capacitación o vigencia.

#### DesplazamientoPersona.referencia_fuente

> Procedencia identificable y recuperable de la previsión y hechos conocidos de esta participación, diferenciada de la ficha actual mutable de Persona.

#### DesplazamientoPersona.responsabilidad

> Alcance conocido de responsabilidades personales en este traslado. No Rol de seguridad, especialización personal ni responsabilidad general en una Empresa.

#### DesplazamientoPersona.prevista

> Indica si esta participación se incluyó en la previsión que se conserva. Vacío mantiene desconocimiento; false requiere fundamento y no equivale a retirada. La participación efectiva no cambia automáticamente este valor.

#### DesplazamientoPersona.efectiva

> Indica si se conoce participación efectiva en el traslado dentro del alcance conservado. Vacío expresa indeterminación; previsión, confirmación o función asignada no permiten inferir true.

#### DesplazamientoPersona.contexto_prevision

> Condiciones y circunstancias previstas de la participación que conservan significado propio. No se sobrescriben al conocer participación o función efectivas.

#### DesplazamientoPersona.contexto_realizacion

> Alcance conocido de la participación efectiva y de sus diferencias con la previsión. No cambia por sí solo funciones, Fechas o identidad de la Persona.

#### DesplazamientoPersona.fundamento_registro

> Fundamento suficiente para conservar esta participación diferenciada y sus datos previstos/efectivos. Una sustitución de Persona requiere otra participación conservando el antecedente.

#### DesplazamientoPersona.limites_conservacion

> Alcance y límites conocidos del histórico de la participación. Timestamps, Estado, texto y Auditoria no sustituyen conservación recuperable de sus hechos anteriores.

#### DesplazamientoPersona.incidencias

> Incidencias conocidas propias de esta participación y consecuencias interpretables, diferenciadas de incidencias generales del traslado o identidad personal.

#### DesplazamientoPersona.fechas_participacion

> Fechas propias del periodo previsto y efectivo de esta participación. Uso 222928, padre 220: 2229280001 Inicio previsto de participación; 2229280002 Fin previsto de participación; 2229280003 Inicio efectivo de participación; 2229280004 Fin efectivo de participación. No heredan automáticamente salida/llegada del traslado ni temporalidad laboral de una persona de contacto.

#### DesplazamientoPersona.enlaces

> Referencias documentales y evidencias propias de la participación, con el único elemento asociado pertinente por Enlace. No copia universal de documentos personales ni prueba de habilitación por la mera existencia de enlace.

#### DesplazamientoPersona.observaciones

> Información complementaria pertinente al hecho o participación. No sustituye sujetos, recursos, localizaciones, Fechas, condiciones o evidencias esenciales.

#### DesplazamientoPersona.activo

> Disponibilidad operativa del registro en los usos admitidos. Desactivar no cancela el traslado, borra historia, acredita finalización o modifica participaciones y recursos.

#### DesplazamientoPersona.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### DesplazamientoPersona.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### DesplazamientoPersona.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 3. Asociaciones

Cada multiplicidad corresponde a la clase junto a su extremo. Los nombres breves se identifican también por sus extremos para distinguir las asociaciones homónimas.

### 3.1. personaDesplazada — Persona / DesplazamientoPersona

**Propietario:** Personas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Persona | persona | 1 |
| DesplazamientoPersona | participaciones_desplazamiento | 0..* |

> Relaciona cada participación contextual con exactamente una Persona. Una Persona puede conservar cero o múltiples participaciones en Desplazamientos y pueden coexistir varias participaciones para la misma Persona y el mismo Desplazamiento cuando representen funciones, periodos o circunstancias diferenciables.

### 3.2. participantesDesplazamiento — Desplazamiento / DesplazamientoPersona

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Desplazamiento | desplazamiento | 1 |
| DesplazamientoPersona | participaciones_personales | 0..* |

> Relaciona un Desplazamiento con sus participaciones personales contextualizadas. Cada DesplazamientoPersona pertenece exactamente a un Desplazamiento y un Desplazamiento puede disponer de cero o múltiples participaciones. La asociación no determina por sí sola la función desempeñada, que pertenece al contexto de DesplazamientoPersona.

### 3.3. previsto — Desplazamiento / Vehiculo

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Desplazamiento | desplazamientos_con_prevision | 0..* |
| Vehiculo | vehiculos_previstos | 0..* |

> Relaciona Desplazamientos con los Vehiculos previstos para el traslado. Un Desplazamiento puede prever cero o múltiples Vehiculos y un Vehiculo puede haber sido previsto en cero o múltiples Desplazamientos. La relación conserva la planificación y no demuestra utilización efectiva.

### 3.4. utilizado — Desplazamiento / Vehiculo

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Desplazamiento | desplazamientos_con_uso | 0..* |
| Vehiculo | vehiculos_utilizados | 0..* |

> Relaciona Desplazamientos con los Vehiculos efectivamente utilizados. Un Desplazamiento puede utilizar cero o múltiples Vehiculos y un Vehiculo puede haber sido utilizado en cero o múltiples Desplazamientos. La relación conserva el hecho histórico efectivo y no elimina ni reinterpreta automáticamente la previsión anterior.

### 3.5. previsto — Desplazamiento / Remolque

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Desplazamiento | desplazamientos_con_prevision | 0..* |
| Remolque | remolques_previstos | 0..* |

> Relaciona Desplazamientos con los Remolques previstos para el traslado. Un Desplazamiento puede prever cero o múltiples Remolques y un Remolque puede haber sido previsto en cero o múltiples Desplazamientos. La relación conserva la planificación y no demuestra utilización efectiva.

### 3.6. utilizado — Desplazamiento / Remolque

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Desplazamiento | desplazamientos_con_uso | 0..* |
| Remolque | remolques_utilizados | 0..* |

> Relaciona Desplazamientos con los Remolques efectivamente utilizados. Un Desplazamiento puede utilizar cero o múltiples Remolques y un Remolque puede haber sido utilizado en cero o múltiples Desplazamientos. La relación conserva el hecho histórico efectivo y no obliga a que intervengan simultáneamente Vehiculo y Buque.

### 3.7. previsto — Desplazamiento / Buque

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Desplazamiento | desplazamientos_con_prevision | 0..* |
| Buque | buques_previstos | 0..* |

> Relaciona Desplazamientos con los Buques previstos para ser trasladados. Un Desplazamiento puede prever cero o múltiples Buques y un Buque puede haber sido previsto en cero o múltiples Desplazamientos. La relación conserva la previsión y no demuestra que el transporte se produjera.

### 3.8. transportado — Desplazamiento / Buque

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Desplazamiento | desplazamientos_con_transporte | 0..* |
| Buque | buques_transportados | 0..* |

> Relaciona Desplazamientos con los Buques efectivamente transportados. Un Desplazamiento puede transportar cero o múltiples Buques y un Buque puede haber sido transportado en cero o múltiples Desplazamientos. La relación conserva el hecho histórico del transporte y no equivale a la utilización náutica posterior del Buque.

### 3.9. estado — Desplazamiento / Tipo

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Desplazamiento | desplazamientos_por_estado | 0..* |
| Tipo | estado | 0..1 |

> Clasifica estado de Desplazamiento mediante un Tipo opcional, uso 200022, padre 200. Opciones iniciales: 2000220001 en_preparacion; 2000220002 previsto; 2000220003 en_curso; 2000220004 realizado_parcial; 2000220005 realizado_completo; 2000220006 cancelado; 2000220007 no_realizado. El agrupador no es valor final o Initial value. No asignación por defecto, unicidad universal, autorización o hecho efectivo inferido de la etiqueta. Estado actual y antecedentes requieren hechos sustentados e histórico propio; cancelar, retirar o finalizar no borra previsiones ni demuestra finalización de otros elementos.

### 3.10. estadoParticipacion — DesplazamientoPersona / Tipo

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| DesplazamientoPersona | participaciones_por_estado | 0..* |
| Tipo | estado_participacion | 0..1 |

> Clasifica estado_participacion de DesplazamientoPersona mediante un Tipo opcional, uso 200023, padre 200. Opciones iniciales: 2000230001 pendiente; 2000230002 en_curso; 2000230003 finalizada; 2000230004 retirada. El agrupador no es valor final o Initial value. No asignación por defecto, unicidad universal, autorización o hecho efectivo inferido de la etiqueta. Estado actual y antecedentes requieren hechos sustentados e histórico propio; cancelar, retirar o finalizar no borra previsiones ni demuestra finalización de otros elementos.

### 3.11. funcionPrevista — DesplazamientoPersona / Tipo

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| DesplazamientoPersona | participaciones_por_funcion_prevista | 0..* |
| Tipo | funcion_prevista | 0..1 |

> Clasifica funcion_prevista de DesplazamientoPersona mediante un Tipo opcional, uso 220100, padre 220. Opciones iniciales: 2201000001 conductor; 2201000002 responsable_transporte; 2201000003 instructor_desplazado; 2201000004 acompanante; 2201000005 apoyo. El agrupador no es valor final o Initial value. No asignación por defecto, unicidad universal, autorización o hecho efectivo inferido de la etiqueta. Función prevista y efectiva son distintas; no copiar una a otra automáticamente ni convertirlas en Rol de seguridad. Varias funciones independientes se conservan mediante participaciones contextualizadas, no imponiendo unicidad a Persona–Desplazamiento.

### 3.12. funcionEfectiva — DesplazamientoPersona / Tipo

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| DesplazamientoPersona | participaciones_por_funcion_efectiva | 0..* |
| Tipo | funcion_efectiva | 0..1 |

> Clasifica funcion_efectiva de DesplazamientoPersona mediante un Tipo opcional, uso 220100, padre 220. Opciones iniciales: 2201000001 conductor; 2201000002 responsable_transporte; 2201000003 instructor_desplazado; 2201000004 acompanante; 2201000005 apoyo. El agrupador no es valor final o Initial value. No asignación por defecto, unicidad universal, autorización o hecho efectivo inferido de la etiqueta. Función prevista y efectiva son distintas; no copiar una a otra automáticamente ni convertirlas en Rol de seguridad. Varias funciones independientes se conservan mediante participaciones contextualizadas, no imponiendo unicidad a Persona–Desplazamiento.

## 4. Contratos y restricciones

### Identidad, causante y resultado conocido

Desplazamiento es un hecho operativo, no la ficha de un Recurso o un EventoCalendario. Un trayecto funcionalmente relevante conserva identidad propia; un eventual regreso puede no existir o usar otros participantes y recursos. No copia obligatoria de ida/vuelta. Un movimiento incidental no exige crear un registro. La Configuracion efectiva puede habilitar la gestión conforme a PRC-012; deshabilitarla no demuestra que no hubo movimiento ni elimina antecedentes.

Referencia del causante y motivo aportan contexto sin convertir una cadena en integridad relacional universal. **Las relaciones concretas con Acta/ActaPractica u otro causante no se construyen en este perfil**; antes de operaciones que dependan de esa conexión deberá cerrarse su representación y control de referencias, sin afirmar una actividad vinculada sólo por texto. La economía conserva ApunteCausante en su vista responsable.

realizacion_completa vacío expresa conocimiento insuficiente; false permite ejecución parcial o ausencia conocida según hechos; true exige fundamento. Estados y esa afirmación deben ser coherentes con los hechos conservados. Estado en_curso requiere inicio sustentado; realizado_completo requiere realización suficiente; no_realizado exige conocimiento y no simple falta de evidencia. Cancelar después de una ejecución parcial conserva esa ejecución: no transforma automáticamente realizacion_completa o efectiva en false. Un Estado no ejecuta una transición, disponibilidad, comunicación, reserva o autorización.

### Participaciones previstas y efectivas

Cada DesplazamientoPersona pertenece a un Desplazamiento y una Persona, con contexto propio. **No unicidad de la pareja Persona–Desplazamiento**, tampoco unicidad por función sin estudiar periodos/circunstancias. Funciones independientes pueden necesitar participaciones distintas.

prevista y efectiva son conocimientos independientes y opcionales. true/true permite coincidencia de previsión y realización; true/false, previsión no realizada con fundamento; false/true, incorporación no prevista conocida. Un vacío mantiene desconocimiento. No rellenarlos desde Estado o desde la mera existencia del vínculo. Cada función prevista/efectiva dispone de su Tipo opcional; no copia automática ni exigencia universal de ambas. Si una operación exige conocer la función, deberá resolverla antes de usar esa participación.

Una Persona sustituta requiere su propia participación; no cambiar Persona en el antecedente para aparentar que siempre fue la misma. La retirada o desactivación conserva los hechos previos. Los cambios posteriores de función, periodo o condiciones requieren antecedentes suficientes y recuperables; campos actuales más Auditoria no implementan ese histórico. Ser conductor no acredita permiso, capacitación, vigencia o compatibilidad; ser Instructor no implica conducción. Ninguna función otorga Rol/Permiso de seguridad.

Las Fechas de participación son hechos propios del periodo logístico: **no temporalidad obligatoria del puesto de una persona de contacto**. No se introduce PersonaContacto aquí, porque ya existe una participación concreta y justificada en el traslado, con responsabilidad distinta de un contacto organizativo.

### Localizaciones y medios personales

Desplazamiento admite Direccion 0..* y no incorpora ubicacion_referencia, origen/destino escalar, correo o teléfono de contacto. Cada Direccion tiene exactamente un Tipo funcional principal; el uso nuevo **140200**, padre **100**, distingue origen/destino previstos/efectivos dentro de ese mismo clasificador. **No segunda asociación funcional de Direccion con Tipo.** Los tipos generales 140000 se conservan para sus demás usos y no se elige una etiqueta inadecuada por evitar esta ampliación.

Direccion.referencia_localizacion permite ubicaciones no postales; campos de dirección mantienen la representación de DC-025. Varias Direcciones del mismo Tipo pueden coexistir, con contexto suficiente para distinguir versión, alternativa o localización aplicable. Esto no construye una ruta ordenada: no tomar la primera como origen, imponer UK propietario/Tipo o añadir orden/tramos por analogía. Cuando se necesite una localización inequívoca, deberá resolverse aplicabilidad contextual antes de operar. Si varias alternativas no pueden distinguirse con el mecanismo vigente, preparar el detalle necesario antes de dicho uso.

Previsión y localización efectiva no se fusionan por coincidir sus valores. Cada instancia tiene un único elemento asociado; no reasignar al traslado la Direccion personal o del recurso compartida con otro propietario. El hecho propio del traslado debe ser interpretable y conservar procedencia cuando se obtiene de otro dato. No se exige duplicar todos los contactos de Persona, Centro o recurso.

Los medios para contactar con participantes pertenecen a **Persona**, con pluralidad y clasificación conforme al criterio actualizado. No Email/Telefono ni cadenas de contacto en DesplazamientoPersona. Si una operación de comunicación requiere seleccionar medios, deberá resolver su mecanismo y destino conforme a sus fuentes antes de ejecutar, preservando el destino histórico utilizado.

### Fechas y temporalidad

fechas_traslado y fechas_participacion responden a necesidades expresas de DOM-003 §9.10 y PRC-012, no a analogía. Ambos usos tienen padre 220 y cuatro hojas junto a su ficha. No una Fecha obligatoria por hoja, unicidad por Tipo, fecha actual por defecto, inicio/fin obligatorio si no se conoce o fecha de regreso fabricada. No derivar participación desde salida/llegada ni reemplazar Fechas con created_at/updated_at.

Cada Fecha necesita elemento asociado único, Tipo, naturaleza, precisión y fuente/contexto suficientes para distinguir episodio y aplicabilidad. Sólo comparar extremos del mismo periodo con precisión compatible; no inventar hora o duración para fechas parciales. Un final ausente no significa periodo indefinido. Fechas efectivas no demuestran finalización completa, condiciones satisfechas o efecto académico. Calendarizar y reprogramar corresponden a DC-019/PRC-010; no se obliga a crear EventoCalendario al crear el traslado.

### Recursos, combinación y disponibilidad

Se conservan seis asociaciones N:M: Vehiculo previsto/utilizado, Remolque previsto/utilizado y Buque previsto/transportado. No obligatoriedad simultánea de los tres, ni deducir uso desde asignación o compatibilidad. Un recurso efectivo no elimina el previsto. Buque transportado no equivale a utilización náutica posterior. Perfil, documentación, Fechas técnicas y condiciones de recursos compartidos no se modifican desde esta vista.

**Las seis listas no identifican por sí solas la correspondencia de varias combinaciones simultáneas.** contexto_recursos aporta interpretación, pero no implementa una tupla, una asignación de conductor a Vehiculo o la relación de carga cuando varias opciones admitan lecturas distintas. Antes de una operación que exija esa precisión, resolver una representación recuperable y no ambigua; si una participación de recurso necesita información propia, revisar el concepto contextual conforme a DOM-003 §9.10.3. No crear por prevención DesplazamientoRecurso/Vehiculo/Remolque/Buque ni calcular combinaciones a partir del producto de listas.

Compatibilidad potencial, adecuación, disponibilidad del periodo completo, asignación, previsión y utilización son hechos distintos. Parámetros suficientes, condiciones y autorizaciones se verifican por sus fuentes, no por un Estado, enlace, Fecha o booleano disponible. Una misma identidad puede aparecer en previsión y ejecución; no asignación o disponibilidad universal por la existencia de asociaciones.

### Conservación y condiciones antes de operaciones dependientes

Los cambios actuales de Persona, recurso, Direccion o catálogo no reinterpretan automáticamente el traslado anterior. Deben ser recuperables participantes, funciones, localizaciones y recursos pertinentes, previsión y hechos efectivos, fuentes y condiciones conocidas. El patrón de atributos actual no especifica almacenamiento de versiones por sí solo. **Antes de escrituras que modifiquen hechos significativos hay que cerrar el mecanismo suficiente de conservación e integridad**, incluidos cambios de previsión y participación, sin delegarlo exclusivamente a Auditoria, timestamps, Enlace o activo.

No operaciones UML, CRUD, código, datos o validadores ejecutados por documentar el perfil. Antes de usos dependientes: identidad/equivalencia, referencias de causante, función/localización temporalmente aplicables, información y parámetros suficientes, selección de Tipo/Fecha, compatibilidad y disponibilidad cuando procedan, permisos/Configuracion y conservación histórica. No se permite continuar una operación con información esencial indeterminada amparándose en estos límites. Desactivar no cancela hechos, borra documentos o libera automáticamente recursos.

### Gasto voluntario de combustible

El Gestor puede registrar voluntariamente un gasto de combustible cuando proceda y la funcionalidad esté habilitada en Configuracion. No se controlan consumo, litros, repostajes, depósitos o rendimiento, ni se calculan importes a partir de magnitudes físicas. No se exige gasto ni vehículo consumidor en cada traslado.

Se reutilizan los hechos económicos y su trazabilidad: cuando se registra mediante ApunteContable, ApunteCausante identifica Desplazamiento y otros contextos pertinentes sin duplicar el gasto por cada relación. El concepto económico Combustible pertenece a DOM-004. Importe, moneda, fecha y condiciones se determinan por el procedimiento económico aplicable.

Gasto y Pago son hechos distintos. CU-025 registra el Pago real; CU-026 la obligación fundada; CU-102 el movimiento interno inicial sin fabricar Pago u obligación. No se crea un Pago automáticamente por registrar el gasto ni se omiten las consecuencias exigidas por su circuito.

## 5. Catálogos del perfil

La selección de Tipo depende del uso y de Configuracion efectiva, diferenciada de los permisos. Los códigos siguientes documentan opciones iniciales; no acreditan su carga en la base de datos.

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 2229270001 | Salida prevista | Momento previsto de salida. |
| 2229270002 | Llegada prevista | Momento previsto de llegada. |
| 2229270003 | Salida efectiva | Hecho temporal de salida conocido. |
| 2229270004 | Llegada efectiva | Hecho temporal de llegada conocido. |

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 1402000001 | origen_previsto | Localización funcional prevista de salida. |
| 1402000002 | destino_previsto | Localización funcional prevista de llegada. |
| 1402000003 | origen_efectivo | Localización funcional de salida efectiva conocida. |
| 1402000004 | destino_efectivo | Localización funcional de llegada efectiva conocida. |

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 2229280001 | Inicio previsto de participación | Inicio del periodo propio previsto. |
| 2229280002 | Fin previsto de participación | Fin del periodo propio previsto. |
| 2229280003 | Inicio efectivo de participación | Inicio de intervención conocido. |
| 2229280004 | Fin efectivo de participación | Fin de intervención conocido. |

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 2000220001 | en_preparacion | Preparación del traslado, sin validación o asignación implícita. |
| 2000220002 | previsto | Previsión conservada, sin realización demostrada. |
| 2000220003 | en_curso | Inicio efectivo sustentado, sin finalización inferida. |
| 2000220004 | realizado_parcial | Realización parcial conocida y sustentada. |
| 2000220005 | realizado_completo | Realización completa sustentada en su alcance. |
| 2000220006 | cancelado | Cancelación conservada sin borrar hechos efectivos anteriores. |
| 2000220007 | no_realizado | No realización conocida con fundamento; no simple ausencia de evidencia. |

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 2000230001 | pendiente | Tratamiento de la participación pendiente, sin ausencia efectiva inferida. |
| 2000230002 | en_curso | Participación iniciada con hechos suficientes. |
| 2000230003 | finalizada | Participación concluida en su alcance; no finalización del traslado. |
| 2000230004 | retirada | Retirada de la participación conservando previsión y hechos anteriores. |

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 2201000001 | conductor | Función contextual; no habilitación, capacidad o autorización acreditada. |
| 2201000002 | responsable_transporte | Responsabilidad contextual del traslado; no Rol de seguridad. |
| 2201000003 | instructor_desplazado | Función de Instructor desplazado cuando corresponda; la etiqueta no crea Instructor. |
| 2201000004 | acompanante | Acompañamiento contextual conocido. |
| 2201000005 | apoyo | Apoyo contextual al traslado. |

## 6. Correspondencia y verificación

Contraste documental con `cursos.xmi` del 19 de noviembre de 2026: las descripciones de 2 clases, 44 atributos y 12 asociaciones coinciden con las fuentes vigentes. Tipos, multiplicidades y propiedades de las tablas se obtienen de esa exportación. No se ha modificado el modelo por esta transferencia.

Los JPG conservan comprobación visual independiente. El cierre documental no acredita un ERD validado, tablas creadas, controles ejecutados, permisos probados ni persistencia histórica implementada. La clasificación tipoFecha de DC-018 está comprobada en cursos(1).xmi, con propietario Tiempo conforme a la decisión vigente.
