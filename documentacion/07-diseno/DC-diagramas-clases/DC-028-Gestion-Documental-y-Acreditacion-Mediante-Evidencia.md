# DC-028 — Gestión documental y acreditación mediante evidencia

**Descripción:** Define la vista estructural de gestión documental y acreditación histórica mediante Documento, Enlace, Acreditacion y AcreditacionEvidencia, reutilizando Tipo y manteniendo diferenciadas identidad documental, localización, evidencia utilizada, decisión de acreditación, reconocimiento, cumplimiento e histórico funcional.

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
| Identificador | DC-028 |
| Versión | 1.7 |
| Estado documental | Consolidado |
| Autor | Miguel Ángel Pastora Pereila |
| Última revisión | 2026-11-19 |

## 1. Alcance y referencias

4 clases propias (Documento, Enlace, Acreditacion, AcreditacionEvidencia), 70 atributos y 5 asociaciones del alcance documental. Las clases referenciadas conservan sus perfiles responsables. La definición de este diseño no acredita su implementación.

DC-000 define los criterios comunes; DC-016, DC-018, DC-025 y DC-031 los mecanismos transversales. Las referencias nominales identifican responsabilidades sin acreditar implementación.

## 2. Clases y atributos

### 2.1. Documento

**Paquete propietario:** GestionDocumental.

> Representa una unidad documental con identidad funcional propia que puede conservarse como soporte, justificante, acreditación documental o referencia dentro de uno o varios contextos del dominio. Su identidad no depende de una ubicación física concreta ni implica por sí sola validez, vigencia, aceptación, reconocimiento o cumplimiento. Puede clasificarse mediante Tipo, conservar sus Fechas funcionales, referencia documental, procedencia o emisor cuando correspondan y relacionarse con los elementos del dominio necesarios para interpretar su finalidad. Su renovación, sustitución, pérdida de vigencia o pérdida de acceso al soporte no debe reescribir automáticamente su utilización histórica.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| codigo | string | 0..1 | — | — |
| nombre | string | 1 | — | — |
| descripcion | string | 0..1 | — | — |
| referencia_documental | string | 0..1 | — | — |
| procedencia | string | 0..1 | — | — |
| emisor | string | 0..1 | — | — |
| contexto_documental | string | 1 | — | — |
| referencia_fuente | string | 0..1 | — | — |
| condiciones_utilizacion | string | 0..1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| limites_efectos | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_documento | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### Documento.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### Documento.codigo

> Referencia interna del Documento cuando exista. Su ámbito de identificación debe precisarse; no unicidad universal por nombre, número documental o ubicación ni sustituto de la identidad estable.

#### Documento.nombre

> Denominación legible suficiente de la unidad documental. Un nombre coincidente no demuestra identidad, equivalencia, oficialidad o contenido idéntico.

#### Documento.descripcion

> Explicación complementaria del contenido o finalidad documental. No convierte una referencia de localización en identidad documental ni prueba suficiencia para todo contexto.

#### Documento.referencia_documental

> Número, denominación oficial u otra referencia funcional del Documento cuando corresponda. Su interpretación depende de naturaleza, procedencia y emisor; no identificador oficial universal obligatorio.

#### Documento.procedencia

> Origen conocido del Documento y forma pertinente de obtención cuando correspondan. Distingue procedencia declarada de verificada y no presume autenticidad por disponer de una referencia.

#### Documento.emisor

> Identificación suficiente del emisor cuando sea pertinente a la identidad o interpretación del Documento. No crea un organismo o Persona ficticios ni acredita competencia u oficialidad por un nombre.

#### Documento.contexto_documental

> Finalidad y significado suficientes de la identidad documental conservada, con modalidad de soporte y circunstancias necesarias para interpretarla. Permite reutilización en contextos admitidos sin duplicar identidad; no sustituye sus relaciones heterogéneas.

#### Documento.referencia_fuente

> Procedencia o referencia recuperable de la información documental conservada cuando sea necesaria para justificarla. No copia obligatoria del recurso externo ni garantía automática de acceso, autenticidad o validez.

#### Documento.condiciones_utilizacion

> Condiciones conocidas de utilización de esta unidad documental cuando procedan. La aceptación, vigencia y suficiencia se determinan en cada contexto; no único estado global de validez para todos sus usos.

#### Documento.limites_conservacion

> Alcance y límites conocidos del soporte y de la información conservados. Debe distinguir identidad documental y disponibilidad de acceso; un texto no subsana la ausencia de soporte esencial exigible ni implementa conservación histórica.

#### Documento.limites_efectos

> Reservas conocidas para interpretar o reutilizar el Documento. Su existencia no acredita requisitos, reconoce antecedentes ni produce decisiones académicas, administrativas o económicas por sí sola.

#### Documento.incidencias

> Pérdidas de acceso, discrepancias u otras incidencias conocidas pertinentes. No impone vigilar cambios externos ni elimina la identidad o reescribe las utilizaciones históricas del Documento.

#### Documento.fechas_documento

> Colección derivada de Fechas cuyo elemento asociado es este Documento. Uso inicial 222914.  Conserva emisión, aportación, inicio o fin de vigencia y sustitución cuando correspondan, con significado, precisión, fuente y contexto propios. No caducidad obligatoria, Fecha heredada de una acreditación o sustitución por timestamps.

#### Documento.enlaces

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

#### Documento.observaciones

> Información complementaria pertinente del registro. No sustituye identidad, contexto, referencias, fundamento o conservación de los hechos históricos.

#### Documento.activo

> Disponibilidad operativa del registro, inicialmente verdadera. Desactivar no elimina identidad, referencias o usos históricos, revoca decisiones ni cambia validez o vigencia. No informa deleted_at ni desactiva otros registros en cascada.

#### Documento.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### Documento.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### Documento.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.2. Enlace

**Paquete propietario:** GestionDocumental.

> Representa una referencia localizable hacia un recurso accesible o identificable desde el Sistema, con independencia de que el recurso constituya o no un Documento. Puede utilizarse para localizar ficheros, carpetas, recursos externos, recursos web u otras ubicaciones admitidas. Cada Enlace corresponde funcionalmente a un único elemento asociado, que puede pertenecer a conceptos heterogéneos del dominio. Su existencia no determina por sí sola la naturaleza funcional, validez ni vigencia del recurso referenciado y no fija en este nivel el mecanismo físico de persistencia.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| nombre | string | 0..1 | — | — |
| localizacion | string | 1 | — | — |
| contexto_localizacion | string | 1 | — | — |
| referencia_recurso | string | 1 | — | — |
| fundamento_registro | string | 1 | — | — |
| condiciones_acceso | string | 0..1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### Enlace.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### Enlace.nombre

> Denominación legible opcional de la referencia para facilitar su interpretación. No prueba identidad o equivalencia del recurso, ni sustituye localización, función o elemento asociado.

#### Enlace.localizacion

> Referencia suficiente para localizar o identificar el recurso según su modalidad: ubicación física, referencia de archivo, dirección externa u otra admitida. Es información funcional, sin protocolo, ruta técnica, normalización o almacenamiento universales. No implica descarga, acceso concedido o accesibilidad verificada.

#### Enlace.contexto_localizacion

> Finalidad y función concretas de la referencia en su elemento asociado, con modalidad y condiciones necesarias para interpretar la localización. El mismo destino puede servir a elementos asociados distintos mediante Enlaces distintos; no unicidad global de URL o ruta.

#### Enlace.referencia_recurso

> Información suficiente para interpretar qué recurso se localiza y su correspondencia con el elemento asociado. No exige identidad documental o clave técnica universal a toda página, carpeta o recurso ni demuestra correspondencia por la mera igualdad de una dirección.

#### Enlace.fundamento_registro

> Procedencia y fundamento suficientes de la referencia conservada en su contexto. Si cambia su localización, debe mantenerse la interpretación de usos anteriores y la identidad del mismo recurso, sin sustituirlo silenciosamente. No implementa por sí solo el mecanismo de histórico.

#### Enlace.condiciones_acceso

> Condiciones o limitaciones conocidas para interpretar el acceso cuando procedan. No almacena contraseñas o credenciales ni concede permisos; la referencia conservada puede tener acceso limitado si su contexto lo admite.

#### Enlace.limites_conservacion

> Alcance y límites conocidos de la referencia y su histórico. No conserva automáticamente el contenido del recurso ni obliga a copiarlo, congelarlo o versionarlo.

#### Enlace.incidencias

> Incidencias conocidas de localización o correspondencia y su alcance. No implica comprobación remota permanente, vigilancia de contenido externo o actualización obligatoria si el contenido externo cambia manteniendo el enlace.

#### Enlace.observaciones

> Información complementaria pertinente del registro. No sustituye identidad, contexto, referencias, fundamento o conservación de los hechos históricos.

#### Enlace.activo

> Disponibilidad operativa del registro, inicialmente verdadera. Desactivar no elimina identidad, referencias o usos históricos, revoca decisiones ni cambia validez o vigencia. No informa deleted_at ni desactiva otros registros en cascada.

#### Enlace.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### Enlace.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### Enlace.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.3. Acreditacion

**Paquete propietario:** GestionDocumental.

> Representa una comprobación o decisión funcional con identidad histórica propia mediante la que se determina, en un contexto concreto, el resultado de acreditar una condición, hecho, antecedente, requisito u otro elemento susceptible de comprobación. Puede existir con resultado favorable, desfavorable, pendiente o indeterminado conforme a los Tipos aplicables y puede utilizar cero o múltiples evidencias. No equivale a CumplimientoRequisito, Reconocimiento ni a la evidencia utilizada y no produce automáticamente ninguno de ellos.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| referencia_actuacion | string | 0..1 | — | — |
| contexto_comprobacion | string | 1 | — | — |
| objeto_comprobacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| referencia_fuente | string | 1 | — | — |
| criterio_comprobacion | string | 1 | — | — |
| fundamento_resultado | string | 1 | — | — |
| alcance_resultado | string | 0..1 | — | — |
| organo_responsable | string | 0..1 | — | — |
| contexto_efectos | string | 0..1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| limites_efectos | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| fechas_acreditacion | Fecha | 0..* | — | ReadOnly, Derived, Unique de colección |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### Acreditacion.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### Acreditacion.referencia_actuacion

> Referencia funcional o administrativa de la comprobación cuando exista. No número oficial universal, identificador del requisito o sustituto de identidad histórica propia.

#### Acreditacion.contexto_comprobacion

> Sujeto, objeto, finalidad y contexto suficientes de la comprobación realizada o iniciada. Puede permanecer pendiente o indeterminada; no equivale al hecho de satisfacción de un Requisito ni a la decisión de reconocer un antecedente.

#### Acreditacion.objeto_comprobacion

> Identificación suficiente de la condición, hecho, antecedente, requisito u otro elemento concretamente comprobado. La referencia debe ser recuperable e inequívoca en su contexto; el texto no resuelve su identidad o integridad heterogéneas.

#### Acreditacion.referencia_condiciones

> Referencia recuperable a las condiciones, reglas y contexto temporal efectivamente aplicados en la comprobación. No reconstruye una conclusión histórica desde condiciones actuales mutables.

#### Acreditacion.referencia_fuente

> Fuentes y procedencia suficientes de la información y criterios utilizados. Una referencia no acredita por sí sola autenticidad, vigencia, competencia o suficiencia de las evidencias.

#### Acreditacion.criterio_comprobacion

> Criterio concreto con el que se valora correspondencia, aplicabilidad, validez, vigencia y suficiencia según proceda. No regla ejecutable automática ni plantilla de comprobaciones universales ajenas al contexto.

#### Acreditacion.fundamento_resultado

> Justificación suficiente del resultado funcional conservado, incluidas carencias, discrepancias o incertidumbre que expliquen un resultado pendiente, desfavorable o indeterminado. No se exige una conclusión favorable o evidencia existente para iniciar una comprobación.

#### Acreditacion.alcance_resultado

> Alcance conocido de lo efectivamente comprobado y de la conclusión alcanzada. No extiende una comprobación parcial a hechos no comprobados ni afirma ausencia de efectos cuando la conservación sea indeterminada.

#### Acreditacion.organo_responsable

> Referencia suficiente al órgano o responsable funcional de la comprobación cuando corresponda. No identidad del Usuario de registro, autorización técnica u organismo competente inferido de una etiqueta.

#### Acreditacion.contexto_efectos

> Condiciones conocidas de utilización del resultado por el proceso asociado cuando procedan. El proceso conserva su propia decisión; una acreditación favorable no crea automáticamente Reconocimiento o CumplimientoRequisito.

#### Acreditacion.limites_conservacion

> Alcance y límites conocidos de condiciones, fundamentos y evidencias históricas conservados. No convierte un registro parcial en conservación suficiente ni sustituye el mecanismo recuperable de histórico por Auditoria o texto.

#### Acreditacion.limites_efectos

> Reservas conocidas sobre interpretación o utilización del resultado. Su conservación no significa validez universal, eficacia inmediata, satisfacción de otras condiciones o cierre del proceso asociado.

#### Acreditacion.incidencias

> Hechos o discrepancias relevantes para interpretar la comprobación y su evolución. No elimina resultados negativos o pendientes ni reescribe conclusiones anteriores cuando cambia la evidencia disponible.

#### Acreditacion.fechas_acreditacion

> Colección derivada de Fechas cuyo elemento asociado es esta Acreditacion.   Uso inicial 222915.  Conserva inicio de la comprobación, conclusión y revisión cuando consten, con Tipo, precisión, fuente y contexto propios. No hereda Fechas de la evidencia o Documento ni equivale a su emisión, caducidad o registro técnico.

#### Acreditacion.enlaces

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

#### Acreditacion.observaciones

> Información complementaria pertinente del registro. No sustituye identidad, contexto, referencias, fundamento o conservación de los hechos históricos.

#### Acreditacion.activo

> Disponibilidad operativa del registro, inicialmente verdadera. Desactivar no elimina identidad, referencias o usos históricos, revoca decisiones ni cambia validez o vigencia. No informa deleted_at ni desactiva otros registros en cascada.

#### Acreditacion.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### Acreditacion.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### Acreditacion.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

### 2.4. AcreditacionEvidencia

**Paquete propietario:** GestionDocumental.

> Representa la participación contextual de una evidencia concreta dentro de una Acreditacion. Cada instancia pertenece exactamente a una Acreditacion y referencia exactamente una evidencia utilizada, cuya naturaleza puede ser heterogénea sin introducir una superclase artificial Evidencia. Permite conservar la función desempeñada por la evidencia dentro de la comprobación y mantener diferenciados el elemento evidencial y su utilización histórica en una acreditación concreta.

| Atributo | Tipo | Multiplicidad | Inicial | Propiedades UML explícitas |
|---|---|---|---|---|
| id | long | 1 | — | ReadOnly, Identificación |
| referencia_evidencia | string | 1 | — | — |
| contexto_utilizacion | string | 1 | — | — |
| referencia_condiciones | string | 1 | — | — |
| contenido_utilizado | string | 1 | — | — |
| fundamento_utilizacion | string | 1 | — | — |
| alcance_probatorio | string | 0..1 | — | — |
| limites_conservacion | string | 0..1 | — | — |
| incidencias | string | 0..1 | — | — |
| enlaces | Enlace | 0..* | — | ReadOnly, Derived, Unique de colección |
| observaciones | string | 0..1 | — | — |
| activo | boolean | 1 | true | — |
| created_at | datetime | 1 | — | ReadOnly |
| updated_at | datetime | 1 | — | — |
| deleted_at | datetime | 0..1 | — | — |

Los atributos son privados y de instancia. Las marcas UML no sustituyen las restricciones de persistencia.

#### AcreditacionEvidencia.id

> Identificador interno estable del registro, asignado automáticamente por el sistema y no editable por el usuario. No se reutiliza al desactivar o eliminar lógicamente el registro. No sustituye las referencias funcionales ni acredita autorización.

#### AcreditacionEvidencia.referencia_evidencia

> Identificación suficiente y recuperable de la única evidencia utilizada en esta participación. Puede ser Documento, antecedente, hecho interno, resultado u otro elemento admitido. No exige Documento externo universal ni resuelve mediante texto la referencia estructural heterogénea.

#### AcreditacionEvidencia.contexto_utilizacion

> Contexto y finalidad suficientes de la utilización de esta evidencia dentro de la Acreditacion identificada. Una evidencia disponible no se considera utilizada por existir, y la misma evidencia puede participar en otras comprobaciones mediante participaciones distintas.

#### AcreditacionEvidencia.referencia_condiciones

> Referencia recuperable a las condiciones relevantes para admitir e interpretar esta utilización concreta. No presupone que la evidencia sea válida, vigente o suficiente para todo contexto posterior.

#### AcreditacionEvidencia.contenido_utilizado

> Información pertinente que permite reconstruir qué hechos o contenido de la evidencia se tuvieron en cuenta en esta utilización. Conservar lo exigible por el contexto sin imponer copia íntegra, vigilancia o versionado de todo recurso externo; el cambio externo con enlace estable no exige actuación por sí solo.

#### AcreditacionEvidencia.fundamento_utilizacion

> Justificación de la función y alcance con que se utilizó la evidencia, incluidas limitaciones o discrepancias pertinentes. Utilizar para contrastar no equivale a aceptar como prueba suficiente; la conclusión pertenece a Acreditacion.

#### AcreditacionEvidencia.alcance_probatorio

> Alcance conocido de la aportación de esta evidencia a la comprobación. No fuerza una conclusión favorable ni sustituye la valoración conjunta de las demás evidencias.

#### AcreditacionEvidencia.limites_conservacion

> Alcance y límites conocidos de la evidencia efectivamente conservada y recuperable para explicar su uso. Una referencia al elemento actual no demuestra por sí sola qué información se utilizó históricamente.

#### AcreditacionEvidencia.incidencias

> Discrepancias o incidencias relevantes para interpretar esta participación. Una pérdida posterior de acceso o vigencia no borra su existencia o reescribe automáticamente la comprobación histórica.

#### AcreditacionEvidencia.enlaces

> Colección derivada de los Enlaces cuyo único elemento asociado es este registro, conservados por el mecanismo transversal de gestión documental. Localiza fundamentos, documentos y evidencias pertinentes sin URL escalar o duplicación de su identidad. La localización no demuestra autenticidad, aplicabilidad o suficiencia ni sustituye la acreditación responsable. Los documentos externos no se modifican desde aquí y un cambio de contenido con el mismo enlace no exige actuación.

#### AcreditacionEvidencia.observaciones

> Información complementaria pertinente del registro. No sustituye identidad, contexto, referencias, fundamento o conservación de los hechos históricos.

#### AcreditacionEvidencia.activo

> Disponibilidad operativa del registro, inicialmente verdadera. Desactivar no elimina identidad, referencias o usos históricos, revoca decisiones ni cambia validez o vigencia. No informa deleted_at ni desactiva otros registros en cascada.

#### AcreditacionEvidencia.created_at

> Instante técnico de creación del registro, establecido automáticamente al persistir el alta y conservado después. No representa una Fecha funcional ni sustituye el histórico de actuaciones.

#### AcreditacionEvidencia.updated_at

> Instante técnico de la última modificación persistida del registro. Al crearlo coincide con created_at y sólo lo mantiene el sistema; una consulta no lo modifica. No sustituye las Fechas funcionales ni un historial de cambios.

#### AcreditacionEvidencia.deleted_at

> Instante técnico de eliminación lógica del registro cuando una actuación autorizada la admita. Permanece ausente mientras no esté eliminado. No se informa por desactivar el registro ni concede por sí solo facultad de eliminación; conserva referencias e histórico.

## 3. Asociaciones

Cada multiplicidad corresponde a la clase junto a su extremo. Los nombres breves se identifican también por sus extremos para distinguir las asociaciones homónimas.

### 3.1. tipoDocumento — Tipo / Documento

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | tipo_documento | 1 |
| Documento | documentos | 0..* |

> Relaciona cada Documento con el Tipo que determina su clasificación funcional principal. Cada Documento debe estar clasificado mediante exactamente un Tipo y un Tipo puede clasificar cero o múltiples Documentos. La clasificación no determina por sí sola validez, vigencia, aceptación ni utilización como evidencia y permanece extensible sin crear clases específicas para cada modalidad documental.

### 3.2. tipoEnlace — Tipo / Enlace

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | tipo_enlace | 1 |
| Enlace | enlaces | 0..* |

> Relaciona cada Enlace con el Tipo que determina su naturaleza funcional principal. Cada Enlace debe estar clasificado mediante exactamente un Tipo y un Tipo puede clasificar cero o múltiples Enlaces. La clasificación permite diferenciar modalidades de localización sin crear clases Archivo, Carpeta, URL, RecursoWeb o equivalentes y no determina por sí sola la naturaleza ni validez del recurso referenciado.

### 3.3. resultadoAcreditacion — Tipo / Acreditacion

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | resultado_acreditacion | 1 |
| Acreditacion | acreditaciones_por_resultado | 0..* |

> Relaciona cada Acreditacion con el Tipo que expresa su resultado funcional vigente. Cada Acreditacion debe disponer de exactamente un resultado clasificado mediante Tipo y un Tipo puede clasificar cero o múltiples Acreditaciones. El resultado vigente no sustituye las evidencias, Fechas ni hechos históricos necesarios para explicar la comprobación y no equivale automáticamente a Reconocimiento o CumplimientoRequisito.

### 3.4. funcionEvidencia — Tipo / AcreditacionEvidencia

**Propietario:** Clasificacion.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Tipo | funcion_evidencia | 1 |
| AcreditacionEvidencia | utilizaciones_por_funcion | 0..* |

> Relaciona cada AcreditacionEvidencia con el Tipo que determina la función principal desempeñada por la evidencia dentro de la Acreditacion. Cada utilización de evidencia debe disponer de exactamente una función principal y un Tipo puede clasificar cero o múltiples utilizaciones. La clasificación no convierte las funciones posibles en subclases ni determina por sí sola la suficiencia de la evidencia.

### 3.5. evidenciasAcreditacion — Acreditacion / AcreditacionEvidencia

**Propietario:** GestionDocumental.

| Extremo junto a | Rol | Multiplicidad |
|---|---|---|
| Acreditacion | acreditacion | 1 |
| AcreditacionEvidencia | evidencias_utilizadas | 0..* |

> Relaciona una Acreditacion con las evidencias concretamente utilizadas durante su comprobación. Cada AcreditacionEvidencia pertenece exactamente a una Acreditacion y una Acreditacion puede disponer de cero o múltiples AcreditacionEvidencia a lo largo de su ciclo de vida. La ausencia inicial de evidencias permite representar una acreditación iniciada o registrada sin afirmar todavía que exista prueba suficiente.

## 4. Contratos y restricciones

### 4.1. Contratos del perfil

#### Identidad, referencias y suficiencia

Documento conserva identidad independiente del soporte y puede relacionarse con varios contextos. El perfil no prescribe relación documental genérica con identidad propia. Cada Enlace tiene exactamente un elemento asociado; varios Enlaces pueden tener el mismo destino sin ser la misma instancia. Cada AcreditacionEvidencia pertenece a una Acreditacion y referencia una única evidencia utilizada. Puede reutilizarse esa evidencia en otras comprobaciones mediante participaciones diferentes. La clasificación de función no convierte una evidencia disponible en utilizada o suficiente.

Los campos de referencia documentan información funcional; **no implementan enlaces heterogéneos, integridad o navegación**. Antes de operaciones dependientes debe existir resolución inequívoca, admisión por contexto, conservación y recuperación verificables de Documento–contextos, Enlace–elemento asociado, Acreditacion–objeto/contexto y AcreditacionEvidencia–evidencia. Los contratos de heterogeneidad ya fijados por D14 se conservan; este detalle no los declara físicamente construidos ni cierra las referencias de DC-004. No superclases Documentable/Enlazable/Evidencia ni asociación universal Acreditacion–CumplimientoRequisito.

Se registra una desalineación documental concreta: RN-DOC-015 en DOM-002 0.9 aún cita la multiplicidad anterior de fundamento. Su coordinación textual con la corrección de DOM-003 1.28/DC-004 queda pendiente de la revisión propia de reglas; no reabre el vínculo ya construido con 0..1 bilateral ni impone reconocimiento artificial al cumplimiento directo admitido por RN-ALU-008/010 y PRC-013.

#### Resultado e histórico funcional

Acreditacion puede comenzar sin evidencia; conserva exactamente un resultado vigente favorable, desfavorable, pendiente o indeterminado según el hecho realmente conocido. Sin valor inicial automático. La justificación de pendiente puede ser la falta de evidencia o comprobación, no una conclusión inventada. Una revisión no borra el resultado y fundamento previos: antes de operaciones reales se debe concretar conservación recuperable de cada conclusión, condiciones, Fechas y evidencias utilizadas. No se obliga a una clase nueva de versión, copia íntegra de todos los recursos o histórico implementado por un texto.

Disponibilidad activo, eliminación lógica, vigencia, accesibilidad y resultado funcional son dimensiones distintas. Desactivar una participación probatoria no la elimina del histórico ni la excluye retrospectivamente de la valoración. Enlace no tiene una colección fechas o enlaces a sí mismo por analogía. Documento y Acreditacion sí incorporan Fechas funcionales derivadas. No asociación Fecha nueva ni duplicación de sus atributos; cero o múltiples Fechas, no una por cada Tipo obligatoria.

#### Documento externo y actuaciones retiradas

No se modifica el contenido de documentos externos. Si cambia fuera del Sistema con el mismo enlace, ese solo hecho no exige detección, revisión, copia, versión, Auditoria o mantenimiento de referencias/decisiones. La información histórica exigible se conserva por las actuaciones realizadas en el proyecto y su alcance, sin vigilar todos los recursos. **RF-DOC-014 permanece retirado**: estos atributos de registro no recuperan un CU de modificar datos de Documento, ni una operación CRUD implícita. CU-083 conserva su objetivo autorizado de cambiar localización del mismo recurso; no sustituye, reasigna o transforma identidad.

#### Atributos funcionales y persistencia

localizacion expresa la referencia funcional necesaria para Enlace, ya exigida por RF-DOC-009/013 y CU-057/083. Completa el dato conceptual antes sin atributos; no decide columnas ruta/uri, protocolo, normalización, almacenamiento binario, proveedor o descarga. emisor/procedencia son información contextual y no nuevas entidades o relaciones resueltas por texto. No atributo Tipo duplicado de los roles, códigos de catálogo como literales, `_id`/`_type` técnicos, UK, FK, longitud o índices añadidos al UML.

No nuevas obligaciones legales, lista universal de Documentos, comprobación remota, permisos, Actor o transición de resultados por añadir etiquetas. El comportamiento de los CU/procesos no se convierte automáticamente en operaciones de entidad; asignación de responsabilidades y mecanismo de referencias/histórico siguen pendientes antes de esa fase.

## 5. Catálogos del perfil

La selección de Tipo depende del uso y de Configuracion efectiva, diferenciada de los permisos. Los códigos siguientes documentan opciones iniciales; no acreditan su carga en la base de datos.

| Código de Tipo de Fecha | Significado |
|---|---|
| 2229140001 | Emisión documental |
| 2229140002 | Aportación documental |
| 2229140003 | Inicio de vigencia documental |
| 2229140004 | Fin de vigencia documental |
| 2229140005 | Sustitución documental |

| Código de Tipo de Fecha | Significado |
|---|---|
| 2229150001 | Inicio de comprobación |
| 2229150002 | Conclusión de comprobación |
| 2229150003 | Revisión de acreditación |

## 6. Correspondencia y verificación

Contraste documental con `cursos(1).xmi` del 19 de noviembre de 2026: las descripciones de 4 clases, 70 atributos y 5 asociaciones coinciden con las fuentes vigentes. Tipos, multiplicidades y propiedades de las tablas se obtienen de esa exportación. No se ha modificado el modelo por esta transferencia.

Los JPG conservan comprobación visual independiente. El cierre documental no acredita un ERD validado, tablas creadas, controles ejecutados, permisos probados ni persistencia histórica implementada. La asociación tipoFecha de DC-018 está presente en cursos(1).xmi, con propietario Tiempo conforme a la decisión vigente.
