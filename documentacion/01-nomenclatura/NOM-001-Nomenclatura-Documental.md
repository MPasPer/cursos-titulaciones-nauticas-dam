# NOM-001 — Nomenclatura documental

| Campo                       | Valor                                                                                                                                                                                                     |
|-----------------------------|-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| **Documento**               | Nomenclatura documental                                                                                                                                                                                   |
| **Identificador**           | `NOM-001`                                                                                                                                                                                                 |
| **Versión**                 |  1.6 |
| **Estado**                  | Consolidado                                                                                                                                                                                               |
| **Autor**                   | Miguel Angel Pastora Pereila                                                                                                                                                                              |
| **Fecha de creación**       | 2026-08-08                                                                                                                                                                                                |
| **Última revisión**         | 2026-11-10 |
| **Descripción**             | Establece las convenciones utilizadas para identificar, nombrar, organizar, versionar, referenciar y relacionar los documentos del proyecto.                                                              |
| **Documentos relacionados** | [ARQ-000 — Marco de documentación y gobierno de la arquitectura](../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md) · [NOM-000 — Nomenclatura General](NOM-000-Nomenclatura-General.md) |
| **Dependencias**            | [NOM-000 — Nomenclatura General](NOM-000-Nomenclatura-General.md)                                                                                                                                         |
| **Palabras clave**          | documentación, nomenclatura, identificadores, familias, numeración, archivos, directorios, referencias, enlaces, cabeceras                                                                                |

---

## Índice

1. [Propósito del documento](#1-propósito-del-documento)
2. [Principios de nomenclatura documental](#2-principios-de-nomenclatura-documental)
3. [Elementos de identificación documental](#3-elementos-de-identificación-documental)
4. [Familias documentales](#4-familias-documentales)
5. [Identificador documental](#5-identificador-documental)
6. [Sistema de numeración](#6-sistema-de-numeración)
7. [Documento 000 de una familia](#7-documento-000-de-una-familia)
8. [Título del documento](#8-título-del-documento)
9. [Nombre físico de los archivos](#9-nombre-físico-de-los-archivos)
10. [Nombres de directorios](#10-nombres-de-directorios)
    * [10.9. Agrupación funcional de diagramas y ampliación de carpetas](#109-agrupación-funcional-de-diagramas-y-ampliación-de-carpetas)
11. [Archivos README.md](#11-archivos-readmemd)
12. [Cabecera documental](#12-cabecera-documental)
13. [Estados documentales](#13-estados-documentales)
14. [Versionado documental](#14-versionado-documental)
15. [Referencias entre documentos](#15-referencias-entre-documentos)
16. [Enlaces Markdown](#16-enlaces-markdown)
17. [Referencias externas y bibliográficas](#17-referencias-externas-y-bibliográficas)
18. [Documentos relacionados y dependencias](#18-documentos-relacionados-y-dependencias)
19. [Documentos sustituidos y obsoletos](#19-documentos-sustituidos-y-obsoletos)
20. [Excepciones](#20-excepciones)
21. [Ejemplos de aplicación](#21-ejemplos-de-aplicación)
22. [Criterios de redacción y presentación documental](#22-criterios-de-redacción-y-presentación-documental)
23. [Referencias relacionadas](#23-referencias-relacionadas)

---

## 1. Propósito del documento

`NOM-001` establece las convenciones utilizadas para identificar, nombrar, organizar, referenciar y relacionar la documentación generada por el proyecto.

Su finalidad es proporcionar un sistema documental coherente que permita reconocer la naturaleza de cada documento, localizarlo, referenciarlo de forma estable y mantenerlo a lo largo de la evolución del proyecto.

Esta norma desarrolla los principios generales establecidos en `NOM-000` para el ámbito específico de la documentación.

### 1.1. Objetivo

Los objetivos principales de `NOM-001` son:

* definir cómo se identifican los documentos;
* establecer las familias documentales utilizadas por el proyecto;
* definir el sistema de numeración;
* establecer la relación entre identificador, título, nombre físico y ubicación;
* definir la nomenclatura de archivos y directorios documentales;
* establecer el tratamiento específico de los archivos `README.md`;
* normalizar la cabecera documental;
* definir estados y versionado documental;
* establecer criterios para referencias y enlaces;
* definir cómo se documentan fuentes externas y bibliográficas;
* diferenciar documentos relacionados de dependencias documentales;
* y facilitar una evolución ordenada de la documentación.

La nomenclatura documental deberá favorecer tanto la legibilidad humana como la estabilidad de las referencias utilizadas por el proyecto.

### 1.2. Ámbito de aplicación

Esta norma se aplica a la documentación textual creada y mantenida por el proyecto cuando dicha documentación esté bajo control del propio proyecto.

Incluye, entre otros elementos:

* documentos de arquitectura;
* documentos de dominio;
* requisitos;
* reglas de negocio;
* procesos;
* casos de uso;
* decisiones;
* normas de nomenclatura;
* documentación relativa a actores, configuración, extensibilidad, interoperabilidad o normativa cuando corresponda;
* índices documentales;
* referencias;
* y cualquier otra documentación futura incorporada al proyecto conforme a la estructura documental vigente.

La inclusión de un ámbito en esta relación no implica que constituya una familia documental independiente. Las familias documentales vigentes se definen expresamente en el apartado correspondiente de esta norma.

También establece criterios para los nombres físicos de archivos y directorios utilizados para organizar dicha documentación.

Esta norma no modifica los nombres originales de documentos externos conservados como fuentes, salvo que sea necesario crear una copia interna cuyo nombre se gestione expresamente por el proyecto.

### 1.3. Relación con NOM-000

`NOM-001` especializa para el ámbito documental los principios definidos en `NOM-000`.

Por tanto, deberá respetar especialmente los principios de:

* claridad;
* coherencia;
* previsibilidad;
* estabilidad;
* ausencia de ambigüedad;
* adecuación al contexto;
* mantenibilidad;
* fundamentación;
* y trazabilidad de las convenciones.

Cuando una regla documental no esté definida expresamente en `NOM-001`, deberán aplicarse los principios generales de `NOM-000` y las convenciones habituales del formato o herramienta correspondiente, siempre que no exista otra norma del proyecto que determine una solución diferente.

### 1.4. Contenido fuera del alcance

`NOM-001` no establece las convenciones específicas correspondientes a:

* UML;
* clases;
* atributos;
* métodos;
* base de datos;
* código fuente;
* APIs;
* interfaces gráficas;
* pruebas técnicas;
* despliegue;
* u otros artefactos no documentales.

Estas convenciones deberán definirse en las normas `NOM-*` especializadas correspondientes.

Tampoco corresponde a `NOM-001` decidir por sí misma qué conocimiento debe existir ni qué documentos concretos necesita funcionalmente cada área.

La presente norma determina **cómo se identifican, nombran, organizan y representan documentalmente los documentos cuando existan**.

`ARQ-000` establece el marco general de organización, gobierno, responsabilidades y estructura documental del proyecto.

Las fuentes funcionales, de dominio, requisitos, procesos, diseño y demás ámbitos correspondientes determinan qué conocimiento necesita ser documentado.

Los archivos `README.md`, cuando existan, tendrán principalmente una función de orientación y navegación y no constituirán por sí mismos la fuente normativa que determine la existencia de dicho conocimiento.

---

## 2. Principios de nomenclatura documental

La documentación deberá poder ser comprendida, localizada y referenciada tanto por personas como por herramientas de desarrollo, control de versiones y publicación.

Las convenciones documentales deberán buscar un equilibrio entre:

* identificación formal;
* legibilidad;
* estabilidad;
* facilidad de navegación;
* compatibilidad entre plataformas;
* y capacidad de crecimiento.

El nombre físico de un archivo no deberá intentar contener toda la información existente sobre el documento.

La información complementaria deberá mantenerse en su cabecera, contenido, README o mecanismos de trazabilidad correspondientes.

### 2.1. Identificación inequívoca

Todo documento que pertenezca a una familia documental deberá disponer de un identificador suficientemente estable que permita distinguirlo de los demás documentos del proyecto.

El identificador deberá utilizarse para:

* referenciar el documento;
* localizarlo en índices;
* establecer relaciones;
* mantener trazabilidad;
* y conservar su identidad aunque cambie su título o ubicación física.

La existencia de un identificador no sustituye al título descriptivo del documento.

Ambos cumplen funciones diferentes:

* el identificador permite reconocer inequívocamente el documento;
* el título permite comprender su contenido.

Los archivos especiales de navegación, especialmente `README.md`, podrán quedar excluidos de este mecanismo cuando su identidad esté determinada por su función y ubicación.

### 2.2. Legibilidad humana

Los nombres documentales deberán ser comprensibles para una persona sin necesidad de interpretar códigos innecesariamente complejos.

Por este motivo:

* los títulos utilizarán lenguaje natural;
* los nombres físicos incluirán una parte descriptiva;
* los identificadores permanecerán breves;
* y se evitará utilizar exclusivamente cadenas numéricas o códigos opacos.

La legibilidad deberá mantenerse tanto en el contenido como al visualizar los archivos directamente desde:

* Git;
* GitHub u otros repositorios;
* IntelliJ IDEA;
* Visual Studio Code;
* WebStorm;
* exploradores de archivos;
* y otras herramientas utilizadas durante el proyecto.

Los nombres físicos no utilizarán todas sus palabras completamente en mayúsculas salvo que formen parte de un identificador, sigla o denominación que deba conservarse.

Como criterio general, la parte descriptiva del nombre utilizará mayúscula inicial y minúsculas en cada término relevante, siguiendo la convención que se desarrolle en esta norma.

### 2.3. Estabilidad

El identificador documental deberá mantenerse estable mientras el documento continúe representando la misma unidad de conocimiento.

Un cambio en:

* el título;
* la ubicación;
* la redacción;
* el estado;
* o la versión;

no deberá modificar automáticamente su identificador.

El identificador solo deberá cambiar cuando exista una razón suficiente para considerar que se está creando un documento conceptualmente diferente.

Los nombres físicos y ubicaciones podrán modificarse cuando sea necesario mejorar la organización documental, siempre que se actualicen las referencias dependientes de la ruta.

### 2.4. Localización

La nomenclatura deberá facilitar la búsqueda visual y automática de los documentos.

Un nombre físico deberá permitir reconocer, siempre que corresponda:

* la familia documental;
* el identificador;
* y el tema principal del documento.

La organización de carpetas y los archivos `README.md` complementarán esta función.

No deberá intentarse codificar en el nombre del archivo toda la jerarquía de carpetas, clasificación funcional, estado, versión o relaciones del documento.

La localización deberá basarse en la combinación de:

* estructura de directorios;
* identificadores;
* nombres descriptivos;
* archivos `README.md`, cuando existan;
* enlaces;
* y herramientas de búsqueda.

### 2.5. Independencia entre identidad y ubicación

La identidad documental no deberá depender exclusivamente de la ruta física.

Se distinguirán:

* **identificador documental**;
* **título**;
* **nombre físico del archivo**;
* **ubicación**.

Estos elementos podrán estar relacionados, pero no son equivalentes.

Por ejemplo, un documento podrá trasladarse de una carpeta a otra sin dejar de ser el mismo documento si su responsabilidad y contenido conceptual permanecen intactos.

La ruta deberá utilizarse para navegación y acceso físico.

El identificador deberá utilizarse para identidad y referencia conceptual.

### 2.6. Compatibilidad

Los nombres físicos controlados por el proyecto deberán evitar caracteres que puedan producir diferencias de interpretación, codificación o compatibilidad entre herramientas y sistemas.

Como criterio general para archivos y directorios documentales controlados por el proyecto:

* no se utilizará `ñ`;
* no se utilizarán vocales acentuadas;
* no se utilizarán diéresis;
* se evitarán caracteres especiales innecesarios;
* y se utilizarán caracteres suficientemente compatibles con los sistemas de archivos y herramientas empleadas.

Esta normalización afecta al **nombre físico**, no al contenido documental.

Por ejemplo:

* título: `Diseño y documentación`
* posible componente de nombre físico: `Diseno-Documentacion`

Los títulos, textos y contenidos deberán conservar la ortografía correcta del idioma utilizado.

### 2.7. Crecimiento

La nomenclatura documental deberá permitir incorporar nuevos documentos y nuevas familias sin requerir rediseñar continuamente el sistema de identificación.

El mecanismo de numeración deberá disponer de capacidad suficiente para el volumen razonablemente esperable del proyecto.

Sin embargo, la capacidad de crecimiento no deberá provocar identificadores innecesariamente largos o complejos.

El número asignado a un documento no deberá utilizarse como mecanismo principal para determinar su orden de lectura.

El orden de lectura deberá establecerse mediante:

* archivos `README.md`, cuando existan;
* índices;
* referencias;
* dependencias;
* y recorridos documentales.

La numeración deberá servir principalmente para identificar y diferenciar documentos dentro de una familia.

### 2.8. Separación entre identificador y descripción

El identificador documental deberá ser breve y estable.

La descripción del contenido deberá expresarse mediante el título y la parte descriptiva del nombre físico.

Por ejemplo, conceptualmente:

* identificador: `NOM-001`
* título: `Nomenclatura documental`
* nombre físico: `NOM-001-Nomenclatura-Documental.md`

La repetición parcial entre estos elementos se considera aceptable porque cumplen funciones diferentes:

* `NOM-001` facilita referencia y clasificación;
* `Nomenclatura documental` facilita lectura humana;
* el nombre físico combina ambos para facilitar localización.

La sintaxis concreta se formaliza en los apartados posteriores.

### 2.9. README.md como documento especial

Los archivos `README.md` tendrán un tratamiento especial dentro del sistema documental.

La existencia de una carpeta o rama documental no implicará automáticamente la creación de un archivo `README.md`.

Un `README.md` deberá existir únicamente cuando aporte orientación, navegación, contexto o información estructural adicional que resulte útil y que no pueda obtenerse suficientemente mediante la propia organización de los documentos.

No deberán crearse archivos `README.md` vacíos, redundantes o destinados únicamente a indicar que una carpeta existe.

Su función principal es:

* presentar una rama;
* explicar su propósito;
* describir su contenido;
* facilitar navegación;
* y proporcionar enlaces directos hacia la documentación relevante.

Por tanto, con carácter general, `README.md`:

* conservará el nombre físico estándar `README.md`;
* no pertenecerá a una familia documental;
* no utilizará identificador `XXX-nnn`;
* no utilizará numeración;
* no necesitará versión documental independiente;
* no necesitará estado documental;
* y no utilizará la cabecera estándar de los documentos identificados.

Su evolución quedará registrada mediante el sistema de control de versiones junto con el resto del repositorio.

Esta excepción pretende mantener los README simples, legibles y adecuados a su función como punto de entrada, especialmente cuando sean visualizados directamente mediante herramientas de control de versiones.

Un README podrá contener información como:

* propósito de la rama;
* estructura;
* documentos disponibles;
* descripción breve de cada documento;
* estado general del área;
* recorridos recomendados;
* y enlaces relacionados.

No deberá convertirse en una copia de los documentos que referencia.

### 2.10. Navegación mediante enlaces

Siempre que sea posible, las referencias destinadas a navegación deberán utilizar enlaces Markdown relativos.

Los enlaces relativos facilitan que la documentación continúe siendo navegable cuando:

* el repositorio se clone;
* se trabaje en otra máquina;
* cambie la ubicación absoluta del proyecto;
* o la documentación se consulte desde herramientas compatibles con Markdown.

Cuando exista un archivo concreto que actúe como destino documental, deberá preferirse el enlace al archivo frente al enlace genérico al directorio.

Por ejemplo, si una rama dispone de `README.md`, el enlace deberá dirigir preferentemente a dicho README cuando este sea el punto de entrada previsto.

La forma concreta de los enlaces se desarrolla en el apartado correspondiente de esta norma.

---

## 3. Elementos de identificación documental

Los documentos identificados pertenecientes a una familia documental deberán disponer de los elementos necesarios para ser reconocidos, localizados y referenciados de forma estable dentro del proyecto.

No todos los elementos cumplen la misma función.

Para los documentos identificados se distinguirán, como mínimo:

* familia;
* número;
* identificador;
* título;
* nombre físico;
* ubicación;
* versión;
* y estado.

La combinación de estos elementos permitirá mantener separadas la identidad conceptual, la presentación, la localización física y la evolución del documento.

Los documentos especiales excluidos expresamente del sistema ordinario de identificación, como `README.md`, se regirán por las reglas específicas establecidas para ellos.

### 3.1. Familia

La familia documental identifica el tipo de documento al que pertenece un elemento.

La familia deberá expresar una responsabilidad documental reconocible y no únicamente el tema tratado.

Por ejemplo, una familia podrá identificar:

* arquitectura;
* nomenclatura;
* requisito;
* regla de negocio;
* decisión;
* caso de uso;
* proceso;
* u otro tipo documental claramente definido.

La familia deberá representarse mediante un prefijo breve, estable y suficientemente reconocible.

El prefijo formará parte del identificador documental.

La existencia de una familia deberá estar justificada por una diferencia real de responsabilidad, estructura o utilización respecto de otros tipos documentales.

No deberán crearse familias únicamente para clasificar temas que puedan organizarse mediante carpetas, etiquetas, tablas de índice o referencias.

### 3.2. Número

El número permite distinguir documentos diferentes dentro de una misma familia.

Su función principal será proporcionar unicidad y facilitar referencias breves.

El número:

* no determinará por sí mismo la importancia del documento;
* no establecerá necesariamente el orden de lectura;
* no representará automáticamente una fase del proyecto;
* y no deberá reutilizarse para otro documento diferente una vez que haya sido asignado de forma estable.

La longitud y formato concretos se desarrollan en el apartado dedicado al sistema de numeración.

### 3.3. Identificador

El identificador documental estará formado por:

**familia + número**

utilizando el separador definido por esta norma.

Por ejemplo:

* `ARQ-000`
* `NOM-001`
* `RF-015`
* `ADR-004`

Los ejemplos anteriores ilustran la estructura y no implican que todas las familias o numeraciones estén definitivamente consolidadas hasta completar los apartados correspondientes.

El identificador deberá ser:

* único dentro del ámbito documental del proyecto;
* estable;
* breve;
* legible;
* y adecuado para referencias internas.

El identificador deberá mantenerse aunque cambien el título o la ubicación física del documento, salvo que el cambio implique la creación de una unidad documental distinta.

### 3.4. Título

El título deberá expresar de forma clara el contenido principal del documento.

Deberá utilizar lenguaje natural y podrá incluir:

* espacios;
* acentos;
* `ñ`;
* signos de puntuación razonables;
* y cualquier otro carácter necesario para escribir correctamente en el idioma utilizado.

El título no está sujeto a las restricciones técnicas aplicables al nombre físico del archivo.

Por ejemplo:

* Identificador: `NOM-001`
* Título: `Nomenclatura documental`

El título podrá modificarse si mejora la precisión del documento sin que ello obligue a cambiar su identificador.

### 3.5. Nombre físico

El nombre físico corresponde al archivo almacenado en el repositorio.

Cuando el documento pertenezca a una familia identificada, el nombre deberá combinar:

1. identificador;
2. parte descriptiva;
3. extensión.

Ejemplo:

`NOM-001-Nomenclatura-Documental.md`

La parte descriptiva deberá facilitar reconocer el documento al visualizar directamente el sistema de archivos o repositorio.

El nombre físico deberá respetar las reglas de compatibilidad definidas por esta norma.

Su sintaxis concreta se desarrolla en el apartado 9.

### 3.6. Ubicación

La ubicación corresponde a la ruta física donde se mantiene el documento.

Deberá responder principalmente a su responsabilidad y al área documental a la que pertenece.

La ubicación:

* facilita navegación;
* organiza el repositorio;
* permite agrupar documentación relacionada;
* y proporciona contexto.

No deberá utilizarse como sustitución del identificador documental.

Un cambio de ubicación no convierte necesariamente un documento en un documento diferente.

Cuando se modifique la ubicación deberán actualizarse los enlaces relativos afectados.

### 3.7. Versión

La versión identifica el nivel de evolución documental de un documento cuando resulte necesario mantener este dato de forma explícita.

La versión no sustituye el historial proporcionado por Git.

Su finalidad será indicar de forma comprensible el estado evolutivo de una unidad documental, especialmente cuando el documento:

* haya sido consolidado;
* se publique;
* se distribuya fuera del repositorio;
* o necesite relacionarse con otras versiones del proyecto.

Las reglas concretas de versionado se desarrollan en el apartado 14.

### 3.8. Estado

El estado indica la situación documental actual del documento.

Podrá permitir distinguir, entre otras situaciones:

* documento en elaboración;
* documento en revisión;
* documento consolidado;
* documento sustituido;
* documento obsoleto.

El estado no forma parte del identificador ni del nombre físico.

No deberá utilizarse para crear copias de archivos del tipo:

* `Documento-FINAL.md`
* `Documento-NUEVO.md`
* `Documento-REVISION.md`

cuando dicha información pueda mantenerse correctamente mediante la cabecera y el sistema de control de versiones.

Las reglas completas de estado se desarrollan en el apartado 13.

---

## 4. Familias documentales

Las familias documentales permiten reconocer el tipo y responsabilidad principal de un documento mediante un prefijo estable.

La creación de familias deberá mantenerse limitada a tipos documentales que tengan suficiente entidad para justificar:

* convenciones propias;
* estructura reconocible;
* referencias recurrentes;
* trazabilidad;
* o utilización diferenciada dentro del proyecto.

Las familias no deberán sustituir la organización temática mediante carpetas o áreas funcionales.

### 4.1. Finalidad de las familias

Las familias deberán facilitar:

* identificación rápida;
* referencias breves;
* clasificación documental;
* búsqueda;
* trazabilidad;
* y reconocimiento del tipo de información contenida.

Por ejemplo, el identificador:

`RF-023`

permite reconocer inmediatamente que se trata de un requisito funcional, mientras que su título determina qué requisito concreto documenta.

La familia deberá indicar **qué clase de documento es**, no necesariamente **sobre qué tema habla**.

### 4.2. Identificador de familia

Cada familia utilizará un prefijo formado por letras latinas mayúsculas sin acentos ni caracteres especiales.

El prefijo deberá ser:

* breve;
* reconocible;
* suficientemente inequívoco;
* y estable.

Se preferirán siglas derivadas directamente de la denominación de la familia cuando resulten claras.

Por ejemplo:

* `NOM` — Nomenclatura
* `RF` — Requisito funcional
* `RNF` — Requisito no funcional
* `RN` — Regla de negocio
* `CU` — Caso de uso
* `ADR` — Registro de decisión

No deberá aumentarse innecesariamente la longitud del prefijo cuando una forma más corta resulte suficientemente clara.

### 4.3. Familias actualmente consolidadas

Actualmente se encuentran consolidadas las siguientes familias documentales:

| Familia | Denominación           | Responsabilidad                                                                                                                        |
|---------|------------------------|----------------------------------------------------------------------------------------------------------------------------------------|
| `ARQ`   | Arquitectura           | Documentar principios, visión, alcance, marcos y definiciones arquitectónicas de carácter general.                                     |
| `NOM`   | Nomenclatura           | Definir convenciones de identificación y nombres utilizadas por el proyecto.                                                           |
| `DOM`   | Dominio                | Documentar conceptos, mapas y vocabulario del dominio.                                                                                 |
| `RF`    | Requisito funcional    | Definir capacidades o comportamientos que el sistema debe proporcionar.                                                                |
| `RNF`   | Requisito no funcional | Definir cualidades, restricciones o condiciones no funcionales que debe satisfacer el sistema.                                         |
| `RN`    | Regla de negocio       | Definir condiciones, restricciones, validaciones o comportamientos propios del dominio.                                                |
| `PRC`   | Proceso                | Documentar recorridos funcionales completos o procesos del negocio.                                                                    |
| `CU`    | Caso de uso            | Documentar interacciones concretas entre actores y sistema para alcanzar un objetivo.                                                  |
| `DS`    | Diagramas de secuencia | Documentar mediante UML la realización dinámica y ordenada de interacciones relevantes del Sistema.                                    |
| `DA`    | Diagramas de actividad | Documentar mediante UML flujos de actividad, decisiones, bifurcaciones, concurrencia y recorridos funcionales cuando aporten claridad. |
| `DC`    | Diagramas de clases    | Documentar mediante UML vistas estructurales del modelo de clases, sus relaciones y responsabilidades cuando aporten comprensión y trazabilidad. |
| `ADR`   | Decisión               | Conservar decisiones relevantes, alternativas consideradas, justificación y consecuencias.                                             |

Estas familias constituyen actualmente el catálogo consolidado de familias documentales del proyecto.

La existencia de documentación específica para una implementación, tecnología o herramienta no creará por sí sola una familia documental adicional. En particular, la documentación destinada a materializar el modelo mediante Visual Paradigm deberá reutilizar las familias responsables cuando corresponda o ubicarse en una rama técnica de implementación claramente identificada.

Deberá distinguirse entre:

* **familia documental**, que expresa la clase y responsabilidad del documento;
* **ámbito canónico**, que mantiene conocimiento independiente de una implementación concreta;
* **ámbito de implementación**, que explica la realización mediante una tecnología o herramienta determinada;
* y **ámbito de implantación**, que documenta particularidades de una organización o contexto concreto.

Por tanto, no se consolidan por defecto familias `VP`, `IMP`, `FAVM` ni equivalentes únicamente para reflejar dichos ámbitos. Una nueva familia requerirá una responsabilidad documental propia conforme a los criterios generales de esta norma.

`DS-000`, `DA-000` y `DC-000` podrán utilizarse únicamente como documentos marco de sus respectivas familias.

Los inventarios y enlaces de navegación deberán mantenerse en los `README.md` correspondientes.

La incorporación, modificación o retirada futura de una familia deberá realizarse conforme a los criterios establecidos en esta norma.

La familia documental `RN` deberá distinguirse de los identificadores internos de reglas de negocio utilizados dentro de otras fuentes documentales.

Un documento perteneciente a la familia `RN` utilizará el identificador documental general:

`RN-NNN`

conforme a las reglas de esta norma.

Las reglas de negocio mantenidas actualmente en `[DOM-002 — Reglas de negocio del dominio](../02-dominio/DOM-002-Reglas-Negocio-Dominio.md)` utilizan identificadores internos con la estructura:

`RN-<AREA>-<NNN>`

por ejemplo:

`RN-ACT-001`

Estos identificadores internos permiten referenciar individualmente una regla y no implican la existencia de un documento `RN-NNN` independiente.

La creación de un documento de la familia `RN` deberá responder a una necesidad documental propia y no a la mera existencia de una regla identificada dentro de `DOM-002`.

#### Familia `DS` — Diagramas de secuencia

La familia documental `DS` identifica documentos destinados a describir diagramas UML de secuencia.

Los documentos ordinarios utilizarán identificadores:

`DS-NNN`

por ejemplo:

`DS-001`

El identificador será independiente del identificador del caso de uso, proceso o requisito relacionado.

Por tanto, no deberá imponerse una correspondencia numérica entre:

`CU-NNN`

y

`DS-NNN`.

Cuando resulte necesario un documento marco de la familia podrá utilizarse:

`DS-000`

siempre que contenga conocimiento general propio y no actúe únicamente como índice.

El inventario y navegación de la familia deberán mantenerse mediante el `README.md` correspondiente.

#### Familia `DA` — Diagramas de actividad

La familia documental `DA` identifica documentos destinados a describir diagramas UML de actividad.

Los documentos ordinarios utilizarán identificadores:

`DA-NNN`

por ejemplo:

`DA-001`

El identificador será independiente del identificador del caso de uso, proceso o requisito relacionado.

No deberá existir correspondencia numérica obligatoria entre documentos `DA` y otras familias.

Cuando resulte necesario un documento marco de la familia podrá utilizarse:

`DA-000`

siempre que contenga conocimiento general propio y no actúe únicamente como índice.

El inventario y navegación de la familia deberán mantenerse mediante el `README.md` correspondiente.

#### Familia `DC` — Diagramas de clases

La familia documental `DC` identifica documentos destinados a describir vistas UML estructurales del modelo de clases mantenido por el proyecto.

Los documentos ordinarios utilizarán identificadores:

`DC-NNN`

por ejemplo:

`DC-001`

El identificador será independiente del identificador de paquetes, clases, casos de uso, procesos, requisitos, diagramas de actividad o diagramas de secuencia relacionados.

No deberá existir correspondencia numérica obligatoria entre documentos `DC` y otras familias ni una relación uno a uno entre un paquete UML y un documento `DC`.

Cuando resulte necesario un documento marco de la familia podrá utilizarse:

`DC-000`

siempre que contenga conocimiento general propio y no actúe únicamente como índice.

El inventario y navegación de la familia deberán mantenerse mediante el `README.md` correspondiente.

Los documentos `DC` describirán vistas del modelo UML común. La aparición de una misma clase en varios diagramas no implicará crear clases duplicadas ni alterar su paquete propietario.

La documentación de la familia se ubicará ordinariamente bajo:

`documentacion/07-diseno/DC-diagramas-clases/`

Los artefactos mantenibles de Visual Paradigm continuarán perteneciendo al modelo único del proyecto y no se convertirán en documentos independientes por el mero hecho de aparecer en un `DC`.

### 4.4. Ámbitos que no constituyen familias documentales independientes por defecto

La existencia de un ámbito funcional, arquitectónico o técnico no implica automáticamente la existencia de una familia documental con el mismo nombre.

Actualmente no se consideran familias documentales independientes por defecto los ámbitos de:

* actores;
* configuración;
* extensibilidad;
* interoperabilidad;
* normativa.

La documentación correspondiente a estos ámbitos deberá utilizar la familia que represente la responsabilidad real del documento.

Por ejemplo, un documento relacionado con configuración podrá ser:

* un requisito `RF`;
* una regla de negocio `RN`;
* un documento de dominio `DOM`;
* un documento arquitectónico `ARQ`;
* o una decisión `ADR`;

según el conocimiento que documente.

El mismo criterio se aplicará a actores, extensibilidad, interoperabilidad, normativa y otros ámbitos transversales.

No deberán crearse prefijos documentales como `ACT`, `CFG`, `EXT`, `INT`, `NOR` u otros equivalentes únicamente para reproducir el nombre de un área temática.

La creación futura de una familia específica para cualquiera de estos ámbitos requerirá demostrar que existe una clase documental suficientemente diferenciada, con responsabilidad propia y necesidad recurrente de identificación.

Cuando dicha necesidad se consolide, la nueva familia deberá incorporarse formalmente a `NOM-001` antes de considerarse parte de la nomenclatura documental vigente.

### 4.5. ARQ como familia de arquitectura general

La familia `ARQ` deberá reservarse para documentación arquitectónica de carácter transversal o estructural.

No deberá utilizarse como prefijo genérico para cualquier documento importante.

Entre sus posibles responsabilidades se encuentran:

* marcos generales;
* visión;
* alcance;
* principios arquitectónicos;
* relaciones entre grandes áreas;
* y definiciones de arquitectura suficientemente amplias.

Un documento específico de requisitos, reglas, procesos o decisiones deberá utilizar su familia correspondiente aunque tenga impacto arquitectónico.

### 4.6. ADR como familia de decisiones

La familia `ADR` se utilizará para decisiones cuya justificación tenga valor futuro.

Aunque el significado tradicional de ADR corresponde a *Architecture Decision Record*, el proyecto podrá utilizar esta familia para decisiones relevantes que afecten a:

* arquitectura;
* funcionalidad;
* datos;
* experiencia de usuario;
* interoperabilidad;
* tecnología;
* u otros aspectos significativos.

Cada ADR deberá indicar su ámbito o tipo cuando resulte necesario.

No se utilizará ADR para registrar todas las modificaciones realizadas durante la fase de construcción documental.

### 4.7. Incorporación de nuevas familias

Podrá incorporarse una nueva familia cuando se determine que existe un tipo documental con:

* responsabilidad claramente diferenciada;
* utilización recurrente;
* necesidad de identificación propia;
* estructura específica;
* o valor suficiente para trazabilidad.

Antes de crearla deberá comprobarse que la necesidad no puede resolverse mejor mediante:

* una familia existente;
* una clasificación temática;
* una carpeta;
* una tabla de índice;
* una palabra clave;
* o una referencia.

La nueva familia deberá incorporarse:

* a `NOM-001`, como fuente normativa de las familias documentales;
* a los catálogos o mecanismos de navegación que deban reflejarla;
* y a los archivos `README.md` existentes cuando su contenido resulte realmente afectado.

La creación de una nueva familia no implicará por sí misma la creación de nuevos archivos `README.md`.

### 4.8. Modificación o retirada de una familia

Durante la fase de construcción documental podrán modificarse, fusionarse o retirarse familias si se comprueba que su separación no aporta valor.

Cuando una familia ya haya sido utilizada ampliamente en documentación consolidada, su modificación deberá analizar el impacto sobre:

* identificadores;
* referencias;
* enlaces;
* trazabilidad;
* publicaciones;
* y documentación histórica.

Una familia no deberá reutilizarse posteriormente con un significado diferente si ello puede provocar ambigüedad con documentos existentes.

---

## 5. Identificador documental

El identificador documental constituye la referencia breve y estable utilizada para reconocer de forma inequívoca un documento dentro del proyecto.

Su función principal será permitir:

* referencias internas;
* trazabilidad;
* clasificación;
* búsqueda;
* relación entre documentos;
* y conservación de identidad aunque cambien el título o la ubicación física.

El identificador no deberá intentar describir por sí solo todo el contenido del documento.

La descripción humana corresponderá al título y a la parte descriptiva del nombre físico.

### 5.1. Estructura

El identificador documental utilizará la siguiente estructura general:

`FAMILIA-NNN`

donde:

* `FAMILIA` corresponde al prefijo de la familia documental;
* `NNN` corresponde al número asignado dentro de dicha familia.

Ejemplos:

* `ARQ-000`
* `NOM-001`
* `DOM-003`
* `RF-027`
* `RN-014`
* `CU-032`
* `ADR-006`

El identificador deberá utilizarse de forma consistente en:

* cabeceras;
* archivos `README.md` e índices, cuando corresponda;
* referencias entre documentos;
* trazabilidad;
* tablas;
* y cualquier otro mecanismo que necesite identificar el documento.

### 5.2. Separadores

Se utilizará un guion medio `-` como separador entre:

* familia;
* número;
* y, cuando corresponda, la parte descriptiva del nombre físico.

Por ejemplo:

`NOM-001-Nomenclatura-Documental.md`

No se utilizarán como separadores principales:

* espacios;
* guion bajo `_`;
* punto `.`;
* barra `/`;
* ni otros caracteres especiales.

El guion bajo podrá utilizarse en otras nomenclaturas técnicas cuando la norma especializada correspondiente así lo establezca, pero no será el separador general de los nombres documentales identificados.

### 5.3. Unicidad

Cada identificador deberá ser único dentro del proyecto documental.

No deberán existir dos documentos diferentes con el mismo identificador aunque se encuentren en carpetas distintas.

La separación física entre:

* documentación común del proyecto;
* implantaciones;
* áreas funcionales;
* áreas técnicas;
* u otras ramas;

no deberá utilizarse para justificar la reutilización del mismo identificador con significados diferentes.

La unicidad global facilita:

* referencias inequívocas;
* búsquedas;
* trazabilidad;
* automatización;
* y futura publicación documental.

Cuando una implantación necesite documentación propia deberá utilizarse el mecanismo documental definido para distinguir el contenido común del contenido específico, sin crear ambigüedad respecto de los identificadores existentes.

### 5.4. Estabilidad

Un identificador asignado no deberá cambiar mientras el documento continúe representando la misma unidad documental.

No será necesario modificarlo por:

* cambios de redacción;
* ampliaciones;
* correcciones;
* cambios de versión;
* cambios de estado;
* modificación del título;
* o traslado a otra ubicación física.

Cuando un documento sea sustituido por otro conceptualmente diferente, el nuevo documento deberá recibir un nuevo identificador.

El documento anterior podrá mantenerse como sustituido u obsoleto cuando su conservación histórica resulte necesaria.

### 5.5. Representación dentro del texto

Cuando se haga referencia a un documento dentro de otro texto podrá utilizarse únicamente su identificador cuando el contexto sea suficiente.

Ejemplo:

`NOM-001`

Cuando resulte útil para mejorar la comprensión deberá acompañarse del título:

`NOM-001 — Nomenclatura documental`

Cuando la referencia tenga función de navegación deberá utilizarse además un enlace Markdown al archivo correspondiente.

La primera referencia relevante dentro de un apartado podrá utilizar identificador y título completos, mientras que referencias posteriores podrán utilizar únicamente el identificador si no existe ambigüedad.

### 5.6. Identificador y nombre físico

El identificador formará parte del nombre físico de los documentos pertenecientes a familias documentales.

Ejemplo:

* identificador: `NOM-001`
* título: `Nomenclatura documental`
* nombre físico: `NOM-001-Nomenclatura-Documental.md`

Esto permite reconocer el documento tanto mediante su referencia formal como al visualizar directamente el sistema de archivos.

Los archivos especiales, como `README.md`, quedan excluidos de esta regla.

---

## 6. Sistema de numeración

La numeración permite diferenciar documentos dentro de una misma familia.

Su función es proporcionar una referencia compacta y estable.

No deberá utilizarse como mecanismo principal para indicar:

* importancia;
* prioridad;
* orden de lectura;
* fase del proyecto;
* jerarquía conceptual;
* o ubicación física.

Estas relaciones deberán expresarse mediante los mecanismos documentales adecuados, como índices, dependencias, referencias, estados, trazabilidad y, cuando exista y resulte apropiado, archivos `README.md`.

### 6.1. Longitud

La parte numérica utilizará **tres dígitos**, desde `000` hasta `999`.

Ejemplos:

* `001`
* `014`
* `125`
* `999`

Los ceros iniciales forman parte de la representación normalizada.

Por tanto:

* correcto: `NOM-001`
* no recomendado: `NOM-1`

La utilización de tres dígitos proporciona:

* capacidad suficiente para un volumen amplio de documentación;
* alineación visual homogénea;
* ordenación previsible en listados;
* y margen de crecimiento sin necesidad de cambiar posteriormente la sintaxis.

La utilización de tres dígitos constituye la convención vigente del proyecto.

Cualquier modificación futura de esta estructura deberá tratarse como un cambio de nomenclatura documental y analizar su impacto sobre identificadores, referencias, enlaces, trazabilidad y documentación existente.

### 6.2. Numeración secuencial

Los documentos ordinarios de una familia se numerarán de forma secuencial conforme se creen.

Ejemplo:

* `NOM-000`
* `NOM-001`
* `NOM-002`
* `NOM-003`

La numeración secuencial tiene como finalidad facilitar la asignación y evitar colisiones.

No implica que `NOM-002` deba leerse necesariamente después de `NOM-001`.

El orden recomendado de lectura deberá indicarse mediante:

* README;
* índice de la familia;
* referencias;
* o dependencias.

### 6.3. Asignación de números

Un número se considerará asignado cuando se cree efectivamente el documento al que corresponde.

No se reservarán rangos ni números para documentos hipotéticos que todavía no exista necesidad de crear.

Por ejemplo, no se asignarán anticipadamente identificadores a posibles normas futuras de:

* Laravel;
* Java;
* Kotlin;
* APIs;
* pruebas;
* u otras tecnologías;

hasta que se decida crear realmente dichos documentos.

Esto evita mantener huecos artificiales o estructuras basadas en previsiones que pueden cambiar.

### 6.4. Números eliminados o no utilizados

Cuando un documento haya recibido un identificador y posteriormente sea retirado, su número no deberá reutilizarse para un documento conceptualmente distinto cuando exista riesgo de confusión histórica.

Podrán existir huecos en la numeración.

Por ejemplo:

* `RF-021`
* `RF-022`
* `RF-024`

sin que sea obligatorio volver a utilizar `RF-023`.

La continuidad numérica es menos importante que la estabilidad de las referencias.

Durante fases tempranas de construcción, antes de que un documento haya sido utilizado o referenciado, podrá reorganizarse la numeración si ello mejora claramente la estructura.

Una vez que el identificador haya sido utilizado ampliamente, deberá considerarse estable.

### 6.5. Capacidad de crecimiento

La utilización de tres dígitos permite hasta mil posiciones por familia, incluyendo `000`.

Se considera un margen suficiente para el volumen documental actualmente previsto.

Si una familia llegara en el futuro a superar esta capacidad, deberá revisarse el mecanismo de organización antes de ampliar automáticamente el número de posiciones.

Un volumen extremadamente elevado dentro de una única familia podría indicar la necesidad de:

* revisar su granularidad;
* crear subdivisiones;
* introducir otro mecanismo de clasificación;
* o reorganizar la documentación.

La capacidad numérica no deberá sustituir una buena estructura documental.

### 6.6. Numeración y ordenación física

La presencia de números en el identificador facilitará la ordenación alfabética de los archivos.

Por ejemplo:

* `RF-001-...`
* `RF-002-...`
* `RF-010-...`
* `RF-100-...`

Esta característica se considera útil, pero secundaria.

La posición física que ocupe un archivo en un listado no deberá interpretarse automáticamente como un itinerario de lectura.

---

## 7. Documento 000 de una familia

El número `000` tendrá un significado especial dentro de las familias documentales que necesiten un documento marco, introductorio, general o de referencia transversal.

No todas las familias estarán obligadas a disponer de un documento `000`.

Su utilización deberá justificarse por la responsabilidad real del documento.

### 7.1. Significado de 000

El identificador `000` se reservará preferentemente para un documento que defina el marco general de una familia o área documental.

Podrá utilizarse para:

* establecer principios comunes;
* presentar un mapa global;
* definir un marco de referencia;
* reunir conceptos transversales;
* o actuar como documento general del que dependan otros documentos de la misma familia.

Ejemplos actuales:

* `ARQ-000` — Marco de documentación y gobierno de la arquitectura.
* `NOM-000` — Nomenclatura general del proyecto.
* `DOM-000` — Mapa del dominio.

El significado de `000` no será simplemente «primer documento creado».

Debe existir una responsabilidad general que justifique su utilización.

### 7.2. Cuándo debe existir

Una familia deberá utilizar `000` cuando necesite un documento general cuya responsabilidad sea diferente de los documentos ordinarios numerados a partir de `001`.

No será necesario crear un `000` cuando:

* la familia contenga únicamente documentos independientes;
* un índice o, cuando exista, un `README.md` proporcione suficiente orientación;
* no exista contenido común que justificar;
* o el supuesto documento general se limite a repetir un índice.

Por ejemplo, una familia de requisitos funcionales podría comenzar directamente con:

* `RF-001`
* `RF-002`
* `RF-003`

si no existe necesidad real de un `RF-000`.

### 7.3. Responsabilidad

Un documento `000` deberá contener conocimiento propio.

No deberá existir únicamente para enumerar los demás documentos de la familia.

Su contenido podrá establecer:

* definiciones;
* principios;
* alcance;
* criterios comunes;
* mapas conceptuales;
* relaciones generales;
* convenciones;
* o cualquier otro conocimiento transversal de la familia.

La navegación y el catálogo de documentos seguirán siendo responsabilidad principal del `README.md` correspondiente cuando este exista.

### 7.4. Diferencia respecto de README.md

El documento `000` y el archivo `README.md` cumplen responsabilidades diferentes.

| Elemento    | Responsabilidad principal                                       |
|-------------|-----------------------------------------------------------------|
| `README.md` | Presentar, orientar, indexar y facilitar navegación.            |
| `XXX-000`   | Contener conocimiento general o normativo propio de la familia. |

Un README:

* depende de la ubicación;
* no tiene identificador documental;
* no utiliza cabecera estándar;
* no tiene versión documental independiente;
* y puede cambiar simplemente porque cambia el contenido de su rama.

Un documento `000`:

* dispone de identificador;
* utiliza cabecera estándar;
* tiene responsabilidad conceptual propia;
* puede ser referenciado desde cualquier parte del proyecto;
* y mantiene su identidad aunque cambie de ubicación.

Por ejemplo:

`00-gobierno/README.md`

explica qué contiene la rama de gobierno y cómo navegarla.

`ARQ-000`

define las reglas reales de gobierno documental.

Ambos son útiles, pero no son intercambiables.

#### Aplicación específica a la familia `CU`

La existencia de la carpeta organizativa:

`CU-00-indices/`

no implica la existencia automática del documento `CU-000`.

Los documentos cuya única responsabilidad sea proporcionar navegación, listados o índices de casos de uso podrán resolverse mediante `README.md` cuando cumplan la función especial definida en el apartado 11 de esta norma.

Si fuera necesario crear dentro de `CU-00-indices/` un documento formal con conocimiento propio, este deberá recibir el identificador que corresponda dentro de la familia `CU`.

El identificador `CU-000` se reservará exclusivamente para un verdadero documento marco de la familia de casos de uso cuando dicho documento:

* establezca conocimiento general propio;
* defina criterios aplicables al conjunto de la familia;
* no pueda reducirse a una función meramente navegacional;
* y justifique documentalmente el uso especial de `000`.

Por tanto:

* `CU-00` será un código organizativo de directorio;
* `README.md` podrá actuar como índice o punto de entrada de la rama;
* `CU-000` será, únicamente si resulta necesario, el documento marco formal de la familia;
* y `CU-001`, `CU-002`, `CU-003`, etc., identificarán documentos ordinarios de la familia.

Estas funciones no deberán confundirse entre sí.

### 7.5. Utilización excepcional de 000

El número `000` no deberá utilizarse simplemente para:

* conseguir que un archivo aparezca primero;
* crear un índice;
* reservar espacio;
* o representar un documento todavía indefinido.

Cuando no exista una responsabilidad general clara, la numeración deberá comenzar en `001`.

La utilización de `000` deberá poder explicarse mediante la finalidad del propio documento.

---

## 8. Título del documento

El título constituye la denominación humana principal del documento.

Su finalidad es permitir comprender de forma inmediata el contenido o responsabilidad principal del documento sin necesidad de interpretar únicamente su identificador.

El título deberá priorizar:

* claridad;
* precisión;
* corrección lingüística;
* estabilidad;
* y correspondencia con el contenido real del documento.

### 8.1. Finalidad

El título deberá describir de forma breve y suficientemente precisa la responsabilidad principal del documento.

Por ejemplo:

* `Nomenclatura general del proyecto`
* `Nomenclatura documental`
* `Mapa del dominio`
* `Gestión de alumnos`
* `Sincronización de datos`

Se evitarán títulos excesivamente genéricos como:

* `General`
* `Información`
* `Documento`
* `Varios`
* `Otros`

cuando no permitan reconocer adecuadamente el contenido.

### 8.2. Forma de escritura

Los títulos utilizarán escritura normal en español.

Como criterio general:

* la primera palabra comenzará en mayúscula;
* las palabras restantes utilizarán minúscula salvo que las reglas ortográficas requieran otra forma;
* las siglas conservarán su representación correspondiente;
* los nombres propios conservarán su escritura correcta;
* y los términos técnicos podrán conservar la grafía establecida por su tecnología.

Por ejemplo:

`NOM-001 — Nomenclatura documental`

y no:

`NOM-001 — NOMENCLATURA DOCUMENTAL`

La utilización de mayúsculas completas quedará reservada para siglas, identificadores u otros casos que lo requieran.

### 8.3. Idioma

El idioma documental principal del proyecto será el español.

Los títulos deberán redactarse en español salvo cuando:

* correspondan a una denominación oficial que deba conservarse;
* identifiquen una tecnología;
* representen un estándar;
* correspondan a términos técnicos cuya traducción pueda introducir ambigüedad;
* o exista una razón documentada para utilizar otro idioma.

La posible traducción futura de la documentación no deberá condicionar innecesariamente los títulos actuales.

Si posteriormente se proporciona documentación multilingüe, deberá establecerse el mecanismo correspondiente sin modificar arbitrariamente la identidad documental.

### 8.4. Caracteres lingüísticos

Los títulos deberán respetar la ortografía correcta del idioma.

Por tanto, podrán y deberán utilizar cuando corresponda:

* vocales acentuadas;
* `ñ`;
* diéresis;
* signos de puntuación;
* y demás caracteres necesarios para una escritura correcta.

Por ejemplo:

**Título:**

`Diseño de configuración y sincronización`

La normalización técnica de caracteres se aplicará al nombre físico del archivo, no al título.

### 8.5. Cambios de título

El título podrá modificarse cuando:

* el anterior resulte ambiguo;
* el contenido haya evolucionado;
* exista una denominación más precisa;
* se corrija un error;
* o se mejore su adecuación terminológica.

Un cambio de título no implicará automáticamente un cambio de identificador.

Cuando el cambio refleje en realidad una modificación completa de responsabilidad documental, deberá analizarse si corresponde crear un nuevo documento.

---

## 9. Nombre físico de los archivos

Los documentos Markdown pertenecientes a una familia documental utilizarán un nombre físico compuesto por:

1. identificador documental;
2. parte descriptiva;
3. extensión.

La convención general adoptada por el proyecto será:

`FAMILIA-NNN-Parte-Descriptiva.md`

Por ejemplo:

`NOM-001-Nomenclatura-Documental.md`

Esta convención constituye una **decisión propia del proyecto** orientada a combinar identificación formal, legibilidad humana, ordenación y compatibilidad técnica.

### 9.1. Estructura general

La estructura será:

`IDENTIFICADOR-Parte-Descriptiva.extension`

donde el identificador conserva su representación definida en esta norma.

Ejemplos:

* `NOM-001-Nomenclatura-Documental.md`
* `ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md`
* `DOM-000-Mapa-Dominio.md`
* `RF-001-Gestion-Alumnos.md`
* `ADR-003-Estrategia-Sincronizacion-Offline.md`

La convención general se aplicará igualmente a la familia `CU`.

Por ejemplo:

* `CU-001-Iniciar-Sesion.md`
* `CU-002-Cerrar-Sesion.md`
* `CU-003-Gestionar-Usuarios.md`

Los códigos organizativos utilizados en los nombres de los subdirectorios de `05-casos-uso/`, como `CU-01` o `CU-07`, no se incorporarán al nombre físico del documento.

Por tanto, no se utilizará como convención activa un patrón como:

`CU-01-01-Iniciar-Sesion.md`

El identificador estable del documento será `CU-NNN`, mientras que su pertenencia a un grupo funcional quedará determinada por su ubicación, índices y trazabilidad.

La parte descriptiva deberá derivarse del título, pero podrá simplificarse cuando sea necesario para evitar nombres excesivamente largos.

### 9.2. Identificador dentro del nombre

El identificador aparecerá al comienzo del nombre físico.

Por ejemplo:

`NOM-001-...`

Esta posición permite:

* reconocer inmediatamente la familia;
* identificar el documento;
* ordenar archivos de una misma familia;
* realizar búsquedas;
* y diferenciar documentos con títulos similares.

El identificador conservará las letras de familia en mayúsculas.

### 9.3. Parte descriptiva

Después del identificador se incluirá una descripción suficientemente representativa del título.

Cada término relevante comenzará con letra mayúscula y continuará en minúsculas, salvo:

* siglas;
* acrónimos;
* nombres propios;
* tecnologías;
* o denominaciones cuya grafía deba conservarse.

Por ejemplo:

Título:

`Nomenclatura documental`

Nombre físico:

`NOM-001-Nomenclatura-Documental.md`

La descripción no deberá incluir palabras innecesarias únicamente para reproducir literalmente todo el título.

### 9.4. Uso de mayúsculas y minúsculas

No se utilizarán nombres físicos completamente en mayúsculas.

Se distinguirán dos componentes:

**Identificador**

Mantendrá la familia en mayúsculas:

`NOM-001`

**Parte descriptiva**

Utilizará mayúscula inicial en cada término relevante:

`Nomenclatura-Documental`

Por tanto:

`NOM-001-Nomenclatura-Documental.md`

La utilización de esta forma pretende mejorar la legibilidad visual de los nombres sin perder la identificación inmediata de la familia documental.

### 9.5. Separación de palabras

Las palabras se separarán mediante guion medio `-`.

Por ejemplo:

`ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md`

No se utilizarán espacios en los nombres físicos normalizados.

Tampoco se utilizará el guion bajo `_` como separador general de palabras en los documentos Markdown identificados.

### 9.6. Caracteres permitidos

Como criterio general, los nombres físicos normalizados utilizarán:

* letras latinas sin signos diacríticos;
* números;
* guion medio `-`;
* y el punto necesario para separar la extensión.

Se evitarán caracteres que puedan:

* requerir codificaciones o escapes especiales;
* generar diferencias entre sistemas;
* dificultar URLs;
* dificultar automatizaciones;
* o producir interpretaciones distintas entre herramientas.

### 9.7. Acentos, ñ y otros caracteres

Los nombres físicos no utilizarán:

* vocales acentuadas;
* `ñ`;
* `Ñ`;
* diéresis;
* ni otros caracteres diacríticos equivalentes.

Se realizará una normalización técnica.

Ejemplos:

| Título o término | Nombre físico   |
|------------------|-----------------|
| Documentación    | `Documentacion` |
| Diseño           | `Diseno`        |
| Año              | `Anio`          |
| Configuración    | `Configuracion` |
| Málaga           | `Malaga`        |
| Gestión          | `Gestion`       |

Esta transformación afecta únicamente al identificador técnico del archivo.

No deberá utilizarse para modificar el contenido documental ni los datos reales.

### 9.8. Extensión

Los documentos Markdown utilizarán la extensión:

`.md`

La extensión permanecerá en minúsculas.

Por ejemplo:

`NOM-001-Nomenclatura-Documental.md`

Los archivos especiales definidos por herramientas podrán utilizar las extensiones que correspondan a su formato.

### 9.9. Cambio del nombre físico

El nombre físico podrá modificarse cuando:

* cambie significativamente el título;
* exista un error;
* se mejore su descripción;
* se aplique una nueva convención durante la construcción;
* o exista una reorganización documental justificada.

El identificador deberá mantenerse cuando continúe siendo el mismo documento.

Cuando se cambie el nombre físico deberán revisarse los enlaces relativos que apunten al archivo.

El historial del cambio quedará registrado mediante Git.

### 9.10. Longitud del nombre

Los nombres deberán ser suficientemente descriptivos sin convertirse en reproducciones completas de títulos excesivamente largos.

Cuando un título sea muy extenso, la parte descriptiva podrá abreviarse conservando sus términos más significativos.

Se priorizará:

1. identificación;
2. significado;
3. legibilidad;
4. estabilidad.

No se establecerá inicialmente un límite artificial de caracteres mientras los nombres utilizados resulten razonables para las herramientas y sistemas empleados.

---

## 10. Nombres de directorios

Los directorios cumplen una función diferente a los documentos identificados.

Su finalidad principal será organizar físicamente el proyecto y permitir reconocer áreas, fases o agrupaciones documentales.

Por este motivo, los directorios no estarán obligados a utilizar la misma convención de mayúsculas y minúsculas que los documentos `XXX-NNN-*`.

### 10.1. Finalidad

Los nombres de directorio deberán:

* describir claramente su contenido;
* mantener una estructura previsible;
* evitar ambigüedad;
* facilitar navegación;
* y permitir ampliar el árbol sin reorganizaciones innecesarias.

Un directorio podrá representar:

* una gran área del proyecto;
* una rama documental;
* una agrupación funcional;
* una fase;
* o una subdivisión destinada a facilitar organización.

### 10.2. Forma de escritura

Los directorios documentales utilizarán preferentemente minúsculas.

Las palabras se separarán mediante guion medio.

Por ejemplo:

* `documentacion/`
* `visual-paradigm/`
* `backend-laravel/`
* `casos-uso/`
* `datos/`

Esta convención permite distinguir visualmente:

* **directorios**, orientados a organización física;
* **documentos identificados**, orientados a conocimiento formal.

Por ejemplo:

`documentacion/03-requisitos/`

frente a:

`RF-001-Gestion-Alumnos.md`

La denominación de una carpeta deberá responder a su función organizativa y no deberá utilizarse para crear artificialmente una nueva familia documental.

### 10.3. Numeración de ramas

Los directorios podrán utilizar un prefijo numérico cuando exista una razón organizativa para mantener una secuencia visual estable entre grandes áreas documentales.

La estructura documental actual utiliza este mecanismo en las ramas principales de `documentacion/`.

La organización de alto nivel vigente es:

    documentacion/
    ├── 00-gobierno/
    ├── 01-nomenclatura/
    ├── 02-dominio/
    ├── 03-requisitos/
    ├── 04-procesos/
    ├── 05-casos-uso/
    ├── 06-arquitectura/
    ├── 07-diseno/
    ├── 08-datos/
    ├── 09-pruebas/
    ├── 10-tfg/
    └── 99-historico/

La numeración de directorios:

* tiene finalidad exclusivamente organizativa;
* no constituye un identificador documental;
* no determina la familia de los documentos contenidos;
* no implica una dependencia estricta;
* no determina necesariamente el orden de lectura;
* y no forma parte de la identidad conceptual de los documentos.

Los ceros iniciales se utilizan para mantener una ordenación visual homogénea.

La existencia de esta numeración no implica que futuras ramas deban insertarse obligatoriamente mediante una secuencia rígida. La estructura física deberá evolucionar conforme a los criterios establecidos por `ARQ-000`.

La estructura definida en este apartado deberá mantenerse coordinada con el marco general establecido por `ARQ-000`. Cuando la organización física del proyecto cambie, deberán revisarse las referencias dependientes de las rutas sin modificar innecesariamente la identidad de los documentos afectados.

### 10.4. Caracteres permitidos

Los directorios controlados por el proyecto seguirán los mismos criterios generales de compatibilidad que los nombres físicos de archivos.

Por tanto:

* no utilizarán acentos;
* no utilizarán `ñ`;
* evitarán espacios;
* evitarán caracteres especiales innecesarios;
* y utilizarán preferentemente letras minúsculas, números y guiones medios.

Por ejemplo:

`05-casos-uso/`

y no:

`05-Casos de Uso/`

### 10.5. Estabilidad de las rutas

Las rutas deberán mantenerse razonablemente estables una vez que hayan comenzado a ser referenciadas desde otros documentos.

Sin embargo, la estructura de directorios podrá modificarse cuando exista una mejora clara de organización.

Un cambio de directorio no modifica automáticamente la identidad de los documentos que contiene.

Cuando se cambie una ruta deberán revisarse:

* enlaces Markdown relativos;
* referencias externas al repositorio;
* automatizaciones;
* configuraciones;
* y cualquier otro elemento dependiente de la ubicación física.

### 10.6. Directorios e identidad documental

El nombre de un directorio no deberá incorporarse innecesariamente al identificador de los documentos que contiene.

Por ejemplo, si:

`03-requisitos/`

contiene:

`RF-001-Gestion-Alumnos.md`

no será necesario introducir el número `03` en `RF-001`.

La organización física y la identidad documental constituyen mecanismos complementarios pero independientes.

La estructura física podrá utilizar ramas para separar documentación canónica, documentación de implementación y documentación de implantaciones cuando resulte necesario. Esa separación de rutas no modificará por sí sola la familia ni el identificador estable de un documento.

Cuando se habilite una rama específica de implementación, su nombre deberá identificar la tecnología o herramienta de forma legible. Para Visual Paradigm podrá utilizarse una estructura equivalente a `documentacion/implementacion/visual-paradigm/`, mientras que los archivos propios de la herramienta deberán permanecer fuera de esa rama documental, en la ubicación de artefactos que establezca el gobierno del repositorio.

La creación material de una rama de implementación deberá realizarse cuando existan documentos que deban residir en ella; no será necesario crear directorios vacíos únicamente para anticipar trabajo futuro.

La rama `documentacion/implementacion/visual-paradigm/` se encuentra ya materializada porque contiene documentación activa. Su documento normativo transversal inicial es `NOM-004 — Implementación del modelo UML en Visual Paradigm`. Su pertenencia a la familia `NOM` deriva de su responsabilidad normativa y no de su ubicación física.

### 10.7. README como punto de entrada de una rama

Cuando una rama documental necesite orientación propia podrá disponer de un archivo:

`README.md`

Este archivo deberá explicar, según corresponda:

* finalidad de la rama;
* contenido;
* subdivisiones;
* documentos disponibles;
* relaciones;
* y recorrido recomendado.

La existencia de subdirectorios no obliga a crear un README en cada uno.

Deberá crearse cuando aporte una mejora real a la navegación o comprensión del árbol documental.

---

### 10.8. Organización interna de la rama de casos de uso

La rama:

`documentacion/05-casos-uso/`

podrá utilizar subdirectorios funcionales para facilitar la organización, revisión y navegación de los casos de uso.

La organización prevista será:

    05-casos-uso/
    ├── CU-00-indices/
    ├── CU-01-seguridad-acceso/
    ├── CU-02-personas-contactos/
    ├── CU-03-alumnos-instructores/
    ├── CU-04-titulos/
    ├── CU-05-actas/
    ├── CU-06-practicas/
    ├── CU-07-examenes/
    ├── CU-08-recursos-logistica/
    ├── CU-09-tipos-configuracion/
    ├── CU-10-economia/
    ├── CU-11-calendario/
    ├── CU-12-notificaciones/
    ├── CU-13-auditoria/
    ├── CU-14-informes-exportaciones/
    └── CU-15-administracion/

Los códigos `CU-00` a `CU-15` utilizados en estos nombres de directorio tendrán exclusivamente finalidad organizativa.

No constituirán identificadores documentales.

No formarán parte de la identidad estable de los casos de uso contenidos en dichas carpetas.

Los documentos pertenecientes a la familia `CU` utilizarán el identificador documental general definido por esta norma:

`CU-NNN`

Por ejemplo:

* `CU-001`;
* `CU-002`;
* `CU-015`;
* `CU-087`.

La pertenencia de un caso de uso a un grupo funcional se expresará mediante su ubicación física, índices, referencias y mecanismos de trazabilidad, sin incorporarla al identificador documental.

Por tanto, un caso de uso podrá trasladarse entre grupos funcionales cuando su responsabilidad lo justifique sin necesidad de modificar su identificador.

La organización funcional de los directorios tampoco determinará por sí sola:

* prioridad;
* orden de ejecución;
* dependencia;
* actor;
* proceso asociado;
* ni secuencia funcional.

Estas relaciones deberán mantenerse mediante el contenido de los casos de uso, índices y mecanismos de trazabilidad correspondientes.

La carpeta:

`CU-00-indices/`

se reservará para documentos de marco, catálogo, índices y mecanismos de navegación propios de la familia de casos de uso.

El código organizativo `CU-00` de dicha carpeta no deberá confundirse con el identificador documental:

`CU-000`

`CU-000` únicamente deberá existir si se crea un documento con conocimiento general propio que justifique el uso de `000` conforme al apartado 7 de esta norma.

Un mero índice o listado de casos de uso no justificará por sí solo la creación de `CU-000`.

La organización interna de `05-casos-uso/` podrá revisarse si durante el análisis de los casos de uso se determina que alguno de los grupos debe:

* cambiar de denominación;
* dividirse;
* fusionarse;
* incorporarse;
* o retirarse.

Dicha reorganización física no deberá modificar por sí misma los identificadores `CU-NNN` ya asignados.

---

### 10.9. Agrupación funcional de diagramas y ampliación de carpetas

La documentación canónica de diagramas podrá agruparse por ámbitos funcionales dentro de su familia cuando el volumen y la navegación lo justifiquen. El README de la familia conservará el inventario general ordenado por identificador y el mapa vigente de carpetas; el documento marco 000 permanecerá en la raíz.

La familia DA utiliza grupos numerados `01-seguridad-y-acceso`, `02-gestion-academica`, `03-planificacion-y-recursos`, `04-tipos-y-configuracion`, `05-gestion-economica`, `06-comunicaciones` y `07-auditabilidad`, detallados en el índice de actividad. Los prefijos de carpeta tienen finalidad organizativa y no forman parte de los identificadores `DA-NNN`. No se exige correspondencia entre carpetas CU, DA y DS.

Cada documento tendrá una única ubicación canónica, elegida por su objetivo principal. Las relaciones con otros ámbitos se mantendrán mediante enlaces e índices. Los nuevos documentos utilizarán un grupo existente si resulta adecuado; sólo se añadirá otra carpeta cuando aparezca un ámbito suficientemente distinto. Se utilizará el siguiente prefijo disponible sin renumerar los grupos existentes. No se crearán carpetas vacías para anticipar documentación ni se reservarán identificadores por la mera existencia de un grupo.

La organización de otras familias podrá ampliarse con el mismo criterio cuando esté justificado; por ahora DS y DC conservan sus directorios por tipo. Las guías específicas de Visual Paradigm permanecen en las carpetas por tipo de diagrama establecidas por NOM-004, sin replicar los grupos funcionales de las fuentes canónicas. La clasificación documental no impone cambios en Model Explorer.

Antes de crear cada documento se determinarán y comunicarán su carpeta y ruta física completa relativas al repositorio, junto con las de su guía cuando exista. Se actualizarán los índices correspondientes y el inventario lógico, que conserva la planificación central. Un cambio de ubicación exige actualizar enlaces salientes y entrantes, sin alterar por sí solo identificador, versión conceptual, estado documental o contenido UML. Una ampliación compatible de estas reglas puede mantener el estado Consolidado conforme a §14.5.

---

## 11. Archivos README.md

Los archivos `README.md` tendrán un tratamiento especial dentro de la documentación del proyecto.

Su función principal será actuar como punto de entrada, orientación e índice navegable para el repositorio, un área documental o una rama suficientemente relevante.

No se considerarán documentos pertenecientes a una familia documental ordinaria.

### 11.1. Función especial de README.md

Un `README.md` deberá permitir conocer rápidamente, según el ámbito en el que se encuentre:

* qué representa la rama o área;
* qué finalidad tiene;
* qué contenido puede encontrarse;
* cómo está organizado;
* qué documentos relevantes existen;
* qué relación mantiene con otras áreas;
* y cómo acceder directamente a la información.

El README deberá priorizar la navegación y comprensión inmediata.

No deberá convertirse en una copia resumida de todos los documentos existentes en su ámbito.

Cuando un conocimiento esté desarrollado formalmente en otro documento, el README deberá preferentemente:

* resumir únicamente lo necesario para orientar;
* indicar su finalidad;
* y proporcionar un enlace directo.

### 11.2. Nombre físico

Los archivos de esta naturaleza conservarán el nombre convencional:

`README.md`

No se aplicará el patrón general:

`FAMILIA-NNN-Parte-Descriptiva.md`

La utilización de `README.md` facilita su reconocimiento por:

* repositorios Git;
* plataformas de alojamiento;
* herramientas de desarrollo;
* y personas familiarizadas con estructuras habituales de proyectos software.

No deberán utilizarse variantes como:

* `Readme.md`;
* `README-01.md`;
* `README-General.md`;
* `README-Final.md`;

cuando el documento tenga la función normal de README de una ubicación.

Si existe necesidad de otro documento explicativo distinto, deberá determinarse si corresponde a una familia documental propia.

### 11.3. Identificador documental

Los archivos `README.md` no dispondrán, con carácter general, de identificador documental `XXX-NNN`.

Su identidad estará determinada por:

* su función;
* y su ubicación dentro del repositorio.

Por ejemplo:

* `/README.md`
* `/documentacion/README.md`
* `/documentacion/00-gobierno/README.md`

Cada uno es inequívoco dentro de su contexto sin necesidad de asignarle un identificador adicional.

Cuando sea necesario referenciar un README desde otro documento podrá utilizarse:

* una denominación contextual suficientemente clara;
* y un enlace relativo directo.

Por ejemplo:

`README de gobierno documental`

o:

`README de documentación`

La denominación utilizada deberá permitir reconocer su contexto sin convertirla en un identificador documental formal.

En ramas que utilicen agrupaciones funcionales, el `README.md` podrá actuar como índice del contenido de su directorio sin adquirir por ello el código organizativo de la carpeta como identificador documental.

Por ejemplo, el archivo:

`documentacion/05-casos-uso/CU-01-seguridad-acceso/README.md`

podrá servir como punto de entrada e índice navegable del grupo funcional de seguridad y acceso.

No deberá denominarse:

`CU-01.md`

ni deberá interpretarse `CU-01` como su identificador documental.

Del mismo modo:

`documentacion/05-casos-uso/CU-00-indices/README.md`

podrá actuar como punto de entrada general a la organización de casos de uso sin convertirse por ello en `CU-000`.

### 11.4. Cabecera

Los archivos `README.md` no utilizarán la cabecera documental estándar definida para los documentos identificados.

No será necesario incluir en ellos, por defecto:

* identificador;
* versión;
* estado;
* autor;
* fecha de creación;
* última revisión;
* dependencias;
* ni palabras clave.

Esta decisión pretende mantener los README como documentos ligeros de presentación y navegación.

Su evolución quedará registrada mediante Git.

Cuando sea necesario mostrar alguna información contextual específica, podrá incorporarse directamente al contenido del README sin reproducir la cabecera estándar completa.

### 11.5. Contenido mínimo

No existirá una plantilla rígida obligatoria para todos los README.

Su contenido dependerá de la complejidad y responsabilidad de la rama correspondiente.

Como criterio general, un README podrá incluir:

* título;
* propósito;
* descripción del contenido;
* estructura de la rama;
* catálogo de documentos;
* enlaces directos;
* relación con otras ramas;
* estado general;
* recomendaciones de lectura;
* y observaciones necesarias para navegación.

Un README deberá contener únicamente las secciones que aporten valor.

### 11.6. Índices y navegación

Cuando un README actúe como índice deberá proporcionar enlaces directos a los documentos que enumere siempre que estos existan.

Se preferirán enlaces Markdown relativos.

Las tablas podrán utilizarse cuando faciliten localizar información.

Por ejemplo, cuando un README actúe como catálogo de documentos identificados podrá disponer de columnas como:

| ID       | Documento          | Área      | Estado         |
|----------|--------------------|-----------|----------------|
| `RF-001` | Gestión de alumnos | Formación | En elaboración |

El nombre del documento deberá enlazar directamente al archivo correspondiente.

La tabla podrá ampliarse con otros criterios cuando aporten valor, como:

* clasificación;
* prioridad;
* naturaleza;
* normativa relacionada;
* o cualquier otro dato útil.

### 11.7. README de ramas con subdirectorios

Un README situado en una rama principal podrá indexar también documentos contenidos en sus subdirectorios.

No será necesario crear un `README.md` adicional en cada subdirectorio únicamente para acceder a su contenido.

Por ejemplo, un README situado en una rama principal podrá enlazar directamente a documentos almacenados en varios de sus subdirectorios sin necesidad de crear un README independiente en cada uno.

Se creará un nuevo `README.md` en un nivel inferior únicamente cuando exista suficiente complejidad, navegación propia o contexto adicional que justifique un punto de orientación específico.

### 11.8. Mantenimiento

Cuando se cree, mueva, sustituya o elimine documentación relevante dentro de una rama deberá revisarse, cuando exista, el `README.md` que actúe como mecanismo de navegación para dicha rama.

El objetivo será que los mecanismos de navegación existentes continúen representando correctamente el contenido disponible.

Un README desactualizado puede provocar que documentación válida resulte difícil de localizar.

Por tanto, cuando exista, su mantenimiento deberá considerarse parte del mantenimiento normal de la rama.

### 11.9. README y documentación académica

La existencia de los archivos `README.md` del proyecto no sustituye la memoria académica ni otros entregables correspondientes al TFG o a actividades académicas relacionadas con el proyecto.

Los README pertenecen a la estructura permanente de orientación y navegación del repositorio.

La documentación académica podrá utilizar, sintetizar o referenciar el conocimiento mantenido en las fuentes vigentes del proyecto, pero tendrá su propia estructura, finalidad y requisitos de presentación.

La documentación específica del TFG se mantendrá dentro de:

`documentacion/10-tfg/`

sin convertir esta ubicación física en una familia documental independiente.

Los materiales académicos históricos o sustituidos deberán tratarse conforme a las reglas generales de documentación histórica y obsoleta.

---

## 12. Cabecera documental

Los documentos pertenecientes a una familia documental identificada deberán utilizar una cabecera estándar que permita reconocer rápidamente su identidad, situación y relación con otros elementos.

La cabecera se situará inmediatamente después del título principal del documento.

Su finalidad será proporcionar metadatos esenciales sin obligar al lector a buscar esta información dentro del contenido.

### 12.1. Finalidad

La cabecera deberá permitir conocer de forma inmediata:

* qué documento se está consultando;
* cuál es su identificador;
* cuál es su versión;
* cuál es su estado;
* quién es responsable de su autoría inicial;
* cuándo se creó;
* cuándo fue revisado;
* qué contiene;
* y con qué otros documentos se relaciona.

La cabecera no deberá sustituir la introducción o propósito del documento.

Su función será proporcionar una ficha breve y uniforme.

### 12.2. Forma de representación

La cabecera se representará mediante una tabla Markdown de dos columnas:

| Campo | Valor |
|-------|-------|

Esta forma se adopta por:

* legibilidad;
* compatibilidad con Markdown;
* facilidad de edición;
* visualización clara en repositorios Git;
* y posibilidad de conversión posterior a otros formatos.

La tabla deberá aparecer inmediatamente después del encabezado principal `#`.

### 12.3. Campos obligatorios

Con carácter general, los documentos identificados deberán incluir:

| Campo                   | Obligatorio |
|-------------------------|-------------|
| Documento               | Sí          |
| Identificador           | Sí          |
| Versión                 | Sí          |
| Estado                  | Sí          |
| Autor                   | Sí          |
| Fecha de creación       | Sí          |
| Última revisión         | Sí          |
| Descripción             | Sí          |
| Documentos relacionados | Sí          |
| Dependencias            | Sí          |
| Palabras clave          | Sí          |

La obligatoriedad indica que el campo debe existir.

Cuando un campo no tenga contenido aplicable podrá utilizarse:

`—`

Esto permite mantener una estructura uniforme sin inventar información.

### 12.4. Documento

El campo **Documento** contendrá el título humano del documento.

Ejemplo:

`Nomenclatura documental`

No incluirá necesariamente el identificador, ya que este dispone de su propio campo.

### 12.5. Identificador

El campo **Identificador** contendrá el identificador documental estable.

Ejemplo:

`NOM-001`

Deberá coincidir con el identificador utilizado en el nombre físico del archivo.

En los documentos pertenecientes a la familia `CU`, el campo **Identificador** contendrá exclusivamente el identificador documental estable `CU-NNN`.

Por ejemplo:

`CU-017`

No deberá incorporarse a este campo el código del grupo funcional en el que se encuentre físicamente el documento.

Por tanto, si `CU-017` se encuentra dentro de:

`documentacion/05-casos-uso/CU-05-actas/`

su identificador continuará siendo:

`CU-017`

y no:

`CU-05-17`

La ubicación funcional podrá expresarse mediante la ruta, los índices y los mecanismos de trazabilidad correspondientes, pero no formará parte de la identidad documental.

### 12.6. Versión

El campo **Versión** indicará la versión documental vigente.

Ejemplo:

`0.1`

La sintaxis y evolución de versiones se desarrolla en el apartado 14.

### 12.7. Estado

El campo **Estado** indicará la situación actual del documento.

Ejemplo:

`En elaboración`

Los estados permitidos se desarrollan en el apartado 13.

### 12.8. Autoría

El campo **Autor** identificará a la persona o personas responsables de la creación principal del documento.

En la documentación inicial del proyecto podrá utilizarse:

`Miguel Angel Pastora Pereila`

La autoría no deberá interpretarse necesariamente como propiedad exclusiva del contenido.

En un proyecto abierto podrán existir posteriormente:

* revisores;
* colaboradores;
* mantenedores;
* o autores adicionales.

Si en el futuro resulta necesario distinguir estos roles, podrá ampliarse la cabecera o establecerse un mecanismo específico.

### 12.9. Fechas

La cabecera incluirá:

* **Fecha de creación**
* **Última revisión**

La fecha de creación deberá mantenerse estable.

La última revisión deberá actualizarse cuando se realice una modificación significativa del contenido.

No será necesario modificarla por cambios puramente mecánicos que no alteren el conocimiento representado, como:

* correcciones menores de formato;
* actualización automática de un enlace sin cambio conceptual;
* o ajustes tipográficos irrelevantes.

La forma exacta de representación de fechas será `AAAA-MM-DD`.

### 12.10. Descripción

El campo **Descripción** contendrá un resumen breve de la finalidad y contenido del documento.

Deberá permitir comprender qué encontrará el lector sin necesidad de abrir o recorrer todo el documento.

La descripción deberá ser:

* breve;
* concreta;
* descriptiva;
* y diferente de un simple duplicado del título.

### 12.11. Documentos relacionados

El campo **Documentos relacionados** identificará documentos que mantengan una relación relevante con el documento actual sin ser necesariamente necesarios para comprenderlo o mantenerlo.

Podrá incluir:

* identificadores;
* títulos;
* y enlaces Markdown cuando los documentos existan.

Ejemplos de relaciones:

* documentos del mismo ámbito;
* normas relacionadas;
* decisiones asociadas;
* documentos complementarios;
* o documentación que amplía un concepto.

### 12.12. Dependencias

El campo **Dependencias** identificará documentos cuyo contenido sea necesario para interpretar, aplicar o mantener correctamente el documento actual.

Una dependencia es una relación más fuerte que un documento simplemente relacionado.

Por ejemplo:

`NOM-001`

puede depender de:

`NOM-000`

porque debe respetar los principios generales definidos allí.

Cuando no existan dependencias se utilizará:

`—`

La diferencia entre relación y dependencia se desarrolla posteriormente en esta norma.

### 12.13. Palabras clave

El campo **Palabras clave** contendrá términos útiles para:

* clasificación;
* búsqueda;
* localización;
* indexación;
* y comprensión rápida del ámbito.

Las palabras clave no deberán reproducir indiscriminadamente todos los términos utilizados por el documento.

Se seleccionarán únicamente los más representativos.

### 12.14. Ejemplo de cabecera estándar

Una cabecera documental podrá tener la siguiente estructura:

| Campo                       | Valor                                                                                                                                        |
|-----------------------------|----------------------------------------------------------------------------------------------------------------------------------------------|
| **Documento**               | Nomenclatura documental                                                                                                                      |
| **Identificador**           | `NOM-001`                                                                                                                                    |
| **Versión**                 | 0.1                                                                                                                                          |
| **Estado**                  | En elaboración                                                                                                                               |
| **Autor**                   | Miguel Angel Pastora Pereila                                                                                                                 |
| **Fecha de creación**       | 2026-08-08                                                                                                                                   |
| **Última revisión**         | 2026-10-14 |
| **Descripción**             | Establece las convenciones utilizadas para identificar, nombrar, organizar, versionar, referenciar y relacionar los documentos del proyecto. |
| **Documentos relacionados** | `ARQ-000` · `NOM-000`                                                                                                                        |
| **Dependencias**            | `NOM-000`                                                                                                                                    |
| **Palabras clave**          | documentación, nomenclatura, identificadores, referencias                                                                                    |

### 12.15. Adaptación de la cabecera

La cabecera estándar deberá mantenerse suficientemente estable para facilitar reconocimiento y automatización.

No obstante, una familia documental podrá necesitar metadatos adicionales.

Por ejemplo, en el futuro un ADR podría necesitar información específica como:

* tipo de decisión;
* decisión sustituida;
* fecha de aceptación.

Un requisito podría necesitar:

* prioridad;
* clasificación;
* origen;
* o criterio de aceptación.

Estos campos específicos no deberán añadirse automáticamente a la cabecera común.

Podrán formar parte:

* de una sección específica del documento;
* de una tabla adicional;
* o de una cabecera especializada si finalmente se determina que aporta suficiente valor.

La cabecera estándar deberá conservar únicamente información transversal a la mayoría de documentos.

### 12.16. Fuente de verdad de la cabecera

La definición formal de la cabecera estándar corresponde a `NOM-001`.

Otros documentos, incluido `ARQ-000`, podrán referenciar esta norma pero no deberán mantener versiones independientes de la estructura completa cuando no sea necesario.

Si la cabecera estándar cambia, deberá revisarse progresivamente la documentación afectada durante la fase de construcción.

Una vez consolidada la documentación, los cambios deberán realizarse de forma controlada según el impacto correspondiente.

---

### 12.17. Índice inmediatamente posterior a la cabecera

Los documentos estructurados que dispongan de varios apartados principales deberán incluir un `## Índice` inmediatamente después de la cabecera documental y antes del contenido ordinario.

El orden recomendado y, para las guías de implementación UML, obligatorio será: `título → cabecera → índice → contenido`.

El índice deberá corresponder a la estructura vigente del documento y mantenerse actualizado cuando cambien sus apartados principales.

Las guías derivadas de implementación, aunque no constituyan una familia documental autónoma, quedan sujetas a la cabecera estándar cuando se mantengan como documentos permanentes del proyecto. Podrán añadir metadatos técnicos propios, pero no sustituir los campos generales obligatorios.

Cuando un campo obligatorio no sea aplicable se utilizará `—` en lugar de inventar un identificador u otro dato.


## 13. Estados documentales

Los documentos identificados deberán indicar su estado actual mediante el campo correspondiente de la cabecera.

El estado permite conocer el grado de madurez documental y el tratamiento esperado del contenido.

No deberá utilizarse como sustitución del control de versiones ni del historial Git.

### 13.1. Estados permitidos

Con carácter general se utilizarán los siguientes estados:

| Estado             | Significado                                                                     |
|--------------------|---------------------------------------------------------------------------------|
| **En elaboración** | Documento en construcción y susceptible de cambios frecuentes.                  |
| **En revisión**    | Documento suficientemente desarrollado para ser revisado antes de consolidarse. |
| **Consolidado**    | Documento considerado válido como referencia actual del proyecto.               |
| **Sustituido**     | Documento reemplazado por otro más reciente o adecuado.                         |
| **Obsoleto**       | Documento que ya no debe utilizarse como referencia vigente.                    |

Una familia documental podrá requerir estados adicionales cuando exista una necesidad real, pero deberán evitarse variantes innecesarias.

### 13.2. En elaboración

Un documento estará **En elaboración** mientras su contenido se encuentre en construcción activa.

Durante este estado podrá:

* modificarse libremente;
* reorganizarse;
* ampliarse;
* reducirse;
* cambiar de título;
* cambiar de ubicación;
* incorporar nuevas referencias;
* o revisar su propia estructura.

No será necesario documentar independientemente cada modificación realizada durante esta fase.

El objetivo es que el documento evolucione hasta representar de forma coherente el conocimiento actualmente aceptado.

### 13.3. En revisión

Un documento podrá pasar a **En revisión** cuando su contenido sea suficientemente completo como para someterlo a una comprobación específica antes de considerarlo referencia estable.

La revisión podrá comprobar, entre otros aspectos:

* coherencia;
* claridad;
* ausencia de contradicciones;
* trazabilidad;
* referencias;
* enlaces;
* cumplimiento de nomenclaturas;
* relación con otros documentos;
* y adecuación a fuentes externas.

El estado **En revisión** no implica necesariamente una revisión formal por varias personas.

En un proyecto individual podrá utilizarse también para señalar que el documento ha alcanzado una fase de revisión global antes de consolidarse.

### 13.4. Consolidado

Un documento estará **Consolidado** cuando se considere suficientemente estable y válido para actuar como referencia vigente del proyecto.

Consolidado no significa inmutable.

Un documento consolidado podrá modificarse cuando:

* aparezca nueva información;
* cambien requisitos;
* se detecte un error;
* exista una modificación normativa;
* cambie una decisión;
* o evolucione el proyecto.

La diferencia respecto de un documento en elaboración es que una modificación de contenido consolidado deberá valorarse teniendo en cuenta su posible impacto sobre otros elementos que dependan de él.

### 13.5. Sustituido

Un documento estará **Sustituido** cuando otro documento pase a cumplir su responsabilidad principal.

El documento sustituido deberá indicar, cuando resulte posible:

* qué documento lo sustituye;
* desde cuándo;
* y cualquier observación necesaria para interpretar referencias históricas.

Un documento sustituido no deberá utilizarse como fuente vigente para nuevos trabajos salvo que exista una razón específica para consultar su contenido histórico.

No será obligatorio eliminarlo del repositorio.

### 13.6. Obsoleto

Un documento estará **Obsoleto** cuando su contenido deje de representar correctamente el proyecto y no exista necesariamente un sustituto directo.

Podrá mantenerse cuando resulte útil para:

* trazabilidad histórica;
* comprender decisiones anteriores;
* conservar referencias antiguas;
* o documentar una fase ya finalizada.

Cuando no aporte valor histórico y su eliminación no afecte a referencias, podrá retirarse siguiendo los criterios de mantenimiento establecidos para el proyecto.

### 13.7. Transiciones entre estados

El ciclo habitual previo a la primera consolidación podrá ser:

**En elaboración → En revisión → Consolidado**

No se establece una secuencia rígida.

Por ejemplo, durante la fase inicial un documento podrá pasar directamente de **En elaboración** a **Consolidado** si no resulta útil mantener una fase diferenciada de revisión.

Una vez que un documento haya alcanzado el estado **Consolidado**, una evolución posterior de su contenido no eliminará el hecho de que ya haya existido una versión consolidada.

Cuando se prepare una modificación significativa de un documento consolidado podrá pasar temporalmente a **En revisión** mientras se valida la nueva versión.

Los trabajos preliminares sobre una futura revisión podrán realizarse mediante el sistema normal de control de versiones sin necesidad de considerar nuevamente el documento como una unidad documental no consolidada.

Desde **Consolidado** podrá pasar además a:

* **Sustituido**, cuando otro documento asuma su responsabilidad principal;
* **Obsoleto**, cuando deje de ser aplicable sin existir necesariamente un sustituto directo.

La evolución posterior de un documento consolidado deberá coordinarse con las reglas de versionado establecidas en el apartado 14.

### 13.8. Estado y validez

El estado deberá interpretarse conjuntamente con el contexto.

Un documento **En elaboración** puede contener información actualmente válida, pero todavía susceptible de reorganización.

Un documento **Consolidado** deberá considerarse la referencia preferente dentro de su ámbito, salvo que otro documento indique expresamente una condición diferente.

Los documentos **Sustituidos** u **Obsoletos** deberán identificarse claramente para evitar su utilización accidental como fuente vigente.

### 13.9. Estado de los README.md

Los archivos `README.md` no utilizarán el campo formal de estado documental.

Su contenido deberá mantenerse actualizado directamente junto con la rama que representan.

Cuando una rama se encuentre globalmente en construcción podrá indicarse esta circunstancia dentro del propio contenido del README si resulta útil para el lector.

---

## 14. Versionado documental

El versionado documental permite representar de forma breve la evolución significativa de un documento.

No sustituye al historial detallado proporcionado por Git.

Git conserva:

* modificaciones;
* autores de cambios;
* fechas;
* diferencias entre revisiones;
* y posibilidad de recuperar estados anteriores.

La versión documental expresa, en cambio, el nivel de madurez o evolución que el proyecto desea comunicar de forma explícita.

### 14.1. Formato de versión

Como criterio general se utilizará un formato de dos componentes:

`M.m`

donde:

* `M` representa la versión principal;
* `m` representa la revisión menor.

Ejemplos:

* `0.1`
* `0.2`
* `0.9`
* `1.0`
* `1.1`

Este esquema se adopta como convención documental propia del proyecto.

No deberá confundirse automáticamente con Semantic Versioning aplicado al software.

### 14.2. Versión inicial

Los documentos nuevos comenzarán normalmente en:

`0.1`

mientras se encuentren en fase de construcción.

La numeración `0.x` indicará que el documento todavía no ha alcanzado su primera versión consolidada principal.

No será obligatorio incrementar la revisión por cada modificación individual realizada durante la elaboración.

### 14.3. Cambios durante elaboración

Mientras el documento se encuentre **En elaboración**, la versión podrá mantenerse estable durante múltiples modificaciones menores.

Podrá incrementarse cuando exista una revisión suficientemente significativa que resulte útil distinguir.

Por ejemplo:

* `0.1` — estructura inicial;
* `0.2` — contenido principal desarrollado;
* `0.3` — revisión global;
* `0.9` — candidato a consolidación.

Estos valores son orientativos.

No se obliga a utilizar todas las revisiones intermedias.

El historial completo continuará estando disponible mediante Git.

### 14.4. Primera versión consolidada

Cuando un documento alcance por primera vez el estado **Consolidado**, su versión documental deberá alcanzar:

`1.0`

Esto indicará que existe una primera versión documental considerada suficientemente estable para servir como referencia vigente del proyecto.

Por tanto:

* las versiones `0.x` corresponderán a documentos que todavía no hayan alcanzado su primera consolidación;
* la primera consolidación establecerá la versión `1.0`;
* y desde esa consolidación la parte principal permanecerá siempre en `1`: `1.0`, `1.1`, `1.2` y sucesivas revisiones menores. No se volverá a `0.x`, tampoco durante una revisión posterior.

La consolidación no significa que el documento haya finalizado definitivamente ni que su contenido sea inmutable.

### 14.5. Cambios menores en documentos consolidados

Un documento consolidado podrá incrementar la parte menor cuando se realicen cambios compatibles con su responsabilidad y significado general.

Ejemplos:

* aclaraciones;
* ampliaciones;
* correcciones;
* nuevas referencias;
* incorporación de ejemplos;
* ajustes que no cambien sustancialmente la norma o responsabilidad principal.

Por ejemplo:

`1.0 → 1.1`

### 14.6. Cambios principales

La parte principal de un documento que ya haya alcanzado su primera consolidación permanecerá en `1`, también ante cambios sustanciales. Se incrementará la revisión menor cuando corresponda distinguir una nueva versión: por ejemplo, `1.3 → 1.4`. No se utilizará `2.0` ni se reiniciará la numeración en `0.x`.

Un cambio sustancial exige revisar y validar su alcance y sus dependencias conforme al procedimiento aplicable; mantener `1.x` no dispensa de esa revisión. Si la responsabilidad documental resulta realmente diferente, se valorará crear otro documento con identidad propia, sin renumerar el documento anterior como otra versión principal.

Los documentos ya consolidados que conserven por error una cabecera `0.x` se regularizarán a `1.0`, preservando identidad, contenido válido y evidencias de consolidación. Las revisiones posteriores seguirán en `1.x`. Las referencias históricas mantendrán el número utilizado entonces; la regularización de la cabecera no constituye una nueva primera consolidación ni acredita revisiones todavía pendientes.

### 14.7. Relación con Git

La versión documental y Git tienen responsabilidades distintas.

| Mecanismo              | Finalidad                                                  |
|------------------------|------------------------------------------------------------|
| **Git**                | Registrar todas las modificaciones técnicas del archivo.   |
| **Versión documental** | Comunicar hitos significativos de evolución del contenido. |

No se actualizará la versión documental en cada commit.

Tampoco será necesario crear un commit exclusivamente para cambiar una versión si no existe una modificación documental que lo justifique.

### 14.8. Historial de cambios

No será obligatorio mantener dentro de todos los documentos una tabla detallada de historial de cambios, ya que esta información se encuentra disponible mediante Git.

Podrá incluirse cuando exista una necesidad específica, por ejemplo:

* documentación publicada fuera del repositorio;
* normas cuya evolución resulte especialmente importante;
* entregables que no conserven historial Git;
* o documentos donde sea necesario resumir cambios entre versiones principales.

El historial interno no deberá convertirse en una repetición manual de todos los commits.

### 14.9. Versión y nombre físico

La versión documental no formará parte del nombre físico ordinario del archivo.

Por tanto, se utilizará:

`NOM-001-Nomenclatura-Documental.md`

y no:

`NOM-001-Nomenclatura-Documental-v0.1.md`

La versión se conservará en la cabecera.

Esto permite mantener enlaces y rutas estables cuando el contenido evolucione.

### 14.10. Versiones publicadas fuera del repositorio

Cuando un documento se exporte a otro formato o se distribuya externamente podrá resultar útil incorporar la versión en:

* portada;
* propiedades del documento;
* nombre del archivo exportado;
* o metadatos de publicación.

Por ejemplo, un PDF publicado podría identificar explícitamente que corresponde a la versión `1.2`.

La convención de publicación podrá definirse posteriormente si existe suficiente necesidad.

### 14.11. Versionado de README.md

Los archivos `README.md` no utilizarán versión documental propia.

Su evolución quedará representada mediante Git.

Cuando un README describa una versión concreta de un producto o documento deberá hacerlo explícitamente en su contenido, pero no se considerará una versión del propio README.

---

## 15. Referencias entre documentos

Las referencias entre documentos permiten relacionar unidades de conocimiento diferentes sin necesidad de duplicar su contenido.

Su utilización deberá facilitar:

* navegación;
* trazabilidad;
* reutilización de información;
* mantenimiento;
* identificación de dependencias;
* y comprensión de las relaciones existentes entre diferentes áreas del proyecto.

Una referencia documental podrá expresarse mediante:

* identificador;
* identificador y título;
* enlace Markdown;
* referencia a un apartado concreto;
* o combinación de estos mecanismos.

La forma elegida dependerá de la finalidad de la referencia.

### 15.1. Referencia por identificador

Los documentos pertenecientes a una familia documental deberán poder referenciarse mediante su identificador estable.

Ejemplos:

* `ARQ-000`
* `NOM-001`
* `RF-023`
* `ADR-005`

La referencia mediante identificador resulta especialmente adecuada para:

* tablas;
* matrices de trazabilidad;
* cabeceras;
* dependencias;
* referencias breves dentro del texto;
* y relaciones que deban permanecer conceptualmente estables aunque cambie la ubicación física del archivo.

Cuando el lector pueda no conocer el documento referenciado, deberá acompañarse preferentemente de su título.

Por ejemplo:

`NOM-001 — Nomenclatura documental`

La primera aparición significativa de un documento dentro de otro deberá intentar proporcionar suficiente contexto para identificarlo.

### 15.2. Referencia por enlace

Cuando la finalidad de la referencia incluya facilitar navegación, deberá utilizarse preferentemente un enlace Markdown al documento correspondiente.

La forma recomendada será:

`[NOM-001 — Nomenclatura documental](ruta-relativa-al-documento.md)`

El texto visible deberá permitir comprender razonablemente el destino sin depender únicamente de la ruta.

Se evitarán textos de enlace poco descriptivos como:

* `aquí`;
* `ver`;
* `enlace`;
* `documento`;

cuando pueda utilizarse directamente el título o identificador del destino.

### 15.3. Identificador y enlace

Cuando resulte útil combinar identidad estable y navegación directa, se utilizarán conjuntamente identificador, título y enlace.

Por ejemplo:

`[NOM-001 — Nomenclatura documental](NOM-001-Nomenclatura-Documental.md)`

Esta será la forma preferente en:

* README;
* índices;
* catálogos;
* documentación de gobierno;
* referencias relacionadas;
* y otros lugares donde el lector pueda necesitar acceder directamente al documento.

La ruta permite navegación.

El identificador permite mantener la identidad conceptual.

Ambos mecanismos se complementan.

### 15.4. Referencias a apartados concretos

Cuando la información relevante se encuentre en un apartado determinado de otro documento podrá enlazarse directamente a dicho apartado.

La referencia deberá indicar suficientemente:

* documento;
* y sección o contenido de destino.

Por ejemplo, conceptualmente:

`NOM-001 — §9 Nombre físico de los archivos`

Cuando la herramienta de visualización Markdown permita enlaces mediante anclas, podrá utilizarse un enlace directo al encabezado correspondiente.

Deberá evitarse depender exclusivamente del ancla cuando el identificador del documento sea necesario para mantener la trazabilidad.

### 15.5. Referencias cruzadas

Dos documentos podrán referenciarse mutuamente cuando sus responsabilidades estén relacionadas.

Esta situación no deberá considerarse necesariamente una dependencia circular.

Por ejemplo:

* una norma de nomenclatura podrá indicar qué documento arquitectónico establece un principio;
* y dicho documento arquitectónico podrá referenciar la norma que desarrolla la convención concreta.

La relación será válida siempre que cada documento mantenga claramente su propia responsabilidad y no sea necesario recorrer indefinidamente referencias circulares para conocer una regla.

### 15.6. Referencias y duplicación

Las referencias deberán utilizarse como mecanismo preferente cuando el contenido ya disponga de una fuente principal.

Por ejemplo, si `NOM-001` establece la nomenclatura documental, otro documento podrá indicar:

`Aplicar NOM-001`

sin reproducir todas sus reglas.

Podrá incluirse una explicación breve cuando resulte necesaria para comprender el contexto, pero la definición completa deberá mantenerse en su fuente principal.

### 15.7. Referencias a documentos todavía no creados

Durante la construcción del proyecto podrá detectarse la necesidad de un documento que todavía no exista.

En estos casos podrá indicarse provisionalmente:

* familia prevista;
* título provisional;
* o descripción de la futura referencia.

No deberá asignarse obligatoriamente un identificador definitivo hasta que se cree realmente el documento, salvo que exista una razón suficiente para hacerlo.

Por ejemplo:

`Pendiente de documentar la estrategia de sincronización móvil.`

será preferible a reservar arbitrariamente un identificador si todavía no se ha creado dicho documento.

La mención provisional de una posible familia o título no implicará que dicho documento haya sido aprobado, incorporado al catálogo documental ni reservado formalmente.

Cuando la necesidad se materialice, deberá comprobarse nuevamente:

* qué responsabilidad documental existe;
* qué familia vigente corresponde;
* si realmente es necesario crear un documento independiente;
* y qué identificador se encuentra disponible en ese momento.

De este modo, las referencias provisionales no condicionarán innecesariamente la evolución posterior de la documentación.

### 15.8. Estabilidad de referencias

Las referencias mediante identificador deberán considerarse más estables que las referencias basadas exclusivamente en rutas.

Cuando un archivo cambie de ubicación:

* su identificador podrá mantenerse;
* pero los enlaces relativos deberán actualizarse.

Por este motivo, los documentos de trazabilidad deberán utilizar identificadores siempre que resulte posible.

Los enlaces deberán utilizarse adicionalmente cuando aporten navegación.

Cuando un documento sea trasladado entre ramas de `documentacion/`, incluido su traslado a `99-historico/`, deberán distinguirse dos efectos diferentes:

* la identidad documental podrá mantenerse cuando continúe tratándose de la misma unidad documental;
* los enlaces Markdown dependientes de la ruta deberán revisarse y actualizarse.

El cambio de ubicación física no justificará por sí mismo:

* asignar un nuevo identificador;
* modificar la familia documental;
* crear una nueva versión conceptual;
* ni considerar sustituido el documento.

Estas consecuencias dependerán del cambio real de responsabilidad, contenido o vigencia y no únicamente de la ruta utilizada.

### 15.9. Referencias desde documentación externa

Cuando un documento publicado fuera del repositorio necesite referenciar documentación interna, deberá analizarse si la ruta relativa seguirá siendo accesible.

Por ejemplo, una memoria académica exportada a PDF no podrá depender únicamente de un enlace relativo a un archivo local que el lector no posea.

En estos casos podrá ser necesario utilizar:

* identificador documental;
* título;
* referencia al repositorio;
* enlace público;
* anexo;
* o incorporación del contenido necesario al documento publicado.

La estrategia concreta dependerá del contexto de publicación.

---

## 16. Enlaces Markdown

Los enlaces Markdown constituyen el mecanismo principal de navegación entre documentos mantenidos dentro del repositorio.

Siempre que sea posible se utilizarán enlaces relativos para evitar dependencias innecesarias de:

* rutas absolutas;
* ubicación concreta del repositorio;
* equipo de trabajo;
* sistema operativo;
* o dirección pública del repositorio remoto.

### 16.1. Enlaces relativos

Los documentos internos utilizarán preferentemente rutas relativas al archivo desde el que se realiza el enlace.

Por ejemplo, desde un documento situado en:

`documentacion/00-gobierno/`

hacia el README de la misma rama podrá utilizarse:

`[Gobierno documental](README.md)`

Cuando sea necesario acceder al README general de documentación podrá utilizarse, según la ubicación del documento:

`[Documentación del proyecto](../README.md)`

La ruta concreta dependerá siempre de la ubicación real del archivo origen y del destino.

La utilización de rutas relativas permite mantener la navegación tanto:

* en el repositorio remoto;
* como en una copia local;
* y evita introducir dependencias innecesarias respecto de la ubicación absoluta del proyecto.

### 16.2. Enlaces a documentos

Cuando el destino sea un documento concreto, deberá enlazarse preferentemente el archivo y no únicamente la carpeta que lo contiene.

Por ejemplo:

`[NOM-001 — Nomenclatura documental](NOM-001-Nomenclatura-Documental.md)`

será preferible a un enlace genérico hacia:

`01-nomenclatura/`

cuando el objetivo real sea consultar `NOM-001`.

Cuando el destino conceptual sea una rama completa y esta disponga de un `README.md` que actúe como punto de entrada, deberá enlazarse preferentemente dicho archivo.

Si la rama no dispone de `README.md`, podrá enlazarse o referenciarse mediante el mecanismo que represente mejor el destino real, sin crear un README únicamente para disponer de un enlace.

### 16.3. Enlaces a apartados

Podrán utilizarse enlaces hacia encabezados concretos cuando resulte útil dirigir al lector directamente al contenido relevante.

Estos enlaces deberán utilizarse con prudencia porque las anclas pueden depender de:

* texto exacto del encabezado;
* normalización de caracteres;
* herramienta utilizada para renderizar Markdown;
* y modificaciones posteriores del título.

Cuando un enlace a apartado tenga importancia para la trazabilidad deberá mantenerse también una referencia textual mediante identificador y sección.

### 16.4. Enlaces desde README.md

Los archivos `README.md`, cuando existan, deberán utilizar enlaces directos cuando estos aporten navegación hacia elementos como:

* documentos;
* subramas relevantes;
* artefactos;
* documentación externa;
* y otras áreas relacionadas.

Cuando un documento todavía no exista no deberá crearse un enlace roto únicamente para reservar su posición.

Podrá indicarse:

`Pendiente de creación`

hasta que exista el destino real.

Una vez creado deberá sustituirse por su enlace correspondiente.

### 16.5. Texto visible del enlace

El texto visible deberá ser suficientemente descriptivo.

Se preferirá:

`[NOM-001 — Nomenclatura documental](...)`

frente a:

`[Ver aquí](...)`

Cuando se enlace un `README.md` podrá utilizarse una denominación contextual:

`[Documentación del proyecto](../README.md)`

en lugar de:

`[README.md](../README.md)`

Esto permite que el lector conozca la finalidad del destino sin convertir el nombre contextual en un identificador documental formal.

### 16.6. Enlaces externos

Los enlaces hacia recursos externos deberán utilizar la dirección oficial o más estable disponible cuando sea posible.

Se dará preferencia a:

* organismo responsable;
* documentación oficial;
* estándar original;
* editorial;
* institución académica;
* o fuente primaria;

frente a copias o reproducciones de terceros.

Una URL externa no deberá considerarse por sí sola una referencia bibliográfica suficiente cuando el contenido necesite ser citado formalmente.

### 16.7. Enlaces rotos

Los enlaces deberán revisarse periódicamente.

Se prestará especial atención cuando:

* se renombren archivos;
* se muevan documentos;
* se reorganice una rama;
* desaparezcan recursos externos;
* o se actualicen fuentes.

Un enlace externo roto no implica necesariamente que la referencia bibliográfica haya perdido todo su valor si se dispone de información suficiente para identificar la fuente.

Cuando una fuente web deje de estar disponible deberá valorarse:

* localizar su nueva dirección;
* utilizar una fuente oficial equivalente;
* mantener la referencia histórica indicando su situación;
* o sustituirla si deja de ser útil.

### 16.8. Rutas locales absolutas

No deberán utilizarse en la documentación compartida rutas absolutas dependientes de un equipo concreto, por ejemplo:

`C:\Usuarios\...`

o cualquier otra ruta local equivalente.

Cuando sea necesario explicar una ubicación se utilizará preferentemente:

* una ruta relativa al repositorio;
* una ruta conceptual;
* o un ejemplo claramente identificado como tal.

Esto permite que la documentación pueda utilizarse en otras máquinas y entornos.

### 16.9. Enlaces y renombrado de archivos

Cuando se modifique el nombre físico de un archivo deberán revisarse todos los enlaces que utilicen su antigua ruta.

Durante la fase de elaboración será preferible realizar los cambios de nomenclatura necesarios antes de que exista una gran cantidad de referencias externas.

Una vez consolidada la documentación, los cambios de ruta deberán analizarse teniendo en cuenta su impacto.

La misma regla se aplicará cuando se reorganice la estructura de directorios.

En particular, cuando un documento sea trasladado desde una estructura anterior hacia las ramas activas definidas por `ARQ-000`, deberán revisarse los enlaces relativos que:

* apunten al documento trasladado;
* partan del propio documento hacia otros destinos;
* aparezcan en `README.md`;
* formen parte de índices o catálogos;
* o se encuentren en documentación relacionada.

No deberán mantenerse rutas antiguas únicamente para evitar actualizar enlaces cuando dichas rutas hayan dejado de formar parte de la estructura documental vigente.

Cuando el documento trasladado conserve su identidad, las referencias mediante identificador podrán mantenerse sin modificación.

---

## 17. Referencias externas y bibliográficas

Las fuentes externas utilizadas para fundamentar la documentación deberán poder identificarse de forma suficientemente precisa para permitir su consulta, evaluación y trazabilidad.

Entre estas fuentes podrán encontrarse:

* páginas web;
* documentación oficial;
* estándares;
* especificaciones;
* libros;
* artículos;
* publicaciones académicas;
* normativa;
* documentación de herramientas;
* manuales técnicos;
* y otros materiales externos relevantes.

La existencia de una URL no sustituirá, cuando resulte necesario, la identificación adecuada de la fuente.

### 17.1. Finalidad

Las referencias externas tendrán como objetivos:

* identificar el origen de una información;
* fundamentar una convención;
* justificar una decisión;
* permitir comprobar una afirmación;
* reconocer la autoría original;
* facilitar ampliación de información;
* y permitir revisar posteriormente si una fuente ha cambiado.

No deberán incorporarse referencias únicamente para aumentar artificialmente la bibliografía.

Cada fuente deberá tener una relación real con el contenido documentado.

### 17.2. Sistema de referencias

El proyecto deberá utilizar un sistema coherente de referencias externas.

La norma bibliográfica definitiva deberá determinarse teniendo en cuenta:

* requisitos académicos aplicables;
* necesidades de la memoria del proyecto;
* claridad;
* capacidad para citar documentación técnica;
* páginas web;
* estándares;
* normativa;
* y compatibilidad con futuras publicaciones.

Mientras no exista una exigencia académica específica, no se considerará cerrado un estilo concreto como:

* UNE-ISO 690;
* APA;
* IEEE;
* u otro sistema bibliográfico.

Una vez adoptado un sistema, deberá aplicarse de forma coherente dentro del ámbito para el que haya sido definido.

### 17.3. Identificador de referencia

Cuando una referencia necesite utilizarse varias veces dentro de un documento se utilizará el mecanismo de identificación establecido por el sistema bibliográfico adoptado.

Mientras dicho sistema no haya sido definido, no se establece un identificador interno adicional del proyecto para las referencias externas.

### 17.4. Fuentes web

Una referencia web deberá incluir, siempre que la información esté disponible:

* autor o entidad responsable;
* título de la página o recurso;
* sitio o entidad editora;
* fecha de publicación o actualización, cuando exista;
* URL;
* y fecha de consulta.

La fecha de consulta será especialmente importante cuando el contenido pueda modificarse con el tiempo.

Deberá preferirse la página específica que sustenta la información frente a la página principal genérica del sitio.

Por ejemplo, una referencia a una convención determinada deberá dirigir preferentemente al apartado oficial donde dicha convención esté documentada.

### 17.5. Libros y publicaciones

Las referencias bibliográficas de libros deberán permitir identificar, cuando corresponda:

* autor o autores;
* título;
* edición;
* editorial;
* lugar de publicación cuando lo requiera el estilo;
* año;
* ISBN cuando resulte útil;
* capítulo;
* y páginas relevantes.

Las publicaciones académicas podrán requerir además:

* título de la revista o publicación;
* volumen;
* número;
* páginas;
* DOI;
* u otros identificadores.

Los datos concretos utilizados dependerán del estilo bibliográfico finalmente adoptado.

### 17.6. Estándares y especificaciones

Cuando una regla o diseño se fundamente en un estándar o especificación deberá identificarse, cuando esté disponible:

* organismo responsable;
* nombre del estándar;
* identificador oficial;
* versión;
* fecha;
* sección o apartado relevante;
* y dirección oficial cuando exista una publicación accesible mediante web.

Cuando existan diferentes versiones, deberá quedar claro cuál ha sido utilizada como referencia.

Una actualización del estándar no deberá modificar automáticamente la documentación del proyecto.

Primero deberá analizarse el impacto de la nueva versión.

### 17.7. Documentación oficial de tecnologías

Cuando una convención o decisión técnica se fundamente en la documentación de una tecnología, framework o herramienta se preferirá la documentación publicada por sus responsables.

La referencia deberá intentar identificar:

* organización responsable;
* tecnología o herramienta;
* página o documento concreto;
* versión aplicable cuando resulte relevante;
* URL;
* y fecha de consulta.

Las fuentes comunitarias podrán utilizarse cuando:

* no exista documentación oficial suficiente;
* aporten una explicación especialmente útil;
* representen una convención consolidada;
* o permitan complementar otras fuentes.

En esos casos deberá quedar clara su naturaleza no oficial.

### 17.8. Fuentes comunitarias y no oficiales

Las fuentes no oficiales podrán constituir referencias válidas cuando aporten información relevante.

Su utilización deberá valorar:

* autoría;
* experiencia del autor;
* fecha;
* mantenimiento;
* coherencia con fuentes oficiales;
* aceptación de la práctica;
* y adecuación al proyecto.

Por ejemplo, una página dedicada a nomenclatura de componentes Swing podrá utilizarse como referencia comunitaria para estudiar prefijos de componentes, pero no deberá presentarse como norma oficial de Java si no lo es.

Cuando sea posible se contrastará con documentación oficial u otras fuentes reconocidas antes de consolidar la convención correspondiente.

### 17.9. Fecha de consulta

Las fuentes web deberán registrar la fecha en la que fueron consultadas cuando resulte relevante.

Esta información permite conocer el contexto temporal de una referencia cuyo contenido pueda cambiar posteriormente.

La fecha de consulta no sustituye:

* fecha de publicación;
* fecha de actualización;
* ni versión.

Son datos diferentes y podrán coexistir.

### 17.10. Referencias desde el contenido

Una fuente deberá poder relacionarse con la regla, afirmación o decisión que fundamenta.

No será suficiente incluir una larga bibliografía final si resulta imposible determinar qué fuente se utilizó para cada parte relevante.

Dependiendo del estilo adoptado podrán utilizarse:

* referencias numeradas;
* autor y año;
* notas;
* identificadores internos;
* o cualquier mecanismo compatible con el formato documental.

Las referencias deberán mantenerse suficientemente próximas al contenido que sustentan para permitir reconocer su relación.

### 17.11. Apartado final de referencias

Los documentos que utilicen fuentes externas deberán incluir, cuando sea necesario, un apartado final como:

`Referencias normativas y bibliográficas`

o una denominación equivalente apropiada al contenido.

La relación deberá incluir únicamente fuentes realmente utilizadas.

No será obligatorio que todos los documentos tengan bibliografía.

Por ejemplo, un documento que contenga exclusivamente una decisión interna del proyecto podrá no necesitar referencias externas.

### 17.12. Fuentes normativas y regulatorias

La normativa jurídica, administrativa o regulatoria utilizada por el proyecto podrá requerir información específica diferente de una referencia bibliográfica ordinaria.

Según corresponda, podrá resultar necesario identificar:

* organismo emisor;
* denominación oficial;
* número o identificador de la disposición;
* fecha;
* publicación oficial;
* ámbito de aplicación;
* vigencia;
* versión o modificación aplicable;
* URL oficial;
* y otros datos relevantes.

La normativa constituye un ámbito de conocimiento y de referencia del proyecto, pero no implica por sí misma la existencia de una familia documental independiente.

La forma detallada de documentar requisitos, reglas, decisiones o consecuencias derivadas de una fuente normativa corresponderá al documento y a la familia responsables de representar dicho conocimiento.

`NOM-001` establece únicamente los principios generales para identificar y referenciar correctamente las fuentes externas.

### 17.13. Copias locales de fuentes externas

Cuando el proyecto conserve una copia local de un documento externo, esta deberá mantenerse diferenciada de la documentación propia.

La referencia deberá permitir conocer:

* fuente original;
* procedencia;
* versión;
* fecha cuando corresponda;
* y ubicación de la copia conservada.

La existencia de una copia local no deberá eliminar la referencia a la fuente original.

Cuando resulte posible se conservará además el enlace oficial.

### 17.14. Fuentes no disponibles posteriormente

Una fuente web puede cambiar de dirección o dejar de estar disponible.

Cuando esto ocurra deberá valorarse:

* buscar su nueva ubicación oficial;
* localizar una versión equivalente;
* mantener la referencia histórica;
* utilizar una copia local legítimamente conservada;
* o sustituirla por una fuente más adecuada.

No deberá eliminarse automáticamente una referencia únicamente porque su enlace deje de funcionar si continúa teniendo valor para comprender el origen de una decisión.

### 17.15. Referencias académicas y documentación permanente del proyecto

La bibliografía utilizada en la memoria académica podrá contener fuentes que no resulte necesario reproducir en todos los documentos internos del proyecto.

De igual forma, la documentación interna podrá utilizar referencias técnicas muy específicas que posteriormente se agrupen, adapten o seleccionen para la memoria académica.

Por tanto deberán diferenciarse:

* bibliografía y referencias de cada documento fuente;
* catálogo general de fuentes del proyecto cuando exista;
* y bibliografía final de la memoria académica.

La memoria podrá construirse utilizando las fuentes ya identificadas durante el desarrollo, evitando tener que reconstruir posteriormente su procedencia.

### 17.16. Fuente consultada y regla adoptada

Deberá mantenerse la diferencia entre:

**Fuente consultada**

Documento externo utilizado para estudiar una práctica, estándar o recomendación.

**Regla adoptada**

Convención que el proyecto decide utilizar finalmente.

Una fuente podrá:

* adoptarse íntegramente;
* utilizarse parcialmente;
* complementarse con otras;
* adaptarse;
* o descartarse.

La documentación deberá evitar afirmar que una regla procede de una fuente cuando realmente sea una decisión propia del proyecto.

---

## 18. Documentos relacionados y dependencias

Los documentos del proyecto podrán mantener diferentes tipos de relación entre sí.

No toda relación implica dependencia.

Distinguir correctamente ambos conceptos permitirá:

* mantener trazabilidad;
* evitar duplicidades;
* conocer qué documentos deben revisarse conjuntamente;
* comprender qué documentos pueden consultarse de forma independiente;
* y reducir el riesgo de introducir relaciones artificiales entre unidades documentales.

La cabecera estándar permitirá indicar de forma resumida estas relaciones mediante los campos **Documentos relacionados** y **Dependencias**.

### 18.1. Documento relacionado

Un documento relacionado mantiene una conexión relevante con otro documento, pero no resulta necesariamente imprescindible para comprenderlo o aplicarlo.

Podrán considerarse documentos relacionados aquellos que:

* traten un ámbito complementario;
* amplíen una materia;
* documenten una decisión asociada;
* describan otra perspectiva del mismo problema;
* compartan conceptos;
* mantengan trazabilidad;
* o resulten útiles para ampliar la comprensión.

Por ejemplo, `NOM-001` puede estar relacionado con:

* `ARQ-000`, por pertenecer al marco de gobierno documental;
* `NOM-002`, por formar parte del mismo sistema de nomenclatura;
* `NOM-003`, por compartir principios generales de identificación;
* o futuros ADR que expliquen decisiones relevantes de nomenclatura.

La relación no implica que dichos documentos deban leerse previamente para comprender las reglas principales de `NOM-001`.

### 18.2. Dependencia documental

Existe una dependencia documental cuando un documento necesita apoyarse en otro para:

* interpretar correctamente sus reglas;
* aplicar un principio;
* comprender una definición;
* conocer una convención;
* o mantener coherencia con una fuente interna superior.

Por ejemplo, `NOM-001` depende de `NOM-000` porque la norma especializada debe respetar los principios generales definidos en la norma raíz de nomenclatura.

Una dependencia deberá utilizarse únicamente cuando exista una relación real suficientemente fuerte.

No deberá declararse como dependencia un documento únicamente porque:

* trate un tema similar;
* se encuentre en la misma carpeta;
* haya sido creado anteriormente;
* o resulte interesante como lectura complementaria.

### 18.3. Diferencia entre relación y dependencia

La diferencia puede resumirse de la siguiente forma:

| Tipo            | Pregunta principal                                                                            |
|-----------------|-----------------------------------------------------------------------------------------------|
| **Relacionado** | ¿Este documento aporta contexto, complementa o se conecta con el actual?                      |
| **Dependencia** | ¿El documento actual necesita realmente al otro para interpretarse o aplicarse correctamente? |

Por ejemplo:

`NOM-001` y `NOM-003`

pueden estar relacionados porque ambos forman parte de la nomenclatura del proyecto.

Sin embargo, `NOM-003` no tendrá necesariamente que ser una dependencia de `NOM-001`.

En cambio:

`NOM-001` → `NOM-000`

sí representa una dependencia porque `NOM-001` especializa y debe respetar la norma general.

### 18.4. Dirección de la dependencia

Las dependencias tendrán dirección.

Si:

`Documento A` depende de `Documento B`

esto no implica automáticamente que:

`Documento B` dependa de `Documento A`.

El documento B podrá, no obstante, mantener una relación con A.

Por ejemplo:

* `NOM-001` depende de `NOM-000`.
* `NOM-000` podrá relacionarse con `NOM-001` como norma especializada.

La dirección de la dependencia deberá reflejar qué documento necesita al otro.

### 18.5. Dependencias múltiples

Un documento podrá depender de varios documentos cuando exista una necesidad real.

Por ejemplo, un documento de diseño podría depender simultáneamente de:

* un requisito;
* una regla de negocio;
* una norma de nomenclatura;
* y una decisión arquitectónica.

Las dependencias deberán mantenerse limitadas a las realmente necesarias.

Un número excesivo de dependencias puede indicar:

* acoplamiento documental demasiado alto;
* mala distribución de responsabilidades;
* duplicación;
* o necesidad de revisar la estructura documental.

### 18.6. Dependencias circulares

Deberán evitarse dependencias documentales circulares.

Por ejemplo:

`Documento A → depende de B`

`Documento B → depende de A`

puede indicar que las responsabilidades están incorrectamente separadas.

No obstante, dos documentos podrán mantener referencias cruzadas sin que exista dependencia circular.

La diferencia se encuentra en que cada uno deberá poder conservar su propia responsabilidad sin necesitar al otro para definir su contenido básico.

Cuando aparezca una dependencia circular deberá analizarse si:

* existe una fuente común que debería extraerse;
* las responsabilidades deben redistribuirse;
* uno de los documentos debería ser principal;
* o la relación es realmente de complementariedad y no de dependencia.

### 18.7. Representación en la cabecera

Los documentos identificados utilizarán los campos:

* **Documentos relacionados**
* **Dependencias**

Las referencias deberán utilizar preferentemente:

* identificador;
* título cuando resulte útil;
* y enlace cuando el documento exista.

Por ejemplo:

| Campo                       | Valor                             |
|-----------------------------|-----------------------------------|
| **Documentos relacionados** | `ARQ-000` · `NOM-002` · `NOM-003` |
| **Dependencias**            | `NOM-000`                         |

Cuando no existan dependencias deberá utilizarse:

`—`

### 18.8. Revisión de dependencias

Cuando un documento cambie significativamente deberán revisarse sus dependencias y los documentos que dependan de él.

Esto será especialmente importante cuando cambie un documento:

* normativo;
* arquitectónico;
* de nomenclatura;
* de requisitos;
* de reglas de negocio;
* o cualquier otra fuente utilizada por varios documentos.

La trazabilidad deberá permitir identificar progresivamente estos impactos.

El traslado de un documento a `99-historico/` obligará además a revisar las relaciones documentales activas que lo utilicen.

Cuando un documento vigente mantenga como dependencia un documento que haya pasado a histórico deberá comprobarse si:

* existe un documento vigente que haya asumido su responsabilidad;
* la dependencia debe sustituirse por otra;
* la relación debe convertirse únicamente en referencia histórica;
* o existe una incoherencia documental que deba corregirse.

Como criterio general, un documento vigente no deberá depender normativamente de un documento histórico cuando exista una fuente vigente que haya asumido esa responsabilidad.

La documentación histórica podrá mantenerse como documento relacionado cuando resulte útil para comprender:

* evolución;
* antecedentes;
* decisiones anteriores;
* migraciones;
* o trazabilidad histórica.

Esta relación no deberá convertir nuevamente el documento histórico en fuente vigente.

---

## 19. Documentos sustituidos y obsoletos

La evolución del proyecto podrá hacer que determinados documentos dejen de ser la referencia vigente.

Cuando esto ocurra deberá distinguirse entre:

* documentos sustituidos;
* documentos obsoletos;
* y documentos que pueden eliminarse sin necesidad de conservación histórica.

La conservación de documentación anterior deberá responder a un valor real de trazabilidad y no a la acumulación indiscriminada de archivos.

### 19.1. Sustitución

Un documento estará sustituido cuando otro documento asuma total o principalmente su responsabilidad.

El documento anterior deberá cambiar su estado a:

**Sustituido**

y deberá indicar, cuando corresponda:

* documento sustituto;
* identificador;
* título;
* motivo general;
* fecha o versión desde la que deja de ser vigente.

El nuevo documento podrá indicar igualmente qué documento sustituye.

Por ejemplo:

| Campo              | Valor                            |
|--------------------|----------------------------------|
| **Estado**         | Sustituido                       |
| **Sustituido por** | `ADR-021 — Nueva estrategia ...` |

El campo específico podrá incorporarse en una sección del documento si no forma parte de la cabecera estándar.

### 19.2. Documento sustituto

El documento sustituto recibirá un nuevo identificador cuando represente una nueva unidad documental.

No deberá reutilizarse el identificador del documento anterior si:

* cambia sustancialmente la responsabilidad;
* debe conservarse la referencia histórica;
* existen elementos asociados que necesitan distinguir ambas versiones conceptuales;
* o la sustitución tiene relevancia para la trazabilidad.

Cuando simplemente evolucione el mismo documento sin cambiar su identidad, deberá utilizarse el sistema de versiones en lugar de crear un nuevo identificador.

### 19.3. Obsolescencia

Un documento estará obsoleto cuando haya dejado de ser aplicable pero no exista necesariamente un sustituto directo.

Por ejemplo, podrá quedar obsoleto un documento relativo a:

* una tecnología abandonada;
* una funcionalidad retirada;
* una fase histórica;
* un procedimiento eliminado;
* o una integración que ya no exista.

El documento deberá cambiar su estado a:

**Obsoleto**

y explicar, cuando resulte necesario, el motivo de la obsolescencia.

### 19.4. Conservación histórica

Los documentos sustituidos u obsoletos podrán conservarse cuando aporten valor para:

* conocer la evolución del proyecto;
* interpretar decisiones anteriores;
* entender versiones históricas;
* mantener trazabilidad;
* estudiar migraciones;
* interpretar documentación publicada;
* o justificar cambios.

La conservación deberá estar especialmente justificada cuando existan referencias hacia el documento desde:

* ADR;
* documentación académica;
* versiones publicadas;
* documentación técnica histórica;
* o integraciones anteriores.

### 19.5. Eliminación de documentos

Un documento podrá eliminarse cuando:

* se haya creado por error;
* no haya sido utilizado;
* no tenga referencias;
* no aporte valor histórico;
* sea una duplicación innecesaria;
* o se encuentre todavía en una fase temprana de construcción.

La eliminación deberá realizarse con mayor prudencia una vez que el documento haya:

* sido consolidado;
* recibido referencias;
* sido publicado;
* o formado parte de entregables.

Git podrá conservar el historial técnico aunque el archivo deje de existir en la versión actual del repositorio.

### 19.6. Documentación histórica

La documentación que haya dejado de formar parte de las fuentes vigentes podrá conservarse cuando aporte valor histórico, de trazabilidad o de consulta.

La ubicación canónica destinada a este contenido será:

`documentacion/99-historico/`

La documentación conservada en esta rama no deberá utilizarse como fuente vigente por defecto.

Podrán trasladarse a `99-historico/`, cuando resulte apropiado:

* documentos sustituidos;
* documentos obsoletos;
* versiones anteriores conservadas únicamente para consulta;
* documentación procedente de estructuras anteriores del proyecto;
* documentación anterior utilizada como base para reconstruir o revisar el diseño;
* materiales que permitan interpretar decisiones históricas;
* y otras fuentes internas que hayan dejado de formar parte de la documentación activa.

El traslado a `99-historico/` no sustituirá, cuando corresponda, la identificación del estado documental.

Un documento identificado que se conserve como histórico deberá mantener su identificador cuando continúe representando la misma unidad documental y podrá indicar, según corresponda:

* **Sustituido**;
* **Obsoleto**;
* documento vigente que haya asumido su responsabilidad;
* motivo de conservación;
* o cualquier otra información necesaria para comprender su situación.

La documentación histórica no deberá modificarse para aparentar conformidad con las decisiones actuales cuando su valor consista precisamente en conservar el estado anterior del proyecto.

Cuando sea necesario recuperar conocimiento contenido en documentación histórica, dicho conocimiento deberá:

1. contrastarse con las fuentes canónicas vigentes;
2. determinar si continúa siendo válido;
3. incorporarse, cuando proceda, al documento activo responsable;
4. y quedar sometido desde ese momento a las reglas de la documentación vigente.

La documentación histórica podrá utilizarse como fuente de contraste, antecedente o apoyo para reconstruir conocimiento, pero no prevalecerá sobre una decisión consolidada en la documentación activa.

Los documentos históricos deberán mantenerse claramente diferenciados de la documentación vigente para reducir el riesgo de utilizar accidentalmente información superada.

La existencia de contenido en `99-historico/` tampoco obligará a conservar indefinidamente cualquier archivo anterior. La conservación deberá responder a un valor real de:

* trazabilidad;
* conocimiento;
* justificación;
* interpretación histórica;
* o recuperación de trabajo previo.

Los duplicados sin valor diferencial, archivos creados por error y materiales sin utilidad histórica podrán eliminarse conforme a las reglas de esta norma.

### 19.7. Referencia al documento vigente

Cuando un documento sustituido continúe disponible deberá facilitar el acceso al documento vigente.

Se deberá incluir preferentemente:

* identificador;
* título;
* enlace relativo cuando sea posible.

El lector deberá poder reconocer inmediatamente que el documento consultado no es la fuente actual.

Cuando un documento histórico sea utilizado durante una revisión de la documentación activa, las nuevas referencias no deberán apuntar al documento histórico como fuente normativa si existe un documento vigente que haya asumido esa responsabilidad.

Cuando resulte necesario citar expresamente el antecedente histórico, deberá quedar clara su condición mediante el contexto de la referencia.

La documentación activa deberá referenciar preferentemente:

* la fuente canónica vigente;
* el documento que haya asumido la responsabilidad;
* o el identificador estable correspondiente.

La referencia al antecedente histórico podrá mantenerse adicionalmente cuando aporte valor para comprender la evolución o justificar una decisión.

### 19.8. Mecanismos de navegación e índices

Los índices, catálogos y archivos `README.md` existentes deberán reflejar preferentemente la documentación vigente.

Los documentos sustituidos u obsoletos no deberán aparecer mezclados sin diferenciación con documentos activos.

Cuando resulte necesario conservarlos en un índice deberán identificarse claramente mediante su estado o situación documental.

Por ejemplo:

| ID        | Documento           | Estado      |
|-----------|---------------------|-------------|
| `ADR-005` | Estrategia anterior | Sustituido  |
| `ADR-018` | Estrategia vigente  | Consolidado |

La existencia de documentación histórica no obliga a crear un `README.md` específico si los mecanismos de navegación existentes resultan suficientes.

---

## 20. Excepciones

Las reglas establecidas en `NOM-001` deberán aplicarse a la documentación controlada por el proyecto salvo que exista una razón suficientemente justificada para utilizar una forma diferente.

Las excepciones deberán mantenerse limitadas y no deberán convertirse en un mecanismo para evitar las convenciones generales por preferencias individuales.

### 20.1. Excepciones justificadas

Una excepción podrá considerarse justificada cuando sea necesaria por:

* compatibilidad;
* requisitos externos;
* convenciones obligatorias de una herramienta;
* estándares;
* formatos impuestos;
* documentación heredada;
* integraciones;
* necesidades académicas;
* o cualquier otra restricción real.

Cuando la excepción tenga carácter recurrente deberá analizarse si corresponde modificar la propia norma.

### 20.2. Documentos externos

Los documentos externos conservados por el proyecto no estarán obligados a utilizar la nomenclatura documental interna.

Por ejemplo, podrán conservar su nombre original:

* documentos oficiales;
* PDFs ministeriales;
* normativa;
* manuales;
* documentación de proveedores;
* especificaciones;
* plantillas;
* o publicaciones externas.

Esto permite mantener:

* correspondencia con la fuente;
* trazabilidad;
* identificación oficial;
* y facilidad para comprobar su procedencia.

Podrá utilizarse una organización de carpetas propia del proyecto sin modificar necesariamente el nombre del archivo original.

### 20.3. Archivos impuestos por herramientas

Algunas herramientas, plataformas o formatos pueden requerir nombres específicos.

Entre ellos podrán encontrarse:

* `README.md`;
* archivos de configuración;
* archivos de construcción;
* manifiestos;
* archivos de control de versiones;
* documentos generados automáticamente;
* u otros nombres reconocidos por una herramienta.

Cuando el nombre sea necesario para garantizar el funcionamiento esperado deberá conservarse aunque no cumpla la convención ordinaria `FAMILIA-NNN-Parte-Descriptiva.ext`.

Estos archivos deberán considerarse excepciones técnicas previstas, no inconsistencias.

### 20.4. Compatibilidad histórica

Podrán mantenerse nombres anteriores cuando renombrarlos provoque un impacto desproporcionado sobre:

* enlaces;
* documentación publicada;
* contratos;
* automatizaciones;
* integraciones;
* scripts;
* o trazabilidad histórica.

Esta excepción deberá aplicarse especialmente con prudencia una vez que el proyecto tenga usuarios o elementos asociados externos.

Durante la fase actual de construcción se preferirá corregir las nomenclaturas antes de consolidarlas cuando resulte razonable.

### 20.5. Documentación académica

Los entregables específicos del TFG u otros trabajos académicos relacionados con el proyecto podrán estar sujetos a:

* plantillas;
* nombres;
* formatos;
* estructuras;
* normas bibliográficas;
* requisitos de entrega;
* o instrucciones académicas;

que no coincidan completamente con las convenciones internas del repositorio.

En estos casos prevalecerán los requisitos académicos para el artefacto de entrega correspondiente.

Esto no obligará a modificar la nomenclatura de las fuentes permanentes del proyecto.

La documentación académica podrá construirse utilizando las fuentes vigentes mantenidas en el repositorio y se organizará dentro de:

`documentacion/10-tfg/`

cuando corresponda a la documentación interna del TFG.

Una copia destinada a entrega podrá utilizar un nombre, estructura o formato exigido externamente sin modificar por ello la identidad documental de las fuentes originales.

### 20.6. Copias exportadas

Los archivos generados a partir de documentación Markdown podrán utilizar nombres distintos cuando sea necesario identificar:

* formato;
* versión;
* fecha;
* idioma;
* publicación;
* entrega;
* o destinatario.

Por ejemplo, una copia PDF destinada a una entrega concreta podrá incorporar información adicional en su nombre.

El archivo fuente Markdown deberá mantener su nomenclatura ordinaria.

### 20.7. Excepciones temporales

Durante la construcción podrá mantenerse temporalmente un archivo que no cumpla todavía la convención vigente si:

* se encuentra pendiente de revisión;
* procede de documentación anterior;
* está siendo migrado;
* o su modificación inmediata interrumpiría innecesariamente el trabajo.

Estas excepciones deberán corregirse progresivamente cuando el documento vuelva a revisarse.

No deberán considerarse automáticamente una nueva convención.

### 20.8. Documentación de una excepción

Las excepciones relevantes deberán poder explicar:

* regla general;
* elemento afectado;
* causa;
* alcance;
* y, cuando proceda, duración prevista.

No será necesario crear un ADR para cada excepción.

Se utilizará un ADR cuando la excepción tenga suficiente relevancia, impacto o controversia como para justificar la conservación de su razonamiento.

---

## 21. Ejemplos de aplicación

Los siguientes ejemplos muestran la aplicación de las convenciones definidas por `NOM-001`.

Los ejemplos deberán mantenerse alineados con las reglas vigentes.

Cuando una regla cambie deberán revisarse los ejemplos afectados.

### 21.1. Documento de arquitectura

**Identificador**

`ARQ-000`

**Título**

`Marco de documentación y gobierno de la arquitectura`

**Nombre físico**

`ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md`

**Ejemplo ilustrativo de cabecera**

Los valores de versión, estado y fechas utilizados a continuación tienen finalidad exclusivamente ilustrativa y no pretenden reproducir necesariamente la situación vigente de `ARQ-000`.

| Campo                       | Valor                                                                                                                               |
|-----------------------------|-------------------------------------------------------------------------------------------------------------------------------------|
| **Documento**               | Marco de documentación y gobierno de la arquitectura                                                                                |
| **Identificador**           | `ARQ-000`                                                                                                                           |
| **Versión**                 | 0.9                                                                                                                                 |
| **Estado**                  | En revisión                                                                                                                         |
| **Autor**                   | Miguel Angel Pastora Pereila                                                                                                        |
| **Fecha de creación**       | 2026-08-07                                                                                                                          |
| **Última revisión**         | 2026-10-14 |
| **Descripción**             | Define el marco común para organizar, identificar, relacionar, mantener y evolucionar la documentación arquitectónica del proyecto. |
| **Documentos relacionados** | `NOM-000` · `NOM-001`                                                                                                               |
| **Dependencias**            | —                                                                                                                                   |
| **Palabras clave**          | arquitectura, gobierno, documentación, trazabilidad                                                                                 |

### 21.2. Documento de dominio

**Identificador**

`DOM-000`

**Título**

`Mapa del dominio`

**Nombre físico**

`DOM-000-Mapa-Dominio.md`

Este ejemplo utiliza `000` porque el documento representa una visión general del dominio y no un concepto individual.

Dentro de la misma familia existen actualmente, entre otros:

* `DOM-001-Glosario-Dominio.md`
* `DOM-002-Reglas-Negocio-Dominio.md`
* `DOM-003-Modelo-Conceptual-Dominio.md`

La numeración distingue documentos dentro de la familia, pero no determina por sí sola su orden de lectura ni su relación conceptual.

### 21.3. Requisito

**Identificador**

`RF-001`

**Título**

`Gestionar alumnos`

**Nombre físico**

`RF-001-Gestionar-Alumnos.md`

La numeración no indicará que este requisito deba ejecutarse o leerse antes que `RF-002`.

El orden funcional deberá mantenerse mediante:

* procesos;
* casos de uso;
* dependencias;
* o índices.

### 21.4. Regla de negocio

**Identificador**

`RN-001`

**Título**

`Condiciones de matriculación`

**Nombre físico**

`RN-001-Condiciones-Matriculacion.md`

Un requisito podrá referenciar esta regla sin reproducir íntegramente su contenido.

### 21.5. Caso de uso

**Identificador**

`CU-001`

**Título**

`Matricular alumno`

**Nombre físico**

`CU-001-Matricular-Alumno.md`

El caso de uso podrá relacionarse con:

* actores;
* requisitos;
* reglas de negocio;
* procesos;
* y pruebas.

Estas relaciones no deberán incorporarse todas al nombre físico.

### 21.5.1. Caso de uso dentro de un grupo funcional

Supóngase el documento:

`CU-017-Matricular-Alumno.md`

ubicado en:

`documentacion/05-casos-uso/CU-03-alumnos-instructores/`

Su identificador documental será:

`CU-017`

El código:

`CU-03`

pertenece exclusivamente al directorio utilizado para organizar funcionalmente los casos de uso.

Por tanto, no deberá transformarse el identificador en:

`CU-03-17`

ni el nombre físico en:

`CU-03-17-Matricular-Alumno.md`

Si posteriormente el caso de uso debiera trasladarse a otro grupo funcional, podrá conservar:

* identificador;
* nombre físico;
* historial;
* estado;
* y versión,

siempre que continúe representando la misma unidad documental.

Deberán actualizarse únicamente las rutas, índices, enlaces y mecanismos de navegación afectados por el traslado.

### 21.6. Decisión

**Identificador**

`ADR-001`

**Título**

`Separación entre proyecto base e implantaciones`

**Nombre físico**

`ADR-001-Separacion-Proyecto-Base-Implantaciones.md`

El ADR podrá mantener:

* contexto;
* alternativas;
* decisión;
* justificación;
* consecuencias;
* y documentos afectados.

### 21.7. Norma de nomenclatura

**Identificador**

`NOM-001`

**Título**

`Nomenclatura documental`

**Nombre físico**

`NOM-001-Nomenclatura-Documental.md`

La norma especializada mantiene la relación con:

`NOM-000 — Nomenclatura general del proyecto`

como dependencia.

### 21.8. README.md

**Nombre físico**

`README.md`

No utilizará:

* identificador;
* número;
* versión;
* estado;
* ni cabecera estándar.

Un README deberá comenzar directamente con su título y contenido de orientación.

Por ejemplo:

`# Gobierno documental`

o:

`# Documentación del proyecto`

seguido, según corresponda, de:

* propósito;
* estructura;
* navegación;
* documentos relevantes;
* y enlaces.

El título visible del README deberá responder al ámbito real que representa y no constituye un identificador documental formal.

### 21.9. Directorio

Ejemplo:

`03-requisitos/`

El número `03` tiene función organizativa dentro del árbol.

No forma parte del identificador de los requisitos almacenados en él.

Por ejemplo:

`03-requisitos/RF-001-Gestionar-Alumnos.md`

### 21.9.1. Directorio funcional de casos de uso

Ejemplo:

`05-casos-uso/CU-07-examenes/`

En este nombre existen dos niveles organizativos:

* `05` identifica la posición de la rama principal de casos de uso dentro de `documentacion/`;
* `CU-07` identifica el grupo funcional utilizado para organizar físicamente determinados casos de uso.

Ninguno de estos códigos forma parte del identificador documental del caso de uso contenido en la carpeta.

Por ejemplo:

`05-casos-uso/CU-07-examenes/CU-042-Gestionar-Convocatoria-Examen.md`

tendrá como identificador:

`CU-042`

y no:

`CU-07-42`

La ubicación física permitirá reconocer su agrupación funcional sin acoplar dicha agrupación a la identidad estable del documento.

### 21.10. Documento relacionado

Dentro de un documento podrá utilizarse:

`NOM-000 — Nomenclatura general del proyecto`

Cuando exista el archivo y resulte necesaria navegación deberá utilizarse un enlace relativo.

### 21.11. Dependencia

En la cabecera de `NOM-001`:

| Campo            | Valor     |
|------------------|-----------|
| **Dependencias** | `NOM-000` |

Esto indica que la norma documental especializa los principios generales de nomenclatura.

### 21.12. Fuente web

Una fuente web deberá permitir identificar:

* responsable;
* título;
* dirección;
* fecha de consulta;
* y aplicación dentro del documento.

La sintaxis exacta se adaptará al sistema bibliográfico finalmente adoptado.

### 21.13. Documento sustituido

Supóngase:

`ADR-004 — Estrategia de sincronización inicial`

posteriormente reemplazado por:

`ADR-012 — Estrategia de sincronización revisada`

El primero podrá quedar:

**Estado:** Sustituido

y referenciar:

`ADR-012`

como documento vigente.

No deberá reutilizarse `ADR-004` para una decisión diferente.

### 21.14. Nombre natural y representación física

**Título**

`Diseño y configuración del año académico`

**Parte descriptiva normalizada para un nombre físico**

`Diseno-Configuracion-Anio-Academico`

La forma completa del nombre físico dependerá del identificador documental correspondiente.

Por ejemplo:

`FAMILIA-NNN-Diseno-Configuracion-Anio-Academico.md`

donde `FAMILIA-NNN` deberá corresponder a una familia e identificador realmente existentes.

El contenido conservará correctamente:

* `Diseño`;
* `configuración`;
* `año`;
* y cualquier otro carácter propio del español.

La normalización se limita al nombre físico.

---

## 22. Criterios de redacción y presentación documental

### Principio general

La documentación del proyecto deberá redactarse utilizando Markdown limpio, legible y fácilmente reutilizable en otros formatos documentales.

La elección entre párrafos, listas y tablas deberá responder a la naturaleza del contenido y no a una regla de uniformidad visual.

No deberá forzarse todo el contenido a una representación tabular.

### Párrafos

Se utilizarán preferentemente párrafos para:

* explicaciones funcionales;
* justificaciones;
* descripciones conceptuales;
* criterios arquitectónicos;
* interpretación de reglas;
* y cualquier contenido cuya comprensión dependa principalmente de una exposición narrativa.

Los párrafos deberán utilizarse cuando una tabla o una lista reduzca artificialmente la claridad del contenido.

### Listas

Se utilizarán preferentemente listas para:

* reglas;
* criterios;
* condiciones;
* pasos;
* comprobaciones;
* validaciones;
* enumeraciones;
* y conjuntos breves de elementos relacionados.

Las listas numeradas se utilizarán cuando el orden de los elementos sea significativo.

Las listas con viñetas se utilizarán cuando el orden no forme parte del significado.

### Tablas

Se utilizarán preferentemente tablas cuando exista información estructurada o comparable, entre otros casos:

* propiedades;
* catálogos;
* matrices;
* índices documentales;
* correspondencias;
* relaciones;
* cardinalidades;
* atributos;
* operaciones;
* restricciones;
* claves;
* índices de base de datos;
* estados;
* jerarquías;
* y listas de comprobación.

Una tabla no deberá utilizarse cuando obligue a fragmentar artificialmente una explicación que resulte más clara mediante texto normal.

### Nombres técnicos y rutas

Los nombres técnicos integrados dentro de un texto se representarán mediante código en línea.

Entre otros:

* clases;
* atributos;
* operaciones;
* tablas;
* columnas;
* constraints;
* índices;
* identificadores documentales;
* nombres de archivo;
* y rutas.

Ejemplos:

`Acta`

`estado_acta_id`

`puedeCerrarse()`

`fk_actas_empresa`

`documentacion/02-dominio/`

El uso de código en línea tiene finalidad tipográfica y no convierte el elemento representado en código ejecutable.

### Bloques de código

Los bloques de código se reservarán para contenido que realmente necesite conservar una representación preformateada, como:

* código fuente;
* comandos;
* consultas;
* fragmentos de configuración;
* formatos técnicos cuya sintaxis deba conservarse exactamente;
* o ejemplos técnicos en los que la estructura literal forme parte de la explicación.

No deberán utilizarse bloques de código únicamente para:

* resaltar texto;
* contener explicaciones;
* representar plantillas documentales;
* mostrar listas ordinarias;
* presentar ejemplos funcionales;
* o facilitar aparentemente la copia de contenido que puede expresarse correctamente mediante Markdown normal.

Cuando se utilice un bloque de código deberá indicarse el lenguaje cuando resulte aplicable.

### Plantillas documentales

Las plantillas destinadas a describir documentación deberán expresarse mediante estructura Markdown normal.

Podrán combinar:

* encabezados;
* tablas;
* listas;
* párrafos;
* y código en línea.

No deberán encerrarse íntegramente en bloques `text`, `markdown`, `bash`, `sql` u otros bloques preformateados salvo que el propio contenido que se documenta requiera conservar literalmente dicho formato.

### Jerarquías y estructuras visuales

Las jerarquías deberán representarse preferentemente mediante tablas, listas anidadas o diagramas formales cuando dichas representaciones resulten suficientes.

Los árboles ASCII y otras estructuras dependientes de alineación monoespaciada deberán evitarse en la documentación ordinaria cuando exista una alternativa Markdown más estable.

Esta regla pretende facilitar la lectura y la posterior transformación de los documentos a formatos como PDF, ODT o HTML.

### Criterio de legibilidad

Ante varias representaciones técnicamente correctas deberá preferirse aquella que:

1. exprese con mayor claridad el significado;
2. reduzca ambigüedades;
3. facilite la revisión;
4. permita copiar o reutilizar el contenido sin elementos artificiales;
5. y mantenga una conversión razonablemente limpia a otros formatos documentales.

La presentación nunca deberá alterar, simplificar indebidamente ni sustituir el contenido normativo o conceptual del documento.

---

## 23. Referencias relacionadas

### 23.1. Documentación del proyecto

* [ARQ-000 — Marco de documentación y gobierno de la arquitectura](../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md)
* [NOM-000 — Nomenclatura general del proyecto](NOM-000-Nomenclatura-General.md)

### 23.2. Normas relacionadas

* [NOM-002 — Nomenclatura de diseño y UML](NOM-002-Nomenclatura-de-Diseno-y-UML.md)
* [NOM-003 — Nomenclatura de base de datos](NOM-003-Nomenclatura-de-Base-de-Datos.md)

### 23.3. Referencias normativas y bibliográficas

Las referencias externas utilizadas efectivamente para fundamentar convenciones específicas de `NOM-001` deberán incorporarse a este apartado cuando corresponda.

Las fuentes utilizadas únicamente como material de estudio o evaluación no deberán incorporarse como referencias normativas de la presente norma hasta que una regla concreta dependa realmente de ellas.

Los requisitos académicos aplicables al sistema de citas y bibliografía deberán mantenerse diferenciados de las convenciones internas de nomenclatura documental.

### 23.4. Decisiones relacionadas

Actualmente no se han identificado `ADR` necesarios como dependencia específica de `NOM-001`.

Cuando una decisión futura afecte de forma relevante a la nomenclatura documental deberá incorporarse a este apartado.

---
