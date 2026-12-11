# DS-004 — Cambiar credenciales

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-004 — Cambiar credenciales.jpg>).

**Descripción:** Especifica conceptualmente la interacción entre el `Usuario` y las responsabilidades del Sistema necesarias para sustituir de forma controlada sus propias credenciales.

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Identificación del diagrama](#2-identificación-del-diagrama)
3. [3. Alcance](#3-alcance)
4. [4. Fuentes](#4-fuentes)
5. [5. Nivel de representación](#5-nivel-de-representación)
6. [6. Participantes](#6-participantes)
7. [7. Interacción principal](#7-interacción-principal)
8. [8. Determinación del origen y mecanismo de cambio](#8-determinación-del-origen-y-mecanismo-de-cambio)
9. [9. Acreditación de legitimidad](#9-acreditación-de-legitimidad)
10. [10. Propuesta y validación de nuevas credenciales](#10-propuesta-y-validación-de-nuevas-credenciales)
11. [11. Cancelación](#11-cancelación)
12. [12. Aplicación del cambio y determinación del estado efectivo](#12-aplicación-del-cambio-y-determinación-del-estado-efectivo)
13. [13. Credenciales provisionales sustituidas](#13-credenciales-provisionales-sustituidas)
14. [14. Trazabilidad](#14-trazabilidad)
15. [15. Interrupción y estado indeterminado](#15-interrupción-y-estado-indeterminado)
16. [16. Incidencias](#16-incidencias)
17. [17. Resultados funcionales](#17-resultados-funcionales)
18. [18. Combined Fragments](#18-combined-fragments)
19. [19. Mensajes](#19-mensajes)
20. [20. Trazabilidad documental](#20-trazabilidad-documental)
21. [21. Consideraciones UML para la materialización](#21-consideraciones-uml-para-la-materialización)
22. [22. Criterios de validación](#22-criterios-de-validación)
23. [23. Estado y alcance documental](#23-estado-y-alcance-documental)

**Versión:** 1.0 · **Estado:** Consolidado · **Edición de entrega:** 2026-11-19

**Entrega provisional para revisión del tutor — no definitiva.**

## 1. Propósito

Definir la representación mediante diagrama de secuencia de las interacciones conceptuales necesarias para materializar:

`CU-004 — Cambiar credenciales`.

El diagrama deberá permitir comprender principalmente:

* cómo se inicia el cambio de las propias credenciales del `Usuario`;
* cómo se diferencia funcionalmente el origen voluntario u obligatorio del cambio cuando dicha diferencia resulte temporalmente significativa, conservando además el carácter provisional de las credenciales anteriores como condición funcional independiente cuando corresponda;
* cómo se determina conceptualmente la identidad de acceso afectada;
* cómo se determina el mecanismo de cambio aplicable;
* cómo se determinan las condiciones necesarias para realizar el cambio;
* cómo se solicita y aporta la acreditación de legitimidad cuando resulte necesaria;
* cómo se evalúa dicha legitimidad;
* cómo se solicita al `Usuario` una nueva propuesta de credenciales;
* cómo el `Usuario` propone las nuevas credenciales;
* cómo se valida la propuesta;
* cómo puede realizarse una nueva propuesta cuando la anterior no resulte válida y todavía pueda continuarse;
* cómo se trata la cancelación cuando sea solicitada;
* cómo se aplica conceptualmente el cambio;
* cómo se determina posteriormente su estado efectivo;
* cómo se evita identificar automáticamente el intento de aplicación con un cambio realizado;
* cómo se trata un estado inicialmente indeterminado;
* cómo se actúa cuando el estado continúa siendo indeterminado;
* cómo se dejan sin efecto las credenciales provisionales sustituidas cuando corresponda;
* cómo se conserva la trazabilidad exigible;
* cómo se mantiene el Resultado funcional a través del tratamiento común de trazabilidad;
* cómo se comunican al `Usuario` los distintos Resultados funcionales;
* y cómo se representan las alternativas, repeticiones, cancelaciones, interrupciones e incidencias suficientemente relevantes.

`DS-004` no sustituirá a:

* `CU-004`, como fuente funcional principal del comportamiento;
* `DA-003`, como representación principal del flujo global, sus decisiones, ciclos, convergencias y Resultados;
* `RF-SEG-006`;
* `RN-SEG-012`;
* `RF-SEG-007` y `RN-SEG-013`, en lo relativo a las credenciales provisionales procedentes de restablecimiento administrativo;
* las demás reglas de negocio relacionadas;
* las definiciones y relaciones establecidas por el dominio;
* la arquitectura;
* ni el futuro diseño técnico.

Su finalidad será mostrar:

**qué participantes conceptuales colaboran para realizar el cambio de credenciales y en qué orden temporal se producen sus interacciones**.

`DS-004` no deberá trasladar automáticamente:

* las particiones de `DA-003` a lifelines;
* cada actividad de `DA-003` a un mensaje;
* cada `Decision Node` a un Combined Fragment;
* cada `Merge Node` a un elemento explícito del Sequence Diagram;
* ni cada concepto funcional a un participante independiente.

---

## 2. Identificación del diagrama

| Campo                                  | Valor                           |
|----------------------------------------|---------------------------------|
| **Identificador**                      | `DS-004`                        |
| **Nombre**                             | Cambiar credenciales            |
| **Tipo UML**                           | Sequence Diagram                |
| **Caso de uso principal**              | `CU-004 — Cambiar credenciales` |
| **Activity Diagram relacionado**       | `DA-003 — Cambiar credenciales` |
| **Actor principal**                    | `Usuario`                       |
| **Nivel inicial**                      | Conceptual o de análisis        |
| **Representación UML**                 | Creado en Visual Paradigm 17    |
| **XMI**                                | Creado y consolidado            |
| **Fuente funcional principal**         | `CU-004 — Cambiar credenciales` |
| **Fuente gráfica funcional principal** | `DA-003 — Cambiar credenciales` |

El diagrama deberá conservar la trazabilidad:

`CU-004 — Cambiar credenciales`

→ `DA-003 — Cambiar credenciales`

→ `DS-004 — Cambiar credenciales`.

La relación anterior expresa continuidad documental.

No implica que:

* cada paso del caso de uso deba convertirse en un mensaje;
* cada acción del Activity Diagram deba convertirse en una interacción;
* las particiones `Usuario` y `Sistema` deban reproducirse como lifelines;
* ni las responsabilidades conceptuales que se identifiquen en `DS-004` deban convertirse posteriormente en clases, servicios o componentes con idéntico nombre.

---

## 3. Alcance

### 3.1. Comportamiento incluido

`DS-004` representará únicamente las interacciones temporalmente significativas necesarias para comprender:

`Cambiar credenciales`.

El alcance comprenderá, cuando corresponda:

* inicio del cambio;
* determinación del origen relevante;
* determinación de la identidad de acceso;
* determinación del mecanismo aplicable;
* determinación de condiciones;
* acreditación y evaluación de legitimidad;
* solicitud de nuevas credenciales;
* propuesta;
* validación;
* repetición de propuesta;
* cancelación;
* aplicación del cambio;
* determinación del estado efectivo;
* tratamiento del estado indeterminado;
* tratamiento de credenciales provisionales sustituidas;
* trazabilidad;
* incidencias;
* comunicación del Resultado;
* y finalización de la interacción.

### 3.2. Comportamientos excluidos

`DS-004` no representará como parte de su comportamiento principal:

* inicio de sesión;
* cierre de sesión;
* recuperación de credenciales;
* restablecimiento administrativo de credenciales;
* gestión general de usuarios;
* gestión de roles o permisos;
* mecanismos criptográficos concretos;
* almacenamiento físico de credenciales;
* sincronización técnica;
* persistencia concreta;
* ni comunicaciones técnicas cuya existencia no haya sido justificada por una fuente responsable.

El hecho de que unas credenciales provisionales puedan proceder de un restablecimiento administrativo no incorpora dicho restablecimiento a `DS-004`.

`DS-004` comienza desde la perspectiva del cambio que corresponde realizar al propio `Usuario`.

### 3.3. Contextos autenticados existentes

La existencia de un contexto autenticado previo no constituye una precondición universal de `DS-004`.

Cuando un contexto autenticado existente pueda utilizarse como parte de la acreditación de legitimidad, se representará únicamente en el nivel necesario para comprender dicha acreditación.

El cambio de credenciales:

* no cerrará automáticamente otros contextos autenticados existentes;
* no modificará automáticamente su alcance;
* y no creará automáticamente un nuevo contexto autenticado.

Por tanto, no deberá incorporarse al recorrido ordinario de `DS-004` una interacción destinada a cerrar todas las sesiones existentes.

### 3.4. Credencial anterior

`DS-004` no supondrá universalmente que el `Usuario` debe aportar su credencial anterior.

La necesidad de dicha información dependerá del mecanismo de cambio aplicable.

La acreditación de legitimidad deberá representarse de forma suficientemente abstracta para permitir distintos mecanismos compatibles con las fuentes responsables.

### 3.5. Independencia del mecanismo

El Sequence Diagram no fijará:

* tipo concreto de credencial;
* reglas concretas de composición;
* algoritmo criptográfico;
* mecanismo concreto de acreditación;
* canal;
* proveedor;
* almacenamiento;
* ni tecnología.

Los mensajes deberán expresar intención funcional o conceptual.

### 3.6. Estado efectivo y Resultado funcional

`DS-004` deberá mantener diferenciados:

**intento de aplicar el cambio**

**estado efectivo determinado**

y:

**Resultado funcional comunicado**.

Un mensaje destinado a aplicar el cambio no permitirá deducir automáticamente que éste se completó.

Después de la actuación que intente realizar la modificación deberá existir una interacción suficientemente clara para determinar el estado efectivo cuando las fuentes así lo exijan.

### 3.7. Trazabilidad

La trazabilidad forma parte del recorrido funcional relevante, pero no deberá confundirse con:

* el estado efectivo de las credenciales;
* el Resultado funcional;
* ni la propia aplicación del cambio.

Un fallo de trazabilidad no deberá reinterpretar automáticamente un cambio ya determinado como realizado o no realizado.

### 3.8. Identificación de Combined Fragments

Los Combined Fragments de `DS-004` se identificarán preferentemente mediante:

* su nombre funcional;
* su operador UML;
* y las guardas de sus operandos cuando resulten necesarias.

No se utilizarán identificadores auxiliares del tipo:

`F1`, `F2`, `Fn`

como mecanismo principal de referencia.

Esta decisión aplica el criterio adoptado para los diagramas posteriores a `DS-003`: los nombres visibles y funcionales deberán permitir identificar directamente el fragmento sin obligar a consultar una numeración auxiliar que no aporta significado al diagrama.

---

## 4. Fuentes

### 4.1. Fuente funcional principal

La fuente funcional principal es:

`CU-004 — Cambiar credenciales`.

`DS-004` deberá representar sus interacciones sin modificar:

* propósito;
* actor principal;
* disparadores;
* precondiciones;
* postcondiciones;
* responsabilidades;
* alternativas;
* excepciones;
* reglas aplicables;
* criterios de aceptación;
* ni Resultados funcionales.

En particular, deberá conservar que:

* el actor principal es `Usuario`;
* el cambio afecta a sus propias credenciales;
* el cambio puede tener origen voluntario u obligatorio;
* unas credenciales provisionales pueden requerir su sustitución;
* no se exige universalmente conocer la credencial anterior;
* tampoco se exige universalmente disponer previamente de un contexto autenticado;
* la legitimidad deberá resultar suficiente antes de realizar una modificación efectiva;
* una propuesta no válida podrá permitir una nueva propuesta cuando todavía pueda continuarse;
* la cancelación solamente podrá producirse mientras resulte posible;
* la aplicación del cambio no equivale por sí misma a confirmar que éste se realizó;
* deberá poder determinarse suficientemente el estado efectivo alcanzado;
* un estado persistentemente indeterminado no deberá comunicarse como éxito confirmado;
* y el Resultado funcional deberá mantenerse diferenciado de la trazabilidad posterior.

---

### 4.2. Activity Diagram relacionado

`DA-003 — Cambiar credenciales`

constituye la representación complementaria consolidada del flujo global.

`DS-004` no deberá reproducir literalmente todas sus:

* actividades;
* decisiones;
* fusiones;
* guardas;
* ciclos;
* convergencias;
* ni finales.

La relación será:

* `DA-003` explica principalmente **qué recorrido funcional se sigue**;
* `DS-004` explicará principalmente **qué participantes colaboran y en qué orden**.

Las actividades de `DA-003` deberán trasladarse al Sequence Diagram únicamente cuando:

* impliquen una interacción significativa entre participantes;
* resulten necesarias para comprender una decisión temporal;
* produzcan o requieran información funcional relevante;
* o permitan comprender correctamente un Resultado.

En particular, la existencia de las particiones:

* `Usuario`;
* `Sistema`;

en `DA-003` no determina las lifelines de `DS-004`.

La responsabilidad genérica `Sistema` deberá descomponerse únicamente en aquellas responsabilidades conceptuales cuya colaboración resulte necesaria para comprender la secuencia.

---

### 4.3. Marco de diagramas de secuencia

`DS-000 — Marco de diagramas de secuencia`

establece las reglas documentales y conceptuales aplicables a `DS-004`.

En particular, `DS-004` deberá:

* declarar expresamente su nivel de representación;
* justificar sus participantes;
* utilizar mensajes adecuados a dicho nivel;
* mantener una granularidad comprensible;
* utilizar Combined Fragments únicamente cuando exista una alternativa, opción, repetición u otra estructura temporal significativa;
* mantener la trazabilidad con sus fuentes;
* y evitar introducir componentes técnicos todavía no justificados.

La existencia de una decisión en `DA-003` no obligará automáticamente a crear un Combined Fragment en `DS-004`.

Del mismo modo, varias decisiones del Activity Diagram podrán quedar representadas dentro de una misma estructura temporal cuando ello conserve el significado funcional y mejore la comprensión.

---

### 4.4. Diagramas precedentes

Constituyen precedentes de la familia:

* `DS-001 — Iniciar sesión`;
* `DS-002 — Cerrar sesión`;
* `DS-003 — Recuperar credenciales`.

Podrán utilizarse como referencia para:

* nivel de representación;
* granularidad;
* documentación de participantes;
* documentación de mensajes;
* tratamiento de legitimidad;
* tratamiento de credenciales;
* tratamiento de trazabilidad;
* tratamiento de incidencias;
* correspondencia entre la fuente canónica y su materialización UML;
* utilización de Combined Fragments;
* y contraste estructural de la materialización mediante XMI.

No deberán copiarse automáticamente:

* participantes;
* mensajes;
* fragmentos;
* guardas;
* Resultados;
* ni recorridos.

`DS-003` constituye un precedente especialmente próximo porque comparte conceptos relacionados con:

* identidad de acceso;
* legitimidad;
* credenciales;
* modificación efectiva;
* trazabilidad;
* estado indeterminado;
* e incidencias.

Sin embargo:

`Recuperar credenciales`

y:

`Cambiar credenciales`

constituyen comportamientos funcionales diferentes.

`DS-004` deberá disponer únicamente de las interacciones justificadas por `CU-004`, `DA-003` y las restantes fuentes responsables.

La utilización de identificadores auxiliares `Fn` en `DS-003` tampoco constituye una convención aplicable a `DS-004`.

---

### 4.5. Requisitos funcionales y reglas de negocio

Deberán respetarse especialmente:

* `RF-SEG-006`;
* `RN-SEG-012`.

Para el tratamiento de credenciales provisionales deberán considerarse además:

* `RF-SEG-007`;
* `RN-SEG-013`.

Estas dos últimas fuentes no convierten el restablecimiento administrativo en parte de `DS-004`.

Su relevancia consiste en que unas credenciales establecidas administrativamente pueden llegar al cambio con carácter provisional y requerir posteriormente su sustitución por el propio `Usuario`.

También deberán respetarse las reglas transversales vigentes de:

* autenticación;
* seguridad;
* trazabilidad;
* auditoría;
* incidencias;
* y comunicación

cuando resulten aplicables.

`DS-004` no deberá completar mediante decisiones propias aquello que permanezca bajo responsabilidad de dichas fuentes.

---

### 4.6. Dominio

Deberán respetarse especialmente:

* `DOM-001 — Glosario de dominio`;
* `DOM-002 — Reglas de negocio del dominio`;
* `DOM-003 — Modelo conceptual del dominio`.

Los términos:

* `Usuario`;
* identidad de acceso;
* credenciales;
* credenciales provisionales;
* autenticación;
* contexto autenticado;
* legitimidad;
* `Auditoria`;
* Resultado;
* estado efectivo;
* incidencia;
* y comunicación

deberán conservar el significado establecido por las fuentes responsables.

La representación en `DS-004` no deberá convertir automáticamente un concepto funcional en:

* clase;
* tabla;
* atributo;
* servicio;
* componente;
* repositorio;
* ni participante UML independiente.

---

### 4.7. Arquitectura y nomenclatura

También deberán respetarse:

* `ARQ-000 — Marco de documentación y gobierno de la arquitectura`;
* `NOM-001 — Nomenclatura documental`;
* `NOM-002 — Nomenclatura de diseño y UML`.

`ARQ-000` determina la responsabilidad documental de la familia `DS`.

`NOM-001` gobierna la identificación, nombre físico, estado y versionado documental.

`NOM-002` gobierna la nomenclatura y representación de los elementos UML.

`DS-004` deberá mantenerse independiente de decisiones todavía no consolidadas sobre:

* implementación;
* persistencia;
* comunicación técnica;
* transacciones;
* sincronización;
* funcionamiento local u offline;
* mecanismos criptográficos;
* y tecnologías concretas.

---

## 5. Nivel de representación

`DS-004` se mantiene en nivel:

**conceptual o de análisis**.

Los participantes deberán representar:

* actores;
* responsabilidades conceptuales;
* o elementos suficientemente justificados por las fuentes vigentes.

No deberán interpretarse automáticamente como:

* clases;
* servicios;
* controladores;
* componentes;
* interfaces;
* repositorios;
* tablas;
* módulos;
* procesos técnicos;
* ni elementos definitivos de implementación.

Los mensajes deberán expresar:

* solicitudes;
* aportaciones;
* evaluaciones;
* determinaciones;
* Resultados;
* o actuaciones

en términos funcionales o conceptuales.

Se evitarán denominaciones que anticipen:

* tecnologías;
* protocolos;
* almacenamiento;
* frameworks;
* APIs;
* mecanismos criptográficos;
* canales concretos;
* transacciones técnicas;
* o estructuras de persistencia

que todavía no hayan sido definidas por una fuente responsable.

El nivel conceptual deberá permitir determinar si la distribución de responsabilidades y su colaboración temporal resultan coherentes antes de adoptar posteriormente decisiones de diseño técnico.

La reutilización de una misma responsabilidad conceptual en varios Sequence Diagrams no implica que dicha responsabilidad constituya ya un componente arquitectónico consolidado.

---

## 6. Participantes

### 6.1. Criterio general

`DS-004` utiliza seis lifelines:

1. `Usuario`;
2. `Cambio de credenciales`;
3. `Acreditación de legitimidad`;
4. `Gestión de credenciales`;
5. `Trazabilidad`;
6. `Comunicación`.

Esta distribución permite separar:

* la iniciativa y participación del actor;
* la coordinación global del cambio;
* la acreditación necesaria para autorizar una modificación;
* la gestión funcional de las credenciales y determinación de su estado efectivo;
* la conservación de trazabilidad;
* y las comunicaciones excepcionales asociadas a incidencias cuando resulten necesarias.

La existencia de estas lifelines no implica que deban existir posteriormente seis:

* clases;
* servicios;
* componentes;
* módulos;
* interfaces;
* ni elementos de implementación

con los mismos nombres.

Tampoco implica que una responsabilidad conceptual reutilizada desde `DS-003` haya adquirido por ello naturaleza arquitectónica definitiva.

---

### 6.2. `Usuario`

**Tipo UML:** Actor reutilizado del modelo vigente.

**Descripción:**

Actor que participa en el cambio de sus propias credenciales. Puede iniciar voluntariamente el cambio o participar en un cambio obligatorio, aportar identificación o acreditación cuando resulte necesaria, proponer nuevas credenciales, realizar nuevas propuestas, solicitar la cancelación mientras resulte posible y recibir el Resultado funcional del cambio.

En `DS-004`, el `Usuario` podrá:

* iniciar voluntariamente el cambio cuando corresponda;
* participar en un cambio exigido por una obligación funcional;
* participar en la sustitución de credenciales provisionales;
* aportar información necesaria para determinar la identidad de acceso cuando corresponda;
* aportar la acreditación de legitimidad exigida por el mecanismo aplicable;
* proponer nuevas credenciales;
* realizar una nueva propuesta cuando resulte posible;
* solicitar la cancelación mientras todavía pueda producirse;
* y recibir el Resultado funcional correspondiente.

La participación del `Usuario` no implica universalmente que:

* se encuentre previamente autenticado;
* exista un contexto autenticado;
* deba aportar la credencial anterior;
* la legitimidad ya haya sido acreditada;
* la propuesta vaya a resultar válida;
* el cambio vaya a completarse;
* ni pueda cancelarse en cualquier momento.

`Usuario` reutiliza el actor UML vigente y no constituye una copia específica creada para `DS-004`.

---

### 6.3. `Cambio de credenciales`

**Tipo conceptual:** responsabilidad principal de coordinación.

**Descripción:**

Representa la responsabilidad conceptual que coordina temporalmente el cambio de credenciales propias del `Usuario`. Determina el recorrido aplicable, coordina la identificación cuando resulte necesaria, solicita la acreditación de legitimidad, recibe y coordina la propuesta de nuevas credenciales, solicita su validación y aplicación, conserva el Resultado funcional determinado y coordina la trazabilidad y las comunicaciones necesarias sin representar un componente técnico concreto.

Será responsable de articular conceptualmente:

* recepción o inicio del cambio;
* consideración del origen relevante cuando corresponda;
* determinación de la identidad de acceso afectada;
* determinación del mecanismo aplicable;
* determinación de las condiciones necesarias;
* coordinación con `Acreditación de legitimidad`;
* decisión de continuar o no conforme al Resultado de legitimidad;
* solicitud de nuevas credenciales al `Usuario`;
* coordinación de la propuesta y su validación;
* tratamiento de una nueva propuesta cuando resulte posible;
* tratamiento de la cancelación;
* coordinación con `Gestión de credenciales`;
* conservación del Resultado funcional obtenido;
* solicitud de trazabilidad;
* tratamiento conceptual de incidencias;
* y comunicación final adecuada al `Usuario`.

No deberá interpretarse automáticamente como:

* controlador;
* endpoint;
* servicio de aplicación;
* clase;
* componente;
* API;
* módulo;
* ni implementación del caso de uso.

`Cambio de credenciales` coordina la interacción, pero no deberá absorber responsabilidades que resulte necesario mantener separadas para comprender temporalmente el comportamiento.

---

### 6.4. `Acreditación de legitimidad`

**Tipo conceptual:** responsabilidad de acreditación y evaluación.

**Descripción:**

Representa la responsabilidad conceptual encargada de determinar si existe legitimidad suficiente para modificar las credenciales afectadas. Puede utilizar el contexto disponible y, cuando resulte necesario, solicitar al `Usuario` acreditación adicional, evaluar nuevas acreditaciones permitidas e informar a `Cambio de credenciales` del Resultado vigente sin imponer un mecanismo técnico concreto.

Podrá intervenir para:

* determinar qué acreditación resulta necesaria según el mecanismo aplicable;
* solicitar conceptualmente dicha acreditación;
* recibir la información o evidencia aportada;
* evaluarla;
* y devolver un Resultado de legitimidad suficiente o insuficiente.

La responsabilidad no presupone:

* contraseña anterior;
* segundo factor;
* código;
* documento;
* evidencia concreta;
* contexto autenticado;
* proveedor de identidad;
* mecanismo criptográfico;
* ni procedimiento técnico determinado.

Cuando un contexto autenticado existente resulte suficiente o forme parte del mecanismo aplicable, podrá ser considerado conceptualmente sin convertirlo necesariamente en una lifeline independiente.

`Acreditación de legitimidad` no deberá aplicar el cambio de credenciales.

Su responsabilidad termina en la determinación funcional necesaria para que la coordinación pueda decidir si el cambio puede continuar.

---

### 6.5. `Gestión de credenciales`

**Tipo conceptual:** responsabilidad de gestión funcional de credenciales.

**Descripción:**

Representa la responsabilidad conceptual encargada de validar las propuestas de nuevas credenciales, intentar aplicar el cambio cuando corresponda, determinar su estado efectivo, tratar un estado inicialmente indeterminado y dejar sin efecto credenciales provisionales sustituidas cuando el cambio haya quedado determinado como realizado.

Podrá participar para:

* validar una propuesta de nuevas credenciales cuando dicha validación requiera una interacción diferenciada;
* aplicar conceptualmente el cambio;
* determinar posteriormente el estado efectivo alcanzado;
* colaborar en el tratamiento de un estado inicialmente indeterminado;
* informar si el cambio se encuentra suficientemente determinado como realizado o no realizado;
* y dejar sin efecto las credenciales provisionales sustituidas cuando corresponda.

La solicitud de:

`Aplicar cambio`

no implica por sí misma:

`cambio realizado`.

`Gestión de credenciales` deberá permitir mantener diferenciados conceptualmente:

* intento de modificación;
* estado efectivo;
* y Resultado funcional.

No deberá interpretarse automáticamente como:

* tabla de credenciales;
* repositorio;
* gestor de secretos;
* servicio criptográfico;
* transacción;
* base de datos;
* proveedor de identidad;
* ni componente técnico definitivo.

---

### 6.6. `Trazabilidad`

**Tipo conceptual:** responsabilidad transversal de trazabilidad.

**Descripción:**

Representa la responsabilidad conceptual encargada de conservar la trazabilidad exigible del cambio y comunicar el Resultado de dicha conservación, sin almacenar ni trasladar innecesariamente credenciales, secretos o evidencias sensibles y sin modificar el Resultado funcional previamente determinado.

Podrá recibir información relativa a:

* actuación realizada;
* identidad de acceso afectada cuando proceda;
* origen funcional relevante;
* Resultado funcional;
* estado efectivo suficientemente determinado;
* incidencias relevantes;
* y demás información exigida por las fuentes responsables.

No deberá conservar innecesariamente:

* credenciales en claro;
* secretos reutilizables;
* evidencias sensibles completas;
* ni información cuya persistencia no resulte necesaria.

`Trazabilidad` deberá devolver o permitir conocer conceptualmente si la trazabilidad exigible:

* se ha conservado suficientemente;
* o requiere tratamiento adicional.

Un fallo de trazabilidad no deberá modificar automáticamente:

* el estado efectivo de las credenciales;
* ni el Resultado funcional previamente determinado.

`Trazabilidad` no implica:

* tabla concreta;
* clase `Auditoria`;
* repositorio;
* fichero de log;
* sistema externo;
* servicio técnico;
* ni mecanismo de persistencia determinado.

---

### 6.7. `Comunicación`

**Tipo conceptual:** responsabilidad transversal de comunicación.

**Descripción:**

Representa la responsabilidad conceptual encargada de originar o gestionar una comunicación cuando una incidencia relacionada con el cambio de credenciales requiera intervención posterior.

Podrá participar especialmente ante:

* incidencia del mecanismo aplicable;
* estado persistentemente indeterminado;
* fallo de trazabilidad que requiera intervención;
* interrupción que origine una incidencia;
* u otra situación funcionalmente equivalente respaldada por las fuentes vigentes.

Su participación será excepcional cuando se utilice para comunicar incidencias.

La comunicación ordinaria del Resultado al `Usuario` podrá permanecer bajo la coordinación de:

`Cambio de credenciales`

sin requerir que todo Resultado atraviese la lifeline `Comunicación`.

No implica:

* correo electrónico;
* SMS;
* notificación push;
* llamada;
* cola de mensajes;
* servicio externo;
* destinatario técnico concreto;
* plantilla;
* prioridad;
* ni canal determinado.

La existencia de esta responsabilidad conceptual tampoco implica la creación posterior de una clase o servicio denominado `Comunicación`.

---

### 6.8. Responsabilidades que no constituyen lifelines independientes

No se crearán inicialmente lifelines independientes para:

* identidad de acceso;
* credenciales;
* credenciales provisionales;
* mecanismo de cambio;
* condiciones de cambio;
* propuesta;
* Resultado;
* estado efectivo;
* incidencia;
* evidencia;
* autenticación;
* contexto autenticado;
* `Auditoria`;
* `Persona`;
* `Rol`;
* `Permiso`;
* `UsuarioRol`;
* `PermisoRol`;
* ni `Tipo`.

Estos conceptos podrán formar parte del significado de:

* mensajes;
* respuestas;
* condiciones;
* guardas;
* operandos;
* notas;
* o Resultados

cuando corresponda, pero su existencia conceptual no justifica por sí sola convertirlos en participantes de la interacción.

En particular:

`Resultado funcional`

deberá conservarse como información funcional a través de la interacción y no como participante autónomo.

Del mismo modo:

`estado efectivo`

representará información que deberá poder determinarse suficientemente después de intentar aplicar el cambio, no una responsabilidad autónoma.

---

### 6.9. Participantes técnicos que no deberán incorporarse

No se consideran participantes necesarios de `DS-004`, en su nivel actual:

* pantalla de cambio de credenciales;
* formulario;
* cliente;
* servidor;
* API;
* controlador;
* endpoint;
* middleware;
* repositorio;
* base de datos;
* tabla de usuarios;
* tabla de credenciales;
* servicio de correo;
* servidor SMTP;
* servicio SMS;
* proveedor push;
* cola de mensajes;
* proveedor de identidad;
* gestor de secretos;
* servicio criptográfico;
* almacenamiento local;
* gestor de transacciones;
* sincronizador;
* framework;
* ni otros elementos técnicos todavía no definidos.

Su incorporación únicamente estará justificada si una fuente posterior consolidada exige representar una interacción concreta con alguno de ellos y el diagrama evoluciona hacia un nivel de diseño o técnico.

---

### 6.10. Orden de lifelines

La representación vigente en Visual Paradigm 17 utiliza el siguiente orden de izquierda a derecha:

`Usuario`

→ `Cambio de credenciales`

→ `Acreditación de legitimidad`

→ `Gestión de credenciales`

→ `Trazabilidad`

→ `Comunicación`.

Este orden expresa una disposición de lectura y no una dependencia arquitectónica.

La revisión visual y mediante XMI confirma que dicha disposición permite mantener una lectura suficientemente clara de las interacciones y de los Combined Fragments sin alterar las responsabilidades documentadas.

---

## 7. Interacción principal

### 7.1. Criterio general

La interacción principal de:

`DS-004 — Cambiar credenciales`

representará la colaboración temporal entre:

`Usuario`

→ `Cambio de credenciales`

→ `Acreditación de legitimidad`

→ `Gestión de credenciales`

→ `Trazabilidad`

→ `Comunicación`

cuando cada responsabilidad resulte necesaria.

La secuencia no deberá interpretarse como una cadena rígida en la que todas las lifelines deban participar necesariamente en todos los recorridos.

En particular:

- `Acreditación de legitimidad` participará cuando resulte necesario determinar o acreditar legitimidad;
- `Gestión de credenciales` participará en las actuaciones funcionales relacionadas con validación, aplicación y estado efectivo;
- `Trazabilidad` participará cuando corresponda conservar la trazabilidad exigible;
- `Comunicación` participará cuando una incidencia o situación excepcional requiera una comunicación adicional mediante dicha responsabilidad.

La comunicación ordinaria del Resultado al `Usuario` podrá realizarse directamente desde:

`Cambio de credenciales`.

---

### 7.2. Inicio conceptual

El inicio deberá permitir representar los distintos orígenes funcionales sin crear actores especializados.

Conceptualmente se distinguirán:

* cambio voluntario;
* cambio obligatorio.

El carácter provisional de las credenciales anteriores no constituirá un tercer origen mutuamente excluyente.

Podrá coexistir con una obligación de cambio y deberá conservarse como condición funcional independiente cuando produzca consecuencias posteriores.

No deberán crearse actores distintos como:

* `Usuario autenticado`;
* `Usuario obligado`;
* `Usuario con credenciales provisionales`;
* ni equivalentes.

Las diferencias deberán representarse mediante condiciones, mensajes y Combined Fragments cuando resulten temporalmente significativas.

---

### 7.3. Recorrido principal de referencia

Como recorrido de referencia, `DS-004` deberá permitir interpretar conceptualmente:

1. inicio del cambio;
2. determinación del origen funcional relevante;
3. determinación de la identidad de acceso afectada cuando resulte necesaria;
4. determinación del mecanismo aplicable;
5. determinación de las condiciones necesarias;
6. acreditación suficiente de legitimidad;
7. solicitud de nuevas credenciales;
8. propuesta del `Usuario`;
9. validación;
10. posible repetición de la propuesta;
11. posible cancelación antes de la aplicación;
12. aplicación del cambio cuando corresponda;
13. determinación del estado efectivo;
14. tratamiento del estado indeterminado cuando corresponda;
15. tratamiento de credenciales provisionales sustituidas cuando corresponda;
16. determinación y conservación del Resultado funcional;
17. conservación de trazabilidad;
18. tratamiento de incidencias cuando corresponda;
19. comunicación del Resultado funcional al `Usuario`;
20. y finalización de la interacción.

Este recorrido constituye una referencia de lectura.

No implica que todos sus pasos deban materializarse como mensajes independientes.

Deberá conservarse especialmente:

**Resultado funcional determinado**

→ **trazabilidad**

→ **comunicación del Resultado**.

---

### 7.4. Resultados conservados durante la interacción

La coordinación deberá poder conservar conceptualmente la información necesaria para distinguir, según el recorrido alcanzado:

- cambio completado;
- cambio no realizado;
- cambio cancelado;
- Resultado no confirmado.

Esta información no constituirá una lifeline independiente.

Cuando distintos recorridos converjan antes de la trazabilidad, la convergencia temporal no deberá provocar:

- pérdida;
- sustitución;
- ni recalculado injustificado

del Resultado funcional previamente determinado.

---

## 8. Determinación del origen y mecanismo de cambio

### 8.1. Origen del cambio

El origen podrá ser funcionalmente relevante para interpretar el recorrido.

Se distinguirán conceptualmente, cuando corresponda:

- `[cambio voluntario]`;
- `[cambio obligatorio]`.

El carácter provisional de las credenciales anteriores podrá coexistir con la obligación de sustituirlas y deberá conservarse como condición funcional relevante cuando afecte al recorrido posterior.

No deberá suponerse que:

`credenciales provisionales`

constituye un actor, participante o mecanismo diferente.

---

### 8.2. Inicio voluntario

En el recorrido voluntario, el mensaje inicial se representa conceptualmente como:

`Usuario → Cambio de credenciales: Solicitar cambio de credenciales`

La denominación expresa intención funcional.

No presupone:

- contraseña;
- formulario;
- pantalla;
- endpoint;
- contexto autenticado;
- ni credencial anterior.

---

### 8.3. Inicio obligatorio

Cuando una fuente responsable determine una obligación de cambio, la interacción deberá permitir que:

`Cambio de credenciales`

informe al:

`Usuario`

de la necesidad de sustituir sus credenciales.

Conceptualmente:

`Cambio de credenciales → Usuario: Informar necesidad de cambio`

La información no deberá revelar detalles sensibles innecesarios.

Después de esta interacción, el recorrido deberá converger con el cambio ordinario antes de determinar el mecanismo aplicable.

No se duplicará el resto de la secuencia únicamente porque el origen sea obligatorio.

---

### 8.4. Credenciales provisionales

Cuando las credenciales anteriores tengan carácter provisional, `DS-004` deberá conservar dicha condición durante el recorrido.

Podrá documentarse mediante una condición funcional como:

`[credenciales provisionales]`

sin crear una lifeline adicional.

El hecho de que las credenciales sean provisionales no implica que `DS-004` deba representar:

- quién las estableció;
- cómo fueron comunicadas;
- el restablecimiento administrativo anterior;
- ni la actuación del `Administrador del Sistema`.

La relevancia temporal aparece posteriormente, una vez determinado suficientemente que el cambio se ha realizado, porque las credenciales provisionales sustituidas deberán dejar de resultar utilizables conforme al mecanismo aplicable.

---

### 8.5. Identidad de acceso afectada

La coordinación deberá disponer de información suficiente para determinar sobre qué identidad de acceso se pretende actuar.

Cuando dicha determinación requiera una interacción explícita con el `Usuario`, podrá representarse conceptualmente mediante:

`Cambio de credenciales → Usuario: Solicitar identificación de acceso`

`Usuario → Cambio de credenciales: Aportar identificación de acceso`

`Aportar identificación de acceso` se representa como reply conceptual de:

`Solicitar identificación de acceso`.

La utilización de reply expresa la respuesta temporal directa a la solicitud y no introduce semántica técnica adicional.

No obstante, estos mensajes no serán obligatorios cuando la identidad de acceso ya resulte suficientemente determinada por el contexto aplicable.

Por tanto, esta interacción deberá quedar subordinada a una condición funcional y no convertirse en una exigencia universal.

---

### 8.6. Determinación del mecanismo

La coordinación deberá determinar conceptualmente qué mecanismo de cambio resulta aplicable.

La determinación se mantiene como responsabilidad interna de:

`Cambio de credenciales`

porque no requiere una colaboración temporal adicional con otra lifeline.

La representación UML definitiva no incorpora un self-message:

`Determinar mecanismo de cambio`.

La selección entre:

`[sin mecanismo aplicable]`

y:

`[mecanismo aplicable]`

queda expresada suficientemente mediante:

`alt — Mecanismo de cambio`.

No deberá añadirse un mensaje artificial únicamente para trasladar literalmente una acción de `DA-003` o justificar la entrada en el Combined Fragment.

El Sequence Diagram no deberá especificar:

* contraseña;
* código;
* token;
* enlace;
* segundo factor;
* proveedor;
* canal;
* protocolo;
* ni mecanismo técnico concreto.

Después de determinar el mecanismo deberá utilizarse:

`alt — Mecanismo de cambio`

con operandos:

* `[mecanismo aplicable]`;
* `[sin mecanismo aplicable]`.

El operando:

`[mecanismo aplicable]`

permitirá continuar hacia las condiciones y acreditación necesarias.

El operando:

`[sin mecanismo aplicable]`

no permitirá iniciar:

* acreditación;
* propuesta de nuevas credenciales;
* validación;
* cancelación;
* ni aplicación del cambio.

La denominación:

`[sin mecanismo aplicable]`

deberá mantenerse de forma idéntica en:

* este apartado;
* §18;

* Visual Paradigm 17;
* y XMI.

---

### 8.7. Mecanismo no aplicable

Cuando:

`[sin mecanismo aplicable]`

no deberá iniciarse:

* acreditación de legitimidad;
* propuesta de nuevas credenciales;
* validación;
* cancelación;
* aplicación del cambio;
* ni determinación de estado posterior a una aplicación inexistente.

El operando:

`[sin mecanismo aplicable]`

permanece sin mensajes en la representación UML definitiva.

La ausencia de mensajes no significa ausencia de significado funcional. Expresa que la coordinación ya dispone de información suficiente para determinar que no existe un mecanismo aplicable y que no resulta necesaria una colaboración temporal adicional dentro de dicho operando.

El Resultado funcional deberá conservarse conceptualmente como:

`Cambio no realizado`.

La ausencia de mecanismo no deberá confundirse con:

* legitimidad insuficiente;
* propuesta no válida;
* cancelación;
* cambio no realizado después de haber intentado una aplicación;
* ni estado indeterminado.

Si la situación origina además una incidencia que requiere intervención, dicha comunicación se tratará posteriormente mediante el bloque común:

`opt — Comunicación de incidencia`.

No deberá duplicarse dicha comunicación dentro de:

`[sin mecanismo aplicable]`.

---

### 8.8. Condiciones necesarias

Cuando exista un mecanismo aplicable, deberán determinarse las condiciones necesarias para utilizarlo.

Las condiciones podrán incluir conceptualmente aquello que las fuentes responsables establezcan, pero `DS-004` no deberá inventar:

- conectividad obligatoria;
- dispositivo concreto;
- canal;
- credencial anterior;
- segundo factor;
- contexto autenticado;
- ni ninguna otra condición universal.

Cuando una condición necesaria no se encuentre disponible, el recorrido deberá aplicar el tratamiento definido por las fuentes sin reducir las condiciones de seguridad.

---

## 9. Acreditación de legitimidad

### 9.1. Principio general

Antes de aplicar una modificación efectiva deberá determinarse suficientemente que el actor se encuentra legitimado para modificar las credenciales afectadas.

La acreditación no deberá representarse como equivalente universal a:

`introducir credencial anterior`.

Tampoco deberá identificarse universalmente con:

`estar autenticado`.

El mecanismo aplicable determinará qué información, contexto o evidencia resulta suficiente.

---

### 9.2. Determinación de la acreditación necesaria

La coordinación podrá solicitar a:

`Acreditación de legitimidad`

la acreditación necesaria conforme al mecanismo aplicable.

Conceptualmente:

`Cambio de credenciales → Acreditación de legitimidad: Solicitar acreditación de legitimidad`

`Acreditación de legitimidad` determinará conceptualmente qué información, contexto o evidencia resulta necesaria para evaluar la legitimidad.

El Resultado deberá permitir distinguir si:

* un contexto existente resulta suficiente;
* se requiere acreditación adicional;
* o no puede alcanzarse legitimidad suficiente conforme al mecanismo aplicable.

---

### 9.3. Contexto existente suficiente

Cuando el contexto existente permita acreditar suficientemente la legitimidad:

`Acreditación de legitimidad`

podrá determinar:

`legitimidad suficiente`

sin exigir artificialmente una nueva acreditación equivalente.

En este caso no se ejecutará:

`opt — Acreditación adicional`.

La ausencia de dicho fragmento opcional expresará que no resulta necesaria interacción adicional con el `Usuario`.

La existencia de un contexto suficiente no implica que todo contexto autenticado resulte suficiente para cualquier cambio de credenciales.

Su suficiencia dependerá siempre del mecanismo y de las condiciones aplicables.

---

### 9.4. Acreditación adicional

Cuando resulte necesaria una acreditación adicional, podrá representarse conceptualmente:

`Acreditación de legitimidad → Usuario: Solicitar acreditación`

`Usuario → Acreditación de legitimidad: Aportar acreditación`

`Acreditación de legitimidad` evaluará conceptualmente la información o evidencia aportada.

Posteriormente comunicará a:

`Cambio de credenciales`

el Resultado necesario para decidir la continuidad del cambio.

Conceptualmente:

`Acreditación de legitimidad → Cambio de credenciales: Informar resultado de acreditación`

La formulación mantiene separadas:

* la coordinación global del cambio;
* y la responsabilidad específica de solicitar, recibir y evaluar la acreditación.

No presupone qué evidencia concreta aporta el `Usuario`.

En la representación UML definitiva:

`Informar resultado de acreditación`

se sitúa después de:

`opt — Acreditación adicional`

y no dentro de dicho fragmento.

De este modo, el Resultado inicial de acreditación se comunica tanto cuando ha sido necesaria una interacción adicional con el `Usuario` como cuando el contexto disponible ha resultado suficiente sin dicha interacción.

`Informar resultado de acreditación` se representa como reply conceptual de:

`Solicitar acreditación de legitimidad`.

---

### 9.5. Resultado de legitimidad

La evaluación deberá permitir distinguir:

- `[legitimidad suficiente]`;
- `[legitimidad insuficiente]`.

Solo la primera permitirá continuar hacia la propuesta y posterior aplicación del cambio.

La legitimidad insuficiente no deberá confundirse con:

- propuesta de credenciales no válida;
- fallo al aplicar el cambio;
- cancelación;
- ni incidencia técnica.

---

### 9.6. Nuevo intento de acreditación

Cuando la legitimidad resulte insuficiente, `DS-004` no deberá asumir automáticamente que el procedimiento finaliza.

Si las reglas aplicables permiten realizar un nuevo intento de forma segura, deberá utilizarse:

`loop — Nueva acreditación`

con guarda:

`[legitimidad insuficiente y puede intentarse nuevamente de forma segura]`.

Cada repetición actualizará el Resultado vigente de acreditación.

Cada repetición contiene, en este orden conceptual:

1. `Acreditación de legitimidad → Usuario: Solicitar nueva acreditación`;
2. `Usuario → Acreditación de legitimidad: Aportar nueva acreditación`;
3. `Acreditación de legitimidad → Cambio de credenciales: Informar nuevo resultado de acreditación`.

`Aportar nueva acreditación` se representa como reply conceptual de:

`Solicitar nueva acreditación`.

En cambio:

`Informar nuevo resultado de acreditación`

se representa como mensaje conceptual ordinario.

No constituye un nuevo reply de:

`Solicitar acreditación de legitimidad`

porque comunica al coordinador el Resultado actualizado después de una nueva actuación realizada dentro del ciclo.

Cuando deje de cumplirse la condición del `loop`, el recorrido continuará hacia:

`alt — Resultado de acreditación`.

Si el Resultado vigente continúa siendo:

`[legitimidad insuficiente]`

el cambio no podrá continuar.

No se utilizará una guarda adicional:

`[legitimidad insuficiente y no puede continuarse]`.

La imposibilidad de continuar quedará expresada mediante la salida del `loop` y el operando definitivo:

`[legitimidad insuficiente]`.

No se fijará en `DS-004`:

* número máximo universal de intentos;
* tiempo de espera;
* bloqueo;
* penalización;
* ni otra política concreta

salvo que una fuente responsable la establezca.

---

### 9.7. Estructura UML para legitimidad

La representación UML de la acreditación deberá conservar el siguiente orden conceptual dentro de:

`alt — Mecanismo de cambio → [mecanismo aplicable]`.

Primero deberá producirse la acreditación inicial necesaria.

Cuando el contexto disponible no resulte suficiente y sea necesaria interacción adicional con el `Usuario`, se utilizará:

`opt — Acreditación adicional`

con guarda:

`[acreditación adicional requerida]`.

Después de la primera evaluación deberá conservarse el Resultado vigente de acreditación.

Cuando dicho Resultado sea insuficiente y pueda realizarse un nuevo intento de forma segura, se utilizará:

`loop — Nueva acreditación`

con guarda:

`[legitimidad insuficiente y puede intentarse nuevamente de forma segura]`.

El `loop` se situará:

* después de la primera acreditación;
* y antes de la decisión definitiva sobre legitimidad.

Cada repetición actualizará conceptualmente el Resultado vigente.

Después del `loop` deberá utilizarse:

`alt — Resultado de acreditación`

con operandos:

* `[legitimidad suficiente]`;
* `[legitimidad insuficiente]`.

Por tanto, la estructura será:

`Solicitar acreditación de legitimidad`

→ `opt — Acreditación adicional`

→ `Informar resultado de acreditación`

→ `loop — Nueva acreditación`

→ `alt — Resultado de acreditación`.

El `loop` no deberá situarse después del `alt — Resultado de acreditación`.

Tampoco deberá anidarse dentro de:

`[legitimidad insuficiente]`.

La decisión definitiva deberá evaluar el último Resultado de acreditación disponible después de todos los intentos permitidos.

No se asignarán identificadores:

`F1`, `F2`, `Fn`.

Los fragmentos se identificarán mediante:

* nombre funcional;
* operador UML;
* guardas;
* y posición estructural.

---

## 10. Propuesta y validación de nuevas credenciales

### 10.1. Inicio de la propuesta

Una vez determinada suficientemente la legitimidad, la coordinación podrá solicitar al `Usuario` una propuesta de nuevas credenciales.

Conceptualmente:

`Cambio de credenciales → Usuario: Solicitar nuevas credenciales`

El mensaje no deberá especificar:

- contraseña;
- PIN;
- código;
- token;
- secreto;
- evidencia concreta;
- formato técnico;
- ni interfaz.

---

### 10.2. Propuesta del Usuario

El `Usuario` podrá responder:

`Usuario → Cambio de credenciales: Proponer nuevas credenciales`

`Proponer nuevas credenciales` se representa como reply conceptual de:

`Solicitar nuevas credenciales`.

La propuesta constituye información sensible.

Su representación en el Sequence Diagram expresa únicamente la existencia funcional de la aportación.

No implica que el valor concreto deba:

- mostrarse en el diagrama;
- conservarse en trazabilidad;
- registrarse;
- ni transmitirse mediante un mecanismo técnico determinado.

---

### 10.3. Validación

La coordinación deberá provocar la validación de la propuesta conforme a las condiciones aplicables.

Conceptualmente podrá representarse:

`Cambio de credenciales → Gestión de credenciales: Validar propuesta`

`Gestión de credenciales → Cambio de credenciales: Informar resultado de validación`

El Resultado deberá distinguir:

* `[propuesta válida]`;
* `[propuesta no válida]`.

La validación no deberá introducir en `DS-004` reglas concretas de:

* longitud;
* complejidad;
* caducidad;
* historial;
* composición;
* reutilización;
* ni formato

que no estén definidas por una fuente responsable.

---

### 10.4. Propuesta válida

Cuando la propuesta resulte válida:

`[propuesta válida]`

el recorrido podrá continuar hacia la posible cancelación y posterior aplicación del cambio.

La validación satisfactoria no implica todavía:

`cambio realizado`.

Hasta ese momento las nuevas credenciales son únicamente una propuesta aceptable para intentar efectuar la sustitución.

---

### 10.5. Propuesta no válida

Una propuesta no válida no implica automáticamente que exista una nueva interacción con el `Usuario`.

Cuando el Resultado vigente sea no satisfactorio y todavía pueda realizarse una nueva propuesta, el tratamiento se realizará mediante:

`loop — Nueva propuesta`

cuya guarda será:

`[propuesta no válida y nueva propuesta permitida]`.

Dentro de cada repetición, la coordinación informará al `Usuario` mediante:

`Cambio de credenciales → Usuario: Informar propuesta no aceptada`.

La información deberá ser suficiente para permitir una nueva propuesta cuando resulte procedente, pero no deberá revelar:

* información sensible innecesaria;
* detalles internos de seguridad;
* reglas que deban permanecer protegidas;
* ni información que facilite eludir controles.

Cuando, después de los intentos permitidos, el Resultado vigente continúe siendo:

`[propuesta no válida]`

el recorrido saldrá del `loop` y será evaluado mediante:

`alt — Validación de propuesta`.

En dicho operando no deberá repetirse artificialmente:

`Informar propuesta no aceptada`.

El Resultado funcional se conservará como:

`Cambio no realizado`

y será comunicado posteriormente mediante el bloque común:

`alt — Comunicación del Resultado`.

---

### 10.6. Nueva propuesta

Cuando la propuesta no resulte válida deberá determinarse si todavía puede realizarse una nueva propuesta.

Conceptualmente deberán distinguirse:

`[propuesta no válida y nueva propuesta permitida]`

y la situación en la que, después de los intentos permitidos, la propuesta continúa siendo no válida.

Cuando pueda realizarse una nueva propuesta, el recorrido deberá permitir:

`Informar propuesta no aceptada`

→ `Solicitar nuevas credenciales`

→ `Proponer nuevas credenciales`

→ `Validar propuesta`

→ `Informar resultado de validación`.

Cada nuevo intento actualizará el Resultado vigente de validación.

La repetición continuará únicamente mientras:

`[propuesta no válida y nueva propuesta permitida]`.

Cuando deje de cumplirse dicha condición, el recorrido abandonará el ciclo y continuará hacia la decisión definitiva sobre el Resultado vigente.

Si el Resultado vigente es:

`[propuesta válida]`

el recorrido podrá continuar hacia la posible cancelación y posterior aplicación.

Si el Resultado vigente es:

`[propuesta no válida]`

el recorrido determinará:

`Cambio no realizado`.

No deberá modelarse después del ciclo una nueva decisión destinada a preguntar nuevamente si puede realizarse otra propuesta.

La posibilidad de continuar forma parte de la propia condición de repetición.

---

### 10.7. Repetición

La repetición de una propuesta no válida deberá representarse mediante:

`loop — Nueva propuesta`

con guarda:

`[propuesta no válida y nueva propuesta permitida]`.

El `loop` se situará después de la propuesta y validación iniciales y antes de la decisión definitiva:

`alt — Validación de propuesta`.

Dentro de cada repetición deberán mantenerse, en este orden conceptual:

1. `Informar propuesta no aceptada`;
2. `Solicitar nuevas credenciales`;
3. `Proponer nuevas credenciales`;
4. `Validar propuesta`;
5. `Informar resultado de validación`.

No se utilizará:

`[máximo 3 intentos]`

ni ninguna cifra equivalente salvo que una fuente responsable establezca expresamente dicho límite.

Tampoco deberán introducirse:

* contadores;
* temporizadores;
* penalizaciones;
* bloqueos;
* ni políticas técnicas de repetición

que no hayan sido definidas por una fuente responsable.

La salida del `loop` no implica por sí misma que la propuesta sea válida.

Después del ciclo deberá evaluarse el Resultado vigente mediante:

`alt — Validación de propuesta`.

---

### 10.8. Separación respecto de legitimidad

La repetición de una propuesta no válida no deberá confundirse con una nueva acreditación de legitimidad.

Conceptualmente son cuestiones diferentes:

**legitimidad**

responde a:

> ¿Puede este actor modificar estas credenciales?

mientras que:

**validación de propuesta**

responde a:

> ¿Puede aceptarse esta nueva propuesta conforme a las condiciones aplicables?

Por tanto, una propuesta no válida no deberá provocar automáticamente volver a acreditar legitimidad.

Del mismo modo, legitimidad suficiente no convierte automáticamente cualquier propuesta en válida.

---

### 10.9. Estructura UML para propuesta y validación

La representación deberá conservar obligatoriamente la siguiente secuencia conceptual:

`Solicitar nuevas credenciales`

→ `Proponer nuevas credenciales`

→ `Validar propuesta`

→ `Informar resultado de validación`

→ `loop — Nueva propuesta`

→ `alt — Validación de propuesta`.

La primera solicitud, propuesta y validación se producirán antes del `loop`.

El:

`loop — Nueva propuesta`

representará exclusivamente las nuevas propuestas posteriores a una validación no satisfactoria cuando todavía pueda realizarse otro intento.

Su guarda será:

`[propuesta no válida y nueva propuesta permitida]`.

Cada repetición actualizará el Resultado vigente de validación.

Después del `loop` deberá existir:

`alt — Validación de propuesta`

con operandos:

* `[propuesta válida]`;
* `[propuesta no válida]`.

La decisión definitiva se realizará, por tanto, después de todos los intentos de propuesta permitidos.

No deberá construirse:

`loop — Nueva propuesta`

dentro de:

`alt — Validación de propuesta → [propuesta no válida]`.

Tampoco deberá crearse un `alt` adicional dentro de `[propuesta no válida]` para distinguir si puede realizarse una nueva propuesta.

La posibilidad de repetir ya estará expresada mediante la guarda del `loop`.

La estructura UML obligatoria será:

`propuesta inicial`

→ `validación inicial`

→ `loop de corrección`

→ `decisión definitiva sobre el Resultado vigente`.

Esta disposición deberá conservarse estructuralmente en Visual Paradigm 17 y comprobarse posteriormente mediante XMI.

---

## 11. Cancelación

### 11.1. Principio general

`DS-004` deberá permitir que el `Usuario` solicite la cancelación del cambio mientras dicha cancelación resulte funcionalmente posible.

La cancelación deberá mantenerse diferenciada de:

* legitimidad insuficiente;
* mecanismo no aplicable;
* propuesta no válida;
* imposibilidad de realizar una nueva propuesta;
* fallo durante la aplicación;
* cambio no realizado;
* estado indeterminado;
* interrupción;
* e incidencia.

La cancelación representa una decisión del `Usuario` de no continuar con el cambio cuando todavía resulta posible detenerlo sin alterar incorrectamente el estado efectivo de las credenciales.

No deberá utilizarse como Resultado genérico para cualquier recorrido que finalice sin completar el cambio.

---

### 11.2. Solicitud de cancelación

Una vez obtenida una propuesta válida y antes de que el cambio alcance un punto en el que ya no pueda cancelarse, el `Usuario` podrá solicitar conceptualmente:

`Usuario → Cambio de credenciales: Solicitar cancelación`

La solicitud expresa intención funcional.

No presupone:

* botón;
* enlace;
* formulario;
* cierre de ventana;
* navegación;
* endpoint;
* operación técnica de rollback;
* ni mecanismo concreto de cancelación.

La mera existencia de una solicitud tampoco permite afirmar automáticamente que el cambio haya quedado cancelado.

Después de recibirla deberá determinarse si la cancelación continúa siendo posible.

---

### 11.3. Ausencia de solicitud de cancelación

Cuando el `Usuario` no solicite cancelar:

`[continuar cambio]`

el recorrido podrá continuar hacia la aplicación.

No será necesario introducir mensajes artificiales equivalentes a:

`Confirmar que no desea cancelar`

o:

`Aceptar continuación`

si no existe una interacción funcional real que los justifique.

La ausencia de cancelación permitirá simplemente continuar el recorrido ordinario.

---

### 11.4. Determinación de la posibilidad de cancelación

Cuando exista una solicitud de cancelación, `Cambio de credenciales` deberá determinar conceptualmente si todavía puede hacerse efectiva.

La representación deberá permitir distinguir:

* `[cancelación posible]`;
* `[cambio ya no cancelable]`.

Esta determinación no deberá fijar prematuramente:

* transacciones;
* estados técnicos intermedios;
* commits;
* rollbacks;
* bloqueos;
* puntos de no retorno de implementación;
* ni mecanismos de persistencia.

El criterio concreto que determine hasta qué momento puede cancelarse deberá proceder de las fuentes responsables y del futuro diseño técnico cuando corresponda.

`DS-004` únicamente deberá conservar la diferencia funcional entre una cancelación todavía posible y una solicitud recibida cuando el cambio ya no pueda considerarse cancelable.

---

### 11.5. Cancelación posible

Cuando:

`[cancelación posible]`

el cambio deberá finalizar sin aplicar las nuevas credenciales propuestas.

Conceptualmente, la coordinación deberá conservar como Resultado:

`Cambio cancelado`.

La cancelación efectiva implica que:

* las nuevas credenciales propuestas no deberán establecerse como vigentes;
* las credenciales anteriores conservarán el estado efectivo que corresponda;
* cualquier obligación previa de cambio continuará existiendo cuando siga siendo aplicable;
* las credenciales provisionales conservarán su carácter provisional cuando todavía lo tengan;
* deberá conservarse la trazabilidad exigible cuando corresponda;
* y el `Usuario` deberá recibir el Resultado funcional adecuado.

No deberá representarse una operación de:

`Restaurar credenciales anteriores`

si las nuevas credenciales nunca llegaron a aplicarse.

Hacerlo confundiría:

**no realizar la modificación**

con:

**realizarla y revertirla**.

---

### 11.6. Cambio ya no cancelable

Cuando:

`[cambio ya no cancelable]`

la solicitud del `Usuario` no podrá tratarse como una cancelación efectiva.

En esta situación no deberá comunicarse:

`Cambio cancelado`.

Tampoco deberá suponerse automáticamente:

`Cambio completado`.

El recorrido deberá continuar hacia la determinación del estado efectivo alcanzado.

Conceptualmente:

`[cambio ya no cancelable]`

→ determinación del estado efectivo.

Esta regla resulta necesaria porque la imposibilidad de cancelar puede producirse en una situación en la que la modificación ya haya comenzado o su estado no pueda deducirse únicamente a partir de la solicitud de cancelación.

Por tanto:

**solicitud de cancelación**

no equivale a:

**cancelación efectiva**.

Y:

**cambio ya no cancelable**

no equivale a:

**cambio realizado**.

---

### 11.7. Cancelación y credenciales provisionales

Cuando las credenciales anteriores tengan carácter provisional y la cancelación resulte efectiva, dicho carácter no desaparecerá por la cancelación.

No deberá interpretarse:

`Cambio cancelado`

como:

`credenciales provisionales convertidas en ordinarias`.

Cuando continúe vigente la obligación de sustituirlas, esta deberá mantenerse conforme a las fuentes responsables.

El tratamiento destinado a dejar sin efecto credenciales provisionales sustituidas solo deberá realizarse cuando posteriormente pueda determinarse suficientemente que el cambio se ha realizado.

---

### 11.8. Cancelación y trazabilidad

La cancelación podrá requerir conservación de trazabilidad conforme a las reglas aplicables.

Cuando corresponda, el Resultado:

`Cambio cancelado`

deberá conservarse durante el tratamiento posterior de trazabilidad.

Un fallo de trazabilidad no deberá convertir automáticamente:

`Cambio cancelado`

en:

`Cambio no realizado`

ni en cualquier otro Resultado funcional.

La trazabilidad constituye una responsabilidad posterior y diferenciada respecto de la determinación del Resultado de cancelación.

---

### 11.9. Estructura UML para cancelación

La cancelación conserva dos decisiones temporales distintas.

Primero se utiliza:

`alt — Cancelación`

con operandos:

* `[continuar cambio]`;
* `[cancelación solicitada]`.

Dentro de:

`[continuar cambio]`

el recorrido continúa hacia:

`Aplicar cambio`.

Dentro de:

`[cancelación solicitada]`

se representa:

`Usuario → Cambio de credenciales: Solicitar cancelación`

y, a continuación, se utiliza el Combined Fragment anidado:

`alt — Posibilidad de cancelación`

con operandos:

* `[cancelación posible]`;
* `[cambio ya no cancelable]`.

La determinación de si la cancelación todavía puede hacerse efectiva permanece como responsabilidad conceptual interna de:

`Cambio de credenciales`.

La representación UML definitiva no incorpora un mensaje:

`Determinar posibilidad de cancelación`.

La propia selección entre los operandos de:

`alt — Posibilidad de cancelación`

expresa suficientemente dicha decisión funcional sin introducir una interacción artificial.

Cuando:

`[cancelación posible]`

se conserva el Resultado:

`Cambio cancelado`.

Este recorrido no alcanza:

`Aplicar cambio`

ni:

`Determinar estado efectivo`.

Cuando:

`[cambio ya no cancelable]`

la solicitud no puede considerarse una cancelación efectiva.

El recorrido continúa directamente hacia:

`Determinar estado efectivo`

sin volver a ejecutar:

`Aplicar cambio`.

Por tanto, la estructura definitiva es:

`alt — Cancelación`

→ `[continuar cambio]`

→ `Aplicar cambio`

y:

`alt — Cancelación`

→ `[cancelación solicitada]`

→ `Solicitar cancelación`

→ `alt — Posibilidad de cancelación`.

Dentro de este último:

`[cancelación posible]`

→ `Cambio cancelado`

y:

`[cambio ya no cancelable]`

→ `Determinar estado efectivo`.

Esta separación se conserva estructuralmente en Visual Paradigm 17 y ha sido comprobada mediante XMI.

---

## 12. Aplicación del cambio y determinación del estado efectivo

### 12.1. Principio general

La aplicación y la determinación del estado efectivo deberán mantenerse como actuaciones conceptualmente diferentes.

La interacción deberá conservar expresamente:

**intento de aplicar el cambio**

≠

**estado efectivo determinado**

≠

**Resultado funcional comunicado**.

Por tanto, el envío de una solicitud destinada a aplicar el cambio no permitirá deducir automáticamente que la sustitución haya sido realizada.

---

### 12.2. Aplicación del cambio

Cuando exista una propuesta válida, no se haya producido una cancelación efectiva y continúen satisfaciéndose las condiciones necesarias, `Cambio de credenciales` podrá solicitar a:

`Gestión de credenciales`

la aplicación conceptual del cambio.

Conceptualmente:

`Cambio de credenciales → Gestión de credenciales: Aplicar cambio`

El mensaje representa el intento funcional de sustituir las credenciales anteriores por las nuevas credenciales validadas.

No deberá interpretarse automáticamente como:

* escritura en una tabla;
* actualización de un registro;
* commit;
* transacción;
* operación criptográfica;
* sustitución en un proveedor de identidad;
* sincronización;
* persistencia local;
* ni cualquier mecanismo técnico concreto.

Tampoco deberá utilizarse como confirmación de éxito.

---

### 12.3. Separación entre aplicación y Resultado

Después de:

`Aplicar cambio`

no deberá comunicarse directamente:

`Cambio completado`.

La interacción deberá determinar primero el estado efectivo.

Esta separación evita asumir que una solicitud procesada, una operación iniciada o una respuesta técnica futura equivalgan necesariamente a una modificación efectiva de las credenciales.

Por tanto, deberá evitarse una secuencia conceptual equivalente a:

`Aplicar cambio`

→ `Cambio completado`.

La secuencia correcta deberá mantener una determinación posterior del estado.

---

### 12.4. Determinación del estado efectivo

Después del intento de aplicación, `Cambio de credenciales` solicita a:

`Gestión de credenciales`

que determine suficientemente el estado efectivo alcanzado.

Conceptualmente:

`Cambio de credenciales → Gestión de credenciales: Determinar estado efectivo`

`Gestión de credenciales → Cambio de credenciales: Informar estado efectivo`

`Informar estado efectivo` se representa como reply conceptual de:

`Determinar estado efectivo`.

El Resultado comunicado permite seleccionar directamente entre:

* `[cambio realizado]`;
* `[cambio no realizado]`;
* `[estado no determinado]`.

La representación UML definitiva no utiliza una decisión intermedia:

`[estado determinado]`

frente a:

`[estado no determinado]`.

La utilización directa de los tres operandos anteriores reduce el anidamiento y mantiene visible la diferencia funcional realmente necesaria.

Esta misma estructura se utiliza tanto en el recorrido procedente de:

`[continuar cambio]`

como en el recorrido procedente de:

`[cambio ya no cancelable]`.

---

### 12.5. Cambio realizado

Cuando pueda determinarse suficientemente:

`[cambio realizado]`

las nuevas credenciales podrán considerarse efectivamente establecidas conforme al mecanismo aplicable.

El recorrido deberá conservar conceptualmente el Resultado:

`Cambio completado`.

Antes de completar el tratamiento común de trazabilidad deberá determinarse si las credenciales sustituidas tenían carácter provisional.

Cuando sean provisionales, deberá realizarse el tratamiento definido en §13.

Cuando sean ordinarias, el recorrido podrá continuar directamente hacia el tratamiento común de trazabilidad.

La determinación:

`[cambio realizado]`

no deberá implicar automáticamente:

* cierre de otros contextos autenticados;
* creación de un nuevo contexto autenticado;
* modificación de Roles;
* modificación de Permisos;
* modificación del Estado funcional del `Usuario`;
* ni concesión de autorización adicional.

---

### 12.6. Cambio no realizado

Cuando pueda determinarse suficientemente:

`[cambio no realizado]`

las nuevas credenciales propuestas no deberán considerarse vigentes.

La coordinación deberá conservar conceptualmente el Resultado:

`Cambio no realizado`.

Las credenciales anteriores conservarán el estado efectivo que corresponda.

No deberá representarse automáticamente:

`Restaurar credenciales anteriores`

si la determinación establece que la modificación no llegó a realizarse.

El recorrido deberá continuar hacia la trazabilidad exigible conservando el Resultado funcional ya determinado.

Cuando las credenciales anteriores fueran provisionales, su carácter provisional no desaparecerá como consecuencia de un intento fallido.

La obligación de sustituirlas podrá continuar vigente conforme a las fuentes responsables.

---

### 12.7. Estado no determinado

Cuando:

`[estado no determinado]`

no deberá comunicarse todavía:

* `Cambio completado`;
* ni `Cambio no realizado`.

La incertidumbre deberá tratarse específicamente.

`Cambio de credenciales` deberá coordinar con:

`Gestión de credenciales`

la actuación necesaria para intentar resolver el estado.

Conceptualmente se representa:

`Cambio de credenciales → Gestión de credenciales: Tratar estado indeterminado`

seguido de:

`Gestión de credenciales → Cambio de credenciales: Informar resolución del estado`.

`Informar resolución del estado` se representa como reply conceptual de:

`Tratar estado indeterminado`.

Ambos mensajes pertenecen directamente a:

`alt — Estado efectivo → [estado no determinado]`

y se sitúan antes de:

`alt — Resolución del estado`.

No deberá especificar:

* consulta concreta;
* rollback;
* compensación;
* reintento técnico;
* reconciliación;
* transacción;
* registro físico;
* almacenamiento;
* ni mecanismo de recuperación.

---

### 12.8. Prohibición de repetir automáticamente la aplicación

Cuando el estado sea indeterminado no deberá volver a enviarse automáticamente:

`Aplicar cambio`.

La modificación podría haberse producido aunque todavía no exista información suficiente para confirmarlo.

Repetirla automáticamente podría provocar:

* una nueva sustitución;
* pérdida del estado real;
* incoherencia;
* efectos adicionales;
* o un Resultado diferente del pretendido.

Por tanto:

`[estado no determinado]`

→ `Tratar estado indeterminado`

y no:

`[estado no determinado]`

→ `Aplicar cambio`.

---

### 12.9. Resolución posterior del estado

Después del tratamiento del estado indeterminado, la interacción deberá permitir distinguir:

* `[cambio realizado]`;
* `[cambio no realizado]`;
* `[estado sigue indeterminado]`.

Cuando posteriormente pueda determinarse:

`[cambio realizado]`

el recorrido deberá converger con el recorrido ordinario de cambio realizado antes del tratamiento de las credenciales provisionales.

Cuando pueda determinarse:

`[cambio no realizado]`

el recorrido deberá converger con los demás recorridos cuyo Resultado funcional sea:

`Cambio no realizado`.

Cuando:

`[estado sigue indeterminado]`

el Resultado funcional se conserva como:

`Resultado no confirmado`.

El operando no inicia una nueva aplicación ni repite:

`Tratar estado indeterminado`.

La necesidad de una comunicación adicional por incidencia, cuando requiera intervención, se trata posteriormente mediante el bloque común:

`opt — Comunicación de incidencia`.

De este modo, `[estado sigue indeterminado]` representa el Resultado del tratamiento ya realizado y no el inicio de un nuevo ciclo de resolución.

---

### 12.10. Solicitud de cancelación cuando el cambio ya no es cancelable

El recorrido procedente de:

`[cambio ya no cancelable]`

de §11 deberá incorporarse a esta fase sin repetir automáticamente la aplicación.

Cuando una cancelación haya sido solicitada demasiado tarde, deberá determinarse el estado efectivo realmente alcanzado.

Por tanto:

`[cambio ya no cancelable]`

→ `Determinar estado efectivo`.

No deberá utilizarse:

`[cambio ya no cancelable]`

→ `Aplicar cambio`

porque esa representación supondría incorrectamente que la aplicación todavía no se había iniciado.

---

### 12.11. Estructura UML para estado efectivo

La determinación del estado efectivo deberá representarse mediante:

`alt — Estado efectivo`

con operandos:

* `[cambio realizado]`;
* `[cambio no realizado]`;
* `[estado no determinado]`.

No se utilizará una estructura alternativa basada primero en:

`[estado determinado]`

y:

`[estado no determinado]`.

La representación definitiva utilizará directamente los tres operandos anteriores para reducir anidamiento y mantener visible el Resultado funcional relevante.

El Combined Fragment deberá alcanzarse después de:

`Determinar estado efectivo`.

En el recorrido ordinario de continuación, deberá existir previamente:

`Aplicar cambio`

→ `Determinar estado efectivo`

→ `alt — Estado efectivo`.

En el recorrido procedente de:

`[cambio ya no cancelable]`

no deberá repetirse:

`Aplicar cambio`.

Dicho recorrido incorporará directamente:

`Determinar estado efectivo`

→ `alt — Estado efectivo`.

Dentro de:

`[cambio realizado]`

el recorrido deberá continuar hacia el tratamiento de credenciales provisionales cuando corresponda.

Dentro de:

`[cambio no realizado]`

deberá conservarse:

`Cambio no realizado`.

Dentro de:

`[estado no determinado]`

deberá continuar:

`Tratar estado indeterminado`

y posteriormente:

`alt — Resolución del estado`.

La denominación de estos tres operandos deberá mantenerse idéntica en todos los apartados del documento y en Visual Paradigm 17.

---

## 13. Credenciales provisionales sustituidas

### 13.1. Principio general

El tratamiento específico de credenciales provisionales únicamente deberá producirse cuando se haya determinado suficientemente:

`[cambio realizado]`.

No deberá ejecutarse:

* antes de aplicar el cambio;
* únicamente porque se haya presentado una propuesta válida;
* después de una cancelación efectiva;
* cuando se haya determinado que el cambio no se realizó;
* ni mientras el estado efectivo permanezca indeterminado.

Esta restricción evita dejar sin efecto unas credenciales que todavía pudieran constituir las credenciales efectivamente utilizables.

---

### 13.2. Determinación del carácter provisional

Después de determinar:

`[cambio realizado]`

deberá conocerse suficientemente si las credenciales sustituidas tenían carácter provisional.

Cuando dicha condición se cumpla se utilizará:

`[credenciales provisionales]`.

El carácter provisional constituye información funcional y no una lifeline independiente.

La ausencia de carácter provisional no requiere una rama:

`[credenciales ordinarias]`.

Cuando las credenciales sustituidas no sean provisionales, simplemente no se ejecutará:

`opt — Credenciales provisionales`.

Tampoco deberá introducirse en este punto el comportamiento previo mediante el cual las credenciales provisionales pudieran haber sido establecidas.

---

### 13.3. Ausencia de credenciales provisionales

Cuando las credenciales sustituidas no tengan carácter provisional no será necesaria ninguna actuación adicional destinada específicamente a dejarlas sin efecto.

En este caso no se ejecutará:

`opt — Credenciales provisionales`.

El recorrido continuará hacia el tratamiento común posterior conservando:

`Cambio completado`.

No deberá crearse un operando explícito:

`[credenciales ordinarias]`

porque la ausencia de la condición opcional expresa suficientemente este recorrido.

---

### 13.4. Credenciales provisionales

Cuando:

`[credenciales provisionales]`

`Cambio de credenciales` deberá coordinar con:

`Gestión de credenciales`

la actuación necesaria para dejar sin efecto las credenciales provisionales sustituidas.

Conceptualmente:

`Cambio de credenciales → Gestión de credenciales: Dejar sin efecto credenciales provisionales sustituidas`

La actuación representa que las credenciales provisionales anteriores no deberán continuar utilizándose de forma ordinaria una vez confirmada satisfactoriamente su sustitución.

No deberá especificar:

* borrado físico;
* marca concreta de estado;
* revocación técnica;
* eliminación de registro;
* fecha concreta;
* tabla;
* campo;
* transacción;
* ni mecanismo de invalidación.

---

### 13.5. Relación con el restablecimiento administrativo

El tratamiento de las credenciales provisionales no incorpora a `DS-004` el restablecimiento administrativo que pudiera haberlas originado.

No deberán añadirse por esta razón:

* `Administrador del Sistema`;
* proceso de restablecimiento;
* generación administrativa de credenciales;
* entrega de credenciales provisionales;
* ni comunicación previa de dichas credenciales.

`DS-004` únicamente necesita conocer que las credenciales sustituidas tenían carácter provisional y que, después de confirmarse el cambio, deben dejar de resultar utilizables conforme al mecanismo aplicable.

---

### 13.6. Cancelación o cambio no realizado

Cuando el Resultado sea:

`Cambio cancelado`

o:

`Cambio no realizado`

no deberán dejarse sin efecto las credenciales provisionales únicamente por haberse iniciado el procedimiento.

Cuando sigan siendo las credenciales efectivas, conservarán su carácter provisional conforme a las fuentes responsables.

La obligación de sustituirlas podrá continuar vigente.

Por tanto:

**inicio de cambio**

no equivale a:

**sustitución de credenciales provisionales**.

Y:

**propuesta válida**

tampoco equivale a:

**credenciales provisionales sustituidas**.

---

### 13.7. Estado indeterminado

Mientras el estado efectivo continúe indeterminado no deberá suponerse que las credenciales provisionales:

* continúan vigentes;
* han sido sustituidas;
* ni deben dejarse sin efecto mediante una nueva actuación automática.

Primero deberá intentarse resolver el estado efectivo conforme a §12 y §15.

Solo cuando posteriormente pueda determinarse:

`[cambio realizado]`

podrá continuarse hacia el tratamiento de las credenciales provisionales sustituidas.

---

### 13.8. Convergencia posterior

Después de:

`Dejar sin efecto credenciales provisionales sustituidas`

el recorrido continúa hacia el tratamiento común posterior conservando:

`Cambio completado`.

El mismo punto común se alcanza cuando:

`opt — Credenciales provisionales`

no se ejecuta por no cumplirse su guarda.

Por tanto, no existe una rama explícita:

`[credenciales ordinarias]`.

La convergencia posterior no provoca una nueva determinación ni un recalculado del Resultado funcional.

---

### 13.9. Estructura UML para credenciales provisionales

El tratamiento específico de las credenciales provisionales deberá representarse mediante:

`opt — Credenciales provisionales`

con guarda:

`[credenciales provisionales]`.

No se utilizará para esta decisión un Combined Fragment:

`alt`

con una rama adicional:

`[credenciales ordinarias]`.

La ausencia de carácter provisional no requiere comportamiento propio y, por tanto, no justifica una alternativa adicional.

El fragmento deberá pertenecer exclusivamente a un recorrido en el que se haya determinado:

`[cambio realizado]`.

Dentro deberá representarse:

`Cambio de credenciales → Gestión de credenciales: Dejar sin efecto credenciales provisionales sustituidas`.

El mismo tratamiento deberá aplicarse cuando un estado inicialmente indeterminado sea posteriormente resuelto como:

`[cambio realizado]`.

No deberá alcanzarse este fragmento desde:

* `[cambio no realizado]`;
* `[estado no determinado]`;
* `[estado sigue indeterminado]`;
* `Cambio cancelado`;
* ni cualquier recorrido en el que no exista confirmación suficiente de que las credenciales fueron sustituidas.

Después del fragmento, el recorrido conservará:

`Cambio completado`

y continuará hacia el tratamiento común de trazabilidad.

La guarda definitiva será:

`[credenciales provisionales]`.

No se utilizará:

`[credenciales provisionales sustituidas]`

como guarda del Combined Fragment.

---

## 14. Trazabilidad

### 14.1. Principio general

La trazabilidad constituye una responsabilidad transversal del cambio de credenciales.

Los diferentes recorridos podrán converger hacia un tratamiento común de trazabilidad cuando resulte exigible.

La convergencia deberá conservar el Resultado funcional determinado previamente.

Por tanto, la trazabilidad no deberá utilizarse para decidir nuevamente si el cambio:

* se completó;
* no se realizó;
* fue cancelado;
* o quedó sin confirmar.

---

### 14.2. Conservación del Resultado funcional

Antes de iniciar el tratamiento común de trazabilidad, `Cambio de credenciales` deberá conservar conceptualmente el Resultado correspondiente al recorrido alcanzado.

Los valores funcionales previstos son:

* `Cambio completado`;
* `Cambio no realizado`;
* `Cambio cancelado`;
* `Resultado no confirmado`.

Esta información podrá viajar conceptualmente asociada a la interacción sin convertirse en una lifeline independiente.

Cuando distintos recorridos converjan antes de `Trazabilidad`, la convergencia no deberá provocar:

* pérdida;
* sustitución;
* recalculado;
* ni reinterpretación

del Resultado funcional previamente determinado.

---

### 14.3. Solicitud de trazabilidad

Cuando corresponda conservar trazabilidad, `Cambio de credenciales` colaborará con:

`Trazabilidad`.

Conceptualmente:

`Cambio de credenciales → Trazabilidad: Conservar trazabilidad`

La solicitud deberá proporcionar únicamente la información funcional necesaria conforme a las fuentes responsables.

Podrá incluir conceptualmente información relativa a:

* actuación realizada;
* identidad de acceso afectada cuando corresponda;
* origen funcional relevante;
* Resultado funcional;
* estado efectivo suficientemente determinado cuando proceda;
* incidencias relevantes;
* y demás información exigible.

La representación no deberá especificar estructuras técnicas de persistencia.

---

### 14.4. Información que no deberá conservarse innecesariamente

La trazabilidad no deberá implicar el almacenamiento innecesario de:

* credenciales en claro;
* secretos reutilizables;
* propuestas completas de credenciales;
* evidencias sensibles completas;
* información de acreditación innecesaria;
* ni datos cuyo mantenimiento no resulte justificado por las fuentes responsables.

El hecho de que una información aparezca conceptualmente en un mensaje del Sequence Diagram no implica que deba conservarse íntegramente en trazabilidad.

---

### 14.5. Resultado de trazabilidad

Después de intentar conservar la trazabilidad exigible, `Trazabilidad` comunica a:

`Cambio de credenciales`

el Resultado de dicha actuación.

Conceptualmente:

`Trazabilidad → Cambio de credenciales: Informar resultado de trazabilidad`.

`Informar resultado de trazabilidad` se representa como reply conceptual de:

`Conservar trazabilidad`.

El Resultado permite seleccionar entre:

* `[trazabilidad conservada]`;
* `[fallo de trazabilidad]`.

La denominación se mantiene idéntica en el catálogo de mensajes, Visual Paradigm 17 y XMI.

---

### 14.6. Trazabilidad conservada

Cuando:

`[trazabilidad conservada]`

la coordinación podrá continuar hacia la comunicación ordinaria del Resultado funcional al `Usuario`.

La trazabilidad satisfactoria no modifica el Resultado.

Por ejemplo:

`Cambio completado`

seguirá siendo:

`Cambio completado`.

`Cambio cancelado`

seguirá siendo:

`Cambio cancelado`.

Y:

`Cambio no realizado`

seguirá siendo:

`Cambio no realizado`.

---

### 14.7. Fallo de trazabilidad

Cuando:

`[fallo de trazabilidad]`

la situación podrá requerir tratamiento adicional de incidencia.

El fallo de trazabilidad no deberá modificar automáticamente:

* el estado efectivo de las credenciales;
* ni el Resultado funcional previamente determinado.

En particular:

`[cambio realizado]`

seguido de:

`[fallo de trazabilidad]`

no deberá convertirse en:

`Cambio no realizado`.

Del mismo modo:

`Cambio cancelado`

no deberá convertirse en otro Resultado por el hecho de que falle posteriormente la conservación de trazabilidad.

---

### 14.8. Tratamiento de incidencia de trazabilidad

Cuando el fallo requiera intervención, `Cambio de credenciales` podrá coordinar el tratamiento correspondiente y colaborar con:

`Comunicación`

cuando resulte necesaria una comunicación independiente.

La interacción detallada se documentará en §16.

La incidencia deberá conservar información suficiente para que pueda tratarse posteriormente sin exigir almacenar secretos o evidencias sensibles innecesarias.

---

### 14.9. Comunicación ordinaria después de trazabilidad

Después del tratamiento de trazabilidad y de la posible comunicación adicional de incidencia, el `Usuario` recibe el Resultado funcional conservado directamente desde:

`Cambio de credenciales`.

No se utiliza la lifeline:

`Comunicación`

para la comunicación ordinaria de los Resultados finales.

La selección se realiza mediante:

`alt — Comunicación del Resultado`

con los mensajes:

* `[cambio completado]` → `Cambio de credenciales → Usuario: Informar cambio completado`;
* `[cambio no realizado]` → `Cambio de credenciales → Usuario: Informar cambio no realizado`;
* `[cambio cancelado]` → `Cambio de credenciales → Usuario: Informar cambio cancelado`;
* `[resultado no confirmado]` → `Cambio de credenciales → Usuario: Informar resultado no confirmado`.

No se utiliza un mensaje genérico:

`Informar Resultado`.

La comunicación final no recalcula el Resultado funcional y no depende del éxito o fallo de la trazabilidad.

---

### 14.10. Trazabilidad y Resultado no confirmado

Cuando el estado efectivo continúe indeterminado después de su tratamiento ordinario y se haya establecido:

`Resultado no confirmado`

la trazabilidad deberá conservar precisamente esa situación.

No deberá registrarse o comunicar como:

* cambio realizado;
* cambio no realizado;
* ni cancelación

sin evidencia suficiente.

La existencia de incertidumbre constituye información funcional relevante que deberá preservarse.

---

### 14.11. Estructura UML para trazabilidad

Los recorridos funcionales podrán converger antes de la trazabilidad siempre que:

`Cambio de credenciales`

conserve inequívocamente el Resultado previamente determinado.

Después de dicha convergencia deberá representarse:

`Cambio de credenciales → Trazabilidad: Conservar trazabilidad`

seguido del retorno conceptual:

`Trazabilidad → Cambio de credenciales: Informar resultado de trazabilidad`.

Después se utilizará:

`alt — Trazabilidad`

con operandos:

* `[trazabilidad conservada]`;
* `[fallo de trazabilidad]`.

No se utilizará:

`[trazabilidad no conservada]`

como variante nominal de la segunda guarda.

Cuando:

`[trazabilidad conservada]`

el recorrido podrá continuar hacia la comunicación ordinaria del Resultado funcional conservado.

Cuando:

`[fallo de trazabilidad]`

deberá conservarse:

* el estado efectivo previamente determinado;
* el Resultado funcional previamente determinado;
* y la necesidad de tratamiento de incidencia cuando corresponda.

El fallo de trazabilidad no deberá provocar:

* una nueva aplicación;
* una nueva determinación del estado efectivo;
* ni un recalculado del Resultado funcional.

Cuando el fallo requiera intervención, el recorrido podrá continuar hacia:

`opt — Comunicación de incidencia`.

El Combined Fragment:

`alt — Trazabilidad`

deberá situarse después de determinar el Resultado funcional del cambio.

---

### 14.12. Criterio de continuidad

Después del tratamiento de trazabilidad, el recorrido deberá conservar suficiente información para:

* tratar una incidencia de trazabilidad cuando corresponda;
* mantener el Resultado funcional previamente determinado;
* comunicar dicho Resultado al `Usuario`;
* y finalizar la interacción de forma coherente.

Los apartados siguientes deberán completar especialmente:

* interrupciones;
* estado persistentemente indeterminado;
* incidencias;
* y Resultados funcionales.

La secuencia deberá continuar manteniendo como principio transversal:

**intento de aplicar el cambio**

≠

**estado efectivo determinado**

≠

**Resultado funcional comunicado**

y:

**fallo de trazabilidad**

≠

**recalculado automático del Resultado funcional**.

---

## 15. Interrupción y estado indeterminado

### 15.1. Principio general

Una interrupción producida durante `DS-004` no deberá interpretarse automáticamente como un Resultado funcional concreto.

En particular, una interrupción no equivale por sí misma a:

* `Cambio completado`;
* `Cambio no realizado`;
* `Cambio cancelado`;
* ni `Resultado no confirmado`.

El tratamiento dependerá del momento funcional en el que se produzca y, especialmente, de si existe posibilidad de que la aplicación del cambio haya comenzado o llegado a producir efectos.

La representación deberá distinguir entre:

* interrupciones anteriores a una posible aplicación efectiva;
* e interrupciones producidas durante o después de una actuación cuyo estado efectivo deba determinarse.

---

### 15.2. Interrupción anterior a la aplicación

Cuando una interrupción se produzca antes de que pueda haberse iniciado la aplicación de las nuevas credenciales, no deberá suponerse que existe un estado indeterminado respecto de la sustitución.

Si puede determinarse suficientemente que:

`Aplicar cambio`

no llegó a producirse, el recorrido podrá conservar:

`Cambio no realizado`

cuando corresponda.

No será necesario ejecutar artificialmente:

`Determinar estado efectivo`

si existe información funcional suficiente para afirmar que la modificación no pudo haberse iniciado.

Tampoco deberá representarse:

`Restaurar credenciales anteriores`

cuando estas nunca fueron sustituidas.

---

### 15.3. Interrupción durante una actuación potencialmente modificadora

Cuando la interrupción se produzca durante una actuación que pueda haber afectado a las credenciales, no deberá deducirse el Resultado únicamente a partir de la interrupción.

En esta situación deberá utilizarse el tratamiento de estado indeterminado.

Conceptualmente:

`Cambio de credenciales → Gestión de credenciales: Determinar estado efectivo`

Cuando la información disponible no permita determinarlo:

`[estado no determinado]`

→

`Cambio de credenciales → Gestión de credenciales: Tratar estado indeterminado`

La finalidad será recuperar información suficiente para determinar si el cambio llegó a realizarse.

---

### 15.4. Estado inicialmente indeterminado

Un estado inicialmente indeterminado no constituye necesariamente el Resultado final de la interacción.

Después de:

`Tratar estado indeterminado`

deberá intentarse distinguir:

* `[cambio realizado]`;
* `[cambio no realizado]`;
* `[estado sigue indeterminado]`.

Los dos primeros recorridos deberán converger con los recorridos ordinarios equivalentes.

Por tanto, si posteriormente se determina:

`[cambio realizado]`

deberá continuarse hacia el tratamiento de credenciales provisionales cuando corresponda y conservarse:

`Cambio completado`.

Si posteriormente se determina:

`[cambio no realizado]`

deberá conservarse:

`Cambio no realizado`.

---

### 15.5. Estado que continúa indeterminado

Cuando, después del tratamiento ordinario:

`[estado sigue indeterminado]`

no deberá forzarse una clasificación artificial como éxito o fallo.

El Resultado funcional deberá conservarse como:

`Resultado no confirmado`.

Esta situación representa que no existe evidencia suficiente para afirmar de forma responsable:

* que las nuevas credenciales hayan quedado vigentes;
* que las credenciales anteriores continúen siendo las efectivas;
* ni que el cambio no llegara a producirse.

La situación deberá conservarse como incidencia funcionalmente relevante.

Cuando dicha incidencia requiera una comunicación adicional para intervención posterior, se utilizará el tratamiento común:

`opt — Comunicación de incidencia`

con guarda:

`[incidencia requiere intervención]`.

---

### 15.6. Prohibición de repetición automática

Mientras el estado continúe indeterminado no deberá repetirse automáticamente:

`Aplicar cambio`.

La incertidumbre sobre el estado efectivo impide saber si una nueva aplicación constituiría:

* un primer cambio efectivo;
* una repetición;
* una segunda sustitución;
* o una actuación incompatible con el estado ya alcanzado.

Por tanto, no deberá existir un `loop` de reintento automático de la aplicación.

La resolución deberá producirse mediante determinación del estado y tratamiento de incidencia, no mediante repetición ciega de la modificación.

---

### 15.7. Estado indeterminado y credenciales provisionales

Cuando las credenciales anteriores fueran provisionales y el estado continúe indeterminado, no deberá ejecutarse automáticamente:

`Dejar sin efecto credenciales provisionales sustituidas`.

Dicha actuación únicamente corresponde cuando pueda determinarse suficientemente:

`[cambio realizado]`.

Mientras persista la incertidumbre, `DS-004` deberá conservar dicha incertidumbre sin inventar cuál de las credenciales constituye el estado efectivo.

---

### 15.8. Estado indeterminado y cancelación

Una solicitud de cancelación recibida cuando el cambio ya no sea cancelable puede conducir a esta fase.

Cuando:

`[cambio ya no cancelable]`

no deberá reinterpretarse la solicitud como:

`Cambio cancelado`.

Deberá determinarse el estado efectivo.

Si dicho estado no puede determinarse, se utilizará el mismo tratamiento de estado indeterminado previsto para cualquier otra situación equivalente.

No será necesario crear un mecanismo distinto únicamente porque el origen de la determinación haya sido una solicitud tardía de cancelación.

---

### 15.9. Estado indeterminado y trazabilidad

Cuando el Resultado sea:

`Resultado no confirmado`

deberá conservarse la trazabilidad exigible de la situación y de la incidencia correspondiente.

La trazabilidad no deberá afirmar un Resultado más preciso que el que realmente pueda determinarse.

Por tanto, no deberá convertir:

`Resultado no confirmado`

en:

* `Cambio completado`;
* `Cambio no realizado`;
* ni `Cambio cancelado`.

La incertidumbre constituye precisamente parte de la información funcional que debe preservarse.

---

### 15.10. Comunicación del estado no confirmado

Cuando el estado siga indeterminado y deba finalizarse la interacción sin una determinación definitiva, el `Usuario` deberá recibir un Resultado coherente con:

`Resultado no confirmado`.

La comunicación no deberá afirmar éxito o fallo definitivo.

Tampoco deberá revelar:

* información interna sensible;
* mecanismos de seguridad;
* secretos;
* detalles técnicos innecesarios;
* ni información que pueda facilitar abuso.

La comunicación final correspondiente se realiza mediante:

`Cambio de credenciales → Usuario: Informar resultado no confirmado`

dentro de:

`alt — Comunicación del Resultado → [resultado no confirmado]`.

---

### 15.11. Estructura UML para estado indeterminado

El tratamiento del estado indeterminado deberá pertenecer exclusivamente a:

`alt — Estado efectivo → [estado no determinado]`.

Dentro de dicho operando deberá representarse:

`Cambio de credenciales → Gestión de credenciales: Tratar estado indeterminado`

seguido del retorno conceptual:

`Gestión de credenciales → Cambio de credenciales: Informar resolución del estado`.

Después deberá utilizarse:

`alt — Resolución del estado`

con operandos:

* `[cambio realizado]`;
* `[cambio no realizado]`;
* `[estado sigue indeterminado]`.

El Combined Fragment:

`alt — Resolución del estado`

deberá quedar estructuralmente anidado dentro de:

`alt — Estado efectivo → [estado no determinado]`.

Cuando:

`[cambio realizado]`

el recorrido deberá converger con el tratamiento propio de un cambio realizado antes de:

`opt — Credenciales provisionales`.

Cuando:

`[cambio no realizado]`

el recorrido deberá conservar:

`Cambio no realizado`.

Cuando:

`[estado sigue indeterminado]`

deberá conservarse:

`Resultado no confirmado`.

El operando no contendrá una nueva repetición de:

`Tratar estado indeterminado`.

Cuando la incidencia requiera intervención comunicativa, el recorrido común posterior podrá ejecutar:

`opt — Comunicación de incidencia`.

No deberá existir ningún:

`loop`

alrededor de:

`Aplicar cambio`.

Tampoco deberá existir una transición conceptual:

`[estado sigue indeterminado]`

→ `Aplicar cambio`.

La incertidumbre deberá resolverse mediante determinación y tratamiento de incidencia, no mediante repetición automática de la modificación.

---

## 16. Incidencias

### 16.1. Principio general

`DS-004` deberá representar únicamente aquellas incidencias que produzcan una diferencia temporal significativa en la colaboración entre participantes.

No deberá convertirse el Sequence Diagram en un catálogo exhaustivo de:

* errores técnicos;
* excepciones de programación;
* errores de red;
* errores de base de datos;
* códigos de estado;
* timeouts;
* excepciones de framework;
* problemas de serialización;
* ni mecanismos de recuperación de infraestructura.

Las incidencias deberán mantenerse en nivel conceptual.

---

### 16.2. Incidencia y Resultado funcional

Una incidencia no constituye automáticamente un Resultado funcional.

Deberá distinguirse entre:

**incidencia**

y:

**Resultado del cambio**.

Una incidencia puede producirse:

* antes de que exista un Resultado determinado;
* durante la determinación del estado efectivo;
* después de haberse determinado el Resultado;
* o durante actuaciones transversales como trazabilidad o comunicación.

Por tanto, el tratamiento de una incidencia deberá conservar el estado funcional realmente conocido en el momento en que se produzca.

---

### 16.3. Incidencia anterior a la aplicación

Cuando una incidencia impida continuar antes de que pueda haberse iniciado la aplicación del cambio y exista certeza suficiente de que no se produjo modificación, el recorrido podrá conservar:

`Cambio no realizado`.

No deberá utilizarse:

`Resultado no confirmado`

cuando pueda determinarse suficientemente que la modificación no llegó a producirse.

La incertidumbre técnica no deberá confundirse con incertidumbre funcional sobre el estado efectivo.

---

### 16.4. Incidencia durante la aplicación

Cuando una incidencia se produzca durante una actuación que pueda haber modificado las credenciales y no permita conocer el estado alcanzado, deberá utilizarse el tratamiento de estado indeterminado.

No deberá decidirse automáticamente:

`Cambio no realizado`

únicamente porque se haya producido una incidencia.

Tampoco deberá decidirse:

`Cambio completado`

únicamente porque la solicitud de aplicación hubiera comenzado.

Primero deberá determinarse, cuando resulte posible, el estado efectivo.

---

### 16.5. Incidencia de estado indeterminado

Cuando el tratamiento ordinario no consiga resolver la incertidumbre:

`[estado sigue indeterminado]`

deberá tratarse una incidencia específica.

La coordinación podrá solicitar conceptualmente a:

`Comunicación`

la actuación excepcional necesaria cuando corresponda.

Cuando la incidencia requiera una comunicación adicional para intervención posterior, se utilizará el tratamiento común:

`opt — Comunicación de incidencia`

con guarda:

`[incidencia requiere intervención]`.

Dentro se representa:

`Cambio de credenciales → Comunicación: Comunicar incidencia`

seguido de:

`Comunicación → Usuario: Informar incidencia`.

La comunicación conserva que el Resultado funcional vigente es:

`Resultado no confirmado`

cuando ese sea el Resultado previamente determinado.

No deberá comunicar un éxito o fallo definitivo sin evidencia suficiente.

---

### 16.6. Incidencia de trazabilidad

Cuando falle la conservación de trazabilidad, deberá distinguirse el fallo transversal del Resultado del cambio.

Si previamente se había determinado:

`Cambio completado`

ese Resultado no deberá transformarse automáticamente en:

`Cambio no realizado`.

Si previamente se había determinado:

`Cambio cancelado`

la incidencia de trazabilidad tampoco deberá convertirlo en otro Resultado.

Cuando el fallo de trazabilidad requiera intervención comunicativa, no se utilizará un mensaje especializado:

`Comunicar incidencia de trazabilidad`.

La representación definitiva reutiliza el tratamiento común:

`opt — Comunicación de incidencia`

y el mensaje:

`Cambio de credenciales → Comunicación: Comunicar incidencia`.

El contexto funcional permite conservar que el origen de la incidencia fue un fallo de trazabilidad sin duplicar mensajes equivalentes.

---

### 16.7. Incidencia de comunicación

Un fallo durante una comunicación posterior tampoco deberá modificar automáticamente el Resultado funcional previamente determinado.

Debe distinguirse:

**Resultado funcional**

de:

**capacidad de comunicarlo mediante una actuación determinada**.

`DS-004` no deberá introducir ciclos ilimitados de reintento de comunicación.

Los mecanismos técnicos de reintento, cola, persistencia, escalado o recuperación pertenecen a las fuentes responsables correspondientes.

---

### 16.8. Papel de `Comunicación`

La lifeline:

`Comunicación`

no representa obligatoriamente:

* correo electrónico;
* SMS;
* notificación push;
* mensajería instantánea;
* carta;
* llamada;
* proveedor externo;
* ni canal concreto.

Representa la responsabilidad conceptual de realizar una comunicación adicional cuando una incidencia o situación excepcional lo requiera.

La información ordinaria del Resultado podrá continuar realizándose directamente:

`Cambio de credenciales → Usuario`.

Por tanto, `Comunicación` no deberá interponerse artificialmente en todos los finales de `DS-004`.

---

### 16.9. Tratamiento común de incidencias

Cuando varias incidencias puedan resolverse mediante una colaboración temporal equivalente, deberá preferirse un tratamiento común antes que duplicar secuencias.

No obstante, no deberán fusionarse incidencias que requieran conservar Resultados funcionales diferentes o que conduzcan a comportamientos temporalmente distintos.

La reutilización deberá mejorar la claridad sin ocultar:

* qué estado era conocido;
* qué Resultado estaba determinado;
* si existía incertidumbre;
* y qué actuación excepcional debía realizarse.

---

### 16.10. Estructura UML para incidencias

Las incidencias no deberán representarse mediante un Combined Fragment global que envuelva toda la interacción.

Las ramas funcionales que originan una incidencia deberán permanecer en el fragmento responsable de la situación que la produce.

En particular:

* la ausencia de mecanismo aplicable permanecerá asociada a `alt — Mecanismo de cambio`;
* el estado persistentemente indeterminado permanecerá asociado a `alt — Resolución del estado`;
* el fallo de trazabilidad permanecerá asociado a `alt — Trazabilidad`.

Cuando cualquiera de estas situaciones requiera una comunicación adicional para intervención posterior, podrá converger conceptualmente hacia:

`opt — Comunicación de incidencia`

con guarda:

`[incidencia requiere intervención]`.

Dentro del fragmento se representan, en este orden:

`Cambio de credenciales → Comunicación: Comunicar incidencia`

`Comunicación → Usuario: Informar incidencia`.

Ambos son mensajes conceptuales ordinarios.

`Comunicar incidencia` solicita realizar la comunicación adicional necesaria para facilitar el tratamiento posterior de la incidencia.

`Informar incidencia` comunica al `Usuario` únicamente la información funcional necesaria, evitando revelar detalles internos o sensibles innecesarios.

La participación de:

`Comunicación`

no deberá modificar:

* el estado efectivo;
* el Resultado funcional;
* ni el Resultado de trazabilidad ya determinado.

El Combined Fragment:

`opt — Comunicación de incidencia`

deberá utilizarse como tratamiento común cuando varias incidencias compartan la misma necesidad comunicativa.

No deberá duplicarse dentro de cada rama si una convergencia común conserva correctamente el significado.

No se crearán fragmentos adicionales exclusivamente para:

* excepciones técnicas;
* códigos de error;
* timeouts;
* errores de base de datos;
* fallos de framework;
* ni mecanismos técnicos de recuperación.

---

## 17. Resultados funcionales

### 17.1. Catálogo de Resultados

`DS-004` deberá conservar cuatro Resultados funcionales principales:

* `Cambio completado`;
* `Cambio no realizado`;
* `Cambio cancelado`;
* `Resultado no confirmado`.

Estos Resultados describen el desenlace funcional del intento de cambio.

No constituyen:

* lifelines;
* objetos;
* componentes;
* servicios;
* excepciones técnicas;
* ni estados de interfaz.

---

### 17.2. Cambio completado

El Resultado:

`Cambio completado`

solo deberá utilizarse cuando pueda determinarse suficientemente que las nuevas credenciales han sustituido efectivamente a las anteriores conforme al mecanismo aplicable.

Cuando las credenciales sustituidas fueran provisionales, deberá haberse realizado además el tratamiento funcional que corresponda para dejarlas sin efecto.

La trazabilidad posterior podrá fallar sin que ello convierta automáticamente el Resultado en:

`Cambio no realizado`.

---

### 17.3. Cambio no realizado

El Resultado:

`Cambio no realizado`

deberá utilizarse cuando pueda determinarse suficientemente que el cambio no llegó a producirse.

Podrá alcanzarse, según el recorrido funcional concreto, por situaciones como:

* imposibilidad de continuar antes de la aplicación;
* legitimidad insuficiente;
* propuesta no válida sin posibilidad de realizar una nueva propuesta;
* fallo anterior a la modificación cuando pueda determinarse que esta no se produjo;
* determinación posterior de que la aplicación no llegó a realizar el cambio;
* o resolución de un estado inicialmente indeterminado como cambio no realizado.

No todas estas situaciones deberán representarse mediante el mismo Combined Fragment.

Lo que comparten es el Resultado funcional.

---

### 17.4. Cambio cancelado

El Resultado:

`Cambio cancelado`

solo deberá utilizarse cuando:

* el `Usuario` haya solicitado la cancelación;
* y dicha cancelación todavía resulte funcionalmente posible.

No deberá utilizarse cuando:

* el cambio falle;
* no pueda continuarse;
* la legitimidad sea insuficiente;
* una propuesta no sea válida;
* exista una incidencia;
* o el `Usuario` solicite cancelar cuando el cambio ya no sea cancelable.

La cancelación efectiva conserva el estado anterior que corresponda y no elimina automáticamente obligaciones previas de cambio.

---

### 17.5. Resultado no confirmado

El Resultado:

`Resultado no confirmado`

deberá utilizarse cuando, después de intentar determinar y tratar el estado efectivo, continúe sin existir evidencia suficiente para afirmar si el cambio se realizó.

No constituye:

* éxito;
* fallo;
* cancelación;
* ni una estimación provisional presentada como certeza.

La interacción deberá preservar expresamente la incertidumbre.

---

### 17.6. Determinación antes de trazabilidad

Siempre que sea posible, el Resultado funcional deberá quedar determinado antes del tratamiento común de trazabilidad.

Conceptualmente:

`determinar Resultado`

→ `conservar Resultado`

→ `tratar trazabilidad`

→ `informar Resultado`.

La trazabilidad no deberá convertirse en el mecanismo que decide el Resultado.

---

### 17.7. Comunicación al `Usuario`

El Resultado funcional ordinario se comunica directamente desde:

`Cambio de credenciales`

hacia:

`Usuario`.

La representación UML definitiva utiliza cuatro mensajes específicos:

* `Informar cambio completado`;
* `Informar cambio no realizado`;
* `Informar cambio cancelado`;
* `Informar resultado no confirmado`.

Estos mensajes se distribuyen mediante:

`alt — Comunicación del Resultado`

con operandos:

* `[cambio completado]`;
* `[cambio no realizado]`;
* `[cambio cancelado]`;
* `[resultado no confirmado]`.

Cada operando contiene únicamente el mensaje final correspondiente.

No se utiliza un mensaje genérico:

`Informar Resultado`.

El Combined Fragment no recalcula el Resultado funcional; únicamente selecciona la comunicación correspondiente al Resultado previamente determinado y conservado.

---

### 17.8. Resultado e incidencias posteriores

Una incidencia producida después de determinar el Resultado no deberá recalcularlo automáticamente.

En particular:

**fallo de trazabilidad**

≠

**cambio no realizado**.

Y:

**fallo de comunicación**

≠

**Resultado no confirmado**.

`Resultado no confirmado` deberá reservarse para incertidumbre real sobre el estado efectivo del cambio.

---

### 17.9. Convergencias de Resultado

Los recorridos que conduzcan al mismo Resultado podrán converger cuando compartan el mismo comportamiento posterior.

Especialmente, diferentes recorridos que produzcan:

`Cambio no realizado`

podrán converger antes del tratamiento común de trazabilidad.

La convergencia deberá realizarse únicamente cuando no sea necesario conservar una diferencia temporal posterior entre dichos recorridos.

No deberán duplicarse:

* trazabilidad;
* comunicación final;
* ni finalización

únicamente porque el origen del mismo Resultado sea diferente.

---

## 18. Combined Fragments

### 18.1. Criterio general

Los Combined Fragments de `DS-004` deberán representar decisiones temporales reales.

No deberán trasladarse mecánicamente todas las decisiones de `DA-003`.

Cada fragmento deberá justificarse porque:

* existen recorridos alternativos;
* existe una repetición funcional real;
* existe una interacción opcional;
* o resulta necesario delimitar temporalmente una condición significativa.

No se utilizarán identificadores auxiliares:

`F1`, `F2`, `Fn`.

Cada fragmento se identificará mediante:

* operador UML;
* nombre funcional;
* y guardas.

---

### 18.2. Origen del cambio

Operador previsto:

`alt`

Nombre funcional:

`Origen del cambio`

Guardas principales:

* `[cambio voluntario]`;
* `[cambio obligatorio]`.

El recorrido obligatorio podrá contener:

`Cambio de credenciales → Usuario: Informar necesidad de cambio`

antes de converger con el recorrido común.

No deberá duplicarse el resto de la secuencia.

La condición:

`[credenciales provisionales]`

no constituye por sí misma un tercer origen mutuamente excluyente, ya que puede coexistir con una obligación de sustitución y tiene relevancia posterior.

---

### 18.3. Identificación de acceso

Cuando la identidad ya pueda determinarse por el contexto, no será necesario solicitarla expresamente.

Cuando sea necesario obtenerla del `Usuario`, podrá utilizarse:

`opt`

Nombre funcional:

`Identificación de acceso`

Guarda:

`[identificación requerida]`.

Mensajes previstos:

`Cambio de credenciales → Usuario: Solicitar identificación de acceso`

`Usuario → Cambio de credenciales: Aportar identificación de acceso`.

El fragmento solo deberá mantenerse si durante la construcción definitiva resulta necesario hacer visible esta interacción.

---

### 18.4. Mecanismo aplicable

La determinación del mecanismo deberá permitir distinguir si el cambio puede continuar conforme a un mecanismo aplicable.

Operador previsto:

`alt`

Nombre funcional:

`Mecanismo de cambio`

Guardas:

* `[mecanismo aplicable]`;
* `[sin mecanismo aplicable]`.

La rama:

`[mecanismo aplicable]`

continuará hacia la acreditación que corresponda.

La rama:

`[sin mecanismo aplicable]`

deberá finalizar sin intentar aplicar el cambio y conservar el Resultado funcional correspondiente.

---

### 18.5. Acreditación de legitimidad

La acreditación deberá determinar si existe legitimidad suficiente para continuar con el cambio de credenciales.

La acreditación inicial se realizará dentro de:

`alt — Mecanismo de cambio → [mecanismo aplicable]`

y antes de:

`loop — Nueva acreditación`

y:

`alt — Resultado de acreditación`.

La coordinación solicitará conceptualmente la acreditación a:

`Acreditación de legitimidad`

mediante:

`Solicitar acreditación de legitimidad`.

Cuando la acreditación requiera interacción adicional con el `Usuario`, se utilizará:

`opt — Acreditación adicional`

con guarda:

`[acreditación adicional requerida]`.

Este fragmento pertenecerá estructuralmente a:

`alt — Mecanismo de cambio → [mecanismo aplicable]`

y se situará después de la solicitud inicial de acreditación y antes de la determinación definitiva del Resultado de acreditación.

Dentro del fragmento podrán representarse:

`Acreditación de legitimidad → Usuario: Solicitar acreditación`

`Usuario → Acreditación de legitimidad: Aportar acreditación`.

Después de disponer de la información necesaria, `Acreditación de legitimidad` comunicará a `Cambio de credenciales` el Resultado vigente mediante:

`Informar resultado de acreditación`.

Cuando dicho Resultado sea insuficiente pero pueda realizarse un nuevo intento de forma segura, se utilizará:

`loop — Nueva acreditación`

con guarda:

`[legitimidad insuficiente y puede intentarse nuevamente de forma segura]`.

El `loop` pertenecerá estructuralmente a:

`alt — Mecanismo de cambio → [mecanismo aplicable]`

y se situará después de la primera acreditación y antes de:

`alt — Resultado de acreditación`.

Dentro de cada repetición se representarán únicamente las interacciones necesarias para obtener y evaluar una nueva acreditación y actualizar el Resultado vigente.

El `loop` no establecerá:

* número fijo de intentos;
* contador;
* temporizador;
* penalización;
* bloqueo;
* ni política técnica de reintentos.

Después de finalizar los intentos permitidos se evaluará el Resultado vigente mediante:

`alt — Resultado de acreditación`

con operandos:

* `[legitimidad suficiente]`;
* `[legitimidad insuficiente]`.

Este `alt` pertenecerá estructuralmente a:

`alt — Mecanismo de cambio → [mecanismo aplicable]`.

El operando:

`[legitimidad insuficiente]`

determinará:

`Cambio no realizado`

y no contendrá:

* solicitud de nuevas credenciales;
* propuesta de nuevas credenciales;
* validación de propuesta;
* cancelación;
* aplicación del cambio;
* ni determinación del estado efectivo.

El operando:

`[legitimidad suficiente]`

contendrá estructuralmente el comportamiento posterior de propuesta, validación, cancelación y eventual aplicación del cambio.

La acreditación de legitimidad deberá permanecer independiente del mecanismo técnico utilizado.

No deberán introducirse en el Sequence Diagram:

* credenciales concretas;
* factores concretos;
* algoritmos;
* proveedores;
* canales;
* códigos;
* tokens;
* estructuras de datos;
* ni mecanismos técnicos no establecidos por una fuente responsable.

---

### 18.6. Nueva propuesta

La propuesta inicial se realizará dentro de:

`alt — Resultado de acreditación → [legitimidad suficiente]`.

Antes del `loop` deberán producirse conceptualmente:

`Cambio de credenciales → Usuario: Solicitar nuevas credenciales`

`Usuario → Cambio de credenciales: Proponer nuevas credenciales`

`Cambio de credenciales → Gestión de credenciales: Validar propuesta`

`Gestión de credenciales → Cambio de credenciales: Informar resultado de validación`.

Cuando la propuesta no resulte válida y todavía pueda presentarse otra propuesta, se utilizará:

`loop — Nueva propuesta`

con guarda:

`[propuesta no válida y nueva propuesta permitida]`.

El `loop` pertenecerá estructuralmente a:

`alt — Resultado de acreditación → [legitimidad suficiente]`

y se situará:

**después de la primera validación y antes de `alt — Validación de propuesta`**.

Dentro de cada repetición se representará, en este orden:

1. `Informar propuesta no aceptada`;
2. `Solicitar nuevas credenciales`;
3. `Proponer nuevas credenciales`;
4. `Validar propuesta`;
5. `Informar resultado de validación`.

El mensaje:

`Informar propuesta no aceptada`

tendrá:

**Origen:**

`Cambio de credenciales`

**Destino:**

`Usuario`.

El mensaje:

`Solicitar nuevas credenciales`

tendrá:

**Origen:**

`Cambio de credenciales`

**Destino:**

`Usuario`.

El mensaje:

`Proponer nuevas credenciales`

tendrá:

**Origen:**

`Usuario`

**Destino:**

`Cambio de credenciales`

El mensaje:

`Validar propuesta`

tendrá:

**Origen:**

`Cambio de credenciales`

**Destino:**

`Gestión de credenciales`.

El retorno conceptual:

`Informar resultado de validación`

tendrá:

**Origen:**

`Gestión de credenciales`

**Destino:**

`Cambio de credenciales`

**Tipo previsto:**

Reply conceptual a:

`Validar propuesta`.

Cada repetición actualizará conceptualmente el Resultado vigente de validación.

El `loop` finalizará cuando deje de cumplirse:

`[propuesta no válida y nueva propuesta permitida]`.

Después del `loop`, el recorrido continuará necesariamente hacia:

`alt — Validación de propuesta`

que evaluará el Resultado de validación vigente.

El `loop` no contendrá el `alt — Validación de propuesta`.

Tampoco se creará el `loop` dentro del operando `[propuesta no válida]` del `alt`.

La relación estructural será, por tanto:

`propuesta inicial`

→ `validación inicial`

→ `loop — Nueva propuesta`

→ `alt — Validación de propuesta`.

No se fijará:

* número máximo de propuestas;
* contador;
* temporizador;
* penalización;
* ni política técnica de repetición

mientras una fuente responsable no establezca expresamente dichas condiciones.

La repetición de una propuesta no válida no implicará una nueva acreditación de legitimidad.

El Resultado de legitimidad previamente determinado continuará siendo válido mientras ninguna fuente responsable establezca una condición que obligue a reevaluarlo.

---

### 18.7. Resultado de validación

Después de la propuesta inicial, su primera validación y los posibles nuevos intentos permitidos mediante:

`loop — Nueva propuesta`

deberá evaluarse el Resultado vigente mediante:

`alt — Validación de propuesta`.

Este fragmento pertenecerá estructuralmente a:

`alt — Resultado de acreditación → [legitimidad suficiente]`

y se situará inmediatamente después de:

`loop — Nueva propuesta`.

Dispondrá de dos operandos:

`[propuesta válida]`

`[propuesta no válida]`.

El operando:

`[propuesta válida]`

permitirá continuar hacia:

`alt — Cancelación`.

El operando:

`[propuesta no válida]`

representará que, después de los intentos permitidos, no existe una propuesta aceptable con la que pueda continuar el cambio.

Este operando determinará:

`Cambio no realizado`.

No se creará dentro de:

`[propuesta no válida]`

otro `alt` destinado a decidir si puede realizarse una nueva propuesta.

Dicha posibilidad ya habrá sido tratada temporalmente por:

`loop — Nueva propuesta`

antes de alcanzar la decisión definitiva.

Por tanto, la estructura obligatoria será:

`Validar propuesta inicial`

→ `Informar resultado de validación`

→ `loop — Nueva propuesta`

→ `alt — Validación de propuesta`

y no:

`alt — Validación de propuesta`

→ `[propuesta no válida]`

→ `loop — Nueva propuesta`.

Esta disposición permite que el `alt` evalúe siempre el Resultado vigente después de todos los intentos permitidos y evita introducir ciclos estructurales artificiales en Visual Paradigm 17.

La validación continuará siendo independiente de la acreditación de legitimidad.

Una legitimidad suficiente no implica que una propuesta sea válida.

Una propuesta no válida tampoco implica que la legitimidad haya dejado de ser suficiente.

---

### 18.8. Cancelación

La cancelación se representará mediante dos Combined Fragments relacionados jerárquicamente.

El primero será:

`alt — Cancelación`

con operandos:

* `[continuar cambio]`;
* `[cancelación solicitada]`.

El fragmento pertenecerá estructuralmente a:

`alt — Validación de propuesta → [propuesta válida]`.

Dentro de:

`[continuar cambio]`

el recorrido continuará hacia:

`Aplicar cambio`.

Dentro de:

`[cancelación solicitada]`

deberá determinarse conceptualmente si la cancelación todavía resulta posible.

Después se creará, directamente dentro de dicho operando:

`alt — Posibilidad de cancelación`

con operandos:

* `[cancelación posible]`;
* `[cambio ya no cancelable]`.

Dentro de:

`[cancelación posible]`

se conservará:

`Cambio cancelado`.

Este recorrido no deberá alcanzar:

`Aplicar cambio`

ni:

`Determinar estado efectivo`.

Dentro de:

`[cambio ya no cancelable]`

el recorrido deberá continuar hacia:

`Determinar estado efectivo`

sin ejecutar nuevamente:

`Aplicar cambio`.

La estructura obligatoria será:

`alt — Cancelación`

→ `[continuar cambio]`
→ `Aplicar cambio`

y:

`alt — Cancelación`

→ `[cancelación solicitada]`
→ `alt — Posibilidad de cancelación`.

El fragmento:

`alt — Posibilidad de cancelación`

deberá crearse directamente dentro de:

`alt — Cancelación → [cancelación solicitada]`.

No deberá crearse fuera para desplazarlo posteriormente.

---

### 18.9. Estado efectivo

El estado efectivo se representará mediante:

`alt — Estado efectivo`

con tres operandos:

* `[cambio realizado]`;
* `[cambio no realizado]`;
* `[estado no determinado]`.

No se utilizará una estructura previa adicional basada en:

* `[estado determinado]`;
* `[estado no determinado]`.

La utilización directa de los tres operandos anteriores reduce el anidamiento y conserva suficientemente la semántica necesaria.

En el recorrido ordinario:

`alt — Cancelación → [continuar cambio]`

la secuencia será:

`Aplicar cambio`

→ `Determinar estado efectivo`

→ `alt — Estado efectivo`.

En el recorrido:

`alt — Posibilidad de cancelación → [cambio ya no cancelable]`

la secuencia será:

`Determinar estado efectivo`

→ `alt — Estado efectivo`.

En este segundo recorrido no deberá repetirse:

`Aplicar cambio`.

Dentro de:

`[cambio realizado]`

el recorrido continuará hacia:

`opt — Credenciales provisionales`

cuando corresponda, conservando posteriormente:

`Cambio completado`.

Dentro de:

`[cambio no realizado]`

se conservará:

`Cambio no realizado`.

Dentro de:

`[estado no determinado]`

se representará:

`Tratar estado indeterminado`

seguido de:

`alt — Resolución del estado`.

Cuando `alt — Estado efectivo` aparezca en más de un punto del diagrama deberá conservar exactamente:

* el mismo nombre funcional;
* el mismo operador;
* las mismas tres guardas;
* y la misma semántica.

La repetición estructural del fragmento será intencionada.

---

### 18.10. Resolución del estado indeterminado

Después de:

`Tratar estado indeterminado`

deberá existir una alternativa:

`alt — Resolución del estado`

con guardas:

* `[cambio realizado]`;
* `[cambio no realizado]`;
* `[estado sigue indeterminado]`.

Los dos primeros recorridos deberán converger con los recorridos ordinarios equivalentes.

El tercero deberá conservar:

`Resultado no confirmado`

y activar el tratamiento de incidencia correspondiente.

No deberá existir un `loop` de aplicación.

---

### 18.11. Credenciales provisionales

El tratamiento de credenciales provisionales se representará mediante:

`opt — Credenciales provisionales`

con guarda:

`[credenciales provisionales]`.

No se utilizará para esta condición un Combined Fragment:

`alt`

con un operando adicional:

`[credenciales ordinarias]`.

La ausencia de carácter provisional no requiere comportamiento específico y, por tanto, no justifica una rama alternativa.

El fragmento únicamente podrá alcanzarse desde un recorrido cuyo estado haya quedado determinado como:

`[cambio realizado]`.

Dentro se representará:

`Cambio de credenciales → Gestión de credenciales: Dejar sin efecto credenciales provisionales sustituidas`.

Después del fragmento se conservará:

`Cambio completado`.

El mismo tratamiento deberá utilizarse cuando:

`alt — Resolución del estado`

determine posteriormente:

`[cambio realizado]`.

No deberá alcanzarse desde:

* `[cambio no realizado]`;
* `[estado no determinado]`;
* `[estado sigue indeterminado]`;
* `Cambio cancelado`;
* ni ningún recorrido sin confirmación suficiente de que el cambio se realizó.

---

### 18.12. Trazabilidad

Después de determinar y conservar el Resultado funcional deberá producirse la interacción común:

`Cambio de credenciales → Trazabilidad: Conservar trazabilidad`

seguida del retorno conceptual:

`Trazabilidad → Cambio de credenciales: Informar resultado de trazabilidad`.

Después se utilizará:

`alt — Trazabilidad`

con operandos:

* `[trazabilidad conservada]`;
* `[fallo de trazabilidad]`.

El fragmento se situará después de la convergencia de los recorridos que ya hayan determinado uno de los cuatro Resultados funcionales.

Dentro de:

`[trazabilidad conservada]`

el recorrido podrá continuar hacia la comunicación ordinaria del Resultado.

Dentro de:

`[fallo de trazabilidad]`

deberá conservarse sin modificación:

* el estado efectivo;
* el Resultado funcional;
* y la información necesaria para el tratamiento de la incidencia.

Cuando el fallo requiera intervención, podrá continuar posteriormente hacia:

`opt — Comunicación de incidencia`.

El Resultado de trazabilidad no deberá recalcular:

* `Cambio completado`;
* `Cambio no realizado`;
* `Cambio cancelado`;
* ni `Resultado no confirmado`.

---

### 18.13. Comunicación excepcional

La comunicación adicional asociada a incidencias se representará mediante:

`opt — Comunicación de incidencia`

con guarda:

`[incidencia requiere intervención]`.

El fragmento se utilizará únicamente cuando una incidencia funcionalmente relevante requiera una actuación comunicativa adicional.

Dentro del fragmento se representan, en este orden:

`Cambio de credenciales → Comunicación: Comunicar incidencia`

`Comunicación → Usuario: Informar incidencia`.

Ambos mensajes son conceptuales ordinarios.

El fragmento se utiliza como tratamiento común para los recorridos de incidencia que puedan converger sin perder su significado.

La utilización del fragmento será común a los recorridos de incidencia que puedan converger sin perder su significado.

No deberá duplicarse innecesariamente dentro de:

* ausencia de mecanismo;
* estado persistentemente indeterminado;
* fallo de trazabilidad;
* u otras ramas

cuando todas ellas puedan alcanzar correctamente el mismo tratamiento común.

`Comunicación` no deberá intervenir en la comunicación ordinaria de todos los Resultados.

Su participación continuará siendo excepcional.

El fragmento no deberá modificar:

* estado efectivo;
* Resultado funcional;
* ni Resultado de trazabilidad previamente determinado.

---

### 18.14. Fragmentos que no deberán introducirse automáticamente

No deberán crearse Combined Fragments únicamente para representar:

* cada mensaje de retorno;
* cada comprobación interna;
* cada regla de negocio;
* cada posible error técnico;
* cada actuación de trazabilidad;
* cada comunicación;
* cada origen documental;
* cada condición que pueda expresarse mediante un operando ya existente;
* ni cada decisión del Activity Diagram.

Tampoco deberá utilizarse:

`par`

si no existe concurrencia funcional real.

Actualmente no se identifica una necesidad consolidada de concurrencia en `DS-004`.

---

### 18.15. Anidamiento

El anidamiento deberá respetar la jerarquía definitiva establecida en §18.17.


Cada Combined Fragment hijo deberá crearse directamente dentro del operando padre que le corresponda.

Deberá prestarse especial atención a:

* `Acreditación adicional`;
* `Nueva acreditación`;
* `Resultado de acreditación`;
* `Nueva propuesta`;
* `Validación de propuesta`;
* `Cancelación`;
* `Posibilidad de cancelación`;
* `Estado efectivo`;
* `Resolución del estado`;
* y `Credenciales provisionales`.

No deberán reorganizarse estos fragmentos durante la construcción únicamente para reducir visualmente la profundidad del diagrama.

Cuando una misma estructura deba aparecer en más de un recorrido, como:

`alt — Estado efectivo`

se preferirá una repetición estructural correcta antes que una convergencia prematura que permita alcanzar mensajes pertenecientes a otro recorrido.


El XMI deberá confirmar especialmente:

* fragmento padre;
* operando padre;
* fragmentos hijos;
* orden de interacción;
* guardas;
* y ausencia de fragmentos visualmente incluidos pero estructuralmente externos.

---

### 18.16. Inventario definitivo de Combined Fragments

La representación de `DS-004` utiliza dieciséis tipos funcionales de Combined Fragment y veintiuna instancias estructurales en el Sequence Diagram definitivo.

La diferencia entre ambos valores se debe a la repetición intencionada de:

* `alt — Estado efectivo`, con dos instancias;
* `alt — Resolución del estado`, con dos instancias;
* `opt — Credenciales provisionales`, con cuatro instancias.

El inventario funcional queda formado por:

1. `alt — Origen del cambio`;
2. `opt — Identificación de acceso`, cuando resulte necesaria;
3. `alt — Mecanismo de cambio`;
4. `opt — Acreditación adicional`, cuando resulte necesaria;
5. `loop — Nueva acreditación`, cuando un nuevo intento resulte funcionalmente permitido;
6. `alt — Resultado de acreditación`;
7. `loop — Nueva propuesta`;
8. `alt — Validación de propuesta`;
9. `alt — Cancelación`;
10. `alt — Posibilidad de cancelación`;
11. `alt — Estado efectivo`;
12. `alt — Resolución del estado`;
13. `opt — Credenciales provisionales`;
14. `alt — Trazabilidad`;
15. `opt — Comunicación de incidencia`, cuando una incidencia requiera intervención;
16. `alt — Comunicación del Resultado`.

No se utilizarán identificadores auxiliares `F1`, `F2` o equivalentes.

Cada Combined Fragment deberá identificarse mediante:

* operador UML;
* nombre funcional;
* guardas;
* y posición estructural respecto de sus operandos padres.

La presencia de un fragmento en este inventario no implica que deba situarse al mismo nivel que los demás.

La pertenencia estructural forma parte de la semántica del Sequence Diagram.


Si durante la construcción se detecta una necesidad funcional real de modificar esta estructura, deberá corregirse primero este documento y revisar después la representación UML afectada.

---

### 18.17. Jerarquía obligatoria de Combined Fragments

La jerarquía de Combined Fragments determina la pertenencia de cada fragmento a su operando.

La estructura conceptual será:

`alt — Origen del cambio`

* `[cambio voluntario]`

    * `Solicitar cambio de credenciales`
* `[cambio obligatorio]`

    * `Informar necesidad de cambio`

Después ambos operandos convergerán hacia el comportamiento común.

A continuación podrá situarse:

`opt — Identificación de acceso`

con:

* `[identificación requerida]`.

Después se alcanzará:

`alt — Mecanismo de cambio`

con:

* `[sin mecanismo aplicable]`

    * Resultado funcional: `Cambio no realizado`;
* `[mecanismo aplicable]`

    * acreditación inicial;
    * `opt — Acreditación adicional`;
    * `loop — Nueva acreditación`;
    * `alt — Resultado de acreditación`.

Dentro de:

`alt — Resultado de acreditación`

se utilizarán:

* `[legitimidad insuficiente]`

    * Resultado funcional: `Cambio no realizado`;
* `[legitimidad suficiente]`

    * propuesta inicial;
    * validación inicial;
    * `loop — Nueva propuesta`;
    * `alt — Validación de propuesta`.

Dentro de:

`alt — Validación de propuesta`

se utilizarán:

* `[propuesta no válida]`

    * Resultado funcional: `Cambio no realizado`;
* `[propuesta válida]`

    * `alt — Cancelación`.

Dentro de:

`alt — Cancelación`

se utilizarán:

* `[continuar cambio]`

    * `Aplicar cambio`;
    * `Determinar estado efectivo`;
    * `alt — Estado efectivo`;
* `[cancelación solicitada]`

    * `Solicitar cancelación`;
    * `alt — Posibilidad de cancelación`.

La determinación de si la cancelación todavía puede hacerse efectiva permanece como responsabilidad conceptual interna de `Cambio de credenciales`.

No existe en la representación UML definitiva un mensaje:

`Determinar posibilidad de cancelación`.

Dentro de:

`alt — Posibilidad de cancelación`

se utilizarán:

* `[cancelación posible]`

    * Resultado funcional: `Cambio cancelado`;
* `[cambio ya no cancelable]`

    * `Determinar estado efectivo`;
    * `alt — Estado efectivo`.

Dentro de cada:

`alt — Estado efectivo`

se distinguirá:

* `[cambio realizado]`

    * `opt — Credenciales provisionales`, cuando corresponda;
    * Resultado funcional: `Cambio completado`;
* `[cambio no realizado]`

    * Resultado funcional: `Cambio no realizado`;
* `[estado no determinado]`

    * `Tratar estado indeterminado`;
    * `Informar resolución del estado`;
    * `alt — Resolución del estado`.

Dentro de:

`alt — Resolución del estado`

se distinguirá:

* `[cambio realizado]`

    * `opt — Credenciales provisionales`, cuando corresponda;
    * Resultado funcional: `Cambio completado`;
* `[cambio no realizado]`

    * Resultado funcional: `Cambio no realizado`;
* `[estado sigue indeterminado]`

    * Resultado funcional: `Resultado no confirmado`.

El fragmento:

`opt — Credenciales provisionales`

utilizará:

* `[credenciales provisionales]`

y contendrá:

`Dejar sin efecto credenciales provisionales sustituidas`.

Los recorridos que hayan determinado uno de los cuatro Resultados funcionales podrán converger antes de:

`Conservar trazabilidad`.

Después se utilizará:

`alt — Trazabilidad`

con:

* `[trazabilidad conservada]`;
* `[fallo de trazabilidad]`.

Cuando una incidencia requiera actuación comunicativa adicional podrá utilizarse después:

`opt — Comunicación de incidencia`

con:

* `[incidencia requiere intervención]`.

La comunicación de incidencia no modificará el Resultado funcional previamente determinado.

Después deberá utilizarse:

`alt — Comunicación del Resultado`

con operandos:

* `[cambio completado]`;
* `[cambio no realizado]`;
* `[cambio cancelado]`;
* `[resultado no confirmado]`.

Cada operando contendrá exclusivamente el mensaje final correspondiente:

`[cambio completado]`

→ `Informar cambio completado`

`[cambio no realizado]`

→ `Informar cambio no realizado`

`[cambio cancelado]`

→ `Informar cambio cancelado`

`[resultado no confirmado]`

→ `Informar resultado no confirmado`.

Este Combined Fragment no volverá a determinar el Resultado funcional.

Su única responsabilidad será seleccionar la comunicación correspondiente al Resultado que ya fue determinado y conservado antes de la trazabilidad.

Deberán conservarse especialmente las siguientes relaciones estructurales:

* `Mecanismo de cambio` contiene todo el recorrido que exige un mecanismo aplicable;
* `Nueva acreditación` precede a `Resultado de acreditación`;
* `Nueva propuesta` precede a `Validación de propuesta`;
* `Validación de propuesta` pertenece a `[legitimidad suficiente]`;
* `Cancelación` pertenece a `[propuesta válida]`;
* `Posibilidad de cancelación` pertenece a `[cancelación solicitada]`;
* la aplicación pertenece únicamente a `[continuar cambio]`;
* `[cambio ya no cancelable]` determina el estado efectivo sin repetir la aplicación;
* `Resolución del estado` pertenece únicamente a `[estado no determinado]`;
* `Credenciales provisionales` pertenece únicamente a un recorrido determinado como `[cambio realizado]`;
* `Trazabilidad` se produce después de determinar el Resultado funcional;
* y `Comunicación de incidencia` no modifica dicho Resultado.

Cuando `alt — Estado efectivo` deba aparecer tanto en:

`[continuar cambio]`

como en:

`[cambio ya no cancelable]`

se mantendrá la misma denominación, operandos y semántica.

Esta repetición estructural es intencionada porque ambos recorridos necesitan determinar el estado efectivo, pero solo el primero contiene:

`Aplicar cambio`.

No deberá intentarse hacer converger ambos recorridos antes de dicha determinación si ello provoca que:

`[cancelación posible]`

pueda alcanzar incorrectamente el tratamiento de estado efectivo.


---

### 18.18. Comunicación del Resultado

La comunicación ordinaria del Resultado funcional se representará mediante:

`alt — Comunicación del Resultado`.

El fragmento se situará después de:

* la trazabilidad;
* y la posible comunicación de incidencia.

Dispondrá de cuatro operandos mutuamente excluyentes:

* `[cambio completado]`;
* `[cambio no realizado]`;
* `[cambio cancelado]`;
* `[resultado no confirmado]`.

Cada operando contendrá únicamente el mensaje final correspondiente hacia:

`Usuario`.

La estructura será:

`[cambio completado]`

→ `Cambio de credenciales → Usuario: Informar cambio completado`

`[cambio no realizado]`

→ `Cambio de credenciales → Usuario: Informar cambio no realizado`

`[cambio cancelado]`

→ `Cambio de credenciales → Usuario: Informar cambio cancelado`

`[resultado no confirmado]`

→ `Cambio de credenciales → Usuario: Informar resultado no confirmado`.

El fragmento no recalculará el Resultado.

Deberá utilizar exclusivamente el Resultado funcional conservado durante la convergencia y el tratamiento posterior de trazabilidad.

El fallo de trazabilidad o la existencia de una comunicación de incidencia no deberán seleccionar por sí mismos ninguno de estos operandos.

---

## 19. Mensajes

### 19.1. Criterio general

Los mensajes de `DS-004` deberán expresar intención funcional.

No deberán utilizar nombres propios de implementación como:

* métodos;
* endpoints;
* comandos técnicos;
* nombres de clases;
* nombres de tablas;
* operaciones SQL;
* servicios concretos;
* DTO;
* eventos técnicos;
* ni llamadas de framework.

La forma conceptual general será:

`origen → destino: mensaje`

La flecha utilizada en la documentación no determina por sí misma el tipo técnico definitivo del mensaje UML.

---

### 19.2. Inicio y origen

Mensajes previstos:

`Usuario → Cambio de credenciales: Solicitar cambio de credenciales`

para el inicio voluntario.

Cuando el cambio sea obligatorio:

`Cambio de credenciales → Usuario: Informar necesidad de cambio`

No deberá añadirse un mensaje del `Usuario` confirmando artificialmente la obligación si no existe una actuación funcional que lo justifique.

---

### 19.3. Identificación de acceso

Cuando resulte necesaria:

`Cambio de credenciales → Usuario: Solicitar identificación de acceso`

`Usuario → Cambio de credenciales: Aportar identificación de acceso`

Estos mensajes serán condicionales.

No deberán aparecer como requisito universal.

---

### 19.4. Mecanismo de cambio

La determinación del mecanismo permanece como responsabilidad interna de:

`Cambio de credenciales`.

La representación UML definitiva no incorpora un self-message:

`Determinar mecanismo de cambio`.

La selección entre:

* `[sin mecanismo aplicable]`;
* `[mecanismo aplicable]`

queda expresada mediante:

`alt — Mecanismo de cambio`.

No se crea un mensaje artificial únicamente para trasladar una acción interna de `DA-003`.

---

### 19.5. Acreditación

Mensajes principales previstos:

`Cambio de credenciales → Acreditación de legitimidad: Solicitar acreditación de legitimidad`

Cuando sea necesaria participación adicional del `Usuario`:

`Acreditación de legitimidad → Usuario: Solicitar acreditación`

`Usuario → Acreditación de legitimidad: Aportar acreditación`

Después:

`Acreditación de legitimidad → Cambio de credenciales: Informar resultado de acreditación`

El último mensaje deberá permitir distinguir:

* legitimidad suficiente;
* legitimidad insuficiente.

No deberá especificarse en los mensajes:

* contraseña anterior;
* código;
* segundo factor;
* documento;
* token;
* canal;
* ni evidencia concreta

como requisito universal.

Cuando el Resultado vigente continúe siendo insuficiente pero pueda realizarse un nuevo intento de forma segura, dentro de:

`loop — Nueva acreditación`

se utilizan:

`Acreditación de legitimidad → Usuario: Solicitar nueva acreditación`

`Usuario → Acreditación de legitimidad: Aportar nueva acreditación`

`Acreditación de legitimidad → Cambio de credenciales: Informar nuevo resultado de acreditación`.

`Aportar nueva acreditación` es reply conceptual de:

`Solicitar nueva acreditación`.

`Informar nuevo resultado de acreditación` es un mensaje conceptual ordinario y no un segundo reply de:

`Solicitar acreditación de legitimidad`.

---

### 19.6. Propuesta de nuevas credenciales

Mensajes previstos:

`Cambio de credenciales → Usuario: Solicitar nuevas credenciales`

`Usuario → Cambio de credenciales: Proponer nuevas credenciales`

La denominación:

`Proponer nuevas credenciales`

deberá entenderse funcionalmente y no como almacenamiento de la propuesta.

---

### 19.7. Validación

Mensajes previstos:

`Cambio de credenciales → Gestión de credenciales: Validar propuesta`

`Gestión de credenciales → Cambio de credenciales: Informar resultado de validación`

El Resultado deberá permitir distinguir:

* propuesta válida;
* propuesta no válida.

Cuando la propuesta no sea válida y todavía pueda realizarse una nueva propuesta, dentro de:

`loop — Nueva propuesta`

se utiliza:

`Cambio de credenciales → Usuario: Informar propuesta no aceptada`

antes de solicitar la nueva propuesta.

El mensaje no se repite después del `loop` cuando el Resultado definitivo continúa siendo `[propuesta no válida]`.

No deberán detallarse criterios técnicos de validación en el mensaje.

---

### 19.8. Nueva propuesta

Cuando pueda continuarse:

`Cambio de credenciales → Usuario: Solicitar nuevas credenciales`

`Usuario → Cambio de credenciales: Proponer nuevas credenciales`

podrán repetirse dentro del `loop`.

No deberá añadirse un mensaje:

`Incrementar intentos`

ni equivalente mientras ninguna fuente responsable establezca un contador funcional que deba formar parte de la interacción.

---

### 19.9. Cancelación

Cuando el `Usuario` desee cancelar:

`Usuario → Cambio de credenciales: Solicitar cancelación`

La determinación de si la cancelación todavía es posible podrá permanecer como responsabilidad interna de la coordinación cuando no requiera colaboración externa.

No deberá enviarse:

`Cambio cancelado`

hasta haber determinado:

`[cancelación posible]`.

---

### 19.10. Aplicación

Mensaje previsto:

`Cambio de credenciales → Gestión de credenciales: Aplicar cambio`

Este mensaje representa un intento.

No deberá denominarse:

`Realizar cambio`

si dicha denominación pudiera interpretarse como confirmación del Resultado.

---

### 19.11. Determinación del estado efectivo

Mensajes previstos:

`Cambio de credenciales → Gestión de credenciales: Determinar estado efectivo`

`Gestión de credenciales → Cambio de credenciales: Informar estado efectivo`

La respuesta deberá permitir diferenciar:

* cambio realizado;
* cambio no realizado;
* estado no determinado.

La denominación:

`Informar estado efectivo`

deberá conservarse exactamente en la fuente canónica y en su materialización Visual Paradigm/XMI.

No deberá simplificarse ni sustituirse por una variante nominal durante la construcción.

---

### 19.12. Tratamiento de estado indeterminado

Mensajes previstos:

`Cambio de credenciales → Gestión de credenciales: Tratar estado indeterminado`

`Gestión de credenciales → Cambio de credenciales: Informar resolución del estado`

La respuesta deberá permitir distinguir:

* cambio realizado;
* cambio no realizado;
* estado sigue indeterminado.

No deberá existir un mensaje automático posterior:

`Aplicar cambio`.

---

### 19.13. Credenciales provisionales

Cuando corresponda:

`Cambio de credenciales → Gestión de credenciales: Dejar sin efecto credenciales provisionales sustituidas`.

La representación UML definitiva no incorpora un mensaje de retorno específico.

La finalización de esta actuación no produce por sí misma un nuevo Resultado temporal independiente.

---

### 19.14. Trazabilidad

Mensaje previsto:

`Cambio de credenciales → Trazabilidad: Conservar trazabilidad`

A continuación se representa explícitamente su Resultado mediante:

`Trazabilidad → Cambio de credenciales: Informar resultado de trazabilidad`

`Informar resultado de trazabilidad` es reply conceptual de:

`Conservar trazabilidad`.

La respuesta deberá permitir distinguir:

* trazabilidad conservada;
* fallo de trazabilidad.

No deberán enviarse credenciales o secretos innecesarios como parte conceptual de estos mensajes.

---

### 19.15. Comunicación excepcional

Cuando una incidencia requiera actuación comunicativa adicional se utilizan:

`Cambio de credenciales → Comunicación: Comunicar incidencia`

`Comunicación → Usuario: Informar incidencia`.

Ambos mensajes pertenecen a:

`opt — Comunicación de incidencia → [incidencia requiere intervención]`.

No deberán crearse variantes especializadas del primer mensaje para:

* incidencia de trazabilidad;
* estado indeterminado;
* ausencia de mecanismo;
* ni otras causas

mientras todas ellas representen la misma responsabilidad conceptual.

La diferenciación de la causa deberá conservarse mediante el recorrido funcional y la información asociada, no mediante variantes nominales innecesarias del mensaje.

Los nombres utilizados deberán mantenerse exactamente conforme al inventario definitivo de §19.19.

---

### 19.16. Comunicación ordinaria de Resultado

La comunicación ordinaria del Resultado funcional se realizará directamente desde:

`Cambio de credenciales`

hacia:

`Usuario`.

La selección del mensaje correspondiente se representará mediante:

`alt — Comunicación del Resultado`.

Se utilizarán cuatro mensajes diferenciados:

`Cambio de credenciales → Usuario: Informar cambio completado`

`Cambio de credenciales → Usuario: Informar cambio no realizado`

`Cambio de credenciales → Usuario: Informar cambio cancelado`

`Cambio de credenciales → Usuario: Informar resultado no confirmado`.

Cada mensaje pertenecerá exclusivamente al operando correspondiente:

* `[cambio completado]`;
* `[cambio no realizado]`;
* `[cambio cancelado]`;
* `[resultado no confirmado]`.

No se utilizará como sustitución común:

`Informar Resultado`.

La información ordinaria de estos Resultados no requerirá la lifeline:

`Comunicación`.

`Comunicación` permanecerá reservada principalmente para incidencias o situaciones excepcionales.

---

### 19.17. Mensajes que no deberán introducirse

No deberán incorporarse automáticamente mensajes como:

`Guardar contraseña`

`Actualizar base de datos`

`Generar hash`

`Validar regex`

`Hacer commit`

`Hacer rollback`

`Actualizar usuario`

`Cerrar sesiones`

`Crear sesión`

`Enviar email`

`Enviar SMS`

`Generar token`

`Invalidar token`

`Actualizar estado`

`Registrar en tabla`

`Llamar API`

o equivalentes técnicos no consolidados.

Tampoco deberán introducirse mensajes que conviertan una responsabilidad conceptual en una arquitectura prematura.

---

### 19.18. Tipos de mensaje y replies conceptuales

El tipo UML de cada mensaje se determina conforme a su función temporal dentro de la interacción.

Se distinguirán principalmente:

* mensajes conceptuales ordinarios;
* replies conceptuales.

Un mensaje conceptual ordinario representará una solicitud, actuación o comunicación funcional que inicia una nueva colaboración o comunica información sin constituir la respuesta directa a una solicitud inmediatamente relacionada.

Un reply conceptual podrá utilizarse cuando el mensaje represente directamente la respuesta a una solicitud previa y dicha relación resulte inequívoca.

En `DS-004` se considerarán especialmente replies conceptuales:

* `Aportar identificación de acceso`, como respuesta a `Solicitar identificación de acceso`;
* `Aportar acreditación`, como respuesta a `Solicitar acreditación`;
* `Informar resultado de acreditación`, como respuesta conceptual a `Solicitar acreditación de legitimidad`;
* `Aportar nueva acreditación`, como respuesta a `Solicitar nueva acreditación`;
* `Proponer nuevas credenciales`, como respuesta a `Solicitar nuevas credenciales`;
* `Informar resultado de validación`, como respuesta a `Validar propuesta`;
* `Informar estado efectivo`, como respuesta a `Determinar estado efectivo`;
* `Informar resolución del estado`, como respuesta a `Tratar estado indeterminado`;
* e `Informar resultado de trazabilidad`, como respuesta a `Conservar trazabilidad`.

No deberá interpretarse ninguno de estos replies como retorno técnico de:

* método;
* API;
* función;
* operación de programación;
* DTO;
* código;
* ni mecanismo de implementación.

Dentro de:

`loop — Nueva acreditación`

se utilizarán:

`Solicitar nueva acreditación`

→ `Aportar nueva acreditación`

→ `Informar nuevo resultado de acreditación`.

`Aportar nueva acreditación`

será un reply conceptual de:

`Solicitar nueva acreditación`.

En cambio:

`Informar nuevo resultado de acreditación`

será un:

**mensaje conceptual ordinario**

desde:

`Acreditación de legitimidad`

hacia:

`Cambio de credenciales`.

No se representará como un nuevo reply de:

`Solicitar acreditación de legitimidad`

porque el Resultado comunicado procede de una nueva iteración realizada después de la respuesta inicial y no constituye un segundo retorno directo de la misma solicitud.

Los mensajes que circulen en dirección contraria a uno anterior no deberán representarse automáticamente como replies.

La representación deberá basarse en la relación funcional entre ambos mensajes.

---

### 19.19. Inventario definitivo de mensajes

El catálogo definitivo está formado por treinta y una denominaciones de mensaje conceptual.

La representación UML contiene cuarenta y dos instancias de mensaje, ya que determinadas denominaciones aparecen más de una vez en recorridos estructuralmente diferentes o dentro de repeticiones funcionales.

Las denominaciones definitivas son:

1. `Solicitar cambio de credenciales`;
2. `Informar necesidad de cambio`;
3. `Solicitar identificación de acceso`;
4. `Aportar identificación de acceso`;
5. `Solicitar acreditación de legitimidad`;
6. `Solicitar acreditación`;
7. `Aportar acreditación`;
8. `Informar resultado de acreditación`;
9. `Solicitar nueva acreditación`;
10. `Aportar nueva acreditación`;
11. `Informar nuevo resultado de acreditación`;
12. `Solicitar nuevas credenciales`;
13. `Proponer nuevas credenciales`;
14. `Validar propuesta`;
15. `Informar resultado de validación`;
16. `Informar propuesta no aceptada`;
17. `Solicitar cancelación`;
18. `Aplicar cambio`;
19. `Determinar estado efectivo`;
20. `Informar estado efectivo`;
21. `Tratar estado indeterminado`;
22. `Informar resolución del estado`;
23. `Dejar sin efecto credenciales provisionales sustituidas`;
24. `Conservar trazabilidad`;
25. `Informar resultado de trazabilidad`;
26. `Comunicar incidencia`;
27. `Informar incidencia`;
28. `Informar cambio completado`;
29. `Informar cambio no realizado`;
30. `Informar cambio cancelado`;
31. `Informar resultado no confirmado`.

La presencia de un mensaje en este catálogo no implica que deba aparecer en todos los recorridos.

Los mensajes asociados a condiciones opcionales únicamente deberán incorporarse en los fragmentos correspondientes.

En particular:

* `Solicitar identificación de acceso` y `Aportar identificación de acceso` pertenecen exclusivamente a `[identificación requerida]`;
* `Solicitar acreditación` y `Aportar acreditación` pertenecen exclusivamente al tratamiento inicial de acreditación adicional;
* `Solicitar nueva acreditación`, `Aportar nueva acreditación` e `Informar nuevo resultado de acreditación` pertenecen exclusivamente a `loop — Nueva acreditación`;
* `Solicitar nuevas credenciales`, `Proponer nuevas credenciales`, `Validar propuesta` e `Informar resultado de validación` podrán repetirse dentro de `loop — Nueva propuesta` cuando corresponda;
* `Solicitar cancelación` pertenece a `[cancelación solicitada]`;
* `Aplicar cambio` pertenece exclusivamente a `[continuar cambio]`;
* `Tratar estado indeterminado` e `Informar resolución del estado` pertenecen exclusivamente a `[estado no determinado]`;
* `Dejar sin efecto credenciales provisionales sustituidas` pertenece exclusivamente a `[credenciales provisionales]` después de un cambio realizado;
* `Comunicar incidencia` e `Informar incidencia` únicamente aparecerán cuando la incidencia requiera dicha participación;
* y cada uno de los cuatro mensajes finales se utilizará exclusivamente para su Resultado funcional correspondiente.

La representación UML no utiliza variantes ortográficas o nominales accidentales de un mismo mensaje.

Las diferencias introducidas expresamente entre:

`Solicitar acreditación`

y:

`Solicitar nueva acreditación`

así como entre:

`Aportar acreditación`

y:

`Aportar nueva acreditación`

o entre:

`Informar resultado de acreditación`

e:

`Informar nuevo resultado de acreditación`

no constituirán variantes accidentales.

Representan posiciones temporales diferentes:

* acreditación inicial;
* y nueva acreditación dentro de una iteración posterior.

Los nombres utilizados en Visual Paradigm 17 deberán coincidir exactamente con este catálogo.

---

### 19.20. Cierre del catálogo

La revisión final del catálogo confirma que cada mensaje definitivo:

* tiene origen y destino justificados;
* corresponde a una responsabilidad de las lifelines definidas;
* expresa intención funcional;
* no introduce implementación prematura;
* aparece en el orden temporal correspondiente;
* pertenece al operando adecuado cuando se encuentra dentro de un Combined Fragment;
* conserva las decisiones de `CU-004` y `DA-003`;
* y puede contrastarse estructuralmente mediante XMI.

El catálogo se considera cerrado para la representación UML actualmente vigente, sin perjuicio de una futura evolución justificada por cambios en sus fuentes responsables.

---

## 20. Trazabilidad documental

### 20.1. Finalidad

La trazabilidad documental de `DS-004 — Cambiar credenciales` deberá permitir identificar:

* qué comportamiento funcional representa;
* qué fuentes justifican dicho comportamiento;
* qué Activity Diagram complementa su interpretación;
* qué requisitos y reglas de negocio condicionan sus recorridos;
* qué conceptos del dominio utiliza;
* qué normas documentales y UML gobiernan su representación;
* y qué relaciones deberán mantenerse durante su evolución.

`DS-004` no deberá convertirse en una segunda fuente responsable de las reglas funcionales que representa.

Cuando una decisión pertenezca a otra fuente documental, el Sequence Diagram deberá:

* respetarla;
* representarla cuando resulte temporalmente significativa;
* y mantener su trazabilidad;

sin redefinirla innecesariamente.

---

### 20.2. Caso de uso principal

La fuente funcional principal es:

`CU-004 — Cambiar credenciales`.

La relación principal será:

`CU-004`

→ `DS-004`.

`CU-004` determina el comportamiento funcional del cambio.

`DS-004` representa la colaboración temporal necesaria para materializarlo.

No deberá invertirse dicha responsabilidad.

Una modificación posterior de `DS-004` no deberá alterar por sí misma:

* propósito;
* actor;
* precondiciones;
* postcondiciones;
* Resultados;
* reglas funcionales;
* ni criterios de aceptación

definidos por `CU-004`.

Si durante la construcción del Sequence Diagram se detectase una contradicción real, deberá revisarse primero la fuente responsable.

---

### 20.3. Activity Diagram relacionado

El Activity Diagram relacionado es:

`DA-003 — Cambiar credenciales`.

La relación será:

`CU-004`

→ `DA-003`

→ `DS-004`.

`DA-003` representa principalmente:

**qué recorrido funcional se sigue**.

`DS-004` representa principalmente:

**qué participantes colaboran y en qué orden temporal**.

La relación no deberá interpretarse como transformación uno a uno entre elementos.

En particular:

* una acción de `DA-003` no implica automáticamente un mensaje;
* un `Decision Node` no implica automáticamente un Combined Fragment;
* un `Merge Node` no implica necesariamente un elemento explícito en `DS-004`;
* una partición no implica automáticamente una lifeline;
* y una condición funcional no implica necesariamente un participante.

---

### 20.4. Requisitos funcionales

Deberá mantenerse especialmente la trazabilidad con:

`RF-SEG-006`.

Esta fuente justifica funcionalmente el cambio de las propias credenciales del `Usuario`.

También deberá mantenerse:

`RF-SEG-007`

cuando el recorrido afecte a credenciales provisionales procedentes de un restablecimiento administrativo.

La inclusión de esta última referencia no incorpora el comportamiento de restablecimiento administrativo dentro de `DS-004`.

Su relevancia se limita al tratamiento posterior de las credenciales provisionales cuando el propio `Usuario` las sustituye.

---

### 20.5. Reglas de negocio

Deberá mantenerse especialmente la trazabilidad con:

`RN-SEG-012`

como regla principal asociada al cambio de credenciales.

También deberá considerarse:

`RN-SEG-013`

cuando resulte aplicable a credenciales provisionales.

Las reglas deberán permanecer en su fuente responsable.

`DS-004` únicamente representará temporalmente las consecuencias que resulten necesarias para comprender la interacción.

---

### 20.6. Dominio

Deberá mantenerse la coherencia con:

* `DOM-001 — Glosario de dominio`;
* `DOM-002 — Reglas de negocio del dominio`;
* `DOM-003 — Modelo conceptual del dominio`.

Especialmente deberán conservarse correctamente los significados de:

* `Usuario`;
* identidad de acceso;
* credenciales;
* credenciales provisionales;
* autenticación;
* contexto autenticado;
* legitimidad;
* trazabilidad;
* `Auditoria`;
* incidencia;
* estado efectivo;
* comunicación;
* y Resultado.

La aparición de estos conceptos en la interacción no deberá convertirlos automáticamente en clases, tablas o lifelines.

---

### 20.7. Marco de diagramas de secuencia

`DS-004` deberá mantenerse subordinado a:

`DS-000 — Marco de diagramas de secuencia`.

Deberá respetar especialmente sus criterios relativos a:

* nivel de representación;
* participantes;
* mensajes;
* Combined Fragments;
* errores y excepciones;
* trazabilidad;
* relación con otras familias;
* Visual Paradigm 17;
* y criterios de calidad.

---

### 20.8. Diagramas de secuencia precedentes

Podrán utilizarse como precedentes:

* `DS-001 — Iniciar sesión`;
* `DS-002 — Cerrar sesión`;
* `DS-003 — Recuperar credenciales`.

`DS-003` constituye un precedente especialmente relevante para:

* acreditación de legitimidad;
* gestión conceptual de credenciales;
* estado efectivo;
* trazabilidad;
* incidencias;
* Combined Fragments;
* retornos conceptuales;
* notas UML;
* revisión mediante XMI;
* y construcción progresiva en Visual Paradigm 17.

No deberán copiarse automáticamente sus:

* mensajes;
* guardas;
* fragmentos;
* jerarquías;
* Resultados;
* ni recorridos.

`DS-004` utilizará exclusivamente la estructura justificada por sus propias fuentes.

---

### 20.9. Arquitectura y nomenclatura

Deberá mantenerse la coherencia con:

* `ARQ-000`;
* `NOM-001`;
* `NOM-002`.

`ARQ-000` establece el marco de responsabilidad documental.

`NOM-001` gobierna:

* identificador;
* título;
* nombre físico;
* estado;
* versión;
* referencias;
* y relaciones documentales.

`NOM-002` gobierna la representación y nomenclatura UML.

El Sequence Diagram no deberá anticipar decisiones técnicas pertenecientes a otras fuentes.

---

### 20.10. Cadena principal de trazabilidad

La cadena principal de `DS-004` será:

`RF-SEG-006 / RN-SEG-012`

→ `CU-004 — Cambiar credenciales`

→ `DA-003 — Cambiar credenciales`

→ `DS-004 — Cambiar credenciales`.

Cuando intervengan credenciales provisionales deberá incorporarse además la relación con:

`RF-SEG-007 / RN-SEG-013`.

Las fuentes transversales de:

* dominio;
* seguridad;
* autenticación;
* trazabilidad;
* incidencias;
* comunicación;
* arquitectura;
* y nomenclatura

complementarán esta cadena conforme a su responsabilidad documental.

---

### 20.11. Regla de modificación

Si durante la revisión actual o una evolución posterior de `DS-004` se detecta una contradicción, deberá aplicarse:

**detectar contradicción**

→ **identificar fuente responsable**

→ **corregir en origen cuando corresponda**

→ **propagar la modificación**

→ **revisar nuevamente `DS-004`**.

No deberá corregirse una contradicción funcional únicamente modificando el Sequence Diagram si la fuente responsable continúa expresando otra cosa.

---

## 21. Consideraciones UML para la materialización

`DS-004` conserva como definición canónica el nombre e identificación del diagrama, su nivel conceptual o de análisis, las seis responsabilidades participantes, la nomenclatura funcional de mensajes y replies, los operadores y la semántica de Combined Fragments, guardas, Resultados, notas y `Documentation` canónica.

La materialización no deberá convertir nombres funcionales en métodos ni introducir controladores, servicios, repositorios, APIs, tablas, proveedores, frameworks u otros elementos técnicos no justificados por las fuentes responsables.

La materialización Visual Paradigm/XMI deberá conservar la estructura y significado definidos por esta fuente canónica.

## 22. Criterios de validación

`DS-004 — Cambiar credenciales` podrá considerarse correctamente representado cuando se compruebe, como mínimo, que:

1. el diagrama se identifica inequívocamente como `DS-004 — Cambiar credenciales`;

2. el tipo UML es `Sequence Diagram`;

3. el nivel permanece como **conceptual o de análisis**;

4. `CU-004 — Cambiar credenciales` continúa siendo la fuente funcional principal;

5. `DA-003 — Cambiar credenciales` se utiliza como complemento funcional sin copiarse mecánicamente;

6. se mantiene la trazabilidad con `RF-SEG-006` y `RN-SEG-012`;

7. `RF-SEG-007` y `RN-SEG-013` únicamente intervienen en aquello relacionado con credenciales provisionales;

8. `Usuario` reutiliza el actor UML vigente;

9. no se han creado actores especializados innecesarios;

10. aparecen justificadamente las seis lifelines;

11. no aparece una lifeline genérica `Sistema` mezclada con las responsabilidades conceptuales;

12. ninguna responsabilidad conceptual se presenta prematuramente como componente técnico definitivo;

13. el cambio puede originarse voluntariamente o por obligación;

14. las credenciales provisionales se conservan como condición funcional y no como participante;

15. la identidad de acceso puede determinarse sin exigir universalmente interacción adicional con el `Usuario`;

16. no se presupone universalmente contexto autenticado previo;

17. no se presupone universalmente credencial anterior;

18. la acreditación de legitimidad permanece abstracta respecto del mecanismo concreto;

19. solo una legitimidad suficiente permite continuar hacia la propuesta;

20. una legitimidad insuficiente no se confunde con propuesta no válida;

21. la propuesta de nuevas credenciales se mantiene diferenciada de su validación;

22. una propuesta válida no se interpreta como cambio realizado;

23. una propuesta no válida puede permitir una nueva propuesta cuando corresponda;

24. se conserva expresamente el recorrido en el que no puede realizarse una nueva propuesta;

25. no se fija un número máximo de propuestas sin una fuente responsable;

26. legitimidad y validación de propuesta permanecen conceptualmente diferenciadas;

27. la cancelación es distinta de un fallo;

28. la solicitud de cancelación no equivale automáticamente a cancelación efectiva;

29. solo se comunica `Cambio cancelado` cuando la cancelación todavía resulta posible;

30. cuando el cambio ya no sea cancelable se continúa hacia la determinación del estado efectivo;

31. `Aplicar cambio` representa un intento funcional;

32. `Aplicar cambio` no equivale a `Cambio realizado`;

33. después de la aplicación se determina el estado efectivo;

34. el estado puede distinguirse como cambio realizado, cambio no realizado o estado no determinado;

35. no se comunica éxito o fallo definitivo mientras el estado siga indeterminado;

36. un estado indeterminado se intenta resolver sin repetir automáticamente la modificación;

37. no existe un ciclo automático desde estado indeterminado hacia `Aplicar cambio`;

38. cuando el estado se resuelve como cambio realizado, el recorrido converge con el cambio realizado ordinario;

39. cuando se resuelve como cambio no realizado, converge con dicho Resultado;

40. cuando continúa indeterminado se conserva `Resultado no confirmado`;

41. las credenciales provisionales únicamente se dejan sin efecto después de confirmar `Cambio realizado`;

42. una cancelación no convierte credenciales provisionales en ordinarias;

43. un cambio no realizado tampoco elimina automáticamente su carácter provisional;

44. `Cambio completado` se mantiene diferenciado de la simple aplicación;

45. `Cambio no realizado` se utiliza únicamente cuando existe determinación suficiente de que el cambio no se produjo;

46. `Cambio cancelado` se reserva para cancelación efectiva;

47. `Resultado no confirmado` se reserva para incertidumbre real sobre el estado efectivo;

48. los Resultados funcionales no se representan como lifelines;

49. el Resultado se conserva durante la trazabilidad;

50. el fallo de trazabilidad no recalcula automáticamente el Resultado;

51. el fallo de trazabilidad no modifica automáticamente el estado efectivo;

52. la trazabilidad no conserva innecesariamente credenciales o secretos;

53. `Comunicación` interviene principalmente en situaciones excepcionales;

54. la comunicación ordinaria del Resultado puede realizarse directamente desde `Cambio de credenciales`;

55. una incidencia no se confunde automáticamente con el Resultado funcional;

56. una interrupción anterior a la aplicación no se transforma artificialmente en estado indeterminado si puede determinarse que no hubo modificación;

57. una interrupción producida durante una actuación potencialmente modificadora obliga a determinar el estado efectivo cuando corresponda;

58. no se introducen mecanismos técnicos de rollback, commit, transacción o recuperación;

59. los mensajes mantienen intención funcional;

60. no se utilizan nombres de métodos o APIs como sustitutos de los mensajes conceptuales;

61. el tipo UML de cada mensaje se utiliza únicamente cuando aporta significado temporal y se mantiene especialmente que:

    * una respuesta directa a una solicitud podrá representarse mediante reply conceptual;
    * un mensaje no se convierte en reply únicamente por circular en dirección contraria;
    * una comunicación posterior producida después de nuevas actuaciones podrá representarse como mensaje conceptual ordinario;
    * `Aportar identificación de acceso` responde conceptualmente a `Solicitar identificación de acceso`;
    * `Aportar acreditación` responde conceptualmente a `Solicitar acreditación`;
    * `Informar resultado de acreditación` responde conceptualmente a `Solicitar acreditación de legitimidad`;
    * `Aportar nueva acreditación` responde conceptualmente a `Solicitar nueva acreditación`;
    * `Informar nuevo resultado de acreditación` constituye una nueva comunicación conceptual y no un segundo reply de la solicitud inicial de acreditación;
    * `Proponer nuevas credenciales` responde conceptualmente a `Solicitar nuevas credenciales`;
    * `Informar resultado de validación` responde conceptualmente a `Validar propuesta`;
    * `Informar estado efectivo` responde conceptualmente a `Determinar estado efectivo`;
    * `Informar resolución del estado` responde conceptualmente a `Tratar estado indeterminado`;
    * `Informar resultado de trazabilidad` responde conceptualmente a `Conservar trazabilidad`;
    * y no se dibujan retornos únicamente por completitud técnica.

62. los Combined Fragments representan diferencias temporales reales;

63. no se han creado Combined Fragments únicamente para copiar decisiones de `DA-003`;

64. los fragmentos no utilizan identificadores `F1`, `F2` o `Fn` como referencia principal;

65. cada fragmento puede reconocerse por su nombre funcional, operador y guardas;

66. los `loop` representan únicamente repetición funcional;

67. no se utiliza `par` sin concurrencia real;

68. las guardas son funcionales y no técnicas;

69. los fragmentos anidados pertenecen estructuralmente al operando correcto;

70. la pertenencia estructural se comprueba mediante XMI cuando resulte necesario;

71. la cancelación no puede continuar posteriormente hacia la aplicación dentro del mismo recorrido;

72. el tratamiento de credenciales provisionales pertenece únicamente al recorrido de cambio realizado;

73. las incidencias excepcionales no obligan a duplicar todo el flujo principal;

74. las notas UML complementan y no corrigen una estructura errónea;

75. las activaciones no deforman la semántica del flujo;

76. las descripciones de los elementos UML relevantes se encuentran incorporadas y corresponden con la documentación definitiva;

77. la materialización en Visual Paradigm conserva los nombres funcionales definidos por la fuente canónica;

78. el XMI refleja correctamente la estructura visible;

79. no se han introducido clases, tablas, repositorios, servicios o tecnologías no justificadas;

80. no se ha iniciado diseño técnico dentro de `DS-004`;

81. la representación continúa siendo compatible con `DS-000`;

82. la nomenclatura continúa siendo compatible con `NOM-001` y `NOM-002`;

83. la terminología continúa siendo compatible con `DOM-001`, `DOM-002` y `DOM-003`;

84. no existen contradicciones con `CU-004` o `DA-003`;

85. los cuatro Resultados funcionales pueden identificarse inequívocamente;

86. cada Resultado dispone de un recorrido temporal coherente hasta su comunicación;

87. los recorridos pueden converger sin perder el Resultado previamente determinado;

88. la representación puede comprenderse sin depender de conocimientos de implementación;

89. la disposición gráfica resulta suficientemente legible;

90. y la materialización Visual Paradigm/XMI puede contrastarse de forma coherente con la fuente canónica.

---

## 23. Estado y alcance documental

Estado: **Consolidado**. La ficha conserva la definición funcional y UML consolidada de su fuente. La selección entregada al tutor es provisional como conjunto.

Los criterios de validación expresan las condiciones del diseño; esta edición documental no acredita pruebas de aplicación ejecutadas. La presencia del diagrama se ha comprobado en `cursos(1).xmi`; no se ha repetido una revisión visual ni una validación exhaustiva de todos sus elementos.

La representación es conceptual. Los mecanismos técnicos de autenticación, persistencia, protección de credenciales, recuperación y comunicación se concretan en sus documentos responsables.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
