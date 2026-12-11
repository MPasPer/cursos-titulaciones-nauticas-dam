# CU-000 — Marco General de Casos de Uso

| Campo                       | Valor                                                                                                                                                                                                                                |
| --------------------------- |--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| **Documento**               | Marco General de Casos de Uso                                                                                                                                                                                                        |
| **Identificador**           | `CU-000`                                                                                                                                                                                                                             |
| **Versión** | 1.1 |
| **Estado**                  | Consolidado                                                                                                                                                                                                                          |
| **Autor**                   | Miguel Angel Pastora Pereila                                                                                                                                                                                                         |
| **Fecha de creación**       | 2026-08-25                                                                                                                                                                                                                           |
| **Última revisión** | 2026-11-16 |
| **Descripción**             | Define el marco común para identificar, organizar, documentar, relacionar y trasladar a UML los casos de uso del proyecto.                                                                                                           |
| **Documentos relacionados** | `ARQ-000`, `NOM-000`, `NOM-001`, `NOM-002`, `NOM-004`, `NOM-003`, `Nomenclatura-Reducida`, `DOM-000` a `DOM-003`, `RF-000`, `PRC-000` a `PRC-017`, `DA-000`, `DS-000`, `Plantilla-Caso-de-Uso.md`, `Hoja-de-Ruta-Maestra-Documentacion-FAVM.md` |
| **Dependencias**            | Marco documental, nomenclatura, dominio, requisitos y procesos vigentes                                                                                                                                                              |
| **Palabras clave**          | casos de uso, actores, UML, trazabilidad, include, extend, Visual Paradigm 17                                                                                                                                                        |

---

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Naturaleza de `CU-000`](#2-naturaleza-de-cu-000)
3. [3. Alcance](#3-alcance)
4. [4. Principios generales](#4-principios-generales)
5. [5. Identificación de los casos de uso](#5-identificación-de-los-casos-de-uso)
6. [6. Organización documental](#6-organización-documental)
7. [7. Grupos funcionales](#7-grupos-funcionales)
8. [8. Criterios para identificar un caso de uso](#8-criterios-para-identificar-un-caso-de-uso)
9. [9. Actores](#9-actores)
10. [10. Trazabilidad](#10-trazabilidad)
11. [11. Estructura documental de un caso de uso](#11-estructura-documental-de-un-caso-de-uso)
12. [12. Prioridad y estado](#12-prioridad-y-estado)
13. [13. Relaciones entre casos de uso](#13-relaciones-entre-casos-de-uso)
14. [14. Criterios para `<<include>>`](#14-criterios-para-include)
15. [15. Criterios para `<<extend>>`](#15-criterios-para-extend)
16. [16. Asociaciones entre actores y casos de uso](#16-asociaciones-entre-actores-y-casos-de-uso)
17. [17. Diagramas de casos de uso](#17-diagramas-de-casos-de-uso)
18. [18. Diagramas de actividad](#18-diagramas-de-actividad)
19. [19. Diagramas de secuencia](#19-diagramas-de-secuencia)
20. [20. Correspondencia UML e implementación](#20-correspondencia-uml-e-implementación)
21. [21. Relación con dominio, requisitos y procesos](#21-relación-con-dominio-requisitos-y-procesos)
22. [22. Uso de documentación anterior e histórica](#22-uso-de-documentación-anterior-e-histórica)
23. [23. Proceso de creación y revisión de casos de uso](#23-proceso-de-creación-y-revisión-de-casos-de-uso)
24. [24. Evolución de la plantilla](#24-evolución-de-la-plantilla)
25. [25. Criterios de calidad del catálogo de casos de uso](#25-criterios-de-calidad-del-catálogo-de-casos-de-uso)
26. [26. Estado y evolución del marco](#26-estado-y-evolución-del-marco)

Accesos específicos: [actores canónicos](#95-bis-criterio-operativo-vigente-para-actores-de-gestión), [estados documentales](#122-estado-documental), [guías separadas](#2011-guías-específicas-de-implementación) y [48 criterios de calidad](#25-criterios-de-calidad-del-catálogo-de-casos-de-uso).

---

## 1. Propósito

Este documento establece el marco común para la familia documental de casos de uso del proyecto.

Su finalidad es asegurar que los casos de uso se identifiquen, documenten, organicen y relacionen de manera coherente antes de expresarlos posteriormente mediante modelado UML y materializarlos, cuando corresponda, mediante la herramienta de referencia.

El marco pretende evitar especialmente:

* crear casos de uso a partir de pantallas, clases o entidades sin que exista un objetivo funcional real;
* convertir automáticamente cada proceso o requisito en un caso de uso;
* confundir actores UML con roles, permisos o entidades del dominio;
* utilizar `<<include>>` o `<<extend>>` únicamente porque exista alguna relación funcional entre dos casos;
* crear diagramas UML que no aporten información adicional;
* introducir prematuramente decisiones de implementación;
* reproducir sin revisión la estructura de los antiguos casos de uso V2;
* y mantener varias fuentes documentales paralelas para una misma decisión.

Los casos de uso deberán derivarse principalmente de las necesidades funcionales expresadas por los actores y mantenerse trazables con los requisitos, reglas de negocio, procesos y conceptos del dominio que los sustentan.

---

## 2. Naturaleza de `CU-000`

`CU-000` es un documento de marco de la familia `CU`.

Aunque utiliza el identificador reservado `CU-000`, no representa un caso de uso funcional ejecutado por un actor y, por tanto, no debe convertirse posteriormente en un elemento UML `Use Case`.

Su utilización queda justificada porque existe conocimiento común a toda la familia que debe definirse una sola vez antes de crear los casos de uso individuales.

`CU-000` establece, entre otros aspectos:

* la organización documental de la familia;
* las reglas generales de identificación;
* los criterios para determinar qué constituye un caso de uso;
* el tratamiento de actores;
* la trazabilidad;
* las relaciones entre casos de uso;
* los criterios para `<<include>>` y `<<extend>>`;
* los criterios para decidir qué diagramas UML son necesarios;
* y las reglas canónicas que deberán conservarse en cualquier materialización UML.

Las reglas comunes definidas en este documento no deberán repetirse íntegramente en cada `CU-NNN`.

Cada caso individual deberá documentar únicamente la información específica que le corresponda y referenciar el marco cuando resulte necesario.

---

## 3. Alcance

Este marco se aplica a todos los documentos funcionales de la familia:

`CU-NNN`

y a los documentos auxiliares de catálogo, índice y navegación contenidos en:

`documentacion/05-casos-uso/CU-00-indices/`

Comprende:

* identificación y nomenclatura;
* organización por grupos funcionales;
* actores;
* objetivos funcionales;
* flujos;
* alternativas y excepciones;
* precondiciones y postcondiciones;
* trazabilidad;
* relaciones entre casos de uso;
* criterios UML;
* criterios para diagramas;
* y correspondencia UML canónica.

Este documento no define:

* clases;
* atributos;
* métodos;
* tablas;
* columnas;
* claves;
* migraciones;
* controladores;
* endpoints;
* servicios de implementación;
* pantallas concretas;
* arquitectura Laravel;
* implementación Android o Java;
* ni decisiones físicas de base de datos.

Cuando alguno de estos elementos resulte necesario posteriormente, deberá definirse en la familia documental o fase de diseño correspondiente.

---

## 4. Principios generales

### 4.1. Orientación a objetivos

Un caso de uso representa un objetivo funcional que un actor externo pretende alcanzar mediante su interacción con el Sistema.

La existencia de una entidad, clase, pantalla, operación CRUD, requisito, regla o proceso no implica por sí sola que deba existir un caso de uso independiente.

### 4.2. Frontera del sistema

Los casos de uso describen interacciones entre agentes externos y el Sistema.

Los elementos internos del propio sistema no son actores UML.

Por tanto, no deberán utilizarse como actores:

* servicios internos;
* repositorios;
* clases;
* entidades;
* componentes internos;
* mecanismos de auditoría;
* procesos técnicos internos;
* ni el propio `Sistema`.

### 4.3. Independencia de implementación

Los casos de uso deben describir comportamiento funcional.

No deberán condicionarse prematuramente por:

* Laravel;
* Eloquent;
* API REST;
* Android;
* Java;
* Kotlin;
* SQL;
* estructura física de tablas;
* controladores;
* rutas;
* servicios técnicos;
* repositorios;
* ni componentes de interfaz concretos.

Una decisión técnica posterior podrá implementar un caso de uso, pero no deberá redefinir su objetivo funcional.

### 4.4. Fuente documental responsable

Los casos de uso no sustituyen a:

* las reglas de negocio;
* los requisitos funcionales;
* los procesos;
* el modelo de dominio;
* ni las normas de nomenclatura.

Cuando una regla ya esté definida canónicamente en otra familia documental, el caso de uso deberá referenciarla y explicar únicamente su efecto particular cuando sea necesario.

### 4.5. Trazabilidad antes que duplicación

La documentación deberá favorecer relaciones explícitas entre documentos frente a la repetición íntegra de contenido.

La cadena general prevista es:

`DOM / RN → RF → PRC → CU → UML/diseño → pruebas`

La cadena anterior es orientativa y no constituye una secuencia documental obligatoria para todos los elementos.

No deberá interpretarse que todo requisito funcional necesite un proceso intermedio antes de poder materializarse mediante casos de uso.

Podrán existir, según la naturaleza funcional analizada:

- requisitos relacionados directamente con uno o varios casos de uso;
- requisitos que se materialicen principalmente mediante procesos y posteriormente mediante casos de uso;
- procesos que necesiten varios casos de uso;
- casos de uso que participen en varios procesos;
- capacidades de mantenimiento o administración que necesiten casos de uso sin constituir procesos principales;
- y mecanismos o actividades internas que no necesiten convertirse en casos de uso.

Por tanto, la relación entre `RN`, `RF`, `PRC` y `CU` deberá determinarse mediante trazabilidad funcional y no mediante una correspondencia obligatoria uno a uno ni una cadena rígida.

### 4.6. Evolución controlada

La familia de casos de uso es documentación viva.

Un caso podrá posteriormente:

* corregirse;
* dividirse;
* fusionarse;
* reclasificarse;
* cambiar de grupo funcional;
* adquirir o perder relaciones con otros casos;
* requerir un nuevo diagrama;
* o dejar de considerarse un caso de uso independiente.

Estas modificaciones deberán conservar la coherencia documental y la trazabilidad correspondiente.

---

## 5. Identificación de los casos de uso

### 5.1. Formato

Los casos de uso funcionales utilizarán identificadores globales con el formato:

`CU-NNN`

Ejemplos:

`CU-001`

`CU-017`

`CU-042`

El número identifica de manera estable al caso de uso dentro de la familia documental.

### 5.2. Numeración global

La numeración no se reinicia por grupo funcional.

No deberá utilizarse como identificador activo el antiguo formato compuesto por grupo y número local, por ejemplo:

`CU-03-17`

El grupo funcional constituye una clasificación independiente de la identidad documental.

### 5.3. Estabilidad del identificador

Una vez asignado un identificador a un caso de uso consolidado, un cambio de grupo funcional no deberá provocar automáticamente un cambio de identificador.

La estabilidad del identificador permite conservar trazabilidad con:

* requisitos;
* procesos;
* reglas;
* otros casos de uso;
* modelos UML;
* diagramas;
* pruebas;
* y referencias documentales posteriores.

### 5.4. `CU-000`

`CU-000` queda reservado para este Marco General de Casos de Uso.

No representa el primer caso funcional del catálogo.

El primer caso funcional utilizará `CU-001`.

### 5.5. Nombre físico de los documentos

Los documentos funcionales utilizarán el formato:

`CU-NNN-Titulo-del-Caso.md`

El título deberá expresar de manera breve y reconocible el objetivo funcional representado.

---

## 6. Organización documental

La familia se ubicará bajo:

`documentacion/05-casos-uso/`

La organización separa el marco y la navegación de las fichas funcionales:

| Ruta bajo `documentacion/05-casos-uso/` | Responsabilidad |
|---|---|
| `CU-00-indices/` | CU-000, índice de la familia y matrices justificadas. |
| Carpetas de grupo recogidas en §7 | Fichas CU-NNN según su objetivo principal, con numeración global. |

La clasificación del §7 no declara que todas las carpetas o fichas estén presentes en cualquier selección de entrega. Los índices de cada conjunto identifican los archivos efectivamente incluidos.

`CU-00-indices/` constituye una carpeta organizativa.

El código `CU-00` tiene exclusivamente finalidad organizativa y no constituye un identificador documental de la familia `CU`.

Esta carpeta podrá contener:

- `CU-000-Marco-General-Casos-de-Uso.md`, como documento marco formal de la familia;
- `README.md`, como punto de entrada, índice general navegable y catálogo resumido de los casos de uso;
- matrices de trazabilidad propias de la familia, cuando resulte necesario formalizarlas;
- y otros documentos transversales de navegación o control que resulten necesarios.

El archivo `README.md` de `CU-00-indices/` deberá permitir localizar los casos de uso y ofrecer una visión resumida del catálogo sin convertirse en una segunda fuente de definición funcional.

Podrá incluir, para cada caso de uso:

- identificador;
- título;
- descripción breve;
- actor principal;
- grupo funcional;
- estado;
- y enlace al documento correspondiente.

La descripción incluida en el índice deberá ser deliberadamente breve. La definición funcional completa seguirá siendo responsabilidad del documento `CU-NNN` correspondiente.

`README.md` no pertenece a la familia documental `CU`, no dispone de identificador documental propio y no deberá utilizar la cabecera estándar de los documentos `CU-NNN`.

La existencia de un documento dentro de `CU-00-indices/` no lo convierte automáticamente en un caso de uso funcional.

---

## 7. Grupos funcionales

Los grupos funcionales comprenden los iniciales y sus ampliaciones justificadas:

| Grupo                          | Ámbito inicial                                                              |
| ------------------------------ | --------------------------------------------------------------------------- |
| `CU-01-seguridad-acceso`       | Seguridad, autenticación, acceso y gestión funcional relacionada            |
| `CU-02-personas-contactos`     | Personas y mecanismos de contacto                                           |
| `CU-03-alumnos-instructores`   | Funcionalidad específica de alumnos e instructores                          |
| `CU-04-titulos`                | Gestión funcional de títulos                                                |
| `CU-05-actas`                  | Gestión funcional de actas                                                  |
| `CU-06-practicas`              | Prácticas, requisitos y participación                                       |
| `CU-07-examenes`               | Exámenes y resultados                                                       |
| `CU-08-recursos-logistica`     | Recursos y logística                                                        |
| `CU-09-tipos-configuracion`    | Tipos y configuración                                                       |
| `CU-10-economia`               | Obligaciones económicas, pagos y demás operaciones económicas               |
| `CU-11-calendario`             | Calendario y eventos                                                        |
| `CU-12-notificaciones`         | Notificaciones y comunicaciones                                             |
| `CU-13-auditoria`              | Consulta y funcionalidad relacionada con auditoría                          |
| `CU-14-informes-exportaciones` | Informes y exportaciones                                                    |
| `CU-15-administracion`         | Funciones administrativas que no correspondan justificadamente a otro grupo |
| `CU-16-gestion-documental` | Objetivos de documentación, evidencias y relaciones documentales |

Los grupos constituyen una ayuda para organización y navegación.

No determinan por sí solos:

* prioridad;
* actor;
* orden de ejecución;
* dependencia;
* proceso;
* requisito;
* relación UML;
* ni secuencia funcional.

Esta clasificación podrá evolucionar cuando el análisis de los casos reales demuestre que otra organización resulta más adecuada.

Un cambio de grupo no deberá alterar automáticamente el identificador de un caso de uso existente.

---

## 8. Criterios para identificar un caso de uso

Antes de crear un nuevo `CU-NNN` deberá comprobarse que existe un objetivo funcional suficientemente autónomo.

Un candidato será normalmente un caso de uso cuando:

1. exista un actor externo identificable;
2. ese actor persiga un resultado funcional;
3. exista una interacción relevante con el Sistema;
4. el resultado tenga valor observable para el actor o para una parte interesada externa;
5. el objetivo pueda describirse sin depender de una tecnología concreta;
6. y su separación aporte claridad funcional y trazabilidad.

No deberá crearse automáticamente un caso de uso únicamente porque exista:

* una tabla;
* una clase;
* una entidad;
* un método;
* una pantalla;
* un formulario;
* una operación CRUD;
* una regla de negocio;
* un requisito;
* una actividad interna;
* un paso de un proceso;
* una notificación técnica;
* un servicio;
* un repositorio;
* o una tarea automática interna.

Cuando un candidato sea demasiado pequeño o solo represente un paso interno necesario para alcanzar otro objetivo, deberá estudiarse su integración dentro de otro caso de uso.

Cuando un candidato reúna varios objetivos funcionales independientes, deberá estudiarse su división.

La decisión se adoptará atendiendo al comportamiento funcional real y no únicamente a la estructura documental anterior.

### 8.1. Actividades automáticas y casos de uso

La existencia de una actividad automática dentro de un proceso no implica por sí sola la existencia de un caso de uso independiente.

Una actividad ejecutada íntegramente dentro de la frontera del Sistema, sin interacción funcional con un actor externo, podrá formar parte de:

- un proceso;
- una regla de negocio;
- un mecanismo transversal;
- una operación interna;
- o posteriormente una realización de diseño,

sin constituir necesariamente un caso de uso UML.

Cuando una actuación automática sea provocada por un agente realmente externo al sistema, deberá analizarse si dicho agente constituye un actor UML y si existe una interacción con objetivo funcional suficiente para justificar un caso de uso.

No deberá crearse un actor artificial denominado `Sistema`, `Proceso automático`, `Auditoria` u otro elemento interno únicamente para justificar la existencia de un caso de uso.

---

## 9. Actores

### 9.1. Concepto

Un actor representa un agente externo a la frontera del Sistema que interactúa con el sistema para alcanzar un objetivo o colaborar en su realización.

Actor UML y entidad de dominio son conceptos diferentes.

Una misma denominación podrá aparecer en ambos ámbitos cuando exista justificación funcional, pero deberá mantenerse clara la diferencia conceptual.

### 9.2. Actor principal

El actor principal es el agente externo que persigue o inicia el objetivo principal del caso de uso.

Cada caso deberá identificarlo cuando exista un actor principal claro.

### 9.3. Actores secundarios

Un actor secundario participa desde fuera de la frontera del sistema en el desarrollo del caso de uso, aunque no persiga su objetivo principal.

Solo se documentarán cuando exista una interacción real relevante.

### 9.4. Actor y `Usuario`

`Usuario` representa la identidad de acceso al sistema.

No toda entidad `Persona` tiene que disponer necesariamente de un `Usuario`, ni todo `Usuario` tiene que representar automáticamente un actor funcional diferente.

La identidad de acceso, la autorización de seguridad y la validez funcional deberán mantenerse diferenciadas.

Cuando una actuación requiera acceso mediante cuenta:

- `Usuario` representará la identidad de acceso;
- la autorización efectiva deberá derivarse de las asignaciones de seguridad aplicables mediante `UsuarioRol`, `Rol`, `PermisoRol` y `Permiso`;
- y las precondiciones, reglas de negocio y demás condiciones funcionales determinarán si la actuación resulta válida dentro del dominio.

Una autorización positiva no implicará por sí sola validez funcional.

Del mismo modo, una función académica, profesional, organizativa o contextual del dominio no deberá convertirse artificialmente en `Rol` ni incorporarse al nombre del actor únicamente para expresar autorización.

No deberán crearse actores artificiales incorporando permisos al nombre únicamente para expresar autorización.

### 9.5. Actores de referencia y candidatos

Usuario, Gestor y Administrador del Sistema son actores canónicos utilizados por casos de uso vigentes, con las responsabilidades y descripciones de §9.5 bis. Su existencia no los convierte en actores universales ni en una jerarquía automática.

Alumno permanece como sujeto académico por defecto e Instructor sólo adquiere participación externa propia cuando un objetivo real la justifique. Responsable contable, Coordinador de formación, organismos, sistemas o temporizadores externos conservan carácter candidato mientras no se confirme una interacción funcional autónoma.

La lista es abierta. Un candidato no se convierte en actor adoptado por figurar aquí, por ser una clase o por disponer de un Rol. Cada incorporación requiere una fuente funcional responsable y mantiene la identidad de los actores ya confirmados.

---

### 9.5 bis. Criterio operativo vigente para actores de gestión

En el ámbito funcional actualmente documentado, `Gestor` constituye el actor de referencia para los objetivos ordinarios de gestión, planificación, organización, coordinación, control y registro que deban realizarse mediante el Sistema.

Este criterio no convierte a `Gestor` en un actor universal ni sustituye la autorización efectiva. Cada caso de uso deberá seguir comprobando que el objetivo concreto pertenece a su ámbito funcional y que la actuación se encuentra autorizada.

**Documentation UML canónica de `Gestor`:**

`Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.`

Esta `Documentation` deberá reutilizarse cuando el mismo Actor UML `Gestor` participe en distintos casos o vistas. El papel concreto que desempeñe en cada objetivo se documentará en el caso y en su asociación, sin redefinir la identidad del Actor.

**Documentation UML canónica de `Usuario`:**

`Actor funcional externo que interactúa con el Sistema mediante una identidad de acceso cuando el objetivo representado requiere su participación directa, manteniéndose diferenciado de la Persona, de los papeles funcionales que pueda desempeñar y de la autorización efectiva aplicable a cada actuación.`

Esta `Documentation` deberá reutilizarse cuando `Usuario` actúe como Actor UML. El contexto concreto se documentará en el Use Case y en la asociación correspondiente, sin crear variantes del Actor por caso de uso.

`Administrador del Sistema` se reserva para objetivos administrativos de mayor alcance, sensibles o potencialmente peligrosos para la integridad, seguridad o gobierno del Sistema, cuando la documentación responsable atribuya expresamente esa responsabilidad a dicho actor. Una misma Persona que pueda desempeñar ambas funciones deberá actuar bajo el contexto funcional y de autorización correspondiente.

**Documentation UML canónica de `Administrador del Sistema`:**

`Actor funcional externo que actúa bajo el contexto administrativo correspondiente para iniciar y realizar actuaciones de administración del Sistema que requieran dicha responsabilidad, sin que su condición implique por sí misma autorización universal ni equivalencia con otros papeles funcionales que pueda desempeñar la misma persona.`

Esta `Documentation` se reutiliza en todas las vistas en que participe este Actor; la responsabilidad concreta se describe en el caso de uso y en su asociación.

`Instructor` podrá adquirir participación interactiva en casos concretos cuando una Empresa permita que intervenga directamente en operaciones académicas u operativas, por ejemplo registrar o modificar Resultados o controlar actuaciones de Practica. Esa posibilidad no desplaza la responsabilidad general del `Gestor` sobre la organización y coordinación, ni convierte al Instructor en actor universal de planificación.

`Alumno` se mantendrá, en el estado funcional actual del proyecto, como sujeto o contexto académico afectado cuando corresponda y no como actor UML por defecto. Solo deberá incorporarse como actor de un caso de uso futuro cuando una fuente responsable establezca una interacción externa propia, necesaria y suficientemente autónoma.

Por tanto, al identificar nuevos casos de uso deberá distinguirse siempre entre:

* responsabilidad funcional ordinaria de gestión;
* autorización efectiva;
* administración elevada o sensible;
* participación especializada del Instructor;
* y condición del Alumno como sujeto del dominio o como eventual actor externo.

---

### 9.6. Denominaciones no adoptadas actualmente

No se utilizarán inicialmente como actores:

* `Secretaría`;
* `Personal`;
* `Representante de Empresa`;
* `Representante de Centro`.

Solo deberán reconsiderarse si el análisis de un caso de uso futuro demuestra que representan realmente un agente externo funcionalmente diferenciado y que su incorporación aporta información necesaria al modelo.

### 9.7. Elementos que no son actores

No son actores del Sistema:

* `Sistema`;
* entidades de dominio;
* clases;
* servicios;
* repositorios;
* mecanismos internos de auditoría;
* bases de datos;
* componentes internos;
* ni procesos ejecutados enteramente dentro de la frontera del sistema.

Un sistema u organismo externo sí podrá ser actor cuando exista una interacción real entre ambos sistemas.

### 9.8. Actor UML canónico

Los actores confirmados por los casos de uso vigentes deberán disponer de un único Actor UML canónico por concepto dentro del modelo activo.

La primera necesidad real de un actor podrá producirse antes de que exista un Use Case Diagram.

Por tanto, la creación de:

`Gestor`

`Usuario`

`Administrador del Sistema`

u otro actor justificado no deberá aplazarse ni duplicarse únicamente porque todavía no se haya construido el Use Case Diagram correspondiente.

Los Actores canónicos deberán organizarse conforme a `NOM-002` dentro del paquete común:

`Actores`

La `Documentation` del Actor canónico describirá el actor de forma estable.

La descripción específica de su participación en un caso de uso se conservará principalmente en:

* la asociación Actor–Use Case;
* la documentación del Use Case;
* y las demás fuentes funcionales responsables.

No deberá reescribirse la `Documentation` del Actor canónico para convertirla en la descripción particular de cada caso.

La forma material de representar o trazar dicho Actor en un Sequence Diagram se regirá por `DS-000` y `NOM-002`, sin convertir esa solución contextual en una regla propia de los casos de uso.

### 9.9. Ausencia de actor base artificial

El proyecto no establece un actor raíz universal únicamente para proporcionar una base gráfica o de trazabilidad.

En particular:

`Usuario`

no deberá convertirse automáticamente en superactor de:

* `Gestor`;
* `Administrador del Sistema`;
* `Alumno`;
* `Instructor`;
* `Responsable contable`;
* `Coordinador de formación`;
* ni otros actores funcionales.

Una generalización entre actores deberá justificarse semánticamente y documentarse de forma expresa.

La existencia de un Actor canónico común como referencia entre diferentes vistas no necesita una generalización.

## 10. Trazabilidad

Los casos de uso forman parte de la cadena general:

`DOM / RN → RF → PRC → CU → UML/diseño → pruebas`

Cada caso deberá relacionarse, cuando corresponda, con:

* actor principal;
* actores secundarios;
* requisitos funcionales;
* reglas de negocio;
* procesos;
* conceptos del dominio;
* otros casos de uso;
* elementos UML posteriores;
* diagramas posteriores;
* y pruebas posteriores.

Estas relaciones no implican correspondencia uno a uno.

Por ejemplo:

* un requisito podrá estar cubierto por varios casos de uso;
* un caso de uso podrá contribuir a varios requisitos;
* un proceso podrá contener actuaciones representadas mediante varios casos;
* un caso podrá participar en más de un proceso;
* una regla de negocio podrá condicionar numerosos casos;
* y un concepto del dominio podrá intervenir en múltiples objetivos funcionales.

La trazabilidad deberá permitir comprender por qué existe un caso de uso y qué conocimiento funcional lo sustenta sin convertir el propio documento `CU` en una copia de las fuentes relacionadas.

### 10.1. Matriz de trazabilidad de la familia

Cuando el volumen de casos de uso lo justifique, `CU-00-indices/` podrá mantener una matriz de trazabilidad complementaria que permita visualizar conjuntamente relaciones como:

`CU ↔ Actor ↔ RF ↔ RN ↔ PRC ↔ conceptos del dominio`

y, cuando resulte aplicable:

`CU ↔ Configuracion ↔ Normativa ↔ diseño ↔ pruebas`

La matriz podrá incorporar progresivamente otras dimensiones de trazabilidad cuando aporten valor real, sin obligar a que todos los casos de uso mantengan relaciones con todas ellas.

La matriz tendrá finalidad de consulta, control y análisis transversal.

No sustituirá a las referencias mantenidas dentro de cada `CU-NNN` ni a las fuentes documentales responsables de definir requisitos, reglas, procesos o actores.

Cuando exista discrepancia entre una matriz de trazabilidad y un documento fuente, deberá corregirse la matriz o la referencia derivada; la matriz no adquirirá autoridad normativa propia.

Las condiciones de calidad se relacionan, cuando proceda, con RNF-000 y sus criterios. Una relación documental no es un resultado de prueba: la evidencia debe identificar alcance, versión, entorno, datos y resultado observado.

---

## 11. Estructura documental de un caso de uso

Los casos de uso funcionales mantienen la estructura común definida en este apartado. Las plantillas de redacción son un apoyo de trabajo y no una dependencia para interpretar el documento entregado.

La estructura común facilita:

* comprensión funcional;
* trazabilidad;
* revisión homogénea;
* comparación entre casos;
* preparación para UML;
* y futura derivación de pruebas.

La estructura ordinaria de un `CU-NNN` comprende:

1. Propósito
2. Identificación funcional
3. Alcance
4. Actores
5. Disparador
6. Precondiciones
7. Flujo principal
8. Flujos alternativos
9. Excepciones
10. Postcondiciones
11. Reglas de negocio relacionadas
12. Requisitos funcionales relacionados
13. Procesos relacionados
14. Auditoría
15. Notificaciones y comunicaciones
16. Conceptos del dominio implicados
17. Relaciones con otros casos de uso
18. Correspondencia UML canónica
19. Criterios de aceptación
20. Cuestiones abiertas y estado funcional

No todos los apartados tendrán necesariamente el mismo grado de desarrollo.

Cuando un apartado no resulte aplicable deberá evitarse inventar contenido únicamente para completar formalmente la plantilla.

Cuando su ausencia sea relevante para la comprensión podrá indicarse expresamente:

`No aplica`

o una explicación breve equivalente.

La plantilla constituye una referencia estructural y no una fuente normativa independiente.

Las reglas generales de la familia deberán mantenerse en `CU-000` o en el documento normativo responsable correspondiente.

---

## 12. Prioridad y estado

### 12.1. Prioridad

La prioridad no forma parte del identificador del caso de uso.

Solo deberá documentarse cuando aporte valor real a:

* planificación;
* orden de análisis;
* validación funcional;
* modelado posterior;
* pruebas;
* o implementación futura.

La prioridad no deberá confundirse con:

* importancia conceptual;
* grupo funcional;
* dependencia;
* frecuencia de uso;
* complejidad;
* ni criticidad técnica.

Cuando se utilice una clasificación de prioridad, deberá mantenerse coherente dentro del catálogo.

Hasta que exista una necesidad más precisa podrán utilizarse valores sencillos como:

* Alta
* Media
* Baja

No será obligatorio asignar prioridad a todos los casos de uso durante su identificación inicial.

### 12.2. Estado documental

Los estados documentales vigentes son exclusivamente:

- En elaboración.
- En revisión.
- Consolidado.

Una decisión pendiente se registra como cuestión abierta. Sustitución, retiro o conservación histórica describen vigencia o procedencia; no añaden estados a esta lista. Los estados documentales se distinguen de los estados funcionales del dominio clasificados mediante Tipo.

La primera consolidación corresponde a 1.0. Las revisiones posteriores conservan la serie 1.x, sin reiniciar en 0.x ni pasar a 2.0. Un cambio menor no obliga por sí solo a deshacer una consolidación; se aplica la revisión y propagación pertinentes según NOM-001 y ARQ-000.

Consolidación documental, construcción de un diagrama, implementación y pruebas ejecutadas son hechos diferentes. El estado de un documento no acredita automáticamente los otros.

---

### 12.3. Cuestiones abiertas

Un caso de uso podrá mantenerse en elaboración aunque su objetivo principal esté suficientemente identificado cuando todavía existan decisiones relevantes pendientes.

Las cuestiones abiertas deberán concentrarse preferentemente en la sección específica del documento y no dispersarse sin control por todo el texto.

Una cuestión abierta podrá referirse, entre otros aspectos, a:

* actor todavía no confirmado;
* separación o fusión del caso;
* regla pendiente;
* requisito insuficientemente definido;
* relación UML candidata;
* necesidad de diagrama;
* alcance;
* alternativa funcional;
* excepción;
* o dependencia con otro caso.

---

## 13. Relaciones entre casos de uso

### 13.1. Principio general

La existencia de relación funcional entre dos casos de uso no implica automáticamente una relación UML específica.

Antes de utilizar:

* `<<include>>`;
* `<<extend>>`;
* generalización;
* o cualquier otra relación UML,

deberá analizarse la semántica real de la interacción.

La documentación deberá distinguir entre:

1. relación funcional;
2. dependencia documental;
3. secuencia de negocio;
4. reutilización de comportamiento;
5. extensión opcional;
6. y relación UML formal.

### 13.2. Relaciones funcionales sin relación UML

Dos casos pueden estar relacionados funcionalmente sin necesitar una relación UML.

Por ejemplo:

* uno puede ocurrir habitualmente después de otro;
* ambos pueden participar en el mismo proceso;
* pueden compartir conceptos del dominio;
* pueden estar condicionados por una misma regla;
* uno puede requerir que exista previamente el resultado del otro;
* o pueden pertenecer al mismo objetivo empresarial general.

En estos casos podrá documentarse la relación en texto o en la tabla de relaciones sin crear `<<include>>` ni `<<extend>>`.

### 13.3. Secuencia temporal

Que un caso ocurra antes o después de otro no constituye por sí solo una relación `<<include>>` ni `<<extend>>`.

La secuencia temporal deberá modelarse, cuando aporte valor, mediante:

* procesos;
* flujos;
* diagramas de actividad;
* precondiciones;
* postcondiciones;
* o documentación funcional equivalente.

### 13.4. Dependencia previa

Si un caso requiere que exista previamente un resultado creado por otro caso, ello no implica necesariamente `<<include>>`.

Ejemplo conceptual:

* primero puede existir un caso para crear un elemento;
* posteriormente otro caso puede modificarlo.

El segundo puede requerir la existencia del elemento como precondición sin ejecutar necesariamente el primer caso durante su propio flujo.

### 13.5. Evitar relaciones artificiales

No deberán crearse relaciones UML únicamente para:

* reducir visualmente el tamaño de un diagrama;
* evitar repetir una frase;
* expresar semejanza temática;
* mostrar que dos casos pertenecen al mismo módulo;
* indicar que comparten actor;
* representar una dependencia técnica;
* o reproducir relaciones existentes en documentación histórica.

---

## 14. Criterios para `<<include>>`

### 14.1. Definición funcional

Se utilizará `<<include>>` cuando un caso de uso incorpore obligatoriamente el comportamiento de otro caso como parte necesaria de su ejecución.

El comportamiento incluido debe constituir una unidad funcional identificable y reutilizable.

### 14.2. Condiciones mínimas

Una relación `<<include>>` deberá cumplir conjuntamente, de forma general, las siguientes condiciones:

1. el comportamiento incluido forma parte obligatoria del caso base;
2. el caso base necesita ejecutar ese comportamiento para completar normalmente su objetivo;
3. el comportamiento incluido tiene sentido como unidad funcional claramente delimitada;
4. existe reutilización real o una razón funcional fuerte para mantenerlo separado;
5. su separación mejora la comprensión o evita duplicación relevante;
6. y el comportamiento no se ha extraído únicamente por razones técnicas o de implementación.

### 14.3. Obligatoriedad

La característica principal de `<<include>>` es que el comportamiento incluido forma parte necesaria del recorrido del caso base cuando se alcanza el punto correspondiente.

No deberá utilizarse `<<include>>` para comportamiento puramente opcional.

### 14.4. Reutilización

La reutilización constituye una razón habitual para utilizar `<<include>>`, especialmente cuando varios casos necesitan ejecutar el mismo comportamiento funcional.

Sin embargo, la simple repetición de algunos pasos similares no obliga a crear un caso incluido.

Antes de extraer un comportamiento común deberá comprobarse que:

* posee significado funcional;
* tiene límites claros;
* y su separación no fragmenta artificialmente el objetivo principal.

### 14.5. Caso incluido

El caso incluido debe describir comportamiento funcional.

No deberá convertirse en caso de uso únicamente para representar:

* una validación técnica;
* una consulta a base de datos;
* una llamada a servicio;
* una comprobación interna trivial;
* una operación de repositorio;
* una transformación técnica;
* o un mecanismo de implementación.

### 14.6. Actor del caso incluido

Un caso incluido no necesita necesariamente ser iniciado de forma independiente por un actor distinto.

Puede ser invocado funcionalmente desde otro caso.

No obstante, deberá seguir representando comportamiento con sentido dentro de la frontera funcional del sistema.

### 14.7. Ejemplo abstracto

Si varios casos necesitan obligatoriamente realizar una operación funcional autónoma común:

`Caso A → <<include>> → Caso común`

`Caso B → <<include>> → Caso común`

podrá justificarse `<<include>>`.

Si el comportamiento común consiste únicamente en:

`validar campos`

`guardar registro`

`consultar base de datos`

no deberá crearse automáticamente un caso incluido.

### 14.8. Dirección UML

La relación `<<include>>` se representa desde el caso base hacia el caso incluido.

Conceptualmente:

`Caso base ----<<include>>----> Caso incluido`

Esta dirección deberá conservarse posteriormente en Visual Paradigm 17.

---

## 15. Criterios para `<<extend>>`

### 15.1. Definición funcional

Se utilizará `<<extend>>` cuando un caso de uso aporte comportamiento adicional, condicionado u opcional sobre otro caso que ya posee sentido completo por sí mismo.

El caso base debe poder alcanzar su objetivo principal sin necesitar obligatoriamente la extensión.

### 15.2. Condiciones mínimas

Una relación `<<extend>>` deberá cumplir, de forma general:

1. el caso base es funcionalmente completo sin la extensión;
2. existe una condición, circunstancia o decisión que activa el comportamiento adicional;
3. el comportamiento añadido tiene suficiente entidad funcional para documentarse separadamente;
4. la extensión ocurre en un punto identificable del comportamiento base;
5. y la separación aporta claridad suficiente frente a mantenerlo como simple flujo alternativo.

### 15.3. Comportamiento opcional o condicionado

La extensión podrá representar:

* una posibilidad opcional;
* un escenario condicionado;
* una actuación excepcional pero funcionalmente relevante;
* o un comportamiento que solo se presenta para determinadas circunstancias.

No toda alternativa debe convertirse en `<<extend>>`.

### 15.4. Flujo alternativo frente a `<<extend>>`

Un comportamiento deberá mantenerse preferentemente como flujo alternativo dentro del mismo caso cuando:

* solo represente una variante pequeña;
* dependa completamente del contexto del caso base;
* no tenga identidad funcional propia;
* no se reutilice;
* o separarlo complique innecesariamente la comprensión.

Podrá estudiarse como `<<extend>>` cuando:

* el comportamiento sea significativamente distinto;
* posea objetivo funcional secundario reconocible;
* aparezca en varios contextos;
* sea relevante para el modelo UML;
* o su separación simplifique de forma clara el caso base.

### 15.5. Excepción frente a `<<extend>>`

Una excepción técnica o un error no deberá convertirse automáticamente en caso de uso de extensión.

Situaciones como:

* credenciales incorrectas;
* dato obligatorio ausente;
* formato inválido;
* error de persistencia;
* fallo técnico;
* o recurso inexistente,

se documentarán normalmente como excepciones o alternativas del caso correspondiente.

Solo cuando exista una respuesta funcional independiente y relevante podrá estudiarse otro caso de uso.

### 15.6. Dirección UML

La relación `<<extend>>` se representa desde el caso que extiende hacia el caso base.

Conceptualmente:

`Caso extensión ----<<extend>>----> Caso base`

Esta dirección deberá conservarse posteriormente en Visual Paradigm 17.

### 15.7. Punto de extensión

Cuando resulte necesario para comprender la relación podrá identificarse un punto de extensión del caso base.

No será obligatorio documentar formalmente puntos de extensión cuando la relación pueda entenderse con claridad sin ellos.

---

## 16. Asociaciones entre actores y casos de uso

### 16.1. Asociación UML

La relación ordinaria entre un actor y un caso de uso es una asociación.

Representa la participación del actor externo en el caso.

No expresa por sí sola:

* secuencia temporal;
* autorización;
* composición;
* propiedad;
* dependencia técnica;
* ni cardinalidad de datos.

### 16.2. Actor principal

El actor principal deberá asociarse al caso cuando posteriormente este se represente en un Use Case Diagram.

### 16.3. Actores secundarios

Los actores secundarios podrán asociarse igualmente cuando su participación resulte relevante para comprender el comportamiento.

No será necesario saturar el diagrama con actores secundarios que no aporten información útil.

### 16.4. Autorización

La existencia de una asociación actor–caso no significa que cualquier instancia de ese actor disponga automáticamente de autorización.

La autorización deberá mantenerse definida mediante:

* Usuario;
* Rol;
* Permiso;
* reglas;
* y precondiciones.

---

## 17. Diagramas de casos de uso

### 17.1. Finalidad

Un Use Case Diagram deberá utilizarse para mostrar de forma visual:

* actores;
* casos de uso;
* frontera funcional del sistema;
* asociaciones;
* relaciones `<<include>>`;
* relaciones `<<extend>>`;
* y otras relaciones UML justificadas.

Su finalidad principal es ofrecer una visión estructural de objetivos e interacciones externas.

### 17.2. No obligatoriedad por documento

No será obligatorio crear un Use Case Diagram individual para cada `CU-NNN`.

Los casos de uso existirán como elementos UML reutilizables y podrán aparecer en uno o varios diagramas.

### 17.3. Diagramas por ámbito

Podrán crearse diagramas:

* generales;
* por grupo funcional;
* por actor;
* por proceso;
* por contexto funcional;
* o por conjunto de casos relacionados.

La agrupación elegida deberá favorecer comprensión y no obedecer únicamente a la estructura de carpetas.

### 17.4. Tamaño y legibilidad

Deberán evitarse diagramas excesivamente grandes cuyo contenido resulte difícil de leer.

Cuando un diagrama acumule demasiados:

* actores;
* casos;
* relaciones;
* o dependencias,

deberá dividirse en vistas complementarias.

La división de diagramas no implica duplicar elementos UML.

Los mismos actores y casos deberán reutilizarse en distintas vistas.

### 17.5. Frontera del sistema

La frontera deberá representar el Sistema cuando resulte útil.

No deberán colocarse dentro de la frontera:

* actores externos;
* organismos externos;
* sistemas externos;
* ni usuarios considerados como actores.

### 17.6. Elementos internos

No deberán aparecer en un Use Case Diagram como actores ni como casos:

* clases;
* servicios;
* repositorios;
* controladores;
* tablas;
* componentes internos;
* métodos;
* ni detalles de persistencia.

---

## 18. Diagramas de actividad

### 18.1. Responsabilidad de la familia `DA`

Los criterios generales relativos a Activity Diagram se encuentran gobernados por:

`DA-000 — Marco de diagramas de actividad`.

`CU-000` deberá limitarse a establecer cuándo un caso de uso puede justificar la evaluación de un Activity Diagram y qué información funcional puede aportar como fuente.

No deberá redefinir las convenciones UML ni el procedimiento de construcción propios de la familia `DA`.

### 18.2. No obligatoriedad

No todos los casos de uso requieren Activity Diagram.

La descripción textual mediante:

* flujo principal;
* alternativas;
* excepciones;
* precondiciones;
* postcondiciones;
* y Resultados

será suficiente cuando el comportamiento pueda comprenderse con claridad.

No existe correspondencia obligatoria:

`1 CU = 1 DA`.

Un caso de uso podrá:

* no justificar ningún `DA`;
* justificar uno;
* justificar varios cuando existan recorridos suficientemente diferenciados;
* o participar en un Activity Diagram que represente un comportamiento más amplio.

### 18.3. Cuándo resulta recomendable

Un caso de uso podrá justificar la evaluación de un Activity Diagram cuando resulte especialmente útil visualizar:

* numerosas decisiones;
* varios recorridos alternativos;
* ciclos;
* convergencias;
* concurrencia;
* sincronización;
* cancelaciones;
* interrupciones;
* excepciones;
* responsabilidades diferenciadas;
* estados intermedios dependientes del recorrido;
* o Resultados cuyo significado dependa del camino seguido.

La decisión definitiva de crear el `DA` deberá aplicarse conforme a `DA-000`.

### 18.4. Relación funcional entre `CU` y `DA`

Cuando un `DA` derive principalmente de un caso de uso:

`CU`

conservará la responsabilidad sobre:

* objetivo funcional;
* actores;
* disparador;
* precondiciones;
* flujo;
* alternativas;
* excepciones;
* postcondiciones;
* reglas relacionadas;
* requisitos relacionados;
* y Resultados funcionales.

El `DA` aportará principalmente una representación gráfica del recorrido.

La relación no implica transformación uno a uno.

En particular:

* un paso del flujo no implica automáticamente una `Action`;
* una alternativa textual no implica automáticamente un `Decision Node`;
* un actor no implica automáticamente una `Activity Partition`;
* una excepción no implica automáticamente un recorrido separado;
* y un Resultado no implica automáticamente un `Activity Final` independiente.

La representación deberá derivarse del significado funcional y no de una traducción mecánica del documento `CU`.

### 18.5. Relación con procesos y comportamientos transversales

Un Activity Diagram no tiene por qué corresponder exactamente a un único caso de uso.

También podrá representar:

* parte de un proceso;
* un proceso completo;
* coordinación entre varios casos;
* o un comportamiento transversal

cuando exista una necesidad documental suficiente.

Deberá evitarse duplicar innecesariamente una representación ya suficientemente clara en otra fuente.

---

## 19. Diagramas de secuencia

### 19.1. Responsabilidad de la familia `DS`

Los criterios generales relativos a Sequence Diagram se encuentran gobernados por:

`DS-000 — Marco de diagramas de secuencia`.

`CU-000` deberá limitarse a establecer cuándo un caso de uso puede justificar la evaluación de un Sequence Diagram y qué información funcional puede aportar como fuente.

No deberá redefinir las convenciones UML ni el procedimiento de construcción propios de la familia `DS`.

### 19.2. No obligatoriedad

No todos los casos de uso necesitan Sequence Diagram.

Solo deberán crearse cuando aporten información adicional relevante para:

* comprender interacciones;
* aclarar responsabilidades dinámicas;
* analizar colaboración entre participantes;
* representar orden temporal;
* comprender alternativas relevantes;
* preparar diseño posterior;
* o resolver comportamiento cuya realización dinámica resulte ambigua.

No existe correspondencia obligatoria:

`1 CU = 1 DS`.

Un caso de uso podrá:

* no justificar ningún `DS`;
* justificar uno;
* justificar varios escenarios diferenciados;
* o participar en una interacción transversal relacionada con varios casos.

### 19.3. Cuándo resulta recomendable

Un caso será especialmente candidato a Sequence Diagram cuando:

* intervengan varios participantes relevantes;
* existan interacciones encadenadas complejas;
* haya alternativas importantes;
* sea necesario comprender quién solicita qué a quién;
* existan responsabilidades internas conceptuales que resulte útil distinguir;
* participen sistemas externos;
* o el paso desde comportamiento funcional hacia colaboración dinámica resulte ambiguo sin una representación temporal.

La decisión definitiva de crear el `DS` deberá aplicarse conforme a `DS-000`.

### 19.4. Fuentes de un `DS` derivado de un caso de uso

Cuando un Sequence Diagram derive de un `CU`, este podrá aportar especialmente:

* actor principal;
* actores secundarios;
* disparador;
* precondiciones relevantes;
* flujo principal;
* flujos alternativos;
* excepciones;
* postcondiciones;
* reglas aplicables;
* requisitos relacionados;
* conceptos del dominio;
* y Resultados.

Un `DA` relacionado podrá actuar además como fuente gráfica funcional complementaria cuando ayude a comprender:

* decisiones;
* recorridos;
* ciclos;
* convergencias;
* cancelaciones;
* interrupciones;
* excepciones;
* o Resultados.

La existencia de dichas fuentes no implica transformación uno a uno.

En particular:

* actor de `CU` ≠ única lifeline posible;
* concepto funcional ≠ lifeline obligatoria;
* paso del flujo ≠ mensaje obligatorio;
* acción de `DA` ≠ mensaje obligatorio;
* decisión de `DA` ≠ Combined Fragment obligatorio;
* partición de `DA` ≠ lifeline obligatoria.

### 19.5. Nivel de representación

Los Sequence Diagram derivados durante la fase actual deberán mantenerse, salvo justificación diferente, en nivel:

**conceptual o de análisis**.

No deberán introducirse prematuramente participantes técnicos como:

* controladores Laravel;
* rutas;
* repositorios;
* modelos Eloquent;
* endpoints;
* componentes Android;
* servicios técnicos;
* clases de implementación;
* ni mecanismos tecnológicos todavía no definidos.

Cuando posteriormente exista diseño suficiente podrán crearse o evolucionar representaciones de nivel de diseño o técnico conforme a `DS-000`.

### 19.6. Documentación anterior y precedentes

La documentación anterior podrá utilizarse como apoyo y contraste conforme a los criterios de este marco.

No deberá utilizarse como fuente automática de:

* participantes;
* mensajes;
* relaciones;
* escenarios;
* estructura;
* ni nivel de detalle.

Del mismo modo, Sequence Diagram activos ya consolidados podrán utilizarse como precedentes de construcción o representación, pero no como fuente funcional del nuevo comportamiento.

Cada `DS` deberá utilizar exclusivamente la estructura justificada por sus propias fuentes responsables.

---

## 20. Correspondencia UML e implementación

### 20.1. Principio general

La familia `CU` define el comportamiento funcional y las decisiones UML canónicas necesarias para representar actores, casos de uso y relaciones.

Las convenciones UML de la entrega se consultan en NOM-002. Las instrucciones de materialización en Visual Paradigm 17 se mantienen separadas en la documentación de trabajo, bajo la norma especializada NOM-004.

Por tanto, un `CU-NNN` no deberá convertirse en manual general de uso de la herramienta.

### 20.2. Caso de uso documental y elemento UML

Cada `CU-NNN` funcional consolidado podrá corresponder a un elemento UML:

`Use Case`

El documento Markdown y el elemento UML representan expresiones coordinadas del mismo concepto funcional, pero no son el mismo artefacto ni poseen la misma responsabilidad documental.

`CU-000` no deberá convertirse en `Use Case`, ya que constituye documentación de marco.

### 20.3. Actores

Cada actor funcional consolidado deberá disponer de un único elemento UML `Actor` canónico.

No deberán crearse varios Actores canónicos del mismo concepto para cada grupo o diagrama.

Las vistas y representaciones contextuales reutilizarán el actor canónico conforme a `NOM-002`, `NOM-004` y las reglas específicas de cada familia UML.

En particular, un Sequence Diagram podrá conservar un participante contextual trazado hacia el Actor canónico conforme a `DS-000`; esta solución no implica crear un segundo Actor canónico.

### 20.4. Casos de uso

Cada caso funcional deberá existir una única vez como concepto UML canónico.

El mismo elemento podrá aparecer en:

* diagrama general;
* diagrama del grupo;
* diagrama por actor;
* diagrama de proceso;
* u otras vistas justificadas.

Aparecer en varios diagramas no implica crear varias copias conceptuales.

### 20.5. Relaciones

Las relaciones UML deberán incorporarse únicamente cuando la documentación confirme su semántica.

Especialmente:

* `Association`;
* `<<include>>`;
* `<<extend>>`;
* y generalización

no deberán añadirse únicamente porque dos documentos estén relacionados.

### 20.6. Diagramas

La existencia de un caso de uso no obliga a crear automáticamente:

* Use Case Diagram individual;
* Activity Diagram;
* Sequence Diagram.

Cada diagrama deberá responder a una necesidad de comunicación o análisis.

La organización canónica de los Use Case Diagram se rige por `NOM-002`; su materialización y organización técnica en Visual Paradigm se rige por `NOM-004`.

### 20.7. Separación entre análisis, diseño e implementación

Deberán mantenerse separados:

* análisis funcional;
* diseño UML canónico;
* documentación de implementación;
* artefactos de herramienta;
* diseño técnico;
* persistencia;
* e implementación funcional.

Las decisiones técnicas deberán incorporarse únicamente cuando la fase correspondiente las justifique.

### 20.8. Autoridad documental

La documentación funcional activa y sus fuentes responsables conservan la autoridad sobre el significado del caso de uso.

La representación UML deberá corresponder con ellas.

El proyecto editable de Visual Paradigm, el XMI, las imágenes y demás exportaciones son materializaciones o evidencias y no sustituyen la fuente canónica.

Cuando durante el modelado se detecte una incoherencia funcional, deberá identificarse primero el documento responsable, corregir la decisión en su fuente cuando proceda y propagar después el cambio a las representaciones afectadas.

### 20.9. Documentation canónica de elementos UML

Cuando resulte necesaria, cada especificación `CU-NNN` podrá proporcionar junto al elemento:

* tipo UML;
* nombre exacto;
* `Documentation` canónica;
* relaciones;
* elementos asociados;
* y restricciones semánticas que deban conservarse.

La `Documentation` canónica deberá ser coherente con el `CU-NNN` y sus fuentes responsables y no constituirá una fuente funcional independiente.

Las instrucciones para localizar, crear, reutilizar, configurar o comprobar materialmente esos elementos en Visual Paradigm pertenecen a `NOM-004` y, cuando exista necesidad específica, a la documentación de implementación correspondiente.

### 20.10. Propagación posterior

Cuando un caso de uso cambie después de haber sido utilizado como fuente de:

* Use Case Diagram;
* Activity Diagram;
* Sequence Diagram;
* diseño;
* pruebas;
* o cualquier otro artefacto derivado,

deberá evaluarse el posible impacto sobre dichos elementos.

La modificación de un `CU` no obliga automáticamente a modificar todos sus derivados. Solo deberán actualizarse aquellos cuya interpretación o comportamiento resulte realmente afectado.

Del mismo modo, una discrepancia detectada en una representación derivada no deberá resolverse modificando el caso de uso únicamente para hacer coincidir ambas expresiones. Deberá identificarse primero la fuente responsable de la decisión afectada.

---

### 20.11. Guías específicas de implementación

Las instrucciones operativas de construcción, localización, configuración o comprobación de elementos en Visual Paradigm se mantienen separadas de la especificación canónica. Su ausencia en una selección de entrega no elimina las decisiones semánticas o la Documentation que correspondan a CU-000, CU-NNN y las normas UML responsables.

Una guía de trabajo puede repetir controladamente nombres, Documentation y extremos junto al paso de construcción para facilitar la tarea; no adquiere autoridad funcional independiente. Las decisiones canónicas y los artefactos realmente entregados deben conservar su correspondencia, sin exigir reproducir el historial de construcción.

---

## 21. Relación con dominio, requisitos y procesos

### 21.1. Relación con el dominio

Los casos de uso deberán utilizar los conceptos definidos en la documentación de dominio cuando estos resulten necesarios para comprender el comportamiento funcional.

La documentación de dominio constituye la fuente principal para:

* significado de conceptos;
* relaciones conceptuales;
* reglas de negocio;
* terminología;
* y restricciones funcionales.

Un caso de uso no deberá redefinir conceptos de dominio ya consolidados.

Cuando un concepto intervenga en un caso deberá indicarse únicamente:

* que participa;
* qué papel funcional tiene;
* y, si es necesario, cómo condiciona el flujo.

No deberán trasladarse al documento `CU`:

* atributos completos;
* relaciones detalladas;
* multiplicidades;
* estructura de clases;
* tablas;
* columnas;
* ni decisiones físicas de persistencia.

Los mecanismos transversales del dominio deberán conservar igualmente su significado canónico dentro de los casos de uso.

En particular:

- `Tipo` deberá utilizarse como mecanismo de clasificación extensible cuando corresponda, sin sustituir conceptos que necesiten identidad propia;
- `Configuracion` deberá mantenerse diferenciada de reglas de negocio, autorización, Estado y hechos funcionales ya materializados;
- `Usuario` deberá mantenerse diferenciado de `Persona`;
- `Rol` deberá reservarse a seguridad y autorización y no utilizarse como sinónimo de función contextual;
- `Fecha` funcional deberá mantenerse diferenciada de marcas temporales técnicas;
- y `Auditoria` deberá mantenerse diferenciada del histórico funcional del dominio.

Cuando un caso de uso necesite conservar histórico funcional, no deberá considerarse satisfecha dicha necesidad únicamente porque la actuación sea auditable.

Del mismo modo, que una actuación deba auditarse no implica que `Auditoria` participe como actor del caso de uso.

La Configuracion efectiva y la disponibilidad de funciones por Empresa se interpretan desde sus fuentes responsables. Una capacidad deshabilitada excluye sus datos y validaciones exclusivamente no aplicables, conservando obligaciones independientes e histórico. La disponibilidad no concede autorización; false/cero informados no equivalen a ausencia y un dato inválido no activa un fallback silencioso. El caso documenta su efecto concreto sin mantener una segunda definición general de Configuracion.

---

### 21.2. Relación con reglas de negocio

Las reglas de negocio deberán referenciarse mediante sus identificadores cuando afecten al caso.

El caso de uso podrá explicar cómo una regla condiciona:

* una precondición;
* una validación funcional;
* una alternativa;
* una excepción;
* una decisión;
* una postcondición;
* o un criterio de aceptación.

No deberá reproducirse íntegramente una regla cuando esta ya tenga una definición canónica.

Si durante el análisis de un caso se detecta una nueva regla general:

1. deberá identificarse como candidata;
2. deberá documentarse en la familia responsable;
3. y posteriormente deberá referenciarse desde el caso de uso.

### 21.3. Relación con requisitos funcionales

Los casos de uso deberán permitir comprobar cómo los requisitos funcionales se materializan en objetivos e interacciones observables.

Un caso podrá:

* cubrir completamente un requisito;
* cubrirlo parcialmente;
* colaborar con otros casos para cubrirlo;
* o depender de varios requisitos.

No deberá suponerse correspondencia obligatoria:

`1 RF = 1 CU`

ni:

`1 CU = 1 RF`

La relación deberá establecerse según el comportamiento funcional real.

La relación entre un caso de uso y un requisito funcional deberá expresar, cuando resulte relevante, la naturaleza de dicha relación.

Podrá distinguirse, entre otras situaciones:

- **cobertura directa**, cuando el caso de uso materializa total o parcialmente la capacidad definida por el requisito;
- **cobertura compartida**, cuando varios casos de uso contribuyen conjuntamente a materializar el requisito;
- **condicionamiento**, cuando el requisito establece una capacidad o condición que afecta al comportamiento del caso sin constituir su objetivo principal;
- **relación transversal**, cuando un requisito general resulta aplicable a casos pertenecientes a diferentes ámbitos;
- y **relación contextual**, cuando el requisito resulta necesario para interpretar correctamente el caso pero este no constituye una realización directa de su capacidad.

La utilización contextual o transversal de un requisito no deberá convertirlo automáticamente en requisito directamente cubierto por el caso de uso.

Del mismo modo, un caso de uso no deberá asumir dentro de su definición la responsabilidad funcional completa de un requisito transversal que ya disponga de fuente propia.

### 21.4. Relación con procesos

Los procesos describen recorridos funcionales más amplios.

Un proceso podrá:

* contener uno o varios casos de uso;
* utilizar el mismo caso en distintos puntos;
* implicar actividades que no necesiten convertirse en casos de uso;
* o coordinar casos pertenecientes a distintos grupos funcionales.

Los casos de uso representan objetivos de interacción con el sistema.

Los procesos representan recorridos, coordinación o secuencias funcionales.

Ambos conceptos deberán mantenerse diferenciados.

### 21.5. Relación con actores

La identificación de actores deberá derivarse del análisis funcional de los casos y no de una lista previa cerrada.

Cuando varios casos utilicen el mismo actor conceptual deberá reutilizarse la misma denominación.

Si durante el análisis se detecta que dos denominaciones representan en realidad el mismo actor funcional, deberá normalizarse su uso.

Si una misma persona física puede actuar bajo distintos objetivos o contextos, deberá analizarse si existe realmente:

* un único actor;
* varios actores especializados;
* o simplemente diferencias de autorización mediante roles y permisos.

### 21.6. Orden recomendado de contraste

Antes de consolidar un caso de uso deberá revisarse, cuando resulte aplicable:

`DOM + RN + RF + PRC + actores + documentación específica relacionada`

junto con:

* casos de uso vigentes relacionados;
* arquitectura;
* nomenclatura;
* y demás fuentes responsables necesarias.

La documentación anterior podrá utilizarse adicionalmente como fuente de apoyo y contraste.

No deberá anteponerse a las fuentes vigentes responsables ni funcionar como autoridad funcional paralela.

---

## 22. Uso de documentación anterior e histórica

### 22.1. Principio general

La documentación correspondiente a versiones anteriores del proyecto constituye una fuente de conocimiento, apoyo y contraste.

No constituye la autoridad funcional activa.

Deberá mantenerse:

**documentación anterior = fuente de apoyo y contraste**

y no:

**documentación anterior = catálogo funcional vigente**.

### 22.2. Contenido potencialmente reutilizable

De la documentación anterior podrán recuperarse o contrastarse, entre otros:

* objetivos funcionales previamente identificados;
* escenarios;
* actores candidatos;
* flujos;
* alternativas;
* excepciones;
* necesidades funcionales;
* reglas potencialmente vigentes;
* relaciones funcionales;
* casos límite;
* criterios de auditoría;
* necesidades de comunicación;
* decisiones de análisis;
* conocimiento del dominio;
* experiencia de modelado;
* y antecedentes que ayuden a detectar información perdida durante la reconstrucción documental.

Todo contenido recuperado deberá contrastarse con las fuentes responsables actuales antes de incorporarse al catálogo activo.

### 22.3. Contenido que no deberá trasladarse automáticamente

No deberán reutilizarse automáticamente:

* identificadores antiguos;
* grupos antiguos;
* nombres de casos históricos;
* actores;
* relaciones UML;
* `include`;
* `extend`;
* clases;
* servicios conceptuales;
* pantallas;
* controladores;
* métodos;
* estructuras técnicas;
* diagramas;
* modelos de datos;
* decisiones de implementación;
* ni ninguna otra estructura únicamente porque existiera en una versión anterior.

La existencia histórica de un elemento podrá justificar su revisión.

No justificará por sí sola su reincorporación.

### 22.4. Revisión crítica de casos anteriores

Cuando un caso histórico parezca potencialmente reutilizable deberá determinarse nuevamente si:

* mantiene su objetivo;
* cambia de objetivo;
* debe dividirse;
* debe fusionarse;
* constituye realmente un flujo alternativo;
* representa una actividad interna;
* corresponde a un proceso;
* representa un mecanismo transversal;
* deja de existir como caso independiente;
* debe recibir un identificador activo diferente;
* o debe descartarse.

No deberá conservarse un caso únicamente porque ya existía en documentación anterior.

La identificación activa deberá responder al modelo funcional vigente.

### 22.5. Conflictos

Cuando exista contradicción entre documentación anterior y documentación activa:

1. deberá identificarse la fuente vigente responsable;
2. deberá comprobarse la decisión actualmente documentada;
3. deberá determinarse si la fuente activa necesita realmente corrección;
4. si la fuente activa es correcta, prevalecerá frente a la documentación anterior;
5. si la revisión demuestra que la fuente activa debe modificarse, deberá corregirse primero dicha fuente;
6. posteriormente deberán propagarse los cambios necesarios;
7. y no deberá reintroducirse una decisión antigua únicamente porque existiera previamente.

La documentación anterior no prevalecerá automáticamente.

Tampoco deberá ignorarse automáticamente cuando revele una posible pérdida o contradicción que merezca revisión.

### 22.6. Casos de uso activos sustituidos

Un `CU-NNN` activo que posteriormente sea sustituido podrá conservarse como documentación histórica cuando resulte necesario mantener:

* trazabilidad;
* evolución funcional;
* decisiones anteriores;
* relaciones previas;
* o capacidad de comparación.

Su conservación no otorgará vigencia funcional al documento sustituido.

El catálogo, los índices y las referencias deberán permitir distinguir inequívocamente cuál es el caso de uso vigente.

---

## 23. Proceso de creación y revisión de casos de uso

### 23.1. Identificación inicial

Antes de crear un nuevo documento `CU-NNN` deberá comprobarse:

* qué objetivo funcional existe;
* qué actor lo persigue;
* qué resultado espera;
* qué requisitos lo sustentan;
* qué reglas lo condicionan;
* qué procesos lo utilizan;
* y qué conceptos de dominio intervienen.

### 23.2. Comprobación de existencia previa

Antes de asignar un identificador nuevo deberá revisarse si el objetivo:

* ya existe como caso;
* forma parte de otro;
* aparece con otra denominación;
* representa únicamente una alternativa;
* o está cubierto por un caso más amplio.

Esto pretende evitar duplicados funcionales.

### 23.3. Asignación de identificador

Una vez confirmada la necesidad del caso se asignará el siguiente identificador global disponible:

`CU-NNN`

El número no dependerá del grupo funcional.

### 23.4. Asignación de grupo

El caso deberá colocarse en el grupo funcional que mejor represente su ámbito principal.

Si participa en varios ámbitos deberá seleccionarse uno como ubicación principal.

Las relaciones con otros grupos se expresarán mediante trazabilidad, no mediante duplicación del documento.

### 23.5. Creación desde plantilla

La redacción utiliza la estructura aplicable de §11. Si se emplea una plantilla de trabajo, sus marcadores e instrucciones se sustituyen por contenido propio del caso. No se añade información ficticia para completar apartados y no se obliga al lector de la entrega a disponer de la plantilla.

---

### 23.6. Contraste funcional

Durante la redacción deberá comprobarse coherencia con:

* dominio;
* requisitos;
* reglas;
* procesos;
* actores;
* nomenclatura;
* y casos existentes.

### 23.7. Revisión de granularidad

Antes de consolidar el caso deberá comprobarse que no sea:

#### Demasiado pequeño

Por ejemplo:

* una validación;
* una consulta;
* guardar un dato;
* pulsar un botón;
* seleccionar una opción;
* una llamada técnica.

#### Demasiado grande

Por ejemplo:

* una agrupación de múltiples objetivos independientes;
* un proceso completo con varios actores y objetivos;
* un área funcional completa expresada como un único caso.

### 23.8. Revisión de flujos

El flujo principal deberá representar el recorrido ordinario de éxito.

Los flujos alternativos deberán representar recorridos funcionales válidos.

Las excepciones deberán representar condiciones que impiden completar normalmente el objetivo.

No deberán mezclarse arbitrariamente estos tres conceptos.

### 23.9. Revisión de relaciones

Antes de confirmar una relación con otro caso deberá determinarse si existe:

* simple relación funcional;
* precondición;
* secuencia;
* `<<include>>`;
* `<<extend>>`;
* o ninguna relación UML.

### 23.10. Revisión UML y de diagramas derivados

Cuando el caso esté suficientemente definido deberá revisarse:

* actor UML previsto;
* actores secundarios cuando existan;
* asociaciones actor–caso;
* relaciones UML candidatas;
* posible necesidad de Use Case Diagram;
* posible necesidad de Activity Diagram;
* posible necesidad de Sequence Diagram;
* y otras representaciones que pudieran aportar valor.

La evaluación de Activity Diagram deberá realizarse conforme a:

`DA-000 — Marco de diagramas de actividad`.

La evaluación de Sequence Diagram deberá realizarse conforme a:

`DS-000 — Marco de diagramas de secuencia`.

Estas indicaciones no obligan a crear ningún diagrama.

La creación deberá responder a una necesidad real de representación, análisis o comunicación.

### 23.11. Consolidación

Un caso podrá considerarse funcionalmente consolidado cuando:

* el objetivo sea claro;
* el actor esté identificado;
* el alcance esté delimitado;
* el disparador sea coherente;
* las precondiciones sean suficientes;
* el flujo principal sea comprensible;
* los flujos alternativos estén correctamente diferenciados;
* las excepciones estén correctamente diferenciadas;
* las postcondiciones sean coherentes;
* los Resultados funcionales puedan determinarse;
* las reglas relevantes estén referenciadas;
* los requisitos relacionados estén correctamente identificados;
* la relación con procesos sea coherente;
* los conceptos de dominio utilizados mantengan su significado vigente;
* auditoría y comunicación estén tratadas cuando corresponda;
* las relaciones con otros casos estén resueltas suficientemente;
* la trazabilidad sea suficiente;
* las decisiones UML relevantes hayan sido evaluadas;
* se haya evaluado la necesidad de `DA` y `DS`;
* la documentación anterior utilizada haya sido contrastada con fuentes vigentes;
* y no existan cuestiones abiertas que impidan comprender su comportamiento.

La consolidación documental deberá realizarse conforme a `NOM-001`.

### 23.12. Propagación de la consolidación

Cuando un caso de uso quede consolidado deberán actualizarse, cuando corresponda:

* el índice general de casos de uso;
* su estado en inventarios o matrices;
* referencias desde requisitos;
* referencias desde procesos;
* referencias desde otros casos;
* diagramas `DA`;
* diagramas `DS`;
* Use Case Diagram;
* y demás artefactos directamente afectados.

No deberán modificarse documentos no afectados únicamente para uniformizar fechas, versiones o referencias.

La propagación deberá responder a una relación documental real.

---

## 24. Evolución de la plantilla

### 24.1. Naturaleza viva

`Plantilla-Caso-de-Uso.md` constituye una referencia viva.

Podrá modificarse cuando la experiencia con casos reales demuestre:

* que falta información;
* que sobra algún apartado;
* que una sección debe dividirse;
* que dos secciones deben fusionarse;
* que una instrucción resulta ambigua;
* o que existe una forma más clara de documentar los casos.

### 24.2. Aplicación de cambios

Cuando cambie la plantilla:

1. los nuevos casos deberán utilizar la versión actual;
2. los casos existentes no deberán modificarse automáticamente solo por uniformidad formal;
3. deberán revisarse los existentes si el cambio afecta a información necesaria;
4. los cambios puramente formales podrán incorporarse cuando el caso vuelva a revisarse;
5. y una regla general detectada en la plantilla deberá trasladarse al documento responsable correspondiente.

### 24.3. Cambios obligatorios

Un cambio deberá propagarse a casos existentes cuando afecte a:

* significado funcional;
* trazabilidad;
* coherencia;
* interpretación de actores;
* relaciones UML;
* información necesaria para diseño;
* o criterios que puedan provocar inconsistencias.

### 24.4. Cambios recomendados

Podrán incorporarse durante futuras revisiones cambios relativos a:

* claridad;
* orden;
* redacción;
* formato;
* presentación;
* o navegación.

### 24.5. Evitar versionado innecesariamente complejo

No será obligatorio incorporar en cada `CU-NNN` una referencia explícita a la versión exacta de plantilla utilizada mientras esta información no aporte valor real.

La evolución documental deberá apoyarse principalmente en:

* control de versiones;
* historial del repositorio;
* fecha de revisión;
* y estado del documento.

Si en el futuro resulta necesario conocer formalmente qué versión de plantilla originó cada documento, podrá incorporarse ese mecanismo.

---

## 25. Criterios de calidad del catálogo de casos de uso

El catálogo y cada caso de uso deberán considerarse suficientemente sólidos cuando cumplan, según corresponda, los siguientes criterios:

1. cada caso representa un objetivo funcional reconocible;
2. existe un actor externo justificable;
3. el actor principal está correctamente identificado;
4. los actores secundarios se utilizan únicamente cuando existe participación externa real;
5. los actores no representan clases, servicios, componentes internos ni permisos;
6. `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados;
7. no existen duplicados funcionales con denominaciones diferentes;
8. la granularidad no convierte pasos triviales en casos independientes;
9. la granularidad no agrupa múltiples objetivos independientes en un único macrocaso;
10. el alcance está suficientemente delimitado;
11. el disparador es coherente con el comienzo del comportamiento;
12. las precondiciones representan condiciones previas y no pasos del flujo;
13. el flujo principal representa el recorrido ordinario correspondiente;
14. los flujos alternativos representan recorridos funcionales válidos;
15. las excepciones están diferenciadas de las alternativas;
16. las postcondiciones son coherentes con los Resultados posibles;
17. los Resultados funcionales pueden comprenderse a partir de los recorridos documentados;
18. las reglas de negocio relevantes se referencian desde su fuente responsable;
19. los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso;
20. los procesos relacionados no se confunden con el propio caso de uso;
21. los conceptos del dominio conservan su significado canónico;
22. auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional;
23. las comunicaciones se documentan cuando forman parte relevante del comportamiento;
24. la trazabilidad permite comprender por qué existe el caso;
25. la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes;
26. las relaciones funcionales se diferencian de las relaciones UML;
27. toda relación `<<include>>` dispone de justificación funcional suficiente;
28. toda relación `<<extend>>` dispone de justificación funcional suficiente;
29. una secuencia temporal entre casos no se convierte automáticamente en relación UML;
30. no existen relaciones añadidas únicamente para conectar visualmente elementos;
31. los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas;
32. cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste;
33. ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo;
34. la comprensión del caso activo no requiere consultar documentación anterior;
35. se ha evaluado la posible necesidad de Use Case Diagram;
36. se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`;
37. se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`;
38. la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente;
39. un elemento textual de `CU` no se transforma automáticamente en elemento UML;
40. los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto;
41. los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales;
42. la documentación UML mantiene correspondencia con el documento funcional responsable;
43. las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real;
44. el índice general refleja correctamente los casos consolidados;
45. el estado y versión documental son coherentes con `NOM-001`;
46. la terminología es coherente con dominio y nomenclatura vigentes;
47. no permanecen cuestiones abiertas que impidan comprender el comportamiento;
48. y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental.

Un caso de uso extenso no deberá considerarse de mayor calidad únicamente por contener más información.

La calidad deberá medirse principalmente por:

* corrección funcional;
* delimitación;
* claridad;
* trazabilidad;
* ausencia de duplicidad;
* independencia de implementación;
* coherencia con las fuentes responsables;
* y utilidad para el modelado y las fases posteriores.

---

## 26. Estado y evolución del marco

### 26.1. Validación práctica

El marco gobierna la identificación, revisión y evolución de los casos de uso. Las decisiones particulares de una ficha no se convierten automáticamente en reglas comunes. Sólo una necesidad transversal justificada se incorpora a CU-000 o a la fuente normativa responsable.

Los 48 criterios de §25 sirven para evaluar documentación según su alcance y aplicabilidad. Su presencia no equivale a una lista de pruebas de aplicación superadas.

---

### 26.2. Cuestiones todavía abiertas

Permanecen como cuestiones evolutivas de la familia, que deberán resolverse únicamente cuando los casos reales aporten evidencia suficiente:

1. el catálogo definitivo de actores;
2. la necesidad real del actor `Responsable contable`;
3. la necesidad real del actor `Coordinador de formación`;
4. la aparición de organismos o sistemas externos como actores;
5. la aparición de automatismos externos o temporizadores como actores;
6. la granularidad final de algunos grupos funcionales;
7. la posible necesidad de crear nuevos grupos;
8. la posible fusión de grupos si el catálogo real no justifica su separación;
9. el número y organización definitiva de Use Case Diagram;
10. qué futuros casos justificarán Activity Diagram;
11. qué futuros casos justificarán Sequence Diagram;
12. qué relaciones candidatas terminarán confirmándose como `<<include>>`;
13. qué relaciones candidatas terminarán confirmándose como `<<extend>>`;
14. y qué elementos procedentes de documentación anterior conservarán valor funcional después de su revisión.

Estas cuestiones no impiden utilizar el marco.

No deberán resolverse anticipadamente únicamente para cerrar formalmente este documento.

Cuando una cuestión quede resuelta y tenga alcance general:

* deberá incorporarse a este documento;
* al documento normativo responsable;
* o a ambos cuando resulte necesario.

### 26.3. Estado documental

CU-000 mantiene **1.1 — Consolidado** y su identidad de marco, sin representar un caso funcional ni un Use Case UML. Los estados y las revisiones se rigen por §12.2 y las normas documentales responsables.

Los límites evolutivos de §26.2 se resuelven a partir de necesidades reales; no obligan a anticipar actores, grupos, relaciones o diagramas. Esta edición no acredita implementación, pruebas de software o un nuevo contraste material de los diagramas relacionados.

Fuentes y navegación:

- [Índice de la familia](README.md).
- [NOM-001 — Nomenclatura documental](../../01-nomenclatura/NOM-001-Nomenclatura-Documental.md).
- [NOM-002 — Nomenclatura UML](../../01-nomenclatura/NOM-002-Nomenclatura-de-Diseno-y-UML.md).
- [ARQ-000 — Gobierno documental](../../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md).
- [Dominio](../../02-dominio/README.md).
- [Requisitos funcionales y no funcionales](../../03-requisitos/README.md).
- [Procesos](../../04-procesos/README.md).

---

