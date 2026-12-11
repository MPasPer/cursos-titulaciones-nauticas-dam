# RF-000 — Requisitos funcionales

| Campo                       | Valor                                                                                                                              |
|-----------------------------|------------------------------------------------------------------------------------------------------------------------------------|
| **Documento**               | Requisitos funcionales                                                                                                             |
| **Identificador**           | `RF-000`                                                                                                                           |
| **Versión** | 1.3 |
| **Estado** | En revisión |
| **Autor**                   | Miguel Angel Pastora Pereila                                                                                                       |
| **Fecha de creación**       | 2026-08-20                                                                                                                         |
| **Última revisión** | 2026-11-19 |
| **Descripción**             | Define y consolida los requisitos funcionales del sistema, organizados por áreas y trazados con las reglas de negocio del dominio. |
| **Documentos relacionados** | `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003`                                                                                      |
| **Dependencias**            | `ARQ-000` · `NOM-001` · `DOM-002`                                                                                                  |
| **Palabras clave**          | requisitos funcionales, funcionalidades, capacidades, dominio, reglas de negocio, trazabilidad, Sistema                            |



---

## Índice

- [1. Propósito del documento](#1-propósito-del-documento)
- [2. Alcance](#2-alcance)
- [3. Fuentes documentales](#3-fuentes-documentales)
- [4. Convenciones](#4-convenciones)
- [5. Identificación de requisitos funcionales](#5-identificación-de-requisitos-funcionales)
- [6. Áreas funcionales](#6-áreas-funcionales)
- [7. Criterios generales de interpretación](#7-criterios-generales-de-interpretación)
- [8. Estructura de los requisitos](#8-estructura-de-los-requisitos)
- [9. Títulos y condiciones de obtención — TIT](#9-títulos-y-condiciones-de-obtención--tit)
- [10. Actas — ACT](#10-actas--act)
- [11. Alumnos y AlumnoActa — ALU](#11-alumnos-y-alumnoacta--alu)
- [12. Instructores — INS](#12-instructores--ins)
- [13. Prácticas — PRA](#13-prácticas--pra)
- [14. Evaluación y exámenes — EVA](#14-evaluación-y-exámenes--eva)
- [15. Normativa y requisitos — NOR](#15-normativa-y-requisitos--nor)
- [16. Empresa y organización — ORG](#16-empresa-y-organización--org)
- [17. Centros y lugares — CEN](#17-centros-y-lugares--cen)
- [18. Recursos, Buques y logística — REC](#18-recursos-buques-y-logística--rec)
- [19. Calendario y planificación — CAL](#19-calendario-y-planificación--cal)
- [20. Documento y documentación — DOC](#20-documento-y-documentación--doc)
- [21. Notificaciones y comunicaciones — NOT](#21-notificaciones-y-comunicaciones--not)
- [22. Economía — ECO](#22-economía--eco)
- [23. Configuracion y clasificación — CFG](#23-configuracion-y-clasificación--cfg)
- [24. Seguridad y autorización — SEG](#24-seguridad-y-autorización--seg)
- [25. Auditoría, histórico funcional y trazabilidad — AUD](#25-auditoría-histórico-funcional-y-trazabilidad--aud)
- [25A. Formación teórica — FOR](#25a-formación-teórica--for)
- [25B. Personas e identidad personal — PER](#25b-personas-e-identidad-personal--per)
- [25C. Datos de contacto — CON](#25c-datos-de-contacto--con)
- [26. Cobertura y trazabilidad](#26-cobertura-y-trazabilidad)
- [27. Referencias](#27-referencias)

---

## 1. Propósito del documento

El propósito de este documento es definir el catálogo general de requisitos funcionales del Sistema.

Los requisitos funcionales expresan las capacidades, comportamientos y validaciones funcionales que el sistema deberá proporcionar para materializar las necesidades del dominio.

Este documento deberá servir como referencia funcional común para:

* análisis;
* procesos;
* casos de uso;
* diseño;
* modelado;
* implementación futura;
* pruebas;
* y trazabilidad.

Los requisitos se derivan principalmente de las reglas de negocio de `DOM-002 — Reglas de negocio del dominio`, en su versión vigente y con su estado documental propio.

La existencia de una regla de negocio no implica una correspondencia obligatoria uno a uno con un requisito funcional.

Una misma regla podrá:

* justificar un requisito;
* intervenir en varios requisitos;
* actuar como condición;
* o aplicarse transversalmente mediante un requisito general.

Del mismo modo, un requisito funcional podrá necesitar varias reglas de negocio para quedar completamente justificado.

---

## 2. Alcance

Este documento comprende los requisitos funcionales generales actualmente identificados para las áreas del dominio definidas en `DOM-002`.

Incluye capacidades relacionadas con:

* Títulos y sus condiciones de obtención;
* Actas;
* Alumnos y sus participaciones;
* Instructores;
* prácticas;
* evaluación y exámenes;
* Normativa;
* organización;
* Centros y lugares;
* recursos y logística;
* calendario y planificación;
* documentación;
* comunicaciones;
* economía;
* Configuracion;
* seguridad;
* histórico funcional;
* trazabilidad;
* y Auditoria.

Los requisitos se mantienen a nivel funcional.

No deberán interpretarse como una definición directa de:

* pantallas;
* formularios;
* clases;
* tablas;
* controladores;
* endpoints;
* servicios;
* componentes de interfaz;
* mecanismos ORM;
* ni otras estructuras técnicas concretas.

La materialización técnica de cada requisito deberá determinarse posteriormente en los documentos de arquitectura, diseño e implementación correspondientes.

---

## 3. Fuentes documentales

### 3.1. Fuente principal

La fuente principal para la definición y justificación de los requisitos funcionales es:

`DOM-002 — Reglas de negocio del dominio`.

Las reglas internas identificadas mediante:

`RN-<AREA>-<NNN>`

constituyen la referencia principal de trazabilidad utilizada en cada requisito.

---

### 3.2. Fuentes de apoyo

También deberán considerarse, cuando corresponda:

* `DOM-000 — Mapa del dominio`;
* `DOM-001 — Glosario del dominio`;
* `DOM-003 — Modelo conceptual del dominio`;
* `ARQ-000 — Marco de documentación y gobierno de la arquitectura`;
* `NOM-000 — Nomenclatura general del proyecto`;
* `NOM-001 — Nomenclatura documental`;
* y las demás normas de nomenclatura aplicables.

`DOM-002` mantiene la responsabilidad normativa sobre las reglas de negocio.

Los demás documentos aportan:

* contexto;
* terminología;
* estructura conceptual;
* convenciones;
* o reglas documentales.

No deberán utilizarse para ampliar silenciosamente un requisito más allá de las reglas que lo justifican.

---

## 4. Convenciones

### 4.1. Terminología del dominio

Los nombres de conceptos del dominio deberán mantenerse conforme a la terminología consolidada.

Cuando se haga referencia explícita a un concepto modelable se utilizará su denominación normalizada, entre otros:

* `Titulo`;
* `Acta`;
* `Alumno`;
* `AlumnoActa`;
* `Instructor`;
* `Practica`;
* `Tipo`;
* `Fecha`;
* `Documento`;
* `Empresa`;
* `Centro`;
* `Configuracion`;
* `Usuario`;
* `Rol`;
* `Permiso`;
* `Auditoria`.

La redacción de los requisitos no deberá introducir sin justificación sinónimos que puedan generar conceptos aparentemente diferentes.

---

### 4.2. Separación entre requisito y solución técnica

Los requisitos deberán expresar:

* qué debe permitir el sistema;
* qué debe conservar;
* qué debe determinar;
* qué debe comprobar;
* o qué debe garantizar funcionalmente.

No deberán imponer una solución técnica concreta salvo que dicha estructura forme parte del propio modelo funcional consolidado.

La aparición en un requisito de conceptos como:

* `AlumnoActa`;
* `TituloPractica`;
* `ActaCentro`;
* `PagoObligacion`;
* o `UsuarioRol`

se entenderá como referencia a conceptos funcionales del dominio y no como prescripción directa de tablas, clases o mecanismos de implementación.

---

### 4.3. Obligatoriedad

Las expresiones:

* **deberá**;
* **no deberá**;
* **solo deberá**;
* **deberá permitir**;
* **deberá garantizar**

representan obligaciones funcionales dentro del alcance del requisito.

Las expresiones condicionales como:

* cuando corresponda;
* cuando resulte necesario;
* cuando sea aplicable;
* cuando esté permitido

deberán interpretarse conforme a las reglas de negocio relacionadas.

---

### 4.4. Ejemplos y enumeraciones

Una enumeración podrá representar:

* una relación cerrada establecida por la regla de negocio;
* o una relación abierta cuando la propia fuente permita expresamente otras posibilidades.

No deberá interpretarse una enumeración como extensible cuando la regla fuente no proporcione dicha apertura.

Los ejemplos no deberán utilizarse para crear nuevas obligaciones funcionales.

---

## 5. Identificación de requisitos funcionales

### 5.1. Forma general

Los requisitos internos de este documento utilizarán la forma:

`RF-<AREA>-<NNN>`

donde:

* `RF` identifica un requisito funcional;
* `<AREA>` identifica el área funcional principal;
* `<NNN>` representa una secuencia de tres dígitos dentro del área.

La inserción ya existente RF-ECO-002A conserva su identificador estable y no provoca renumeración de requisitos posteriores. Es una excepción documentada de la serie existente, no una pauta para asignar sufijos nuevos de forma automática.

Ejemplos:

`RF-TIT-001`

`RF-ACT-003`

`RF-ECO-010`

---

### 5.2. Identificador documental e identificador interno

Deberán distinguirse:

`RF-000`

→ identificador documental de este documento.

`RF-<AREA>-<NNN>`

→ identificador interno de un requisito funcional consolidado dentro de `RF-000`.

La existencia de un requisito interno no implica la creación automática de un documento independiente para dicho requisito.

---

### 5.3. Estabilidad

Los identificadores internos deberán mantenerse estables una vez consolidado el catálogo y utilizado como referencia por otros documentos.

La numeración:

* no representa prioridad;
* no representa orden de implementación;
* no representa importancia;
* no representa dependencia;
* ni representa secuencia obligatoria de ejecución.

Las dependencias funcionales deberán expresarse mediante el contenido y la trazabilidad correspondiente.

---

## 6. Áreas funcionales

Los requisitos se organizan mediante las siguientes áreas:

| Código | Área                                          |
|--------|-----------------------------------------------|
| `PER` | Personas e identidad personal |
| `CON` | Datos de contacto transversales |
| `TIT`  | Títulos y condiciones de obtención            |
| `FOR`  | Formación teórica                              |
| `ACT`  | Actas                                         |
| `ALU`  | Alumnos y `AlumnoActa`                        |
| `INS`  | Instructores                                  |
| `PRA`  | Prácticas                                     |
| `EVA`  | Evaluación y exámenes                         |
| `NOR`  | Normativa y requisitos                        |
| `ORG`  | Empresa y organización                        |
| `CEN`  | Centros y lugares                             |
| `REC`  | Recursos, Buques y logística                  |
| `CAL`  | Calendario y planificación                    |
| `DOC`  | Documento y documentación                     |
| `NOT`  | Notificaciones y comunicaciones               |
| `ECO`  | Economía                                      |
| `CFG`  | Configuracion y clasificación                 |
| `SEG`  | Seguridad y autorización                      |
| `AUD`  | Auditoría, histórico funcional y trazabilidad |

La pertenencia de un requisito a un área identifica su responsabilidad funcional principal.

No impide que dicho requisito:

* se relacione con otras áreas;
* aplique reglas transversales;
* o sea utilizado por capacidades pertenecientes a otros ámbitos.

---

## 7. Criterios generales de interpretación

### 7.1. Regla de negocio y requisito funcional

Regla de negocio y requisito funcional cumplen responsabilidades diferentes.

Una regla de negocio establece:

* condiciones;
* restricciones;
* límites;
* obligatoriedades;
* validaciones;
* o comportamientos propios del dominio.

Un requisito funcional establece una capacidad que el sistema deberá proporcionar respetando dichas reglas.

Por tanto:

**regla de negocio ≠ requisito funcional**

---

### 7.2. Correspondencia no unívoca

No existe una relación obligatoria:

`1 regla → 1 requisito`

Una regla podrá:

* quedar cubierta directamente;
* quedar cubierta por varios requisitos;
* actuar como condición;
* o aplicarse transversalmente.

Un requisito podrá estar justificado por varias reglas cuando su capacidad necesite combinar responsabilidades relacionadas.

---

### 7.3. Requisitos transversales

Algunas capacidades se aplican a múltiples áreas.

Entre ellas se encuentran especialmente las relacionadas con:

* Normativa;
* histórico funcional;
* evidencia;
* Configuracion;
* Fechas;
* clasificación mediante `Tipo`;
* seguridad;
* y Auditoria.

Cuando exista un requisito transversal suficiente no deberá repetirse íntegramente su contenido dentro de cada área especializada.

El requisito especializado deberá expresar únicamente la responsabilidad propia de su contexto.

---

### 7.4. Histórico funcional

El significado histórico de un hecho deberá conservarse mediante la información funcional necesaria.

La existencia de `Auditoria` no deberá utilizarse como sustituto del histórico funcional.

Las aplicaciones específicas de este principio deberán mantenerse en los requisitos correspondientes cuando resulte necesario identificar qué información debe conservarse.

---

### 7.5. Clasificación mediante Tipo

`Tipo` constituye el mecanismo central de clasificación extensible del dominio.

Su utilización deberá mantenerse diferenciada de los conceptos que necesiten:

* identidad;
* relaciones;
* histórico;
* comportamiento;
* o responsabilidades propias.

Las reglas específicas se definen en el área `CFG`.

---

### 7.6. Validez funcional y autorización

La autorización de seguridad y la validez funcional de una operación son conceptos diferentes.

Un Usuario autorizado para intentar realizar una operación deberá seguir sujeto a:

* reglas de negocio;
* condiciones del dominio;
* Normativa;
* y demás requisitos funcionales aplicables.

---

### 7.7. Alta de elementos desde su contexto de participación

Cuando una creación o mantenimiento requiera un elemento participante que aún no existe, el Sistema deberá permitir iniciar su alta admitida desde ese contexto y comunicar el resultado identificable para continuar. Reutilizar la capacidad de alta correspondiente, conservar el trabajo de origen pertinente y comprobar por separado sus facultades y condiciones; el éxito del alta no acredita la validez o finalización de la actuación de origen.

Esta pauta confirmada por el responsable funcional (Inventario §26.236) no obliga a crear cualquier concepto desde cualquier documento: se aplica a elementos realmente participantes y con fuente responsable de alta. No autoriza duplicar identidades, completar participaciones ficticias o eliminar automáticamente elementos reutilizables ya conservados al cancelar el origen. No presupone include/extend, transacción o interfaz concreta. RF-PER-001/002 concreta su aplicación a Persona.

---

## 8. Estructura de los requisitos

Cada requisito se documentará mediante los siguientes elementos:

### 8.1. Identificador y denominación

Cada requisito comenzará mediante:

`RF-<AREA>-<NNN> — <denominación>`

La denominación deberá resumir la capacidad principal.

---

### 8.2. Requisito

El apartado:

**Requisito**

contendrá la obligación funcional propiamente dicha.

Deberá poder interpretarse independientemente de detalles innecesarios de implementación.

---

### 8.3. Dominio relacionado

El apartado:

**Dominio relacionado**

identificará los conceptos funcionales más directamente relacionados con el requisito.

La presencia de un concepto en esta relación:

* no implica necesariamente dependencia estructural;
* no determina cardinalidad;
* ni obliga por sí misma a una implementación concreta.

---

### 8.4. Reglas relacionadas

El apartado:

**Reglas relacionadas**

mantendrá la trazabilidad hacia las reglas `RN-<AREA>-<NNN>` que justifican o condicionan el requisito.

Un requisito podrá relacionarse con reglas pertenecientes a diferentes áreas.

---

### 8.5. Observaciones

El apartado:

**Observaciones**

se utilizará únicamente cuando resulte necesario aclarar:

* límites;
* diferenciaciones conceptuales;
* relaciones con otros requisitos;
* o criterios de interpretación.

No deberá utilizarse para introducir obligaciones funcionales que no aparezcan en el requisito o en sus reglas relacionadas.

---

## 9. Títulos y condiciones de obtención — TIT


**Índice del área**

- [9.1. `RF-TIT-001` — Definir las condiciones generales de obtención de un Titulo](#91-rf-tit-001--definir-las-condiciones-generales-de-obtención-de-un-titulo)
- [9.2. `RF-TIT-002` — Definir prerrequisitos para la obtención de un Titulo](#92-rf-tit-002--definir-prerrequisitos-para-la-obtención-de-un-titulo)
- [9.3. `RF-TIT-003` — Mantener la evolución de las condiciones de un Titulo](#93-rf-tit-003--mantener-la-evolución-de-las-condiciones-de-un-titulo)

### 9.1. `RF-TIT-001` — Definir las condiciones generales de obtención de un Titulo

**Requisito**

El sistema deberá permitir definir para cada Titulo las condiciones generales necesarias para su obtención con independencia de las Actas concretas que se organicen para dicho Titulo.

El catálogo inicial deberá quedar previsto para su incorporación al crear la base de datos con todos los títulos oficiales existentes dentro del ámbito del proyecto, sus atribuciones, documentación de referencia y exigencias de obtención. La preparación de este conjunto no se sustituye por un alta manual ordinaria de títulos a cargo de cada Empresa. Se conservarán fundamento oficial, vigencia y ámbito suficientes para interpretar la definición.

El catálogo deberá distinguir naturaleza de Licencia, Titulo, tarjeta y titulación individual acreditada. No acreditará por sí solo superación de formación, examen, reconocimiento, expedición ni habilitación individual. La oferta habilitada por Configuracion se mantendrá diferenciada de la existencia oficial del catálogo.

Las condiciones deberán poder expresar, cuando resulten aplicables, requisitos:

* académicos;
* formativos;
* prácticos;
* médicos;
* documentales;
* administrativos;
* económicos;
* de evaluación.

**Dominio relacionado**

* `Titulo`;
* condiciones de obtención;
* Requisito;
* `Prerrequisito`;
* formación;
* `TituloPractica`;
* Examen;
* requisito médico;
* `Documento`;
* tasa oficial;
* `Acta`.

**Reglas relacionadas**

* `RN-TIT-001`;
* `RN-TIT-002`.

**Observaciones**

Las condiciones generales pertenecen al Titulo.

Un Acta concreta deberá determinar posteriormente las condiciones que le resulten aplicables sin redefinir de forma independiente el significado general del Titulo.

No todos los Títulos deberán necesitar las mismas condiciones.

---

### 9.2. `RF-TIT-002` — Definir prerrequisitos para la obtención de un Titulo

**Requisito**

El sistema deberá permitir establecer como parte de las condiciones generales de un Titulo los prerrequisitos que deban encontrarse satisfechos para su obtención.

Entre dichos prerrequisitos podrá encontrarse la posesión previa de otro Titulo cuando así lo establezcan las condiciones aplicables.

**Dominio relacionado**

* `Titulo`;
* `Prerrequisito`;
* titulación previa;
* condiciones de obtención.

**Reglas relacionadas**

* `RN-TIT-002`;
* `RN-TIT-003`;
* `RN-NOR-008`.

**Observaciones**

La definición del prerrequisito pertenece al Titulo.

Su cumplimiento por una Persona concreta deberá determinarse posteriormente en el contexto del `AlumnoActa` correspondiente.

La definición del prerrequisito y su acreditación individual son responsabilidades diferentes.

**Precisión de acceso y contexto:** La comprobación de una condición de acceso anterior a la incorporación, conforme a CU-008 A2 y RN-ALU-010/013, no exige fingir que ya existe el AlumnoActa de destino. Identificar sujeto, Acta propuesta, condición, momento exigible y evidencia suficiente dentro del recorrido responsable. La acreditación previa no crea por sí sola CumplimientoRequisito o Reconocimiento formal para una participación inexistente; esos hechos mantienen su contexto de destino conforme a DOM-003 §§6.2.1/6.2.2. No se dispensa reconocimiento expreso cuando otra fuente lo exige ni se satisfacen automáticamente condiciones posteriores.

---

### 9.3. `RF-TIT-003` — Mantener la evolución de las condiciones de un Titulo

**Requisito**

El sistema deberá permitir mantener las características oficiales y condiciones generales de un Titulo conforme a los cambios establecidos por la autoridad competente, conservando la fuente oficial que los justifica, su vigencia, ámbito y alcance.

La corrección de información inicial deberá ajustarse a esa fuente; no habilita al Gestor o a una Empresa a inventar atribuciones, suprimir obligaciones o crear una nueva titulación oficial por decisión propia. Una incorporación posterior oficialmente establecida no queda impedida por haberse preparado un catálogo inicial.

Los cambios de procedimiento o convocatoria se aplicarán a su contexto; no se universalizarán como nuevas características de todos los títulos. La oferta de Empresa, preparación comercial y condiciones organizativas permitidas conservarán sus responsabilidades separadas.

Los cambios deberán aplicarse conforme a su vigencia y ámbito y no deberán modificar automáticamente las condiciones históricas ya fijadas para Actas anteriores.

**Dominio relacionado**

* `Titulo`;
* condiciones de obtención;
* Normativa;
* normativa aplicable;
* vigencia;
* ámbito de aplicación;
* `Acta`;
* histórico funcional.

**Reglas relacionadas**

* `RN-TIT-004`;
* `RN-NOR-002`;
* `RN-NOR-004`;
* `RN-AUD-001`.

**Observaciones**

Este requisito representa la evolución de las condiciones generales del Titulo.

La conservación del contexto normativo y del histórico funcional deberá apoyarse además en los requisitos transversales correspondientes.

**Conservación relacionada:** RF-NOR-002, RF-CFG-002 y DC-003 §6.10 concretan las garantías de reconstrucción de condiciones efectivamente utilizadas. Una referencia al catálogo actual no sustituye por sí sola la fuente y el contexto históricos. No se elige aquí mecanismo de versionado o actualización automática del catálogo oficial.

---

## 10. Actas — ACT


**Índice del área**

- [10.1. `RF-ACT-001` — Asociar cada Acta a un Titulo](#101-rf-act-001--asociar-cada-acta-a-un-titulo)
- [10.2. `RF-ACT-002` — Determinar y conservar las condiciones concretas de un Acta](#102-rf-act-002--determinar-y-conservar-las-condiciones-concretas-de-un-acta)
- [10.3. `RF-ACT-003` — Identificar la Empresa responsable de un Acta](#103-rf-act-003--identificar-la-empresa-responsable-de-un-acta)
- [10.4. `RF-ACT-004` — Crear un Acta a partir de una Plantilla de Acta](#104-rf-act-004--crear-un-acta-a-partir-de-una-plantilla-de-acta)
- [10.5. `RF-ACT-005` — Adaptar las condiciones de un Acta dentro de los límites permitidos](#105-rf-act-005--adaptar-las-condiciones-de-un-acta-dentro-de-los-límites-permitidos)
- [10.6. `RF-ACT-006` — Cerrar un Acta conservando su contexto funcional](#106-rf-act-006--cerrar-un-acta-conservando-su-contexto-funcional)
- [10.7. `RF-ACT-007` — Proporcionar información para decidir y preparar la realización de un Acta](#107-rf-act-007--proporcionar-información-para-decidir-y-preparar-la-realización-de-un-acta)

### 10.1. `RF-ACT-001` — Asociar cada Acta a un Titulo

**Requisito**

El sistema deberá garantizar que toda Acta se encuentre asociada a exactamente un Titulo determinado.

Un mismo Titulo podrá originar múltiples Actas.

**Dominio relacionado**

* `Acta`;
* `Titulo`.

**Reglas relacionadas**

* `RN-ACT-001`;
* `RN-TIT-001`.

**Observaciones**

el Acta constituye una realización concreta del curso correspondiente al Titulo asociado.

La definición general de las condiciones de obtención continuará perteneciendo al Titulo.

---

### 10.2. `RF-ACT-002` — Determinar y conservar las condiciones concretas de un Acta

**Requisito**

El sistema deberá permitir definir y conservar las condiciones concretas aplicables al desarrollo de cada Acta y a la obtención del Titulo correspondiente.

Estas condiciones podrán derivarse, cuando corresponda, de:

* las condiciones generales del Titulo;
* la Normativa aplicable;
* el ámbito territorial o administrativo;
* la Empresa responsable;
* los Centros participantes;
* la Configuracion aplicable;
* decisiones organizativas permitidas;
* y demás circunstancias reconocidas por el dominio.

Deberá conservarse información suficiente para interpretar posteriormente bajo qué condiciones fue organizada el Acta.

Los cambios posteriores de:

* Titulo;
* Normativa;
* Configuracion;
* decisiones organizativas;
* u otras fuentes de condiciones

no deberán modificar automáticamente el significado histórico del Acta.

**Dominio relacionado**

* `Acta`;
* `Titulo`;
* condiciones de obtención;
* Normativa;
* normativa aplicable;
* `Empresa`;
* `Centro`;
* `Configuracion`;
* vigencia;
* histórico funcional.

**Reglas relacionadas**

* `RN-ACT-002`;
* `RN-ACT-003`;
* `RN-TIT-004`;
* `RN-NOR-002`;
* `RN-NOR-003`;
* `RN-NOR-004`;
* `RN-CFG-002`;
* `RN-ORG-004`;
* `RN-AUD-001`.

**Observaciones**

Este requisito establece el resultado funcional que debe conservarse.

No determina el mecanismo técnico utilizado para materializar valores, versiones o referencias históricas.

**Desarrollo relacionado:** DC-003 §§6.1/6.7/6.10 concreta condiciones utilizadas, aplicabilidad y conservación recuperable del contexto. Este requisito mantiene el resultado exigido y no elige versiones físicas o almacenamiento; condiciones de un ámbito inaplicable no se convierten en datos obligatorios universales.

---

### 10.3. `RF-ACT-003` — Identificar la Empresa responsable de un Acta

**Requisito**

El sistema deberá garantizar que toda Acta se desarrolle dentro del contexto de una organización responsable identificable y permita determinar qué Empresa asume dicha responsabilidad.

**Dominio relacionado**

* `Acta`;
* `Empresa`;
* organización responsable.

**Reglas relacionadas**

* `RN-ACT-004`;
* `RN-ORG-001`;
* `RN-ORG-002`.

**Observaciones**

Este requisito concreta para Acta la capacidad general definida en `RF-ORG-001`.

La Empresa responsable del Acta no deberá confundirse con:

* Empresa a la que pueda estar adscrito un Centro;
* propiedad de recursos;
* empleador de Instructores;
* o titularidad jurídica de lugares utilizados.

---

### 10.4. `RF-ACT-004` — Crear un Acta a partir de una Plantilla de Acta

**Requisito**

El sistema deberá permitir utilizar una Plantilla de Acta como base para crear nuevas Actas y reutilizar:

* condiciones;
* valores;
* previsiones;
* referencias habituales;
* y demás información reutilizable admitida.

Los valores procedentes de la Plantilla deberán considerarse una propuesta inicial.

No deberán:

* sustituir condiciones obligatorias;
* eludir requisitos mínimos;
* ni contradecir la Normativa o reglas aplicables.

La modificación posterior de la Plantilla no deberá modificar automáticamente las Actas ya creadas a partir de ella.

**Dominio relacionado**

* Plantilla de Acta;
* `Acta`;
* condiciones de Acta;
* Normativa;
* requisito mínimo;
* histórico funcional.

**Reglas relacionadas**

* `RN-ACT-006`;
* `RN-ACT-002`;
* `RN-NOR-006`;
* `RN-NOR-007`;
* `RN-AUD-001`.

**Observaciones**

La Plantilla facilita reutilización.

No constituye la fuente definitiva de las condiciones de un Acta concreta.

---

### 10.5. `RF-ACT-005` — Adaptar las condiciones de un Acta dentro de los límites permitidos

**Requisito**

El sistema deberá permitir concretar condiciones organizativas o establecer condiciones adicionales para un Acta cuando dicha adaptación esté permitida por la Normativa y las reglas aplicables.

Cuando intervenga Configuracion, sus valores únicamente podrán afectar a aspectos cuya variación esté permitida.

La adaptación no deberá:

* reducir requisitos mínimos obligatorios;
* eliminar obligaciones;
* convertir requisitos obligatorios en opcionales;
* ni eludir una obligación superior aplicable.

**Dominio relacionado**

* `Acta`;
* `Titulo`;
* condiciones de obtención;
* Normativa;
* `Configuracion`;
* requisito mínimo.

**Reglas relacionadas**

* `RN-ACT-007`;
* `RN-NOR-006`;
* `RN-NOR-007`;
* `RN-CFG-001`.

**Observaciones**

Este requisito constituye la aplicación específica a Acta del marco transversal definido en `RF-NOR-004`.

---

### 10.6. `RF-ACT-006` — Cerrar un Acta conservando su contexto funcional

**Requisito**

El sistema deberá permitir cerrar un Acta cuando finalice su recorrido funcional y conservar información suficiente para determinar:

* qué actividades fueron desarrolladas;
* y qué condiciones resultaron aplicadas.

El cierre general del Acta no deberá implicar automáticamente que todos sus `AlumnoActa` hayan obtenido el Titulo o completado su recorrido individual.

Cada `AlumnoActa` deberá mantener su propia situación académica final con independencia del cierre general del Acta.

**Dominio relacionado**

* `Acta`;
* `AlumnoActa`;
* actividades desarrolladas;
* condiciones de Acta;
* situación académica final;
* histórico funcional.

**Reglas relacionadas**

* `RN-ACT-008`;
* `RN-ACT-003`;
* `RN-ALU-012`;
* `RN-AUD-001`.

**Observaciones**

El cierre del Acta representa la finalización de su recorrido general.

No sustituye la determinación individual de la situación académica de cada `AlumnoActa`.

La Fecha funcional de cierre deberá representarse mediante el mecanismo general de `Fecha` cuando resulte necesaria.

**Desarrollo relacionado:** CU-021 y DC-003 §§6.4/6.6/6.10 delimitan el cierre, su fundamento y conservación. Cierre general, disponibilidad del registro y determinación individual permanecen distintos; no se añade pago universal o superación de todos los alumnos como precondición.

---

### 10.7. `RF-ACT-007` — Proporcionar información para decidir y preparar la realización de un Acta

**Requisito**

El sistema deberá permitir al Gestor crear el contexto inicial de una nueva Acta y reunir, consultar y conservar la información pertinente para valorar su posible realización antes de consolidarla como suficientemente preparada.

La información podrá comprender, cuando corresponda:

* condiciones del Titulo y Normativa aplicable;
* Empresa, Centro y Configuracion efectiva;
* condiciones de formación teórica;
* margen temporal y planificación relevante;
* convocatoria prevista de Examen o un horizonte razonablemente compatible cuando todavía no proceda concretarla;
* prácticas exigibles;
* disponibilidad o previsión razonable de Instructores, lugares y recursos;
* participación prevista y límites aplicables;
* condiciones y estimaciones económicas pertinentes;
* impedimentos obligatorios detectados;
* y demás circunstancias relevantes para la decisión.

El sistema deberá mantener diferenciados:

* información o previsión y hecho efectivo;
* circunstancia desfavorable e impedimento obligatorio;
* estimación económica y hecho económico materializado;
* Acta existente y Acta suficientemente preparada.

Cuando no exista un impedimento obligatorio y la información resulte suficiente, el sistema deberá permitir que el Gestor registre la decisión funcional de realizar o no el Acta.

Una valoración favorable no deberá producir automáticamente la decisión de realizarla. Una valoración desfavorable que no constituya impedimento obligatorio tampoco deberá producir automáticamente la decisión contraria.

Cuando el Gestor decida realizarla y se satisfagan las condiciones obligatorias, el sistema deberá permitir consolidar su preparación. Cuando decida no realizarla, no deberá habilitar como preparada el Acta y deberá conservar el contexto histórico pertinente cuando ya exista funcionalmente.

**Dominio relacionado**

* `Acta`;
* `Gestor`;
* `Titulo`;
* Normativa;
* `Empresa`;
* `Centro`;
* `Configuracion`;
* Examen;
* Practica;
* Instructor;
* recursos y logística;
* planificación;
* condiciones económicas;
* previsión;
* histórico funcional.

**Reglas relacionadas**

* `RN-ACT-002`;
* `RN-ACT-003`;
* `RN-ACT-007`;
* `RN-ACT-009`;
* `RN-ACT-010`;
* `RN-NOR-006`;
* `RN-NOR-007`;
* `RN-CFG-001`;
* `RN-CFG-002`;
* `RN-AUD-001`.

**Observaciones**

Este requisito no define una clase `ViabilidadActa`, `EstudioViabilidad`, `DecisionActa` o `Rentabilidad`. La valoración y la decisión se documentan funcionalmente sin presuponer una estructura conceptual independiente mientras el dominio no demuestre dicha necesidad.

La procedencia del interés, necesidad, propuesta o instrucción que motive estudiar una nueva Acta no deberá limitarse a una relación cerrada de estamentos o causas.

**Desarrollo relacionado:** CU-009 y DC-003 §§6.1/6.3/6.7/6.10. La aplicabilidad se determina antes de exigir datos de funciones/modalidades opcionales; se mantienen los impedimentos que sigan siendo exigibles por su fuente. La decisión del Gestor y la política de finalidad económica o formativa de la Empresa no se sustituyen por un beneficio positivo universal.

---

## 11. Alumnos y AlumnoActa — ALU


**Índice del área**

- [11.1. `RF-ALU-001` — Mantener las participaciones y el historial académico de un Alumno](#111-rf-alu-001--mantener-las-participaciones-y-el-historial-académico-de-un-alumno)
- [11.2. `RF-ALU-002` — Gestionar un traslado entre Actas conservando su trazabilidad](#112-rf-alu-002--gestionar-un-traslado-entre-actas-conservando-su-trazabilidad)
- [11.3. `RF-ALU-003` — Gestionar un cambio de titulación](#113-rf-alu-003--gestionar-un-cambio-de-titulación)
- [11.4. `RF-ALU-004` — Reconocer antecedentes válidos conservando su procedencia](#114-rf-alu-004--reconocer-antecedentes-válidos-conservando-su-procedencia)
- [11.5. `RF-ALU-005` — Acreditar titulaciones previas y diferenciar información declarada](#115-rf-alu-005--acreditar-titulaciones-previas-y-diferenciar-información-declarada)
- [11.6. `RF-ALU-006` — Determinar la situación académica final de un AlumnoActa](#116-rf-alu-006--determinar-la-situación-académica-final-de-un-alumnoacta)
- [11.7. RF-ALU-007 — Constituir o reutilizar Alumno al incorporar a un Acta](#117-rf-alu-007--constituir-o-reutilizar-alumno-al-incorporar-a-un-acta)

### 11.1. `RF-ALU-001` — Mantener las participaciones y el historial académico de un Alumno

**Requisito**

El sistema deberá permitir representar mediante un `AlumnoActa` propio cada participación de un Alumno en un Acta.

Las distintas participaciones de un mismo Alumno deberán conservarse de forma independiente.

Una participación posterior no deberá:

* sustituir;
* eliminar;
* ni modificar automáticamente

las participaciones anteriores.

El conjunto de `AlumnoActa` y de los hechos académicos relacionados deberá permitir reconstruir la evolución académica del Alumno.

**Dominio relacionado**

* `Alumno`;
* `Acta`;
* `AlumnoActa`;
* historial académico;
* histórico funcional.

**Reglas relacionadas**

* `RN-ALU-001`;
* `RN-ALU-002`;
* `RN-ALU-003`;
* `RN-AUD-001`;
* `RN-AUD-002`.

**Observaciones**

La información cuyo significado dependa de una participación concreta deberá conservarse dentro del contexto del `AlumnoActa` correspondiente.

**Desarrollo relacionado:** CU-008 y DC-003 §§6.2/6.8/6.10 concretan identidad de participación, equivalencia y reconstrucción histórica. No duplicar la misma participación; compartir el par Alumno–Acta no decide por sí solo el significado de cualquier antecedente ni autoriza reincorporación. La política de contextos múltiples y la UK física conservan sus condiciones previas.

---

### 11.2. `RF-ALU-002` — Gestionar un traslado entre Actas conservando su trazabilidad

**Requisito**

El sistema deberá permitir trasladar un Alumno desde un Acta de origen a un Acta de destino conservando:

* el `AlumnoActa` de origen;
* el `AlumnoActa` de destino;
* y la relación histórica mediante `AlumnoActaTraslado`.

Ambos `AlumnoActa` deberán corresponder al mismo Alumno.

Cuando resulte necesario, el traslado deberá poder conservar información relativa a:

* motivo;
* Fechas;
* Estado;
* reconocimientos;
* Documento;
* y demás circunstancias funcionales relevantes.

**Dominio relacionado**

* `Alumno`;
* `AlumnoActa`;
* `AlumnoActaTraslado`;
* `Acta`;
* `Fecha`;
* `Estado`;
* `Documento`;
* histórico funcional;
* trazabilidad.

**Reglas relacionadas**

* `RN-ALU-004`;
* `RN-ALU-005`;
* `RN-AUD-005`.

**Observaciones**

El traslado no deberá modificar retroactivamente la participación de origen.

---

### 11.3. `RF-ALU-003` — Gestionar un cambio de titulación

**Requisito**

El sistema deberá permitir que un Alumno pase a una titulación diferente cuando reúna las condiciones aplicables al nuevo Titulo.

El cambio deberá implicar la revisión de las condiciones de:

* acceso;
* prerrequisitos;
* obtención;
* y demás requisitos aplicables al nuevo contexto.

Los requisitos satisfechos para la titulación anterior no deberán considerarse automáticamente satisfechos para la nueva.

**Dominio relacionado**

* `Alumno`;
* `AlumnoActa`;
* `Titulo`;
* cambio de titulación;
* requisito;
* `Prerrequisito`;
* reconocimiento.

**Reglas relacionadas**

* `RN-ALU-006`;
* `RN-ALU-007`;
* `RN-NOR-003`;
* `RN-TIT-002`.

**Observaciones**

El cambio de titulación deberá mantenerse diferenciado del traslado entre Actas correspondientes al mismo Titulo.

---

### 11.4. `RF-ALU-004` — Reconocer antecedentes válidos conservando su procedencia

**Requisito**

El sistema deberá permitir utilizar un hecho, actividad, Documento u otro antecedente previamente satisfecho para cumplir una condición posterior únicamente cuando:

* continúe siendo válido;
* resulte aplicable al nuevo contexto;
* y haya sido reconocido expresamente cuando dicho reconocimiento sea necesario.

Cuando se utilice un reconocimiento deberá conservarse información suficiente para determinar qué antecedente justificó el cumplimiento.

**Dominio relacionado**

* `Alumno`;
* `AlumnoActa`;
* antecedente académico;
* reconocimiento;
* `Documento`;
* `Tipo`;
* trazabilidad.

**Reglas relacionadas**

* `RN-ALU-008`;
* `RN-ALU-009`;
* `RN-AUD-005`;
* `RN-AUD-007`.

**Observaciones**

La coincidencia de clasificación mediante `Tipo` no implica por sí sola equivalencia ni reconocimiento.

La expresión «cuando dicho reconocimiento sea necesario» distingue la comprobación o acreditación directa de una condición de acceso, conforme a `RF-ALU-005`, del uso de un antecedente para producir un efecto de cumplimiento en una condición posterior. Este último uso está sujeto a `RN-ALU-008` y, cuando se formalice para un contexto académico de destino, a la existencia del `AlumnoActa` correspondiente conforme a `DOM-003 §6.2.2`. Una acreditación por sí sola no genera reconocimiento ni cumplimiento de otro requisito.

---

### 11.5. `RF-ALU-005` — Acreditar titulaciones previas y diferenciar información declarada

**Requisito**

El sistema deberá permitir comprobar la posesión de una titulación previa cuando esta resulte necesaria para satisfacer un `Prerrequisito`.

La acreditación podrá utilizar:

* histórico válido conservado por el Sistema;
* Documento;
* u otra evidencia admitida.

Cuando la titulación proceda de fuera del Sistema deberá utilizarse la evidencia externa exigible.

El sistema deberá mantener diferenciada la información académica meramente declarada de aquella formalmente acreditada cuando la acreditación resulte necesaria.

**Dominio relacionado**

* `Alumno`;
* `AlumnoActa`;
* titulación previa;
* `Prerrequisito`;
* `Titulo`;
* `Documento`;
* evidencia interna;
* evidencia externa.

**Reglas relacionadas**

* `RN-ALU-010`;
* `RN-ALU-011`;
* `RN-NOR-008`;
* `RN-DOC-003`;
* `RN-DOC-004`.

**Observaciones**

Este requisito concreta la acreditación académica.

La lógica general documental deberá mantenerse en el área `DOC`.

---

### 11.6. `RF-ALU-006` — Determinar la situación académica final de un AlumnoActa

**Requisito**

El sistema deberá permitir determinar la situación académica final de un `AlumnoActa` considerando el conjunto de condiciones que le resulten aplicables.

La situación final no deberá deducirse únicamente de:

* un Resultado de Examen;
* un Resultado de Practica;
* una materia;
* un módulo;
* ni cualquier otra actividad aislada.

Deberán considerarse conjuntamente las condiciones de obtención que realmente resulten aplicables.

**Dominio relacionado**

* `AlumnoActa`;
* situación académica final;
* condiciones de obtención;
* Resultado;
* requisito.

**Reglas relacionadas**

* `RN-ALU-012`;
* `RN-EVA-008`;
* `RN-NOR-005`.

**Observaciones**

Este requisito constituye el punto de síntesis académica del `AlumnoActa`.

**Desarrollo relacionado:** CU-020 y DC-003 §§6.5/6.6/6.7/6.10 concretan conjunto considerado, aplicabilidad, hechos, síntesis y límites. Un resultado general suficiente según la modalidad/reglas no exige fabricar detalle de módulos/materias; una determinación parcial o no final no equivale a situación final ficticia. El requisito conserva su finalidad de síntesis y no crea un Estado editable que sustituya los hechos.

---

### 11.7. RF-ALU-007 — Constituir o reutilizar Alumno al incorporar a un Acta

**Requisito**

El Sistema deberá admitir la incorporación de una Persona a un Acta sin exigir que su condición de Alumno ya exista al iniciar. Deberá identificar Persona y condición existente, o preparar los datos académicos propios necesarios para constituir la condición inicial junto a la participación válida mediante AlumnoActa. No duplicar Persona, Alumno o la misma participación; información específica del Acta pertenece a AlumnoActa.

Antes de constituir el conjunto deberán comprobarse identidad, facultades específicas, datos suficientes, Acta y contexto, condiciones/Prerrequisitos exigibles, Fechas, duplicidad y naturaleza de incorporación ordinaria. La actuación actual que constituya condición inicial deberá estar amparada por Gestor autorizado; facultad de incorporación no equivale automáticamente a facultad de alta personal/académica. Mantener Usuario como Actor de la incorporación sin activar por ello autoservicio no definido.

Si falta Persona, facilitar el alta complementaria según RF-PER-001/002 bajo facultad propia, conservando origen y retomando sólo con identidad real. Constituir o reutilizar Alumno, completar datos propios y conservar coherencia e histórico conjuntos con AlumnoActa antes de determinar Incorporación realizada. Intento o parcialidad no acreditan ese resultado ni condición inicial completa; conservar hechos y límites sin reversión supuesta. Una incorporación no realizada no elimina una Persona válida ni un Alumno previo.

El comportamiento definido no establece una prohibición universal de alta académica anterior al Acta para otras Empresas. Su posible objetivo autónomo y autoservicio mediante Usuario específicamente autorizado conservan variantes futuras pendientes; no crear ahora política, aprobación, modalidad o valor configurado nuevos.

**Dominio relacionado**

Persona, Alumno, AlumnoActa, Acta, Usuario, Gestor, Fecha e histórico.

**Reglas relacionadas**

RN-ALU-013, RN-ALU-001/002/003, RN-PER-001/002, RN-SEG-004, RN-AUD-001/002/003/004, RN-CAL-001/002 cuando proceda.

**Observaciones**

CU-008 y PRC-003 concretan el recorrido; DA-007 representa su ampliación. Mantener sólo los Resultados Incorporación realizada/no realizada: hechos y límites califican la interpretación del no realizado, no un tercer Resultado académico. No se modifican por analogía traslados o cambios de titulación que reutilizan Alumno existente. Origen de decisión: Inventario §§26.241–26.244.

**Contrato de detalle relacionado:** DC-003 §§6.2/6.7/6.8/6.10 desarrolla aplicabilidad, equivalencia, revalidación y conservación del conjunto, sin ampliar por esta remisión las facultades de alta o autoservicio pendientes ni añadir un resultado funcional distinto.

---

## 12. Instructores — INS


**Índice del área**

- [12.1. `RF-INS-001` — Registrar la participación contextual de una Persona como Instructor](#121-rf-ins-001--registrar-la-participación-contextual-de-una-persona-como-instructor)
- [12.2. `RF-INS-002` — Validar la capacitación de un Instructor para una actividad](#122-rf-ins-002--validar-la-capacitación-de-un-instructor-para-una-actividad)

### 12.1. `RF-INS-001` — Registrar la participación contextual de una Persona como Instructor

**Requisito**

El sistema deberá permitir registrar la participación de una Persona como Instructor dentro del contexto o actividad concreta en la que desempeñe dicha función.

La condición de Instructor en un contexto no deberá extenderse automáticamente a:

* otras Actas;
* otras prácticas;
* otras actividades;
* ni otros contextos funcionales.

**Dominio relacionado**

* Persona;
* Instructor;
* `ActaInstructor`;
* `AlumnoActaInstructor`;
* `ActaPracticaInstructor`;
* `ActividadTeoricaInstructor`;
* actividad;
* participación contextual.

**Reglas relacionadas**

* `RN-INS-001`;
* `RN-SEG-004`.

**Observaciones**

Instructor representa una función del dominio.

No deberá utilizarse `Rol` de seguridad como sustituto de dicha función.

Conforme a DC-011, ActaInstructor no sustituye las participaciones específicas. La atención mediante AlumnoActaInstructor no exige participación general en ActaInstructor salvo condición particular aplicable; no se crea un vínculo obligatorio entre ambas. La participación docente en una ActividadTeorica se representa mediante ActividadTeoricaInstructor conforme a DC-007.

---

### 12.2. `RF-INS-002` — Validar la capacitación de un Instructor para una actividad

**Requisito**

El sistema deberá permitir comprobar, antes de asignar una Persona como Instructor a una actividad, que dispone de la capacitación exigible para dicho contexto.

La validación deberá considerar, cuando corresponda:

* titulación;
* habilitación;
* certificación;
* autorización;
* vigencia;
* Titulo;
* Practica;
* `Tipo`;
* actividad;
* ámbito;
* Normativa;
* y demás condiciones aplicables.

Una capacitación válida para un contexto no deberá considerarse automáticamente válida para otro.

**Dominio relacionado**

* Persona;
* Instructor;
* capacitación;
* titulación;
* habilitación;
* certificación;
* autorización;
* `Fecha`;
* `Titulo`;
* Practica;
* `Tipo`;
* Normativa.

**Reglas relacionadas**

* `RN-INS-002`;
* `RN-INS-003`;
* `RN-INS-004`;
* `RN-INS-005`;
* `RN-REC-002`.

**Observaciones**

La validación deberá producirse respecto de la actividad concreta para la que se pretenda asignar al Instructor.

---

## 13. Prácticas — PRA


**Índice del área**

- [13.1. `RF-PRA-001` — Definir las prácticas exigidas para un Titulo mediante TituloPractica](#131-rf-pra-001--definir-las-prácticas-exigidas-para-un-titulo-mediante-titulopractica)
- [13.2. `RF-PRA-002` — Representar una realización concreta de Practica mediante ActaPractica](#132-rf-pra-002--representar-una-realización-concreta-de-practica-mediante-actapractica)
- [13.3. `RF-PRA-003` — Registrar la participación y Resultado individual de una Practica](#133-rf-pra-003--registrar-la-participación-y-resultado-individual-de-una-practica)
- [13.4. `RF-PRA-004` — Determinar la satisfacción de una TituloPractica](#134-rf-pra-004--determinar-la-satisfacción-de-una-titulopractica)
- [13.5. `RF-PRA-005` — Validar las condiciones de realización de una Practica](#135-rf-pra-005--validar-las-condiciones-de-realización-de-una-practica)
- [13.6. `RF-PRA-006` — Reconocer una Practica anterior conservando su trazabilidad](#136-rf-pra-006--reconocer-una-practica-anterior-conservando-su-trazabilidad)
- [13.7. `RF-PRA-007` — Conservar y reevaluar antecedentes prácticos ante cambios de contexto](#137-rf-pra-007--conservar-y-reevaluar-antecedentes-prácticos-ante-cambios-de-contexto)
- [13.8. `RF-PRA-008` — Conservar la composición y distribución interna de actividades reglamentarias](#138-rf-pra-008--conservar-la-composición-y-distribución-interna-de-actividades-reglamentarias)
- [13.9. `RF-PRA-009` — Gestionar realizaciones combinadas conservando cada requisito](#139-rf-pra-009--gestionar-realizaciones-combinadas-conservando-cada-requisito)
- [13.10. `RF-PRA-010` — Gestionar actuaciones administrativas y preparatorias asociadas a prácticas reglamentarias](#1310-rf-pra-010--gestionar-actuaciones-administrativas-y-preparatorias-asociadas-a-prácticas-reglamentarias)

### 13.1. `RF-PRA-001` — Definir las prácticas exigidas para un Titulo mediante TituloPractica

**Requisito**

El sistema deberá permitir determinar las prácticas exigidas para la obtención de un Titulo mediante `TituloPractica`.

Cada `TituloPractica` deberá permitir identificar:

* la Practica exigida;
* y las condiciones aplicables.

La mera existencia de una Practica o de su clasificación mediante `Tipo` no deberá implicar que sea obligatoria para un Titulo.

**Dominio relacionado**

* `Titulo`;
* Practica;
* `TituloPractica`;
* `Tipo`;
* condiciones de obtención.

**Reglas relacionadas**

* `RN-PRA-001`;
* `RN-PRA-002`;
* `RN-TIT-002`.

**Observaciones**

`TituloPractica` representa la exigencia de una Practica dentro de las condiciones de obtención de un Titulo.

---

### 13.2. `RF-PRA-002` — Representar una realización concreta de Practica mediante ActaPractica

**Requisito**

El sistema deberá permitir representar mediante `ActaPractica` una realización concreta de Practica cuando dicha realización necesite identidad funcional propia.

La `ActaPractica` deberá permitir situar las participaciones individuales dentro de la realización concreta correspondiente.

**Dominio relacionado**

* Practica;
* `Acta`;
* `ActaPractica`;
* `AlumnoActaPractica`.

**Reglas relacionadas**

* `RN-PRA-003`.

**Observaciones**

`Practica` representa el concepto general.

`ActaPractica` representa una realización concreta cuando esta necesite ser diferenciada funcionalmente.

---

### 13.3. `RF-PRA-003` — Registrar la participación y Resultado individual de una Practica

**Requisito**

El sistema deberá permitir registrar mediante `AlumnoActaPractica` la participación individual de un `AlumnoActa` en una `ActaPractica`.

La participación deberá poder conservar el Resultado correspondiente cuando la actividad sea evaluable o dicho Resultado resulte necesario para interpretar la situación académica.

**Dominio relacionado**

* `AlumnoActa`;
* `ActaPractica`;
* `AlumnoActaPractica`;
* Resultado;
* Practica.

**Reglas relacionadas**

* `RN-PRA-003`;
* `RN-EVA-003`;
* `RN-EVA-004`.

**Observaciones**

La participación individual y la realización general de la Practica deberán mantenerse diferenciadas.

---

### 13.4. `RF-PRA-004` — Determinar la satisfacción de una TituloPractica

**Requisito**

El sistema deberá permitir determinar si una `TituloPractica` exigida para un Titulo se encuentra satisfecha para un `AlumnoActa`.

La satisfacción podrá acreditarse mediante:

* un `AlumnoActaPractica` válido;
* o un antecedente reconocido que permita acreditar la satisfacción de la Practica exigida.

**Dominio relacionado**

* `TituloPractica`;
* `AlumnoActa`;
* `AlumnoActaPractica`;
* antecedente;
* reconocimiento;
* cumplimiento de requisito.

**Reglas relacionadas**

* `RN-PRA-003`;
* `RN-PRA-004`;
* `RN-PRA-006`;
* `RN-NOR-005`.

**Observaciones**

La existencia de una participación práctica no deberá interpretarse automáticamente como satisfacción de cualquier `TituloPractica`.

---

### 13.5. `RF-PRA-005` — Validar las condiciones de realización de una Practica

**Requisito**

El sistema deberá permitir determinar, comprobar y reevaluar las condiciones aplicables a la preparación, participación, realización, validación y efectos posteriores de una Practica.

La validación podrá afectar, cuando corresponda, a:

* `AlumnoActa` y sus circunstancias individuales en el momento funcional correspondiente;
* Instructor y capacitación;
* `LugarPractica`, distinguiendo cuando corresponda lugar compatible, previsto, asignado o reservado, comunicado y efectivamente utilizado; en una ActaPractica ordinaria podrá existir `0..1` LugarPractica específico y, cuando no exista, se tomará como referencia de ubicación el Centro aplicable al Acta sin descomponerlo en aulas, salas u otros espacios internos;
* Buque;
* duración;
* régimen de impartición, sesiones o tramos;
* descansos, guardias u otras condiciones temporales específicas;
* límites de grupo o capacidad efectiva;
* recursos, equipos o simuladores exigibles;
* planificación;
* Normativa;
* documentación;
* autorizaciones;
* seguros y coberturas;
* obligaciones económicas y Pago cuando resulten necesarios;
* comunicaciones administrativas;
* Vehiculo;
* Remolque;
* Desplazamiento;
* Empresa, Centro u organización responsable;
* y demás condiciones exigibles.

Para cada condición el sistema deberá poder determinar, cuando resulte necesario:

* el sujeto funcional al que afecta;
* quién debe satisfacerla o garantizarla;
* quién realiza materialmente la actuación necesaria cuando sea diferente;
* el momento en que resulta exigible;
* el mecanismo mediante el que se comprueba;
* y el efecto de que permanezca pendiente o resulte incumplida.

Una condición pendiente no deberá impedir automáticamente la realización. El sistema deberá distinguir si dicha condición:

* impide iniciar o continuar la actividad;
* permite realizarla pero impide validarla o certificarla;
* permite realizarla y validarla pero impide un efecto posterior;
* o puede satisfacerse posteriormente sin invalidar la realización efectuada.

Las condiciones individuales de un AlumnoActa deberán poder variar durante toda la vida del Acta y reevaluarse cuando afecten a una actividad concreta. La comprobación realizada en el momento de incorporación del Alumno no deberá considerarse suficiente para todos los momentos posteriores.

Cuando un Alumno no participe en una ActaPractica inicialmente prevista deberá poder conservarse, cuando resulte necesario, la previsión, ausencia, incidencia o causa correspondiente sin registrar ficticiamente una participación efectiva. El Alumno deberá poder realizar posteriormente la Practica en otra ActaPractica, fecha, grupo, lugar o condiciones cuando continúe siendo aplicable y resulte permitido.

**Dominio relacionado**

* Practica;
* `ActaPractica`;
* `AlumnoActa`;
* `AlumnoActaPractica`;
* Requisito;
* `Prerrequisito`;
* condición de realización;
* momento de exigibilidad;
* Instructor;
* capacitación;
* `LugarPractica`;
* Buque;
* Vehiculo;
* Remolque;
* Desplazamiento;
* recursos;
* Documento;
* autorización;
* seguro;
* `ObligacionEconomica`;
* Pago;
* Empresa;
* Centro;
* Normativa;
* planificación;
* incidencia;
* histórico funcional.

**Reglas relacionadas**

* `RN-PRA-005`;
* `RN-PRA-009`;
* `RN-PRA-010`;
* `RN-PRA-014`;
* `RN-PRA-015`;
* `RN-PRA-016`;
* `RN-PRA-017`;
* `RN-PRA-018`;
* `RN-INS-002`;
* `RN-INS-003`;
* `RN-INS-004`;
* `RN-INS-005`;
* `RN-CEN-005`;
* `RN-REC-002`;
* `RN-REC-003`.

**Observaciones**

Cada condición deberá validarse mediante el mecanismo funcional correspondiente a su ámbito. La existencia de un Requisito pendiente del Alumno no deberá interpretarse como impedimento automático para participar en la Practica.

El sistema deberá preservar el hecho histórico de una realización o actuación efectivamente producida aunque posteriormente resulte anulada, invalidada, rectificada, quede inactiva o deje de producir determinados efectos. La actividad, validez funcional, Estado y efectos posteriores deberán mantenerse diferenciados cuando representen hechos distintos.

---

### 13.6. `RF-PRA-006` — Reconocer una Practica anterior conservando su trazabilidad

**Requisito**

El sistema deberá permitir reconocer una Practica realizada anteriormente cuando:

* el antecedente continúe siendo válido;
* resulte aplicable a la `TituloPractica` que se pretende satisfacer;
* y el reconocimiento sea expreso cuando resulte necesario.

El reconocimiento no deberá inferirse únicamente por:

* coincidencia de denominación;
* coincidencia de Practica;
* o coincidencia de `Tipo`.

Deberá conservarse la relación con:

* `AlumnoActaPractica`;
* Documento;
* u otro antecedente justificativo

que haya originado el reconocimiento.

**Dominio relacionado**

* Practica;
* `TituloPractica`;
* `AlumnoActaPractica`;
* reconocimiento;
* antecedente;
* `Documento`;
* `Tipo`;
* trazabilidad.

**Reglas relacionadas**

* `RN-PRA-006`;
* `RN-PRA-007`;
* `RN-ALU-008`;
* `RN-ALU-009`;
* `RN-AUD-007`.

**Observaciones**

El reconocimiento constituye una decisión funcional y no una equivalencia automática entre clasificaciones.

---

### 13.7. `RF-PRA-007` — Conservar y reevaluar antecedentes prácticos ante cambios de contexto

**Requisito**

El sistema deberá conservar las realizaciones prácticas y demás antecedentes académicos anteriores cuando un Alumno:

* sea trasladado entre Actas;
* o cambie de titulación.

Cuando dichos antecedentes pretendan utilizarse en el nuevo contexto deberá comprobarse nuevamente su validez y aplicabilidad conforme a las reglas de reconocimiento.

**Dominio relacionado**

* `Alumno`;
* `AlumnoActa`;
* `AlumnoActaPractica`;
* antecedente práctico;
* traslado;
* cambio de titulación;
* reconocimiento;
* histórico funcional.

**Reglas relacionadas**

* `RN-PRA-008`;
* `RN-PRA-006`;
* `RN-ALU-004`;
* `RN-ALU-006`;
* `RN-AUD-001`.

**Observaciones**

La conservación histórica de una Practica no implica su reconocimiento automático en el nuevo contexto.

---

### 13.8. `RF-PRA-008` — Conservar la composición y distribución interna de actividades reglamentarias

**Requisito**

Cuando una Practica o curso reglamentario disponga de una composición interna relevante, el sistema deberá permitir conservar con la granularidad necesaria:

* los bloques, ámbitos, contenidos u objetivos que deban distinguirse;
* los ejercicios o actuaciones cuya realización deba demostrarse;
* las sesiones o tramos de impartición mediante `TramoActaPractica` cuando necesiten identidad o histórico propios;
* la distribución entre teoría, práctica, simulación u otras modalidades cuando corresponda;
* el régimen de impartición, descansos, guardias o límites temporales exigibles;
* y la relación de dicha composición con la realización concreta y con el cumplimiento individual cuando resulte necesario.

La estructura interna no deberá obligar a representar cada contenido como una Practica independiente ni a crear una clase específica para cada actividad reglamentaria.

**Dominio relacionado**

* Practica;
* `TituloPractica`;
* `ActaPractica`;
* `TramoActaPractica`;
* `AlumnoActaPractica`;
* `LugarPractica`;
* contenido formativo;
* duración;
* modalidad;
* Normativa.

**Reglas relacionadas**

* `RN-PRA-005`;
* `RN-PRA-009`;
* `RN-PRA-010`;
* `RN-FOR-002`;
* `RN-FOR-005`.

**Observaciones**

La granularidad deberá responder a una necesidad normativa u operativa real. Este requisito no establece una jerarquía universal de bloques, contenidos y ejercicios para todas las prácticas.

Cuando una parte interna necesite identidad o histórico propios para conservar Fecha, duración, modalidad, LugarPractica, Instructor, recursos, participantes, Estado, incidencias o evidencia diferenciada, el sistema deberá poder representarla mediante `TramoActaPractica`. Cada tramo pertenecerá exactamente a una `ActaPractica` y podrá disponer de `0..1` LugarPractica específico. Si no dispone de lugar específico, se aplicará el LugarPractica específico de la ActaPractica cuando exista y, en su defecto, la referencia de ubicación proporcionada por el Centro aplicable al Acta.

La utilización de `TramoActaPractica` será opcional y no deberá imponerse a realizaciones cuya granularidad pueda conservarse correctamente en `ActaPractica`.

---

### 13.9. `RF-PRA-009` — Gestionar realizaciones combinadas conservando cada requisito

**Requisito**

Cuando dos o más prácticas o actividades reglamentarias puedan realizarse conjuntamente, el sistema deberá permitir organizar y conservar la realización combinada sin perder la identidad de los requisitos que intervienen ni el cumplimiento individual que corresponda a cada `AlumnoActa`.

Deberá poder determinarse:

* qué actividades o requisitos se combinaron;
* qué condiciones se aplicaron a cada uno;
* qué realización efectiva tuvo lugar;
* qué Alumno participó y superó cada requisito;
* y qué certificación o antecedente resultó de la realización.

La combinación no deberá provocar duplicación ficticia de una realización ni fusión irreversible de requisitos distintos.

**Dominio relacionado**

* Practica;
* `TituloPractica`;
* `ActaPractica`;
* `AlumnoActaPractica`;
* Resultado;
* reconocimiento;
* Normativa.

**Reglas relacionadas**

* `RN-PRA-003`;
* `RN-PRA-004`;
* `RN-PRA-011`;
* `RN-PRA-006`.

**Observaciones**

Este requisito expresa la necesidad funcional de conservar identidad y trazabilidad. La representación vigente está definida en DC-017 — Realización combinada de prácticas: una RealizacionPracticaCombinada agrupa al menos dos ActaPractica y cada ActaPractica pertenece como máximo a una combinación. Las condiciones y hechos propios se conservan conforme a ese diseño; no se crea una realización ficticia o se fusionan requisitos para cumplir la cardinalidad.

---

### 13.10. `RF-PRA-010` — Gestionar actuaciones administrativas y preparatorias asociadas a prácticas reglamentarias

**Requisito**

Cuando una Practica o curso reglamentario requiera actuaciones preparatorias o administrativas antes, durante o después de su realización, el sistema deberá permitir conservar dichas actuaciones, su responsable, su Resultado y su relación con la actividad y con la condición que pretenden satisfacer.

Podrán comprender, entre otras:

* redacción o cumplimentación de documentación;
* preparación de formularios o documentación oficial;
* presentación de solicitudes, declaraciones o comunicaciones;
* obtención o gestión de autorizaciones;
* contratación, renovación o comprobación de seguros y coberturas;
* generación o satisfacción de obligaciones económicas;
* realización de Pagos;
* comunicaciones previas o posteriores, conservando el lugar comunicado y permitiendo contrastarlo con el LugarPractica efectivamente utilizado;
* certificación;
* visado;
* validación administrativa;
* y otras actuaciones exigidas para disponer válidamente de las condiciones aplicables.

Deberán mantenerse diferenciados, cuando proceda:

* la actividad planificada;
* la actuación preparatoria;
* la condición que se pretende satisfacer;
* el Documento, Pago, autorización, póliza, comunicación u otro resultado obtenido;
* la realización efectiva;
* la evaluación o superación individual;
* la comunicación posterior;
* el certificado emitido;
* y el visado o validación administrativa posterior.

La existencia de una actuación preparatoria no deberá demostrar por sí sola que la condición perseguida se encuentre satisfecha. En particular, presentar una solicitud no equivaldrá a disponer de autorización, realizar un Pago no equivaldrá necesariamente a disponer de cobertura válida y una comunicación administrativa no equivaldrá a la realización material de la Practica.

**Dominio relacionado**

* Practica;
* `ActaPractica`;
* `AlumnoActaPractica`;
* actuación preparatoria;
* condición de realización;
* responsabilidad;
* `Documento`;
* Documento oficial;
* Notificacion;
* autorización;
* seguro;
* `ObligacionEconomica`;
* Pago;
* Fecha;
* Administración competente;
* certificado;
* visado;
* histórico funcional.

**Reglas relacionadas**

* `RN-PRA-012`;
* `RN-PRA-013`;
* `RN-PRA-015`;
* `RN-PRA-016`;
* `RN-DOC-007`;
* `RN-DOC-008`;
* `RN-ECO-001`;
* `RN-AUD-001`;
* `RN-AUD-006`.

**Observaciones**

Los mecanismos transversales de Documento, comunicación, Fecha, economía, evidencia e histórico deberán reutilizarse. Este requisito no introduce por sí mismo una clase universal `ActuacionPreparatoria` ni clases específicas de comunicación, seguro o certificación de prácticas.

---

## 14. Evaluación y exámenes — EVA


**Índice del área**

- [14.1. `RF-EVA-001` — Determinar si un Titulo exige Examen](#141-rf-eva-001--determinar-si-un-titulo-exige-examen)
- [14.2. `RF-EVA-002` — Definir la estructura aplicable a un Examen](#142-rf-eva-002--definir-la-estructura-aplicable-a-un-examen)
- [14.3. `RF-EVA-003` — Conservar los Resultados académicos en su contexto](#143-rf-eva-003--conservar-los-resultados-académicos-en-su-contexto)
- [14.4. `RF-EVA-004` — Registrar la participación en una convocatoria mediante AlumnoActaConvocatoria](#144-rf-eva-004--registrar-la-participación-en-una-convocatoria-mediante-alumnoactaconvocatoria)
- [14.5. `RF-EVA-005` — Gestionar las condiciones de una convocatoria de Examen](#145-rf-eva-005--gestionar-las-condiciones-de-una-convocatoria-de-examen)
- [14.6. `RF-EVA-006` — Mantener una convocatoria prevista sin alterar las participaciones efectivas](#146-rf-eva-006--mantener-una-convocatoria-prevista-sin-alterar-las-participaciones-efectivas)
- [14.7. `RF-EVA-007` — Conservar la procedencia de los Resultados de Examen](#147-rf-eva-007--conservar-la-procedencia-de-los-resultados-de-examen)
- [14.8. `RF-EVA-008` — Conservar Resultados sucesivos y sus revisiones sin pérdida histórica](#148-rf-eva-008--conservar-resultados-sucesivos-y-sus-revisiones-sin-pérdida-histórica)
- [14.9. `RF-EVA-009` — Aplicar la conservación y el reconocimiento de aprobados parciales](#149-rf-eva-009--aplicar-la-conservación-y-el-reconocimiento-de-aprobados-parciales)

### 14.1. `RF-EVA-001` — Determinar si un Titulo exige Examen

**Requisito**

El sistema deberá permitir determinar si la obtención de un Titulo exige Examen conforme a sus condiciones aplicables.

No deberá presumirse que todos los Títulos requieren Examen.

**Dominio relacionado**

* `Titulo`;
* Examen;
* condiciones de obtención.

**Reglas relacionadas**

* `RN-EVA-001`;
* `RN-TIT-002`.

**Observaciones**

La exigencia de Examen pertenece a las condiciones del Titulo.

---

### 14.2. `RF-EVA-002` — Definir la estructura aplicable a un Examen

**Requisito**

El sistema deberá permitir definir la estructura de un Examen conforme a las condiciones aplicables al Titulo y a la Normativa.

Cuando el Examen disponga de estructura detallada podrán utilizarse:

* `TituloExamenModulo`;
* `TituloExamenMateria`;
* o ambos conceptos cuando exista estructura modular.

Un `TituloExamenMateria` podrá pertenecer a un módulo o existir directamente dentro de la estructura del Examen cuando no exista estructura modular.

No deberá imponerse una estructura modular a un Examen que funcionalmente no la requiera.

El nivel de seguimiento utilizado se resuelve conforme a la Configuracion aplicable y a las condiciones del hecho evaluativo: Resultado general, módulos o materias según corresponda (DOM-003 §§8.19–8.22). Utilizar sólo el nivel general no elimina la estructura ni las exigencias oficiales aplicables; tampoco obliga a fabricar Resultados detallados o permite interpretar su ausencia como no superación. Cuando resulte necesario comprobar aprobados parciales o condiciones específicas deberá existir el detalle suficiente, con coherencia entre los niveles conservados.

**Dominio relacionado**

* Examen;
* `Titulo`;
* `TituloExamenModulo`;
* `TituloExamenMateria`;
* Normativa.

**Reglas relacionadas**

* `RN-EVA-002`.

---

### 14.3. `RF-EVA-003` — Conservar los Resultados académicos en su contexto

**Requisito**

El sistema deberá permitir conservar los Resultados académicos producidos por actividades evaluables dentro del contexto funcional al que correspondan.

Cuando un Resultado corresponda a una participación concreta deberá quedar asociado al `AlumnoActa` correspondiente.

El Resultado deberá conservarse cuando resulte necesario para interpretar:

* el cumplimiento de condiciones académicas;
* la evolución académica;
* o la situación académica posterior.

Un Estado no deberá utilizarse como sustituto de Resultado cuando ambos representen información funcional diferente.

**Dominio relacionado**

* Resultado;
* `AlumnoActa`;
* Examen;
* `TituloExamenModulo`;
* `TituloExamenMateria`;
* `AlumnoActaPractica`;
* Estado.

**Reglas relacionadas**

* `RN-EVA-003`;
* `RN-EVA-004`;
* `RN-EVA-005`.

**Observaciones**

Resultado y Estado deberán conservar responsabilidades diferenciadas.

---

### 14.4. `RF-EVA-004` — Registrar la participación en una convocatoria mediante AlumnoActaConvocatoria

**Requisito**

El sistema deberá permitir registrar mediante `AlumnoActaConvocatoria` la participación de un `AlumnoActa` en una `TituloConvocatoriaExamen`.

La convocatoria utilizada por el Alumno podrá ser diferente de la convocatoria inicialmente prevista para el Acta.

La participación administrativa en una convocatoria deberá mantenerse diferenciada del Resultado académico obtenido.

**Dominio relacionado**

* `AlumnoActa`;
* `AlumnoActaConvocatoria`;
* `TituloConvocatoriaExamen`;
* Resultado;
* Examen.

**Reglas relacionadas**

* `RN-EVA-006`;
* `RN-EVA-009`.

**Observaciones**

La relación con una convocatoria representa participación en dicho contexto oficial.

No equivale por sí sola a Resultado ni a superación.

---

### 14.5. `RF-EVA-005` — Gestionar las condiciones de una convocatoria de Examen

**Requisito**

El sistema deberá permitir conservar y aplicar las condiciones correspondientes a una `TituloConvocatoriaExamen`.

Las condiciones podrán incluir, cuando corresponda:

* Fechas;
* Plazos;
* Documento oficial;
* ámbito territorial;
* condiciones temporales;
* condiciones administrativas;
* Normativa;
* condiciones de lugar;
* `LugarExamen`.

Cuando una convocatoria permita varios lugares, deberá poder conservarse en `AlumnoActaConvocatoria` el `LugarExamen`:

* asignado;
* o efectivamente utilizado

por el Alumno cuando resulte necesario diferenciarlo de otros lugares disponibles o previstos.

**Dominio relacionado**

* `TituloConvocatoriaExamen`;
* `AlumnoActaConvocatoria`;
* `Fecha`;
* Plazo;
* `Documento`;
* Normativa;
* `LugarExamen`.

**Reglas relacionadas**

* `RN-EVA-007`;
* `RN-EVA-010`;
* `RN-NOR-001`;
* `RN-CEN-005`;
* `RN-DOC-005`.

**Observaciones**

El lugar previsto en un Acta no deberá sustituir el lugar oficial o efectivo aplicable al Alumno.

---

### 14.6. `RF-EVA-006` — Mantener una convocatoria prevista sin alterar las participaciones efectivas

**Requisito**

El sistema deberá permitir que un Acta conserve como máximo una `TituloConvocatoriaExamen` prevista con finalidad de planificación.

La convocatoria prevista:

* podrá no existir;
* no deberá obligar a todos los `AlumnoActa` a participar en ella;
* y no deberá sustituir las convocatorias efectivamente utilizadas por los Alumnos.

Cuando un `AlumnoActa` participe en una convocatoria diferente, la participación real deberá conservarse mediante `AlumnoActaConvocatoria`.

Los cambios posteriores de la convocatoria prevista no deberán modificar las participaciones históricamente registradas.

**Dominio relacionado**

* `Acta`;
* `TituloConvocatoriaExamen`;
* `AlumnoActa`;
* `AlumnoActaConvocatoria`;
* planificación;
* histórico funcional.

**Reglas relacionadas**

* `RN-EVA-006`;
* `RN-EVA-009`;
* `RN-EVA-010`;
* `RN-AUD-001`.

**Observaciones**

Convocatoria prevista y convocatoria efectiva son conceptos diferentes.

---

### 14.7. `RF-EVA-007` — Conservar la procedencia de los Resultados de Examen

**Requisito**

El sistema deberá permitir determinar la participación concreta en convocatoria que origina cada Resultado general, de módulo o de materia cuando el Resultado proceda de un Examen oficial.

La trazabilidad deberá permitir distinguir los Resultados obtenidos por un mismo `AlumnoActa` en participaciones sucesivas sin exigir por ello una entidad `IntentoExamen` independiente cuando `AlumnoActaConvocatoria` proporcione identidad suficiente.

**Dominio relacionado**

* `AlumnoActa`;
* `AlumnoActaConvocatoria`;
* `TituloConvocatoriaExamen`;
* Resultado;
* `AlumnoExamenModulo`;
* `AlumnoExamenMateria`;
* Examen.

**Reglas relacionadas**

* `RN-EVA-003`;
* `RN-EVA-006`;
* `RN-EVA-011`;
* `RN-EVA-012`;
* `RN-AUD-001`.

**Observaciones**

La procedencia oficial se representa mediante AlumnoActaConvocatoria en DC-012 y los Resultados parciales mediante AlumnoExamenModulo y AlumnoExamenMateria en DC-014, vinculados a la participación de origen correspondiente. No se introduce IntentoExamen por este requisito. El Resultado general dispone de representación concreta mediante AlumnoExamenGeneral, perfil construido y Consolidado en DC-012 §§13–14. Persistencia, validadores y recuperación histórica mantienen su fase responsable antes de uso real. Las restricciones técnicas de identidad, equivalencia e integridad deberán concretarse y verificarse antes de operaciones reales.

---

### 14.8. `RF-EVA-008` — Conservar Resultados sucesivos y sus revisiones sin pérdida histórica

**Requisito**

El sistema deberá conservar los Resultados académicos sucesivos sin sobrescribir los antecedentes cuando correspondan a participaciones o hechos evaluativos diferentes.

Cuando una revisión, alegación, anulación de pregunta, corrección administrativa u otra rectificación modifique un Resultado o dato evaluativo, deberá conservarse información suficiente para reconstruir la evolución entre el dato previo y el válido posterior.

Cuando resulte funcionalmente relevante deberá poder conocerse la Fecha, procedencia o responsable, motivo o Documento justificativo y efecto de la revisión o rectificación.

**Dominio relacionado**

* Resultado;
* `AlumnoActaConvocatoria`;
* revisión;
* rectificación;
* `Fecha`;
* `Documento`;
* evidencia;
* histórico funcional.

**Reglas relacionadas**

* `RN-EVA-012`;
* `RN-EVA-013`;
* `RN-AUD-001`;
* `RN-AUD-005`;
* `RN-AUD-008`.

**Observaciones**

Revisión o rectificación y nuevo intento son responsabilidades distintas. La representación vigente se define mediante RevisionResultadoExamen en DC-015: actuación perteneciente a una participación, con objetivo general o parcial determinado, datos previos y posteriores recuperables y distinción entre propuesta, decisión y aplicación de efectos. No se añade otra entidad de revisión. CU-018 y DA-017, 1.0 Consolidados, cubren el registro de revisión acreditada, confirmación o rectificación y conservación de su efecto. No cubren tramitar alegaciones pendientes o generar decisiones académicas. La estrategia física de conservación/versionado, concurrencia y aplicación verificable mantiene sus pendientes antes de operaciones reales; el perfil UML y los recorridos documentados no acreditan implementación. Delimitación de cobertura en DC-015 §3.1.

---

### 14.9. `RF-EVA-009` — Aplicar la conservación y el reconocimiento de aprobados parciales

**Requisito**

El sistema deberá permitir determinar si un Resultado parcial anterior continúa siendo válido y puede producir efectos en una convocatoria o contexto posterior conforme a la Normativa aplicable.

La determinación deberá poder considerar, cuando corresponda:

* Resultado y participación de origen;
* estructura de Examen aplicable;
* Administración o ámbito competente;
* convocatoria de origen;
* periodo o número de convocatorias de conservación;
* convocatoria posterior;
* y demás condiciones normativas o temporales exigibles.

Cuando el antecedente válido se utilice posteriormente, el sistema deberá conservar su procedencia y el reconocimiento, equivalencia o aplicación correspondiente sin generar un nuevo Resultado ficticio.

**Dominio relacionado**

* Resultado;
* `TituloExamenModulo`;
* `TituloExamenMateria`;
* `AlumnoActaConvocatoria`;
* `TituloConvocatoriaExamen`;
* Normativa;
* reconocimiento;
* antecedente académico.

**Reglas relacionadas**

* `RN-EVA-014`;
* `RN-EVA-015`;
* `RN-NOR-001`;
* `RN-NOR-002`;
* `RN-AUD-006`;
* `RN-AUD-007`.

**Observaciones**

Conservación, reconocimiento y nueva evaluación no son equivalentes. La regla concreta puede expresarse mediante número de convocatorias y ámbito administrativo, por lo que no deberá reducirse a un único indicador de conservación.

---

## 15. Normativa y requisitos — NOR


**Índice del área**

- [15.1. `RF-NOR-001` — Determinar la Normativa aplicable](#151-rf-nor-001--determinar-la-normativa-aplicable)
- [15.2. `RF-NOR-002` — Conservar el contexto normativo histórico](#152-rf-nor-002--conservar-el-contexto-normativo-histórico)
- [15.3. `RF-NOR-003` — Determinar el cumplimiento individual y temporal de requisitos](#153-rf-nor-003--determinar-el-cumplimiento-individual-y-temporal-de-requisitos)
- [15.4. `RF-NOR-004` — Respetar los límites normativos de adaptación](#154-rf-nor-004--respetar-los-límites-normativos-de-adaptación)

### 15.1. `RF-NOR-001` — Determinar la Normativa aplicable

**Requisito**

El sistema deberá permitir determinar la Normativa aplicable a aquellos hechos, procesos o condiciones del dominio cuya interpretación dependa de disposiciones normativas.

La determinación deberá considerar, cuando corresponda:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional.

Una disposición normativa solo deberá considerarse aplicable cuando se encuentre vigente y corresponda al ámbito del hecho o condición que se pretende interpretar.

**Dominio relacionado**

* Normativa;
* normativa aplicable;
* vigencia;
* ámbito de aplicación;
* `Fecha`.

**Reglas relacionadas**

* `RN-NOR-001`;
* `RN-NOR-002`.

**Observaciones**

La existencia de una disposición normativa registrada no implica automáticamente que resulte aplicable a cualquier contexto.

**Interpretación temporal:** vigencia y ámbito se valoran respecto del hecho, condición y momento funcional que se pretende interpretar, no siempre respecto de la fecha de consulta. Una disposición actualmente registrada o vigente no se aplica automáticamente al pasado; una fuente anterior tampoco se usa para un nuevo contexto sólo porque justificó un hecho histórico. Si la determinación esencial es insuficiente o contradictoria, no escoger la primera referencia ni inventar aplicabilidad.

---

### 15.2. `RF-NOR-002` — Conservar el contexto normativo histórico

**Requisito**

El sistema deberá permitir conservar información suficiente para determinar qué Normativa justificaba una condición, decisión o situación funcional cuando dicha referencia resulte necesaria para interpretar el histórico.

Los cambios posteriores de Normativa no deberán modificar automáticamente:

* hechos anteriores;
* condiciones históricas;
* decisiones ya producidas;
* ni el significado funcional de situaciones ya consolidadas.

**Dominio relacionado**

* Normativa;
* normativa aplicable;
* histórico funcional;
* trazabilidad;
* vigencia;
* ámbito.

**Reglas relacionadas**

* `RN-NOR-003`;
* `RN-NOR-004`;
* `RN-AUD-001`.

**Observaciones**

No deberá utilizarse únicamente la Normativa vigente en el momento de consulta para reinterpretar hechos históricos.

**Conservación relacionada:** RN-NOR-003/004, RF-AUD-001 y DC-003 §6.10. Deben poder reconstruirse la condición utilizada y el fundamento normativo pertinente, con ámbito y momento interpretables; la URL actual o el id de una fuente mutable no bastan por sí solos. No se impone copia íntegra de toda disposición ni se modifican documentos externos para producir ese histórico.

---

### 15.3. `RF-NOR-003` — Determinar el cumplimiento individual y temporal de requisitos

**Requisito**

El sistema deberá permitir determinar el cumplimiento de un requisito del dominio en el contexto del `AlumnoActa` al que resulte aplicable cuando dicho requisito deba ser satisfecho individualmente por un Alumno.

Cuando un `Prerrequisito` deba encontrarse satisfecho antes de un momento determinado del proceso, la comprobación deberá considerar el momento de cumplimiento exigido por la Normativa o las reglas aplicables.

**Dominio relacionado**

* requisito;
* cumplimiento de requisito;
* `Prerrequisito`;
* titulación previa;
* `Alumno`;
* `AlumnoActa`;
* Resultado;
* Normativa;
* `Fecha`.

**Reglas relacionadas**

* `RN-NOR-005`;
* `RN-NOR-008`;
* `RN-TIT-003`;
* `RN-ALU-010`;
* `RN-AUD-006`.

**Observaciones**

La definición general de una condición y su cumplimiento individual deberán permanecer diferenciados.

El hecho de que una condición forme parte del Titulo no implica por sí mismo que un Alumno concreto la haya satisfecho.

**Precisión de acceso y temporalidad:** La comprobación de una condición de acceso anterior a la incorporación, conforme a CU-008 A2 y RN-ALU-010/013, no exige fingir que ya existe el AlumnoActa de destino. Identificar sujeto, Acta propuesta, condición, momento exigible y evidencia suficiente dentro del recorrido responsable. La acreditación previa no crea por sí sola CumplimientoRequisito o Reconocimiento formal para una participación inexistente; esos hechos mantienen su contexto de destino conforme a DOM-003 §§6.2.1/6.2.2. No se dispensa reconocimiento expreso cuando otra fuente lo exige ni se satisfacen automáticamente condiciones posteriores.

El momento en que debía cumplirse el prerrequisito se distingue del momento de comprobación, de emisión del Documento y del registro técnico. Una evidencia presentada después no permite concluir automáticamente ni cumplimiento anterior ni incumplimiento: debe probar el hecho y momento requeridos, con validez y admisibilidad según la fuente responsable. Cumplir materialmente después no cambia por sí solo el cumplimiento en el momento anterior exigido.

---

### 15.4. `RF-NOR-004` — Respetar los límites normativos de adaptación

**Requisito**

El sistema deberá impedir que los mecanismos de adaptación funcional utilizados en el dominio permitan:

* reducir requisitos mínimos obligatorios;
* eliminar obligaciones;
* convertir requisitos obligatorios en opcionales;
* o eludir obligaciones superiores aplicables.

Cuando la Normativa lo permita, podrán establecerse condiciones:

* adicionales;
* o más exigentes.

La introducción de condiciones adicionales por Empresa o Centro no deberá implicar por sí sola la existencia de una Configuracion asignada al Centro.

**Dominio relacionado**

* Normativa;
* requisito mínimo;
* `Configuracion`;
* `Empresa`;
* `Centro`;
* `Acta`;
* Plantilla de Acta.

**Reglas relacionadas**

* `RN-NOR-006`;
* `RN-NOR-007`;
* `RN-ACT-007`;
* `RN-CFG-001`.

**Observaciones**

Este requisito establece el marco transversal de límites.

Los mecanismos específicos de adaptación deberán mantenerse en sus áreas correspondientes.

**Aplicabilidad y adaptación:** DC-002 §14.2.2 y DC-003 §6.7 distinguen dato exclusivo de una función opcional no utilizada de obligación independiente que siga siendo aplicable. No exigir el dato inaplicable no equivale a suprimir la obligación superior; desactivar una función tampoco acredita una práctica, requisito o resultado. La decisión sobre aplicabilidad requiere fundamento, no sólo una preferencia de Empresa.

---

## 16. Empresa y organización — ORG


**Índice del área**

- [16.1. `RF-ORG-001` — Determinar la Empresa responsable cuando exista contexto organizativo](#161-rf-org-001--determinar-la-empresa-responsable-cuando-exista-contexto-organizativo)
- [16.2. `RF-ORG-002` — Asignar una Configuracion a cada Empresa](#162-rf-org-002--asignar-una-configuracion-a-cada-empresa)

### 16.1. `RF-ORG-001` — Determinar la Empresa responsable cuando exista contexto organizativo

**Requisito**

El sistema deberá permitir situar una actividad, proceso o hecho funcional dentro del contexto de la Empresa responsable cuando dicho contexto resulte necesario para:

* organización;
* responsabilidad;
* Configuracion;
* funcionamiento.

Cuando exista una organización responsable deberá poder determinarse qué Empresa asume dicha responsabilidad.

**Dominio relacionado**

* `Empresa`;
* organización responsable;
* actividad;
* proceso;
* `Acta`;
* `Configuracion`.

**Reglas relacionadas**

* `RN-ORG-001`;
* `RN-ORG-002`.

**Observaciones**

No todos los conceptos del dominio deberán disponer necesariamente de Empresa asociada.

La relación deberá existir cuando el contexto organizativo tenga significado funcional.

---

### 16.2. `RF-ORG-002` — Asignar una Configuracion a cada Empresa

**Requisito**

El sistema deberá garantizar que cada Empresa disponga de exactamente una Configuracion asignada.

La Configuracion asignada podrá ser:

* la Configuracion general `1`;
* o una Configuracion específica.

Una misma Configuracion podrá encontrarse asignada a varias Empresas.

La utilización de la Configuracion general `1` como fallback para valores no definidos en una Configuracion específica no deberá considerarse una segunda Configuracion asignada.

**Dominio relacionado**

* `Empresa`;
* `Configuracion`;
* Configuracion general;
* Configuracion específica;
* Configuracion asignada;
* fallback.

**Reglas relacionadas**

* `RN-ORG-003`;
* `RN-CFG-007`.

**Observaciones**

Este requisito determina la asignación.

La resolución de los valores efectivos pertenece a `RF-CFG-001`.

---

## 17. Centros y lugares — CEN


**Índice del área**

- [17.1. `RF-CEN-001` — Mantener la adscripción opcional de un Centro a una Empresa](#171-rf-cen-001--mantener-la-adscripción-opcional-de-un-centro-a-una-empresa)
- [17.2. `RF-CEN-002` — Registrar mediante ActaCentro la participación y función de un Centro](#172-rf-cen-002--registrar-mediante-actacentro-la-participación-y-función-de-un-centro)
- [17.3. `RF-CEN-003` — Representar el Centro principal mediante ActaCentro](#173-rf-cen-003--representar-el-centro-principal-mediante-actacentro)
- [17.4. `RF-CEN-004` — Mantener diferenciadas las funciones de Centro y lugar](#174-rf-cen-004--mantener-diferenciadas-las-funciones-de-centro-y-lugar)
- [17.5. `RF-CEN-005` — Validar un lugar para la actividad en la que vaya a utilizarse](#175-rf-cen-005--validar-un-lugar-para-la-actividad-en-la-que-vaya-a-utilizarse)

### 17.1. `RF-CEN-001` — Mantener la adscripción opcional de un Centro a una Empresa

**Requisito**

El sistema deberá permitir adscribir un Centro a una Empresa cuando exista dicha relación organizativa.

Una Empresa podrá disponer de múltiples Centros.

Un Centro podrá permanecer sin adscripción a ninguna Empresa cuando represente, entre otros casos:

* un Centro externo;
* un Centro independiente;
* o un Centro colaborador.

La utilización de un Centro en un Acta no deberá implicar automáticamente su adscripción a la Empresa responsable de dicha Acta.

**Dominio relacionado**

* `Centro`;
* `Empresa`;
* `Acta`;
* `ActaCentro`.

**Reglas relacionadas**

* `RN-CEN-001`;
* `RN-ACT-005`.

**Observaciones**

La adscripción Centro–Empresa representa una relación organizativa.

No deberá utilizarse para representar la participación funcional del Centro en un Acta.

---

### 17.2. `RF-CEN-002` — Registrar mediante ActaCentro la participación y función de un Centro

**Requisito**

El sistema deberá permitir representar mediante `ActaCentro` la participación de un Centro en la organización o desarrollo de un Acta cuando resulte necesario conservar la función que desempeña.

La función correspondiente podrá clasificarse mediante `Tipo`.

Un mismo Centro podrá participar en diferentes Actas desempeñando funciones distintas.

La participación no deberá modificar automáticamente su posible adscripción organizativa a una Empresa.

**Dominio relacionado**

* `Acta`;
* `Centro`;
* `ActaCentro`;
* `Tipo`;
* `Empresa`.

**Reglas relacionadas**

* `RN-ACT-005`;
* `RN-CEN-001`;
* `RN-CEN-002`;
* `RN-CEN-003`.

**Observaciones**

La función pertenece a la participación contextual representada mediante `ActaCentro`.

No deberá convertirse en una característica permanente del Centro.

---

### 17.3. `RF-CEN-003` — Representar el Centro principal mediante ActaCentro

**Requisito**

El sistema deberá exigir que toda Acta disponga de exactamente un Centro principal e identificar dicha condición mediante el `ActaCentro` correspondiente y su clasificación mediante `Tipo`.

Para cada Acta deberá existir exactamente un `ActaCentro` clasificado como Centro principal.

No deberá mantenerse una segunda referencia independiente desde Acta para representar el mismo Centro principal.

**Dominio relacionado**

* `Acta`;
* `Centro`;
* `ActaCentro`;
* `Tipo`;
* Centro principal.

**Reglas relacionadas**

* `RN-CEN-003`;
* `RN-CEN-002`;
* `RN-ACT-005`.

**Observaciones**

La existencia de Centro principal es obligatoria para toda Acta. La obligatoriedad se expresa como restricción sobre la clasificación de `ActaCentro`; no requiere una segunda asociación directa entre Acta y Centro ni altera las multiplicidades generales de `ActaCentro`.

---

### 17.4. `RF-CEN-004` — Mantener diferenciadas las funciones de Centro y lugar

**Requisito**

El sistema deberá mantener diferenciadas las responsabilidades funcionales de:

* `Centro`;
* `LugarPractica`;
* `LugarExamen`;
* `BuqueBase`;
* y otros conceptos funcionalmente diferentes que puedan compartir una misma ubicación física.

La utilización de un espacio para una de estas funciones no deberá convertirlo automáticamente en las demás.

Un mismo espacio físico podrá desempeñar varias funciones cuando satisfaga independientemente las condiciones correspondientes a cada una de ellas.

La coincidencia física no deberá eliminar:

* identidad funcional;
* condiciones;
* relaciones;
* ni responsabilidades propias de cada concepto.

**Dominio relacionado**

* `Centro`;
* `LugarPractica`;
* `LugarExamen`;
* `BuqueBase`;
* ubicación física.

**Reglas relacionadas**

* `RN-CEN-004`;
* `RN-CEN-006`.

**Observaciones**

Este requisito mantiene expresamente separada la función de Centro de la función de base física de un Buque.

---

### 17.5. `RF-CEN-005` — Validar un lugar para la actividad en la que vaya a utilizarse

**Requisito**

El sistema deberá permitir comprobar que un lugar funcional satisface las condiciones aplicables a la actividad para la que vaya a utilizarse.

Esta comprobación deberá aplicarse, cuando corresponda, a:

* `LugarPractica`;
* `LugarExamen`.

**Dominio relacionado**

* `LugarPractica`;
* `LugarExamen`;
* Practica;
* Examen;
* `TituloConvocatoriaExamen`;
* Normativa.

**Reglas relacionadas**

* `RN-CEN-005`;
* `RN-PRA-005`;
* `RN-EVA-007`.

**Observaciones**

La validez deberá determinarse respecto de la actividad concreta.

Un lugar válido para una actividad no deberá considerarse automáticamente válido para cualquier otra.

---

## 18. Recursos, Buques y logística — REC


**Índice del área**

- [18.1. `RF-REC-001` — Utilizar elementos del dominio como recursos conservando su naturaleza y contexto](#181-rf-rec-001--utilizar-elementos-del-dominio-como-recursos-conservando-su-naturaleza-y-contexto)
- [18.2. `RF-REC-002` — Validar y conservar la asignación de un Recurso](#182-rf-rec-002--validar-y-conservar-la-asignación-de-un-recurso)
- [18.3. `RF-REC-003` — Validar un Buque antes de su utilización como Recurso](#183-rf-rec-003--validar-un-buque-antes-de-su-utilización-como-recurso)
- [18.4. `RF-REC-004` — Mantener la base física de un Buque mediante BuqueBase](#184-rf-rec-004--mantener-la-base-física-de-un-buque-mediante-buquebase)
- [18.5. `RF-REC-005` — Validar la compatibilidad de Buque, Remolque y Vehiculo](#185-rf-rec-005--validar-la-compatibilidad-de-buque-remolque-y-vehiculo)
- [18.6. `RF-REC-006` — Conservar un Desplazamiento y su contexto funcional](#186-rf-rec-006--conservar-un-desplazamiento-y-su-contexto-funcional)
- [18.7. `RF-REC-007` — Registrar la función de una Persona en un Desplazamiento](#187-rf-rec-007--registrar-la-función-de-una-persona-en-un-desplazamiento)
- [18.8. `RF-REC-008` — Registrar un Buque](#188-rf-rec-008--registrar-un-buque)
- [18.9. `RF-REC-009` — Registrar un Vehiculo](#189-rf-rec-009--registrar-un-vehiculo)
- [18.10. `RF-REC-010` — Registrar un Remolque](#1810-rf-rec-010--registrar-un-remolque)
- [18.11. `RF-REC-011` — Determinar la disponibilidad de un Recurso](#1811-rf-rec-011--determinar-la-disponibilidad-de-un-recurso)

### 18.1. `RF-REC-001` — Utilizar elementos del dominio como recursos conservando su naturaleza y contexto

**Requisito**

El sistema deberá permitir que un elemento del dominio actúe como Recurso de una actividad cuando dicha utilización resulte aplicable.

La utilización como Recurso deberá:

* depender del contexto;
* responder a las condiciones de la actividad;
* permitir determinar la función desempeñada cuando resulte necesario;
* y conservar la naturaleza propia del elemento.

**Dominio relacionado**

* Recurso;
* `Acta`;
* `ActaPractica`;
* Instructor;
* `Buque`;
* `Vehiculo`;
* `Remolque`;
* `Centro`;
* `LugarPractica`.

**Reglas relacionadas**

* `RN-REC-001`;
* `RN-REC-002`.

**Observaciones**

La condición de Recurso es contextual.

No sustituye la identidad ni las reglas propias del concepto participante.

---

### 18.2. `RF-REC-002` — Validar y conservar la asignación de un Recurso

**Requisito**

El sistema deberá permitir comprobar antes de confirmar la asignación o utilización de un Recurso que este resulta válido para la función concreta y las condiciones previstas de la actividad.

La validación deberá considerar, cuando corresponda:

* naturaleza del Recurso;
* función concreta;
* clasificación mediante `Tipo`;
* condiciones de la actividad;
* reglas específicas del concepto participante;
* disponibilidad;
* compatibilidad;
* periodo de asignación;
* y periodo completo durante el que permanezca comprometido.

El periodo de compromiso podrá incluir, cuando corresponda:

* preparación;
* Desplazamiento de ida;
* utilización;
* Desplazamiento de regreso;
* descarga;
* reacondicionamiento;
* mantenimiento;
* y demás operaciones necesarias.

No deberá confirmarse una asignación cuando el Recurso:

* no resulte adecuado;
* no se encuentre disponible;
* o sea incompatible con las condiciones previstas.

Cuando la validez dependa del tiempo deberá poder determinarse el periodo durante el que el Recurso permanece asignado.

Las modificaciones posteriores de planificación o asignación no deberán eliminar la información necesaria para determinar qué asignaciones fueron efectivamente utilizadas en hechos históricos relevantes.

**Dominio relacionado**

* Recurso;
* asignación de recurso;
* `Tipo`;
* `Acta`;
* `ActaPractica`;
* Instructor;
* `Buque`;
* `Vehiculo`;
* `Remolque`;
* `Centro`;
* disponibilidad;
* compatibilidad;
* `Fecha`;
* `EventoCalendario`;
* `Desplazamiento`;
* mantenimiento;
* histórico funcional.

**Reglas relacionadas**

* `RN-REC-002`;
* `RN-REC-003`;
* `RN-REC-004`;
* `RN-REC-005`;
* `RN-CAL-005`;
* `RN-AUD-001`.

**Observaciones**

La validación general de Recurso no deberá sustituir las condiciones específicas de:

* Instructor;
* Buque;
* Centro;
* Vehiculo;
* Remolque;
* u otros conceptos participantes.

---

### 18.3. `RF-REC-003` — Validar un Buque antes de su utilización como Recurso

**Requisito**

El sistema deberá permitir comprobar que un Buque utilizado como Recurso para una Practica u otra actividad reúne las condiciones exigibles para el uso concreto.

Antes de su utilización efectiva deberá poder determinarse que el Buque:

* se encuentra activo;
* está disponible;
* y satisface las condiciones aplicables.

**Dominio relacionado**

* `Buque`;
* Recurso;
* Practica;
* Normativa;
* disponibilidad.

**Reglas relacionadas**

* `RN-REC-006`;
* `RN-REC-002`;
* `RN-REC-003`;
* `RN-PRA-005`.

**Observaciones**

Este requisito representa una especialización de `RF-REC-002`.

Se mantiene separado porque Buque dispone de reglas propias dentro del dominio.

---

### 18.4. `RF-REC-004` — Mantener la base física de un Buque mediante BuqueBase

**Requisito**

El sistema deberá permitir representar mediante `BuqueBase` la base física de un Buque cuando sea necesario conocerla.

Un Buque podrá disponer de diferentes `BuqueBase` a lo largo del tiempo.

Deberá poder determinarse qué base resultaba aplicable en cada periodo.

La base podrá coincidir físicamente con:

* puerto;
* marina;
* instalación;
* almacén;
* ubicación terrestre;
* Centro;
* u otro lugar adecuado.

La relación organizativa entre Centro y Buque no deberá utilizarse como sustituto de `BuqueBase`.

**Dominio relacionado**

* `Buque`;
* `BuqueBase`;
* `Centro`;
* `Fecha`;
* `Tipo`;
* histórico funcional.

**Reglas relacionadas**

* `RN-REC-007`;
* `RN-CEN-004`;
* `RN-CEN-006`.

**Observaciones**

Este requisito deberá mantenerse relacionado con `RF-CEN-004`, que establece la independencia funcional entre Centro y otras funciones físicas.

---

### 18.5. `RF-REC-005` — Validar la compatibilidad de Buque, Remolque y Vehiculo

**Requisito**

El sistema deberá permitir comprobar la compatibilidad técnica y funcional entre Buque, Remolque y Vehiculo cuando un Buque deba transportarse utilizando dichos elementos.

La compatibilidad podrá depender, cuando corresponda, de:

* dimensiones;
* pesos;
* capacidades;
* características técnicas;
* autorizaciones;
* Documento;
* mantenimiento;
* y demás condiciones exigibles.

La existencia de compatibilidad no deberá interpretarse como evidencia de utilización efectiva.

La utilización concreta deberá conservarse en el Desplazamiento correspondiente cuando resulte funcionalmente relevante.

**Dominio relacionado**

* `Buque`;
* `Remolque`;
* `Vehiculo`;
* compatibilidad;
* Documento;
* mantenimiento;
* `Desplazamiento`.

**Reglas relacionadas**

* `RN-REC-008`;
* `RN-REC-002`;
* `RN-REC-003`;
* `RN-REC-009`.

---

### 18.6. `RF-REC-006` — Conservar un Desplazamiento y su contexto funcional

**Requisito**

El sistema deberá permitir conservar un `Desplazamiento` cuando una Persona o Recurso deba trasladarse entre un origen y un destino por necesidades de un Acta, `ActaPractica` u otra actividad gestionada y dicha información resulte funcionalmente relevante.

El Desplazamiento deberá permitir identificar, cuando corresponda:

* localizaciones funcionales del Desplazamiento mediante `Direccion`, clasificadas mediante `Tipo` para distinguir origen, destino u otras funciones admitidas;
* la diferencia entre localizaciones previstas y efectivas cuando resulte funcionalmente relevante;
* Fechas funcionales;
* Acta o `ActaPractica` que lo motiva;
* Buque previsto y Buque efectivamente transportado;
* Vehiculo previsto y Vehiculo efectivamente utilizado;
* Remolque previsto y Remolque efectivamente utilizado;
* Personas previstas y Personas participantes efectivas;
* Estado;
* y demás circunstancias necesarias.

Cuando exista diferencia funcionalmente relevante entre lo previsto y lo realmente ocurrido, el sistema deberá conservar ambos contextos y los cambios producidos sin sobrescribir retroactivamente la información histórica anterior.

La asignación de un Recurso, su compatibilidad o su disponibilidad no deberán interpretarse por sí solas como prueba de utilización efectiva en el Desplazamiento.

Vehiculo, Remolque y Buque deberán poder intervenir de forma independiente o combinada según las necesidades reales del traslado. No deberá exigirse la presencia simultánea de los tres elementos: un Vehiculo podrá desplazarse sin Remolque; un Vehiculo podrá utilizar un Remolque sin transportar un Buque; y Vehiculo, Remolque y Buque podrán intervenir conjuntamente cuando corresponda.

La composición de recursos de un Desplazamiento de ida no deberá obligar a reproducir la misma composición en un eventual Desplazamiento de regreso. Deberá poder conservarse cada trayecto con los elementos que realmente intervengan, incluyendo los casos en que un Buque permanezca en el destino temporalmente o sin fecha de retorno determinada.

**Dominio relacionado**

* `Desplazamiento`;
* `Acta`;
* `ActaPractica`;
* `Buque`;
* `Vehiculo`;
* `Remolque`;
* Persona;
* `Fecha`;
* Estado.

**Reglas relacionadas**

* `RN-REC-009`.

**Observaciones**

No todo movimiento físico deberá registrarse como Desplazamiento.

La necesidad dependerá de su relevancia funcional.

La información efectiva no deberá eliminar ni sustituir la previsión anterior cuando esta posea significado funcional.
---

### 18.7. `RF-REC-007` — Registrar la función de una Persona en un Desplazamiento

**Requisito**

El sistema deberá permitir determinar la función o funciones desempeñadas por una Persona dentro de un Desplazamiento cuando dicha información resulte relevante.

Cada función podrá clasificarse mediante `Tipo` y podrá representar, entre otras posibilidades:

* conductor;
* responsable del transporte;
* Instructor desplazado;
* acompañante;
* personal de apoyo;
* u otra función admitida.

Una Persona podrá participar en múltiples Desplazamientos y un Desplazamiento podrá contar con múltiples Personas participantes.

Una misma Persona podrá desempeñar cero, una o múltiples funciones contextuales dentro de un mismo Desplazamiento cuando resulte válido y funcionalmente relevante. Cada función relevante deberá poder identificarse expresamente.

Cuando exista diferencia funcionalmente relevante entre la función prevista y la efectivamente desempeñada, ambas deberán poder conservarse. Los cambios de función no deberán reescribir retroactivamente las funciones anteriores que posean significado histórico.

**Dominio relacionado**

* `Desplazamiento`;
* Persona;
* Instructor;
* `Tipo`.

**Reglas relacionadas**

* `RN-REC-010`;
* `RN-CFG-003`;
* `RN-SEG-004`.

**Observaciones**

Estas funciones son contextuales.

No deberán convertirse automáticamente en Roles de seguridad ni en identidades permanentes de Persona.
---

### 18.8. `RF-REC-008` — Registrar un Buque

**Requisito**

El Sistema deberá permitir al Gestor con facultad específica registrar un Buque como identidad funcional de una embarcación reutilizable, con información admitida y suficiente según contexto, independientemente de asignaciones o actividades concretas.

Deberá recuperar antecedentes y reglas permitidos, contrastar correspondencia e identidad y distinguir Buque existente admisible de identidad nueva. La coincidencia parcial o ausencia de información no autorizará fusión, duplicación o edición silenciosas. La actuación deberá comprobar autorización de registro y ámbito real, incluidas referencias pertinentes, sin facultad universal por condición de Gestor.

Para alta nueva deberá valorar propuesta, características y clasificaciones aplicables, presentar información y alcance para confirmación y revalidar identidad, admisibilidad y autorización antes de registrar. Ante Buque existente inequívoco admisible podrá reconocerlo sin nuevo registro o cambio ficticio, manteniendo autorización de respuesta. No confirmación e impedimento previo no crearán la identidad propuesta.

Deberá conservar identidad e información realmente registradas, fundamento, alcance, actor/origen y Fechas e histórico exigibles y comprobar conservación suficiente antes de comunicar alta completa. Ante parcialidad, fallo o indeterminación se comunicarán hechos y límites sin éxito íntegro, ausencia de efectos o rollback supuestos. Auditoria no sustituirá la información funcional necesaria.

Las características o situación operativa conservadas no acreditarán por sí solas disponibilidad, adecuación, cumplimiento o uso efectivo. El registro no creará Centro de referencia, base física, asignación a Acta/Practica, contacto, Documento, traslado o mantenimiento técnico, ni realizará inscripción oficial o verificación externa obligatoria. CU-059/CU-060 mantienen base física y referencia organizativa; CU-011 conserva asignación y RF-REC-003 la validación para utilización concreta.

**Dominio relacionado**

Buque, Tipo, características, identidad, contexto, Fecha e histórico funcional.

**Reglas relacionadas**

RN-REC-011 y sus referencias; RF-REC-001/002/003/004 y RF-CFG-005 delimitan contexto de recurso, asignación/uso, base y clasificación cuando proceda.

**Observaciones**

DOM-003 §9.3 fundamenta identidad independiente; este requisito concreta la capacidad de alta que no estaba detallada en RF-REC-003/004. Gestor responde a gestión ordinaria conforme a CU-000 §9.5 bis y fronteras CU-059/CU-060, bajo facultad específica; no Actor, procedimiento de alta o autorización expresos atribuidos retrospectivamente al histórico.

DOM-004 §§12.7/13.5 conserva clasificaciones iniciales contextuales y adaptables. No importar obligatoriedades, niveles, atributos o constraints de Relaciones_Unificadas, Clase 19, ni deducir obligaciones por títulos históricos de equipamiento. No nuevo PRC, mecanismo técnico, carga de datos o norma externa añadidos en esta selección.

---

### 18.9. `RF-REC-009` — Registrar un Vehiculo

**Requisito**

El Sistema deberá permitir al Gestor con facultad específica registrar un Vehiculo como identidad funcional reutilizable de un vehículo terrestre, con información admitida y suficiente según contexto, sin necesitar Buque, Remolque o Desplazamiento previos.

Deberá recuperar antecedentes y reglas permitidos y contrastar identidad, correspondencia y admisibilidad dentro del ámbito real de actuación. Distinguirá Vehiculo existente inequívoco admisible de identidad nueva; coincidencia parcial o ausencia de información no autorizarán duplicación, fusión, sustitución o edición silenciosa. No se impondrán campos, documentos, propiedad o conductor universales sin fuente responsable.

Para identidad nueva deberá presentar propuesta, información, fundamento y alcance pertinentes, obtener confirmación y revalidar identidad, autorización, antecedentes y condiciones antes de registrar. Ante identidad existente admisible podrá reconocerla, revalidando facultad y alcance de respuesta, sin nueva alta o modificación ficticia. No confirmación o impedimento previo no crearán la identidad propuesta.

Deberá conservar identidad e información realmente registradas, alcance, fundamento, actor/origen y Fechas e histórico exigibles, y comprobar conservación suficiente antes de comunicar alta completa. Parcialidad, fallo o indeterminación se comunicarán como hechos y límites, sin éxito íntegro, ausencia de efectos o rollback supuestos. Auditoria complementará el histórico funcional sin sustituirlo.

Características o situación declaradas no acreditarán disponibilidad, compatibilidad, habilitación del conductor, asignación o uso efectivo. El registro no creará compatibilidad con Remolque, relación directa de compatibilidad Buque–Vehiculo, conductor, contacto, Documento, reserva, mantenimiento realizado o Desplazamiento. RF-REC-005 mantiene validación de compatibilidad y CU-012 la combinación prevista/efectiva y su traslado; las comprobaciones de uso permanecerán dependientes de su contexto.

**Dominio relacionado**

Vehiculo, identidad, características, Tipo, contexto, Fecha, histórico funcional, Remolque y Desplazamiento como fronteras.

**Reglas relacionadas**

RN-REC-012 y sus referencias; RF-REC-001/002/005/006 y RF-CFG-005 contextualizan recurso, asignación, compatibilidad, traslado y clasificación cuando proceda.

**Observaciones**

DOM-003 §9.7 fundamenta independencia y reutilización; este requisito concreta el alta que no detalla RF-REC-005. Gestor se adopta para gestión ordinaria conforme a CU-000 §9.5 bis, bajo facultad específica, sin propietario, conductor, Administrador o proveedor obligatorios. No se atribuye al histórico un procedimiento o Actor de alta expresos no confirmados.

La clasificación descriptiva vigente de Vehiculo está definida en DC-023, mediante tipo_vehiculo, opcional y sin valor inicial, con uso inicial 320000. Su repertorio es ampliable y la selección debe ser pertinente al contexto; la categoría no acredita límites técnicos, compatibilidad, disponibilidad o autorización. Las opciones se mantienen en su fuente responsable, sin copiarlas aquí ni convertir la clasificación en obligatoria. No nuevo PRC, norma técnica, verificación registral, atributos, tabla, carga o implementación.

---

### 18.10. `RF-REC-010` — Registrar un Remolque

**Requisito**

El Sistema deberá permitir al Gestor con facultad específica registrar un Remolque como identidad funcional reutilizable, con información admitida y suficiente según contexto, sin necesitar Buque, Vehiculo o Desplazamiento previos.

Deberá recuperar antecedentes y reglas permitidos y contrastar identidad, correspondencia y admisibilidad dentro del ámbito real. Distinguirá Remolque existente inequívoco admisible de identidad nueva; coincidencias parciales o antecedentes desconocidos no autorizarán duplicación, fusión, sustitución o edición silenciosa. No se impondrán campos, documentos, propiedad, conductor o relación de compatibilidad universales sin fuente responsable.

Para identidad nueva deberá presentar propuesta, información, fundamento y alcance pertinentes, obtener confirmación y revalidar identidad, autorización, antecedentes y condiciones antes de registrar, incluido un existente surgido tras confirmar. Para existente admisible podrá comunicar reconocimiento revalidado y autorizado, atendiendo trazabilidad aplicable, sin nueva alta, modificación o reactivación implícitas. No confirmación e impedimento previo no crearán la identidad propuesta.

Deberá conservar identidad e información realmente registradas, fundamento, alcance, actor/origen y Fechas e histórico exigibles, y comprobar conservación suficiente antes de comunicar alta completa. Parcialidad, fallo o indeterminación se comunicarán como hechos y límites, sin éxito íntegro, ausencia de efectos o rollback supuestos. Auditoria complementará el histórico funcional sin sustituirlo.

Registro y características declaradas no acreditarán disponibilidad, capacidad, compatibilidad con cualquier Buque o Vehiculo, habilitación personal, asignación o uso efectivo. No se crearán automáticamente relaciones de compatibilidad, Buque, Vehiculo, conductor, contacto, Documento, reserva, mantenimiento realizado o Desplazamiento. RF-REC-005 mantiene su validación de compatibilidad; CU-012 / PRC-012 conservan traslado y combinación prevista/efectiva. Compatibilidades Buque–Remolque y Remolque–Vehiculo independientes, sin relación directa Buque–Vehiculo inferida.

**Dominio relacionado**

Remolque, identidad, características, capacidad, Tipo, contexto, Fecha, histórico funcional; Buque, Vehiculo y Desplazamiento como fronteras.

**Reglas relacionadas**

RN-REC-013 y sus referencias; RF-REC-001/002/005/006 y RF-CFG-005 contextualizan recurso, asignación, compatibilidad, traslado y clasificación cuando proceda.

**Observaciones**

DOM-003 §9.8 fundamenta independencia; este requisito concreta alta autónoma no detallada en el alcance revisado de CU-012 §3 / PRC-012 §2. Gestor se adopta para gestión ordinaria conforme a CU-000 §9.5 bis bajo facultad específica; no propietario, conductor, Administrador o proveedor obligatorios.

La clasificación descriptiva vigente de Remolque está definida en DC-023, mediante tipo_remolque, opcional y sin valor inicial, con uso inicial 320100. Su repertorio es ampliable y la selección debe ser pertinente al contexto; la categoría no acredita límites técnicos, compatibilidad, disponibilidad o autorización. Las opciones se mantienen en su fuente responsable, sin copiarlas aquí ni convertir la clasificación en obligatoria. No nuevo PRC, norma técnica, inscripción oficial, verificador externo, atributos, tabla, carga o implementación.

---

### 18.11. `RF-REC-011` — Determinar la disponibilidad de un Recurso

**Requisito**

El Sistema deberá permitir al Gestor con autorización suficiente determinar la disponibilidad de un elemento identificado que pueda actuar como Recurso, para una Fecha o intervalo y contexto interpretables, sin exigir el establecimiento de una asignación o reserva.

Deberá precisar recurso, ámbito, finalidad y alcance temporal y comprobar autorización de actuación, referencias y respuesta antes de recuperar o revelar información protegida. Para una utilización concreta atenderá el periodo completo de compromiso aplicable según RN-REC-003; si el alcance consultado es más limitado, explicará ese límite sin presentarlo como validación de toda la actividad.

Deberá recuperar y valorar información pertinente de situación funcional y compromisos o restricciones temporales —ocupaciones, asignaciones, reservas, mantenimiento, revisiones, bloqueos y demás hechos aplicables— según fuentes responsables y naturaleza del recurso. Distinguirá previsión y realización, vigencia, precisión y reglas de solapamiento. No equiparará automáticamente cualquier evento o previsión con ocupación efectiva, ni ausencia de coincidencias con disponibilidad. No inventará horarios, exclusividad, capacidad o tolerancias universales.

Deberá comunicar disponibilidad suficientemente sustentada, indisponibilidad sustentada con causa permitida o resultado limitado/indeterminado, preservando alcance temporal, fundamento y límites exigibles. Un intervalo parcialmente afectado no se presentará como disponible íntegramente. Causa conocida suficiente de indisponibilidad podrá sostener esa conclusión, sin atribuir cobertura completa a las demás fuentes. Información incompleta, contradictoria, de precisión insuficiente o recuperación fallida no se tratará como ausencia de conflicto. Si identidad, autorización o alcance esenciales no pueden determinarse se comunicará impedimento permitido, sin falsa evaluación del recurso.

La respuesta y sus causas sólo revelarán información autorizada. Cuando la trazabilidad o conservación histórica sea exigible deberá atenderse y comunicarse cualquier límite relevante, sin convertir emisión en recepción acreditada ni falta de registro transversal en disponibilidad real. Sin copia íntegra, instantánea persistente o Auditoria obligatoria universal por cada consulta.

La consulta no modificará recurso, asignación, reserva, planificación, mantenimiento, Fecha, EventoCalendario o Desplazamiento. No certificará adecuación, compatibilidad, habilitación del conductor/Instructor o validez de asignación. CU-011 / PRC-011 conservarán comprobaciones vigentes antes de asignar; CU-012 las de traslado. CU-085 seguirá siendo consulta temporal de hechos, sin garantía de disponibilidad por un calendario vacío.

**Dominio relacionado**

Elemento con función contextual de Recurso, Fecha, intervalo, situación funcional, ocupación, asignación, reserva, mantenimiento, revisión, bloqueo, EventoCalendario y fundamento temporal.

**Reglas relacionadas**

RN-REC-014 y sus referencias; RF-REC-001/002 y requisitos temporales pertinentes según contexto. RF-CFG-005 sólo para clasificaciones sustentadas cuando proceda.

**Observaciones**

Objetivo acotado a un recurso identificado y alcance temporal interpretable. No búsqueda u optimización automática de todos los recursos, reserva, gestión de mantenimiento, cálculo universal de capacidad o nuevo proceso logístico. Gestor canónico de gestión ordinaria bajo facultad específica, sin autorización universal por su condición. No nuevo PRC, catálogo Tipo de resultados, superclase Recurso, atributos, tablas, algoritmo técnico o implementación.

---

## 19. Calendario y planificación — CAL


**Índice del área**

- [19.1. `RF-CAL-001` — Representar los hechos temporales funcionales mediante Fecha](#191-rf-cal-001--representar-los-hechos-temporales-funcionales-mediante-fecha)
- [19.2. `RF-CAL-002` — Diferenciar las Fechas oficiales de las organizativas](#192-rf-cal-002--diferenciar-las-fechas-oficiales-de-las-organizativas)
- [19.3. `RF-CAL-003` — Mantener Fechas y planificación individuales de un AlumnoActa](#193-rf-cal-003--mantener-fechas-y-planificación-individuales-de-un-alumnoacta)
- [19.4. `RF-CAL-004` — Planificar actividades mediante EventoCalendario](#194-rf-cal-004--planificar-actividades-mediante-eventocalendario)
- [19.5. `RF-CAL-005` — Reprogramar una actividad conservando su contexto](#195-rf-cal-005--reprogramar-una-actividad-conservando-su-contexto)
- [19.6. `RF-CAL-006` — Conservar la multiplicidad y el histórico de Fechas](#196-rf-cal-006--conservar-la-multiplicidad-y-el-histórico-de-fechas)
- [19.7. `RF-CAL-007` — Determinar la Fecha aplicable según su contexto funcional](#197-rf-cal-007--determinar-la-fecha-aplicable-según-su-contexto-funcional)
- [19.8. `RF-CAL-008` — Consultar el calendario funcional](#198-rf-cal-008--consultar-el-calendario-funcional)

### 19.1. `RF-CAL-001` — Representar los hechos temporales funcionales mediante Fecha

**Requisito**

El sistema deberá permitir representar mediante `Fecha` los hechos temporales que tengan significado funcional para el dominio y conservarlos cuando sean necesarios para interpretar correctamente:

* un hecho;
* una condición;
* una obligación;
* un proceso;
* u otra circunstancia funcional relevante.

Cada Fecha funcional deberá:

* relacionarse con el concepto al que corresponda;
* disponer de un `Tipo` que determine su significado dentro de dicho contexto;
* y conservar la precisión temporal necesaria, incluida fecha y hora cuando resulte exigible.

No deberán introducirse mecanismos específicos funcionalmente equivalentes cuando el hecho pueda representarse correctamente mediante `Fecha` y su clasificación por `Tipo`, salvo que una regla de negocio o necesidad conceptual expresamente documentada determine lo contrario.

Las marcas temporales utilizadas exclusivamente para:

* creación;
* modificación;
* eliminación lógica;
* u otras finalidades técnicas

deberán mantenerse diferenciadas de las Fechas funcionales y no deberán sustituirlas ni generarlas automáticamente.

**Dominio relacionado**

* `Fecha`;
* fecha funcional;
* `Tipo`;
* marca temporal técnica;
* planificación;
* `EventoCalendario`;
* histórico funcional.

**Reglas relacionadas**

* `RN-CAL-001`;
* `RN-CAL-002`;
* `RN-CAL-009`;
* `RN-CAL-010`;
* `RN-CAL-014`;
* `RN-CAL-015`.

**Observaciones**

Este requisito establece el mecanismo funcional común.

No determina la representación física de `Fecha` en persistencia o implementación.

---

### 19.2. `RF-CAL-002` — Diferenciar las Fechas oficiales de las organizativas

**Requisito**

El sistema deberá permitir identificar el carácter oficial de una Fecha cuando haya sido determinada por:

* una administración;
* un organismo competente;
* un `TituloConvocatoriaExamen`;

y produzca efectos sobre un proceso.

La Fecha oficial deberá poder diferenciarse de aquellas Fechas determinadas únicamente por la organización.

**Dominio relacionado**

* `Fecha`;
* fecha funcional;
* `TituloConvocatoriaExamen`;
* trazabilidad.

**Reglas relacionadas**

* `RN-CAL-003`.

**Observaciones**

La distinción representa el origen funcional de la Fecha.

No implica necesariamente una diferencia de precisión temporal.

---

### 19.3. `RF-CAL-003` — Mantener Fechas y planificación individuales de un AlumnoActa

**Requisito**

El sistema deberá permitir que una Fecha o planificación específica de un `AlumnoActa` difiera de la Fecha o planificación general del Acta cuando dicha variación esté permitida.

La variación individual no deberá modificar automáticamente:

* la Fecha general del Acta;
* la planificación general;
* ni las Fechas o planificación de los demás participantes.

**Dominio relacionado**

* `AlumnoActa`;
* `Acta`;
* `Fecha`;
* fecha individual;
* `EventoCalendario`;
* planificación.

**Reglas relacionadas**

* `RN-CAL-004`;
* `RN-CAL-008`.

**Observaciones**

La capacidad representa una excepción individual permitida dentro del contexto general del Acta.

---

### 19.4. `RF-CAL-004` — Planificar actividades mediante EventoCalendario

**Requisito**

El sistema deberá permitir representar mediante `EventoCalendario` aquellas actividades que necesiten planificación temporal.

Cuando corresponda, la planificación deberá poder coordinar:

* Fechas;
* duración;
* participantes;
* recursos;
* lugares;
* Recordatorios;
* Notificaciones;
* y demás información operativa necesaria.

`EventoCalendario` no deberá sustituir el hecho funcional que origina la planificación.

**Dominio relacionado**

* `EventoCalendario`;
* `Fecha`;
* planificación;
* Recurso;
* Recordatorio;
* `Notificacion`.

**Reglas relacionadas**

* `RN-CAL-005`.

**Observaciones**

No toda actividad deberá disponer necesariamente de `EventoCalendario`.

Su utilización dependerá de la necesidad real de planificación.

---

### 19.5. `RF-CAL-005` — Reprogramar una actividad conservando su contexto

**Requisito**

El sistema deberá permitir reprogramar una actividad sin eliminar la información necesaria para conocer la planificación anterior cuando esta tenga relevancia funcional o histórica.

Cuando la reprogramación afecte a elementos dependientes deberán revisarse, según corresponda:

* participantes;
* recursos;
* lugares;
* comunicaciones;
* y demás condiciones relacionadas.

**Dominio relacionado**

* reprogramación;
* `EventoCalendario`;
* planificación;
* Recurso;
* `LugarPractica`;
* `LugarExamen`;
* `Notificacion`;
* histórico funcional.

**Reglas relacionadas**

* `RN-CAL-006`;
* `RN-CAL-007`;
* `RN-REC-003`;
* `RN-NOT-006`;
* `RN-AUD-001`.

**Observaciones**

La revisión de un elemento afectado no implica necesariamente su modificación.

Deberá determinarse el efecto real de la reprogramación sobre cada dependencia.

---

### 19.6. `RF-CAL-006` — Conservar la multiplicidad y el histórico de Fechas

**Requisito**

El sistema deberá permitir que un concepto disponga de múltiples Fechas cuando representen hechos temporales funcionales diferentes.

También deberá permitir conservar varias Fechas del mismo `Tipo` cuando correspondan a hechos históricos distintos.

No deberá establecerse una unicidad funcional general entre:

* concepto relacionado;
* y `Tipo` de Fecha.

La incorporación de una nueva Fecha del mismo `Tipo` no deberá:

* sobrescribir;
* eliminar;
* ni invalidar automáticamente

una Fecha anterior cuando esta continúe representando un hecho histórico válido.

**Dominio relacionado**

* `Fecha`;
* `Tipo`;
* histórico funcional.

**Reglas relacionadas**

* `RN-CAL-011`;
* `RN-CAL-012`;
* `RN-CAL-001`;
* `RN-AUD-001`.

**Observaciones**

Las restricciones particulares de multiplicidad deberán proceder de las reglas aplicables al contexto correspondiente.

---

### 19.7. `RF-CAL-007` — Determinar la Fecha aplicable según su contexto funcional

**Requisito**

El sistema deberá permitir determinar y conservar la situación funcional de una Fecha cuando resulte necesario para interpretar su aplicabilidad.

En el perfil vigente de DC-018 (§13.2), la situación funcional se interpreta mediante el Tipo del hecho y la actuación/contexto responsable conservados. No se define un Estado universal de Fecha ni se deduce su situación sólo de activo. Si un uso necesita una clasificación adicional persistente de situación, deberá justificarla y definir su catálogo y reglas en su ámbito antes de implementarla. La selección aplicable conserva contexto e histórico; no se resuelve únicamente por mayor id, última modificación o disponibilidad del registro.

La determinación de qué Fecha resulta:

* última;
* próxima;
* vigente;
* aplicable.

deberá considerar conjuntamente:

* su `Tipo`;
* su valor temporal;
* su Estado;
* y las reglas funcionales correspondientes.

El Estado no deberá utilizarse por sí solo para determinar que una Fecha es la última existente de su `Tipo`.

**Dominio relacionado**

* `Fecha`;
* `Tipo`;
* Estado;
* histórico funcional.

**Reglas relacionadas**

* `RN-CAL-013`.

---

### 19.8. `RF-CAL-008` — Consultar el calendario funcional

**Requisito**

El Sistema deberá permitir al Usuario autorizado consultar conjuntamente la información temporal pertinente de hechos y planificaciones procedentes de distintos ámbitos funcionales, dentro de un alcance y criterios interpretables y permitidos, conforme a RN-CAL-016.

Deberá precisar contexto y criterios necesarios según finalidad —por ejemplo, intervalo, actividad o ámbito de participación, recurso o lugar cuando sean pertinentes—, sin exigir todos a la vez ni imponer una interfaz de calendario, granularidad diaria o filtro técnico universal. Deberá comprobar autorización sobre actuación, ámbito y contenido antes de recuperar y presentar información protegida. Ser titular de una cuenta, Gestor, Alumno o Instructor no concederá consulta universal.

Deberá recuperar Fechas funcionales, EventoCalendario y contexto de origen relevantes según finalidad, sin copiar todas las Fechas del Sistema ni crear un EventoCalendario para cada una. Deberá conservar la identidad y significado de los hechos referidos, distinguir funciones temporales y evitar presentar varios eventos o Fechas de un mismo origen como realizaciones independientes por mera multiplicidad.

La respuesta distinguirá coincidencias autorizadas, consulta suficientemente fundada sin coincidencias, información limitada/indeterminada e impedimento. Indicará alcance y límites pertinentes; fallo o cobertura insuficiente no se presentarán como resultado vacío. No afirmará disponibilidad o realización efectiva por la mera disposición visual de eventos o ausencia de coincidencias.

Antes de presentar la respuesta deberá revalidar autorización y vigencia suficiente del contexto utilizado. Si un cambio esencial impide sostenerla, no se presentará como actual, íntegra o autorizada. Conservará únicamente fundamento y trazabilidad realmente exigibles; incumplimiento o indeterminación de una obligación esencial se comunicará con su alcance real, sin éxito íntegro ficticio o repetición automática.

Consultar no creará o modificará actividad, Fecha, EventoCalendario, recurso asignado o estado, no reprogramará ni ejecutará comunicaciones. La consulta de planificación constituye una finalidad o delimitación de esta visión temporal, sin exigir otro caso de uso por filtro o modalidad de presentación. CU-010 conserva planificación/reprogramación y CU-011 asignación de recursos; la consulta no ejecutará esos objetivos ni suplantará los procesos de realización efectiva.

**Dominio relacionado**

Calendario, Fecha, Tipo, EventoCalendario y contextos de actividad, participación, recursos y lugares cuando correspondan.

**Reglas relacionadas**

RN-CAL-016 y las reglas temporales que referencia, RN-SEG-001 y RN-AUD-001/002.

**Observaciones**

El Actor Usuario corresponde a acceso directo a una visión permitida, diferenciado de Persona, función y autorización efectiva según CU-000 §§9.4/9.5 bis. Los papeles funcionales pueden actuar mediante la cuenta cuando dispongan de facultad y alcance, sin nuevos actores por permiso o obligatoriedad de gestor administrativo. Esta selección no cambia el Actor Gestor de CU-010 ni la consulta exclusiva de Auditoria del Administrador del Sistema.

DOM-003 §10.2 ya reconoce la visión transversal de consulta; este requisito concreta su objetivo sin atribuir a PRC-010 un procedimiento de consulta global previamente detallado. No se confirma PRC nuevo, motor de disponibilidad, sincronización externa, exportación o diseño técnico.

---

## 20. Documento y documentación — DOC


**Índice del área**

- [20.1. `RF-DOC-001` — Conservar el Documento necesario y su soporte](#201-rf-doc-001--conservar-el-documento-necesario-y-su-soporte)
- [20.2. `RF-DOC-002` — Relacionar y validar un Documento en su contexto funcional](#202-rf-doc-002--relacionar-y-validar-un-documento-en-su-contexto-funcional)
- [20.3. `RF-DOC-003` — Determinar la evidencia necesaria para acreditar un requisito](#203-rf-doc-003--determinar-la-evidencia-necesaria-para-acreditar-un-requisito)
- [20.4. `RF-DOC-004` — Validar la vigencia de una acreditación documental](#204-rf-doc-004--validar-la-vigencia-de-una-acreditación-documental)
- [20.5. `RF-DOC-005` — Identificar y relacionar un Documento oficial](#205-rf-doc-005--identificar-y-relacionar-un-documento-oficial)
- [20.6. `RF-DOC-006` — Conservar la evidencia utilizada para justificar un cumplimiento histórico](#206-rf-doc-006--conservar-la-evidencia-utilizada-para-justificar-un-cumplimiento-histórico)
- [20.7. `RF-DOC-007` — Gestionar la identidad funcional de un Documento](#207-rf-doc-007--gestionar-la-identidad-funcional-de-un-documento)
- [20.8. `RF-DOC-008` — Relacionar Documento con contextos heterogéneos](#208-rf-doc-008--relacionar-documento-con-contextos-heterogéneos)
- [20.9. `RF-DOC-009` — Gestionar Enlaces de localización](#209-rf-doc-009--gestionar-enlaces-de-localización)
- [20.10. `RF-DOC-010` — Registrar una Acreditacion mediante evidencia](#2010-rf-doc-010--registrar-una-acreditacion-mediante-evidencia)
- [20.11. `RF-DOC-011` — Conservar las evidencias utilizadas en una Acreditacion](#2011-rf-doc-011--conservar-las-evidencias-utilizadas-en-una-acreditacion)
- [20.12. `RF-DOC-012` — Preservar la trazabilidad histórica de acreditaciones](#2012-rf-doc-012--preservar-la-trazabilidad-histórica-de-acreditaciones)
- [20.13. `RF-DOC-013` — Modificar un Enlace de localización](#2013-rf-doc-013--modificar-un-enlace-de-localización)

### 20.1. `RF-DOC-001` — Conservar el Documento necesario y su soporte

**Requisito**

El sistema deberá permitir conservar el Documento necesario para acreditar, justificar o reconstruir aquellos hechos, condiciones o actuaciones del dominio que requieran soporte documental.

La conservación podrá realizarse mediante las modalidades admitidas por el dominio, entre ellas:

* fichero digital;
* copia escaneada;
* imagen;
* referencia a archivo físico;
* referencia externa;
* u otra modalidad admitida.

**Dominio relacionado**

* `Documento`;
* documentación acreditativa;
* soporte documental;
* trazabilidad;
* histórico funcional.

**Reglas relacionadas**

* `RN-DOC-001`.

**Observaciones**

El concepto funcional `Documento` no deberá identificarse necesariamente con un único fichero digital.

---

### 20.2. `RF-DOC-002` — Relacionar y validar un Documento en su contexto funcional

**Requisito**

El sistema deberá permitir relacionar un Documento con el elemento o contexto del dominio al que corresponda cuando dicha relación resulte necesaria para interpretar su finalidad.

La mera existencia de un Documento no deberá implicar automáticamente:

* aceptación;
* vigencia;
* reconocimiento;
* ni satisfacción de un requisito.

La validez deberá determinarse conforme al contexto y a las reglas aplicables.

**Dominio relacionado**

* `Documento`;
* `Alumno`;
* `AlumnoActa`;
* `Acta`;
* requisito;
* reconocimiento;
* vigencia.

**Reglas relacionadas**

* `RN-DOC-002`;
* `RN-DOC-006`.

**Observaciones**

Existencia documental y validez funcional deberán mantenerse diferenciadas.

---

### 20.3. `RF-DOC-003` — Determinar la evidencia necesaria para acreditar un requisito

**Requisito**

El sistema deberá permitir determinar y utilizar la evidencia válida necesaria para acreditar el cumplimiento de un requisito cuando dicha acreditación resulte exigible.

La evidencia podrá corresponder, según las reglas aplicables, a:

* Documento;
* evidencia interna;
* Documento o evidencia externa;
* reconocimiento;
* antecedente válido;
* u otro mecanismo admitido.

Cuando un hecho válido ya se encuentre registrado dentro del Sistema, no deberá exigirse artificialmente un Documento externo para acreditar nuevamente el mismo hecho salvo que una regla aplicable lo exija expresamente.

Cuando el antecedente proceda de fuera del Sistema, deberá poder requerirse la evidencia externa exigible.

La información meramente declarada no deberá considerarse automáticamente acreditada cuando sea necesaria una evidencia formal.

**Dominio relacionado**

* requisito;
* cumplimiento de requisito;
* `Documento`;
* evidencia interna;
* evidencia externa;
* información declarada;
* reconocimiento;
* antecedente.

**Reglas relacionadas**

* `RN-DOC-003`;
* `RN-DOC-004`;
* `RN-DOC-009`;
* `RN-ALU-010`;
* `RN-ALU-011`;
* `RN-AUD-006`.

**Observaciones**

La capacidad general de acreditación pertenece al área `DOC`.

Las aplicaciones académicas específicas deberán permanecer en sus respectivos ámbitos.

---

### 20.4. `RF-DOC-004` — Validar la vigencia de una acreditación documental

**Requisito**

El sistema deberá permitir comprobar la vigencia de un Documento o acreditación cuando su validez esté limitada temporalmente y resulte exigible en un momento determinado.

Cuando un Titulo o proceso exija un requisito médico, deberá poder acreditarse mediante:

* reconocimiento;
* certificado;
* Documento;
* u otra evidencia válida correspondiente;

y deberá comprobarse su vigencia cuando esta resulte aplicable.

**Dominio relacionado**

* `Documento`;
* acreditación;
* requisito médico;
* `Titulo`;
* `AlumnoActa`;
* vigencia;
* `Fecha`;
* `Tipo`;
* Normativa.

**Reglas relacionadas**

* `RN-DOC-005`;
* `RN-DOC-006`.

**Observaciones**

No todo Documento deberá disponer necesariamente de vigencia limitada.

---

### 20.5. `RF-DOC-005` — Identificar y relacionar un Documento oficial

**Requisito**

El sistema deberá permitir conservar la información necesaria para identificar un Documento emitido, reconocido o validado por un organismo competente cuando un proceso dependa de dicho Documento.

El Documento oficial deberá poder relacionarse con el proceso o contexto funcional correspondiente.

**Dominio relacionado**

* `Documento`;
* organismo competente;
* `AlumnoActa`;
* `Acta`;
* `TituloConvocatoriaExamen`;
* Normativa.

**Reglas relacionadas**

* `RN-DOC-007`.

**Observaciones**

La identificación del Documento sin su contexto podrá resultar insuficiente para interpretar su finalidad.

---

### 20.6. `RF-DOC-006` — Conservar la evidencia utilizada para justificar un cumplimiento histórico

**Requisito**

El sistema deberá permitir determinar qué Documento, antecedente u otra evidencia fue utilizada para considerar satisfecho un requisito cuando dicha información resulte relevante para interpretar una decisión posterior.

La sustitución posterior de la evidencia no deberá impedir determinar qué elemento justificó originalmente el cumplimiento.

**Dominio relacionado**

* `Documento`;
* antecedente académico;
* cumplimiento de requisito;
* evidencia;
* histórico funcional;
* trazabilidad.

**Reglas relacionadas**

* `RN-DOC-008`;
* `RN-AUD-001`;
* `RN-AUD-006`.

**Observaciones**

La evidencia vigente y la evidencia históricamente utilizada deberán poder mantenerse diferenciadas cuando corresponda.

---

### 20.7. `RF-DOC-007` — Gestionar la identidad funcional de un Documento

**Requisito**

El Sistema deberá permitir conservar un `Documento` con identidad funcional independiente de la ubicación concreta de su soporte, manteniendo su clasificación, referencia, procedencia o emisor y Fechas funcionales cuando correspondan.

**Dominio relacionado**

Documento, Tipo, procedencia/emisor, Fecha e identidad documental.

**Reglas relacionadas**

`RN-DOC-010`, `RN-DOC-011`.

---

### 20.8. `RF-DOC-008` — Relacionar Documento con contextos heterogéneos

**Requisito**

El Sistema deberá permitir relacionar un mismo `Documento` con los elementos o contextos heterogéneos del dominio que necesiten utilizarlo, sin exigir la duplicación de su identidad documental por cada utilización.

**Dominio relacionado**

Documento, elementos asociados y contextos funcionales.

**Reglas relacionadas**

`RN-DOC-002`, `RN-DOC-010`, `RN-DOC-011`.

---

### 20.9. `RF-DOC-009` — Gestionar Enlaces de localización

**Requisito**

El Sistema deberá permitir conservar `Enlace` hacia ficheros, carpetas, recursos externos, recursos web u otras ubicaciones admitidas, clasificando su función mediante `Tipo` y manteniendo diferenciada la localización de la identidad funcional del recurso relacionado.


**Documento externo y enlace estable:** el proyecto no modifica el contenido de un documento externo. Si ese contenido cambia fuera del Sistema y su enlace no cambia, no es necesario realizar acción alguna en el proyecto por ese motivo. No se exige detectar el cambio, actualizar datos internos, registrar una nueva versión o evidencia, copiar el recurso, modificar Enlace, generar Auditoria o reabrir/revisar acreditaciones o decisiones por el mero cambio externo. La referencia puede seguir utilizándose sin una actuación de mantenimiento causada únicamente por ese cambio.

**Dominio relacionado**

Enlace, Tipo, recurso referido, localización y elemento asociado.

**Reglas relacionadas**

`RN-DOC-016`.

---

### 20.10. `RF-DOC-010` — Registrar una Acreditacion mediante evidencia

**Requisito**

El Sistema deberá permitir registrar una `Acreditacion` como comprobación contextual e histórica, conservando su resultado, Fechas funcionales y demás información necesaria para reconstruir la conclusión alcanzada.

**Dominio relacionado**

Acreditacion, evidencia, resultado, Fecha y contexto de comprobación.

**Reglas relacionadas**

`RN-DOC-011`, `RN-DOC-012`, `RN-DOC-013`, `RN-DOC-015`.

---

### 20.11. `RF-DOC-011` — Conservar las evidencias utilizadas en una Acreditacion

**Requisito**

El Sistema deberá permitir que una `Acreditacion` utilice cero o múltiples evidencias y conservar mediante `AcreditacionEvidencia` qué evidencia participó y qué función desempeñó dentro de la comprobación.

**Dominio relacionado**

Acreditacion, AcreditacionEvidencia, evidencia y función probatoria.

**Reglas relacionadas**

`RN-DOC-012`, `RN-DOC-014`.

---

### 20.12. `RF-DOC-012` — Preservar la trazabilidad histórica de acreditaciones

**Requisito**

El Sistema deberá conservar las acreditaciones negativas, pendientes, indeterminadas y positivas como hechos históricos diferenciados, evitando que la renovación, sustitución, pérdida de vigencia o inaccesibilidad posterior de una evidencia reescriba automáticamente la acreditación en la que fue utilizada.

**Dominio relacionado**

Acreditacion, evidencia, resultado e histórico funcional.

**Reglas relacionadas**

`RN-DOC-013`, `RN-DOC-014`, `RN-DOC-015`, `RN-AUD-001`, `RN-AUD-002`.

---

### 20.13. `RF-DOC-013` — Modificar un Enlace de localización

**Requisito**

El Sistema deberá permitir al Gestor autorizado modificar la localización o referencia de acceso de un Enlace existente y su clasificación funcional principal cuando resulte admisible, manteniendo identidad del Enlace, único elemento asociado e identidad funcional del recurso referido conforme a RN-DOC-017.

Deberá recuperar referencia y contexto anteriores, precisar la propuesta y comprobar conjuntamente autorización, suficiencia, correspondencia del recurso, función, Tipo y conservación de usos históricos. La propuesta podrá actualizar una ubicación del mismo recurso; no utilizará el mantenimiento para declarar que un recurso distinto siempre es el anterior. No se exigirá identidad documental o un identificador técnico universal a toda página, carpeta o recurso externo.

Antes de aplicar, deberá presentar los cambios y efectos pertinentes para confirmación y revalidar autorización, correspondencia y vigencia de la propuesta confirmada. Si el resultado pretendido ya está íntegramente conservado de forma equivalente, podrá reconocerlo sin nuevo cambio ficticio, previa revalidación. No confirmación o impedimento previo no aplicarán la propuesta; una corrección posterior se evaluará como nueva solicitud, sin reintento automático impuesto.

Deberá conservar resultado, cambio, fundamento histórico y trazabilidad exigibles sin reescribir usos anteriores, decisiones probatorias u otras referencias. La conservación parcial, fallida o indeterminada deberá comunicarse con alcance real, sin éxito íntegro ficticio, repetición automática, ausencia de efectos o rollback supuestos. La respuesta no acreditará recepción ni revertirá lo válidamente conservado por un fallo de comunicación.

No creará otro recurso o elemento asociado, reasignará, retirará o reactivará el Enlace ni sustituirá la identidad del recurso referido. Tampoco descargará, moverá o copiará el recurso por el mero cambio de referencia, concederá acceso o concluirá accesibilidad, validez, aceptación, acreditación o cumplimiento. Datos y comprobaciones necesarios se determinarán por contexto y modalidad, sin protocolo o estructura técnica universales.

**Dominio relacionado**

Enlace, elemento asociado, recurso referido, Tipo, Documento e histórico funcional.

**Reglas relacionadas**

RN-DOC-010/011/014/016/017, RN-SEG-001, RN-AUD-001/002/003 y RN-CFG-009.

**Observaciones**

RF-DOC-009 conserva la capacidad transversal de Enlaces; CU-057 mantiene el registro sin editar una referencia existente. Este requisito delimita un mantenimiento de la misma identidad. No confirma todos los restantes objetivos del ciclo de vida ni modifica el actor de CU-057. Gestor se mantiene como responsabilidad operativa de gestión ordinaria; la decisión Usuario de CU-082 se refiere a contactos y no se propaga automáticamente a otros objetivos. No se atribuye autorización universal a Gestor, ni se incorporan nuevos actores, PRC o mecanismos técnicos.

---

## 21. Notificaciones y comunicaciones — NOT


**Índice del área**

- [21.1. `RF-NOT-001` — Relacionar una Notificacion con su origen funcional](#211-rf-not-001--relacionar-una-notificacion-con-su-origen-funcional)
- [21.2. `RF-NOT-002` — Representar individualmente los destinatarios mediante NotificacionDestinatario](#212-rf-not-002--representar-individualmente-los-destinatarios-mediante-notificaciondestinatario)
- [21.3. `RF-NOT-003` — Determinar el canal efectivo respetando PreferenciaComunicacion](#213-rf-not-003--determinar-el-canal-efectivo-respetando-preferenciacomunicacion)
- [21.4. `RF-NOT-004` — Programar y revisar Notificaciones pendientes](#214-rf-not-004--programar-y-revisar-notificaciones-pendientes)
- [21.5. `RF-NOT-005` — Conservar el Resultado y el destino de cada comunicación individual](#215-rf-not-005--conservar-el-resultado-y-el-destino-de-cada-comunicación-individual)
- [21.6. `RF-NOT-006` — Preservar las Notificaciones generadas frente a cambios de PlantillaNotificacion](#216-rf-not-006--preservar-las-notificaciones-generadas-frente-a-cambios-de-plantillanotificacion)
- [21.7. `RF-NOT-007` — Clasificar y mantener el estado general de una Notificacion](#217-rf-not-007--clasificar-y-mantener-el-estado-general-de-una-notificacion)
- [21.8. `RF-NOT-008` — Consultar comunicaciones](#218-rf-not-008--consultar-comunicaciones)

### 21.1. `RF-NOT-001` — Relacionar una Notificacion con su origen funcional

**Requisito**

El sistema deberá permitir determinar el origen de una Notificacion cuando esta haya sido generada como consecuencia de un hecho o elemento del dominio y dicha relación resulte necesaria para interpretar la comunicación.

**Dominio relacionado**

* `Notificacion`;
* origen de Notificacion;
* `Acta`;
* `AlumnoActa`;
* `ActaPractica`;
* `TituloConvocatoriaExamen`;
* `Desplazamiento`;
* `EventoCalendario`;
* `Fecha`.

**Reglas relacionadas**

* `RN-NOT-001`.

**Observaciones**

La Notificacion no deberá sustituir al hecho funcional que la origina.

---

### 21.2. `RF-NOT-002` — Representar individualmente los destinatarios mediante NotificacionDestinatario

**Requisito**

El sistema deberá garantizar que toda Notificacion materializada para comunicación disponga de uno o varios `NotificacionDestinatario`.

Cada `NotificacionDestinatario` deberá:

* identificar un único destinatario;
* y conservar la información individual necesaria para interpretar la comunicación correspondiente.

Una misma Notificacion podrá producir condiciones y Resultados diferentes para destinatarios distintos.

**Dominio relacionado**

* `Notificacion`;
* `NotificacionDestinatario`;
* Persona;
* `Usuario`;
* `Empresa`;
* `Centro`.

**Reglas relacionadas**

* `RN-NOT-002`.

---

### 21.3. `RF-NOT-003` — Determinar el canal efectivo respetando PreferenciaComunicacion

**Requisito**

El sistema deberá permitir determinar antes de realizar una comunicación el canal efectivo aplicable a cada `NotificacionDestinatario`.

La resolución deberá considerar la Configuracion efectiva de la Empresa responsable, incluyendo la habilitación de comunicación automática y los canales admitidos para cada clasificación de comunicación.

Cuando el destinatario sea una Persona:

* si existe una particularización aplicable en `PreferenciaComunicacion`, deberá utilizarse con preferencia sobre el valor por defecto de Empresa dentro de los límites permitidos;
* si no existe `PreferenciaComunicacion` o no existe una particularización aplicable, deberá utilizarse el valor efectivo correspondiente de `Configuracion`;
* los valores personales podrán diferenciarse por `Tipo` de comunicación, canal y demás condiciones admitidas;
* y la ausencia de preferencia personal no deberá interpretarse como ausencia de canal ni como autorización irrestricta.

El sistema deberá permitir que una `PreferenciaComunicacion` se inicialice a partir de los valores de Configuracion efectiva cuando se materialice para una Persona y que su creación y mantenimiento se realicen por el Gestor autorizado o, cuando la Empresa habilite la autogestión, por la propia Persona mediante su Usuario autorizado dentro del ámbito permitido.

El mantenimiento de PreferenciaComunicacion se resuelve según la Configuracion efectiva de la Empresa responsable y la autorización específica. En el alcance actual, la gestión corresponde al Gestor autorizado. Una Empresa podrá habilitar que una Persona mantenga sus propias preferencias mediante un Usuario autorizado y vinculado a ella; esa habilitación no concede permiso por sí sola. El Sistema comprobará por separado habilitación, identidad, vinculación con la Persona y ámbito permitido. Si la autogestión no está habilitada, la actuación corresponde al Gestor. La autogestión se limita a las preferencias propias y condiciones admitidas: no concede acceso a otras Personas, configuración general de Empresa ni delimitación de mensajes o destinatarios. Tampoco permite habilitar canales deshabilitados o contradecir obligaciones superiores. Los permisos de datos de contacto definidos en otros objetivos conservan su alcance.

No será obligatorio materializar en la Persona valores idénticos a los valores por defecto de Empresa; podrán conservarse únicamente las particularizaciones personales necesarias.

La selección deberá comprobar además canales técnicamente disponibles, datos de contacto existentes, restricciones, obligatoriedad y demás reglas aplicables. Una preferencia personal no podrá habilitar un canal o comunicación automática deshabilitados por Configuracion ni contradecir una obligación superior.

La inexistencia de un canal permitido no deberá interpretarse por sí sola como autorización para utilizar un canal excluido. La existencia de `Email`, `Telefono` u otro dato de contacto no deberá implicar autorización automática para utilizar el canal asociado. Un `NotificacionDestinatario` podrá existir todavía sin canal efectivo; cuando exista, este deberá quedar clasificado mediante exactamente un `Tipo`, y deberá resolverse antes de realizar la comunicación.

**Dominio relacionado**

* `NotificacionDestinatario`;
* Persona;
* Empresa;
* `PreferenciaComunicacion`;
* `Tipo`;
* `Configuracion`;
* `Email`;
* `Telefono`;
* canal de comunicación;
* canal efectivo.

**Reglas relacionadas**

* `RN-NOT-003`;
* `RN-NOT-008`;
* `RN-NOT-010`;
* `RN-CFG-001`;
* `RN-CFG-007`;
* `RN-CFG-008`.

**Observaciones**

Existencia del dato, disponibilidad técnica, valor por defecto de Empresa, particularización personal, autorización y canal efectivo deberán mantenerse diferenciados. El contrato lógico vigente de reglas personales está definido en DC-026 §13.8, mediante contenido JSON lógico serializado en string. Su estructura, referencias Tipo y coherencia deben validarse conforme a ese contrato. No se eligen por ello columna JSON, motor o persistencia física, ni se declara implementado un validador. La ausencia de una particularización aplicable se resuelve mediante Configuracion; un contenido inválido o contradictorio no se trata como ausente para ignorar sus restricciones o autorizar una comunicación. Antes de aplicar una selección dependiente deberá resolverse esa insuficiencia.

El sistema deberá poder mantener diferenciados, cuando correspondan, el canal sugerido por `PlantillaNotificacion`, el canal previsto individualmente para `NotificacionDestinatario` y el canal efectivo finalmente resuelto. `Notificacion` no deberá imponer un canal común a todos sus destinatarios. Los canales sugerido, previsto y efectivo se clasificarán mediante `Tipo` cuando existan.
---

### 21.4. `RF-NOT-004` — Programar y revisar Notificaciones pendientes

**Requisito**

El sistema deberá permitir programar una Notificacion para un momento futuro cuando la comunicación deba producirse en función de:

* una `Fecha`;
* un `EventoCalendario`;
* u otra condición temporal aplicable.

Cuando cambie un hecho que haya originado una Notificacion pendiente o programada, deberá poder determinarse si la comunicación:

* continúa siendo válida;
* necesita actualizarse;
* o debe cancelarse.

**Dominio relacionado**

* `Notificacion`;
* origen de Notificacion;
* `Fecha`;
* `EventoCalendario`;
* Recordatorio;
* planificación;
* reprogramación.

**Reglas relacionadas**

* `RN-NOT-004`;
* `RN-NOT-006`;
* `RN-CAL-007`.

**Observaciones**

Este requisito deberá mantenerse coordinado con `RF-CAL-005`.

La reprogramación del hecho de origen no deberá implicar automáticamente que toda Notificacion relacionada deba cancelarse o modificarse.

---

### 21.5. `RF-NOT-005` — Conservar el Resultado y el destino de cada comunicación individual

**Requisito**

El sistema deberá permitir determinar y conservar el Resultado de la comunicación para cada `NotificacionDestinatario`.

Cuando corresponda deberá poder conservarse la información necesaria para interpretar dicho Resultado, incluyendo:

* estado de comunicación, clasificado mediante `Tipo`;
* resultado vigente o consolidado, clasificado mediante `Tipo` cuando resulte aplicable;
* Fechas;
* canal efectivo;
* destino utilizado;
* lectura;
* confirmación;
* errores;
* intentos;
* reintentos;
* y demás información necesaria para interpretar dicho Resultado.

Estado y Resultado son nociones funcionales cuyos valores concretos deberán centralizarse mediante `Tipo`; no constituyen por sí mismos clases conceptuales independientes. Cada `NotificacionDestinatario` deberá disponer de exactamente un `Tipo` como estado de comunicación vigente. El resultado vigente o consolidado será opcional y, cuando exista, deberá estar clasificado mediante exactamente un `Tipo`. El valor vigente o consolidado no deberá sustituir el histórico funcional necesario para reconstruir Resultados anteriores.

Un intento fallido no deberá considerarse una entrega correcta.

Cuando resulte necesario para la trazabilidad, deberá conservarse el destino efectivamente utilizado para realizar la comunicación.

Los cambios posteriores de:

* `Email`;
* `Telefono`;
* `PreferenciaComunicacion`;
* `Configuracion`;

no deberán reinterpretar la comunicación histórica ya realizada.

**Dominio relacionado**

* `NotificacionDestinatario`;
* `Tipo`;
* estado de comunicación;
* resultado de comunicación;
* `Fecha`;
* canal efectivo;
* destino utilizado;
* `Email`;
* `Telefono`;
* `PreferenciaComunicacion`;
* `Configuracion`;
* trazabilidad;
* histórico funcional.

**Reglas relacionadas**

* `RN-NOT-002`;
* `RN-NOT-005`;
* `RN-NOT-009`;
* `RN-AUD-001`.

**Observaciones**

Una misma Notificacion podrá disponer de Resultados diferentes para distintos destinatarios.

---

### 21.6. `RF-NOT-006` — Preservar las Notificaciones generadas frente a cambios de PlantillaNotificacion

**Requisito**

El sistema deberá garantizar que la modificación posterior de una `PlantillaNotificacion` no altere automáticamente el contenido histórico de las Notificaciones ya generadas a partir de ella.

**Dominio relacionado**

* `PlantillaNotificacion`;
* `Notificacion`;
* histórico funcional.

**Reglas relacionadas**

* `RN-NOT-007`;
* `RN-AUD-001`.

**Observaciones**

La Plantilla vigente y el contenido de una Notificacion ya generada deberán poder evolucionar de forma independiente.

---

### 21.7. `RF-NOT-007` — Clasificar y mantener el estado general de una Notificacion

**Requisito**

El sistema deberá garantizar que toda `Notificacion` disponga de una clasificación funcional `tipoComunicacion` y de un `estadoNotificacion` general vigente, ambos determinados mediante `Tipo`.

La clasificación de comunicación deberá conservarse en la propia Notificacion y no depender retrospectivamente de la PlantillaNotificacion utilizada. El estado general deberá mantenerse diferenciado del estado y del Resultado individual de cada `NotificacionDestinatario`.

Cuando una `PlantillaNotificacion` sea utilizada, deberá disponer de una clasificación de comunicación compatible y podrá aportar un canal sugerido opcional sin imponer el canal previsto ni el efectivo de cada destinatario.

**Dominio relacionado**

* `Notificacion`;
* `PlantillaNotificacion`;
* `NotificacionDestinatario`;
* `Tipo`;
* `tipoComunicacion`;
* `estadoNotificacion`.

**Reglas relacionadas**

* `RN-NOT-011`.

---

### 21.8. `RF-NOT-008` — Consultar comunicaciones

**Requisito**

El sistema deberá permitir a un Usuario autorizado buscar comunicaciones mediante criterios admisibles y consultar su detalle y el histórico funcional conservado, dentro del ámbito permitido. Deberá comprobar la autorización para la actuación y para la información presentada, tanto al recuperar coincidencias como al acceder a su detalle.

Los criterios podrán delimitar Notificacion, origen, destinatario, contexto, intervalo, clasificación, estado o Resultado cuando sean pertinentes y estén disponibles. No serán obligatorios todos los criterios ni se impondrá una interfaz, consulta externa o mecanismo técnico concreto. Una búsqueda podrá recuperar distintas Notificaciones; cada coincidencia conservará su identidad y procedencia, sin convertirla en una estadística o un Resultado agregado entre comunicaciones.

La respuesta distinguirá el estado general de Notificacion, el estado de cada NotificacionDestinatario y su Resultado vigente o consolidado cuando exista. En el detalle autorizado se presentarán los intentos y la información histórica disponible pertinente —Fechas, canal, destino utilizado, errores, lectura, confirmación y Resultados anteriores— sin inventar hechos ausentes, confundir varios destinatarios o reemplazar el pasado por contactos y condiciones actuales.

El sistema deberá diferenciar coincidencias, ausencia de coincidencias suficientemente sustentada, información parcial, recuperación fallida e imposibilidad de consultar el ámbito solicitado. Indicará los límites reales sin revelar información protegida ni ofrecer una parte como si fuera la totalidad. Antes de responder deberá mantener la autorización efectiva y atender la trazabilidad exigible; no se exige conservar universalmente una copia de cada consulta.

La consulta no ejecutará envíos o reintentos, evaluará automáticamente su procedencia, determinará nuevos Resultados, registrará lectura o confirmación del destinatario, ni modificará comunicaciones. La visión agregada de Resultados de una Notificacion seguirá siendo el objetivo específico de CU-044; la consulta del histórico no lo ejecutará obligatoriamente.

**Dominio relacionado**

Usuario, Notificacion, NotificacionDestinatario, Tipo, Fecha, contexto de origen e histórico funcional de comunicación.

**Reglas relacionadas**

RN-NOT-012 y las reglas que referencia; RF-NOT-001/002/005/007 como cobertura de origen, destinatarios, información individual y estado general.

**Observaciones**

Este requisito concreta una consulta autónoma antes pendiente de justificar en el inventario. La conservación establecida por RF-NOT-005 no se interpreta por sí sola como autorización de consulta. Usuario se emplea como Actor canónico conforme a CU-000 §§9.4/9.5 bis, diferenciando identidad, papel y autorización efectiva, en coherencia con CU-040 y CU-044. No modifica los Actores de otros casos ni habilita consulta de Auditoria para Usuario.

No se impone acceso a proveedores, descarga, exportación, estadísticas de campañas, notificación de lectura, nueva política de retención o versionado físico universal. El detalle histórico depende de hechos efectivamente conservados.

---

## 22. Economía — ECO


**Índice del área**

- [22.1. `RF-ECO-001` — Registrar únicamente los hechos económicos que correspondan al circuito contable interno](#221-rf-eco-001--registrar-únicamente-los-hechos-económicos-que-correspondan-al-circuito-contable-interno)
- [22.2. `RF-ECO-002` — Relacionar un ApunteContable con sus ApunteCausante](#222-rf-eco-002--relacionar-un-apuntecontable-con-sus-apuntecausante)
- [22.2.1. `RF-ECO-002A` — Clasificar las dimensiones variables de los hechos económicos mediante Tipo](#2221-rf-eco-002a--clasificar-las-dimensiones-variables-de-los-hechos-económicos-mediante-tipo)
- [22.3. `RF-ECO-003` — Diferenciar precio del curso y tasa oficial](#223-rf-eco-003--diferenciar-precio-del-curso-y-tasa-oficial)
- [22.4. `RF-ECO-004` — Gestionar la aplicación de Pagos a ObligacionEconomica mediante PagoObligacion](#224-rf-eco-004--gestionar-la-aplicación-de-pagos-a-obligacioneconomica-mediante-pagoobligacion)
- [22.5. `RF-ECO-005` — Determinar el Estado económico a partir de los hechos económicos](#225-rf-eco-005--determinar-el-estado-económico-a-partir-de-los-hechos-económicos)
- [22.6. `RF-ECO-006` — Registrar ajustes económicos conservando sus antecedentes](#226-rf-eco-006--registrar-ajustes-económicos-conservando-sus-antecedentes)
- [22.7. `RF-ECO-007` — Gestionar las consecuencias económicas de un traslado entre Actas](#227-rf-eco-007--gestionar-las-consecuencias-económicas-de-un-traslado-entre-actas)
- [22.8. `RF-ECO-008` — Gestionar las consecuencias económicas de un cambio de titulación](#228-rf-eco-008--gestionar-las-consecuencias-económicas-de-un-cambio-de-titulación)
- [22.9. `RF-ECO-009` — Conservar un Pago externo sin generar contabilidad interna artificial](#229-rf-eco-009--conservar-un-pago-externo-sin-generar-contabilidad-interna-artificial)
- [22.10. `RF-ECO-010` — Relacionar una retribución con la participación que la justifica](#2210-rf-eco-010--relacionar-una-retribución-con-la-participación-que-la-justifica)
- [22.11. `RF-ECO-011` — Registrar estimaciones económicas y sus revisiones para un Acta](#2211-rf-eco-011--registrar-estimaciones-económicas-y-sus-revisiones-para-un-acta)

### 22.1. `RF-ECO-001` — Registrar únicamente los hechos económicos que correspondan al circuito contable interno

**Requisito**

El sistema deberá permitir representar mediante `ApunteContable` aquellos hechos económicos que requieran registro dentro del circuito contable interno del Sistema.

La existencia de:

* un hecho económico;
* o un `Pago`

no deberá implicar automáticamente la existencia de un `ApunteContable` cuando la transacción se produzca completamente fuera del circuito económico interno.

**Dominio relacionado**

* `ApunteContable`;
* `Pago`;
* `ObligacionEconomica`;
* `AlumnoActa`;
* `Acta`;
* `Empresa`;
* circuito económico interno.

**Reglas relacionadas**

* `RN-ECO-001`;
* `RN-ECO-011`.

**Observaciones**

La ausencia de `ApunteContable` no deberá impedir conservar la información funcional necesaria sobre un hecho económico externo.

**Desarrollo funcional:** CU-102 — Registrar un movimiento económico interno y DA-101 desarrollan el registro manual inicial admitido por DC-027 §7.4. Manual y derivado comparten ApunteContable. CU-025 conserva el registro de Pago y su consecuencia contable cuando corresponda; CU-026, la obligación fundada. El movimiento manual no acredita por sí solo pago ni exige fabricar una obligación. Configuracion y autorización efectivas condicionan cada recorrido sin convertir todo hecho externo en contabilidad interna.

---

### 22.2. `RF-ECO-002` — Relacionar un ApunteContable con sus ApunteCausante

**Requisito**

El sistema deberá garantizar que todo `ApunteContable` disponga de al menos un `ApunteCausante` que permita explicar su origen, finalidad o contexto funcional.

Cuando existan varios `ApunteCausante`:

* exactamente uno deberá poder identificarse como causante principal;
* los restantes podrán mantenerse como secundarios o relacionados;
* y no deberá duplicarse artificialmente el `ApunteContable` cuando todos correspondan al mismo hecho económico.

Los causantes podrán corresponder, cuando resulte aplicable, a conceptos como:

* `Acta`;
* `ActaPractica`;
* `ActaInstructor`;
* `AlumnoActaInstructor`;
* `ActaPracticaInstructor`;
* `Buque`;
* `Vehiculo`;
* `Remolque`;
* `Desplazamiento`;
* `Documento`;
* u otros conceptos funcionalmente relevantes.

**Dominio relacionado**

* `ApunteContable`;
* `ApunteCausante`;
* causante principal;
* trazabilidad económica;
* recursos;
* logística;
* Instructor.

**Reglas relacionadas**

* `RN-ECO-002`;
* `RN-ECO-012`.

**Observaciones**

La existencia de varios contextos relacionados con un mismo hecho económico no deberá provocar duplicidad contable.

**Desarrollo funcional:** CU-102 aplica al registro manual la principalidad y la atribución contextual de este requisito; CU-099 consulta el extracto y CU-100 valora la rentabilidad desde hechos atribuibles. Relacionar un movimiento con Desplazamiento, Vehiculo o Acta no multiplica su importe; la cantidad atribuible y el fundamento del reparto siguen DC-027. No se establece reparto igual o cien por cien a cada referencia. **Regla complementaria:** RN-ECO-002A para función clasificada y trazabilidad directa.

---

### 22.2.1. `RF-ECO-002A` — Clasificar las dimensiones variables de los hechos económicos mediante Tipo

**Requisito**

El sistema deberá permitir clasificar mediante `Tipo`, de forma independiente y extensible, las dimensiones económicas variables que lo requieran. Deberán contemplarse, cuando correspondan, la naturaleza y el concepto económico de `ApunteContable`, la función y el motivo de `ApunteCausante`, la forma de pago y el estado de validación de `Pago`, así como los Estados aplicables a `ObligacionEconomica` y `PagoObligacion`.

Las clasificaciones no deberán sustituir las referencias funcionales heterogéneas ni los hechos históricos que justifican un Estado vigente.

**Dominio relacionado**

* `Tipo`;
* `ApunteContable`;
* `ApunteCausante`;
* `Pago`;
* `ObligacionEconomica`;
* `PagoObligacion`.

**Reglas relacionadas:** RN-ECO-002 y RN-ECO-002A.

**Desarrollo funcional:** CU-102 conserva naturaleza y concepto del movimiento y función de cada causante como dimensiones distintas mediante Tipo. La clasificación no sustituye la identidad del elemento referenciado ni origina un nuevo hecho económico. El catálogo de valores permanece en DOM-004; este requisito no incorpora códigos o clases nuevos.

### 22.3. `RF-ECO-003` — Diferenciar precio del curso y tasa oficial

**Requisito**

El sistema deberá permitir mantener diferenciados:

* el precio establecido para participar en un Acta;
* y las tasas oficiales exigidas por una administración u organismo competente.

Una tasa oficial no deberá considerarse automáticamente ingreso de la Empresa o Centro cuando corresponda económicamente a una administración u organismo externo.

**Dominio relacionado**

* precio del curso;
* tasa oficial;
* `Acta`;
* `AlumnoActa`;
* `Empresa`;
* `Centro`;
* `Pago`.

**Reglas relacionadas**

* `RN-ECO-003`;
* `RN-ECO-004`.

**Observaciones**

La coexistencia de ambos importes en un mismo proceso no deberá eliminar su distinta naturaleza económica.

---

### 22.4. `RF-ECO-004` — Gestionar la aplicación de Pagos a ObligacionEconomica mediante PagoObligacion

**Requisito**

El sistema deberá permitir representar mediante `PagoObligacion` la aplicación total o parcial de un `Pago` a una `ObligacionEconomica`.

Un Pago podrá existir sin aplicación a una ObligacionEconomica cuando el recorrido económico real admitido permita registrarlo de forma independiente. Cuando exista aplicación, un Pago deberá poder aplicarse a una o varias obligaciones.

Una `ObligacionEconomica` deberá poder ser satisfecha mediante uno o varios Pagos.

Cuando corresponda deberá poder conservarse el importe aplicado por cada `PagoObligacion`.

Cuando una obligación admita Pagos parciales, la existencia de un Pago no deberá interpretarse automáticamente como satisfacción completa.

**Dominio relacionado**

* `Pago`;
* `PagoObligacion`;
* `ObligacionEconomica`;
* `AlumnoActa`;
* tasa oficial;
* precio del curso.

**Reglas relacionadas**

* `RN-ECO-005`;
* `RN-ECO-006`.

**Observaciones**

`Pago`, `ObligacionEconomica` y `PagoObligacion` deberán conservar responsabilidades diferenciadas.

---

### 22.5. `RF-ECO-005` — Determinar el Estado económico a partir de los hechos económicos

**Requisito**

El sistema deberá permitir determinar el Estado o situación económica correspondiente a partir del conjunto de hechos económicos aplicables.

La situación económica no deberá derivarse únicamente de la existencia de un Pago.

Deberán considerarse, cuando corresponda:

* `ObligacionEconomica`;
* `Pago`;
* `PagoObligacion`;
* ajustes;
* devoluciones;
* compensaciones;
* y demás hechos económicos relevantes.

La situación económica de un `AlumnoActa` deberá mantenerse diferenciada de su situación académica final.

La modificación de una dimensión no deberá implicar automáticamente la modificación de la otra salvo que una regla específica establezca una dependencia funcional.

Los hechos económicos que justifican el Estado deberán conservarse y no ser sustituidos por el Estado resultante.

**Dominio relacionado**

* `AlumnoActa`;
* Estado;
* Estado económico;
* situación académica final;
* `ObligacionEconomica`;
* `Pago`;
* `PagoObligacion`.

**Reglas relacionadas**

* `RN-ECO-006`;
* `RN-ECO-007`;
* `RN-ECO-008`;
* `RN-ALU-012`;
* `RN-AUD-001`.

**Observaciones**

Estado económico e histórico económico representan responsabilidades diferentes.

---

### 22.6. `RF-ECO-006` — Registrar ajustes económicos conservando sus antecedentes

**Requisito**

El sistema deberá permitir registrar:

* devoluciones;
* compensaciones;
* correcciones;
* y ajustes económicos

sin modificar retroactivamente los `ApunteContable` y demás hechos económicos históricos cuando resulte necesario conservar la trazabilidad.

Deberá poder determinarse qué hechos anteriores son:

* corregidos;
* compensados;
* ajustados;
* o afectados

por la nueva operación cuando dicha relación sea necesaria para interpretar el histórico económico.

**Dominio relacionado**

* ajuste económico;
* `ApunteContable`;
* `Pago`;
* `ObligacionEconomica`;
* histórico funcional;
* trazabilidad económica.

**Reglas relacionadas**

* `RN-ECO-008`;
* `RN-AUD-001`.

**Observaciones**

La corrección económica deberá producir un nuevo hecho cuando corresponda, no una reescritura del histórico.

---

### 22.7. `RF-ECO-007` — Gestionar las consecuencias económicas de un traslado entre Actas

**Requisito**

El sistema deberá permitir determinar y conservar las consecuencias económicas producidas por un `AlumnoActaTraslado` cuando el traslado modifique los hechos u obligaciones económicas aplicables.

Deberán poder registrarse, cuando correspondan:

* nuevas `ObligacionEconomica`;
* compensaciones;
* devoluciones;
* diferencias;
* ajustes;
* Pagos;
* `ApunteContable`;
* y `ApunteCausante`.

La nueva situación no deberá eliminar ni modificar retroactivamente la información económica correspondiente al `AlumnoActa` de origen.

**Dominio relacionado**

* `AlumnoActaTraslado`;
* `AlumnoActa`;
* `ObligacionEconomica`;
* `Pago`;
* `ApunteContable`;
* `ApunteCausante`;
* histórico funcional.

**Reglas relacionadas**

* `RN-ECO-009`;
* `RN-ALU-004`;
* `RN-ALU-005`;
* `RN-AUD-001`.

**Observaciones**

No todo traslado deberá producir necesariamente consecuencias económicas.

---

### 22.8. `RF-ECO-008` — Gestionar las consecuencias económicas de un cambio de titulación

**Requisito**

El sistema deberá permitir determinar y conservar las diferencias económicas aplicables cuando un cambio de titulación modifique las obligaciones correspondientes al `AlumnoActa` o al nuevo contexto formativo.

Las diferencias económicas correspondientes deberán reflejarse sin alterar retroactivamente los hechos económicos de la titulación anterior.

**Dominio relacionado**

* cambio de titulación;
* `AlumnoActa`;
* `Titulo`;
* `ObligacionEconomica`;
* `Pago`;
* `ApunteContable`;
* `ApunteCausante`;
* histórico funcional.

**Reglas relacionadas**

* `RN-ECO-010`;
* `RN-ALU-006`;
* `RN-ALU-007`;
* `RN-AUD-001`.

**Observaciones**

Cambio académico y consecuencia económica deberán mantenerse como hechos funcionales relacionados pero distintos.

---

### 22.9. `RF-ECO-009` — Conservar un Pago externo sin generar contabilidad interna artificial

**Requisito**

El sistema deberá permitir conservar un Pago realizado completamente fuera del Sistema cuando corresponda a una obligación satisfecha directamente ante:

* una administración;
* un organismo;
* u otro tercero.

Cuando corresponda deberá poder conservarse:

* el `Pago`;
* su referencia;
* o el `Documento` acreditativo.

No deberá generarse artificialmente un `ApunteContable` cuando el hecho no afecte al circuito económico interno del Sistema.

**Dominio relacionado**

* `Pago`;
* `Documento`;
* `ObligacionEconomica`;
* tasa oficial;
* `ApunteContable`;
* tercero.

**Reglas relacionadas**

* `RN-ECO-011`;
* `RN-ECO-001`;
* `RN-DOC-001`.

**Observaciones**

La ausencia de `ApunteContable` no deberá impedir acreditar posteriormente el Pago externo mediante la información conservada.

---

### 22.10. `RF-ECO-010` — Relacionar una retribución con la participación que la justifica

**Requisito**

El sistema deberá permitir relacionar una retribución a Instructor con la participación o trabajo concreto que la justifica.

La retribución deberá poder relacionarse con la participación o trabajo concreto que la justifica, incluyendo, cuando corresponda:

* `ActaInstructor`;
* `AlumnoActaInstructor`;
* `ActaPracticaInstructor`.

La existencia general de una Persona como Instructor o su relación con una Empresa no deberá implicar por sí sola derecho a una retribución concreta.

La consecuencia económica deberá mantenerse diferenciada de la participación funcional que la origina.

**Dominio relacionado**

* Instructor;
* `ActaInstructor`;
* `AlumnoActaInstructor`;
* `ActaPracticaInstructor`;
* `ApunteContable`;
* `ApunteCausante`.

**Reglas relacionadas**

* `RN-ECO-013`;
* `RN-INS-001`.

**Observaciones**

La participación pertenece al ámbito funcional correspondiente.

La retribución pertenece al ámbito económico.

---

### 22.11. `RF-ECO-011` — Registrar estimaciones económicas y sus revisiones para un Acta

**Requisito**

El sistema deberá permitir al Gestor autorizado registrar una primera estimación económica de un Acta o una nueva revisión, antes, durante o después de su realización cuando las reglas del ámbito permitan la actuación.

Deberá conservar alcance, escenario, criterio, partidas, supuestos, fuentes, condiciones efectivamente aplicadas, cobertura y límites, y el antecedente pertinente cuando sea una revisión. No se exigirá un antecedente a la primera estimación ni beneficio positivo como condición universal. Una cobertura limitada admisible se identificará como tal, sin aceptar como incertidumbre un dato imprescindible de identidad, autorización o integridad ausente o inválido.

Las revisiones deberán conservar identidad y procedencia suficientes sin sobrescribir versiones anteriores. Los parámetros configurables se obtendrán de Configuracion y se conservará lo efectivamente aplicado; un cambio posterior no reinterpretará automáticamente la estimación registrada. Una misma solicitud ya conservada no deberá generar otra versión por repetirse, y una revisión concurrente incompatible no se aceptará mediante sobrescritura silenciosa.

La estimación distinguirá lo previsto, lo realizado conocido y lo pendiente; no modificará hechos económicos realizados ni creará Pagos, obligaciones, aplicaciones o apuntes para completar sus datos. Registrar la estimación no decide realizar, continuar, cancelar, preparar o cerrar el Acta. La consulta de rentabilidad y la decisión del Gestor mantienen objetivos distintos.

El resultado deberá distinguir registro válido, recuperación de un resultado ya conservado, cancelación anterior al registro, impedimento, conflicto y conservación no verificable. No se anunciará una versión como disponible si falta una pieza imprescindible de su propio conjunto. Auditoria complementará la actuación sólo cuando corresponda; no sustituirá la conservación de versiones y su histórico funcional.

**Dominio relacionado**

Acta, Empresa, Configuracion, histórico funcional, estimación económica, escenario, partida prevista y revisión. Estos términos no crean nuevas clases o tablas por estar en el requisito. Los hechos económicos y fuentes referenciados conservan sus identidades y procedimientos propios.

**Reglas relacionadas**

RN-SEG-001 y RN-AUD-001/002; RN-ACT-009/010 aportan el contexto de decisión inicial sin convertirse en reglas generales del registro posterior. RF-CFG-001/002 y DC-002 concretan la resolución y conservación de la configuración pertinente.

**Observaciones y trazabilidad**

Necesidad confirmada en DC-027 §§13.13–13.14 y delimitada en el estudio de DC-027 §31; soporte de diseño en DC-027 §§13.24–13.25. Desarrollo funcional: CU-101 — Registrar una estimación económica de un Acta, con revisión formal/global registrada y fase vigente en su fuente; DA-100 dispone de contraste material cerrado. CU-009 conserva preparación/estimación inicial pertinente y CU-100 conserva consulta sin edición. No se incorpora importación, actualización programada o aprobación por tercero por este requisito.

---

## 23. Configuracion y clasificación — CFG


**Índice del área**

- [23.1. `RF-CFG-001` — Resolver la configuración efectiva dentro de los límites permitidos](#231-rf-cfg-001--resolver-la-configuración-efectiva-dentro-de-los-límites-permitidos)
- [23.2. `RF-CFG-002` — Conservar el efecto histórico de la configuración efectiva](#232-rf-cfg-002--conservar-el-efecto-histórico-de-la-configuración-efectiva)
- [23.3. `RF-CFG-003` — Gestionar clasificaciones extensibles mediante Tipo](#233-rf-cfg-003--gestionar-clasificaciones-extensibles-mediante-tipo)
- [23.4. `RF-CFG-004` — Resolver la disponibilidad de funcionalidades configurables para una Empresa](#234-rf-cfg-004--resolver-la-disponibilidad-de-funcionalidades-configurables-para-una-empresa)
- [23.5. `RF-CFG-005` — Resolver los Tipos válidos para un elemento asociado](#235-rf-cfg-005--resolver-los-tipos-válidos-para-un-elemento-asociado)
- [23.6. `RF-CFG-006` — Gestionar la política de extensión de las ramas de Tipo](#236-rf-cfg-006--gestionar-la-política-de-extensión-de-las-ramas-de-tipo)
- [23.7. `RF-CFG-007` — Provisionar y actualizar de forma segura el catálogo base de Tipo](#237-rf-cfg-007--provisionar-y-actualizar-de-forma-segura-el-catálogo-base-de-tipo)
- [23.8. `RF-CFG-008` — Administrar Tipo con controles acordes al impacto de la operación](#238-rf-cfg-008--administrar-tipo-con-controles-acordes-al-impacto-de-la-operación)
- [23.9. `RF-CFG-009` — Particularizar opciones de Tipo por Empresa cuando esté permitido](#239-rf-cfg-009--particularizar-opciones-de-tipo-por-empresa-cuando-esté-permitido)

### 23.1. `RF-CFG-001` — Resolver la configuración efectiva dentro de los límites permitidos

**Requisito**

El sistema deberá permitir resolver los valores configurables aplicables a una Empresa a partir de su única Configuracion asignada.

Cuando la Configuracion asignada sea la Configuracion general `1`, deberán utilizarse los valores definidos en ella.

Cuando la Configuracion asignada sea específica:

* deberán utilizarse prioritariamente los valores definidos en dicha Configuracion;
* y, para los valores no definidos, deberá consultarse la Configuracion general `1` como fallback.

La utilización de la Configuracion general `1` como fallback:

* no deberá interpretarse como una segunda Configuracion asignada a la Empresa;
* y no deberá originar una nueva Configuracion independiente.

El resultado de la resolución constituirá la configuración efectiva.

Los valores resultantes únicamente podrán modificar aquellos aspectos del dominio cuya variación esté permitida por:

* las reglas de negocio;
* la Normativa aplicable.

La Configuracion no deberá permitir:

* reducir requisitos mínimos;
* eliminar obligaciones;
* convertir requisitos obligatorios en opcionales;
* ni modificar aspectos cuya variación no esté permitida.

La resolución deberá constituir el punto común de uso de los ajustes configurables del proyecto, incluidos valores fijos, por defecto o variables y las elecciones configurables de precisión y cálculo. Deberá comprobar definición, clase de contenido, ámbito, condiciones de variación y suficiencia para el uso, sin copias editables independientes en cada proceso o interfaz. Los hechos de una actuación no pasan a ser parámetros generales por participar en un cálculo.

Deberán distinguirse ausencia, false y cero válidos. Un valor propio presente pero inválido o cuya particularización no esté permitida no se ignorará para simular ausencia y aplicar el fallback. Se conservará el origen pertinente; si un dato es imprescindible y no puede resolverse válidamente, se comunicará el impedimento, sin valor ficticio.

La lectura común no concede permiso de modificación. Se respetarán los valores fijos y las condiciones de edición, particularización y obligatoriedad definidas para cada ajuste, considerando el alcance de los perfiles compartidos. El detalle de parámetros y representación pertenece a DC-002 §§14.2–14.3.

La resolución común también abarcará modalidades de funcionamiento, ajustes económicos, particularidades de Empresa y opciones soportadas de presentación —colores, formas, disposición, detalle, idiomas y formatos—. Las preferencias de presentación no alterarán valores de negocio, obligatoriedad contextual ni autorización. Se reutilizarán los parámetros existentes cuando expresen el mismo uso. El alcance confirmado se desarrolla en DC-002 §14.2.2; los nuevos ajustes requieren contrato de catálogo, sin valores o porcentajes universales supuestos.

**Dominio relacionado**

* `Empresa`;
* `Configuracion`;
* Configuracion general;
* Configuracion específica;
* Configuracion asignada;
* configuración efectiva;
* precedencia;
* fallback;
* Normativa;
* requisito mínimo.

**Reglas relacionadas**

* `RN-CFG-001`;
* `RN-CFG-007`;
* `RN-ORG-003`;
* `RN-NOR-006`;
* `RN-NOR-007`.

**Observaciones**

`RF-ORG-002` determina qué Configuracion se encuentra asignada a la Empresa.

Este requisito determina cómo se resuelven los valores efectivos a partir de dicha asignación.

Los límites generales de adaptación deberán mantenerse coordinados con `RF-NOR-004`.

---

### 23.2. `RF-CFG-002` — Conservar el efecto histórico de la configuración efectiva

**Requisito**

El sistema deberá garantizar que, cuando valores procedentes de Configuracion hayan determinado las condiciones de un hecho histórico, los cambios posteriores de Configuracion no impidan conocer o interpretar qué valores resultaban aplicables cuando dicho hecho se produjo.

Deberá conservarse información suficiente para reconstruir la configuración efectiva relevante para el hecho histórico.

Esta conservación no deberá implicar necesariamente duplicar o versionar íntegramente la Configuracion cuando el mismo resultado pueda garantizarse mediante:

* valores materializados;
* o referencias necesarias.

Cuando influyan en un resultado, se conservarán los valores y condiciones efectivamente aplicados, su procedencia y revisión pertinentes, incluidas las elecciones configurables de cálculo. Los valores relacionados deberán corresponder a un conjunto coherente; una consulta histórica no se recalculará silenciosamente con la configuración actual. Esta conservación será independiente de que la Empresa utilice Auditoria.

**Dominio relacionado**

* `Configuracion`;
* configuración efectiva;
* histórico funcional;
* trazabilidad;
* `Acta`;
* `Empresa`.

**Reglas relacionadas**

* `RN-CFG-002`;
* `RN-AUD-001`;
* `RN-ORG-004`;
* `RN-ACT-003`.

**Observaciones**

Este requisito constituye una especialización de `RF-AUD-001`.

`RF-AUD-001` establece el principio histórico general.

`RF-CFG-002` concreta la obligación de poder reconstruir qué valores configurables resultaban efectivos.

---

### 23.3. `RF-CFG-003` — Gestionar clasificaciones extensibles mediante Tipo

**Requisito**

El sistema deberá utilizar `Tipo` cuando una diferencia entre valores o funciones corresponda realmente a una clasificación extensible y los valores clasificados no necesiten:

* identidad propia;
* relaciones propias;
* histórico propio;
* comportamiento funcional propio;
* ni otras responsabilidades que justifiquen un concepto independiente.

La utilización de `Tipo` deberá responder a una necesidad real de clasificación.

No deberá utilizarse únicamente porque:

* un valor pueda variar;
* pueda configurarse;
* o resulte conveniente evitar la creación de otro concepto.

Cuando una clasificación necesite organización jerárquica deberá utilizarse la jerarquía autorreferenciada de `Tipo`.

La jerarquía:

* no deberá requerir `Grupo`;
* no deberá requerir `Subgrupo`;
* y no deberá imponer un número fijo de niveles.

Las clasificaciones extensibles deberán permitir incorporar nuevos valores sin modificar la estructura conceptual del dominio cuando dichos valores pertenezcan legítimamente a la clasificación existente.

La incorporación autorizada de nuevas hojas o distinciones en una clasificación existente deberá poder realizarse mediante datos de catálogo, sin modificar código de aplicación para añadir cada opción. Los elementos asociados deberán incluir las nuevas opciones en sus selecciones futuras cuando cumplan las reglas aplicables, sin depender de listas cerradas de valores programadas para cada campo. Esta capacidad de adaptación constituye una responsabilidad fundamental de Tipo.

Cuando aparezca un concepto que necesite:

* identidad;
* relaciones;
* histórico;
* comportamiento;
* o responsabilidades propias,

no deberá resolverse artificialmente incorporándolo como un nuevo valor de `Tipo`.

**Dominio relacionado**

* `Tipo`;
* clasificación;
* jerarquía de `Tipo`;
* extensibilidad.

**Reglas relacionadas**

* `RN-CFG-003`;
* `RN-CFG-004`;
* `RN-CFG-005`;
* `RN-CFG-006`.

**Observaciones**

`Tipo` constituye el mecanismo central de clasificación del dominio.

No constituye un sustituto general de los conceptos de dominio.

---

### 23.4. `RF-CFG-004` — Resolver la disponibilidad de funcionalidades configurables para una Empresa

**Requisito**

El sistema deberá permitir determinar si una funcionalidad expresamente definida como configurable se encuentra habilitada o deshabilitada para una Empresa a partir de su configuración efectiva.

La disponibilidad deberá resolverse utilizando:

* la Configuracion asignada a la Empresa;
* los valores definidos expresamente en dicha Configuracion;
* y, cuando la Configuracion sea específica y no defina el valor correspondiente, la Configuracion general `1` conforme a la regla de fallback.

Cuando una funcionalidad configurable se encuentre deshabilitada, el sistema deberá impedir o no ofrecer las operaciones pertenecientes exclusivamente a dicha funcionalidad para la Empresa correspondiente.

La deshabilitación no deberá:

* considerar satisfechas obligaciones relacionadas;
* eliminar información histórica;
* modificar hechos previamente registrados;
* impedir conservar hechos externos que sigan siendo funcionalmente relevantes;
* ni afectar a otras funcionalidades que continúen siendo aplicables.

La Configuracion no deberá permitir deshabilitar funcionalidades necesarias para cumplir requisitos mínimos, Normativa u otras obligaciones no configurables.

Cada ámbito funcional deberá determinar expresamente si admite habilitación o deshabilitación mediante Configuracion.

La decisión deberá comprobarse tanto al ofrecer como al ejecutar operaciones, tareas o integraciones del ámbito. Un valor efectivo false no se sustituirá por true de la general. Habilitar una función no concederá permisos ni habilitará capacidades aún inexistentes. Un cambio de perfil compartido deberá considerar las Empresas afectadas; deshabilitar no cancelará por sí solo actuaciones en curso ni resolverá dependencias sin las reglas del ámbito.

Auditoria es una funcionalidad cuya operativa opcional puede no utilizarse desde el inicio de una Empresa, bajo decisión del Administrador del Sistema y conforme a las obligaciones aplicables. No se generarán Auditorias ficticias durante ese periodo. Si ya estaba efectiva, su retirada respetará RF-AUD-007 y las reglas de solicitud, periodo y refrendo; no se eludirán cambiando un valor o perfil. El histórico funcional y la consulta autorizada de registros anteriores se conservarán diferenciados de generar nuevas Auditorias.

El sistema deberá componer pantallas, componentes, campos, acciones, archivos y salidas generadas, y conjuntos de datos ordinarios según los ámbitos y modalidades efectivos de la Empresa. Las partes no utilizadas quedarán fuera de esa operativa. La misma decisión se aplicará al validar y conservar altas o modificaciones: no se exigirá un campo, relación o registro requerido exclusivamente por un ámbito deshabilitado o una modalidad no utilizada. No se suplirá su ausencia con un dato ficticio.

Cuando el dato sea aplicable, deberán satisfacerse sus condiciones y obligatoriedad. La definición del modelo de datos admitirá las ausencias contextuales legítimas, sin convertirlas en una relajación universal de la identidad o integridad de los registros existentes. La elección por Empresa no ejecutará una migración ni eliminará información histórica. Una activación posterior comprobará las nuevas actuaciones pertinentes sin invalidar retroactivamente registros antes válidos.

Para ofrecer o admitir una actuación ordinaria deberán cumplirse conjuntamente disponibilidad de la función para la Empresa, modalidad aplicable, autorización efectiva mediante Roles/Permisos y condiciones de la operación. La existencia de un permiso no activa una función deshabilitada y su activación no concede permisos. No se duplica en Configuracion la gestión de concesiones.

Control de Buques, contabilidad/control económico, modalidad de resultados, atención individual de Instructor, IVA, gastos fijos e imputación porcentual y registro voluntario del gasto de combustible de Desplazamientos, sin control de consumo, quedan identificados como usos configurables por decisión del responsable. El contrato, efectos y dependencias de esos usos y de la presentación están centralizados en DC-002 §14.2.2; los valores concretos se definen por parámetro, sin deducir fórmulas, tipos de IVA o porcentajes de la mera habilitación.

**Dominio relacionado**

* `Empresa`;
* `Configuracion`;
* configuración efectiva;
* funcionalidad configurable;
* habilitación funcional;
* histórico funcional.

**Reglas relacionadas**

* `RN-CFG-001`;
* `RN-CFG-002`;
* `RN-CFG-007`;
* `RN-CFG-008`;
* `RN-ORG-003`;
* `RN-ORG-004`.

**Observaciones**

Este requisito establece el mecanismo común; los ámbitos expresamente confirmados y sus condiciones se documentan en DC-002 §14.2.2. Auditoria no es su único ámbito de aplicación.

Cada área funcional deberá indicar expresamente si puede habilitarse o deshabilitarse mediante Configuracion y cuáles son las consecuencias de dicha decisión.

---

### 23.5. `RF-CFG-005` — Resolver los Tipos válidos para un elemento asociado

**Requisito**

El sistema deberá permitir determinar qué nodos `Tipo` son válidos para cada elemento asociado cuando la clasificación aplicable requiera restricciones contextuales.

La resolución deberá poder considerar, según corresponda:

* rama o ancestro permitido;
* profundidad o profundidades admisibles;
* subconjunto permitido;
* posibilidad de utilizar nodos con descendientes;
* disponibilidad del nodo;
* y reglas específicas del elemento asociado.

Cada elemento asociado deberá disponer de una definición documentada que identifique la clasificación general y su significado, la rama o anclaje utilizado, los conceptos, relaciones, campos u operaciones afectados y las opciones iniciales. Deberán distinguirse los nodos de agrupación de las hojas seleccionables; otros nodos con descendientes solo podrán seleccionarse cuando se admita expresamente en ese contexto.

Las denominaciones y descripciones deberán explicar el ámbito y significado de las ramas y opciones sin exigir conocer códigos auxiliares. La selección futura deberá resolverse desde el catálogo y las reglas declaradas, incorporando extensiones legítimas disponibles y conservando la interpretación de valores históricos.

La mera existencia o actividad de un nodo en el catálogo no deberá convertirlo automáticamente en una opción válida para todos los elementos asociados. Las ramas, agrupadores y grupos superiores de referencia no deberán quedar ligados a códigos o posiciones históricas inmutables. Cuando el uso sea configurable, deberán resolverse desde Configuracion efectiva para la Empresa y el contexto, con valores iniciales suficientes y adaptación compatible con la responsabilidad del elemento asociado y el histórico.

La resolución deberá distinguir grupos superiores, anclaje y valores admitidos según función contextual del nodo, mediante relaciones padre–hijo y Configuracion efectiva. No deducirá jerarquía o función por longitud o prefijos del codigo. Un agrupador sin hijos no se ofrecerá automáticamente como valor final. Deberá poder resolver selección de valores finales, agrupaciones o modo mixto cuando el uso lo requiera expresamente, sin regla global de seleccionabilidad.

La resolución deberá comprobar coherencia de la jerarquía y suficiencia esencial del anclaje, función y modo. No deberá sustituir información desconocida por una oferta de todo el catálogo ni aplicar un fallback como reparación no sustentada de una contradicción. En selección de agrupaciones o mixta ofrecerá únicamente los nodos admitidos para ese uso; no hará seleccionable el anclaje o un agrupador vacío para todos los contextos.

**Dominio relacionado**

* `Tipo`;
* elemento asociado de `Tipo`;
* rama;
* jerarquía;
* selección contextual.

**Reglas relacionadas**

* `RN-CFG-003`;
* `RN-CFG-004`;
* `RN-CFG-009`.

**Observaciones**

Este requisito no presupone un atributo global `seleccionable`. La validez podrá variar entre elementos asociados para un mismo nodo. Su representación lógica vigente está definida en DC-031, mediante UsoTipo, SeleccionTipoConfiguracion y ReglaSeleccionTipo. Se reutilizan ese contrato y su resolución por uso/perfil, sin guardar el conjunto de reglas como un valor de texto arbitrario en ValorConfiguracion ni duplicar el árbol maestro.

---

### 23.6. `RF-CFG-006` — Gestionar la política de extensión de las ramas de Tipo

**Requisito**

El sistema deberá permitir aplicar a cada rama de `Tipo` la política de extensión que corresponda a su responsabilidad funcional.

Cuando resulte necesario deberá poder distinguirse si una rama o conjunto de nodos es:

* estructural o troncal;
* estándar ampliable;
* extensible por instalación;
* particularizable por Empresa;
* alimentado por fuente externa o normativa;
* o restringido por el elemento asociado.

La extensibilidad general de `Tipo` no deberá implicar que todas las ramas permitan las mismas operaciones ni el mismo grado de personalización.

**Dominio relacionado**

* `Tipo`;
* rama;
* catálogo;
* extensibilidad;
* Empresa;
* Normativa.

**Reglas relacionadas**

* `RN-CFG-005`;
* `RN-CFG-010`;
* `RN-CFG-014`.

---

### 23.7. `RF-CFG-007` — Provisionar y actualizar de forma segura el catálogo base de Tipo

**Requisito**

El sistema deberá disponer de una definición reproducible del catálogo base de `Tipo` requerido por los elementos asociados activos y permitir su provisión en una instalación.

Las actualizaciones posteriores deberán poder incorporar cambios del catálogo base sin:

* duplicar nodos estándar ya existentes;
* destruir extensiones válidas;
* perder identidad de nodos utilizados como referencia;
* ni reinterpretar hechos históricos.

El catálogo base vigente deberá derivarse de las necesidades actuales del dominio y no de la copia automática de taxonomías históricas. Deberá incorporar un conjunto prefijado de opciones y agrupaciones que permita utilizar el proyecto prácticamente desde el primer día. El histórico es la base de contenido preparada por el responsable; sus códigos y agrupaciones son iniciales y adaptables, no reglas fijas. La Empresa podrá ajustar lo que utilice o precise, sin definir todo el catálogo desde cero. La configuración de funcionalidades utilizadas y ramas de uso no se confunde con la mera provisión del catálogo.

Su definición documental deberá diferenciar las clasificaciones generales, sus ramas de uso, elementos asociados y campos afectados, agrupadores, opciones iniciales con descripción funcional, restricciones de selección y condiciones de ampliación sin cambios de código para nuevas opciones legítimas. El catálogo inicial deberá permitir posteriores extensiones dentro de esos contratos.

El catálogo deberá poder evolucionar incluso después de crear la tabla Tipo y comenzar a utilizarla. Incorporar, reorganizar o recodificar sus valores no deberá exigir tratar el conjunto inicial como enumeración cerrada de aplicación. Se conservarán las correspondencias, configuraciones y referencias necesarias para interpretar los hechos previos; una nueva opción no crea por sí sola funcionalidad o comportamiento nuevo. DOM-004 proporciona la propuesta documental inicial, sometida a revisión y a posteriores cambios.

**Dominio relacionado**

* `Tipo`;
* catálogo base;
* rama;
* instalación;
* identidad estable;
* actualización;
* histórico funcional.

**Reglas relacionadas**

* `RN-CFG-011`;
* `RN-CFG-012`;
* `RN-AUD-001`.

**Observaciones**

Este requisito expresa la capacidad funcional. El mecanismo técnico de semillas, migraciones, importación o sincronización se decidirá en fases de diseño e implementación.

---

### 23.8. `RF-CFG-008` — Administrar Tipo con controles acordes al impacto de la operación

**Requisito**

El sistema deberá permitir administrar los nodos `Tipo` únicamente mediante operaciones compatibles con la política de su rama, su origen, protección y utilización histórica.

Las operaciones de crear, renombrar, reordenar, activar o desactivar, mover, cambiar código y eliminar deberán poder aplicar controles diferentes cuando su impacto funcional sea distinto.

El sistema deberá impedir actuaciones que:

* rompan referencias necesarias;
* sustituyan silenciosamente el significado de un nodo ya utilizado;
* modifiquen de forma no permitida una rama protegida;
* o hagan imposible interpretar hechos históricos.

**Dominio relacionado**

* `Tipo`;
* administración de catálogo;
* origen;
* protección;
* editabilidad;
* histórico funcional.

**Reglas relacionadas**

* `RN-CFG-012`;
* `RN-CFG-013`;
* `RN-CFG-014`;
* `RN-AUD-001`;
* `RN-AUD-002`.

**Observaciones**

La procedencia y los límites de actuación disponen de representación lógica vigente en DC-031, mediante ProcedenciaTipo, PoliticaTipo y ReglaPoliticaTipo, diferenciadas del perfil de Tipo de DC-016. No se añaden banderas universales de protección o seleccionabilidad a Tipo por este requisito. El mapeo físico, las garantías históricas y los controles ejecutables mantienen sus fases responsables antes de operaciones reales.

---

### 23.9. `RF-CFG-009` — Particularizar opciones de Tipo por Empresa cuando esté permitido

**Requisito**

El sistema deberá permitir que la Empresa adapte las opciones, agrupadores y ramas del catálogo inicial a sus necesidades. La configuración efectiva deberá poder intervenir en disponibilidad, restricción, prioridad o propuesta de opciones y en la rama, agrupador o grupo superior utilizados por un elemento asociado cuando su uso sea configurable.

El catálogo documental deberá proporcionar valores iniciales utilizables y explicar su adaptación. La adaptación no dependerá de considerar inmutables los códigos, nombres o posiciones históricos ni de prohibirla por pertenencia a una familia completa. Los límites concretos se justificarán por responsabilidad funcional, obligación aplicable, fuente externa o conservación de referencias y significado.

La particularización no duplicará innecesariamente el árbol maestro, cambiará silenciosamente identidades comunes, reducirá obligaciones aplicables ni reinterpretará hechos históricos. La modificación, movimiento, recodificación o retirada de nodos conservarán los controles de administración de RF-CFG-008; una selección configurable de opciones o anclajes no ejecuta esas operaciones por sí sola.

La Empresa deberá poder expresar mediante Configuracion qué funcionalidades utiliza y cuáles mantiene deshabilitadas en los ámbitos configurables. Proveer Tipo, habilitar funcionalidad y autorizar Usuario seguirán siendo responsabilidades distintas. No se crea aquí un catálogo físico de indicadores por CU ni comportamiento nuevo por añadir una hoja.

**Dominio relacionado**

* `Tipo`;
* `Empresa`;
* `Configuracion`;
* configuración efectiva;
* rama;
* particularización.

**Reglas relacionadas**

* `RN-CFG-001`;
* `RN-CFG-002`;
* `RN-CFG-007`;
* `RN-CFG-010`;
* `RN-CFG-015`.

**Observaciones**

La política de cada rama determinará si esta capacidad resulta aplicable.

---

## 24. Seguridad y autorización — SEG


**Índice del área**

- [24.1. `RF-SEG-001` — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol](#241-rf-seg-001--determinar-la-autorización-efectiva-mediante-usuariorol-y-permisorol)
- [24.2. `RF-SEG-002` — Conservar la trazabilidad de cambios de seguridad](#242-rf-seg-002--conservar-la-trazabilidad-de-cambios-de-seguridad)
- [24.3. `RF-SEG-003` — Autenticar Usuario](#243-rf-seg-003--autenticar-usuario)
- [24.4. `RF-SEG-004` — Cerrar sesión de Usuario](#244-rf-seg-004--cerrar-sesión-de-usuario)
- [24.5. `RF-SEG-005` — Recuperar credenciales](#245-rf-seg-005--recuperar-credenciales)
- [24.6. `RF-SEG-006` — Cambiar credenciales](#246-rf-seg-006--cambiar-credenciales)
- [24.7. `RF-SEG-007` — Restablecer administrativamente credenciales](#247-rf-seg-007--restablecer-administrativamente-credenciales)

### 24.1. `RF-SEG-001` — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol

**Requisito**

El sistema deberá permitir determinar la autorización efectiva de un Usuario para realizar una operación protegida a partir de los Roles y Permisos que resulten válidamente aplicables.

La existencia de un Usuario no deberá implicar por sí sola autorización para realizar cualquier operación.

La asignación de un Rol a un Usuario deberá representarse mediante `UsuarioRol`.

Todo Usuario deberá disponer de al menos un Rol aplicable.

Configuracion deberá indicar un Rol por defecto, existente y apto para proporcionar el acceso previsto para ese Rol. Al crear un Usuario se le asignará efectivamente ese Rol mediante UsuarioRol, con Estado activo y ámbito y vigencia aplicables; no habrá una fase funcional estable de Usuario creado sin Rol. Posteriormente, el Administrador del Sistema podrá conceder otros Roles bajo autorización específica. Conceder otro Rol no suprime automáticamente la asignación por defecto.

Al dar de baja una asignación deberá quedar garantizado el Rol por defecto activo y aplicable indicado en Configuracion. Se conservará su asignación válida existente o se establecerá efectivamente cuando sea necesario antes de que la baja pudiera dejar al Usuario sin esa cobertura. Si la asignación que se pretende retirar es precisamente la asignación por defecto y no queda otra asignación por defecto válida conforme a la Configuracion aplicable, la baja no podrá completarse dejando al Usuario sin dicha cobertura. No basta con conocer el valor configurado, contar una relación histórica o futura, ni presumir una asignación que no se haya conservado.

El valor de Configuracion identifica el Rol por defecto; las capacidades efectivas siguen derivándose de UsuarioRol → Rol → PermisoRol → Permiso, con Estado, ámbito y vigencia aplicables. Configuracion no concede permisos directamente. Si falta el valor, es ambiguo, el Rol no es válido o no puede garantizarse la asignación por defecto efectiva, no se comunicará alta de Usuario o baja completa dejando incumplida la regla. No se inventará un Rol ni un conjunto universal de Permisos para resolverlo. La asignación del Rol por defecto no garantiza por sí sola autenticación ni acceso irrestricto: siguen siendo exigibles credenciales, Estado del Usuario, autorización, habilitación y reglas de cada operación.

La configuración aplicable se resolverá conforme a las reglas generales vigentes de Configuracion, incluida su precedencia cuando corresponda, sin presumir ámbitos globales o pertenencia a todas las Empresas. Cambiar el Rol por defecto configurado no reescribe automáticamente asignaciones o autorizaciones históricas ni ejecuta una migración masiva de Usuarios. Su mantenimiento deberá preservar la garantía de la asignación por defecto; la forma técnica de representación y de aplicación coordinada queda para su fase responsable.

Un Usuario podrá disponer de varios Roles cuando necesite combinar diferentes conjuntos de capacidades.

`UsuarioRol` deberá poder conservar, cuando resulte necesario:

* Estado;
* Fechas funcionales;
* ámbito;
* origen;
* Usuario asignador;
* y demás información necesaria para interpretar la asignación.

La asignación de un Permiso a un Rol deberá representarse mediante `PermisoRol`.

`PermisoRol` deberá poder conservar, cuando corresponda:

* Usuario asignador;
* Fechas funcionales;
* Estado;
* ámbito;
* origen;
* y demás información necesaria.

No deberá existir duplicidad funcional del mismo Permiso dentro del mismo Rol cuando represente la misma asignación y ámbito.

La autorización efectiva deberá derivarse únicamente de:

* `UsuarioRol` aplicables;
* Roles correspondientes;
* `PermisoRol` aplicables;
* Permisos correspondientes;
* ámbito;
* vigencia;
* Estado;
* y demás condiciones de seguridad aplicables.

La existencia de autorización para intentar una operación no deberá implicar que la operación sea funcionalmente válida dentro del dominio.

`Rol` deberá utilizarse exclusivamente para autorización y seguridad.

Las funciones académicas, profesionales, organizativas o contextuales deberán representarse mediante:

* conceptos del dominio;
* relaciones;
* o clasificaciones mediante `Tipo`

cuando corresponda.

**Dominio relacionado**

* `Usuario`;
* `Rol`;
* `Permiso`;
* `UsuarioRol`;
* `PermisoRol`;
* autorización efectiva;
* Estado;
* `Fecha`;
* ámbito;
* Usuario asignador;
* `Tipo`.

**Reglas relacionadas**

* `RN-SEG-001`;
* `RN-SEG-002`;
* `RN-SEG-003`;
* `RN-SEG-004`.

**Observaciones**

Deberá mantenerse expresamente la diferencia entre:

* autorización;
* y validez funcional de la operación.

Un Permiso indica que el Usuario está autorizado para intentar realizar una operación.

Las reglas de negocio determinan si dicha operación resulta válida en el contexto funcional concreto.

---

### 24.2. `RF-SEG-002` — Conservar la trazabilidad de cambios de seguridad

**Requisito**

El sistema deberá permitir conservar la trazabilidad necesaria cuando se produzcan cambios sobre las asignaciones de seguridad que puedan afectar a la autorización del sistema.

La trazabilidad deberá aplicarse, cuando corresponda, a:

* asignación de `UsuarioRol`;
* modificación de `UsuarioRol`;
* baja de `UsuarioRol`;
* reactivación de `UsuarioRol`;
* asignación de `PermisoRol`;
* modificación de `PermisoRol`;
* baja de `PermisoRol`;
* reactivación de `PermisoRol`.

Cuando la actuación sea realizada mediante una cuenta de Usuario deberá poder identificarse al Usuario actor.

Cuando proceda, la trazabilidad deberá apoyarse en los mecanismos generales de `Auditoria`.

**Dominio relacionado**

* `UsuarioRol`;
* `PermisoRol`;
* `Auditoria`;
* `Usuario`;
* Usuario actor;
* acción auditable;
* seguridad.

**Reglas relacionadas**

* `RN-SEG-005`;
* `RN-AUD-003`;
* `RN-AUD-004`.

**Observaciones**

Este requisito determina qué cambios de seguridad necesitan trazabilidad.

`RF-AUD-002` determina la estructura general utilizada para registrar acciones auditables.

---

### 24.3. `RF-SEG-003` — Autenticar Usuario

**Requisito**

El Sistema deberá permitir autenticar una identidad `Usuario` mediante un mecanismo de autenticación admitido y establecer un contexto de acceso autenticado únicamente cuando las condiciones aplicables resulten satisfechas y pueda conservarse la trazabilidad obligatoria del intento de acceso.

La autenticación deberá permitir:

* identificar la cuenta de Usuario correspondiente;
* comprobar las credenciales o evidencias requeridas por el mecanismo de autenticación utilizado;
* aplicar las condiciones funcionales de autenticación vigentes;
* determinar de forma inequívoca si la autenticación resulta satisfactoria;
* establecer un contexto autenticado únicamente cuando el Resultado sea satisfactorio;
* conservar la trazabilidad obligatoria correspondiente al intento de autenticación;
* completar el acceso únicamente cuando dicha trazabilidad haya podido conservarse;
* y denegar el establecimiento o mantenimiento como válido del contexto autenticado cuando la identidad no pueda acreditarse suficientemente o no pueda garantizarse la trazabilidad obligatoria.

La autenticación deberá mantenerse diferenciada de la autorización efectiva.

Una autenticación satisfactoria no deberá conceder automáticamente autorización para realizar cualquier operación protegida.

La autorización posterior deberá determinarse mediante los mecanismos definidos por `RF-SEG-001`.

La asociación del Usuario con Persona no deberá constituir una condición universal para autenticarse.

El requisito no determina:

* mecanismos criptográficos;
* algoritmos de contraseña;
* protocolos;
* tokens;
* cookies;
* sesiones HTTP;
* proveedores de identidad;
* mecanismo técnico de `Auditoria`;
* mecanismo alternativo de diagnóstico;
* número de repeticiones necesario para considerar persistente una incidencia;
* ni demás decisiones técnicas de implementación.

Los resultados relevantes de autenticación deberán hacerse trazables conforme a `RN-SEG-007`.

Cuando el mecanismo obligatorio de trazabilidad no pueda registrar el intento de autenticación:

* el acceso no deberá considerarse completado;
* no deberá establecerse o mantenerse como válido el contexto autenticado derivado de dicho intento;
* el Usuario deberá ser informado de que no ha sido posible completar el acceso;
* y la situación deberá tratarse como una incidencia del Sistema.

La imposibilidad de conservar la trazabilidad obligatoria no deberá reinterpretarse como un fallo ordinario de identidad o credenciales.

Cuando un fallo del Sistema impida:

* determinar de forma fiable el Resultado de autenticación;
* establecer de forma segura el contexto autenticado;
* o conservar la trazabilidad obligatoria del intento,

no deberá completarse el acceso.

El Usuario deberá ser informado sin exponer innecesariamente información técnica interna.

Cuando una incidencia requiera intervención técnica o administrativa deberá originarse la necesidad de comunicación correspondiente conforme a `RN-SEG-008` y al proceso general de comunicaciones.

Cuando una incidencia se repita o persista hasta impedir el uso normal del Sistema, deberá originarse una comunicación dirigida, como mínimo, a:

* `Gestor`;
* y `Administrador del Sistema`.

La determinación de:

* umbrales;
* intervalos temporales;
* mecanismos de agrupación;
* canales;
* prioridades;
* y mecanismos técnicos de detección

queda fuera de este requisito mientras no exista una decisión específica que los defina.

Cuando la autenticación no resulte satisfactoria por una causa relacionada con:

* identidad;
* credenciales;
* o condiciones funcionales de acceso,

el Sistema deberá informar al actor mediante un mensaje genérico que no revele innecesariamente la existencia o validez de una cuenta concreta.

El motivo real deberá poder conservarse internamente cuando resulte necesario para:

* trazabilidad;
* seguridad;
* auditoría;
* diagnóstico;
* análisis de incidencias;
* o detección de comportamientos anómalos.

Cuando falle precisamente el mecanismo ordinario utilizado para conservar la trazabilidad, el diagnóstico de dicha incidencia no deberá depender exclusivamente de que ese mismo mecanismo pueda registrar su propio fallo.

La arquitectura o el diseño deberán permitir posteriormente definir una capacidad suficientemente independiente para detectar o conservar, cuando resulte posible, la existencia de dicha incidencia.

**Dominio relacionado**

* `Usuario`;
* identidad de acceso;
* autenticación;
* credenciales;
* contexto autenticado;
* `Auditoria`;
* incidencia;
* `Notificacion`;
* `Gestor`;
* `Administrador del Sistema`;
* Resultado;
* Estado cuando resulte aplicable.

**Reglas relacionadas**

* `RN-SEG-006`;
* `RN-SEG-007`;
* `RN-SEG-008`;
* `RN-SEG-009`;
* `RN-AUD-003`;
* `RN-AUD-009`.

**Observaciones**

Deberán mantenerse expresamente diferenciados:

* autenticación no satisfactoria;
* fallo técnico del Sistema;
* fallo de trazabilidad obligatoria;
* e incidencia persistente o repetida.

La autenticación podrá resultar satisfactoria desde el punto de vista de identidad y credenciales sin que el inicio de sesión pueda considerarse completado.

Cuando no pueda garantizarse la trazabilidad obligatoria:

**autenticación satisfactoria ≠ acceso completado**

El acceso solo deberá considerarse completado cuando pueda establecerse de forma válida el contexto autenticado y conservarse la trazabilidad obligatoria correspondiente.

---

### 24.4. `RF-SEG-004` — Cerrar sesión de Usuario

**Requisito**

El Sistema deberá permitir que un `Usuario` autenticado finalice de forma controlada su contexto de acceso autenticado.

El cierre de sesión deberá permitir:

* solicitar la finalización del contexto autenticado;
* detectar, cuando resulte funcionalmente posible, la existencia de operaciones en curso o cambios pendientes que puedan verse afectados;
* advertir al Usuario cuando el cierre voluntario pueda provocar pérdida de información, incoherencia o interrupción de una actuación pendiente;
* permitir que la operación funcional responsable determine el tratamiento aplicable a sus cambios o actuaciones pendientes;
* finalizar el contexto autenticado cuando proceda;
* impedir la utilización posterior del contexto finalizado como sesión válida;
* y conservar la trazabilidad del cierre conforme a las reglas aplicables.

Cuando el cierre se produzca por un fallo o causa no voluntaria, el Sistema deberá:

* impedir que permanezca válido un contexto de acceso que ya no pueda mantenerse de forma segura;
* informar al Usuario cuando resulte posible;
* conservar la causa y trazabilidad disponibles;
* y originar la comunicación correspondiente cuando la incidencia requiera intervención administrativa o técnica.

El requisito no determina:

* sesiones HTTP;
* cookies;
* tokens;
* invalidación técnica concreta de credenciales;
* mecanismos de almacenamiento temporal;
* comportamiento técnico del navegador o cliente;
* ni otras decisiones de implementación.

**Dominio relacionado**

* `Usuario`;
* contexto autenticado;
* cierre de sesión;
* operaciones en curso;
* cambios pendientes;
* `Auditoria`;
* Resultado cuando corresponda.

**Reglas relacionadas**

* `RN-SEG-010`;
* `RN-SEG-007`;
* `RN-SEG-008`;
* `RN-AUD-003`.

**Observaciones**

Cerrar sesión finaliza el contexto autenticado.

No equivale automáticamente a:

* guardar;
* confirmar;
* cancelar;
* revertir;
* abandonar;
* ni finalizar

las operaciones funcionales que estuvieran en curso.

---

### 24.5. `RF-SEG-005` — Recuperar credenciales

**Requisito**

El Sistema deberá permitir que un actor que no pueda utilizar normalmente las credenciales o evidencias requeridas para autenticarse pueda iniciar un procedimiento controlado para recuperar su capacidad de autenticación.

La recuperación deberá permitir:

- identificar el acceso cuya capacidad de autenticación pretende recuperarse sin revelar innecesariamente información sobre la existencia o situación de otros `Usuario`;
- determinar el mecanismo de recuperación que resulte aplicable;
- obtener evidencia suficiente de que el actor está legitimado para recuperar la capacidad de autenticación correspondiente;
- impedir la recuperación cuando dicha legitimidad no pueda determinarse de forma suficientemente fiable;
- permitir establecer, sustituir o habilitar las credenciales o evidencias necesarias conforme al mecanismo de autenticación aplicable;
- conservar la trazabilidad exigida sobre los intentos y Resultados relevantes;
- comunicar al actor un Resultado adecuado sin exponer innecesariamente información de seguridad;
- y tratar como incidencia los fallos del Sistema que impidan determinar de forma fiable si la recuperación puede completarse de manera segura.

La recuperación satisfactoria deberá restablecer la capacidad necesaria para que el `Usuario` pueda volver a autenticarse mediante el mecanismo correspondiente.

No deberá implicar automáticamente:

- el establecimiento de un contexto autenticado;
- la revelación de las credenciales anteriores;
- el conocimiento de una contraseña anterior;
- la existencia obligatoria de una contraseña;
- la utilización obligatoria de correo electrónico;
- la utilización obligatoria de teléfono, SMS u otro canal concreto;
- la existencia de una `Persona` asociada al `Usuario`;
- la modificación de Roles o Permisos;
- la modificación de `UsuarioRol` o `PermisoRol`;
- el desbloqueo, rehabilitación o cambio del Estado funcional del `Usuario`;
- ni la concesión de autorización para operaciones protegidas.

Cuando las condiciones necesarias para completar de forma segura la recuperación no se encuentren disponibles, incluido un escenario sin conectividad cuando el mecanismo aplicable la requiera, el Sistema no deberá declarar la recuperación como satisfactoria.

La actuación podrá quedar pendiente o requerir otro procedimiento permitido por las reglas vigentes, sin degradar las condiciones de seguridad para permitir artificialmente su finalización.

El restablecimiento de las credenciales de otro `Usuario` por parte del `Administrador del Sistema` constituye una capacidad administrativa diferenciada y no forma parte del flujo principal de recuperación autónoma definido por este requisito.

La existencia de dicha capacidad administrativa no deberá permitir:

- conocer o revelar la credencial anterior;
- actuar bajo las capacidades ordinarias de `Gestor`;
- ni eludir las condiciones de autorización y trazabilidad correspondientes.

Una misma persona que disponga de capacidades de `Gestor` y de `Administrador del Sistema` deberá actuar bajo el contexto de autorización de `Administrador del Sistema` para realizar un restablecimiento administrativo de credenciales.

**Prioridad**

Pendiente de priorización.

**Fuentes**

- `DOM-000`;
- `DOM-001`;
- `DOM-002`;
- `DOM-003`;
- `ARQ-000`;
- `CU-000`;
- `CU-001`;
- decisiones funcionales consolidadas sobre autenticación, seguridad y separación entre recuperación y cambio de credenciales.

**Reglas relacionadas**

- `RN-SEG-006`;
- `RN-SEG-007`;
- `RN-SEG-008`;
- `RN-SEG-009`;
- `RN-SEG-011 — Recuperación de credenciales`.

**Observaciones**

Este requisito mantiene expresamente diferenciados:

**recuperar credenciales**

**autenticarse**

**cambiar credenciales**

**restablecer administrativamente las credenciales de otro Usuario**

**modificar el Estado de un Usuario**

La recuperación de credenciales permite recuperar la capacidad de autenticación, pero no constituye por sí misma una autenticación satisfactoria.

Después de una recuperación satisfactoria, el `Usuario` deberá utilizar el mecanismo de autenticación correspondiente para establecer un nuevo contexto autenticado.

El formato de las credenciales, el mecanismo de acreditación utilizado durante la recuperación, los códigos o evidencias temporales, los canales de comunicación, el cifrado, los mecanismos de persistencia, la sincronización y demás decisiones técnicas permanecen fuera del alcance de este requisito.

---

### 24.6. `RF-SEG-006` — Cambiar credenciales

**Requisito**

El Sistema deberá permitir que un `Usuario` sustituya las credenciales o evidencias utilizadas para autenticarse mediante el mecanismo que resulte aplicable.

El cambio deberá permitir:

* determinar la identidad de acceso afectada;
* comprobar que el actor dispone de legitimidad suficiente para realizar el cambio;
* obtener las nuevas credenciales o evidencias requeridas;
* validar dichas credenciales o evidencias conforme a las reglas aplicables;
* sustituir las credenciales anteriores únicamente cuando la nueva propuesta pueda aceptarse de forma suficientemente fiable;
* determinar el Resultado efectivo del cambio;
* conservar la trazabilidad exigida;
* informar al `Usuario` del Resultado sin exponer innecesariamente información sensible;
* y tratar adecuadamente los fallos o interrupciones que impidan determinar de forma fiable el estado efectivo de las credenciales.

El cambio podrá producirse:

* voluntariamente, por iniciativa del propio `Usuario`;
* cuando una regla de seguridad exija sustituir las credenciales vigentes;
* o cuando las credenciales utilizadas tengan carácter provisional y deban sustituirse antes de continuar con su utilización ordinaria.

El requisito no deberá presuponer universalmente:

* contraseña;
* conocimiento de una contraseña anterior;
* correo electrónico;
* teléfono;
* SMS;
* código temporal;
* token;
* enlace;
* dispositivo concreto;
* ni otro mecanismo técnico específico.

La necesidad de acreditar la legitimidad para cambiar las credenciales deberá resolverse conforme al mecanismo y contexto aplicables.

Cuando el cambio derive de unas credenciales provisionales establecidas mediante restablecimiento administrativo, la utilización de dichas credenciales no deberá convertirlas automáticamente en credenciales ordinarias o definitivas.

El cambio satisfactorio deberá dejar sin efecto, conforme al mecanismo aplicable, las credenciales provisionales que hayan originado la obligación de sustitución.

El cambio de credenciales no deberá implicar automáticamente:

* recuperación de credenciales;
* autenticación satisfactoria;
* creación de un contexto autenticado;
* modificación del Estado funcional del `Usuario`;
* modificación de Roles o Permisos;
* ni concesión de autorización para operaciones protegidas.

**Dominio relacionado**

* `Usuario`;
* identidad de acceso;
* credenciales;
* autenticación;
* legitimidad;
* Resultado;
* trazabilidad;
* `Auditoria`;
* incidencia.

**Reglas relacionadas**

* `RN-SEG-012 — Cambio de credenciales`;
* `RN-SEG-006`;
* `RN-SEG-007`;
* `RN-SEG-008`;
* `RN-SEG-009`;
* `RN-AUD-003`.

**Observaciones**

Este requisito deberá mantenerse diferenciado de:

* `RF-SEG-005 — Recuperar credenciales`;
* y `RF-SEG-007 — Restablecer administrativamente credenciales`.

El cambio ordinario se realiza sobre las propias credenciales del `Usuario`.

El restablecimiento administrativo constituye una actuación sobre las credenciales de otro `Usuario` y dispone de actor, autorización y reglas propias.

---

### 24.7. `RF-SEG-007` — Restablecer administrativamente credenciales

**Requisito**

El Sistema deberá permitir que un `Administrador del Sistema`, cuando disponga de autorización suficiente y exista una causa funcional que lo justifique, restablezca las credenciales de otro `Usuario`.

El restablecimiento administrativo deberá:

* identificar inequívocamente al `Usuario` cuya identidad de acceso resulta afectada;
* comprobar que el actor actúa bajo el contexto de autorización de `Administrador del Sistema`;
* no requerir conocer la credencial anterior;
* no permitir consultar ni revelar la credencial anterior;
* establecer, sustituir o habilitar directamente unas credenciales o evidencias sustitutorias;
* establecer dichas credenciales o evidencias con carácter provisional;
* exigir que el `Usuario` las sustituya posteriormente mediante el procedimiento ordinario de cambio de credenciales;
* conservar la trazabilidad suficiente de la actuación;
* permitir determinar el Resultado efectivo del restablecimiento;
* evitar comunicar un Resultado satisfactorio cuando no exista evidencia suficiente de que el restablecimiento se ha realizado;
* tratar adecuadamente los fallos, interrupciones o situaciones que impidan determinar de forma fiable el estado efectivo de las credenciales;
* evitar repetir automáticamente una actuación de restablecimiento cuando exista posibilidad de que ya haya producido una modificación efectiva cuyo estado todavía no pueda determinarse;
* e informar al `Usuario` de forma suficientemente segura de las condiciones necesarias para recuperar el acceso.

La comunicación dirigida al `Usuario` deberá realizarse de forma que las credenciales provisionales, secretos o mecanismos equivalentes no queden expuestos innecesariamente a terceros.

Cuando resulte necesario comunicar información que permita utilizar directamente las credenciales provisionales o iniciar el acceso mediante ellas, deberá utilizarse un mecanismo o canal que proporcione garantías suficientes de que dicha información se dirige al `Usuario` previsto.

Si no puede disponerse de una forma de comunicación suficientemente segura, el Sistema no deberá considerar completada de forma ordinaria la entrega de la información sensible necesaria para utilizar el restablecimiento.

La comunicación no deberá conservar innecesariamente:

* credenciales en claro;
* secretos reutilizables;
* códigos de seguridad reutilizables;
* ni otra información sensible cuya conservación incremente el riesgo de utilización por terceros.

El `Usuario` deberá ser informado de que las credenciales establecidas administrativamente:

* tienen carácter provisional;
* deberán ser sustituidas por unas propias;
* y no deberán considerarse credenciales ordinarias definitivas.

Una vez realizado satisfactoriamente el cambio obligatorio de credenciales, las credenciales provisionales anteriores deberán dejar de resultar utilizables conforme al mecanismo aplicable.

El restablecimiento administrativo no deberá:

* constituir una capacidad ordinaria del `Gestor`;
* modificar automáticamente el Estado funcional del `Usuario`;
* desbloquear o rehabilitar automáticamente al `Usuario`;
* modificar Roles o Permisos;
* modificar `UsuarioRol` o `PermisoRol`;
* establecer automáticamente un contexto autenticado;
* ni conceder autorización para operaciones protegidas.

Cuando una misma persona física disponga de capacidades de:

`Gestor`

y:

`Administrador del Sistema`

deberá actuar bajo el contexto de autorización de:

`Administrador del Sistema`

para realizar el restablecimiento administrativo.

**Dominio relacionado**

* `Usuario`;
* identidad de acceso;
* credenciales;
* credenciales provisionales;
* autenticación;
* `Administrador del Sistema`;
* `Gestor`;
* autorización;
* comunicación;
* `Notificacion`;
* Resultado;
* trazabilidad;
* `Auditoria`;
* incidencia.

**Reglas relacionadas**

* `RN-SEG-001`;
* `RN-SEG-006`;
* `RN-SEG-007`;
* `RN-SEG-008`;
* `RN-SEG-009`;
* `RN-SEG-012 — Cambio de credenciales`;
* `RN-SEG-013 — Restablecimiento administrativo de credenciales`;
* `RN-AUD-003`;
* reglas vigentes de comunicación aplicables.

**Observaciones**

El restablecimiento administrativo constituye una capacidad diferenciada de:

* la recuperación autónoma definida por `RF-SEG-005`;
* y el cambio de las propias credenciales definido por `RF-SEG-006`.

El restablecimiento administrativo produce unas credenciales sustitutorias provisionales.

El cambio posterior realizado por el propio `Usuario` mediante `RF-SEG-006` constituye el mecanismo funcional mediante el que dichas credenciales provisionales deberán ser sustituidas por unas credenciales propias.

La existencia de esta relación funcional no establece por sí sola una relación UML `include` o `extend` entre los futuros casos de uso.

---

## 25. Auditoría, histórico funcional y trazabilidad — AUD


**Índice del área**

- [25.1. `RF-AUD-001` — Conservar el significado histórico independientemente de Auditoria](#251-rf-aud-001--conservar-el-significado-histórico-independientemente-de-auditoria)
- [25.2. `RF-AUD-002` — Registrar mediante Auditoria las acciones relevantes](#252-rf-aud-002--registrar-mediante-auditoria-las-acciones-relevantes)
- [25.3. `RF-AUD-003` — Conservar la relación entre antecedente y resultado funcional](#253-rf-aud-003--conservar-la-relación-entre-antecedente-y-resultado-funcional)
- [25.4. `RF-AUD-004` — Conservar evidencia suficiente del cumplimiento de requisitos](#254-rf-aud-004--conservar-evidencia-suficiente-del-cumplimiento-de-requisitos)
- [25.5. `RF-AUD-005` — Conservar los cambios relevantes registrados mediante Auditoria](#255-rf-aud-005--conservar-los-cambios-relevantes-registrados-mediante-auditoria)
- [25.6. `RF-AUD-006` — Garantizar la inmutabilidad de los registros de Auditoria](#256-rf-aud-006--garantizar-la-inmutabilidad-de-los-registros-de-auditoria)
- [25.7. `RF-AUD-007` — Administrar de forma protegida la política de auditabilidad](#257-rf-aud-007--administrar-de-forma-protegida-la-política-de-auditabilidad)
- [25.8. `RF-AUD-008` — Correlacionar Auditorias pertenecientes a una misma actuación](#258-rf-aud-008--correlacionar-auditorias-pertenecientes-a-una-misma-actuación)
- [25.9. `RF-AUD-009` — Consultar registros de Auditoria bajo autorización específica](#259-rf-aud-009--consultar-registros-de-auditoria-bajo-autorización-específica)

### 25.1. `RF-AUD-001` — Conservar el significado histórico independientemente de Auditoria

**Requisito**

El sistema deberá conservar la información funcional necesaria para interpretar correctamente hechos anteriores del dominio aunque posteriormente cambien:

* condiciones;
* relaciones;
* Normativa;
* reglas generales;
* Configuracion;
* valores procedentes de Configuracion.

Los cambios posteriores no deberán modificar automáticamente el significado funcional de los hechos ya producidos.

La reconstrucción del significado histórico no deberá depender exclusivamente de los registros de `Auditoria`.

**Dominio relacionado**

* histórico funcional;
* trazabilidad;
* Normativa;
* `Configuracion`;
* `Auditoria`.

**Reglas relacionadas**

* `RN-AUD-001`;
* `RN-AUD-002`;
* `RN-CFG-002`;
* `RN-ORG-004`.

**Observaciones**

`Auditoria` podrá aportar información sobre actuaciones realizadas, pero no deberá sustituir los datos funcionales necesarios para interpretar el hecho.

---

### 25.2. `RF-AUD-002` — Registrar mediante Auditoria las acciones relevantes

**Requisito**

El sistema deberá permitir registrar mediante `Auditoria` aquellas acciones cuya trazabilidad resulte necesaria.

La Auditoria deberá permitir determinar, cuando corresponda:

* qué ocurrió;
* cuándo ocurrió;
* sobre qué elemento se actuó;
* cuál fue el origen de la actuación;
* y qué Usuario intervino cuando exista Usuario actor.

Cuando la actuación proceda de:

* un proceso automático;
* una tarea programada;
* una integración externa;
* un proceso interno;
* u otro origen sin cuenta de Usuario,

deberá poder conservarse la Auditoria sin Usuario actor y distinguirse dicha actuación de una realizada mediante cuenta de Usuario.

**Dominio relacionado**

* `Auditoria`;
* acción auditable;
* elemento auditado;
* `Usuario`;
* Usuario actor;
* origen de Auditoria;
* trazabilidad.

**Reglas relacionadas**

* `RN-AUD-003`;
* `RN-AUD-004`;
* `RN-AUD-009`;
* `RN-SEG-005`.

**Observaciones**

No todas las actuaciones deberán generar necesariamente una Auditoria.

La necesidad deberá proceder de la relevancia funcional o de seguridad correspondiente.

---

### 25.3. `RF-AUD-003` — Conservar la relación entre antecedente y resultado funcional

**Requisito**

El sistema deberá permitir conservar la relación necesaria entre un antecedente de origen y el elemento o situación resultante cuando una operación:

* traslade;
* reconozca;
* sustituya;
* o derive funcionalmente un elemento a partir de otro

y dicha relación resulte necesaria para interpretar el histórico funcional.

**Dominio relacionado**

* histórico funcional;
* trazabilidad;
* antecedente;
* resultado funcional;
* `AlumnoActaTraslado`;
* reconocimiento.

**Reglas relacionadas**

* `RN-AUD-005`;
* `RN-AUD-007`.

**Observaciones**

Las capacidades específicas de traslado o reconocimiento deberán permanecer en sus áreas correspondientes.

Este requisito expresa únicamente la necesidad transversal de conservar la procedencia.

---

### 25.4. `RF-AUD-004` — Conservar evidencia suficiente del cumplimiento de requisitos

**Requisito**

El sistema deberá permitir determinar cómo y mediante qué evidencia se consideró satisfecho un requisito del dominio cuando dicho cumplimiento resulte relevante para justificar una decisión posterior.

La evidencia podrá corresponder, según el caso, a:

* Resultado;
* Documento;
* evidencia interna;
* reconocimiento;
* antecedente válido;
* u otro mecanismo admitido.

La existencia de un registro de `Auditoria` que indique que una acción fue realizada no deberá utilizarse por sí sola como sustituto de la información funcional o documental necesaria para justificar el Resultado o consecuencia de dicha acción.

**Dominio relacionado**

* requisito;
* cumplimiento de requisito;
* Resultado;
* `Documento`;
* evidencia interna;
* reconocimiento;
* antecedente válido;
* `Auditoria`;
* trazabilidad.

**Reglas relacionadas**

* `RN-AUD-006`;
* `RN-AUD-008`;
* `RN-DOC-003`;
* `RN-DOC-008`.

**Observaciones**

`RF-DOC-006` constituye la aplicación documental específica de este principio cuando la evidencia utilizada sea un Documento o antecedente documental.

---

### 25.5. `RF-AUD-005` — Conservar los cambios relevantes registrados mediante Auditoria

**Requisito**

El sistema deberá permitir que una Auditoria conserve información suficiente sobre la situación o los valores anteriores y posteriores cuando una actuación auditable produzca una modificación cuya reconstrucción resulte relevante.

Una misma Auditoria podrá comprender varios cambios relacionados cuando formen parte de una única actuación sobre el mismo elemento principal. No será necesario conservar una copia completa del elemento cuando baste con los valores relevantes para interpretar el cambio.

**Dominio relacionado**

* `Auditoria`;
* acción auditable;
* elemento auditado;
* valores anteriores;
* valores posteriores;
* trazabilidad.

**Reglas relacionadas**

* `RN-AUD-003`;
* `RN-AUD-010`;
* `RN-AUD-011`.

**Observaciones**

Este requisito no determina la representación física de los cambios ni introduce una clase `AuditoriaDetalle`. El contrato lógico vigente de Auditoria.cambios está definido junto al atributo en DC-029, mediante contenido estructurado serializado en string. Se reutiliza ese contrato para distinguir valores conocidos, nulos, ausentes, desconocidos y demás situaciones admitidas; no se fija por ello columna JSON, motor o validador ejecutado. Las garantías de representación, integridad, protección e inmutabilidad deberán verificarse antes de registro real.

---

### 25.6. `RF-AUD-006` — Garantizar la inmutabilidad de los registros de Auditoria

**Requisito**

El sistema deberá garantizar que un registro de `Auditoria`, una vez creado, no pueda modificarse ni eliminarse.

Las correcciones, reversiones o rectificaciones posteriores deberán conservarse mediante las actuaciones y registros correspondientes sin reescribir la Auditoria original.

**Dominio relacionado**

* `Auditoria`;
* inmutabilidad;
* trazabilidad;
* histórico funcional.

**Reglas relacionadas**

* `RN-AUD-011`;
* `RN-AUD-014`;
* `RN-AUD-016`.

**Observaciones**

Las políticas técnicas de almacenamiento, protección, archivado y particionamiento se definirán en arquitectura y diseño de datos. `Auditoria` deberá considerarse candidata prioritaria a particionamiento por su crecimiento histórico acumulativo, sin fijar todavía la estrategia física.

---

### 25.7. `RF-AUD-007` — Administrar de forma protegida la política de auditabilidad

**Requisito**

El sistema deberá permitir al `Administrador del Sistema` determinar qué elementos o ámbitos configurables quedan sometidos al mecanismo de Auditoria dentro de los límites funcionales, normativos y de seguridad aplicables.

La desactivación de la auditabilidad de un elemento previamente auditable no deberá producir efectos inmediatos. Deberá registrarse una solicitud inicial, mantenerse la auditabilidad durante el periodo de seguridad aplicable y requerirse un refrendo posterior válido antes de que la desactivación pueda hacerse efectiva.

Mientras no exista refrendo válido, el elemento continuará siendo auditable. La solicitud, el refrendo, la cancelación o falta de efectividad y el cambio efectivo deberán conservar trazabilidad suficiente.

La activación de la auditabilidad deberá ser igualmente una actuación protegida y trazable, sin que este requisito imponga el mismo periodo de seguridad exigido para la desactivación.

Ningún cambio de auditabilidad podrá modificar, eliminar u ocultar Auditorias anteriores ni podrá utilizarse para crear deliberadamente un intervalo de actuaciones sin trazabilidad.

La elección inicial de no utilizar la Auditoria opcional de una Empresa no se tratará como desactivación de un ámbito previamente auditable. Deberá conservarse su determinación y fundamento sin generar Auditorias ocultas o ficticias de la operativa deshabilitada. Se mantendrá el histórico funcional exigible con sus mecanismos propios.

Los controles de una desactivación posterior también se aplicarán a cambios de valores generales, específicos o de perfil que retirarían auditabilidad efectiva. Mientras no se cumpla la transición válida, se mantendrá la política efectiva anterior. El detalle de configuración central y su aplicación inicial está en DC-002 §14.2.1; DC-029 conserva las garantías de gobierno de la auditabilidad.

**Dominio relacionado**

* `Auditoria`;
* auditabilidad;
* `Configuracion`;
* `Administrador del Sistema`;
* seguridad;
* trazabilidad.

**Reglas relacionadas**

* `RN-AUD-012`;
* `RN-AUD-013`;
* `RN-AUD-014`;
* `RN-AUD-018`;
* `RN-AUD-019`;
* `RN-AUD-020`;
* `RN-CFG-001`;
* `RN-CFG-008`.

**Observaciones**

La granularidad configurable, la duración del periodo de seguridad, el mecanismo de refrendo y la representación concreta dentro de `Configuracion` quedan pendientes para el diseño correspondiente. Este requisito no introduce una clase `Auditable` ni `ConfiguracionAuditoria`.

---

### 25.8. `RF-AUD-008` — Correlacionar Auditorias pertenecientes a una misma actuación

**Requisito**

Cuando una misma operación funcional, administrativa o técnica relevante origine varias Auditorias sobre distintos elementos principales, el sistema deberá permitir conservar información suficiente para correlacionarlas cuando ello resulte necesario para reconstruir conjuntamente la actuación.

**Dominio relacionado**

* `Auditoria`;
* actuación;
* elemento auditado;
* correlación;
* trazabilidad.

**Reglas relacionadas**

* `RN-AUD-003`;
* `RN-AUD-015`;
* `RN-AUD-017`.

**Observaciones**

La correlación no sustituye las relaciones funcionales del dominio ni obliga en este nivel a introducir una clase `OperacionAuditoria` o un identificador técnico concreto.

---

### 25.9. `RF-AUD-009` — Consultar registros de Auditoria bajo autorización específica

**Requisito**

El Sistema deberá permitir consultar registros de Auditoria exclusivamente al `Administrador del Sistema`, comprobando que actúa bajo ese contexto administrativo y dispone de autorización efectiva específica para el ámbito y contenido, e identificando el objetivo y los criterios pertinentes de la consulta.

Deberá comprobar el alcance autorizado antes de recuperar o presentar información protegida. Podrá delimitar la consulta por elemento, actuación, contexto temporal, origen o Usuario actor cuando dichos criterios sean pertinentes y la información exista; no se exigirán todos los criterios ni un Usuario actor en todas las Auditorias.

La consulta deberá permitir conocer las coincidencias y el detalle autorizado disponible, conservando el significado de acción, origen, elemento afectado, desenlace y cambios anteriores/posteriores cuando existan. Una correlación entre registros podrá utilizarse cuando esté conservada y resulte pertinente, sin ampliar los permisos del solicitante o afirmar una reconstrucción completa de la actuación por mera coincidencia.

El Sistema deberá distinguir consulta completada con coincidencias, consulta completada sin coincidencias, impedimento y resultado limitado o indeterminado. Indicará el alcance efectivamente consultado y los límites conocidos sin convertir una limitación en ausencia de registros o revelar información fuera de autorización.

Consultar no modificará o eliminará Auditorias ni cambiará su política de registro. No acreditará por sí mismo cumplimiento académico, validez de un hecho, inexistencia de actuaciones anteriores o completitud del histórico funcional.

**Dominio relacionado**

Auditoria, Administrador del Sistema solicitante, Usuario actor cuando exista en el registro, Rol, Permiso, elemento auditado, origen, cambios y correlación cuando procedan, histórico funcional.

**Reglas relacionadas**

* RN-AUD-021;
* RN-SEG-001;
* RN-AUD-002/008/009/010/011/014/015/017.

**Observaciones**

RF-AUD-002/005/006/008 conservan registro, cambios, inmutabilidad y correlación; este requisito expresa su consulta protegida como capacidad distinta. La consulta por elemento constituye un criterio de delimitación, sin justificar automáticamente otro caso de uso. La administración de auditabilidad sigue siendo responsabilidad de RF-AUD-007 y de sus CU existentes.

El actor funcional es exclusivamente el Administrador del Sistema por decisión expresa del autor, recogida en RN-AUD-021. No se habilita consulta a otros actores mediante un permiso genérico; la condición administrativa sigue sin otorgar acceso universal a todos los ámbitos o contenidos. No se fijan pantallas, filtros físicos, paginación, almacenamiento o clases nuevas. La trazabilidad exigible de la propia consulta se interpretará según reglas aplicables, respetando RN-AUD-016 y sin imponer una cadena recursiva.

---

## 25A. Formación teórica — FOR


**Índice del área**

- [25A.1. `RF-FOR-001` — Determinar la formación teórica aplicable a un Titulo](#25a1-rf-for-001--determinar-la-formación-teórica-aplicable-a-un-titulo)
- [25A.2. `RF-FOR-002` — Organizar y conservar la formación teórica realizada en un Acta](#25a2-rf-for-002--organizar-y-conservar-la-formación-teórica-realizada-en-un-acta)
- [25A.3. `RF-FOR-003` — Conservar la participación y el cumplimiento individual de formación teórica](#25a3-rf-for-003--conservar-la-participación-y-el-cumplimiento-individual-de-formación-teórica)
- [25A.4. `RF-FOR-004` — Mantener diferenciadas las magnitudes temporales de la formación](#25a4-rf-for-004--mantener-diferenciadas-las-magnitudes-temporales-de-la-formación)
- [25A.5. `RF-FOR-005` — Definir y mantener un ProgramaTeorico](#25a5-rf-for-005--definir-y-mantener-un-programateorico)
- [25A.6. `RF-FOR-006` — Definir y mantener previsiones docentes en una Plantilla de Acta](#25a6-rf-for-006--definir-y-mantener-previsiones-docentes-en-una-plantilla-de-acta)

### 25A.1. `RF-FOR-001` — Determinar la formación teórica aplicable a un Titulo

**Requisito**

El sistema deberá permitir determinar, para cada `Titulo` y contexto aplicable, qué exigencias de naturaleza teórica deben considerarse y cuál es su función.

Deberá poder diferenciar, cuando corresponda:

* temario o conocimientos teóricos cuya superación se comprueba mediante Examen;
* formación teórica cuya impartición o realización constituya por sí misma una condición obligatoria;
* formación integrada en una Practica o curso reglamentario;
* y formación o preparación académica organizada adicionalmente por la Empresa dentro del margen permitido.

La existencia de un temario oficial de Examen no deberá interpretarse automáticamente como obligación de asistencia a un curso teórico de academia cuando la Normativa no establezca dicha obligación.

**Dominio relacionado**

* `Titulo`;
* formación teórica;
* temario;
* Examen;
* `Practica`;
* Normativa;
* `Acta`.

**Reglas relacionadas**

* `RN-FOR-001`;
* `RN-FOR-002`;
* `RN-FOR-006`;
* `RN-TIT-002`;
* `RN-NOR-001`;
* `RN-NOR-002`.

**Observaciones**

La naturaleza de la exigencia deberá derivarse de las condiciones aplicables y no de una estructura uniforme común a todos los Títulos.

---

### 25A.2. `RF-FOR-002` — Organizar y conservar la formación teórica realizada en un Acta

**Requisito**

Cuando exista formación teórica organizada dentro de un `Acta`, el sistema deberá permitir planificarla y conservar información suficiente sobre su realización efectiva cuando resulte funcionalmente relevante.

Deberá poder distinguir la formación prevista, reprogramada, cancelada y efectivamente impartida sin deducir la realización únicamente de la planificación temporal.

Cuando el contexto lo requiera deberá poder conocerse, con la granularidad adecuada:

* la Fecha y horario;
* la duración;
* el contenido o bloque trabajado;
* el Instructor o equipo docente;
* la modalidad, lugar o medio de impartición;
* los recursos relevantes;
* y los participantes.

Este requisito expresa la capacidad funcional y no crea por sí solo una clase. La representación vigente está definida en DC-007 — Realización y participación en formación teórica, mediante ActividadTeorica, AlumnoActaActividadTeorica y ActividadTeoricaInstructor. Se conserva ese modelo sin añadir otra clase SesionTeorica por analogía.

**Dominio relacionado**

* `Acta`;
* formación teórica;
* `Fecha`;
* `EventoCalendario`;
* Instructor;
* Centro;
* recursos;
* AlumnoActa.

**Reglas relacionadas**

* `RN-FOR-003`;
* `RN-FOR-005`;
* `RN-CAL-001`;
* `RN-CAL-005`;
* `RN-ACT-003`;
* `RN-AUD-001`.

**Observaciones**

`EventoCalendario` podrá planificar temporalmente la actividad, pero no sustituye al hecho docente realizado.

---

### 25A.3. `RF-FOR-003` — Conservar la participación y el cumplimiento individual de formación teórica

**Requisito**

Cuando una condición de formación teórica deba satisfacerse individualmente, el sistema deberá permitir conservar la información necesaria para determinar la participación efectiva del `AlumnoActa` y si dicha participación satisface la condición aplicable.

Deberán mantenerse diferenciados, cuando resulten relevantes:

* matrícula en el Acta;
* participación prevista;
* asistencia o participación efectiva;
* finalización de una actividad;
* evaluación interna cuando exista;
* y satisfacción de la condición formativa.

La asistencia por sí sola no deberá interpretarse automáticamente como cumplimiento salvo que las reglas aplicables establezcan que sea suficiente.

**Dominio relacionado**

* AlumnoActa;
* formación teórica;
* asistencia;
* participación;
* Requisito;
* Resultado cuando corresponda;
* evidencia.

**Reglas relacionadas**

* `RN-FOR-004`;
* `RN-NOR-005`;
* `RN-DOC-009`;
* `RN-AUD-006`.

**Observaciones**

La granularidad concreta de asistencia o participación deberá ajustarse a la necesidad normativa y operativa del contexto.

---

### 25A.4. `RF-FOR-004` — Mantener diferenciadas las magnitudes temporales de la formación

**Requisito**

El sistema deberá permitir conservar e interpretar correctamente las diferentes magnitudes temporales utilizadas en la formación sin sustituir unas por otras cuando representen hechos distintos.

Cuando existan deberán poder diferenciarse, entre otras:

* carga formativa de referencia;
* mínimo normativo;
* previsión de Plantilla;
* horas programadas en el Acta;
* duración de unidades o actividades formativas;
* horas efectivamente impartidas;
* horas-persona de intervención de Instructor;
* y duración o participación individual acreditable.

Las horas de intervención de uno o varios Instructores no deberán utilizarse automáticamente como duración de la formación recibida por los Alumnos.

**Dominio relacionado**

* `Titulo`;
* Plantilla de Acta;
* `Acta`;
* Instructor;
* AlumnoActa;
* formación teórica;
* duración.

**Reglas relacionadas**

* `RN-FOR-005`;
* `RN-NOR-006`;
* `RN-AUD-001`.

**Observaciones**

La composición temporal deberá impedir duplicidades, especialmente cuando varios Instructores intervengan simultáneamente en una misma actividad.

---

### 25A.5. `RF-FOR-005` — Definir y mantener un ProgramaTeorico

**Requisito**

El Sistema deberá permitir al Gestor autorizado definir y mantener un ProgramaTeorico correspondiente a un Titulo, junto con su estructura de ContenidoTeorico, cuando resulte necesario organizar la formación.

La definición deberá permitir identificar finalidad, procedencia, contexto de aplicación y contenidos, conservando su organización jerárquica cuando corresponda. Deberá distinguir el contenido oficial aplicable de la organización o preparación adicional de la Empresa.

El mantenimiento respetará las obligaciones oficiales y conservará información suficiente para interpretar las actividades históricas conforme al programa utilizado entonces. Modificar el programa no actualizará automáticamente actividades existentes ni acreditará impartición, asistencia, evaluación o cumplimiento individual.

**Dominio relacionado**

* `Titulo`;
* `ProgramaTeorico`;
* `ContenidoTeorico`;
* Normativa;
* `Fecha`;
* `ActividadTeorica`;
* histórico funcional.

**Reglas relacionadas**

* `RN-FOR-001/002/006`;
* `RN-TIT-004`;
* `RN-NOR-001/002/004/006`;
* `RN-AUD-001`.

**Observaciones**

DOM-003 §6.11 proporciona la definición conceptual. CU-019 conserva las condiciones generales de obtención; este requisito concreta la organización docente, sin autorizar cambios discrecionales de exigencias oficiales.

---

### 25A.6. `RF-FOR-006` — Definir y mantener previsiones docentes en una Plantilla de Acta

**Requisito**

El Sistema deberá permitir al Gestor autorizado definir y mantener PlantillaActividadTeorica dentro de una Plantilla de Acta para reutilizar previsiones de organización docente.

Cuando corresponda, podrá expresar programa y contenidos previstos, duración, sesiones, planificación relativa, modalidad, perfil docente, lugar, medios, recursos y condiciones pertinentes. No se impondrá la cumplimentación universal de todos esos elementos.

La previsión deberá distinguirse de la actividad concreta y de su realización. Al utilizarla para preparar un Acta, las actividades resultantes conservarán identidad y condiciones propias, sujetas a las comprobaciones del contexto de destino.

Modificar posteriormente la plantilla no alterará automáticamente Actas o actividades ya constituidas ni acreditará disponibilidad de recursos, intervención docente, asistencia o cumplimiento.

**Dominio relacionado**

* `Plantilla de Acta`;
* `PlantillaActividadTeorica`;
* `ProgramaTeorico`;
* `ContenidoTeorico`;
* `ActividadTeorica`;
* `Fecha`;
* recursos.

**Reglas relacionadas**

* `RN-FOR-003/005`;
* `RN-ACT-003`;
* `RN-CFG-002`;
* `RN-AUD-001`.

**Observaciones**

DOM-003 §6.12 sustenta esta capacidad. CU-009 conserva la utilización de la plantilla durante la preparación del Acta y CU-045 el registro de impartición efectiva.

---

## 25B. Personas e identidad personal — PER


**Índice del área**

- [25B.1. `RF-PER-001` — Registrar una Persona](#25b1-rf-per-001--registrar-una-persona)
- [25B.2. `RF-PER-002` — Facilitar el alta de Persona desde un contexto de participación](#25b2-rf-per-002--facilitar-el-alta-de-persona-desde-un-contexto-de-participación)
- [25B.3. `RF-PER-003` — Modificar los datos de una Persona](#25b3-rf-per-003--modificar-los-datos-de-una-persona)

### 25B.1. `RF-PER-001` — Registrar una Persona

**Requisito**

El Sistema deberá permitir que un Gestor con facultad específica registre una Persona física como identidad personal común reutilizable, con información suficiente según reglas responsables, aun sin Alumno, Instructor o Usuario previos. Deberá contrastar identidad y antecedentes para reconocer una Persona existente admisible sin duplicarla o registrar una identidad nueva inequívoca.

Para una nueva alta deberá presentar la propuesta, obtener confirmación y revalidar identidad, facultad y condiciones antes de registrar. La no confirmación no deberá crear la Persona por esa propuesta. Un conflicto o indeterminación esenciales deberán impedir la propuesta; una coincidencia de datos no permitirá fusión o modificación silenciosa. Conservar identidad, datos admitidos, finalidad, contexto, actor/origen, Fechas e histórico exigibles antes de comunicar resultado completo. Ante conservación parcial o incierta comunicar hechos y límites sin éxito ficticio o rollback supuesto.

El Gestor deberá poder determinar la función o participación pertinente conforme a su contexto y procedimiento responsables. El alta personal no deberá crear automáticamente todas las especializaciones, participaciones, cuenta o seguridad. Rol de acceso se asigna a Usuario mediante UsuarioRol conforme a sus reglas; no directamente a Persona. No imponer DNI, email o cuenta universales sin fuente responsable.

**Dominio relacionado**

Persona, Alumno, Instructor, Usuario, identidad, función, participación, Fecha e histórico.

**Reglas relacionadas**

RN-PER-001/002, RN-SEG-004, RN-AUD-001/002/003/004, RN-CAL-001/002 cuando existan Fechas funcionales.

**Observaciones**

CU-075 concreta el procedimiento; CU-058 conserva registro de contactos independiente. La declaración del Gestor no concede autorización universal.

---

### 25B.2. `RF-PER-002` — Facilitar el alta de Persona desde un contexto de participación

**Requisito**

El Sistema deberá permitir iniciar la misma capacidad de registro de Persona de forma independiente y desde la creación de Usuario o creación/mantenimiento de documentos donde participará. Deberá mantener identificables el origen y trabajo pertinente, comprobar facultad de alta y comunicar identidad nueva o existente admisible realmente conservada para continuar y revalidar la actuación de origen.

Si no se confirma, se impide o no puede determinarse conservación suficiente, deberá comunicar ese resultado sin Persona ficticia ni documento, vínculo o participación completados. El origen conservará sus propias condiciones y resultados; una cancelación posterior no eliminará automáticamente una Persona válidamente registrada. No exigir un CU distinto por punto de entrada ni una asociación estructural universal con todos los documentos.

**Dominio relacionado**

Persona, Usuario, documento de origen, contexto, función y participación.

**Reglas relacionadas**

RN-PER-001/002, RN-SEG-004, RN-AUD-001/003.

**Observaciones**

CU-074 admite el alta personal complementaria según CU-075 antes de continuar con la Persona identificada. Sus facultades de alta de Usuario, vínculo opcional y garantía inicial del Rol por defecto permanecen exigibles. La pauta general de otros elementos se recoge en §7.7; su alta concreta depende de sus fuentes responsables.

---

### 25B.3. `RF-PER-003` — Modificar los datos de una Persona

**Requisito**

El Sistema deberá permitir al Gestor con facultad específica corregir o actualizar datos personales comunes de una Persona existente, manteniendo la correspondencia inequívoca con la misma persona física y sus relaciones.

Deberá recuperar información y contexto anteriores dentro del alcance permitido, precisar propuesta y fundamento, y comprobar autorización, suficiencia, admisibilidad, correspondencia de identidad y preservación de los usos históricos pertinentes. No se impondrá un conjunto técnico de atributos, documento identificativo universal, unicidad por nombre o contacto, ni acceso a datos de otras Personas para resolver conflictos fuera de autorización.

Si la propuesta es equivalente a lo ya conservado, deberá poder reconocer la situación sin aplicar una modificación ficticia. Para un cambio efectivo, deberá presentar propuesta y efectos pertinentes, obtener confirmación y revalidar autorización, identidad y condiciones antes de aplicar. La no confirmación y el impedimento previo no aplicarán esa propuesta; otra propuesta sustancial requiere su propia valoración y confirmación.

Deberá conservar el cambio realmente realizado, información resultante, alcance, fundamento, actor/origen y Fechas e histórico exigibles antes de comunicar modificación completa. La conservación parcial, fallida o indeterminada se comunicará con hechos y límites conocidos, sin éxito íntegro, repetición automática o rollback supuestos. Auditoria complementa el histórico funcional y no lo sustituye.

Modificar datos comunes no deberá duplicar Persona, sustituir a la persona física, fusionar identidades o reasignar relaciones; tampoco cambiará automáticamente funciones, participaciones, contacto, documentación o seguridad. Los hechos anteriores conservarán su significado; no se reemitirán o rectificarán documentos o resultados históricos por esta actuación. La información común vigente podrá utilizarse donde corresponda sin reinterpretar lo sucedido anteriormente.

**Dominio relacionado**

Persona, información personal común, identidad, contexto, fundamento, Fecha e histórico funcional.

**Reglas relacionadas**

RN-PER-003 y sus referencias; RF-PER-001/002 como frontera de alta y continuidad desde contexto, no como autorización de modificación ya establecida.

**Observaciones**

La selección §26.339 concreta un objetivo antes pendiente de justificar. Gestor se adopta para el mantenimiento ordinario de identidad común conforme a CU-000 §9.5 bis y en coherencia con CU-075, bajo facultad específica; no se extiende automáticamente a todos los datos personales la decisión sobre Actor Usuario de CU-082 para contacto. No se modifica el Actor de CU-075/CU-082 ni se confirma autoservicio general.

Datos de Direccion/Email/Telefono mantienen CU-082; Documento y Enlace mantienen sus objetivos propios. Contenido externo con enlace estable conserva la precisión del responsable funcional §26.322: no requiere acción en el proyecto por su cambio externo. No nuevo PRC, diseño técnico, atributos, tablas o carga de datos.

---

## 25C. Datos de contacto — CON


**Índice del área**

- [25C.1. `RF-CON-001` — Modificar un dato de contacto](#25c1-rf-con-001--modificar-un-dato-de-contacto)

### 25C.1. `RF-CON-001` — Modificar un dato de contacto

**Requisito**

El Sistema deberá permitir al Usuario autorizado modificar el contenido pertinente de una Direccion, un Email o un Telefono existente para un elemento asociado admitido, manteniendo la identidad de la instancia, su pertenencia y la naturaleza del mecanismo.

Deberá recuperar el dato y contexto anteriores, precisar la propuesta y comprobar conjuntamente autorización, suficiencia de información, clasificación funcional principal, compatibilidad de la propuesta y preservación de los usos históricos. La clasificación podrá revisarse cuando sea admisible para esa misma instancia y se conserve la interpretación anterior pertinente.

Antes de aplicar, deberá presentar los cambios propuestos y sus efectos pertinentes para confirmación y revalidar el contexto y la autorización. Si la modificación pretendida ya está conservada de forma equivalente, deberá poder reconocer ese resultado sin repetir un cambio ficticio. La no confirmación o un impedimento previo no aplicarán la propuesta.

Deberá conservar el contenido resultante, el cambio y el fundamento histórico exigibles sin reinterpretar destinos o hechos anteriores ni modificar automáticamente preferencias, comunicaciones o Resultados. La conservación parcial, fallida o indeterminada se comunicará con su alcance real, sin éxito completo ficticio, repetición automática o rollback supuesto.

La actuación no creará otro elemento asociado, reasignará el contacto, transformará Direccion en Email o Telefono, dará de baja o reactivará una instancia ni fusionará contactos. Tampoco acreditará por sí sola verificación externa, titularidad, consentimiento, residencia o disponibilidad ni autorizará un canal. Un registro distinto necesario se tratará mediante el objetivo responsable, no sobrescribiendo esta identidad.

**Dominio relacionado**

Direccion, Email, Telefono, elemento asociado, Tipo, Usuario, histórico funcional y contexto de comunicación cuando corresponda.

**Reglas relacionadas**

RN-CON-001/002/003/004, RN-SEG-001, RN-AUD-001/002, RN-CFG-009.

**Observaciones**

CU-058 conserva el registro de un contacto nuevo o la referencia equivalente sin modificar uno existente. Este requisito sustenta mantenimiento del mismo contacto y no amplía aquel CU a gestión completa. RF-NOT-003 y CU-030 mantienen selección de canales y preferencias como objetivos distintos. El actor es Usuario: pueden intervenir Gestor, Alumno e Instructor mediante su identidad de acceso cuando dispongan de autorización efectiva para modificar el contacto y actuar sobre su elemento asociado. La condición de Usuario, el papel desempeñado o ser la Persona a la que corresponde un contacto no conceden por sí solos autorización universal o automática. No se confirma un PRC propio o nuevos mecanismos técnicos.

La admisión de elementos para cada mecanismo y la resolución de su pertenencia se rigen por DC-025 §16. Una extensión requiere admisión y contrato expresos; no se habilitan todos los mecanismos por admitir uno de ellos ni se usan nombres libres de clases como destinos. PersonaContacto conserva el vínculo organizativo definido en DC-032; este requisito modifica el medio, sin gestionar ese vínculo.

El código CON organiza requisitos funcionales del área ya existente en el dominio; no crea una clase DatoContacto o Contactable. El identificador 001 no convierte esta modificación en obligación previa al registro ni asigna prioridad. No se formaliza retroactivamente como revisión global de CU-058 o del catálogo completo.

---

## 26. Cobertura y trazabilidad

### 26.1. Cobertura general

El catálogo funcional se organiza mediante las áreas definidas en este documento y deberá evolucionar conforme se incorporen nuevas capacidades suficientemente justificadas.

La revisión de trazabilidad deberá mantenerse en ambos sentidos:

* reglas de negocio → requisitos funcionales;
* requisitos funcionales → reglas de negocio.

El objetivo de esta comprobación es garantizar simultáneamente que:

* ninguna regla de negocio que requiera cobertura funcional quede sin una capacidad responsable;
* y ningún requisito funcional carezca de justificación suficiente en las reglas del dominio.

La incorporación posterior de nuevos requisitos o reglas deberá revisar únicamente la trazabilidad afectada y las relaciones transversales que correspondan, sin exigir el recálculo manual de contadores globales carentes de significado funcional.

---

### 26.2. Cobertura de reglas de negocio

Las reglas de negocio vigentes en `DOM-002` deberán disponer de cobertura funcional suficiente cuando su naturaleza requiera una capacidad proporcionada por el Sistema. La referencia no atribuye al catálogo de reglas una consolidación distinta de la indicada en su cabecera.

La comprobación:

`RN → RF`

deberá permitir determinar qué requisito o conjunto de requisitos proporciona dicha cobertura.

La cobertura no implica una correspondencia obligatoria:

`1 RN → 1 RF`

Una regla podrá:

* justificar directamente un requisito;
* quedar cubierta conjuntamente por varios requisitos;
* actuar como condición de una capacidad;
* o aplicarse transversalmente a diferentes requisitos.

Cuando se incorpore o modifique una regla deberá revisarse la cobertura funcional afectada.

---

### 26.3. Justificación de requisitos funcionales

Todo requisito funcional consolidado deberá disponer de justificación suficiente en las reglas de negocio y demás fuentes responsables que correspondan.

La comprobación:

`RF → RN`

deberá permitir determinar las reglas que justifican, condicionan o complementan la capacidad definida.

La incorporación o modificación de un requisito deberá revisar su propia justificación y las relaciones transversales afectadas, sin requerir una revisión numérica global del catálogo cuando no exista un cambio conceptual que la justifique.

---

### 26.4. Distribución de requisitos por área

Los requisitos funcionales se distribuyen mediante las áreas definidas en el apartado 6.

Como referencia de navegación, cada área deberá mantener identificadores estables y consecutivos cuando resulte posible.

La cantidad total de requisitos por área no constituye información normativa y no deberá mantenerse como contador manual.

La incorporación de nuevos requisitos deberá:

* utilizar el siguiente identificador disponible dentro del área correspondiente;
* no reutilizar identificadores consolidados;
* mantener estables los identificadores ya referenciados;
* y actualizar los índices o catálogos de navegación correspondientes.

---

### 26.5. Tipos de relación entre RN y RF

La trazabilidad no deberá interpretarse como una correspondencia obligatoria uno a uno.

Las relaciones identificadas pueden ser:

| Tipo            | Significado                                                   |
|-----------------|---------------------------------------------------------------|
| **Directa**     | La regla justifica principalmente una capacidad concreta      |
| **Compartida**  | Varias capacidades participan conjuntamente en la cobertura   |
| **Condición**   | La regla limita o condiciona otro requisito                   |
| **Transversal** | La regla o requisito se aplica a diferentes áreas funcionales |

Esta clasificación explica que:

* una regla pueda aparecer relacionada con varios requisitos;
* y un requisito pueda relacionarse con varias reglas.

---

### 26.6. Requisitos transversales principales

Entre los requisitos con aplicación transversal destacan especialmente:

* `RF-NOR-001` — determinar la Normativa aplicable;
* `RF-NOR-003` — determinar el cumplimiento individual y temporal de requisitos;
* `RF-NOR-004` — respetar los límites normativos de adaptación;
* `RF-CAL-001` — representar los hechos temporales funcionales mediante Fecha;
* `RF-DOC-003` — determinar la evidencia necesaria para acreditar un requisito;
* `RF-AUD-001` — conservar el significado histórico independientemente de Auditoria;
* `RF-AUD-003` — conservar la relación entre antecedente y resultado funcional;
* `RF-AUD-004` — conservar evidencia suficiente del cumplimiento de requisitos;
* `RF-CFG-003` — gestionar clasificaciones extensibles mediante Tipo;
* `RF-CFG-004` — resolver la disponibilidad de funcionalidades configurables para una Empresa;
* `RF-SEG-001` — determinar la autorización efectiva mediante UsuarioRol y PermisoRol.

La utilización transversal de estos requisitos no elimina las especializaciones funcionales definidas en cada área.

---

### 26.7. Histórico funcional y Auditoria

La trazabilidad deberá mantener diferenciados:

* histórico funcional;
* y Auditoria.

El histórico funcional deberá permitir interpretar correctamente hechos anteriores del dominio.

La Auditoria deberá permitir reconstruir acciones relevantes realizadas sobre el sistema.

Por tanto:

**Auditoria no sustituye histórico funcional.**

Tampoco deberá sustituir:

* evidencia;
* Documento;
* Resultado;
* reconocimiento;
* antecedente;
* ni demás información funcional necesaria.

---

### 26.8. Estado de los identificadores

Los identificadores internos de requisitos se organizan mediante series estables por área. RF-ECO-002A conserva su inserción identificada sin renumerar las fichas posteriores; los identificadores retirados no se reutilizan:

| Área  | Rango                       |
|-------|-----------------------------|
| `PER` | `RF-PER-001` a `RF-PER-003` |
| `TIT` | `RF-TIT-001` a `RF-TIT-003` |
| `ACT` | `RF-ACT-001` a `RF-ACT-007` |
| `ALU` | `RF-ALU-001` a `RF-ALU-007` |
| `INS` | `RF-INS-001` a `RF-INS-002` |
| `FOR` | `RF-FOR-001` a `RF-FOR-006` |
| `PRA` | `RF-PRA-001` a `RF-PRA-010` |
| `EVA` | `RF-EVA-001` a `RF-EVA-009` |
| `NOR` | `RF-NOR-001` a `RF-NOR-004` |
| `ORG` | `RF-ORG-001` a `RF-ORG-002` |
| `CEN` | `RF-CEN-001` a `RF-CEN-005` |
| `REC` | `RF-REC-001` a `RF-REC-011` |
| `CAL` | `RF-CAL-001` a `RF-CAL-008` |
| `DOC` | `RF-DOC-001` a `RF-DOC-013`; `RF-DOC-014` retirado, identificador conservado |
| `NOT` | `RF-NOT-001` a `RF-NOT-008` |
| `ECO` | `RF-ECO-001` a `RF-ECO-011`, incluido `RF-ECO-002A` |
| `CFG` | `RF-CFG-001` a `RF-CFG-009` |
| `SEG` | `RF-SEG-001` a `RF-SEG-007` |
| `AUD` | `RF-AUD-001` a `RF-AUD-009` |
| `CON` | `RF-CON-001` |

Estos identificadores deberán mantenerse estables cuando comiencen a ser utilizados por otros documentos del proyecto.

---


**RF-DOC-014 está retirado:** no constituye requisito vigente ni justifica un caso de uso de modificación de datos de Documento. El identificador no se reutiliza. El antiguo enunciado permanece en el archivo de trabajo; no forma parte de las capacidades exigidas por este catálogo. El cambio externo de contenido con enlace estable no exige por sí solo una actuación del Sistema, conforme a RF-DOC-009.

## 27. Referencias

### 27.1. Documentos del dominio

* `DOM-000 — Mapa del dominio`.
* `DOM-001 — Glosario del dominio`.
* `DOM-002 — Reglas de negocio del dominio`.
* `DOM-003 — Modelo conceptual del dominio`.

---

### 27.2. Documentos de arquitectura

* `ARQ-000 — Marco de documentación y gobierno de la arquitectura`.

---

### 27.3. Documentos de nomenclatura

* `NOM-000 — Nomenclatura general del proyecto`.
* `NOM-001 — Nomenclatura documental`.

---

### 27.4. Fuente normativa funcional principal

La fuente principal de trazabilidad funcional de este documento es:

`DOM-002 — Reglas de negocio del dominio`.

Los identificadores:

`RN-<AREA>-<NNN>`

utilizados en cada requisito corresponden a las reglas internas definidas en dicho documento.

---

### 27.5. Mantenimiento documental

Cuando una modificación futura de `DOM-002`:

* añada una regla;
* elimine una regla;
* cambie el alcance de una regla;
* o modifique una condición funcional relevante,

deberá revisarse el impacto correspondiente sobre `RF-000`.

Del mismo modo, una modificación de un requisito funcional que afecte a su significado deberá comprobarse nuevamente contra sus reglas relacionadas antes de considerarse consolidada.

La trazabilidad:

**RN ↔ RF**

deberá mantenerse durante la evolución del proyecto.



---

