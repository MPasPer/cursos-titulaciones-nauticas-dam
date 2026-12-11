# DS-000 — Marco de diagramas de secuencia

| Campo                       | Valor                                                                                                           |
|-----------------------------|-----------------------------------------------------------------------------------------------------------------|
| **Documento**               | Marco de diagramas de secuencia                                                                                 |
| **Identificador**           | `DS-000`                                                                                                        |
| **Versión** | 1.2 |
| **Estado**                  | Consolidado                                                                                                     |
| **Autor**                   | Miguel Angel Pastora Pereila                                                                                    |
| **Fecha de creación**       | 2026-08-26                                                                                                      |
| **Última revisión** | 2026-11-16 |
| **Descripción**             | Establece el marco documental, conceptual y de trazabilidad aplicable a los diagramas de secuencia del Sistema. |
| **Documentos relacionados** | `ARQ-000`, `NOM-001`, `NOM-002`, `NOM-004`, `CU-000`, `DA-000`                                                             |
| **Dependencias**            | Marco documental y convenciones UML vigentes                                                                    |
| **Palabras clave**          | UML, secuencia, interacción, participante, mensaje, trazabilidad, diseño                                        |

---

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Responsabilidad de la familia DS](#2-responsabilidad-de-la-familia-ds)
3. [3. Alcance](#3-alcance)
4. [4. Fuentes de un diagrama de secuencia](#4-fuentes-de-un-diagrama-de-secuencia)
5. [5. Criterios para crear un DS](#5-criterios-para-crear-un-ds)
6. [6. Niveles de representación](#6-niveles-de-representación)
7. [7. Participantes](#7-participantes)
8. [8. Mensajes e interacciones](#8-mensajes-e-interacciones)
9. [9. Flujos alternativos, opcionales y repetitivos](#9-flujos-alternativos-opcionales-y-repetitivos)
10. [10. Errores y excepciones](#10-errores-y-excepciones)
11. [11. Trazabilidad](#11-trazabilidad)
12. [12. Relación con otras familias documentales](#12-relación-con-otras-familias-documentales)
13. [13. Relación con Visual Paradigm 17](#13-relación-con-visual-paradigm-17)
14. [14. Estructura de los documentos DS](#14-estructura-de-los-documentos-ds)
15. [15. Inventario de diagramas](#15-inventario-de-diagramas)
16. [16. Evolución y mantenimiento](#16-evolución-y-mantenimiento)
17. [17. Criterios de calidad](#17-criterios-de-calidad)
18. [18. Estado del marco](#18-estado-del-marco)

Accesos específicos: [participantes contextuales](#721-actor-canónico-y-representación-contextual-en-la-interacción), [separación de responsabilidades](#1313-separación-de-responsabilidades-con-nom-004) y [45 criterios de calidad](#17-criterios-de-calidad).

---

## 1. Propósito

Establecer el marco común aplicable a los documentos de la familia `DS — Diagramas de secuencia`.

Este documento define los criterios necesarios para determinar:

- cuándo resulta útil crear un diagrama de secuencia;
- qué fuentes deberán justificarlo;
- qué nivel de representación deberá utilizar;
- qué participantes podrán incorporarse;
- cómo deberán interpretarse sus interacciones;
- cómo deberá mantenerse la trazabilidad con la documentación funcional, arquitectónica y de diseño;
- qué responsabilidades pertenecen al documento `DS`;
- y qué decisiones deberán permanecer en otras fuentes documentales.

`DS-000` no constituye un inventario de diagramas.

El inventario navegable de la familia deberá mantenerse en el `README.md` correspondiente.

Tampoco sustituye las convenciones UML definidas en `NOM-002`.

---

## 2. Responsabilidad de la familia DS

La familia `DS` documenta mediante UML la realización dinámica y ordenada de interacciones relevantes del Sistema.

Un documento `DS` deberá permitir comprender, cuando corresponda:

- quién inicia una interacción;
- qué participantes intervienen;
- en qué orden se producen las interacciones;
- qué responsabilidades colaboran;
- qué decisiones modifican el recorrido;
- qué alternativas pueden producirse;
- cómo se representan errores o excepciones relevantes;
- y qué resultado dinámico se obtiene.

La familia `DS` no deberá utilizarse para decidir por sí misma:

- qué requisitos funcionales deben existir;
- qué reglas de negocio son válidas;
- qué conceptos forman parte del dominio;
- qué casos de uso necesita el Sistema;
- qué procesos funcionales deben existir;
- ni qué arquitectura debe adoptarse.

Estas decisiones deberán proceder de las fuentes responsables.

El diagrama de secuencia representa y desarrolla una realización dinámica previamente justificada; no deberá convertirse en una fuente independiente que invente comportamiento funcional.

La representación dinámica no exigirá una transformación uno a uno de los elementos de sus fuentes.

En particular:

* una actividad de un `DA` no deberá convertirse automáticamente en mensaje;
* una decisión de un `DA` no deberá convertirse automáticamente en Combined Fragment;
* un paso de un `CU` no deberá convertirse automáticamente en mensaje;
* una regla de negocio no deberá convertirse automáticamente en participante o interacción;
* y una responsabilidad funcional interna podrá quedar expresada mediante la estructura temporal correspondiente cuando no exista una colaboración entre participantes que justifique un mensaje.

El `DS` deberá conservar el significado funcional de sus fuentes adaptándolo a la semántica propia de un Sequence Diagram.

---

## 3. Alcance

### 3.1. Incluye

La familia `DS` podrá documentar:

- actores que inician o participan en una interacción;
- responsabilidades conceptuales;
- objetos o participantes de diseño previamente justificados;
- componentes cuando el nivel de diseño los haya definido;
- mensajes;
- respuestas;
- orden temporal;
- decisiones alternativas;
- comportamiento opcional;
- repeticiones;
- creación o finalización de participantes cuando resulte relevante;
- errores;
- excepciones;
- y relaciones dinámicas necesarias para comprender la realización del comportamiento.

### 3.2. No incluye por defecto

Un documento `DS` no deberá definir por sí mismo:

- requisitos nuevos;
- reglas de negocio nuevas;
- actores no justificados;
- entidades de dominio nuevas;
- clases técnicas no justificadas;
- servicios inventados únicamente para completar el diagrama;
- tablas;
- endpoints;
- controladores;
- tecnologías;
- protocolos;
- frameworks;
- mecanismos de persistencia;
- ni decisiones de implementación.

Cuando durante la elaboración de un `DS` se detecte la necesidad de alguno de estos elementos, deberá revisarse primero la fuente documental responsable.

El diagrama podrá reflejar posteriormente la decisión una vez que esta haya sido suficientemente justificada.

---

## 4. Fuentes de un diagrama de secuencia

Todo documento `DS` deberá poder justificar su existencia y contenido mediante una o varias fuentes vigentes.

Podrán constituir fuentes, entre otras:

- casos de uso `CU`;
- diagramas de actividad `DA`;
- procesos `PRC`;
- requisitos funcionales `RF`;
- reglas de negocio;
- documentación de dominio `DOM`;
- arquitectura `ARQ`;
- decisiones `ADR`;
- otros documentos `DS` cuando actúen únicamente como precedentes de representación;
- y documentación de diseño previamente consolidada.

La fuente principal dependerá del objetivo concreto del diagrama.

Cuando un `DS` derive principalmente de un caso de uso, deberá mantener trazabilidad explícita hacia dicho `CU`.

Cuando derive de un proceso o comportamiento transversal, deberá identificarse igualmente la fuente principal correspondiente.

La documentación histórica podrá utilizarse únicamente como fuente de contraste cuando siga resultando útil.

No deberá trasladarse automáticamente al modelo activo ningún participante, mensaje, servicio, clase o decisión procedente exclusivamente de documentación histórica.

### 4.1. Responsabilidad de las fuentes

Las distintas fuentes deberán utilizarse conforme a su responsabilidad documental.

Cuando exista un `CU`, este podrá constituir la fuente funcional principal del comportamiento.

Cuando exista un `DA` relacionado, podrá utilizarse como fuente complementaria para comprender:

* recorrido funcional;
* decisiones;
* alternativas;
* repeticiones;
* cancelaciones;
* estados;
* Resultados;
* y convergencias.

La existencia de un `DA` no obligará a reproducir literalmente su estructura dentro del Sequence Diagram.

Un `DS` deberá transformar el comportamiento funcional en una colaboración temporal entre participantes.

Por tanto, no existirá correspondencia obligatoria:

`acción de DA = mensaje`

ni:

`decisión de DA = Combined Fragment`.

Del mismo modo, varias actuaciones funcionales podrán quedar expresadas mediante una única estructura temporal cuando no se pierda significado, y una actuación interna podrá no producir ningún mensaje cuando no exista colaboración entre participantes que deba representarse.

Los requisitos, reglas de negocio, dominio y arquitectura deberán actuar como fuentes de restricción, significado y justificación conforme a la responsabilidad de cada familia.

Los diagramas `DS` precedentes podrán utilizarse para contrastar:

* nivel de representación;
* granularidad;
* patrones de interacción;
* utilización de Combined Fragments;
* tratamiento de replies;
* documentación de elementos;
* construcción en Visual Paradigm;
* y procedimiento de revisión,

pero no deberán copiarse automáticamente sus:

* participantes;
* mensajes;
* guardas;
* Combined Fragments;
* Resultados;
* ni recorridos.

### 4.2. Documentación anterior como fuente de apoyo

El proyecto dispone de documentación correspondiente a una versión anterior que podrá utilizarse como fuente de apoyo y contraste durante la elaboración o revisión de los documentos `DS`.

Dicha documentación podrá resultar útil para recuperar o contrastar, entre otros:

* comportamientos previamente identificados;
* actores;
* participantes;
* responsabilidades;
* mensajes;
* secuencias;
* alternativas;
* excepciones;
* diagramas;
* decisiones de modelado;
* estructuras utilizadas anteriormente;
* y experiencia previa de construcción en Visual Paradigm.

La documentación anterior no constituirá una fuente canónica del modelo activo.

Su contenido deberá contrastarse siempre con las fuentes vigentes responsables del comportamiento representado.

Por tanto, ningún elemento procedente exclusivamente de la documentación anterior deberá trasladarse automáticamente a un `DS` activo.

Cuando exista contradicción entre:

* documentación activa vigente;
* y documentación anterior,

prevalecerá la fuente vigente responsable, salvo que la revisión de dicha fuente determine expresamente que debe modificarse.

La documentación anterior podrá servir especialmente para:

* detectar información que pudiera haberse perdido durante la reconstrucción documental;
* localizar comportamientos o decisiones que deban volver a evaluarse;
* comparar soluciones de modelado;
* anticipar dificultades de representación;
* y evitar repetir análisis ya realizados cuando sigan siendo válidos.

Deberá mantenerse:

**documentación anterior = fuente de apoyo y contraste**

y no:

**documentación anterior = autoridad funcional vigente**.

---

## 5. Criterios para crear un DS

No deberá crearse un diagrama de secuencia para cada caso de uso, proceso o requisito.

La creación de un `DS` estará justificada cuando la representación temporal de las interacciones aporte claridad suficiente respecto de la especificación textual existente.

Podrá resultar especialmente útil cuando exista:

- colaboración entre varias responsabilidades;
- orden de interacción significativo;
- varias alternativas relevantes;
- tratamiento de errores que afecte a diferentes participantes;
- necesidad de delimitar responsabilidades;
- interacción con sistemas externos;
- comportamiento asíncrono;
- repetición significativa;
- creación o finalización relevante de participantes;
- o necesidad de preparar o validar posteriormente el diseño.

No deberá crearse un `DS` únicamente:

- porque exista un `CU`;
- para mantener una correspondencia numérica;
- para aumentar el volumen documental;
- porque existiera un diagrama equivalente en documentación histórica;
- ni porque la herramienta permita generarlo.

La decisión deberá basarse en el valor que aporte para comprender, diseñar, validar o mantener el Sistema.

No existe correspondencia obligatoria:

`1 CU = 1 DS`

Un elemento funcional podrá:

- no disponer de ningún `DS`;
- disponer de uno;
- o justificar varios diagramas.

Un `DS` podrá asimismo representar un comportamiento transversal relacionado con varios elementos cuando exista una responsabilidad suficientemente definida.

---

## 6. Niveles de representación

Los documentos `DS` podrán elaborarse con diferentes niveles de representación según la madurez del análisis y del diseño.

El nivel utilizado deberá identificarse expresamente dentro del documento y deberá ser coherente con las fuentes disponibles.

No deberá mezclarse en un mismo diagrama información perteneciente a niveles diferentes sin una justificación clara.

### 6.1. Nivel conceptual o de análisis

Un `DS` conceptual representa:

* responsabilidades;
* interacciones;
* decisiones;
* orden temporal;
* resultados;
* errores;
* y colaboraciones necesarias.

Todo ello sin comprometer todavía una solución técnica concreta.

En este nivel podrán utilizarse participantes conceptuales suficientemente justificados por el comportamiento analizado.

Por ejemplo:

* `Usuario`;
* responsabilidad de autenticación;
* responsabilidad de trazabilidad;
* contexto autenticado;
* operación funcional responsable;
* comunicación;
* proveedor externo de identidad;
* o Sistema externo.

Del mismo modo, la existencia de una lifeline conceptual no exigirá que exista en el modelo de dominio o de diseño un elemento estructural con el mismo nombre.

La lifeline representa una responsabilidad temporal dentro de la interacción.

Su eventual materialización posterior mediante:

* una clase;
* una interfaz;
* un componente;
* un servicio;
* varias clases;
* varios componentes;
* o cualquier otra estructura

deberá decidirse exclusivamente en la fuente de diseño o arquitectura responsable.

Este nivel será especialmente apropiado cuando:

* el comportamiento funcional esté suficientemente consolidado;
* todavía no exista diseño técnico definitivo;
* se necesite validar la distribución conceptual de responsabilidades;
* o se quiera preparar posteriormente el diseño en Visual Paradigm 17.

La documentación actual de casos de uso podrá servir como fuente principal de este nivel.

### 6.2. Nivel de diseño

Un `DS` de diseño representa participantes cuya responsabilidad haya sido suficientemente justificada dentro del modelo de diseño vigente.

Podrá incluir, cuando existan:

* clases;
* interfaces;
* componentes;
* objetos;
* subsistemas;
* servicios de diseño;
* repositorios conceptuales;
* adaptadores;
* u otros elementos previamente definidos.

El diagrama deberá mantener trazabilidad hacia la documentación o modelo que justifique dichos participantes.

No deberá utilizarse el diagrama para crear silenciosamente elementos de diseño que no hayan sido previamente analizados.

Si durante su elaboración surge la necesidad de una nueva responsabilidad o elemento estructural, deberá revisarse primero la fuente de diseño responsable.

### 6.3. Nivel técnico

Un `DS` técnico podrá representar interacciones ligadas a una arquitectura o tecnología concreta cuando dicha arquitectura ya haya sido adoptada.

Podrá incluir, cuando corresponda:

* procesos;
* endpoints;
* controladores;
* servicios concretos;
* colas;
* almacenamiento local;
* componentes de framework;
* mecanismos específicos de autenticación;
* integraciones;
* llamadas remotas;
* u otros elementos técnicos reales.

Este nivel no deberá utilizarse mientras esas decisiones permanezcan abiertas.

La existencia futura de:

* Laravel;
* Android;
* Java;
* APIs;
* almacenamiento offline;
* servicios externos;
* u otras tecnologías

no deberá anticiparse dentro de un `DS` conceptual.

### 6.4. Evolución entre niveles

Un mismo comportamiento podrá disponer de representaciones diferentes a medida que evolucione el diseño.

La evolución habitual podrá ser:

* `DS` conceptual;
* `DS` de diseño;
* `DS` técnico.

La evolución no deberá interpretarse necesariamente como sustitución total del diagrama anterior.

Cada nivel podrá conservar valor propio:

* el conceptual explica responsabilidades;
* el de diseño explica colaboración estructural;
* el técnico explica la realización concreta.

Cuando diferentes niveles merezcan conservarse de forma independiente, deberán utilizar documentos `DS` diferentes.

No deberá cambiarse silenciosamente el significado de un documento ya consolidado desde un nivel conceptual a uno técnico si ello altera sustancialmente su responsabilidad documental.

Cuando se creen representaciones diferentes del mismo comportamiento en niveles distintos deberá mantenerse trazabilidad suficiente entre ellas.

La existencia de un `DS` posterior de diseño o técnico no deberá convertir automáticamente en obsoleto al `DS` conceptual si ambos conservan responsabilidades documentales diferentes.

Tampoco deberá utilizarse un nivel posterior para reinterpretar retroactivamente un participante conceptual como si desde su creación hubiera representado necesariamente el elemento técnico finalmente adoptado.

---

## 7. Participantes

### 7.1. Principio general

Todo participante de un diagrama de secuencia deberá tener una responsabilidad identificable dentro de la interacción.

No deberá incorporarse un participante únicamente para:

* dividir artificialmente mensajes;
* imitar documentación histórica;
* reflejar una tecnología no decidida;
* representar cada clase disponible;
* ni completar visualmente el diagrama.

El número de participantes deberá limitarse a aquellos necesarios para comprender correctamente la interacción.

### 7.2. Actor

Cuando una interacción sea iniciada por un actor funcional, este deberá representarse como actor UML.

El actor deberá reutilizar la denominación establecida en la documentación funcional vigente.

Por ejemplo:

`Usuario`

Cuando diferentes actores ejecuten el mismo comportamiento bajo una responsabilidad común, deberá utilizarse el actor funcional general correspondiente cuando resulte correcto.

No deberán añadirse actores especializados únicamente por disponer de distintos Roles o Permisos.

Por tanto, actores como:

* `Gestor`;
* `Administrador del Sistema`;
* `Alumno`;
* `Instructor`;

no deberán aparecer automáticamente en un diagrama de autenticación cuando todos interactúen simplemente como `Usuario`.

### 7.2.1. Actor canónico y representación contextual en la interacción

Los Actores UML canónicos se organizarán conforme a `NOM-002` dentro del paquete común:

`Actores`.

No será necesario que exista previamente un Use Case Diagram para crear el Actor canónico.

En un Sequence Diagram deberá distinguirse entre:

1. el Actor UML canónico, que constituye la referencia estable del concepto funcional;
2. y el participante contextual mediante el que dicho actor interviene en una Interaction concreta.

La representación contextual del actor conserva los mensajes y extremos de interacción propios de ese Sequence Diagram.

La representación contextual deberá mantener trazabilidad suficiente con el Actor UML canónico sin convertirse por ello en el mismo elemento material de la `Interaction`.

No deberá crearse un Actor canónico duplicado con nombres derivados como `Usuario2`, `Gestor2`, `Administrador del Sistema2` ni equivalentes.

No se establecerá una `lifeline base` universal compartida físicamente por todos los Sequence Diagram. La `Documentation` del Actor canónico describirá su significado funcional estable; la información específica de la interacción se mantendrá en los elementos contextuales correspondientes.

El mecanismo material utilizado en Visual Paradigm 17 para conservar esa trazabilidad —incluida, cuando proceda, una relación `Traceability` entre participante contextual y Actor canónico— pertenece a `NOM-004` y a la guía específica de implementación del `DS`.

### 7.2.2. Independencia de Lifelines conceptuales entre Sequence Diagram

Las Lifelines que representan responsabilidades conceptuales pertenecen a la Interaction concreta del Sequence Diagram.

Que dos diagramas contengan, por ejemplo:

`Trazabilidad`

`Comunicación`

`Autorización`

`Acreditación de legitimidad`

u otra responsabilidad con la misma denominación no implica que deban compartir la misma Lifeline material.

Como regla general, no deberá establecerse `Traceability` entre Lifelines homónimas de distintos Sequence Diagram únicamente para expresar que representan una responsabilidad conceptual equivalente.

Cada DS mantendrá sus Lifelines contextuales independientes.

Solo podrá utilizarse un `Base Classifier` común cuando exista un elemento estructural real, definido y justificado independientemente por el nivel de diseño correspondiente.

No deberá crearse una clase, servicio, componente u otro clasificador de forma prematura únicamente para proporcionar una base común a varias Lifelines.

### 7.3. Responsabilidades conceptuales

En un `DS` conceptual podrán representarse responsabilidades que todavía no hayan sido asignadas a clases o componentes definitivos.

Su nombre deberá describir la responsabilidad y evitar anticipar una implementación.

Se preferirán denominaciones conceptuales como:

* autenticación;
* trazabilidad;
* contexto autenticado;
* operación funcional responsable;
* comunicación;
* identidad externa.

Frente a denominaciones técnicas prematuras como:

* `AuthService`;
* `LoginController`;
* `SessionManager`;
* `AuditRepository`;
* `ApiClient`.

Salvo que dichos elementos ya estén formalmente definidos en el nivel de diseño correspondiente.

### 7.4. Entidades del dominio

Una entidad del dominio podrá aparecer como participante únicamente cuando:

* intervenga dinámicamente en la interacción;
* aporte una responsabilidad comprensible;
* y su participación sea coherente con el nivel del diagrama.

La mera lectura o escritura futura de información asociada a una entidad no obliga a representarla como línea de vida.

No deberá utilizarse un diagrama de secuencia como inventario de clases del dominio.

### 7.5. Sistemas externos

Un sistema, servicio u organización externa podrá representarse como participante cuando intervenga realmente en la interacción.

Deberá diferenciarse claramente entre:

* actor humano;
* Sistema propio;
* sistema externo;
* proveedor externo;
* y componente interno.

La posible existencia futura de un proveedor externo de identidad únicamente deberá representarse cuando dicha integración resulte funcionalmente relevante.

### 7.6. Sistema como participante

El término `Sistema` podrá utilizarse como participante conceptual cuando el objetivo sea mantener el diagrama en un nivel de caja negra o de análisis funcional.

Sin embargo, no deberá mezclarse indiscriminadamente en un mismo diagrama con participantes internos que representen la descomposición completa del propio Sistema.

Deberá elegirse conscientemente entre una representación de caja negra donde el actor interactúa únicamente con el `Sistema`, o una representación descompuesta mediante responsabilidades conceptuales cuando el objetivo sea analizar la colaboración interna.

### 7.7. Conceptos utilizados que no requieren participante propio

La aparición de un concepto funcional dentro de una interacción no implicará automáticamente que dicho concepto deba representarse mediante una lifeline.

Un concepto podrá aparecer únicamente como:

* información utilizada por un mensaje;
* condición de una guarda;
* Resultado;
* estado;
* evidencia;
* objeto conceptual comunicado;
* criterio de decisión;
* o elemento mencionado en la documentación

sin convertirse por ello en participante.

La creación de una lifeline deberá justificarse por una responsabilidad dinámica propia dentro de la interacción.

Por tanto, conceptos como:

* identidad de acceso;
* credenciales;
* Resultado;
* Estado;
* evidencia;
* incidencia;
* Fecha;
* o cualquier otro concepto del dominio

no deberán convertirse automáticamente en participantes únicamente porque intervengan en el significado funcional del Sequence Diagram.

Deberá mantenerse:

**concepto utilizado en la interacción ≠ participante UML obligatorio**.

---

## 8. Mensajes e interacciones

### 8.1. Significado

Todo mensaje deberá representar una solicitud, comunicación, respuesta o hecho dinámico relevante entre participantes.

El nombre del mensaje deberá expresar su intención y no un detalle técnico innecesario.

En un nivel conceptual se preferirá:

* solicitar autenticación;
* validar credenciales;
* establecer contexto autenticado;
* registrar trazabilidad.

Frente a denominaciones técnicas como:

* `POST /login`;
* `authenticateUser(credentials)`;
* `insertAuditRecord()`.

Cuando esos detalles todavía no estén definidos.

### 8.2. Dirección

El mensaje deberá partir del participante que solicita, comunica o provoca la interacción hacia el participante responsable de atenderla.

La dirección del mensaje deberá ayudar a comprender la distribución de responsabilidades.

No deberá utilizarse un mensaje únicamente para representar una dependencia estática entre elementos.

### 8.3. Respuestas y retornos conceptuales

Las respuestas podrán representarse explícitamente cuando aporten claridad temporal o permitan comprender cómo una solicitud obtiene la información necesaria para continuar la interacción.

No será obligatorio representar todos los retornos si su contenido resulta evidente y su omisión mejora la legibilidad.

Deberán mostrarse especialmente cuando resulte necesario distinguir:

* éxito;
* fallo;
* Resultado funcional;
* información devuelta;
* estado determinado;
* o decisión necesaria para continuar.

Cuando un participante responda directamente a una solicitud previa realizada por otro participante y dicha respuesta complete conceptualmente esa solicitud, podrá utilizarse un:

**reply conceptual**.

Por ejemplo, una estructura conceptual:

`A → B: Solicitar información`

seguida de:

`B --→ A: Aportar información`

podrá representarse mediante una solicitud ordinaria y un reply conceptual cuando exista una relación directa e inequívoca entre ambas interacciones.

La utilización de un reply no implicará:

* retorno de método;
* valor de retorno técnico;
* llamada de programación;
* operación bloqueante;
* ni mecanismo de implementación.

Expresará únicamente que el segundo mensaje constituye conceptualmente la respuesta directa a la solicitud anterior.

No deberá utilizarse automáticamente un reply únicamente porque un mensaje circule en dirección contraria al anterior.

Cuando, después de una solicitud inicial, el participante destinatario realice nuevas interacciones con otros participantes y posteriormente comunique al solicitante una actualización o un nuevo Resultado, dicha comunicación podrá constituir un:

**mensaje conceptual ordinario**

en lugar de un nuevo reply de la solicitud inicial.

Por tanto, deberá distinguirse entre:

**respuesta directa a una solicitud**

y:

**comunicación posterior producida como consecuencia de nuevas actuaciones**.

En estructuras repetitivas deberá evitarse representar artificialmente varios replies independientes como si todos constituyeran el retorno directo de una única solicitud inicial cuando cada iteración produce en realidad una nueva actualización conceptual.

La elección entre:

* mensaje conceptual ordinario;
* reply conceptual;
* mensaje asíncrono;
* u otra notación UML aplicable

deberá basarse en el significado temporal de la interacción y no únicamente en la dirección gráfica de la flecha.

### 8.4. Mensajes internos

No deberán representarse mensajes internos de bajo nivel que no aporten valor al objetivo del diagrama.

Por ejemplo, en un `DS` conceptual no deberán incorporarse automáticamente:

* getters;
* setters;
* llamadas de framework;
* consultas SQL;
* serialización;
* apertura de conexión;
* creación de objetos triviales;
* ni operaciones técnicas transparentes.

Un self-message únicamente deberá representarse cuando exista una actuación interna temporalmente significativa del propio participante cuya visualización aporte información necesaria para comprender la interacción.

No deberá crearse un self-message únicamente para:

* transformar en mensaje cada acción procedente de un Activity Diagram;
* representar una decisión que ya queda expresada mediante una guarda o Combined Fragment;
* exteriorizar una responsabilidad interna sin colaboración con otra lifeline;
* evitar que un operando quede sin mensajes;
* completar visualmente el diagrama;
* ni mantener una correspondencia artificial entre acciones funcionales y mensajes.

Cuando una actuación interna únicamente determine:

* qué guarda resulta aplicable;
* qué recorrido debe seguirse;
* qué Resultado funcional queda conservado;
* o si debe continuarse hacia una colaboración posterior,

podrá quedar representada suficientemente mediante la estructura del Sequence Diagram y su documentación sin necesidad de un self-message.

Deberá mantenerse:

**acción interna funcional ≠ self-message obligatorio**.

### 8.5. Orden temporal

La secuencia vertical deberá representar el orden lógico de las interacciones.

No deberá interpretarse necesariamente como duración real proporcional.

Cuando exista comportamiento concurrente o asíncrono, deberá utilizarse la notación UML apropiada cuando aporte claridad.

### 8.6. Determinación y comunicación del Resultado

Cuando una interacción determine un Resultado funcional, deberá diferenciarse entre:

* la actuación que permite determinar dicho Resultado;
* la conservación del Resultado durante el recorrido posterior;
* y su eventual comunicación a un actor u otro participante.

La comunicación de un Resultado previamente determinado no deberá interpretarse automáticamente como una nueva determinación del mismo.

Del mismo modo, una interacción transversal posterior, como:

* trazabilidad;
* auditoría;
* comunicación de incidencia;
* notificación;
* o tratamiento complementario

no deberá modificar por sí misma el Resultado funcional ya determinado salvo que una fuente responsable establezca expresamente dicha consecuencia.

Cuando resulte necesario conservar esta separación, el Sequence Diagram deberá estructurarse de forma que pueda distinguirse:

**determinar Resultado**

de:

**comunicar Resultado**.

La denominación de los mensajes deberá reflejar esta diferencia cuando resulte funcionalmente relevante.

---

## 9. Flujos alternativos, opcionales y repetitivos

### 9.1. Fragmento `alt`

Se utilizará un fragmento combinado `alt` cuando existan recorridos mutuamente excluyentes relevantes.

Las guardas deberán expresar condiciones funcionales comprensibles.

No deberán utilizarse condiciones técnicas no justificadas por el nivel del diagrama.

Un ejemplo conceptual sería:

* autenticación satisfactoria;
* autenticación no satisfactoria.

### 9.2. Fragmento `opt`

Se utilizará un fragmento `opt` cuando un comportamiento pueda producirse únicamente si se cumple una condición y su ausencia no requiera representar una alternativa completa.

Por ejemplo, cuando una incidencia requiera originar una comunicación adicional.

### 9.3. Fragmento `loop`

Se utilizará un fragmento `loop` cuando una interacción deba repetirse y dicha repetición resulte relevante para comprender el comportamiento.

No deberá utilizarse para representar repeticiones puramente técnicas cuya existencia todavía no esté decidida.

### 9.4. Fragmento `break`

Podrá utilizarse un fragmento `break` cuando una condición interrumpa el resto de la interacción representada.

Deberá emplearse únicamente cuando dicha interrupción aporte mayor claridad que una alternativa completa mediante `alt`.

### 9.5. Concurrencia

Cuando exista concurrencia real y suficientemente justificada podrá utilizarse la notación UML correspondiente.

No deberá introducirse concurrencia como una decisión técnica prematura.

### 9.6. Operandos sin mensajes

Un operando de un Combined Fragment podrá permanecer intencionadamente sin mensajes cuando la propia ausencia de interacción adicional forme parte del significado funcional del recorrido.

Por ejemplo, una guarda podrá determinar que:

* no existe un mecanismo aplicable;
* no resulta necesaria una actuación opcional;
* no puede continuarse hacia una colaboración posterior;
* o el Resultado funcional queda determinado sin requerir otra interacción entre lifelines.

En estos casos no deberán añadirse únicamente para evitar un operando visualmente vacío:

* self-messages;
* confirmaciones;
* mensajes de relleno;
* comunicaciones duplicadas;
* ni actuaciones internas sin relevancia temporal.

La guarda y la documentación del operando podrán expresar suficientemente el significado del recorrido.

Cuando el Resultado de dicho recorrido deba comunicarse posteriormente mediante una interacción común, deberá preferirse dicha comunicación posterior antes que duplicar anticipadamente el mismo significado dentro del operando.

Deberá mantenerse:

**operando sin mensajes ≠ operando sin significado funcional**.

La ausencia deliberada de mensajes deberá resultar comprensible mediante:

* la guarda;
* la documentación;
* el Resultado funcional conservado;
* y la continuación posterior del recorrido.

### 9.7. Anidamiento de Combined Fragments

Cuando un Combined Fragment represente una decisión, condición o repetición que únicamente resulta aplicable dentro de un recorrido anterior, deberá quedar estructuralmente contenido en el operando padre correspondiente.

La mera apariencia gráfica de inclusión no será suficiente.

La pertenencia estructural deberá conservar correctamente:

* fragmento padre;
* operando padre;
* fragmento hijo;
* guardas;
* mensajes contenidos;
* y orden temporal.

Un fragmento hijo no deberá situarse fuera del operando que justifica funcionalmente su existencia únicamente para:

* simplificar el dibujo;
* reducir su altura;
* facilitar una convergencia gráfica;
* reutilizar visualmente una estructura;
* o evitar duplicaciones aparentes.

Deberá mantenerse:

**proximidad gráfica ≠ pertenencia estructural**.

La comprobación práctica de esta pertenencia mediante Visual Paradigm y XMI se realizará conforme al procedimiento establecido posteriormente para la construcción y revisión del diagrama.

### 9.8. Repetición estructural y convergencia

Cuando una misma clase de comportamiento deba producirse dentro de recorridos funcionalmente diferentes, podrá ser necesario representar varias instancias estructurales de un mismo tipo de Combined Fragment.

La repetición estructural será preferible cuando una convergencia anterior:

* permita alcanzar mensajes que no pertenecen a uno de los recorridos;
* altere el orden temporal;
* pierda una condición funcional;
* mezcle estados diferentes;
* modifique el significado de una cancelación;
* o dificulte determinar a qué operando pertenece una interacción posterior.

Por tanto, no deberá forzarse una convergencia únicamente para reducir:

* número de Combined Fragments;
* número de operandos;
* altura del diagrama;
* repetición visual;
* o cantidad de elementos UML.

Cuando varias instancias compartan:

* operador;
* nombre funcional;
* guardas equivalentes;
* y finalidad conceptual,

podrán conservar la misma denominación siempre que su posición estructural permita distinguir inequívocamente cada instancia.

Deberá diferenciarse:

**repetición estructural intencionada**

de:

**duplicación accidental**.

---

## 10. Errores y excepciones

Los errores y excepciones deberán representarse cuando modifiquen de forma significativa:

* el Resultado;
* la continuidad de la interacción;
* la responsabilidad de los participantes;
* la trazabilidad;
* la seguridad;
* o la comunicación posterior.

No será necesario representar cada fallo técnico imaginable.

Los errores deberán derivarse de:

* casos de uso;
* requisitos funcionales;
* reglas de negocio;
* arquitectura;
* decisiones;
* o diseño vigente.

Cuando diferentes causas internas produzcan el mismo comportamiento observable podrán agruparse en un único recorrido siempre que se preserve correctamente su significado funcional.

Por ejemplo, en un proceso de autenticación podrán existir causas diferentes como:

* identidad no reconocida;
* credencial no válida;
* condición funcional de acceso no satisfecha.

Estas causas podrán converger en una comunicación genérica al actor cuando así lo establezcan las reglas de seguridad vigentes.

Los fallos técnicos deberán mantenerse diferenciados de los Resultados funcionales.

Del mismo modo, deberá distinguirse entre:

* fallo de la actuación funcional principal;
* imposibilidad temporal de determinar su estado efectivo;
* fallo de trazabilidad;
* fallo de comunicación;
* e incidencia que requiera tratamiento posterior.

La existencia de una incidencia o de un fallo transversal no deberá utilizarse automáticamente para reinterpretar el estado efectivo de la actuación principal.

Cuando el estado funcional ya haya quedado suficientemente determinado, una incidencia posterior deberá conservarse como consecuencia adicional salvo que una regla responsable establezca que dicha incidencia modifica expresamente el Resultado funcional.

Cuando, por el contrario, no pueda determinarse suficientemente si la actuación principal llegó a producirse, deberá representarse dicha incertidumbre sin:

* asumir éxito;
* asumir fallo;
* repetir automáticamente una actuación potencialmente ya realizada;
* ni convertir la ausencia de información en un Resultado funcional distinto sin justificación.

Cuando resulte necesario, el Sequence Diagram podrá representar un tratamiento específico destinado a resolver el estado inicialmente indeterminado.

Dicho tratamiento podrá concluir:

* confirmando el estado esperado;
* confirmando que la actuación no se realizó;
* o manteniendo la situación como no suficientemente determinada.

La representación deberá preservar la diferencia entre:

**Resultado funcional**

**estado efectivo**

**Resultado de trazabilidad**

**incidencia**

y:

**Resultado de una comunicación**,

cuando dichos conceptos tengan significados distintos en las fuentes responsables.

---

## 11. Trazabilidad

### 11.1. Principio general

Todo documento `DS` deberá identificar las fuentes que justifican su comportamiento.

La trazabilidad deberá permitir conocer:

* por qué existe el diagrama;
* qué comportamiento representa;
* qué documentos funcionales lo justifican;
* qué reglas condicionan sus alternativas;
* y qué elementos de diseño sustentan sus participantes cuando corresponda.

### 11.2. Fuente principal

Cada documento `DS` deberá identificar al menos una fuente principal.

Podrá tratarse, por ejemplo, de:

* un caso de uso;
* un proceso;
* un requisito funcional;
* una decisión arquitectónica;
* o cualquier otra fuente suficientemente definida.

Cuando exista más de una fuente relevante deberán diferenciarse:

* fuente principal;
* fuentes directas;
* fuentes contextuales.

### 11.3. Relación con requisitos y reglas

No será necesario reproducir dentro del documento `DS` el contenido completo de los requisitos funcionales o reglas de negocio.

El diagrama deberá representar únicamente aquellas consecuencias dinámicas necesarias para comprender correctamente la interacción.

Las fuentes continuarán siendo responsables de definir el comportamiento normativo.

### 11.4. Participantes de diseño

Cuando un participante corresponda a:

* una clase;
* componente;
* interfaz;
* servicio;
* subsistema;
* u otro elemento estructural,

deberá existir una fuente documental o un modelo que justifique previamente su existencia.

Un diagrama de secuencia no deberá convertirse en la única fuente que defina un participante relevante del diseño.

### 11.5. Relación con Visual Paradigm 17

La fuente canónica y su materialización UML deberán representar la misma unidad conceptual.

El documento conservará principalmente:

* contexto;
* propósito;
* fuentes;
* alcance;
* trazabilidad;
* decisiones documentales;
* y observaciones necesarias.

Visual Paradigm conservará la materialización UML correspondiente. La guía específica de implementación conservará las instrucciones operativas necesarias.

La materialización deberá mantenerse trazable a la fuente canónica y no constituirá una fuente semántica independiente.

### 11.6. Cadena de trazabilidad funcional y dinámica

Cuando un comportamiento disponga de varias representaciones documentales complementarias deberá conservarse una cadena de trazabilidad suficiente para conocer la responsabilidad de cada una.

Como patrón general podrá existir:

`RF / RN`

→ `CU`

→ `DA`

→ `DS`.

Esta cadena no será obligatoria en todos los casos.

Podrán existir diagramas `DS` justificados directamente por:

* un `CU`;
* un `PRC`;
* un requisito;
* una decisión arquitectónica;
* una integración;
* o cualquier otra fuente suficientemente responsable.

Cuando exista un `DA` directamente relacionado con el comportamiento representado, deberá mantenerse su referencia desde el `DS` cuando resulte relevante para comprender el recorrido funcional del que deriva la interacción.

La existencia de una cadena documental no implica correspondencia uno a uno entre sus elementos.

En particular:

* una acción de `DA` no equivale necesariamente a un mensaje;
* una decisión de `DA` no equivale necesariamente a un Combined Fragment;
* un paso de `CU` no equivale necesariamente a una interacción;
* y una regla de negocio no equivale necesariamente a un elemento UML.

Cada familia deberá conservar su propia responsabilidad documental.

---

## 12. Relación con otras familias documentales

### 12.1. Relación con `CU`

Un caso de uso podrá constituir la fuente principal de un documento `DS`.

El diagrama deberá representar la realización dinámica del comportamiento definido en dicho caso de uso sin modificar silenciosamente su objetivo funcional.

Si durante la elaboración del diagrama aparece una contradicción, deberá revisarse primero la fuente funcional responsable.

### 12.2. Relación con `PRC`

Un proceso podrá justificar un documento `DS` cuando resulte útil representar dinámicamente parte o la totalidad de su recorrido.

No existirá correspondencia obligatoria entre procesos y diagramas de secuencia.

### 12.3. Relación con `RF`

Los requisitos funcionales podrán justificar:

* mensajes;
* responsabilidades;
* validaciones;
* resultados;
* y alternativas.

El documento `DS` no sustituirá al requisito funcional como fuente normativa.

### 12.4. Relación con reglas de negocio

Las reglas de negocio podrán condicionar:

* guardas;
* decisiones;
* alternativas;
* validaciones;
* excepciones;
* resultados;
* o continuidad de la interacción.

El diagrama deberá representar únicamente su efecto dinámico cuando resulte necesario, sin redefinir su contenido.

### 12.5. Relación con `DOM`

La documentación del dominio proporciona conceptos y significado funcional.

La aparición de un concepto del dominio dentro de un diagrama de secuencia no implica necesariamente que dicho concepto deba convertirse en participante dinámico.

### 12.6. Relación con `ARQ`

La arquitectura podrá establecer:

* responsabilidades;
* fronteras;
* sistemas externos;
* mecanismos transversales;
* restricciones;
* y criterios de interacción.

Los documentos `DS` deberán respetar las decisiones arquitectónicas vigentes.

### 12.7. Relación con `ADR`

Una decisión arquitectónica podrá justificar una interacción o responsabilidad representada posteriormente en un diagrama de secuencia.

Cuando resulte necesario comprender el fundamento de dicha interacción deberá mantenerse la referencia correspondiente al `ADR` vigente.

### 12.8. Relación con `DA`

Los diagramas de secuencia y los diagramas de actividad podrán representar perspectivas diferentes del mismo comportamiento.

Un `DA` describirá principalmente:

* flujo;
* actividades;
* decisiones;
* bifurcaciones;
* repeticiones;
* convergencias;
* y recorridos funcionales.

Un `DS` describirá principalmente:

* participantes;
* responsabilidades dinámicas;
* mensajes;
* respuestas;
* colaboración;
* alternativas temporales;
* y orden temporal de las interacciones.

Ambas familias deberán complementarse cuando resulte necesario sin duplicar literalmente la misma información.

No existirá correspondencia obligatoria:

`acción de DA = mensaje de DS`

ni:

`decisión de DA = Combined Fragment de DS`.

Una misma decisión funcional podrá quedar representada mediante una estructura temporal distinta cuando se conserve su significado.

Del mismo modo, varias decisiones de un `DA` podrán quedar integradas en un único Combined Fragment cuando ello no elimine recorridos funcionalmente relevantes.

Cuando una actuación del `DA` represente una responsabilidad interna que no requiera colaboración con otro participante, podrá no producir ningún mensaje en el `DS`.

Si durante la transformación entre ambas perspectivas aparece una contradicción funcional real, deberá revisarse la fuente responsable antes de modificar únicamente el Sequence Diagram.

---

## 13. Relación con Visual Paradigm 17

### 13.1. Principio general

La semántica UML y los criterios canónicos de esta familia permanecen bajo este marco y `NOM-002`. Las instrucciones exclusivamente operativas para materializarlos en Visual Paradigm quedan gobernadas por `NOM-004 — Implementación del modelo UML en Visual Paradigm`.


Visual Paradigm 17 será la herramienta de modelado utilizada para mantener la representación UML de los diagramas de secuencia del proyecto.

Cada documento `DS` deberá corresponderse con un diagrama identificable dentro del modelo cuando dicho diagrama haya sido creado.

La materialización mantenida en Visual Paradigm deberá permanecer trazable y coherente con la fuente canónica.

El documento `DS` conservará como fuente canónica el contexto, la justificación y la definición UML independiente de herramienta.

Visual Paradigm conservará la materialización UML editable y las relaciones propias de esa materialización.

La construcción material deberá aplicar `NOM-004`. Los documentos `DS` conservarán las decisiones y datos canónicos de cada interacción —participantes, mensajes, guardas, fragmentos y `Documentation` canónica— sin incorporar procedimientos operativos de la herramienta.

### 13.2. Nombre del diagrama

El nombre visible del diagrama en Visual Paradigm deberá permitir identificar de forma inequívoca el documento `DS` correspondiente.

Se utilizará como criterio general:

`DS-NNN — Título`

Por ejemplo:

`DS-001 — Iniciar sesión`

El identificador deberá conservarse aunque posteriormente cambie de forma no sustancial el título humano del diagrama.

No deberá utilizarse únicamente:

`Iniciar sesión`

si ello impide mantener una identificación ordenada y estable entre un número creciente de diagramas.

### 13.3. Reutilización de elementos del modelo

Cuando un participante corresponda a un elemento UML ya existente en el modelo, deberá reutilizarse dicho elemento siempre que represente realmente el mismo concepto.

No deberán crearse duplicados de:

* actores;
* clases;
* interfaces;
* componentes;
* subsistemas;
* u otros elementos UML

únicamente para utilizarlos dentro de un nuevo diagrama de secuencia.

La creación de una nueva vista no deberá implicar la creación innecesaria de nuevos elementos conceptuales.

### 13.4. Participantes conceptuales

Cuando un `DS` conceptual necesite representar una responsabilidad que todavía no disponga de un elemento estructural definitivo en el modelo, deberá utilizarse una representación compatible con el nivel conceptual del diagrama.

Dicha representación no deberá interpretarse automáticamente como decisión de crear posteriormente:

* una clase;
* un servicio;
* una interfaz;
* un componente;
* ni otro elemento técnico concreto.

Cuando el diseño posterior asigne esa responsabilidad a uno o varios elementos definitivos, el diagrama podrá evolucionar o podrá crearse una representación de diseño diferenciada.

### 13.5. Actores

Los actores utilizados en los diagramas de secuencia deberán reutilizar los actores UML definidos en el modelo cuando ya existan.

No deberán crearse copias independientes del mismo actor para diferentes diagramas.

La especialización mediante Roles, Permisos o responsabilidades organizativas no deberá producir automáticamente nuevos actores UML cuando el comportamiento representado se realice bajo un actor más general.

### 13.6. Fragmentos combinados

Los fragmentos combinados deberán utilizar la notación UML soportada por Visual Paradigm 17.

Podrán utilizarse, cuando resulten necesarios:

* `alt`;
* `opt`;
* `loop`;
* `break`;
* `par`;
* y otros operadores UML suficientemente justificados.

Las guardas deberán expresar condiciones comprensibles y coherentes con las fuentes del comportamiento.

No deberán utilizarse fragmentos únicamente para reproducir mecánicamente cada párrafo de un caso de uso.

### 13.7. Notas y comentarios

Podrán utilizarse notas UML cuando aporten información necesaria para interpretar correctamente el diagrama.

Las notas no deberán utilizarse para trasladar al diagrama grandes cantidades de contenido que pertenecen al documento Markdown.

Cuando una explicación necesite:

* contexto;
* justificación;
* referencias documentales;
* discusión de alternativas;
* o información extensa,

deberá mantenerse preferentemente en el documento `DS`.

### 13.8. Paquetes y organización

La fuente canónica podrá exigir una organización conceptual suficiente para identificar la pertenencia y responsabilidad de los elementos UML compartidos, pero no impondrá una estructura física concreta del `Model Explorer`.

La ubicación material de los Sequence Diagram, actores reutilizables y demás elementos dentro del proyecto de Visual Paradigm pertenece a `NOM-004` y a las guías de implementación. Un contenedor técnico de la herramienta no crea por sí mismo un paquete conceptual ni modifica la propiedad semántica de los elementos.

### 13.9. Reconstrucción por bloques

La definición canónica deberá permitir construir y revisar el Sequence Diagram por bloques coherentes, especialmente cuando su complejidad haga inadecuada una revisión elemento a elemento.

El orden operativo concreto de creación, incorporación de participantes, Combined Fragments, mensajes, activaciones, notas, checkpoints XMI y exportaciones pertenece a la guía específica de implementación de cada `DS-*`.

### 13.10. Comprobación progresiva de la materialización

Cuando un Sequence Diagram tenga complejidad suficiente, su definición canónica deberá identificar los bloques semánticos y estructurales necesarios para que la materialización pueda comprobarse progresivamente.

La elección de checkpoints materiales, exportaciones XMI, revisiones visuales intermedias y demás comprobaciones propias de Visual Paradigm se gobierna por `NOM-004` y por la guía específica de implementación.

### 13.11. Activaciones

Las activaciones deberán utilizarse cuando ayuden a comprender visualmente qué participante mantiene una responsabilidad activa durante una parte de la interacción.

En un `DS` conceptual no deberán interpretarse automáticamente como:

* duración real de ejecución;
* pila de llamadas;
* hilo;
* transacción;
* bloqueo;
* método en ejecución;
* ni mecanismo técnico concreto.

Su utilización deberá mantenerse coherente con el nivel declarado del diagrama.

No será necesario introducir activaciones artificiales únicamente para completar visualmente todas las lifelines.

Cuando existan mensajes y replies conceptuales, la activación podrá ayudar a visualizar la responsabilidad temporal correspondiente siempre que no introduzca una semántica técnica no justificada.

### 13.12. Utilización del XMI para revisión

La exportación XMI podrá utilizarse como mecanismo de comprobación estructural del modelo mantenido en Visual Paradigm.

El XMI será especialmente útil para verificar:

* existencia de lifelines;
* Combined Fragments;
* InteractionOperands;
* guardas;
* mensajes;
* clasificación de mensajes;
* pertenencia estructural;
* multiplicidad de instancias repetidas;
* y orden relativo de elementos.

El XMI no constituirá una fuente funcional independiente.

Cuando exista una discrepancia:

* la fuente canónica conservará la especificación funcional y UML;
* Visual Paradigm conservará su materialización UML editable;
* y el XMI permitirá comprobar cómo ha quedado materializada estructuralmente dicha representación.

Una discrepancia detectada mediante XMI deberá resolverse determinando primero cuál era la estructura funcional prevista y corrigiendo después el artefacto que no se corresponda con ella.

No deberá modificarse el significado funcional únicamente para adaptarlo a una estructura accidental exportada por la herramienta.


### 13.13. Separación de responsabilidades con `NOM-004`

Permanecen bajo responsabilidad de `DS-000` la semántica de participantes, mensajes, replies, activaciones, guardas, Combined Fragments, operadores, operandos, notas y demás criterios propios de los Sequence Diagram.

Quedan gobernados transversalmente por `NOM-004` los procedimientos de materialización en Visual Paradigm, la reutilización técnica de elementos, el tratamiento general del campo `Documentation`, la organización puramente técnica del proyecto, el uso del XMI como contraste y el tratamiento de imágenes o exportaciones.

Los documentos `DS-*` conservarán la definición canónica reconstruible de la interacción y la `Documentation` exacta de participantes, mensajes, fragmentos y demás elementos documentables cuando forme parte de su significado. Las instrucciones operativas concretas para materializar esa definición en Visual Paradigm 17 se conservarán en las guías específicas de implementación.

La revisión material deberá diferenciar la revisión visual del contraste XMI y ambas de la corrección funcional y UML del documento.


---

## 14. Estructura de los documentos DS

### 14.1. Principio general

Los documentos ordinarios de la familia `DS` deberán mantener una estructura suficientemente homogénea para facilitar:

* creación;
* revisión;
* comparación;
* trazabilidad;
* mantenimiento;
* y evolución.

La estructura común no deberá obligar a incluir apartados vacíos o artificiales cuando no resulten aplicables.

### 14.2. Cabecera documental

Todo documento `DS` deberá incluir la cabecera documental definida por las normas vigentes.

Deberá identificar, como mínimo cuando corresponda:

* documento;
* identificador;
* versión;
* estado;
* autor;
* fecha de creación;
* última revisión;
* descripción;
* documentos relacionados;
* dependencias;
* y palabras clave.

### 14.3. Información mínima específica

Además de la cabecera documental general, un documento `DS` deberá permitir identificar:

* título del diagrama;
* nivel de representación;
* propósito;
* fuente principal;
* fuentes relacionadas;
* participantes;
* comportamiento representado;
* alternativas o excepciones relevantes;
* trazabilidad;
* relación con su guía de implementación cuando exista;
* y estado del diagrama.

### 14.4. Estructura orientativa

Los documentos ordinarios `DS` podrán utilizar como estructura de referencia:

1. Propósito.
2. Identificación del diagrama.
3. Alcance.
4. Fuentes y trazabilidad.
5. Nivel de representación.
6. Participantes.
7. Interacción principal.
8. Alternativas y excepciones.
9. Decisiones de modelado.
10. Relación con la implementación y sus evidencias.
11. Correspondencia con el modelo.
12. Criterios de validación.
13. Cuestiones abiertas y estado.

Esta estructura será orientativa y podrá adaptarse cuando la naturaleza concreta del diagrama lo justifique.

No deberán eliminarse elementos necesarios para comprender o mantener correctamente el diagrama únicamente para conservar una numeración uniforme.

### 14.5. Identificación del diagrama

La sección de identificación deberá permitir conocer, como mínimo:

* identificador `DS`;
* nombre del diagrama;
* tipo UML;
* nivel de representación;
* elemento o comportamiento principal relacionado;
* y estado de su materialización UML cuando exista.

Podrá utilizarse una tabla para mantener esta información de forma uniforme.

### 14.6. Descripción textual de la interacción

El documento `DS` no deberá convertirse en una duplicación textual completa del diagrama.

La descripción textual deberá utilizarse para:

* aclarar el recorrido;
* justificar decisiones;
* identificar responsabilidades;
* explicar alternativas significativas;
* y facilitar la creación o revisión del diagrama.

No será necesario describir individualmente cada flecha cuando su significado resulte evidente en la representación UML.

### 14.7. Correspondencia con el modelo

Cuando el diagrama haya sido incorporado a Visual Paradigm 17, el documento deberá permitir conocer que existe dicha representación.

Cuando todavía no haya sido creado, deberá indicarse expresamente.

El estado documental del archivo `DS` y la existencia material del diagrama en Visual Paradigm son aspectos relacionados pero diferentes.

Un documento podrá encontrarse en elaboración mientras se construye su diagrama correspondiente.

### 14.8. Guía específica de implementación

Las instrucciones de construcción de Visual Paradigm se conservan en el proyecto de trabajo, separadas del DS canónico y de esta selección de entrega. La guía permite lectura lineal y repite controladamente, junto a cada elemento, nombres humanos exactos y Documentation, conservando la autoridad de la fuente semántica.

Para mensajes y replies, la definición debe permitir reconocer origen, destino, tipo, ubicación estructural explícita, posición temporal relativa y guarda aplicable. La ausencia de ubicación no significa nivel principal. Para fragmentos anidados se identifica padre, operando padre, guardas y orden relativo; el anidamiento real debe corresponder con el documentado.

En la construcción de una interacción con Combined Fragments se utiliza el mapa previo de jerarquía y operandos previsto por la guía. El código auxiliar no reemplaza la denominación humana. La denominación documental no obliga a simular un nombre visible si la herramienta no lo soporta; operador, guardas, posición, pertenencia y Documentation deben permitir reconocer inequívocamente el elemento.

La guía mantiene checkpoints por bloques significativos y las instrucciones locales necesarias, sin introducir semántica nueva. Una apariencia semejante no sustituye la comprobación de pertenencia estructural cuando haya ambigüedad. Las instrucciones completas y sus ejemplos permanecen en las fuentes de trabajo; no se elimina información canónica por excluir una guía operativa del paquete.

---

### 14.9. Inventarios definitivos del propio documento

Cuando la complejidad del Sequence Diagram lo justifique, el documento deberá mantener inventarios definitivos de los elementos necesarios para reproducir y revisar su representación.

Podrán incluir, cuando corresponda:

* participantes;
* Combined Fragments;
* operandos;
* guardas;
* mensajes;
* replies conceptuales;
* activaciones;
* notas UML;
* Resultados;
* y estructuras repetidas.

Cuando existan varias instancias UML con la misma denominación funcional deberá diferenciarse entre:

* denominaciones distintas;
* e instancias reales existentes en el modelo.

El documento podrá indicar cantidades esperadas cuando dichas cantidades resulten útiles para detectar:

* pérdidas;
* duplicaciones;
* desplazamientos;
* o alteraciones estructurales accidentales.

Los inventarios canónicos y su repetición controlada en la guía específica de implementación deberán utilizar exactamente la misma nomenclatura.

---

## 15. Inventario de diagramas

### 15.1. Responsabilidad del `README.md`

El inventario navegable de la familia `DS` deberá mantenerse en:

`README.md`

dentro de la carpeta correspondiente a los diagramas de secuencia.

`DS-000` no deberá convertirse en el inventario operativo de la familia.

### 15.2. Contenido del inventario

El inventario deberá permitir identificar de forma rápida, como mínimo:

* identificador;
* nombre del diagrama;
* elemento principal relacionado;
* descripción breve;
* estado;
* y enlace al documento.

Podrá utilizarse como estructura:

| ID | Diagrama | Elemento relacionado | Descripción breve | Estado | Documento |
| -- | -------- | -------------------- | ----------------- | ------ | --------- |

### 15.3. Incorporación de nuevos diagramas

Cuando se cree un nuevo documento `DS`, deberá añadirse al inventario correspondiente.

La incorporación deberá realizarse sin necesidad de modificar `DS-000`, salvo que el nuevo diagrama revele una necesidad de cambiar el marco general de la familia.

### 15.4. Numeración

La numeración `DS-NNN` será propia de la familia.

No deberá depender de la numeración de:

* `CU`;
* `PRC`;
* `RF`;
* `ADR`;
* `DA`;
* ni ninguna otra familia.

Por tanto, la coincidencia numérica entre elementos de diferentes familias no implicará relación normativa.

La relación deberá mantenerse mediante trazabilidad explícita.

### 15.5. Orden del inventario

Como criterio general, el inventario deberá mantenerse ordenado por identificador `DS`.

Este orden permitirá localizar los diagramas de forma estable independientemente de cambios posteriores en sus títulos.

---

## 16. Evolución y mantenimiento

### 16.1. Evolución del comportamiento

Cuando cambie una fuente funcional o de diseño relacionada con un `DS`, deberá evaluarse si el diagrama continúa siendo válido.

No todo cambio documental obligará a modificar el diagrama.

Deberá actualizarse cuando el cambio afecte a elementos representados, como:

* participantes;
* responsabilidades;
* orden de interacción;
* alternativas;
* excepciones;
* resultados;
* o fronteras del Sistema.

### 16.2. Cambio de nivel

Cuando un comportamiento pase de análisis conceptual a diseño o implementación, deberá decidirse si:

* el documento existente puede evolucionar sin alterar su responsabilidad;
* debe crearse una nueva versión;
* o resulta más correcto crear otro documento `DS` para representar un nivel diferente.

No deberá transformarse silenciosamente un diagrama conceptual consolidado en un diagrama técnico cuando ello elimine información útil o cambie sustancialmente su significado.

### 16.3. Cambios en participantes

Cuando una responsabilidad conceptual sea asignada posteriormente a elementos de diseño concretos, deberá evaluarse la representación correspondiente.

No será obligatorio eliminar el diagrama conceptual si continúa aportando valor.

El diagrama de diseño podrá coexistir con él cuando represente una perspectiva suficientemente diferenciada.

### 16.4. Cambios tecnológicos

La sustitución o incorporación de una tecnología no deberá obligar automáticamente a modificar un `DS` conceptual.

Los diagramas técnicos sí deberán revisarse cuando el cambio afecte directamente a sus participantes o interacciones.

### 16.5. Documentación anterior e histórica

La documentación correspondiente a versiones anteriores del proyecto podrá utilizarse como fuente de apoyo y contraste conforme a los criterios establecidos en este marco.

No deberá considerarse automáticamente vigente ni equivalente a la documentación activa.

Cuando aporte información potencialmente relevante deberá contrastarse con las fuentes responsables actuales antes de incorporarla al modelo activo.

Del mismo modo, los documentos `DS` que posteriormente sean sustituidos podrán conservarse como documentación histórica cuando resulte necesario mantener:

* trazabilidad;
* evolución del diseño;
* decisiones anteriores;
* o capacidad de comparación.

Cuando un diagrama histórico sea sustituido por un `DS` activo, deberá evitarse que ambos puedan interpretarse como fuentes equivalentes del diseño vigente.

La conservación histórica no otorgará vigencia funcional al documento sustituido.

### 16.6. Eliminación o sustitución

Cuando un diagrama deje de resultar válido deberá aplicarse el tratamiento documental establecido por las normas vigentes.

No deberá reutilizarse su identificador para representar un comportamiento diferente.

La trazabilidad histórica deberá conservarse cuando resulte necesaria.

---

## 17. Criterios de calidad

Un documento `DS` y su diagrama asociado deberán considerarse de calidad suficiente cuando cumplan, según corresponda, los siguientes criterios:

1. existe una necesidad real que justifica el diagrama;
2. dispone de una fuente principal identificada;
3. las fuentes directas y contextuales relevantes están identificadas;
4. cuando se utilice documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y su contenido se valida frente a las fuentes vigentes responsables;
5. su nivel de representación está declarado;
6. los participantes tienen responsabilidades comprensibles;
7. los actores reutilizan el modelo UML vigente;
8. no se inventan clases, servicios, componentes o responsabilidades técnicas sin justificación;
9. los conceptos utilizados no se convierten automáticamente en lifelines;
10. los mensajes expresan intención adecuada al nivel representado;
11. los self-messages están justificados por una interacción interna temporalmente relevante;
12. los replies conceptuales representan respuestas directas y no simples mensajes en dirección contraria;
13. el orden temporal resulta comprensible;
14. las alternativas relevantes están representadas cuando aportan claridad;
15. los `alt`, `opt`, `loop` y demás Combined Fragments se utilizan conforme a su significado;
16. las guardas expresan condiciones funcionales comprensibles;
17. los operandos funcionalmente vacíos no contienen mensajes artificiales de relleno;
18. los fragmentos anidados pertenecen estructuralmente al operando correcto;
19. las repeticiones estructurales intencionadas se distinguen de duplicaciones accidentales;
20. los errores y excepciones significativos están correctamente diferenciados;
21. el Resultado funcional se mantiene diferenciado del estado efectivo, trazabilidad, incidencia y comunicación cuando corresponda;
22. no se mezclan innecesariamente niveles conceptual, de diseño y técnico;
23. la trazabilidad con `CU`, `DA`, `PRC`, `RF`, reglas, `DOM`, `ARQ` o `ADR` resulta suficiente;
24. las transformaciones entre `CU`, `DA` y `DS` conservan el significado funcional sin exigir correspondencia uno a uno;
25. la materialización UML no contradice la fuente canónica;
26. los elementos existentes del modelo se reutilizan cuando corresponde;
27. no existe duplicidad injustificada de actores u otros elementos UML;
28. la representación no depende de tecnologías todavía no decididas;
29. el diagrama aporta información adicional respecto de la especificación textual;
30. la documentación necesaria para cada elemento UML está disponible durante su creación;
31. la guía de construcción permite reproducir el diagrama mediante lectura lineal, sin búsquedas documentales repetitivas ni necesidad de memorizar códigos auxiliares;
32. todo mensaje y reply posee ubicación estructural explícita, aunque se encuentre a nivel principal;
33. todo mensaje y reply posee posición relativa suficiente respecto de mensajes y Combined Fragments vecinos;
34. la ausencia de ubicación nunca se utiliza como convención implícita de `nivel principal`;
35. cuando existan Combined Fragments, la guía incluye antes de su construcción un mapa visual textual completo de jerarquía, operandos, anidamientos y orden relativo;
36. el mapa visual utiliza nombres humanos y su sangría corresponde con la pertenencia estructural que deberá materializarse en Visual Paradigm;
37. cada Combined Fragment anidado identifica explícitamente padre, operando padre y posición relativa, sin depender de expresiones ambiguas;
38. toda referencia operativa a participantes, mensajes, replies, Combined Fragments u otros elementos utiliza su nombre humano y deja el código, cuando exista, como referencia auxiliar;
39. cada paso de construcción incorpora localmente la `Documentation` exacta y los datos de posición, origen/destino, guarda, anidamiento o tipo necesarios según el elemento;
40. los checkpoints se agrupan en bloques amplios y significativos y describen con nombres humanos qué se comprueba;
41. cuando la estructura sea suficientemente compleja, el XMI confirma la pertenencia estructural esperada;
42. la apariencia gráfica no se utiliza como sustituto de la comprobación estructural cuando exista ambigüedad;
43. la materialización Visual Paradigm/XMI permanece trazable y coherente con la fuente canónica;
44. su identificador y nombre permiten localizarlo de forma estable;
45. y el inventario de la familia refleja correctamente su existencia y estado.

Un diagrama visualmente completo no deberá considerarse correcto si contradice las fuentes funcionales, de dominio, arquitectónicas o de diseño vigentes.

Del mismo modo, un diagrama sencillo podrá considerarse suficiente cuando represente con claridad toda la interacción relevante sin introducir complejidad innecesaria.

---

## 18. Estado del marco

### 18.1. Decisiones establecidas

Este marco establece como criterios generales de la familia `DS`:

* los diagramas de secuencia deberán crearse únicamente cuando aporten valor;
* no existirá correspondencia obligatoria entre `CU` y `DS`;
* tampoco existirá correspondencia uno a uno obligatoria entre acciones de `DA` y mensajes de `DS`;
* la numeración `DS` será independiente;
* `DS-000` actuará como documento marco y no como inventario;
* el inventario corresponderá al `README.md`;
* los diagramas podrán pertenecer a nivel conceptual, de diseño o técnico;
* el nivel deberá identificarse expresamente;
* los participantes deberán estar justificados;
* los actores deberán reutilizar el modelo UML vigente;
* los conceptos funcionales no implicarán automáticamente lifelines;
* las responsabilidades conceptuales no implicarán automáticamente clases o servicios;
* los elementos técnicos solo deberán aparecer cuando hayan sido previamente justificados;
* los mensajes deberán expresar intención adecuada al nivel representado;
* los self-messages deberán representar actuaciones internas temporalmente significativas y no utilizarse como relleno;
* los replies conceptuales deberán responder directamente a una solicitud previa;
* las alternativas y excepciones deberán derivarse de fuentes vigentes;
* la documentación anterior o histórica podrá utilizarse como fuente de apoyo y contraste, pero no constituirá autoridad funcional vigente ni justificará por sí sola la incorporación de elementos al modelo activo;
* los operandos podrán permanecer funcionalmente sin mensajes cuando ello sea correcto;
* los Combined Fragments anidados deberán construirse preferentemente de fuera hacia dentro;
* cada fragmento hijo deberá crearse directamente dentro del operando padre que le corresponda;
* la repetición estructural podrá ser necesaria cuando una convergencia prematura altere el significado funcional;
* el Resultado funcional deberá mantenerse diferenciado de estados, incidencias, trazabilidad y comunicaciones cuando corresponda;
* en estructuras suficientemente complejas deberá comprobarse mediante XMI la pertenencia real de fragmentos y mensajes;
* una apariencia gráfica correcta no sustituirá la comprobación estructural cuando exista riesgo de ambigüedad;
* las guías específicas de implementación deberán proporcionar junto a cada elemento la información y documentación necesarias para materializarlo sin búsquedas documentales repetitivas;
* las guías específicas deberán poder recorrerse linealmente y utilizar siempre el nombre humano como referencia operativa principal, dejando `Pxx`, `Mxx`, `Rxx`, `CFxx` y códigos equivalentes únicamente como referencias auxiliares;
* las referencias de posición, anidamiento, origen, destino, continuidad y checkpoints deberán expresar los elementos mediante sus nombres humanos y no únicamente mediante códigos;
* cada paso deberá incorporar localmente la `Documentation` exacta y los datos necesarios para crear el elemento sin utilizar la fuente canónica como diccionario operativo;
* los checkpoints deberán corresponder a bloques amplios y estructural o funcionalmente significativos, evitando paradas artificiales tras pequeñas operaciones;
* el documento `DS-*` conservará la definición canónica de participantes, mensajes, replies, Combined Fragments, guardas, responsabilidades, Resultados y demás semántica UML independiente de herramienta;
* Visual Paradigm 17 conservará la materialización UML editable;
* el XMI podrá utilizarse como mecanismo complementario de comprobación estructural;
* y la materialización Visual Paradigm/XMI deberá mantenerse en correspondencia con la fuente canónica sin adquirir autoridad funcional o conceptual independiente.

### 18.1.1. Separación física de la implementación específica

El DS conserva la semántica de interacción y la información UML independiente de herramienta. La construcción, sus ejemplos operativos y las particularidades de cada representación permanecen en las guías del proyecto de trabajo y en la norma de herramienta NOM-004.

La selección de documentación entregable no exige reproducir el historial de construcción ni las instrucciones operativas, pero sí conservar los datos, restricciones y Documentation necesarios para interpretar y mantener la representación.

---

### 18.2. Validación práctica del marco

Los criterios se aplican según la necesidad real y el nivel de cada interacción. Las decisiones particulares de un DS no se convierten automáticamente en reglas generales. Sólo las necesidades transversales justificadas se incorporan al marco.

La selección documental no acredita una nueva revisión de todos los diagramas ni amplía contrastes anteriores. Cada comprobación material debe identificar versión, artefacto, elementos revisados y límites.

---

### 18.3. Revisión del marco

La elaboración y mantenimiento de los diagramas de la familia podrá revelar nuevas necesidades de ajuste en este documento.

Cualquier modificación deberá responder a una necesidad general de la familia y no únicamente a una particularidad de un diagrama concreto.

Las reglas específicas de un único `DS` deberán permanecer en dicho documento cuando no tengan valor transversal.

Antes de incorporar una nueva regla al marco deberá comprobarse que:

* puede aplicarse a más de un comportamiento;
* no introduce una decisión funcional que corresponda a otra fuente;
* no depende accidentalmente de una limitación concreta de Visual Paradigm;
* y mejora la creación, comprensión, revisión o mantenimiento de los Sequence Diagram.

### 18.4. Estado documental

DS-000 mantiene **1.2 — Consolidado**. Es un marco de familia, no una interacción funcional ni un inventario de diagramas existentes. Los 45 criterios de §17 se aplican según alcance; no equivalen a pruebas de software superadas o a un contraste material nuevo.

Las revisiones mantienen la serie 1.x y se propagan por impacto real. Fuente canónica, representación editable, evidencia visual/XMI y ejecución conservan sus responsabilidades diferenciadas.



Fuentes y navegación del conjunto:

- [Índice de esta familia](README.md).
- [DA-000 — Marco complementario](../DA-diagramas-actividad/DA-000-Marco-Diagramas-Actividad.md).
- [CU-000 — Marco de casos de uso](../../05-casos-uso/CU-00-indices/CU-000-Marco-General-Casos-de-Uso.md).
- [NOM-001 — Nomenclatura documental](../../01-nomenclatura/NOM-001-Nomenclatura-Documental.md).
- [NOM-002 — Nomenclatura UML](../../01-nomenclatura/NOM-002-Nomenclatura-de-Diseno-y-UML.md).
- [ARQ-000 — Gobierno documental](../../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md).
- [Índice de diseño](../README.md).

---

