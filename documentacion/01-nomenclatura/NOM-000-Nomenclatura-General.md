# NOM-000 — Nomenclatura general del proyecto

| Campo                       | Valor                                                                                                                                                                                                                                                                                                                                                                                     |
|-----------------------------|-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| **Documento**               | Nomenclatura general del proyecto                                                                                                                                                                                                                                                                                                                                                         |
| **Identificador**           | `NOM-000`                                                                                                                                                                                                                                                                                                                                                                                 |
| **Versión**                 | 1.1                                                                                                                                                                                                                                                                                                                                                                                       |
| **Estado**                  | Consolidado                                                                                                                                                                                                                                                                                                                                                                               |
| **Autor**                   | Miguel Angel Pastora Pereila                                                                                                                                                                                                                                                                                                                                                              |
| **Fecha de creación**       | 2026-08-07                                                                                                                                                                                                                                                                                                                                                                                |
| **Última revisión**         | 2026-10-14 |
| **Descripción**             | Establece los principios generales que gobiernan las convenciones de nomenclatura utilizadas en las distintas áreas, fases, artefactos y tecnologías del proyecto, así como su relación con las normas de nomenclatura especializadas.                                                                                                                                                    |
| **Documentos relacionados** | [ARQ-000 — Marco de documentación y gobierno de la arquitectura](../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md) · [NOM-001 — Nomenclatura documental](NOM-001-Nomenclatura-Documental.md) · [NOM-002 — Nomenclatura de diseño y UML](NOM-002-Nomenclatura-de-Diseno-y-UML.md) · [NOM-003 — Nomenclatura de base de datos](NOM-003-Nomenclatura-de-Base-de-Datos.md) |
| **Dependencias**            | —                                                                                                                                                                                                                                                                                                                                                                                         |
| **Palabras clave**          | nomenclatura, convenciones, nombres, identificadores, estándares, coherencia                                                                                                                                                                                                                                                                                                              |

---

## Índice

1. [Propósito del documento](#1-propósito-del-documento)
2. [Principios generales de nomenclatura](#2-principios-generales-de-nomenclatura)
3. [Ámbito de aplicación](#3-ámbito-de-aplicación)
4. [Jerarquía de las normas de nomenclatura](#4-jerarquía-de-las-normas-de-nomenclatura)
5. [Nomenclatura general y nomenclaturas especializadas](#5-nomenclatura-general-y-nomenclaturas-especializadas)
6. [Coherencia entre áreas y tecnologías](#6-coherencia-entre-áreas-y-tecnologías)
7. [Convenciones propias de tecnologías y herramientas](#7-convenciones-propias-de-tecnologías-y-herramientas)
8. [Fuentes y referencias de nomenclatura](#8-fuentes-y-referencias-de-nomenclatura)
9. [Tratamiento de excepciones](#9-tratamiento-de-excepciones)
10. [Evolución de las convenciones](#10-evolución-de-las-convenciones)
11. [Incorporación de nuevas normas de nomenclatura](#11-incorporación-de-nuevas-normas-de-nomenclatura)
12. [Normas especializadas](#12-normas-especializadas)
13. [Referencias relacionadas](#13-referencias-relacionadas)

---

## 1. Propósito del documento

`NOM-000` establece el marco general que gobierna las convenciones de nomenclatura utilizadas en el proyecto.

Su finalidad es proporcionar criterios comunes que permitan identificar y nombrar de forma coherente los distintos documentos, conceptos, modelos, artefactos y elementos técnicos que se generen durante la vida del proyecto.

Las convenciones concretas podrán variar según el contexto, lenguaje, tecnología, herramienta o tipo de artefacto. La coherencia del proyecto no requiere utilizar una única forma de escritura en todos ellos, sino disponer de reglas conocidas que permitan comprender cómo se representa un mismo concepto en cada contexto.

Este documento actúa como norma general de referencia para las normas de nomenclatura especializadas.

### 1.1. Objetivo

Los objetivos principales de `NOM-000` son:

* establecer los principios generales que deben cumplir las nomenclaturas del proyecto;
* proporcionar un marco común para las distintas fases y tecnologías;
* determinar cómo se relacionan las normas generales con las especializadas;
* favorecer nombres claros, coherentes, previsibles y mantenibles;
* evitar la creación independiente de convenciones incompatibles;
* permitir que cada tecnología utilice las convenciones apropiadas para su contexto;
* mantener trazabilidad entre distintas representaciones de un mismo concepto;
* establecer cómo deben utilizarse y documentarse las fuentes externas de nomenclatura;
* distinguir las convenciones procedentes de estándares o fuentes externas de las decisiones propias del proyecto;
* establecer criterios para resolver conflictos entre convenciones;
* permitir excepciones justificadas cuando resulten necesarias;
* y permitir incorporar nuevas normas de nomenclatura conforme evolucione el proyecto.

Las convenciones deberán contribuir a facilitar la comprensión del proyecto por personas que no hayan participado en su desarrollo original.

### 1.2. Responsabilidad de NOM-000

`NOM-000` establece los principios comunes de nomenclatura y las reglas necesarias para coordinar las diferentes normas especializadas.

Entre sus responsabilidades se encuentran:

* definir los principios generales de nomenclatura;
* establecer el ámbito de aplicación de las convenciones;
* definir la relación jerárquica entre normas generales y especializadas;
* establecer criterios para utilizar convenciones propias de tecnologías y herramientas;
* definir cómo se identifican las fuentes que fundamentan una convención;
* establecer criterios generales para las excepciones;
* regular la evolución de las convenciones;
* y mantener el catálogo de normas `NOM-*` existentes.

`NOM-000` no deberá reproducir las reglas específicas que correspondan a una norma especializada.

Cuando exista una norma especializada, esta constituirá la fuente principal para las convenciones de su ámbito y deberá mantener coherencia con los principios establecidos en `NOM-000`.

### 1.3. Contenido fuera del alcance

Este documento no establece directamente las convenciones detalladas correspondientes a cada lenguaje, tecnología, herramienta o tipo documental.

Entre otras, deberán mantenerse en normas especializadas las convenciones relativas a:

* documentación;
* identificadores documentales;
* nombres físicos de archivos;
* diseño y modelado UML;
* base de datos;
* APIs;
* PHP y Laravel;
* Java;
* Kotlin y Android;
* pruebas;
* y futuras tecnologías que requieran reglas propias.

Tampoco corresponde a `NOM-000` definir:

* la estructura funcional del sistema;
* el modelo de dominio;
* la estructura de clases;
* el modelo físico de base de datos;
* las tecnologías que deberán utilizarse;
* ni las decisiones de diseño que determinen qué elementos deben existir.

Las normas de nomenclatura determinan **cómo se identifican o nombran los elementos una vez definida su necesidad**, pero no sustituyen las decisiones funcionales, arquitectónicas o técnicas que determinan su existencia.

La existencia de una convención de nomenclatura para un determinado tipo de elemento no implica que el proyecto deba utilizar necesariamente dicho elemento.

Por ejemplo:

* que `NOM-002` establezca cómo nombrar una interfaz no obliga a que una determinada responsabilidad se modele mediante una interfaz;
* que `NOM-003` establezca cómo nombrar una clave foránea no implica que toda relación conceptual deba materializarse mediante una clave foránea física;
* y que `NOM-001` establezca cómo identificar una familia documental no obliga a crear documentos de todas las familias posibles.

La decisión sobre la existencia de cada elemento corresponderá al dominio, análisis, diseño, arquitectura o implementación responsable.

---

## 2. Principios generales de nomenclatura

Las convenciones utilizadas por el proyecto deberán facilitar la comprensión y mantenimiento de sus elementos durante todo su ciclo de vida.

Una nomenclatura adecuada deberá permitir que una persona familiarizada con las reglas del proyecto pueda reconocer la naturaleza y finalidad de un elemento sin depender exclusivamente del conocimiento previo de quien lo creó.

Las convenciones específicas podrán variar entre contextos, pero deberán respetar los principios generales establecidos en este apartado.

### 2.1. Claridad

Los nombres deberán expresar de forma suficientemente clara el concepto, responsabilidad o finalidad del elemento que representan.

Se evitarán, siempre que sea posible:

* nombres excesivamente genéricos;
* abreviaturas innecesarias;
* términos ambiguos;
* nombres cuyo significado dependa exclusivamente del contexto inmediato;
* y denominaciones que dificulten comprender el elemento fuera del lugar donde fue definido.

La longitud de un nombre deberá estar subordinada a su claridad.

No se reducirán nombres únicamente para hacerlos más breves cuando dicha reducción dificulte su interpretación.

Las abreviaturas podrán utilizarse cuando:

* estén ampliamente reconocidas en el dominio o tecnología;
* formen parte de un estándar;
* hayan sido expresamente definidas por el proyecto;
* o permitan mejorar significativamente la legibilidad sin introducir ambigüedad.

### 2.2. Coherencia

Los elementos equivalentes deberán seguir convenciones equivalentes dentro de un mismo contexto.

Una vez adoptada una convención para un determinado tipo de elemento, deberá aplicarse de forma consistente salvo que exista una excepción justificada.

La coherencia no implica que un mismo concepto deba escribirse exactamente igual en todas las tecnologías.

Cada representación deberá respetar las convenciones correspondientes a su contexto.

Por ejemplo, un mismo concepto podrá necesitar diferentes transformaciones cuando se represente como:

* concepto de dominio;
* clase;
* atributo;
* método;
* tabla;
* columna;
* variable;
* endpoint;
* documento;
* o identificador.

Estas diferencias serán coherentes cuando respondan a reglas conocidas y permitan reconocer la relación conceptual entre las distintas representaciones.

### 2.3. Término canónico del dominio

Cuando un nombre técnico represente directamente un concepto definido en el dominio, deberá partir, siempre que resulte razonable, del término canónico establecido en `[DOM-001 — Glosario del dominio](../02-dominio/DOM-001-Glosario-Dominio.md)`.

La transformación necesaria para ajustarlo a una convención técnica podrá modificar:

* capitalización;
* separación de palabras;
* caracteres;
* singular o plural cuando la representación lo requiera;
* sufijos o prefijos técnicos;
* y otros aspectos sintácticos propios del contexto.

Dicha transformación no deberá modificar arbitrariamente el significado funcional del concepto.

Cuando una tecnología necesite utilizar una denominación diferente por razones técnicas, deberá mantenerse una correspondencia suficientemente clara con el concepto de dominio correspondiente.

### 2.4. Previsibilidad

Las convenciones deberán permitir anticipar razonablemente cómo debería denominarse un elemento nuevo.

Una persona que conozca:

* el concepto;
* el tipo de elemento;
* y la norma aplicable;

debería poder determinar su nombre sin necesidad de consultar numerosos ejemplos anteriores.

Para conseguirlo deberán evitarse reglas basadas únicamente en decisiones históricas aisladas o excepciones no documentadas.

La previsibilidad facilitará:

* creación de nuevos elementos;
* revisión;
* búsqueda;
* automatización;
* generación de código o documentación;
* y detección de inconsistencias.

### 2.5. Estabilidad

Los nombres deberán mantenerse estables mientras continúen representando correctamente el concepto o elemento correspondiente.

No deberán modificarse únicamente por preferencias estilísticas posteriores cuando el cambio no aporte una mejora suficiente que justifique su impacto.

La estabilidad resulta especialmente importante en elementos utilizados como referencia desde otros puntos del proyecto.

No obstante, durante las fases de construcción y antes de consolidar una convención podrán realizarse cambios destinados a corregir inconsistencias o mejorar la nomenclatura general.

El principio de estabilidad no deberá utilizarse para conservar indefinidamente una nomenclatura incorrecta, confusa o claramente inadecuada.

### 2.6. Ausencia de ambigüedad

Los nombres deberán permitir diferenciar elementos conceptualmente distintos.

Cuando un término pueda representar diferentes conceptos del dominio, deberá estudiarse si resulta necesario utilizar una denominación más específica.

La existencia histórica de una misma palabra para conceptos diferentes no obliga al proyecto a mantener esa ambigüedad en sus representaciones internas.

Cuando sea necesario deberán distinguirse:

* término utilizado habitualmente por los usuarios;
* significado funcional dentro del dominio;
* y denominación técnica utilizada por el sistema.

Estas diferencias deberán documentarse cuando sean relevantes para comprender el modelo.

La nomenclatura deberá contribuir a reducir ambigüedades, no a trasladarlas sin análisis desde el lenguaje cotidiano al diseño o implementación.

### 2.7. Adecuación al contexto

Cada lenguaje, tecnología, herramienta o estándar puede establecer convenciones propias que mejoren la compatibilidad y comprensión de sus elementos.

El proyecto deberá respetar estas convenciones cuando resulten aplicables y no exista una razón justificada para apartarse de ellas.

Por tanto, no se buscará imponer una única forma textual de nomenclatura a todas las capas del sistema.

La representación de un concepto deberá adaptarse al contexto en el que se utiliza manteniendo, siempre que resulte posible, una correspondencia reconocible con el concepto original.

Las normas especializadas serán responsables de establecer las transformaciones concretas correspondientes a cada ámbito.

### 2.8. Mantenibilidad

Las convenciones deberán facilitar la evolución del proyecto y reducir el coste de incorporación de nuevos elementos.

Una nomenclatura será mantenible cuando:

* pueda comprenderse sin depender de conocimiento personal no documentado;
* disponga de reglas localizables;
* pueda aplicarse de forma consistente;
* permita incorporar nuevos conceptos;
* evite excepciones innecesarias;
* pueda adaptarse a nuevas tecnologías;
* y no obligue a modificar elementos no relacionados cuando aparezca una nueva necesidad.

Las reglas deberán mantenerse en fuentes de referencia claramente identificadas.

Cuando una convención cambie, deberá poder determinarse qué elementos pueden resultar afectados y si resulta necesario adaptar elementos existentes.

### 2.9. Fundamentación y trazabilidad de las convenciones

Las convenciones adoptadas por el proyecto deberán indicar su fundamento cuando procedan de estándares, especificaciones, documentación oficial, bibliografía técnica u otras fuentes externas.

La existencia de una referencia deberá permitir determinar:

* de dónde procede la convención;
* qué fuente fue consultada;
* qué versión o edición se utilizó cuando resulte relevante;
* qué parte de la fuente sustenta la regla;
* y si el proyecto adopta directamente la recomendación o realiza alguna adaptación.

Cuando una convención sea una decisión propia del proyecto y no derive de una fuente externa concreta, deberá poder identificarse como tal.

No deberán atribuirse a estándares, tecnologías o autores convenciones que sean realmente decisiones internas del proyecto.

Las fuentes utilizadas se documentarán mediante el mecanismo de referencias definido en este documento y en las normas especializadas correspondientes.

### 2.10. Preferencia por fuentes autorizadas

Cuando existan varias fuentes para establecer una convención, se dará preferencia, con carácter general, a las fuentes con mayor autoridad sobre el elemento correspondiente.

De forma orientativa, se considerará el siguiente orden:

1. estándares o especificaciones oficiales aplicables;
2. documentación oficial de la tecnología, lenguaje, framework o herramienta;
3. convenciones publicadas por sus responsables;
4. bibliografía técnica reconocida;
5. convenciones ampliamente aceptadas en la comunidad cuando no exista una referencia superior suficiente;
6. decisiones propias del proyecto.

Este orden constituye un criterio general y no una obligación automática de adoptar cualquier recomendación encontrada en una fuente de mayor nivel.

La adecuación al proyecto deberá analizarse en cada caso.

Cuando exista una razón suficiente para adoptar una convención diferente de la recomendada por una fuente de referencia, la desviación deberá quedar identificada y justificada cuando su relevancia lo requiera.

### 2.11. Fuente externa y convención adoptada

La existencia de una fuente externa no implica que su contenido se convierta automáticamente en una regla del proyecto.

Deberán distinguirse:

* **fuente de referencia**, que contiene una norma, recomendación, convención o práctica externa;
* **convención adoptada**, que establece la regla efectivamente utilizada por el proyecto.

Una norma especializada podrá adoptar una fuente:

* íntegramente;
* parcialmente;
* adaptándola al contexto del proyecto;
* o descartando alguna de sus recomendaciones de forma justificada.

Cuando una fuente contenga múltiples recomendaciones, solo deberán considerarse adoptadas aquellas que el documento correspondiente incorpore expresamente o declare aplicables.

Esta separación permitirá actualizar o sustituir fuentes externas sin modificar automáticamente las convenciones vigentes del proyecto.

---

## 3. Ámbito de aplicación

Los principios establecidos en `NOM-000` son aplicables a los elementos creados y mantenidos por el proyecto siempre que exista capacidad para determinar su nomenclatura.

Su aplicación comprende tanto la documentación como los diferentes artefactos generados durante las fases de análisis, diseño, implementación, pruebas, despliegue y mantenimiento.

La existencia de este marco común no implica que todos los elementos deban utilizar la misma forma de escritura.

Cada ámbito podrá disponer de una norma especializada que adapte estos principios a sus necesidades, estándares, tecnologías y herramientas.

Cuando un elemento sea definido o controlado por una fuente externa, se aplicarán los criterios establecidos para elementos externos y excepciones.

### 3.1. Documentación

Las convenciones documentales deberán permitir identificar, organizar, localizar y referenciar de forma coherente los documentos generados por el proyecto.

Este ámbito comprende, entre otros elementos:

* identificadores documentales;
* familias documentales;
* títulos;
* nombres físicos de archivos;
* nombres de directorios cuando estén sujetos a una convención;
* versiones;
* estados;
* referencias entre documentos;
* referencias bibliográficas;
* cabeceras;
* índices;
* y otros elementos utilizados para estructurar la documentación.

Las reglas concretas de este ámbito deberán establecerse en la norma especializada de nomenclatura documental.

### 3.2. Arquitectura y diseño

Las convenciones de arquitectura y diseño deberán proporcionar criterios coherentes para nombrar los elementos utilizados durante el modelado del sistema.

Este ámbito podrá comprender:

* modelos;
* diagramas;
* paquetes;
* clases;
* interfaces;
* atributos;
* operaciones;
* parámetros;
* asociaciones;
* roles;
* enumeraciones;
* componentes;
* estados;
* mensajes;
* y otros elementos de modelado.

Cuando el elemento esté definido por un estándar de modelado, deberán estudiarse las convenciones de dicho estándar antes de establecer una regla propia.

Cuando una herramienta de modelado imponga restricciones o utilice una representación específica, estas deberán diferenciarse de las reglas conceptuales del proyecto.

Las convenciones concretas aplicables al diseño y UML deberán establecerse en su norma especializada.

La fuente especializada actualmente responsable de este ámbito es:

[NOM-002 — Nomenclatura de diseño y UML](NOM-002-Nomenclatura-de-Diseno-y-UML.md)

La utilización de Visual Paradigm 17 no deberá convertir las convenciones específicas de la herramienta en reglas generales de nomenclatura UML salvo que el proyecto decida adoptarlas expresamente.

La nomenclatura deberá distinguir igualmente entre el elemento canónico y su materialización en una herramienta concreta. Un nombre, identificador, etiqueta, restricción o convención exigidos únicamente por una tecnología deberán documentarse como específicos de implementación y no propagarse automáticamente al modelo general.

Cuando exista documentación de implementación para una herramienta, esta deberá conservar la correspondencia con la denominación canónica y señalar de forma expresa cualquier adaptación técnica necesaria.

La identidad de la implantación de referencia tampoco deberá incorporarse a nombres generales salvo que el elemento pertenezca realmente a dicha implantación. En particular, `FAVM` podrá conservarse cuando identifique la implantación, una fuente, un contexto histórico o académico, pero no deberá utilizarse como prefijo o calificador general del producto únicamente por haber sido la primera implantación.

### 3.3. Base de datos

La nomenclatura de base de datos deberá establecer criterios para identificar de forma coherente los elementos utilizados en los modelos de persistencia y en los sistemas gestores correspondientes.

Este ámbito podrá comprender:

* esquemas;
* bases de datos;
* tablas;
* columnas;
* claves primarias;
* claves foráneas;
* índices;
* restricciones únicas;
* restricciones de comprobación;
* vistas;
* procedimientos;
* funciones;
* disparadores;
* secuencias;
* migraciones;
* y otros elementos de persistencia.

Las convenciones deberán considerar tanto la claridad conceptual como las restricciones y prácticas de los sistemas gestores utilizados.

La norma especializada correspondiente determinará las reglas concretas y su relación con los conceptos y modelos de diseño.

La fuente especializada actualmente responsable de este ámbito es:

[NOM-003 — Nomenclatura de base de datos](NOM-003-Nomenclatura-de-Base-de-Datos.md)

Las convenciones de base de datos determinarán cómo nombrar los elementos de persistencia una vez que el modelo responsable haya establecido su existencia.

No deberán utilizarse las reglas de nomenclatura para deducir automáticamente tablas, columnas, claves, índices o restricciones a partir del modelo conceptual.

### 3.4. Backend

La nomenclatura del backend podrá comprender los elementos propios del lenguaje, framework y arquitectura utilizados para implementar los servicios del sistema.

Entre ellos podrán encontrarse:

* espacios de nombres;
* paquetes;
* módulos;
* clases;
* interfaces;
* traits u otros mecanismos equivalentes;
* propiedades;
* métodos;
* variables;
* constantes;
* controladores;
* servicios;
* repositorios;
* validadores;
* eventos;
* tareas;
* migraciones;
* rutas;
* archivos de configuración;
* y otros elementos propios de la implementación.

Las normas aplicables deberán respetar, siempre que resulte razonable, las convenciones oficiales del lenguaje y framework utilizados.

Las convenciones específicas se documentarán cuando comience la fase correspondiente y exista una necesidad real de formalizarlas.

### 3.5. Interfaces e interoperabilidad

La nomenclatura aplicable a interfaces e interoperabilidad deberá facilitar el intercambio de información tanto entre componentes propios como con sistemas externos.

Podrá comprender:

* APIs;
* recursos;
* endpoints;
* parámetros;
* campos;
* estructuras de intercambio;
* eventos;
* mensajes;
* códigos;
* archivos de intercambio;
* formatos;
* versiones;
* y otros identificadores expuestos fuera del componente que los genera.

Las convenciones deberán prestar especial atención a la estabilidad y compatibilidad, dado que un cambio de nombre en una interfaz puede afectar a sistemas independientes.

Cuando una interfaz deba ajustarse a una especificación externa, la nomenclatura exigida por dicha especificación deberá mantenerse aunque no coincida con las convenciones internas del proyecto.

La transformación entre la representación externa y la representación interna deberá realizarse sin alterar innecesariamente el contrato externo.

### 3.6. Aplicaciones cliente

Las aplicaciones cliente podrán disponer de convenciones específicas derivadas del lenguaje, plataforma, framework o arquitectura utilizados.

Este ámbito podrá comprender:

* paquetes;
* módulos;
* clases;
* interfaces;
* componentes;
* pantallas;
* vistas;
* modelos;
* propiedades;
* métodos;
* variables;
* recursos;
* identificadores de interfaz;
* rutas de navegación;
* archivos;
* y otros elementos propios de cada plataforma.

No se exigirá que distintas aplicaciones cliente utilicen exactamente la misma representación textual para un concepto cuando sus tecnologías establezcan convenciones diferentes.

La coherencia deberá mantenerse mediante la correspondencia conceptual y las reglas de transformación definidas para cada contexto.

### 3.7. Pruebas y otros artefactos

Las convenciones también podrán aplicarse a los elementos utilizados para verificar, construir, desplegar y mantener el proyecto.

Entre ellos podrán encontrarse:

* casos de prueba;
* clases de prueba;
* métodos de prueba;
* datos de prueba;
* escenarios;
* fixtures;
* scripts;
* archivos de configuración;
* recursos;
* paquetes de distribución;
* artefactos generados;
* y otros elementos auxiliares.

Las convenciones especializadas se crearán únicamente cuando exista suficiente necesidad para justificar su formalización.

Los artefactos generados automáticamente por herramientas podrán seguir las convenciones propias del generador cuando resulte necesario para garantizar su funcionamiento o mantenimiento.

---

## 4. Jerarquía de las normas de nomenclatura

Las convenciones del proyecto se organizan mediante distintos niveles de especialización.

La jerarquía tiene como finalidad determinar qué norma debe consultarse para cada elemento y cómo resolver posibles diferencias entre reglas generales, normas especializadas, estándares y requisitos propios de una tecnología o sistema externo.

Una norma de mayor especialización podrá concretar una regla general, pero no deberá contradecirla arbitrariamente.

Cuando resulte necesario apartarse de un principio superior, deberá existir una razón identificable y, cuando su relevancia lo justifique, documentada.

### 4.1. Principios generales

`NOM-000` constituye la referencia general para las convenciones de nomenclatura del proyecto.

Sus principios son aplicables a todas las normas especializadas salvo cuando:

* una característica propia del ámbito requiera una adaptación;
* exista una obligación externa incompatible;
* una tecnología imponga una restricción necesaria;
* un estándar aplicable establezca otra convención;
* o exista una excepción expresamente justificada.

`NOM-000` no deberá utilizarse para concentrar las reglas específicas de todos los ámbitos.

Su función es establecer el marco que permite que dichas reglas especializadas sean coherentes entre sí.

### 4.2. Normas especializadas

Las normas especializadas `NOM-*` desarrollarán las convenciones correspondientes a ámbitos concretos.

Cada norma deberá indicar claramente:

* su ámbito;
* los elementos a los que se aplica;
* las fuentes utilizadas;
* las reglas adoptadas;
* las excepciones conocidas;
* y su relación con otras normas cuando corresponda.

Una norma especializada constituirá la fuente principal de nomenclatura para los elementos incluidos en su ámbito.

Por ejemplo, una vez creada y vigente la norma de nomenclatura documental, las reglas concretas sobre identificadores, nombres de archivos o familias documentales deberán consultarse en dicha norma y no reproducirse íntegramente en `NOM-000`.

Cuando dos normas especializadas puedan afectar al mismo elemento, deberá determinarse cuál tiene responsabilidad sobre cada aspecto de su nomenclatura.

### 4.3. Reglas específicas de tecnología o herramienta

Los lenguajes, frameworks, estándares, protocolos y herramientas pueden establecer:

* convenciones recomendadas;
* convenciones necesarias;
* restricciones sintácticas;
* nombres reservados;
* estructuras generadas automáticamente;
* o requisitos de compatibilidad.

Estas reglas deberán ser consideradas por la norma especializada correspondiente.

Se distinguirá entre:

* **restricción obligatoria**, sin cuyo cumplimiento el elemento no sería válido o compatible;
* **convención oficial o recomendada**, que constituye la práctica preferente de la tecnología;
* **comportamiento propio de una herramienta**, que puede afectar únicamente a su representación o funcionamiento;
* y **preferencia del proyecto**, adoptada cuando existe libertad para elegir.

Esta distinción deberá evitar que una limitación concreta de una herramienta sea interpretada incorrectamente como una regla general de arquitectura o nomenclatura.

Cuando el proyecto cambie de herramienta manteniendo el mismo estándar o tecnología, las convenciones que dependan exclusivamente de la herramienta deberán poder revisarse sin afectar innecesariamente al resto del sistema.

### 4.4. Resolución de conflictos

Cuando varias convenciones aplicables propongan reglas diferentes para un mismo elemento, deberá determinarse cuál corresponde utilizar atendiendo al contexto y al origen de cada regla.

Como criterio general, se seguirá el siguiente orden de análisis:

1. Determinar si existe una obligación externa que deba respetarse.
2. Determinar si existe una restricción sintáctica o técnica de la tecnología utilizada.
3. Consultar el estándar o especificación oficial aplicable.
4. Consultar la documentación o convención oficial de la tecnología, framework o herramienta.
5. Consultar la norma especializada del proyecto.
6. Aplicar los principios generales establecidos en `NOM-000`.
7. Adoptar una decisión propia cuando las fuentes anteriores no proporcionen una solución suficiente.

Este orden debe utilizarse como criterio de análisis y no como una sustitución del razonamiento.

Este orden representa un procedimiento de análisis de las fuentes y restricciones aplicables, no una jerarquía normativa absoluta.

Deberá distinguirse especialmente entre:

* una obligación que debe cumplirse;
* una restricción técnica necesaria;
* una convención oficial recomendada;
* y una decisión consciente del proyecto.

Una recomendación externa no deberá invalidar automáticamente una convención interna consolidada cuando ambas sean técnicamente válidas y exista una razón suficientemente justificada para mantener la decisión del proyecto.

Las obligaciones de compatibilidad, sintaxis, normativa o contrato externo sí deberán respetarse dentro del ámbito en el que resulten aplicables.

Una regla externa no deberá extenderse automáticamente a ámbitos para los que no fue definida.

Cuando una convención externa deba conservarse para garantizar compatibilidad, podrá utilizarse una representación diferente internamente si existe una transformación claramente definida entre ambas.

Cuando el conflicto no pueda resolverse aplicando las normas existentes, deberá:

* documentarse la convención adoptada;
* identificarse su fundamento;
* registrar la excepción si corresponde;
* y valorar si la decisión tiene suficiente relevancia para documentarse mediante un ADR.

### 4.5. Alcance de la prioridad

La prioridad de una norma deberá entenderse dentro de su ámbito de responsabilidad.

Una norma especializada no adquiere prioridad general sobre otras normas por disponer de un identificador concreto o por haberse creado posteriormente.

Por ejemplo:

* `NOM-003` gobierna la nomenclatura de los elementos de persistencia incluidos en su ámbito;
* `NOM-002` gobierna la nomenclatura de los elementos de diseño y UML incluidos en su ámbito;
* una futura norma Java podrá gobernar los elementos propios de código Java;
* y `NOM-001` gobierna la identificación y representación documental.

Cuando un concepto atraviese varios ámbitos, cada representación podrá seguir su norma correspondiente.

La relación entre ellas deberá mantenerse mediante correspondencia conceptual y trazabilidad, no mediante la imposición de una única sintaxis.

### 4.6. Obligaciones externas

Los elementos cuyo nombre venga determinado por un organismo, estándar, protocolo, formato o sistema externo deberán conservar la nomenclatura exigida cuando sea necesaria para garantizar:

* validez;
* compatibilidad;
* interoperabilidad;
* cumplimiento normativo;
* o correcta interpretación por el destinatario.

Estos nombres podrán no respetar las convenciones internas del proyecto.

En dichos casos no se considerarán una inconsistencia.

Cuando sea necesario utilizar internamente el mismo dato o concepto, podrá definirse una representación adaptada a las convenciones internas y establecer una correspondencia explícita entre ambas.

No deberán modificarse nombres pertenecientes a contratos externos únicamente para ajustarlos estéticamente a las convenciones internas del proyecto.

---
## 5. Nomenclatura general y nomenclaturas especializadas

La nomenclatura del proyecto se organiza mediante una norma general y las normas especializadas que resulten necesarias para cada ámbito.

Esta organización permite mantener principios comunes sin concentrar en un único documento todas las convenciones correspondientes a documentación, diseño, base de datos, lenguajes, frameworks, interfaces, pruebas u otras tecnologías.

Cada regla deberá mantenerse, siempre que sea posible, en una única fuente principal de referencia.

### 5.1. Responsabilidad de NOM-000

`NOM-000` constituye el marco general de nomenclatura del proyecto.

Su responsabilidad consiste en establecer:

* los principios generales de nomenclatura;
* los criterios comunes aplicables a las normas especializadas;
* la relación entre convenciones de distintos ámbitos;
* los criterios de prioridad y resolución de conflictos;
* el tratamiento general de fuentes externas;
* el tratamiento de excepciones;
* los principios para la evolución de las convenciones;
* y los criterios para incorporar nuevas normas de nomenclatura.

`NOM-000` no deberá convertirse en un catálogo de todas las reglas concretas utilizadas por el proyecto.

Cuando una convención pertenezca claramente a un ámbito especializado, deberá definirse en el documento `NOM-*` responsable de dicho ámbito.

### 5.2. Responsabilidad de las normas especializadas

Cada norma especializada deberá desarrollar las convenciones correspondientes a un ámbito suficientemente definido.

Entre sus responsabilidades podrán encontrarse:

* identificar los elementos incluidos en su ámbito;
* establecer las convenciones aplicables;
* indicar las fuentes utilizadas;
* documentar las reglas adoptadas por el proyecto;
* definir las transformaciones necesarias entre representaciones;
* identificar excepciones;
* y relacionarse con otras normas cuando existan elementos compartidos.

Una norma especializada deberá poder consultarse de forma suficientemente independiente para conocer las convenciones aplicables a su ámbito, sin obligar a recorrer documentos de otras tecnologías para descubrir sus reglas básicas.

Esto no implica reproducir los principios generales de `NOM-000`.

Cuando resulte necesario, la norma especializada deberá referenciar el apartado correspondiente de esta norma general.

### 5.3. Fuente única de referencia

Cada convención deberá disponer, siempre que resulte posible, de una única fuente normativa interna.

Por ejemplo:

* las reglas de identificación documental deberán mantenerse en la norma de nomenclatura documental;
* las convenciones de clases y otros elementos UML deberán mantenerse en la norma de diseño y UML;
* las convenciones de tablas, columnas, claves, índices y restricciones deberán mantenerse en la norma de base de datos;
* y las convenciones específicas de futuros lenguajes o frameworks deberán mantenerse en sus normas correspondientes.

Otros documentos podrán mostrar ejemplos o recordar una regla cuando resulte útil para comprender su contenido, pero deberán referenciar la norma responsable cuando sea necesario conocer la definición completa y vigente.

La existencia de una fuente externa no sustituye esta fuente normativa interna.

La fuente externa fundamenta o condiciona una convención.

La norma `NOM-*` correspondiente determina qué convención adopta efectivamente el proyecto.

| Ámbito                                      | Fuente normativa actual                                                                           |
|---------------------------------------------|---------------------------------------------------------------------------------------------------|
| principios generales de nomenclatura        | `NOM-000`                                                                                         |
| documentación                               | `NOM-001`                                                                                         |
| diseño y UML                                | `NOM-002`                                                                                         |
| base de datos                               | `NOM-003`                                                                                         |
| término y significado funcional del dominio | `DOM-001`                                                                                         |
| tecnologías sin norma especializada propia  | documentación oficial aplicable + principios de `NOM-000`, salvo decisión específica del proyecto |

`DOM-001` no constituye una norma de nomenclatura técnica.

Su inclusión en esta relación indica que constituye la fuente principal del término y significado funcional cuando un elemento técnico representa un concepto del dominio.

La norma `NOM-*` correspondiente determina posteriormente cómo debe transformarse dicho término para representarlo en su contexto técnico.

### 5.4. Referencias entre normas

Las normas especializadas podrán necesitar relacionarse entre sí.

Estas relaciones deberán utilizarse cuando una convención de un ámbito dependa de otra o cuando sea necesario conocer cómo se transforma un elemento entre diferentes representaciones.

Por ejemplo, la norma de base de datos podrá referenciar la norma de diseño y UML para explicar la correspondencia entre determinados elementos conceptuales y su representación persistente.

Del mismo modo, una futura norma Laravel podrá relacionarse con:

* nomenclatura de base de datos;
* nomenclatura de APIs;
* nomenclatura documental;
* u otras normas aplicables.

Las referencias entre normas no deberán utilizarse para trasladar la responsabilidad de una regla al documento incorrecto.

Cada norma deberá seguir siendo responsable de las convenciones propias de su ámbito.

Las referencias entre normas deberán mantener diferenciadas:

* identidad conceptual;
* representación UML;
* representación persistente;
* representación documental;
* y representación propia de cada tecnología.

La coincidencia o similitud entre nombres no deberá utilizarse como sustituto de la trazabilidad entre dichos elementos.

### 5.5. Especialización progresiva

Las normas especializadas se crearán conforme aparezca una necesidad real de formalizar convenciones.

No será necesario disponer desde el inicio de una norma independiente para cada tecnología que pueda utilizarse en el futuro.

Una nueva norma podrá justificarse cuando:

* exista un conjunto suficiente de convenciones propias;
* las reglas sean utilizadas de forma recurrente;
* exista riesgo de inconsistencias;
* varias personas o componentes necesiten compartir las mismas convenciones;
* sea necesario relacionar las convenciones con fuentes externas;
* o la separación mejore significativamente el mantenimiento y consulta de la normativa.

Hasta que exista una norma especializada, podrán aplicarse las convenciones oficiales de la tecnología correspondiente y los principios generales de `NOM-000`, siempre que no exista una decisión específica del proyecto que establezca otra regla.

Cuando se cree posteriormente la norma especializada, deberá revisar y formalizar las convenciones que ya estén siendo utilizadas.

---

## 6. Coherencia entre áreas y tecnologías

Un mismo concepto puede aparecer representado en diferentes áreas del proyecto.

Estas representaciones podrán utilizar formas distintas de nomenclatura debido a las convenciones propias de cada contexto.

La coherencia no exige que todas las representaciones tengan exactamente el mismo nombre físico.

Exige que:

* representen correctamente el mismo concepto cuando corresponda;
* utilicen las convenciones aplicables a su contexto;
* puedan relacionarse de forma comprensible;
* y las transformaciones entre representaciones sean previsibles siempre que resulte posible.

La nomenclatura deberá contribuir a mantener esta correspondencia sin crear un acoplamiento innecesario entre tecnologías.

### 6.1. Identidad conceptual y representación técnica

Deberá distinguirse entre la **identidad conceptual** de un elemento y las diferentes formas técnicas utilizadas para representarlo.

Un concepto del dominio existe independientemente de:

* cómo se denomine una clase;
* cómo se almacene en una tabla;
* cómo se represente mediante JSON;
* cómo se utilice en PHP;
* cómo se represente en Java o Kotlin;
* o cómo aparezca en una interfaz de usuario.

Las representaciones técnicas deberán derivarse del concepto cuando exista una correspondencia real, pero no deberán utilizarse para redefinir artificialmente su significado.

Tampoco deberá asumirse que cada concepto necesita una representación directa en todas las capas.

Un concepto podrá:

* no requerir persistencia propia;
* representarse mediante varias clases;
* agrupar varias estructuras técnicas;
* derivarse de otros datos;
* o existir únicamente en determinados contextos.

La nomenclatura deberá aplicarse después de determinar correctamente la responsabilidad del elemento.

### 6.2. Correspondencia entre nombres

Cuando un mismo concepto disponga de representaciones equivalentes en varias áreas, sus nombres deberán conservar una correspondencia reconocible siempre que las convenciones aplicables lo permitan.

Por ejemplo, un concepto denominado **Persona de contacto** podría representarse en diferentes contextos mediante formas como:

| Contexto                         | Representación ilustrativa |
|----------------------------------|----------------------------|
| Concepto de dominio              | Persona de contacto        |
| Clase                            | `PersonaContacto`          |
| Atributo o elemento `snake_case` | `persona_contacto`         |
| Variable `camelCase`             | `personaContacto`          |

Estas representaciones muestran cómo un mismo término puede transformarse conforme a las convenciones propias de cada ámbito.

Las reglas concretas que determinan la forma válida en cada contexto deberán mantenerse exclusivamente en la norma especializada responsable.

Por tanto, los ejemplos de este apartado no constituyen por sí mismos una fuente normativa para decidir si un elemento utiliza `PascalCase`, `camelCase`, `snake_case` u otra convención.

Cuando una transformación directa produzca un nombre incorrecto, ambiguo o contrario a las convenciones del ámbito destino, deberá priorizarse la claridad y corrección del nombre sobre la correspondencia puramente mecánica.

### 6.3. Transformaciones de nomenclatura

Las transformaciones entre contextos deberán ser previsibles cuando exista una correspondencia suficientemente directa.

Las normas especializadas podrán establecer transformaciones relativas a:

* uso de mayúsculas y minúsculas;
* separación de palabras;
* singular y plural;
* prefijos;
* sufijos;
* abreviaturas;
* nombres de relaciones;
* identificadores;
* y otras características propias del ámbito.

No se establecerá en `NOM-000` una transformación universal entre todos los contextos.

Cada norma especializada deberá determinar las reglas que correspondan a los elementos bajo su responsabilidad.

Las transformaciones automáticas proporcionadas por frameworks o herramientas deberán documentarse cuando afecten a la nomenclatura observable del proyecto.

Cuando una transformación automática no produzca el resultado adecuado, podrá definirse explícitamente la correspondencia necesaria.

### 6.4. Trazabilidad entre representaciones

La correspondencia entre elementos de distintas áreas no deberá depender exclusivamente de que sus nombres sean parecidos.

La trazabilidad deberá poder establecer relaciones explícitas cuando resulte necesario.

Esto será especialmente importante cuando:

* los nombres difieran significativamente;
* exista más de una representación técnica de un mismo concepto;
* varios conceptos se agrupen en una estructura técnica;
* un elemento externo utilice una nomenclatura diferente;
* exista una transformación por compatibilidad;
* o una decisión de diseño rompa deliberadamente la correspondencia directa.

La trazabilidad podrá apoyarse en:

* identificadores documentales;
* referencias;
* modelos;
* documentación de diseño;
* tablas de correspondencia;
* metadatos;
* o mecanismos que se definan posteriormente.

La semejanza entre nombres facilita la comprensión, pero no sustituye una relación formal cuando esta sea necesaria.

### 6.5. Nombres funcionales y nombres técnicos

Los términos utilizados por usuarios y especialistas del dominio podrán diferir de los nombres utilizados internamente por el sistema.

Cuando exista una diferencia relevante deberán distinguirse, según corresponda:

* término oficial;
* término canónico del dominio;
* denominación habitual o coloquial;
* nombre técnico interno;
* y nombre exigido por un sistema externo.

`[DOM-001 — Glosario del dominio](../02-dominio/DOM-001-Glosario-Dominio.md)` constituye la referencia principal para el término canónico y el significado funcional de los conceptos del dominio.

Las normas de nomenclatura determinarán cómo deben transformarse dichos términos para representarlos en los diferentes contextos técnicos.

Cuando varios términos se utilicen habitualmente para un mismo concepto, `DOM-001` deberá determinar, cuando resulte necesario, cuál actúa como término canónico y cuáles se consideran sinónimos, denominaciones alternativas o términos desaconsejados.

Una norma técnica no deberá modificar por sí misma el significado funcional de un término para facilitar su representación en una tecnología concreta.

### 6.6. Independencia entre capas

Las convenciones de una capa no deberán imponerse automáticamente sobre otras capas.

Por ejemplo:

* una tabla no deberá recibir un nombre únicamente porque coincida con una clase;
* una clase no deberá denominarse de determinada forma únicamente para coincidir con una tabla;
* un campo de API no deberá modificarse únicamente para reproducir el nombre de una columna;
* y una etiqueta de interfaz no deberá derivarse automáticamente del nombre técnico de un atributo.

Cada elemento deberá utilizar un nombre adecuado a su responsabilidad y contexto.

Cuando existan mecanismos automáticos de correspondencia que aporten ventajas suficientes, las normas especializadas podrán adoptar convenciones compatibles con ellos siempre que no degraden la claridad del modelo.

La comodidad de una herramienta o framework no deberá ser el único criterio para definir la nomenclatura conceptual del proyecto.

### 6.7. Correspondencia con elementos externos

Los nombres definidos por sistemas u organismos externos deberán mantenerse diferenciados de las representaciones internas cuando utilicen convenciones distintas.

Podrá existir, por ejemplo, una correspondencia entre:

* campo oficial de un formulario;
* campo de un archivo de intercambio;
* propiedad de una API externa;
* concepto del dominio;
* atributo interno;
* y columna persistente.

Cuando resulte necesario, esta correspondencia deberá documentarse explícitamente.

La adaptación de un nombre externo a una convención interna no deberá alterar el significado, formato o contrato requerido por el sistema externo.

Esto permitirá que la representación interna pueda evolucionar sin modificar indebidamente los intercambios oficiales o contratos externos.

### 6.8. Coherencia semántica por encima de la similitud textual

La prioridad principal de la nomenclatura será conservar correctamente el significado de los elementos.

Dos elementos con nombres similares no deberán considerarse equivalentes únicamente por dicha similitud.

Del mismo modo, dos elementos con nombres diferentes podrán representar el mismo concepto en contextos distintos.

Cuando exista conflicto entre:

* mantener una similitud textual;
* o utilizar un nombre que represente correctamente el significado;

deberá priorizarse la corrección semántica.

Este principio resulta especialmente importante durante la evolución del modelo, cuando términos utilizados inicialmente pueden adquirir un significado más preciso o descubrirse que representaban conceptos diferentes.

---

## 7. Convenciones propias de tecnologías y herramientas

El proyecto utilizará diferentes lenguajes, tecnologías, estándares, frameworks y herramientas a lo largo de sus distintas fases.

Cada uno de ellos podrá establecer convenciones, restricciones o prácticas propias que deberán ser consideradas antes de definir una nomenclatura específica del proyecto.

La adopción de una tecnología no implica que todas sus prácticas habituales deban convertirse automáticamente en normas del proyecto.

Las normas especializadas deberán determinar qué convenciones externas resultan aplicables, cuáles son adoptadas y qué adaptaciones son necesarias.

### 7.1. Convenciones externas

Las convenciones externas podrán proceder, entre otras fuentes, de:

* estándares;
* especificaciones;
* lenguajes de programación;
* frameworks;
* sistemas gestores de bases de datos;
* protocolos;
* formatos de intercambio;
* herramientas de diseño;
* plataformas;
* organismos externos;
* y bibliografía técnica reconocida.

Antes de establecer una convención propia para un elemento deberá comprobarse si su contexto dispone de una convención oficial o suficientemente establecida.

La existencia de una convención externa deberá documentarse cuando se utilice como fundamento de una regla del proyecto.

### 7.2. Convenciones del proyecto

El proyecto podrá establecer convenciones propias cuando:

* no exista una convención externa aplicable;
* existan varias alternativas igualmente válidas;
* sea necesario mantener coherencia entre diferentes tecnologías;
* la convención externa no resuelva suficientemente las necesidades del proyecto;
* sea necesario reducir ambigüedades;
* o exista una razón arquitectónica, funcional o de mantenimiento que justifique una regla específica.

Las convenciones propias deberán respetar los principios establecidos en `NOM-000`.

Cuando una decisión propia se aparte de una recomendación externa relevante, deberá identificarse la diferencia y justificarse cuando resulte necesario.

No deberá atribuirse una convención propia del proyecto a una fuente externa que no la establezca.

### 7.3. Compatibilidad con frameworks y herramientas

Las herramientas y frameworks podrán aplicar transformaciones automáticas, generar nombres o asumir determinadas convenciones.

Estas características deberán considerarse cuando puedan:

* reducir configuración innecesaria;
* mejorar la interoperabilidad;
* facilitar el mantenimiento;
* evitar código repetitivo;
* permitir generación automática;
* o reducir errores.

No obstante, una convención no deberá adoptarse únicamente porque sea el comportamiento predeterminado de una herramienta si produce nombres incorrectos, ambiguos o contrarios al significado del dominio.

Cuando sea necesario apartarse del comportamiento automático, la norma especializada deberá establecer la convención utilizada y, cuando corresponda, el mecanismo de correspondencia.

Las limitaciones específicas de una herramienta no deberán convertirse automáticamente en reglas generales aplicables a otras herramientas o tecnologías.

### 7.4. Prioridad de convenciones

Cuando una tecnología disponga de convenciones oficiales suficientemente definidas, se preferirá su utilización siempre que:

* sean compatibles con las necesidades del proyecto;
* no entren en conflicto con obligaciones externas;
* no produzcan ambigüedad;
* y no exista una decisión justificada que aconseje otra solución.

La adopción de convenciones propias deberá realizarse con prudencia cuando implique apartarse de prácticas ampliamente utilizadas en la tecnología correspondiente.

El objetivo será que un desarrollador familiarizado con una tecnología pueda reconocer las convenciones habituales al trabajar en el proyecto sin necesidad de aprender diferencias arbitrarias.

### 7.5. Caracteres en identificadores y nombres técnicos

Los identificadores y nombres técnicos definidos y controlados por el proyecto deberán utilizar, como criterio general, caracteres suficientemente compatibles con los lenguajes, sistemas, formatos y herramientas en los que deban utilizarse.

Cuando un elemento tenga carácter técnico y no esté destinado principalmente a lectura humana, se utilizará como criterio general una representación normalizada que evite:

* la letra `ñ` o `Ñ`;
* vocales acentuadas;
* diéresis;
* y otros caracteres diacríticos o especiales equivalentes cuando exista una representación técnica adecuada.

Cuando un concepto contenga estos caracteres en su denominación natural, su representación técnica deberá normalizarse.

Por ejemplo:

| Denominación natural | Representación técnica base |
|----------------------|-----------------------------|
| Año                  | `anio`                      |
| Número               | `numero`                    |
| Descripción          | `descripcion`               |
| Dirección            | `direccion`                 |
| Málaga               | `malaga`                    |

La forma final dependerá además de la convención correspondiente al contexto, por ejemplo `PascalCase`, `camelCase`, `snake_case` u otra establecida por la norma especializada.

Por tanto, una denominación como **Año de creación** podrá dar lugar a representaciones técnicas derivadas de `anio` y `creacion`, pero será la norma especializada responsable del elemento la que determine su sintaxis definitiva.

Las normas especializadas podrán concretar:

* qué elementos se consideran nombres técnicos;
* qué caracteres están permitidos;
* qué separadores pueden utilizarse;
* cómo debe realizarse la normalización;
* y qué excepciones resultan necesarias por las características del ámbito.

Esta normalización tiene como objetivos:

* mejorar la compatibilidad entre tecnologías;
* evitar diferencias de codificación o tratamiento de caracteres;
* facilitar búsquedas y referencias;
* reducir problemas en herramientas y sistemas externos;
* y mantener una transformación técnica previsible.

Esta regla no obliga a eliminar caracteres propios del idioma español en elementos destinados principalmente a lectura humana, salvo que una norma especializada establezca otra cosa por razones de compatibilidad.

Entre otros, podrán conservar la ortografía natural cuando corresponda:

* documentación narrativa;
* títulos;
* nombres visibles de diagramas;
* textos de interfaz;
* mensajes;
* informes;
* contenido introducido por usuarios;
* nombres propios;
* denominaciones oficiales;
* y otros datos cuyo valor deba conservarse correctamente.

Por tanto:

**nombre técnico ≠ denominación destinada a lectura humana**.

La normalización deberá afectar a la representación técnica cuando corresponda, no al significado del concepto ni al contenido lingüístico almacenado o presentado por el sistema.

### 7.6. Elementos externos

Cuando un elemento externo contenga caracteres o convenciones diferentes de las utilizadas internamente, deberá conservarse su representación original cuando sea necesaria para:

* cumplir un contrato;
* interpretar correctamente la información;
* mantener compatibilidad;
* realizar un intercambio;
* reproducir una denominación oficial;
* o conservar el dato recibido.

Si el mismo elemento necesita una representación técnica interna diferente, deberá establecerse la correspondencia correspondiente.

No deberán modificarse unilateralmente nombres pertenecientes a formatos o contratos externos para adaptarlos a las convenciones internas.

---

## 8. Fuentes y referencias de nomenclatura

Las convenciones de nomenclatura deberán estar fundamentadas siempre que procedan de estándares, especificaciones, documentación oficial, bibliografía técnica u otras fuentes externas.

El objetivo de mantener estas referencias es permitir conocer:

* el origen de una convención;
* el contexto en el que fue definida;
* la autoridad de la fuente;
* la versión consultada;
* las posibles limitaciones de su aplicación;
* y las razones por las que el proyecto la adopta, adapta o descarta.

Las referencias deberán utilizarse como soporte de las decisiones del proyecto y no como sustitución de la norma interna.

### 8.1. Principio de fundamentación

Cuando una convención adoptada derive de una fuente externa relevante, la norma especializada deberá permitir identificar dicha fuente.

La referencia deberá ser suficientemente precisa para que otra persona pueda:

1. identificar la fuente;
2. localizarla cuando continúe disponible;
3. comprobar qué establece;
4. determinar qué versión fue utilizada;
5. y comprender cómo ha sido aplicada por el proyecto.

No será necesario incorporar una referencia externa para cada decisión menor cuando varias reglas procedan claramente de una misma fuente y la relación pueda establecerse sin ambigüedad.

Tampoco deberán incorporarse referencias únicamente para aparentar fundamentación cuando la fuente no sustente realmente la regla adoptada.

### 8.2. Tipos de fuentes

Las referencias podrán clasificarse, entre otras, como:

| Tipo                       | Descripción                                                                                          |
|----------------------------|------------------------------------------------------------------------------------------------------|
| **Estándar**               | Norma o especificación publicada por un organismo reconocido.                                        |
| **Especificación oficial** | Documento que define formalmente un lenguaje, protocolo, formato o tecnología.                       |
| **Documentación oficial**  | Documentación publicada por los responsables de una tecnología, framework, herramienta o plataforma. |
| **Normativa externa**      | Fuente regulatoria que imponga o condicione una nomenclatura.                                        |
| **Bibliografía**           | Libro, publicación académica o material técnico reconocido utilizado como fundamento.                |
| **Referencia técnica**     | Documento técnico relevante que no pertenezca a las categorías anteriores.                           |
| **Convención comunitaria** | Práctica ampliamente adoptada cuando no exista una fuente oficial suficiente.                        |
| **Decisión del proyecto**  | Convención establecida internamente cuando no derive directamente de una fuente externa.             |

La clasificación podrá ampliarse cuando aparezcan nuevos tipos de fuente.

### 8.3. Prioridad de fuentes

Cuando varias fuentes proporcionen recomendaciones diferentes, se considerarán:

* autoridad de la fuente sobre el elemento;
* carácter obligatorio o recomendado de la regla;
* versión aplicable;
* ámbito para el que fue definida;
* compatibilidad con otras tecnologías;
* y necesidades específicas del proyecto.

Como criterio general se dará preferencia a:

1. obligaciones externas aplicables;
2. estándares o especificaciones oficiales;
3. documentación oficial;
4. convenciones publicadas por los responsables de la tecnología;
5. bibliografía técnica reconocida;
6. prácticas comunitarias suficientemente consolidadas;
7. decisiones propias del proyecto.

Esta prioridad no deberá utilizarse mecánicamente.

La norma especializada deberá adoptar la solución que resulte adecuada para el proyecto y justificar las desviaciones relevantes.

### 8.4. Registro de referencias

Cuando una norma de nomenclatura se apoye en una fuente externa relevante, deberá mantenerse información suficiente para identificarla y permitir su consulta posterior.

La referencia deberá permitir reconocer, cuando resulte aplicable:

* autor, organismo o entidad responsable;
* título;
* versión, edición o fecha;
* tipo de fuente;
* localización o URL;
* fecha de consulta cuando resulte pertinente;
* y relación de la fuente con la convención adoptada.

`NOM-000` establece la necesidad de mantener esta trazabilidad, pero no define un formato bibliográfico único.

La forma concreta de representar referencias, enlaces, notas, tablas de fuentes u otros mecanismos dentro de la documentación deberá ajustarse a las convenciones documentales establecidas en `NOM-001` y, cuando corresponda, a las necesidades del documento que las utilice.

No será necesario repetir una referencia completa en todos los apartados donde resulte aplicable si existe un mecanismo suficientemente claro para localizar la fuente principal.

La documentación de una referencia deberá distinguir entre:

* lo que la fuente establece expresamente;
* la interpretación realizada por el proyecto;
* y la convención finalmente adoptada.

Esta distinción deberá mantenerse especialmente cuando la convención del proyecto se inspire en una fuente externa sin reproducir exactamente su recomendación.

### 8.5. Fuentes web y fecha de consulta

Las fuentes disponibles mediante web deberán identificar, siempre que resulte posible:

* organización o autor responsable;
* título de la página o documento;
* versión, cuando exista;
* dirección de acceso;
* y fecha de consulta.

La fecha de consulta será especialmente importante para documentación que pueda modificarse sin conservar necesariamente una versión histórica accesible.

Cuando exista una página general y una página específica que sustente directamente la convención, deberá preferirse la referencia más precisa.

Se dará prioridad a los sitios oficiales frente a copias, resúmenes, blogs o publicaciones de terceros cuando la fuente original se encuentre disponible.

### 8.6. Bibliografía y estándares

Las referencias bibliográficas deberán identificar, cuando corresponda:

* autor o autores;
* título;
* edición;
* editorial;
* año;
* ISBN cuando resulte útil;
* capítulo;
* y páginas relevantes.

Las referencias a estándares o especificaciones deberán identificar, cuando esté disponible:

* organismo responsable;
* denominación;
* identificador oficial;
* versión;
* fecha;
* y apartado utilizado.

Cuando una nueva versión de un estándar modifique las recomendaciones utilizadas por el proyecto, deberá evaluarse su impacto antes de actualizar la convención adoptada.

### 8.7. Convenciones propias del proyecto

Cuando una convención sea una decisión propia del proyecto deberá indicarse expresamente cuando su origen pueda resultar relevante.

Una decisión propia podrá fundamentarse en:

* coherencia interna;
* compatibilidad entre tecnologías;
* reducción de ambigüedad;
* experiencia previa;
* necesidades de automatización;
* limitaciones conocidas;
* mantenibilidad;
* o cualquier otro criterio suficientemente justificado.

No será obligatorio crear un ADR para cada convención propia.

Cuando varias fuentes aplicables propongan convenciones incompatibles, deberá analizarse su autoridad, aplicabilidad, contexto tecnológico, impacto y compatibilidad con las decisiones ya adoptadas por el proyecto.

La existencia de recomendaciones externas diferentes no constituye por sí misma una contradicción interna del proyecto.

Cuando resulte necesario adoptar una solución concreta, la decisión deberá resolverse conforme a los principios de esta norma y quedar reflejada en la norma especializada responsable.

Si el conflicto afecta a una decisión arquitectónica relevante, presenta alternativas significativas o requiere conservar un razonamiento que exceda el ámbito de la propia norma de nomenclatura, deberá valorarse su documentación mediante un `ADR`.

### 8.8. Desviaciones justificadas respecto de una fuente

Cuando el proyecto adopte una convención diferente de la establecida o recomendada por una fuente relevante, deberá evaluarse si la diferencia necesita quedar documentada.

La documentación será especialmente conveniente cuando:

* la fuente sea un estándar ampliamente utilizado;
* la diferencia pueda sorprender a otros desarrolladores;
* afecte a numerosos elementos;
* tenga consecuencias sobre interoperabilidad;
* responda a una limitación técnica;
* o pueda ser cuestionada posteriormente.

La desviación deberá permitir conocer:

* qué recomienda la fuente;
* qué adopta el proyecto;
* por qué se adopta una solución diferente;
* y qué consecuencias conocidas produce.

Cuando la decisión tenga suficiente relevancia podrá documentarse adicionalmente mediante un ADR.

### 8.9. Ubicación de las referencias

Las referencias utilizadas por una norma deberán mantenerse suficientemente próximas o vinculadas al documento que depende de ellas para permitir comprender su procedencia y finalidad.

No se establece desde `NOM-000` una carpeta física única ni obligatoria para todas las referencias del proyecto.

Según su naturaleza, una referencia podrá mantenerse mediante:

* una sección del propio documento;
* una tabla de fuentes;
* una nota documental;
* un enlace hacia otra fuente interna;
* una referencia hacia documentación normativa o técnica;
* un recurso conservado dentro del repositorio;
* o cualquier otro mecanismo documental establecido por las normas aplicables.

La ubicación física de un recurso deberá responder a la estructura documental vigente y no deberá utilizarse por sí sola para determinar:

* su autoridad;
* su naturaleza;
* su ámbito;
* ni la familia documental de los documentos que lo utilizan.

Cuando una misma fuente sea utilizada por varios documentos deberá evitarse mantener copias independientes innecesarias que puedan evolucionar de forma divergente.

La documentación deberá permitir localizar la fuente vigente sin depender exclusivamente de conocer previamente su ruta física.

### 8.10. Referencias normativas externas

Las normas legales, reglamentarias, administrativas, federativas, técnicas o sectoriales que afecten al proyecto deberán mantenerse diferenciadas de las convenciones internas de nomenclatura.

Una fuente normativa externa podrá:

* imponer una denominación oficial;
* definir códigos;
* establecer identificadores;
* exigir formatos;
* introducir terminología obligatoria;
* o condicionar determinadas representaciones del sistema.

Cuando una obligación externa afecte a una convención de nomenclatura, la norma especializada correspondiente deberá reflejar sus consecuencias sin convertir por ello la fuente externa en una norma interna del proyecto.

La trazabilidad deberá permitir distinguir entre:

* fuente normativa externa;
* obligación o restricción derivada;
* decisión interna adoptada para satisfacerla;
* y elementos del proyecto afectados.

La existencia de normativa aplicable no implica por sí misma:

* la creación de una familia documental específica;
* la creación de una carpeta determinada;
* ni la creación automática de una clase concreta de documento.

Su documentación deberá integrarse en la estructura vigente según la naturaleza de la información y las responsabilidades documentales definidas por `ARQ-000` y `NOM-001`.

Cuando una regla de negocio derive de una fuente normativa externa, la fuente interna principal de la regla continuará siendo el documento responsable de las reglas de negocio, manteniendo la trazabilidad hacia la fuente externa correspondiente.

Del mismo modo, una norma de nomenclatura podrá documentar la consecuencia nominal de una obligación externa sin asumir la responsabilidad de documentar íntegramente dicha obligación.

---

## 9. Tratamiento de excepciones

Las normas de nomenclatura deberán aplicarse de forma coherente, pero no deberán impedir resolver correctamente situaciones que requieran una excepción justificada.

Una excepción no deberá considerarse automáticamente un error.

Podrá existir cuando una regla general no resulte adecuada debido a:

* requisitos externos;
* compatibilidad;
* restricciones técnicas;
* limitaciones de una herramienta;
* elementos heredados;
* contratos ya publicados;
* necesidades regulatorias;
* imposibilidad de realizar una migración inmediata;
* o cualquier otra causa suficientemente justificada.

Las excepciones deberán mantenerse tan limitadas como resulte posible y no deberán utilizarse para evitar aplicar una convención por mera preferencia individual.

### 9.1. Excepciones justificadas

Una excepción podrá considerarse justificada cuando aplicar la regla general produzca un resultado:

* incorrecto;
* incompatible;
* ambiguo;
* técnicamente inviable;
* contrario a una obligación externa;
* desproporcionadamente costoso de modificar;
* o perjudicial para la mantenibilidad o interoperabilidad del sistema.

Cuando la excepción sea local y evidente, podrá documentarse únicamente en el elemento afectado.

Cuando tenga un impacto significativo o pueda repetirse, deberá incorporarse a la norma especializada correspondiente.

Las excepciones recurrentes deberán analizarse para determinar si realmente representan una nueva regla que debe formalizarse.

### 9.2. Resolución de conflictos

Cuando se detecte un conflicto de nomenclatura deberá identificarse primero:

1. qué elementos están afectados;
2. qué ámbito es responsable de su nomenclatura;
3. qué normas internas resultan aplicables;
4. qué fuentes externas intervienen;
5. si existe alguna obligación contractual, normativa o técnica;
6. qué decisiones previas del proyecto resultan relevantes;
7. y cuál es el impacto de modificar la convención existente.

La resolución deberá buscar una solución que mantenga, por este orden conceptual:

* cumplimiento de obligaciones externas aplicables;
* coherencia con el dominio;
* coherencia con las normas internas vigentes;
* adecuación al contexto técnico;
* consistencia con los elementos existentes;
* interoperabilidad;
* mantenibilidad;
* y claridad.

Este orden no deberá interpretarse como un algoritmo rígido de precedencia. Los factores deberán valorarse conjuntamente según la naturaleza del conflicto.

Cuando el conflicto pertenezca al ámbito de una norma especializada, la solución definitiva deberá reflejarse en dicha norma.

`NOM-000` no deberá utilizarse como repositorio de excepciones pertenecientes exclusivamente a documentación, UML, base de datos o una tecnología concreta.

### 9.3. Compatibilidad y legado

Durante la evolución del proyecto podrán existir elementos creados con convenciones anteriores.

No será obligatorio renombrarlos inmediatamente cuando el cambio pueda producir:

* incompatibilidades;
* rotura de enlaces;
* pérdida de trazabilidad;
* problemas en migraciones;
* cambios en contratos externos;
* o un coste desproporcionado respecto al beneficio obtenido.

La decisión deberá valorar:

* importancia del elemento;
* visibilidad externa;
* frecuencia de utilización;
* riesgo de mantener la nomenclatura anterior;
* coste de migración;
* y posibilidad de introducir el cambio de forma controlada.

Los elementos nuevos deberán utilizar la convención vigente salvo que exista una razón expresa para mantener compatibilidad con el legado.

Una excepción deberá limitarse al ámbito estrictamente necesario y no modificará por sí misma la convención general.

La existencia de una excepción no deberá utilizarse como precedente automático para otros elementos aparentemente similares.

Cuando una misma excepción aparezca de forma recurrente deberá revisarse si realmente continúa siendo una excepción o si revela la necesidad de modificar o ampliar la norma correspondiente.

### 9.4. Documentación de excepciones relevantes

Una excepción relevante deberá permitir conocer, cuando corresponda:

* regla general aplicable;
* elemento afectado;
* motivo de la excepción;
* ámbito;
* duración prevista;
* consecuencias;
* y posible estrategia futura de normalización.

No será necesario crear un documento independiente para cada excepción.

Podrá documentarse mediante:

* una nota en la norma especializada;
* la documentación del elemento;
* una tabla de excepciones;
* una decisión;
* o el mecanismo que resulte más adecuado.

Cuando la excepción tenga impacto arquitectónico o histórico suficiente podrá documentarse mediante un ADR.

No será obligatorio crear un `ADR` para cada excepción de nomenclatura.

La excepción podrá documentarse en la propia norma especializada, en el elemento afectado o mediante el mecanismo de trazabilidad que resulte suficiente.

Deberá valorarse un `ADR` cuando la excepción:

* tenga impacto arquitectónico;
* afecte a varias áreas o tecnologías;
* implique alternativas significativas;
* introduzca una desviación duradera respecto de las convenciones generales;
* tenga un coste relevante de reversión;
* o requiera conservar un razonamiento que no resulte adecuado mantener dentro de una norma de nomenclatura.

### 9.5. Excepciones temporales

Una excepción temporal deberá quedar identificada como tal y, cuando resulte necesario, deberá indicar la condición que permitirá resolverla.

Un nombre provisional no deberá consolidarse como convención únicamente por haber permanecido durante un periodo prolongado en modelos, documentos o implementaciones.

Antes de cerrar una fase de diseño deberá revisarse si las excepciones temporales que afecten a dicha fase continúan justificadas.

---

## 10. Evolución de las convenciones

Las convenciones de nomenclatura podrán evolucionar durante la vida del proyecto.

La evolución deberá buscar mejorar:

* claridad;
* coherencia;
* compatibilidad;
* mantenibilidad;
* adecuación a nuevas tecnologías;
* y capacidad de crecimiento.

El cambio de una convención no deberá considerarse negativo cuando exista una razón suficiente para realizarlo.

No obstante, cuanto más consolidada y extendida se encuentre una convención, mayor deberá ser el análisis de impacto antes de modificarla.

### 10.1. Nomenclatura durante el desarrollo

Mientras una convención se encuentre en elaboración podrá modificarse libremente para mejorar su adecuación al proyecto.

Durante esta fase podrán revisarse:

* nombres;
* formatos;
* identificadores;
* reglas;
* ejemplos;
* excepciones;
* fuentes;
* y estructura de las propias normas.

No será necesario conservar documentalmente cada alternativa descartada durante el proceso de elaboración.

El objetivo será que la versión vigente del documento represente de forma coherente la convención actualmente adoptada.

### 10.2. Cambios en convenciones consolidadas

Cuando una convención consolidada necesite modificarse deberán analizarse, entre otros aspectos:

* elementos afectados;
* compatibilidad;
* documentación relacionada;
* código existente;
* base de datos;
* APIs;
* archivos;
* automatizaciones;
* pruebas;
* integraciones;
* y posibles elementos asociados externos.

La modificación deberá distinguir entre:

* aplicación de la nueva regla a elementos futuros;
* adaptación progresiva de elementos existentes;
* migración completa;
* o mantenimiento de excepciones heredadas.

La estrategia deberá elegirse según el impacto real del cambio.

### 10.3. Impacto sobre elementos existentes

Un cambio de convención no implicará automáticamente el renombrado inmediato de todos los elementos existentes.

La adaptación deberá valorar:

* riesgo;
* coste;
* compatibilidad;
* trazabilidad;
* beneficio obtenido;
* y etapa del proyecto.

Durante las primeras fases de desarrollo podrá resultar conveniente corregir de forma amplia una convención antes de que existan elementos asociados externos.

En fases posteriores podrá ser necesario mantener compatibilidad o realizar migraciones controladas.

### 10.4. Compatibilidad con versiones anteriores

Cuando un cambio de nomenclatura afecte a elementos utilizados externamente deberá prestarse especial atención a la compatibilidad.

Esto podrá afectar, entre otros elementos, a:

* APIs;
* formatos de intercambio;
* nombres de archivos públicos;
* identificadores publicados;
* documentación enlazada externamente;
* estructuras de datos;
* y contratos con organismos o sistemas externos.

Cuando no resulte posible mantener compatibilidad directa podrán utilizarse, según el contexto:

* alias;
* adaptadores;
* transformaciones;
* periodos de transición;
* versiones de contrato;
* migraciones;
* o documentación específica.

La compatibilidad no deberá impedir indefinidamente corregir una convención inadecuada, pero el cambio deberá realizarse de forma controlada.

---

## 11. Incorporación de nuevas normas de nomenclatura

La familia `NOM-*` deberá poder ampliarse conforme se incorporen nuevas tecnologías, áreas o necesidades suficientemente relevantes.

No deberán crearse normas especializadas únicamente para reservar espacio documental.

Cada nueva norma deberá responder a una necesidad real de formalizar y mantener un conjunto coherente de convenciones.

### 11.1. Criterios para crear una nueva norma

Podrá crearse una nueva norma `NOM-*` cuando exista alguno de los siguientes motivos:

* aparición de una nueva tecnología con convenciones propias;
* existencia de numerosas reglas específicas;
* necesidad de disponer de una fuente única de referencia;
* aparición de conflictos entre diferentes convenciones;
* necesidad de fundamentar reglas mediante fuentes especializadas;
* participación de nuevos desarrolladores que requieran criterios compartidos;
* o crecimiento suficiente del ámbito para justificar su separación.

Cuando unas pocas reglas puedan mantenerse adecuadamente dentro de una norma existente, no será necesario crear un documento independiente.

### 11.2. Asignación de identificador

Las nuevas normas utilizarán la familia `NOM`.

Su identificador, numeración y nombre físico deberán ajustarse a las reglas establecidas en `NOM-001`.

Los identificadores se asignarán cuando exista una necesidad real de crear el documento.

No se reservarán identificadores para normas cuya creación todavía no haya sido decidida.

La numeración se asignará cuando se cree efectivamente la norma.

### 11.3. Relación con NOM-000

Toda nueva norma de nomenclatura deberá mantener coherencia con los principios establecidos en `NOM-000`.

La norma especializada deberá:

* delimitar su ámbito;
* identificar los elementos afectados;
* establecer sus reglas concretas;
* identificar las fuentes utilizadas;
* indicar excepciones relevantes;
* y relacionarse con otras normas cuando sea necesario.

No deberá reproducir innecesariamente el contenido general de `NOM-000`.

### 11.4. Actualización del catálogo

Cuando se cree una nueva norma deberá actualizarse el catálogo de normas especializadas incluido en este documento.

El catálogo permitirá conocer:

* qué normas existen;
* y qué ámbito gobierna cada una.

Los mecanismos de navegación o índices documentales existentes deberán actualizarse igualmente cuando resulte necesario para mantener una navegación correcta.

La creación de una nueva norma no implicará por sí misma la necesidad de crear un nuevo archivo `README.md`. Los archivos `README.md` se utilizarán únicamente cuando aporten orientación, navegación o contexto adicional suficiente para justificar su existencia.

---

## 12. Normas especializadas

Las normas especializadas desarrollan las convenciones correspondientes a ámbitos concretos del proyecto.

Actualmente existen las siguientes normas especializadas:

| Identificador | Norma                         | Ámbito                                                 |
|---------------|-------------------------------|--------------------------------------------------------|
| `NOM-001`     | Nomenclatura documental       | Documentación, identificadores, archivos y referencias |
| `NOM-002`     | Nomenclatura de diseño y UML  | Diseño y modelado UML                                  |
| `NOM-003`     | Nomenclatura de base de datos | Persistencia y modelo relacional                       |

La existencia de estas normas no impide incorporar otras en el futuro cuando aparezca una necesidad real suficientemente diferenciada.

Entre otras posibilidades futuras podrán existir normas específicas para:

* APIs e interoperabilidad técnica;
* PHP y Laravel;
* Java;
* Kotlin y Android;
* pruebas;
* recursos;
* despliegue;
* u otras tecnologías.

Estas posibles normas no dispondrán de identificador hasta que se decida su creación efectiva.

### 12.1. [NOM-001 — Nomenclatura documental](NOM-001-Nomenclatura-Documental.md)

`NOM-001` establece las convenciones aplicables a la documentación creada y mantenida por el proyecto.

Entre otros aspectos, regula:

* familias documentales;
* identificadores;
* sistema de numeración;
* utilización del identificador `000`;
* longitud o número de posiciones de los identificadores;
* títulos;
* nombres físicos de archivos;
* nombres de directorios;
* tratamiento de caracteres;
* archivos `README.md`;
* cabecera documental;
* estados;
* versionado;
* referencias entre documentos;
* enlaces;
* referencias externas y bibliográficas;
* documentos relacionados y dependencias;
* documentos sustituidos y obsoletos;
* y excepciones documentales.

`NOM-001` constituye la fuente normativa interna para la identificación, representación y organización de los documentos del proyecto.

### 12.2. [NOM-002 — Nomenclatura de diseño y UML](NOM-002-Nomenclatura-de-Diseno-y-UML.md)

`NOM-002` establece las convenciones aplicables a los elementos de diseño y modelado UML controlados por el proyecto.

Entre otros aspectos, regula:

* paquetes;
* clases;
* atributos;
* operaciones;
* parámetros;
* asociaciones;
* roles;
* interfaces;
* enumeraciones cuando correspondan;
* estereotipos;
* valores etiquetados;
* multiplicidades;
* restricciones;
* nombres de diagramas;
* organización y representación de los elementos del modelo;
* y convenciones aplicables al uso de Visual Paradigm dentro de su ámbito.

`NOM-002` constituye la fuente normativa interna para la nomenclatura de los elementos de diseño y UML.

La norma determina cómo deben nombrarse y representarse nominalmente los elementos cuando existan, pero no determina por sí misma qué conceptos, clases, relaciones o diagramas deben formar parte del sistema.

Las decisiones sobre la existencia, significado y responsabilidad de dichos elementos deberán proceder de las fuentes funcionales, de dominio, arquitectónicas o de diseño correspondientes.

### 12.3. [NOM-003 — Nomenclatura de base de datos](NOM-003-Nomenclatura-de-Base-de-Datos.md)

`NOM-003` establece las convenciones aplicables al modelo relacional y a los elementos físicos de base de datos controlados por el proyecto.

Entre otros aspectos, regula:

* bases de datos y esquemas;
* tablas;
* columnas;
* claves primarias;
* claves foráneas;
* relaciones;
* tablas asociativas;
* índices;
* relaciones e índices polimórficos;
* restricciones únicas;
* restricciones de comprobación;
* nombres de constraints;
* vistas;
* procedimientos;
* funciones;
* triggers;
* secuencias;
* estructuras temporales o de staging cuando correspondan;
* y otros elementos de persistencia incluidos en su ámbito.

`NOM-003` constituye la fuente normativa interna para la nomenclatura de los elementos del modelo relacional y físico de base de datos.

La norma determina cómo deben nombrarse y representarse los elementos de persistencia cuando existan, pero no determina por sí misma qué conceptos del dominio deben persistirse ni qué estructuras concretas debe contener la base de datos.

Las decisiones sobre persistencia, relaciones, integridad y estructura deberán proceder del diseño de datos correspondiente, aplicando posteriormente las convenciones establecidas por `NOM-003`.

---

## 13. Referencias relacionadas

### 13.1. Documentación del proyecto

* [ARQ-000 — Marco de documentación y gobierno de la arquitectura](../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md)
* [README — Gobierno documental](../00-gobierno/README.md)
* [README — Documentación](../README.md)

### 13.2. Normas de nomenclatura

* [NOM-001 — Nomenclatura documental](NOM-001-Nomenclatura-Documental.md)
* [NOM-002 — Nomenclatura de diseño y UML](NOM-002-Nomenclatura-de-Diseno-y-UML.md)
* [NOM-003 — Nomenclatura de base de datos](NOM-003-Nomenclatura-de-Base-de-Datos.md)

### 13.3. Referencias normativas y bibliográficas

Las fuentes externas utilizadas para fundamentar las convenciones de `NOM-000` deberán incorporarse a este apartado cuando sean necesarias.

Actualmente, los principios contenidos en `NOM-000` corresponden principalmente al marco interno de gobierno de nomenclatura del proyecto.

Las referencias concretas a estándares, especificaciones, documentación oficial o bibliografía se incorporarán principalmente en las normas especializadas cuando sus reglas se fundamenten en dichas fuentes.

### 13.4. Decisiones relacionadas

Las decisiones arquitectónicas o de gobierno relacionadas con nomenclatura deberán incorporarse a este apartado cuando exista necesidad de conservar su razonamiento histórico.

---
