# DA-012 — Gestionar la acreditación de un requisito mediante evidencia

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-012 — Gestionar la acreditación de un requisito mediante evidencia.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | Gestionar la acreditación de un requisito mediante evidencia |
| **Identificador** | `DA-012` |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-24 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Representa mediante UML Activity Diagram el recorrido funcional por el que un Gestor determina, obtiene, comprueba y conserva la evidencia necesaria para acreditar un requisito o hecho dentro de un contexto funcional, diferenciando evidencia, validez, vigencia, aplicabilidad, suficiencia, acreditación y Resultado. |
| **Documentos relacionados** | `DA-000`, `CU-013`, `PRC-013`, `PRC-005`, `PRC-014`, `PRC-016`, `RF-000`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `NOM-001`, `NOM-002`, `NOM-004`, `ARQ-000` |
| **Dependencias** | Comportamiento funcional definido por `CU-013 — Gestionar la acreditación de un requisito mediante evidencia` y `PRC-013 — Acreditar un Requisito Mediante Evidencia`, junto con RF, RN y conceptos de dominio vigentes aplicables |
| **Palabras clave** | acreditación, evidencia, requisito, Gestor, Documento, validez, vigencia, aplicabilidad, suficiencia, Normativa, Fecha, Resultado, trazabilidad |

---

## Índice

1. [Propósito](#1-propósito)
2. [Identificación del diagrama](#2-identificación-del-diagrama)
3. [Justificación del Activity Diagram](#3-justificación-del-activity-diagram)
4. [Alcance](#4-alcance)
5. [Fuentes y trazabilidad](#5-fuentes-y-trazabilidad)
6. [Nivel de representación](#6-nivel-de-representación)
7. [Particiones y responsabilidades](#7-particiones-y-responsabilidades)
8. [Actividades principales](#8-actividades-principales)
9. [Decisiones y recorridos](#9-decisiones-y-recorridos)
10. [Resultados funcionales representados](#10-resultados-funcionales-representados)
11. [Excepciones e interrupciones](#11-excepciones-e-interrupciones)
12. [Decisiones de modelado](#12-decisiones-de-modelado)
13. [Correspondencia con la materialización UML](#13-correspondencia-con-la-materialización-uml)
14. [Correspondencia con el modelo](#14-correspondencia-con-el-modelo)
15. [Criterios de validación](#15-criterios-de-validación)
16. [Cuestiones abiertas y estado](#16-cuestiones-abiertas-y-estado)
17. [Guía específica de implementación](#17-guía-específica-de-implementación)

---

## 1. Propósito

`DA-012` representa gráficamente el recorrido funcional mediante el que el `Gestor` conduce la acreditación de un requisito o hecho mediante evidencia, desde la identificación del requisito y su contexto hasta la determinación y conservación de un Resultado funcionalmente interpretable.

El diagrama deberá permitir observar con claridad:

* qué requisito o hecho necesita acreditación y sobre qué sujeto u objeto recae;
* si resulta necesaria acreditación formal;
* qué evidencia puede resultar admisible;
* si existe evidencia interna reutilizable;
* cuándo resulta necesaria evidencia externa o complementaria;
* cómo se incorpora o queda disponible la evidencia;
* cómo se comprueban correspondencia, procedencia y contexto;
* cuándo resultan necesarias Normativa y Fecha funcional;
* cómo se diferencian validez, vigencia, ámbito, aplicabilidad y suficiencia;
* cuándo interviene un reconocimiento previamente obtenido o el proceso especializado correspondiente;
* cómo se tratan varias evidencias y las discrepancias entre ellas;
* cuándo debe solicitarse subsanación o evidencia adicional;
* cómo se diferencian acreditación positiva, no acreditación, pendiente e imposibilidad de determinar;
* cómo se conserva la evidencia efectivamente utilizada y el contexto histórico;
* y cómo el Resultado queda disponible para el proceso asociado sin ejecutar la decisión propia de dicho proceso.

El Activity Diagram no será una transcripción uno a uno de `CU-013` ni de `PRC-013`.

---

## 2. Identificación del diagrama

| Campo | Valor |
| --- | --- |
| **Identificador** | `DA-012` |
| **Nombre** | Gestionar la acreditación de un requisito mediante evidencia |
| **Tipo UML** | Activity Diagram |
| **Nivel** | Funcional o conceptual |
| **Elemento principal relacionado** | `CU-013 — Gestionar la acreditación de un requisito mediante evidencia` |
| **Proceso principal relacionado** | `PRC-013 — Acreditar un Requisito Mediante Evidencia` |
| **Actor principal relacionado** | `Gestor` |
| **Actores secundarios relacionados** | Contextuales; ninguno universalmente obligatorio |
| **Representación en Visual Paradigm 17** | Creada, revisada visualmente y contrastada mediante XMI |

### 2.1. Objetivo gráfico principal

El objetivo gráfico es representar:

**cómo una necesidad de acreditación recorre la identificación del requisito y su contexto, la obtención y evaluación de evidencia y la determinación de un Resultado sin confundir evidencia disponible con evidencia válida, aplicable, suficiente o acreditación consolidada.**

El recorrido general deberá poder seguirse como:

`necesidad de acreditación`

→ `identificación de requisito, sujeto y contexto`

→ `determinación de evidencia admisible`

→ `localización u obtención de evidencia`

→ `comprobaciones funcionales`

→ `evaluación de aplicabilidad y suficiencia`

→ `resolución de discrepancias o pendientes cuando corresponda`

→ `determinación del Resultado`

→ `conservación del contexto y evidencia utilizada`

→ `Resultado disponible para el proceso asociado`.

### 2.2. Principio funcional central

El diagrama deberá conservar expresamente:

**evidencia existente ≠ evidencia válida ≠ evidencia aplicable ≠ evidencia suficiente ≠ acreditación positiva.**

También deberá mantener:

**información declarada ≠ evidencia formal cuando esta resulte exigible.**

y:

**Resultado de acreditación ≠ decisión funcional completa del proceso asociado.**

---

## 3. Justificación del Activity Diagram

La necesidad de `DA-012` fue evaluada positivamente en `CU-013`.

El comportamiento contiene un número significativo de decisiones, alternativas, retornos y convergencias cuya comprensión mejora mediante Activity Diagram, especialmente:

* evidencia interna frente a necesidad de evidencia externa;
* información declarada frente a evidencia formal;
* evidencia disponible frente a evidencia pendiente de obtener;
* correspondencia con requisito y sujeto u objeto;
* validez y vigencia;
* competencia del emisor cuando sea exigible;
* Normativa y Fecha funcional;
* reconocimiento cuando corresponda;
* aplicabilidad;
* suficiencia individual o conjunta;
* discrepancias entre evidencias;
* necesidad de subsanación o evidencia complementaria;
* reutilización de evidencia o acreditación previa;
* acreditación positiva;
* no acreditación;
* situación pendiente;
* e imposibilidad de determinar.

Por tanto:

**existencia de DA-012 = justificada.**

No se representa cada condición textual como un `Decision Node` independiente. Las decisiones se agrupan por significado funcional para evitar una traducción mecánica de `PRC-013` y conservar la legibilidad exigida por `DA-000`.

---

## 4. Alcance

### 4.1. Incluido

`DA-012` deberá representar con granularidad funcional:

* inicio o asunción de una necesidad de acreditación;
* identificación del requisito o hecho;
* identificación del sujeto u objeto;
* conservación del contexto asociado cuando exista;
* determinación de necesidad de acreditación formal;
* determinación de evidencias admisibles;
* búsqueda de evidencia interna;
* identificación de evidencia externa o complementaria cuando sea necesaria;
* incorporación o disponibilidad de evidencia;
* comprobación de correspondencia y procedencia;
* determinación de Normativa y Fecha funcional cuando sean necesarias;
* comprobación de validez, vigencia, ámbito y competencia cuando correspondan;
* utilización de reconocimiento válido cuando sea necesario;
* comprobación de aplicabilidad y suficiencia;
* tratamiento de varias evidencias;
* tratamiento de discrepancias;
* subsanación o evidencia adicional;
* determinación de Resultado;
* conservación de `Acreditacion` y de `AcreditacionEvidencia` cuando corresponda;
* conservación del contexto histórico;
* disponibilidad del Resultado para el proceso asociado;
* e identificación de una necesidad de comunicación cuando proceda.

### 4.2. Excluido

No deberá absorber:

* la definición del requisito por el proceso asociado;
* la decisión completa del proceso asociado;
* el proceso completo de reconocimiento de antecedentes;
* la gestión completa de comunicaciones;
* la gestión completa de seguridad y autorización;
* la gestión documental genérica;
* la emisión material de certificados o documentos;
* la planificación, asignación, incorporación, traslado, desplazamiento u otros procesos asociados;
* ni decisiones técnicas de persistencia o implementación.

### 4.3. Fronteras funcionales

Cuando sea necesario reconocimiento, `DA-012` utilizará el Resultado del proceso especializado sin representar íntegramente `PRC-005`.

Cuando proceda comunicación, identificará la necesidad sin representar íntegramente `PRC-014`.

Cuando una operación sea protegida, utilizará la autorización efectiva aplicable sin representar íntegramente `PRC-016`.

---

## 5. Fuentes y trazabilidad

### 5.1. Fuente principal

`CU-013 — Gestionar la acreditación de un requisito mediante evidencia`.

### 5.2. Proceso principal

`PRC-013 — Acreditar un Requisito Mediante Evidencia`.

### 5.3. Fuentes complementarias

Se contrastarán cuando corresponda:

* `DOM-000` a `DOM-003`;
* `RF-000`;
* RN y RF directos y condicionados identificados por `CU-013`;
* `PRC-005` para la frontera con reconocimiento;
* `PRC-014` para la frontera con comunicación;
* `PRC-016` para la frontera con autorización efectiva;
* procesos asociados identificados por `CU-013`;
* `DA-000`;
* `NOM-001`;
* `NOM-002`;
* `NOM-004`;
* `ARQ-000`.

Los DA anteriores se utilizarán únicamente como precedentes de representación. No se trasladará automáticamente la estructura de `DA-004`, `DA-005`, `DA-011` ni de ningún otro diagrama.

### 5.4. Trazabilidad RF y RN verificada

La revisión transversal confirma como requisitos directos estructurales de referencia para `DA-012`:

* `RF-DOC-003`;
* `RF-DOC-006`;
* normalización D14 `RF-DOC-007` a `RF-DOC-012`;
* `RF-CAL-001`;
* `RF-CAL-006`;
* `RF-AUD-001`;
* `RF-AUD-004`.

Cuando concurra su supuesto se aplicarán además `RF-DOC-001`, `RF-DOC-002`, `RF-DOC-004`, `RF-DOC-005`, `RF-NOR-001` y `RF-NOR-002`.

Como reglas directas estructurales se mantienen las identificadas por `CU-013` y `PRC-013`: `RN-DOC-003`, `RN-DOC-008`, `RN-DOC-009`, `RN-CAL-001`, `RN-CAL-002`, `RN-CAL-009`, `RN-CAL-010`, `RN-CAL-011`, `RN-CAL-012`, `RN-CAL-014`, `RN-CAL-015`, `RN-AUD-001`, `RN-AUD-002`, `RN-AUD-006` y `RN-AUD-008`.

Las reglas documentales y normativas condicionadas se aplicarán únicamente cuando exista el supuesto que regulan. La seguridad, comunicación, configuración y reglas del proceso asociado permanecen contextuales y no se convierten en pasos universales de `DA-012`.

Esta trazabilidad no transforma el Activity Diagram en catálogo de RF/RN; confirma que sus recorridos y fronteras no contradicen las fuentes responsables vigentes.

---

## 6. Nivel de representación

### 6.1. Nivel

`DA-012` se mantendrá en:

**nivel funcional o conceptual.**

### 6.2. Exclusiones técnicas

No deberán incorporarse:

* controladores;
* servicios técnicos;
* repositorios;
* endpoints;
* tablas;
* consultas SQL;
* transacciones;
* modelos Eloquent;
* clases Java;
* componentes Android;
* formatos de API;
* mecanismos concretos de almacenamiento;
* ni decisiones de interfaz todavía no definidas.

### 6.3. Significado de los elementos UML

Las `Action`, `Decision Node`, `Merge Node`, `Activity Final`, `Activity Partition` y `Control Flow` representan comportamiento y responsabilidad funcional.

Su existencia no implica automáticamente clase, método, componente, servicio, tabla ni estructura de persistencia futura.

---

## 7. Particiones y responsabilidades

Se establecen inicialmente dos `Activity Partition`.

### 7.1. `Gestor`

**Responsabilidad**

Representa las intervenciones externas que corresponden al Gestor: iniciar o asumir la gestión, identificar o confirmar el contexto que le corresponde, promover la obtención de evidencia, aportar o confirmar información, adoptar decisiones funcionales dentro de su ámbito autorizado y confirmar o registrar el Resultado cuando corresponda.

**Documentation exacta**

> Representa la responsabilidad funcional externa del Gestor durante la acreditación de un requisito mediante evidencia: inicia o asume la gestión, aporta o confirma el contexto que le corresponde, promueve la obtención de evidencia y confirma o registra las actuaciones y Resultados que correspondan dentro de su ámbito autorizado, sin sustituir las comprobaciones internas del Sistema ni adquirir autorización universal.

### 7.2. `Sistema`

**Responsabilidad**

Representa la identificación y conservación del contexto, búsqueda de evidencia interna, determinación de condiciones aplicables, comprobaciones funcionales, conservación histórica y disponibilidad del Resultado.

**Documentation exacta**

> Representa la responsabilidad del Sistema de conservar el contexto de acreditación, localizar y relacionar evidencia, aplicar las comprobaciones funcionales necesarias, diferenciar validez, vigencia, aplicabilidad y suficiencia, conservar la evidencia utilizada y el significado histórico de la acreditación y proporcionar un Resultado interpretable al proceso asociado.

### 7.3. Actores secundarios contextuales

No se establece una partición fija para `Alumno`, `Instructor`, `Centro`, `Empresa`, organismo oficial, administración, profesional evaluador, entidad formativa, organismo certificador o sistema externo.

Cuando exista aportación directa mediante interacción con el Sistema, deberá conservarse su significado sin convertir a todos los posibles aportantes en particiones permanentes.

Si durante la materialización resulta imprescindible mostrar una responsabilidad externa diferenciada para comprender un recorrido concreto, deberá revisarse primero esta decisión canónica antes de crear una tercera partición.

---

## 8. Actividades principales

Las acciones previstas se agrupan por responsabilidad funcional y no reproducen literalmente todos los pasos de `CU-013` o `PRC-013`.

### 8.1. Inicio y contexto

1. `Iniciar o asumir gestión de acreditación` — `Gestor`.
2. `Identificar requisito o hecho y contexto funcional` — `Sistema`.
3. `Identificar o confirmar sujeto u objeto` — `Gestor`.
4. `Conservar contexto del proceso asociado` — `Sistema`, cuando exista.

### 8.2. Determinación de la evidencia necesaria

5. `Determinar necesidad de acreditación formal` — `Sistema`.
6. `Determinar evidencias admisibles` — `Sistema`.
7. `Localizar evidencia interna disponible` — `Sistema`.
8. `Identificar evidencia adicional necesaria` — `Gestor`, cuando la evidencia interna no sea suficiente o se exija evidencia externa.
9. `Solicitar o promover obtención de evidencia` — `Gestor`, cuando sea necesario.
10. `Incorporar o disponer evidencia para evaluación` — responsabilidad según el recorrido.
11. `Conservar procedencia relevante` — `Sistema`.

### 8.3. Comprobación funcional

12. `Relacionar evidencia con requisito` — `Gestor`.
13. `Comprobar correspondencia con sujeto u objeto` — `Sistema`.
14. `Determinar Normativa y Fecha funcional aplicables` — `Sistema`, cuando sean necesarias.
15. `Comprobar validez, vigencia, ámbito y competencia` — `Sistema`, según corresponda.
16. `Determinar necesidad de reconocimiento` — `Sistema`.
17. `Utilizar Resultado de reconocimiento válido` — `Sistema`, cuando corresponda.
18. `Determinar aplicabilidad de la evidencia` — `Sistema`.
19. `Determinar suficiencia de la evidencia` — `Sistema`.
20. `Evaluar conjuntamente evidencias relacionadas` — `Sistema`, cuando resulte necesario.
21. `Resolver tratamiento de discrepancias` — `Sistema` y `Gestor`, dentro de sus responsabilidades respectivas.

### 8.4. Resultado y conservación

22. `Confirmar o registrar Resultado de acreditación` — `Gestor`, cuando corresponda dentro de su ámbito autorizado.
23. `Conservar acreditación y evidencia utilizada` — `Sistema`.
24. `Conservar contexto histórico relevante` — `Sistema`.
25. `Poner Resultado a disposición del proceso asociado` — `Sistema`.
26. `Identificar necesidad de comunicación` — `Sistema`, cuando proceda.

No todas las acciones deberán ejecutarse en todos los recorridos.

---

## 9. Decisiones y recorridos

### 9.1. ¿Se necesita acreditación formal?

La primera decisión estructural diferencia:

* `[requiere acreditación formal]`;
* `[no requiere acreditación formal]`.

Cuando no se requiera acreditación formal, se utilizará el mecanismo válido correspondiente sin exigir artificialmente Documento externo.

### 9.2. ¿Existe evidencia interna potencialmente utilizable?

Después de determinar evidencias admisibles:

* `[existe evidencia interna]`;
* `[no existe o no resulta suficiente]`.

La existencia de evidencia interna no implica todavía acreditación positiva.

### 9.3. ¿Se necesita evidencia externa o complementaria?

Cuando la evidencia interna no resulte suficiente:

* `[se necesita evidencia adicional]`;
* `[no puede obtenerse todavía]`.

La segunda rama podrá conducir a Resultado pendiente o imposibilidad de determinar según la causa.

### 9.4. ¿La evidencia corresponde al requisito y al sujeto u objeto?

La comprobación deberá diferenciar:

* `[corresponde]`;
* `[no corresponde]`;
* `[no puede determinarse todavía]`.

Una evidencia válida perteneciente a otro contexto no deberá utilizarse.

### 9.5. ¿La evidencia supera las comprobaciones aplicables?

Se agrupan funcionalmente las comprobaciones de:

* validez;
* vigencia;
* ámbito;
* competencia del emisor o validador cuando sea exigible;
* Normativa;
* Fecha funcional.

Las guardas principales serán:

* `[comprobaciones satisfechas]`;
* `[comprobación no satisfecha]`;
* `[comprobación pendiente o indeterminada]`.

No deberán convertirse automáticamente todas estas condiciones en una cadena rígida de Decision Nodes cuando una representación agrupada conserve mejor el significado.

### 9.6. ¿Se requiere reconocimiento?

Cuando una evidencia o antecedente no sea directamente utilizable:

* `[requiere reconocimiento]`;
* `[no requiere reconocimiento]`.

`DA-012` no representa el proceso completo de reconocimiento. Utiliza su Resultado cuando corresponda.

Si el reconocimiento necesario todavía no existe, el recorrido podrá quedar pendiente.

### 9.7. ¿La evidencia resulta aplicable?

Se diferencia:

* `[aplicable]`;
* `[no aplicable]`;
* `[aplicabilidad indeterminada]`.

Validez general no implica aplicabilidad al contexto concreto.

### 9.8. ¿La evidencia resulta suficiente?

Se diferencia:

* `[suficiente]`;
* `[insuficiente pero subsanable]`;
* `[insuficiente con conclusión negativa]`;
* `[no puede determinarse]`.

La rama subsanable retorna a la obtención o incorporación de evidencia adicional.

### 9.9. ¿Existen evidencias contradictorias?

Cuando varias evidencias intervengan:

* `[sin discrepancia impeditiva]`;
* `[discrepancia resoluble]`;
* `[discrepancia irresoluble]`.

No se elegirá automáticamente la evidencia más reciente únicamente por su Fecha.

La discrepancia resoluble retorna a la evaluación con la evidencia aplicable. La irresoluble conduce a pendiente o imposibilidad de determinar según corresponda.

### 9.10. ¿Qué Resultado corresponde?

El recorrido deberá converger finalmente en uno de los Resultados funcionales:

* `[acreditado]`;
* `[no acreditado]`;
* `[pendiente]`;
* `[imposible determinar]`.

No acreditado, pendiente e imposibilidad de determinar son significados distintos y no deberán fusionarse.

### 9.11. Retornos controlados

Se prevén retornos funcionales únicamente cuando aporten significado:

* evidencia insuficiente subsanable → `Identificar evidencia adicional necesaria`;
* discrepancia resoluble → evaluación de la evidencia aplicable;
* reconocimiento pendiente → situación pendiente, no bucle indefinido;
* nueva evidencia disponible en una ejecución posterior → nueva evaluación desde la comprobación correspondiente.

El diagrama no deberá representar una espera indefinida mediante bucles artificiales.

### 9.12. Concurrencia

No se identifica concurrencia funcional obligatoria.

Por tanto:

**Fork = no previsto inicialmente.**

**Join = no previsto inicialmente.**

La posibilidad de obtener varias evidencias no implica por sí sola ejecución concurrente.

---

## 10. Resultados funcionales representados

### 10.1. `Acreditado`

Existe evidencia admisible, correspondiente, válida, vigente cuando proceda, aplicable y suficiente para el requisito y contexto evaluados.

Deberá conservarse el contexto necesario y la evidencia efectivamente utilizada.

### 10.2. `No acreditado`

Existe información suficiente para concluir válidamente que el requisito no se encuentra acreditado.

No deberá confundirse con falta de autorización técnica ni con una situación todavía pendiente.

### 10.3. `Pendiente`

Falta Documento, evidencia, validación, reconocimiento, respuesta externa, Fecha, Normativa, comprobación, subsanación u otra condición que todavía puede resolverse.

Pendiente no significa acreditado ni incumplido.

### 10.4. `Imposible determinar`

No puede alcanzarse una conclusión válida con la información y reglas disponibles, por ejemplo por contradicción irresoluble, imposibilidad de verificar la fuente, ausencia de contexto suficiente o imposibilidad de determinar Normativa o Fecha necesaria.

### 10.5. Conservación posterior al Resultado

Los cuatro Resultados deberán desembocar en la conservación del contexto que resulte funcionalmente necesario.

En una acreditación positiva deberá conservarse expresamente la evidencia utilizada mediante `Acreditacion` y `AcreditacionEvidencia` cuando corresponda.

En los demás Resultados deberá conservarse la información necesaria para interpretar la causa sin crear artificialmente una acreditación positiva.

---

## 11. Excepciones e interrupciones

### 11.1. Contexto insuficientemente identificado

Si no puede determinarse qué debe acreditarse o respecto de quién, qué o qué contexto:

* no se consolidará una acreditación ambigua;
* el Resultado será pendiente o imposible de determinar según la posibilidad real de completar el contexto.

### 11.2. Falta de autorización

Si el `Usuario` mediante el que actúa el `Gestor` carece de autorización efectiva para una operación protegida:

* la actuación protegida no se ejecutará;
* no se interpretará la falta de autorización como evidencia inválida ni como requisito no acreditado.

La comprobación de seguridad permanece fuera del flujo principal del DA salvo cuando resulte necesario mostrar esta interrupción.

### 11.3. Evidencia del sujeto u objeto incorrecto

La evidencia no se utilizará para acreditar el requisito actual.

Podrá localizarse o solicitarse evidencia correcta; si no puede obtenerse, se determinará el Resultado correspondiente.

### 11.4. Evidencia no interpretable

Una evidencia dañada, incompleta o sin contexto suficiente no se validará artificialmente.

Podrá requerirse subsanación o evidencia adicional.

### 11.5. Fuente no competente

Cuando la competencia sea exigible y no se satisfaga, la evidencia no se considerará suficiente por su mera existencia.

### 11.6. Contradicción irresoluble

No se seleccionará arbitrariamente una evidencia.

El recorrido finalizará como pendiente o imposible de determinar según corresponda.

### 11.7. Normativa o Fecha no determinable

No se utilizará por defecto la Normativa actual ni la Fecha de consulta.

### 11.8. Imposibilidad de conservar la relación histórica

Si no puede conservarse íntegramente el Resultado, la evidencia utilizada o la relación histórica necesaria, la operación no deberá presentarse como correctamente consolidada.

Este supuesto representa una interrupción de integridad y no un Resultado funcional negativo del requisito.

---

## 12. Decisiones de modelado

### 12.1. Agrupación de comprobaciones

`PRC-013` contiene numerosas decisiones funcionales. `DA-012` no las transforma en una cadena uno a uno.

Se agrupan cuando comparten una finalidad gráfica:

* identificación y contexto;
* necesidad y naturaleza de la evidencia;
* correspondencia;
* validez y vigencia;
* reconocimiento;
* aplicabilidad;
* suficiencia;
* discrepancias;
* Resultado.

### 12.2. Documento y evidencia

No se crea una actividad genérica que equipare evidencia con `Documento`.

Un Documento puede constituir evidencia, pero la evidencia puede proceder también de otros conceptos válidos.

### 12.3. Acreditacion y AcreditacionEvidencia

El diagrama utilizará estos conceptos para conservar el Resultado contextual e histórico y la evidencia efectivamente utilizada.

No se crea una superclase genérica `Evidencia`.

### 12.4. Actores secundarios

No se crean particiones permanentes para todos los posibles aportantes.

La procedencia o emisión de evidencia no convierte automáticamente al agente en participante UML del Activity Diagram.

### 12.5. Reconocimiento

El reconocimiento se mantiene como frontera funcional.

`DA-012` puede:

* determinar que es necesario;
* comprobar si existe Resultado válido;
* utilizar dicho Resultado.

No deberá representar íntegramente el proceso especializado.

### 12.6. Proceso asociado

El proceso asociado recibe el Resultado, pero no se representa como una partición propia por defecto.

Su decisión posterior permanece fuera del alcance de `DA-012`.

### 12.7. Auditoria

`Auditoria` no se representa como partición ni como sustituto de la conservación funcional.

### 12.8. Fechas

Las Fechas relevantes son hechos funcionales y no simples timestamps técnicos.

La Fecha funcional de evaluación deberá diferenciarse de la Fecha de consulta o registro cuando corresponda.

---

## 13. Correspondencia con la materialización UML

### 13.1. Estado

La representación material de `DA-012` en Visual Paradigm 17:

**no ha sido creada todavía.**

### 13.2. Elementos previstos

Se prevén inicialmente:

* 1 `Initial Node`;
* 2 `Activity Partition`: `Gestor` y `Sistema`;
* `Action` correspondientes a los bloques funcionales de §8;
* `Decision Node` únicamente para decisiones estructurales de §9;
* `Merge Node` para recomponer recorridos alternativos cuando resulte necesario;
* `Control Flow` con guardas semánticas;
* finales funcionales suficientes para distinguir Resultados sin proliferación innecesaria;
* ningún `Fork Node` ni `Join Node` mientras no aparezca concurrencia funcional real.

### 13.3. Nombres y Documentation

Los nombres materiales deberán conservar el significado canónico de este documento.

La `Documentation` exacta de cada elemento, su origen, destino, guardas y orden material se desarrollarán en la guía específica de implementación, repitiendo de forma controlada la información canónica necesaria conforme a `DA-000` y `NOM-004`.

### 13.4. XMI e imagen

XMI e imagen serán evidencias de contraste después de la materialización.

No constituirán fuente funcional independiente.

---

## 14. Correspondencia con el modelo

`DA-012` utiliza conceptos ya definidos por las fuentes responsables, entre ellos:

* `Requisito`;
* `Acreditacion`;
* `AcreditacionEvidencia`;
* `Documento`;
* `Fecha`;
* `Normativa`;
* `Resultado`;
* `Persona`;
* `Alumno`;
* `Instructor`;
* `Usuario`;
* `Empresa`;
* `Centro`;
* y los sujetos u objetos concretos del requisito.

La presencia de un concepto en el recorrido no implica que deba aparecer como objeto gráfico independiente en el Activity Diagram.

El DA no define clases, atributos, relaciones de persistencia ni nuevas entidades.

---

## 15. Criterios de validación

Antes de considerar estable `DA-012` deberá comprobarse que:

1. existe trazabilidad explícita con `CU-013` y `PRC-013`;
2. el diagrama permanece en nivel funcional o conceptual;
3. se diferencia requisito de evidencia;
4. se diferencia información declarada de evidencia formal cuando corresponda;
5. se diferencia evidencia existente de evidencia válida;
6. se diferencia validez de vigencia;
7. se diferencia validez de aplicabilidad;
8. se diferencia aplicabilidad de suficiencia;
9. la evidencia interna válida puede evitar exigencias documentales artificiales;
10. la evidencia externa no se acepta por mera existencia;
11. la correspondencia con requisito y sujeto u objeto queda representada;
12. Normativa y Fecha funcional se consideran solo cuando corresponda;
13. el reconocimiento no queda absorbido;
14. las discrepancias no se resuelven arbitrariamente;
15. la subsanación permite volver a la obtención/evaluación sin bucles artificiales;
16. `Acreditado`, `No acreditado`, `Pendiente` e `Imposible determinar` permanecen diferenciados;
17. la evidencia históricamente utilizada puede conservarse;
18. una evidencia posterior no reescribe automáticamente la acreditación histórica;
19. el proceso asociado conserva su propia decisión;
20. comunicación, seguridad y auditoría mantienen sus fronteras;
21. no se crean actores, entidades o reglas nuevas desde el DA;
22. las particiones responden a responsabilidad funcional real;
23. no existe concurrencia artificial;
24. las decisiones gráficas no son una transcripción mecánica de PRC-013;
25. la futura materialización puede reconstruirse sin alterar estas decisiones canónicas.

---

## 16. Cuestiones abiertas y estado

### 16.1. Decisiones establecidas

Quedan establecidas para la construcción inicial:

* identificador `DA-012`;
* nombre `Gestionar la acreditación de un requisito mediante evidencia`;
* nivel funcional o conceptual;
* `CU-013` como caso de uso principal;
* `PRC-013` como proceso principal;
* particiones iniciales `Gestor` y `Sistema`;
* actores secundarios como contextuales, no particiones permanentes;
* agrupación de comprobaciones por significado funcional;
* ausencia inicial de Fork/Join;
* cuatro Resultados diferenciados;
* convergencia de los cuatro Resultados antes del bloque común de conservación histórica;
* un único `Activity Final`;
* frontera con reconocimiento, comunicación, seguridad y proceso asociado;
* y representación material creada y contrastada conforme a la revisión transversal final.

### 16.2. Cuestiones a validar durante la implementación

Durante la preparación de la guía específica y la construcción en Visual Paradigm deberá comprobarse:

* el número mínimo de `Decision Node` y `Merge Node` que conserve legibilidad sin perder significado;
* si la aportación directa de evidencia requiere una representación externa explícita en algún punto o puede mantenerse dentro del recorrido contextual sin tercera partición;
* la legibilidad material de la convergencia entre evidencia interna, evidencia externa y evidencia complementaria;
* la legibilidad material de la convergencia de los cuatro Resultados antes de la conservación posterior;
* y la correcta derivación de las excepciones hacia `Pendiente` o `Imposible determinar` sin finales independientes innecesarios.

Estas cuestiones son de representación y no autorizan a modificar la funcionalidad de `CU-013` o `PRC-013` desde la herramienta.

La preparación de la guía específica resuelve además las siguientes decisiones de representación:

* la aportación directa de evidencia no requiere una tercera partición universal; se representa mediante `Incorporar o disponer evidencia para evaluación` y se conserva posteriormente su procedencia relevante;
* evidencia interna, mecanismo válido y evidencia incorporada convergen antes de las comprobaciones mediante un `Merge Node`;
* las ramas subsanables convergen mediante Merge `Necesidad de evidencia adicional` antes de una única acción `Identificar evidencia adicional necesaria`;
* `Acreditado`, `No acreditado`, `Pendiente` e `Imposible determinar` se determinan mediante acciones diferenciadas;
* los cuatro Resultados convergen después en un bloque común de conservación histórica y entrega al proceso asociado;
* y se utiliza un único `Activity Final`, dado que la diferencia semántica de los Resultados ya ha quedado conservada antes del cierre.

### 16.3. Resultado de la revisión transversal

Se ha realizado la revisión global previa a consolidación contra:

* `DA-000`;
* `NOM-001`, `NOM-002` y `NOM-004`;
* `DOM-000`, `DOM-001`, `DOM-002` y `DOM-003`;
* `ARQ-000`;
* RF y RN vigentes aplicables;
* `CU-013`;
* `PRC-013`;
* fronteras con `PRC-005`, `PRC-014` y `PRC-016`;
* materialización en Visual Paradigm 17;
* XMI e imagen de contraste.

La revisión confirma:

* coherencia del actor funcional `Gestor` y de la partición contextual homónima;
* separación entre `Gestor`, `Usuario` y autorización efectiva;
* separación entre requisito, evidencia, Documento, acreditación, reconocimiento y decisión del proceso asociado;
* conservación de `Acreditacion` y `AcreditacionEvidencia` sin crear una superclase genérica `Evidencia`;
* diferenciación entre validez, vigencia, aplicabilidad y suficiencia;
* utilización de Fecha funcional y Normativa cuando corresponda;
* conservación histórica independiente de `Auditoria`;
* diferenciación de los Resultados `Acreditado`, `No acreditado`, `Pendiente` e `Indeterminado`;
* utilización correcta de Decision y Merge Nodes como alternativas y convergencias, sin concurrencia artificial;
* fronteras correctas con reconocimiento, comunicación, seguridad y proceso asociado;
* ausencia de decisiones técnicas prematuras;
* y correspondencia material suficiente entre documento, guía y modelo de Visual Paradigm.

No permanecen bloqueadores funcionales, UML, documentales o de trazabilidad para la primera consolidación de `DA-012`.

### 16.4. Estado actual

`DA-012` queda en:

**Versión 1.0 — Consolidado.**

La consolidación establece la primera versión estable del Activity Diagram como referencia vigente. Cualquier evolución posterior deberá seguir las reglas de versionado y revisión de impacto establecidas por `NOM-001`.
---

## 17. Guía específica de implementación

La construcción material de `DA-012` se documentará separadamente en:

`documentacion/implementacion/visual-paradigm/diagramas-actividad/DA-012-Implementacion-Visual-Paradigm.md`

La guía deberá:

* seguir el orden real de construcción;
* indicar origen y destino de cada flujo;
* proporcionar nombre, tipo UML, responsabilidad y `Documentation` exacta junto a cada elemento;
* especificar guardas y convergencias;
* agrupar la construcción en bloques funcionales amplios;
* establecer puntos de revisión únicamente cuando resulten útiles;
* y permitir construir el diagrama sin búsquedas repetitivas en otras secciones.

La guía no podrá introducir decisiones funcionales nuevas ni convertirse en fuente semántica independiente.


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados. Los contrastes con imágenes/XMI anteriores corresponden a los textos de la versión entonces revisada. Pendiente trasladar los nuevos nombres y Documentation a los elementos ya materializados y contrastar su correspondencia textual; para elementos aún no construidos, utilizar esta versión. No se modifican estructuras o conexiones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
