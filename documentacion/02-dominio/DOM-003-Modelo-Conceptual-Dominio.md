# DOM-003 — Modelo conceptual del dominio

**Ajuste documental — 22/11/2026.** Las reglas de planificación y catálogo de lugares de esta revisión sustituyen las exigencias anteriores incompatibles. Los registros de revisión previos se conservan como evidencia histórica, no como verificación del ajuste actual. Se conserva el estado de la base; no se acredita una nueva ejecución SQL ni una revisión material del modelo.

| Campo                       | Valor                                                                                                                                                                                                                                                                                                                                        |
|-----------------------------|----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| **Documento**               | Modelo conceptual del dominio                                                                                                                                                                                                                                                                                                                |
| **Identificador**           | DOM-003                                                                                                                                                                                                                                                                                                                                      |
| **Versión**                 | 1.64 |
| **Estado**                  | Consolidado |
| **Autor**                   | Miguel Ángel Pastora Pereila                                                                                                                                                                                                                                                                                                                 |
| **Fecha de creación**       | 2026-08-11                                                                                                                                                                                                                                                                                                                                   |
| **Última revisión**         | 2026-11-16 |
| **Descripción**             | Define la estructura conceptual del dominio, sus conceptos principales, relaciones, responsabilidades y cardinalidades conceptuales, como base para la construcción y revisión del modelo UML.                                                                                                                                               |
| **Documentos relacionados** | [DOM-000 — Mapa del dominio](DOM-000-Mapa-Dominio.md) · [DOM-001 — Glosario del dominio](DOM-001-Glosario-Dominio.md) · [DOM-002 — Reglas de negocio del dominio](DOM-002-Reglas-Negocio-Dominio.md) · [ARQ-000 — Marco de documentación y gobierno de la arquitectura](../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md) |
| **Dependencias**            | DOM-000, DOM-001, DOM-002, ARQ-000                                                                                                                                                                                                                                                                                                           |
| **Palabras clave**          | dominio, modelo conceptual, conceptos, relaciones, cardinalidades, UML, Acta, Título, AlumnoActa                                                                                                                                                                                                                                             |

---

## Índice


- [Decisión vigente de lugares y previsión — 2026-11-22](#decisión-vigente-de-lugares-y-previsión--2026-11-22)
- [1. Propósito](#1-propósito)
- [2. Alcance](#2-alcance)
- [3. Criterios del modelo conceptual](#3-criterios-del-modelo-conceptual)
- [4. Núcleo del modelo conceptual](#4-núcleo-del-modelo-conceptual)
- [5. Personas y participación](#5-personas-y-participación)
- [6. Títulos, normativa y condiciones](#6-títulos-normativa-y-condiciones)
- [7. Actas y organización](#7-actas-y-organización)
- [8. Prácticas, evaluación y exámenes](#8-prácticas-evaluación-y-exámenes)
- [9. Recursos, centros y lugares](#9-recursos-centros-y-lugares)
- [10. Calendario, documentación y comunicaciones](#10-calendario-documentación-y-comunicaciones)
- [11. Economía, pagos y retribuciones](#11-economía-pagos-y-retribuciones)
- [12. Configuracion, clasificación, seguridad y auditoría](#12-configuracion-clasificación-seguridad-y-auditoría)
- [13. Inventario consolidado de relaciones](#13-inventario-consolidado-de-relaciones)
- [14. Trazabilidad](#14-trazabilidad)
- [15. Criterios de representación conceptual](#15-criterios-de-representación-conceptual)
- [16. Organización de paquetes y clases](#16-organización-de-paquetes-y-clases)
- [17. plantillas y previsiones — DC-010](#17-plantillas-y-previsiones--dc-010)
- [18. participaciones contextuales e identidad de Buque — DC-011](#18-participaciones-contextuales-e-identidad-de-buque--dc-011)
- [19. base física e histórica — DC-021](#19-base-física-e-histórica--dc-021)
- [20. localización y tramos — DC-022](#20-localización-y-tramos--dc-022)
- [21. LugarExamen — DC-020](#21-lugarexamen--dc-020)
- [22. Contactos y localización](#22-contactos-y-localización)
- [23. Remolque y Vehiculo — DC-023](#23-remolque-y-vehiculo--dc-023)
- [24. Desplazamiento y participación contextual — DC-024](#24-desplazamiento-y-participación-contextual--dc-024)
- [25. EventoCalendario — DC-019](#25-eventocalendario--dc-019)
- [26. comunicaciones y preferencias — DC-026](#26-comunicaciones-y-preferencias--dc-026)
- [27. Núcleo económico — DC-027](#27-núcleo-económico--dc-027)
- [28. Auditoria — DC-029](#28-auditoria--dc-029)
- [29. AlumnoActaTraslado — DC-030](#29-alumnoactatraslado--dc-030)
- [30. PersonaContacto y medios personales reutilizados](#30-personacontacto-y-medios-personales-reutilizados)

---

## 1. Propósito

`DOM-003 — Modelo conceptual del dominio` define la estructura conceptual mediante la que se relacionan los principales conceptos del dominio.

Su finalidad es establecer una representación coherente de:

* los conceptos que participan en el dominio;
* las relaciones existentes entre ellos;
* las responsabilidades conceptuales de dichas relaciones;
* sus cardinalidades cuando puedan determinarse;
* las relaciones que necesiten conservar información propia;
* las especializaciones existentes;
* los roles desempeñados por determinados conceptos;
* y los mecanismos transversales que permiten relacionar información con diferentes elementos del dominio.

El documento actúa como puente entre la documentación funcional del dominio y el modelo UML.

Su finalidad no es reproducir directamente el modelo de clases histórico ni anticipar el modelo físico de datos.

Las relaciones documentadas deberán poder justificarse mediante:

* el mapa del dominio;
* el glosario;
* las reglas de negocio;
* la documentación funcional e histórica disponible;
* o una decisión explícita adoptada durante la revisión del modelo conceptual.

`DOM-003` deberá servir como referencia para:

* construir y revisar el modelo de clases en Visual Paradigm 17;
* determinar qué conceptos necesitan representación mediante clases;
* diferenciar clases de relaciones, funciones contextuales y clasificaciones;
* identificar relaciones que requieran información propia;
* revisar multiplicidades;
* detectar relaciones redundantes;
* orientar el modelo lógico y de persistencia;
* y mantener trazabilidad entre dominio, UML y diseño.

---

## 2. Alcance

Este documento comprende las relaciones conceptuales necesarias para representar el dominio funcional actualmente conocido del proyecto.

Incluye, entre otros, los ámbitos relacionados con:

* Título;
* Acta;
* Plantilla de Acta;
* Persona;
* Usuario;
* Alumno;
* Instructor;
* AlumnoActa;
* AlumnoActaTraslado;
* Empresa;
* Centro;
* Practica;
* TituloPractica;
* ActaPractica;
* AlumnoActaPractica;
* formación;
* evaluación;
* TituloConvocatoriaExamen;
* Examen;
* NotificacionDestinatario;
* Resultado;
* LugarPractica;
* LugarExamen;
* recursos;
* Buque;
* BuqueBase;
* Vehiculo;
* Remolque;
* Desplazamiento;
* Normativa;
* Requisito;
* Prerrequisito;
* Fecha;
* EventoCalendario;
* Documento;
* documentación;
* PreferenciaComunicacion;
* Notificacion;
* economía;
* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ApunteContable;
* ApunteCausante;
* Configuracion;
* Tipo;
* Rol;
* Permiso;
* UsuarioRol;
* PermisoRol;
* Auditoria;
* histórico funcional;
* y trazabilidad.

El documento podrá incorporar conceptos adicionales cuando sean necesarios para representar correctamente una relación aunque dichos conceptos no formen parte del núcleo principal del dominio.

Quedan fuera de su alcance:

* atributos detallados de las clases;
* tipos de datos;
* claves primarias;
* claves foráneas;
* índices;
* constraints de base de datos;
* nombres de tablas;
* estrategias de borrado físico;
* implementación de relaciones mediante ORM;
* decisiones específicas de Laravel, Java o Android;
* y demás detalles propios del diseño técnico o de persistencia.

La existencia de una relación conceptual en este documento no determinará por sí sola su implementación mediante una clave foránea, tabla intermedia, relación polimórfica u otro mecanismo técnico.

Cuando una representación técnica ya haya sido adoptada expresamente por una fuente responsable del proyecto, `DOM-003` deberá mantener la coherencia con dicha decisión sin convertir sus detalles físicos en parte del significado conceptual de la relación.

---

## 3. Criterios del modelo conceptual

### 3.1. Concepto de modelo conceptual

El modelo conceptual representa los elementos relevantes del dominio y las relaciones necesarias para comprender su funcionamiento.

Su finalidad es expresar el significado del dominio con independencia de la tecnología utilizada para implementarlo.

Una relación conceptual deberá expresar qué elementos están relacionados y qué significado tiene dicha relación.

No deberá incorporarse una relación únicamente porque resulte conveniente para una implementación técnica.

Del mismo modo, una necesidad conceptual no deberá descartarse únicamente porque su implementación técnica pueda resultar compleja.

### 3.2. Fuentes y coherencia documental

Para construir y revisar el modelo conceptual se utilizarán como fuentes principales:

* `DOM-000 — Mapa del dominio`, como referencia del mapa general y estructura del dominio;
* `DOM-001 — Glosario del dominio`, como referencia del vocabulario y significado de los términos canónicos;
* `DOM-002 — Reglas de negocio del dominio`, como referencia de las reglas funcionales que condicionan relaciones y cardinalidades;
* documentación funcional actual del proyecto;
* documentación de relaciones y modelos anteriores;
* y decisiones adoptadas y consolidadas durante la revisión documental.

Estos documentos deberán interpretarse conforme a la responsabilidad documental propia de cada uno.

`DOM-003` no deberá redefinir innecesariamente términos cuyo significado corresponda a `DOM-001`, ni sustituir las reglas cuya responsabilidad corresponda a `DOM-002`.

Su responsabilidad principal será precisar:

* conceptos participantes;
* relaciones;
* responsabilidades de las relaciones;
* cardinalidades conceptuales;
* relaciones con información propia;
* especializaciones;
* funciones contextuales;
* y mecanismos transversales necesarios para comprender el modelo.

La documentación histórica constituye una fuente de conocimiento del dominio y deberá revisarse para recuperar relaciones, restricciones y decisiones que continúen siendo válidas.

No obstante, una relación histórica no deberá incorporarse automáticamente al modelo conceptual actual.

Cuando exista contradicción entre documentación histórica y una decisión más reciente consolidada en la documentación activa del dominio, prevalecerá la decisión activa consolidada.

Cuando se detecte una contradicción entre documentos activos, deberá determinarse primero qué documento tiene la responsabilidad sobre el aspecto discutido antes de modificar el modelo.

Las discrepancias que revelen una cuestión funcional todavía no resuelta deberán mantenerse expresamente como pendientes de decisión hasta que puedan resolverse.

Cuando una decisión técnica ya consolidada afecte a la representación de una relación conceptual, deberá respetarse la fuente responsable de dicha decisión sin trasladar innecesariamente sus detalles físicos a `DOM-003`.

### 3.3. Concepto, clase, relación y función contextual

La existencia de un término relevante dentro del dominio no implicará automáticamente la necesidad de crear una clase independiente.

Durante la elaboración del modelo deberán diferenciarse:

* **concepto de dominio:** elemento con significado propio dentro del dominio;
* **clase candidata:** concepto cuya identidad, información, comportamiento o relaciones pueden justificar representación propia;
* **relación:** vínculo con significado funcional entre dos o más conceptos;
* **clase asociativa candidata:** relación que necesita conservar información, Estado, vigencia, trazabilidad u otras propiedades propias;
* **función contextual:** función que un concepto desempeña dentro de una relación o contexto determinado sin que dicha función implique necesariamente una entidad independiente;
* **clasificación:** categorización de un concepto, normalmente representable mediante `Tipo` cuando se cumplan las condiciones establecidas para dicho mecanismo.

La decisión definitiva sobre la representación UML de un concepto deberá realizarse después de comprender su significado y sus relaciones, evitando trasladar automáticamente estructuras heredadas de versiones anteriores.

---

### 3.4. Cardinalidades conceptuales

Las relaciones del modelo conceptual deberán expresar su cardinalidad cuando esta pueda determinarse con suficiente seguridad a partir del dominio.

Se utilizarán, cuando corresponda, expresiones como:

* `1`;
* `0..1`;
* `0..*`;
* `1..*`;
* o formas equivalentes que permitan expresar claramente la participación mínima y máxima de cada extremo.

La cardinalidad deberá describir la relación funcional entre los conceptos y no la forma en que dicha relación pueda almacenarse.

Por tanto, una relación conceptualmente `N:M` podrá mantenerse como tal durante el análisis aunque su representación técnica necesite una clase asociativa o una estructura de persistencia intermedia.

Del mismo modo, la existencia histórica de una tabla o clase intermedia no implicará automáticamente que la relación conceptual deba representarse como tres conceptos independientes.

Las cardinalidades procedentes de modelos anteriores deberán considerarse candidatas y deberán contrastarse con:

* las definiciones de `DOM-001`;
* las reglas de negocio de `DOM-002`;
* la documentación funcional vigente;
* y las decisiones adoptadas durante la elaboración de este documento.

Cuando no pueda determinarse todavía una cardinalidad con suficiente seguridad deberá indicarse expresamente como pendiente de revisión en lugar de asumir un valor por conveniencia técnica.

---

### 3.5. Relaciones con atributos propios

Una relación entre dos conceptos podrá requerir representación conceptual propia cuando necesite conservar información que pertenezca a la relación y no exclusivamente a ninguno de sus extremos.

Podrán justificar una clase asociativa candidata aspectos como:

* función o finalidad dentro de la relación;
* Fechas funcionales;
* Estado;
* orden;
* condiciones particulares;
* Resultado;
* observaciones;
* condiciones o valores propios de la relación;
* trazabilidad;
* reconocimiento;
* u otra información cuyo significado dependa de la existencia de la relación.

La existencia de una relación `N:M` no implicará por sí sola la necesidad conceptual de una clase asociativa.

Cuando una relación pueda desempeñar distintas funciones dentro de un mismo contexto, podrá disponer de una clasificación mediante `Tipo` que indique la función, uso, finalidad o modalidad de dicha participación.

La existencia de diferentes valores de Tipo no implicará por sí sola la necesidad de crear diferentes clases asociativas.

Deberá crearse una relación conceptualmente diferente cuando cambie el significado de los extremos o el contexto funcional de la relación, no simplemente porque cambie su clasificación.

Deberá distinguirse entre:

* una relación simple entre conceptos;
* una relación que necesita información propia;
* y una clase del dominio con identidad y comportamiento propios que además relaciona otros conceptos.

La documentación histórica podrá utilizarse para identificar relaciones asociativas candidatas, pero su representación anterior no determinará automáticamente su permanencia en el modelo actual.

Cuando una relación histórica disponga de atributos propios deberá revisarse qué significado funcional representan dichos atributos antes de decidir si la clase asociativa debe mantenerse.

---

### 3.6. Herencia, especialización e identidad de acceso

La herencia o especialización se utilizará conceptualmente cuando un concepto especializado represente una forma particular de otro concepto más general y exista una relación estable de tipo «es un».

La especialización no deberá utilizarse únicamente para reutilizar atributos o evitar duplicación técnica.

Deberá comprobarse que:

* el concepto especializado conserva la identidad esencial del concepto general;
* las propiedades comunes pertenecen realmente al concepto general;
* el concepto especializado incorpora significado propio dentro del dominio;
* y la relación continúa siendo válida independientemente de la tecnología utilizada para implementarla.

`Persona` constituye el concepto general para la información personal común.

`Alumno` e `Instructor` representan especializaciones de Persona dentro del dominio y no deberán duplicar la información personal común mantenida por `Persona`.

Las participaciones contextuales de Alumno e Instructor deberán representarse mediante los conceptos o relaciones correspondientes y no mediante nuevas especializaciones de Persona.

Por ejemplo:

* `AlumnoActa` representa la participación concreta de un Alumno en un Acta;
* `ActaInstructor` representa la participación de un Instructor en un Acta;
* `AlumnoActaInstructor` representa una participación del Instructor respecto de un AlumnoActa;
* y `ActaPracticaInstructor` representa su participación en un ActaPractica concreta.

Una misma Persona podrá desempeñar simultánea o sucesivamente más de una especialización o función permitida por el dominio.

La especialización no implicará que toda Persona deba ser Alumno, Instructor o pertenecer a otra especialización concreta.

#### Usuario y Persona

`Usuario` representa la identidad utilizada para acceder o actuar dentro del sistema y deberá mantenerse conceptualmente diferenciado de `Persona`.

Un Usuario podrá existir sin estar vinculado a una Persona cuando para su finalidad únicamente sea necesaria la identidad de acceso.

Cuando sea necesario mantener información personal adicional sobre el Usuario, identificar a la persona real que actúa, relacionarlo con funciones del dominio o ampliar la trazabilidad de sus acciones, el Usuario podrá vincularse a una Persona.

La vinculación con una Persona no determinará por sí sola que dicha Persona sea Alumno o Instructor.

Una Persona vinculada a un Usuario podrá además participar como:

* Alumno;
* Instructor;
* ambas funciones;
* responsable;
* u otras funciones admitidas por el dominio.

De forma inversa, la existencia de una Persona, Alumno o Instructor no deberá implicar automáticamente la existencia de una cuenta de Usuario.

La relación entre Usuario y Persona deberá permitir mantener separadas:

* la identidad de acceso;
* la identidad personal;
* las funciones desempeñadas dentro del dominio;
* y la autoría o responsabilidad registrada en Auditoria.

La cardinalidad conceptual consolidada de la relación Usuario–Persona es:

`Usuario → 0..1 Persona`
`Persona → 0..1 Usuario`

---

### 3.7. Relaciones transversales y representación polimórfica

Algunos conceptos del dominio mantienen relaciones transversales con elementos de distinta naturaleza.

Entre los casos identificados se encuentran, entre otros:

* Direccion;
* Email;
* Telefono;
* Fecha;
* Documento;
* Auditoria;
* ApunteCausante;
* origen de Notificacion;
* y otros mecanismos transversales expresamente admitidos por el dominio.

En `DOM-003` deberá distinguirse entre:

* el carácter transversal de una relación conceptual;
* y el mecanismo técnico utilizado para representarla.

La existencia de una relación transversal no implica por sí sola que deba utilizarse una asociación polimórfica en persistencia.

Por ejemplo:

* una Persona, Empresa, Centro u otro concepto podrá disponer de información de contacto cuando corresponda;
* diferentes conceptos del dominio podrán disponer de Fecha;
* diferentes conceptos podrán disponer de Documento cuando resulte funcionalmente necesario;
* diferentes elementos auditables podrán disponer de registros de Auditoria;
* un ApunteContable podrá relacionarse con distintos conceptos causantes mediante ApunteCausante;
* una Auditoria podrá identificar al Usuario actor cuando la actuación haya sido realizada mediante una cuenta;
* y una Notificacion podrá conservar la relación con el hecho o contexto que constituya su origen cuando resulte necesario.

#### Fecha

La relación transversal de `Fecha` constituye una decisión conceptual cerrada.

La persistencia de `Fecha` mediante el mecanismo polimórfico establecido por el proyecto constituye igualmente una decisión técnica consolidada.

`DOM-003` deberá representar conceptualmente que diferentes elementos del dominio pueden relacionarse con múltiples Fechas clasificadas mediante `Tipo`.

Los detalles físicos de dicha persistencia, incluidos nombres de columnas, índices, restricciones y convenciones de nomenclatura, corresponden a `NOM-003` y a la documentación de diseño de datos.

La decisión polimórfica de `Fecha` no deberá reinterpretarse como una relación de clave foránea convencional hacia múltiples tablas.

#### Contacto transversal

`Direccion`, `Email` y `Telefono` constituyen mecanismos transversales con identidad propia. Cada instancia corresponde funcionalmente a un único elemento asociado y cada elemento asociado admitido puede disponer de cero o múltiples instancias del mecanismo aplicable.

Cada `Direccion`, `Email` y `Telefono` deberá estar clasificado mediante exactamente un `Tipo` que determine su función principal. Conceptualmente:

`Tipo 1 — 0..* Direccion`

`Tipo 1 — 0..* Email`

`Tipo 1 — 0..* Telefono`

Como elementos asociados actualmente identificados, `Direccion` contempla `Persona`, `Empresa`, `Centro`, `LugarExamen`, `LugarPractica`, `BuqueBase`, `Vehiculo`, `Remolque`, `Desplazamiento`, `EventoCalendario`, instalaciones y otros conceptos que necesiten localización propia; `Email` contempla `Persona`, `Empresa`, `Centro`, `LugarExamen` y `LugarPractica`; y `Telefono` contempla esos mismos elementos asociados y además `Buque`. El inventario es extensible y no constituye una enumeración estructural cerrada. La admisión de un elemento asociado para un mecanismo no implica automáticamente su admisión para los demás.

No se crea una superclase `Contactable`, clases intermedias específicas por elemento asociado ni asociaciones rígidas independientes hacia todos los elementos asociados. La referencia heterogénea y su futura persistencia se resolverán en las fuentes técnicas responsables sin introducir en el modelo conceptual columnas, claves o índices físicos.

**Detalle interno de Direccion:** se recupera la clasificación opcional de la denominación de vía mediante Tipo, diferenciada de su clasificación funcional principal. Conceptualmente, cada Direccion puede tener 0..1 Tipo de vía y cada Tipo clasificar 0..* Direcciones en esa función. No obliga a tener una vía ni una estructura postal universal, y no convierte esta función interna en una segunda clasificación funcional principal. DOM-004 §25 fija el catálogo inicial y DC-025 su representación lógica. La reserva de la fase estructural inicial queda resuelta únicamente para este detalle.

**Ayuda de cumplimentación de direcciones españolas:** al introducir el código postal antes de población/localidad y provincia, se consulta una fuente postal para comprobarlo y proponer los datos asociados. Se mantiene elección ante varias localidades y edición manual autorizada; un fallo de consulta no demuestra código inexistente ni bloquea por sí solo el dato manual. No altera identidad, clasificación, permisos, histórico o la ausencia de una estructura postal universal para todos los países. El contrato técnico de proveedor y la correspondencia exacta se detallan en DC-025 §13.6; no se acredita residencia o titularidad por la consulta.

#### Otras relaciones transversales

Para Documento, Auditoria, origen de Notificacion y demás relaciones transversales cuya representación técnica no se encuentre cerrada, `DOM-003` deberá establecer:

* los conceptos participantes;
* el significado de la relación;
* sus cardinalidades conceptuales;
* la necesidad de identidad o información propia;
* las restricciones funcionales;
* y los requisitos de trazabilidad.

La representación técnica correspondiente deberá resolverse en las fuentes de diseño responsables.

#### ApunteCausante

`ApunteCausante` constituye un concepto explícito de relación entre ApunteContable y los conceptos funcionales que puedan actuar como causantes.

Su capacidad para referenciar causantes de distinta naturaleza no deberá confundirse con la definición funcional de una clave foránea convencional.

La representación técnica concreta de dicha referencia corresponderá al diseño de datos.

La existencia de una representación polimórfica técnica no modifica las cardinalidades ni responsabilidades conceptuales definidas por `DOM-003`.

---

## 4. Núcleo del modelo conceptual

El núcleo del modelo conceptual se articula alrededor de la organización de un Acta para la obtención de un Título y de la participación de los Alumnos en dicha Acta.

Las relaciones troncales iniciales son:

`Título → Acta → AlumnoActa ← Alumno ← Persona`

A este núcleo se incorpora `Empresa` como organización responsable del Acta.

Estas relaciones constituyen el punto de partida del modelo y deberán complementarse con Normativa, Requisito, Practica, evaluación, Instructor, Centro, recursos, lugares, Fecha, Documento, EventoCalendario, Notificacion, economía, Configuracion, seguridad y demás conceptos necesarios.

### 4.1. Título y Acta

Un Título podrá estar relacionado con múltiples Actas organizadas para su obtención.

Cada Acta deberá corresponder a un único Título.

Conceptualmente:

`Título 1 — 0..* Acta`

La existencia de un Título no requerirá que exista actualmente ningun Acta para dicho Título.

un Acta no deberá existir dentro del dominio formativo sin el Título para cuya obtención se organiza.

La relación expresa el Título que constituye el objetivo formativo del Acta y no deberá confundirse con las titulaciones previas que puedan exigirse a los Alumnos como prerrequisito.

**Reglas relacionadas:** RN-TIT-001, RN-TIT-003, RN-ACT-001.

### 4.2. Acta y AlumnoActa

un Acta podrá disponer de múltiples participaciones de Alumnos.

Cada AlumnoActa deberá pertenecer a una única Acta.

El Acta asociada a un AlumnoActa forma parte de la identidad conceptual de dicha participación y no deberá 
modificarse para representar un traslado a otra Acta.

Cuando exista un traslado deberá conservarse el AlumnoActa de origen y crearse un nuevo AlumnoActa para el Acta de destino.

Conceptualmente:

`Acta 1 — 0..* AlumnoActa`

`AlumnoActa` no constituye simplemente una relación técnica entre Alumno y Acta.

Representa una participación con significado propio, capaz de conservar información individual relativa a:

* requisitos;
* prácticas;
* evaluación;
* documentación;
* Fechas;
* situación académica;
* economía;
* planificación;
* Notificaciones;
* reconocimientos;
* y demás circunstancias propias del Alumno dentro de esa Acta.

Por tanto, `AlumnoActa` deberá considerarse un concepto propio del dominio y no una mera asociación N:M sin contenido.

**Reglas relacionadas:** RN-ALU-001, RN-ALU-002, RN-ALU-003.

**Precisión de detalle DC-003:** el seguimiento administrativo de AlumnoActa es distinto de disponibilidad y de situación académica/Resultado. La incorporación válida conserva sus condiciones y fuentes; no crea todos los hechos docentes o económicos ni satisface automáticamente requisitos posteriores. Estado de participación usa 200003, con opciones administrativas sin Suspenso; 200001 conserva su reserva de preinscripción. Las relaciones con Alumno y Acta permanecen estables; una reincorporación exige resolver equivalencia antes de fijar la clave física, sin convertir cualquier cambio de estado en participación nueva.

### 4.3. Alumno y AlumnoActa

Un Alumno podrá participar en distintas Actas a lo largo de su trayectoria académica.

Cada AlumnoActa deberá corresponder a un único Alumno.

Conceptualmente:

`Alumno 1 — 0..* AlumnoActa`

Las distintas participaciones de un mismo Alumno deberán conservarse independientemente.

La relación permite reconstruir el historial académico del Alumno sin incorporar a `Alumno` las condiciones específicas de cada curso.

Un traslado de Acta no deberá trasladar físicamente el mismo AlumnoActa de un Acta a otra como si cambiara únicamente su referencia.

Cuando un Alumno sea trasladado de un Acta a otra deberá conservarse:

* el AlumnoActa correspondiente al Acta de origen;
* un nuevo AlumnoActa correspondiente al Acta de destino;
* y la relación histórica entre ambas participaciones.

Dicha relación se representará mediante `AlumnoActaTraslado`.

Conceptualmente:

`AlumnoActa origen 1 — 0..* AlumnoActaTraslado`

`AlumnoActa destino 1 — 0..* AlumnoActaTraslado`

Cada AlumnoActaTraslado deberá relacionar un único AlumnoActa de origen con un único AlumnoActa de destino.

Ambos AlumnoActa deberán corresponder al mismo Alumno.

El AlumnoActa de origen y el AlumnoActa de destino deberán corresponder al mismo Alumno y a Actas diferentes.

AlumnoActaTraslado no deberá utilizarse para representar un cambio de Título cuando dicho cambio no corresponda funcionalmente a un traslado entre Actas del mismo contexto permitido por las reglas de negocio.

AlumnoActaTraslado podrá conservar, cuando corresponda:

* Fechas funcionales, clasificadas mediante Tipo, entre las que podrán encontrarse la solicitud y la efectividad del traslado;
* motivo;
* Estado;
* observaciones;
* elementos académicos aprovechados o reconocidos;
* Documento relacionado;
* Usuario actor o proceso que gestionó el traslado, cuando resulte necesario para la trazabilidad;
* y demás información propia del proceso.

El traslado no deberá modificar ni eliminar la información histórica correspondiente al AlumnoActa de origen.

Los requisitos, prácticas, resultados, pagos, documentación u otros elementos aprovechables en el Acta de destino deberán conservar la trazabilidad con sus antecedentes cuando corresponda.

Las consecuencias económicas derivadas del traslado deberán representarse mediante ObligacionEconomica, Pago, ApunteContable y ApunteCausante según corresponda, sin modificar retroactivamente los hechos económicos del Acta de origen.

**Reglas relacionadas:** RN-ALU-002, RN-ALU-003, RN-ALU-004, RN-ALU-005.

### 4.4. Persona y Alumno

Todo Alumno deberá corresponder a una Persona.

Una Persona podrá no ser Alumno.

Conceptualmente:

`Persona 1 — 0..1 Alumno`

La información personal común deberá permanecer en Persona.

Alumno deberá conservar únicamente la información específica necesaria para representar su identidad y trayectoria académica dentro del dominio.

La información correspondiente a la participación concreta del Alumno en un Acta deberá mantenerse mediante AlumnoActa.

La existencia de Alumno no deberá duplicar identidad, direcciones, teléfonos, emails u otros datos personales que correspondan a Persona.

Una Persona podrá ser simultáneamente Alumno y desempeñar otras funciones del dominio.

### 4.5. Persona e Instructor

Todo Instructor deberá corresponder a una Persona.

Una Persona podrá no ser Instructor.

Conceptualmente:

`Persona 1 — 0..1 Instructor`

Instructor deberá representar la información específica relacionada con su identidad profesional y capacitación dentro del dominio, sin duplicar la información personal común perteneciente a Persona.

Las participaciones concretas del Instructor deberán mantenerse mediante las relaciones contextuales correspondientes, como ActaInstructor, AlumnoActaInstructor, ActaPracticaInstructor u otras que resulten necesarias.

La condición de Instructor no determinará por sí sola las actividades concretas que puede desarrollar.

Una Persona podrá ser simultáneamente Instructor, Alumno o desempeñar otras funciones permitidas.

**Reglas relacionadas:** RN-INS-001, RN-INS-002, RN-INS-005.

### 4.6. Empresa y Acta

Toda Acta deberá disponer de una organización responsable identificable.

En el modelo actual dicha organización responsable se representa mediante Empresa.

Una Empresa podrá ser responsable de múltiples Actas.

Conceptualmente:

`Empresa 1 — 0..* Acta`

Cada Acta deberá relacionarse con exactamente una Empresa como organización responsable.

La relación representa la responsabilidad organizativa del Acta.

No deberá utilizarse para deducir automáticamente:

* propiedad de los Centros utilizados;
* propiedad de los Buques;
* relación laboral con los Instructores;
* ni titularidad jurídica de otros recursos participantes.

Estas relaciones deberán modelarse independientemente cuando sean necesarias.

**Reglas relacionadas:** RN-ACT-004, RN-ORG-001, RN-ORG-002.

**Precisión de detalle DC-003:** el perfil de diseño distingue referencia funcional mediante Empresa, ejercicio_referencia explícito y referencia. Es una decisión de representación actual ante ambigüedad histórica, no regla legal o indicación verbal previa del responsable. El ejercicio de numeración no se deduce de fechas de realización. La existencia de contexto inicial, decisión del Gestor y preparación consolidada son distintas: condiciones esenciales suficientes y validación responsable preceden a la preparación; disponibilidad o etiqueta Abierta no la acreditan. Las fuentes del Acta pueden relacionarse con Normativa sin demostrar aplicabilidad o copiar las fuentes actuales de Titulo. Se conservarán versiones/contextos utilizados antes de escrituras; texto, timestamps y Auditoria no ejecutan por sí solos esa conservación.

### 4.7. Extensión del núcleo mediante plantillas

El núcleo conceptual descrito en este apartado representa principalmente la ejecución efectiva de un Acta y la participación académica que se produce en ella.

La preparación reutilizable de un Acta mediante Plantilla de Acta forma parte igualmente del dominio.

un Acta podrá crearse:

* a partir de una Plantilla de Acta;
* o directamente, sin utilizar ninguna plantilla.

La Plantilla de Acta constituye un mecanismo opcional destinado a facilitar la reutilización de condiciones, recursos, participantes, lugares, planificación temporal u otros valores habituales.

La utilización de una Plantilla de Acta no deberá convertir la plantilla en requisito de existencia del Acta.

Cuando un Acta sea creada a partir de una Plantilla de Acta, deberá poder adaptarse dentro de los límites permitidos.

Las modificaciones posteriores de la plantilla no deberán alterar automáticamente las condiciones ya consolidadas de las Actas creadas anteriormente a partir de ella.

Las relaciones entre Plantilla de Acta y los elementos reutilizables deberán materializarse conforme al significado conceptual definido para cada uno de ellos, manteniendo diferenciada la previsión de la relación efectiva materializada en el Acta.

---

## 5. Personas y participación

El dominio diferencia la identidad personal de las funciones, participaciones e identidades de acceso que una persona pueda desempeñar.

`Persona` constituye la referencia común para la información personal.

`Alumno` e `Instructor` representan especializaciones de Persona y permiten mantener la información específica de sus respectivos ámbitos sin duplicar los datos personales comunes.

`Usuario` representa una identidad de acceso al sistema y podrá existir independientemente de Persona cuando no sea necesario mantener información personal adicional.

Las relaciones de este ámbito deberán permitir que una misma Persona pueda desempeñar distintas funciones sin multiplicar artificialmente su identidad.

### 5.1. Persona como identidad personal

Persona representa a una persona física identificada dentro del dominio.

La información personal común deberá mantenerse asociada a Persona y no duplicarse en los conceptos que representen funciones o participaciones de dicha persona.

Una Persona podrá estar relacionada, cuando corresponda, con:

* Alumno;
* Instructor;
* Usuario;
* Direccion, Email y Telefono cuando corresponda;
* Documento;
* Fecha;
* antecedentes académicos cuando corresponda;
* relaciones de trazabilidad o Auditoria cuando resulte necesario identificar a la persona física;
* y otras relaciones que necesiten identificar a la persona física.

La existencia de Persona no implicará por sí sola que desempeñe una función académica, profesional o de acceso al sistema.

### 5.2. Usuario y Persona

Usuario y Persona representan conceptos diferentes.

Usuario representa una identidad de acceso y actuación dentro del sistema.

Persona representa la identidad personal y la información correspondiente a una persona física.

Conceptualmente:

`Usuario → 0..1 Persona`

`Persona → 0..1 Usuario`

Un Usuario podrá existir sin Persona asociada cuando represente una identidad de acceso que no requiera identidad personal.

Una Persona podrá existir sin Usuario y podrá adquirir una cuenta de acceso sin modificar su identidad ni sus funciones previas dentro del dominio.

Cuando una Persona disponga de Usuario, dicha cuenta constituirá su identidad de acceso al sistema.

La existencia de Usuario no determinará por sí sola que la Persona sea Alumno, Instructor u otra especialización.

La relación entre Usuario y Persona es independiente de las asignaciones de seguridad del Usuario.

Todo Usuario deberá disponer de al menos un Rol mediante UsuarioRol, conforme al modelo de seguridad definido en el apartado correspondiente.

La existencia o ausencia de Persona asociada no modifica esta obligación.

### 5.3. Usuario y Auditoria

Cuando una acción auditable sea realizada mediante una cuenta de Usuario, deberá poder identificarse el Usuario que actuó cuando dicha información resulte necesaria para la trazabilidad.

Conceptualmente deberán distinguirse:

* el Usuario que realiza u origina la acción;
* y el elemento del dominio afectado por la acción.

Por tanto, Usuario actuará como posible actor de Auditoria y no deberá confundirse con la entidad auditada.

Una acción automática del sistema podrá carecer de Usuario actor cuando no haya sido realizada mediante una cuenta de Usuario.

La vinculación opcional del Usuario con Persona permitirá, cuando exista, relacionar la identidad de acceso con la persona física correspondiente, pero Auditoria no deberá depender de dicha vinculación para identificar la cuenta que realizó la acción.

Conceptualmente:

`Usuario → 0..* Auditoria`

Desde Auditoria:

`Auditoria → 0..1 Usuario actor`

Un Usuario podrá originar múltiples registros de Auditoria.

Una Auditoria podrá disponer de cero o un Usuario actor.

La ausencia de Usuario actor no deberá impedir que Auditoria conserve un origen identificable cuando la actuación proceda de un proceso automático, integración, tarea programada u otro mecanismo no asociado a una cuenta.

Cuando exista Usuario actor, deberá conservarse la referencia a la cuenta que realizó u originó la actuación.

La ausencia de Usuario no deberá impedir identificar el origen de una actuación automática mediante la información correspondiente de Auditoria.

### 5.4. Alumno como especialización de Persona

Alumno representa la especialización de Persona necesaria para mantener su identidad y trayectoria dentro del ámbito académico.

La información específica de cada participación en un curso no deberá mantenerse directamente en Alumno cuando corresponda al contexto de un Acta concreta.

Dicha información deberá quedar asociada a AlumnoActa.

Por tanto, deberán diferenciarse conceptualmente:

* Persona → identidad personal;
* Alumno → identidad y trayectoria académica;
* AlumnoActa → participación concreta en un Acta.

Un mismo Alumno podrá disponer de múltiples AlumnoActa a lo largo del tiempo.

Esta separación permite conservar su historial sin duplicar la identidad personal ni convertir cada participación en un nuevo Alumno.

**Constitución durante incorporación:** en el recorrido definido, Persona puede adquirir condición de Alumno al incorporarse válidamente a un Acta mediante AlumnoActa; en ese momento se completan los datos académicos propios necesarios. Si ya existe Alumno de la Persona, se reutiliza, sin otro Alumno por Acta. No se exige condición académica preexistente universal para iniciar la incorporación. Conservar separación de identidad personal, especialización y participación; la aclaración no decide tablas o persistencia.

Si falta Persona, el alta complementaria responsable puede iniciarse desde el contexto; el éxito personal no constituye automáticamente Alumno. La condición inicial y la participación deben quedar suficientemente conservadas para comunicar incorporación realizada, con fundamento e histórico. Intento o parcialidad no prueban completitud ni autorizan rollback supuesto o borrado de identidades válidas anteriores.

La posibilidad de alta académica previa y autoservicio en otra Empresa/futuro permanece abierta pero pendiente de reglas específicas. No imponer que todo Alumno tenga una participación desde su alta en cualquier contexto, ni crear por esta previsión un parámetro, modalidad o permiso universal. RN-ALU-013, RF-ALU-007, CU-008 y PRC-003 concretan el recorrido actual;

### 5.5. Instructor como especialización de Persona

Instructor representa la especialización de Persona necesaria para mantener la información correspondiente a su identidad profesional y capacitación dentro del dominio.

La existencia de Instructor no implicará capacidad universal para impartir cualquier actividad.

Deberán diferenciarse:

* la identidad personal mantenida por Persona;
* la condición de Instructor;
* la capacitación disponible;
* y las participaciones o asignaciones concretas del Instructor.

Un Instructor podrá intervenir en múltiples Actas, prácticas, actividades, evaluaciones o planificaciones cuando reúna las condiciones necesarias.

La relación concreta entre Instructor y cada actividad no deberá confundirse con la especialización Persona–Instructor.

### 5.6. Participaciones contextuales del Instructor

La participación de un Instructor deberá interpretarse en el contexto concreto en el que desarrolla su función.

La condición general de Instructor no implicará que deba participar globalmente en un Acta para poder intervenir en alguna actividad relacionada con ella.

Un Instructor podrá, entre otras posibilidades:

* participar de forma general en un Acta;
* participar únicamente en una práctica;
* asistir o realizar seguimiento de un AlumnoActa concreto;
* participar en una evaluación;
* intervenir en formación;
* participar en una actividad planificada;
* asumir una responsabilidad específica;
* o desempeñar otras funciones admitidas por el dominio.

Estas participaciones representan relaciones funcionalmente diferentes y no deberán fusionarse automáticamente en una única relación genérica Instructor–Acta.

#### 5.6.1. Participación general mediante ActaInstructor

`ActaInstructor` representa la participación de un Instructor dentro del contexto general de un Acta.

Conceptualmente:

`Acta 1 — 0..* ActaInstructor`

`Instructor 1 — 0..* ActaInstructor`

Cada ActaInstructor deberá relacionarse con exactamente un Acta y exactamente un Instructor.

La relación podrá conservar información propia de la participación.

Entre dicha información podrá encontrarse el Tipo que determine la función desempeñada por el Instructor dentro del Acta.

Por tanto, dos participaciones de Instructor no deberán considerarse equivalentes únicamente porque relacionen los mismos tipos de conceptos.

La función desempeñada forma parte del significado de la participación.

Ejemplos de funciones podrán incluir, según las clasificaciones disponibles:

* Instructor principal;
* Instructor colaborador;
* responsable;
* apoyo;
* coordinador;
* u otras funciones configuradas mediante `Tipo`.

Los valores concretos no se fijan en este documento y deberán proceder de la clasificación correspondiente.

#### 5.6.2. Atención individual mediante AlumnoActaInstructor

`AlumnoActaInstructor` representa la relación entre un Instructor y un AlumnoActa concreto cuando el Instructor desempeña una función individual respecto de dicho alumno.

Conceptualmente:

`AlumnoActa 1 — 0..* AlumnoActaInstructor`

`Instructor 1 — 0..* AlumnoActaInstructor`

Cada AlumnoActaInstructor deberá relacionar un único AlumnoActa con un único Instructor.

La existencia de esta relación no requerirá que el Instructor participe necesariamente como Instructor general de toda el Acta mediante ActaInstructor, salvo que una regla específica lo exija para un contexto determinado.

La relación podrá conservar información propia, incluido el Tipo que determine la función del Instructor respecto del AlumnoActa.

Dicha función podrá representar, según corresponda:

* seguimiento;
* tutoría;
* apoyo;
* evaluación;
* supervisión;
* responsabilidad individual;
* u otras funciones permitidas.

La función concreta podrá clasificarse mediante `Tipo` cuando corresponda.

#### 5.6.3. Participación del Instructor en una práctica

Un Instructor podrá participar en una práctica concreta sin que dicha participación implique necesariamente:

* participación general en el Acta mediante ActaInstructor;
* atención individual continuada de un AlumnoActa mediante AlumnoActaInstructor;
* ni participación en otras prácticas de la misma Acta.

La participación del Instructor en una realización concreta de Practica se representará mediante `ActaPracticaInstructor`.

Conceptualmente:

`ActaPractica 1 — 0..* ActaPracticaInstructor`

`Instructor 1 — 0..* ActaPracticaInstructor`

Cada ActaPracticaInstructor deberá relacionar una única ActaPractica con un único Instructor.

ActaPracticaInstructor podrá conservar información propia de la participación, entre ella:

* clasificación de la función mediante `Tipo`;
* Fechas funcionales mediante Fecha y Tipo cuando resulte necesario;
* duración;
* responsabilidad;
* participación efectiva;
* observaciones;
* y demás información propia de la relación.

La función desempeñada podrá corresponder, entre otras posibilidades, a Instructor principal, auxiliar, apoyo, responsable u otras funciones clasificadas mediante `Tipo`.

La existencia de ActaPracticaInstructor no requerirá que el mismo Instructor disponga también de ActaInstructor.

Cuando la participación produzca consecuencias económicas, estas deberán relacionarse mediante el modelo económico general y no incorporarse obligatoriamente como importes directos de ActaPracticaInstructor.

#### 5.6.4. Consecuencias económicas de la participación del Instructor

La participación de un Instructor podrá generar una o varias consecuencias económicas por el trabajo realizado.

Dichas consecuencias deberán mantenerse diferenciadas de la relación funcional que las origina.

Podrán tener como causante, entre otros contextos:

* ActaInstructor;
* AlumnoActaInstructor;
* ActaPracticaInstructor;
* una evaluación;
* una actividad administrativa;
* u otra participación funcional identificable.

Cuando una participación del Instructor origine una consecuencia económica, esta deberá representarse mediante los conceptos del modelo económico que correspondan a su naturaleza.

Podrán intervenir, según el caso:

* ObligacionEconomica;
* Pago;
* ApunteContable;
* ApunteCausante;
* u otros conceptos económicos admitidos.

Cuando exista un ApunteContable derivado de la participación, deberá poder relacionarse con el hecho funcional correspondiente mediante ApunteCausante.

La participación funcional no deberá almacenar obligatoriamente el importe económico que posteriormente pueda derivarse de ella.

Un mismo hecho funcional podrá:

* no producir consecuencia económica;
* producir una única consecuencia;
* producir varias consecuencias;
* o ser objeto de ajustes posteriores.

La utilización de ApunteContable y ApunteCausante deberá permitir conservar la trazabilidad entre el trabajo realizado y sus consecuencias económicas.

### 5.7. Independencia de las participaciones del Instructor

Las distintas participaciones de un Instructor deberán considerarse independientes salvo que una regla del dominio establezca expresamente una dependencia entre ellas.

En particular:

* participar en un Acta no implicará participar en todas sus prácticas;
* participar en una práctica no implicará ser Instructor general del Acta;
* asistir a un AlumnoActa no implicará asistir al resto de alumnos del Acta;
* participar en una evaluación no implicará asumir otras funciones formativas;
* y recibir una retribución por una participación no implicará necesariamente retribución por otras participaciones.

Cuando varias participaciones correspondan al mismo Instructor podrán mantenerse relacionadas mediante su identidad común sin fusionar los contextos funcionales que representan.

---

### Incorporación de la condición de Alumno y participación

**Constitución y fuentes funcionales:** RN-ALU-013 y RF-ALU-007 sustentan que una Persona pueda adquirir condición de Alumno al incorporarse válidamente mediante AlumnoActa, con datos académicos propios necesarios. Persona existente con Alumno se reutiliza; Persona sin condición prepara sujeto y la constituye con participación válida; si falta Persona, alta complementaria según CU-075 bajo Gestor autorizado y retorno de identidad real. No se crea un objetivo de alta académica independiente por deducción de una clase. RN/RF-PER mantienen identidad personal separada y disponibilidad desde contexto. RF-ALU-001/RN-ALU-001/002/003 conservan participaciones e historial.

**Identidad, funciones y facultad:** DOM-001 y DOM-003 §§4.4/5.4/5.2 mantienen Persona física, especialización Alumno, información común, identidad académica y participación en Acta diferenciadas. No otro Alumno por cada Acta o nueva Persona para evitar conflicto. Usuario continúa Actor externo de incorporación; la actuación que constituye condición inicial requiere la facultad de Gestor definida en el recorrido actual. Ser Usuario, estar autenticado o tener Rol por defecto no concede automáticamente alta personal/académica. Función de quien utiliza Usuario no crea Actor secundario o partición nuevos. RN-SEG-004 separa función de Rol; no cuenta, credenciales o seguridad por ser Alumno. Vínculo Persona–Usuario opcional conservado, sin asociación estructural nueva o acceso entre Empresas inferido.

**Flujo y datos por responsabilidad:** CU-008 §§6/7/8/E3/21 y PRC-003 §§4/8.1/8.2/8.11/9.2/10.2/17 no exigen Alumno previo universal. Preparar condición inicial no equivale a haberla constituido; se comprueban facultad específica, sujeto/identidad, suficiencia, Acta preparada/admisible, condiciones y Prerrequisitos exigibles ahora, información previa válida, Fechas, misma participación y naturaleza ordinaria. No se atribuye a una declaración acreditación o cumplimiento, ni se crea Reconocimiento formal en un AlumnoActa aún inexistente; procesos responsables conservan fronteras.

**Resultados e histórico:** sólo Incorporación realizada/no realizada; hechos y límites califican su interpretación sin tercer Resultado académico. Una condición inicial no se comunica completada por un intento o participación no válida. No realizado no implica ausencia absoluta de efectos o rollback, no elimina Persona válidamente registrada ni Alumno anterior o sus participaciones. RN-AUD-001/002/003/004 y RN-ALU-002/003 conservan fundamento, contexto, actor/origen reales e histórico independiente de Auditoria. Fechas funcionales y marcas técnicas separadas, con naturaleza/precisión y multiplicidad pertinentes; no unicidad general por Tipo. No orden físico de escrituras, transacción, reversión técnica o mecanismo de comunicación inventados.

**Variantes futuras:** no se impone que todo Alumno de cualquier Empresa deba nacer siempre con Acta. Alta académica previa y autoservicio mediante Usuario específicamente autorizado son posibilidades pendientes de finalidad, facultad, información, validación e intervención del Gestor. Son cuestiones distintas: una Empresa puede necesitar una sin otra. No se activan por el Actor Usuario actual, por modalidad a distancia, por cuenta existente o por un parámetro nuevo supuesto. No se decide Configuracion, aprobación o catálogo de permisos. Estos pendientes no impiden usar el recorrido definido, pues sus fronteras son explícitas.

## 6. Títulos, normativa y condiciones

El Título representa la titulación cuya obtención constituye la finalidad de un Acta.

Cada Título deberá permitir determinar las condiciones generales que resulten aplicables para su obtención conforme a Normativa, Requisito, Prerrequisito y demás disposiciones correspondientes.

Estas condiciones generales constituyen la referencia para organizar las Actas destinadas a dicho Título, pero no deberán confundirse con las condiciones concretas finalmente establecidas para un Acta determinada.

El dominio deberá permitir conservar la evolución de las condiciones de obtención de un Título sin reinterpretar automáticamente las Actas organizadas bajo condiciones anteriores.

La Plantilla de Acta podrá utilizarse como mecanismo opcional para preparar y reutilizar definiciones, valores, previsiones y referencias habituales para organizar Actas.

Por tanto, deberán mantenerse conceptualmente diferenciados:

* el Título;
* sus condiciones generales de obtención;
* la Normativa que las fundamenta;
* los Requisitos y Prerrequisitos;
* la Plantilla de Acta, cuando se utilice;
* y las condiciones concretas de cada Acta.

### 6.1. Título y condiciones de obtención

**Perfil del catálogo regulado:** en DC-005 se adopta la clase técnica existente `Titulo` como entrada del catálogo académico regulado, con `naturaleza` obligatoria que distingue Título y Licencia. Es una decisión explícita de representación para conservar las naturalezas exigidas por IFNT-FAVM, no una afirmación de que toda licencia sea jurídicamente un título ni una estructura de clases dictada por ese inventario. La denominación técnica compartida no elimina las condiciones distintas de obtención, autoridad, formación o expedición de cada naturaleza, y no crea otra identidad por Alumno/Acta. Los Títulos mantienen las relaciones y prerrequisitos ya definidos; una licencia no satisface por su categoría un prerrequisito que exija un Título concreto.

Nivel descriptivo opcional mediante Tipo no determina jerarquía legal o competencia. Las Fechas de aplicación de la definición y las de una disposición se conservan por Fecha/Tipo con contexto o versión, diferenciadas de expedición individual y timestamps. La localización web de una Normativa se conserva mediante Enlaces del mecanismo transversal ya existente, sin una URL escalar paralela. La relación Titulo–Normativa sigue N:M potencial, sin clase asociativa mientras no requiera información propia; los datos aplicados se conservan en su contexto responsable.

Cada Título deberá poder disponer de las condiciones generales necesarias para determinar cómo puede obtenerse.

**Relación conceptual Titulo–Requisito:** N:M potencial, 0..* en ambos extremos. Una definición puede contribuir a varios Titulos sin equivalencia universal; un Titulo puede tener varios Requisitos generales. Asociación simple, sin propiedad exclusiva o clase intermedia mientras no haya datos propios del vínculo. Fuente, contexto, exigibilidad e interpretación histórica siguen en sus responsabilidades; la relación no acredita cumplimiento o aplicabilidad a cualquier Acta..* bilateral, roles y Documentation conformes; sin ajustes materiales pendientes. La selección de condiciones e historia de pertenencia siguen requiriendo realización técnica antes de operar. No cambia por ello el contrato conceptual. Prerrequisito hereda la relación sin duplicarla.

**Mantenimiento del conjunto general:** DC-004 §3.4 concreta el contrato de CU-019: delimitar propuesta y aplicación; comprobar condiciones compartidas, fuentes y cambios; revalidar lo confirmado y conservar composición, contenido y antecedentes recuperables. Una retirada posterior no borra pertenencia utilizada o condiciones concretas de Acta. La asociación actual no es un historial de conjuntos. Contrato documental compatible, sin nueva clase, atributo o método UML; representación temporal, integridad y concurrencia se realizarán y comprobarán antes de operar.

El catálogo oficial inicial del ámbito del proyecto se prepara para incorporarse al crear la base de datos con los títulos existentes, atribuciones, documentación de referencia y exigencias oficiales. Su existencia precede a la oferta concreta de cada Empresa y a las Actas que organice; no depende de un alta manual ordinaria por Empresa.

La definición oficial se mantiene conforme a los cambios de autoridad competente, con fuente, vigencia, ámbito e histórico. Configuracion puede seleccionar oferta y opciones permitidas, pero no cambiar la identidad legal, atribuciones u obligaciones del título. La formación comercial y las condiciones organizativas de Acta conservan su responsabilidad propia.

Se distinguen el catálogo, la titulación obtenida por una Persona y su tarjeta. La Licencia de Navegación conserva su naturaleza diferenciada en el catálogo de referencia; su inclusión no afirma que sea un quinto título ordinario ni decide una nueva clase o estructura física. IFNT-FAVM §§7.1–7.27 conserva las fichas y el contraste de fuentes; RN-TIT-001/004 y RF-TIT-001/003 expresan las obligaciones funcionales internas.

Estas condiciones podrán comprender, según el Título y la normativa aplicable:

* formación;
* Practica y TituloPractica;
* evaluación;
* Examen;
* requisitos médicos;
* Documento;
* titulaciones previas;
* requisitos administrativos;
* tasas oficiales;
* edades o condiciones personales;
* condiciones temporales representadas mediante Fecha y Tipo cuando corresponda;
* y otras condiciones exigibles.
No todos los Títulos deberán requerir las mismas condiciones.

En particular, la existencia de un Título no implicará automáticamente:

* examen;
* las mismas prácticas;
* idénticos requisitos documentales;
* los mismos prerrequisitos;
* ni el mismo procedimiento de obtención.

Las condiciones deberán representarse mediante los conceptos y relaciones que correspondan a su significado funcional.

No deberá crearse automáticamente un concepto independiente para cada clase de condición cuando esta pueda expresarse correctamente mediante Requisito, TituloPractica, Normativa, Fecha, Tipo u otro concepto ya existente.

**Reglas relacionadas:** RN-TIT-001, RN-TIT-002, RN-TIT-004.

### 6.2. Prerrequisitos para la obtención de un Título

Un Título podrá exigir el cumplimiento previo de uno o varios prerrequisitos como condición para su obtención.

Conceptualmente se adopta la generalización:

`Requisito <|-- Prerrequisito`

Todo `Prerrequisito` es un `Requisito`, porque continúa representando una condición exigible, pero incorpora una restricción temporal estable: deberá encontrarse satisfecho antes del momento funcional en que resulte exigido. No todo Requisito es un Prerrequisito.

La especialización no se utiliza para reutilizar atributos, sino porque existe una relación semántica estable de tipo «es un».

Los prerrequisitos podrán consistir, entre otros, en:

* posesión de un Título previo;
* realización o superación previa de una Practica exigida mediante TituloPractica;
* acreditación de una condición previamente obtenida;
* o cualquier otro antecedente exigido por la normativa aplicable.

Dentro del modelo, los cursos formativos obligatorios que funcionalmente se gestionen junto con otras prácticas necesarias para la obtención de un Título se representarán dentro del ámbito de las prácticas.

Por tanto, un curso exigido normativamente, como el curso de radio-operador de corto alcance, podrá tratarse conceptualmente como una práctica requerida cuando así corresponda a la organización funcional adoptada por el proyecto.

Un mismo prerrequisito podrá resultar válido para distintos Títulos cuando así lo establezcan las condiciones aplicables.

La definición del prerrequisito asociada al Título no deberá confundirse con la acreditación de su cumplimiento por parte de un Alumno concreto.

El cumplimiento podrá acreditarse mediante:

* histórico existente en el propio sistema;
* AlumnoActaPractica válida realizada con anterioridad;
* reconocimiento de Practica;
* Documento externo válido;
* titulación previa;
* u otro antecedente admitido por las reglas aplicables.

Cuando un prerrequisito haya sido satisfecho previamente y continúe siendo válido, no deberá exigirse su repetición salvo que la normativa o las condiciones aplicables establezcan lo contrario.

La relación podrá necesitar conservar información relativa a:

* normativa aplicable;
* Fechas funcionales mediante Fecha y Tipo cuando corresponda;
* momento o condición de exigencia;
* condiciones de reconocimiento;
* equivalencias;
* forma de acreditación;
* y demás restricciones aplicables.

**Reglas relacionadas:** RN-TIT-002, RN-TIT-003, RN-PRA-001, RN-PRA-004, RN-PRA-006, RN-ALU-008, RN-ALU-010, RN-NOR-008.

### 6.2.1. CumplimientoRequisito

`CumplimientoRequisito` representa el hecho contextual e histórico mediante el que queda establecido que un AlumnoActa satisface un Requisito aplicable.

Conceptualmente:

`AlumnoActa 1 — 0..* CumplimientoRequisito`

`Requisito 1 — 0..* CumplimientoRequisito`

Cada `CumplimientoRequisito` deberá corresponder exactamente a un AlumnoActa y a un Requisito. Cuando el requisito sea un `Prerrequisito`, deberá poder determinarse además que el cumplimiento era válido en el momento funcional en que resultaba exigido.

`CumplimientoRequisito` podrá conservar, cuando resulte necesario:

* Fechas funcionales;
* contexto normativo;
* alcance del cumplimiento;
* observaciones;
* Estado cuando represente una situación funcional que deba conservarse;
* evidencia o antecedente utilizado;
* Reconocimiento que haya servido de fundamento;
* y trazabilidad suficiente para reconstruir por qué la condición se consideró satisfecha.

La existencia de un Documento, Resultado, AlumnoActaPractica u otro antecedente no genera por sí sola un `CumplimientoRequisito`.

Del mismo modo, una comprobación fallida o una mera actuación de Auditoria no deberá convertirse artificialmente en cumplimiento. Si una condición deja de producir efectos en un contexto posterior, el cumplimiento histórico válido no deberá sobrescribirse ni reinterpretarse retroactivamente.

La evidencia podrá proceder de conceptos heterogéneos del dominio. D7 no crea una superclase genérica `Evidencia`; la representación UML y técnica de las referencias a evidencias heterogéneas deberá preservar su significado sin introducir una abstracción artificial.

**Contrato lógico de referencias:** DC-004 §3.1 precisa identidad, contexto histórico, evidencias utilizadas, admisión, integridad y recuperación para cumplimiento y reconocimiento. DC-004 §3.2 elige la representación lógica JSON versionada de los cuatro valores existentes y sus responsabilidades de resolución, sin convertir strings/JSON en relaciones implementadas ni crear una superclase. Resolutores, referencias de contexto, conservación, integridad y validación técnica conservan realización pendiente.

**Detalle compatible DC-004:** cumplimiento conserva contexto de satisfacción, referencia recuperable de condiciones/fuente/evidencia, fundamento, exigibilidad y alcance suficientes, con Fechas funcionales y límites. Requisito conserva definición, criterios, aplicación, fuente y momento de exigencia; Prerrequisito hereda su perfil sin duplicar identidad/disponibilidad y añade la restricción semántica de anterioridad. Disponibilidad, vigencia académica e histórico permanecen distintos; no se crea cumplimiento pendiente por ausencia de información o no satisfacción.

**Reglas relacionadas:** RN-NOR-005, RN-NOR-008, RN-DOC-003, RN-DOC-008, RN-ALU-008, RN-ALU-009, RN-AUD-006, RN-AUD-008.

### 6.2.2. Reconocimiento

`Reconocimiento` representa una decisión funcional con identidad propia mediante la que un antecedente previamente existente, válido y aplicable se admite para producir efectos en una condición concreta de un contexto académico de destino.

Conceptualmente:

`AlumnoActa 1 — 0..* Reconocimiento`

Cada Reconocimiento deberá pertenecer a exactamente un AlumnoActa de destino.

Cada Reconocimiento deberá identificar exactamente un antecedente principal de origen y exactamente una condición de destino. El antecedente podrá ser de naturaleza heterogénea, por ejemplo AlumnoActaPractica, Resultado, AlumnoExamenModulo, AlumnoExamenMateria, Documento, titulación previa, cumplimiento histórico u otro hecho admitido.

La condición de destino podrá ser, según corresponda:

* un Requisito, incluido un Prerrequisito;
* una TituloPractica;
* u otra condición explícitamente admitida por el dominio.

No se crea por ello una superclase genérica `Condicion` ni una superclase genérica `Antecedente`. D7 consolida la responsabilidad transversal del Reconocimiento y deja para la representación UML posterior el mecanismo exacto mediante el que se mostrarán extremos heterogéneos.

Reconocimiento deberá poder conservar, cuando resulte necesario:

* antecedente de origen;
* AlumnoActa de destino;
* condición de destino;
* alcance total o parcial;
* evidencia utilizada;
* Fechas funcionales;
* procedencia, órgano o responsable funcional;
* motivo, Documento o referencia justificativa;
* observaciones;
* y trazabilidad.

El reconocimiento no modifica, copia ni recrea el antecedente original.

Cuando un Reconocimiento sea fundamento suficiente para satisfacer un Requisito, podrá existir relación:

`Reconocimiento 0..1 — 0..1 CumplimientoRequisito`

La ausencia de `CumplimientoRequisito` será válida cuando el reconocimiento produzca otro efecto contextual, sea parcial o tenga como destino una condición distinta de Requisito, como TituloPractica.

**Precisión compatible DC-004:** la opcionalidad es bilateral: un CumplimientoRequisito puede no utilizar Reconocimiento si la condición se acredita directamente; si lo utiliza, corresponde como máximo a una decisión suficiente para ese mismo AlumnoActa y Requisito. Un Reconocimiento mantiene como máximo un cumplimiento y puede no producir ninguno. La lectura anterior con Reconocimiento obligatorio para todo cumplimiento contradice RN-ALU-008/010 y PRC-013, que distinguen comprobar directamente una titulación previa de atribuirle efectos en otra condición posterior. La corrección no dispensa reconocimiento expreso cuando RN-ALU-008 lo exige. El XMI de partida de DC-004 además muestra 0..* junto a CumplimientoRequisito: debe corregirse a 0..1 conforme al límite ya fijado.

La decisión conserva referencia inequívoca/resoluble a un antecedente principal, una condición concreta, evidencia, fuentes, alcance y fundamento. Las referencias textuales del perfil no cierran el mecanismo estructural heterogéneo o su integridad técnica; siguen pendientes antes de operar con esos vínculos. No asociación universal Acreditacion–CumplimientoRequisito ni superclases artificiales. Una solicitud, rechazo o comprobación fallida no se registra como reconocimiento favorable o cumplimiento existente.

**Reglas relacionadas:** RN-ALU-008, RN-ALU-009, RN-PRA-006, RN-PRA-007, RN-DOC-008, RN-AUD-005, RN-AUD-007.

### 6.2.3. Momento de exigibilidad y efecto de un Requisito pendiente

La existencia de un Requisito aplicable a un AlumnoActa no determinará por sí sola que dicho Requisito deba encontrarse satisfecho antes de cualquier actividad de su recorrido académico.

Deberá distinguirse:

`existencia del Requisito`

de:

`momento funcional en el que resulta exigible`.

Un Requisito pendiente no impedirá automáticamente la participación del AlumnoActa en una ActaPractica cuando las condiciones aplicables permitan satisfacerlo con posterioridad.

Solo deberá considerarse impeditivo para una determinada actividad cuando exista una regla aplicable que determine expresamente su satisfacción previa.

Entre dichas reglas podrán encontrarse:

* su propia naturaleza como Prerrequisito;
* una obligación establecida por Normativa;
* una exigencia de la administración u organismo competente;
* una condición obligatoria de seguridad;
* o cualquier otra regla funcional que establezca válidamente su carácter previo.

Por tanto:

`Requisito pendiente ≠ impedimento automático de realización`

y:

`Prerrequisito exigible y no satisfecho → puede impedir el efecto para el que resulte previo`

La posibilidad de realizar una actividad con un Requisito pendiente no implicará que dicho Requisito quede satisfecho por la mera realización.

Asimismo, la satisfacción posterior del Requisito no deberá modificar retroactivamente los hechos correctamente conservados de la realización anterior.

El momento de exigibilidad deberá poder interpretarse junto con las Fechas, Normativa, contexto académico y demás reglas aplicables sin convertir toda condición temporal en una nueva especialización de Requisito.

**Reglas relacionadas:** RN-TIT-002, RN-TIT-003, RN-PRA-004, RN-PRA-005, RN-NOR-008, RN-ALU-010.

### 6.3. Normativa aplicable al Título

Un Título podrá estar relacionado con una o varias disposiciones normativas que determinen o condicionen su obtención.

Una misma disposición normativa podrá afectar a distintos Títulos.

Conceptualmente:

`Título → 0..* Normativa`

`Normativa → 0..* Título`

La relación deberá permitir interpretar qué normativa fundamenta las condiciones aplicables al Título y su evolución temporal.

No deberá suponerse que toda modificación normativa afecta de la misma forma a todos los Títulos relacionados con ella.

Cuando sea necesario deberán poder determinarse:

* ámbito de aplicación;
* vigencia temporal cuando resulte relevante, representada mediante Fecha y Tipo;
* territorio;
* administración competente;
* condiciones afectadas;
* y demás circunstancias necesarias para interpretar la relación.

La existencia de normativa nueva no deberá modificar retroactivamente las condiciones históricas aplicadas a Actas anteriores.

La relación entre Título y Normativa podrá mantenerse como una asociación conceptual N:M mientras no sea necesario conservar información propia de dicha relación.

Normativa deberá permitir conservar la referencia suficiente a la disposición oficial correspondiente, incluida, cuando exista, la dirección o referencia web desde la que pueda consultarse.

Las particularidades territoriales o administrativas que afecten a convocatorias, lugares de examen u otros procedimientos concretos deberán representarse preferentemente en los conceptos correspondientes y no trasladarse automáticamente a la relación Título–Normativa.

Cuando la combinación específica entre un Título y una Normativa necesite conservar información propia, deberá revisarse si dicha relación requiere representación conceptual propia.

### 6.4. Plantilla de Acta

Plantilla de Acta representa una definición reutilizable destinada a facilitar la preparación de Actas.

Su finalidad es permitir definir previamente valores, previsiones, referencias y condiciones habituales sin que sea necesario incorporarlos nuevamente cada vez que se organice un Acta de características semejantes.

La utilización de una Plantilla de Acta será opcional.

un Acta podrá:

* crearse a partir de una Plantilla de Acta;
* o crearse directamente sin utilizar ninguna plantilla.

Del mismo modo, una Plantilla de Acta podrá existir sin que llegue a utilizarse para crear un Acta.

La Plantilla de Acta podrá definir o proponer, según corresponda:

* Título;
* condiciones;
* requisitos;
* prácticas previstas mediante PlantillaPractica;
* condiciones reutilizables para prácticas;
* Instructores;
* Centros;
* Buques;
* Vehiculos;
* Remolques;
* recursos necesarios para transporte o logística;
* LugarPractica;
* LugarExamen;
* otros recursos;
* planificación;
* documentación;
* condiciones económicas;
* y demás elementos reutilizables necesarios para preparar un Acta.

La inclusión de un elemento en una Plantilla de Acta no deberá interpretarse como un hecho ocurrido ni como una asignación efectiva dentro de un Acta.

La plantilla representa una preparación reutilizable.

El Acta representa el curso concreto finalmente organizado.

### 6.5. Plantilla de Acta y Título

Una Plantilla de Acta podrá existir sin estar asociada a un Título.

Las Plantillas de Acta sin Título podrán utilizarse como definiciones genéricas para reutilizar recursos, Instructores, Centros, Buques, lugares, planificación y demás elementos independientes de una titulación concreta.

Cuando una Plantilla de Acta esté destinada específicamente a un Título podrá asociarse a dicho Título.

Conceptualmente:

`Plantilla de Acta → 0..1 Título`

`Título → 0..* Plantillas de Acta`

Una Plantilla de Acta no deberá asociarse simultáneamente a varios Títulos.

Cuando una definición reutilizable resulte aplicable a distintos Títulos deberá mantenerse como Plantilla de Acta genérica y las particularizaciones correspondientes deberán aplicarse al contexto concreto.

### 6.6. Plantilla de Acta y Acta

Una Plantilla de Acta podrá utilizarse como origen de múltiples Actas.

Un Acta podrá haberse creado a partir de una Plantilla de Acta o directamente sin utilizar ninguna.

Conceptualmente:

`Plantilla de Acta 1 — 0..* Acta`

Desde Acta:

`Acta → 0..1 Plantilla de Acta de origen`

Cada Acta podrá tener como máximo una Plantilla de Acta de origen.

La ausencia de Plantilla de Acta de origen será válida cuando el Acta haya sido creada directamente.

La relación representa el origen utilizado para preparar el Acta y no una dependencia dinámica permanente entre ambas.

Una vez creado su contexto inicial, el Acta tendrá identidad funcional propia, pero ello no implicará que se encuentre ya suficientemente preparada.

Sus condiciones y relaciones concretas podrán determinarse progresivamente durante la preparación. Antes de consolidarla como suficientemente preparada deberán quedar determinadas las condiciones obligatorias aplicables y deberá existir información suficiente para interpretar razonablemente su futura realización.

La condición de Acta suficientemente preparada dependerá del contexto funcional y de las reglas responsables, incluida la decisión del Gestor cuando corresponda. Esta distinción no crea por sí misma una clase `ViabilidadActa`, `EstudioViabilidad`, `DecisionActa` ni un Estado estructural específico.

Las modificaciones posteriores realizadas sobre la Plantilla de Acta no deberán modificar automáticamente las Actas creadas anteriormente a partir de ella.

Cuando resulte necesario para la trazabilidad, deberá poder conservarse qué Plantilla de Acta se utilizó como origen de un Acta.

### 6.7. Materialización de una Plantilla de Acta en un Acta

La utilización de una Plantilla de Acta deberá entenderse como un mecanismo opcional de preparación de una nueva Acta.

La creación directa sin Plantilla y la creación con Plantilla deberán conducir a la determinación del contexto concreto del Acta; ninguna de las dos vías demostrará por sí sola que el Acta esté suficientemente preparada.

Al crear o preparar un Acta a partir de una plantilla deberá distinguirse entre:

* valores utilizados como propuesta o valor inicial;
* conceptos independientes referenciados desde la plantilla;
* relaciones que deberán crearse específicamente para la nueva Acta;
* condiciones que deberán adaptarse;
* y condiciones que deberán conservarse como parte del contexto histórico del Acta.

No todas las relaciones existentes en una Plantilla de Acta deberán convertirse automáticamente en relaciones efectivas del Acta.

Cada elemento deberá materializarse conforme a su significado y a las reglas de negocio aplicables.

Por ejemplo:

* un Instructor incluido en una plantilla no deberá considerarse participante efectivo hasta que exista la participación correspondiente;
* un Buque previsto no deberá considerarse utilizado hasta que exista su asignación efectiva;
* un Vehiculo o Remolque previsto no deberá considerarse utilizado hasta que exista la relación funcional efectiva correspondiente;
* una previsión de transporte no deberá considerarse un Desplazamiento realizado hasta que exista el hecho concreto correspondiente;
* un Centro previsto no deberá considerarse automáticamente utilizado para todas las funciones posibles;
* una PlantillaPractica no deberá considerarse ActaPractica realizada ni definitivamente programada hasta su materialización en el Acta correspondiente;
* y un LugarPractica o LugarExamen previsto podrá necesitar confirmación o sustitución para el Acta concreta.

El Acta resultante podrá modificar los elementos procedentes de la plantilla cuando dicha modificación esté permitida.

Una vez consolidados en el Acta, dichos elementos pertenecerán al contexto del Acta y no deberán depender de modificaciones posteriores de la plantilla.

### 6.8. PlantillaPractica

`PlantillaPractica` representa la previsión reutilizable de una Practica dentro de una Plantilla de Acta.

Conceptualmente:

`Plantilla de Acta 1 — 0..* PlantillaPractica`

`Practica 1 — 0..* PlantillaPractica`

Cada PlantillaPractica deberá relacionar una única Plantilla de Acta con una única Practica.

PlantillaPractica podrá conservar información reutilizable necesaria para preparar un ActaPractica, como:

* clasificación o finalidad de la inclusión mediante `Tipo` cuando corresponda;
* obligatoriedad prevista cuando corresponda;
* duración prevista;
* número previsto de sesiones;
* orden;
* planificación relativa respecto del inicio del Acta;
* día o periodo relativo;
* hora prevista;
* LugarPractica previsto;
* condiciones;
* observaciones;
* y demás valores reutilizables.

La planificación relativa permitirá expresar cuándo debería realizarse la práctica respecto de una referencia de la futura Acta sin fijar necesariamente una fecha absoluta.

PlantillaPractica representa una previsión y no una realización efectiva.

La existencia de PlantillaPractica no implicará:

* que la práctica haya sido realizada;
* que se encuentre ya programada definitivamente;
* que todos los AlumnoActa deban realizarla;
* ni que los recursos previstos hayan sido utilizados.

Cuando se cree un Acta a partir de una Plantilla de Acta, PlantillaPractica podrá utilizarse para generar o proponer el ActaPractica correspondiente.

El ActaPractica resultante deberá disponer de identidad y condiciones propias.

#### Recursos previstos de PlantillaPractica

Una PlantillaPractica podrá disponer de cero o varios PlantillaRecurso específicamente previstos para dicha práctica.

Conceptualmente:

`PlantillaPractica → 0..* PlantillaRecurso`

Desde PlantillaRecurso:

`PlantillaRecurso → 0..1 PlantillaPractica`

Un PlantillaRecurso podrá:

* tener carácter general dentro de la Plantilla de Acta, sin estar asociado a ninguna PlantillaPractica;
* o quedar contextualizado en una única PlantillaPractica cuando el recurso esté previsto específicamente para dicha práctica.

Un mismo PlantillaRecurso no deberá pertenecer simultáneamente a varias PlantillaPractica.

Cuando un mismo recurso real esté previsto para varias prácticas de una misma Plantilla de Acta, deberán poder existir diferentes PlantillaRecurso, cada uno contextualizado en la PlantillaPractica correspondiente.

Esto permitirá conservar independientemente para cada utilización prevista información como:

* función;
* prioridad;
* obligatoriedad;
* cantidad;
* condiciones;
* observaciones;
* u otros valores propios de la previsión.

Cuando un PlantillaRecurso esté asociado a una PlantillaPractica, ambos deberán pertenecer a la misma Plantilla de Acta.

La relación con PlantillaPractica no modificará la naturaleza del recurso referenciado por PlantillaRecurso.

Al materializar la Plantilla de Acta, PlantillaPractica y sus PlantillaRecurso deberán generar o proponer las relaciones efectivas que correspondan según la naturaleza de cada recurso.

La materialización no deberá mantener una dependencia dinámica con la plantilla una vez consolidadas las relaciones efectivas en el Acta.

Los recursos referenciables podrán comprender, cuando corresponda, Buque, Vehiculo, Remolque, instalaciones, material u otros recursos admitidos por el dominio.

La representación conceptual de PlantillaRecurso deberá expresar la previsión del recurso sin determinar todavía el mecanismo técnico utilizado para referenciar recursos de distinta naturaleza.

### 6.9. TituloPractica

Un Título podrá exigir la realización, superación o satisfacción de una o varias Practica como condición para su obtención.

La relación entre Título y cada Practica exigida deberá representarse mediante TituloPractica.

Conceptualmente:

`Título 1 — 0..* TituloPractica`

`Practica 1 — 0..* TituloPractica`

Cada TituloPractica deberá relacionar un único Título con una única Practica.

Una misma Practica podrá resultar aplicable a distintos Títulos mediante diferentes TituloPractica, pudiendo variar las condiciones de exigencia en cada caso.

El concepto Practica dentro del Sistema podrá comprender tanto actividades prácticas en sentido estricto como determinados cursos o actividades formativas que funcionalmente se gestionen mediante el mecanismo común de prácticas.

La denominación utilizada por la Normativa para una actividad no determinará por sí sola la necesidad de crear una clase diferente cuando funcionalmente pueda gestionarse como Practica dentro del dominio.

TituloPractica representa la exigencia general y deberá mantenerse diferenciada de:

* Practica como definición reutilizable;
* PlantillaPractica como previsión reutilizable;
* ActaPractica como realización contextual dentro de un Acta;
* AlumnoActaPractica como participación y Resultado individual;
* y reconocimiento de una Practica o antecedente previo.

TituloPractica podrá conservar, cuando corresponda:

* obligatoriedad;
* condiciones;
* duración exigida;
* orden;
* Normativa relacionada;
* Fechas funcionales mediante Fecha y Tipo cuando sean necesarias;
* condiciones de reconocimiento;
* equivalencias;
* observaciones;
* y demás información propia de la exigencia.

La existencia de TituloPractica no implicará que una Practica haya sido realizada.

**Detalle de representación compatible:** El perfil de Practica y TituloPractica mantiene sus responsabilidades diferenciadas. Practica conserva referencias generales de duración y necesidad de recursos cuando se conozcan; TituloPractica expresa condiciones, contexto, fundamento, duración exigida, obligatoriedad y recursos particulares, referencias de reconocimiento/equivalencia y Fechas funcionales. Las horas son decimales exactas, positivas cuando se informan; ausencia no es cero. Los booleanos de obligatoriedad/recursos son opcionales sin valor inicial: ausencia no es false y no permite declarar válido un conjunto si falta una determinación esencial. Ninguna condición particular puede reducir obligaciones superiores aplicables. Precio pertenece al contexto comercial. No UK universal Titulo+Practica que elimine variantes de contexto/edición; evitar duplicados efectivos exige valorar alcance y aplicación. Estas concreciones son decisiones de representación del detalle actual, no campos prescritos por la autoridad ni permisos para alterar condiciones oficiales. La ampliación material permanece En elaboración.

**Reglas relacionadas:** RN-TIT-002, RN-PRA-001, RN-PRA-002, RN-PRA-003, RN-PRA-004.

### 6.10. Satisfacción y reconocimiento de TituloPractica

La existencia de una TituloPractica y la realización utilizada por un Alumno para satisfacerla constituyen hechos conceptualmente diferentes.

La existencia de una Practica exigida mediante TituloPractica no implicará que el Alumno deba realizarla necesariamente dentro del Acta actual.

Un AlumnoActa podrá satisfacer una TituloPractica mediante, según corresponda:

* AlumnoActaPractica realizada dentro del Acta correspondiente;
* AlumnoActaPractica histórica que continúe siendo válida;
* reconocimiento de una Practica previamente realizada;
* Documento o acreditación externa válida;
* u otro antecedente admitido por las condiciones aplicables.

Por tanto, deberá diferenciarse entre:

`TituloPractica → qué se exige`

y:

`antecedente o realización → qué permite acreditar su satisfacción para un Alumno`

Cuando una realización o antecedente previo sea utilizado para satisfacer una TituloPractica posterior deberá conservarse la trazabilidad con el hecho que justifica su reconocimiento.

La realización histórica original no deberá duplicarse ni transformarse en una nueva AlumnoActaPractica únicamente por ser reconocida en otro contexto.

El reconocimiento deberá conservar, cuando corresponda:

* Alumno;
* AlumnoActa en cuyo contexto se reconoce;
* TituloPractica satisfecha;
* antecedente utilizado;
* Documento cuando proceda;
* Fechas funcionales mediante Fecha y Tipo;
* decisión de reconocimiento;
* y trazabilidad suficiente.

**Reglas relacionadas:** RN-PRA-004, RN-PRA-006, RN-PRA-007, RN-PRA-008, RN-ALU-008, RN-ALU-009.

### 6.11. ProgramaTeorico y ContenidoTeorico

Cuando el dominio necesite estructurar formación teórica para un Titulo, dicha definición se representará mediante ProgramaTeorico.

Conceptualmente:

`Titulo 1 — 0..* ProgramaTeorico`

Cada ProgramaTeorico deberá corresponder a exactamente un Titulo.

ProgramaTeorico podrá relacionarse con Normativa y Fechas funcionales cuando resulten necesarias para interpretar su vigencia, procedencia o contexto.

La estructura interna se representará mediante ContenidoTeorico:

`ProgramaTeorico 1 — 0..* ContenidoTeorico`

`ContenidoTeorico -> 0..1 ContenidoTeorico padre`

La jerarquía de ContenidoTeorico tendrá profundidad variable y podrá utilizar Tipo para clasificar la función de un nodo cuando resulte útil.

ProgramaTeorico y ContenidoTeorico no constituyen realizaciones docentes.

La modificación posterior de un programa no deberá reinterpretar automáticamente las actividades o hechos históricos que deban conservar su contexto anterior.

**Detalle de representación compatible:** El perfil de DC-006 mantiene la separación de definiciones, previsiones y realizaciones. ProgramaTeorico mantiene finalidad, procedencia y contexto de aplicación, con referencia opcional a la Empresa organizadora y N:M potencial con Normativa. La Empresa se identifica cuando organiza contenidos propios o preparación adicional; no se impone a una definición general ni adquiere autoridad para cambiar obligaciones oficiales. ContenidoTeorico clasifica separadamente función estructural opcional y naturaleza identificada: contenido oficial, organización docente, preparación adicional o agrupación mixta sólo organizativa. Padre e hijos pertenecen al mismo programa; no ciclos ni herencia automática de oficialidad. Es una decisión de representación actual basada en los límites de CU-079, no un esquema de campos o códigos prescrito por la autoridad o recuperado como tal del histórico. Fecha sigue siendo mecanismo transversal para contexto temporal. La ampliación material sigue En elaboración y no acredita implementación de conservación histórica o validadores.

**Reglas relacionadas:** RN-FOR-001, RN-FOR-002, RN-FOR-006, RN-TIT-002, RN-NOR-001, RN-NOR-002, RN-AUD-001.

### 6.12. PlantillaActividadTeorica

Cuando una Plantilla de Acta necesite reutilizar la organización de futuras actividades docentes teóricas podrá utilizar `PlantillaActividadTeorica`.

Conceptualmente:

`Plantilla de Acta 1 — 0..* PlantillaActividadTeorica`

`PlantillaActividadTeorica -> 1 Plantilla de Acta`

Podrá conservar o proponer, cuando resulte necesario:

* ProgramaTeorico aplicable;
* uno o varios ContenidoTeorico previstos;
* duración prevista;
* número o patrón de sesiones;
* planificación relativa respecto del inicio del futuro Acta;
* modalidad;
* Instructor o perfil/capacitación prevista;
* Centro, lugar o medio de impartición;
* recursos;
* condiciones;
* observaciones;
* y demás elementos reutilizables.

PlantillaActividadTeorica representa previsión y no realización. Al crear o preparar un Acta podrá materializarse como una `ActividadTeorica` independiente. La actividad resultante deberá conservar identidad y condiciones propias y no depender dinámicamente de modificaciones posteriores de la Plantilla.

La existencia de PlantillaActividadTeorica no obliga a que toda formación teórica se origine desde una Plantilla ni a reproducir toda la Configuracion efectiva de la Empresa.

**Reglas relacionadas:** RN-FOR-003, RN-FOR-005, RN-ACT-003, RN-CFG-002, RN-AUD-001.

### 6.13. ActividadTeorica

ActividadTeorica representa una unidad concreta de realización docente teórica dentro de un Acta.

Conceptualmente:

`Acta 1 — 0..* ActividadTeorica`

`ActividadTeorica -> 1 Acta`

Una ActividadTeorica podrá estar prevista, reprogramada, cancelada o efectivamente impartida conforme a los hechos y Estados aplicables. La existencia de planificación no implicará por sí sola realización.

Cuando resulte necesario podrá conservar o relacionarse con:

* ProgramaTeorico aplicable;
* ContenidoTeorico trabajado;
* Fechas y horarios funcionales;
* duración prevista y efectiva;
* modalidad;
* Centro, lugar o medio de impartición;
* Instructores;
* recursos;
* EventoCalendario;
* Estado;
* observaciones;
* incidencias;
* y demás condiciones relevantes.

EventoCalendario podrá planificar o coordinar una ActividadTeorica, pero no sustituirá su identidad funcional.

**Reglas relacionadas:** RN-FOR-003, RN-FOR-005, RN-CAL-001, RN-CAL-005, RN-AUD-001.

**Detalle compatible DC-007:** el perfil de ActividadTeorica conserva contexto y referencia de condiciones suficientes, distingue previsión y condiciones efectivas, fundamento y límites de conservación y separa duración prevista/efectiva. El estado organizativo y modalidades opcionales no prueban impartición; completitud de impartición sólo se afirma respecto de un hecho sustentado y no equivale a conservación global completa. Lugar/medio y recursos pertinentes se identifican en sus contextos con referencias suficientes, sin exigir Centro o infraestructura universal. No copia dinámica de programa, plantilla, Normativa o recursos actuales. Es detalle de representación actual, no campos impuestos por norma legal.

### 6.14. ActividadTeorica y ContenidoTeorico

Una ActividadTeorica podrá desarrollar cero o varios ContenidoTeorico.

Un ContenidoTeorico podrá ser desarrollado mediante cero o varias ActividadTeorica.

Conceptualmente:

`ActividadTeorica 0..* — 0..* ContenidoTeorico`

La ausencia de una relación detallada podrá admitirse cuando el contexto no necesite conservar qué contenido concreto fue trabajado.

Cuando la combinación ActividadTeorica–ContenidoTeorico necesite información propia deberá revisarse si la asociación requiere representación conceptual propia.

ContenidoTeorico no deberá identificarse automáticamente con TituloExamenModulo ni TituloExamenMateria.

La correspondencia formación–Examen queda definida conceptualmente como relación opcional N:M:

`ContenidoTeorico 0..* — 0..* TituloExamenMateria`

y, cuando un TituloExamenModulo disponga de significado evaluable independiente que no quede suficientemente expresado por materias:

`ContenidoTeorico 0..* — 0..* TituloExamenModulo`.

Estas relaciones expresan qué formación prepara, cubre o se corresponde académicamente con una unidad evaluable. No convierten la estructura de Examen en programa docente ni comparten identidad. Si en el futuro la correspondencia necesita información propia —por ejemplo grado de cobertura, obligatoriedad o vigencia— deberá evaluarse una representación asociativa específica.

**Reglas relacionadas:** RN-FOR-001, RN-FOR-006.

### 6.15. Participación individual en ActividadTeorica

La participación individual se representará mediante AlumnoActaActividadTeorica.

Conceptualmente:

`AlumnoActa 1 — 0..* AlumnoActaActividadTeorica`

`ActividadTeorica 1 — 0..* AlumnoActaActividadTeorica`

Cada AlumnoActaActividadTeorica deberá relacionar exactamente un AlumnoActa con exactamente una ActividadTeorica.

Podrá conservar, cuando corresponda:

* asistencia;
* participación efectiva;
* duración o proporción individual;
* finalización;
* incidencias;
* observaciones;
* evidencia interna;
* y demás información individual necesaria.

La participación no deberá interpretarse automáticamente como cumplimiento.

El cumplimiento de una condición formativa deberá determinarse posteriormente conforme a las condiciones aplicables al AlumnoActa y a los hechos válidos que la acrediten.

**Reglas relacionadas:** RN-FOR-004, RN-NOR-005, RN-ALU-003, RN-AUD-004.

**Detalle compatible DC-007:** asistencia, participación efectiva y finalización individual se conservan diferenciadas y opcionales; ausencia de valor no es ausencia efectiva ni false. Duración individual y proporción con base/criterio suficientes no se copian de la actividad o del tiempo de Instructor ni declaran cumplimiento. El AlumnoActa y la actividad deben corresponder al mismo Acta, conservando identidad/contexto y sin representar reconocimiento reasignando extremos. El conjunto exigible y sus límites se comprueban sin asumir que alumnos conocidos constituyen todos los requeridos. No control individual detallado universal o nuevo atributo de bucle por el recorrido de CU-045.

### 6.16. Participación del Instructor en ActividadTeorica

La intervención concreta de un Instructor en una ActividadTeorica deberá mantenerse diferenciada de su participación general en el Acta.

Cuando dicha intervención necesite conservar identidad o información propia se utilizará conceptualmente ActividadTeoricaInstructor.

Conceptualmente:

`ActividadTeorica 1 — 0..* ActividadTeoricaInstructor`

`Instructor 1 — 0..* ActividadTeoricaInstructor`

ActividadTeoricaInstructor podrá conservar, cuando corresponda:

* función;
* duración de intervención;
* observaciones;
* incidencias;
* y demás información propia de la participación docente.

Las horas-persona del Instructor no deberán utilizarse automáticamente como duración de la ActividadTeorica.

La representación UML exacta de esta relación como clase asociativa o clase explícita deberá decidirse al construir la vista estructural correspondiente.

**Reglas relacionadas:** RN-FOR-005, RN-INS-001, RN-INS-002, RN-INS-005.

**Detalle compatible DC-007:** se conserva la clase explícita ya construida ActividadTeoricaInstructor, con función opcional desde 211401, contexto/referencia de condiciones, intervención efectiva opcional, fundamento, límites y duración propia en horas decimales. Función, capacitación, seguridad y actuación efectiva son distintas; sin función general previa universal. Las horas-persona simultáneas no multiplican duración lectiva y no generan retribución automática. Fecha y Enlace conservan sus mecanismos transversales. No UK del par universal, duplicados por cambio de estado o versiones ejecutables por un string.

### 6.17. Condiciones generales y condiciones concretas del Acta

Las condiciones definidas para un Título representan las condiciones generales conocidas para su obtención.

Al organizar un Acta deberán determinarse las condiciones concretas aplicables a dicha Acta conforme a:

* el Título;
* la Normativa aplicable;
* el ámbito territorial o administrativo;
* la organización responsable;
* el Centro cuando corresponda;
* las condiciones adicionales permitidas;
* la Plantilla de Acta utilizada, cuando exista;
* la Configuracion aplicable cuando intervengan valores cuya variación esté permitida;
* y demás circunstancias aplicables.

Las condiciones concretas del Acta podrán ser más específicas o exigentes que las condiciones generales cuando dicha adaptación esté permitida.

No podrán reducir los requisitos mínimos obligatorios.

Una vez consolidadas las condiciones de un Acta, los cambios posteriores realizados sobre:

* Título;
* Normativa;
* Configuracion;
* Plantilla de Acta;
* Empresa;
* Centro;
* u otros elementos de referencia

no deberán modificar automáticamente el contexto histórico del Acta.

Deberá poder determinarse qué condiciones eran aplicables a un Acta y a sus participantes en el momento correspondiente.

**Reglas relacionadas:** RN-ACT-002, RN-ACT-003, RN-ACT-007, RN-NOR-004, RN-NOR-006, RN-NOR-007, RN-AUD-001.

---

### Fundamento entre reconocimiento y cumplimiento

Corrección concreta del vínculo de fundamento en §6.2.2, fila §13.6 y frontera D14: **0..1 en ambos extremos**. Permite cumplimiento acreditado directamente sin inventar reconocimiento y conserva el máximo de un cumplimiento por decisión para su condición concreta. RN-ALU-008/010, PRC-013 1.2 y CU-015 1.0 ya distinguen los supuestos; no se cambia la obligación de decisión expresa al atribuir a un antecedente efectos posteriores.

## 7. Actas y organización

La organización de un Acta deberá permitir identificar la Empresa responsable y los Centros que participan en su preparación, gestión, impartición o demás funciones aplicables.

La relación organizativa de un Acta no deberá confundirse con:

* propiedad jurídica de los Centros;
* ubicación física de todas las actividades;
* asignación de recursos concretos;
* ni utilización de un LugarPractica o LugarExamen.

Una misma Acta podrá relacionarse con diferentes Centros cuando estos desempeñen funciones distintas dentro del curso.

La función desempeñada por cada Centro deberá poder diferenciarse cuando resulte relevante.

### 7.1. Empresa responsable del Acta

Toda Acta deberá disponer de una Empresa responsable dentro del contexto organizativo del sistema.

Una Empresa podrá ser responsable de múltiples Actas.

Conceptualmente:

`Empresa 1 — 0..* Acta`

Cada Acta deberá corresponder a exactamente una Empresa responsable.

Conceptualmente:

`Empresa 1 — 0..* Acta`

`Acta → 1 Empresa`

La relación representa la organización responsable de gestionar el Acta.

No deberá interpretarse automáticamente como:

* propietaria de todos los Centros utilizados;
* propietaria de los Buques empleados;
* empleadora de todos los Instructores participantes;
* ni titular jurídica de los lugares o recursos utilizados.

Las relaciones específicas con dichos elementos deberán mantenerse independientemente.

**Reglas relacionadas:** RN-ACT-004, RN-ORG-001, RN-ORG-002.

### 7.2. Empresa y Centro

Un Centro podrá estar asociado a una Empresa dentro del contexto organizativo del dominio.

Una Empresa podrá disponer de múltiples Centros asociados.

La existencia de un Centro no requerirá necesariamente su asociación con una Empresa del dominio.

Por tanto, podrán existir Centros externos, colaboradores u otros Centros utilizados por el sistema sin que estos deban quedar adscritos obligatoriamente a una Empresa.

Conceptualmente:

`Empresa 1 — 0..* Centro`

Desde Centro:

`Centro → 0..1 Empresa`

cuando exista una Empresa de referencia o adscripción.

La asociación no deberá interpretarse automáticamente como propiedad jurídica del Centro por parte de la Empresa.

La naturaleza de la relación podrá clasificarse mediante `Tipo` cuando exista una necesidad funcional real de diferenciarla.

Los valores concretos de dicha clasificación no se fijan en `DOM-003`.

Cuando sea necesario distinguir dicha naturaleza podrá utilizarse una clasificación mediante Tipo.

Un Centro sin Empresa asociada podrá participar igualmente en Actas, prácticas u otros contextos cuando las reglas aplicables lo permitan.

La clasificación de la relación Empresa–Centro no deberá confundirse con la función concreta que el mismo Centro desempeñe posteriormente dentro de un Acta.

### 7.3. Acta y Centro

un Acta podrá relacionarse con uno o varios Centros cuando estos participen en su organización, impartición, administración, apoyo u otras funciones aplicables.

Un Centro podrá participar en múltiples Actas.

Conceptualmente existe una relación:

`Acta 0..* — 0..* Centro`

La relación deberá poder expresar la función concreta desempeñada por el Centro dentro del Acta.

Por tanto, no deberá representarse únicamente como una asociación N:M sin significado propio cuando sea necesario conservar información sobre dicha participación.

La existencia de múltiples Centros dentro de un Acta no implicará que todos desempeñen la misma función.

### 7.4. ActaCentro como clase asociativa

`ActaCentro` constituye la relación contextual con información propia mediante la que se representa la participación de un Centro en un Acta.

Conceptualmente:

`Acta 1 — 0..* ActaCentro`

`Centro 1 — 0..* ActaCentro`

Cada ActaCentro deberá relacionar exactamente un Acta con exactamente un Centro.

Entre dicha información podrá encontrarse:

* función desempeñada por el Centro;
* Fechas funcionales mediante Fecha y Tipo cuando resulte necesario conservar temporalidad o histórico de la participación;
* condiciones particulares;
* observaciones;
* planificación;
* u otros datos propios de la relación.

La existencia de ActaCentro permite que un mismo Centro participe en distintas Actas con funciones diferentes y que una misma Acta utilice varios Centros para finalidades distintas.

### 7.5. Clasificación de la función del Centro en el Acta

La participación de un Centro dentro de un Acta podrá clasificarse mediante Tipo cuando sea necesario determinar la función que desempeña.

La clasificación podrá expresar, entre otras posibilidades:

* Centro organizador;
* Centro de impartición;
* Centro administrativo;
* Centro colaborador;
* Centro de referencia;
* Centro de apoyo;
* u otra función admitida.

La lista concreta deberá mantenerse extensible mediante Tipo.

La existencia de diferentes funciones no deberá provocar la creación de una clase asociativa diferente para cada una de ellas.

La diferencia entre las participaciones deberá expresarse mediante la clasificación correspondiente mientras los extremos conceptuales continúen siendo Acta y Centro.

Un mismo Centro podrá desempeñar más de una función dentro de una misma Acta cuando las reglas aplicables lo permitan.

Cuando las funciones deban mantenerse diferenciadas, cada participación funcional podrá representarse mediante su propio ActaCentro clasificado mediante el `Tipo` correspondiente.

Por tanto, la coincidencia de Acta y Centro no implicará por sí sola que dos ActaCentro sean duplicados cuando representen funciones diferentes.

Las restricciones de unicidad deberán considerar el significado completo de la participación, incluida su clasificación mediante `Tipo` cuando corresponda.

### 7.6. Centro principal de un Acta

Toda Acta deberá disponer de exactamente un Centro principal.

El Centro principal representa el Centro de referencia desde el que se organiza el curso y podrá corresponder al lugar habitual de impartición, gestión administrativa, entrega de material u otras funciones principales del Acta.

La existencia de un Centro principal no impedirá que:

* participen otros Centros;
* se utilicen otros LugarPractica;
* se utilice otro LugarExamen;
* determinadas actividades se desarrollen en otra ubicación;
* o determinados recursos se encuentren asociados a otros Centros.

La condición de Centro principal deberá representarse exclusivamente mediante ActaCentro y la clasificación correspondiente mediante Tipo.

No deberá mantenerse una referencia adicional independiente desde Acta.

Conceptualmente:

`Acta → ActaCentro → Centro`

donde ActaCentro se encuentre clasificado mediante el Tipo correspondiente a Centro principal.

Toda Acta deberá disponer de exactamente un `ActaCentro` cuya clasificación corresponda a Centro principal.

La obligatoriedad del Centro principal constituye una restricción sobre el conjunto de participaciones `ActaCentro` de cada Acta. No modifica las multiplicidades generales `Acta 1 — 0..* ActaCentro` y `Centro 1 — 0..* ActaCentro`, porque un Acta puede mantener además otros Centros con otras funciones y un Centro puede participar en múltiples Actas.

No podrá existir más de un ActaCentro con la función Centro principal para una misma Acta.

### 7.7. Centro principal previsto en una Plantilla de Acta

Una Plantilla de Acta podrá proponer un Centro principal para las Actas que se creen a partir de ella.

El Centro definido en la plantilla tendrá carácter de valor previsto o inicial.

No deberá interpretarse como Centro principal efectivo de ningun Acta hasta que dicha Acta sea creada y la relación ActaCentro correspondiente quede materializada.

Al crear un Acta a partir de la plantilla, el Centro principal previsto podrá:

* aceptarse;
* sustituirse;
* eliminarse cuando sea opcional;
* o adaptarse conforme a las condiciones permitidas.

Las modificaciones posteriores realizadas sobre el Centro principal previsto en la plantilla no deberán alterar las Actas ya creadas.

La relación mantenida en la Plantilla de Acta representa únicamente una previsión.

Cuando al crear un Acta se acepte el Centro principal previsto, deberá materializarse ActaCentro con la clasificación mediante `Tipo` correspondiente a Centro principal.

La relación de la plantilla no deberá sustituir ni mantenerse como fuente del Centro principal efectivo del Acta una vez creada esta.

### 7.8. Centro y lugar físico

Centro, LugarPractica, LugarExamen y BuqueBase representan responsabilidades conceptualmente diferentes.

Centro tiene significado principalmente organizativo.

LugarPractica representa el lugar utilizado para desarrollar una práctica.

LugarExamen representa el lugar utilizado para realizar un examen.

Un mismo espacio físico podrá coincidir con más de uno de estos conceptos cuando desempeñe varias funciones.

La coincidencia física no deberá provocar la fusión automática de dichos conceptos.

Del mismo modo:

* ser Centro no implicará ser LugarPractica;
* ser Centro no implicará ser LugarExamen;
* ser LugarPractica no implicará pertenecer necesariamente a un Centro;
* la coincidencia física con una BuqueBase no convierte dicha relación en Centro;
* y la utilización de una ubicación como BuqueBase no implica que deba modelarse como LugarPractica o LugarExamen.
* y ser LugarExamen no implicará que el lugar constituya un Centro.

Las relaciones entre dichos conceptos deberán establecerse únicamente cuando exista una necesidad funcional concreta.

### 7.9. Centro como referencia organizativa de un Buque

La relación deberá interpretarse entre el Centro y el Buque concreto.

No deberá depender de que ambos participen simultáneamente en una misma Acta.

La cardinalidad y responsabilidad conceptual de esta relación se establecen en el apartado dedicado a Buque y sus relaciones organizativas.

### 7.10. Empresa y Configuracion

Toda Empresa deberá disponer de exactamente una Configuracion asignada.

Conceptualmente:

`Empresa → 1 Configuracion`

`Configuracion → 0..* Empresa`

La relación directa Empresa–Configuracion representa exclusivamente la Configuracion asignada.

La Configuracion general `1` utilizada como fallback no constituye una segunda relación conceptual con Empresa.

La Configuracion asignada a una Empresa podrá ser:

* la Configuracion general identificada mediante el código `1`;
* o una Configuracion específica.

Una misma Configuracion, incluida una Configuracion específica, podrá estar asignada a múltiples Empresas.

La Configuracion general de código `1` constituye la referencia general del sistema.

Cuando una Empresa tenga asignada directamente la Configuracion general `1`, los valores aplicables se obtendrán de dicha Configuracion.

Cuando una Empresa tenga asignada una Configuracion específica:

* los valores expresamente definidos en ella deberán utilizarse;
* los valores que no estén definidos deberán resolverse consultando la Configuracion general `1`.

Por tanto, una Empresa no deberá considerarse asociada simultáneamente a una Configuracion general y a una Configuracion específica.

La consulta de la Configuracion `1` para resolver valores ausentes constituye una regla de resolución y no una segunda asociación Empresa–Configuracion.

Una Configuracion específica podrá contener únicamente los valores que necesite particularizar y no deberá duplicar obligatoriamente todos los valores generales.

Los cambios de Configuracion no deberán reinterpretar automáticamente hechos históricos ya consolidados.

**Reglas relacionadas:** RN-ORG-003, RN-ORG-004, RN-CFG-001, RN-CFG-002.

### 7.11. Configuracion efectiva de una Empresa

La configuración efectiva representa el conjunto de valores resultante de resolver la Configuracion asignada a una Empresa.

No constituye necesariamente una Configuracion adicional ni una entidad persistente independiente.

Cuando la Empresa tenga asignada la Configuracion general `1`:

`configuración efectiva = valores de Configuracion 1`

Cuando la Empresa tenga asignada una Configuracion específica:

* cada valor definido expresamente en dicha Configuracion deberá utilizarse;
* cada valor no definido deberá obtenerse de la Configuracion general `1`.

Conceptualmente, para cada valor configurable:

`valor definido en Configuracion asignada → utilizar dicho valor`

`valor no definido y Configuracion asignada ≠ 1 → consultar Configuracion 1`

Una misma Configuracion específica podrá compartirse entre múltiples Empresas.

Por ejemplo, una Configuracion específica podrá determinar un Instructor principal diferente del general y no definir ningún otro valor.

Las Empresas que la utilicen obtendrán:

* dicho Instructor principal desde su Configuracion asignada;
* y los restantes valores, cuando sean necesarios y no estén definidos, desde la Configuracion general `1`.

La modificación de una Configuracion específica podrá afectar a las Empresas que la tengan asignada para los valores que defina.

La modificación de la Configuracion general `1` podrá afectar a los valores utilizados como fallback por las Configuraciones específicas que no los particularicen.

Los cambios de Configuracion no deberán modificar automáticamente condiciones históricas ya materializadas en Actas u otros hechos funcionales.

La configuración efectiva constituye un resultado conceptual de resolución y no deberá confundirse con la Configuracion asignada.

### 7.12. Valores procedentes de Configuracion relacionados con conceptos del dominio

Una Configuracion podrá contener valores que hagan referencia a conceptos existentes del dominio cuando dichos valores representen opciones organizativas reutilizables.

Entre ellos podrán encontrarse, por ejemplo:

* Instructor principal;
* Centro principal previsto;
* valores económicos;
* parámetros de planificación;
* opciones de notificación;
* valores administrativos;
* u otros elementos configurables.

La existencia de una referencia dentro de Configuracion no implicará que el elemento referenciado participe automáticamente en un Acta concreta.

Por ejemplo: 
* un Instructor definido como valor de referencia para la función de Instructor principal podrá utilizarse como propuesta al crear una Plantilla de Acta o Acta, pero su participación efectiva deberá representarse mediante ActaInstructor;
* recursos habituales, incluidos Buque, Vehiculo o Remolque cuando resulte apropiado.

Configuracion deberá proporcionar valores predeterminados o particularizados, no sustituir las relaciones funcionales efectivas del dominio.

Los valores obtenidos mediante Configuracion deberán considerarse valores predeterminados, propuestas o resultados de resolución mientras no se materialicen en el concepto o relación funcional correspondiente.

La Configuracion no deberá utilizarse para sustituir relaciones históricas ni hechos efectivamente ocurridos.

---

## 8. Prácticas, evaluación y exámenes

El dominio deberá permitir representar las actividades prácticas, formativas y de evaluación necesarias para determinar el cumplimiento de las condiciones exigidas para la obtención de un Título.

Dentro del modelo, Practica constituye el concepto común utilizado para gestionar tanto prácticas en sentido estricto como determinados cursos o actividades formativas que funcionalmente se traten mediante el mismo mecanismo.

Deberán mantenerse conceptualmente diferenciados:

* la definición de una Practica;
* la exigencia de una Practica para un Título;
* las condiciones establecidas para dicha práctica en un Acta;
* su planificación;
* su realización;
* la participación de Instructores y otros recursos;
* el cumplimiento individual por parte de un AlumnoActa;
* su posible reconocimiento a partir de antecedentes;
* y las actividades de evaluación o examen cuando correspondan.

La existencia de una exigencia general no implicará por sí sola su realización dentro de un Acta concreta.

Del mismo modo, la realización de una actividad no implicará automáticamente su reconocimiento como cumplimiento de cualquier requisito posterior.

### 8.1. Definición de Practica

Practica representa una actividad práctica, formativa o equivalente gestionada dentro del mecanismo común de prácticas del dominio.

Una Practica deberá poder identificarse independientemente de:

* un Título concreto;
* un Acta concreta;
* un Alumno concreto;
* el lugar en que se realice;
* el Instructor que participe;
* y las Fechas funcionales correspondientes a su realización.

Una misma Practica podrá utilizarse en diferentes contextos cuando sus características permitan satisfacer las condiciones correspondientes.

Las distintas clases o modalidades de práctica deberán clasificarse mediante Tipo cuando la diferencia pueda expresarse mediante clasificación sin requerir conceptos independientes.

La clasificación deberá permanecer extensible para permitir incorporar nuevas prácticas sin modificar estructuralmente el modelo.

Entre las Practica gestionadas podrán encontrarse actividades de navegación, seguridad, motor, radio, salidas y otras admitidas por el dominio.

La denominación normativa de una actividad como curso, práctica u otra modalidad no determinará por sí sola una estructura conceptual diferente cuando funcionalmente deba gestionarse mediante Practica.

### 8.2. TituloPractica en el ámbito de prácticas

`TituloPractica` representa la exigencia de una Practica dentro de las condiciones de obtención de un Título.

Conceptualmente:

`Título 1 — 0..* TituloPractica`

`Practica 1 — 0..* TituloPractica`

Cada TituloPractica deberá relacionar un único Título con una única Practica.

TituloPractica no representa una realización.

Por tanto, su existencia no implicará que la Practica:

* haya sido programada;
* vaya a realizarse necesariamente dentro de cada Acta;
* deba repetirse cuando el Alumno ya la tenga válidamente satisfecha;
* ni haya sido realizada por un Alumno concreto.

Las condiciones propias de TituloPractica constituyen la referencia general para determinar cómo puede satisfacerse dicha exigencia dentro de los contextos correspondientes.

### 8.3. Acta y condiciones de práctica

un Acta deberá determinar las condiciones concretas aplicables a las Practicas que formen parte de su contexto formativo.

Dichas condiciones deberán respetar los mínimos exigidos por el Título y la Normativa aplicable.

La organización responsable, el Centro u otros elementos autorizados del contexto organizativo podrán establecer condiciones específicas dentro de los límites permitidos.

Por tanto, las condiciones de una Practica dentro de un Acta podrán diferir de las condiciones generales definidas para el Título siempre que:

* no reduzcan mínimos obligatorios;
* no contradigan la Normativa aplicable;
* y permanezcan dentro de los márgenes de adaptación permitidos.

Las condiciones concretas podrán afectar, entre otros aspectos, a:

* duración;
* organización;
* planificación;
* recursos;
* lugar;
* Instructor;
* número de sesiones;
* distribución temporal;
* condiciones adicionales;
* y demás condiciones variables permitidas.

Una vez consolidadas, las condiciones de la Practica dentro del Acta deberán conservarse como parte de su contexto histórico.

Los cambios realizados sobre Título, Configuracion, Plantilla de Acta u otras referencias generales no deberán modificar automáticamente las condiciones ya consolidadas para el ActaPractica.

### 8.4. ActaPractica

`ActaPractica` representa la incorporación contextual de una Practica dentro de un Acta y permite conservar su planificación, condiciones y realización cuando corresponda.

Conceptualmente:

`Acta 1 — 0..* ActaPractica`

`Practica 1 — 0..* ActaPractica`

Cada ActaPractica deberá relacionar una única Acta con una única Practica.

ActaPractica permitirá representar tanto prácticas en sentido estricto como cursos o actividades formativas que se gestionen dentro del mecanismo común de Practica.

ActaPractica podrá conservar, cuando corresponda:

* Fechas funcionales mediante Fecha y Tipo, pudiendo diferenciar momentos previstos, confirmados y efectivos;
* duración;
* Estado;
* LugarPractica;
* recursos previstos;
* recursos asignados;
* recursos utilizados;
* condiciones particulares;
* observaciones;
* y demás información correspondiente a dicha realización.

un ActaPractica podrá programarse aunque no todos los AlumnoActa deban realizarla, por ejemplo cuando determinados alumnos ya tengan satisfecha la práctica mediante un antecedente o reconocimiento.

La modificación de una planificación no deberá modificar retroactivamente la información histórica de un ActaPractica ya realizada.

**Detalle compatible DC-009:** ActaPractica conserva contexto y referencia de condiciones suficientes, distingue previsión/asignación y condiciones reales, duración prevista/material y completitud del hecho, fundamento y límites de conservación/efectos. Las condiciones identifican sujeto, responsable, momento y efecto; una condición pendiente no es impedimento universal. Estados 200005 y modalidades previstas/efectivas 211310 opcionales, sin realización o validez por etiqueta. Las relaciones de localización, tramos y combinación se preservan; recursos y actuaciones preparatorias con responsabilidad propia no se sustituyen por texto inespecífico o una nueva clase universal.

### 8.5. ProgramaPractica y ContenidoPractica

Cuando una Practica necesite conservar una composición interna funcionalmente relevante, dicha definición se representará mediante `ProgramaPractica`.

Conceptualmente:

`Practica 1 — 0..* ProgramaPractica`

Cada ProgramaPractica deberá corresponder a exactamente una Practica. Una Practica podrá carecer de ProgramaPractica cuando no resulte necesario estructurar su contenido interno, y podrá disponer de varios programas a lo largo del tiempo o para contextos diferentes cuando la Normativa o las condiciones aplicables lo justifiquen.

La estructura interna del programa se representará mediante `ContenidoPractica`.

Conceptualmente:

`ProgramaPractica 1 — 0..* ContenidoPractica`

`ContenidoPractica -> 0..1 ContenidoPractica padre`

La jerarquía tendrá profundidad variable. Un nodo podrá representar, según el contexto, un bloque, ámbito, contenido, objetivo, ejercicio, actuación u otra unidad interna que necesite identidad y trazabilidad. Su función podrá clasificarse mediante `Tipo` cuando resulte útil.

No deberá crearse un ContenidoPractica independiente por cada punto descriptivo de una norma o manual cuando no exista necesidad funcional de planificarlo, demostrarlo, evaluarlo, certificarlo o conservar su histórico.

ProgramaPractica y ContenidoPractica describen la composición aplicable de la actividad; no representan por sí mismos su realización efectiva.

**Detalle compatible de composición:** ProgramaPractica conserva finalidad, procedencia, aplicación, versión de fuente y Fechas derivadas suficientes; puede referenciar Normativa sin que el vínculo pruebe aplicabilidad. ContenidoPractica mantiene identidad y padre opcional del mismo programa, sin ciclos; función estructural y naturaleza del contenido se clasifican separadamente cuando corresponde al perfil de DC-008. Oficial requiere respaldo, y una agrupación mixta sólo organiza componentes diferenciados, sin herencia de oficialidad. No se crea un nodo por cada frase descriptiva ni se convierte un componente teórico de una práctica en ContenidoTeorico. Versiones y referencias usadas por realizaciones deben conservarse antes de escrituras; este detalle no implementa ese mecanismo.

**Reglas relacionadas:** RN-PRA-005, RN-PRA-009, RN-PRA-010, RN-NOR-001, RN-NOR-002, RN-AUD-001.

### 8.6. ActaPractica y contenido efectivamente desarrollado

Una ActaPractica podrá desarrollar cero o varios ContenidoPractica y un mismo ContenidoPractica podrá desarrollarse en cero o varias ActaPractica.

Conceptualmente:

`ActaPractica 0..* — 0..* ContenidoPractica`

La relación detallada será opcional cuando el contexto no necesite demostrar qué contenido concreto fue realizado. Cuando la combinación ActaPractica–ContenidoPractica necesite información propia —por ejemplo orden, duración, grado de realización, observaciones, incidencias o evidencia— deberá revisarse si la asociación requiere representación conceptual propia.

La clasificación general de Practica mediante Tipo no sustituirá esta composición interna. Del mismo modo, `ContenidoPractica` no deberá identificarse automáticamente con `ContenidoTeorico`, aunque ambos puedan referirse a ámbitos temáticos semejantes.

Una actividad reglamentaria compuesta podrá incluir componentes teóricos, prácticos, de simulación u otros dentro de su propio ProgramaPractica sin transformarse por ello en formación teórica general del Titulo.

**Reglas relacionadas:** RN-PRA-009, RN-PRA-010, RN-FOR-002.

### 8.7. Tramos o sesiones internas de ActaPractica

La existencia de una distribución interna de una Practica no implicará automáticamente una entidad independiente por cada sesión o tramo.

Cuando una sesión, tramo, singladura, guardia, componente teórico, componente práctico, simulación u otra parte de la realización necesite identidad propia para conservar Fecha, duración, modalidad, LugarPractica, Instructor, recursos, participantes, Estado, incidencias o evidencia diferenciada, deberá representarse mediante un concepto contextual de realización interna.

Se adopta `TramoActaPractica` como clase conceptual UML opcional para representar dicha responsabilidad cuando la parte interna necesite identidad o histórico propios.

Conceptualmente:

`ActaPractica 1 — 0..* TramoActaPractica`

Cada TramoActaPractica pertenecerá exactamente a una ActaPractica. La utilización de TramoActaPractica estará condicionada por la granularidad funcional exigida y no será obligatoria para toda Practica ni para toda ActaPractica.

Respecto de la localización:

`TramoActaPractica -> 0..1 LugarPractica específico`

Un mismo LugarPractica podrá intervenir en `0..*` TramoActaPractica. Si un tramo no dispone de LugarPractica específico, se aplicará primero el LugarPractica específico de su ActaPractica cuando exista y, en su defecto, la referencia de ubicación proporcionada por el Centro aplicable al Acta. De este modo, el caso excepcional multilugar no obliga a convertir la relación ordinaria ActaPractica—LugarPractica en N:M ni a duplicar lugares cuando varios tramos comparten la misma ubicación.

`EventoCalendario` podrá planificar temporalmente un tramo, pero no sustituirá el hecho funcional cuando este necesite identidad propia. La adopción de TramoActaPractica como clase conceptual UML no decide todavía su correspondencia física ni obliga a crear una tabla o registro para divisiones que no necesiten identidad funcional propia.

**Reglas relacionadas:** RN-PRA-010, RN-CAL-001, RN-CAL-005.

### 8.8. RealizacionPracticaCombinada

Cuando dos o más ActaPractica se desarrollen conjuntamente como una única organización material permitida por las condiciones aplicables, deberá poder conservarse dicha unidad organizativa sin fusionar las identidades de las Practica ni de los requisitos que cada una satisface.

Se adopta `RealizacionPracticaCombinada` como concepto contextual para los casos en que la combinación necesite identidad y trazabilidad propias.

Conceptualmente:

`RealizacionPracticaCombinada 1 — 2..* ActaPractica`

`ActaPractica -> 0..1 RealizacionPracticaCombinada`

Cada ActaPractica continuará conservando su Practica, condiciones, cumplimiento individual y efectos propios. La RealizacionPracticaCombinada podrá conservar únicamente la información común de la ejecución conjunta que no deba duplicarse artificialmente en cada ActaPractica, como Fechas comunes, planificación coordinada, recursos compartidos, observaciones o incidencias comunes cuando resulte necesario.

La existencia de una realización combinada no generará ActaPractica ficticias ni permitirá considerar satisfecho un TituloPractica sin los hechos individuales exigibles.

Si dos actividades coinciden temporalmente pero no constituyen funcionalmente una realización conjunta, no deberá crearse RealizacionPracticaCombinada únicamente por dicha coincidencia.

**Detalle compatible DC-017:** perfil de la unidad conjunta con identidad, referencia/denominación, contexto y fundamento de combinación, condiciones/fuentes recuperables, planificación y ejecución común diferenciadas, incidencias/límites, Fechas y Enlaces transversales y disponibilidad operativa. Se conservan 0..1 junto a RealizacionPracticaCombinada y 2..* junto a ActaPractica; no combinación vacía o de un único miembro, realizaciones ficticias o cumplimiento adicional. No se exige mismo Acta ni se admite combinar cualquier Acta sin comprobar condiciones: el contexto responsable determina la admisibilidad.

Las Fechas comunes de previsión/ejecución no se heredan o copian en realizaciones y participaciones, ni generan horas reconocidas. Las pertenencias y condiciones históricas deben conservarse recuperables antes de operaciones dependientes; la asociación actual o los campos de texto no implementan ese mecanismo por sí solos. Recursos compartidos, calendario y tramos conservan sus bloques responsables: su mención en coordinación no acredita asignación o utilización efectiva. No Estado tipado o duración común escalar nuevos por este perfil.

**Reglas relacionadas:** RN-PRA-003, RN-PRA-004, RN-PRA-005, RN-PRA-011, RN-AUD-001.

### 8.9. ActaPractica, recursos y condiciones de realización

Un ActaPractica podrá requerir o utilizar diferentes recursos y condiciones según la naturaleza de la actividad.

Entre los recursos podrán encontrarse:

* Instructor;
* Buque;
* Vehiculo;
* Remolque;
* Centro;
* LugarPractica;
* instalaciones;
* equipamiento;
* materiales;
* y otros recursos aplicables.

Deberán mantenerse diferenciados:

* recurso previsto;
* recurso asignado;
* y recurso efectivamente utilizado.

La utilización efectiva no deberá deducirse únicamente de la planificación previa.

Cuando un recurso disponga de una relación contextual específica, deberá utilizarse dicha relación.

En particular:

* la participación de Instructor se representará mediante ActaPracticaInstructor;
* la utilización efectiva de Buque deberá quedar relacionada con el ActaPractica mediante la relación contextual que corresponda;
* la utilización de Vehiculo o Remolque como parte de un traslado deberá conservarse mediante el Desplazamiento correspondiente;
* y el LugarPractica efectivo deberá conservarse en el contexto del ActaPractica realizada.

La necesidad de transportar un Buque hasta el lugar de utilización no deberá confundirse con la utilización formativa del propio Buque.

Cuando exista traslado deberán poder mantenerse diferenciados:

* el Buque utilizado en el ActaPractica;
* el Vehiculo utilizado para el transporte;
* el Remolque utilizado;
* el Desplazamiento realizado;
* y las consecuencias económicas correspondientes.

#### 8.9.1. Condiciones necesarias para la realización

Además de los recursos utilizados, una ActaPractica podrá encontrarse sujeta a condiciones necesarias para su preparación, inicio, desarrollo, validación o efectos posteriores.

Las condiciones podrán afectar, según corresponda, a:

* AlumnoActa;
* Instructor;
* capacitación, habilitación o autorización;
* LugarPractica;
* Buque;
* Vehiculo;
* Remolque;
* instalaciones;
* equipamiento;
* materiales;
* disponibilidad;
* seguros;
* documentación;
* autorizaciones;
* comunicaciones con organismos;
* obligaciones económicas;
* planificación;
* Desplazamiento;
* Empresa;
* Centro;
* Normativa;
* y demás condiciones aplicables.

No toda condición necesaria para una ActaPractica constituye un Requisito académico del AlumnoActa.

Cada condición deberá validarse mediante el mecanismo funcional responsable de su ámbito.

Por tanto:

* las condiciones académicas del AlumnoActa podrán utilizar Requisito y CumplimientoRequisito cuando corresponda;
* las condiciones del Instructor deberán resolverse mediante su capacitación, habilitación, autorización o relación contextual correspondiente;
* las condiciones del LugarPractica deberán comprobarse sobre el propio lugar y respecto de la actividad concreta;
* las condiciones de Buques, Vehiculos, Remolques y otros recursos deberán resolverse mediante sus mecanismos de aptitud, disponibilidad, mantenimiento, documentación, seguro o compatibilidad;
* y las obligaciones de Empresa, Centro u organización responsable deberán conservarse como responsabilidad propia y no imputarse artificialmente al AlumnoActa.

#### 8.9.2. Carácter impeditivo de una condición

La existencia de una condición pendiente no implicará automáticamente que la ActaPractica no pueda realizarse.

Deberá determinarse, conforme a su naturaleza y a las reglas aplicables:

* en qué momento debe encontrarse satisfecha;
* si admite cumplimiento o regularización posterior;
* qué sujeto es responsable;
* y qué efecto produce su incumplimiento.

Una condición podrá, según corresponda:

* permitir que la realización continúe manteniéndose pendiente;
* condicionar únicamente una validación posterior;
* impedir una certificación o comunicación posterior;
* impedir la obtención de un efecto académico;
* o impedir el inicio o continuación de la propia realización cuando su satisfacción previa sea obligatoria.

Un Requisito pendiente del AlumnoActa no deberá considerarse impeditivo de la realización únicamente por encontrarse pendiente.

Cuando la Normativa, una administración competente, una condición de seguridad u otra regla aplicable exijan expresamente su satisfacción antes de realizar la práctica, dicha condición sí deberá respetarse como previa.

#### 8.9.3. Actuaciones preparatorias

La satisfacción de determinadas condiciones de realización podrá requerir actuaciones preparatorias anteriores al momento en que dichas condiciones resulten exigibles.

Entre ellas podrán encontrarse:

* redacción o cumplimentación de documentación;
* elaboración de documentación necesaria para la práctica;
* preparación de formularios o documentación oficial;
* presentación de solicitudes, declaraciones o comunicaciones;
* obtención de autorizaciones;
* contratación, renovación o comprobación de seguros;
* generación o satisfacción de ObligacionEconomica;
* realización de Pago;
* comprobación de habilitaciones o capacitaciones;
* reserva, asignación o comprobación de disponibilidad de LugarPractica;
* asignación y preparación de Buque u otros recursos;
* preparación de materiales o equipamiento;
* organización de Desplazamiento;
* y otras actuaciones exigidas por el contexto.

Deberán mantenerse diferenciados:

`actuación preparatoria`

`condición que se pretende satisfacer`

`responsable de garantizarla`

`persona u organización que ejecuta materialmente la actuación`

`resultado o evidencia producida`

`momento de exigibilidad`

`efecto de su incumplimiento`

La redacción de un Documento no deberá confundirse con el propio Documento.

La presentación de una solicitud no implicará que exista autorización.

La existencia de un Pago no implicará por sí sola que exista una cobertura de seguro válida cuando esta dependa además de otras condiciones.

Del mismo modo, la existencia de una póliza o Documento no implicará automáticamente que resulte válido, vigente o aplicable a la ActaPractica concreta.

Las actuaciones preparatorias podrán corresponder, según el contexto, a Alumno, Instructor, otra Persona, Empresa, Centro, organización responsable, proveedor, administración u organismo competente.

La responsabilidad de garantizar una condición podrá no coincidir con la Persona que materialmente realiza la actuación necesaria para satisfacerla.

En esta fase conceptual no se adopta todavía una clase UML universal `ActuacionPreparatoria`.

Su representación estructural se decidirá posteriormente únicamente si el contraste de requisitos, procesos y normativa confirma que dichas actuaciones necesitan identidad propia, histórico, Estado, responsable, Fechas o relaciones reutilizables suficientes para justificarla.

### 8.10. AlumnoActaPractica

`AlumnoActaPractica` representa la participación individual de un AlumnoActa en un ActaPractica concreta.

Conceptualmente:

`AlumnoActa 1 — 0..* AlumnoActaPractica`

`ActaPractica 1 — 0..* AlumnoActaPractica`

Cada AlumnoActaPractica deberá relacionar un único AlumnoActa con una única ActaPractica.

La existencia de un ActaPractica colectiva no implicará que todos los AlumnoActa hayan participado ni obtenido el mismo Resultado.

AlumnoActaPractica podrá conservar, cuando corresponda:

* asistencia;
* participación;
* Resultado;
* Estado;
* duración reconocida;
* incidencias;
* observaciones;
* validación;
* y demás información individual.

Las condiciones y circunstancias individuales del AlumnoActa deberán interpretarse de forma dinámica durante toda la vida del Acta. No deberán considerarse definitivamente fijadas en el momento de incorporación del Alumno.

Cuando un Alumno no pueda o decida no realizar una práctica con el grupo inicialmente previsto, la ausencia de participación efectiva no deberá convertirse artificialmente en AlumnoActaPractica realizada. Cuando resulte necesario conservar la previsión, la ausencia, una incidencia, su causa o una decisión asociada deberá utilizarse el mecanismo funcional correspondiente sin falsear el hecho de realización.

El Alumno podrá efectuar posteriormente la Practica en otra fecha, grupo, lugar o condiciones cuando continúe siendo aplicable y resulte permitido. En ese caso deberá relacionarse con el ActaPractica concreta que represente la realización efectiva en la que finalmente participa.

Una modificación posterior de las circunstancias del AlumnoActa no deberá borrar ni reinterpretar automáticamente participaciones, ausencias, incidencias o realizaciones históricas anteriores. El hecho ocurrido, su validez funcional, su Estado actual y los efectos académicos que produzca deberán poder mantenerse diferenciados cuando representen información distinta.

La información común de fecha, lugar, Instructor o recursos no deberá duplicarse innecesariamente en cada AlumnoActaPractica cuando pertenezca a ActaPractica.

**Detalle compatible DC-009:** el perfil individual actual conserva participación efectiva sustentada, con contexto, referencia de condiciones y fundamento suficientes; no crea un registro ficticio por previsión, ausencia, No presentado, Exento o antecedente reconocido. Estado individual opcional 200007, Resultado opcional 2000110001–0003 y validada Boolean opcional con fundamento mantienen dimensiones distintas. Puntuación requiere escala/criterio y horas reconocidas fundamento propio; tiempo colectivo, material individual, acreditable y docente no se copian entre sí. Condiciones individuales se reevalúan para cada momento relevante y se conserva qué se utilizó, sin congelarlas para el futuro o reescribir el pasado. Ausencias/previsiones y reconocimiento mantienen necesidad funcional y mecanismo responsable fuera de la participación efectiva. No validadores o claves físicas ejecutados por este detalle.

### 8.11. ActaPracticaInstructor

`ActaPracticaInstructor` representa la participación de un Instructor en un ActaPractica concreta.

Conceptualmente:

`ActaPractica 1 — 0..* ActaPracticaInstructor`

`Instructor 1 — 0..* ActaPracticaInstructor`

La relación podrá conservar:

* clasificación de la función mediante `Tipo`;
* responsabilidad;
* duración;
* participación efectiva;
* observaciones;
* y demás circunstancias propias de la intervención.

La participación mediante ActaPracticaInstructor será independiente de ActaInstructor y AlumnoActaInstructor.

Un Instructor podrá participar únicamente en una determinada ActaPractica sin necesidad de desempeñar una función general en toda el Acta.

Cuando dicha participación genere una consecuencia económica, ActaPracticaInstructor podrá actuar como causante dentro del modelo económico.

Cuando exista un ApunteContable derivado de dicha participación, deberá poder relacionarse con ActaPracticaInstructor mediante ApunteCausante.

**Detalle compatible DC-009:** intervención docente concreta con responsabilidad, condiciones/capacitación aplicables, fundamento, límites y tiempo propio; función 211401 opcional, distinta de seguridad y participación general. Actuación efectiva no se deduce de la asignación o de una etiqueta. Las horas-persona simultáneas/combinadas no multiplican tiempo recibido o retribución. Fechas/Enlaces usan mecanismos transversales. No se copia es_responsable o una clave de ActaInstructor como si pertenecieran a esta intervención.

### 8.12. Relación entre TituloPractica, ActaPractica y AlumnoActaPractica

Deberán mantenerse diferenciados:

* TituloPractica, que expresa la exigencia general para obtener un Título;
* ActaPractica, que representa la práctica o curso dentro de un Acta;
* AlumnoActaPractica, que representa la realización individual;
* y el reconocimiento de antecedentes previamente válidos.

Un AlumnoActa podrá satisfacer una TituloPractica mediante:

* un registro AlumnoActaPractica realizado dentro de su Acta;
* un registro AlumnoActaPractica histórico que continúe siendo válido;
* un antecedente reconocido;
* Documento o acreditación externa válida;
* u otro antecedente admitido.

La satisfacción de una TituloPractica deberá conservar el antecedente concreto que la justifica cuando dicho antecedente exista dentro del sistema.

La utilización de una Practica ya realizada para satisfacer una exigencia posterior no deberá duplicar artificialmente la realización histórica original.

### 8.13. Reconocimiento de prácticas

Una TituloPractica podrá considerarse satisfecha para un AlumnoActa mediante el reconocimiento de una realización o antecedente válido previamente obtenido.

El reconocimiento deberá representar una decisión contextual y trazable.

Deberán poder diferenciarse:

* la TituloPractica que debe satisfacerse;
* el antecedente utilizado;
* el AlumnoActa en cuyo contexto se aplica el reconocimiento;
* la decisión de reconocimiento;
* Resultado cuando forme parte de la evidencia utilizada;
* Documento cuando exista evidencia externa;
* evidencia interna cuando el antecedente ya exista en el Sistema;
* Fechas funcionales mediante Fecha y Tipo;
* Usuario actor cuando la decisión sea realizada mediante una cuenta;
* y demás información necesaria para su trazabilidad.

La necesidad de representar el reconocimiento mediante un concepto con identidad propia deberá determinarse en función de la información, trazabilidad y relaciones que necesite conservar.

La existencia de una decisión de reconocimiento no implica por sí sola que deba crearse una clase diferente para cada clase de antecedente reconocido.

### 8.14. Evaluación

La evaluación representa el proceso o contexto mediante el que se determina el Resultado correspondiente a un AlumnoActa respecto de una actividad o condición evaluable.

No toda Practica deberá requerir necesariamente el mismo mecanismo de evaluación.

La evaluación podrá producirse:

* durante una práctica;
* al finalizar una actividad;
* mediante una prueba específica;
* mediante seguimiento continuado;
* mediante examen;
* o mediante otro procedimiento admitido.

Deberá diferenciarse la evaluación de la mera asistencia.

La participación de un AlumnoActa en una actividad no implicará automáticamente un Resultado favorable cuando exista una condición de evaluación.

La evaluación deberá permitir conservar el Resultado y la trazabilidad necesaria para justificar el cumplimiento académico correspondiente.

### 8.15. Examen

Examen representa una forma específica de evaluación cuando las condiciones de obtención del Título exijan una prueba de examen.

No todos los Títulos deberán requerir Examen.

La existencia, estructura y condiciones del Examen dependerán del Título, la Normativa y demás condiciones aplicables.

La estructura podrá organizarse, según corresponda:

* mediante TituloExamenModulo y TituloExamenMateria;
* directamente mediante TituloExamenMateria sin módulos;
* únicamente mediante un Resultado general;
* o mediante otra estructura que resulte necesaria conforme a las condiciones aplicables.

Deberán mantenerse diferenciados:

* la estructura general del Examen correspondiente al Título;
* la TituloConvocatoriaExamen en la que puede realizarse;
* la participación administrativa y contextual mediante AlumnoActaConvocatoria;
* y los Resultados académicos obtenidos por el AlumnoActa en el contexto correspondiente.

No será obligatorio utilizar todos los niveles de detalle simultáneamente.

### 8.16. Estructura evaluable del Examen

La estructura de un Examen podrá dividirse en módulos y materias cuando así lo establezcan las condiciones aplicables al Título.

Dicha estructura deberá representar la forma en que la normativa o la administración competente organiza y evalúa el examen, y no únicamente una división interna utilizada por el sistema.

Deberán distinguirse conceptualmente:

* el Examen exigido para un Título;
* TituloExamenModulo cuando exista estructura modular;
* TituloExamenMateria;
* la posible pertenencia de una TituloExamenMateria a un TituloExamenModulo;
* los criterios de evaluación aplicables;
* y los Resultados obtenidos por cada AlumnoActa.

Una TituloExamenMateria podrá:

* pertenecer a un TituloExamenModulo;
* o existir directamente dentro de la estructura de examen del Título cuando esta no esté organizada mediante módulos.

No todos los Títulos deberán disponer necesariamente de la misma estructura de módulos y materias.

La estructura deberá poder evolucionar cuando cambien las condiciones normativas sin modificar los resultados históricos obtenidos conforme a estructuras anteriores.

### 8.17. TituloExamenModulo

`TituloExamenModulo` representa un módulo evaluable definido dentro de la estructura de examen correspondiente a un Título.

Su existencia permite representar módulos cuya superación pueda tener significado independiente dentro del sistema de evaluación.

Un Título podrá disponer de cero o varios módulos de examen según las condiciones aplicables.

Conceptualmente:

`Título 1 — 0..* TituloExamenModulo`

Cada TituloExamenModulo deberá corresponder al contexto de examen de un único Título.

El módulo podrá conservar información propia necesaria para determinar sus condiciones de evaluación, como:

* identificación;
* denominación;
* orden;
* duración;
* criterios de superación;
* condiciones temporales aplicables, representadas mediante Fecha y Tipo cuando corresponda;
* condiciones de conservación del aprobado;
* y demás reglas aplicables.

La superación de un módulo podrá conservarse independientemente del resultado global del examen cuando así lo permitan las condiciones aplicables.

### 8.18. TituloExamenMateria

`TituloExamenMateria` representa una materia evaluable incluida en la estructura de examen correspondiente a un Título.

Un Título podrá disponer de cero o varias materias de examen según las condiciones aplicables.

Cada TituloExamenMateria deberá corresponder al contexto de examen de un único Título.

Conceptualmente:

`Título 1 — 0..* TituloExamenMateria`

Cuando la estructura de evaluación correspondiente esté organizada mediante módulos, una TituloExamenMateria podrá estar relacionada con el TituloExamenModulo al que pertenezca.

Desde TituloExamenMateria:

`TituloExamenMateria → 0..1 TituloExamenModulo`

Desde TituloExamenModulo:

`TituloExamenModulo → 0..* TituloExamenMateria`

Cuando un TituloExamenModulo se defina funcionalmente mediante materias, deberá disponer de al menos una TituloExamenMateria.

La cardinalidad conceptual general no deberá impedir la existencia de módulos cuya evaluación se gestione sin desglose por materias cuando el dominio lo permita.

La ausencia de TituloExamenModulo no deberá impedir la existencia de materias evaluables cuando el sistema de examen aplicable al Título esté organizado directamente por materias.

TituloExamenMateria podrá conservar información propia necesaria para determinar sus condiciones de evaluación, como:

* identificación;
* denominación;
* orden;
* número de preguntas;
* número máximo de errores;
* número mínimo de respuestas correctas;
* u otros criterios aplicables.

Los criterios correspondientes deberán poder variar según Título, Normativa y condiciones temporales aplicables.

La modificación posterior de dichos criterios no deberá reinterpretar los resultados históricos de exámenes ya realizados.

**Detalle de representación compatible:** DC-013 define los perfiles de módulo y materia conservando las cardinalidades y pertenencia directa al Titulo. Distingue definido_por_materias (desglose estructural) de tiene_materias_independientes (significado evaluativo); no se infiere uno del otro. Un módulo definido por materias precisa al menos una del mismo Titulo/contexto para usar esa definición; la cardinalidad general sigue 0..*. Los parámetros de preguntas, errores, aciertos, puntuación/escala y duración son opcionales según criterio y fuente. Su ausencia no es cero, y un umbral cero puede ser explícito. No se deduce una regla de aprobado de un parámetro aislado ni se ejecuta texto libre como fórmula. Booleanos contextuales desconocidos no equivalen a false. Fuentes, contexto, Fechas de aplicación y conservación histórica deben ser suficientes antes de usar criterios. Estas son decisiones de representación para el detalle actual, no una tabla prescrita por la autoridad o una calificación implementada. La ampliación material sigue En elaboración.

### 8.19. Estado y Resultado general del Examen de AlumnoActa

El seguimiento general de un Examen para un AlumnoActa deberá permitir diferenciar el Estado de participación del Resultado académico obtenido.

El Estado podrá expresar situaciones como:

* pendiente;
* previsto;
* inscrito;
* presentado;
* no presentado;
* u otras situaciones admitidas por el dominio.

El Resultado podrá expresar valoraciones académicas como:

* aprobado;
* no aprobado;
* apto;
* no apto;
* u otras valoraciones admitidas.

No deberá utilizarse Estado como sustituto de Resultado ni Resultado como sustituto de Estado cuando ambos representen información diferente.

El sistema deberá poder mantener únicamente el nivel general de Estado y Resultado cuando no resulte necesario conservar detalle por módulos o materias.

La existencia de un Resultado general no obligará a registrar individualmente todos los módulos y materias cuando dicho detalle no sea necesario.

Cuando sea necesario controlar aprobados parciales, materias pendientes o condiciones específicas de evaluación, deberán utilizarse los niveles detallados correspondientes.

Cuando un Estado o Resultado general del Examen corresponda a una participación concreta en una convocatoria, deberá conservarse su relación inequívoca con `AlumnoActaConvocatoria`.

Conceptualmente:

`AlumnoActaConvocatoria 1 — 0..1 Resultado general vigente de Examen`

La participación y el Resultado continúan siendo responsabilidades diferentes: `AlumnoActaConvocatoria` identifica el contexto del hecho evaluativo y el Resultado expresa su valoración académica.

La representación conceptual deberá permitir diferenciar Resultados obtenidos en distintas convocatorias de un mismo AlumnoActa. No deberá sobrescribirse un Resultado histórico por la participación del mismo AlumnoActa en una convocatoria posterior. Las revisiones o rectificaciones que modifiquen el Resultado deberán conservar su evolución mediante `RevisionResultadoExamen` cuando resulte necesario.

**Representación concreta compatible:** el general se representa mediante AlumnoExamenGeneral, clase concreta de Evaluacion con exactamente una AlumnoActaConvocatoria y como máximo un hecho general por participación, sin relación directa redundante con AlumnoActa. Puede conservar una valoración sin parciales y admite seguimiento justificado distinto de Resultado ya acreditado. Fuente, condiciones, puntuación/escala cuando procedan, fundamento, límites e histórico son propios; Tipo clasifica la valoración opcional, Fecha/Enlace conservan sus mecanismos transversales. La revisión mantiene su participación y ámbito general suficientemente identificado, sin nueva relación directa por rutina. La representación se detalla en DC-012 §13 y está construida y Consolidada tras el contraste y la revisión final de §14. El cierre del perfil no declara implementados su persistencia, validadores, concurrencia o recuperación histórica. No cambia la situación académica final, el reconocimiento, la obtención del Titulo o los Resultados de otras convocatorias.

### 8.20. AlumnoExamenModulo

`AlumnoExamenModulo` representa la situación o resultado de un Alumno respecto de un módulo de examen aplicable.

Su finalidad principal será permitir conservar resultados parciales cuando la estructura de evaluación permita superar módulos independientemente.

Conceptualmente:

`AlumnoActa 1 — 0..* AlumnoExamenModulo`

`TituloExamenModulo 1 — 0..* AlumnoExamenModulo`

`AlumnoActaConvocatoria 1 — 0..* AlumnoExamenModulo` cuando el Resultado proceda de Examen oficial.

Cada AlumnoExamenModulo deberá relacionar exactamente un AlumnoActa con exactamente un TituloExamenModulo. Cuando represente un Resultado producido en una convocatoria oficial deberá relacionarse además con exactamente una `AlumnoActaConvocatoria` de origen. El AlumnoActa de dicha participación deberá coincidir con el AlumnoActa del AlumnoExamenModulo.

Dentro de una misma `AlumnoActaConvocatoria` no deberá existir más de un AlumnoExamenModulo para el mismo TituloExamenModulo salvo que una futura necesidad funcional justifique varios hechos evaluativos independientes dentro de la misma participación.

La relación podrá conservar información propia como:

* Estado;
* Resultado;
* Fechas funcionales mediante Fecha y Tipo;
* AlumnoActaConvocatoria de origen;
* condiciones de conservación del aprobado;
* observaciones;
* y demás información necesaria.

La existencia de AlumnoExamenModulo permitirá determinar qué módulos permanecen pendientes sin necesidad de considerar no superado todo el examen cuando la normativa permita conservar aprobados parciales.

Un módulo previamente aprobado podrá mantenerse como antecedente válido mientras permanezca dentro de su periodo o condiciones de validez.

**Detalle compatible DC-014:** AlumnoExamenModulo conserva contexto del hecho, referencia recuperable de condiciones y fuente, fundamento de registro, valoración contextual y puntuación cuando proceda, Fechas funcionales y soporte documental derivados, condiciones/determinación de conservación cuando corresponda, límites e incidencias. La disponibilidad y los timestamps técnicos no expresan validez académica. La valoración podrá faltar en un seguimiento justificado y su ausencia no significa no apto o pendiente. No se crea un Estado académico tipado nuevo sin dimensión funcional cerrada: el contexto conserva la situación conocida y el Estado de participación permanece en AlumnoActaConvocatoria. DC-014 concreta este perfil sin añadir una asociación directa entre Resultados de módulo y materia.

### 8.21. AlumnoExamenMateria

`AlumnoExamenMateria` representa la situación o resultado de un Alumno respecto de una materia concreta del examen cuando sea necesario mantener dicho nivel de detalle.

Conceptualmente:

`AlumnoActa 1 — 0..* AlumnoExamenMateria`

`TituloExamenMateria 1 — 0..* AlumnoExamenMateria`

`AlumnoActaConvocatoria 1 — 0..* AlumnoExamenMateria` cuando el Resultado proceda de Examen oficial.

Cada AlumnoExamenMateria deberá relacionar exactamente un AlumnoActa con exactamente una TituloExamenMateria. Cuando represente un Resultado producido en una convocatoria oficial deberá relacionarse además con exactamente una `AlumnoActaConvocatoria` de origen. El AlumnoActa de dicha participación deberá coincidir con el AlumnoActa del AlumnoExamenMateria.

Dentro de una misma `AlumnoActaConvocatoria` no deberá existir más de un AlumnoExamenMateria para la misma TituloExamenMateria salvo que una futura necesidad funcional justifique varios hechos evaluativos independientes dentro de la misma participación.

Podrá conservar información relativa a:

* Resultado;
* respuestas correctas;
* errores;
* Estado;
* Fechas funcionales mediante Fecha y Tipo;
* AlumnoActaConvocatoria de origen;
* observaciones;
* u otros valores necesarios para interpretar la evaluación.

AlumnoExamenMateria no deberá ser obligatorio cuando el seguimiento académico pueda realizarse únicamente mediante el resultado general del Examen o mediante AlumnoExamenModulo.

Su utilización dependerá del nivel de detalle necesario para el seguimiento del Alumno y de las condiciones aplicables al examen.

**Detalle compatible DC-014:** AlumnoExamenMateria conserva contexto del hecho, referencia recuperable de condiciones y fuente, fundamento de registro, valoración contextual y puntuación cuando proceda, Fechas funcionales y soporte documental derivados, condiciones/determinación de conservación cuando corresponda, límites e incidencias. La disponibilidad y los timestamps técnicos no expresan validez académica. La valoración podrá faltar en un seguimiento justificado y su ausencia no significa no apto o pendiente. No se crea un Estado académico tipado nuevo sin dimensión funcional cerrada: el contexto conserva la situación conocida y el Estado de participación permanece en AlumnoActaConvocatoria. DC-014 concreta este perfil sin añadir una asociación directa entre Resultados de módulo y materia.

### 8.22. Coherencia entre niveles de evaluación

Cuando existan simultáneamente resultados generales, resultados por módulos y resultados por materias, estos deberán mantener coherencia entre sí.

Deberán distinguirse tres posibles niveles de seguimiento:

1. resultado general del Examen;
2. resultado por AlumnoExamenModulo;
3. resultado por AlumnoExamenMateria.

El sistema podrá utilizar únicamente el nivel de detalle necesario para cada caso.

La ausencia de detalle por materias no deberá interpretarse como materia pendiente cuando exista información suficiente a un nivel superior.

Del mismo modo, la ausencia de registros de AlumnoExamenModulo no deberá interpretarse automáticamente como módulos no superados cuando el resultado general sea suficiente.

Cuando existan resultados detallados, el resultado general deberá ser compatible con ellos conforme a las reglas de evaluación aplicables.

No deberán mantenerse simultáneamente Estados o Resultados funcionalmente contradictorios entre los diferentes niveles cuando deban guardar coherencia conforme a las reglas de evaluación aplicables.

### 8.23. Pendientes y conservación de aprobados

El sistema deberá poder determinar qué partes de un Examen permanecen pendientes para un Alumno cuando las condiciones aplicables permitan conservar aprobados parciales.

La superación de un módulo o, cuando corresponda, de una materia deberá conservarse durante el periodo o condiciones de validez establecidos por la normativa o administración competente.

Durante dicho periodo, el AlumnoActa no deberá considerarse obligado a repetir las partes que continúen válidamente superadas.

Una vez finalizada su vigencia, la situación deberá reevaluarse conforme a las condiciones aplicables.

La validez podrá depender, entre otros factores, de:

* número de convocatorias;
* Fechas y condiciones temporales aplicables;
* administración competente;
* territorio;
* Título;
* Normativa aplicable;
* y demás condiciones establecidas.

El histórico del resultado deberá conservarse aunque deje de ser válido para satisfacer una convocatoria posterior.

La vigencia de un aprobado parcial se considera una **condición derivada en contexto**, no un atributo booleano permanente del Resultado. Para una convocatoria destino deberá evaluarse, según corresponda, la convocatoria de origen, las convocatorias posteriores computables de la misma Administración competente, el ámbito territorial/administrativo, la estructura evaluable, la Normativa y cualquier límite temporal aplicable.

Cuando la regla se exprese como «N convocatorias siguientes», el cómputo deberá realizarse sobre las `TituloConvocatoriaExamen` que la propia regla considere computables y no sobre una simple diferencia de Fechas. No se crea por esta decisión una entidad adicional de vigencia.

Cuando el Resultado previo produzca efectos en otro contexto, su aplicación deberá conservar la procedencia mediante el mecanismo de reconocimiento, equivalencia o aplicación correspondiente, sin generar un Resultado nuevo ficticio.

### 8.24. TituloConvocatoriaExamen

`TituloConvocatoriaExamen` representa una convocatoria oficial disponible para la realización del examen correspondiente a un Título determinado.

Conceptualmente:

`Título 1 — 0..* TituloConvocatoriaExamen`

Cada TituloConvocatoriaExamen deberá corresponder a un único Título.

Las convocatorias podrán publicarse periódicamente por la administración u organismo competente, normalmente mediante documentación oficial publicada para un periodo o año determinado.

TituloConvocatoriaExamen podrá conservar, entre otros datos:

* año o periodo de referencia;
* identificación oficial de la convocatoria;
* administración u organismo competente;
* Fechas funcionales mediante Fecha y Tipo;
* condiciones y Plazos de matriculación;
* condiciones de inscripción;
* ámbito territorial;
* Documento oficial de referencia;
* Estado;
* observaciones;
* y demás información publicada.

La convocatoria deberá considerarse información propia del contexto de examen del Título y no únicamente una fecha de calendario.

### 8.25. Acta y convocatoria prevista

un Acta podrá organizarse inicialmente teniendo como referencia una convocatoria oficial determinada para su Título.

Conceptualmente:

`Acta → 0..1 TituloConvocatoriaExamen prevista`

`TituloConvocatoriaExamen → 0..* Acta`

La convocatoria prevista representa la convocatoria para la que se organiza inicialmente el Acta.

un Acta podrá:

* no disponer todavía de convocatoria prevista;
* disponer de una convocatoria prevista;
* o terminar teniendo Alumnos que participen en diferentes convocatorias.

La convocatoria prevista por el Acta no obligará a todos sus AlumnoActa a utilizarla.

La modificación de la convocatoria prevista de un Acta no deberá modificar las AlumnoActaConvocatoria históricas ya utilizadas por sus AlumnoActa.

### 8.26. Periodo de matriculación

Cada TituloConvocatoriaExamen podrá disponer de uno o varios periodos o plazos relevantes cuando así lo determine la publicación oficial.

Entre ellos podrá encontrarse el periodo de matriculación.

Deberán poder conservarse:

* Fechas funcionales de apertura, cierre, modificación o ampliación mediante Fecha y Tipo;
* Plazos;
* condiciones;
* y demás información aplicable.

La existencia de un periodo de matriculación no implicará que Sistema realice necesariamente la inscripción oficial ante la administración.

### 8.27. TituloConvocatoriaExamen y LugarExamen

El catálogo de lugares se amplía según las necesidades de las Actas y las participaciones y permite reutilizar identidades. No se exige precargar todos los lugares ni mantener una relación exhaustiva de sedes por convocatoria. La convocatoria y el lugar previstos del Acta son opcionales y modificables por el Gestor sin historial obligatorio de sus previsiones anteriores. Cada participación conserva su convocatoria y lugar propios; cambiar la previsión no los modifica, y otra convocatoria real se registra como otra participación sin borrar la anterior ni sus Resultados. La validez de un lugar para una convocatoria se comprueba con la información oficial o evidencia pertinente; no se deduce de su mera presencia en el catálogo. Lugar físico y Administración convocante no son equivalentes. No se reconoce automáticamente un aprobado parcial por coincidencia de lugar o territorio.

Una convocatoria oficial puede celebrarse en varios lugares y un lugar puede servir a distintas convocatorias. Esa realidad no obliga a mantener todas las combinaciones en el sistema. Una asociación con información propia se estudiará sólo si resulta necesaria para un objetivo funcional concreto.

Acta → 0..1 LugarExamen previsto; LugarExamen → 0..* Actas. AlumnoActaConvocatoria → 0..1 LugarExamen; LugarExamen → 0..* participaciones. Son vínculos independientes. No se crea ActaLugarExamen ni una clase de equipamiento por la existencia de la tabla auxiliar.

### 8.28. AlumnoActaConvocatoria

`AlumnoActaConvocatoria` representa la participación administrativa y académica de un AlumnoActa respecto de una TituloConvocatoriaExamen determinada.

Conceptualmente:

`AlumnoActa 1 — 0..* AlumnoActaConvocatoria`

`TituloConvocatoriaExamen 1 — 0..* AlumnoActaConvocatoria`

Un AlumnoActa podrá:

* utilizar la convocatoria prevista inicialmente para el Acta;
* seleccionar otra convocatoria disponible para el mismo Título;
* no disponer todavía de convocatoria seleccionada;
* o participar en más de una convocatoria a lo largo de su trayectoria cuando resulte necesario.

AlumnoActaConvocatoria podrá conservar:

* intención de presentación;
* situación o referencia de inscripción/matrícula administrativa en la convocatoria;
* situación administrativa relativa a la tasa oficial, conservando ObligacionEconomica y Pago mediante el modelo económico cuando corresponda;
* admisión provisional;
* admisión definitiva;
* no admisión;
* presentación;
* no presentación;
* incidencias;
* Documento;
* observaciones;
* Estado;
* y demás información necesaria.

La relación con la convocatoria no deberá confundirse con el resultado académico del Examen.

AlumnoActaConvocatoria podrá conservar el Estado administrativo y de participación correspondiente, pero el Resultado académico deberá mantenerse mediante los conceptos de evaluación aplicables.

La existencia de una AlumnoActaConvocatoria no implicará por sí sola que el AlumnoActa se haya presentado ni que exista un Resultado.

### 8.29. LugarExamen efectivo del Alumno

Cuando una TituloConvocatoriaExamen disponga de varios LugarExamen, AlumnoActaConvocatoria deberá poder identificar el LugarExamen asignado o efectivamente utilizado por el AlumnoActaConvocatoria.

Conceptualmente:

`AlumnoActaConvocatoria → 0..1 LugarExamen efectivo`

`LugarExamen → 0..* AlumnoActaConvocatoria`

El lugar efectivo deberá pertenecer a los lugares válidos para la convocatoria correspondiente, salvo que una modificación oficial posterior justifique otra situación.

El LugarExamen previsto por el Acta no deberá sustituir el lugar efectivo conservado para el Alumno.

La modificación posterior de una convocatoria o de sus lugares disponibles no deberá modificar retroactivamente el lugar histórico en el que el Alumno realizó el examen.

### 8.30. RevisionResultadoExamen

`RevisionResultadoExamen` representa una actuación trazable sobre un Resultado o dato evaluativo de Examen ya producido cuando la revisión, alegación, corrección administrativa, anulación de pregunta u otra rectificación necesita conservar identidad funcional propia.

Toda RevisionResultadoExamen deberá pertenecer al contexto de exactamente una `AlumnoActaConvocatoria`.

Conceptualmente:

`AlumnoActaConvocatoria 1 — 0..* RevisionResultadoExamen`

La actuación podrá afectar:

* al Resultado general de Examen correspondiente a esa participación;
* a un `AlumnoExamenModulo` perteneciente a esa participación;
* o a un `AlumnoExamenMateria` perteneciente a esa participación.

Cuando la revisión afecte a módulo o materia, deberá mantenerse la relación con el elemento evaluativo concreto y comprobarse que su `AlumnoActaConvocatoria` de origen coincide con la de la RevisionResultadoExamen.

RevisionResultadoExamen podrá conservar, cuando corresponda:

* clasificación de la actuación mediante Tipo;
* Resultado o dato evaluativo previo;
* Resultado o dato evaluativo posterior;
* Fechas funcionales mediante Fecha y Tipo;
* órgano, responsable o procedencia;
* motivo;
* Documento o evidencia justificativa;
* observaciones;
* y demás información necesaria para reconstruir la evolución.

Una RevisionResultadoExamen podrá confirmar el dato anterior sin modificarlo. No deberá interpretarse automáticamente como una nueva participación, un nuevo intento ni un nuevo `AlumnoActaConvocatoria`.

Cuando una misma resolución o Documento afecte a múltiples alumnos o Resultados podrán existir varias RevisionResultadoExamen relacionadas con la misma fuente documental, evitando fusionar los hechos académicos individuales.

No se introduce por ahora `IntentoExamen` como concepto independiente. `AlumnoActaConvocatoria` constituye la identidad funcional ordinaria del intento oficial mientras no se demuestre un escenario real con varios hechos evaluativos independientes dentro de una misma participación.

**Detalle compatible DC-015:** la actuación conserva contexto y dato/ámbito afectado, referencia suficiente a condiciones y fuente, dato previo recuperable y fundamento de registro. Propuesta, dato válido posterior, fundamento de decisión y efectos conocidos permanecen diferenciados; puede existir actuación aún sin conclusión y confirmar sin cambiar. Modifica_dato es determinación opcional sin inicial, nunca sustituto de esas evidencias. Datos previos y posteriores pueden conservar representación suficiente o referencia inequívoca a versiones/instantáneas recuperables; un texto o referencia a la fila mutable actual no implementa esa conservación.

Se mantienen exactamente una participación, como máximo un objetivo parcial de módulo o materia y coincidencia de participación; si ambos faltan debe determinarse el ámbito general real, sin inferirlo de carencia de información. Tipo clasifica opcionalmente naturaleza, no decisión, Estado o permiso. Fechas y Enlaces usan mecanismos transversales derivados; órgano/procedencia, motivo y límites se conservan cuando correspondan. El general ya dispone de representación mediante AlumnoExamenGeneral (DC-012 §§13–14). CU-018/DA-017 cubren el registro de una revisión acreditada y su efecto, sin tramitar alegaciones pendientes o generar decisiones académicas. DC-015 §3.1 delimita esa cobertura. No se impone una estrategia física de versiones u órgano decisor; conservación recuperable, concurrencia y aplicación verificable deben realizarse y comprobarse antes de operar sobre datos reales. DC-015 concreta 25 atributos y una clasificación adicional, sin nuevas cardinalidades troncales.

**Reglas relacionadas:** RN-EVA-011, RN-EVA-012, RN-EVA-013, RN-AUD-001, RN-AUD-005, RN-AUD-008.

---

### Convocatoria y hechos individuales de participación

Se concretan identidad y condiciones oficiales, fuente/organismo/ámbito, tasa publicada contextual, previsión opcional de Acta y hechos individuales de intención/inscripción/admisión/presentación diferenciados. Tipo sólo clasifica; la entidad de convocatoria no se reduce a Tipo, EventoCalendario o Fecha. Las asociaciones conservan sus multiplicidades y propietarios; existen cuatro clasificaciones opcionales de naturaleza de convocatoria, situación oficial, seguimiento administrativo y admisión. Boolean opcionales sin inicial; no Resultado o superación implícitos.

DOM-004 1.16 §33 coordina seis usos y sus códigos; sin cargas o capacidad ejecutada. Referencias de lugares y tasas no acreditan su representación completa: §8.27 y DC-020 conservan pendiente la relación oficial con contenido propio, así como la conservación diferenciada de asignado/efectivo si ambos difieren. No se crea una clase de lugar o IntentoExamen por analogía. Conservación recuperable, equivalencia, validadores y detalle económico/logístico necesarios antes de datos o decisiones reales, sin afirmar que textos o Auditoria los ejecutan. Compatibilidad revisada con fuentes CU-016/061/062/063, PRC-006 y RF/RN-EVA, sin nueva regla legal, generalización, cardinalidad troncal o persistencia impuestas. Cierres anteriores y límite histórico de DC-003 preservados.

### Condiciones de los Resultados parciales

Resultado parcial y participación, estructura y hecho individual, conservación y reconocimiento posterior mantienen identidad propia. La fuente debe sostener la valoración, escala y condiciones históricas; no inferencias por ausencias o transcurso de Fecha, no recálculo del pasado desde criterios actuales. Un hecho oficial exige participación de origen compatible del mismo AlumnoActa; otra convocatoria conserva otro Resultado y una rectificación no fabrica evaluación nueva. Uso contextual 200010 admite apto/no_apto y pendiente sólo provisional expresamente sustentado; no_presentado/exento conservan ámbito propio y no se convierten en calificaciones obtenidas de estos dos usos. Condiciones y fundamento de conservación sustituyen Boolean aislado; la validez puede depender de convocatorias, plazos u otras condiciones y no acredita aplicación a otro destino.

### Revisiones sucesivas y aplicación de sus efectos

Se separan dato previo, propuesta, dato posterior, conclusión y aplicación efectiva, sin inferir decisión por existencia de revisión o Tipo. Revisiones sucesivas conservan evolución individual, incluso sin cambio; una fuente común no fusiona objetivos o alumnos. Disponibilidad, borrado y validez académica permanecen diferenciados. Compatible con RF-EVA-007/008, RN-EVA-011–013, DC-012/DC-014 y frontera de CU-017/PRC-006; no se les atribuye un flujo detallado de revisión que no especifican.

### Alcance de una realización combinada de prácticas

Se precisa en §8.8 la información verdaderamente común, planificación distinta de ejecución, Fechas independientes, fundamento/condiciones de combinación y recuperación histórica de pertenencias. No se fusionan ActaPractica, requisitos o participaciones, ni se produce cumplimiento, resultado, reconocimiento o certificación por pertenecer a una combinación. No se asignan recursos por un campo narrativo ni se introduce TramoActaPractica/EventoCalendario por analogía.

## 9. Recursos, centros y lugares

El dominio deberá permitir identificar los recursos y lugares que pueden ser necesarios para preparar, organizar y desarrollar Actas, prácticas, exámenes y demás actividades.

Deberá diferenciarse conceptualmente entre:

* la existencia de un recurso;
* su disponibilidad;
* su previsión en una Plantilla de Acta;
* su asignación a un Acta;
* su utilización en una actividad concreta;
* y su participación histórica efectiva.

La disponibilidad o previsión de un recurso no implicará automáticamente su utilización.

Del mismo modo, la utilización histórica de un recurso deberá conservarse independientemente de cambios posteriores en su disponibilidad, propiedad, asociación organizativa o configuración.

### 9.1. Concepto de recurso

Recurso se utilizará conceptualmente para referirse a elementos que pueden ser necesarios o utilizados en la preparación o realización de actividades del dominio.

Podrán actuar como recursos, según el contexto:

* Instructor;
* Centro;
* Buque;
* Vehiculo;
* Remolque;
* LugarPractica;
* LugarExamen;
* instalaciones;
* equipamiento;
* materiales;
* y otros elementos admitidos por el dominio.

La consideración de un concepto como recurso dentro de un contexto no implicará que deba existir necesariamente una clase general `Recurso` de la que hereden todos ellos.

Instructor, Centro, Buque, Vehiculo, Remolque, LugarPractica y LugarExamen mantienen significados propios e independientes.

La representación UML de la función transversal de Recurso permanece pendiente de concreción y podrá utilizar un mecanismo común o relaciones específicas, siempre que conserve la identidad y responsabilidades propias de cada concepto participante.

La existencia de la categoría funcional `Recurso` no obliga a crear una superclase común ni una identidad persistente compartida por Instructor, Centro, Buque, Vehiculo, Remolque, LugarPractica, LugarExamen u otros conceptos.

La consideración de un elemento como recurso dependerá del contexto en el que sea utilizado.

Un mismo concepto podrá actuar como recurso en una actividad y mantener simultáneamente otras relaciones o responsabilidades independientes dentro del dominio.

Por tanto, `Recurso` deberá entenderse en este documento como una categoría funcional transversal y no necesariamente como una identidad persistente común.

### 9.2. Disponibilidad, previsión, asignación y utilización

Deberán diferenciarse al menos las siguientes situaciones conceptuales relacionadas con un recurso:

* disponibilidad;
* previsión;
* asignación;
* utilización efectiva;
* y utilización histórica.

Estas situaciones no deberán interpretarse necesariamente como estados mutuamente excluyentes de una misma entidad.

Un recurso disponible constituye una posibilidad de utilización.

Un recurso previsto constituye una propuesta o elemento de planificación.

Un recurso asignado ha sido seleccionado para un contexto concreto.

Un recurso utilizado ha participado efectivamente en la actividad correspondiente.

La utilización histórica representa el hecho ya ocurrido y deberá conservarse aunque posteriormente cambien la disponibilidad o las relaciones actuales del recurso.

La transición entre estas situaciones no deberá suponerse automáticamente.

Cada relación deberá expresar el hecho funcional que realmente se pretende conservar.

### 9.3. Buque

Buque representa una embarcación que puede participar como recurso dentro de las actividades del dominio.

Un Buque deberá existir independientemente de:

* un Acta concreta;
* una Practica concreta;
* un Instructor;
* un Centro;
* un Vehiculo;
* un Remolque;
* un Desplazamiento concreto;
* y una Plantilla de Acta.

Un Buque podrá utilizarse en múltiples Actas y prácticas a lo largo del tiempo cuando resulte adecuado y esté disponible.

La existencia del Buque no implicará que se encuentre actualmente disponible ni que pueda utilizarse para cualquier actividad.

Cuando corresponda deberán poder considerarse sus características, disponibilidad, adecuación y demás condiciones necesarias para determinar si puede participar en una actividad.

### 9.4. Centro de referencia y base del Buque

Deberán mantenerse conceptualmente diferenciados:

* el Centro de referencia de un Buque;
* y el lugar o base física desde el que dicho Buque se encuentra disponible o inicia habitualmente su utilización.

Un Buque podrá disponer opcionalmente de un Centro de referencia cuando exista una relación organizativa con dicho Centro.

Conceptualmente:

`Buque → 0..1 Centro de referencia`

`Centro → 0..* Buques`

La relación con Centro no deberá interpretarse automáticamente como:

* propiedad jurídica;
* puerto o lugar físico de amarre;
* disponibilidad para un Acta;
* ni utilización efectiva en una Practica.

Un Buque podrá carecer de Centro de referencia, como puede ocurrir con determinados Buques alquilados, prestados o proporcionados por terceros.

La base física del Buque deberá representarse independientemente mediante `BuqueBase`.

`BuqueBase` representa el lugar o punto desde el que un Buque se encuentra disponible o inicia habitualmente su utilización durante un periodo determinado.

Conceptualmente:

`Buque 1 — 0..* BuqueBase`

BuqueBase podrá conservar, cuando corresponda:

* identificación o descripción de la ubicación;
* información de localización;
* Fechas funcionales mediante Fecha y Tipo para determinar el periodo durante el que la base resulta aplicable;
* clasificación de la base mediante `Tipo` cuando corresponda;
* Centro relacionado, cuando exista;
* condiciones;
* observaciones;
* y demás información necesaria.

BuqueBase no deberá interpretarse necesariamente como puerto.

Cada BuqueBase deberá corresponder a exactamente un Buque.

Un Buque podrá disponer de múltiples BuqueBase a lo largo del tiempo.

La existencia simultánea de más de una BuqueBase aplicable deberá quedar condicionada por las reglas funcionales correspondientes y no deducirse únicamente de esta cardinalidad.

La base podrá corresponder, según el caso, a:

* puerto;
* marina;
* instalación;
* almacén;
* ubicación terrestre;
* Centro cuando coincida físicamente;
* u otro lugar adecuado.

La relación deberá permitir conservar la evolución histórica de las bases utilizadas por el Buque.

Un cambio posterior de base no deberá modificar la información histórica correspondiente a Actas o prácticas realizadas anteriormente.

La base del Buque no deberá confundirse con:

* su asignación a un Acta mediante ActaBuque;
* el LugarPractica previsto;
* ni el lugar efectivo desde el que se realizó una actividad concreta.

La documentación de un Acta o Practica deberá utilizar el Buque asignado o efectivamente utilizado en el contexto correspondiente y no deducirlo únicamente de su Centro de referencia o de su base actual.

### 9.5. Acta y Buque

un Acta podrá disponer de uno o varios Buques asignados para sus actividades.

Un Buque podrá estar asignado a múltiples Actas a lo largo del tiempo.

La asignación deberá representarse mediante `ActaBuque`, que constituye una clase asociativa entre Acta y Buque.

Conceptualmente:

`Acta 1 — 0..* ActaBuque`

`Buque 1 — 0..* ActaBuque`

Cada ActaBuque deberá relacionar exactamente un Acta con exactamente un Buque.

ActaBuque representa la asignación contextual de un Buque a un Acta para una finalidad y durante las condiciones temporales correspondientes.

Podrá conservar, entre otros aspectos:

* Fechas funcionales mediante Fecha y Tipo;
* finalidad o utilización prevista;
* condiciones de utilización;
* Estado de la asignación;
* comprobación previa a su utilización;
* adecuación a los requisitos exigidos;
* observaciones;
* y demás información propia de dicha relación.

Antes de su utilización efectiva deberá poder comprobarse que el Buque se encuentra activo, disponible y reúne las condiciones necesarias para la actividad correspondiente.

La asignación mediante ActaBuque no implicará que el Buque haya sido utilizado efectivamente.

La utilización efectiva deberá conservarse en la realización concreta de la Practica o actividad correspondiente.

### 9.6. Buque utilizado en una práctica

Una realización de Practica podrá utilizar uno o varios Buques cuando la naturaleza de la actividad lo requiera.

Un Buque podrá utilizarse en múltiples realizaciones de prácticas.

La utilización efectiva deberá quedar asociada a la realización concreta y no deducirse únicamente de ActaBuque.

Un Buque utilizado en una práctica podrá proceder:

* de los Buques previamente asignados al Acta;
* de una previsión de Plantilla de Acta;
* o de otra disponibilidad válida admitida por las reglas aplicables.

Cuando una regla exija que todo Buque utilizado haya sido previamente asignado al Acta, dicha restricción deberá establecerse expresamente y no inferirse únicamente de la estructura del modelo.

La relación podrá conservar información propia cuando sea necesario registrar duración, función, incidencias, condiciones de utilización u otras circunstancias.

Cuando la utilización de un Buque en un ActaPractica necesite conservar información propia, deberá representarse mediante una relación conceptual con contenido propio.

La denominación y representación UML concreta de dicha relación deberá establecerse cuando se consolide la necesidad de conservar esos datos.

Cuando el Buque deba trasladarse hasta el lugar de utilización, dicho traslado deberá mantenerse diferenciado de la utilización formativa del Buque.

La utilización efectiva del Buque en ActaPractica no deberá sustituir la representación del Desplazamiento que haya sido necesario para transportarlo.

### 9.7. Vehiculo

Vehiculo representa un vehículo terrestre identificado dentro del dominio que puede utilizarse para necesidades de transporte y logística.

Vehiculo podrá existir independientemente de:

* un Buque concreto;
* un Remolque concreto;
* un Acta;
* un ActaPractica;
* y un Desplazamiento concreto.

Podrá utilizarse, entre otras finalidades, para:

* transportar un Remolque;
* trasladar Instructores u otras Personas;
* transportar materiales;
* transportar equipamiento;
* prestar apoyo logístico;
* y otras necesidades admitidas.

Vehiculo podrá disponer de características, documentación, mantenimiento, inspecciones, disponibilidad y demás condiciones necesarias para determinar si puede utilizarse.

La existencia o disponibilidad de un Vehiculo no implicará que resulte compatible con cualquier Remolque.

La compatibilidad deberá mantenerse diferenciada de la utilización efectiva.

Vehiculo podrá participar en múltiples Desplazamientos a lo largo del tiempo.

### 9.8. Remolque

Remolque representa un recurso utilizado para transportar uno o varios elementos compatibles, especialmente Buques transportables.

Remolque deberá existir independientemente de un Buque o Vehiculo concreto.

Un mismo Remolque podrá resultar compatible con distintos Buques.

Un Buque podrá utilizar diferentes Remolques cuando sus características y condiciones lo permitan.

Del mismo modo, un Remolque podrá resultar compatible con diferentes Vehiculos.

La compatibilidad representa una posibilidad de utilización.

No representa el hecho histórico de que una combinación concreta haya sido utilizada.

Remolque podrá disponer de características, capacidad, documentación, mantenimiento, inspecciones, disponibilidad y demás condiciones necesarias.

La combinación efectivamente utilizada deberá conservarse mediante Desplazamiento.

### 9.9. Compatibilidad entre Buque, Remolque y Vehiculo

La posibilidad de transportar un Buque deberá depender de la compatibilidad entre los elementos necesarios.

Conceptualmente deberán poder evaluarse, cuando corresponda:

* compatibilidad Buque–Remolque;
* compatibilidad Remolque–Vehiculo;
* capacidad;
* dimensiones;
* pesos;
* características técnicas;
* autorizaciones;
* documentación;
* y demás condiciones aplicables.

La compatibilidad representa una condición previa de posibilidad.

No deberá utilizarse como prueba de utilización histórica.

Que un Vehiculo sea compatible con un Remolque y este con un Buque no implicará que dicha combinación haya sido utilizada.

La utilización concreta deberá conservarse mediante Desplazamiento.

Las dos compatibilidades deberán representarse conceptualmente mediante relaciones muchos a muchos independientes:

`Buque 0..* — 0..* Remolque`

`Remolque 0..* — 0..* Vehiculo`

Por tanto:

* un Buque podrá ser compatible con cero o múltiples Remolques y un Remolque podrá ser compatible con cero o múltiples Buques;
* un Remolque podrá ser compatible con cero o múltiples Vehiculos y un Vehiculo podrá ser compatible con cero o múltiples Remolques.

Estas relaciones representan compatibilidad potencial y no implican disponibilidad, asignación ni utilización efectiva.

La compatibilidad Buque–Remolque y la compatibilidad Remolque–Vehiculo deberán mantenerse como relaciones conceptualmente independientes. La existencia de una de ellas no permitirá inferir automáticamente la otra.

No se establece una relación directa de compatibilidad Buque–Vehiculo mientras no exista una necesidad funcional consolidada que la justifique.

Mientras la compatibilidad pueda determinarse a partir de las características y condiciones de los recursos relacionados, las relaciones no necesitarán identidad conceptual propia ni una clase relacional específica.

Si en el futuro una combinación concreta necesitara conservar información propia que no pertenezca adecuadamente a ninguno de los recursos relacionados —por ejemplo límites, condiciones, restricciones, vigencia u observaciones propias de la combinación— deberá revisarse entonces si la relación necesita contenido conceptual propio.

La compatibilidad no deberá confundirse con la combinación efectivamente utilizada en un Desplazamiento.

### 9.10. Desplazamiento

Desplazamiento representa un traslado concreto previsto o realizado entre un origen y un destino.

Desplazamiento constituye un hecho operativo.

No constituye un Recurso.

Podrá relacionarse, según corresponda, con:

* Acta;
* ActaPractica;
* Buque;
* Vehiculo;
* Remolque;
* Personas participantes;
* materiales;
* equipamiento;
* `Direccion` como mecanismo transversal de localización funcional, clasificada mediante `Tipo` según la función que desempeñe en el Desplazamiento;
* y demás conceptos necesarios para interpretar el traslado.

Un Desplazamiento podrá conservar:

* Fechas previstas y efectivas mediante Fecha y Tipo;
* localizaciones funcionales mediante `Direccion`, cuya clasificación mediante `Tipo` permita distinguir origen, destino u otras funciones futuras;
* la diferencia entre localizaciones previstas y efectivas cuando resulte funcionalmente relevante;
* motivo;
* clasificación mediante `Tipo` cuando corresponda;
* Estado;
* observaciones;
* y demás información propia.

#### 9.10.1. Participación de Persona mediante DesplazamientoPersona

La participación de una Persona dentro de un Desplazamiento deberá representarse mediante `DesplazamientoPersona` cuando sea necesario conservar contexto propio de dicha intervención.

Conceptualmente:

`Desplazamiento 1 — 0..* DesplazamientoPersona`

`Persona 1 — 0..* DesplazamientoPersona`

Cada `DesplazamientoPersona` deberá relacionarse con exactamente un Desplazamiento y exactamente una Persona.

Un Desplazamiento podrá no disponer todavía de Personas participantes o disponer de múltiples participaciones. Una Persona podrá no participar en ningún Desplazamiento o conservar múltiples participaciones a lo largo del tiempo.

`DesplazamientoPersona` constituye una responsabilidad contextual y no una nueva identidad de Persona. Podrá conservar, cuando corresponda:

* función contextual clasificada mediante `Tipo`;
* periodo;
* Fechas;
* Estado;
* condiciones;
* carácter previsto o efectivo cuando resulte necesario distinguirlo;
* observaciones;
* y demás información propia de la participación.

Entre las funciones podrán encontrarse:

* conductor;
* responsable del transporte;
* Instructor desplazado;
* acompañante;
* personal de apoyo;
* u otras funciones clasificadas mediante Tipo.

Una misma Persona podrá desempeñar cero, una o múltiples funciones contextuales dentro de un mismo Desplazamiento cuando resulte funcionalmente válido. La existencia de varias funciones no deberá inferirse automáticamente.

Cuando varias funciones deban conservarse de forma independiente, podrán existir varias instancias `DesplazamientoPersona` para la misma pareja Persona–Desplazamiento, siempre que cada una represente una función, periodo o circunstancia contextual diferenciable. Por tanto, la pareja Persona–Desplazamiento no deberá interpretarse por sí sola como identidad conceptual única de la participación.

No se introduce una clase adicional `DesplazamientoPersonaFuncion` mientras la función pueda formar parte del significado propio de cada participación contextual. Este criterio mantiene coherencia con otras participaciones del modelo, como `ActaInstructor`, donde la función forma parte del significado de la participación.

La condición de Instructor no implicará automáticamente función de conductor, responsable u otra función del Desplazamiento. Estas funciones tampoco deberán convertirse automáticamente en Roles de seguridad.

#### 9.10.2. Previsión, realización e histórico de la participación

Cuando exista relevancia funcional deberán poder distinguirse la Persona prevista y la Persona participante efectiva, así como la función prevista y la efectivamente desempeñada.

La información efectiva no deberá sobrescribir automáticamente la previsión anterior. Una incorporación, retirada, sustitución o cambio de función deberá conservar el contexto necesario para reconstruir qué estaba previsto, qué cambió y qué ocurrió finalmente.

`Estado`, `Fecha` y `Tipo` podrán intervenir conforme a sus responsabilidades transversales, sin sustituir la identidad contextual de `DesplazamientoPersona` ni convertir el histórico funcional en mera Auditoria.

#### 9.10.3. Recursos previstos y utilización efectiva

Desplazamiento deberá permitir conservar, cuando corresponda, los Vehiculos, Remolques y Buques que intervengan efectivamente en el trayecto.

La participación de estos elementos será independiente y componible. No existirá una obligación estructural de que los tres aparezcan simultáneamente. Serán válidas, entre otras, las situaciones en las que intervenga un Vehiculo sin Remolque, un Vehiculo con Remolque pero sin Buque, o Vehiculo, Remolque y Buque conjuntamente. La ausencia de uno de ellos no invalidará por sí sola el Desplazamiento.

Cuando varios de estos elementos intervengan conjuntamente, el Desplazamiento deberá permitir reconstruir la combinación efectivamente utilizada sin convertir esa combinación, por ahora, en una clase conceptual independiente.

Un trayecto de ida y un eventual trayecto de regreso deberán poder conservar composiciones distintas. Conceptualmente, cada traslado entre un origen y un destino que deba conservarse como hecho operativo será un Desplazamiento propio; por tanto, el regreso no será una propiedad obligatoria del Desplazamiento de ida. Un Buque podrá permanecer en el destino durante un periodo determinado o sin retorno determinado mientras Vehiculo y/o Remolque realicen otro Desplazamiento.

Deberán mantenerse diferenciados:

* compatibilidad potencial;
* disponibilidad;
* asignación funcional de recursos;
* recurso previsto para el traslado;
* y recurso efectivamente utilizado.

La asignación gestionada en el contexto de recursos no sustituirá la utilización histórica del Desplazamiento. Del mismo modo, la información efectiva no deberá eliminar la previsión cuando esta tenga significado funcional.

La previsión y la utilización efectiva de los recursos constituyen información funcional del propio Desplazamiento y no deberán delegarse en `Auditoria`. `Auditoria` podrá registrar las acciones realizadas sobre dicha información, pero no será la fuente necesaria para reconstruir qué recurso estaba previsto y cuál intervino finalmente.

Mientras estas participaciones no necesiten identidad ni información contextual propia, su representación estructural se resolverá mediante asociaciones directas diferenciadas por significado:

* `Desplazamiento 0..* — 0..* Vehiculo` previsto;
* `Desplazamiento 0..* — 0..* Vehiculo` utilizado;
* `Desplazamiento 0..* — 0..* Remolque` previsto;
* `Desplazamiento 0..* — 0..* Remolque` utilizado;
* `Desplazamiento 0..* — 0..* Buque` previsto;
* `Desplazamiento 0..* — 0..* Buque` transportado.

La asociación efectiva de `Buque` utiliza el significado «transportado» para no confundir el Buque trasladado físicamente durante el Desplazamiento con su utilización náutica posterior. Un mismo recurso podrá aparecer tanto en la previsión como en la realización efectiva, únicamente en la previsión o únicamente en la realización cuando el histórico funcional lo justifique.

No se introduce por ahora una clase genérica `DesplazamientoRecurso`, una superclase artificial `Recurso` ni las clases relacionales `DesplazamientoVehiculo`, `DesplazamientoRemolque` o `DesplazamientoBuque`. Si en el futuro alguna de estas participaciones necesitara conservar identidad o información contextual propia, deberá revisarse entonces si corresponde introducir una responsabilidad contextual específica.

La existencia de un Desplazamiento podrá producir consecuencias sobre:

* disponibilidad;
* planificación;
* EventoCalendario;
* Notificacion;
* mantenimiento;
* y economía.

Las consecuencias económicas derivadas de un Desplazamiento deberán representarse mediante los conceptos económicos que correspondan.

Cuando exista un ApunteContable relacionado con el Desplazamiento, este deberá poder vincularse al hecho causante mediante ApunteCausante.

### 9.11. LugarPractica

LugarPractica representa una ubicación funcional específica apta o utilizada para realizar determinadas prácticas cuando la referencia de ubicación proporcionada por el Centro aplicable al Acta no resulte suficiente.

LugarPractica deberá mantenerse conceptualmente diferenciado de Centro. El Centro constituye la referencia habitual de ubicación del curso y el modelo no descompondrá sus instalaciones en aulas, salas u otros espacios internos únicamente para registrar la elección puntual de dónde se desarrolla una actividad.

La naturaleza de LugarPractica podrá clasificarse mediante `Tipo` de forma jerárquica y extensible. Esta clasificación no deberá resolverse mediante subclases específicas ni mediante la recuperación automática de ramas históricas fijas.

Un LugarPractica podrá estar relacionado con diferentes prácticas cuando resulte adecuado.

Una misma Practica podrá realizarse en distintos LugarPractica.

La existencia de un LugarPractica no implicará que pertenezca a una Empresa o Centro.

Cuando exista una relación organizativa, de disponibilidad o de utilización con Empresa o Centro, esta deberá representarse expresamente cuando sea necesaria.

LugarPractica podrá disponer de información de localización y contacto mediante los mecanismos transversales correspondientes.

### 9.12. LugarPractica previsto, comunicado, asignado y efectivo

Una Plantilla de Acta podrá prever un LugarPractica para una actividad que requiera una ubicación funcional específica. En el Acta, el Centro aplicable constituye la referencia habitual de ubicación del curso; no será necesario crear o asignar un LugarPractica únicamente para representar un aula, sala u otro espacio interno decidido operativamente por el Centro. Una Acta podrá contener distintas ActaPractica realizadas en lugares específicos diferentes y un mismo LugarPractica podrá utilizarse en múltiples realizaciones.

Deberán distinguirse, cuando resulten aplicables:

* el LugarPractica compatible o disponible para una Practica;
* el LugarPractica previsto durante la planificación;
* el lugar asignado o reservado para la realización;
* el lugar comunicado previamente a una Administración competente;
* y el LugarPractica efectivamente utilizado.

Ninguno de los estados previos demostrará por sí solo la utilización efectiva del lugar. Si el lugar efectivo difiere del previsto, asignado o comunicado, deberán conservarse ambos hechos y su secuencia histórica sin sobrescribir la información anterior.

En la realización ordinaria, `ActaPractica` podrá relacionarse con `0..1` LugarPractica específico. Si no existe, la ubicación de referencia será la proporcionada por el Centro aplicable al Acta. La ausencia de LugarPractica específico no implicará que la realización carezca de ubicación.

Esta relación ordinaria no deberá transformarse en N:M únicamente para resolver realizaciones excepcionales que necesiten varios lugares. Cuando una misma ActaPractica necesite conservar varios lugares, sesiones o partes espacialmente diferenciadas, podrá utilizarse TramoActaPractica para identificar el LugarPractica de cada parte. La existencia de esta posibilidad no obliga a crear tramos en las realizaciones que puedan describirse correctamente mediante el Centro del Acta o un único LugarPractica específico.

El LugarPractica previsto podrá confirmarse, sustituirse, quedar pendiente o no resultar necesario según la naturaleza de la práctica. Las modificaciones realizadas sobre valores previstos no deberán alterar el LugarPractica histórico de las prácticas ya realizadas.

Queda cerrada conceptualmente la multiplicidad ordinaria `ActaPractica 0..1 — LugarPractica` desde el punto de vista de ActaPractica. La multiplicidad inversa permite que un mismo LugarPractica intervenga en múltiples ActaPractica. TramoActaPractica queda promovido a clase conceptual UML opcional cuando la división interna necesite identidad o histórico propios. Cada tramo pertenece exactamente a una ActaPractica y puede disponer de `0..1` LugarPractica específico; si no lo dispone, se aplica el lugar específico de ActaPractica y, en su defecto, la referencia del Centro aplicable al Acta. Esta decisión no hace obligatorios los tramos ni determina todavía su persistencia física.

### 9.13. LugarExamen

LugarExamen representa el lugar en el que puede celebrarse una prueba de Examen.

Su utilización efectiva deberá relacionarse principalmente con TituloConvocatoriaExamen o con el examen concreto correspondiente cuando resulte necesario.

un Acta o Plantilla de Acta podrá conservar un LugarExamen previsto con fines de planificación.

El lugar previsto no deberá prevalecer sobre la información oficial correspondiente a la TituloConvocatoriaExamen.

LugarExamen deberá permanecer diferenciado de Centro y LugarPractica aunque un mismo espacio físico pueda desempeñar más de una de estas funciones.

### 9.14. Plantilla de Acta y recursos previstos

Una Plantilla de Acta podrá contener referencias a recursos previstos para facilitar la creación de futuras Actas.

Entre dichos recursos podrán encontrarse:

* Instructor;
* Centro;
* Buque;
* Vehiculo;
* Remolque;
* LugarPractica;
* LugarExamen;
* y otros recursos admitidos por el dominio.

La inclusión de estos conceptos dentro del conjunto de recursos previstos no alterará su naturaleza propia dentro del dominio.

Por ejemplo, un Instructor previsto seguirá siendo un Instructor, y un Centro previsto seguirá siendo un Centro; la plantilla únicamente expresa su utilización prevista dentro de ese contexto.

La referencia desde la plantilla deberá representar una previsión o valor reutilizable.

No deberá representar participación efectiva.

La relación podrá necesitar conservar información propia relativa a:

* función;
* prioridad;
* obligatoriedad;
* orden;
* cantidad;
* condiciones;
* observaciones;
* o demás características de la previsión.

Un mismo recurso podrá aparecer en múltiples Plantillas de Acta.

Una Plantilla de Acta podrá disponer de múltiples recursos.

### 9.15. PlantillaRecurso como relación conceptual

`PlantillaRecurso` representa la previsión reutilizable de un recurso dentro de una Plantilla de Acta.

Conceptualmente:

`Plantilla de Acta 1 — 0..* PlantillaRecurso`

Cada PlantillaRecurso deberá pertenecer exactamente a una Plantilla de Acta.

Una Plantilla de Acta podrá disponer de múltiples PlantillaRecurso.

Cada PlantillaRecurso deberá identificar el recurso previsto y podrá conservar información propia como:

* clasificación de la finalidad o función mediante `Tipo` cuando corresponda;
* prioridad;
* obligatoriedad;
* orden;
* cantidad;
* condiciones;
* observaciones;
* y demás características de la previsión.

PlantillaRecurso podrá referenciar recursos de diferente naturaleza.

Un PlantillaRecurso podrá tener carácter general para toda la Plantilla de Acta o estar contextualizado en una única PlantillaPractica.

Cuando esté relacionado con una PlantillaPractica, dicha relación indicará que el recurso se encuentra previsto específicamente para esa práctica.

Conceptualmente:

`PlantillaRecurso → 0..1 PlantillaPractica`

`PlantillaPractica → 0..* PlantillaRecurso`

PlantillaRecurso y PlantillaPractica deberán pertenecer siempre a la misma Plantilla de Acta.

La representación conceptual y técnica podrá utilizar una combinación de mecanismos cuando resulte necesario para respetar las particularidades de cada recurso.

La existencia de PlantillaRecurso no convertirá los diferentes recursos en instancias de una superclase Recurso obligatoria.

Al crear un Acta a partir de una Plantilla de Acta, cada PlantillaRecurso deberá materializarse conforme a su naturaleza.

Por ejemplo:

* un Instructor previsto podrá originar ActaInstructor;
* un Centro previsto podrá originar ActaCentro;
* un Buque previsto podrá originar ActaBuque;
* un Vehiculo previsto podrá originar la relación logística correspondiente;
* un Remolque previsto podrá originar la relación logística correspondiente;
* y otros recursos deberán originar la relación funcional que corresponda.

Las relaciones creadas en el Acta deberán conservarse independientemente de modificaciones posteriores realizadas sobre PlantillaRecurso.

La representación técnica de referencias a recursos heterogéneos deberá resolverse en el modelo lógico y de datos, respetando el significado conceptual de PlantillaRecurso.

La existencia de PlantillaRecurso no determina por sí sola el uso de polimorfismo.

### 9.16. Recursos propuestos mediante Configuracion

La configuración efectiva de una Empresa podrá determinar o proponer recursos predeterminados para determinados contextos.

Entre ellos podrán encontrarse, por ejemplo:

* Instructor principal;
* Centro habitual;
* Buque habitual;
* Vehiculo habitual;
* Remolque habitual;
* LugarPractica;
* LugarExamen;
* u otros recursos que puedan establecerse como valores predeterminados.

Un recurso definido en Configuracion representa un valor predeterminado.

No deberá interpretarse como:

* recurso incluido automáticamente en todas las Plantillas de Acta;
* recurso asignado automáticamente a todas las Actas;
* ni recurso efectivamente utilizado.

El valor procedente de Configuracion podrá utilizarse como propuesta durante la preparación del contexto correspondiente.

Su aceptación deberá generar, cuando proceda, la relación funcional efectiva correspondiente.

### 9.17. Disponibilidad de recursos

La existencia de un recurso no implicará su disponibilidad permanente.

Cuando resulte necesario, el dominio deberá permitir determinar si un recurso puede utilizarse en un periodo o actividad determinada.

La disponibilidad podrá verse afectada, entre otros aspectos, por:

* Fechas funcionales;
* EventoCalendario;
* planificación previa;
* participación en otras actividades;
* Desplazamiento;
* mantenimiento;
* inspecciones;
* averías;
* reservas;
* Estado;
* capacitación;
* condiciones administrativas;
* ámbito territorial;
* características técnicas;
* compatibilidad;
* tiempos de preparación;
* tiempos de traslado;
* retorno;
* descarga;
* y demás restricciones específicas del recurso.

La disponibilidad deberá evaluarse en el contexto correspondiente.

La indisponibilidad actual de un recurso no deberá modificar su participación histórica en actividades anteriores.

La disponibilidad deberá considerarse contextual y temporal.

La disponibilidad deberá considerar el periodo completo durante el que un recurso permanezca comprometido.

Por ejemplo, un Buque transportable podrá encontrarse no disponible desde el inicio de su preparación y traslado hasta que finalicen las operaciones de regreso, descarga o reacondicionamiento necesarias, aunque el ActaPractica ocupe únicamente una parte de dicho periodo.

Un recurso podrá estar disponible para una actividad y no para otra, o estar disponible durante un periodo y no durante otro.

---

## 10. Calendario, documentación y comunicaciones

El dominio deberá permitir gestionar las fechas, plazos, documentación y comunicaciones necesarias para la organización y seguimiento de Actas, Alumnos y demás actividades.

Deberán mantenerse conceptualmente diferenciados:

* el hecho o actividad del dominio;
* sus Fechas funcionales;
* su planificación mediante EventoCalendario cuando resulte necesaria;
* los Plazos derivados;
* el Documento relacionado;
* las acciones pendientes;
* los Recordatorios;
* la Notificacion generada;
* y la comunicación individual conservada mediante NotificacionDestinatario.

La existencia de una fecha no implicará por sí sola la existencia de una notificación.

Del mismo modo, una notificación no deberá constituir la fuente principal de la fecha o condición que la origina.

Los hechos del dominio deberán conservar su información independientemente de las comunicaciones generadas a partir de ellos.

### 10.1. Fechas y periodos del dominio

`Fecha` constituye el mecanismo conceptual común para representar las fechas funcionales del dominio.

Numerosos conceptos podrán disponer de cero o múltiples Fechas.

Entre ellos podrán encontrarse:

* Acta;
* Plantilla de Acta;
* Persona;
* Alumno;
* Instructor;
* AlumnoActa;
* AlumnoActaTraslado;
* Practica;
* ActaPractica;
* AlumnoActaPractica;
* TituloConvocatoriaExamen;
* AlumnoActaConvocatoria;
* Empresa;
* Centro;
* Buque;
* BuqueBase;
* Vehiculo;
* Remolque;
* Desplazamiento;
* Documento;
* ObligacionEconomica;
* Pago;
* ApunteContable;
* Notificacion;
* EventoCalendario;
* y demás conceptos que necesiten hechos temporales funcionales.

Conceptualmente:

`concepto del dominio → 0..* Fecha`

Cada Fecha deberá estar asociada a un único concepto del dominio y deberá clasificarse mediante Tipo.

Un concepto podrá disponer de varias Fechas del mismo Tipo cuando representen hechos históricos diferentes.

La incorporación de una nueva Fecha no deberá eliminar ni sobrescribir automáticamente Fechas anteriores del mismo Tipo que continúen siendo necesarias para interpretar el histórico.

Las restricciones particulares sobre número, vigencia, obligatoriedad o coexistencia de determinados Tipos de Fecha deberán establecerse mediante las reglas de negocio correspondientes y no mediante una restricción general del mecanismo Fecha.

Fecha deberá permitir representar la precisión temporal necesaria, incluida fecha y hora cuando corresponda.

Las marcas temporales exclusivamente técnicas utilizadas para creación, modificación, eliminación lógica u otras necesidades internas de persistencia no forman parte de este mecanismo funcional.

La asociación transversal de Fecha queda cerrada conceptualmente.

La asociación transversal de `Fecha` constituye una decisión conceptual cerrada.

Conceptualmente:

`concepto del dominio → 0..* Fecha`

Cada Fecha deberá corresponder a un único elemento del dominio y deberá clasificarse mediante `Tipo`.

La persistencia de Fecha mediante el mecanismo polimórfico establecido por el proyecto constituye igualmente una decisión técnica consolidada.

`DOM-003` define el significado, las relaciones y cardinalidades conceptuales de Fecha.

Los detalles físicos de la persistencia polimórfica, incluidos nombres de columnas, índices, constraints y convenciones de base de datos, corresponden a `NOM-003` y a la documentación responsable del diseño de datos.

La representación polimórfica de Fecha no deberá interpretarse como una relación de clave foránea convencional hacia múltiples tablas.

### 10.2. EventoCalendario y calendario

EventoCalendario representa la planificación y coordinación operativa de una actividad o acontecimiento que necesita gestionarse dentro del calendario.

El calendario deberá entenderse como una visión transversal que permite consultar conjuntamente hechos y planificaciones procedentes de diferentes ámbitos del dominio.

EventoCalendario no deberá sustituir el concepto funcional que origina la planificación.

Por ejemplo:

* una convocatoria continúa siendo TituloConvocatoriaExamen;
* una práctica continúa siendo ActaPractica;
* un Desplazamiento continúa siendo Desplazamiento;
* un mantenimiento continúa perteneciendo al recurso correspondiente;
* y un vencimiento documental continúa perteneciendo al contexto documental que lo origina.

Cuando resulte necesaria planificación operativa, EventoCalendario podrá aportar, entre otros aspectos:

* participantes;
* recursos;
* lugares;
* Estado;
* disponibilidad;
* incompatibilidades;
* Recordatorios;
* Notificaciones;
* y demás información operativa necesaria para coordinar la actividad.

Las Fechas funcionales relacionadas con la planificación deberán mantenerse mediante Fecha y Tipo.

La existencia de una Fecha no obligará a crear EventoCalendario.

Del mismo modo, la existencia de EventoCalendario no deberá provocar la duplicación del hecho funcional que lo origina.

### 10.3. Planificación y realización efectiva

Cuando corresponda deberá diferenciarse entre:

* planificación prevista;
* planificación confirmada;
* modificaciones de planificación;
* Fechas funcionales previstas, confirmadas y efectivas mediante Fecha y Tipo;
* y realización efectiva.

La planificación representa lo que se espera que ocurra.

El histórico deberá representar lo que finalmente ocurrió.

Una modificación de planificación no deberá alterar retrospectivamente la información efectiva de una actividad ya realizada.

Cuando resulte necesario conservar cambios relevantes de planificación deberá mantenerse la trazabilidad suficiente para determinar:

* qué estaba previsto;
* qué fue modificado;
* las Fechas funcionales de modificación cuando resulte necesario;
* y qué ocurrió finalmente como realización efectiva.

No todos los conceptos requerirán necesariamente conservar todas estas etapas.

### 10.4. Plazos

El dominio deberá permitir representar plazos cuando una actuación deba realizarse dentro de un periodo determinado.

Los Plazos podrán derivarse, entre otros elementos, de:

* Normativa;
* TituloConvocatoriaExamen;
* Acta;
* Documento;
* AlumnoActa;
* ObligacionEconomica;
* Pago;
* Practica;
* evaluación;
* vigencia;
* o procedimientos administrativos.

Plazo y Fecha deberán mantenerse conceptualmente diferenciados: el Plazo expresa una condición temporal aplicable a una actuación, mientras que Fecha representa los hechos temporales concretos que correspondan.

Un plazo deberá mantener relación con el hecho que lo origina.

No deberá conservarse únicamente como una fecha aislada cuando sea necesario conocer qué actuación debe realizarse antes de su vencimiento.

Cuando el plazo derive de una regla general, deberá diferenciarse la regla que determina el plazo de las Fechas funcionales concretas resultantes de su aplicación.

### 10.5. Documento y documentación

Documento constituye el concepto transversal utilizado para representar un documento, archivo, evidencia, justificante o referencia documental relevante para el dominio.

La documentación constituye una denominación colectiva para los Documento relacionados con los distintos conceptos y procesos.

Documento podrá relacionarse, entre otros, con:

* Persona;
* Alumno;
* AlumnoActa;
* AlumnoActaTraslado;
* Instructor;
* Acta;
* ActaPractica;
* Título;
* TituloConvocatoriaExamen;
* Normativa;
* Empresa;
* Centro;
* Buque;
* Vehiculo;
* Remolque;
* Desplazamiento;
* ObligacionEconomica;
* Pago;
* y otros conceptos que necesiten evidencia o referencia documental.

Un Documento podrá representar, según corresponda:

* fichero digital;
* PDF;
* imagen;
* copia escaneada;
* referencia a archivo físico;
* referencia externa;
* u otra modalidad admitida.

La existencia de Documento no implicará automáticamente:

* satisfacción de un Requisito;
* aceptación;
* vigencia;
* reconocimiento;
* ni validez para cualquier contexto.

La asociación transversal de Documento queda cerrada conceptualmente.

La representación técnica utilizada para relacionar Documento con conceptos de distinta naturaleza permanece pendiente y deberá resolverse en el diseño de datos y persistencia respetando el significado, las cardinalidades y las necesidades de trazabilidad definidas en este documento.

### 10.6. Requisito documental y Documento aportado

La exigencia de presentar un documento y el documento efectivamente aportado deberán mantenerse conceptualmente diferenciados.

Un requisito documental expresa qué información o acreditación debe facilitarse.

El Documento aportado constituye una evidencia concreta utilizada para satisfacer dicho requisito.

Un mismo Documento o una misma clasificación documental podrá resultar utilizable en diferentes contextos cuando las reglas aplicables lo permitan.

La existencia de un requisito documental no implicará que el documento haya sido recibido.

Del mismo modo, la existencia de un documento previamente aportado no implicará automáticamente que resulte válido para cualquier requisito posterior.

Cuando resulte admisible, un documento existente podrá reutilizarse para acreditar nuevos requisitos sin necesidad de duplicar físicamente el documento.

Documento aportado describe el papel contextual desempeñado por Documento y no implica necesariamente la existencia de un concepto independiente distinto de Documento.

La utilización deberá conservar el contexto en el que dicho documento fue aceptado o reconocido.

### 10.7. Evidencia interna y documentación externa

Cuando una condición pueda acreditarse mediante información ya existente en el Sistema, deberá poder utilizarse dicho histórico como evidencia.

Por ejemplo, cuando una titulación, práctica, módulo, materia u otro antecedente haya sido obtenido dentro de actividades gestionadas por el propio sistema, deberá poder utilizarse la información histórica correspondiente.

No deberá exigirse duplicar dicha información como documentación externa únicamente para acreditar un hecho que ya se encuentra registrado y es válido.

Cuando el antecedente se haya obtenido fuera del sistema, deberá poder utilizarse documentación externa aportada por el Alumno u otra fuente admitida.

Por tanto, deberán distinguirse:

* evidencia procedente del histórico interno;
* Documento o documentación externa aportada;
* y decisión de aceptación o reconocimiento dentro del contexto correspondiente.

La documentación externa no deberá sustituir artificialmente hechos históricos que ya estén representados dentro del dominio.

### 10.8. Situación de requisitos y documentación

Cuando resulte necesario realizar seguimiento documental deberá poder conocerse la situación del requisito documental, del documento aportado o de su utilización como evidencia, según corresponda.

Las situaciones aplicables dependerán del concepto concreto al que se refieran.

Entre ellas podrán encontrarse:

* pendiente;
* solicitado;
* recibido;
* en revisión;
* aceptado;
* rechazado;
* pendiente de subsanación;
* caducado;
* sustituido;
* o cualquier otra situación necesaria.

No deberá suponerse que todas estas situaciones resulten válidas para todos los conceptos documentales.

Cuando una situación necesite representarse mediante `Estado`, los valores concretos podrán clasificarse o mantenerse de forma extensible mediante `Tipo` cuando dicho mecanismo resulte aplicable.

No deberá utilizarse `Tipo` para sustituir un concepto con significado funcional propio.

El Estado de un Documento no deberá confundirse con su existencia física o digital.

La modificación de la situación deberá conservar la trazabilidad necesaria cuando tenga consecuencias académicas, administrativas o económicas.

### 10.9. Comunicación

Comunicación constituye una denominación funcional utilizada para referirse al intercambio o envío de información relacionado con un hecho del dominio.

Podrán actuar como destinatarios, según corresponda:

* Persona;
* Usuario para comunicaciones internas;
* Empresa;
* Centro;
* u otro concepto capaz de recibir comunicaciones.

Cuando el destinatario sea una Persona, su condición como Alumno, Instructor u otra participación contextual no deberá duplicar su identidad ni sus datos de contacto.

Deberá mantenerse diferenciado:

* quién recibe materialmente la comunicación;
* y el contexto funcional por el que dicha comunicación le corresponde.

La función contextual no deberá obligar a duplicar los datos de contacto de la Persona.

Podrá originarse, entre otros motivos, por:

* Acta;
* AlumnoActa;
* AlumnoActaTraslado;
* ActaPractica;
* AlumnoActaPractica;
* TituloConvocatoriaExamen;
* AlumnoActaConvocatoria;
* Fecha;
* EventoCalendario;
* Recordatorio;
* Desplazamiento;
* Documento;
* ObligacionEconomica;
* Pago;
* ApunteContable;
* incidencia;
* Resultado;
* cambio relacionado con un Recurso;
* regla automática;
* acción manual;
* u otro hecho funcional.

La comunicación deberá mantenerse diferenciada del hecho que la origina.

La eliminación, modificación o fallo de una comunicación no deberá alterar el hecho de dominio comunicado.

### 10.10. Notificacion

Notificacion representa una comunicación generada para informar, advertir o recordar a uno o varios destinatarios sobre una circunstancia relevante. Toda `Notificacion` deberá disponer de exactamente un `Tipo` como `tipoComunicacion` y de exactamente un `Tipo` como `estadoNotificacion`. La primera relación determina la clasificación funcional de la comunicación; la segunda determina su estado general vigente. Ambas responsabilidades permanecen diferenciadas y sus valores no constituyen clases independientes.

Una Notificacion podrá generarse:

* manualmente;
* como consecuencia de un hecho;
* por aproximación de una fecha o plazo;
* por cambio de estado;
* por modificación de información;
* o mediante una regla automática.

La Notificacion deberá poder conservar, cuando resulte necesario:

* motivo;
* contenido;
* Fechas funcionales mediante Fecha y Tipo;
* prioridad;
* origen;
* PlantillaNotificacion utilizada cuando corresponda;
* y demás información común a la comunicación.

La información que pueda variar por destinatario —como canal efectivo, fecha de envío, estado de entrega, lectura, error o reintento— deberá mantenerse en el contexto individual correspondiente.

Por ejemplo, una notificación sobre el cierre del periodo de matrícula de un TituloConvocatoriaExamen deberá obtener dicho plazo de la convocatoria correspondiente y no mantener una fecha independiente contradictoria.

### 10.11. NotificacionDestinatario

Una Notificacion podrá estar dirigida a uno o varios destinatarios cuando el contexto lo requiera.

El destinatario deberá representar a quien corresponde recibir la información.

La identificación del destinatario no deberá asumir que toda Persona dispone necesariamente de Usuario ni que todo Usuario representa necesariamente una Persona.

Cuando el envío dependa de un canal concreto deberán utilizarse los datos de contacto aplicables al destinatario y al contexto.

La relación entre Notificacion y cada destinatario deberá representarse mediante `NotificacionDestinatario` cuando la Notificacion sea materializada para su comunicación.

Conceptualmente:

`Notificacion 1 — 0..* NotificacionDestinatario`

Cada NotificacionDestinatario deberá corresponder a exactamente una Notificacion.

Cuando una Notificacion haya sido materializada para su comunicación efectiva deberá disponer de al menos un NotificacionDestinatario.

Cada NotificacionDestinatario deberá identificar un único destinatario y podrá conservar individualmente:

* canal previsto, clasificado mediante `Tipo` cuando resulte funcionalmente necesario conservarlo;
* canal efectivo;
* destino utilizado;
* estado de comunicación, clasificado mediante `Tipo`;
* resultado de comunicación vigente o consolidado, clasificado mediante `Tipo` cuando resulte aplicable;
* Fechas funcionales mediante Fecha y Tipo;
* lectura cuando el canal permita conocerla;
* confirmación;
* errores;
* número de intentos;
* reintentos;
* observaciones;
* y demás información específica del envío.

Una misma Notificacion podrá producir resultados diferentes para cada destinatario.

Estado y Resultado son nociones funcionales mantenidas en `NotificacionDestinatario`; sus valores concretos deberán clasificarse mediante `Tipo` y no justifican clases independientes. Conceptualmente, cada `NotificacionDestinatario` deberá disponer de exactamente un `Tipo` como estado de comunicación vigente, podrá disponer de cero o un `Tipo` como canal efectivo y podrá disponer de cero o un `Tipo` como resultado de comunicación vigente o consolidado. El canal efectivo puede no estar todavía resuelto al materializar el destinatario o puede no existir un canal válido aplicable; el resultado puede no existir todavía hasta que el procesamiento permita determinarlo. Antes de realizar la comunicación deberá quedar resuelto el canal efectivo aplicable. El estado o Resultado vigente o consolidado no deberá sustituir el histórico funcional necesario para reconstruir intentos, errores, reintentos y Resultados anteriores.

La información individual del envío no deberá almacenarse únicamente en Notificacion cuando pueda variar entre destinatarios.

EventoCalendario y Auditoria podrán aportar información complementaria de planificación o trazabilidad, pero no sustituirán la información funcional mantenida por NotificacionDestinatario.

### 10.12. Canales de comunicación

Las comunicaciones y notificaciones podrán utilizar diferentes canales según las capacidades del sistema y las preferencias o condiciones aplicables.

Entre ellos podrán encontrarse:

* correo electrónico;
* teléfono;
* mensajería;
* notificación interna;
* notificación móvil;
* u otros canales admitidos por el dominio.

Deberán mantenerse diferenciados:

* canal técnicamente disponible;
* canal permitido;
* canal preferente;
* canal excluido;
* canal obligatorio cuando una regla superior así lo determine;
* y canal efectivo finalmente utilizado.

Los canales podrán clasificarse mediante `Tipo` cuando resulte adecuado y no necesiten identidad o comportamiento funcional propio.

La existencia de un canal disponible no implicará que todos los destinatarios puedan utilizarlo.

La selección del canal deberá tener en cuenta los datos de contacto existentes, las preferencias aplicables y las condiciones del contexto.

### 10.13. Recordatorio

Un recordatorio representa la planificación de una acción futura destinada a advertir sobre una fecha, plazo o circunstancia.

Conceptualmente:

`Recordatorio → 0..* Notificacion`

`Notificacion → 0..1 Recordatorio de origen`

cuando una Notificacion haya sido generada a partir de un Recordatorio.

La existencia de una Notificacion no requerirá necesariamente un Recordatorio, ya que podrá originarse directamente por otros hechos o reglas del dominio.

El recordatorio y la Notificacion generada deberán mantenerse conceptualmente diferenciados cuando sea necesario conservar ambos hechos. Cada Recordatorio deberá conservar su origen funcional cuando resulte necesario para interpretar qué se estaba recordando. Dicho origen puede ser heterogéneo y extensible, por lo que no se crea una superclase artificial `Recordable` ni una clase intermedia conceptual específica. Recordatorio podrá disponer de cero o múltiples Fechas funcionales conforme al mecanismo transversal de `Fecha`.

El recordatorio expresa:

`qué debe recordarse y cuándo`

La Notificacion expresa:

`qué comunicación se generó o envió efectivamente`

Un recordatorio podrá generar ninguna, una o varias Notificaciones según las reglas aplicables.

La modificación o cancelación de un recordatorio no deberá eliminar las Notificaciones históricas que ya hayan sido enviadas.

### 10.14. Reglas automáticas de aviso

El sistema podrá disponer de reglas destinadas a generar recordatorios o Notificaciones automáticamente.

Una regla podrá depender, entre otros factores, de:

* proximidad de una fecha;
* vencimiento de un plazo;
* documentación pendiente;
* estado de un AlumnoActa;
* TituloConvocatoriaExamen;
* práctica pendiente;
* pago pendiente;
* resultado académico;
* modificación de planificación;
* o cualquier otro hecho relevante.

Las reglas generales o sus parámetros podrán proceder de Configuracion cuando tengan carácter configurable.

Las reglas o parámetros configurables deberán resolverse mediante la Configuracion asignada a la Empresa y, cuando esta sea específica y no defina un valor necesario, mediante la Configuracion general `1` conforme a la regla de fallback establecida.

La regla automática deberá mantenerse diferenciada de las Notificaciones concretas que genere.

El mecanismo que represente las reglas automáticas deberá mantenerse conceptualmente diferenciado de los Recordatorios y Notificaciones concretos que produzca.

`DOM-003` no determina por sí mismo que dichas reglas deban constituir una clase independiente mientras no se consoliden identidad, relaciones e información propia suficientes.

### 10.15. Preferencias y restricciones de comunicación

Cuando el dominio lo permita, una Persona podrá indicar preferencias o restricciones relativas a los medios por los que desea recibir las distintas clases de comunicación.

Conceptualmente:

`Persona 1 — 0..1 PreferenciaComunicacion`

PreferenciaComunicacion representa el conjunto personal de reglas y particularizaciones de comunicación de la Persona. No deberán crearse múltiples instancias únicamente para representar combinaciones distintas de Tipo de comunicación y canal.

Su contenido podrá organizar preferencias por clasificación de comunicación mediante `Tipo` y utilizar igualmente `Tipo` para identificar los canales correspondientes. Podrá conservar canales permitidos, preferentes o excluidos, horarios, prioridades, aceptación o rechazo de comunicaciones opcionales y demás condiciones personales aplicables.

La ausencia de PreferenciaComunicacion, o de una particularización personal aplicable a una clasificación o condición concreta, implicará utilizar los valores efectivos procedentes de Configuracion de la Empresa responsable. La Configuracion efectiva deberá resolverse mediante la Configuracion asignada a la Empresa y el fallback a la Configuracion general `1` cuando corresponda.

Cuando se materialice inicialmente PreferenciaComunicacion para una Persona, podrá inicializarse a partir de los valores de la Configuracion efectiva de la Empresa. Después podrá ser modificada por la propia Persona o por un Usuario autorizado, incluido el Gestor o quien esté autorizado para crear o mantener su registro.

No será necesario materializar en la Persona aquellos valores que coincidan con los valores por defecto de Empresa. Podrán conservarse únicamente las particularizaciones personales necesarias y resolver los valores ausentes mediante Configuracion. Esta regla permite evitar duplicación innecesaria y no altera el significado conceptual de PreferenciaComunicacion.

La Configuracion de Empresa deberá poder establecer, cuando el ámbito sea configurable:

* si la comunicación automática está habilitada o deshabilitada;
* qué canales se encuentran habilitados para una clasificación de comunicación;
* si existe uno o varios canales utilizables;
* sus valores o prioridades por defecto;
* y demás condiciones generales admitidas.

Una preferencia personal prevalecerá sobre el valor por defecto de Empresa cuando exista y resulte aplicable, pero no podrá habilitar por sí sola un canal o funcionalidad que la Configuracion efectiva haya deshabilitado ni contradecir una obligación normativa, administrativa o funcional superior.

La existencia de una dirección de Email, Telefono u otro dato de contacto no implicará por sí sola autorización para utilizar dicho medio.

Cuando una Persona haya excluido un canal, este no deberá utilizarse salvo que una obligación superior o una regla aplicable permita o exija expresamente su utilización.

La modificación de las preferencias afectará a comunicaciones futuras y no deberá reinterpretar las comunicaciones históricas ya realizadas.

PreferenciaComunicacion deberá mantenerse diferenciada de Configuracion, PlantillaNotificacion, Notificacion, NotificacionDestinatario y los datos de contacto. La decisión de utilizar JSON u otra estructura compacta pertenece al diseño lógico o físico y no obliga a crear asociaciones UML estructurales independientes entre PreferenciaComunicacion y cada Tipo contenido en dicha estructura.

### 10.16. Selección del canal efectivo

Antes de realizar la comunicación deberá quedar resuelto el canal efectivo aplicable a cada NotificacionDestinatario. La generación de una Notificacion y la materialización de sus destinatarios podrán preceder a esa resolución; cuando el canal no esté todavía resuelto o no exista un canal válido aplicable, esa ausencia deberá mantenerse diferenciada del estado individual y del resultado de comunicación, conforme a §10.11. La generación no equivale a envío.

La resolución seguirá, cuando corresponda, este criterio:

1. determinar la Configuracion efectiva de la Empresa responsable y comprobar si la comunicación automática y los canales correspondientes están habilitados;
2. aplicar la PreferenciaComunicacion de la Persona cuando exista una particularización personal aplicable;
3. cuando no exista preferencia personal aplicable, utilizar el valor correspondiente de la Configuracion efectiva;
4. comprobar disponibilidad técnica y existencia de un destino de contacto válido;
5. respetar restricciones y obligaciones normativas, administrativas o funcionales superiores;
6. determinar finalmente el canal efectivo.

La preferencia personal no convierte en disponible un canal técnicamente inexistente ni habilita una funcionalidad deshabilitada por Configuracion. Del mismo modo, la Configuracion de Empresa no podrá utilizarse para incumplir una obligación superior.

Cuando ningún canal permitido resulte disponible, el sistema deberá poder identificar la situación para su tratamiento conforme a las reglas aplicables.

La selección del canal efectivo deberá poder conservarse cuando resulte necesaria para la trazabilidad de la comunicación.

La previsión y la ejecución deberán mantenerse diferenciadas. `Notificacion` no dispondrá de un canal común estructural, porque una misma comunicación puede resolverse de forma diferente para cada destinatario. Cuando resulte necesario conservar una previsión individual, `NotificacionDestinatario` podrá relacionarse con cero o un `Tipo` como canal previsto. De forma independiente, podrá relacionarse con cero o un `Tipo` como canal efectivo.

Cada `PlantillaNotificacion` deberá disponer de exactamente un `Tipo` como `tipoComunicacion` y podrá disponer de cero o un canal sugerido clasificado mediante `Tipo` como `canalSugerido`. Esta sugerencia será una entrada reutilizable para la resolución y no obligará a que el canal previsto o efectivo coincida con ella. Cuando una Notificacion se genere desde una PlantillaNotificacion, ambas clasificaciones de comunicación deberán ser compatibles y normalmente coincidir, sin reinterpretar retrospectivamente la Notificacion si la Plantilla cambia después.
---

### 10.17. Gestión documental y acreditación mediante evidencia

D14 cierra la representación conceptual del ámbito `Clases::Transversales::GestionDocumental` mediante las clases `Documento`, `Enlace`, `Acreditacion` y `AcreditacionEvidencia`.

#### Estructura funcional

Conceptualmente:

`Tipo 1 — 0..* Documento` (`tipoDocumento`)

`Tipo 1 — 0..* Enlace` (`tipoEnlace`)

`Tipo 1 — 0..* Acreditacion` (`resultadoAcreditacion`)

`Tipo 1 — 0..* AcreditacionEvidencia` (`funcionEvidencia`)

`Acreditacion 1 — 0..* AcreditacionEvidencia`

Cada `AcreditacionEvidencia` pertenece exactamente a una `Acreditacion` y representa la participación de exactamente una evidencia concreta cuando dicha participación existe. La evidencia referenciada podrá ser `Documento`, Resultado, participación, antecedente interno, reconocimiento, cumplimiento histórico u otro concepto admitido. No se crea una superclase genérica `Evidencia`.

`Documento` y `Acreditacion` podrán conservar cero o múltiples `Fecha` funcionales mediante el mecanismo temporal transversal de DC-018. Sus Fechas son independientes y no deberán heredarse ni inferirse automáticamente entre sí.

`Documento` mantiene una relación transversal con elementos asociados o contextos heterogéneos. Una misma identidad documental podrá utilizarse en varios contextos sin duplicarse. La representación física de dicha relación continúa aplazada a persistencia.

`Enlace` mantiene exactamente un elemento asociado por instancia y cada elemento asociado podrá disponer de cero o múltiples Enlaces. El elemento asociado podrá ser heterogéneo y no se crea una superclase `Enlazable`.

#### Fronteras conceptuales

`Documento` conserva identidad y significado documental; `Enlace` localiza un recurso; `AcreditacionEvidencia` conserva la utilización de una evidencia en una comprobación; y `Acreditacion` conserva la conclusión contextual e histórica de dicha comprobación.

No se establece una asociación estructural universal `Acreditacion—CumplimientoRequisito`. La acreditación podrá formar parte del fundamento utilizado por un proceso asociado, pero no ejecuta ni sustituye la decisión funcional correspondiente. La revisión compatible 1.28 corrige la representación del vínculo de fundamento a `Reconocimiento 0..1 — 0..1 CumplimientoRequisito`: el cumplimiento puede resultar de acreditación directa sin reconocimiento y una decisión puede no producir cumplimiento. Se conserva la separación funcional de D7 y D14.

No se crean `Documentable`, `Enlazable`, `Evidencia`, `DocumentoContexto`, `VersionDocumento`, `DocumentoOficial`, `VersionEnlace`, `ResultadoAcreditacion`, `EstadoAcreditacion`, `FuncionEvidencia`, `TipoDocumento` ni `TipoEnlace` como clases independientes.

La representación técnica de rutas, URLs, almacenamiento, referencias heterogéneas, claves e índices queda aplazada al modelo de datos y diseño técnico.

---

### Identidad documental, evidencia y conservación

El dato localizacion de Enlace representa la referencia funcional ya exigida por RF-DOC-009/013 y CU-057/083, sin protocolo, estructura de ruta/URI o proveedor universales. Documento conserva identidad/referencia, procedencia/emisor contextuales y cero o múltiples Fechas funcionales; no queda identificado por su soporte ni se obliga fichero digital o caducidad. Acreditacion conserva objeto/contexto, condiciones, fuentes, criterio, fundamento y alcance de su resultado, incluidos pendientes o indeterminados; AcreditacionEvidencia conserva la utilización de una evidencia y la información pertinente efectivamente utilizada. No función probatoria por mera disponibilidad o función de Tipo.

El perfil precisa únicamente atributos y contratos: las referencias funcionales textuales no implementan los vínculos heterogéneos, su integridad, identidad, navegación o recuperación histórica. Documento–contextos conserva multiplicidad múltiple; Enlace tiene exactamente un elemento asociado; una participación probatoria refiere una evidencia y una Acreditacion. Resolver mecanismo de referencia y admisión por contexto, objeto/contexto comprobado e histórico recuperable de condiciones, conclusiones y evidencia antes de operaciones dependientes. No cierre por arrastre de las referencias heterogéneas de DC-004 ni nueva asociación universal Acreditacion–CumplimientoRequisito.

El resultado único vigente debe mantener explicable su evolución; no borrar conclusiones previas, copiar forzosamente todo recurso externo o tratar Auditoria/timestamps como histórico funcional. Enlace no recibe fechas propias universales ni enlaces a sí mismo por analogía. Los documentos externos no se modifican y el cambio externo con el mismo enlace no exige actuación por ese solo motivo. RF-DOC-014/RN-DOC-018 continúan retirados; el perfil no introduce mantenimiento de datos de Documento, versionado o CU nuevos.

## 11. Economía, pagos y retribuciones

El dominio deberá permitir representar los hechos económicos relevantes derivados de la organización y participación en Actas, prácticas, exámenes, recursos y demás actividades.

Deberán mantenerse conceptualmente diferenciados:

* obligación económica;
* ApunteContable;
* Pago;
* cobro;
* tasa oficial;
* precio establecido para participar en un Acta;
* devolución;
* ajuste;
* retribución;
* coste;
* y ApunteCausante.

La existencia de un ApunteContable no deberá implicar automáticamente que la obligación asociada haya sido totalmente satisfecha, cobrada o liquidada.

Del mismo modo, un Pago podrá satisfacer total o parcialmente una ObligacionEconomica.

### 11.1. Obligaciones económicas del AlumnoActa

Un AlumnoActa podrá disponer de cero o múltiples obligaciones económicas relacionadas con su participación en el Acta. Una ObligacionEconomica podrá pertenecer al contexto económico de cero o un AlumnoActa, permitiendo conservar obligaciones originadas en otros contextos del dominio.

Conceptualmente:

`AlumnoActa 0..1 — 0..* ObligacionEconomica`

Cada ObligacionEconomica correspondiente a la participación académica deberá pertenecer exactamente a un AlumnoActa.

La relación anterior corresponde a las obligaciones económicas derivadas de AlumnoActa y no impide la existencia de ObligacionEconomica originada en otros contextos del dominio cuando estos se definan.

Estas obligaciones podrán corresponder, entre otros conceptos, a:

* precio del curso;
* prácticas;
* actividades adicionales;
* documentación;
* material;
* servicios;
* tasas;
* exámenes;
* u otros conceptos admitidos.

La ObligacionEconomica deberá mantenerse conceptualmente separada de los Pagos, compensaciones, devoluciones y demás hechos que puedan modificar su situación.

Una obligación podrá:

* estar pendiente;
* satisfacerse mediante un único Pago;
* satisfacerse mediante varios Pagos;
* ser objeto de ajuste;
* reducirse;
* compensarse;
* quedar parcialmente satisfecha;
* quedar totalmente satisfecha;
* o quedar anulada conforme a las reglas aplicables.

Los importes previamente satisfechos podrán ser objeto de devolución total o parcial cuando corresponda, sin eliminar la obligación ni los Pagos históricos que expliquen la operación.

La situación económica del AlumnoActa deberá mantenerse diferenciada de su situación académica final.

### 11.2. Precio del curso y tasa oficial

El precio establecido para participar en un Acta deberá mantenerse conceptualmente diferenciado de las tasas oficiales exigidas por una administración u organismo competente.

El precio del curso corresponde a una obligación económica derivada de los servicios o actividades gestionados dentro del contexto del Acta.

La tasa oficial corresponde a una obligación administrativa cuyo destinatario económico es la administración u organismo competente.

El obligado al pago podrá ser el AlumnoActa o la Persona correspondiente según la naturaleza de la obligación, aunque materialmente el Pago pueda realizarse por diferentes vías.

La tasa oficial no deberá considerarse automáticamente:

* ingreso de la Empresa;
* ingreso del Centro;
* ingreso del Instructor;
* pago realizado mediante el Sistema;
* ni movimiento de tesorería de la organización.

El dominio deberá poder conocer, cuando resulte necesario, que la tasa ha sido satisfecha aunque el pago se haya efectuado completamente fuera del sistema.

**Reglas relacionadas:** RN-ECO-003, RN-ECO-004, RN-ECO-005.

### 11.3. Vías de pago de una tasa oficial

Una tasa oficial podrá satisfacerse mediante distintas vías permitidas por el procedimiento correspondiente.

El pago podrá realizarlo, entre otras posibilidades:

* directamente la Persona obligada ante la administración u organismo competente;
* el Centro por cuenta del Alumno;
* un Instructor por cuenta del Alumno cuando dicha actuación resulte permitida;
* la Empresa por cuenta del Alumno;
* u otro tercero autorizado.

El pago realizado directamente por el Alumno o por un tercero ante el organismo competente podrá producirse completamente fuera del Sistema.

La ausencia de un movimiento monetario gestionado por el Sistema no deberá interpretarse como ausencia de pago de la tasa.

Deberán diferenciarse conceptualmente:

* el obligado económico;
* la persona o entidad que realiza materialmente el pago;
* el destinatario del pago;
* y la evidencia de que la obligación ha sido satisfecha.

Cuando la Empresa, Centro o Instructor gestione el pago por cuenta del Alumno podrán existir movimientos económicos adicionales necesarios para representar la entrega, anticipo, compensación o liquidación correspondiente.

Dichos movimientos deberán mantenerse diferenciados de la tasa oficial propiamente dicha.

La realización material del pago por un tercero no deberá modificar por sí sola quién es el obligado económico respecto de la tasa.

### 11.4. Acreditación del pago de una tasa

Cuando una tasa oficial haya sido satisfecha fuera del Sistema, el sistema deberá poder registrar o acreditar su cumplimiento sin necesidad de reproducir como movimiento interno la operación bancaria o administrativa externa.

La acreditación podrá proceder, cuando corresponda, de:

* justificante aportado por el Alumno;
* Documento emitido por la administración;
* referencia de pago;
* comprobación realizada por Centro, Instructor o Empresa;
* información comunicada por el organismo competente;
* u otro medio válido.

Deberá diferenciarse entre:

* la obligación de pago;
* el pago material realizado;
* el justificante o evidencia;
* y la validación de que la tasa se considera satisfecha.

Sistema podrá conocer que una tasa está pagada aunque no haya intervenido en la transacción económica.

Cuando el sistema conserve únicamente la acreditación del pago externo, no deberá generarse artificialmente un movimiento de caja de Empresa, Centro o Instructor.

La documentación utilizada para acreditar el pago deberá poder relacionarse con la obligación correspondiente cuando resulte necesaria para su trazabilidad.

### 11.5. Pago

Pago representa el hecho de que una cantidad ha sido entregada para satisfacer total o parcialmente una obligación económica.

El pago podrá haberse realizado:

* dentro de un circuito económico gestionado por la organización;
* o externamente, cuando Sistema únicamente necesite conservar su referencia o acreditación.

Un Pago podrá relacionarse con cero, una o varias obligaciones mediante PagoObligacion. Cuando exista dicha aplicación, deberá poder determinarse qué parte del Pago satisface cada ObligacionEconomica. La existencia de un Pago no requerirá necesariamente una ObligacionEconomica previa cuando el recorrido económico real o un acuerdo de gestión admitido permita registrar el Pago de forma independiente.

Cuando el sistema no gestione directamente la transacción, podrá conservar únicamente la información funcional necesaria para acreditar el pago.

No deberá presumirse que todo Pago registrado produce un movimiento de tesorería para la Empresa.

Cuando corresponda podrán conservarse:

* importe;
* Fechas funcionales mediante Fecha y Tipo;
* medio de pago;
* obligado;
* pagador efectivo;
* destinatario;
* referencia;
* justificante;
* estado de validación;
* observaciones;
* y demás información necesaria.

### 11.5.1. Aplicación de Pago a ObligacionEconomica

La relación entre Pago y ObligacionEconomica deberá permitir representar qué parte de un Pago satisface una obligación determinada.

Conceptualmente:

`Pago 1 — 0..* PagoObligacion`

`ObligacionEconomica 1 — 0..* PagoObligacion`

Cada PagoObligacion deberá relacionar exactamente un Pago con exactamente una ObligacionEconomica.

PagoObligacion podrá conservar, cuando corresponda:

* importe aplicado;
* Fechas funcionales mediante Fecha y Tipo;
* Estado;
* observaciones;
* y demás información necesaria para interpretar la aplicación.

Un mismo Pago podrá no aplicarse todavía a ninguna ObligacionEconomica o podrá aplicarse a una o varias ObligacionEconomica.

Una misma ObligacionEconomica podrá satisfacerse mediante varios Pagos.

La suma de los importes aplicados deberá respetar las reglas económicas correspondientes.

La existencia de PagoObligacion no sustituirá al Pago ni a la ObligacionEconomica.

### 11.6. ApunteContable

`ApunteContable` representa un movimiento económico registrado dentro del ámbito contable interno del Sistema.

Podrán existir ApuntesContables correspondientes, entre otros, a:

* cargos;
* ingresos;
* cobros;
* pagos;
* gastos;
* devoluciones;
* ajustes;
* compensaciones;
* anticipos;
* liquidaciones;
* retribuciones;
* mantenimiento;
* desplazamientos;
* estancias;
* utilización de recursos;
* u otros hechos económicos internos relevantes.

La existencia de un Pago no implicará necesariamente la existencia de un ApunteContable.

Cuando un Pago se produzca completamente fuera del Sistema y no afecte a la economía interna de Empresa, Centro, Instructor u otro elemento gestionado por el sistema, podrá conservarse únicamente el Pago o su acreditación.

En particular, una tasa oficial pagada directamente por el Alumno al organismo competente no deberá generar por sí sola un ApunteContable.

La incorporación o participación de AlumnoActa podrá generar una o varias ObligacionEconomica cuando correspondan.

Los pagos totales o parciales realizados respecto de dicha obligación podrán generar los ApuntesContables correspondientes cuando formen parte del circuito económico interno.

Un ApunteContable deberá conservar su naturaleza, importe, Fechas funcionales mediante Fecha y Tipo, finalidad y demás información necesaria. La naturaleza del apunte y su concepto económico deberán poder clasificarse independientemente mediante `Tipo`, sin convertir sus valores en clases independientes. El ApunteContable podrá incorporarse como consecuencia de un hecho funcional conocido por el Sistema o mediante registro manual autorizado; ambos recorridos representan la misma clase conceptual.

Las correcciones no deberán modificar retroactivamente un ApunteContable histórico.

Deberán realizarse mediante nuevos ApuntesContables, ajustes, devoluciones o mecanismos equivalentes que mantengan la trazabilidad.

### 11.7. ApunteCausante

`ApunteCausante` representa la relación contextual y de trazabilidad entre un ApunteContable y un elemento o participación del dominio que explica su origen, finalidad, imputación o contexto económico relevante.

Conceptualmente:

`ApunteContable 1 — 1..* ApunteCausante`

Cada ApunteCausante deberá corresponder exactamente a un ApunteContable.

Un mismo ApunteContable podrá disponer de varios ApunteCausante.

Entre los posibles causantes podrán encontrarse:

* AlumnoActa;
* Acta;
* ActaInstructor;
* AlumnoActaInstructor;
* ActaPractica;
* ActaPracticaInstructor;
* ActaBuque;
* Buque;
* Empresa;
* Centro;
* TituloConvocatoriaExamen;
* AlumnoActaConvocatoria;
* Desplazamiento;
* Vehiculo;
* Remolque;
* Documento;
* ObligacionEconomica;
* Pago;
* hechos de mantenimiento;
* estancias;
* u otros conceptos económicamente relevantes.

Todo ApunteContable deberá disponer de al menos un ApunteCausante.

Cuando existan varios causantes, exactamente uno deberá poder identificarse como causante principal.

Los restantes podrán conservarse como causantes secundarios, imputaciones, recursos, contextos organizativos u otras funciones económicamente significativas clasificadas mediante `Tipo`. Cada ApunteCausante deberá disponer de una clasificación funcional principal mediante `Tipo`; podrá conservar además un motivo clasificado mediante `Tipo` cuando resulte necesario.

La existencia de varios causantes no deberá provocar la duplicación artificial del ApunteContable.

Ejemplo conceptual:

`ApunteContable → ActaBuque (principal)`

`ApunteContable → ActaPractica (secundario)`

`ApunteContable → Acta (secundario)`

La referencia conceptual de ApunteCausante podrá dirigirse a conceptos de distinta naturaleza.

La representación técnica de dicha heterogeneidad deberá determinarse en el diseño de datos, pudiendo utilizar asociaciones específicas, polimorfismo u otro mecanismo que preserve las restricciones e integridad requeridas.

La existencia de esta relación conceptual no determina por sí sola el uso de persistencia polimórfica.

### 11.7.1. Clasificación, trazabilidad directa y temporalidad económica

`Tipo` constituye el mecanismo común para clasificar dimensiones económicas variables sin crear clases independientes. Deberán mantenerse diferenciadas, cuando resulten aplicables, la naturaleza y el concepto económico de `ApunteContable`, la función y el motivo de `ApunteCausante`, la forma de pago y el estado de validación de `Pago`, el estado vigente de `ObligacionEconomica` y el estado de aplicación de `PagoObligacion`. Estas dimensiones no deberán fusionarse entre sí.

La forma de pago corresponderá funcionalmente a `Pago`; no deberá trasladarse automáticamente a `ApunteContable`. El estado de validación de un Pago, el estado de una obligación y el Estado económico agregado de un AlumnoActa representan responsabilidades diferentes. Los estados vigentes clasificados mediante `Tipo` no sustituirán los hechos históricos que permiten justificarlos o reconstruir su evolución.

La existencia de una ruta indirecta entre un `ApunteContable` y un elemento del dominio no impedirá conservar una relación económica directa mediante `ApunteCausante` cuando resulte necesaria para trazabilidad, imputación, consulta, agregación o análisis económico. La multiplicidad de causantes no supondrá duplicar el ApunteContable.

Cada hecho económico conservará sus propias Fechas funcionales cuando resulten necesarias. La Fecha de una `ObligacionEconomica`, `Pago`, `PagoObligacion` o `ApunteContable` no se heredará ni inferirá automáticamente de otro hecho relacionado; cada Fecha conservará su significado mediante `Tipo` conforme al mecanismo temporal transversal.

La situación económica agregada de un `Acta` deberá poder determinarse a partir del detalle económico de sus `AlumnoActa` y de los restantes hechos económicos aplicables, permitiendo conocer importes que correspondía cobrar, importes satisfechos y posibles desfases, con descenso al detalle que los explica. La rentabilidad del Acta constituye un análisis diferente de su situación de cobro y deberá poder determinarse mediante los ingresos, costes, gastos, ajustes y demás ApuntesContables directamente imputables mediante `ApunteCausante`. La rentabilidad no requiere una clase conceptual independiente.

La evolución económica deberá conservarse históricamente mediante hechos económicos trazables, evitando que los valores vigentes destruyan la información necesaria para reconstruir situaciones anteriores.

### 11.8. Retribución del Instructor

La participación de un Instructor podrá generar una retribución económica.

La retribución deberá poder relacionarse con la participación o trabajo que la justifica.

Podrá derivarse, entre otros contextos, de:

* participación general en un Acta;
* participación en una Practica;
* atención individual de un AlumnoActa;
* evaluación;
* coordinación;
* planificación;
* actividad administrativa;
* u otro trabajo realizado.

La retribución no deberá presumirse únicamente por la existencia de Instructor ni por su asociación general con una Empresa.

Deberá existir un contexto funcional que permita justificarla.

Una misma participación podrá dar lugar a una o varias consecuencias retributivas cuando las condiciones económicas aplicables así lo requieran.

### 11.9. Retribución y participación contextual

La retribución deberá mantenerse conceptualmente diferenciada de la relación de participación que la origina.

Por ejemplo:

* ActaInstructor expresa la participación del Instructor en el Acta;
* AlumnoActaInstructor expresa su participación respecto de un AlumnoActa;
* ActaPracticaInstructor expresa su participación en un ActaPractica concreta;
* la consecuencia económica correspondiente expresa el derecho, obligación o importe derivado de dicha participación;
* y ApunteContable representa el movimiento económico interno cuando dicha consecuencia deba incorporarse al circuito contable del Sistema.

La información económica no deberá incorporarse obligatoriamente como atributo directo de todas las relaciones de participación.

Cuando una participación origine una consecuencia económica, deberá poder conservarse la relación con el hecho funcional que la justifica.

Cuando además exista un ApunteContable, deberá poder relacionarse con dicha participación mediante ApunteCausante.

Esto permitirá que una misma clase de participación pueda existir tanto con consecuencia económica como sin ella.

### 11.10. Configuración económica

La Configuracion aplicable a una Empresa podrá proporcionar valores económicos predeterminados cuando dichos valores sean reutilizables.

Podrán incluir, entre otros:

* precios habituales;
* importes por actividad;
* retribuciones orientativas;
* parámetros de cálculo;
* fórmulas o criterios configurables permitidos por las reglas de negocio;
* condiciones de pago configurables;
* parámetros temporales o de plazo configurables;
* u otros valores económicos permitidos.

Configuracion no deberá utilizarse para modificar o sustituir reglas económicas obligatorias del dominio.

Los valores configurados representarán valores generales o predeterminados.

No deberán sustituir los importes finalmente aplicados cuando un Acta, participación o `ApunteContable` requiera conservar su propio valor histórico.

Cuando la Configuracion asignada sea específica, sus valores definidos deberán prevalecer y los valores ausentes deberán resolverse mediante la Configuracion general `1`.

### 11.11. Condiciones económicas previstas en Plantilla de Acta

Una Plantilla de Acta podrá contener valores económicos previstos para facilitar la creación de futuras Actas.

Podrán incluirse, cuando corresponda:

* precio previsto;
* conceptos habituales;
* condiciones de pago;
* retribuciones previstas;
* costes de recursos;
* u otros valores reutilizables.

Dichos valores deberán interpretarse como preparación o propuesta.

Al crear un Acta podrán:

* aceptarse;
* modificarse;
* eliminarse;
* o completarse

dentro de las reglas aplicables.

Los cambios realizados sobre los valores económicos de la plantilla no deberán modificar las Actas ya creadas.

### 11.12. Efectos económicos del traslado de Acta

El traslado de un AlumnoActa desde un Acta hacia otra podrá producir consecuencias económicas.

El Acta de origen deberá conservar sus hechos económicos históricos.

No deberán trasladarse o eliminarse automáticamente los hechos económicos anteriores como si hubieran ocurrido en el Acta de destino.

Cuando corresponda podrán generarse:

* compensaciones;
* devoluciones;
* nuevas ObligacionEconomica;
* diferencias de precio;
* ajustes;
* Pagos;
* ApuntesContables cuando exista movimiento económico interno;
* u otros hechos económicos de regularización.

La relación entre los hechos económicos de origen y las consecuencias económicas del traslado deberá conservarse cuando sea necesaria para su trazabilidad.

Cuando exista AlumnoActaTraslado, los hechos económicos derivados específicamente del proceso de traslado deberán poder mantener relación trazable con dicho AlumnoActaTraslado mediante los causantes correspondientes.

### 11.13. Efectos económicos del cambio de titulación

Un cambio de titulación podrá modificar las ObligacionEconomica aplicables al AlumnoActa o generar nuevas obligaciones en el contexto resultante.

Cuando el nuevo Título o la nueva Acta dispongan de condiciones económicas diferentes deberán poder determinarse:

* importes ya satisfechos;
* conceptos aprovechables;
* nuevos conceptos;
* diferencias;
* devoluciones;
* compensaciones;
* y demás ajustes necesarios.

El cambio de titulación no deberá modificar retroactivamente los hechos económicos correspondientes al proceso anterior.

Los hechos económicos necesarios deberán representar la transición económica de forma trazable.

### 11.14. Devoluciones, compensaciones y ajustes

Las correcciones económicas deberán conservarse mediante hechos económicos trazables.

Una devolución no deberá eliminar el pago original.

Una compensación no deberá modificar retrospectivamente la obligación que la originó.

Un ajuste deberá permitir determinar:

* hecho original;
* causa del ajuste;
* importe;
* Fechas funcionales mediante Fecha y Tipo;
* efecto económico producido;
* y, cuando corresponda, Usuario o proceso que lo realizó.

El histórico económico deberá permitir reconstruir cómo se llegó a la situación económica actual.

### 11.14.1. Rectificación económica y efectos por destino — definición para ampliación UML

* **RectificacionEconomica** representa el episodio nuevo de ajuste, devolución realizada o compensación, con identidad propia, fundamento, magnitudes y Fechas exigibles, participantes, antecedentes y regla aplicada. No reemplaza el Pago, la obligación, la aplicación o el apunte anteriores.
* **RectificacionEconomicaEfecto** representa una consecuencia determinada de esa rectificación sobre un destino económico concreto y una dimensión, con sentido, magnitud o condición y alcance suficientes para interpretar el cambio.

Una rectificación válida dispone de uno o más efectos; cada efecto pertenece exactamente a una rectificación y afecta exactamente a un destino admitido conforme a su dimensión: ObligacionEconomica, Pago, PagoObligacion o ApunteContable. Varios efectos pueden referirse al mismo destino si dimensión, parte o episodio los distinguen; no se impone unicidad universal por pareja. Las relaciones con antecedentes pueden comprender varios hechos pertinentes y rectificaciones anteriores, conservando identidades y evitando ciclos causales.

Las consecuencias sobre exigencia/satisfacción de una obligación, disponibilidad/aplicación de un Pago y contabilidad interna se mantienen separadas. No se generan efectos en todas las dimensiones por defecto ni se interpreta un efecto desconocido como cero. El importe del episodio y sus efectos no constituyen cantidades independientes que deban sumarse entre sí.

En la unidad de registro de CU-027–029, la rectificación se corresponde con cero o un ApunteContable del mismo hecho: obligatorio para el ajuste interno y condicionado por el circuito en devolución/compensación. Una rectificación externa sin apunte conserva identidad y efectos; el apunte original afectado no se reutiliza como nuevo movimiento. Un apunte correspondiente no se comparte entre rectificaciones independientes para evitar conservarlas. Operaciones con varios movimientos independientes requieren contrato propio fuera de esta unidad.

Estos conceptos no son superclases de los hechos actuales ni una clase por modalidad. Sus perfiles UML están construidos y contrastados en DC-027 §13.17 y guía §18; cierre material/formal en DC-027 §13.19 y catálogo en DOM-004 §52. La representación técnica ejecutable de referencias/antecedentes sigue pendiente. Definición responsable en DC-027 §13.8.6. No se fijan tablas, FK, algoritmos, signos físicos o códigos de Tipo en esta definición. Las correcciones posteriores conservan nuevos episodios y sus efectos sin sobrescritura; Auditoria no sustituye esos hechos funcionales.

**Destinos del perfil Consolidado.** Cuatro asociaciones opcionales desde RectificacionEconomicaEfecto hacia ObligacionEconomica, Pago, PagoObligacion y ApunteContable, con restricción conjunta de exactamente un destino. Exigencia/satisfacción sólo sobre obligación; disponibilidad sobre Pago; aplicación sobre PagoObligacion e incidencia contable sobre ApunteContable. Modalidad, dimensión y sentido se clasifican separadamente mediante Tipo. La autorrelación de antecedentes de rectificación admite varios episodios anteriores/posteriores sin ciclos; las restantes referencias necesarias se conservan con su responsabilidad propia.

### 11.15. Estado económico del AlumnoActa

El Estado económico de un AlumnoActa deberá poder determinarse a partir de sus ObligacionEconomica, Pagos acreditados, devoluciones, ajustes, compensaciones y demás hechos económicos aplicables, con independencia de que todos ellos hayan generado o no ApuntesContables internos.

El Estado podrá expresar situaciones como:

* sin obligaciones pendientes;
* pendiente de pago;
* parcialmente pagado;
* pagado;
* con devolución pendiente;
* con saldo a favor;
* con ajuste pendiente;
* u otras situaciones admitidas.

Los valores concretos podrán clasificarse mediante `Tipo` cuando resulte adecuado.

El Estado económico deberá derivarse de los hechos económicos correspondientes y no deberá sustituirlos como fuente histórica.

### 11.16. Separación entre economía y situación académica

La situación económica y la situación académica deberán mantenerse conceptualmente diferenciadas.

El impago de una obligación podrá tener consecuencias académicas o administrativas únicamente cuando una regla específica establezca dicha dependencia.

Del mismo modo, la superación académica de una actividad no implicará automáticamente que todas las obligaciones económicas hayan sido satisfechas.

Las dependencias entre ambos ámbitos deberán expresarse mediante reglas explícitas y no inferirse de su mera coexistencia dentro de AlumnoActa.

---

## 12. Configuracion, clasificación, seguridad y auditoría

Catálogo funcional de códigos, padres y usos: [DOM-004](DOM-004-Catalogo-Funcional-Tipo-y-Elementos-Asociados.md).


El dominio deberá permitir representar:

* Configuracion asignada, Configuracion general y Configuracion específica;
* clasificaciones extensibles;
* identidad de acceso;
* autorización mediante Rol;
* permisos;
* trazabilidad;
* y Auditoria.

Estos conceptos deberán mantenerse diferenciados entre sí.

En particular:

* Configuracion no sustituirá reglas de negocio;
* Tipo no sustituirá conceptos que requieran identidad propia;
* Usuario no sustituirá Persona;
* Rol no deberá utilizarse como sinónimo de función contextual;
* y Auditoria no sustituirá el histórico funcional del dominio.

### Habilitación funcional mediante Configuracion

Determinadas funcionalidades podrán definirse expresamente como configurables cuando su utilización dependa de decisiones organizativas permitidas.

En estos casos, la configuración efectiva de una Empresa podrá determinar si la funcionalidad se encuentra habilitada o deshabilitada.

La habilitación funcional constituye un valor procedente de Configuracion.

La Empresa puede elegir qué funcionalidades opcionales utiliza; Auditoria admite elección inicial de no uso, con la administración y transición posterior propias de §12.15. La disponibilidad se comprueba al ofrecer y ejecutar la actuación, no sólo al mostrar una pantalla. No elimina los hechos históricos ni la trazabilidad funcional que cada ámbito conserva.

No deberá modelarse por defecto como:

* una relación adicional Empresa–funcionalidad;
* una segunda Configuracion;
* un Rol;
* un Permiso;
* ni un Estado del concepto afectado.

La deshabilitación deberá afectar únicamente a actuaciones futuras pertenecientes al ámbito configurable correspondiente.

No deberá eliminar ni reinterpretar hechos históricos producidos mientras la funcionalidad estuviera habilitada.

La posibilidad de deshabilitación deberá encontrarse expresamente admitida por las reglas del ámbito funcional correspondiente.

### 12.1. Configuracion general

La Configuracion identificada mediante el código `1` constituye la Configuracion general del sistema.

Esta Configuracion deberá contener los valores generales utilizados directamente por las Empresas que la tengan asignada y como fallback para las Configuraciones específicas que no definan un valor necesario.

La Configuracion general representa valores predeterminados, comunes o de referencia, no hechos efectivos ni relaciones funcionales ya materializadas.

Los valores definidos en ella podrán afectar, entre otros aspectos, a:

* recursos predeterminados;
* Instructor principal;
* Centro habitual;
* parámetros económicos;
* comunicación;
* planificación;
* documentación;
* comportamiento organizativo;
* y otros valores cuya variación esté permitida.

Configuracion centraliza los valores fijos, por defecto y variables que sean configurables en todo el proyecto, incluida la precisión de cálculo, factores/porcentajes de referencia y disponibilidad funcional. Los procesos obtienen el valor efectivo del perfil, sin mantener otra definición editable o un literal de negocio contradictorio. Definición, tipo, editabilidad y condiciones de cada clave tienen como fuente responsable DC-002 §§14.2.1/14.3.

La existencia de un valor general no implicará que dicho valor deba materializarse automáticamente en todas las Actas o Plantillas de Acta.

Entre los valores configurables se incluye el Rol por defecto de Usuario. Su asignación inicial y su garantía en las bajas se rigen por RN-SEG-002 y §12.9; el valor de referencia no sustituye al hecho UsuarioRol. No se añade una relación directa Usuario–Rol ni se alteran las multiplicidades consolidadas.

**Valores por defecto de Configuracion — precisión terminológica:** Configuracion conserva los valores por defecto definidos para los distintos ámbitos de la Empresa, apartados, procesos y acceso al Sistema. Según la responsabilidad funcional podrán referirse a Rol, Permiso u otras opciones admitidas; no se denominan por su supuesta posición en una escala de privilegios. Cada valor conserva su significado, alcance y reglas de aplicación. Una referencia configurada no sustituye las relaciones efectivas responsables: las asignaciones de Roles y Permisos siguen representándose mediante UsuarioRol y PermisoRol. La mención de estos valores no crea un catálogo de Permisos, una concesión universal ni un automatismo distinto de los definidos en cada proceso. El Rol por defecto del alta de Usuario es una aplicación de esta política de valores por defecto, no la definición completa de Configuracion.

### 12.2. Configuracion específica

Una Configuracion específica representa una Configuracion distinta de la Configuracion general `1` que contiene particularizaciones permitidas.

Una Empresa podrá tener asignada exactamente una Configuracion.

Dicha Configuracion podrá ser:

* la Configuracion general `1`;
* o una Configuracion específica.

Conceptualmente:

`Empresa → 1 Configuracion`

`Configuracion → 0..* Empresa`

Una misma Configuracion específica podrá estar asignada a múltiples Empresas.

La Configuracion específica deberá contener únicamente los valores que sea necesario particularizar. Si un perfil es compartido, modificarlo afecta a todas las Empresas que resuelven ese valor desde él; una particularización exclusiva requiere una asignación específica apropiada.

Los valores no definidos deberán resolverse mediante la Configuracion general `1`.

La Configuracion específica no constituye una segunda Configuracion simultáneamente asignada a la Empresa.

### 12.3. Resolución de configuración efectiva

La configuración efectiva deberá obtenerse resolviendo la única Configuracion asignada a la Empresa.

Cuando la Configuracion asignada sea la general `1`, sus valores se utilizarán directamente.

Cuando la Configuracion asignada sea específica:

* los valores definidos en ella deberán utilizarse;
* los valores ausentes deberán obtenerse de la Configuracion general `1`.

Conceptualmente, para cada valor:

`valor definido en Configuracion asignada → utilizar dicho valor`

`valor ausente y Configuracion asignada ≠ 1 → consultar Configuracion 1`

La configuración efectiva constituye un resultado conceptual de resolución y no requiere necesariamente una entidad persistente independiente.

Los cambios de Configuracion no deberán modificar automáticamente valores ya consolidados históricamente.

### 12.4. Tipo

`Tipo` representa el mecanismo común utilizado para clasificar conceptos del dominio cuando la clasificación sea extensible y los valores clasificados no requieran identidad, relaciones, histórico o comportamiento funcional propios.

Tipo podrá utilizarse, entre otros contextos, para clasificar:

* funciones de ActaInstructor;
* funciones de AlumnoActaInstructor;
* funciones de ActaCentro;
* Practica;
* Fecha;
* Estado;
* Resultado;
* funciones de ActaPracticaInstructor;
* funciones de ApunteCausante;
* funciones de Desplazamiento;
* canales de comunicación;
* modalidades documentales;
* conceptos económicos;
* y otras clasificaciones extensibles admitidas por el dominio.

La utilización de Tipo deberá responder a una necesidad real de clasificación.

No deberá utilizarse Tipo únicamente porque un valor pueda variar o configurarse.

La utilización de Tipo deberá evitar la creación innecesaria de conceptos diferentes cuando la variación corresponda exclusivamente a una clasificación.

### 12.5. Jerarquía de Tipo

Tipo podrá organizarse jerárquicamente mediante una relación autorreferenciada.

Conceptualmente:

`Tipo hijo → 0..1 Tipo padre`

`Tipo padre → 0..* Tipo hijo`

La jerarquía será autorreferenciada y no impondrá un número fijo de niveles.

No deberán reintroducirse `Grupo` ni `Subgrupo` como conceptos generales para representar niveles de esta jerarquía.

La posición dentro de la jerarquía podrá resultar relevante para determinar qué valores son válidos en un contexto determinado.

La representación de la jerarquía deberá permanecer extensible. La clasificación mediante Tipo y la incorporación de opciones mediante catálogo constituyen una capacidad fundamental de adaptación del proyecto a los distintos ámbitos de uso admitidos por el dominio.

**Catálogo inicial utilizable y adaptable — decisión del responsable:** el proyecto deberá contar con Tipos y agrupaciones prefijados suficientes para poder funcionar prácticamente desde el primer día. Los códigos y agrupaciones históricos son una propuesta inicial de necesidades conocidas, no una taxonomía obligatoria e inmutable. La Empresa podrá adaptar las opciones y su organización a lo que utilice o precise; no tendrá que definir todo el catálogo desde cero para comenzar.

Configuracion deberá expresar qué funcionalidades desea utilizar la Empresa y cuáles mantiene deshabilitadas, así como los valores de referencia y las ramas, agrupadores o grupos superiores que deba utilizar cada elemento asociado en su contexto cuando sean configurables. La provisión de una rama no implica habilitar todas las funcionalidades que podrían utilizarla. Elegir una rama o añadir una hoja tampoco crea comportamiento inexistente.

Tipo representa tanto opciones como agrupaciones y antecesores de profundidad abierta. Grupo y grupo superior describen funciones de esos nodos, no nuevas clases ni niveles fijos. La adaptación deberá mantener interpretables las referencias y hechos existentes; las limitaciones concretas se justificarán por su responsabilidad funcional, obligación o uso, sin declarar inmutable una familia completa por su nombre.

### 12.5.1. Ramas vigentes y elementos que utilizan Tipo

El catálogo activo deberá construirse desde los elementos asociados vigentes y no desde la copia del catálogo histórico.

A nivel conceptual se reconocen actualmente familias de consumo relativas a:

* Estado y Resultado;
* Fecha y temporalidad;
* formación y Practica;
* Documento y datos de contacto;
* funciones contextuales en relaciones del dominio;
* comunicación;
* recursos y logística;
* economía;
* y determinadas clasificaciones organizativas o administrativas cuando correspondan realmente a Tipo.

Estas familias no obligan a crear una raíz física por cada una de ellas. La estructura concreta del árbol deberá mantener cohesión semántica y permitir que cada elemento asociado identifique el subárbol que le corresponde.

Rol, Permiso y demás conceptos de autorización no se incorporarán a Tipo por equivalencia terminológica; mantienen su identidad propia dentro del subsistema de seguridad.

### 12.5.2. Nodo de anclaje y reglas aplicables al elemento asociado

Cuando una rama de Tipo necesite ser identificada de forma estable deberá disponer de un nodo de anclaje.

Conceptualmente:

`Tipo anclaje -> 0..* Tipo descendiente`

La relación anterior representa pertenencia al subárbol por la jerarquía existente y no una asociación adicional obligatoria.

Cada elemento que utiliza Tipo deberá disponer de una definición documentada de la clasificación que utiliza y de un contrato que determine:

* nodo o rama de entrada;
* profundidades admisibles cuando sean relevantes;
* subconjuntos permitidos;
* posibilidad de seleccionar nodos con descendientes;
* disponibilidad requerida;
* y otras condiciones contextuales.

El mismo Tipo podrá ser seleccionable para un elemento asociado y funcionar solo como agrupador para otro.

La definición deberá distinguir la clasificación general, la rama o nodo de anclaje que debe utilizar cada concepto, relación, campo u operación y las opciones efectivamente disponibles. El nombre y la descripción funcional de cada rama y de sus valores deberán permitir comprender su significado y ámbito de uso sin conocer códigos auxiliares ni deducirlo exclusivamente de la posición en el árbol. La identidad funcional estable complementa esta explicación; no la sustituye. La rama o anclaje documentado será una referencia inicial de uso, no una ruta física fija para todas las Empresas. Cuando sea configurable, la rama efectiva, grupos superiores y opciones ofrecidas se resolverán desde Configuracion efectiva y el contexto del elemento asociado. Adaptar un anclaje requiere conservar su responsabilidad y las referencias previas, sin abrir indiscriminadamente cualquier subárbol a cualquier uso.

Las hojas son los nodos sin descendientes dentro del árbol de Tipo, cualquiera que sea su profundidad. Para los elementos asociados que seleccionen valores finales, deberán diferenciarse las ramas de agrupación de las hojas admitidas y disponibles. La selección de un nodo con descendientes solo se admitirá cuando esté expresamente prevista por el reglas aplicables al elemento asociado; no se convierte en una regla universal para todos los campos.

**Distinción elegida de agrupadores y valores:** la función del nodo se determina para el uso: agrupador, valor o ambos expresamente admitido. Grupo superior es un antecesor relevante; anclaje es el punto de entrada que se resuelve por Configuracion efectiva cuando sea configurable. Función y modo de selección se conservan en la definición/configuración del uso, mediante reglas de rama y excepciones; no se deducen del código, profundidad o nombre. Un agrupador vacío no se convierte en opción. En valores finales, ser hoja es condición estructural necesaria, no prueba suficiente de ser valor admisible. Nodos con descendientes solo se seleccionan cuando el uso lo admite.

La jerarquía conserva cero o un padre por nodo y ausencia de ciclos: no autopadre ni antecesor de sí mismo; se admiten varias raíces. Los modos agrupaciones/mixto solo permiten seleccionar los grupos o nodos con descendientes admitidos por el uso; el anclaje no se selecciona por su mera existencia. Si anclaje, función o modo esenciales no pueden determinarse, no se ofrece indiscriminadamente todo el catálogo ni se repara una contradicción mediante un fallback supuesto.

El mecanismo mantiene un único Tipo jerárquico y no decide su representación física ni crea clases por función. DOM-004 §§10.5–10.6 concreta resolución y ejemplo. El mantenimiento de selección para un uso en una Configuracion específica existente, incluidos anclaje, modo y reglas/excepciones contextuales, queda delimitado en CU-052 1.3 y DA-051 1.3 (Inventario §§26.257–26.260). La edición general de Configuracion conserva su delimitación independiente.

La incorporación autorizada de nuevas hojas o distinciones dentro de una clasificación existente deberá poder realizarse mediante datos de catálogo y las reglas de selección declaradas, sin modificar código de aplicación para añadir cada opción. Las selecciones futuras deberán resolver las opciones vigentes de la rama, incluidas sus extensiones legítimas, sin depender de una enumeración cerrada de valores programada en cada elemento asociado. Disponibilidad, autorización, restricciones normativas y particularización permitida por Empresa seguirán condicionando la selección.

Cuando una extensión añada descendientes a un nodo anteriormente usado como valor final, deberá comprobarse su efecto sobre la selección futura conforme al contrato. No deberán reclasificarse automáticamente las referencias anteriores ni perderse su significado histórico. Una nueva clasificación con responsabilidades propias o un comportamiento funcional nuevo requiere su definición correspondiente; añadir una hoja no crea por sí solo ese comportamiento.

### 12.5.3. Identidad funcional de Tipo y codigo

Todo Tipo que deba ser reconocido establemente por el catálogo base, reglas, configuración, documentación, integraciones o actualizaciones deberá disponer de una identidad funcional estable.

Se adopta `codigo` como representación conceptual de dicha identidad funcional.

Conceptualmente, `codigo` será independiente de:

* la clave técnica de persistencia;
* la profundidad del nodo;
* el orden entre hermanos;
* y la ruta física codificada mediante los antecesores.

La jerarquía deberá determinarse mediante:

`Tipo -> Tipo padre`

y no mediante parsing del codigo.

El codigo se interpreta como referencia textual, conservando ceros iniciales cuando existan. Los códigos numéricos preparados pueden mantenerse y coexistir con referencias textuales del catálogo; ninguna longitud o prefijo determina nivel, padre o función agrupador/valor. No se adopta la codificación histórica de niveles como regla de validación. Identidad funcional estable no significa que la escritura literal del codigo nunca pueda cambiar: la recodificación es una actuación admitida con controles de impacto según §12.5.6. Los códigos iniciales pueden ajustarse, manteniendo la correspondencia, referencias necesarias e interpretación histórica; no se reutiliza silenciosamente un código para otro significado.

### 12.5.4. Metadatos conceptuales de Tipo

El modelo conceptual considera necesarias las siguientes responsabilidades de metadatos:

| Responsabilidad | Decisión conceptual |
|---|---|
| identidad estable | `codigo` |
| denominación | `nombre` |
| explicación funcional | `descripcion` cuando corresponda |
| estructura | relación autorreferenciada con `Tipo` padre |
| presentación | `orden` relativo cuando resulte necesario |
| disponibilidad | distinguir si puede ofrecerse para nuevas actuaciones sin perder histórico |
| origen | distinguir nodo base, extensión legítima, fuente externa/normativa u otro origen cuando resulte relevante |
| protección/editabilidad | determinar qué modificaciones están permitidas sin reducirlo a un CRUD uniforme |
| política de extensión | aplicable especialmente al anclaje de rama o cuando exista una excepción justificada |

No se adoptan como atributos conceptuales universales:

* `nivel`: la profundidad puede derivarse del árbol;
* `seleccionable`: depende del elemento asociado;
* `valor`: no existe todavía una semántica funcional independiente que lo justifique;
* `es_sistema`: origen y protección son responsabilidades distintas;
* `deleted_at`: corresponde a una estrategia técnica futura.

La disponibilidad operativa deberá poder cambiar sin destruir la interpretación de referencias históricas ya existentes.

### 12.5.5. Consecuencia para el catálogo base

El catálogo base futuro deberá definir para cada rama, al menos:

* nodo de anclaje;
* codigo estable de cada nodo base;
* nombre y significado;
* padre;
* orden cuando proceda;
* política de extensión;
* origen y protección aplicables;
* elementos asociados principales;
* y reglas contextuales de selección.

Para cada clasificación y elemento asociado, la definición documental del catálogo deberá recoger al menos:

| Aspecto | Contenido necesario |
|---|---|
| Clasificación general | Nombre, descripción funcional y diferencia respecto de otras clasificaciones |
| Rama de uso | Nodo de anclaje y ámbito del subárbol admitido |
| Elementos asociados | Conceptos, relaciones, campos u operaciones que utilizan la rama |
| Agrupadores | Nodos de organización y su función, diferenciados de las opciones seleccionables |
| Opciones iniciales | Hojas y, si se admiten expresamente, otros nodos seleccionables, con significado y contexto |
| Selección efectiva | Reglas de pertenencia, disponibilidad, subconjuntos y demás restricciones pertinentes |
| Extensión futura | Quién puede ampliar, dónde y bajo qué límites, incluyendo incorporación a selecciones futuras sin cambios de código |
| Conservación histórica | Tratamiento de valores usados que se desactiven o reciban nuevas distinciones |

Las opciones iniciales documentan el punto de partida; no constituyen una lista cerrada de los únicos valores que podrá reconocer la aplicación. Cada nueva opción deberá conservar una denominación y explicación suficientes para su uso correcto.

La carga inicial y actualización técnica continuarán fuera del modelo conceptual hasta la fase de persistencia/instalación.

**Catálogo inicial documental desarrollado:** DOM-004 §§10–17 define organización inicial, destino de las clasificaciones históricas, opciones/descripciones de partida, repertorios complementarios, usos y configuración. Permanece en elaboración hasta revisión formal/global. La creación de la futura tabla Tipo no congelará códigos, nombres, opciones, agrupadores o anclajes: podrán evolucionar durante la construcción y después de su uso, con correspondencia y significado histórico preservados. Una modificación del catálogo ya utilizado requiere valorar los usos y configuraciones afectados; no obliga por sí sola a cambiar la estructura de la tabla ni autoriza borrado de referencias. Los mecanismos técnicos de adaptación pertenecen a su fase responsable.

### 12.5.6. Administración diferenciada de Tipo

Las operaciones administrativas sobre Tipo deberán regirse por la política de la rama, el origen y protección del nodo, su utilización histórica y la autorización efectiva del Usuario.

Se distinguen conceptualmente:

* crear un nuevo nodo permitido por la política de extensión;
* modificar nombre o descripcion sin alterar silenciosamente el significado;
* reordenar entre hermanos;
* cambiar disponibilidad para nuevas selecciones;
* mover a otro padre;
* cambiar `codigo`;
* y eliminar cuando resulte admisible.

Mover y recodificar tienen impacto semántico alto porque pueden afectar pertenencia de rama, reglas aplicables al elemento asociado, referencias documentales o identidad estable. Eliminar un nodo referenciado o estructuralmente necesario deberá impedirse; cuando un valor deje de ofrecerse deberá preferirse la indisponibilidad conservando el histórico.

La autorización deberá resolverse mediante los mecanismos generales de Rol/Permiso. DOM-003 no fija todavía una matriz concreta de permisos por perfil, pero descarta un único permiso indiferenciado como suficiente para todas las operaciones de alto impacto.

### 12.5.7. Particularización por Empresa

El catálogo inicial constituye un punto de partida operativo y adaptable. La Empresa deberá poder ajustar los Tipos, agrupadores y ramas que utiliza conforme a sus necesidades, mediante administración del catálogo y resolución de Configuracion según el alcance de cada actuación.

Configuracion efectiva podrá determinar opciones disponibles, restricciones, prioridades o propuestas iniciales y la rama o grupo superior de entrada para un uso contextual. No deberá requerirse un catálogo empresarial completo distinto del común ni duplicar innecesariamente el árbol. Cuando varias Empresas compartan Configuracion o nodos comunes, el alcance del cambio deberá identificarse; una modificación compartida no se presentará como exclusiva de una Empresa.

Conceptualmente:

`catálogo inicial adaptable -> configuración efectiva y contexto de uso -> rama/grupos y opciones aplicables -> selección efectiva`.

Se distinguirá adaptar opciones y anclajes para actuaciones futuras de modificar nodos comunes, moverlos, recodificarlos o retirar su disponibilidad. Estas actuaciones conservan los controles de autorización, identidad, impacto e histórico de §12.5.6. Una particularización no modifica por sí sola los hechos ni referencias anteriores.

No se declara una prohibición general de adaptación por pertenecer a Estado/Resultado, temporalidad u otra familia. Las restricciones concretas deberán justificarse por una obligación aplicable, fuente externa, responsabilidad del elemento asociado o necesidad de conservar significado y referencias. La adaptación no autoriza a incumplir esas condiciones ni a reinterpretar hechos históricos.

La política documentada de cada uso deberá explicar los valores iniciales, qué puede adaptar la Empresa, cómo interviene Configuracion y qué límites concretos deben preservarse. No convierte el código, nombre, padre o agrupación iniciales en reglas universales fijas. La habilitación de funcionalidades sigue diferenciada de la disponibilidad de Tipo y de la autorización de Usuario.

### 12.6. Tipo no sustituye conceptos del dominio

Tipo no deberá utilizarse para sustituir conceptos que necesiten:

* identidad propia;
* relaciones propias;
* comportamiento;
* histórico;
* Estado Independiente;
* o información específica relevante.

La existencia de distintas clasificaciones de un concepto no implicará necesariamente que deban existir clases diferentes.

Del mismo modo, la existencia de una clasificación común no deberá utilizarse para fusionar conceptos funcionalmente distintos.

Por ejemplo:

* ActaInstructor y AlumnoActaInstructor podrán utilizar Tipo para clasificar la función desempeñada;
* pero no deberán fusionarse únicamente porque ambos utilicen una clasificación de función.

### 12.7. Usuario

Usuario representa una identidad de acceso y actuación dentro del sistema.

Usuario deberá mantenerse conceptualmente diferenciado de Persona.

Un Usuario podrá existir sin Persona asociada cuando únicamente sea necesaria una identidad de acceso.

Cuando resulte necesario disponer de información personal adicional, relacionar la cuenta con funciones del dominio o identificar personalmente al actor de determinadas actuaciones, podrá vincularse a Persona.

La existencia de Usuario no implicará automáticamente que sea Alumno, Instructor u otra participación funcional.

Todo Usuario deberá disponer de al menos un Rol mediante UsuarioRol, independientemente de que se encuentre o no asociado a una Persona.

Del mismo modo, la existencia de Persona no implicará necesariamente que disponga de Usuario.

### 12.8. Usuario y Persona

Usuario podrá relacionarse opcionalmente con Persona.

La relación permitirá vincular:

* identidad de acceso;
* identidad personal;
* funciones desempeñadas;
* datos de contacto;
* preferencias de comunicación;
* y trazabilidad de actuaciones.

Conceptualmente:

`Usuario → 0..1 Persona`

`Persona → 0..1 Usuario`

Un Usuario podrá existir sin Persona asociada.

Una Persona podrá existir sin Usuario y adquirir una cuenta de acceso sin modificar por ello su identidad funcional previa.

Cuando exista vinculación, un Usuario estará relacionado como máximo con una Persona y una Persona estará relacionada como máximo con un Usuario.

Las cuentas técnicas o de sistema podrán existir sin Persona cuando su naturaleza no corresponda a una persona física.

### 12.9. UsuarioRol

`UsuarioRol` representa la asignación de un Rol a un Usuario.

Todo Usuario deberá disponer de al menos un UsuarioRol válido.

Un Usuario podrá disponer de varios UsuarioRol cuando tenga asignados varios Roles.

Un Rol podrá estar asignado a múltiples Usuarios o no encontrarse asignado todavía.

Conceptualmente:

`Usuario 1 — 1..* UsuarioRol`

`Rol 1 — 0..* UsuarioRol`

Cada UsuarioRol deberá relacionar exactamente un Usuario con exactamente un Rol.

UsuarioRol podrá conservar, cuando corresponda:

* Fechas funcionales mediante Fecha y Tipo;
* ámbito;
* Estado;
* origen de la asignación;
* Usuario asignador;
* y demás información necesaria para interpretar la asignación.

La existencia de varios Roles asignados a un Usuario no deberá fusionar dichos Roles ni modificar su significado individual.

La autorización efectiva del Usuario resultará de los UsuarioRol válidos y de los Permisos derivados de sus Roles.

**Rol por defecto — precisión:**

Configuracion deberá indicar un Rol por defecto, existente y apto para proporcionar el acceso previsto para ese Rol. Al crear un Usuario se le asignará efectivamente ese Rol mediante UsuarioRol, con Estado activo y ámbito y vigencia aplicables; no habrá una fase funcional estable de Usuario creado sin Rol. Posteriormente, el Administrador del Sistema podrá conceder otros Roles bajo autorización específica. Conceder otro Rol no suprime automáticamente la asignación por defecto.

Al dar de baja una asignación deberá quedar garantizado el Rol por defecto activo y aplicable indicado en Configuracion. Se conservará su asignación válida existente o se establecerá efectivamente cuando sea necesario antes de que la baja pudiera dejar al Usuario sin esa cobertura. Si la asignación que se pretende retirar es precisamente la asignación por defecto y no queda otra asignación por defecto válida conforme a la Configuracion aplicable, la baja no podrá completarse dejando al Usuario sin dicha cobertura. No basta con conocer el valor configurado, contar una relación histórica o futura, ni presumir una asignación que no se haya conservado.

El valor de Configuracion identifica el Rol por defecto; las capacidades efectivas siguen derivándose de UsuarioRol → Rol → PermisoRol → Permiso, con Estado, ámbito y vigencia aplicables. Configuracion no concede permisos directamente. Si falta el valor, es ambiguo, el Rol no es válido o no puede garantizarse la asignación por defecto efectiva, no se comunicará alta de Usuario o baja completa dejando incumplida la regla. No se inventará un Rol ni un conjunto universal de Permisos para resolverlo. La asignación del Rol por defecto no garantiza por sí sola autenticación ni acceso irrestricto: siguen siendo exigibles credenciales, Estado del Usuario, autorización, habilitación y reglas de cada operación.

La configuración aplicable se resolverá conforme a las reglas generales vigentes de Configuracion, incluida su precedencia cuando corresponda, sin presumir ámbitos globales o pertenencia a todas las Empresas. Cambiar el Rol por defecto configurado no reescribe automáticamente asignaciones o autorizaciones históricas ni ejecuta una migración masiva de Usuarios. Su mantenimiento deberá preservar la garantía de la asignación por defecto; la forma técnica de representación y de aplicación coordinada queda para su fase responsable.

### 12.10. Permiso

Permiso representa una capacidad concreta de acceso o actuación dentro del sistema.

Un Rol podrá agrupar múltiples Permisos.

Un mismo Permiso podrá formar parte de distintos Roles.

Conceptualmente, Rol y Permiso mantienen una relación N:M materializada mediante PermisoRol:

`Rol 1 — 0..* PermisoRol`

`Permiso 1 — 0..* PermisoRol`

La autorización efectiva de un Usuario podrá derivarse de los Roles que tenga asignados y de los Permisos asociados a dichos Roles.

No deberá confundirse Permiso con una regla de negocio.

Una regla de negocio determina qué comportamiento es válido dentro del dominio.

Un Permiso determina si un Usuario puede realizar determinada operación dentro del sistema.

### 12.11. PermisoRol

PermisoRol representa la asignación de un Permiso a un Rol.

Conceptualmente:

`Rol 1 — 0..* PermisoRol`

`Permiso 1 — 0..* PermisoRol`

PermisoRol podrá conservar:

* Usuario asignador;
* Fechas funcionales mediante Fecha y Tipo;
* Estado;
* ámbito;
* origen;
* y demás información propia de la asignación.

No deberá existir más de una asignación funcionalmente equivalente del mismo Permiso al mismo Rol dentro del mismo ámbito y contexto aplicable.

Cada PermisoRol deberá relacionar exactamente un Rol con exactamente un Permiso.

No deberá existir más de una asignación equivalente del mismo Permiso al mismo Rol dentro del mismo contexto aplicable.

### 12.12. Auditoria

Auditoria representa el registro transversal, histórico e inmutable de una actuación relevante realizada sobre un elemento principal del sistema o del dominio.

Cada Auditoria deberá poder conservar, cuando corresponda:

* acción realizada;
* elemento principal afectado;
* Usuario actor, cuando exista;
* origen de la actuación;
* Resultado cuando la actuación necesite expresar separadamente su desenlace;
* situación o valores anteriores y posteriores cuando la actuación produzca un cambio cuya reconstrucción resulte relevante;
* contexto u observaciones complementarias;
* y demás información necesaria para la trazabilidad.

Una misma Auditoria podrá comprender varios cambios relacionados cuando pertenezcan a una única actuación sobre el mismo elemento principal. No se introduce por ello una clase `AuditoriaDetalle`.

Una Auditoria registrada no podrá modificarse ni eliminarse. Una corrección, reversión o rectificación posterior deberá producir la actuación funcional correspondiente y, cuando resulte auditable, un nuevo registro de Auditoria sin reescribir el anterior.

Las marcas temporales técnicas propias del registro de Auditoria no deberán confundirse con `Fecha` funcional. `Fecha` se utilizará únicamente cuando la Auditoria necesite conservar además un hecho temporal con significado funcional para el dominio.

Auditoria deberá mantenerse diferenciada del histórico funcional: el histórico funcional conserva el significado del dominio y Auditoria conserva información sobre las actuaciones realizadas sobre dicho dominio.

Auditoria constituye además un concepto persistente de crecimiento histórico acumulativo y deberá considerarse candidato prioritario a particionamiento en el futuro diseño de datos. Esta necesidad no fija todavía criterio, estrategia ni implementación física de particionamiento.

### 12.13. Usuario actor, clasificación y elemento auditado

En una Auditoria deberán distinguirse conceptualmente:

* el elemento principal sobre el que se realiza la actuación;
* la acción realizada;
* el origen de la actuación;
* el Resultado cuando corresponda;
* y el Usuario actor cuando exista.

Cada Auditoria identificará exactamente un elemento principal auditado. Un mismo elemento podrá disponer de cero o múltiples Auditorias a lo largo de su existencia.

Conceptualmente:

`Usuario → 0..* Auditoria`

`Auditoria → 0..1 Usuario actor`

Cuando la actuación haya sido realizada mediante una cuenta, dicho Usuario podrá identificarse como Usuario actor. La identidad del actor no deberá inferirse a partir del elemento auditado y el elemento auditado no deberá confundirse con el Usuario que ejecutó la acción.

Cada Auditoria dispondrá de exactamente una clasificación principal de la acción y exactamente una clasificación de su origen mediante `Tipo`. El Resultado de Auditoria podrá clasificarse mediante cero o un `Tipo` cuando resulte necesario expresar separadamente el desenlace de la actuación.

Conceptualmente:

`Tipo 1 → 0..* Auditoria «accionAuditoria»`

`Tipo 1 → 0..* Auditoria «origenAuditoria»`

`Tipo 0..1 → 0..* Auditoria «resultadoAuditoria»`

Estas asociaciones expresan responsabilidades conceptuales de clasificación y no convierten las posibles acciones, orígenes o resultados en clases independientes.

### 12.14. Acciones automáticas y correlación

Una actuación automática del sistema podrá generar Auditoria sin disponer necesariamente de un Usuario actor.

Deberá poder distinguirse entre acción realizada por Usuario, acción automática del sistema, proceso programado, integración externa, importación, sincronización, tarea administrativa u otros orígenes relevantes.

La ausencia de Usuario actor en una actuación automática no deberá interpretarse como pérdida de trazabilidad. El registro deberá permitir identificar suficientemente el origen de la acción.

Una operación funcional, administrativa o técnica relevante podrá producir varias Auditorias cuando afecte a varios elementos principales. Cuando resulte necesario reconstruir conjuntamente la operación, dichas Auditorias deberán poder correlacionarse.

La correlación no sustituirá las relaciones funcionales existentes entre los elementos del dominio y no introduce en este nivel una clase `OperacionAuditoria`.

### 12.15. Elementos auditables y política de auditabilidad

Diferentes conceptos del dominio podrán ser objeto de Auditoria cuando su trazabilidad resulte necesaria. Entre ellos podrán encontrarse Empresa, Centro, Persona, Usuario, Alumno, Instructor, AlumnoActa, Acta, Practica, AlumnoActaTraslado, ActaPractica, AlumnoActaPractica, TituloConvocatoriaExamen, AlumnoActaConvocatoria, Buque, BuqueBase, Vehiculo, Remolque, Desplazamiento, Configuracion, Documento, Notificacion, NotificacionDestinatario, ObligacionEconomica, Pago, ApunteContable, ApunteCausante, Tipo y otros elementos relevantes.

`DOM-003` reconoce conceptualmente que Auditoria puede relacionarse con elementos de distinta naturaleza. La representación técnica de dicha relación transversal corresponde al diseño de datos y no determina por sí sola el uso de persistencia polimórfica, una abstracción común o asociaciones específicas.

La determinación administrativa de qué elementos o ámbitos configurables son auditables estará reservada al `Administrador del Sistema`. La elección inicial de no utilizar Auditoria por una Empresa se resuelve mediante su Configuracion efectiva según DC-002 §§14.2.1/14.3. No se generan Auditorias opcionales en ese ámbito deshabilitado; los hechos y el histórico funcional conservan su responsabilidad propia. No utilizarla desde inicio se distingue de retirar auditabilidad ya efectiva.

La desactivación de la auditabilidad de un elemento previamente auditable será diferida: deberá existir una solicitud inicial, mantenerse la auditabilidad efectiva durante un periodo de seguridad prudencial y requerirse un refrendo posterior válido antes de que la desactivación pueda producir efectos. Mientras no exista refrendo válido, el elemento continuará siendo auditable.

La solicitud, el refrendo, la cancelación o ausencia de efectividad y el cambio efectivo deberán conservar trazabilidad suficiente. La activación de la auditabilidad será igualmente una actuación protegida y trazable, aunque no se impone en este nivel el mismo periodo de seguridad exigido para la desactivación.

La representación concreta de la política de auditabilidad, su granularidad, el periodo de seguridad y el mecanismo de refrendo se resolverán cuando se diseñe `Configuracion`. No se introducen en el modelo conceptual actual las clases `Auditable`, `ConfiguracionAuditoria` ni equivalentes.

La modificación de la auditabilidad no podrá modificar, eliminar, ocultar ni reinterpretar Auditorias previamente registradas.

### 12.16. Auditoria, cambio e histórico funcional

Cuando una actuación auditable produzca una modificación cuya reconstrucción resulte relevante, Auditoria deberá conservar información suficiente para determinar la situación o los valores anteriores y posteriores afectados. Esta responsabilidad no fija todavía atributos físicos, formato de serialización ni obliga a conservar una copia completa del elemento.

La baja o desactivación funcional de un elemento no se interpretará automáticamente como eliminación física. Cuando el concepto deba conservar su identidad para histórico o consulta podrá dejar de estar disponible para la operativa manteniendo sus antecedentes y relaciones.

Auditoria no deberá utilizarse como única fuente para reconstruir hechos funcionales relevantes. Estos hechos deberán existir en sus propios conceptos o relaciones funcionales; Auditoria podrá complementarlos indicando quién, cuándo, qué acción, qué origen, qué Resultado o qué cambio relevante se produjo.

Auditoria no se auditará recursivamente a sí misma como regla general. La protección técnica de su infraestructura deberá resolverse posteriormente sin generar una cadena recursiva indefinida.

### 12.17. Trazabilidad transversal

Configuracion, Tipo, Usuario, Rol, Permiso y Auditoria constituyen mecanismos transversales que afectan a múltiples ámbitos del dominio.

Su carácter transversal no deberá provocar que absorban el significado funcional de los conceptos con los que se relacionan.

Cada concepto del dominio deberá conservar su propia identidad y responsabilidad.

Los mecanismos transversales deberán aportar, según corresponda:

* valores procedentes de Configuracion;
* clasificación;
* identidad de acceso;
* seguridad;
* autorización;
* o trazabilidad;

sin sustituir la información funcional original.

---

### 12.18. Identidad de acceso, credenciales y contexto autenticado

La autenticación y recuperación de acceso utilizan funcionalmente los conceptos:

* identidad de acceso;
* credenciales;
* y contexto autenticado.

Estos conceptos deberán interpretarse conforme a `DOM-001` y a las reglas de seguridad vigentes.

En el nivel conceptual actual del dominio no justifican por sí mismos la creación de clases independientes.

#### Identidad de acceso

La identidad de acceso expresa funcionalmente la referencia mediante la que el Sistema puede determinar qué identidad de `Usuario` pretende autenticarse o recuperar su capacidad de autenticación.

En el modelo conceptual actual:

**identidad de acceso no equivale a una clase `IdentidadAcceso`.**

Su existencia funcional no determina:

* una entidad persistente independiente;
* una tabla;
* una asociación adicional;
* un atributo concreto de `Usuario`;
* ni un identificador técnico específico.

La representación concreta de la identidad de acceso deberá resolverse posteriormente en las fuentes responsables de diseño y seguridad.

#### Credenciales

Las credenciales representan funcionalmente la información, evidencia o mecanismo admitido utilizado para acreditar total o parcialmente la legitimidad necesaria para autenticar una identidad de acceso.

En el modelo conceptual actual:

**credenciales no equivale a una clase `Credencial`.**

La existencia funcional de credenciales no determina todavía:

* una entidad persistente;
* una colección asociada a `Usuario`;
* una tabla;
* un mecanismo de cifrado;
* una contraseña;
* un token;
* un certificado;
* un dispositivo;
* ni otro mecanismo técnico concreto.

Si posteriormente los requisitos de autenticación justifican que determinadas credenciales necesiten:

* identidad propia;
* multiplicidad;
* ciclo de vida;
* Estado;
* Fechas funcionales;
* histórico;
* relaciones;
* o comportamiento propio,

deberá revisarse entonces si corresponde incorporar un concepto estructural específico al modelo.

Hasta que exista dicha necesidad consolidada, las credenciales permanecerán como concepto funcional de seguridad.

#### Contexto autenticado

El contexto autenticado representa funcionalmente la situación de acceso existente después de que el Sistema haya acreditado suficientemente la identidad de un `Usuario` mediante un mecanismo admitido.

En el modelo conceptual actual:

**contexto autenticado no equivale a una clase persistente `ContextoAutenticado`.**

Tampoco deberá identificarse automáticamente con:

* sesión técnica;
* token;
* cookie;
* registro de base de datos;
* conexión;
* dispositivo;
* ni mecanismo concreto de conservación del acceso.

La representación técnica del contexto autenticado corresponderá a las fuentes responsables de arquitectura, diseño e implementación.

El contexto autenticado deberá mantenerse diferenciado de la autorización efectiva.

Por tanto:

**Usuario autenticado ≠ Usuario autorizado para cualquier operación**

La autorización efectiva continuará derivándose de:

* `UsuarioRol`;
* `Rol`;
* `PermisoRol`;
* `Permiso`;
* ámbito;
* vigencia;
* Estado;
* y demás condiciones de seguridad aplicables.

#### Recuperación de credenciales

La recuperación de credenciales constituye comportamiento funcional relacionado con `Usuario` y con los mecanismos de autenticación.

Una recuperación satisfactoria podrá modificar o sustituir las credenciales o evidencias aplicables sin que ello implique automáticamente:

* creación de una nueva identidad de `Usuario`;
* modificación de `Persona`;
* modificación de `UsuarioRol`;
* modificación de `Rol`;
* modificación de `PermisoRol`;
* modificación de `Permiso`;
* modificación del Estado funcional del `Usuario`;
* establecimiento de un contexto autenticado;
* ni concesión de autorización funcional.

Por tanto:

**recuperar credenciales ≠ autenticarse ≠ autorizar**

#### Criterio de evolución del modelo

La ausencia actual de clases específicas para identidad de acceso, credenciales o contexto autenticado no deberá interpretarse como prohibición de incorporarlas posteriormente.

Su incorporación requerirá una necesidad conceptual suficientemente consolidada.

Cuando dicha necesidad aparezca deberá revisarse de forma coordinada:

* `DOM-001`;
* `DOM-002`;
* `DOM-003`;
* requisitos funcionales de seguridad;
* casos de uso relacionados;
* arquitectura;
* nomenclatura;
* y modelo UML.

Hasta entonces deberán permanecer como conceptos funcionales sin introducir estructuras de dominio prematuras.

---

### 12.19. Disponibilidad de especializaciones y perfil local inicial

**Precisión confirmada por el responsable,:** la disponibilidad de Alumno y de Instructor es independiente de la disponibilidad personal y de la de Usuario. Se puede desactivar una condición académica o docente sin desactivar Persona, la otra condición o la cuenta de acceso, sin borrar identidad, participación o hechos históricos. Las operaciones que requieran varias condiciones deben comprobarlas separadamente; no se imponen escrituras en cascada entre indicadores. La especialización y continuidad de identidad no cambian.

El responsable confirma autenticación local por contraseña representada mediante hash para el perfil inicial. Usuario sigue independiente de Persona y no obtiene autorización por autenticarse. No se conserva contraseña en claro ni se fija una contraseña inicial universal. CU de credenciales mantienen sus facultades y objetivos; la definición de atributos y correspondencia técnica se desarrolla en DC-001 §26 y guía integral. Un mecanismo externo futuro exigirá ampliar el perfil, sin declararlo ya implantado.

### 12.20. Identificación documental principal y sexo registrado de Persona

La identificación principal de Persona se compone de **numero_documento String [1]** y **tipo_documento Tipo [1]**. **sexo Tipo [1]** completa los datos personales del perfil inicial, recuperando su obligatoriedad histórica y la necesidad indicada por el responsable. No se fija sexo ni tipo documental por defecto. Las relaciones tipadas se implementarán como **tipo_documento_id** y **sexo_id**, FK a Tipo; no añadir además atributos UML Long con las mismas FK. Cada uso selecciona su rama/valores admisibles y la Configuracion efectiva, sin aceptar cualquier Tipo.

La clave alternativa documental es **(tipo_documento_id, numero_documento normalizado)**, única en el Sistema e incluyendo registros inactivos y eliminados lógicamente. El número aislado no se presume único entre diferentes Tipos. Conservar su representación textual y validar/normalizar según el Tipo antes de comparar; no suprimir letras o ceros iniciales ni inventar una longitud universal. El diseño de datos debe hacer efectiva la unicidad normalizada bajo concurrencia. id sigue siendo la PK interna autogenerada. No marcar Identificación o Unique del atributo UML para simular esta UK compuesta.

La referencia principal permite identificar a Persona; no sustituye su evidencia documental, control de vigencia o Documentos adicionales. La coexistencia de otros documentos se gestiona en el bloque responsable. Un cambio del documento principal conserva identidad interna y trazabilidad, sin reasignar la identidad de Persona ni reconstruir participaciones históricas desde datos actuales. No se atribuye ya al modelo soporte de varios números principales simultáneos. Para pasaportes donde un Tipo/numero no distinga emisores, deberá precisarse el emisor antes de admitir colisiones; no se inventa en este perfil una ampliación ya construida.

Catálogos de Tipo iniciales: DNI, NIE, Pasaporte para documento; Hombre y Mujer para sexo registrado. Admiten ampliación conforme al uso y reglas, sin codificar enumeraciones cerradas en Persona. La documentación que exige sexo registrado se satisface con ese dato, no con inferencias. 

### 12.21. Corrección y validez verificable de los datos

**Requisito confirmado por el responsable,:** la programación comprobará la corrección y validez verificable de los datos, además de su presencia. Para el código identificativo de Persona se entiende la referencia documental introducida por el usuario (tipo_documento y numero_documento), distinta de id generado por el sistema.

| Dato | Validación exigida al implementar |
|---|---|
| Número documental y Tipo | Tipo admitido para ese uso; contenido no vacío; formato, longitud y caracteres según Tipo; normalización definida sin perder información; cálculo/comprobación de letra o dígito de control cuando ese esquema lo tenga; búsqueda de duplicados por la clave documental compuesta. DNI y NIE requieren sus comprobaciones correspondientes; no aplicar su algoritmo a Pasaporte u otros Tipos. |
| Pasaporte y futuros documentos | Reglas propias de su esquema y, cuando sea necesario, emisor/país. No afirmar verificación completa de cualquier pasaporte sólo por longitud o una expresión regular; incorporar la información/regla necesaria antes de ofrecer una comprobación que dependa de ella. Una opción nueva de Tipo no habilita por sí sola un algoritmo nuevo. |
| Fechas funcionales | Formato y precisión admitidos, fecha de calendario existente (incluidos días del mes y años bisiestos), límites y coherencia cronológica según significado y proceso. Nacimiento no posterior a la fecha de referencia; una fecha planificada puede ser futura. Inicio/fin deben respetar la relación establecida por su regla; no imponer la misma restricción a todas las Fechas. No inventar día/mes para una precisión no informada. |
| Timestamps técnicos | Generación/control por el sistema, formato y zona/precisión coherentes; orden y significado según la actuación. No permitir que un dato de formulario sustituya automáticamente created_at/updated_at ni que la desactivación informe deleted_at. |
| Otros datos verificables | Obligatoriedad, tipo, rango, formato, selección admisible de Tipo, referencias existentes y accesibles, unicidad y coherencia entre campos. Ejemplos: contador no negativo, exclusión de ámbito y correspondencia del valor con la rama aplicable; las reglas específicas se documentan con su clase/proceso. |

La interfaz facilitará la introducción y mostrará mensajes comprensibles junto al dato; **el servidor repetirá las comprobaciones responsables**, también en API, importaciones y otros canales, antes de aceptar/persistir la actuación. Las restricciones realizables de base de datos (FK, UK y checks aplicables) complementarán la validación y protegerán su coherencia bajo concurrencia. No se declara implementado ningún control por describirlo aquí.

Una comprobación estructural o de control correcta no acredita por sí sola que el documento exista, pertenezca a esa Persona o esté vigente. La verificación de evidencia y requisitos del organismo se mantiene en el proceso responsable. Si falta información para una validación exigible, el sistema no la anunciará como superada; indicará qué dato o revisión falta y seguirá la regla de admisión de la actuación.

La guía y pruebas de implementación deberán recoger valores válidos, formatos/caracteres o controles incorrectos, duplicados tras normalización, ausencias obligatorias, fechas imposibles y límites/relaciones temporales relevantes. No se añaden ahora métodos UML genéricos, nuevos CU o algoritmos concretos sin estudiar la responsabilidad y la fuente aplicable.

### 12.22. Referencias estables del catálogo por uso

**Referencias de catálogo:** DOM-004 1.4 §22 fija diez grupos de uso y 31 hojas para todos los usos de Tipo de DC-001, con tres familias y padres explícitos: 44 nodos. Conserva 13 códigos históricos de hojas y añade 18, sin colisiones detectadas en las fuentes contrastadas. Documento 120000, sexo 110100, acceso 610001, ámbitos 613000, orígenes 613100; Fechas Persona 222200, Alumno 222201, Instructor 222700, Usuario 222903 y asignaciones 222902. Los 13 usos (siete asociaciones y seis colecciones Fecha) quedan enlazados a sus códigos y valores admitidos.

### 12.23. Disponibilidad propia de las especializaciones con nombre común

Persona, Alumno e Instructor conservan propiedades propias denominadas activo, privadas y con identidad diferente. No se redefine la propiedad de Persona desde sus especializaciones. La disponibilidad académica y docente es independiente de la personal y de Usuario; desactivar una no desactiva las demás ni borra participaciones o hechos. Las generalizaciones y las identidades se mantienen. No se duplican campos técnicos para expresar esa disponibilidad.

### 12.24. Centro y valores configurables

**Confirmación del responsable,:** no se necesita un Centro principal estable propio de Empresa y no se necesita un aforo general de Centro. La ubicación se adecua en cada actuación al número de alumnos y a las instalaciones disponibles. Se excluyen los atributos históricos es_principal y capacidad de Centro; no se trasladan automáticamente a otra clase o a un nuevo catálogo. No se añade una asociación Empresa–Centro principal. Las funciones de Centro principal previsto por Configuracion/Plantilla y principal efectivo de cada Acta conservan su significado y sus fuentes; no se mezclan con una sede principal de Empresa.

El perfil Configuracion conserva su identidad y asignación compartible. Se distinguen dos responsabilidades de detalle: **ParametroConfiguracion**, definición estable del ajuste y su contrato; y **ValorConfiguracion**, valor propio de una definición en un perfil. Cada valor pertenece a una Configuracion y a un parámetro; un perfil y una definición tienen 0..* valores asociados, con unicidad de la pareja. El perfil no se convierte en fila exclusiva de una Empresa por parámetro. Valores propios válidos de específica preceden a general; false/0 no son ausencia y un valor inválido no se corrige ignorándolo por fallback. General1 no tiene una superior.

ParametroConfiguracion y ValorConfiguracion se representan como clases ordinarias de Organizacion. No crean ConfiguracionGeneral, ConfiguracionEspecifica ni ConfiguracionEfectiva. Las referencias de contenido son tipadas y distintas de participaciones efectivas; un parámetro no autoriza su mantenimiento o habilita una capacidad por su etiqueta. La selección de Tipo conserva sus reglas y particularizaciones, y el anclaje se interpreta por uso.

### 12.25. Metadatos, políticas y selección contextual: perfil estructural DC-031

Se adopta como diseño estructural inicial la separación de seis registros: ProcedenciaTipo, PoliticaTipo, ReglaPoliticaTipo, UsoTipo, SeleccionTipoConfiguracion y ReglaSeleccionTipo, detallada en DC-031 0.1. Identifican evidencias, límites reutilizables, reglas de operación y contenido contextual con identidad/relaciones propias; no se crean clases por niveles, grupos, función agrupador/valor o cada condición. Tipo sigue siendo el único nodo del árbol, con sus nueve atributos y padre opcional; Configuracion conserva su asignación compartible. La extensión no modifica los cierres de DC-001/DC-002/DC-016 ni acredita la construcción nueva.

Propietario estructural: Clases::Transversales::ConfiguracionTipo, distinto del núcleo Clasificacion y de Organizacion. No se trasladan las clases de referencia. Política explícita de nodo/uso y permiso efectivo son condiciones distintas; la ausencia no habilita mantenimiento. La procedencia empresarial no crea catálogo privado. Función, inclusión, disponibilidad local, prioridad y propuesta pertenecen al uso/perfil, no a una bandera global de Tipo.

Contenido propio válido prevalece por propiedad sobre general; ausencia admite fallback y false/0 informados no son ausencia. La general no tiene una superior. Se combinan reglas por la misma clave (Tipo, alcance) antes de aplicar especificidad desde antecesores al nodo dentro del anclaje. Son decisiones de diseño controladas por el contrato responsable, no modificación implícita de los CU. Una excepción concreta no desaparece por una regla específica más amplia. Datos esenciales inválidos o indeterminados impiden afirmar una selección válida.

Un UsoTipo puede vincular parámetros RefTipo; general del uso y grupo_valores_tipo deben coincidir funcionalmente. La particularización válida resuelve la entrada efectiva sin reescribir el parámetro o crear dos autoridades editables. Se registra la condición antes de ofrecer valores; para otros tipos de contenido el vínculo queda ausente. No se crea Configuracion efectiva como entidad ni se serializan reglas en un valor ordinario.

CU-052 mantiene selección específica; políticas y selección general no reciben mantenimiento libre por esta estructura. Definición inicial y futuros cambios requieren fuente responsable suficiente antes de implementar escrituras. Las reservas de código e históricos técnicos deben realizarse antes de ejecutar movimientos, recodificaciones o aplicación de selecciones a hechos; Auditoria no los sustituye. No clases construidas, base, carga o código acreditados. 

## 13. Inventario consolidado de relaciones

Este apartado resume las principales relaciones conceptuales identificadas durante la elaboración de `DOM-003`.

El inventario no sustituye las explicaciones desarrolladas en los apartados anteriores.

Su finalidad es proporcionar una visión transversal que permita:

* comprobar la coherencia del modelo;
* localizar relaciones duplicadas;
* identificar clases asociativas;
* detectar cardinalidades todavía pendientes;
* diferenciar decisiones conceptuales de decisiones técnicas;
* y servir como base para la construcción y revisión del modelo UML.

Los estados utilizados son:

* **Cerrada:** la relación y su significado conceptual se consideran suficientemente definidos.
* **Clase asociativa:** la relación necesita o presenta una fuerte justificación para disponer de concepto propio.
* **Pendiente de cardinalidad:** la relación está identificada, pero alguna multiplicidad necesita confirmación.
* **Pendiente de representación:** el significado conceptual está claro, pero su representación UML o técnica todavía no está consolidada.
* **Pendiente de revisión:** procede principalmente de documentación histórica y necesita revisión adicional.

### 13.1. Núcleo académico y personas

| Origen               | Multiplicidad | Destino              | Naturaleza                           | Estado  | Observaciones                                               |
|----------------------|---------------|----------------------|--------------------------------------|---------|-------------------------------------------------------------|
| `Título`             | `1 : 0..*`    | `Acta`               | Asociación                           | Cerrada | Cada Acta corresponde a un único Título.                    |
| `Acta`               | `1 : 0..*`    | `AlumnoActa`         | Composición conceptual / pertenencia | Cerrada | AlumnoActa representa la participación concreta en el Acta. |
| `Alumno`             | `1 : 0..*`    | `AlumnoActa`         | Asociación                           | Cerrada | Un Alumno puede participar en múltiples Actas.              |
| `AlumnoActa` origen  | `1 : 0..*`    | `AlumnoActaTraslado` | Traslado histórico                   | Cerrada | Conserva el origen de un traslado entre Actas.              |
| `AlumnoActa` destino | `1 : 0..*`    | `AlumnoActaTraslado` | Traslado histórico                   | Cerrada | Conserva el destino sin modificar el AlumnoActa de origen.  |
| `Persona`            | `1 : 0..1`    | `Alumno`             | Especialización                      | Cerrada | Alumno no duplica información personal.                     |
| `Persona`            | `1 : 0..1`    | `Instructor`         | Especialización                      | Cerrada | Instructor no duplica información personal.                 |
| `Usuario`            | `0..1 : 0..1` | `Persona`            | Asociación opcional                  | Cerrada | Usuario puede existir sin Persona.                          |
| `Empresa`            | `1 : 0..*`    | `Acta`               | Asociación de responsabilidad        | Cerrada | Cada Acta tiene una Empresa responsable.                    |

El AlumnoActa de origen y el AlumnoActa de destino de un mismo AlumnoActaTraslado deberán corresponder al mismo Alumno y a Actas diferentes.

El traslado no deberá representarse modificando el Acta asociada al AlumnoActa de origen.

### 13.2. Instructor y participaciones

| Origen                        | Multiplicidad | Destino                  | Naturaleza                 | Estado                  | Observaciones                                                                                                                      |
|-------------------------------|---------------|--------------------------|----------------------------|-------------------------|------------------------------------------------------------------------------------------------------------------------------------|
| `Acta`                        | `1 : 0..*`    | `ActaInstructor`         | Clase asociativa           | Cerrada conceptualmente | Representa participación general del Instructor en un Acta.                                                                       |
| `Instructor`                  | `1 : 0..*`    | `ActaInstructor`         | Clase asociativa           | Cerrada conceptualmente | Puede clasificar la función mediante `Tipo`.                                                                                       |
| `AlumnoActa`                  | `1 : 0..*`    | `AlumnoActaInstructor`   | Clase asociativa           | Cerrada conceptualmente | Atención o participación individual respecto del AlumnoActa.                                                                       |
| `Instructor`                  | `1 : 0..*`    | `AlumnoActaInstructor`   | Clase asociativa           | Cerrada conceptualmente | No requiere necesariamente ActaInstructor.                                                                                         |
| `ActaPractica`                | `1 : 0..*`    | `ActaPracticaInstructor` | Clase asociativa           | Cerrada                 | Representa la participación contextual de Instructor en una práctica concreta.                                                     |
| `Instructor`                  | `1 : 0..*`    | `ActaPracticaInstructor` | Clase asociativa           | Cerrada                 | La función se clasifica mediante Tipo.                                                                                             |
| participación de `Instructor` | variable      | consecuencias económicas | Origen funcional económico | Cerrada conceptualmente | La participación puede originar consecuencias económicas; cuando exista ApunteContable podrá relacionarse mediante ApunteCausante. |

### 13.3. Empresa, Centro y organización

| Origen              | Multiplicidad | Destino                   | Naturaleza                                    | Estado                  | Observaciones                                                                                               |
|---------------------|---------------|---------------------------|-----------------------------------------------|-------------------------|-------------------------------------------------------------------------------------------------------------|
| `Empresa`           | `1 : 0..*`    | `Centro`                  | Asociación organizativa opcional desde Centro | Cerrada                 | Un Centro puede estar asociado a `0..1` Empresa y puede existir sin Empresa; no implica propiedad jurídica. |
| `Acta`              | `1 : 0..*`    | `ActaCentro`              | Clase asociativa                              | Cerrada                 | Permite varios Centros por Acta.                                                                            |
| `Centro`            | `1 : 0..*`    | `ActaCentro`              | Clase asociativa                              | Cerrada                 | La función en el Acta puede clasificarse mediante `Tipo`.                                                   |

Toda Acta deberá disponer de exactamente un ActaCentro cuya clasificación corresponda a Centro principal.

El Centro principal deberá obtenerse a partir de ActaCentro y no mediante una referencia adicional independiente desde Acta.

De este modo se mantiene una única fuente de verdad para la participación y clasificación de Centros dentro del Acta.

ActaCentro constituye la relación contextual con información propia mediante la que se representa la participación de un Centro en un Acta.

Cuando un mismo Centro desempeñe varias funciones diferenciadas en una misma Acta podrán existir varios ActaCentro, siempre que cada uno represente una participación funcional distinta clasificada mediante `Tipo`.

La coincidencia de Acta y Centro no constituirá por sí sola duplicidad cuando la función desempeñada sea diferente.

### 13.4. Configuracion y Empresa

| Origen          | Multiplicidad | Destino               | Naturaleza                  | Estado                                                     | Observaciones                                                                                                       |
|-----------------|---------------|-----------------------|-----------------------------|------------------------------------------------------------|---------------------------------------------------------------------------------------------------------------------|
| `Empresa`       | `1`           | `Configuracion`       | Asociación de configuración | Cerrada                                                    | Toda Empresa tiene exactamente una Configuracion asignada.                                                          |
| `Configuracion` | `0..*`        | `Empresa`             | Configuración compartible   | Cerrada                                                    | Una misma Configuracion puede ser utilizada por múltiples Empresas.                                                 |
| `Configuracion` | variable      | conceptos del dominio | Valores predeterminados     | Cerrada conceptualmente / representación técnica pendiente | Puede proporcionar valores de referencia o predeterminados sin materializar automáticamente relaciones funcionales. |

La Configuracion asignada podrá ser la general `1` o una específica.

Cuando sea específica, los valores ausentes deberán resolverse mediante la Configuracion general `1`.

La configuración efectiva constituye un resultado conceptual y no una segunda relación persistente Empresa–Configuracion.

### 13.5. Plantilla de Acta

| Origen              | Multiplicidad | Destino             | Naturaleza                       | Estado  | Observaciones                                                                                                                     |
|---------------------|---------------|---------------------|----------------------------------|---------|-----------------------------------------------------------------------------------------------------------------------------------|
| `Plantilla de Acta` | `0..1`        | `Título`            | Asociación opcional              | Cerrada | Una plantilla puede ser genérica; cuando sea específica se asocia como máximo a un Título.                                        |
| `Título`            | `1 : 0..*`    | `Plantilla de Acta` | Asociación opcional              | Cerrada | Un Título puede disponer de múltiples plantillas específicas.                                                                     |
| `Plantilla de Acta` | `1 : 0..*`    | `Acta`              | Relación de origen               | Cerrada | un Acta puede no proceder de ninguna plantilla.                                                                                  |
| `Acta`              | `0..1`        | `Plantilla de Acta` | Referencia de origen             | Cerrada | La plantilla no es requisito de existencia.                                                                                       |
| `Plantilla de Acta` | `1 : 0..*`    | `PlantillaRecurso`  | Previsión reutilizable           | Cerrada | PlantillaRecurso puede utilizar una combinación de mecanismos según la naturaleza del recurso.                                    |
| `Plantilla de Acta` | `0..1`        | `Centro`            | Centro principal previsto        | Cerrada | Representa un valor previsto; si se acepta al crear el Acta se materializa mediante ActaCentro clasificado como Centro principal. |
| `Plantilla de Acta` | `1 : 0..*`    | `PlantillaPractica` | Practica prevista                | Cerrada | Representa una definición reutilizable de una Practica que podrá materializarse como ActaPractica.                                |
| `Practica`          | `1 : 0..*`    | `PlantillaPractica` | Práctica prevista                | Cerrada | Una misma Practica puede formar parte de distintas plantillas.                                                                    |
| `PlantillaRecurso`  | `0..1`        | `PlantillaPractica` | Recursos previstos para práctica | Cerrada | Un PlantillaRecurso puede ser general o pertenecer a una única PlantillaPractica.                                                 |
| `PlantillaPractica` | `1 : 0..*`    | `PlantillaRecurso`  | Recursos previstos para práctica | Cerrada | Puede disponer de cero o varios recursos específicos; ambos conceptos deberán pertenecer a la misma Plantilla de Acta.            |

Una Plantilla de Acta podrá existir sin estar asociada a un Título.

Las plantillas no asociadas a Título podrán utilizarse para preparar elementos reutilizables independientes de una titulación concreta, como recursos, Instructores, prácticas, Centros, Buques, lugares o planificación relativa.

Cuando una Plantilla de Acta esté destinada específicamente a un Título podrá asociarse a dicho Título.

Una Plantilla de Acta no deberá estar asociada simultáneamente a más de un Título.

Cuando una definición de plantilla resulte reutilizable para diferentes Títulos deberá mantenerse como plantilla genérica y las particularizaciones correspondientes deberán aplicarse en el contexto concreto.

### 13.6. Título, requisitos y prácticas

| Origen             | Multiplicidad | Destino                   | Naturaleza                 | Estado                  | Observaciones                                                                                                    |
|--------------------|---------------|---------------------------|----------------------------|-------------------------|------------------------------------------------------------------------------------------------------------------|
| `Título`           | `0..* : 0..*` | `Normativa`               | Fundamentación normativa   | Cerrada conceptualmente | Asociación N:M simple mientras no sea necesario conservar información propia de la combinación Título–Normativa. |
| `Título`           | `1 : 0..*`    | `TituloPractica`          | Exigencia                  | Cerrada                 | Define las prácticas o cursos exigibles para el Título.                                                          |
| `Requisito`         | generalización | `Prerrequisito`           | Especialización            | Cerrada                 | Todo Prerrequisito es un Requisito con semántica temporal previa; no todo Requisito es Prerrequisito.                              |
| `AlumnoActa`        | `1 : 0..*`    | `CumplimientoRequisito`   | Cumplimiento individual    | Cerrada conceptualmente | Conserva el hecho por el que el AlumnoActa satisface una condición aplicable.                                                       |
| `Requisito`         | `1 : 0..*`    | `CumplimientoRequisito`   | Condición satisfecha       | Cerrada conceptualmente | Incluye Prerrequisito por especialización.                                                                                          |
| `AlumnoActa`        | `1 : 0..*`    | `Reconocimiento`           | Decisión contextual        | Cerrada conceptualmente | Cada Reconocimiento pertenece a un contexto académico de destino.                                                                   |
| `Reconocimiento`    | `0..1 : 0..1`    | `CumplimientoRequisito`   | Fundamento                 | Cerrada conceptualmente | Solo cuando el reconocimiento sea suficiente para satisfacer un Requisito; puede no existir para otros efectos o destinos.          |
| `Practica`         | `1 : 0..*`    | `TituloPractica`          | Exigencia                  | Cerrada                 | Una Practica puede exigirse para distintos Títulos.                                                              |
| `Acta`             | `1 : 0..*`    | `ActaPractica`            | Realización contextual     | Cerrada                 | Representa la práctica o curso dentro de un Acta.                                                               |
| `Practica`         | `1 : 0..*`    | `ActaPractica`            | Instanciación funcional    | Cerrada                 | Distingue la definición de su realización en Acta.                                                               |
| `AlumnoActa`       | `1 : 0..*`    | `AlumnoActaPractica`      | Participación individual   | Cerrada                 | Conserva asistencia, resultado, incidencias y demás información individual.                                      |
| `ActaPractica`     | `1 : 0..*`    | `AlumnoActaPractica`      | Participación individual   | Cerrada                 | Una misma ActaPractica puede incluir múltiples AlumnoActa mediante AlumnoActaPractica.                           |
| `ActaPractica`     | `1 : 0..*`    | `ActaPracticaInstructor`  | Participación contextual   | Cerrada                 | Independiente de ActaInstructor.                                                                                 |
| `Instructor`       | `1 : 0..*`    | `ActaPracticaInstructor`  | Participación contextual   | Cerrada                 | La función se clasifica mediante Tipo.                                                                           |
| `ActaPractica`     | variable      | `Buque`                   | Utilización efectiva       | Cerrada conceptualmente | No se deduce únicamente de ActaBuque.                                                                            |
| `ActaPractica`     | `0..1`        | `LugarPractica`           | Lugar efectivo             | Cerrada conceptualmente | Conserva el lugar realmente utilizado cuando corresponda.                                                        |
| antecedente válido | variable      | cumplimiento de requisito | Reconocimiento / evidencia | Cerrada conceptualmente | Puede utilizar histórico interno, AlumnoActaPractica, Documento, Resultado u otro antecedente admitido.          |

### 13.7. Exámenes y evaluación

| Origen                     | Multiplicidad | Destino                    | Naturaleza                                    | Estado                  | Observaciones                                                                                                                                                                              |
|----------------------------|---------------|----------------------------|-----------------------------------------------|-------------------------|--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| `Título`                   | `1 : 0..*`    | `TituloExamenModulo`       | Asociación estructural                        | Cerrada                 | Solo cuando el examen aplicable use módulos.                                                                                                                                               |
| `Título`                   | `1 : 0..*`    | `TituloExamenMateria`      | Asociación estructural                        | Cerrada                 | Las materias pertenecen al contexto de examen del Título, exista o no estructura modular.                                                                                                  |
| `TituloExamenModulo`       | `1 : 0..*`    | `TituloExamenMateria`      | Agrupación estructural opcional desde Materia | Cerrada conceptualmente | Una TituloExamenMateria puede pertenecer a `0..1` TituloExamenModulo; un módulo podrá no disponer de materias cuando su estructura evaluable no las requiera.                              |
| `AlumnoActa`               | `1 : 0..*`    | `AlumnoExamenModulo`       | Resultado parcial                             | Cerrada conceptualmente | Cada AlumnoExamenModulo pertenece a un único AlumnoActa; el seguimiento por módulos es opcional.                                                                                           |
| `TituloExamenModulo`       | `1 : 0..*`    | `AlumnoExamenModulo`       | Referencia de estructura                      | Cerrada conceptualmente | Conserva resultado individual.                                                                                                                                                             |
| `AlumnoActa`               | `1 : 0..*`    | `AlumnoExamenMateria`      | Resultado detallado                           | Cerrada conceptualmente | Cada AlumnoExamenMateria pertenece a un único AlumnoActa; solo existe cuando se necesita detalle por materia.                                                                              |
| `TituloExamenMateria`      | `1 : 0..*`    | `AlumnoExamenMateria`      | Referencia de estructura                      | Cerrada conceptualmente | Permite controlar materias pendientes.                                                                                                                                                     |
| `Título`                   | `1 : 0..*`    | `TituloConvocatoriaExamen` | Convocatoria oficial                          | Cerrada                 | Cada convocatoria pertenece al contexto de examen de un Título.                                                                                                                            |
| `Acta`                     | `0..1`        | `TituloConvocatoriaExamen` | Convocatoria prevista                         | Cerrada                 | el Acta puede prepararse para una convocatoria sin obligar a todos sus alumnos.                                                                                                            |
| `TituloConvocatoriaExamen` | `1 : 0..*`    | `Acta`                     | Convocatoria prevista                         | Cerrada                 | Una misma convocatoria podrá ser referencia prevista de varias Actas.                                                                                                                      |
| `AlumnoActa`               | `1 : 0..*`    | `AlumnoActaConvocatoria`   | Participación administrativa/académica        | Cerrada                 | Conserva participación administrativa, admisión, presentación, incidencias, Documento, Estado y referencia al LugarExamen efectivo; las tasas se representan mediante el modelo económico. |
| `TituloConvocatoriaExamen` | `1 : 0..*`    | `AlumnoActaConvocatoria`   | Convocatoria efectiva                         | Cerrada                 | Identifica la convocatoria elegida por cada AlumnoActa.                                                                                                                                    |
| `TituloConvocatoriaExamen` | `0..* : 0..*` | `LugarExamen`              | Lugares oficiales disponibles                 | Cerrada conceptualmente | Puede disponer de varios lugares.                                                                                                                                                          |
| `AlumnoActaConvocatoria`   | `0..1`        | `LugarExamen`              | Lugar efectivo                                | Cerrada conceptualmente | Permite conservar el lugar asignado o utilizado por el AlumnoActaConvocatoria.                                                                                                             |
| `AlumnoActaConvocatoria`   | `1 : 0..1`    | resultado general de Examen | Resultado global de la participación           | Cerrada conceptualmente | Cuando exista Resultado general oficial, su procedencia queda determinada por la participación concreta.                                                                                   |
| `AlumnoExamenModulo`       | `1`           | `AlumnoActaConvocatoria`   | Convocatoria de obtención                     | Cerrada conceptualmente | Obligatoria cuando el registro representa un Resultado oficial de módulo; el AlumnoActa deberá coincidir.                                                                                  |
| `AlumnoExamenMateria`      | `1`           | `AlumnoActaConvocatoria`   | Convocatoria de obtención                     | Cerrada conceptualmente | Obligatoria cuando el registro representa un Resultado oficial de materia; el AlumnoActa deberá coincidir.                                                                                 |
| `AlumnoActaConvocatoria`   | `1 : 0..*`    | `RevisionResultadoExamen`  | Revisión / rectificación                      | Cerrada conceptualmente | Cada actuación pertenece a una participación concreta y no constituye por sí misma un nuevo intento.                                                                                       |
| `RevisionResultadoExamen`  | `0..1`        | `AlumnoExamenModulo`       | Resultado parcial afectado                    | Cerrada conceptualmente | Se utiliza cuando la actuación afecta específicamente a un módulo.                                                                                                                          |
| `RevisionResultadoExamen`  | `0..1`        | `AlumnoExamenMateria`      | Resultado detallado afectado                  | Cerrada conceptualmente | Se utiliza cuando la actuación afecta específicamente a una materia.                                                                                                                        |

### 13.8. Buques y recursos

| Origen              | Multiplicidad | Destino            | Naturaleza              | Estado                                                     | Observaciones                                                                                                              |
|---------------------|---------------|--------------------|-------------------------|------------------------------------------------------------|----------------------------------------------------------------------------------------------------------------------------|
| `Acta`              | `1 : 0..*`    | `ActaBuque`        | Asignación              | Cerrada                                                    | ActaBuque conserva periodo, finalidad, condiciones y comprobaciones.                                                       |
| `Buque`             | `1 : 0..*`    | `ActaBuque`        | Asignación              | Cerrada                                                    | Un Buque puede asignarse a diferentes Actas a lo largo del tiempo.                                                         |
| `Buque`             | `0..1`        | `Centro`           | Referencia organizativa | Cerrada                                                    | Centro de referencia no equivale a base física ni propiedad.                                                               |
| `Buque`             | `1 : 0..*`    | `BuqueBase`        | Base física temporal    | Cerrada                                                    | Conserva la evolución histórica de las bases del Buque.                                                                    |
| `Plantilla de Acta` | `1 : 0..*`    | `PlantillaRecurso` | Recurso previsto        | Cerrada conceptualmente                                    | La materialización depende de la naturaleza del recurso.                                                                   |
| `Configuracion`     | variable      | `Buque`            | Valor predeterminado    | Cerrada conceptualmente / representación técnica pendiente | No implica asignación efectiva.                                                                                            |
| `Vehiculo`          | variable      | `Desplazamiento`   | Utilización logística   | Cerrada conceptualmente                                    | Conserva el vehículo efectivamente utilizado cuando corresponda.                                                           |
| `Remolque`          | variable      | `Desplazamiento`   | Utilización logística   | Cerrada conceptualmente                                    | Conserva el remolque efectivamente utilizado.                                                                              |
| `Buque`             | variable      | `Desplazamiento`   | Elemento transportado   | Cerrada conceptualmente                                    | Cuando el Buque sea trasladado.                                                                                            |
| `Acta`              | variable      | `Desplazamiento`   | Contexto                | Cerrada conceptualmente                                    | El traslado puede justificarse por un Acta.                                                                               |
| `ActaPractica`      | variable      | `Desplazamiento`   | Contexto                | Cerrada conceptualmente                                    | El traslado puede justificarse por una práctica concreta.                                                                  |
| `Persona`           | variable      | `Desplazamiento`   | Participación logística | Cerrada conceptualmente                                    | La función se clasifica mediante Tipo.                                                                                     |
| `ActaPractica`      | variable      | `Buque`            | Utilización efectiva    | Cerrada conceptualmente / representación pendiente         | Podrá requerir una relación con información propia para duración, función, incidencias u otras condiciones de utilización. |
| `Buque`             | `0..* : 0..*` | `Remolque`         | Compatibilidad          | Cerrada conceptualmente / representación pendiente         | Compatibilidad no implica utilización efectiva.                                                                            |
| `Remolque`          | `0..* : 0..*` | `Vehiculo`         | Compatibilidad          | Cerrada conceptualmente / representación pendiente         | Compatibilidad no implica utilización efectiva.                                                                            |

### 13.9. Calendario y fechas

| Origen                     | Multiplicidad | Destino            | Naturaleza                   | Estado                                                     | Observaciones                                                                                                                                  |
|----------------------------|---------------|--------------------|------------------------------|------------------------------------------------------------|------------------------------------------------------------------------------------------------------------------------------------------------|
| conceptos fechables        | `1 : 0..*`    | `Fecha`            | Hecho temporal funcional     | Cerrada                                                    | Fecha constituye el mecanismo transversal para las fechas funcionales; su persistencia polimórfica constituye una decisión firme del proyecto. |
| `Fecha`                    | `1`           | `Tipo`             | Clasificación temporal       | Cerrada                                                    | Toda Fecha deberá clasificarse mediante exactamente un Tipo; un Tipo podrá clasificar múltiples Fechas.                                        |
| `TituloConvocatoriaExamen` | `1 : 0..*`    | periodos/plazos    | Información propia           | Cerrada conceptualmente                                    | Puede conservar matrícula, celebración y otros periodos o plazos cuando correspondan.                                                          |
| actividad                  | variable      | planificación      | Relación temporal            | Cerrada conceptualmente / representación técnica pendiente | Diferenciar previsto, confirmado y efectivo.                                                                                                   |
| conceptos del dominio      | variable      | `EventoCalendario` | Planificación / coordinación | Cerrada conceptualmente                                    | EventoCalendario se utiliza cuando exista información operativa propia; no sustituye Fecha ni el hecho funcional origen.                       |

### 13.10. Documentación

| Origen                | Multiplicidad | Destino                   | Naturaleza             | Estado                                                     | Observaciones                                                                  |
|-----------------------|---------------|---------------------------|------------------------|------------------------------------------------------------|--------------------------------------------------------------------------------|
| requisito             | variable      | requisito documental      | Exigencia              | Cerrada conceptualmente                                    | Define qué debe acreditarse.                                                   |
| Requisito documental  | variable      | `Documento`               | Evidencia              | Cerrada conceptualmente / representación técnica pendiente | Permite conservar revisión, aceptación u otras condiciones del uso documental. |
| conceptos del dominio | variable      | `Documento`               | Asociación transversal | Cerrada conceptualmente / representación técnica pendiente | Documento puede vincularse a conceptos de distinta naturaleza.                 |
| evidencia interna     | variable      | Cumplimiento de requisito | Evidencia funcional    | Cerrada conceptualmente                                    | No requiere duplicar un documento externo.                                     |

### 13.11. Notificaciones y comunicaciones

| Origen                  | Multiplicidad | Destino                    | Naturaleza              | Estado                                                     | Observaciones                                                                                                                                                    |
|-------------------------|---------------|----------------------------|-------------------------|------------------------------------------------------------|------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| hecho del dominio       | variable      | `Notificacion`             | Causante                | Cerrada conceptualmente / representación técnica pendiente | La Notificacion puede originarse en hechos de distinta naturaleza.                                                                                               |
| `Notificacion`          | `1 : 0..*`    | `NotificacionDestinatario` | Comunicación individual | Cerrada                                                    | Una Notificacion podrá existir antes de materializar destinatarios; cuando sea comunicada efectivamente deberá disponer de al menos un NotificacionDestinatario. |
| `Persona`               | `1 : 0..1`    | `PreferenciaComunicacion`  | Configuración personal  | Cerrada                                                    | Permite canal preferente, permitido, excluido, horarios y demás condiciones.                                                                                     |
| `Recordatorio`          | `1 : 0..*`    | `Notificacion`             | Generación              | Cerrada conceptualmente                                    | Recordatorio planifica; Notificacion representa la comunicación generada.                                                                                        |
| `Notificacion`          | `0..1`        | `Recordatorio`             | Origen de aviso         | Cerrada conceptualmente                                    | Una Notificacion puede proceder de un Recordatorio o generarse directamente por otro hecho o regla.                                                              |
| `PlantillaNotificacion` | `1 : 0..*`    | `Notificacion`             | Origen de contenido     | Cerrada conceptualmente                                    | Los cambios de plantilla no modifican Notificaciones históricas.                                                                                                 |
| `Notificacion`          | `0..1`        | `PlantillaNotificacion`    | Plantilla de origen     | Cerrada conceptualmente                                    | Una Notificacion también podrá generarse sin PlantillaNotificacion.                                                                                              |

### 13.12. Economía

| Origen                          | Multiplicidad                        | Destino               | Naturaleza                   | Estado                                   | Observaciones                                                                                                                           |
|---------------------------------|--------------------------------------|-----------------------|------------------------------|------------------------------------------|-----------------------------------------------------------------------------------------------------------------------------------------|
| `AlumnoActa`                    | `0..1 : 0..*`                        | `ObligacionEconomica` | Contexto económico                   | Cerrada conceptualmente                  | Representa las obligaciones económicas derivadas de la participación; no impide obligaciones originadas en otros contextos del dominio. |
| `Pago`                          | `1 : 0..*`                           | `PagoObligacion`      | Aplicación económica         | Clase asociativa cerrada conceptualmente | Permite distribuir un Pago entre una o varias ObligacionEconomica.                                                                      |
| `ObligacionEconomica`           | `1 : 0..*`                           | `PagoObligacion`      | Satisfacción total o parcial | Clase asociativa cerrada conceptualmente | Una ObligacionEconomica puede satisfacerse mediante varios Pagos.                                                                       |
| `ApunteContable`                | `1 : 1..*`                           | `ApunteCausante`      | Trazabilidad económica       | Cerrada                                  | Todo apunte tiene al menos un causante.                                                                                                 |
| `ApunteCausante`                | exactamente uno principal por apunte | causante del dominio  | Causante principal           | Cerrada                                  | Otros causantes pueden mantenerse como secundarios.                                                                                     |
| hecho o participación funcional | variable                             | `ApunteCausante`      | Causante económico           | Cerrada conceptualmente                  | Cuando exista ApunteContable, permite identificar el hecho funcional que lo justifica.                                                  |
| tasa oficial externa            | variable                             | organismo competente  | Obligación externa           | Cerrada                                  | Puede pagarse completamente fuera del Sistema y no generar ApunteContable.                                                                  |

Cada PagoObligacion deberá relacionar exactamente un Pago con exactamente una ObligacionEconomica y podrá conservar el importe aplicado y demás información propia de dicha aplicación.

### 13.13. Clasificación, seguridad y auditoría

| Origen               | Multiplicidad | Destino      | Naturaleza                  | Estado                                                     | Observaciones                                                                                                                      |
|----------------------|---------------|--------------|-----------------------------|------------------------------------------------------------|------------------------------------------------------------------------------------------------------------------------------------|
| `Tipo` hijo          | `0..1`        | `Tipo` padre | Jerarquía autorreferenciada | Cerrada                                                    | Un Tipo puede disponer de cero o un Tipo padre.                                                                                    |
| `Tipo` padre         | `0..*`        | `Tipo` hijo  | Jerarquía autorreferenciada | Cerrada                                                    | Un Tipo puede disponer de múltiples Tipos hijos.                                                                                   |
| nodo anclaje `Tipo`  | jerárquica    | descendientes de rama | Pertenencia a rama | Cerrada conceptualmente | Se obtiene por la jerarquía padre-hijo; no exige asociación adicional. |
| elemento asociado de `Tipo` | contextual    | subárbol admitido | Contrato de clasificación | Cerrada conceptualmente / representación posterior | La validez depende del elemento asociado y no de un `seleccionable` global. |
| `Usuario`            | `1 : 1..*`    | `UsuarioRol` | Autorización                | Clase asociativa cerrada                                   | Todo Usuario deberá disponer de al menos un UsuarioRol; podrá disponer de varios cuando tenga asignados varios Roles.              |
| `Rol`                | `1 : 0..*`    | `UsuarioRol` | Autorización                | Clase asociativa cerrada                                   | Un Rol puede estar asignado a múltiples Usuarios o no estar todavía asignado.                                                      |
| `Rol`                | `1 : 0..*`    | `PermisoRol` | Autorización                | Clase asociativa cerrada                                   | PermisoRol materializa la asignación de Permisos al Rol y conserva información propia.                                             |
| `Permiso`            | `1 : 0..*`    | `PermisoRol` | Autorización                | Clase asociativa cerrada                                   | Un Permiso puede formar parte de distintos Roles.                                                                                  |
| `Usuario`            | `0..*`        | `Auditoria`  | Actor                       | Cerrada                                                    | Un Usuario puede originar múltiples registros de Auditoria.                                                                        |
| `Auditoria`          | `0..1`        | `Usuario`    | Usuario actor               | Cerrada                                                    | Una actuación automática puede carecer de Usuario actor.                                                                           |
| elementos auditables | variable      | `Auditoria`  | Elemento auditado           | Cerrada conceptualmente / representación técnica pendiente | Diferentes conceptos pueden ser objeto de Auditoria; la representación técnica de esta asociación transversal permanece pendiente. |

### 13.14. Interpretación del inventario

Las multiplicidades incluidas en este inventario son conceptuales.

No deberán utilizarse por sí solas para generar automáticamente:

* claves foráneas;
* tablas intermedias;
* asociaciones ORM;
* restricciones físicas;
* ni decisiones de borrado.

Las relaciones conceptualmente consolidadas deberán utilizarse como base para construir y revisar el modelo UML.

Cuando una relación se encuentre conceptualmente cerrada pero su representación técnica continúe pendiente, dicha situación no deberá interpretarse como una duda sobre su significado funcional.

Las decisiones exclusivamente técnicas —como claves foráneas, tablas intermedias, restricciones físicas u otros mecanismos de persistencia— deberán adoptarse en las fuentes responsables respetando las relaciones consolidadas en este documento.

Cuando una decisión técnica ya esté expresamente consolidada, `DOM-003` deberá reflejarla sin redefinir sus detalles físicos.

Este es el caso de la persistencia polimórfica de `Fecha`, cuyo significado conceptual se define en `DOM-003` y cuyos detalles físicos corresponden a `NOM-003` y al diseño de datos.

Las decisiones históricas podrán mantenerse como referencia, pero no prevalecerán sobre las decisiones activas consolidadas.

---

## 14. Trazabilidad

El modelo conceptual deberá mantenerse trazable con la documentación de dominio que justifica sus conceptos y relaciones.

La trazabilidad deberá permitir comprender por qué existe un concepto o relación sin depender exclusivamente de la estructura UML posterior.

### 14.1. Trazabilidad con DOM-000

`DOM-000 — Mapa del dominio` proporciona la visión funcional general de los ámbitos, conceptos y responsabilidades principales.

Las relaciones de DOM-003 deberán ser coherentes con dicha visión.

Cuando DOM-003 introduzca mayor precisión deberá considerarse una especialización del conocimiento general documentado en DOM-000 y no una sustitución silenciosa de su significado.

### 14.2. Trazabilidad con DOM-001

Los nombres y significados utilizados en DOM-003 deberán respetar los términos canónicos establecidos en `DOM-001 — Glosario del dominio`.

No deberán introducirse sin justificación:

* sinónimos innecesarios;
* conceptos históricos retirados;
* términos técnicos presentados como conceptos del dominio;
* ni usos ambiguos de términos que tengan significado canónico específico.

En particular, `Rol` deberá mantenerse reservado a su significado de seguridad y autorización.

### 14.3. Trazabilidad con DOM-002

Las relaciones y restricciones conceptuales deberán poder justificarse mediante las reglas de negocio correspondientes cuando existan.

Las referencias `RN-*` incluidas en los apartados anteriores permiten identificar reglas especialmente relevantes.

La ausencia de una referencia explícita no implicará que una relación carezca de soporte funcional.

Cuando resulte necesario para comprender una decisión relevante, deberán incorporarse referencias a las reglas `RN-*` que la justifican o condicionan.

### 14.4. Trazabilidad con documentación histórica

La documentación de versiones anteriores constituye una fuente de conocimiento para recuperar:

* relaciones;
* multiplicidades;
* clases asociativas;
* atributos funcionales;
* restricciones;
* decisiones;
* y necesidades previamente identificadas.

No obstante, las estructuras históricas no deberán trasladarse automáticamente al modelo actual.

Cuando DOM-003 se aparte de una decisión histórica deberá prevalecer la decisión conceptual actual cuando esté suficientemente justificada.

Las discrepancias que requieran análisis deberán documentarse expresamente, evitando reintroducir como abiertas decisiones conceptuales ya consolidadas.

### 14.5. Trazabilidad con normativa

Cuando una relación o estructura del dominio proceda de normativa deberá poder conservarse referencia suficiente a su origen.

Esto resulta especialmente relevante para:

* condiciones de Título;
* prerrequisitos;
* TituloPractica;
* estructura de Examen;
* módulos y materias;
* TituloConvocatoriaExamen;
* vigencia y Fechas funcionales;
* Documento y requisitos documentales;
* tasas;
* y demás requisitos regulados.

`DOM-003` no sustituye la Normativa oficial.

Su finalidad es representar conceptualmente las necesidades que dicha Normativa introduce en el dominio.

### 14.6. Trazabilidad con el modelo UML

El modelo UML deberá construirse y revisarse a partir de los conceptos y relaciones consolidados en `DOM-003`.

Cada clase UML relevante deberá poder relacionarse con:

* el concepto que representa;
* las relaciones que materializa;
* las responsabilidades que asume;
* y, cuando corresponda, las reglas `RN-*` que justifican su existencia o comportamiento.

Una clase histórica no deberá mantenerse en UML únicamente porque existiera en versiones anteriores.

Del mismo modo, un concepto consolidado en `DOM-003` no deberá desaparecer del modelo UML sin justificar cómo se representa su responsabilidad.

La representación UML podrá utilizar asociaciones, clases asociativas, generalizaciones, composiciones u otros mecanismos adecuados, siempre que preserve el significado conceptual establecido en este documento.

### 14.7. Trazabilidad con el modelo de datos

`DOM-003` no define por sí mismo:

* tablas;
* claves primarias;
* claves foráneas;
* índices;
* constraints;
* nombres físicos;
* ni mecanismos generales de persistencia.

El modelo de datos deberá poder representar las relaciones conceptuales aquí definidas.

Una relación conceptual N:M no determina por sí sola una tabla concreta.

Una relación transversal no obliga por sí sola a utilizar polimorfismo, salvo cuando dicha decisión técnica haya sido consolidada expresamente por las fuentes responsables del proyecto.

La persistencia polimórfica de `Fecha` constituye una decisión ya consolidada.

Su significado conceptual, cardinalidades y responsabilidad se definen en `DOM-003`.

Los detalles físicos de dicha persistencia corresponden a `NOM-003` y a la documentación responsable del diseño de datos.

Para otras relaciones transversales, como Documento, Auditoria, ApunteCausante u origen de Notificacion, la representación técnica deberá determinarse respetando la semántica e integridad definidas en este documento.

Las decisiones técnicas deberán justificar cómo preservan:

* cardinalidades;
* identidad;
* integridad;
* histórico;
* trazabilidad;
* y responsabilidades conceptuales.

---

## 15. Criterios de representación conceptual

### 15.1. Finalidad y clasificación

Este inventario clasifica responsabilidades conceptuales. No constituye por sí solo un inventario exhaustivo del estado material del modelo UML.

Su finalidad no es convertir automáticamente todos los términos de dominio en clases, sino clasificar las responsabilidades ya consolidadas para que la fase UML pueda decidir su representación sin volver a reconstruir el dominio desde cero.

Se distinguen cuatro situaciones:

* **clase candidata confirmada:** el concepto dispone de identidad, responsabilidad, información, ciclo de vida o relaciones suficientes para justificar representación UML propia;
* **relación o clase asociativa candidata confirmada:** la responsabilidad nace de una relación y conserva información propia suficiente para justificar representación UML propia;
* **concepto cuya representación UML permanece condicionada:** el significado funcional está reconocido, pero todavía debe decidirse si necesita clase, asociación, restricción, derivación u otro mecanismo;
* **concepto que no deberá convertirse por defecto en clase:** su responsabilidad corresponde a una clasificación mediante `Tipo`, una función contextual, un valor derivado, una vista conceptual o una abstracción que no posee identidad propia suficiente.

La clasificación de este apartado no determina todavía tablas, claves, índices ni estrategia de persistencia.

### 15.2. Clases candidatas confirmadas por identidad o responsabilidad propia

| Ámbito | Conceptos candidatos confirmados | Justificación estructural principal |
|---|---|---|
| Personas y acceso | `Persona`, `Alumno`, `Instructor`, `Usuario` | Identidad propia; `Alumno` e `Instructor` especializan `Persona`; `Usuario` conserva identidad de acceso independiente. |
| Organización | `Empresa`, `Centro`, `Configuracion` | Responsabilidad organizativa, relaciones propias y evolución independiente. |
| Núcleo académico | `Titulo`, `Acta`, `Normativa`, `Practica` | Definiciones o hechos centrales con identidad y relaciones propias. |
| Plantillas de Acta | Plantilla de Acta | Definición reutilizable con identidad propia, origen de múltiples Actas y relaciones con previsiones específicas. |
| Formación teórica | `ProgramaTeorico`, `ContenidoTeorico`, `ActividadTeorica` | Definición académica, estructura docente y realización concreta diferenciadas. |
| Composición de práctica | `ProgramaPractica`, `ContenidoPractica`, `ActaPractica`, `TramoActaPractica`, `RealizacionPracticaCombinada` | Definición interna y hechos de realización con identidad cuando su granularidad resulte necesaria. |
| Evaluación y examen | `TituloExamenModulo`, `TituloExamenMateria`, `TituloConvocatoriaExamen`, `RevisionResultadoExamen` | Estructura evaluable, convocatoria oficial y actuación de revisión con identidad e histórico propios. |
| Recursos y logística | `Buque`, `Vehiculo`, `Remolque`, `Desplazamiento`, `LugarPractica`, `LugarExamen` | Recursos o hechos operativos con identidad, condiciones y relaciones propias. |
| Tiempo y planificación | `Fecha`, `EventoCalendario` | Hecho temporal funcional y planificación operativa transversal diferenciados. |
| Documentación y contacto | `Documento`, `Direccion`, `Email`, `Telefono` | Información transversal reutilizable que necesita identidad o multiplicidad propia en los contextos definidos. |
| Comunicaciones | `Notificacion`, `Recordatorio`, `PlantillaNotificacion`, `PreferenciaComunicacion` | Comunicación concreta, planificación de aviso, definición reutilizable y preferencias con responsabilidad propia. |
| Economía | `ObligacionEconomica`, `Pago`, `ApunteContable` | Hechos económicos diferenciados con identidad, relaciones e histórico propios. |
| Clasificación y seguridad | `Tipo`, `Rol`, `Permiso`, `Auditoria` | Clasificación jerárquica, autorización y trazabilidad con responsabilidad propia. |

La presencia de un concepto en esta tabla significa que su responsabilidad deberá aparecer de forma reconocible en el modelo UML. No implica todavía una correspondencia uno a uno con una tabla física.

### 15.3. Relaciones y clases asociativas candidatas confirmadas

Las siguientes responsabilidades nacen de una participación, asignación, aplicación o relación que dispone de información propia. Salvo nueva evidencia en contrario, deberán representarse en UML mediante una clase, clase asociativa u otro elemento estructural equivalente que preserve su identidad funcional:

| Ámbito | Relación o concepto relacional | Extremos o responsabilidad |
|---|---|---|
| Participación académica | `AlumnoActa` | participación de `Alumno` en `Acta`; constituye el contexto individual académico. |
| Evolución académica | `AlumnoActaTraslado` | relación histórica entre `AlumnoActa` de origen y destino. |
| Instructor | `ActaInstructor` | participación general de `Instructor` en `Acta`. |
| Instructor | `AlumnoActaInstructor` | participación o atención del `Instructor` respecto de un `AlumnoActa`. |
| Instructor y práctica | `ActaPracticaInstructor` | participación del `Instructor` en una `ActaPractica`. |
| Instructor y teoría | `ActividadTeoricaInstructor` | intervención efectiva del `Instructor` en una `ActividadTeorica`. |
| Organización | `ActaCentro` | participación de `Centro` en `Acta`, incluida su función contextual. |
| Requisitos de práctica | `TituloPractica` | exigencia de una `Practica` para un `Titulo` y sus condiciones propias. |
| Plantilla de práctica | `PlantillaPractica` | previsión reutilizable de una `Practica` en una Plantilla de Acta. |
| Plantilla teórica | `PlantillaActividadTeorica` | previsión reutilizable de futura `ActividadTeorica`. |
| Participación en práctica | `AlumnoActaPractica` | participación y Resultado individual respecto de `ActaPractica`. |
| Participación en teoría | `AlumnoActaActividadTeorica` | participación individual respecto de `ActividadTeorica`. |
| Examen oficial | `AlumnoActaConvocatoria` | participación individual en una `TituloConvocatoriaExamen`. |
| Resultado modular | `AlumnoExamenModulo` | situación o Resultado de `AlumnoActa` respecto de `TituloExamenModulo`, con procedencia de convocatoria cuando sea oficial. |
| Resultado por materia | `AlumnoExamenMateria` | situación o Resultado de `AlumnoActa` respecto de `TituloExamenMateria`, con procedencia de convocatoria cuando sea oficial. |
| Asignación de Buque | `ActaBuque` | asignación contextual de `Buque` a `Acta`. |
| Base de Buque | `BuqueBase` | base física temporal de `Buque`, con histórico propio. |
| Recursos de plantilla | `PlantillaRecurso` | previsión reutilizable de un recurso dentro de una Plantilla de Acta y, opcionalmente, de una `PlantillaPractica`. |
| Comunicación individual | `NotificacionDestinatario` | resultado de comunicar una `Notificacion` a un destinatario concreto. |
| Aplicación de pago | `PagoObligacion` | aplicación total o parcial de un `Pago` a una `ObligacionEconomica`. |
| Causante económico | `ApunteCausante` | relación de `ApunteContable` con el hecho o contexto que lo justifica. |
| Seguridad | `UsuarioRol` | asignación de `Rol` a `Usuario` con información propia. |
| Seguridad | `PermisoRol` | asignación de `Permiso` a `Rol` con información propia. |

La utilización del término «clase asociativa candidata» no obliga a utilizar en Visual Paradigm la notación UML de association class en todos los casos. La fase de representación deberá decidir si conviene una clase ordinaria conectada por asociaciones, una clase asociativa UML u otro mecanismo equivalente sin alterar el significado consolidado.

### 15.4. Conceptos cuya representación UML deberá cerrarse antes o durante el primer modelo de clases

Los siguientes conceptos disponen de significado funcional suficiente, pero todavía no justifican una decisión uniforme de representación:

| Concepto o relación | Estado previo a UML | Criterio de decisión |
|---|---|---|
| `Requisito` | clase candidata confirmada | Representa la definición de una condición exigible y permanece separado de su cumplimiento individual. |
| `Prerrequisito` | especialización confirmada de `Requisito` | Añade una restricción temporal previa estable; se representará mediante generalización UML. |
| `CumplimientoRequisito` | clase relacional/contextual confirmada | Conserva `AlumnoActa + Requisito + fundamento/evidencia + Fechas + trazabilidad` sin confundirse con la condición ni con la evidencia. |
| `Reconocimiento` | clase contextual confirmada | Conserva antecedente de origen, AlumnoActa de destino, condición de destino, evidencia, Fechas, alcance y procedencia de la decisión. |
| requisito documental / documentación acreditativa | representación condicionada | Debe distinguirse qué se exige de qué Documento se aporta y de la decisión de aceptación; puede requerir relación propia cuando existan Estado, vigencia o revisión. |
| relación `ActividadTeorica`–`ContenidoTeorico` | N:M simple por defecto | Solo necesitará clase asociativa si debe conservar orden, tiempo dedicado, cobertura u otra información propia. |
| relación `ActaPractica`–`ContenidoPractica` | N:M simple por defecto | Solo necesitará clase asociativa si debe conservar realización, duración, incidencias, evidencia o información propia por contenido. |
| correspondencia formación–Examen | N:M simple por defecto | `ContenidoTeorico` podrá relacionarse con `TituloExamenMateria` y, cuando sea necesario, `TituloExamenModulo`; no crear clase asociativa mientras la correspondencia no necesite datos propios. |
| compatibilidad `Buque`–`Remolque` | N:M simple por defecto | Crear relación con información propia únicamente si deben conservarse límites, condiciones, restricciones o vigencia. |
| compatibilidad `Remolque`–`Vehiculo` | N:M simple por defecto | Mismo criterio que la compatibilidad Buque–Remolque. |
| utilización efectiva `ActaPractica`–`Buque` | representación pendiente | Podrá requerir relación con información propia para duración, función, incidencias u otras condiciones de utilización. |
| relación transversal de `Documento` | concepto cerrado / representación técnica pendiente | UML deberá mostrar la responsabilidad transversal sin deducir todavía el mecanismo físico. |
| relación transversal de `Auditoria` | concepto cerrado / representación técnica pendiente | Igual criterio para elementos auditables heterogéneos. |
| origen de `Notificacion` | concepto cerrado / representación técnica pendiente | Debe conservarse el hecho causante cuando sea identificable sin crear una superclase artificial de todos los notificables. |
| referencias heterogéneas de `Configuracion` | concepto cerrado / representación técnica pendiente | Los valores configurables no deberán convertir `Configuracion` en contenedor universal ni obligar a una superclase técnica. |
| reglas del elemento asociado–`Tipo` | regla contextual / no clase por defecto | No crear `TipoConsumidor` salvo que aparezca identidad o configuración dinámica propia que justifique su existencia. |

Los cuatro primeros puntos han quedado estructuralmente cerrados mediante D7. Deberán incorporarse a la primera organización UML respetando las decisiones de generalización, identidad y trazabilidad aquí establecidas.

### 15.5. Conceptos que no deberán convertirse por defecto en clases UML independientes

No deberán crearse clases independientes únicamente por existir los siguientes términos en el dominio:

* `Estado` y `Resultado`, cuyos valores concretos deberán clasificarse mediante `Tipo` cuando corresponda y mantenerse en el hecho o relación al que pertenecen;
* `Examen` como mecanismo evaluativo general, mientras su estructura quede suficientemente representada mediante `TituloExamenModulo`, `TituloExamenMateria`, convocatoria, participación y Resultados;
* formación, evaluación, historial académico, situación académica final e histórico funcional, cuando actúen como conceptos agregados, derivados o reconstruibles a partir de hechos conservados;
* vigencia, ámbito de aplicación, requisito mínimo, tasa oficial, forma de pago, estado económico, pago externo, documento oficial, documento aportado, evidencia interna y documentación externa cuando funcionen como condición, función contextual, especialización semántica o clasificación de conceptos ya existentes y no necesiten identidad propia adicional;
* `Recurso` como superclase obligatoria de `Centro`, `Instructor`, `Buque`, `Vehiculo`, `Remolque`, lugares, materiales u otros elementos;
* funciones contextuales como Instructor principal, Centro principal, conductor, responsable de transporte, causante principal, canal efectivo u otras funciones que puedan representarse mediante la relación correspondiente y `Tipo` cuando resulte aplicable;
* rama de `Tipo`, nodo de anclaje, profundidad y reglas aplicables al elemento asociado como clases separadas cuando puedan derivarse o expresarse mediante la propia jerarquía y las reglas del elemento asociado;
* configuración efectiva como segunda entidad persistente distinta de la `Configuracion` asignada y su regla de fallback.

Esta exclusión es provisionalmente firme para el primer modelo UML. Solo deberá reabrirse si aparece una responsabilidad de identidad, histórico, comportamiento o relaciones propias que no pueda expresarse correctamente mediante los conceptos existentes.

### 15.6. Generalizaciones confirmadas y generalizaciones que no deben introducirse

Las generalizaciones conceptualmente confirmadas son:

`Persona`
`├── Alumno`
`└── Instructor`

y:

`Requisito`
`└── Prerrequisito`.

No deberá utilizarse herencia únicamente para reutilizar atributos.

En particular, el primer modelo no deberá introducir por defecto:

* una superclase `Recurso` para todos los elementos utilizables como recursos;
* una superclase `Actividad` para `ActividadTeorica`, `ActaPractica`, `Desplazamiento`, `EventoCalendario` u otros hechos solo porque puedan planificarse;
* una superclase `Resultado` para todos los registros que contienen una clasificación de Resultado;
* una superclase `Estado` para todos los conceptos que poseen Estado;
* especializaciones de Persona para funciones meramente contextuales;
* ni clases específicas `Radio`, `Vela`, `Seguridad`, `Navegacion`, `Motor` o `Maniobra` cuando dichas diferencias puedan mantenerse mediante `Practica`, composición interna y `Tipo` sin identidad funcional independiente.

### 15.7. Elementos aplazados expresamente a persistencia o diseño técnico

D6 no decide:

* tablas, claves primarias, claves foráneas, índices o constraints;
* persistencia de `nivel` de Tipo, que conceptualmente continúa siendo derivable;
* formato físico definitivo de `codigo` de Tipo;
* carga inicial, migraciones o actualización idempotente del catálogo base de Tipo;
* mecanismo físico de referencias transversales de Documento, Auditoria, ApunteCausante, Notificacion o Configuracion;
* estrategia física de relaciones N:M;
* estrategia de borrado lógico;
* tablas asociativas derivadas exclusivamente de necesidades relacionales;
* ni correspondencia directa entre cada clase UML candidata y una tabla.

La persistencia polimórfica de `Fecha` constituye una excepción ya decidida por las fuentes responsables y deberá respetarse cuando se aborde el modelo de datos.

### 15.8. Resultado de D6 y criterio de entrada a UML

Con este inventario el modelo dispone de una base suficientemente estable para iniciar la preparación UML estructural sin copiar el antiguo inventario de clases.

La fase UML deberá partir de este orden:

`conceptos y relaciones de DOM-003`
`-> inventario D6`
`-> normalización nominal conforme a NOM-002`
`-> organización en paquetes`
`-> asociaciones/generalizaciones/multiplicidades`
`-> documentación exacta de cada elemento en Visual Paradigm 17`
`-> atributos y operaciones únicamente cuando su responsabilidad esté justificada`.

D7 ha cerrado expresamente las decisiones estructurales sobre Requisito, Prerrequisito, CumplimientoRequisito y Reconocimiento. El siguiente paso puede centrarse en la organización inicial de paquetes y clases UML.

El modelo de datos continuará aplazado hasta disponer de una representación UML suficientemente estable.

### 15.9. Cierre D7 — Requisito, Prerrequisito, CumplimientoRequisito y Reconocimiento

D7 cierra el principal grupo estructural que D6 había dejado pendiente antes de consolidar el primer modelo UML académico.

Se adoptan las siguientes decisiones:

* `Requisito` se mantiene como clase candidata con identidad propia para representar la definición de una condición exigible.
* `Prerrequisito` se representa como especialización de `Requisito` porque existe una relación estable «es un» y su diferencia esencial es la obligatoriedad de estar satisfecho antes de un momento funcional determinado.
* `CumplimientoRequisito` se adopta como clase contextual con identidad funcional e histórica, vinculada exactamente a un AlumnoActa y un Requisito.
* `Reconocimiento` se adopta como clase contextual con identidad propia y no como atributo, Estado ni simple asociación implícita.
* evidencia, antecedente y condición de destino pueden ser heterogéneos; no se crean superclases artificiales `Evidencia`, `Antecedente` o `Condicion` únicamente para unificar referencias.
* Reconocimiento y CumplimientoRequisito permanecen diferenciados: el primero es la decisión de reutilización de un antecedente; el segundo es el hecho contextual de que un Requisito ha quedado satisfecho.

Con este cierre queda desbloqueada la organización inicial de paquetes y clases UML. La estrategia concreta de representación de referencias heterogéneas y su persistencia permanece aplazada a las fases UML detallada y de datos correspondientes.

---

## 16. Organización de paquetes y clases

### 16.1. Finalidad y principios

La organización del modelo agrupa clases y responsabilidades por su significado conceptual, con un único paquete propietario por elemento.

La finalidad de este apartado no es diseñar todavía atributos, operaciones, tablas ni componentes técnicos. Su responsabilidad es determinar dónde residirá cada clase o responsabilidad estructural confirmada, evitando duplicados y agrupando los elementos por significado conceptual.

Se aplican los siguientes principios:

* cada clase UML tendrá un único paquete propietario dentro del modelo;
* una clase podrá aparecer en múltiples diagramas sin duplicarse en el repositorio del modelo;
* las relaciones entre clases de paquetes distintos no implicarán traslado ni copia de las clases;
* los paquetes expresarán responsabilidad conceptual y no tecnologías, tablas, capas de framework ni estructura física del repositorio;
* la jerarquía se mantendrá deliberadamente poco profunda;
* los conceptos transversales podrán agruparse bajo un paquete transversal cuando su reutilización sea real y estable;
* la pertenencia a un paquete no modifica la semántica ni la cardinalidad ya definida en los apartados anteriores.

Conforme a NOM-002, los nombres de paquete se normalizan en `PascalCase`, sin espacios, guiones, acentos ni numeración ornamental.

### 16.2. Paquetes raíz adoptados

Se adopta la siguiente estructura inicial de paquetes raíz:

`Organizacion`
`Personas`
`Seguridad`
`Academico`
`RecursosLogistica`
`Comunicaciones`
`Economia`
`Transversales`

La estructura no reproduce mecánicamente los paquetes históricos. El diseño anterior agrupaba, entre otros, «Núcleo del Sistema», «Personas, Usuarios, Roles y Permisos», «Formación y Actas», «Lugares y Recursos», «Tipos», «Contacto Polimórfico», «Fechas Polimórficas», «Contabilidad», «Calendario y Notificaciones» y «Auditoría». D8 conserva únicamente las separaciones que continúan justificadas por las responsabilidades activas y reorganiza el modelo conforme al dominio vigente.

### 16.3. Paquete `Organizacion`

`Organizacion` será propietario de:

* `Empresa`;
* `Centro`;
* `Configuracion`.

Agrupa identidad organizativa y configuración asignable a Empresa. `Configuracion` mantiene relaciones transversales con otros conceptos, pero su pertenencia al paquete no la convierte en un contenedor universal ni modifica las reglas de fallback ya consolidadas.

### 16.4. Paquete `Personas`

`Personas` será propietario de:

* `Persona`;
* `Alumno`;
* `Instructor`.

La generalización deberá mantenerse dentro de este paquete:

`Persona`
`├── Alumno`
`└── Instructor`.

Las funciones contextuales desempeñadas por Alumno o Instructor en Acta, práctica, teoría u otros contextos permanecerán en los paquetes responsables de esas participaciones y no se convertirán en nuevas especializaciones de Persona.

### 16.5. Paquete `Seguridad`

`Seguridad` será propietario de:

* `Usuario`;
* `Rol`;
* `Permiso`;
* `UsuarioRol`;
* `PermisoRol`.

`Usuario` se mantiene separado de `Persona`, aunque exista asociación opcional entre ambos. `UsuarioRol` y `PermisoRol` conservarán su responsabilidad relacional propia.

### 16.6. Paquete `Academico`

El volumen y diferenciación interna del núcleo académico justifican subpaquetes de primer nivel. Se adoptan:

`Academico::Titulaciones`
`Academico::Requisitos`
`Academico::Actas`
`Academico::FormacionTeorica`
`Academico::Practicas`
`Academico::Evaluacion`.

No se introducirán niveles intermedios adicionales salvo que el crecimiento posterior aporte una necesidad de navegación o responsabilidad suficientemente diferenciada.

#### 16.6.1. `Academico::Titulaciones`

Será propietario de:

* `Titulo`;
* `Normativa`.

`Titulo` conserva las condiciones generales de obtención; `Normativa` puede afectar a múltiples áreas, pero se ubica inicialmente junto al marco académico regulado sin limitar por ello sus asociaciones transversales.

#### 16.6.2. `Academico::Requisitos`

Será propietario de:

* `Requisito`;
* `Prerrequisito`;
* `CumplimientoRequisito`;
* `Reconocimiento`.

La generalización confirmada deberá representarse como:

`Requisito <|-- Prerrequisito`.

`CumplimientoRequisito` y `Reconocimiento` permanecen como responsabilidades distintas. Su ubicación común facilita representar la cadena conceptual:

`condición exigida -> fundamento o reconocimiento -> cumplimiento contextual`

sin fusionar ninguna de ellas.

#### 16.6.3. `Academico::Actas`

Será propietario de:

* `Acta`;
* `AlumnoActa`;
* `AlumnoActaTraslado`;
* `ActaInstructor`;
* `AlumnoActaInstructor`;
* `ActaCentro`;
* `ActaBuque`;
* `PlantillaActa`;
* `PlantillaRecurso`.

`PlantillaActa` es la denominación UML normalizada del concepto documental «Plantilla de Acta». La normalización nominal no altera su significado de definición reutilizable ni la independencia histórica del Acta materializada.

`ActaBuque` se ubica en `Academico::Actas` porque representa una asignación contextual del Buque al Acta; la identidad del recurso `Buque` permanece en `RecursosLogistica`.

#### 16.6.4. `Academico::FormacionTeorica`

Será propietario de:

* `ProgramaTeorico`;
* `ContenidoTeorico`;
* `PlantillaActividadTeorica`;
* `ActividadTeorica`;
* `AlumnoActaActividadTeorica`;
* `ActividadTeoricaInstructor`.

El paquete mantiene diferenciadas definición académica, previsión reutilizable, realización docente, participación individual e intervención del Instructor.

#### 16.6.5. `Academico::Practicas`

Será propietario de:

* `Practica`;
* `ProgramaPractica`;
* `ContenidoPractica`;
* `TituloPractica`;
* `PlantillaPractica`;
* `ActaPractica`;
* `TramoActaPractica`;
* `RealizacionPracticaCombinada`;
* `AlumnoActaPractica`;
* `ActaPracticaInstructor`.

La ubicación conjunta no elimina las fronteras ya consolidadas entre definición, exigencia, previsión, realización, composición interna, combinación operativa y participación individual.

#### 16.6.6. `Academico::Evaluacion`

Será propietario de:

* `TituloExamenModulo`;
* `TituloExamenMateria`;
* `TituloConvocatoriaExamen`;
* `AlumnoActaConvocatoria`;
* `AlumnoExamenModulo`;
* `AlumnoExamenMateria`;
* `RevisionResultadoExamen`.

No se incorpora una clase general `Examen`, `Resultado` ni `IntentoExamen` mientras no aparezca una responsabilidad adicional que lo justifique.

### 16.7. Paquete `RecursosLogistica`

`RecursosLogistica` será propietario de:

* `Buque`;
* `BuqueBase`;
* `Vehiculo`;
* `Remolque`;
* `Desplazamiento`;
* `DesplazamientoPersona`;
* `LugarPractica`;
* `LugarExamen`.

Las asignaciones o utilizaciones de estos elementos podrán residir en el paquete del contexto funcional correspondiente. Por ello `ActaBuque` pertenece a `Academico::Actas`, mientras `Buque` y `BuqueBase` permanecen aquí.

No se crea una superclase `Recurso` únicamente para agrupar elementos heterogéneos.

### 16.8. Paquete `Comunicaciones`

`Comunicaciones` será propietario de:

* `Notificacion`;
* `NotificacionDestinatario`;
* `Recordatorio`;
* `PlantillaNotificacion`;
* `PreferenciaComunicacion`.

La comunicación concreta, su destinatario, la planificación de aviso, la definición reutilizable del contenido y las preferencias personales permanecen diferenciadas.

### 16.9. Paquete `Economia`

`Economia` será propietario de:

* `ObligacionEconomica`;
* `Pago`;
* `PagoObligacion`;
* `ApunteContable`;
* `ApunteCausante`.

`PagoObligacion` conserva la aplicación económica entre Pago y ObligacionEconomica. `ApunteCausante` conserva la procedencia funcional del apunte sin imponer todavía un mecanismo físico para causantes heterogéneos.

### 16.10. Paquete `Transversales`

Se adopta `Transversales` únicamente porque los conceptos incluidos son reutilizados de forma estable por numerosos ámbitos y disponen de responsabilidades diferenciadas. Contendrá los subpaquetes:

`Transversales::Clasificacion`
`Transversales::Tiempo`
`Transversales::Contacto`
`Transversales::GestionDocumental`
`Transversales::Auditoria`.

#### 16.10.1. `Transversales::Clasificacion`

Será propietario de:

* `Tipo`.

La rama de Tipo, el nodo de anclaje, la profundidad y el reglas aplicables al elemento asociado no se crean como clases separadas por defecto.

#### 16.10.2. `Transversales::Tiempo`

Será propietario de:

* `Fecha`;
* `EventoCalendario`.

`Fecha` mantiene el hecho temporal funcional y `EventoCalendario` la planificación o coordinación. La pertenencia al mismo paquete no fusiona ambas responsabilidades.

#### 16.10.3. `Transversales::Contacto`

Será propietario de:

* `Direccion`;
* `Email`;
* `Telefono`.

Su transversalidad permite asociarlos con elementos asociados admitidos sin duplicar las clases por elemento asociado. Cada instancia corresponde funcionalmente a un único elemento asociado y debe disponer de exactamente una clasificación funcional principal mediante `Tipo`.

Como inventario abierto de elementos asociados actualmente identificados, `Direccion` contempla `Persona`, `Empresa`, `Centro`, `LugarExamen`, `LugarPractica`, `BuqueBase`, `Vehiculo`, `Remolque`, `Desplazamiento`, instalaciones y otros conceptos que necesiten localización propia; `Email` contempla `Persona`, `Empresa`, `Centro`, `LugarExamen` y `LugarPractica`; y `Telefono` contempla esos mismos elementos asociados y además `Buque`. No se crea una superclase `Contactable` ni se interpreta esta lista como enumeración cerrada.

#### 16.10.4. `Transversales::GestionDocumental`

Será propietario de:

* `Documento`.

Las denominaciones funcionales documento aportado, documento oficial, documentación externa o documentación acreditativa no generan por sí mismas clases adicionales.

#### 16.10.5. `Transversales::Auditoria`

Será propietario de:

* `Auditoria`.

No se recuperan del histórico clases técnicas como `Auditable`, `AuditObserver` o `AuditService` dentro del modelo conceptual. Su eventual aparición pertenecería a una fase técnica posterior y necesitaría justificación propia.

### 16.11. Reglas de propiedad y reutilización en diagramas

La organización adoptada deberá respetar:

1. cada clase se crea una sola vez en el modelo de Visual Paradigm;
2. el paquete indicado en D8 es su propietario inicial;
3. un diagrama podrá mostrar clases pertenecientes a otros paquetes mediante los mismos elementos del modelo;
4. mostrar una clase en otro diagrama no autoriza a duplicarla ni a cambiar su paquete propietario;
5. una asociación entre paquetes no convierte automáticamente uno de ellos en subpaquete del otro;
6. las dependencias de paquete solo deberán dibujarse cuando aporten información estable y no como sustitución de las asociaciones entre clases;
7. la estructura podrá revisarse por impacto si una responsabilidad futura demuestra que otra propiedad resulta conceptualmente más adecuada.

### 16.12. Frontera con diagramas de clases y documentación `DC`

La documentación histórica utilizó identificadores `DC-*` para diagramas de clases. La documentación activa vigente todavía no consolida `DC` como familia documental: ARQ-000 y NOM-001 enumeran actualmente `ARQ`, `NOM`, `DOM`, `RF`, `RNF`, `RN`, `PRC`, `CU`, `DS`, `DA` y `ADR` como familias consolidadas.

Por tanto D8 **no reactiva automáticamente la familia histórica `DC`**.

Antes de crear documentos identificados `DC-000`, `DC-001`, etc., deberá resolverse expresamente si los diagramas de clases justifican incorporar `DC` como nueva familia documental y, en tal caso, actualizar primero la fuente responsable `NOM-001` y después `ARQ-000` y los índices correspondientes.

La necesidad de disponer de diagramas estructurales sí está confirmada. Lo que permanece pendiente es únicamente su gobierno documental e identificación.

### 16.13. Resultado de D8 y siguiente paso

Con D8 queda cerrada la primera organización de paquetes y propiedad de clases necesaria para preparar Visual Paradigm 17.

Quedan expresamente aplazados:

* atributos y operaciones;
* selección definitiva entre clase ordinaria y association class para cada relación contextual;
* representación detallada de referencias heterogéneas;
* dependencias de paquete que no aporten todavía valor estable;
* tablas, claves, índices y demás persistencia.

El siguiente bloque deberá resolver el **marco documental de los diagramas de clases** antes de iniciar su creación sistemática. Deberá decidirse si se consolida la familia `DC`, su documento marco `DC-000`, su `README.md`, su ubicación bajo `documentacion/07-diseno/` y su relación con el modelo único mantenido en Visual Paradigm 17.

---

## 17. plantillas y previsiones — DC-010

PlantillaActa conserva contexto reutilizable, condiciones, fuente y criterios de materialización/adaptación. PlantillaPractica conserva obligatoriedad contextual, duración y sesiones propuestas, orden y planificación relativa con referencia al inicio de la futura Acta. PlantillaRecurso conserva necesidad general o específica de una práctica de la misma plantilla, condiciones, referencia funcional, cantidad/unidad, prioridad y carácter previsto. Clasificaciones de recurso/uso no sustituyen su identidad concreta ni su disponibilidad.

Planificación relativa no es Fecha: un desplazamiento en días y una hora propuesta no generan un instante ni un calendario de sesiones. El diseño de reglas temporales reutilizables con varios hitos, fechas fijas justificadas, obligatoriedad y adaptación permanece explícitamente pendiente antes de automatizar esa capacidad; no nueva colección Fecha por analogía. El antecedente histórico TituloPlantillaFecha se conserva en el estudio de contraste sin reinstaurarlo como clase por memoria.

La referencia heterogénea verificable al recurso, identidad/equivalencia, selección contextual y recuperación del contexto utilizado al materializar requieren diseño y validación antes de operaciones dependientes. Un texto, Enlace, Auditoria o timestamps no implementan esas garantías. Cambios en la plantilla no alteran Actas previas. PlantillaActividadTeorica/CU-080 mantiene previsión docente propia; economía y selección de plantilla predeterminada conservan sus fases.

## 18. participaciones contextuales e identidad de Buque — DC-011

ActaInstructor conserva participación general, responsabilidad y horas previstas/realizadas con contexto de cómputo, sin sumar intervenciones concretas o generar remuneración. AlumnoActaInstructor conserva función individual y principalidad contextual conocida sin dependencia universal de ActaInstructor. Sus booleanos no crean unicidad o permiso; deben ser coherentes con función y condiciones.

ActaCentro conserva función mediante Tipo, fechas y condiciones; exactamente un principal por Acta se identifica exclusivamente con la clasificación responsable 2115100007, sin es_principal o referencia Acta–Centro redundante. La misma pareja Acta/Centro puede tener funciones distintas. El puerto base histórico no representa principalidad ni BuqueBase.

ActaBuque conserva asignación y periodo completo de compromiso del caso, condiciones y referencia de comprobación pertinente, sin acreditar uso efectivo. Estado de asignación y situación operativa del Buque son dimensiones distintas. CU-096 exige activo funcional, disponibilidad y adecuación sustentados para actividad, función, momentos y compromiso concretos; ni etiqueta, activo=true o comprobación limitada los sustituye.

Buque conserva identidad y características conocidas con fuente, capacidad y medidas interpretables. Clasificaciones de naturaleza, uso descriptivo, propulsión, equipamiento y áreas técnicas no crean inventario físico, tareas, aptitud o requisitos legales. Matrícula, Centro, base, propietario o documentación no son universales del alta. Centro de referencia, BuqueBase, asignación, compatibilidades y desplazamiento conservan clases y bloques responsables.

Cuatro usos temporales nuevos para relaciones, con padres/opciones junto a cada ficha, y 222600 para fechas técnicas de Buque. Previsión no ejecución, fechas no horas académicas, y ficha actual no recuperación histórica. Referencias verificables de comprobaciones, representación histórica, selección, identidad/equivalencia y validadores conservan fase previa a operaciones dependientes; texto, enlaces o timestamps no los implementan.

## 19. base física e histórica — DC-021

BuqueBase conserva identidad contextual de ubicación y episodio de aplicabilidad, fuentes/condiciones y temporalidad suficientes, sin imponer puerto, coordenadas o Dirección universal. Fin abierto conocido se registra expresamente cuando está sustentado, distinto de final desconocido; el bool opcional no resume episodios diferentes ni ejecuta validadores. Fechas 222921 conserva inicio/fin propios con naturaleza/precisión/contexto, no traslado realizado o vigencia deducida de timestamps.

Direccion/Enlace son colecciones transversales opcionales, sin compartir instancias con Centro u otro elemento asociado. Clase de base mediante Tipo concreta la propuesta existente de DOM-004, sin crear una ubicación o acreditar disponibilidad. La ubicación actual no sustituye la historia del periodo. Cambios/finalización no modifican retroactivamente hechos académicos o logísticos ni cierran automáticamente todas las bases anteriores.

Varias bases históricas no autorizan simultaneidad libre o exclusividad universal: su admisibilidad se determina con condiciones y periodos suficientes según CU-059. Sin regla esencial, no afirmar resultado favorable o inventar límites. Centro de referencia del Buque permanece independiente. Relación específica BuqueBase–Centro sigue sin cardinalidad cerrada en fuentes revisadas, no se incorpora por inferencia o como centro_id; su diseño verificable deberá resolverse si una operación necesita esa capacidad.

Antes de operaciones dependientes se concretarán identidad/equivalencia, validadores temporales/selección, admisibilidad conjunta y recuperación histórica; los textos, enlaces, activo y timestamps no los implementan. Perfil delimitado preparado, sin afirmar ejecutada la conservación o validación. Buque/DC-011 y contacto/DC-025 permanecen cerrados sin modificación.

## 20. localización y tramos — DC-022

LugarPractica conserva identidad y ubicación específicas, fuentes/condiciones y características conocidas sin pertenencia universal a Centro/Empresa o alta equivalente a disponibilidad/adecuación. Capacidad con unidad/contexto y servicios declarados no son aforo o inventario garantizados. Direccion/Email/Telefono opcionales y múltiples conservan el mecanismo transversal; no instancias compartidas por coincidencia física.

TramoActaPractica conserva fundamento del desglose e identidad propia cuando una parte necesita información diferenciada. Es opcional y pertenece a una única ActaPractica; no contenido de programa, evento de calendario o práctica independiente. Previsión/ejecución, duración y completitud de parte no sustituyen hechos del conjunto, tiempos o resultados individuales.

La resolución de lugar mantiene tramo específico, realización específica y Centro aplicable del Acta, sin asociación directa a Centro o N:M ordinaria. Esa regla aplicada a datos actuales no conserva automáticamente el lugar histórico; las ubicaciones previstas, reservadas/comunicadas y efectivas deben permanecer recuperables cuando resulten pertinentes. No recuperación de ActaLugarPractica por histórico.

Clasificaciones de lugar y naturaleza/modalidades/estado del tramo son contextuales y no heredan o acreditan hechos por etiqueta. Fechas de condiciones generales del lugar y Fechas propias de tramo tienen usos distintos, con códigos/padres/opciones junto a fichas; no reservas, horas lectivas o simultaneidad por analogía.

Antes de operaciones dependientes concretar identidad/equivalencia, granularidad necesaria, selección y validadores temporales/cómputo, representación recuperable de cambios y ubicación, y relaciones/atribuciones específicas de Instructor, participantes, recursos o evidencia del tramo cuando se necesiten. El perfil delimita atributos, tiempo y localización; no declara esas capacidades implementadas mediante texto o datos del padre. Los perfiles compartidos y cierres anteriores permanecen conservados.

## 21. LugarExamen — DC-020

LugarExamen conserva identidad funcional reutilizable, información/localización y alcance suficientes, con fuentes y condiciones conocidas, sin pertenencia universal a Centro/Empresa o convocatoria previa. CU-064 mantiene alta autónoma, equivalencia completa y mantenimiento separados. No duplicar por cada alumno/convocatoria ni fusionar por coincidencia física con Centro/LugarPractica.

El perfil separa capacidad_referencia y aforo_referencia, int opcionales de personas/plazas, con fuentes/condiciones interpretables; capacidad aproximada y límite declarado no se copian ni acreditan disponibilidad o aforo autorizado universal. Equipamiento declarado clasificado y contexto conocido no implementan inventario físico, cantidades, estado o reserva. Tipo de lugar no demuestra oficialidad o habilitación.

Direccion/Email/Telefono opcionales y múltiples conservan el mecanismo transversal sin instancias compartidas. Fecha de condiciones generales propias del lugar se justifica por cambios de aplicabilidad que afectan a la interpretación histórica: uso 222924, padre 220, inicio/fin, sin programación de exámenes, reservas o asignaciones. Enlace conserva el mecanismo documental, sin garantías por URL.

La asociación individual singular de DC-020 se conserva sin modificación de AlumnoActaConvocatoria. Su vínculo actual no implementa por sí solo los dos hechos asignado/efectivo y su historia cuando difieren, conforme a PRC-006 §2.7 y DC-012. Antes de operaciones que necesiten ambos debe resolverse su representación verificable, con momentos y cambios responsables; no sobrescribir ni presentar un texto como solución. La relación oficial N:M convocatoria–lugar conserva su representación pendiente cuando requiera información propia conforme a §8.27. No se reintroduce ActaLugarExamen ni una N:M simple definitiva por recuperar el histórico.

Antes de operaciones dependientes: identidad/equivalencia, selección, capacidad/precisión/adecuación contextual, integridad, conservación histórica suficiente y representaciones espaciales responsables. El perfil delimita atributos y contratos; no declara ejecutadas reservas, validación de lugares, asignación oficial/individual, disponibilidad o recuperación histórica por anotación. 

### 21.1. Localización transversal de LugarExamen

La localización física o referencia funcional se conserva mediante Direccion; no subsiste un atributo escalar paralelo en LugarExamen. contexto_localizacion mantiene su significado de función, alcance y diferenciación, con su descripción anterior. La colección direcciones permanece 0..*: al registrar el lugar, la suficiencia exigida por Registrar un LugarExamen debe quedar acreditada mediante la Direccion o Direcciones pertinentes, sin imponer todos los campos postales, coordenadas o un Tipo universal. Si falta localización/referencia esencial, no registrar el lugar como completo. Un borrador o estado parcial no acredita por sí mismo esa suficiencia.

Cada medio pertenece a un único elemento y conserva un Tipo funcional principal; se admiten varios del mismo Tipo. Se reutilizan los usos existentes 140000, 130000 y 130100, padre 100, con sus opciones junto a cada ficha. Principal puede servir a la referencia general cuando sea su función real, sin asignación automática ni regla de principal único. No son clasificaciones tipo_lugar o equipamiento_declarado. Los medios personales corresponden a Persona; la admisión inicial de PersonaContacto continúa limitada a Empresa y Centro.

## 22. Contactos y localización

Direccion, Email y Telefono admiten múltiples instancias por elemento asociado, cada una con exactamente un Tipo funcional principal; no unicidad general por función. Persona centraliza sus medios, incluso varios teléfonos del mismo Tipo. Empresa/Centro conservan medios generales propios y referencias a responsable, distintas de personas de contacto múltiples. Puesto/función corresponde al vínculo contextual con Persona; no al individuo global ni a Roles de seguridad. No temporalidad obligatoria del vínculo, duración prevista o fechas laborales: mantenimiento al comunicar cambios.

La prohibición de una superclase Contactable o de intermediarios por propietario para Direccion/Email/Telefono permanece vigente. Un vínculo de Persona actuando como contacto de una entidad es una responsabilidad contextual distinta; no sustituye ese mecanismo, crea otra identidad personal o comparte la pertenencia de un contacto. El contrato del vínculo PersonaContacto se desarrolla en §30.

## 23. Remolque y Vehiculo — DC-023

Remolque y Vehiculo conservan identidad autónoma y características conocidas con fuentes, configuración, unidades y condiciones interpretables. Los campos concretos de magnitudes son una propuesta actual de diseño para las dimensiones, pesos y capacidades de §9.9/RF-REC-005/RN-REC-008, no requisitos normativos literales o datos recuperados de fichas históricas inexistentes. No matrícula/Empresa universal, unidad por etiqueta, compatibilidad por suma/resta o cifra desconocida convertida en cero.

Las dos N:M existentes de compatibilidad potencial son independientes y no prueban disponibilidad, asignación o uso. Buque mantiene su ficha; datos necesarios adicionales de Buque/carga o condiciones exclusivas de pareja deben resolverse antes de operaciones que los necesiten. La relación evolucionará si se confirma contenido propio conforme a §9.9; no se inventa ahora una clase preventiva. Desplazamiento conserva composición prevista/utilizada y sus cuatro relaciones externas con Vehiculo/Remolque sin edición desde este perfil.

Localización de ambas clases mediante Direccion, no un campo físico paralelo. Exactamente un Tipo funcional por Direccion y 0..* instancias propias; no repetir medios de Persona o imponer Email/Telefono por admitir Direccion. No necesidad nueva de persona de contacto de recurso identificada por este perfil. Si surge en una operación, preparar vínculo/contexto completo y catálogo antes de construir, con medios de Persona y sin temporalidad obligatoria del puesto; no un string provisional. Los perfiles construidos previamente mantienen el lote diferido.

Fechas técnicas propias de cada clase conservan hechos/límites conocidos de fabricación, matriculación, inspección, seguro o mantenimiento con naturaleza, fuente, precisión y contexto. Fecha y Enlace no acreditan ejecución, resultado, cobertura o vigencia por sí solos. Antes de operaciones dependientes: suficiencia y correspondencia de parámetros, selección, precisión/unidades, disponibilidad y adecuación, evidencia y recuperación histórica verificables. No diseño de datos, código o validadores ejecutados por esta precisión. 

## 24. Desplazamiento y participación contextual — DC-024

Desarrollo de §9.10 sobre clases ya existentes, sin nueva identidad personal, Rol de seguridad, superclase Recurso o calendario por defecto. Los nombres de atributos son detalle actual del diseño y no recuperación de fichas históricas inexistentes. Fuente/guía DC-024 1.2 preparadas; construcción y cierre propios pendientes.

### 24.1. Asociaciones del perfil y adaptación transversal concreta

**Conservar ocho asociaciones existentes**, sin cambiar su sentido por el orden de redacción. Completar sus roles vacíos; mantener nombres previsto/utilizado/transportado, extremos, multiplicidades, propietario y Documentation. La relación Persona–DesplazamientoPersona conserva su propietario Personas; las siete restantes existentes pertenecen a RecursosLogistica. Añadir las cuatro clasificaciones nuevas en RecursosLogistica.

**Diferencia concreta con la base sin atributos:** Desplazamiento–Direccion y Desplazamiento–Fecha, actualmente asociaciones particulares 1—0..* de RecursosLogistica, se reemplazan por **Desplazamiento.direcciones** y **Desplazamiento.fechas_traslado**, respectivamente. Retirar esas dos asociaciones particulares del modelo una vez incorporadas las colecciones; eliminar sólo las líneas del dibujo dejaría duplicidad en XMI. Se conserva su significado: propietario único y pluralidad del mecanismo transversal, sin una segunda relación rígida por propietario. No eliminar Direccion, Fecha, Tipo–Direccion, Tipo–Fecha, sus referencias heterogéneas ni las seis relaciones de recursos. Esta adaptación no modifica el contrato conceptual ni requiere reconstruir el diagrama.

#### Asociación 1: Persona — DesplazamientoPersona

**Acción:** reutilizar y completar roles vacíos; conservar el resto. **Propietario:** Clases::Personas.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Persona | persona | 1 |
| DesplazamientoPersona | participaciones_desplazamiento | 0..* |

**Descripción exacta de la asociación:**

> Relaciona cada participación contextual con exactamente una Persona. Una Persona puede conservar cero o múltiples participaciones en Desplazamientos y pueden coexistir varias participaciones para la misma Persona y el mismo Desplazamiento cuando representen funciones, periodos o circunstancias diferenciables.

#### Asociación 2: Desplazamiento — DesplazamientoPersona

**Acción:** reutilizar y completar roles vacíos; conservar el resto. **Propietario:** Clases::RecursosLogistica.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Desplazamiento | desplazamiento | 1 |
| DesplazamientoPersona | participaciones_personales | 0..* |

**Descripción exacta de la asociación:**

> Relaciona un Desplazamiento con sus participaciones personales contextualizadas. Cada DesplazamientoPersona pertenece exactamente a un Desplazamiento y un Desplazamiento puede disponer de cero o múltiples participaciones. La asociación no determina por sí sola la función desempeñada, que pertenece al contexto de DesplazamientoPersona.

#### Asociación 3: Desplazamiento — Vehiculo — previsto

**Acción:** reutilizar y completar roles vacíos; conservar el resto. **Propietario:** Clases::RecursosLogistica.

**Nombre de asociación existente:** previsto. Conservar.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Desplazamiento | desplazamientos_con_prevision | 0..* |
| Vehiculo | vehiculos_previstos | 0..* |

**Descripción exacta de la asociación:**

> Relaciona Desplazamientos con los Vehiculos previstos para el traslado. Un Desplazamiento puede prever cero o múltiples Vehiculos y un Vehiculo puede haber sido previsto en cero o múltiples Desplazamientos. La relación conserva la planificación y no demuestra utilización efectiva.

#### Asociación 4: Desplazamiento — Vehiculo — utilizado

**Acción:** reutilizar y completar roles vacíos; conservar el resto. **Propietario:** Clases::RecursosLogistica.

**Nombre de asociación existente:** utilizado. Conservar.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Desplazamiento | desplazamientos_con_uso | 0..* |
| Vehiculo | vehiculos_utilizados | 0..* |

**Descripción exacta de la asociación:**

> Relaciona Desplazamientos con los Vehiculos efectivamente utilizados. Un Desplazamiento puede utilizar cero o múltiples Vehiculos y un Vehiculo puede haber sido utilizado en cero o múltiples Desplazamientos. La relación conserva el hecho histórico efectivo y no elimina ni reinterpreta automáticamente la previsión anterior.

#### Asociación 5: Desplazamiento — Remolque — previsto

**Acción:** reutilizar y completar roles vacíos; conservar el resto. **Propietario:** Clases::RecursosLogistica.

**Nombre de asociación existente:** previsto. Conservar.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Desplazamiento | desplazamientos_con_prevision | 0..* |
| Remolque | remolques_previstos | 0..* |

**Descripción exacta de la asociación:**

> Relaciona Desplazamientos con los Remolques previstos para el traslado. Un Desplazamiento puede prever cero o múltiples Remolques y un Remolque puede haber sido previsto en cero o múltiples Desplazamientos. La relación conserva la planificación y no demuestra utilización efectiva.

#### Asociación 6: Desplazamiento — Remolque — utilizado

**Acción:** reutilizar y completar roles vacíos; conservar el resto. **Propietario:** Clases::RecursosLogistica.

**Nombre de asociación existente:** utilizado. Conservar.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Desplazamiento | desplazamientos_con_uso | 0..* |
| Remolque | remolques_utilizados | 0..* |

**Descripción exacta de la asociación:**

> Relaciona Desplazamientos con los Remolques efectivamente utilizados. Un Desplazamiento puede utilizar cero o múltiples Remolques y un Remolque puede haber sido utilizado en cero o múltiples Desplazamientos. La relación conserva el hecho histórico efectivo y no obliga a que intervengan simultáneamente Vehiculo y Buque.

#### Asociación 7: Desplazamiento — Buque — previsto

**Acción:** reutilizar y completar roles vacíos; conservar el resto. **Propietario:** Clases::RecursosLogistica.

**Nombre de asociación existente:** previsto. Conservar.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Desplazamiento | desplazamientos_con_prevision | 0..* |
| Buque | buques_previstos | 0..* |

**Descripción exacta de la asociación:**

> Relaciona Desplazamientos con los Buques previstos para ser trasladados. Un Desplazamiento puede prever cero o múltiples Buques y un Buque puede haber sido previsto en cero o múltiples Desplazamientos. La relación conserva la previsión y no demuestra que el transporte se produjera.

#### Asociación 8: Desplazamiento — Buque — transportado

**Acción:** reutilizar y completar roles vacíos; conservar el resto. **Propietario:** Clases::RecursosLogistica.

**Nombre de asociación existente:** transportado. Conservar.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Desplazamiento | desplazamientos_con_transporte | 0..* |
| Buque | buques_transportados | 0..* |

**Descripción exacta de la asociación:**

> Relaciona Desplazamientos con los Buques efectivamente transportados. Un Desplazamiento puede transportar cero o múltiples Buques y un Buque puede haber sido transportado en cero o múltiples Desplazamientos. La relación conserva el hecho histórico del transporte y no equivale a la utilización náutica posterior del Buque.

#### Asociación 9: Tipo — Desplazamiento — estado

**Acción:** añadir asociación ordinaria nueva. **Propietario:** Clases::RecursosLogistica.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Tipo | estado | 0..1 |
| Desplazamiento | desplazamientos_por_estado | 0..* |

**Descripción exacta de la asociación:**

> Clasifica estado de Desplazamiento mediante un Tipo opcional, uso 200022, padre 200. Opciones iniciales: 2000220001 en_preparacion; 2000220002 previsto; 2000220003 en_curso; 2000220004 realizado_parcial; 2000220005 realizado_completo; 2000220006 cancelado; 2000220007 no_realizado. El agrupador no es valor final o Initial value. No asignación por defecto, unicidad universal, autorización o hecho efectivo inferido de la etiqueta. Estado actual y antecedentes requieren hechos sustentados e histórico propio; cancelar, retirar o finalizar no borra previsiones ni demuestra finalización de otros elementos.

**Uso/agrupador 200022 — Estados de Desplazamiento. Padre explícito: 200.**

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 2000220001 | en_preparacion | Preparación del traslado, sin validación o asignación implícita. |
| 2000220002 | previsto | Previsión conservada, sin realización demostrada. |
| 2000220003 | en_curso | Inicio efectivo sustentado, sin finalización inferida. |
| 2000220004 | realizado_parcial | Realización parcial conocida y sustentada. |
| 2000220005 | realizado_completo | Realización completa sustentada en su alcance. |
| 2000220006 | cancelado | Cancelación conservada sin borrar hechos efectivos anteriores. |
| 2000220007 | no_realizado | No realización conocida con fundamento; no simple ausencia de evidencia. |

Agrupador no seleccionable como valor final ni valor inicial. Catálogo ampliable bajo su política de selección; no una instancia obligatoria de cada opción ni unicidad por Tipo.

#### Asociación 10: Tipo — DesplazamientoPersona — estado_participacion

**Acción:** añadir asociación ordinaria nueva. **Propietario:** Clases::RecursosLogistica.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Tipo | estado_participacion | 0..1 |
| DesplazamientoPersona | participaciones_por_estado | 0..* |

**Descripción exacta de la asociación:**

> Clasifica estado_participacion de DesplazamientoPersona mediante un Tipo opcional, uso 200023, padre 200. Opciones iniciales: 2000230001 pendiente; 2000230002 en_curso; 2000230003 finalizada; 2000230004 retirada. El agrupador no es valor final o Initial value. No asignación por defecto, unicidad universal, autorización o hecho efectivo inferido de la etiqueta. Estado actual y antecedentes requieren hechos sustentados e histórico propio; cancelar, retirar o finalizar no borra previsiones ni demuestra finalización de otros elementos.

**Uso/agrupador 200023 — Estados de DesplazamientoPersona. Padre explícito: 200.**

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 2000230001 | pendiente | Tratamiento de la participación pendiente, sin ausencia efectiva inferida. |
| 2000230002 | en_curso | Participación iniciada con hechos suficientes. |
| 2000230003 | finalizada | Participación concluida en su alcance; no finalización del traslado. |
| 2000230004 | retirada | Retirada de la participación conservando previsión y hechos anteriores. |

Agrupador no seleccionable como valor final ni valor inicial. Catálogo ampliable bajo su política de selección; no una instancia obligatoria de cada opción ni unicidad por Tipo.

#### Asociación 11: Tipo — DesplazamientoPersona — funcion_prevista

**Acción:** añadir asociación ordinaria nueva. **Propietario:** Clases::RecursosLogistica.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Tipo | funcion_prevista | 0..1 |
| DesplazamientoPersona | participaciones_por_funcion_prevista | 0..* |

**Descripción exacta de la asociación:**

> Clasifica funcion_prevista de DesplazamientoPersona mediante un Tipo opcional, uso 220100, padre 220. Opciones iniciales: 2201000001 conductor; 2201000002 responsable_transporte; 2201000003 instructor_desplazado; 2201000004 acompanante; 2201000005 apoyo. El agrupador no es valor final o Initial value. No asignación por defecto, unicidad universal, autorización o hecho efectivo inferido de la etiqueta. Función prevista y efectiva son distintas; no copiar una a otra automáticamente ni convertirlas en Rol de seguridad. Varias funciones independientes se conservan mediante participaciones contextualizadas, no imponiendo unicidad a Persona–Desplazamiento.

**Uso/agrupador 220100 — Funciones contextuales de DesplazamientoPersona. Padre explícito: 220.**

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 2201000001 | conductor | Función contextual; no habilitación, capacidad o autorización acreditada. |
| 2201000002 | responsable_transporte | Responsabilidad contextual del traslado; no Rol de seguridad. |
| 2201000003 | instructor_desplazado | Función de Instructor desplazado cuando corresponda; la etiqueta no crea Instructor. |
| 2201000004 | acompanante | Acompañamiento contextual conocido. |
| 2201000005 | apoyo | Apoyo contextual al traslado. |

Agrupador no seleccionable como valor final ni valor inicial. Catálogo ampliable bajo su política de selección; no una instancia obligatoria de cada opción ni unicidad por Tipo.

#### Asociación 12: Tipo — DesplazamientoPersona — funcion_efectiva

**Acción:** añadir asociación ordinaria nueva. **Propietario:** Clases::RecursosLogistica.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Tipo | funcion_efectiva | 0..1 |
| DesplazamientoPersona | participaciones_por_funcion_efectiva | 0..* |

**Descripción exacta de la asociación:**

> Clasifica funcion_efectiva de DesplazamientoPersona mediante un Tipo opcional, uso 220100, padre 220. Opciones iniciales: 2201000001 conductor; 2201000002 responsable_transporte; 2201000003 instructor_desplazado; 2201000004 acompanante; 2201000005 apoyo. El agrupador no es valor final o Initial value. No asignación por defecto, unicidad universal, autorización o hecho efectivo inferido de la etiqueta. Función prevista y efectiva son distintas; no copiar una a otra automáticamente ni convertirlas en Rol de seguridad. Varias funciones independientes se conservan mediante participaciones contextualizadas, no imponiendo unicidad a Persona–Desplazamiento.

**Uso/agrupador 220100 — Funciones contextuales de DesplazamientoPersona. Padre explícito: 220.**

| Código funcional | Opción inicial | Significado y límite |
|---|---|---|
| 2201000001 | conductor | Función contextual; no habilitación, capacidad o autorización acreditada. |
| 2201000002 | responsable_transporte | Responsabilidad contextual del traslado; no Rol de seguridad. |
| 2201000003 | instructor_desplazado | Función de Instructor desplazado cuando corresponda; la etiqueta no crea Instructor. |
| 2201000004 | acompanante | Acompañamiento contextual conocido. |
| 2201000005 | apoyo | Apoyo contextual al traslado. |

Agrupador no seleccionable como valor final ni valor inicial. Catálogo ampliable bajo su política de selección; no una instancia obligatoria de cada opción ni unicidad por Tipo.

Conservar asociación ordinaria, sin agregación/composición ni navegabilidad explícita. Los roles se indican junto a la clase cuyo conjunto o instancia nombran; no intercambiar multiplicidades al leer la asociación. Para las cuatro nuevas, dejar Nombre de asociación con su valor por defecto; los roles diferencian funciones.

### 24.2. Contratos y límites del perfil

#### Identidad, causante y resultado conocido

Desplazamiento es un hecho operativo, no la ficha de un Recurso o un EventoCalendario. Un trayecto funcionalmente relevante conserva identidad propia; un eventual regreso puede no existir o usar otros participantes y recursos. No copia obligatoria de ida/vuelta. Un movimiento incidental no exige crear un registro. La Configuracion efectiva puede habilitar la gestión conforme a PRC-012; deshabilitarla no demuestra que no hubo movimiento ni elimina antecedentes.

Referencia del causante y motivo aportan contexto sin convertir una cadena en integridad relacional universal. **Las relaciones concretas con Acta/ActaPractica u otro causante no se construyen en este perfil**; antes de operaciones que dependan de esa conexión deberá cerrarse su representación y control de referencias, sin afirmar una actividad vinculada sólo por texto. La economía conserva ApunteCausante en su vista responsable.

realizacion_completa vacío expresa conocimiento insuficiente; false permite ejecución parcial o ausencia conocida según hechos; true exige fundamento. Estados y esa afirmación deben ser coherentes con los hechos conservados. Estado en_curso requiere inicio sustentado; realizado_completo requiere realización suficiente; no_realizado exige conocimiento y no simple falta de evidencia. Cancelar después de una ejecución parcial conserva esa ejecución: no transforma automáticamente realizacion_completa o efectiva en false. Un Estado no ejecuta una transición, disponibilidad, comunicación, reserva o autorización.

#### Participaciones previstas y efectivas

Cada DesplazamientoPersona pertenece a un Desplazamiento y una Persona, con contexto propio. **No unicidad de la pareja Persona–Desplazamiento**, tampoco unicidad por función sin estudiar periodos/circunstancias. Funciones independientes pueden necesitar participaciones distintas.

prevista y efectiva son conocimientos independientes y opcionales. true/true permite coincidencia de previsión y realización; true/false, previsión no realizada con fundamento; false/true, incorporación no prevista conocida. Un vacío mantiene desconocimiento. No rellenarlos desde Estado o desde la mera existencia del vínculo. Cada función prevista/efectiva dispone de su Tipo opcional; no copia automática ni exigencia universal de ambas. Si una operación exige conocer la función, deberá resolverla antes de usar esa participación.

Una Persona sustituta requiere su propia participación; no cambiar Persona en el antecedente para aparentar que siempre fue la misma. La retirada o desactivación conserva los hechos previos. Los cambios posteriores de función, periodo o condiciones requieren antecedentes suficientes y recuperables; campos actuales más Auditoria no implementan ese histórico. Ser conductor no acredita permiso, capacitación, vigencia o compatibilidad; ser Instructor no implica conducción. Ninguna función otorga Rol/Permiso de seguridad.

Las Fechas de participación son hechos propios del periodo logístico: **no temporalidad obligatoria del puesto de una persona de contacto**. No se introduce PersonaContacto aquí, porque ya existe una participación concreta y justificada en el traslado, con responsabilidad distinta de un contacto organizativo.

#### Localizaciones y medios personales

Desplazamiento admite Direccion 0..* y no incorpora ubicacion_referencia, origen/destino escalar, correo o teléfono de contacto. Cada Direccion tiene exactamente un Tipo funcional principal; el uso nuevo **140200**, padre **100**, distingue origen/destino previstos/efectivos dentro de ese mismo clasificador. **No segunda asociación funcional de Direccion con Tipo.** Los tipos generales 140000 se conservan para sus demás usos y no se elige una etiqueta inadecuada por evitar esta ampliación.

Direccion.referencia_localizacion permite ubicaciones no postales; campos de dirección mantienen la representación de DC-025. Varias Direcciones del mismo Tipo pueden coexistir, con contexto suficiente para distinguir versión, alternativa o localización aplicable. Esto no construye una ruta ordenada: no tomar la primera como origen, imponer UK propietario/Tipo o añadir orden/tramos por analogía. Cuando se necesite una localización inequívoca, deberá resolverse aplicabilidad contextual antes de operar. Si varias alternativas no pueden distinguirse con el mecanismo vigente, preparar el detalle necesario antes de dicho uso.

Previsión y localización efectiva no se fusionan por coincidir sus valores. Cada instancia tiene un único elemento asociado; no reasignar al traslado la Direccion personal o del recurso compartida con otro propietario. El hecho propio del traslado debe ser interpretable y conservar procedencia cuando se obtiene de otro dato. No se exige duplicar todos los contactos de Persona, Centro o recurso.

Los medios para contactar con participantes pertenecen a **Persona**, con pluralidad y clasificación conforme al criterio actualizado. No Email/Telefono ni cadenas de contacto en DesplazamientoPersona. Las nueve colecciones explícitas pendientes de Persona/Empresa/Centro y el vínculo organizativo PersonaContacto **siguen en el lote diferido**; esta guía no los acredita construidos. Si una operación de comunicación requiere seleccionar medios, deberá resolver su mecanismo y destino conforme a sus fuentes antes de ejecutar, preservando el destino histórico utilizado.

#### Fechas y temporalidad

fechas_traslado y fechas_participacion responden a necesidades expresas de DOM-003 §9.10 y PRC-012, no a analogía. Ambos usos tienen padre 220 y cuatro hojas junto a su ficha. No una Fecha obligatoria por hoja, unicidad por Tipo, fecha actual por defecto, inicio/fin obligatorio si no se conoce o fecha de regreso fabricada. No derivar participación desde salida/llegada ni reemplazar Fechas con created_at/updated_at.

Cada Fecha necesita elemento asociado único, Tipo, naturaleza, precisión y fuente/contexto suficientes para distinguir episodio y aplicabilidad. Sólo comparar extremos del mismo periodo con precisión compatible; no inventar hora o duración para fechas parciales. Un final ausente no significa periodo indefinido. Fechas efectivas no demuestran finalización completa, condiciones satisfechas o efecto académico. Calendarizar y reprogramar corresponden a DC-019/PRC-010; no se obliga a crear EventoCalendario al crear el traslado.

#### Recursos, combinación y disponibilidad

Se conservan seis asociaciones N:M: Vehiculo previsto/utilizado, Remolque previsto/utilizado y Buque previsto/transportado. No obligatoriedad simultánea de los tres, ni deducir uso desde asignación o compatibilidad. Un recurso efectivo no elimina el previsto. Buque transportado no equivale a utilización náutica posterior. Perfil, documentación, Fechas técnicas y condiciones de recursos compartidos no se modifican desde esta vista.

**Las seis listas no identifican por sí solas la correspondencia de varias combinaciones simultáneas.** contexto_recursos aporta interpretación, pero no implementa una tupla, una asignación de conductor a Vehiculo o la relación de carga cuando varias opciones admitan lecturas distintas. Antes de una operación que exija esa precisión, resolver una representación recuperable y no ambigua; si una participación de recurso necesita información propia, revisar el concepto contextual conforme a DOM-003 §9.10.3. No crear por prevención DesplazamientoRecurso/Vehiculo/Remolque/Buque ni calcular combinaciones a partir del producto de listas.

Compatibilidad potencial, adecuación, disponibilidad del periodo completo, asignación, previsión y utilización son hechos distintos. Parámetros suficientes, condiciones y autorizaciones se verifican por sus fuentes, no por un Estado, enlace, Fecha o booleano disponible. Una misma identidad puede aparecer en previsión y ejecución; no asignación o disponibilidad universal por la existencia de asociaciones.

#### Conservación y condiciones antes de operaciones dependientes

Los cambios actuales de Persona, recurso, Direccion o catálogo no reinterpretan automáticamente el traslado anterior. Deben ser recuperables participantes, funciones, localizaciones y recursos pertinentes, previsión y hechos efectivos, fuentes y condiciones conocidas. El patrón de atributos actual no especifica almacenamiento de versiones por sí solo. **Antes de escrituras que modifiquen hechos significativos hay que cerrar el mecanismo suficiente de conservación e integridad**, incluidos cambios de previsión y participación, sin delegarlo exclusivamente a Auditoria, timestamps, Enlace o activo.

No operaciones UML, CRUD, código, datos o validadores ejecutados por preparar el perfil. Antes de usos dependientes: identidad/equivalencia, referencias de causante, función/localización temporalmente aplicables, información y parámetros suficientes, selección de Tipo/Fecha, compatibilidad y disponibilidad cuando procedan, permisos/Configuracion y conservación histórica. No se permite continuar una operación con información esencial indeterminada amparándose en estos límites. Desactivar no cancela hechos, borra documentos o libera automáticamente recursos.

La representación actual concreta del mecanismo transversal es Desplazamiento.direcciones/fechas_traslado y DesplazamientoPersona.fechas_participacion, propiedades derivadas 0..*. El propietario único y los tipos de Direccion/Fecha mantienen su contrato. Las dos asociaciones particulares de la base DC-024 se retiran del modelo al incorporar sus colecciones, sin eliminar las clases o clasificaciones compartidas. No se añade asociación particular de Enlace.

DOM-004 1.28 §45 concreta las hojas de arranque, padres y límites; no datos de catálogo cargados, operaciones ejecutadas o cambios a RF/RN por arrastre. La función organizativa PersonaContacto y las colecciones anteriores de Persona/Empresa/Centro siguen diferidas; este perfil aplica el criterio desde su preparación.

## 25. EventoCalendario — DC-019

Desarrollo de §§3.7/10.2/10.3 conforme a PRC-010 1.0: clase existente en Tiempo; referencia del hecho planificado conserva su pendiente técnico y no se implementa por un string. Se admite explícitamente Direccion para la localización propia de EventoCalendario; no se extiende automáticamente a Email/Telefono o medios personales. No se absorben Recordatorio/Notificacion de DC-026.

### 25.1. Asociaciones y adaptación transversal concreta

**Diferencia concreta con la base:** sustituir la asociación particular **EventoCalendario–Fecha** (Tiempo, 1 junto a EventoCalendario y 0..* junto a Fecha, roles vacíos) por **EventoCalendario.fechas_planificacion**, manteniendo significado de propietario único y pluralidad del mecanismo. Una vez incorporada la colección, retirar esa asociación particular del modelo; ocultar sólo la línea deja duplicidad en XMI. Conservar Fecha, Tipo–Fecha y el mecanismo heterogéneo común. No recrear el diagrama o las clases.

Añadir tres asociaciones ordinarias con Tipo, propiedad de **Clases::Transversales::Tiempo**, sin agregación/composición o navegabilidad explícita. Mantener Nombre de asociación con el valor por defecto; los roles diferencian cada función. No segunda asociación particular de Fecha/Direccion/Enlace. Los nombres de rol se indican junto a la clase que representan, sin invertir multiplicidades por la dirección de creación.

#### Asociación 1: Tipo — EventoCalendario — tipo_evento

**Acción:** añadir asociación ordinaria. **Propietario:** Clases::Transversales::Tiempo.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Tipo | tipo_evento | 1 |
| EventoCalendario | eventos_por_tipo | 0..* |

**Descripción exacta:**

> Determina la naturaleza descriptiva del evento mediante exactamente un Tipo de las ramas iniciales de formación o administrativas admitidas. No convierte recordatorio en la clase Recordatorio, mantenimiento en actuación ejecutada ni festivo en indisponibilidad automática. Usos 510000, 510001, padre explícito 500. Opciones iniciales: 5100000001 administrativo; 5100000002 formativo; 5100000003 evaluación; 5100000004 práctica; 5100000005 recordatorio; 5100010001 reunion; 5100010002 mantenimiento; 5100010003 festivo; 5100010004 cierre; 5100010005 asamblea. Agrupadores no son valores finales ni Initial value.

**Uso/agrupador 510000 — Eventos de formación. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5100000001 | administrativo |
| 5100000002 | formativo |
| 5100000003 | evaluación |
| 5100000004 | práctica |
| 5100000005 | recordatorio |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; no una instancia obligatoria por opción.

**Uso/agrupador 510001 — Eventos administrativos. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5100010001 | reunion |
| 5100010002 | mantenimiento |
| 5100010003 | festivo |
| 5100010004 | cierre |
| 5100010005 | asamblea |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; no una instancia obligatoria por opción.

#### Asociación 2: Tipo — EventoCalendario — recurrencia

**Acción:** añadir asociación ordinaria. **Propietario:** Clases::Transversales::Tiempo.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Tipo | recurrencia | 0..1 |
| EventoCalendario | eventos_por_recurrencia | 0..* |

**Descripción exacta:**

> Describe opcionalmente la modalidad de recurrencia del evento. No ejecuta un planificador ni genera ocurrencias, Fechas o Notificaciones. La ausencia de valor no se interpreta automáticamente como unico; resolver Configuracion efectiva y condiciones antes de utilizar una regla. Usos 510100, padre explícito 500. Opciones iniciales: 5101000001 unico; 5101000002 diario; 5101000003 semanal; 5101000004 mensual; 5101000005 anual; 5101000006 personalizado. Agrupadores no son valores finales ni Initial value.

**Uso/agrupador 510100 — Modalidades de recurrencia. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5101000001 | unico |
| 5101000002 | diario |
| 5101000003 | semanal |
| 5101000004 | mensual |
| 5101000005 | anual |
| 5101000006 | personalizado |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; no una instancia obligatoria por opción.

#### Asociación 3: Tipo — EventoCalendario — estado

**Acción:** añadir asociación ordinaria. **Propietario:** Clases::Transversales::Tiempo.

| Extremo junto a | Nombre de rol | Multiplicidad |
|---|---|---|
| Tipo | estado | 0..1 |
| EventoCalendario | eventos_por_estado | 0..* |

**Descripción exacta:**

> Clasifica opcionalmente la situación del evento en su propio contexto con hechos suficientes. No Estado de Notificacion o resultado del hecho planificado; finalizar o cancelar el evento no modifica automáticamente dicha actividad ni borra antecedentes. Usos 510200, padre explícito 500. Opciones iniciales: 5102000001 programado; 5102000002 en curso; 5102000003 finalizado; 5102000004 cancelado; 5102000005 aplazado. Agrupadores no son valores finales ni Initial value.

**Uso/agrupador 510200 — Situación del evento. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5102000001 | programado |
| 5102000002 | en curso |
| 5102000003 | finalizado |
| 5102000004 | cancelado |
| 5102000005 | aplazado |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; no una instancia obligatoria por opción.

### 25.2. Contratos, alcance y condiciones antes de operaciones

#### Evento, hecho planificado y referencia de origen

EventoCalendario conserva su propia identidad y contexto de coordinación; no es supertipo, copia o propietario de ActaPractica, convocatoria, Desplazamiento u otro hecho. Una Fecha no exige evento y un evento no exige una actividad duplicada. Puede existir un acontecimiento administrativo con identidad propia. titulo conserva la denominación histórica; no se añade nombre redundante ni se confunde con Titulo náutico.

referencia_hecho_planificado permite conservar una referencia verificable cuando haya un hecho originario; **no implementa una relación heterogénea controlada por ser string**. Su representación técnica, cardinalidad suficiente para los casos admitidos, integridad y recuperación deberán cerrarse antes de operaciones que necesiten esa vinculación. Se conserva el pendiente de la base sin recuperarlo como entidad_type/entidad_id por inercia ni dibujar conexiones a todas las clases. No declarar una actividad enlazada sólo por texto.

El perfil delimitado no construye asociaciones concretas de participantes, recursos o lugares físicos del hecho planificado. contexto_participantes/contexto_recursos describen necesidades y condiciones, sin conjuntos controlados, reservas, asignación, disponibilidad calculada o hechos efectivos. Antes de operaciones que necesiten identidades/roles/periodos específicos deben resolverse en su responsabilidad, con representación suficiente, sin usar listas ambiguas de texto.

#### Naturaleza, Estado y recurrencia

tipo_evento utiliza exactamente un Tipo descriptivo admitido de **510000 o 510001**, ambos con padre explícito **500** en la coordinación actual. Las ramas existentes conservan códigos/opciones; su solapamiento nominal se resuelve por significado y contexto, no por seleccionar simultáneamente dos naturalezas. La hoja recordatorio es una naturaleza de evento, no crea Recordatorio; mantenimiento no demuestra actuación ejecutada y festivo no bloquea automáticamente recursos. **510002 permanece reservado**, sin hojas recuperadas o inventadas por su mención histórica.

Estado es opcional conforme a DOM-003/PRC-010 cuando la situación esté conocida y sea necesaria; se usa **510200**, padre **500**, y no **511300**, correspondiente a notificaciones. programado, en curso, finalizado, cancelado y aplazado describen el contexto del evento, con fundamento suficiente. Finalizar un evento no finaliza una práctica, acredita presentación a examen o realiza un traslado. Cancelar/aplazar conserva los antecedentes y provoca revisión de dependencias afectadas; no cancela automáticamente actividad, recursos, recordatorios o comunicaciones.

recurrencia es opcional y descriptiva, uso **510100**, padre **500**. Una hoja diario/mensual/personalizado no constituye regla ejecutable. contexto_recurrencia/referencia_regla_recurrencia conservan lo conocido; antes de generar ocurrencias deben precisarse patrón, zona horaria cuando proceda, límites, excepciones, identidad de ocurrencias y criterio ante cambios de serie. No se añade una clase Serie/Recurrencia ni un motor por disponer de una etiqueta. La Configuracion efectiva de recurrencia_por_defecto se resuelve por DC-031/DOM-004, no como Initial value fijo en la asociación ni interpretando toda ausencia como unico.

#### Tiempo, duración y día completo

Fechas propias del evento mediante **fechas_planificacion**, uso **222929**, padre **220**: inicio/fin previstos, confirmados y efectivos del contexto del evento, cancelación y reprogramación. No una Fecha obligatoria de cada Tipo, unicidad elemento/Tipo, sustitución de created_at/updated_at o copia automática de las Fechas de la actividad. Las Fechas oficiales del hecho planificado conservan su responsabilidad y no cambian por reprogramar organizativamente.

Cada Fecha tiene elemento asociado único, Tipo, naturaleza, precisión, fuente y contexto/episodio suficientes. Varias del mismo Tipo permiten antecedentes, pero no implementan por sí solas una secuencia completa de revisiones. Distinguir versión/alcance y resolver qué hechos son aplicables antes de comparar. Sólo comparar inicio/fin del mismo periodo con precisión compatible; no inventar hora o duración de una fecha parcial ni tratar fin desconocido como infinito. Fechas efectivas del evento no acreditan ejecución académica/logística del hecho originario.

Duraciones previstas/confirmadas son magnitudes conocidas, no negativas y con precisión/contexto suficientes. Cero sólo expresa un hito instantáneo sustentado, no un valor desconocido. Vacío significa desconocimiento; no sustituir por cero o restar Fechas parciales sin regla. Una duración confirmada no borra la prevista, no representa horas reconocidas de Alumno y no define el periodo completo de compromiso de un recurso. todo_el_dia es opcional: true expresa planificación por día completo, no 24 horas universales, horas ficticias, ocupación exclusiva o reconocimiento académico. Antes de cálculo/intercambio temporal deben cerrarse zonas horarias, límites de día y precisión aplicables.

#### Localización y contactos: criterio actual

El histórico ubicacion textual se sustituye por **direcciones: Direccion 0..***, admisión explícita de EventoCalendario para su localización propia; no se incorpora ubicacion, origen/destino postal o dirección física alternativa. Direccion.referencia_localizacion permite posiciones no postales. contexto_localizacion conserva sólo condiciones de interpretación y no duplica la dirección.

Cada Direccion pertenece a un único elemento asociado y tiene exactamente un Tipo funcional principal. Uso **140300**, padre **100**, con localizacion_planificada/localizacion_confirmada dentro de la clasificación existente; **no segunda relación funcional de Direccion con Tipo**. Las opciones generales 140000 no se ofrecen por defecto cuando la función requerida sea la aquí definida. Varias del mismo Tipo son admisibles con contexto suficiente para distinguir alternativas o antecedentes; no UK propietario/Tipo o elección automática de la primera.

No copiar ni reasignar al evento las Direcciones cuyo propietario sea Persona, Centro, recurso o actividad. Si una localización del evento se obtiene de ellas, conservar procedencia y significado propio sin alterar las otras instancias. Confirmación no acredita uso efectivo del lugar y no genera reserva; los cambios del lugar actual no reescriben planificación histórica.

No se justifica Email/Telefono propio o PersonaContacto para este perfil. Los medios personales de participantes pertenecen a Persona y los contactos organizativos conservan el vínculo responsable, sin periodo laboral obligatorio. Las nueve colecciones pendientes de Persona/Empresa/Centro, PersonaContacto y ajustes anteriores —incluido DC-020— **siguen diferidos**. Si una operación necesita seleccionar destinatario/medio, resolverlo en su mecanismo responsable antes de ejecutar; no cadenas personales de contacto en el evento.

#### Comunicación e histórico

El booleano histórico generar_notificaciones **no se recupera como permiso o automatismo universal**. Crear/modificar/cancelar/reprogramar puede originar necesidades de comunicación conforme a PRC-014/DC-026; reglas, configuración, preferencias, facultades, destinatarios, canales e intentos requieren tratamiento propio. No crear Notificacion o Recordatorio al clasificar un evento, ni equiparar generado, enviado, entregado o leído. El origen de una comunicación podrá referenciar el evento conforme al mecanismo responsable, sin restaurar preventivamente la antigua relación rígida 1:N.

Los cuatro métodos históricos estaActivo, estaPendiente, puedeGenerarNotificaciones y esRecurrente quedan identificados para la futura especificación de comportamiento; **no operaciones UML añadidas** ni disponibilidad, pendientes o autorización de comunicación calculados por un booleano.

Una reprogramación significativa conserva planificación inicial, nuevas previsiones, motivo cuando sea necesario, secuencia y elementos afectados antes de modificar datos. No sobrescribir retrospectivamente confirmaciones o hechos efectivos. contexto_reprogramacion, colecciones Fecha y Enlace, activo y timestamps **no implementan versiones suficientes por sí solos**. Cerrar el mecanismo recuperable de conservación/integridad antes de escrituras dependientes, sin delegar todo a Auditoria. Cambiar tipos, lugares o recursos actuales no reinterpreta antecedentes.

Antes de operaciones: identidad/equivalencia, relación con el hecho originario cuando se necesite, sujetos/recursos/localización aplicables, reglas temporales/recurrencia, revisión de dependencias, condiciones y disponibilidad, permisos/Configuracion y recuperación histórica suficiente. Los límites anteriores no autorizan continuar con información esencial indeterminada. No código, tareas programadas, datos de catálogo, validadores o gestión operativa ejecutados por preparar este perfil.

DOM-004 fija correspondencias, padres y opciones de EventoCalendario. Su naturaleza tiene exactamente un Tipo; Estado y recurrencia son opcionales según la necesidad y el conocimiento. La existencia de ocho Fechas posibles no obliga a crearlas todas. El perfil corresponde a DC-019.

## 26. comunicaciones y preferencias — DC-026

Desarrollo de §§10.9–10.16 y PRC-014, con cinco clases existentes y doce relaciones conservadas. No cambia la identidad de Persona/Usuario, la ausencia de canal común obligatorio, estados obligatorios vigentes, canal/resultado individuales opcionales hasta resolución o la preferencia única por Persona. La representación lógica de reglas se concreta sin fijar persistencia física, y las referencias heterogéneas e historia de intentos mantienen condiciones previas antes de operaciones dependientes.

### 26.1. Contratos lógicos de contenido estructurado

**Contrato lógico de variables — junto al elemento.** variables_permitidas es un array JSON lógico serializado en string, sin decidir columna física JSON. Cada entrada tiene nombre (string no vacío, único), tipo (string/boolean/int/decimal) y obligatoria (boolean). Puede tener descripcion legible. Los nombres identifican datos declarados; no expresiones, llamadas a funciones, rutas de acceso libres o código. Array vacío significa que no se declaran variables; ausencia expresa que no se conserva una declaración, y antes de generar un contenido con variables deberá resolverse la declaración aplicable.

variables_utilizadas es un objeto lógico nombre→valor de los datos comunes realmente materializados, validado contra la declaración aplicable y sus tipos. No sustituye personalización individual o copia todos los datos de Persona. Conservar la declaración/valores o referencia recuperable cuando sean necesarios para interpretar el contenido histórico. Los marcadores, representación/escape por canal y motor de contenido deben concretarse antes de generar; guardar estas estructuras no ejecuta sustituciones o evalúa código.

**Contrato lógico de reglas personales — junto a PreferenciaComunicacion.reglas.** Se concreta ahora una representación lógica JSON serializada en string; no se decide motor, columna física o esquema de persistencia. El documento tiene version=1 y reglas como array. Los códigos de Tipo se conservan como strings, sin derivar jerarquía de su longitud.

| Campo del contrato | Tipo lógico y presencia | Significado / validación |
|---|---|---|
| version | Entero obligatorio, 1 | Versión del contrato lógico, no versión de una comunicación o código Tipo |
| reglas | Array obligatorio | Puede estar vacío: no particularizaciones; no obliga a materializar preferencias vacías |
| reglas[].clasificaciones | Array no vacío de códigos Tipo | Hojas admitidas de 511400; no agrupadores o comodín implícito |
| reglas[].canales_permitidos | Array opcional de códigos Tipo | Hojas de 511100, sin duplicados. Vacío expresa ninguna autorización personal de canal opcional en ese alcance; no deshabilita una obligación superior |
| reglas[].canales_preferentes | Array opcional ordenado de códigos Tipo | Hojas de 511100 únicas, en orden personal explícito, sin habilitar capacidades. No implica marca Ordered del atributo UML string |
| reglas[].canales_excluidos | Array opcional de códigos Tipo | Exclusiones personales; no invalida restricciones superiores o crea permisos |
| reglas[].acepta_opcionales | Boolean opcional | Particularización para comunicaciones opcionales; no prueba de consentimiento o regla superior por sí sola |
| reglas[].prioridad | Código Tipo opcional | Hoja de 511200 dentro de los límites permitidos; no prioridad de seguridad o garantía de entrega |
| reglas[].horarios | Array opcional | Ventanas personales; cada una declara dias_semana (enteros 1=lunes a 7=domingo), desde/hasta HH:MM y zona_horaria identificable |

No claves duplicadas, campos desconocidos, códigos fuera de uso, valores null o expresiones evaluables. Campos omitidos heredan la resolución aplicable de Configuracion; omitir una particularización no equivale a excluir. Listas vacías se interpretan sólo según el campo declarado, sin inventar una opción de Tipo. Horarios vacíos no añaden restricción personal y no eliminan restricciones de Empresa o superiores.

Las clasificaciones de reglas no se solapan en esta versión: cada clasificación puede aparecer en una sola regla del conjunto, aunque una regla cubra varias. Así no hay prioridad tácita por posición o «última gana». Canales preferentes y excluidos son disjuntos; si se declaran permitidos, los preferentes pertenecen a ese conjunto y permitidos/excluidos no se contradicen. Ventanas con fin posterior a inicio en el mismo día; dividir un tramo que cruce medianoche. No duración universal de 24 horas o zona horaria inventada: resolver reglas temporales antes de ejecutar una selección horaria.

Esta versión admite particularizaciones explícitas por clasificaciones; no predicados arbitrarios, reglas por Empresa o combinaciones libres ocultas en texto. Una necesidad adicional exige evolucionar el contrato de forma compatible antes de usarla. Validar estructura y códigos antes de conservar reglas; definir resolución temporal/Configuracion y autorización antes de aplicar decisiones. La documentación no acredita que exista validador ejecutado.

La preferencia personal aplicable prevalece dentro de los límites de Configuracion efectiva de la Empresa responsable (con fallback general 1 cuando corresponda), disponibilidad técnica/destino y obligaciones superiores. No actualizar el catálogo maestro desde una preferencia, materializar una instancia por combinación o copiar todos los valores de Empresa. Cambios sólo al futuro, preservando el contexto realmente utilizado por comunicaciones anteriores. Si no hay Persona aplicable, no se fabrica una Persona desde Usuario para obtener preferencias.

**Códigos funcionales utilizados en este contenido estructurado:**

**Uso/agrupador 511400 — Clases funcionales de comunicación. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5114000001 | matricula |
| 5114000002 | pagos |
| 5114000003 | examenes |
| 5114000004 | practicas |
| 5114000005 | actas |
| 5114000006 | titulos |
| 5114000007 | sistema |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 511100 — Canales de comunicación. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5111000001 | email |
| 5111000002 | telefono |
| 5111000003 | whatsapp |
| 5111000004 | sms |
| 5111000005 | push |
| 5111000006 | correo_postal |
| 5111000007 | presencial |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

**Uso/agrupador 511200 — Prioridad de comunicación. Padre explícito: 500.**

| Código funcional | Opción inicial |
|---|---|
| 5112000001 | baja |
| 5112000002 | normal |
| 5112000003 | alta |
| 5112000004 | urgente |
| 5112000005 | critica |

Agrupador no seleccionable como valor final ni Initial value. Selección contextual y extensión por catálogo; una etiqueta no habilita canal, ejecución, consentimiento o entrega.

La decisión es lógica y concreta para el contenido de atributos string; no fija tablas, índices, columnas JSON, librería o lenguaje de ejecución. No añade Class/instancias PreferenciaComunicacion por regla ni asociaciones independientes a cada Tipo contenido en el documento. Las opciones del contrato se validan antes de guardar/aplicar; esta preparación no acredita código de validación ejecutado.

### 26.2. Contratos de comunicación, contactos e histórico

#### Identidades, contenido y selección

PlantillaNotificacion es definición reutilizable; Notificacion conserva contenido concreto común y NotificacionDestinatario su materialización personal cuando difiera. Un borrador puede carecer de contenido definitivo; antes de comunicar debe existir contenido suficiente, recuperable y pertinente al canal. Cambiar plantilla, variables o datos de Persona no reescribe lo comunicado. version_contenido es etiqueta, no versionado implementado.

La clasificación de plantilla y comunicación debe ser compatible en el contexto aplicado; una modificación de plantilla no reclasifica retrospectivamente sus comunicaciones. No recuperar es_predeterminada como selección universal: la plantilla aplicable y valores por defecto dependen de reglas/Configuracion, no de una bandera aislada. El canal sugerido es una entrada, no el canal obligatorio común de Notificacion. La prioridad 511200 es tratamiento/orden dentro de sus reglas, sin autorización o envío garantizado.

Notificacion y Recordatorio conservan referencias verificables de origen cuando sean necesarias; NotificacionDestinatario debe identificar exactamente un destinatario funcional. **Las referencias string no implementan integración heterogénea controlada.** Antes de operaciones que dependan de esa conexión, resolver representación, integridad, equivalencia y recuperación suficientes. No FK encubierta a Persona/EventoCalendario o superclases Notificable/Recordable/Destinatario por tener referencias de distintas naturalezas.

No se impone unicidad universal a Notificacion–destinatario: una materialización debe ser diferenciable por contexto, sin duplicados accidentales, y los reintentos no generan por defecto una nueva Notificacion o destinatario. Una Notificacion puede existir sin destinatarios; para materializar comunicación efectiva debe tener los necesarios, al menos uno según sus reglas.

#### Canal, destino y personas de contacto

Resolver por destinatario Configuracion efectiva, particularización personal aplicable o fallback, capacidades técnicas, destino pertinente y restricciones/obligaciones superiores antes de realizar la comunicación. Generación y materialización pueden preceder a esa resolución: canal_efectivo y resultado_comunicacion pueden estar ausentes; estado_comunicacion es obligatorio. No se inventa un canal o resultado para rellenar una ausencia.

Los datos maestros de contacto pertenecen a Persona, Empresa, Centro u otro propietario admitido, con multiplicidad y Tipo conforme a DC-025 y al criterio actualizado. Una Persona conserva su identidad por encima de Alumno/Instructor o papel contextual; Usuario no se fuerza a Persona ni a Email personal. No Direccion/Email/Telefono propios en estas cinco clases por rutina y no nombres/teléfonos de persona de contacto en cadenas alternativas.

**destino_previsto/destino_utilizado son hechos de planificación/comunicación individual**, con canal, contenido, episodio y procedencia identificables; no son datos maestros nuevos de contacto ni un segundo propietario de su registro. El valor efectivamente usado debe permanecer recuperable aunque cambie el medio actual. referencia_medio_contacto permite trazabilidad, pero no sustituye el valor histórico o autoriza su uso. Si se requiere una persona de contacto organizativa, preparar su vínculo completo con puesto/función contextual antes de utilizarlo, conservando medios múltiples en Persona y sin temporalidad laboral obligatoria. No se declara ese vínculo construido desde este bloque.

La modificación autorizada de contactos corresponde a su mantenimiento responsable; ninguna preferencia o materialización modifica automáticamente Persona o contacto. Tener un medio no acredita autorización de envío, consentimiento, preferencia o capacidad de canal.

#### Estados, resultados e intentos

511500 describe el ciclo general de Notificacion; 511600 el estado individual; 511700 el resultado individual conocido. Pendiente puede coexistir en grupos diferentes sin unificar significados. El Estado general no es agregación automática de todos los destinatarios ni un fallo individual demuestra fallo total. finalizada no acredita entrega, lectura o confirmación; cancelada conserva hechos ya producidos. Un resultado indeterminado es conocimiento de incertidumbre, distinto de ausencia de resultado todavía no aplicable.

Número de intentos no negativo y conocido, sin inicial 0 para fabricar historia: cero sólo cuando se conoce ausencia de intentos, vacío cuando no se puede determinar. Generación, programación, intento, envío, entrega, lectura y confirmación son hechos distintos; un fallo o ausencia de error no acredita entrega. Lectura/confirmación requieren su evidencia propia y canal capaz de conocerla. No se infiere false de no tener evidencia.

El valor vigente de canal/destino, contenido, error y resultado **no conserva por sí solo todos los intentos/reintentos**. Deben poder reconstruirse sus diferentes episodios, Fechas, destinos, canales, contenido y resultados cuando existan. referencia_historico y las Fechas apuntan a necesidad/antecedentes conocidos, no implementan esa estructura. Antes de operaciones que produzcan o modifiquen intentos hay que cerrar su representación e integridad suficientes; no se introduce preventivamente Intento/Reintento/Error como Class mientras no se concrete su necesidad y contrato completos. No sobrescribir destinos anteriores, simular un intento para completar registro o repetir automáticamente ante resultado incierto.

#### Recordatorio, Fechas y configuración

Recordatorio conserva qué se debe recordar, condiciones y cuándo; puede generar cero o múltiples Notificaciones sin ser una de ellas. Cambiar/cancelar recordatorio no borra comunicaciones ya generadas. Finalidades 512000–512003 y recurrencia 510100 no crean hechos, vencimientos oficiales, motores o avisos por elegir una hoja. Una modalidad recurrente necesita regla, periodo/episodio, límites y excepciones suficientes antes de generar ocurrencias; no se implementa un temporizador aquí. EventoCalendario sólo si hace falta coordinación operativa.

Fechas propias expresamente admitidas: Notificacion 222930, NotificacionDestinatario 222931 y Recordatorio 222932, todos con padre 220. Cada Fecha tiene propietario único, Tipo, naturaleza, precisión, fuente y episodio. No una de cada hoja obligatoria, unicidad por Tipo o copia automática de Fechas del hecho origen. La previsión común no es Fecha de envío individual; una Fecha de intento no identifica por sí sola todo su resultado/canal/destino. No comparar episodios o precisiones incompatibles, inventar hora, usar created_at como envío o programar desde fecha incompleta sin resolver aplicabilidad.

No colecciones de Fecha nuevas en PlantillaNotificacion o PreferenciaComunicacion por analogía. Su evolución histórica requiere conservación de versiones/reglas cuando sea necesaria, sin imponer periodos laborales a un vínculo de contacto. Enlace no prueba autenticidad, entrega o consentimiento ni implementa versiones por ser URL. Documento externo no se modifica desde el sistema y cambiar su contenido manteniendo enlace no exige actuación por defecto.

#### Conservación y límites previos a ejecución

Conservar contexto pertinente de Configuracion/preferencias, plantilla y contenido materializado cuando influyeron en una decisión; no copiar todo si otra representación recuperable suficiente lo resuelve. Cambios posteriores de catálogo, contacto, plantilla, reglas o Configuracion no reinterpretan el pasado. Auditoria sólo complementa; activo, timestamps, texto, Enlace y Estado no implementan histórico funcional. La consulta de Auditoria conserva su responsabilidad del Administrador del Sistema, sin otorgarla por una función de comunicación.

Antes de escrituras dependientes: identidad/equivalencia, integridad de referencias y reglas, contenido y variables, destinatarios/destinos, permisos/Configuracion, disponibilidad de canal, tiempos aplicables e histórico de cambios/intentos suficiente. No usar estos pendientes para continuar con información esencial indeterminada. La documentación y el UML no ejecutan envío, validadores, consultas externas o CRUD; código, proveedores y persistencia física permanecen en sus fases responsables.

Las nueve colecciones pendientes de Persona/Empresa/Centro, PersonaContacto y adaptación de DC-020 y otras clases **siguen en el lote diferido**; el criterio se aplica desde ahora al perfil nuevo y no queda cerrado por él.

**Relaciones añadidas:** prioridad opcional en Notificacion mediante 511200; finalidad opcional de Recordatorio mediante 512000–512003 y recurrencia opcional mediante 510100. Las doce relaciones previas mantienen sus multiplicidades y propietarios, completando roles y documentación de uso. DOM-004 1.30 §47 fija correspondencias y opciones. Las Fechas propias de las tres clases ya admitidas se materializan como colecciones derivadas; no Fechas de plantilla o preferencias por analogía.

## 27. Núcleo económico — DC-027

### 27.1. Autoridad, alcance y diferencias concretas

La ampliación detalla las cinco Class concretas existentes en Clases::Economia. El XMI de preparación es **fav(20261109-154002).xmi**, SHA-256 **a17d4b55a25d16b186f28c3d9e033b4f203514157c5317a83bcec6e4c4b91d29**: cinco clases sin atributos ni operaciones, doce asociaciones incidentes y una nota combinada. Original sólo leído. No es el XMI antiguo inaccesible: se conserva aquel límite independiente sin identificarlo con exportaciones posteriores.

| Clase completa | Atributos propios | Fecha propia preparada |
|---|---:|---|
| ObligacionEconomica | 30 | 222933 |
| Pago | 29 | 222934 |
| PagoObligacion | 20 | 222935 |
| ApunteContable | 29 | 222936 |
| ApunteCausante | 21 | No por analogía |

Se conservan las doce asociaciones, sus propietarios, nombres de asociación y multiplicidades; las ocho clasificaciones conservan sus opciones. ObligacionEconomica tiene concepto_obligacion obligatorio y ApunteContable admite estado_apunte opcional. Los nombres camelCase existentes de asociación se conservan; los nuevos nombres de rol son snake_case. Orden de escritura no exige invertir ni reconstruir relaciones.

Se mantienen AlumnoActa y Tipo sin alterar sus perfiles. No operaciones, generalizaciones, superclases artificiales, clases por cada estado, PlanPago/Cuota, asociaciones a todos los sujetos o mecanismos físicos. Las referencias heterogéneas se precisan funcionalmente; su integridad técnica no queda implementada por atributos string.

Las fichas canónicas de DC-027 §13 gobiernan el detalle actual. Los apartados anteriores de base sin atributos conservan su alcance histórico de representación inicial; no ordenan eliminar los atributos de esta ampliación. No se declara una nueva primera consolidación ni se rebajan otros perfiles cerrados.

### 27.2. Contratos de cantidades, referencias y trazabilidad

#### Importe, moneda y aplicación

ObligacionEconomica conserva la exigencia; Pago el hecho de entrega/recepción o acreditación; PagoObligacion su distribución; ApunteContable el movimiento interno. Ni una etiqueta pagado, ni un justificante, ni la existencia de apunte demuestran satisfacción total. La exención o no exigencia necesita fundamento: **4102000006 exento no es una forma admisible de Pago en este perfil** y no genera Pago ficticio. Su procedencia histórica se conserva.

Los importes son decimales exactos conceptuales, sin fijar precisión/escala SQL. Pago e importe aplicado son magnitudes positivas cuando determinados; una obligación conocida puede tener importe cero si se fundamenta; los componentes de apunte son magnitudes no negativas con dirección/efecto expresos en contexto_importes y contexto_rectificacion. No usar signo negativo improvisado para devoluciones, gastos o correcciones ni inferir signo universal desde una hoja. No Initial value cero o EUR. Moneda obligatoria para interpretar cantidades; ausencia de importe en obligación/Pago expresa desconocimiento permitido y exige condiciones/acreditación suficientes, sin ejecutar aplicaciones hasta conocer el importe disponible y exigible.

Antes de operaciones de cálculo o aplicación: cerrar representación canónica de moneda, escala y redondeo, dirección/efectos por naturaleza, componentes e impuestos admitidos, validación y política de importes cero, compatibilidad entre concepto y naturaleza y reglas de límites. El UML no implementa cálculos, tributación, facturación, doble partida, conciliación bancaria o transferencia de fondos. Una conversión entre monedas exige representación de origen/destino, criterio, tasa y precisión con hechos recuperables antes de admitirla; esta preparación no crea un subsistema de cambio ni suma monedas distintas.

Para aplicaciones ordinarias de misma moneda, positivas y efectivas, la suma de aplicaciones vigentes del Pago no excede su importe disponible y la suma destinada a una obligación respeta su exigencia conforme a hechos aplicables. No sobreaplicar por guardar filas por separado; determinar conjunto y concurrencia antes de escribir. Devoluciones, ajustes y compensaciones exigen interpretar sus efectos y antecedentes antes de recalcular: no restar automáticamente toda aplicación marcada rectificada ni sumar dos veces el efecto nuevo y el anterior. No se fija unicidad universal Pago–obligación: varios episodios pueden relacionar la misma pareja sin duplicado accidental. Datos preliminares corregibles sólo mientras las reglas lo admitan y no constituyan hecho consolidado.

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

La información económica no justifica nuevas colecciones Direccion/Email/Telefono o PersonaContacto por analogía. Los medios maestros siguen en Persona u otro propietario admitido, múltiples y clasificados por Tipo; un sujeto económico no se convierte en persona de contacto. Si una operación requiere contacto organizativo, preparar su vínculo completo con puesto/función contextual y referencia a medios de la misma Persona, sin temporalidad laboral obligatoria. Las nueve colecciones antiguas y adaptación de DC-020 permanecen diferidas, al igual que los restantes ajustes del lote.

Conservar Configuracion y Normativa efectivamente aplicadas cuando influyeron en la decisión; cambios posteriores no recalculan automáticamente el pasado. Permisos efectivos, circuito interno aplicable, identidad/equivalencia y validaciones deben resolverse antes de escribir. Esta preparación no implementa operaciones, código, proveedores, tablas, índices, impuestos, motor de cálculo ni nuevos procesos por cada hoja del catálogo.

**Clasificaciones económicas:** concepto_obligacion es obligatorio mediante Tipo, uso 414000; estado_apunte es opcional mediante Tipo, uso 410300. Las asociaciones y sus multiplicidades se definen en DC-027; no se recuperan FK, índices u operaciones históricas por analogía.

### 27.3. Extractos por elemento y situación de pago

### Extractos y atribución económica por elemento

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

### Situación de pago de AlumnoActa y del Acta completa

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

Antes de implementar estas consultas se concretarán fórmulas, signo/dirección y efectos, alcance de obligaciones incluidas, precisión temporal, moneda/redondeo, representación controlada de clase y registro, integridad y conservación de antecedentes/repartos. referencia_causante y otras referencias string no implementan ese mecanismo por sí solas. Este requisito queda confirmado; la representación técnica y el comportamiento de consultas siguen pendientes de desarrollo y revisión. No se declara cerrado el diseño completo del mecanismo por disponer de atributos.

Antes de operaciones dependientes se verificará que el diseño representa y permite comprobar extractos, atribuciones y situación de pago; no se realizarán operaciones con referencias o efectos indeterminados.

### 27.4. Viabilidad del curso y decisión del Gestor

Cada Empresa determina los criterios de viabilidad y las finalidades de sus cursos dentro de las condiciones obligatorias aplicables. El beneficio económico puede ser uno de sus objetivos, pero no es una finalidad ni precondición universal del modelo. La federación de vela puede decidir realizar un curso por su finalidad formativa o institucional de aumentar el número de personas tituladas, aunque no persiga beneficio económico. El sistema proporciona información económica interpretable antes, durante y después del curso, sin sustituir esa decisión del Gestor. El Acta conserva su identidad y las valoraciones se revisan sin convertirlas automáticamente en autorizaciones.

Se distinguirán:

| Valoración | Información requerida |
|---|---|
| Rentabilidad prevista | Ingresos esperados y costes/gastos estimados con sus supuestos, participantes previstos y criterio de atribución. No confundir previsiones con Pagos realizados o apuntes internos ya producidos. |
| Seguimiento durante el curso | Hechos económicos conocidos, importes todavía pendientes y estimación del trabajo restante, distinguiendo el resultado obtenido de la previsión final revisada. |
| Resultado final o revisado | Ingresos, costes/gastos y correcciones atribuibles al curso en el alcance y periodo definidos, conservando el detalle y la procedencia de cada cuantía. Un ajuste posterior debe poder explicar la variación sin reescribir la valoración anterior. |

La valoración debe permitir conocer el beneficio o pérdida y, cuando exista una regla definida, el margen correspondiente. No se fija aquí una cifra de beneficio, porcentaje exigible o fórmula universal de margen. Deben declararse la base, moneda, periodo y criterio económico: ingreso/gasto reconocido, cobro/pago y previsión representan hechos o medidas diferentes. Una cuantía pendiente de cobro puede influir en una valoración conforme a su criterio, pero no constituye dinero ya recibido. Sin información suficiente se mostrará la limitación o una estimación identificada, sin resultado de rentabilidad ficticio.

Considerar los ingresos y los costes atribuibles que correspondan: docencia, prácticas, recursos, buques, desplazamientos, materiales, comisiones y costes compartidos cuando exista criterio de reparto suficiente. La lista expresa necesidades de valoración y no crea automáticamente clases, hojas de Tipo, tarifas o gastos. ApunteCausante permite atribuir hechos reales; todavía debe concretarse la representación de las estimaciones y de sus versiones antes de implementar previsiones. No fabricar ApunteContable, Pago u ObligacionEconomica para completar un presupuesto.

No sumar de nuevo el mismo movimiento por aparecer relacionado con Acta, práctica, Persona y Buque. Diferenciar importe total e imputado y el conjunto de reparto; las tasas de un organismo externo no se convierten automáticamente en ingresos de la Empresa. Estar completamente cobrado no demuestra beneficio; ser rentable tampoco demuestra que todas las obligaciones estén cobradas o todos los gastos pagados.

**La comprobación de viabilidad y la decisión de realizar o continuar el curso corresponden al Gestor en cualquier momento de su vida útil**, dentro de sus permisos y condiciones aplicables. El sistema aporta información y advertencias; no impone aprobación, cancelación o bloqueo automático por superar o no un umbral de beneficio. La existencia de una pérdida o incertidumbre permite revisión y decisión humana, sin falsear el resultado económico mostrado. Cuando se conserve la decisión, deben poder interpretarse su fundamento, responsable y valoración utilizada; no se declara aquí implementada su representación o un nuevo procedimiento de aprobación.

Antes de utilizar consultas y decisiones dependientes deben quedar definidas la representación de previsiones y versiones, las fórmulas, las atribuciones, las referencias controladas y el histórico suficiente.

### 27.5. Viabilidad según Empresa y finalidad del curso

CU-009 — Crear y preparar un Acta, §3.5 y §19, establece que la rentabilidad positiva no es una precondición universal, que una circunstancia desfavorable no decide por el Gestor y que este puede optar por realizar el Acta por un motivo pertinente mientras no exista un impedimento obligatorio. PRC-002 §2.1 distingue igualmente información económica, valoración de viabilidad y decisión del Gestor.

La viabilidad depende del criterio aplicable de cada Empresa y del contexto concreto, no de un umbral de beneficio impuesto a todo el sistema. Puede considerar resultado económico, cobertura de costes, finalidad formativa o institucional y otras condiciones pertinentes. No se impone una lista cerrada, una política codificada específicamente para la federación, una configuración técnica nueva o un valor positivo por defecto. La finalidad de aumentar el número de personas tituladas es el ejemplo confirmado para la federación y no un objetivo obligatorio de todas las Empresas.

Debe conservarse la diferencia entre resultado económico y finalidad que justifica la decisión: realizar un curso por interés formativo no transforma una pérdida en beneficio ni exime de mostrar costes, ingresos, previsiones, incertidumbre y criterio de atribución. El Gestor puede comprobar y revisar la valoración a lo largo de la vida útil, pero no neutralizar condiciones normativas, de seguridad u otros verdaderos impedimentos obligatorios. Condiciones de Empresa/Configuracion y decisión del Gestor operan dentro de esos límites.

## 28. Auditoria — DC-029

### 28.1. Fuentes, alcance y diferencias concretas

Se reutiliza la Class concreta Auditoria en **Clases::Transversales::Auditoria**, sin atributos/operaciones en el XMI de preparación **fav(2).xmi**, SHA-256 **fcfbd3c57e7195175c6cd408224ec1ba6d3cb852d2df260c4ed2eb005deebda6**. Original sólo leído; no es el antiguo XMI inaccesible y se conserva aquel límite independiente.

Las asociaciones de Auditoria conservan la responsabilidad de actor y clasificaciones. El orden de escritura no determina la dirección semántica de una relación.

Fuentes vigentes responsables contrastadas: DOM-003 **1.44 §§12.12–12.17**; DOM-004 **1.31 §§7.1/12/13**; DOM-002 **RN-AUD-001–021**, en particular cambio, inmutabilidad, gobierno y consulta exclusiva; RF-000 **RF-AUD-001–009**; PRC-016 **1.2 §§2.7/5.17**, para la frontera con seguridad. Se utiliza su contenido pertinente, sin declarar reauditoría global de esos documentos. DC-000 §19/ARQ-000 §21.18 y precedentes de fichas completas gobiernan revisión; NOM-004 conserva la herramienta. No se sustituyen reglas actuales por fichas históricas.

La ampliación tiene **18 atributos**, todos ReadOnly; sólo id añade Identificación. No activo, updated_at o deleted_at. Sin created_at, fecha_hora, IP/user_agent, marcas técnicas o particionamiento fijados en esta fase. No Fecha, Enlace ni medios de contacto añadidos por analogía: la necesidad temporal funcional propia no está concretada para justificar una colección. La procedencia temporal y las marcas exclusivamente técnicas se resolverán antes de operaciones dependientes; no se les inventan códigos Fecha.

Las fichas de §13 gobiernan el detalle vigente; los apartados anteriores conservan la base conceptual sin atributos y su cierre histórico, sin ordenar eliminar este detalle. No una nueva primera consolidación ni rebaja rutinaria de la base.

### 28.2. Contrato lógico del cambio

**Contrato lógico de Auditoria.cambios — junto al atributo.** Es un documento lógico serializado en string; no una columna física JSON ni una entidad AuditoriaDetalle. Se concreta el contenido necesario para interpretar antes/después, sin elegir biblioteca, tabla o lenguaje.

| Campo lógico | Presencia y tipo | Significado / validación |
|---|---|---|
| version | Entero obligatorio, 1 | Versión del contrato de cambios. |
| elementos | Array obligatorio | Cero o más cambios relevantes de la misma actuación sobre el único elemento principal. No captura automática de todo el objeto. |
| elementos[].elemento | String no vacío, único dentro del documento | Nombre o ruta semántica explícita del dato afectado; no expresión ejecutable o acceso libre a datos. |
| elementos[].antes | Objeto obligatorio | Estado anterior conocido o razón explícita de su ausencia/no representación. |
| elementos[].despues | Objeto obligatorio | Estado posterior conocido o razón explícita de su ausencia/no representación. |
| antes/despues.estado | String obligatorio | Uno de conocido, nulo, ausente, desconocido, no_aplica u omitido_por_proteccion. Son palabras del contrato, no hojas nuevas de Tipo. |
| antes/despues.tipo | String sólo con estado conocido | string, boolean, int, decimal o referencia. |
| antes/despues.valor | Sólo con estado conocido | string para string; boolean lógico para boolean; representación decimal canónica en string para int/decimal; string de referencia identificable y recuperable para contenido complejo cuando proceda. |
| elementos[].descripcion | String opcional | Explicación pertinente del cambio, sin secretos o sustitución del hecho esencial. |

Campos omitidos no equivalen a null o ausencia del dato. Con estado distinto de conocido no se informa tipo/valor. ausente expresa que el dato no existía en ese lado; desconocido que no se conoce; no_aplica que no tiene significado en esa situación; omitido_por_proteccion que no se conserva su contenido por las condiciones de protección aplicables. nulo expresa un null conocido y no incluye tipo/valor; se distingue de ausente, desconocido o no_aplica. Un dato compuesto requiere una representación admitida explícita o referencia suficiente antes de utilizarlo: no convertirlo en string vacío, cero, false o ausente por conveniencia.

Para int, valor expresa signo opcional y dígitos sin separadores de miles; para decimal utiliza punto y precisión explícita, sin notación binaria, redondeo tácito o conversión por idioma. Antes de operar deben concretarse normalización y precisión compatibles con el dato de origen. referencia no es un objeto mutable leído desde su valor actual: requiere contenido histórico suficiente, recuperación e integridad resueltas antes de usarla. Si un cambio de colección/estructura no puede representarse fielmente en este contrato, definir una ampliación compatible antes de capturarlo; no esconder un objeto arbitrario en un string sin significado documentado.

Sin claves duplicadas, desconocidas o valores ejecutables. elementos no repite el mismo dato sin un contrato explícito de episodios; si la operación afecta varios elementos principales, generar las Auditorias pertinentes y correlacionarlas, sin mezclar propietarios dentro del array. Un documento ausente no afirma que no hubo cambios; array vacío expresa que no se conservaron entradas, con alcance explicado cuando sea pertinente. No crear un cambio ficticio para una consulta o actuación sin modificación.

La selección de datos auditables debe conservar lo relevante y respetar autorización/protección: no copiar contraseñas, hashes de credenciales, tokens, secretos u objetos íntegros por rutina. No conservar contenidos que las condiciones aplicables excluyan para después intentar borrarlos de un registro inmutable. La limitación debe explicarse sin revelar datos protegidos por nombre o descripción. La existencia de un contrato no acredita validador ejecutado; cerrar selección, representación e integridad suficientes antes de registrar cambios reales.

### 28.3. Contratos de registro, consulta y gobierno

**Identidad y referencias.** Cada Auditoria identifica exactamente un elemento principal, con clase/naturaleza y registro concretos interpretables. No confundirlo con Usuario actor, origen o solicitante de consulta. Una operación con varios elementos puede producir varias Auditorias; la correlación relaciona la actuación, no crea permiso de consulta ni sustituye relaciones del dominio. referencia_elemento/actor/origen/correlacion/antecedente no implementan vínculos heterogéneos controlados por ser strings. Antes de operaciones dependientes: cerrar identificación, admisibilidad, equivalencia, integridad, ámbito, recuperación histórica y correlación suficientes. Un Usuario conocido se conserva en actor; no hacerlo desaparecer por baja, SET NULL histórico o lectura desde una cuenta actualmente cambiada. Actuación automática no obliga a crear Usuario Sistema.

**Inmutabilidad.** Las dieciocho propiedades se declaran ReadOnly y no se introducen flags activo o marcas updated_at/deleted_at que sugieran modificación/borrado. La restricción también protege clasificaciones y relaciones: no reasignar actor, origen, elemento, Resultado o cambios de una Auditoria ya registrada. ReadOnly en UML no demuestra almacenamiento protegido, permisos de escritura, integridad o transacciones ejecutadas. Antes de registro real concretar inicialización completa, validaciones, atomicidad y garantías de inmutabilidad. Si una actuación evoluciona o se rectifica, conservar el nuevo hecho/registro correspondiente, sin completar retroactivamente una Auditoria pendiente. No mezclar ciclo mutable de la actuación con registro inmutable.

**Cambio e histórico funcional.** Auditoria complementa, no sustituye, los hechos de Pago, AlumnoActaTraslado, reconocimiento, participación, seguridad u otros. No capturar un cambio por cada modificación física sin relevancia funcional. Cambios anteriores/posteriores se expresan por el contrato lógico junto al atributo; no copia indiscriminada del elemento o datos de credenciales. contexto_autorizacion no concede acceso; referencia_politica conserva procedencia cuando sea relevante sin aplicar una política actual al pasado. Antecedentes y correlación necesitan diseño suficiente antes de poder reconstruir operaciones.

**Acción, origen y Resultado.** Acciones iniciales 011000 se reutilizan de forma contextual: created/updated describen acciones sobre el elemento auditado, no modificación de la Auditoria; deleted conserva el significado de baja/desactivación o hecho observado según contexto, sin autorizar borrado físico; restored no crea capacidad de restaurar no definida por el dominio. failed_login identifica el intento fallido de acceso específico, sin exigir registrar secretos o un Usuario ficticio. export/import no crean capacidades de exportación/importación universales. Clasificar un hecho no lo ejecuta.

Origen 011300 concreto y obligatorio, sin deducirlo únicamente de tener o no actor. programado, integración, importación, sincronización o administración pueden tener procedencia humana o cuentas conocidas que deben conservarse cuando correspondan. Elegir la clasificación principal según el hecho observado y conservar matices en referencia_origen/contexto_actuacion. Resultado 011800 opcional: realizado, no_realizado, parcial, indeterminado con hechos suficientes. No ausencia como no_realizado, ni error como ausencia de efectos, ni realizado como requisito académico satisfecho. El Resultado de Auditoria no reemplaza desenlaces del dominio.

La rama histórica 011100 mezcla etiquetas y descripciones técnicas —warning asociado a error interno e info a advertencias/efectos parciales—. Se preserva como evidencia, sin ofrecerla indistintamente con 011800 en resultado_auditoria. success puede orientar realizado sólo si se confirma alcance; invalid/unauthorized orientan rechazo conforme al hecho, sin negar efectos anteriores; warning requiere determinar si hubo efectos o incertidumbre; info no equivale universalmente a parcial. Sin conversión automática entre etiquetas.

**Consulta protegida.** RF-AUD-009/RN-AUD-021 reservan exclusivamente la consulta al Administrador del Sistema en su contexto y con autorización efectiva específica de ámbito/contenido. Gestor, Instructor, Alumno u otro Usuario no obtiene acceso por ser actor, conocer el elemento, administrar otra actuación o disponer de permiso genérico. La condición administrativa tampoco da acceso universal. Comprobar alcance antes de recuperar/presentar; correlación y búsquedas no amplían permisos. Distinguir coincidencias, ausencia de coincidencias dentro de lo consultado, impedimento y resultado limitado/indeterminado. Consulta vacía no demuestra ausencia histórica de actuaciones; no modificar Auditorias al consultar. No se crea una nueva clase o permiso genérico desde este diagrama.

**Auditabilidad y Configuracion.** Sólo el Administrador del Sistema determina ámbitos configurables dentro de límites superiores. Desactivación diferida: solicitud, periodo de seguridad prudencial y refrendo válido posterior; mientras no se perfeccione continúa auditándose. Solicitud, refrendo, cancelación/inefectividad y cambio efectivo conservan trazabilidad. No duración inventada, desactivación inmediata, hueco de auditoría u ocultación de registros previos por configuración. DC-031/Configuracion mantienen su contrato y pendientes de la política; referencia_politica no añade una clase ConfiguracionAuditoria ni una asociación nueva de configuración por registro. Antes de administrar cambios efectivos cerrar representación, granularidad, periodo y refrendo conforme a sus fuentes. Activación protegida no recibe automáticamente el mismo periodo.

**Tiempo, evidencias y medios.** El vigente diferencia marcas técnicas del registro y Fecha funcional. No se ha concretado aquí un hecho funcional propio que justifique una colección Fecha: no se crean usos/hojas Fecha por analogía. Los antiguos fecha_hora/created_at se tratan como necesidad de determinar cuándo se produjo y registró la actuación, pero no se recuperan timestamps técnicos en esta fase ni se esconden dentro de una Fecha funcional. contexto_temporal no implementa ese reloj u orden causal. Antes de registro/consulta temporal resolver instante de actuación y de registro cuando difieran, procedencia, precisión/zona y correlación necesarios; no inventar hora o cronología desde orden de ID.

Sin colección Enlace o contacto por rutina. Auditoria no es un nuevo propietario maestro de Direccion/Email/Telefono ni PersonaContacto. Los medios siguen en Persona u otro propietario admitido y la baja no destruye identidad/histórico. Si una actuación futura necesita contenido documental, conservar referencia/representación autorizada y recuperable sin modificar Documento externo o copiar datos completos innecesarios. La inmutabilidad del registro no demuestra que un enlace externo mutable conserve la misma evidencia. El lote anterior de contactos/localización permanece diferido.

**Diseño posterior.** No se restauran Auditable/AuditObserver/AuditService, estereotipo particionable, IP/user_agent, SQL/JSON físico, motor, librería o índices. Se mantiene la necesidad de dimensionar particionamiento/archivado/protección antes del diseño técnico, sin declarar borrado/ocultación permitido por alto volumen. Auditoria no se audita recursivamente por defecto; resolver protección de infraestructura sin cadena infinita. Este perfil no implementa registro, validación, consultas o gobierno de auditabilidad; los pendientes esenciales se resuelven antes de operaciones dependientes, no se rellenan con datos ficticios.

El perfil de propiedades de solo lectura y asociaciones de Auditoria se define en DC-029. No se añaden relaciones o hechos temporales funcionales por analogía.

## 29. AlumnoActaTraslado — DC-030

### 29.1. Autoridad, alcance y diferencias concretas

Se reutiliza AlumnoActaTraslado en **Clases::Academico::Actas**, sin atributos ni operaciones en el XMI de preparación **fav(3).xmi**, SHA-256 **d788315a23093e8c3e9892b61642d6933497a8346281f4af83504a0b292f18b4**. Original sólo leído; no se confunde con el antiguo XMI inaccesible y se conserva aquel límite independiente.

Se conservan dos asociaciones ordinarias en Actas, con nombres de asociación origen/destino, extremos y multiplicidades intactos. Se completan los roles vacíos, sin nuevas asociaciones o clases. AlumnoActa y el paquete compartido mantienen íntegros sus perfiles y Documentation. No invertir/recrear líneas por el orden de escritura o sustituir origen/destino por clases duplicadas.

Fuentes funcionales de AlumnoActaTraslado: DOM-003 §4.3, PRC-008, CU-006, RN-ALU-002/004/005 y RF-ALU-002. DC-030 desarrolla su perfil; DA-005 y DS-006 representan el propósito y la conservación de origen y destino.

Las 27 fichas concretan contexto y condiciones, causa conocida, trazabilidad de gestión/antecedentes/consecuencias, fundamento del traslado efectivo, Fechas propias y Enlaces. **No nueva asociación Tipo para Estado/motivo**: el vigente no cierra sus valores o granularidad y las fases del relato no se convierten en estados. motivo es texto contextual opcional; las condiciones exigibles se comprueban cuando correspondan. No booleano realizado para duplicar el significado de la clase.

La colección fechas_traslado se justifica por solicitud, autorización, resolución y efectividad expresamente previstas en PRC-008; uso **222937**, padre **220**, con sus cuatro hojas iniciales. Sin líneas particulares a Fecha o Documento. No colecciones Direccion/Email/Telefono ni persona de contacto por analogía. El lote anterior sigue diferido.

El detalle canónico vigente corresponde a §13. Las secciones iniciales conservan el alcance conceptual de la base y su cierre histórico sin atributos; no ordenan eliminar este perfil preparado. No nueva primera consolidación ni rebaja rutinaria de los cierres anteriores.

### 29.2. Contratos e invariantes del traslado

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

**Contactos y restantes fases.** Ningún contacto nuevo por analogía: medios múltiples de Direccion/Email/Telefono en Persona o propietario admitido, con Tipo funcional; vínculo organizativo contextual PersonaContacto cuando se prepare su clase completa, sin periodo laboral obligatorio. Las nueve colecciones antiguas y adaptación DC-020/restantes diferencias se mantienen en el lote diferido hasta terminar las vistas pendientes y revisar su aplicación coordinada. No reabrir los diagramas ya conformes durante la construcción de este perfil.

No operaciones UML, SQL/ORM, FK/índices, código, motores o persistencia decididos. Esta documentación prepara el perfil para construcción; no acredita transferencia ejecutable, validadores, reconocimiento, escrituras económicas o consultas históricas implementados. Los pendientes esenciales se cierran antes de ejecutar comportamientos dependientes, sin completar datos desconocidos con valores ficticios.

El perfil de AlumnoActaTraslado se define en DC-030. El uso temporal 222937 corresponde a DOM-004, sin nuevas clasificaciones de Estado o motivo por analogía.

## 30. PersonaContacto y medios personales reutilizados

### 30.1. Contrato y decisiones de representación

**Ubicación de la clase:** Clases::Organizacion. Representa un vínculo organizativo de una Persona y no un nuevo dato de Direccion/Email/Telefono; se reutiliza Organizacion sin nuevos paquetes. Los medios conservan Transversales::Contacto. Una Persona obligatoria por vínculo; un único elemento asociado obligatorio y verificable. Se adopta para esta referencia el patrón polimórfico ya utilizado en los mecanismos transversales, sin superclase artificial y sin líneas a cada posible destino. La pareja entidad_type/entidad_id no es una FK convencional contra varias tablas ni una decisión de motor, índice o mapeo ORM. Su validez deberá implementarse antes de operaciones dependientes.

| Discriminador estable inicial | Clase admitida | Interpretación de entidad_id |
|---|---|---|
| empresa | Empresa | Identidad de una Empresa existente |
| centro | Centro | Identidad de un Centro existente |

Los tokens son valores del registro de discriminadores, no códigos de Tipo o nombres físicos de tabla editables por el usuario. Son obligatorios conjuntamente; no vacíos, ni registro ausente, ni referencia por coincidencia de nombre. No inferir la clase por un número de id compartido entre tablas. Persona y elemento asociado se fijan al constituir el vínculo: otra Persona u organización exige otro vínculo; no reasignar los extremos para reinterpretar comunicaciones previas. Una nueva clase asociada requiere justificar necesidad y cerrar admisión, propiedad, selección e integridad antes de utilizarla. LugarExamen/LugarPractica/BuqueBase u otros conceptos no se habilitan automáticamente.

**Multiplicidad y equivalencia.** Cero o múltiples Personas de contacto por Empresa/Centro y cero o múltiples vínculos por Persona. Para la misma Persona y el mismo elemento asociado se utiliza un único vínculo operativo activo; sus varias funciones se conservan en la asociación múltiple con Tipo, sin duplicar Persona ni crear una fila por función. Antes de constituir o reactivar, resolver equivalencia y concurrencia para impedir vínculos activos equivalentes. No convertirlo ahora en UK física universal que impida conservar registros inactivos/históricos. Cambiar la redacción de contexto_contacto no justifica un duplicado. La actualización comunicada de funciones conserva la identidad del vínculo cuando no cambian Persona/elemento; la trazabilidad de actuaciones y comunicaciones conserva lo que resulte exigible, sin inventar periodos laborales o un historial ejecutado por updated_at.

**Funciones o puestos.** Cardinalidad 0..*: puede desconocerse el puesto, y una misma Persona puede atender varias funciones para una Empresa y otras diferentes para un Centro. No funciones obligatorias inventadas o valor desconocido. Una función se incluye una vez en el conjunto; el catálogo es ampliable mediante Tipo/DC-031. Un cambio comunicado actualiza funciones por la actuación autorizada; no altera las de otros vínculos. No cargo global de Persona, Rol de seguridad, función docente o Tipo del teléfono. La asociación de Tipo del medio conserva exactamente un Tipo principal conforme a DC-025; la clasificación múltiple de este vínculo es otra responsabilidad.

**Medios y selección efectiva.** Todos los medios pertenecen a Persona; pueden existir dos móviles, varios emails profesionales o direcciones del mismo Tipo. El vínculo no tiene teléfono/email escalar, colecciones propias de medios o referencias preferentes añadidas por defecto. Para comunicarse se consultan los medios de su Persona y se aplican ámbito, condiciones y preferencias vigentes; no se ofrecen indiscriminadamente todos los medios a cualquier usuario por compartir un vínculo. Si un proceso necesita seleccionar un subconjunto persistente para este contexto, deberá cerrar su representación y verificar pertenencia a esa misma Persona, disponibilidad y admisión antes de construirlo. No copiar datos o crear un segundo propietario como atajo.

Empresa/Centro mantienen sus medios generales propios y responsable. La persona de contacto puede coincidir con responsable, pero ni se deduce ese papel de las funciones ni se sustituye la relación actual. Un mismo teléfono puede tener el mismo valor en diferentes propietarios legítimos, sin compartir instancia o fusionar identidades. La comunicación individual conserva su destinatario y destino usados, aunque después cambien puestos, medios o vínculos.

**Sin temporalidad laboral obligatoria.** No fechas de inicio/fin previstas, duración laboral, renovación, antigüedad o colección Fecha por defecto. Los cambios se mantienen cuando se comunican. activo indica disponibilidad de este vínculo, no empleo vigente, permiso o confirmación automática de contacto. Desactivarlo conserva Persona, medios y otros vínculos; no borrado ordinario o deleted_at automático. Metadatos técnicos no sustituyen los hechos históricos ni autorizan reasignar el vínculo.

**Frontera ejecutable.** Antes de datos reales, concretar y probar discriminadores/existencia/pertenencia, ámbito y autorización, equivalencia/concurrencia, selección admisible de funciones y medios, conservación y reconstrucción de lo comunicado. La ficha no acredita validador, API, consulta derivada o catálogo cargados. Auditoria complementa y sigue siendo consultable sólo por Administrador del Sistema en ámbito autorizado; no sustituye el destinatario/destino histórico ni el mantenimiento funcional. Sin SQL/ORM, algoritmos externos, superclases o servicios añadidos.

### 30.2. Colecciones derivadas en Empresa y Centro

Empresa y Centro disponen de personas_contacto, colección derivada, única y de solo lectura con multiplicidad 0..*. Los vínculos se consultan mediante su referencia conjunta estable. No se crea por ello una asociación ordinaria adicional a cada posible clase asociada. Las colecciones de medios generales y la relación responsable conservan sus responsabilidades.

#### Empresa.personas_contacto

- **Nombre:** personas_contacto.
- **Multiplicidad:** 0..*.
- **Único:** sí.
- **Tipo:** PersonaContacto.
- **Descripción:**

> Colección derivada de vínculos PersonaContacto cuyo único elemento asociado es esta Empresa, identificados por entidad_type=empresa y entidad_id correspondiente a su identidad. Cada vínculo referencia exactamente una Persona y conserva sus funciones conocidas en ese contexto; puede haber varios vínculos de Personas diferentes. No devuelve copias de Persona ni incluye automáticamente contactos de otros elementos, aunque coincidan nombres o exista adscripción organizativa. Los medios personales se consultan en la Persona de cada vínculo y los medios generales del elemento asociado permanecen en sus colecciones propias. No sustituye responsable, acredita representación legal o concede autorización de comunicación.

- **Derivado:** sí.
- **ReadOnly:** sí.

#### Centro.personas_contacto

- **Nombre:** personas_contacto.
- **Multiplicidad:** 0..*.
- **Único:** sí.
- **Tipo:** PersonaContacto.
- **Descripción:**

> Colección derivada de vínculos PersonaContacto cuyo único elemento asociado es este Centro, identificados por entidad_type=centro y entidad_id correspondiente a su identidad. Cada vínculo referencia exactamente una Persona y conserva sus funciones conocidas en ese contexto; puede haber varios vínculos de Personas diferentes. No devuelve copias de Persona ni incluye automáticamente contactos de otros elementos, aunque coincidan nombres o exista adscripción organizativa. Los medios personales se consultan en la Persona de cada vínculo y los medios generales del elemento asociado permanecen en sus colecciones propias. No sustituye responsable, acredita representación legal o concede autorización de comunicación.

- **Derivado:** sí.
- **ReadOnly:** sí.

## Decisión vigente de lugares y previsión — 2026-11-22

El catálogo de lugares se amplía según las necesidades de las Actas y las participaciones y permite reutilizar identidades. No se exige precargar todos los lugares ni mantener una relación exhaustiva de sedes por convocatoria. La convocatoria y el lugar previstos del Acta son opcionales y modificables por el Gestor sin historial obligatorio de sus previsiones anteriores. Cada participación conserva su convocatoria y lugar propios; cambiar la previsión no los modifica, y otra convocatoria real se registra como otra participación sin borrar la anterior ni sus Resultados. La validez de un lugar para una convocatoria se comprueba con la información oficial o evidencia pertinente; no se deduce de su mera presencia en el catálogo. Lugar físico y Administración convocante no son equivalentes. No se reconoce automáticamente un aprobado parcial por coincidencia de lugar o territorio.

| Persistencia | Elemento de origen | Fuente responsable |
|---|---|---|
| lugares_examen | Clase LugarExamen; perfil vigente de 25 atributos, con cinco colecciones derivadas | DC-020 §16 |
| lugares_examen_equipamientos | Asociación equipamientoDeclarado entre LugarExamen y Tipo, N:M | DC-020; no clase nueva |
| alumnos_acta_convocatorias.lugar_examen_id | Asociación lugarExamen entre AlumnoActaConvocatoria y LugarExamen | DC-020/DC-012 |
| actas.lugar_examen_previsto_id | Asociación lugarExamenPrevisto entre Acta y LugarExamen | Decisión funcional de 22/11/2026; ampliación DC-020 |

Las referencias de navegación clase–ERD y ERD–clase representan la misma correspondencia. No duplican asociaciones UML ni claves externas. CU-064 y DA-063 justifican el registro y la reutilización; CU-009 la previsión inicial; CU-061/DA-060 su mantenimiento; CU-016/PRC-006 la participación individual.

Las menciones anteriores a una representación obligatoriamente pendiente de todas las sedes quedan superadas en ese alcance. Se mantiene la distinción asignado/efectivamente utilizado cuando ambos hechos existan. El perfil vigente de LugarExamen es el de DC-020 §16, con 25 atributos; los perfiles de 26 atributos son antecedentes.
