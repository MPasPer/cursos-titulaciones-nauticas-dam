# ARQ-000 — Marco de documentación y gobierno de la arquitectura

| Campo                       | Valor                                                                                                                               |
|-----------------------------|-------------------------------------------------------------------------------------------------------------------------------------|
| **Documento**               | Marco de documentación y gobierno de la arquitectura                                                                                |
| **Identificador**           | `ARQ-000`                                                                                                                           |
| **Versión**                 | 1.2 |
| **Estado**                  | En revisión                                                                                                                         |
| **Autor**                   | Miguel Angel Pastora Pereila                                                                                                        |
| **Fecha de creación**       | 2026-08-07                                                                                                                          |
| **Última revisión**         | 2026-11-16 |
| **Descripción**             | Define el marco común para organizar, identificar, relacionar, mantener y evolucionar la documentación arquitectónica del proyecto. |
| **Documentos relacionados** | [Proyecto](../../README.md) · [Documentación del proyecto](../README.md) · [Gobierno documental](README.md)                         |
| **Dependencias**            | —                                                                                                                                   |
| **Palabras clave**          | arquitectura, gobierno, documentación, trazabilidad, estándares, proyecto vivo                                                      |

---

## Índice

1. [Propósito del documento](#1-propósito-del-documento)
2. [Principios de documentación del proyecto](#2-principios-de-documentación-del-proyecto)
3. [Ámbito documental](#3-ámbito-documental)
4. [Organización jerárquica de la documentación](#4-organización-jerárquica-de-la-documentación)
5. [Tipos y familias documentales](#5-tipos-y-familias-documentales)
6. [Identificación de documentos](#6-identificación-de-documentos)
7. [Cabecera estándar](#7-cabecera-estándar)
8. [Estados y ciclo de vida documental](#8-estados-y-ciclo-de-vida-documental)
9. [Versionado y evolución](#9-versionado-y-evolución)
10. [Referencias y enlaces](#10-referencias-y-enlaces)
11. [Trazabilidad](#11-trazabilidad)
12. [Clasificación de variabilidad](#12-clasificación-de-variabilidad)
13. [Proyecto base e implantaciones](#13-proyecto-base-e-implantaciones)
14. [Configuración](#14-configuración)
15. [Extensibilidad](#15-extensibilidad)
16. [Interoperabilidad](#16-interoperabilidad)
17. [Normativa y fuentes externas](#17-normativa-y-fuentes-externas)
18. [Decisiones arquitectónicas — ADR](#18-decisiones-arquitectónicas--adr)
19. [Relación entre documentación y nomenclatura](#19-relación-entre-documentación-y-nomenclatura)
20. [Formato y publicación](#20-formato-y-publicación)
21. [Mantenimiento y calidad documental](#21-mantenimiento-y-calidad-documental)
22. [Referencias relacionadas](#22-referencias-relacionadas)

## 1. Propósito del documento

`ARQ-000 — Marco de documentación y gobierno de la arquitectura` establece el marco común utilizado para organizar, relacionar, mantener y hacer evolucionar la documentación arquitectónica del proyecto.

Su finalidad es proporcionar unas reglas generales que permitan que la documentación crezca de forma coherente junto con el proyecto, manteniendo responsabilidades claras entre documentos y evitando que la incorporación progresiva de nuevos ámbitos, tecnologías, implantaciones o colaboradores provoque pérdida de organización, duplicidad de información o dificultad para determinar qué documentación se encuentra vigente.

Este documento actúa como referencia de gobierno documental para la arquitectura y establece los principios comunes sobre los que se apoyan las diferentes áreas y familias documentales.

Las reglas especializadas deberán mantenerse en los documentos específicamente responsables de ellas.

En particular, las convenciones de nomenclatura se encuentran gobernadas por la familia documental `NOM`, por lo que `ARQ-000` deberá referenciarlas cuando corresponda sin reproducir innecesariamente sus reglas.

El marco definido en este documento deberá permitir que la documentación pueda evolucionar desde la fase actual de análisis y diseño hasta las posteriores fases de implementación, pruebas, despliegue y mantenimiento, conservando la trazabilidad entre los diferentes niveles del proyecto.

### 1.1. Objetivo

El objetivo principal de `ARQ-000` es establecer un marco documental común que permita mantener la arquitectura del proyecto de forma:

* comprensible;
* organizada;
* coherente;
* localizable;
* trazable;
* extensible;
* mantenible;
* y adaptable a la evolución futura del sistema.

Para alcanzar este objetivo, el documento establece criterios generales relativos a:

* organización jerárquica de la documentación;
* responsabilidades de las diferentes áreas documentales;
* tipos y familias de documentos;
* identificación documental;
* utilización de una cabecera estándar;
* estados y ciclo de vida;
* versionado y evolución;
* referencias y enlaces;
* trazabilidad;
* clasificación de la variabilidad;
* separación entre proyecto base e implantaciones particulares;
* configuración y extensibilidad;
* tratamiento de normativa y fuentes externas;
* interoperabilidad;
* documentación de decisiones relevantes;
* relación con las normas de nomenclatura;
* formato y publicación;
* mantenimiento;
* y calidad documental.

`ARQ-000` deberá servir también como punto de referencia para decidir dónde debe documentarse una nueva necesidad cuando esta aparezca durante la evolución del proyecto.

Cuando un nuevo elemento no encaje claramente en la estructura existente, deberá valorarse primero si:

* pertenece a una responsabilidad documental ya existente;
* requiere ampliar un documento existente;
* justifica la creación de un nuevo documento;
* necesita una nueva familia documental;
* requiere una nueva rama o subrama;
* o representa una decisión suficientemente relevante para conservar su razonamiento de forma independiente.

El objetivo no es establecer una estructura documental rígida e inmutable, sino disponer de unas reglas suficientemente estables para que dicha estructura pueda evolucionar de forma controlada.

### 1.2. Ámbito de aplicación

Las disposiciones de `ARQ-000` son aplicables con carácter general a la documentación arquitectónica del proyecto y a los documentos que dependan de ella.

Su ámbito comprende la documentación relacionada con:

* Arquitectura Funcional;
* dominio;
* requisitos funcionales;
* requisitos no funcionales;
* reglas de negocio;
* actores;
* procesos;
* casos de uso;
* configuración;
* extensibilidad;
* interoperabilidad;
* normativa;
* decisiones;
* arquitectura y diseño técnico;
* base de datos;
* backend;
* aplicaciones cliente;
* pruebas;
* despliegue;
* y demás ámbitos que se incorporen posteriormente al proyecto.

Las reglas generales establecidas por `ARQ-000` deberán aplicarse también a nuevas ramas documentales cuando estas se creen, salvo que exista una norma especializada que establezca un tratamiento diferente.

Cuando exista una norma especializada, ambas deberán interpretarse según sus respectivas responsabilidades.

`ARQ-000` establecerá el marco general.

La norma especializada desarrollará las reglas concretas de su ámbito.

Por ejemplo, las convenciones específicas sobre:

* nomenclatura general;
* nomenclatura documental;
* diseño y UML;
* base de datos;
* y materialización del modelo UML mediante Visual Paradigm;

se encuentran desarrolladas respectivamente en:

* [NOM-000 — Nomenclatura general del proyecto](../01-nomenclatura/NOM-000-Nomenclatura-General.md)
* [NOM-001 — Nomenclatura documental](../01-nomenclatura/NOM-001-Nomenclatura-Documental.md)
* [NOM-002 — Nomenclatura de diseño y UML](../01-nomenclatura/NOM-002-Nomenclatura-de-Diseno-y-UML.md)
* [NOM-003 — Nomenclatura de base de datos](../01-nomenclatura/NOM-003-Nomenclatura-de-Base-de-Datos.md)
* NOM-004 — Implementación del modelo UML en Visual Paradigm

La existencia de una norma especializada no elimina la aplicación de los principios generales establecidos por este documento cuando ambos ámbitos sean compatibles.

El marco será aplicable tanto al proyecto base como, cuando corresponda, a la documentación de implantaciones particulares.

Las particularidades de una implantación deberán mantenerse diferenciadas del conocimiento común del proyecto para evitar que necesidades locales se conviertan accidentalmente en reglas generales.

El ámbito de `ARQ-000` no queda limitado a la estructura documental existente en el momento de su redacción.

Las nuevas áreas, familias, documentos y artefactos que aparezcan durante la evolución del proyecto deberán integrarse siguiendo los mismos principios generales o justificar expresamente las excepciones que resulten necesarias.

### 1.3. Contenido fuera del alcance de ARQ-000

`ARQ-000` define el gobierno general de la documentación, pero no pretende contener el desarrollo completo de cada una de las materias que organiza.

Quedan fuera de su alcance como contenido detallado:

* la definición completa del dominio;
* el catálogo concreto de requisitos;
* las reglas de negocio específicas;
* la descripción detallada de actores;
* los procesos concretos;
* los casos de uso particulares;
* la configuración funcional concreta;
* los puntos de extensión específicos;
* los contratos de interoperabilidad concretos;
* el contenido completo de la normativa aplicable;
* las decisiones arquitectónicas particulares;
* el diseño UML detallado;
* el modelo de datos concreto;
* la arquitectura específica del backend;
* el diseño particular de las aplicaciones cliente;
* la implementación;
* los planes y resultados concretos de pruebas;
* y los procedimientos específicos de despliegue y operación.

Estos contenidos deberán mantenerse en las ramas y documentos responsables de cada ámbito.

Tampoco corresponde a `ARQ-000` definir de forma duplicada las convenciones cuya fuente principal se encuentre en una norma especializada.

En particular, las reglas concretas de nomenclatura deberán mantenerse en los documentos `NOM-*` correspondientes.

`ARQ-000` podrá:

* identificar su existencia;
* establecer su función dentro del gobierno documental;
* determinar cuándo deben utilizarse;
* relacionarlas con otras áreas;
* y establecer principios generales que deban respetar;

pero no deberá reproducir íntegramente sus convenciones.

Del mismo modo, este documento no deberá utilizarse como registro acumulativo de todas las decisiones adoptadas durante el proyecto.

Las decisiones que requieran conservar de forma independiente:

* contexto;
* alternativas;
* justificación;
* consecuencias;
* o razones para sustituir una decisión anterior;

deberán documentarse mediante el mecanismo establecido para las decisiones relevantes.

El historial de modificaciones ordinarias del propio documento tampoco forma parte de su contenido funcional.

El sistema de control de versiones conservará el historial técnico de cambios, mientras que la versión y estado documental permitirán conocer el grado de consolidación de la documentación vigente.

Finalmente, `ARQ-000` no pretende anticipar todas las estructuras que el proyecto pueda necesitar en el futuro.

Cuando aparezcan nuevas necesidades documentales, deberán evaluarse conforme a los principios establecidos en este marco y añadirse únicamente cuando aporten una responsabilidad o utilidad real.

---

## 2. Principios de documentación del proyecto

La documentación constituye una parte integrante del proyecto y debe permitir comprender no solo el sistema resultante, sino también los conceptos, requisitos, reglas, relaciones y decisiones relevantes que justifican su construcción.

El objetivo documental no es generar la mayor cantidad posible de información, sino disponer de una **base de conocimiento suficiente, coherente, localizable, trazable y mantenible** que pueda ser utilizada tanto durante el desarrollo como durante la evolución futura del proyecto.

Estos principios son aplicables con carácter general a la documentación del proyecto. Los apartados posteriores de este documento desarrollan los mecanismos concretos utilizados para aplicarlos.

### 2.1. La documentación como parte del proyecto

La documentación deberá considerarse un componente del proyecto y no un elemento auxiliar que se genere únicamente al finalizar el desarrollo.

Deberá evolucionar conjuntamente con el análisis, diseño, implementación, pruebas y mantenimiento, de forma que permita conocer el estado y fundamento del sistema en cada fase suficientemente consolidada.

La documentación deberá servir, entre otros objetivos, para:

* comprender el propósito y alcance del sistema;
* conocer los conceptos que forman parte de su dominio;
* identificar los requisitos y reglas que condicionan su funcionamiento;
* comprender los procesos y actores implicados;
* conocer qué elementos son comunes, configurables, extensibles, locales o condicionados externamente;
* relacionar las necesidades funcionales con su posterior diseño e implementación;
* conocer las decisiones relevantes y su justificación cuando resulte necesario;
* facilitar la revisión y mantenimiento del sistema;
* facilitar la incorporación de nuevos desarrolladores y colaboradores;
* y permitir que otras organizaciones puedan estudiar, adaptar o ampliar el proyecto.

La documentación deberá mantenerse dentro del repositorio o relacionada de forma inequívoca con él cuando la naturaleza del artefacto requiera una ubicación diferente.

### 2.2. Proyecto vivo

El proyecto se considera un **proyecto vivo**, susceptible de evolucionar durante su desarrollo y durante toda su vida útil.

La aparición de nuevos requisitos, cambios normativos, necesidades de otras organizaciones, nuevas tecnologías, errores detectados, mejoras funcionales o nuevas formas de utilización puede hacer necesario revisar documentación previamente elaborada.

Mientras un documento no haya alcanzado su primera consolidación y se encuentre En elaboración o En revisión, podrá modificarse para mantener una representación coherente del conocimiento actual y realizar las comprobaciones necesarias para su consolidación.

No será necesario generar un registro documental independiente para cada corrección, aclaración o modificación ordinaria realizada durante estas fases.

Cuando una decisión ya consolidada sea sustituida y resulte importante conservar el conocimiento de su contexto, alternativas o justificación, deberá utilizarse el mecanismo de documentación de decisiones definido por el proyecto.

La evolución documental deberá buscar que la documentación vigente describa correctamente el proyecto en su estado actual, evitando conservar contradicciones únicamente por mantener el historial de modificaciones.

El historial técnico de cambios podrá conservarse mediante el sistema de control de versiones, mientras que la documentación específica de decisiones conservará el razonamiento cuando este tenga valor para el futuro.

### 2.2.1. Denominación genérica del sistema

La documentación activa utilizará `Sistema` como denominación genérica de la solución software objeto del proyecto cuando sea necesario referirse a ella como un todo.

La organización que motivó originalmente el proyecto y el contexto académico de su desarrollo forman parte de su contexto de origen, pero no deberán utilizarse como denominación canónica del producto ni incorporarse innecesariamente a reglas, requisitos, procesos, casos de uso, modelos o decisiones que deban permanecer reutilizables por otras organizaciones.

Por tanto:

* `Sistema` identifica la solución software cuya frontera funcional, diseño e implementación se documentan;
* las organizaciones concretas deberán representarse mediante los conceptos del dominio que correspondan, como `Empresa`, `Centro`, organismo competente u otros conceptos específicos;
* las referencias al contexto académico deberán mantenerse en la documentación académica o histórica cuando resulten necesarias;
* y los nombres históricos de archivos o fuentes podrán conservarse cuando su modificación perjudique la trazabilidad, sin que ello convierta dichas denominaciones en términos funcionales canónicos.

La utilización de `Sistema` no implica la existencia de un actor UML denominado `Sistema`. En casos de uso, procesos y demás documentación funcional podrá utilizarse para expresar responsabilidades o respuestas de la solución frente a agentes externos, pero nunca como actor que interactúa consigo mismo.

Esta regla deberá aplicarse también a nueva documentación para evitar que el modelo funcional quede acoplado a una organización, implantación o contexto académico concreto.

### 2.3. Documentación ligera pero suficiente

La documentación deberá ser suficientemente amplia para permitir comprender, mantener, revisar, adaptar y ampliar el proyecto, pero deberá evitar procedimientos, documentos o estructuras que no aporten valor real.

El concepto de documentación ligera no implica documentación mínima.

Se buscará el equilibrio entre:

* disponer de información suficiente;
* evitar repeticiones;
* facilitar la navegación;
* mantener documentos con responsabilidades claras;
* reducir el mantenimiento innecesario;
* y permitir ampliar la estructura cuando el crecimiento del proyecto lo justifique.

No se crearán documentos, carpetas, clasificaciones o procedimientos únicamente porque puedan ser necesarios en el futuro.

Se crearán cuando exista una necesidad real o cuando resulte razonablemente necesario preparar una estructura para información que ya se encuentra en desarrollo.

La complejidad documental deberá ser proporcional a la complejidad del conocimiento que necesita representar.

### 2.4. Fuente única de referencia

Siempre que sea posible, una regla, definición, convención o decisión vigente deberá disponer de una **fuente principal de referencia**.

Los demás documentos deberán enlazar o referenciar dicha fuente en lugar de mantener copias independientes de la misma información.

Este principio será especialmente importante para elementos utilizados de forma transversal, entre ellos:

* nomenclaturas;
* definiciones del dominio;
* reglas de negocio;
* requisitos;
* normativa;
* decisiones;
* configuraciones;
* formatos externos;
* y convenciones documentales.

Una referencia podrá incluir una explicación contextual cuando sea necesaria para comprender el documento que la utiliza, pero no deberá reproducir innecesariamente la totalidad de la información original.

La fuente única de referencia pretende reducir:

* inconsistencias;
* contradicciones;
* documentación desactualizada;
* mantenimiento duplicado;
* y dificultad para determinar qué información se encuentra vigente.

Cuando existan varias fuentes legítimas para un mismo conocimiento, deberán identificarse sus responsabilidades y relaciones de forma explícita.

### 2.5. Separación entre conocimiento funcional, diseño e implementación

La documentación deberá mantener diferenciados, siempre que resulte posible, los siguientes niveles:

1. **Conocimiento funcional**, que describe el dominio, necesidades, reglas, procesos y comportamiento esperado.
2. **Diseño**, que describe cómo se estructura una solución para satisfacer ese conocimiento.
3. **Implementación**, que materializa el diseño mediante tecnologías concretas.

Esta separación permite que una necesidad funcional pueda permanecer válida aunque cambie su representación técnica.

Por ejemplo, la existencia de un concepto en el dominio no implica necesariamente que deba existir una clase, tabla, pantalla o endpoint con correspondencia directa.

De igual forma, un requisito que establezca la necesidad de funcionamiento sin conectividad no determina por sí mismo:

* el motor de almacenamiento local;
* la estructura física de los datos;
* el protocolo de sincronización;
* ni la tecnología utilizada para resolverlo.

Estas decisiones corresponderán a fases posteriores de diseño y arquitectura técnica.

Los documentos podrán relacionar los distintos niveles mediante referencias y trazabilidad, pero deberán evitar introducir prematuramente decisiones técnicas dentro de definiciones que deban permanecer independientes de la tecnología.

### 2.6. Evitar duplicidades

La documentación deberá evitar la repetición innecesaria de información.

Cuando un concepto ya esté definido en un documento de referencia, los documentos relacionados deberán utilizar:

* su identificador;
* un enlace;
* una referencia;
* o una explicación contextual limitada;

en lugar de mantener una segunda definición completa.

La duplicación solo será aceptable cuando exista una razón clara, por ejemplo:

* necesidad de ofrecer contexto mínimo para comprender un documento de forma independiente;
* generación de documentación destinada a un entorno que no pueda acceder a la fuente original;
* conservación controlada de una fuente externa;
* o requisitos específicos de publicación.

Cuando exista duplicación justificada deberá quedar claro cuál es la fuente principal que debe mantenerse.

Este principio se aplicará también a los archivos `README.md`.

Los README actuarán principalmente como documentos de orientación, índice y navegación. No deberán convertirse en copias resumidas de toda la documentación contenida en sus ramas cuando esa información ya pueda consultarse directamente mediante referencias.

### 2.7. Crecimiento documental por necesidad

La estructura documental deberá poder crecer junto con el proyecto sin exigir que toda su organización futura sea conocida desde el principio.

Las ramas principales podrán contener documentos directamente mientras su volumen permita localizarlos y mantenerlos con facilidad.

Cuando el número de documentos, su diversidad o la aparición de áreas conceptualmente diferenciadas lo justifique, podrán crearse nuevas subcarpetas o subdivisiones.

La creación de una nueva subdivisión deberá responder al menos a uno de los siguientes objetivos:

* mejorar la localización de la información;
* separar responsabilidades claramente diferenciadas;
* evitar una concentración excesiva de documentos;
* representar una división funcional o documental estable;
* o facilitar el mantenimiento y navegación de la documentación.

No será necesario crear un `README.md` en cada subcarpeta.

Los README se utilizarán en los niveles donde aporten una función real de orientación o navegación y deberán permitir acceder mediante enlaces a los documentos relevantes de la rama que representan.

La reorganización física de los documentos no deberá alterar innecesariamente su identidad documental. Cuando un documento disponga de un identificador estable, dicho identificador deberá mantenerse aunque cambie su ubicación, salvo que exista una razón expresa para sustituir el propio documento.

---

## 3. Ámbito documental

La documentación del proyecto abarca distintas áreas de conocimiento que representan fases, responsabilidades y niveles de abstracción diferentes.

Estas áreas deben mantenerse relacionadas, pero evitando mezclar en un mismo documento información funcional, decisiones de diseño, detalles de implementación y documentación operativa cuando puedan mantenerse correctamente separadas.

La división documental no implica que las áreas sean independientes. El proyecto debe permitir recorrer las relaciones existentes desde una necesidad funcional hasta los elementos que finalmente la implementan y validan.

La organización física concreta del repositorio y sus ramas se desarrolla en los apartados posteriores de este documento y en los `README.md` correspondientes.

### 3.1. Arquitectura funcional

La Arquitectura Funcional describe el sistema con independencia, siempre que sea posible, de las tecnologías utilizadas posteriormente para implementarlo.

Su responsabilidad comprende, entre otros aspectos:

* visión y alcance del producto;
* conceptos del dominio;
* requisitos funcionales y no funcionales;
* reglas de negocio;
* actores;
* procesos;
* casos de uso;
* capacidades configurables;
* mecanismos de extensibilidad;
* necesidades de interoperabilidad;
* condicionantes normativos;
* y decisiones funcionales o arquitectónicas relevantes.

La Arquitectura Funcional deberá constituir una referencia para las posteriores fases de diseño e implementación.

Su contenido deberá permitir comprender qué necesita resolver el sistema y bajo qué condiciones antes de decidir cómo se materializa técnicamente.

La documentación funcional se distribuye entre las ramas responsables situadas en `documentacion/`.

El punto general de navegación de dicha documentación se mantiene en [Documentación del proyecto](../README.md).

No existe obligación de concentrar toda la Arquitectura Funcional en una única rama física. Sus diferentes responsabilidades podrán mantenerse en dominio, requisitos, procesos, casos de uso, decisiones u otras ramas según corresponda.

Las particularidades correspondientes exclusivamente a una implantación deberán mantenerse separadas del conocimiento común del proyecto.

### 3.2. Arquitectura y diseño técnico

La arquitectura y el diseño técnico transforman las necesidades definidas funcionalmente en estructuras y soluciones susceptibles de ser implementadas mediante tecnologías concretas.

Este ámbito podrá incluir, entre otros elementos:

* arquitectura técnica;
* diseño orientado a objetos;
* diagramas UML;
* modelos de clases;
* relaciones;
* diagramas de secuencia;
* diagramas de componentes;
* modelos de datos;
* contratos técnicos;
* patrones de diseño;
* distribución de responsabilidades;
* y decisiones técnicas.

Las herramientas utilizadas para representar estos artefactos, como Visual Paradigm, no constituyen por sí mismas la arquitectura del sistema.

Los modelos creados con dichas herramientas deberán representar decisiones derivadas del análisis y diseño y mantener, cuando resulte necesario, relación con los documentos funcionales que las originan.

Un cambio en el diseño técnico no deberá obligar a modificar documentación funcional cuando la necesidad funcional permanezca inalterada.

Del mismo modo, un cambio funcional deberá permitir identificar qué elementos de diseño pueden resultar afectados.

### 3.3. Base de datos

La documentación de base de datos describe la persistencia y organización física o lógica de la información necesaria para implementar el sistema.

Podrá incluir, entre otros aspectos:

* modelo relacional;
* tablas;
* columnas;
* claves primarias;
* claves foráneas;
* restricciones;
* índices;
* reglas de integridad;
* estrategias de almacenamiento;
* auditoría física;
* archivado;
* particionamiento;
* migraciones;
* procedimientos de mantenimiento;
* y decisiones específicas del motor de base de datos.

La existencia de una entidad o concepto funcional no implica necesariamente una correspondencia directa con una tabla.

Las decisiones relativas a almacenamiento, optimización o particionamiento deberán justificarse a partir de necesidades funcionales, operativas o técnicas cuando corresponda.

En particular, las estrategias destinadas a gestionar grandes volúmenes históricos o distribuir información por periodos deberán mantenerse diferenciadas de los requisitos funcionales que puedan motivarlas.

Por ejemplo, la necesidad de disponer de una cantidad limitada de información en un dispositivo móvil para trabajar sin conectividad constituye una necesidad del sistema; el particionamiento anual, archivado, selección de subconjuntos de datos u otras estrategias constituyen posibles mecanismos de diseño para satisfacer necesidades relacionadas, pero no deben considerarse automáticamente equivalentes.

### 3.4. Backend

La documentación del backend describe la implementación de los servicios y lógica del lado servidor.

Podrá incluir:

* organización de la aplicación;
* módulos;
* servicios;
* modelos;
* controladores;
* validaciones;
* autorización;
* persistencia;
* interfaces;
* APIs;
* integración con servicios externos;
* procesos internos;
* tareas programadas;
* tratamiento de errores;
* y configuración técnica.

Las reglas de negocio no deberán tener como fuente principal la documentación del backend.

Cuando una regla funcional se implemente en el backend, la implementación deberá poder relacionarse con la regla o requisito que la origina.

De esta forma, la sustitución futura de la tecnología utilizada para el backend no deberá provocar la pérdida del conocimiento funcional del sistema.

### 3.5. Aplicaciones cliente

Las aplicaciones cliente materializan las funcionalidades destinadas a la interacción con usuarios u otros entornos de ejecución.

Podrán existir diferentes clientes con responsabilidades y capacidades distintas, entre ellos:

* aplicaciones web;
* aplicaciones móviles;
* herramientas administrativas;
* u otros clientes futuros.

La documentación específica de cada cliente podrá incluir:

* navegación;
* interfaces;
* presentación de información;
* interacción con usuarios;
* gestión de estado;
* validaciones de interfaz;
* almacenamiento local;
* comunicación con el backend;
* funcionamiento con conectividad limitada;
* sincronización;
* y comportamiento específico de la plataforma.

Las aplicaciones cliente no deberán convertirse en la fuente principal de las reglas funcionales comunes.

Cuando una capacidad deba existir en varios clientes, su necesidad deberá documentarse en el nivel funcional correspondiente y cada cliente describirá cómo la materializa.

En el caso de aplicaciones móviles deberá contemplarse, cuando corresponda, la posibilidad de trabajar temporalmente sin cobertura.

La arquitectura deberá permitir determinar:

* qué información necesita estar disponible localmente;
* qué volumen de información resulta necesario;
* qué operaciones pueden realizarse sin conexión;
* qué información puede modificarse localmente;
* y qué debe ocurrir cuando se recupere la conectividad.

Las estrategias técnicas concretas de almacenamiento y sincronización se definirán en las fases de diseño correspondientes.

### 3.6. Pruebas

La documentación de pruebas permite verificar que los elementos implementados satisfacen las necesidades y restricciones definidas por el proyecto.

Podrá incluir diferentes niveles y tipos de prueba, entre ellos:

* pruebas unitarias;
* pruebas de integración;
* pruebas funcionales;
* pruebas de aceptación;
* pruebas de interoperabilidad;
* pruebas de sincronización;
* pruebas de seguridad;
* pruebas de rendimiento;
* y otras pruebas necesarias según la naturaleza del sistema.

Siempre que resulte razonable, las pruebas deberán mantener trazabilidad con los requisitos, reglas, procesos, casos de uso o decisiones que validan.

La documentación de pruebas no sustituye la definición del comportamiento esperado.

Su función es establecer y conservar los mecanismos mediante los que se comprueba que dicho comportamiento ha sido satisfecho.

### 3.7. Despliegue

La documentación de despliegue describe los procedimientos y condiciones necesarios para instalar, configurar, actualizar, ejecutar y mantener las distintas partes implementadas del sistema.

Podrá incluir:

* requisitos de infraestructura;
* entornos;
* configuración técnica;
* instalación;
* actualización;
* copias de seguridad;
* restauración;
* publicación de aplicaciones;
* servicios necesarios;
* monitorización;
* y procedimientos operativos.

Las configuraciones técnicas de despliegue deberán mantenerse diferenciadas de las configuraciones funcionales del producto.

Por ejemplo, elegir si una implantación utiliza una determinada capacidad funcional pertenece a la configuración funcional, mientras que las credenciales, rutas, servidores o parámetros necesarios para ejecutar técnicamente esa capacidad pertenecen al ámbito de despliegue o implementación correspondiente.

### 3.8. Documentación externa y oficial

El proyecto podrá necesitar conservar o referenciar documentación cuya autoría y control correspondan a organismos, administraciones, proveedores u otras fuentes externas.

Entre estas fuentes podrán encontrarse:

* legislación;
* publicaciones oficiales;
* resoluciones;
* convocatorias;
* instrucciones;
* formularios;
* plantillas;
* especificaciones;
* formatos de intercambio;
* documentación de APIs externas;
* y otras fuentes necesarias para comprender o implementar determinados requisitos.

La documentación externa deberá mantenerse diferenciada de la documentación elaborada por el proyecto.

Cuando se conserve una copia local de una fuente externa, deberá ser posible identificar su procedencia y, cuando resulte necesario, su fecha, versión o vigencia.

La documentación del proyecto podrá interpretar las consecuencias funcionales de estas fuentes, pero deberá diferenciar claramente:

* el contenido de la fuente original;
* la interpretación realizada;
* y los requisitos, reglas o decisiones derivados de ella.

Una copia local de una fuente externa no deberá presentarse como documentación propia del proyecto.

### 3.9. Relaciones entre áreas documentales

Las áreas documentales forman parte de un mismo sistema de conocimiento y deberán poder relacionarse mediante identificadores, referencias y enlaces.

De forma general, el flujo de conocimiento podrá recorrer relaciones como:

1. Una necesidad, objetivo o condicionante se identifica en la Arquitectura Funcional.
2. Se concreta mediante conceptos de dominio, requisitos, reglas, procesos o casos de uso.
3. Cuando existe un condicionante externo, se mantiene la relación con su fuente normativa u oficial.
4. El diseño técnico determina cómo satisfacer las necesidades documentadas.
5. La base de datos, backend y aplicaciones cliente materializan las partes correspondientes del diseño.
6. El despliegue establece cómo poner en funcionamiento los elementos implementados.
7. Las pruebas permiten comprobar que el resultado satisface las necesidades originales.
8. Las decisiones relevantes conservan el razonamiento necesario para comprender elecciones que afecten a cualquiera de estos niveles.

Estas relaciones no deberán interpretarse como una secuencia rígida.

El desarrollo del proyecto podrá requerir iteraciones en las que una decisión técnica revele una necesidad de aclaración funcional, una prueba descubra una contradicción o una modificación normativa obligue a revisar requisitos previamente definidos.

Cuando esto ocurra, deberá actualizarse la fuente documental correspondiente y revisarse la trazabilidad con los elementos afectados.

El objetivo es mantener un conjunto documental coherente en el que sea posible comprender tanto el sistema desde una perspectiva global como las relaciones entre sus distintas fases y artefactos.

---

## 4. Organización jerárquica de la documentación

La documentación del proyecto se organizará jerárquicamente para facilitar su localización, navegación, mantenimiento y crecimiento progresivo.

La estructura física deberá reflejar responsabilidades documentales comprensibles sin intentar reproducir necesariamente la estructura funcional, el modelo de dominio o la arquitectura técnica del sistema.

Como principio general se utilizarán los siguientes niveles:

1. **Repositorio**, como contenedor global del proyecto.
2. **Áreas**, correspondientes a grandes ámbitos de trabajo o conocimiento.
3. **Ramas documentales**, destinadas a agrupar documentación con una responsabilidad común.
4. **Subramas**, utilizadas cuando el volumen o la naturaleza del contenido justifiquen una división adicional.
5. **Documentos y artefactos**, que contienen el conocimiento o representación concreta.

La profundidad de esta estructura deberá mantenerse tan reducida como resulte razonablemente posible.

No deberán crearse niveles jerárquicos que no aporten una mejora real en la organización o localización de la información.

### 4.1. Repositorio

El repositorio constituye la unidad principal que agrupa los diferentes elementos necesarios para desarrollar, documentar, probar, desplegar y mantener el proyecto.

En él podrán coexistir áreas destinadas, entre otras funciones, a:

* documentación;
* diseño;
* datos y persistencia;
* backend;
* aplicaciones cliente;
* pruebas;
* despliegue;
* recursos;
* herramientas y scripts;
* fuentes externas;
* y otros elementos que puedan incorporarse durante la evolución del proyecto.

La organización del repositorio deberá permitir obtener una visión global del proyecto sin obligar a conocer previamente sus detalles internos.

El `README.md` situado en la raíz actuará como principal punto de entrada y deberá permitir identificar las áreas relevantes y acceder a ellas.

Las ramas internas deberán complementar esta visión general mediante su propia documentación cuando resulte necesario.

### 4.2. Áreas y ramas documentales

Las áreas representan divisiones principales del proyecto con responsabilidades diferenciadas.

Dentro de un área podrán existir ramas documentales destinadas a separar conjuntos de conocimiento suficientemente independientes.

La organización documental de alto nivel será:

    documentacion/
    ├── 00-gobierno/
    ├── 01-nomenclatura/
    ├── 01-normativa/
    ├── 02-dominio/
    ├── 03-requisitos/
    ├── 04-procesos/
    ├── 05-casos-uso/
    ├── 06-arquitectura/
    ├── 07-diseno/
    ├── 08-datos/
    ├── 09-pruebas/
    └── 10-tfg/

El archivo de trabajo y los históricos se conservan fuera de este proyecto de entrega. Los apartados sobre conservación histórica establecen criterios de mantenimiento y no implican incluir aquí el archivo interno acumulado.

Estas ramas representan ámbitos principales de organización física y no deberán interpretarse automáticamente como familias documentales.

La familia documental de un documento expresa su naturaleza y responsabilidad.

La ubicación física expresa principalmente dónde debe mantenerse y localizarse.

Por tanto, una rama podrá contener documentos pertenecientes a diferentes familias cuando su responsabilidad lo justifique.

No deberá crearse una rama únicamente para reflejar:

* una clase;
* una tabla;
* una tecnología;
* un término aislado;
* o una posible necesidad futura;

salvo que alguno de estos elementos llegue a constituir por sí mismo un área documental suficientemente amplia y estable.

Cada rama podrá evolucionar de forma independiente en cuanto a su estructura interna, manteniendo las reglas generales de gobierno establecidas para el proyecto.

### 4.3. Subramas

Una rama podrá dividirse en subramas cuando resulte necesario organizar mejor su contenido.

La creación de subramas deberá estar justificada por alguno de los siguientes motivos:

* existencia de un número elevado de documentos;
* aparición de grupos claramente diferenciados;
* necesidad de separar responsabilidades;
* mejora significativa de la navegación;
* existencia de familias documentales con suficiente entidad;
* o necesidad de mantener separados determinados ámbitos funcionales o técnicos.

No será obligatorio que todas las ramas tengan la misma estructura interna.

Tampoco será necesario crear anticipadamente todas las subramas que puedan llegar a utilizarse en el futuro.

Por ejemplo, una rama podrá comenzar conteniendo directamente varios documentos y dividirse posteriormente cuando su crecimiento lo justifique.

La reorganización física deberá realizarse procurando mantener los identificadores documentales y actualizando los enlaces afectados.

La ubicación física organiza el contenido, pero no deberá constituir por sí sola la identidad de un documento.

### 4.4. Documentos

Los documentos constituyen unidades identificables de conocimiento dentro del proyecto.

Cada documento deberá tener una responsabilidad suficientemente clara para permitir determinar:

* qué información contiene;
* para qué se utiliza;
* dónde debe mantenerse;
* y con qué otros elementos se relaciona.

Siempre que corresponda, los documentos utilizarán un identificador estable independiente de su ubicación física.

La granularidad de los documentos deberá buscar un equilibrio entre dos extremos:

* documentos excesivamente grandes que mezclen responsabilidades diferentes;
* y fragmentación excesiva en numerosos documentos pequeños difíciles de mantener y navegar.

No será obligatorio que cada concepto, requisito secundario o decisión menor disponga de un archivo independiente.

La separación deberá realizarse cuando aporte ventajas de:

* trazabilidad;
* reutilización;
* mantenimiento;
* referencia;
* evolución independiente;
* o comprensión.

Los principios de gobierno aplicables a la identificación y organización documental se desarrollan en los apartados correspondientes de este documento.

Las reglas específicas de nomenclatura documental se encuentran definidas, como fuente normativa especializada, en [NOM-001 — Nomenclatura documental](../01-nomenclatura/NOM-001-Nomenclatura-Documental.md).

### 4.5. Función de los README.md

Los archivos `README.md` actuarán como **puntos de entrada, orientación e índices navegables** en los niveles de la estructura documental donde aporten valor.

Su finalidad principal será permitir conocer desde una única ubicación:

* qué representa una rama;
* qué responsabilidad tiene;
* qué tipo de información contiene;
* cómo está organizada;
* qué documentos relevantes existen;
* dónde se encuentran;
* y cómo acceder directamente a ellos.

Los README deberán utilizar enlaces relativos hacia los documentos que referencien siempre que resulte posible.

No deberán limitarse a enumerar nombres de archivos cuando pueda proporcionarse acceso directo al contenido correspondiente.

Un README podrá incluir tablas o relaciones que permitan localizar documentos por:

* identificador;
* nombre;
* área;
* estado;
* tipo;
* o cualquier otro criterio que resulte útil para la rama correspondiente.

No será obligatorio crear un `README.md` en cada directorio.

Como criterio general:

* el repositorio dispondrá de un README principal;
* las grandes áreas documentales dispondrán de README cuando necesiten explicar su estructura;
* las ramas con suficiente contenido o complejidad podrán disponer de su propio README;
* las subramas simples no necesitarán README si el documento de la rama superior permite conocer y acceder correctamente a su contenido.

Por ejemplo, si una rama de requisitos contiene varias subcarpetas funcionales, su `README.md` podrá actuar como índice de todas ellas y enlazar directamente sus documentos, evitando crear un README adicional en cada subcarpeta.

Se añadirá un nuevo README cuando exista una necesidad real de orientación que no pueda resolverse adecuadamente desde el nivel superior.

Los README no deberán duplicar innecesariamente el contenido de los documentos que indexan.

Su responsabilidad principal será **explicar, organizar y conducir hacia la información**, no sustituirla.

### 4.6. Creación de nuevas carpetas y subdivisiones

La estructura documental deberá poder evolucionar sin requerir una reorganización completa cada vez que aparezca una nueva necesidad.

Una nueva carpeta o subdivisión podrá crearse cuando:

* exista suficiente contenido para justificar su agrupación;
* aparezca una responsabilidad documental claramente diferenciada;
* la carpeta actual dificulte localizar la información;
* sea necesario separar documentación general de documentación específica;
* una familia documental adquiera suficiente volumen;
* o la nueva organización facilite de forma significativa el mantenimiento futuro.

Antes de crear una nueva subdivisión deberá valorarse si el mismo objetivo puede alcanzarse mediante:

* el índice del README existente;
* una clasificación dentro de dicho índice;
* referencias entre documentos;
* o una mejor identificación de los archivos.

La estructura física no deberá utilizarse como único mecanismo de clasificación.

Un documento puede pertenecer conceptualmente a diferentes ámbitos y mantener relaciones con múltiples elementos sin necesidad de duplicarse en varias carpetas.

Cuando se reorganice una rama deberán revisarse:

* enlaces relativos;
* README e índices;
* documentos relacionados;
* referencias a artefactos;
* y cualquier otra referencia dependiente de la ubicación física.

Los identificadores estables deberán permitir que la identidad conceptual de los documentos se mantenga aunque cambie su ubicación.

### 4.7. Navegación frente a clasificación

La organización física y la clasificación conceptual cumplen funciones diferentes.

Las carpetas deberán proporcionar una estructura comprensible para navegar por el repositorio, pero no deberán intentar representar todas las relaciones existentes entre los elementos del proyecto.

Las relaciones múltiples se expresarán mediante:

* identificadores;
* referencias;
* enlaces;
* metadatos;
* índices;
* y mecanismos de trazabilidad.

De esta forma, un requisito podrá estar físicamente ubicado en una única rama y, al mismo tiempo, relacionarse con:

* varios conceptos del dominio;
* distintas reglas de negocio;
* uno o más procesos;
* varios casos de uso;
* normativa;
* configuraciones;
* decisiones;
* componentes de diseño;
* implementaciones;
* y pruebas.

No deberá duplicarse físicamente el requisito para representar cada una de estas relaciones.

La estructura de directorios responde principalmente a la pregunta:

**¿Dónde debo buscar o mantener este documento?**

La trazabilidad responde principalmente a:

**¿Con qué otros elementos del proyecto está relacionado?**

Ambos mecanismos deberán complementarse sin sustituirse mutuamente.

### 4.8. Documentación de diseño y artefactos de herramientas

La documentación formal de arquitectura posterior al marco de gobierno se mantendrá principalmente dentro de:

`documentacion/06-arquitectura/`

La documentación formal de diseño se mantendrá principalmente dentro de:

`documentacion/07-diseno/`

Los artefactos activos propios de Visual Paradigm se mantendrán separados de la documentación formal, dentro de la carpeta raíz:

`visual-paradigm/`

La organización prevista de dicha carpeta será:

    visual-paradigm/
    ├── exportaciones/
    ├── modelo/
    └── xmi/

De forma general:

* `modelo/` contendrá el proyecto o modelo activo de Visual Paradigm;
* `xmi/` contendrá exportaciones XMI utilizadas para intercambio, revisión o conservación;
* `exportaciones/` contendrá imágenes, documentación u otros artefactos generados desde Visual Paradigm.

La ubicación del proyecto de Visual Paradigm fuera de `documentacion/` no convierte dicho artefacto en una fuente funcional independiente.

El modelo deberá mantener trazabilidad con la documentación que justifique sus elementos.

La documentación que define, explica o justifica el diseño deberá mantenerse en la rama documental correspondiente y no deberá sustituirse por el artefacto de herramienta.

No se utilizarán sufijos de versión como `visual-paradigm-v2`, `visual-paradigm-v3` o equivalentes para identificar la ubicación activa.

Cuando resulte necesario conservar explícitamente un modelo sustituido deberá utilizarse el mecanismo histórico correspondiente.

---

## 5. Tipos y familias documentales

La documentación del proyecto podrá clasificarse mediante familias documentales que permitan identificar la naturaleza y responsabilidad principal de determinados documentos.

Una familia documental representa principalmente **qué clase de documento es** y no necesariamente **sobre qué área temática trata**.

Esta distinción permite separar:

* familia documental;
* área temática;
* rama física;
* contenido;
* y relaciones de trazabilidad.

Por tanto, la existencia de un área documental como:

* actores;
* configuración;
* extensibilidad;
* interoperabilidad;
* o normativa;

no implica automáticamente que deba existir una familia documental independiente con el mismo nombre.

Las reglas que determinan:

* qué familias existen;
* sus identificadores;
* su consolidación;
* y la incorporación de nuevas familias;

se encuentran definidas en [NOM-001 — Nomenclatura documental](../01-nomenclatura/NOM-001-Nomenclatura-Documental.md).

`ARQ-000` describe cómo se utilizan estas familias dentro del gobierno y organización general de la arquitectura documental.

Las familias actualmente consolidadas son:

* `ARQ` — Arquitectura;
* `NOM` — Nomenclatura;
* `DOM` — Dominio;
* `RF` — Requisito funcional;
* `RNF` — Requisito no funcional;
* `RN` — Regla de negocio;
* `PRC` — Proceso;
* `CU` — Caso de uso;
* `DS` — Diagramas de secuencia;
* `DA` — Diagramas de actividad;
* `DC` — Diagramas de clases;
* `ADR` — Decisión.

Los ámbitos:

* actores;
* configuración;
* extensibilidad;
* interoperabilidad;
* y normativa;

forman parte de la organización funcional y documental del proyecto, pero no se consideran actualmente familias documentales consolidadas.

Podrán disponer de documentos pertenecientes a diferentes familias según la responsabilidad concreta que deba documentarse.

La creación futura de una familia específica para alguno de estos ámbitos deberá realizarse únicamente cuando exista una necesidad documental suficiente y deberá consolidarse en `NOM-001`.

### 5.1. Familia ARQ — Arquitectura

La familia:

`ARQ`

agrupa documentos destinados a establecer principios, marcos, estructuras y definiciones arquitectónicas de carácter general.

Su finalidad es documentar aspectos que gobiernan o condicionan varias áreas y que no pertenecen exclusivamente a un requisito, regla, proceso, elemento del dominio o tecnología concreta.

Podrán formar parte de esta familia documentos relativos a:

* gobierno de arquitectura;
* visión y alcance arquitectónico;
* organización general;
* principios arquitectónicos;
* separación de responsabilidades;
* estructura global del sistema;
* criterios transversales;
* relaciones entre áreas;
* arquitectura de seguridad;
* arquitectura de autenticación y autorización;
* arquitectura de persistencia;
* arquitectura de sincronización y funcionamiento offline;
* arquitectura de interoperabilidad;
* arquitectura de aplicaciones;
* arquitectura de despliegue;
* y otros marcos arquitectónicos generales o especializados.

La existencia de estos posibles ámbitos no implica que deba crearse automáticamente un documento `ARQ` independiente para cada uno de ellos.

Un nuevo documento arquitectónico deberá crearse únicamente cuando exista una responsabilidad transversal suficientemente estable que:

* afecte a múltiples elementos del proyecto;
* requiera decisiones o principios propios;
* no pertenezca de forma más adecuada a otra familia documental;
* y aporte valor al mantenerse como fuente arquitectónica independiente.

Los requisitos, reglas de negocio, procesos, casos de uso y decisiones concretas deberán permanecer en sus familias responsables aunque tengan consecuencias arquitectónicas.

El propio:

`ARQ-000 — Marco de documentación y gobierno de la arquitectura`

pertenece a esta familia.

La familia `ARQ` no deberá utilizarse como contenedor genérico para cualquier documento que tenga alguna relación con la arquitectura.

Cuando exista una familia documental más específica deberá utilizarse esta.

### 5.2. Familia NOM — Nomenclatura

La familia:

`NOM`

agrupa los documentos destinados a definir las convenciones utilizadas para identificar y nombrar los diferentes elementos del proyecto.

Su finalidad es mantener reglas de nomenclatura:

* claras;
* coherentes;
* previsibles;
* mantenibles;
* compatibles con los diferentes ámbitos;
* y adecuadamente fundamentadas.

La familia `NOM` comprende tanto las reglas generales como las normas especializadas necesarias para ámbitos concretos.

Actualmente forman parte de esta familia, entre otros:

* `NOM-000` — Nomenclatura general del proyecto;
* `NOM-001` — Nomenclatura documental;
* `NOM-002` — Nomenclatura de diseño y UML;
* `NOM-003` — Nomenclatura de base de datos.

La familia `NOM` deberá determinar **cómo se nombran e identifican los elementos**, pero no deberá determinar por sí misma **qué elementos funcionales o técnicos deben existir**.

Por ejemplo:

* `NOM-002` podrá establecer cómo se nombra una clase;
* pero no decidir qué clases necesita el modelo.

Del mismo modo:

* `NOM-003` podrá establecer cómo se nombra una tabla;
* pero no decidir qué tablas deben formar parte del modelo físico.

Estas decisiones deberán corresponder al análisis, diseño o arquitectura responsable.

### 5.3. Familia DOM — Dominio

La familia:

`DOM`

agrupa la documentación destinada a describir los conceptos propios del dominio sobre el que opera el sistema.

Su responsabilidad será definir:

* conceptos;
* entidades conceptuales;
* relaciones de dominio;
* terminología;
* significado funcional;
* límites conceptuales;
* mapas conceptuales;
* reglas de negocio del dominio;
* condiciones funcionales;
* modelo conceptual del dominio;
* vocabulario;
* y conocimiento necesario para comprender el problema que resuelve el sistema.

La documentación `DOM` deberá describir el dominio con independencia razonable de la implementación técnica.

No deberá utilizarse para definir directamente:

* tablas;
* endpoints;
* componentes visuales;
* clases técnicas;
* mecanismos ORM;
* o decisiones propias de una tecnología.

Cuando un concepto de dominio origine posteriormente elementos de diseño o implementación, deberá mantenerse la trazabilidad hacia su definición funcional sin convertir el documento de dominio en documentación técnica.

### 5.4. Familia RF — Requisitos funcionales

La familia:

`RF`

agrupa los documentos destinados a definir capacidades o comportamientos que el sistema debe proporcionar.

Un requisito funcional deberá expresar qué debe permitir, realizar o garantizar funcionalmente el sistema sin convertir su definición en una descripción innecesariamente dependiente de la implementación.

Podrán documentarse mediante esta familia necesidades relacionadas con:

* operaciones;
* consultas;
* gestión de información;
* acciones realizadas por los usuarios;
* automatizaciones funcionales;
* generación de documentación;
* comunicaciones;
* validaciones funcionales;
* y demás capacidades observables del sistema.

Los requisitos funcionales deberán poder relacionarse posteriormente con:

* conceptos del dominio;
* actores;
* reglas de negocio;
* procesos;
* casos de uso;
* configuraciones;
* normativa;
* interoperabilidad;
* diseño;
* pruebas;
* y decisiones relevantes.

Un requisito funcional no deberá asumir una correspondencia directa con:

* una pantalla;
* una clase;
* una tabla;
* un endpoint;
* o cualquier otro elemento técnico concreto.

### 5.5. Familia RNF — Requisitos no funcionales

La familia:

`RNF`

agrupa documentos destinados a definir cualidades, restricciones o condiciones no funcionales que debe satisfacer el sistema.

Podrán incluir aspectos relacionados con:

* rendimiento;
* seguridad;
* disponibilidad;
* mantenibilidad;
* usabilidad;
* accesibilidad;
* interoperabilidad;
* escalabilidad;
* portabilidad;
* trazabilidad;
* auditoría;
* funcionamiento sin conexión;
* recuperación;
* privacidad;
* y otras propiedades de calidad.

Un requisito no funcional podrá afectar transversalmente a múltiples funcionalidades, procesos, componentes o aplicaciones.

Por ello deberá evitarse repetirlo dentro de cada requisito funcional cuando pueda existir una definición común y referenciable.

Cuando un requisito no funcional tenga consecuencias sobre diseño, implementación o despliegue deberá mantenerse trazabilidad hacia los elementos que lo materialicen.

### 5.6. Familia RN — Reglas de negocio

La familia:

`RN`

agrupa los documentos destinados a definir condiciones, restricciones, cálculos, validaciones o comportamientos propios del dominio o negocio.

Las reglas de negocio deberán mantenerse diferenciadas de:

* validaciones puramente técnicas;
* restricciones impuestas exclusivamente por una tecnología;
* decisiones de interfaz;
* y detalles de implementación.

Podrán establecer, entre otros aspectos:

* condiciones de elegibilidad;
* compatibilidades;
* incompatibilidades;
* límites;
* obligatoriedades;
* secuencias funcionales;
* cálculos;
* estados permitidos;
* transiciones;
* excepciones;
* y condiciones dependientes de configuración.

Una regla podrá ser utilizada por varios:

* requisitos;
* procesos;
* casos de uso;
* o elementos de implementación.

En ese caso deberá mantenerse una definición principal y ser referenciada desde los elementos que la utilicen.

Actualmente las reglas generales del dominio se consolidan en `[DOM-002 — Reglas de negocio del dominio](../02-dominio/DOM-002-Reglas-Negocio-Dominio.md)` y utilizan identificadores internos con la estructura:

`RN-<AREA>-<NNN>`

Estos identificadores internos permiten referenciar individualmente cada regla y no implican la existencia de un documento independiente de la familia `RN`.

Los documentos que pertenezcan específicamente a la familia documental `RN` utilizarán identificadores `RN-NNN` conforme a `NOM-001`.

Si en el futuro aparecen conjuntos de reglas con ciclo de vida o responsabilidad documental suficientemente independientes, podrán documentarse mediante la familia `RN` cuando exista una necesidad documental propia, manteniendo la trazabilidad con las reglas y fuentes correspondientes.

Cuando una regla tenga origen regulatorio deberá mantener además trazabilidad hacia la fuente normativa correspondiente.

### 5.7. Familia PRC — Procesos

La familia:

`PRC`

agrupa los documentos destinados a describir recorridos funcionales completos o procesos del negocio.

Un proceso describe una secuencia organizada de actividades orientada a conseguir un resultado.

Podrá incluir:

* participantes;
* entradas;
* actividades;
* decisiones;
* reglas;
* estados;
* salidas;
* excepciones;
* y relaciones con otros procesos.

Los procesos podrán abarcar acciones:

* automáticas;
* semiautomáticas;
* manuales;
* o combinaciones de ellas.

La existencia de automatización no deberá eliminar necesariamente la documentación del procedimiento manual cuando este continúe siendo una alternativa válida.

Del mismo modo, la existencia actual de un procedimiento manual no deberá impedir documentar una futura automatización configurable.

Un proceso podrá relacionarse con varios requisitos, reglas, actores y casos de uso sin que exista necesariamente una correspondencia uno a uno entre ellos.

### 5.8. Familia CU — Casos de uso

La familia:

`CU`

agrupa los documentos destinados a describir interacciones concretas entre actores y sistema orientadas a alcanzar un objetivo.

Los casos de uso deberán poder relacionarse con:

* actores;
* requisitos funcionales;
* reglas de negocio;
* procesos;
* excepciones;
* configuración;
* normativa;
* diseño;
* y pruebas.

Los casos de uso no deberán convertirse en descripciones detalladas de:

* componentes visuales;
* clases;
* tablas;
* tecnologías;
* o implementación.

Cuando exista una interfaz concreta, el caso de uso deberá conservar el objetivo funcional mientras la documentación especializada describe su realización técnica o visual.

Los casos de uso podrán constituir posteriormente una entrada importante para artefactos de diseño como:

* diagramas de secuencia;
* colaboraciones entre objetos;
* asignación de responsabilidades;
* y pruebas funcionales.

No será necesario crear un diagrama de secuencia para cada caso de uso.

La necesidad de dichos diagramas dependerá de la complejidad y valor que aporten al diseño.

### 5.9. Familia DS — Diagramas de secuencia

La familia:

`DS`

agrupa los documentos destinados a describir mediante UML la realización dinámica y ordenada de interacciones relevantes del Sistema.

Su finalidad es representar cómo colaboran actores, responsabilidades, objetos, componentes conceptuales u otros participantes para materializar un comportamiento previamente justificado por las fuentes funcionales y de diseño aplicables.

Un documento `DS` podrá representar, cuando resulte necesario:

* actor o participante que inicia la interacción;
* participantes relevantes;
* orden temporal de mensajes;
* solicitudes y respuestas;
* decisiones alternativas mediante fragmentos de interacción;
* comportamiento opcional;
* repeticiones;
* errores y excepciones;
* trazabilidad;
* y demás interacciones significativas necesarias para comprender la realización dinámica del comportamiento.

Los diagramas de secuencia deberán derivarse de fuentes previamente justificadas, entre ellas:

* casos de uso;
* procesos;
* requisitos funcionales;
* reglas de negocio;
* dominio;
* arquitectura;
* decisiones de diseño;
* y otros elementos relacionados cuando corresponda.

No deberá existir una correspondencia obligatoria:

`1 CU = 1 DS`

Un caso de uso podrá:

* no necesitar ningún diagrama de secuencia;
* disponer de un único diagrama;
* o justificar varios diagramas cuando existan recorridos o responsabilidades suficientemente diferenciados.

Del mismo modo, un diagrama de secuencia podrá representar una interacción transversal relacionada con más de un caso de uso cuando su responsabilidad lo justifique.

Los documentos `DS` deberán mantener diferenciados:

* análisis funcional;
* diseño conceptual;
* diseño técnico;
* e implementación.

La existencia de un participante en un diagrama de secuencia no implicará automáticamente que:

* deba existir como clase del dominio;
* deba persistirse;
* constituya un servicio técnico definitivo;
* o deba implementarse con una tecnología concreta.

Las convenciones UML internas de los diagramas serán responsabilidad de `NOM-002`.

La identificación, numeración, nombres físicos, estados y versionado de los documentos `DS` serán responsabilidad de `NOM-001`.

`DS-000` podrá utilizarse como documento marco de la familia.

El inventario navegable de diagramas de secuencia deberá mantenerse en el `README.md` correspondiente.

### 5.10. Familia DA — Diagramas de actividad

La familia:

`DA`

agrupa los documentos destinados a describir mediante UML flujos de actividad relevantes del Sistema.

Su finalidad es representar comportamientos en los que resulte especialmente útil visualizar:

* secuencia de actividades;
* decisiones;
* bifurcaciones;
* convergencias;
* recorridos alternativos;
* concurrencia;
* sincronización;
* interrupciones;
* excepciones;
* y finalización de flujos.

Los diagramas de actividad deberán utilizarse únicamente cuando aporten claridad respecto de la especificación textual existente.

No será necesario crear un `DA` para cada caso de uso o proceso.

Un diagrama de actividad podrá derivarse, entre otras fuentes, de:

* casos de uso;
* procesos;
* requisitos funcionales;
* reglas de negocio;
* arquitectura;
* o decisiones suficientemente consolidadas.

Deberá mantenerse diferenciada la actividad funcional de:

* pantallas concretas;
* controladores;
* servicios técnicos;
* transacciones;
* mecanismos de persistencia;
* y otras decisiones propias de implementación,

salvo que el diagrama pertenezca expresamente a un nivel de diseño donde dichos elementos hayan sido previamente justificados.

Un documento `DA` podrá representar un único caso de uso, un proceso completo o un comportamiento transversal cuando exista una necesidad documental suficiente.

Las convenciones UML internas de los diagramas serán responsabilidad de `NOM-002`.

La identificación, numeración, nombres físicos, estados y versionado de los documentos `DA` serán responsabilidad de `NOM-001`.

`DA-000` podrá utilizarse como documento marco de la familia.

El inventario navegable de diagramas de actividad deberá mantenerse en el `README.md` correspondiente.

### 5.11. Familia DC — Diagramas de clases

La familia:

`DC`

agrupa los documentos destinados a describir mediante UML vistas estructurales del modelo de clases del Sistema.

Su finalidad es permitir comprender y revisar, con el nivel de detalle apropiado para cada vista:

* clases y responsabilidades;
* paquetes propietarios;
* asociaciones;
* generalizaciones;
* multiplicidades;
* clases o responsabilidades relacionales;
* composiciones y agregaciones cuando estén justificadas;
* restricciones estructurales;
* elementos transversales;
* y trazabilidad con las fuentes conceptuales y de diseño.

Los diagramas de clases deberán entenderse como **vistas del modelo UML común** y no como copias independientes. Una clase podrá aparecer en múltiples documentos `DC` reutilizando el mismo elemento del modelo mantenido en Visual Paradigm 17.

No existirá correspondencia obligatoria:

`1 paquete UML = 1 DC`

ni:

`1 clase = 1 DC`.

Un documento `DC` podrá abarcar un paquete completo, una parte de él, varias responsabilidades relacionadas o una vista transversal cuando ello aporte claridad.

Las fuentes principales para decidir qué debe aparecer serán `DOM-003`, las demás fuentes `DOM`, reglas de negocio, requisitos, procesos, casos de uso, decisiones de arquitectura o diseño y demás documentación vigente aplicable. La documentación histórica podrá utilizarse como contraste, pero no como autoridad para recuperar automáticamente clases, relaciones, atributos o métodos.

Las convenciones UML internas serán responsabilidad de `NOM-002`. La identificación, numeración, nombres físicos, estados y versionado de los documentos `DC` serán responsabilidad de `NOM-001`.

`DC-000` podrá utilizarse como documento marco de la familia.

El inventario navegable de diagramas de clases deberá mantenerse en el `README.md` correspondiente.

La documentación formal se mantendrá ordinariamente en:

`documentacion/07-diseno/DC-diagramas-clases/`

El modelo editable de Visual Paradigm continuará siendo la fuente mantenible de la representación UML; los documentos `DC` conservarán propósito, alcance, fuentes, trazabilidad, decisiones de representación y guía de construcción/revisión.

### 5.12. Familia ADR — Decisiones

La familia:

`ADR`

agrupa registros destinados a conservar decisiones relevantes cuando resulte útil mantener explícitamente:

* contexto;
* problema;
* alternativas consideradas;
* decisión;
* motivación;
* consecuencias;
* y evolución posterior.

No toda decisión del proyecto necesita un ADR.

Su utilización deberá reservarse principalmente para decisiones que presenten una o varias características como:

* impacto transversal;
* alternativas razonables;
* controversia;
* coste significativo de modificación;
* consecuencias arquitectónicas;
* necesidad de justificar posteriormente por qué se eligió una opción;
* o posibilidad de sustituir una decisión anterior.

Los ADR no deberán utilizarse únicamente para registrar que una modificación se realizó.

El sistema de control de versiones conserva el historial técnico.

El ADR conserva el razonamiento de una decisión.

Una decisión sustituida no deberá eliminarse cuando continúe siendo necesario comprender:

* por qué existió;
* qué problema resolvía;
* y por qué dejó de aplicarse.

Su estado deberá permitir reconocer que ya no representa la decisión vigente.

### 5.12. Ámbitos sin familia documental consolidada

Existen áreas funcionales y documentales relevantes que actualmente no constituyen familias documentales consolidadas.

Entre ellas se encuentran:

* actores;
* configuración;
* extensibilidad;
* interoperabilidad;
* normativa.

Esta situación no reduce su importancia dentro de la arquitectura.

Indica únicamente que todavía no se considera necesario utilizar un tipo documental independiente para cada uno de estos ámbitos.

#### 5.12.1. Actores

Los actores forman parte esencial del análisis funcional y deberán mantenerse documentados.

Podrán aparecer en:

* documentación de dominio;
* procesos;
* casos de uso;
* requisitos;
* mapas;
* catálogos;
* o documentos arquitectónicos.

Un actor representa un rol dentro de una interacción y no necesariamente una persona física concreta.

La documentación deberá diferenciar, cuando resulte necesario, entre:

* persona;
* usuario;
* rol;
* perfil;
* permiso;
* y actor.

Estos conceptos no deberán considerarse equivalentes únicamente porque puedan coincidir en determinados casos.

No se establece actualmente que cada actor deba disponer de un documento `ACT-*`.

Si el volumen o independencia de esta documentación justificara posteriormente una familia `ACT`, deberá consolidarse primero en `NOM-001`.

#### 5.12.2. Configuración

La configuración constituye un área funcional relevante, pero sus documentos podrán pertenecer a diferentes familias según la responsabilidad tratada.

Por ejemplo, una configuración podrá formar parte de:

* un requisito;
* una regla de negocio;
* un documento arquitectónico;
* un proceso;
* o una decisión.

La configuración permitirá representar capacidades cuyo comportamiento pueda variar sin modificar necesariamente la estructura común del sistema.

Podrá incluir aspectos como:

* opciones activables;
* valores configurables;
* políticas seleccionables;
* mecanismos habilitados o deshabilitados;
* prioridades;
* parámetros;
* comportamiento por defecto;
* y posibilidades de sobrescritura.

La documentación deberá indicar, cuando corresponda:

* ámbito de aplicación;
* valor general;
* valor por defecto;
* posibilidad de configuración específica;
* precedencia;
* restricciones;
* y consecuencias.

No se establece actualmente que cada configuración deba disponer de un documento `CFG-*`.

Si posteriormente existiera una necesidad suficiente de documentos específicamente destinados a configuración, podrá evaluarse la consolidación de la familia `CFG`.

#### 5.12.3. Extensibilidad

La extensibilidad constituye una característica arquitectónica destinada a permitir que determinados ámbitos puedan incorporar nuevas alternativas sin requerir modificaciones estructurales innecesarias.

Podrá afectar a:

* tipos;
* categorías;
* modalidades;
* proveedores;
* integraciones;
* comportamientos;
* formatos;
* o elementos equivalentes.

Los puntos de extensión podrán documentarse mediante:

* arquitectura;
* requisitos;
* decisiones;
* dominio;
* interoperabilidad;
* o documentación técnica posterior.

No todo elemento configurable constituye necesariamente un punto de extensión.

Deberá diferenciarse entre:

* configuración;
* extensión prevista;
* personalización local;
* y nueva funcionalidad.

No se establece actualmente que cada punto de extensión deba disponer de un documento `EXT-*`.

La familia `EXT` podrá consolidarse en el futuro si aparece suficiente documentación con una responsabilidad propia claramente diferenciada.

#### 5.12.4. Interoperabilidad

La interoperabilidad comprende la comunicación e intercambio de información con sistemas, servicios u organizaciones externas.

Podrá incluir aspectos como:

* integraciones;
* APIs externas;
* intercambio de archivos;
* importaciones;
* exportaciones;
* formatos;
* protocolos;
* identificadores externos;
* correspondencias;
* sincronización con terceros;
* y contratos externos.

Esta información podrá formar parte de:

* requisitos;
* procesos;
* arquitectura;
* decisiones;
* reglas;
* o documentación técnica especializada.

La documentación deberá distinguir, cuando corresponda, entre:

* modelo interno;
* modelo externo;
* transformación;
* y contrato de intercambio.

La nomenclatura o estructura impuesta por un sistema externo no deberá trasladarse automáticamente al modelo interno.

No se establece actualmente que cada integración o elemento de interoperabilidad necesite un documento `INT-*`.

Si posteriormente el volumen y autonomía del área justifican una familia documental propia, deberá consolidarse en `NOM-001`.

#### 5.12.5. Normativa

La normativa constituye una fuente externa que puede condicionar:

* requisitos;
* reglas de negocio;
* procesos;
* casos de uso;
* interoperabilidad;
* configuración;
* diseño;
* o decisiones.

La documentación deberá permitir identificar, cuando resulte relevante:

* fuente;
* ámbito;
* aplicabilidad;
* requisitos derivados;
* restricciones;
* procesos afectados;
* documentación exigida;
* vigencia;
* y posibles cambios.

Deberá distinguirse entre:

* lo establecido expresamente por la fuente;
* la interpretación realizada por el proyecto;
* y la decisión adoptada.

No toda fuente normativa necesitará un documento `NOR-*`.

Podrá ser suficiente mantener:

* una referencia;
* una relación bibliográfica;
* una regla derivada;
* un requisito;
* o un documento de análisis de otra familia.

La familia `NOR` podrá consolidarse posteriormente si se detecta una necesidad real de documentos normativos internos con identidad y ciclo de vida propios.

### 5.13. Relación entre familias

Las familias documentales no constituyen compartimentos aislados.

Un mismo elemento funcional podrá participar en documentos de diferentes familias según la responsabilidad tratada.

Por ejemplo, una determinada operación podrá estar relacionada con:

* un concepto `DOM`;
* uno o varios requisitos `RF`;
* requisitos no funcionales `RNF`;
* reglas de negocio `RN`;
* un proceso `PRC`;
* uno o varios casos de uso `CU`;
* y una decisión `ADR`.

Al mismo tiempo podrá estar condicionada por ámbitos que no constituyen actualmente familias independientes, como:

* actores;
* configuración;
* interoperabilidad;
* extensibilidad;
* o normativa.

Esta relación no deberá resolverse copiando la misma información en todos los documentos.

Cada documento deberá contener aquello que corresponda a su responsabilidad y referenciar los elementos relacionados cuando sea necesario.

### 5.14. Fuente principal de una definición

Cuando una información pueda aparecer en diferentes documentos deberá existir, siempre que sea razonable, una fuente principal.

Los demás documentos deberán:

* referenciarla;
* utilizarla;
* contextualizarla;
* o desarrollar las consecuencias correspondientes;

sin redefinirla innecesariamente.

Por ejemplo:

| Información                                         | Fuente principal actual        |
|-----------------------------------------------------|--------------------------------|
| visión general del dominio                          | `DOM-000`                      |
| significado canónico de un concepto                 | `DOM-001`                      |
| regla interna de negocio `RN-<AREA>-<NNN>`          | `DOM-002`                      |
| documento independiente de reglas `RN-NNN`          | documento `RN` correspondiente |
| relación, responsabilidad o cardinalidad conceptual | `DOM-003`                      |
| nomenclatura general                                | `NOM-000`                      |
| nomenclatura documental                             | `NOM-001`                      |
| nomenclatura de diseño y UML                        | `NOM-002`                      |
| nomenclatura de base de datos                       | `NOM-003`                      |
| decisión relevante con razonamiento propio          | `ADR-*`, cuando corresponda    |

La existencia de una fuente principal no impide que otros documentos desarrollen las consecuencias de dicha información dentro de su propia responsabilidad.

Por ejemplo, un caso de uso podrá explicar cómo afecta una regla de negocio, como una regla interna `RN-<AREA>-<NNN>` mantenida en `DOM-002` o una regla cuya fuente principal sea un documento `RN-NNN`, a un flujo concreto, pero no deberá redefinirla como si fuese una fuente independiente.

Para los ámbitos que no dispongan de una familia consolidada, la fuente principal deberá determinarse según la naturaleza de la información.

Por ejemplo, una regla derivada de normativa podrá tener como fuente interna principal un documento `RN`, manteniendo trazabilidad hacia la fuente normativa externa.

Esto permitirá modificar la definición principal sin tener que localizar múltiples copias potencialmente divergentes.

### 5.15. Incorporación de nuevas familias

La lista de familias documentales podrá ampliarse cuando aparezca una clase de documento suficientemente diferenciada que no pueda representarse adecuadamente mediante las familias existentes.

No deberá crearse una nueva familia únicamente porque:

* aparezca un nuevo módulo;
* se incorpore una nueva entidad;
* exista una nueva rama;
* aparezca un nuevo tema;
* aumente el número de documentos;
* o resulte conveniente agrupar temporalmente determinados archivos.

Antes de consolidar una nueva familia deberá analizarse:

1. qué clase de documento representa;
2. qué responsabilidad documental propia tiene;
3. por qué no puede cubrirse mediante una familia existente;
4. qué tipos de documentos contendrá;
5. si se trata realmente de una familia o únicamente de un área temática;
6. cómo se relacionará con las familias existentes;
7. si requiere cambios en la estructura física;
8. y qué impacto tendrá sobre las normas de nomenclatura.

La creación y consolidación de una nueva familia deberá reflejarse en `NOM-001`, que constituye la fuente normativa para la nomenclatura documental.

Los demás documentos deberán actualizarse posteriormente cuando resulte necesario para reflejar la nueva familia.

### 5.16. Familias y estructura física

La familia documental y la carpeta física no deberán considerarse conceptos equivalentes.

Una rama documental podrá contener documentos pertenecientes a diferentes familias cuando exista una razón organizativa suficiente.

Del mismo modo, una familia podrá utilizarse en diferentes partes del árbol si su responsabilidad es aplicable a distintos ámbitos.

Por ejemplo, una rama dedicada a interoperabilidad podría contener:

* requisitos `RF`;
* reglas `RN`;
* procesos `PRC`;
* decisiones `ADR`;
* o documentos arquitectónicos `ARQ`;

sin necesidad de que todos ellos pertenezcan a una familia `INT`.

La ubicación física deberá facilitar:

* comprensión;
* navegación;
* mantenimiento;
* y localización.

La familia deberá expresar la naturaleza y responsabilidad del documento.

Ambas decisiones deberán mantenerse coordinadas, pero no deberán forzarse a una correspondencia uno a uno cuando esta no aporte valor.

### 5.17. Familias y evolución del proyecto

Las familias deberán mantenerse suficientemente independientes de las tecnologías concretas para continuar siendo válidas durante la evolución del proyecto.

La incorporación futura de:

* Laravel;
* aplicaciones móviles;
* aplicaciones Java;
* nuevos servicios;
* nuevas bases de datos;
* nuevos frameworks;
* u otras tecnologías;

no deberá obligar por sí sola a redefinir las familias documentales existentes.

Cuando una tecnología necesite documentación propia deberá analizarse si:

* los documentos pueden utilizar familias existentes;
* necesitan una nueva familia especializada;
* o pertenecen simplemente a una nueva rama técnica.

La incorporación de nuevas familias deberá responder siempre a una necesidad documental real y mantenerse coordinada con `NOM-001`.

---

## 6. Identificación de documentos

Los documentos que formen parte de las familias documentales controladas por el proyecto deberán poder identificarse de forma inequívoca y mantenerse reconocibles durante su evolución.

Las reglas concretas relativas a la composición del identificador, familias, numeración, títulos, nombres físicos y demás convenciones de identificación se encuentran definidas en [NOM-001 — Nomenclatura documental](../01-nomenclatura/NOM-001-Nomenclatura-Documental.md).

Este apartado establece el papel que dichos mecanismos desempeñan dentro del gobierno documental y su relación con la identidad estable de los documentos.

La identificación documental deberá permitir distinguir entre:

* identidad conceptual;
* título destinado a lectura humana;
* nombre físico del archivo;
* ubicación dentro del repositorio;
* y relaciones con otros documentos.

Estos elementos estarán relacionados, pero no deberán considerarse equivalentes.

La identidad de un documento deberá mantenerse suficientemente estable para que pueda:

* cambiar de versión;
* evolucionar su contenido;
* modificar su título;
* trasladarse dentro de la estructura documental;
* recibir nuevas referencias;
* o cambiar de estado;

sin convertirse por ello automáticamente en un documento diferente.

Las reglas sintácticas concretas para construir identificadores y nombres físicos se encuentran definidas en `NOM-001 — Nomenclatura documental`.

`ARQ-000` establece cómo deben utilizarse dichos mecanismos dentro del gobierno general de la documentación.

### 6.1. Identificador documental

Los documentos pertenecientes a familias documentales deberán disponer, con carácter general, de un identificador documental estable.

El identificador permitirá:

* referenciar el documento;
* distinguirlo de otros documentos;
* localizarlo;
* relacionarlo con otros artefactos;
* mantener trazabilidad;
* y conservar su identidad durante su evolución.

El identificador deberá utilizarse como referencia conceptual del documento y no como descripción completa de su contenido.

Por ejemplo:

`ARQ-000`

identifica este documento.

El significado humano completo se expresa mediante su título:

`Marco de documentación y gobierno de la arquitectura`

La composición y formato concreto del identificador deberán ajustarse a `NOM-001`.

El identificador asignado a un documento no deberá reutilizarse posteriormente para otro documento conceptualmente diferente.

### 6.2. Título

Todo documento deberá disponer de un título suficientemente descriptivo.

El título deberá permitir comprender razonablemente la responsabilidad principal del documento sin necesidad de interpretar únicamente su identificador o ubicación física.

Los títulos estarán destinados a lectura humana y deberán conservar:

* ortografía correcta;
* acentuación;
* caracteres propios del idioma;
* y terminología adecuada al ámbito documentado.

Por ejemplo:

`ARQ-000 — Marco de documentación y gobierno de la arquitectura`

combina:

* identificador documental;
* y título descriptivo.

El título podrá evolucionar cuando resulte necesario mejorar su precisión sin que ello obligue automáticamente a modificar el identificador documental.

Cuando un cambio de título revele que el documento representa en realidad una responsabilidad conceptualmente diferente, deberá valorarse si corresponde crear un nuevo documento.

### 6.3. Nombre físico del archivo

El nombre físico permite identificar y localizar el documento dentro del sistema de archivos y del repositorio.

Los documentos identificados deberán incorporar normalmente:

* identificador;
* descripción suficientemente reconocible;
* y extensión correspondiente.

La sintaxis, caracteres permitidos, separadores, utilización de mayúsculas y demás reglas de formación del nombre físico deberán mantenerse exclusivamente en `NOM-001`.

`ARQ-000` no deberá duplicar dichas reglas.

El nombre físico deberá facilitar:

* navegación;
* búsquedas;
* reconocimiento mediante Git;
* identificación desde herramientas de desarrollo;
* enlaces;
* y mantenimiento del repositorio.

Los archivos especiales, principalmente:

`README.md`

podrán utilizar convenciones propias y no necesitarán seguir el mismo patrón que los documentos identificados.

### 6.4. Ubicación física

Cada documento deberá mantenerse en la rama o ubicación que mejor represente su responsabilidad principal.

La ubicación tendrá como objetivo facilitar:

* navegación;
* organización;
* mantenimiento;
* comprensión de la estructura;
* y descubrimiento de documentación relacionada.

La ubicación física no deberá convertirse en la única forma de identificar un documento.

Un documento podrá mantener relaciones con múltiples áreas aunque se encuentre almacenado en una sola de ellas.

Cuando un documento pudiera pertenecer conceptualmente a varias ramas deberá seleccionarse aquella que represente mejor:

* su responsabilidad principal;
* su fuente de mantenimiento;
* o el conocimiento que gobierna.

Las demás relaciones deberán representarse mediante:

* enlaces;
* referencias;
* documentos relacionados;
* dependencias;
* índices;
* o mecanismos de trazabilidad.

No deberá duplicarse físicamente el documento en distintas carpetas únicamente para hacerlo visible desde varios ámbitos.

### 6.5. Identidad documental y ubicación

La identidad de un documento deberá mantenerse independiente de su ruta física.

Cuando un documento cambie de ubicación pero conserve:

* finalidad;
* responsabilidad;
* contenido conceptual;
* y continuidad documental;

deberá conservar normalmente su identificador.

Por ejemplo, la reorganización de una rama en nuevas subcarpetas no deberá provocar automáticamente la creación de nuevos identificadores para todos sus documentos.

Esta separación permitirá reorganizar la estructura documental a medida que crezca el proyecto sin perder:

* referencias conceptuales;
* trazabilidad;
* historial;
* ni reconocimiento documental.

Cuando se produzca un traslado deberán revisarse todos aquellos elementos que dependan físicamente de la ruta, especialmente:

* enlaces Markdown relativos;
* README;
* índices;
* referencias directas a archivos;
* artefactos relacionados;
* y documentación generada.

El sistema de control de versiones deberá conservar además el historial técnico del movimiento cuando corresponda.

### 6.6. Numeración

La numeración incluida en los identificadores tendrá como finalidad principal distinguir documentos dentro de una misma familia.

No deberá interpretarse automáticamente como:

* prioridad;
* importancia;
* secuencia obligatoria de lectura;
* fase del proyecto;
* orden de ejecución;
* ni dependencia.

El orden de consulta deberá establecerse mediante:

* README;
* índices;
* referencias;
* dependencias;
* relaciones;
* y recorridos documentales.

Por tanto, un documento con número superior podrá ser necesario antes que otro con numeración inferior si así lo determina su relación documental.

La numeración deberá disponer de capacidad suficiente para permitir el crecimiento de las familias sin requerir reorganizaciones frecuentes.

La longitud, formato, asignación y demás reglas específicas de numeración se encuentran definidas en `NOM-001`.

Cuando un documento sea retirado, sustituido u obsoleto, su número no deberá reutilizarse para un documento diferente.

Esto evita que una referencia histórica pueda adquirir posteriormente un significado distinto.

### 6.7. Referencias por identificador

Los documentos deberán poder ser referenciados mediante su identificador estable.

Cuando el contexto sea suficiente podrá utilizarse únicamente:

`NOM-001`

Cuando resulte necesario aportar mayor claridad podrá utilizarse:

`NOM-001 — Nomenclatura documental`

Cuando la referencia deba permitir navegación y el documento se encuentre disponible dentro del repositorio, deberá utilizarse preferentemente un enlace Markdown.

El identificador seguirá siendo el elemento conceptual de referencia aunque el enlace físico cambie posteriormente.

Esto permitirá utilizar el mismo identificador en:

* documentación;
* diagramas;
* decisiones;
* requisitos;
* casos de uso;
* modelos;
* comentarios;
* tareas;
* pruebas;
* y otros artefactos;

sin depender de una ruta concreta.

Las referencias deberán permitir diferenciar entre:

* simple mención;
* relación documental;
* dependencia;
* trazabilidad;
* y navegación.

La aparición de un identificador dentro de un texto no deberá interpretarse automáticamente como una dependencia formal.

Cuando dicha dependencia exista deberá expresarse mediante el mecanismo documental correspondiente.

---

## 7. Cabecera estándar

Los documentos identificados del proyecto deberán disponer de una cabecera estándar que permita conocer de forma inmediata su identidad, estado, responsabilidad y relaciones principales.

La cabecera constituye un mecanismo de gobierno documental y no deberá utilizarse como sustituto del contenido del documento.

Su finalidad principal será proporcionar metadatos suficientes para:

* identificar el documento;
* conocer su versión;
* conocer su estado;
* identificar su autoría;
* conocer las fechas relevantes;
* comprender resumidamente su finalidad;
* localizar documentos relacionados;
* identificar dependencias;
* y facilitar búsquedas, revisión y mantenimiento.

La estructura concreta de la cabecera deberá mantenerse coherente con `NOM-001 — Nomenclatura documental`.

### 7.1. Finalidad de la cabecera

La cabecera deberá permitir obtener una visión inmediata del documento sin necesidad de recorrer todo su contenido.

Deberá facilitar especialmente:

* revisión documental;
* control de versiones;
* navegación;
* trazabilidad;
* mantenimiento;
* publicación;
* y futura automatización.

La cabecera no deberá convertirse en una segunda introducción extensa.

La descripción incluida en ella deberá resumir la finalidad del documento de forma breve.

La información detallada deberá mantenerse en los apartados correspondientes.

### 7.2. Estructura y campos de la cabecera

La estructura, representación, orden, obligatoriedad y significado de los campos de la cabecera estándar se encuentran definidos en [NOM-001 — Nomenclatura documental](../01-nomenclatura/NOM-001-Nomenclatura-Documental.md).

`ARQ-000` no redefine dichas convenciones.

Desde el punto de vista del gobierno documental, la cabecera deberá proporcionar información suficiente para identificar y contextualizar el documento, incluyendo los metadatos relativos a:

* identidad;
* versión;
* estado;
* autoría;
* fechas relevantes;
* descripción;
* relaciones documentales;
* dependencias;
* y clasificación o localización.

La cabecera deberá mantenerse breve y estructurada.

Su finalidad será facilitar:

* identificación;
* revisión;
* navegación;
* mantenimiento;
* trazabilidad;
* y futura automatización.

Cuando sea necesario modificar:

* campos;
* orden;
* representación;
* obligatoriedad;
* formato;
* o reglas de utilización;

la modificación deberá realizarse en `NOM-001`, como fuente normativa especializada.

Las plantillas y documentos deberán adaptarse posteriormente a dicha norma.

### 7.3. Cabecera y contenido

La cabecera deberá contener metadatos.

El cuerpo del documento deberá contener conocimiento.

No deberán trasladarse a la cabecera elementos extensos como:

* requisitos;
* reglas;
* decisiones;
* justificaciones;
* antecedentes;
* listas de clases;
* o descripciones funcionales detalladas.

La cabecera deberá ayudar a identificar el documento, no sustituirlo.

### 7.4. Aplicación a README.md

Los archivos:

`README.md`

tendrán tratamiento especial.

Con carácter general, no utilizarán la cabecera estándar de los documentos identificados.

Su función principal es servir como:

* punto de entrada;
* explicación de una rama;
* índice;
* guía de navegación;
* y relación de contenidos.

La ausencia de cabecera estándar no deberá interpretarse como ausencia de gobierno documental.

Los README deberán seguir las reglas específicas definidas en `NOM-001` y en los apartados de `ARQ-000` relacionados con:

* navegación;
* mantenimiento;
* referencias;
* y estructura documental.

### 7.5. README como documento vivo de navegación

Un README podrá modificarse con frecuencia a medida que:

* se creen nuevos documentos;
* cambie la estructura;
* aparezcan nuevas ramas;
* se muevan archivos;
* cambien estados;
* o se incorporen nuevos recorridos de navegación.

No será necesario versionarlo documentalmente de la misma forma que un documento identificado salvo que posteriormente se establezca una necesidad específica.

El historial Git podrá conservar su evolución.

### 7.6. Documentos especiales

Podrán existir otros artefactos que no necesiten utilizar la cabecera estándar completa.

Entre ellos podrán encontrarse:

* índices generados;
* artefactos técnicos;
* modelos de herramientas;
* diagramas exportados;
* archivos de configuración;
* plantillas;
* imágenes;
* documentos externos;
* o archivos generados automáticamente.

La ausencia de cabecera deberá estar justificada por la naturaleza del artefacto.

Cuando exista un documento Markdown propio del proyecto con responsabilidad documental estable, deberá utilizarse preferentemente la cabecera estándar salvo que se haya definido expresamente como documento especial.

### 7.7. Plantillas

Cuando se disponga de plantillas documentales, estas deberán incorporar la cabecera correspondiente a su familia.

La utilización de plantillas deberá facilitar:

* uniformidad;
* creación de nuevos documentos;
* reducción de errores;
* y mantenimiento de las convenciones.

Las plantillas no deberán convertirse en una fuente normativa independiente.

La fuente normativa continuará siendo:

* `ARQ-000` para el gobierno general;
* `NOM-001` para la nomenclatura documental;
* y las normas especializadas que correspondan.

---

## 8. Estados y ciclo de vida documental

Los documentos deberán disponer de un estado que permita conocer su grado de madurez y la forma en que deben interpretarse dentro del proyecto.

El estado documental no describe únicamente si un archivo existe.

Deberá indicar si su contenido:

* está siendo construido;
* se encuentra pendiente de revisión;
* puede considerarse estable;
* ha sido sustituido;
* o ya no debe utilizarse como referencia vigente.

El ciclo de vida documental deberá ser suficientemente sencillo para no introducir burocracia innecesaria.

Su objetivo será facilitar:

* revisión;
* mantenimiento;
* identificación de documentación vigente;
* conservación de decisiones relevantes;
* y evolución controlada del conocimiento.

### 8.1. En elaboración

El estado:

`En elaboración`

se utilizará mientras el contenido de un documento esté siendo construido, completado o reorganizado.

Durante esta fase podrán realizarse libremente:

* ampliaciones;
* correcciones;
* reestructuraciones;
* cambios de criterio;
* incorporación de nuevas fuentes;
* eliminación de contenido todavía no consolidado;
* y modificación de ejemplos.

Un documento en elaboración podrá contener:

* apartados pendientes;
* decisiones provisionales;
* cuestiones abiertas;
* referencias todavía incompletas;
* o contenido sujeto a revisión posterior.

No deberá interpretarse como fuente definitiva cuando exista una contradicción con documentación más consolidada.

Sin embargo, seguirá formando parte del conocimiento activo del proyecto y podrá utilizarse como base de trabajo.

Como criterio general, las primeras versiones documentales utilizarán:

`0.x`

mientras permanezcan en elaboración o revisión.

La regla concreta de versionado se desarrolla en el apartado 9.

### 8.2. En revisión

El estado:

`En revisión`

se utilizará cuando el documento disponga ya de un contenido suficientemente completo y coherente para ser sometido a una revisión global.

El paso a este estado implica que:

* la estructura principal está desarrollada;
* no existen apartados esenciales deliberadamente vacíos;
* las decisiones principales han sido incorporadas;
* se han eliminado contradicciones conocidas relevantes;
* las referencias principales están identificadas;
* y el documento puede revisarse como una unidad completa.

El estado `En revisión` no implica todavía que el documento sea inmutable.

Durante esta fase podrán detectarse y corregirse:

* errores;
* incoherencias;
* ambigüedades;
* referencias obsoletas;
* contradicciones con otras normas;
* problemas terminológicos;
* y necesidades de aclaración.

Las modificaciones deberán buscar principalmente consolidar el documento y no reabrir indiscriminadamente decisiones ya suficientemente razonadas.

Los documentos `NOM-*` que hayan completado su primera revisión global podrán utilizar este estado.

### 8.3. Consolidado

El proyecto no necesitará establecer necesariamente un proceso formal de aprobación basado en firmas o autorizaciones administrativas para toda la documentación.

Cuando un documento haya superado su revisión y pueda considerarse fuente estable de referencia podrá utilizar el estado:

`Consolidado`

Esta denominación será preferente frente a:

`Aprobado`

cuando no exista un órgano o procedimiento formal de aprobación.

Un documento consolidado deberá cumplir, de forma general, que:

* su propósito esté claramente definido;
* su contenido principal esté completo;
* no contenga contradicciones conocidas relevantes;
* sus relaciones principales estén actualizadas;
* sus decisiones sean suficientemente estables;
* y pueda utilizarse como fuente de referencia para otros documentos o fases del proyecto.

La consolidación no significa que el documento no pueda cambiar nunca.

El proyecto se considera vivo y una nueva necesidad podrá requerir modificar documentación consolidada.

Cuando esto ocurra deberá valorarse:

* alcance del cambio;
* impacto sobre documentos dependientes;
* necesidad de incrementar versión;
* necesidad de revisar trazabilidad;
* y posible creación de un ADR cuando exista una decisión relevante.

Un documento consolidado deberá continuar representando el estado vigente del proyecto.

### 8.4. Sustituido

El estado:

`Sustituido`

se utilizará cuando un documento haya dejado de ser la fuente vigente porque otro documento haya asumido su responsabilidad.

Un documento sustituido podrá conservarse cuando resulte útil para:

* comprender evolución;
* mantener referencias históricas;
* analizar decisiones anteriores;
* o conservar trazabilidad.

Deberá quedar claramente identificado:

* qué documento lo sustituye;
* desde cuándo;
* y, cuando corresponda, por qué.

Un documento sustituido no deberá utilizarse como fuente normativa vigente salvo para consultar contexto histórico.

Cuando resulte posible deberá incorporar una referencia hacia el documento que lo reemplaza.

### 8.5. Obsoleto

El estado:

`Obsoleto`

se utilizará cuando un documento ya no represente conocimiento válido o útil para el estado actual del proyecto y no exista necesariamente un sustituto directo.

Podrá considerarse obsoleto cuando:

* describa una solución descartada;
* documente una tecnología abandonada;
* corresponda a una estructura eliminada;
* contenga información que ya no resulte aplicable;
* o haya perdido completamente su función.

La documentación obsoleta podrá conservarse cuando tenga valor histórico.

Cuando no aporte valor y su conservación pueda producir confusión, podrá eliminarse mediante el procedimiento de mantenimiento correspondiente.

Un documento obsoleto no deberá permanecer mezclado con documentación vigente sin una indicación clara de su estado.

### 8.6. Estados específicos de determinadas familias

Algunas familias documentales podrán necesitar estados adicionales cuando su naturaleza lo justifique.

Por ejemplo, una decisión arquitectónica podría requerir estados como:

* propuesta;
* aceptada;
* sustituida;
* rechazada.

Un requisito podría necesitar en el futuro estados como:

* propuesto;
* aceptado;
* implementado;
* descartado.

Sin embargo, estos estados especializados no deberán incorporarse automáticamente al ciclo de vida general de todos los documentos.

Cada familia deberá utilizar únicamente los estados necesarios para representar su propio proceso.

Cuando exista un estado especializado deberá quedar claro si sustituye o complementa al estado documental general.

### 8.7. Cambio de estado

Los estados documentales representan situaciones de madurez o vigencia y no deberán interpretarse como un flujo rígido aplicable a cualquier cambio posterior.

Para alcanzar la primera consolidación de un documento identificado se utilizará, con carácter general, el recorrido:

`En elaboración → En revisión → Consolidado`

La fase `En revisión` permitirá comprobar de forma global la coherencia, claridad, trazabilidad, referencias y compatibilidad del documento antes de considerarlo fuente consolidada.

Los documentos especiales que dispongan de un ciclo de vida propio podrán utilizar el tratamiento específico definido para su naturaleza.

Del mismo modo, un documento consolidado podrá volver a:

* `En revisión`, cuando se prepare una actualización relevante;
* `En elaboración`, cuando necesite una revisión profunda;
* `Sustituido`;
* u `Obsoleto`.

Las reglas normativas relativas a los estados permitidos y su utilización se encuentran definidas en `NOM-001`.

### 8.8. Reapertura de documentos consolidados

Un documento consolidado podrá volver a modificarse si el proyecto lo necesita.

No será obligatorio cambiar su estado a:

`En elaboración`

por cada corrección menor.

Cuando la modificación sea sustancial podrá volver temporalmente a:

`En revisión`

o, si existe una reconstrucción profunda:

`En elaboración`

La decisión deberá depender del alcance real del cambio.

### 8.9. Correcciones menores

Las correcciones de:

* ortografía;
* enlaces;
* formato;
* referencias;
* errores tipográficos;
* o aclaraciones que no alteren el significado;

no deberán obligar necesariamente a modificar el estado documental.

Podrán actualizar la fecha de revisión cuando resulte relevante.

El versionado deberá tratarse según las reglas del apartado 9.

### 8.10. Estado y fuente vigente

Cuando existan varias versiones o documentos relacionados deberá ser posible determinar cuál constituye la fuente vigente.

Con carácter general tendrán preferencia:

1. documentos consolidados vigentes;
2. documentos en revisión cuando no exista todavía una versión consolidada;
3. documentos en elaboración como fuente de trabajo;
4. documentos sustituidos u obsoletos únicamente como referencia histórica.

Esta regla no deberá utilizarse mecánicamente si existe una relación explícita que determine otra fuente principal.

### 8.11. Estado y dependencias

Cuando un documento dependa de otro cuyo estado cambie significativamente deberá comprobarse si dicha modificación afecta a:

* contenido;
* referencias;
* compatibilidad;
* decisiones;
* o trazabilidad.

Un documento consolidado podrá necesitar una nueva revisión cuando cambie una dependencia relevante.

### 8.12. Estado y Git

El estado documental y el estado de un archivo dentro de Git son conceptos diferentes.

Git permite conocer:

* modificaciones;
* commits;
* ramas;
* autores;
* historial;
* y diferencias.

El estado documental permite conocer la madurez y vigencia conceptual del contenido.

Un archivo sin modificaciones pendientes en Git puede continuar estando:

`En elaboración`

y un documento:

`Consolidado`

puede recibir posteriormente nuevos commits.

### 8.13. Estado y publicación

Cuando se genere documentación destinada a:

* TFG;
* manuales;
* publicación web;
* entregas;
* o distribución externa;

deberá comprobarse qué estados documentales pueden utilizarse como fuente.

Como criterio general deberán preferirse documentos:

`Consolidados`

o, cuando todavía no sea posible, documentos:

`En revisión`

que hayan sido revisados específicamente para la publicación correspondiente.

La generación de una publicación no deberá cambiar automáticamente el estado del documento fuente.

### 8.14. Estado y documentación histórica

Los documentos:

* sustituidos;
* obsoletos;
* o correspondientes a versiones históricas;

deberán mantenerse claramente diferenciados de la documentación activa.

La estructura física, README o mecanismos de navegación deberán evitar que puedan confundirse fácilmente con la fuente vigente.

El historial no deberá dificultar la comprensión del estado actual del proyecto.

## 9. Versionado y evolución

Los documentos identificados del proyecto deberán disponer de una versión documental que permita reconocer de forma sencilla su grado de evolución.

La versión documental representa la evolución conceptual del documento.

No deberá utilizarse para reproducir cada modificación realizada sobre el archivo, ya que el historial técnico detallado corresponde al sistema de control de versiones.

El modelo de versionado deberá permitir distinguir principalmente entre:

* documentos todavía en construcción;
* documentos suficientemente completos para revisión;
* documentos consolidados;
* y nuevas revisiones posteriores de documentos ya consolidados.

El versionado deberá mantenerse suficientemente sencillo para que pueda aplicarse de forma consistente sin introducir una carga administrativa innecesaria.

### 9.1. Versión documental

La versión documental utilizará una representación formada por:

`mayor.menor`

Ejemplos:

* `0.1`
* `0.2`
* `0.9`
* `1.0`
* `1.1`
* `1.2`

La versión deberá interpretarse conjuntamente con el estado documental.

Por ejemplo:

| Versión | Estado posible               | Interpretación                                    |
|---------|------------------------------|---------------------------------------------------|
| `0.1`   | En elaboración               | Primera construcción del documento                |
| `0.x`   | En elaboración / En revisión | Evolución anterior a la primera consolidación     |
| `0.9`   | En elaboración / En revisión | Posible candidato a la primera consolidación      |
| `1.0`   | Consolidado                  | Primera versión consolidada                       |
| `1.x`   | Consolidado                  | Revisiones posteriores de la versión consolidada |

Esta correspondencia representa ejemplos habituales de utilización.

No existe una equivalencia automática entre versión y estado documental.

Una versión `0.x` podrá encontrarse en `En elaboración` o `En revisión` según la madurez real del documento.

Del mismo modo, alcanzar el estado `En revisión` no obligará a utilizar específicamente la versión `0.9`.

La versión `0.9` podrá utilizarse como hito previo a la primera consolidación cuando resulte útil, pero no constituye un paso obligatorio antes de `1.0`.

### 9.2. Versiones `0.x`

Las versiones:

`0.x`

se utilizarán antes de la primera consolidación del documento.

La primera versión podrá comenzar normalmente como:

`0.1`

No será necesario incrementar la versión por cada modificación realizada mientras el documento continúe en construcción.

Por ejemplo, durante la elaboración de `ARQ-000` podrán realizarse:

* incorporación de apartados;
* revisiones;
* correcciones;
* cambios de estructura;
* nuevas referencias;
* y ajustes terminológicos;

manteniendo:

`0.1 — En elaboración`

mientras el documento siga formando parte del mismo ciclo inicial de construcción.

Esto evita utilizar la versión documental como contador de ediciones.

### 9.3. Versiones previas a la primera consolidación

Las versiones:

`0.x`

representan documentos que todavía no han alcanzado su primera versión consolidada principal.

Podrán utilizarse diferentes revisiones cuando resulte útil distinguir hitos significativos durante su elaboración o revisión.

Por ejemplo:

* `0.1` — construcción inicial;
* `0.2` — evolución significativa;
* `0.9` — candidato a consolidación.

Estos valores son orientativos.

No será obligatorio utilizar todas las versiones intermedias ni asociar automáticamente una versión concreta a un estado documental determinado.

Por tanto:

`0.9`

podrá utilizarse como candidato a consolidación cuando resulte útil, pero no constituye un estado obligatorio ni un paso necesario antes de `1.0`.

La relación entre versión y estado deberá representar la situación real del documento.

Las reglas normativas de versionado se encuentran definidas en `NOM-001`.

### 9.4. Versión `1.0`

La versión:

`1.0`

representará normalmente la primera versión:

`Consolidado`

El paso a `1.0` deberá producirse cuando la revisión global haya permitido considerar que:

* el propósito está definido;
* el contenido principal está completo;
* las decisiones principales son suficientemente estables;
* las referencias necesarias están actualizadas;
* no existen contradicciones relevantes conocidas;
* y el documento puede utilizarse como fuente vigente de referencia.

La consolidación no significa que el contenido sea definitivo para toda la vida del proyecto.

Significa que existe una primera versión suficientemente estable sobre la que puede continuar evolucionando la documentación.

### 9.5. Versiones menores posteriores

Una vez consolidado un documento, los cambios compatibles que no alteren de forma fundamental su responsabilidad podrán incrementar la versión menor.

Por ejemplo:

`1.0` → `1.1`

`1.1` → `1.2`

Podrán justificar un incremento menor:

* incorporación de nuevas reglas compatibles;
* ampliación de apartados;
* aclaraciones significativas;
* nuevas referencias;
* adaptación a nuevas necesidades;
* incorporación de casos no contemplados anteriormente;
* o modificaciones que mantengan la responsabilidad y principios fundamentales del documento.

No toda corrección deberá provocar un incremento de versión.

### 9.6. Revisiones posteriores a la consolidación

La primera consolidación establece la versión `1.0`. Desde ese momento, la parte principal permanece siempre en `1`, también ante cambios sustanciales: `1.0`, `1.1`, `1.2` y sucesivas revisiones menores. No se utiliza `2.0` ni se reinicia la numeración en `0.x`.

Los cambios de alcance, principios, convenciones o interpretación exigen revisar y validar su impacto y sus dependencias; mantener `1.x` no dispensa de esa revisión. Cuando continúe la misma responsabilidad, se conservan identificador, nombre e historial. Si aparece una responsabilidad documental diferente, se valorará un nuevo documento con identidad propia, conforme a NOM-001 §14.

### 9.7. Versión e identidad documental

La versión no formará parte de la identidad conceptual del documento.

Por ejemplo:

`NOM-003`

seguirá siendo el mismo documento aunque evolucione, por ejemplo, desde:

`0.1`

hasta:

`1.0`

utilizando o no versiones intermedias `0.x` según resulte necesario.

Por ello, con carácter general, la versión no deberá incorporarse:

* al identificador;
* al nombre físico;
* ni a las referencias ordinarias.

No deberán crearse archivos como:

* `NOM-003-v01-...`
* `NOM-003-v09-...`
* `NOM-003-v10-...`

para conservar cada etapa de evolución ordinaria.

La versión vigente deberá constar en la cabecera.

El historial deberá mantenerse mediante Git.

### 9.8. Relación entre versión documental y Git

La versión documental y el control de versiones mediante Git cumplen responsabilidades diferentes.

La versión documental permite conocer:

* madurez;
* estabilidad;
* compatibilidad conceptual;
* y evolución significativa.

Git permite conocer:

* modificaciones concretas;
* autoría técnica;
* fechas;
* diferencias;
* commits;
* ramas;
* recuperaciones;
* y evolución detallada del archivo.

No deberá incrementarse la versión documental por cada:

* commit;
* corrección;
* guardado;
* cambio de línea;
* modificación de enlace;
* o actualización menor.

Del mismo modo, el número de commits no determinará la versión documental.

### 9.9. Modificaciones durante la elaboración

Las referencias a `0.x` de este apartado corresponden exclusivamente a documentos que todavía no han alcanzado su primera consolidación.

Mientras un documento permanezca:

`En elaboración`

podrá modificarse repetidamente sin necesidad de incrementar continuamente su versión.

La versión inicial:

`0.1`

podrá mantenerse durante todo el desarrollo inicial si no existe una necesidad concreta de identificar hitos intermedios.

Podrán utilizarse otras versiones `0.x` cuando resulte útil conservar hitos relevantes antes de la revisión completa.

Sin embargo, no deberán crearse versiones intermedias únicamente para demostrar que el documento ha recibido modificaciones.

### 9.10. Modificaciones durante la revisión

Mientras un documento se encuentre:

`En revisión`

podrán realizarse todas las correcciones necesarias para alcanzar la consolidación correspondiente.

Estas modificaciones podrán incluir:

* correcciones de coherencia;
* eliminación de contradicciones;
* actualización de referencias;
* revisión terminológica;
* corrección de ejemplos;
* reorganización limitada;
* y aclaraciones.

El estado `En revisión` no requerirá utilizar una versión documental concreta.

Cuando se considere útil identificar un hito previo a la primera consolidación podrá utilizarse una versión `0.x`, incluida `0.9`, pero esta correspondencia no será obligatoria.

Cuando la revisión implique una reconstrucción sustancial que haga que el documento deje de estar preparado para revisión global, podrá volver temporalmente a:

`En elaboración`

La revisión menor deberá valorarse según el alcance real de dicha reconstrucción. Si el documento ya estuvo consolidado, permanecerá en la serie `1.x` y no volverá a `0.x`.

### 9.11. Incremento de versión

El incremento de versión deberá responder a cambios documentales significativos y no a una regla puramente mecánica.

Antes de incrementar la versión deberá considerarse:

* si ha cambiado el significado;
* si se han añadido decisiones relevantes;
* si existen documentos dependientes afectados;
* si cambia la compatibilidad con la versión anterior;
* si se modifica el alcance;
* y si el cambio necesita ser reconocido como un nuevo hito documental.

El criterio principal deberá ser:

**versionar cambios significativos; utilizar Git para conservar cambios técnicos.**

### 9.12. Correcciones sin incremento de versión

Podrán realizarse sin incrementar necesariamente la versión:

* correcciones ortográficas;
* correcciones tipográficas;
* reparación de enlaces;
* ajustes de Markdown;
* actualización de rutas;
* correcciones evidentes de numeración;
* y otros cambios que no alteren el significado.

La fecha:

`Última revisión`

podrá actualizarse cuando la corrección forme parte de una revisión documental real.

No será obligatorio actualizarla por cada modificación mecánica.

### 9.13. Conservación de versiones anteriores

No deberán conservarse copias físicas ordinarias de cada versión dentro de la documentación activa.

Por ejemplo, no deberán mantenerse simultáneamente:

* `ARQ-000-...-v01.md`;
* `ARQ-000-...-v09.md`;
* `ARQ-000-...-v10.md`.

Esto provocaría:

* duplicidad;
* dificultad para identificar la fuente vigente;
* enlaces ambiguos;
* mantenimiento innecesario;
* y riesgo de modificar una versión incorrecta.

Git deberá utilizarse para recuperar estados anteriores cuando sea necesario.

### 9.14. Versiones históricas con valor documental propio

Podrá existir una excepción cuando una versión anterior necesite conservarse explícitamente como artefacto histórico independiente.

Esto podrá ocurrir, por ejemplo, por:

* entrega académica;
* publicación;
* auditoría;
* obligación contractual;
* normativa;
* migración;
* o necesidad de conservar una fotografía documental completa de un momento determinado.

En ese caso deberá mantenerse claramente separada de la documentación activa.

No deberá confundirse con la fuente vigente.

### 9.15. Sustitución de documentos

La sustitución documental no deberá confundirse con el incremento de versión.

Si un documento continúa manteniendo la misma responsabilidad pero evoluciona significativamente, podrá corresponder:

`1.x` → siguiente revisión `1.x`

Si, por el contrario, la responsabilidad se divide, desaparece o pasa a otro documento conceptualmente diferente, podrá ser necesario:

* conservar el documento anterior como `Sustituido`;
* crear uno o varios nuevos identificadores;
* y establecer las relaciones correspondientes.

Por tanto:

**nueva versión ≠ nuevo documento**

y:

**nuevo documento ≠ necesariamente nueva versión del anterior**

### 9.16. División de un documento

Cuando un documento crezca hasta contener responsabilidades claramente independientes podrá dividirse.

En ese caso deberá determinarse:

* qué documento conserva la responsabilidad original;
* qué contenido se traslada;
* qué nuevos identificadores son necesarios;
* qué referencias deben actualizarse;
* y si el documento original continúa vigente o queda sustituido.

La división no deberá realizarse únicamente por longitud.

Deberá responder principalmente a separación de responsabilidades.

### 9.17. Fusión de documentos

Cuando varios documentos representen responsabilidades que resulte más coherente mantener juntas podrán fusionarse.

Deberá decidirse cuál será la identidad documental resultante.

Los documentos que dejen de utilizarse podrán marcarse como:

`Sustituido`

y deberán referenciar el documento resultante cuando sea necesario conservar su trazabilidad.

Los identificadores retirados no deberán reutilizarse.

### 9.18. Cambio de título

Un cambio de título no requerirá necesariamente un incremento de versión.

Podrá realizarse cuando:

* mejore la precisión;
* corrija terminología;
* elimine ambigüedad;
* o represente mejor una responsabilidad que no ha cambiado sustancialmente.

Cuando el cambio de título refleje una transformación profunda de propósito deberá analizarse si corresponde:

* siguiente revisión menor dentro de `1.x`;
* o nuevo documento.

### 9.19. Cambio de ubicación

El traslado de un documento dentro del árbol no deberá provocar por sí solo:

* incremento de versión;
* cambio de identificador;
* ni cambio de estado.

Sí deberá provocar la revisión de:

* enlaces;
* README;
* índices;
* referencias relativas;
* y navegación.

La identidad documental deberá permanecer estable mientras permanezca estable la responsabilidad del documento.

### 9.20. Versionado y documentos relacionados

Cuando una nueva versión de un documento modifique reglas utilizadas por otros documentos deberá revisarse el impacto sobre estos.

No será obligatorio incrementar automáticamente la versión de todos los documentos relacionados.

Deberán actualizarse únicamente aquellos cuyo contenido haya quedado afectado.

Esta regla será especialmente importante para documentos como:

* `ARQ-000`;
* `NOM-000`;
* `NOM-001`;
* `NOM-002`;
* `NOM-003`;

porque pueden actuar como referencia para numerosos documentos posteriores.

### 9.21. Versionado y dependencias

Cuando cambie significativamente una dependencia deberá comprobarse si el documento dependiente continúa siendo compatible.

Podrán darse tres situaciones:

1. el cambio no afecta al documento dependiente;
2. requiere una corrección compatible;
3. obliga a revisar decisiones o contenido relevante.

Solo las dos últimas requerirán modificación del documento dependiente.

El incremento de su versión dependerá del alcance de dicha modificación.

### 9.22. Versionado y ADR

Cuando una modificación sustancial esté motivada por una decisión arquitectónica relevante deberá valorarse la creación de un ADR.

El ADR podrá conservar:

* situación anterior;
* problema detectado;
* alternativas;
* decisión;
* consecuencias;
* y motivo del cambio.

La versión documental mostrará que el documento evolucionó.

El ADR explicará, cuando sea necesario, por qué evolucionó.

---

## 10. Referencias y enlaces

Las referencias y enlaces permiten relacionar documentos y artefactos diferentes sin duplicar innecesariamente su contenido.

Su utilización deberá facilitar:

* navegación;
* trazabilidad;
* localización;
* identificación de dependencias;
* reutilización de conocimiento;
* mantenimiento;
* y comprensión de las relaciones existentes entre las diferentes áreas del proyecto.

Deberá distinguirse entre:

* la **identidad conceptual** del elemento referenciado;
* y su **ubicación física**.

El identificador documental deberá utilizarse para mantener una referencia conceptual estable.

El enlace permitirá acceder directamente a la ubicación física vigente.

Ambos mecanismos deberán utilizarse de forma complementaria cuando resulte útil.

Una referencia no implica necesariamente una dependencia.

Del mismo modo, la existencia de un enlace entre dos documentos no determina por sí sola la naturaleza de la relación existente entre ellos.

La relación deberá interpretarse según:

* el contexto;
* la cabecera;
* la trazabilidad;
* o la documentación específica correspondiente.

Las reglas concretas de representación de referencias y enlaces documentales se encuentran definidas en `NOM-001 — Nomenclatura documental`.

### 10.1. Referencias por identificador

Los documentos identificados deberán poder referenciarse mediante su identificador estable.

Ejemplos:

* `ARQ-000`;
* `NOM-001`;
* `RF-023`;
* `CU-001`;
* `ADR-005`.

La referencia mediante identificador será especialmente adecuada cuando sea necesario mantener una relación independiente de la ubicación física del documento.

Podrá utilizarse en:

* texto;
* tablas;
* matrices de trazabilidad;
* cabeceras;
* modelos;
* diagramas;
* requisitos;
* casos de uso;
* decisiones;
* pruebas;
* comentarios;
* y otros artefactos.

Cuando el identificador por sí solo no proporcione suficiente contexto, deberá acompañarse del título.

Por ejemplo:

`NOM-001 — Nomenclatura documental`

La primera referencia significativa a un documento deberá proporcionar información suficiente para que el lector pueda identificarlo razonablemente.

Las referencias posteriores podrán utilizar únicamente el identificador cuando no exista ambigüedad.

El identificador no deberá sustituirse por una ruta física como mecanismo conceptual de referencia.

Por ejemplo, deberá preferirse conceptualmente:

`NOM-001`

frente a una referencia basada únicamente en:

`documentacion/01-nomenclatura/NOM-001-Nomenclatura-Documental.md`

La ruta puede cambiar.

La identidad documental deberá permanecer estable.

### 10.2. Enlaces Markdown relativos

Cuando una referencia deba permitir navegación directa entre documentos del repositorio se utilizarán preferentemente enlaces Markdown relativos.

La forma visible del enlace deberá identificar suficientemente el destino.

Se utilizará preferentemente:

`[NOM-001 — Nomenclatura documental](ruta-relativa-al-documento.md)`

frente a expresiones genéricas como:

* `aquí`;
* `ver`;
* `más información`;
* `documento`;
* `enlace`.

El enlace deberá seguir siendo comprensible incluso cuando se lea únicamente su texto visible.

Los enlaces relativos serán preferentes para documentación perteneciente al mismo repositorio porque permiten mantener la navegación sin depender de:

* dominio;
* servidor;
* URL pública;
* rama remota;
* o ubicación absoluta de una copia local.

Cuando la información relevante se encuentre en una sección determinada podrá enlazarse directamente al apartado correspondiente mediante su ancla Markdown cuando resulte estable y útil.

La referencia deberá continuar permitiendo identificar también el documento de destino.

### 10.3. Referencias desde README.md

Los archivos `README.md` deberán utilizar enlaces como mecanismo principal de navegación hacia el contenido de la rama que representan.

Un README podrá enlazar directamente a:

* documentos;
* subramas;
* artefactos;
* modelos;
* diagramas;
* fuentes relevantes;
* o README de niveles inferiores.

Cuando el destino sea un documento identificado deberá utilizarse preferentemente:

**identificador + título + enlace**

Ejemplo conceptual:

`[ARQ-000 — Marco de documentación y gobierno de la arquitectura](...)`

Los README no deberán limitarse a mostrar nombres de archivos sin enlace cuando dichos archivos puedan ser accedidos directamente.

Tampoco deberán reproducir innecesariamente el contenido completo de los documentos enlazados.

Su responsabilidad será proporcionar:

* contexto;
* clasificación;
* orientación;
* recorridos de lectura;
* y acceso directo.

Cuando un documento cambie de ubicación deberá revisarse especialmente si está enlazado desde uno o varios README.

### 10.4. Documentos relacionados

Los documentos podrán mantener relaciones relevantes sin que exista entre ellos una dependencia directa.

Estas relaciones podrán representarse mediante el campo:

`Documentos relacionados`

de la cabecera.

Podrán considerarse documentos relacionados aquellos que:

* pertenecen al mismo ámbito;
* desarrollan aspectos complementarios;
* representan niveles diferentes de un mismo conocimiento;
* contienen información necesaria para ampliar contexto;
* mantienen trazabilidad;
* o pueden resultar útiles para continuar la navegación.

Por ejemplo, un documento de dominio podrá estar relacionado con:

* requisitos;
* reglas de negocio;
* actores;
* procesos;
* casos de uso;
* decisiones;
* y modelos UML.

La existencia de estas relaciones no significa que toda la documentación relacionada deba incluirse en la cabecera.

La cabecera deberá contener únicamente las relaciones principales que aporten valor inmediato para comprender o navegar desde el documento.

Las relaciones más detalladas deberán mantenerse mediante los mecanismos específicos de trazabilidad.

Cuando el documento relacionado exista dentro del repositorio deberá enlazarse preferentemente.

### 10.5. Referencias a artefactos técnicos

La documentación podrá necesitar referenciar artefactos que no constituyan documentos Markdown identificados.

Entre ellos podrán encontrarse:

* diagramas;
* modelos de Visual Paradigm;
* imágenes;
* esquemas;
* archivos de base de datos;
* scripts;
* configuraciones;
* código;
* archivos de intercambio;
* plantillas;
* informes generados;
* resultados de pruebas;
* o artefactos producidos por herramientas externas.

Estas referencias deberán permitir identificar razonablemente:

* qué artefacto se utiliza;
* dónde se encuentra;
* qué responsabilidad tiene;
* y qué relación mantiene con el documento.

Cuando el artefacto disponga de una identidad propia definida por otra convención deberá utilizarse dicha identidad.

Por ejemplo, un caso de uso podrá relacionarse posteriormente con:

* su diagrama de secuencia;
* clases participantes;
* diagramas UML;
* pruebas;
* y elementos de implementación.

La relación deberá expresarse sin convertir necesariamente cada artefacto técnico en un documento independiente.

Un archivo generado a partir de una fuente editable no deberá considerarse automáticamente la fuente principal.

Por ejemplo, cuando exista:

* un modelo editable;
* y una imagen exportada del modelo;

deberá quedar claro cuál de ellos constituye la fuente mantenible.

Los artefactos binarios o dependientes de herramientas deberán acompañarse de documentación suficiente cuando su contenido no pueda comprenderse razonablemente sin disponer de la herramienta correspondiente.

Las futuras convenciones específicas para:

* diagramas;
* modelos UML;
* código;
* base de datos;
* aplicaciones;
* y demás artefactos técnicos;

deberán mantenerse en sus normas especializadas.

### 10.6. Cambios de ubicación

El cambio de ubicación física de un documento o artefacto no deberá modificar automáticamente su identidad.

Cuando un documento identificado sea trasladado deberá conservar normalmente:

* identificador;
* responsabilidad;
* versión;
* estado;
* y trazabilidad conceptual.

Sin embargo, deberán revisarse las referencias dependientes de su ruta.

Deberán comprobarse especialmente:

* enlaces Markdown relativos;
* README;
* índices;
* cabeceras;
* documentos relacionados;
* dependencias;
* referencias desde otros documentos;
* enlaces a apartados;
* y referencias desde artefactos técnicos.

La reorganización documental no deberá dejar enlaces rotos deliberadamente.

Cuando un movimiento afecte a numerosos documentos deberá realizarse una revisión de navegación después de completar la reorganización.

El sistema de control de versiones permitirá conservar el historial técnico del traslado.

No será necesario conservar una copia del documento en la ubicación anterior únicamente para mantener enlaces antiguos cuando todos los enlaces controlados por el proyecto puedan actualizarse.

Cuando existan referencias externas que no puedan modificarse deberá valorarse si es necesario mantener algún mecanismo de compatibilidad.

La solución deberá analizarse según:

* importancia de las referencias externas;
* estabilidad de la publicación;
* coste de mantenimiento;
* y capacidad de redirección del medio utilizado.

La estructura física deberá poder evolucionar sin convertir las rutas actuales en identificadores permanentes.

---

## 11. Trazabilidad

La trazabilidad permite relacionar los distintos elementos del proyecto para comprender:

* de dónde procede una necesidad;
* qué conceptos y reglas la condicionan;
* qué procesos y actores participan;
* cómo se representa en el diseño;
* cómo se implementa;
* cómo se valida;
* y qué decisiones relevantes han influido en su evolución.

La trazabilidad no deberá interpretarse como una obligación de crear una cadena rígida y completa para todos los elementos.

Su profundidad deberá ser proporcional a:

* importancia;
* complejidad;
* impacto;
* riesgo;
* necesidad de mantenimiento;
* y valor de la relación para comprender el sistema.

El objetivo será disponer de relaciones suficientes para poder analizar el impacto de los cambios y reconstruir razonablemente el camino entre las necesidades funcionales y su materialización técnica.

La trazabilidad deberá evitar la duplicación de información.

Cada elemento deberá mantener su definición en su fuente principal y relacionarse con los demás mediante:

* identificadores;
* enlaces;
* referencias;
* tablas;
* matrices;
* modelos;
* diagramas;
* metadatos;
* o mecanismos equivalentes.

### 11.1. Objetivo de la trazabilidad

La trazabilidad deberá permitir responder, cuando resulte necesario, a preguntas como:

* ¿qué necesidad origina este requisito?;
* ¿qué conceptos del dominio están implicados?;
* ¿qué reglas condicionan el comportamiento?;
* ¿qué actores participan?;
* ¿qué proceso contiene esta actividad?;
* ¿qué casos de uso desarrollan el requisito?;
* ¿qué configuración puede modificar su comportamiento?;
* ¿qué normativa lo condiciona?;
* ¿qué sistema externo interviene?;
* ¿qué decisiones arquitectónicas han influido?;
* ¿qué elementos de diseño lo materializan?;
* ¿qué implementación lo resuelve?;
* ¿qué pruebas comprueban su cumplimiento?;
* y ¿qué otros elementos podrían verse afectados por un cambio?

La trazabilidad deberá facilitar especialmente:

* análisis de impacto;
* mantenimiento;
* revisión;
* evolución normativa;
* modificación de requisitos;
* incorporación de nuevas implantaciones;
* detección de inconsistencias;
* y justificación del diseño.

No será necesario representar todas las relaciones en un único documento o matriz global.

Podrán existir diferentes mecanismos de trazabilidad especializados según el ámbito.

### 11.2. Visión y alcance

La visión y alcance constituyen uno de los niveles iniciales desde los que pueden originarse necesidades más concretas.

Los objetivos, límites y capacidades generales definidos en este ámbito podrán relacionarse posteriormente con:

* dominio;
* requisitos;
* reglas de negocio;
* procesos;
* actores;
* casos de uso;
* configuración;
* extensibilidad;
* interoperabilidad;
* y decisiones.

Un objetivo general no deberá transformarse necesariamente en un único requisito.

Podrá originar varios requisitos o afectar transversalmente a diferentes áreas.

Del mismo modo, un requisito podrá contribuir a varios objetivos.

La trazabilidad deberá permitir comprender estas relaciones sin imponer correspondencias uno a uno.

Cuando una funcionalidad quede fuera del alcance deberá resultar posible identificar dicha condición para evitar que sea interpretada posteriormente como una omisión accidental.

La visión y el alcance no necesitan disponer necesariamente de una rama documental independiente.

Podrán encontrarse distribuidos entre documentos de gobierno, dominio, requisitos u otras fuentes responsables cuando dicha distribución permita mantener correctamente su significado y trazabilidad.

### 11.3. Dominio

Los elementos del dominio deberán poder relacionarse con aquellos documentos que utilicen o condicionen sus conceptos.

Dentro del proyecto actual, las responsabilidades principales del dominio se distribuyen entre:

| Documento | Responsabilidad principal                                    |
|-----------|--------------------------------------------------------------|
| `DOM-000` | Visión general y mapa del dominio.                           |
| `DOM-001` | Vocabulario y significado canónico de los conceptos.         |
| `DOM-002` | Reglas de negocio del dominio.                               |
| `DOM-003` | Relaciones, responsabilidades y cardinalidades conceptuales. |

La trazabilidad hacia el dominio deberá utilizar la fuente responsable correspondiente y no asumir que toda la información conceptual debe mantenerse en un único documento.

Un concepto de dominio podrá estar relacionado con:

* requisitos;
* reglas de negocio;
* actores;
* procesos;
* casos de uso;
* configuración;
* normativa;
* interoperabilidad;
* clases UML;
* modelos de datos;
* y decisiones.

La relación entre concepto de dominio y elemento técnico no deberá interpretarse automáticamente como equivalencia.

Por ejemplo:

* un concepto no implica necesariamente una clase;
* una clase no implica necesariamente una tabla;
* y una tabla no implica necesariamente un concepto independiente del dominio.

La trazabilidad deberá permitir comprender las transformaciones realizadas entre niveles.

Cuando un término cambie de significado o se divida en varios conceptos deberá revisarse el impacto sobre todos los elementos que lo referencian.

### 11.4. Requisitos

Los requisitos constituirán uno de los principales puntos de trazabilidad entre la necesidad funcional y su posterior realización.

Un requisito podrá relacionarse con:

* visión y alcance;
* conceptos del dominio;
* reglas de negocio;
* actores;
* procesos;
* casos de uso;
* configuración;
* extensibilidad;
* normativa;
* interoperabilidad;
* diseño;
* implementación;
* pruebas;
* y decisiones.

Un requisito no deberá indicar necesariamente cómo debe implementarse.

Su trazabilidad hacia elementos técnicos se establecerá posteriormente cuando existan decisiones de diseño.

La existencia de un requisito no implica necesariamente:

* un único caso de uso;
* una única clase;
* una única pantalla;
* una única tabla;
* un único endpoint;
* ni una única prueba.

Podrán existir relaciones:

* uno a uno;
* uno a muchos;
* muchos a uno;
* o muchos a muchos.

Cuando un requisito sea modificado deberá poder determinarse razonablemente qué elementos dependientes necesitan revisión.

### 11.5. Reglas de negocio

Las reglas de negocio deberán poder relacionarse con todos los elementos cuyo comportamiento condicionen.

Una regla podrá afectar simultáneamente a:

* varios requisitos;
* distintos procesos;
* diferentes casos de uso;
* varias entidades del dominio;
* configuraciones;
* normativa;
* validaciones;
* implementación;
* y pruebas.

La regla deberá mantenerse definida en su fuente principal.

Los demás documentos deberán referenciarla cuando su comportamiento dependa de ella.

Cuando una regla cambie deberá revisarse especialmente:

* requisitos relacionados;
* procesos;
* casos de uso;
* validaciones;
* pruebas;
* e implementación.

Las reglas derivadas de normativa deberán mantener además trazabilidad hacia la fuente normativa correspondiente.

Actualmente, las reglas de negocio generales del dominio identificadas mediante la estructura interna:

`RN-<AREA>-<NNN>`

tienen como fuente principal:

`[DOM-002 — Reglas de negocio del dominio](../02-dominio/DOM-002-Reglas-Negocio-Dominio.md)`.

La utilización de estos identificadores internos no implica que cada regla deba mantenerse en un archivo independiente ni que deba existir una rama física exclusiva para reglas de negocio.

Los documentos pertenecientes específicamente a la familia documental `RN` utilizarán identificadores `RN-NNN` conforme a `NOM-001`.

### 11.6. Actores, procesos y casos de uso

Actores, procesos y casos de uso representan perspectivas complementarias del comportamiento del sistema.

La trazabilidad entre ellos deberá permitir comprender:

* quién participa;
* en qué proceso;
* con qué objetivo;
* mediante qué interacción con el sistema;
* y bajo qué condiciones.

Un actor podrá participar en múltiples procesos y casos de uso.

Un proceso podrá involucrar:

* varios actores;
* varios requisitos;
* diferentes reglas;
* y múltiples casos de uso.

Un caso de uso podrá formar parte de uno o varios procesos y satisfacer total o parcialmente uno o varios requisitos.

No deberá asumirse una relación uno a uno entre proceso y caso de uso.

Cuando el volumen de casos de uso lo justifique, podrán organizarse en documentos o subramas adicionales sin alterar sus relaciones conceptuales.

Los casos de uso deberán constituir posteriormente una de las principales entradas para el diseño de comportamiento.

Podrán relacionarse con:

* diagramas de secuencia;
* colaboraciones entre clases;
* componentes;
* interfaces;
* operaciones;
* servicios;
* y pruebas.

De forma general podrá existir una cadena de trazabilidad como:

**requisito → proceso y actores → caso de uso → realización del caso de uso → diseño UML → implementación → prueba**

Esta cadena es orientativa.

No todos los casos requerirán todos los pasos ni deberán utilizar exactamente la misma representación.

### 11.7. Configuración y extensibilidad

Los elementos configurables y extensibles deberán mantener trazabilidad con las necesidades que justifican su variabilidad.

Una configuración podrá estar relacionada con:

* requisitos;
* reglas;
* procesos;
* casos de uso;
* implantaciones;
* normativa;
* interoperabilidad;
* y decisiones.

La trazabilidad deberá permitir distinguir:

* comportamiento común;
* comportamiento configurable;
* comportamiento extensible;
* y comportamiento particular de una implantación.

Cuando una funcionalidad pueda ejecutarse mediante alternativas diferentes, deberá poder conocerse qué configuración selecciona cada comportamiento.

Por ejemplo, cuando un procedimiento pueda realizarse:

* manualmente;
* semiautomáticamente;
* o automáticamente;

la documentación deberá permitir relacionar cada alternativa con la configuración que determina su utilización.

Los puntos de extensión deberán poder relacionarse con:

* necesidad que los origina;
* ámbito extensible;
* restricciones;
* y mecanismos de implementación posteriores.

Cuando la configuración corresponda al mecanismo funcional consolidado mediante `Configuracion` y `Empresa`, deberá respetarse la definición establecida en la documentación de dominio.

En particular, la arquitectura documental no deberá introducir jerarquías o ámbitos de configuración que contradigan las reglas funcionales establecidas en `DOM-000`, `DOM-002` y `DOM-003`.

Los mecanismos técnicos de configuración podrán disponer de otros ámbitos cuando pertenezcan a responsabilidades distintas y se documenten expresamente.

### 11.8. Normativa

Los elementos condicionados por normativa deberán mantener trazabilidad hacia la fuente externa correspondiente.

La cadena podrá incluir:

**fuente normativa → interpretación → requisito o regla → proceso/caso de uso → diseño → implementación → prueba**

No deberá confundirse el texto original de la fuente con la interpretación realizada por el proyecto.

Cuando una decisión sea consecuencia directa de una obligación normativa deberá quedar identificada dicha relación.

Cuando exista margen de interpretación deberá diferenciarse:

* obligación externa;
* interpretación;
* alternativa considerada;
* y decisión adoptada.

Esta separación facilitará revisar el sistema cuando:

* cambie una norma;
* aparezca una nueva versión;
* se publique una aclaración;
* o una implantación esté sometida a requisitos regulatorios diferentes.

### 11.9. Interoperabilidad

Las integraciones e intercambios externos deberán mantener trazabilidad entre:

* necesidad funcional;
* sistema externo;
* formato;
* datos intercambiados;
* reglas de transformación;
* procesos;
* configuración;
* implementación;
* y pruebas.

Cuando exista un procedimiento manual y una alternativa automática para el mismo intercambio, ambos deberán poder relacionarse con la misma necesidad funcional sin considerarse necesariamente procesos independientes sin relación.

La documentación deberá permitir conocer:

* qué información se intercambia;
* con quién;
* por qué;
* mediante qué mecanismo;
* qué alternativas existen;
* y qué configuración determina su utilización.

Los cambios de una API, formato o sistema externo deberán permitir identificar los elementos internos potencialmente afectados.

### 11.10. Diseño e implementación

La trazabilidad hacia diseño e implementación deberá permitir relacionar las necesidades documentadas con los elementos técnicos que las materializan.

Podrán establecerse relaciones con:

* clases;
* atributos;
* operaciones;
* asociaciones;
* diagramas;
* componentes;
* servicios;
* modelos de datos;
* tablas;
* columnas;
* APIs;
* pantallas;
* procesos técnicos;
* y código.

Estas relaciones no deberán convertir la documentación funcional en documentación técnica.

Cada nivel deberá conservar su responsabilidad.

Por ejemplo:

un requisito podrá relacionarse con un caso de uso;

el caso de uso podrá relacionarse con uno o varios diagramas de secuencia;

el diagrama de secuencia podrá mostrar la colaboración entre clases;

las clases podrán posteriormente relacionarse con elementos de implementación.

Los diagramas de secuencia deberán utilizarse cuando aporten valor para representar:

* orden temporal de interacciones;
* responsabilidades entre participantes;
* mensajes;
* alternativas;
* condiciones;
* y realización de determinados casos de uso.

No será necesario crear un diagrama de secuencia para cada caso de uso.

Deberán priorizarse aquellos donde la interacción resulte suficientemente compleja o relevante para justificar la representación.

Los diagramas de secuencia de análisis y diseño deberán mantenerse diferenciados, cuando sea necesario, de diagramas puramente técnicos ligados a una implementación concreta.

La trazabilidad deberá permitir evolucionar desde representaciones independientes de tecnología hacia diseños técnicos sin perder el origen funcional de las decisiones.

### 11.11. Pruebas

Las pruebas deberán mantener trazabilidad con los elementos que pretenden validar.

Podrán relacionarse con:

* requisitos;
* reglas de negocio;
* casos de uso;
* procesos;
* normativa;
* configuraciones;
* interoperabilidad;
* decisiones;
* y elementos técnicos.

Un requisito podrá necesitar múltiples pruebas.

Una prueba podrá validar simultáneamente varias reglas o requisitos cuando resulte razonable.

Deberá evitarse crear una correspondencia artificial uno a uno cuando no represente la realidad.

La trazabilidad de pruebas deberá permitir conocer:

* qué comportamiento se valida;
* bajo qué condiciones;
* con qué resultado esperado;
* y qué parte del sistema está siendo comprobada.

Cuando un requisito o regla cambie deberá revisarse si las pruebas asociadas continúan siendo válidas.

Las pruebas deberán permitir verificar tanto:

* comportamiento ordinario;
* como excepciones, límites y alternativas relevantes.

Las capacidades configurables deberán probarse en aquellos estados o combinaciones cuya importancia lo justifique.

### 11.12. Decisiones

Las decisiones relevantes deberán mantener trazabilidad hacia los elementos que:

* las originan;
* consideran;
* modifican;
* o resultan afectados por ellas.

Un ADR podrá relacionarse con:

* requisitos;
* reglas;
* normativa;
* arquitectura;
* diseño;
* tecnologías;
* interoperabilidad;
* seguridad;
* persistencia;
* sincronización;
* configuración;
* o cualquier otro ámbito relevante.

La existencia de trazabilidad hacia una decisión permitirá comprender no solo:

**qué se hizo**

sino también:

**por qué se hizo**

Cuando una decisión sea sustituida deberá mantenerse la relación entre:

* decisión anterior;
* nueva decisión;
* elementos afectados;
* y consecuencias de la sustitución.

No deberá utilizarse un ADR para reproducir cada relación de trazabilidad ordinaria.

Su finalidad será conservar el razonamiento cuando este tenga valor arquitectónico o histórico.

### 11.13. Granularidad de la trazabilidad

La trazabilidad deberá mantenerse con un nivel de detalle útil y sostenible.

No deberá exigirse que cada:

* atributo;
* método;
* campo;
* línea de código;
* elemento gráfico;
* o prueba secundaria;

disponga necesariamente de una relación documental individual.

El nivel adecuado dependerá de:

* impacto;
* riesgo;
* necesidad de mantenimiento;
* complejidad;
* regulación;
* y valor para comprender el sistema.

La trazabilidad excesivamente granular puede generar más coste de mantenimiento que valor.

La ausencia completa de trazabilidad puede impedir comprender el impacto de los cambios.

Deberá buscarse un equilibrio entre ambos extremos.

### 11.14. Matrices de trazabilidad

Cuando el número de relaciones dificulte su consulta mediante referencias individuales podrán utilizarse matrices de trazabilidad.

Una matriz podrá relacionar, por ejemplo:

| Origen      | Destino               |
|-------------|-----------------------|
| Requisito   | Caso de uso           |
| Requisito   | Regla de negocio      |
| Caso de uso | Diagrama de secuencia |
| Caso de uso | Prueba                |
| Norma       | Requisito             |
| ADR         | Elemento afectado     |

Las matrices deberán actuar como mecanismos de navegación y análisis.

No deberán convertirse en una segunda fuente de definición de los elementos relacionados.

### 11.15. Trazabilidad bidireccional

Cuando resulte importante deberá ser posible recorrer una relación en ambos sentidos.

Por ejemplo:

**requisito → caso de uso**

permitirá conocer qué caso de uso materializa el requisito.

**caso de uso → requisito**

permitirá conocer por qué existe el caso de uso.

No será necesario duplicar físicamente todas las relaciones en ambos documentos si existe un mecanismo que permita mantener la navegación de forma suficiente.

La solución deberá minimizar el riesgo de inconsistencias.

### 11.16. Trazabilidad y cambios

Cuando se modifique un elemento relevante deberán revisarse sus relaciones principales.

El análisis de impacto deberá permitir determinar:

* qué documentos pueden necesitar actualización;
* qué decisiones pueden quedar afectadas;
* qué diseño debe revisarse;
* qué implementación puede necesitar cambios;
* y qué pruebas deberán repetirse o modificarse.

La trazabilidad deberá utilizarse como herramienta de evolución y no únicamente como documentación retrospectiva.

---

## 12. Clasificación de variabilidad

La documentación deberá permitir distinguir qué elementos pertenecen al núcleo común del proyecto y cuáles pueden variar según configuración, extensión, implantación o condicionantes regulatorios.

Esta clasificación tiene como objetivo evitar que:

* decisiones locales se incorporen accidentalmente al proyecto base;
* configuraciones se modelen como comportamientos rígidos;
* extensiones previstas se conviertan en modificaciones estructurales;
* requisitos regulatorios se interpreten como reglas universales;
* o elementos comunes se dupliquen innecesariamente entre implantaciones.

La clasificación de variabilidad podrá aplicarse a:

* requisitos;
* reglas de negocio;
* procesos;
* casos de uso;
* configuraciones;
* puntos de extensión;
* elementos del dominio;
* interoperabilidad;
* normativa;
* decisiones;
* diseño;
* e implementación.

Las categorías definidas por este documento son:

* `CORE`
* `CONFIG`
* `EXT`
* `LOCAL`
* `REG`

Estas categorías describen una característica del elemento documentado.

La clasificación `CONFIG` utilizada en este apartado constituye una clasificación arquitectónica de variabilidad.

No deberá confundirse automáticamente con el concepto funcional `Configuracion` definido en el dominio.

Un elemento podrá clasificarse como `CONFIG` porque su comportamiento sea configurable aunque el mecanismo técnico o funcional utilizado para resolver dicha variabilidad no corresponda directamente a una instancia de `Configuracion`.

Cuando exista una relación directa con el concepto de dominio `Configuracion`, deberán respetarse las reglas definidas en `DOM-000`, `DOM-002` y `DOM-003`.

No constituyen familias documentales ni implican la existencia de un documento independiente para cada elemento clasificado.

No sustituyen a:

* la familia documental;
* el estado;
* la versión;
* la prioridad;
* ni la trazabilidad.

### 12.1. CORE — Núcleo común

La clasificación:

`CORE`

se utilizará para identificar elementos que forman parte del comportamiento, conocimiento o estructura común del proyecto base.

Un elemento `CORE` deberá ser aplicable con carácter general a las implantaciones que utilicen el sistema, salvo que exista una particularización expresamente definida.

Podrán considerarse `CORE`, entre otros:

* conceptos fundamentales del dominio;
* comportamientos esenciales;
* reglas comunes;
* procesos generales;
* capacidades necesarias para el funcionamiento básico;
* estructuras compartidas;
* y principios arquitectónicos generales.

La clasificación `CORE` no significa que el elemento sea inmutable.

Un elemento del núcleo común podrá evolucionar cuando cambien:

* necesidades generales;
* dominio;
* arquitectura;
* normativa de aplicación transversal;
* o decisiones relevantes del proyecto.

La modificación deberá realizarse en la fuente común y no de forma independiente en cada implantación.

### 12.2. CONFIG — Configurable

La clasificación:

`CONFIG`

se utilizará cuando el comportamiento o valor de un elemento pueda variar mediante configuración sin necesidad de modificar estructuralmente el proyecto.

Un elemento configurable deberá permitir seleccionar entre alternativas previamente contempladas.

Podrán formar parte de esta categoría:

* activación o desactivación de capacidades;
* valores por defecto;
* políticas;
* opciones;
* límites configurables;
* mecanismos alternativos;
* prioridades;
* formatos seleccionables;
* y comportamientos ajustables.

Por ejemplo, si un intercambio documental puede realizarse mediante:

* procedimiento manual;
* procedimiento semiautomático;
* procedimiento automático;

y la implantación puede elegir qué mecanismos están habilitados, dicha capacidad deberá considerarse configurable.

La clasificación `CONFIG` deberá permitir conocer, cuando corresponda:

* valor por defecto;
* ámbito de configuración;
* niveles de sobrescritura;
* restricciones;
* alternativas permitidas;
* y consecuencias de cada valor.

La configuración no deberá utilizarse para ocultar diferencias funcionales que realmente requieran una extensión o una particularización independiente.

### 12.3. EXT — Extensible

La clasificación:

`EXT`

se utilizará cuando un elemento esté diseñado expresamente para admitir nuevas alternativas o incorporaciones futuras sin necesitar una modificación estructural significativa.

La extensibilidad representa la capacidad de crecimiento del sistema.

Podrán considerarse extensibles:

* catálogos de tipos;
* categorías;
* modalidades;
* formatos;
* proveedores;
* integraciones;
* clases de documentos;
* tipos de práctica;
* ubicaciones;
* o cualquier conjunto cuya ampliación futura forme parte de la previsión del dominio.

Un elemento `EXT` no deberá interpretarse como una lista cerrada únicamente porque inicialmente contenga pocos valores.

Por ejemplo, si existen inicialmente determinados tipos de documento, prácticas o ubicaciones, la arquitectura deberá permitir incorporar nuevos elementos cuando el dominio lo requiera.

La clasificación `EXT` deberá diferenciarse de `CONFIG`.

Un elemento:

`CONFIG`

permite normalmente seleccionar o ajustar opciones existentes.

Un elemento:

`EXT`

permite incorporar nuevas posibilidades dentro de un mecanismo diseñado para crecer.

Ambas características podrán coexistir.

### 12.4. LOCAL — Particular de una implantación

La clasificación:

`LOCAL`

se utilizará para identificar elementos que pertenecen exclusivamente a una implantación determinada y no forman parte necesariamente del proyecto base.

Podrán ser locales:

* reglas particulares;
* configuraciones exclusivas;
* procedimientos propios;
* integraciones específicas;
* formatos internos;
* requisitos organizativos;
* denominaciones;
* datos maestros;
* o comportamientos que solo tengan sentido para una organización concreta.

La documentación local deberá mantenerse diferenciada del conocimiento común.

No deberá incorporarse al núcleo `CORE` únicamente porque exista en la primera implantación desarrollada.

Esta separación es especialmente importante cuando el proyecto inicial se desarrolla para una organización concreta pero se desea mantener capacidad de reutilización posterior.

Un elemento local podrá evolucionar posteriormente hacia:

* `CORE`;
* `CONFIG`;
* o `EXT`;

si se descubre que representa una necesidad común o generalizable.

Dicha incorporación deberá realizarse de forma consciente.

### 12.5. REG — Condicionado regulatoriamente

La clasificación:

`REG`

se utilizará cuando un elemento esté condicionado por:

* legislación;
* normativa;
* reglamentos;
* resoluciones;
* instrucciones oficiales;
* procedimientos administrativos;
* organismos;
* o cualquier otra fuente externa con capacidad de condicionar el comportamiento del sistema.

Un elemento `REG` deberá mantener trazabilidad hacia la fuente correspondiente.

La clasificación no significa necesariamente que el elemento sea obligatorio para todas las implantaciones.

Su aplicación podrá depender de:

* territorio;
* organismo;
* actividad;
* periodo;
* tipo de trámite;
* o ámbito concreto.

Deberá distinguirse entre:

* requisito impuesto externamente;
* interpretación realizada por el proyecto;
* y solución adoptada.

Cuando cambie la fuente regulatoria deberán poder identificarse los elementos clasificados como `REG` potencialmente afectados.

### 12.6. Combinación de clasificaciones

Las categorías de variabilidad no serán necesariamente excluyentes.

Un mismo elemento podrá pertenecer simultáneamente a varias categorías cuando describan aspectos diferentes de su comportamiento.

Por ejemplo:

`CORE + CONFIG`

podrá representar una capacidad común del proyecto cuyo comportamiento pueda configurarse.

`CORE + EXT`

podrá representar una estructura común diseñada para admitir nuevos elementos.

`CORE + REG`

podrá representar un comportamiento común cuya existencia esté condicionada por normativa general.

`CONFIG + REG`

podrá representar una opción configurable cuyo valor permitido dependa de normativa.

`EXT + REG`

podrá representar un catálogo extensible cuyos elementos procedan de fuentes regulatorias.

`LOCAL + REG`

podrá representar un requisito particular de una implantación derivado de normativa aplicable únicamente a su ámbito.

La combinación deberá utilizarse cuando aporte información real.

No deberán asignarse múltiples clasificaciones únicamente para intentar cubrir cualquier posibilidad futura.

### 12.7. CORE como referencia del proyecto base

Los elementos clasificados como `CORE` deberán formar parte de la documentación principal del proyecto base.

Las implantaciones deberán partir de este conocimiento común.

Cuando una implantación necesite modificar un comportamiento `CORE` deberá analizarse si:

* realmente es una configuración;
* constituye una extensión;
* representa una particularización local;
* o revela que la definición común necesita revisarse.

No deberá copiarse el elemento `CORE` dentro de cada implantación para modificarlo independientemente.

### 12.8. CONFIG y mecanismos de configuración

Un elemento clasificado como `CONFIG` podrá depender de uno o varios mecanismos de configuración según la responsabilidad funcional o técnica correspondiente.

La clasificación `CONFIG` no determina por sí misma:

* dónde se almacena la configuración;
* qué entidad la define;
* qué ámbitos admite;
* qué valores pueden sobrescribirse;
* ni qué regla de precedencia se utiliza.

Cuando el mecanismo corresponda al concepto funcional `Configuracion` del dominio, deberá respetarse la estructura consolidada para dicho concepto.

Actualmente:

* toda Empresa deberá disponer de exactamente una `Configuracion` asignada;
* dicha `Configuracion` podrá ser la general de código `1` o una configuración específica;
* cuando la configuración asignada sea específica, sus valores definidos tendrán prioridad;
* los valores no definidos deberán resolverse mediante la `Configuracion` general de código `1`;
* y la consulta de la configuración general como fallback no constituirá una segunda configuración asignada a la Empresa.

Otros mecanismos técnicos o funcionales de configuración podrán utilizar reglas diferentes cuando pertenezcan a responsabilidades distintas y se encuentren expresamente documentados.

La clasificación `CONFIG` identifica la existencia de variabilidad prevista.

No deberá utilizarse para deducir automáticamente la estructura concreta del mecanismo que la resuelve.

### 12.9. Extensibilidad y modelo de tipos

Las estructuras destinadas a representar tipos, categorías o clasificaciones deberán analizarse desde la perspectiva `EXT` cuando el dominio requiera incorporar nuevos valores sin modificar la estructura del sistema.

La extensibilidad deberá evitar listas rígidas cuando:

* los valores puedan crecer;
* necesiten configuración;
* tengan identidad propia;
* formen jerarquías;
* necesiten activación;
* o requieran información adicional.

La forma concreta de diseño deberá mantenerse en los documentos de dominio y arquitectura técnica correspondientes.

La clasificación `EXT` identifica la necesidad.

No determina por sí sola la implementación.

### 12.10. LOCAL y reutilización

La clasificación `LOCAL` deberá utilizarse para proteger la reutilización del proyecto base.

Cuando se detecte una necesidad particular de una organización deberá evitarse asumir automáticamente que todas las futuras implantaciones necesitarán el mismo comportamiento.

Antes de trasladar una solución local al proyecto común deberá analizarse:

* si existe una necesidad equivalente en otras implantaciones;
* si puede expresarse como configuración;
* si merece convertirse en punto de extensión;
* si representa realmente conocimiento común;
* y qué impacto tendría sobre el núcleo.

### 12.11. REG y vigencia

Los elementos `REG` deberán considerar la vigencia de la fuente normativa.

Podrá ser necesario conocer:

* fecha de publicación;
* entrada en vigor;
* derogación;
* sustitución;
* ámbito;
* versión;
* o periodo de aplicación.

Cuando una norma deje de estar vigente, los requisitos o reglas derivados no deberán eliminarse automáticamente si todavía resulta necesario conservar:

* histórico;
* expedientes anteriores;
* trazabilidad;
* o comportamiento correspondiente a periodos pasados.

La arquitectura deberá poder distinguir entre:

* norma vigente;
* norma histórica;
* y datos generados bajo cada régimen.

### 12.12. Clasificación y documentación

La clasificación de variabilidad podrá representarse mediante:

* metadatos;
* tablas;
* etiquetas;
* apartados;
* matrices;
* notas;
* o mecanismos equivalentes.

No será obligatorio incorporar las etiquetas:

`CORE`

`CONFIG`

`EXT`

`LOCAL`

`REG`

en el título de cada documento.

Deberán utilizarse donde aporten valor para:

* análisis;
* trazabilidad;
* diseño;
* mantenimiento;
* o comparación entre implantaciones.

### 12.13. Clasificación y requisitos

Los requisitos podrán utilizar esta clasificación para diferenciar, por ejemplo:

* requisitos comunes;
* requisitos configurables;
* requisitos extensibles;
* requisitos locales;
* requisitos regulatorios.

Esto facilitará determinar qué debe formar parte obligatoriamente del producto base y qué puede depender de una implantación o configuración.

### 12.14. Clasificación y diseño

La clasificación funcional deberá poder influir posteriormente en las decisiones de diseño sin imponer una solución concreta.

Por ejemplo:

`CONFIG`

podrá originar estructuras de configuración.

`EXT`

podrá originar mecanismos de registro, catálogos, plugins o factorías.

`LOCAL`

podrá originar módulos o configuraciones específicas.

`REG`

podrá requerir versionado temporal o trazabilidad normativa.

Estas son posibles consecuencias de diseño y no definiciones de las categorías.

### 12.15. Clasificación y pruebas

Las pruebas deberán considerar la variabilidad relevante.

Por ejemplo:

* los elementos `CORE` deberán validarse como comportamiento común;
* los elementos `CONFIG` deberán probar configuraciones significativas;
* los elementos `EXT` deberán comprobar que admiten nuevas incorporaciones cuando corresponda;
* los elementos `LOCAL` deberán validarse en la implantación afectada;
* los elementos `REG` deberán comprobarse frente a las condiciones normativas aplicables.

No será necesario probar todas las combinaciones posibles cuando su número sea excesivo.

Deberán seleccionarse aquellas que representen riesgos o comportamientos suficientemente diferenciados.

---

## 13. Proyecto base e implantaciones

### 13.0. Identidad del producto y de la implantación de referencia

La identidad del producto deberá mantenerse diferenciada de la identidad de cualquiera de sus implantaciones.

El proyecto base representa el sistema general reutilizable definido por la documentación canónica. `FAVM` identifica la implantación inicial y de referencia utilizada durante el desarrollo y la validación del proyecto, pero no deberá utilizarse como definición del producto general cuando el contenido sea aplicable con independencia de dicha organización.

La condición de implantación de referencia permite utilizar FAVM para:

* validar necesidades reales;
* contrastar procesos y reglas;
* comprobar mecanismos de configuración y extensión;
* documentar particularizaciones locales;
* y aportar el contexto académico e histórico del proyecto;

pero no convierte automáticamente sus nombres, políticas, datos, normativa territorial, procedimientos internos o integraciones en elementos `CORE`.

Cuando un documento utilice `FAVM`, deberá poder determinarse si la referencia identifica:

* la implantación concreta;
* una fuente histórica o académica;
* un contexto de validación;
* o, de forma excepcional y expresamente justificada, una denominación heredada todavía pendiente de migración.

No deberá realizarse una sustitución textual indiscriminada de `FAVM`: las referencias legítimas a la implantación, al TFG, a fuentes o al histórico deberán conservarse.

### 13.0.1. Capas documentales del producto

La separación entre producto e implantaciones deberá complementarse con la separación entre niveles documentales. Se distinguirán, como mínimo:

1. **Documentación canónica:** define significado, comportamiento, reglas, arquitectura, diseño y demás conocimiento independiente de una herramienta concreta.
2. **Documentación de implementación:** explica cómo materializar una definición canónica mediante una tecnología, plataforma o herramienta determinada, sin adquirir autoridad para redefinirla.
3. **Artefactos de implementación o herramienta:** archivos mantenibles o derivados producidos por la tecnología o herramienta correspondiente.
4. **Documentación de implantación:** registra configuración, diferencias, extensiones, integraciones, normativa específica y demás particularizaciones de una organización o contexto concreto.

La documentación de implementación deberá referenciar las fuentes canónicas que materializa. Si se detecta una discrepancia, deberá corregirse primero la fuente responsable o documentarse expresamente la decisión que justifique el cambio; no deberá resolverse alterando silenciosamente la implementación.

La ubicación física no sustituirá esta clasificación. Una misma familia documental podrá participar en distintos ámbitos cuando su responsabilidad lo justifique, y una tecnología no originará por sí sola una nueva familia documental.

### 13.0.2. Visual Paradigm como implementación del modelo UML

Visual Paradigm 17 es la herramienta de referencia actualmente adoptada para mantener la realización gráfica del modelo UML, pero no constituye la definición del producto ni la fuente primaria de las decisiones que pertenecen al dominio, requisitos, reglas, procesos, casos de uso, arquitectura o diseño canónico.

Deberán distinguirse:

* las reglas UML canónicas, gobernadas principalmente por `NOM-002`;
* la documentación operativa que explique cómo representar esas reglas en Visual Paradigm;
* el proyecto editable de Visual Paradigm;
* los XMI y demás formatos de intercambio;
* y las exportaciones o evidencias derivadas.

La documentación específica de Visual Paradigm deberá poder sustituirse o reconstruirse si cambia la herramienta sin obligar por ello a redefinir el significado canónico del sistema.

El proyecto deberá diferenciar claramente entre el conocimiento, comportamiento y arquitectura que pertenecen al producto común y aquellos elementos que corresponden exclusivamente a una implantación determinada.

Esta separación permitirá desarrollar un sistema reutilizable y extensible sin perder la capacidad de adaptarlo a las necesidades particulares de cada organización.

La primera implantación del sistema no deberá considerarse automáticamente la definición del proyecto base.

El hecho de que una necesidad aparezca inicialmente en una organización concreta no determina por sí solo que deba incorporarse como comportamiento común.

Cada necesidad deberá analizarse para determinar si corresponde a:

* núcleo común;
* configuración;
* extensión;
* particularización local;
* condicionante regulatorio;
* o una combinación de ellos.

Las clasificaciones `CORE`, `CONFIG`, `EXT`, `LOCAL` y `REG` definidas en el apartado anterior deberán utilizarse como apoyo para esta separación.

### 13.1. Proyecto base

El proyecto base representa el conjunto común de:

* conceptos;
* capacidades;
* reglas;
* procesos;
* arquitectura;
* mecanismos de configuración;
* puntos de extensión;
* interoperabilidad;
* y componentes;

que constituyen la solución reutilizable.

Deberá diseñarse evitando dependencias innecesarias respecto de una implantación concreta.

El proyecto base podrá contener comportamientos inicialmente solicitados por una determinada implantación cuando, después de analizarlos, se considere que representan:

* una necesidad general;
* una capacidad configurable;
* un mecanismo extensible;
* o una solución reutilizable.

La generalización deberá realizarse de forma consciente.

No deberá consistir únicamente en eliminar del nombre las referencias a la organización que originó la necesidad.

### 13.2. Implantaciones particulares

Una implantación representa la aplicación concreta del proyecto base en una organización, entorno o contexto determinado.

Podrá incorporar:

* configuración propia;
* datos particulares;
* reglas locales;
* integraciones específicas;
* procedimientos internos;
* restricciones;
* imagen corporativa;
* normativa específica;
* y extensiones autorizadas.

Las particularidades deberán mantenerse identificables para evitar que sean interpretadas como comportamiento obligatorio del producto base.

Una implantación deberá reutilizar el núcleo común siempre que sea posible.

Las diferencias deberán resolverse preferentemente mediante:

1. configuración;
2. mecanismos de extensión previstos;
3. especialización controlada;
4. y, únicamente cuando resulte necesario, desarrollo particular.

### 13.3. Separación entre núcleo común y particularizaciones

Ante una nueva necesidad deberá analizarse dónde corresponde resolverla.

Deberán considerarse preguntas como:

* ¿representa una necesidad general del dominio?;
* ¿podría necesitarla razonablemente otra implantación?;
* ¿es únicamente una diferencia de valor o política?;
* ¿puede resolverse mediante configuración?;
* ¿representa una nueva alternativa dentro de un punto extensible?;
* ¿procede de normativa aplicable únicamente a determinados ámbitos?;
* ¿es un procedimiento interno de una organización?;
* ¿modifica realmente el núcleo o únicamente su utilización?

Cuando la respuesta no sea evidente, la solución deberá evitar comprometer prematuramente el núcleo común.

Una particularización no deberá introducirse como `CORE` únicamente para simplificar la primera implementación.

### 13.4. Relación documental entre proyecto base e implantaciones

La documentación del proyecto base deberá constituir la fuente principal del comportamiento común.

Las implantaciones no deberán copiar íntegramente esta documentación.

Su documentación deberá centrarse en:

* configuración aplicada;
* diferencias;
* extensiones;
* integraciones particulares;
* normativa específica;
* excepciones;
* y decisiones propias.

Cuando una implantación utilice sin modificaciones un elemento común deberá referenciarlo cuando resulte necesario, no redefinirlo.

Conceptualmente:

**documentación de implantación = proyecto base + configuración + particularizaciones**

Esta expresión representa una relación documental y no una estructura técnica obligatoria.

### 13.5. Incorporación de soluciones locales al proyecto común

Una solución inicialmente clasificada como `LOCAL` podrá demostrar posteriormente que tiene utilidad general.

Antes de incorporarla al proyecto base deberá analizarse si debe convertirse en:

* `CORE`;
* `CONFIG`;
* `EXT`;
* o una combinación de estas clasificaciones.

La incorporación deberá considerar:

* generalización del concepto;
* eliminación de dependencias locales;
* compatibilidad con otras implantaciones;
* configuración necesaria;
* impacto sobre documentación existente;
* pruebas;
* y migración cuando corresponda.

La solución local original podrá continuar existiendo como configuración o especialización de la solución general.

### 13.6. Particularizaciones que no deben generalizarse

No todas las soluciones locales deberán convertirse en capacidades comunes.

Una particularización podrá mantenerse local cuando:

* solo tenga sentido para una organización;
* responda a un procedimiento interno;
* su generalización añada complejidad injustificada;
* no exista previsión razonable de reutilización;
* o pueda mantenerse aisladamente sin perjudicar la arquitectura común.

El objetivo de extensibilidad no deberá conducir a generalizar cualquier caso particular.

La arquitectura deberá permitir crecer sin intentar anticipar todas las necesidades posibles.

### 13.7. Implantaciones y configuración

La configuración será un mecanismo preferente cuando varias implantaciones compartan una misma capacidad pero necesiten valores o comportamientos diferentes dentro de alternativas previstas.

La existencia de una implantación particular no deberá implicar necesariamente una bifurcación del código o de la documentación común.

Cuando la variación se resuelva mediante el concepto funcional `Configuracion`, deberá utilizarse la estructura y reglas de resolución definidas en la documentación de dominio.

La implantación podrá determinar qué `Configuracion` corresponde a cada Empresa dentro del marco funcional permitido, pero no deberá introducirse una jerarquía alternativa que contradiga las reglas generales de asignación y fallback.

Los mecanismos de configuración puramente técnicos podrán disponer de otros ámbitos cuando exista una necesidad real y deberán mantenerse diferenciados de `Configuracion` como concepto funcional.

### 13.8. Implantaciones y extensibilidad

Cuando diferentes implantaciones puedan necesitar elementos adicionales de una misma naturaleza deberá valorarse un mecanismo clasificado como `EXT`, de acuerdo con la clasificación de variabilidad definida en el apartado 12.

Por ejemplo, podrá resultar más adecuado permitir incorporar nuevos:

* tipos;
* categorías;
* formatos;
* integraciones;
* proveedores;
* o comportamientos;

que modificar el núcleo cada vez que aparezca una nueva necesidad.

El mecanismo de extensión deberá pertenecer al proyecto base.

Los elementos concretos añadidos podrán pertenecer al núcleo o a una implantación.

### 13.9. Implantaciones y normativa

Una implantación podrá estar condicionada por normativa diferente de la aplicable a otras.

La documentación deberá permitir diferenciar:

* normativa común;
* normativa territorial;
* normativa sectorial;
* normativa propia de determinados procedimientos;
* y decisiones internas de una organización.

Un requisito regulatorio particular no deberá convertirse automáticamente en comportamiento universal.

Cuando resulte posible deberá implementarse de forma que el sistema pueda seleccionar el comportamiento adecuado según el ámbito aplicable.

### 13.10. Evolución de implantaciones

Las implantaciones deberán poder evolucionar sin perder la capacidad de recibir mejoras del proyecto base.

Por ello deberán evitarse, cuando sea razonablemente posible:

* copias independientes del núcleo;
* modificaciones locales no documentadas;
* duplicación de lógica;
* bifurcaciones permanentes;
* y dependencias innecesarias de una organización concreta.

Cuando una modificación local sea inevitable deberá quedar documentada y trazable.

---

## 14. Configuración

La configuración permite adaptar determinados comportamientos del sistema mediante alternativas o valores previstos sin modificar necesariamente su estructura común.

Dentro del proyecto deberán distinguirse:

* el concepto funcional `Configuracion` definido en el dominio;
* la configuración funcional de otros mecanismos;
* y la configuración puramente técnica necesaria para ejecutar las distintas soluciones.

La existencia de configuración constituye un ámbito arquitectónico y funcional, pero no implica por sí misma la creación de una familia documental `CFG`.

Cuando se utilice el concepto funcional `Configuracion`, su comportamiento deberá ajustarse a las reglas consolidadas en la documentación de dominio.

Otros mecanismos configurables podrán existir cuando pertenezcan a responsabilidades diferentes, siempre que su significado, ámbito y precedencia se encuentren suficientemente definidos.

La configuración deberá formar parte del diseño funcional o arquitectónico cuando afecte al comportamiento observable del sistema.

No deberá considerarse únicamente un detalle técnico de implementación.

### 14.1. Configuración funcional

La configuración funcional controla comportamientos relevantes desde el punto de vista del dominio o de los usuarios.

Podrá determinar, por ejemplo:

* capacidades habilitadas;
* alternativas disponibles;
* políticas aplicables;
* valores por defecto;
* límites;
* procedimientos;
* formatos;
* mecanismos de comunicación;
* o criterios operativos.

La existencia de una configuración funcional no implica que todas sus variantes deban representarse mediante el concepto `Configuracion`.

Deberá utilizarse el mecanismo funcional que corresponda según el dominio y las reglas de negocio aplicables.

Cuando una configuración modifique el comportamiento funcional deberá estar relacionada con los requisitos, reglas, procesos o casos de uso afectados.

### 14.2. Configuración técnica

La configuración técnica estará relacionada con aspectos necesarios para la ejecución del sistema que no representen directamente decisiones funcionales.

Podrá incluir:

* conexiones;
* endpoints;
* parámetros de infraestructura;
* rutas;
* caché;
* logs;
* entornos;
* servicios;
* o parámetros de despliegue.

Deberá mantenerse diferenciada de la configuración funcional aunque ambas puedan compartir mecanismos técnicos de almacenamiento.

### 14.3. Valores por defecto

Siempre que resulte razonable, una configuración deberá disponer de un comportamiento o valor por defecto.

El valor por defecto deberá permitir que el sistema tenga un comportamiento predecible cuando no exista una configuración más específica.

No deberá seleccionarse únicamente por conveniencia técnica.

Deberá representar:

* comportamiento común;
* opción más segura;
* opción funcionalmente esperable;
* o decisión expresamente documentada.

En el mecanismo funcional `Configuracion`, la `Configuracion` general de código `1` constituye la fuente de fallback para aquellos valores que una configuración específica asignada a una Empresa no defina.

Este comportamiento no deberá generalizarse automáticamente a otros mecanismos de configuración.

### 14.4. Ámbito de configuración

Todo mecanismo de configuración deberá disponer de un ámbito suficientemente definido.

El ámbito dependerá de la responsabilidad concreta del mecanismo y no deberá generalizarse automáticamente a todos los tipos de configuración.

Cuando se trate del concepto funcional `Configuracion`, el ámbito y las relaciones aplicables deberán corresponder a las definiciones consolidadas en el dominio.

Actualmente, cada Empresa dispone de exactamente una `Configuracion` asignada.

Otros mecanismos, como preferencias de Usuario, configuración técnica, configuración de despliegue o parámetros propios de una integración, podrán disponer de ámbitos diferentes cuando exista una necesidad real.

La granularidad deberá responder al significado del mecanismo y no únicamente a la posibilidad técnica de almacenar valores en distintos niveles.

### 14.5. Resolución y precedencia

Todo mecanismo que permita obtener un valor desde varias fuentes deberá definir expresamente su regla de resolución y precedencia.

No deberá asumirse una jerarquía universal aplicable a todos los mecanismos de configuración.

Para el concepto funcional `Configuracion`, la regla vigente es:

1. Cada Empresa dispone de exactamente una `Configuracion` asignada.
2. Si la configuración asignada define el valor solicitado, se utilizará dicho valor.
3. Si la configuración asignada es específica y no define el valor solicitado, deberá consultarse la `Configuracion` general de código `1`.
4. La consulta de la configuración general como fallback no constituye una segunda configuración asignada a la Empresa.
5. Si el valor tampoco se encuentra definido mediante el mecanismo funcional correspondiente, deberá aplicarse la regla específica que determine la documentación responsable, sin deducir automáticamente un nuevo nivel de precedencia.

Otros mecanismos técnicos o funcionales podrán disponer de reglas diferentes cuando hayan sido expresamente definidas.

### 14.6. Configuración y reglas de negocio

Una regla de negocio podrá utilizar valores configurables cuando el dominio permita variación.

Deberá diferenciarse entre:

* la regla;
* y los parámetros utilizados por la regla.

Por ejemplo, una regla podrá establecer que determinado límite debe respetarse, mientras que el valor exacto del límite puede ser configurable.

Cuando una regla utilice valores procedentes de `Configuracion`, la resolución de dichos valores deberá realizarse conforme a la regla de asignación y fallback vigente antes de aplicar la regla de negocio correspondiente.

Esto permitirá modificar valores sin duplicar o redefinir la regla completa.

### 14.7. Configuración y alternativas funcionales

Cuando existan varias formas válidas de realizar una operación, la configuración podrá determinar:

* cuál está habilitada;
* cuál es preferente;
* cuál se utiliza por defecto;
* o cuáles pueden seleccionarse manualmente.

La automatización de un procedimiento no deberá implicar necesariamente la eliminación del procedimiento manual.

Cuando ambas alternativas deban continuar disponibles, deberán modelarse como capacidades diferenciadas cuya utilización pueda gobernarse adecuadamente.

### 14.8. Configuración y datos

No todo dato modificable constituye una configuración.

Deberá distinguirse entre:

* dato de dominio;
* dato maestro;
* preferencia;
* configuración funcional;
* configuración técnica;
* y estado operativo.

La distinción deberá basarse en el significado y responsabilidad del dato, no únicamente en que pueda modificarse.

### 14.9. Configuración y seguridad

Las configuraciones que afecten a:

* permisos;
* seguridad;
* privacidad;
* acceso;
* interoperabilidad;
* o comportamiento sensible;

deberán estar sujetas a controles adecuados.

La posibilidad técnica de modificar una configuración no implica que cualquier usuario deba poder hacerlo.

Los requisitos concretos de autorización se definirán posteriormente en la documentación especializada.

### 14.10. Configuración y trazabilidad

Las configuraciones relevantes deberán poder relacionarse con los elementos cuyo comportamiento modifican.

Esto permitirá determinar:

* por qué existe la configuración;
* qué valores admite;
* qué comportamiento cambia;
* dónde se aplica;
* y qué pruebas son necesarias.

Cuando una configuración se elimine deberá revisarse si existen requisitos, reglas o procesos que todavía dependan de ella.

### 14.11. Configuración y pruebas

Las pruebas deberán contemplar valores configurables cuando estos produzcan comportamientos significativamente diferentes.

No será necesario probar todas las combinaciones posibles.

Deberán seleccionarse:

* valores por defecto;
* límites;
* alternativas principales;
* combinaciones de riesgo;
* y configuraciones particulares relevantes.

---

## 15. Extensibilidad

La extensibilidad permitirá incorporar nuevas capacidades o elementos dentro de ámbitos previstos sin modificar innecesariamente la estructura común del sistema.

El proyecto deberá diseñarse para ser extensible allí donde exista una previsión razonable de crecimiento.

No deberá intentar ser extensible en cualquier dimensión imaginable.

La extensibilidad deberá responder a necesidades identificadas del dominio o de la evolución prevista del proyecto.

### 15.1. Principio de extensibilidad

Cuando un conjunto de elementos pueda crecer razonablemente en el futuro deberá evitarse, siempre que resulte adecuado, modelarlo como una enumeración rígida incrustada en múltiples partes del sistema.

La arquitectura deberá permitir incorporar nuevos elementos con el menor impacto razonable.

Esto será especialmente importante para conjuntos como:

* tipos;
* categorías;
* modalidades;
* prácticas;
* formatos;
* proveedores;
* integraciones;
* estados configurables;
* o clasificaciones del dominio.

La solución concreta dependerá de las características del elemento.

Cuando la extensibilidad corresponda a clasificaciones funcionales del dominio, deberá respetarse el modelo conceptual vigente.

En particular, la existencia de nuevos tipos, categorías o clasificaciones no deberá provocar automáticamente la creación de nuevas clases, enumeraciones o estructuras independientes cuando puedan representarse mediante el mecanismo de clasificación consolidado.

La utilización concreta de `Tipo` deberá determinarse a partir de `DOM-000`, `DOM-001`, `DOM-002` y `DOM-003`, sin convertir `ARQ-000` en la fuente responsable de definir su modelo funcional.

### 15.2. Punto de extensión

Un punto de extensión identifica un ámbito donde el sistema admite expresamente nuevas alternativas.

Deberá indicar, cuando sea relevante:

* qué puede extenderse;
* qué contrato debe respetarse;
* qué restricciones existen;
* qué elementos permanecen comunes;
* y cómo se incorpora una nueva alternativa.

El punto de extensión pertenece normalmente al proyecto base.

Las extensiones concretas podrán pertenecer:

* al núcleo;
* a una implantación;
* a una integración;
* o a un módulo posterior.

### 15.3. Extensibilidad de datos

Determinados elementos podrán ampliarse mediante datos sin necesidad de incorporar nueva lógica.

Por ejemplo, determinados catálogos podrán permitir añadir nuevos registros conservando el mismo comportamiento.

Este tipo de extensibilidad será apropiado cuando los nuevos elementos compartan:

* estructura;
* reglas;
* comportamiento;
* y ciclo de vida.

La incorporación de nuevos registros dentro de un mecanismo extensible no implica que todos sus elementos puedan ser creados libremente por cualquier usuario o implantación.

Podrán existir restricciones derivadas de:

* normativa;
* ámbito;
* configuración;
* permisos;
* dependencia jerárquica;
* vigencia;
* o reglas de negocio.

La extensibilidad describe la capacidad estructural de crecimiento, no la ausencia de control sobre dicho crecimiento.

No deberá utilizarse cuando las nuevas alternativas necesiten comportamientos sustancialmente diferentes.

### 15.4. Extensibilidad de comportamiento

Cuando una nueva alternativa requiera lógica propia podrá ser necesario disponer de mecanismos de extensión de comportamiento.

La solución técnica se determinará posteriormente y podrá utilizar:

* estrategias;
* servicios;
* componentes;
* plugins;
* factorías;
* adaptadores;
* o mecanismos equivalentes.

`ARQ-000` no determina cuál debe utilizarse.

Establece únicamente que la necesidad de extensión deberá identificarse antes de seleccionar el mecanismo técnico.

### 15.5. Extensibilidad e interoperabilidad

Las integraciones externas constituyen un ámbito especialmente susceptible de extensibilidad.

El sistema podrá necesitar incorporar en el futuro:

* nuevos organismos;
* nuevos proveedores;
* nuevas APIs;
* nuevos formatos;
* nuevos mecanismos de intercambio;
* o nuevos protocolos.

El núcleo deberá evitar depender innecesariamente de una única integración cuando el dominio permita alternativas.

Los detalles se desarrollarán en la documentación de interoperabilidad.

### 15.6. Extensibilidad y configuración

Extensibilidad y configuración son conceptos relacionados pero diferentes.

La configuración selecciona o ajusta capacidades previstas.

La extensibilidad permite incorporar nuevas capacidades o alternativas dentro de un ámbito preparado para crecer.

Por ejemplo:

* habilitar o deshabilitar un proveedor existente puede ser `CONFIG`;
* incorporar un nuevo proveedor puede ser `EXT`.

La clasificación `CONFIG` utilizada en este contexto deberá interpretarse como clasificación de variabilidad.

No deberá confundirse automáticamente con el concepto funcional `Configuracion` definido en el dominio.

Una nueva extensión podrá incorporar además su propia configuración.

### 15.7. Extensibilidad y tipos

Los sistemas de tipos o categorías deberán permitir ampliación cuando así lo requiera el dominio.

No deberá asumirse que los valores existentes durante el análisis inicial constituyen un conjunto definitivo.

La documentación deberá indicar cuándo una lista es:

* cerrada;
* configurable;
* extensible;
* regulada;
* o dependiente de una implantación.

Esta distinción evitará decisiones de diseño basadas accidentalmente en los ejemplos disponibles durante las primeras fases.

En el dominio actual, `Tipo` constituye el mecanismo general de clasificación cuando resulte aplicable.

`Tipo` podrá mantener una estructura jerárquica autorreferenciada y permitir la incorporación de nuevos elementos sin que cada nueva clasificación requiera una estructura independiente.

La utilización de `Tipo` deberá decidirse según el significado funcional del concepto y no únicamente porque exista una lista de valores.

No todo conjunto de valores deberá convertirse automáticamente en `Tipo`.

### 15.8. Extensibilidad y compatibilidad

La incorporación de una extensión no deberá alterar innecesariamente el comportamiento de las extensiones existentes.

Cuando exista un contrato común deberá mantenerse compatible siempre que sea razonable.

Una modificación incompatible deberá analizar:

* elementos afectados;
* migración;
* configuración;
* documentación;
* pruebas;
* y posible necesidad de una decisión arquitectónica.

### 15.9. Extensiones locales

Una implantación podrá incorporar extensiones propias.

Estas deberán mantenerse identificadas como particularizaciones cuando no formen parte del proyecto común.

Si una extensión local demuestra posteriormente utilidad general podrá evaluarse su incorporación al proyecto base.

No deberá producirse automáticamente.

### 15.10. Extensibilidad y documentación

Toda extensión relevante deberá poder documentarse de forma que sea posible conocer:

* qué punto extiende;
* qué necesidad resuelve;
* qué comportamiento añade;
* qué configuración utiliza;
* qué restricciones tiene;
* y qué elementos se ven afectados.

La documentación correspondiente podrá pertenecer a diferentes familias según su responsabilidad principal.

Por ejemplo, un punto de extensión podrá documentarse mediante:

* `ARQ`, cuando represente una decisión o estructura arquitectónica general;
* `RF`, cuando derive de una capacidad funcional;
* `RN`, cuando esté condicionado por reglas de negocio;
* `ADR`, cuando exista una decisión relevante que deba conservar su razonamiento;
* u otra familia consolidada adecuada a su naturaleza.

`EXT` constituye actualmente una clasificación de variabilidad y un ámbito arquitectónico, no una familia documental consolidada.

Si en el futuro existiera suficiente necesidad para crear documentos específicamente destinados a extensibilidad, la posible familia documental correspondiente deberá consolidarse previamente en `NOM-001`.

No será necesario crear un documento independiente para cada detalle extensible.

### 15.11. Extensibilidad y pruebas

Los puntos de extensión deberán disponer de mecanismos de validación adecuados.

Las pruebas deberán comprobar, cuando corresponda:

* contrato común;
* comportamiento esperado;
* integración con el núcleo;
* configuración;
* errores;
* compatibilidad;
* y aislamiento respecto de otras extensiones.

La incorporación de una nueva extensión no deberá requerir revisar manualmente todo el sistema cuando puedan definirse contratos y pruebas comunes.

---

## 16. Interoperabilidad

La interoperabilidad comprende los mecanismos mediante los que el sistema intercambia información o coordina procesos con:

* organismos;
* aplicaciones;
* servicios;
* proveedores;
* plataformas;
* dispositivos;
* o cualquier otro sistema externo.

La interoperabilidad deberá diseñarse de forma que las particularidades externas no condicionen innecesariamente el modelo interno.

Deberá existir una separación clara entre:

* modelo de dominio interno;
* contrato externo;
* mecanismo de comunicación;
* transformación;
* y proceso funcional que utiliza la integración.

### 16.1. Sistemas externos

Cada sistema externo relevante deberá poder identificarse y relacionarse con:

* necesidades funcionales;
* procesos;
* casos de uso;
* datos intercambiados;
* configuración;
* normativa;
* implementación;
* y pruebas.

La documentación deberá permitir conocer qué responsabilidad conserva el sistema propio y cuál pertenece al sistema externo.

No deberá asumirse que el comportamiento de un tercero se encuentra bajo control del proyecto.

### 16.2. Contratos externos

La interoperabilidad deberá basarse, cuando corresponda, en contratos suficientemente definidos.

Podrán constituir contratos:

* APIs;
* esquemas;
* formatos;
* especificaciones;
* protocolos;
* estructuras de archivo;
* convenios;
* o procedimientos oficiales.

La documentación deberá conservar referencia hacia la fuente externa cuando exista.

No deberá reproducirse innecesariamente una especificación completa si puede mantenerse una referencia fiable hacia su fuente.

### 16.3. Modelo interno y modelo externo

El modelo utilizado por un sistema externo no deberá convertirse automáticamente en el modelo interno del proyecto.

Deberá analizarse qué transformación resulta necesaria entre:

**modelo interno ↔ modelo externo**

Esto permitirá proteger el dominio frente a:

* nomenclaturas ajenas;
* estructuras heredadas;
* cambios de proveedor;
* limitaciones técnicas externas;
* y decisiones que no pertenecen al proyecto.

Cuando ambos modelos coincidan naturalmente no será necesario introducir transformaciones artificiales.

### 16.4. Adaptación

Las particularidades de una integración deberán mantenerse, cuando resulte adecuado, en una capa o mecanismo de adaptación.

Esta responsabilidad podrá incluir:

* transformación de estructuras;
* conversión de valores;
* correspondencias;
* validación externa;
* serialización;
* deserialización;
* tratamiento de errores;
* y compatibilidad entre versiones.

La solución técnica concreta se definirá posteriormente.

### 16.5. Interoperabilidad manual

La interoperabilidad no deberá limitarse a comunicaciones automáticas entre sistemas.

Podrán existir procedimientos de intercambio mediante:

* documentos;
* formularios;
* archivos;
* exportaciones;
* importaciones;
* correo electrónico;
* presentación manual;
* o cualquier otro mecanismo.

Estos procedimientos deberán documentarse cuando formen parte del proceso real.

La existencia de una integración automática futura no deberá provocar la eliminación documental del procedimiento manual mientras este continúe siendo válido.

### 16.6. Interoperabilidad automática

Cuando exista una integración automática deberán documentarse, cuando corresponda:

* sistema externo;
* operación;
* dirección del intercambio;
* datos;
* autenticación;
* errores;
* reintentos;
* sincronización;
* disponibilidad;
* configuración;
* y alternativas manuales.

La documentación funcional no deberá incorporar detalles técnicos innecesarios.

Estos deberán desarrollarse posteriormente en los documentos de diseño e implementación.

### 16.7. Alternativas de interoperabilidad

Una misma necesidad podrá disponer de varias alternativas.

Por ejemplo:

* procedimiento manual;
* importación/exportación;
* API;
* servicio automatizado.

Cuando varias alternativas sean funcionalmente válidas, algún mecanismo de configuración podrá determinar:

* cuáles están disponibles;
* cuál es preferente;
* cuál se utiliza por defecto;
* o cuál corresponde a un determinado contexto.

El mecanismo concreto deberá documentarse según su responsabilidad.

No deberá asumirse automáticamente que toda selección de interoperabilidad pertenece al concepto funcional `Configuracion`.

La configuración podrá determinar:

* cuáles están disponibles;
* cuál es preferente;
* o cuál se utiliza en una implantación concreta.

### 16.8. Identificadores externos

Los identificadores asignados por sistemas externos deberán mantenerse diferenciados de la identidad interna cuando ambas tengan significados diferentes.

Una entidad interna podrá necesitar:

* identificador propio;
* uno o varios identificadores externos;
* organismo emisor;
* sistema de procedencia;
* y vigencia.

No deberá utilizarse un identificador externo como identidad interna únicamente porque inicialmente exista una sola integración.

### 16.9. Correspondencias

Cuando los valores internos y externos no coincidan deberá existir un mecanismo de correspondencia.

Podrán necesitar correspondencia:

* tipos;
* estados;
* códigos;
* categorías;
* identificadores;
* formatos;
* unidades;
* o valores equivalentes.

Las correspondencias deberán poder evolucionar cuando cambien los sistemas externos.

Cuando una correspondencia externa afecte a conceptos clasificados mediante `Tipo`, deberá mantenerse diferenciada:

* la identidad interna del `Tipo`;
* el código o identificador externo;
* el sistema u organismo al que pertenece la correspondencia;
* y, cuando resulte necesario, su vigencia.

La existencia de un código externo no deberá modificar por sí sola la identidad funcional interna.

No deberán dispersarse como conversiones implícitas por diferentes partes de la implementación.

### 16.10. Errores externos

Los errores producidos por un sistema externo deberán diferenciarse, cuando resulte necesario, de los errores internos.

La arquitectura deberá contemplar situaciones como:

* indisponibilidad;
* respuesta inválida;
* rechazo;
* timeout;
* datos incompatibles;
* credenciales incorrectas;
* cambios de contrato;
* y errores parciales.

La respuesta funcional ante estos errores deberá documentarse cuando afecte al usuario o al proceso.

### 16.11. Sincronización

Cuando exista intercambio bidireccional o actualización diferida deberá definirse qué sistema es responsable de cada dato.

La interoperabilidad constituye un ámbito funcional y técnico. Su documentación podrá utilizar diferentes familias según la responsabilidad tratada y no requiere actualmente una familia documental `INT`.

Podrán necesitarse conceptos como:

* fuente principal;
* copia;
* última sincronización;
* conflicto;
* estado pendiente;
* reintento;
* o reconciliación.

La interoperabilidad no deberá asumir que dos sistemas pueden modificar libremente el mismo dato sin establecer reglas de autoridad y resolución.

### 16.12 Operación desconectada, interrupciones y recuperación

El Sistema podrá disponer de clientes capaces de trabajar temporalmente sin conexión, especialmente en dispositivos móviles o tabletas.

La arquitectura deberá asumir que una ejecución puede interrumpirse de forma no controlada por causas como:

- pérdida de conectividad;
- cierre inesperado de la aplicación;
- finalización por el sistema operativo;
- pérdida de alimentación;
- fallo del dispositivo;
- fallo del almacenamiento;
- error interno;
- o interrupción durante una sincronización.

La integridad funcional no deberá depender de que la aplicación o la sesión finalicen siempre mediante un cierre voluntario y ordenado.

Las operaciones que modifiquen información deberán diseñarse posteriormente de forma que una interrupción no deje un estado parcialmente válido presentado como operación completada.

Cuando una operación pueda abarcar varios pasos, dispositivos, almacenamientos o sistemas, deberá poder determinarse posteriormente si quedó:

- completada;
- pendiente;
- interrumpida;
- revertida;
- pendiente de sincronización;
- en conflicto;
- o necesitada de reconciliación.

Tras una nueva puesta en marcha, el Sistema deberá poder detectar cuando exista trabajo pendiente, interrumpido o inconsistente cuya situación necesite tratamiento antes de continuar normalmente.

La recuperación podrá apoyarse en:

- estado funcional persistido;
- metadatos de sincronización;
- información de operaciones pendientes;
- histórico funcional;
- `Auditoria`;
- registros técnicos;
- o mecanismos posteriores de diseño,

pero `Auditoria` no deberá constituir por sí sola el estado funcional ni el único mecanismo de recuperación.

Las decisiones técnicas sobre:

- transacciones;
- commit;
- rollback;
- journaling;
- colas locales;
- idempotencia;
- reintentos;
- reconciliación;
- almacenamiento offline;
- y resolución técnica de conflictos

deberán desarrollarse posteriormente en arquitectura técnica, diseño o ADR.

### 16.13. Interoperabilidad y normativa

Determinadas integraciones podrán existir como consecuencia de obligaciones regulatorias o administrativas.

En estos casos deberá mantenerse trazabilidad entre:

**normativa → necesidad de intercambio → contrato externo → proceso → implementación → prueba**

Un cambio normativo podrá requerir revisar tanto el proceso funcional como la integración técnica.

### 16.14. Interoperabilidad y extensibilidad

Cuando sea razonable prever múltiples proveedores o sistemas equivalentes, la interoperabilidad deberá diseñarse como un ámbito extensible.

El núcleo deberá definir la responsabilidad común.

Cada integración deberá resolver las particularidades del sistema externo correspondiente.

Esto permitirá incorporar nuevas integraciones sin modificar innecesariamente el dominio.

### 16.15. Interoperabilidad y pruebas

Las integraciones deberán contemplar pruebas adecuadas a su naturaleza.

Podrán ser necesarias:

* pruebas de contrato;
* pruebas de transformación;
* pruebas de integración;
* simulaciones;
* pruebas de error;
* pruebas de reintento;
* pruebas de sincronización;
* y pruebas de alternativas manuales.

Las pruebas no deberán depender exclusivamente de la disponibilidad permanente del sistema externo cuando puedan utilizarse mecanismos controlados de simulación.

---

## 17. Normativa y fuentes externas

La documentación del proyecto deberá distinguir claramente entre:

* fuentes externas;
* contenido normativo u oficial;
* interpretación realizada por el proyecto;
* requisitos o reglas derivados;
* y decisiones adoptadas.

Esta separación será necesaria para mantener trazabilidad y evitar que una interpretación interna pueda confundirse con una obligación expresamente establecida por una fuente externa.

La normativa constituye un ámbito documental y una posible fuente de requisitos, reglas, procesos, restricciones y decisiones.

Actualmente no existe una familia documental `NOR` consolidada.

La información derivada de normativa deberá documentarse utilizando la familia que corresponda a la responsabilidad principal del contenido.

Por ejemplo:

* una capacidad exigida normativamente podrá originar uno o varios `RF-*`;
* una restricción del negocio podrá originar una regla interna `RN-<AREA>-<NNN>`, cuya fuente principal actual se mantiene en `DOM-002`;
* una decisión relevante de interpretación o implementación podrá requerir un `ADR-*`;
* una definición general de arquitectura podrá corresponder a `ARQ-*`.

La identidad interna `RN-<AREA>-<NNN>` de una regla mantenida en `DOM-002` no implica que deba existir un archivo independiente para cada regla ni una rama física exclusiva para reglas de negocio.

Cuando exista una necesidad documental propia que justifique un documento de la familia `RN`, dicho documento utilizará un identificador `RN-NNN` conforme a `NOM-001`.

Las fuentes externas deberán mantenerse relacionadas mediante referencias y mecanismos de trazabilidad adecuados.

La clasificación `REG` podrá utilizarse cuando resulte necesario identificar elementos condicionados regulatoriamente.

Las referencias bibliográficas y documentales deberán seguir las convenciones establecidas en la documentación de nomenclatura correspondiente.

### 17.1. Fuentes externas

Se considerarán fuentes externas aquellas que no hayan sido creadas y mantenidas como documentación propia del proyecto.

Podrán incluir:

* legislación;
* reglamentos;
* resoluciones;
* órdenes;
* instrucciones;
* procedimientos oficiales;
* normas técnicas;
* estándares;
* documentación de organismos;
* documentación oficial de tecnologías;
* especificaciones;
* publicaciones académicas;
* libros;
* artículos;
* documentación de proveedores;
* y otras fuentes relevantes.

La utilización de una fuente externa no implica que todo su contenido sea aplicable al proyecto.

Deberá identificarse qué parte resulta relevante y con qué finalidad se utiliza.

### 17.2. Fuente primaria

Siempre que sea posible deberá utilizarse como referencia principal la fuente más directa y autorizada disponible.

En materias regulatorias se preferirán, cuando existan:

* textos oficiales;
* organismos responsables;
* boletines oficiales;
* sedes electrónicas;
* documentación normativa oficial;
* y publicaciones institucionales.

En materias técnicas se preferirán:

* estándares;
* especificaciones oficiales;
* documentación del fabricante;
* documentación oficial de la herramienta;
* documentación oficial del framework;
* y publicaciones técnicas primarias.

Las fuentes secundarias podrán utilizarse para:

* explicación;
* contextualización;
* formación;
* comparación;
* o ayuda interpretativa;

pero no deberán sustituir innecesariamente a la fuente primaria cuando la decisión dependa de precisión normativa o técnica.

### 17.3. Identificación de la fuente

Toda fuente relevante deberá poder identificarse suficientemente.

Según su naturaleza podrá ser necesario registrar:

* autor;
* organismo;
* título;
* edición;
* versión;
* fecha;
* fecha de consulta;
* publicación;
* identificador oficial;
* URL;
* norma;
* apartado;
* artículo;
* página;
* o cualquier otro dato necesario.

La información registrada deberá permitir localizar posteriormente la fuente utilizada.

No deberá mantenerse únicamente una URL cuando exista riesgo de perder el contexto necesario para saber qué documento o versión se consultó.

### 17.4. Fuente frente a interpretación

El contenido procedente de una fuente externa deberá diferenciarse de la interpretación realizada por el proyecto.

La documentación deberá permitir reconocer:

**Fuente**

Qué establece o describe el documento externo.

**Interpretación**

Cómo se entiende dicho contenido dentro del contexto del proyecto.

**Consecuencia**

Qué requisito, regla, restricción o necesidad se deriva.

**Decisión**

Cómo se resuelve arquitectónica o funcionalmente dentro del sistema.

Estas fases podrán aparecer en uno o varios documentos según la complejidad del caso.

No será obligatorio crear un documento independiente para cada una.

### 17.5. Interpretaciones controvertidas

Cuando una fuente admita más de una interpretación razonable deberá evitarse presentar una de ellas como si fuera el único significado posible.

La documentación deberá identificar, cuando resulte relevante:

* ambigüedad;
* alternativas interpretativas;
* criterios utilizados;
* consulta realizada;
* decisión adoptada;
* y consecuencias.

Cuando la interpretación tenga impacto arquitectónico significativo podrá resultar apropiado un ADR.

### 17.6. Normativa y requisitos

Una obligación normativa podrá originar uno o varios:

* requisitos funcionales;
* requisitos no funcionales;
* reglas de negocio;
* procesos;
* restricciones;
* configuraciones;
* integraciones;
* pruebas;
* o decisiones.

La documentación deberá permitir mantener trazabilidad desde la fuente normativa hasta dichos elementos.

No deberá copiarse íntegramente una norma dentro de cada requisito derivado.

Se deberá mantener una fuente principal y referencias hacia ella.

### 17.7. Normativa y reglas de negocio

Las reglas derivadas de normativa deberán poder distinguirse de aquellas definidas únicamente por:

* criterio funcional;
* decisión organizativa;
* configuración;
* o diseño del proyecto.

Cuando una regla combine una obligación externa con una decisión interna deberá documentarse qué parte procede de cada origen.

Esto será especialmente importante si la norma cambia posteriormente.

### 17.8. Normativa configurable

Una regla regulatoria no deberá tratarse automáticamente como comportamiento fijo para todas las implantaciones.

Podrá depender de:

* territorio;
* organismo;
* tipo de actividad;
* periodo;
* convocatoria;
* modalidad;
* procedimiento;
* o características de la implantación.

En estos casos podrá existir una combinación:

`REG + CONFIG`

La configuración deberá permitir seleccionar únicamente alternativas compatibles con el marco aplicable.

En este apartado `CONFIG` representa una clasificación de variabilidad.

No determina por sí misma que la selección de la normativa aplicable deba almacenarse mediante el concepto funcional `Configuracion`.

La solución funcional concreta deberá derivarse del dominio, requisitos y reglas de negocio correspondientes.

### 17.9. Normativa extensible

Determinados elementos regulatorios podrán variar mediante incorporación de nuevos:

* tipos;
* códigos;
* modelos;
* procedimientos;
* categorías;
* formatos;
* u organismos.

Cuando el dominio requiera esta capacidad podrá existir:

`REG + EXT`

La extensibilidad deberá permitir incorporar nuevos elementos sin convertir el contenido regulatorio actual en una enumeración rígida permanente.

### 17.10. Vigencia

La documentación normativa deberá considerar la vigencia temporal cuando sea relevante.

Podrán necesitarse datos como:

* fecha de publicación;
* entrada en vigor;
* fecha de aplicación;
* modificación;
* sustitución;
* derogación;
* periodo transitorio;
* o ámbito temporal.

No deberá asumirse que una fuente actualmente publicada continúa siendo aplicable indefinidamente.

### 17.11. Normativa histórica

La sustitución o derogación de una norma no implica necesariamente que deba eliminarse toda referencia a ella.

Podrá ser necesario conservarla para comprender:

* expedientes históricos;
* titulaciones;
* trámites anteriores;
* documentación emitida;
* decisiones tomadas;
* datos archivados;
* o comportamiento correspondiente a periodos anteriores.

La documentación deberá diferenciar claramente entre:

* fuente vigente;
* fuente sustituida;
* fuente derogada;
* y fuente histórica conservada como referencia.

### 17.12. Cambio normativo

Cuando se detecte un cambio normativo deberá realizarse análisis de impacto.

Deberán revisarse, según corresponda:

* requisitos;
* reglas de negocio;
* procesos;
* casos de uso;
* configuración;
* interoperabilidad;
* documentación generada;
* modelos;
* implementación;
* pruebas;
* y decisiones anteriores.

La trazabilidad deberá facilitar este análisis.

### 17.13. Normativa y datos históricos

Cuando una regla cambie con el tiempo deberá evitarse interpretar todos los datos históricos utilizando únicamente la norma vigente en el presente.

Podrá ser necesario conocer qué versión normativa resultaba aplicable en el momento correspondiente.

Esta necesidad deberá considerarse especialmente cuando existan:

* expedientes;
* actas;
* títulos;
* exámenes;
* convocatorias;
* certificados;
* documentación oficial;
* o cualquier dato sujeto a reglas temporales.

### 17.14. Fuentes técnicas

Las fuentes técnicas deberán utilizarse para fundamentar decisiones relacionadas con:

* nomenclatura;
* estándares;
* formatos;
* protocolos;
* herramientas;
* lenguajes;
* frameworks;
* bases de datos;
* UML;
* seguridad;
* interoperabilidad;
* o cualquier otro aspecto técnico.

Deberá distinguirse entre:

* requisito técnico obligatorio;
* recomendación de una herramienta;
* convención habitual;
* y decisión propia del proyecto.

La existencia de una práctica habitual no deberá presentarse como requisito normativo cuando no lo sea.

### 17.15. Documentación oficial frente a ejemplos externos

Los artículos, tutoriales, blogs y recursos formativos podrán resultar útiles para comprender o localizar una convención.

Sin embargo, cuando una decisión dependa de comportamiento concreto de una herramienta o tecnología deberá contrastarse, siempre que sea posible, con documentación oficial.

Una referencia formativa podrá mantenerse igualmente cuando haya sido útil para justificar:

* origen;
* terminología;
* ejemplo;
* o criterio adoptado.

### 17.16. Bibliografía

Las referencias bibliográficas deberán mantenerse de forma coherente y suficientemente completa.

Cuando exista una norma bibliográfica adoptada por el proyecto deberá aplicarse en la documentación destinada a:

* TFG;
* publicaciones;
* memoria;
* informes;
* o documentación formal que lo requiera.

La documentación técnica interna podrá utilizar enlaces más directos cuando su finalidad principal sea navegación y consulta operativa.

Ambos usos deberán ser compatibles y no necesariamente idénticos.

### 17.17. URLs

Las URL deberán acompañarse de suficiente contexto para evitar referencias incomprensibles cuando:

* cambie el enlace;
* deje de estar disponible;
* o se consulte fuera del documento original.

Cuando la fuente tenga:

* autor;
* título;
* organismo;
* versión;
* fecha;

deberán conservarse cuando resulte relevante.

La URL deberá actuar como mecanismo de acceso y no necesariamente como única identificación de la fuente.

### 17.18. Fecha de consulta

Las fuentes web susceptibles de modificación podrán requerir fecha de consulta.

Esta será especialmente útil cuando:

* el contenido no tenga versión explícita;
* el sitio cambie frecuentemente;
* exista documentación viva;
* o se necesite justificar qué información estaba disponible en un momento concreto.

### 17.19. Copias locales

No deberá almacenarse automáticamente una copia local de cada fuente externa.

Podrá ser conveniente conservarla cuando:

* exista riesgo de desaparición;
* sea necesaria para una entrega;
* corresponda a normativa histórica;
* exista obligación de archivo;
* o resulte esencial para reproducir una decisión.

La copia local deberá mantener referencia hacia su origen.

No deberá presentarse como fuente original del proyecto.

### 17.20. Fuentes externas y TFG

La documentación preparada posteriormente para el TFG deberá poder recuperar las fuentes utilizadas durante:

* análisis;
* nomenclatura;
* arquitectura;
* diseño;
* tecnología;
* normativa;
* y metodología.

Por ello será preferible incorporar las referencias mientras se toman las decisiones y no intentar reconstruirlas únicamente al final del proyecto.

---

## 18. Decisiones arquitectónicas — ADR

Las decisiones arquitectónicas relevantes deberán documentarse cuando sea útil conservar de forma explícita:

* contexto;
* alternativas;
* razonamiento;
* decisión;
* consecuencias;
* y evolución posterior.

La familia:

`ADR`

se utilizará para estas decisiones.

Un ADR no deberá convertirse en un registro de cualquier modificación realizada durante el proyecto.

Su utilización deberá reservarse para decisiones cuyo razonamiento tenga valor futuro.

### 18.1. Finalidad

La finalidad principal de un ADR será responder a preguntas como:

* ¿qué problema existía?;
* ¿qué alternativas se consideraron?;
* ¿qué decisión se tomó?;
* ¿por qué se eligió?;
* ¿qué consecuencias tiene?;
* ¿qué elementos afecta?;
* ¿qué condiciones podrían obligar a revisarla?

Esto permitirá comprender decisiones incluso cuando la persona que las tomó no esté disponible o haya transcurrido tiempo suficiente para olvidar su contexto.

### 18.2. Cuándo crear un ADR

Deberá valorarse un ADR cuando una decisión presente una o varias de estas características:

* impacto arquitectónico;
* efecto transversal;
* varias alternativas razonables;
* controversia;
* riesgo significativo;
* coste elevado de reversión;
* consecuencias a largo plazo;
* dependencia tecnológica relevante;
* necesidad de justificar posteriormente la elección;
* o sustitución de una decisión anterior.

No será obligatorio que todas las condiciones se cumplan simultáneamente.

### 18.3. Cuándo no crear un ADR

No será necesario un ADR para:

* correcciones evidentes;
* decisiones triviales;
* cambios puramente editoriales;
* nomenclatura ya gobernada por una norma existente;
* detalles internos de implementación de escaso impacto;
* o cualquier decisión cuyo razonamiento no aporte valor mantener independientemente.

La documentación especializada deberá ser suficiente para las decisiones ordinarias de su ámbito.

### 18.4. Contenido mínimo

Un ADR deberá permitir conocer al menos:

* título;
* estado;
* contexto;
* decisión;
* consecuencias.

Cuando resulte útil podrá incorporar además:

* problema;
* objetivos;
* restricciones;
* alternativas;
* criterios de evaluación;
* riesgos;
* referencias;
* elementos afectados;
* decisiones relacionadas;
* y condiciones de revisión.

Los documentos `ADR-*` no dispondrán necesariamente de una rama física exclusiva.

Su ubicación deberá corresponder al ámbito principal de la decisión documentada.

Podrán mantenerse, según corresponda, dentro de ramas como:

* `documentacion/00-gobierno/`;
* `documentacion/06-arquitectura/`;
* `documentacion/07-diseno/`;
* `documentacion/08-datos/`;
* `documentacion/09-pruebas/`;
* u otras ramas cuya responsabilidad resulte adecuada.

La familia documental `ADR` expresa la naturaleza del documento y deberá mantenerse independiente de su ubicación física.

Cuando una decisión afecte transversalmente a varios ámbitos deberá seleccionarse la ubicación que represente mejor su responsabilidad principal y mantener las demás relaciones mediante referencias y trazabilidad.

No deberá crearse una rama exclusiva para decisiones únicamente para reproducir físicamente la familia `ADR`.

La ubicación física podrá evolucionar si el crecimiento documental lo justifica, sin que ello modifique por sí mismo la identidad del ADR.

### 18.5. Alternativas

Cuando existan varias alternativas razonables deberán documentarse suficientemente para comprender por qué fueron descartadas o no seleccionadas.

No será necesario realizar una descripción exhaustiva de opciones claramente inviables.

Las alternativas deberán presentarse de forma suficientemente neutral para permitir comprender el razonamiento real de la decisión.

### 18.6. Consecuencias

Un ADR deberá documentar tanto consecuencias favorables como costes, limitaciones o riesgos relevantes.

Una decisión arquitectónica rara vez aporta únicamente ventajas.

Las consecuencias podrán afectar a:

* complejidad;
* rendimiento;
* seguridad;
* mantenimiento;
* aprendizaje;
* interoperabilidad;
* portabilidad;
* pruebas;
* despliegue;
* configuración;
* o evolución futura.

### 18.7. Estado del ADR

Los ADR podrán necesitar un ciclo de vida especializado.

Podrán utilizarse estados como:

* `Propuesto`;
* `Aceptado`;
* `Rechazado`;
* `Sustituido`.

La definición definitiva deberá mantenerse coherente con las normas documentales y con la plantilla ADR que se establezca posteriormente.

Estos estados especializados corresponden al ciclo de vida de la decisión y no sustituyen necesariamente al estado documental general del archivo que contiene el ADR.

Un ADR aceptado podrá considerarse una decisión vigente.

Un ADR sustituido deberá conservarse cuando resulte útil comprender la evolución.

### 18.8. ADR sustituido

Cuando una decisión cambie no deberá modificarse el ADR antiguo para hacer parecer que siempre se tomó la nueva decisión.

Deberá conservarse:

* decisión original;
* contexto original;
* consecuencias conocidas;
* y relación con la decisión que la sustituye.

El nuevo ADR deberá referenciar el anterior cuando corresponda.

Esto permite conservar el historial del razonamiento, no únicamente el resultado actual.

### 18.9. ADR rechazado

Una propuesta rechazada podrá conservarse cuando resulte útil evitar que la misma alternativa vuelva a evaluarse posteriormente sin conocer los motivos de su descarte.

No será necesario conservar propuestas triviales que nunca alcanzaron un análisis significativo.

### 18.10. ADR y documentación especializada

El ADR no deberá sustituir la documentación final de la arquitectura.

Por ejemplo, si se decide utilizar una determinada estrategia de persistencia:

* el ADR explicará por qué se seleccionó;
* el documento de diseño explicará cómo funciona la estrategia vigente.

La información operativa deberá estar en la documentación responsable.

El ADR conservará principalmente el razonamiento.

### 18.11. ADR y trazabilidad

Un ADR deberá poder relacionarse con los elementos que:

* originan la decisión;
* resultan afectados;
* implementan sus consecuencias;
* o dependen de ella.

Podrá relacionarse con:

* requisitos;
* reglas;
* normativa;
* configuración;
* extensibilidad;
* interoperabilidad;
* diseño UML;
* base de datos;
* componentes;
* tecnologías;
* pruebas;
* o despliegue.

### 18.12. ADR y decisiones controvertidas

Las decisiones sobre las que diferentes usuarios, desarrolladores o responsables puedan mantener criterios razonables diferentes son especialmente adecuadas para ADR cuando tengan impacto relevante.

El objetivo no será demostrar que una opinión era incorrecta.

Será conservar:

* qué necesidades existían;
* qué alternativas se consideraron;
* qué criterios se utilizaron;
* y por qué se eligió una solución.

Esto permitirá revisar posteriormente la decisión si cambian las condiciones.

### 18.13. ADR y cambio tecnológico

Las decisiones relacionadas con una tecnología concreta podrán documentarse mediante ADR cuando:

* condicionen significativamente la arquitectura;
* dificulten una sustitución futura;
* introduzcan dependencia relevante;
* o existan alternativas importantes.

La mera utilización de una librería secundaria no necesitará normalmente un ADR.

### 18.14. ADR y reversibilidad

Cuanto más difícil, costosa o arriesgada resulte revertir una decisión, mayor será el valor de documentarla mediante ADR.

Las decisiones fácilmente reversibles podrán mantenerse en la documentación especializada cuando no exista otro motivo para utilizar un ADR.

### 18.15. ADR y fase actual

Durante la fase de análisis y documentación podrán identificarse decisiones candidatas a ADR sin necesidad de redactarlas todas inmediatamente.

Cuando una cuestión todavía esté abierta podrá marcarse como pendiente.

El ADR deberá formalizarse cuando exista:

* decisión suficiente;
* alternativas relevantes;
* y valor real en conservar el razonamiento.

---

## 19. Relación entre documentación y nomenclatura

La documentación y la nomenclatura son ámbitos relacionados pero diferentes.

`ARQ-000` establece el marco de organización, gobierno, responsabilidad, evolución y relación de la documentación.

La familia `NOM` establece las convenciones utilizadas para identificar y nombrar los diferentes elementos del proyecto.

Ambos ámbitos deberán mantenerse coordinados sin duplicar innecesariamente sus reglas.

### 19.1. Responsabilidad de ARQ-000

`ARQ-000` deberá establecer aspectos como:

* estructura documental;
* responsabilidades;
* familias desde el punto de vista arquitectónico;
* ciclo de vida;
* trazabilidad;
* variabilidad;
* proyecto base e implantaciones;
* configuración;
* extensibilidad;
* normativa;
* decisiones;
* mantenimiento;
* organización física general del sistema documental;
* y calidad.

No deberá convertirse en la norma detallada de nombres del proyecto.

### 19.2. Responsabilidad de NOM-000

`NOM-000 — Nomenclatura general del proyecto` establece los principios comunes que gobiernan las convenciones de nomenclatura.

Su responsabilidad es coordinar las distintas normas especializadas y garantizar que las convenciones utilizadas en ámbitos diferentes sean:

* claras;
* coherentes;
* previsibles;
* mantenibles;
* y trazables.

Cuando aparezca un nuevo ámbito de nomenclatura deberá analizarse primero su relación con `NOM-000`.

### 19.3. Responsabilidad de NOM-001

`NOM-001 — Nomenclatura documental` establece las convenciones concretas aplicables a la documentación.

Entre otros aspectos gobierna:

* familias documentales;
* identificadores;
* numeración;
* títulos;
* nombres físicos;
* directorios;
* caracteres;
* cabeceras;
* estados;
* versionado;
* referencias;
* enlaces;
* README;
* y documentación sustituida u obsoleta.

`ARQ-000` deberá utilizar dichas convenciones y explicar su función dentro del gobierno documental, sin redefinir su sintaxis.

### 19.4. Responsabilidad de NOM-002

`NOM-002 — Nomenclatura de diseño y UML` gobierna las convenciones utilizadas en:

* clases;
* atributos;
* métodos;
* parámetros;
* asociaciones;
* roles;
* interfaces;
* paquetes;
* diagramas;
* estereotipos;
* valores etiquetados;
* multiplicidades;
* y demás elementos de diseño UML.

La documentación arquitectónica podrá determinar qué modelos o diagramas se necesitan.

`NOM-002` determinará cómo deberán nombrarse los elementos contenidos en ellos.

Por ejemplo, `ARQ-000` establece la utilización de diagramas de secuencia cuando aporten valor para representar la realización dinámica de determinados comportamientos y mantener su trazabilidad con los elementos que los justifican.

`NOM-002` será la fuente aplicable para las convenciones de nomenclatura UML utilizadas dentro de dichos diagramas.

### 19.5. Responsabilidad de NOM-003

`NOM-003 — Nomenclatura de base de datos` gobierna las convenciones aplicables al modelo relacional y físico.

Entre otros aspectos establece convenciones para:

* tablas;
* columnas;
* claves;
* constraints;
* índices;
* relaciones polimórficas;
* elementos técnicos;
* y demás objetos de persistencia.

Los documentos arquitectónicos y de diseño podrán decidir qué estructuras son necesarias.

`NOM-003` determinará cómo deberán nombrarse cuando formen parte del modelo de base de datos.

### 19.6. Fuente principal de la regla

Cuando una convención se encuentre definida en una norma `NOM`, dicha norma será la fuente principal.

Otros documentos podrán:

* referenciarla;
* aplicarla;
* explicar su contexto;
* o mostrar ejemplos necesarios;

pero no deberán mantener definiciones paralelas que puedan divergir.

Por ejemplo, si `NOM-003` establece que las tablas utilizan plural, un documento de diseño podrá mostrar:

`personas`

pero no deberá crear una regla independiente que vuelva a decidir si las tablas se nombran en singular o plural.

El mismo principio se aplicará en sentido inverso.

Una norma de nomenclatura podrá establecer cómo debe nombrarse un elemento cuando exista, pero no deberá decidir por sí misma que dicho elemento deba formar parte del modelo.

Por ejemplo:

* `NOM-002` podrá determinar cómo nombrar una clase, pero no qué conceptos deben convertirse en clases;
* `NOM-003` podrá determinar cómo nombrar una clave foránea, pero no si una determinada relación conceptual debe materializarse mediante una clave foránea física;
* `NOM-001` podrá determinar cómo identificar un documento, pero no obligar a crear un documento cuando la responsabilidad pueda mantenerse correctamente en una fuente existente.

La existencia de un ámbito arquitectónico o funcional no implica que exista una familia documental con el mismo identificador.

La lista de familias documentales vigentes deberá consultarse siempre en `NOM-001`.

### 19.7. Conflicto entre documentos

Cuando se detecte una contradicción entre:

* `ARQ-000`;
* una norma `NOM`;
* o documentación especializada;

deberá determinarse primero qué documento tiene la responsabilidad principal sobre la cuestión.

No deberá resolverse seleccionando automáticamente la versión más reciente.

El criterio principal será:

**responsabilidad documental + jerarquía normativa interna + vigencia**

Cuando la contradicción revele una decisión arquitectónica relevante deberá valorarse su documentación mediante ADR.

### 19.8. Nuevas convenciones

Cuando aparezca una necesidad de nomenclatura no contemplada deberá evitarse introducir una convención aislada dentro del primer documento que la necesite.

Deberá analizarse si:

* puede derivarse de una norma existente;
* necesita ampliación de una norma;
* justifica una nueva norma especializada;
* o constituye únicamente una excepción local.

Esto permitirá mantener coherencia a medida que aparezcan nuevas tecnologías y artefactos.

### 19.9. Excepciones

Una excepción de nomenclatura deberá documentarse en la norma responsable cuando:

* sea recurrente;
* afecte a varios elementos;
* tenga impacto relevante;
* o pueda servir de precedente.

Una excepción puntual podrá documentarse localmente cuando exista una razón suficiente y no tenga sentido ampliar la norma general.

### 19.10. Evolución conjunta

La documentación arquitectónica y las normas de nomenclatura evolucionarán conjuntamente.

Cuando una nueva necesidad arquitectónica introduzca un nuevo tipo de artefacto podrá ser necesario ampliar la nomenclatura.

Cuando una norma de nomenclatura cambie podrá ser necesario revisar documentos y modelos que utilicen la convención anterior.

La trazabilidad entre ambos ámbitos deberá permitir identificar estos impactos.

### 19.11. Nomenclatura e implementación futura

Las normas actuales no deberán intentar anticipar exhaustivamente todas las convenciones de:

* Laravel;
* PHP;
* Java;
* Kotlin;
* Android;
* APIs;
* frontend;
* pruebas;
* despliegue;
* u otras tecnologías futuras.

Cuando comience cada fase deberá crearse o ampliar la documentación especializada necesaria.

Las nuevas normas deberán respetar el marco de `NOM-000` y mantenerse relacionadas con `ARQ-000`.

---

## 20. Formato y publicación

La documentación del proyecto deberá utilizar formatos que favorezcan:

* lectura;
* edición;
* revisión;
* control de versiones;
* navegación;
* reutilización;
* y futura publicación.

El formato principal para la documentación viva será Markdown cuando resulte adecuado.

Otros formatos podrán utilizarse cuando la naturaleza del artefacto lo requiera.

### 20.1. Markdown como formato principal

Markdown será el formato preferente para la documentación textual mantenida dentro del repositorio.

Su utilización deberá facilitar:

* edición directa;
* comparación de cambios;
* visualización en Git;
* generación posterior de documentación;
* enlaces entre archivos;
* y mantenimiento con herramientas estándar.

Los documentos deberán utilizar Markdown limpio y legible.

No deberán depender innecesariamente de extensiones específicas de un único editor cuando exista una alternativa suficientemente estándar.

### 20.2. Estructura del documento

Los documentos deberán utilizar una estructura jerárquica clara mediante encabezados Markdown.

La jerarquía deberá reflejar la organización lógica del contenido.

Se evitarán saltos arbitrarios de nivel.

Por ejemplo, no deberá utilizarse un encabezado de cuarto nivel directamente bajo uno de segundo nivel si no existe una razón estructural suficiente.

La numeración de apartados podrá utilizarse cuando el documento necesite:

* referencias estables;
* revisión;
* navegación;
* o estructura formal.

### 20.3. Índice

Los documentos de extensión suficiente deberán disponer de índice cuando este facilite la navegación.

El índice deberá mantenerse coherente con la estructura real del documento.

Cuando se modifiquen:

* títulos;
* numeración;
* jerarquía;
* o apartados;

deberá revisarse el índice correspondiente.

Los README podrán actuar como índices de una rama sin necesidad de reproducir índices internos de todos los documentos.

### 20.4. Tablas

Las tablas Markdown podrán utilizarse para representar información estructurada cuando mejoren la claridad.

Serán especialmente útiles para:

* cabeceras;
* comparaciones;
* correspondencias;
* resúmenes;
* convenciones;
* matrices sencillas;
* y catálogos breves.

No deberán utilizarse tablas excesivamente complejas cuando una estructura por apartados resulte más legible.

Las tablas deberán poder mantenerse razonablemente en texto plano.

### 20.5. Listas

Las listas deberán utilizarse cuando exista una colección de elementos relacionados.

Se preferirán listas frente a párrafos artificialmente largos cuando ayuden a:

* distinguir criterios;
* enumerar alternativas;
* expresar responsabilidades;
* o presentar condiciones.

No deberán utilizarse listas únicamente para fragmentar frases que se comprendan mejor como texto continuo.

### 20.6. Bloques de código

Los bloques de código deberán utilizarse únicamente cuando sea necesario representar contenido cuya estructura dependa de su formato.

Podrán utilizarse para:

* fragmentos de código;
* sintaxis;
* consultas;
* configuraciones;
* formatos de intercambio;
* o ejemplos cuya indentación sea significativa.

No deberán utilizarse como contenedor general para texto documental.

Cuando un ejemplo pueda expresarse mediante:

* texto;
* lista;
* tabla;
* o código inline;

se preferirá la forma más sencilla.

### 20.7. Código inline

Los nombres técnicos deberán representarse preferentemente mediante código inline cuando resulte útil distinguirlos del texto ordinario.

Por ejemplo:

`NOM-001`

`Persona`

`snake_case`

`empresa_id`

Esto facilita diferenciar:

* identificadores;
* nombres físicos;
* clases;
* atributos;
* valores;
* y fragmentos técnicos.

No deberá utilizarse código inline para resaltar texto puramente conceptual que no represente un elemento técnico o literal.

### 20.8. Negrita y cursiva

La negrita podrá utilizarse para destacar conceptos especialmente relevantes.

La cursiva podrá utilizarse de forma limitada para:

* términos;
* énfasis;
* títulos de obras;
* o usos editoriales adecuados.

No deberán utilizarse estilos visuales de forma excesiva.

La estructura deberá depender principalmente de:

* encabezados;
* párrafos;
* listas;
* tablas;
* y referencias.

### 20.9. Imágenes

Las imágenes podrán utilizarse cuando aporten información que resulte difícil o innecesariamente compleja de expresar únicamente mediante texto.

Podrán incluir:

* diagramas;
* capturas;
* esquemas;
* mockups;
* modelos;
* gráficos;
* o ejemplos visuales.

Toda imagen relevante deberá disponer de suficiente contexto para comprender:

* qué representa;
* de dónde procede;
* y qué relación mantiene con el documento.

Una imagen no deberá ser la única fuente de una decisión o regla importante cuando resulte necesario mantenerla también de forma textual.

### 20.10. Diagramas

Los diagramas deberán considerarse artefactos de documentación y diseño, no simples elementos decorativos.

Deberán tener:

* finalidad definida;
* nivel de abstracción adecuado;
* relación con los elementos documentados;
* y fuente editable cuando corresponda.

Podrán incluirse, entre otros:

* diagramas de clases;
* casos de uso;
* secuencia;
* actividad;
* estados;
* componentes;
* despliegue;
* entidad-relación;
* o diagramas específicos necesarios.

No todos los tipos de diagrama deberán utilizarse por el mero hecho de existir en UML.

Deberán seleccionarse aquellos que aporten valor real para comprender el sistema.

Las convenciones de nomenclatura aplicables a modelos, diagramas y elementos UML deberán mantenerse de acuerdo con [NOM-002 — Nomenclatura de diseño y UML](../01-nomenclatura/NOM-002-Nomenclatura-de-Diseno-y-UML.md).

`ARQ-000` determina la finalidad documental y arquitectónica de los diagramas.

`NOM-002` determina las convenciones de nomenclatura aplicables a los elementos representados en ellos.

### 20.11. Fuente editable de diagramas

Cuando un diagrama se genere mediante una herramienta de modelado, deberá conservarse preferentemente la fuente editable.

La imagen exportada podrá utilizarse para:

* documentación;
* publicación;
* TFG;
* revisión;
* o navegación rápida.

Sin embargo, cuando exista una fuente editable, esta deberá considerarse normalmente el artefacto mantenible principal.

Por ejemplo:

**modelo de Visual Paradigm → fuente editable**

**PNG/PDF exportado → representación de publicación**

La documentación deberá permitir localizar ambos cuando sea necesario.

La fuente editable del modelo activo de Visual Paradigm se mantendrá dentro de la carpeta raíz:

`visual-paradigm/`

Las exportaciones destinadas a documentación podrán referenciarse desde `documentacion/07-diseno/` o desde la fuente documental que corresponda.

La existencia de una exportación no deberá provocar la duplicación innecesaria del modelo editable.

### 20.12. Diagramas de secuencia

Los diagramas de secuencia se incorporarán cuando resulte útil representar la realización dinámica de un comportamiento.

Podrán utilizarse especialmente para:

* casos de uso relevantes;
* interacciones complejas;
* asignación de responsabilidades;
* mensajes entre participantes;
* alternativas;
* condiciones;
* y secuencia temporal.

No será obligatorio crear un diagrama de secuencia para cada caso de uso.

Podrán existir diferentes niveles de detalle.

Por ejemplo:

* diagramas de análisis o diseño independientes de tecnología;
* diagramas técnicos posteriores ligados a una aplicación concreta.

La documentación deberá permitir distinguir ambos niveles.

Los criterios concretos para determinar qué realizaciones de casos de uso requieren diagramas de secuencia podrán desarrollarse posteriormente en la documentación de diseño correspondiente.

Su creación deberá mantener trazabilidad con el caso de uso, requisito, proceso u otro comportamiento que justifique el diagrama.

### 20.13. Publicación

La documentación viva del repositorio podrá utilizarse como fuente para generar posteriormente:

* documentación web;
* PDF;
* memoria del TFG;
* anexos;
* manuales;
* informes;
* y otros formatos de entrega.

La publicación deberá considerarse una transformación de la documentación fuente.

No deberá obligar a mantener manualmente varias copias independientes del mismo contenido cuando puedan generarse.

### 20.14. Fuente y publicación

Cuando un documento publicado proceda de documentación viva deberá distinguirse entre:

* fuente mantenida;
* y representación publicada.

La corrección ordinaria deberá realizarse preferentemente en la fuente.

La versión publicada podrá regenerarse posteriormente.

Esto reducirá el riesgo de mantener contenidos divergentes.

### 20.15. Documentación para TFG

La documentación del TFG podrá reutilizar información del proyecto, pero no deberá considerarse necesariamente idéntica a la documentación arquitectónica viva.

La memoria académica podrá necesitar:

* selección;
* resumen;
* explicación;
* contextualización;
* narrativa;
* bibliografía;
* capturas;
* diagramas;
* y adaptación al formato exigido.

La documentación del proyecto deberá actuar como fuente de conocimiento.

El TFG será una publicación derivada adaptada a sus requisitos académicos.

### 20.16. Formatos externos

Cuando sea necesario utilizar:

* PDF;
* DOCX;
* ODT;
* hojas de cálculo;
* imágenes;
* archivos de Visual Paradigm;
* u otros formatos;

deberá quedar claro si el archivo constituye:

* fuente;
* exportación;
* evidencia;
* referencia;
* o material externo.

La coexistencia de varios formatos no deberá provocar incertidumbre sobre cuál debe mantenerse.

### 20.17. Nombres y publicación

Los nombres físicos utilizados en el repositorio deberán seguir las normas de nomenclatura correspondientes.

Una publicación externa podrá utilizar títulos más naturales o adaptados al contexto de entrega sin modificar necesariamente el identificador interno de la documentación fuente.

### 20.18. Enlaces en publicaciones

Los enlaces relativos del repositorio podrán necesitar transformación al generar documentación externa.

Deberá comprobarse que una publicación no contenga enlaces inutilizables que solo funcionen dentro de la estructura local del proyecto.

Cuando la publicación sea estática deberá adaptarse la navegación al medio utilizado.

---

## 21. Mantenimiento y calidad documental

La documentación deberá mantenerse como parte activa del proyecto.

No deberá tratarse como una actividad realizada únicamente al principio o al final del desarrollo.

La calidad documental dependerá de que el contenido siga siendo:

* correcto;
* coherente;
* vigente;
* localizable;
* trazable;
* comprensible;
* y mantenible.

El mantenimiento deberá integrarse en la evolución ordinaria del proyecto sin convertirse en una carga desproporcionada.

### 21.1. Responsabilidad de mantenimiento

Todo documento deberá disponer de una responsabilidad suficientemente clara.

La existencia de un campo `Autor` no implica que únicamente dicha persona pueda modificar el documento.

Sin embargo, deberá ser posible determinar quién o qué área es responsable de mantener su contenido.

Cuando el proyecto crezca podrá resultar necesario definir:

* autores;
* mantenedores;
* revisores;
* o responsables por ámbito.

No deberá introducirse esta complejidad antes de que resulte necesaria.

### 21.2. Revisión periódica

No todos los documentos necesitarán una revisión periódica basada en una fecha fija.

La necesidad de revisión dependerá especialmente de:

* cambios del dominio;
* cambios normativos;
* cambios arquitectónicos;
* incorporación de nuevas funcionalidades;
* cambios tecnológicos;
* modificaciones de dependencias;
* y detección de inconsistencias.

Los documentos estables podrán permanecer sin modificación durante largos periodos si continúan siendo correctos.

### 21.3. Revisión por cambios

Cuando se modifique un elemento relevante deberá revisarse la documentación potencialmente afectada.

Por ejemplo, un cambio en una regla de negocio podrá requerir revisar:

* requisito;
* proceso;
* caso de uso;
* configuración;
* pruebas;
* diseño;
* y normativa relacionada.

La trazabilidad deberá facilitar la localización de estos impactos.

Cuando el cambio afecte a una fuente principal, deberá revisarse no solo la documentación que la referencia directamente, sino también aquellas fuentes cuya coherencia dependa de la misma decisión.

En particular, los cambios realizados en documentos transversales como `ARQ-000`, `NOM-*` o `DOM-*` deberán someterse a una revisión de impacto sobre los documentos posteriores que utilicen sus principios, convenciones, conceptos, reglas o relaciones.

### 21.4. Coherencia interna

Cada documento deberá revisarse para evitar:

* contradicciones internas;
* terminología inconsistente;
* numeración duplicada;
* apartados desactualizados;
* ejemplos incompatibles con reglas posteriores;
* referencias futuras que ya no sean futuras;
* y contenido provisional presentado como definitivo.

Las revisiones globales realizadas durante la evolución del documento y, especialmente, la revisión previa a su consolidación deberán prestar especial atención a estas cuestiones.

### 21.5. Coherencia entre documentos

La documentación deberá revisarse también de forma transversal.

Especialmente deberán comprobarse:

* documentos relacionados;
* dependencias;
* normas especializadas;
* términos de dominio;
* convenciones;
* y decisiones compartidas.

Cuando dos documentos parezcan contradecirse deberá determinarse:

* cuál es la fuente principal;
* si uno está desactualizado;
* si representan niveles diferentes;
* o si existe realmente una decisión pendiente.

### 21.6. Terminología

Los términos deberán utilizarse de forma consistente con el dominio y las normas vigentes.

Cuando se detecte un error terminológico deberá corregirse en la documentación activa.

Si el error aparece en documentación histórica podrá mantenerse únicamente cuando sea necesario conservar literalmente la fuente, dejando clara su naturaleza.

Los errores de escritura no deberán adquirir significado funcional por haber permanecido durante un tiempo en documentos anteriores.

### 21.7. Contenido pendiente

Los apartados pendientes deberán identificarse de forma explícita.

No deberá utilizarse texto ficticio o inventado únicamente para evitar que una sección aparezca vacía.

Podrán utilizarse expresiones como:

`Pendiente de desarrollo.`

cuando el apartado exista estructuralmente pero todavía no se haya desarrollado.

Antes de considerar un documento preparado para una revisión global o para su consolidación deberán resolverse los pendientes esenciales correspondientes a su alcance.

Podrán mantenerse cuestiones deliberadamente futuras siempre que estén claramente identificadas y no impidan considerar completo el alcance actual del documento.

### 21.8. Marcadores temporales

Los marcadores como:

* `TODO`;
* `Pendiente`;
* `Provisional`;
* `Por decidir`;
* `Revisar`;

podrán utilizarse durante la elaboración.

Antes de consolidar el documento deberá comprobarse si:

* siguen siendo necesarios;
* representan una decisión deliberadamente futura;
* o son restos de trabajo que deben resolverse.

No todo uso de la palabra `futuro` o `posteriormente` implica necesariamente un pendiente.

Podrá describir correctamente una fase todavía no iniciada.

### 21.9. Ejemplos

Los ejemplos deberán revisarse cuando cambien las reglas.

Un ejemplo incompatible con la norma actual puede producir más confusión que una regla incorrectamente redactada.

Los ejemplos deberán considerarse parte del mantenimiento documental.

Cuando un ejemplo sea únicamente ilustrativo deberá evitarse que pueda interpretarse como decisión definitiva del modelo.

### 21.10. Enlaces

Los enlaces internos deberán comprobarse cuando:

* se muevan documentos;
* cambien nombres físicos;
* se creen nuevas ramas;
* se sustituyan documentos;
* o cambie la estructura.

Los enlaces rotos deberán corregirse.

Cuando un documento todavía no exista podrá mantenerse una referencia por identificador sin enlace si resulta útil anticipar la relación.

Una vez creado deberá actualizarse la navegación cuando corresponda.

### 21.11. Referencias externas

Las referencias externas deberán revisarse cuando tengan importancia suficiente para el contenido.

Podrá ser necesario comprobar:

* disponibilidad;
* versión;
* vigencia;
* cambio de URL;
* sustitución;
* o actualización normativa.

No será necesario verificar continuamente cada enlace externo si no existe una razón concreta.

### 21.12. Duplicación

La duplicación de definiciones deberá evitarse.

Cuando se detecten varias versiones del mismo conocimiento deberá determinarse una fuente principal.

Los demás documentos deberán utilizar:

* referencias;
* enlaces;
* contexto;
* o consecuencias;

sin mantener copias independientes de la definición completa.

### 21.13. Documentos grandes

Un documento no deberá dividirse únicamente porque alcance una longitud determinada.

Deberá valorarse la división cuando aparezcan:

* responsabilidades independientes;
* ciclos de mantenimiento diferentes;
* lectores distintos;
* necesidad de reutilización;
* o dificultad real de navegación.

La existencia de un índice adecuado puede permitir mantener documentos extensos perfectamente manejables.

### 21.14. Documentos pequeños

Tampoco deberá crearse un documento independiente para cada detalle menor.

La fragmentación excesiva puede provocar:

* demasiados archivos;
* navegación compleja;
* pérdida de contexto;
* y mantenimiento de numerosas referencias.

La unidad documental deberá representar una responsabilidad suficientemente coherente.

### 21.15. Calidad de redacción

La documentación deberá procurar:

* claridad;
* precisión;
* frases comprensibles;
* terminología consistente;
* ausencia de ambigüedad innecesaria;
* y nivel de detalle adecuado.

No deberá buscarse una redacción artificialmente compleja para aparentar formalidad.

La precisión tendrá prioridad sobre el lenguaje innecesariamente burocrático.

### 21.16. Ortografía

El contenido documental deberá utilizar ortografía correcta.

Los nombres técnicos podrán aplicar las normalizaciones establecidas por las normas de nomenclatura.

Deberá distinguirse entre:

* texto humano;
* nombre técnico;
* identificador;
* y literal externo.

### 21.17. Control de versiones

Git deberá utilizarse como mecanismo principal para conservar:

* historial;
* cambios;
* autoría;
* comparaciones;
* recuperaciones;
* y evolución técnica.

No deberá sustituir:

* estado documental;
* versión documental;
* ADR;
* ni trazabilidad conceptual.

Cada mecanismo deberá utilizarse para la responsabilidad que le corresponde.

### 21.18. Revisión antes de consolidar

Antes de considerar un documento:

`Consolidado`

deberá realizarse al menos una revisión global de su contenido.

Para alcanzar la primera consolidación de un documento identificado deberá haberse utilizado previamente el estado:

`En revisión`

de forma que exista una fase diferenciada destinada a comprobar globalmente su coherencia, claridad, trazabilidad, referencias y compatibilidad con las fuentes aplicables.

Esta exigencia no implica que todo cambio posterior de un documento ya consolidado deba recorrer nuevamente el ciclo completo desde `En elaboración`.

Los documentos especiales que dispongan de un ciclo de vida propio podrán utilizar el tratamiento específico definido para su naturaleza.

La revisión previa a la consolidación deberá comprobar, según corresponda:

* propósito;
* alcance;
* estructura;
* coherencia interna;
* coherencia con otros documentos;
* referencias;
* enlaces y rutas relativas;
* dependencias;
* terminología;
* pendientes;
* ejemplos;
* estado;
* versión;
* fecha de revisión;
* trazabilidad relevante;
* adecuación a las normas aplicables;
* y coherencia con la estructura activa del repositorio cuando el documento contenga referencias a ubicaciones físicas.

Deberá comprobarse especialmente que no permanezcan:

* contradicciones conocidas;
* decisiones provisionales presentadas como definitivas;
* referencias desactualizadas;
* pendientes esenciales;
* ni reglas incompatibles con sus fuentes normativas.

La revisión no deberá buscar una perfección absoluta ni impedir la evolución posterior del documento.

Su finalidad será asegurar que el contenido puede utilizarse razonablemente como fuente vigente y estable dentro de su ámbito.

### 21.19. Automatización futura

Cuando el volumen documental lo justifique podrán incorporarse herramientas para comprobar automáticamente aspectos como:

* enlaces rotos;
* identificadores duplicados;
* cabeceras incompletas;
* nombres físicos incorrectos;
* referencias inexistentes;
* estructura Markdown;
* o consistencia de determinadas convenciones.

La automatización deberá apoyar el mantenimiento.

No deberá sustituir la revisión semántica del contenido.

### 21.20. Documentación y código

Cuando comience la implementación deberá mantenerse una relación suficiente entre documentación y código.

No será necesario documentar cada línea o clase técnica.

Sí deberá conservarse la trazabilidad de elementos relevantes como:

* requisitos;
* casos de uso;
* decisiones;
* contratos;
* modelos;
* configuraciones;
* integraciones;
* y pruebas.

El código no deberá convertirse en la única documentación de decisiones arquitectónicas relevantes.

### 21.21. Deuda documental

Cuando una modificación necesaria no pueda documentarse inmediatamente podrá identificarse como deuda documental.

Esta situación deberá ser temporal.

La deuda documental acumulada puede provocar que:

* el modelo deje de representar la realidad;
* las referencias pierdan valor;
* las decisiones se olviden;
* y las nuevas modificaciones partan de información incorrecta.

Las áreas críticas deberán mantenerse prioritariamente actualizadas.

### 21.22. Calidad como proceso continuo

La calidad documental no se alcanza únicamente mediante una revisión final.

Deberá mantenerse durante:

* análisis;
* diseño;
* implementación;
* pruebas;
* despliegue;
* mantenimiento;
* y evolución.

La documentación deberá evolucionar junto con el sistema.

---

## 22. Referencias relacionadas

### 22.1. Documentación general y de gobierno

* [Proyecto](../../README.md)
* [Documentación del proyecto](../README.md)
* [Gobierno documental del proyecto](README.md)

Estos documentos constituyen los principales puntos de entrada para:

* el repositorio completo;
* el sistema documental;
* y la rama específica de gobierno.

`ARQ-000` desarrolla el marco formal de gobierno y arquitectura documental sin sustituir la función de navegación de dichos README.

### 22.2. Normas de nomenclatura

* [NOM-000 — Nomenclatura general del proyecto](../01-nomenclatura/NOM-000-Nomenclatura-General.md)
* [NOM-001 — Nomenclatura documental](../01-nomenclatura/NOM-001-Nomenclatura-Documental.md)
* [NOM-002 — Nomenclatura de diseño y UML](../01-nomenclatura/NOM-002-Nomenclatura-de-Diseno-y-UML.md)
* [NOM-003 — Nomenclatura de base de datos](../01-nomenclatura/NOM-003-Nomenclatura-de-Base-de-Datos.md)
* Nomenclatura reducida — referencia rápida no normativa.

Las normas `NOM-*` constituyen las fuentes especializadas para las convenciones de nomenclatura utilizadas en sus respectivos ámbitos.

`ARQ-000` establece el marco general en el que dichas normas se integran.

### 22.3. Documentación funcional

Actualmente, las fuentes principales consolidadas para el conocimiento del dominio son:

* [DOM-000 — Mapa del dominio](../02-dominio/DOM-000-Mapa-Dominio.md)
* [DOM-001 — Glosario del dominio](../02-dominio/DOM-001-Glosario-Dominio.md)
* [DOM-002 — Reglas de negocio del dominio](../02-dominio/DOM-002-Reglas-Negocio-Dominio.md)
* [DOM-003 — Modelo conceptual del dominio](../02-dominio/DOM-003-Modelo-Conceptual-Dominio.md)

Sus responsabilidades principales son:

| Documento | Responsabilidad                                                                      |
|-----------|--------------------------------------------------------------------------------------|
| `DOM-000` | Organización y visión general del dominio.                                           |
| `DOM-001` | Vocabulario y significado canónico de los conceptos.                                 |
| `DOM-002` | Reglas de negocio del dominio identificadas internamente mediante `RN-<AREA>-<NNN>`. |
| `DOM-003` | Relaciones, responsabilidades y cardinalidades conceptuales.                         |

Los documentos correspondientes a otros ámbitos funcionales, entre ellos:

* requisitos funcionales;
* requisitos no funcionales;
* procesos;
* casos de uso;
* configuración;
* extensibilidad;
* interoperabilidad;
* y otros ámbitos que lo requieran;

se incorporarán progresivamente a esta relación cuando existan fuentes identificadas que actúen como referencia principal.

La existencia de un ámbito funcional no implica que deba disponer de una familia documental o rama física con el mismo nombre.

No deberán inventarse identificadores ni documentos únicamente para completar anticipadamente esta relación.

### 22.4. Decisiones arquitectónicas

Los documentos `ADR-*` se mantendrán en la rama que mejor represente el ámbito principal de la decisión correspondiente.

No se establece una carpeta exclusiva obligatoria para la familia `ADR`.

Los ADR relevantes para el gobierno documental deberán incorporarse cuando sean creados.

Entre las decisiones que podrían justificar una referencia futura se encuentran:

* cambios significativos de estructura documental;
* modificación del sistema de familias;
* sustitución del modelo de gobierno;
* cambios importantes en la estrategia de trazabilidad;
* o decisiones que alteren de forma sustancial las reglas establecidas por `ARQ-000`.

La ubicación física de un ADR no deberá determinar su identidad ni limitar las relaciones que mantenga con otros ámbitos del proyecto.

### 22.5. Fuentes externas

Las fuentes externas utilizadas para fundamentar decisiones concretas de este documento deberán incorporarse cuando resulte necesario.

Las referencias específicas de nomenclatura deberán mantenerse preferentemente en los documentos `NOM-*` responsables.

Las referencias sobre:

* arquitectura;
* documentación;
* gobierno;
* trazabilidad;
* ADR;
* o metodología;

podrán incorporarse directamente a `ARQ-000` cuando hayan sido utilizadas de forma efectiva para fundamentar alguna de sus reglas.

No deberán añadirse referencias únicamente para aumentar artificialmente la bibliografía.

---
