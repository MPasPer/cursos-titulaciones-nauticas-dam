# DOM-000 — Mapa del dominio

| Campo                       | Valor                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   |
|-----------------------------|-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| **Documento**               | Mapa del dominio                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| **Identificador**           | DOM-000                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| **Versión**                 | 1.3                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| **Estado**                  | Consolidado                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| **Autor**                   | Miguel Ángel Pastora Pereila                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |
| **Fecha de creación**       | 2026-08-09                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |
| **Última revisión**         | 2026-10-14 |
| **Descripción**             | Define el mapa conceptual general del sistema de gestión de formación y procesos asociados a titulaciones náuticas, sus conceptos, relaciones, límites y principios de evolución. FAVM constituye la implantación inicial de referencia. |
| **Documentos relacionados** | [ARQ-000 — Marco de documentación y gobierno de la arquitectura](../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md) · [NOM-000 — Nomenclatura general del proyecto](../01-nomenclatura/NOM-000-Nomenclatura-General.md) · [NOM-001 — Nomenclatura documental](../01-nomenclatura/NOM-001-Nomenclatura-Documental.md) · [NOM-002 — Nomenclatura de diseño y UML](../01-nomenclatura/NOM-002-Nomenclatura-de-Diseno-y-UML.md) · [NOM-003 — Nomenclatura de base de datos](../01-nomenclatura/NOM-003-Nomenclatura-de-Base-de-Datos.md) · [DOM-001 — Glosario del dominio](DOM-001-Glosario-Dominio.md) · [DOM-002 — Reglas de negocio del dominio](DOM-002-Reglas-Negocio-Dominio.md) · [DOM-003 — Modelo conceptual del dominio](DOM-003-Modelo-Conceptual-Dominio.md) |
| **Dependencias**            | ARQ-000                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| **Palabras clave**          | dominio, Acta, curso, título, titulación náutica deportiva, alumno, formación, prácticas, examen, normativa, requisitos, calendario, notificaciones                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |

---

## Índice

1. [Propósito](#1-propósito)
2. [Alcance](#2-alcance)
3. [Principios del modelo conceptual](#3-principios-del-modelo-conceptual)
4. [Estructura conceptual general](#4-estructura-conceptual-general)
5. [Relaciones conceptuales principales](#5-relaciones-conceptuales-principales)
6. [Titulaciones, normativa y requisitos](#6-titulaciones-normativa-y-requisitos)
7. [Actas y plantillas de Acta](#7-actas-y-plantillas-de-acta)
8. [Empresas y centros](#8-empresas-y-centros)
9. [Personas, alumnos e instructores](#9-personas-alumnos-e-instructores)
10. [AlumnoActa y seguimiento individual del alumno](#10-alumnoacta-y-seguimiento-individual-del-alumno)
11. [Formación y prácticas](#11-formación-y-prácticas)
12. [Exámenes y evaluación](#12-exámenes-y-evaluación)
13. [Buques, lugares y recursos](#13-buques-lugares-y-recursos)
14. [Fechas y temporalidad](#14-fechas-y-temporalidad)
15. [Calendario y planificación](#15-calendario-y-planificación)
16. [Notificaciones y comunicaciones](#16-notificaciones-y-comunicaciones)
17. [Documentación y datos de contacto](#17-documentación-y-datos-de-contacto)
18. [Economía, tasas, cobros y pagos](#18-economía-tasas-cobros-y-pagos)
19. [`Tipo`, `Configuracion` y extensibilidad](#19-tipo-configuracion-y-extensibilidad)
20. [Auditoría y trazabilidad](#20-auditoría-y-trazabilidad)
21. [Relaciones transversales del dominio](#21-relaciones-transversales-del-dominio)
22. [Principios de evolución del modelo](#22-principios-de-evolución-del-modelo)
23. [Cuestiones abiertas](#23-cuestiones-abiertas)
24. [Criterios para el diseño](#24-criterios-para-el-diseño)
25. [Trazabilidad y propagación documental](#25-trazabilidad-y-propagación-documental)

---

## 1. Propósito

El presente documento define el mapa general del dominio del Sistema.

Su finalidad es proporcionar una visión coherente de los principales conceptos que intervienen en la organización, desarrollo, control y documentación de Actas destinadas a la obtención de titulaciones náuticas deportivas.

`Acta` constituye el término canónico del dominio para el curso concreto organizado con dicha finalidad.

Este documento sirve como referencia conceptual para:

* requisitos;
* reglas de negocio;
* procesos;
* casos de uso;
* diseño UML;
* modelos de datos;
* interfaces;
* implementación;
* pruebas;
* y demás documentación relacionada.

`DOM-000` proporciona el mapa y la visión general del dominio.

No sustituye las responsabilidades específicas de:

* `DOM-001`, como fuente del vocabulario y significado canónico;
* `DOM-002`, como fuente de las reglas de negocio `RN-*`;
* ni `DOM-003`, como fuente de las relaciones, responsabilidades y cardinalidades conceptuales.

El mapa del dominio describe qué conceptos son relevantes y cómo se organizan funcionalmente a alto nivel.

No establece por sí mismo:

* la estructura definitiva de las clases UML;
* atributos técnicos;
* claves primarias o foráneas;
* tablas;
* índices;
* mecanismos de persistencia;
* servicios;
* interfaces de usuario;
* endpoints;
* ni decisiones específicas de implementación.

La existencia de un concepto en este documento no implica necesariamente la existencia de una clase, tabla o componente con el mismo nombre.

---

## 2. Alcance

El dominio cubierto comprende la gestión necesaria para organizar, desarrollar, controlar y documentar Actas destinadas a la obtención de titulaciones náuticas deportivas.

El sistema se articula principalmente alrededor de las `Actas`, entendidas como cursos concretos organizados para la obtención de un `Título` determinado.

Dentro de este ámbito se incluyen, entre otros:

* Títulos;
* normativa aplicable;
* requisitos y prerrequisitos;
* Actas;
* plantillas de Acta;
* Empresas;
* Centros;
* Personas;
* Alumnos;
* Instructores;
* AlumnoActa y seguimiento individual;
* formación;
* prácticas;
* exámenes cuando sean exigibles;
* reconocimiento o certificación médica;
* Buques;
* lugares de prácticas;
* lugares de examen;
* Fechas;
* recursos;
* calendario y planificación;
* notificaciones y comunicaciones;
* documentación;
* tasas;
* obligaciones económicas;
* cobros y pagos;
* seguimiento académico;
* certificación;
* `Tipo`;
* `Configuracion`;
* trazabilidad;
* y auditoría cuando corresponda.

La presencia de un término en esta enumeración no determina por sí sola su representación mediante una clase, tabla o componente independiente.

El sistema deberá contemplar que no todos los Títulos siguen el mismo procedimiento de obtención.

Algunos podrán requerir la superación de un examen específico, mientras que otros podrán obtenerse mediante la realización satisfactoria de la formación y las prácticas exigidas, junto con el cumplimiento de los restantes requisitos aplicables.

---

## 3. Principios del modelo conceptual

### 3.1. El Acta como núcleo del dominio

El concepto central del dominio es el `Acta`.

Un Acta representa un curso o acción formativa concreta organizada para la obtención de una titulación náutica deportiva determinada.

En el contexto del proyecto, los términos **Acta** y **curso** hacen referencia al mismo concepto funcional.

`Acta` constituye el término canónico utilizado por el modelo.

La mayor parte de los elementos operativos del sistema se relacionan directa o indirectamente con un Acta.

Entre ellos podrán encontrarse:

* Alumnos;
* AlumnosActa;
* Instructores;
* centros;
* empresas;
* buques;
* prácticas;
* lugares;
* fechas;
* exámenes;
* recursos;
* requisitos;
* pagos;
* documentación;
* resultados;
* y certificaciones.

El Acta deberá conservar suficiente información para conocer las condiciones bajo las que fue organizado y desarrollado el curso.

### 3.2. El Título como definición de la titulación

El `Título` representa una titulación náutica deportiva que puede ser objeto de obtención mediante los procedimientos establecidos por la normativa aplicable.

Los títulos constituyen elementos relativamente estables del dominio.

Cada Título deberá poder identificarse de forma inequívoca.

Cuando exista un código oficial o estable correspondiente a la titulación, dicho código deberá conservarse como elemento relevante de su identificación.

El Título constituye la base para definir las condiciones generales necesarias para su obtención.

Estas condiciones podrán incluir, según corresponda:

* formación teórica;
* formación práctica;
* tipos de prácticas;
* duración o contenidos mínimos;
* exámenes;
* módulos y materias;
* reconocimiento o certificación médica;
* tasas;
* documentación;
* requisitos administrativos;
* posesión previa de otras titulaciones;
* y cualquier otro requisito establecido por la normativa aplicable.

La existencia de un requisito para un título no implica que dicho requisito sea aplicable a todos los demás títulos.

### 3.3. Requisitos y prerrequisitos

Cada título podrá establecer los requisitos necesarios para su obtención.

Un requisito representa una condición que deberá satisfacerse conforme a la normativa aplicable.

Determinados títulos podrán exigir como prerrequisito que el alumno haya obtenido previamente otra titulación.

La relación entre titulaciones deberá permitir identificar inequívocamente el título requerido.

Los prerrequisitos entre títulos forman parte de las condiciones de obtención y deberán mantener trazabilidad con la normativa que los establece.

El sistema deberá poder determinar, para un alumno y un Acta concretos, qué requisitos y prerrequisitos resultan aplicables.

### 3.4. Normativa aplicable

Las condiciones de obtención de una titulación están determinadas por la normativa y reglamentación oficial aplicable.

La normativa podrá establecer o condicionar:

* requisitos;
* titulaciones previas;
* contenidos formativos;
* prácticas;
* duración;
* exámenes;
* criterios de evaluación;
* condiciones médicas;
* documentación;
* tasas;
* procedimientos administrativos;
* competencias de certificación;
* y otros elementos necesarios para la obtención de la titulación.

El modelo deberá mantener trazabilidad entre las condiciones de obtención y la normativa que las fundamenta.

La normativa podrá evolucionar con el tiempo.

Un cambio normativo podrá modificar las condiciones aplicables a Actas creadas bajo la nueva regulación sin alterar automáticamente las Actas creadas bajo condiciones anteriores.

### 3.5. Variabilidad territorial y administrativa

La aplicación de la normativa podrá presentar particularidades derivadas del ámbito territorial, de la administración competente o de otros organismos autorizados.

Estas particularidades deberán permanecer siempre dentro de los límites establecidos para la obtención de la titulación correspondiente.

El sistema no deberá asumir que una única forma de organización del curso es válida para todas las implantaciones.

Deberá permitir que cada organización adapte la realización de sus Actas a las condiciones aplicables en su ámbito, sin alterar los requisitos mínimos exigidos para la titulación.

### 3.6. Decisiones organizativas dentro de los límites exigidos

Las condiciones obligatorias para obtener una titulación no serán definidas libremente por la empresa, centro o instructor.

Procederán del título y de la normativa aplicable.

La organización responsable podrá determinar la forma concreta de desarrollar el curso dentro de los márgenes permitidos.

Esta capacidad de organización podrá afectar, entre otros aspectos, a:

* distribución de sesiones;
* horarios;
* fechas;
* instructores;
* buques;
* centros;
* lugares de práctica;
* recursos;
* organización de las prácticas;
* y otros elementos operativos.

La organización del curso podrá establecer condiciones adicionales o más exigentes cuando resulte admisible, pero no deberá eliminar ni reducir requisitos obligatorios necesarios para obtener la titulación.

### 3.7. Plantillas de Acta

Las plantillas de Acta permiten establecer definiciones reutilizables destinadas a facilitar la organización y creación de Actas.

Una Plantilla de Acta podrá ser genérica o estar asociada específicamente a un Título conforme a las reglas definidas para dicho concepto.

Dentro del contexto de la organización a la que corresponda, una plantilla podrá proporcionar valores iniciales, propuestas o condiciones habituales relativas a:

* centro;
* instructor responsable;
* fechas;
* prácticas;
* buques;
* lugares;
* recursos;
* estados;
* y otros elementos necesarios para organizar el curso.

La plantilla constituye un mecanismo de preparación y reutilización.

No constituye el Acta.

La creación de un Acta podrá partir de una plantilla, pero el Acta resultante tendrá identidad y condiciones propias.

### 3.8. Condiciones efectivas del Acta

Al crear un Acta deberán quedar determinadas las condiciones efectivamente aplicables al curso concreto.

Estas condiciones podrán proceder de:

* la definición del Título;
* la normativa aplicable;
* los requisitos y prerrequisitos;
* una plantilla de Acta;
* el ámbito territorial o administrativo;
* y las decisiones organizativas permitidas a la empresa, centro o instructor responsable.

Las condiciones resultantes deberán respetar siempre los requisitos obligatorios exigidos para obtener la titulación.

El Acta deberá conservar la información necesaria para conocer posteriormente:

* qué titulación se pretendía obtener;
* qué normativa resultaba aplicable;
* qué requisitos debían cumplirse;
* qué prerrequisitos eran exigibles;
* qué decisiones organizativas fueron aplicadas;
* qué recursos fueron asignados;
* y bajo qué condiciones se desarrolló el curso.

### 3.9. No retroactividad

Los cambios realizados posteriormente sobre un Título, una norma, una Configuracion, una plantilla o cualquier otra fuente de valores aplicables no deberán modificar automáticamente las condiciones ya fijadas para un Acta existente.

El Acta representa una situación histórica concreta.

Por tanto, deberá ser posible interpretar un Acta conforme a las condiciones que le resultaban aplicables cuando fue creada o desarrollada.

Este principio permitirá conservar la trazabilidad de cursos históricos incluso cuando:

* cambie la normativa;
* cambien los requisitos de un título;
* cambien sus prerrequisitos;
* se modifiquen las prácticas exigidas;
* cambie la estructura de un examen;
* cambien las tasas;
* se modifiquen las plantillas;
* o cambien criterios organizativos posteriores.

### 3.10. Diferentes vías de obtención

No todas las titulaciones requieren los mismos mecanismos para su obtención.

Según el título y la normativa aplicable podrán existir diferentes vías.

Una titulación podrá exigir, entre otros elementos:

* realización de un curso;
* formación teórica;
* prácticas;
* examen;
* reconocimiento o certificación médica;
* pago de tasas;
* posesión de titulaciones previas;
* acreditación documental;
* o una combinación de estos requisitos.

La superación de un examen no constituye un requisito universal.

Cuando una titulación no requiera examen externo, su obtención podrá depender de la correcta realización del curso, de las prácticas y de los restantes requisitos exigibles.

La entidad competente para certificar, reconocer o expedir el resultado podrá variar según la titulación y la normativa aplicable.

Podrán intervenir, cuando estén legalmente habilitados:

* organismos públicos;
* administraciones competentes;
* empresas;
* centros;
* instructores;
* u otras entidades autorizadas.

### 3.11. `AlumnoActa` como participación individual

La participación concreta de un Alumno en un Acta se representa mediante:

`AlumnoActa`

`AlumnoActa` permite realizar el seguimiento del proceso particular del Alumno sin confundirlo con las condiciones generales del Acta.

Para cada AlumnoActa podrá ser necesario controlar, entre otros aspectos:

* requisitos previos;
* titulaciones previamente obtenidas;
* prácticas realizadas;
* instructores relacionados;
* resultados;
* evaluaciones y exámenes cuando procedan;
* reconocimiento o certificación médica;
* tasas y situación económica;
* Fechas;
* documentación;
* incidencias;
* traslados;
* y situación académica final.

Dos AlumnoActa pertenecientes a la misma Acta podrán encontrarse en situaciones diferentes respecto al cumplimiento de sus requisitos individuales.

La denominación «matrícula» podrá utilizarse en determinados contextos funcionales, pero no constituye un concepto diferente de `AlumnoActa` cuando se refiera a la participación del Alumno en el Acta.

### 3.12. Evolución del dominio

El proyecto deberá considerarse un sistema vivo.

Aunque las titulaciones náuticas deportivas puedan permanecer relativamente estables, la normativa, los procedimientos administrativos, las condiciones de obtención y las necesidades de las organizaciones podrán evolucionar.

El modelo deberá facilitar que futuras personas responsables del proyecto puedan incorporar cambios sin destruir la interpretación de la información histórica.

La extensibilidad no deberá conseguirse mediante la eliminación de las reglas del dominio, sino mediante una representación suficientemente flexible de aquellas partes cuya evolución sea razonablemente previsible.

Las decisiones que hagan evolucionar el modelo deberán mantener, cuando corresponda, trazabilidad con:

* normativa;
* requisitos;
* reglas de negocio;
* conceptos del dominio;
* diseño;
* implementación;
* y pruebas.

---

## 4. Estructura conceptual general

A efectos de organización del presente documento, el dominio se estudiará mediante los siguientes bloques conceptuales:

1. **Titulaciones, normativa y requisitos.**
2. **Actas y plantillas de Acta.**
3. **Empresas y centros.**
4. **Personas, alumnos e instructores.**
5. **AlumnoActa y seguimiento individual del Alumno.**
6. **Formación y prácticas.**
7. **Exámenes y evaluación.**
8. **Buques, lugares y recursos.**
9. **Fechas y temporalidad.**
10. **Calendario y planificación.**
11. **Notificaciones y comunicaciones.**
12. **Documentación y datos de contacto.**
13. **Economía, tasas, cobros y pagos.**
14. **Tipo, Configuracion y extensibilidad.**
15. **Auditoría y trazabilidad.**

Esta división tiene finalidad documental y conceptual.

No implica necesariamente:

* paquetes UML;
* módulos de software;
* tablas;
* componentes;
* servicios;
* ni límites de implementación.

Los conceptos podrán mantener relaciones entre distintos bloques cuando el dominio así lo requiera.

El calendario y las notificaciones se consideran mecanismos transversales.

Podrán relacionarse con:

* Actas;
* Alumnos;
* AlumnoActa;
* prácticas;
* exámenes;
* Fechas;
* Pagos;
* documentación;
* recursos;
* convocatorias;
* y otros conceptos que requieran planificación, aviso o seguimiento.

---

## 5. Relaciones conceptuales principales

El núcleo operativo del dominio puede resumirse conceptualmente como:

**Título → Acta → AlumnoActa ← Alumno ← Persona**

Esta relación expresa que:

* un Título constituye el objetivo formativo general;
* un Acta representa un curso concreto organizado para su obtención;
* AlumnoActa representa la participación individual de un Alumno en dicha Acta;
* Alumno representa la identidad y trayectoria académica;
* y Persona mantiene la identidad personal común.

La preparación de un Acta podrá incorporar además el flujo conceptual:

**Título → condiciones de obtención → Plantilla de Acta → Acta**

La Plantilla de Acta no será obligatoria para crear un Acta.

Estos esquemas no deberán interpretarse como secuencias rígidas ni como transformaciones directas hacia UML o persistencia.

Las condiciones concretas dependerán del Título, la normativa aplicable y las reglas de negocio correspondientes.

El `Título` establece el marco general de obtención.

La Plantilla de Acta, cuando exista, facilita una configuración reutilizable de partida.

La `Acta` conserva las condiciones efectivamente aplicables al curso concreto.

`AlumnoActa` conserva la situación individual del Alumno dentro de dicha Acta.

---

## 6. Titulaciones, normativa y requisitos

### 6.1. Título

El `Título` representa una titulación náutica deportiva, formativa o certificable cuya obtención puede gestionarse mediante el sistema.

El Título constituye una definición relativamente estable dentro del dominio.

Su finalidad no se limita a proporcionar un nombre o clasificación.

Debe permitir conocer las condiciones generales que deberán cumplirse para obtener la titulación correspondiente.

Un Título podrá determinar o relacionarse con:

* requisitos de acceso;
* titulaciones previas;
* formación necesaria;
* prácticas requeridas;
* módulos de examen;
* materias de examen;
* reconocimiento o certificación médica;
* tasas;
* documentación;
* condiciones administrativas;
* límites o habilitaciones asociados a la titulación;
* normativa aplicable;
* y otras condiciones establecidas para su obtención.

No todos los elementos anteriores serán obligatorios para todas las titulaciones.

La configuración concreta dependerá de cada Título y de la normativa que resulte aplicable.

### 6.2. Identificación del Título

Cada Título deberá poder identificarse de forma inequívoca.

Cuando exista un código oficial o estable correspondiente a la titulación, dicho código deberá conservarse como elemento relevante de su identificación.

La identificación inequívoca resulta especialmente necesaria para:

* diferenciar titulaciones;
* mantener histórico;
* establecer requisitos;
* relacionar titulaciones entre sí;
* identificar titulaciones previas;
* mantener trazabilidad normativa;
* y evitar ambigüedades cuando cambien nombres o denominaciones.

La forma técnica utilizada para garantizar dicha unicidad corresponderá al diseño de datos y a los mecanismos de integridad aplicables.

### 6.3. Condiciones de obtención

Las condiciones de obtención representan el conjunto de requisitos que deben satisfacerse para alcanzar una determinada titulación.

`Requisito` representa la definición de la condición exigible. `Prerrequisito` constituye una especialización de `Requisito` cuando la condición debe encontrarse satisfecha antes de un momento funcional determinado.

La definición de la condición deberá mantenerse diferenciada de su cumplimiento individual. Cuando resulte necesario conservar históricamente que un AlumnoActa satisfizo una condición aplicable se utilizará conceptualmente `CumplimientoRequisito`.

Estas condiciones no deberán considerarse universales.

Cada Título podrá tener una combinación diferente de requisitos.

Podrán existir titulaciones que requieran:

* formación teórica;
* prácticas;
* examen;
* reconocimiento o certificación médica;
* pago de tasas;
* titulación previa;
* documentación específica;
* edad u otras condiciones personales cuando sean exigibles;
* o cualquier otra condición definida por la normativa correspondiente.

El sistema deberá permitir representar la existencia o ausencia de cada requisito sin obligar a que todas las titulaciones sigan un mismo procedimiento.

### 6.4. Requisitos mínimos

Las condiciones definidas para un Título constituyen el marco mínimo que deberá respetarse cuando procedan de normativa obligatoria.

Una empresa, centro, academia o instructor no podrá reducir libremente estos requisitos.

La organización del curso podrá adaptarse dentro de los márgenes permitidos, pero deberá continuar satisfaciendo las condiciones necesarias para la obtención de la titulación.

Cuando resulte legalmente admisible, una organización podrá establecer una organización formativa más exigente que el mínimo requerido.

Esta adaptación no deberá confundirse con una modificación del requisito normativo.

### 6.5. Titulaciones previas

Determinadas titulaciones podrán exigir que el alumno haya obtenido previamente otra titulación.

Esta condición constituye un prerrequisito de acceso o de obtención.

El sistema deberá poder expresar conceptualmente relaciones como:

**Título superior → requiere → Título previo**

Un Título podrá no requerir ninguna titulación previa.

Cuando exista un prerrequisito, deberá ser posible identificar inequívocamente la titulación exigida.

La posesión del título previo deberá comprobarse individualmente para cada alumno cuando resulte necesaria.

### 6.6. Cadena de prerrequisitos

Un `Prerrequisito` es un `Requisito` con semántica temporal previa. Su mera definición no implica que un Alumno concreto lo haya cumplido.

Las relaciones entre titulaciones podrán formar cadenas de progresión.

Por ejemplo, conceptualmente:

**Título A → permite acceder a → Título B → permite acceder a → Título C**

La existencia de estas cadenas no implica que todas las titulaciones deban pertenecer a una única jerarquía.

Podrán existir:

* titulaciones independientes;
* titulaciones con un único prerrequisito;
* titulaciones con varios requisitos previos;
* titulaciones alternativas;
* o combinaciones permitidas por la normativa.

La estructura aplicable deberá derivarse de las condiciones oficiales correspondientes a cada Título.

### 6.7. Prácticas requeridas por Título

Un Título podrá establecer una o varias prácticas o actividades reglamentarias necesarias para su obtención.

El dominio mantiene diferenciados `Practica`, `TituloPractica`, `PlantillaPractica`, `ActaPractica` y `AlumnoActaPractica`.

Cuando una Practica necesite composición interna estructurada podrá utilizar `ProgramaPractica` y una jerarquía flexible de `ContenidoPractica`. Esta composición podrá representar bloques, ámbitos, contenidos, objetivos, ejercicios o actuaciones únicamente con la granularidad funcional necesaria.

La clasificación general mediante Tipo no sustituirá la composición interna. Un contenido interno no se convertirá automáticamente en una Practica independiente.

Cuando una ActaPractica necesite conservar sesiones o tramos internos con identidad propia podrá utilizarse conceptualmente `TramoActaPractica`; su uso no será obligatorio para todas las prácticas.

Cuando dos o más ActaPractica se ejecuten conjuntamente y la combinación necesite identidad o información común, `RealizacionPracticaCombinada` permitirá conservar la unidad organizativa compartida sin fusionar las identidades ni los requisitos de cada práctica.

La presencia de componentes teóricos dentro de una Practica reglamentaria compuesta no la convierte en formación teórica general del Titulo. `ContenidoPractica` y `ContenidoTeorico` permanecen conceptualmente diferenciados.

Las condiciones concretas deberán respetar siempre el régimen aplicable a la titulación y conservarse históricamente cuando corresponda.

### 6.8. Formación teórica

Cuando una titulación requiera o permita organizar formación teórica, el dominio deberá diferenciar:

* la definición académica aplicable;
* la estructura de contenidos;
* la realización docente concreta dentro del Acta;
* la intervención de los Instructores;
* y la participación individual de cada AlumnoActa.

El modelo conceptual activo utiliza:

`Titulo -> ProgramaTeorico -> ContenidoTeorico`

para la definición académica, y:

`Acta -> ActividadTeorica -> AlumnoActaActividadTeorica`

para la realización y participación individual.

La intervención concreta del Instructor podrá representarse mediante ActividadTeoricaInstructor cuando necesite conservar información propia.

La formación teórica podrá estar relacionada con horas, Fechas, modalidad, Centro, lugar o medio, recursos, EventoCalendario, asistencia, evidencia y demás elementos necesarios.

ProgramaTeorico y ContenidoTeorico no constituyen Examen. ContenidoTeorico no deberá identificarse automáticamente con TituloExamenModulo ni TituloExamenMateria.

Cuando una Plantilla de Acta necesite reutilizar una organización docente teórica antes de existir el Acta concreto podrá utilizar `PlantillaActividadTeorica`. Esta previsión podrá proponer distribución, contenidos, duración, planificación relativa, modalidad y recursos, y deberá materializarse como una `ActividadTeorica` independiente al preparar el Acta. La modificación posterior de la Plantilla no alterará las actividades ya materializadas.

La correspondencia entre formación y estructura evaluable será opcional y explícita. Un `ContenidoTeorico` podrá relacionarse con cero o varios `TituloExamenMateria` y, cuando el módulo tenga significado evaluable independiente no desglosado suficientemente por materias, con cero o varios `TituloExamenModulo`. Estas relaciones expresan cobertura o preparación académica y no identidad.

La planificación temporal no deberá interpretarse como realización efectiva y la asistencia o participación individual no implicará automáticamente cumplimiento.

### 6.9. Exámenes

La existencia de examen dependerá del Título.

El examen no constituye un requisito universal del dominio.

Cuando sea necesario, podrá estar estructurado mediante:

* módulos;
* materias;
* resultados;
* convocatorias;
* fechas;
* lugares;
* y criterios de evaluación.

Cuando la estructura de examen de una titulación requiera subdivisión, esta podrá organizarse conceptualmente mediante módulos y materias.

Los módulos y materias constituirán la estructura de referencia utilizada por el dominio para representar dicha organización del examen.

### 6.10. Titulaciones sin examen

Determinadas titulaciones podrán no requerir un examen externo u oficial.

En estos casos, la obtención podrá depender de:

* realización satisfactoria del curso;
* cumplimiento de las prácticas;
* reconocimiento o certificación médica;
* pago de tasas;
* presentación de documentación;
* y demás condiciones aplicables.

Cuando la normativa lo permita, la certificación o expedición correspondiente podrá realizarse por una empresa, centro, instructor u otra entidad debidamente habilitada.

La ausencia de examen no deberá interpretarse como ausencia de requisitos.

### 6.11. Reconocimiento o certificación médica

El reconocimiento, certificado o requisito médico deberá tratarse como un requisito diferente del examen académico o práctico.

Su finalidad es acreditar que el alumno cumple las condiciones médicas exigidas para la titulación correspondiente.

El sistema deberá poder controlar su cumplimiento cuando resulte obligatorio.

Cuando resulte necesario, deberá poder conocerse información suficiente para acreditar el cumplimiento, vigencia y procedencia del requisito médico.

Su definición detallada deberá mantenerse en las fuentes de dominio, requisitos y reglas de negocio responsables.

### 6.12. Tasas

La obtención de determinadas titulaciones podrá requerir el pago de una o varias tasas.

Las tasas podrán corresponder a:

* administración pública;
* organismo competente;
* entidad autonómica;
* examen;
* expedición;
* tramitación;
* certificación;
* u otros conceptos establecidos.

Las tasas oficiales deberán distinguirse del precio del curso, de otras ObligacionEconomica y de los ApunteContable internos de la organización.

Cuando proceda, deberá poder mantenerse trazabilidad entre:

* Título;
* Acta;
* alumno;
* concepto de la tasa;
* importe aplicable;
* normativa o convocatoria;
* ObligacionEconomica cuando corresponda;
* Pago;
* ApunteContable cuando exista registro económico interno;
* y Documento justificativo cuando resulte necesario.

### 6.13. Normativa

La normativa constituye la fuente de las condiciones obligatorias asociadas a la obtención de una titulación.

Podrá proceder, entre otros ámbitos, de:

* legislación estatal;
* normativa autonómica;
* reglamentos;
* órdenes;
* resoluciones;
* convocatorias;
* organismos públicos;
* entidades competentes;
* y otras disposiciones oficialmente aplicables.

El modelo conceptual deberá permitir relacionar las condiciones del dominio con la normativa que las fundamenta.

### 6.14. Vigencia normativa

La normativa puede cambiar con el tiempo.

Por tanto, no será suficiente conocer únicamente cuál es la norma vigente en el momento actual.

El sistema deberá permitir determinar razonablemente:

* qué norma era aplicable;
* durante qué periodo;
* a qué titulación;
* en qué ámbito;
* y bajo qué condiciones.

Una modificación normativa podrá afectar a Actas creadas bajo la nueva regulación sin alterar automáticamente los cursos desarrollados bajo una regulación anterior.

### 6.15. Ámbito de aplicación

Una norma o condición podrá tener un ámbito de aplicación determinado.

Este ámbito podrá depender de:

* territorio;
* comunidad autónoma;
* administración competente;
* organismo;
* convocatoria;
* fecha;
* centro autorizado;
* tipo de titulación;
* u otras condiciones establecidas oficialmente.

El ámbito no deberá utilizarse para reducir requisitos obligatorios.

Su finalidad será determinar qué conjunto de reglas resulta aplicable en una situación concreta.

### 6.16. Particularidades territoriales

La aplicación de una titulación podrá presentar diferencias legítimas entre distintos ámbitos territoriales o administrativos.

Estas diferencias podrán afectar, dentro de lo legalmente permitido, a:

* organización del examen;
* fechas;
* convocatorias;
* prácticas;
* documentación;
* procedimientos;
* criterios administrativos;
* tasas;
* lugares;
* o formas concretas de acreditar requisitos.

El proyecto base deberá permitir representar estas particularidades sin convertir una práctica territorial concreta en regla universal para todas las implantaciones.

### 6.17. Evolución del Título

Los títulos son conceptos relativamente estables, pero sus condiciones de obtención podrán modificarse.

Cuando cambie una norma podrán modificarse, entre otros:

* requisitos;
* prerrequisitos;
* prácticas;
* duración;
* examen;
* módulos;
* materias;
* tasas;
* documentación;
* o procedimientos.

La modificación de las condiciones vigentes de un Título no deberá alterar ni reinterpretar automáticamente las condiciones ya fijadas para Actas anteriores.

### 6.18. Histórico de condiciones

El dominio deberá permitir conservar suficiente información para interpretar expedientes históricos.

Deberá poder determinarse, cuando sea necesario:

* qué condiciones estaban vigentes;
* qué normativa se aplicó;
* qué requisitos se exigieron;
* qué prácticas eran obligatorias;
* si existía examen;
* qué tasas correspondían;
* y qué prerrequisitos debían cumplirse.

El mecanismo técnico utilizado para conservar este histórico corresponderá al diseño de datos y a la arquitectura aplicables.

`DOM-000` establece únicamente la necesidad funcional de poder interpretar las condiciones históricas.

---

## 7. Actas y plantillas de Acta

### 7.1. Concepto de Acta

El `Acta` representa un curso concreto organizado para la obtención de un Título.

Constituye el núcleo operativo del sistema.

Un Título podrá dar lugar a múltiples Actas a lo largo del tiempo.

Cada Acta representa una realización concreta e independiente.

Por tanto:

**Título → puede originar → múltiples Actas**

y:

**Acta → corresponde a → un Título**

### 7.2. Acta y curso

Dentro del dominio del proyecto:

**Acta = Curso**

El término `Acta` constituye la denominación canónica utilizada por el modelo.

Podrá utilizarse la palabra curso en descripciones funcionales para facilitar la comprensión, pero no deberá interpretarse como un segundo concepto independiente.

### 7.3. Finalidad del Acta

La finalidad de un Acta es organizar y controlar el conjunto de actividades necesarias para que sus alumnos puedan cumplir las condiciones correspondientes a la titulación.

Un Acta podrá coordinar:

* Alumnos;
* AlumnoActa;
* empresa;
* centro;
* instructores;
* prácticas;
* formación;
* buques;
* lugares;
* fechas;
* exámenes;
* tasas;
* documentación;
* recursos;
* resultados;
* y demás elementos necesarios.

### 7.4. Contexto del Acta

La existencia funcional de un Acta deberá mantenerse diferenciada de su condición de Acta suficientemente preparada.

Un Acta podrá adquirir existencia funcional cuando se haya identificado suficientemente el Título y el contexto mínimo necesario para constituirla, aunque su preparación todavía no haya finalizado.

Por tanto:

**Acta existente ≠ Acta suficientemente preparada**

La mera existencia del Acta no deberá habilitar automáticamente procesos que presupongan que su contexto obligatorio ya ha sido determinado, valorado y consolidado.

Para considerar un Acta suficientemente preparada deberá haberse determinado el contexto obligatorio aplicable y deberá existir información suficiente para interpretar razonablemente su futura realización. Cuando no exista un impedimento obligatorio, la consolidación de la preparación dependerá además de la decisión funcional del Gestor de realizar el Acta.

Esta distinción es funcional y no implica por sí misma crear una clase `ViabilidadActa`, `EstudioViabilidad`, `DecisionActa` o un nuevo concepto estructural de Estado.

Cada Acta deberá disponer progresivamente de un contexto suficientemente definido.

Entre otros elementos podrán formar parte de dicho contexto:

* Título;
* empresa responsable;
* centro principal;
* ámbito territorial;
* normativa aplicada;
* convocatoria cuando proceda;
* fechas relevantes;
* instructor o instructores;
* prácticas;
* recursos;
* lugares;
* y condiciones organizativas.

El Centro principal deberá derivarse de la participación correspondiente mediante `ActaCentro` y de su clasificación mediante `Tipo`. Toda Acta deberá disponer exactamente de un `ActaCentro` clasificado como Centro principal.

No deberá introducirse por ello una segunda relación independiente `Acta → Centro principal`.

No todos estos elementos tendrán necesariamente la misma obligatoriedad para todos los tipos de Acta.

### 7.5. Condiciones aplicadas al Acta

Durante la creación y preparación de un Acta deberán determinarse progresivamente las condiciones necesarias para desarrollar ese curso.

La creación del contexto inicial no exigirá que todas las condiciones futuras estén ya materializadas ni definitivamente asignadas. Antes de consolidar el Acta como suficientemente preparada deberán estar determinadas las condiciones obligatorias y deberá existir una previsión razonable de aquellos elementos cuya concreción definitiva pueda producirse posteriormente.

Deberán mantenerse diferenciados, cuando corresponda:

* condición obligatoria e información de valoración;
* previsión y hecho efectivo;
* disponibilidad razonable y asignación efectiva;
* participación prevista y `AlumnoActa`;
* estimación económica y hecho económico materializado;
* convocatoria concreta de Examen y horizonte razonablemente compatible cuando todavía no proceda concretarla.


Estas condiciones deberán respetar:

* el Título;
* los requisitos aplicables al Acta;
* los prerrequisitos aplicables;
* la normativa correspondiente;
* el ámbito aplicable;
* y los límites organizativos y de `Configuracion` que resulten aplicables.

El Acta podrá concretar cómo se cumplirán esas condiciones.

No podrá eliminar requisitos obligatorios de la titulación.

### 7.6. Fotografía funcional del Acta

Un Acta deberá comportarse conceptualmente como una fotografía de las condiciones aplicadas al curso.

Una vez creado, deberá ser posible conocer qué reglas se utilizaron aunque posteriormente cambien:

* el Título;
* la normativa;
* las plantillas;
* los requisitos;
* las prácticas;
* los exámenes;
* las tasas;
* u otras fuentes de condiciones aplicables.

Esta estabilidad resulta necesaria para conservar la interpretación histórica del expediente.

### 7.7. Referencias normativas del Acta

El Acta deberá conservar las referencias necesarias para identificar el marco bajo el que fue organizada.

Estas referencias podrán incluir:

* disposición normativa;
* reglamento;
* resolución;
* convocatoria;
* publicación oficial;
* ámbito territorial;
* organismo competente;
* fecha o periodo de aplicación;
* y otras referencias necesarias.

El dominio deberá conservar suficiente información para identificar y reconstruir el marco normativo y administrativo aplicado al Acta.

La representación concreta de estas referencias corresponderá a las fuentes de diseño responsables, manteniendo siempre la trazabilidad conceptual establecida en este documento.

### 7.8. Creación manual

Un Acta podrá crearse manualmente cuando la organización necesite definir directamente sus condiciones.

En este caso deberán seleccionarse o establecerse los elementos necesarios para asegurar que el curso cumple los requisitos aplicables al Título.

La creación manual no permitirá ignorar las reglas obligatorias.

### 7.9. Creación desde plantilla

Un Acta podrá crearse utilizando una Plantilla de Acta previamente definida.

La plantilla facilitará la reutilización de valores y decisiones organizativas habituales.

Al crear el Acta podrán aplicarse o proponerse elementos procedentes de la plantilla.

Entre ellos podrán encontrarse:

* centro;
* instructor;
* estados iniciales;
* fechas;
* recursos;
* buques;
* lugares;
* prácticas;
* y otros valores organizativos habituales.

Los elementos aportados por la plantilla tendrán carácter organizativo o reutilizable.

Los requisitos obligatorios, prerrequisitos y condiciones normativas aplicables al Acta no tendrán su origen en la plantilla, aunque esta pueda reflejarlos o facilitar su organización.

Las prácticas reutilizables previstas en una Plantilla de Acta deberán poder representarse mediante `PlantillaPractica`.

PlantillaPractica permitirá conservar planificación relativa, duración, orden, LugarPractica previsto y demás condiciones reutilizables necesarias para preparar posteriormente un ActaPractica.

Los recursos previstos en una Plantilla de Acta deberán poder representarse mediante `PlantillaRecurso`.

Un PlantillaRecurso podrá tener carácter general para toda la plantilla o quedar contextualizado en una única PlantillaPractica.

La materialización de PlantillaPractica y PlantillaRecurso al crear un Acta deberá producir o proponer las relaciones funcionales correspondientes sin mantener posteriormente una dependencia dinámica con la plantilla.

### 7.10. Concepto de plantilla de Acta

Una Plantilla de Acta representa una configuración reutilizable destinada a facilitar la creación de Actas.

Una Plantilla de Acta podrá existir sin estar asociada a un Título.

Las plantillas sin Título podrán utilizarse como configuraciones genéricas para reutilizar prácticas previstas, recursos, Instructores, Centros, Buques, lugares, planificación y demás elementos independientes de una titulación concreta.

Cuando una Plantilla de Acta esté destinada específicamente a una titulación podrá relacionarse con un único Título.

Una misma titulación podrá disponer de varias Plantillas de Acta cuando existan diferentes formas habituales de organizar sus Actas.

Una Plantilla de Acta no deberá asociarse simultáneamente a varios Títulos.

Cuando una configuración resulte reutilizable para diferentes Títulos deberá mantenerse como plantilla genérica y las condiciones específicas deberán materializarse posteriormente en el Acta correspondiente.

La expresión «configuración reutilizable» utilizada en este contexto describe la finalidad funcional de la plantilla y no implica que `Plantilla de Acta` sea una especialización o instancia del concepto `Configuracion`.

### 7.11. Plantillas por organización

Las plantillas podrán definirse dentro del contexto de una organización.

Una Empresa podrá disponer de diferentes plantillas para una misma titulación, pudiendo estas estar preparadas para centros, responsables o formas de organización diferentes.

Esto permitirá adaptar la operativa habitual sin modificar los requisitos generales del Título.

La plantilla deberá permanecer siempre dentro de los límites permitidos por las condiciones aplicables.

### 7.12. Instructor responsable de plantilla

Una plantilla podrá disponer de un instructor responsable cuando resulte útil para su preparación, mantenimiento o utilización.

El instructor podrá participar en la definición de:

* organización del curso;
* prácticas;
* recursos;
* fechas;
* lugares;
* buques;
* y otras necesidades operativas.

La responsabilidad concreta y los permisos asociados se definirán mediante los actores, reglas de negocio y casos de uso responsables.

### 7.13. Fechas de plantilla

Una plantilla podrá contener fechas previstas, sugeridas o marcadas como necesarias para la organización del Acta.

Cuando una fecha tenga carácter obligatorio por normativa, convocatoria o requisitos del Título, dicho carácter no procederá de la plantilla, aunque esta pueda reflejarlo para facilitar la creación del Acta.

Las fechas de plantilla sirven para evitar omisiones y facilitar la creación repetitiva de Actas.

Podrán corresponder, entre otros conceptos, a:

* comienzo;
* finalización;
* formación;
* prácticas;
* examen;
* convocatorias;
* plazos;
* o fechas oficiales.

La fecha efectiva del Acta podrá quedar determinada en el momento de creación o posteriormente cuando el proceso lo permita.

### 7.14. Recursos de plantilla

Una plantilla podrá definir recursos previstos para el desarrollo del curso.

Podrán incluirse, entre otros:

* centro;
* instructor;
* buque;
* lugar de práctica;
* lugar de examen;
* y otros recursos admitidos por el dominio.

Los recursos podrán ser obligatorios, sugeridos o configurables según su función.

### 7.15. Plantilla como punto de partida

La plantilla no constituye una dependencia dinámica permanente del Acta.

Su función principal es proporcionar un punto de partida.

Al crearse el Acta:

* podrán aplicarse valores organizativos iniciales;
* podrán proponerse fechas;
* podrán asignarse recursos;
* podrán establecerse estados o valores iniciales;
* y podrán realizarse los ajustes permitidos.

Una vez creado, el Acta tendrá identidad propia.

### 7.16. No retroactividad de las plantillas

Modificar una plantilla no deberá modificar las Actas creadas anteriormente a partir de ella.

Esta regla se aplica tanto a:

* fechas;
* recursos;
* estados;
* valores reutilizados desde la plantilla;
* como a cualquier otro elemento utilizado para inicializar un Acta.

La plantilla podrá evolucionar para Actas creadas bajo la nueva regulación sin reescribir el histórico.

### 7.17. Adaptación del Acta

La organización responsable podrá adaptar la forma de desarrollar un Acta dentro de los límites establecidos por el Título y la normativa aplicable.

Por ejemplo, podrá ajustar cuando proceda:

* fechas;
* horarios;
* distribución de sesiones;
* instructores;
* buques;
* centros;
* lugares;
* organización de las prácticas;
* y recursos.

La adaptación organizativa no podrá reducir los requisitos mínimos necesarios para obtener la titulación.

### 7.18. Recursos del Acta

Los recursos asignados a un Acta podrán incluir diferentes clases de elementos.

Entre los actualmente identificados se encuentran, entre otros:

* Centros;
* Instructores;
* Buques;
* Vehiculos;
* Remolques;
* LugarPractica;
* LugarExamen;
* instalaciones;
* equipamiento;
* y otros recursos necesarios.

Un Acta podrá requerir varios recursos del mismo tipo cuando su organización lo necesite.

La relación concreta con cada recurso deberá mantenerse en `DOM-003` y en las reglas de negocio correspondientes cuando resulte necesario.

### 7.19. Acta y AlumnoActa

Un Acta podrá disponer de múltiples participaciones de Alumnos.

Cada participación concreta deberá representarse mediante:

`AlumnoActa`

Conceptualmente:

`Acta 1 — 0..* AlumnoActa`

Cada AlumnoActa representará la situación individual de un Alumno dentro de dicha Acta.

La denominación funcional «matrícula» podrá utilizarse cuando resulte natural en el proceso, pero no constituirá un concepto independiente que duplique `AlumnoActa`.

El estado general del Acta no deberá confundirse con el estado particular de cada AlumnoActa.

### 7.20. Cierre del Acta

El cierre o finalización de un Acta deberá permitir determinar qué actividades fueron desarrolladas y qué condiciones fueron aplicadas.

El cierre del curso no implicará necesariamente que todos los alumnos hayan obtenido la titulación.

Cada AlumnoActa deberá permitir determinar su propia situación académica final.

---

## 8. Empresas y centros

### 8.1. Empresa

La `Empresa` representa una organización responsable de operar total o parcialmente una implantación del sistema.

Podrá corresponder, según el contexto, a:

* academia;
* entidad formativa;
* organización;
* federación;
* empresa colaboradora;
* u otra entidad habilitada.

La Empresa proporciona un contexto organizativo para los datos y operaciones que le correspondan.

### 8.2. Empresa y Configuracion

Toda Empresa deberá utilizar exactamente una Configuracion.

La Configuracion asignada podrá ser:

* la Configuracion general de código `1`;
* o una Configuracion específica.

Una Configuracion podrá ser compartida por múltiples Empresas.

El uso de la Configuracion general como fallback de una Configuracion específica no implica que la Empresa disponga de dos Configuraciones asignadas.

La relación directa continuará siendo:

`Empresa → 1 Configuracion`

La utilización de una Configuracion específica no implicará que todos los valores generales deban duplicarse en ella.

Los valores no definidos específicamente deberán obtenerse conforme a las reglas de precedencia respecto de la Configuracion general de código `1`.

Toda Configuracion deberá permanecer dentro de los límites establecidos por:

* Normativa;
* Título;
* reglas comunes del sistema;
* y demás restricciones aplicables.

Configuracion no deberá interpretarse como autorización para modificar, reducir o eliminar requisitos obligatorios.

### 8.3. Empresa y Actas

Toda Acta deberá disponer de una Empresa como organización responsable.

Una Empresa podrá ser responsable de cero o múltiples Actas.

Conceptualmente:

`Empresa 1 — 0..* Acta`

La relación representa responsabilidad organizativa.

No implica automáticamente:

* propiedad de Centros;
* propiedad de Buques;
* relación laboral con Instructores;
* ni titularidad jurídica de otros recursos.

### 8.4. Centro

El `Centro` representa una sede, centro formativo, centro colaborador, instalación o unidad organizativa que puede intervenir dentro del dominio.

Un Centro podrá estar relacionado con una Empresa del sistema o existir independientemente de las Empresas gestionadas por el Sistema.

Un Centro podrá disponer de una ubicación física, pero su significado dentro del dominio es principalmente organizativo y no deberá confundirse con un lugar destinado específicamente a prácticas o exámenes.

Un Centro podrá desempeñar diferentes funciones dentro del dominio.

Podrá actuar como:

* sede administrativa;
* centro formativo;
* academia;
* centro colaborador;
* centro externo;
* ubicación temporal;
* centro principal de un Acta;
* centro utilizado en una plantilla;
* o referencia organizativa de determinados recursos.

### 8.5. Centro y Empresa

Una Empresa podrá disponer de cero o varios Centros asociados.

Un Centro podrá estar asociado a cero o una Empresa dentro del contexto organizativo gestionado por el sistema.

Por tanto, un Centro podrá existir sin pertenecer a ninguna Empresa del dominio.

Esto permitirá representar, entre otros:

* centros propios;
* centros formativos asociados;
* centros colaboradores;
* centros externos;
* instalaciones de terceros;
* centros utilizados puntualmente;
* u otras organizaciones o unidades admitidas.

La relación entre Empresa y Centro no deberá interpretarse automáticamente como propiedad jurídica.

Cuando exista asociación, su significado será organizativo dentro del dominio.

Conceptualmente:

`Empresa → 0..* Centro`

`Centro → 0..1 Empresa`

La naturaleza concreta del Centro y de su participación en un Acta deberá mantenerse diferenciada mediante los mecanismos de clasificación y relaciones correspondientes.

### 8.6. Centro principal del Acta

Toda Acta deberá disponer de exactamente un Centro principal.

La participación de los Centros dentro de un Acta deberá representarse mediante `ActaCentro`.

La condición de Centro principal deberá expresarse mediante la clasificación correspondiente de ActaCentro, utilizando Tipo.

Por tanto, Centro principal no representa una relación independiente adicional entre Acta y Centro.

El Centro principal representa el Centro de referencia desde el que se organiza el curso.

La existencia de un centro principal no impide que el Acta utilice otros lugares o centros para determinadas actividades.

Por ejemplo:

* prácticas;
* examen;
* sesiones;
* recursos;
* o actividades concretas

podrán desarrollarse en ubicaciones diferentes cuando esté permitido.

Toda Acta deberá disponer de exactamente un `ActaCentro` cuya clasificación corresponda a Centro principal. Esta obligatoriedad constituye una restricción sobre la clasificación de `ActaCentro` y no altera las multiplicidades generales entre Acta, ActaCentro y Centro.

### 8.7. Centros adicionales

Cuando la organización del curso lo requiera, un Acta podrá relacionarse con otros centros además del principal.

La función concreta de cada centro deberá poder distinguirse cuando resulte necesario.

No deberá suponerse que todos los centros relacionados con un Acta desempeñan el mismo papel.

Las distintas funciones de los Centros deberán expresarse preferentemente mediante la clasificación de `ActaCentro`, evitando crear una asociación diferente por cada función mientras el concepto continúe siendo la participación de un Centro en un Acta.

### 8.8. Centro y plantillas

Una plantilla de Acta podrá disponer de un centro principal previsto.

Esto permitirá reutilizar valores organizativos habituales de una Empresa.

El centro definido en la plantilla podrá servir como valor inicial o propuesta al crear el Acta.

El Acta resultante deberá conservar de forma independiente los valores efectivamente adoptados.

### 8.9. Centro y recursos

Un Centro podrá relacionarse con recursos y elementos utilizados por la organización.

Entre ellos podrán encontrarse, cuando proceda:

* buques;
* instalaciones;
* lugares;
* instructores;
* recursos administrativos;
* y otros elementos.

La naturaleza de cada relación deberá expresarse según su significado funcional.

### 8.10. Centro como referencia organizativa de un Buque

Un Buque podrá disponer opcionalmente de un Centro de referencia.

La relación representa una vinculación organizativa y no deberá interpretarse automáticamente como:

* propiedad jurídica;
* puerto base;
* lugar de amarre;
* lugar habitual de salida;
* ni ubicación física actual del Buque.

Un Centro podrá ser referencia de múltiples Buques.

Un Buque podrá carecer de Centro de referencia, especialmente cuando sea alquilado, prestado o proporcionado por terceros.

La base física del Buque deberá representarse independientemente mediante BuqueBase.

### 8.11. Centro y lugar físico

Centro y lugar físico no son conceptos necesariamente equivalentes.

Un Centro representa principalmente una unidad organizativa.

Un `LugarPractica` representa un lugar utilizado para desarrollar prácticas.

Un `LugarExamen` representa un lugar utilizado para la realización de exámenes.

Un Centro podrá coincidir físicamente con alguno de estos lugares, pero dicha coincidencia no deberá eliminar la diferencia conceptual entre ellos.

### 8.12. Centro y ámbito territorial

El Centro podrá resultar relevante para identificar el contexto organizativo, territorial o administrativo en el que se desarrollan determinadas actividades.

Podrá utilizarse como referencia cuando:

* existan fechas oficiales asociadas a un ámbito;
* las convocatorias dependan de un centro;
* determinadas actividades requieran una ubicación autorizada;
* o resulte necesario identificar la organización responsable.

La utilización concreta deberá depender de las reglas aplicables.

### 8.13. Datos de contacto del Centro

Un Centro podrá disponer de múltiples datos de contacto.

Podrán incluirse:

* direcciones;
* teléfonos;
* correos electrónicos;
* y otros mecanismos de contacto que el dominio incorpore cuando resulte necesario.

Estos datos no deberán limitarse artificialmente a una única dirección, teléfono o correo cuando el dominio permita varios.

### 8.14. Evolución de empresas y centros

La estructura organizativa podrá evolucionar sin alterar el significado histórico de las Actas.

Cambios posteriores como:

* modificación de datos;
* traslado;
* cambio de contacto;
* incorporación de nuevos centros;
* reorganización;
* o cambio de recursos

no deberán impedir interpretar correctamente Actas anteriores.

La necesidad funcional de conservar una interpretación histórica pertenece al dominio.

Los mecanismos concretos utilizados para conseguirla deberán establecerse mediante el diseño de datos, auditoría y demás fuentes responsables.

---

## 9. Personas, alumnos e instructores

### 9.1. Persona

La `Persona` representa a una persona física conocida por el sistema.

Constituye el concepto base para almacenar la identidad y los datos personales comunes que no deben duplicarse entre distintos roles funcionales.

Una Persona podrá disponer de especializaciones y desempeñar funciones contextuales diferentes dentro del dominio.

Entre ellas podrán encontrarse:

* ser Alumno;
* ser Instructor;
* desempeñar funciones contextuales como contacto o responsable;
* estar vinculada a un Usuario;
* u otras funciones admitidas por el dominio.

Cuando necesite acceder al sistema, una Persona podrá además estar vinculada a una cuenta de `Usuario`.

La existencia de una Persona no implica necesariamente que participe como Alumno o Instructor ni que disponga de una cuenta de Usuario.

### 9.2. Identidad de la Persona

La Persona deberá permitir identificar inequívocamente al individuo cuando resulte necesario para las operaciones del sistema.

Podrá disponer, según corresponda, de:

* nombre;
* apellidos;
* documento identificativo;
* nacionalidad;
* datos personales;
* datos de contacto;
* fechas relevantes;
* documentación;
* y otros elementos necesarios.

Los mecanismos técnicos concretos de identificación corresponderán al diseño y a las reglas de datos aplicables.

### 9.3. Datos comunes y datos específicos

Los datos comunes a una Persona deberán mantenerse conceptualmente separados de los datos específicos de su participación como Alumno o Instructor y de los datos correspondientes a una posible cuenta de Usuario asociada.

Por ejemplo:

* los datos de identidad pertenecen a la Persona;
* el historial académico pertenece al ámbito del Alumno;
* la capacitación docente pertenece al ámbito del Instructor;
* y las credenciales y permisos pertenecen al ámbito del Usuario.

Esta separación evita duplicación y permite que una misma persona participe en más de un ámbito.

### 9.4. Alumno

`Alumno` representa la especialización de `Persona` utilizada para mantener su identidad y trayectoria dentro del ámbito académico.

Alumno conserva únicamente la información académica que no pertenece:

* a la identidad personal común de Persona;
* ni a una participación concreta en un Acta.

Su ámbito podrá comprender, entre otros:

* historial académico;
* antecedentes académicos;
* titulaciones previas;
* Actas en las que ha participado;
* prácticas realizadas;
* evaluaciones y exámenes;
* resultados;
* documentación académica;
* requisitos satisfechos;
* reconocimientos;
* y demás información propia de su trayectoria formativa.

La participación concreta de un Alumno en un Acta deberá mantenerse mediante:

`AlumnoActa`

Por tanto:

* `Persona` → identidad personal;
* `Alumno` → identidad y trayectoria académica;
* `AlumnoActa` → participación concreta en un Acta.

La existencia de Alumno no implica que la Persona disponga de Usuario.

### 9.5. Instructor

`Instructor` representa la especialización de `Persona` utilizada para mantener la información correspondiente a su identidad profesional y capacitación dentro del dominio formativo.

La condición general de Instructor no implica que pueda desarrollar cualquier actividad ni que participe automáticamente en un Acta, práctica o AlumnoActa.

Un Instructor podrá intervenir, cuando reúna las condiciones necesarias, en:

* Actas;
* formación;
* ActaPractica;
* evaluación;
* planificación;
* seguimiento individual de AlumnoActa;
* Plantilla de Acta;
* certificación;
* actividades administrativas;
* y otras actividades permitidas.

Las participaciones concretas deberán mantenerse mediante las relaciones contextuales correspondientes, entre ellas:

* `ActaInstructor`;
* `AlumnoActaInstructor`;
* `ActaPracticaInstructor`;
* u otras relaciones que el dominio determine.

Instructor no sustituye a Persona.

La existencia de Instructor no implica disponer de Usuario.

### 9.6. Capacitación del Instructor

La capacidad de un Instructor para realizar determinadas actividades podrá depender de:

* titulaciones;
* habilitaciones;
* certificaciones;
* experiencia;
* ámbito;
* vigencia;
* tipo de práctica;
* tipo de curso;
* normativa;
* o autorización de la organización.

El sistema deberá poder impedir conceptualmente la asignación de un Instructor cuando no cumpla las condiciones necesarias para una determinada actividad.

La representación detallada de estas capacidades deberá mantenerse en DOM-003 y en las reglas de negocio correspondientes.

La autorización de una organización solo podrá habilitar aquellas actividades cuya asignación dependa de decisiones organizativas.

No podrá sustituir titulaciones, habilitaciones, certificaciones ni demás requisitos obligatorios cuando estos sean exigidos por la normativa aplicable.

### 9.7. Persona con múltiples funciones

Una misma Persona podrá ser simultáneamente Alumno e Instructor y desempeñar además funciones contextuales compatibles.

Estas funciones no deberán obligar a duplicar la Persona.

Cada función conservará únicamente la información específica necesaria para su ámbito.

Además, la Persona podrá estar vinculada a una cuenta de Usuario cuando necesite acceder al sistema.

### 9.8. Usuario

El `Usuario` representa la identidad utilizada para acceder al sistema.

Conceptualmente:

`Usuario → 0..1 Persona`

`Persona → 0..1 Usuario`

Por tanto:

* un Usuario podrá existir sin Persona;
* una Persona podrá existir sin Usuario;
* y cuando exista vinculación, una Persona estará vinculada como máximo a un Usuario.

Usuario y Persona son conceptos diferentes.

Una Persona podrá disponer de una cuenta de Usuario cuando necesite acceder al sistema.

También podrán existir cuentas de Usuario que no estén vinculadas a una Persona cuando el contexto funcional o técnico lo permita.

La vinculación entre Usuario y Persona no deberá considerarse universalmente obligatoria.

También podrán existir situaciones donde una Persona registrada no necesite disponer de credenciales.

El Usuario podrá relacionarse, conforme al modelo de seguridad, con:

* roles;
* permisos;
* autenticación;
* autorización;
* auditoría;
* y demás mecanismos de acceso.

Estos aspectos pertenecen principalmente al ámbito de seguridad y no deberán confundirse con la identidad personal.

### 9.9. Alumno y Usuario

Un Alumno no deberá considerarse automáticamente Usuario.

Podrán existir alumnos gestionados administrativamente sin acceso directo al sistema.

Cuando una implantación permita acceso de alumnos, la correspondiente Persona podrá disponer de Usuario y permisos adecuados.

### 9.10. Instructor y Usuario

Un Instructor podrá necesitar acceso al sistema para desarrollar determinadas funciones.

Entre ellas podrán encontrarse:

* consultar Actas;
* registrar prácticas;
* evaluar;
* consultar alumnos;
* revisar calendario;
* gestionar recursos;
* emitir determinadas certificaciones;
* o recibir y consultar notificaciones.

La capacidad para realizar estas operaciones dependerá de los permisos asignados al Usuario, no únicamente de la condición de Instructor.

### 9.11. Datos de contacto

Una Persona podrá disponer de múltiples datos de contacto.

Podrán incluirse:

* direcciones;
* teléfonos;
* correos electrónicos;
* y otros mecanismos de contacto admitidos por el dominio.

No deberá asumirse una relación uno a uno entre Persona y cada tipo de contacto.

Un dato de contacto podrá disponer además de información relativa a:

* clasificación mediante Tipo cuando corresponda;
* uso;
* prioridad;
* vigencia;
* carácter principal;
* o cualquier otra clasificación necesaria.

### 9.12. Fechas relacionadas con personas

Persona, Alumno e Instructor podrán necesitar diferentes Fechas funcionales.

Cuando una fecha pertenezca al mecanismo temporal común del dominio deberá representarse mediante `Fecha` y clasificarse mediante `Tipo` cuando corresponda.

Podrán existir, entre otras:

* nacimiento;
* alta;
* baja;
* inscripción;
* certificación;
* vigencia;
* expedición;
* renovación;
* u otras Fechas relevantes.

La enumeración anterior no constituye un conjunto cerrado.

El modelo no deberá crear automáticamente un atributo independiente para cada clase de Fecha cuando esta corresponda al mecanismo común `Fecha`.

### 9.13. Histórico de la Persona

Los cambios realizados sobre una Persona no deberán impedir interpretar correctamente la documentación y operaciones históricas.

Cuando resulte necesario deberá mantenerse trazabilidad suficiente para conocer:

* quién participó;
* con qué función;
* en qué Acta;
* bajo qué condiciones;
* y en qué momento.

---

## 10. AlumnoActa y seguimiento individual del Alumno

### 10.1. AlumnoActa

`AlumnoActa` representa la participación concreta de un Alumno en un Acta.

Constituye el contexto individual mediante el que se conserva la situación académica, administrativa, documental y económica del Alumno dentro del curso correspondiente.

La denominación funcional:

`matrícula`

podrá utilizarse para referirse al proceso o situación de incorporación del Alumno al Acta.

No existe un concepto independiente `Matricula` que deba duplicar la responsabilidad de `AlumnoActa`.

Por tanto:

* `Alumno` representa la identidad y trayectoria académica general;
* `Acta` representa el curso concreto;
* `AlumnoActa` representa la participación individual del Alumno en dicha Acta.

### 10.2. Relación Alumno–Acta

Un Alumno podrá participar en múltiples Actas a lo largo del tiempo.

Un Acta podrá disponer de múltiples alumnos.

La relación deberá permitir identificar inequívocamente:

* al Alumno;
* el Acta;
* y la situación concreta de ese alumno en dicho curso.

Conceptualmente:

`Acta 1 — 0..* AlumnoActa`

`Alumno 1 — 0..* AlumnoActa`

Un mismo Alumno no deberá disponer simultáneamente de dos AlumnoActa equivalentes respecto de la misma Acta cuando representen la misma participación funcional.

### 10.3. Seguimiento individual mediante AlumnoActa

`AlumnoActa` constituye el punto de referencia para el seguimiento individual del Alumno dentro del Acta.

Podrá relacionarse con:

* Estado de AlumnoActa;
* requisitos;
* titulaciones previas;
* prácticas;
* exámenes;
* instructores;
* fechas;
* pagos;
* tasas;
* documentación;
* notificaciones;
* calendario;
* incidencias;
* situación académica final;
* y certificación.

### 10.4. Diferencia entre Acta y AlumnoActa

El Acta representa el curso y sus condiciones generales.

`AlumnoActa` representa la situación individual de un Alumno dentro de dicho curso.

Por tanto, una regla o condición general del Acta no deberá confundirse con su cumplimiento individual por un AlumnoActa.

Por ejemplo:

* el Acta puede exigir una práctica;
* un alumno puede haberla completado;
* otro alumno puede tenerla pendiente;
* y otro podría disponer de una excepción legalmente válida.

### 10.5. Requisitos del alumno

Cada AlumnoActa deberá permitir determinar el grado de cumplimiento de los requisitos que resulten aplicables al Alumno dentro de esa Acta.

Entre ellos podrán encontrarse:

* titulación previa;
* prácticas;
* examen;
* reconocimiento médico;
* documentación;
* tasas;
* edad;
* condiciones administrativas;
* y otros requisitos aplicables.

La existencia concreta de estos requisitos dependerá del Título y de las condiciones fijadas para el Acta.

### 10.6. Titulaciones previas del alumno

Cuando un Título exija otra titulación como prerrequisito, deberá comprobarse que el alumno dispone de ella.

La comprobación podrá basarse en:

* titulaciones obtenidas previamente dentro del sistema;
* documentación externa aportada;
* certificaciones;
* u otros mecanismos válidos.

La acreditación y los mecanismos de comprobación deberán seguir las reglas de dominio y diseño responsables.

La mera declaración de una titulación previa no implicará que esta se encuentre acreditada cuando dicha acreditación sea obligatoria.

### 10.7. Seguimiento individual mediante AlumnoActaInstructor

Cuando un Instructor desempeñe una función individual respecto de un AlumnoActa concreto, dicha participación podrá representarse mediante:

`AlumnoActaInstructor`

Esto permitirá diferenciar:

* la participación general del Instructor en un Acta;
* la participación en un ActaPractica;
* la atención o seguimiento individual de un AlumnoActa;
* y otras funciones contextuales.

La existencia de Instructor no implica automáticamente ninguna de estas participaciones.

### 10.8. Seguimiento de prácticas

Las prácticas realizadas por el Alumno deberán relacionarse con su AlumnoActa mediante las estructuras correspondientes.

Esto permitirá conocer:

* qué práctica debía realizar;
* cuál realizó;
* cuándo;
* dónde;
* con qué instructor;
* con qué buque cuando proceda;
* cuál fue su resultado;
* y si satisface un requisito del Título.

Deberá mantenerse la distinción entre la práctica exigida para el Título y la práctica efectivamente realizada por el alumno.

### 10.9. Seguimiento de exámenes

Cuando el Título requiera Examen, los resultados deberán mantenerse relacionados con el AlumnoActa al que corresponden.

Podrán registrarse resultados de:

* módulos;
* materias;
* convocatorias;
* revisiones;
* y resultado general de Examen.

La estructura concreta dependerá del modelo de examen aplicable.

### 10.10. Reconocimiento médico

Cuando resulte obligatorio, el cumplimiento del requisito médico deberá poder asociarse al expediente del alumno.

Deberá poder conocerse, cuando proceda:

* si se ha presentado;
* su vigencia;
* su fecha;
* y si cumple las condiciones exigidas.

No deberá confundirse con una evaluación académica.

### 10.11. Tasas, obligaciones y pagos del alumno

AlumnoActa podrá originar o relacionarse con diferentes consecuencias económicas.

Deberán distinguirse conceptualmente:

* ObligacionEconomica;
* precio o importe del curso;
* Pagos realizados a la organización;
* tasas oficiales;
* Pagos realizados directamente a organismos externos;
* devoluciones;
* bonificaciones;
* ajustes;
* ApunteContable cuando corresponda;
* y demás hechos económicos aplicables.

La existencia de una ObligacionEconomica no implicará que se haya realizado un Pago.

La existencia de un Pago no implicará necesariamente que la obligación haya quedado totalmente satisfecha.

Los hechos que requieran registro económico interno podrán producir ApunteContable conforme al modelo económico general.

El estado económico del AlumnoActa no deberá confundirse con su situación académica final.

### 10.12. Situación académica final del AlumnoActa

Cada AlumnoActa deberá permitir determinar su propia situación académica final.

La situación académica final podrá depender del cumplimiento conjunto de los requisitos aplicables.

Podrán existir situaciones como:

* apto;
* no apto;
* pendiente;
* incompleto;
* desistido;
* no presentado;
* u otras clasificaciones establecidas mediante `Tipo` cuando corresponda.

Los valores concretos deberán clasificarse mediante el mecanismo común de tipos definido para el dominio.

### 10.13. Finalización del AlumnoActa

La finalización de un Acta no implica automáticamente que todos sus AlumnoActa hayan completado su proceso individual.

Un alumno podrá mantener requisitos pendientes aunque el curso haya concluido.

Igualmente, podrá ser necesario realizar posteriormente:

* examen;
* pago;
* entrega documental;
* expedición;
* revisión;
* o cualquier otro trámite permitido.

### 10.14. Calendario individual

Un AlumnoActa podrá relacionarse con EventoCalendario cuando existan actividades o acontecimientos planificados específicamente para dicho Alumno dentro del Acta.

Podrán existir eventos relacionados con:

* prácticas;
* examen;
* revisión;
* fecha límite;
* entrega documental;
* pago;
* reconocimiento médico;
* tutoría;
* o cualquier otra actividad planificada.

Los eventos individuales deberán diferenciarse de los eventos generales del Acta.

### 10.15. Notificaciones al alumno

El sistema podrá generar notificaciones relacionadas con un AlumnoActa.

Podrán utilizarse, entre otras finalidades, para comunicar:

* incorporación o modificación de la participación del Alumno en el Acta;
* fechas;
* cambios de horario;
* prácticas;
* exámenes;
* resultados;
* pagos;
* documentación pendiente;
* vencimientos;
* incidencias;
* y finalización del proceso.

Una misma entidad podrá originar cero, una o varias notificaciones.

### 10.16. Histórico de AlumnoActa

AlumnoActa deberá conservar suficiente trazabilidad para interpretar el proceso individual seguido por el Alumno dentro del Acta.

Deberá poder determinarse razonablemente:

* en qué Acta participó;
* qué requisitos tenía;
* cuáles cumplió;
* qué prácticas realizó;
* qué exámenes realizó;
* qué fechas se le aplicaron;
* qué pagos o tasas existieron;
* qué resultado obtuvo;
* y qué comunicaciones relevantes se produjeron.

### 10.17. AlumnoActaTraslado

`AlumnoActaTraslado` representa el traslado de un AlumnoActa desde un Acta de origen hacia un Acta de destino.

Un Alumno podrá ser trasladado de un Acta a otra cuando exista una causa que lo justifique.

El traslado deberá conservar explícitamente la relación entre el AlumnoActa de origen y el nuevo AlumnoActa creado para el Acta de destino.

El cambio podrá producirse:

* a solicitud del alumno;
* por decisión del personal responsable;
* por reorganización del curso;
* por incompatibilidad de fechas;
* por cambio de centro;
* por disponibilidad de recursos;
* por imposibilidad de continuar en el Acta original;
* por decisión académica o administrativa;
* o por cualquier otra causa válida.

### 10.18. Conservación del AlumnoActa de origen

Cuando un Alumno cambie de Acta deberá conservarse íntegramente el AlumnoActa correspondiente al Acta de origen.

No deberá modificarse su referencia a Acta para aparentar que dicha participación perteneció siempre al Acta de destino.

Deberá poder conocerse posteriormente:

* el Acta de origen;
* el Acta de destino;
* la fecha del cambio;
* el motivo;
* quién autorizó o realizó el cambio;
* el Estado en que se encontraba el AlumnoActa de origen;
* las actividades ya realizadas;
* los pagos efectuados;
* y cualquier otra información relevante.

Conceptualmente, el cambio deberá preservar ambas situaciones y su trazabilidad.

### 10.19. Nuevo AlumnoActa de destino

El traslado a otra Acta deberá generar un nuevo AlumnoActa correspondiente al Acta de destino.

El nuevo AlumnoActa deberá satisfacer las condiciones aplicables a dicha Acta.

No deberá asumirse que toda la información del AlumnoActa de origen puede trasladarse o reconocerse automáticamente.

Deberán revisarse, cuando corresponda:

* requisitos;
* prácticas;
* exámenes;
* instructores;
* fechas;
* pagos;
* tasas;
* documentación;
* resultados;
* calendario;
* y demás información asociada.

### 10.20. Traslado entre Actas del mismo Título

Cuando el alumno cambie entre dos Actas correspondientes al mismo Título, podrán existir elementos ya realizados que continúen siendo válidos.

Podrán encontrarse en esta situación, según las reglas aplicables:

* prácticas realizadas;
* formación completada;
* documentación aportada;
* importes o pagos susceptibles de compensación o reconocimiento;
* reconocimiento médico;
* resultados;
* y otros requisitos satisfechos.

La validez de estos elementos deberá comprobarse antes de reconocerlos en el Acta de destino.

El traslado no implicará automáticamente que todo elemento asociado al AlumnoActa de origen sea reutilizable.

Cuando el traslado se produzca entre Actas correspondientes al mismo Título deberán aplicarse igualmente las reglas generales de AlumnoActaTraslado.

El traslado no modificará el AlumnoActa de origen.

Deberá crearse un nuevo AlumnoActa en el Acta de destino y conservarse mediante AlumnoActaTraslado la relación histórica entre ambas participaciones.

AlumnoActaTraslado podrá conservar fecha, motivo, estado, elementos aprovechados o reconocidos, documentación, observaciones y demás información propia del proceso.

Las consecuencias académicas y económicas del traslado deberán conservar trazabilidad con dicho traslado cuando corresponda.

### 10.21. Cambio de titulación

Un alumno podrá abandonar o modificar su participación inicial para incorporarse a un Acta correspondiente a otra titulación cuando reúna las condiciones necesarias.

El cambio podrá producirse, entre otros motivos:

* por decisión del alumno;
* por recomendación del instructor;
* por decisión del responsable académico;
* porque el alumno pueda acceder a una titulación diferente;
* porque resulte más adecuada a sus objetivos;
* o por cualquier otra causa permitida.

El cambio de titulación deberá considerarse distinto de un simple traslado entre Actas del mismo Título.

### 10.22. Validación de acceso a la nueva titulación

Cuando el Acta de destino corresponda a otro Título deberán comprobarse las condiciones de acceso a dicha titulación.

Entre ellas podrán encontrarse:

* titulación previa;
* edad;
* requisitos médicos;
* formación;
* documentación;
* prácticas;
* condiciones administrativas;
* o cualquier otro prerrequisito aplicable.

El hecho de que el alumno pudiera matricularse en el Título anterior no implica automáticamente que pueda acceder al nuevo.

### 10.23. Aprovechamiento de actividades anteriores

Cuando un alumno cambie de Acta o de titulación podrá ser posible reconocer determinadas actividades realizadas anteriormente.

Este reconocimiento dependerá de:

* la naturaleza de la actividad;
* la titulación de origen;
* la titulación de destino;
* la normativa aplicable;
* su vigencia;
* las condiciones bajo las que fue realizada;
* y las reglas de reconocimiento, equivalencia o convalidación que correspondan.

No deberá asumirse automáticamente que una práctica, examen, formación o requisito realizado para una titulación es válido para otra.

Cuando se reconozca un elemento anterior deberá conservarse su procedencia y trazabilidad.

### 10.24. Aspectos económicos del cambio

El cambio de Acta o titulación podrá tener consecuencias económicas.

Podrá ser necesario determinar:

* importes ya abonados;
* cantidades pendientes;
* importes transferibles;
* devoluciones;
* diferencias de precio;
* nuevas tasas;
* tasas ya satisfechas que continúen siendo válidas;
* y otros ajustes.

Los cambios económicos deberán conservar su trazabilidad y no deberán alterar retroactivamente los movimientos ya realizados.

### 10.25. Calendario y notificaciones del cambio

Un cambio de Acta o titulación podrá provocar modificaciones en la planificación individual del alumno.

Deberán revisarse, cuando proceda:

* sesiones;
* prácticas;
* exámenes;
* convocatorias;
* fechas límite;
* citas;
* reconocimientos;
* pagos;
* y demás eventos programados.

Los eventos que dejen de ser aplicables podrán cancelarse o sustituirse conforme a las reglas correspondientes.

El alumno y los responsables afectados podrán recibir notificaciones sobre:

* cambio de Acta;
* nuevo AlumnoActa o nueva participación en el Acta de destino;
* cancelación de actividades anteriores;
* nuevas fechas;
* cambios de instructor;
* cambios de centro;
* nuevas prácticas;
* pagos;
* documentación;
* o cualquier otra consecuencia relevante.

### 10.26. Auditoría del cambio

Los cambios de Acta y de titulación deberán ser trazables.

Deberá poder determinarse razonablemente:

* qué AlumnoActa de origen y de destino estuvieron implicados;
* cuál era el Acta de origen;
* cuál es el Acta de destino;
* qué Título correspondía a cada una;
* cuándo se realizó el cambio;
* quién lo realizó o autorizó;
* cuál fue el motivo;
* qué elementos se mantuvieron;
* cuáles dejaron de ser aplicables;
* y qué nuevas condiciones se generaron.

El historial no deberá perderse aunque el AlumnoActa de origen deje de encontrarse activo en el proceso ordinario.

---

## 11. Formación y prácticas

### 11.1. Formación

La formación comprende las actividades destinadas a proporcionar al alumno los conocimientos y competencias necesarios para satisfacer las condiciones de una titulación.

Podrá incluir:

* formación teórica;
* formación práctica;
* sesiones presenciales;
* actividades programadas;
* prácticas náuticas;
* formación complementaria;
* y otras actividades establecidas por el Título o por la organización dentro de los límites permitidos.

La organización de la formación dependerá de la titulación y de las condiciones aplicables al Acta.

### 11.2. Formación del Título y formación del Acta

Deberá diferenciarse entre:

* las condiciones formativas generales definidas para un Título;
* la organización prevista mediante una plantilla;
* y la formación efectivamente organizada en un Acta.

El Título determina qué debe cumplirse.

La plantilla podrá proporcionar una forma habitual de organizarlo.

El Acta determina cómo se desarrollará realmente el curso concreto.

### 11.3. Formación teórica

La formación teórica podrá organizarse mediante sesiones o actividades destinadas a cubrir los contenidos necesarios para la titulación.

Podrá resultar necesario conocer:

* contenidos;
* materias;
* duración;
* fechas;
* horarios;
* instructor;
* centro;
* asistencia;
* calendario;
* y otras condiciones.

La necesidad concreta de registrar estos elementos dependerá de los requisitos aplicables.

### 11.4. Seguimiento de la formación

El sistema deberá permitir determinar cuando sea necesario si un alumno ha cumplido la formación requerida.

El seguimiento individual deberá relacionarse con el AlumnoActa correspondiente.

La asistencia a una actividad general del Acta y el cumplimiento individual de un requisito no deberán considerarse necesariamente equivalentes.

### 11.5. Concepto de Practica

`Practica` representa una definición funcional reutilizable de una actividad formativa práctica o de un curso tratado por el dominio mediante el mecanismo común de prácticas.

Practica expresa qué actividad puede:

* exigirse;
* planificarse;
* realizarse;
* reconocerse;
* o reutilizarse;

pero no representa por sí sola una realización concreta.

Podrá comprender, entre otras:

* navegación;
* seguridad;
* motor;
* radio;
* maniobras;
* salidas;
* comunicaciones;
* cursos obligatorios tratados mediante el mecanismo de prácticas;
* actividades complementarias;
* y otras actividades admitidas por el dominio.

La naturaleza o clasificación de una Practica podrá establecerse mediante `Tipo` cuando corresponda.

Practica no deberá confundirse con:

* `TituloPractica`;
* `PlantillaPractica`;
* `ActaPractica`;
* ni `AlumnoActaPractica`.

### 11.6. Tipo de práctica

La expresión «tipo de práctica» describe la clasificación aplicada a una `Practica` mediante el mecanismo general:

`Tipo`

No constituye un concepto independiente diferente de `Tipo`.

El Tipo permitirá distinguir clases, naturalezas o finalidades de Practica cuando dicha clasificación resulte necesaria.

La clasificación de la Practica no deberá confundirse con la exigencia concreta de dicha Practica para un Título.

### 11.7. TituloPractica

`TituloPractica` representa la relación con información propia mediante la que una determinada Practica forma parte de las condiciones de obtención de un Título.

Conceptualmente:

`Título 1 — 0..* TituloPractica`

`Practica 1 — 0..* TituloPractica`

TituloPractica representa la exigencia general y no una realización concreta.

Podrá conservar, cuando corresponda:

* obligatoriedad;
* duración exigida;
* condiciones;
* vigencia;
* orden;
* observaciones;
* Tipo;
* y demás información propia de la exigencia.

Una misma Practica podrá ser exigida por varios Títulos con condiciones diferentes.

### 11.8. Realización de la práctica y participación del alumno

La realización de una Practica dentro de un Acta deberá representarse mediante `ActaPractica`.

ActaPractica conserva el contexto común de una realización concreta, como:

* Acta;
* Practica;
* fecha o periodo;
* duración;
* Instructor o Instructores participantes;
* LugarPractica;
* Buque o recursos utilizados;
* estado;
* observaciones;
* y demás información común a dicha realización.

La participación individual de un AlumnoActa en un ActaPractica deberá representarse mediante `AlumnoActaPractica`.

AlumnoActaPractica podrá conservar, cuando corresponda:

* asistencia;
* participación;
* resultado;
* estado;
* duración reconocida;
* incidencias;
* observaciones;
* validación;
* y demás información individual.

La información común de la realización no deberá duplicarse en cada AlumnoActaPractica.

Un AlumnoActa podrá participar en un ActaPractica diferente con el grupo inicialmente previsto y efectuarla posteriormente en otra ActaPractica con fecha, lugar, Instructor o recursos diferentes.

### 11.9. Prácticas obligatorias y adicionales

Una práctica realizada podrá corresponder a:

* un requisito obligatorio del Título;
* una actividad adicional;
* una práctica extraordinaria;
* una repetición;
* una actividad de refuerzo;
* u otra situación permitida.

No toda práctica realizada deberá interpretarse automáticamente como requisito obligatorio.

Cuando satisfaga un requisito del Título deberá conservarse dicha relación.

### 11.10. Prácticas realizadas anteriormente

Una práctica realizada en un AlumnoActa anterior o un antecedente académico válido podrá ser candidata a reconocimiento en otra Acta.

Esto podrá producirse especialmente cuando:

* el alumno cambia de Acta;
* repite un curso;
* cambia de titulación;
* o una práctica resulta válida para varias titulaciones.

La reutilización deberá estar permitida por las condiciones aplicables.

No deberá duplicarse artificialmente una práctica histórica para aparentar que fue realizada de nuevo.

### 11.11. Validez de una práctica anterior

Antes de reconocer una práctica anterior deberán comprobarse, cuando proceda:

* Practica y su clasificación mediante Tipo;
* titulación para la que fue realizada;
* contenido;
* duración;
* instructor;
* fecha;
* vigencia;
* normativa;
* requisitos de la titulación de destino;
* y posibles equivalencias.

El reconocimiento deberá conservar la procedencia de la práctica.

### 11.12. Instructor de práctica

Una práctica podrá contar con uno o varios instructores cuando su naturaleza y organización lo requieran.

El Instructor deberá reunir las condiciones necesarias para realizar o certificar la actividad cuando estas sean exigibles.

La asignación del Instructor podrá proceder:

* del Acta;
* de la planificación;
* de una asignación individual;
* o de la propia actividad práctica.

### 11.13. Buque utilizado

Cuando una práctica requiera embarcación, deberá poder identificarse el Buque utilizado.

El Buque deberá cumplir las condiciones necesarias para la actividad cuando existan requisitos sobre:

* tipo;
* características;
* capacidad;
* eslora;
* equipamiento;
* autorización;
* disponibilidad;
* o cualquier otro aspecto.

### 11.14. Lugar de práctica

El `Centro` aplicable al Acta constituye la referencia habitual de ubicación para el desarrollo del curso. El dominio no necesita identificar aulas, salas ni otros espacios internos del Centro: la elección puntual de uno de ellos forma parte de la organización interna del propio Centro.

Cuando una ActaPractica necesite identificar una ubicación funcional específica distinta de esa referencia, podrá utilizar un `LugarPractica`. En la relación ordinaria, una ActaPractica podrá disponer de `0..1` LugarPractica específico; si no se informa, se tomará como referencia el Centro aplicable al Acta.

La naturaleza de LugarPractica podrá clasificarse mediante `Tipo` cuando resulte necesario. Entre las clasificaciones posibles podrán existir lugares marítimos, portuarios, terrestres, temporales, externos u otras categorías extensibles, sin convertirlas en subclases ni recuperar jerarquías históricas fijas.

`Centro` y `LugarPractica` deberán permanecer conceptualmente diferenciados aunque puedan coincidir físicamente. La coincidencia física no convierte automáticamente al Centro en LugarPractica ni obliga a duplicar su ubicación.

Cuando una misma ActaPractica necesite conservar excepcionalmente varias partes o localizaciones diferenciadas, podrá utilizarse la granularidad contextual de `TramoActaPractica` sin transformar la relación ordinaria ActaPractica—LugarPractica en N:M ni imponer tramos al resto de realizaciones.

### 11.15. Planificación de prácticas

Las prácticas podrán generar eventos de calendario.

La planificación podrá incluir:

* fecha;
* hora;
* duración;
* instructor;
* alumnos;
* buque;
* lugar;
* recursos;
* y observaciones.

Un cambio en la planificación podrá originar notificaciones a las personas afectadas.

### 11.16. Estado y resultado de la práctica

Una práctica podrá disponer de información relativa tanto a su estado de realización como a su resultado cuando exista evaluación.

El estado podrá expresar conceptos como:

* pendiente;
* programada;
* realizada;
* cancelada;
* no presentada;
* u otros equivalentes.

Cuando exista evaluación, el resultado podrá expresar conceptos como:

* apta;
* no apta;
* pendiente de evaluación;
* u otras clasificaciones aplicables.

Los valores concretos deberán gestionarse mediante el mecanismo común de tipos.

### 11.17. Repetición de prácticas

Cuando una práctica no haya sido superada o deba realizarse nuevamente, el sistema deberá permitir registrar nuevas realizaciones sin eliminar las anteriores.

El histórico deberá permitir conocer:

* intentos;
* fechas;
* resultados;
* instructores;
* lugares;
* buques;
* y evolución del AlumnoActa cuando se hable de la participación concreta;.

### 11.18. AlumnoActaTraslado y prácticas

Cuando un alumno cambie de Acta deberán revisarse sus prácticas.

Cada una podrá quedar conceptualmente como:

* válida en el Acta de destino;
* pendiente de validación;
* no aplicable;
* reconocida;
* o pendiente de repetición.

El cambio de Acta no deberá modificar el registro histórico de la práctica original.

### 11.19. Cambio de titulación y prácticas

Cuando el alumno cambie de Título, las prácticas realizadas para la titulación anterior deberán compararse con los requisitos de la nueva.

Una coincidencia de nombre o tipo de práctica no será suficiente por sí sola para garantizar su reconocimiento.

La decisión dependerá de las condiciones y normativa aplicables.

### 11.20. Trazabilidad de prácticas

Las prácticas deberán mantener suficiente trazabilidad para relacionarlas, cuando corresponda, con:

* Alumno;
* AlumnoActa;
* Acta;
* Título;
* TituloPractica;
* Practica;
* ActaPractica;
* AlumnoActaPractica;
* Instructor;
* Fecha;
* LugarPractica;
* Buque;
* Resultado;
* Normativa;
* reconocimiento;
* EventoCalendario;
* Notificacion;
* y demás conceptos relevantes.

---

## 12. Exámenes y evaluación

### 12.1. Examen

El examen representa un mecanismo de evaluación exigido para determinadas titulaciones.

No todas las titulaciones requieren examen.

La necesidad de realizarlo dependerá del Título y de las condiciones aplicables.

Cuando exista, deberá poder integrarse con:

* el Título al que corresponda;
* su estructura de módulos y materias cuando resulte aplicable;
* las TituloConvocatoriaExamen disponibles;
* las participaciones de AlumnoActa mediante AlumnoActaConvocatoria;
* los Resultados académicos generales o detallados;
* las Fechas funcionales correspondientes;
* LugarExamen;
* tasas;
* Normativa;
* y demás elementos necesarios.

Las relaciones concretas deberán mantenerse mediante los conceptos funcionales correspondientes y no implicarán necesariamente asociaciones directas desde Examen hacia Acta o AlumnoActa.

### 12.2. Estructura del Examen por Título

La estructura general del examen deberá definirse a partir del Título.

La estructura del examen podrá organizarse mediante módulos y materias cuando así corresponda a la titulación.

Cuando exista organización modular, los módulos podrán agrupar las materias evaluables correspondientes.

También podrán existir materias directamente dentro de la estructura del Examen sin pertenecer a un módulo cuando así lo establezcan las condiciones aplicables.

La estructura podrá variar entre titulaciones.

### 12.3. TituloExamenModulo

`TituloExamenModulo` representa un módulo evaluable definido dentro de la estructura de Examen correspondiente a un Título.

Conceptualmente:

`Título 1 — 0..* TituloExamenModulo`

Podrá conservar, entre otros elementos:

* identificación;
* denominación;
* orden;
* duración;
* criterios de superación;
* vigencia;
* condiciones de conservación del aprobado;
* TituloExamenMateria;
* y demás reglas aplicables.

### 12.4. TituloExamenMateria

`TituloExamenMateria` representa una materia evaluable definida dentro de la estructura de Examen correspondiente a un Título.

Conceptualmente:

`Título 1 — 0..* TituloExamenMateria`

Una TituloExamenMateria podrá:

* pertenecer a un TituloExamenModulo;
* o existir directamente dentro de la estructura del Examen cuando no exista organización modular.

Desde la materia:

`TituloExamenMateria → 0..1 TituloExamenModulo`

### 12.5. AlumnoExamenModulo

`AlumnoExamenModulo` conserva la situación o Resultado de un AlumnoActa respecto de un TituloExamenModulo aplicable.

Conceptualmente:

`AlumnoActa 1 — 0..* AlumnoExamenModulo`

`TituloExamenModulo 1 — 0..* AlumnoExamenModulo`

Deberá poder conservarse información relativa a:

* módulo;
* convocatoria;
* fecha;
* resultado;
* calificación cuando proceda;
* observaciones;
* revisión;
* y demás elementos relevantes.

El resultado pertenece al alumno dentro de un contexto académico concreto.

### 12.6. AlumnoExamenMateria

Cuando sea necesario registrar detalle por materia, dicho resultado deberá relacionarse con la materia correspondiente dentro de la estructura de examen del Título.

Conceptualmente:

`AlumnoActa 1 — 0..* AlumnoExamenMateria`

`TituloExamenMateria 1 — 0..* AlumnoExamenMateria`

Cuando la Materia pertenezca a un módulo, el resultado podrá mantener además la relación necesaria con el resultado del módulo correspondiente.

La inexistencia de módulo no deberá impedir registrar un resultado por materia cuando la estructura oficial del examen se encuentre organizada directamente mediante materias.

Podrá permitirse conocer:

* materia evaluada;
* módulo, cuando exista;
* resultado;
* puntuación cuando proceda;
* revisión;
* observaciones;
* y otras evidencias necesarias.

La profundidad concreta del registro dependerá de las necesidades del dominio.

### 12.7. Situación académica final

La situación académica final de un AlumnoActa podrá depender de la combinación de:

* formación;
* prácticas;
* módulos;
* materias;
* examen;
* requisitos administrativos;
* reconocimiento médico;
* tasas;
* documentación;
* y demás condiciones exigibles.

La situación académica final no deberá confundirse con:

* el Resultado general de un Examen;
* el Resultado de un módulo;
* el Resultado de una materia;
* ni el estado económico del AlumnoActa.

La superación del examen no implica por sí sola la obtención automática de la titulación cuando existan otros requisitos pendientes.

### 12.8. Convocatorias de examen

Las convocatorias oficiales asociadas al examen de un Título se representarán conceptualmente mediante `TituloConvocatoriaExamen`.

Un Título que requiera examen podrá disponer de múltiples TituloConvocatoriaExamen a lo largo del tiempo.

Cada TituloConvocatoriaExamen podrá conservar la información oficial correspondiente a su convocatoria, como fecha, periodo de matrícula, ámbito, organismo competente, referencia oficial, estado y demás condiciones aplicables.

Conceptualmente:

`Título 1 — 0..* TituloConvocatoriaExamen`

`Acta → 0..1 TituloConvocatoriaExamen prevista`

Su clasificación concreta deberá derivarse de la regulación aplicable.

La convocatoria aplicable deberá poder relacionarse con:

* fecha;
* ámbito;
* organismo;
* centro;
* tasa;
* normativa;
* y condiciones correspondientes.

Un Acta podrá utilizar una TituloConvocatoriaExamen como convocatoria prevista.

La convocatoria prevista del Acta no obligará individualmente a todos sus alumnos.

La convocatoria utilizada por un AlumnoActa deberá poder conservarse mediante AlumnoActaConvocatoria, junto con matrícula, admisión, presentación, tasa, incidencias y demás información específica.

### 12.9. Lugar de examen

Una TituloConvocatoriaExamen podrá disponer de uno o varios LugarExamen establecidos oficialmente.

Un Acta podrá conservar un LugarExamen previsto con fines de planificación.

Dicho lugar previsto no deberá sustituir el lugar oficial o efectivo aplicable a cada Alumno.

Cuando una convocatoria permita varios lugares, AlumnoActaConvocatoria deberá poder identificar el LugarExamen asignado o efectivamente utilizado por el Alumno.

Cuando exista examen presencial o actividad evaluable en una ubicación concreta deberá poder identificarse el LugarExamen correspondiente.

Los lugares oficialmente disponibles deberán mantenerse asociados al contexto de TituloConvocatoriaExamen.

El Acta podrá conservar únicamente información prevista necesaria para su planificación.

El LugarExamen efectivo de un Alumno deberá conservarse en AlumnoActaConvocatoria cuando resulte necesario diferenciarlo de otros lugares disponibles o previstos.

Los cambios posteriores en los lugares publicados no deberán modificar retroactivamente el lugar histórico utilizado por un Alumno.

### 12.10. Fecha de examen

Las Fechas funcionales relacionadas con el Examen deberán representarse mediante `Fecha` y clasificarse mediante `Tipo` cuando corresponda.

Podrá existir:

* fecha general prevista para el Acta;
* fecha oficial de convocatoria;
* fecha específica para un alumno;
* o una fecha diferente derivada de una condición territorial o administrativa válida.

Cuando la fecha individual difiera de la general deberá conservarse el motivo y la referencia correspondiente.

### 12.11. Tasas de examen

Determinados exámenes podrán requerir el pago de una tasa oficial.

Esta tasa deberá diferenciarse de:

* precio del curso;
* precio o coste asociado a la participación del AlumnoActa;
* pagos internos;
* y otras tasas de expedición o tramitación.

Deberá poder conservarse la relación entre:

* Alumno;
* AlumnoActa;
* AlumnoActaConvocatoria;
* TituloConvocatoriaExamen;
* concepto;
* importe;
* fecha;
* pago;
* y referencia oficial aplicable.

### 12.12. Evaluación, procedencia y revisión

Todo Resultado oficial de Examen deberá poder interpretarse dentro de la participación que lo originó. `AlumnoActaConvocatoria` constituye el contexto ordinario de una participación de un AlumnoActa en una convocatoria determinada.

Cuando exista Resultado general de Examen, este deberá poder quedar referido inequívocamente a la `AlumnoActaConvocatoria` en la que se obtuvo. Del mismo modo, los Resultados conservados mediante `AlumnoExamenModulo` y `AlumnoExamenMateria` deberán identificar la `AlumnoActaConvocatoria` de origen cuando procedan de un Examen oficial.

La existencia de dicha relación de procedencia no convierte `AlumnoActaConvocatoria` en Resultado: participación, Estado y Resultado continúan siendo responsabilidades diferentes.

Los Resultados podrán ser objeto de revisión cuando el procedimiento correspondiente lo permita. Cuando una revisión, alegación, corrección administrativa, anulación de pregunta u otra actuación afecte al dato evaluativo, la evolución se representará conceptualmente mediante `RevisionResultadoExamen` cuando resulte necesario conservar identidad y trazabilidad propias de la actuación.

`RevisionResultadoExamen` deberá permitir conocer, según corresponda:

* la `AlumnoActaConvocatoria` afectada;
* si la actuación afecta al Resultado general, a `AlumnoExamenModulo` o a `AlumnoExamenMateria`;
* Resultado o dato evaluativo previo;
* Resultado o dato válido posterior cuando exista modificación;
* Fecha;
* órgano, responsable o procedencia;
* motivo;
* Documento o evidencia justificativa cuando corresponda;
* observaciones;
* y demás información necesaria para reconstruir la evolución.

Una revisión sin modificación podrá conservarse igualmente cuando tenga relevancia funcional. `RevisionResultadoExamen` no constituirá por sí misma una nueva participación ni un nuevo intento.

### 12.13. Repetición de examen

Cuando un AlumnoActa no supere un examen o módulo podrá participar en otra convocatoria cuando esté permitido.

Cada participación sucesiva deberá conservarse históricamente mediante su `AlumnoActaConvocatoria` y los Resultados que procedan de ella.

No se introduce un concepto independiente `IntentoExamen` mientras `AlumnoActaConvocatoria` identifique suficientemente cada hecho evaluativo oficial. Si en el futuro apareciera un escenario real con varios intentos evaluativos independientes dentro de una misma participación, deberá revisarse esta decisión.

No deberá sustituirse una participación o Resultado anterior por el siguiente.

Deberá poder conocerse:

* convocatoria;
* `AlumnoActaConvocatoria`;
* fecha;
* módulo;
* materias;
* Resultados;
* revisiones o rectificaciones;
* y evolución del AlumnoActa.

### 12.14. AlumnoActaTraslado y resultados de examen

Cuando un AlumnoActa cambie de Acta, los resultados obtenidos anteriormente no deberán desaparecer.

Deberá determinarse si dichos resultados:

* continúan siendo válidos;
* requieren reconocimiento;
* no son aplicables;
* deben repetirse;
* o quedan únicamente como histórico.

La validez dependerá de las reglas aplicables a la titulación y al Acta de destino.

### 12.15. Cambio de titulación y resultados

Cuando un AlumnoActa cambie de Título, no deberá asumirse que los resultados obtenidos para la titulación anterior son automáticamente válidos.

Podrá existir reconocimiento total o parcial cuando:

* los módulos sean equivalentes;
* las materias coincidan;
* la normativa lo permita;
* los resultados mantengan vigencia;
* o exista una regla oficial de convalidación.

La decisión deberá conservar trazabilidad.

### 12.16. Exámenes y calendario

Las convocatorias, exámenes y revisiones podrán generar eventos de calendario.

Estos eventos podrán incluir:

* fecha y hora;
* lugar;
* convocatoria;
* alumnos afectados;
* documentación necesaria;
* límites de inscripción;
* fechas de pago;
* y otros datos relevantes.

### 12.17. Exámenes y notificaciones

El sistema podrá generar notificaciones relacionadas con:

* convocatoria;
* inscripción;
* cambio de fecha;
* cambio de lugar;
* recordatorio;
* tasa pendiente;
* resultado;
* revisión;
* recuperación;
* o cualquier otra comunicación relevante.

Las notificaciones deberán conservar la relación con su origen cuando resulte necesario.

### 12.18. Trazabilidad de evaluación

El proceso de evaluación deberá permitir conocer razonablemente:

* qué Título se evaluaba;
* en qué Acta;
* qué Alumno;
* qué AlumnoActa;
* qué convocatoria;
* qué módulos y materias;
* qué fecha;
* qué lugar;
* qué resultado;
* qué normativa se aplicó;
* y qué revisiones o cambios posteriores existieron.

El proceso de evaluación deberá permitir conocer razonablemente:

* qué Título se evaluaba;
* en qué Acta;
* qué Alumno;
* qué AlumnoActa;
* qué TituloConvocatoriaExamen;
* qué AlumnoActaConvocatoria cuando corresponda;
* qué TituloExamenModulo y TituloExamenMateria resultaban aplicables;
* qué Resultados se obtuvieron;
* qué Fecha;
* qué LugarExamen;
* qué Normativa se aplicó;
* y qué revisiones, repeticiones o reconocimientos posteriores existieron.

---

## 13. Buques, lugares y recursos

### 13.1. Concepto de recurso

Un recurso representa un elemento necesario o útil para organizar y desarrollar un Acta.

Los recursos identificados actualmente incluyen, entre otros:

* Centros;
* Instructores;
* Buques;
* Vehiculos;
* Remolques;
* LugarPractica;
* LugarExamen;
* instalaciones;
* equipamiento;
* y otros elementos que puedan resultar necesarios.

Desplazamiento no deberá considerarse un recurso.

Desplazamiento representa un hecho operativo en el que podrán intervenir uno o varios recursos.

La naturaleza de cada recurso deberá conservarse explícitamente.

No deberán sustituirse todos ellos por un único concepto genérico cuando sus responsabilidades sean diferentes.

### 13.2. Asignación y utilización de recursos

Un Acta podrá disponer de uno o varios recursos previstos o asignados.

Un recurso podrá relacionarse:

* de forma general con el Acta;
* con un ActaPractica determinada;
* con un Desplazamiento;
* con otra actividad concreta;
* o con varios de dichos contextos cuando corresponda.

La relación deberá permitir conocer, según el contexto:

* recurso;
* función;
* periodo;
* actividad;
* obligatoriedad;
* disponibilidad;
* condiciones;
* utilización prevista;
* utilización efectiva;
* y demás información necesaria.

Deberán mantenerse diferenciadas:

* disponibilidad del Recurso;
* previsión;
* asignación;
* utilización efectiva;
* y utilización histórica.

La existencia o disponibilidad de un Recurso no implicará automáticamente su asignación ni su utilización.

No deberá suponerse que un recurso utilizado en una actividad concreta se encuentra asignado con carácter general a toda el Acta.

Las relaciones deberán conservar la naturaleza específica del recurso y la función que desempeñe en cada contexto.

### 13.3. Buque

El `Buque` representa una embarcación que puede utilizarse como recurso dentro del dominio.

Podrá participar en:

* prácticas;
* seguridad;
* apoyo;
* actividades formativas;
* desplazamientos;
* demostraciones;
* u otras actividades autorizadas.

### 13.4. Función del Buque

Un mismo Buque podrá desempeñar diferentes funciones según su asignación.

Podrá actuar, por ejemplo, como:

* principal;
* apoyo;
* práctica;
* seguridad;
* reserva.

Las funciones concretas deberán clasificarse mediante `Tipo` cuando corresponda.

La enumeración anterior es únicamente ilustrativa y no constituye un conjunto cerrado de valores.

La función deberá corresponder al contexto concreto de utilización.

### 13.5. Requisitos del Buque

Cuando una actividad exija determinadas características, el Buque deberá cumplirlas.

Podrán resultar relevantes:

* tipo de embarcación;
* eslora;
* capacidad;
* motor;
* equipamiento;
* seguridad;
* documentación;
* seguro;
* mantenimiento;
* inspecciones;
* disponibilidad;
* y otros requisitos.

### 13.6. Disponibilidad del Buque

La asignación de un Buque deberá poder tener en cuenta su disponibilidad.

No deberá programarse el mismo recurso para actividades incompatibles en el mismo periodo.

Las reglas concretas de disponibilidad, incompatibilidad y resolución de conflictos deberán establecerse mediante `DOM-002`, los procesos y los casos de uso responsables.

### 13.7. Fechas funcionales del Buque

Un Buque podrá disponer de múltiples `Fecha` relacionadas con hechos funcionales de su ciclo de vida.

Podrán encontrarse, entre otras:

* mantenimiento;
* revisión;
* inspección;
* seguro;
* documentación;
* disponibilidad;
* alta;
* baja;
* renovación;
* y otros hechos temporales relevantes.

Estas Fechas deberán representarse mediante el mecanismo común `Fecha` y clasificarse mediante `Tipo` cuando corresponda.

No deberán confundirse con:

* marcas temporales internas de persistencia;
* ni con `EventoCalendario`.

Una Fecha funcional podrá existir sin que resulte necesario crear un EventoCalendario asociado.

### 13.8. Base del Buque

La ubicación o base física de un Buque deberá mantenerse diferenciada de su Centro de referencia.

`BuqueBase` representa la ubicación habitual o temporal en la que un Buque se encuentra disponible, almacenado, amarrado o preparado para su utilización durante un periodo determinado.

La base podrá corresponder tanto a una ubicación marítima como terrestre.

Por ejemplo, podrá tratarse de:

* puerto;
* pantalán;
* instalación;
* nave;
* garaje;
* Centro;
* ubicación de almacenamiento;
* u otro lugar adecuado para el Buque.

Un Buque podrá disponer de diferentes BuqueBase a lo largo del tiempo.

BuqueBase deberá permitir conservar la evolución histórica de dichas bases.

Un Buque transportable podrá desplazarse desde su BuqueBase hasta el LugarPractica u otra ubicación en la que vaya a ser utilizado.

Por tanto, BuqueBase no deberá interpretarse necesariamente como:

* lugar de botadura;
* lugar de inicio de una práctica;
* puerto desde el que comienza la navegación;
* ni lugar efectivo de utilización del Buque.

Un cambio posterior de base no deberá modificar la información histórica correspondiente a Actas o prácticas anteriores.

### 13.9. Transporte y desplazamiento de recursos

Determinados recursos podrán necesitar desplazarse entre diferentes ubicaciones antes, durante o después de su utilización.

Esto podrá ocurrir, entre otros casos, cuando:

* un Buque transportable sea trasladado por carretera hasta un LugarPractica;
* un Instructor deba desplazarse para participar en una actividad;
* deban transportarse materiales o equipamiento;
* o resulte necesario movilizar otros recursos del dominio.

El desplazamiento deberá mantenerse diferenciado de la utilización funcional que lo motiva.

`Desplazamiento` representa un traslado concreto realizado o previsto entre un origen y un destino.

Podrá conservar, cuando corresponda:

* origen;
* destino;
* Fechas previstas;
* Fechas efectivas;
* motivo;
* Tipo;
* estado;
* observaciones;
* y demás información propia del traslado.

Un Desplazamiento podrá relacionarse con el Acta, ActaPractica u otro contexto funcional que lo origine.

Un Desplazamiento deberá poder identificar, cuando corresponda, las Personas que intervienen en él.

Entre dichas participaciones podrá encontrarse:

* conductor del Vehiculo;
* responsable del transporte;
* Instructor desplazado;
* acompañantes;
* personal de apoyo;
* u otras Personas necesarias.

La participación de una Persona en un Desplazamiento deberá conservarse mediante `DesplazamientoPersona` cuando resulte necesario mantener contexto propio de dicha intervención.

Conceptualmente:

`Desplazamiento 1 — 0..* DesplazamientoPersona`

`Persona 1 — 0..* DesplazamientoPersona`

Cada `DesplazamientoPersona` deberá corresponder exactamente a un Desplazamiento y exactamente a una Persona.

La función desempeñada deberá poder distinguirse mediante `Tipo` cuando resulte necesario. Una misma Persona podrá desempeñar cero, una o múltiples funciones contextuales dentro del mismo Desplazamiento. Cuando varias funciones necesiten conservarse de forma independiente, podrán existir varias participaciones `DesplazamientoPersona` para la misma pareja Persona–Desplazamiento, siempre que cada una represente un significado funcional diferenciable.

`DesplazamientoPersona` podrá conservar el periodo, función, Estado, Fechas, condiciones, observaciones y demás información necesaria para interpretar la participación. Deberá poder diferenciarse la participación prevista de la efectiva y conservar los cambios posteriores sin reescribir retroactivamente las participaciones anteriores con significado histórico.

No se introduce una clase adicional `DesplazamientoPersonaFuncion` mientras la función pueda formar parte del significado de cada participación contextual, siguiendo el mismo criterio utilizado por otras participaciones contextuales del modelo.

La condición de Instructor no implicará automáticamente que dicha Persona sea también conductora del Vehiculo utilizado.

Cuando la conducción exija una habilitación o requisito determinado deberá poder comprobarse que la Persona correspondiente reúne las condiciones necesarias.

#### 13.9.1. Vehiculo

`Vehiculo` representa un vehículo terrestre que puede utilizarse para desplazamientos y necesidades logísticas del dominio.

Podrá utilizarse, entre otros fines, para:

* transportar un Remolque;
* desplazar Instructores u otras Personas;
* transportar materiales;
* trasladar equipamiento;
* prestar apoyo logístico;
* u otras necesidades permitidas.

Vehiculo podrá necesitar información propia relativa a:

* identificación;
* matrícula;
* Tipo;
* características;
* estado;
* documentación;
* seguro;
* inspecciones;
* mantenimiento;
* disponibilidad;
* titularidad o referencia organizativa;
* y demás condiciones necesarias.

#### 13.9.2. Remolque

`Remolque` representa un recurso utilizado para transportar uno o varios elementos compatibles, especialmente Buques transportables.

Remolque podrá necesitar información propia relativa a:

* identificación;
* matrícula cuando corresponda;
* Tipo;
* capacidad;
* características;
* condiciones técnicas relevantes para determinar su compatibilidad con otros recursos;
* estado;
* documentación;
* seguro;
* inspecciones;
* mantenimiento;
* disponibilidad;
* titularidad o referencia organizativa;
* y demás condiciones necesarias.

No deberá suponerse que un Remolque pertenece funcionalmente a un único Buque.

Un mismo Remolque podrá ser compatible con diferentes Buques y un Buque podrá utilizar diferentes Remolques cuando las condiciones lo permitan.

La compatibilidad entre Buque y Remolque no deberá interpretarse como utilización efectiva.
También deberá poder distinguirse la compatibilidad entre Vehiculo y Remolque cuando las características técnicas, autorizaciones o limitaciones aplicables así lo requieran.

La compatibilidad representa una posibilidad de utilización y no un hecho histórico.

Por tanto, deberán mantenerse diferenciados:

* Vehiculos compatibles con un Remolque;
* Buques compatibles con un Remolque;
* y Vehiculo, Remolque y Buque efectivamente utilizados en un Desplazamiento concreto.

La utilización efectiva del Vehiculo, Remolque y Buque deberá conservarse en el Desplazamiento concreto correspondiente.

Vehiculo, Remolque y Buque podrán intervenir de forma independiente o en combinaciones parciales o completas según resulte funcionalmente válido. No deberá suponerse que todo Desplazamiento exige simultáneamente los tres elementos. La composición utilizada podrá además ser distinta en la ida y en un eventual regreso.

Cuando un Buque permanezca en el destino temporalmente o sin retorno determinado, Vehiculo y/o Remolque podrán realizar posteriormente otro Desplazamiento sin el Buque. Cada trayecto funcionalmente relevante conservará los elementos que realmente hayan intervenido.

Conceptualmente, la compatibilidad deberá representarse mediante relaciones independientes entre los recursos implicados:

* Buque podrá ser compatible con cero o múltiples Remolques, y un Remolque podrá ser compatible con cero o múltiples Buques;
* Remolque podrá ser compatible con cero o múltiples Vehiculos, y un Vehiculo podrá ser compatible con cero o múltiples Remolques.

Estas compatibilidades constituyen relaciones conceptuales muchos a muchos y no deberán interpretarse como asignación, disponibilidad ni utilización efectiva.

Mientras la compatibilidad pueda determinarse a partir de las características y condiciones de los recursos relacionados, no será necesario atribuir identidad conceptual propia a la relación.

Si en el futuro una combinación concreta necesitara conservar información propia que no pertenezca adecuadamente a ninguno de los recursos relacionados, deberá revisarse entonces si la relación necesita contenido conceptual propio. Esta posibilidad de evolución no deberá anticiparse mediante una clase relacional mientras dicha responsabilidad no esté consolidada.

#### 13.9.3. Desplazamiento de un Buque transportable

Cuando un Buque sea transportado hasta una ubicación de utilización deberán mantenerse diferenciados:

* la BuqueBase de origen;
* el Desplazamiento;
* el Vehiculo utilizado;
* el Remolque utilizado;
* el Buque transportado;
* el lugar de destino;
* el LugarPractica cuando corresponda;
* y la utilización efectiva posterior del Buque.

La BuqueBase no deberá interpretarse necesariamente como lugar de botadura, inicio de navegación o LugarPractica.

El transporte de un Buque podrá modificar temporalmente la disponibilidad del propio Buque, del Vehiculo, del Remolque y de las Personas participantes en el desplazamiento.

#### 13.9.4. Consecuencias económicas

Un Desplazamiento, Vehiculo, Remolque o recurso transportado podrá originar consecuencias económicas.

Entre ellas podrán encontrarse:

* combustible;
* kilometraje;
* peajes;
* aparcamiento;
* alquiler;
* mantenimiento;
* reparaciones;
* dietas;
* alojamiento;
* gastos de preparación;
* y otros costes aplicables.

Las consecuencias económicas deberán representarse mediante el modelo económico general.

Cuando exista ApunteContable, Desplazamiento, Vehiculo, Remolque, Buque, ActaPractica u otros elementos relacionados podrán actuar como causantes mediante ApunteCausante.

Un mismo gasto no deberá duplicarse artificialmente para representar su relación con varios causantes.


### 13.10. Lugar de práctica

El `LugarPractica` representa una ubicación funcional específica en la que puede desarrollarse una actividad práctica cuando la referencia del Centro aplicable al Acta no resulte suficiente para describir la realización.

Su naturaleza podrá clasificarse mediante `Tipo`, manteniendo una clasificación extensible y sin introducir subclases específicas por clase de lugar.

Podrá disponer de características relacionadas con:

* naturaleza o clasificación;
* tipo de actividad compatible;
* capacidad;
* ubicación;
* disponibilidad;
* restricciones;
* autorización;
* instalaciones;
* o condiciones específicas.

La relación ordinaria ActaPractica—LugarPractica será opcional (`0..1` LugarPractica específico por ActaPractica). Cuando no exista LugarPractica específico, la referencia de ubicación será el Centro aplicable al Acta. No se modelarán aulas, salas ni otros espacios internos del Centro.

El LugarPractica efectivo específico de una realización deberá mantenerse en `ActaPractica` cuando corresponda. Si la realización necesita varias localizaciones diferenciadas, podrá utilizarse `TramoActaPractica` con la granularidad necesaria.

LugarPractica deberá permanecer diferenciado de:

* Centro;
* LugarExamen;
* y BuqueBase;

aunque algunos de ellos puedan coincidir físicamente.

### 13.11. Lugar de examen

El `LugarExamen` representa una ubicación utilizada para actividades de examen.

Podrá admitir diferentes modalidades cuando resulte necesario.

Su utilización podrá depender de:

* convocatoria;
* organismo;
* tipo de examen;
* capacidad;
* ámbito;
* disponibilidad;
* o autorización.

### 13.12. Lugar y Centro

`LugarPractica`, `LugarExamen` y `Centro` representan conceptos diferentes.

Podrán coincidir físicamente, pero no deberán confundirse.

El Centro posee principalmente significado organizativo.

El Lugar representa principalmente la ubicación funcional de una actividad.

### 13.13. PlantillaRecurso y recursos efectivos

`PlantillaRecurso` representa la previsión reutilizable de un Recurso dentro de una Plantilla de Acta.

La existencia de un PlantillaRecurso no implica:

* asignación efectiva;
* disponibilidad confirmada;
* utilización real;
* ni utilización histórica.

Al materializar una Plantilla de Acta, el recurso previsto deberá convertirse o proponerse mediante la relación funcional que corresponda a su naturaleza.

Por tanto:

**PlantillaRecurso → previsión**

**relación efectiva del Acta → asignación o utilización según contexto**

Las modificaciones posteriores realizadas sobre la plantilla no deberán reinterpretar las relaciones ya materializadas en un Acta.

### 13.14. Sustitución de recursos

Durante la vida de un Acta podrá ser necesario sustituir un recurso.

Por ejemplo:

* instructor indisponible;
* avería de Buque;
* cambio de lugar;
* indisponibilidad de centro;
* cambio administrativo;
* o causa de fuerza mayor.

La sustitución no deberá borrar la asignación histórica anterior cuando esta haya tenido efecto.

### 13.15. Recursos y calendario

Las asignaciones de recursos podrán generar o condicionar eventos de calendario.

Un evento podrá depender de:

* Buque;
* Instructor;
* Centro;
* LugarPractica;
* LugarExamen;
* o varios de ellos simultáneamente.

La planificación deberá permitir detectar incompatibilidades cuando sea necesario.

### 13.16. Recursos y notificaciones

Los cambios relevantes de recurso podrán originar notificaciones.

Entre otros:

* cambio de instructor;
* cambio de Buque;
* cambio de lugar;
* cancelación;
* indisponibilidad;
* cambio de horario;
* o sustitución.

### 13.17. Histórico de recursos

El sistema deberá conservar suficiente información para conocer qué recursos se utilizaron realmente en una actividad o Acta.

No deberá reinterpretarse un curso histórico en función de la situación o asignación actual de los recursos.

---

## 14. Fechas y temporalidad

### 14.1. Concepto de Fecha

`Fecha` representa un hecho temporal funcional asociado a un concepto del dominio.

Su finalidad es registrar de forma común, extensible e histórica cuándo ocurre, comienza, finaliza, vence, se expide, se renueva, se revisa o adquiere relevancia un hecho determinado.

Las fechas funcionales del dominio deberán representarse preferentemente mediante `Fecha`, evitando incorporar atributos específicos de fecha en cada concepto cuando su significado pueda expresarse mediante la asociación con Fecha y su correspondiente Tipo.

Este criterio tiene como finalidad:

* evitar la proliferación de atributos temporales específicos en los diferentes conceptos;
* permitir añadir nuevos tipos de fecha sin modificar estructuralmente los conceptos afectados;
* conservar múltiples hechos temporales del mismo Tipo cuando exista histórico;
* mantener de forma uniforme fechas pertenecientes a conceptos de distinta naturaleza;
* y facilitar su clasificación, consulta, trazabilidad y tratamiento transversal.

Conceptualmente:

`concepto del dominio → 0..* Fecha`

Cada Fecha deberá corresponder a un único concepto del dominio.

Una misma entidad podrá disponer de múltiples Fechas, incluso varias del mismo Tipo, cuando representen hechos históricos diferentes.

Por ejemplo, un Buque podrá conservar sucesivamente diferentes Fechas clasificadas como mantenimiento, revisión o inspección sin que la incorporación de una nueva Fecha elimine las anteriores.

La última Fecha, próxima Fecha u otra Fecha relevante de un Tipo determinado deberá obtenerse conforme a las reglas aplicables y no mediante la pérdida del histórico anterior.

`Fecha` deberá permitir la precisión temporal necesaria para el hecho representado, incluyendo fecha y hora cuando corresponda.

Las marcas temporales internas utilizadas exclusivamente para la persistencia o trazabilidad técnica, como creación, modificación o eliminación lógica de registros, no deberán considerarse por sí mismas Fechas funcionales del dominio.

La utilización de Fecha constituye una decisión conceptual del modelo y no deberá reconsiderarse durante el posterior diseño UML, lógico o de implementación salvo que aparezca un nuevo requisito de dominio que justifique expresamente su revisión.

### 14.2. Asociación transversal de Fecha

`Fecha` constituye un concepto transversal que puede relacionarse con diferentes conceptos del dominio.

Podrán existir Fechas relacionadas, entre otros, con:

* Título;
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
* y otros conceptos que necesiten hechos temporales funcionales.

Conceptualmente:

`concepto del dominio → 0..* Fecha`

Cada Fecha deberá corresponder a un único concepto del dominio.

La utilización transversal de `Fecha` constituye una decisión cerrada del modelo.

Su persistencia se ha definido mediante un mecanismo polimórfico, cuya representación nominal y física se regula en `NOM-003`.

`DOM-000` no establece las columnas, índices ni mecanismos técnicos de dicha persistencia.

La solución física deberá conservar siempre:

* el concepto al que corresponde la Fecha;
* su clasificación mediante `Tipo`;
* su valor temporal;
* su multiplicidad;
* y su histórico funcional.

### 14.3. Tipo de Fecha

La expresión «Tipo de Fecha» describe la clasificación funcional aplicada a `Fecha` mediante el mecanismo general `Tipo`.

No constituye un concepto independiente distinto de `Tipo`.

Tipo determina el significado funcional de la Fecha dentro del concepto al que se encuentra asociada.

Entre las posibles clasificaciones podrán encontrarse:

* nacimiento;
* inicio;
* fin;
* alta;
* baja;
* examen;
* convocatoria;
* cierre;
* reapertura;
* cancelación;
* vencimiento;
* expedición;
* renovación;
* práctica;
* pago;
* revisión;
* mantenimiento;
* inspección;
* seguro;
* salida prevista;
* llegada prevista;
* salida efectiva;
* llegada efectiva;
* u otras necesarias.

La clasificación mediante Tipo deberá permitir ampliar los significados temporales admitidos sin obligar a modificar estructuralmente los conceptos relacionados.

Un mismo concepto podrá disponer de varias Fechas clasificadas mediante el mismo Tipo cuando representen hechos históricos distintos.

No deberá establecerse conceptualmente una restricción general de unicidad entre concepto y Tipo de Fecha.

Cuando un determinado contexto requiera limitar el número de Fechas de un Tipo, dicha limitación deberá establecerse mediante la regla de negocio correspondiente.

Por ejemplo, Persona podrá admitir una única Fecha válida de Tipo nacimiento, mientras que un Buque podrá disponer históricamente de múltiples Fechas de Tipo mantenimiento o revisión.

### 14.4. Fecha frente a EventoCalendario

Una `Fecha` y un `EventoCalendario` no representan el mismo concepto.

Una Fecha expresa principalmente un dato temporal asociado a una entidad.

Un EventoCalendario representa una actividad, acontecimiento o planificación que puede tener:

* comienzo;
* finalización;
* duración;
* participantes;
* recursos;
* lugar;
* estado;
* recordatorios;
* y otras propiedades operativas.

Una Fecha podrá existir sin que sea necesario crear un evento de calendario.

Del mismo modo, un evento podrá utilizar varias fechas o momentos para definir su planificación.

### 14.5. Fechas históricas

Las fechas funcionales deberán conservar su significado histórico.

Modificar una planificación futura no deberá alterar una fecha histórica que represente un hecho realmente sucedido.

La incorporación de una nueva Fecha del mismo Tipo no deberá invalidar, sustituir ni eliminar automáticamente las Fechas anteriores cuando estas representen hechos históricos válidos.

Cuando una Fecha haya sido anulada, corregida o invalidada deberá poder conservarse la información necesaria para interpretar dicha circunstancia sin confundirla con una simple Fecha histórica anterior.

El estado activo de una Fecha no deberá utilizarse para identificar automáticamente cuál es la última Fecha de un Tipo.

La Fecha actual, última, próxima o aplicable deberá determinarse según su Tipo, valor temporal, estado y reglas funcionales correspondientes.

### 14.6. Fechas oficiales

Las fechas procedentes de convocatorias, organismos o publicaciones oficiales deberán distinguirse de las fechas meramente organizativas.

Podrán existir, por ejemplo:

* fecha oficial de convocatoria;
* fecha de examen;
* límite de inscripción;
* límite de pago;
* publicación oficial;
* u otras.

La referencia oficial correspondiente deberá conservarse cuando resulte necesaria.

### 14.7. Fechas individuales

Un AlumnoActa podrá disponer de Fechas específicas diferentes de las generales del Acta.

Esto podrá producirse por:

* cambio de convocatoria;
* traslado;
* exención;
* ámbito territorial;
* cambio de Acta;
* recuperación;
* o cualquier otra causa válida.

La diferencia deberá quedar justificada y trazable.

### 14.8. Fechas funcionales de recursos y elementos técnicos

Algunas entidades podrán disponer de fechas técnicas que no representan actividad formativa.

Entre ellas podrán existir:

* mantenimiento;
* revisión;
* vigencia;
* seguro;
* inspección;
* alta;
* baja;
* renovación;
* o caducidad.

El hecho de que una Fecha se refiera a mantenimiento, seguro, inspección o vigencia de un Recurso no la convierte en una marca temporal técnica de persistencia.

Estas Fechas continúan perteneciendo al dominio.

Estas fechas deberán distinguirse de los eventos planificados del calendario.

### 14.9. Fechas internas del sistema

Las fechas funcionales del dominio deberán diferenciarse de las marcas temporales técnicas utilizadas por el sistema para controlar creación, modificación o eliminación lógica de registros.

Estas marcas internas no sustituyen a las fechas funcionales necesarias para representar hechos del dominio.

---

## 15. Calendario y planificación

### 15.1. EventoCalendario

`EventoCalendario` representa una actividad, acontecimiento o planificación que necesita ser gestionada operativamente dentro del calendario.

EventoCalendario no sustituye a Fecha.

Las Fechas funcionales relacionadas con el evento deberán mantenerse mediante el mecanismo común Fecha y clasificarse mediante Tipo.

EventoCalendario aporta el contexto operativo que permite coordinar, entre otros aspectos:

* actividad;
* participantes;
* recursos;
* lugares;
* planificación;
* estado;
* recordatorios;
* notificaciones;
* disponibilidad;
* incompatibilidades;
* y demás condiciones necesarias.

Podrá utilizarse, entre otros casos, para gestionar:

* sesiones formativas;
* ActaPractica;
* exámenes;
* convocatorias;
* Desplazamiento;
* citas;
* reuniones;
* vencimientos;
* mantenimiento;
* inspecciones;
* actividades administrativas;
* y otros hechos que necesiten planificación.

La existencia de una Fecha no obligará automáticamente a crear un EventoCalendario.

Del mismo modo, un EventoCalendario podrá disponer de varias Fechas funcionales clasificadas mediante Tipo.

Por ejemplo, un EventoCalendario podrá disponer de Fechas correspondientes a:

* inicio previsto;
* fin previsto;
* inicio confirmado;
* fin confirmado;
* inicio efectivo;
* fin efectivo;
* cancelación;
* u otros momentos relevantes.

El concepto funcional que origine el evento deberá conservar su propia identidad.

Por tanto, un ActaPractica continuará siendo ActaPractica y un Desplazamiento continuará siendo Desplazamiento aunque dispongan de planificación mediante EventoCalendario.

### 15.2. Relación con el dominio

Un EventoCalendario podrá relacionarse con diferentes conceptos del dominio cuando sea necesario planificar, coordinar o visualizar temporalmente un hecho.

Entre ellos podrán encontrarse:

* Acta;
* AlumnoActa;
* AlumnoActaTraslado;
* ActaPractica;
* AlumnoActaPractica;
* TituloConvocatoriaExamen;
* AlumnoActaConvocatoria;
* Desplazamiento;
* Buque;
* Vehiculo;
* Remolque;
* Centro;
* LugarPractica;
* LugarExamen;
* Documento;
* ObligacionEconomica;
* Pago;
* mantenimiento;
* inspecciones;
* y otros conceptos planificables.

La relación con EventoCalendario no deberá sustituir la relación funcional existente entre dichos conceptos.

EventoCalendario deberá poder identificar el concepto o contexto que origina la planificación cuando dicha relación resulte necesaria para interpretar el evento.

La representación técnica de estas asociaciones corresponderá al diseño de datos y de persistencia responsable.

`DOM-000` establece únicamente la necesidad conceptual de conservar la relación entre el EventoCalendario y el contexto funcional que origina la planificación.

### 15.3. Eventos generales e individuales

Deberá diferenciarse entre:

* eventos generales del Acta;
* eventos correspondientes a un grupo;
* eventos asociados a un recurso;
* y eventos individuales asociados a un AlumnoActa.

Esto permitirá representar correctamente situaciones donde un alumno tenga una planificación diferente de la general.

También podrán existir eventos asociados específicamente a recursos o procesos logísticos.

Por ejemplo, un Desplazamiento podrá disponer de planificación propia diferente del ActaPractica que lo motiva.

Una misma actividad podrá originar diferentes eventos cuando resulte necesario coordinar momentos distintos, recursos diferentes o participantes con planificaciones no coincidentes.

La existencia de varios EventosCalendario relacionados con un mismo contexto no deberá provocar duplicación del hecho funcional que los origina.

### 15.4. Modificación y reprogramación de eventos

Un EventoCalendario podrá:

* crearse;
* modificarse;
* confirmarse;
* reprogramarse;
* cancelarse;
* completarse;
* o archivarse.

Las modificaciones de planificación deberán conservarse de forma compatible con el histórico funcional.

Cuando una modificación produzca nuevas Fechas previstas o confirmadas, no deberá eliminar automáticamente las Fechas anteriores cuando estas sean necesarias para conocer la planificación histórica.

Una reprogramación podrá afectar, entre otros elementos, a:

* participantes;
* recursos;
* lugares;
* disponibilidad;
* Desplazamiento;
* Recordatorios;
* Notificaciones;
* y otras actividades dependientes.

Los cambios relevantes deberán poder producir las revisiones, recordatorios o comunicaciones necesarias.

La modificación del EventoCalendario no deberá alterar automáticamente los hechos efectivos ya consolidados en el concepto funcional que lo originó.

### 15.5. Participantes, lugares y recursos del evento

Un EventoCalendario podrá relacionarse con las Personas, lugares y recursos necesarios para su realización.

Entre ellos podrán encontrarse:

* Persona;
* Alumno;
* Instructor;
* Buque;
* Vehiculo;
* Remolque;
* Centro;
* LugarPractica;
* LugarExamen;
* instalaciones;
* equipamiento;
* y otros recursos aplicables.

La relación deberá permitir conocer qué participantes y recursos se encuentran comprometidos durante el periodo correspondiente.

La planificación deberá poder utilizar esta información para comprobar:

* disponibilidad;
* participación;
* compatibilidad;
* coincidencias temporales;
* incompatibilidades;
* tiempos de preparación;
* tiempos de desplazamiento;
* utilización efectiva;
* y demás condiciones necesarias.

Cuando exista un Desplazamiento, la disponibilidad deberá considerar todo el periodo en el que resulten necesarios:

* Vehiculo;
* Remolque;
* Buque;
* Persona conductora;
* demás Personas participantes;
* y otros recursos utilizados.

Un recurso no deberá considerarse disponible únicamente porque la actividad principal todavía no haya comenzado o ya haya finalizado si continúa comprometido por preparación, transporte, regreso, descarga u otra operación necesaria.

### 15.6. Calendario e histórico

Los cambios de planificación no deberán destruir el histórico cuando resulte necesario conocer:

* qué estaba previsto;
* qué se modificó;
* cuándo;
* por quién;
* y qué se realizó finalmente.

La profundidad del histórico dependerá de las reglas de auditoría y del tipo de evento.

El histórico de EventoCalendario deberá complementarse con las Fechas funcionales y con la información propia del concepto que origine la actividad.

Auditoria podrá conservar quién o qué realizó modificaciones relevantes, pero no deberá sustituir el histórico funcional necesario para interpretar la planificación.

Una Fecha histórica no deberá eliminarse únicamente porque un EventoCalendario haya sido reprogramado.

Cuando resulte necesario conocer la secuencia temporal de una actividad deberá poder distinguirse entre planificación, confirmación, modificación, ejecución y cancelación.

### 15.7. Eventos, Recordatorios y Notificaciones

Un EventoCalendario podrá originar uno o varios Recordatorios y Notificaciones cuando resulte necesario comunicar o recordar una actividad planificada.

Podrán utilizarse, entre otras finalidades, para:

* confirmación;
* aviso previo;
* recordatorio;
* comunicación de cambio;
* comunicación de reprogramación;
* comunicación de cancelación;
* aviso de indisponibilidad;
* o seguimiento posterior.

Los Recordatorios podrán establecerse de forma relativa respecto de una Fecha asociada al EventoCalendario o al hecho funcional correspondiente.

Por ejemplo, podrán generarse:

* varios días antes;
* el día anterior;
* varias horas antes;
* o en otro momento configurado.

EventoCalendario no deberá constituir obligatoriamente el origen de toda Notificacion.

Una Notificacion podrá originarse directamente en otro concepto del dominio cuando no resulte necesario utilizar EventoCalendario como intermediario.

Cuando una modificación del evento afecte a Recordatorios o Notificaciones pendientes deberá revisarse si dichas comunicaciones continúan siendo válidas, necesitan modificarse o deben cancelarse.

---

### 15.8. Disponibilidad e incompatibilidad temporal

La planificación deberá permitir determinar si los participantes, lugares y recursos necesarios se encuentran disponibles durante el periodo en que deban utilizarse.

La disponibilidad deberá considerar el periodo completo durante el que un elemento se encuentre comprometido.

Podrán producir indisponibilidad o incompatibilidad, entre otros:

* ActaPractica;
* EventoCalendario;
* Desplazamiento;
* mantenimiento;
* inspección;
* avería;
* reserva;
* actividad administrativa;
* utilización por otra Acta;
* utilización por otra práctica;
* indisponibilidad declarada;
* u otra situación incompatible.

Cuando un Desplazamiento utilice Vehiculo, Remolque y Buque, dichos recursos deberán considerarse comprometidos durante los periodos correspondientes a su preparación, traslado, utilización y regreso.

Las Personas participantes, incluida la Persona conductora cuando corresponda, deberán considerarse igualmente ocupadas durante el periodo aplicable.

Las reglas concretas de compatibilidad, márgenes entre actividades, tiempos mínimos y resolución de conflictos deberán definirse mediante las reglas de negocio correspondientes.

---

## 16. Notificaciones y comunicaciones

### 16.1. Notificación

`Notificacion` representa una comunicación concreta generada, programada o registrada por el sistema.

Podrá utilizarse para informar sobre acontecimientos relacionados con:

* Actas;
* AlumnoActa;
* prácticas;
* exámenes;
* calendario;
* pagos;
* tasas;
* documentación;
* cambios de recursos;
* incidencias;
* resultados;
* vencimientos;
* y otros elementos del dominio.

La notificación constituye una entidad con ciclo de vida propio. Toda `Notificacion` deberá disponer de exactamente un `Tipo` como `tipoComunicacion`, que determine su clasificación funcional, y de exactamente un `Tipo` como `estadoNotificacion`, que determine su estado general vigente. Ambas clasificaciones son responsabilidades distintas y sus valores no constituyen clases independientes.

Notificacion deberá mantenerse diferenciada de:

* el hecho del dominio que la origina;
* EventoCalendario;
* Recordatorio;
* PlantillaNotificacion;
* PreferenciaComunicacion;
* y NotificacionDestinatario.

Notificacion representa la comunicación que debe realizarse.

El resultado concreto de comunicarla a cada destinatario deberá conservarse mediante NotificacionDestinatario.

### 16.2. Ciclo de vida de la Notificación

Toda `Notificacion` deberá disponer de un estado general vigente dentro del proceso de comunicación, clasificado mediante exactamente un `Tipo` como `estadoNotificacion`.

El estado general de Notificacion deberá mantenerse diferenciado del resultado individual obtenido para cada destinatario.

La situación general de Notificacion podrá expresar, entre otras posibilidades:

* pendiente;
* programada;
* en proceso;
* completada;
* parcialmente completada;
* cancelada;
* fallida;
* u otras necesarias.

Los resultados particulares de envío, entrega, lectura, confirmación, error o reintento deberán conservarse mediante NotificacionDestinatario cuando puedan variar entre destinatarios.

Los estados y resultados aplicables deberán clasificarse mediante Tipo cuando corresponda.

### 16.3. Origen de la Notificación

Una Notificacion podrá originarse como consecuencia de un hecho, condición, planificación o actuación del dominio.

Entre sus posibles orígenes podrán encontrarse:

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
* cambio de recurso;
* incidencia;
* acción manual;
* regla automática;
* u otro proceso funcional.

Cuando exista un concepto origen deberá poder conservarse su relación con Notificacion.

La existencia de EventoCalendario no será obligatoria para generar una Notificacion.

Una Notificacion podrá derivarse directamente de una Fecha, hecho funcional, Recordatorio u otra condición cuando resulte suficiente.

### 16.4. Conceptos notificables

Podrán originar, contextualizar o requerir Notificaciones aquellos conceptos del dominio que produzcan información relevante para uno o varios destinatarios.

Entre ellos podrán encontrarse:

* Acta;
* AlumnoActa;
* AlumnoActaTraslado;
* Fecha;
* ActaPractica;
* AlumnoActaPractica;
* ActaPracticaInstructor;
* TituloConvocatoriaExamen;
* AlumnoActaConvocatoria;
* Desplazamiento;
* Buque;
* Vehiculo;
* Remolque;
* Documento;
* ObligacionEconomica;
* Pago;
* ApunteContable;
* EventoCalendario;
* Recordatorio;
* mantenimiento;
* inspección;
* incidencias;
* y otros conceptos que lo requieran.

La asociación con conceptos de distinta naturaleza deberá mantenerse transversal conceptualmente.

La representación técnica de esta asociación transversal corresponderá al diseño de datos y persistencia.

`DOM-000` establece únicamente la necesidad conceptual de conservar el origen cuando este resulte identificable.

### 16.5. NotificacionDestinatario

Una Notificacion podrá estar dirigida a uno o varios destinatarios.

La relación entre Notificacion y cada destinatario deberá representarse mediante NotificacionDestinatario.

Conceptualmente:

Notificacion 1 — 0..* NotificacionDestinatario

Una Notificacion podrá existir antes de materializar destinatarios. Cuando haya sido materializada para comunicación efectiva deberá disponer de al menos un NotificacionDestinatario.

Cada NotificacionDestinatario deberá corresponder a:

* una única Notificacion;
* y un único destinatario.

El destinatario podrá ser, según el contexto:

* Persona;
* Usuario para comunicaciones internas;
* Empresa;
* Centro;
* u otro concepto capaz de recibir comunicaciones cuando resulte necesario.

Cuando el destinatario sea una Persona, su función como Alumno, Instructor u otra participación no deberá provocar duplicación de sus datos personales.

NotificacionDestinatario deberá conservar la información propia de la comunicación individual, entre ella:

* canal previsto, cuando resulte funcionalmente necesario conservarlo;
* canal efectivo;
* destino utilizado;
* estado de entrega;
* lectura cuando el canal permita conocerla;
* confirmación;
* errores;
* número de intentos;
* reintentos;
* observaciones;
* y demás información específica del envío.

Las fechas funcionales correspondientes al envío deberán representarse mediante Fecha y Tipo.

Entre ellas podrán encontrarse:

* envío previsto;
* envío efectivo;
* entrega;
* lectura;
* confirmación;
* error;
* reintento;
* u otros momentos relevantes.

Una misma Notificacion podrá obtener resultados diferentes para cada destinatario.

EventoCalendario y Auditoria no deberán sustituir NotificacionDestinatario.

### 16.6. Canal de comunicación

Una Notificación podrá utilizar diferentes canales.

Podrán existir, entre otros:

* correo electrónico;
* llamada telefónica;
* SMS;
* mensajería;
* comunicación interna;
* u otros canales admitidos por el dominio.

La existencia de un Email, Telefono u otro dato de contacto no implica por sí sola autorización para utilizar el canal asociado.

Los canales deberán clasificarse mediante `Tipo`.

Ejemplo:

* canal disponible
* canal permitido
* canal preferente
* canal excluido
* canal obligatorio
* canal efectivo

La existencia de una Notificación no implica necesariamente que todos los canales estén disponibles para el destinatario.

El canal técnicamente disponible no deberá confundirse con el canal permitido para un destinatario determinado.

La selección del canal efectivo deberá respetar PreferenciaComunicacion, Configuracion y las reglas funcionales aplicables.

### 16.7. Selección del canal y contacto efectivos

Antes de materializar el envío a un destinatario deberá determinarse el canal efectivo aplicable.

La selección deberá considerar, cuando corresponda:

* canales técnicamente disponibles;
* datos de contacto existentes;
* Tipo de comunicación;
* PreferenciaComunicacion;
* canal preferente;
* canales permitidos;
* canales excluidos;
* horario permitido;
* prioridad;
* obligatoriedad de la comunicación;
* Configuracion general;
* Configuracion específica;
* condiciones del destinatario;
* y demás reglas aplicables.

Cuando el canal requiera un dato de contacto deberá seleccionarse un contacto válido.

Podrán utilizarse, entre otros:

* Email;
* Telefono;
* dirección postal;
* destino de mensajería;
* cuenta de Usuario;
* u otro mecanismo admitido.

La existencia de un contacto no implicará automáticamente autorización para utilizarlo.

Un canal excluido por PreferenciaComunicacion no deberá utilizarse salvo que exista una regla superior, obligación administrativa, normativa o funcional que lo permita o exija.

La inexistencia de otro canal disponible no constituirá por sí sola autorización para utilizar un canal excluido.

Cuando no exista ningún canal permitido disponible, la situación deberá poder identificarse para su tratamiento.

### 16.8. PreferenciaComunicacion

`PreferenciaComunicacion` representa las preferencias, autorizaciones o restricciones que determinan cómo puede o prefiere una Persona recibir determinadas comunicaciones. Conceptualmente, una `Persona` podrá disponer de cero o una `PreferenciaComunicacion` materializada, que agrupa sus particularizaciones personales sin crear una instancia independiente por cada combinación de clasificación y canal.

Podrá depender, entre otros aspectos, de:

* Tipo de comunicación;
* canal permitido;
* canal preferente;
* canal excluido;
* horario permitido;
* prioridad;
* aceptación o rechazo de comunicaciones opcionales;
* condiciones;
* y observaciones.

La existencia de un dato de contacto no implicará automáticamente autorización para utilizarlo.

Cuando una Persona haya excluido un canal, este no deberá utilizarse salvo que una obligación normativa, administrativa o funcional superior permita o exija expresamente otra actuación.

La inexistencia de otro canal disponible no constituye por sí sola autorización para utilizar un canal excluido.

Los cambios en PreferenciaComunicacion afectarán a comunicaciones futuras y no reinterpretarán las comunicaciones históricas ya realizadas.

PreferenciaComunicacion deberá mantenerse diferenciada de:

* Email;
* Telefono;
* otros datos de contacto;
* Configuracion;
* PlantillaNotificacion;
* Notificacion;
* y NotificacionDestinatario.

### 16.9. Destino utilizado

NotificacionDestinatario deberá poder conservar el destino concreto utilizado en cada intento de comunicación cuando resulte necesario para su trazabilidad.

Por ejemplo:

* dirección de correo electrónico;
* número de teléfono;
* dirección postal;
* destino de mensajería;
* cuenta interna;
* u otro identificador.

Esto permitirá conocer posteriormente dónde se intentó realizar la comunicación aunque los datos de contacto del destinatario cambien.

Cuando un reintento utilice un destino o canal diferente deberá poder conservarse la información necesaria para reconstruir dicha secuencia.

### 16.10. Plantilla de Notificación

`PlantillaNotificacion` representa una configuración reutilizable para generar comunicaciones. Cada PlantillaNotificacion deberá disponer de exactamente un `Tipo` como `tipoComunicacion`; podrá disponer además de cero o un `Tipo` como `canalSugerido`.

Podrá definir:

* tipo;
* finalidad;
* asunto;
* contenido base;
* canal sugerido;
* variables;
* prioridad;
* y demás elementos reutilizables.

Una plantilla no representa una Notificación enviada.

Representa únicamente una base para generar futuras notificaciones.

### 16.11. Plantilla opcional

Una Notificación podrá generarse desde una plantilla o de forma manual cuando el caso funcional lo permita.

Cuando se utilice una plantilla deberá encontrarse activa y resultar adecuada para el tipo de comunicación.

### 16.12. Plantillas de Notificación y plantillas de Acta

`PlantillaNotificacion` y `Plantilla de Acta` representan conceptos distintos.

La primera prepara comunicaciones.

La segunda prepara la organización de Actas.

No deberán fusionarse aunque ambas utilicen el término plantilla.

### 16.13. Programación temporal de Notificacion

Una Notificacion podrá disponer de una o varias Fechas funcionales relacionadas con su programación.

Estas Fechas deberán representarse mediante Fecha y clasificarse mediante Tipo.

Podrán existir, entre otras:

* generación prevista;
* envío previsto;
* fecha límite;
* cancelación prevista;
* u otros momentos necesarios.

La programación podrá derivarse de:

* Fecha de otro concepto;
* EventoCalendario;
* Recordatorio;
* Configuracion;
* regla funcional;
* u otra condición temporal.

Una modificación del hecho origen deberá permitir revisar las Notificaciones pendientes que dependan de él.

La programación de una Notificacion no deberá confundirse con su envío efectivo.

El envío efectivo deberá conservarse en el contexto de NotificacionDestinatario cuando corresponda.

### 16.14. Notificación fallida

Cuando una comunicación no pueda completarse deberá poder conservarse dicha situación.

Podrán existir causas como:

* contacto inexistente;
* destino inválido;
* canal no disponible;
* error de envío;
* plantilla no válida;
* o cualquier otra incidencia.

El fallo no deberá eliminar la Notificación.

### 16.15. Reintentos

Cuando resulte necesario podrá permitirse un nuevo intento de comunicación.

El sistema deberá conservar suficiente trazabilidad para diferenciar:

* intento inicial;
* errores;
* reintentos;
* cambios de canal;
* y resultado final.

El detalle de los mecanismos de reintento deberá mantenerse en las reglas de negocio, procesos, casos de uso y diseño responsables.

Cuando una Notificacion tenga varios destinatarios, los reintentos deberán gestionarse individualmente mediante NotificacionDestinatario.

Un fallo respecto de un destinatario no deberá implicar automáticamente que la Notificacion haya fallado para los demás.

Las Fechas de cada intento o reintento deberán conservarse mediante Fecha cuando tengan significado funcional.

### 16.16. Notificaciones masivas

Determinadas situaciones podrán requerir notificar a múltiples destinatarios.

Por ejemplo:

* cambio general de un Acta;
* modificación de práctica;
* convocatoria;
* cambio de lugar;
* cancelación;
* o comunicación administrativa.

Cada destinatario deberá materializarse mediante su propio NotificacionDestinatario, permitiendo conservar independientemente canal, destino, estado, intentos, Fechas y resultado de la comunicación.

### 16.17. Notificaciones relacionadas con AlumnoActaTraslado

La creación, modificación, confirmación, cancelación o ejecución de un AlumnoActaTraslado podrá originar Notificaciones a las Personas, Centros, Instructores o responsables afectados.

El cambio de Acta de un alumno podrá originar notificaciones a:

* alumno;
* instructor;
* centro;
* personal de gestión;
* y otros responsables afectados.

Podrán comunicarse:

* nueva Acta;
* fechas;
* recursos;
* cancelaciones;
* prácticas;
* examen;
* pagos;
* documentación;
* y demás cambios relevantes.

### 16.18. Auditoría de Notificaciones

Las acciones relevantes relacionadas con una Notificación deberán poder auditarse.

Podrán incluir:

* generación;
* programación;
* envío;
* cancelación;
* modificación;
* fallo;
* o reintento.

### 16.19. Histórico de comunicaciones

El sistema deberá poder conservar un histórico razonable de las comunicaciones relevantes.

Deberá poder conocerse:

* qué se comunicó;
* a quién;
* por qué;
* cuándo;
* mediante qué canal;
* con qué destino;
* cuál era la entidad origen;
* qué resultado tuvo;
* y qué usuario o proceso la generó.

El histórico deberá conservar la información realmente utilizada en cada comunicación aunque posteriormente cambien:

* los datos de contacto;
* PreferenciaComunicacion;
* PlantillaNotificacion;
* Configuracion;
* los canales disponibles;
* las reglas aplicables;
* o cualquier otro elemento utilizado para determinar la comunicación.

Los cambios posteriores no deberán reinterpretar retroactivamente una comunicación ya realizada.

Cuando existan varios destinatarios, el histórico individual de cada comunicación deberá conservarse mediante NotificacionDestinatario.

Las Fechas funcionales relacionadas con programación, envío, entrega, lectura, confirmación, error o reintento deberán mantenerse mediante Fecha y su Tipo correspondiente cuando resulten necesarias para reconstruir el histórico de la comunicación.

### 16.20. Distinciones principales del modelo de comunicación

Deberán mantenerse diferenciados:

**Notificacion**  
Comunicación concreta que debe realizarse.

**NotificacionDestinatario**  
Comunicación individual dirigida a un destinatario concreto y su resultado.

**Canal de comunicación**  
Medio mediante el que puede realizarse la comunicación.

**PreferenciaComunicacion**  
Preferencias, autorizaciones o restricciones de la Persona sobre cómo recibir comunicaciones.

**Dato de contacto**  
Información concreta utilizable por determinados canales, como Email o Telefono.

Por tanto:

`Email disponible` ≠ `canal autorizado`

`canal preferente` ≠ `canal efectivo`

`Notificacion` ≠ `NotificacionDestinatario`

`PreferenciaComunicacion` ≠ `Configuracion`

---

## 17. Documentación y datos de contacto

### 17.1. Datos de contacto

Los datos de contacto representan mecanismos mediante los que puede localizarse o comunicarse con un concepto del dominio.

Los conceptos de contacto actualmente consolidados son:

* `Direccion`;
* `Email`;
* `Telefono`.

Los datos de contacto constituyen conceptos transversales.

Un mismo concepto del dominio podrá disponer de cero o múltiples Direccion, Email o Telefono cuando resulte necesario.

La existencia de un contacto no deberá implicar:

* que sea único;
* que sea principal;
* que se encuentre vigente;
* que esté autorizado para cualquier finalidad;
* ni que pueda utilizarse para cualquier Tipo de comunicación.

El significado, uso, prioridad, vigencia y demás condiciones deberán conservarse conforme a las reglas aplicables.

La decisión conceptual de mantener Direccion, Email y Telefono como conceptos transversales queda cerrada.

La utilización transversal de `Direccion`, `Email` y `Telefono` constituye una decisión conceptual cerrada.

La representación técnica de sus asociaciones con conceptos de diferente naturaleza corresponderá al diseño de datos y persistencia.

`DOM-000` establece su significado transversal, multiplicidad y responsabilidades, pero no determina por sí mismo el mecanismo físico utilizado para representarlas.

### 17.2. Direccion

`Direccion` representa una dirección postal o referencia de ubicación utilizada como dato de contacto o localización de un concepto del dominio.

Podrá asociarse, entre otros, a:

* Persona;
* Empresa;
* Centro;
* LugarExamen;
* LugarPractica;
* BuqueBase;
* Vehiculo;
* Remolque;
* instalaciones;
* y otros conceptos que necesiten una dirección o localización propia.

Un mismo concepto podrá disponer de varias Direccion.

Cada Direccion deberá disponer de una única clasificación funcional principal mediante `Tipo`. Además podrá conservar, cuando corresponda:
* finalidad;
* prioridad;
* vigencia;
* condición de principal;
* observaciones;
* y demás información necesaria.

Direccion no deberá confundirse con LugarPractica, LugarExamen o BuqueBase.

Estos conceptos expresan una función dentro del dominio y podrán utilizar Direccion como información de localización cuando corresponda.

### 17.3. Email

`Email` representa una dirección de correo electrónico asociada a una entidad.

Una entidad podrá disponer de varios correos destinados a usos diferentes.

Podrá resultar necesario distinguir:

* principal;
* administrativo;
* personal;
* facturación;
* notificaciones;
* formación;
* u otros usos.

Cada Email deberá disponer de una única clasificación funcional principal mediante `Tipo`. La clasificación concreta permanecerá abierta y extensible y no convierte sus posibles usos en clases independientes.

La existencia de un Email no implicará automáticamente que pueda utilizarse para realizar cualquier comunicación.

Su utilización deberá respetar PreferenciaComunicacion y las demás reglas aplicables.

### 17.4. Teléfono

`Telefono` representa un número de contacto telefónico que podrá utilizarse, cuando el medio lo permita, para llamadas, SMS, mensajería u otros usos asociados.

Una entidad podrá disponer de varios teléfonos.

Podrán clasificarse según:

* uso;
* clasificación mediante Tipo;
* prioridad;
* disponibilidad;
* capacidad de mensajería;
* o cualquier otra condición necesaria.

Cada Telefono deberá disponer de una única clasificación funcional principal mediante `Tipo`. La clasificación concreta permanecerá abierta y extensible y no convierte sus posibles usos en clases independientes.

La existencia de un Telefono y su capacidad técnica para llamadas, SMS o mensajería no implicarán automáticamente autorización para utilizar todos dichos canales.

Su utilización deberá respetar PreferenciaComunicacion y las demás reglas aplicables.

### 17.5. Asociación transversal de datos de contacto

Direccion, Email y Telefono deberán poder relacionarse con conceptos de diferente naturaleza sin duplicar innecesariamente su significado conceptual.

Conceptualmente:

`concepto del dominio → 0..* Direccion`

`concepto del dominio → 0..* Email`

`concepto del dominio → 0..* Telefono`

Cada dato de contacto deberá relacionarse con el concepto al que corresponda y conservar su propia identidad.

La asociación deberá permitir interpretar:

* qué concepto utiliza el contacto;
* cuál es el contacto concreto;
* qué Tipo o finalidad tiene;
* su prioridad;
* su vigencia;
* su posible condición de principal;
* y demás información necesaria.

La utilización transversal de `Direccion`, `Email` y `Telefono` constituye una decisión conceptual cerrada.

Cada `Direccion`, `Email` y `Telefono` deberá corresponder funcionalmente a un único elemento asociado y disponer de exactamente una clasificación funcional principal mediante `Tipo`. Un mismo `Tipo` podrá clasificar cero o múltiples instancias de cada mecanismo de contacto.

Como elementos asociados actualmente identificados, `Direccion` contempla `Persona`, `Empresa`, `Centro`, `LugarExamen`, `LugarPractica`, `BuqueBase`, `Vehiculo`, `Remolque`, `Desplazamiento`, instalaciones y otros conceptos que necesiten localización propia; `Email` contempla `Persona`, `Empresa`, `Centro`, `LugarExamen` y `LugarPractica`; y `Telefono` contempla esos mismos elementos asociados y además `Buque`. Esta relación constituye un inventario abierto de elementos asociados conocidos y no una enumeración estructural cerrada. La admisión de un elemento asociado para un mecanismo no implica automáticamente su admisión para los demás.

No se creará por esta transversalidad una superclase artificial `Contactable`, ni clases intermedias específicas por elemento asociado, ni una asociación UML rígida distinta hacia cada elemento asociado.

La representación técnica de estas asociaciones deberá establecerse mediante el diseño de datos y persistencia correspondiente.

La solución elegida deberá respetar, como mínimo:

* la identidad propia de cada dato de contacto;
* la posibilidad de múltiples contactos por concepto;
* la clasificación mediante `Tipo`;
* la finalidad;
* la prioridad;
* la vigencia;
* la condición de principal cuando corresponda;
* y el histórico necesario.

La elección de la representación técnica no deberá modificar estas responsabilidades conceptuales.

### 17.6. Contacto principal

Cuando un concepto disponga de varios datos de contacto podrá ser necesario identificar uno como principal para una finalidad determinada.

La condición de principal no deberá interpretarse como una propiedad universal del contacto.

Un mismo Email, Telefono o Direccion podrá ser principal para un determinado uso y no serlo para otro.

Por ejemplo, una Persona podrá disponer de:

* un Email principal para comunicaciones académicas;
* otro Email para facturación;
* un Telefono preferente para llamadas;
* y otro contacto para determinadas notificaciones.

La condición de contacto principal deberá mantenerse diferenciada de PreferenciaComunicacion.

Que un contacto sea principal no implicará automáticamente que su canal esté permitido para una determinada comunicación.

### 17.7. Vigencia e histórico del contacto

Los datos de contacto podrán cambiar a lo largo del tiempo.

Cuando resulte necesario deberá poder conocerse si un contacto se encuentra:

* vigente;
* sustituido;
* desactivado;
* invalidado;
* o no disponible para determinados usos.

También podrá ser necesario conocer si ha sido validado o presenta alguna incidencia.

Las Fechas funcionales relacionadas con un dato de contacto deberán representarse mediante Fecha y Tipo.

Podrán existir, entre otras:

* Fecha de alta;
* Fecha de validación;
* Fecha de inicio de vigencia;
* Fecha de fin de vigencia;
* Fecha de sustitución;
* Fecha de desactivación;
* u otras necesarias.

La incorporación de un nuevo contacto no deberá provocar automáticamente la eliminación del anterior cuando este resulte necesario para interpretar comunicaciones o hechos históricos.

Las comunicaciones ya realizadas deberán conservar el destino efectivamente utilizado mediante NotificacionDestinatario aunque posteriormente cambie o deje de estar vigente el dato de contacto.

### 17.8. Documento y documentación funcional

`Documento` representa una evidencia documental concreta generada, recibida, aportada, conservada o referenciada dentro del dominio.

La documentación funcional podrá incluir, entre otros:

* documentos identificativos;
* formularios;
* certificados;
* justificantes;
* títulos;
* documentos médicos;
* justificantes de pago;
* documentación de prácticas;
* documentación de examen;
* documentación oficial;
* autorizaciones;
* documentación técnica de recursos;
* seguros;
* inspecciones;
* documentación de Vehiculo;
* documentación de Remolque;
* documentación de Buque;
* y otros documentos necesarios.

Documento deberá mantenerse diferenciado del requisito que exige su existencia.

La existencia de un requisito documental no implicará que el Documento haya sido aportado.

`Documento` constituye el concepto individual utilizado para representar cada evidencia o elemento documental.

La expresión «documentación» podrá utilizarse como denominación colectiva y no implica necesariamente un concepto persistente independiente adicional.

La existencia previa de un Documento tampoco implicará automáticamente que sea válido para cualquier requisito futuro.

### 17.9. Requisito documental y evidencia

Deberán mantenerse conceptualmente diferenciados:

* el requisito documental;
* el Documento aportado;
* la evidencia interna existente en el Sistema;
* la revisión;
* la aceptación o rechazo;
* y el contexto en el que dicha evidencia fue utilizada.

Un requisito documental expresa qué debe acreditarse.

Documento representa una evidencia concreta que podrá utilizarse para satisfacer dicho requisito.

Cuando un hecho ya conste válidamente en el histórico funcional del Sistema no deberá exigirse necesariamente la creación o duplicación de un Documento externo para acreditar el mismo hecho.

Por ejemplo, una práctica, titulación, materia, módulo u otro antecedente obtenido dentro del sistema podrá actuar como evidencia interna cuando las reglas aplicables lo permitan.

Cuando un Documento previamente existente pueda reutilizarse para un nuevo requisito, no deberá ser necesario duplicar físicamente el documento.

Deberá conservarse el contexto en el que fue utilizado, revisado y aceptado.

### 17.10. Documentación de Alumno y AlumnoActa

La trayectoria académica de un Alumno y su participación concreta mediante AlumnoActa podrán requerir documentación específica.

Podrán existir Documentos relacionados, entre otros, con:

* identidad;
* titulaciones previas;
* requisito médico;
* incorporación o participación mediante AlumnoActa;
* tasas;
* ObligacionEconomica y Pago;
* prácticas;
* Examen;
* Resultados;
* certificaciones;
* expedición;
* y demás necesidades documentales.

Deberá distinguirse entre:

* documentación perteneciente a la trayectoria general del Alumno;
* y documentación correspondiente específicamente a un AlumnoActa.

La documentación requerida dependerá del Título, la Normativa, los Requisitos y el contexto aplicable.

### 17.11. Documentación del Acta

Un Acta podrá generar o necesitar documentación propia.

Podrá estar relacionada con:

* apertura;
* alumnos;
* prácticas;
* instructores;
* recursos;
* desarrollo;
* evaluación;
* cierre;
* certificación;
* o comunicaciones oficiales.

### 17.12. Documentación oficial

Cuando un Documento proceda de una administración u organismo competente deberá poder conservarse, cuando resulte necesario:

* origen;
* referencia oficial;
* organismo emisor;
* Fechas funcionales mediante Fecha y Tipo;
* ámbito;
* relación con normativa;
* conceptos del dominio afectados;
* estado;
* y demás información necesaria.

### 17.13. Documentación histórica

La sustitución, actualización o nueva versión de un Documento no deberá destruir automáticamente las versiones o evidencias anteriores cuando sean necesarias para interpretar una situación histórica.

Deberá poder distinguirse, cuando corresponda:

* Documento original;
* Documento sustituido;
* nueva versión;
* Documento anulado;
* Documento invalidado;
* Documento vigente;
* y demás situaciones aplicables.

Las Fechas relevantes deberán conservarse mediante Fecha y Tipo.

La información histórica deberá permitir conocer qué Documento se encontraba disponible, fue presentado o fue aceptado en un determinado contexto.

Una modificación posterior del documento o de su estado no deberá reinterpretar automáticamente actuaciones históricas ya realizadas.

### 17.14. Documentación y trazabilidad

Cuando un Documento sea utilizado como evidencia deberá poder conocerse, según corresponda:

* qué requisito o hecho acredita;
* a qué Persona, entidad o recurso corresponde;
* a qué Acta, AlumnoActa u otro contexto afecta;
* qué Documento concreto se utilizó;
* mediante qué Tipo se clasifica;
* qué Fechas funcionales resultan relevantes;
* cuál fue su estado de revisión;
* si fue aceptado o rechazado;
* quién o qué realizó la validación cuando proceda;
* y demás información necesaria para reconstruir su utilización.

Documento deberá poder relacionarse transversalmente con distintos conceptos del dominio.

La representación técnica de esta relación transversal corresponderá al diseño de datos y persistencia.

`DOM-000` establece la necesidad de conservar la relación funcional entre Documento y el contexto en el que se utiliza.

Auditoria podrá complementar la trazabilidad de las actuaciones realizadas sobre Documento, pero no deberá sustituir la información funcional necesaria para conocer qué evidencia fue utilizada y en qué contexto.

---

### 17.9. Gestión documental y acreditación mediante evidencia

El ámbito transversal de gestión documental queda estructurado conceptualmente mediante `Documento`, `Enlace`, `Acreditacion` y `AcreditacionEvidencia`.

`Documento` representa una unidad documental con identidad funcional propia. Su existencia no implica por sí sola validez, vigencia, aceptación, reconocimiento ni cumplimiento. Podrá relacionarse con elementos asociados o contextos heterogéneos del dominio sin introducir una superclase artificial `Documentable`.

`Enlace` representa una referencia localizable hacia un recurso accesible o identificable desde el Sistema. Podrá utilizarse para localizar ficheros, carpetas, recursos externos o recursos web y no sustituirá la identidad funcional de `Documento`.

`Acreditacion` representa el resultado contextual e histórico de comprobar si cero o varias evidencias disponibles resultan válidas, aplicables, vigentes cuando corresponda y suficientes para justificar una condición o hecho en un contexto funcional determinado. La acreditación permanece diferenciada de `CumplimientoRequisito` y de `Reconocimiento`.

`AcreditacionEvidencia` representa la participación de una evidencia concreta en una `Acreditacion` y conserva la función desempeñada por esa evidencia dentro de la comprobación. La evidencia referenciada podrá proceder de conceptos heterogéneos; no se crea una superclase genérica `Evidencia`.

Las clasificaciones `tipoDocumento`, `tipoEnlace`, `resultadoAcreditacion` y `funcionEvidencia` se resolverán mediante la clase transversal `Tipo`. `Documento` y `Acreditacion` utilizarán el mecanismo transversal `Fecha` para sus momentos funcionales cuando corresponda.

La representación física de referencias heterogéneas, rutas, URLs, almacenamiento, claves y persistencia polimórfica continúa fuera de la responsabilidad de este mapa de dominio.

---

## 18. Economía, tasas, cobros y pagos

### 18.1. Modelo económico general

El modelo económico deberá mantener diferenciados los principales hechos y registros que intervienen en una operación económica.

Los conceptos principales son:

**ObligacionEconomica**

Representa qué importe o compromiso económico debe satisfacerse.

**Pago**

Representa la satisfacción total o parcial de una o varias ObligacionEconomica.

**ApunteContable**

Representa el registro económico interno realizado por el Sistema cuando dicho registro resulte necesario.

**ApunteCausante**

Representa la relación entre un ApunteContable y el concepto o conceptos del dominio que explican su origen, finalidad o contexto.

Por tanto:

`ObligacionEconomica` ≠ `Pago`

`Pago` ≠ `ApunteContable`

`ApunteContable` ≠ `ApunteCausante`

Un mismo hecho funcional podrá producir únicamente algunos de estos conceptos dependiendo de su naturaleza.

Por ejemplo, un Pago realizado directamente ante una administración podrá satisfacer una ObligacionEconomica sin generar necesariamente un ApunteContable interno del Sistema.

La situación académica de un AlumnoActa deberá mantenerse diferenciada de su situación económica.

### 18.2. ObligacionEconomica

`ObligacionEconomica` representa un importe o compromiso económico que debe ser satisfecho total o parcialmente por una Persona, AlumnoActa, Empresa u otro obligado cuando corresponda.

Podrá originarse, entre otros motivos, por:

* precio del curso;
* Practica o actividad adicional;
* servicio;
* Examen;
* TituloConvocatoriaExamen;
* tasa oficial;
* expedición;
* material;
* documentación;
* alquiler;
* Desplazamiento;
* penalización o ajuste cuando resulte aplicable;
* y otros conceptos económicos permitidos.

Una misma AlumnoActa podrá disponer de cero o múltiples ObligacionEconomica.

Conceptualmente:

`AlumnoActa 0..1 — 0..* ObligacionEconomica`

La obligación deberá permitir conocer, cuando corresponda:

* concepto;
* importe;
* obligado;
* beneficiario o destinatario económico;
* estado;
* condiciones;
* Fechas funcionales;
* observaciones;
* y demás información necesaria.

Las Fechas relativas a creación, vencimiento, cancelación, satisfacción u otros hitos funcionales deberán representarse mediante Fecha y Tipo.

ObligacionEconomica deberá mantenerse diferenciada de Pago.

La obligación expresa qué debe satisfacerse.

Pago representa una entrega o satisfacción económica concreta.

### 18.3. Pago

`Pago` representa un hecho funcional económico mediante el que se entrega, recibe o acredita un importe en un contexto económico determinado. Podrá satisfacer total o parcialmente una o varias ObligacionEconomica cuando exista dicha aplicación, pero podrá conservarse independientemente cuando no exista una obligación previa aplicable o el recorrido económico real admitido así lo permita.

Un Pago podrá aplicarse:

* íntegramente a una obligación;
* parcialmente a una obligación;
* o, cuando las reglas lo permitan, a varias obligaciones.

Una ObligacionEconomica podrá ser satisfecha mediante:

* ningún Pago todavía;
* un único Pago;
* o múltiples Pagos parciales.

Conceptualmente deberá admitirse una relación N:M entre ObligacionEconomica y Pago cuando resulte necesario distribuir pagos entre diferentes conceptos.

Conceptualmente, la aplicación de los Pagos a las ObligacionEconomica deberá representarse mediante PagoObligacion.

`Pago 1 — 0..* PagoObligacion`

`ObligacionEconomica 1 — 0..* PagoObligacion`

Cada PagoObligacion representa qué parte de un Pago se aplica a una ObligacionEconomica determinada.

De este modo, un Pago podrá existir sin aplicación a una obligación o satisfacer una o varias obligaciones cuando corresponda, y una ObligacionEconomica podrá satisfacerse mediante uno o varios Pagos.

La existencia de un Pago no implicará automáticamente que una obligación se encuentre totalmente satisfecha.

Pago podrá conservar, según corresponda:

* importe;
* forma de pago;
* referencia;
* estado;
* Fechas funcionales;
* observaciones;
* Documento o justificante;
* y demás información necesaria.

La forma de pago y los estados aplicables deberán clasificarse mediante Tipo.

Las Fechas funcionales relacionadas con Pago deberán representarse mediante Fecha y Tipo.

Pago deberá mantenerse diferenciado de ApunteContable.

Un Pago constituye un hecho funcional económico.

ApunteContable representa el registro económico interno que podrá generarse como consecuencia de dicho hecho cuando corresponda.

### 18.4. ApunteContable

`ApunteContable` representa un movimiento económico interno registrado por el Sistema para conservar la trazabilidad económica de un hecho.

Podrá corresponder, entre otros, a:

* ingreso;
* gasto;
* cobro;
* devolución;
* ajuste;
* traspaso;
* reparto;
* retribución;
* coste;
* o cualquier otro concepto económico permitido.

ApunteContable no deberá confundirse con ObligacionEconomica ni con Pago.

Un mismo hecho funcional podrá producir:

* una ObligacionEconomica;
* uno o varios Pagos;
* uno o varios ApunteContable;
* o únicamente alguno de estos conceptos según el caso.

Por ejemplo, el pago directo por un Alumno de una tasa oficial a un organismo externo podrá quedar documentado como cumplimiento de una obligación sin generar necesariamente un ApunteContable interno para el Sistema.

Todo ApunteContable deberá mantener trazabilidad con al menos un causante mediante ApunteCausante.

### 18.5. ApunteCausante

`ApunteCausante` representa la relación entre un ApunteContable y el concepto o conceptos del dominio que explican su origen, finalidad o contexto.

Conceptualmente:

`ApunteContable 1 — 1..* ApunteCausante`

Todo ApunteContable deberá disponer de al menos un ApunteCausante.

Cada ApunteCausante deberá identificar un único causante del dominio.

Podrán actuar como causantes, entre otros:

* Empresa;
* Centro;
* Persona;
* Alumno;
* AlumnoActa;
* AlumnoActaTraslado;
* Instructor;
* Acta;
* ActaPractica;
* AlumnoActaPractica;
* ActaPracticaInstructor;
* Buque;
* Vehiculo;
* Remolque;
* Desplazamiento;
* LugarPractica;
* LugarExamen;
* Documento;
* ObligacionEconomica;
* Pago;
* mantenimiento;
* reparación;
* alquiler;
* y otros conceptos que produzcan consecuencias económicas.

Un mismo ApunteContable podrá disponer de varios ApunteCausante.

Cuando existan varios causantes:

* exactamente uno deberá identificarse como causante principal;
* los demás podrán actuar como causantes secundarios o relacionados.

La existencia de varios causantes no deberá provocar la duplicación artificial de ApunteContable.

ApunteCausante podrá conservar información propia de la relación, como:

* Tipo de relación;
* motivo;
* condición de principal;
* reparto o proporción cuando corresponda;
* observaciones;
* y demás información necesaria.

La asociación con causantes de distinta naturaleza queda cerrada conceptualmente.

La representación técnica de la referencia transversal al concepto causante corresponderá al diseño de datos y persistencia.

`DOM-000` establece como decisión conceptual que cada ApunteCausante identifica un único causante y que un ApunteContable puede disponer de varios causantes.

### 18.5.1. Clasificación y trazabilidad económica transversal

`Tipo` deberá participar activamente en la clasificación de las dimensiones económicas variables sin crear clases específicas para sus valores. Entre dichas dimensiones se encuentran la naturaleza y el concepto económico de `ApunteContable`, la función y el motivo de `ApunteCausante`, la forma de pago y el estado de validación de `Pago`, y los Estados aplicables a `ObligacionEconomica` y `PagoObligacion` cuando correspondan.

La referencia funcional al causante deberá mantenerse diferenciada de su clasificación: identificar un Acta, ActaPractica, Vehiculo, Desplazamiento u otro concepto como causante no deberá duplicarse mediante un Tipo que reproduzca su clase.

Los `ApunteCausante` podrán conservar directamente las dimensiones funcionales necesarias para consulta, imputación, agregación y análisis económico aunque exista navegación indirecta hacia el mismo elemento por otras relaciones del dominio. Esto no deberá producir varios ApunteContable para un único hecho económico.

Los ApuntesContables podrán incorporarse como consecuencia de hechos funcionales conocidos por el Sistema o mediante registro manual autorizado. Ambos recorridos utilizarán la misma clase `ApunteContable`; la forma de creación no deberá confundirse con su naturaleza económica.

La situación de cobro de un Acta y su rentabilidad representan análisis diferentes. La primera deberá poder determinar importes previstos, satisfechos y desfases a partir del detalle aplicable; la segunda deberá considerar ingresos, costes, gastos, ajustes y demás hechos directamente imputables mediante ApunteCausante. Ninguna de las dos exige una clase conceptual independiente de histórico o rentabilidad mientras los hechos económicos conservados permitan reconstruir su evolución.

### 18.6. AlumnoActa y economía

AlumnoActa constituye uno de los principales contextos económicos del dominio.

La incorporación de un Alumno a un Acta podrá originar una o varias ObligacionEconomica.

Entre ellas podrán encontrarse:

* precio o derecho económico asociado a la participación en el Acta;
* precio del curso;
* prácticas adicionales;
* servicios;
* examen;
* expedición;
* tasas;
* material;
* u otros conceptos aplicables.

La creación de AlumnoActa podrá producir una obligación económica inmediata total o parcial conforme a las condiciones aplicables.

Los Pagos que se apliquen a una ObligacionEconomica deberán relacionarse con ella mediante PagoObligacion. Un Pago podrá existir sin obligación previa cuando el recorrido económico real admitido lo permita.

Los hechos económicos que requieran registro interno podrán generar ApunteContable con AlumnoActa u otros conceptos relacionados como ApunteCausante.

La situación económica de AlumnoActa deberá mantenerse separada de su situación académica.

### 18.7. Precio del curso

El precio del curso podrá definirse o aplicarse en el contexto del Acta y del AlumnoActa correspondiente, conforme a las reglas económicas de la organización.

El precio deberá distinguirse de las tasas oficiales.

Podrán existir:

* precio general;
* descuentos;
* bonificaciones;
* pagos parciales;
* financiación;
* cambios;
* devoluciones;
* u otras condiciones.

El precio aplicable deberá materializarse mediante las ObligacionEconomica correspondientes cuando exista una deuda concreta del AlumnoActa.

La existencia de un precio configurado no deberá interpretarse por sí sola como Pago realizado.

### 18.8. Tasas oficiales

Las tasas oficiales son importes exigidos por administraciones u organismos competentes.

Podrán corresponder a:

* examen;
* expedición;
* tramitación;
* certificación;
* u otros conceptos.

No deberán confundirse con ingresos propios de la Empresa o Centro.

Una tasa oficial podrá constituir una ObligacionEconomica cuyo beneficiario sea una administración u organismo externo.

El Alumno podrá satisfacerla:

* directamente ante el organismo competente;
* mediante Centro o Instructor cuando el procedimiento lo permita;
* o mediante otro mecanismo autorizado.

El pago directo fuera del Sistema no deberá generar obligatoriamente un ApunteContable interno.

Cuando resulte necesario acreditar su cumplimiento, podrá conservarse un Pago y/o Documento justificativo relacionado con la ObligacionEconomica correspondiente.

Cuando un AlumnoActa deba satisfacer una tasa oficial deberá poder controlarse, cuando proceda:

* concepto;
* importe;
* organismo;
* fecha;
* situación;
* justificante;
* referencia;
* y relación con el AlumnoActa o contexto funcional correspondiente.

### 18.9. Consecuencias económicas de la participación del Instructor

La participación de un Instructor podrá producir una consecuencia económica cuando corresponda.

Entre sus posibles causas podrán encontrarse:

* participación general en Acta;
* realización de ActaPractica;
* asistencia individual a AlumnoActa;
* evaluación;
* certificación;
* desplazamiento;
* preparación;
* colaboración;
* u otra actividad retribuible.

La existencia de la participación funcional y su consecuencia económica deberán mantenerse diferenciadas.

La relación funcional correspondiente podrá actuar como ApunteCausante del ApunteContable generado.

Esto permitirá conocer exactamente qué actividad produjo una determinada retribución o gasto.

La forma de cálculo, importe y condiciones deberán establecerse mediante las reglas de negocio y, cuando corresponda realmente a un valor configurable, mediante `Configuracion`.

### 18.10. Consecuencias económicas de recursos y logística

Los recursos podrán originar gastos, ingresos u otras consecuencias económicas.

Entre ellos podrán encontrarse:

* Buque;
* Vehiculo;
* Remolque;
* Centro;
* LugarPractica;
* LugarExamen;
* instalaciones;
* equipamiento;
* y otros recursos.

Podrán producirse, entre otros conceptos:

* combustible;
* mantenimiento;
* inspecciones;
* seguro;
* reparaciones;
* alquiler;
* preparación;
* transporte;
* aparcamiento;
* peajes;
* material;
* almacenamiento;
* u otros gastos.

Desplazamiento podrá actuar como causante principal cuando el gasto se origine por un traslado concreto.

Por ejemplo, un gasto de combustible de un Vehiculo utilizado para trasladar un Buque podrá conservar:

* Desplazamiento como causante principal;
* Vehiculo como causante relacionado;
* Remolque como causante relacionado;
* Buque como causante relacionado;
* ActaPractica como contexto relacionado cuando corresponda.

El mismo gasto deberá registrarse mediante un único ApunteContable y múltiples ApunteCausante cuando resulte necesario, evitando duplicaciones.

### 18.11. AlumnoActaTraslado y economía

Cuando un AlumnoActaTraslado produzca consecuencias económicas deberán determinarse y registrarse sin modificar retroactivamente la información económica del AlumnoActa de origen.

Podrá ser necesario determinar:

* ObligacionEconomica satisfechas;
* importes pendientes;
* importes trasladables;
* nuevas ObligacionEconomica;
* devoluciones;
* diferencias;
* nuevas tasas;
* compensaciones;
* y ajustes.

El AlumnoActa de origen deberá conservar su histórico económico.

El AlumnoActa de destino deberá disponer de sus propias ObligacionEconomica y Pagos cuando corresponda.

AlumnoActaTraslado podrá actuar como ApunteCausante de los ajustes o movimientos generados por el traslado.

### 18.12. Cambio de titulación y economía

Un cambio de Título podrá modificar:

* precio;
* tasas;
* prácticas adicionales;
* examen;
* expedición;
* o cualquier otro coste.

Los cambios económicos deberán materializarse mediante nuevas ObligacionEconomica, Pagos o ApunteContable según corresponda.

No deberán modificarse retroactivamente los hechos económicos ya consolidados.

Cuando sea necesario explicar la corrección o diferencia económica, el concepto causante correspondiente deberá relacionarse mediante ApunteCausante.

### 18.13. Estados económicos

Los diferentes conceptos económicos podrán disponer de estados acordes con su significado.

El Estado de una ObligacionEconomica, de un Pago o de un ApunteContable no deberá confundirse con la situación económica global de un AlumnoActa.

Podrán existir conceptos como:

* pendiente;
* parcialmente satisfecho;
* pagado;
* devuelto;
* anulado;
* vencido;
* u otros equivalentes.

Los valores concretos deberán clasificarse mediante el mecanismo común de `Tipo`.

Los estados de ObligacionEconomica, Pago y ApunteContable podrán ser diferentes entre sí y deberán interpretarse dentro de su propio ciclo de vida.

Por ejemplo, una ObligacionEconomica podrá encontrarse parcialmente satisfecha aunque existan varios Pagos correctamente realizados.

### 18.14. Formas de pago

Las formas de pago deberán poder clasificarse.

Podrán existir, entre otras:

* efectivo;
* transferencia;
* tarjeta;
* domiciliación;
* pago externo;
* u otras modalidades admitidas por el dominio.

La forma concreta se gestionará mediante `Tipo`.

La forma de pago deberá corresponder principalmente al Pago y clasificarse mediante Tipo.

No deberá confundirse con el Tipo o concepto del ApunteContable que pueda generarse como consecuencia.

### 18.15. Fechas y calendario económico

Los conceptos económicos podrán disponer de Fechas funcionales mediante Fecha y Tipo.

Podrán existir, entre otras:

* creación de obligación;
* vencimiento;
* pago previsto;
* pago efectivo;
* devolución prevista;
* devolución efectiva;
* cancelación;
* cierre;
* u otros hitos económicos.

Cuando un hecho económico requiera planificación, aviso o coordinación podrá relacionarse con EventoCalendario.

La existencia de una Fecha económica no obligará automáticamente a crear EventoCalendario.

### 18.16. Notificaciones económicas

El sistema podrá generar avisos relativos a:

* pago pendiente;
* vencimiento;
* tasa;
* devolución;
* error;
* confirmación de pago;
* o cualquier otra situación relevante.

Las Notificaciones económicas podrán originarse en ObligacionEconomica, Pago, Fecha, EventoCalendario u otro hecho económico relevante.

Las preferencias y restricciones de comunicación del destinatario deberán respetarse conforme al modelo general de Notificacion.

### 18.17. Auditoría económica

Las actuaciones relevantes sobre ObligacionEconomica, Pago, ApunteContable y ApunteCausante deberán disponer de un nivel de trazabilidad adecuado a su importancia funcional y económica.

Deberá poder conocerse:

* qué se registró;
* cuándo;
* quién lo registró;
* qué conceptos actuaron como causantes cuando corresponda;
* qué modificación se realizó;
* y cuál era el estado del concepto económico afectado.

Auditoria deberá conservar las actuaciones relevantes realizadas sobre los conceptos económicos, pero no sustituirá el histórico funcional de ObligacionEconomica, Pago, ApunteContable ni ApunteCausante.

Los ajustes económicos deberán realizarse mediante nuevos hechos cuando resulte necesario conservar el histórico, evitando reescribir movimientos consolidados.

---

## 19. Tipo, Configuracion y extensibilidad

### 19.1. Tipo

`Tipo` representa el mecanismo común y jerárquico utilizado para clasificar conceptos, relaciones o valores del dominio cuando:

* la diferencia entre valores corresponde realmente a una clasificación;
* dicha clasificación necesita ser extensible;
* y los valores no requieren identidad funcional, comportamiento, histórico o relaciones propias como concepto independiente.

`Tipo` constituye el único concepto general activo para este mecanismo de clasificación.

No deberán reintroducirse como mecanismos generales:

* `Grupo`;
* `Subgrupo`.

Las necesidades de agrupación deberán resolverse mediante la propia jerarquía autorreferenciada de Tipo.

La existencia de Tipo no deberá sustituir conceptos del dominio que necesiten identidad y responsabilidades propias.

### 19.2. Jerarquía de Tipo

Tipo deberá organizarse mediante una jerarquía autorreferenciada.

Conceptualmente:

`Tipo hijo → 0..1 Tipo padre`

`Tipo padre → 0..* Tipos hijo`

La jerarquía podrá representar:

* ramas generales;
* categorías;
* niveles intermedios;
* clasificaciones;
* y valores finales utilizables.

Un Tipo podrá no disponer de padre cuando constituya la raíz de una rama.

La profundidad de la jerarquía no deberá quedar fijada conceptualmente a un número determinado de niveles.

La interpretación de cada nivel dependerá de la rama correspondiente y de las reglas de uso de Tipo.

La jerarquía deberá respetar las reglas de nomenclatura, identificación y clasificación establecidas para Tipo.

### 19.3. Uso transversal de Tipo

Tipo podrá utilizarse para clasificar conceptos y relaciones cuando el significado de dicha clasificación sea configurable.

Entre otros usos podrán encontrarse:

* estados;
* resultados;
* funciones desempeñadas dentro de relaciones;
* tipos de práctica;
* tipos de Fecha;
* tipos de Documento;
* tipos y usos de Direccion;
* tipos y usos de Email;
* tipos y usos de Telefono;
* canales de comunicación;
* prioridades;
* preferencias de comunicación;
* tipos de recurso;
* características o clasificaciones de Buque;
* clasificaciones de Vehiculo;
* clasificaciones de Remolque;
* motivos o clases de Desplazamiento;
* estados económicos;
* formas de Pago;
* tipos y conceptos de ApunteContable;
* tipos de ApunteCausante;
* motivos de relación;
* convocatorias cuando resulte necesario clasificarlas;
* referencias normativas;
* funciones de Instructor;
* funciones de Centro;
* y otros elementos configurables.

La utilización de Tipo deberá expresar siempre qué significado tiene la clasificación respecto del concepto o relación correspondiente.

La existencia de varios usos de Tipo sobre un mismo concepto no implicará que todos ellos pertenezcan a la misma rama de clasificación.

### 19.3.1. Familias vigentes de consumo de Tipo

El inventario activo de elementos asociados permite identificar las siguientes **familias funcionales de clasificación**. Estas familias orientan las ramas del catálogo, pero no obligan todavía a que cada fila de la tabla siguiente constituya una raíz física independiente:

| Familia funcional | Elementos asociados principales actuales | Ejemplos de clasificación |
|---|---|---|
| Estado y Resultado | Acta, AlumnoActa, actividades, comunicaciones, economía y evaluación | estados funcionales, resultados académicos, resultados de comunicación |
| Tiempo y calendario | Fecha y conceptos fechables | significado funcional de cada Fecha |
| Formación y práctica | Practica, TituloPractica y contextos formativos | naturaleza o modalidad clasificable de una Practica |
| Documentación y contacto | Documento, Direccion, Email, Telefono | tipo, finalidad o uso del dato/documento |
| Funciones contextuales | ActaInstructor, AlumnoActaInstructor, ActaPracticaInstructor, ActaCentro, Desplazamiento, ApunteCausante y relaciones análogas | función desempeñada dentro de una relación |
| Comunicación | Notificacion, PreferenciaComunicacion y selección de canal | canal, prioridad, clase o finalidad de comunicación |
| Recursos y logística | Buque, Vehiculo, Remolque, PlantillaRecurso, asignaciones y Desplazamiento | naturaleza, uso, finalidad o clasificación técnica cuando corresponda |
| Economía | ObligacionEconomica, Pago, ApunteContable, ApunteCausante | forma de pago, estado económico, concepto o función económica clasificable |
| Organización y referencias administrativas | Empresa, Centro, Normativa, convocatoria u otros contextos cuando la diferencia sea realmente clasificable | función organizativa, ámbito o referencia clasificable |

La lista anterior es un **inventario vigente de consumo**, no una reproducción del catálogo histórico. Las ramas y nodos concretos deberán construirse únicamente a partir de elementos asociados activos y podrán evolucionar cuando aparezcan nuevas necesidades legítimas.

Rol y Permiso pertenecen al subsistema de seguridad y no deberán incorporarse a Tipo por el mero hecho de que también expresen categorías funcionales.

### 19.3.2. Rama y nodo de anclaje

Una **rama de Tipo** es un subárbol con una responsabilidad clasificatoria suficientemente homogénea. La rama no constituye por sí misma una nueva clase del dominio.

Cada rama que necesite ser referenciada de forma estable deberá disponer de un **nodo de anclaje** reconocible independientemente de la profundidad concreta de sus descendientes.

El nodo de anclaje permitirá:

* identificar el subárbol admitido por un elemento asociado;
* aplicar una política de extensión;
* determinar reglas de administración y protección;
* resolver actualizaciones del catálogo base;
* y evitar depender de una profundidad universal.

Un elemento asociado podrá admitir:

* el propio nodo de anclaje;
* determinados descendientes directos;
* descendientes de varias profundidades;
* o un subconjunto concreto del subárbol.

Por tanto, la profundidad no determinará universalmente la seleccionabilidad.

### 19.3.3. Identidad funcional y codigo de Tipo

Todo nodo de Tipo que pueda ser referenciado de forma estable por reglas, configuración, documentación, actualización del catálogo o integraciones deberá disponer de una **identidad funcional estable** además de su identidad técnica de persistencia.

`codigo` será la representación funcional prevista para dicha identidad estable.

El codigo:

* deberá ser único dentro del ámbito que se defina para el catálogo activo;
* deberá permanecer estable mientras continúe representando el mismo significado funcional;
* no deberá depender de la longitud del código para expresar la profundidad;
* no deberá necesitar contener físicamente el código del padre;
* y no deberá cambiar automáticamente cuando un nodo se reordene o, cuando resulte legítimo, cambie de posición jerárquica.

La estructura jerárquica deberá derivarse de la relación padre-hijo, no de interpretar el formato del codigo.

El formato léxico definitivo del codigo se establecerá al preparar el catálogo base y las convenciones de diseño correspondientes. No se recuperan los códigos numéricos históricos como obligación del modelo activo.

### 19.3.4. Metadatos conceptuales de Tipo

A nivel conceptual, un nodo Tipo deberá poder expresar suficientemente:

* identidad funcional estable mediante `codigo`;
* `nombre` visible;
* `descripcion` cuando resulte necesaria para interpretar su significado;
* relación con cero o un Tipo padre;
* `orden` relativo entre hermanos cuando la presentación o navegación lo requiera;
* disponibilidad operativa para nuevas selecciones;
* origen del nodo;
* política o grado de protección frente a modificaciones;
* y política de extensión de la rama cuando el nodo actúe como anclaje o dicha política deba particularizarse.

Estas responsabilidades conceptuales **no fijan todavía su representación física**.

En particular:

* `nivel` se considera información derivable de la jerarquía y no se adopta como atributo conceptual obligatorio;
* `seleccionable` no se adopta como propiedad global del nodo, porque la selección depende del elemento asociado;
* `valor` no se incorpora mientras no aparezca una semántica funcional distinta de codigo, Configuracion u otros datos del dominio;
* `es_sistema` no se recupera; origen, protección y editabilidad se mantienen como responsabilidades diferenciadas;
* `deleted_at` pertenece a una futura estrategia de persistencia y no al concepto funcional;
* y la disponibilidad no implica eliminación: un nodo histórico puede dejar de ofrecerse para nuevas selecciones y continuar siendo interpretable en hechos anteriores.

### 19.4. Extensibilidad de Tipo

El sistema deberá permitir incorporar nuevos valores dentro de ramas de Tipo existentes sin modificar innecesariamente el modelo estructural.

Por ejemplo, podrá incorporarse:

* un nuevo tipo de Documento;
* una nueva clasificación de Practica;
* un nuevo canal de comunicación;
* un nuevo Estado;
* una nueva forma de Pago;
* una nueva función contextual;
* una nueva clasificación económica;
* u otro valor perteneciente legítimamente a una rama existente.

La incorporación de un nuevo valor de Tipo no deberá requerir una modificación estructural cuando dicho valor represente únicamente una nueva clasificación.

Sin embargo, la aparición de un nuevo concepto con:

* identidad propia;
* relaciones;
* comportamiento;
* histórico;
* Fechas;
* documentación;
* reglas;
* o responsabilidades funcionales propias

no deberá resolverse artificialmente añadiendo un nuevo Tipo.

La creación de una nueva rama de Tipo deberá responder a una necesidad real de clasificación.

### 19.5. Límites de Tipo

Tipo representa clasificación y no deberá utilizarse como sustituto genérico de los conceptos del dominio.

Un elemento no deberá representarse únicamente mediante Tipo cuando necesite:

* identidad propia;
* relaciones propias;
* comportamiento;
* Fechas;
* documentación;
* histórico;
* consecuencias económicas;
* disponibilidad;
* participación en planificación;
* o cualquier otra responsabilidad funcional propia.

Por ejemplo, Vehiculo, Remolque, Buque, Desplazamiento, Fecha, Documento, Pago, Notificacion o ActaPractica son conceptos del dominio aunque puedan utilizar Tipo para clasificarse.

Deberá mantenerse siempre diferenciada:

`identidad del concepto`

de:

`clasificación del concepto mediante Tipo`.

### 19.6. Configuracion

`Configuracion` representa un conjunto reutilizable de valores, referencias y decisiones organizativas que determinan determinados comportamientos permitidos del sistema.

Configuracion no deberá modificar los conceptos fundamentales del dominio ni permitir incumplir requisitos normativos.

Podrá contener o determinar, entre otros aspectos:

* valores por defecto;
* Instructor principal o previsto;
* Centro habitual o previsto;
* parámetros económicos;
* criterios organizativos;
* opciones de calendario;
* opciones de notificación;
* PlantillaNotificacion;
* horarios de comunicación;
* prioridades;
* recursos habituales;
* valores por defecto;
* y demás aspectos configurables permitidos.

Una Configuracion podrá ser utilizada por múltiples Empresas.

Los cambios en Configuracion deberán afectar conforme a sus reglas a operaciones futuras y no deberán reinterpretar automáticamente hechos históricos ya consolidados.

Las referencias mantenidas en Configuracion representan valores reutilizables, propuestas u opciones organizativas.

No deberán interpretarse automáticamente como participaciones o relaciones funcionales efectivamente materializadas.

Por ejemplo:

* un Instructor previsto en Configuracion no constituye automáticamente un ActaInstructor;
* un Centro habitual no constituye automáticamente un ActaCentro;
* un recurso habitual no implica asignación ni utilización efectiva;
* una PlantillaNotificacion no implica que exista una Notificacion generada.

`Configuracion` no deberá utilizarse como mecanismo genérico de configuración por Centro, Usuario, proceso, dispositivo u otros ámbitos salvo que el dominio establezca expresamente otro concepto o mecanismo para ello.

### 19.7. Configuracion general

Deberá existir una Configuracion general del sistema.

La Configuracion general se identificará mediante el código `1`.

La Configuracion de código `1` constituye la referencia general donde deberán mantenerse los valores y decisiones comunes exigidos o utilizados por el sistema cuando no exista una sustitución específica aplicable.

La Configuracion general deberá contener los valores comunes que no sea necesario repetir en cada Configuracion específica.

Su finalidad es proporcionar una única definición de los valores generales y evitar su duplicación entre configuraciones.

La Configuracion general no deberá eliminarse mientras el sistema dependa de ella.

Las Configuraciones específicas deberán interpretarse conjuntamente con la Configuracion general en aquellos aspectos que no sustituyan expresamente.

### 19.8. Empresa y Configuracion

Toda Empresa deberá utilizar exactamente una Configuracion como configuración asignada.

Conceptualmente:

`Empresa → 1 Configuracion`

Desde Configuracion:

`Configuracion → 0..* Empresa`

Una Empresa podrá utilizar:

* directamente la Configuracion general de código `1`;
* o una Configuracion específica.

Una misma Configuracion específica podrá ser utilizada por múltiples Empresas cuando compartan las mismas necesidades particulares.

No deberá ser necesario crear una Configuracion diferente para cada Empresa cuando varias puedan compartir exactamente la misma configuración.

Una Empresa no deberá tener simultáneamente varias Configuraciones asignadas como configuración efectiva.

La utilización de una Configuracion específica no deberá provocar la pérdida de los valores generales definidos en la Configuracion de código `1`.

### 19.9. Precedencia y resolución de Configuracion

Cuando una Empresa utilice directamente la Configuracion general de código `1`, sus valores aplicables procederán de dicha Configuracion.

Cuando una Empresa utilice una Configuracion específica, deberán aplicarse:

1. los valores específicos definidos en su Configuracion asignada;
2. y, para los aspectos no definidos específicamente, los valores correspondientes de la Configuracion general de código `1`.

Conceptualmente:

`Configuracion específica → prevalece en lo definido → Configuracion general`

La Configuracion específica deberá actuar como una especialización parcial de los valores generales y no como una copia completa obligatoria de ellos.

Por tanto, no deberán duplicarse innecesariamente en cada Configuracion específica aquellos valores que ya sean válidos en la Configuracion general.

La precedencia solo podrá operar sobre aspectos configurables.

Una Configuracion específica no podrá sustituir una condición normativa obligatoria por otra incompatible.

Por tanto:

`Configuracion asignada` ≠ `configuración efectiva`

La Configuracion asignada es la única relación directa de la Empresa.

La configuración efectiva es el resultado conceptual de resolver los valores de dicha Configuracion y, cuando sea específica, aplicar el fallback sobre la Configuracion general `1`.

### 19.10. Configuraciones específicas

Las Configuraciones distintas de la Configuracion general podrán representar conjuntos de excepciones o valores organizativos específicos.

Podrán existir, por ejemplo, configuraciones diferentes para:

* utilizar un Instructor principal distinto;
* utilizar un Centro habitual diferente;
* aplicar determinados parámetros económicos;
* modificar valores de notificación permitidos;
* establecer recursos habituales diferentes;
* aplicar opciones organizativas particulares;
* o resolver otras necesidades admitidas.

Una Configuracion específica no deberá necesitar redefinir todos los valores existentes en la Configuracion general.

Varias Empresas podrán compartir una misma Configuracion específica.

Cuando dos Empresas necesiten exactamente el mismo conjunto de particularidades deberá poder reutilizarse la misma Configuracion en lugar de duplicarla.

### 19.11. Configuracion y normativa

Configuracion y Normativa representan responsabilidades diferentes.

Normativa determina condiciones, límites y requisitos oficiales aplicables.

Configuracion determina decisiones y valores organizativos dentro del margen permitido.

Ninguna Configuracion, incluida la general o una específica, podrá:

* eliminar un requisito obligatorio;
* reducir una condición mínima exigida;
* convertir en opcional una obligación normativa;
* autorizar una actuación prohibida;
* ni alterar retrospectivamente las condiciones normativas aplicadas a un hecho histórico.

Cuando exista conflicto entre una Configuracion y una condición normativa obligatoria deberá prevalecer la condición normativa.

### 19.12. Configuracion y evolución

El sistema deberá permitir incorporar nuevos valores y referencias configurables sin obligar a rediseñar innecesariamente el modelo.

La extensibilidad de Configuracion deberá mantenerse controlada, documentada y coherente con los conceptos del dominio.

La aparición de una nueva necesidad no deberá provocar automáticamente la incorporación de un campo específico en Empresa cuando dicha necesidad corresponda realmente a Configuracion.

Del mismo modo, Configuracion no deberá utilizarse como contenedor genérico para información que pertenezca funcionalmente a otro concepto del dominio.

La extensibilidad de Configuracion no deberá utilizarse para crear una estructura universal de pares clave-valor sin significado funcional.

Cada nuevo valor configurable deberá disponer de una responsabilidad y semántica suficientemente definidas.

### 19.13. Histórico de Configuracion

La modificación de una Configuracion no deberá impedir interpretar hechos realizados anteriormente bajo otros valores.

Cuando un valor de Configuracion haya sido materializado en un concepto funcional, dicho concepto deberá conservar la información efectiva necesaria para interpretar el hecho histórico.

Por ejemplo, si una Configuracion propone:

* un Instructor principal;
* un Centro;
* un importe;
* un recurso;
* una PlantillaNotificacion;
* u otro valor inicial,

la modificación posterior de dicha Configuracion no deberá modificar automáticamente las Actas, Notificaciones, obligaciones económicas, prácticas u otros hechos ya materializados.

Cuando sea necesario conocer cuándo estuvo vigente una determinada situación de Configuracion deberán utilizarse los mecanismos temporales e históricos correspondientes, incluida Fecha cuando proceda.

No deberá suponerse que la Configuracion actualmente asignada a una Empresa era necesariamente la utilizada por todos sus hechos históricos.

---

## 20. Auditoría y trazabilidad

### 20.1. Auditoria

`Auditoria` representa el concepto transversal utilizado para registrar actuaciones relevantes realizadas sobre elementos del sistema o del dominio con finalidad de trazabilidad.

Su finalidad es permitir reconstruir razonablemente:

* qué actuación se produjo;
* cuándo;
* sobre qué concepto o elemento principal;
* quién o qué la originó;
* qué acción se realizó;
* cuál fue su Resultado cuando resulte relevante;
* qué situación o valores relevantes existían antes y después cuando la actuación haya producido un cambio cuya reconstrucción resulte necesaria;
* y demás información necesaria para interpretar la actuación.

Una misma Auditoria podrá describir varios cambios relacionados cuando formen parte de una única actuación sobre el mismo elemento principal. No deberá crearse una Auditoria independiente por cada atributo modificado salvo que una necesidad posterior justifique otra granularidad.

Una Auditoria registrada será inmutable: no podrá modificarse ni eliminarse. Una actuación posterior de corrección, rectificación o reversión deberá conservar su propia trazabilidad sin reescribir el registro anterior.

Auditoria deberá mantenerse diferenciada del histórico funcional propio de los conceptos del dominio. Auditoria explica una actuación o modificación, pero no deberá sustituir relaciones, estados, Fechas, resultados, documentos, movimientos económicos u otros datos funcionales necesarios para conocer qué ocurrió realmente.

### 20.2. Conceptos auditables y gobierno de la auditabilidad

Los conceptos relevantes del dominio podrán ser objeto de Auditoria cuando las actuaciones realizadas sobre ellos necesiten trazabilidad.

Entre ellos podrán encontrarse:

* Empresa;
* Centro;
* Configuracion;
* Persona;
* Alumno;
* Instructor;
* Usuario;
* Rol;
* Permiso;
* UsuarioRol;
* PermisoRol;
* Título;
* Normativa;
* Plantilla de Acta;
* PlantillaPractica;
* PlantillaRecurso;
* Acta;
* ActaCentro;
* AlumnoActa;
* AlumnoActaTraslado;
* ActaPractica;
* AlumnoActaPractica;
* ActaPracticaInstructor;
* TituloConvocatoriaExamen;
* AlumnoActaConvocatoria;
* Buque;
* BuqueBase;
* Vehiculo;
* Remolque;
* Desplazamiento;
* LugarPractica;
* LugarExamen;
* Fecha;
* EventoCalendario;
* Documento;
* Direccion;
* Email;
* Telefono;
* PreferenciaComunicacion;
* Notificacion;
* NotificacionDestinatario;
* ObligacionEconomica;
* Pago;
* ApunteContable;
* ApunteCausante;
* Tipo;
* y otros conceptos relevantes.

No todas las operaciones ni todos los conceptos deberán requerir necesariamente el mismo nivel de Auditoria. La necesidad y profundidad dependerán de la importancia funcional, normativa, económica, académica, administrativa o de seguridad de la actuación correspondiente.

La determinación administrativa de qué elementos o ámbitos configurables quedan sometidos a Auditoria estará reservada al `Administrador del Sistema`.

La desactivación de la auditabilidad de un elemento previamente auditable no será inmediata. Deberá existir una solicitud inicial, mantenerse la auditabilidad efectiva durante un periodo de seguridad prudencial y requerirse un refrendo posterior antes de que la desactivación pueda producir efectos. Si no existe refrendo válido, el elemento continuará siendo auditable.

La solicitud, el refrendo, la cancelación o ausencia de efectividad y el cambio efectivo de auditabilidad deberán conservar trazabilidad suficiente. La propia política de auditabilidad no podrá utilizarse para crear una ventana de actuaciones sin trazabilidad mediante una secuencia de desactivación y reactivación.

La activación de la auditabilidad constituye igualmente una actuación protegida y trazable, aunque no se establece en este nivel que deba someterse al mismo periodo de seguridad exigido para la desactivación.

La representación concreta de esta política, su granularidad, el periodo aplicable, el mecanismo de refrendo y su integración con `Configuracion` se resolverán en el diseño correspondiente. No se introduce por ello en este mapa una clase `Auditable`, `ConfiguracionAuditoria` ni equivalente.

### 20.3. Asociación transversal de Auditoria

Auditoria deberá poder relacionarse con conceptos de distinta naturaleza.

Conceptualmente:

`concepto auditable → 0..* Auditoria`

Cada Auditoria deberá identificar exactamente un elemento principal auditado. Una operación más amplia podrá originar varias Auditorias sobre distintos elementos principales y estas deberán poder correlacionarse cuando resulte necesario reconstruir conjuntamente la actuación.

La utilización transversal de Auditoria constituye una decisión conceptual cerrada. La representación técnica de su asociación con conceptos heterogéneos corresponderá al diseño de datos y persistencia.

La solución adoptada deberá conservar:

* el concepto auditado;
* la acción;
* el origen;
* el Usuario actor cuando exista;
* el Resultado cuando corresponda;
* el cambio relevante cuando corresponda;
* las referencias necesarias para correlacionar actuaciones cuando resulte necesario;
* y la trazabilidad requerida.

La elección técnica no deberá provocar la creación arbitraria de un mecanismo de Auditoria funcionalmente distinto para cada concepto ni determina por sí sola persistencia polimórfica.

### 20.4. Actor, acción, origen y Resultado de Auditoria

Una Auditoria podrá disponer de un Usuario actor cuando la actuación haya sido realizada u originada por una cuenta de Usuario.

Conceptualmente:

`Usuario → 0..* Auditoria`

`Auditoria → 0..1 Usuario actor`

Cuando exista Usuario actor deberá conservarse su referencia. La ausencia de Usuario actor deberá corresponder a actuaciones cuyo origen no sea una cuenta de Usuario y no deberá impedir identificar suficientemente dicho origen.

Cada Auditoria deberá disponer de una clasificación principal de la acción realizada y de una clasificación de su origen. El Resultado de Auditoria será opcional cuando la actuación necesite expresar separadamente su consecuencia o desenlace.

Estas dimensiones se clasificarán mediante `Tipo` sin introducir clases independientes para cada acción, origen o Resultado.

Podrán existir, entre otros, orígenes como:

* Usuario;
* tarea programada;
* proceso interno;
* regla automática;
* integración;
* importación;
* sincronización;
* tarea administrativa;
* u otro origen identificable.

Auditoria deberá permitir distinguir una actuación humana de una actuación automática.

### 20.5. Acciones auditables y conservación del cambio

Podrán resultar especialmente relevantes para Auditoria actuaciones como:

* creación;
* modificación;
* baja o desactivación;
* reactivación;
* anulación;
* cambio de estado;
* asignación;
* desasignación;
* acceso o intento de acceso cuando las reglas de seguridad lo exijan;
* AlumnoActaTraslado;
* cambio de Título;
* modificación de requisito;
* evaluación;
* corrección de resultado;
* validación;
* aceptación o rechazo de Documento;
* generación de ObligacionEconomica;
* registro de Pago;
* creación o ajuste de ApunteContable;
* modificación de ApunteCausante;
* asignación o cambio de recurso;
* programación o reprogramación;
* modificación de Fecha;
* cambio de Configuracion;
* cambio de la propia política de auditabilidad;
* envío, fallo, reintento o cancelación de Notificacion;
* modificación de UsuarioRol;
* modificación de PermisoRol;
* cambios de seguridad;
* y demás actuaciones que requieran trazabilidad.

La baja o desactivación funcional de un elemento no deberá interpretarse automáticamente como eliminación física. Cuando el concepto conserve su identidad para histórico o consulta, podrá dejar de estar disponible para la operativa manteniendo sus antecedentes y relaciones.

Cuando una actuación produzca cambios cuya reconstrucción resulte relevante, Auditoria deberá conservar información suficiente sobre la situación o los valores anteriores y posteriores afectados. Esta responsabilidad recupera la necesidad funcional de conocer el antes y el después sin fijar todavía atributos físicos, formato JSON, texto u otra representación de persistencia.

No toda operación técnica interna deberá convertirse en Auditoria y una Auditoria no deberá equivaler automáticamente a cada `UPDATE` físico. Las reglas concretas establecerán qué acciones requieren Auditoria obligatoria.

### 20.6. Inmutabilidad, corrección y no recursividad

Una Auditoria registrada no podrá modificarse ni eliminarse.

Una corrección posterior deberá expresarse mediante la actuación funcional correspondiente y, cuando resulte auditable, mediante un nuevo registro de Auditoria. No deberá alterarse el registro anterior para hacer que describa retrospectivamente una actuación distinta.

Auditoria no se auditará recursivamente a sí misma como regla general. La protección técnica del subsistema de Auditoria y la trazabilidad excepcional de operaciones administrativas sobre su infraestructura deberán resolverse sin producir recursión infinita.

La desactivación de la auditabilidad de un concepto no modificará, eliminará, ocultará ni reinterpretará las Auditorias ya existentes sobre él.

### 20.7. Auditoria, histórico funcional y no retroactividad

Auditoria complementa el histórico funcional del dominio y no deberá utilizarse como sustituto de conceptos, relaciones o registros necesarios para interpretar qué ocurrió.

Por ejemplo:

* AlumnoActaTraslado deberá conservar origen y destino aunque exista Auditoria del traslado;
* una nueva Fecha no deberá depender de Auditoria para conocer la Fecha anterior;
* un cambio de resultado deberá conservar el resultado funcional correspondiente además de su Auditoria;
* una Notificacion deberá conservar su NotificacionDestinatario aunque el envío haya sido auditado;
* un ApunteContable deberá conservar sus ApunteCausante aunque exista Auditoria de su creación;
* un cambio de Configuracion no deberá depender exclusivamente de Auditoria para interpretar hechos ya materializados.

Cuando una actuación modifique información relevante para interpretar un hecho histórico, deberá conservarse la trazabilidad necesaria para conocer qué cambió y cuándo. La Auditoria de una modificación no deberá justificar por sí misma la alteración retroactiva de información funcional histórica.

Cuando sea necesario corregir un hecho deberá utilizarse el mecanismo funcional correspondiente y conservarse además la Auditoria de la actuación cuando proceda.

Auditoria constituye además un concepto persistente de crecimiento histórico acumulativo y deberá considerarse candidato prioritario a particionamiento en el futuro diseño de datos. Esta necesidad no fija todavía criterio temporal, número o tamaño de particiones, política de archivado ni mecanismo físico de persistencia.

### 20.8. Auditoria económica

Las actuaciones relevantes sobre:

* ObligacionEconomica;
* Pago;
* ApunteContable;
* ApunteCausante;
* devoluciones;
* ajustes;
* compensaciones;
* cancelaciones;
* y demás hechos económicos

deberán disponer de trazabilidad suficiente cuando sea necesario.

Deberá poder conocerse, según corresponda:

* qué se registró;
* quién o qué lo registró;
* qué se modificó;
* cuándo se produjo la actuación;
* cuál era el concepto afectado;
* cuáles eran los causantes;
* cuál fue el resultado;
* y demás información necesaria.

Un ajuste posterior no deberá ocultar ni sustituir silenciosamente el hecho económico original.

Las correcciones económicas deberán conservarse mediante nuevos hechos o mecanismos funcionales apropiados cuando resulte necesario mantener el histórico.

### 20.9. Auditoria de evaluación

Las actuaciones relevantes sobre resultados académicos deberán poder auditarse.

Podrán incluir:

* registro inicial;
* modificación;
* revisión;
* corrección;
* validación;
* anulación;
* cambio de estado;
* y demás actuaciones sobre resultados.

No deberá reemplazarse silenciosamente un resultado académico relevante cuando la modificación pueda tener consecuencias sobre:

* AlumnoActa;
* módulos;
* materias;
* prácticas;
* examen;
* requisitos;
* certificación;
* o resultado final.

La Auditoria deberá complementar el histórico funcional de la evaluación y no sustituirlo.

### 20.10. Auditoria de seguridad

Las actuaciones relacionadas con seguridad podrán requerir un nivel específico de Auditoria.

Entre ellas podrán encontrarse:

* creación, modificación o desactivación de Usuario;
* asignación o retirada de UsuarioRol;
* asignación, modificación o retirada de PermisoRol;
* cambios de Rol;
* cambios de Permiso;
* modificaciones de credenciales;
* accesos relevantes;
* intentos fallidos cuando corresponda;
* cambios de parámetros, políticas o mecanismos de seguridad;
* operaciones administrativas;
* y demás actuaciones sensibles.

Cuando una asignación de Rol o Permiso conserve información propia sobre quién la realizó, fecha, estado u otras condiciones, dicha información funcional deberá mantenerse en UsuarioRol o PermisoRol según corresponda.

Auditoria podrá complementar dicha información registrando la actuación que originó el cambio.

El alcance técnico, nivel de detalle, retención y protección de los registros de seguridad deberán establecerse en la arquitectura, requisitos no funcionales y diseño de seguridad responsables.

### 20.11. Fecha y Auditoria

Fecha y Auditoria representan conceptos diferentes.

Fecha conserva el hecho temporal funcional.

Auditoria conserva la actuación realizada sobre dicho hecho o sobre el concepto relacionado.

Por ejemplo, la Fecha de un mantenimiento deberá conservarse mediante Fecha.

Si posteriormente un Usuario corrige, anula o incorpora dicha Fecha, Auditoria podrá registrar quién realizó esa actuación y cuál fue su resultado.

Auditoria no deberá utilizarse para reconstruir las Fechas funcionales que deberían existir explícitamente en el dominio.

Del mismo modo, una nueva Fecha no deberá eliminar automáticamente una Fecha histórica válida únicamente porque exista Auditoria de la modificación.

---

## 21. Relaciones transversales del dominio

Los distintos bloques conceptuales definidos en este documento no funcionan de forma aislada.

El dominio se articula principalmente alrededor de la relación:

**Título → condiciones de obtención → Acta → AlumnoActa**

Las condiciones de obtención estarán determinadas, según corresponda, por:

* Normativa;
* requisitos;
* prerrequisitos;
* Practica;
* formación;
* examen cuando proceda;
* requisitos médicos;
* tasas;
* documentación;
* y demás condiciones exigibles para la titulación.

Título define el marco general de la titulación y las condiciones necesarias para su obtención.

Normativa determina y fundamenta las condiciones oficiales aplicables.

Plantilla de Acta podrá facilitar una definición reutilizable de partida para preparar un Acta dentro de dichos límites.

Acta representa el curso concreto y conserva las condiciones efectivamente aplicadas a su organización.

AlumnoActa representa la participación individual del Alumno dentro de dicho curso y permite controlar su situación particular.

A partir de este núcleo participan conceptos de naturaleza transversal que pueden relacionarse con diferentes elementos del dominio.

### 21.1. Concepto de relación transversal

Una relación transversal existe cuando un mismo concepto funcional necesita relacionarse con conceptos de distinta naturaleza manteniendo una responsabilidad común.

La transversalidad constituye una decisión conceptual independiente de la técnica utilizada para representarla.

Deberán mantenerse diferenciados:

* el significado funcional de la relación transversal;
* sus multiplicidades y responsabilidades;
* y el mecanismo utilizado para representarla en UML, modelo lógico o persistencia.

Cuando la representación técnica todavía no haya sido determinada, el diseño podrá evaluar mecanismos como:

* asociaciones específicas;
* relaciones intermedias;
* mecanismos polimórficos;
* claves foráneas;
* u otras soluciones compatibles con el modelo.

No deberá considerarse conceptualmente pendiente una relación transversal cuyo significado funcional ya haya sido consolidado únicamente porque su representación física permanezca abierta.

Cuando la representación técnica ya haya sido adoptada expresamente por el proyecto, los documentos posteriores deberán respetarla mientras dicha decisión permanezca vigente.

Este es actualmente el caso de `Fecha`, cuya persistencia transversal utiliza el mecanismo polimórfico regulado por `NOM-003`.

La solución utilizada para cada concepto transversal deberá respetar:

* significado funcional;
* identidad;
* multiplicidad;
* histórico;
* clasificación;
* integridad;
* trazabilidad;
* y reglas de negocio.

### 21.2. Fecha

`Fecha` constituye el mecanismo transversal para representar hechos temporales funcionales del dominio.

Conceptualmente:

`concepto fechable → 0..* Fecha`

Cada Fecha deberá:

* corresponder a un único concepto del dominio;
* clasificarse mediante `Tipo`;
* conservar su significado temporal;
* permitir múltiples hechos del mismo Tipo cuando el dominio lo admita;
* y conservar el histórico necesario.

La utilización transversal de Fecha constituye una decisión conceptual cerrada.

No deberán sustituirse las Fechas funcionales mediante una proliferación de atributos específicos de fecha cuando el hecho pueda representarse correctamente mediante Fecha y Tipo.

La persistencia transversal de Fecha utiliza el mecanismo polimórfico definido por el diseño de datos y regulado nominal y físicamente por `NOM-003`.

Esta decisión técnica no modifica la responsabilidad conceptual de Fecha establecida en los documentos `DOM-*`.

Fecha deberá mantenerse diferenciada de:

* marcas temporales técnicas de persistencia;
* EventoCalendario;
* y Auditoria.

### 21.3. Direccion, Email y Telefono

Direccion, Email y Telefono constituyen conceptos transversales de contacto y localización.

Conceptualmente, un concepto del dominio podrá disponer de:

`0..* Direccion`

`0..* Email`

`0..* Telefono`

Cada contacto podrá conservar su clasificación, finalidad, prioridad, vigencia y demás condiciones necesarias.

`Direccion` podrá utilizarse también como localización funcional de conceptos operativos como `Desplazamiento`. En ese contexto, su clasificación mediante `Tipo` deberá permitir expresar la función que desempeña la Dirección para el elemento asociado —por ejemplo, origen, destino u otras funciones futuras— sin convertir esas funciones en clases, asociaciones rígidas o atributos estructurales independientes. Cuando previsión y realización difieran, deberán poder conservarse ambas sin sobrescritura retroactiva. Los valores y la profundidad concreta de la jerarquía de `Tipo` no se fijan estructuralmente en este documento.

La existencia de un contacto no implicará automáticamente que pueda utilizarse para cualquier comunicación.

La utilización efectiva deberá respetar PreferenciaComunicacion y las reglas aplicables.

La representación técnica de estas relaciones transversales corresponderá al diseño de datos y persistencia.

Mientras no exista una decisión técnica consolidada aplicable, `DOM-000` no deberá presuponer que `Direccion`, `Email` y `Telefono` utilizan necesariamente el mismo mecanismo físico.

La solución adoptada deberá preservar su multiplicidad, identidad, clasificación, finalidad, prioridad, vigencia e histórico.

### 21.4. Documento

Documento constituye un concepto transversal que podrá relacionarse con diferentes conceptos del dominio como evidencia, documentación funcional, justificante o referencia documental.

Podrá relacionarse, entre otros, con:

* Persona;
* Alumno;
* AlumnoActa;
* AlumnoActaTraslado;
* Instructor;
* Acta;
* ActaPractica;
* Título;
* Normativa;
* Empresa;
* Centro;
* Buque;
* Vehiculo;
* Remolque;
* Desplazamiento;
* ObligacionEconomica;
* Pago;
* y otros conceptos que necesiten documentación.

Documento deberá mantenerse diferenciado del requisito documental y del contexto en el que se utiliza como evidencia.

La utilización transversal de Documento queda conceptualmente cerrada.

La representación técnica de la relación transversal de Documento corresponderá al diseño de datos y persistencia.

La solución adoptada deberá permitir reutilizar un mismo Documento en diferentes contextos cuando las reglas lo permitan sin duplicar innecesariamente la evidencia documental.

### 21.5. Auditoria

Auditoria constituye un mecanismo transversal de trazabilidad de actuaciones.

Conceptualmente:

`concepto auditable → 0..* Auditoria`

Auditoria deberá poder identificar el concepto sobre el que se realizó una actuación y, cuando exista, el Usuario actor.

Auditoria no deberá sustituir el histórico funcional propio del concepto auditado.

Su asociación transversal queda conceptualmente cerrada.

La asociación transversal de Auditoria constituye una decisión conceptual cerrada.

La representación técnica de su relación con conceptos heterogéneos corresponderá al diseño de datos y persistencia.

No deberá suponerse desde `DOM-000` una estrategia polimórfica, específica o intermedia mientras dicha decisión no haya sido adoptada por la fuente de diseño responsable.

### 21.6. Notificacion

Notificacion podrá originarse en hechos o conceptos de distinta naturaleza.

Entre ellos podrán encontrarse:

* Fecha;
* EventoCalendario;
* Recordatorio;
* Acta;
* AlumnoActa;
* AlumnoActaTraslado;
* ActaPractica;
* TituloConvocatoriaExamen;
* AlumnoActaConvocatoria;
* Desplazamiento;
* Documento;
* ObligacionEconomica;
* Pago;
* ApunteContable;
* incidencias;
* procesos automáticos;
* y otros hechos funcionales.

El origen transversal de Notificacion queda conceptualmente admitido.

La comunicación individual deberá materializarse mediante NotificacionDestinatario.

La admisión de orígenes de distinta naturaleza no determina por sí sola que la referencia técnica al origen deba utilizar un mecanismo polimórfico.

La representación correspondiente deberá establecerse en el diseño de datos.

Notificacion no deberá sustituir el hecho que la origina.

### 21.7. ApunteCausante

ApunteCausante constituye el mecanismo transversal mediante el que un ApunteContable mantiene relación con los conceptos que explican su origen, finalidad o contexto.

Conceptualmente:

`ApunteContable 1 — 1..* ApunteCausante`

Los causantes podrán ser de diferente naturaleza.

Cuando existan varios causantes:

* exactamente uno deberá ser principal;
* los restantes podrán ser secundarios o relacionados.

La utilización de causantes de diferente naturaleza constituye una decisión conceptual cerrada.

La representación técnica de la referencia de ApunteCausante hacia el concepto causante corresponderá al diseño de datos y persistencia.

### 21.8. EventoCalendario

EventoCalendario podrá relacionarse transversalmente con conceptos que necesiten planificación, coordinación o representación temporal operativa.

Podrá estar relacionado, entre otros, con:

* Acta;
* AlumnoActa;
* ActaPractica;
* TituloConvocatoriaExamen;
* Desplazamiento;
* Buque;
* Vehiculo;
* Remolque;
* Persona;
* Instructor;
* LugarPractica;
* LugarExamen;
* Documento;
* ObligacionEconomica;
* Pago;
* y otros conceptos planificables.

EventoCalendario no deberá sustituir la identidad funcional del concepto planificado.

Fecha y EventoCalendario representan responsabilidades diferentes:

* Fecha expresa el hecho temporal funcional;
* EventoCalendario aporta planificación y coordinación.

### 21.9. Tipo

Tipo constituye el mecanismo general jerárquico de clasificación del proyecto cuando dicho mecanismo resulte aplicable.

Su carácter transversal no significa que todo concepto, Estado, Resultado o conjunto de valores deba convertirse automáticamente en Tipo.

Podrá clasificar conceptos o relaciones de diferente naturaleza siempre que la clasificación corresponda realmente a su significado funcional.

La utilización de Tipo no deberá sustituir conceptos que necesiten identidad, histórico, comportamiento o relaciones propias.

Las distintas asociaciones hacia Tipo deberán interpretarse según la función concreta de cada clasificación.

### 21.10. Configuracion

Configuracion podrá contener valores o referencias relativos a conceptos de diferente naturaleza cuando estos representen opciones configurables.

Podrán encontrarse, entre otros:

* Instructor previsto;
* Centro previsto;
* valores económicos;
* opciones de calendario;
* opciones de Notificacion;
* PlantillaNotificacion;
* horarios;
* prioridades;
* recursos habituales;
* y otros valores configurables.

La transversalidad de las referencias mantenidas por Configuracion no deberá convertirla en un contenedor genérico de información funcional.

Determinados ámbitos funcionales opcionales podrán habilitarse o deshabilitarse mediante la configuración efectiva de una Empresa cuando dicha variación esté expresamente permitida.

Los valores procedentes de Configuracion deberán materializarse en los conceptos funcionales correspondientes cuando su utilización produzca un hecho que deba conservarse históricamente.

Una modificación posterior de Configuracion no deberá reinterpretar dichos hechos materializados.

### 21.11. Principio común de representación

Las relaciones transversales definidas en este documento deberán considerarse decisiones conceptuales consolidadas cuando así se indique expresamente.

El diseño deberá resolver o respetar, según el estado de cada decisión, el mecanismo técnico correspondiente sin reabrir innecesariamente su necesidad funcional.

Para cada relación transversal deberán conservarse:

* significado funcional;
* multiplicidad;
* identidad;
* histórico;
* clasificación;
* integridad;
* trazabilidad;
* posibilidad de consulta;
* y restricciones de negocio.

Cuando una representación técnica ya se encuentre consolidada, como ocurre actualmente con la persistencia polimórfica de Fecha, deberá utilizarse como referencia vigente.

Cuando permanezca abierta, deberá resolverse en la fuente de diseño responsable sin convertir la ausencia de decisión física en una duda sobre el dominio.

Cuando una relación transversal utilice una referencia formada por un discriminador y un identificador, ambos elementos deberán interpretarse conjuntamente conforme al diseño de datos correspondiente.

No deberá simularse una clave foránea convencional cuando la estructura técnica adoptada no disponga de una única tabla destino.

Las decisiones físicas deberán mantenerse documentadas en las fuentes de diseño y nomenclatura responsables.

---

## 22. Principios de evolución del modelo

### 22.1. Evolución controlada

El dominio deberá evolucionar de forma controlada.

La aparición de nuevos requisitos no deberá provocar modificaciones improvisadas que contradigan decisiones anteriores sin revisión.

Las decisiones conceptuales cerradas en DOM-000 no deberán reabrirse únicamente como consecuencia de una duda de representación técnica.

Cuando una nueva necesidad contradiga una decisión conceptual consolidada deberá analizarse expresamente:

* qué requisito nuevo la motiva;
* qué conceptos resultan afectados;
* qué documentos deberán revisarse;
* qué impacto histórico puede producir;
* y por qué la modificación resulta necesaria.

La evolución deberá distinguir siempre entre:

* ampliación compatible;
* corrección conceptual;
* nueva regla de negocio;
* cambio normativo;
* y decisión exclusivamente técnica.

### 22.2. Compatibilidad e interpretación histórica

Las nuevas versiones del dominio, del diseño y del sistema deberán mantener, cuando resulte necesario, la capacidad de interpretar información creada bajo condiciones anteriores.

La evolución de:

* Tipo;
* Configuracion;
* Normativa;
* Plantilla de Acta;
* PlantillaPractica;
* recursos;
* reglas económicas;
* reglas de comunicación;
* relaciones;
* estados;
* y demás conceptos configurables

no deberá reinterpretar automáticamente hechos históricos.

Los conceptos funcionales deberán conservar la información efectiva necesaria para interpretar cómo se produjo un hecho.

Auditoria complementará dicha trazabilidad, pero no sustituirá el histórico funcional.

Las Fechas históricas válidas tampoco deberán eliminarse únicamente porque existan valores posteriores.

### 22.3. Evolución normativa

Los cambios normativos deberán incorporarse sin reescribir el significado histórico de los hechos realizados bajo normativa anterior.

La aparición de una nueva disposición normativa no deberá modificar retrospectivamente:

* Actas;
* AlumnoActa;
* prácticas;
* Exámenes;
* Pagos;
* certificaciones;
* ni otros hechos ya consolidados.

La aparición de una nueva disposición normativa no deberá modificar retrospectivamente Actas, prácticas, exámenes, pagos o certificaciones ya consolidados.

La relación exacta entre una Norma y los conceptos afectados deberá mantenerse conforme al modelo conceptual y a las reglas aplicables.

### 22.4. Variabilidad organizativa

Las diferentes Empresas podrán adaptar determinados comportamientos dentro de los límites permitidos.

La variabilidad organizativa deberá resolverse preferentemente mediante:

* Configuracion;
* Plantilla de Acta;
* PlantillaPractica;
* PlantillaRecurso;
* Tipo;
* reglas de negocio;
* relaciones explícitas;
* PreferenciaComunicacion cuando corresponda;
* y valores funcionales materializados en los conceptos adecuados.

La variabilidad no deberá resolverse duplicando innecesariamente conceptos principales.

Configuracion no deberá utilizarse para sustituir información que pertenezca funcionalmente a otro concepto del dominio.

La existencia de una Configuracion específica no deberá eliminar la aplicación de los valores generales de la Configuracion de código `1` en aquellos aspectos no sobrescritos.

La elección del mecanismo deberá responder a la naturaleza real de la variación:

* `Tipo` cuando se trate de clasificación extensible;
* `Configuracion` cuando se trate de valores o decisiones organizativas configurables;
* plantillas cuando se trate de definiciones reutilizables de partida;
* relaciones explícitas cuando exista una participación o hecho funcional real.

Ninguno de estos mecanismos deberá utilizarse para sustituir un concepto con responsabilidad propia.

### 22.5. Extensibilidad futura

El sistema y su documentación deberán permitir incorporar nuevas necesidades manteniendo:

* coherencia conceptual;
* trazabilidad;
* nomenclatura;
* documentación;
* histórico;
* clasificación;
* separación entre dominio y tecnología;
* y compatibilidad con los conceptos ya consolidados.

La extensibilidad deberá apoyarse, cuando corresponda, en:

* Tipo para nuevas clasificaciones;
* Configuracion para nuevas opciones organizativas que pertenezcan realmente a su responsabilidad;
* relaciones transversales para conceptos heterogéneos;
* Fecha para nuevos hechos temporales funcionales;
* Documento para nuevas evidencias documentales;
* EventoCalendario para nueva planificación;
* Notificacion para nuevas comunicaciones;
* ApunteCausante para nuevas relaciones económicas;
* y nuevas entidades únicamente cuando exista una responsabilidad funcional propia que lo justifique.

No deberá introducirse una nueva clase, relación o atributo únicamente porque resulte más sencillo desde una tecnología concreta.

---

## 23. Cuestiones abiertas

`DOM-000` define el mapa conceptual general actualmente consolidado del dominio.

Una cuestión abierta deberá corresponder a un aspecto cuyo detalle, regla o representación todavía necesite ser desarrollado.

No deberán considerarse abiertas las decisiones cuyo significado conceptual ya haya sido consolidado.

Las cuestiones abiertas podrán corresponder, entre otros ámbitos, a:

* reglas de negocio;
* procesos;
* casos de uso;
* precisión de requisitos;
* representación UML;
* diseño lógico;
* persistencia;
* arquitectura;
* o implementación.

No deberán considerarse conceptualmente pendientes aquellos aspectos cuyo significado ya haya sido cerrado en DOM-000.

Entre los ámbitos que aún requieren desarrollo posterior se encuentran:

* detalle de determinados requisitos y prerrequisitos;
* detalle operativo y representación UML del reconocimiento, equivalencia o convalidación, cuyo significado conceptual principal ya se encuentra cerrado;
* desarrollo completo del requisito médico;
* detalle de formación teórica;
* reglas concretas de disponibilidad y conflicto de recursos;
* compatibilidad técnica entre Vehiculo, Remolque y Buque;
* reglas concretas de Desplazamiento;
* criterios de mantenimiento, inspección y disponibilidad;
* reglas completas de cálculo económico;
* distribución y aplicación de Pagos sobre ObligacionEconomica;
* reglas concretas de retribución de Instructor;
* mecanismos efectivos de envío de Notificacion;
* políticas de reintento;
* reglas concretas de selección de PlantillaNotificacion;
* políticas de conservación y sustitución documental;
* reglas de validación documental;
* reglas concretas para conservar e interpretar la evolución histórica de Configuracion;
* reglas concretas de Auditoria obligatoria;
* reglas de seguridad;
* y diseño técnico de aquellas relaciones transversales cuya representación todavía no se encuentre consolidada;

No se consideran ya cuestiones conceptualmente abiertas:

* la existencia de AlumnoActa;
* Alumno e Instructor como especializaciones de Persona;
* la existencia de AlumnoActaTraslado;
* la separación entre Practica, TituloPractica, ActaPractica y AlumnoActaPractica;
* la existencia de PlantillaPractica;
* la existencia de PlantillaRecurso;
* la separación entre Centro de referencia y BuqueBase;
* la existencia de Vehiculo;
* la existencia de Remolque;
* la existencia de Desplazamiento;
* el carácter transversal de Fecha;
* la utilización de persistencia polimórfica para Fecha;
* el carácter transversal de Direccion, Email y Telefono;
* el carácter transversal de Documento;
* el carácter transversal de Auditoria;
* la existencia de NotificacionDestinatario;
* la existencia de PreferenciaComunicacion;
* la existencia de ObligacionEconomica;
* la existencia de Pago;
* la existencia de ApunteContable;
* la existencia de ApunteCausante;
* la existencia de UsuarioRol;
* la existencia de PermisoRol;
* la Configuracion general de código `1`;
* la asignación de exactamente una Configuracion a cada Empresa;
* la posibilidad de compartir Configuracion entre varias Empresas;
* la regla de fallback hacia Configuracion general `1`;
* Tipo como único mecanismo general jerárquico de clasificación;
* la administración diferenciada de `Tipo` conforme a la política de rama, origen, protección, identidad e histórico;
* la particularización por Empresa únicamente en ramas expresamente declaradas como particularizables, sin duplicar el catálogo maestro;
* ni la exclusión de Grupo y Subgrupo como conceptos generales activos.

La representación técnica de una relación transversal no deberá considerarse una cuestión conceptual pendiente cuando su significado funcional ya se encuentre definido.

Estos aspectos deberán desarrollarse manteniendo los principios definidos en DOM-000 y la coherencia con DOM-001, DOM-002 y DOM-003.

---

## 24. Criterios para el diseño

El diseño UML y de datos deberá partir de `DOM-000` y respetar las decisiones consolidadas en `DOM-001`, `DOM-002` y `DOM-003`.

Antes de crear, eliminar o modificar una clase, relación o elemento de diseño deberá comprobarse:

* qué concepto del dominio representa;
* cuál es su responsabilidad;
* si ya existe otro concepto equivalente;
* si constituye una entidad, una relación, una clasificación o un valor configurable;
* si necesita identidad propia;
* si necesita histórico;
* si necesita Fecha;
* si necesita Documento;
* si participa en planificación;
* si puede producir consecuencias económicas;
* si participa en relaciones transversales;
* si necesita Tipo;
* y si su existencia responde a una necesidad del dominio o únicamente a una decisión técnica.

No deberá asumirse una correspondencia automática entre:

* concepto de dominio;
* clase UML;
* clase asociativa;
* tabla;
* clave foránea;
* servicio;
* componente;
* interfaz;
* o endpoint.

### 24.1. Relaciones transversales

Cuando una relación transversal se encuentre conceptualmente cerrada deberá diseñarse su representación sin volver a cuestionar su necesidad funcional.

Entre los conceptos transversales consolidados se encuentran:

* Fecha;
* Direccion;
* Email;
* Telefono;
* Documento;
* Auditoria;
* Notificacion;
* EventoCalendario;
* ApunteCausante;
* y referencias transversales de Configuracion cuando correspondan.

La representación técnica no se encuentra necesariamente en el mismo estado para todos ellos.

En particular:

* la persistencia transversal de Fecha utiliza el mecanismo polimórfico regulado por `NOM-003`;
* las restantes relaciones deberán utilizar la representación establecida por sus fuentes de diseño cuando esta exista;
* y, mientras no exista una decisión técnica consolidada, deberán evaluarse las alternativas sin alterar el significado funcional.

La técnica utilizada podrá incluir, cuando corresponda:

* asociación polimórfica;
* asociaciones específicas;
* relación intermedia;
* clase asociativa;
* claves foráneas;
* u otro mecanismo compatible.

La elección deberá respetar las decisiones ya cerradas y no reabrirlas por conveniencia técnica.

### 24.2. Fecha

El diseño deberá respetar Fecha como mecanismo común para los hechos temporales funcionales.

No deberán introducirse atributos específicos de fecha únicamente para evitar utilizar Fecha cuando el hecho temporal corresponda al mecanismo común definido por el dominio.

Las marcas temporales técnicas de persistencia deberán mantenerse diferenciadas.

La persistencia transversal de Fecha deberá aplicar la estructura polimórfica establecida por el diseño de datos y regulada por `NOM-003`.

### 24.3. Tipo

Tipo deberá conservarse como mecanismo jerárquico general de clasificación.

No deberán reintroducirse Grupo o Subgrupo como conceptos generales equivalentes.

No deberá utilizarse Tipo para sustituir entidades que necesiten identidad o responsabilidades propias.

### 24.4. Configuracion

El diseño deberá respetar:

* Configuracion general de código `1`;
* una única Configuracion asignada por Empresa;
* posibilidad de compartir Configuracion entre varias Empresas;
* precedencia de valores específicos sobre valores generales;
* y utilización de la Configuracion general para valores no redefinidos.

El fallback hacia la Configuracion general `1` no deberá representarse como una segunda Configuracion asignada a la Empresa.

Tampoco deberá crearse una jerarquía genérica de Configuracion por Centro, Usuario, proceso u otros conceptos salvo nueva decisión expresa del dominio.

No deberá crearse una copia completa de la Configuracion general para cada Empresa cuando no resulte necesario.

### 24.5. Histórico y no retroactividad

Las relaciones de diseño deberán permitir conservar el histórico funcional definido en el dominio.

Una modificación posterior no deberá destruir información necesaria para interpretar:

* Actas;
* AlumnoActa;
* prácticas;
* evaluaciones;
* Fechas;
* documentos;
* comunicaciones;
* economía;
* Configuracion;
* recursos;
* desplazamientos;
* y demás hechos históricos.

Auditoria complementará dicho histórico, pero no deberá utilizarse como sustituto universal del mismo.

### 24.6. Clases asociativas

Cuando una relación tenga información propia funcionalmente relevante deberá evaluarse su representación mediante una clase asociativa o concepto equivalente.

Las clases asociativas ya consolidadas conceptualmente deberán conservar su significado.

Entre ellas se encuentran:

* ActaCentro;
* AlumnoActa;
* AlumnoActaTraslado;
* ActaPractica;
* AlumnoActaPractica;
* ActaInstructor;
* ActaPracticaInstructor;
* AlumnoActaInstructor;
* AlumnoActaConvocatoria;
* PlantillaPractica;
* PlantillaRecurso;
* UsuarioRol;
* PermisoRol;
* NotificacionDestinatario;
* ApunteCausante;
* y demás relaciones consolidadas con información propia.

La expresión «clase asociativa» utilizada en este apartado no obliga a una representación UML concreta cuando otra representación preserve mejor la responsabilidad conceptual.

Lo obligatorio es conservar el concepto o relación con información propia y no degradarlo a una asociación técnica sin significado.

La forma concreta en que UML o el modelo lógico representen cada una deberá respetar su responsabilidad funcional.

### 24.7. Tecnología

El modelo conceptual no deberá modificarse únicamente para adaptarse a limitaciones circunstanciales de:

* Laravel;
* Android;
* Java;
* un ORM;
* un motor de base de datos;
* Visual Paradigm;
* u otra tecnología.

Las decisiones técnicas deberán adaptarse al dominio y no al contrario, salvo que exista una restricción técnica real que obligue a revisar expresamente el diseño.

Las convenciones de nomenclatura y diseño deberán respetar los documentos NOM-* correspondientes.

---

## 25. Trazabilidad y propagación documental

Los conceptos y decisiones definidos en DOM-000 constituirán una de las fuentes funcionales principales para la elaboración, revisión y mantenimiento de la documentación posterior del proyecto.

Deberá mantenerse trazabilidad, cuando corresponda, entre los conceptos del dominio y:

* DOM-001 — Glosario del dominio;
* [DOM-002 — Reglas de negocio del dominio](DOM-002-Reglas-Negocio-Dominio.md);
* [DOM-003 — Modelo conceptual del dominio](DOM-003-Modelo-Conceptual-Dominio.md);
* normativa;
* requisitos funcionales;
* requisitos no funcionales;
* actores;
* procesos;
* casos de uso;
* decisiones de diseño;
* documentación de arquitectura;
* modelo UML;
* modelo lógico;
* modelos de datos;
* implementación;
* pruebas;
* y demás documentación dependiente.

La relación entre un concepto del dominio y un elemento posterior no deberá interpretarse automáticamente como equivalencia uno a uno.

Un concepto podrá:

* originar múltiples reglas de negocio;
* participar en diferentes casos de uso;
* intervenir en distintos procesos;
* producir varias relaciones UML;
* afectar a diferentes tablas o estructuras;
* y generar múltiples pruebas.

Del mismo modo, una regla, requisito, caso de uso, clase o proceso podrá involucrar varios conceptos del dominio.

### 25.1. Propagación de cambios

Cuando una decisión conceptual de DOM-000 sea creada, modificada o consolidada deberá revisarse su posible impacto sobre los documentos dependientes.

La propagación deberá realizarse de forma progresiva y controlada.

Entre los documentos que deberán comprobarse prioritariamente se encuentran:

1. DOM-001 — Glosario del dominio;
2. [DOM-002 — Reglas de negocio del dominio](DOM-002-Reglas-Negocio-Dominio.md);
3. [DOM-003 — Modelo conceptual del dominio](DOM-003-Modelo-Conceptual-Dominio.md).

Después deberán revisarse los restantes documentos afectados.

No será necesario modificar un documento cuando la decisión de DOM-000 ya se encuentre correctamente representada en él.

### 25.2. Coherencia terminológica

Los nombres conceptuales utilizados en la documentación dependiente deberán mantener coherencia con los términos canónicos definidos por el dominio.

Cuando un término antiguo haya sido sustituido por otro consolidado deberá revisarse su utilización en documentos posteriores.

Entre los cambios que deberán propagarse se encuentran, cuando aparezcan todavía términos anteriores:

* AlumnoPractica → revisar frente a ActaPractica y AlumnoActaPractica;
* cambio de Acta → AlumnoActaTraslado cuando se represente el hecho funcional;
* movimiento económico → revisar frente a ObligacionEconomica, Pago o ApunteContable según corresponda;
* causante económico genérico → ApunteCausante cuando represente dicha relación;
* Centro como puerto base → revisar frente a Centro de referencia y BuqueBase;
* fecha específica como atributo funcional → revisar frente a Fecha y Tipo;
* Grupo o Subgrupo como clasificación general → Tipo;
* `Matricula` como concepto independiente → `AlumnoActa` cuando represente la participación de un Alumno en un Acta;
* Alumno como participación concreta → distinguir `Alumno` de `AlumnoActa`;
* y demás términos que hayan quedado sustituidos por conceptos consolidados.

La sustitución no deberá realizarse mecánicamente cuando el término antiguo tenga un significado diferente en el contexto concreto.

### 25.3. Decisión conceptual frente a representación técnica

Cuando `DOM-000` establezca una relación o concepto como decisión conceptual cerrada, los documentos posteriores deberán respetar dicha decisión.

Los detalles técnicos podrán evolucionar cuando su modificación no altere el significado funcional consolidado.

Podrán evolucionar, según corresponda:

* multiplicidades técnicas;
* claves;
* tablas;
* asociaciones ORM;
* índices;
* restricciones;
* estrategias de persistencia;
* y demás detalles de implementación.

Sin embargo, una decisión técnica ya consolidada en una fuente responsable no deberá tratarse como inexistente únicamente porque `DOM-000` sea un documento conceptual.

Actualmente, la persistencia transversal de Fecha mediante referencia polimórfica constituye una decisión técnica vigente regulada por `NOM-003`.

Para otros conceptos transversales como:

* Direccion;
* Email;
* Telefono;
* Documento;
* Auditoria;
* Notificacion;
* EventoCalendario;
* ApunteCausante;

la representación técnica deberá seguir la fuente de diseño responsable y podrá permanecer abierta mientras dicha fuente no haya adoptado una solución.

En ningún caso deberá volver a cuestionarse la necesidad conceptual de una relación transversal únicamente para decidir su representación técnica.

### 25.4. Trazabilidad de decisiones nuevas

Cuando durante la revisión de un documento dependiente se descubra una nueva necesidad del dominio que no se encuentre contemplada en DOM-000 deberá:

1. analizarse primero su significado funcional;
2. comprobarse que no se encuentra ya representada mediante otro concepto;
3. incorporarse o corregirse DOM-000 cuando resulte necesario;
4. propagarse posteriormente la decisión al resto de documentos afectados.

No deberán incorporarse silenciosamente conceptos nuevos únicamente en documentos técnicos o de implementación sin comprobar previamente su impacto sobre el dominio.

### 25.5. DOM-000 como mapa y no como duplicación

DOM-000 deberá actuar como mapa conceptual general.

No deberá duplicar innecesariamente el detalle que corresponda a:

* DOM-001;
* DOM-002;
* DOM-003;
* requisitos;
* procesos;
* casos de uso;
* arquitectura;
* diseño;
* o implementación.

Su responsabilidad será conservar:

* los conceptos fundamentales;
* sus responsabilidades generales;
* las decisiones conceptuales principales;
* las relaciones transversales;
* los principios de evolución;
* y la frontera entre dominio y diseño técnico.

El detalle deberá mantenerse en el documento al que funcionalmente corresponda.

Cuando `DOM-001`, `DOM-002` o `DOM-003` contengan una definición, regla o cardinalidad más precisa dentro de su responsabilidad, `DOM-000` deberá limitarse a mantener la visión general necesaria y evitar repetir innecesariamente dicho detalle.

---
