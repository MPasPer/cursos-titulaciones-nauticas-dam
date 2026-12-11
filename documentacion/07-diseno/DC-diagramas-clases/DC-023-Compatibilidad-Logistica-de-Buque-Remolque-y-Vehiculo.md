# DC-023 — Compatibilidad logística de Buque, Remolque y Vehiculo

**Descripción:** Define el perfil completo de Remolque y Vehiculo y sus compatibilidades potenciales independientes con Buque, conservando características y condiciones declaradas, localización y Fechas propias y diferenciándolas de disponibilidad, asignación y utilización efectiva.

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
| Identificador | DC-023 |
| Versión | 1.5 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-19 |

## 1. Alcance y referencias

2 clases propias (Remolque, Vehiculo), 67 atributos y 4 asociaciones del alcance documental. Las clases referenciadas conservan sus perfiles responsables. La definición de este diseño no acredita su implementación.

Buque conserva su perfil en DC-011. DC-024 define la previsión y utilización de recursos en Desplazamiento; sus cuatro vínculos con Remolque/Vehiculo se documentan allí.

## 2. Clases y atributos

### 2.1. Remolque

**Paquete propietario:** RecursosLogistica.

> Remolque representa un recurso logístico con identidad propia e independiente de un Buque o Vehiculo concreto. Puede ser compatible con cero o múltiples Buques y con cero o múltiples Vehiculos según las características y condiciones aplicables. La compatibilidad expresa una posibilidad de utilización y no implica disponibilidad, asignación ni utilización efectiva. Conserva identidad, características y límites declarados con fuentes y condiciones suficientes para su interpretación. Localización propia mediante Direccion; Fechas técnicas y Enlace mantienen sus mecanismos transversales. El perfil no calcula compatibilidades o acredita vigencia y disponibilidad.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| matricula | string | 0..1 | — | — |
| referencia_identidad | string | 1 | — | — |
| marca | string | 0..1 | — | — |
| modelo | string | 0..1 | — | — |
| descripcion | string | 0..1 | — | — |
| masa_propia_referencia_kg | decimal | 0..1 | — | — |
| masa_maxima_declarada_kg | decimal | 0..1 | — | — |
| capacidad_carga_declarada_kg | decimal | 0..1 | — | — |
| longitud_util_m | decimal | 0..1 | — | — |
| anchura_util_m | decimal | 0..1 | — | — |
| numero_ejes | int | 0..1 | — | — |
| dispone_freno | boolean | 0..1 | — | — |
| referencia_acoplamiento | string | 0..1 | — | — |
| referencia_apoyos | string | 0..1 | — | — |
| contexto_caracteristicas | string | 0..1 | — | — |
| condiciones_compatibilidad | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| contexto_recurso | string | 1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_tecnicas | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| direcciones | Direccion | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### Remolque.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### Remolque.codigo

> Referencia funcional del recurso cuando exista, interpretable en su ámbito. No código global obligatorio, matrícula o criterio suficiente de identidad/equivalencia.

#### Remolque.nombre

> Denominación legible de este Remolque, sin blanco. No es una clave única global ni acredita capacidad, compatibilidad o utilización.

#### Remolque.matricula

> Matrícula o referencia administrativa conocida cuando exista y sea aplicable, conservada con ámbito/emisor interpretables en referencia_identidad. No obligatoria universal, clave global o prueba de vigencia y autorización.

#### Remolque.referencia_identidad

> Referencias suficientes para distinguir el recurso en su alcance, con procedencia y significado interpretables; pueden incluir identificación de bastidor u otra identificación conocida. No inventar matrícula o identidad por homonimia ni sustituir una referencia verificable esencial por texto indeterminado.

#### Remolque.marca

> Marca conocida del recurso, como dato descriptivo. No identifica por sí sola una unidad o acredita sus características.

#### Remolque.modelo

> Modelo o designación conocida, con alcance interpretable. No sustituye datos y condiciones específicos de la unidad.

#### Remolque.descripcion

> Información complementaria del recurso y su configuración conocida. No sustituye identidad, características verificables o condiciones.

#### Remolque.masa_propia_referencia_kg

> Masa propia de referencia conocida en kilogramos para la configuración identificada. No masa real del conjunto cargado; valor desconocido no cero ni cálculo automático desde otro límite.

#### Remolque.masa_maxima_declarada_kg

> Masa máxima comunicada por una fuente para condiciones identificadas, en kilogramos. Conservar naturaleza y alcance del límite; no certifica por sí sola autorización o masa efectivamente cargada.

#### Remolque.capacidad_carga_declarada_kg

> Capacidad de carga declarada conocida en kilogramos para condiciones concretas. No carga efectiva, disponibilidad o diferencia calculada universal entre masas; no se copia automáticamente de otra cifra.

#### Remolque.longitud_util_m

> Longitud útil conocida en metros para la configuración y criterio identificados. No necesariamente longitud total o espacio admisible para cualquier Buque/carga.

#### Remolque.anchura_util_m

> Anchura útil conocida en metros, con configuración y criterio de medida interpretables. No anchura total ni autorización para transportar cualquier elemento.

#### Remolque.numero_ejes

> Número de ejes conocido del recurso, como característica descriptiva entera positiva cuando se informe. No capacidad, categoría legal o permiso deducidos del número.

#### Remolque.dispone_freno

> Información conocida sobre presencia de un sistema de frenado en la configuración identificada. Ausente significa desconocido; true no acredita funcionamiento, mantenimiento o conformidad y false no constituye por sí solo prohibición o permiso.

#### Remolque.referencia_acoplamiento

> Referencia interpretable a características y condiciones conocidas del acoplamiento del Remolque. No prueba por sí sola compatibilidad con cualquier Vehiculo, homologación o coincidencia de todos los parámetros.

#### Remolque.referencia_apoyos

> Referencia interpretable a soportes, apoyos, sujeciones y condiciones de adaptación conocidos para la carga. No acredita que un Buque concreto esté correctamente apoyado o asegurado.

#### Remolque.contexto_caracteristicas

> Configuración, fuentes, naturaleza y precisión de las características conservadas, indicando a qué dato se refiere cada condición cuando sea necesario. Distingue valor declarado, de referencia o comprobado; no acredita una combinación o satisface por texto evidencia esencial.

#### Remolque.condiciones_compatibilidad

> Condiciones conocidas del recurso que deben considerarse para una combinación pertinente, con alcance interpretable. No una aprobación universal, conclusión calculada o registro de condiciones exclusivas de una pareja concreta.

#### Remolque.referencia_condiciones

> Referencia suficiente a condiciones técnicas, administrativas, documentales, de mantenimiento o inspección conocidas y pertinentes al recurso. No certificado de vigencia, disponibilidad o aptitud para todo uso.

#### Remolque.referencia_fuente

> Procedencia identificable y recuperable de identidad, características y condiciones conservadas. Debe permitir interpretar alcance, unidad y precisión; no se atribuye oficialidad o autorización por registrar una fuente.

#### Remolque.contexto_recurso

> Función y alcance con los que se conserva este Remolque dentro del dominio, independientes de una asignación, Buque, actividad o Desplazamiento concretos. No información de dirección física paralela.

#### Remolque.fundamento_registro

> Fundamento suficiente de la identidad, información y alcance admitidos al conservar el recurso o reconocer una identidad equivalente. No demuestra titularidad, compatibilidad, asignación o utilización.

#### Remolque.limites_conservacion

> Alcance y límites conocidos de información e historia conservadas. Los usos anteriores requieren condiciones y valores pertinentes recuperables sin depender sólo de la ficha actual mutable.

#### Remolque.incidencias

> Incidencias generales conocidas del recurso y sus consecuencias interpretables. No sustituye incidencias de una asignación o traslado concretos; ausencia no demuestra aptitud.

#### Remolque.fechas_tecnicas

> Colección derivada de Fechas cuyo único elemento asociado es este Remolque. Uso inicial 222925 para hechos o límites técnicos conocidos, con Tipo, fuente, naturaleza, precisión y contexto propios. No reserva, disponibilidad, fecha de Desplazamiento o ejecución de mantenimiento/inspección acreditadas por la mera existencia de una Fecha.

#### Remolque.direcciones

> Colección derivada de Direcciones cuyo único elemento asociado es este Remolque, conforme al mecanismo transversal de localización. Cada Direccion conserva exactamente un Tipo funcional principal del uso 140000 y puede expresar localización postal o funcional mediante referencia_localizacion. Opcional y múltiple, sin ubicación física escalar paralela, copia de otros recursos o prueba del lugar efectivo de un Desplazamiento.

#### Remolque.enlaces

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

#### Remolque.observaciones

> Información complementaria pertinente del recurso. No sustituye identidad, datos técnicos, condiciones, localización transversal o hechos de uso.

#### Remolque.activo

> Disponibilidad operativa del registro Remolque, inicialmente verdadera. No acredita disponibilidad física, aptitud, compatibilidad, vigencia documental o utilización. Desactivar no borra histórico, informa deleted_at o cambia asignaciones y otros recursos en cascada.

#### Remolque.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### Remolque.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### Remolque.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.2. Vehiculo

**Paquete propietario:** RecursosLogistica.

> Vehiculo representa un recurso logístico con identidad propia que puede intervenir en desplazamientos y transporte cuando sus condiciones lo permitan. Puede ser compatible con cero o múltiples Remolques. Su existencia o disponibilidad no implica compatibilidad con cualquier Remolque ni demuestra asignación o utilización efectiva. Conserva identidad, características, capacidades y límites declarados con configuración, fuentes y condiciones interpretables. Localización propia mediante Direccion, sin campo físico paralelo. Fechas técnicas y Enlace no sustituyen adecuación, vigencia o utilización verificadas.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| matricula | string | 0..1 | — | — |
| referencia_identidad | string | 1 | — | — |
| marca | string | 0..1 | — | — |
| modelo | string | 0..1 | — | — |
| descripcion | string | 0..1 | — | — |
| masa_propia_referencia_kg | decimal | 0..1 | — | — |
| masa_maxima_declarada_kg | decimal | 0..1 | — | — |
| masa_maxima_conjunto_declarada_kg | decimal | 0..1 | — | — |
| masa_remolcable_con_freno_kg | decimal | 0..1 | — | — |
| masa_remolcable_sin_freno_kg | decimal | 0..1 | — | — |
| longitud_referencia_m | decimal | 0..1 | — | — |
| anchura_referencia_m | decimal | 0..1 | — | — |
| altura_referencia_m | decimal | 0..1 | — | — |
| capacidad_personas | int | 0..1 | — | — |
| referencia_acoplamiento | string | 0..1 | — | — |
| contexto_caracteristicas | string | 0..1 | — | — |
| condiciones_compatibilidad | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| contexto_recurso | string | 1 | — | — |
| fundamento_registro | string | 1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_tecnicas | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| direcciones | Direccion | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### Vehiculo.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### Vehiculo.codigo

> Referencia funcional del recurso cuando exista, interpretable en su ámbito. No código global obligatorio, matrícula o criterio suficiente de identidad/equivalencia.

#### Vehiculo.nombre

> Denominación legible de este Vehiculo, sin blanco. No es una clave única global ni acredita capacidad, compatibilidad o utilización.

#### Vehiculo.matricula

> Matrícula o referencia administrativa conocida cuando exista y sea aplicable, conservada con ámbito/emisor interpretables en referencia_identidad. No obligatoria universal, clave global o prueba de vigencia y autorización.

#### Vehiculo.referencia_identidad

> Referencias suficientes para distinguir el recurso en su alcance, con procedencia y significado interpretables; pueden incluir identificación de bastidor u otra identificación conocida. No inventar matrícula o identidad por homonimia ni sustituir una referencia verificable esencial por texto indeterminado.

#### Vehiculo.marca

> Marca conocida del recurso, como dato descriptivo. No identifica por sí sola una unidad o acredita sus características.

#### Vehiculo.modelo

> Modelo o designación conocida, con alcance interpretable. No sustituye datos y condiciones específicos de la unidad.

#### Vehiculo.descripcion

> Información complementaria del recurso y su configuración conocida. No sustituye identidad, características verificables o condiciones.

#### Vehiculo.masa_propia_referencia_kg

> Masa propia de referencia conocida en kilogramos para la configuración identificada. No masa real del vehículo cargado o del conjunto; desconocido no cero.

#### Vehiculo.masa_maxima_declarada_kg

> Masa máxima comunicada por una fuente para condiciones concretas en kilogramos. Distinguir naturaleza del límite y configuración; no masa real, capacidad de remolque o autorización universal.

#### Vehiculo.masa_maxima_conjunto_declarada_kg

> Masa máxima del conjunto comunicada por una fuente para una configuración y condiciones identificadas, en kilogramos. No se calcula sumando límites de recursos ni certifica una combinación concreta.

#### Vehiculo.masa_remolcable_con_freno_kg

> Límite de masa remolcable conocido en kilogramos para condiciones identificadas que incluyen Remolque con freno. No intercambiar con el límite sin freno ni usarlo si la configuración o su fundamento no son suficientes.

#### Vehiculo.masa_remolcable_sin_freno_kg

> Límite de masa remolcable conocido en kilogramos para condiciones identificadas de Remolque sin freno. No valor universal del modelo, masa real o sustituto del límite con freno.

#### Vehiculo.longitud_referencia_m

> Longitud de referencia conocida en metros, con criterio y configuración interpretables. No dimensiones del conjunto o carga completa deducidas automáticamente.

#### Vehiculo.anchura_referencia_m

> Anchura de referencia conocida en metros para configuración y criterio identificados. No anchura del conjunto o autorización de paso por sí sola.

#### Vehiculo.altura_referencia_m

> Altura de referencia conocida en metros para configuración y criterio identificados. No gálibo efectivo del conjunto cargado o condición de una ruta comprobada.

#### Vehiculo.capacidad_personas

> Capacidad declarada conocida de personas/plazas en una configuración identificada, como entero no negativo. No ocupación real, participantes de Desplazamiento o autorización de transporte de cualquier grupo.

#### Vehiculo.referencia_acoplamiento

> Referencia interpretable al dispositivo, características y condiciones conocidas para acoplar Remolque a este Vehiculo. No compatibilidad por etiqueta, mera presencia del dispositivo o existencia de otro recurso.

#### Vehiculo.contexto_caracteristicas

> Configuración, fuentes, naturaleza y precisión de las características conservadas, indicando a qué dato se refiere cada condición cuando sea necesario. Distingue valor declarado, de referencia o comprobado; no acredita una combinación o satisface por texto evidencia esencial.

#### Vehiculo.condiciones_compatibilidad

> Condiciones conocidas del recurso que deben considerarse para una combinación pertinente, con alcance interpretable. No una aprobación universal, conclusión calculada o registro de condiciones exclusivas de una pareja concreta.

#### Vehiculo.referencia_condiciones

> Referencia suficiente a condiciones técnicas, administrativas, documentales, de mantenimiento o inspección conocidas y pertinentes al recurso. No certificado de vigencia, disponibilidad o aptitud para todo uso.

#### Vehiculo.referencia_fuente

> Procedencia identificable y recuperable de identidad, características y condiciones conservadas. Debe permitir interpretar alcance, unidad y precisión; no se atribuye oficialidad o autorización por registrar una fuente.

#### Vehiculo.contexto_recurso

> Función y alcance con los que se conserva este Vehiculo dentro del dominio, independientes de una asignación, Buque, actividad o Desplazamiento concretos. No información de dirección física paralela.

#### Vehiculo.fundamento_registro

> Fundamento suficiente de la identidad, información y alcance admitidos al conservar el recurso o reconocer una identidad equivalente. No demuestra titularidad, compatibilidad, asignación o utilización.

#### Vehiculo.limites_conservacion

> Alcance y límites conocidos de información e historia conservadas. Los usos anteriores requieren condiciones y valores pertinentes recuperables sin depender sólo de la ficha actual mutable.

#### Vehiculo.incidencias

> Incidencias generales conocidas del recurso y sus consecuencias interpretables. No sustituye incidencias de una asignación o traslado concretos; ausencia no demuestra aptitud.

#### Vehiculo.fechas_tecnicas

> Colección derivada de Fechas cuyo único elemento asociado es este Vehiculo. Uso inicial 222926 para hechos o límites técnicos conocidos, con Tipo, fuente, naturaleza, precisión y contexto propios. No reserva, disponibilidad, fecha de Desplazamiento o ejecución de mantenimiento/inspección acreditadas por la mera existencia de una Fecha.

#### Vehiculo.direcciones

> Colección derivada de Direcciones cuyo único elemento asociado es este Vehiculo, conforme al mecanismo transversal de localización. Cada Direccion conserva exactamente un Tipo funcional principal del uso 140000 y puede expresar localización postal o funcional mediante referencia_localizacion. Opcional y múltiple, sin ubicación física escalar paralela, copia de otros recursos o prueba del lugar efectivo de un Desplazamiento.

#### Vehiculo.enlaces

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

#### Vehiculo.observaciones

> Información complementaria pertinente del recurso. No sustituye identidad, datos técnicos, condiciones, localización transversal o hechos de uso.

#### Vehiculo.activo

> Disponibilidad operativa del registro Vehiculo, inicialmente verdadera. No acredita disponibilidad física, aptitud, compatibilidad, vigencia documental o utilización. Desactivar no borra histórico, informa deleted_at o cambia asignaciones y otros recursos en cascada.

#### Vehiculo.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### Vehiculo.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### Vehiculo.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 3. Asociaciones

Cada multiplicidad corresponde a la clase junto a su extremo. Los nombres breves se identifican también por sus extremos para distinguir las asociaciones homónimas.

### 3.1. compatibilidadRemolque — Buque / Remolque

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Buque | buques_compatibles | 0..* |
| Remolque | remolques_compatibles | 0..* |

> Relaciona Buques y Remolques que pueden resultar compatibles según las características y condiciones técnicas y funcionales aplicables. Un Buque puede ser compatible con cero o múltiples Remolques y un Remolque puede ser compatible con cero o múltiples Buques. La relación expresa una posibilidad de utilización y no implica disponibilidad, asignación, transporte ni utilización efectiva.

### 3.2. compatibilidadVehiculo — Remolque / Vehiculo

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Remolque | remolques_compatibles | 0..* |
| Vehiculo | vehiculos_compatibles | 0..* |

> Relaciona Remolques y Vehiculos que pueden resultar compatibles según las características y condiciones técnicas y funcionales aplicables. Un Remolque puede ser compatible con cero o múltiples Vehiculos y un Vehiculo puede ser compatible con cero o múltiples Remolques. La relación expresa una posibilidad de utilización y no implica disponibilidad, asignación, transporte ni utilización efectiva.

### 3.3. tipoRemolque — Remolque / Tipo

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Remolque | remolques_por_tipo | 0..* |
| Tipo | tipo_remolque | 0..1 |

> Clasifica Remolque por tipo_remolque mediante Tipo, con uso inicial 320100 y selección contextual admisible. La ausencia no elige un valor por defecto. La categoría es descriptiva y extensible: no identifica una clase normativa, determina límites técnicos, concede permisos o acredita compatibilidad, disponibilidad o uso efectivo.

### 3.4. tipoVehiculo — Vehiculo / Tipo

**Propietario:** RecursosLogistica.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Vehiculo | vehiculos_por_tipo | 0..* |
| Tipo | tipo_vehiculo | 0..1 |

> Clasifica Vehiculo por tipo_vehiculo mediante Tipo, con uso inicial 320000 y selección contextual admisible. La ausencia no elige un valor por defecto. La categoría es descriptiva y extensible: no identifica una clase normativa, determina límites técnicos, concede permisos o acredita compatibilidad, disponibilidad o uso efectivo.

## 4. Contratos y restricciones

### Identidad propia, información y ámbito

Remolque y Vehiculo mantienen identidad independiente de actividad, Buque, pareja compatible, Empresa o Desplazamiento concreto. No asignación, titularidad universal o propiedad jurídica por existir un registro. Identidad requiere referencias/contexto/fuente suficientes; nombre, marca, modelo, matrícula o etiqueta coincidentes no autorizan fusión/deduplicación global. No matrícula obligatoria universal, formato nacional impuesto, UK global o alta duplicada para eludir mantenimiento.

Los datos técnicos de este perfil son **decisiones actuales de representación** sustentadas por las dimensiones, pesos, capacidades y condiciones que enumeran DOM-003 §9.9, RF-REC-005 y RN-REC-008. Las fuentes no prescriben literalmente esos nombres ni valores mínimos. Al no haber fichas históricas de las dos clases, no se atribuyen al histórico o a una norma técnica/administrativa no revisada. La información concreta se obtiene y contrasta por sus fuentes responsables al operar.

### Características y límites declarados, no cálculo universal

Los decimales conservan magnitudes conocidas exactas dentro de la precisión documentada: kg para masas/capacidades de carga y m para dimensiones. Referencia de unidad/origen/configuración, naturaleza y precisión deben poder interpretarse por dato en contexto_caracteristicas y referencia_fuente. Si convertir unidades requiere una regla, conservar fuente y precisión de conversión; no redondeo o equivalencia silenciosos. Otros parámetros/configuraciones que necesiten detalle propio requieren ampliar conscientemente el perfil, sin ocultar datos esenciales en una cadena ininterpretable.

Masas y capacidades conocidas no negativas; dimensiones físicas conocidas positivas; numero_ejes positivo y capacidad_personas no negativa cuando se informen. Ausencia es desconocimiento/admisión de no aplicabilidad según contexto, nunca cero o false fabricados. Cero conocido en una capacidad no es disponibilidad ilimitada. No se imponen comparaciones universales entre cifras con configuración, criterio o procedencia incompatibles; una contradicción relevante debe resolverse o impedir la conclusión que dependa de ella.

Masa propia de referencia, masa máxima declarada, capacidad de carga declarada, masa real y carga efectiva son hechos distintos. No calcular capacidad de carga como resta genérica ni masa máxima del conjunto sumando límites. La masa real de una combinación, dimensiones completas de carga, ocupación y distribución no se deducen de esas fichas. Los límites con/sin freno de Vehiculo conservan sus condiciones; dispone_freno del Remolque indica presencia conocida, no funcionamiento o conformidad comprobados. Longitud/anchura útiles no equivalen a dimensiones totales o autorización de transporte. Los apoyos/acoplamiento necesitan correspondencia verificable para una pareja, no igualdad de textos o categorías.

No se fijan fórmulas legales de conducción, categorías de permiso, homologación, masas autorizadas o límites de transporte a partir de estas fichas. Un dato declarado o documento no constituye validación completa para toda actividad. Las condiciones normativas y técnicas aplicables deben resolverse por la actuación responsable antes de utilizar el recurso. No datos universales impuestos por una etiqueta de tipo.

### Compatibilidad independiente y evaluación suficiente

Buque–Remolque y Remolque–Vehiculo son N:M conceptuales independientes. Una combinación de tres necesita las condiciones aplicables al conjunto; no compatibilidad por transitividad ni relación directa Buque–Vehiculo añadida por inferencia. Las asociaciones conservan compatibilidad potencial, sin selección ejecutada, asignación, reserva o uso. Una relación registrada no sustituye comprobación pertinente cuando cambian condiciones.

La asociación simple no lleva identidad o información propia por esta ampliación. Una condición o límite exclusivo de una pareja que no pertenezca adecuadamente a una ficha de recurso **no se guardará en condiciones_compatibilidad como si fuese universal**. Antes de operaciones que necesiten esa información deberá revisarse la responsabilidad de la relación y si requiere contenido propio, según el contrato de compatibilidad de este documento y DOM-003 §9.9. No clase de compatibilidad preventiva o historial de todas las parejas por analogía.

Buque mantiene su perfil cerrado. Esta ampliación no añade por arrastre masa, apoyos o dimensiones nuevas a Buque. Cuando una comprobación necesite datos adicionales de Buque, carga real u otros elementos que no estén suficientemente representados/verificados, resolver su fuente y representación antes de calcular o confirmar; no sustituirlos por cero, copiar límites de Remolque o declarar suficiente el conjunto actual. El detalle de clases no acredita una validación automatizada completa.

### Localización y personas de contacto: criterio de pertenencia

Ambas clases disponen de **direcciones : Direccion [0..*]** conforme al mecanismo transversal y su Tipo funcional. No ubicacion_referencia, direccion_texto o referencia_ubicacion físicos paralelos. Una Direccion puede usar referencia_localizacion si no hay estructura postal; no inventar vía/número. Contactos/localizaciones del recurso no se heredan de Empresa, Buque o otro propietario ni prueban origen/destino efectivamente usados; esos hechos corresponden a Desplazamiento.

No se añaden Email y Telefono automáticamente: DOM-003/DC-025 admiten Direccion para estos recursos y diferencian la admisión de cada mecanismo. Este perfil no identifica una necesidad de medios propios de comunicación del vehículo/remolque. Conductor, responsable, propietario o persona que actúa en un traslado conservan sus responsabilidades y Persona; no se convierten por eso en una persona de contacto universal de cada recurso.

Si un nuevo objetivo exige una persona de contacto de ese recurso o sus medios propios, precisar la necesidad y preparar el vínculo completo/catálogo antes de construirlo, conforme al criterio de pertenencia del contacto. Sus múltiples teléfonos, emails y direcciones personales permanecen en Persona; no string persona_contacto, teléfono o puesto copiados al recurso. No fechas obligatorias del puesto.

### Fechas técnicas, documentación y hechos responsables

fechas_tecnicas tiene justificación específica en las condiciones de documentación, mantenimiento, inspecciones y vigencia de DOM-003/PRC-011/PRC-012. Distingue fabricación/matriculación conocidas, actuación de inspección o mantenimiento, límite de inspección y fin de cobertura de seguro, sólo cuando procedan y sean conocidos. No todos los recursos deben tener cada hecho; la falta de Fecha no demuestra que no exista la condición.

Cada Fecha conserva su único elemento asociado, Tipo, naturaleza, precisión, fuente y contexto suficientes para identificar a qué actuación, condición o cobertura se refiere. Una Fecha de inspección no conserva su resultado, evidencia o autoridad por sí sola. Un límite futuro no acredita mantenimiento realizado ni se genera desde una periodicidad supuesta. Fin de cobertura sin alcance/condiciones no demuestra validez de un seguro para todo transporte; esos datos se resuelven por mecanismos responsables antes de operaciones dependientes.

Los documentos y evidencias se localizan mediante Enlace conforme al mecanismo de gestión documental, sin una URL por seguro/inspección, asociación universal a Documento o clase técnica por cada opción. Enlace no acredita autenticidad, suficiencia, correspondencia o resultado favorable. No se completan aquí los subsistemas de mantenimiento, inspecciones, seguro o autorizaciones mediante un texto o Fecha. Documento externo no se modifica y un cambio de contenido con el mismo enlace no exige actuación.

### Disponibilidad, uso e histórico

Activo sólo retira/ofrece el registro en los usos operativos admitidos; no disponibilidad física, vigencia, aptitud o compatibilidad. Desactivar no borra historia, termina compromisos, modifica otras fichas o informa deleted_at. Disponibilidad considera el periodo completo de compromiso y sus hechos responsables, no ausencia de registros actuales o un Boolean.

Desplazamiento conserva la composición prevista y utilizada y las Personas responsables, sin obligatoriedad universal de Vehiculo+Remolque+Buque o una misma combinación de ida/vuelta. Se preservan las cuatro asociaciones externas. No copiar sus hechos a la identidad reutilizable de los recursos ni deducir uso por la compatibilidad.

Cambios en ficha, Direccion, documentos, características o condiciones actuales no reescriben lo que sustentó un traslado anterior. Los valores/referencias pertinentes del recurso y composición usados deben permanecer recuperables independientemente de Auditoria y de la ficha mutable. Enlace, timestamps o limites_conservacion no implementan por sí solos versiones e integridad histórica.

### Condiciones antes de operaciones dependientes

No operaciones UML, CRUD, datos, código, restricciones SQL/ORM, reservas o validadores ejecutados por documentar el perfil. Antes de comprobar compatibilidad/asignación: identidad/equivalencia, fuentes y condiciones verificables, suficiencia de parámetros de todos los elementos, selección contextual, precisión/unidades, adecuación y disponibilidad del periodo, permisos y representación histórica suficiente. Resolver pares con información propia o datos técnicos adicionales cuando la operación los necesite. Los límites se registran para no afirmar implementado lo que todavía requiere diseño; no autorizan operar con información esencial desconocida.

## 5. Catálogos del perfil

La selección de Tipo depende del uso y de Configuracion efectiva, diferenciada de los permisos. Los códigos siguientes documentan opciones iniciales; no acreditan su carga en la base de datos.

| Código de Tipo de Fecha | Significado inicial |
|---|---|
| 2229250001 | Fabricación conocida del recurso |
| 2229250002 | Matriculación conocida del recurso |
| 2229250003 | Actuación de inspección conocida |
| 2229250004 | Límite conocido para inspección |
| 2229250005 | Fin conocido de cobertura de seguro |
| 2229250006 | Actuación de mantenimiento conocida |

| Código funcional | Opción inicial existente |
|---|---|
| 1400000001 | principal |
| 1400000002 | fiscal |
| 1400000003 | comercial |
| 1400000004 | envio |
| 1400000005 | residencia |
| 1400000006 | centro_formacion |
| 1400000007 | puerto_amarre |

| Código de Tipo de Fecha | Significado inicial |
|---|---|
| 2229260001 | Fabricación conocida del recurso |
| 2229260002 | Matriculación conocida del recurso |
| 2229260003 | Actuación de inspección conocida |
| 2229260004 | Límite conocido para inspección |
| 2229260005 | Fin conocido de cobertura de seguro |
| 2229260006 | Actuación de mantenimiento conocida |

| Código de Tipo | Significado inicial de diseño |
|---|---|
| 3201000001 | nautico |
| 3201000002 | plataforma |
| 3201000003 | carga_general |
| 3201000004 | otro_remolque |

| Código de Tipo | Significado inicial de diseño |
|---|---|
| 3200000001 | turismo |
| 3200000002 | furgoneta |
| 3200000003 | camion |
| 3200000004 | todoterreno |
| 3200000005 | otro_vehiculo |

## 6. Correspondencia y verificación

Contraste documental con `cursos.xmi` del 19 de noviembre de 2026: las descripciones de 2 clases, 67 atributos y 4 asociaciones coinciden con las fuentes vigentes. Tipos, multiplicidades y propiedades de las tablas se obtienen de esa exportación. No se ha modificado el modelo por esta transferencia.

Los JPG conservan comprobación visual independiente. El cierre documental no acredita un ERD validado, tablas creadas, controles ejecutados, permisos probados ni persistencia histórica implementada. La clasificación tipoFecha de DC-018 está comprobada en cursos(1).xmi, con propietario Tiempo conforme a la decisión vigente.
