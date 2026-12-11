# DA-005 — Trasladar un Alumno entre Actas

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-005 — Trasladar un Alumno entre Actas.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Trasladar un Alumno entre Actas |
| **Identificador** | `DA-005` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-07 |
| **Última revisión** | 2026-09-21 |
| **Descripción** | Representa mediante UML Activity Diagram el recorrido funcional del traslado de un Alumno desde un Acta de origen a otra Acta de destino, conservando la participación de origen, creando una nueva participación en destino, relacionando ambas mediante `AlumnoActaTraslado` y representando las decisiones, antecedentes, consecuencias y Resultados funcionales relevantes. |
| **Documentos relacionados** | `DA-000`, `CU-006`, `PRC-008`, `PRC-003`, `PRC-005`, `PRC-007`, `PRC-009`, `PRC-013`, `PRC-015`, `PRC-017`, `RF-000`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `CU-000`, `NOM-001`, `NOM-002`, `ARQ-000`, `DS-000`, `DS-006` |
| **Dependencias** | Comportamiento funcional definido por `CU-006 — Trasladar un Alumno entre Actas` y recorrido funcional definido por `PRC-008 — Trasladar un Alumno entre Actas`, junto con los requisitos, reglas de negocio y conceptos de dominio vigentes aplicables |
| **Palabras clave** | actividad, traslado, Alumno, Acta, AlumnoActa, AlumnoActaTraslado, Gestor, origen, destino, antecedente, reconocimiento, trazabilidad, Fecha, Estado, Documento, Resultado |

---

## Índice

1. [Propósito](#1-propósito)
2. [Identificación del diagrama](#2-identificación-del-diagrama)
3. [Alcance](#3-alcance)
4. [Fuentes y trazabilidad](#4-fuentes-y-trazabilidad)
5. [Nivel de representación](#5-nivel-de-representación)
6. [Actividades principales](#6-actividades-principales)
7. [Decisiones y recorridos](#7-decisiones-y-recorridos)
8. [Particiones y responsabilidades](#8-particiones-y-responsabilidades)
9. [Excepciones e interrupciones](#9-excepciones-e-interrupciones)
10. [Decisiones de modelado](#10-decisiones-de-modelado)
11. [Correspondencia con la materialización UML](#11-correspondencia-con-la-materialización-uml)
12. [Correspondencia con el modelo](#12-correspondencia-con-el-modelo)
13. [Criterios de validación](#13-criterios-de-validación)
14. [Cuestiones abiertas y estado](#14-cuestiones-abiertas-y-estado)
15. [Criterios canónicos de estructura y legibilidad](#15-criterios-canónicos-de-estructura-y-legibilidad)
16. [Guía específica de implementación](#16-guía-específica-de-implementación)

---

## 1. Propósito

Representar mediante un UML Activity Diagram el recorrido funcional principal y los recorridos relevantes de:

`CU-006 — Trasladar un Alumno entre Actas`.

El diagrama deberá facilitar especialmente la comprensión de:

* la solicitud del traslado por parte del `Gestor`;
* la identificación del Alumno y de su `AlumnoActa` de origen;
* la identificación del Acta de destino;
* la comprobación de que origen y destino corresponden a Actas diferentes;
* la comprobación de que la actuación solicitada constituye realmente un traslado entre Actas;
* la comprobación de las condiciones funcionales y de autorización aplicables;
* la conservación del `AlumnoActa` de origen;
* la creación de un nuevo `AlumnoActa` para el Acta de destino;
* la creación de `AlumnoActaTraslado` como relación histórica entre ambas participaciones;
* la identificación de antecedentes potencialmente aprovechables;
* la diferenciación entre antecedente potencialmente aprovechable, válido, aplicable y reconocido cuando corresponda;
* la utilización de Resultados procedentes de procesos especializados sin incorporar íntegramente dichos procesos al diagrama;
* las consecuencias académicas, documentales y económicas que puedan resultar aplicables;
* la determinación de las condiciones funcionales del contexto de destino;
* la determinación de la situación académica del destino cuando corresponda;
* la determinación de la efectividad del traslado;
* la comprobación posterior de coherencia global antes de considerar correctamente concluido el recorrido;
* la conservación de la trazabilidad e histórico funcional;
* y los Resultados principales, realizado y no realizado, derivados de los distintos recorridos.

El Activity Diagram deberá hacer visible especialmente el principio según el cual:

**trasladar un Alumno entre Actas no significa modificar el `AlumnoActa` de origen ni convertirlo en la participación de destino.**

El recorrido deberá conservar:

`AlumnoActa de origen`

como participación histórica independiente;

crear:

`AlumnoActa de destino`

como nueva participación;

y relacionar ambas mediante:

`AlumnoActaTraslado`.

El diagrama deberá representar gráficamente dicho comportamiento sin sustituir a:

* `CU-006` como fuente responsable del objetivo de interacción con el Sistema;
* `PRC-008` como fuente responsable del recorrido funcional amplio del traslado;
* `RF-000` como fuente responsable de los requisitos funcionales;
* `DOM-002` como fuente responsable de las reglas de negocio;
* ni `DOM-001` y `DOM-003` como fuentes responsables del significado conceptual del dominio.

`DA-005` deberá aportar claridad adicional mediante:

* flujo;
* decisiones;
* alternativas;
* convergencias;
* interrupciones;
* Resultados;
* y visualización de las fronteras funcionales

sin convertirse en una transcripción gráfica uno a uno de las fuentes textuales.

---

## 2. Identificación del diagrama

| Campo | Valor |
| ------------------------------------------ | -------------------------------------------------------------------------------------------------------- |
| **Identificador** | `DA-005` |
| **Nombre** | Trasladar un Alumno entre Actas |
| **Tipo UML** | Activity Diagram |
| **Nivel** | Funcional o conceptual |
| **Elemento principal relacionado** | `CU-006 — Trasladar un Alumno entre Actas` |
| **Proceso principal relacionado** | `PRC-008 — Trasladar un Alumno entre Actas` |
| **Actor principal relacionado** | `Gestor` |
| **Actores secundarios relacionados** | No se identifica actualmente ningún actor secundario universalmente necesario |
| **Requisito principal** | `RF-ALU-002 — Gestionar un traslado entre Actas conservando su trazabilidad` |
| **Reglas principales** | `RN-ALU-004 — Traslado mediante AlumnoActaTraslado`; `RN-ALU-005 — Trazabilidad de AlumnoActaTraslado` |
| **Representación en Visual Paradigm 17** | Construida, revisada visualmente y contrastada estructuralmente mediante XMI |

### 2.1. Objetivo gráfico principal

El objetivo gráfico de `DA-005` es representar:

**cómo una solicitud de traslado puede recorrer las comprobaciones y decisiones necesarias hasta producir un traslado efectivo o un Resultado no satisfactorio, conservando siempre la integridad histórica del origen.**

El diagrama deberá permitir seguir visualmente:

`solicitud`

→ `identificación del contexto`

→ `comprobaciones`

→ `determinación de viabilidad`

→ `creación del nuevo contexto`

→ `relación histórica`

→ `evaluación de antecedentes y consecuencias`

→ `comprobación final`

→ `determinación de efectividad`

→ `Resultado`.

### 2.2. Elemento funcional principal

El elemento funcional principal representado es:

`traslado de un Alumno entre Actas`.

No deberá confundirse con:

* incorporación ordinaria de un Alumno a un Acta;
* cambio de titulación;
* reconocimiento de antecedentes como objetivo independiente;
* acreditación mediante evidencia como objetivo independiente;
* determinación completa de la situación académica;
* gestión económica completa;
* comunicación;
* ni cierre de Acta.

Estos comportamientos podrán:

* condicionar;
* proporcionar Resultados;
* resultar provocados;
* o quedar relacionados

con el traslado, pero no deberán absorberse automáticamente dentro de `DA-005`.

### 2.3. Actor principal relacionado

El actor principal relacionado es:

`Gestor`.

Su presencia identifica quién persigue el objetivo funcional representado por el caso de uso.

La asociación funcional del `Gestor` con el traslado no implica:

* autorización universal;
* validez automática de cualquier solicitud;
* capacidad para alterar reglas aplicables;
* ni capacidad para sustituir procesos especializados.

La autorización efectiva de cada actuación deberá mantenerse diferenciada de la identidad funcional del actor.

### 2.4. Sujeto funcional afectado

El sujeto académico afectado es:

`Alumno`.

El Alumno no deberá convertirse automáticamente en actor o partición únicamente porque:

* su participación cambie de contexto;
* sus antecedentes sean evaluados;
* pueda resultar académicamente afectado;
* pueda existir documentación relacionada;
* o puedan existir consecuencias económicas.

La representación material confirma que no resulta necesaria una partición `Alumno`; las particiones vigentes son `Gestor` y `Sistema`.

### 2.5. Resultado funcional general

Cuando el recorrido concluya satisfactoriamente deberá poder determinarse una situación en la que:

* el `AlumnoActa` de origen permanece conservado;
* existe un nuevo `AlumnoActa` para el Acta de destino;
* ambos corresponden al mismo Alumno;
* origen y destino corresponden a Actas diferentes;
* existe `AlumnoActaTraslado` relacionando ambas participaciones;
* se conservan las Fechas, motivo, Estado, Documento, observaciones u otras circunstancias relevantes cuando corresponda;
* los antecedentes considerados han sido tratados según su validez y aplicabilidad;
* los reconocimientos necesarios han sido gestionados mediante su responsabilidad propia;
* las consecuencias derivadas permanecen diferenciadas del traslado;
* y existe trazabilidad funcional suficiente.

Un recorrido no satisfactorio no deberá producir una representación falsa de traslado efectivo.

---

## 3. Alcance

### 3.1. Incluido

`DA-005` deberá representar, con la granularidad gráfica que resulte adecuada:

* inicio de la solicitud de traslado;
* identificación del Alumno;
* identificación del `AlumnoActa` de origen;
* identificación del Acta de destino;
* comprobación de existencia y coherencia de origen y destino;
* comprobación de que origen y destino corresponden a Actas diferentes;
* comprobación de que ambas participaciones corresponden al mismo Alumno cuando exista ya información de destino relevante;
* determinación de que la actuación solicitada constituye realmente un traslado;
* comprobación de autorización efectiva cuando resulte necesaria;
* comprobación de las condiciones funcionales del traslado;
* conservación explícita del origen;
* creación del nuevo `AlumnoActa` de destino;
* creación de `AlumnoActaTraslado`;
* identificación de antecedentes potencialmente aprovechables;
* comprobación de validez de antecedentes;
* comprobación de aplicabilidad al destino;
* determinación de necesidad de reconocimiento;
* utilización del Resultado de reconocimiento cuando corresponda;
* tratamiento condicionado de Documentos;
* tratamiento condicionado de consecuencias económicas;
* determinación de la situación académica del destino cuando corresponda mediante la responsabilidad especializada;
* comprobación de coherencia global;
* determinación de efectividad;
* conservación de trazabilidad;
* y finalización mediante el Resultado funcional correspondiente.

### 3.2. Fuera de alcance

No deberá representar íntegramente como recorridos internos de `DA-005`:

* la incorporación ordinaria definida por `PRC-003`;
* el proceso completo de reconocimiento definido por `PRC-005`;
* la determinación completa de la situación académica definida por `PRC-007`;
* el cambio de titulación definido por `PRC-009`;
* la acreditación completa mediante evidencia definida por `PRC-013`;
* la gestión completa de obligaciones económicas y Pagos definida por `PRC-015`;
* el cierre general de un Acta definido por `PRC-017`;
* la gestión de comunicaciones;
* la planificación de actividades;
* la gestión de recursos;
* la gestión de Desplazamientos;
* la emisión de Titulo;
* ni otras responsabilidades especializadas ajenas al objetivo directo del traslado.

Cuando alguno de estos ámbitos resulte necesario, el diagrama deberá representar únicamente:

* la decisión relevante;
* la necesidad de utilizar la responsabilidad especializada;
* y el Resultado funcional necesario para continuar,

sin reproducir internamente todo su comportamiento.

### 3.3. Frontera con la incorporación ordinaria

La creación de un nuevo `AlumnoActa` en destino no deberá interpretarse gráficamente como una incorporación ordinaria independiente.

En `DA-005`:

**crear participación de destino**

forma parte del:

**traslado**.

La diferencia funcional deberá mantenerse porque la nueva participación se encuentra históricamente relacionada con la participación de origen mediante:

`AlumnoActaTraslado`.

### 3.4. Frontera con el reconocimiento

El traslado deberá poder identificar antecedentes potencialmente aprovechables.

No deberá representar:

`antecedente existente`

como equivalente automático a:

`antecedente reconocido`.

El recorrido deberá conservar, cuando resulte relevante, la distinción:

`antecedente identificado`

→ `antecedente válido`

→ `antecedente aplicable`

→ `¿requiere reconocimiento?`

→ `Resultado del reconocimiento`

→ `antecedente utilizable en destino`.

La representación exacta se determinará en §7 y §16 evitando introducir decisiones redundantes que perjudiquen la legibilidad.

### 3.5. Frontera con el cambio de titulación

Cuando la actuación implique realmente una titulación diferente y las reglas vigentes determinen que corresponde un cambio de titulación:

`DA-005`

no deberá continuar artificialmente el recorrido como si se tratara de un traslado ordinario entre Actas.

Deberá producirse el Resultado correspondiente que remita funcionalmente al ámbito responsable.

No deberá utilizarse:

`AlumnoActaTraslado`

para ocultar una operación que conceptualmente constituya un cambio de titulación.

### 3.6. Frontera con la situación académica

El traslado crea un nuevo contexto académico mediante el `AlumnoActa` de destino.

No deberá copiarse automáticamente:

`Situación académica del origen`

hacia:

`Situación académica del destino`.

Cuando sea necesario determinar la situación académica del nuevo `AlumnoActa`, el diagrama deberá reflejar únicamente la necesidad de utilizar el Resultado del proceso responsable.

### 3.7. Frontera económica

El traslado podrá tener consecuencias económicas.

No todo traslado deberá producir automáticamente:

* `ObligacionEconomica`;
* Pago;
* devolución;
* compensación;
* diferencia;
* ajuste;
* `ApunteContable`;
* ni otra consecuencia económica concreta.

Cuando existan consecuencias económicas deberán permanecer:

* diferenciadas de los hechos económicos históricos del origen;
* relacionadas con el traslado cuando resulte necesario;
* y bajo la responsabilidad del ámbito económico correspondiente.

### 3.8. Frontera temporal

Las Fechas funcionales relevantes deberán conservar su significado conforme al mecanismo general de `Fecha`.

Podrán resultar relevantes, cuando corresponda:

* solicitud;
* autorización;
* resolución;
* efectividad;
* cancelación;
* u otros momentos funcionales del traslado.

El Activity Diagram no deberá sustituir dichas Fechas mediante:

* timestamps técnicos;
* marcas de persistencia;
* eventos de framework;
* ni otros mecanismos de implementación.

### 3.9. Frontera con Auditoria

`Auditoria` podrá registrar acciones relevantes.

No deberá sustituir:

* `AlumnoActaTraslado`;
* Fechas funcionales;
* motivo;
* Estado;
* Documento;
* reconocimientos;
* antecedentes;
* consecuencias;
* ni demás información necesaria para reconstruir el significado funcional del traslado.

El Activity Diagram deberá conservar la diferencia entre:

**histórico funcional**

y:

**Auditoria**.

---

## 4. Fuentes y trazabilidad

### 4.1. Fuente funcional principal

La fuente funcional principal de `DA-005` es:

`CU-006 — Trasladar un Alumno entre Actas`.

`CU-006` mantiene la responsabilidad sobre:

* objetivo;
* actor principal;
* alcance;
* disparador;
* precondiciones;
* flujo principal;
* flujos alternativos;
* excepciones;
* postcondiciones;
* Resultados;
* reglas relacionadas;
* requisitos relacionados;
* procesos relacionados;
* conceptos implicados;
* relaciones con otros casos;
* y criterios de aceptación.

`DA-005` representa gráficamente los recorridos que aporten valor visual adicional.

No deberá redefinir el comportamiento de `CU-006`.

### 4.2. Proceso principal

El proceso principal relacionado es:

`PRC-008 — Trasladar un Alumno entre Actas`.

`PRC-008` aporta especialmente:

* el recorrido funcional amplio del traslado;
* la conservación del `AlumnoActa` de origen;
* la creación del `AlumnoActa` de destino;
* la creación de `AlumnoActaTraslado`;
* la comprobación de coherencia;
* la identificación y evaluación de antecedentes;
* la diferenciación entre validez, aplicabilidad y reconocimiento;
* el tratamiento de consecuencias;
* la determinación de la situación académica de destino;
* la efectividad;
* la trazabilidad;
* y el histórico funcional.

`DA-005` no deberá transformar mecánicamente cada actividad textual de `PRC-008` en una Action UML.

### 4.3. Requisito nuclear

El requisito funcional nuclear es:

`RF-ALU-002 — Gestionar un traslado entre Actas conservando su trazabilidad`.

El diagrama deberá ser coherente con la exigencia de:

* conservar el `AlumnoActa` de origen;
* crear un nuevo `AlumnoActa` de destino;
* relacionarlos mediante `AlumnoActaTraslado`;
* conservar circunstancias funcionales relevantes cuando corresponda;
* y evitar la modificación retroactiva de la participación de origen.

### 4.4. Requisitos funcionales directos

Además de `RF-ALU-002`, el diagrama deberá mantener coherencia con los requisitos directos identificados por las fuentes:

* `RF-ALU-001 — Mantener las participaciones y el historial académico de un Alumno`;
* `RF-NOR-001 — Determinar la Normativa aplicable`;
* `RF-NOR-002 — Conservar el contexto normativo histórico`;
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`;
* `RF-DOC-001 — Conservar el Documento necesario y su soporte`;
* `RF-DOC-002 — Relacionar y validar un Documento en su contexto funcional`;
* `RF-ECO-007 — Gestionar las consecuencias económicas de un traslado entre Actas`;
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`;
* `RF-AUD-003 — Conservar la relación entre antecedente y resultado funcional`.

La presencia de estos requisitos en la trazabilidad no implica que cada uno deba convertirse en una Action UML independiente.

### 4.5. Requisitos contextuales

Podrán resultar relevantes, cuando corresponda:

* `RF-ALU-003 — Gestionar un cambio de titulación`;
* `RF-ALU-004 — Reconocer antecedentes válidos conservando su procedencia`;
* `RF-PRA-006 — Reconocer una Practica anterior conservando su trazabilidad`;
* `RF-ALU-006 — Determinar la situación académica final de un AlumnoActa`;
* `RF-DOC-003 — Determinar la evidencia necesaria para acreditar un requisito`;
* `RF-DOC-004 — Validar la vigencia de una acreditación documental`;
* `RF-AUD-004 — Conservar evidencia suficiente del cumplimiento de requisitos`;
* `RF-SEG-001 — Determinar la autorización efectiva`.

Estos requisitos podrán justificar:

* una decisión;
* una guarda;
* una Action de nivel adecuado;
* un Resultado consumido;
* o una frontera del diagrama,

pero no deberán incorporarse automáticamente como recorridos completos.

### 4.6. Reglas nucleares

Las reglas de negocio nucleares son:

`RN-ALU-004 — Traslado mediante AlumnoActaTraslado`

y:

`RN-ALU-005 — Trazabilidad de AlumnoActaTraslado`.

Estas reglas justifican que el recorrido satisfactorio deba conservar:

`AlumnoActa de origen`

+

`AlumnoActa de destino`

+

`AlumnoActaTraslado`.

### 4.7. Reglas directas adicionales

Deberá mantenerse coherencia con:

* `RN-ALU-001 — Participación mediante AlumnoActa`;
* `RN-ALU-002 — Independencia de las participaciones`;
* `RN-ALU-003 — Conservación del historial académico`;
* `RN-NOR-001`;
* `RN-NOR-002`;
* `RN-NOR-003`;
* `RN-NOR-004`;
* `RN-CAL-001`;
* `RN-CAL-002`;
* `RN-DOC-001`;
* `RN-DOC-002`;
* `RN-ECO-009`;
* `RN-AUD-001`;
* `RN-AUD-002`;
* y `RN-AUD-005`.

Las guardas y decisiones que se deriven de estas reglas deberán representar únicamente condiciones relevantes para comprender los recorridos.

### 4.8. Dominio

`DA-005` utilizará conceptos definidos por las fuentes de dominio vigentes, especialmente:

* Alumno;
* Acta;
* `AlumnoActa`;
* `AlumnoActaTraslado`;
* Gestor;
* Usuario;
* Fecha;
* Estado;
* Documento;
* Normativa;
* antecedente;
* reconocimiento;
* Resultado;
* Practica;
* `ObligacionEconomica`;
* Pago;
* `Auditoria`;
* e histórico funcional.

La aparición de un concepto en el Activity Diagram no implica automáticamente:

* clase UML;
* tabla;
* entidad persistente;
* componente;
* servicio;
* repositorio;
* ni partición de actividad.

### 4.9. Cadena principal de trazabilidad

La cadena documental principal será:

`RN-ALU-004 / RN-ALU-005`

→ `RF-ALU-002`

→ `PRC-008`

→ `CU-006`

→ `DA-005`.

Esta representación expresa:

**trazabilidad documental y funcional**.

No implica una transformación uno a uno entre:

* regla;
* requisito;
* proceso;
* caso de uso;
* y elemento UML.

### 4.10. Marco de Activity Diagrams

`DA-005` deberá cumplir:

`DA-000 — Marco de diagramas de actividad`.

En particular:

* solo deberá incorporar elementos que aporten valor gráfico;
* deberá mantener nivel funcional o conceptual;
* no deberá inventar comportamiento;
* no deberá convertir cada frase de las fuentes en una Action;
* no deberá convertir cada alternativa en un Decision Node sin valorar su necesidad;
* deberá utilizar guardas semánticamente justificadas;
* deberá distinguir alternativas, excepciones e interrupciones cuando corresponda;
* y deberá mantener coordinación entre Markdown, Visual Paradigm 17 y XMI cuando estos artefactos existan.

### 4.11. Relación con Sequence Diagram

La creación de:

`DA-005 — Trasladar un Alumno entre Actas`

no determinaba automáticamente la creación de un Sequence Diagram.

La necesidad de una representación temporal fue evaluada independientemente conforme a:

`DS-000 — Marco de diagramas de secuencia`.

Dicha evaluación resultó:

**positiva**.

Como consecuencia se creó y construyó:

`DS-006 — Trasladar un Alumno entre Actas`.

Actualmente ambas representaciones mantienen responsabilidades diferenciadas.

`DA-005`

representa principalmente:

* flujo funcional;
* decisiones;
* alternativas;
* interrupciones;
* convergencias;
* responsabilidades;
* trazabilidad;
* Resultados;
* y terminaciones funcionales.

`DS-006`

representa principalmente:

* participantes conceptuales;
* colaboración temporal;
* mensajes;
* replies;
* Combined Fragments;
* operandos;
* guardas;
* activaciones;
* cierre temporal de responsabilidades;
* y devolución del Resultado al `Gestor`.

La correspondencia entre ambos diagramas ha sido contrastada durante su construcción y revisión.

Se mantiene especialmente de forma coherente:

* conservación del `AlumnoActa` de origen;
* creación independiente del `AlumnoActa` de destino;
* relación histórica mediante `AlumnoActaTraslado`;
* mismo Alumno en origen y destino;
* Actas diferentes;
* tratamiento individual de antecedentes;
* reconocimiento condicionado;
* tratamientos documental, económico y académico diferenciados;
* orden `efectividad → coherencia global → trazabilidad → Resultado`;
* existencia únicamente de `Traslado realizado` y `Traslado no realizado`;
* y conocimiento ordinario del Resultado por el `Gestor`.

La existencia de correspondencia funcional no implica transformación uno a uno entre los mecanismos propios de ambos tipos UML.

No deberá transformarse mecánicamente:

* cada partición en lifeline;
* cada Action en mensaje;
* cada Decision Node en Combined Fragment;
* cada Control Flow en mensaje o retorno;
* ni cada convergencia de Activity Diagram en una construcción temporal equivalente.

En particular:

`R21 — Trazabilidad conservada`

permanece como reply conceptual propio de `DS-006` y no exige una Action equivalente en `DA-005`.

Por tanto:

**DA-005 ↔ DS-006 = correspondencia funcional suficiente y materialmente contrastada.**

**modificación estructural adicional de DA-005 por la existencia de DS-006 = no necesaria actualmente.**

---

## 5. Nivel de representación

### 5.1. Nivel adoptado

`DA-005` pertenecerá al nivel:

**Funcional o conceptual**.

Su objetivo será representar el comportamiento necesario para comprender el traslado desde la perspectiva funcional del Sistema y del actor.

### 5.2. Elementos admisibles

Podrán representarse:

* actuaciones del `Gestor`;
* responsabilidades funcionales del Sistema;
* comprobaciones;
* decisiones;
* guardas;
* alternativas;
* convergencias;
* Resultados;
* conservación de información funcional;
* creación conceptual de hechos del dominio;
* utilización de Resultados de responsabilidades especializadas;
* interrupciones funcionales;
* y finalización del recorrido.

### 5.3. Elementos no admisibles en este nivel

No deberán incorporarse:

* controladores;
* servicios de aplicación;
* repositorios;
* DAOs;
* endpoints;
* rutas;
* peticiones HTTP;
* respuestas HTTP;
* JSON;
* SQL;
* tablas;
* claves primarias;
* claves foráneas;
* transacciones técnicas;
* colas;
* eventos de framework;
* jobs;
* listeners;
* Laravel;
* Java;
* Android;
* Swing;
* ni demás decisiones de implementación.

### 5.4. Creación de conceptos del dominio

Cuando el diagrama utilice expresiones como:

`Crear AlumnoActa de destino`

o:

`Crear AlumnoActaTraslado`

estas deberán interpretarse conceptualmente como creación de un nuevo hecho o estructura funcional del dominio.

No deberán interpretarse todavía como:

* `INSERT`;
* llamada a repositorio;
* creación de objeto concreto;
* operación de ORM;
* transacción de base de datos;
* ni método de una clase de implementación.

### 5.5. Comprobaciones

Las comprobaciones deberán expresarse en términos funcionales.

Por ejemplo:

`Comprobar que origen y destino corresponden a Actas diferentes`

es adecuado.

No sería adecuado introducir en este nivel expresiones como:

`consultar tabla alumno_acta`

o:

`ejecutar SELECT`.

### 5.6. Resultados especializados

Cuando el recorrido necesite utilizar una responsabilidad perteneciente a otro proceso, el diagrama deberá representar el significado funcional necesario.

Por ejemplo, podrá representarse:

`Determinar si el antecedente requiere reconocimiento`

y posteriormente:

`Utilizar Resultado del reconocimiento`

cuando corresponda.

No deberá desplegarse dentro de `DA-005` todo el recorrido interno de `PRC-005`.

El mismo criterio será aplicable a:

* acreditación mediante evidencia;
* situación académica;
* consecuencias económicas;
* cambio de titulación;
* y demás comportamientos especializados.

### 5.7. Granularidad

La granularidad deberá permitir comprender el recorrido sin convertir el diagrama en una reproducción gráfica de los 40 pasos del flujo principal de `CU-006`.

Una Action podrá condensar varias comprobaciones textuales cuando:

* correspondan a una única intención funcional;
* compartan un mismo Resultado;
* y su separación gráfica no aporte claridad suficiente.

Por el contrario, deberán mantenerse separadas las actuaciones cuya diferenciación sea necesaria para comprender:

* una decisión;
* una alternativa;
* una frontera funcional;
* un Resultado;
* o una consecuencia relevante.

### 5.8. Principio de suficiencia

El Activity Diagram deberá considerarse suficientemente detallado cuando permita comprender:

* cómo se inicia el traslado;
* qué condiciones determinan que pueda continuar;
* cuándo deja de constituir un traslado válido;
* cómo se conservan origen y destino;
* cuándo se crea `AlumnoActaTraslado`;
* cómo se tratan los antecedentes;
* qué consecuencias pueden intervenir;
* cómo se determina la efectividad;
* y qué Resultados principales pueden obtenerse.

No será objetivo de `DA-005` representar todas las reglas o datos posibles del traslado.

---

## 6. Actividades principales

### 6.1. Criterio general de selección

Las actividades de `DA-005` deberán representar unidades funcionales suficientemente significativas para comprender el traslado.

No deberá existir correspondencia uno a uno entre:

* pasos de `CU-006`;
* pasos de `PRC-008`;
* reglas de negocio;
* requisitos funcionales;
* y Actions UML.

La selección de actividades deberá priorizar:

* claridad;
* significado funcional;
* decisiones relevantes;
* Resultados;
* fronteras entre responsabilidades;
* y capacidad de seguir el recorrido completo.

El diagrama deberá evitar dos extremos:

* una representación excesivamente resumida que oculte decisiones esenciales;
* y una representación excesivamente detallada que convierta el Activity Diagram en una transcripción gráfica de las fuentes textuales.

---

### 6.2. Inicio del traslado

El recorrido deberá comenzar con la actuación del:

`Gestor`.

La primera actividad significativa será conceptualmente:

`Solicitar traslado de Alumno entre Actas`.

Esta actuación expresa el objetivo perseguido por el actor.

No deberá confundirse con:

* autenticación;
* autorización;
* creación del traslado;
* ni efectividad del traslado.

La solicitud constituye únicamente el inicio funcional del recorrido.

---

### 6.3. Identificación del contexto de origen

El Sistema deberá determinar el contexto académico desde el que se solicita el traslado.

Podrá representarse mediante una actividad suficientemente agregada:

`Identificar Alumno y participación de origen`.

Esta actividad deberá permitir determinar conceptualmente:

* el Alumno;
* el `AlumnoActa` de origen;
* el Acta de origen asociada;
* y el contexto funcional necesario para evaluar el traslado.

No deberá interpretarse como:

* búsqueda técnica;
* consulta de base de datos;
* carga de entidad;
* ni operación de repositorio.

---

### 6.4. Identificación del destino

A continuación deberá representarse:

`Identificar Acta de destino`.

El destino deberá quedar suficientemente determinado para poder evaluar:

* su diferencia respecto del origen;
* su compatibilidad con el significado funcional del traslado;
* sus condiciones aplicables;
* su contexto normativo;
* y las consecuencias derivadas de incorporar allí una nueva participación.

---

### 6.5. Determinación de la naturaleza de la actuación

Deberá existir una actividad conceptual:

`Determinar si la actuación corresponde a un traslado`.

Esta actividad deberá preceder a la creación de cualquier nueva participación de destino.

Su finalidad es distinguir:

**traslado entre Actas**

de comportamientos funcionalmente diferentes, especialmente:

* modificación interna de una participación;
* incorporación ordinaria;
* cambio de titulación;
* corrección de datos;
* u otra actuación que no responda al significado de `PRC-008`.

La decisión resultante se desarrollará en §7.

---

### 6.6. Determinación de la causa y circunstancias relevantes

Cuando resulte necesario deberá representarse:

`Determinar causa y circunstancias del traslado`.

Esta actividad podrá comprender conceptualmente:

* motivo;
* Fechas funcionales;
* Estado cuando corresponda;
* Documento cuando resulte necesario;
* observaciones;
* participante responsable;
* y demás circunstancias relevantes justificadas por las fuentes.

No deberán convertirse automáticamente cada una de estas circunstancias en Actions independientes.

---

### 6.7. Comprobación de condiciones y autorización

Deberá representarse una actividad:

`Comprobar condiciones y autorización aplicables`.

Esta actividad deberá condensar las comprobaciones necesarias para determinar si el traslado puede continuar.

Podrá comprender, cuando corresponda:

* autorización efectiva;
* Normativa aplicable;
* condiciones de las Actas;
* condiciones del Alumno;
* compatibilidad funcional entre origen y destino;
* restricciones temporales;
* condiciones administrativas;
* y demás reglas aplicables.

La actividad no deberá interpretarse como una única regla universal.

Las decisiones relevantes que condicionen el recorrido deberán representarse mediante guardas diferenciadas cuando aporten claridad.

---

### 6.8. Conservación del origen

Cuando las condiciones permitan continuar, deberá representarse explícitamente:

`Conservar AlumnoActa de origen`.

Esta actividad constituye una de las expresiones gráficas esenciales del modelo.

Deberá hacer visible que el traslado:

* no modifica el Acta asociada al `AlumnoActa` de origen;
* no sustituye la participación histórica;
* no elimina dicha participación;
* y no reescribe retroactivamente sus hechos.

La conservación del origen no deberá representarse únicamente como una nota UML si ello hace ambiguo el comportamiento.

---

### 6.9. Creación de la participación de destino

Deberá representarse:

`Crear nuevo AlumnoActa de destino`.

Esta actividad deberá expresar conceptualmente la creación de una nueva participación independiente.

El nuevo `AlumnoActa` deberá:

* corresponder al mismo Alumno;
* pertenecer al Acta de destino;
* mantener significado funcional propio;
* y no constituir una copia indiscriminada del origen.

Esta creación forma parte del traslado y no deberá interpretarse como ejecución completa de:

`PRC-003 — Incorporar un Alumno a un Acta`.

---

### 6.10. Creación de la relación de traslado

Después de disponer de las dos participaciones deberá representarse:

`Crear AlumnoActaTraslado`.

La actividad deberá establecer conceptualmente la relación histórica explícita entre:

`AlumnoActa de origen`

y:

`AlumnoActa de destino`.

La relación deberá permitir conservar, cuando resulte necesario:

* origen;
* destino;
* motivo;
* Fechas;
* Estado;
* Documento;
* reconocimientos;
* y demás circunstancias funcionales relevantes.

`AlumnoActaTraslado` no deberá interpretarse como:

* reconocimiento;
* copia;
* cambio de titulación;
* auditoría;
* ni sustitución de la participación de origen.

---

### 6.11. Comprobación de coherencia entre origen y destino

Deberá representarse una actividad:

`Comprobar coherencia entre origen y destino`.

Esta comprobación deberá permitir verificar, al menos conceptualmente:

* que existen dos `AlumnoActa` diferentes;
* que ambos corresponden al mismo Alumno;
* que pertenecen a Actas diferentes;
* que el origen continúa conservado;
* que el destino representa una nueva participación;
* y que `AlumnoActaTraslado` relaciona correctamente ambas.

La comprobación no deberá introducir reglas nuevas.

---

### 6.12. Identificación de antecedentes

Cuando corresponda deberán evaluarse los hechos del origen potencialmente relevantes para el destino.

Se utilizará como actividad principal:

`Identificar antecedentes potencialmente aprovechables`.

Podrán constituir antecedentes, según las fuentes aplicables:

* requisitos satisfechos;
* Prerrequisitos;
* prácticas;
* formación completada;
* Resultados;
* Documentos;
* acreditaciones;
* reconocimientos;
* reconocimiento médico;
* Pagos;
* importes;
* y otros hechos relevantes.

La identificación no implica todavía que el antecedente:

* sea válido;
* resulte aplicable;
* haya sido reconocido;
* ni produzca efecto en destino.

---

### 6.13. Evaluación individual de antecedentes

Los antecedentes identificados deberán tratarse individualmente cuando ello resulte necesario.

El recorrido conceptual será:

`Evaluar antecedente`

y deberá permitir determinar:

1. si continúa siendo válido;
2. si resulta aplicable al contexto de destino;
3. si requiere reconocimiento;
4. y si finalmente puede producir un efecto válido en destino.

No deberán trasladarse automáticamente todos los hechos del origen.

---

### 6.14. Utilización de reconocimiento cuando corresponda

Cuando un antecedente:

* sea válido;
* resulte aplicable;
* y necesite reconocimiento,

deberá representarse conceptualmente:

`Utilizar Resultado del reconocimiento`.

`DA-005` no deberá representar internamente el proceso completo de:

`PRC-005 — Reconocer antecedentes académicos`.

El diagrama deberá limitarse a:

* identificar la necesidad;
* utilizar el Resultado funcional;
* y continuar según dicho Resultado.

No deberá crearse reconocimiento implícito.

---

### 6.15. Conservación de elementos aprovechados

Cuando un antecedente produzca válidamente efectos en el destino deberá representarse:

`Conservar procedencia de elementos aprovechados`.

Esta actividad deberá expresar que el Sistema puede reconstruir:

* el antecedente de origen;
* su contexto;
* su eventual reconocimiento;
* y el efecto producido en destino.

No deberá interpretarse como copia indiscriminada del origen.

---

### 6.16. Tratamiento documental condicionado

Cuando un Documento resulte relevante deberá evaluarse su utilización en el destino.

Podrá representarse mediante:

`Evaluar validez documental en destino`.

La existencia del Documento en origen no implica automáticamente:

* vigencia;
* aplicabilidad;
* suficiencia;
* identidad de finalidad;
* ni acreditación válida en destino.

Cuando sea necesaria acreditación mediante evidencia deberá utilizarse el Resultado de la responsabilidad especializada correspondiente.

No deberá desplegarse dentro de `DA-005` el proceso completo de acreditación.

---

### 6.17. Consecuencias económicas condicionadas

Cuando el traslado pueda producir consecuencias económicas deberá representarse:

`Determinar consecuencias económicas`.

Esta actividad deberá permitir distinguir:

* ausencia de consecuencia económica;
* existencia de una nueva consecuencia económica derivada;
* y conservación íntegra de los hechos económicos históricos del origen.

No deberá interpretarse que todo traslado produce automáticamente:

* Pago;
* `ObligacionEconomica`;
* devolución;
* compensación;
* diferencia;
* ajuste;
* ni `ApunteContable`.

Cuando existan consecuencias deberán utilizarse los Resultados del ámbito económico responsable.

---

### 6.18. Determinación de condiciones del destino

Deberá representarse:

`Determinar condiciones aplicables al AlumnoActa de destino`.

La nueva participación deberá evaluarse en su propio contexto.

Podrán intervenir:

* Normativa;
* condiciones académicas;
* requisitos;
* antecedentes válidos;
* reconocimientos;
* Documentos;
* Fechas;
* Resultados;
* y demás elementos funcionalmente aplicables.

No deberán heredarse automáticamente las condiciones del origen.

---

### 6.19. Situación académica del destino

Cuando resulte necesario deberá representarse:

`Utilizar Resultado de situación académica del destino`.

La determinación completa corresponde a:

`PRC-007 — Determinar la situación académica de un AlumnoActa`.

`DA-005` no deberá desplegar todo dicho proceso.

Deberá mantenerse la distinción:

`traslado efectivo`

no equivale a:

`situación académica favorable`.

Tampoco equivale a:

`obtención del Titulo`.

---

### 6.20. Determinación de efectividad

Después de completar los tratamientos funcionales aplicables al contexto de destino deberá representarse:

`Determinar efectividad del traslado`.

Esta actividad deberá permitir determinar si el recorrido realizado ha producido efectivamente el traslado funcional solicitado.

La determinación deberá mantener diferenciados:

* solicitud de traslado;
* actuaciones preparatorias;
* creación conceptual de los elementos necesarios;
* comprobaciones realizadas;
* y efectividad funcional finalmente alcanzada.

Después deberá distinguirse entre:

* traslado realizado;
* traslado no realizado.

La representación material utiliza:

`¿Traslado efectivamente realizado?`

con las guardas:

* `[realizado]`;
* `[no realizado]`.

La rama:

`[no realizado]`

se dirige hacia el recorrido común:

`Traslado no realizado`.

La rama:

`[realizado]`

continúa hacia la comprobación global.

No se representa un tercer Resultado:

`Traslado indeterminado`.

---

### 6.21. Comprobación global

Después de haber determinado:

`[realizado]`

deberá representarse:

`Comprobar coherencia global del traslado`.

Esta actividad permite verificar conjuntamente, según corresponda:

* Alumno;
* `AlumnoActa` de origen;
* `AlumnoActa` de destino;
* Actas implicadas;
* `AlumnoActaTraslado`;
* Fechas;
* motivo;
* Estado cuando corresponda;
* Documentos;
* antecedentes;
* elementos aprovechados;
* reconocimientos;
* consecuencias académicas;
* consecuencias económicas;
* situación académica del destino;
* y demás circunstancias funcionales relevantes.

La comprobación global deberá mantenerse diferenciada de:

`Comprobar coherencia entre origen y destino`.

La primera comprobación se realiza después de crear el núcleo estructural del traslado.

La comprobación global se realiza después de tratar:

* antecedentes;
* reconocimiento;
* Documento cuando corresponda;
* consecuencias económicas;
* condiciones del destino;
* situación académica cuando corresponda;
* y efectividad.

Después deberá utilizarse:

`¿Traslado globalmente coherente?`

con las guardas:

* `[coherente]`;
* `[no coherente]`.

La rama:

`[no coherente]`

se dirige hacia:

`Traslado no realizado`.

La rama:

`[coherente]`

continúa hacia la conservación de trazabilidad e histórico funcional.

---

### 6.22. Conservación de trazabilidad e histórico

Cuando el recorrido haya alcanzado:

`[realizado]`

y posteriormente:

`[coherente]`

deberá representarse:

`Conservar trazabilidad e histórico funcional`.

Esta actividad deberá permitir reconstruir funcionalmente, cuando corresponda:

* Alumno;
* participación de origen;
* participación de destino;
* Actas;
* `AlumnoActaTraslado`;
* causa;
* Fechas;
* Estado;
* antecedentes considerados;
* antecedentes aprovechados;
* reconocimientos;
* Documentos;
* consecuencias académicas;
* consecuencias económicas;
* y demás circunstancias relevantes.

La trazabilidad funcional no deberá depender exclusivamente de:

`Auditoria`.

Después deberá determinarse:

`Resultado de traslado realizado`.

Los recorridos que hayan terminado como:

`Traslado no realizado`

deberán conservar, cuando corresponda, la situación funcional necesaria para poder interpretar posteriormente la actuación y su Resultado.

---

### 6.23. Resultados para el Gestor

La representación material distingue dos Resultados funcionales:

`Traslado realizado`

y:

`Traslado no realizado`.

En `Sistema` se representan respectivamente:

`Determinar Resultado de traslado realizado`

y:

`Determinar Resultado de traslado no realizado`.

Después el flujo retorna a la partición:

`Gestor`.

El recorrido realizado utiliza:

`Conocer Resultado del traslado realizado`.

El recorrido no realizado utiliza:

`Conocer Resultado de traslado no realizado`.

Estas Actions representan la interacción ordinaria actor–Sistema mediante la cual el Gestor conoce el Resultado alcanzado.

No constituyen por sí mismas:

* `Notificacion`;
* comunicación independiente;
* correo;
* SMS;
* canal;
* ni proceso de comunicación especializado.

Los dos recorridos permanecen separados hasta sus respectivos:

`Activity Final`.

No existe un Merge final común de Resultados.

---

## 7. Decisiones y recorridos

### 7.1. Principio general

Los `Decision Node` deberán utilizarse únicamente cuando una condición modifique realmente el recorrido.

No deberá crearse un nodo de decisión para cada comprobación textual.

Las guardas deberán:

* ser funcionales;
* ser comprensibles;
* ser mutuamente coherentes;
* derivar de fuentes vigentes;
* y evitar formulaciones técnicas.

Cuando dos o más ramas deban continuar por un mismo recorrido podrá utilizarse un:

`Merge Node`.

Un `Merge Node` no deberá confundirse con un:

`Join Node`.

No se utilizará `Fork Node` o `Join Node` salvo que se identifique concurrencia funcional real.

---

### 7.2. Decisión D01 — Contexto identificado

Después de identificar Alumno, origen y destino deberá evaluarse:

**¿Contexto suficiente para evaluar el traslado?**

Guardas previstas:

`[contexto suficiente]`

`[contexto insuficiente]`

La rama:

`[contexto insuficiente]`

deberá finalizar mediante un Resultado no satisfactorio sin crear una falsa participación de destino ni una relación de traslado efectiva.

---

### 7.3. Decisión D02 — Origen y destino diferentes

Deberá comprobarse:

**¿Origen y destino corresponden a Actas diferentes?**

Guardas:

`[Actas diferentes]`

`[misma Acta]`

La rama:

`[misma Acta]`

no deberá continuar como traslado.

Deberá producir el Resultado funcional correspondiente a una actuación que no constituye traslado entre Actas.

---

### 7.4. Decisión D03 — Naturaleza funcional del cambio

Deberá comprobarse:

**¿La actuación corresponde funcionalmente a un traslado?**

Guardas:

`[es traslado]`

`[no es traslado]`

La rama:

`[no es traslado]`

deberá abandonar el recorrido de `DA-005`.

No deberá reinterpretarse automáticamente como:

* incorporación;
* cambio de titulación;
* corrección;
* ni otro proceso concreto

salvo que la fuente responsable permita identificarlo suficientemente.

---

### 7.5. Decisión D04 — Cambio de titulación

Cuando resulte necesario distinguir esta frontera deberá comprobarse:

**¿La actuación implica cambio de titulación?**

Guardas:

`[misma titulación o contexto compatible]`

`[cambio de titulación]`

La rama:

`[cambio de titulación]`

deberá finalizar el recorrido propio de `DA-005` y remitir funcionalmente al ámbito correspondiente a:

`PRC-009 — Gestionar un cambio de titulación`.

No deberá crearse `AlumnoActaTraslado` como sustituto del proceso correcto.

---

### 7.6. Decisión D05 — Condiciones y autorización

Después de las comprobaciones correspondientes deberá evaluarse:

**¿Condiciones y autorización permiten continuar?**

Guardas:

`[permiten continuar]`

`[no permiten continuar]`

La rama negativa deberá producir un Resultado no satisfactorio.

No deberá crearse:

* nuevo `AlumnoActa` efectivo;
* `AlumnoActaTraslado` que represente un traslado realizado;
* ni consecuencias dependientes de una efectividad inexistente.

---

### 7.7. Recorrido de construcción del traslado

La rama:

`[permiten continuar]`

deberá permitir recorrer, en orden funcional coherente:

`Conservar AlumnoActa de origen`

→

`Crear nuevo AlumnoActa de destino`

→

`Crear AlumnoActaTraslado`

→

`Comprobar coherencia entre origen y destino`.

Este bloque constituye el núcleo estructural del traslado.

No deberá introducirse un `Fork Node` entre estas actividades salvo que una fuente responsable establezca que alguna puede ejecutarse funcionalmente en paralelo.

---

### 7.8. Decisión D06 — Existencia de antecedentes potencialmente aprovechables

Deberá evaluarse:

**¿Existen antecedentes potencialmente aprovechables?**

Guardas:

`[existen antecedentes]`

`[no existen antecedentes]`

La rama:

`[no existen antecedentes]`

deberá continuar hacia el tratamiento de las condiciones propias del destino.

La ausencia de antecedentes no invalida por sí misma el traslado.

---

### 7.9. Recorrido de evaluación de antecedentes

La rama:

`[existen antecedentes]`

deberá permitir evaluar cada antecedente relevante.

El diagrama podrá representar conceptualmente un ciclo:

`Seleccionar antecedente pendiente`

→

`Evaluar antecedente`

→

decisiones de validez, aplicabilidad y reconocimiento

→

`Conservar efecto y procedencia cuando corresponda`

→

**¿Quedan antecedentes por evaluar?**

Guardas:

`[quedan antecedentes]`

`[no quedan antecedentes]`

La representación exacta del ciclo deberá buscar legibilidad.

No será obligatorio representar gráficamente una iteración explícita si una actividad agregada:

`Evaluar antecedentes potencialmente aprovechables`

expresa con mayor claridad el comportamiento sin perder decisiones relevantes.

La elección definitiva se realizará durante la planificación estructural de §15.

---

### 7.10. Decisión D07 — Validez del antecedente

Para cada antecedente deberá poder distinguirse:

**¿El antecedente continúa siendo válido?**

Guardas:

`[válido]`

`[no válido]`

La rama:

`[no válido]`

deberá impedir que dicho antecedente produzca efecto en el destino.

No deberá invalidar automáticamente todo el traslado.

---

### 7.11. Decisión D08 — Aplicabilidad al destino

Cuando el antecedente sea válido deberá comprobarse:

**¿Resulta aplicable al destino?**

Guardas:

`[aplicable]`

`[no aplicable]`

La rama:

`[no aplicable]`

deberá mantener el antecedente como histórico del origen sin producir efecto automático en destino.

---

### 7.12. Decisión D09 — Necesidad de reconocimiento

Cuando el antecedente sea válido y aplicable deberá comprobarse:

**¿Requiere reconocimiento?**

Guardas:

`[requiere reconocimiento]`

`[no requiere reconocimiento]`

La rama:

`[no requiere reconocimiento]`

podrá continuar hacia la utilización válida del antecedente cuando las demás condiciones estén satisfechas.

La rama:

`[requiere reconocimiento]`

deberá utilizar la responsabilidad funcional correspondiente.

---

### 7.13. Decisión D10 — Resultado del reconocimiento

Cuando se haya requerido reconocimiento deberá evaluarse el Resultado recibido.

Podrá utilizarse:

**¿Reconocimiento permite utilizar el antecedente?**

Guardas:

`[reconocimiento válido]`

`[reconocimiento no permite utilización]`

La rama positiva permitirá conservar:

* procedencia;
* reconocimiento;
* y efecto en destino.

La rama negativa impedirá utilizar ese antecedente como si hubiera sido reconocido favorablemente.

No deberá implicar automáticamente el fracaso completo del traslado salvo que una fuente responsable determine que dicho antecedente es imprescindible.

---

### 7.14. Decisión D11 — Antecedentes pendientes

Después de completar el tratamiento individual de un antecedente deberá determinarse:

`¿Quedan antecedentes por evaluar?`.

Guardas:

* `[quedan antecedentes]`;
* `[no quedan antecedentes]`.

La rama:

`[quedan antecedentes]`

regresa al Merge previo a:

`Seleccionar antecedente pendiente`.

La rama:

`[no quedan antecedentes]`

abandona el ciclo y converge con:

`[no existen antecedentes]`.

La convergencia posterior significa:

**evaluación del conjunto de antecedentes completada**.

No significa que todos los antecedentes:

* sean válidos;
* resulten aplicables;
* hayan sido reconocidos;
* ni hayan producido efecto en destino.

---

### 7.15. Decisión D12 — Necesidad de tratamiento documental adicional

Después de completar la evaluación de antecedentes deberá determinarse:

`¿Requiere tratamiento documental adicional?`.

Guardas:

* `[requiere tratamiento documental]`;
* `[no requiere tratamiento documental]`.

La rama negativa continúa directamente hacia la convergencia documental.

La rama positiva utiliza:

`Obtener Resultado documental aplicable`.

La existencia de Documento en el origen no implica automáticamente que:

* continúe siendo válido;
* sea suficiente;
* resulte aplicable;
* ni satisfaga por sí solo una condición del contexto de destino.

---

### 7.16. Decisión D12A — Resultado documental

Después de:

`Obtener Resultado documental aplicable`

deberá determinarse:

`¿Resultado documental permite continuar?`.

Guardas:

* `[permite continuar]`;
* `[no permite continuar]`.

La rama:

`[permite continuar]`

converge con:

`[no requiere tratamiento documental]`.

La rama:

`[no permite continuar]`

se dirige hacia:

`Traslado no realizado`

cuando el tratamiento documental corresponde a una condición necesaria del recorrido.

Esta decisión no deberá interpretarse como una regla universal según la cual cualquier Documento no favorable impida el traslado.

---

### 7.17. Decisión D13 — Consecuencias económicas

Después del tratamiento documental deberá determinarse:

`¿Existen consecuencias económicas?`.

Guardas:

* `[con consecuencias económicas]`;
* `[sin consecuencias económicas]`.

La rama positiva utiliza:

`Obtener Resultado económico aplicable`.

La rama negativa constituye un recorrido ordinario válido.

Ambas convergen antes de determinar las condiciones del destino.

La ausencia de consecuencias económicas:

* no constituye error;
* no constituye excepción;
* ni impide el traslado.

---

### 7.18. Decisión D14 — Necesidad de determinar situación académica

Después de:

`Determinar condiciones aplicables al AlumnoActa de destino`

deberá evaluarse:

`¿Debe determinarse la situación académica del destino?`.

Guardas:

* `[debe determinarse]`;
* `[no resulta necesario]`.

La rama positiva utiliza:

`Obtener Resultado de situación académica del destino`.

La rama negativa continúa sin crear artificialmente una situación académica.

Ambas convergen antes de:

`Determinar efectividad del traslado`.

La decisión no deberá utilizar guardas equivalentes a:

* situación favorable;
* situación desfavorable.

---

### 7.19. Decisión D15 — Efectividad

Después de completar los tratamientos del destino deberá representarse:

`Determinar efectividad del traslado`

y posteriormente:

`¿Traslado efectivamente realizado?`.

Guardas:

* `[realizado]`;
* `[no realizado]`.

La rama:

`[realizado]`

continúa hacia:

`Comprobar coherencia global del traslado`.

La rama:

`[no realizado]`

conduce al recorrido:

`Traslado no realizado`.

No existe:

`[indeterminado]`.

La efectividad permanece diferenciada de:

* solicitud;
* autorización;
* creación preparatoria;
* situación académica;
* y coherencia global posterior.

---

### 7.20. Decisión D16 — Coherencia global

Después de:

`[realizado]`

deberá representarse:

`Comprobar coherencia global del traslado`

y posteriormente:

`¿Traslado globalmente coherente?`.

Guardas:

* `[coherente]`;
* `[no coherente]`.

La rama:

`[coherente]`

continúa hacia:

`Conservar trazabilidad e histórico funcional`.

La rama:

`[no coherente]`

conduce hacia:

`Traslado no realizado`.

Esta decisión deberá mantenerse diferenciada de la comprobación estructural anterior:

`¿Origen y destino mantienen coherencia?`.

---

### 7.21. Convergencias de antecedentes

El tratamiento de antecedentes utiliza tres convergencias funcionalmente diferenciadas.

#### Entrada y retorno del ciclo

Un Merge previo a:

`Seleccionar antecedente pendiente`

recibe:

* `[existen antecedentes]`;
* `[quedan antecedentes]`.

#### Cierre individual

Un Merge recibe:

* `[antecedente no válido]`;
* `[antecedente no aplicable]`;
* `[no permite utilización]`;
* y `Conservar efecto y procedencia del antecedente`.

Este Merge significa:

**tratamiento individual completado**.

#### Cierre del conjunto

Otro Merge recibe:

* `[no existen antecedentes]`;
* `[no quedan antecedentes]`.

Este Merge significa:

**evaluación del conjunto completada**.

Ninguna de estas convergencias representa:

* sincronización;
* concurrencia;
* ni `Join Node`.

---

### 7.22. Convergencias de tratamientos condicionados

La representación utiliza convergencias diferenciadas para:

* tratamiento documental;
* consecuencias económicas;
* situación académica del destino.

La convergencia documental recibe:

* `[no requiere tratamiento documental]`;
* `[permite continuar]`.

La convergencia económica recibe:

* `[sin consecuencias económicas]`;
* el Resultado económico tratado.

La convergencia académica recibe:

* `[no resulta necesario]`;
* el Resultado de situación académica del destino.

Después de estas convergencias se determina:

`efectividad`.

No se representa concurrencia obligatoria.

No existen:

* `Fork Node`;
* `Join Node`.

El orden del Activity Diagram expresa un orden funcional de comprensión y no una planificación técnica de ejecución.

---

## 8. Particiones y responsabilidades

### 8.1. Decisión general

`DA-005` utilizará inicialmente dos `Activity Partition`:

`Gestor`

y:

`Sistema`.

Esta separación aporta claridad suficiente para distinguir:

* la actuación externa que inicia y persigue el objetivo;
* de las responsabilidades funcionales mediante las que el Sistema evalúa y materializa el traslado.

No se introducirán inicialmente más particiones.

---

### 8.2. Partición `Gestor`

La partición:

`Gestor`

representará las actuaciones que pertenecen al actor principal.

Deberá contener únicamente actividades que expresen una intervención funcional real del actor.

Inicialmente se prevé:

`Solicitar traslado de Alumno entre Actas`

y al final:

`Conocer Resultado del traslado realizado`

o:

`Conocer Resultado de traslado no realizado`

según el recorrido alcanzado.

Podrá contener otra actividad del Gestor únicamente cuando:

* esté justificada por `CU-006`;
* resulte relevante para comprender el recorrido;
* y no represente una responsabilidad interna del Sistema.

No deberán trasladarse a esta partición todas las decisiones simplemente porque el Gestor sea el actor principal.

---

### 8.3. Partición `Sistema`

La partición:

`Sistema`

representará las responsabilidades funcionales necesarias para materializar el objetivo.

Inicialmente comprenderá:

* identificar Alumno y participación de origen;
* identificar Acta de destino;
* determinar la naturaleza funcional de la actuación;
* determinar causa y circunstancias;
* comprobar condiciones y autorización;
* conservar el origen;
* crear el `AlumnoActa` de destino;
* crear `AlumnoActaTraslado`;
* comprobar coherencia entre origen y destino;
* identificar y evaluar antecedentes;
* utilizar Resultados de reconocimientos;
* conservar procedencia;
* evaluar Documentos;
* determinar consecuencias económicas;
* determinar condiciones del destino;
* utilizar Resultado de situación académica;
* comprobar coherencia global;
* determinar efectividad;
* y conservar trazabilidad e histórico funcional.

La utilización de:

`Sistema`

como Activity Partition no deberá interpretarse como creación de un actor UML llamado Sistema.

---

### 8.4. Alumno

No se creará inicialmente una partición:

`Alumno`.

El Alumno constituye el sujeto funcional afectado por el traslado, pero las fuentes vigentes no establecen una interacción externa universal y necesaria del Alumno dentro de `CU-006`.

No deberá crearse una partición únicamente porque:

* sus datos se identifiquen;
* su participación cambie de contexto;
* sus antecedentes se evalúen;
* pueda aportar Documentos;
* o resulte afectado por consecuencias académicas o económicas.

Si una fuente responsable establece posteriormente una actuación directa del Alumno dentro del recorrido, deberá revisarse esta decisión.

---

### 8.5. Usuario

No se utilizará inicialmente una partición:

`Usuario`.

`Usuario`

representa la identidad de acceso cuando corresponda.

`Gestor`

representa el papel funcional bajo el que el actor persigue el traslado.

La autorización efectiva deberá mantenerse diferenciada de ambos conceptos.

No deberá añadirse `Usuario` como partición únicamente para representar:

* autenticación;
* sesión;
* permiso;
* o identidad técnica.

---

### 8.6. AlumnoActa

No deberán crearse particiones:

`AlumnoActa de origen`

ni:

`AlumnoActa de destino`.

Ambos constituyen conceptos del dominio y estados funcionales de participación.

Su existencia deberá representarse mediante:

* actividades;
* decisiones;
* Resultados;
* y Documentation

cuando corresponda.

No constituyen responsabilidades ejecutoras.

---

### 8.7. AlumnoActaTraslado

No deberá utilizarse:

`AlumnoActaTraslado`

como partición.

Representa la relación funcional histórica entre las dos participaciones.

Su creación deberá aparecer mediante una Action conceptual.

No constituye:

* actor;
* servicio;
* responsabilidad;
* participante externo;
* ni proceso autónomo.

---

### 8.8. Acta

No deberán utilizarse:

`Acta de origen`

ni:

`Acta de destino`

como Activity Partitions.

Las Actas constituyen contextos funcionales del traslado.

Deberán aparecer en:

* nombres de actividades;
* guardas;
* Documentation;
* notas cuando corresponda;
* y significado de los Resultados.

No ejecutan acciones por sí mismas dentro de este nivel del modelo.

---

### 8.9. Procesos especializados

No se crearán inicialmente particiones específicas para:

* `PRC-003`;
* `PRC-005`;
* `PRC-007`;
* `PRC-009`;
* `PRC-013`;
* `PRC-015`;
* ni `PRC-017`.

Un proceso documental no constituye automáticamente una responsabilidad UML separada.

Cuando `DA-005` necesite utilizar un Resultado producido por uno de estos procesos deberá representarse la actividad funcional correspondiente dentro de:

`Sistema`

salvo que posteriormente exista una razón suficientemente fuerte para diferenciar otra responsabilidad.

---

### 8.10. Responsabilidad económica

No se creará inicialmente una partición:

`Gestión económica`

ni:

`Responsable contable`.

La eventual existencia de consecuencias económicas no significa que dicho actor participe universalmente en todos los traslados.

El diagrama deberá representar inicialmente:

`Determinar consecuencias económicas`

y:

`Utilizar Resultado económico`

dentro de la responsabilidad del Sistema.

Si posteriormente se demuestra una interacción externa necesaria con un actor económico dentro del propio recorrido, deberá evaluarse entonces una partición específica.

---

### 8.11. Responsabilidad documental

No se creará una partición:

`Documentación`

ni:

`Acreditación`.

El tratamiento de Documentos constituye una responsabilidad funcional condicionada.

Deberá representarse mediante actividades dentro de:

`Sistema`.

No deberán crearse particiones únicamente para reflejar categorías documentales o procesos relacionados.

---

### 8.12. Auditoria

No se utilizará:

`Auditoria`

como Activity Partition.

`Auditoria` constituye una responsabilidad transversal que puede conservar información sobre acciones relevantes.

No ejecuta el objetivo principal del traslado ni sustituye el histórico funcional.

Cuando resulte necesario representarla deberá hacerse mediante una actividad suficientemente justificada, sin convertirla automáticamente en una tercera partición.

---

### 8.13. Normativa

No se utilizará:

`Normativa`

como Activity Partition.

La Normativa condiciona:

* decisiones;
* guardas;
* validez;
* contexto;
* y Resultados.

No constituye una responsabilidad ejecutora dentro del Activity Diagram.

---

### 8.14. Cambio de responsabilidad entre `Gestor` y `Sistema`

El recorrido principal deberá comenzar conceptualmente:

`Gestor`

→ `Solicitar traslado de Alumno entre Actas`

→ flujo hacia:

`Sistema`.

El Sistema asumirá a continuación las comprobaciones y actuaciones funcionales necesarias.

Al final:

`Sistema`

→ proporciona el Resultado funcional

→ `Gestor`

→ `Conocer Resultado del traslado realizado`

o:

→ `Conocer Resultado de traslado no realizado`

según el recorrido alcanzado.

Este cambio de responsabilidad deberá representarse mediante:

`Control Flow`.

No deberá representarse mediante mensajes UML propios de un Sequence Diagram.

---

### 8.15. Ausencia de particiones técnicas

No deberán crearse particiones correspondientes a:

* aplicación;
* frontend;
* backend;
* controlador;
* servicio;
* repositorio;
* base de datos;
* API;
* servidor;
* Laravel;
* Java;
* Android;
* Swing;
* ni cualquier otro componente técnico.

`DA-005` permanece en nivel:

**funcional o conceptual**.

---

### 8.16. Criterio de suficiencia de las particiones

La estructura inicial:

`Gestor | Sistema`

se considerará suficiente mientras permita comprender claramente:

* quién inicia el objetivo;
* qué responsabilidades corresponden al Sistema;
* y cómo vuelve al actor el Resultado funcional.

No se añadirá ninguna partición adicional únicamente para:

* distribuir visualmente el diagrama;
* reducir el número de acciones dentro de Sistema;
* reflejar documentos relacionados;
* representar conceptos del dominio;
* ni anticipar diseño técnico.

La incorporación de una tercera partición requerirá una justificación funcional explícita.

---

## 9. Excepciones e interrupciones

### 9.1. Principio general

`DA-005` deberá representar únicamente aquellas excepciones, interrupciones o terminaciones no satisfactorias que resulten necesarias para comprender el comportamiento definido por las fuentes responsables.

No deberán inventarse recorridos correspondientes a:

* fallos técnicos;
* errores de persistencia;
* indisponibilidad de infraestructura;
* pérdida de conexión;
* excepciones de framework;
* errores de base de datos;
* rollback;
* timeout;
* ni otros comportamientos técnicos

si dichos comportamientos no han sido definidos por las fuentes funcionales vigentes.

La representación deberá distinguir entre:

* condición que impide iniciar o continuar el traslado;
* alternativa válida dentro del traslado;
* utilización condicionada de otro comportamiento funcional;
* Resultado no satisfactorio;
* y terminación satisfactoria.

---

### 9.2. Contexto insuficiente

Cuando no pueda determinarse suficientemente:

* el Alumno;
* el `AlumnoActa` de origen;
* el Acta de origen;
* el Acta de destino;
* o cualquier otro elemento imprescindible para evaluar la solicitud,

el recorrido no deberá continuar hacia la creación de la participación de destino.

Deberá alcanzarse conceptualmente:

`Traslado no realizado`.

No deberá crearse una excepción técnica específica para cada posible dato ausente.

---

### 9.3. Origen y destino coincidentes

Cuando:

`Acta de origen = Acta de destino`

la actuación no constituye un traslado entre Actas.

El recorrido deberá finalizar sin:

* modificar el `AlumnoActa` de origen;
* crear artificialmente otro `AlumnoActa`;
* crear `AlumnoActaTraslado`;
* ni representar un traslado efectivo.

Esta situación deberá tratarse como terminación funcional del recorrido de `DA-005`, no como fallo técnico.

---

### 9.4. Actuación que no constituye traslado

Cuando la actuación solicitada no corresponda funcionalmente a:

`traslado entre Actas`

deberá abandonarse el recorrido propio de `DA-005`.

No deberá inferirse automáticamente qué otro comportamiento debe ejecutarse.

Solo cuando las fuentes permitan identificar suficientemente otro ámbito funcional podrá expresarse dicha frontera.

---

### 9.5. Cambio de titulación

Cuando la actuación corresponda realmente a:

`cambio de titulación`

no deberá continuar como traslado ordinario.

El recorrido deberá finalizar dentro de `DA-005` indicando conceptualmente la necesidad de utilizar:

`PRC-009 — Gestionar un cambio de titulación`.

No deberá utilizarse:

`AlumnoActaTraslado`

para representar artificialmente una actuación cuyo significado funcional sea distinto.

---

### 9.6. Condiciones no satisfechas

Cuando las condiciones aplicables no permitan realizar el traslado, el recorrido deberá finalizar como:

`Traslado no realizado`.

Podrán encontrarse entre dichas condiciones, cuando correspondan:

* Normativa;
* Estado de las Actas;
* Fechas;
* condiciones académicas;
* condiciones administrativas;
* compatibilidad funcional;
* y demás restricciones justificadas.

El diagrama no deberá crear una rama independiente para cada regla cuando todas produzcan el mismo efecto funcional.

---

### 9.7. Autorización insuficiente

Cuando la actuación requiera autorización efectiva y esta no permita continuar, el traslado no deberá materializarse.

La representación deberá mantener diferenciados:

`Gestor`

→ actor funcional;

`Usuario`

→ identidad cuando corresponda;

`autorización efectiva`

→ condición para realizar una actuación concreta.

No deberá representarse la falta de autorización como inexistencia del actor.

---

### 9.8. Antecedente no válido

Cuando un antecedente potencialmente aprovechable no continúe siendo válido:

* deberá permanecer como hecho histórico del origen;
* no deberá producir automáticamente efecto en destino;
* y no deberá invalidar por sí solo todo el traslado salvo que una condición responsable lo exija.

El recorrido podrá continuar con:

* otros antecedentes;
* otras condiciones;
* o el propio traslado

cuando resulte funcionalmente posible.

---

### 9.9. Antecedente no aplicable

Cuando un antecedente válido no resulte aplicable al contexto de destino:

* no deberá utilizarse en destino;
* no deberá eliminarse del origen;
* y no deberá convertirse artificialmente en reconocimiento.

La falta de aplicabilidad de un antecedente no constituye por sí misma una excepción global del traslado.

---

### 9.10. Reconocimiento no favorable

Cuando un antecedente requiera reconocimiento y el Resultado obtenido no permita utilizarlo:

* no deberá producirse el efecto académico correspondiente en destino;
* deberá conservarse la procedencia y el Resultado cuando corresponda;
* y deberá continuarse el recorrido si el traslado sigue siendo funcionalmente posible.

No deberá interpretarse:

`reconocimiento no favorable`

como:

`traslado necesariamente no realizado`

salvo que la condición reconocida resulte imprescindible conforme a las fuentes responsables.

---

### 9.11. Documento no válido o insuficiente

Cuando un Documento relacionado con el origen:

* no continúe vigente;
* no resulte aplicable;
* no sea suficiente;
* no corresponda a la misma finalidad;
* o no permita acreditar una condición del destino,

no deberá utilizarse automáticamente.

Cuando proceda deberá utilizarse la responsabilidad especializada de acreditación o validación documental.

El documento no deberá modificarse silenciosamente para hacerlo válido en el nuevo contexto.

---

### 9.12. Ausencia de consecuencias económicas

La ausencia de consecuencias económicas constituye un recorrido válido.

No deberá representarse como:

* excepción;
* error;
* incidencia;
* ni Resultado negativo.

El traslado podrá continuar sin generar nuevos hechos económicos cuando así corresponda.

---

### 9.13. Consecuencia económica condicionada

Cuando exista una consecuencia económica, `DA-005` deberá representar únicamente la necesidad de obtener o utilizar el Resultado funcional correspondiente.

No deberá convertir en excepción del traslado:

* la mera existencia de una diferencia económica;
* una compensación;
* una devolución;
* un ajuste;
* o una nueva obligación

cuando dichos efectos formen parte de un recorrido funcional válido.

---

### 9.14. Situación académica no favorable

La situación académica determinada para el `AlumnoActa` de destino no deberá confundirse con la efectividad del traslado.

Un traslado efectivo podrá producir un nuevo contexto en el que el Alumno todavía:

* tenga requisitos pendientes;
* deba realizar actividades;
* necesite acreditaciones;
* o no se encuentre todavía en situación de obtener el Titulo.

Por tanto:

`situación académica no favorable`

no equivale automáticamente a:

`traslado no realizado`.

---

### 9.15. Incoherencia global

Después de haberse determinado:

`[realizado]`

el recorrido deberá someterse todavía a:

`Comprobar coherencia global del traslado`

→

`¿Traslado globalmente coherente?`.

Si el Resultado es:

`[no coherente]`

el proceso no deberá considerarse correctamente concluido como traslado válido y trazable.

La rama deberá conducir hacia:

`Traslado no realizado`.

Esta circunstancia no deberá resolverse mediante:

* modificación retroactiva del `AlumnoActa` de origen;
* eliminación de hechos históricos;
* reconocimiento implícito;
* copia indiscriminada;
* modificación artificial de antecedentes;
* ni alteración de las condiciones funcionales aplicables.

La determinación previa:

`[realizado]`

no elimina la necesidad de esta comprobación global antes de considerar concluido correctamente el recorrido.

---

### 9.16. Traslado no realizado

Los recorridos cuyo Resultado dentro de `DA-005` sea:

`Traslado no realizado`

convergen mediante el Merge funcional correspondiente.

Entre ellos se encuentran actualmente:

* `[contexto insuficiente]`;
* `[misma Acta]`;
* `[cambio de titulación]`;
* `[otra actuación]`;
* `[no puede continuar]`;
* `[incoherencia]`;
* `[no permite continuar]` del tratamiento documental;
* `[no realizado]` de la efectividad;
* `[no coherente]` de la comprobación global.

Después de la convergencia se representa:

`Conservar situación funcional de traslado no realizado`

→

`Determinar Resultado de traslado no realizado`

→

`Conocer Resultado de traslado no realizado`.

Este recorrido conserva, cuando corresponda:

* la causa funcional relevante;
* las actuaciones realizadas;
* el Resultado alcanzado;
* y la integridad histórica del origen.

La Action:

`Conservar situación funcional de traslado no realizado`

no obliga por sí misma a crear un registro técnico específico.

Tampoco implica:

* rollback;
* compensación técnica;
* eliminación;
* restauración;
* ni reversión de persistencia.

---

### 9.17. Conservación del origen ante terminación no satisfactoria

Todos los recorridos que terminen como:

`Traslado no realizado`

deberán respetar la invariante:

`AlumnoActa de origen permanece conservado`.

No deberá existir ningún recorrido que:

* cambie el Acta del `AlumnoActa` de origen;
* elimine la participación de origen;
* sustituya el origen por la participación de destino;
* reutilice el mismo `AlumnoActa` como destino;
* ni destruya su significado histórico.

Esta invariante deberá mantenerse incluso cuando antes de determinar el Resultado final se hayan realizado actuaciones preparatorias como:

* creación conceptual de la participación de destino;
* creación de `AlumnoActaTraslado`;
* evaluación de antecedentes;
* tratamiento documental;
* tratamiento económico;
* determinación académica;
* o determinación inicial de efectividad.

La existencia de actuaciones preparatorias no autoriza a reinterpretar retrospectivamente el origen.

---

### 9.18. Ausencia de excepción técnica genérica

La representación vigente no incorpora una rama:

`Fallo técnico`

ni:

`Error del Sistema`.

Tampoco incorpora:

* recuperación técnica;
* reintento automático;
* temporizador;
* rollback;
* compensación;
* ni Resultado técnico intermedio.

Las fuentes responsables utilizadas para `DA-005` no justifican actualmente dichos recorridos como comportamiento funcional propio del traslado.

Si posteriormente una fuente responsable define:

* incidencia funcional;
* estado indeterminado;
* recuperación funcional;
* compensación funcional;
* o Resultado específico adicional,

deberá revisarse primero dicha fuente antes de modificar `DA-005`.

---

## 10. Decisiones de modelado

### 10.1. Unidad principal del diagrama

`DA-005` representa una única unidad conceptual:

**traslado de un Alumno entre Actas**.

La representación material se mantiene en un único:

`Activity Diagram`.

Aunque el comportamiento contiene numerosas decisiones, conserva un recorrido nuclear suficientemente cohesionado:

`solicitud`

→ `evaluación del contexto`

→ `condiciones y autorización`

→ `conservación del origen`

→ `creación del destino`

→ `creación de AlumnoActaTraslado`

→ `antecedentes y consecuencias`

→ `condiciones del destino`

→ `efectividad`

→ `coherencia global`

→ `trazabilidad`

→ `Resultado`.

La construcción material ha demostrado que esta unidad puede mantenerse con legibilidad suficiente sin dividir el comportamiento en varios Activity Diagrams.

---

### 10.2. Dos particiones

La representación utiliza:

`Gestor | Sistema`.

`Gestor`

representa al actor funcional principal.

`Sistema`

contiene las responsabilidades funcionales internas necesarias para materializar el recorrido.

No se han creado particiones adicionales porque:

* no existe otro actor externo universalmente necesario;
* Alumno constituye sujeto funcional y no actor participante universal del recorrido;
* los conceptos de dominio no constituyen responsables de actividad;
* los procesos especializados se representan únicamente mediante el Resultado necesario;
* y subdividir el Sistema en responsabilidades técnicas anticiparía un diseño no definido por las fuentes.

---

### 10.3. Alumno como sujeto y no como partición

El Alumno aparece en el significado de múltiples Actions y decisiones.

No se representa como:

`Activity Partition`.

Dentro de `CU-006` no se identifica una actuación externa universal del Alumno necesaria para ejecutar el traslado.

El Alumno permanece como:

* sujeto funcional afectado;
* identidad común de las participaciones de origen y destino;
* y elemento esencial de coherencia del traslado.

Esta decisión permanece coordinada con:

`CU-006`.

---

### 10.4. Representación explícita de conservación del origen

La representación utiliza una Action propia:

`Conservar AlumnoActa de origen`.

Aunque la conservación del origen constituye una invariante conceptual, se mantiene visible gráficamente debido a su importancia nuclear.

Su presencia impide interpretar erróneamente:

`traslado`

como:

`cambiar el Acta del AlumnoActa existente`.

La Action expresa que la participación de origen continúa conservando su significado histórico.

---

### 10.5. Representación explícita de la nueva participación

La representación utiliza una Action diferenciada:

`Crear nuevo AlumnoActa de destino`.

No se combina con:

`Crear AlumnoActaTraslado`.

Ambas representan hechos conceptualmente distintos:

1. creación de una nueva participación en el Acta de destino;
2. establecimiento de la relación histórica entre las participaciones de origen y destino.

La nueva participación corresponde al mismo Alumno.

No constituye transformación del origen.

---

### 10.6. Representación explícita de `AlumnoActaTraslado`

La representación utiliza:

`Crear AlumnoActaTraslado`

como Action propia.

Su presencia hace visible el elemento nuclear de trazabilidad entre:

* participación de origen;
* participación de destino.

`AlumnoActaTraslado` no equivale a:

* reconocimiento;
* copia de antecedentes;
* cambio de titulación;
* Auditoria;
* ni sustitución del origen.

La Action no deberá sustituirse únicamente por una nota o descripción textual.

---

### 10.7. Tratamiento de antecedentes mediante ciclo conceptual detallado

La construcción material utiliza un ciclo detallado de antecedentes.

La estructura permite representar:

`Seleccionar antecedente pendiente`

→

`Comprobar validez del antecedente`

→

`¿Antecedente válido?`

→

`Comprobar aplicabilidad al destino`

→

`¿Antecedente aplicable al destino?`

→

`¿Requiere reconocimiento?`

→, cuando corresponda,

`Obtener Resultado del reconocimiento`

→

`¿Reconocimiento permite utilizar el antecedente?`

→, cuando proceda,

`Conservar efecto y procedencia del antecedente`

→

`¿Quedan antecedentes por evaluar?`.

Se utiliza además un Merge previo a:

`Seleccionar antecedente pendiente`

para recibir:

* la entrada inicial `[existen antecedentes]`;
* el retorno `[quedan antecedentes]`.

La alternativa de condensar el ciclo contemplada durante la planificación no ha sido utilizada.

La representación mantiene explícitamente:

* validez;
* aplicabilidad;
* reconocimiento;
* utilización;
* procedencia;
* cierre individual;
* repetición;
* y cierre del conjunto.

---

### 10.8. Reconocimiento como responsabilidad especializada

`DA-005` no desarrolla internamente:

`PRC-005 — Reconocer antecedentes académicos`.

Cuando resulta necesario utiliza:

`Obtener Resultado del reconocimiento`.

Esta Action representa únicamente:

* utilización de la responsabilidad especializada;
* obtención de su Resultado;
* y continuación del recorrido según dicho Resultado.

No se utiliza una partición específica para `PRC-005`.

---

### 10.9. Tratamiento documental como responsabilidad especializada

`DA-005` no desarrolla internamente:

`PRC-013 — Acreditar un requisito mediante evidencia`

ni otros procesos documentales relacionados.

La representación utiliza:

`¿Requiere tratamiento documental adicional?`

y, cuando corresponde:

`Obtener Resultado documental aplicable`

→

`¿Resultado documental permite continuar?`.

Esta estructura permite distinguir entre:

* ausencia de necesidad documental adicional;
* tratamiento documental realizado y suficiente para continuar;
* tratamiento documental cuyo Resultado no satisface una condición necesaria.

El Documento procedente del origen no se considera automáticamente:

* vigente;
* válido;
* suficiente;
* aplicable;
* ni reconocido en destino.

---

### 10.10. Situación académica como Resultado especializado

`DA-005` no desarrolla internamente:

`PRC-007 — Determinar la situación académica de un AlumnoActa`.

Cuando corresponde utiliza:

`Obtener Resultado de situación académica del destino`.

La situación académica deberá determinarse conforme al:

`AlumnoActa de destino`.

No deberá copiarse automáticamente desde el origen.

La situación académica obtenida permanece diferenciada de:

* efectividad del traslado;
* Resultado del traslado;
* obtención de Titulo;
* y satisfacción automática de requisitos.

---

### 10.11. Consecuencias económicas

`DA-005` no desarrolla internamente toda la gestión económica.

La representación utiliza:

`¿Existen consecuencias económicas?`

y, cuando corresponde:

`Obtener Resultado económico aplicable`.

La rama:

`[sin consecuencias económicas]`

constituye un recorrido ordinario válido.

Las consecuencias económicas nuevas permanecen diferenciadas de:

* Pago histórico del origen;
* obligaciones anteriores;
* y demás hechos económicos correspondientes al `AlumnoActa` de origen.

---

### 10.12. Ausencia de concurrencia

La representación no utiliza:

* `Fork Node`;
* `Join Node`.

Los tratamientos condicionados se representan mediante:

* Decision Nodes;
* Merge Nodes;
* Actions;
* guardas;
* Control Flows.

Aunque determinadas responsabilidades pudieran técnicamente ejecutarse de forma independiente, las fuentes no establecen concurrencia funcional necesaria.

El orden gráfico expresa:

**orden lógico de comprensión**

y no:

**planificación técnica de ejecución**.

---

### 10.13. Finales funcionales diferenciados

La representación utiliza dos Resultados principales:

`Traslado realizado`

y:

`Traslado no realizado`.

Cada uno dispone de:

* Action de determinación de Resultado en `Sistema`;
* Action diferenciada para que el `Gestor` conozca el Resultado;
* y `Activity Final` propio.

Por tanto, se utilizan:

`Conocer Resultado del traslado realizado`

→

F01 — `Traslado realizado`

y:

`Conocer Resultado de traslado no realizado`

→

F02 — `Traslado no realizado`.

No existe un final común.

No existe:

`Traslado indeterminado`.

---

### 10.14. Merge Nodes

La representación utiliza `Merge Node` únicamente para converger alternativas mutuamente excluyentes que vuelven a compartir recorrido.

Se utilizan para:

* entrada y retorno al ciclo de antecedentes;
* cierre individual de un antecedente;
* cierre del conjunto de antecedentes;
* tratamiento documental;
* tratamiento económico;
* situación académica del destino;
* y recorridos cuyo Resultado dentro de `DA-005` es `Traslado no realizado`.

No se utiliza:

`M07 — Resultado del traslado determinado`.

Los Resultados realizado y no realizado permanecen separados hasta sus finales.

Ningún Merge representa sincronización.

---

### 10.15. Decision Nodes

Cada `Decision Node` responde a una pregunta funcional identificable.

Las guardas se sitúan sobre sus:

`Control Flow`.

No se utilizan guardas técnicas como:

* `[true]`;
* `[false]`;
* `[OK]`;
* `[error]`.

La representación utiliza guardas funcionales como:

* `[contexto suficiente]`;
* `[contexto insuficiente]`;
* `[Actas diferentes]`;
* `[misma Acta]`;
* `[traslado entre Actas]`;
* `[cambio de titulación]`;
* `[otra actuación]`;
* `[puede continuar]`;
* `[no puede continuar]`;
* `[coherencia correcta]`;
* `[incoherencia]`;
* `[antecedente válido]`;
* `[antecedente no válido]`;
* `[antecedente aplicable]`;
* `[antecedente no aplicable]`;
* `[requiere reconocimiento]`;
* `[no requiere reconocimiento]`;
* `[permite utilización]`;
* `[no permite utilización]`;
* `[requiere tratamiento documental]`;
* `[no requiere tratamiento documental]`;
* `[permite continuar]`;
* `[no permite continuar]`;
* `[con consecuencias económicas]`;
* `[sin consecuencias económicas]`;
* `[debe determinarse]`;
* `[no resulta necesario]`;
* `[realizado]`;
* `[no realizado]`;
* `[coherente]`;
* `[no coherente]`.

---

### 10.16. Object Nodes

La representación no utiliza `Object Node` para:

* Alumno;
* Acta;
* AlumnoActa;
* AlumnoActaTraslado;
* Documento;
* Resultado;
* ni otros conceptos del dominio.

Los conceptos necesarios se expresan mediante:

* Actions;
* Documentation;
* Decision Nodes;
* guardas;
* particiones;
* Merge Nodes;
* Control Flows;
* y nota UML.

La ausencia de Object Nodes evita duplicar innecesariamente el modelo conceptual dentro del Activity Diagram.

---

### 10.17. Nota UML

La representación utiliza una única nota funcional relevante:

`El traslado conserva el AlumnoActa de origen, crea un nuevo AlumnoActa de destino y relaciona ambas participaciones mediante AlumnoActaTraslado. No modifica retroactivamente la participación de origen.`

La nota complementa el núcleo estructural formado por:

* `Conservar AlumnoActa de origen`;
* `Crear nuevo AlumnoActa de destino`;
* `Crear AlumnoActaTraslado`.

No sustituye ninguna de estas Actions.

Tampoco constituye una nueva regla de negocio.

---

### 10.18. Resultado informado al actor

La representación utiliza dos Actions diferenciadas en la partición:

`Gestor`.

Para el Resultado realizado:

`Conocer Resultado del traslado realizado`.

Para el Resultado no realizado:

`Conocer Resultado de traslado no realizado`.

Estas Actions representan la recepción funcional del Resultado dentro de la interacción ordinaria actor–Sistema.

No se modelan como:

* `Notificacion`;
* mensaje de Sequence Diagram;
* correo;
* SMS;
* canal;
* comunicación independiente;
* ni proceso `PRC-014`.

---

### 10.19. Traslados sucesivos

`DA-005` representa una instancia funcional de traslado.

No despliega un ciclo externo para representar:

`traslado 1 → traslado 2 → traslado 3`.

La posibilidad de traslados sucesivos pertenece al significado funcional del modelo y a su trazabilidad histórica.

Cada ejecución de `DA-005` representa un traslado individual.

La cadena histórica de traslados deberá poder reconstruirse mediante las relaciones funcionales correspondientes.

---

### 10.20. Criterio de legibilidad

La construcción material ha comprobado especialmente:

* número de Decision Nodes;
* longitud vertical;
* cruces de Control Flow;
* retorno del ciclo de antecedentes;
* densidad de guardas;
* separación entre `Gestor` y `Sistema`;
* proximidad de cada Merge a los recorridos que converge;
* corredor lateral de `Traslado no realizado`;
* separación de los dos Resultados finales;
* y orden funcional entre efectividad y coherencia global.

La longitud del diagrama se considera aceptable para el nivel de detalle funcional representado.

La legibilidad no se ha obtenido mediante:

* eliminación de decisiones necesarias;
* reducción artificial del significado;
* concurrencia no justificada;
* ni simplificación del ciclo de antecedentes que ocultara distinciones funcionales.

---

## 11. Correspondencia con la materialización UML

### 11.1. Nombre del diagrama

El Activity Diagram se encuentra creado con el nombre:

`DA-005 — Trasladar un Alumno entre Actas`.

La inclusión del identificador:

`DA-005`

mantiene la correspondencia inequívoca entre:

* documento Markdown;
* representación UML;
* y artefactos de contraste derivados.

No se utiliza únicamente:

`Trasladar un Alumno entre Actas`.

---

### 11.2. Tipo

La representación UML utiliza:

`Activity Diagram`.

No se ha modelado como:

* BPMN;
* State Machine Diagram;
* Sequence Diagram;
* Use Case Diagram;
* ni diagrama técnico equivalente.

La elección corresponde al objetivo de representar:

* actividades;
* decisiones;
* alternativas;
* convergencias;
* responsabilidades;
* y Resultados funcionales.

---

### 11.3. Nivel

La representación se mantiene en nivel:

**funcional o conceptual**.

No incorpora diseño de implementación.

Por tanto, no aparecen como elementos responsables del recorrido:

* controladores;
* servicios;
* repositorios;
* componentes técnicos;
* tablas;
* endpoints;
* frameworks;
* ni mecanismos concretos de persistencia.

La creación representada de:

* `AlumnoActa de destino`;
* `AlumnoActaTraslado`

deberá seguir interpretándose conceptualmente.

---

### 11.4. Particiones

La representación utiliza dos:

`Activity Partition`.

Su disposición material es:

`Gestor | Sistema`.

`Gestor`

se sitúa a la izquierda.

`Sistema`

se sitúa a la derecha.

La partición `Gestor` mantiene menor anchura porque contiene únicamente las intervenciones funcionales externas necesarias.

La partición `Sistema` ocupa la mayor parte del espacio debido a la complejidad del recorrido funcional.

La disposición se encuentra normalizada en §15.

---

### 11.5. Elementos UML utilizados

La representación material utiliza principalmente:

* `Initial Node`;
* `Action`;
* `Decision Node`;
* `Merge Node`;
* `Control Flow`;
* `Activity Final`;
* `Activity Partition`;
* y `Note`.

No utiliza:

* `Fork Node`;
* `Join Node`;
* `Object Node`;
* `Central Buffer Node`;
* `Data Store Node`;
* `Send Signal Action`;
* `Accept Event Action`;
* ni elementos técnicos adicionales.

La ausencia de estos elementos responde a las decisiones de modelado documentadas y no a una omisión de construcción.

---

### 11.6. Documentation de los elementos

Los elementos significativos de la representación disponen de:

`Documentation`

introducida en Visual Paradigm 17.

§16 conserva la especificación reproducible de los elementos relevantes, incluyendo según corresponda:

* tipo UML;
* Name;
* partición;
* Documentation;
* conexiones;
* guardas;
* significado;
* y observaciones necesarias.

La Documentation forma parte de la representación revisada.

No deberá eliminarse ni sustituirse por explicaciones externas al modelo.

---

### 11.7. Guardas y Control Flows

Las guardas se encuentran asociadas a los:

`Control Flow`

de salida de los Decision Nodes correspondientes.

La representación utiliza guardas funcionales y evita formulaciones técnicas genéricas.

La interpretación de cada recorrido deberá poder obtenerse conjuntamente mediante:

* Action precedente;
* pregunta del Decision Node;
* guarda;
* elemento de destino;
* y Documentation cuando resulte necesaria.

No deberá añadirse Documentation redundante a un Control Flow cuando su significado resulte ya inequívoco.

---

### 11.8. `Gestor` y `Sistema`

La partición:

`Gestor`

representa la responsabilidad correspondiente al actor funcional principal del caso de uso.

La utilización de esta partición deberá permanecer coordinada con el actor:

`Gestor`

identificado en:

`CU-006`.

La partición:

`Sistema`

representa la responsabilidad funcional interna del Sistema.

No implica la creación de:

* clase `Sistema`;
* componente `Sistema`;
* actor `Sistema`;
* servicio `Sistema`;
* ni ningún elemento técnico equivalente.

Las particiones son elementos de organización funcional del Activity Diagram.

---

### 11.9. Trazabilidad con el documento

El Activity Diagram y `DA-005` deberán permanecer coordinados.

Durante la construcción y revisión se aplicó el principio según el cual, si una representación:

* introducía una Action no respaldada;
* incorporaba una decisión no sustentada;
* utilizaba una guarda contradictoria;
* necesitaba comportamiento no documentado;
* o revelaba una ambigüedad funcional,

debía contrastarse primero con la fuente responsable.

Las correcciones derivadas de la construcción material han sido trasladadas a la documentación.

Visual Paradigm 17 no constituye una fuente funcional independiente.

---

### 11.10. XMI

La representación construida ha sido exportada mediante:

`XMI`.

El XMI se ha utilizado para contrastar:

* elementos;
* nombres;
* tipos UML;
* Decision Nodes;
* Merge Nodes;
* guardas;
* Control Flows;
* particiones;
* Documentation;
* finales;
* y estructura general.

El contraste XMI ha permitido detectar y corregir diferencias materiales durante la construcción.

El XMI no sustituye:

* revisión visual;
* interpretación funcional;
* ni contraste con las fuentes responsables.

La correspondencia deberá mantenerse conforme a la cadena:

`DA-005 — fuente canónica`

→ `Visual Paradigm 17 — materialización`

→ `XMI — evidencia estructural`.

---

### 11.11. Evidencia de construcción y revisión material

La representación vigente fue construida progresivamente por bloques y revisada de forma incremental. Ese trabajo permitió comprobar especialmente el ciclo de antecedentes, las convergencias, los tratamientos condicionados, el corredor de `Traslado no realizado`, el orden `efectividad → coherencia global → trazabilidad → Resultado` y la separación de los Resultados finales.

El orden concreto de creación, los bloques de construcción, las comprobaciones locales, la distribución gráfica y el contraste XMI se conservan en `DA-005-Implementacion-Visual-Paradigm.md`. Constituyen procedimiento y evidencia de materialización, no definición funcional o UML independiente.

La representación resultante permanece subordinada a esta fuente canónica y a sus fuentes responsables.

## 12. Correspondencia con el modelo

### 12.1. Principio general

Los conceptos utilizados por `DA-005` mantienen el significado establecido por las fuentes responsables del dominio.

El Activity Diagram:

* representa comportamiento;
* utiliza conceptos del modelo;
* conserva sus invariantes;
* y muestra relaciones funcionalmente relevantes

sin redefinir el modelo conceptual.

La representación UML no constituye una nueva fuente conceptual.

---

### 12.2. Alumno

`Alumno`

representa la persona que participa académicamente en una o varias Actas mediante las correspondientes participaciones.

En `DA-005` se mantiene como:

**sujeto funcional del traslado**.

No constituye una:

`Activity Partition`.

No se interpreta automáticamente como actor UML del diagrama.

El mismo Alumno deberá ser común a:

* participación de origen;
* participación de destino.

---

### 12.3. Acta

`Acta`

representa el contexto académico en el que se produce una participación.

`DA-005` distingue:

`Acta de origen`

y:

`Acta de destino`.

Ambas son diferentes.

Si origen y destino corresponden a la misma Acta, la actuación no constituye el traslado entre Actas representado por este diagrama.

---

### 12.4. AlumnoActa

`AlumnoActa`

representa una participación concreta de un Alumno en un Acta.

`DA-005` mantiene diferenciados:

`AlumnoActa de origen`

y:

`AlumnoActa de destino`.

Son dos participaciones funcionalmente distintas.

Ambas corresponden al mismo Alumno.

El traslado no se representa modificando la referencia al Acta del:

`AlumnoActa de origen`.

---

### 12.5. AlumnoActa de origen

El:

`AlumnoActa de origen`

constituye la participación histórica desde la que parte el traslado.

Permanece:

* conservado;
* interpretable;
* relacionado con sus hechos históricos;
* vinculado a su Acta original;
* y diferenciado del destino.

Su conservación constituye una invariante transversal de:

`DA-005`.

La Action:

`Conservar AlumnoActa de origen`

hace visible esta condición dentro del recorrido.

---

### 12.6. AlumnoActa de destino

El:

`AlumnoActa de destino`

constituye una nueva participación.

Debe:

* corresponder al mismo Alumno;
* pertenecer al Acta de destino;
* disponer de contexto propio;
* recibir únicamente los efectos funcionalmente válidos;
* y permitir determinar su propia situación académica conforme a las condiciones aplicables.

No constituye:

* transformación del origen;
* reutilización del mismo `AlumnoActa`;
* ni copia completa de la participación histórica.

---

### 12.7. AlumnoActaTraslado

`AlumnoActaTraslado`

representa la relación histórica explícita entre:

* participación de origen;
* participación de destino.

La relación permite identificar ambos extremos.

Cuando corresponda podrá conservar además circunstancias funcionales como:

* motivo;
* Fechas;
* Estado;
* reconocimientos;
* Documento;
* y demás información justificada por las fuentes responsables.

`AlumnoActaTraslado`

no equivale a:

* reconocimiento;
* Auditoria;
* cambio de titulación;
* copia de la participación;
* ni modificación del origen.

Su creación se encuentra representada explícitamente mediante:

`Crear AlumnoActaTraslado`.

---

### 12.8. Mismo Alumno

Origen y destino corresponden al:

**mismo Alumno**.

Esta condición se mantiene durante todo el recorrido.

`AlumnoActaTraslado`

no deberá utilizarse para relacionar participaciones correspondientes a personas diferentes.

La identidad del Alumno forma parte de las comprobaciones de coherencia del traslado.

---

### 12.9. Actas diferentes

Origen y destino corresponden a:

**Actas diferentes**.

Una actuación dentro de la misma Acta no deberá representarse mediante el traslado definido en:

`DA-005`.

La representación material comprueba expresamente esta condición mediante:

`¿Origen y destino corresponden a Actas diferentes?`.

---

### 12.10. Antecedente

Un antecedente representa un hecho previo del Alumno que puede resultar relevante en un contexto posterior.

La mera existencia de un antecedente no implica:

* validez;
* aplicabilidad;
* reconocimiento;
* utilización;
* ni producción automática de efecto.

`DA-005` conserva explícitamente estas distinciones mediante el ciclo de antecedentes.

El aprovechamiento de un antecedente deberá conservar:

* significado;
* procedencia;
* y efecto realmente producido en destino.

---

### 12.11. Reconocimiento

El reconocimiento constituye un hecho funcional diferente del traslado.

`AlumnoActaTraslado`

no sustituye al reconocimiento.

Cuando un antecedente necesite reconocimiento se utiliza el Resultado del comportamiento funcional responsable.

La representación mantiene diferenciados:

* traslado;
* antecedente;
* reconocimiento;
* y efecto del antecedente en destino.

La procedencia deberá conservarse cuando el antecedente produzca efecto.

---

### 12.12. Practica

Una Practica realizada anteriormente puede constituir un antecedente.

Su eventual aprovechamiento no significa:

`nueva realización de la Practica`.

Cuando pueda producir efecto en destino deberán conservarse las condiciones funcionales y la trazabilidad exigidas por las fuentes responsables.

La representación no convierte una Practica histórica en una nueva Practica únicamente como consecuencia del traslado.

---

### 12.13. Resultado

Un Resultado histórico del origen no se convierte automáticamente en:

`Resultado obtenido en destino`.

Puede constituir un antecedente cuando las reglas aplicables permitan considerarlo.

Su eventual utilización deberá conservar:

* significado;
* procedencia;
* validez;
* aplicabilidad;
* reconocimiento cuando corresponda;
* y efecto realmente producido.

Debe mantenerse diferenciada la noción de:

`Resultado histórico`

respecto de:

`Resultado funcional del traslado`.

---

### 12.14. Requisito y Prerrequisito

Un requisito o Prerrequisito satisfecho en origen no se considera automáticamente satisfecho en destino.

Su posible aprovechamiento depende, según corresponda, de:

* validez;
* aplicabilidad;
* Normativa;
* contexto;
* reconocimiento;
* Documento;
* y evidencia.

`DA-005` no representa herencia automática de condiciones satisfechas.

---

### 12.15. Documento

Un Documento relacionado con el origen conserva su contexto histórico.

Su existencia no implica automáticamente que sea:

* válido;
* vigente;
* suficiente;
* aplicable;
* ni adecuado para una finalidad del destino.

Cuando resulte necesario se utiliza el tratamiento documental responsable.

La representación distingue:

`¿Requiere tratamiento documental adicional?`

y, cuando corresponde:

`¿Resultado documental permite continuar?`.

Cuando un Documento se utilice en destino deberá mantenerse trazabilidad suficiente respecto de:

* finalidad;
* vigencia;
* condición acreditada;
* evidencia;
* y procedencia.

---

### 12.16. Fecha

Los hechos temporales funcionales se representan mediante:

`Fecha`

conforme al modelo vigente.

El Activity Diagram no sustituye este concepto por:

* timestamp técnico;
* fecha de base de datos;
* ni mecanismo de persistencia.

Las diferentes Fechas asociadas al traslado pueden corresponder a hechos funcionales distintos.

No deberán fusionarse únicamente por simplificación gráfica.

---

### 12.17. Estado

Cuando el traslado utilice:

`Estado`

su significado deberá proceder de las fuentes responsables.

`DA-005` no introduce un catálogo nuevo de estados.

Expresiones gráficas como:

* realizado;
* no realizado;
* válido;
* no válido;
* aplicable;
* no aplicable;
* coherente;
* no coherente

constituyen, según el elemento donde aparezcan:

* Resultados;
* guardas;
* o condiciones funcionales.

No se interpretan automáticamente como valores persistentes de:

`Estado`.

---

### 12.18. Normativa

La Normativa aplicable puede condicionar:

* posibilidad del traslado;
* utilización de antecedentes;
* reconocimiento;
* requisitos;
* Prerrequisitos;
* Documentos;
* situación académica;
* y consecuencias funcionales.

El contexto normativo histórico relevante deberá permanecer interpretable posteriormente.

La transferencia a un nuevo Acta no implica trasladar automáticamente el contexto normativo del origen.

---

### 12.19. Consecuencias económicas

Los hechos económicos del origen permanecen asociados a su contexto histórico.

Cuando el traslado genera una nueva consecuencia económica, esta deberá tratarse mediante los conceptos y responsabilidades económicas correspondientes.

No deberán modificarse retroactivamente:

* Pago;
* `ObligacionEconomica`;
* `ApunteContable`;
* ni otros hechos económicos históricos

para simular el nuevo contexto.

La ausencia de consecuencias económicas constituye un recorrido funcional válido.

---

### 12.20. Situación académica

La situación académica del origen pertenece al contexto de origen.

La situación académica del destino se determina nuevamente cuando corresponde.

Por tanto:

`situación académica de origen`

no equivale a:

`situación académica de destino`.

La situación académica del destino tampoco equivale automáticamente a:

* efectividad del traslado;
* Resultado realizado;
* obtención de Titulo;
* ni satisfacción completa de requisitos.

---

### 12.21. Auditoria

`Auditoria`

puede conservar evidencia de actuaciones relevantes.

No sustituye:

* `AlumnoActaTraslado`;
* Fecha;
* Estado;
* motivo;
* Documento;
* reconocimientos;
* antecedentes;
* consecuencias;
* Resultados;
* ni demás hechos necesarios para reconstruir funcionalmente el traslado.

El histórico funcional del traslado deberá ser interpretable independientemente de la Auditoria.

---

### 12.22. Gestor y Usuario

`Gestor`

representa el actor funcional que persigue el objetivo del traslado.

`Usuario`

representa la identidad de acceso cuando corresponda.

Ambos conceptos permanecen diferenciados.

La existencia de un Usuario autenticado no implica por sí sola:

* condición de Gestor;
* autorización suficiente;
* ni capacidad funcional para ejecutar cualquier traslado.

La autorización efectiva constituye una condición funcional diferenciada.

---

### 12.23. Correspondencia material actual

La correspondencia material actualmente utilizada puede seguirse entre:

`CU-006`

→ objetivo, actor, recorridos y Resultados;

`PRC-008`

→ proceso funcional amplio y orden funcional;

`RF-ALU-002` y demás RF aplicables

→ capacidades funcionales;

`RN-ALU-004`, `RN-ALU-005` y demás RN aplicables

→ condiciones y restricciones;

`DOM-001 / DOM-002 / DOM-003`

→ significado conceptual, invariantes y relaciones del dominio;

`DA-005`

→ documentación responsable de la representación de actividad;

`Visual Paradigm 17`

→ representación UML material;

`XMI`

→ contraste estructural de la representación UML.

Existe por tanto una cadena de autoridad y contraste:

`fuentes responsables`

→ `DA-005 — fuente canónica`

→ `Activity Diagram — materialización`

→ `XMI — evidencia estructural`.

Esta correspondencia no exige una relación uno a uno entre:

* frases;
* pasos;
* Actions;
* mensajes;
* conceptos;
* ni elementos UML.

Sí exige correspondencia suficiente de:

* significado;
* responsabilidades;
* actividades;
* decisiones;
* recorridos;
* guardas;
* Resultados;
* invariantes;
* y trazabilidad.

La comprobación formal de esta correspondencia ha sido realizada mediante los criterios de §13.

El resultado de dicha revisión confirma:

**128/128 criterios satisfechos.**

No se ha identificado una discrepancia material entre la fuente canónica, su Activity Diagram materializado y el XMI utilizado como evidencia estructural que obligue actualmente a reabrir la representación.

---

### 12.24. Invariantes conceptuales de DA-005

La representación UML deberá respetar durante todos sus recorridos las siguientes invariantes:

1. el `AlumnoActa` de origen no se transforma en el destino;
2. el `AlumnoActa` de origen permanece conservado;
3. el destino requiere una participación diferente;
4. ambas participaciones corresponden al mismo Alumno;
5. las participaciones corresponden a Actas diferentes;
6. `AlumnoActaTraslado` relaciona origen y destino;
7. `AlumnoActaTraslado` no equivale a reconocimiento;
8. el destino no constituye una copia indiscriminada del origen;
9. un antecedente no produce efectos automáticamente;
10. una Practica histórica no equivale a nueva realización;
11. un Resultado histórico no equivale a un Resultado nuevo;
12. un requisito satisfecho en origen no queda automáticamente satisfecho en destino;
13. un Documento existente no queda automáticamente validado para el destino;
14. un Pago histórico no equivale a una nueva obligación;
15. la situación académica del origen no se copia al destino;
16. traslado entre Actas no equivale a cambio de titulación;
17. y `Auditoria` no sustituye el histórico funcional.

La representación material ha sido contrastada contra estas invariantes durante:

* la construcción;
* la revisión visual;
* el contraste mediante XMI;
* la revisión formal;
* y la revisión transversal posterior.

No se ha identificado actualmente un recorrido material que contradiga estas invariantes.

Cualquier modificación futura de:

* elementos gráficos;
* `Documentation`;
* guardas;
* Control Flows;
* decisiones;
* convergencias;
* Resultados;
* o terminaciones

deberá mantenerlas o, si una fuente responsable cambia legítimamente alguna de ellas, deberá revisarse primero dicha fuente y propagarse después el impacto correspondiente.

---

## 13. Criterios de validación

Los criterios siguientes han sido utilizados para realizar la revisión formal de:

* el documento `DA-005`;
* la representación construida en Visual Paradigm 17;
* la estructura exportada mediante XMI;
* la correspondencia de la materialización UML/XMI con la fuente canónica;
* y la correspondencia de estos artefactos con sus fuentes responsables.

Durante la entrada en revisión se encontraban completados:

* construcción del Activity Diagram en Visual Paradigm 17;
* incorporación de `Documentation`;
* revisión incremental;
* revisión visual;
* exportación XMI;
* contraste estructural mediante XMI;
* corrección de las discrepancias materiales detectadas;
* normalización documental de la representación material;
* evaluación independiente de la necesidad de Sequence Diagram;
* construcción y estabilización material de `DS-006`;
* contraste `DA-005 ↔ DS-006`;
* propagación de las precisiones funcionales pertinentes hacia `CU-006`;
* limpieza de residuos documentales de fases anteriores;
* comprobación de correspondencia de la materialización Visual Paradigm/XMI con la fuente canónica;
* y contraste transversal del núcleo funcional compartido por `CU-006`, `DA-005` y `DS-006`.

Posteriormente se realizó expresamente la revisión formal de todos los criterios definidos en esta sección.

La clasificación utilizada fue, cuando correspondía:

* **satisfecho**;
* **requiere corrección**;
* **no aplicable**, únicamente con justificación expresa.

El resultado definitivo de la revisión formal es:

**128 criterios evaluados.**

**128 criterios satisfechos.**

**0 criterios que requieren corrección.**

**0 criterios no aplicables.**

Por tanto:

**revisión formal = completada satisfactoriamente.**

**criterios satisfechos = 128/128.**

En ese checkpoint histórico, previo al cierre global, el documento permanecía todavía en:

**Versión 0.1 — En revisión**

hasta completar la revisión global previa a su primera consolidación. Este pasaje conserva la secuencia histórica de revisión y no redefine el estado vigente, que se establece posteriormente en §14.

---

### 13.1. Justificación y fuentes

1. Existe una necesidad real que justifica la creación de `DA-005`.
2. El diagrama aporta claridad adicional respecto del flujo textual de `CU-006`.
3. `CU-006 — Trasladar un Alumno entre Actas` permanece identificado como fuente funcional principal.
4. `PRC-008 — Trasladar un Alumno entre Actas` permanece identificado como proceso principal relacionado.
5. `RF-ALU-002` conserva su condición de requisito nuclear.
6. `RN-ALU-004` y `RN-ALU-005` conservan su condición de reglas nucleares.
7. Las fuentes directas y contextuales se utilizan únicamente dentro de su responsabilidad documental.
8. Ningún comportamiento se introduce únicamente por analogía con otros Activity Diagrams.

**Resultado de revisión:** satisfecho.

Los criterios 1–8 han sido contrastados con la documentación vigente responsable y con la representación material actual.

No se identifica ninguna incidencia en este bloque.

---

### 13.2. Nivel y granularidad

9. El diagrama permanece en nivel funcional o conceptual.
10. No aparecen controladores, servicios, repositorios, tablas, endpoints, frameworks ni otros elementos de implementación.
11. Las Actions expresan comportamiento funcional.
12. La creación de `AlumnoActa` y `AlumnoActaTraslado` se interpreta conceptualmente y no como persistencia técnica.
13. La granularidad permite comprender las decisiones principales sin reproducir literalmente los 40 pasos de `CU-006`.
14. Ninguna Action existe únicamente porque exista una frase equivalente en una fuente textual.
15. Las responsabilidades especializadas se representan mediante el Resultado necesario sin desplegar procesos completos ajenos al alcance.

**Resultado de revisión:** satisfecho.

Los criterios 9–15 han sido contrastados con:

* el nivel declarado de DA-005;
* la representación material construida;
* la documentación de Actions;
* el alcance funcional;
* y la ausencia de elementos técnicos de implementación.

No se identifica ninguna incidencia en este bloque.

---

### 13.3. Particiones y responsabilidades

16. Se utilizan únicamente las particiones necesarias para aportar claridad.
17. `Gestor` representa al actor funcional principal.
18. `Sistema` representa responsabilidad funcional y no un actor UML.
19. No se crea una partición `Alumno` sin interacción externa justificada.
20. No se crea una partición `Usuario` únicamente por existir identidad o autorización.
21. No se crean particiones para `AlumnoActa`, `AlumnoActaTraslado`, Acta, Documento, Normativa o Auditoria.
22. No se crean particiones para procesos documentales como `PRC-005`, `PRC-007`, `PRC-013` o `PRC-015`.
23. No se crean particiones técnicas.
24. Los cambios de responsabilidad entre `Gestor` y `Sistema` pueden seguirse sin ambigüedad.

**Resultado de revisión:** satisfecho.

La representación material utiliza únicamente:

* `Gestor`;
* `Sistema`

como `Activity Partition`.

La revisión confirma además que:

* `Gestor` conserva la responsabilidad externa propia del actor principal;
* `Sistema` representa responsabilidad funcional;
* Alumno permanece como sujeto funcional afectado;
* Usuario no se convierte artificialmente en partición;
* los conceptos del dominio no se utilizan como responsabilidades ejecutoras;
* los procesos especializados no se convierten artificialmente en particiones;
* y no existen particiones técnicas.

No se identifica ninguna incidencia en los criterios 16–24.

---

### 13.4. Inicio y comprobaciones previas

25. El flujo comienza mediante la solicitud funcional del `Gestor`.
26. El Alumno y el `AlumnoActa` de origen se identifican antes de crear ningún destino.
27. El Acta de destino se identifica suficientemente.
28. Se comprueba que origen y destino corresponden a Actas diferentes.
29. Se determina si la actuación solicitada constituye realmente un traslado.
30. Un cambio de titulación no continúa artificialmente como traslado.
31. Se determinan causa y circunstancias cuando corresponda.
32. Las condiciones funcionales aplicables son comprobadas antes de materializar el traslado.
33. La autorización efectiva permanece diferenciada de la identidad del `Gestor`.
34. Un recorrido que no permite continuar no produce un traslado efectivo ficticio.

**Resultado de revisión:** satisfecho.

La revisión documental, material y transversal confirma el orden funcional:

`Solicitar traslado de Alumno entre Actas`

→

`Identificar Alumno y participación de origen`

→

`Identificar Acta de destino`

→

comprobar suficiencia y diferencia entre Actas

→

`Determinar naturaleza funcional de la actuación`

→

`Determinar causa y circunstancias del traslado`

→

`Comprobar condiciones y autorización aplicables`

antes de alcanzar el núcleo estructural del traslado.

La rama correspondiente a cambio de titulación no continúa artificialmente como traslado.

Los recorridos que no permiten continuar convergen hacia el tratamiento de traslado no realizado y no generan un traslado efectivo ficticio.

No se identifica ninguna incidencia en los criterios 25–34.

---

### 13.5. Núcleo estructural del traslado

35. El `AlumnoActa` de origen se conserva explícitamente.
36. El origen no cambia retroactivamente de Acta.
37. El origen no es eliminado.
38. Se crea un nuevo `AlumnoActa` para el destino.
39. Origen y destino son participaciones diferentes.
40. Ambas participaciones corresponden al mismo Alumno.
41. Origen y destino corresponden a Actas diferentes.
42. Se crea explícitamente `AlumnoActaTraslado`.
43. `AlumnoActaTraslado` relaciona correctamente origen y destino.
44. La creación del destino no se interpreta como copia indiscriminada del origen.
45. La comprobación de coherencia básica entre origen y destino puede seguirse gráficamente.
46. Un fallo de coherencia no se corrige modificando retroactivamente el origen.

**Resultado de revisión:** satisfecho.

Los criterios 35–46 han sido contrastados con:

* las reglas nucleares `RN-ALU-004` y `RN-ALU-005`;
* `RF-ALU-002`;
* `PRC-008`;
* `CU-006`;
* los invariantes conceptuales de DA-005;
* la representación material;
* la revisión visual;
* y el contraste estructural mediante XMI.

La revisión confirma que:

* el `AlumnoActa` de origen se conserva expresamente;
* el origen no cambia retroactivamente de Acta;
* el origen no se elimina;
* se crea una participación nueva e independiente en destino;
* ambas participaciones corresponden al mismo Alumno;
* corresponden a Actas diferentes;
* `AlumnoActaTraslado` se crea expresamente;
* relaciona origen y destino;
* el destino no constituye una copia indiscriminada del origen;
* existe una comprobación de coherencia básica entre ambas participaciones;
* y una incoherencia no se corrige reescribiendo el origen.

No se identifica ninguna incidencia en los criterios 35–46.

---

### 13.6. Antecedentes y reconocimientos

47. Los antecedentes potencialmente aprovechables se identifican de forma diferenciada.
48. Identificar un antecedente no equivale a considerarlo utilizable.
49. Se mantiene diferenciada la validez del antecedente.
50. Se mantiene diferenciada su aplicabilidad al destino.
51. Se mantiene diferenciada la necesidad de reconocimiento.
52. Un antecedente no válido no produce efecto automático en destino.
53. Un antecedente no aplicable permanece histórico sin producir efecto automático en destino.
54. Un antecedente que requiere reconocimiento utiliza el Resultado del comportamiento responsable.
55. No se crea ningún reconocimiento implícito.
56. Un reconocimiento no favorable no invalida automáticamente todo el traslado salvo que la condición sea imprescindible.
57. Cuando un antecedente produce efecto, se conserva su procedencia.
58. Una Practica histórica no se representa como nueva realización.
59. Un Resultado histórico no se representa como Resultado nuevo del destino.
60. Un requisito satisfecho en origen no aparece automáticamente satisfecho en destino.
61. El recorrido permite tratar varios antecedentes sin confundir el Resultado de uno con el de los demás.

**Resultado de revisión:** satisfecho.

Los criterios 47–61 han sido contrastados con la representación material del ciclo de antecedentes y con las fuentes funcionales responsables.

La revisión confirma que el recorrido mantiene diferenciados:

`identificación`

→

`validez`

→

`aplicabilidad`

→

`necesidad de reconocimiento`

→

`Resultado del reconocimiento`

→

`efecto y procedencia`

cuando corresponda.

En particular:

* identificar un antecedente no lo convierte en utilizable;
* un antecedente no válido no produce efecto en destino;
* un antecedente no aplicable permanece como hecho histórico;
* el reconocimiento, cuando es necesario, utiliza el Resultado del comportamiento responsable;
* no existe reconocimiento implícito;
* un Resultado de reconocimiento no favorable afecta al antecedente tratado y no convierte automáticamente todo el traslado en no realizado salvo que la condición correspondiente sea imprescindible;
* cuando existe efecto válido se conserva la procedencia;
* una Practica histórica no se convierte en nueva realización;
* un Resultado histórico no se transforma en un nuevo Resultado del destino;
* un requisito satisfecho en origen no se considera automáticamente satisfecho en destino;
* y la iteración permite tratar varios antecedentes independientemente.

La convergencia del ciclo significa:

**tratamiento del conjunto de antecedentes completado**

y no:

**todos los antecedentes aprovechados**.

No se identifica ninguna incidencia en los criterios 47–61.

---

### 13.7. Documentación, economía y situación académica

62. Un Documento existente en origen no se considera automáticamente válido en destino.
63. Cuando resulta necesaria acreditación documental se utiliza únicamente el Resultado funcional correspondiente.
64. La ausencia de consecuencias económicas se representa como recorrido válido.
65. La existencia de consecuencias económicas no implica automáticamente Pago u `ObligacionEconomica`.
66. Los hechos económicos históricos del origen permanecen diferenciados de las nuevas consecuencias.
67. Las condiciones aplicables al destino se determinan en su propio contexto.
68. La situación académica del origen no se copia al destino.
69. Cuando es necesario determinar la situación académica del destino se utiliza el Resultado del proceso responsable.
70. Traslado efectivo no equivale a situación académica favorable.
71. Traslado efectivo no equivale a obtención del Titulo.

**Resultado de revisión:** satisfecho.

Los criterios 62–71 han sido contrastados con los recorridos documentales, económicos y académicos de DA-005.

La revisión confirma que:

* un Documento existente en origen no obtiene automáticamente vigencia, aplicabilidad o suficiencia en destino;
* cuando se necesita tratamiento documental se utiliza el Resultado funcional correspondiente sin reproducir íntegramente el proceso especializado;
* `[sin consecuencias económicas]` constituye un recorrido ordinario válido;
* la existencia de consecuencias económicas no crea automáticamente un Pago ni una `ObligacionEconomica`;
* los hechos económicos históricos del origen permanecen diferenciados de las nuevas consecuencias que puedan derivarse del traslado;
* las condiciones del nuevo `AlumnoActa` se determinan en el contexto propio del destino;
* la situación académica del origen no se copia;
* cuando debe determinarse la situación académica del destino se utiliza el Resultado del comportamiento responsable;
* traslado efectivo permanece diferenciado de situación académica favorable;
* y traslado efectivo permanece diferenciado de obtención del Titulo.

No se identifica ninguna incidencia en los criterios 62–71.

---

### 13.8. Efectividad y Resultados

72. La efectividad del traslado se determina antes de la comprobación posterior de coherencia global.
73. La solicitud de traslado permanece diferenciada del Resultado.
74. Las actuaciones preparatorias no se interpretan automáticamente como traslado realizado.
75. Puede distinguirse claramente:
    * `Traslado realizado`;
    * `Traslado no realizado`.
76. Un traslado realizado conserva origen, destino y relación histórica.
77. Un traslado no realizado no produce una representación falsa de efectividad.
78. La trazabilidad funcional correspondiente al recorrido realizado se conserva después de determinar la efectividad y comprobar la coherencia global.
79. `Auditoria` no sustituye el histórico funcional.
80. El `Gestor` puede conocer el Resultado alcanzado.
81. Conocer el Resultado no se transforma artificialmente en `Notificacion` ni comunicación independiente.

**Resultado de revisión:** satisfecho.

Los criterios 72–81 han sido contrastados con:

* el recorrido material vigente;
* la revisión visual;
* la correspondencia con `CU-006`;
* el contraste con `DS-006`;
* y la estructura comprobada mediante XMI.

La revisión confirma el orden:

`Determinar efectividad del traslado`

→

`¿Traslado efectivamente realizado?`

→ `[realizado]`

→

`Comprobar coherencia global del traslado`

→ `[coherente]`

→

`Conservar trazabilidad e histórico funcional`

→

determinar el Resultado realizado

→

permitir al `Gestor` conocer dicho Resultado.

Se confirma además que:

* solicitud no equivale a Resultado;
* actuaciones preparatorias no equivalen a traslado realizado;
* únicamente existen `Traslado realizado` y `Traslado no realizado` como Resultados finales;
* no existe Resultado indeterminado;
* el recorrido realizado conserva origen, destino y relación histórica;
* los recorridos no realizados no representan falsamente efectividad;
* la trazabilidad se conserva después de determinar efectividad y comprobar coherencia global;
* `Auditoria` no sustituye el histórico funcional;
* el `Gestor` puede conocer el Resultado alcanzado;
* y dicho conocimiento constituye interacción funcional ordinaria, sin transformarse artificialmente en `Notificacion` ni comunicación independiente.

No se identifica ninguna incidencia en los criterios 72–81.

---

### 13.9. Excepciones e interrupciones

82. Las terminaciones no satisfactorias derivan de condiciones respaldadas por las fuentes.
83. No se introduce una excepción genérica `Error`.
84. No se introduce un recorrido `Fallo técnico` sin fuente responsable.
85. Contexto insuficiente impide continuar sin destruir el origen.
86. Misma Acta de origen y destino impide interpretar la actuación como traslado.
87. Cambio de titulación abandona correctamente el recorrido de `DA-005`.
88. Falta de condiciones o autorización suficiente impide materializar el traslado.
89. Un antecedente no aprovechable no se convierte automáticamente en fallo global.
90. La ausencia de consecuencia económica no se trata como excepción.
91. Una situación académica no favorable no se confunde automáticamente con traslado no realizado.
92. Todos los recorridos no satisfactorios preservan el `AlumnoActa` de origen.

**Resultado de revisión:** satisfecho.

Los criterios 82–92 han sido contrastados con los recorridos negativos, los invariantes conceptuales y la representación material vigente.

La revisión confirma que las terminaciones negativas se producen mediante condiciones funcionales concretas y no mediante errores técnicos genéricos.

En particular:

* contexto insuficiente impide continuar;
* origen y destino coincidentes impiden interpretar la actuación como traslado entre Actas;
* cambio de titulación abandona correctamente el alcance de DA-005;
* condiciones o autorización insuficientes impiden materializar el traslado;
* una incoherencia funcional no se corrige alterando el origen;
* un antecedente no aprovechable afecta al tratamiento de dicho antecedente y no implica automáticamente fallo global;
* ausencia de consecuencias económicas constituye un recorrido ordinario;
* una situación académica no favorable permanece diferenciada de la efectividad del traslado;
* y todos los recorridos no satisfactorios preservan el `AlumnoActa` de origen.

No se introducen:

* `Error`;
* `Fallo técnico`;
* excepciones de persistencia;
* excepciones de infraestructura;
* ni otros recorridos sin fuente funcional responsable.

No se identifica ninguna incidencia en los criterios 82–92.

---

### 13.10. UML

93. Los `Decision Node` representan condiciones funcionales reales.
94. Cada decisión significativa puede trazarse a una fuente responsable.
95. Las guardas son semánticas y comprensibles.
96. Las guardas de un mismo Decision Node son coherentes entre sí.
97. No se utilizan guardas técnicas como `[true]`, `[false]`, `[OK]` o `[error]` cuando existe una expresión funcional adecuada.
98. Los `Merge Node` se utilizan únicamente para convergencia de alternativas.
99. Los `Merge Node` no se utilizan como sustitutos de `Join Node`.
100. No se utilizan `Fork Node` ni `Join Node` sin concurrencia funcional justificada.
101. Las convergencias no eliminan diferencias entre causas o Resultados.
102. Los finales permiten interpretar el Resultado alcanzado.
103. Las notas UML complementan el comportamiento estructural y no lo sustituyen.
104. Los conceptos del dominio no se convierten automáticamente en `Object Node`.
105. No se introducen elementos UML únicamente para aumentar la complejidad gráfica.

**Resultado de revisión:** satisfecho.

Los criterios 93–105 han sido contrastados con:

* Decision Nodes;
* guardas;
* Merge Nodes;
* Control Flows;
* finales;
* Note;
* particiones;
* revisión visual;
* y XMI.

La revisión confirma que:

* las decisiones corresponden a condiciones funcionales reales;
* las guardas expresan semántica funcional;
* no se utilizan guardas técnicas genéricas cuando existe formulación funcional;
* los Merge Nodes representan convergencias reales;
* no se utilizan como sustitutos de Join Nodes;
* no existe concurrencia funcional que justifique Fork o Join;
* las convergencias mantienen diferenciadas las causas y los Resultados;
* los dos finales permiten interpretar el Resultado alcanzado;
* la nota UML documenta un invariante y no sustituye comportamiento estructural;
* los conceptos del dominio no se materializan automáticamente como Object Nodes;
* y no existen elementos UML introducidos únicamente para aumentar la complejidad gráfica.

No se identifica ninguna incidencia en los criterios 93–105.

---

### 13.11. Correspondencia documental y Visual Paradigm

106. La materialización mediante Activity Diagram representa el comportamiento definido por la fuente canónica.
107. El diagrama utiliza el nombre `DA-005 — Trasladar un Alumno entre Actas`.
108. Cada elemento UML significativo dispone de Documentation suficiente.
109. La `Documentation` canónica está definida en este documento y se repite de forma controlada en la guía específica de implementación para su materialización.
110. `Gestor` se reutiliza conceptualmente cuando ya existe como actor UML.
111. No se crean actores, clases, servicios o componentes nuevos sin fuente responsable.
112. `PRC-005`, `PRC-007`, `PRC-013`, `PRC-015` y demás procesos especializados no son reproducidos íntegramente.
113. La trazabilidad principal puede seguirse como:
     `RN-ALU-004 / RN-ALU-005 → RF-ALU-002 → PRC-008 → CU-006 → DA-005`.
114. Las decisiones adoptadas en Visual Paradigm no contradicen silenciosamente las fuentes.
115. Las modificaciones detectadas durante la construcción se trasladan primero a la fuente responsable cuando corresponda.

**Resultado de revisión:** satisfecho.

Los criterios 106–115 han sido contrastados mediante:

* Markdown vigente;
* representación material en Visual Paradigm 17;
* `Documentation`;
* XMI;
* fuentes responsables;
* y propagación transversal realizada.

La revisión confirma correspondencia suficiente en la cadena:

`fuentes responsables`

→ `DA-005 — fuente canónica`

→ `Activity Diagram — materialización`

→ `XMI — evidencia estructural`.

Se han comprobado expresamente:

* nombres;
* Actions;
* Decision Nodes;
* Merge Nodes;
* guardas;
* Control Flows;
* particiones;
* Resultados;
* finales;
* Documentation;
* invariantes;
* y orden funcional.

Los procesos especializados relacionados aportan únicamente el Resultado o responsabilidad necesaria y no son reproducidos íntegramente dentro de DA-005.

No se identifica ninguna decisión de Visual Paradigm que introduzca silenciosamente una regla funcional nueva o contradiga las fuentes vigentes.

No se identifica ninguna incidencia en los criterios 106–115.

---

### 13.12. Revisión visual y XMI

116. El recorrido principal puede seguirse visualmente de arriba hacia abajo.
117. Las dos particiones se distinguen claramente.
118. Los recorridos negativos no provocan cruces que impidan comprender su destino.
119. El núcleo:
     `conservar origen → crear destino → crear AlumnoActaTraslado`
     queda visualmente destacado.
120. La zona de antecedentes puede seguirse sin ambigüedad.
121. El ciclo de antecedentes no produce cruces que hagan ilegible el diagrama.
122. Las ramas documentales, económicas y académicas permanecen subordinadas al traslado.
123. La determinación de efectividad y la comprobación global permanecen visualmente próximas y conservan el orden `efectividad → coherencia global`.
124. Los finales satisfactorio y no satisfactorio pueden distinguirse claramente.
125. No existen solapamientos que impidan leer Actions, guardas o Control Flows.
126. El XMI exportado refleja suficientemente la estructura del diagrama.
127. La revisión mediante XMI no sustituye la revisión visual.
128. Las diferencias entre la fuente canónica y su materialización Visual Paradigm/XMI se analizan antes de considerar satisfechos los criterios afectados.

**Resultado de revisión:** satisfecho.

Los criterios 116–128 han sido contrastados mediante:

* revisión visual;
* estructura material vigente;
* disposición espacial;
* Activity Diagram en Visual Paradigm 17;
* exportaciones XMI;
* correspondencia de la materialización Visual Paradigm/XMI con la fuente canónica;
* y comprobación de las correcciones realizadas durante la construcción.

La revisión confirma que:

* el recorrido principal puede seguirse visualmente de arriba hacia abajo;
* las particiones `Gestor` y `Sistema` se distinguen con claridad suficiente;
* los recorridos negativos no generan cruces que impidan interpretar su destino;
* el núcleo:
  `conservar origen → crear destino → crear AlumnoActaTraslado`
  permanece visualmente destacado;
* la zona de antecedentes puede seguirse sin ambigüedad relevante;
* el ciclo de antecedentes no presenta cruces que impidan comprender su iteración;
* las ramas documentales, económicas y académicas permanecen subordinadas al traslado;
* la determinación de efectividad y la comprobación de coherencia global permanecen próximas y conservan el orden:
  `efectividad → coherencia global`;
* los finales satisfactorio y no satisfactorio pueden distinguirse claramente;
* no existen solapamientos que impidan leer Actions, guardas o Control Flows;
* el XMI exportado refleja suficientemente la estructura del diagrama;
* la revisión mediante XMI permanece diferenciada de la revisión visual;
* y las discrepancias detectadas entre la fuente canónica y su materialización Visual Paradigm/XMI fueron tratadas antes de considerar satisfechos los criterios afectados.

No se identifica ninguna incidencia en los criterios 116–128.

---

### 13.13. Estado global de la revisión formal

La revisión formal de:

`DA-005 — Trasladar un Alumno entre Actas`

ha sido completada sobre los:

**128 criterios de validación definidos en §13.**

El resultado acumulado es:

* criterios 1–40: **40/40 satisfechos**;
* criterios 41–80: **40/40 satisfechos**;
* criterios 81–120: **40/40 satisfechos**;
* criterios 121–128: **8/8 satisfechos**.

Por tanto:

**128/128 criterios satisfechos.**

No se identifica:

* ningún criterio que requiera corrección;
* ningún criterio no aplicable;
* ninguna incidencia funcional pendiente;
* ninguna incidencia UML pendiente;
* ninguna discrepancia material conocida entre la fuente canónica y su materialización Visual Paradigm/XMI que impida continuar;
* ni ninguna necesidad de reabrir la representación material como consecuencia de la revisión formal.

La revisión ha comprendido:

* justificación y fuentes;
* nivel y granularidad;
* particiones y responsabilidades;
* inicio y comprobaciones previas;
* núcleo estructural del traslado;
* antecedentes y reconocimiento;
* tratamiento documental;
* consecuencias económicas;
* situación académica;
* efectividad;
* Resultados;
* excepciones e interrupciones;
* decisiones UML;
* guardas;
* convergencias;
* finales;
* correspondencia documental;
* correspondencia con Visual Paradigm 17;
* revisión visual;
* y contraste mediante XMI.

Se mantiene expresamente el núcleo funcional:

`AlumnoActa de origen conservado`

→

`nuevo AlumnoActa de destino`

→

`AlumnoActaTraslado`

y el orden:

`efectividad → coherencia global → trazabilidad → Resultado`.

La revisión formal confirma asimismo que:

* origen y destino corresponden al mismo Alumno;
* origen y destino corresponden a Actas diferentes;
* el origen no se modifica retroactivamente;
* traslado no equivale a cambio de titulación;
* traslado no equivale a reconocimiento;
* los antecedentes se tratan individualmente;
* las consecuencias del destino no se copian indiscriminadamente desde el origen;
* `Auditoria` no sustituye el histórico funcional;
* únicamente existen `Traslado realizado` y `Traslado no realizado` como Resultados finales;
* y el conocimiento del Resultado por el `Gestor` no implica una comunicación independiente obligatoria.

En ese punto histórico de la revisión formal, el documento permanecía en:

**Versión 0.1 — En revisión.**

La formulación describe el estado de aquel checkpoint y no el estado documental vigente tras la consolidación.

La satisfacción de los 128 criterios no implica por sí sola consolidación.

Antes de evaluar el paso a:

**Versión 1.0 — Consolidado**

deberán completarse:

1. revisión documental global;
2. comprobación final de residuos;
3. contraste final de coherencia interna;
4. comprobación transversal final con `CU-006` y `DS-006`;
5. confirmación de correspondencia de la materialización Visual Paradigm/XMI con la fuente canónica;
6. y ausencia de cuestiones abiertas bloqueantes.

Por tanto:

**revisión formal = completada satisfactoriamente.**

**criterios satisfechos = 128/128.**

**estado en ese checkpoint = Versión 0.1 — En revisión.**

**actuación que seguía en ese momento = revisión global final previa a evaluación de consolidación.**

---

## 14. Cuestiones abiertas y estado

### 14.1. Cuestiones funcionales

No se identifica actualmente una carencia funcional en las fuentes que impida comprender, mantener o revisar la representación vigente de:

`DA-005 — Trasladar un Alumno entre Actas`.

Las fuentes permiten determinar suficientemente:

* actor principal;
* inicio;
* contexto de origen;
* destino;
* frontera frente a cambio de titulación;
* condiciones y autorización;
* conservación del origen;
* creación del destino;
* creación de `AlumnoActaTraslado`;
* tratamiento de antecedentes;
* reconocimiento condicionado;
* tratamiento documental;
* consecuencias económicas;
* situación académica del destino;
* efectividad;
* coherencia global;
* trazabilidad;
* y Resultado para el `Gestor`.

La construcción material realizada no ha identificado actualmente ninguna carencia funcional que obligue a redefinir el comportamiento desde el propio Activity Diagram.

DA-005 no deberá introducir ninguna regla nueva por iniciativa de la representación UML.

Si durante una revisión posterior apareciera una necesidad funcional no resuelta, deberá revisarse primero la fuente responsable correspondiente.

---

### 14.2. Decisiones de modelado resueltas durante la construcción

Las cuestiones de representación que permanecían abiertas antes de la construcción material han sido resueltas mediante:

* construcción del Activity Diagram en Visual Paradigm 17;
* revisión visual incremental;
* exportaciones XMI sucesivas;
* contraste estructural;
* y normalización documental posterior.

En particular, se encuentran actualmente determinados:

* conjunto material de Actions;
* conjunto material de `Decision Node`;
* tratamiento detallado de antecedentes;
* representación del ciclo de antecedentes;
* convergencia previa a `Seleccionar antecedente pendiente`;
* ubicación y función de los `Merge Node`;
* corredor correspondiente a `Traslado no realizado`;
* tratamiento documental condicionado;
* tratamiento económico;
* tratamiento de la situación académica;
* utilización de la nota UML N01;
* dos particiones funcionales;
* separación de los Resultados realizado y no realizado;
* y dos terminaciones funcionales diferenciadas.

Estas decisiones siguen siendo decisiones de representación.

No modifican por sí mismas las fuentes funcionales responsables ni convierten `DA-005` en una nueva fuente de comportamiento.

Cualquier modificación posterior que afecte al significado funcional deberá volver a contrastarse primero con la fuente responsable.

---

### 14.3. Concurrencia

La construcción material no ha identificado concurrencia funcional suficientemente justificada.

La representación vigente utiliza:

`Fork Node = no`

`Join Node = no`.

La ausencia es deliberada.

Los tratamientos de antecedentes, Documentos, consecuencias económicas y situación académica se representan conforme a un orden lógico de comprensión y no como ejecución técnica concurrente.

La mera posibilidad técnica de ejecutar determinadas comprobaciones en paralelo no justifica modificar esta decisión.

---

### 14.4. Cancelación

Las fuentes vigentes no establecen una cancelación voluntaria universal del traslado dentro del recorrido de `CU-006`.

Por tanto:

`recorrido de cancelación = no representado`.

La representación material no incorpora una rama de cancelación.

No deberá reutilizarse por analogía la cancelación definida para otros casos de uso o procesos.

Si una fuente responsable establece posteriormente una cancelación funcional propia del traslado, deberá revisarse `DA-005`.

---

### 14.5. Estado indeterminado

La representación material no incorpora el Resultado:

`Traslado indeterminado`.

Los Resultados funcionales representados son:

* `Traslado realizado`;
* `Traslado no realizado`.

No existe:

* tercera guarda `[indeterminado]`;
* tercera Action de Resultado;
* ni tercer Activity Final.

Esta ausencia es deliberada y responde a que las fuentes responsables vigentes no establecen actualmente un Resultado indeterminado para este comportamiento.

Si posteriormente una fuente responsable formaliza una situación en la que la efectividad del traslado no pueda determinarse, deberá revisarse primero dicha fuente antes de modificar `DA-005`.

---

### 14.6. Antecedentes

La construcción material ha resuelto el grado de desarrollo del tratamiento de antecedentes mediante un:

**ciclo conceptual detallado**.

La representación conserva explícitamente la secuencia semántica:

`potencialmente aprovechable`

→ `válido`

→ `aplicable`

→ `reconocimiento cuando corresponda`

→ `efecto válido en destino`.

El ciclo incorpora además:

* selección explícita del antecedente pendiente;
* evaluación individual;
* convergencia de los Resultados de dicha evaluación;
* comprobación de existencia de antecedentes pendientes;
* retorno explícito hacia una nueva selección;
* y salida del ciclo cuando el conjunto ha sido evaluado.

La convergencia previa a:

`Seleccionar antecedente pendiente`

permite que tanto:

* la primera entrada al ciclo;
* como cada retorno posterior

pasen por la selección explícita del antecedente que corresponde evaluar.

La alternativa de condensar parcialmente este tratamiento contemplada durante la planificación inicial no ha sido utilizada.

---

### 14.7. Tratamientos condicionados

La representación material incorpora de forma condicionada los tratamientos correspondientes a:

* Documento;
* consecuencias económicas;
* situación académica del destino.

Estos tratamientos no se desarrollan como subprocesos completos.

Se representa únicamente:

* la necesidad funcional correspondiente;
* el Resultado especializado necesario;
* las decisiones imprescindibles para determinar la continuidad;
* y la convergencia posterior cuando corresponda.

En particular, el tratamiento documental incorpora expresamente:

`¿Requiere tratamiento documental adicional?`

→, cuando corresponda,

`Obtener Resultado documental aplicable`

→

`¿Resultado documental permite continuar?`.

Un Resultado documental que no permite satisfacer una condición necesaria puede conducir al recorrido:

`Traslado no realizado`.

La ausencia de consecuencias económicas constituye un recorrido ordinario válido.

La situación académica del destino permanece diferenciada tanto de:

* la situación académica del origen;
* como de la efectividad del propio traslado.

Los tratamientos condicionados convergen antes de:

`Determinar efectividad del traslado`.

---

### 14.8. Nota UML

La representación material incorpora la nota UML:

`N01`.

**Contenido**

`El traslado conserva el AlumnoActa de origen, crea un nuevo AlumnoActa de destino y relaciona ambas participaciones mediante AlumnoActaTraslado. No modifica retroactivamente la participación de origen.`

La nota complementa visualmente el núcleo estructural del traslado.

No sustituye las Actions:

* `Conservar AlumnoActa de origen`;
* `Crear nuevo AlumnoActa de destino`;
* `Crear AlumnoActaTraslado`.

Tampoco constituye una nueva regla de negocio ni una fuente funcional independiente.

---

### 14.9. Relación con Sequence Diagram

La existencia de:

`DA-005 — Trasladar un Alumno entre Actas`

no determinó automáticamente la creación de un Sequence Diagram.

La necesidad de una representación temporal fue evaluada independientemente conforme a:

`DS-000 — Marco de diagramas de secuencia`.

La evaluación resultó:

**positiva**.

Como consecuencia se ha creado y construido:

`DS-006 — Trasladar un Alumno entre Actas`.

La creación de DS-006 se justifica porque la perspectiva temporal aporta valor adicional para representar:

* la colaboración entre el `Gestor` y las responsabilidades conceptuales del Sistema;
* el orden significativo de las interacciones;
* la creación diferenciada de la participación de destino y de `AlumnoActaTraslado`;
* el tratamiento iterativo de antecedentes;
* la utilización condicionada de responsabilidades especializadas;
* la obtención y utilización de Resultados intermedios;
* la determinación de efectividad;
* la comprobación posterior de coherencia global;
* la conservación de trazabilidad;
* el cierre temporal de dicha responsabilidad;
* y la devolución diferenciada del Resultado realizado o no realizado al `Gestor`.

La correspondencia entre ambos diagramas no es:

`Action → mensaje`

ni:

`Decision Node → Combined Fragment`.

`DA-005`

representa:

**flujo funcional, decisiones, convergencias y responsabilidades**.

`DS-006`

representa:

**colaboración temporal entre participantes y responsabilidades conceptuales**.

La construcción de DS-006 ha confirmado las decisiones nucleares ya presentes en DA-005:

* conservación del `AlumnoActa` de origen;
* creación de un nuevo `AlumnoActa` de destino;
* creación de `AlumnoActaTraslado`;
* tratamiento individual de antecedentes;
* diferenciación de los Resultados especializados;
* orden `efectividad → coherencia global`;
* trazabilidad posterior a la coherencia;
* Resultado realizado / no realizado;
* y conocimiento ordinario del Resultado por el `Gestor`.

La incorporación en DS-006 de:

`R21 — Trazabilidad conservada`

no exige crear una Action adicional equivalente en DA-005.

R21 expresa un cierre temporal propio de Sequence Diagram.

En DA-005 resulta suficiente la secuencia:

`Conservar trazabilidad e histórico funcional`

↓

`Determinar Resultado de traslado realizado`.

Por tanto:

**DS-006 construido = sin cambio estructural necesario en DA-005.**

---

### 14.10. Relación con Use Case Diagram

La creación y construcción material de `DA-005` tampoco determina por sí misma la necesidad de crear o modificar un Use Case Diagram.

La representación UCD correspondiente deberá evaluarse conforme a:

* `CU-000`;
* las relaciones UML realmente justificadas;
* y la necesidad de representación del catálogo.

La relación documental:

`CU-006 ↔ DA-005`

no implica automáticamente una nueva relación UML entre casos de uso.

La evaluación UCD permanece independiente de:

* la existencia de `DA-005`;
* la existencia de `DS-006`;
* y la futura consolidación de cualquiera de estos documentos.

La existencia actual de DA-005 y DS-006 no obliga a:

* crear un UCD individual;
* incorporar nuevas relaciones `<<include>>`;
* incorporar nuevas relaciones `<<extend>>`;
* introducir generalizaciones;
* ni modificar la decisión UML ya documentada en `CU-006`.

La necesidad de representación UCD deberá continuar evaluándose conforme a su propia finalidad y a las relaciones UML realmente justificadas.

---

### 14.11. Estado documental actual

`DA-005 — Trasladar un Alumno entre Actas`

queda establecido como:

**Versión 1.0 — Consolidado.**

La elaboración, construcción, revisión formal y revisión global han permitido completar satisfactoriamente:

* propósito;
* identificación;
* alcance;
* fuentes;
* trazabilidad;
* nivel de representación;
* actividades principales;
* decisiones y recorridos;
* particiones;
* excepciones e interrupciones;
* decisiones de modelado;
* relación con Visual Paradigm 17;
* correspondencia con el modelo;
* planificación estructural;
* construcción material del Activity Diagram;
* `Documentation` de los elementos significativos;
* revisión visual;
* exportación y contraste mediante XMI;
* corrección de las discrepancias materiales detectadas;
* tratamiento del ciclo de antecedentes;
* tratamientos documentales, económicos y académicos condicionados;
* diferenciación entre efectividad y situación académica;
* orden `efectividad → coherencia global → trazabilidad → Resultado`;
* diferenciación entre `Traslado realizado` y `Traslado no realizado`;
* evaluación independiente de la necesidad de Sequence Diagram;
* construcción y estabilización material de `DS-006`;
* contraste `DA-005 ↔ DS-006`;
* propagación de las precisiones funcionales pertinentes hacia `CU-006`;
* contraste transversal del núcleo funcional compartido;
* revisión formal completa de los 128 criterios;
* revisión documental global;
* comprobación final de residuos;
* contraste final de coherencia interna;
* comprobación transversal con las fuentes responsables vigentes;
* y comprobación final de correspondencia de la materialización Visual Paradigm/XMI con la fuente canónica.

La revisión formal concluyó con:

**128/128 criterios satisfechos.**

La revisión global final no ha identificado:

* incumplimientos formales pendientes;
* correcciones funcionales pendientes;
* correcciones UML pendientes;
* contradicciones conocidas con las fuentes responsables;
* discrepancias materiales relevantes entre la fuente canónica y su materialización Visual Paradigm/XMI;
* referencias de fase que impidan interpretar el estado vigente;
* ni cuestiones abiertas bloqueantes.

La revisión transversal mantiene correspondencia suficiente con:

* `DOM-000`;
* `DOM-001`;
* `DOM-002`;
* `DOM-003`;
* `RF-000`;
* las reglas de negocio vigentes aplicables;
* `PRC-008`;
* `CU-006`;
* `DA-000`;
* `DS-000`;
* `DS-006`;
* `NOM-001`;
* `NOM-002`;
* y `ARQ-000`.

Se confirma especialmente:

* conservación del `AlumnoActa` de origen;
* creación independiente del `AlumnoActa` de destino;
* mismo Alumno en origen y destino;
* Actas de origen y destino diferentes;
* relación histórica mediante `AlumnoActaTraslado`;
* ausencia de modificación retroactiva del origen;
* separación entre traslado y cambio de titulación;
* separación entre traslado y reconocimiento;
* evaluación individual de antecedentes;
* tratamiento condicionado de reconocimiento;
* diferenciación de consecuencias documentales, económicas y académicas;
* situación académica propia del destino;
* orden `efectividad → coherencia global → trazabilidad → Resultado`;
* existencia únicamente de `Traslado realizado` y `Traslado no realizado`;
* conocimiento ordinario del Resultado por el `Gestor`;
* y separación entre histórico funcional y `Auditoria`.

Por tanto:

**revisión formal = satisfactoria.**

**revisión global = satisfactoria.**

**revisión transversal = satisfactoria.**

**correspondencia de la materialización Visual Paradigm/XMI con la fuente canónica = satisfactoria.**

**estado vigente = Versión 1.0 — Consolidado.**

La consolidación no convierte DA-005 en inmutable.

Cualquier evolución posterior deberá evaluar el impacto sobre las fuentes, documentos relacionados y representaciones UML realmente afectados.

---

### 14.12. Criterio para evolución posterior

La primera consolidación de:

`DA-005 — Trasladar un Alumno entre Actas`

se considera completada.

La representación UML puede utilizarse como referencia vigente para el recorrido funcional del traslado entre Actas.

La relación:

`DA-005 ↔ DS-006`

permanece complementaria.

La consolidación de DA-005:

* no consolida automáticamente `DS-006`;
* no sustituye la revisión formal propia de `DS-006`;
* no convierte las Actions de DA-005 en mensajes de DS-006;
* ni obliga a mantener una correspondencia uno a uno entre ambos diagramas.

`DS-006`

continuará su propio ciclo documental conforme a:

`DS-000 — Marco de diagramas de secuencia`.

Del mismo modo, cualquier evolución posterior de `CU-006`, `PRC-008`, las RN/RF responsables o el dominio deberá analizarse por impacto antes de modificar DA-005.

Solo deberá reabrirse la representación cuando:

* cambie una fuente responsable;
* aparezca una contradicción;
* se detecte un error;
* cambie una decisión funcional;
* cambie una norma UML aplicable;
* o una nueva necesidad justifique modificar el significado representado.

---

## 15. Criterios canónicos de estructura y legibilidad

### 15.1. Estructura funcional

La representación deberá conservar diferenciadas las responsabilidades de `Gestor` y `Sistema`, el núcleo estructural del traslado, el tratamiento individual de antecedentes, las consecuencias condicionadas y los Resultados `Traslado realizado` y `Traslado no realizado`.

El recorrido deberá hacer especialmente visible la invariancia:

`AlumnoActa de origen conservado → nuevo AlumnoActa de destino → AlumnoActaTraslado`

sin convertir el traslado en modificación retroactiva del origen, cambio de titulación, reconocimiento ni Auditoria.

### 15.2. Decisiones, convergencias y antecedentes

Las decisiones y convergencias deberán conservar el significado funcional establecido en §§6–10 y en las fuentes responsables. Los antecedentes se tratarán individualmente y solo producirán reconocimiento, acreditación u otros efectos cuando el proceso especializado y sus condiciones lo permitan.

Los `Merge Node` expresarán convergencia de alternativas y no concurrencia. No se introducirán `Fork Node` o `Join Node` sin concurrencia funcional real.

### 15.3. Legibilidad

La materialización deberá permitir seguir inequívocamente el recorrido principal, las terminaciones no satisfactorias, el tratamiento iterativo de antecedentes, las consecuencias documentales, económicas y académicas, la determinación de efectividad, la coherencia global, la trazabilidad y el Resultado.

La disposición concreta, dimensiones, corredores, posiciones, orden material de creación, checkpoints, revisión visual y contraste XMI pertenecen a `DA-005-Implementacion-Visual-Paradigm.md`.

---

## 16. Guía específica de implementación


La guía de implementación enlazada conserva exclusivamente el procedimiento material específico de Visual Paradigm 17. La semántica del flujo, los elementos UML, sus nombres, guardas, responsabilidades y descripciones canónicas permanecen bajo autoridad de este documento y de sus fuentes responsables. El modelo editable, las imágenes y el XMI son materializaciones y evidencias de contraste; no constituyen fuentes canónicas independientes.
La construcción material de este Activity Diagram se mantiene en la capa de implementación:

`DA-005-Implementacion-Visual-Paradigm.md` (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-005-Implementacion-Visual-Paradigm.md`)

`DA-005` conserva la definición canónica del flujo, actividades, decisiones, guardas, convergencias, particiones, finales, trazabilidad y `Documentation` que corresponda. La guía enlazada y `NOM-004` conservan el procedimiento concreto de materialización, revisión visual, XMI y exportaciones.


## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
