# PRC-000 — Procesos del dominio

| Campo                       | Valor                                                                                                                                                   |
|-----------------------------|---------------------------------------------------------------------------------------------------------------------------------------------------------|
| **Documento**               | Procesos del dominio                                                                                                                                    |
| **Identificador**           | `PRC-000`                                                                                                                                               |
| **Versión** | 1.2 |
| **Estado**                  | Consolidado                                                                                                                                             |
| **Autor**                   | Miguel Angel Pastora Pereila                                                                                                                            |
| **Fecha de creación**       | 2026-08-20                                                                                                                                              |
| **Última revisión** | 2026-11-16 |
| **Descripción**             | Define el marco de procesos funcionales del dominio, consolida su catálogo y establece su relación con requisitos funcionales y reglas de negocio. |
| **Documentos relacionados** | `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000`                                                                                                |
| **Dependencias**            | `ARQ-000` · `NOM-001` · `DOM-002` · `RF-000`                                                                                                            |
| **Palabras clave**          | procesos, actividades, participantes, reglas de negocio, requisitos funcionales, trazabilidad, dominio, Sistema                                            |

---

## Índice

1. [Propósito del documento](#1-propósito-del-documento)
2. [Alcance](#2-alcance)
3. [Fuentes documentales](#3-fuentes-documentales)
4. [Concepto de proceso](#4-concepto-de-proceso)
5. [Criterios de identificación y consolidación](#5-criterios-de-identificación-y-consolidación)
6. [Relación con otros artefactos](#6-relación-con-otros-artefactos)
7. [Marco del catálogo de procesos](#7-marco-del-catálogo-de-procesos)
8. [Estructura de los procesos](#8-estructura-de-los-procesos)
9. [Catálogo de procesos](#9-catálogo-de-procesos)
10. [Cobertura y trazabilidad](#10-cobertura-y-trazabilidad)
11. [Referencias](#11-referencias)

---

## 1. Propósito del documento

El propósito de este documento es definir el marco general de los procesos funcionales pertenecientes al dominio y mantener su catálogo consolidado.

Un proceso representa un recorrido funcional compuesto por actividades relacionadas y orientadas a conseguir un resultado significativo dentro del dominio.

Los procesos deberán permitir comprender, cuando corresponda:

* qué resultado funcional se pretende alcanzar;
* qué hecho o condición puede iniciar el recorrido;
* qué participantes intervienen;
* qué actividades principales lo componen;
* qué decisiones pueden producirse;
* qué reglas condicionan su desarrollo;
* qué excepciones pueden modificarlo;
* qué información interviene;
* qué resultado produce;
* y cómo se relaciona con otros procesos.

`PRC-000` constituye el documento marco de la familia `PRC`.

Los procesos concretos se desarrollan mediante documentos individuales:

`PRC-NNN`.

Este documento deberá servir como referencia para:

* análisis funcional;
* definición de procesos;
* casos de uso;
* modelado;
* diseño posterior;
* implementación futura;
* pruebas;
* trazabilidad;
* y documentación de procedimientos.

Los procesos deberán mantenerse independientes de la solución técnica concreta utilizada para materializarlos.

---

## 2. Alcance

`PRC-000` comprende los procesos funcionales identificables a partir del dominio consolidado y de los requisitos funcionales del Sistema.

El catálogo podrá contener procesos relacionados, cuando corresponda, con:

* Títulos y condiciones de obtención;
* Actas;
* Alumnos;
* AlumnoActa;
* Instructores;
* prácticas;
* evaluación;
* Examen;
* requisitos y Normativa;
* organización;
* Centros;
* lugares;
* recursos;
* Buques;
* logística;
* Desplazamientos;
* calendario;
* planificación;
* documentación;
* acreditación;
* Notificaciones y comunicaciones;
* obligaciones económicas;
* Pagos;
* contabilidad;
* Configuracion;
* seguridad;
* autorización;
* histórico funcional;
* trazabilidad;
* y Auditoria.

Los procesos podrán incluir actividades:

* manuales;
* automáticas;
* semiautomáticas;
* o combinaciones de ellas.

La existencia de una posible automatización futura no deberá eliminar un recorrido manual cuando este continúe siendo funcionalmente válido.

Del mismo modo, la existencia actual de una actividad manual no deberá impedir su automatización posterior cuando esta resulte compatible con las reglas del dominio.

### 2.1. Elementos fuera del alcance

`PRC-000` no deberá utilizarse para definir:

* estructura de base de datos;
* tablas;
* claves;
* índices;
* clases de implementación;
* controladores;
* servicios técnicos;
* pantallas;
* endpoints;
* frameworks;
* mecanismos de persistencia;
* detalles de Laravel;
* detalles de Android;
* detalles de Java;
* ni decisiones de infraestructura.

Tampoco deberá convertirse en un catálogo de operaciones CRUD.

Las operaciones de mantenimiento podrán resultar necesarias sin constituir procesos principales del dominio.

---

## 3. Fuentes documentales

### 3.1. Fuentes principales

Las fuentes principales utilizadas para identificar y justificar los procesos son:

* `DOM-002 — Reglas de negocio del dominio`;
* `RF-000 — Marco y catálogo de requisitos funcionales`.

`DOM-002` establece:

* condiciones;
* restricciones;
* obligaciones;
* decisiones;
* consecuencias;
* y principios funcionales

que deberán respetarse durante los procesos.

`RF-000` establece las capacidades y comportamientos funcionales que el sistema deberá proporcionar.

No deberá suponerse una correspondencia uno a uno entre:

* regla de negocio;
* requisito funcional;
* proceso;
* y caso de uso.

Un proceso podrá relacionarse con múltiples reglas y requisitos.

Una misma regla o requisito podrá intervenir en varios procesos.

---

### 3.2. Fuentes de apoyo

También deberán utilizarse, cuando corresponda:

* `DOM-000 — Mapa del dominio`;
* `DOM-001 — Glosario del dominio`;
* `DOM-003 — Modelo conceptual del dominio`;
* `ARQ-000 — Marco de documentación y gobierno de la arquitectura`;
* `NOM-000 — Nomenclatura general del proyecto`;
* `NOM-001 — Nomenclatura documental`;
* y las demás normas documentales aplicables.

Estas fuentes aportan:

* contexto;
* terminología;
* responsabilidades conceptuales;
* relaciones;
* cardinalidades;
* criterios arquitectónicos;
* y convenciones documentales.

No deberán utilizarse para introducir silenciosamente comportamiento funcional que corresponda definir en otro documento.

---

### 3.3. Documentación histórica

La documentación histórica del proyecto podrá utilizarse para:

* detectar posibles omisiones;
* recuperar conocimiento funcional todavía válido;
* identificar excepciones;
* contrastar participantes;
* localizar recorridos anteriores;
* y comprobar decisiones que merezcan una nueva revisión.

No deberá utilizarse como fuente normativa vigente.

Un elemento histórico no deberá recuperarse automáticamente porque aparezca como:

* caso de uso;
* clase;
* método;
* servicio;
* pantalla;
* operación;
* Estado;
* tabla;
* actor;
* o procedimiento anterior.

Todo conocimiento histórico deberá contrastarse con la documentación activa.

---

## 4. Concepto de proceso

### 4.1. Definición

Un proceso funcional es un recorrido compuesto por actividades relacionadas que persiguen un resultado significativo dentro del dominio.

Un proceso podrá:

* comenzar por una decisión humana;
* comenzar por un hecho del dominio;
* comenzar automáticamente;
* invocar otros procesos;
* utilizar mecanismos transversales;
* producir consecuencias en distintas áreas;
* y mantener trazabilidad propia.

---

### 4.2. Proceso y actividad

Una actividad constituye una parte de un proceso.

No toda actividad deberá convertirse en proceso independiente.

Una actividad podrá:

* validar;
* consultar;
* registrar;
* calcular;
* notificar;
* clasificar;
* asignar;
* comprobar;
* o modificar

un elemento durante un recorrido mayor.

Solo deberá considerarse proceso independiente cuando disponga de identidad funcional suficiente.

---

### 4.3. Proceso y caso de uso

Proceso y caso de uso no son equivalentes.

Un proceso representa un recorrido funcional del dominio.

Un caso de uso representa una interacción significativa entre uno o varios actores y el sistema.

Por tanto:

* un proceso podrá necesitar varios casos de uso;
* un caso de uso podrá intervenir en varios procesos;
* determinadas actividades de un proceso podrán ser automáticas;
* y determinadas operaciones administrativas podrán necesitar casos de uso sin constituir procesos principales.

---

### 4.4. Proceso y mantenimiento

El mantenimiento de información no deberá convertirse automáticamente en proceso principal.

Podrán existir capacidades para mantener:

* Títulos;
* Personas;
* Alumnos;
* Instructores;
* Empresas;
* Centros;
* Buques;
* `BuqueBase`;
* lugares;
* Plantillas;
* Configuracion;
* Tipo;
* Usuarios;
* Roles;
* Permisos;
* datos de contacto;
* y demás información maestra.

Estas capacidades podrán desarrollarse posteriormente mediante:

* requisitos;
* casos de uso;
* interfaces;
* administración;
* operaciones;
* o procesos específicos

cuando exista un recorrido que realmente justifique dicha identidad.

---

### 4.5. Proceso y mecanismo transversal

Una capacidad transversal puede intervenir en múltiples procesos sin constituir por sí misma un proceso.

Entre los principales mecanismos o principios transversales del dominio se encuentran:

* determinar Normativa aplicable;
* resolver Configuracion efectiva;
* determinar la habilitación o deshabilitación de una funcionalidad configurable para una Empresa;
* comprobar autorización;
* autenticar una identidad de acceso cuando corresponda;
* registrar Auditoria;
* conservar histórico funcional;
* clasificar mediante `Tipo`;
* determinar la Fecha aplicable;
* validar información;
* y mantener trazabilidad.

La resolución de Configuracion efectiva y la determinación de habilitación funcional deberán mantenerse conceptualmente diferenciadas.

La Configuracion efectiva determina los valores aplicables a una Empresa conforme a las reglas de asignación y fallback.

La habilitación funcional determina, cuando el ámbito correspondiente haya sido definido expresamente como configurable, si las operaciones pertenecientes exclusivamente a dicha funcionalidad se encuentran disponibles para la Empresa.

La habilitación funcional:

* no constituye por sí misma autorización;
* no sustituye las reglas de seguridad;
* no convierte automáticamente una obligación en satisfecha;
* no elimina información histórica;
* no modifica hechos previamente registrados;
* y no permite deshabilitar funcionalidades necesarias para cumplir requisitos mínimos, Normativa u otras obligaciones no configurables.

Algunas capacidades transversales sí disponen de proceso independiente cuando presentan:

* inicio propio;
* recorrido propio;
* resultado propio;
* y utilización desde diferentes contextos.

---

## 5. Criterios de identificación y consolidación

### 5.1. Identificación

Para identificar un proceso deberán analizarse conjuntamente:

1. reglas de negocio;
2. requisitos funcionales;
3. conceptos y relaciones del dominio;
4. resultados significativos;
5. cambios relevantes de situación;
6. recorridos necesarios para producir dichos resultados;
7. participantes;
8. dependencias entre áreas;
9. y, posteriormente, documentación histórica.

La existencia de:

* una entidad;
* una regla;
* un requisito;
* una validación;
* una pantalla;
* una operación CRUD;
* o un caso de uso histórico

no implicará automáticamente la existencia de un proceso.

---

### 5.2. Identidad funcional

Un proceso deberá disponer razonablemente de:

* objetivo funcional;
* inicio identificable;
* recorrido suficiente;
* resultado propio;
* participantes o responsabilidades;
* decisiones o condiciones;
* y necesidad de trazabilidad cuando corresponda.

---

### 5.3. Granularidad

Dos recorridos podrán integrarse cuando representen partes inseparables de un mismo proceso orientado al mismo resultado.

Deberán mantenerse separados cuando:

* produzcan resultados funcionales independientes;
* puedan iniciarse independientemente;
* dispongan de ciclos de vida diferenciados;
* necesiten trazabilidad independiente;
* o su unión genere un proceso excesivamente amplio o ambiguo.

No deberán fragmentarse artificialmente procesos únicamente para reproducir:

* pantallas;
* entidades;
* tablas;
* operaciones CRUD;
* servicios;
* o casos de uso históricos.

---

### 5.4. Procesos transversales

Un proceso transversal podrá intervenir en distintos recorridos sin perder su identidad.

El catálogo consolidado mantiene como procesos con capacidad transversal, entre otros:

* reconocimiento de antecedentes;
* planificación;
* asignación de recursos;
* acreditación mediante evidencia;
* comunicación.

Su carácter transversal no implica que deban ejecutarse en todos los procesos.

---

### 5.5. Estabilidad

Una vez asignado un identificador definitivo `PRC-NNN`, este deberá mantenerse estable mientras el proceso conserve su significado.

La incorporación futura de procesos nuevos no deberá provocar automáticamente la renumeración de los existentes.

El número del proceso representa identidad documental.

No representa:

* orden temporal;
* prioridad;
* importancia;
* dependencia;
* frecuencia;
* ni secuencia obligatoria de ejecución.

---

## 6. Relación con otros artefactos

### 6.1. Relación con DOM-000

`DOM-000` proporciona la visión global del dominio.

Los procesos deberán respetar:

* áreas funcionales;
* límites;
* conceptos;
* decisiones;
* y responsabilidades

establecidos por dicho mapa.

---

### 6.2. Relación con DOM-001

`DOM-001` establece el vocabulario canónico.

Los procesos deberán utilizar sus términos sin redefinirlos.

Cuando un término necesite revisión, deberá modificarse primero el documento responsable.

---

### 6.3. Relación con DOM-002

`DOM-002` constituye la fuente principal de reglas de negocio.

Los procesos deberán respetar las reglas `RN-*` que condicionen:

* inicio;
* decisiones;
* validaciones;
* excepciones;
* resultados;
* y consecuencias.

---

### 6.4. Relación con DOM-003

`DOM-003` establece los conceptos y relaciones del dominio.

La aparición de un concepto dentro de un proceso no deberá:

* redefinirlo;
* alterar sus responsabilidades;
* modificar sus relaciones;
* ni establecer nuevas cardinalidades.

Cuando sea necesario realizar alguno de estos cambios deberá revisarse primero el modelo conceptual.

---

### 6.5. Relación con RF-000

Los procesos deberán disponer de soporte funcional suficiente en los requisitos `RF-*`.

La relación no será uno a uno.

Un proceso podrá utilizar múltiples requisitos.

Un requisito podrá:

* constituir soporte funcional directo de un proceso;
* proporcionar contexto necesario para interpretarlo;
* participar en varios procesos;
* corresponder a mantenimiento;
* constituir soporte transversal;
* o no necesitar un proceso principal.

La utilización contextual de un requisito no deberá convertirlo automáticamente en requisito directo del proceso.

Del mismo modo, un requisito transversal podrá condicionar distintos procesos sin que estos absorban la responsabilidad funcional propia de dicho requisito.

Cuando una funcionalidad pueda habilitarse o deshabilitarse mediante Configuracion, los procesos afectados deberán respetar dicha disponibilidad cuando corresponda, sin convertir la resolución general de la habilitación funcional en un proceso independiente.

---

### 6.6. Relación con casos de uso

Los procesos podrán utilizarse posteriormente para identificar y organizar casos de uso.

Los casos de uso deberán describir interacciones.

No deberán sustituir el recorrido funcional del proceso.

---

### 6.7. Relación con diseño e implementación

Los procesos podrán utilizarse posteriormente como entrada para:

* diagramas de actividad;
* casos de uso;
* diagramas de secuencia;
* diseño de servicios;
* diseño de interfaces;
* definición de operaciones;
* pruebas funcionales;
* y procedimientos operativos.

La existencia de un proceso no implicará que deban generarse automáticamente todos estos artefactos.

---

## 7. Marco del catálogo de procesos

### 7.1. Resultado de la identificación y consolidación

El catálogo está formado por **17 procesos funcionales**, PRC-001 a PRC-017. Sus objetivos y límites se presentan en §9; la relación entre proceso, actividad, caso de uso y mecanismo transversal se establece en §§4–6. La inclusión en el catálogo no obliga a ejecutar todos los procesos en cada Empresa o recorrido.

---

### 7.2. Decisiones principales de consolidación

La consolidación confirma las siguientes separaciones:

**Titulo y Acta**

Las condiciones generales del Titulo y las condiciones concretas de un Acta pertenecen a recorridos diferentes.

**Incorporación, reconocimiento y acreditación**

Incorporar un Alumno, reconocer antecedentes y acreditar requisitos producen resultados diferentes.

**Practica, planificación, recursos y Desplazamiento**

Aunque se relacionan estrechamente, mantienen objetivos y recorridos propios.

**Convocatoria y situación académica**

La participación en Examen no equivale a la determinación de la situación académica completa.

**Traslado y cambio de titulación**

Un traslado cambia el contexto de Acta.

Un cambio de titulación modifica el contexto académico aplicable.

**Preparación y cierre de Acta**

La creación y preparación de un Acta y su finalización funcional constituyen procesos independientes.

**Asignaciones de seguridad y autorización**

Gestionar `UsuarioRol` y `PermisoRol` constituye proceso.

Comprobar autorización constituye mecanismo transversal.

**Configuracion y habilitación funcional**

Resolver la Configuracion efectiva y determinar la habilitación de una funcionalidad configurable constituyen mecanismos transversales.

No deberán convertirse por sí mismos en procesos independientes.

Los procesos afectados deberán utilizar la habilitación funcional cuando corresponda sin absorber la responsabilidad general de Configuracion.

---

### 7.3. Proceso económico

Las capacidades económicas se mantienen dentro de un único proceso:

`PRC-015 — Gestionar obligaciones económicas y Pagos`.

El proceso podrá comprender hechos relacionados con:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* situación económica;
* ajustes;
* devoluciones;
* compensaciones;
* Pagos externos;
* ApunteContable;
* ApunteCausante;
* y retribuciones.

La revisión detallada de `PRC-015` confirma actualmente esta granularidad.

Una división futura únicamente deberá realizarse si aparecen recorridos con identidad funcional independiente suficiente.

No deberá dividirse preventivamente.

---

### 7.4. Mecanismos excluidos como procesos

No forman parte del catálogo principal como procesos independientes:

* determinación de Normativa;
* resolución de Configuracion efectiva;
* determinación de habilitación funcional;
* autorización;
* autenticación;
* Auditoria;
* histórico funcional;
* clasificación mediante `Tipo`;
* determinación contextual de Fecha;
* validaciones aisladas;
* consultas;
* informes;
* exportaciones;
* ni mantenimiento CRUD.

---

### 7.5. Conocimiento histórico no incorporado

La existencia de una capacidad en documentación anterior no basta para añadirla al catálogo. La apertura, cancelación o reapertura de un Acta, la anulación de matrícula y el ciclo técnico de Usuario sólo justifican un proceso independiente si las fuentes vigentes y su identidad funcional lo requieren. Autenticación y gestión de credenciales conservan su nivel y responsabilidad propios.

---

### 7.6. Cierre funcional de Acta

El cierre funcional del Acta se expresa mediante RN-ACT-008, RF-ACT-006 y PRC-017. Su resultado se distingue de la situación individual de cada AlumnoActa. Una necesidad detectada en un proceso se comprueba y define primero en la fuente responsable, antes de propagar sus consecuencias.

---

## 8. Estructura de los procesos

### 8.1. Estructura mínima

Cada documento `PRC-NNN` deberá permitir identificar, como mínimo:

**Identificador**

Identificador documental estable del proceso.

**Nombre**

Denominación funcional del proceso.

**Objetivo**

Resultado funcional que pretende alcanzar.

**Inicio**

Hecho o condición que puede iniciar el proceso.

**Resultado**

Situación funcional obtenida cuando el proceso alcanza su finalidad.

**Participantes**

Personas, organizaciones, sistemas u otros participantes relevantes.

**Actividades principales**

Actividades necesarias para comprender el recorrido funcional.

**Decisiones y condiciones**

Condiciones que puedan modificar el recorrido.

**Excepciones**

Situaciones relevantes que puedan impedir, suspender, modificar o finalizar alternativamente el proceso.

**Requisitos funcionales relacionados**

Identificadores `RF-*` que proporcionan soporte funcional directo o contexto funcional relevante.

Cuando resulte necesario deberán distinguirse requisitos directos, estructurales y contextuales conforme a la responsabilidad real del proceso.

**Reglas relacionadas**

Identificadores `RN-*` que condicionan directa o contextualmente el proceso.

La relación con una regla no deberá convertir automáticamente dicha regla en responsabilidad propia del proceso.

**Procesos relacionados**

Otros procesos cuya relación resulte funcionalmente relevante.

---

### 8.2. Información adicional

Cuando aporte significado al proceso podrá incorporarse información relativa a:

* entradas;
* salidas;
* Estados;
* Fechas;
* recursos;
* lugares;
* Documentos;
* comunicaciones;
* consecuencias económicas;
* evidencias;
* Normativa;
* Configuracion;
* habilitación funcional;
* seguridad;
* histórico funcional;
* Auditoria;
* y otras condiciones relevantes.

No deberán añadirse secciones vacías únicamente para reproducir una plantilla.

---

### 8.3. Denominación

Los nombres de los procesos deberán expresar una acción funcional.

Se utilizará preferentemente un verbo en infinitivo.

Ejemplos:

* Gestionar;
* Crear;
* Incorporar;
* Reconocer;
* Determinar;
* Trasladar;
* Planificar;
* Asignar;
* Acreditar;
* Cerrar.

No será obligatorio comenzar todos los procesos por `Gestionar`.

Deberá utilizarse un verbo más específico cuando exprese mejor el resultado.

---

### 8.4. Identificadores

Los procesos utilizarán la forma:

`PRC-NNN`.

Los identificadores consolidados de esta versión son:

`PRC-001` a `PRC-017`.

El identificador:

* no expresa secuencia;
* no expresa prioridad;
* no expresa dependencia;
* y no expresa jerarquía.

---

## 9. Catálogo de procesos

### 9.1. Catálogo consolidado

El catálogo funcional consolidado está formado por:

| Identificador | Proceso                                                  |
|---------------|----------------------------------------------------------|
| [`PRC-001`](#92-prc-001--gestionar-las-condiciones-de-un-titulo) | Gestionar las condiciones de un Titulo                   |
| [`PRC-002`](#93-prc-002--crear-y-preparar-un-acta) | Crear y preparar un Acta                                |
| [`PRC-003`](#94-prc-003--incorporar-un-alumno-a-un-acta) | Incorporar un Alumno a un Acta                          |
| [`PRC-004`](#95-prc-004--gestionar-la-realización-de-una-practica) | Gestionar la realización de una Practica                 |
| [`PRC-005`](#96-prc-005--reconocer-antecedentes-académicos) | Reconocer antecedentes académicos                        |
| [`PRC-006`](#97-prc-006--gestionar-la-participación-en-una-convocatoria-de-examen) | Gestionar la participación en una convocatoria de Examen |
| [`PRC-007`](#98-prc-007--determinar-la-situación-académica-de-un-alumnoacta) | Determinar la situación académica de un AlumnoActa       |
| [`PRC-008`](#99-prc-008--trasladar-un-alumno-entre-actas) | Trasladar un Alumno entre Actas                          |
| [`PRC-009`](#910-prc-009--gestionar-un-cambio-de-titulación) | Gestionar un cambio de titulación                        |
| [`PRC-010`](#911-prc-010--planificar-y-reprogramar-una-actividad) | Planificar y reprogramar una actividad                   |
| [`PRC-011`](#912-prc-011--asignar-recursos-a-una-actividad) | Asignar recursos a una actividad                         |
| [`PRC-012`](#913-prc-012--gestionar-un-desplazamiento) | Gestionar un Desplazamiento                              |
| [`PRC-013`](#914-prc-013--acreditar-un-requisito-mediante-evidencia) | Acreditar un requisito mediante evidencia                |
| [`PRC-014`](#915-prc-014--gestionar-una-comunicación) | Gestionar una comunicación                               |
| [`PRC-015`](#916-prc-015--gestionar-obligaciones-económicas-y-pagos) | Gestionar obligaciones económicas y Pagos                |
| [`PRC-016`](#917-prc-016--gestionar-asignaciones-de-seguridad) | Gestionar asignaciones de seguridad                      |
| [`PRC-017`](#918-prc-017--cerrar-un-acta) | Cerrar un Acta                                          |

**Total: 17 procesos.**

---

### 9.2. PRC-001 — Gestionar las condiciones de un Titulo

**Objetivo general**

Definir, revisar y conservar las condiciones generales aplicables a la obtención de un Titulo.

El proceso deberá permitir considerar, cuando corresponda:

* condiciones de obtención;
* prerrequisitos;
* prácticas exigidas;
* exigencia de Examen;
* estructura aplicable;
* Normativa;
* evolución de las condiciones;
* e histórico funcional.

Las condiciones generales del Titulo deberán mantenerse diferenciadas de las condiciones concretas de cada Acta.

---

### 9.3. PRC-002 — Crear y preparar un Acta

**Objetivo general**

Crear un Acta asociada a un Titulo y establecer el contexto funcional necesario para permitir su posterior desarrollo.

El proceso podrá comprender:

* Titulo;
* Empresa responsable;
* condiciones concretas;
* Plantilla;
* Configuracion efectiva cuando resulte aplicable;
* Centros;
* planificación inicial;
* convocatoria prevista;
* adaptaciones permitidas;
* y demás elementos necesarios para preparar el Acta.

La mera creación técnica del registro no constituye por sí sola el objetivo completo del proceso.

---

### 9.4. PRC-003 — Incorporar un Alumno a un Acta

**Objetivo general**

Establecer la participación de un Alumno en un Acta mediante un `AlumnoActa` propio.

El proceso deberá considerar, cuando corresponda:

* condiciones de incorporación;
* prerrequisitos;
* información declarada;
* acreditaciones;
* antecedentes;
* planificación individual;
* funcionalidades configurables que condicionen la incorporación cuando resulten aplicables;
* consecuencias económicas;
* e histórico.

La incorporación no deberá absorber los procesos independientes de reconocimiento ni acreditación.

---

### 9.5. PRC-004 — Gestionar la realización de una Practica

**Objetivo general**

Preparar, realizar y conservar una realización concreta de Practica y las participaciones individuales correspondientes.

El proceso podrá considerar:

* ActaPractica;
* AlumnoActaPractica;
* Instructores;
* lugares;
* Buques;
* recursos;
* Fechas;
* condiciones de realización;
* participación;
* Resultado;
* y trazabilidad.

---

### 9.6. PRC-005 — Reconocer antecedentes académicos

**Objetivo general**

Determinar si un antecedente previamente obtenido puede utilizarse para satisfacer una condición posterior, conservando su procedencia y justificación.

El proceso deberá mantener diferenciados:

* existencia del antecedente;
* acreditación;
* reconocimiento;
* y satisfacción del requisito posterior.

Podrá utilizarse desde distintos cambios de contexto académico.

---

### 9.7. PRC-006 — Gestionar la participación en una convocatoria de Examen

**Objetivo general**

Gestionar la participación efectiva de un `AlumnoActa` en una convocatoria de Examen.

El proceso deberá mantener diferenciados:

* definición general del Examen;
* convocatoria prevista;
* convocatoria efectiva;
* participación;
* lugar;
* Fechas;
* condiciones;
* y Resultado.

---

### 9.8. PRC-007 — Determinar la situación académica de un AlumnoActa

**Objetivo general**

Determinar la situación académica de un `AlumnoActa` considerando conjuntamente las condiciones que realmente le resulten aplicables.

Podrá considerar:

* requisitos;
* prácticas;
* Examen;
* Resultados;
* reconocimientos;
* acreditaciones;
* antecedentes;
* y demás hechos académicos relevantes.

La situación académica no deberá deducirse de una única actividad aislada.

---

### 9.9. PRC-008 — Trasladar un Alumno entre Actas

**Objetivo general**

Trasladar un Alumno desde un Acta de origen a un Acta de destino conservando ambas participaciones y la relación histórica entre ellas.

El proceso deberá conservar:

* AlumnoActa de origen;
* AlumnoActa de destino;
* relación de traslado;
* antecedentes;
* consecuencias temporales;
* y consecuencias económicas cuando correspondan.

El traslado no deberá modificar retroactivamente la participación de origen.

---

### 9.10. PRC-009 — Gestionar un cambio de titulación

**Objetivo general**

Gestionar el paso del recorrido académico de un Alumno a un Titulo diferente.

El proceso deberá revisar las condiciones del nuevo contexto y conservar los antecedentes anteriores.

Los requisitos satisfechos anteriormente no deberán considerarse automáticamente satisfechos para el nuevo Titulo.

Cuando corresponda deberán aplicarse las reglas de reconocimiento.

---

### 9.11. PRC-010 — Planificar y reprogramar una actividad

**Objetivo general**

Coordinar temporalmente una actividad cuando necesite planificación y permitir su posterior reprogramación conservando el contexto relevante.

El proceso podrá considerar:

* Fecha;
* EventoCalendario;
* duración;
* participantes;
* lugares;
* recursos;
* Recordatorios;
* Notificaciones;
* y dependencias.

`EventoCalendario` no deberá sustituir al hecho funcional planificado.

---

### 9.12. PRC-011 — Asignar recursos a una actividad

**Objetivo general**

Identificar, validar y asignar los recursos necesarios para una actividad durante el periodo completo en que deban permanecer comprometidos.

El proceso deberá considerar, cuando corresponda:

* adecuación;
* disponibilidad;
* compatibilidad;
* vigencia;
* periodo de compromiso;
* condiciones específicas del Recurso;
* y contexto de utilización.

La condición de Recurso deberá mantenerse contextual.

---

### 9.13. PRC-012 — Gestionar un Desplazamiento

**Objetivo general**

Gestionar un traslado funcionalmente relevante de Personas o recursos entre un origen y un destino.

El proceso podrá conservar:

* origen;
* destino;
* Fechas;
* actividad causante;
* recursos;
* Personas;
* funciones;
* Estado;
* compatibilidades;
* y demás contexto necesario.

No todo movimiento físico deberá convertirse en Desplazamiento.

La gestión funcional de Desplazamientos podrá depender de la habilitación correspondiente para la Empresa cuando así lo establezca Configuracion.

La deshabilitación de esta funcionalidad no deberá eliminar hechos históricos de Desplazamiento previamente registrados.

---

### 9.14. PRC-013 — Acreditar un requisito mediante evidencia

**Objetivo general**

Determinar, obtener, comprobar y conservar la evidencia necesaria para acreditar un requisito o hecho.

El proceso deberá mantener diferenciados:

* Documento;
* evidencia;
* validez;
* vigencia;
* acreditación;
* reconocimiento;
* y satisfacción del requisito.

La existencia de un Documento no implicará automáticamente cumplimiento.

---

### 9.15. PRC-014 — Gestionar una comunicación

**Objetivo general**

Generar, dirigir, programar, realizar y conservar una comunicación derivada de un hecho funcional.

El proceso deberá permitir considerar individualmente:

* origen;
* destinatario;
* canal;
* destino efectivo;
* programación;
* intentos;
* reintentos;
* Resultado;
* Fechas;
* y conservación histórica.

La disponibilidad de comunicaciones opcionales podrá depender de Configuracion.

Una comunicación obligatoria por Normativa, requisito mínimo u otra regla no configurable no deberá quedar anulada por una deshabilitación funcional.

Los cambios posteriores de Plantilla, preferencias o datos de contacto no deberán reinterpretar comunicaciones ya realizadas.

---

### 9.16. PRC-015 — Gestionar obligaciones económicas y Pagos

**Objetivo general**

Gestionar los hechos económicos derivados de los recorridos funcionales.

La gestión económica interna podrá encontrarse deshabilitada para una Empresa conforme a Configuracion.

Cuando no resulte aplicable, la ausencia de ObligacionEconomica, Pago, PagoObligacion o ApunteContable internos no deberá interpretarse por sí sola como incumplimiento de otros procesos.

El proceso podrá comprender:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* situación económica;
* precio del curso;
* tasa oficial;
* ajustes;
* devoluciones;
* compensaciones;
* Pagos externos;
* ApunteContable;
* ApunteCausante;
* retribuciones;
* y demás hechos económicos aplicables.

La existencia de un Pago no deberá implicar automáticamente:

* satisfacción completa de una obligación;
* generación de ApunteContable;
* ni modificación de la situación académica.

---

### 9.17. PRC-016 — Gestionar asignaciones de seguridad

**Objetivo general**

Gestionar las asignaciones de Roles a Usuarios y de Permisos a Roles conservando la información necesaria para determinar posteriormente la autorización efectiva.

El proceso comprende principalmente:

* UsuarioRol;
* PermisoRol;
* asignación;
* modificación;
* baja;
* reactivación;
* vigencia;
* ámbito;
* Estado;
* origen;
* Usuario asignador;
* y trazabilidad.

No deberá absorber:

* autenticación;
* gestión de credenciales;
* sesión;
* mantenimiento general de Usuario;
* ni comprobación de autorización de cada operación.

La autorización efectiva constituye un mecanismo transversal.

La autorización deberá mantenerse diferenciada de la habilitación funcional.

Una autorización positiva no deberá habilitar una funcionalidad deshabilitada, y una funcionalidad habilitada no deberá conceder por sí sola autorización.

---

### 9.18. PRC-017 — Cerrar un Acta

**Objetivo general**

Finalizar el recorrido general de un Acta conservando información suficiente para determinar qué actividades fueron desarrolladas y qué condiciones resultaron aplicadas.

El cierre general de un Acta no deberá implicar automáticamente que todos sus `AlumnoActa` hayan completado satisfactoriamente su recorrido individual.

Cada `AlumnoActa` deberá conservar su propia situación académica.

El proceso deberá preservar el contexto histórico del Acta cerrada.

Las condiciones no aplicables deberán mantenerse diferenciadas de las condiciones aplicables incumplidas.

La Configuracion posterior no deberá reinterpretar la aplicabilidad histórica utilizada para determinar el cierre.

---

### 9.19. Clasificación funcional

A efectos de comprensión, los procesos podrán agruparse funcionalmente.

#### 9.19.1. Recorrido formativo

* `PRC-001`;
* `PRC-002`;
* `PRC-003`;
* `PRC-004`;
* `PRC-006`;
* `PRC-007`;
* `PRC-017`.

#### 9.19.2. Modificación o reinterpretación del recorrido académico

* `PRC-005`;
* `PRC-008`;
* `PRC-009`.

#### 9.19.3. Soporte funcional transversal

* `PRC-010`;
* `PRC-011`;
* `PRC-012`;
* `PRC-013`;
* `PRC-014`;
* `PRC-015`;
* `PRC-016`.

Esta clasificación:

* no forma parte del identificador;
* no establece jerarquía;
* no establece secuencia;
* y no obliga a ejecutar conjuntamente los procesos agrupados.

---

## 10. Cobertura y trazabilidad

### 10.1. Responsabilidad de la trazabilidad

La relación se interpreta en ambos sentidos: PRC → RF → RN y RF/RN → PRC. Un proceso podrá tener soporte directo, estructural y contextual; utilizar una capacidad transversal no absorbe su responsabilidad.

Esta edición coordina el marco con los catálogos vigentes y conserva los diecisiete procesos identificados. No declara una nueva revisión exhaustiva de todas las correspondencias individuales ni una prueba de software. Cada relación concreta debe justificarse en el documento del proceso y sus fuentes responsables.

### 10.2. Soporte PRC → RF

Los objetivos de PRC-001 a PRC-017 se mantienen en §9. Los requisitos relacionados se identifican en sus fichas individuales, distinguiendo soporte directo, estructural y contextual. La existencia de una ficha o su estado documental no acredita que el recorrido esté implementado o probado.

### 10.3. Revisión RF → PRC

RF-000 contiene **136 requisitos funcionales activos** y conserva RF-DOC-014 como identificador retirado. El número de requisitos no equivale al número de procesos.

Un requisito puede corresponder a un proceso, mantenimiento, consulta, mecanismo transversal, histórico, administración, seguridad, Configuracion, habilitación funcional, Auditoria o capacidad auxiliar. Su ausencia de un proceso principal no demuestra falta de cobertura.

RF-CFG-004 define disponibilidad funcional transversal; RF-CFG-009 concreta la aplicabilidad por Empresa. No generan por sí solos nuevos procesos. Los requisitos incorporados al catálogo no se consideran contrastados contra todos los procesos únicamente por actualizar este recuento.

### 10.4. Relación con las reglas de negocio

DOM-002 contiene **218 reglas activas** y conserva RN-DOC-018 como identificador retirado. Cada proceso utiliza las reglas pertinentes a su inicio, decisiones, excepciones y resultado.

Una regla puede establecer una restricción conceptual, validación, mantenimiento, clasificación, histórico, seguridad, Configuracion, habilitación funcional, Auditoria o condición transversal sin requerir un proceso propio. RN-CFG-008 regula disponibilidad opcional sin crear un proceso independiente. Regla sin proceso directo no equivale a regla sin cobertura.

La trazabilidad principal entre requisitos y reglas corresponde a RF-000. La calidad y los escenarios no funcionales se consultan en RNF-000, cuyo estado inicial es En elaboración; su creación no acredita pruebas.

### 10.5. Recuento y alcance de la comprobación

| Elemento | Cantidad | Interpretación |
|---|---:|---|
| Reglas RN activas de DOM-002 | 218 | Recuento de la fuente; RN-DOC-018 retirado se excluye. |
| Requisitos RF activos de RF-000 | 136 | Recuento de la fuente; RF-DOC-014 retirado se excluye. |
| Procesos catalogados | 17 | Identificadores PRC-001 a PRC-017 y sus objetivos en §9. |

El recuento no demuestra cobertura exhaustiva, ausencia de incidencias ni equivalencia entre reglas, requisitos y procesos. La comprobación de un objetivo general no sustituye la revisión de los flujos, alternativas y correspondencias de su ficha detallada.

### 10.6. Procedencia y evidencia

El catálogo conserva la identidad funcional de los diecisiete procesos. El conocimiento histórico sólo aporta contraste; las fuentes vigentes determinan su interpretación. Una conclusión de cobertura deberá indicar fuentes, versiones, correspondencias comprobadas y límites. No se recuperan automáticamente estructuras, nombres o decisiones sustituidas.

### 10.7. Estabilidad e interpretación del catálogo

Se mantienen PRC-001 a PRC-017, sin altas, bajas, fusiones, divisiones ni renumeraciones por esta coordinación. Esto expresa continuidad documental, no certifica que todos los documentos detallados estén actualizados frente a cada cambio de dominio o requisito.

Configuracion, habilitación funcional y autorización conservan sus responsabilidades transversales. Una consulta, valoración económica o registro auxiliar no se convierte automáticamente en proceso nuevo; se evalúa su identidad y su relación con el proceso existente.

### 10.8. Nuevas necesidades

Antes de ampliar el catálogo se determinará si la necesidad es actividad de un proceso existente, excepción, decisión, mantenimiento, consulta, mecanismo transversal, caso de uso, habilitación o proceso nuevo. Sólo una identidad procesal suficiente justifica un nuevo identificador, sin renumerar los existentes.

---

## 11. Referencias

### 11.1. Gobierno y nomenclatura

* [ARQ-000 — Marco de documentación y gobierno de la arquitectura](../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md).
* [NOM-000 — Nomenclatura general del proyecto](../01-nomenclatura/NOM-000-Nomenclatura-General.md).
* [NOM-001 — Nomenclatura documental](../01-nomenclatura/NOM-001-Nomenclatura-Documental.md).

---

### 11.2. Dominio

* [DOM-000 — Mapa del dominio](../02-dominio/DOM-000-Mapa-Dominio.md).
* [DOM-001 — Glosario del dominio](../02-dominio/DOM-001-Glosario-Dominio.md).
* [DOM-002 — Reglas de negocio del dominio](../02-dominio/DOM-002-Reglas-Negocio-Dominio.md).
* [DOM-003 — Modelo conceptual del dominio](../02-dominio/DOM-003-Modelo-Conceptual-Dominio.md).

---

### 11.3. Requisitos

* [RF-000 — Marco y catálogo de requisitos funcionales](../03-requisitos/RF-000-Marco-y-Catalogo-de-Requisitos-Funcionales.md).
* [RNF-000 — Requisitos no funcionales](../03-requisitos/RNF-000-Marco-y-Catalogo-de-Requisitos-No-Funcionales.md).

---

### 11.4. Documentos derivados

Los procesos individuales mantienen los identificadores PRC-001 a PRC-017, sus nombres y objetivos del §9. El [índice de procesos](README.md) identifica los documentos efectivamente incluidos en este conjunto.

Cada ficha detallada deberá conservar objetivo, inicio, resultado, participantes, actividades, decisiones, excepciones y relaciones pertinentes con RF, RN, conceptos y otros procesos. Un objetivo resumido del catálogo no sustituye ese desarrollo ni acredita su ejecución.

---

