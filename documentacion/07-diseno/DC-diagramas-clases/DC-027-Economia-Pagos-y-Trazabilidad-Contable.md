# DC-027 — Economía, pagos y trazabilidad contable

**Descripción:** Define el perfil económico Consolidado de siete clases, incluidas RectificacionEconomica y RectificacionEconomicaEfecto, manteniendo separados obligación, pago, aplicación, movimiento, causantes, rectificación y efectos por destino, con clasificación y temporalidad transversales.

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
| Identificador | DC-027 |
| Versión | 1.25 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-19 |

## 1. Alcance y referencias

7 clases propias (ObligacionEconomica, Pago, PagoObligacion, ApunteContable, ApunteCausante, RectificacionEconomica, RectificacionEconomicaEfecto), 170 atributos y 24 asociaciones del alcance documental. Las clases referenciadas conservan sus perfiles responsables. La definición de este diseño no acredita su implementación.

DC-000 define los criterios comunes; DC-016, DC-018, DC-025 y DC-031 los mecanismos transversales. Las referencias nominales identifican responsabilidades sin acreditar implementación.

## 2. Clases y atributos

### 2.1. ObligacionEconomica

**Paquete propietario:** Economia.

> Representa un importe o compromiso económico que debe ser satisfecho total o parcialmente cuando corresponda. Puede pertenecer al contexto económico de cero o un AlumnoActa y puede originarse también en otros contextos funcionales del dominio. Su origen, obligado y beneficiario pueden ser heterogéneos sin crear superclases artificiales. Debe disponer de un estado vigente clasificado mediante Tipo, pero dicho estado no sustituye los Pagos, aplicaciones, ajustes, devoluciones, compensaciones, Fechas y demás hechos históricos necesarios para explicar o reconstruir su evolución. Conserva concepto propio, condiciones del importe, obligado y beneficiario identificables, fuentes y Fechas propias; los ajustes no reescriben el hecho anterior.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| descripcion | string | 0..1 | — | — |
| contexto_obligacion | string | 1 | — | — |
| referencia_origen | string | 0..1 | — | — |
| referencia_obligado | string | 1 | — | — |
| referencia_beneficiario | string | 1 | — | — |
| importe | decimal | 0..1 | — | — |
| moneda | string | 0..1 | — | — |
| condicion_importe | string | 1 | — | — |
| contexto_exigibilidad | string | 1 | — | — |
| fundamento_obligacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| referencia_normativa | string | 0..1 | — | — |
| referencia_configuracion | string | 0..1 | — | — |
| referencia_antecedente | string | 0..1 | — | — |
| contexto_ajuste | string | 0..1 | — | — |
| fundamento_ajuste | string | 0..1 | — | — |
| referencia_historico | string | 0..1 | — | — |
| fechas_obligacion | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### ObligacionEconomica.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### ObligacionEconomica.codigo

> Referencia funcional de la obligación en su ámbito cuando exista. No clave única global ni identidad del pago o del documento que la origina.

#### ObligacionEconomica.nombre

> Denominación legible y no vacía de la obligación económica concreta.

#### ObligacionEconomica.descripcion

> Descripción complementaria de la obligación y de su alcance, diferenciada de sus condiciones exigibles.

#### ObligacionEconomica.contexto_obligacion

> Contexto funcional que explica la obligación, dentro o fuera de AlumnoActa. La participación académica no identifica automáticamente al obligado o beneficiario.

#### ObligacionEconomica.referencia_origen

> Referencia verificable al hecho o contexto que origina la obligación cuando exista, con naturaleza e identidad interpretables. No integridad heterogénea implementada por texto.

#### ObligacionEconomica.referencia_obligado

> Referencia verificable al sujeto obligado en este contexto, de naturaleza admitida y con identidad interpretable. No se deduce de AlumnoActa ni del pagador efectivo.

#### ObligacionEconomica.referencia_beneficiario

> Referencia verificable al destinatario económico de la obligación. Puede ser un organismo externo y no se identifica automáticamente con Empresa, Centro o Instructor.

#### ObligacionEconomica.importe

> Importe conocido de la obligación cuando esté determinado, como magnitud decimal no negativa. Ausencia expresa importe todavía no determinado; cero requiere fundamento y no equivale a desconocido. No importe pagado ni saldo agregado.

#### ObligacionEconomica.moneda

> Moneda identificable del importe conocido; obligatoria antes de interpretar o aplicar una cantidad. Sin valor EUR por defecto ni conversión implícita.

#### ObligacionEconomica.condicion_importe

> Condición suficiente para interpretar el importe o determinarlo cuando aún no se conoce, con base y alcance. No fórmula ejecutable, impuesto calculado o saldo materializado.

#### ObligacionEconomica.contexto_exigibilidad

> Condiciones y ámbito en que la obligación resulta exigible o queda exceptuada. La exención necesita fundamento y no fabrica un Pago.

#### ObligacionEconomica.fundamento_obligacion

> Fundamento suficiente de la existencia y condiciones de esta obligación. Una tasa oficial se distingue del precio del curso y conserva su destinatario económico.

#### ObligacionEconomica.referencia_condiciones

> Referencia recuperable a las condiciones económicas aplicables a este hecho, con ámbito y procedencia identificables. No equivale a conformidad, importe satisfecho o habilitación para efectuar una operación.

#### ObligacionEconomica.referencia_fuente

> Procedencia identificable y recuperable de la información conservada, distinguiendo declaración, acreditación y hecho determinado. Registrar una fuente no acredita por sí solo autenticidad o suficiencia.

#### ObligacionEconomica.referencia_normativa

> Referencia recuperable a las condiciones normativas aplicadas cuando influyan en la obligación; su evolución no reinterpreta automáticamente el hecho anterior.

#### ObligacionEconomica.referencia_configuracion

> Referencia recuperable a la Configuracion efectiva aplicada cuando sea necesaria; no copia total de configuración ni autorización por registrar una referencia.

#### ObligacionEconomica.referencia_antecedente

> Referencia verificable al hecho económico anterior afectado por ajuste, reducción, compensación o anulación cuando exista. No cadena controlada implementada por texto.

#### ObligacionEconomica.contexto_ajuste

> Contexto y alcance de un ajuste económico conocido; debe distinguir el hecho nuevo del antecedente sin reemplazar su importe histórico.

#### ObligacionEconomica.fundamento_ajuste

> Fundamento recuperable del ajuste o de la no exigencia cuando corresponda; no satisfecho por cambiar únicamente el estado.

#### ObligacionEconomica.referencia_historico

> Referencia recuperable a antecedentes y evolución funcional necesarios para interpretar el hecho. El texto no implementa por sí mismo un histórico estructurado, versiones inmutables o integridad de referencias.

#### ObligacionEconomica.fechas_obligacion

> Fechas funcionales propias de ObligacionEconomica. Uso 222933, padre explícito 220: 2229330001 Generación de obligación; 2229330002 Exigibilidad; 2229330003 Vencimiento; 2229330004 Ajuste de obligación; 2229330005 Anulación de obligación. Cada Fecha conserva elemento asociado único, Tipo, naturaleza, precisión, fuente y episodio. No una Fecha obligatoria por hoja ni unicidad por Tipo; no copiar Fechas de otros hechos o identificar una marca técnica con realización funcional.

#### ObligacionEconomica.limites_conservacion

> Alcance y límites conocidos de los datos, evidencias y antecedentes conservados. Estado vigente, Auditoria, Enlace y timestamps no sustituyen el histórico funcional económico.

#### ObligacionEconomica.incidencias

> Incidencias conocidas del elemento y su alcance económico. Ausencia no demuestra pago, validación, satisfacción de obligación o integridad contable.

#### ObligacionEconomica.enlaces

> Referencias documentales y evidencias propias mediante Enlace, conservando su único elemento asociado. No prueba suficiente de Pago, satisfacción, autenticidad o integridad histórica por disponer de una URL.

#### ObligacionEconomica.observaciones

> Información complementaria pertinente, sin sustituir importe, moneda, partes, condiciones, referencias esenciales o hechos históricos.

#### ObligacionEconomica.activo

> Disponibilidad operativa del registro para los usos admitidos. Desactivar no anula económicamente el hecho, revierte aplicaciones, elimina causantes o borra antecedentes.

#### ObligacionEconomica.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### ObligacionEconomica.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### ObligacionEconomica.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.2. Pago

**Paquete propietario:** Economia.

> Representa un hecho funcional económico mediante el que se entrega, recibe o acredita un importe en un contexto determinado. Puede existir sin ObligacionEconomica previa cuando las condiciones funcionales o acuerdos aplicables lo permitan. Cuando se aplique total o parcialmente a una o varias ObligacionEconomica, la aplicación se materializa mediante PagoObligacion. Puede disponer de forma de pago y estado de validación mediante Tipo y de Fechas funcionales conforme al mecanismo transversal. Su existencia no implica automáticamente satisfacción completa de una obligación ni creación de ApunteContable interno. Conserva partes y circuito conocidos, importe y moneda cuando estén determinados, acreditación y validación diferenciadas. No representa una intención de pago; no se aplica una cuantía indeterminada.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| referencia | string | 0..1 | — | — |
| contexto_pago | string | 1 | — | — |
| referencia_obligado | string | 0..1 | — | — |
| referencia_pagador | string | 0..1 | — | — |
| referencia_destinatario | string | 1 | — | — |
| importe | decimal | 0..1 | — | — |
| moneda | string | 0..1 | — | — |
| contexto_circuito | string | 1 | — | — |
| fundamento_registro | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| referencia_evidencia | string | 0..1 | — | — |
| contexto_validacion | string | 0..1 | — | — |
| fundamento_validacion | string | 0..1 | — | — |
| referencia_antecedente | string | 0..1 | — | — |
| contexto_regularizacion | string | 0..1 | — | — |
| referencia_normativa | string | 0..1 | — | — |
| referencia_configuracion | string | 0..1 | — | — |
| referencia_historico | string | 0..1 | — | — |
| fechas_pago | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### Pago.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### Pago.referencia

> Referencia funcional interna o externa del Pago, especialmente relevante para acreditación externa. No clave única universal ni justificante suficiente por sí sola.

#### Pago.contexto_pago

> Contexto del hecho de entrega, recepción o acreditación del importe; Pago no representa una deuda pendiente ni una simple previsión.

#### Pago.referencia_obligado

> Referencia verificable al obligado cuando corresponda y se conozca, diferenciada del pagador efectivo. La ausencia de obligación previa no invalida por sí sola un Pago.

#### Pago.referencia_pagador

> Referencia verificable al pagador efectivo cuando sea conocido, conservando la diferencia respecto del obligado. Si es necesario para la actuación, resolverlo antes de ejecutarla.

#### Pago.referencia_destinatario

> Referencia verificable al destinatario efectivo del Pago o de su acreditación, conservando identidad, naturaleza y ámbito. Un tercero externo no se convierte por ello en ingreso interno.

#### Pago.importe

> Cantidad conocida entregada, recibida o acreditada como magnitud decimal positiva. No cero para expresar desconocimiento ni suma de obligaciones. Un Pago parcial o externo con importe aún no conocido requiere acreditación contextual suficiente y no se aplica hasta determinarlo.

#### Pago.moneda

> Moneda identificable de la cantidad conocida; necesaria para validar y aplicar importes. No conversión automática, EUR inicial o moneda deducida del domicilio.

#### Pago.contexto_circuito

> Delimita si el hecho pertenece al circuito económico interno o se conoce por acreditación externa, y las partes implicadas. No creación automática de ApunteContable.

#### Pago.fundamento_registro

> Fundamento suficiente de que existe el Pago o su acreditación, diferenciándolo de una intención de pagar. No permiso de movimiento de fondos.

#### Pago.referencia_condiciones

> Referencia recuperable a las condiciones económicas aplicables a este hecho, con ámbito y procedencia identificables. No equivale a conformidad, importe satisfecho o habilitación para efectuar una operación.

#### Pago.referencia_fuente

> Procedencia identificable y recuperable de la información conservada, distinguiendo declaración, acreditación y hecho determinado. Registrar una fuente no acredita por sí solo autenticidad o suficiencia.

#### Pago.referencia_evidencia

> Referencia recuperable a justificante, Documento, comprobación o evidencia necesaria para interpretar el Pago, coordinada con Acreditacion cuando proceda. No modificación del documento externo.

#### Pago.contexto_validacion

> Alcance y circunstancias de una validación conocida; no equivalencia entre registrar el Pago, poseer justificante y validarlo.

#### Pago.fundamento_validacion

> Fundamento recuperable del resultado de validación cuando exista; conservar antecedentes relevantes de cambios posteriores.

#### Pago.referencia_antecedente

> Referencia verificable al Pago o hecho anterior que origina devolución o regularización cuando corresponda; el antecedente conserva su identidad e importe histórico.

#### Pago.contexto_regularizacion

> Contexto suficiente de devolución, anticipo o regularización conocida. El Pago original no desaparece y no se inventa movimiento monetario para una compensación sin entrega.

#### Pago.referencia_normativa

> Referencia recuperable a condiciones normativas que influyeron cuando proceda, sin convertirlas automáticamente en autorización.

#### Pago.referencia_configuracion

> Referencia recuperable a condiciones efectivas de Configuracion que influyeron cuando deba conservarse; sus cambios no reescriben el Pago.

#### Pago.referencia_historico

> Referencia recuperable a antecedentes y evolución funcional necesarios para interpretar el hecho. El texto no implementa por sí mismo un histórico estructurado, versiones inmutables o integridad de referencias.

#### Pago.fechas_pago

> Fechas funcionales propias de Pago. Uso 222934, padre explícito 220: 2229340001 Realización conocida del Pago; 2229340002 Acreditación conocida; 2229340003 Validación del Pago; 2229340004 Devolución conocida; 2229340005 Regularización conocida. Cada Fecha conserva elemento asociado único, Tipo, naturaleza, precisión, fuente y episodio. No una Fecha obligatoria por hoja ni unicidad por Tipo; no copiar Fechas de otros hechos o identificar una marca técnica con realización funcional.

#### Pago.limites_conservacion

> Alcance y límites conocidos de los datos, evidencias y antecedentes conservados. Estado vigente, Auditoria, Enlace y timestamps no sustituyen el histórico funcional económico.

#### Pago.incidencias

> Incidencias conocidas del elemento y su alcance económico. Ausencia no demuestra pago, validación, satisfacción de obligación o integridad contable.

#### Pago.enlaces

> Referencias documentales y evidencias propias mediante Enlace, conservando su único elemento asociado. No prueba suficiente de Pago, satisfacción, autenticidad o integridad histórica por disponer de una URL.

#### Pago.observaciones

> Información complementaria pertinente, sin sustituir importe, moneda, partes, condiciones, referencias esenciales o hechos históricos.

#### Pago.activo

> Disponibilidad operativa del registro para los usos admitidos. Desactivar no anula económicamente el hecho, revierte aplicaciones, elimina causantes o borra antecedentes.

#### Pago.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### Pago.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### Pago.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.3. PagoObligacion

**Paquete propietario:** Economia.

> Representa la aplicación total o parcial de un Pago a una ObligacionEconomica concreta. Cada PagoObligacion pertenece exactamente a un Pago y a una ObligacionEconomica y permite conservar la distribución de un Pago entre varias obligaciones o la satisfacción de una obligación mediante varios Pagos. Puede disponer de estado de aplicación opcional mediante Tipo y de Fechas funcionales propias cuando resulte necesario. No representa por sí sola el estado económico agregado de AlumnoActa ni sustituye el histórico de los hechos relacionados. Conserva importe aplicado positivo, moneda, condiciones y Fechas propias; límites y rectificaciones se interpretan desde hechos recuperables sin sobrescribir aplicaciones históricas.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| contexto_aplicacion | string | 1 | — | — |
| importe_aplicado | decimal | 1 | — | — |
| moneda | string | 1 | — | — |
| fundamento_aplicacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| referencia_antecedente | string | 0..1 | — | — |
| contexto_rectificacion | string | 0..1 | — | — |
| fundamento_rectificacion | string | 0..1 | — | — |
| referencia_historico | string | 0..1 | — | — |
| fechas_aplicacion | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### PagoObligacion.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### PagoObligacion.contexto_aplicacion

> Contexto concreto por el que una parte o la totalidad del Pago se atribuye a esta obligación. No obligación nueva ni Pago duplicado.

#### PagoObligacion.importe_aplicado

> Cantidad positiva del Pago aplicada a exactamente una ObligacionEconomica, expresada en la moneda declarada. No total del Pago repetido automáticamente en cada aplicación; validar límites conjuntos antes de conservar el efecto.

#### PagoObligacion.moneda

> Moneda identificable del importe aplicado, compatible con Pago y obligación. Una diferencia de monedas exige contrato y hechos de conversión explícitos antes de aplicar; no conversión implícita.

#### PagoObligacion.fundamento_aplicacion

> Fundamento recuperable de la aplicación y de su cuantía. La existencia de una aplicación no acredita satisfacción completa de la obligación.

#### PagoObligacion.referencia_condiciones

> Referencia recuperable a las condiciones económicas aplicables a este hecho, con ámbito y procedencia identificables. No equivale a conformidad, importe satisfecho o habilitación para efectuar una operación.

#### PagoObligacion.referencia_fuente

> Procedencia identificable y recuperable de la información conservada, distinguiendo declaración, acreditación y hecho determinado. Registrar una fuente no acredita por sí solo autenticidad o suficiencia.

#### PagoObligacion.referencia_antecedente

> Referencia verificable a la aplicación o hecho anterior afectado por una rectificación cuando exista. No unicidad universal por pareja Pago y obligación.

#### PagoObligacion.contexto_rectificacion

> Alcance de la rectificación conocida, conservando diferencia entre aplicación inicial y efecto posterior; no borrado de la distribución histórica.

#### PagoObligacion.fundamento_rectificacion

> Fundamento recuperable de rectificación cuando corresponda; no suficiente una etiqueta de estado para alterar efectos previos.

#### PagoObligacion.referencia_historico

> Referencia recuperable a antecedentes y evolución funcional necesarios para interpretar el hecho. El texto no implementa por sí mismo un histórico estructurado, versiones inmutables o integridad de referencias.

#### PagoObligacion.fechas_aplicacion

> Fechas funcionales propias de PagoObligacion. Uso 222935, padre explícito 220: 2229350001 Aplicación del importe; 2229350002 Rectificación de aplicación. Cada Fecha conserva elemento asociado único, Tipo, naturaleza, precisión, fuente y episodio. No una Fecha obligatoria por hoja ni unicidad por Tipo; no copiar Fechas de otros hechos o identificar una marca técnica con realización funcional.

#### PagoObligacion.limites_conservacion

> Alcance y límites conocidos de los datos, evidencias y antecedentes conservados. Estado vigente, Auditoria, Enlace y timestamps no sustituyen el histórico funcional económico.

#### PagoObligacion.incidencias

> Incidencias conocidas del elemento y su alcance económico. Ausencia no demuestra pago, validación, satisfacción de obligación o integridad contable.

#### PagoObligacion.enlaces

> Referencias documentales y evidencias propias mediante Enlace, conservando su único elemento asociado. No prueba suficiente de Pago, satisfacción, autenticidad o integridad histórica por disponer de una URL.

#### PagoObligacion.observaciones

> Información complementaria pertinente, sin sustituir importe, moneda, partes, condiciones, referencias esenciales o hechos históricos.

#### PagoObligacion.activo

> Disponibilidad operativa del registro para los usos admitidos. Desactivar no anula económicamente el hecho, revierte aplicaciones, elimina causantes o borra antecedentes.

#### PagoObligacion.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### PagoObligacion.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### PagoObligacion.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.4. ApunteContable

**Paquete propietario:** Economia.

> Representa un registro económico interno de FAVM. Puede incorporarse como consecuencia de un hecho funcional conocido por el sistema o mediante registro manual autorizado, sin crear clases diferentes por su forma de incorporación. Cada ApunteContable debe disponer de al menos un ApunteCausante y debe conservar de forma diferenciada su naturaleza económica y su concepto económico mediante asociaciones independientes con Tipo. Puede disponer de Fechas funcionales propias. Un Pago no genera necesariamente ApunteContable y la existencia de varios causantes no duplica el registro contable. Conserva importes y moneda conocidos, finalidad, contexto de sus componentes y estado propio opcional. Las rectificaciones son hechos nuevos trazables; activo no equivale a anulado.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| referencia | string | 0..1 | — | — |
| descripcion | string | 0..1 | — | — |
| contexto_movimiento | string | 1 | — | — |
| finalidad | string | 1 | — | — |
| importe | decimal | 1 | — | — |
| importe_impuestos | decimal | 0..1 | — | — |
| importe_total | decimal | 1 | — | — |
| moneda | string | 1 | — | — |
| contexto_importes | string | 1 | — | — |
| fundamento_registro | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| referencia_documental | string | 0..1 | — | — |
| referencia_antecedente | string | 0..1 | — | — |
| contexto_rectificacion | string | 0..1 | — | — |
| fundamento_rectificacion | string | 0..1 | — | — |
| referencia_normativa | string | 0..1 | — | — |
| referencia_configuracion | string | 0..1 | — | — |
| referencia_historico | string | 0..1 | — | — |
| fechas_apunte | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### ApunteContable.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### ApunteContable.referencia

> Referencia interna o externa del apunte cuando exista; sin clave única global, número de factura obligatorio o identidad compartida con Pago.

#### ApunteContable.descripcion

> Descripción legible del movimiento interno; el registro manual no necesita crear una clase de incidencia exclusivamente para justificarlo.

#### ApunteContable.contexto_movimiento

> Contexto económico interno que justifica registrar el apunte. Conservar procedencia manual autorizada o derivada sin separar clases o fabricar un apunte para todo Pago.

#### ApunteContable.finalidad

> Finalidad económica concreta del apunte y alcance al que pertenece, diferenciada de sus clasificaciones y del medio de Pago.

#### ApunteContable.importe

> Importe base conocido del apunte como magnitud decimal no negativa en la moneda declarada. No saldo, signo de ingreso o gasto deducido de la etiqueta ni cobro acreditado.

#### ApunteContable.importe_impuestos

> Magnitud decimal conocida del componente de impuestos cuando corresponda. Vacío no equivale a cero; no se calcula un tributo, porcentaje o factura desde este atributo.

#### ApunteContable.importe_total

> Importe total conocido del movimiento en su moneda. Debe ser coherente con base, componentes e interpretación declarados; no importe satisfecho de la obligación.

#### ApunteContable.moneda

> Moneda identificable de los importes del apunte, sin valor inicial o conversión automática.

#### ApunteContable.contexto_importes

> Base, componentes, criterio de signo o dirección, redondeo y alcance necesarios para interpretar los importes. No política tributaria, doble partida o fórmula universal inferida.

#### ApunteContable.fundamento_registro

> Fundamento suficiente para registrar este hecho interno, con causantes propios. Una operación manual sigue su autorización y no omite trazabilidad.

#### ApunteContable.referencia_condiciones

> Referencia recuperable a las condiciones económicas aplicables a este hecho, con ámbito y procedencia identificables. No equivale a conformidad, importe satisfecho o habilitación para efectuar una operación.

#### ApunteContable.referencia_fuente

> Procedencia identificable y recuperable de la información conservada, distinguiendo declaración, acreditación y hecho determinado. Registrar una fuente no acredita por sí solo autenticidad o suficiencia.

#### ApunteContable.referencia_documental

> Referencia documental contextual conocida, incluidos factura o recibo cuando existan. No clase Factura implementada, duplicación del Documento o requisito universal de número fiscal.

#### ApunteContable.referencia_antecedente

> Referencia verificable al hecho o apunte afectado por una rectificación cuando exista; el original no se reescribe retroactivamente.

#### ApunteContable.contexto_rectificacion

> Contexto y efecto económico del nuevo ajuste, devolución, compensación o anulación conocido. La etiqueta no determina por sí sola la dirección del efecto.

#### ApunteContable.fundamento_rectificacion

> Fundamento recuperable de la rectificación cuando proceda, con hecho anterior y efecto posterior interpretables.

#### ApunteContable.referencia_normativa

> Referencia recuperable al contexto normativo aplicado cuando influya, sin atribuir un régimen contable o fiscal no especificado.

#### ApunteContable.referencia_configuracion

> Referencia recuperable a condiciones efectivas de Configuracion que influyeron cuando deba conservarse; no reinterpretar el apunte desde valores actuales.

#### ApunteContable.referencia_historico

> Referencia recuperable a antecedentes y evolución funcional necesarios para interpretar el hecho. El texto no implementa por sí mismo un histórico estructurado, versiones inmutables o integridad de referencias.

#### ApunteContable.fechas_apunte

> Fechas funcionales propias de ApunteContable. Uso 222936, padre explícito 220: 2229360001 Hecho económico interno; 2229360002 Registro contable funcional; 2229360003 Rectificación contable. Cada Fecha conserva elemento asociado único, Tipo, naturaleza, precisión, fuente y episodio. No una Fecha obligatoria por hoja ni unicidad por Tipo; no copiar Fechas de otros hechos o identificar una marca técnica con realización funcional.

#### ApunteContable.limites_conservacion

> Alcance y límites conocidos de los datos, evidencias y antecedentes conservados. Estado vigente, Auditoria, Enlace y timestamps no sustituyen el histórico funcional económico.

#### ApunteContable.incidencias

> Incidencias conocidas del elemento y su alcance económico. Ausencia no demuestra pago, validación, satisfacción de obligación o integridad contable.

#### ApunteContable.enlaces

> Referencias documentales y evidencias propias mediante Enlace, conservando su único elemento asociado. No prueba suficiente de Pago, satisfacción, autenticidad o integridad histórica por disponer de una URL.

#### ApunteContable.observaciones

> Información complementaria pertinente, sin sustituir importe, moneda, partes, condiciones, referencias esenciales o hechos históricos.

#### ApunteContable.activo

> Disponibilidad operativa del registro para los usos admitidos. Desactivar no anula económicamente el hecho, revierte aplicaciones, elimina causantes o borra antecedentes.

#### ApunteContable.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### ApunteContable.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### ApunteContable.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.5. ApunteCausante

**Paquete propietario:** Economia.

> Representa la relación contextual y de trazabilidad entre un ApunteContable y un elemento o participación del dominio que explica su origen, finalidad, imputación o contexto económico relevante. Un mismo ApunteContable puede disponer de múltiples ApunteCausante para conservar directamente las dimensiones funcionales necesarias para consulta, agregación y análisis económico. Cada ApunteCausante debe disponer de exactamente una funcionCausante clasificada mediante Tipo y puede disponer de un motivo opcional también clasificado mediante Tipo. Cuando existan varios causantes, exactamente uno deberá identificar la función principal conforme a las reglas de negocio. La multiplicidad de causantes no supone crear varios ApunteContable para un único hecho económico. La función principal se identifica mediante Tipo sin booleano paralelo. Cantidades o porcentajes sólo se conservan en repartos con base y conjunto explícitos; las referencias contextuales no multiplican el importe del apunte.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| referencia_causante | string | 1 | — | — |
| contexto_relacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| fundamento_relacion | string | 1 | — | — |
| alcance_imputacion | string | 1 | — | — |
| contexto_reparto | string | 0..1 | — | — |
| base_reparto | string | 0..1 | — | — |
| porcentaje_distribucion | decimal | 0..1 | — | — |
| importe_asociado | decimal | 0..1 | — | — |
| fundamento_reparto | string | 0..1 | — | — |
| referencia_historico | string | 0..1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### ApunteCausante.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### ApunteCausante.referencia_causante

> Referencia verificable a exactamente un elemento o participación funcional del dominio, con identidad, naturaleza y ámbito interpretables. No integridad heterogénea implementada por texto ni clasificación tipoCausante redundante.

#### ApunteCausante.contexto_relacion

> Contexto que explica por qué este elemento se vincula directamente con el apunte, aunque sea alcanzable también por otras relaciones.

#### ApunteCausante.referencia_condiciones

> Referencia recuperable a condiciones aplicables a esta relación económica y su alcance, sin determinar un reparto por la mera existencia del causante.

#### ApunteCausante.referencia_fuente

> Procedencia identificable y recuperable de la relación y de su información de imputación, sin atribuir certeza por registrar una fuente.

#### ApunteCausante.fundamento_relacion

> Fundamento de la relación directa con este causante, distinguiendo causa principal, imputación, recurso o contexto según Tipo.

#### ApunteCausante.alcance_imputacion

> Alcance de la contribución de este causante: referencia contextual o imputación cuantitativa cuando corresponda. No duplicar ni sumar el apunte completo por cada contexto.

#### ApunteCausante.contexto_reparto

> Identificación interpretable del conjunto de reparto al que pertenece esta imputación cuando exista, y de si el reparto es parcial o completo. No mezclar repartos alternativos de dimensiones distintas.

#### ApunteCausante.base_reparto

> Base económica recuperable usada para la imputación, incluida su moneda y criterio cuando corresponda. El denominador no se presume importe_total para todos los repartos.

#### ApunteCausante.porcentaje_distribucion

> Porcentaje conocido entre cero y cien, incluido ambos, dentro del conjunto y base de reparto expresos. Ausencia no equivale a cero ni exige repartir todos los causantes.

#### ApunteCausante.importe_asociado

> Magnitud conocida imputada a este causante dentro de la base y moneda declaradas del reparto, sin sumarla nuevamente al importe del apunte. Coherente con el porcentaje cuando ambos se conocen.

#### ApunteCausante.fundamento_reparto

> Fundamento recuperable del criterio de reparto y redondeo cuando exista; no cálculo o reparto implementado por disponer de cantidades.

#### ApunteCausante.referencia_historico

> Referencia recuperable a antecedentes y evolución funcional necesarios para interpretar el hecho. El texto no implementa por sí mismo un histórico estructurado, versiones inmutables o integridad de referencias.

#### ApunteCausante.limites_conservacion

> Alcance y límites conocidos de los datos, evidencias y antecedentes conservados. Estado vigente, Auditoria, Enlace y timestamps no sustituyen el histórico funcional económico.

#### ApunteCausante.incidencias

> Incidencias conocidas del elemento y su alcance económico. Ausencia no demuestra pago, validación, satisfacción de obligación o integridad contable.

#### ApunteCausante.enlaces

> Referencias documentales y evidencias propias mediante Enlace, conservando su único elemento asociado. No prueba suficiente de Pago, satisfacción, autenticidad o integridad histórica por disponer de una URL.

#### ApunteCausante.observaciones

> Información complementaria pertinente, sin sustituir importe, moneda, partes, condiciones, referencias esenciales o hechos históricos.

#### ApunteCausante.activo

> Disponibilidad operativa del registro para los usos admitidos. Desactivar no anula económicamente el hecho, revierte aplicaciones, elimina causantes o borra antecedentes.

#### ApunteCausante.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### ApunteCausante.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### ApunteCausante.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.6. RectificacionEconomica

**Paquete propietario:** Economia.

> Representa un nuevo episodio de ajuste económico interno, devolución realizada o compensación admitida, con identidad, importe, moneda, participantes, fundamento, antecedentes y Fechas propias. Conserva sus efectos por destino sin reescribir hechos consolidados. Puede carecer de ApunteContable cuando no existe consecuencia interna; en el ajuste interno exige el nuevo movimiento correspondiente. No es una superclase de Pago, obligación, aplicación o apunte ni una clase por modalidad.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| referencia | string | 0..1 | — | ReadOnly |
| descripcion | string | 0..1 | — | ReadOnly |
| contexto_rectificacion | string | 1 | — | ReadOnly |
| motivo | string | 1 | — | ReadOnly |
| importe | decimal | 1 | — | ReadOnly |
| moneda | string | 1 | — | ReadOnly |
| contexto_importes | string | 1 | — | ReadOnly |
| referencia_participantes | string | 1 | — | ReadOnly |
| referencia_antecedentes | string | 1 | — | ReadOnly |
| referencia_condiciones | string | 1 | — | ReadOnly |
| referencia_fuente | string | 1 | — | ReadOnly |
| fundamento_registro | string | 1 | — | ReadOnly |
| referencia_normativa | string | 0..1 | — | ReadOnly |
| referencia_configuracion | string | 0..1 | — | ReadOnly |
| referencia_evidencia | string | 0..1 | — | ReadOnly |
| contexto_comprobacion | string | 1 | — | ReadOnly |
| contexto_circuito | string | 1 | — | ReadOnly |
| fechas_rectificacion | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| limites_conservacion | string | 0..1 | — | ReadOnly |
| incidencias | string | 0..1 | — | ReadOnly |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| created_at | datetime | 1 | — | ReadOnly |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### RectificacionEconomica.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### RectificacionEconomica.referencia

> Referencia funcional conocida de la rectificación en su ámbito. No identidad global única ni referencia de otro episodio que permita sustituirlo.

#### RectificacionEconomica.descripcion

> Explicación del episodio registrado. No sustituye modalidad, participantes, magnitudes, efectos, antecedentes o evidencia exigibles.

#### RectificacionEconomica.contexto_rectificacion

> Contexto funcional y ámbito del nuevo hecho, necesarios para distinguir episodio, actuación y finalidad sin reconstruirlos desde el estado vigente de los antecedentes.

#### RectificacionEconomica.motivo

> Causa concreta que justifica registrar este ajuste, devolución o compensación. Explica la actuación sin conferir autorización ni suplir su regla responsable.

#### RectificacionEconomica.importe

> Magnitud conocida del episodio conforme a su regla y moneda, separada de las cuantías de sus efectos. No suma automática de dimensiones, importe negativo improvisado o valor cero por defecto.

#### RectificacionEconomica.moneda

> Moneda que permite interpretar el importe del episodio. Su representación canónica y compatibilidad se concretan antes de cálculos; no valor EUR por defecto ni conversión implícita.

#### RectificacionEconomica.contexto_importes

> Base, alcance y correspondencia de la magnitud del episodio respecto de los efectos. Explica por qué efectos de distintas dimensiones no se suman como operaciones independientes.

#### RectificacionEconomica.referencia_participantes

> Referencia verificable al conjunto de participantes y papeles pertinentes del episodio, incluido el receptor de una devolución cuando corresponda. Cada identidad debe ser recuperable; el string no implementa por sí solo ese conjunto ni permite igualar pagador, obligado y receptor.

#### RectificacionEconomica.referencia_antecedentes

> Referencia recuperable a los hechos anteriores necesarios para explicar la rectificación, sus partes y episodios. Los antecedentes deben conservar identidad y alcance; una lista textual de nombres o un Estado no implementa estos vínculos.

#### RectificacionEconomica.referencia_condiciones

> Referencia recuperable a las condiciones efectivamente aplicadas para admitir el episodio, sus participantes y efectos. No reinterpretar el pasado desde condiciones actuales distintas.

#### RectificacionEconomica.referencia_fuente

> Procedencia verificable de la información y evidencia utilizada para conservar el hecho. Una declaración o enlace aislados no acreditan por sí solos realización o validez.

#### RectificacionEconomica.fundamento_registro

> Fundamento de que el nuevo hecho es suficientemente determinado, autorizado y conservable con sus efectos imprescindibles y antecedentes, manteniendo separados los límites de una síntesis global.

#### RectificacionEconomica.referencia_normativa

> Referencia recuperable a la norma aplicada cuando influyó en la rectificación. Su cambio posterior no altera el episodio conservado.

#### RectificacionEconomica.referencia_configuracion

> Referencia a las condiciones efectivas de Configuracion aplicadas cuando sea necesario. Debe recuperarse lo aplicado, no únicamente el registro con sus valores actuales.

#### RectificacionEconomica.referencia_evidencia

> Referencia verificable a la evidencia exigible, especialmente de devolución realizada. Su opcionalidad general no permite omitirla cuando el contexto la exige.

#### RectificacionEconomica.contexto_comprobacion

> Comprobación y alcance conocidos del episodio; para devolución explica la realización suficientemente acreditada. No representa una mera intención ni un proceso bancario ejecutado por el sistema.

#### RectificacionEconomica.contexto_circuito

> Determinación fundada de la consecuencia contable interna o de su ausencia. Llamar externo al hecho no basta para omitir un movimiento exigible.

#### RectificacionEconomica.fechas_rectificacion

> Fechas funcionales propias del episodio, clasificadas mediante Tipo conforme al uso 222938 bajo 220: hecho, comprobación de realización, efectividad y registro funcional cuando correspondan. Cada Fecha tiene propietario único y contexto/episodio suficientes; no una por hoja obligatoria ni copia de Fechas de Pago, obligación, aplicación o apunte.

#### RectificacionEconomica.limites_conservacion

> Límites conocidos de conservación o recuperación que deben comunicarse sin anunciar registro completo si afectan a una exigencia imprescindible.

#### RectificacionEconomica.incidencias

> Incidencias conocidas del episodio y su tratamiento. No sustituyen un efecto determinado o autorizan sobrescribir antecedentes.

#### RectificacionEconomica.enlaces

> Enlaces pertinentes al episodio mediante el mecanismo transversal de Enlace. No sustituyen Documento, participantes, antecedentes o comprobación de autenticidad.

#### RectificacionEconomica.observaciones

> Anotaciones complementarias sin autoridad para modificar identidad, importe, participantes, modalidad, efectos o hechos anteriores. Su mantenimiento no es una rectificación económica por sí mismo.

#### RectificacionEconomica.created_at

> Instante técnico de creación del registro, asignado por el sistema al conservarlo. No sustituye la Fecha funcional del hecho, la de efectividad o el histórico económico.

### 2.7. RectificacionEconomicaEfecto

**Paquete propietario:** Economia.

> Representa una consecuencia determinada de una RectificacionEconomica sobre exactamente un destino económico y una dimensión, con sentido, magnitud o condición y alcance propios. Distingue exigencia y satisfacción de obligación, disponibilidad de Pago, aplicación e incidencia contable sin sumar dimensiones como operaciones distintas. Su identidad permite conservar efectos parciales o episodios diferentes sin sobrescribir antecedentes.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| contexto_efecto | string | 1 | — | ReadOnly |
| importe | decimal | 0..1 | — | ReadOnly |
| moneda | string | 0..1 | — | ReadOnly |
| condicion_efecto | string | 0..1 | — | ReadOnly |
| referencia_parte | string | 0..1 | — | ReadOnly |
| alcance_efecto | string | 1 | — | ReadOnly |
| referencia_regla | string | 1 | — | ReadOnly |
| referencia_condiciones | string | 1 | — | ReadOnly |
| referencia_fuente | string | 1 | — | ReadOnly |
| fundamento_efecto | string | 1 | — | ReadOnly |
| contexto_correspondencia | string | 0..1 | — | ReadOnly |
| limites_conservacion | string | 0..1 | — | ReadOnly |
| incidencias | string | 0..1 | — | ReadOnly |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| created_at | datetime | 1 | — | ReadOnly |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### RectificacionEconomicaEfecto.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### RectificacionEconomicaEfecto.contexto_efecto

> Contexto y finalidad de esta consecuencia dentro de la rectificación. No sustituye la relación con su rectificación, su destino, dimensión o sentido.

#### RectificacionEconomicaEfecto.importe

> Magnitud conocida de este efecto en su dimensión y alcance. Es exigible cuando la regla requiere efecto cuantitativo; ausencia no significa cero ni permite calcular disponibilidad o satisfacción indeterminadas.

#### RectificacionEconomicaEfecto.moneda

> Moneda de la magnitud del efecto, obligatoria cuando hay importe. No se hereda automáticamente de la cabecera ni permite sumar monedas incompatibles.

#### RectificacionEconomicaEfecto.condicion_efecto

> Condición económica determinada admitida por la regla cuando no procede una magnitud numérica. No reemplaza un importe imprescindible desconocido ni habilita un cálculo cuantitativo sin datos suficientes.

#### RectificacionEconomicaEfecto.referencia_parte

> Referencia verificable a la parte, efecto o episodio concreto del destino al que se aplica la consecuencia cuando no basta su identidad global. No escoger por proximidad temporal o mayor identificador.

#### RectificacionEconomicaEfecto.alcance_efecto

> Alcance preciso de la consecuencia respecto del destino y su dimensión. Distingue lo afectado de lo meramente relacionado; no atribuye automáticamente todo el importe de cabecera.

#### RectificacionEconomicaEfecto.referencia_regla

> Referencia recuperable a la regla que determina compatibilidad, sentido y consecuencia. Sin regla suficiente no se infiere signo, anulación, satisfacción o liberación de disponibilidad.

#### RectificacionEconomicaEfecto.referencia_condiciones

> Condiciones efectivas de aplicación de este efecto, conservadas con contexto suficiente para reconstruir su interpretación sin usar valores actuales distintos.

#### RectificacionEconomicaEfecto.referencia_fuente

> Procedencia verificable de los datos de esta consecuencia y sus magnitudes o condición. No acredita por sí sola la realización del hecho de cabecera.

#### RectificacionEconomicaEfecto.fundamento_efecto

> Fundamento de que destino, dimensión, sentido, magnitud o condición y alcance son suficientes y compatibles para conservar este efecto sin duplicar una consecuencia ya registrada.

#### RectificacionEconomicaEfecto.contexto_correspondencia

> Correspondencia con otras representaciones del mismo efecto cuando sea necesaria para evitar doble cómputo. No sumar cabecera, efecto y apunte como tres hechos independientes.

#### RectificacionEconomicaEfecto.limites_conservacion

> Límites conocidos de recuperación de esta consecuencia, sin convertir incertidumbre en efecto cero o totalidad fundada.

#### RectificacionEconomicaEfecto.incidencias

> Incidencias de esta consecuencia y tratamiento conocido. No suplen destino, regla o magnitud imprescindibles.

#### RectificacionEconomicaEfecto.enlaces

> Enlaces de respaldo de esta consecuencia mediante Enlace, sin sustituir sus relaciones económicas ni la evidencia exigible del episodio.

#### RectificacionEconomicaEfecto.observaciones

> Anotaciones complementarias del efecto. Su modificación no cambia destino, dimensión, sentido, importe o alcance económico.

#### RectificacionEconomicaEfecto.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

## 3. Asociaciones

Cada multiplicidad corresponde a la clase junto a su extremo. Los nombres breves se identifican también por sus extremos para distinguir las asociaciones homónimas.

### 3.1. obligacionesAlumno — AlumnoActa / ObligacionEconomica

**Propietario:** Actas.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| AlumnoActa | alumno_acta | 0..1 |
| ObligacionEconomica | obligaciones_economicas | 0..* |

> Relaciona una ObligacionEconomica con el contexto económico de AlumnoActa al que pertenece cuando corresponda. Un AlumnoActa puede disponer de cero o múltiples ObligacionEconomica y cada ObligacionEconomica puede pertenecer a cero o un AlumnoActa. La asociación expresa contexto económico y no determina por sí sola el origen concreto, el obligado ni el beneficiario de la obligación. La ausencia de AlumnoActa permite conservar obligaciones económicas originadas en otros contextos del dominio.

### 3.2. obligacionAplicada — ObligacionEconomica / PagoObligacion

**Propietario:** Economia.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| ObligacionEconomica | obligacion | 1 |
| PagoObligacion | aplicaciones_pago | 0..* |

> Relaciona cada PagoObligacion con exactamente una ObligacionEconomica. Una ObligacionEconomica puede no disponer todavía de aplicaciones o disponer de cero o múltiples PagoObligacion procedentes de uno o varios Pagos. La existencia de una aplicación no implica por sí sola satisfacción completa de la obligación.

### 3.3. conceptoObligacion — ObligacionEconomica / Tipo

**Propietario:** Economia.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| ObligacionEconomica | obligaciones_por_concepto | 0..* |
| Tipo | concepto_obligacion | 1 |

> Clasifica el concepto principal de la obligación mediante exactamente un Tipo. Distingue precio del curso, tasa oficial y otros conceptos admitidos sin deducir ingreso interno, destinatario, importe o satisfacción por seleccionar una hoja. Usos 414000. Padres explícitos: 414000 bajo 400. Opciones iniciales: 4140000001 precio_curso; 4140000002 practicas; 4140000003 actividad_adicional; 4140000004 documentacion; 4140000005 material; 4140000006 servicios; 4140000007 tasa_oficial; 4140000008 examen; 4140000009 otro_concepto_justificado. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta operaciones ni sustituye hechos históricos.

### 3.4. destinoEfectoObligacionEconomica — ObligacionEconomica / RectificacionEconomicaEfecto

**Propietario:** Economia.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| ObligacionEconomica | obligacion_destino | 0..1 |
| RectificacionEconomicaEfecto | efectos_rectificacion | 0..* |

> Relaciona un RectificacionEconomicaEfecto con cero o un ObligacionEconomica como destino, compatible con la dimensión exigencia_obligacion o satisfaccion_obligacion. Un ObligacionEconomica puede recibir cero o múltiples efectos. Las cuatro asociaciones de destino forman una restricción conjunta: exactamente un destino informado por efecto. No FK escalar adicional, referencia de clase por Tipo o selección automática del destino desde la cabecera.

### 3.5. pagoAplicado — Pago / PagoObligacion

**Propietario:** Economia.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Pago | pago | 1 |
| PagoObligacion | aplicaciones_obligaciones | 0..* |

> Relaciona cada PagoObligacion con exactamente un Pago. Un Pago puede existir sin aplicaciones a obligaciones o disponer de cero o múltiples PagoObligacion cuando deba distribuirse total o parcialmente. La ausencia de PagoObligacion no invalida por sí sola la existencia del Pago y permite conservar Pagos admitidos funcionalmente sin ObligacionEconomica previa.

### 3.6. destinoEfectoPago — Pago / RectificacionEconomicaEfecto

**Propietario:** Economia.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Pago | pago_destino | 0..1 |
| RectificacionEconomicaEfecto | efectos_rectificacion | 0..* |

> Relaciona un RectificacionEconomicaEfecto con cero o un Pago como destino, compatible con la dimensión disponibilidad_pago. Un Pago puede recibir cero o múltiples efectos. Las cuatro asociaciones de destino forman una restricción conjunta: exactamente un destino informado por efecto. No FK escalar adicional, referencia de clase por Tipo o selección automática del destino desde la cabecera.

### 3.7. destinoEfectoPagoObligacion — PagoObligacion / RectificacionEconomicaEfecto

**Propietario:** Economia.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| PagoObligacion | aplicacion_destino | 0..1 |
| RectificacionEconomicaEfecto | efectos_rectificacion | 0..* |

> Relaciona un RectificacionEconomicaEfecto con cero o un PagoObligacion como destino, compatible con la dimensión aplicacion_pago. Un PagoObligacion puede recibir cero o múltiples efectos. Las cuatro asociaciones de destino forman una restricción conjunta: exactamente un destino informado por efecto. No FK escalar adicional, referencia de clase por Tipo o selección automática del destino desde la cabecera.

### 3.8. causantesApunte — ApunteContable / ApunteCausante

**Propietario:** Economia.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| ApunteContable | apunte_contable | 1 |
| ApunteCausante | causantes | 1..* |

> Relaciona un ApunteContable con los elementos o participaciones del dominio que explican directamente su origen, finalidad, imputación o contexto económico relevante. Cada ApunteCausante pertenece a exactamente un ApunteContable y todo ApunteContable debe disponer de uno o múltiples ApunteCausante. La existencia de varios causantes permite conservar varias dimensiones de consulta y análisis sin duplicar el ApunteContable; cuando existan varios, exactamente uno deberá identificar la función principal conforme a las reglas de negocio.

### 3.9. estadoApunte — ApunteContable / Tipo

**Propietario:** Economia.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| ApunteContable | apuntes_por_estado | 0..* |
| Tipo | estado_apunte | 0..1 |

> Clasifica opcionalmente la situación propia del apunte interno. Pendiente, confirmado, conciliado o anulado expresan seguimiento conforme a sus hechos; no equivalen a obligación satisfecha, Pago validado o borrado histórico. Usos 410300. Padres explícitos: 410300 bajo 400. Opciones iniciales: 4103000001 pendiente; 4103000002 confirmado; 4103000003 conciliado; 4103000004 anulado. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta operaciones ni sustituye hechos históricos.

### 3.10. destinoEfectoApunteContable — ApunteContable / RectificacionEconomicaEfecto

**Propietario:** Economia.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| ApunteContable | apunte_destino | 0..1 |
| RectificacionEconomicaEfecto | efectos_rectificacion | 0..* |

> Relaciona un RectificacionEconomicaEfecto con cero o un ApunteContable como destino, compatible con la dimensión incidencia_contable. Un ApunteContable puede recibir cero o múltiples efectos. Las cuatro asociaciones de destino forman una restricción conjunta: exactamente un destino informado por efecto. No FK escalar adicional, referencia de clase por Tipo o selección automática del destino desde la cabecera.

### 3.11. efectosRectificacion — RectificacionEconomica / RectificacionEconomicaEfecto

**Propietario:** Economia.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| RectificacionEconomica | rectificacion | 1 |
| RectificacionEconomicaEfecto | efectos | 1..* |

> Relaciona cada RectificacionEconomica válida con uno o más RectificacionEconomicaEfecto propios. Cada efecto pertenece exactamente a una rectificación. No exige efectos en todas las dimensiones ni permite eliminar efectos consolidados por composición; sin agregación o composición.

### 3.12. apunteRectificacion — RectificacionEconomica / ApunteContable

**Propietario:** Economia.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| RectificacionEconomica | rectificacion_correspondiente | 0..1 |
| ApunteContable | apunte_correspondiente | 0..1 |

> Relaciona la rectificación con cero o un ApunteContable del mismo hecho en la unidad de CU-027–029. El ajuste interno exige uno; devolución y compensación sólo cuando corresponde consecuencia interna. Un apunte tiene cero o una rectificación correspondiente. No confundir este movimiento con el antecedente afectado ni compartirlo entre episodios independientes.

### 3.13. antecedentesRectificacion — RectificacionEconomica / RectificacionEconomica

**Propietario:** Economia.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| RectificacionEconomica | rectificaciones_posteriores | 0..* |
| RectificacionEconomica | antecedentes_rectificacion | 0..* |

> Relaciona una nueva RectificacionEconomica con cero o múltiples rectificaciones anteriores pertinentes. Una rectificación anterior puede tener varias posteriores legítimas, con partes o episodios distintos. No vínculo consigo misma ni ciclos causales, sobrescritura o elección automática de la última. Esta autorrelación no sustituye los otros antecedentes económicos exigibles.

### 3.14. modalidadRectificacion — RectificacionEconomica / Tipo

**Propietario:** Economia.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| RectificacionEconomica | rectificaciones_por_modalidad | 0..* |
| Tipo | modalidad | 1 |

> Relaciona cada RectificacionEconomica con exactamente un Tipo para su modalidad, y cada Tipo con cero o múltiples registros en ese uso. Uso 415000 bajo 400: 4150000001 ajuste_interno; 4150000002 devolucion_realizada; 4150000003 compensacion. Agrupador no seleccionable ni valor por defecto. La clasificación no crea hechos, destino, autorización o efecto económico por elegir una hoja.

### 3.15. dimensionEfecto — RectificacionEconomicaEfecto / Tipo

**Propietario:** Economia.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| RectificacionEconomicaEfecto | efectos_por_dimension | 0..* |
| Tipo | dimension | 1 |

> Relaciona cada RectificacionEconomicaEfecto con exactamente un Tipo para su dimension, y cada Tipo con cero o múltiples registros en ese uso. Uso 415100 bajo 400: 4151000001 exigencia_obligacion; 4151000002 satisfaccion_obligacion; 4151000003 disponibilidad_pago; 4151000004 aplicacion_pago; 4151000005 incidencia_contable. Agrupador no seleccionable ni valor por defecto. La clasificación no crea hechos, destino, autorización o efecto económico por elegir una hoja.

### 3.16. sentidoEfecto — RectificacionEconomicaEfecto / Tipo

**Propietario:** Economia.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| RectificacionEconomicaEfecto | efectos_por_sentido | 0..* |
| Tipo | sentido | 1 |

> Relaciona cada RectificacionEconomicaEfecto con exactamente un Tipo para su sentido, y cada Tipo con cero o múltiples registros en ese uso. Uso 415200 bajo 400: 4152000001 aumenta; 4152000002 reduce. Agrupador no seleccionable ni valor por defecto. La clasificación no crea hechos, destino, autorización o efecto económico por elegir una hoja.

### 3.17. naturalezaApunte — Tipo / ApunteContable

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | naturaleza_apunte | 1 |
| ApunteContable | apuntes_por_naturaleza | 0..* |

> Relaciona cada ApunteContable con el Tipo que determina su naturaleza económica principal. Cada ApunteContable debe disponer de exactamente un Tipo como naturalezaApunte y un Tipo puede clasificar cero o múltiples ApunteContable en esta función. La naturaleza expresa qué clase de movimiento económico representa y permanece diferenciada del concepto económico, de la forma de pago y de la función de sus causantes. Usos 410000. Padres explícitos: 410000 bajo 400. Opciones iniciales: 4100000001 ingreso; 4100000002 gasto; 4100000003 devolucion; 4100000004 traspaso; 4100000005 ajuste; 4100000006 anulacion. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta operaciones ni sustituye hechos históricos.

### 3.18. conceptoEconomico — Tipo / ApunteContable

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | concepto_economico | 1 |
| ApunteContable | apuntes_por_concepto | 0..* |

> Relaciona cada ApunteContable con el Tipo que determina su concepto económico principal. Cada ApunteContable debe disponer de exactamente un Tipo como conceptoEconomico y un Tipo puede clasificar cero o múltiples ApunteContable en esta función. El concepto expresa a qué responde económicamente el apunte y permanece diferenciado de naturalezaApunte aunque ambas dimensiones utilicen la misma jerarquía general de Tipo. Usos 410100, 410101, 410102, 410103, 410104, 410105. Padres explícitos: 410100 bajo 400, 410101 bajo 400, 410102 bajo 400, 410103 bajo 400, 410104 bajo 400, 410105 bajo 400. Opciones iniciales: 4101000001 matricula; 4101000002 material; 4101000003 examen; 4101000004 titulo; 4101000005 renovacion; 4101000006 practicas_extra; 4101000007 otros_ingresos; 4101010001 pago_instructor; 4101010002 mantenimiento_buque; 4101010003 combustible; 4101010004 seguro; 4101010005 material_didactico; 4101010006 alquiler; 4101010007 servicios_luz_agua; 4101010008 impuestos; 4101010009 otros_gastos; 4101020001 error; 4101030001 normal; 4101040001 error; 4101050001 error. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta operaciones ni sustituye hechos históricos.

### 3.19. funcionCausante — Tipo / ApunteCausante

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | funcion_causante | 1 |
| ApunteCausante | causantes_por_funcion | 0..* |

> Relaciona cada ApunteCausante con el Tipo que determina la función que desempeña respecto de su ApunteContable. Cada ApunteCausante debe disponer de exactamente un Tipo como funcionCausante y un Tipo puede clasificar cero o múltiples ApunteCausante. La clasificación puede expresar funciones como principal, imputación, recurso, contexto u otras admitidas por la rama correspondiente sin convertirlas en clases independientes. Cuando un ApunteContable disponga de varios causantes, exactamente uno deberá asumir la función principal conforme a las reglas de negocio. Usos 413200. Padres explícitos: 413200 bajo 400. Opciones iniciales: 4132000001 pagador; 4132000002 beneficiario; 4132000003 origen; 4132000004 destino; 4132000005 responsable; 4132000006 relacionado; 4132000007 principal; 4132000008 secundario; 4132000009 imputacion; 4132000010 recurso; 4132000011 contexto. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta operaciones ni sustituye hechos históricos. Con varios causantes, exactamente uno conserva principal 4132000007; los restantes asumen otras funciones admitidas. No booleano es_principal o tipoCausante paralelo.

### 3.20. motivo — Tipo / ApunteCausante

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | motivo | 0..1 |
| ApunteCausante | causantes_por_motivo | 0..* |

> Relaciona un ApunteCausante con el Tipo que clasifica el motivo estructurado de su incorporación cuando resulte necesario. Cada ApunteCausante puede disponer de cero o un motivo y un Tipo puede clasificar cero o múltiples motivos de causante. El motivo explica por qué se relaciona el causante y permanece diferenciado de funcionCausante, que expresa el papel desempeñado respecto del ApunteContable. Usos 413100. Padres explícitos: 413100 bajo 400. Opciones iniciales: 4131000001 pago_matricula; 4131000002 pago_practicas; 4131000003 pago_examen; 4131000004 expedicion_titulo; 4131000005 devolucion; 4131000006 reparto_docencia; 4131000007 mantenimiento_buque; 4131000008 alquiler_instalacion; 4131000009 ajuste_contable. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta operaciones ni sustituye hechos históricos.

### 3.21. formaPago — Tipo / Pago

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | forma_pago | 0..1 |
| Pago | pagos_por_forma | 0..* |

> Relaciona un Pago con el Tipo que identifica su forma o medio de pago cuando se conozca y resulte aplicable. Cada Pago puede disponer de cero o una formaPago y un Tipo puede clasificar cero o múltiples Pagos en esta función. La forma de pago expresa cómo se realizó el hecho Pago y no se confunde con la naturaleza o concepto de un ApunteContable que pudiera relacionarse con él. Usos 410200. Padres explícitos: 410200 bajo 400. Opciones iniciales: 4102000001 efectivo; 4102000002 transferencia; 4102000003 tarjeta; 4102000004 bizum; 4102000005 domiciliacion. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta operaciones ni sustituye hechos históricos. La referencia histórica 4102000006 exento queda fuera del uso de forma de Pago: exención o no exigencia requiere su fundamento y no fabrica entrega de dinero.

### 3.22. estadoValidacion — Tipo / Pago

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | estado_validacion | 0..1 |
| Pago | pagos_por_validacion | 0..* |

> Relaciona un Pago con el Tipo que determina su estado de validación vigente cuando dicha validación resulte aplicable. Cada Pago puede disponer de cero o un estadoValidacion y un Tipo puede clasificar cero o múltiples Pagos. El estado de validación del Pago permanece diferenciado del estado de ObligacionEconomica y de la situación económica agregada; su valor vigente no debe destruir los hechos históricos necesarios para reconstruir validaciones o cambios anteriores. Usos 200025. Padres explícitos: 200025 bajo 200. Opciones iniciales: 2000250001 pendiente; 2000250002 validado; 2000250003 no_validado; 2000250004 indeterminado. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta operaciones ni sustituye hechos históricos.

### 3.23. estadoObligacion — Tipo / ObligacionEconomica

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | estado_obligacion | 1 |
| ObligacionEconomica | obligaciones_por_estado | 0..* |

> Relaciona cada ObligacionEconomica con el Tipo que determina su estado vigente. Cada ObligacionEconomica debe disponer de exactamente un Tipo como estadoObligacion y un Tipo puede clasificar cero o múltiples obligaciones. El estado facilita la interpretación funcional de la obligación, pero no sustituye Pagos, PagoObligacion, ajustes, devoluciones, compensaciones, Fechas ni demás hechos históricos necesarios para justificar o reconstruir la situación alcanzada. Usos 200024. Padres explícitos: 200024 bajo 200. Opciones iniciales: 2000240001 pendiente; 2000240002 parcialmente_satisfecha; 2000240003 satisfecha; 2000240004 ajustada; 2000240005 anulada; 2000240006 no_exigible. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta operaciones ni sustituye hechos históricos.

### 3.24. estadoAplicacion — Tipo / PagoObligacion

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | estado_aplicacion | 0..1 |
| PagoObligacion | aplicaciones_por_estado | 0..* |

> Relaciona una PagoObligacion con el Tipo que determina el estado vigente de la propia aplicación cuando resulte necesario conservarlo. Cada PagoObligacion puede disponer de cero o un estadoAplicacion y un Tipo puede clasificar cero o múltiples aplicaciones. Este estado no representa el grado global de satisfacción de ObligacionEconomica ni la situación económica agregada de AlumnoActa. Usos 200026. Padres explícitos: 200026 bajo 200. Opciones iniciales: 2000260001 aplicada; 2000260002 rectificada. Agrupadores no son valores finales ni Initial value; la etiqueta no ejecuta operaciones ni sustituye hechos históricos.

## 4. Contratos y restricciones

### 4.1. Contratos de cantidades, referencias y trazabilidad

#### Importe, moneda y aplicación

ObligacionEconomica conserva la exigencia; Pago el hecho de entrega/recepción o acreditación; PagoObligacion su distribución; ApunteContable el movimiento interno. Ni una etiqueta pagado, ni un justificante, ni la existencia de apunte demuestran satisfacción total. La exención o no exigencia necesita fundamento: **4102000006 exento no es una forma admisible de Pago en este perfil** y no genera Pago ficticio. Su procedencia histórica se conserva.

Los importes son decimales exactos conceptuales, sin fijar precisión/escala SQL. Pago e importe aplicado son magnitudes positivas cuando determinados; una obligación conocida puede tener importe cero si se fundamenta; los componentes de apunte son magnitudes no negativas con dirección/efecto expresos en contexto_importes y contexto_rectificacion. No usar signo negativo improvisado para devoluciones, gastos o correcciones ni inferir signo universal desde una hoja. No Initial value cero o EUR. Moneda obligatoria para interpretar cantidades; ausencia de importe en obligación/Pago expresa desconocimiento permitido y exige condiciones/acreditación suficientes, sin ejecutar aplicaciones hasta conocer el importe disponible y exigible.

Antes de operaciones de cálculo o aplicación: cerrar representación canónica de moneda, escala y redondeo, dirección/efectos por naturaleza, componentes e impuestos admitidos, validación y política de importes cero, compatibilidad entre concepto y naturaleza y reglas de límites. El UML no implementa cálculos, tributación, facturación, doble partida, conciliación bancaria o transferencia de fondos. Una conversión entre monedas exige representación de origen/destino, criterio, tasa y precisión con hechos recuperables antes de admitirla; esta preparación no crea un subsistema de cambio ni suma monedas distintas.

Para aplicaciones ordinarias de misma moneda, positivas y efectivas, el conjunto de aplicaciones no consume una disponibilidad inexistente del Pago y el destino se valora conforme a su exigencia y reglas aplicables. La admisibilidad y efecto de un posible exceso respecto de la obligación requieren regla suficiente, sin permiso o rechazo universal; véase §4.1.2. No sobreaplicar por guardar filas por separado; determinar conjunto y concurrencia antes de escribir. Devoluciones, ajustes y compensaciones exigen interpretar sus efectos y antecedentes antes de recalcular: no restar automáticamente toda aplicación marcada rectificada ni sumar dos veces el efecto nuevo y el anterior. No se fija unicidad universal Pago–obligación: varios episodios pueden relacionar la misma pareja sin duplicado accidental. Datos preliminares corregibles sólo mientras las reglas lo admitan y no constituyan hecho consolidado.

Importe base, impuestos y total de apunte se conservan como datos conocidos, no tres saldos independientes. contexto_importes explica su base/componentes y coherencia. Un impuesto ausente no equivale a cero; si la operación necesita un total calculado y faltan sus componentes o reglas, debe resolverlos primero. El total conocido no se reconstruye desde configuración fiscal actual. Retribución se vincula a la participación concreta que la justifica mediante causante, no únicamente al Instructor global.

#### Causantes, principalidad y reparto sin doble cómputo

Un apunte tiene uno o más causantes; con varios, exactamente uno tiene funcion_causante principal **4132000007**. Los restantes usan secundario, imputación, recurso, contexto u otras funciones admitidas. Con uno, se interpreta como único causante sin exigir booleano; principal puede utilizarse cuando corresponda. La naturaleza del elemento se conoce desde la referencia controlada pendiente, sin recuperar tipoCausante o es_principal por rutina. Función y motivo son diferentes, y un sujeto puede desempeñar más de una función mediante relaciones contextuales justificadas, sin sumar por ello dinero adicional.

Conservar directamente Acta, ActaPractica, Desplazamiento, Buque, Vehiculo, Remolque, participación, Pago, obligación, Documento, Empresa/Centro u otros causantes admitidos cuando sea necesario, aunque exista ruta indirecta. Un gasto de combustible puede vincular Desplazamiento como principal, Vehiculo como recurso y Acta como imputación; sigue siendo un apunte. No sumar el importe completo por cada enlace ni mezclar unión de contextos con reparto cuantitativo.

porcentaje_distribucion e importe_asociado sólo tienen sentido con base_reparto, contexto_reparto y fundamento suficientes. Cada conjunto identifica una dimensión y base monetaria; distinguir reparto parcial de completo. Porcentaje entre 0 y 100; en un reparto cuantitativo ordinario no superpuesto la suma no supera 100 ni la base, y si se declara completo la cubre según redondeo definido. Cuando se conocen ambos, importe y porcentaje son coherentes con la base. Dos repartos alternativos —p. ej. por Acta y por Centro— no se suman entre sí. Las referencias meramente contextuales no consumen porcentaje. Si se necesita reparto superpuesto o reglas distintas, cerrar su contrato antes del uso. No elegir primer causante por orden de dibujo, principalidad implícita por creación o 100% por defecto.

#### Sujetos, referencias e histórico

Origen, obligado, beneficiario, pagador efectivo, destinatario y causante se distinguen. AlumnoActa es un contexto posible, no sujeto universal; la asociación conserva 0..1 en su extremo. Registrar Pago sin obligación previa es admisible; Pago puede tener cero aplicaciones. Un Pago externo de tasa ante organismo competente no genera ingreso de Empresa ni ApunteContable por defecto. Apunte manual y derivado comparten clase e idénticas exigencias de autorización y trazabilidad.

Una referencia debe poder identificar exactamente el elemento pertinente y su contexto. **Los strings no implementan vínculos heterogéneos controlados.** Antes de operaciones dependientes, cerrar representación, existencia, equivalencia, integridad, ámbito y recuperación suficientes. No usar texto libre como sustituto de una relación que la operación deba validar. Sin superclases SujetoEconomico/CausanteEconomico ni FK polimórfica decidida aquí. Enlace y referencia_documental no duplican Documento ni acreditan autenticidad por sí solos. Un documento externo no se modifica desde el sistema; cambios en su contenido con el mismo enlace no exigen actuación por defecto.

Los estados económicos tienen responsabilidades diferentes: obligación 200024, validación del Pago 200025, aplicación 200026, apunte 410300. La ausencia de validación opcional no equivale a pendiente; no_validado exige resultado negativo conocido, indeterminado expresa incertidumbre y pendiente actuación aún no resuelta. ajustada conserva conocimiento de ajuste sin afirmar saldo; no_exigible requiere fundamento de no exigencia, anulación conserva el hecho anterior. El agregado se determina desde hechos y efectos recuperables, nunca sólo desde etiquetas. No duplicar estado_economico autoritativo en AlumnoActa o Acta.

Las correcciones de hechos consolidados son hechos nuevos con antecedentes, causa, importes y fechas suficientes. Devolución no elimina el Pago original; compensación no crea entrega de dinero ficticia. referencia_antecedente y referencia_historico declaran necesidad de enlace/recuperación, **no implementan por sí solas una cadena de rectificaciones ni todo el histórico**. Fechas, Estado, activo, Enlace y Auditoria tampoco lo sustituyen. Antes de escrituras que rectifiquen o recalculen saldos, cerrar la representación de efectos, antecedentes y episodios —incluido caso externo sin apunte— e integridad/concurrencia suficientes. No es necesario crear preventivamente clases Ajuste/Devolucion/Compensacion, pero no se ejecutan esas operaciones sin contrato y representación completos.

La situación de cobro y la rentabilidad son análisis distintos. Un Acta cobrada puede no ser rentable. Las consultas deben delimitar alcance, periodo y dimensión, evitar repetir apuntes por sus causantes múltiples, distinguir magnitud total de imputada y no mezclar monedas o hechos externos con tesorería interna. Auditoria complementa y su consulta conserva la responsabilidad del Administrador del Sistema, sin concederla por un rol económico contextual.

#### Temporalidad propia, contactos y condiciones superiores

Cuatro colecciones justificadas por DOM-003 §11.7.1 y PRC-015 §§7.24/14.23: ObligacionEconomica 222933, Pago 222934, PagoObligacion 222935, ApunteContable 222936, todas bajo 220. Fechas de vencimiento de obligación, Pago, acreditación, validación, aplicación y registro contable no se heredan. La devolución temporal se asocia al hecho que corresponda; una Fecha de devolución no conserva por sí sola importe, destinatario y vínculo al Pago original. No Fecha nueva en ApunteCausante por analogía; su trazabilidad contextual no exige periodo laboral.

Cada Fecha conserva propietario único, Tipo, naturaleza, precisión, fuente y episodio. No una por hoja obligatoria, unicidad propietario/Tipo, hora inventada o vencimiento deducido de created_at. Distinguir fecha del hecho económico de registro funcional y timestamp técnico; si sólo se conoce la primera no fabricar las otras. Las hojas históricas 222500 se redistribuyen según dueño del hecho y no se ofrecen junto a las nuevas para duplicar el mismo evento.

La información económica no justifica nuevas colecciones Direccion/Email/Telefono o PersonaContacto por analogía. Los medios maestros siguen en Persona u otro propietario admitido, múltiples y clasificados por Tipo; un sujeto económico no se convierte en persona de contacto. Si una operación requiere contacto organizativo, preparar su vínculo completo con puesto/función contextual y referencia a medios de la misma Persona, sin temporalidad laboral obligatoria. El lote inicial de contactos y localización ya está cerrado en sus fuentes responsables; no se amplía por analogía con este contrato económico.

Conservar Configuracion y Normativa efectivamente aplicadas cuando influyeron en la decisión; cambios posteriores no recalculan automáticamente el pasado. Permisos efectivos, circuito interno aplicable, identidad/equivalencia y validaciones deben resolverse antes de escribir. Esta preparación no implementa operaciones, código, proveedores, tablas, índices, impuestos, motor de cálculo ni nuevos procesos por cada hoja del catálogo.

#### 4.1.1. Contrato funcional de ajustes, devoluciones y compensaciones

**Fuentes responsables:** CU-027 — Registrar un ajuste económico interno; CU-028 — Registrar una devolución económica; CU-029 — Registrar una compensación económica, los tres en **1.2 — Consolidado**, §§1–7. Esta precisión traslada sus fronteras al diseño económico; no añade una política de importes, una firma de método o una clase por operación.

| Actuación | Hecho que conserva | Frontera de su efecto |
|---|---|---|
| Ajuste interno — CU-027 | Nuevo ApunteContable con fundamento, importe, Fecha, causantes y antecedentes afectados. | Su propio efecto interno debe ser interpretable antes de registrar. No acredita por sí solo Pago, devolución material, compensación o satisfacción. No exige importe opuesto al antecedente. |
| Devolución — CU-028 | Nuevo hecho de devolución realizada y suficientemente comprobada, total o parcial según reglas, con importe, Fechas, participantes y antecedentes. | Una intención, autorización, saldo a favor o justificante no comprobado no bastan. Registrar no ejecuta una entrega o transferencia ni anula automáticamente una obligación o aplicación. |
| Compensación — CU-029 | Nuevo hecho con qué se compensa, regla/fundamento, motivo, importe, Fechas, efectos y antecedentes. | Las reglas deben admitir esa combinación concreta. La coexistencia de deuda y saldo a favor no autoriza compensación, extinción, Pago o devolución automáticos. |

**Controles antes del registro.** Comprobar autorización efectiva de Gestor para actuación y ámbito, recuperar antecedentes y operaciones previas, y determinar suficiencia, validez, duplicidad, relaciones y conservación de todo el conjunto exigible. Importe, moneda y efecto imprescindible deben ser interpretables conforme a reglas suficientes. Incertidumbre sobre un requisito de la propia operación impide anunciarla como registrada; la incertidumbre posterior de la síntesis global tiene otro alcance.

**Tratamiento interno.** El ajuste de CU-027 exige el nuevo apunte. En CU-028 y CU-029 debe determinarse previamente si procede movimiento interno: si procede, conservar el movimiento correspondiente y sus causantes; si no, conservar el fundamento de esa ausencia. La etiqueta «externo» no justifica por sí sola omitirlo. Un movimiento ya conservado que represente exactamente el mismo hecho no se duplica; un antecedente original distinto no se reutiliza como si fuese la devolución o compensación. No se exige invocar CU-027 como objetivo separado para cada consecuencia interna.

Para estos tres registros, cuando exista movimiento interno, los casos de uso exigen al menos un ApunteCausante y exactamente uno principal. Se utiliza la función principal ya admitida mediante Tipo; no se incorpora booleano, asociación o clase. La exigencia de la operación concreta no convierte en universal una restricción adicional para todos los demás registros económicos del modelo.

**Conservación y consulta posterior.** La corrección válida incorpora un hecho nuevo con identidad y efecto propios y mantiene los antecedentes necesarios sin sobrescribir importes originales. La interpretación conjunta distingue el hecho funcional y su representación contable: no suma ambos como dos devoluciones o compensaciones. Tampoco elimina una aplicación anterior por una etiqueta de estado o por existir una referencia de rectificación. Deben poder recuperarse qué hecho se afectó, qué cambió, por qué, cuándo y en qué alcance; un string, una Fecha o Auditoria aislados no implementan esa cadena.

Tras el registro válido se determina la situación económica desde el conjunto de hechos aplicables. Si la síntesis global sigue limitada, se conserva el nuevo hecho y se comunican efecto conocido y límites; no se inventa saldo completo ni se revierte una operación válida por esa sola limitación. Registro no realizado significa que no se conservó la propuesta como nueva operación del Sistema; en devolución o compensación no niega automáticamente lo ocurrido fuera. No se prescribe rollback, reparación automática o transacción física a partir del orden conceptual.

| Caso de aceptación documental | Resultado exigido |
|---|---|
| Ajuste con antecedentes suficientes y efecto propio determinado | Nuevo apunte con fundamento y relaciones; original conservado. |
| Ajuste cuyo efecto imprescindible no puede determinarse | No registrar para resolverlo después mediante un saldo supuesto. |
| Propuesta que reproduce la misma operación ya conservada | Impedir duplicación; no confundir con una nueva corrección legítima diferente. |
| Devolución sólo autorizada o prevista | No registrarla como devolución realizada. |
| Devolución parcial suficientemente comprobada | Conservar hecho, alcance y antecedentes; no borrar Pago ni deshacer aplicaciones automáticamente. |
| Devolución/compensación con movimiento del mismo hecho ya conservado | Conservar correspondencia sin duplicar el movimiento ni reutilizar un antecedente distinto. |
| Devolución externa sin tratamiento interno determinable | No asumir ausencia de apunte ni anunciar registro completo. |
| Deuda y saldo a favor sin regla que admita compensarlos | No compensación automática ni neto que aparente satisfacción. |
| Nueva compensación tras operaciones previas legítimas | Considerarlas al determinar efecto disponible, sin consumirlo dos veces ni rechazar todo hecho posterior. |
| Operación válida registrada, pero síntesis global indeterminada | Conservar operación y comunicar límites; no saldo ficticio ni reversión automática. |

**Alcance cerrado y pendientes.** Contrato documental compatible y diez casos revisados, sin pruebas de software o cálculo ejecutadas. Antes de implementar siguen pendientes la representación controlada de hechos/efectos y antecedentes —incluido el hecho sin apunte—, reglas monetarias y de límites, integridad, concurrencia y pruebas. No se decide que referencia_antecedente o referencia_historico sean suficientes, ni se crean clases Ajuste, Devolucion o Compensacion preventivamente. No se fija signo negativo, fórmula de resta, prioridad de compensación, conversión, redondeo o tolerancia. Situación académica, cierre del Acta y decisión de viabilidad conservan sus contratos propios.

#### 4.1.2. Contrato de registro y aplicación de Pagos

**Fuentes responsables:** CU-024 — Aplicar un Pago a una ObligacionEconomica; CU-025 — Registrar un Pago; CU-026 — Registrar una ObligacionEconomica, los tres en **1.2 — Consolidado**, §§1–7. Se concretan sus responsabilidades para este perfil sin redefinir sus recorridos ni añadir un método UML.

| Operación | Condiciones y resultado propios |
|---|---|
| Registrar ObligacionEconomica — CU-026 | Origen admitido, participantes, importe o condición económica y Fechas suficientes conforme a reglas. Acta, AlumnoActa o recurso no la generan por su mera existencia. Una condición admitida sin importe numérico no permite sustituir un importe imprescindible desconocido. Conserva AlumnoActa cuando corresponde a esa participación; no lo fuerza en otros contextos admitidos. No crea Pago ni aplicación. |
| Registrar Pago — CU-025 | Identidad del hecho, contexto, datos y situación de comprobación suficientemente determinados. Puede conservarse sin obligación previa cuando esté admitido. Si se permite acreditación pendiente, conserva ese alcance sin convertirlo en Pago acreditado o utilizable para cualquier fin. No crea obligación ficticia ni aplica el Pago. |
| Aplicar Pago — CU-024 | Pago y obligación existentes y recuperables; autorización, compatibilidad, comprobación exigible y cantidades/condiciones suficientes para esa aplicación. Conserva un PagoObligacion entre exactamente un Pago y una obligación; mantiene identidades y antecedentes. No ejecuta transferencia, acreditación especializada o corrección histórica. |

**Consecuencia contable del registro.** Para CU-025 y CU-026 se determina antes de registrar si el hecho exige ApunteContable. Si lo exige, conservar o vincular el movimiento correspondiente al mismo hecho, sus datos y causantes; si no, conservar fundamento de ausencia. No duplicar un movimiento ya conservado ni presumir que todo hecho externo carece de efecto interno. Estos registros exigen al menos un causante y exactamente uno principal cuando hay movimiento, mediante la función de Tipo existente. La aplicación de CU-024 no crea automáticamente otro apunte.

**Valoración de una aplicación.** Recuperar Pago, obligación, aplicaciones previas, acreditación/validación exigible, ajustes, devoluciones, compensaciones y reglas pertinentes. Distinguir obligado, pagador efectivo y destinatario; un tercero puede pagar si la aplicación concreta es admisible. Pago registrado y justificante existente no sustituyen las condiciones de comprobación exigidas para aplicar.

Una actuación de CU-024 conserva una aplicación, no obliga a distribuir todo el Pago en una sesión. El conjunto de aplicaciones del Pago y los hechos de la obligación se valoran conjuntamente para evitar consumo repetido. En el caso ordinario de misma moneda y magnitudes positivas, comprobar el importe disponible efectivamente aplicable y la exigencia del destino con sus efectos previos. No se usa el importe original del Pago como disponible íntegro después de otras aplicaciones, ni el importe nominal de la obligación como pendiente ignorando hechos posteriores.

Distinguir disponibilidad del Pago y exceso respecto de la obligación. No se autoriza consumir disponibilidad inexistente. Un exceso respecto de la exigencia del destino sólo puede interpretarse si una regla responsable define su admisibilidad y efecto; no se presume rechazo o permiso universal ni se transforma de oficio en devolución, compensación, anticipo o nueva obligación. Sin regla o importe imprescindible suficiente, no registrar la aplicación. Monedas incompatibles no se resuelven mediante conversión supuesta.

**Identidad y concurrencia.** Comprobar duplicidad del hecho propuesto con contexto suficiente; no imponer unicidad universal por referencia aislada o pareja Pago–obligación. La misma pareja puede tener episodios legítimos distintos. Antes de conservar, el control del conjunto debe seguir siendo válido frente a otras aplicaciones concurrentes: dos solicitudes no pueden consumir separadamente la misma disponibilidad como si ambas fueran la única. Si el contexto cambió y la validez no puede mantenerse, no anunciar aplicación válida apoyada en la valoración obsoleta. La condición común de confirmación coherente y repetición se concreta en §4.11; estrategia física, transacción/aislamiento, recuperación/reintento y pruebas siguen pendientes antes de ejecución.

**Resultados e histórico.** Registro/aplicación válidos conservan fundamento, contexto y referencias necesarias, con Auditoria complementaria. Una aplicación válida puede coexistir con límites de síntesis global: comunicar alcance conocido sin invalidar automáticamente el hecho registrado ni declarar satisfacción completa. La no realización no crea el hecho propuesto ni reescribe Pago, obligación o aplicaciones anteriores. Correcciones consolidadas siguen §4.1.1, no edición silenciosa de importes ni borrado por cambio de estado. No se cambia situación académica o cierre del Acta por estos registros.

| Caso de aceptación documental | Resultado exigido |
|---|---|
| Pago independiente admitido sin obligación previa | Conservar Pago sin fabricar obligación o aplicación. |
| Acreditación pendiente permitida para registrar, pero insuficiente para aplicar | Conservar alcance del registro; no aplicar por existir el Pago. |
| Obligación con condición no numérica admitida | Registrar sólo si es suficientemente determinada; no aplicación cuantitativa sin datos exigibles. |
| Un Pago distribuido parcialmente entre varias obligaciones | Valorar aplicaciones acumuladas y conservar cada parte, sin consumir todo ni repetir el total por destino. |
| Una obligación atendida mediante varios Pagos | Interpretar conjunto y efectos previos; no satisfacción automática por el último Pago aislado. |
| Dos aplicaciones concurrentes pretenden consumir la misma disponibilidad | No admitir un conjunto incompatible por validar cada propuesta contra un valor anterior aislado. |
| Misma pareja Pago–obligación con otro episodio legítimo | Diferenciarlo de repetición accidental; no unicidad universal de la pareja. |
| Exceso sobre exigencia sin regla suficiente | No registrar ni resolverlo con política automática; distinguirlo de falta de disponibilidad del Pago. |
| Pago externo válido o Pago efectuado por tercero | Comprobar destino y circuito; no ingreso interno ficticio ni identidad obligada entre pagador y obligado. |
| Aplicación válida registrada, síntesis global todavía limitada | Conservar hecho y comunicar alcance/límites; no saldo completo o cambio académico automático. |

Contrato documental compatible y diez casos revisados. Los contratos de referencias, efectos y política monetaria se desarrollan en los apartados técnicos de esta ficha; su realización persistente, controles y pruebas siguen pendientes. No se incorpora enumeración, campo de saldo, unicidad física, clase técnica o algoritmo por este contrato. La aplicación no obliga a invocar CU-025 o CU-026 como pasos incluidos ni cubre acreditación especializada, correcciones o consulta global del Acta.

#### 4.1.3. Contrato lógico de identificación y resolución del causante

**Ámbito y fuentes responsables.** Se concreta `ApunteCausante.referencia_causante` para los registros de §§4.1.1–4.1.2 y las consultas de §§4.2–4.3. DOM-003 §11.7 establece un elemento o participación por relación y admite naturaleza heterogénea; CU-099 1.0 §§3, 6–10 exige resolución controlada, permiso e histórico. DC-025 §16 sirve como precedente de separación entre identidad, admisión y permiso, pero su registro de propietarios de medios de contacto no se aplica a economía. No se modifican los atributos ni su representación conceptual.

**Identidad y función.** Cada ApunteCausante identifica exactamente un concepto del dominio y un elemento concreto de ese concepto, con contexto suficiente para distinguirlo de homónimos y referencias de otros ámbitos. El concepto y la identidad forman una referencia conjunta: un número, nombre, matrícula, descripción o enlace aislado no basta cuando no identifica inequívocamente el elemento. La función económica se clasifica mediante Tipo y pertenece a la relación; no identifica la clase ni el registro. Persona, AlumnoActa y participación del Instructor conservan identidades diferentes aunque correspondan a la misma persona.

**Admisión controlada.** La operación responsable debe declarar qué conceptos y funciones admite en su contexto, con fuente funcional, finalidad, resolución de identidad, ámbito, condiciones de selección ordinaria y recuperación histórica. Estar representado en un diagrama o disponer de identificador no admite automáticamente el concepto. La elección se presenta por nombres funcionales; la resolución obtiene la identidad controlada del elemento seleccionado. No admitir nombres de clases, rutas técnicas o valores libres enviados por el solicitante como autorización suficiente.

| Conceptos respaldados como posibles causantes | Fuente y límite de admisión |
|---|---|
| Acta, AlumnoActa, ActaPractica; ActaInstructor, AlumnoActaInstructor, ActaPracticaInstructor y ActaBuque | DOM-003 §11.7 y perfil vigente. La participación concreta se identifica por su propia identidad; no se sustituye por su Acta, persona o recurso. |
| TituloConvocatoriaExamen y AlumnoActaConvocatoria | DOM-003 §11.7. El contexto de examen no admite indistintamente convocatoria y participación individual. |
| Buque, Vehiculo, Remolque y Desplazamiento | DOM-003 §11.7. Compatibilidad, previsión, asignación o utilización no implican por sí solas imputación de todo el movimiento. |
| Empresa y Centro | DOM-003 §11.7. El contexto organizativo no concede acceso a todos sus movimientos ni convierte a la entidad en pagador o beneficiario. |
| Documento, ObligacionEconomica y Pago | DOM-003 §11.7. Ser justificante o hecho relacionado no transforma su identidad en la de otro concepto ni crea otro movimiento. |
| Persona | CU-099 §3 y necesidad confirmada en §4.2. No sustituye automáticamente AlumnoActa o una participación, ni agrupa todos sus movimientos indirectos sin criterio expreso. |
| Hechos de mantenimiento, estancias u otros conceptos económicamente relevantes | Posibilidad conceptual de DOM-003 §11.7. Antes de admitirlos debe identificarse el concepto concreto y su contrato responsable; esas expresiones no son clases genéricas ni entradas abiertas de resolución. |

La tabla delimita respaldo conceptual, no una matriz universal de conceptos autorizados para todas las operaciones o funciones. Antes de activar cada uso debe estar determinada su admisión concreta. Extender el conjunto requiere la misma justificación y revisión de su contrato; no basta añadir un valor a Tipo ni copiar un registro transversal de otro mecanismo. No se fijan aquí claves técnicas, nombres de tabla, rutas o alias de clases.

| Comprobación lógica | Garantía exigida |
|---|---|
| Propuesta completa | Resolver conjuntamente concepto admitido y elemento concreto. Referencia incompleta, desconocida, inexistente o ambigua impide conservar el vínculo propuesto; no buscar otro concepto con el mismo número o nombre. |
| Existencia y contexto | Verificar existencia, identidad y pertinencia del contexto requerido por la actuación. No presuponer que todas las clases tengan Empresa propietaria o que la accesibilidad por una ruta autorice otras. |
| Permiso | Comprobar actuación, ámbito, elemento y contenido económico. Poder consultar Persona, Buque o Acta no concede todo su detalle económico; reconocer una identidad tampoco acredita permiso. La respuesta al rechazo no revela información protegida. |
| Disponibilidad ordinaria e histórico | Para nuevas relaciones, comprobar las condiciones de selección de la operación. Una consulta histórica autorizada puede resolver una identidad conservada aunque no sea seleccionable ordinariamente; no reactiva el elemento. Baja, cambio de nombre o reorganización no redirigen causantes anteriores a otro elemento. |
| Correspondencia económica | Conservar función, contexto y fundamento suficientes. Ser causante principal, recurso o beneficiario no acredita importe íntegro; reparto y cuantía atribuible siguen §§4.1/4.2. No heredar obligación, pago o aplicación por la sola relación. |
| Equivalencia y repetición | Comparar referencia conjunta, apunte, función, contexto y episodio pertinente. Detectar repetición accidental sin imponer unicidad universal por número, nombre o pareja apunte–elemento. Varias funciones justificadas del mismo elemento pueden coexistir; no multiplican el apunte ni suman repartos alternativos. |
| Conservación y cambios | En un hecho consolidado, corregir una referencia errónea mediante el mecanismo responsable con antecedente y fundamento; no reemplazo silencioso del causante o de su clase. Mantener identidad e histórico recuperables conforme a condiciones de conservación. Auditoria y texto de una descripción no sustituyen esa relación. |
| Integridad del conjunto | Antes de conservar, comprobar que identidad, admisión, permiso y condiciones esenciales siguen válidos junto con los restantes causantes. Si dejan de serlo, no anunciar vínculo válido desde una comprobación obsoleta. La principalidad sigue la regla vigente, sin booleano paralelo. |
| Consulta y fallos de resolución | Distinguir causante identificado, contenido no autorizado e información no recuperable. Un fallo no equivale a ausencia de movimientos ni a importe cero; comunicar sólo alcance permitido y sus límites. La consulta no repara referencias, borra relaciones o crea movimientos de oficio. |

| Caso de aceptación documental | Resultado exigido |
|---|---|
| Acta y Buque tienen el mismo identificador numérico | Resolver por concepto e identidad conjunta; no mezclar extractos. |
| Dos personas o dos recursos tienen el mismo nombre | Exigir selección inequívoca; no escoger la primera coincidencia. |
| Se propone una clase no admitida aunque su elemento exista | Impedir el vínculo; no autorizar por existencia o valor de Tipo. |
| Un causante refiere AlumnoActa y otro Persona de ese alumno | Conservar identidades y funciones diferentes; no sustituir o sumar indiscriminadamente sus movimientos. |
| Apunte relacionado con Acta, práctica y Buque por varias rutas | Recuperar una vez el apunte y explicar relaciones y atribución propias. |
| Mismo elemento con dos funciones justificadas en un apunte | Conservar relaciones pertinentes sin rechazo por unicidad universal ni doble cómputo. |
| Recurso dado de baja después de un movimiento | Mantener referencia e histórico autorizado; no reasignar, borrar o reactivar por la consulta. |
| Referencia histórica no recuperable o sin permiso de detalle | Diferenciar límite y protección; no ausencia fundada, total cero o exposición de datos ajenos. |
| Se detecta que un hecho consolidado apuntó al causante equivocado | Aplicar corrección responsable con antecedente; no sobrescribir la referencia histórica. |
| Cambian condiciones esenciales entre comprobación y conservación | Revalidar el conjunto o impedir conservación; no éxito desde datos obsoletos. |

Diez casos revisados documentalmente, no pruebas de software. Contrato lógico del causante completado con admisión por responsabilidad/operación y función en §4.1.5. Antes de ejecución faltan representación de la referencia, mecanismos de resolución, integridad, concurrencia y pruebas. No se decide persistencia polimórfica, FK, índice, tabla, método o superclase. Origen, obligado y beneficiario de ObligacionEconomica y pagador/destinatario de Pago conservan responsabilidades propias: este contrato no les asigna automáticamente el conjunto de causantes ni resuelve sus referencias específicas.


#### 4.1.4. Contrato lógico de origen y participantes de obligación y Pago

**Fuentes y alcance.** Se concretan las seis referencias vigentes de la tabla siguiente desde DOM-003 §§11.1–11.5.1 y CU-025/CU-026 **1.2 Consolidados**, §§2–6, junto a las fichas de atributos de este perfil. Se mantienen multiplicidades y representación conceptual. La relación con AlumnoActa aporta contexto académico, no la identidad automática del obligado, pagador o destinatario. El contrato de ApunteCausante §4.1.3 conserva su responsabilidad propia.

| Referencia vigente | Multiplicidad | Significado y condición de resolución |
|---|---|---|
| ObligacionEconomica.referencia_origen | 0..1 | Hecho o contexto que origina la obligación cuando exista una referencia concreta aplicable. La ausencia permitida no elimina la exigencia de fundamento, contexto y datos suficientes de CU-026. Si la actuación exige identificar un origen, resolverlo antes de registrar. |
| ObligacionEconomica.referencia_obligado | 1 | Sujeto al que corresponde la obligación en su naturaleza y contexto. Resolver exactamente un sujeto admitido; no asignar automáticamente Persona desde AlumnoActa ni copiar quien paga. |
| ObligacionEconomica.referencia_beneficiario | 1 | Destinatario económico de la obligación. Puede ser un organismo externo; no se identifica automáticamente con Empresa, Centro, Instructor o receptor de cualquier Pago relacionado. |
| Pago.referencia_obligado | 0..1 | Obligado conocido y pertinente en el contexto propio del Pago. Ausencia permitida en registro independiente suficiente; no exige crear una obligación ficticia. No representa una lista de todos los obligados de futuras aplicaciones. |
| Pago.referencia_pagador | 0..1 | Persona, entidad o participante que realiza materialmente el pago según la naturaleza admitida. Puede diferir del obligado. Si no se conoce y las reglas permiten el registro, conservar ese límite; cuando sea imprescindible, resolverlo antes de actuar. |
| Pago.referencia_destinatario | 1 | Destinatario efectivo del Pago o de su acreditación conforme a su naturaleza. La actuación debe determinar qué significa la referencia en ese contexto; quien aporta o verifica un justificante no se convierte por ello en receptor del dinero. |

**Identidad y admisión por responsabilidad.** Cada referencia presente identifica inequívocamente su naturaleza y elemento o sujeto concreto dentro del contexto requerido. Para elementos gestionados, resolver concepto admitido e identidad propia; no elegir por nombre o número aislados. Para destinatarios o sujetos externos, el contexto responsable debe definir identificación verificable y estable, condiciones de admisión, ámbito y recuperación suficientes. No inventar Persona, Empresa o Centro para alojar un organismo externo, ni considerar que una descripción libre implementa esa identificación. La representación de esas identidades externas queda pendiente antes de operaciones que las requieran.

La admisión se define por referencia y operación, con respaldo funcional y finalidad. El conjunto de causantes de §4.1.3 y el registro de propietarios de medios de contacto de DC-025 no autorizan automáticamente sujetos económicos. DOM-003 §11.2 respalda AlumnoActa o Persona como posibles obligados de una tasa según su naturaleza; §11.3 contempla Persona obligada, Centro, Instructor, Empresa u otro tercero autorizado como posibles pagadores. Son posibilidades contextuales, no una matriz cerrada universal ni permiso para todas las combinaciones. Beneficiario y destinatario externo necesitan identificación responsable del organismo competente; no se crea ahora una nueva clase o catálogo para resolverlos.

**Ausencia, incertidumbre e incompatibilidad.** Ausencia en una referencia opcional no significa identidad desconocida de una referencia obligatoria, ni igualdad con otro participante. Si se aporta una referencia opcional inválida, no descartarla silenciosamente para validar la propuesta: resolverla o comunicar impedimento dentro del permiso. Un registro con acreditación pendiente admitida por CU-025 conserva límites de comprobación; no autoriza destinatario indeterminado o datos imprescindibles ausentes. No usar el Usuario que registra, PersonaContacto, documento, medio de contacto, texto «tercero» o Estado como sustituto del sujeto exigido.

**Correspondencias entre obligación, Pago y aplicación.** Comparar referencias con fundamento, naturaleza, alcance y reglas de la aplicación, sin exigir igualdad universal obligado–pagador–beneficiario–destinatario. El pago por un tercero autorizado no cambia quién está obligado. Coincidencia de sujetos tampoco acredita validación, satisfacción o aplicación. Conservar un Pago independiente no genera PagoObligacion; su aplicación posterior identifica las obligaciones concretas mediante sus relaciones propias. Un Pago aplicado a varias obligaciones no reemplaza sus obligados por un único valor del Pago ni introduce una lista de identidades en un atributo singular. Si una combinación exige condiciones adicionales y no están determinadas, no admitirla por mera coincidencia de referencias o por su opcionalidad.

**Circuito, acceso y conservación.** Comprobar existencia o identificación externa verificable, admisión, ámbito, autorización de actuación y contenido, y compatibilidad contextual antes de conservar; revalidar las condiciones esenciales del conjunto. Ser pagador, beneficiario o destinatario no concede permisos de acceso. Un Pago o acreditación externos no son ingreso o caja de Empresa por ese solo hecho; la consecuencia interna sigue §§4.1.1–4.1.2. Los medios de contacto y su uso autorizado conservan sus fuentes maestras, sin nuevas colecciones por ser sujeto económico.

Cambios de nombre, baja o reorganización no redirigen referencias históricas. Diferenciar selección ordinaria de recuperación histórica autorizada. Corregir una identidad de un hecho consolidado requiere el mecanismo responsable con antecedente y fundamento, sin sobrescritura silenciosa. No se afirma aquí un nuevo recorrido de modificación de Pago u obligación. Un fallo de recuperación o permiso limita la respuesta; no acredita inexistencia del sujeto, ausencia de Pago o saldo cero. Auditoria complementa el histórico funcional y no lo sustituye.

| Caso de aceptación documental | Resultado exigido |
|---|---|
| Obligación académica con AlumnoActa identificado | Resolver obligado y beneficiario conforme a naturaleza y reglas; no inferirlos de la asociación académica. |
| Tasa pagada por Centro o Instructor por cuenta de la Persona obligada | Diferenciar obligado y pagador; conservar destinatario competente y efecto real sin ingreso propio ficticio. |
| Obligación sin referencia concreta de origen, pero con fundamento admitido suficiente | Respetar 0..1 y CU-026; no crear un hecho originador artificial. Si el contexto exige identificarlo, impedir hasta resolver. |
| Pago independiente admitido sin obligación previa ni obligado conocido | Conservar información suficiente y destinatario; no crear obligación, aplicación o identidad suplente. |
| Pagador desconocido en contexto que lo exige | No registrar como hecho suficiente por ser opcional en el perfil general. |
| Referencia opcional aportada apunta a sujeto inexistente o no admitido | Resolver o impedir; no borrar el dato silenciosamente ni copiar el sujeto de otra referencia. |
| Organismo externo destinatario de una tasa | Exigir identificación verificable admitida; no fabricar Empresa/Centro ni aceptar el nombre libre como vínculo implementado. |
| Un Pago se propone para varias obligaciones con participantes diferentes | Valorar cada aplicación y el conjunto conforme a reglas; conservar identidades de cada obligación, sin lista en referencia_obligado o rechazo universal por diferencia. |
| Persona que aporta o verifica el justificante coincide con Usuario registrador | No convertirla automáticamente en pagador, obligado o destinatario del dinero. |
| Baja, renombre o error detectado en una referencia histórica | Mantener identidad y recuperación autorizada; corregir mediante mecanismo responsable, sin reasignación silenciosa, borrado o saldo cero. |

Diez casos de consistencia documental revisados; no pruebas ejecutables. Quedan fijadas responsabilidades, multiplicidades y condiciones lógicas comunes de estas referencias. La admisión por responsabilidad/operación y sus límites se completan en §4.1.5. Antes de ejecución siguen pendientes representación y recuperación de identidades internas/externas, controles de equivalencia, integridad, concurrencia y mecanismos técnicos responsables de corrección. No se incorpora clase, asociación, campo, FK, tabla, índice, lista de Tipos, formato polimórfico o algoritmo por este contrato. Los efectos económicos e históricos de ajustes, devoluciones y compensaciones conservan sus dependencias propias.


#### 4.1.5. Matriz de admisión y cierre documental de referencias económicas

**Autoridad y alcance del cierre.** Este apartado completa la admisión lógica de §§4.1.3–4.1.4 para los contextos respaldados por DOM-003 §§11.1–11.7, PRC-015 §§8.1–8.18/8.25–8.36 y CU-024–029, CU-084, CU-098–100 vigentes. La identidad, opcionalidad, permisos y conservación definidos en esos apartados se aplican sin repetirlos. Se distinguen tres decisiones: admitir una naturaleza de referencia, admitir su uso concreto en una operación y disponer de representación técnica capaz de conservarla. Sólo las dos primeras se cierran aquí; no se declara ejecutable el mecanismo.

#### Admisión por responsabilidad y contexto

| Responsabilidad | Naturalezas admitidas en el alcance documentado | Condición concreta de uso |
|---|---|---|
| Origen de obligación de participación académica | Participación concreta de AlumnoActa y hechos de práctica o examen pertinentes, identificados por sus conceptos propios | CU-026 y PRC-015 §§8.1–8.6: conservar el hecho que justifica esa obligación, su contexto y regla. Acta, práctica o convocatoria no sustituyen la participación cuando ésta es el origen. La mera pertenencia no genera obligación. |
| Origen de obligación de retribución, recursos o logística | Participación de Instructor, utilización concreta de recurso, Desplazamiento y traslado entre Actas que produzca la consecuencia | PRC-015 §§8.1/8.5 y DOM-003 §11.8: identificar el hecho concreto conservado y la condición económica que lo vincula. Buque, Vehiculo o Instructor globales pueden ser contexto/causante; su existencia no identifica por sí sola una utilización o trabajo. |
| Obligado de ObligacionEconomica | Persona, participante Alumno o AlumnoActa según la naturaleza de la obligación, Empresa o Centro | PRC-015 §8.7 y DOM-003 §§11.1–11.2: la regla de la obligación determina quién debe satisfacerla. No son alias intercambiables ni una selección automática desde el pagador o la asociación académica. Otro participante necesita extensión justificada del alcance antes de admitirse. |
| Beneficiario de ObligacionEconomica | Empresa, Centro, Instructor, administración u organismo competente, y tercero específicamente identificado por la regla responsable | PRC-015 §8.8: el destinatario económico debe corresponder al concepto exigido. En tasas, organismo competente; en retribuciones, participante al que corresponde recibirlas; en servicios, entidad destinataria establecida por las condiciones. «Tercero» no es una identidad ni autoriza un destinatario arbitrario. |
| Obligado informado en Pago | Las naturalezas de obligado anteriores cuando sean conocidas y pertinentes al Pago | CU-025: opcionalidad y Pago independiente conforme a §4.1.4. Las aplicaciones posteriores conservan sus propias obligaciones; no se crea una referencia colectiva por repetir todos sus obligados. |
| Pagador efectivo de Pago | Persona, Centro, Instructor, Empresa o tercero autorizado concretamente identificado | DOM-003 §11.3 y PRC-015 §8.13: debe ser quien realizó el pago, con soporte suficiente para el registro o comprobación requerida. Actuar por cuenta ajena no transfiere la obligación. La opcionalidad no permite omitirlo cuando la actuación lo exige. |
| Destinatario de Pago | Empresa, Centro, Instructor, administración/organismo o tercero concretamente identificado como receptor en el contexto del hecho | PRC-015 §§8.8/8.14 y CU-025: conservar receptor y significado del registro/acreditación; no inferirlo del beneficiario de una obligación, del Usuario registrador o de quien verifica el justificante. Diferencias relevantes necesitan fundamento, no igualdad o aceptación universal. |
| Causante de ApunteContable | Acta, AlumnoActa, ActaInstructor, AlumnoActaInstructor, ActaPractica, ActaPracticaInstructor, ActaBuque, TituloConvocatoriaExamen, AlumnoActaConvocatoria, Persona, Buque, Vehiculo, Remolque, Desplazamiento, Empresa, Centro, Documento, ObligacionEconomica o Pago | Conjunto inicial respaldado en §4.1.3 y CU-099. Admitir sólo el elemento concreto con relación económica justificada en la actuación. El resto del dominio no se admite por existir o ser alcanzable desde uno de estos conceptos. |

Los términos de proceso «Alumno», «participación», «utilización», «traslado», «administración», «organismo» y «tercero» exigen resolver su identidad funcional concreta; no se convierten en claves de clase, nuevas superclases o registros genéricos. Un hecho de mantenimiento, estancia, utilización o sujeto externo sin representación suficiente no se sustituye por un recurso, una nota libre o una entidad ficticia: queda impedido ese uso hasta disponer de su representación responsable. Esto es una condición técnica de activación del contexto, no una autorización abierta a cualquier concepto.

**Regla de admisión concreta.** La naturaleza debe estar admitida en la fila pertinente; el elemento ha de quedar resuelto e inequívoco; la relación propuesta debe responder a la finalidad y regla de esa operación; y deben satisfacerse contexto, permiso, disponibilidad o recuperación histórica exigibles. Las cuatro condiciones son conjuntas. No basta pertenecer a la lista, tener un Tipo compatible o compartir Empresa. Para nuevos contextos, documentar primero naturaleza, responsabilidad, fuente, identidad y condiciones; revisar esta matriz si cambia el conjunto admitido. No exigir cambios de código por nuevas hojas legítimas de Tipo, ni confundir ampliar una clasificación con admitir una nueva clase referenciada.

#### Admisión por operación y función del causante

| Operación vigente | Referencias que utiliza y límite de su función |
|---|---|
| Registrar ObligacionEconomica — CU-026 | Origen/participantes de la matriz y contexto académico cuando corresponda. Si exige apunte, los causantes explican ese mismo hecho y su atribución; no se vinculan indiscriminadamente todos los recursos o personas del Acta. |
| Registrar Pago — CU-025 | Participantes del Pago y evidencia exigible. La obligación previa no es obligatoria. Si exige apunte, Pago, participantes y contexto pertinentes pueden explicarlo mediante causantes admitidos; no se crea una aplicación por esa trazabilidad. |
| Aplicar Pago — CU-024 | Exactamente el Pago y ObligacionEconomica propios de PagoObligacion, existentes y compatibles, con participantes interpretados en sus hechos. Referencia textual o coincidencia de causantes no sustituye esas asociaciones ni crea otro apunte. |
| Registrar ajuste interno — CU-027 | Antecedentes económicos afectados de la tabla siguiente; nuevo apunte y causantes admitidos que explican la corrección. El antecedente no se reutiliza como si fuera el nuevo ajuste. |
| Registrar devolución realizada — CU-028 | Pago y demás antecedentes realmente necesarios; receptor, importe y realización comprobables conforme a la devolución concreta. No se presume identidad receptor–pagador original–obligado. Si exige apunte, conservar correspondencia y causantes del nuevo hecho; si no, conservar la devolución sin movimiento ficticio. |
| Registrar compensación — CU-029 | Hechos e importes/diferencias que intervienen, antecedentes y regla/acuerdo que admite esa combinación. No compensación entre sujetos o empresas por mera coexistencia. Movimiento y causantes sólo cuando la consecuencia interna lo exige. |
| Síntesis individual y conjunta — CU-084/CU-098 | Hechos y aplicaciones pertinentes a AlumnoActa o Acta, con antecedentes necesarios para interpretar efectos. Recuperación autorizada de referencias históricas no permite registrar otras relaciones ni extender el conjunto a todos los movimientos indirectos. |
| Extracto por elemento — CU-099 | Concepto/elemento admitido, relaciones de ApunteCausante y movimientos pertinentes al alcance. Una identidad puede tener varias funciones sin duplicar el apunte. No agrega por coincidencia de nombres o identificadores. |
| Rentabilidad del Acta — CU-100 | Hechos y atribuciones de ese Acta, con estimaciones y correspondencias identificadas cuando estén disponibles. Referenciar Acta o recurso no justifica importe íntegro; la consulta no crea previsión, reparto, presupuesto o hecho ausente. |

Las funciones existentes de Tipo se admiten por su significado: **pagador** y **beneficiario** requieren ese papel económico determinado; **origen** y **destino**, relación de procedencia/finalidad identificada; **responsable**, responsabilidad contextual acreditada; **recurso**, intervención del recurso concreto; **contexto**, alcance contextual; **imputacion**, atribución con fundamento/base cuando haya cuantía; **relacionado/secundario**, relación pertinente explicada; **principal**, principalidad expresa conforme al contrato de registro. No se seleccionan funciones por clase de forma automática. Un Documento justificativo puede ser relacionado u origen documental fundado; no pasa a ser pagador por tener identidad propia. Principalidad no asigna el cien por cien del importe ni impide otras funciones mediante relaciones distintas justificadas. No se añaden hojas, booleanos o asociaciones por esta matriz.

#### Antecedentes, correspondencias e histórico

| Relación necesaria | Destino lógico admitido y garantía |
|---|---|
| Antecedente de ajuste interno | ApunteContable, Pago, ObligacionEconomica o PagoObligacion afectados cuando sean pertinentes, conforme a CU-027. Identificar qué se corrige o afecta, su fundamento y el nuevo hecho; una relación contextual no afirma que todos sus importes se rectifiquen. |
| Antecedente de devolución | Pago y, cuando sea necesario, obligación, aplicación, apunte o contexto relacionado que permite interpretar qué se devuelve. CU-028 no exige todos simultáneamente. Conservar realización, receptor y datos del nuevo hecho, también sin apunte interno. |
| Antecedente de compensación | Obligaciones, Pagos, aplicaciones, apuntes o hechos concretos que componen la combinación admitida por CU-029. Identificar cada parte y efecto pertinente; una etiqueta o enlace a un Acta no conserva qué importes se compensan. |
| Correspondencia de movimiento interno | ApunteContable que representa exactamente el mismo hecho, cuando pueda vincularse uno ya existente. No confundirlo con un antecedente distinto, repetir su importe como otro movimiento o usarlo para omitir un nuevo ajuste. |
| Histórico de cualquiera de las cinco clases | Hechos, relaciones y episodios propios necesarios para reconstruir su evolución. referencia_historico no convierte un texto en colección estructurada ni sustituye PagoObligacion, ApunteCausante o antecedentes. Un mismo hecho puede afectar a varios destinos sin perder su identidad. |
| Evidencia y referencia documental | Documento o evidencia verificable pertinente al hecho, con procedencia y significado. Cuando sólo exista referencia externa, conservar ese alcance; no acredita autenticidad, validación completa o realización por sí sola. Enlace no equivale automáticamente a Documento. |
| Normativa, Configuracion, condiciones y fuente | Regla, condición y procedencia efectivamente aplicadas con contexto/momento suficientes. Cuando una decisión dependa de una versión o contenido anterior, debe poder recuperarse el que se aplicó; la dirección del elemento vigente no basta si ha cambiado. No recalcular el pasado desde valores actuales. |

Las relaciones de antecedente causal no pueden hacer al nuevo hecho su propio antecedente ni formar un ciclo de dependencia que impida interpretar qué ocurrió antes y qué efecto se añadió. No se prohíben rutas múltiples de consulta o relaciones contextuales recíprocas que no sean antecedentes causales. Varios hechos afectados requieren conservar todas las relaciones imprescindibles; no comprimir una lista de identidades en un nombre o escoger sólo el primero para caber en un atributo. La representación de conjuntos se decidirá en datos sin alterar ahora las multiplicidades del perfil.

Para cada efecto imprescindible debe poder recuperarse **qué hecho actúa, sobre qué hecho o parte, por qué regla, en qué episodio, con qué importe/moneda o condición económica y qué consecuencia produce**. Se separa satisfacción/exigencia de obligaciones, disponibilidad/aplicación de Pago e incidencia en contabilidad interna. No todo enlace consume dinero o modifica las tres dimensiones. Un movimiento interno y su hecho funcional son dos representaciones del mismo efecto cuando así corresponde, no dos cantidades acumulables. Una devolución no deshace automáticamente aplicaciones ni una compensación crea Pago material. Si falta un efecto imprescindible del propio registro, no registrar como completo; si el registro es válido y la síntesis conjunta sigue limitada, conservar el hecho y comunicar el límite conforme a §§4.1.1–4.1.2.

#### Comprobación del bloque y resultado

| Escenario documental | Resultado conforme |
|---|---|
| Inscripción, recurso o participación existe, sin regla económica aplicable | No crear obligación ni admitir relación económica sin fundamento. |
| Obligación de servicio, tasa o retribución | Determinar obligado y destinatario por su condición concreta, sin intercambiarlos con causantes o contactos. |
| Pago de tasa por tercero al organismo competente | Diferenciar participantes y acreditar el alcance real; sin ingreso interno ficticio. |
| Pago independiente y posterior aplicación parcial a varias obligaciones | Conservar identidades y relaciones propias, sin obligación ficticia o lista de obligados en un atributo singular. |
| Documento propuesto como pagador por estar admitido entre causantes | Rechazar ese uso incompatible; la admisión del concepto no habilita todas las funciones. |
| Mismo apunte llega al Acta por práctica, recurso y participación | Un movimiento; interpretar relaciones y cuantía atribuible sin repetir importe. |
| Ajuste afecta a Pago, obligación y aplicación | Conservar destinos pertinentes y efecto propio; no reemplazar antecedentes ni suponer igual efecto en todas las dimensiones. |
| Devolución externa realizada sin apunte exigible | Conservar nuevo hecho, receptor, realización y antecedente; no representar toda la devolución sólo con ApunteContable o Auditoria. |
| Dos cantidades a favor y en contra sin regla de compensación | No admitir compensación automática ni extinción por coincidencia numérica. |
| Nuevo hecho apunta a sí mismo o cierra un ciclo causal | Impedir esa referencia de antecedente, sin confundirla con rutas contextuales múltiples. |
| Mismo hecho ya contabilizado frente a otro ajuste legítimo posterior | Vincular sin duplicar el primero; el nuevo ajuste distinto conserva identidad y movimiento propios cuando corresponde. |
| Configuración vigente cambió desde el registro | Recuperar condición aplicada; si no es posible, expresar límite y no reconstruirla desde el valor actual. |
| Baja o renombre de participante, o permiso de detalle retirado | Conservar identidad e histórico; resolver sólo contenido autorizado, sin reasignación ni ausencia fundada ficticia. |
| Dos propuestas concurrentes se apoyan en relaciones o disponibilidad obsoletas | Mantener integridad del conjunto o impedir conservación; no anunciar ambos hechos como válidos desde comprobaciones aisladas. |

**Resultado del cierre.** Admisión lógica y contratos documentales de referencias completados para las operaciones y contextos aquí identificados. Catorce escenarios revisados documentalmente; se conservan los veinte casos específicos de §§4.1.3–4.1.4 y los contratos funcionales previos. No se necesitan modificaciones de clases, atributos, asociaciones, multiplicidades, Tipos o Documentation en Visual Paradigm.

Antes de ejecutar siguen siendo necesarias la representación de identidades internas/externas y conjuntos de antecedentes, almacenamiento y recuperación de episodios/efectos —incluidos hechos sin apunte—, condiciones históricas aplicadas, controles de integridad/concurrencia y pruebas. Precisión, moneda, redondeo, reglas de reparto y representación/versionado de estimaciones conservan sus contratos técnicos propios. Este cierre no acredita un mecanismo ejecutable, cálculos probados o un diseño de datos terminado; tampoco deja abierta una admisión libre de clases o sujetos para suplir esas decisiones.


#### 4.1.6. Rectificaciones y efectos por destino — ampliación lógica requerida

#### Responsabilidad de la rectificación

| Concepto actual | Qué conserva | Qué no puede asumir como sustituto de la rectificación |
|---|---|---|
| ObligacionEconomica | Exigencia y contexto propios | Una devolución no modifica silenciosamente su importe ni se conserva sólo con su Estado. |
| Pago | Hecho de pago o acreditación | Una devolución no reemplaza el Pago original; una compensación no crea entrega material ficticia. |
| PagoObligacion | Una aplicación entre un Pago y una obligación | No representa cualquier rectificación o devolución ni se crea para guardar una compensación sin Pago. |
| ApunteContable | Movimiento del circuito interno | No conserva por sí solo el nuevo hecho externo cuando no corresponde movimiento interno. |
| ApunteCausante | Relación contextual de un apunte con un elemento | Depende de un apunte; su importe asociado no representa automáticamente un efecto sobre disponibilidad o exigencia. |

El perfil incluye dos conceptos propios: **RectificacionEconomica** y **RectificacionEconomicaEfecto**. El primero identifica el nuevo hecho de ajuste, devolución realizada o compensación; el segundo conserva cada consecuencia determinada sobre un destino y dimensión. No son superclases de las cinco clases actuales, ni una clase diferente por cada modalidad. No se reutiliza ApunteContable para fabricar contabilidad interna de un hecho externo. Los perfiles y asociaciones se documentan en §§2–3.

#### Responsabilidades e información exigible

| Concepto previsto | Información funcional que debe conservar |
|---|---|
| RectificacionEconomica | Identidad propia del episodio; modalidad admitida de ajuste, devolución o compensación; motivo y fundamento; importe/moneda o magnitudes exigibles; Fechas funcionales propias; participantes pertinentes con identidad verificable; antecedentes necesarios; regla/condiciones efectivamente aplicadas; realización comprobada cuando corresponda; autor/procedencia y resultado conservado. |
| RectificacionEconomicaEfecto | Identidad propia; rectificación a la que pertenece; exactamente un destino económico concreto; dimensión afectada; sentido y alcance de la consecuencia; importe/moneda o condición determinada; parte/episodio al que se aplica; fundamento y correspondencias necesarias para interpretar el efecto sin duplicarlo. |

La tabla es un contrato de información, no la lista definitiva de atributos, tipos físicos, columnas o formatos. Modalidad, dimensión y sentido se clasifican mediante Tipo; sus usos se documentan en el perfil. Las Fechas reutilizan el mecanismo transversal con admisión propia. No se duplican los medios de contacto, la identidad de participantes o las reglas completas cuando basta una referencia recuperable a lo aplicado.

**Tres dimensiones independientes.** La rectificación puede modificar la exigencia o satisfacción de una obligación, la disponibilidad o aplicación de un Pago, o la interpretación del movimiento interno pertinente. Sólo se conservan las consecuencias realmente determinadas para ese hecho; no se generan tres efectos por defecto. Cada efecto identifica su destino: ObligacionEconomica, Pago, PagoObligacion o ApunteContable, conforme a su dimensión y regla. «Sin efecto en una dimensión» y «efecto desconocido» son situaciones distintas; ninguna se representa inventando un efecto de importe cero.

**Relaciones lógicas previstas.** Una RectificacionEconomica válida tiene uno o más RectificacionEconomicaEfecto; cada efecto pertenece exactamente a una rectificación y tiene exactamente un destino controlado. Puede haber varios efectos hacia el mismo destino cuando dimensión, parte o episodio los distingan; no unicidad universal por pareja rectificación–destino. Los antecedentes pueden ser uno o varios hechos pertinentes, incluidas rectificaciones anteriores cuando expliquen una nueva corrección; no se sustituyen por el destino de un único efecto ni se admiten ciclos causales.

Dentro de la unidad de registro de CU-027–029, la rectificación se corresponde con cero o un ApunteContable: uno exigible para el ajuste interno, y sólo cuando proceda para devolución o compensación. El apunte correspondiente representa ese mismo hecho y no se comparte entre rectificaciones independientes para omitir sus identidades. Un movimiento original distinto puede ser antecedente, pero no el movimiento de la nueva rectificación. Una operación que necesitase varios movimientos independientes queda fuera de esa unidad y requiere su propio contrato, sin forzarla en esta relación.

La referencia al destino y los antecedentes reutilizan las restricciones de identidad, ámbito, permiso e histórico de §§4.1.3–4.1.5, con la admisión específica anterior. Las cinco clases actuales no se convierten en herederas de una nueva clase HechoEconomico. Las referencias heterogéneas y los antecedentes se rigen por los contratos técnicos de este perfil; un string descriptivo aislado no implementa esos vínculos.

#### Interpretación y conservación

El importe de cabecera de la rectificación explica el nuevo hecho; cada efecto explica su incidencia sobre un destino/dimensión. No sumar ambos como cantidades independientes ni sumar efectos de dimensiones distintas para reconstruir un importe total. Un efecto sobre disponibilidad y otro sobre satisfacción pueden expresar consecuencias de un mismo hecho, sin ser dos devoluciones. La regla responsable debe determinar la correspondencia y el cálculo en su moneda y alcance; no se fija todavía fórmula universal, precisión, redondeo o signo físico.

La creación válida conserva la rectificación, todos sus efectos imprescindibles, antecedentes y consecuencia interna exigible o ausencia fundamentada. Una modalidad o Estado elegidos no generan esos hechos. Si el propio efecto imprescindible no puede determinarse o conservarse, no anunciar registro completo. Una síntesis global limitada después de un registro válido conserva el hecho y sus efectos conocidos. Un nuevo episodio corrector explica la variación sin sustituir rectificación, efecto, Pago, aplicación, obligación o apunte consolidados anteriores. Auditoria es complementaria.

**Cobertura histórica.** La consulta debe recuperar hechos y efectos pertinentes al alcance, con su identidad, antecedentes y correspondencias, incluso si no hay apunte o el participante ya no es seleccionable ordinariamente. No sumar hecho, efectos y apunte como tres operaciones. Falta de representación o recuperación histórica no equivale a efecto cero, inexistencia del hecho o ausencia de deuda. Delimitar la parte interpretable y sus límites conforme al contrato de consulta; no completar una historia ausente desde configuración actual.

| Escenario de diseño | Consecuencia para el perfil ampliado |
|---|---|
| Ajuste interno sobre un apunte anterior | Rectificación nueva, efectos determinados y nuevo apunte correspondiente; antecedente intacto. |
| Devolución externa realizada sin efecto interno | Rectificación y efectos propios conservables con cero apuntes; no Pago ficticio ni uso de Auditoria como registro funcional. |
| Compensación admitida entre varios hechos | Una rectificación con efectos por destino y regla suficiente, sin duplicar el total en cada destino. |
| Devolución con consecuencias distintas sobre disponibilidad y aplicación | Expresar sólo las consecuencias fundadas, separadas por dimensión; no deshacer aplicaciones automáticamente. |
| Nuevo episodio corrige parte de una rectificación anterior | Nuevas identidades, referencias a partes/episodios y efectos propios; sin sobrescritura o unicidad universal por destino. |
| Movimiento interno ya representa exactamente la misma rectificación | Vincular su identidad sin duplicar movimiento; no confundirlo con un antecedente original distinto. |
| Historia externa anterior no recuperable | Consulta limitada, sin saldo cero o totalidad ficticia. No ejecutar un registro que necesite ese antecedente imprescindible. |
| Dos registros concurrentes pretenden consumir el mismo efecto disponible | El futuro mecanismo debe controlar el conjunto, no sólo cada efecto aislado; pruebas de concurrencia pendientes. |

### 4.2. Extractos, atribución económica y situación de pago

#### Extractos y atribución económica por elemento — confirmación funcional 2026-11-09

El sistema deberá permitir seleccionar un elemento concreto del dominio —Acta, realización de práctica, Persona, Buque, participación u otro admitido— y consultar sus movimientos relacionados, así como los ingresos y gastos que se le atribuyen. Esta es una finalidad explícita del mecanismo de ApunteCausante y no sólo una nota de trazabilidad.

Cada relación económica debe identificar de forma controlada la clase referenciada y el registro concreto de esa clase. Un ApunteContable puede conservar tantas relaciones como elementos y funciones justificadas intervengan; cada ApunteCausante identifica exactamente un elemento. Debe poder recuperarse tanto el detalle del apunte con todos sus elementos como el conjunto de apuntes desde cada elemento, sin crear asociaciones rígidas hacia todas las clases. La identidad histórica y el contexto deben seguir siendo interpretables aunque el elemento cambie o deje de estar operativo.

La función mediante Tipo distingue principal, pagador, beneficiario, imputación, recurso, contexto y demás funciones admitidas. No confundir la naturaleza de la clase referenciada con la función que cumple. Una comisión es un concepto/hecho económico que debe tener su interpretación propia antes de ofrecerse; no exige una clase por beneficiario ni queda implementada por mencionar ese término.

| Consulta | Información y criterio exigidos |
|---|---|
| Extracto de movimientos relacionados con un elemento | Apuntes identificables, Fechas funcionales pertinentes, naturaleza/concepto, importes y moneda, funciones de relación, antecedentes de corrección y posibilidad de abrir el detalle. Un apunte aparece una vez aunque el elemento intervenga con varias funciones. |
| Ingresos y gastos atribuibles al elemento | Delimitar la responsabilidad económica: totalidad del movimiento cuando corresponda o importe/porcentaje imputado en un conjunto de reparto explícito. Relación contextual no significa ingreso/gasto propio automático. |
| Consulta por función | Distinguir ser beneficiario, pagador, causa, recurso utilizado o contexto; una Persona vinculada como beneficiaria no se convierte automáticamente en pagadora u obligada. |
| Consulta de conjunto —Acta, práctica u otro ámbito— | Explicitar alcance, relaciones directas y hechos incluidos; no sumar dos veces un mismo apunte por figurar en Acta, práctica y recurso o por ser alcanzable por rutas diferentes. |

Los totales requieren periodo, criterio temporal, moneda, alcance, efectos y reglas de reparto suficientes. Si se presentan saldo inicial, movimientos del periodo y saldo final, deben poder justificarse desde hechos recuperables; no generar un saldo a partir de una lista incompleta. No sumar monedas distintas, duplicar el total por cada causante ni reconstruir el pasado desde importes actuales sobrescritos. Los pagos externos conservan su significado sin crear apuntes internos ficticios.

#### Situación de pago de AlumnoActa y del Acta completa — confirmación funcional 2026-11-09

Debe poder consultarse si un AlumnoActa tiene satisfechas sus obligaciones económicas, qué cantidad correspondía satisfacer, qué parte está cubierta, qué importe sigue pendiente y qué diferencias requieren devolución, compensación o ajuste. No basta comprobar existencia de Pago, ApunteContable, justificante o causante. La situación procede de ObligacionEconomica, aplicaciones efectivas PagoObligacion, condiciones y demás hechos económicos aplicables; los estados vigentes ayudan a interpretar sin sustituir la determinación desde hechos.

AlumnoActa identifica la participación de una Persona como Alumno en un Acta concreta. Consultar a la Persona global puede abarcar varios AlumnoActa y contextos, que deben poder distinguirse. La persona obligada y el pagador efectivo pueden ser distintos: el pago de un tercero puede satisfacer la obligación del AlumnoActa cuando exista aplicación válida, sin atribuirle a este la entrega material.

Para el Acta completa, la consulta agrega el detalle de sus AlumnoActa y las demás obligaciones/hechos que pertenezcan al alcance económico definido, conservando acceso al desglose por obligación y aplicación. Hay que distinguir el cobro del precio del curso y conceptos internos de tasas satisfechas a un organismo externo, y separar deudas de alumnos de pagos/gastos que la organización deba a instructores o proveedores. «Acta cobrada» no significa que todo gasto esté pagado ni que resulte rentable. No presentar cobros de Persona, obligación interna de FAVM y pago de tasa externa como una única magnitud de caja.

| Caso que debe poder distinguirse | Lectura de la consulta |
|---|---|
| Una obligación cubierta mediante varios pagos parciales | Mostrar cada aplicación y la cuantía pendiente hasta quedar cubierta conforme a los hechos. |
| Un Pago distribuido entre varias obligaciones | Contar sólo la parte aplicada a cada obligación, conservando el resto disponible o pendiente de atribución cuando corresponda. |
| Pago independiente todavía sin aplicación | Existe el Pago; no dar automáticamente por satisfecha una obligación concreta. |
| Tasa oficial satisfecha externamente | Conservar acreditación y aplicación pertinente; puede estar satisfecha sin apunte interno o ingreso de FAVM. |
| Ajuste, devolución o compensación posterior | Mantener antecedente, cuantía y efecto trazables y determinar la situación resultante sin borrar los hechos originales. |
| AlumnoActa o Acta sin obligaciones exigibles en el alcance | Informar ausencia de deuda exigible; no afirmar que se realizó un pago inexistente. |
| Importes, moneda, aplicaciones o antecedentes esenciales incompletos | Mostrar límites o situación no determinable; no declarar pagado ni inventar importe cero. |

Antes de implementar estas consultas se concretarán fórmulas, signo/dirección y efectos, alcance de obligaciones incluidas, precisión temporal, moneda/redondeo, representación controlada de clase y registro, integridad y conservación de antecedentes/repartos. referencia_causante y otras referencias string no implementan ese mecanismo por sí solas. La necesidad está confirmada y las consultas funcionales de síntesis, extracto y rentabilidad están especificadas en CU-084/098/099/100; la representación técnica y sus controles siguen pendientes antes de ejecución. No se declara cerrado el diseño completo del mecanismo por disponer de atributos.

El perfil consolidado de 129 atributos, 14 asociaciones y 151 textos UML y los cierres de contactos/localización se conservan, sin rehacer elementos. Las especificaciones funcionales no implementan por sí mismas referencias, efectos o controles; resolver sus contratos técnicos antes de cálculo ejecutable.


#### 4.2.1. Contrato de síntesis económica individual

**Fuente responsable: CU-084 — Determinar la situación económica de un AlumnoActa, versión 1.0 Consolidada, §§1–10.** Actor: Gestor autorizado para actuación y ámbito económico. La consulta se inicia sin registrar un movimiento nuevo. Este contrato concreta la síntesis de una participación; no es el contrato de agregación de todo el Acta, ni una fórmula universal de rentabilidad o un método UML ya asignado.

| Parte del contrato | Comprobación o efecto exigido |
|---|---|
| Alcance | Identificar AlumnoActa, contexto, periodo o referencia temporal pertinente y dimensiones económicas consideradas. No seleccionar silenciosamente otra participación o ampliar a Persona, Empresa o todas las Actas. |
| Autorización | Comprobar facultad inicial y alcance de los hechos consultables. Identidad de acceso o papel de Gestor no concede acceso económico universal o consulta de Auditoria. |
| Base interpretable | Recuperar obligaciones, Pagos con la situación de comprobación realmente conservada, aplicaciones PagoObligacion y ajustes/devoluciones/compensaciones aplicables. Valorar cobertura, pertenencia y reglas antes de presentar el conjunto como completo. |
| Componentes | Recorrer unidades funcionales necesarias, por ejemplo obligación con sus hechos relacionados; no una nueva clase o componente persistente por apunte. Interpretar cada una una sola vez con su fundamento. |
| Cobertura de una obligación | Distinguir lo que correspondía satisfacer y los efectos válidos realmente aplicables. Existencia de Pago, justificante, apunte o causante no acredita por sí sola satisfacción; un tercero puede pagar si existe aplicación válida. |
| Pago compartido o sin aplicación | Atribuir a cada obligación sólo su aplicación efectiva, sin repetir el importe íntegro del Pago. La parte no aplicada no cubre una obligación concreta por su mera existencia. |
| Circuito externo | Mantener significado y fundamento de hechos externos; no convertir una tasa satisfecha fuera en ingreso interno o apunte ficticio. La síntesis no ejecuta acreditación de evidencia externa. |
| Coherencia cuantitativa | Interpretar importes y efectos únicamente con moneda, dirección/significado, condiciones y referencia temporal compatibles. No sumar monedas incompatibles, convertir, redondear o tolerar diferencias mediante políticas no definidas. |
| Ajustes e histórico | Interpretar efectos y antecedentes conservados de rectificaciones, compensaciones o devoluciones sin borrar pagos u obligaciones originales. Su mención en un string no acredita cadena histórica recuperable. |
| Síntesis conjunta | Reunir las conclusiones por componente y comprobar cobertura/coherencia global. Una parte fundada no convierte el total en completo. Desconocimiento o fallo de recuperación no equivalen a cero. |
| Revalidación | Comprobar autorización, contexto y vigencia suficiente antes de presentar la respuesta. Si dejan de permitir una respuesta protegida o actual, no comunicarla como autorizada/vigente ni recalcular en bucle por defecto. |
| Conservación | Conservar fundamento, alcance y referencias de hechos realmente exigibles y comprobar esa conservación. Si no hay exigencia adicional, no crear una instantánea o Auditoria universal; si la hay y no se satisface, comunicar ese límite sin éxito íntegro ficticio. |

| Resultado funcional | Alcance de la respuesta |
|---|---|
| Síntesis fundada | Conclusión sustentada por hechos, reglas, ámbito y cobertura suficientes, con fundamento exigible conservado. Puede explicar lo debido, lo cubierto y lo pendiente en las dimensiones realmente interpretables. |
| Síntesis limitada/indeterminada | Parte conocida y límites explícitos de componentes o conjunto; no declarar pagado, deuda cero o situación económica completa sin sustento. |
| Impedimento | No divulgar hechos fuera de autorización ni responder con la síntesis de otro AlumnoActa/contexto. |
| Conservación limitada | Comunicar alcance conocido y obligación de conservación no satisfecha; no borrar hechos válidos ni suponer ausencia de efectos o rollback por esa limitación. |

«Sin obligaciones exigibles en el alcance» requiere base completa y reglas suficientes; no equivale a «se realizó un pago». Un conjunto vacío por recuperación incompleta no justifica esa conclusión. No crear exención, obligación o Pago para completar la consulta. Tampoco convertir la síntesis en un Estado económico editable, nuevo registro obligatorio o condición académica.

No se fija la resta universal «total menos pagado»: parcialidad, aplicaciones, compensaciones, circuitos, moneda y efectos deben estar definidos para las magnitudes que se presenten. El diseño de datos y operaciones debe cerrar esos contratos antes de cálculo ejecutable; esta síntesis no aprueba una política nueva de signos, cambio monetario, redondeo, tolerancia, devolución o aplicación.

| Caso de aceptación | Comportamiento exigido |
|---|---|
| Pago registrado sin aplicación suficiente a la obligación | Mostrar el hecho con su alcance, sin declarar automáticamente satisfecha esa obligación. |
| Un Pago aplicado parcialmente a varias obligaciones | Considerar una vez cada aplicación; no atribuir el total íntegro a cada destino. |
| Pago válido de un tercero | No confundir pagador y obligado; satisfacción depende de aplicación admisible. |
| Tasa satisfecha externamente | Conservar circuito y fundamento; no ingreso interno o apunte nuevo por mostrarla. |
| Parte de obligaciones interpretable y otra materialmente desconocida | Mostrar parte fundada y limitación global; no saldo completo a partir del subconjunto. |
| Monedas, importes o efectos incompatibles/indeterminados | No convertir o agregar sin reglas suficientes; expresar el límite. |
| Ámbito completo sin obligaciones exigibles | Comunicar conclusión justificada del alcance; no Pago o exención ficticios. |
| Conjunto vacío por recuperación insuficiente | No deuda cero ni obligación satisfecha por falta de registros recuperados. |
| Cambio de contexto/autorización antes de responder | No presentar como vigente o autorizada la síntesis preparada fuera del nuevo alcance. |
| Conservación exigible no completada | Comunicar su límite sin alterar retroactivamente hechos válidos o afirmar finalización íntegra. |

Casos revisados como consistencia documental, no pruebas de cálculo o software. La síntesis no crea aplicaciones, pagos, ajustes, devoluciones, compensaciones, movimientos, notificaciones o cambios académicos. El contrato de agregación de Acta y el de rentabilidad conservan objetivos distintos y no se dan por desarrollados por este bloque.

#### 4.2.2. Criterios de agregación económica del Acta

**Base de esta precisión:** necesidad confirmada por el responsable del proyecto en §4.2; separación de cobro y rentabilidad en §§7.9–7.10 y 4.3; PRC-015 — Gestionar Obligaciones Económicas y Pagos, versión 1.2, §§1.5–1.6, 5.3 y 14.6–14.15. CU-084 mantiene exclusivamente la síntesis individual de AlumnoActa: no se amplía su alcance ni se declara cubierto por él el recorrido completo de consulta del Acta. Este apartado cierra los criterios documentales de reunión y atribución, sin asignar un método UML ni fijar fórmulas ejecutables.

| Dimensión | Criterio de agregación |
|---|---|
| Ámbito | Identificar un Acta concreto, Empresa/contexto económico, referencia temporal, finalidad de consulta y cobertura. La pertenencia de una Persona, recurso o práctica a ese Acta no incorpora todos sus movimientos de otros contextos. |
| Participaciones | Recuperar los AlumnoActa pertinentes y sus obligaciones/hechos con identidad y desglose conservados. Una baja o traslado posterior no elimina la participación histórica del alcance que realmente le corresponda. |
| Hechos propios o compartidos | Incluir además obligaciones y hechos atribuibles al Acta aunque no pertenezcan a un AlumnoActa. La sola navegación hacia un Instructor, Buque o proveedor no acredita que todos sus costes correspondan al Acta. |
| Cobro del curso | Delimitar obligaciones a cobrar, aplicaciones y efectos válidos de ese circuito. Mantener separado lo debido por alumnos de lo que la organización debe a instructores, proveedores u otros destinatarios. |
| Circuitos | Presentar diferenciados precio del curso, tasas externas, pagos internos y demás circuitos pertinentes. La tasa externa satisfecha no se convierte en ingreso interno ni se omite de su propio control cuando esté incluida. |
| Identidad de los hechos | Reunir cada ObligacionEconomica, PagoObligacion y ApunteContable una vez en su dimensión, aunque se recupere por AlumnoActa, práctica, recurso y causante directo. Los conceptos no son importes intercambiables sumables entre sí. |
| Pago compartido | Computar sólo las aplicaciones pertinentes al alcance, conservando el Pago de origen. La parte aplicada a otra Acta o todavía no aplicada no cubre automáticamente las obligaciones consultadas. |
| Atribución contable | Distinguir extracto de apuntes relacionados y cuantía atribuible al Acta. Relación contextual o condición de causante principal no demuestra por sí sola imputación íntegra. Usar base y conjunto de reparto explícitos, sin acumular repartos alternativos. |
| Histórico | Interpretar ajustes, devoluciones y compensaciones por su efecto y antecedentes pertinentes. Un traslado no mueve automáticamente pagos, obligaciones o ingresos al destino ni reescribe el origen. |
| Magnitudes | Mantener separados cobro, pago, ingreso, gasto/coste reconocido y previsión. Agrupar sólo magnitudes compatibles en criterio, periodo, moneda y efecto; sin conversión, compensación o redondeo supuestos. |
| Cobertura | Distinguir hechos completos y partes conocidas. Un AlumnoActa indeterminado o una atribución esencial sin resolver limita la conclusión global; no se sustituye por cero ni se oculta tras un total parcial. |
| Detalle y protección | Permitir explicar la composición por obligación, aplicación y hecho atribuible dentro del permiso de consulta. No ampliar autorización para completar el total; declarar el límite de cobertura comunicable sin divulgar detalle restringido. |

**Lectura de la conclusión.** «Acta completamente cobrada» sólo puede afirmarse para un alcance de cobro explícito, suficientemente cubierto y con interpretación fundada de todas sus obligaciones y efectos pertinentes. No se obtiene por mayoría de alumnos, suma de etiquetas de estado o coincidencia de un total de pagos. Una cantidad a devolver en un AlumnoActa no cancela automáticamente la deuda de otro: cualquier compensación necesita el hecho y fundamento correspondientes. Ausencia fundada de obligaciones exigibles se comunica con ese significado, sin afirmar que hubo pagos.

La síntesis individual de §4.2.1 puede aportar desglose, pero reunir sus resultados exige comprobar que no faltan hechos del Acta ni se repiten unidades compartidas. No se suman importes de Pago, aplicaciones y apuntes que representan facetas de un mismo hecho para producir un supuesto total de cobro. La rentabilidad se interpreta conforme a §4.3, con costes e ingresos atribuibles y sus propios criterios; un Acta cobrada puede presentar pérdida y un Acta rentable puede tener cobros pendientes.

| Caso de aceptación documental | Lectura exigida |
|---|---|
| Un Pago cubre obligaciones de alumnos de dos Actas | Cada consulta incorpora sus aplicaciones pertinentes, sin duplicar el total del Pago. |
| Un alumno debe una cantidad y otro tiene importe a devolver | Mostrar ambas situaciones; no declarar cobro completo por compensación aritmética sin fundamento. |
| Un gasto de combustible se relaciona con Acta, práctica, desplazamiento y Buque | Un apunte en el extracto del Acta; cuantía atribuible sustentada, sin cuatro gastos por cuatro rutas. |
| Un recurso presta servicio a varios cursos | No imputar todo su coste a cada Acta por mera relación; mantener reparto y límites conocidos. |
| Todos los alumnos están cubiertos y existe una obligación propia del Acta | Incorporarla al circuito que corresponda; no excluirla por no tener AlumnoActa. |
| Curso cobrado y retribución de Instructor pendiente | Separar cobro del curso y obligación de pago; no afirmar que todo está liquidado o que existe beneficio. |
| Tasa externa acreditada junto con precio interno | Informar cada circuito sin inflar ingresos de Empresa ni caja interna. |
| Traslado posterior de un AlumnoActa | Conservar hechos de origen y destino conforme a su contexto, sin migración automática del dinero. |
| Cobertura parcial o moneda incompatible | Mostrar componentes interpretables y límite del agregado; no total universal ni cero ficticio. |
| Acta sin obligaciones exigibles con cobertura suficiente | Informar ausencia fundada de deuda en el alcance; no inventar Pago o ingreso. |

Diez casos revisados como consistencia documental, conservados. El recorrido funcional, autorización/revalidación, resultados y conservación exigible están definidos en CU-098 1.0 y concretados en §4.2.2.1. Antes de ejecución siguen pendientes efectos, fórmulas, precisión monetaria, representación e integridad y sus pruebas. No nuevas clases, atributos, asociaciones, estados editables, saldos o instantáneas obligatorias; contratos individuales y decisión del Gestor mantienen su alcance propio.

#### 4.2.2.1. Contrato operativo de síntesis conjunta del Acta

**Fuente funcional responsable:** CU-098 — Determinar la situación económica de un Acta, 1.0 Consolidado, §§3, 6–10 y 19; recorrido materialmente contrastado en DA-097, 1.0 Consolidado. Gestor autorizado para actuación y alcance económico. Los criterios y diez casos de §4.2.2 se conservan; este contrato concreta cómo delimitar, interpretar y comunicar la síntesis, sin asignar firma o método UML.

| Parte del contrato | Responsabilidad exigida |
|---|---|
| Inicio y autorización | Solicitud de síntesis de un Acta, con identidad/contexto y referencia inicial interpretables. Comprobar acceso antes de recuperar hechos protegidos; no exigir curso cobrado o síntesis CU-084 previa por AlumnoActa. |
| Delimitación esencial | Resolver Acta y alcance, periodo/dimensiones y contexto pertinentes sin sustituirlos silenciosamente. Falta esencial de identidad o delimitación produce impedimento permitido; base económica parcial produce información con límites. |
| Conjunto y fuentes | Identificar participaciones y hechos propios/compartidos pertinentes. Si el conjunto no puede delimitarse suficientemente, conservar alcance conocido y causas de insuficiencia, sin fabricar unidades o afirmar ausencia de deuda. |
| Unidades y circuitos | Delimitar responsabilidades de interpretación y correspondencias; no una clase por unidad, un apunte por iteración o un circuito universal. Interpretar una vez cada unidad identificada pendiente, con obligaciones, aplicaciones, comprobación realmente conservada de Pagos y demás efectos pertinentes. |
| Interpretación limitada | Incorporar fundamento y cuantía atribuible sólo cuando sean suficientes; en otro caso parte conocida y límite. Propagar toda limitación material a la valoración conjunta, sin convertirla en cero o imputación supuesta. |
| Reunión y cobertura | Comprobar identidad, pertenencia, aplicaciones compartidas, repartos admitidos y compatibilidad; no duplicar hechos por rutas. Un conjunto identificado vacío también requiere valorar cobertura/reglas antes de concluir ausencia fundada de obligaciones exigibles. |
| Síntesis y desglose | Preparar conclusión fundada o información limitada por circuito/alcance, con desglose permitido y referencias. No declarar el curso cobrado por mayoría, total parcial o compensación aritmética entre alumnos sin hecho/fundamento. |
| Revalidación | Comprobar autorización, contexto y vigencia suficiente antes de comunicar. Si dejan de permitir una respuesta actual/protegida, comunicar impedimento sin recálculo automático en bucle. |
| Conservación | Conservar fundamento, alcance, referencias y trazabilidad realmente exigibles y comprobar su cumplimiento. Sin exigencia adicional, no crear registro; si la hay y no se satisface, comunicar el límite sin borrar hechos o suponer rollback. |
| Comunicación | Comunicar síntesis/desglose autorizados o límites/impedimento. Fallo de comunicación no demuestra recepción ni anula conservación válida. No obligación, Pago, aplicación, apunte, Notificacion o cambio académico por consultar. |

| Resultado | Garantía |
|---|---|
| Síntesis conjunta fundada | Cobertura y hechos/reglas suficientes para el alcance comunicado, desglose autorizado y conservación exigible satisfecha. |
| Síntesis limitada/indeterminada | Parte conocida y límites por circuito/conjunto; sin cobro completo, ausencia de deuda o totalidad ficticios. |
| Impedimento | No otra Acta/contexto ni divulgación fuera del acceso permitido. |
| Conservación limitada | Responsabilidad no satisfecha comunicada sin finalización íntegra ficticia, reescritura o creación de hechos. |

| Caso complementario de aceptación documental | Comportamiento exigido |
|---|---|
| El conjunto económico no puede delimitarse aunque el Acta sea identificable | Comunicar base conocida y límites; no fabricar iteraciones, vacío o deuda cero. |
| Una unidad identificada tiene atribución insuficiente y otra es fundada | Conservar ambas con sus diferencias y limitar la conclusión conjunta afectada; no ocultar incertidumbre en un total. |
| El permiso o contexto cambia antes de comunicar | No presentar como vigente/autorizada la respuesta preparada; comunicar sólo impedimento permitido. |
| No existe exigencia adicional de conservación | Responsabilidad satisfecha sin instantánea, Auditoria o registro nuevo por defecto. |
| La conservación exigible no puede completarse | Comunicar ese límite sin modificar hechos económicos válidos o suponer rollback. |

Cinco casos revisados documentalmente, complementarios a los diez de agregación conservados. No pruebas de software o cálculo ejecutadas. Este contrato no fija signos, fórmulas, política de moneda/redondeo, representación controlada de referencias/efectos o controles concurrentes: deben concretarse antes de ejecución. No obliga a invocar CU-084 ni crea include/extend con CU-098; consultar rentabilidad o extracto mantiene fuente y contrato propios.

#### 4.2.3. Contrato de consulta del extracto económico por elemento

**Fuente funcional responsable:** CU-099 — Consultar el extracto económico de un elemento, 1.0 Consolidado, §§3, 6–10 y 19. Recorrido materialmente contrastado en DA-098, 1.0 Consolidado. Actor: Gestor autorizado para actuación, elemento, ámbito y contenido. Los criterios generales de atribución de §4.2 se conservan; este contrato concreta su consulta, sin método o firma UML nuevos.

| Parte del contrato | Responsabilidad exigida |
|---|---|
| Solicitud e identidad | Identificar conjuntamente concepto admitido y elemento concreto, contexto y alcance inicial. Un nombre o identificador numérico aislado no autoriza seleccionar otro concepto/registro. No exigir movimientos existentes o totales calculables para iniciar. |
| Autorización y alcance | Comprobar actuación y ámbito iniciales y después referencia/propuesta concreta. El acceso al elemento no concede todos sus movimientos o relaciones. Distinguir impedimento esencial de información económica insuficiente. |
| Histórico | Cuando identidad histórica y permiso permitan consultar, conservar contexto aunque el elemento ya no esté disponible para operaciones ordinarias. No restaurarlo o borrar su historia por consultar. |
| Recuperación pertinente | Recuperar ApunteContable, ApunteCausante y antecedentes del alcance permitido. La relación con otros elementos no incorpora automáticamente sus movimientos globales. Pago externo sin apunte no genera contabilidad interna ficticia. |
| Identidad y deduplicación | Presentar una vez cada apunte, aunque existan varias funciones o rutas al elemento; conservar las funciones y su fundamento sin multiplicar importes. |
| Cobertura y ausencia | Distinguir coincidencias, ausencia suficientemente fundada e información conocida con límites. Fallo de recuperación o restricción de acceso no acreditan conjunto vacío, deuda cero o ausencia global de hechos. |
| Relación y atribución | Diferenciar importe total e imputado. Principal, pagador, beneficiario, recurso o contexto no acreditan atribución íntegra; la cuantía necesita función, base/conjunto y fundamento suficientes. No acumular repartos alternativos. |
| Detalle opcional | Si se solicita, comprobar pertinencia, autorización y suficiencia de movimiento/relaciones y preparar sólo lo permitido. Puede consultarse un detalle identificado sin cargar antes todo el extracto. Si el detalle es limitado, conservar el listado permitido sin divulgar relaciones protegidas. |
| Magnitudes opcionales | Si se solicitan, valorar criterio, cobertura, periodo, monedas, efectos y atribución. Preparar sólo las fundamentadas; insuficiencia para un total no elimina lista o detalle interpretables. No totalización obligatoria, conversión, compensación o saldo ficticios. |
| Reunión de respuesta | Reunir listado/detalle/magnitudes pertinentes con fundamento, referencias y límites diferenciados. Una parte fundada no acredita completitud de todas las demás. No pantalla, paginación o bucle obligatorio por cada fila. |
| Revalidación | Comprobar autorización, alcance, contexto y vigencia suficiente antes de comunicar. Si no permiten respuesta actual/protegida, comunicar sólo impedimento permitido, sin recálculo automático en bucle. |
| Conservación | Conservar fundamento, alcance, referencias y trazabilidad realmente exigibles y comprobar cumplimiento. Sin exigencia adicional no crear registro; conservación incompleta se comunica como límite sin éxito íntegro ficticio, borrar hechos o suponer rollback. |
| Comunicación y frontera | Comunicar extracto/detalle, ausencia fundada o parte conocida/límites autorizados. No satisfacción de obligaciones, rentabilidad o decisión académica por la lista; no movimientos, causantes o repartos nuevos, exportación o envío externo. Fallo de comunicación no acredita recepción. |

| Resultado funcional | Garantía |
|---|---|
| Extracto o detalle fundado | Correspondencia, significado, cobertura y atribución suficientes para el contenido comunicado; sólo magnitudes fundamentadas. |
| Ausencia fundada | Sin movimientos pertinentes bajo cobertura suficiente del alcance; no inexistencia global, Pago o satisfacción ficticios. |
| Información limitada/indeterminada | Parte conocida y límites diferenciados de listado, detalle y magnitudes; no completitud desde lista parcial. |
| Impedimento | No divulgar información ajena al permiso o responder sobre otro elemento/contexto. |
| Conservación limitada | Responsabilidad no satisfecha comunicada sin finalización íntegra ficticia ni modificación de hechos. |

| Caso de aceptación documental | Comportamiento exigido |
|---|---|
| Dos conceptos admitidos comparten identificador numérico | Resolver concepto y elemento conjuntamente; no seleccionar por el número aislado. |
| Un elemento participa con varias funciones y rutas en el mismo apunte | Mostrar un movimiento con sus funciones pertinentes, sin repetir el importe. |
| Relación contextual o repartos alternativos sin imputación suficiente | Distinguir lo relacionado de lo atribuible; no 100 % supuesto o suma de alternativas. |
| Detalle solicitado contiene relaciones restringidas | Conservar el listado permitido y limitar el detalle, sin divulgar relaciones ajenas. |
| Consulta sin magnitudes solicitadas | Comunicar extracto/detalle sin exigir totalización o saldo. |
| Lista interpretable con moneda/efectos o cobertura insuficientes para el total | Mantener la lista y expresar el límite de la magnitud sin conversión o importe ficticio. |
| No hay coincidencias con cobertura suficiente | Comunicar ausencia fundada sólo del alcance, sin afirmar deuda cero o Pago. |
| Recuperación incompleta no devuelve movimientos | Comunicar insuficiencia, no vacío fundado o equilibrio. |
| Pago externo conservado sin apunte interno | No fabricar movimiento interno para completar el extracto; interpretar únicamente contexto disponible. |
| Conservación realmente exigible no satisfecha | Comunicar su límite sin alterar hechos válidos o afirmar finalización íntegra. |

Diez casos revisados como consistencia documental, no pruebas ejecutadas de cálculo o software. Este contrato no decide representación de referencias heterogéneas, efectos recuperables, precisión/política monetaria, integridad o mecanismos de consulta; deben concretarse antes de ejecución. No clase Extracto o CuentaEconomica, saldo editable, snapshot universal, firma UML o asociaciones rígidas hacia todos los conceptos. La síntesis de obligaciones y la rentabilidad conservan sus contratos y fuentes propios.

### 4.3. Viabilidad, beneficio y decisión del Gestor

Cada Empresa determina los criterios de viabilidad y las finalidades de sus cursos dentro de las condiciones obligatorias aplicables. El beneficio económico puede ser uno de sus objetivos, pero no es una finalidad ni precondición universal del modelo. La federación de vela puede decidir realizar un curso por su finalidad formativa o institucional de aumentar el número de personas tituladas, aunque no persiga beneficio económico. El sistema proporciona información económica interpretable antes, durante y después del curso, sin sustituir esa decisión del Gestor. El Acta conserva su identidad y las valoraciones se revisan sin convertirlas automáticamente en autorizaciones.

Se distinguirán:

| Valoración | Información requerida |
|---|---|
| Rentabilidad prevista | Ingresos esperados y costes/gastos estimados con sus supuestos, participantes previstos y criterio de atribución. No confundir previsiones con Pagos realizados o apuntes internos ya producidos. |
| Seguimiento durante el curso | Hechos económicos conocidos, importes todavía pendientes y estimación del trabajo restante, distinguiendo el resultado obtenido de la previsión final revisada. |
| Resultado final o revisado | Ingresos, costes/gastos y correcciones atribuibles al curso en el alcance y periodo definidos, conservando el detalle y la procedencia de cada cuantía. Un ajuste posterior debe poder explicar la variación sin reescribir la valoración anterior. |

La valoración debe permitir conocer el beneficio o pérdida y, cuando exista una regla definida, el margen correspondiente. No se fija aquí una cifra de beneficio, porcentaje exigible o fórmula universal de margen. Deben declararse la base, moneda, periodo y criterio económico: ingreso/gasto reconocido, cobro/pago y previsión representan hechos o medidas diferentes. Una cuantía pendiente de cobro puede influir en una valoración conforme a su criterio, pero no constituye dinero ya recibido. Sin información suficiente se mostrará la limitación o una estimación identificada, sin resultado de rentabilidad ficticio.

Considerar los ingresos y los costes atribuibles que correspondan: docencia, prácticas, recursos, buques, desplazamientos, materiales, comisiones y costes compartidos cuando exista criterio de reparto suficiente. La lista expresa necesidades de valoración y no crea automáticamente clases, hojas de Tipo, tarifas o gastos. ApunteCausante permite atribuir hechos reales; las estimaciones y sus versiones se representan lógicamente mediante el contrato de §4.10, con soporte persistente y procesos productores pendientes antes de ejecutar previsiones. No fabricar ApunteContable, Pago u ObligacionEconomica para completar un presupuesto.

No sumar de nuevo el mismo movimiento por aparecer relacionado con Acta, práctica, Persona y Buque. Diferenciar importe total e imputado y el conjunto de reparto; las tasas de un organismo externo no se convierten automáticamente en ingresos de la Empresa. Estar completamente cobrado no demuestra beneficio; ser rentable tampoco demuestra que todas las obligaciones estén cobradas o todos los gastos pagados.

**La comprobación de viabilidad y la decisión de realizar o continuar el curso corresponden al Gestor en cualquier momento de su vida útil**, dentro de sus permisos y condiciones aplicables. El sistema aporta información y advertencias; no impone aprobación, cancelación o bloqueo automático por superar o no un umbral de beneficio. La existencia de una pérdida o incertidumbre permite revisión y decisión humana, sin falsear el resultado económico mostrado. Cuando se conserve la decisión, deben poder interpretarse su fundamento, responsable y valoración utilizada; no se declara aquí implementada su representación o un nuevo procedimiento de aprobación.

Este criterio queda incorporado como necesidad funcional confirmada. Referencias, condiciones históricas, cálculo, política monetaria y versiones de estimaciones disponen de contratos técnicos en §§4.6–4.10; reglas concretas, procesos productores, soporte persistente e integridad/pruebas conservan su preparación antes de ejecución. DC-027 conserva el perfil estructural Consolidado de siete clases, 170 atributos, 24 asociaciones y 204 textos/HTML conformes; contactos y localización anteriores mantienen sus cierres. No hay cambios de fichas o Documentation que trasladar a Visual Paradigm. La especificación funcional de valoración prevista, seguimiento y resultado revisado está consolidada en CU-100; su contrato documental se concreta en §4.3.1 y los mecanismos ejecutables conservan pendientes propios, diferenciados del cierre estructural.


#### 4.3.1. Contrato de valoración de rentabilidad del Acta

**Fuente funcional responsable:** CU-100 — Valorar la rentabilidad de un Acta, 1.0 Consolidado, §§3, 6–10 y 19; recorrido contrastado en DA-099, 1.0 Consolidado. Actor: Gestor autorizado para actuación, Acta, ámbito y contenido. Los criterios de viabilidad y decisión humana de §§4.3–4.4 se conservan; el contrato concreta la valoración, sin presupuesto, clase o firma UML nuevos.

| Parte del contrato | Responsabilidad exigida |
|---|---|
| Inicio y autorización | Solicitud sobre un Acta y alcance inicial interpretables, con identidad/contexto suficientes para comenzar. Comprobar actuación/ámbito iniciales y propuesta concreta; no acceso económico universal ni precondición de hechos realizados, estimaciones completas o beneficio positivo. |
| Delimitación | Resolver Acta, contexto, periodo/momento de corte y criterio pertinentes. Incluir al menos una modalidad interpretable, sin filtro explícito universal, imposición de todas las modalidades o cambio silencioso de Acta/criterio. Identidad o alcance esencial no resolubles producen impedimento; insuficiencia económica admite límites. |
| Fuentes e histórico | Identificar y recuperar sólo hechos, estimaciones, reglas y antecedentes disponibles/autorizados con procedencia y contexto. No inventar fuente de presupuestos o estimaciones ausentes. Consulta histórica permitida no restaura disponibilidad ordinaria ni reabre preparación. |
| Correspondencias y atribución | Deduplicar hechos por identidad y rutas. No sumar Pago/aplicación/apunte como efectos nuevos; distinguir total/imputado con base y conjunto de reparto. Relación contextual no implica atribución íntegra. No sumar realizado y previsión del mismo efecto sin correspondencia justificada. |
| Previsión | Interpretar ingresos esperados y costes/gastos estimados con procedencia, supuestos y criterio suficientes. Puede fundamentarse sin hechos realizados, sin crearlos para validar la estimación. Si faltan estimaciones, conservar límites sin fabricar presupuesto. |
| Seguimiento | Separar resultado conocido a la fecha, importes pendientes interpretados según criterio y estimación restante/final cuando sea suficiente. Una previsión final limitada no elimina el resultado conocido; pendiente de cobro no es caja recibida. |
| Resultado final o revisado | Interpretar ingresos, costes/gastos, correcciones y antecedentes atribuibles al alcance/periodo. Denominarlo final no acredita cobertura completa o cierre académico. Una revisión conservada mantiene el antecedente pertinente, sin sobrescribir valoraciones anteriores o reconstruir supuestos históricos ausentes. |
| Cobertura y conclusiones | Valorar ingresos/costes, monedas, efectos, periodos y criterio por modalidad. Preparar sólo conclusiones fundamentadas o información conocida con límites; identificar toda estimación. Ausencia de partidas exige cobertura suficiente; no equilibrio, beneficio cero o totalidad desde falta de datos. |
| Margen opcional | Sólo si se solicita, comprobar regla definida y base suficiente. Preparar margen fundamentado o su límite, sin porcentaje, denominador o fórmula universal supuestos. Margen no determinable conserva las demás partes interpretables. |
| Reunión y frontera | Reunir valoración, desglose permitido, procedencia, supuestos y límites propios. Distinguir reconocido, cobrado/pagado y previsto; tasas externas no son ingreso propio automático. Rentabilidad no demuestra satisfacción de obligaciones ni decide realizar, continuar, cancelar o cerrar. |
| Revalidación | Comprobar autorización, contexto, alcance y vigencia suficiente antes de comunicar. Si no permiten respuesta protegida/actual, comunicar sólo impedimento permitido, sin recálculo automático en bucle. |
| Conservación y comunicación | Conservar fundamento, alcance, referencias, supuestos y trazabilidad realmente exigibles y comprobar cumplimiento. Sin exigencia adicional no crear registro, snapshot o Auditoria universales. Comunicar límite de conservación sin éxito íntegro ficticio, repetir consulta, borrar hechos o suponer rollback. Fallo de comunicación no acredita recepción. |

| Resultado funcional | Garantía |
|---|---|
| Valoración fundada | Conclusiones económicas suficientes para criterio, alcance y cobertura comunicados, con desglose/procedencia autorizados. |
| Estimación identificada | Parte prevista expresamente separada de hechos, con supuestos y fundamento suficientes; no acredita realización futura. |
| Información limitada/indeterminada | Parte conocida y límites por modalidad, cobertura, atribución o margen, sin cero o completitud ficticios. |
| Impedimento | No información fuera de permiso, ni valoración de otra Acta o criterio cambiado silenciosamente. |
| Conservación limitada | Responsabilidad no satisfecha comunicada sin finalización íntegra ficticia o modificación de hechos. |

| Caso de aceptación documental | Comportamiento exigido |
|---|---|
| Previsión con estimaciones suficientes y sin hechos realizados | Presentar estimación identificada con supuestos, sin Pago, obligación o apunte ficticios. |
| Seguimiento con resultado conocido y trabajo restante sin estimación suficiente | Conservar resultado conocido y limitar previsión final; no exigir una cifra final inventada. |
| Una partida prevista ya tiene realización correspondiente | Distinguir correspondencia y alcance; no sumar ambos como dos efectos sin fundamento. |
| Coste compartido recuperado por Acta, práctica y recurso | Un hecho y cuantía atribuible sustentada, sin duplicación o reparto íntegro por cada ruta. |
| Margen no solicitado | Comunicar valoración sin producir porcentaje o imponer fórmula. |
| Margen solicitado sin regla/base suficiente | Limitar el margen y conservar las demás conclusiones fundamentadas. |
| Datos incompletos o monedas/efectos incompatibles | Conservar partes distinguibles y límites; no equilibrio, conversión o beneficio ficticios. |
| Corrección posterior de una valoración conservada | Explicar variación y antecedente cuando corresponda, sin sobrescribir la valoración anterior. |
| Pérdida económica y finalidad institucional formativa | Mantener pérdida y fundamento; no convertirla en beneficio o cancelación automática, ni neutralizar condiciones obligatorias. |
| Conservación realmente exigible no satisfecha | Comunicar su límite sin modificar hechos o valoraciones anteriores ni afirmar finalización íntegra. |

Diez casos revisados como consistencia documental; no pruebas ejecutadas de cálculo, software, permisos, recuperación o persistencia. La consulta no registra/edita presupuestos, tarifas o previsiones, ni produce hechos económicos, ni acredita obligaciones satisfechas o sustituye la decisión del Gestor. Referencias/efectos, reglas aplicadas, política monetaria y representación/versionado de estimaciones disponen de contratos en §§4.6–4.10; procesos productores, reglas concretas, integridad y soporte ejecutable siguen pendientes antes de ejecución. No clases Rentabilidad/Presupuesto, saldo editable, firma UML, formato o instantánea universal por este contrato.

### 4.4. Criterio de Empresa y finalidad institucional — alineación con CU-009

Esta precisión **recupera una decisión vigente**, no crea una excepción nueva: CU-009 — Crear y preparar un Acta, §3.5 y §19, establece que la rentabilidad positiva no es una precondición universal, que una circunstancia desfavorable no decide por el Gestor y que este puede optar por realizar el Acta por un motivo pertinente mientras no exista un impedimento obligatorio. PRC-002 §2.1 distingue igualmente información económica, valoración de viabilidad y decisión del Gestor. Se han contrastado sus versiones vigentes; no se modifican ni reabren esos recorridos.

La viabilidad depende del criterio aplicable de cada Empresa y del contexto concreto, no de un umbral de beneficio impuesto a todo el sistema. Puede considerar resultado económico, cobertura de costes, finalidad formativa o institucional y otras condiciones pertinentes. No se impone una lista cerrada, una política codificada específicamente para la federación, una configuración técnica nueva o un valor positivo por defecto. La finalidad de aumentar el número de personas tituladas es el ejemplo confirmado para la federación y no un objetivo obligatorio de todas las Empresas.

Debe conservarse la diferencia entre resultado económico y finalidad que justifica la decisión: realizar un curso por interés formativo no transforma una pérdida en beneficio ni exime de mostrar costes, ingresos, previsiones, incertidumbre y criterio de atribución. El Gestor puede comprobar y revisar la valoración a lo largo de la vida útil, pero no neutralizar condiciones normativas, de seguridad u otros verdaderos impedimentos obligatorios. Condiciones de Empresa/Configuracion y decisión del Gestor operan dentro de esos límites.

No se establece que todo curso deba obtener beneficio. Se mantienen las necesidades confirmadas de extractos por elemento, situación de pago de AlumnoActa/Acta y valoración prevista/real, con objetivos y fuentes funcionales diferenciados. El perfil de siete clases, 170 atributos, 24 asociaciones y 204 textos/HTML conformes conserva su consolidación; no reconstrucción de la vista ni cambio de campos. Contactos/localización anteriores mantienen sus cierres. Las previsiones/versiones disponen del contrato de §4.10; procesos productores y demás mecanismos ejecutables pendientes conservan su alcance antes de implementación.

### 4.5. Usos coordinados y restricciones

**Uso 415000 — Modalidad de RectificacionEconomica. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4150000001 | ajuste_interno |
| 4150000002 | devolucion_realizada |
| 4150000003 | compensacion |

**Uso 415100 — Dimensión de RectificacionEconomicaEfecto. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4151000001 | exigencia_obligacion |
| 4151000002 | satisfaccion_obligacion |
| 4151000003 | disponibilidad_pago |
| 4151000004 | aplicacion_pago |
| 4151000005 | incidencia_contable |

**Uso 415200 — Sentido de RectificacionEconomicaEfecto. Padre explícito: 400.**

| Código funcional | Opción inicial |
|---|---|
| 4152000001 | aumenta |
| 4152000002 | reduce |

**Uso 222938 — Fechas propias de RectificacionEconomica. Padre explícito: 220.**

| Código funcional | Opción inicial |
|---|---|
| 2229380001 | Hecho de rectificación |
| 2229380002 | Comprobación de realización |
| 2229380003 | Efectividad de rectificación |
| 2229380004 | Registro funcional de rectificación |

Agrupadores no seleccionables, sin valor por defecto. Opciones iniciales ampliables por catálogo dentro del significado y admisión del uso; no identidades, destinos, reglas o autorizaciones creadas por elegir una hoja.

**Restricciones conjuntas del perfil.**

1. Cada efecto válido tiene exactamente un destino entre obligacion_destino, pago_destino, aplicacion_destino y apunte_destino. Las cuatro multiplicidades 0..1 se comprueban conjuntamente: no cero o varios destinos.
2. exigencia_obligacion/satisfaccion_obligacion sólo admiten ObligacionEconomica; disponibilidad_pago sólo Pago; aplicacion_pago sólo PagoObligacion; incidencia_contable sólo ApunteContable. No Tipo de clase destino o FK escalar paralelos.
3. El efecto dispone de importe/moneda determinados cuando son exigibles; en otro contexto sólo una condición económica admitida y suficiente permite su ausencia. No cero por desconocimiento ni regla de redondeo, conversión o exceso inventada.
4. aumenta/reduce expresa la consecuencia sobre la magnitud definida por dimensión, alcance y regla, no un signo universal de ingreso/gasto, transferencia o tesorería. No sumar dimensiones o cabecera/efectos/apunte como operaciones nuevas.
5. Una rectificación válida tiene al menos un efecto; ajuste_interno exige apunte correspondiente. En devolución_realizada y compensacion se determina la necesidad del movimiento y se fundamenta su ausencia cuando procede. No reutilizar un antecedente distinto como movimiento del nuevo episodio.
6. Antecedentes de rectificación sin autorreferencia o ciclos causales; varios episodios y efectos legítimos pueden compartir destino sin unicidad universal de pareja. Conservar los demás antecedentes económicos necesarios mediante referencias recuperables; un string no implementa el conjunto.
7. Hechos y efectos conservados no se editan para corregir el pasado: nuevo episodio y nuevos efectos. Las propiedades económicas se marcan ReadOnly; esto no implementa protección o transacciones. No añadir activo, updated_at, deleted_at, Estado, firma o booleano de consolidación por rutina a estos hechos nuevos. Observaciones no altera su significado económico.
8. Fecha conserva propietario único y Tipo/contexto/episodio suficientes. Fechas del hecho, comprobación, efectividad y registro funcional no se igualan automáticamente. No colección de Fecha por analogía en el efecto, ni copia desde Pago/apunte; si un uso exige temporalidad propia adicional, definirla antes de ejecutarlo.
9. Participantes, fuentes, evidencia, condiciones efectivas y antecedentes no se resuelven por notas libres o configuración vigente. Los controles técnicos de resolución, conservación, integridad y concurrencia deben implementarse antes de registros o cálculos dependientes.

### 4.6. Contrato técnico de referencias simples y conjuntos económicos — versión 1

**Decisión de diseño, no implementación.** Se fija la representación lógica de las identidades y conjuntos utilizados por causantes, participantes y antecedentes, sobre la admisión funcional de §§4.1.3–4.1.5 y el perfil Consolidado de §6. El formato se conserva dentro de los atributos string existentes; los registros técnicos que lo resuelven se detallarán en el modelo de datos. No son nuevas clases del dominio, superclases de sujetos o campos que deban añadirse al diagrama.

#### 4.6.1. Referencias simples

| Variante | Representación canónica | Qué identifica |
|---|---|---|
| Elemento interno | `ri:1:<clave_concepto>:<id>` | Un elemento de un concepto admitido en el registro interno. La clave es estable; id es su identificador interno, interpretado sólo en ese concepto. |
| Identidad externa | `re:1:<id_identidad>:<revision>` | Una revisión conservada de una identidad externa controlada. No obliga a crear Empresa, Centro o Persona ficticios para representar un organismo o tercero. |
| Conjunto económico | `rc:1:<id_conjunto>` | Un conjunto sellado de referencias, con propietario, finalidad y miembros propios. Sólo se admite en los campos de conjunto de §4.6.3. |

`1` es versión del contrato de referencia, no versión del documento o de una clase. Los delimitadores y prefijos son literales; los componentes entre ángulos son campos, no valores de ejemplo que deba introducir el Gestor. Identificadores y revisión se serializan como enteros decimales canónicos, sin espacios, signo positivo explícito o ceros redundantes; la validez/rango del identificador sigue su registro responsable y el almacenamiento que se elija. La referencia debe resolverse a un registro existente o a una identidad creada válidamente dentro de la misma unidad de conservación; el formato por sí solo no acredita existencia.

Las claves internas se comparan exactamente y no se obtienen del nombre visible, nombre de tabla, ruta de código o clase enviada por el cliente. No admitir variantes de mayúsculas, alias, prefijos parciales o otro formato por semejanza; los datos importados requieren conversión comprobada antes de considerarlos referencias válidas. Una versión desconocida produce incompatibilidad explícita, sin interpretar sus componentes con las reglas de otra versión. Una referencia opcional ausente permanece ausente; no se sustituye por cadena vacía, cero, texto «desconocido» o referencia a otro participante.

**Registro interno inicial.** Tener una clave permite resolver identidad, no autoriza todos los usos del concepto. La admisión por atributo, actuación, ámbito y función sigue siendo obligatoria.

| Concepto por nombre | Clave estable |
|---|---|
| Persona | persona |
| Alumno | alumno |
| Instructor | instructor |
| Empresa | empresa |
| Centro | centro |
| Acta | acta |
| AlumnoActa | alumno_acta |
| ActaInstructor | acta_instructor |
| AlumnoActaInstructor | alumno_acta_instructor |
| ActaPractica | acta_practica |
| ActaPracticaInstructor | acta_practica_instructor |
| ActaBuque | acta_buque |
| TituloConvocatoriaExamen | titulo_convocatoria_examen |
| AlumnoActaConvocatoria | alumno_acta_convocatoria |
| AlumnoActaTraslado | alumno_acta_traslado |
| Buque | buque |
| Vehiculo | vehiculo |
| Remolque | remolque |
| Desplazamiento | desplazamiento |
| Documento | documento |
| ObligacionEconomica | obligacion_economica |
| Pago | pago |
| PagoObligacion | pago_obligacion |
| ApunteContable | apunte_contable |
| RectificacionEconomica | rectificacion_economica |
| RectificacionEconomicaEfecto | rectificacion_economica_efecto |
| Configuracion | configuracion |
| ParametroConfiguracion | parametro_configuracion |
| ValorConfiguracion | valor_configuracion |
| Normativa | normativa |
| Tipo | tipo |
| Fecha | fecha |
| ApunteCausante | apunte_causante |

El registro incluye identidades que sólo participan en antecedentes o conjuntos; no amplía automáticamente la lista de causantes de §4.1.3. Cada entrada debe tener un único resolvedor controlado y conservar su clave aunque cambie el nombre visible o la organización del código. No buscar otro concepto cuando falte el identificador. No se admite ejecutar una ruta arbitraria de código a partir del token.

#### 4.6.2. Identidades externas y equivalencia

El registro técnico externo conserva identidad estable y revisiones inmutables de los datos necesarios para identificar al referente: naturaleza admitida, nombre legible, identificadores verificados cuando existan con su emisor/ámbito, procedencia, fundamento de identificación y contexto de admisión. Cada revisión distingue datos conocidos y ausentes. Para un hecho externo debe identificarse además el episodio y su procedencia; registrar su identidad no acredita importe, realización o efecto económico.

Las naturalezas iniciales son sujeto persona, entidad u organismo y hecho externo, siempre dentro de los usos admitidos de §4.1.5. Estas etiquetas son discriminadores técnicos de resolución; no sustituyen Tipo para clasificaciones funcionales ni crean clases genéricas del dominio. Un nombre o texto «tercero» aislados no bastan. Sin identificador externo oficial, puede existir identidad propia del registro si la evidencia y contexto permiten distinguir inequívocamente el referente; si no, no admitir la referencia propuesta.

La misma persona puede estar representada internamente y constar en información externa recibida. No igualar ambas identidades por nombre, dirección o número sin emisor/contexto suficientes. Una equivalencia verificada conserva referencias original/correspondiente, fundamento y alcance de la comprobación, sin reescribir referencias históricas o convertirla en permiso. No usar equivalencia para sumar dos veces un hecho ni para fusionar dos Pagos sólo porque sus participantes coincidan.

La revisión del token externo fija qué información identificativa se conservó. Un cambio de nombre o nueva evidencia produce nueva revisión cuando deba conservarse, no modificación silenciosa de la anterior. Una rectificación de identidad en un hecho económico consolidado sigue el mecanismo responsable; actualizar el registro externo no la ejecuta. El registro externo no almacena por sustitución toda la contabilidad ni crea hechos económicos ausentes.

#### 4.6.3. Aplicación a atributos y conjuntos

| Atributo del perfil actual | Variante admitida por este contrato | Límite |
|---|---|---|
| ApunteCausante.referencia_causante | ri | Exactamente un elemento de los conceptos admitidos como causantes en §4.1.3. No rc, re o Tipo de clase en sustitución. |
| ObligacionEconomica.referencia_origen | ri o re, cuando esté presente | Origen concreto admitido; ausencia conforme a su 0..1 no elimina fundamento exigible. |
| ObligacionEconomica.referencia_obligado y referencia_beneficiario | ri o re | Un participante concreto por atributo, en la responsabilidad admitida. |
| Pago.referencia_obligado, referencia_pagador y referencia_destinatario | ri o re, conforme a multiplicidad | No inferir identidad de otro participante ni crear obligación previa ficticia. |
| RectificacionEconomica.referencia_participantes | rc de finalidad participantes | Conjunto propio, completo y sellado de participantes/papeles pertinentes al episodio. |
| RectificacionEconomica.referencia_antecedentes | rc de finalidad antecedentes | Conjunto propio, completo y sellado de hechos/episodios previos necesarios. |

Las cuatro asociaciones de destino de RectificacionEconomicaEfecto, la pertenencia a rectificación y PagoObligacion conservan sus relaciones explícitas: no se duplican mediante nuevos tokens o campos. Las referencias de parte, histórico, evidencia, fuente, condiciones, Normativa o Configuracion conservan sus contratos propios; esta primera versión no convierte automáticamente todos los strings del perfil en este formato ni declara resuelto su contenido histórico.

**Estructura del conjunto.** El identificador del conjunto designa una versión inmutable, no una lista que pueda cambiar conservando su identidad. Su registro conserva propietario interno, finalidad —participantes o antecedentes—, fundamento/procedencia del conjunto y miembros con identidad estable dentro de él. Cada miembro conserva referencia simple ri/re, contexto o parte relevante y fundamento suficiente de su inclusión. No miembros rc, conjuntos anidados, listas de nombres o destinos elegidos por posición de un array.

Cada conjunto tiene exactamente un propietario RectificacionEconomica y una finalidad; al referenciarlo se comprueban ambas. Los dos atributos obligatorios requieren conjuntos no vacíos y las identidades exigibles para esa operación. La cabecera nueva, sus conjuntos y miembros pueden conservarse dentro de la misma unidad validada; no se exige publicar antes un propietario incompleto. No se anuncia conservación completa mientras falte un miembro o condición imprescindible. La indivisibilidad y visibilidad exigidas son requisitos de integridad; la transacción física se elegirá posteriormente.

**Participantes.** Cada miembro tiene exactamente un Tipo como papel contextual, del uso **415300 — Papel de participante de rectificación**, bajo 400, coordinado en DOM-004 §53. Opciones iniciales: obligado, pagador, beneficiario, destinatario y responsable. No es Rol de seguridad ni función de PersonaContacto o ApunteCausante. Una misma identidad puede tener varios papeles mediante miembros distintos justificados, sin duplicar el hecho o su importe. No unicidad universal por identidad; la repetición de idéntica identidad/papel/parte necesita distinguir un episodio legítimo o se trata como duplicación accidental. Se conserva al menos el receptor de una devolución cuando sea exigible, sin deducirlo del obligado o del pagador original. La existencia de un papel no concede permiso ni consentimiento de comunicación.

**Antecedentes.** Cada miembro identifica el hecho previo y el contexto/parte necesario para entender la relación causal. Ri resuelve los hechos económicos o conceptos de contexto admitidos; re sólo se utiliza cuando el antecedente externo es verificable y la operación lo admite. Un registro externo de identidad no suple los hechos o magnitudes que el cálculo necesita recuperar. No autorreferencia al nuevo episodio ni ciclos causales. Las relaciones explícitas con rectificaciones anteriores deben ser coherentes con los miembros que las refieran; no segunda historia editable independiente. Un mismo antecedente puede participar en episodios posteriores distintos, sin que ello autorice consumir repetidamente un mismo efecto disponible.

Sellado significa que propietario, finalidad y miembros quedan fijados. Corregir datos o miembros de un conjunto utilizado por un hecho consolidado exige un nuevo conjunto y la actuación económica responsable con antecedentes; no reemplazar el contenido detrás del mismo rc. Las anotaciones complementarias no alteran identidades, papeles, partes o efectos. Se conserva la recuperación de conjuntos anteriores conforme a los límites de conservación aplicables.

#### 4.6.4. Resolución, fallos y comprobaciones

El resolvedor recibe referencia, atributo/uso, actuación, contexto de acceso y alcance ordinario o histórico. Valida versión y forma; selecciona el registro por variante/clave controlada; comprueba existencia, revisión/conjunto, admisión y compatibilidad con propietario/finalidad; aplica permisos y condiciones de disponibilidad/recuperación; devuelve identidad y sólo el contenido autorizado, con procedencia y límites. Antes de conservar o comunicar, revalida lo imprescindible para la actuación. Resolver identidad no ejecuta un registro económico, cálculo, reasignación, reparación o búsqueda libre de otra clase.

Resultados distinguibles: resuelta; ausente permitida; formato/versión incompatible; identidad no encontrada; no admitida para el uso; no autorizada; referencia histórica no recuperable; conjunto incompleto o incompatible con propietario/finalidad; conflicto por cambio concurrente. Son resultados técnicos, no nuevos Estados de Pago u obligación. Su comunicación respeta permisos: no revelar existencia o contenido protegidos para explicar una denegación. Fallo de resolución no significa ausencia fundada de movimientos o importe cero.

| Caso de aceptación técnica prevista | Resultado exigido |
|---|---|
| Mismo id en Acta y Buque | Resolver claves distintas; no equivalencia por id. |
| Token con nombre de clase arbitrario, versión desconocida o componentes adicionales | Rechazar; no reflexión, búsqueda alternativa o interpretación parcial. |
| Re empleado como causante de ApunteContable | No admitir por ese atributo aunque la identidad externa exista. |
| Organismo externo correctamente identificado | Revisión externa recuperable sin Empresa/Centro ficticios. |
| Cambio posterior de nombre externo | Mantener revisión anterior y referencias del hecho; nueva revisión cuando corresponda. |
| Coincidencia de nombres entre identidad interna y externa | No fusionar ni sustituir referencias sin equivalencia comprobada. |
| Conjunto de otra rectificación o de finalidad distinta | Rechazar por propietario/finalidad; no utilizar sus miembros por semejanza. |
| Conjunto de participantes con persona obligada y tercero destinatario | Conservar identidades y papeles propios sin intercambiarlos o duplicar el importe. |
| Mismo antecedente en dos correcciones legítimas | Conservar episodios distintos y comprobar efectos disponibles, sin unicidad universal o consumo repetido. |
| Miembro que referencia otro conjunto o forma ciclo causal | Rechazar estructura/causalidad incompatible. |
| Cambio concurrente o miembro imprescindible no conservable | No anunciar conservación completa desde una validación obsoleta. |
| Referencia opcional ausente frente a referencia histórica no recuperable | Resultados diferentes; no vacío de movimientos o efecto cero por fallo. |

### 4.7. Contrato técnico de partes y condiciones históricas — versión 1

**Decisión y fuentes.** Extiende de forma aditiva el contrato de §4.6 para las referencias de parte, condiciones aplicadas, regla, Configuracion, Normativa e histórico del perfil económico. Se apoya en sus fichas vigentes, DOM-003 §§6.3/12.3 y DC-002 §§14.5.4–14.5.5: valor efectivo y origen propio/general diferenciados, falsa ausencia distinta de false/cero, y pasado no reinterpretado desde valores actuales. No define otra precedencia de configuración, vigencia normativa, política de cálculo o permiso.

#### 4.7.1. Formatos y destinos del registro

| Variante añadida | Representación canónica | Registro que resuelve |
|---|---|---|
| Condiciones/versiones aplicadas | `rv:1:<id_version>` | Unidad inmutable que conserva lo efectivamente aplicado a un propietario y actuación concretos. |
| Parte del destino | `rp:1:<id_parte>` | Anclaje inmutable de una parte/episodio verificable dentro de un destino económico determinado. |
| Alcance histórico | `rh:1:<id_ambito>` | Definición conservada del propietario, criterio y cortes de una recuperación histórica; no una lista mutable de resultados. |

Son prefijos distintos de ri/re/rc, no nuevas interpretaciones de éstos. Se aplican las reglas de componentes, validación y comunicación de §4.6. Un resolvedor que no soporte la variante la rechaza explícitamente; no la interpreta como otra referencia. No se migran referencias antiguas por sustituir un prefijo o envolver texto libre. Los identificadores técnicos no se muestran al Gestor como sustitutos de nombres/contextos legibles.

El registro interno único de §4.6.1 incorpora siete claves adicionales: Configuracion, ParametroConfiguracion, ValorConfiguracion, Normativa, Tipo y Fecha como fuentes/contextos, y ApunteCausante para identificar al propietario de sus propias condiciones e histórico. Sus usos quedan limitados a este contrato o a los que estén admitidos expresamente; no se convierten en nuevos causantes o participantes económicos por estar en el registro. La identidad del origen no basta para recuperar su contenido histórico: ri resuelve el elemento y rv conserva lo aplicado.

#### 4.7.2. Unidad de condiciones aplicadas

Cada rv tiene exactamente un propietario económico interno, una finalidad admitida —configuración aplicada, normativa aplicada, condiciones aplicadas o regla aplicada—, contexto/actuación identificables y contenido sellado suficiente para reconstruir la decisión que lo necesitó. Conserva procedencia y referencias de origen, qué se seleccionó, qué se aplicó y los límites conocidos. No es una nueva Configuracion editable, copia universal de todas las reglas o registro obligatorio para cualquier lectura.

| Contenido conservado | Requisitos |
|---|---|
| Configuración aplicada | Identidad de Configuracion asignada a la Empresa y de parámetros/valores pertinentes; valor efectivo tipado utilizado; contexto específico cuando corresponda; origen de cada valor —propio o general—; condición de selección y fundamento de la resolución. No copiar toda la Configuracion si sólo influyeron algunos valores. |
| Valor y ausencia | Mantener tipo lógico, referencia o valor realmente aplicado, incluido false, cero o ausencia permitida. Valor no definido, inválido, no recuperable y valor informado son situaciones diferentes. No fallback improvisado para ocultar una definición inválida ni inventar valor general. |
| Normativa aplicada | Referencia verificable a disposición/versión o contenido pertinente, fuente y condiciones concretas aplicadas; contexto, ámbito y momento funcional relevantes. Conservar fragmento o regla utilizada y su procedencia cuando la mera referencia vigente no permita recuperarla. No presumir que una norma nueva afecta por igual o retroactivamente a todos los hechos. |
| Regla y condiciones de la actuación | Identificar el contrato de regla y su versión/contenido utilizado, parámetros de entrada relevantes y resultado/condición que fundamentó la actuación. No ejecutar texto libre como código ni tomar una descripción narrativa como fórmula implementada. |
| Momento y procedencia | Distinguir Fecha funcional de aplicación/efectividad, momento técnico en que se conservó lo conocido y procedencia de la información. Conservar referencias a Fecha con su precisión/contexto cuando corresponda; no fabricar horas o fechas desde created_at o updated_at. |

La selección de valores efectivos continúa bajo la responsabilidad de DC-002 y del contexto funcional. El rv conserva su resultado y origen, no vuelve a resolverlo mediante el estado actual. Si después cambia la Configuracion general, un parámetro, valor, Tipo o norma, el contenido aplicado anterior permanece recuperable. Una nueva resolución para otro hecho produce otra unidad; no sustituye la anterior detrás del mismo token.

Las unidades pueden referirse a otras rv conservadas cuando una condición aplicada dependa de configuración o normativa ya capturada. Cada relación identifica la finalidad y contenido necesario; el conjunto de dependencias es completo para ese uso y no admite autorreferencias o ciclos. No elegir la última versión por identificador/timestamp ni buscar una versión de otro propietario para suplir información ausente. Compartir fuentes originales no implica compartir el propietario o el contexto de aplicación.

No se requiere duplicar el documento externo completo cuando basta una referencia fiable a su versión/contenido aplicado. Si la misma URL cambia y ya no permite recuperar lo necesario, ese enlace no acredita por sí solo la condición anterior. El contrato conserva lo aplicado o comunica su límite; no modifica el documento externo ni reconstruye el pasado desde su contenido actual. Una huella o enlace aislados tampoco prueban autenticidad o aplicabilidad.

#### 4.7.3. Parte o episodio del destino

Cada rp tiene exactamente una raíz económica ri, una clase de anclaje admitida, la referencia concreta que la identifica y el fundamento de pertenencia. Si la parte depende de una versión determinada, conserva además la rv pertinente y su relación con la raíz. No referencia a una porción descrita únicamente como «la segunda», porcentaje, nombre libre o posición de un listado.

| Anclaje inicial admitido | Cómo se comprueba la raíz |
|---|---|
| Aplicación concreta | Ri a PagoObligacion; debe corresponder al Pago u ObligacionEconomica raíz por sus relaciones explícitas. Si la raíz es esa misma aplicación, debe coincidir su identidad. |
| Efecto económico conservado | Ri a RectificacionEconomicaEfecto; su único destino explícito debe ser la raíz. Se identifica el efecto/episodio previo pertinente sin sustituirlo por su rectificación global. |
| Miembro de conjunto sellado | Rc y la identidad estable del miembro, no su ordinal. Su referencia simple debe identificar la raíz y el contexto debe justificar que ese miembro es la parte referida. Pertenecer a un conjunto de antecedentes no acredita por sí solo una cuantía parcial o efecto disponible. |

No se admiten selectores de propiedades arbitrarias, expresiones, rutas de ejecución o partes monetarias nuevas sin contrato de dominio que las identifique. Los componentes económicos todavía no definidos conservan su dependencia propia; no se inventa un anclaje para permitir un cálculo indeterminado. Un rp identifica la parte, no determina automáticamente cuánto se corrige.

Al resolver RectificacionEconomicaEfecto.referencia_parte, la raíz del rp debe coincidir con el destino único de ese efecto. El miembro o efecto anterior puede proceder de otro episodio legítimo, pero su vínculo y alcance deben ser verificables y admitidos. No sustituir un destino o parte dados de baja por otro con el mismo nombre. Corregir un anclaje usado por un hecho consolidado exige la nueva actuación y referencia correspondiente, conservando el anterior.

#### 4.7.4. Alcance y recuperación histórica

Cada rh conserva propietario económico, finalidad/criterio de recuperación, raíces pertinentes y los cortes funcionales o de conocimiento que requiere esa consulta. Es una definición de alcance, no un saldo guardado o sustituto de los hechos. Su resolución recupera el conjunto pertinente bajo autorización actual y comunica cobertura, procedencia y límites; no restaura permisos, disponibilidad ordinaria o hechos eliminados.

Se distinguen **cuándo produjo efecto el hecho** y **cuándo llegó a estar conservado/conocido para la consulta**. Si una consulta necesita ambos cortes, los conserva y aplica separadamente. Un hecho conocido después puede tener efectividad anterior sin que ello autorice insertarlo en una respuesta que pretende reconstruir sólo lo conocido antes. Si sólo se solicita la situación efectiva revisada a una fecha, el criterio debe indicarlo y admitir los hechos/correcciones pertinentes que se conozcan al realizar la consulta. No son resultados intercambiables.

Los cortes se interpretan conforme a Fechas, precisión y reglas responsables; no se fabrican instantes exactos con datos parciales. Sin historial fiable del momento de conocimiento o del valor aplicado, se delimita la respuesta: no se afirma una reconstrucción completa desde el estado actual o la fila de mayor id. La conservación del rh tampoco garantiza que todas las fuentes necesarias sigan recuperables.

La consulta puede producir una lista o síntesis limitada aunque algunas identidades y hechos sean recuperables. La presencia de rh, rv o rp no implica que exista un efecto económico, un Pago, saldo cero o una obligación satisfecha. Las correcciones se explican con nuevos hechos y antecedentes, no sobrescribiendo una versión o manifestando la última como si fuera la única historia.

#### 4.7.5. Aplicación a las fichas vigentes y validación

| Referencia actual | Variante de este contrato | Compatibilidad necesaria |
|---|---|---|
| referencia_configuracion en las clases que la incluyen | rv, finalidad configuración aplicada | Propietario y actuación propios; valores efectivos y origen recuperables cuando influyeron. No ri a la Configuracion vigente como sustituto de su contenido aplicado. |
| referencia_normativa en las clases que la incluyen | rv, finalidad normativa aplicada | Condiciones/versión normativa pertinentes y fuente verificable, con contexto suficiente. |
| referencia_condiciones de las siete clases económicas | rv, finalidad condiciones aplicadas | Condiciones de su propio hecho o relación. No reutilizar una unidad de otro propietario para superar una comprobación. |
| RectificacionEconomicaEfecto.referencia_regla | rv, finalidad regla aplicada | Regla y datos necesarios para fundamentar ese efecto, sin fórmula inventada desde su etiqueta. |
| RectificacionEconomicaEfecto.referencia_parte | rp cuando esté presente | Raíz igual al destino único; anclaje recuperable/admitido. Su 0..1 no permite omitir una parte imprescindible. |
| referencia_historico en las clases que la incluyen | rh cuando esté presente | Propietario y alcance propios; criterio/cortes y cobertura explícitos. No colección de hechos implementada por un string. |

El resolvedor valida versión/formato, propietario, finalidad, raíz y dependencias que procedan; recupera sólo contenido autorizado y comprueba integridad y suficiencia para la actuación. Para un nuevo registro, lo imprescindible debe ser recuperable y conservarse junto al hecho; una captura de condiciones incompleta no pasa a válida por tener un identificador. Los cambios concurrentes se controlan antes de anunciar conservación válida, sin elegir silenciosamente entre dos condiciones incompatibles.

Resultados técnicos distinguibles: resuelta; ausente permitida; formato/versión incompatibles; identidad/versión no encontrada; propietario/finalidad/raíz incompatibles; no autorizada; ciclo/dependencia inválidos; contenido incompleto o histórico no recuperable; precisión temporal insuficiente; conflicto concurrente. Su comunicación no divulga contenido protegido ni transforma fallos en vacío, cero o completitud fundada.

| Caso de aceptación técnica prevista | Resultado exigido |
|---|---|
| El valor efectivo era false o cero | Recuperarlo como informado, sin fallback por falsedad numérica/lógica. |
| Valor procedía de general porque no había particularización | Conservar valor y origen general utilizados; no sustituirlos por una particularización creada después. |
| Configuracion o definición necesaria inválida al resolver | No ocultar el problema mediante fallback o versión ajena. |
| Norma o URL cambió tras la operación | Recuperar contenido/condición aplicada o declarar límite; no aplicar automáticamente el texto vigente al pasado. |
| Rv pertenece a otro propietario o finalidad | Rechazar su uso aunque las fuentes originales coincidan. |
| Rv depende de sí misma o cierra un ciclo | Impedir la dependencia y conservación anunciada como completa. |
| Rp refiere efecto cuyo destino no es el destino actual | Rechazar por raíz incompatible. |
| Rp refiere aplicación concreta de un Pago | Comprobar identidad y relación explícita; no seleccionar la última aplicación. |
| Miembro de conjunto cambió en una nueva versión | Mantener el conjunto/miembro original, sin resolver por ordinal o lista actual. |
| Corrección conocida después, con efectividad anterior | Diferenciar consulta efectiva revisada y reconstrucción de lo conocido al corte. |
| Fecha parcial no permite decidir el corte solicitado | Comunicar precisión insuficiente o limitar alcance; no fabricar hora/día. |
| Historia incompleta o cambio concurrente de condiciones | Limitar consulta o impedir registro que necesita esos datos; no saldo cero o captura íntegra ficticios. |

### 4.8. Contrato técnico de normalización y cálculo de efectos

**Alcance.** Define la preparación y reducción de contribuciones económicas bajo un alcance y reglas aplicadas determinados, usando las siete clases consolidadas y las referencias de §§4.6–4.7. Separa la magnitud de una aplicación, exigencia/satisfacción de obligación, disponibilidad de Pago e incidencia contable. No es todavía un motor ejecutado, saldo persistente, fórmula universal de rentabilidad o política monetaria. Fuentes funcionales: §§4.1.1–4.1.2/4.2–4.3 y contratos de CU-024–029/084/098–100 conservados.

#### 4.8.1. Entrada, alcance y contribución normalizada

La entrada identifica propietario/elemento y criterio de consulta, moneda y unidad comparables, cortes efectivos/de conocimiento cuando correspondan, hechos y relaciones recuperables, reglas aplicadas y cobertura necesaria. La autorización y las condiciones de selección se comprueban por actuación y contenido. No se consideran todos los movimientos indirectamente alcanzables ni se cambia el alcance para poder obtener una cifra.

Cada contribución calculable conserva, como información técnica de la evaluación:

| Componente | Contenido necesario |
|---|---|
| Identidad de consecuencia | Identidad estable de la consecuencia económica que se está contando en esa proyección, con hecho/episodio y parte suficientes. No nombre, cantidad o participante como clave de deduplicación. |
| Evidencia y representaciones | Referencias a hecho funcional, efecto, aplicación o apunte que la explican, distinguiendo el que aporta la consecuencia de los que son soporte o representación del mismo hecho. |
| Destino y dimensión de proyección | Raíz interna y magnitud sobre la que actúa; pueden diferir del destino directo del efecto sólo por una proyección explícita y validada de la regla. |
| Magnitud y unidad | Decimal exacto conocido y moneda/unidad compatibles. No float binario, conversión, redondeo o tolerancia improvisados. |
| Sentido y alcance | Aumento o reducción de esa magnitud, parte afectada y regla aplicada que justifican el signo de la contribución. No signo universal desde «devolución», «gasto» o «compensación». |
| Contexto histórico | Fecha/episodio, condiciones aplicadas y cobertura/procedencia suficientes para el corte solicitado. |

Esta información no crea una nueva clase del dominio o atributo en el perfil. Es el contrato del resultado intermedio que deberá producir el futuro mecanismo de evaluación. La identidad de consecuencia y su correspondencia se conservarán o reconstruirán desde hechos y reglas verificables, sin inventarlas para hacer coincidir cantidades.

Una cuantía ausente o condición no numérica admitida no se normaliza como cero. Puede determinarse una conclusión cualitativa cuando su regla lo permita, pero no completar con ella una suma numérica que necesita importe. Monedas no comparables forman grupos separados; sin identificación o compatibilidad suficiente, esa magnitud queda indeterminada. La precisión y política monetaria son condiciones previas de ejecución, no resueltas por esta reducción algebraica.

#### 4.8.2. Secuencia de evaluación y doble cómputo

1. Resolver alcance, referencias, hechos, partes y condiciones aplicadas; reunir antecedentes pertinentes y determinar cobertura. Falta de un dato esencial de una propuesta de escritura impide registrar; una consulta puede conservar partes conocidas con límites.
2. Identificar las magnitudes base y las contribuciones de hechos admitidos al corte. Estados, activo y timestamps no sustituyen el fundamento de inclusión/exclusión. Pago registrado no implica importe disponible íntegro ni aplicación válida para todo uso.
3. Interpretar cada efecto en su destino y dimensión directos. Exigir modalidad/contexto, sentido, magnitud o condición y regla suficientes. Conservar efectos cualitativos y límites fuera de sumas que no puedan justificarse.
4. Proyectar consecuencias a otras magnitudes sólo cuando la regla aplicada declare el vínculo, destino y parte y permita determinar la contribución. No propagar una devolución o compensación a todas las dimensiones por su nombre.
5. Reunir correspondencias de representaciones de una misma consecuencia, verificar su identidad y escoger una sola contribución canónica por destino/dimensión/alcance. Conservar las demás como procedencia o soporte, sin añadir otra cantidad.
6. Detectar incompatibilidades: representaciones que pretenden expresar la misma consecuencia con magnitudes o alcances distintos, proyecciones sin fundamento, doble consumo o datos históricos no recuperables. No elegir por fecha de creación, mayor id o preferencia arbitraria de clase.
7. Agrupar únicamente contribuciones comparables y reducirlas con el sentido justificado. Preparar magnitudes completas o parciales con su traza, cobertura y límites; no redondear cada paso con una política supuesta.
8. Revalidar autorización y vigencia suficiente, conservar fundamento realmente exigible y comunicar el resultado permitido conforme al contrato de consulta. La evaluación no repara datos, crea movimientos o modifica hechos consolidados.

**Correspondencia frente a corrección posterior.** Cabecera de RectificacionEconomica, RectificacionEconomicaEfecto y apunte correspondiente pueden representar una misma consecuencia. No sumar los tres importes. Sin embargo, el nuevo episodio que corrige una consecuencia anterior conserva su propia contribución y antecedente: no se deduplica con el anterior por compartir importe, destino o participante. Ambos hechos se mantienen y su combinación produce el cambio justificado.

La regla de proyección y su correspondencia se identifican en la unidad rv de regla/condiciones aplicadas de §4.7, con fuentes, raíz, dimensión, parte y consecuencias que cubre cada representación. Una descripción libre de contexto_correspondencia o una coincidencia numérica no basta para declararlas equivalentes. Si la consecuencia aparece tanto por una aplicación como por efectos directos, debe determinarse si son la misma incidencia o incidencias distintas antes de sumarlas. Falta de esa correspondencia limita la cifra; no autoriza omitir un hecho o duplicarlo.

La identidad de consecuencia es específica de una proyección: una misma aplicación tiene incidencias distintas sobre satisfacción de su obligación y disponibilidad de su Pago. Ambas pueden presentarse, pero no se suman entre sí como una tercera magnitud. Varias rutas o causantes que alcanzan la misma incidencia de un apunte tampoco producen contribuciones adicionales.

#### 4.8.3. Magnitudes por dimensión y ecuaciones condicionadas

Para una magnitud homogénea determinada, cada aumento conocido aporta su cuantía y cada reducción conocida resta su cuantía. El signo se utiliza en el cálculo de esa proyección; no se guarda modificando el importe original o inventando importes negativos en las clases. La suma se realiza sobre consecuencias normalizadas y no sobre todas las filas recuperadas.

| Magnitud | Base y contribuciones admisibles |
|---|---|
| Aplicación interpretada | Importe propio de PagoObligacion y consecuencias admitidas sobre su dimensión aplicacion_pago, con partes/episodios identificados. Referenciar la aplicación o marcarla rectificada no basta para anular su importe. |
| Exigencia interpretada de obligación | Importe/condición inicial de ObligacionEconomica y consecuencias sobre exigencia_obligacion. Ajuste, exención o anulación necesitan fundamento y efecto, no una etiqueta que sustituya el hecho. |
| Satisfacción interpretada de obligación | Aplicaciones y otras consecuencias admitidas que satisfacen esa obligación, incluidas correcciones/proyecciones explícitas sobre satisfaccion_obligacion. No sumar nuevamente la misma incidencia mediante Pago, aplicación, efecto y apunte. |
| Disponible aplicable de Pago | Magnitud del Pago efectivamente admitida para aplicación, menos incidencias de aplicaciones y más/menos efectos determinados sobre su disponibilidad. El importe nominal registrado no se considera siempre disponible. |
| Incidencia contable interpretada | Magnitud y criterio del apunte en su contexto, con correcciones y correspondencia con movimientos del mismo hecho. Naturaleza/concepto y regla determinan su interpretación; no doble partida, resultado contable o rentabilidad deducidos de un signo universal. |

Cuando todas las partes y reglas necesarias sean numéricas, compatibles y suficientemente cubiertas:

**Aplicación interpretada = aplicación base + suma de sus variaciones admitidas.**

**Exigencia interpretada = exigencia base + suma de sus variaciones admitidas.**

**Diferencia de obligación = exigencia interpretada − satisfacción interpretada.**

**Disponible aplicable = fondos admitidos del Pago − consumo admitido por aplicaciones + suma de otras variaciones de disponibilidad.**

«Otras variaciones» excluye las ya incorporadas en el consumo interpretado: la misma liberación de una aplicación no se cuenta otra vez como aumento independiente de disponible. La satisfacción interpretada sigue la misma exclusión de incidencias ya incorporadas mediante aplicaciones. La regla debe identificar qué aporta cada término antes de evaluar estas expresiones.

Estas ecuaciones no se aplican a magnitudes desconocidas, incompatibles o cualitativas como si fueran cantidades. Una diferencia negativa se comunica con su significado y alcance —por ejemplo, exceso sobre exigencia cuando la regla permite interpretarlo—; no se convierte automáticamente en devolución, crédito disponible, otra obligación o saldo utilizable. No truncar a cero y ocultar el desfase. Un disponible negativo o un conjunto incoherente requiere explicación/conflicto y bloquea una nueva aplicación que pretenda consumir disponibilidad inexistente; no se corrige editando hechos históricos.

Que una aplicación haya cambiado puede requerir consecuencias sobre satisfacción o disponibilidad, pero su proyección debe estar determinada por la regla aplicada. No suponer liberación de fondos o reducción de satisfacción sólo por una referencia de rectificación. Una devolución de fondos todavía no aplicados, por ejemplo, puede reducir únicamente el disponible sin deshacer una aplicación válida; una compensación admitida puede afectar satisfacción sin entrega de dinero. El caso concreto determina las consecuencias.

#### 4.8.4. Ejemplos aritméticos bajo reglas expresas

Los siguientes ejemplos utilizan una misma moneda/unidad M, cantidades exactas y cobertura completa. Las consecuencias indicadas son premisas de cada ejemplo, no políticas universales. No aplican redondeos, tipos de cambio o tolerancias.

| Caso | Premisas expresas | Resultado de la proyección |
|---|---|---|
| Base | Exigencia 100; fondos admitidos de Pago 100; aplicación efectiva 60 | Satisfacción 60; diferencia 40; disponible 40. |
| Reducción de aplicación | Sobre la base, un efecto reduce aplicación en 20 y la regla declara reducción de satisfacción y liberación del mismo consumo | Aplicación 40; satisfacción 40; diferencia 60; disponible 60. La misma liberación no se añade otra vez si hay una representación directa equivalente. |
| Devolución de parte no aplicada | Sobre la base, devolución realizada de 20; la regla reduce los fondos disponibles sin alterar la aplicación de 60 ni la exigencia | Satisfacción 60; diferencia 40; disponible 20. No reducción ficticia de la aplicación. |
| Compensación sin entrega | Sobre la base, compensación admitida de 10 que aumenta satisfacción y no modifica disponibilidad del Pago | Satisfacción 70; diferencia 30; disponible 40. No Pago material de 10 creado por el cálculo. |
| Corrección contable con dos representaciones | Gasto de 40 y consecuencia adicional de gasto 10 representada por nuevo apunte y efecto correspondiente; la regla acredita que ambos expresan la misma adición | Gasto atribuible 50 dentro de ese criterio; no 60 por sumar dos veces la adición. Ambos registros siguen visibles en su detalle propio. |

El detalle de movimientos y la vista de magnitudes corregidas conservan criterios diferentes. Un extracto no elimina un apunte real para ocultar duplicación de cálculo: muestra sus referencias y correspondencias; la agregación selecciona una representación por consecuencia según el criterio declarado. No mezclar sumas de movimientos con magnitudes ya corregidas sin comprobar su correspondencia.

#### 4.8.5. Resultado, cobertura y aceptación

El resultado técnico conserva alcance/cortes, grupo de moneda/unidad, magnitudes que pudieron determinarse, contribuciones canónicas y sus fuentes, correspondencias usadas, reglas aplicadas y límites. Puede ser completo, parcial o indeterminado para cada magnitud; no requiere crear una clase ResultadoEconomico o guardar un saldo editable. Un resultado de lectura no se transforma en entrada económica autoritativa para futuros cálculos.

Satisfacción completa de AlumnoActa/Acta necesita cobertura de todas las obligaciones y condiciones pertinentes, no sólo diferencia numérica cero de una parte conocida. Cobro, dinero disponible y rentabilidad siguen siendo conclusiones distintas. Se conserva la independencia académica y la decisión del Gestor bajo sus reglas responsables. Ninguna de estas sumas cambia por sí sola estado, autorización, cierre o continuidad del Acta.

| Caso de aceptación técnica prevista | Resultado exigido |
|---|---|
| Pago, aplicación y apunte expresan el mismo ingreso de fondos | Distinguir sus incidencias y no sumar sus importes como ingresos diferentes. |
| Efecto y apunte corresponden a una misma corrección | Una contribución por consecuencia/proyección, con ambas fuentes conservadas. |
| Dos correcciones legítimas con igual importe y destino | Mantener ambas identidades y sus consecuencias; no deduplicar por semejanza. |
| Cambio de aplicación y efecto directo equivalente sobre disponibilidad | Identificar cobertura/correspondencia y contar la liberación una vez. |
| Devolución de fondos no aplicados | Aplicar sólo consecuencias declaradas; no deshacer aplicación por defecto. |
| Compensación aumenta satisfacción sin Pago | Conservar ese efecto admitido sin crear dinero recibido o disponible. |
| Falta correspondencia necesaria entre dos representaciones | Limitar la magnitud; no escoger clase preferida o sumar ambas a ciegas. |
| Importe ausente, condición cualitativa o monedas incompatibles | Conservar hechos y conclusiones posibles; no suma numérica completa o conversión supuesta. |
| Exceso sobre exigencia o disponible incompatible | Comunicar desfase/conflicto según regla; no truncado a cero o devolución automática. |
| Una obligación de un Acta no es recuperable | Mantener partes conocidas sin declarar toda el Acta cobrada. |
| Hecho conocido después con efectividad anterior | Aplicar cortes de §4.7, no mezclar reconstrucción conocida y situación revisada. |
| Cambia disponibilidad entre valoración y nueva aplicación | Revalidar el conjunto o impedir registro; no consumo múltiple desde una lectura obsoleta. |

### 4.9. Contrato técnico de moneda, precisión, redondeo y reparto

**Alcance y responsabilidad.** Fija las reglas técnicas comunes que necesitan las reducciones de §4.8 y el contenido de la política monetaria aplicada que debe conservarse mediante rv (§4.7). Las elecciones configurables de precisión y política monetaria se centralizan en Configuracion conforme a DC-002 §§14.2.1/14.3; los procesos resuelven allí el valor efectivo. Las condiciones económicas y normativa aplicable delimitan las opciones y excepciones admitidas. No se impone EUR, dos decimales, tolerancia o modo de redondeo universal; tampoco se activa una regla por faltar información. El perfil UML Consolidado permanece intacto.

#### 4.9.1. Moneda y representación de cantidades

**Referencia externa comprobada — 2026-11-14.** ISO 4217 define códigos alfabéticos de tres letras y relaciones con unidades menores. SIX publica y mantiene las listas actuales e históricas. Fuentes primarias: ISO 4217 y listas de SIX. Se adopta el código alfabético como representación de moneda; las reglas de cálculo siguientes son decisiones del proyecto, no reglas de negocio atribuidas a ISO.

El registro técnico de monedas conserva código, denominación/unidad, metadatos de unidad menor conocidos, estado temporal de referencia, fuente y revisión utilizados. El subconjunto admitido por la Empresa/actuación se determina expresamente. Estar en la lista de ISO no habilita automáticamente monedas, fondos o metales para cualquier operación. La importación/actualización de listas requiere validación y no se declara ejecutada por este contrato.

Los atributos moneda conservan el código alfabético canónico en mayúsculas. Símbolos, nombres traducidos o texto «euro» no son la representación persistida. La selección puede mostrarse por nombre y código; un dato importado sólo se convierte mediante correspondencia verificada y conservando procedencia. No deducir moneda del domicilio, idioma, Empresa o valor por defecto de un atributo. Un código no admitido o ambiguo no se sustituye por EUR.

Una moneda retirada puede seguir interpretándose en hechos históricos autorizados, sin volver a ofrecerla por defecto para nuevos usos. Se conserva la revisión/definición aplicada; actualizar el catálogo no convierte importes anteriores o cambia su unidad. Para sumar o comparar se comprueba la misma unidad monetaria y contexto, no sólo un símbolo o código aparentemente coincidente.

**Decimal exacto.** La magnitud se interpreta mediante coeficiente entero y escala decimal, sin float/double binario. El intercambio técnico usa texto decimal sin notación exponencial, separador de miles o símbolo monetario, con punto decimal; la presentación local puede usar otro formato sin alterar el valor. La normalización elimina ceros redundantes conservando la misma cantidad, no suple ausencias ni redondea. NaN, infinito y formas ambiguas no son importes válidos. El signo negativo analítico de un desfase no convierte en admisible un importe negativo en un atributo que conserva magnitudes positivas o no negativas.

Límites de longitud, rango, dígitos y escala soportados se fijarán con el motor y bibliotecas antes de persistencia ejecutable. Si un valor excede la capacidad, se rechaza o delimita la operación según su contrato; no se trunca, desborda o aproxima silenciosamente. El diseño físico no se deduce del nombre Decimal del UML.

#### 4.9.2. Política aplicada y momentos de cuantización

| Dato de la política del uso concreto | Condición |
|---|---|
| Moneda/unidad admitidas y revisión | Identificar la unidad utilizada y metadatos de catálogo aplicables; no una moneda anónima o conversión implícita. |
| Escala o quantum exigible por magnitud | Determinar el incremento mínimo admisible para el registro/resultado de ese uso. La unidad menor es metadato de referencia, no una orden universal de redondear todo cálculo intermedio a esa escala. |
| Etapa de cuantización | Precisar si corresponde al resultado final, a una línea/componente exigido por su regla, al reparto o sólo a presentación. No intercambiar esas etapas. |
| Operador de redondeo | Elegir expresamente el operador soportado cuando la cuantización pueda perder fracción. Si el resultado ya es representable, no introducir variación. Sin operador necesario definido, no redondear por defecto. |
| Regla de reparto y residuos | Identificar conjunto, base, cuotas/porcentajes o pesos, cobertura total/parcial, algoritmo y desempate cuando procedan. No cien por cien para cada causante. |
| Cero, límites y tolerancia | Respetar positividad/admisión de cero propia de cada clase/operación; distinguir comparación exacta de una tolerancia expresamente autorizada. No reemplazar datos imprescindibles desconocidos. |
| Componentes/impuestos y excepciones | Conservar regla y tratamiento aplicables, incluidos componentes conocidos/ausentes y prioridad normativa pertinente. No tipo fiscal o suma de componentes universal supuestos. |

La política de cálculo se obtiene de Configuracion mediante la definición y valores tipados responsables de DC-002 §§14.2.1/14.3: posiciones decimales intermedias, quantum de resultado y operador tienen definiciones iniciales expresas. Los demás factores, tolerancias, reparto/desempate y elecciones configurables se incorporan allí con contrato suficiente antes de utilizarlos; no se mantienen literales o selecciones independientes en cada pantalla o algoritmo. El alcance por moneda/magnitud y las excepciones admitidas se definen para el uso; el valor genérico no se aplica a un contexto incompatible.

La política resuelta y sus fuentes/valores efectivos forman parte de rv como evidencia de lo aplicado, no como segunda configuración editable. Se conserva la resolución general/específica de DC-002, sin JSON o texto arbitrario que eluda sus representaciones tipadas. Las definiciones añadidas no acreditan contenidos reales cargados ni autorizan valores por defecto implícitos.

Las elecciones concretas de Empresa, moneda, escala, operador o tolerancia deben estar determinadas antes de activar el uso que las requiere. Este apartado completa el contrato del mecanismo; no decide por una Empresa todos esos valores ni acredita que estén cargados. Cambiar una política no reescribe hechos previos: nuevas actuaciones conservan lo efectivamente aplicado y sus consecuencias propias.

El valor económico recibido/conservado no se reduce silenciosamente para caber en una escala. Cuando una regla admite cuantizar una propuesta o resultado, conservar valor de partida, valor resultante, diferencia y fundamento/etapa necesarios. Una corrección de un hecho consolidado sigue el mecanismo de rectificación, no una nueva conversión de almacenamiento del mismo dato. Mostrar menos decimales tampoco cambia el importe autoritativo o prueba que una obligación esté satisfecha.

#### 4.9.3. Operadores y aritmética

Se admiten inicialmente los siguientes operadores técnicos cuando la política los seleccione. No son valores de un nuevo Estado o clase; nombran algoritmos definidos, cuya incorporación al software deberá probarse. Otra regla que exija un operador diferente necesita su contrato y soporte antes de ejecutarse; no se sustituye por el más parecido.

| Operador | Definición |
|---|---|
| Exacto | Sólo admitir el resultado si ya es múltiplo del quantum de destino; rechazar pérdida de fracción. No es truncar ni redondear al más próximo. |
| Más próximo, empate al par | Elegir el múltiplo del quantum más cercano; en distancia exactamente igual elegir el de coeficiente entero par en esa unidad. |
| Más próximo, empate alejándose de cero | Elegir el múltiplo más cercano; en empate exacto elegir el de mayor valor absoluto. No confundir con redondear siempre hacia arriba. |

Suma, resta y multiplicación conservan el valor exacto dentro de los límites soportados. En divisiones que no terminan en decimal, mantener relación exacta suficiente —por ejemplo, numerador/denominador o cociente/resto— hasta la cuantización definida, o aplicar la precisión intermedia y operador resueltos desde Configuracion en la etapa que el contrato del uso admita. No convertir un decimal periódico en aproximación binaria ni inventar una precisión interna para decidir residuos.

Para comparar cuantías de misma unidad, la comparación técnica es exacta mientras no exista una tolerancia de negocio explícita aplicable. Una tolerancia admitida puede fundamentar una conclusión bajo su regla, pero no cambia la diferencia real a cero, el importe recibido o los hechos. No autoriza consumir fondos inexistentes ni transformar un exceso en devolución/anticipo. Positividad, cero y límites continúan bajo §4.1 y el contrato de la operación.

Cuando una regla concreta define total como base más impuestos u otros componentes, se comprueba su relación con las etapas y redondeos establecidos. Un impuesto ausente no equivale a cero. Un total conocido por una fuente puede conservarse sin inventar componentes desconocidos; no se presenta como total calculado desde ellos. Si base, impuestos y total conocidos son incompatibles según la regla exigible, no se corrigen silenciosamente para que cuadren.

#### 4.9.4. Reparto completo y residuos

El reparto distingue importe base y conjunto de imputación de otras relaciones contextuales o repartos alternativos. Cada miembro y su peso/cuota se identifica de forma estable; no repartir por el número de rutas hacia Acta, práctica o recurso. Un porcentaje declarado como porcentaje no se convierte en peso relativo para ocultar que no cumple la cobertura exigida. Un reparto parcial necesita su criterio y porción sin fingir reparto completo.

Para reparto completo de una magnitud no negativa que ya sea un número entero de unidades del quantum, se define como algoritmo técnico admisible **restos mayores**:

1. Sea T el número entero de unidades a distribuir y pesos exactos no negativos con suma positiva. La regla debe admitir esos pesos y el conjunto completo; no se aceptan como tales porcentajes incompletos por normalizarlos de oficio.
2. Calcular las cuotas exactas T por el peso de cada miembro dividido por la suma de pesos. No redondear cada cuota antes de comparar sus restos.
3. Asignar a cada miembro la parte entera inferior de su cuota; obtener residuo entero como T menos la suma de asignaciones.
4. Distribuir una unidad adicional a los miembros con mayor resto fraccionario, hasta agotar el residuo. Empates se resuelven por un orden estable expresamente definido y conservado en el contrato de reparto, nunca por orden accidental de consulta, nombre mutable o fecha de exportación.
5. Comprobar no negatividad, número entero de unidades, pertenencia al conjunto y conservación exacta del total. Conservar base, cuotas/pesos, método, desempate, asignaciones y residuo distribuido necesarios para justificarlo.

El algoritmo sólo se utiliza si la regla lo admite para ese reparto; no queda impuesto a toda Empresa por existir. Repartos con importes asignados expresamente pueden conservarlos si satisfacen su contrato, sin volver a distribuirlos mediante otro método. Si el total no es representable en el quantum requerido o falta regla de desempate necesaria, resolverlo antes de conservar la asignación; no cargar el residuo a un causante arbitrario o alterar el total original.

En un reparto completo válido, la suma de importes asignados es exactamente la base distribuida; no se presenta un céntimo como ingreso/gasto nuevo para compensar un error de redondeo. Un porcentaje/importe de un reparto alternativo no se suma al de otro reparto como si ambos fueran una distribución única. No se cambian importes consolidados cuando se añade o retira un causante contextual posteriormente.

#### 4.9.5. Monedas distintas y ejemplos de comprobación

Sin contrato de conversión suficiente no se aplican importes entre monedas incompatibles ni se comunica un total único. Mostrar subtotales por moneda no ejecuta conversión. Si una operación exige cambio, debe disponer previamente de origen/destino, cantidad/tasa y dirección, fuente y momento, política de precisión/etapa, importes resultantes y diferencia conforme a su regla. Este contrato no activa conversión de divisas ni consulta cotizaciones; tampoco fija tasas, comisiones o cuentas.

Los ejemplos siguientes usan escala dos y quantum 0.01 sólo como premisa de comprobación, sin moneda o política por defecto:

| Ejemplo | Resultado bajo la regla indicada |
|---|---|
| Suma decimal exacta 0.10 + 0.20 | 0.30; no residuo binario que deba corregirse con tolerancia. |
| Cuantizar 1.005 | Exacto: no representable; empate al par: 1.00; empate alejándose de cero: 1.01. |
| Dos importes 0.005, cuantización al par por línea | 0.00 + 0.00 = 0.00 en ese criterio. |
| Los mismos dos importes, sumar antes y cuantizar al final | 0.010 → 0.01. No intercambiarlo con el criterio anterior; la etapa debe estar declarada. |
| Reparto completo 1.00, tres pesos iguales y orden estable a/b/c, método restos mayores | 0.34, 0.33 y 0.33; suma 1.00, sin tres cuotas 0.33 que oculten un residuo. |
| Diferencia exacta 0.01 sin regla de tolerancia | Conservar la diferencia; no convertirla en cero, condonación o Pago ficticio. |

**Aceptación técnica prevista:** código de moneda válido/admitido frente a símbolo o código desconocido; moneda histórica sin conversión; cero frente a ausencia; decimal exacto y rechazo de formas no finitas; pérdida de precisión/rango; cada operador en empate y valor ya representable; etapas de cuantización diferentes; reparto con empates y residuo; porcentaje incompleto; componentes/impuestos desconocidos o incompatibles; monedas distintas; tolerancia no equivalente a cambio de hechos. Son doce grupos de pruebas futuras, no pruebas del sistema ejecutadas.

### 4.10. Contrato técnico de estimaciones económicas y sus versiones

**Alcance.** Concreta la representación lógica que necesita la valoración prevista y el seguimiento de §§4.3–4.4. Una estimación expresa información esperada con supuestos y límites; no es un hecho económico realizado. Este contrato no añade clases, atributos, asociaciones, métodos o estados UML, ni un nuevo procedimiento de edición/aprobación. Define cómo identificar, conservar e interpretar una estimación cuando un proceso responsable la aporte o requiera conservarla. CU-100 sigue siendo una consulta, no un alta de presupuestos.

#### 4.10.1. Serie, escenario y versión conservada

Una serie de estimaciones tiene identidad técnica estable y pertenece a exactamente un Acta y contexto de Empresa, criterio económico, alcance y escenario identificables. Dos alternativas —por ejemplo, distinta participación prevista— no se confunden con revisiones sucesivas de una única alternativa: sus escenarios se distinguen. El criterio declara si se valora ingreso/gasto reconocido, tesorería u otra medida admitida; no se suman como si fueran la misma magnitud. Una serie puede contener grupos por moneda, separados y sin conversión implícita.

Cada versión conservada tiene identidad propia, serie, revisión estable, momento de conservación, contexto/autor u origen pertinentes y contenido sellado. Puede tener cero o un antecedente de la misma serie; el primero no lo necesita y los posteriores conservan el antecedente que revisan. No hay ciclos, numeración reutilizada o selección de la versión «más nueva» por el mayor id o updated_at. Una derivación desde otro escenario conserva su procedencia sin introducir un antecedente que mezcle series. El identificador técnico no sustituye el nombre legible del Acta, escenario y revisión mostrados al Gestor.

El contenido conservado no se sobrescribe al cambiar una tarifa, previsión de alumnos, recurso o fecha. Una reevaluación que deba conservarse produce otra versión con fundamento de la variación. Una propuesta todavía no conservada no se anuncia como versión recuperable. Una versión puede registrar cobertura limitada: conservarla no acredita que permita todas las conclusiones. No se exige guardar todas las consultas o cada simulación transitoria por el mero hecho de calcularlas.

| Contenido lógico de una versión | Condición |
|---|---|
| Propietario y alcance | Acta/contexto de Empresa, escenario, criterio, periodo/horizonte y cortes funcional/de conocimiento que requiera la valoración. |
| Procedencia y supuestos | Fuentes identificables, participación/cantidades previstas, disponibilidad conocida, condiciones y límites; distinguir dato observado, propuesta y supuesto. |
| Partidas | Identidades estables, concepto/función y atribución pertinente; cantidad/unidad, precio/factor o importe directo conocido; moneda y base de cálculo explícitas. |
| Configuración y reglas aplicadas | Perfil/revisión y valores efectivos utilizados, con origen propio/general, precisión, redondeo, reparto y demás elecciones configurables que influyeron; contenido pertinente recuperable. |
| Correspondencias | Partes previstas cubiertas por hechos conocidos, pendientes o retiradas conforme a su fundamento; fuentes y cantidades de cobertura, sin equivalencia inferida sólo por importe. |
| Resultados y límites | Desglose y totales por magnitud/moneda, cobertura conocida y partes indeterminadas; conclusión estimada identificada. |
| Revisión | Antecedente cuando corresponda, motivo y diferencias interpretables; no sobreescribir el contenido anterior para fingir continuidad. |

Una partida conserva su identidad entre revisiones sólo si mantiene el mismo significado funcional. Su posición en una lista o denominación no es su identidad. Si se retira o cambia sustancialmente, la versión nueva lo explica sin borrar las anteriores ni reutilizar su identificador para otra partida. Las relaciones con práctica, Persona, Buque u otro recurso permiten atribución contextual; no generan por sí solas un coste ni atribución íntegra a todas las rutas. Bases, conjuntos y cuantías imputadas se distinguen conforme a §§4.2/4.8/4.9.

La representación persistente de series/versiones/partidas se concretará en el diseño de datos como soporte técnico de este contrato. No se incorpora por ello una clase conceptual Presupuesto o Rentabilidad, una columna saldo, ni un prefijo nuevo en las referencias de §4.6. Acta y fuentes internas pueden identificarse mediante las referencias ya admitidas; los identificadores de estas versiones no se hacen pasar por ri, rv o rp sin un uso expresamente admitido.

#### 4.10.2. Configuración aplicada y selección histórica

Los valores configurables se resuelven desde Configuracion según DC-002 §§14.2.1/14.3. Una estimación no dispone de una segunda configuración editable. Si una actuación admite cambiar un factor, se utiliza el parámetro y ámbito definidos para ese uso; no se elude la resolución mediante un campo de simulación sin contrato. Cantidades observadas, importes de una oferta concreta y hechos reales conservan su propia fuente, sin convertirse en parámetros generales por participar en un cálculo.

La versión conserva sólo los valores, reglas y fuentes que influyeron, con revisión y procedencia suficientes para repetir o explicar su resultado. Consultar una versión anterior no vuelve a resolver esos valores desde la configuración vigente. Cuando proceda citar un rv existente, se comprueban propietario y finalidad de §4.7; no se reasigna una captura de otro propietario a la estimación ni se amplían sus usos por analogía. El soporte técnico de la versión conserva sus propios datos aplicados cuando no exista una referencia admitida que los represente.

La selección de una versión identifica Acta, escenario, criterio, alcance y revisión solicitados, con autorización actual. Si se pide la última conocida a un corte, debe estar conservada y ser recuperable conforme a ese corte, con sucesión válida y significado compatible; no se toma automáticamente la actual. Una versión registrada posteriormente con datos de efectividad anterior no existía como previsión conocida antes de su registro. Falta de hora/precisión, fuentes o historial suficientes se comunica como límite.

Una nueva revisión con datos actuales es una nueva valoración, no una reconstrucción probada de lo que se habría estimado en el pasado. Comparar dos revisiones exige mostrar cambios de supuestos, configuración, hechos conocidos, alcance o cobertura. Si no son comparables, se muestran por separado y no se atribuye toda diferencia a una desviación de coste.

#### 4.10.3. Realización, pendiente y proyección final

El proceso recibe hechos suficientemente interpretados conforme a §4.8 y estimaciones pertinentes al mismo criterio, alcance y moneda. Para cada partida identifica qué parte funcional ya está cubierta y cuál se sigue estimando. La correspondencia puede ser parcial o involucrar varios hechos; debe conservar fuente, unidad y base de cobertura verificables. No se deduce de compartir Persona, recurso, importe, nombre o fecha.

Cuando las partes realizadas y pendientes son compatibles, disjuntas y cubren el alcance declarado:

* **Proyección final de la magnitud = importe realizado interpretado + estimación de la parte pendiente.**
* **Resultado económico previsto = ingresos proyectados − costes/gastos proyectados**, sólo bajo criterio y cobertura suficientes.
* **Desviación frente a referencia = proyección comparable − referencia conservada**, con interpretación según la magnitud; una desviación positiva de coste no equivale a un mayor beneficio.

Estas relaciones no son una fórmula universal de margen. La regla del margen sigue requiriendo base/denominador y condiciones suficientes. El cobro o pago realizado conserva su medida separada y no sustituye ingreso o gasto reconocido. Tampoco se deduce la situación de pago de AlumnoActa desde la previsión.

La estimación total original no se suma de nuevo al realizado. El importe pendiente tampoco se obtiene por rutina restando el gasto real al coste originalmente previsto: cantidad realizada y precio real pueden diferir del supuesto inicial. Se determina la cantidad/alcance funcional pendiente y su factor aplicable, o se utiliza una estimación restante directa suficientemente fundamentada. Si la fuente aporta una previsión final total, se identifica como tal; no se añade una segunda vez el realizado ni se presume su desglose.

Cero pendiente requiere fundamento de cobertura o retirada del alcance; no se infiere de ausencia de partidas. Una actuación cancelada o un trabajo terminado no eliminan obligaciones, costes o correcciones ya existentes. Si no puede determinarse la parte pendiente, se comunica el resultado conocido y el límite de la proyección final. Distintas monedas, criterios o coberturas incompatibles conservan subtotales separados; no beneficio cero, conversión o previsión completa ficticios.

La revisión de una estimación no registra Pagos, obligaciones, aplicaciones o apuntes, ni provoca RectificacionEconomica. Si se necesita corregir un hecho real, sigue su procedimiento propio. Auditoria, cuando esté habilitada y corresponda, puede complementar la actuación; las versiones y su interpretación no dependen de que la Empresa utilice Auditoria.

#### 4.10.4. Conservación coherente y ejemplos de comprobación

La conservación comprueba autorización, identidad/serie, antecedente esperado, fuentes y revisión coherente de Configuracion, integridad de partidas y correspondencias, criterio monetario y cobertura declarada. Ante dos propuestas concurrentes sobre el mismo antecedente no se elige silenciosamente la que llega última: se comunica conflicto y se exige resolver qué nueva revisión representa cada propuesta. El aporte inicial, identidad/repetición de solicitudes y condición común de confirmación se concretan en §4.11. La estrategia física y recuperación/reintento requieren implementación y pruebas; no se acredita control transaccional ejecutado.

La recuperación comprueba integridad, autorización y disponibilidad de lo necesario antes de comunicar una versión como interpretable. Ausencia o acceso restringido a una fuente no se repara con el valor actual, una partida de otra versión o cero. No se anuncia conservación íntegra si su requisito no se ha satisfecho; se comunica el alcance realmente obtenido sin borrar versiones anteriores. Los historiales funcionales conservan su responsabilidad aunque Auditoria esté deshabilitada.

Los ejemplos usan una única moneda M, un criterio de ingreso/gasto reconocido y cantidades exactas; los precios configurables de cada revisión se suponen resueltos desde Configuracion. No son valores de arranque ni una tarifa universal:

| Ejemplo | Datos y fundamento | Resultado |
|---|---|---|
| Previsión inicial | Diez horas previstas a 10 M/h; ingresos esperados 200 M; cobertura suficiente de ambos conceptos. | Coste previsto 100 M; resultado previsto 100 M. No ingreso, gasto o Pago real creado. |
| Seguimiento con precio realizado distinto | Cuatro horas realizadas con gasto reconocido 48 M; quedan seis horas a 10 M/h. Ingreso reconocido 80 M y pendiente estimado 120 M. | Coste final proyectado 48 + 60 = 108 M; ingreso final 200 M; resultado previsto 92 M. Desviación de coste +8 M frente a la previsión inicial; resultado conocido 80 − 48 = 32 M. |
| Revisión de factor configurable | Mismos hechos conocidos; nueva revisión de Configuracion fija 12 M/h para las seis horas pendientes. | Coste proyectado 48 + 72 = 120 M; resultado previsto 80 M. La revisión anterior conserva 108 M y resultado previsto 92 M. |
| Cobertura pendiente insuficiente | Gasto conocido 48 M; no hay cantidad o estimación restante suficiente. | Conservar 48 M conocido y limitar coste final; no 48 M como final completo ni cero pendiente. |
| Cobro frente a ingreso reconocido | Del ingreso reconocido de 80 M se han cobrado 50 M; el resto conserva su obligación/aplicaciones propias. | Reconocido 80 M y cobrado 50 M separados; la proyección de 200 M no acredita cobro completo. |

Las tres primeras filas se comprobaron con aritmética decimal exacta; las dos últimas verifican distinciones documentales de cobertura y medida, no ejecución de una aplicación.

| Caso de aceptación técnica prevista | Resultado exigido |
|---|---|
| Previsión sin hechos reales | Interpretarla con supuestos y cobertura; no crear hechos ficticios. |
| Identidad de partida igual entre revisiones | Mantener significado y antecedente; no resolverla por posición. |
| Dos escenarios alternativos | Seleccionarlos explícitamente; no sumar sus previsiones ni confundirlos con una sucesión. |
| Cambio posterior de Configuracion | Nueva revisión usa lo resuelto; anterior conserva valores y procedencia aplicados. |
| Realización parcial a precio diferente | Calcular pendiente por cobertura funcional/regla suficiente; no presupuesto menos gasto real automático. |
| Misma realización relacionada con varias rutas | Contabilizar su contribución una vez en esa proyección, con atribución justificada. |
| Fuente aporta previsión final total | No sumar realizado de nuevo; distinguirla de estimación restante. |
| Parte pendiente desconocida o retirada sin fundamento | Limitar proyección; no inferir cero o cobertura completa. |
| Versión conocida después del corte solicitado | No presentarla como previsión conocida antes; diferenciar revisión retrospectiva. |
| Cambio de criterio, moneda o alcance | Comprobar comparabilidad o separar resultados y explicar límites. |
| Dos propuestas sobre el mismo antecedente | Detectar conflicto; no sobrescribir ni aceptar una sucesión silenciosa. |
| Auditoria deshabilitada o fallo de conservación exigible | Histórico funcional independiente; no anunciar conservación íntegra o inventar registros. |

### 4.11. Aportación de estimaciones e integridad de operaciones económicas

**Alcance y fuentes.** Completa §4.10 con el contrato técnico de recepción/conservación y reúne las garantías de conjunto exigidas por los registros de §§4.1.1–4.1.5. CU-009 — Crear y preparar un Acta, §3.1, ya contempla estimación pertinente y conservación del contexto histórico de preparación. CU-100 — Valorar la rentabilidad de un Acta, §3, consulta fuentes disponibles y no registra/edita previsiones. Se mantienen esas fronteras, Configuracion central y los contratos de referencias, reglas y cálculo de §§4.6–4.10. No se añaden métodos, clases, estados UML o un procedimiento funcional por declarar estas garantías.

#### 4.11.1. Aportación y conjunto mínimo conservado

| Origen / actuación | Admisión y frontera |
|---|---|
| Preparación de Acta — CU-009 | Puede aportar la estimación que el procedimiento necesite y conservar su versión cuando forme parte del contexto que deba mantenerse. Comprobar permiso/contexto de preparación y alcance; no exigir una estimación completa o beneficio positivo para todas las Actas. |
| Consulta de valoración — CU-100 | Recupera versiones o calcula información autorizada según su contrato; no incorpora escritura de partidas, tarifas, revisión o aprobación por utilizar este soporte. Conservar fundamento de una consulta cuando sea exigible no la transforma en un editor. |
| Revisión posterior o aportación externa | Necesita un proceso funcional responsable que admita esa escritura y su autorización, origen y alcance. La estructura técnica está preparada para recibirla, pero no habilita un formulario, importador o tarea automática no definidos. El objetivo se desarrolla en CU-101 — Registrar una estimación económica de un Acta, fuente funcional consolidada, con requisito RF-ECO-011 y variantes inicial/revisión; DA-100 y guía con contraste material cerrado y revisión formal/global registrada. La fase vigente se consulta en sus fuentes. El estudio §31 conserva la selección previa; requisito en RF-000 y CU son sus fuentes funcionales responsables. CU-100 no se convierte en editor. |

La aportación identifica actuación/origen, Acta/Empresa, serie/escenario y criterio, antecedente esperado cuando exista, horizonte/cortes, partidas y correspondencias conocidas, fuentes, supuestos y límites. Distingue estimación total, restante y realizado de §4.10; importes/factores directos requieren su fuente. Los parámetros configurables se resuelven desde Configuracion, sin admitir un literal de entrada que sustituya clandestinamente el valor efectivo.

El receptor comprueba autorización y funcionalidad disponible, pertenencia de serie/antecedente, identidad de partidas, referencias y unidades, reglas monetarias, suficiencia y coherencia de cobertura. Puede conservar una estimación limitada cuando ese alcance esté admitido y se identifique expresamente; no convierte un error de formato, una raíz equivocada o una escritura no autorizada en «incertidumbre económica» admisible.

La unidad lógica de conservación incluye versión, partidas pertinentes, procedencia/condiciones aplicadas, correspondencias, antecedente y evidencia recuperable del resultado de la solicitud. Se valida su integridad conjunta antes de anunciar una versión disponible. No se publica una cabecera con partidas o fundamento imprescindibles todavía pendientes. No se impone una copia universal de todas las fuentes, consultas o de Configuracion: sólo lo necesario para el contrato y la interpretación conservada.

#### 4.11.2. Identidad de solicitud y repeticiones

Cada petición de escritura dispone de una identidad técnica estable dentro del contexto de Empresa, origen y clase de actuación admitidos. El proceso que inicia la actuación debe conservarla para sus repeticiones; no se genera otra porque una respuesta tarde o falle. Esa identidad no es el id del Pago, una referencia comercial, la pareja Pago–obligación o el nombre de una partida.

El registro técnico de solicitudes relaciona esa identidad con la intención normalizada —destinos, antecedente esperado, contenido/alcance y fuentes declarados— y con su resultado comprobado. Es soporte de integridad, no otra clase conceptual, una Auditoria obligatoria o un saldo. La equivalencia de intención preserva cantidades exactas, unidades, ausencia/cero/false y referencias; una huella aislada no sustituye el contenido necesario para comprobarla.

| Situación de la petición | Garantía |
|---|---|
| Misma identidad y misma intención, resultado conservado | Recuperar el resultado ya producido, bajo autorización actual. No crear segunda versión, aplicación, apunte o rectificación. Un cambio posterior de Configuracion no vuelve a ejecutar esa misma petición. |
| Misma identidad con intención diferente | Conflicto explícito. No sobrescribir la anterior ni interpretar la nueva como corrección autorizada de oficio. |
| Misma intención aparente con identidades distintas | No basta para afirmar duplicidad o legitimidad. Contrastar identidad del hecho/origen y antecedentes; episodios distintos de la misma pareja Pago–obligación pueden ser válidos. |
| Petición en curso o resultado todavía no verificable | Comunicar ese límite y reconciliar con la misma identidad. No anunciar éxito, no afirmar que no ocurrió ni iniciar otra escritura equivalente a ciegas. |

La intención declarada y los valores efectivos resueltos se distinguen. Cuando se conserva la actuación, el resultado retiene la revisión y contenido de Configuracion realmente aplicados. Una repetición no mezcla esos datos con los actuales. Una nueva intención posterior —aunque reutilice importes— requiere su nueva actuación/identidad y las reglas de corrección que procedan, sin alterar la solicitud anterior.

La persistencia, alcance de unicidad, duración de conservación y recuperación tras interrupciones de este registro se fijarán con el diseño de datos y ejecución. No se elige una caducidad que permita repetir un hecho histórico todavía recuperable ni se declara implementada la deduplicación por disponer de una clave.

#### 4.11.3. Lectura coherente y confirmación conjunta

Para una escritura se identifican las raíces y dependencias cuyo cambio puede invalidar su fundamento: Pago, obligación, aplicaciones/efectos, antecedentes, serie de estimaciones y configuración/reglas pertinentes según la actuación. Se obtiene una lectura coherente de ese conjunto y una referencia de revisión verificable para comprobar que sigue siendo válida al confirmar. No se exige congelar todo el proyecto ni utilizar la revisión de un objeto ajeno al ámbito.

Antes de conservar se revalidan autorización, disponibilidad funcional y condiciones relevantes de ese mismo conjunto. La garantía debe cubrir altas nuevas en el conjunto, no sólo modificaciones de filas ya leídas: comprobar updated_at de un Pago mientras otra aplicación inserta una fila no protege su disponibilidad. La publicación conjunta del resultado y sus relaciones imprescindibles debe quedar condicionada a una comprobación que impida confirmar propuestas incompatibles contra la misma situación anterior.

Se adopta esta condición técnica común: **comparar la revisión esperada y conservar el conjunto/resultado como una única decisión de confirmación protegida**, o emplear un mecanismo equivalente que garantice el mismo efecto. La estrategia física —bloqueos, nivel de aislamiento, revisiones de agregado u otra garantía verificable— se escogerá con el motor y accesos reales; no basta una lectura previa seguida de escrituras independientes. Cuando se elijan revisiones de conjunto, todas las operaciones que alteren sus cantidades o pertenencia deben participar, incluidas aplicaciones, liberaciones y correcciones.

Un cambio concurrente relevante produce conflicto o nueva evaluación explícita; no mezcla importes obtenidos en momentos diferentes. Repetir la evaluación no autoriza a cambiar la intención, seleccionar otra versión de Configuracion o aceptar otros efectos sin la actuación responsable. Las políticas configurables de espera/reintento se definirán en Configuracion si se incorporan, sin constantes funcionales dispersas ni bucles o número de intentos impuestos aquí.

En consultas se conserva un corte coherente o se comunica la limitación que impida acreditar vigencia/coherencia; no se declara un saldo completo sumando lecturas incompatibles. Una consulta no reserva fondos ni bloquea por sí sola la decisión posterior del Gestor.

#### 4.11.4. Matriz de integridad por actuación

| Actuación | Conjunto / invariante a proteger | Unidad lógica y límite |
|---|---|---|
| Aportar versión estimada | Serie/escenario, antecedente esperado, partidas, correspondencias y configuración aplicada. | Versión interpretable y resultado de petición conjuntos; no sobrescritura o dos sucesores silenciosos de la misma revisión esperada. |
| Registrar obligación | Identidad del hecho/origen, participantes, condición/importes, reglas y consecuencia contable exigible. | Obligación y fundamento/relaciones imprescindibles; apunte/causantes si corresponden o fundamento de su ausencia. No crear Pago por registrar deuda. |
| Registrar Pago | Identidad del hecho, circuito/participantes, comprobación y consecuencia contable aplicables. | Pago y conjunto exigible sin duplicar el movimiento del mismo hecho. Acreditación pendiente admitida para registrar no equivale a disponibilidad para aplicar. |
| Aplicar Pago | Disponibilidad actual del Pago y exigencia/satisfacción de obligación, aplicaciones previas, efectos y regla de exceso. | Aplicación y fundamento conjuntos; ningún conjunto confirmado consume fondos inexistentes. Dos destinos distintos siguen compitiendo por el mismo Pago. |
| Ajuste interno | Antecedentes, efecto propio y condiciones aplicadas. | Nuevo episodio/apunte y causantes exigibles; original preservado. Etiqueta de ajuste no libera fondos o cambia satisfacción automáticamente. |
| Registrar devolución | Hecho material suficientemente comprobado, antecedentes, disponibilidad/parte y efectos que su regla realmente admita. | Devolución, efectos por destino y movimiento correspondiente cuando proceda; correspondencias verificadas. No ejecutar transferencia ni anular aplicaciones por inferencia. |
| Registrar compensación | Combinación admitida, partes/antecedentes y cantidades/efectos todavía utilizables. | Nuevo episodio y efectos necesarios, sin consumir dos veces la misma parte en propuestas concurrentes ni fabricar Pago. |
| Rectificación y sus efectos | Al menos un efecto; cada efecto exactamente un destino admitido; partes/raíces compatibles y antecedentes sin ciclos. | Cabecera, efectos, referencias/condiciones y correspondencia contable exigibles conservados conjuntamente. No cabecera vacía anunciada como rectificación completa. |
| Consultar situación, extracto o rentabilidad | Criterio/cortes, referencias, correspondencias, reglas aplicadas, unidades y cobertura autorizadas. | Respuesta fundada o limitada; no escritura económica, doble cómputo ni acto académico por consultar. |

Cuando haya movimiento interno, se conserva la representación correspondiente al mismo hecho con sus causantes y función principal cuando la operación la exige. La relación de correspondencia evita duplicarlo al reducir efectos (§4.8); no sustituye datos imprescindibles, una regla faltante o la confirmación de todo el conjunto. Las restricciones locales de cada ficha permanecen; la matriz no impone a cualquier apunte requisitos exclusivos de determinadas operaciones.

La atomicidad del registro interno no afirma atomicidad con sucesos externos. Registrar una devolución no entrega dinero; si un hecho ya ocurrió fuera, un fallo de registro no lo deshace ni permite negar su existencia. Su conciliación posterior conserva esa diferencia sin fabricar un segundo hecho material.

#### 4.11.5. Resultados y comprobaciones previstas

Se distinguen resultado conservado con identidad recuperable; repetición de un resultado existente; rechazo comprobado sin nueva operación; conflicto; y resultado no verificable. Son resultados técnicos de petición, no nuevos Estados del dominio. Sólo se anuncia éxito cuando se conoce la conservación del conjunto exigible. Una pérdida de respuesta posterior no transforma un hecho confirmado en inexistente; se recupera mediante la misma identidad y autorización actual. Un resultado pasado recuperable no vuelve a emitir efectos ni atribuye permisos históricos al Usuario actual.

Si la síntesis global resulta limitada después de un registro válido, se mantiene el registro y se comunican su efecto conocido y límites. Si falta una pieza imprescindible de su propio registro, no se anuncia como completo. La implementación deberá resolver cómo impedir publicación parcial y cómo recuperar/reconciliar una interrupción; no se prescribe borrar hechos o ejecutar una compensación funcional automática para ocultarla.

Auditoria sólo interviene cuando esté habilitada y el ámbito/actuación sean auditables. Si su conservación forma parte de una exigencia real del registro, se incluye en las garantías responsables; si no corresponde, su ausencia no bloquea por rutina. Deshabilitarla no elimina versiones de configuración, solicitudes o hechos históricos necesarios para interpretar las operaciones. Los registros técnicos no se presentan como una Auditoria generada de forma oculta.

| Caso de aceptación técnica prevista | Resultado exigido |
|---|---|
| Preparación aporta estimación pertinente sin rentabilidad positiva | Admitir sólo su alcance autorizado; no bloqueo económico universal. |
| Consulta de rentabilidad intenta editar una versión | Mantener la frontera de consulta; escritura requiere proceso responsable. |
| Aportación con partidas válidas pero cobertura limitada admitida | Conservar límite explícito; no declararla completa. |
| Cabecera de versión o rectificación sin piezas imprescindibles | No publicar conjunto completo ficticio. |
| Repetición de petición ya conservada | Mismo resultado recuperable, sin nuevo efecto. |
| Misma identidad con otro importe/destino | Conflicto, no sustitución. |
| Respuesta perdida después de confirmar | Recuperar mediante misma identidad; no segunda escritura o fracaso definitivo supuesto. |
| Configuracion cambia tras una petición conservada | Repetición conserva lo aplicado; una nueva valoración es otra intención. |
| Dos aplicaciones sobre un Pago de 100, por 70 y 60 | El conjunto de ambas no puede confirmarse con disponible 100; conflicto/revaloración de la propuesta incompatible. |
| Dos aplicaciones de 70 y 30 admisibles contra ese Pago | Pueden confirmarse sin superar 100, cada una contra el conjunto válido y reglas propias. |
| Nueva aplicación aparece mientras se registra devolución/liberación | Revalidar el conjunto y la regla de efectos; no usar una lectura anterior aislada. |
| Dos compensaciones consumen la misma parte | Impedir consumo acumulado incompatible aunque cada propuesta aislada parezca válida. |
| Dos revisiones sobre el mismo antecedente de estimación | No sobrescritura ni sucesión silenciosa; resolver conflicto. |
| Nueva fila altera un conjunto sin tocar los registros antes leídos | El control de revisión/confirmación debe detectarlo o impedir la incompatibilidad. |
| Registro válido pero consulta posterior incompleta | Mantener hecho; comunicar alcance conocido y límites. |
| Auditoria deshabilitada o hecho material externo ya ocurrido | Histórico funcional independiente; no Auditoria ficticia ni reversión externa atribuida al registro interno. |

Los importes de los dos ejemplos de aplicación sólo ilustran la condición de no sobreconsumo, bajo misma moneda y todas las demás reglas suficientes. Se comprobó la aritmética 70 + 60 = 130 > 100 y 70 + 30 = 100; no se han ejecutado solicitudes concurrentes ni pruebas de software.

## 5. Catálogos del perfil

La selección de Tipo depende del uso y de Configuracion efectiva, diferenciada de los permisos. Los códigos siguientes documentan opciones iniciales; no acreditan su carga en la base de datos.

| Código funcional | Opción inicial |
|---|---|
| 2229330001 | Generación de obligación |
| 2229330002 | Exigibilidad |
| 2229330003 | Vencimiento |
| 2229330004 | Ajuste de obligación |
| 2229330005 | Anulación de obligación |

| Código funcional | Opción inicial |
|---|---|
| 2229340001 | Realización conocida del Pago |
| 2229340002 | Acreditación conocida |
| 2229340003 | Validación del Pago |
| 2229340004 | Devolución conocida |
| 2229340005 | Regularización conocida |

| Código funcional | Opción inicial |
|---|---|
| 2229350001 | Aplicación del importe |
| 2229350002 | Rectificación de aplicación |

| Código funcional | Opción inicial |
|---|---|
| 2229360001 | Hecho económico interno |
| 2229360002 | Registro contable funcional |
| 2229360003 | Rectificación contable |

| Código funcional | Opción inicial |
|---|---|
| 4100000001 | ingreso |
| 4100000002 | gasto |
| 4100000003 | devolucion |
| 4100000004 | traspaso |
| 4100000005 | ajuste |
| 4100000006 | anulacion |

| Código funcional | Opción inicial |
|---|---|
| 4101000001 | matricula |
| 4101000002 | material |
| 4101000003 | examen |
| 4101000004 | titulo |
| 4101000005 | renovacion |
| 4101000006 | practicas_extra |
| 4101000007 | otros_ingresos |

| Código funcional | Opción inicial |
|---|---|
| 4101010001 | pago_instructor |
| 4101010002 | mantenimiento_buque |
| 4101010003 | combustible |
| 4101010004 | seguro |
| 4101010005 | material_didactico |
| 4101010006 | alquiler |
| 4101010007 | servicios_luz_agua |
| 4101010008 | impuestos |
| 4101010009 | otros_gastos |

| Código funcional | Opción inicial |
|---|---|
| 4101020001 | error |

| Código funcional | Opción inicial |
|---|---|
| 4101030001 | normal |

| Código funcional | Opción inicial |
|---|---|
| 4101040001 | error |

| Código funcional | Opción inicial |
|---|---|
| 4101050001 | error |

| Código funcional | Opción inicial |
|---|---|
| 4132000001 | pagador |
| 4132000002 | beneficiario |
| 4132000003 | origen |
| 4132000004 | destino |
| 4132000005 | responsable |
| 4132000006 | relacionado |
| 4132000007 | principal |
| 4132000008 | secundario |
| 4132000009 | imputacion |
| 4132000010 | recurso |
| 4132000011 | contexto |

| Código funcional | Opción inicial |
|---|---|
| 4131000001 | pago_matricula |
| 4131000002 | pago_practicas |
| 4131000003 | pago_examen |
| 4131000004 | expedicion_titulo |
| 4131000005 | devolucion |
| 4131000006 | reparto_docencia |
| 4131000007 | mantenimiento_buque |
| 4131000008 | alquiler_instalacion |
| 4131000009 | ajuste_contable |

| Código funcional | Opción inicial |
|---|---|
| 4102000001 | efectivo |
| 4102000002 | transferencia |
| 4102000003 | tarjeta |
| 4102000004 | bizum |
| 4102000005 | domiciliacion |

| Código funcional | Opción inicial |
|---|---|
| 2000250001 | pendiente |
| 2000250002 | validado |
| 2000250003 | no_validado |
| 2000250004 | indeterminado |

| Código funcional | Opción inicial |
|---|---|
| 2000240001 | pendiente |
| 2000240002 | parcialmente_satisfecha |
| 2000240003 | satisfecha |
| 2000240004 | ajustada |
| 2000240005 | anulada |
| 2000240006 | no_exigible |

| Código funcional | Opción inicial |
|---|---|
| 2000260001 | aplicada |
| 2000260002 | rectificada |

| Código funcional | Opción inicial |
|---|---|
| 4140000001 | precio_curso |
| 4140000002 | practicas |
| 4140000003 | actividad_adicional |
| 4140000004 | documentacion |
| 4140000005 | material |
| 4140000006 | servicios |
| 4140000007 | tasa_oficial |
| 4140000008 | examen |
| 4140000009 | otro_concepto_justificado |

| Código funcional | Opción inicial |
|---|---|
| 4103000001 | pendiente |
| 4103000002 | confirmado |
| 4103000003 | conciliado |
| 4103000004 | anulado |

| Código funcional | Opción inicial |
|---|---|
| 4150000001 | ajuste_interno |
| 4150000002 | devolucion_realizada |
| 4150000003 | compensacion |

| Código funcional | Opción inicial |
|---|---|
| 4151000001 | exigencia_obligacion |
| 4151000002 | satisfaccion_obligacion |
| 4151000003 | disponibilidad_pago |
| 4151000004 | aplicacion_pago |
| 4151000005 | incidencia_contable |

| Código funcional | Opción inicial |
|---|---|
| 4152000001 | aumenta |
| 4152000002 | reduce |

| Código funcional | Opción inicial |
|---|---|
| 2229380001 | Hecho de rectificación |
| 2229380002 | Comprobación de realización |
| 2229380003 | Efectividad de rectificación |
| 2229380004 | Registro funcional de rectificación |

## 6. Correspondencia y verificación

Contraste documental con `cursos(1).xmi` del 19 de noviembre de 2026: las descripciones de 7 clases, 170 atributos y 24 asociaciones coinciden con las fuentes vigentes. Tipos, multiplicidades y propiedades de las tablas se obtienen de esa exportación. No se ha modificado el modelo por esta transferencia.

Los JPG conservan comprobación visual independiente. El cierre documental no acredita un ERD validado, tablas creadas, controles ejecutados, permisos probados ni persistencia histórica implementada. La asociación tipoFecha de DC-018 está presente en cursos(1).xmi, con propietario Tiempo conforme a la decisión vigente.
