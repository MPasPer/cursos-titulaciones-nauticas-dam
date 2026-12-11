# DA-006 — Cambiar de titulación

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-006 — Cambiar de titulación.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ------- |
| **Documento** | Cambiar de titulación |
| **Identificador** | `DA-006` |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-10 |
| **Última revisión** | 2026-09-22 |
| **Descripción** | Representa mediante UML Activity Diagram el recorrido funcional mediante el que un Gestor gestiona el cambio de titulación de un Alumno hacia un Titulo diferente, comprobando las condiciones aplicables al nuevo contexto, tratando los antecedentes académicos conforme a su validez, aplicabilidad, acreditación y reconocimiento cuando corresponda, conservando íntegramente la trayectoria anterior y determinando los Resultados funcionales del cambio. |
| **Documentos relacionados** | `DA-000`, `CU-007`, `PRC-009`, `PRC-001`, `PRC-003`, `PRC-005`, `PRC-007`, `PRC-008`, `PRC-013`, `PRC-015`, `RF-000`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `CU-000`, `NOM-001`, `NOM-002`, `ARQ-000`, `DS-000` |
| **Dependencias** | Comportamiento funcional definido por `CU-007 — Cambiar de titulación` y recorrido funcional definido por `PRC-009 — Gestionar un cambio de titulación`, junto con los requisitos, reglas de negocio y conceptos de dominio vigentes aplicables |
| **Palabras clave** | actividad, cambio de titulación, Gestor, Alumno, Titulo, contexto académico, antecedente, reconocimiento, acreditación, Prerrequisito, Normativa, AlumnoActa, Fecha, Documento, economía, trazabilidad, Resultado |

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

`CU-007 — Cambiar de titulación`.

El diagrama deberá facilitar especialmente la comprensión de:

* la solicitud del cambio por parte del `Gestor`;
* la identificación inequívoca del `Alumno`;
* la identificación del contexto académico anterior;
* la determinación del Titulo anterior cuando resulte necesaria para interpretar o reconstruir correctamente el cambio;
* la identificación del nuevo `Titulo`;
* la comprobación de que el nuevo Titulo es diferente del correspondiente al contexto de titulación anterior;
* la determinación de que la actuación constituye realmente un cambio de titulación y no un traslado entre Actas del mismo Titulo, una incorporación ordinaria u otro objetivo diferente;
* la comprobación de la autorización efectiva cuando corresponda;
* la identificación de las condiciones aplicables al nuevo Titulo;
* la diferenciación entre condiciones necesarias para permitir el cambio y condiciones cuya exigibilidad corresponde a fases posteriores para la obtención del Titulo;
* la comprobación de los `Prerrequisitos` exigibles;
* la determinación de la `Normativa` aplicable cuando corresponda;
* la identificación de antecedentes académicos potencialmente aprovechables;
* el tratamiento individual de dichos antecedentes mediante las comprobaciones de validez y aplicabilidad;
* la acreditación mediante evidencia cuando resulte necesaria;
* la utilización de reconocimiento únicamente cuando corresponda y exista soporte funcional suficiente;
* la conservación de prácticas, Resultados, requisitos satisfechos y demás hechos académicos dentro de su contexto histórico original;
* la constitución, cuando corresponda, de un `AlumnoActa` propio del nuevo contexto, sin transformar retroactivamente una participación anterior;
* la conservación íntegra del contexto académico anterior;
* la determinación de las Fechas funcionales propias del cambio;
* la comprobación de documentación y evidencia exigibles;
* la identificación de consecuencias económicas cuando existan, sin absorber la gestión económica completa;
* la comprobación de que se reúnen las condiciones necesarias para efectuar el cambio;
* la consolidación funcional del cambio;
* la determinación posterior de la situación académica del nuevo contexto cuando corresponda;
* la comprobación de coherencia global;
* la conservación de trazabilidad e histórico funcional;
* y la determinación de los Resultados finales `Cambio de titulación realizado` y `Cambio de titulación no realizado`.

El Activity Diagram deberá hacer visible especialmente el principio según el cual:

**cambiar de titulación no significa modificar retroactivamente el contexto académico anterior ni copiar automáticamente sus efectos hacia el nuevo Titulo.**

El recorrido deberá mantener diferenciada la cadena conceptual:

`antecedente existente`

→ `antecedente potencialmente aprovechable`

→ `antecedente válido`

→ `antecedente aplicable al nuevo contexto`

→ `antecedente acreditado cuando resulte necesario`

→ `antecedente reconocido cuando corresponda`

→ `antecedente utilizable`.

La existencia de un antecedente no deberá representarse gráficamente como satisfacción automática de una condición del nuevo Titulo.

El diagrama deberá representar gráficamente este comportamiento sin sustituir a:

* `CU-007` como fuente responsable del objetivo de interacción con el Sistema;
* `PRC-009` como fuente responsable del recorrido funcional amplio del cambio de titulación;
* `RF-000` como fuente responsable de los requisitos funcionales;
* `DOM-002` como fuente responsable de las reglas de negocio;
* ni `DOM-001` y `DOM-003` como fuentes responsables del significado conceptual del dominio.

`DA-006` deberá aportar claridad adicional mediante:

* flujo;
* decisiones;
* alternativas;
* convergencias;
* iteración sobre antecedentes;
* interrupciones;
* Resultados;
* y visualización de las fronteras funcionales,

sin convertirse en una transcripción gráfica uno a uno de las fuentes textuales.

---

## 2. Identificación del diagrama

| Campo | Valor |
| ------------------------------------------ | ------- |
| **Identificador** | `DA-006` |
| **Nombre** | Cambiar de titulación |
| **Tipo UML** | Activity Diagram |
| **Nivel** | Funcional o conceptual |
| **Elemento principal relacionado** | `CU-007 — Cambiar de titulación` |
| **Proceso principal relacionado** | `PRC-009 — Gestionar un cambio de titulación` |
| **Actor principal relacionado** | `Gestor` |
| **Actores secundarios relacionados** | No se identifica actualmente ningún actor secundario universalmente necesario |
| **Sujeto funcional afectado** | `Alumno` |
| **Representación en Visual Paradigm 17** | Construida, revisada visualmente y contrastada mediante XMI |

### 2.1. Objetivo gráfico principal

El objetivo gráfico de `DA-006` es representar:

**cómo una solicitud de cambio de titulación puede recorrer las comprobaciones, decisiones y actuaciones necesarias hasta producir un cambio válido hacia un Titulo diferente o un Resultado no satisfactorio, conservando siempre la integridad histórica del contexto anterior.**

El diagrama deberá permitir seguir visualmente, con la granularidad que finalmente se adopte:

`solicitud`

→ `identificación del Alumno y contexto`

→ `identificación del nuevo Titulo`

→ `comprobación de que la actuación es un cambio de titulación`

→ `condiciones y autorización`

→ `Prerrequisitos y Normativa`

→ `antecedentes`

→ `validez y aplicabilidad`

→ `acreditación y reconocimiento cuando correspondan`

→ `determinación del nuevo contexto`

→ `conservación del contexto anterior`

→ `Fechas, documentación y consecuencias`

→ `comprobación de condiciones necesarias`

→ `consolidación`

→ `situación académica posterior cuando corresponda`

→ `coherencia global`

→ `trazabilidad`

→ `Resultado`.

### 2.2. Elemento funcional principal

El elemento funcional principal representado es:

`cambio de titulación de un Alumno hacia un Titulo diferente`.

No deberá confundirse con:

* traslado entre Actas correspondientes al mismo Titulo;
* incorporación ordinaria de un Alumno a un Acta;
* reconocimiento de antecedentes como objetivo independiente;
* acreditación mediante evidencia como objetivo independiente;
* determinación completa de la situación académica;
* gestión económica completa;
* gestión de comunicaciones;
* emisión del Titulo;
* ni cierre de Acta.

Estos comportamientos podrán:

* condicionar el cambio;
* proporcionar Resultados necesarios;
* resultar provocados por el cambio;
* o quedar relacionados con él,

pero no deberán absorberse automáticamente dentro de `DA-006`.

### 2.3. Actor principal relacionado

El actor principal relacionado es:

`Gestor`.

Su presencia identifica quién persigue el objetivo funcional representado por el caso de uso.

La asociación funcional del `Gestor` con el cambio de titulación no implica:

* autorización universal;
* validez automática de cualquier solicitud;
* capacidad para alterar las condiciones del nuevo Titulo;
* capacidad para considerar satisfechos Prerrequisitos sin soporte suficiente;
* capacidad para reconocer antecedentes implícitamente;
* ni capacidad para sustituir los procesos especializados relacionados.

La autorización efectiva de cada actuación deberá mantenerse diferenciada de la identidad funcional del actor.

### 2.4. Sujeto funcional afectado

El sujeto académico afectado es:

`Alumno`.

El Alumno deberá conservar la misma identidad académica antes y después del cambio.

El Alumno no deberá convertirse automáticamente en actor o partición únicamente porque:

* su contexto de titulación cambie;
* sus antecedentes sean evaluados;
* sus prácticas o Resultados puedan resultar relevantes;
* pueda existir documentación relacionada;
* pueda constituirse un nuevo `AlumnoActa`;
* o puedan existir consecuencias económicas.

Mientras no exista una interacción externa necesaria del Alumno definida por una fuente responsable, la representación funcional prevista utilizará las responsabilidades `Gestor` y `Sistema`.

### 2.5. Resultado funcional general

El recorrido deberá terminar únicamente en uno de los Resultados funcionales previstos por `CU-007`:

* `Cambio de titulación realizado`;
* `Cambio de titulación no realizado`.

No se establece:

`Cambio de titulación indeterminado`.

Cuando el recorrido concluya satisfactoriamente deberá poder determinarse una situación en la que:

* el Alumno sea identificable inequívocamente;
* el nuevo Titulo sea diferente del correspondiente al contexto de titulación anterior;
* el contexto anterior permanezca conservado;
* las condiciones necesarias para permitir el cambio hayan sido comprobadas;
* los Prerrequisitos exigibles hayan sido comprobados;
* la Normativa aplicable haya sido considerada cuando corresponda;
* los antecedentes permanezcan en su contexto original;
* únicamente produzcan efectos aquellos antecedentes que resulten válidos y aplicables;
* exista acreditación y reconocimiento cuando sean necesarios;
* las prácticas y Resultados históricos no hayan sido recreados o modificados para adaptarlos al nuevo contexto;
* exista un `AlumnoActa` propio cuando el nuevo contexto implique participación en una Acta;
* las Fechas funcionales propias del cambio permanezcan diferenciadas de las Fechas históricas;
* las consecuencias documentales y económicas permanezcan correctamente diferenciadas;
* el cambio haya sido consolidado conforme al recorrido funcional;
* la situación académica del nuevo contexto pueda determinarse posteriormente cuando corresponda;
* exista coherencia global;
* y se conserve trazabilidad funcional suficiente.

Un recorrido no satisfactorio no deberá producir una representación falsa de cambio efectivo.

---

## 3. Alcance

### 3.1. Incluido

`DA-006` deberá representar, con la granularidad gráfica que resulte adecuada:

* inicio de la solicitud de cambio de titulación;
* identificación del Alumno;
* identificación del contexto académico anterior;
* determinación del Titulo anterior cuando resulte necesaria para interpretar o reconstruir el cambio;
* identificación del nuevo Titulo;
* comprobación de que el nuevo Titulo es diferente del correspondiente al contexto anterior;
* determinación de que la actuación solicitada constituye realmente un cambio de titulación;
* diferenciación respecto del traslado entre Actas del mismo Titulo y de otras actuaciones incompatibles;
* comprobación de autorización efectiva cuando resulte necesaria;
* identificación de condiciones del nuevo Titulo;
* diferenciación entre condiciones de acceso o cambio y condiciones posteriores de obtención;
* comprobación de Prerrequisitos exigibles;
* determinación de Normativa aplicable cuando corresponda;
* identificación de antecedentes académicos potencialmente aprovechables;
* tratamiento iterativo individual de antecedentes cuando exista más de uno;
* comprobación de validez;
* comprobación de aplicabilidad al nuevo contexto;
* determinación de necesidad de acreditación;
* utilización del Resultado de acreditación cuando corresponda;
* determinación de necesidad de reconocimiento;
* utilización del Resultado de reconocimiento cuando corresponda;
* conservación de prácticas, Resultados, requisitos y otros hechos históricos;
* determinación del nuevo contexto de participación;
* constitución de un nuevo `AlumnoActa` únicamente cuando corresponda;
* conservación del contexto académico anterior;
* determinación de Fechas funcionales propias del cambio;
* tratamiento condicionado de Documentos y evidencia;
* tratamiento condicionado de consecuencias económicas;
* comprobación de que se encuentran satisfechas las condiciones necesarias para efectuar el cambio;
* consolidación funcional del cambio;
* determinación posterior de la situación académica cuando corresponda;
* comprobación de coherencia global;
* conservación de trazabilidad e histórico funcional;
* y finalización mediante el Resultado funcional correspondiente.

### 3.2. Fuera de alcance

No deberá representar íntegramente como recorridos internos de `DA-006`:

* la definición o modificación de condiciones del Titulo correspondiente a `PRC-001`;
* la incorporación ordinaria completa definida por `PRC-003`;
* el proceso completo de reconocimiento definido por `PRC-005`;
* la determinación completa de la situación académica definida por `PRC-007`;
* el traslado entre Actas del mismo Titulo definido por `PRC-008`;
* la acreditación completa mediante evidencia definida por `PRC-013`;
* la gestión completa de obligaciones económicas y Pagos definida por `PRC-015`;
* la emisión del Titulo;
* el cierre de Acta;
* la gestión general de comunicaciones;
* ni otras responsabilidades especializadas ajenas al objetivo directo del cambio de titulación.

Cuando alguno de estos ámbitos resulte necesario, el diagrama deberá representar únicamente:

* la decisión o necesidad relevante;
* la utilización funcional de la responsabilidad especializada cuando proceda;
* y el Resultado necesario para continuar,

sin reproducir internamente todo su comportamiento.

### 3.3. Frontera con el traslado entre Actas

Cuando la actuación solicitada consista únicamente en cambiar la participación del Alumno entre Actas correspondientes al mismo Titulo:

`DA-006`

no deberá continuar artificialmente el recorrido como si existiera un cambio de titulación.

El cambio de titulación exige:

**nuevo Titulo diferente del correspondiente al contexto de titulación anterior.**

La utilización de `AlumnoActaTraslado` no deberá emplearse para representar un cambio entre Títulos diferentes.

### 3.4. Frontera con la incorporación ordinaria

La creación eventual de un `AlumnoActa` en el nuevo contexto no convierte por sí sola el comportamiento en una incorporación ordinaria independiente.

En `DA-006`, cuando dicha participación sea necesaria, deberá interpretarse dentro del objetivo superior:

**constituir correctamente el nuevo contexto derivado del cambio de titulación.**

Cuando no exista realmente un contexto anterior desde el que se produzca un cambio, deberá revisarse si la actuación corresponde a incorporación ordinaria y no a `CU-007`.

### 3.5. Frontera con el reconocimiento

El cambio de titulación deberá poder identificar antecedentes potencialmente aprovechables.

No deberá representar:

`antecedente existente`

como equivalente automático a:

`antecedente reconocido`.

El recorrido deberá mantener, cuando corresponda, la distinción:

`antecedente potencialmente aprovechable`

→ `antecedente válido`

→ `antecedente aplicable`

→ `¿requiere reconocimiento?`

→ `Resultado del reconocimiento`

→ `antecedente utilizable`.

El proceso completo de reconocimiento permanece fuera del alcance del diagrama.

### 3.6. Frontera con la acreditación mediante evidencia

La existencia de información declarada o de un Documento no deberá representarse automáticamente como acreditación suficiente.

Cuando una condición o antecedente requiera acreditación formal, `DA-006` deberá representar únicamente:

* que la acreditación resulta necesaria;
* la utilización del comportamiento especializado correspondiente;
* y el Resultado necesario para continuar.

No deberá reproducirse íntegramente `PRC-013` dentro del diagrama.

### 3.7. Frontera con la situación académica

La situación académica del contexto anterior deberá permanecer conservada como hecho histórico propio.

No deberá copiarse automáticamente hacia el nuevo contexto.

Cuando exista un nuevo `AlumnoActa` cuya situación académica deba determinarse, el recorrido deberá reflejar que dicha determinación se produce:

**después de constituir o consolidar el nuevo contexto cuando corresponda**

y mediante la responsabilidad funcional especializada.

### 3.8. Frontera económica

El cambio de titulación podrá producir consecuencias económicas.

No todo cambio deberá producir automáticamente:

* `ObligacionEconomica`;
* Pago;
* devolución;
* compensación;
* diferencia;
* ajuste;
* `ApunteContable`;
* ni otra consecuencia económica concreta.

Cuando existan consecuencias económicas, deberán permanecer diferenciadas del cambio de titulación y tratarse mediante el ámbito responsable.

### 3.9. Frontera documental e histórica

La conservación de trazabilidad no deberá interpretarse como dependencia exclusiva de `Auditoria`.

El diagrama deberá preservar conceptualmente la responsabilidad de conservar:

* contexto anterior;
* hechos académicos anteriores;
* procedencia de antecedentes;
* reconocimientos utilizados;
* Fechas funcionales;
* Documentos y evidencia relevantes;
* condiciones comprobadas;
* Normativa aplicable cuando corresponda;
* consecuencias derivadas;
* y nuevo contexto constituido.

`Auditoria` podrá complementar dicha trazabilidad, pero no sustituir el histórico funcional mantenido por los conceptos responsables del dominio.

---

## 4. Fuentes y trazabilidad

### 4.1. Fuente funcional principal

La fuente funcional principal de `DA-006` es:

`CU-007 — Cambiar de titulación`.

`CU-007` mantiene la responsabilidad sobre:

* objetivo funcional;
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
* conceptos del dominio implicados;
* y fronteras funcionales del caso.

`DA-006` deberá representar las consecuencias gráficas necesarias de estas decisiones sin redefinirlas.

### 4.2. Proceso principal relacionado

El proceso principal relacionado es:

`PRC-009 — Gestionar un cambio de titulación`.

`PRC-009` aporta el recorrido funcional amplio mediante el que:

* se identifica el Alumno y el contexto del cambio;
* se comprueba que el nuevo Titulo es diferente;
* se determinan condiciones y Prerrequisitos;
* se tratan antecedentes académicos;
* se preserva la trayectoria anterior;
* se constituye el nuevo contexto cuando corresponde;
* se consolidan los efectos válidos del cambio;
* y se mantiene la reconstrucción histórica posterior.

El diagrama no deberá convertir cada paso del proceso en una Action obligatoria.

### 4.3. Requisitos funcionales directos

`DA-006` mantendrá trazabilidad con los requisitos directos identificados por `CU-007`:

#### 4.3.1. Directos estructurales

* `RF-ALU-003`;
* `RF-ALU-001`;
* `RF-NOR-003`;
* `RF-CAL-001`;
* `RF-AUD-001`;
* `RF-AUD-003`.

#### 4.3.2. Directos condicionados

* `RF-ALU-005`;
* `RF-PRA-007`;
* `RF-NOR-001`;
* `RF-NOR-002`;
* `RF-ECO-008`;
* `RF-AUD-004`.

La relación con estos requisitos justifica comportamiento y decisiones del recorrido, pero no implica una transformación uno a uno entre requisito y elemento UML.

### 4.4. Requisitos contextuales

Como requisitos contextuales relevantes se mantienen:

* `RF-TIT-001`;
* `RF-TIT-002`;
* `RF-TIT-003`;
* `RF-ALU-004`;
* `RF-ALU-006`;
* `RF-DOC-003`;
* `RF-DOC-004`;
* `RF-SEG-001`.

Estos requisitos deberán utilizarse únicamente cuando su ámbito resulte necesario para interpretar correctamente una decisión o frontera del diagrama.

### 4.5. Reglas de negocio directas

#### 4.5.1. Directas estructurales

* `RN-ALU-006`;
* `RN-ALU-007`;
* `RN-TIT-002`;
* `RN-ALU-002`;
* `RN-ALU-003`;
* `RN-NOR-005`;
* `RN-CAL-001`;
* `RN-CAL-002`;
* `RN-AUD-001`;
* `RN-AUD-002`;
* `RN-AUD-005`.

#### 4.5.2. Directas condicionadas

* `RN-ALU-001`;
* `RN-NOR-008`;
* `RN-ALU-010`;
* `RN-ALU-011`;
* `RN-NOR-001`;
* `RN-NOR-002`;
* `RN-NOR-003`;
* `RN-NOR-004`;
* `RN-PRA-008`;
* `RN-ECO-010`;
* `RN-AUD-006`.

Estas reglas podrán justificar:

* decisiones;
* guardas;
* interrupciones;
* continuidad de recorridos;
* y condiciones de Resultado,

pero no deberán convertirse automáticamente en nodos de decisión independientes cuando varias puedan resolverse mediante una única decisión funcional comprensible.

### 4.6. Reglas contextuales

Como reglas contextuales relevantes se mantienen:

* `RN-TIT-001`;
* `RN-TIT-003`;
* `RN-TIT-004`;
* `RN-ALU-008`;
* `RN-ALU-009`;
* `RN-PRA-006`;
* `RN-PRA-007`;
* `RN-ALU-012`;
* `RN-DOC-003`;
* `RN-DOC-006`;
* `RN-AUD-007`;
* `RN-SEG-001`.

Su utilización deberá quedar limitada a los aspectos realmente necesarios del comportamiento representado.

### 4.7. Procesos relacionados

Además de `PRC-009`, deberán considerarse como procesos relacionados:

* `PRC-001` — condiciones del Titulo;
* `PRC-003` — incorporación de un Alumno a una Acta;
* `PRC-005` — reconocimiento de antecedentes académicos;
* `PRC-007` — determinación de situación académica;
* `PRC-008` — traslado entre Actas;
* `PRC-013` — acreditación de un requisito mediante evidencia;
* `PRC-015` — gestión económica.

Su relación con `DA-006` no implica incorporar íntegramente sus recorridos al diagrama.

### 4.8. Fuentes de dominio

Deberán utilizarse como fuentes responsables del significado conceptual, según corresponda:

* `DOM-000 — Mapa de dominio`;
* `DOM-001 — Glosario de dominio`;
* `DOM-002 — Reglas de negocio del dominio`;
* `DOM-003 — Modelo conceptual del dominio`.

Estas fuentes deberán impedir que el Activity Diagram redefina por conveniencia gráfica conceptos como:

* Alumno;
* Titulo;
* Acta;
* AlumnoActa;
* antecedente;
* reconocimiento;
* Prerrequisito;
* Practica;
* Resultado;
* Fecha;
* Documento;
* Normativa;
* Auditoria;
* y demás conceptos relacionados.

### 4.9. Fuentes de gobierno y UML

La construcción y revisión de `DA-006` deberá respetar además:

* `DA-000 — Marco de diagramas de actividad`;
* `CU-000 — Marco general de casos de uso`;
* `NOM-001 — Nomenclatura documental`;
* `NOM-002 — Nomenclatura de diseño y UML`;
* `ARQ-000`;
* y `DS-000` únicamente para mantener la separación de responsabilidades entre Activity Diagram y Sequence Diagram.

### 4.10. Relación con DS-007

`DS-007 — Cambiar de titulación` ha sido construido y revisado como Sequence Diagram complementario del mismo comportamiento funcional.

Su elaboración se ha mantenido independiente de la estructura material de `DA-006` y no ha aplicado correspondencias mecánicas:

* Action → mensaje;
* Decision Node → Combined Fragment;
* Control Flow → mensaje;
* ni Activity Partition → lifeline.

La revisión final de `DS-007` ha confirmado coherencia semántica con `DA-006` respecto de:

* actor `Gestor`;
* cambio hacia un Titulo diferente;
* conservación íntegra del contexto académico anterior;
* condiciones aplicables al nuevo Titulo;
* autorización condicionada;
* tratamiento individual de antecedentes;
* diferenciación entre validez, aplicabilidad, acreditación y reconocimiento;
* participación en Acta únicamente cuando corresponde;
* Fechas funcionales;
* tratamientos documental y económico condicionados;
* comprobación de condiciones necesarias;
* consolidación del cambio;
* situación académica posterior cuando corresponde;
* coherencia global;
* trazabilidad e histórico funcional;
* y los dos Resultados finales permitidos.

No se ha identificado ninguna corrección funcional procedente de `DS-007` que obligue a modificar `DA-006`.

Por tanto:

**DA-006 ↔ DS-007 = coherencia semántica revisada.**

**propagación correctiva DS-007 → DA-006 = no necesaria.**

**actualización realizada = estado y trazabilidad documental, sin cambio funcional ni UML del Activity Diagram.**

### 4.11. Principio de trazabilidad

Toda Action, decisión, guarda, excepción o recorrido relevante incorporado a `DA-006` deberá poder justificarse mediante una fuente vigente.

El diagrama no deberá introducir por sí mismo:

* nuevos requisitos;
* nuevas reglas;
* nuevos actores;
* nuevas entidades de dominio;
* nuevas responsabilidades especializadas;
* ni decisiones de implementación.

---

## 5. Nivel de representación

### 5.1. Nivel adoptado

`DA-006` pertenecerá al nivel:

**Funcional o conceptual**.

Su objetivo será representar el comportamiento necesario para comprender el cambio de titulación desde la perspectiva funcional del Sistema y del actor, sin comprometer todavía una solución técnica concreta.

### 5.2. Elementos admisibles

Podrán representarse:

* actuaciones del `Gestor`;
* responsabilidades funcionales del `Sistema`;
* comprobaciones;
* decisiones;
* guardas;
* alternativas;
* convergencias;
* iteraciones funcionales;
* utilización de Resultados de responsabilidades especializadas;
* interrupciones;
* conservación de información funcional;
* consolidación funcional;
* comprobación de coherencia;
* trazabilidad;
* y Resultados.

### 5.3. Elementos que no deberán anticiparse

No deberán incorporarse por iniciativa del diagrama:

* controladores;
* servicios técnicos;
* repositorios de implementación;
* endpoints;
* rutas;
* API;
* consultas SQL;
* tablas físicas;
* transacciones técnicas;
* mecanismos de bloqueo;
* colas;
* workers;
* eventos técnicos;
* frameworks;
* clases Laravel;
* componentes Android;
* clases Java;
* ni cualquier otro mecanismo de implementación todavía no adoptado por las fuentes responsables.

### 5.4. Granularidad prevista

La granularidad deberá mantenerse en el nivel de acciones funcionales comprensibles.

No deberá representarse cada comprobación documental o cada regla individual como una Action distinta cuando puedan agruparse sin pérdida de significado.

Al mismo tiempo, no deberán agruparse dentro de una única Action decisiones cuya separación resulte necesaria para comprender:

* por qué puede continuar o terminar el cambio;
* qué antecedente puede utilizarse;
* cuándo se requiere acreditación;
* cuándo se requiere reconocimiento;
* cuándo puede constituirse el nuevo contexto;
* cuándo puede consolidarse el cambio;
* y por qué se obtiene uno u otro Resultado.

La granularidad definitiva se cerrará durante §§6–7 y se contrastará durante la planificación de la construcción en Visual Paradigm 17.

### 5.5. Responsabilidades previstas

En el nivel funcional actual se prevén dos responsabilidades principales:

* `Gestor`;
* `Sistema`.

No se prevé una partición `Alumno` mientras no exista una interacción funcional externa necesaria del Alumno durante el recorrido.

Los procesos especializados relacionados no deberán convertirse automáticamente en particiones separadas.

### 5.6. Correspondencia con la madurez documental

El nivel funcional o conceptual resulta coherente porque:

* `CU-007` se encuentra suficientemente desarrollado y en revisión;
* `PRC-009` define el recorrido funcional relacionado;
* existen requisitos y reglas vigentes que justifican las decisiones principales;
* todavía no se pretende fijar diseño técnico o implementación;
* y se necesita comprender gráficamente un recorrido con numerosas decisiones, alternativas, excepciones e iteración sobre antecedentes.

Por tanto:

**nivel funcional o conceptual = adecuado para DA-006.**

---

## 6. Actividades principales

### 6.1. Criterio general de selección

Las actividades de `DA-006` deberán representar unidades funcionales suficientemente significativas para comprender el cambio de titulación.

No deberá existir correspondencia uno a uno entre:

* pasos de `CU-007`;
* pasos de `PRC-009`;
* reglas de negocio;
* requisitos funcionales;
* y `Actions` UML.

La selección de actividades deberá priorizar:

* claridad del recorrido;
* decisiones que modifican realmente la continuidad;
* separación entre comprobaciones de acceso y condiciones posteriores;
* tratamiento individual de antecedentes cuando su validez, aplicabilidad, acreditación o reconocimiento condicionen el nuevo contexto;
* conservación del contexto histórico anterior;
* constitución del nuevo contexto cuando corresponda;
* consolidación del cambio;
* comprobación de coherencia global;
* trazabilidad funcional;
* y determinación del Resultado.

### 6.2. Secuencia funcional principal prevista

Como estructura base del Activity Diagram se utilizará el siguiente recorrido funcional:

1. `Solicitar cambio de titulación`.
2. `Identificar Alumno`.
3. `Identificar contexto académico anterior`.
4. `Determinar Titulo anterior cuando resulte necesario`.
5. `Identificar nuevo Titulo`.
6. `Comprobar que la actuación corresponde a un cambio de titulación`.
7. `Comprobar autorización efectiva`.
8. `Identificar condiciones aplicables al nuevo Titulo`.
9. `Diferenciar condiciones de acceso y condiciones posteriores`.
10. `Comprobar Prerrequisitos y Normativa aplicables`.
11. `Identificar antecedentes académicos potencialmente relevantes`.
12. `Evaluar antecedentes académicos`.
13. `Comprobar acreditación cuando resulte necesaria`.
14. `Comprobar reconocimiento cuando resulte necesario`.
15. `Determinar condiciones satisfechas y pendientes`.
16. `Conservar contexto académico anterior`.
17. `Determinar nuevo contexto académico`.
18. `Constituir AlumnoActa del nuevo contexto cuando corresponda`.
19. `Determinar Fechas funcionales del cambio`.
20. `Comprobar documentación y evidencia exigibles`.
21. `Determinar consecuencias económicas cuando existan`.
22. `Comprobar condiciones necesarias para efectuar el cambio`.
23. `Consolidar cambio de titulación`.
24. `Determinar situación académica del nuevo contexto cuando corresponda`.
25. `Comprobar coherencia global`.
26. `Conservar trazabilidad e histórico funcional`.
27. `Determinar Resultado`.
28. `Informar Resultado al Gestor`.

La secuencia anterior constituye una estructura funcional de referencia y no obliga a que cada elemento se represente como una `Action` independiente si durante la construcción gráfica una agrupación mejora la legibilidad sin perder significado.

### 6.3. Inicio del recorrido

El recorrido deberá comenzar en la partición:

`Gestor`

mediante la acción:

`Solicitar cambio de titulación`.

Después, el control pasará a:

`Sistema`.

La solicitud no deberá interpretarse como Resultado satisfactorio ni como autorización suficiente para ejecutar el cambio.

### 6.4. Identificación del Alumno y del contexto anterior

El Sistema deberá poder representar de forma suficientemente compacta:

* identificación inequívoca del Alumno;
* identificación del contexto académico anterior relevante;
* y determinación del Titulo anterior únicamente cuando resulte necesario para interpretar, decidir o reconstruir correctamente el cambio.

No deberá imponerse gráficamente la identificación individual del Titulo anterior cuando las fuentes permitan resolver correctamente la actuación mediante el contexto previo y el nuevo Titulo.

Cuando la identificación necesaria no pueda realizarse, el recorrido deberá terminar mediante:

`Cambio de titulación no realizado`.

### 6.5. Identificación del nuevo Titulo y clasificación de la actuación

El Sistema deberá identificar el nuevo Titulo y comprobar que la actuación solicitada constituye realmente:

`cambio de titulación`.

Esta comprobación deberá permitir diferenciar el recorrido de:

* traslado entre Actas del mismo Titulo;
* incorporación ordinaria;
* reconocimiento como objetivo independiente;
* acreditación como objetivo independiente;
* u otra actuación funcional diferente.

Cuando la actuación no pertenezca a `CU-007`, el recorrido de este Activity Diagram terminará mediante:

`Cambio de titulación no realizado`.

Esta terminación expresa únicamente el Resultado de `CU-007`; no implica que el objetivo funcional alternativo haya fallado.

### 6.6. Comprobación de autorización efectiva

Cuando la actuación requiera autorización, el Sistema deberá comprobar que el `Gestor` dispone de autorización efectiva suficiente para el cambio concreto.

Deberán mantenerse diferenciados:

`actor Gestor`

≠

`autorización efectiva para la actuación`.

Cuando la autorización resulte insuficiente, el recorrido terminará mediante:

`Cambio de titulación no realizado`.

### 6.7. Condiciones del nuevo Titulo

El recorrido deberá identificar las condiciones aplicables al nuevo Titulo y diferenciar expresamente:

* condiciones necesarias para permitir el acceso o efectuar el cambio;
* condiciones de obtención o cumplimiento posterior que no deban bloquear el cambio en ese momento.

Deberán representarse únicamente las decisiones necesarias para comprender la continuidad del flujo.

No deberá crearse una rama independiente por cada condición textual cuando varias puedan agruparse funcionalmente bajo una misma comprobación.

### 6.8. Prerrequisitos y Normativa

El Sistema deberá comprobar los Prerrequisitos exigibles y determinar la Normativa aplicable cuando corresponda.

La representación deberá permitir distinguir:

* Prerrequisito exigible y satisfecho;
* Prerrequisito exigible y no satisfecho;
* condición futura no exigible todavía;
* Normativa aplicable;
* y Normativa no aplicable al momento, ámbito o supuesto del cambio.

La falta de una condición necesaria para efectuar el cambio deberá conducir finalmente a:

`Cambio de titulación no realizado`.

### 6.9. Identificación y evaluación de antecedentes

La evaluación de antecedentes constituye uno de los recorridos funcionales principales de `DA-006`.

Cuando existan antecedentes potencialmente relevantes, deberán evaluarse individualmente o por unidad funcional equivalente.

La secuencia conceptual deberá conservar:

`antecedente existente`

→ `potencialmente aprovechable`

→ `válido`

→ `aplicable al nuevo Titulo`

→ `acreditado cuando sea necesario`

→ `reconocido cuando sea necesario`

→ `utilizable en el nuevo contexto`.

Ninguna transición de esta cadena deberá considerarse automática.

### 6.10. Repetición sobre antecedentes

Cuando existan varios antecedentes, el diagrama podrá representar un ciclo funcional equivalente a:

`Para cada antecedente potencialmente relevante`.

Dentro del ciclo deberán poder resolverse, cuando correspondan:

* validez;
* aplicabilidad;
* necesidad de acreditación;
* necesidad de reconocimiento;
* y posibilidad de utilización.

El ciclo deberá permitir continuar con el siguiente antecedente cuando uno de ellos:

* no resulte válido;
* no resulte aplicable;
* no pueda acreditarse suficientemente;
* o no disponga del reconocimiento necesario.

La inutilización de un antecedente concreto no deberá implicar automáticamente el fracaso completo del cambio si la condición relacionada puede satisfacerse por otra vía.

### 6.11. Acreditación condicionada

Cuando una condición o antecedente requiera evidencia formal, el diagrama deberá representar únicamente:

* la necesidad de acreditar;
* la utilización del Resultado del comportamiento responsable;
* y la consecuencia funcional para el recorrido.

No deberá reproducirse íntegramente dentro de `DA-006` el proceso especializado de acreditación.

Cuando la evidencia resulte insuficiente para una condición necesaria y no exista otra vía válida de satisfacción, el cambio no podrá continuar satisfactoriamente.

### 6.12. Reconocimiento condicionado

Cuando un antecedente aplicable necesite reconocimiento para producir efectos en el nuevo contexto, el diagrama deberá representar:

* determinación de la necesidad de reconocimiento;
* utilización del reconocimiento existente o del Resultado del comportamiento responsable;
* y decisión sobre la utilización posterior del antecedente.

No deberá representarse:

`antecedente aplicable`

como equivalente automático a:

`antecedente reconocido`.

### 6.13. Conservación del contexto anterior

Antes de constituir o consolidar el nuevo contexto deberá quedar funcionalmente asegurada la conservación del contexto académico anterior.

La acción podrá denominarse:

`Conservar contexto académico anterior`.

Su significado incluye la prohibición de:

* reescribir retroactivamente participaciones anteriores;
* recrear prácticas históricas;
* modificar Resultados anteriores;
* copiar automáticamente requisitos satisfechos;
* copiar la situación académica anterior;
* o transformar hechos económicos anteriores en hechos del nuevo contexto.

### 6.14. Determinación del nuevo contexto

Una vez comprobadas las condiciones relevantes, el Sistema deberá determinar cómo se representa funcionalmente el nuevo contexto de titulación.

Cuando el cambio implique participación concreta en una Acta del nuevo Titulo, deberá poder constituirse un:

`AlumnoActa`

propio del nuevo contexto.

Cuando todavía no resulte necesaria una participación concreta en una Acta, el cambio podrá conservar su nuevo contexto de titulación sin crear artificialmente un `AlumnoActa`.

### 6.15. Fechas, documentación y evidencia

El recorrido deberá permitir determinar las Fechas funcionales propias del cambio y comprobar la documentación o evidencia exigible.

Las Fechas del cambio deberán mantenerse diferenciadas de:

* Fechas de antecedentes;
* Fechas de prácticas;
* Fechas de Resultados;
* Fechas de reconocimientos;
* y marcas técnicas de auditoría.

La existencia de un Documento no deberá equivaler automáticamente a evidencia válida para el efecto pretendido.

### 6.16. Consecuencias económicas

Cuando el cambio produzca consecuencias económicas, el diagrama deberá representar únicamente:

* la identificación de su existencia;
* la necesidad de utilizar el ámbito funcional responsable;
* y el Resultado necesario para continuar cuando corresponda.

No deberá convertirse `DA-006` en un diagrama de gestión económica completa.

Cuando no existan consecuencias económicas, el recorrido deberá continuar sin crear artificialmente obligaciones, Pagos, compensaciones o apuntes.

### 6.17. Comprobación previa a la consolidación

Antes de consolidar el cambio deberá existir una decisión funcional que compruebe si se reúnen las condiciones necesarias para efectuarlo.

La decisión deberá considerar de forma agregada, según corresponda:

* autorización efectiva;
* condiciones de acceso;
* Prerrequisitos exigibles;
* Normativa aplicable;
* acreditaciones necesarias;
* reconocimientos necesarios;
* documentación suficiente;
* y demás condiciones funcionales exigibles en ese momento.

Si las condiciones necesarias no se reúnen, el Resultado será:

`Cambio de titulación no realizado`.

### 6.18. Consolidación del cambio

Cuando las condiciones necesarias se encuentren satisfechas, deberá ejecutarse la acción:

`Consolidar cambio de titulación`.

La consolidación constituye el momento a partir del cual el nuevo contexto puede considerarse funcionalmente constituido, sin perjuicio de las comprobaciones posteriores de situación académica, coherencia global y trazabilidad.

Las actuaciones preparatorias anteriores no deberán presentarse como cambio realizado.

### 6.19. Situación académica posterior

Cuando exista un nuevo `AlumnoActa` cuya situación académica deba determinarse, el diagrama deberá representar únicamente la utilización del comportamiento funcional responsable y el Resultado necesario.

La situación académica anterior no deberá copiarse al nuevo contexto.

Esta determinación ocurre después de constituir el nuevo contexto y no sustituye la consolidación del cambio.

### 6.20. Coherencia global

Después de la consolidación y de las actuaciones posteriores que correspondan, el Sistema deberá comprobar la coherencia global del nuevo contexto.

La comprobación deberá permitir detectar contradicciones relevantes entre:

* Alumno;
* contexto anterior;
* Titulo anterior cuando sea necesario;
* nuevo Titulo;
* condiciones comprobadas;
* Prerrequisitos;
* antecedentes utilizados;
* reconocimientos;
* acreditaciones;
* nuevo `AlumnoActa` cuando exista;
* situación académica;
* Fechas;
* Documentos;
* Normativa;
* consecuencias económicas;
* y demás hechos funcionales relevantes.

Una incoherencia global no deberá ocultarse mediante un Resultado satisfactorio.

### 6.21. Trazabilidad e histórico funcional

El recorrido deberá conservar trazabilidad suficiente para reconstruir:

* qué Alumno fue afectado;
* cuál era el contexto anterior;
* cuál es el nuevo Titulo;
* qué condiciones fueron comprobadas;
* qué antecedentes fueron considerados;
* cuáles resultaron utilizables;
* qué acreditaciones o reconocimientos se emplearon;
* qué nuevo contexto se constituyó;
* qué Fechas resultan funcionalmente relevantes;
* qué consecuencias se produjeron;
* y cuál fue el Resultado del cambio.

`Auditoria` podrá complementar esta trazabilidad, pero no sustituirá el histórico funcional conservado por los conceptos responsables del dominio.

### 6.22. Determinación y comunicación del Resultado

El diagrama deberá finalizar funcionalmente mediante uno de los dos Resultados previstos:

* `Cambio de titulación realizado`;
* `Cambio de titulación no realizado`.

No deberá incorporarse:

`Cambio de titulación indeterminado`.

Después de determinar el Resultado, el Sistema deberá informar al `Gestor` del Resultado correspondiente.

---

## 7. Decisiones y recorridos

### 7.1. Principio general

Los `Decision Node` deberán utilizarse únicamente cuando una condición modifique realmente el recorrido.

No deberá crearse un nodo de decisión para cada comprobación textual de `CU-007` ni para cada una de sus excepciones.

Las guardas deberán:

* ser funcionales;
* ser comprensibles;
* ser mutuamente coherentes;
* derivar de fuentes vigentes;
* y evitar formulaciones técnicas.

Cuando dos o más ramas deban continuar por un mismo recorrido podrá utilizarse un:

`Merge Node`.

Un `Merge Node` representará convergencia de alternativas y no deberá confundirse con un `Join Node`, reservado para sincronización de recorridos concurrentes.

### 7.2. Decisiones principales previstas

El esqueleto inicial del diagrama deberá contemplar, al menos, las siguientes decisiones funcionales:

1. `¿Alumno identificado?`
2. `¿Nuevo Titulo identificado?`
3. `¿La actuación corresponde a un cambio de titulación?`
4. `¿Autorización efectiva suficiente?`
5. `¿Existen condiciones de acceso o Prerrequisitos exigibles?`
6. `¿Las condiciones necesarias se encuentran satisfechas?`
7. `¿Existen antecedentes potencialmente relevantes?`
8. `¿Quedan antecedentes por evaluar?`
9. `¿Antecedente válido?`
10. `¿Antecedente aplicable al nuevo Titulo?`
11. `¿Requiere acreditación?`
12. `¿Acreditación suficiente?`
13. `¿Requiere reconocimiento?`
14. `¿Reconocimiento válido y aplicable?`
15. `¿Se requiere AlumnoActa en el nuevo contexto?`
16. `¿Existen consecuencias económicas?`
17. `¿Se reúnen las condiciones necesarias para efectuar el cambio?`
18. `¿Debe determinarse situación académica del nuevo contexto?`
19. `¿El nuevo contexto es globalmente coherente?`
20. `¿Trazabilidad funcional suficiente?`

Durante la construcción en Visual Paradigm 17 podrá reducirse el número material de `Decision Node` cuando varias comprobaciones puedan agruparse sin pérdida de significado.

### 7.3. Recorrido de identificación

El inicio deberá seguir conceptualmente:

`Solicitar cambio de titulación`

→ `Identificar Alumno`

→ `¿Alumno identificado?`

La guarda negativa:

`[no]`

conducirá al recorrido común de:

`Cambio de titulación no realizado`.

La guarda positiva:

`[sí]`

permitirá identificar el contexto anterior y el nuevo Titulo.

Después:

`¿Nuevo Titulo identificado?`

seguirá el mismo patrón:

* `[sí]` → continuar;
* `[no]` → Resultado no realizado.

### 7.4. Decisión sobre la naturaleza de la actuación

Después de disponer de información suficiente deberá evaluarse:

`¿La actuación corresponde a un cambio de titulación?`

La guarda positiva:

`[sí]`

permitirá continuar con autorización y condiciones.

La guarda negativa:

`[no]`

conducirá a:

`Cambio de titulación no realizado`.

La rama negativa podrá abarcar, sin multiplicar nodos innecesarios:

* mismo Titulo;
* traslado entre Actas del mismo Titulo;
* incorporación ordinaria;
* u otra actuación diferente.

### 7.5. Decisión de autorización

Cuando corresponda deberá utilizarse:

`¿Autorización efectiva suficiente?`

Guardas:

* `[sí]` → continuar;
* `[no]` → `Cambio de titulación no realizado`.

No deberá utilizarse una guarda equivalente a:

`[es Gestor]`

porque la condición de actor no sustituye la autorización efectiva de la actuación concreta.

### 7.6. Condiciones de acceso frente a condiciones posteriores

La diferenciación entre condiciones de acceso y condiciones posteriores deberá hacerse visible sin convertir cada condición en una rama independiente.

Podrá utilizarse una acción:

`Diferenciar condiciones de acceso y condiciones posteriores`.

Las condiciones posteriores no exigibles todavía deberán continuar como pendientes y no conducir automáticamente al Resultado no realizado.

En cambio, una condición necesaria para permitir el cambio que permanezca insatisfecha deberá contribuir a la decisión final negativa sobre la viabilidad del cambio.

### 7.7. Existencia de antecedentes

Después de identificar antecedentes potencialmente relevantes podrá utilizarse:

`¿Existen antecedentes potencialmente relevantes?`

Guardas:

* `[sí]` → iniciar ciclo de evaluación;
* `[no]` → continuar con las restantes condiciones del nuevo contexto.

Ambas ramas deberán converger posteriormente antes de la comprobación global de condiciones, porque la ausencia de antecedentes aprovechables no impide por sí sola el cambio.

### 7.8. Ciclo de evaluación de antecedentes

Cuando existan antecedentes, deberá representarse un recorrido repetitivo mediante una decisión equivalente a:

`¿Quedan antecedentes por evaluar?`

Mientras la respuesta sea:

`[sí]`

se evaluará un antecedente.

Cuando sea:

`[no]`

el recorrido abandonará el ciclo y continuará con la determinación de condiciones satisfechas y pendientes.

No deberá utilizarse un `Fork Node` para representar esta repetición.

### 7.9. Validez del antecedente

Dentro del ciclo deberá evaluarse:

`¿Antecedente válido?`

Guardas:

* `[sí]` → comprobar aplicabilidad;
* `[no]` → marcar el antecedente como no utilizable y continuar con el siguiente.

La invalidez de un antecedente no deberá provocar automáticamente el Resultado global no realizado.

### 7.10. Aplicabilidad al nuevo Titulo

Después de confirmar la validez deberá evaluarse:

`¿Antecedente aplicable al nuevo Titulo?`

Guardas:

* `[sí]` → continuar con acreditación o reconocimiento cuando correspondan;
* `[no]` → conservar el antecedente como válido en su contexto histórico, no utilizarlo en el nuevo contexto y continuar con el siguiente.

Esto hace visible la diferencia:

`válido`

≠

`aplicable`.

### 7.11. Necesidad de acreditación

Cuando la utilización del antecedente o la satisfacción de una condición dependa de evidencia formal podrá utilizarse:

`¿Requiere acreditación?`

Guardas:

* `[no]` → continuar hacia reconocimiento o utilización;
* `[sí]` → obtener el Resultado de la responsabilidad especializada.

Después deberá evaluarse:

`¿Acreditación suficiente?`

Si es positiva, podrá continuar el antecedente.

Si es negativa, el antecedente no será utilizable. Solo deberá conducir al Resultado global no realizado cuando la condición necesaria no pueda satisfacerse por ninguna otra vía.

### 7.12. Necesidad de reconocimiento

Para un antecedente válido, aplicable y suficientemente acreditado cuando corresponda deberá evaluarse:

`¿Requiere reconocimiento?`

Guardas:

* `[no]` → antecedente utilizable si no existe otra condición pendiente;
* `[sí]` → utilizar el Resultado del comportamiento responsable.

Después:

`¿Reconocimiento válido y aplicable?`

permitirá distinguir:

* `[sí]` → antecedente utilizable;
* `[no]` → antecedente no utilizable.

La ausencia de reconocimiento obligatorio no deberá sustituirse por semejanza, equivalencia presunta o inferencia automática.

Esta rama solo puede comprobar o utilizar un reconocimiento formal si ya existe el `AlumnoActa` de destino correspondiente. Cuando el cambio constituya ese `AlumnoActa` más adelante, la evaluación aquí representada es preliminar: el antecedente permanece sin efecto reconocido y su reconocimiento formal se difiere al comportamiento responsable posterior a la constitución. La acreditación de una condición de acceso que pueda resolverse antes se mantiene diferenciada. Ninguna guarda de este ciclo crea un destino ficticio.

### 7.13. Convergencia del tratamiento de antecedentes

Los recorridos correspondientes a:

* antecedente válido y utilizable;
* antecedente no válido;
* antecedente válido pero no aplicable;
* acreditación insuficiente;
* reconocimiento inexistente o no aplicable

deberán converger funcionalmente en el punto que permita:

`continuar con el siguiente antecedente`.

Al finalizar el ciclo, el flujo continuará mediante:

`Determinar condiciones satisfechas y pendientes`.

La convergencia deberá utilizar `Merge Node` cuando existan varias alternativas mutuamente excluyentes.

### 7.14. Decisión sobre AlumnoActa del nuevo contexto

Después de conservar el contexto anterior y determinar el nuevo contexto deberá evaluarse:

`¿Se requiere AlumnoActa en el nuevo contexto?`

Guardas:

* `[sí]` → `Constituir AlumnoActa del nuevo contexto`;
* `[no]` → continuar sin crear una participación artificial.

Ambas ramas deberán converger posteriormente.

La existencia de un cambio de titulación no implica por sí sola la creación inmediata de un `AlumnoActa`.

La constitución de un nuevo `AlumnoActa` habilita la gestión formal posterior de los reconocimientos pendientes para sus condiciones concretas; esta decisión no valida retrospectivamente un reconocimiento que se hubiese intentado antes de existir el destino.

### 7.15. Consecuencias económicas

Podrá utilizarse:

`¿Existen consecuencias económicas?`

Guardas:

* `[sí]` → utilizar el Resultado del ámbito económico responsable cuando resulte necesario;
* `[no]` → continuar.

Ambas ramas deberán converger antes de la comprobación final de condiciones.

No deberá interpretarse la rama negativa como ausencia de cambio ni la positiva como obligación de representar toda la gestión económica.

### 7.16. Decisión previa a consolidación

La decisión principal inmediatamente anterior a la consolidación será:

`¿Se reúnen las condiciones necesarias para efectuar el cambio?`

Guardas:

* `[sí]` → `Consolidar cambio de titulación`;
* `[no]` → `Cambio de titulación no realizado`.

Esta decisión deberá actuar como punto de integración de las comprobaciones realizadas previamente.

No deberá interpretarse como una segunda validación técnica, sino como síntesis funcional de la viabilidad del cambio.

### 7.17. Situación académica posterior

Después de consolidar el cambio podrá evaluarse:

`¿Debe determinarse situación académica del nuevo contexto?`

Guardas:

* `[sí]` → utilizar el Resultado del proceso responsable;
* `[no]` → continuar hacia coherencia global.

Ambas ramas convergerán antes de la comprobación de coherencia.

### 7.18. Coherencia global

Después deberá utilizarse:

`¿El nuevo contexto es globalmente coherente?`

Guardas:

* `[sí]` → continuar con trazabilidad;
* `[no]` → no considerar correctamente completado el cambio.

La rama negativa deberá conducir al Resultado no realizado o al tratamiento funcional equivalente que determinen las fuentes vigentes, sin inventar mecanismos técnicos de reversión.

### 7.19. Trazabilidad suficiente

Antes de producir el Resultado satisfactorio deberá comprobarse:

`¿Trazabilidad funcional suficiente?`

Guardas:

* `[sí]` → `Cambio de titulación realizado`;
* `[no]` → `Cambio de titulación no realizado`.

La trazabilidad suficiente no deberá depender exclusivamente de `Auditoria`.

### 7.20. Recorrido satisfactorio resumido

El recorrido satisfactorio puede resumirse como:

`Solicitud`

→ `Alumno identificado`

→ `nuevo Titulo identificado`

→ `actuación clasificada como cambio de titulación`

→ `autorización suficiente`

→ `condiciones aplicables determinadas`

→ `Prerrequisitos y Normativa comprobados`

→ `antecedentes evaluados cuando existan`

→ `acreditaciones y reconocimientos utilizados cuando correspondan`

→ `contexto anterior conservado`

→ `nuevo contexto determinado`

→ `AlumnoActa constituido cuando corresponda`

→ `documentación, Fechas y consecuencias comprobadas`

→ `condiciones necesarias reunidas`

→ `cambio consolidado`

→ `situación académica determinada cuando corresponda`

→ `coherencia global comprobada`

→ `trazabilidad conservada`

→ `Cambio de titulación realizado`

→ `Resultado informado al Gestor`.

### 7.21. Recorridos no satisfactorios agrupados

Las excepciones de `CU-007` deberán agruparse gráficamente por efecto funcional cuando resulte posible.

Podrán confluir hacia el Resultado:

`Cambio de titulación no realizado`

entre otros recorridos derivados de:

* Alumno no identificable;
* nuevo Titulo no identificable;
* actuación que no constituye cambio de titulación;
* autorización insuficiente;
* condición de acceso necesaria no satisfecha;
* Prerrequisito obligatorio no satisfecho;
* acreditación necesaria insuficiente sin vía alternativa;
* reconocimiento obligatorio inexistente sin vía alternativa;
* condiciones necesarias no reunidas;
* incoherencia global;
* pérdida de trazabilidad funcional suficiente.

No será necesario que cada excepción documental disponga de un `Decision Node` exclusivo cuando varias produzcan el mismo efecto funcional y puedan quedar trazadas desde el Markdown.

### 7.22. Ausencia inicial de concurrencia

No se identifica actualmente una necesidad funcional que obligue a ejecutar recorridos concurrentes.

Por tanto, en la planificación inicial de `DA-006`:

* no se prevén `Fork Node`;
* no se prevén `Join Node`;
* y las convergencias se resolverán mediante `Merge Node` cuando correspondan.

Si durante la construcción apareciera una concurrencia real, deberá justificarse primero mediante las fuentes responsables antes de introducirla.

### 7.23. Resultados finales

El Activity Diagram tendrá únicamente dos Resultados funcionales finales:

`Cambio de titulación realizado`

y:

`Cambio de titulación no realizado`.

Podrán existir varios recorridos que confluyan en cualquiera de ellos.

No deberá crearse un tercer Resultado:

`Cambio de titulación indeterminado`.

---

## 8. Particiones y responsabilidades

### 8.1. Decisión general

`DA-006` utilizará inicialmente dos `Activity Partition`:

`Gestor`

y:

`Sistema`.

Esta separación permite distinguir con claridad:

* la actuación externa del actor que inicia y persigue el objetivo;
* de las responsabilidades funcionales mediante las que el Sistema comprueba, determina y materializa el cambio de titulación.

No se introducirán inicialmente más particiones.

### 8.2. Partición `Gestor`

La partición:

`Gestor`

representará únicamente actuaciones funcionales reales del actor principal.

Deberá contener al inicio:

`Solicitar cambio de titulación`

y al final la recepción funcional del Resultado correspondiente:

`Conocer Resultado de cambio de titulación realizado`

o:

`Conocer Resultado de cambio de titulación no realizado`.

No deberán trasladarse a esta partición comprobaciones o decisiones internas únicamente porque el Gestor sea el actor principal.

La asociación funcional del Gestor con el objetivo no equivale a autorización efectiva para cualquier cambio concreto.

### 8.3. Partición `Sistema`

La partición:

`Sistema`

contendrá las responsabilidades funcionales necesarias para evaluar y materializar el cambio.

Comprenderá, con la granularidad finalmente adoptada:

* identificar al Alumno;
* identificar el contexto académico anterior;
* determinar el Titulo anterior cuando resulte necesario;
* identificar el nuevo Titulo;
* comprobar que la actuación constituye realmente un cambio de titulación;
* comprobar autorización efectiva;
* determinar condiciones aplicables al nuevo Titulo;
* comprobar condiciones de acceso;
* comprobar Prerrequisitos;
* determinar Normativa aplicable;
* identificar y evaluar antecedentes;
* determinar necesidad de acreditación;
* utilizar el Resultado de acreditación cuando corresponda;
* determinar necesidad de reconocimiento;
* utilizar el Resultado de reconocimiento cuando corresponda;
* conservar la procedencia y efecto de los antecedentes utilizables;
* conservar el contexto académico anterior;
* determinar el nuevo contexto;
* constituir `AlumnoActa` cuando corresponda;
* determinar Fechas funcionales;
* tratar documentación y evidencia;
* determinar consecuencias económicas;
* comprobar las condiciones necesarias para efectuar el cambio;
* consolidar el nuevo contexto;
* obtener la situación académica posterior cuando corresponda;
* comprobar coherencia global;
* conservar trazabilidad e histórico funcional;
* y determinar el Resultado.

La utilización de:

`Sistema`

como Activity Partition no deberá interpretarse como creación de un actor UML denominado Sistema.

### 8.4. Alumno

No se creará inicialmente una partición:

`Alumno`.

El Alumno constituye el sujeto académico cuyo contexto de titulación cambia, pero las fuentes vigentes no establecen una interacción externa universal y necesaria del Alumno durante `CU-007`.

No deberá convertirse en partición únicamente porque:

* sea identificado;
* su trayectoria sea evaluada;
* sus antecedentes sean considerados;
* pueda existir documentación o evidencia relacionada;
* pueda constituirse un nuevo `AlumnoActa`;
* o resulte afectado por consecuencias académicas o económicas.

Si una fuente responsable estableciera posteriormente una actuación directa necesaria del Alumno dentro del propio objetivo, deberá revisarse esta decisión.

### 8.5. Usuario y autorización

No se utilizará inicialmente una partición:

`Usuario`.

`Gestor` representa el papel funcional bajo el que se persigue el objetivo.

`Usuario`, cuando corresponda, representa identidad de acceso.

La autorización efectiva constituye una condición para una actuación concreta.

Por tanto deberán mantenerse diferenciados:

`Gestor`

≠

`Usuario`

≠

`autorización efectiva`.

No se añadirá una partición `Usuario` únicamente para representar autenticación, sesión, Rol, Permiso o identidad técnica.

### 8.6. Titulo y contexto académico

No se crearán particiones:

`Titulo anterior`

ni:

`nuevo Titulo`

ni:

`contexto académico anterior`

ni:

`nuevo contexto académico`.

Estos elementos constituyen conceptos y contextos funcionales sobre los que se realizan comprobaciones y decisiones.

Deberán aparecer mediante:

* nombres de Actions;
* guardas;
* Documentation;
* notas cuando resulten necesarias;
* y significado de los Resultados.

No constituyen responsabilidades ejecutoras.

### 8.7. AlumnoActa

No se utilizará:

`AlumnoActa`

como Activity Partition.

Cuando el nuevo contexto implique participación en una Acta, la existencia de un nuevo `AlumnoActa` deberá representarse conceptualmente mediante la Action correspondiente.

El `AlumnoActa` anterior, cuando exista, permanece como hecho histórico independiente.

Ninguno de ellos constituye por sí mismo una responsabilidad ejecutora.

### 8.8. Antecedentes, Prerrequisitos y condiciones

No se crearán particiones para:

* antecedente académico;
* Prerrequisito;
* condición de acceso;
* condición de obtención;
* requisito;
* Practica;
* Resultado;
* ni reconocimiento.

Estos conceptos condicionan el recorrido o constituyen información y Resultados funcionales.

Su significado deberá expresarse mediante Actions, Decision Nodes, guardas, documentación y recorridos.

### 8.9. Procesos especializados

No se crearán inicialmente particiones específicas para:

* `PRC-001`;
* `PRC-003`;
* `PRC-005`;
* `PRC-007`;
* `PRC-008`;
* `PRC-013`;
* ni `PRC-015`.

Un proceso documental no constituye automáticamente una responsabilidad UML separada.

Cuando `DA-006` necesite un Resultado de una responsabilidad especializada, deberá representar únicamente la utilización del Resultado necesario dentro de:

`Sistema`

sin desplegar íntegramente el proceso relacionado.

### 8.10. Responsabilidad documental y acreditación

No se crearán particiones:

`Documentación`

ni:

`Acreditación`.

La necesidad de evidencia o acreditación es condicionada.

Se representará mediante actividades y decisiones dentro de:

`Sistema`.

La existencia de un Documento previo no crea una responsabilidad externa ni implica que dicho Documento sea automáticamente válido, suficiente o aplicable al nuevo contexto.

### 8.11. Responsabilidad económica

No se creará inicialmente una partición:

`Gestión económica`

ni una partición asociada a un responsable contable.

Las consecuencias económicas son condicionadas y no participan universalmente en todos los cambios de titulación.

`DA-006` representará únicamente la determinación y utilización del Resultado económico necesario para continuar cuando corresponda.

### 8.12. Auditoria

No se utilizará:

`Auditoria`

como Activity Partition.

`Auditoria` podrá complementar la trazabilidad de actuaciones relevantes, pero no sustituye el histórico funcional del cambio.

La conservación del histórico deberá permanecer atribuida a los conceptos responsables del dominio y al recorrido funcional.

### 8.13. Normativa

No se utilizará:

`Normativa`

como Activity Partition.

La Normativa puede condicionar:

* acceso;
* Prerrequisitos;
* validez;
* aplicabilidad;
* vigencia;
* decisiones;
* guardas;
* y Resultados.

No constituye una responsabilidad ejecutora del Activity Diagram.

### 8.14. Cambio de responsabilidad entre `Gestor` y `Sistema`

El recorrido deberá comenzar conceptualmente:

`Gestor`

→ `Solicitar cambio de titulación`

→ flujo hacia:

`Sistema`.

El Sistema asume después las comprobaciones y actuaciones funcionales.

Al finalizar:

`Sistema`

→ determina e informa el Resultado funcional

→ `Gestor`

→ `Conocer Resultado de cambio de titulación realizado`

o:

→ `Conocer Resultado de cambio de titulación no realizado`.

El cambio entre particiones se representará mediante:

`Control Flow`.

No deberá representarse mediante mensajes propios de un Sequence Diagram.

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

`DA-006` permanece en nivel:

**funcional o conceptual**.

### 8.16. Criterio de suficiencia

La estructura:

`Gestor | Sistema`

se considerará suficiente mientras permita comprender:

* quién inicia el objetivo;
* qué responsabilidades corresponden al Sistema;
* dónde se toman las decisiones funcionales;
* y cómo vuelve al actor el Resultado.

La incorporación de una tercera partición requerirá una justificación funcional explícita.

---

## 9. Excepciones e interrupciones

### 9.1. Principio general

`DA-006` representará únicamente las excepciones, interrupciones y terminaciones no satisfactorias necesarias para comprender el comportamiento definido por sus fuentes.

No se crearán recorridos de:

* fallo de base de datos;
* error de persistencia;
* timeout;
* pérdida de conexión;
* excepción de framework;
* rollback;
* indisponibilidad de servidor;
* ni otros fallos técnicos

si no han sido definidos previamente como comportamiento funcional.

Las 40 excepciones documentadas en `CU-007` no se transformarán automáticamente en 40 ramas UML.

Se agruparán cuando compartan:

* causa funcional equivalente;
* punto de decisión;
* efecto sobre la continuidad;
* o Resultado final.

### 9.2. Identificación insuficiente

Cuando no pueda identificarse suficientemente:

* el Alumno;
* el nuevo Titulo;
* el contexto académico necesario;
* o el Titulo anterior cuando su determinación resulte necesaria para interpretar o reconstruir el cambio,

el recorrido no deberá avanzar hacia la consolidación.

Deberá converger conceptualmente hacia:

`Cambio de titulación no realizado`.

No se creará una excepción UML distinta para cada dato ausente cuando el efecto funcional sea el mismo.

### 9.3. Nuevo Titulo incompatible con el objetivo

Cuando el supuesto nuevo Titulo no permita establecer un cambio real respecto del contexto anterior, la actuación no deberá continuar artificialmente como cambio de titulación.

Deberá preservarse la frontera con:

`PRC-008 — Trasladar un Alumno entre Actas`

cuando el objetivo real sea un traslado dentro del mismo Titulo.

La identificación de otro objetivo funcional no significa que dicho otro objetivo haya fracasado.

Significa únicamente:

**CU-007 no es el recorrido aplicable.**

### 9.4. Otra actuación incompatible con CU-007

Cuando la solicitud corresponda realmente a:

* incorporación ordinaria;
* traslado entre Actas del mismo Titulo;
* reconocimiento como objetivo independiente;
* acreditación como objetivo independiente;
* gestión económica independiente;
* emisión de Titulo;
* cierre de Acta;
* u otra actuación diferente,

`DA-006` deberá abandonar su propio recorrido.

Dentro de `DA-006` el Resultado será:

`Cambio de titulación no realizado`.

No deberá inferirse automáticamente la ejecución del otro caso de uso o proceso.

### 9.5. Autorización insuficiente

Cuando la autorización efectiva no permita realizar la actuación:

* el Gestor seguirá siendo el actor funcional;
* no deberá interpretarse que el actor deja de existir;
* y el cambio no deberá consolidarse.

La rama convergerá hacia:

`Cambio de titulación no realizado`.

### 9.6. Condiciones de acceso o Prerrequisitos no satisfechos

Cuando una condición necesaria para efectuar el cambio no resulte satisfecha y no exista una vía funcional válida para satisfacerla:

`Cambio de titulación no realizado`.

No se creará necesariamente una rama final diferente para cada:

* condición de acceso;
* Prerrequisito;
* regla;
* restricción normativa;
* o evidencia exigible

cuando todas produzcan el mismo efecto sobre el recorrido.

### 9.7. Antecedente no válido

Cuando un antecedente potencialmente relevante no resulte válido:

* permanece en su contexto histórico;
* no produce efecto automático en el nuevo contexto;
* y no invalida por sí mismo todo el cambio.

El recorrido deberá volver al tratamiento del conjunto de antecedentes cuando queden otros por evaluar.

Solo producirá finalmente un cambio no realizado cuando la ausencia del efecto correspondiente impida satisfacer una condición necesaria.

### 9.8. Antecedente no aplicable

Cuando un antecedente válido no resulte aplicable al nuevo Titulo:

* no deberá utilizarse;
* no deberá eliminarse ni modificarse en su contexto anterior;
* y no deberá convertirse artificialmente en reconocimiento.

La falta de aplicabilidad individual no constituye por sí misma:

`Cambio de titulación no realizado`.

### 9.9. Acreditación insuficiente

Cuando un antecedente o condición requiera acreditación y el Resultado obtenido no permita considerarlo suficientemente acreditado:

* no deberá darse por satisfecha la condición;
* no deberá fabricarse evidencia;
* y no deberá modificarse el Documento para hacerlo aplicable.

El recorrido podrá continuar con otros antecedentes o vías válidas.

Solo finalizará como no realizado si una condición necesaria permanece insatisfecha.

### 9.10. Reconocimiento no favorable o inexistente

Cuando un antecedente requiera reconocimiento y el Resultado no permita utilizarlo:

* no producirá automáticamente efecto en el nuevo contexto;
* deberá conservarse su procedencia y Resultado cuando corresponda;
* y podrá continuarse con otros antecedentes.

`Reconocimiento no favorable`

no equivale automáticamente a:

`Cambio de titulación no realizado`.

La equivalencia solo existirá cuando dicho efecto sea imprescindible para satisfacer una condición necesaria.

### 9.11. Documento o evidencia insuficiente

Cuando un Documento o evidencia:

* no sea válido;
* no esté vigente;
* no resulte aplicable;
* no sea suficiente;
* o no corresponda a la finalidad requerida,

no deberá utilizarse automáticamente.

Cuando proceda se utilizará la responsabilidad especializada correspondiente.

La información meramente declarada no sustituirá la acreditación exigible.

### 9.12. Ausencia de antecedentes aprovechables

La ausencia de antecedentes utilizables constituye un recorrido funcional válido.

No deberá representarse como:

* error;
* excepción global;
* incidencia;
* ni Resultado negativo automático.

El cambio podrá continuar si las condiciones necesarias pueden satisfacerse sin utilizar antecedentes previos.

### 9.13. Ausencia de nuevo AlumnoActa

No todo cambio de titulación exige crear inmediatamente un nuevo:

`AlumnoActa`.

Cuando el nuevo contexto no implique todavía participación en una Acta, la ausencia de `AlumnoActa` no deberá representarse como excepción.

El nuevo `AlumnoActa` se constituirá únicamente cuando exista participación real en una Acta del nuevo Titulo.

### 9.14. Consecuencias económicas

La ausencia de consecuencias económicas es un recorrido ordinario válido.

La existencia de una consecuencia económica tampoco constituye por sí misma una excepción.

Cuando corresponda deberá utilizarse el Resultado funcional del ámbito económico sin convertir `DA-006` en el proceso completo de gestión económica.

Los hechos económicos anteriores permanecerán diferenciados de los nuevos hechos derivados del cambio.

### 9.15. Situación académica posterior

La situación académica del nuevo contexto no deberá confundirse con la efectividad del cambio.

Después de un cambio válido el Alumno podrá todavía:

* tener requisitos pendientes;
* necesitar prácticas;
* requerir acreditaciones;
* no satisfacer todavía condiciones de obtención;
* o no encontrarse en situación de obtener el Titulo.

Por tanto:

`situación académica no favorable`

no equivale automáticamente a:

`Cambio de titulación no realizado`.

### 9.16. Condiciones necesarias no reunidas

La decisión:

`¿Se reúnen las condiciones necesarias para efectuar el cambio?`

constituye el principal punto de convergencia de las comprobaciones previas.

La rama:

`[no]`

deberá conducir hacia:

`Cambio de titulación no realizado`.

La rama:

`[sí]`

permite continuar hacia la consolidación del nuevo contexto.

No deberá consolidarse primero para comprobar después una condición que, funcionalmente, era necesaria para efectuar el cambio.

### 9.17. Incoherencia global

Después de consolidar el cambio y realizar los tratamientos posteriores que correspondan deberá comprobarse:

`¿El nuevo contexto es globalmente coherente?`.

Si el Resultado es:

`[no]`

el recorrido no podrá considerarse correctamente concluido como cambio válido.

Deberá converger hacia:

`Cambio de titulación no realizado`.

La comprobación global posterior no deberá confundirse con las condiciones necesarias previas a la consolidación.

### 9.18. Trazabilidad insuficiente

Aunque el nuevo contexto resulte aparentemente coherente, el recorrido satisfactorio exige trazabilidad funcional suficiente.

Si no puede conservarse o reconstruirse adecuadamente:

* Alumno;
* contexto anterior;
* Titulo anterior cuando resulte necesario;
* nuevo Titulo;
* condiciones comprobadas;
* antecedentes utilizados;
* acreditaciones;
* reconocimientos;
* Fechas funcionales;
* Normativa;
* documentación;
* consecuencias;
* y demás hechos funcionales relevantes,

el recorrido deberá finalizar como:

`Cambio de titulación no realizado`.

`Auditoria` no deberá utilizarse como sustituto exclusivo del histórico funcional.

### 9.19. Conservación del contexto anterior ante terminación no satisfactoria

Todos los recorridos que finalicen como:

`Cambio de titulación no realizado`

deberán respetar la invariante:

**el contexto académico anterior y sus hechos históricos permanecen conservados.**

No deberá existir un recorrido que resuelva una terminación no satisfactoria mediante:

* reescritura retroactiva;
* eliminación de antecedentes;
* modificación de prácticas históricas;
* sustitución de Resultados;
* reconocimiento implícito;
* copia de situación académica;
* o alteración artificial del Titulo anterior.

### 9.20. Convergencia de recorridos no satisfactorios

Los recorridos que determinen:

`Cambio de titulación no realizado`

deberán confluir, cuando la legibilidad lo permita, mediante un corredor o `Merge Node` común.

Entre ellos se encuentran principalmente:

* identificación insuficiente;
* actuación no correspondiente a CU-007;
* autorización insuficiente;
* condición necesaria insatisfecha;
* condiciones necesarias no reunidas;
* incoherencia global;
* y trazabilidad insuficiente.

Después de la convergencia podrá representarse:

`Conservar situación funcional de cambio no realizado`

→

`Determinar Resultado de cambio de titulación no realizado`

→

`Conocer Resultado de cambio de titulación no realizado`.

La conservación de la situación funcional no implica una decisión técnica de rollback, transacción o restauración.

### 9.21. Ausencia de excepción técnica genérica

La representación no incorporará inicialmente una rama:

`Fallo técnico`

ni:

`Error del Sistema`.

Tampoco incorporará:

* reintento automático;
* temporizador;
* rollback;
* compensación técnica;
* transacción;
* recuperación de infraestructura;
* ni Resultado técnico intermedio.

Si una fuente responsable define posteriormente una incidencia funcional adicional, deberá revisarse primero dicha fuente antes de modificar el Activity Diagram.

---

## 10. Decisiones de modelado

### 10.1. Unidad principal del diagrama

`DA-006` representará una única unidad conceptual:

**cambio de titulación de un Alumno**.

Se mantendrá inicialmente en un único:

`Activity Diagram`.

El recorrido nuclear es:

`solicitud`

→ `identificación y clasificación`

→ `autorización`

→ `condiciones del nuevo Titulo`

→ `antecedentes`

→ `nuevo contexto`

→ `condiciones necesarias`

→ `consolidación`

→ `situación académica cuando corresponda`

→ `coherencia global`

→ `trazabilidad`

→ `Resultado`.

Solo se reconsiderará la división en varios diagramas si la construcción material demuestra que la legibilidad no puede mantenerse razonablemente.

### 10.2. Dos particiones

La representación utilizará inicialmente:

`Gestor | Sistema`.

No se añaden más particiones porque:

* no existe otro actor externo universalmente necesario;
* Alumno es sujeto funcional afectado;
* los conceptos del dominio no constituyen responsabilidades ejecutoras;
* los procesos especializados aportan Resultados sin convertirse automáticamente en particiones;
* y subdividir Sistema anticiparía diseño técnico no definido.

### 10.3. Alumno como sujeto y no como partición

El Alumno aparecerá en múltiples Actions y decisiones, pero no como:

`Activity Partition`.

Esta decisión conserva la diferencia entre:

**sujeto académico afectado**

y:

**actor que interactúa funcionalmente con el Sistema durante el objetivo**.

### 10.4. Conservación explícita del contexto anterior

La representación utilizará una Action suficientemente visible:

`Conservar contexto académico anterior`.

Aunque la conservación constituye una invariante, se mantiene explícita por su importancia nuclear.

La Action impide interpretar el cambio como:

* modificación retroactiva del contexto anterior;
* sustitución del Titulo anterior;
* transformación de una participación histórica;
* o borrado de antecedentes.

### 10.5. Determinación condicionada del Titulo anterior

El Titulo anterior existe como referencia histórica del contexto previo, pero su identificación individual no deberá imponerse como paso obligatorio cuando no resulte necesaria.

Se mantendrá la decisión conceptual:

`Determinar Titulo anterior cuando resulte necesario`.

Esto permite reconstruir e interpretar el cambio sin convertir una identificación innecesaria en precondición universal.

### 10.6. Separación entre acceso y obtención

`DA-006` mantendrá diferenciadas:

**condiciones necesarias para acceder o efectuar el cambio**

de:

**condiciones que deberán satisfacerse posteriormente para obtener el nuevo Titulo**.

Las condiciones de obtención no deberán utilizarse como motivo automático para impedir un cambio que sí satisface las condiciones necesarias de acceso.

### 10.7. Tratamiento de antecedentes mediante ciclo conceptual

Los antecedentes se representarán mediante un ciclo que conserve como mínimo:

`seleccionar antecedente`

→ `comprobar validez`

→ `comprobar aplicabilidad`

→ `determinar acreditación cuando corresponda`

→ `determinar reconocimiento cuando corresponda`

→ `conservar efecto y procedencia cuando resulte utilizable`

→ `comprobar si quedan antecedentes`.

Las ramas no válidas, no aplicables o no utilizables cerrarán el tratamiento individual y volverán al conjunto cuando existan otros antecedentes.

No se representará cada antecedente mediante una rama estructural independiente.

### 10.8. Acreditación y reconocimiento como responsabilidades distintas

La representación deberá conservar la diferencia entre:

`acreditar`

y:

`reconocer`.

Un antecedente puede necesitar evidencia suficiente sin que ello equivalga a reconocimiento.

Del mismo modo, la existencia de evidencia no produce automáticamente el reconocimiento requerido.

`DA-006` utilizará únicamente los Resultados necesarios de las responsabilidades especializadas.

### 10.9. Ausencia de antecedentes como recorrido ordinario

El ciclo de antecedentes dispondrá de una salida válida cuando:

`[no existen antecedentes]`

o:

`[no quedan antecedentes]`.

Ambas situaciones convergerán hacia la continuación de las comprobaciones del cambio.

No se creará un Resultado negativo únicamente por no existir antecedentes aprovechables.

### 10.10. Nuevo AlumnoActa condicionado a participación real

La representación no creará automáticamente un:

`AlumnoActa`

por el mero hecho de cambiar de Titulo.

Se utilizará una decisión equivalente a:

`¿Se requiere AlumnoActa en el nuevo contexto?`.

La rama positiva permitirá constituir una participación propia en una Acta del nuevo Titulo.

La rama negativa continuará sin fabricar una participación inexistente.

### 10.11. Fechas funcionales diferenciadas

Las Fechas propias del cambio deberán mantenerse diferenciadas de:

* timestamps técnicos;
* Fechas históricas de antecedentes;
* Fechas de prácticas;
* Fechas de Resultados;
* y Fechas de otros hechos académicos.

El Activity Diagram expresará únicamente las determinaciones funcionales necesarias.

### 10.12. Consecuencias económicas condicionadas

`DA-006` no desarrollará internamente toda la gestión económica.

Representará:

`¿Existen consecuencias económicas derivadas?`

y, cuando corresponda, la utilización del Resultado económico necesario.

La rama sin consecuencias económicas será ordinaria y válida.

### 10.13. Consolidación antes de la comprobación global posterior

La secuencia funcional conservará:

`comprobar condiciones necesarias`

→ `consolidar cambio`

→ `determinar situación académica cuando corresponda`

→ `comprobar coherencia global`

→ `conservar trazabilidad`.

Esta secuencia procede de las fuentes vigentes y no deberá invertirse únicamente por preferencia gráfica.

La comprobación global posterior no sustituye las condiciones necesarias previas.

### 10.14. Situación académica como Resultado especializado

`DA-006` no desarrollará íntegramente:

`PRC-007 — Determinar la situación académica`.

Cuando corresponda utilizará únicamente el Resultado necesario para el nuevo contexto o nuevo `AlumnoActa`.

La situación académica anterior no se copiará automáticamente.

### 10.15. Ausencia de concurrencia

La representación no utilizará inicialmente:

* `Fork Node`;
* `Join Node`.

Los tratamientos condicionados se resolverán mediante:

* Actions;
* Decision Nodes;
* Merge Nodes;
* guardas;
* y Control Flows.

El orden gráfico representa:

**orden lógico funcional**

y no:

**planificación técnica de ejecución**.

### 10.16. Finales funcionales diferenciados

La representación tendrá únicamente dos Resultados:

`Cambio de titulación realizado`

y:

`Cambio de titulación no realizado`.

No existirá:

`Cambio de titulación indeterminado`.

Cada Resultado deberá conducir a la recepción funcional correspondiente por el Gestor y después al final del Activity Diagram.

### 10.17. Resultado informado al actor

La recepción del Resultado por el Gestor forma parte de la interacción ordinaria actor–Sistema.

Se representará mediante:

`Conocer Resultado de cambio de titulación realizado`

o:

`Conocer Resultado de cambio de titulación no realizado`.

Estas Actions no constituyen por sí mismas:

* `Notificacion`;
* correo;
* SMS;
* proceso de comunicación independiente;
* ni `PRC-014`.

### 10.18. Agrupación de excepciones

Las excepciones se agruparán gráficamente por efecto funcional.

El Markdown conservará la trazabilidad detallada.

Esta decisión evita que la representación material reproduzca mecánicamente las 40 excepciones de `CU-007` y permite mantener visibles las decisiones que realmente modifican el recorrido.

### 10.19. Cambios sucesivos de titulación

`DA-006` representa una instancia funcional de cambio de titulación.

No se desplegará un ciclo externo:

`cambio 1 → cambio 2 → cambio 3`.

La posibilidad de cambios sucesivos pertenece al histórico funcional.

Cada ejecución deberá ser reconstruible conservando su propio contexto anterior, nuevo contexto, condiciones, antecedentes y Resultado.

### 10.20. Criterio de legibilidad

La representación deberá conservar legibles especialmente:

* longitud vertical;
* número de Decision Nodes;
* densidad de guardas;
* retorno del ciclo de antecedentes;
* separación entre Gestor y Sistema;
* corredor común de `Cambio de titulación no realizado`;
* convergencias condicionadas;
* separación entre condiciones previas y coherencia global posterior;
* y separación visual de los dos Resultados finales.

La legibilidad no deberá obtenerse mediante:

* eliminación de decisiones necesarias;
* supresión de diferencias entre validez, aplicabilidad, acreditación y reconocimiento;
* concurrencia no justificada;
* ocultación de la conservación histórica;
* ni simplificación que altere el significado funcional.

---

## 11. Correspondencia con la materialización UML

### 11.1. Identificación canónica

El Activity Diagram se identifica mediante el nombre:

`DA-006 — Cambiar de titulación`.

La inclusión del identificador:

`DA-006`

permitirá mantener una correspondencia inequívoca entre:

* documento Markdown;
* representación UML;
* inventario de la familia `DA`;
* y futuros artefactos de contraste, incluido XMI cuando se utilice.

No deberá utilizarse únicamente:

`Cambiar de titulación`

si ello dificulta la identificación estable del diagrama dentro del modelo.

### 11.2. Tipo UML

La representación deberá utilizar:

`Activity Diagram`.

No deberá sustituirse por:

* BPMN;
* State Machine Diagram;
* Sequence Diagram;
* Use Case Diagram;
* ni otro tipo de diagrama

porque el objetivo de `DA-006` es representar principalmente:

* actividades;
* decisiones;
* recorridos;
* alternativas;
* convergencias;
* responsabilidades;
* y Resultados funcionales.

`DS-007 — Cambiar de titulación`, cuando se construya, aportará una perspectiva complementaria centrada en participantes, mensajes y orden temporal de las interacciones.

### 11.3. Nivel de representación

El diagrama deberá mantenerse en nivel:

**funcional o conceptual**.

No deberán aparecer como responsables del recorrido:

* controladores;
* servicios técnicos;
* repositorios;
* tablas;
* migraciones;
* endpoints;
* API;
* componentes de implementación;
* Laravel;
* Java;
* Android;
* Swing;
* ni mecanismos concretos de persistencia.

Cuando se represente conceptualmente la constitución de un nuevo `AlumnoActa`, dicha Action no deberá interpretarse como una orden de inserción en base de datos.

### 11.4. Estado material actual

En el estado documental actual:

**documento `DA-006` = En revisión.**

**Activity Diagram en Visual Paradigm 17 = construido.**

**revisión visual = realizada.**

**contraste mediante XMI = realizado.**

Las decisiones de §§6–10 han sido materializadas y contrastadas durante la construcción incremental y la revisión formal.

La representación material no deberá interpretarse como fuente funcional independiente ni utilizarse para introducir comportamiento no respaldado por las fuentes vigentes.

La construcción y las revisiones posteriores han confirmado materialmente la existencia de los elementos, la disposición final, las guardas, los Control Flows y la correspondencia estructural suficiente del XMI.

### 11.5. Particiones previstas

La representación deberá utilizar inicialmente dos:

`Activity Partition`.

Orden recomendado de izquierda a derecha:

`Gestor | Sistema`.

`Gestor`

representa al actor funcional principal.

`Sistema`

representa la responsabilidad funcional interna necesaria para desarrollar el comportamiento.

La partición `Gestor` podrá ser más estrecha porque contendrá pocas actuaciones externas.

La partición `Sistema` necesitará mayor anchura debido a:

* número de decisiones;
* ciclo de antecedentes;
* recorridos condicionados;
* corredor de terminaciones no satisfactorias;
* y secuencia posterior a la consolidación.

La disposición definitiva se cerrará en §15 y se validará durante la construcción material.

### 11.6. Reutilización del actor `Gestor`

Cuando `Gestor` ya exista como actor UML dentro del modelo, deberá reutilizarse el elemento existente siempre que represente el mismo concepto funcional.

No deberá crearse un segundo actor `Gestor` únicamente para `DA-006`.

La utilización de `Gestor` dentro de una Activity Partition no modifica su significado funcional ni crea una nueva categoría de actor.

### 11.7. `Sistema` como responsabilidad funcional

La partición:

`Sistema`

no deberá interpretarse como obligación de crear:

* actor `Sistema`;
* clase `Sistema`;
* componente `Sistema`;
* servicio `Sistema`;
* paquete `Sistema`;
* ni subsistema técnico homónimo.

Su finalidad es organizar gráficamente las responsabilidades internas a nivel funcional.

### 11.8. Elementos UML previstos

Inicialmente se prevé utilizar:

* `Initial Node`;
* `Action`;
* `Decision Node`;
* `Merge Node`;
* `Control Flow`;
* `Activity Final`;
* `Activity Partition`;
* y, únicamente si aporta valor suficiente, `Note`.

No se prevén inicialmente:

* `Fork Node`;
* `Join Node`;
* `Object Node`;
* `Central Buffer Node`;
* `Data Store Node`;
* `Send Signal Action`;
* `Accept Event Action`;
* ni elementos técnicos adicionales.

Cualquier incorporación posterior deberá justificarse por una necesidad real del comportamiento y no por conveniencia estética.

### 11.9. Decision Nodes y guardas

Cada `Decision Node` deberá representar una condición funcional que modifique realmente el recorrido.

Las guardas deberán situarse en los:

`Control Flow`

salientes del nodo correspondiente.

Deberán utilizarse expresiones semánticas como:

* `[Alumno identificado]`;
* `[Alumno no identificado]`;
* `[nuevo Titulo identificado]`;
* `[nuevo Titulo no identificado]`;
* `[cambio de titulación]`;
* `[otra actuación]`;
* `[autorizado]`;
* `[no autorizado]`;
* `[existen antecedentes]`;
* `[no existen antecedentes]`;
* `[antecedente válido]`;
* `[antecedente no válido]`;
* `[antecedente aplicable]`;
* `[antecedente no aplicable]`;
* `[requiere acreditación]`;
* `[no requiere acreditación]`;
* `[requiere reconocimiento]`;
* `[no requiere reconocimiento]`;
* `[quedan antecedentes]`;
* `[no quedan antecedentes]`;
* `[requiere AlumnoActa]`;
* `[no requiere AlumnoActa]`;
* `[con consecuencias económicas]`;
* `[sin consecuencias económicas]`;
* `[condiciones reunidas]`;
* `[condiciones no reunidas]`;
* `[coherente]`;
* `[no coherente]`;
* `[trazabilidad suficiente]`;
* `[trazabilidad insuficiente]`.

Deberán evitarse guardas técnicas o pobres semánticamente como:

* `[true]`;
* `[false]`;
* `[OK]`;
* `[error]`.

### 11.10. Merge Nodes

Los `Merge Node` deberán utilizarse únicamente para converger recorridos alternativos que vuelven a compartir continuación.

Se prevén especialmente para:

* entrada y retorno del ciclo de antecedentes;
* cierre individual del tratamiento de un antecedente;
* cierre del conjunto de antecedentes;
* acreditación condicionada;
* reconocimiento condicionado;
* constitución condicionada de `AlumnoActa`;
* tratamiento económico condicionado;
* situación académica posterior condicionada;
* y corredor común de `Cambio de titulación no realizado`.

Ninguno de estos Merge deberá interpretarse como:

* sincronización;
* espera entre recorridos paralelos;
* ni `Join Node`.

### 11.11. Ausencia de Fork y Join

No se prevé concurrencia funcional necesaria.

Por tanto no deberán utilizarse:

`Fork Node`

ni:

`Join Node`

como recurso meramente gráfico para distribuir Control Flows.

Si durante la construcción apareciera una posible independencia entre tratamientos, deberá comprobarse primero si dicha independencia constituye verdadera concurrencia funcional o únicamente ausencia de orden obligatorio.

### 11.12. Object Nodes

No se prevé representar como `Object Node`:

* Alumno;
* Titulo;
* AlumnoActa;
* antecedente;
* Documento;
* Normativa;
* Practica;
* Resultado;
* ni otros conceptos del dominio.

El Activity Diagram representa comportamiento y no deberá duplicar el modelo conceptual.

Los conceptos necesarios se expresarán principalmente mediante:

* nombres de Actions;
* decisiones;
* guardas;
* Documentation;
* y significado de los recorridos.

### 11.13. Activity Finals

Se prevén dos finales funcionales diferenciados:

F01 — `Cambio de titulación realizado`

y:

F02 — `Cambio de titulación no realizado`.

Cada uno deberá alcanzarse después de que el Gestor conozca el Resultado correspondiente.

No se prevé un final:

`Cambio de titulación indeterminado`.

La representación material deberá permitir distinguir visualmente ambos Resultados sin forzar una convergencia final común que elimine su significado.

### 11.14. Nota UML potencial

Durante la construcción se evaluará si resulta útil incorporar una única nota funcional que refuerce el invariante principal.

Texto candidato:

`El cambio de titulación conserva íntegramente el contexto académico anterior y crea o determina un nuevo contexto independiente. Los antecedentes solo producen efectos cuando resultan válidos, aplicables, acreditados y reconocidos cuando corresponda.`

La nota:

* no sustituirá Actions;
* no sustituirá decisiones;
* no creará una nueva regla de negocio;
* y no deberá incluir explicaciones extensas que pertenezcan al Markdown.

Su incorporación material fue evaluada durante la construcción y la revisión visual final.

**Decisión vigente: no incorporar una Note adicional extensa, al no aportar claridad suficiente frente al coste de legibilidad del diagrama.**

### 11.15. Documentation canónica y repetición controlada

Todo elemento UML significativo deberá disponer de su `Documentation` canónica en este documento cuando corresponda.

La guía específica de implementación podrá repetir de forma controlada junto a cada paso material el elemento UML, nombre, partición, `Documentation`, entradas, salidas, guardas, convergencias, disposición y comprobaciones necesarias para que la construcción sea autocontenida. Esa repetición no transfiere autoridad semántica a la guía ni a Visual Paradigm.

### 11.16. Criterios canónicos para la reconstrucción

La reconstrucción deberá conservar el orden lógico, las particiones, Actions, Decision Nodes, Merge Nodes, guardas, Control Flows, ciclos, finales y `Documentation` canónica definidos en este documento.

El orden material de creación, la construcción por bloques, las revisiones incrementales, los checkpoints, la exportación y contraste XMI y las comprobaciones operativas se conservan en `DA-006-Implementacion-Visual-Paradigm.md` y se gobiernan por `NOM-004`.

La cadena de autoridad aplicable es:

`fuentes responsables → DA-006 canónico → guía específica de implementación → Activity Diagram materializado → XMI / exportaciones como evidencias`

Ante una contradicción funcional o UML deberá identificarse primero la fuente responsable y propagarse después la corrección a la guía y a la materialización. No se modificará el significado canónico para adaptarlo a una estructura accidental de la herramienta.

---

## 12. Correspondencia con el modelo

### 12.1. Principio general

`DA-006` utiliza conceptos definidos por las fuentes de dominio para representar comportamiento.

No redefine:

* clases;
* asociaciones;
* cardinalidades;
* atributos;
* jerarquías;
* catálogos;
* ni reglas estructurales.

El Activity Diagram deberá conservar el significado vigente de los conceptos utilizados.

### 12.2. Alumno

`Alumno`

constituye el sujeto académico cuyo contexto de titulación cambia.

El mismo Alumno deberá mantenerse antes y después del cambio.

`DA-006` no representa:

* creación de un nuevo Alumno;
* sustitución de identidad;
* ni duplicación de la persona para el nuevo Titulo.

El Alumno no constituye inicialmente una Activity Partition.

### 12.3. Titulo anterior

El Titulo anterior pertenece al contexto académico previo.

Debe permanecer interpretable cuando resulte necesario para reconstruir el cambio.

No se transforma en el nuevo Titulo.

No se modifica retroactivamente para representar la situación posterior.

Su identificación explícita dentro del recorrido solo será obligatoria cuando resulte necesaria para interpretar o reconstruir funcionalmente el cambio.

### 12.4. Nuevo Titulo

El nuevo Titulo representa el contexto de titulación hacia el que se dirige la actuación.

Debe ser funcionalmente diferente del correspondiente al contexto previo cuando se trate realmente de un cambio de titulación.

Sus propias condiciones deberán evaluarse conforme a:

* reglas aplicables;
* Prerrequisitos;
* Normativa;
* momento funcional;
* y demás fuentes responsables.

### 12.5. Contexto académico anterior

El contexto anterior constituye un hecho histórico que debe conservarse.

No deberá:

* borrarse;
* ocultarse;
* reescribirse;
* convertirse en el nuevo contexto;
* ni perder sus relaciones históricas.

La Action:

`Conservar contexto académico anterior`

hará visible esta invariante en la representación.

### 12.6. Nuevo contexto académico

El nuevo contexto deberá poseer identidad funcional propia.

No constituye:

* una modificación del anterior;
* una copia íntegra del anterior;
* ni una reasignación retroactiva.

Solo deberá recibir los efectos que resulten válidos conforme a las condiciones del nuevo Titulo.

### 12.7. AlumnoActa

`AlumnoActa`

representa una participación del Alumno en una Acta.

El cambio de titulación no implica automáticamente que deba existir inmediatamente un nuevo `AlumnoActa`.

Cuando el Alumno participe en una Acta del nuevo Titulo deberá constituirse una participación propia.

Un `AlumnoActa` histórico anterior no deberá transformarse para representar la nueva participación.

### 12.8. Acta

`Acta`

puede formar parte del nuevo contexto cuando exista participación real del Alumno en una Acta correspondiente al nuevo Titulo.

`DA-006` no convierte el cambio de titulación en un traslado entre Actas.

Si la actuación real consiste únicamente en cambiar de Acta dentro del mismo Titulo, corresponde al ámbito de:

`CU-006 / PRC-008`.

### 12.9. Antecedente académico

Un antecedente es un hecho previo potencialmente relevante.

Su existencia no implica automáticamente:

* validez;
* aplicabilidad;
* acreditación;
* reconocimiento;
* utilización;
* ni satisfacción de una condición del nuevo Titulo.

La representación deberá conservar la cadena conceptual:

`antecedente existente`

→ `potencialmente aprovechable`

→ `válido`

→ `aplicable al destino`

→ `acreditado cuando resulte necesario`

→ `reconocido cuando corresponda`

→ `utilizable`.

### 12.10. Validez y aplicabilidad

La validez de un antecedente y su aplicabilidad al nuevo Titulo son cuestiones diferentes.

Un antecedente puede:

* seguir siendo válido en su contexto histórico;
* y no resultar aplicable al nuevo Titulo.

`DA-006` deberá mantener ambas decisiones separadas cuando afecten al recorrido.

### 12.11. Acreditación

La acreditación permite demostrar suficientemente un hecho cuando las fuentes lo exijan.

No equivale a:

* reconocimiento;
* cambio de titulación;
* ni producción automática de efecto académico.

Cuando se requiera acreditación deberá utilizarse la responsabilidad funcional correspondiente sin desplegar íntegramente el proceso especializado.

### 12.12. Reconocimiento

El reconocimiento constituye un hecho funcional distinto de la mera existencia o acreditación del antecedente.

Cuando sea necesario para que un antecedente produzca efecto deberá utilizarse el Resultado del comportamiento responsable.

No deberá inferirse reconocimiento por:

* semejanza;
* coincidencia de nombre;
* existencia de Documento;
* ni simple validez histórica.

### 12.13. Prerrequisito y requisito

Un Prerrequisito o requisito satisfecho anteriormente no se considera automáticamente satisfecho en el nuevo Titulo.

Su eventual aprovechamiento dependerá, según corresponda, de:

* validez;
* aplicabilidad;
* Normativa;
* momento;
* evidencia;
* acreditación;
* y reconocimiento.

### 12.14. Condiciones de acceso y condiciones de obtención

`DA-006` deberá conservar la diferencia entre:

**condiciones necesarias para permitir el cambio o acceso al nuevo Titulo**

y:

**condiciones que deberán satisfacerse posteriormente para obtener dicho Titulo**.

Una condición exclusivamente posterior no deberá utilizarse automáticamente para impedir un cambio válido.

### 12.15. Practica

Una Practica histórica puede constituir antecedente.

Su utilización posterior no significa:

`nueva realización de la Practica`.

No deberá duplicarse, renombrarse ni alterar su Resultado para simular una nueva ejecución en el contexto de destino.

### 12.16. Resultado histórico

Un Resultado anterior conserva su contexto original.

No se transforma automáticamente en:

`Resultado del nuevo contexto`.

Podrá constituir antecedente cuando las reglas responsables lo permitan.

Deberá mantenerse diferenciada la noción de:

`Resultado histórico`

respecto de:

`Resultado funcional de CU-007`.

### 12.17. Documento y evidencia

Un Documento previo conserva su procedencia y finalidad histórica.

Su existencia no implica automáticamente que sea:

* válido;
* vigente;
* suficiente;
* aplicable;
* ni adecuado para acreditar una condición concreta del nuevo Titulo.

Cuando se utilice deberá conservarse trazabilidad suficiente de:

* procedencia;
* finalidad;
* vigencia;
* hecho acreditado;
* y contexto de utilización.

### 12.18. Fecha

Los hechos temporales funcionales se representarán mediante:

`Fecha`

conforme al modelo vigente.

Las Fechas propias del cambio no deberán confundirse con:

* timestamps técnicos;
* Fechas históricas de antecedentes;
* Fechas de prácticas;
* Fechas de Resultados;
* Fechas de acreditación;
* ni otros hechos temporales distintos.

### 12.19. Normativa

La Normativa puede condicionar:

* acceso;
* Prerrequisitos;
* vigencia;
* validez;
* aplicabilidad;
* acreditación;
* reconocimiento;
* y consecuencias del cambio.

Deberá conservarse el contexto normativo aplicable al momento correspondiente.

Un cambio normativo posterior no deberá reinterpretar automáticamente la decisión histórica ya adoptada.

### 12.20. Consecuencias económicas

Los hechos económicos anteriores permanecen vinculados a su contexto histórico.

Cuando el cambio genere una consecuencia económica nueva deberá utilizarse el ámbito funcional responsable.

No deberán modificarse retroactivamente:

* Pagos;
* `ObligacionEconomica`;
* `ApunteContable`;
* compensaciones;
* ni otros hechos económicos históricos

para simular el nuevo contexto.

### 12.21. Situación académica

La situación académica anterior pertenece a su contexto histórico.

La situación académica del nuevo contexto deberá determinarse nuevamente cuando corresponda.

Por tanto:

`situación académica anterior`

no equivale a:

`situación académica del nuevo contexto`.

Tampoco:

`cambio de titulación realizado`

equivale automáticamente a:

* situación académica favorable;
* satisfacción completa de requisitos;
* ni obtención del Titulo.

### 12.22. Auditoria

`Auditoria`

puede conservar información sobre actuaciones relevantes.

No sustituye:

* contexto académico anterior;
* nuevo contexto;
* Fecha;
* antecedentes;
* acreditaciones;
* reconocimientos;
* Documentos;
* Normativa;
* consecuencias;
* Resultados;
* ni demás hechos necesarios para reconstruir funcionalmente el cambio.

El histórico deberá ser interpretable sin depender exclusivamente de Auditoria.

### 12.23. Gestor y Usuario

`Gestor`

representa al actor funcional que persigue el objetivo.

`Usuario`

representa, cuando corresponda, una identidad de acceso.

Ambos conceptos permanecen diferenciados.

La existencia de un Usuario autenticado no implica automáticamente:

* capacidad funcional de Gestor;
* autorización suficiente;
* ni validez del cambio solicitado.

### 12.24. Resultado funcional

Los únicos Resultados finales de `DA-006` serán:

`Cambio de titulación realizado`

y:

`Cambio de titulación no realizado`.

No se incorporará:

`Cambio de titulación indeterminado`.

Estos Resultados no deberán confundirse con:

* Resultado de acreditación;
* Resultado de reconocimiento;
* Resultado económico;
* Resultado de situación académica;
* ni otros Resultados especializados utilizados durante el recorrido.

### 12.25. Invariantes conceptuales de DA-006

La futura representación UML deberá respetar, como mínimo, las siguientes invariantes:

1. el Alumno mantiene la misma identidad académica antes y después del cambio;
2. el contexto académico anterior permanece conservado;
3. el Titulo anterior no se transforma en el nuevo Titulo;
4. el nuevo Titulo corresponde a un contexto funcional diferente;
5. un cambio de Acta dentro del mismo Titulo no se representa como cambio de titulación;
6. un `AlumnoActa` histórico no se modifica para transformarse en una participación del nuevo contexto;
7. un nuevo `AlumnoActa` solo existe cuando hay participación real en una Acta del nuevo Titulo;
8. un antecedente existente no es automáticamente utilizable;
9. validez y aplicabilidad permanecen diferenciadas;
10. acreditación y reconocimiento permanecen diferenciados;
11. un antecedente no válido no produce efecto automático en el nuevo contexto;
12. un antecedente válido pero no aplicable permanece histórico sin producir efecto automático;
13. un reconocimiento requerido no se infiere implícitamente;
14. una Practica histórica no equivale a una nueva realización;
15. un Resultado histórico no equivale a un Resultado nuevo;
16. un requisito satisfecho anteriormente no queda automáticamente satisfecho en el nuevo Titulo;
17. un Documento existente no constituye automáticamente evidencia suficiente;
18. la información declarada no sustituye la acreditación exigible;
19. las Fechas propias del cambio no sustituyen las Fechas históricas de otros hechos;
20. la Normativa aplicable se interpreta según el contexto temporal correspondiente;
21. los hechos económicos anteriores no se reescriben para representar consecuencias nuevas;
22. la situación académica anterior no se copia al nuevo contexto;
23. condiciones de acceso y condiciones de obtención permanecen diferenciadas;
24. `Auditoria` no sustituye el histórico funcional;
25. la consolidación solo se alcanza después de comprobar las condiciones necesarias;
26. la coherencia global se comprueba posteriormente conforme al recorrido vigente;
27. la trazabilidad suficiente es necesaria para considerar correctamente concluido el cambio;
28. únicamente existen los Resultados realizado y no realizado.

### 12.26. Correspondencia material prevista

Una vez construido el diagrama deberá poder seguirse la cadena:

`CU-007`

→ objetivo, actor, recorridos, alternativas, excepciones y Resultados;

`PRC-009`

→ proceso funcional principal relacionado;

`RF directos`

→ capacidades funcionales exigidas;

`RN directas`

→ condiciones, restricciones y decisiones;

`DOM-001 / DOM-002 / DOM-003`

→ significado conceptual e invariantes;

`DA-006`

→ documentación responsable de la representación de actividad;

`Visual Paradigm 17`

→ representación UML material;

`XMI`

→ contraste estructural cuando se utilice.

Actualmente esta correspondencia material se encuentra:

**materializada y contrastada documental, visual y estructuralmente.**

---

## 13. Criterios de validación

### 13.1. Estado de la validación

Los criterios de esta sección deberán utilizarse durante la construcción, revisión incremental, revisión visual, contraste mediante XMI y revisión formal previa a consolidación.

En el estado actual:

**criterios definidos = sí.**

**criterios evaluados formalmente = 152 de 152.**

**criterios satisfechos = 152.**

**criterios que requieren corrección = 0.**

**criterios pendientes de evaluación formal = 0.**

Durante la revisión formal cada criterio se ha clasificado como:

* **satisfecho**;
* **requiere corrección**;
* **no aplicable**, únicamente con justificación expresa.

### 13.2. Justificación y fuentes — criterios 1–10

1. Existe una necesidad real que justifica `DA-006`.
2. El diagrama aporta claridad adicional respecto del flujo textual de `CU-007`.
3. `CU-007 — Cambiar de titulación` permanece identificado como fuente funcional principal.
4. `PRC-009 — Gestionar un cambio de titulación` permanece identificado como proceso principal relacionado.
5. Los requisitos funcionales directos utilizados corresponden a la clasificación vigente de `CU-007`.
6. Las reglas de negocio directas utilizadas corresponden a la clasificación vigente de `CU-007`.
7. Las fuentes contextuales no se convierten artificialmente en fuentes directas.
8. Los procesos especializados mantienen su responsabilidad propia.
9. Ningún comportamiento se introduce únicamente por analogía con otros diagramas.
10. La documentación histórica, cuando se consulte, actúa únicamente como apoyo y contraste.

**Resultado de revisión — criterios 1–10: satisfecho (10/10).**

La revisión documental y transversal confirma que `DA-006` se encuentra justificado por la complejidad del cambio de titulación y mantiene como fuentes funcionales principales `CU-007` y `PRC-009`. La clasificación de requisitos y reglas utilizada coincide con la vigente en `CU-007`; las fuentes contextuales no se elevan artificialmente a directas; y los procesos especializados se utilizan únicamente dentro de la responsabilidad que les corresponde.

El contraste con la representación material no revela comportamiento añadido por simple analogía con `DA-004` o `DA-005`. Estos diagramas actúan únicamente como precedentes de representación. Tampoco se ha utilizado documentación histórica para introducir comportamiento no respaldado por fuentes vigentes.

No se identifica ninguna incidencia en los criterios 1–10.

### 13.3. Nivel y granularidad — criterios 11–20

11. El diagrama permanece en nivel funcional o conceptual.
12. No aparecen controladores, servicios, repositorios, tablas, endpoints, frameworks ni decisiones de implementación.
13. Las Actions expresan comportamiento funcional.
14. La granularidad permite comprender el cambio sin reproducir literalmente cada paso de CU-007.
15. Ninguna Action existe únicamente porque exista una frase equivalente en una fuente textual.
16. Las decisiones relevantes permanecen visibles aunque varias comprobaciones textuales se agrupen.
17. Las responsabilidades especializadas se representan mediante el Resultado necesario sin reproducir procesos completos.
18. La constitución de `AlumnoActa` se interpreta conceptualmente y no como persistencia técnica.
19. Las Fechas se interpretan funcionalmente y no como timestamps técnicos.
20. La complejidad del diagrama sigue siendo proporcional al valor documental aportado.

**Resultado de revisión — criterios 11–20: satisfecho (10/10).**

El Markdown, el XMI y la representación visual mantienen `DA-006` en nivel funcional o conceptual. No aparecen controladores, servicios, repositorios, tablas, endpoints, frameworks, transacciones ni otros elementos de implementación. Las Actions describen responsabilidades funcionales y los Decision Node hacen visibles las decisiones relevantes sin convertir el diagrama en una transcripción literal de `CU-007`.

Las responsabilidades especializadas de acreditación, reconocimiento, situación académica y economía se representan por la necesidad y Resultado funcional que `DA-006` consume, sin desplegar íntegramente sus procesos responsables. La constitución de `AlumnoActa` permanece conceptual y condicionada a participación real, y las Fechas se tratan como hechos funcionales diferenciados de marcas técnicas.

La complejidad material es elevada, pero resulta proporcional al número de decisiones, convergencias, tratamientos condicionados y trazabilidad que deben mantenerse visibles. No se identifica ninguna incidencia en los criterios 11–20.

### 13.4. Particiones y responsabilidades — criterios 21–30

21. Se utilizan únicamente las particiones necesarias.
22. `Gestor` representa al actor funcional principal.
23. `Sistema` representa responsabilidad funcional y no actor UML.
24. No se crea una partición `Alumno` sin interacción externa justificada.
25. No se crea una partición `Usuario` únicamente por identidad o autorización.
26. No se crean particiones para Titulo, AlumnoActa, Documento, Normativa, Auditoria u otros conceptos de dominio.
27. No se crean particiones para procesos especializados.
28. No se crean particiones técnicas.
29. El cambio de responsabilidad entre Gestor y Sistema puede seguirse sin ambigüedad.
30. El Resultado vuelve al Gestor mediante una actuación funcional ordinaria.

**Resultado de revisión — criterios 21–30: satisfecho (10/10).**

La representación utiliza únicamente las particiones `Gestor` y `Sistema`. `Gestor` conserva el papel de actor funcional principal y `Sistema` representa responsabilidad funcional, no un actor UML. No existen particiones para Alumno, Usuario, Titulo, AlumnoActa, Documento, Normativa, Auditoria, procesos especializados ni elementos técnicos.

El cambio de responsabilidad puede seguirse sin ambigüedad: el Gestor inicia mediante `Solicitar cambio de titulación` y recibe finalmente el Resultado mediante las Actions `Conocer Resultado de cambio de titulación realizado` o `Conocer Resultado de cambio de titulación no realizado`. El Alumno permanece como sujeto funcional afectado, no como participante externo artificial.

No se identifica ninguna incidencia en los criterios 21–30.

### 13.5. Inicio, identificación y clasificación — criterios 31–40

31. El flujo comienza mediante la solicitud del Gestor.
32. El Alumno se identifica antes de cualquier consolidación.
33. El nuevo Titulo se identifica suficientemente.
34. El Titulo anterior se determina cuando resulte necesario para interpretar o reconstruir el cambio.
35. La ausencia de necesidad de identificar individualmente el Titulo anterior no se convierte en error automático.
36. Se determina si la actuación constituye realmente un cambio de titulación.
37. Un traslado entre Actas del mismo Titulo abandona correctamente el recorrido de DA-006.
38. Una incorporación ordinaria no continúa artificialmente como cambio de titulación.
39. La identificación de otro objetivo no se interpreta como fallo del otro objetivo.
40. Ninguna actuación incompatible produce un cambio de titulación ficticio.

**Resultado de revisión — criterios 31–40: satisfecho (10/10).**

El flujo comienza con la solicitud del Gestor y realiza la identificación del Alumno y del nuevo Titulo antes de cualquier consolidación. El Titulo anterior se determina únicamente cuando resulta necesario; la rama que no requiere dicha identificación converge sin considerarse error.

La decisión `¿La actuación corresponde a un cambio de titulación?` preserva la frontera funcional con otros objetivos. La rama de traslado entre Actas del mismo Titulo pasa por `Determinar que la actuación corresponde a un traslado entre Actas del mismo Titulo`, y la rama de otra actuación pasa por `Determinar que la actuación corresponde a otro objetivo funcional`, antes de converger hacia el Resultado no realizado de `DA-006`. Estas Actions conservan la causa y dejan explícito que el otro objetivo no se considera fallido ni se ejecuta automáticamente.

Por ello, ninguna actuación incompatible continúa artificialmente por el recorrido positivo ni produce un cambio de titulación ficticio. No se identifica ninguna incidencia en los criterios 31–40.

### 13.6. Autorización y condiciones — criterios 41–50

41. La autorización efectiva permanece diferenciada del actor Gestor.
42. La autorización insuficiente impide continuar hacia la consolidación.
43. Las condiciones del nuevo Titulo se determinan en su propio contexto.
44. Las condiciones de acceso se mantienen diferenciadas de las condiciones de obtención.
45. Una condición exclusivamente futura no impide indebidamente el cambio.
46. Los Prerrequisitos exigibles se comprueban cuando corresponda.
47. La Normativa aplicable se determina cuando resulta necesaria.
48. El momento funcional de aplicación de las condiciones puede interpretarse correctamente.
49. Las condiciones necesarias se comprueban antes de consolidar el cambio.
50. Una condición no satisfecha no se oculta mediante una guarda genérica o ambigua.

**Resultado de revisión — criterios 41–50: satisfecho (10/10).**

La revisión documental, material y transversal confirma que la autorización efectiva se mantiene diferenciada del papel funcional de `Gestor` y que una autorización insuficiente abandona el recorrido satisfactorio antes de cualquier consolidación. Las condiciones aplicables se determinan respecto del nuevo Titulo, manteniendo separadas las condiciones de acceso de las condiciones posteriores de obtención.

Los Prerrequisitos y la Normativa se tratan de forma contextual y temporal cuando resultan aplicables. La representación no convierte condiciones futuras de obtención en impedimentos automáticos para efectuar el cambio, y la comprobación agregada de las condiciones realmente necesarias se realiza inmediatamente antes de `Consolidar cambio de titulación`. Las guardas utilizadas conservan significado funcional y no ocultan una condición insatisfecha mediante expresiones técnicas o genéricas.

No se identifica ninguna incidencia en los criterios 41–50.

### 13.7. Antecedentes — criterios 51–65

51. Los antecedentes potencialmente relevantes se identifican de forma diferenciada.
52. La ausencia de antecedentes constituye un recorrido ordinario válido.
53. Identificar un antecedente no equivale a considerarlo utilizable.
54. La validez se comprueba separadamente.
55. La aplicabilidad al nuevo Titulo se comprueba separadamente.
56. Un antecedente no válido permanece histórico y no produce efecto automático.
57. Un antecedente válido pero no aplicable permanece histórico sin producir efecto automático.
58. El ciclo permite evaluar varios antecedentes de forma independiente.
59. El retorno del ciclo no salta indebidamente comprobaciones obligatorias.
60. El cierre individual de un antecedente no implica cierre del conjunto completo.
61. El cierre del conjunto no significa que todos los antecedentes hayan sido aprovechados.
62. Los antecedentes parcialmente aprovechables pueden tratarse sin copiar el conjunto completo.
63. Los efectos de distintos antecedentes no se fusionan indebidamente.
64. La procedencia de un antecedente utilizado puede conservarse.
65. El ciclo no introduce concurrencia artificial.

**Resultado de revisión — criterios 51–65: satisfecho (15/15).**

El XMI y la representación visual confirman que los antecedentes se identifican primero como potencialmente relevantes y que la ausencia de antecedentes constituye un recorrido ordinario. Cada antecedente se evalúa individualmente mediante comprobaciones diferenciadas de validez y aplicabilidad, sin que la mera identificación, validez o semejanza implique utilización automática.

El ciclo permite tratar varios antecedentes de forma independiente y retorna correctamente a `¿Quedan antecedentes por evaluar?` después del cierre individual. Los recorridos de antecedente utilizable y no utilizable convergen sin cerrar prematuramente el conjunto; el cierre global mediante `Conjunto de antecedentes tratado` significa únicamente que ha terminado la evaluación del conjunto. No existe copia global de antecedentes, fusión indebida de sus efectos ni concurrencia artificial mediante Fork/Join.

La estructura preserva además la posibilidad de conservar la procedencia del antecedente realmente utilizado y mantiene históricos aquellos que no resultan válidos o aplicables.

No se identifica ninguna incidencia en los criterios 51–65.

### 13.8. Acreditación y reconocimiento — criterios 66–77

66. Acreditación y reconocimiento permanecen diferenciados.
67. La necesidad de acreditación puede determinarse por antecedente o condición cuando corresponda.
68. La información declarada no sustituye evidencia exigible.
69. Un Resultado de acreditación insuficiente no crea evidencia ficticia.
70. La falta de acreditación de un antecedente no invalida automáticamente todo el cambio salvo que una condición necesaria dependa de ella.
71. La necesidad de reconocimiento se determina independientemente de la mera acreditación.
72. No se infiere reconocimiento por semejanza o coincidencia nominal.
73. Un reconocimiento requerido utiliza el Resultado del comportamiento responsable.
74. Un reconocimiento no favorable afecta al antecedente correspondiente y no necesariamente al cambio completo.
75. La procedencia del reconocimiento puede reconstruirse cuando resulte necesaria.
76. No se crea reconocimiento implícito mediante una Action genérica.
77. Un antecedente solo se utiliza cuando satisface las condiciones necesarias para producir ese efecto.

**Resultado de revisión — criterios 66–77: satisfecho (12/12).**

La acreditación y el reconocimiento permanecen material y conceptualmente separados. `¿Requiere acreditación?` y `¿Requiere reconocimiento?` constituyen decisiones independientes; una acreditación insuficiente conduce al tratamiento del antecedente como no utilizable y no fabrica evidencia ni determina por sí sola el Resultado global del cambio. Del mismo modo, un reconocimiento no válido o no aplicable afecta al antecedente concreto y solo podrá impedir finalmente el cambio cuando su efecto resulte imprescindible para una condición necesaria.

La representación consume únicamente el Resultado funcional de las responsabilidades especializadas y no reproduce íntegramente `PRC-013` ni `PRC-005`. Tampoco infiere reconocimiento por semejanza, coincidencia nominal o acreditación previa. El recorrido hacia `Determinar antecedente utilizable` exige que las comprobaciones aplicables permitan realmente producir el efecto correspondiente, conservando la procedencia cuando sea necesaria para reconstruirlo.

No se identifica ninguna incidencia en los criterios 66–77.

### 13.9. Conservación histórica y nuevo contexto — criterios 78–90

78. El contexto académico anterior se conserva explícitamente.
79. El Titulo anterior no se modifica para representar el nuevo contexto.
80. Los hechos académicos anteriores permanecen vinculados a su contexto original.

**Resultado de revisión — criterios 78–80: satisfecho (3/3).**

La representación material contiene expresamente `Conservar contexto académico anterior` antes de determinar el nuevo contexto. El Titulo anterior se identifica únicamente cuando resulta necesario para interpretar o reconstruir el cambio y no se modifica para representar el destino. Los antecedentes, prácticas, Resultados, requisitos satisfechos y demás hechos académicos previos permanecen asociados a su contexto histórico original; su eventual efecto posterior depende de las comprobaciones de validez, aplicabilidad, acreditación y reconocimiento que correspondan.

No se identifica ninguna incidencia en los criterios 78–80.
81. Una Practica histórica no se representa como nueva realización.
82. Un Resultado histórico no se representa como Resultado nuevo.
83. Un requisito satisfecho anteriormente no aparece automáticamente satisfecho en el nuevo Titulo.
84. La situación académica anterior no se copia al nuevo contexto.
85. El nuevo contexto dispone de identidad funcional propia.
86. Un nuevo `AlumnoActa` solo se constituye cuando existe participación real en una Acta.
87. Un `AlumnoActa` histórico no se transforma en la nueva participación.
88. La rama sin necesidad de `AlumnoActa` continúa de forma válida.
89. Los cambios sucesivos pueden interpretarse como ejecuciones independientes y trazables.
90. Un recorrido no satisfactorio no destruye ni reescribe el contexto anterior.

**Resultado de revisión — criterios 81–90: satisfecho (10/10).**

La conservación histórica se mantiene durante todo el recorrido: una Practica o Resultado anterior no se recrea, los requisitos previamente satisfechos no se trasladan automáticamente y la situación académica anterior no se copia. El nuevo contexto conserva identidad funcional propia y solo se constituye un `AlumnoActa` nuevo cuando existe participación real en una Acta; en caso contrario, la rama converge válidamente sin crear una participación ficticia. Los recorridos no satisfactorios conservan el contexto anterior y no producen reescritura retroactiva.

No se identifica ninguna incidencia en los criterios 81–90.

### 13.10. Documento, Fecha, Normativa y economía — criterios 91–102

91. Un Documento existente no se considera automáticamente válido para el nuevo contexto.
92. La finalidad y procedencia documental pueden conservarse cuando resulte necesario.
93. Las Fechas del cambio permanecen diferenciadas de Fechas históricas de otros hechos.
94. Las Fechas no se sustituyen por timestamps técnicos.
95. La Normativa aplicable conserva su referencia temporal y contextual.
96. Una modificación normativa posterior no altera automáticamente una decisión histórica.
97. La ausencia de consecuencias económicas constituye un recorrido ordinario.
98. La existencia de consecuencias económicas no implica automáticamente Pago u ObligacionEconomica.
99. Los hechos económicos anteriores permanecen diferenciados de nuevas consecuencias.
100. El diagrama utiliza solo el Resultado económico necesario y no despliega la gestión económica completa.
101. El tratamiento documental no despliega íntegramente PRC-013.
102. Las ramas documentales y económicas permanecen subordinadas al objetivo del cambio.

**Resultado de revisión — criterios 91–102: satisfecho (12/12).**

Documento, Fecha, Normativa y consecuencias económicas permanecen como responsabilidades condicionadas y subordinadas al cambio de titulación. La existencia de un Documento no se convierte en validez o cumplimiento automático; las Fechas funcionales del cambio se mantienen diferenciadas de hechos históricos y de timestamps técnicos; y la Normativa conserva vigencia, ámbito y referencia temporal sin retroactividad automática. La rama económica permite ausencia ordinaria de consecuencias y, cuando existen, determina únicamente lo necesario para el cambio sin crear automáticamente `Pago` u `ObligacionEconomica` ni desplegar la gestión económica completa. Del mismo modo, el tratamiento documental no reproduce íntegramente `PRC-013`.

No se identifica ninguna incidencia en los criterios 91–102.

### 13.11. Consolidación, situación académica, coherencia y trazabilidad — criterios 103–114

103. Las condiciones necesarias se comprueban antes de la consolidación.
104. La consolidación no se confunde con solicitud ni autorización.
105. Las actuaciones preparatorias no se interpretan como cambio realizado.
106. La situación académica posterior se determina únicamente cuando corresponda.
107. Situación académica no favorable no equivale automáticamente a cambio no realizado.
108. Cambio realizado no equivale a obtención del Titulo.
109. La coherencia global se comprueba después de la consolidación conforme al recorrido vigente.
110. Una incoherencia global impide considerar correctamente concluido el cambio.
111. La trazabilidad funcional se conserva antes de determinar el Resultado satisfactorio definitivo.
112. `Auditoria` no sustituye el histórico funcional.
113. La trazabilidad permite reconstruir suficientemente el paso del contexto anterior al nuevo.
114. Trazabilidad insuficiente conduce a cambio no realizado cuando impide considerar documentalmente completo el cambio.

**Resultado de revisión — criterios 103–114: satisfecho (12/12).**

El orden material es coherente: primero se comprueban las condiciones necesarias, después se consolida funcionalmente el cambio, posteriormente se determina la situación académica solo cuando corresponde, se comprueba la coherencia global y finalmente se conserva trazabilidad e histórico antes del Resultado satisfactorio definitivo. La consolidación no se confunde con solicitud, autorización ni actuaciones preparatorias; tampoco equivale a obtención del Titulo. Una situación académica no favorable no convierte automáticamente el cambio en no realizado. `Auditoria` permanece complementaria y no sustituye el histórico funcional.

No se identifica ninguna incidencia en los criterios 103–114.

### 13.12. Resultados, excepciones y UML — criterios 115–128

115. Solo existen `Cambio de titulación realizado` y `Cambio de titulación no realizado`.
116. No existe Resultado `indeterminado`.
117. Los recorridos no satisfactorios derivan de condiciones funcionales respaldadas.
118. No se introduce una excepción genérica `Error`.
119. No se introduce un recorrido `Fallo técnico` sin fuente responsable.
120. Las excepciones equivalentes se agrupan cuando ello mejora la legibilidad sin perder trazabilidad.

**Resultado de revisión — criterios 115–120: satisfecho (6/6).**

La representación conserva exactamente los dos Resultados previstos por `CU-007`: `Cambio de titulación realizado` y `Cambio de titulación no realizado`, sin Resultado indeterminado. Los recorridos negativos responden a condiciones funcionales concretas y no introducen excepciones genéricas `Error` ni `Fallo técnico`. Las causas compatibles convergen en el corredor común de no realizado sin perder su causa funcional previa, incluida la clasificación de traslado entre Actas del mismo Titulo u otro objetivo funcional.

No se identifica ninguna incidencia en los criterios 115–120.
121. Los Decision Nodes representan condiciones reales del comportamiento.
122. Las guardas son semánticas, comprensibles y coherentes entre sí.
123. Los Merge Nodes representan convergencia y no sincronización.
124. No se utilizan Fork o Join sin concurrencia funcional real.
125. Los conceptos de dominio no se convierten automáticamente en Object Nodes.
126. Los dos Resultados permanecen visualmente diferenciados hasta sus Activity Finals.
127. Conocer el Resultado por el Gestor no se transforma artificialmente en Notificacion independiente.
128. No se introducen elementos UML únicamente para aumentar la complejidad visual.

**Resultado de revisión — criterios 121–128: satisfecho (8/8).**

Los Decision Nodes y sus guardas expresan condiciones funcionales reales y semánticas. Los Merge Nodes se utilizan como convergencias de alternativas y no como sincronización; no se introduce concurrencia funcional mediante Fork o Join. Los conceptos de dominio permanecen como conceptos utilizados por el comportamiento y no se transforman automáticamente en Object Nodes. Los dos Resultados conservan terminaciones visuales diferenciadas y el conocimiento del Resultado por el `Gestor` permanece como actuación funcional ordinaria, no como `Notificacion` independiente.

No se identifica ninguna incidencia en los criterios 121–128.

### 13.13. Correspondencia canónica y materialización — criterios 129–140

129. El diagrama utiliza el nombre `DA-006 — Cambiar de titulación`.
130. El Activity Diagram materializa la unidad conceptual definida por `DA-006`.
131. Cada elemento UML significativo dispone de Documentation suficiente cuando corresponda.
132. La `Documentation` canónica está definida por `DA-006` y se repite de forma controlada en la guía específica de implementación.
133. La Activity Partition `Gestor` conserva la denominación canónica y Documentation contextual propia, sin confundirse con el Actor UML canónico ni requerir conectores UML artificiales entre ambos.
134. No se crean actores, clases, componentes o servicios sin fuente responsable.
135. Los procesos especializados no se reproducen íntegramente.
136. Las decisiones adoptadas en Visual Paradigm no contradicen silenciosamente las fuentes.
137. Las correcciones funcionales detectadas durante la construcción se trasladan primero a la fuente responsable cuando proceda.
138. La guía específica de implementación permite construir el diagrama sin búsquedas documentales repetitivas.
139. El inventario de la familia refleja la existencia de DA-006 cuando corresponda.
140. La numeración DA se mantiene independiente de CU, PRC y DS.

**Resultado de revisión — criterios 129–140: satisfecho (12/12).**

El Activity Diagram materializa la unidad conceptual `DA-006 — Cambiar de titulación`. La `Documentation` significativa permanece definida canónicamente y se repite de forma controlada en la guía específica de implementación, que permite reconstruir el modelo sin búsquedas repetitivas. La `Activity Partition` `Gestor` mantiene la denominación canónica y Documentation contextual propia sin confundirse con el Actor UML canónico ni relacionarse con él mediante conectores artificiales, conforme a `NOM-002`. Los procesos especializados se mantienen en su propia responsabilidad y no se han creado actores, clases, componentes o servicios sin fuente responsable. El inventario de la familia contiene DA-006 y la numeración permanece independiente de las demás familias.

No se identifica ninguna incidencia en los criterios 129–140 después de alinear el criterio 133 con la normativa UML vigente.

### 13.14. Revisión visual y XMI — criterios 141–152

141. El recorrido principal puede seguirse visualmente de arriba hacia abajo.
142. Las particiones Gestor y Sistema se distinguen claramente.
143. El corredor de `Cambio de titulación no realizado` no provoca cruces que impidan comprender el flujo.
144. La zona de antecedentes puede seguirse sin ambigüedad.
145. El retorno del ciclo de antecedentes resulta legible.
146. Acreditación y reconocimiento permanecen visualmente distinguibles.
147. La conservación del contexto anterior queda visible sin dominar innecesariamente el diagrama.
148. Consolidación, situación académica posterior, coherencia global y trazabilidad conservan el orden previsto.
149. Los dos finales pueden distinguirse claramente.
150. No existen solapamientos que impidan leer Actions, guardas o Control Flows.
151. El XMI, cuando se exporte, refleja suficientemente la estructura material.
152. La revisión mediante XMI no sustituye la revisión visual ni funcional.

**Resultado de revisión — criterios 141–152: satisfecho (12/12).**

La revisión visual confirma que el recorrido principal puede seguirse de arriba hacia abajo, las particiones `Gestor` y `Sistema` se distinguen con claridad, el corredor de no realizado conserva legibilidad, la zona y el retorno del ciclo de antecedentes pueden seguirse sin ambigüedad y acreditación y reconocimiento permanecen diferenciados. El tramo final conserva el orden consolidación → situación académica cuando corresponda → coherencia global → trazabilidad → Resultado, y los dos Activity Finals se distinguen claramente.

El XMI final refleja suficientemente la estructura material revisada, incluidos los Control Flows de clasificación, el corredor común no realizado, las convergencias, los recorridos de Resultado y la pertenencia de los elementos de DA-006 al ámbito de diagramas de actividad. Su utilización se mantiene como contraste estructural complementario de la revisión visual y funcional.

No se identifica ninguna incidencia en los criterios 141–152.

### 13.15. Resultado formal de la revisión

La revisión formal completa de los:

**152 criterios**

se ha realizado combinando:

* contraste del documento `DA-006`;
* representación material en Visual Paradigm 17;
* Documentation incorporada durante la construcción;
* revisión incremental por bloques;
* revisión visual completa;
* contraste estructural mediante XMI;
* y contraste transversal con las fuentes vigentes responsables, especialmente `ARQ-000`, `NOM-001`, `NOM-002`, `DOM-002`, `DOM-003`, `RF-000`, las RN aplicables, `PRC-009`, procesos especializados relacionados, `CU-007`, `DA-000` y los precedentes `DA-004` y `DA-005` únicamente cuando ha resultado pertinente como referencia de representación.

Resultado:

**criterios evaluados formalmente = 152/152.**

**criterios satisfechos = 152.**

**criterios que requieren corrección = 0.**

**criterios no aplicables = 0.**

Por tanto:

**revisión formal = satisfactoria.**

La revisión formal ha sido complementada posteriormente por la revisión global y transversal final previa a la consolidación.

---

## 14. Cuestiones abiertas y estado

### 14.1. Estado documental actual

`DA-006 — Cambiar de titulación`

se encuentra en:

**Versión 1.0 — Consolidado.**

La construcción material, la revisión visual, el contraste XMI, la revisión formal de los 152 criterios y la revisión global y transversal final se encuentran completados satisfactoriamente.

No permanece ninguna cuestión funcional, UML, documental o material conocida que impida utilizar `DA-006` como referencia vigente.

### 14.2. Decisiones ya establecidas

Se consideran establecidas para la construcción inicial:

* fuente funcional principal: `CU-007`;
* proceso principal relacionado: `PRC-009`;
* nivel funcional o conceptual;
* un único Activity Diagram inicialmente;
* dos Activity Partitions: `Gestor | Sistema`;
* Alumno como sujeto funcional y no partición;
* ausencia inicial de particiones técnicas;
* conservación explícita del contexto anterior;
* nuevo contexto independiente;
* Titulo anterior determinado cuando resulte necesario;
* separación entre condiciones de acceso y de obtención;
* tratamiento iterativo de antecedentes;
* separación entre validez y aplicabilidad;
* separación entre acreditación y reconocimiento;
* constitución condicionada de `AlumnoActa`;
* consecuencias económicas condicionadas;
* ausencia de concurrencia funcional obligatoria;
* ausencia inicial de Fork y Join;
* agrupación de excepciones por efecto funcional;
* consolidación antes de la comprobación global posterior conforme al recorrido vigente;
* trazabilidad funcional obligatoria;
* y únicamente dos Resultados finales.

### 14.3. Cuestiones de representación resueltas durante la construcción

Las cuestiones de representación identificadas antes de la construcción han sido revisadas materialmente durante la elaboración incremental del Activity Diagram.

Se consideran resueltos y suficientemente validados:

1. la granularidad gráfica de las Actions;
2. el conjunto de Decision Nodes visibles;
3. el número y ubicación funcional de Merge Nodes;
4. el retorno del ciclo de antecedentes;
5. el corredor común de cambio no realizado;
6. la anchura relativa de las particiones;
7. la separación espacial entre acreditación y reconocimiento;
8. la constitución opcional de `AlumnoActa`;
9. el tratamiento económico condicionado;
10. la situación académica posterior condicionada;
11. la secuencia consolidación → coherencia global;
12. la ubicación de la trazabilidad antes del Resultado satisfactorio definitivo;
13. la decisión de no incorporar notas extensas que perjudiquen la legibilidad;
14. los nombres necesarios para conservar legibilidad sin alterar significado;
15. y la conservación de un único Activity Diagram, al resultar todavía legible y funcionalmente coherente.

No permanece actualmente ninguna cuestión funcional o material conocida en este bloque que obligue a reabrir la construcción.

### 14.4. Activity Diagram material

Actualmente:

**Activity Diagram creado en Visual Paradigm 17 = sí.**

La representación fue construida conforme a la definición canónica y a su guía específica de implementación, y posteriormente contrastada mediante representación visual y XMI.

### 14.5. Documentation de elementos

La `Documentation` canónica de los elementos UML permanece definida por este documento. La guía específica de implementación la repite de forma controlada junto al paso material correspondiente.

Esta separación permite una construcción autocontenida sin transferir autoridad semántica a la herramienta ni a la guía.

### 14.6. Revisión visual

La revisión visual completa queda:

**realizada satisfactoriamente**.

Se ha comprobado especialmente:

* legibilidad vertical;
* cruces;
* solapamientos;
* claridad de guardas;
* separación entre particiones;
* ciclo de antecedentes;
* corredor no satisfactorio;
* y diferenciación de los finales.

### 14.7. XMI

La exportación XMI ha sido:

**realizada y revisada**.

El XMI se ha utilizado como:

**mecanismo de contraste estructural**

y no como:

**fuente funcional**.

Su revisión ha permitido comprobar la estructura material, los Control Flows, guardas, convergencias, finales y pertenencia de los elementos al paquete correspondiente, complementando y no sustituyendo la revisión visual y funcional.

### 14.8. Relación con DS-007

La necesidad de Sequence Diagram ya ha sido evaluada independientemente y resulta justificada.

El futuro:

`DS-007 — Cambiar de titulación`

deberá utilizar `CU-007` como fuente funcional y podrá utilizar `DA-006` como perspectiva complementaria del flujo una vez que este se encuentre suficientemente estabilizado.

No deberá producirse una transformación mecánica:

`Action → mensaje`

ni:

`Decision Node → Combined Fragment`.

### 14.9. Propagación hacia CU-007

La revisión global y transversal final no ha identificado una nueva corrección funcional que obligue a modificar `CU-007`.

Por tanto:

**DA-006 → CU-007 = sin propagación correctiva pendiente.**

Las precisiones obtenidas durante la construcción permanecen dentro de la responsabilidad representativa de DA-006 y no alteran el objetivo, actor, condiciones, fronteras ni Resultados definidos por la fuente funcional.

### 14.10. Resultado global y transversal final

Se han completado satisfactoriamente:

* revisión formal de los 152 criterios;
* contraste con `CU-007` y `PRC-009`;
* contraste con RF y RN vigentes;
* contraste con `DOM-001`, `DOM-002` y `DOM-003`;
* contraste con `NOM-001`, `NOM-002`, `ARQ-000`, `CU-000`, `DA-000` y `DS-000` cuando corresponde;
* contraste con procesos especializados relacionados sin reproducirlos mecánicamente;
* comprobación de fronteras funcionales con `PRC-008`;
* revisión de terminología, trazabilidad, guardas, convergencias, finales y responsabilidades;
* revisión de residuos documentales incompatibles con el estado material alcanzado;
* correspondencia final de la materialización Visual Paradigm/XMI con la fuente canónica;
* revisión del inventario de la familia DA;
* y comprobación de ausencia de cuestiones abiertas bloqueantes.

Resultado:

**revisión formal = satisfactoria.**

**152/152 criterios satisfechos.**

**revisión global = satisfactoria.**

**revisión transversal final = satisfactoria.**

**correspondencia de la materialización Visual Paradigm/XMI con la fuente canónica = satisfactoria.**

**cuestiones funcionales bloqueantes = 0.**

**cuestiones UML o materiales bloqueantes = 0.**

**residuos documentales bloqueantes = 0.**

### 14.11. Consolidación

Después de completar satisfactoriamente la construcción documental y material, la incorporación de `Documentation`, la revisión visual, el contraste XMI, la revisión formal, el contraste con la documentación vigente, la revisión de residuos y la revisión global y transversal final, `DA-006 — Cambiar de titulación` queda establecido como:

**Versión 1.0 — Consolidado.**

La consolidación confirma especialmente que el cambio se dirige a un Titulo diferente, conserva íntegramente el contexto académico anterior, trata individualmente los antecedentes, mantiene separadas acreditación y reconocimiento, constituye `AlumnoActa` únicamente cuando existe participación real, diferencia Fechas, documentación y consecuencias económicas, consolida el cambio antes de la comprobación global posterior, conserva trazabilidad suficiente y utiliza únicamente los Resultados `Cambio de titulación realizado` y `Cambio de titulación no realizado`.

La consolidación no convierte el documento ni su representación en inmutables. Cualquier evolución posterior deberá revisar únicamente las fuentes y representaciones realmente afectadas y conservar la trazabilidad, coherencia funcional, coherencia UML y correspondencia documental.

---

## 15. Criterios canónicos de estructura y legibilidad

### 15.1. Principio

La representación canónica de `DA-006 — Cambiar de titulación` deberá conservar una lectura inequívoca del recorrido principal, de las responsabilidades `Gestor | Sistema`, del tratamiento de antecedentes, de la separación entre acreditación y reconocimiento, del corredor de `Cambio de titulación no realizado` y del cierre `consolidación → situación académica cuando corresponda → coherencia global → trazabilidad → Resultado`.

Los precedentes `DA-004` y `DA-005` podrán utilizarse únicamente como contraste de patrones de representación; no constituyen fuente funcional de `DA-006`.

### 15.2. Particiones y recorrido principal

La representación utiliza dos `Activity Partition`: `Gestor` y `Sistema`. `Gestor` concentra la solicitud y el conocimiento ordinario de los Resultados; `Sistema` concentra las comprobaciones, decisiones y actuaciones internas del recorrido.

La representación deberá permitir reconocer, sin inferir diseño técnico, las zonas conceptuales de identificación y delimitación, condiciones del nuevo Titulo, antecedentes, acreditación y reconocimiento cuando correspondan, nuevo contexto, tratamientos condicionados, consolidación, situación académica, coherencia global, trazabilidad y Resultados.

### 15.3. Antecedentes, acreditación y reconocimiento

El tratamiento de antecedentes deberá conservar un ciclo conceptual legible cuando existan varios antecedentes, con entrada, tratamiento individual, retorno y salida del conjunto. La ausencia de antecedentes aprovechables seguirá siendo un recorrido ordinario válido.

Acreditación y reconocimiento permanecerán diferenciados. Ninguna convergencia podrá convertir automáticamente un antecedente acreditado en reconocido ni ocultar la procedencia y el efecto funcional del antecedente utilizado.

### 15.4. Recorrido no satisfactorio y convergencias

Las causas que impidan alcanzar válidamente el objetivo podrán converger hacia el Resultado común `Cambio de titulación no realizado` sin convertir sus causas en equivalentes. La causa deberá permanecer interpretable mediante decisiones, guardas y recorrido de procedencia.

Las convergencias representarán alternativas y no concurrencia. No se incorporarán `Fork Node` o `Join Node` mientras no exista concurrencia funcional real.

### 15.5. Legibilidad y materialización

La disposición deberá permitir distinguir el recorrido satisfactorio, el ciclo de antecedentes, las responsabilidades especializadas utilizadas por Resultado y los dos finales. Las decisiones de anchura, posición, rutas de conectores, orden material de creación, reservas de espacio, bloques de construcción y checkpoints pertenecen a `DA-006-Implementacion-Visual-Paradigm.md`.

La guía de implementación podrá repetir de forma controlada estos elementos y la `Documentation` canónica para hacer autocontenida la construcción, sin adquirir autoridad semántica.

---

## 16. Guía específica de implementación


La guía de implementación enlazada conserva exclusivamente el procedimiento material específico de Visual Paradigm 17. La semántica del flujo, los elementos UML, sus nombres, guardas, responsabilidades y descripciones canónicas permanecen bajo autoridad de este documento y de sus fuentes responsables. El modelo editable, las imágenes y el XMI son materializaciones y evidencias de contraste; no constituyen fuentes canónicas independientes.
La construcción material de este Activity Diagram se mantiene en la capa de implementación:

`DA-006-Implementacion-Visual-Paradigm.md` (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-006-Implementacion-Visual-Paradigm.md`)

`DA-006` conserva la definición canónica del flujo, actividades, decisiones, guardas, convergencias, particiones, finales, trazabilidad y `Documentation` que corresponda. La guía enlazada y `NOM-004` conservan el procedimiento concreto de materialización, revisión visual, XMI y exportaciones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
