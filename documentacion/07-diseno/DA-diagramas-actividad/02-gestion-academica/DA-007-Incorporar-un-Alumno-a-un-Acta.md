# DA-007 — Incorporar un Alumno a un Acta

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-007 — Incorporar un Alumno a un Acta.jpg>).

| Campo                       | Valor |
|-----------------------------|-------|
| **Documento**               | Incorporar un Alumno a un Acta |
| **Identificador**           | `DA-007` |
| **Versión** | 1.4 |
| **Estado**                  | Consolidado |
| **Autor**                   | Miguel Angel Pastora Pereila |
| **Fecha de creación**       | 2026-09-11 |
| **Última revisión** | 2026-11-16 |
| **Descripción**             | Representa mediante UML Activity Diagram el recorrido funcional por el que un Usuario solicita incorporar un Alumno a un Acta válida y preparada, el Sistema determina la autorización y las condiciones aplicables, evita duplicidades o actuaciones con significado diferente y constituye `AlumnoActa` únicamente cuando la incorporación puede consolidarse válidamente. |
| **Documentos relacionados** | `DA-000`, `CU-008`, `PRC-003`, `PRC-002`, `PRC-005`, `PRC-013`, `RF-000`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `CU-000`, `NOM-001`, `NOM-002`, `ARQ-000`, `DS-000` |
| **Dependencias**            | Comportamiento funcional definido por `CU-008 — Incorporar un Alumno a un Acta` y recorrido funcional definido por `PRC-003 — Incorporar un Alumno a un Acta`, junto con los requisitos, reglas de negocio y conceptos de dominio vigentes aplicables |
| **Palabras clave**          | actividad, incorporación, Usuario, Alumno, Acta, AlumnoActa, autorización, Prerrequisito, evidencia, reconocimiento, Fecha, trazabilidad, Resultado |

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Identificación del diagrama](#2-identificación-del-diagrama)
3. [3. Alcance](#3-alcance)
4. [4. Fuentes y trazabilidad](#4-fuentes-y-trazabilidad)
5. [5. Nivel de representación](#5-nivel-de-representación)
6. [6. Actividades principales](#6-actividades-principales)
7. [7. Decisiones y recorridos](#7-decisiones-y-recorridos)
8. [8. Particiones y responsabilidades](#8-particiones-y-responsabilidades)
9. [9. Excepciones e interrupciones](#9-excepciones-e-interrupciones)
10. [10. Decisiones de modelado](#10-decisiones-de-modelado)
11. [11. Correspondencia UML canónica](#11-correspondencia-uml-canónica)
12. [12. Correspondencia con el modelo](#12-correspondencia-con-el-modelo)
13. [13. Criterios de validación](#13-criterios-de-validación)
14. [14. Cuestiones abiertas y estado](#14-cuestiones-abiertas-y-estado)
15. [15. Criterios canónicos de estructura y legibilidad](#15-criterios-canónicos-de-estructura-y-legibilidad)
16. [16. Guía específica de implementación](#16-guía-específica-de-implementación)
17. [17. Referencias del conjunto](#17-referencias-del-conjunto)

---

## 1. Propósito

Representar mediante un UML Activity Diagram el recorrido funcional principal y los recorridos relevantes de:

`CU-008 — Incorporar un Alumno a un Acta`.

El diagrama deberá hacer visible cómo una solicitud iniciada por un `Usuario` puede terminar en una incorporación válida o en una terminación no satisfactoria sin confundir identidad de acceso, autorización efectiva y validez funcional.

Deberá facilitar especialmente la comprensión de:

* la solicitud de incorporación por parte del `Usuario`;
* la identificación suficiente de la identidad y contexto de acceso;
* la determinación de la autorización efectiva cuando la actuación se encuentre protegida;
* la identificación de la Persona y del Alumno afectados sin crear identidades duplicadas;
* la identificación del Acta de destino y la comprobación de su disponibilidad y admisibilidad;
* la utilización del contexto concreto previamente preparado para el Acta;
* la determinación de las condiciones que deben encontrarse resueltas precisamente en el momento de incorporación;
* la separación frente a requisitos, prácticas, Examen, economía, planificación u otros hechos pertenecientes a fases posteriores;
* la comprobación de condiciones previas y Prerrequisitos únicamente cuando sean exigibles en ese momento;
* la utilización de antecedentes, reconocimientos, Documentos u otras evidencias previamente válidos sin generar implícitamente acreditaciones o reconocimientos nuevos;
* la necesidad de interrumpir la incorporación cuando antes deba completarse otro objetivo funcional autónomo;
* la determinación de Fechas funcionales necesarias para interpretar la incorporación;
* la detección de una participación funcional ya existente;
* la comprobación de que la actuación corresponde realmente a una incorporación ordinaria y no a traslado, cambio de titulación, rectificación, continuación u otro objetivo diferente;
* la constitución y contextualización de un nuevo `AlumnoActa` únicamente cuando corresponda;
* la comprobación de coherencia e interpretabilidad histórica del contexto individual;
* la consolidación de la incorporación;
* la conservación de trazabilidad e histórico funcional;
* y la determinación exclusiva de los Resultados `Incorporación realizada` e `Incorporación no realizada`.

El Activity Diagram deberá aportar claridad mediante flujo, decisiones, recorridos alternativos, terminaciones anticipadas y convergencias. No deberá convertirse en una transcripción gráfica uno a uno de `CU-008` o `PRC-003` ni introducir comportamiento nuevo.

---

## 2. Identificación del diagrama

| Campo | Valor |
|---|---|
| **Identificador** | `DA-007` |
| **Nombre** | Incorporar un Alumno a un Acta |
| **Tipo UML** | Activity Diagram |
| **Nivel** | Funcional o conceptual |
| **Elemento principal relacionado** | `CU-008 — Incorporar un Alumno a un Acta` |
| **Proceso principal relacionado** | `PRC-003 — Incorporar un Alumno a un Acta` |
| **Actor principal relacionado** | `Usuario` |
| **Actores secundarios relacionados** | No se identifica actualmente ningún actor secundario universalmente necesario |
| **Sujeto funcional afectado** | `Alumno` |
| **Representación en Visual Paradigm 17** | Ampliación 1.3 construida y contrastada según sus cierres históricos; esta edición no añade un contraste material nuevo. |

### 2.1. Justificación de existencia

La evaluación formal conforme a `DA-000` confirma que la representación aporta valor adicional porque el recorrido combina:

* varias decisiones funcionales encadenadas;
* terminaciones no satisfactorias con un mismo Resultado final;
* comprobaciones diferenciadas de identidad, autorización y validez funcional;
* condiciones cuya exigibilidad depende del momento de incorporación;
* utilización condicionada de información previa;
* posibles fronteras con otros objetivos funcionales;
* comprobación de duplicidad;
* creación condicionada de `AlumnoActa`;
* y una convergencia final hacia solo dos Resultados posibles.

La creación de `DA-007` no responde a correspondencia numérica con `CU-008`. `DA-007` utiliza el siguiente identificador disponible de la familia `DA`.

### 2.2. Objetivo gráfico principal

El recorrido nuclear deberá poder seguirse visualmente como:

`solicitud`

→ `identidad y contexto de acceso`

→ `autorización efectiva`

→ `Persona y Alumno`

→ `Acta de destino`

→ `disponibilidad y admisibilidad`

→ `contexto del Acta`

→ `condiciones exigibles y Prerrequisitos`

→ `información previa cuando corresponda`

→ `Fechas funcionales`

→ `duplicidad`

→ `naturaleza real de la actuación`

→ `constitución de AlumnoActa`

→ `contexto individual`

→ `coherencia e histórico`

→ `consolidación`

→ `trazabilidad`

→ `Resultado`.

### 2.3. Resultado funcional general

El diagrama deberá terminar únicamente en uno de estos Resultados:

* `Incorporación realizada`;
* `Incorporación no realizada`.

No se establece un tercer Resultado `pendiente` ni `indeterminado`.

Una actuación que deba continuar posteriormente después de resolver otro objetivo funcional no permanece abierta dentro de `DA-007`: el recorrido actual termina como `Incorporación no realizada` y una eventual nueva solicitud o continuación funcional deberá tratarse conforme a las fuentes responsables.

---

## 3. Alcance

### 3.1. Incluido

`DA-007` representará, con la granularidad gráfica que finalmente resulte adecuada:

* inicio de la solicitud de incorporación;
* determinación suficiente de identidad y contexto de acceso;
* comprobación de autorización efectiva cuando corresponda;
* identificación de Persona y Alumno;
* identificación del Acta de destino;
* comprobación de disponibilidad y admisibilidad del Acta;
* obtención del contexto previamente preparado para el Acta;
* determinación de las condiciones exigibles en el momento de incorporación;
* diferenciación frente a condiciones pertenecientes a fases posteriores;
* comprobación de condiciones previas y Prerrequisitos exigibles;
* utilización condicionada de información previa válida;
* detección de la necesidad de completar previamente otro objetivo funcional cuando resulte imprescindible;
* determinación de Fechas funcionales relevantes;
* comprobación de participación previa o duplicidad funcional;
* determinación de que la actuación corresponde realmente a una incorporación ordinaria;
* constitución de `AlumnoActa` cuando proceda;
* establecimiento del contexto individual inicial;
* comprobación de coherencia e interpretabilidad histórica;
* consolidación de la incorporación;
* conservación de trazabilidad e histórico funcional;
* y devolución del Resultado al `Usuario`.

### 3.2. Fuera de alcance

No deberá representar íntegramente como recorridos internos de `DA-007`:

* creación o preparación del Acta correspondiente a `PRC-002`;
* ejecución interna del alta personal general (CU-075 como complemento) o alta académica autónoma previa; sí comprende la condición inicial necesaria durante incorporación válida;
* proceso completo de reconocimiento de antecedentes correspondiente a `PRC-005`;
* acreditación completa mediante evidencia correspondiente a `PRC-013`;
* realización de prácticas;
* participación en convocatoria de Examen;
* determinación completa de la situación académica posterior;
* planificación posterior;
* generación o gestión completa de obligaciones económicas y Pagos;
* comunicaciones independientes;
* traslado entre Actas;
* cambio de titulación;
* rectificación o continuación cuando constituyan objetivos funcionales propios;
* cierre del Acta;
* mantenimiento del catálogo jerárquico de `Tipo`;
* ni decisiones técnicas de persistencia o implementación.

Cuando alguno de estos ámbitos sea relevante para decidir la incorporación, el diagrama deberá representar únicamente la necesidad, condición o Resultado funcional necesario para continuar, sin reproducir íntegramente el comportamiento especializado.

### 3.3. Frontera con creación y preparación del Acta

`DA-007` parte de un Acta ya creada y suficientemente preparada para poder evaluar una incorporación.

El diagrama podrá comprobar que el Acta dispone de contexto suficiente y admite incorporaciones, pero no deberá reconstruir, completar ni redefinir el trabajo perteneciente a `PRC-002`.

### 3.4. Frontera con reconocimiento y acreditación

La existencia de un antecedente, Documento o información declarada no deberá representarse como reconocimiento o acreditación automática.

Cuando una condición imprescindible de acceso necesite acreditación o comprobación especializada todavía no resuelta:

* `DA-007` deberá mostrar que la incorporación no puede consolidarse en ese recorrido;
* el comportamiento especializado permanecerá fuera del diagrama;
* y no se representará un retorno automático dentro de la misma ejecución únicamente para mantener abierto el flujo.

Una decisión histórica sobre otro `AlumnoActa` puede aportar información o evidencia, pero no genera un nuevo `Reconocimiento` para el destino. Conforme a `DOM-003 §6.2.2`, ese reconocimiento requiere que el nuevo `AlumnoActa` exista. Si una regla exigiera específicamente reconocimiento formal antes de incorporar, el recorrido no podrá resolverse dentro del modelo vigente sin revisar expresamente dicha regla o el destino conceptual.

### 3.5. Frontera con traslado y cambio de titulación

Una participación creada como consecuencia de un traslado o cambio de titulación conserva el significado del objetivo superior correspondiente.

`DA-007` representa únicamente la incorporación ordinaria. Si durante el recorrido se determina que la actuación pertenece realmente a otro objetivo funcional, no deberá continuar como incorporación ordinaria.

### 3.6. Frontera con hechos posteriores

La incorporación no deberá confundirse con el recorrido académico posterior de `AlumnoActa`.

Por tanto, no deberán convertirse en impedimentos de incorporación aquellas condiciones cuya satisfacción corresponda posteriormente a:

* prácticas;
* Examen;
* Resultados;
* situación académica;
* planificación;
* economía;
* cierre;
* u otros hechos posteriores.

---

## 4. Fuentes y trazabilidad

### 4.1. Fuente funcional principal

`CU-008 — Incorporar un Alumno a un Acta`.

`CU-008` conserva la responsabilidad sobre el objetivo, actor, disparador, precondiciones, flujo, alternativas, excepciones, postcondiciones y Resultados funcionales.

### 4.2. Proceso principal relacionado

`PRC-003 — Incorporar un Alumno a un Acta`.

`PRC-003` conserva la responsabilidad sobre el recorrido funcional amplio mediante el que se constituye la participación individual del Alumno en un Acta mediante `AlumnoActa`.

### 4.3. Requisitos funcionales directos

`DA-007` deberá mantener coherencia con los once requisitos funcionales directos identificados para `PRC-003` y `CU-008`.

**Estructurales:**

* `RF-ALU-007`;
* `RF-ALU-001`;
* `RF-NOR-002`;
* `RF-NOR-003`;
* `RF-CAL-001`;
* `RF-AUD-001`.

**Condicionados:**

* `RF-ALU-005`;
* `RF-DOC-003`;
* `RF-DOC-004`;
* `RF-DOC-006`;
* `RF-AUD-004`.

`RF-SEG-001 — Determinar la autorización efectiva` permanece como requisito contextual especialmente relevante para el recorrido, sin convertirse por ello en requisito nuclear de la incorporación.

La presencia de un requisito en la trazabilidad no implica una Action independiente.

### 4.4. Reglas de negocio directas

`DA-007` deberá mantener coherencia con las veintitrés reglas directas identificadas para `PRC-003` y `CU-008`.

**Estructurales:**

* `RN-ALU-013`;
* `RN-ALU-001`;
* `RN-ALU-002`;
* `RN-ALU-003`;
* `RN-NOR-003`;
* `RN-NOR-004`;
* `RN-NOR-005`;
* `RN-NOR-008`;
* `RN-CAL-001`;
* `RN-CAL-002`;
* `RN-AUD-001`;
* `RN-AUD-002`.

**Condicionadas:**

* `RN-ALU-010`;
* `RN-ALU-011`;
* `RN-DOC-001`;
* `RN-DOC-002`;
* `RN-DOC-003`;
* `RN-DOC-004`;
* `RN-DOC-005`;
* `RN-DOC-006`;
* `RN-DOC-008`;
* `RN-CAL-004`;
* `RN-AUD-006`.

Las reglas deberán justificar únicamente aquellas Actions, decisiones, guardas, convergencias o fronteras que resulten gráficamente necesarias.

### 4.5. Fuentes complementarias

Se utilizarán únicamente cuando resulte necesario para interpretar el flujo:

* `RF-000`;
* `DOM-000`;
* `DOM-001`;
* `DOM-002`;
* `DOM-003`;
* `PRC-002`;
* `PRC-005`;
* `PRC-013`;
* `CU-006`;
* `CU-007`;
* `CU-000`;
* `DA-000`;
* `NOM-001`;
* `NOM-002`;
* `ARQ-000`;
* `DS-000`.

### 4.6. Conceptos del dominio

El diagrama podrá utilizar, cuando corresponda, los conceptos vigentes:

* `Usuario`;
* Persona;
* Alumno;
* Acta;
* Titulo;
* `AlumnoActa`;
* Prerrequisito;
* Documento;
* evidencia;
* reconocimiento;
* Fecha;
* Normativa;
* Resultado;
* `Auditoria`;
* `Tipo`;
* e histórico funcional.

Su aparición no implica automáticamente clase UML, tabla, servicio, componente ni Activity Partition.

### 4.7. Cadena principal de trazabilidad

La cadena principal será:

`RN-ALU-001 / RN-ALU-002 / RN-ALU-003`

→ `RF-ALU-001`

→ `PRC-003`

→ `CU-008`

→ `DA-007`.

Esta cadena expresa trazabilidad documental y funcional, no una transformación uno a uno entre regla, requisito, proceso, caso de uso y elemento UML.

### 4.8. Responsabilidad documental

`DA-007` no definirá nuevas reglas, requisitos, actores, procesos ni conceptos del dominio. Representará gráficamente consecuencias ya justificadas por las fuentes responsables.

---

## 5. Nivel de representación

### 5.1. Nivel adoptado

El diagrama se mantendrá en nivel:

**Funcional o conceptual.**

Su finalidad es comprender decisiones, recorridos y Resultados sin comprometer todavía una solución técnica concreta.

### 5.2. Elementos excluidos del nivel actual

No deberán aparecer como elementos propios del recorrido:

* controladores;
* endpoints;
* servicios técnicos;
* repositorios;
* tablas;
* transacciones;
* `commit` o `rollback`;
* ORM;
* frameworks;
* clases de implementación;
* mecanismos físicos de persistencia;
* ni decisiones específicas de Laravel, Android, Java o cualquier tecnología futura.

### 5.3. Correspondencia con fuentes

El nivel funcional no obliga a representar cada detalle textual. Las Actions deberán agrupar responsabilidades cuando ello mejore la comprensión y deberán separarse cuando exista una decisión o frontera funcional que necesite hacerse visible.

---

## 6. Actividades principales

### 6.1. Recorrido nuclear previsto

La construcción deberá considerar inicialmente las siguientes responsabilidades funcionales, sin asumir que cada línea de `CU-008` deba convertirse literalmente en una Action independiente:

1. `Solicitar incorporación de Alumno a Acta`.
2. `Determinar identidad y contexto de acceso`.
3. `Determinar autorización efectiva`.
4. `Preparar Persona y condición de Alumno`.
5. `Identificar Acta de destino`.
6. `Comprobar disponibilidad y admisibilidad del Acta`.
7. `Obtener contexto concreto del Acta`.
8. `Determinar condiciones exigibles para la incorporación`.
9. `Comprobar condiciones y Prerrequisitos exigibles`.
10. `Utilizar información previa válida cuando corresponda`.
11. `Determinar Fechas funcionales`.
12. `Comprobar incorporación previa`.
13. `Determinar naturaleza funcional de la actuación`.
14. `Constituir participación y condición de Alumno`.
15. `Establecer contexto individual inicial`.
16. `Comprobar coherencia e histórico funcional`.
17. `Consolidar incorporación`.
18. `Conservar trazabilidad`.
19. `Determinar Resultado`.
20. `Conocer Resultado`.

### 6.2. Acciones externas del Usuario

La partición `Usuario` deberá contener, como mínimo, las actuaciones externas conceptualmente necesarias:

* `Solicitar incorporación de Alumno a Acta`;
* `Conocer Resultado de incorporación realizada`;
* `Conocer Resultado de incorporación no realizada`.

No deberán añadirse acciones del Usuario únicamente para representar datos que el Sistema puede obtener o determinar dentro del propio contexto funcional.

### 6.3. Información previa válida

`Utilizar información previa válida cuando corresponda` representa una actuación condicionada, no un ciclo obligatorio ni un proceso completo de reconocimiento o acreditación.

Cuando la información previa no resulte necesaria, el recorrido deberá continuar sin introducir una rama artificial de error.

### 6.4. Constitución frente a consolidación

`Constituir participación y condición de Alumno` y `Consolidar incorporación` deberán conservar significados diferenciados dentro del recorrido.

La constitución del contexto individual no equivale todavía al Resultado `Incorporación realizada`. Antes de la consolidación deberán haberse establecido el contexto individual necesario y la coherencia e interpretabilidad histórica exigibles.

Si la coherencia necesaria no puede alcanzarse, el recorrido deberá terminar como `Incorporación no realizada` y no deberá quedar representada funcionalmente una nueva participación consolidada.

### 6.5. Granularidad

Durante la construcción podrán agruparse Actions cuando:

* no exista una decisión relevante entre ellas;
* compartan responsabilidad funcional;
* y la agrupación mejore la legibilidad sin ocultar una frontera significativa.

No deberán agruparse Actions cuando ello haga desaparecer la diferencia entre:

* identidad y autorización;
* condiciones exigibles y condiciones posteriores;
* incorporación ordinaria y otros objetivos funcionales;
* constitución y consolidación;
* o Resultado realizado y no realizado.

---

## 7. Decisiones y recorridos

### 7.1. Decisiones principales candidatas

La representación final deberá valorar como Decision Nodes principales, en el orden funcional correspondiente:

1. `¿Contexto de acceso suficiente?`
2. `¿Autorización efectiva suficiente?`
3. `¿Está preparado el sujeto académico?`
4. `¿Acta suficientemente identificada y disponible?`
5. `¿El Acta admite la incorporación?`
6. `¿Existen condiciones exigibles en este momento?`
7. `¿Condiciones y Prerrequisitos exigibles resueltos?`
8. `¿Debe completarse previamente otro objetivo funcional?`
9. `¿Fechas funcionales coherentes?`
10. `¿Existe ya la misma participación funcional?`
11. `¿La actuación es realmente una incorporación ordinaria?`
12. `¿Contexto individual coherente e históricamente interpretable?`

No todas estas preguntas deberán necesariamente materializarse como nodos separados si durante la construcción se demuestra que una combinación mantiene íntegramente el significado y mejora la legibilidad.

### 7.2. Contexto de acceso

Después de la solicitud, el Sistema deberá determinar si existe identidad y contexto de acceso suficientes.

* `[contexto suficiente]` → continuar hacia autorización;
* `[contexto insuficiente]` → corredor de `Incorporación no realizada`.

### 7.3. Autorización

La autorización se comprobará antes de realizar actuaciones funcionales protegidas sobre la incorporación.

* `[autorización suficiente]` → continuar;
* `[autorización insuficiente]` → corredor de `Incorporación no realizada`.

Una autorización favorable no implica validez funcional posterior.

### 7.4. Identificación de Persona y Alumno

Preparar Persona inequívoca y Alumno existente o datos/facultad de su condición inicial; todavía no crear Alumno antes de superar las condiciones de incorporación. Si falta Persona, alta complementaria CU-075 bajo Gestor autorizado con retorno de identidad real. Mantener el Actor Usuario para incorporación sin conferir autoservicio académico futuro.

* `[sujeto académico preparado]` → Identificar Acta de destino.
* `[sujeto académico no preparado]` → corredor de Incorporación no realizada.

Ausencia legítima de Alumno previo no equivale a identidad insuficiente. Conflicto, información o facultad esenciales sin resolver impiden sin duplicación ni vínculo ficticio.

### 7.5. Identificación, disponibilidad y admisibilidad del Acta

El recorrido deberá distinguir conceptualmente:

* que el Acta pueda identificarse y esté disponible para ser evaluada;
* y que realmente admita la incorporación solicitada.

Ambas comprobaciones podrán representarse mediante uno o dos Decision Nodes según la legibilidad final, pero no deberán perderse semánticamente.

### 7.6. Condiciones exigibles frente a condiciones posteriores

Después de obtener el contexto del Acta, el Sistema deberá determinar qué condiciones son realmente exigibles en el momento de incorporación.

* `[existen condiciones exigibles]` → comprobar únicamente dichas condiciones y Prerrequisitos;
* `[no existen condiciones exigibles]` → continuar sin inventar comprobaciones innecesarias.

Una condición perteneciente a una fase posterior deberá quedar fuera del recorrido de bloqueo y no deberá producir `Incorporación no realizada`.

### 7.7. Información previa, acreditación y reconocimiento

Cuando exista información previa relevante podrá utilizarse únicamente conforme a su validez, vigencia, aplicabilidad y trazabilidad.

Si una condición imprescindible de acceso requiere previamente una acreditación u otro objetivo especializado todavía no resuelto:

* `[objetivo previo necesario]` → no consolidar la incorporación actual;
* `[objetivo previo no necesario o ya resuelto]` → continuar.

No se representará dentro de `DA-007` el recorrido completo del objetivo especializado.

El objetivo previo representado por esta decisión corresponde a una acreditación o comprobación posible antes de constituir el `AlumnoActa`. Un reconocimiento formal del nuevo contexto se realizará después, cuando exista su destino.

### 7.8. Fechas funcionales

Cuando la incorporación dependa de Fechas funcionales, deberá comprobarse su coherencia respecto del Acta, condiciones y Normativa aplicables.

* `[Fechas coherentes]` → continuar;
* `[Fechas incoherentes]` → corredor de `Incorporación no realizada`.

### 7.9. Participación previa

La comprobación deberá responder a si ya existe la **misma participación funcional**, no únicamente a si existe algún `AlumnoActa` relacionado con el Alumno.

* `[misma participación existente]` → no crear otro `AlumnoActa` y terminar como `Incorporación no realizada`;
* `[misma participación no existente]` → continuar.

### 7.10. Naturaleza funcional de la actuación

Después de reunir el contexto suficiente deberá comprobarse que la actuación representa realmente una incorporación ordinaria.

* `[incorporación ordinaria]` → continuar hacia la constitución de `AlumnoActa`;
* `[otro objetivo funcional]` → no consolidar y terminar como `Incorporación no realizada` dentro de CU-008.

El diagrama podrá documentar el objetivo responsable cuando resulte conocido, pero no deberá representar internamente su recorrido.

### 7.11. Coherencia del contexto individual

Después de constituir y contextualizar `AlumnoActa`, deberá comprobarse que el contexto resultante es coherente e históricamente interpretable.

* `[contexto coherente]` → consolidar incorporación;
* `[contexto incoherente o insuficientemente interpretable]` → no consolidar y utilizar el corredor no satisfactorio.

### 7.12. Recorrido satisfactorio

El recorrido satisfactorio deberá mantener el orden conceptual:

`constituir AlumnoActa`

→ `establecer contexto individual`

→ `comprobar coherencia e histórico`

→ `consolidar incorporación`

→ `conservar trazabilidad`

→ `determinar Incorporación realizada`

→ `Usuario conoce Incorporación realizada`.

### 7.13. Corredor común de terminaciones no satisfactorias

Las causas que impidan consolidar la incorporación deberán converger, cuando la legibilidad lo permita, mediante un `Merge Node` o corredor común antes de determinar:

`Incorporación no realizada`.

La convergencia deberá preservar en la documentación y trazabilidad el motivo funcional de la terminación. No deberá utilizarse un `Merge Node` para hacer desaparecer diferencias que posteriormente sean necesarias para interpretar el Resultado.

Conceptualmente, después de la convergencia podrá representarse:

`Conservar situación funcional de incorporación no realizada`

→ `Determinar Resultado de incorporación no realizada`

→ `Usuario conoce Incorporación no realizada`.

### 7.14. Ausencia de tercer Resultado

No se utilizarán como Resultados finales:

* `Incorporación pendiente`;
* `Incorporación indeterminada`.

La necesidad de resolver previamente otro objetivo no constituye un tercer Resultado del caso actual.

---

## 8. Particiones y responsabilidades

### 8.1. Estructura inicial

La representación utilizará inicialmente dos `Activity Partition`:

`Usuario | Sistema`.

Estas particiones representan responsabilidades dentro del flujo y no deberán confundirse con Actors UML.

No se establecerá relación UML `Traceability` entre el Actor canónico `Usuario` y la Activity Partition `Usuario`.

### 8.2. Activity Partition — Usuario

**Name**

`Usuario`

**Documentation**

`Agrupa las acciones externas realizadas por la identidad de acceso que inicia la solicitud de incorporación y recibe el Resultado funcional correspondiente. La partición no representa autorización universal ni sustituye la Persona o función de dominio que utiliza dicha identidad.`

Deberá contener principalmente:

* solicitud inicial;
* conocimiento del Resultado realizado;
* conocimiento del Resultado no realizado.

### 8.3. Activity Partition — Sistema

**Name**

`Sistema`

**Documentation**

`Agrupa las comprobaciones, decisiones y actuaciones funcionales mediante las que se determina si la incorporación ordinaria puede realizarse, se constituye AlumnoActa cuando corresponde y se conserva el significado histórico de la participación.`

Deberá contener el recorrido funcional de comprobación, constitución, consolidación, trazabilidad y determinación del Resultado.

### 8.4. Alumno como sujeto y no como partición

`Alumno` es el sujeto académico afectado, pero no existe actualmente una interacción externa universal y necesaria del Alumno diferente de la posible actuación de una Persona mediante el actor `Usuario`.

No deberá añadirse una partición `Alumno` únicamente porque:

* sea identificado;
* se comprueben sus condiciones;
* se utilicen antecedentes o evidencia relacionada;
* o se constituya `AlumnoActa`.

### 8.5. Gestor e Instructor

No se crearán particiones universales `Gestor` o `Instructor` únicamente porque la Persona que utiliza el `Usuario` pueda desempeñar alguna de esas funciones.

Si una fuente posterior exige una interacción externa distinta y necesaria bajo una responsabilidad diferenciada, deberá revisarse esta decisión antes de modificar el diagrama.

### 8.6. Conceptos del dominio

No se crearán Activity Partitions para:

* Persona;
* Acta;
* Titulo;
* `AlumnoActa`;
* Prerrequisito;
* Documento;
* Fecha;
* Normativa;
* reconocimiento;
* Resultado;
* `Auditoria`;
* `Tipo`;
* ni otros conceptos únicamente por intervenir en el recorrido.

### 8.7. Procesos especializados

No se crearán particiones específicas para `PRC-002`, `PRC-005`, `PRC-013` ni otros procesos documentales relacionados.

Un proceso documental no constituye automáticamente una responsabilidad UML separada dentro de un Activity Diagram.

### 8.8. Ausencia de particiones técnicas

No se crearán particiones correspondientes a aplicación, frontend, backend, controlador, servicio, repositorio, base de datos, API, servidor, Laravel, Android, Java ni cualquier otro componente técnico.

### 8.9. Criterio de suficiencia

La estructura `Usuario | Sistema` se considerará suficiente mientras permita comprender:

* quién inicia el objetivo;
* qué comprobaciones y actuaciones corresponden al Sistema;
* y cómo vuelve al Usuario el Resultado funcional.

Una tercera partición requerirá justificación funcional expresa.

---

## 9. Excepciones e interrupciones

### 9.1. Principio general

`DA-007` deberá representar únicamente aquellas terminaciones no satisfactorias necesarias para comprender el comportamiento definido por las fuentes responsables.

No deberá inventar ramas correspondientes a fallos técnicos, errores de persistencia, indisponibilidad de infraestructura, pérdida de conexión, excepciones de framework, timeout, rollback u otros comportamientos técnicos no definidos funcionalmente.

### 9.2. Causas principales de incorporación no realizada

Deberán poder conducir al corredor común de `Incorporación no realizada`, según la estructura final:

* contexto de acceso insuficiente;
* autorización insuficiente;
* Persona o Alumno no identificables suficientemente;
* Acta inexistente, indeterminada o no disponible;
* Acta que no admite incorporación;
* condición previa obligatoria no satisfecha;
* Prerrequisito exigible no satisfecho o no acreditado cuando corresponda;
* necesidad de completar previamente otro objetivo funcional imprescindible;
* Fecha funcional incoherente;
* existencia de la misma participación funcional;
* actuación con significado distinto de incorporación ordinaria;
* contexto individual incoherente o insuficientemente interpretable.

### 9.3. Condición perteneciente a una fase posterior

La detección de una condición cuya satisfacción corresponda a una fase posterior **no constituye una excepción ni una terminación no satisfactoria**.

Dicha condición deberá excluirse del conjunto de condiciones exigibles para la incorporación y el recorrido continuará.

### 9.4. Información previa válida

La existencia de información previa válida constituye un recorrido alternativo de apoyo y no una excepción.

Si puede utilizarse válidamente, el recorrido deberá regresar a la comprobación funcional correspondiente y continuar.

### 9.5. Necesidad de otro objetivo previo

Cuando sea imprescindible completar primero una acreditación u otra comprobación funcional autónoma que pueda realizarse antes de constituir `AlumnoActa`, el recorrido actual no deberá mantenerse artificialmente abierto mediante espera, bucle o reintento automático.

La incorporación actual terminará como `Incorporación no realizada`. Una actuación posterior podrá iniciar o continuar un nuevo recorrido conforme a las reglas aplicables.

### 9.6. Duplicidad

Cuando exista ya la misma participación funcional:

* no se creará otro `AlumnoActa`;
* no se modificará artificialmente el existente para simular una nueva incorporación;
* y la nueva solicitud terminará como `Incorporación no realizada`.

### 9.7. Otro objetivo funcional

Cuando se determine que la actuación corresponde realmente a traslado, cambio de titulación, rectificación, continuación u otro objetivo autónomo:

* `DA-007` no deberá continuar por el recorrido satisfactorio;
* no deberá crear un `AlumnoActa` ficticio para forzar la incorporación ordinaria;
* y el Resultado propio de CU-008 será `Incorporación no realizada`.

### 9.8. Incoherencia posterior a la constitución del contexto

Si después de constituir y contextualizar el `AlumnoActa` no puede conservarse un contexto coherente e históricamente interpretable, la incorporación no deberá consolidarse.

La representación deberá mostrar una terminación funcional, no una operación técnica de rollback.

### 9.9. Convergencia de recorridos no satisfactorios

Las terminaciones no satisfactorias deberán converger cuando compartan legítimamente el mismo Resultado y la convergencia mejore la legibilidad.

Como en los precedentes `DA-004`, `DA-005` y `DA-006`, el uso de un corredor común será correcto únicamente si el motivo de la terminación continúa siendo trazable y la convergencia no oculta diferencias funcionales relevantes.

---

## 10. Decisiones de modelado

### 10.1. Una única unidad conceptual

`DA-007` representará inicialmente una única unidad conceptual:

**incorporación ordinaria de un Alumno a un Acta**.

El recorrido es suficientemente cohesionado para mantenerse en un único Activity Diagram.

Solo se reconsiderará la división si la construcción material demuestra que la legibilidad no puede mantenerse razonablemente.

### 10.2. Dos particiones

La representación utilizará inicialmente:

`Usuario | Sistema`.

Esta decisión no crea una relación estructural entre Activity Partition y Actor UML.

### 10.3. Dos Resultados finales

El diagrama mantendrá únicamente:

* `Incorporación realizada`;
* `Incorporación no realizada`.

No se utilizará un Resultado indeterminado.

### 10.4. Corredor común de no realizado

Las causas no satisfactorias podrán confluir en un corredor común antes de determinar `Incorporación no realizada`.

La convergencia deberá simplificar el diagrama sin borrar el motivo funcional que condujo a ella.

### 10.5. Autorización y validez funcional

Una autorización favorable permite continuar, pero no implica que la incorporación sea válida.

Por ello autorización y condiciones académicas no deberán agruparse en una única decisión ambigua.

### 10.6. Condiciones posteriores

Una condición cuya satisfacción corresponda a una fase posterior no deberá bloquear el recorrido ni representarse como requisito de incorporación.

La decisión relevante es qué condición resulta **exigible ahora**, no si el Alumno ha satisfecho ya todo lo necesario para completar el Titulo.

### 10.7. Información previa y reconocimiento

La información previa podrá utilizarse cuando sea válida, vigente, aplicable y trazable.

Cuando una condición previa de acceso todavía no esté acreditada, `DA-007` mostrará que la incorporación no puede consolidarse hasta resolver esa acreditación. No representará un `Reconocimiento` formal destinado a un `AlumnoActa` que todavía no existe. El reconocimiento de condiciones del nuevo contexto pertenecerá al objetivo responsable una vez constituido ese destino.

### 10.8. Duplicidad

La existencia de un `AlumnoActa` para la misma participación funcional impide crear otro nuevo. No se modificará artificialmente el existente.

### 10.9. Otros objetivos funcionales

Traslado, cambio de titulación, rectificación, continuación u otro hecho con identidad propia no deberán representarse como incorporación ordinaria.

La derivación conceptual hacia otro objetivo no convierte ese objetivo en parte interna del diagrama.

### 10.10. Constitución y consolidación

La Action `Constituir participación y condición de Alumno` no deberá interpretarse como Resultado satisfactorio definitivo por sí sola.

La incorporación solo podrá representarse como realizada después de:

* establecer el contexto individual;
* comprobar su coherencia e interpretabilidad histórica;
* consolidar la incorporación;
* y conservar la trazabilidad necesaria.

### 10.11. Trazabilidad

`Auditoria` no sustituirá el histórico funcional y no se representará como partición independiente.

La trazabilidad deberá conservar el motivo suficiente de una terminación no satisfactoria aunque varias ramas confluyan en un mismo corredor.

### 10.12. Ausencia de concurrencia

No se identifica actualmente concurrencia funcional que justifique `Fork Node` o `Join Node`.

Las comprobaciones podrán sucederse conceptualmente sin representar paralelismo artificial.

### 10.13. Ausencia de ciclo interno obligatorio

No se establece inicialmente ningún ciclo funcional dentro de `DA-007`.

En particular:

* la consideración de información previa no exige iteración obligatoria;
* la necesidad de acreditación o comprobación previa no crea un bucle de espera;
* y una nueva solicitud posterior a la resolución de otro objetivo no forma parte de la misma ejecución del Activity Diagram.

Si durante la construcción se descubre una iteración funcional real y relevante, deberá justificarse antes de introducirla.

### 10.14. Comparación con precedentes consolidados

`DA-007` reutilizará únicamente criterios transversales ya estabilizados en diagramas anteriores:

* de `DA-004`, la regla de que una convergencia no puede borrar diferencias funcionales relevantes;
* de `DA-005`, el uso de un recorrido principalmente vertical con dos particiones y un corredor común para terminaciones no satisfactorias cuando comparten Resultado;
* de `DA-006`, la separación estricta entre objetivo principal y responsabilidades especializadas y la prohibición de transformar automáticamente conceptos de dominio en particiones.

No se trasladarán estructuras específicas de dichos diagramas cuando no existan en CU-008.

En particular, `DA-007` no necesita actualmente:

* estado indeterminado;
* Resultado independiente de comunicación;
* iteración sobre antecedentes;
* tratamiento económico propio;
* situación académica posterior dentro del mismo recorrido;
* `Fork Node`;
* `Join Node`;
* ni `Loop` UML obligatorio.

---

## 11. Correspondencia UML canónica

El diagrama se identifica como `DA-007 — Incorporar un Alumno a un Acta`. Las referencias auxiliares de las tablas sirven para trazabilidad y no forman parte del Name ni de Documentation. Se conservan las descripciones, particiones, nombres, guardas y conexiones de la definición vigente.

**Documentation exacta del diagrama:**

> Representa la incorporación solicitada por un Usuario a un Acta válida, preparando Persona y condición académica, reutilizando Alumno existente o constituyendo su condición inicial con AlumnoActa cuando procede, tras comprobar facultad y condiciones exigibles, con coherencia, histórico y Resultados realizada o no realizada sin identidades ficticias.

**Partición Sistema — Documentation exacta:**

> Agrupa las comprobaciones, decisiones y actuaciones funcionales mediante las que se determina si la incorporación ordinaria puede realizarse, se constituye AlumnoActa cuando corresponde y se conserva el significado histórico de la participación.

**Partición Usuario — Documentation exacta:**

> Agrupa las acciones externas realizadas por la identidad de acceso que inicia la solicitud de incorporación y recibe el Resultado funcional correspondiente. La partición no representa autorización universal ni sustituye la Persona o función de dominio que utiliza dicha identidad.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
|---|---|---|---|---|
| N01 | Usuario · Initial Node | Sin nombre | Representa el inicio de la interacción mediante la que un Usuario solicita incorporar un Alumno a un Acta. | A01 — Solicitar incorporación de Alumno a Acta |
| A01 | Usuario · Action | Solicitar incorporación de Alumno a Acta | El Usuario inicia el objetivo funcional solicitando incorporar un Alumno a un Acta determinada. La solicitud no implica que exista todavía AlumnoActa ni que la incorporación vaya a resultar válida. | A02 — Identificar contexto de acceso |
| A02 | Sistema · Action | Identificar contexto de acceso | Identifica suficientemente la identidad de acceso y el contexto desde el que se formula la solicitud, sin presumir todavía autorización efectiva ni validez funcional de la incorporación. | D01 — ¿Existe contexto de acceso suficiente? |
| D01 | Sistema · Decision Node | ¿Existe contexto de acceso suficiente? | Determina si la identidad de acceso y el contexto disponible permiten continuar las comprobaciones de la solicitud. Un contexto insuficiente impide ejecutar la incorporación sin convertir esa causa en un fallo técnico. | [contexto suficiente] A03 — Determinar autorización efectiva; [contexto insuficiente] M02 — Incorporación no realizada |
| A03 | Sistema · Action | Determinar autorización efectiva | Determina si el Usuario dispone de autorización efectiva suficiente para ejecutar la incorporación solicitada cuando la actuación se encuentre protegida. La autorización se mantiene diferenciada de la validez funcional de la incorporación. | D02 — ¿Autorización efectiva suficiente? |
| D02 | Sistema · Decision Node | ¿Autorización efectiva suficiente? | Separa el recorrido autorizado del recorrido en el que el Usuario carece de autorización efectiva suficiente. Una autorización favorable permite continuar, pero no implica que la incorporación resulte válida. | [autorización insuficiente] M02 — Incorporación no realizada; [autorización suficiente] A04 — Preparar Persona y condición de Alumno |
| A04 | Sistema · Action | Preparar Persona y condición de Alumno | Determina la Persona y si dispone de Alumno reutilizable; si no, prepara datos académicos propios y facultad específica de Gestor para constituir condición inicial con la incorporación válida, sin crearla anticipadamente. Si falta Persona, permite iniciar su alta complementaria según CU-075 bajo Gestor autorizado, conserva origen y retoma con identidad realmente conservada. No duplica identidad ni concede autoservicio por disponer de Usuario. | D03 — ¿Está preparado el sujeto académico? |
| D03 | Sistema · Decision Node | ¿Está preparado el sujeto académico? | Comprueba Persona inequívoca, datos suficientes y facultad para reutilizar Alumno o preparar su condición inicial con la incorporación. La ausencia legítima de Alumno previo no es identificación insuficiente; conflicto, datos o facultad esenciales no resueltos impiden continuar sin crear otra identidad para eludirlos. | [sujeto académico no preparado] M02 — Incorporación no realizada; [sujeto académico preparado] A05 — Identificar Acta de destino |
| A05 | Sistema · Action | Identificar Acta de destino | Determina inequívocamente el Acta en la que se solicita constituir la participación del Alumno, sin crear ni preparar el Acta dentro de este recorrido. | D04 — ¿Acta suficientemente identificada y disponible? |
| D04 | Sistema · Decision Node | ¿Acta suficientemente identificada y disponible? | Comprueba que el Acta existe, puede identificarse suficientemente y dispone de contexto funcional utilizable para evaluar la incorporación. | [Acta no identificada o no disponible] M02 — Incorporación no realizada; [Acta identificada y disponible] A06 — Comprobar admisibilidad del Acta |
| A06 | Sistema · Action | Comprobar admisibilidad del Acta | Comprueba si el Acta admite nuevas incorporaciones en el momento funcional correspondiente conforme a su estado, contexto y condiciones vigentes. | D05 — ¿El Acta admite la incorporación? |
| D05 | Sistema · Decision Node | ¿El Acta admite la incorporación? | Determina si el Acta puede recibir la nueva participación. La negativa no deberá resolverse alterando artificialmente el estado o las condiciones del Acta para forzar la incorporación. | [no admite incorporación] M02 — Incorporación no realizada; [admite incorporación] A07 — Obtener contexto concreto del Acta |
| A07 | Sistema · Action | Obtener contexto concreto del Acta | Obtiene el contexto académico y organizativo ya establecido para el Acta, incluyendo el Titulo, la Normativa y las condiciones relevantes para interpretar la incorporación, sin redefinir dicho contexto. | A08 — Determinar condiciones exigibles para la incorporación |
| A08 | Sistema · Action | Determinar condiciones exigibles para la incorporación | Distingue las condiciones que deben encontrarse resueltas en el momento de incorporación de aquellas cuya satisfacción corresponde a fases posteriores del recorrido académico. Las condiciones posteriores no deberán bloquear artificialmente la incorporación. | D06 — ¿Existe información previa relevante? |
| D06 | Sistema · Decision Node | ¿Existe información previa relevante? | Determina si existen antecedentes, reconocimientos, Documentos u otras evidencias previas que puedan utilizarse legítimamente para comprobar una condición exigible, sin presumir por su sola existencia que la condición se encuentra satisfecha. | [existe información previa relevante] A09 — Utilizar información previa válida; [no existe información previa relevante] M01 — Continuar comprobación de condiciones |
| A09 | Sistema · Action | Utilizar información previa válida | Utiliza únicamente la información previa que resulte válida, vigente, aplicable y trazable para la condición concreta, sin convertir automáticamente un antecedente en reconocimiento, una declaración en acreditación ni una evidencia existente en cumplimiento suficiente. | M01 — Continuar comprobación de condiciones |
| M01 | Sistema · Merge Node | Sin nombre | Continuar comprobación de condiciones Converge la rama que utiliza información previa válida con la rama en la que no existe información previa relevante, restableciendo una continuidad común para comprobar las condiciones y Prerrequisitos exigibles sin atribuir a la convergencia significado académico adicional. | A10 — Comprobar condiciones y Prerrequisitos exigibles |
| A10 | Sistema · Action | Comprobar condiciones y Prerrequisitos exigibles | Comprueba únicamente las condiciones y Prerrequisitos cuya satisfacción, acreditación o resolución resulte necesaria para que la incorporación pueda efectuarse en ese momento funcional. | D07 — ¿Se necesita previamente otro objetivo funcional? |
| D07 | Sistema · Decision Node | ¿Se necesita previamente otro objetivo funcional? | Determina si una condición imprescindible para incorporar al Alumno exige completar antes una acreditación u otra comprobación funcional independiente que pueda resolverse sin AlumnoActa de destino. DA-007 no absorbe el comportamiento interno de ese objetivo ni genera un Reconocimiento formal para un AlumnoActa todavía inexistente. | [requiere otro objetivo previo] M02 — Incorporación no realizada; [no requiere otro objetivo previo] D08 — ¿Condiciones y Prerrequisitos exigibles resueltos? |
| D08 | Sistema · Decision Node | ¿Condiciones y Prerrequisitos exigibles resueltos? | Determina si todas las condiciones y Prerrequisitos que deben encontrarse resueltos antes de la incorporación disponen de soporte suficiente conforme al contexto aplicable. No evalúa requisitos cuya satisfacción corresponda a fases posteriores. | [condiciones no resueltas] M02 — Incorporación no realizada; [condiciones resueltas] A11 — Determinar Fechas funcionales |
| A11 | Sistema · Action | Determinar Fechas funcionales | Determina la Fecha o Fechas funcionales necesarias para interpretar correctamente la incorporación, las condiciones aplicables y el contexto temporal correspondiente, manteniéndolas diferenciadas de timestamps técnicos. | D09 — ¿Fechas funcionales coherentes? |
| D09 | Sistema · Decision Node | ¿Fechas funcionales coherentes? | Comprueba que las Fechas necesarias sean compatibles con el contexto del Acta, las condiciones exigibles y la Normativa aplicable. Una incoherencia no resuelta impide consolidar la incorporación. | [Fechas incoherentes] M02 — Incorporación no realizada; [Fechas coherentes] A12 — Comprobar incorporación previa |
| A12 | Sistema · Action | Comprobar incorporación previa | Comprueba si ya existe un AlumnoActa que represente la misma participación funcional del Alumno en el Acta, distinguiendo duplicidad real de otros hechos o contextos relacionados. | D10 — ¿Existe ya la misma participación funcional? |
| D10 | Sistema · Decision Node | ¿Existe ya la misma participación funcional? | Determina si la solicitud pretende crear una participación ya representada por un AlumnoActa existente. La duplicidad impide constituir otro AlumnoActa para la misma participación y no autoriza a modificar artificialmente el existente. | [misma participación existente] M02 — Incorporación no realizada; [sin misma participación] A13 — Determinar naturaleza funcional de la actuación |
| A13 | Sistema · Action | Determinar naturaleza funcional de la actuación | Determina si la solicitud corresponde realmente a una incorporación ordinaria o si representa un traslado, cambio de titulación, rectificación, continuación u otro objetivo funcional con significado propio. | D11 — ¿La actuación es realmente una incorporación ordinaria? |
| D11 | Sistema · Decision Node | ¿La actuación es realmente una incorporación ordinaria? | Separa la incorporación ordinaria de las actuaciones con identidad funcional diferente. DA-007 no deberá ocultar otro objetivo creando un AlumnoActa como si se tratara de una incorporación ordinaria. | [otra actuación] M02 — Incorporación no realizada; [incorporación ordinaria] A14 — Constituir participación y condición de Alumno |
| A14 | Sistema · Action | Constituir participación y condición de Alumno | Revalida identidad, facultad y datos necesarios; cuando mantienen validez, reutiliza Alumno existente o constituye su condición inicial con información académica propia junto al nuevo AlumnoActa, sin imponer orden físico de escrituras. La condición inicial no se considera completada por un intento sin incorporación válida; no duplica Persona, Alumno o participación. La coherencia y conservación exigibles se comprueban antes de consolidar. | A15 — Establecer contexto individual inicial |
| A15 | Sistema · Action | Establecer contexto individual inicial | Establece en AlumnoActa únicamente el contexto individual necesario para interpretar la participación, evitando duplicar indiscriminadamente información cuya responsabilidad pertenece a Persona, Alumno, Titulo, Acta, Empresa, Centro u otros conceptos. | A16 — Comprobar coherencia e histórico funcional |
| A16 | Sistema · Action | Comprobar coherencia e histórico funcional | Comprueba que Persona, Alumno existente o condición inicial y AlumnoActa estén inequívocamente relacionados, que facultad y datos académicos propios mantengan validez y que el contexto individual e histórico permitan consolidar. Si no se ha conservado el conjunto exigible, no inventa identidades, participación o efecto completo para hacerlo coherente. | D12 — ¿Contexto individual coherente e interpretable? |
| D12 | Sistema · Decision Node | ¿Contexto individual coherente e interpretable? | Determina si el conjunto de identidad académica y AlumnoActa preparado conserva coherencia, facultad aplicable e interpretación histórica suficientes. Condición inicial o participación ausentes, parciales o indeterminadas impiden consolidar incorporación completa; no se reconstruye el pasado sólo desde datos actuales. | [contexto no coherente o no interpretable] M02 — Incorporación no realizada; [contexto coherente e interpretable] A17 — Consolidar incorporación |
| A17 | Sistema · Action | Consolidar incorporación | Consolida la participación del Alumno en el Acta una vez superadas las comprobaciones necesarias, haciendo efectiva la incorporación representada por el AlumnoActa correspondiente. | A18 — Conservar trazabilidad e histórico funcional |
| A18 | Sistema · Action | Conservar trazabilidad e histórico funcional | Conserva fundamento, Persona, Alumno reutilizado o condición inicial constituida, datos académicos propios admitidos, AlumnoActa, contexto, Fechas, actor y origen exigibles para reconstruir la incorporación y su condición académica, independientemente de Auditoria y sin reescribir participaciones anteriores. | A19 — Determinar Resultado de incorporación realizada |
| A19 | Sistema · Action | Determinar Resultado de incorporación realizada | Determina el Resultado funcional Incorporación realizada después de que la participación haya sido consolidada y su trazabilidad e histórico funcional puedan conservarse adecuadamente. | A20 — Conocer Resultado de incorporación realizada |
| A20 | Usuario · Action | Conocer Resultado de incorporación realizada | El Usuario conoce que la solicitud ha finalizado con el Resultado funcional Incorporación realizada. Este retorno constituye respuesta ordinaria actor–Sistema y no una Notificacion independiente. | F01 — Fin de incorporación realizada |
| F01 | Usuario · Activity Final Node | Sin nombre | Finaliza el recorrido correspondiente al Resultado funcional Incorporación realizada. | Sin salida |
| M02 | Sistema · Merge Node | Sin nombre | Incorporación no realizada Converge los recorridos funcionales en los que la nueva incorporación no puede consolidarse, preservando el motivo de procedencia mediante la decisión y guarda correspondientes antes de determinar el Resultado común Incorporación no realizada. | A21 — Conservar situación funcional de incorporación no realizada |
| A21 | Sistema · Action | Conservar situación funcional de incorporación no realizada | Conserva hechos conocidos y límites cuando no puede consolidarse la incorporación, sin presentar participación o condición inicial completas ficticias, ausencia absoluta de efectos o rollback supuestos. Mantiene identidad personal válidamente conservada, Alumno previo e histórico anterior; un alta personal por sí sola no convierte la Persona en Alumno. | A22 — Determinar Resultado de incorporación no realizada |
| A22 | Sistema · Action | Determinar Resultado de incorporación no realizada | Determina el Resultado funcional Incorporación no realizada después de conservar una situación coherente y trazable con la causa que impidió consolidar la nueva participación. | A23 — Conocer Resultado de incorporación no realizada |
| A23 | Usuario · Action | Conocer Resultado de incorporación no realizada | El Usuario conoce que la solicitud ha finalizado con el Resultado funcional Incorporación no realizada. El retorno no convierte la causa funcional de la terminación en una Notificacion independiente. | F02 — Fin de incorporación no realizada |
| F02 | Usuario · Activity Final Node | Sin nombre | Finaliza el recorrido correspondiente al Resultado funcional Incorporación no realizada. | Sin salida |

**Control Flows canónicos completos, sin nombre visible:**

| Origen | Destino | Guarda |
|---|---|---|
| N01 — Inicio | A01 — Solicitar incorporación de Alumno a Acta | Sin guarda |
| A01 — Solicitar incorporación de Alumno a Acta | A02 — Identificar contexto de acceso | Sin guarda |
| A02 — Identificar contexto de acceso | D01 — ¿Existe contexto de acceso suficiente? | Sin guarda |
| D01 — ¿Existe contexto de acceso suficiente? | A03 — Determinar autorización efectiva | [contexto suficiente] |
| D01 — ¿Existe contexto de acceso suficiente? | M02 — Incorporación no realizada | [contexto insuficiente] |
| A03 — Determinar autorización efectiva | D02 — ¿Autorización efectiva suficiente? | Sin guarda |
| D02 — ¿Autorización efectiva suficiente? | M02 — Incorporación no realizada | [autorización insuficiente] |
| D02 — ¿Autorización efectiva suficiente? | A04 — Preparar Persona y condición de Alumno | [autorización suficiente] |
| A04 — Preparar Persona y condición de Alumno | D03 — ¿Está preparado el sujeto académico? | Sin guarda |
| D03 — ¿Está preparado el sujeto académico? | M02 — Incorporación no realizada | [sujeto académico no preparado] |
| D03 — ¿Está preparado el sujeto académico? | A05 — Identificar Acta de destino | [sujeto académico preparado] |
| A05 — Identificar Acta de destino | D04 — ¿Acta suficientemente identificada y disponible? | Sin guarda |
| D04 — ¿Acta suficientemente identificada y disponible? | M02 — Incorporación no realizada | [Acta no identificada o no disponible] |
| D04 — ¿Acta suficientemente identificada y disponible? | A06 — Comprobar admisibilidad del Acta | [Acta identificada y disponible] |
| A06 — Comprobar admisibilidad del Acta | D05 — ¿El Acta admite la incorporación? | Sin guarda |
| D05 — ¿El Acta admite la incorporación? | M02 — Incorporación no realizada | [no admite incorporación] |
| D05 — ¿El Acta admite la incorporación? | A07 — Obtener contexto concreto del Acta | [admite incorporación] |
| A08 — Determinar condiciones exigibles para la incorporación | D06 — ¿Existe información previa relevante? | Sin guarda |
| D06 — ¿Existe información previa relevante? | A09 — Utilizar información previa válida | [existe información previa relevante] |
| A09 — Utilizar información previa válida | M01 — Continuar comprobación de condiciones | Sin guarda |
| D06 — ¿Existe información previa relevante? | M01 — Continuar comprobación de condiciones | [no existe información previa relevante] |
| M01 — Continuar comprobación de condiciones | A10 — Comprobar condiciones y Prerrequisitos exigibles | Sin guarda |
| A10 — Comprobar condiciones y Prerrequisitos exigibles | D07 — ¿Se necesita previamente otro objetivo funcional? | Sin guarda |
| D07 — ¿Se necesita previamente otro objetivo funcional? | M02 — Incorporación no realizada | [requiere otro objetivo previo] |
| D07 — ¿Se necesita previamente otro objetivo funcional? | D08 — ¿Condiciones y Prerrequisitos exigibles resueltos? | [no requiere otro objetivo previo] |
| D08 — ¿Condiciones y Prerrequisitos exigibles resueltos? | M02 — Incorporación no realizada | [condiciones no resueltas] |
| D08 — ¿Condiciones y Prerrequisitos exigibles resueltos? | A11 — Determinar Fechas funcionales | [condiciones resueltas] |
| A11 — Determinar Fechas funcionales | D09 — ¿Fechas funcionales coherentes? | Sin guarda |
| D09 — ¿Fechas funcionales coherentes? | M02 — Incorporación no realizada | [Fechas incoherentes] |
| D09 — ¿Fechas funcionales coherentes? | A12 — Comprobar incorporación previa | [Fechas coherentes] |
| A12 — Comprobar incorporación previa | D10 — ¿Existe ya la misma participación funcional? | Sin guarda |
| D10 — ¿Existe ya la misma participación funcional? | M02 — Incorporación no realizada | [misma participación existente] |
| D10 — ¿Existe ya la misma participación funcional? | A13 — Determinar naturaleza funcional de la actuación | [sin misma participación] |
| A13 — Determinar naturaleza funcional de la actuación | D11 — ¿La actuación es realmente una incorporación ordinaria? | Sin guarda |
| D11 — ¿La actuación es realmente una incorporación ordinaria? | M02 — Incorporación no realizada | [otra actuación] |
| D11 — ¿La actuación es realmente una incorporación ordinaria? | A14 — Constituir participación y condición de Alumno | [incorporación ordinaria] |
| A14 — Constituir participación y condición de Alumno | A15 — Establecer contexto individual inicial | Sin guarda |
| A15 — Establecer contexto individual inicial | A16 — Comprobar coherencia e histórico funcional | Sin guarda |
| A16 — Comprobar coherencia e histórico funcional | D12 — ¿Contexto individual coherente e interpretable? | Sin guarda |
| D12 — ¿Contexto individual coherente e interpretable? | M02 — Incorporación no realizada | [contexto no coherente o no interpretable] |
| D12 — ¿Contexto individual coherente e interpretable? | A17 — Consolidar incorporación | [contexto coherente e interpretable] |
| A17 — Consolidar incorporación | A18 — Conservar trazabilidad e histórico funcional | Sin guarda |
| A18 — Conservar trazabilidad e histórico funcional | A19 — Determinar Resultado de incorporación realizada | Sin guarda |
| A19 — Determinar Resultado de incorporación realizada | A20 — Conocer Resultado de incorporación realizada | Sin guarda |
| A20 — Conocer Resultado de incorporación realizada | F01 — Fin de incorporación realizada | Sin guarda |
| M02 — Incorporación no realizada | A21 — Conservar situación funcional de incorporación no realizada | Sin guarda |
| A22 — Determinar Resultado de incorporación no realizada | A23 — Conocer Resultado de incorporación no realizada | Sin guarda |
| A23 — Conocer Resultado de incorporación no realizada | F02 — Fin de incorporación no realizada | Sin guarda |
| A07 — Obtener contexto concreto del Acta | A08 — Determinar condiciones exigibles para la incorporación | Sin guarda |
| A21 — Conservar situación funcional de incorporación no realizada | A22 — Determinar Resultado de incorporación no realizada | Sin guarda |

La definición comprende 40 nodos, dos particiones y 50 flujos. Preparar el sujeto no constituye anticipadamente Alumno; la incorporación válida constituye o reutiliza su condición y participación, con las facultades exigibles. Los dos resultados permanecen Incorporación realizada e Incorporación no realizada, con hechos y límites sin reversión técnica supuesta.

---

## 12. Correspondencia con el modelo

### 12.1. Criterio general

La correspondencia deberá ser de significado y estructura UML:

`CU-008 ↔ DA-007`.

No se exigirá:

* paso textual = Action;
* alternativa = Decision Node;
* excepción = rama independiente;
* actor = Activity Partition;
* Resultado = Activity Final separado de forma automática.

### 12.2. XMI

Cuando exista una construcción material, el XMI podrá utilizarse para comprobar estructura, pertenencia y relaciones, pero no sustituirá la revisión visual.

---

## 13. Criterios de validación

Los criterios siguientes definen qué comprobar según el alcance. Los resultados y matrices históricos se conservan en el proyecto de trabajo; no se presentan como una nueva ejecución de pruebas o revisión material de esta copia.

### 13.2. Justificación, fuentes y nivel — criterios 1–20

1. Existe una necesidad real que justifica `DA-007`.
2. El diagrama aporta claridad adicional respecto del flujo textual de `CU-008`.
3. `CU-008 — Incorporar un Alumno a un Acta` permanece como fuente funcional principal.
4. `PRC-003 — Incorporar un Alumno a un Acta` permanece como proceso principal relacionado.
5. Los RF directos utilizados corresponden a la clasificación vigente de CU-008.
6. Las RN directas utilizadas corresponden a la clasificación vigente de CU-008.
7. Las fuentes contextuales no se elevan artificialmente a fuentes directas.
8. Los procesos especializados mantienen su responsabilidad propia.
9. `DA-004`, `DA-005` y `DA-006` se utilizan únicamente como precedentes de representación y no como fuente funcional.
10. No se introduce comportamiento únicamente por analogía con otros diagramas.
11. El nivel permanece funcional o conceptual.
12. No aparecen decisiones técnicas de implementación.
13. No aparecen controladores, servicios, repositorios, tablas, endpoints, frameworks ni mecanismos físicos de persistencia.
14. Las Actions expresan responsabilidades funcionales comprensibles.
15. La granularidad evita reproducir literalmente cada paso de CU-008 o PRC-003.
16. Los conceptos de dominio no se convierten automáticamente en Actions, particiones u Object Nodes.
17. El diagrama conserva una única unidad funcional: incorporación ordinaria de un Alumno a un Acta.
18. La creación y preparación del Acta permanecen fuera de alcance.
19. Traslado entre Actas y cambio de titulación permanecen fuera de alcance.
20. La realización de prácticas, Examen, situación académica posterior, economía, planificación y comunicaciones independientes permanecen fuera de alcance.

### 13.3. Actor, particiones y responsabilidades — criterios 21–40

21. El actor principal relacionado continúa siendo `Usuario`.
22. `Alumno` permanece como sujeto funcional afectado y no como actor secundario universal.
23. La representación utiliza exactamente dos Activity Partitions: `Usuario` y `Sistema`.
24. La Activity Partition `Usuario` no se confunde con el Actor UML canónico `Usuario`.
25. No existe relación UML `Traceability` artificial entre Actor y Activity Partition.
26. La partición `Usuario` contiene únicamente la solicitud y el conocimiento de los Resultados finales.
27. La partición `Sistema` contiene las comprobaciones, decisiones y actuaciones internas del recorrido.
28. No se crean particiones para Persona, Alumno, Acta, AlumnoActa, Documento, Fecha, Auditoria, Tipo ni otros conceptos de dominio.
29. No se crean particiones para PRC-002, PRC-005, PRC-013 ni otros procesos documentales.
30. Identidad de acceso, autorización efectiva y validez funcional permanecen diferenciadas.
31. Una autorización favorable permite continuar pero no implica incorporación válida.
32. La falta de autorización conduce a `Incorporación no realizada` sin confundirse con invalidez académica.
33. La Persona se identifica sin duplicación y Alumno se reutiliza si existe o se prepara y constituye inicialmente con la incorporación válida.
34. La identificación insuficiente no se resuelve creando artificialmente otra Persona o Alumno.
35. El Acta de destino debe estar suficientemente identificada y disponible.
36. La falta de disponibilidad del Acta no se resuelve modificando artificialmente su contexto.
37. La admisibilidad del Acta se comprueba antes de obtener su contexto concreto.
38. El actor no ejecuta comprobaciones internas que corresponden al Sistema.
39. El retorno final del Resultado cruza correctamente desde `Sistema` hacia `Usuario`.
40. La estructura de particiones permite comprender con claridad quién inicia el objetivo y qué responsabilidades corresponden al Sistema.

### 13.4. Condiciones, información previa y Prerrequisitos — criterios 41–60

41. `Obtener contexto concreto del Acta` no redefine el Acta.
42. `Determinar condiciones exigibles para la incorporación` diferencia correctamente condiciones actuales y posteriores.
43. Las condiciones posteriores no bloquean artificialmente la incorporación.
44. La información previa se utiliza únicamente cuando resulta relevante.
45. Un antecedente existente no equivale automáticamente a reconocimiento.
46. Una declaración no equivale automáticamente a acreditación.
47. Un Documento o evidencia existente no equivale automáticamente a cumplimiento suficiente.
48. M01 reúne únicamente las ramas de información previa previstas.
49. M01 no añade significado académico propio.
50. No existe un ciclo artificial para recorrer información previa.
51. `Comprobar condiciones y Prerrequisitos exigibles` evalúa solo lo necesario para incorporar en ese momento.
52. La necesidad de otro objetivo funcional se mantiene diferenciada del propio CU-008.
53. PRC-005 no se reproduce internamente.
54. PRC-013 no se reproduce internamente.
55. La necesidad de acreditación o comprobación previa conduce al recorrido no satisfactorio de la ejecución actual.
56. No se introduce un Resultado `pendiente` por necesitar otro objetivo previo.
57. Las condiciones no resueltas conducen a `Incorporación no realizada`.
58. Las Fechas funcionales permanecen diferenciadas de timestamps técnicos.
59. La coherencia temporal se comprueba contra Acta, condiciones y Normativa aplicable.
60. Una Fecha incoherente no resuelta impide consolidar la incorporación.

### 13.5. Duplicidad, naturaleza y constitución de AlumnoActa — criterios 61–80

61. La existencia de la misma participación funcional se comprueba antes de crear AlumnoActa.
62. La duplicidad real impide crear otro AlumnoActa.
63. La participación existente no se modifica artificialmente para simular una nueva incorporación.
64. La naturaleza funcional de la actuación se determina antes de constituir AlumnoActa.
65. Traslado entre Actas no se representa como incorporación ordinaria.
66. Cambio de titulación no se representa como incorporación ordinaria.
67. Rectificación, continuación u otro objetivo propio no se ocultan como incorporación ordinaria.
68. `Constituir participación y condición de Alumno` solo se alcanza por la rama `[incorporación ordinaria]`.
69. AlumnoActa relaciona inequívocamente Alumno y Acta.
70. AlumnoActa conserva identidad funcional propia respecto de otras participaciones.
71. `Constituir participación y condición de Alumno` no implica todavía Resultado realizado.
72. `Establecer contexto individual inicial` evita duplicación indiscriminada de Persona, Titulo, Acta, Empresa o Centro.
73. La coherencia del contexto individual se comprueba antes de consolidar.
74. El contexto histórico permite reconstruir quién, a qué Acta, cuándo y bajo qué condiciones se produjo la incorporación.
75. Un contexto incoherente o no interpretable conduce a M02.
76. Ningún recorrido negativo pasa por `Consolidar incorporación`.
77. La consolidación se produce después de las comprobaciones funcionales necesarias.
78. La consolidación hace efectiva la participación representada por AlumnoActa.
79. Participaciones anteriores del mismo Alumno permanecen independientes.
80. El recorrido no reescribe hechos académicos históricos de otras participaciones.

### 13.6. Trazabilidad, Resultados y terminaciones — criterios 81–100

81. `Auditoria` no sustituye el histórico funcional.
82. La trazabilidad se conserva después de consolidar y antes del Resultado satisfactorio.
83. El recorrido satisfactorio termina únicamente como `Incorporación realizada`.
84. El recorrido no satisfactorio termina únicamente como `Incorporación no realizada`.
85. No existe Resultado `Incorporación pendiente`.
86. No existe Resultado `Incorporación indeterminada`.
87. M02 recibe las ramas negativas previstas de D01, D02, D03, D04, D05, D07, D08, D09, D10, D11 y D12.
88. D06 no conduce a M02.
89. M02 es Merge Node y no Join Node.
90. M02 tiene una única salida hacia `Conservar situación funcional de incorporación no realizada`.
91. El recorrido M02 → conservar situación → determinar Resultado → conocer Resultado mantiene orden correcto.
92. La causa de la terminación sigue siendo interpretable mediante Decision, guarda y procedencia.
93. `Conservar situación funcional de incorporación no realizada` evita presentar una participación inexistente como efectiva.
94. `Determinar Resultado de incorporación no realizada` ocurre después de conservar una situación coherente.
95. El conocimiento del Resultado por Usuario no se transforma en Notificacion independiente.
96. Existen dos Activity Final diferenciados.
97. Cada Activity Final corresponde a uno de los dos Resultados definidos.
98. No se introduce una excepción genérica `Error` sin fuente funcional.
99. No se introduce una rama `Fallo técnico` sin fuente responsable.
100. Las terminaciones equivalentes convergen sin eliminar la trazabilidad de causa.

### 13.7. UML, construcción material y correspondencia — criterios 101–120

101. Existen exactamente doce Decision Nodes materiales.
102. Cada Decision Node representa una condición funcional real.
103. Las guardas son semánticas, comprensibles y coherentes entre sí.
104. Existen exactamente dos Merge Nodes materiales.
105. Los Merge Nodes representan convergencia y no sincronización.
106. No existen Fork Nodes.
107. No existen Join Nodes.
108. No existe concurrencia funcional no justificada.
109. No existe ciclo accidental.
110. Existen las veintitrés Actions previstas.
111. Existe un Initial Node material.
112. Existen dos Activity Final materiales.
113. La `Documentation` canónica de los elementos significativos está definida por esta fuente y se repite de forma controlada en la guía específica de implementación.
114. Los identificadores auxiliares Axx, Dxx, Mxx y Fxx no forman parte del Name visible.
115. El diagrama utiliza el nombre `DA-007 — Incorporar un Alumno a un Acta`.
116. El recorrido principal puede seguirse visualmente de arriba hacia abajo.
117. El corredor no satisfactorio permanece lateral y evita cruces que impidan la lectura.
118. El XMI exportado refleja suficientemente Actions, Decisions, guardas, Merge Nodes, Control Flows, particiones y finales.
119. La revisión mediante XMI complementa y no sustituye la revisión visual.
120. Las discrepancias detectadas entre la fuente canónica y su materialización Visual Paradigm/XMI se corrigen antes de considerar estabilizada la representación.

---

## 14. Cuestiones abiertas y estado

DA-007 mantiene **1.4 — Consolidado**. La identidad funcional, el nivel y las representaciones canónicas conservan sus responsabilidades. La inclusión documental no acredita una nueva inspección del modelo, imágenes o XMI ni pruebas de aplicación.

Las variantes futuras o decisiones técnicas se resuelven en sus fuentes responsables. Los criterios se verifican con evidencia propia de cada versión y alcance, sin convertir un estado documental en resultado de ejecución.

---

## 15. Criterios canónicos de estructura y legibilidad

### 15.1. Principio

La representación canónica de `DA-007 — Incorporar un Alumno a un Acta` deberá mantener visible el recorrido de incorporación ordinaria sin reproducir mecánicamente cada paso textual de `CU-008` o `PRC-003`.

### 15.2. Responsabilidades y eje funcional

Se mantienen dos `Activity Partition`: `Usuario` y `Sistema`. `Usuario` representa la solicitud y el conocimiento ordinario del Resultado; `Sistema` concentra las comprobaciones, decisiones y actuaciones internas.

El eje funcional deberá permitir reconocer contexto de acceso, autorización, Alumno, Acta y su admisibilidad, condiciones exigibles, información previa cuando corresponda, Prerrequisitos, Fechas, duplicidad, naturaleza funcional de la actuación, constitución de `AlumnoActa`, contexto individual, coherencia, consolidación, trazabilidad y Resultado.

### 15.3. Información previa y convergencias

La información previa se tratará únicamente cuando sea relevante. La convergencia correspondiente reunirá el recorrido que utiliza información previa válida con el recorrido en el que no existe información previa relevante, sin añadir significado académico propio.

Las causas que impidan consolidar una incorporación podrán converger hacia `Incorporación no realizada`, conservando interpretable la causa mediante la decisión, guarda y recorrido de procedencia.

### 15.4. Concurrencia, ciclos y finales

No existe concurrencia funcional que justifique `Fork Node` o `Join Node`. Tampoco se establece un ciclo interno obligatorio para información previa, Prerrequisitos u objetivos funcionales independientes.

Los Resultados `Incorporación realizada` e `Incorporación no realizada` deberán permanecer inequívocamente diferenciados y ser conocidos ordinariamente por el `Usuario` antes del final correspondiente.

### 15.5. Legibilidad y materialización

La disposición deberá preservar la lectura del eje principal y del recorrido no satisfactorio sin crear particiones artificiales ni alterar responsabilidades para resolver problemas geométricos.

El orden espacial y los pasos de construcción se conservan separados de la definición semántica; los elementos y conexiones canónicos se consultan en §11. La guía podrá repetir la definición canónica necesaria para una construcción autocontenida, sin convertirse en fuente semántica independiente.

---

## 16. Guía específica de implementación

Las instrucciones operativas, disposición y checkpoints de construcción se conservan en el proyecto de trabajo. La definición semántica y la Documentation permanecen en este documento y sus fuentes responsables. El modelo editable, imágenes y XMI son materializaciones o evidencias, sin adquirir autoridad funcional independiente.

---



## 17. Referencias del conjunto

- [CU-008](../../../05-casos-uso/CU-03-alumnos-instructores/CU-008-Incorporar-un-Alumno-a-un-Acta.md).
- [CU-009](../../../05-casos-uso/CU-05-actas/CU-009-Crear-y-preparar-un-Acta.md).
- [PRC-002](../../../04-procesos/PRC-002-Crear-y-Preparar-un-Acta.md).
- [PRC-003](../../../04-procesos/PRC-003-Incorporar-un-Alumno-a-un-Acta.md).
- [Dominio](../../../02-dominio/README.md).
- [Requisitos](../../../03-requisitos/README.md).


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
