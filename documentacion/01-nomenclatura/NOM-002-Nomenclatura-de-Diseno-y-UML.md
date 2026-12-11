# NOM-002 — Nomenclatura de diseño y UML

| Campo                       | Valor                                                                                                                                                                                                                                                                                                 |
|-----------------------------|-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| **Documento**               | Nomenclatura de diseño y UML                                                                                                                                                                                                                                                                          |
| **Identificador**           | `NOM-002`                                                                                                                                                                                                                                                                                             |
| **Versión**                 | 1.0                                                                                                                                                                                                                                                                                                   |
| **Estado**                  | Consolidado                                                                                                                                                                                                                                                                                           |
| **Autor**                   | Miguel Angel Pastora Pereila                                                                                                                                                                                                                                                                          |
| **Fecha de creación**       | 2026-08-08                                                                                                                                                                                                                                                                                            |
| **Última revisión**         | 2026-09-10                                                                                                                                                                                                                                                                                            |
| **Descripción**             | Establece las convenciones utilizadas para identificar y nombrar los elementos de diseño y modelado UML del proyecto, así como los criterios específicos aplicables a su representación mediante Visual Paradigm.                                                                                     |
| **Documentos relacionados** | [ARQ-000 — Marco de documentación y gobierno de la arquitectura](../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md) · [NOM-001 — Nomenclatura documental](NOM-001-Nomenclatura-Documental.md) · [NOM-003 — Nomenclatura de base de datos](NOM-003-Nomenclatura-de-Base-de-Datos.md) |
| **Dependencias**            | [NOM-000 — Nomenclatura General](NOM-000-Nomenclatura-General.md) · [NOM-001 — Nomenclatura documental](NOM-001-Nomenclatura-Documental.md)                                                                                                                                                           |
| **Palabras clave**          | nomenclatura, diseño, UML, Visual Paradigm, clases, atributos, operaciones, asociaciones, diagramas, modelado                                                                                                                                                                                         |

---

## Índice

1. [Propósito del documento](#1-propósito-del-documento)
2. [Principios de nomenclatura en diseño y UML](#2-principios-de-nomenclatura-en-diseño-y-uml)
3. [Ámbito de aplicación](#3-ámbito-de-aplicación)
4. [Relación entre dominio, UML e implementación](#4-relación-entre-dominio-uml-e-implementación)
5. [Paquetes y organización del modelo](#5-paquetes-y-organización-del-modelo)
6. [Clases](#6-clases)
7. [Clases abstractas](#7-clases-abstractas)
8. [Interfaces](#8-interfaces)
9. [Enumeraciones](#9-enumeraciones)
10. [Tipos de datos](#10-tipos-de-datos)
11. [Atributos](#11-atributos)
12. [Operaciones](#12-operaciones)
13. [Parámetros](#13-parámetros)
14. [Propiedades booleanas](#14-propiedades-booleanas)
15. [Asociaciones](#15-asociaciones)
16. [Extremos y roles de asociación](#16-extremos-y-roles-de-asociación)
17. [Multiplicidades](#17-multiplicidades)
18. [Generalización y especialización](#18-generalización-y-especialización)
19. [Agregación y composición](#19-agregación-y-composición)
20. [Clases de asociación](#20-clases-de-asociación)
21. [Dependencias y realizaciones](#21-prioridad-semántica)
22. [Estereotipos](#22-estereotipos)
23. [Valores etiquetados y metadatos](#23-valores-etiquetados-y-metadatos)
24. [Diagramas UML](#24-diagramas-uml)
25. [Nombres de diagramas](#25-nombres-de-diagramas)
26. [Elementos visuales y presentación](#26-elementos-visuales-y-presentación)
27. [Correspondencia con base de datos](#27-correspondencia-con-base-de-datos)
28. [Correspondencia con lenguajes de programación](#28-correspondencia-con-lenguajes-de-programación)
29. [Elementos externos y nomenclatura impuesta](#29-elementos-externos-y-nomenclatura-impuesta)
30. [Tratamiento de excepciones](#30-tratamiento-de-excepciones)
31. [Aplicación en Visual Paradigm](#31-aplicación-en-visual-paradigm)
32. [Ejemplos de aplicación](#32-ejemplos-de-aplicación)
33. [Referencias relacionadas](#33-referencias-relacionadas)

---

## 1. Propósito del documento

`NOM-002` establece las convenciones utilizadas para identificar y nombrar los elementos de diseño y modelado UML creados y controlados por el proyecto.

Su finalidad es disponer de un modelo comprensible, coherente y suficientemente independiente de las tecnologías de implementación para que pueda utilizarse como referencia durante toda la evolución del sistema.

Esta norma desarrolla para el ámbito de diseño y UML los principios generales establecidos en `NOM-000`.

También establece los criterios necesarios para representar dichas convenciones mediante Visual Paradigm, diferenciando las reglas conceptuales del proyecto de las posibilidades o restricciones propias de la herramienta.

### 1.1. Objetivo

Los objetivos principales de `NOM-002` son:

* establecer convenciones homogéneas para los elementos del modelo;
* evitar que la representación UML introduzca o perpetúe ambigüedades respecto de los conceptos definidos por el dominio;
* mantener correspondencia reconocible entre dominio, diseño e implementación;
* evitar que las convenciones de una tecnología concreta condicionen indebidamente el modelo conceptual;
* establecer reglas para clases, atributos, operaciones, asociaciones y demás elementos UML;
* definir cómo deben nombrarse y organizarse los diagramas;
* diferenciar nomenclatura UML de nomenclatura de base de datos;
* diferenciar nomenclatura UML de nomenclatura propia de lenguajes de programación;
* establecer el tratamiento de elementos externos;
* documentar las excepciones justificadas;
* y proporcionar criterios reproducibles para trabajar con Visual Paradigm.

### 1.2. Relación con NOM-000

`NOM-002` especializa los principios generales definidos en `NOM-000`.

Por tanto, las convenciones adoptadas deberán respetar especialmente:

* claridad;
* coherencia;
* previsibilidad;
* estabilidad;
* ausencia de ambigüedad;
* adecuación al contexto;
* mantenibilidad;
* fundamentación;
* trazabilidad;
* y coherencia semántica entre representaciones.

Cuando exista una regla específica en `NOM-002`, esta constituirá la referencia principal para la nomenclatura del elemento UML correspondiente.

### 1.3. Relación con NOM-001

`NOM-001` gobierna la identificación y representación de los documentos que contienen o describen los modelos UML.

`NOM-002` gobierna los nombres de los elementos que forman parte de dichos modelos.

Por tanto:

* el nombre físico de un documento que describa un modelo se ajustará a `NOM-001`;
* el nombre de una clase contenida en dicho modelo se ajustará a `NOM-002`;
* y ambos mecanismos deberán mantenerse diferenciados.

`NOM-002` deberá utilizar igualmente las reglas documentales de `NOM-001` para su propia cabecera, referencias, enlaces, versionado y estado.

### 1.4. Relación con NOM-003

`NOM-002` define las convenciones de los elementos del modelo de diseño.

`NOM-003` define las convenciones correspondientes al modelo relacional y a los elementos físicos de base de datos.

No deberá asumirse que:

* una clase corresponde necesariamente a una tabla;
* un atributo corresponde necesariamente a una columna;
* una asociación corresponde necesariamente a una clave foránea;
* o un nombre UML deba reproducirse literalmente en el modelo físico.

Cuando exista correspondencia, esta deberá mantenerse de forma trazable y suficientemente previsible.

Cada norma deberá mantener la responsabilidad sobre su propia representación.

Cuando sea necesario documentar una correspondencia o transformación entre elementos UML y elementos de persistencia, `NOM-002` establecerá las reglas que correspondan al lado UML y `NOM-003` las que correspondan al modelo relacional y físico, manteniendo una trazabilidad coherente entre ambos ámbitos.

### 1.4.1. Relación con NOM-004

`NOM-002` conserva la autoridad sobre nomenclatura, semántica y representación UML general.

`NOM-004 — Implementación del modelo UML en Visual Paradigm` gobierna las convenciones operativas transversales necesarias para materializar ese modelo mediante Visual Paradigm 17.

Por tanto:

* una regla que deba seguir siendo válida al sustituir la herramienta pertenece a `NOM-002` o a la fuente canónica especializada correspondiente;
* un procedimiento, propiedad, organización técnica, comprobación o particularidad que solo tenga sentido en Visual Paradigm pertenece a `NOM-004`;
* los documentos canónicos `CU-*`, `DA-*`, `DS-*` y `DC-*` conservarán la información funcional, conceptual y UML independiente de herramienta, mientras las instrucciones operativas específicas de Visual Paradigm se mantendrán físicamente en sus guías de implementación correspondientes;
* y una limitación de Visual Paradigm no modificará por sí misma la semántica UML definida por `NOM-002`.

Esta separación permite que el modelo canónico sobreviva a un eventual cambio de herramienta sin perder la reproducibilidad de la implementación actual.

La guía de implementación podrá repetir de forma controlada nombres, relaciones, guardas, multiplicidades y `Documentation` canónica junto al paso operativo que los materializa cuando ello reduzca búsquedas durante la construcción. Esa copia operativa no sustituye ni comparte la autoridad de la fuente canónica.

Durante una migración documental se aplicará el principio **separar, no borrar**: una instrucción específica de herramienta no se retirará del documento de origen hasta comprobar que ha quedado conservada en la guía de implementación responsable.

### 1.5. Contenido fuera del alcance

`NOM-002` no establecerá las convenciones específicas correspondientes a:

* tablas;
* columnas;
* claves;
* índices;
* restricciones;
* nombres propios de Laravel;
* nombres propios de Java;
* nombres propios de Kotlin;
* componentes Android;
* componentes Swing;
* APIs;
* rutas;
* variables de implementación;
* ni otros elementos cuya nomenclatura corresponda a otro ámbito técnico o a una norma especializada diferente, cuando esta exista.

La ausencia de una norma especializada para una tecnología concreta no trasladará automáticamente sus convenciones a `NOM-002`.

Mientras no exista dicha norma, deberán aplicarse los principios generales establecidos en `NOM-000`, la documentación oficial aplicable y las decisiones específicas que adopte el proyecto.

Podrán incluirse ejemplos de correspondencia cuando resulten útiles, pero dichos ejemplos no deberán convertirse automáticamente en reglas de implementación.

---

## 2. Principios de nomenclatura en diseño y UML

La nomenclatura de diseño deberá representar correctamente el significado de los elementos modelados.

El modelo no deberá considerarse únicamente una representación intermedia destinada a generar código.

Deberá poder ser utilizado para:

* analizar el dominio;
* comunicar el diseño;
* comprobar responsabilidades;
* identificar relaciones;
* detectar inconsistencias;
* documentar decisiones;
* y servir de referencia para diferentes implementaciones futuras.

### 2.1. Prioridad semántica

El significado del elemento tendrá prioridad sobre la semejanza textual con una implementación concreta.

Un nombre deberá expresar correctamente:

* qué representa el elemento;
* cuál es su responsabilidad;
* y qué relación mantiene con el dominio.

No deberá elegirse un nombre únicamente porque facilite una transformación automática hacia:

* una tabla;
* una clase de Laravel;
* una clase Java;
* un modelo Android;
* o cualquier otro artefacto técnico.

### 2.2. Independencia tecnológica

Las convenciones UML deberán mantenerse suficientemente independientes del lenguaje de programación que posteriormente implemente el modelo.

Cuando una regla UML coincida con una convención habitual de programación podrá adoptarse si mejora la coherencia y no introduce dependencia innecesaria.

La coincidencia no deberá interpretarse como obligación de utilizar el mismo nombre físico en todas las capas.

### 2.3. Correspondencia conceptual

Cuando un concepto del dominio tenga una representación directa mediante un elemento UML, su nombre deberá conservar una relación reconocible con el término canónico establecido en `DOM-001`.

Por ejemplo:

Concepto del dominio:

`Persona de contacto`

Clase:

`PersonaContacto`

La transformación puede modificar la representación textual conforme a las convenciones técnicas del elemento UML, pero no deberá alterar arbitrariamente el significado del concepto.

Cuando no exista todavía un término canónico suficientemente determinado, la cuestión deberá resolverse primero en las fuentes de dominio correspondientes.

### 2.4. Singularidad conceptual

Las clases que representen entidades, conceptos u objetos individuales utilizarán, con carácter general, nombres en singular.

Por ejemplo:

* `Persona`
* `Alumno`
* `Instructor`
* `Empresa`
* `Acta`
* `Buque`

La utilización de singular facilita interpretar que una clase describe las características y comportamiento de una instancia del concepto.

Visual Paradigm también recomienda que los nombres de clase sean sustantivos singulares y comiencen con mayúscula.

### 2.5. Nombres significativos

Los elementos UML deberán utilizar nombres que expresen su responsabilidad sin depender excesivamente del contexto visual del diagrama.

Se evitarán, salvo que estén justificados:

* `Datos`
* `Elemento`
* `Objeto`
* `Gestor`
* `Manager`
* `General`
* `Varios`
* `Auxiliar`
* y otros nombres cuya responsabilidad no pueda determinarse razonablemente.

Los términos genéricos podrán utilizarse cuando tengan un significado preciso dentro del dominio.

### 2.6. Lenguaje del dominio

Cuando un elemento UML represente un concepto del dominio, su denominación deberá derivarse preferentemente del **término canónico** establecido en `[DOM-001 — Glosario del dominio](../02-dominio/DOM-001-Glosario-Dominio.md)`.

`DOM-001` constituye la referencia principal para:

* el significado funcional del concepto;
* su término canónico;
* sus sinónimos;
* sus denominaciones alternativas;
* y los términos que deban considerarse desaconsejados cuando corresponda.

`NOM-002` no deberá decidir por sí misma cuál es el término funcional correcto cuando exista una cuestión terminológica pendiente en el dominio.

Una vez determinado el término canónico, `NOM-002` establecerá cómo debe transformarse para obtener la representación técnica correspondiente al elemento UML.

Por tanto:

**término canónico del dominio → representación UML**

no implica necesariamente identidad textual, pero sí deberá conservar una correspondencia semántica reconocible.

Cuando existan dudas sobre si dos denominaciones representan el mismo concepto o conceptos diferentes, deberá resolverse primero la cuestión en las fuentes de dominio correspondientes antes de utilizar la nomenclatura UML para diferenciarlos artificialmente.

### 2.7. Corrección lingüística y representación técnica

El significado y la denominación natural de un concepto deberán conservar la ortografía correcta en la documentación y en las fuentes del dominio.

`NOM-000` establece el principio general de normalización de los nombres técnicos.

`NOM-002` concreta dicho principio para los elementos técnicos de diseño y UML incluidos en su ámbito.

Cuando un nombre técnico UML derive de una denominación que contenga caracteres como:

* vocales acentuadas;
* `ñ`;
* diéresis;
* espacios;
* u otros caracteres no utilizados por la convención técnica correspondiente;

deberá aplicarse la normalización establecida por esta norma para el tipo de elemento afectado.

Por ejemplo:

**Término natural**

`Año académico`

**Representación técnica de clase**

`AnioAcademico`

La normalización modifica únicamente la representación técnica.

No deberá modificar:

* el término canónico del dominio;
* su significado;
* la ortografía utilizada en la documentación;
* los textos destinados al usuario;
* ni los datos cuyo valor deba conservarse literalmente.

### 2.8. Coherencia entre elementos equivalentes

Los elementos del mismo tipo deberán utilizar la misma convención mientras pertenezcan al mismo contexto.

Por ejemplo, si las clases utilizan `PascalCase`, dicha regla deberá aplicarse a todas las clases controladas por el proyecto salvo excepción justificada.

No deberán coexistir arbitrariamente:

* `PersonaContacto`
* `personaContacto`
* `persona_contacto`
* `PERSONA_CONTACTO`

como nombres de clases equivalentes dentro del mismo modelo.

### 2.9. Convenciones de UML y convenciones del proyecto

UML determina la estructura y semántica de los elementos de modelado, pero no todas las decisiones estilísticas necesarias para nombrar los elementos de un proyecto.

La documentación de Visual Paradigm muestra, por ejemplo, la estructura habitual de una clase, con nombre, atributos y operaciones, así como el uso de símbolos UML para representar visibilidad.

Las reglas concretas como:

* utilización de `PascalCase`;
* utilización de `snake_case`;
* forma verbal de las operaciones;
* tratamiento de booleanos;
* o nombres de roles;

deberán quedar establecidas expresamente por el proyecto cuando UML no imponga una forma concreta.

### 2.10. Herramienta y modelo

Visual Paradigm es la herramienta adoptada por el proyecto para mantener el modelo UML mientras esta decisión permanezca vigente, pero sus opciones de presentación no deberán confundirse con reglas conceptuales.

Visual Paradigm permite, entre otras posibilidades:

* mostrar u ocultar atributos;
* mostrar u ocultar operaciones;
* mostrar tipos completos o únicamente sus nombres;
* representar visibilidad mediante símbolos UML;
* mostrar multiplicidades de atributos;
* mostrar firmas de operaciones;
* y configurar distintos aspectos de presentación de las clases.

Estas opciones podrán utilizarse para mejorar la legibilidad de cada diagrama sin modificar la identidad conceptual de los elementos representados.

---

## 3. Ámbito de aplicación

`NOM-002` se aplicará a los elementos de diseño creados y controlados por el proyecto cuando sean representados mediante UML o formen parte del modelo mantenido mediante Visual Paradigm.

Entre otros, comprenderá:

* paquetes;
* clases;
* clases abstractas;
* interfaces;
* enumeraciones;
* tipos de datos;
* atributos;
* operaciones;
* parámetros;
* asociaciones;
* roles;
* multiplicidades;
* generalizaciones;
* agregaciones;
* composiciones;
* clases de asociación;
* dependencias;
* realizaciones;
* estereotipos;
* valores etiquetados;
* modelos;
* diagramas;
* y otros elementos de diseño que requieran una convención estable.

### 3.1. Modelo conceptual

Las convenciones de `NOM-002` se aplicarán a los elementos UML utilizados para representar el modelo conceptual, independientemente de que dispongan posteriormente de una implementación directa.

La existencia, significado, relaciones, responsabilidades y cardinalidades conceptuales deberán proceder de las fuentes de dominio correspondientes, especialmente de `DOM-003`.

`NOM-002` determinará cómo deben nombrarse y representarse nominalmente dichos elementos dentro de UML, pero no decidirá por sí misma qué elementos deben formar parte del modelo conceptual.

### 3.2. Modelo de diseño

Cuando el modelo evolucione hacia elementos más próximos a la solución técnica podrán aparecer nuevas necesidades de nomenclatura.

Estas convenciones seguirán perteneciendo a `NOM-002` mientras correspondan a elementos de diseño UML.

Cuando la regla dependa específicamente de:

* lenguaje;
* framework;
* plataforma;
* persistencia;
* o protocolo;

deberá definirse en la norma especializada correspondiente.

### 3.3. Diagramas UML

La norma deberá aplicarse tanto a los elementos reutilizados entre diagramas como a los elementos cuyo nombre tenga sentido únicamente dentro de un tipo de diagrama concreto.

La existencia de un elemento en varios diagramas no deberá provocar la creación de copias conceptualmente distintas únicamente para adaptar su nombre a cada representación.

### 3.4. Elementos generados

Cuando Visual Paradigm genere automáticamente elementos o nombres a partir de otro modelo, deberá analizarse:

* si el elemento pertenece realmente al modelo conceptual;
* si su nombre cumple las reglas vigentes;
* si debe mantenerse como artefacto técnico;
* y si corresponde normalizarlo manualmente.

La automatización no deberá prevalecer sobre la corrección conceptual.

### 3.5. Elementos externos

Los elementos definidos por:

* estándares;
* organismos;
* protocolos;
* sistemas externos;
* bibliotecas;
* frameworks;
* o contratos;

podrán conservar nombres que no cumplan completamente las convenciones internas cuando sea necesario mantener compatibilidad o correspondencia.

La excepción deberá distinguirse de los elementos controlados por el proyecto.

---

## 4. Relación entre dominio, UML e implementación

El proyecto distinguirá entre:

**concepto de dominio → representación UML → representación de implementación**

Estas tres representaciones podrán compartir significado sin tener necesariamente la misma sintaxis.

### 4.1. Dominio como referencia semántica

Las fuentes de dominio establecen el significado funcional de los conceptos.

Cuando un concepto disponga de un término canónico establecido en `DOM-001`, la representación UML deberá derivarse de dicho término salvo que exista una razón suficientemente justificada para utilizar otra denominación técnica.

La nomenclatura UML no deberá utilizarse para redefinir:

* el significado del concepto;
* sus límites;
* sus relaciones conceptuales;
* ni su terminología funcional.

Cuando la representación UML necesite apartarse nominalmente del término canónico, deberá conservarse una correspondencia suficientemente clara y trazable.

### 4.2. UML como representación de diseño

UML deberá representar el concepto según las necesidades del modelo.

Una clase podrá:

* representar directamente una entidad del dominio;
* representar una abstracción;
* dividir un concepto en varias responsabilidades;
* agrupar varios conceptos;
* o existir únicamente como elemento de diseño.

Por tanto, no todos los términos del dominio deberán convertirse automáticamente en clases.

La decisión de representar un concepto mediante una clase, asociación, atributo, tipo, enumeración u otro elemento UML deberá responder al modelo conceptual y de diseño correspondiente, no a la existencia de una convención nominal disponible para dicho elemento.

### 4.3. Implementación como representación tecnológica

La implementación podrá transformar nuevamente los nombres conforme a las convenciones del lenguaje o framework utilizado.

Por ejemplo, un concepto podría disponer de:

| Contexto             | Representación                                            |
|----------------------|-----------------------------------------------------------|
| Dominio              | Persona de contacto                                       |
| Clase UML            | `PersonaContacto`                                         |
| Tabla                | Forma determinada por `NOM-003` y el diseño de datos      |
| Variable Java/Kotlin | Forma determinada por la convención tecnológica aplicable |
| Campo externo        | Forma exigida por el contrato correspondiente             |

Las representaciones distintas no constituyen una incoherencia cuando:

* representan el mismo concepto;
* siguen sus normas correspondientes;
* y puede establecerse trazabilidad entre ellas.

### 4.4. No equivalencia automática entre clase y tabla

Una clase UML no deberá considerarse automáticamente una tabla futura.

Del mismo modo:

* un atributo no implica automáticamente una columna;
* una asociación no implica automáticamente una clave foránea;
* una herencia no determina por sí sola una estrategia de persistencia;
* y una composición no determina automáticamente una restricción física de base de datos.

Estas decisiones corresponderán al diseño de persistencia y deberán documentarse en su contexto adecuado.

### 4.5. No equivalencia automática entre atributo y campo de interfaz

Los atributos del modelo tampoco deberán utilizarse directamente como:

* etiquetas;
* títulos;
* textos de formularios;
* campos mostrados al usuario;
* ni mensajes.

La interfaz deberá utilizar terminología comprensible para el usuario y mantener la correspondencia necesaria con el modelo.

### 4.6. Trazabilidad

Cuando una transformación entre dominio, UML e implementación no sea evidente, deberá mantenerse información suficiente para poder determinar la correspondencia.

La trazabilidad podrá realizarse mediante:

* documentación;
* referencias;
* modelos;
* nombres reconocibles;
* tablas de correspondencia;
* estereotipos;
* valores etiquetados;
* o mecanismos específicos definidos posteriormente.

---

## 5. Paquetes y organización del modelo

Los paquetes UML se utilizarán para organizar los elementos del modelo en agrupaciones conceptuales suficientemente coherentes.

Su función principal será facilitar:

* organización;
* navegación;
* separación de responsabilidades;
* comprensión del modelo;
* reutilización de elementos;
* y representación de dependencias entre grandes áreas.

Los paquetes UML no deberán confundirse automáticamente con:

* directorios físicos;
* paquetes Java;
* namespaces PHP;
* módulos de implementación;
* esquemas de base de datos;
* ni otras estructuras tecnológicas.

UML permite utilizar paquetes como mecanismo de agrupación de elementos del modelo, y Visual Paradigm proporciona diagramas de paquetes para representar su organización y las dependencias entre subsistemas o módulos.

### 5.1. Finalidad de los paquetes

Un paquete deberá agrupar elementos que mantengan una relación conceptual suficientemente clara.

Podrá representar, entre otros criterios:

* un área del dominio;
* una responsabilidad funcional;
* un subsistema conceptual;
* un conjunto de elementos estrechamente relacionados;
* o una agrupación necesaria para mantener el modelo manejable.

No deberán crearse paquetes únicamente para reducir visualmente el número de elementos de un diagrama.

La estructura de paquetes deberá aportar significado al modelo.

### 5.2. Nombre de paquetes

Los paquetes UML controlados por el proyecto utilizarán:

**`PascalCase`**

El nombre deberá estar formado preferentemente por:

* un sustantivo;
* o un grupo nominal breve;

que identifique claramente la responsabilidad del paquete.

Ejemplos de aplicación de la convención:

* `Personas`
* `Formacion`
* `Titulaciones`
* `GestionDocumental`
* `DatosMaestros`
* `OrganismosExternos`

Estos ejemplos ilustran únicamente la forma nominal de los paquetes y no determinan qué paquetes deberán existir finalmente en el modelo.

Cuando sean necesarias varias palabras:

* `GestionDocumental`
* `OrganismosExternos`
* `DatosMaestros`

No se utilizarán:

* espacios;
* guiones;
* guiones bajos;
* acentos;
* `ñ`;
* ni numeraciones destinadas únicamente a ordenar visualmente los paquetes.

Por ejemplo:

`GestionDocumental`

y no:

* `Gestión Documental`
* `gestion_documental`
* `01-Gestion-Documental`

Esta sintaxis constituye una **decisión propia del proyecto**. UML establece la semántica del paquete, pero no impone al proyecto una convención `PascalCase` para sus nombres.

### 5.3. Singular y plural

Los paquetes podrán utilizar singular o plural según el concepto que representen.

No se impondrá una regla mecánica de singular para los paquetes.

Se utilizará preferentemente:

* plural cuando el paquete represente un área formada por múltiples elementos de una misma naturaleza;
* singular cuando represente una capacidad, concepto transversal o responsabilidad abstracta.

Ejemplos sintácticamente válidos:

* `Personas`
* `Titulaciones`
* `Actas`
* `GestionDocumental`
* `DatosMaestros`

La validez sintáctica de un nombre no implica que el paquete correspondiente deba existir en el modelo.

La prioridad será que el nombre represente correctamente el ámbito agrupado.

### 5.4. Organización conceptual

Los paquetes principales deberán responder preferentemente a la organización conceptual del modelo y no a las tecnologías utilizadas para implementarlo.

La estructura de paquetes deberá derivarse de las responsabilidades y agrupaciones identificadas en las fuentes de dominio, arquitectura y diseño correspondientes.

Por ejemplo, podrían existir paquetes conceptuales con nombres como:

* `Personas`
* `Formacion`
* `Titulaciones`

cuando dichas agrupaciones estén realmente justificadas por el modelo.

Estos nombres tienen carácter ilustrativo y no constituyen una definición de la estructura definitiva de paquetes del proyecto.

No se utilizarán en el modelo conceptual paquetes como:

* `Laravel`
* `MySQL`
* `Android`
* `Controllers`
* `Repositories`

únicamente porque esas estructuras puedan existir posteriormente en la implementación.

Los paquetes tecnológicos podrán aparecer en modelos de diseño específicos cuando exista una necesidad real de representarlos.

`NOM-002` determina cómo deberán nombrarse los paquetes cuando existan, pero no establece por sí misma qué paquetes deben formar parte del modelo.

### 5.5. Profundidad de la jerarquía

La jerarquía de paquetes deberá mantenerse tan sencilla como resulte razonable.

No se crearán niveles intermedios que únicamente contengan un paquete hijo sin aportar información conceptual.

La creación de subpaquetes deberá justificarse por:

* volumen;
* responsabilidad diferenciada;
* necesidad de navegación;
* separación funcional;
* o reutilización.

Se evitarán jerarquías excesivamente profundas que obliguen a recorrer numerosos niveles para localizar un elemento.

### 5.6. Dependencias entre paquetes

Cuando un área del modelo dependa significativamente de otra podrá representarse mediante las relaciones UML correspondientes.

Las dependencias entre paquetes deberán representar una relación real entre los elementos contenidos y no utilizarse únicamente para indicar que dos paquetes están relacionados temáticamente.

Los diagramas de paquetes podrán mostrar tanto la organización de los elementos como dependencias entre paquetes o subsistemas.

La existencia de una dependencia entre dos paquetes no implica que todos los elementos del paquete origen dependan necesariamente de todos los elementos del paquete destino.

### 5.7. Nombre cualificado

Cuando sea necesario distinguir elementos con el mismo nombre pertenecientes a paquetes diferentes, podrá utilizarse su nombre cualificado.

La representación UML habitual utiliza `::` para expresar la pertenencia a un espacio de nombres.

Por ejemplo:

`Personas::Instructor`

`Formacion::Acta`

Visual Paradigm puede mostrar los nombres cualificados de clases y paquetes utilizando la representación UML `Package::Class`.

El nombre cualificado se utilizará como mecanismo de identificación contextual.

No formará parte del nombre propio de la clase.

Por tanto:

**Nombre de clase**

`Instructor`

**Nombre cualificado**

`Personas::Instructor`

y no:

`PersonasInstructor`

únicamente para expresar su ubicación.

### 5.8. Paquetes y duplicidad de nombres

Se evitará utilizar el mismo nombre para conceptos diferentes aunque pertenezcan a paquetes distintos cuando ello pueda provocar ambigüedad habitual.

La posibilidad técnica de distinguir:

`PaqueteA::Elemento`

de:

`PaqueteB::Elemento`

no deberá utilizarse como justificación automática para mantener una nomenclatura confusa.

Cuando dos conceptos sean realmente diferentes deberá valorarse si sus nombres deben expresar dicha diferencia.

Este principio será especialmente importante cuando un término del dominio tenga varios significados.

### 5.9. Paquetes y diagramas

Un paquete podrá contener elementos que aparezcan posteriormente en varios diagramas.

No deberá duplicarse una clase únicamente porque deba mostrarse en diagramas diferentes.

Los diagramas son vistas del modelo.

Los paquetes organizan los elementos del modelo.

La misma clase podrá aparecer, por ejemplo, en:

* un diagrama general del dominio;
* un diagrama específico de personas;
* un diagrama de formación;
* y un diagrama destinado a estudiar una relación concreta.

La identidad del elemento deberá mantenerse.

### 5.10. Paquetes en Visual Paradigm

Visual Paradigm permite asignar una ubicación del modelo al crear diagramas y organizar el modelo jerárquicamente mediante paquetes.

La organización del modelo mantenida dentro de Visual Paradigm deberá intentar reflejar la estructura conceptual establecida por el proyecto.

Las opciones particulares de visualización de la herramienta no deberán provocar la creación de estructuras conceptuales innecesarias.

---

## 6. Clases

Una clase UML representa un clasificador cuyos objetos comparten características, restricciones y semántica.

Visual Paradigm representa las clases mediante los compartimentos habituales de:

* nombre;
* atributos;
* operaciones;

y proporciona propiedades adicionales para controlar características como abstracción, visibilidad y presentación.

La nomenclatura de las clases deberá priorizar la representación correcta del concepto y su responsabilidad.

### 6.1. Forma general

Las clases controladas por el proyecto utilizarán:

**`PascalCase`**

Cada palabra significativa comenzará con mayúscula y no se utilizarán separadores.

Ejemplos de aplicación de la convención:

* `Persona`
* `Alumno`
* `Instructor`
* `Empresa`
* `Acta`
* `Buque`
* `Direccion`
* `Configuracion`

Estos ejemplos muestran únicamente la forma nominal de una clase cuando el modelo haya determinado que dicho concepto debe representarse mediante una clase.

### 6.2. Uso de singular

Las clases que representen una entidad, concepto u objeto individual utilizarán normalmente nombres en singular.

Ejemplos:

* `Alumno`
* `Instructor`
* `Acta`
* `Examen`
* `Buque`
* `Empresa`

No se utilizará:

`Alumnos`

para una clase que represente un alumno individual.

El plural podrá utilizarse únicamente cuando el concepto representado sea en sí mismo colectivo y el término plural forme parte de su significado.

Visual Paradigm utiliza igualmente como recomendación habitual nombres de clase expresados mediante sustantivos en singular.

### 6.3. PascalCase

La forma `PascalCase` se aplicará a todas las clases controladas por el proyecto.

Por ejemplo:

| Denominación conceptual | Representación de clase |
|-------------------------|-------------------------|
| Persona                 | `Persona`               |
| Año académico           | `AnioAcademico`         |
| Dirección postal        | `DireccionPostal`       |
| Documento externo       | `DocumentoExterno`      |
| Registro académico      | `RegistroAcademico`     |

Los ejemplos anteriores ilustran únicamente la transformación nominal.

La existencia de una denominación conceptual no implica por sí misma que deba crearse una clase con dicho nombre.

No se utilizarán para clases variantes como:

* `direccion_postal`
* `direccionPostal`
* `DIRECCION_POSTAL`
* `Direccion-Postal`

salvo que se trate de un nombre externo cuya representación deba conservarse.

### 6.4. Sustantivos y grupos nominales

Las clases utilizarán preferentemente:

* sustantivos;
* o grupos nominales.

No deberán utilizarse normalmente verbos como nombre de una clase.

Por ejemplo:

* `AlumnoActa`
* `Acta`
* `Examen`
* `Documento`

y no:

* `Matricular`
* `RealizarActa`
* `Evaluar`

cuando el elemento representa una entidad o concepto.

Los verbos se reservarán preferentemente para operaciones, acciones y comportamientos.

### 6.5. Responsabilidad expresada por el nombre

El nombre deberá permitir comprender qué representa la clase sin depender exclusivamente del diagrama donde aparezca.

Se evitarán nombres genéricos como:

* `Datos`
* `Informacion`
* `Objeto`
* `Elemento`
* `Registro`
* `General`
* `Auxiliar`

cuando exista una denominación más precisa.

Los términos aparentemente genéricos podrán utilizarse cuando constituyan realmente el término canónico de un concepto definido por el dominio y expresen una responsabilidad suficientemente precisa.

`NOM-002` no deberá sustituir un término canónico únicamente por considerarlo genérico si su significado se encuentra correctamente delimitado en `DOM-001`.

### 6.6. Abreviaturas

Las abreviaturas deberán evitarse cuando dificulten la comprensión.

Por ejemplo, se preferirá:

`DocumentoExterno`

frente a:

`DocExt`

cuando la forma abreviada reduzca innecesariamente la comprensión.

Las abreviaturas podrán utilizarse cuando:

* sean ampliamente conocidas;
* formen parte del dominio;
* correspondan a una denominación oficial;
* o estén definidas expresamente por el proyecto.

### 6.7. Siglas y acrónimos

Cuando una sigla o acrónimo forme parte de un nombre técnico controlado por el proyecto sujeto a `PascalCase`, se tratará con carácter general como una palabra.

Por tanto, dentro del identificador técnico se conservará en mayúscula únicamente su primera letra y el resto se escribirá en minúscula.

Ejemplos de componentes técnicos:

* `Api`
* `Url`
* `Xml`
* `Pdf`

Cuando formen parte de nombres compuestos:

* `ApiExterna`
* `UrlDocumento`
* `GeneradorPdf`
* `ImportadorXml`

Se evitarán, con carácter general:

* `APIExterna`
* `URLDocumento`
* `GeneradorPDF`
* `ImportadorXML`

cuando se trate de nombres técnicos controlados por el proyecto.

Esta regla se aplica a la **representación técnica dentro de un identificador `PascalCase`**.

No deberá utilizarse para modificar la escritura oficial de:

* códigos;
* siglas institucionales;
* denominaciones normativas;
* valores del dominio;
* documentos identificativos;
* protocolos;
* formatos;
* ni otros términos que deban conservarse literalmente.

Por ejemplo, un valor funcional u oficial podrá continuar denominándose:

`DNI`

aunque un eventual nombre técnico compuesto que lo incorpore pueda utilizar una transformación como:

`ValidadorDni`

si dicha clase o elemento existiera realmente.

Cuando una denominación externa deba conservarse literalmente por razones de compatibilidad, trazabilidad o contrato, podrá mantenerse su representación original.

La excepción no modificará la convención general de los identificadores técnicos controlados por el proyecto.

### 6.8. Caracteres

Los nombres técnicos de clases no utilizarán:

* acentos;
* `ñ`;
* diéresis;
* espacios;
* guiones;
* ni otros separadores.

Ejemplos:

| Concepto       | Clase           |
|----------------|-----------------|
| Año académico  | `AnioAcademico` |
| Dirección      | `Direccion`     |
| Número de acta | `NumeroActa`    |

Esta normalización no modifica la denominación correcta utilizada en documentación o interfaz.

### 6.9. Clases del dominio

Las clases que representen directamente conceptos del dominio deberán derivar, siempre que resulte posible, del término canónico establecido en `DOM-001`.

Cuando existan varios términos para un mismo concepto deberá resolverse primero la terminología en las fuentes del dominio.

`NOM-002` no deberá utilizar la nomenclatura UML para ocultar, resolver artificialmente o perpetuar una ambigüedad funcional.

Cuando un mismo término se utilice para conceptos diferentes, deberá determinarse primero en el dominio:

* qué significa cada concepto;
* si representan realmente la misma entidad;
* si constituyen roles diferentes;
* si corresponden a contextos distintos;
* o si necesitan denominaciones canónicas diferentes.

Solo después deberá determinarse su representación mediante clases u otros elementos UML.

La semejanza de los nombres no implica identidad conceptual y la diferencia nominal no implica necesariamente conceptos distintos.

### 6.10. Clases técnicas

Las clases creadas por necesidades puramente técnicas podrán utilizar denominaciones técnicas cuando formen parte de un modelo de diseño suficientemente cercano a la implementación.

Estas clases deberán mantenerse diferenciadas de las clases del dominio.

No deberá introducirse una clase técnica en el modelo conceptual únicamente porque una tecnología futura la necesite.

### 6.11. Sufijos tecnológicos

Las clases conceptuales no utilizarán sufijos derivados de una tecnología de implementación.

Por ejemplo, no deberán utilizarse en el modelo conceptual:

* `AlumnoModel`
* `AlumnoEntity`
* `AlumnoDTO`
* `AlumnoController`
* `AlumnoRepository`

si la clase representa simplemente el concepto `Alumno`.

Estos sufijos podrán ser apropiados posteriormente en modelos tecnológicos concretos si la arquitectura de implementación realmente los necesita.

La nomenclatura de estos elementos corresponderá a la norma especializada aplicable cuando exista.

Mientras no exista dicha norma deberán utilizarse las convenciones oficiales de la tecnología y los principios generales de `NOM-000`, junto con las decisiones específicas del proyecto que resulten necesarias.

### 6.12. Nombre y estereotipo

La función de un estereotipo no deberá incorporarse innecesariamente al nombre de la clase.

Cuando una clase sea identificada mediante un estereotipo, deberá valorarse si el nombre puede mantenerse centrado en el concepto.

Por ejemplo, deberá evitarse convertir automáticamente:

`ServicioActa`

en:

`ServicioActaService`

si `Service` únicamente repite información ya expresada por el estereotipo o por el contexto.

La decisión concreta dependerá del modelo y de su posterior ámbito tecnológico.

### 6.13. Clases y tablas

El nombre de una clase no deberá modificarse únicamente para coincidir con una estructura futura de base de datos.

Por ejemplo, una clase:

`PersonaContacto`

si existiera en el modelo de diseño, no tendría que alterar su nomenclatura UML para reproducir directamente el nombre de una posible tabla.

La existencia de una tabla y su nombre deberán determinarse mediante el diseño de datos y las convenciones de `NOM-003`.

La transformación deberá ser previsible cuando resulte posible, pero cada elemento seguirá la norma de su propio ámbito.

---

## 7. Clases abstractas

Una clase abstracta representa una clasificación que no proporciona por sí sola una especificación completa destinada a instanciación directa.

Visual Paradigm dispone de la propiedad **Abstract** para las clases y documenta que una clase marcada como abstracta está destinada a ser utilizada por otras clases y normalmente no se instancia directamente.

### 7.1. Nomenclatura

Las clases abstractas seguirán la misma convención general que las clases concretas:

**`PascalCase`**

No se añadirá automáticamente:

* `Abstract`;
* `Base`;
* `Super`;
* `Parent`;

al nombre únicamente para indicar que la clase es abstracta.

Por ejemplo, se preferirá:

`Persona`

frente a:

`PersonaAbstract`

si `Persona` representa correctamente el concepto general del que derivan otras clases.

La abstracción forma parte de la semántica UML del elemento y no necesita repetirse obligatoriamente en el nombre.

### 7.2. Uso de Base

El término `Base` podrá utilizarse únicamente cuando forme parte real de la denominación y responsabilidad conceptual del elemento y no como indicador mecánico de abstracción o herencia.

Por ejemplo, una denominación como:

`DocumentoBase`

solo sería válida si existiera realmente un concepto o responsabilidad denominado **documento base**.

No deberá utilizarse:

`PersonaBase`

únicamente porque `Persona` sea superclase de `Alumno` e `Instructor`.

La existencia de una superclase no justifica por sí misma incorporar `Base` a su nombre.

### 7.3. Representación UML

La condición abstracta deberá representarse mediante las propiedades y notación UML correspondientes y no mediante modificaciones artificiales del nombre.

Visual Paradigm permite establecer la propiedad **Abstract** del clasificador.

La presentación gráfica podrá mostrar la abstracción según la notación UML y las opciones de la herramienta.

### 7.4. Superclase abstracta y significado

Una clase no deberá declararse abstracta únicamente porque tenga subclases.

La abstracción deberá responder a la semántica del modelo.

Deberá analizarse si:

* el concepto general puede existir por sí mismo;
* solo tiene sentido mediante especializaciones;
* define responsabilidades comunes;
* y su instanciación directa tendría significado dentro del dominio.

La existencia de una generalización no implica por sí sola que la superclase deba ser abstracta.

`NOM-002` establece cómo debe tratarse nominalmente una clase abstracta, pero no determina por sí misma qué clases del modelo deben ser abstractas.

La decisión de abstracción deberá proceder del significado y del diseño del modelo correspondiente.

### 7.5. Cambio de abstracción

Convertir una clase concreta en abstracta, o viceversa, constituye un cambio semántico del modelo.

No deberá considerarse únicamente una modificación visual.

Cuando afecte a requisitos, persistencia o implementación deberá analizarse su impacto y mantener la trazabilidad correspondiente.

---

## 8. Interfaces

Cuando el modelo determine que una responsabilidad o contrato debe representarse mediante una interfaz UML, su nomenclatura y representación nominal deberán ajustarse a las reglas de este apartado.

`NOM-002` determina cómo deben nombrarse las interfaces cuando existan, pero no establece por sí misma qué responsabilidades del sistema deben modelarse mediante interfaces ni cuándo una interfaz resulta preferible a otra construcción UML.

La elección deberá proceder del significado y del diseño del modelo correspondiente.

Visual Paradigm soporta interfaces dentro de los diagramas de clases y permite representarlas mediante la forma normal de interfaz o mediante notación compacta cuando corresponda.

### 8.1. Nomenclatura

Las interfaces controladas por el proyecto utilizarán:

**`PascalCase`**

Su nombre deberá describir:

* la capacidad;
* responsabilidad;
* contrato;
* o abstracción;

que representan.

Ejemplos sintácticos:

* `Sincronizable`
* `Auditable`
* `ProveedorInformacion`
* `GeneradorContenido`

Estos ejemplos ilustran únicamente la forma nominal de una interfaz y no determinan qué interfaces deberán existir en el modelo.

La elección entre sustantivo, grupo nominal o adjetivo dependerá de la naturaleza del contrato.

### 8.2. Prefijo I

No se utilizará con carácter general el prefijo:

`I`

únicamente para indicar que un elemento es una interfaz.

Por tanto, se preferirá:

`Sincronizable`

frente a:

`ISincronizable`

cuando ambos nombres representen el mismo contrato.

La condición de interfaz ya está representada mediante UML.

UML no exige un prefijo `I` para nombrar interfaces; por tanto, esta regla constituye una **decisión propia del proyecto** destinada a evitar incorporar al modelo conceptual convenciones específicas de determinados lenguajes o entornos.

Una norma tecnológica especializada podrá establecer otra convención para la implementación cuando exista y haya una razón suficiente.

Mientras no exista dicha norma deberán aplicarse las convenciones oficiales de la tecnología y las decisiones específicas adoptadas por el proyecto.

### 8.3. Sufijo Interface

Tampoco se utilizará de forma general el sufijo:

`Interface`

Por ejemplo, se preferirá:

`ExportadorDocumentacion`

frente a:

`ExportadorDocumentacionInterface`

si el sufijo únicamente repite el tipo de elemento UML.

Podrá utilizarse una denominación diferente cuando `Interface` forme realmente parte de una denominación externa que deba conservarse.

### 8.4. Nombre basado en capacidad

Cuando una interfaz represente una capacidad aplicable a distintos clasificadores podrá utilizarse una denominación que exprese dicha capacidad.

Por ejemplo:

* `Sincronizable`
* `Auditable`
* `Exportable`

La forma deberá resultar natural y suficientemente precisa dentro del lenguaje del proyecto.

No se crearán nombres artificiales únicamente para seguir una terminación concreta.

### 8.5. Nombre basado en servicio o contrato

Cuando una interfaz represente un servicio o responsabilidad más amplia podrá utilizar un sustantivo o grupo nominal.

Por ejemplo:

* `ProveedorDocumentacion`
* `GeneradorInforme`
* `ServicioNotificacion`

El nombre deberá indicar qué contrato proporciona sin describir una implementación concreta.

### 8.6. Interfaces y clases implementadoras

Una clase que realice una interfaz no deberá recibir automáticamente el mismo nombre más un sufijo como:

`Impl`

Por ejemplo, la existencia de:

`ProveedorDocumentacion`

no obliga a crear:

`ProveedorDocumentacionImpl`

La clase concreta deberá recibir un nombre que represente su responsabilidad real.

Los sufijos tecnológicos como `Impl` corresponderán a la norma tecnológica aplicable cuando exista.

Mientras no exista dicha norma deberán aplicarse las convenciones oficiales de la tecnología, los principios generales de `NOM-000` y las decisiones específicas del proyecto que resulten necesarias.

### 8.7. Representación UML

La interfaz deberá representarse mediante los mecanismos establecidos por UML.

Visual Paradigm permite configurar la visualización de interfaces tanto mediante una forma de clasificador como mediante representación compacta tipo *ball/lollipop*.

La elección de presentación dependerá del objetivo del diagrama.

Cuando sea necesario mostrar:

* operaciones;
* documentación;
* relaciones;
* u otros detalles;

será preferible una representación que permita visualizar dicha información.

Cuando únicamente interese indicar que un elemento proporciona una interfaz, podrá utilizarse una representación más compacta.

### 8.8. Interface y clase abstracta

No se utilizarán interfaces y clases abstractas como conceptos intercambiables.

La elección deberá basarse en el significado del modelo.

Una clase abstracta representa una clasificación con características y responsabilidades comunes dentro de una jerarquía.

Una interfaz representa un contrato o capacidad que puede ser realizada por clasificadores.

La elección no deberá depender únicamente de cómo se piense implementar posteriormente el código.

`NOM-002` no determinará por sí misma si una responsabilidad concreta debe representarse mediante una interfaz, una clase abstracta, una clase concreta u otro mecanismo UML.

La elección corresponde al modelo conceptual o de diseño; la presente norma determina únicamente la nomenclatura y representación nominal aplicables una vez elegida la construcción UML.

### 8.9. Interfaces tecnológicas

Las interfaces creadas específicamente por necesidades de:

* Java;
* Kotlin;
* PHP;
* frameworks;
* APIs;
* o cualquier otra tecnología;

podrán disponer de convenciones adicionales.

Estas reglas no deberán incorporarse automáticamente al modelo conceptual.

Cuando exista una interfaz tanto en UML como en implementación, deberá mantenerse la correspondencia necesaria sin asumir que ambas representaciones deban ser idénticas.

### 8.10. Interfaces externas

Cuando una interfaz represente un contrato impuesto por una tecnología o sistema externo deberá conservarse la nomenclatura necesaria para mantener correspondencia con dicho contrato.

La excepción deberá estar suficientemente identificada para evitar confundir un nombre externo con una convención general del proyecto.

---

## 9. Enumeraciones

Cuando el modelo determine que un concepto debe representarse mediante una enumeración UML, su nombre y sus literales deberán seguir las convenciones establecidas en este apartado.

Una enumeración representa un conjunto cerrado de literales definidos como parte del modelo.

`NOM-002` no determina por sí misma qué conjuntos de valores del dominio deben modelarse mediante enumeraciones.

La elección entre:

* enumeración;
* clase;
* clase `Tipo`;
* tipo de dato;
* entidad o catálogo configurable;
* u otra estructura;

deberá proceder del significado, las reglas y las necesidades de evolución establecidas por el dominio y el diseño correspondiente.

La existencia de pocos valores conocidos en un momento determinado no constituye por sí sola una razón suficiente para modelar un concepto mediante una enumeración.

### 9.1. Nombre de la enumeración

Las enumeraciones controladas por el proyecto utilizarán:

**`PascalCase`**

El nombre deberá representar el concepto cuyos posibles valores se enumeran.

Ejemplos puramente sintácticos:

* `EstadoProceso`
* `ModalidadOperacion`
* `NivelAcceso`

Estos nombres ilustran únicamente la convención aplicable cuando el modelo haya determinado previamente que el concepto correspondiente debe representarse mediante una enumeración.

Se utilizará preferentemente un nombre en singular, puesto que la enumeración representa un tipo cuyos valores posibles son los literales definidos en ella.

No se utilizarán nombres genéricos como:

* `Estados`
* `Tipos`
* `Valores`
* `Opciones`

cuando no permitan conocer claramente qué concepto representan.

### 9.2. Prefijos y sufijos

No será obligatorio utilizar prefijos o sufijos como:

* `Enum`;
* `Enumeration`;
* `Lista`;
* `Catalogo`;

únicamente para indicar que el elemento es una enumeración.

Por ejemplo, se preferirá:

`EstadoProceso`

frente a:

`EstadoProcesoEnum`

cuando el nombre natural represente correctamente el concepto.

El término `Tipo` no deberá añadirse automáticamente al nombre de una enumeración para indicar su naturaleza.

Su utilización solo será correcta cuando forme parte del término canónico del concepto representado.

La nomenclatura no deberá utilizarse para decidir si un concepto corresponde a una enumeración, a la clase general `Tipo` o a cualquier otra estructura del modelo.

### 9.3. Literales

Los literales de enumeración deberán utilizar una convención uniforme dentro del modelo.

Como criterio general del proyecto utilizarán:

**`UPPER_SNAKE_CASE`**

Ejemplos:

* `PENDIENTE`
* `EN_CURSO`
* `FINALIZADO`
* `CANCELADO`

Cuando un literal contenga varias palabras se separarán mediante guion bajo.

No se utilizarán:

* espacios;
* acentos;
* `ñ`;
* guiones medios;
* ni caracteres especiales innecesarios.

Ejemplo:

`ANIO_ACADEMICO`

si ese término tuviera sentido como literal.

### 9.4. Significado de los literales

Los literales deberán representar valores semánticamente significativos.

No deberán utilizarse como sustitución de:

* textos mostrados al usuario;
* códigos oficiales externos;
* identificadores de base de datos;
* ni valores arbitrarios de implementación.

Por ejemplo, un literal:

`PENDIENTE`

podrá mostrarse posteriormente al usuario como:

`Pendiente`

o mediante su traducción correspondiente.

La representación técnica y el texto mostrado deberán mantenerse diferenciados.

### 9.5. Enumeración y estructuras extensibles

La utilización de una enumeración deberá ser coherente con la naturaleza cerrada de sus literales.

Cuando el dominio establezca que los valores necesitan características como:

* identidad propia;
* atributos;
* comportamiento;
* relaciones;
* jerarquía;
* incorporación dinámica;
* activación o desactivación;
* configuración;
* o mantenimiento durante la vida del sistema;

deberá revisarse si la representación mediante enumeración continúa siendo compatible con el modelo definido.

`NOM-002` no determinará qué estructura alternativa corresponde.

La elección entre clase, `Tipo`, catálogo configurable u otro mecanismo deberá establecerse en las fuentes de dominio y diseño correspondientes.

Una lista que actualmente contenga pocos valores no deberá considerarse automáticamente cerrada si funcionalmente debe poder evolucionar.

### 9.6. Enumeraciones y valores administrables

Cuando el dominio determine que los valores deben poder:

* incorporarse;
* modificarse;
* activarse;
* desactivarse;
* ordenarse;
* jerarquizarse;
* o mantenerse dinámicamente durante la vida del sistema;

deberá comprobarse que una enumeración cerrada sea realmente compatible con dicha necesidad.

La capacidad de administración dinámica de los valores no deberá confundirse con el concepto funcional `Configuracion` del proyecto.

Que un conjunto de valores sea administrable no implica automáticamente que deba formar parte de `Configuracion`, ni que deba representarse mediante la clase `Tipo`.

La estructura adecuada deberá determinarse por el dominio y el diseño correspondiente.

### 9.7. Enumeraciones externas

Cuando una enumeración represente valores impuestos por:

* un organismo;
* una especificación;
* un protocolo;
* un formato;
* o un sistema externo;

deberá conservarse la correspondencia exacta necesaria con los valores externos.

Podrá existir una representación interna distinta cuando sea necesaria, pero la transformación deberá estar documentada.

### 9.8. Enumeraciones y `Tipo`

La existencia del concepto general `Tipo` en el dominio no implica que toda enumeración UML deba sustituirse por `Tipo`.

Del mismo modo, la existencia de una enumeración no deberá utilizarse para crear automáticamente un nuevo subtipo, grupo o clasificación dentro de `Tipo`.

La decisión deberá basarse en la naturaleza del concepto.

Cuando el dominio determine que un conjunto de clasificaciones se representa mediante `Tipo`, `NOM-002` aplicará a la clase y a sus relaciones las convenciones correspondientes a clases, atributos, asociaciones y roles.

Cuando el dominio determine que un conjunto cerrado se representa mediante una enumeración, se aplicarán las convenciones de este apartado.

Por tanto:

**`Tipo` y enumeración son mecanismos distintos y ninguno constituye la representación automática de todo conjunto de valores.**

`NOM-002` gobierna su nomenclatura una vez determinada la estructura, pero no decide por sí misma cuál de ambos mecanismos debe utilizarse.

---

## 10. Tipos de datos

Los tipos de datos utilizados en UML permiten expresar la naturaleza de los valores representados por atributos, parámetros y otros elementos del modelo.

En este apartado, la expresión **tipo de dato** se refiere a la noción UML o conceptual utilizada para caracterizar valores y no al concepto de dominio `Tipo`.

Por tanto deberán mantenerse diferenciados:

* tipo de dato UML;
* tipo conceptual de valor;
* clase de dominio;
* enumeración;
* clase `Tipo`;
* y tipo específico de una tecnología de implementación.

La semejanza terminológica entre estos elementos no implica equivalencia conceptual.

`NOM-002` determina su nomenclatura cuando sean utilizados en UML, pero no deberá utilizar la palabra `Tipo` de forma ambigua para representar mecanismos diferentes.

### 10.1. Tipos UML

Cuando el modelo utilice tipos UML o tipos básicos independientes de una tecnología concreta, deberá mantenerse una nomenclatura coherente dentro del conjunto del modelo.

Podrán representarse, entre otros, conceptos de valor equivalentes a:

* cadena de caracteres;
* entero;
* real;
* booleano;
* fecha;
* fecha y hora.

La selección del tipo adecuado deberá responder a la naturaleza del valor modelado.

La representación concreta adoptada en Visual Paradigm deberá mantenerse uniforme y documentarse cuando pueda existir ambigüedad entre tipos equivalentes.

### 10.2. Tipos conceptuales de valor

El modelo podrá utilizar tipos conceptuales específicos cuando el diseño determine que aportan significado adicional respecto de un tipo básico.

Por ejemplo, un determinado valor del dominio podría requerir una representación específica si posee:

* semántica propia;
* formato;
* restricciones;
* unidad;
* validaciones;
* o reglas que resulte necesario expresar en el modelo.

La creación de un tipo conceptual no deberá deducirse únicamente de que un dato tenga un nombre específico en el dominio.

`NOM-002` determinará cómo debe nombrarse dicho tipo cuando exista, pero no decidirá por sí misma si un valor como un identificador, teléfono, dirección electrónica, código o fecha requiere un tipo de dato propio, una clase, un atributo simple u otra representación.

La existencia de un tipo conceptual UML tampoco implica que posteriormente deba implementarse mediante una clase independiente.

### 10.3. Tipos tecnológicos

Los modelos conceptuales no deberán depender innecesariamente de tipos específicos de:

* Java;
* Kotlin;
* PHP;
* Laravel;
* MySQL;
* Android;
* u otras tecnologías.

Por ejemplo, no deberá elegirse un tipo UML únicamente porque coincida con una clase específica de Java.

Las correspondencias concretas deberán establecerse en el diseño tecnológico correspondiente y ajustarse a la norma especializada aplicable cuando exista.

### 10.4. Tipos y persistencia

El tipo de un atributo UML no determina automáticamente el tipo físico de una columna de base de datos.

La transformación deberá considerar posteriormente:

* sistema gestor;
* capacidad necesaria;
* restricciones;
* precisión;
* longitud;
* nulabilidad;
* índices;
* y demás características de persistencia.

Estas reglas serán responsabilidad de `NOM-003` y de la documentación específica de base de datos.

### 10.5. Tipos y nulabilidad

La posibilidad de ausencia de valor no deberá codificarse artificialmente dentro del nombre del tipo.

La obligatoriedad deberá representarse mediante los mecanismos correspondientes del modelo.

Cuando sea necesario diferenciar:

* ausencia de valor;
* valor vacío;
* valor desconocido;
* valor no aplicable;

deberá resolverse semánticamente y no mediante convenciones de nombre improvisadas.

---

## 11. Atributos

Los atributos representan propiedades estructurales de los elementos del modelo.

Su nombre deberá expresar claramente el dato o característica que representan dentro del contexto de la clase propietaria.

### 11.1. Forma general

Los atributos controlados por el proyecto utilizarán:

**`snake_case`**

Ejemplos:

* `nombre`
* `primer_apellido`
* `fecha_nacimiento`
* `numero_acta`

Cada palabra se escribirá en minúsculas y se separará mediante guion bajo.

Esta convención constituye una decisión propia del proyecto para el modelo UML.

### 11.2. snake_case

La forma general será:

`palabra_palabra`

Por ejemplo:

| Concepto            | Atributo           |
|---------------------|--------------------|
| Fecha de nacimiento | `fecha_nacimiento` |
| Primer apellido     | `primer_apellido`  |
| Número de documento | `numero_documento` |
| Año académico       | `anio_academico`   |

No se utilizarán para atributos UML:

* `fechaNacimiento`
* `FechaNacimiento`
* `FECHA_NACIMIENTO`
* `fecha-nacimiento`

salvo que exista una excepción externa justificada.

### 11.3. Sustantivos y propiedades

Los atributos utilizarán preferentemente sustantivos o grupos nominales.

Ejemplos:

* `nombre`
* `fecha_inicio`
* `numero_plazas`
* `activo`

No se utilizarán normalmente verbos para atributos.

Por ejemplo, se preferirá:

`fecha_alta`

frente a:

`crear_fecha`

### 11.4. Singular y plural

El nombre deberá reflejar correctamente la cardinalidad conceptual de la propiedad.

Un atributo que represente un único valor utilizará normalmente singular:

`telefono_principal`

Un elemento que represente conceptualmente una colección podrá utilizar plural cuando resulte necesario:

`observaciones`

Sin embargo, una relación con varias instancias de otra clase deberá modelarse preferentemente mediante una asociación y no mediante un atributo cuyo nombre en plural intente representar dicha relación.

`NOM-002` no determina mediante esta regla si una propiedad concreta debe representarse como atributo o asociación.

La elección deberá proceder del significado y del diseño del modelo; la presente norma establece únicamente que el plural del nombre no deberá utilizarse como sustituto de la multiplicidad o de una relación UML que deba representarse explícitamente.

### 11.5. Booleanos

Los atributos booleanos deberán expresar una condición cuyo significado pueda interpretarse claramente como verdadero o falso.

Ejemplos:

* `activo`
* `obligatorio`
* `permite_envio_automatico`
* `requiere_auditoria`

Se evitarán nombres ambiguos como:

* `estado`
* `valor`
* `opcion`
* `marca`

cuando el atributo represente realmente una condición booleana.

### 11.6. Prefijos booleanos

Los atributos booleanos no necesitarán utilizar automáticamente prefijos como:

* `es_`
* `is_`
* `has_`
* `tiene_`

cuando el término por sí solo represente correctamente la condición.

Por ejemplo:

`activo`

será preferible a:

`es_activo`

si no existe ambigüedad.

Podrán utilizarse expresiones como:

`requiere_documentacion`

`permite_sincronizacion`

cuando el verbo forme parte natural del significado de la propiedad.

### 11.7. Identificadores

Cuando el modelo determine que una clase dispone de un atributo destinado a representar su identificador propio, podrá utilizarse:

`id`

si no existe una denominación conceptual más específica que resulte necesaria.

Deberán mantenerse diferenciados:

* identificador conceptual de una instancia;
* clave primaria del modelo de datos;
* identificador proporcionado por un sistema externo;
* código funcional u oficial;
* referencia a otro elemento;
* y cualquier identificador técnico utilizado exclusivamente por una implementación.

La existencia de:

`id`

como atributo UML no deberá interpretarse automáticamente como:

* definición de una clave primaria física;
* elección de su tipo de datos de persistencia;
* estrategia de generación;
* autoincremento;
* UUID;
* ni ninguna otra decisión propia de la base de datos.

Las reglas relativas a claves primarias físicas corresponden a `NOM-003` y al diseño de datos.

Del mismo modo, un código funcional como un número de expediente, código oficial o identificador externo no deberá renombrarse automáticamente como `id` si ambos conceptos tienen significados diferentes.

### 11.8. Referencias mediante sufijo `_id`

El sufijo `_id` constituye una convención aplicable a determinadas referencias e identificadores técnicos y, en particular, a las columnas de clave foránea del futuro modelo de datos conforme a `NOM-003`.

Su existencia como convención de base de datos no implica que toda asociación UML deba representarse mediante un atributo terminado en `_id`.

Por ejemplo, si el modelo establece una relación entre:

`Acta`

y:

`Empresa`

el modelo conceptual deberá representar la asociación correspondiente cuando esta sea la construcción UML adecuada.

No deberá sustituirse dicha relación únicamente por:

`empresa_id`

con el objetivo de anticipar una futura clave foránea.

Un atributo terminado en `_id` podrá aparecer en un modelo UML cuando represente realmente:

* un identificador técnico;
* una referencia explícita que forme parte del diseño;
* una correspondencia con un sistema externo;
* o un elemento propio de un modelo suficientemente próximo a persistencia.

En todos los casos deberá evitarse representar simultáneamente una misma relación mediante asociación y atributo `_id` si ello introduce información duplicada o contradictoria.

La definición de claves foráneas físicas, sus columnas y sus constraints corresponde a `NOM-003`.

### 11.9. Atributos derivados

Los atributos derivados deberán representarse mediante la notación UML correspondiente cuando su valor pueda obtenerse a partir de otros elementos del modelo.

El nombre seguirá la misma convención general del atributo.

Por ejemplo:

`/edad`

si `edad` se deriva de `fecha_nacimiento`.

La barra `/` pertenece a la notación UML del atributo derivado y no forma parte de su nombre conceptual.

Un atributo no deberá declararse derivado únicamente porque pueda recalcularse técnicamente.

La derivación deberá formar parte del significado del modelo.

### 11.10. Valores por defecto

Los valores por defecto deberán expresarse mediante las propiedades UML correspondientes y no incorporarse al nombre del atributo.

Por ejemplo:

`activo : Boolean = true`

y no:

`activo_true`

La presente norma establece únicamente que el valor por defecto no forma parte del nombre.

La existencia y valor concreto de un valor por defecto deberán proceder de la regla funcional o decisión de diseño correspondiente.

### 11.11. Visibilidad

La visibilidad deberá representarse mediante los mecanismos UML correspondientes.

Podrán utilizarse, según corresponda:

* `+` público;
* `-` privado;
* `#` protegido;
* `~` paquete.

La visibilidad no deberá incorporarse al nombre del atributo mediante prefijos o sufijos.

La decisión sobre qué visibilidad corresponde a cada elemento pertenece al diseño y no únicamente a la nomenclatura.

### 11.12. Tipo del atributo

El nombre del tipo no deberá incorporarse normalmente al nombre del atributo.

Se evitarán convenciones como:

* `str_nombre`
* `int_numero`
* `bool_activo`

cuando el tipo pueda expresarse mediante el propio modelo UML.

Se utilizará:

`nombre : String`

`numero : Integer`

`activo : Boolean`

Las convenciones adicionales que una tecnología pueda imponer sobre nombres de variables o propiedades corresponderán a su ámbito tecnológico y a la norma especializada aplicable cuando exista.

### 11.13. Longitud y precisión

La longitud, precisión u otras restricciones técnicas no formarán parte normalmente del nombre.

Por ejemplo, no se utilizará:

`nombre_100`

para indicar una longitud máxima.

Dicha información deberá representarse mediante:

* restricciones;
* propiedades;
* documentación;
* valores etiquetados;
* o mecanismos específicos del modelo.

---

## 12. Operaciones

Las operaciones representan comportamientos o servicios que un clasificador proporciona.

Su nombre deberá expresar la acción o consulta realizada y permitir comprender razonablemente su intención.

### 12.1. Forma general

Las operaciones controladas por el proyecto utilizarán:

**`camelCase`**

Ejemplos:

* `calcularEdad()`
* `validarDocumento()`
* `generarInforme()`

La primera palabra comenzará en minúscula y cada palabra posterior comenzará en mayúscula.

### 12.2. camelCase

No se utilizarán normalmente:

* `CalcularEdad()`
* `calcular_edad()`
* `CALCULAR_EDAD()`
* `calcular-edad()`

para operaciones UML controladas por el proyecto.

Las convenciones diferentes exigidas por una tecnología concreta corresponderán a la norma especializada aplicable cuando exista.

Mientras no exista dicha norma deberán aplicarse las convenciones oficiales de la tecnología junto con los principios generales establecidos en `NOM-000`.

### 12.3. Verbos

Las operaciones deberán comenzar preferentemente mediante un verbo que exprese la acción realizada.

Ejemplos:

* `cancelarActa()`
* `validarAlumno()`
* `calcularImporte()`
* `generarDocumento()`

Se evitarán nombres exclusivamente nominales como:

`Alumno()`

cuando realmente se pretende expresar una acción como:

`crearAlumno()`

### 12.4. Precisión semántica

El verbo deberá describir correctamente la responsabilidad.

No deberán utilizarse indistintamente verbos como:

* `crear`;
* `generar`;
* `registrar`;
* `guardar`;
* `calcular`;
* `obtener`;
* `buscar`;

si representan operaciones conceptualmente diferentes.

La terminología deberá mantenerse coherente dentro del modelo.

### 12.5. Operaciones booleanas

Las operaciones cuyo resultado sea booleano deberán formularse de forma que puedan interpretarse naturalmente como una pregunta o condición.

Como convención del proyecto, **no será obligatorio utilizar prefijos técnicos fijos** como:

* `is`;
* `has`;
* `get`;
* o equivalentes.

No se utilizará el prefijo:

`p`

para identificar operaciones o métodos booleanos.

La naturaleza booleana deberá resultar del significado de la operación y de su tipo de retorno, no de un prefijo artificial incorporado al nombre.

Se utilizarán nombres propios del lenguaje del dominio.

Ejemplos:

* `estaActivo()`
* `requiereDocumentacion()`
* `permiteEnvioAutomatico()`

El nombre deberá resultar suficientemente claro para indicar que la operación responde a una condición.

### 12.6. Operaciones de consulta

Las operaciones destinadas a obtener información deberán utilizar verbos acordes con su responsabilidad.

Podrán utilizarse, entre otros:

* `obtener...`
* `buscar...`
* `calcular...`
* `listar...`
* `comprobar...`

La elección deberá diferenciar, por ejemplo:

`obtenerAlumno()`

de:

`buscarAlumno()`

cuando una operación supone acceder a un elemento conocido y la otra realizar una búsqueda.

No se impondrá una lista cerrada de verbos mientras la nomenclatura sea coherente y semánticamente precisa.

### 12.7. Operaciones de modificación

Las operaciones que alteren el estado deberán expresar la acción realizada.

Ejemplos:

* `activar()`
* `desactivar()`
* `cancelar()`
* `registrarPago()`
* `asignarInstructor()`
* `eliminarDocumento()`

Se evitarán verbos genéricos como:

`procesar()`

`gestionar()`

`hacer()`

cuando pueda utilizarse una acción más precisa.

### 12.8. Operaciones CRUD

No se utilizarán automáticamente operaciones CRUD en todas las clases únicamente porque posteriormente pueda existir persistencia.

Operaciones como:

* `create`
* `read`
* `update`
* `delete`

pertenecen principalmente a mecanismos técnicos de gestión de datos.

La mera existencia futura de persistencia no justificará incorporar operaciones CRUD a las clases del modelo conceptual.

Cuando operaciones técnicas de creación, lectura, actualización o eliminación deban aparecer en un modelo de diseño o implementación, su existencia y ubicación deberán responder a la arquitectura correspondiente.

`NOM-002` determinará su nomenclatura cuando formen parte de un modelo UML sujeto a esta norma, pero no impondrá su creación.

### 12.9. Tipo de retorno

El tipo de retorno no formará parte del nombre.

Por ejemplo:

`calcularImporte() : Decimal`

y no:

`calcularImporteDecimal()`

salvo que la diferencia de resultado represente realmente operaciones conceptualmente distintas.

### 12.10. Visibilidad

La visibilidad de las operaciones se representará mediante los mecanismos UML correspondientes.

No deberán utilizarse prefijos o sufijos textuales para representar:

* público;
* privado;
* protegido;
* o paquete.

### 12.11. Sobrecarga

Cuando existan varias operaciones con el mismo nombre pero diferentes parámetros, deberá comprobarse que la sobrecarga represente realmente la misma responsabilidad conceptual.

No deberá utilizarse sobrecarga únicamente para evitar buscar nombres más precisos.

La utilización efectiva de sobrecarga en implementación dependerá además de las capacidades del lenguaje correspondiente.

---

## 13. Parámetros

Los parámetros de las operaciones deberán disponer de nombres claros que expresen el valor que proporcionan o reciben.

Su nomenclatura deberá mantenerse diferenciada de la nomenclatura de atributos cuando las convenciones de implementación así lo requieran.

Dentro del modelo UML se utilizará una representación coherente con las operaciones.

### 13.1. Nomenclatura

Los parámetros controlados por el proyecto utilizarán:

**`camelCase`**

Ejemplos:

* `fechaInicio`
* `numeroDocumento`
* `alumno`
* `Acta`
* `importeTotal`

Esta decisión permite diferenciar visualmente los parámetros de los atributos UML, que utilizan `snake_case`.

### 13.2. Significado

El nombre deberá expresar el valor que representa.

Se evitarán nombres como:

* `x`
* `dato`
* `valor`
* `obj`
* `param`
* `p1`

salvo en contextos matemáticos o técnicos donde su significado sea suficientemente conocido.

### 13.3. Prefijos

No se utilizarán de forma general prefijos destinados exclusivamente a indicar que un elemento es parámetro.

Por ejemplo, no se utilizarán:

* `pAlumno`
* `parAlumno`
* `paramAlumno`

La condición de parámetro ya está expresada mediante la firma de la operación.

### 13.4. Tipos

El tipo se representará mediante la sintaxis UML de la firma.

Por ejemplo:

`calcularEdad(fechaNacimiento : Date) : Integer`

El tipo no deberá incorporarse al nombre:

`fechaNacimientoDate`

### 13.5. Dirección

Cuando sea necesario representar dirección de parámetros deberá utilizarse el mecanismo UML correspondiente.

Podrán distinguirse conceptos como:

* entrada;
* salida;
* entrada/salida;
* retorno.

La dirección no deberá formar parte del nombre del parámetro.

### 13.6. Parámetro y atributo

Un parámetro podrá representar el mismo concepto que un atributo y utilizar una transformación distinta debido a su contexto.

Por ejemplo:

Atributo:

`fecha_nacimiento`

Parámetro:

`fechaNacimiento`

Esta diferencia se considera coherente porque cada elemento sigue la convención establecida para su tipo.

### 13.7. Colecciones

Cuando un parámetro represente varios elementos deberá utilizar un nombre que permita reconocer la pluralidad cuando resulte necesario.

Por ejemplo:

`alumnos`

`documentos`

`actas`

La multiplicidad o tipo de colección deberá expresarse además mediante los mecanismos del modelo y no depender exclusivamente del plural del nombre.

---

## 14. Propiedades booleanas

Las propiedades booleanas requieren especial atención porque una denominación inadecuada puede dificultar la interpretación de los valores `true` y `false`.

La nomenclatura deberá permitir comprender qué significa que la propiedad sea verdadera sin necesidad de consultar continuamente documentación adicional.

### 14.1. Atributos booleanos

Los atributos booleanos utilizarán `snake_case`, como el resto de atributos.

Se preferirán nombres que expresen directamente una condición.

Ejemplos:

* `activo`
* `obligatorio`
* `visible`
* `editable`
* `permite_envio_manual`
* `requiere_auditoria`

Cuando el valor sea `true`, la interpretación deberá ser natural.

Por ejemplo:

`activo = true`

significa que el elemento está activo.

### 14.2. Evitar negaciones innecesarias

Se evitarán nombres booleanos expresados mediante negación cuando exista una formulación positiva equivalente.

Por ejemplo, se preferirá:

`activo`

frente a:

`no_inactivo`

y:

`permite_envio_manual`

frente a:

`no_bloquea_envio_manual`

Las dobles negaciones dificultan especialmente la interpretación de condiciones.

### 14.3. Prefijo `es_`

No se utilizará de forma obligatoria `es_` para todos los atributos booleanos.

Por ejemplo:

`activo`

será suficiente y preferible a:

`es_activo`

cuando no exista ambigüedad.

Podrá utilizarse una expresión verbal cuando represente mejor el significado:

`requiere_documentacion`

`permite_modificacion`

`usa_auditoria`

### 14.4. Operaciones booleanas

Las operaciones booleanas utilizarán `camelCase`.

No se impondrá un prefijo técnico universal.

Se utilizará una formulación natural que permita interpretar la operación como una condición.

Ejemplos:

* `estaActivo()`
* `tieneDocumentacionCompleta()`
* `requiereExamen()`
* `permiteEnvioManual()`

### 14.5. Prefijos técnicos

Las operaciones booleanas no utilizarán el prefijo:

`p`

para identificar su naturaleza booleana.

Tampoco se impondrán automáticamente prefijos técnicos como:

* `is`;
* `has`;
* `can`;
* `get`;
* u otros equivalentes;

únicamente para señalar que el resultado de la operación es booleano.

La naturaleza booleana deberá expresarse mediante:

* el significado de la operación;
* una formulación natural en el lenguaje del dominio;
* y su tipo de retorno.

Por ejemplo, dentro del modelo UML se utilizará:

`estaActivo()`

frente a:

`isActivo()`

cuando la primera denominación represente correctamente el significado del dominio.

No se utilizará:

`pActivo()`

como mecanismo para identificar una operación o método booleano.

Podrán utilizarse formas como:

* `estaActivo()`;
* `tieneDocumentacionCompleta()`;
* `requiereExamen()`;
* `permiteEnvioManual()`;

cuando expresen correctamente la condición consultada.

Una norma tecnológica especializada podrá establecer transformaciones adicionales cuando exista y las convenciones del lenguaje correspondiente lo justifiquen, siempre que no altere la identidad conceptual de la operación UML.

### 14.6. Métodos de acceso

El modelo UML no deberá incorporar automáticamente métodos como:

* `getActivo()`
* `setActivo()`
* `isActivo()`

para cada atributo únicamente porque una implementación futura pueda necesitarlos.

Los métodos de acceso generados o requeridos por una tecnología deberán tratarse en el modelo técnico correspondiente.

Las operaciones mostradas en el modelo conceptual deberán representar preferentemente comportamiento significativo.

### 14.7. Opciones booleanas independientes

Cuando varias propiedades booleanas representen características que puedan coexistir de forma independiente, cada una deberá nombrarse desde el punto de vista de la condición que representa.

Por ejemplo:

* `permite_envio_automatico`
* `permite_envio_manual`
* `requiere_sincronizacion`
* `genera_notificacion`

La existencia de:

`permite_envio_automatico`

no deberá implicar nominalmente que:

`permite_envio_manual`

sea su valor contrario.

Ambas propiedades podrán representar condiciones independientes cuando así lo establezca el modelo.

Esta regla es aplicable a cualquier conjunto de propiedades booleanas y no define por sí misma que dichas propiedades pertenezcan al concepto funcional `Configuracion`.

Cuando una propiedad forme realmente parte de `Configuracion`, su existencia, significado, prioridad y comportamiento deberán proceder de las fuentes de dominio y reglas de negocio correspondientes.

`NOM-002` determinará únicamente su nomenclatura y representación UML.

### 14.8. Booleano frente a estado

No deberá utilizarse un booleano cuando el concepto pueda presentar más de dos estados funcionalmente diferentes.

Por ejemplo, si un elemento puede encontrarse:

* pendiente;
* aceptado;
* rechazado;
* cancelado;

no deberá representarse mediante:

`aceptado : Boolean`

si con ello se pierde información necesaria.

Deberá modelarse el concepto de estado mediante una estructura adecuada.

Cuando un concepto pueda presentar más de dos estados funcionalmente diferentes, un nombre booleano no deberá utilizarse para ocultar o reducir artificialmente esa información.

La estructura UML adecuada deberá proceder del modelo correspondiente.

`NOM-002` no determina si dicha estructura debe ser una enumeración, clase, `Tipo` u otro mecanismo.

### 14.9. Booleano frente a ausencia

El valor `false` no deberá utilizarse automáticamente para representar:

* desconocido;
* no informado;
* pendiente de determinar;
* no aplicable.

Cuando estas situaciones tengan significados diferentes deberá utilizarse un modelo capaz de representarlas explícitamente.

### 14.10. Coherencia entre atributo y operación

Cuando exista una operación relacionada directamente con una propiedad booleana deberá mantenerse coherencia semántica entre ambas.

Por ejemplo:

Atributo:

`activo`

Operación:

`estaActivo()`

o:

Atributo:

`requiere_documentacion`

Operación:

`requiereDocumentacion()`

No obstante, no será obligatorio crear una operación para cada atributo booleano.

La existencia de la operación dependerá del comportamiento que realmente necesite representar el modelo.

### 14.11. La nomenclatura no determina la estructura booleana

Las reglas de este apartado se aplicarán una vez que el modelo haya determinado que una propiedad u operación tiene naturaleza booleana.

`NOM-002` no deberá utilizarse para convertir automáticamente en booleano un concepto que funcionalmente necesite representar:

* múltiples estados;
* ausencia de información;
* valores desconocidos;
* situaciones no aplicables;
* vigencia temporal;
* prioridades;
* o cualquier otra semántica más amplia que verdadero o falso.

La elección del modelo deberá preceder a la aplicación de la convención nominal.

---

## 15. Asociaciones

Las asociaciones UML representan relaciones estructurales entre clasificadores.

Su utilización deberá expresar una relación significativa entre los conceptos representados y no únicamente una conveniencia de implementación.

Las asociaciones deberán permitir comprender:

* qué elementos se relacionan;
* cuál es el significado de la relación;
* qué multiplicidad existe;
* qué navegabilidad resulta relevante;
* y, cuando corresponda, qué papel desempeña cada extremo.

### 15.1. Nombres de asociación

Una asociación podrá disponer de nombre cuando este aporte información útil para comprender la relación.

El nombre deberá expresar el significado de la asociación de forma breve y clara.

Se utilizará preferentemente una expresión verbal o relacional.

Ejemplos:

* `pertenece a`
* `imparte`
* `realiza`
* `gestiona`
* `dispone de`
* `se celebra en`

El nombre de la asociación se utilizará como texto conceptual y podrá mantener espacios y caracteres propios del idioma.

No deberá confundirse con el nombre técnico de los roles de sus extremos.

### 15.2. Asociaciones sin nombre

No será obligatorio asignar nombre a todas las asociaciones.

Cuando:

* las clases;
* los roles;
* las multiplicidades;
* y el contexto del diagrama;

permitan comprender claramente la relación, podrá mantenerse la asociación sin nombre.

Se evitará añadir nombres redundantes que únicamente repitan los nombres de las clases relacionadas.

### 15.3. Dirección de lectura

Cuando el nombre de una asociación pueda interpretarse en una dirección concreta deberá comprobarse que su lectura sea inequívoca.

Por ejemplo:

`Instructor — imparte → Acta`

deberá poder interpretarse correctamente desde el origen indicado.

Cuando la representación gráfica pueda provocar ambigüedad podrá utilizarse la dirección de lectura disponible en UML o una disposición visual que haga evidente la interpretación.

### 15.4. Asociación y atributo

Cuando el modelo determine que una relación entre conceptos debe representarse mediante una asociación UML, esta no deberá sustituirse únicamente por un atributo con el objetivo de simplificar el diagrama o anticipar una implementación futura.

Por ejemplo, si el diseño establece una asociación entre:

`Acta`

e:

`Instructor`

la información propia de dicha relación deberá mantenerse mediante los mecanismos UML correspondientes cuando resulte necesario expresar:

* multiplicidad;
* navegabilidad;
* roles;
* restricciones;
* o significado estructural.

No deberá sustituirse automáticamente la asociación por:

`instructor_id`

como mecanismo destinado a anticipar una futura clave foránea.

La elección entre atributo, asociación u otra construcción UML deberá proceder del significado y del diseño del modelo.

`NOM-002` establece cómo deben nombrarse dichos elementos una vez determinada su naturaleza.

### 15.5. Asociación y implementación

La existencia de una asociación no determina automáticamente cómo deberá implementarse.

Una asociación podrá transformarse posteriormente mediante:

* referencia directa;
* colección;
* clave foránea;
* tabla intermedia;
* clase de asociación;
* servicio;
* o cualquier otro mecanismo adecuado.

La estrategia de implementación deberá determinarse en el diseño tecnológico o de persistencia correspondiente.

La existencia de una asociación UML no deberá utilizarse por sí sola para deducir una clave foránea, tabla intermedia, colección, propiedad de código u otra estructura técnica concreta.

### 15.6. Asociaciones redundantes

No deberán añadirse asociaciones que puedan derivarse claramente de otras relaciones salvo que aporten información necesaria al modelo.

Una asociación redundante puede:

* dificultar la lectura;
* introducir inconsistencias;
* duplicar semántica;
* o provocar contradicciones entre multiplicidades.

Cuando una relación pueda obtenerse mediante un recorrido pero tenga un significado funcional propio, podrá representarse si existe una razón suficientemente clara.

### 15.7. Asociaciones reflexivas

Una clase podrá participar en una asociación consigo misma cuando dicha relación forme parte del modelo definido por el dominio o diseño correspondiente.

En las asociaciones autorreferenciadas los nombres de rol resultarán especialmente importantes para diferenciar el significado de cada extremo.

Por ejemplo, cuando la clase:

`Tipo`

represente la estructura jerárquica establecida por el dominio, una asociación autorreferenciada podrá disponer de roles como:

* `tipo_padre`;
* `tipos_hijos`.

`NOM-002` establece cómo deben nombrarse y representar nominalmente dichos extremos.

La existencia, cardinalidades y reglas de la jerarquía de `Tipo` deberán proceder de las fuentes de dominio correspondientes y no de esta norma de nomenclatura.

### 15.8. Relaciones temporales o contextuales

La nomenclatura de una asociación estructural no deberá utilizarse para convertir artificialmente en relación permanente una interacción que el modelo considere únicamente temporal o contextual.

Cuando una relación exista exclusivamente:

* durante una operación;
* dentro de un proceso;
* en un caso de uso;
* durante una interacción;
* o como dependencia temporal;

la construcción UML adecuada deberá determinarse en el modelo correspondiente.

Podrán resultar aplicables, según el diseño:

* dependencias;
* parámetros;
* interacciones;
* clases intermedias;
* asociaciones;
* u otros mecanismos UML.

`NOM-002` no determina cuál debe elegirse; establece las convenciones nominales aplicables una vez tomada esa decisión.

---

## 16. Extremos y roles de asociación

Cada extremo de una asociación podrá disponer de un nombre de rol cuando este permita expresar cómo participa una clase en la relación.

Los roles deberán considerarse especialmente cuando:

* exista más de una relación entre las mismas clases;
* una asociación sea autorreferenciada;
* el significado del extremo no sea evidente;
* o la navegación necesite una denominación explícita.

### 16.1. Nombre de rol

Los nombres técnicos de rol controlados por el proyecto utilizarán:

**`snake_case`**

Ejemplos:

* `empresa`
* `instructor`
* `acta`
* `direccion`
* `tipo_padre`
* `tipos_hijos`

La convención se mantiene próxima a la utilizada por los atributos debido a que un rol representa una propiedad estructural del clasificador.

### 16.2. Singular y plural

El nombre del rol deberá reflejar la multiplicidad conceptual.

Cuando el extremo represente como máximo una instancia se utilizará normalmente singular:

* `empresa`
* `instructor`
* `acta`

Cuando pueda representar múltiples instancias podrá utilizarse plural:

* `acta`
* `instructores`
* `direcciones`
* `tipos_hijos`

El plural ayuda a interpretar el rol, pero no sustituye la multiplicidad UML.

### 16.3. Rol y nombre de clase

El rol no tendrá que coincidir necesariamente con el nombre de la clase asociada.

Por ejemplo, una asociación autorreferenciada de `Tipo` podrá utilizar:

* `tipo_padre`
* `tipos_hijos`

aunque ambos extremos correspondan a la clase:

`Tipo`

El rol deberá expresar el significado del extremo dentro de esa asociación.

La denominación de los roles no deberá utilizarse para introducir clases auxiliares como `Grupo` o `Subgrupo` cuando dichas clases no formen parte del modelo.

Un rol expresa la función de un extremo de asociación y no constituye por sí mismo un clasificador independiente.

### 16.4. Relaciones múltiples entre las mismas clases

Cuando existan varias asociaciones entre las mismas clases deberán utilizarse roles suficientemente diferenciados.

Por ejemplo, si una entidad se relaciona con dos personas que cumplen funciones diferentes, los roles deberán expresar dicha función y no utilizar simplemente:

`persona`

en ambos extremos.

### 16.5. Navegabilidad

La navegabilidad representa si desde un extremo resulta conceptualmente relevante conocer o acceder al otro extremo.

No deberá establecerse automáticamente de forma bidireccional en todas las asociaciones.

La decisión deberá considerar:

* responsabilidad;
* conocimiento necesario;
* sentido de navegación;
* claridad del modelo;
* y futura mantenibilidad.

La navegabilidad UML no deberá interpretarse automáticamente como una propiedad física o método que deba existir en la implementación.

`NOM-002` no determina qué asociaciones concretas deberán ser navegables.

La presente norma establece únicamente que, cuando la navegabilidad forme parte del modelo, su representación y los nombres de rol asociados deberán mantenerse coherentes con el significado de la relación.

La navegabilidad no deberá utilizarse para anticipar automáticamente:

* una propiedad de una clase;
* una colección;
* una clave foránea;
* un método de acceso;
* ni una dirección física de dependencia.

### 16.6. Ausencia de navegabilidad explícita

Cuando la navegabilidad no resulte relevante para el nivel de abstracción del diagrama podrá no mostrarse explícitamente.

La ausencia de una flecha no deberá utilizarse para deducir automáticamente una implementación concreta.

El nivel de detalle mostrado deberá adaptarse al objetivo del diagrama.

### 16.7. Roles y código generado

Cuando Visual Paradigm o una herramienta futura utilice los nombres de rol para generar propiedades o código, deberá comprobarse que:

* el nombre sigue siendo correcto conceptualmente;
* cumple la convención del modelo;
* y la transformación hacia la tecnología destino se realiza correctamente.

No deberá modificarse un rol conceptual únicamente para obtener un nombre concreto en una tecnología cuando exista otra forma adecuada de configurar la transformación.

---

## 17. Multiplicidades

Las multiplicidades UML representan cuántas instancias pueden participar en una relación o propiedad.

Cuando una multiplicidad represente una cardinalidad conceptual del dominio, deberá derivarse de las fuentes de dominio correspondientes, especialmente de `DOM-003`.

Cuando pertenezca a un modelo de diseño más específico, deberá proceder de la decisión de diseño correspondiente.

`NOM-002` establece cómo deberán expresarse y mantenerse de forma coherente las multiplicidades en UML, pero no deberá inventar ni modificar cardinalidades funcionales para facilitar una implementación.

No deberán asignarse multiplicidades definitivas por intuición técnica cuando todavía no se conozca la regla correspondiente.

Cuando `DOM-003` mantenga una relación en su inventario consolidado con una multiplicidad conceptualmente cerrada, dicha multiplicidad deberá utilizarse como base para su representación UML mientras no exista una modificación posterior en la fuente responsable.

La documentación histórica de relaciones podrá utilizarse como apoyo para:

* detectar relaciones anteriormente modeladas;
* recuperar multiplicidades;
* identificar roles;
* localizar posibles clases asociativas;
* y comprender decisiones de diseño anteriores.

No obstante, una multiplicidad, asociación o restricción procedente únicamente de documentación histórica no deberá trasladarse automáticamente al modelo UML cuando:

* contradiga `DOM-003`;
* corresponda a una estructura sustituida;
* mezcle decisiones conceptuales con decisiones de persistencia;
* o no haya sido todavía validada por la documentación vigente.

En particular, las indicaciones históricas sobre:

* claves foráneas;
* reglas de borrado;
* índices;
* constraints;
* relaciones Eloquent;
* o estructuras físicas equivalentes;

no deberán utilizarse para modificar la multiplicidad conceptual UML.

Estas decisiones deberán mantenerse separadas y resolverse posteriormente en el diseño de datos y persistencia correspondiente.

### 17.1. Representación

Se utilizará la notación UML habitual.

Entre las multiplicidades más frecuentes se encuentran:

| Multiplicidad | Significado                    |
|---------------|--------------------------------|
| `1`           | Exactamente una instancia      |
| `0..1`        | Ninguna o una instancia        |
| `*`           | Cualquier número de instancias |
| `0..*`        | Ninguna o múltiples instancias |
| `1..*`        | Una o múltiples instancias     |
| `n`           | Exactamente `n` instancias     |
| `n..m`        | Entre `n` y `m` instancias     |

Cuando `*` y `0..*` resulten semánticamente equivalentes dentro del contexto, se elegirá una forma y se utilizará consistentemente.

Como criterio general del proyecto se preferirá:

`0..*`

cuando se quiera hacer explícito que la ausencia de elementos está permitida.

### 17.2. Multiplicidad mínima

La multiplicidad mínima expresará la obligatoriedad de participación.

Por ejemplo:

`0..1`

indica que la relación es opcional.

`1`

indica que debe existir exactamente una instancia relacionada.

`1..*`

indica que debe existir al menos una.

La multiplicidad mínima deberá derivarse de la fuente funcional, de dominio o de diseño responsable de establecer dicha obligatoriedad.

### 17.3. Multiplicidad máxima

La multiplicidad máxima indicará el número máximo permitido de instancias.

Cuando no exista un máximo funcional conocido podrá utilizarse:

`*`

No deberá establecerse un máximo arbitrario únicamente porque una implementación actual tenga una limitación técnica.

Cuando el máximo dependa de una regla variable, contextual o externa, deberá documentarse en la fuente responsable en lugar de incorporarse como multiplicidad estructural fija si esta no resulta realmente constante.

Por ejemplo, un máximo podrá depender de:

* una regla de negocio;
* normativa;
* un valor administrable;
* un contexto funcional;
* una categoría;
* un organismo externo;
* o cualquier otra condición variable.

### 17.4. Multiplicidad y obligatoriedad

La obligatoriedad conceptual no deberá confundirse automáticamente con:

* `NOT NULL`;
* validación de formulario;
* campo obligatorio de interfaz;
* o cualquier otra implementación concreta.

Por ejemplo, una representación hipotética:

`ClaseA 1 — ClaseB 0..*`

expresa una determinada cardinalidad UML, pero no determina por sí misma cómo deberá garantizarse posteriormente en base de datos o código.

La implementación física deberá decidir posteriormente cómo garantizar dicha regla.

### 17.5. Multiplicidad y ciclo de vida

Una multiplicidad deberá representar el estado válido del modelo, pero deberá analizarse también el ciclo de creación de los objetos.

Puede ocurrir que una relación obligatoria:

`1`

no pueda establecerse hasta una fase posterior de un proceso.

En ese caso deberá distinguirse entre:

* restricción del estado final válido;
* estado temporal durante construcción;
* y reglas de proceso.

No deberá modificarse una multiplicidad únicamente para facilitar una implementación transitoria si funcionalmente la relación final es obligatoria.

La posible diferencia entre estado transitorio y estado válido definitivo deberá documentarse en las fuentes funcionales o de proceso correspondientes.

`NOM-002` no deberá reducir una cardinalidad únicamente para acomodar estados temporales de creación.

### 17.6. Multiplicidades dependientes del contexto

Cuando el número efectivo permitido de elementos dependa de una regla contextual o variable, no deberá codificarse como una multiplicidad UML rígida salvo que dicha multiplicidad represente realmente un límite estructural constante.

Por ejemplo, un número máximo permitido podrá depender de:

* una regla de negocio;
* normativa;
* una categoría;
* una convocatoria;
* un ámbito organizativo;
* un valor administrable;
* o cualquier otra condición contextual.

En estos casos, la multiplicidad estructural podrá continuar siendo, por ejemplo:

`0..*`

mientras otra regla determina el máximo permitido en cada contexto.

Esta situación no implica automáticamente que la regla variable forme parte del concepto funcional `Configuracion`.

### 17.7. Multiplicidades todavía no determinadas

Cuando una multiplicidad todavía no haya sido establecida por la fuente responsable, no deberá asignarse una cardinalidad definitiva por conveniencia.

La situación deberá:

* quedar identificada como cuestión abierta;
* documentarse en el lugar correspondiente;
* o representarse provisionalmente de forma inequívoca cuando sea necesario continuar el trabajo.

Una multiplicidad provisional no deberá considerarse consolidada hasta que exista una regla o decisión que la justifique.

El objetivo será evitar que una suposición temporal se convierta accidentalmente en una restricción del modelo.

---

## 18. Generalización y especialización

Cuando el modelo determine que varios clasificadores participan en una relación UML de generalización y especialización, sus nombres deberán seguir las convenciones establecidas en este apartado.

La generalización expresa que los clasificadores especializados son también instancias válidas del concepto general.

`NOM-002` no determina por sí misma qué conceptos deben formar una jerarquía de herencia.

La existencia y significado de dicha jerarquía deberán proceder del dominio o diseño correspondiente.

### 18.1. Superclases

Las superclases utilizarán las mismas reglas de nomenclatura que el resto de clases.

No incorporarán prefijos o sufijos destinados únicamente a indicar su posición jerárquica.

Por ejemplo:

`Persona`

será preferible a:

* `PersonaPadre`
* `SuperPersona`
* `PersonaBase`

cuando el concepto general sea realmente `Persona`.

### 18.2. Subclases

Las subclases deberán utilizar nombres que representen claramente la especialización.

Por ejemplo:

`Persona`

podrá especializarse en:

* `Alumno`
* `Instructor`

cuando estos conceptos cumplan realmente una relación de especialización.

Este ejemplo refleja una relación definida por el modelo de dominio y no deriva de la convención nominal establecida por `NOM-002`.

No será necesario incorporar el nombre de la superclase:

* `PersonaAlumno`
* `PersonaInstructor`

si `Alumno` e `Instructor` ya son términos inequívocos.

### 18.3. Sustituibilidad semántica

La utilización de herencia deberá basarse en una relación conceptual equivalente a:

**una instancia de la subclase es también una instancia válida de la superclase.**

No deberá utilizarse herencia únicamente para:

* reutilizar atributos;
* evitar duplicación;
* compartir identificadores;
* facilitar generación de código;
* o reproducir una estructura de tablas.

Cuando únicamente exista reutilización técnica deberá estudiarse otro mecanismo.

### 18.4. Atributos comunes

Los atributos deberán situarse en la superclase cuando representen características realmente comunes a todas las especializaciones.

No deberán desplazarse a una superclase únicamente porque aparezcan actualmente repetidos si no representan la misma semántica.

### 18.5. Operaciones comunes

Las operaciones podrán definirse en la superclase cuando representen comportamiento común.

Cuando una operación tenga significados distintos en cada subclase deberá analizarse si:

* pertenece realmente a la superclase;
* necesita especialización;
* debe ser abstracta;
* o corresponde a otro elemento.

Estos criterios ayudan a evitar que una convención de nomenclatura o una comodidad técnica provoquen una jerarquía artificial.

La decisión final sobre qué responsabilidades pertenecen a la superclase o a las especializaciones corresponde al modelo conceptual y de diseño, no a `NOM-002`.

### 18.6. Jerarquías profundas

Se evitarán jerarquías de herencia excesivamente profundas.

Cada nivel deberá aportar una diferenciación conceptual clara.

Cuando una jerarquía se utilice principalmente como mecanismo de organización o reutilización técnica, deberá revisarse si corresponde emplear otra construcción del modelo, como:

* paquetes;
* asociaciones;
* composición;
* interfaces;
* delegación;
* u otros mecanismos adecuados.

La existencia de la clase `Tipo` no deberá utilizarse como alternativa genérica a cualquier jerarquía de herencia.

### 18.7. Generalización y persistencia

La existencia de una jerarquía UML no determina la estrategia futura de persistencia.

No deberá decidirse en `NOM-002` si una jerarquía se implementará mediante:

* una tabla;
* varias tablas;
* discriminadores;
* composición;
* u otra estrategia.

Estas decisiones corresponderán al diseño de persistencia.

### 18.8. Generalización múltiple

Cuando el modelo permita o necesite una generalización múltiple deberá evaluarse especialmente:

* claridad conceptual;
* ambigüedad;
* compatibilidad con futuras tecnologías;
* y necesidad real.

No deberá introducirse únicamente porque UML permita representarla.

La decisión deberá priorizar la claridad del modelo y la futura mantenibilidad.

`NOM-002` no establece si una jerarquía concreta puede o debe utilizar generalización múltiple.

Cuando exista, las clases implicadas continuarán utilizando las mismas convenciones nominales que cualquier otro clasificador.

---

## 19. Agregación y composición

Cuando el modelo utilice relaciones UML de agregación o composición, sus nombres, roles y multiplicidades deberán seguir las mismas convenciones generales establecidas para las asociaciones.

La elección entre:

* asociación ordinaria;
* agregación;
* composición;
* u otra construcción;

deberá proceder de la semántica y del diseño del modelo.

`NOM-002` no deberá utilizar la nomenclatura como criterio para decidir qué tipo de relación corresponde.

### 19.1. Asociación ordinaria como opción por defecto

Cuando una relación no requiera expresar explícitamente una relación estructural de todo-parte, se utilizará una asociación ordinaria.

No deberá utilizarse agregación o composición únicamente porque una clase:

* contenga una referencia;
* tenga una colección;
* o esté relacionada con otra.

### 19.2. Agregación

La agregación podrá utilizarse cuando exista una relación conceptual de todo-parte y la parte pueda existir independientemente del todo.

Su utilización deberá aportar información semántica real respecto de una asociación ordinaria.

Cuando la distinción no resulte suficientemente clara deberá preferirse una asociación simple antes que introducir una agregación ambigua.

### 19.3. Composición

La composición se utilizará cuando exista una relación fuerte de propiedad y ciclo de vida entre el todo y la parte.

Deberá analizarse si:

* la parte pertenece como máximo a un compuesto;
* su existencia está conceptualmente ligada al compuesto;
* y la eliminación del todo implica conceptualmente la desaparición de la parte como elemento independiente.

La decisión deberá derivarse del dominio, no de la futura configuración de una clave foránea.

### 19.4. Composición y eliminación

La composición UML expresa una relación semántica de ciclo de vida.

No deberá interpretarse automáticamente como:

`ON DELETE CASCADE`

ni como una regla específica de base de datos.

La implementación podrá utilizar mecanismos distintos para garantizar el comportamiento correspondiente.

La representación UML de composición no deberá utilizarse para anticipar una política física de borrado.

Dicha política deberá establecerse posteriormente en el diseño de persistencia.

### 19.5. Nomenclatura

Las agregaciones y composiciones seguirán las mismas reglas de:

* nombre de asociación;
* nombres de rol;
* y multiplicidades;

definidas en los apartados anteriores.

No tendrán convenciones adicionales de nombre destinadas a indicar que son agregaciones o composiciones.

### 19.6. Parte reutilizable

Cuando una misma instancia pueda formar parte simultáneamente de varios elementos independientes deberá comprobarse cuidadosamente si la composición resulta semánticamente correcta.

Una parte compartida entre varios propietarios suele indicar que:

* no existe composición;
* existe agregación;
* o simplemente existe una asociación ordinaria.

### 19.7. Relaciones con futura persistencia polimórfica

La posible utilización futura de una estrategia polimórfica de persistencia no determinará por sí misma la construcción que deba utilizarse en el modelo UML.

Por ejemplo, un concepto reutilizable como:

`Direccion`

podrá relacionarse con diferentes clases del dominio si así lo establece el modelo.

La representación UML deberá expresar correctamente:

* qué conceptos se relacionan;
* el significado funcional de cada relación;
* los roles de sus extremos;
* las multiplicidades;
* la propiedad o independencia conceptual;
* y, cuando corresponda, el ciclo de vida.

No deberán introducirse automáticamente en el modelo conceptual atributos técnicos como:

* `entidad_type`;
* `entidad_id`;

únicamente porque una futura implementación de persistencia pueda utilizar una relación polimórfica.

Estos atributos podrán aparecer en un modelo de diseño suficientemente próximo a persistencia cuando resulte necesario representar expresamente dicha estrategia técnica.

La decisión sobre:

* columnas polimórficas;
* índices polimórficos;
* integridad referencial;
* claves foráneas convencionales;
* discriminadores;
* y mecanismos de resolución de la referencia;

corresponderá al diseño de datos y a `NOM-003`.

Por tanto:

**relación conceptual UML ≠ mecanismo polimórfico de persistencia**.

`NOM-002` deberá representar la semántica del modelo sin introducir artificialmente la estructura física prevista para la base de datos.

---

## 20. Clases de asociación

Cuando el modelo determine que una relación debe representarse mediante una clase de asociación UML, dicha clase y los elementos asociados deberán seguir las convenciones establecidas en este apartado.

Una clase de asociación permite representar una relación como un elemento que dispone de características adicionales propias.

`NOM-002` establece cómo deberán nombrarse las clases de asociación cuando existan, pero no determina por sí misma cuándo una relación debe convertirse en clase de asociación ni cuándo resulta preferible utilizar una clase ordinaria.

### 20.1. Información propia de la relación

La utilización de una clase de asociación deberá proceder del significado y del diseño del modelo.

Entre otros aspectos, una relación podrá necesitar representar información propia como:

* atributos;
* operaciones;
* restricciones;
* estado;
* fechas;
* cantidades;
* roles adicionales;
* u otros datos que pertenezcan a la propia relación y no a sus extremos por separado.

La existencia de dicha información no implica automáticamente que la solución correcta sea una clase de asociación.

El modelo deberá determinar si corresponde utilizar:

* una clase de asociación;
* una clase ordinaria;
* una asociación simple;
* u otra construcción UML.

`NOM-002` aplicará posteriormente las convenciones nominales correspondientes.

### 20.2. Nombre

Las clases de asociación utilizarán las mismas reglas generales de nomenclatura establecidas para las clases:

**`PascalCase`**

El nombre deberá representar la relación como un concepto propio cuando exista una denominación suficientemente precisa.

Se preferirá utilizar el término canónico del dominio cuando la relación disponga de uno.

Por ejemplo, una denominación conceptual:

`Participacion`

podrá resultar adecuada si dicho término representa realmente la relación modelada.

No deberán utilizarse automáticamente nombres obtenidos por simple concatenación de los extremos, como:

* `ClaseAClaseB`;
* `EntidadXEntidadY`;

cuando exista una denominación conceptual más precisa.

La nomenclatura no deberá utilizarse para crear artificialmente un nuevo concepto del dominio únicamente porque exista una relación entre dos clases.

### 20.3. Clase de asociación frente a clase ordinaria

Cuando la relación tenga suficiente identidad propia podrá resultar más adecuado modelarla directamente como una clase ordinaria relacionada con los demás conceptos.

La elección entre:

* clase de asociación;
* y clase ordinaria;

deberá basarse en la semántica y en la claridad del modelo.

No deberá utilizarse una clase de asociación únicamente porque posteriormente pueda existir una tabla intermedia.

`NOM-002` no establece cuál de ambas construcciones debe utilizarse en un caso concreto.

Una vez tomada la decisión de diseño, la clase resultante seguirá las mismas convenciones nominales generales aplicables a las clases UML.

### 20.4. Relación muchos a muchos

Una multiplicidad muchos a muchos no obliga por sí sola a crear una clase de asociación en UML.

La clase de asociación deberá existir cuando la relación tenga significado o información propios.

La transformación posterior hacia una tabla intermedia pertenece al modelo relacional y será responsabilidad de `NOM-003`.

Del mismo modo, la existencia futura de una tabla asociativa no deberá utilizarse retroactivamente para justificar una clase de asociación UML si la relación no posee significado conceptual propio.

---

### 21.1. Dependencias

Cuando el modelo represente mediante una dependencia UML una relación no estructural entre elementos, dicha relación deberá mantenerse suficientemente clara y limitada al objetivo del modelo.

Una dependencia podrá representar, según el diseño correspondiente, situaciones donde un elemento:

* utiliza temporalmente otro;
* recibe otro como parámetro;
* crea instancias;
* invoca comportamiento;
* depende de una definición;
* o necesita otro elemento sin mantener una asociación estructural permanente.

La elección entre dependencia, asociación u otra relación UML deberá proceder del diseño.

`NOM-002` no determina dicha elección, sino las convenciones nominales y de representación aplicables cuando la dependencia forme parte del modelo.

No deberán representarse en un mismo diagrama todas las dependencias técnicas posibles si no aportan información relevante para su objetivo.

### 21.2. Nombre de dependencias

Las dependencias podrán mantenerse sin nombre cuando su significado resulte suficientemente claro.

Cuando sea necesario diferenciarlas podrá utilizarse:

* un estereotipo;
* una etiqueta;
* o una descripción adecuada.

No se establecerá una convención de nombre obligatoria para todas las dependencias.

### 21.3. Realizaciones

Cuando el modelo determine que un clasificador realiza el contrato definido por otro clasificador, especialmente una interfaz, podrá utilizarse la relación UML de realización correspondiente.

Por ejemplo, una clase:

`ImplementacionServicio`

podría realizar una interfaz:

`Servicio`

si esos nombres y dicha relación representaran correctamente el diseño.

Los nombres utilizados en este ejemplo tienen carácter exclusivamente ilustrativo.

### 21.4. Realización y nomenclatura

La relación de realización no deberá obligar a que la clase implementadora repita el nombre completo de la interfaz.

La nomenclatura de ambos elementos deberá representar sus propias responsabilidades.

No será obligatorio utilizar:

`InterfaceNameImpl`

como patrón.

### 21.5. Dependencia frente a asociación

Deberá utilizarse asociación cuando exista una relación estructural relevante entre instancias.

Se utilizará dependencia cuando la relación sea más débil o temporal.

La elección no deberá basarse únicamente en cómo un lenguaje de programación implemente finalmente las referencias.

La presente norma no decide qué relación concreta corresponde en cada caso.

Su objetivo es evitar que una diferencia de implementación o nomenclatura tecnológica determine artificialmente la elección de la relación UML.

---

## 22. Estereotipos

Los estereotipos permiten extender UML con vocabulario específico para representar características adicionales de los elementos del modelo.

Su utilización deberá mantenerse limitada a situaciones donde aporten significado relevante.

No deberán emplearse únicamente para decorar los diagramas o reproducir información que UML ya representa directamente.

### 22.1. Estereotipos UML estándar

Cuando UML disponga de un mecanismo estándar suficientemente adecuado deberá preferirse frente a la creación de un estereotipo propio equivalente.

La norma especializada deberá evitar redefinir conceptos ya disponibles en UML.

### 22.2. Estereotipos propios

Podrán crearse estereotipos propios cuando exista una necesidad recurrente de clasificar o caracterizar elementos que UML no represente directamente con suficiente precisión.

Antes de crear uno deberá comprobarse:

* que la característica sea relevante;
* que se utilice en más de un elemento o tenga valor suficiente;
* que no exista un elemento UML estándar equivalente;
* y que su significado pueda definirse claramente.

`NOM-002` establece la nomenclatura de los estereotipos propios cuando se decida utilizarlos.

La creación de un estereotipo concreto deberá justificarse por las necesidades del modelo y no únicamente por la disponibilidad de esta convención nominal.

### 22.3. Nomenclatura

Los estereotipos propios utilizarán:

**`PascalCase`**

cuando representen un concepto técnico identificable.

Ejemplos sintácticos:

* `Auditable`
* `Trazable`
* `Generado`

Estos ejemplos ilustran únicamente la forma nominal y no establecen estereotipos que deban existir necesariamente en el modelo.

Cuando un perfil UML, estándar o herramienta imponga una representación diferente, deberá conservarse la forma necesaria dentro de dicho contexto y documentarse la excepción respecto de la convención general del proyecto.

### 22.4. Nombres descriptivos

El nombre deberá describir la característica aportada.

Se evitarán estereotipos como:

* `Especial`
* `Otro`
* `Personalizado`
* `General`

cuando no expresen claramente su significado.

### 22.5. Estereotipo y nombre del elemento

No deberá incorporarse automáticamente el estereotipo al nombre del elemento.

Por ejemplo, si una clase:

`Servicio`

dispone de un estereotipo:

`<<Externo>>`

no deberá denominarse automáticamente:

`ServicioExterno`

si la palabra `Externo` únicamente repite la información aportada por el estereotipo.

El término podrá formar parte del nombre cuando pertenezca realmente al concepto representado.

### 22.6. Estereotipos tecnológicos

Los estereotipos específicos de:

* Laravel;
* Java;
* Android;
* persistencia;
* APIs;
* u otras tecnologías;

solo deberán utilizarse en modelos donde ese nivel tecnológico sea realmente relevante.

No deberán introducirse en el modelo conceptual únicamente para anticipar implementaciones futuras.

Su nomenclatura adicional corresponderá a la norma tecnológica aplicable cuando exista.

Mientras no exista dicha norma deberán seguirse las convenciones oficiales de la tecnología, los principios generales de `NOM-000` y las decisiones específicas del proyecto que resulten necesarias.

---

## 23. Valores etiquetados y metadatos

Los valores etiquetados y otros mecanismos de metadatos podrán utilizarse para complementar la información de los elementos del modelo sin incorporar datos auxiliares dentro de sus nombres.

### 23.1. Finalidad

Los valores etiquetados y otros mecanismos de metadatos podrán utilizarse para complementar la información de los elementos del modelo cuando dicha información no deba formar parte de su nombre ni disponga de una representación UML estándar más adecuada.

Podrán utilizarse, entre otros fines, para representar:

* trazabilidad;
* origen;
* estado interno del modelado;
* referencia normativa;
* identificador externo;
* observaciones técnicas;
* parámetros técnicos;
* restricciones complementarias;
* o información necesaria para automatización.

No deberán utilizarse como sustitución de:

* atributos del dominio;
* asociaciones;
* multiplicidades;
* estereotipos;
* restricciones UML;
* u otros elementos que dispongan de una representación semántica propia.

La posibilidad técnica de almacenar un dato como metadata no implica que dicho dato deba modelarse de esa forma.

### 23.2. Nomenclatura

Los nombres de metadatos controlados por el proyecto utilizarán preferentemente:

**`snake_case`**

Ejemplos:

* `origen_requisito`
* `codigo_externo`
* `referencia_normativa`
* `fecha_revision`

Los nombres deberán expresar la finalidad del metadato y no la herramienta utilizada para almacenarlo.

Por ejemplo, se evitarán nombres como:

* `vp_campo1`;
* `tag_aux`;
* `dato_extra`;

cuando pueda utilizarse una denominación semántica más precisa.

Esta convención facilita distinguir los metadatos de:

* clases;
* estereotipos;
* paquetes;
* y otros clasificadores.

### 23.3. Valores

Los valores deberán conservar el formato adecuado a su naturaleza.

Podrán contener:

* identificadores;
* texto;
* números;
* fechas;
* referencias;
* valores booleanos;
* o enumeraciones.

No deberá modificarse una referencia externa únicamente para adaptarla a la nomenclatura interna.

### 23.4. Uso para trazabilidad

Los metadatos podrán utilizarse para relacionar elementos UML con:

* requisitos;
* reglas de negocio;
* documentos;
* decisiones;
* normativa;
* sistemas externos;
* implementaciones, cuando existan.

Cuando exista un identificador documental estable, como `RF-*`, `RN-*`, `ADR-*` u otro identificador vigente, deberá preferirse dicho identificador frente a textos libres difíciles de mantener.

El uso de metadatos para trazabilidad no deberá convertir Visual Paradigm en la única fuente capaz de determinar la relación entre elementos.

La trazabilidad relevante deberá continuar siendo interpretable mediante las fuentes documentales y modelos responsables.

La trazabilidad no deberá depender exclusivamente del nombre del elemento.

### 23.5. Uso moderado

No deberán añadirse grandes cantidades de metadatos sin una finalidad concreta.

El modelo deberá continuar siendo comprensible y mantenible.

Cuando una información necesite una estructura compleja propia deberá estudiarse si corresponde documentarla mediante otro mecanismo.

Cuando una información pase a tener:

* significado funcional;
* estructura propia;
* relaciones;
* reglas;
* o responsabilidad documental independiente;

deberá revisarse si continúa siendo apropiado mantenerla únicamente como metadato.

---

## 24. Diagramas UML

Los diagramas UML se utilizarán como vistas del modelo destinadas a representar determinados aspectos estructurales o de comportamiento del sistema.

Un diagrama no deberá considerarse una copia independiente del modelo.

Los elementos representados deberán reutilizar, siempre que sea posible, los mismos elementos existentes en el modelo.

La aparición de un mismo elemento en varios diagramas no implicará la creación de elementos diferentes.

### 24.1. Diagramas estructurales

Los diagramas estructurales podrán utilizarse para representar la organización estática de los elementos del sistema.

Entre ellos podrán encontrarse:

* diagramas de clases;
* diagramas de paquetes;
* diagramas de componentes;
* diagramas de despliegue;
* diagramas de objetos;
* y otros diagramas estructurales que resulten necesarios.

Dentro del proyecto, los diagramas de clases tendrán especial relevancia para representar los modelos estructurales cuando resulte necesario documentar:

* clases;
* atributos;
* operaciones;
* asociaciones;
* roles;
* multiplicidades;
* generalizaciones;
* interfaces;
* realizaciones;
* agregaciones;
* composiciones;
* clases de asociación;
* restricciones;
* y otros elementos estructurales relevantes.

Esta relevancia no implica que todos estos elementos deban aparecer simultáneamente en un mismo diagrama.

### 24.2. Diagramas de comportamiento

Los diagramas de comportamiento podrán utilizarse para representar cómo actúa o evoluciona el sistema.

Podrán incluir, según las necesidades del proyecto:

* casos de uso;
* actividades;
* máquinas de estados;
* interacciones;
* secuencias;
* y otros diagramas de comportamiento.

Su utilización deberá responder a una necesidad concreta de análisis, diseño, documentación o comunicación.

No será obligatorio utilizar todos los tipos de diagramas disponibles en UML.

### 24.3. Diagramas necesarios

Se crearán únicamente los diagramas que aporten información útil para:

* comprender el sistema;
* analizar una responsabilidad;
* comunicar una relación;
* justificar una decisión;
* documentar un proceso;
* comprobar coherencia;
* o servir de referencia para fases posteriores.

No deberá perseguirse la creación de un número elevado de diagramas como objetivo en sí mismo.

La documentación deberá priorizar la utilidad y coherencia frente al volumen.

### 24.4. Diagramas generales

Podrán existir diagramas generales destinados a proporcionar una visión global de una parte del modelo.

Estos diagramas deberán limitar el nivel de detalle cuando sea necesario para conservar la legibilidad.

Por ejemplo, una vista general de un modelo estructural podrá mostrar:

* clases principales;
* relaciones relevantes;
* paquetes;
* generalizaciones;
* y multiplicidades esenciales;

sin necesidad de mostrar todos los atributos, operaciones, restricciones o metadatos disponibles.

La omisión visual de información no modificará el contenido del modelo ni las fuentes documentales responsables de definirlo.

### 24.5. Diagramas específicos

Cuando una zona del modelo requiera mayor detalle podrán crearse diagramas específicos destinados a representar un ámbito, responsabilidad, relación, proceso o conjunto de elementos determinado.

La creación de un diagrama específico deberá responder a una necesidad de comprensión o documentación y no implicará automáticamente la existencia de:

* un paquete equivalente;
* una familia documental;
* un módulo de implementación;
* un bounded context;
* ni otra división arquitectónica.

Los diagramas específicos deberán reutilizar los elementos existentes en el modelo.

No deberán crearse versiones duplicadas de una clase u otro elemento únicamente para mostrar diferentes niveles de detalle.

### 24.6. Diagramas auxiliares

Podrán crearse diagramas temporales o auxiliares durante el análisis o diseño para:

* estudiar alternativas;
* aislar una relación;
* revisar una jerarquía;
* comprobar multiplicidades;
* o resolver dudas de diseño.

Estos diagramas podrán eliminarse posteriormente si dejan de aportar valor.

No todos los diagramas utilizados durante el proceso de diseño deberán formar parte de la documentación consolidada.

### 24.7. Diagrama como vista

La información mostrada en un diagrama podrá ser únicamente una parte de la información disponible en el modelo.

Por ejemplo, una clase podrá disponer de:

* diez atributos;
* ocho operaciones;
* documentación;
* restricciones;

y un determinado diagrama mostrar únicamente:

* nombre;
* dos atributos;
* y sus relaciones.

Esto no modifica el elemento del modelo.

Únicamente modifica la vista utilizada para representarlo.

### 24.8. Duplicidad de elementos

Antes de crear un nuevo elemento en un diagrama deberá comprobarse si ya existe en el modelo.

Cuando exista deberá reutilizarse.

La duplicación accidental de elementos con el mismo nombre puede provocar:

* modelos incoherentes;
* atributos diferentes;
* relaciones contradictorias;
* documentación duplicada;
* y dificultades posteriores para generación o trazabilidad.

Esta comprobación será especialmente importante al trabajar con varios diagramas en Visual Paradigm.

### 24.9. Consistencia entre diagramas

Un mismo elemento deberá mantener su identidad y características independientemente del diagrama donde aparezca.

Por ejemplo, si:

`Alumno`

aparece en tres diagramas, deberá tratarse de la misma clase del modelo salvo que exista una razón explícita para representar conceptos distintos.

La distribución gráfica podrá variar.

La identidad conceptual no.

### 24.10. Nivel de detalle

Cada diagrama deberá mostrar únicamente el nivel de detalle necesario para su objetivo.

Podrá ocultarse información que dificulte la lectura cuando no sea relevante para la finalidad concreta.

El nivel de detalle deberá determinarse considerando:

* audiencia;
* objetivo;
* tamaño;
* número de elementos;
* densidad de relaciones;
* y tipo de análisis realizado.

### 24.11. Diagramas y documentación narrativa

Los diagramas no deberán sustituir completamente la documentación textual cuando esta sea necesaria para comprender:

* reglas;
* restricciones;
* excepciones;
* decisiones;
* significado;
* o contexto.

Del mismo modo, la documentación textual no deberá reproducir innecesariamente toda la información que puede interpretarse claramente mediante el modelo.

Ambos mecanismos deberán complementarse.

Cuando exista discrepancia entre un diagrama y una fuente documental responsable del significado funcional, la discrepancia deberá resolverse revisando ambas representaciones y atendiendo a la responsabilidad documental definida por `ARQ-000`.

La representación gráfica no adquirirá automáticamente prioridad únicamente por encontrarse implementada en Visual Paradigm.

---

## 25. Nombres de diagramas

Los diagramas deberán disponer de nombres suficientemente descriptivos para poder identificarlos dentro de Visual Paradigm y en cualquier documentación donde sean referenciados.

El nombre deberá expresar:

* tipo de contenido;
* ámbito;
* o finalidad principal;

sin depender únicamente de su posición dentro del proyecto.

### 25.1. Denominación descriptiva

Los nombres de los diagramas utilizarán lenguaje natural.

Se permitirá:

* espacios;
* acentos;
* `ñ`;
* y demás caracteres necesarios para una escritura correcta.

Ejemplos:

* `Modelo general del dominio`
* `Personas y roles`
* `Actas y titulaciones`
* `Proceso de matrícula`
* `Estados de una convocatoria`

Los ejemplos anteriores ilustran únicamente la forma de nombrar diagramas y no establecen los diagramas que deberán existir finalmente en el proyecto.

El nombre visible del diagrama está destinado principalmente a lectura humana y no se considerará un identificador técnico.

### 25.2. Uso de mayúsculas y minúsculas

Los nombres de diagramas seguirán escritura normal en español.

Se utilizará mayúscula inicial y minúsculas en el resto de palabras salvo:

* nombres propios;
* siglas;
* tecnologías;
* o reglas ortográficas aplicables.

Por ejemplo:

`Modelo general de formación`

y no:

`MODELO GENERAL DE FORMACIÓN`

### 25.3. Nombres genéricos

Se evitarán nombres como:

* `Diagrama1`
* `ClassDiagram1`
* `Nuevo diagrama`
* `General`
* `Prueba`
* `Final`
* `Definitivo`

en diagramas que deban mantenerse como parte del proyecto.

Los nombres temporales podrán utilizarse durante una exploración inicial, pero deberán corregirse antes de que el diagrama pase a formar parte estable del modelo.

### 25.4. Inclusión del tipo de diagrama

No será obligatorio incluir el tipo UML dentro del nombre cuando el contexto de Visual Paradigm ya lo muestre claramente.

Por ejemplo:

`Personas y roles`

podrá ser suficiente como nombre de un diagrama de clases.

Podrá utilizarse:

`Diagrama de clases — Personas y roles`

cuando:

* se exporte fuera de Visual Paradigm;
* exista riesgo de ambigüedad;
* o sea necesario identificar explícitamente su naturaleza.

### 25.5. Identificación del ámbito

Cuando existan varios diagramas con finalidades similares deberá incluirse suficiente contexto para diferenciarlos.

Por ejemplo:

* `Modelo general del dominio`
* `Personas y relaciones`
* `Formación y titulaciones`
* `Estados del proceso`

Estos ejemplos tienen carácter exclusivamente ilustrativo.

La nomenclatura deberá evitar que el lector necesite abrir cada diagrama para determinar su ámbito o finalidad principal.

### 25.6. Numeración

Los diagramas no utilizarán numeración como identificador principal salvo que exista una necesidad documental concreta.

No se utilizarán nombres como:

* `01 Personas`
* `02 Instructores`
* `03 Actas`

únicamente para controlar el orden mostrado en Visual Paradigm.

El orden de consulta deberá definirse mediante:

* documentación;
* estructura del modelo;
* paquetes;
* o índices.

### 25.7. Nombre técnico interno

Cuando Visual Paradigm, una integración, una automatización o cualquier otra herramienta necesite un identificador técnico diferente del nombre visible del diagrama, ambos conceptos deberán mantenerse diferenciados.

El nombre visible continuará orientado a lectura humana.

El identificador técnico, cuando resulte necesario, podrá someterse a una normalización específica adecuada al mecanismo que lo utilice.

No deberá modificarse el título legible del diagrama únicamente para satisfacer una restricción técnica interna.

Cuando dicho identificador técnico tenga relevancia para el proyecto, su convención deberá documentarse expresamente antes de utilizarse de forma sistemática.

### 25.8. Exportaciones

Cuando un diagrama se exporte como:

* imagen;
* PDF;
* SVG;
* u otro formato;

deberán distinguirse:

* el nombre visible del diagrama;
* el identificador técnico interno, si existe;
* y el nombre físico del archivo exportado.

El nombre físico del archivo deberá ajustarse a la norma responsable del tipo de artefacto correspondiente.

El título visible y el nombre físico del archivo no tienen por qué ser idénticos.

La exportación de un diagrama no convierte automáticamente el archivo resultante en un documento normativo independiente.

### 25.9. Nombres de diagramas y términos del dominio

Cuando el nombre de un diagrama haga referencia explícita a conceptos del dominio, deberá utilizar preferentemente los términos canónicos establecidos en `DOM-001`.

Al tratarse de un título destinado a lectura humana, dichos términos conservarán su ortografía natural.

Por ejemplo, un término que en una clase técnica pueda requerir normalización:

`Configuracion`

podrá aparecer en un título humano como:

`Configuración`

cuando el concepto correspondiente forme realmente parte del ámbito representado.

La normalización técnica de clases, atributos, operaciones u otros identificadores UML no deberá trasladarse a los títulos de los diagramas.

---

## 26. Elementos visuales y presentación

La presentación gráfica del modelo deberá favorecer la comprensión.

Las decisiones visuales no deberán modificar la semántica de los elementos UML.

El mismo elemento podrá representarse con diferentes niveles de detalle en distintos diagramas.

### 26.1. Información mostrada

Cada diagrama deberá mostrar únicamente la información necesaria para su finalidad.

En una clase podrán mostrarse u ocultarse, según el contexto:

* atributos;
* operaciones;
* tipos;
* visibilidad;
* valores por defecto;
* estereotipos;
* restricciones;
* documentación;
* y otros datos.

Ocultar información en un diagrama no elimina dicha información del modelo.

### 26.2. Nivel de detalle

Se evitarán diagramas donde la cantidad de información impida comprender:

* elementos;
* relaciones;
* jerarquías;
* multiplicidades;
* o responsabilidades.

Cuando un diagrama resulte excesivamente complejo deberá valorarse:

* reducir información visible;
* dividirlo en varias vistas;
* crear diagramas específicos;
* reorganizar paquetes;
* o revisar el propio modelo.

### 26.3. Colores

Los colores podrán utilizarse para mejorar la lectura, pero no deberán constituir el único mecanismo para transmitir significado.

El significado principal deberá continuar siendo interpretable mediante:

* notación UML;
* nombres;
* estereotipos;
* relaciones;
* etiquetas;
* o documentación.

Esto permite que el modelo continúe siendo comprensible:

* en impresiones monocromas;
* en exportaciones;
* con diferentes temas visuales;
* o para personas con dificultades de percepción cromática.

### 26.4. Convenciones cromáticas

No se establecerá inicialmente un sistema obligatorio de colores para cada tipo de elemento.

Podrán utilizarse colores cuando:

* ayuden a diferenciar áreas;
* permitan destacar elementos externos;
* señalen provisionalmente elementos que requieran revisión;
* o faciliten una revisión temporal.

Si una convención cromática pasa a utilizarse de forma estable deberá documentarse expresamente.

### 26.5. Distribución

La posición de los elementos deberá intentar favorecer una lectura natural.

Se procurará:

* minimizar cruces de líneas;
* mantener próximas las clases relacionadas;
* conservar espacio suficiente entre elementos;
* evitar asociaciones excesivamente largas;
* y permitir seguir las relaciones sin dificultad.

La distribución gráfica no forma parte del significado conceptual, pero afecta significativamente a la comprensión.

### 26.6. Dirección visual

Cuando exista una jerarquía de generalización se utilizará preferentemente una disposición visual consistente.

Por ejemplo, las superclases podrán situarse por encima de sus especializaciones cuando ello facilite la lectura.

Las relaciones de flujo o dependencia podrán disponerse de manera que exista un recorrido visual razonable.

No se impondrá una orientación rígida cuando perjudique la claridad.

### 26.7. Cruces de relaciones

Se intentará reducir los cruces innecesarios entre asociaciones.

Cuando existan muchos cruces deberá analizarse si:

* el diagrama contiene demasiados elementos;
* conviene crear una vista específica;
* puede reorganizarse la disposición;
* o el propio modelo presenta un acoplamiento excesivo.

### 26.8. Tamaño de los elementos

Las clases y otros elementos deberán disponer de tamaño suficiente para mostrar correctamente la información necesaria.

No se reducirán hasta el punto de:

* truncar nombres;
* ocultar multiplicidades;
* solapar relaciones;
* o dificultar la lectura.

### 26.9. Información repetida

No deberá repetirse información textual innecesaria dentro del diagrama cuando ya exista una notación UML suficientemente clara.

Por ejemplo, no será necesario escribir:

`hereda de`

junto a una generalización correctamente representada.

Las anotaciones se utilizarán cuando aporten información adicional que no pueda expresarse claramente mediante el propio modelo.

### 26.10. Notas

Las notas UML podrán utilizarse para:

* aclaraciones;
* restricciones;
* cuestiones abiertas;
* decisiones provisionales;
* referencias;
* o contexto.

Una nota UML no deberá utilizarse como ubicación definitiva de una regla de negocio, decisión arquitectónica, definición de dominio u otra información cuya responsabilidad corresponda a una fuente documental específica.

Cuando una cuestión abierta se resuelva, la nota deberá actualizarse, eliminarse o transformarse en la representación formal correspondiente.

No deberán utilizarse como sustitución de documentación formal cuando el contenido deba mantenerse fuera del diagrama.

Las notas temporales deberán revisarse antes de consolidar el modelo.

### 26.11. Información provisional

Durante el desarrollo podrán utilizarse elementos visuales destinados a señalar:

* dudas;
* cuestiones abiertas;
* alternativas;
* o revisiones necesarias.

Estas ayudas visuales no deberán confundirse con la semántica permanente del modelo.

Antes de consolidar un diagrama deberá eliminarse o formalizarse la información provisional correspondiente.

### 26.12. Presentación y herramienta

Las opciones de Visual Paradigm para:

* colores;
* compartimentos;
* visibilidad;
* estilos;
* tamaños;
* alineación;
* y distribución;

se utilizarán como mecanismos de presentación.

No deberán convertirse automáticamente en reglas conceptuales del proyecto.

### 26.13. Presentación y semántica

Ninguna decisión exclusivamente visual deberá utilizarse para introducir una diferencia semántica que no esté representada también mediante mecanismos explícitos del modelo o de la documentación correspondiente.

Por tanto, no deberá depender exclusivamente de:

* color;
* posición;
* tamaño;
* estilo de línea;
* agrupación visual;
* proximidad;
* u ocultación de compartimentos;

la interpretación de que dos elementos:

* pertenecen a categorías funcionales diferentes;
* tienen distinto estado;
* poseen diferente obligatoriedad;
* mantienen una relación especial;
* o están sujetos a reglas distintas.

Cuando una diferencia tenga significado permanente para el modelo deberá representarse mediante el mecanismo UML, metadato o fuente documental que corresponda.

La presentación gráfica deberá reforzar la semántica, no sustituirla.

---

## 27. Correspondencia con base de datos

El modelo UML y el modelo de base de datos representarán niveles diferentes del sistema.

Deberá mantenerse trazabilidad entre ambos cuando exista una correspondencia real, pero no se impondrá una equivalencia automática.

`NOM-002` gobierna los nombres UML.

`NOM-003` gobierna los nombres del modelo relacional y físico.

### 27.1. Clase y tabla

Una clase no implica automáticamente una tabla.

Una clase podrá:

* no persistirse;
* persistirse parcialmente;
* compartir almacenamiento con otras clases;
* derivarse de otras estructuras;
* representar comportamiento;
* o necesitar varias estructuras de persistencia.

Del mismo modo, una tabla podrá existir por necesidades técnicas sin representar directamente una clase del dominio.

La correspondencia deberá definirse durante el diseño de persistencia.

### 27.2. Transformación de nombre

Cuando exista una correspondencia directa entre una clase UML y una tabla, sus nombres podrán mantener una transformación previsible siempre que las convenciones de ambos ámbitos y el diseño de persistencia así lo permitan.

Por ejemplo, una clase hipotética:

`RegistroAcademico`

podría corresponder, si el diseño de datos determinara una representación directa mediante tabla, con el nombre establecido por `NOM-003` para dicha tabla.

La semejanza nominal entre ambos elementos facilitará la trazabilidad, pero no implicará:

* que toda clase necesite una tabla;
* que la tabla deba crearse por transformación automática;
* ni que `NOM-002` determine el nombre físico correspondiente.

`NOM-002` gobierna el nombre de la clase UML.

`NOM-003` gobierna el nombre de la tabla cuando esta exista.

El diseño de persistencia determina si existe realmente correspondencia entre ambas.

### 27.3. Atributo y columna

Un atributo UML no implica automáticamente una columna.

Un atributo podrá:

* derivarse;
* calcularse;
* componerse a partir de otros datos;
* no necesitar persistencia;
* o transformarse en varias columnas.

Una columna también podrá existir por necesidades técnicas sin disponer de un atributo conceptual equivalente.

### 27.4. Transformación de atributo

Cuando exista una correspondencia directa entre un atributo UML y una columna, la utilización de `snake_case` en ambos ámbitos podrá facilitar una relación nominal reconocible.

Esta coincidencia responde a que `NOM-002` establece `snake_case` para los atributos UML y `NOM-003` establece la convención correspondiente para las columnas del modelo de datos.

No deberá interpretarse como identidad entre ambos elementos.

El atributo pertenece al modelo UML.

La columna pertenece al modelo de persistencia.

La correspondencia deberá establecerse mediante el diseño de datos y no únicamente por semejanza textual.

### 27.5. Identificadores

La existencia de un atributo:

`id`

en una clase no determina automáticamente:

* tipo de clave;
* estrategia de generación;
* nombre de constraint;
* tamaño;
* autoincremento;
* UUID;
* ni cualquier otra propiedad física.

Estas decisiones corresponderán al modelo de base de datos.

### 27.6. Asociaciones y claves foráneas

Una asociación UML no deberá transformarse automáticamente en un atributo terminado en `_id` dentro del modelo conceptual.

Por ejemplo, una asociación entre:

`Acta`

y:

`Empresa`

podrá dar lugar posteriormente a una columna:

`empresa_id`

si el diseño relacional así lo determina.

La existencia, ubicación, nulabilidad y constraint de dicha columna corresponderán al diseño de persistencia y a `NOM-003`.

En el modelo conceptual deberá mantenerse la semántica de la relación mediante los elementos UML adecuados.

En modelos de diseño próximos a persistencia podrán mostrarse adicionalmente elementos técnicos cuando resulten necesarios, evitando duplicaciones o contradicciones con la asociación conceptual.

### 27.7. Relaciones muchos a muchos

Una asociación muchos a muchos podrá necesitar posteriormente:

* tabla intermedia;
* entidad asociativa;
* atributos propios;
* restricciones;
* o cualquier otra solución relacional.

La existencia de una tabla intermedia técnica no obliga a crear una clase equivalente en UML si no representa un concepto real.

### 27.8. Herencia y persistencia

Una jerarquía UML no determinará automáticamente la estrategia de persistencia.

Deberán estudiarse posteriormente alternativas como:

* tabla única;
* tablas por jerarquía;
* tablas por clase;
* discriminadores;
* relaciones;
* u otras estrategias.

La elección deberá realizarse en el diseño de persistencia y no mediante nomenclatura UML.

### 27.9. Agregación y composición

Una agregación o composición tampoco determinará directamente:

* clave foránea;
* `CASCADE`;
* nulabilidad;
* restricción de eliminación;
* o cualquier otra implementación relacional.

La semántica UML deberá transformarse después en las restricciones físicas necesarias.

### 27.10. Relaciones con persistencia polimórfica

Una relación conceptual que posteriormente se implemente mediante una referencia polimórfica deberá modelarse en UML atendiendo primero a su significado y no a la estructura física prevista para la base de datos.

En el modelo de persistencia podrán utilizarse pares técnicos como:

* `entidad_type`;
* `entidad_id`;

o equivalentes más específicos cuando así lo establezca `NOM-003`.

Estos campos constituyen conjuntamente una referencia polimórfica y pertenecen al modelo de persistencia.

No deberán utilizarse en el modelo conceptual para sustituir el análisis de:

* qué conceptos pueden relacionarse;
* qué significado tiene la relación;
* qué roles intervienen;
* cuáles son sus multiplicidades;
* qué reglas controlan el ciclo de vida;
* ni qué restricciones funcionales existen.

En particular, una columna como:

`entidad_id`

no deberá considerarse por sí sola una clave foránea convencional cuando pueda contener identificadores pertenecientes a diferentes tablas destino.

Del mismo modo:

`entidad_type`

no constituye una clave foránea convencional destinada a identificar una tabla de dominio denominada `Tipo`.

La clase funcional `Tipo` y el discriminador técnico `<concepto>_type` de una referencia polimórfica representan responsabilidades diferentes salvo que el modelo establezca expresamente otra relación.

La nomenclatura, índices e integridad física de las relaciones polimórficas corresponden a `NOM-003`.

### 27.11. Claves foráneas en UML

Las claves foráneas físicas no deberán introducirse automáticamente como atributos del modelo conceptual UML únicamente para reproducir la futura estructura relacional.

Cuando exista una relación conceptual entre clases deberán utilizarse los mecanismos UML adecuados para representarla.

Cuando sea necesario documentar un modelo lógico o físico próximo a la base de datos podrán mostrarse:

* columnas;
* claves primarias;
* claves foráneas;
* índices;
* constraints;
* pares polimórficos;
* y otras estructuras técnicas;

en el modelo o diagrama específicamente destinado a persistencia.

En dicho contexto deberá distinguirse siempre entre:

* una columna cuyo nombre termina en `_id`;
* y una columna que participa realmente en un constraint `FOREIGN KEY`.

Por tanto, en una referencia polimórfica como:

* `entidad_type`;
* `entidad_id`;

ninguna de estas columnas deberá marcarse automáticamente como FK convencional hacia múltiples tablas.

Visual Paradigm deberá representar como clave foránea únicamente aquello que el modelo relacional pueda definir realmente mediante una relación de integridad referencial convencional.

La ausencia de FK SQL convencional en una relación polimórfica no significa que la relación carezca de integridad funcional.

La estrategia necesaria para garantizar dicha integridad deberá definirse en el diseño de datos y de implementación correspondiente.

Cuando el proyecto mantenga en Visual Paradigm modelos de diferente nivel de abstracción deberán distinguirse expresamente:

* modelo conceptual UML;
* modelo de diseño;
* modelo lógico de datos;
* y modelo físico de base de datos;

cuando dichos niveles resulten necesarios.

En el modelo conceptual UML no deberán introducirse atributos como:

`<concepto>_id`

únicamente para anticipar una futura clave foránea cuando la relación conceptual pueda y deba representarse mediante una asociación UML.

Las claves foráneas convencionales deberán aparecer únicamente en modelos suficientemente próximos a persistencia cuando exista una tabla destino única y una relación de integridad referencial física real.

Las referencias polimórficas deberán representarse en el modelo de persistencia mediante sus columnas técnicas:

`<concepto>_type`

y:

`<concepto>_id`

cuando dicha estrategia haya sido aprobada por el diseño correspondiente.

Estas columnas:

* no deberán marcarse como claves foráneas convencionales hacia múltiples tablas;
* no deberán conectarse artificialmente mediante una FK a todas las posibles tablas destino;
* y no deberán utilizarse para sustituir las asociaciones conceptuales del modelo UML.

Cuando una tabla polimórfica disponga además de una referencia convencional hacia una tabla única, dicha referencia sí podrá representarse mediante una FK ordinaria.

Por ejemplo, en la persistencia de `Fecha`:

* `entidad_type` y `entidad_id` constituirán el par polimórfico;
* dicho par no será una FK convencional;
* `tipo_fecha_id` podrá constituir una FK convencional hacia `tipos`;
* y la relación conceptual entre `Fecha` y los conceptos fechables deberá representarse en el modelo conceptual según el significado establecido por `DOM-003`.

Por tanto:

**referencia conceptual UML ≠ referencia polimórfica física ≠ clave foránea convencional**

Cada mecanismo deberá representarse en el nivel de modelo que le corresponda.

### 27.12. Trazabilidad UML-base de datos

Cuando una transformación entre UML y persistencia no resulte evidente deberá mantenerse información suficiente para relacionar, cuando corresponda:

* clase;
* tabla;
* atributo;
* columna;
* asociación;
* clave;
* relación polimórfica;
* índice;
* constraint;
* y otros elementos relacionados.

La trazabilidad podrá mantenerse mediante:

* documentación;
* modelos;
* metadatos;
* identificadores;
* o mecanismos específicos de Visual Paradigm.

La trazabilidad deberá describir la correspondencia entre representaciones, pero no convertir una representación en fuente normativa de la otra.

---

## 28. Correspondencia con lenguajes de programación

El modelo UML deberá mantenerse suficientemente independiente de los lenguajes utilizados posteriormente.

Las normas de los lenguajes podrán transformar los nombres según sus propias convenciones.

La correspondencia deberá ser previsible cuando exista una representación equivalente.

### 28.1. Clase UML y clase de implementación

Cuando una clase UML tenga una representación directa mediante una clase de implementación y el lenguaje destino utilice `PascalCase`, podrá conservarse el mismo nombre siempre que:

* mantenga el significado;
* respete las convenciones del lenguaje;
* y facilite la trazabilidad.

Por ejemplo, una clase UML:

`RegistroAcademico`

podría conservar dicho nombre en una implementación cuya convención para clases sea también `PascalCase`.

Esta coincidencia nominal no implica que toda clase UML deba generar automáticamente una clase de implementación.

### 28.2. Atributos UML

Los atributos UML utilizan:

`snake_case`

por decisión del proyecto.

Un lenguaje de programación podrá utilizar otra convención.

Por ejemplo:

Atributo UML:

`fecha_nacimiento`

podrá corresponder a una propiedad de implementación:

`fechaNacimiento`

cuando la norma del lenguaje así lo establezca.

La diferencia se considera una transformación normal entre contextos.

### 28.3. Operaciones UML

Las operaciones UML utilizan:

`camelCase`

lo que facilitará la correspondencia con varios lenguajes utilizados por el proyecto.

Cuando exista una norma tecnológica especializada, esta determinará las convenciones concretas aplicables al lenguaje correspondiente, incluyendo cuando resulte necesario:

* métodos;
* prefijos;
* tipos de retorno;
* métodos de acceso;
* operadores;
* excepciones;
* y otras características propias del lenguaje.

Mientras no exista dicha norma deberán utilizarse las convenciones oficiales del lenguaje, los principios generales de `NOM-000` y las decisiones específicas adoptadas por el proyecto.

### 28.4. Parámetros

Los parámetros UML utilizan:

`camelCase`

por lo que podrán conservar directamente su nombre cuando la tecnología destino utilice la misma convención.

Cuando el lenguaje utilice otra regla deberá realizarse la transformación correspondiente.

### 28.5. Java

Las convenciones específicas de Java deberán mantenerse fuera de `NOM-002`.

Cuando resulte necesario normalizarlas formalmente para el proyecto, la norma tecnológica correspondiente podrá establecer criterios para:

* paquetes;
* clases;
* interfaces;
* enumeraciones;
* métodos;
* parámetros;
* atributos;
* constantes;
* excepciones;
* pruebas;
* componentes Swing cuando corresponda;
* y demás elementos Java.

Mientras dicha norma no exista deberán utilizarse las convenciones oficiales de Java y las decisiones específicas documentadas por el proyecto.

`NOM-002` no deberá anticipar estas reglas salvo cuando resulte necesario describir la correspondencia entre UML e implementación.

### 28.6. Kotlin

Las convenciones específicas de Kotlin deberán mantenerse fuera de `NOM-002`.

Cuando resulte necesario normalizarlas formalmente para el proyecto, la norma tecnológica correspondiente podrá establecer criterios para:

* lenguaje Kotlin;
* aplicaciones Android;
* recursos;
* componentes de interfaz;
* arquitectura de aplicación;
* elementos generados;
* y demás construcciones específicas de este ámbito.

Mientras dicha norma no exista deberán utilizarse las convenciones oficiales de Kotlin y Android, junto con las decisiones específicas documentadas por el proyecto.

Estas convenciones no deberán trasladarse automáticamente al modelo UML.

### 28.7. PHP

Las convenciones específicas de PHP deberán mantenerse fuera de `NOM-002`.

Cuando resulte necesario normalizarlas formalmente para el proyecto, la norma tecnológica correspondiente podrá considerar tanto las convenciones propias del lenguaje como las del framework utilizado.

No deberán trasladarse automáticamente al modelo UML convenciones específicas como:

* controladores;
* modelos Eloquent;
* migraciones;
* rutas;
* factories;
* seeders;
* policies;
* requests;
* resources;
* u otros componentes del framework.

Mientras no exista una norma especializada deberán utilizarse las convenciones oficiales aplicables y las decisiones específicas documentadas por el proyecto.

### 28.8. Laravel

Laravel dispone de convenciones propias relativas, entre otros aspectos, a:

* singular y plural;
* nombres de tablas;
* modelos;
* controladores;
* rutas;
* relaciones;
* migraciones;
* y otros elementos.

Estas convenciones deberán aplicarse en el ámbito de implementación cuando corresponda.

Si el proyecto necesita formalizarlas mediante una norma tecnológica específica, dicha norma podrá incorporarse conforme a los criterios establecidos en `NOM-000`.

Mientras no exista, deberán utilizarse las convenciones oficiales de Laravel y las decisiones específicas documentadas por el proyecto.

La comodidad de las convenciones automáticas del framework podrá influir en la implementación, pero no deberá redefinir artificialmente el modelo conceptual.

### 28.9. Interfaces

Una interfaz UML como:

`Sincronizable`

podrá transformarse conforme a las convenciones del lenguaje destino.

Cuando el lenguaje, framework o convención tecnológica utilice una representación diferente, dicha transformación podrá aplicarse exclusivamente en su ámbito.

La representación tecnológica no deberá modificar automáticamente el nombre de la interfaz UML ni convertirse en una regla transversal del proyecto.

### 28.10. Enumeraciones

Los nombres y literales de enumeraciones deberán transformarse según las convenciones del lenguaje cuando sea necesario.

La semántica de los valores deberá mantenerse estable aunque la representación sintáctica varíe.

### 28.11. Tipos de datos

Los tipos de datos utilizados en UML deberán transformarse en las representaciones adecuadas del lenguaje destino.

Por ejemplo, un tipo conceptual de fecha podrá corresponder a diferentes tipos dependiendo de:

* Java;
* Kotlin;
* PHP;
* biblioteca temporal;
* plataforma;
* o versión utilizada.

La nomenclatura UML no deberá depender de una clase concreta de una biblioteca salvo en modelos tecnológicos.

### 28.12. Generación de código

La generación automática de código desde Visual Paradigm podrá utilizarse cuando el diseño y la fase de implementación lo justifiquen.

Antes de utilizarla deberá comprobarse que:

* las reglas de transformación sean correctas;
* los nombres generados cumplan las convenciones tecnológicas aplicables;
* el modelo contenga el nivel de detalle adecuado;
* y la generación no introduzca dependencias o estructuras no deseadas.

El modelo UML no deberá degradarse únicamente para facilitar la generación automática.

### 28.13. Ingeniería inversa

Cuando se utilice ingeniería inversa desde código hacia UML, los elementos generados deberán distinguirse de los elementos conceptuales o de diseño cuando representen detalles exclusivamente tecnológicos.

La ingeniería inversa no deberá utilizarse automáticamente para sustituir el modelo mantenido por el proyecto.

Los elementos recuperados desde código deberán revisarse antes de incorporarlos como parte estable del modelo UML.

### 28.14. Correspondencia no automática

Cuando la transformación de un elemento UML hacia implementación no sea directa deberá documentarse la correspondencia cuando resulte necesario.

Esto podrá ocurrir cuando:

* una clase se divida en varias clases técnicas;
* varias clases se agrupen;
* un concepto no tenga representación directa;
* una propiedad se derive;
* exista adaptación externa;
* o una tecnología requiera una estructura diferente.

La semejanza textual facilitará la trazabilidad, pero no deberá sustituir la documentación cuando la relación sea compleja.

### 28.15. UML e implementación no son una relación uno a uno

La correspondencia entre UML y código no deberá suponerse automáticamente como una transformación uno a uno.

Según el diseño tecnológico:

* una clase UML podrá no tener clase de implementación directa;
* una clase UML podrá producir varias estructuras técnicas;
* varias clases UML podrán colaborar dentro de una única estructura de implementación;
* una asociación podrá representarse mediante diferentes mecanismos;
* una operación podrá delegarse en servicios u otros componentes;
* y podrán existir clases técnicas sin equivalente conceptual directo.

Por tanto, la semejanza nominal deberá utilizarse como ayuda para la trazabilidad cuando resulte útil, pero no como criterio para imponer la arquitectura de implementación.

`NOM-002` gobierna la representación UML.

Las normas y diseños tecnológicos correspondientes gobernarán las representaciones de implementación.

---

## 29. Elementos externos y nomenclatura impuesta

Los elementos cuyo nombre esté determinado total o parcialmente por una fuente externa podrán conservar una representación distinta de las convenciones internas del proyecto cuando sea necesario mantener:

* compatibilidad;
* interoperabilidad;
* correspondencia documental;
* validez normativa;
* cumplimiento de un estándar;
* o correcta identificación por parte del sistema externo.

La existencia de una nomenclatura externa no deberá interpretarse como una excepción incorrecta del modelo.

Deberá distinguirse entre:

* nombre externo;
* representación conceptual interna;
* representación UML;
* y futuras representaciones de implementación.

### 29.1. Estándares

Cuando un elemento forme parte de un estándar deberá respetarse la denominación establecida por dicho estándar cuando modificarla pueda alterar:

* su significado;
* compatibilidad;
* reconocimiento;
* interoperabilidad;
* o trazabilidad.

Esto podrá afectar, entre otros elementos, a:

* tipos de datos;
* clasificaciones o códigos;
* interfaces;
* protocolos;
* códigos;
* estados;
* formatos;
* mensajes;
* estructuras;
* y valores definidos externamente.

Cuando el estándar permita libertad para definir nombres propios, se aplicarán las convenciones internas del proyecto.

### 29.2. Organismos externos

El sistema podrá relacionarse con organismos:

* locales;
* autonómicos;
* nacionales;
* europeos;
* u otros organismos competentes.

Estos organismos podrán establecer:

* denominaciones;
* códigos;
* tipos documentales;
* campos;
* formatos;
* estados;
* procedimientos;
* identificadores;
* o estructuras de intercambio.

Cuando dichos nombres sean necesarios para mantener correspondencia con la documentación oficial deberán conservarse.

No deberá modificarse un nombre externo únicamente para hacerlo coincidir estéticamente con la nomenclatura interna.

### 29.3. Representación interna

Cuando una denominación externa resulte inadecuada para utilizarse directamente como nombre UML podrá definirse una representación interna normalizada.

Por ejemplo:

**Denominación externa**

`Código oficial de inscripción`

**Representación UML posible**

`codigo_oficial_inscripcion`

La transformación deberá mantener una correspondencia suficientemente clara y trazable con el elemento externo.

La normalización de la representación interna no deberá modificar:

* el valor externo;
* su significado;
* la denominación oficial que deba conservarse;
* ni el contrato mediante el que se intercambia.

La existencia de una representación UML normalizada no implica que el término externo pase a formar parte del vocabulario canónico del dominio.

### 29.4. Identificador externo y nombre interno

Un identificador proporcionado por un organismo no deberá confundirse con el identificador interno de una entidad.

Podrán coexistir, por ejemplo:

`id`

y:

`codigo_externo`

o una denominación más específica:

`codigo_organismo`

cuando ambos representen conceptos distintos.

El nombre deberá permitir reconocer claramente:

* cuál es la identidad interna;
* cuál procede del organismo;
* y qué finalidad tiene cada identificador.

### 29.5. Campos externos

Cuando un intercambio externo exija un campo con una denominación concreta, dicha denominación podrá conservarse en el contrato de intercambio aunque el modelo interno utilice otra representación.

Por ejemplo:

| Contexto        | Representación                  |
|-----------------|---------------------------------|
| Concepto        | Número de expediente            |
| UML             | `numero_expediente`             |
| Formato externo | Nombre exigido por el organismo |

La transformación entre ambos deberá realizarse en el mecanismo de interoperabilidad correspondiente.

### 29.6. Códigos oficiales

Los códigos definidos oficialmente deberán conservar su valor y significado.

No deberán modificarse para adaptarlos a:

* `PascalCase`;
* `camelCase`;
* `snake_case`;
* o cualquier otra convención interna.

La convención afecta al nombre del elemento que contiene el código, no necesariamente al valor externo almacenado.

### 29.7. Enumeraciones externas

Cuando un organismo defina una lista cerrada de valores deberá diferenciarse:

* el literal o código externo;
* del posible literal interno del modelo.

Si ambos pueden mantenerse idénticos sin perjudicar el diseño, podrá conservarse una única representación.

Cuando sea necesaria una transformación, deberá documentarse.

### 29.8. Nombres históricos

Determinados conceptos podrán disponer de denominaciones históricas utilizadas por:

* usuarios;
* organismos;
* documentación anterior;
* o sistemas existentes.

La existencia de un término histórico no obligará a utilizarlo como nombre técnico interno si resulta:

* ambiguo;
* incorrecto;
* confuso;
* o incompatible con el modelo actual.

Cuando continúe siendo relevante deberá mantenerse como:

* sinónimo;
* término alternativo;
* referencia histórica;
* o correspondencia externa.

Cuando un término histórico continúe siendo relevante desde el punto de vista funcional, su tratamiento como:

* sinónimo;
* denominación alternativa;
* término desaconsejado;
* o referencia histórica;

deberá mantenerse preferentemente en `DOM-001` cuando corresponda al vocabulario del dominio.

La existencia de documentación o modelos históricos no otorgará por sí misma carácter canónico a una denominación.

### 29.9. Integraciones

Las integraciones deberán mantener claramente separados:

**modelo interno**

y:

**contrato externo**

La integración será responsable de transformar entre ambos cuando sus convenciones difieran.

Esto permite que una modificación de nomenclatura externa no obligue automáticamente a modificar todo el modelo interno.

### 29.10. Versiones de contratos externos

Cuando un organismo o sistema externo cambie su nomenclatura entre versiones deberá analizarse:

* qué versión se encuentra vigente;
* qué versiones debe soportar el proyecto;
* qué cambios afectan al modelo interno;
* y si resulta necesaria una transformación específica.

No deberá modificarse automáticamente el modelo conceptual si el cambio externo afecta únicamente al formato de intercambio.

### 29.11. Trazabilidad

Cuando la relación entre un elemento interno y uno externo no sea evidente deberá mantenerse trazabilidad suficiente.

Podrá utilizarse:

* documentación;
* valores etiquetados;
* referencias normativas;
* identificadores externos;
* tablas de correspondencia;
* o documentación de interoperabilidad.

Cuando exista un identificador estable de la fuente externa o del documento interno relacionado, deberá preferirse dicho identificador frente a una referencia textual ambigua.

---

## 30. Tratamiento de excepciones

Las convenciones establecidas en `NOM-002` deberán aplicarse a los elementos de diseño y modelado UML controlados por el proyecto salvo que exista una razón suficientemente justificada para utilizar una representación diferente.

Las excepciones deberán responder a una necesidad real.

No deberán introducirse únicamente por:

* preferencia individual;
* costumbre histórica;
* comodidad momentánea;
* desconocimiento de la norma;
* o comportamiento predeterminado de una herramienta cuando este pueda configurarse sin perjuicio.

### 30.1. Excepciones justificadas

Podrá considerarse justificada una excepción cuando la regla general produzca un resultado:

* semánticamente incorrecto;
* ambiguo;
* incompatible;
* técnicamente imposible;
* contrario a un estándar;
* contrario a una obligación externa;
* o claramente perjudicial para la comprensión del modelo.

La excepción deberá mantenerse tan localizada como sea posible.

Una excepción localizada no modificará por sí misma la regla general ni constituirá automáticamente precedente para otros elementos similares.

### 30.2. Elementos heredados

Los modelos anteriores o importados podrán contener elementos cuya nomenclatura no se ajuste a `NOM-002`.

Cuando dichos elementos se incorporen al modelo vigente deberán revisarse antes de considerarlos consolidados.

Cuando el proyecto controle su nomenclatura y no exista una necesidad de compatibilidad que justifique conservarla, se preferirá normalizarlos conforme a la convención vigente.

No deberá mantenerse una nomenclatura anterior únicamente porque:

* ya existiera en una versión histórica;
* estuviera presente en un modelo anterior;
* hubiera sido generada por una herramienta;
* o resultara conocida por costumbre interna.

### 30.3. Modelo anterior como referencia

Los modelos anteriores podrán utilizarse para:

* recuperar conceptos;
* comprobar relaciones;
* detectar requisitos;
* estudiar decisiones anteriores;
* o localizar información que deba trasladarse.

No deberán considerarse automáticamente la fuente normativa de nomenclatura.

Las convenciones vigentes serán las establecidas por las normas `NOM-*` actuales.

Cuando exista una fuente documental vigente que haya sustituido a una fuente histórica, deberá utilizarse preferentemente la fuente vigente para validar el elemento recuperado.

### 30.4. Limitaciones de herramientas

Visual Paradigm u otras herramientas podrán imponer:

* nombres;
* propiedades;
* estructuras;
* identificadores internos;
* o comportamientos;

que no coincidan completamente con las convenciones del proyecto.

Cuando el elemento sea controlado por la herramienta y modificarlo pueda afectar a su funcionamiento, podrá mantenerse.

La excepción deberá diferenciarse de los nombres conceptuales controlados por el proyecto.

### 30.5. Generación automática

Los elementos generados automáticamente podrán utilizar una nomenclatura derivada de reglas propias de la herramienta.

Antes de aceptarlos en el modelo estable deberá comprobarse:

* si pertenecen al ámbito conceptual;
* si deben renombrarse;
* si únicamente son artefactos técnicos;
* y si su modificación afectaría al mecanismo de generación.

### 30.6. Compatibilidad con implementaciones

Cuando exista una implementación relacionada con el modelo, una modificación de nomenclatura podrá afectar a:

* código;
* APIs;
* persistencia;
* pruebas;
* serialización;
* generación automática;
* documentación;
* o integraciones.

Antes de aplicar un cambio deberá analizarse si existe una dependencia técnica que necesite:

* migración;
* adaptación;
* compatibilidad temporal;
* correspondencia;
* o conservación excepcional del nombre existente.

Mientras un elemento todavía no haya generado dependencias técnicas externas o consolidadas, se preferirá corregir las inconsistencias de nomenclatura en el propio modelo.

La existencia de una implementación no impedirá corregir una nomenclatura incorrecta, pero podrá modificar la estrategia necesaria para realizar el cambio.

### 30.7. Excepciones temporales

Durante una revisión podrá existir provisionalmente una cuestión de nomenclatura todavía no resuelta.

La situación deberá quedar suficientemente reconocible mediante:

* nota;
* comentario;
* documentación;
* tarea;
* metadato;
* o mecanismo equivalente.

La representación provisional no deberá confundirse con una convención consolidada.

Una excepción temporal no deberá convertirse en regla permanente por simple permanencia en el modelo.

Cuando la cuestión se resuelva deberá:

* normalizarse el elemento;
* documentarse la excepción definitiva;
* o modificar la norma si se demuestra que la regla general necesita evolucionar.

### 30.8. Excepciones recurrentes

Cuando una misma excepción aparezca repetidamente deberá revisarse la norma.

Esto puede indicar que:

* la regla general es demasiado estricta;
* existe un nuevo tipo de elemento;
* falta una convención suficientemente definida para ese ámbito;
* o la excepción representa realmente una nueva regla.

### 30.9. Documentación de excepciones

Las excepciones relevantes deberán permitir conocer:

* regla general;
* elemento afectado;
* motivo;
* alcance;
* consecuencias;
* y, cuando corresponda, tratamiento futuro.

No será necesario crear un ADR para toda excepción.

Deberá valorarse un ADR cuando la excepción tenga:

* impacto arquitectónico;
* consecuencias significativas;
* alternativas relevantes;
* controversia;
* o valor histórico para futuras revisiones.

---

## 31. Aplicación en Visual Paradigm

Visual Paradigm es la herramienta de modelado UML adoptada por el proyecto para crear y mantener los modelos correspondientes mientras esta decisión permanezca vigente.

La aplicación de `NOM-002` en Visual Paradigm deberá respetar la separación entre:

* concepto del dominio;
* elemento UML;
* representación gráfica;
* propiedades específicas de la herramienta;
* metadatos;
* y posibles transformaciones hacia persistencia o implementación.

Visual Paradigm deberá utilizarse como herramienta para representar y mantener el modelo.

El modelo no deberá deformarse únicamente para adaptarse a:

* una opción de interfaz;
* una convención predeterminada;
* una función de generación;
* una limitación evitable;
* o una comodidad particular de la herramienta.

Las reglas fundamentales de `NOM-002` deberán continuar siendo comprensibles independientemente de Visual Paradigm.

### 31.1. Elementos UML y representación de la herramienta

Cuando el modelo haya determinado una determinada construcción UML y Visual Paradigm disponga de soporte específico para ella, deberá utilizarse preferentemente dicho elemento frente a simulaciones gráficas.

Por ejemplo:

* clase;
* interfaz;
* generalización;
* asociación;
* dependencia;
* realización;
* agregación;
* composición;
* clase de asociación;
* paquete;
* enumeración;
* nota;
* restricción.

No deberá utilizarse una línea genérica para representar una asociación UML cuando la herramienta permita crear la asociación real.

### 31.2. Modelo y forma gráfica

Deberá distinguirse entre:

**elemento del modelo**

y:

**forma gráfica que lo representa en un diagrama**.

Una clase puede existir una única vez en el modelo y disponer de múltiples representaciones gráficas en diferentes diagramas.

No deberán crearse varias clases simplemente para poder mostrarlas en lugares distintos.

### 31.3. Reutilización de elementos

Antes de crear una clase, interfaz, paquete u otro elemento deberá comprobarse si ya existe en el modelo.

Cuando exista deberá reutilizarse.

Esta comprobación será especialmente importante al incorporar elementos a nuevos diagramas, importar modelos, reconstruir estructuras o reutilizar información procedente de fuentes anteriores.

La coincidencia de nombre no deberá utilizarse por sí sola para determinar que dos elementos son el mismo concepto.

Cuando exista duda deberá comprobarse su identidad semántica antes de reutilizar o crear el elemento.

### 31.3.1. Reutilización de modelos y documentación anteriores

La documentación, modelos, diagramas, paquetes y demás artefactos procedentes de versiones anteriores del proyecto podrán utilizarse como fuente de contraste y recuperación de conocimiento durante la reconstrucción o revisión del modelo.

Su existencia anterior no implicará que deban incorporarse automáticamente al modelo activo.

Antes de reutilizar un elemento procedente de una fuente anterior deberá comprobarse:

* que el concepto continúa formando parte del dominio vigente;
* que su significado no haya cambiado;
* que su responsabilidad siga siendo válida;
* que sus relaciones y multiplicidades continúen siendo correctas;
* que no haya sido sustituido por otra estructura;
* que su nomenclatura cumpla las normas vigentes;
* y que su nivel de abstracción corresponda al modelo en el que vaya a incorporarse.

La misma regla se aplicará a las estructuras de paquetes.

Una organización de paquetes utilizada en una versión anterior podrá servir como base de análisis, pero no deberá reproducirse automáticamente en el modelo activo.

La estructura vigente deberá derivarse de las fuentes actuales de:

* dominio;
* requisitos;
* procesos;
* casos de uso;
* arquitectura;
* y diseño;

según corresponda al nivel del modelo representado.

Los diagramas anteriores podrán utilizarse para identificar:

* ámbitos de interés;
* relaciones relevantes;
* vistas que anteriormente resultaron útiles;
* necesidades de detalle;
* y posibles diagramas que deban reconstruirse.

Sin embargo, la existencia histórica de un diagrama no obligará a recrearlo.

Cada diagrama deberá justificarse nuevamente conforme a las necesidades actuales del proyecto y a los criterios establecidos en el apartado 24 de esta norma.

Cuando un elemento anterior continúe siendo válido deberá reutilizarse conceptualmente en lugar de crear una copia únicamente para reproducir el modelo histórico.

Cuando haya cambiado, deberá modelarse conforme a las fuentes vigentes sin mantener artificialmente la estructura anterior por compatibilidad visual.

La documentación anterior conservará valor como fuente de conocimiento y trazabilidad histórica, pero no prevalecerá sobre las fuentes canónicas vigentes del proyecto.

### 31.4. Organización del Model Explorer

Los elementos deberán organizarse dentro del modelo de forma que puedan localizarse sin depender únicamente de los diagramas.

La organización deberá corresponder, siempre que sea razonable, a los paquetes conceptuales definidos para el modelo.

No se utilizarán los diagramas como único mecanismo para localizar elementos.

La estructura del Model Explorer no deberá interpretarse automáticamente como equivalente a la estructura física de carpetas de `documentacion/` ni a la estructura tecnológica de futuras implementaciones.

### 31.4.1. Actores canónicos y reutilización entre diagramas

Los actores UML confirmados por las fuentes vigentes deberán disponer de **un único Actor UML canónico por concepto funcional** dentro del modelo activo de Visual Paradigm 17.

Los actores canónicos se organizarán en el Model Explorer dentro del paquete común:

`Actores`

La creación del Actor canónico no dependerá de que exista previamente un Use Case Diagram.

No deberá crearse un Actor canónico nuevo únicamente porque:

* el actor aparezca por primera vez en un Sequence Diagram;
* el diagrama pertenezca a otra familia documental;
* se necesite una representación contextual del mismo actor;
* o se desee conservar una `Documentation` específica del comportamiento representado.

#### Ubicación común en Visual Paradigm 17

El paquete:

`Actores`

deberá situarse dentro del modelo activo FAVM en un nivel que permita localizar y relacionar sus elementos desde las distintas vistas UML.

Su finalidad es:

* proporcionar una ubicación estable para los actores UML;
* evitar que su existencia dependa de un Use Case Diagram concreto;
* facilitar su localización mediante Model Explorer;
* proporcionar una referencia canónica común;
* y reducir duplicidades accidentales.

El paquete no constituye:

* un actor;
* una jerarquía de actores;
* una frontera del Sistema;
* un grupo documental;
* un módulo de implementación;
* ni una relación UML entre los actores contenidos.

#### Documentation del Actor canónico

La `Documentation` del Actor canónico deberá describir **qué actor funcional representa de forma estable en el modelo**.

No deberá modificarse para describir únicamente:

* el objetivo de un caso de uso concreto;
* los mensajes de un Sequence Diagram concreto;
* las acciones de un Activity Diagram concreto;
* ni una autorización particular.

La información específica de una participación deberá documentarse en el elemento contextual correspondiente, por ejemplo:

* asociación Actor–Use Case;
* mensajes e interacción del Sequence Diagram;
* documentación del propio diagrama;
* Activity Partition;
* acciones;
* notas;
* o documento fuente.

Por tanto:

`Documentation del Actor canónico`

no equivale a:

`Documentation de su participación en un comportamiento concreto`.

#### Actor y Activity Partition

Cuando una Activity Partition represente la responsabilidad de un actor funcional deberá mantener:

* la misma denominación canónica cuando represente exactamente el mismo concepto;
* una `Documentation` propia de la responsabilidad que desempeña en esa actividad;
* y trazabilidad documental suficiente con las fuentes que justifican al actor.

La Activity Partition **no es el Actor UML**.

No deberá mantenerse ni crearse únicamente para expresar esta correspondencia:

* una asociación Actor–Activity Partition;
* una relación `Traceability`;
* una relación denominada `Representa`;
* una generalización;
* ni otro conector UML artificial.

La correspondencia se conserva mediante:

* identidad semántica;
* denominación estable;
* `Documentation`;
* y trazabilidad documental.

#### Actor y Sequence Diagram

En un Sequence Diagram deberá distinguirse entre:

1. el Actor UML canónico conservado en `Actores`;
2. y la representación contextual del actor que participa en una Interaction concreta.

La representación contextual pertenece al Sequence Diagram y conserva sus propios mensajes y extremos de interacción.

En la estructura material actualmente adoptada en Visual Paradigm 17, cuando la representación contextual no pueda reutilizarse como una segunda vista directa del Actor canónico sin que Visual Paradigm cree un participante adicional, se conservará el participante contextual del Sequence Diagram y se establecerá desde él una relación:

`Traceability → Actor canónico`

La dirección será, por tanto:

`Actor contextual del DS → Actor canónico de Actores`

Esta relación expresa correspondencia y trazabilidad con el concepto canónico. No convierte ambos elementos en el mismo participante material de la Interaction ni obliga a compartir una Lifeline entre Sequence Diagram.

No deberá mantenerse una supuesta:

`lifeline base`

común a todos los Sequence Diagram.

#### Lifelines conceptuales repetidas entre Sequence Diagram

Las Lifelines que representan responsabilidades conceptuales, por ejemplo:

* `Trazabilidad`;
* `Comunicación`;
* `Autenticación`;
* `Autorización`;
* `Acreditación de legitimidad`;
* `Gestión documental`;
* `Gestión económica`;
* `Situación académica`;
* `Reconocimiento de antecedentes`;

pertenecen a la Interaction concreta en la que participan.

La repetición de una misma denominación en varios Sequence Diagram no implica que deba reutilizarse la misma Lifeline material ni que deba establecerse una cadena de `Traceability` entre Lifelines homónimas de distintos diagramas.

Por tanto, como regla general:

`DS-A::Trazabilidad`

y:

`DS-B::Trazabilidad`

serán participantes contextuales independientes y **no se relacionarán entre sí mediante `Traceability` únicamente por compartir responsabilidad conceptual**.

Solo podrá utilizarse un clasificador estructural común cuando dicho elemento exista y haya sido justificado independientemente por el nivel de diseño correspondiente.

No deberá crearse prematuramente una clase, servicio, componente u otro clasificador únicamente para proporcionar una base común a Lifelines conceptuales.

#### Actor y Use Case Diagram

La creación del Actor canónico no dependerá de que exista previamente un Use Case Diagram.

Cuando posteriormente se cree un Use Case Diagram deberá utilizarse como referencia el Actor canónico existente y evitar la creación de duplicados semánticos.

Las asociaciones Actor–Use Case serán propias de cada relación funcional y no formarán parte de la definición universal del Actor.

#### Generalización entre actores

El paquete común, la trazabilidad o la reutilización conceptual de un Actor no justifican relaciones de generalización.

No deberá establecerse, por ejemplo:

`Gestor → Usuario`

o cualquier otra generalización únicamente para:

* disponer de un actor base;
* obtener trazabilidad;
* compartir una apariencia;
* reutilizar el concepto;
* representar que una misma persona puede actuar bajo varios contextos;
* o expresar Roles y Permisos.

Una generalización entre actores solo deberá incorporarse cuando las fuentes funcionales establezcan realmente una relación de especialización UML válida.

#### Comprobación antes de crear o relacionar un Actor

Antes de crear un Actor UML deberá comprobarse en:

`Model Explorer → Actores`

si el Actor canónico ya existe.

Si existe y representa el mismo concepto, no deberá crearse otro Actor canónico.

Cuando se esté construyendo o normalizando un Sequence Diagram deberá comprobarse además si el participante contextual del actor ya existe y contiene mensajes. Si existe, se conservará y se trazará hacia el Actor canónico conforme al criterio anterior, evitando reemplazos que alteren accidentalmente los extremos de los mensajes.

Si existe un elemento con el mismo nombre pero significado diferente, deberá resolverse primero la identidad semántica conforme a las fuentes responsables.

Si no existe un Actor canónico, solo deberá crearse cuando una fuente vigente justifique realmente ese actor funcional.

### 31.5. Paquetes

Los paquetes deberán representar agrupaciones reales del modelo.

Cuando se cree una clase deberá asignarse al paquete adecuado cuando este exista.

No deberá permanecer indefinidamente en una ubicación genérica por comodidad.

La estructura de paquetes podrá evolucionar cuando el modelo revele una organización conceptual más adecuada.

Los cambios de paquetes no deberán realizarse únicamente para reproducir:

* carpetas documentales;
* módulos tecnológicos;
* namespaces;
* estructuras de código;
* o tablas de base de datos.

Cuando un paquete forme parte de una estructura ya consolidada deberá analizarse el impacto de su reorganización sobre diagramas, trazabilidad y artefactos relacionados.

### 31.5.1. Paquetes comunes de organización UML vigentes

En el modelo activo de Visual Paradigm 17 se utilizarán actualmente, como paquetes comunes de organización de estas vistas y elementos UML:

* `Actores`;
* `DiagramasActividad`;
* `DiagramasSecuencia`;
* `DiagramasCasoUso`.

Estas denominaciones se mantendrán **sin guiones**.

Su finalidad es facilitar la organización y localización del modelo. No deberán interpretarse automáticamente como:

* módulos de implementación;
* paquetes Java;
* namespaces;
* carpetas documentales;
* límites funcionales;
* ni relaciones semánticas entre los elementos contenidos.

`Actores` contendrá los Actores UML canónicos confirmados.

`DiagramasActividad`, `DiagramasSecuencia` y `DiagramasCasoUso` organizarán las vistas correspondientes cuando resulte adecuado, sin alterar la independencia de los identificadores documentales `DA-NNN`, `DS-NNN` y `CU-NNN`.

### 31.6. Propiedades de clases

Las propiedades propias de Visual Paradigm deberán configurarse de acuerdo con la semántica UML del elemento.

Por ejemplo:

* abstracción;
* visibilidad;
* atributos;
* operaciones;
* tipos;
* multiplicidades;
* estereotipos;
* restricciones.

No deberá utilizarse el nombre para representar información que disponga de una propiedad específica.

Por ejemplo:

`PersonaAbstract`

no deberá utilizarse únicamente para señalar que la clase es abstracta.

Deberá utilizarse la propiedad UML correspondiente.

### 31.7. Atributos

Los atributos deberán crearse como atributos reales de la clase.

Su representación deberá contener, cuando corresponda:

* nombre;
* tipo;
* multiplicidad;
* visibilidad;
* valor por defecto;
* derivación;
* y demás propiedades relevantes.

No deberá introducirse manualmente toda esta información como texto libre dentro de la clase cuando Visual Paradigm permita modelarla estructuradamente.

### 31.8. Operaciones

Las operaciones deberán crearse como operaciones UML y no únicamente como texto.

Cuando corresponda deberán definirse:

* nombre;
* parámetros;
* tipos;
* dirección;
* retorno;
* visibilidad;
* y demás propiedades relevantes.

Esto permitirá posteriormente:

* revisar firmas;
* mantener coherencia;
* reutilizar información;
* y estudiar posibles transformaciones.

### 31.9. Asociaciones

Las relaciones entre clases deberán crearse mediante el tipo UML correcto.

Deberán configurarse, cuando corresponda:

* multiplicidades;
* roles;
* navegabilidad;
* nombre;
* dirección de lectura;
* agregación;
* composición;
* y otras propiedades.

No deberá utilizarse una asociación genérica cuando el modelo haya determinado claramente que se trata de:

* generalización;
* realización;
* dependencia;
* composición;
* u otro tipo de relación.

### 31.10. Roles

Los nombres de rol deberán establecerse en los extremos de asociación correspondientes.

No deberán incorporarse artificialmente al nombre de la propia asociación cuando conceptualmente pertenecen a los extremos.

Los roles deberán seguir `snake_case`.

### 31.11. Multiplicidades

Las multiplicidades deberán configurarse mediante las propiedades de los extremos de asociación.

No deberán incorporarse al nombre de la relación.

Por ejemplo, no se utilizará un nombre como:

`clase_a_uno_a_muchos_clase_b`

para codificar una multiplicidad dentro del nombre de la asociación.

La multiplicidad deberá representarse mediante las propiedades UML correspondientes.

### 31.12. Generalizaciones

Las jerarquías deberán modelarse mediante relaciones de generalización reales.

Por ejemplo, si el modelo establece:

`Persona`

como superclase de:

* `Alumno`
* `Instructor`

deberá utilizarse la relación UML correspondiente.

No se utilizará una asociación ordinaria para representar herencia.

La existencia de esta jerarquía procede del modelo de dominio; Visual Paradigm únicamente deberá representarla mediante el mecanismo UML correspondiente.

### 31.13. Interfaces y realizaciones

Cuando el modelo haya determinado que una clase realiza el contrato de una interfaz, deberá utilizarse la relación UML de realización correspondiente.

No deberá sustituirse por una dependencia genérica si conceptualmente existe realización.

### 31.14. Enumeraciones

Cuando el modelo haya determinado que un concepto se representa mediante una enumeración, deberá utilizarse el elemento UML correspondiente.

No deberá simularse mediante una clase ordinaria únicamente para mostrar sus literales.

Del mismo modo, un conjunto de valores administrable, extensible o jerárquico no deberá convertirse en enumeración únicamente porque Visual Paradigm permita crearla fácilmente.

La elección entre enumeración, clase `Tipo`, clase ordinaria, catálogo u otra construcción deberá proceder del dominio y del diseño correspondiente.

### 31.15. Estereotipos

Los estereotipos deberán aplicarse mediante las capacidades de Visual Paradigm cuando formen parte real del modelo.

No deberán simularse incorporando:

`<<...>>`

manualmente al nombre del elemento si la herramienta permite gestionar el estereotipo estructuradamente.

### 31.16. Valores etiquetados

Los valores etiquetados podrán utilizarse cuando exista una necesidad real de asociar metadatos estructurados a los elementos.

Podrán resultar útiles para:

* trazabilidad;
* referencias normativas;
* identificadores o códigos externos;
* información auxiliar;
* automatización;
* o correspondencia con otros artefactos.

No deberán crearse anticipadamente sin una necesidad definida.

Tampoco deberán utilizarse para ocultar información que corresponda representarse mediante:

* atributos;
* asociaciones;
* clases;
* multiplicidades;
* restricciones;
* estereotipos;
* o fuentes documentales independientes.

### 31.17. Documentación de elementos

La documentación incorporada dentro de Visual Paradigm podrá utilizarse para descripciones breves directamente relacionadas con el elemento.

No deberá convertirse en la única ubicación de información cuya responsabilidad corresponda a una fuente documental formal del proyecto.

La información relevante deberá mantenerse en la fuente documental responsable.

### 31.18. Notas

Las notas podrán utilizarse durante el diseño para aclarar:

* restricciones;
* dudas;
* excepciones;
* decisiones;
* referencias;
* o cuestiones abiertas.

Las notas temporales deberán revisarse periódicamente.

Cuando el contenido represente conocimiento permanente deberá:

* incorporarse a la propiedad UML correspondiente;
* trasladarse a la fuente documental responsable;
* convertirse en restricción o metadato estructurado;
* o eliminarse si deja de resultar necesario.

Cuando su contenido represente conocimiento permanente deberá trasladarse al mecanismo adecuado.

### 31.19. Diagramas generales y específicos

Visual Paradigm permitirá mantener diferentes vistas de un mismo modelo.

Se podrán crear:

* diagramas generales;
* diagramas por paquete;
* diagramas por ámbito;
* diagramas de revisión;
* y diagramas específicos para relaciones complejas.

Todos ellos deberán reutilizar los elementos existentes del modelo.

### 31.20. Información mostrada

La herramienta podrá configurarse para mostrar u ocultar determinados detalles según el objetivo del diagrama.

Por ejemplo, un diagrama general podrá mostrar:

* clases;
* relaciones;
* multiplicidades;

pero ocultar:

* atributos;
* operaciones;
* detalles técnicos.

Un diagrama específico podrá mostrar información adicional.

No deberá modificarse el modelo únicamente para conseguir una vista más sencilla.

### 31.21. Colores

Los colores configurados en Visual Paradigm tendrán función exclusivamente visual salvo que exista una convención semántica explícitamente documentada por el proyecto.

En ausencia de dicha convención no deberá dependerse del color para determinar:

* tipo;
* estado;
* obligatoriedad;
* pertenencia;
* responsabilidad;
* o cualquier otra característica fundamental.

Cuando se adopte una convención cromática estable, su significado deberá quedar documentado y continuar siendo interpretable mediante mecanismos adicionales al color.

### 31.22. Identificadores internos de Visual Paradigm

Los identificadores internos generados por Visual Paradigm no formarán parte de la nomenclatura conceptual del proyecto.

Podrán ser utilizados internamente por la herramienta para mantener:

* referencias;
* elementos;
* relaciones;
* o persistencia del proyecto Visual Paradigm.

No deberán sustituir los nombres y referencias definidos por el proyecto.

### 31.23. Generación de código

La capacidad de Visual Paradigm para generar código no deberá condicionar el modelo UML cuando este tenga una finalidad conceptual o de diseño independiente de la implementación.

Antes de utilizar generación automática deberán haberse establecido suficientemente:

* el objetivo del modelo utilizado como origen;
* las convenciones del lenguaje destino;
* las reglas de transformación;
* las correspondencias entre UML e implementación;
* y el tratamiento de los elementos generados.

La generación de código deberá adaptarse al modelo adecuado para dicha finalidad.

No deberá degradarse el significado del modelo únicamente para obtener una generación técnicamente conveniente.

### 31.24. Generación de base de datos

La capacidad de Visual Paradigm para generar modelos relacionales o DDL no deberá provocar que un modelo conceptual UML incorpore detalles físicos que no correspondan a su nivel de abstracción.

Deberán mantenerse diferenciados:

* modelo conceptual;
* modelo de diseño;
* modelo de datos;
* y modelo físico;

cuando el proyecto necesite dichas representaciones.

Las relaciones y restricciones conceptuales deberán transformarse posteriormente conforme al diseño de datos correspondiente.

La nomenclatura del modelo relacional y físico será responsabilidad de `NOM-003`.

La generación automática no deberá utilizarse como sustituto del diseño de persistencia.

### 31.25. Ingeniería inversa

La ingeniería inversa podrá utilizarse como mecanismo auxiliar para:

* comprobar correspondencias;
* analizar una implementación existente;
* documentar estructuras técnicas;
* detectar desviaciones;
* o ayudar a reconstruir determinados elementos.

Los elementos obtenidos mediante ingeniería inversa deberán reconocerse como representación de la implementación de origen.

No deberán sustituir automáticamente el modelo conceptual o de diseño mantenido por el proyecto.

Antes de integrarlos en dicho modelo deberá comprobarse su significado y nivel de abstracción.

### 31.25.1. Separación entre norma UML e instrucciones de implementación

`NOM-002` mantendrá las reglas de nomenclatura y representación UML que deban seguir siendo válidas con independencia de la herramienta utilizada.

Las instrucciones exclusivamente operativas de Visual Paradigm —por ejemplo, rutas de menús, propiedades concretas de la interfaz, procedimientos de creación, ajustes de presentación propios de una versión o soluciones a limitaciones específicas de la herramienta— no deberán convertirse en reglas UML generales por el mero hecho de ser necesarias para construir el modelo actual.

Cuando dichas instrucciones necesiten mantenerse de forma estable, deberán documentarse en el ámbito de implementación de Visual Paradigm y referenciar la regla canónica que materializan.

Una guía de implementación podrá indicar:

* qué elemento debe crearse en Visual Paradigm;
* qué propiedad concreta debe utilizarse;
* qué documentación debe copiarse al elemento;
* cómo representar una construcción que la herramienta trate de forma particular;
* y qué comprobaciones deben realizarse sobre el modelo o sus exportaciones.

No podrá modificar por sí misma:

* el significado del elemento;
* la regla de negocio;
* la responsabilidad de una clase;
* la semántica UML adoptada;
* ni la fuente documental responsable.

### 31.26. Visual Paradigm como herramienta sustituible

Aunque Visual Paradigm sea la herramienta adoptada por el proyecto, las reglas fundamentales de `NOM-002` deberán intentar mantenerse independientes de ella.

Esto permitirá que el modelo pueda:

* comprenderse fuera de Visual Paradigm;
* exportarse;
* documentarse;
* migrarse;
* o reconstruirse;

si en el futuro cambia la herramienta.

Las excepciones específicas de Visual Paradigm deberán mantenerse claramente identificadas como tales.

La documentación operativa específica deberá poder sustituirse junto con la herramienta sin obligar a reescribir las fuentes canónicas que describen el sistema.

### 31.27. Visual Paradigm y fuentes de verdad

Visual Paradigm constituye la herramienta de referencia para mantener los artefactos UML del proyecto, pero no sustituye las responsabilidades documentales de las demás fuentes.

Deberá distinguirse entre:

* significado canónico del dominio;
* reglas de negocio;
* cardinalidades y relaciones conceptuales;
* representación UML;
* decisiones arquitectónicas;
* y diseño de persistencia.

Cuando exista discrepancia entre el modelo UML y una fuente documental responsable deberá revisarse la inconsistencia atendiendo a la distribución de responsabilidades establecida por `ARQ-000`.

Como criterio general:

* `DOM-001` gobierna el vocabulario canónico del dominio;
* `DOM-002` gobierna las reglas de negocio;
* `DOM-003` gobierna las relaciones, responsabilidades y cardinalidades conceptuales;
* `NOM-002` gobierna la nomenclatura y representación nominal UML;
* `NOM-003` gobierna la nomenclatura del modelo relacional y físico;
* y Visual Paradigm mantiene la representación UML derivada de dichas fuentes.

La existencia de un elemento dentro del archivo de Visual Paradigm no lo convertirá automáticamente en una decisión funcional vigente si contradice una fuente responsable más actual.

Del mismo modo, una modificación relevante del dominio o diseño deberá revisarse transversalmente para mantener coherente el modelo UML.

---

## 32. Ejemplos de aplicación

Los siguientes ejemplos muestran la aplicación conjunta de las principales convenciones establecidas por `NOM-002`.

Los ejemplos tienen finalidad explicativa.

La existencia de un ejemplo no implica necesariamente que el elemento deba formar parte definitivamente del modelo funcional.

### 32.1. Clase

Concepto:

`Persona`

Representación UML:

`Persona`

Convención aplicada:

* singular;
* sustantivo;
* `PascalCase`;
* sin acentos ni caracteres especiales.

### 32.2. Clase compuesta por varias palabras

Denominación conceptual hipotética:

`Registro académico`

Representación UML:

`RegistroAcademico`

Convención aplicada:

* singular;
* grupo nominal;
* `PascalCase`;
* eliminación de espacios;
* normalización de caracteres cuando corresponda.

Este ejemplo ilustra únicamente la transformación nominal y no establece que deba existir una clase `RegistroAcademico` en el modelo.

### 32.3. Clase con carácter normalizado

Concepto:

`Año académico`

Representación UML:

`AnioAcademico`

La documentación conservará:

`Año académico`

mientras el nombre técnico UML utilizará la forma normalizada.

El ejemplo demuestra únicamente la normalización del nombre técnico.

La existencia del concepto no implica por sí misma que deba representarse mediante una clase UML independiente.

### 32.4. Superclase y subclases

Superclase:

`Persona`

Subclases:

* `Alumno`
* `Instructor`

No se utilizarán:

* `PersonaAlumno`
* `PersonaInstructor`
* `PersonaBase`

únicamente para expresar la jerarquía.

La relación deberá representarse mediante generalización UML.

### 32.5. Clase abstracta

Si `Persona` no debe poder instanciarse directamente podrá marcarse como abstracta mediante la propiedad UML correspondiente.

La decisión sobre si `Persona` debe ser abstracta corresponde al modelo; este ejemplo ilustra únicamente cómo se representaría nominalmente dicha decisión.

El nombre continuará siendo:

`Persona`

y no:

`PersonaAbstract`

### 32.6. Atributo simple

Concepto:

`Nombre`

Atributo:

`nombre`

Ejemplo de representación:

`nombre : String`

### 32.7. Atributo compuesto

Denominación conceptual:

`Fecha de inicio`

Atributo hipotético:

`fecha_inicio`

Ejemplo de representación:

`fecha_inicio : Date`

La representación será válida únicamente cuando el modelo haya determinado que dicho valor corresponde realmente a un atributo de la clase considerada.

La convención nominal no determina si un concepto debe representarse mediante atributo, clase, asociación u otra estructura.

### 32.8. Atributo booleano

Concepto:

`El elemento está activo`

Atributo:

`activo`

Ejemplo:

`activo : Boolean`

No será necesario utilizar:

`es_activo`

si `activo` expresa suficientemente la condición.

### 32.9. Opciones booleanas independientes

Condición:

`Se permite el envío automático`

Atributo:

`permite_envio_automatico`

Condición independiente:

`Se permite el envío manual`

Atributo:

`permite_envio_manual`

Ambos valores podrán coexistir cuando el modelo establezca que representan condiciones independientes.

La existencia de estas propiedades no implica que formen parte automáticamente del concepto funcional `Configuracion`.

### 32.10. Atributo derivado

Concepto:

`Edad calculada a partir de la fecha de nacimiento`

Representación posible:

`/edad : Integer`

La barra representa derivación UML y no forma parte del nombre conceptual.

### 32.11. Operación

Concepto:

`Calcular la edad`

Operación:

`calcularEdad()`

Convención:

`camelCase`

### 32.12. Operación booleana

Concepto:

`Determinar si una persona puede matricularse`

Operación:

`puedeMatricularse() : Boolean`

No se exige:

`isPuedeMatricularse()`

ni otro prefijo técnico fijo.

Tampoco se utilizará un prefijo como:

`pPuedeMatricularse()`

para señalar artificialmente que la operación devuelve un valor booleano.

### 32.13. Parámetro

Operación:

`buscarAlumno(numeroDocumento : String)`

Parámetro:

`numeroDocumento`

Convención:

`camelCase`

### 32.14. Asociación

Supóngase que el modelo establece una relación entre:

`Acta`

e:

`Instructor`

La relación deberá representarse mediante una asociación UML cuando esta sea la construcción adecuada para expresar su significado.

Una futura referencia técnica o clave foránea utilizada en persistencia no deberá sustituir la asociación conceptual.

Este ejemplo ilustra únicamente la diferencia entre asociación UML y representación técnica de persistencia.

### 32.15. Roles

En una asociación autorreferenciada de:

`Tipo`

podrán utilizarse roles como:

`tipo_padre`

y:

`tipos_hijos`

Los roles permiten diferenciar el significado de ambos extremos aunque pertenezcan a la misma clase.

Los nombres de rol no implican la existencia de clases independientes denominadas `Grupo`, `Subgrupo`, `Padre` o `Hijo`.

### 32.16. Multiplicidad

Si el dominio establece que una determinada entidad puede disponer de varias direcciones, la relación podrá mostrar una multiplicidad:

`0..*`

cuando funcionalmente sea válido que no exista ninguna y puedan existir múltiples.

La multiplicidad deberá establecerse a partir de la regla funcional y no de una limitación actual de la base de datos.

### 32.17. Asociación frente a clave foránea

Modelo UML:

`Acta — Empresa`

Representación relacional posible:

`empresa_id`

La relación UML expresa el concepto.

La clave foránea representará una posible solución de persistencia.

### 32.18. Composición

Si una parte solo tiene significado como componente exclusivo de otra entidad y comparte conceptualmente su ciclo de vida, podrá estudiarse una composición.

La decisión no deberá basarse únicamente en que la tabla futura utilice eliminación en cascada.

`NOM-002` no determina que una relación concreta deba ser composición.

El ejemplo ilustra únicamente qué significado debería tener una composición cuando el modelo decida utilizarla.

### 32.19. Clase de asociación

Supóngase que una relación entre:

`ClaseA`

y:

`ClaseB`

dispone de información propia como:

* fecha;
* estado;
* cantidad;
* documentación;
* u otras características pertenecientes a la propia relación.

Si el dominio y el diseño determinan que dicha relación constituye un concepto propio, podrá representarse mediante una clase de asociación o mediante otra construcción adecuada.

Cuando exista un término canónico para ese concepto, deberá utilizarse dicho término transformado conforme a las reglas de nomenclatura de clases.

No deberá generarse automáticamente un nombre como:

`ClaseAClaseB`

por simple concatenación de los extremos.

### 32.20. Enumeración

Enumeración hipotética:

`EstadoProceso`

Literales:

* `INICIADO`
* `EN_CURSO`
* `FINALIZADO`
* `CANCELADO`

La nomenclatura aplicada es:

* `PascalCase` para la enumeración;
* `UPPER_SNAKE_CASE` para los literales.

Este ejemplo solo será estructuralmente válido si el modelo determina que los valores constituyen realmente un conjunto cerrado.

La existencia de estos literales tiene finalidad exclusivamente ilustrativa.

### 32.21. Conjunto de valores extensible

Cuando un concepto necesite permitir la incorporación, modificación, desactivación, jerarquización o mantenimiento dinámico de sus valores, no deberá convertirse automáticamente en una enumeración cerrada únicamente porque en un momento concreto existan pocos valores.

La estructura adecuada deberá determinarse mediante el dominio y el diseño correspondiente.

Podrá tratarse, según el caso, de:

* una clase;
* la clase general `Tipo`;
* un catálogo administrable;
* u otra estructura.

La existencia de extensibilidad no implica automáticamente el uso de `Tipo`.

Del mismo modo, la existencia de `Tipo` no implica que todo conjunto extensible de valores deba utilizar dicho mecanismo.

### 32.22. Paquete

Área conceptual:

`Personas`

Paquete UML:

`Personas`

Clase contenida:

`Persona`

Nombre cualificado:

`Personas::Persona`

La cadena:

`Personas::`

no forma parte del nombre propio de la clase.

El ejemplo no implica que `Personas` deba constituir necesariamente un paquete del modelo definitivo.

### 32.23. Diagrama

Nombre visible:

`Personas y roles`

El nombre utiliza lenguaje natural porque está destinado a identificar una vista del modelo para personas.

No será necesario denominarlo:

`DiagramaPersonasRoles`

### 32.24. Elemento externo

Supóngase que un organismo exige un campo denominado mediante una convención concreta.

El modelo interno podrá utilizar:

`numero_expediente`

mientras el contrato externo conserva exactamente la denominación requerida.

La capa de interoperabilidad mantendrá la correspondencia.

### 32.25. Elemento reutilizable con posible persistencia polimórfica

Si `Direccion` constituye un concepto reutilizable relacionado con diferentes clases según lo establecido por el dominio, el modelo UML deberá representar primero:

* qué es una dirección;
* con qué conceptos puede relacionarse;
* sus multiplicidades;
* su ciclo de vida;
* y sus restricciones.

La futura implementación mediante campos polimórficos como:

`entidad_type`

y:

`entidad_id`

no deberá trasladarse automáticamente al modelo conceptual como si esos campos constituyeran la relación UML.

### 32.26. Centro y conceptos diferentes

Si el término habitual `Centro` se utiliza para representar conceptos funcionalmente diferentes, el modelo no deberá conservar automáticamente un único nombre por tradición.

Deberá analizarse:

* significado;
* responsabilidades;
* relaciones;
* ciclo de vida;
* y terminología del dominio.

Si se trata de conceptos diferentes deberán utilizarse denominaciones suficientemente claras aunque los usuarios utilicen informalmente la misma palabra.

La resolución concreta de esta cuestión deberá producirse en las fuentes de dominio correspondientes.

`NOM-002` aplicará posteriormente la convención técnica a las denominaciones canónicas resultantes.

### 32.27. Clase UML y tabla

Clase UML hipotética:

`RegistroAcademico`

Tabla correspondiente:

`nombre determinado por NOM-003`

cuando el diseño de persistencia establezca realmente una correspondencia directa.

Ambas representaciones pertenecen a ámbitos distintos.

`NOM-002` gobierna el nombre UML.

`NOM-003` gobierna el nombre relacional y físico.

La existencia de una clase no implica automáticamente la existencia de una tabla.

### 32.28. Atributo UML y propiedad de implementación

Atributo UML:

`fecha_nacimiento`

Propiedad futura posible:

`fechaNacimiento`

La transformación es válida cuando la norma del lenguaje de implementación utiliza `camelCase`.

### 32.29. `README.md` y diagrama

Un archivo `README.md`, cuando exista, podrá enlazar documentación sobre un modelo o indicar qué diagramas resultan relevantes para la navegación correspondiente.

El `README.md` no forma parte del modelo UML ni determina la nomenclatura de sus elementos.

### 32.30. Información visual

Una clase podrá aparecer:

* con atributos y operaciones en un diagrama específico;
* únicamente con su nombre en un diagrama general.

Ambas formas representan el mismo elemento.

No deberán crearse dos clases diferentes para conseguir esas vistas.

---

## 33. Referencias relacionadas

### 33.1. Documentación del proyecto

* [ARQ-000 — Marco de documentación y gobierno de la arquitectura](../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md)
* [NOM-000 — Nomenclatura general del proyecto](NOM-000-Nomenclatura-General.md)
* [NOM-001 — Nomenclatura documental](NOM-001-Nomenclatura-Documental.md)
* [DOM-000 — Mapa del dominio](../02-dominio/DOM-000-Mapa-Dominio.md)
* [DOM-001 — Glosario del dominio](../02-dominio/DOM-001-Glosario-Dominio.md)
* [DOM-002 — Reglas de negocio del dominio](../02-dominio/DOM-002-Reglas-Negocio-Dominio.md)
* [DOM-003 — Modelo conceptual del dominio](../02-dominio/DOM-003-Modelo-Conceptual-Dominio.md)

Los documentos `DOM-*` constituyen fuentes conceptuales para determinar los conceptos, términos, reglas, relaciones, multiplicidades y responsabilidades que posteriormente deban representarse mediante UML.

`NOM-002` regula la nomenclatura y los criterios de representación UML, pero no sustituye las decisiones conceptuales consolidadas en la documentación de dominio.

### 33.2. Normas relacionadas

* [NOM-003 — Nomenclatura de base de datos](NOM-003-Nomenclatura-de-Base-de-Datos.md)

Las normas especializadas de tecnologías concretas deberán relacionarse con `NOM-002` cuando existan y cuando su ámbito necesite establecer correspondencias con los elementos UML definidos en esta norma.

La posible incorporación futura de normas para Java, Kotlin, PHP, Laravel, Android, APIs, interfaces de usuario, pruebas u otras tecnologías no se considera obligatoria por defecto.

Su creación deberá responder a una necesidad real conforme a los criterios establecidos en `NOM-000`.

### 33.3. Referencias normativas y técnicas

Las siguientes fuentes constituyen referencias principales para interpretar los mecanismos UML y las capacidades de la herramienta utilizadas por esta norma:

* Object Management Group. *OMG Unified Modeling Language (OMG UML), Version 2.5.1*. Especificación oficial de UML.
* Visual Paradigm. Documentación oficial relativa a UML, diagramas, clasificadores, paquetes, asociaciones, interfaces, propiedades y representación de elementos del modelo.

Las reglas establecidas por `NOM-002` deberán distinguir expresamente entre:

* semántica definida por UML;
* capacidades o restricciones propias de Visual Paradigm;
* recomendaciones externas;
* y convenciones adoptadas específicamente por el proyecto.

La existencia de una recomendación en una fuente técnica no la convierte automáticamente en una convención del proyecto.

La representación documental de las referencias deberá ajustarse a `NOM-001`.

Cuando una versión concreta de una herramienta resulte relevante para una regla o limitación específica, deberá quedar identificada en la referencia correspondiente sin convertir dicha versión en parte permanente de una convención que sea independiente de ella.

### 33.4. Convenciones propias del proyecto

Entre las principales convenciones adoptadas específicamente por el proyecto se encuentran:

| Elemento                      | Convención                                                                                                          |
|-------------------------------|---------------------------------------------------------------------------------------------------------------------|
| Paquetes UML                  | `PascalCase`                                                                                                        |
| Clases                        | `PascalCase`                                                                                                        |
| Clases abstractas             | `PascalCase`, sin prefijo o sufijo obligatorio                                                                      |
| Interfaces                    | `PascalCase`, sin prefijo `I` obligatorio                                                                           |
| Enumeraciones                 | `PascalCase`                                                                                                        |
| Literales de enumeración      | `UPPER_SNAKE_CASE`                                                                                                  |
| Atributos                     | `snake_case`                                                                                                        |
| Parámetros                    | `camelCase`                                                                                                         |
| Operaciones                   | `camelCase`                                                                                                         |
| Operaciones booleanas         | `camelCase`, sin prefijo `p`; sin prefijos técnicos fijos utilizados únicamente para indicar su naturaleza booleana |
| Roles de asociación           | `snake_case`                                                                                                        |
| Estereotipos propios          | `PascalCase`                                                                                                        |
| Valores etiquetados propios   | `snake_case`                                                                                                        |
| Nombres visibles de diagramas | Lenguaje natural, conservando ortografía correcta                                                                   |

Estas convenciones constituyen las reglas vigentes de `NOM-002`.

Cualquier modificación futura deberá tratarse como una evolución de la norma y analizar su impacto sobre los modelos y artefactos existentes.

### 33.5. Decisiones relacionadas

Actualmente no se ha identificado ningún `ADR` necesario como dependencia específica de las convenciones establecidas en `NOM-002`.

Cuando una decisión relacionada con nomenclatura o representación UML presente:

* alternativas significativas;
* impacto arquitectónico;
* consecuencias relevantes;
* controversia;
* coste importante de reversión;
* o valor histórico que resulte necesario conservar;

deberá valorarse su documentación mediante el `ADR` correspondiente.

No será necesario crear un `ADR` para decisiones ordinarias que puedan quedar suficientemente establecidas dentro de la propia norma.

### 33.6. Responsabilidad de NOM-002

`NOM-002` constituye la fuente normativa interna para la nomenclatura y representación nominal de los elementos de diseño y UML controlados por el proyecto.

Su aplicación presupone que la necesidad, significado y naturaleza de los elementos han sido determinados por las fuentes responsables correspondientes.

Por tanto, `NOM-002` determina, entre otros aspectos:

* cómo nombrar clases;
* cómo nombrar atributos;
* cómo nombrar operaciones y parámetros;
* cómo nombrar roles;
* cómo nombrar enumeraciones y sus literales;
* cómo nombrar paquetes y estereotipos;
* cómo identificar diagramas para lectura humana;
* y cómo mantener una representación nominal coherente en Visual Paradigm.

No determina por sí misma:

* qué conceptos deben existir en el dominio;
* qué conceptos deben convertirse en clases;
* qué relaciones deben existir;
* qué cardinalidades funcionales corresponden;
* qué conjuntos de valores deben representarse mediante `Tipo`, enumeración u otra estructura;
* qué elementos deben persistirse;
* qué tablas o claves deben existir;
* ni cómo deberá implementarse el sistema en Laravel, Java, Android u otras tecnologías.

La nomenclatura deberá aplicarse después de determinar la semántica del elemento y no utilizarse como mecanismo para decidirla.

---
