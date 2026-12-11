# DS-007 — Cambiar de titulación

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-007 — Cambiar de titulación.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ------- |
| **Documento** | Cambiar de titulación |
| **Identificador** | `DS-007` |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-10 |
| **Última revisión** | 2026-09-22 |
| **Descripción** | Representa mediante UML Sequence Diagram la colaboración temporal necesaria para gestionar el cambio de titulación de un Alumno hacia un Titulo diferente, coordinando las responsabilidades funcionales que intervienen en la autorización, condiciones del nuevo contexto, antecedentes, acreditación, reconocimiento, documentación, consecuencias económicas, situación académica, coherencia, trazabilidad y determinación del Resultado. |
| **Documentos relacionados** | `DS-000`, `CU-007`, `DA-006`, `PRC-009`, `PRC-005`, `PRC-007`, `PRC-013`, `PRC-015`, `RF-000`, `DOM-001`, `DOM-002`, `DOM-003`, `NOM-001`, `NOM-002`, `ARQ-000`, `CU-000`, `DA-000` |
| **Dependencias** | Comportamiento funcional definido por `CU-007 — Cambiar de titulación`, proceso principal `PRC-009 — Gestionar un cambio de titulación` y fuentes funcionales, de dominio y normativas vigentes aplicables |
| **Palabras clave** | secuencia, cambio de titulación, Gestor, Alumno, Titulo, autorización, antecedente, acreditación, reconocimiento, documentación, economía, situación académica, trazabilidad, Resultado |

---

## Índice

1. [Propósito](#1-propósito)
2. [Identificación del diagrama](#2-identificación-del-diagrama)
3. [Alcance](#3-alcance)
4. [Fuentes y trazabilidad](#4-fuentes-y-trazabilidad)
5. [Nivel de representación](#5-nivel-de-representación)
6. [Participantes](#6-participantes)
7. [Interacción principal](#7-interacción-principal)
8. [Alternativas y excepciones](#8-alternativas-y-excepciones)
9. [Decisiones de modelado](#9-decisiones-de-modelado)
10. [Planificación estructural del Sequence Diagram](#10-planificación-estructural-del-sequence-diagram)
11. [Implementación en Visual Paradigm 17](#11-implementación-en-visual-paradigm-17)
12. [Estado de la materialización](#12-estado-de-la-materialización)
13. [Correspondencia con el modelo](#13-correspondencia-con-el-modelo)
14. [Criterios de validación](#14-criterios-de-validación)
15. [Cuestiones abiertas y estado](#15-cuestiones-abiertas-y-estado)

---

## 1. Propósito

### 1.1. Objetivo

Representar mediante un UML Sequence Diagram, a nivel funcional o conceptual, la colaboración temporal mediante la que:

`Gestor`

solicita gestionar el cambio de titulación de un Alumno y el Sistema coordina las responsabilidades necesarias hasta determinar y devolver uno de los dos Resultados funcionales definidos por:

`CU-007 — Cambiar de titulación`.

El diagrama deberá aportar una perspectiva temporal complementaria a:

`DA-006 — Cambiar de titulación`

sin transformar mecánicamente:

`Action → mensaje`

ni:

`Decision Node → Combined Fragment`.

### 1.2. Valor documental

La representación se justifica porque el comportamiento contiene:

* colaboración entre varias responsabilidades funcionales;
* orden temporal significativo;
* autorización condicionada;
* tratamiento iterativo de antecedentes;
* acreditación y reconocimiento diferenciados;
* gestión documental condicionada;
* consecuencias económicas condicionadas;
* determinación posterior de situación académica cuando corresponda;
* comprobación de coherencia global;
* conservación de trazabilidad;
* y devolución diferenciada del Resultado al `Gestor`.

### 1.3. Resultado funcional

Los únicos Resultados finales propios de la interacción serán:

* `Cambio de titulación realizado`;
* `Cambio de titulación no realizado`.

No se incorporará:

`Cambio de titulación indeterminado`.

### 1.4. Principio histórico

La interacción deberá conservar como invariante que el cambio de titulación:

* no modifica retroactivamente el Titulo anterior;
* no transforma un `AlumnoActa` histórico en la nueva participación;
* no convierte una Practica histórica en nueva realización;
* no convierte un Resultado histórico en Resultado del nuevo contexto;
* no traslada automáticamente requisitos satisfechos al nuevo Titulo;
* y no copia la situación académica anterior al nuevo contexto.

---

## 2. Identificación del diagrama

### 2.1. Denominación canónica

El documento y la representación material utilizan:

`DS-007 — Cambiar de titulación`.

### 2.2. Tipo UML

`Sequence Diagram`.

### 2.3. Elemento funcional principal relacionado

`CU-007 — Cambiar de titulación`.

### 2.4. Proceso principal relacionado

`PRC-009 — Gestionar un cambio de titulación`.

### 2.5. Activity Diagram complementario

`DA-006 — Cambiar de titulación`.

`DA-006` se encuentra consolidado y podrá utilizarse para contrastar orden funcional, decisiones y fronteras, pero no constituye una plantilla mecánica para mensajes o Combined Fragments.

### 2.6. Actor principal

`Gestor`.

El Alumno permanece como sujeto funcional afectado y no se incorpora como actor secundario universal mientras no exista una interacción externa necesaria establecida por una fuente responsable.

### 2.7. Estado material vigente

En el estado consolidado:

**documento DS-007 = Versión 1.0 — Consolidado.**

**Sequence Diagram en Visual Paradigm 17 = construido, revisado y consolidado.**

**XMI de DS-007 = revisado y correspondiente a la representación consolidada vigente.**

La representación material mantiene 9 lifelines, 20 Combined Fragments, 26 Interaction Operands, 26 guardas y 47 mensajes materiales, además de activaciones conceptuales y la Note UML `Conservación del contexto académico`.

---

## 3. Alcance

### 3.1. Incluido

DS-007 deberá representar temporalmente, cuando resulte necesario para comprender la colaboración:

* solicitud del cambio por el `Gestor`;
* identificación suficiente del Alumno y del contexto académico anterior;
* identificación del nuevo Titulo;
* comprobación de que existe un verdadero cambio de titulación;
* autorización efectiva cuando corresponda;
* determinación de condiciones aplicables al nuevo Titulo;
* diferenciación entre condiciones de acceso y condiciones posteriores;
* Prerrequisitos y Normativa aplicables;
* tratamiento iterativo de antecedentes académicos;
* acreditación cuando sea necesaria;
* reconocimiento cuando corresponda;
* conservación del contexto académico anterior;
* determinación del nuevo contexto;
* constitución de `AlumnoActa` únicamente cuando exista participación real;
* Fechas funcionales del cambio;
* tratamiento documental y de evidencia;
* consecuencias económicas cuando existan;
* comprobación de condiciones necesarias;
* consolidación del cambio;
* situación académica del nuevo contexto cuando corresponda;
* coherencia global;
* trazabilidad e histórico funcional;
* determinación del Resultado;
* y devolución del Resultado al `Gestor`.

### 3.2. Fuera de alcance

DS-007 no representará íntegramente como objetivo propio:

* traslado entre Actas del mismo Titulo;
* incorporación ordinaria a una Acta;
* reconocimiento de antecedentes;
* acreditación mediante evidencia;
* gestión documental completa;
* gestión económica completa;
* determinación completa de situación académica;
* emisión del Titulo;
* cierre de Acta;
* comunicación externa independiente;
* ni procesos técnicos de implementación.

### 3.3. Frontera con el traslado

Cuando la actuación corresponda únicamente a un cambio entre Actas del mismo Titulo, la interacción propia de DS-007 deberá terminar como:

`Cambio de titulación no realizado`

respecto del objetivo de CU-007, sin interpretar que el traslado funcionalmente correspondiente sea incorrecto.

### 3.4. Frontera con acreditación y reconocimiento

La acreditación y el reconocimiento son responsabilidades diferenciadas.

Acreditar no equivale a reconocer.

Reconocer no equivale a volver a realizar el antecedente ni a modificar su Resultado histórico.

DS-007 utilizará únicamente los Resultados temporales necesarios de dichas responsabilidades.

### 3.5. Frontera con documentación y economía

La existencia de Documento no implica automáticamente cumplimiento, reconocimiento ni efectividad del cambio.

La existencia de consecuencias económicas tampoco implica automáticamente Pago u `ObligacionEconomica`.

El Sequence Diagram deberá consumir únicamente el Resultado funcional necesario de cada responsabilidad especializada.

---

## 4. Fuentes y trazabilidad

### 4.1. Fuente funcional principal

`CU-007 — Cambiar de titulación`.

CU-007 conserva la responsabilidad sobre:

* objetivo;
* actor;
* disparador;
* condiciones;
* flujo;
* alternativas;
* excepciones;
* postcondiciones;
* Resultados;
* requisitos;
* reglas;
* y fronteras funcionales.

### 4.2. Proceso principal

`PRC-009 — Gestionar un cambio de titulación`.

Aporta el proceso funcional de referencia y mantiene la diferencia entre:

* cambio de titulación;
* traslado;
* reconocimiento;
* acreditación;
* situación académica;
* y consecuencias económicas.

### 4.3. Activity Diagram complementario

`DA-006 — Cambiar de titulación`.

Su revisión y consolidación han confirmado especialmente el orden funcional:

`comprobar condiciones necesarias`

→ `consolidar cambio`

→ `determinar situación académica cuando corresponda`

→ `comprobar coherencia global`

→ `conservar trazabilidad`

→ `determinar Resultado`.

La secuencia temporal podrá expresar este mismo significado mediante mensajes y replies propios del Sequence Diagram sin reproducir la estructura de Activity Diagram.

### 4.4. Requisitos funcionales destacados

Se mantendrá trazabilidad con los requisitos vigentes relacionados por CU-007, especialmente:

* `RF-ALU-003 — Gestionar un cambio de titulación`;
* `RF-ALU-001 — Mantener las participaciones y el historial académico de un Alumno`;
* `RF-NOR-003 — Determinar el cumplimiento individual y temporal de requisitos`;
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`;
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`;
* `RF-AUD-003 — Conservar la relación entre antecedente y resultado funcional`;
* y los requisitos condicionados o contextuales que resulten necesarios durante la interacción.

### 4.5. Reglas de negocio destacadas

Se mantendrá especialmente la coherencia con:

* `RN-ALU-006 — Cambio de titulación`;
* `RN-ALU-007 — Revisión de condiciones ante cambio de titulación`;
* `RN-TIT-002 — Condiciones aplicables según el Titulo`;
* `RN-ALU-002 — Independencia de las participaciones`;
* `RN-ALU-003 — Conservación del historial académico`;
* `RN-NOR-005 — Cumplimiento individual de requisitos`;
* `RN-CAL-001`;
* `RN-CAL-002`;
* `RN-AUD-001`;
* `RN-AUD-002`;
* `RN-AUD-005`;
* y las reglas directas condicionadas definidas por CU-007 cuando su supuesto se produzca.

### 4.6. Procesos especializados relacionados

Podrán intervenir temporalmente mediante el Resultado funcional necesario, entre otros:

* `PRC-005 — Reconocer antecedentes académicos`;
* `PRC-007 — Determinar la situación académica de un AlumnoActa`;
* `PRC-013 — Acreditar un requisito mediante evidencia`;
* `PRC-015 — Gestionar obligaciones económicas y Pagos`.

DS-007 no reproducirá íntegramente ninguno de estos procesos.

### 4.7. Marco documental y UML

La representación se mantiene subordinada a:

* `DS-000 — Marco de diagramas de secuencia`;
* `NOM-001 — Nomenclatura documental`;
* `NOM-002 — Nomenclatura de diseño y UML`;
* `ARQ-000`;
* `CU-000`;
* y `DA-000` cuando corresponda al contraste con DA-006.

---

## 5. Nivel de representación

### 5.1. Nivel

DS-007 se mantendrá en:

**nivel conceptual o de análisis**.

### 5.2. Significado de las lifelines

Las lifelines representarán:

* actor contextual de la Interaction;
* responsabilidad coordinadora;
* y responsabilidades conceptuales especializadas cuya interacción aporte claridad temporal.

No representan automáticamente:

* clases;
* interfaces técnicas;
* servicios;
* controladores;
* repositorios;
* tablas;
* endpoints;
* componentes;
* módulos;
* ni otros elementos de implementación.

### 5.3. Mensajes

Los mensajes expresarán solicitudes o aportaciones funcionales significativas entre responsabilidades.

Los replies se utilizarán cuando exista una respuesta temporalmente significativa que deba volver a la responsabilidad solicitante.

No se crearán replies únicamente por simetría gráfica.

### 5.4. Combined Fragments

Se utilizarán únicamente cuando expresen de forma útil:

* alternativa;
* comportamiento opcional;
* repetición;
* o terminación anticipada de la interacción.

No se introducirá un Combined Fragment por cada Decision Node de DA-006.

---

## 6. Participantes

### 6.1. Criterio general de selección

Los participantes deberán representar:

**responsabilidades temporales diferenciadas que intercambian solicitudes o Resultados relevantes para comprender el cambio de titulación**.

No se seleccionarán mediante correspondencia mecánica con:

* entidades del dominio;
* futuras clases;
* tablas;
* Actions de DA-006;
* todos los procesos relacionados;
* requisitos;
* reglas;
* ni conceptos que únicamente transporten información.

La propuesta inicial para DS-007 es:

1. `Gestor`;
2. `Cambio de titulación`;
3. `Autorización`;
4. `Acreditación de requisitos`;
5. `Reconocimiento de antecedentes`;
6. `Gestión documental`;
7. `Gestión económica`;
8. `Situación académica`;
9. `Trazabilidad`.

Esta selección deberá revisarse durante la planificación temporal antes de materializar el Sequence Diagram.

### 6.2. P01 — `Gestor`

**Tipo**

Actor contextual de la Interaction, trazable al Actor UML canónico `Gestor` conservado en el paquete `Actores`.

**Responsabilidad**

Iniciar la solicitud funcional de cambio de titulación y conocer el Resultado finalmente alcanzado.

**Documentation canónica**

`Representa la participación contextual del Gestor que solicita cambiar el contexto académico de un Alumno hacia un Titulo diferente y recibe el Resultado funcional finalmente alcanzado, sin implicar por sí mismo autorización universal ni responsabilidad sobre las decisiones internas necesarias para efectuar el cambio.`

**Regla de trazabilidad conceptual**

El participante contextual `Gestor` deberá mantener trazabilidad suficiente con el Actor UML canónico `Gestor`, sin reutilizar artificialmente una Lifeline perteneciente a otro Sequence Diagram.

El mecanismo material utilizado para conservar esta correspondencia en Visual Paradigm 17 pertenece a `NOM-004` y a la guía específica de implementación de `DS-007`.

### 6.3. P02 — `Cambio de titulación`

**Tipo**

Responsabilidad conceptual coordinadora.

**Responsabilidad**

Coordinar temporalmente el objetivo completo de CU-007 desde la recepción de la solicitud hasta la devolución del Resultado al Gestor.

Deberá coordinar, según corresponda:

* contexto anterior y nuevo Titulo;
* clasificación de la actuación;
* condiciones aplicables;
* autorización;
* antecedentes;
* acreditación;
* reconocimiento;
* documentación;
* economía;
* nuevo contexto;
* situación académica;
* coherencia global;
* trazabilidad;
* y Resultado.

**Documentation canónica**

`Representa la responsabilidad conceptual coordinadora que gestiona temporalmente el objetivo funcional de cambiar la titulación de un Alumno hacia un Titulo diferente, coordinando las comprobaciones y responsabilidades especializadas necesarias, conservando el contexto académico anterior y determinando finalmente el Resultado que debe conocer el Gestor.`

### 6.4. P03 — `Autorización`

**Tipo**

Responsabilidad conceptual especializada.

**Responsabilidad**

Determinar si el actor dispone de autorización efectiva suficiente cuando el cambio constituya una actuación protegida.

Una autorización favorable no implica que el cambio cumpla las condiciones académicas necesarias.

**Documentation canónica**

`Representa la responsabilidad conceptual que determina la autorización efectiva aplicable a la actuación solicitada y devuelve su Resultado a la coordinación del cambio de titulación, sin sustituir la comprobación de las condiciones académicas necesarias.`

### 6.5. P04 — `Acreditación de requisitos`

**Tipo**

Responsabilidad conceptual especializada.

**Responsabilidad**

Determinar o aportar el Resultado de acreditación cuando un antecedente, titulación previa, Prerrequisito u otra condición necesite evidencia suficiente.

La información declarada no deberá convertirse automáticamente en acreditación.

**Documentation canónica**

`Representa la responsabilidad conceptual que acredita mediante evidencia suficiente un antecedente, titulación previa, Prerrequisito o requisito cuando dicha acreditación sea necesaria para el cambio de titulación, conservando diferenciada la mera información declarada y devolviendo únicamente el Resultado funcional necesario a la coordinación.`

### 6.6. P05 — `Reconocimiento de antecedentes`

**Tipo**

Responsabilidad conceptual especializada.

**Responsabilidad**

Determinar si un antecedente previamente existente puede producir un efecto concreto en el nuevo contexto cuando resulte necesario reconocerlo.

**Documentation canónica**

`Representa la responsabilidad conceptual que determina el reconocimiento de un antecedente académico previamente existente para una finalidad concreta del nuevo contexto, conservando su procedencia y sin recrear, modificar ni sustituir el hecho histórico original.`

### 6.7. P06 — `Gestión documental`

**Tipo**

Responsabilidad conceptual especializada.

**Responsabilidad**

Comprobar o gestionar el tratamiento documental y de evidencia adicional exigible para el cambio cuando corresponda.

No convierte por sí sola un Documento existente en cumplimiento, reconocimiento o cambio efectivo.

**Documentation canónica**

`Representa la responsabilidad conceptual que comprueba y trata los Documentos y evidencias exigibles para el cambio de titulación cuando corresponda, manteniendo su finalidad, procedencia, vigencia y contexto sin inferir automáticamente cumplimiento, reconocimiento ni efectividad del cambio.`

### 6.8. P07 — `Gestión económica`

**Tipo**

Responsabilidad conceptual especializada.

**Responsabilidad**

Determinar las consecuencias económicas del cambio cuando existan y devolver únicamente el Resultado funcional necesario a la coordinación.

**Documentation canónica**

`Representa la responsabilidad conceptual que determina y gestiona, cuando existan, las consecuencias económicas derivadas del cambio de titulación, conservándolas diferenciadas de los hechos económicos históricos y del Resultado académico y sin implicar automáticamente la existencia de un Pago u ObligacionEconomica.`

### 6.9. P08 — `Situación académica`

**Tipo**

Responsabilidad conceptual especializada.

**Responsabilidad**

Determinar la situación académica del nuevo contexto cuando corresponda después de la consolidación del cambio.

La situación anterior no se copiará y una situación no favorable no convierte automáticamente el cambio en no realizado.

**Documentation canónica**

`Representa la responsabilidad conceptual que determina, cuando corresponde, la situación académica propia del Alumno dentro del nuevo contexto de titulación después de la consolidación del cambio, sin copiar la situación histórica anterior ni equiparar una situación no favorable con un cambio no realizado.`

### 6.10. P09 — `Trazabilidad`

**Tipo**

Responsabilidad conceptual transversal.

**Responsabilidad**

Conservar y confirmar trazabilidad suficiente del paso entre el contexto anterior y el nuevo antes de determinar el Resultado satisfactorio definitivo.

No equivale a `Auditoria`.

**Documentation canónica**

`Representa la responsabilidad conceptual que conserva la trazabilidad e histórico funcional necesarios para reconstruir el cambio de titulación, relacionando suficientemente el contexto anterior, el nuevo contexto, los antecedentes y decisiones relevantes y el Resultado alcanzado, sin sustituir el histórico funcional por Auditoria.`

### 6.11. Ausencia de lifeline `Alumno`

El Alumno constituye el sujeto funcional afectado.

No se incorporará inicialmente como lifeline porque CU-007 no establece una interacción externa universal del Alumno con el Sistema dentro del objetivo propio del caso.

### 6.12. Ausencia de lifelines de entidades

No se crearán inicialmente lifelines específicas para:

* `Titulo`;
* `Acta`;
* `AlumnoActa`;
* Practica;
* Resultado;
* Documento;
* Fecha;
* Normativa;
* Pago;
* `ObligacionEconomica`;
* ni antecedente académico.

Estos conceptos podrán aparecer en el significado de mensajes sin convertirse automáticamente en participantes.

### 6.13. Ausencia de lifeline `Auditoria`

`Auditoria` no sustituye el histórico funcional ni constituye necesariamente una responsabilidad interlocutora diferenciada dentro de DS-007.

No se incorporará inicialmente como lifeline.

### 6.14. Ausencia inicial de `Comunicación`

El conocimiento del Resultado por el Gestor forma parte de la interacción ordinaria actor–Sistema.

No se incorporará inicialmente una lifeline `Comunicación` ni `Notificacion` sin una fuente que establezca una comunicación externa independiente.

### 6.15. Participantes técnicos excluidos

No se incorporarán como lifelines:

* controladores;
* servicios técnicos;
* repositorios;
* API;
* endpoints;
* tablas;
* componentes Laravel;
* componentes Android;
* clases Java;
* ni mecanismos concretos de persistencia.

### 6.16. Orden inicial izquierda → derecha

La disposición inicial prevista para facilitar la lectura será:

`Gestor`

→ `Cambio de titulación`

→ `Autorización`

→ `Acreditación de requisitos`

→ `Reconocimiento de antecedentes`

→ `Gestión documental`

→ `Gestión económica`

→ `Situación académica`

→ `Trazabilidad`.

El orden podrá ajustarse durante la planificación espacial únicamente para mejorar legibilidad sin alterar responsabilidades.

### 6.17. Checkpoint de participantes

Antes de comenzar la definición detallada de mensajes deberá comprobarse:

1. que cada participante representa una responsabilidad temporal real;
2. que no existe duplicación conceptual entre `Acreditación de requisitos` y `Gestión documental`;
3. que acreditación y reconocimiento permanecen diferenciados;
4. que `Situación académica` solo interviene cuando corresponde;
5. que `Trazabilidad` permanece diferenciada de `Auditoria`;
6. que `Gestor` se representa como participante contextual trazable al Actor canónico;
7. que Alumno no se ha convertido en actor o lifeline sin fuente;
8. y que no se han introducido participantes técnicos.

---

## 7. Interacción principal

### 7.1. Criterio general

La interacción principal de:

`DS-007 — Cambiar de titulación`

representará la colaboración temporal entre:

`Gestor`

→ `Cambio de titulación`

→ responsabilidades conceptuales especializadas cuando correspondan

→ `Trazabilidad`

→ `Gestor`.

La responsabilidad:

`Cambio de titulación`

constituirá el eje temporal coordinador.

Las demás lifelines participarán únicamente cuando exista una necesidad funcional suficientemente justificada por el recorrido concreto.

La secuencia no deberá interpretarse como una cadena rígida en la que todas las responsabilidades deban intervenir siempre ni como una transformación uno a uno de los pasos de `CU-007` o de las Actions de `DA-006`.

### 7.2. Validación definitiva del inventario de participantes

La planificación temporal confirma inicialmente las nueve lifelines definidas en §6:

1. `Gestor`;
2. `Cambio de titulación`;
3. `Autorización`;
4. `Acreditación de requisitos`;
5. `Reconocimiento de antecedentes`;
6. `Gestión documental`;
7. `Gestión económica`;
8. `Situación académica`;
9. `Trazabilidad`.

La revisión específica de la frontera entre:

`Acreditación de requisitos`

y:

`Gestión documental`

confirma que ambas responsabilidades aportan interacción temporal diferenciada y no deberán fusionarse en la planificación inicial.

`Acreditación de requisitos` interviene dentro del tratamiento de un requisito o antecedente concreto cuando resulta necesario acreditar formalmente el hecho que permitirá valorar su utilización. Devuelve un Resultado de acreditación a la responsabilidad coordinadora.

`Gestión documental` interviene, en cambio, cuando el cambio requiere un tratamiento documental o de evidencia adicional propio del nuevo contexto y devuelve el Resultado funcional necesario para continuar la evaluación global del cambio.

La posible utilización interna de Documentos o evidencias por ambas responsabilidades no las convierte en la misma responsabilidad. El Sequence Diagram tampoco deberá desplegar internamente `PRC-013` dentro de `Acreditación de requisitos` ni convertir `Gestión documental` en un sustituto de dicho proceso.

Por tanto:

**inventario inicial de participantes = 9 lifelines confirmado para la planificación temporal.**

Esta confirmación es documental y funcional. La validación material definitiva se realizará durante la construcción y el contraste posterior con Visual Paradigm 17 y XMI.

### 7.3. Esqueleto temporal principal

El recorrido temporal satisfactorio deberá conservar, a nivel conceptual, el siguiente orden:

`solicitud`

→ `contexto y naturaleza funcional`

→ `condiciones del nuevo Titulo`

→ `autorización cuando corresponda`

→ `antecedentes`

→ `acreditación y reconocimiento cuando correspondan`

→ `condiciones satisfechas y pendientes`

→ `nuevo contexto conservando el anterior`

→ `participación en Acta cuando corresponda`

→ `Fechas funcionales`

→ `tratamiento documental cuando corresponda`

→ `consecuencias económicas cuando existan`

→ `comprobación de condiciones necesarias`

→ `consolidación del cambio`

→ `situación académica cuando corresponda`

→ `coherencia global`

→ `trazabilidad`

→ `Resultado`

→ `Gestor`.

Este orden expresa colaboración funcional. No representa una transacción técnica, un conjunto de métodos, una unidad de persistencia ni una secuencia de implementación.

La posición temprana del reconocimiento solo corresponde a un `AlumnoActa` de destino ya existente. Cuando M14 determine una participación nueva, las comprobaciones de antecedentes anteriores son preliminares; el reconocimiento formal de sus condiciones se realiza después de que exista el destino, mediante el objetivo responsable. Ningún mensaje anticipa un `Reconocimiento` para un `AlumnoActa` todavía inexistente.

### 7.4. Inventario funcional inicial de mensajes y replies

Se establece el siguiente inventario de **tipos funcionales** de mensaje y reply utilizado para planificar la interacción. La representación material consolidada contiene varias instancias de los mensajes terminales allí donde diferentes recorridos conducen al mismo Resultado no realizado.

| ID | Origen | Destino | Nombre funcional | Tipo |
| ---- | -------- | --------- | ------------------ | ------ |
| M01 | `Gestor` | `Cambio de titulación` | `Solicitar cambio de titulación` | Mensaje conceptual |
| M02 | `Cambio de titulación` | `Cambio de titulación` | `Determinar contexto funcional del cambio` | Self-message |
| M03 | `Cambio de titulación` | `Cambio de titulación` | `Determinar condiciones aplicables al nuevo Titulo` | Self-message |
| M04 | `Cambio de titulación` | `Autorización` | `Solicitar comprobación de autorización` | Mensaje conceptual condicionado |
| R04 | `Autorización` | `Cambio de titulación` | `Resultado de autorización` | Reply conceptual |
| M05 | `Cambio de titulación` | `Cambio de titulación` | `Identificar antecedentes potencialmente relevantes` | Self-message |
| M06 | `Cambio de titulación` | `Cambio de titulación` | `Seleccionar antecedente pendiente` | Self-message repetible |
| M07 | `Cambio de titulación` | `Cambio de titulación` | `Evaluar validez del antecedente` | Self-message repetible |
| M08 | `Cambio de titulación` | `Cambio de titulación` | `Evaluar aplicabilidad del antecedente` | Self-message repetible |
| M09 | `Cambio de titulación` | `Acreditación de requisitos` | `Solicitar acreditación de requisito o antecedente` | Mensaje conceptual condicionado y repetible |
| R09 | `Acreditación de requisitos` | `Cambio de titulación` | `Resultado de acreditación` | Reply conceptual |
| M10 | `Cambio de titulación` | `Reconocimiento de antecedentes` | `Solicitar reconocimiento del antecedente` | Mensaje conceptual condicionado y repetible |
| R10 | `Reconocimiento de antecedentes` | `Cambio de titulación` | `Resultado de reconocimiento` | Reply conceptual |
| M11 | `Cambio de titulación` | `Cambio de titulación` | `Determinar efecto del antecedente en el nuevo contexto` | Self-message repetible |
| M12 | `Cambio de titulación` | `Cambio de titulación` | `Determinar condiciones satisfechas y pendientes` | Self-message |
| M13 | `Cambio de titulación` | `Cambio de titulación` | `Determinar nuevo contexto conservando el anterior` | Self-message |
| M14 | `Cambio de titulación` | `Cambio de titulación` | `Determinar participación en Acta cuando corresponda` | Self-message condicionado |
| M15 | `Cambio de titulación` | `Cambio de titulación` | `Determinar Fechas funcionales del cambio` | Self-message |
| M16 | `Cambio de titulación` | `Gestión documental` | `Solicitar tratamiento documental adicional` | Mensaje conceptual condicionado |
| R16 | `Gestión documental` | `Cambio de titulación` | `Resultado del tratamiento documental` | Reply conceptual |
| M17 | `Cambio de titulación` | `Gestión económica` | `Solicitar determinación de consecuencias económicas` | Mensaje conceptual condicionado |
| R17 | `Gestión económica` | `Cambio de titulación` | `Resultado económico` | Reply conceptual |
| M18 | `Cambio de titulación` | `Cambio de titulación` | `Comprobar condiciones necesarias para efectuar el cambio` | Self-message |
| M19 | `Cambio de titulación` | `Cambio de titulación` | `Consolidar cambio de titulación` | Self-message |
| M20 | `Cambio de titulación` | `Situación académica` | `Solicitar determinación de situación académica del nuevo contexto` | Mensaje conceptual condicionado |
| R20 | `Situación académica` | `Cambio de titulación` | `Resultado de situación académica` | Reply conceptual |
| M21 | `Cambio de titulación` | `Cambio de titulación` | `Comprobar coherencia global` | Self-message |
| M22 | `Cambio de titulación` | `Trazabilidad` | `Solicitar conservación de trazabilidad e histórico funcional` | Mensaje conceptual |
| R22 | `Trazabilidad` | `Cambio de titulación` | `Trazabilidad conservada` | Reply conceptual |
| R22N | `Trazabilidad` | `Cambio de titulación` | `Trazabilidad insuficiente` | Reply conceptual condicionado |
| M23 | `Cambio de titulación` | `Cambio de titulación` | `Determinar Resultado de cambio de titulación realizado` | Self-message terminal |
| R23 | `Cambio de titulación` | `Gestor` | `Resultado de cambio de titulación realizado` | Reply conceptual terminal |
| M24 | `Cambio de titulación` | `Cambio de titulación` | `Determinar Resultado de cambio de titulación no realizado` | Self-message terminal reutilizable |
| R24 | `Cambio de titulación` | `Gestor` | `Resultado de cambio de titulación no realizado` | Reply conceptual terminal reutilizable |

Los identificadores `Mxx` y `Rxx` son únicamente referencias documentales auxiliares. No formarán parte del nombre visible de los mensajes en Visual Paradigm 17.

### 7.5. M01 — Solicitud inicial

**Origen:** `Gestor`.

**Destino:** `Cambio de titulación`.

**Nombre exacto:**

`Solicitar cambio de titulación`

**Documentation canónica:**

`El Gestor solicita gestionar el cambio del contexto académico de un Alumno hacia un Titulo diferente, aportando o permitiendo determinar la información necesaria para identificar suficientemente al Alumno, el contexto anterior y el nuevo Titulo solicitado, sin implicar por sí mismo que el cambio sea procedente, esté autorizado ni pueda considerarse realizado.`

### 7.6. M02–M03 — Contexto funcional y condiciones del nuevo Titulo

#### M02 — `Determinar contexto funcional del cambio`

**Origen y destino:** `Cambio de titulación` → `Cambio de titulación`.

**Documentation:**

`La responsabilidad coordinadora determina suficientemente el Alumno, el contexto académico anterior, el Titulo anterior cuando resulte necesario, el nuevo Titulo solicitado y la naturaleza funcional de la actuación, diferenciando el cambio de titulación del traslado entre Actas del mismo Titulo y de otros objetivos funcionales.`

#### M03 — `Determinar condiciones aplicables al nuevo Titulo`

**Origen y destino:** `Cambio de titulación` → `Cambio de titulación`.

**Documentation:**

`La responsabilidad coordinadora determina las condiciones que resultan aplicables al nuevo Titulo y distingue las condiciones necesarias para permitir el cambio de aquellas condiciones posteriores de obtención, considerando los Prerrequisitos, la Normativa y el momento funcional cuando corresponda, sin trasladar automáticamente las condiciones del contexto anterior.`

### 7.7. M04/R04 — Autorización condicionada

#### M04 — `Solicitar comprobación de autorización`

**Origen:** `Cambio de titulación`.

**Destino:** `Autorización`.

**Documentation:**

`Solicita determinar, cuando la actuación lo requiera, si el Gestor dispone de autorización efectiva suficiente para realizar el cambio de titulación concreto dentro del ámbito y contexto aplicables, manteniendo diferenciada la condición de Gestor de la autorización efectiva.`

#### R04 — `Resultado de autorización`

**Origen:** `Autorización`.

**Destino:** `Cambio de titulación`.

**Tipo:** Reply conceptual.

**Documentation:**

`Devuelve el Resultado funcional de la comprobación de autorización aplicable a la actuación concreta, permitiendo a la responsabilidad coordinadora decidir si puede continuar el cambio sin reproducir internamente la gestión de Roles, Permisos, asignaciones o mecanismos técnicos de seguridad.`

### 7.8. M05–M12 — Tratamiento iterativo de antecedentes

El tratamiento de antecedentes deberá poder repetirse de forma individual. La futura estructura mediante `loop` no significará que todos los antecedentes existan, resulten utilizables o produzcan efectos.

#### M05 — `Identificar antecedentes potencialmente relevantes`

**Documentation:**

`La responsabilidad coordinadora identifica los antecedentes académicos previos que podrían resultar relevantes para las condiciones del nuevo Titulo, sin considerarlos todavía válidos, aplicables, acreditados, reconocidos ni utilizables.`

#### M06 — `Seleccionar antecedente pendiente`

**Documentation:**

`Selecciona el siguiente antecedente pendiente de evaluación dentro del conjunto identificado para tratarlo individualmente antes de atribuirle cualquier efecto en el nuevo contexto.`

#### M07 — `Evaluar validez del antecedente`

**Documentation:**

`Evalúa si el antecedente seleccionado conserva validez suficiente para ser considerado, atendiendo a su naturaleza, estado, evidencia disponible, Fechas y reglas aplicables, sin equiparar validez con aplicabilidad o reconocimiento.`

#### M08 — `Evaluar aplicabilidad del antecedente`

**Documentation:**

`Evalúa si un antecedente previamente considerado válido resulta aplicable a una condición concreta del nuevo Titulo, manteniendo diferenciada la aplicabilidad contextual de la mera existencia o validez histórica del antecedente.`

#### M09 — `Solicitar acreditación de requisito o antecedente`

**Origen:** `Cambio de titulación`.

**Destino:** `Acreditación de requisitos`.

**Documentation:**

`Solicita, cuando resulte necesario, comprobar o producir la acreditación funcional suficiente del requisito, hecho o antecedente que se pretende utilizar, sin considerar que la información meramente declarada o la existencia de un Documento constituyan por sí solas acreditación suficiente.`

#### R09 — `Resultado de acreditación`

**Origen:** `Acreditación de requisitos`.

**Destino:** `Cambio de titulación`.

**Tipo:** Reply conceptual.

**Documentation:**

`Devuelve el Resultado funcional de la acreditación requerida para el requisito o antecedente tratado, permitiendo continuar su evaluación sin reproducir íntegramente el proceso especializado de acreditación mediante evidencia.`

#### M10 — `Solicitar reconocimiento del antecedente`

**Origen:** `Cambio de titulación`.

**Destino:** `Reconocimiento de antecedentes`.

**Documentation:**

`Solicita determinar, cuando corresponda, si el antecedente válido, aplicable y suficientemente acreditado puede producir el efecto concreto pretendido en el nuevo contexto, sin recrear ni modificar el hecho histórico original.`

#### R10 — `Resultado de reconocimiento`

**Origen:** `Reconocimiento de antecedentes`.

**Destino:** `Cambio de titulación`.

**Tipo:** Reply conceptual.

**Documentation:**

`Devuelve el Resultado funcional del reconocimiento solicitado respecto del antecedente y finalidad concretos, conservando su procedencia y sin convertir el reconocimiento en cumplimiento general de todas las condiciones del nuevo Titulo.`

#### M11 — `Determinar efecto del antecedente en el nuevo contexto`

**Documentation:**

`Determina el efecto que el antecedente tratado puede producir en el nuevo contexto después de considerar las comprobaciones que resulten aplicables, conservando como histórico cualquier antecedente no utilizable y evitando copiarlo o transformarlo retroactivamente.`

#### M12 — `Determinar condiciones satisfechas y pendientes`

**Documentation:**

`Una vez tratado el conjunto de antecedentes, determina qué condiciones del nuevo Titulo pueden considerarse satisfechas y cuáles permanecen pendientes, sin interpretar que toda condición pendiente impida necesariamente el cambio cuando corresponda a una condición posterior de obtención.`

### 7.9. M13–M18 — Preparación del nuevo contexto y tratamientos condicionados

#### M13 — `Determinar nuevo contexto conservando el anterior`

**Documentation:**

`Determina el nuevo contexto académico del Alumno conservando íntegramente el contexto anterior y los hechos históricos asociados, sin modificar retroactivamente Títulos, participaciones, Practicas, Resultados, requisitos, Fechas, Documentos ni consecuencias económicas previas.`

#### M14 — `Determinar participación en Acta cuando corresponda`

**Documentation:**

`Determina, únicamente cuando exista participación real en una Acta del nuevo Titulo, la necesidad de constituir un AlumnoActa propio del nuevo contexto, sin transformar ni reutilizar una participación histórica para representar la nueva.`

#### M15 — `Determinar Fechas funcionales del cambio`

**Documentation:**

`Determina y conserva las Fechas funcionales necesarias para interpretar el cambio de titulación y sus efectos, manteniéndolas diferenciadas de las Fechas históricas de otros hechos y de las marcas temporales técnicas.`

#### M16 — `Solicitar tratamiento documental adicional`

**Origen:** `Cambio de titulación`.

**Destino:** `Gestión documental`.

**Documentation:**

`Solicita, cuando el nuevo contexto lo requiera, comprobar o gestionar el tratamiento documental y de evidencia adicional necesario para el cambio, manteniendo la finalidad, procedencia, vigencia y contexto de los Documentos sin convertir su existencia en cumplimiento automático.`

#### R16 — `Resultado del tratamiento documental`

**Origen:** `Gestión documental`.

**Destino:** `Cambio de titulación`.

**Tipo:** Reply conceptual.

**Documentation:**

`Devuelve el Resultado funcional necesario del tratamiento documental aplicable al cambio, para que la responsabilidad coordinadora pueda valorar posteriormente las condiciones necesarias sin reproducir íntegramente la gestión documental ni la acreditación especializada.`

#### M17 — `Solicitar determinación de consecuencias económicas`

**Origen:** `Cambio de titulación`.

**Destino:** `Gestión económica`.

**Documentation:**

`Solicita determinar, cuando existan, las consecuencias económicas funcionales derivadas del cambio de titulación, manteniéndolas diferenciadas del histórico económico anterior y sin inferir automáticamente la existencia de un Pago u ObligacionEconomica.`

#### R17 — `Resultado económico`

**Origen:** `Gestión económica`.

**Destino:** `Cambio de titulación`.

**Tipo:** Reply conceptual.

**Documentation:**

`Devuelve únicamente el Resultado económico funcional necesario para que la coordinación continúe el cambio, sin desplegar la gestión económica completa ni modificar retroactivamente hechos económicos anteriores.`

#### M18 — `Comprobar condiciones necesarias para efectuar el cambio`

**Documentation:**

`Comprueba de forma agregada si se encuentran satisfechas las condiciones que deben cumplirse para efectuar el cambio de titulación, utilizando los Resultados previos realmente aplicables y manteniendo diferenciadas las condiciones posteriores de obtención que todavía puedan permanecer pendientes.`

### 7.10. M19–R22 — Consolidación, situación académica, coherencia y trazabilidad

#### M19 — `Consolidar cambio de titulación`

**Documentation:**

`Hace efectivo funcionalmente el cambio del Alumno hacia el nuevo contexto de titulación una vez comprobado que se reúnen las condiciones necesarias, conservando íntegramente el contexto académico anterior y sin interpretar la consolidación como obtención del nuevo Titulo ni como situación académica favorable.`

#### M20 — `Solicitar determinación de situación académica del nuevo contexto`

**Origen:** `Cambio de titulación`.

**Destino:** `Situación académica`.

**Documentation:**

`Solicita, cuando resulte necesario después de la consolidación, determinar la situación académica propia del Alumno dentro del nuevo contexto de titulación, sin copiar la situación académica anterior.`

#### R20 — `Resultado de situación académica`

**Origen:** `Situación académica`.

**Destino:** `Cambio de titulación`.

**Tipo:** Reply conceptual.

**Documentation:**

`Devuelve el Resultado funcional necesario de la determinación de la situación académica del nuevo contexto, sin convertir una situación todavía no favorable en un Resultado automático de cambio no realizado.`

#### M21 — `Comprobar coherencia global`

**Documentation:**

`Comprueba que el cambio consolidado y los efectos realmente producidos forman un nuevo contexto académico globalmente coherente, interpretable y compatible con la conservación íntegra del contexto anterior, sin reescrituras retroactivas ni efectos implícitos no justificados.`

#### M22 — `Solicitar conservación de trazabilidad e histórico funcional`

**Origen:** `Cambio de titulación`.

**Destino:** `Trazabilidad`.

**Documentation:**

`Solicita conservar la trazabilidad funcional necesaria para reconstruir el cambio de titulación y los efectos realmente producidos, relacionando suficientemente el Alumno, el contexto anterior, el nuevo contexto, las condiciones comprobadas, los antecedentes utilizados, acreditaciones y reconocimientos cuando existan, Fechas, Normativa y demás hechos funcionales relevantes.`

#### R22 — `Trazabilidad conservada`

**Origen:** `Trazabilidad`.

**Destino:** `Cambio de titulación`.

**Tipo:** Reply conceptual.

**Documentation:**

`Confirma temporalmente que la responsabilidad de trazabilidad ha conservado información funcional suficiente para reconstruir el cambio y sus circunstancias relevantes, sin sustituir el histórico mediante Auditoria ni constituir un Resultado final adicional del caso de uso.`

#### R22N — `Trazabilidad insuficiente`

**Origen:** `Trazabilidad`.

**Destino:** `Cambio de titulación`.

**Tipo:** Reply conceptual condicionado.

**Documentation:**

`Devuelve que la trazabilidad funcional conservada no resulta suficiente para considerar correctamente completado el cambio de titulación, permitiendo determinar el Resultado Cambio de titulación no realizado sin convertir la insuficiencia en una incidencia técnica ni sustituir la trazabilidad funcional por Auditoria.`

### 7.11. M23/R23 — Resultado realizado

#### M23 — `Determinar Resultado de cambio de titulación realizado`

**Origen y destino:** `Cambio de titulación` → `Cambio de titulación`.

**Documentation:**

`Determina el Resultado funcional Cambio de titulación realizado después de haberse consolidado el cambio, comprobado la coherencia global y conservado trazabilidad funcional suficiente, sin equiparar dicho Resultado con la situación académica posterior, la obtención del Titulo ni un Resultado económico.`

#### R23 — `Resultado de cambio de titulación realizado`

**Origen:** `Cambio de titulación`.

**Destino:** `Gestor`.

**Tipo:** Reply conceptual terminal.

**Documentation:**

`Devuelve al Gestor el Resultado funcional Cambio de titulación realizado alcanzado por la interacción, permitiéndole conocer el desenlace ordinario del caso sin convertir esta respuesta en una Notificacion, comunicación externa independiente ni ejecución de PRC-014.`

### 7.12. M24/R24 — Resultado no realizado

Las distintas condiciones terminales que impidan alcanzar válidamente el objetivo de `CU-007` podrán reutilizar conceptualmente el mismo tipo de cierre:

#### M24 — `Determinar Resultado de cambio de titulación no realizado`

**Origen y destino:** `Cambio de titulación` → `Cambio de titulación`.

**Documentation:**

`Determina el Resultado funcional Cambio de titulación no realizado cuando el recorrido concreto impide alcanzar válidamente el objetivo propio de CU-007, conservando identificable la causa funcional correspondiente y sin modificar retroactivamente el contexto académico anterior.`

#### R24 — `Resultado de cambio de titulación no realizado`

**Origen:** `Cambio de titulación`.

**Destino:** `Gestor`.

**Tipo:** Reply conceptual terminal.

**Documentation:**

`Devuelve al Gestor el Resultado funcional Cambio de titulación no realizado correspondiente al recorrido alcanzado, manteniendo diferenciada la causa funcional que produjo la terminación y sin implicar por sí mismo que una actuación perteneciente a otro objetivo funcional sea incorrecta.`

### 7.13. Reglas temporales del tratamiento de antecedentes

La futura estructura temporal deberá garantizar que:

* la ausencia de antecedentes constituye un recorrido ordinario válido;
* cada antecedente se trata individualmente;
* validez y aplicabilidad permanecen diferenciadas;
* la acreditación se solicita únicamente cuando resulte necesaria;
* el reconocimiento se solicita únicamente cuando corresponda después de las comprobaciones previas aplicables;
* un Resultado de acreditación o reconocimiento desfavorable afecta al antecedente concreto y no determina automáticamente el Resultado global del cambio;
* el antecedente no utilizable permanece histórico;
* el cierre de una iteración retorna al conjunto cuando existan antecedentes pendientes;
* y el final del ciclo conduce a M12 sin significar que todos los antecedentes hayan sido utilizados.

### 7.14. Reglas temporales de los tratamientos documental y económico

`Gestión documental` y `Gestión económica` participarán solo cuando sus respectivos supuestos se produzcan.

Un Resultado documental insuficiente no deberá crear por sí solo una terminación anticipada si la consecuencia correcta consiste en que una condición necesaria permanezca insatisfecha. La decisión global sobre si el cambio puede efectuarse corresponde a M18.

Del mismo modo, una consecuencia económica no se interpretará automáticamente como impedimento del cambio. El Sequence Diagram utilizará únicamente el Resultado económico que resulte relevante para la evaluación funcional correspondiente.

### 7.15. Orden temporal posterior a la consolidación

El orden temporal posterior a M18 deberá mantenerse expresamente como:

`M18 — Comprobar condiciones necesarias para efectuar el cambio`

→ si permite continuar:

`M19 — Consolidar cambio de titulación`

→ `M20/R20` cuando corresponda

→ `M21 — Comprobar coherencia global`

→ `M22 — Solicitar conservación de trazabilidad e histórico funcional`

→ si la trazabilidad es suficiente: `R22 — Trazabilidad conservada`

→ `M23 — Determinar Resultado de cambio de titulación realizado`

→ `R23 — Resultado de cambio de titulación realizado`.

Si la trazabilidad no resulta suficiente:

`R22N — Trazabilidad insuficiente`

→ `M24 — Determinar Resultado de cambio de titulación no realizado`

→ `R24 — Resultado de cambio de titulación no realizado`.

No deberá situarse la determinación de la situación académica antes de la consolidación ni la trazabilidad después de haber devuelto el Resultado al Gestor.

### 7.16. Terminaciones no satisfactorias

La planificación de Combined Fragments de §8 deberá identificar las condiciones que terminan completamente la interacción propia de DS-007. Como mínimo deberán revisarse para posible representación mediante `break`:

* contexto insuficiente para determinar la actuación;
* actuación correspondiente a traslado entre Actas del mismo Titulo;
* otra actuación ajena al objetivo de CU-007;
* autorización insuficiente cuando resulte exigible;
* condiciones necesarias no satisfechas;
* incoherencia global posterior a la consolidación;
* y trazabilidad funcional insuficiente.

No deberán convertirse en `break` globales, únicamente por resultar desfavorables:

* un antecedente individual no válido;
* un antecedente individual no aplicable;
* una acreditación individual insuficiente;
* un reconocimiento individual no favorable;
* una situación académica posterior no favorable;
* ni una consecuencia económica que no impida funcionalmente el cambio.

La clasificación definitiva de cada fragmento, operando y guarda se realizará en §8.

### 7.17. Validación de la interacción principal antes de diseñar Combined Fragments

Antes de continuar deberá considerarse satisfecho que:

1. M01 inicia inequívocamente la interacción desde `Gestor`;
2. `Cambio de titulación` constituye el eje coordinador;
3. las nueve lifelines mantienen responsabilidades temporales diferenciadas;
4. `Acreditación de requisitos` y `Gestión documental` no se solapan funcionalmente;
5. acreditación y reconocimiento permanecen separados;
6. no existe lifeline `Alumno` sin interacción externa necesaria;
7. los antecedentes se representan mediante repetición temporal y no mediante lifeline;
8. las responsabilidades especializadas devuelven replies únicamente cuando existe un Resultado temporalmente significativo;
9. M18 concentra la decisión agregada sobre condiciones necesarias;
10. M19 precede siempre a la situación académica posterior;
11. M21 precede a trazabilidad;
12. R22 o R22N cierran temporalmente la colaboración con `Trazabilidad` según el Resultado de trazabilidad;
13. M23/R23 representan únicamente el Resultado realizado;
14. M24/R24 podrán reutilizarse materialmente dentro de varias terminaciones no satisfactorias;
15. no existe `Cambio de titulación indeterminado`;
16. el Resultado ordinario se devuelve directamente al Gestor sin lifeline `Comunicación`;
17. ningún mensaje representa una decisión técnica o de persistencia;
18. y el inventario permanece subordinado a `CU-007`, `PRC-009`, `DA-006` y las fuentes responsables vigentes.

Por tanto:

**§7 — Interacción principal = desarrollada para planificación.**

**inventario funcional inicial = 24 tipos de mensajes principales M01–M24 y 10 tipos de replies R04, R09, R10, R16, R17, R20, R22, R22N, R23 y R24.**

La cantidad material definitiva de mensajes podrá ser superior porque M24/R24 podrán existir en varias terminaciones independientes.

---

## 8. Alternativas y excepciones

### 8.1. Criterio general

`DS-007 — Cambiar de titulación` utilizará Combined Fragments únicamente cuando aporten claridad temporal real sobre:

* terminaciones anticipadas del objetivo propio de `CU-007`;
* participación condicionada de responsabilidades;
* repetición individual de antecedentes;
* alternativas cuyo Resultado modifica el recorrido;
* y separación entre el recorrido realizado y el no realizado.

No deberá crearse un Combined Fragment automáticamente por cada:

* Decision Node de `DA-006`;
* condición textual de `CU-007`;
* regla de negocio;
* requisito funcional;
* mensaje;
* reply;
* ni posibilidad lógica interna de una responsabilidad.

La estructura deberá conservar simultáneamente:

**fidelidad funcional**

y:

**legibilidad temporal**.

### 8.2. Operadores previstos

La planificación utilizará exclusivamente, salvo que una revisión material posterior justifique otra cosa:

* `break`, para condiciones que terminan completamente la interacción propia de DS-007;
* `opt`, para colaboraciones o tratamientos que solo existen cuando se cumple su condición;
* `loop`, para la evaluación individual repetida de antecedentes;
* `alt`, para alternativas mutuamente excluyentes cuyo Resultado modifica el recorrido interno.

No se identifica actualmente necesidad de:

* `par`;
* `critical`;
* `neg`;
* `assert`;
* `strict`;
* `seq`;
* ni concurrencia explícita.

### 8.3. Terminaciones globales mediante `break`

Se planifican seis terminaciones globales mediante `break`:

1. `Contexto insuficiente`;
2. `Traslado entre Actas del mismo Titulo`;
3. `Otra actuación`;
4. `Autorización insuficiente`;
5. `Condiciones necesarias no satisfechas`;
6. `Incoherencia global`.

Cada `break` deberá contener materialmente:

1. la guarda funcional que provoca la terminación;
2. una instancia de `M24 — Determinar Resultado de cambio de titulación no realizado`;
3. una instancia de `R24 — Resultado de cambio de titulación no realizado`.

La repetición material de M24/R24 en diferentes `break` es intencional: cada instancia conserva una causa funcional distinta aunque todas concluyan en el mismo Resultado de `CU-007`.

### 8.4. `break — Contexto insuficiente`

Se situará después de:

`M02 — Determinar contexto funcional del cambio`.

**Guarda:**

`[contexto insuficiente]`

Representa que no puede determinarse suficientemente el Alumno, el contexto académico anterior, el nuevo Titulo o la naturaleza funcional de la actuación para continuar correctamente.

No deberá interpretarse como:

* error técnico;
* ausencia de registro en base de datos;
* excepción de infraestructura;
* ni Resultado indeterminado.

Cuando se cumpla la guarda, el fragmento contendrá M24/R24 y finalizará la interacción propia de DS-007.

### 8.5. `break — Traslado entre Actas del mismo Titulo`

Se situará después de M02 y será hermano de `Contexto insuficiente`.

**Guarda:**

`[traslado entre Actas del mismo Titulo]`

Expresa que la actuación identificada pertenece funcionalmente al objetivo de `CU-006 / PRC-008` y no al cambio de titulación.

El `break` deberá concluir DS-007 mediante M24/R24, pero su Documentation deberá dejar claro que:

**Cambio de titulación no realizado**

no significa:

**traslado incorrecto o no realizable**.

DS-007 no ejecutará internamente el traslado alternativo.

### 8.6. `break — Otra actuación`

Se situará después del `break — Traslado entre Actas del mismo Titulo`.

**Guarda:**

`[otra actuación]`

Representa que la actuación solicitada no pertenece al objetivo funcional de CU-007.

El fragmento finalizará DS-007 mediante M24/R24 sin inventar qué proceso alternativo deberá ejecutarse.

### 8.7. `opt — Autorización del cambio`

Se situará después de:

`M03 — Determinar condiciones aplicables al nuevo Titulo`.

**Guarda:**

`[requiere autorización]`

Dentro del operando se incluirán:

`M04 — Solicitar comprobación de autorización`

→ `R04 — Resultado de autorización`.

La ausencia de este `opt` en un recorrido significa únicamente que no resulta necesaria una comprobación diferenciada de autorización para ese recorrido concreto.

### 8.8. `break — Autorización insuficiente`

Se anidará exclusivamente dentro de:

`opt — Autorización del cambio / [requiere autorización]`

después de R04.

**Guarda:**

`[autorización insuficiente]`

Contendrá M24/R24.

No deberá existir como fragmento hermano independiente del `opt`, porque solo puede producirse después de haber solicitado y recibido el Resultado de autorización.

### 8.9. `opt — Tratamiento de antecedentes`

Se situará después de:

`M05 — Identificar antecedentes potencialmente relevantes`.

**Guarda:**

`[existen antecedentes]`

La ausencia de antecedentes será un recorrido ordinario válido y permitirá continuar directamente hacia:

`M12 — Determinar condiciones satisfechas y pendientes`.

Dentro del `opt` se contendrá el `loop — Evaluación individual de antecedentes`.

### 8.10. `loop — Evaluación individual de antecedentes`

Se anidará dentro de:

`Tratamiento de antecedentes / [existen antecedentes]`.

**Guarda:**

`[quedan antecedentes por evaluar]`

Cada iteración comenzará mediante:

`M06 — Seleccionar antecedente pendiente`

y continuará con:

`M07 — Evaluar validez del antecedente`.

El loop no significa que:

* todos los antecedentes sean válidos;
* todos sean aplicables;
* todos requieran acreditación;
* todos requieran reconocimiento;
* ni todos produzcan efectos.

Cada iteración deberá finalizar localmente y retornar al loop cuando existan antecedentes pendientes.

### 8.11. `alt — Validez del antecedente`

Se anidará dentro del loop después de M07.

Tendrá dos operandos:

* `[antecedente válido]`;
* `[antecedente no válido]`.

En `[antecedente válido]` continuará:

`M08 — Evaluar aplicabilidad del antecedente`.

En `[antecedente no válido]` se utilizará:

`M11 — Determinar efecto del antecedente en el nuevo contexto`

para conservar explícitamente que el antecedente permanece histórico y no produce efecto automático en el nuevo contexto.

La rama negativa es local al antecedente y no contendrá M24/R24.

### 8.12. `alt — Aplicabilidad del antecedente`

Se anidará dentro de:

`Validez del antecedente / [antecedente válido]`

después de M08.

Tendrá dos operandos:

* `[antecedente aplicable]`;
* `[antecedente no aplicable]`.

La rama `[antecedente aplicable]` continuará hacia el tratamiento de acreditación.

La rama `[antecedente no aplicable]` utilizará M11 para determinar la ausencia de efecto contextual y después finalizará la iteración sin terminar DS-007.

### 8.13. `opt — Acreditación requerida`

Se anidará dentro de:

`Aplicabilidad del antecedente / [antecedente aplicable]`.

**Guarda:**

`[requiere acreditación]`

Contendrá:

`M09 — Solicitar acreditación de requisito o antecedente`

→ `R09 — Resultado de acreditación`.

El fragmento representa exclusivamente la necesidad de obtener o comprobar acreditación suficiente para el antecedente concreto.

No representa todavía reconocimiento.

### 8.14. `alt — Continuidad tras acreditación`

Se situará, dentro del operando `[antecedente aplicable]`, después de `Acreditación requerida`.

Tendrá dos operandos:

* `[puede continuar evaluación del antecedente]`;
* `[no puede continuar evaluación del antecedente]`.

La primera guarda cubre tanto:

* el caso en que no era necesaria acreditación;
* como el caso en que, siendo necesaria, su Resultado permite continuar.

La segunda cubre el caso en que una acreditación necesaria resulta insuficiente y no existe para ese antecedente una vía funcional que permita seguir evaluando su utilización.

En `[no puede continuar evaluación del antecedente]` se utilizará M11 y se cerrará únicamente la iteración actual.

No se utilizará `break` global.

### 8.15. `alt — Necesidad de reconocimiento`

Se anidará dentro de:

`Continuidad tras acreditación / [puede continuar evaluación del antecedente]`.

Tendrá dos operandos:

* `[requiere reconocimiento]`;
* `[no requiere reconocimiento]`.

En `[requiere reconocimiento]` se incluirán M10/R10.

M10/R10 presuponen un `AlumnoActa` de destino existente. Si M14 debe constituirlo posteriormente, este operando no emite M10/R10 para ese destino: registra la necesidad pendiente sin atribuir efecto reconocido al antecedente. Una condición indispensable para efectuar el cambio que exigiese ese reconocimiento formal previo requiere aclaración en su fuente responsable antes del Resultado realizado.

En `[no requiere reconocimiento]` se utilizará M11 para determinar directamente el efecto permitido por las comprobaciones ya realizadas.

La ausencia de reconocimiento no deberá confundirse con reconocimiento implícito.

### 8.16. `alt — Resultado del reconocimiento`

Se anidará exclusivamente dentro de:

`Necesidad de reconocimiento / [requiere reconocimiento]`

después de R10.

Tendrá dos operandos:

* `[permite utilización]`;
* `[no permite utilización]`.

Ambos podrán utilizar M11 para determinar explícitamente el efecto final del antecedente en el nuevo contexto.

La rama `[no permite utilización]` no terminará automáticamente el cambio de titulación; únicamente impedirá atribuir al antecedente ese efecto concreto. Si posteriormente la ausencia de dicho efecto provoca que una condición necesaria no esté satisfecha, la terminación global se producirá en la comprobación agregada de M18.

### 8.17. Salida del tratamiento de antecedentes

Al finalizar el loop y el `opt — Tratamiento de antecedentes`, la interacción continuará mediante:

`M12 — Determinar condiciones satisfechas y pendientes`.

No se añadirá un mensaje artificial de:

* cerrar antecedentes;
* consolidar antecedentes;
* confirmar loop;
* ni resumir iteraciones.

La salida natural de los Combined Fragments expresa suficientemente el cierre temporal.

### 8.18. `opt — Participación en Acta`

Se situará después de:

`M13 — Determinar nuevo contexto conservando el anterior`.

**Guarda:**

`[requiere participación en Acta]`

Contendrá:

`M14 — Determinar participación en Acta cuando corresponda`.

Este `opt` expresa que un nuevo `AlumnoActa` solo debe existir cuando exista participación real en una Acta del nuevo Titulo.

La ausencia del fragmento en un recorrido no impide por sí misma el cambio de titulación.

Si M14 constituye un nuevo `AlumnoActa`, su existencia permite gestionar posteriormente los reconocimientos formales que quedaron pendientes para ese destino; el fragmento no convierte retroactivamente la evaluación preliminar de M05–M11 en reconocimiento formal.

### 8.19. `opt — Tratamiento documental`

Se situará después de M15.

**Guarda:**

`[requiere tratamiento documental adicional]`

Contendrá:

`M16 — Solicitar tratamiento documental adicional`

→ `R16 — Resultado del tratamiento documental`.

No se introduce un `break — Resultado documental insuficiente`.

El Resultado documental será utilizado posteriormente por M18 junto con las demás condiciones aplicables. Esta decisión evita convertir una insuficiencia documental local en terminación global antes de determinar si afecta realmente a una condición necesaria para efectuar el cambio.

### 8.20. `opt — Consecuencias económicas`

Se situará después del tratamiento documental.

**Guarda:**

`[existen consecuencias económicas]`

Contendrá:

`M17 — Solicitar determinación de consecuencias económicas`

→ `R17 — Resultado económico`.

No contendrá un `break` automático porque la mera existencia de una consecuencia económica no significa que el cambio no pueda efectuarse.

### 8.21. `break — Condiciones necesarias no satisfechas`

Se situará inmediatamente después de:

`M18 — Comprobar condiciones necesarias para efectuar el cambio`.

**Guarda:**

`[condiciones necesarias no satisfechas]`

Contendrá M24/R24.

La continuación fuera del fragmento representa:

`[condiciones necesarias satisfechas]`

y conduce a:

`M19 — Consolidar cambio de titulación`.

No será necesario crear un `alt` adicional si la continuación positiva resulta inequívoca por posición y Documentation.

### 8.22. `opt — Situación académica del nuevo contexto`

Se situará después de M19.

**Guarda:**

`[debe determinarse situación académica]`

Contendrá M20/R20.

La ausencia del `opt` permitirá continuar directamente hacia M21.

Un Resultado académico no favorable no producirá automáticamente M24/R24 porque:

**situación académica posterior**

no equivale a:

**Resultado del cambio de titulación**.

### 8.23. `break — Incoherencia global`

Se situará inmediatamente después de:

`M21 — Comprobar coherencia global`.

**Guarda:**

`[nuevo contexto no coherente]`

Contendrá M24/R24.

La continuación fuera del fragmento representará que la coherencia global es suficiente para solicitar conservación de trazabilidad mediante M22.

El `break` no representa rollback, compensación técnica ni restauración del contexto anterior.

### 8.24. `alt — Resultado de trazabilidad`

Se situará después de:

`M22 — Solicitar conservación de trazabilidad e histórico funcional`.

Tendrá dos operandos:

* `[trazabilidad suficiente]`;
* `[trazabilidad insuficiente]`.

En `[trazabilidad suficiente]` se incluirá:

`R22 — Trazabilidad conservada`

→ `M23 — Determinar Resultado de cambio de titulación realizado`

→ `R23 — Resultado de cambio de titulación realizado`.

En `[trazabilidad insuficiente]` se incluirá:

`R22N — Trazabilidad insuficiente`

→ M24

→ R24.

Al encontrarse este `alt` al final de la interacción no resulta necesario introducir un `break` adicional para la rama negativa.

### 8.25. Inventario estructural de Combined Fragments

La planificación inicial queda formada por **20 Combined Fragments**:

| Nº | Nombre visible | Operador | Padre |
| ---: | ---------------- | ---------- | ------- |
| 1 | `Contexto insuficiente` | `break` | Interacción principal |
| 2 | `Traslado entre Actas del mismo Titulo` | `break` | Interacción principal |
| 3 | `Otra actuación` | `break` | Interacción principal |
| 4 | `Autorización del cambio` | `opt` | Interacción principal |
| 5 | `Autorización insuficiente` | `break` | `Autorización del cambio` |
| 6 | `Tratamiento de antecedentes` | `opt` | Interacción principal |
| 7 | `Evaluación individual de antecedentes` | `loop` | `Tratamiento de antecedentes` |
| 8 | `Validez del antecedente` | `alt` | `Evaluación individual de antecedentes` |
| 9 | `Aplicabilidad del antecedente` | `alt` | `Validez del antecedente / [antecedente válido]` |
| 10 | `Acreditación requerida` | `opt` | `Aplicabilidad del antecedente / [antecedente aplicable]` |
| 11 | `Continuidad tras acreditación` | `alt` | `Aplicabilidad del antecedente / [antecedente aplicable]` |
| 12 | `Necesidad de reconocimiento` | `alt` | `Continuidad tras acreditación / [puede continuar evaluación del antecedente]` |
| 13 | `Resultado del reconocimiento` | `alt` | `Necesidad de reconocimiento / [requiere reconocimiento]` |
| 14 | `Participación en Acta` | `opt` | Interacción principal |
| 15 | `Tratamiento documental` | `opt` | Interacción principal |
| 16 | `Consecuencias económicas` | `opt` | Interacción principal |
| 17 | `Condiciones necesarias no satisfechas` | `break` | Interacción principal |
| 18 | `Situación académica del nuevo contexto` | `opt` | Interacción principal |
| 19 | `Incoherencia global` | `break` | Interacción principal |
| 20 | `Resultado de trazabilidad` | `alt` | Interacción principal |

Los identificadores numéricos de esta tabla son únicamente documentales y no formarán parte de los nombres visibles en Visual Paradigm 17.

### 8.26. Conteo de operadores

La estructura planificada contiene:

* `break`: **6**;
* `opt`: **7**;
* `loop`: **1**;
* `alt`: **6**.

Total:

**20 Combined Fragments.**

### 8.27. Conteo de Interaction Operands y guardas

La estructura planificada contiene:

* 6 operandos de los 6 `break`;
* 7 operandos de los 7 `opt`;
* 1 operando del `loop`;
* 12 operandos de los 6 `alt`.

Total previsto:

**26 Interaction Operands.**

Cada operando tendrá una guarda funcional explícita.

La guía de construcción de §11 deberá mantener exactamente el mismo inventario y comprobar mediante XMI los conteos materiales alcanzados.

### 8.28. Terminaciones no realizadas y conservación de causa

Existirán terminaciones no realizadas materialmente diferenciadas para:

* contexto insuficiente;
* traslado entre Actas del mismo Titulo;
* otra actuación;
* autorización insuficiente;
* condiciones necesarias no satisfechas;
* incoherencia global;
* trazabilidad insuficiente.

Las seis primeras utilizan `break`; la última se encuentra en el operando terminal negativo del `alt — Resultado de trazabilidad`.

Todas utilizan el mismo tipo funcional M24/R24, pero la guarda y el Combined Fragment conservan la causa.

No se fusionarán en un único fragmento genérico:

`Cambio no realizado`.

### 8.29. Validación de §8

La planificación de alternativas y excepciones se considera suficientemente estabilizada cuando se mantiene que:

1. solo existen dos Resultados finales;
2. las causas globalmente terminales quedan diferenciadas;
3. las causas locales del antecedente no terminan automáticamente el cambio;
4. acreditación y reconocimiento permanecen separados;
5. el loop trata antecedentes individualmente;
6. documentación y economía son condicionadas;
7. situación académica ocurre solo después de consolidar;
8. coherencia global se comprueba después de los tratamientos posteriores que correspondan;
9. trazabilidad constituye la última colaboración antes del Resultado terminal;
10. no existe concurrencia artificial;
11. no existe `Resultado indeterminado`;
12. y los Combined Fragments no reproducen mecánicamente DA-006.

Por tanto:

**§8 — Alternativas y excepciones = planificada.**

---

## 9. Decisiones de modelado

### 9.1. Nivel conceptual

DS-007 permanecerá como Sequence Diagram:

**conceptual o de análisis**.

Las lifelines representan responsabilidades temporales, no componentes técnicos ni clases futuras.

Los mensajes expresan colaboración funcional y no métodos de implementación.

### 9.2. Responsabilidad coordinadora

`Cambio de titulación` constituye el eje temporal de la interacción.

Podrá utilizar self-messages para expresar decisiones o actuaciones conceptuales internas cuyo orden resulte importante, sin que ello implique que exista una clase o servicio futuro con dicho nombre.

### 9.3. Actor `Gestor`

`Gestor` aparecerá como participante contextual de la Interaction y conservará trazabilidad hacia el Actor UML canónico.

Su participación se limitará esencialmente a:

* M01;
* R23;
* las distintas instancias de R24.

No asumirá responsabilidades internas de autorización, acreditación, reconocimiento, documentación, economía, situación académica ni trazabilidad.

### 9.4. Ausencia de lifeline `Alumno`

El Alumno continúa siendo sujeto funcional afectado.

No existe una interacción externa universalmente necesaria del Alumno dentro de CU-007 que justifique incorporarlo como lifeline.

Los datos o hechos relativos al Alumno se expresarán en el significado de los mensajes.

### 9.5. Acreditación y gestión documental separadas

`Acreditación de requisitos` y `Gestión documental` se mantienen como lifelines diferentes porque:

* la acreditación produce o comprueba un Resultado funcional respecto de un requisito, hecho o antecedente concreto;
* la gestión documental trata Documentos o evidencia adicional exigible al cambio;
* ambas pueden utilizar Documentos;
* pero compartir información no convierte ambas responsabilidades en equivalentes.

No se fusionarán inicialmente.

### 9.6. Acreditación y reconocimiento separados

`Acreditación de requisitos` y `Reconocimiento de antecedentes` permanecerán diferenciados temporal y visualmente.

La secuencia deberá preservar:

`acreditar`

≠

`reconocer`.

Un antecedente acreditado no queda reconocido automáticamente y un reconocimiento no recrea la evidencia ni el hecho histórico.

### 9.7. Entidades del dominio no convertidas en lifelines

No se crearán lifelines para:

* Titulo;
* Acta;
* `AlumnoActa`;
* Practica;
* Documento;
* Fecha;
* Normativa;
* Resultado;
* antecedente;
* Pago;
* `ObligacionEconomica`.

Estos elementos forman parte del contexto, información o resultado de las responsabilidades representadas.

### 9.8. Self-messages

Los self-messages de `Cambio de titulación` se utilizarán cuando el orden de una actuación interna sea relevante para comprender la interacción.

No deberán añadirse self-messages por cada comprobación textual.

La planificación actual utiliza self-messages para M02, M03, M05–M08, M11–M15, M18–M19, M21, M23 y M24.

La materialización deberá confirmar que cada uno aporta significado temporal suficiente.

### 9.9. Replies conceptuales

Se utilizarán replies únicamente cuando una responsabilidad especializada devuelve un Resultado temporalmente significativo o cuando la responsabilidad coordinadora devuelve el Resultado final al Gestor.

Se prevén:

* R04;
* R09;
* R10;
* R16;
* R17;
* R20;
* R22;
* R22N;
* R23;
* R24.

No se añadirán replies por simetría.

### 9.10. `break` como terminación de la Interaction

Un `break` indica que, cuando se cumple su guarda, la interacción propia de DS-007 termina y no continúa por el recorrido satisfactorio posterior.

No equivale a:

* `Activity Final`;
* excepción de lenguaje;
* rollback;
* cancelación técnica;
* ni error de infraestructura.

### 9.11. Causas locales de antecedentes

Las ramas:

* antecedente no válido;
* antecedente no aplicable;
* acreditación insuficiente;
* reconocimiento no favorable

no usarán `break` global.

Su efecto se limita al antecedente concreto.

La viabilidad global se sintetiza posteriormente mediante M18.

### 9.12. Resultado documental

La planificación no introduce una terminación automática inmediatamente después de R16.

El Resultado documental podrá contribuir a que M18 determine que una condición necesaria no se encuentra satisfecha.

Esta decisión conserva la diferencia entre:

**Resultado documental**

y:

**Resultado global del cambio**.

### 9.13. Consecuencias económicas

El tratamiento económico utiliza `opt` y reply conceptual.

No se modelará:

* Pago obligatorio por defecto;
* creación automática de ObligacionEconomica;
* contabilización;
* transacción;
* ni persistencia.

### 9.14. Situación académica posterior

`Situación académica` solo interviene después de M19.

Su Resultado no determina por sí mismo el Resultado realizado/no realizado.

La función temporal es aportar, cuando corresponda, la situación del nuevo contexto antes de comprobar coherencia global.

### 9.15. Coherencia global posterior a consolidación

M21 se mantiene después de:

* consolidación;
* y situación académica cuando corresponda.

La incoherencia global sí constituye una causa terminal de no realización correcta del objetivo representado y se expresa mediante `break`.

Esto no implica deshacer técnicamente la consolidación mediante rollback.

### 9.16. Trazabilidad como colaboración final

`Trazabilidad` interviene después de una coherencia global suficiente.

M22 solicita conservar trazabilidad e histórico funcional.

La respuesta se modela mediante:

`alt — Resultado de trazabilidad`

porque existe una diferencia funcional real entre:

* trazabilidad suficiente;
* trazabilidad insuficiente.

R22 y R22N constituyen respuestas conceptuales distintas.

### 9.17. Resultado final

Solo existirán:

* `Cambio de titulación realizado`;
* `Cambio de titulación no realizado`.

No se introducirá:

`Cambio de titulación indeterminado`.

R23 y R24 son replies actor–Sistema ordinarios y no implican `Comunicación` ni `Notificacion` independientes.

### 9.18. Activaciones

La construcción podrá utilizar:

* una activación conceptual principal sobre `Cambio de titulación`, desde M01 hasta R23 o R24;
* activaciones breves en las responsabilidades especializadas entre solicitud y reply.

`Gestor` no necesita una activación prolongada.

Las activaciones no representan:

* thread;
* método;
* transacción;
* bloqueo;
* sesión;
* ni duración física.

### 9.19. Cobertura horizontal de Combined Fragments

Como criterio visual inicial, los Combined Fragments podrán extenderse horizontalmente sobre todas las lifelines cuando ello facilite:

* lectura;
* alineación;
* estabilidad visual;
* y comparación de regiones.

La cobertura gráfica no implica participación funcional de todas las lifelines.

La participación real se determina mediante mensajes, replies, guardas y Documentation.

### 9.20. Ausencia de concurrencia

No existe una fuente funcional que exija ejecución concurrente.

Por tanto, no se utilizará `par`.

La secuencia expresa orden lógico de colaboración y no planificación técnica.

### 9.21. Nota UML funcional

Se considera justificada una Note UML breve asociada a la responsabilidad coordinadora.

**Nombre o encabezado funcional recomendado:**

`Conservación del contexto académico`

**Texto exacto previsto:**

`El cambio de titulación conserva íntegramente el contexto académico anterior. Los antecedentes previos solo producen efectos en el nuevo contexto cuando resultan válidos, aplicables, acreditados y reconocidos cuando corresponda. El Resultado realizado exige además condiciones necesarias satisfechas, coherencia global y trazabilidad funcional suficiente.`

La Note no constituye:

* regla nueva;
* requisito nuevo;
* condición adicional;
* ni fuente funcional independiente.

### 9.22. Nombres visibles

Los identificadores auxiliares:

* Pxx;
* Mxx;
* Rxx;
* CFxx

no formarán parte de los nombres visibles en Visual Paradigm.

Se utilizarán únicamente en el Markdown para construcción, revisión y contraste.

### 9.23. Correspondencia con DA-006

La correspondencia entre DA-006 y DS-007 será semántica.

No se aplicará:

`Action → mensaje`

ni:

`Decision Node → Combined Fragment`.

Especialmente, los Merge Nodes de DA-006 no requieren mensajes o fragments equivalentes y los replies propios de DS-007 no requieren Actions adicionales en DA-006.

### 9.24. Cierre de decisiones canónicas

La definición canónica confirma que:

* las nueve lifelines son suficientes;
* los 20 Combined Fragments están justificados;
* los 26 operandos poseen función real;
* M24/R24 pueden repetirse en varias terminaciones;
* R22N queda incorporado para representar trazabilidad insuficiente;
* la Note funcional es informativa y no normativa;
* no existe concurrencia;
* y no se han introducido decisiones técnicas.

Por tanto:

**§9 — Decisiones de modelado = estabilizadas como definición canónica.**

---

## 10. Planificación estructural del Sequence Diagram

### 10.1. Objetivo de la planificación

La planificación canónica fija el orden lógico, anidamiento y relaciones estructurales que cualquier materialización deberá conservar.

El procedimiento progresivo de construcción, los checkpoints XMI y las comprobaciones operativas se mantienen en `DS-007-Implementacion-Visual-Paradigm.md`. La planificación de este apartado no prescribe operaciones de herramienta.

### 10.2. Orden horizontal de lifelines

Se mantiene inicialmente:

`Gestor`

→ `Cambio de titulación`

→ `Autorización`

→ `Acreditación de requisitos`

→ `Reconocimiento de antecedentes`

→ `Gestión documental`

→ `Gestión económica`

→ `Situación académica`

→ `Trazabilidad`.

Esta disposición expresa legibilidad, no dependencia arquitectónica.

### 10.3. Eje vertical resumido

La lectura vertical prevista será:

`M01 Solicitud`

↓
`M02 Contexto`

↓
terminaciones iniciales

↓
`M03 Condiciones del nuevo Titulo`

↓
autorización cuando corresponda

↓
`M05 Antecedentes`

↓
loop individual

↓
`M12 Condiciones satisfechas y pendientes`

↓
`M13 Nuevo contexto`

↓
participación cuando corresponda

↓
`M15 Fechas`

↓
documentación

↓
economía

↓
`M18 Condiciones necesarias`

↓
terminación si no se satisfacen

↓
`M19 Consolidación`

↓
situación académica cuando corresponda

↓
`M21 Coherencia global`

↓
terminación si no es coherente

↓
`M22 Trazabilidad`

↓
`alt Resultado de trazabilidad`

↓
R23 o R24 al Gestor.

### 10.4. Jerarquía estructural definitiva prevista

La jerarquía deberá ser:

Interacción principal
→ `Contexto insuficiente`

Interacción principal
→ `Traslado entre Actas del mismo Titulo`

Interacción principal
→ `Otra actuación`

Interacción principal
→ `Autorización del cambio`
→ `[requiere autorización]`
→ `Autorización insuficiente`

Interacción principal
→ `Tratamiento de antecedentes`
→ `[existen antecedentes]`
→ `Evaluación individual de antecedentes`
→ `[quedan antecedentes por evaluar]`
→ `Validez del antecedente`
→ `[antecedente válido]`
→ `Aplicabilidad del antecedente`
→ `[antecedente aplicable]`
→ `Acreditación requerida`
→ `[requiere acreditación]`

y, como hermano posterior de `Acreditación requerida` dentro de `[antecedente aplicable]`:

`Continuidad tras acreditación`
→ `[puede continuar evaluación del antecedente]`
→ `Necesidad de reconocimiento`
→ `[requiere reconocimiento]`
→ `Resultado del reconocimiento`

Interacción principal
→ `Participación en Acta`

Interacción principal
→ `Tratamiento documental`

Interacción principal
→ `Consecuencias económicas`

Interacción principal
→ `Condiciones necesarias no satisfechas`

Interacción principal
→ `Situación académica del nuevo contexto`

Interacción principal
→ `Incoherencia global`

Interacción principal
→ `Resultado de trazabilidad`.

### 10.5. Fragmentos hijos directos de la Interaction

Deberán ser hijos directos de la interacción principal exactamente estos doce Combined Fragments:

1. `Contexto insuficiente`;
2. `Traslado entre Actas del mismo Titulo`;
3. `Otra actuación`;
4. `Autorización del cambio`;
5. `Tratamiento de antecedentes`;
6. `Participación en Acta`;
7. `Tratamiento documental`;
8. `Consecuencias económicas`;
9. `Condiciones necesarias no satisfechas`;
10. `Situación académica del nuevo contexto`;
11. `Incoherencia global`;
12. `Resultado de trazabilidad`.

Los otros ocho Combined Fragments estarán anidados.

### 10.6. Anidamientos obligatorios

Deberá comprobarse especialmente:

**Autorización**

`Autorización del cambio`
→ `Autorización insuficiente`.

**Antecedentes**

`Tratamiento de antecedentes`
→ `Evaluación individual de antecedentes`
→ `Validez del antecedente`
→ `[antecedente válido]`
→ `Aplicabilidad del antecedente`
→ `[antecedente aplicable]`
→ `Acreditación requerida`

y:

`Aplicabilidad del antecedente / [antecedente aplicable]`
→ `Continuidad tras acreditación`
→ `[puede continuar evaluación del antecedente]`
→ `Necesidad de reconocimiento`
→ `[requiere reconocimiento]`
→ `Resultado del reconocimiento`.

No deberá existir ningún fragmento de antecedentes fuera de `Tratamiento de antecedentes`.

### 10.7. Criterios canónicos para la reconstrucción

La reconstrucción deberá conservar las nueve lifelines, su orden de lectura cuando resulte significativo para la legibilidad, los veinte Combined Fragments y sus anidamientos, operandos, guardas, mensajes, replies, activaciones conceptuales cuando procedan, Note UML y `Documentation` canónica.

El orden material de creación, los bloques de trabajo, checkpoints XMI, disposición gráfica y comprobaciones inmediatas se conservan en `DS-007-Implementacion-Visual-Paradigm.md` y se gobiernan por `NOM-004`.

La guía específica puede repetir de forma controlada estos datos para permitir una construcción autocontenida, sin adquirir autoridad semántica independiente.

---

### 10.9. Primer checkpoint XMI

El primer XMI deberá exportarse:

**después de construir las nueve lifelines y los veinte Combined Fragments, pero antes de introducir los mensajes funcionales.**

La revisión deberá comprobar:

1. 9 lifelines;
2. 20 Combined Fragments;
3. 26 Interaction Operands;
4. 26 guardas;
5. 6 `break`;
6. 7 `opt`;
7. 1 `loop`;
8. 6 `alt`;
9. 12 fragments hijos directos de la Interaction;
10. 8 fragments anidados;
11. operadores correctos;
12. nombres funcionales correctos;
13. Documentation de lifelines, fragments y operandos;
14. ausencia de CFxx en nombres visibles;
15. ausencia de mensajes funcionales prematuros;
16. ausencia de participantes técnicos;
17. y pertenencia del actor contextual `Gestor` al Sequence Diagram correspondiente.

### 10.10. Checkpoint específico de antecedentes

La revisión XMI deberá comprobar que:

* `Evaluación individual de antecedentes` pertenece a `Tratamiento de antecedentes`;
* `Validez del antecedente` pertenece al loop;
* `Aplicabilidad del antecedente` pertenece al operando `[antecedente válido]`;
* `Acreditación requerida` pertenece a `[antecedente aplicable]`;
* `Continuidad tras acreditación` es hermano posterior de `Acreditación requerida` dentro del mismo operando `[antecedente aplicable]`;
* `Necesidad de reconocimiento` pertenece a `[puede continuar evaluación del antecedente]`;
* `Resultado del reconocimiento` pertenece exclusivamente a `[requiere reconocimiento]`;
* y no existe anidamiento accidental de ningún fragmento posterior al bloque de antecedentes.

### 10.11. Checkpoint específico de terminaciones

Deberá verificarse que cada `break` global contiene su propia instancia de M24/R24 cuando se introduzcan los mensajes.

Las causas previstas son:

* contexto insuficiente;
* traslado entre Actas del mismo Titulo;
* otra actuación;
* autorización insuficiente;
* condiciones necesarias no satisfechas;
* incoherencia global.

La trazabilidad insuficiente se tratará en el operando negativo de `Resultado de trazabilidad`.

No deberá existir una instancia terminal M24/R24 fuera de:

* uno de esos seis `break`;
* o el operando `[trazabilidad insuficiente]`.

### 10.12. Orden temporal final obligatorio

El XMI final deberá permitir confirmar:

`M18`

antes de:

`Condiciones necesarias no satisfechas`

antes de:

`M19`

antes de:

`M20/R20` cuando corresponda

antes de:

`M21`

antes de:

`Incoherencia global`

antes de:

`M22`

antes de:

`R22 o R22N`

antes de:

`M23/R23` o `M24/R24`.

La secuencia:

**condiciones necesarias → consolidación → situación académica cuando corresponda → coherencia global → trazabilidad → Resultado**

constituye una decisión funcional esencial.

### 10.13. Criterio visual

La representación será necesariamente alta y deberá priorizar:

* recorrido principal identificable;
* separación suficiente de Combined Fragments;
* guardas legibles;
* profundidad de anidamiento comprensible;
* espacio suficiente dentro del loop;
* claridad entre acreditación y reconocimiento;
* separación entre documentación y economía;
* y diferenciación inequívoca de Resultados terminales.

La altura por sí sola no justifica dividir DS-007 en varios diagramas mientras la interacción completa continúe siendo comprensible.

### 10.14. Estado al finalizar la planificación

Después de desarrollar §§8–10 quedan estabilizados documentalmente:

* inventario de participantes;
* inventario funcional de mensajes y replies;
* frontera acreditación/documentación;
* Combined Fragments;
* operadores;
* operandos;
* guardas;
* anidamientos;
* terminaciones;
* loop de antecedentes;
* orden final;
* activaciones previstas;
* Note UML;
* y checkpoints XMI.

Por tanto, la planificación estructural previa a la materialización quedó completada.

La construcción material se realizó posteriormente y se encuentra consolidada. El procedimiento reproducible, sus bloques y checkpoints se conservan en la guía específica de implementación.

---

## 11. Implementación en Visual Paradigm 17

La construcción material de este Sequence Diagram se mantiene en la capa de implementación:

`DS-007-Implementacion-Visual-Paradigm.md` (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-secuencia/DS-007-Implementacion-Visual-Paradigm.md`)

`DS-007` conserva la definición canónica de participantes, mensajes, replies, Combined Fragments, guardas, responsabilidades, orden lógico, trazabilidad y `Documentation` que corresponda. La guía enlazada y `NOM-004` conservan el procedimiento concreto de materialización, revisión visual, contraste XMI y exportaciones.

El modelo editable, las imágenes y el XMI son materializaciones y evidencias de contraste; no constituyen fuentes canónicas independientes.

## 12. Estado de la materialización

La representación de `DS-007 — Cambiar de titulación` se encuentra construida y estabilizada en Visual Paradigm 17.

Durante su consolidación se completaron checkpoints estructurales y finales mediante XMI, revisión visual y contraste del inventario material. Esos resultados se conservan como evidencia histórica de que la materialización corresponde a la definición canónica.

Los inventarios materiales detallados, el orden de construcción, activaciones, notas, disposición y checkpoints pertenecen a `DS-007-Implementacion-Visual-Paradigm.md`.

La representación editable, el XMI y las exportaciones no constituyen fuentes funcionales o UML independientes.

---

## 13. Correspondencia con el modelo

### 13.1. Criterio general

La materialización en Visual Paradigm 17 y su XMI deberán conservar el significado y la estructura UML definidos por la fuente canónica.

El XMI se utiliza como mecanismo de contraste material y no como fuente funcional independiente.

### 13.2. Correspondencia funcional principal

La representación conserva el objetivo de:

`CU-007 — Cambiar de titulación`

y el proceso principal:

`PRC-009 — Gestionar un cambio de titulación`.

Se mantiene además la correspondencia semántica con:

`DA-006 — Cambiar de titulación`.

No existe correspondencia mecánica:

* Action → mensaje;
* Decision Node → Combined Fragment;
* partición → lifeline;
* Control Flow → mensaje;
* ni reply → Action.

### 13.3. Correspondencia material confirmada

El contraste material confirma:

* mismo actor contextual `Gestor`;
* responsabilidad coordinadora `Cambio de titulación`;
* responsabilidades especializadas separadas;
* tratamiento iterativo de antecedentes;
* diferenciación de validez, aplicabilidad, acreditación y reconocimiento;
* conservación del contexto académico anterior;
* nuevo contexto diferenciado;
* participación en Acta solo cuando corresponde;
* Fechas funcionales propias;
* documentación y economía condicionadas;
* comprobación agregada de condiciones necesarias;
* consolidación antes de situación académica;
* coherencia global después de consolidación;
* trazabilidad después de coherencia;
* y determinación final de uno de los dos Resultados permitidos.

### 13.4. Estado de correspondencia

No se identifica actualmente discrepancia conocida que obligue a:

* reabrir la estructura de Combined Fragments;
* modificar participantes;
* modificar mensajes o replies;
* introducir nuevos Resultados;
* introducir concurrencia;
* crear una lifeline técnica;
* ni modificar DA-006 o CU-007 antes de la revisión formal.

Por tanto:

**Materialización Visual Paradigm/XMI frente a la fuente canónica = correspondencia satisfactoria para iniciar §14.**

---

## 14. Criterios de validación

### 14.1. Identificación, alcance y fuentes — criterios 1–20

1. el documento se identifica como `DS-007 — Cambiar de titulación`;
2. el identificador documental es `DS-007`;
3. el estado permanece `Versión 0.1 — En elaboración` durante la revisión formal;
4. el diagrama se mantiene a nivel conceptual o de análisis;
5. `CU-007 — Cambiar de titulación` constituye la fuente funcional principal;
6. `PRC-009 — Gestionar un cambio de titulación` constituye el proceso principal;
7. `DA-006 — Cambiar de titulación` constituye la fuente gráfica complementaria;
8. la correspondencia con DA-006 es semántica y no mecánica;
9. el objetivo consiste en cambiar el contexto académico hacia un Titulo diferente;
10. el cambio conserva íntegramente el contexto académico anterior;
11. el diagrama no representa un traslado entre Actas del mismo Titulo como cambio de titulación;
12. el diagrama no reproduce íntegramente los procesos especializados;
13. el diagrama no introduce detalles de implementación;
14. el diagrama no introduce controladores, repositorios, endpoints ni tablas;
15. el diagrama mantiene únicamente dos Resultados funcionales finales;
16. no existe Resultado `Cambio de titulación indeterminado`;
17. el Resultado ordinario se devuelve directamente al Gestor;
18. no se introduce `Comunicación` o `Notificacion` únicamente para devolver el Resultado;
19. el XMI se utiliza como contraste estructural y no como fuente funcional;
20. y la documentación mantiene coherencia general con `DS-000`, `NOM-001` y `NOM-002`.

### 14.2. Participantes — criterios 21–40

21. existen exactamente nueve lifelines funcionales;
22. `Gestor` constituye el actor contextual;
23. `Gestor` inicia la interacción;
24. `Gestor` recibe el Resultado terminal;
25. `Cambio de titulación` constituye la responsabilidad coordinadora;
26. `Autorización` constituye una responsabilidad diferenciada;
27. `Acreditación de requisitos` constituye una responsabilidad diferenciada;
28. `Reconocimiento de antecedentes` constituye una responsabilidad diferenciada;
29. `Gestión documental` constituye una responsabilidad diferenciada;
30. `Gestión económica` constituye una responsabilidad diferenciada;
31. `Situación académica` constituye una responsabilidad diferenciada;
32. `Trazabilidad` constituye una responsabilidad diferenciada;
33. `Alumno` no se convierte automáticamente en lifeline;
34. `Titulo` no se convierte automáticamente en lifeline;
35. `Acta` no se convierte automáticamente en lifeline;
36. `AlumnoActa` no se convierte automáticamente en lifeline;
37. Documento, Fecha, Normativa, Resultado, Pago y `ObligacionEconomica` no se convierten automáticamente en lifelines;
38. `Auditoria` no se convierte en lifeline por equivalencia con Trazabilidad;
39. no existe una lifeline técnica genérica `Sistema`;
40. y no se han introducido participantes accidentales.

### 14.3. Estructura UML — criterios 41–60

41. existen exactamente 20 Combined Fragments;
42. existen exactamente 26 Interaction Operands;
43. existen exactamente 26 guardas;
44. existen exactamente 6 operadores `break`;
45. existen exactamente 7 operadores `opt`;
46. existe exactamente 1 operador `loop`;
47. existen exactamente 6 operadores `alt`;
48. no existe operador `par`;
49. no existen operadores `critical`, `neg`, `assert`, `strict` o `seq` accidentales;
50. existen exactamente 12 Combined Fragments hijos directos de la Interaction;
51. existen exactamente 8 Combined Fragments anidados;
52. `Autorización insuficiente` se encuentra dentro de `Autorización del cambio`;
53. todo el árbol de antecedentes se encuentra dentro de `Tratamiento de antecedentes`;
54. `Evaluación individual de antecedentes` se encuentra dentro de `Tratamiento de antecedentes`;
55. `Validez del antecedente` se encuentra dentro del loop;
56. `Aplicabilidad del antecedente` se encuentra dentro de `[antecedente válido]`;
57. `Acreditación requerida` se encuentra dentro de `[antecedente aplicable]`;
58. `Continuidad tras acreditación` es hermano posterior de `Acreditación requerida` dentro de `[antecedente aplicable]`;
59. `Necesidad de reconocimiento` se encuentra dentro de `[puede continuar evaluación del antecedente]`;
60. y `Resultado del reconocimiento` se encuentra exclusivamente dentro de `[requiere reconocimiento]`.

### 14.4. Inicio, clasificación y autorización — criterios 61–80

61. M01 inicia la interacción desde Gestor;
62. M01 se dirige a `Cambio de titulación`;
63. M02 determina el contexto funcional del cambio;
64. `Contexto insuficiente` termina la interacción mediante M24/R24;
65. `Traslado entre Actas del mismo Titulo` termina la interacción propia de CU-007 mediante M24/R24;
66. `Otra actuación` termina la interacción propia de CU-007 mediante M24/R24;
67. esas terminaciones no califican automáticamente la actuación alternativa como error;
68. M03 determina las condiciones aplicables al nuevo Titulo;
69. M03 distingue condiciones de acceso/cambio de condiciones posteriores de obtención;
70. M03 considera Prerrequisitos, Normativa y momento funcional cuando corresponda;
71. `Autorización del cambio` se ejecuta solo cuando `[requiere autorización]`;
72. M04 solicita comprobación de autorización;
73. M04 se dirige de `Cambio de titulación` a `Autorización`;
74. R04 devuelve el Resultado de autorización;
75. R04 vuelve a `Cambio de titulación`;
76. `Autorización insuficiente` se evalúa después de R04;
77. `[autorización insuficiente]` termina mediante M24/R24;
78. autorización y cumplimiento académico permanecen diferenciados;
79. una autorización suficiente permite continuar hacia antecedentes;
80. y la estructura no reproduce internamente Roles, Permisos o mecanismos técnicos de seguridad.

### 14.5. Tratamiento de antecedentes — criterios 81–100

81. M05 identifica antecedentes potencialmente relevantes;
82. M05 se encuentra fuera de `Tratamiento de antecedentes`;
83. la ausencia de antecedentes constituye un recorrido ordinario válido;
84. `Tratamiento de antecedentes` se activa únicamente con `[existen antecedentes]`;
85. el loop utiliza `[quedan antecedentes por evaluar]`;
86. M06 selecciona un antecedente pendiente;
87. M07 evalúa su validez;
88. validez y aplicabilidad permanecen diferenciadas;
89. M08 solo se ejecuta en `[antecedente válido]`;
90. `[antecedente no válido]` no provoca terminación global;
91. `Aplicabilidad del antecedente` distingue aplicable y no aplicable;
92. `[antecedente no aplicable]` no provoca terminación global;
93. M09/R09 solo existen dentro de `[requiere acreditación]`;
94. acreditación y mera información declarada permanecen diferenciadas;
95. `Continuidad tras acreditación` distingue si puede continuar la evaluación del antecedente;
96. `[no puede continuar evaluación del antecedente]` no provoca terminación global;
97. M10/R10 solo existen dentro de `[requiere reconocimiento]`;
98. reconocimiento y acreditación permanecen diferenciados;
99. M11 existe en los dos recorridos que permiten determinar efecto utilizable;
100. y M12 queda fuera del `opt — Tratamiento de antecedentes`.

### 14.6. Conservación y tratamientos condicionados — criterios 101–120

101. M12 determina condiciones satisfechas y pendientes;
102. una condición pendiente no implica automáticamente imposibilidad del cambio;
103. M13 determina el nuevo contexto conservando el anterior;
104. M13 no modifica retroactivamente hechos históricos;
105. `Participación en Acta` es opcional;
106. M14 solo se ejecuta cuando `[requiere participación en Acta]`;
107. M14 no reutiliza una participación histórica para representar una nueva;
108. M15 determina Fechas funcionales propias del cambio;
109. las Fechas funcionales permanecen diferenciadas de timestamps técnicos;
110. `Tratamiento documental` es opcional;
111. M16/R16 solo existen cuando `[requiere tratamiento documental adicional]`;
112. un Resultado documental insuficiente no crea terminación automática inmediata;
113. Documento o evidencia no equivalen automáticamente a cumplimiento;
114. `Consecuencias económicas` es opcional;
115. M17/R17 solo existen cuando `[existen consecuencias económicas]`;
116. una consecuencia económica no equivale automáticamente a Pago;
117. una consecuencia económica no equivale automáticamente a `ObligacionEconomica`;
118. documentación y economía permanecen responsabilidades diferenciadas;
119. los hechos económicos históricos no se reescriben;
120. y los tratamientos condicionados alimentan la comprobación agregada posterior sin determinar por sí solos el Resultado final.

### 14.7. Consolidación, situación, coherencia y trazabilidad — criterios 121–140

121. M18 comprueba las condiciones necesarias para efectuar el cambio;
122. `[condiciones necesarias no satisfechas]` activa una terminación M24/R24;
123. M19 solo se alcanza cuando puede continuarse después de M18;
124. M19 consolida el cambio de titulación;
125. la consolidación precede siempre a la situación académica;
126. `Situación académica del nuevo contexto` es opcional;
127. M20/R20 solo existen cuando `[debe determinarse situación académica]`;
128. el Resultado de situación académica no determina por sí mismo el Resultado realizado/no realizado;
129. M21 se ejecuta después de consolidación y situación académica cuando corresponda;
130. M21 comprueba coherencia global;
131. `[nuevo contexto no coherente]` activa una terminación M24/R24;
132. la incoherencia global no implica rollback técnico;
133. M22 solo se alcanza después de una coherencia global suficiente;
134. M22 solicita conservación de trazabilidad e histórico funcional;
135. `Resultado de trazabilidad` distingue `[trazabilidad suficiente]` y `[trazabilidad insuficiente]`;
136. R22 expresa `Trazabilidad conservada`;
137. R22N expresa `Trazabilidad insuficiente`;
138. R22 conduce al cierre realizado M23/R23;
139. R22N conduce al cierre no realizado M24/R24;
140. y el orden final se mantiene como condiciones necesarias → consolidación → situación académica cuando corresponda → coherencia global → trazabilidad → Resultado.

### 14.8. Inventario material, terminaciones y presentación — criterios 141–160

141. existen exactamente 47 mensajes materiales;
142. existen siete instancias materiales de M24/R24;
143. existe un único M23/R23;
144. cada una de las seis terminaciones `break` contiene su propia instancia M24/R24;
145. la séptima terminación M24/R24 pertenece a `[trazabilidad insuficiente]`;
146. ninguna instancia terminal negativa queda accidentalmente en la interacción principal;
147. todas las terminaciones negativas utilizan el mismo Resultado funcional `Cambio de titulación no realizado`;
148. las causas negativas permanecen distinguibles mediante fragmento, guarda, posición y contexto;
149. `Cambio de titulación realizado` existe como único Resultado positivo;
150. no existe Resultado indeterminado;
151. las activaciones especializadas son breves y coherentes con solicitud–reply;
152. `Cambio de titulación` mantiene una activación conceptual principal;
153. Gestor no mantiene una activación prolongada innecesaria;
154. las activaciones no representan thread, método, transacción, bloqueo o sesión;
155. la Note UML conserva exactamente el contenido funcional previsto;
156. la Note UML queda asociada materialmente a `Cambio de titulación`;
157. la Note no queda condicionada por un Combined Fragment concreto;
158. la legibilidad global permite seguir el eje temporal completo;
159. la materialización Visual Paradigm/XMI mantiene correspondencia material con la fuente canónica;
160. y no se identifica una desviación material que obligue a reabrir la construcción antes de aplicar la revisión formal.

### 14.9. Método de aplicación

Los 160 criterios anteriores constituyen la lista de control específica de:

`DS-007 — Cambiar de titulación`.

La revisión formal se realizará en cuatro bloques amplios:

1. criterios 1–40;
2. criterios 41–80;
3. criterios 81–120;
4. criterios 121–160.

Cada bloque combinará:

* revisión documental;
* contraste con el Sequence Diagram vigente;
* contraste con XMI cuando exista dimensión estructural;
* y contraste con las fuentes funcionales, de dominio, normativas y arquitectónicas vigentes cuando corresponda.

No se modificará Visual Paradigm por diferencias meramente gráficas que no alteren semántica, estructura UML, legibilidad o trazabilidad.

### 14.10. Aplicación formal — criterios 1–40

Se ha completado la revisión formal del primer bloque:

**criterios 1–40.**

La revisión se ha realizado mediante contraste conjunto de:

* `DS-007 — Cambiar de titulación`;
* la representación final vigente en Visual Paradigm 17;
* el XMI final exportado;
* `DS-000 — Marco de diagramas de secuencia`;
* `NOM-001`;
* `NOM-002`;
* `CU-007 — Cambiar de titulación`;
* `PRC-009 — Gestionar un cambio de titulación`;
* `DA-006 — Cambiar de titulación`;
* y las fuentes funcionales, de dominio y arquitectónicas relacionadas cuando el criterio lo requería.

El resultado obtenido es:

**criterios 1–20 = 20/20 satisfechos.**

**criterios 21–40 = 20/20 satisfechos.**

Por tanto:

**criterios 1–40 = 40/40 satisfechos.**

No se identifica en este bloque:

* corrección funcional pendiente;
* desviación de nivel de representación;
* participante no justificado;
* lifeline técnica accidental;
* duplicación conceptual de actor;
* Resultado funcional adicional;
* uso del XMI como fuente funcional;
* contradicción conocida con `DS-000`, `NOM-001` o `NOM-002`;
* ni necesidad de reabrir Visual Paradigm 17.

La revisión confirma especialmente que `Gestor` permanece como actor contextual trazado hacia el Actor canónico, que las nueve lifelines responden a responsabilidades funcionales identificables y que entidades o conceptos como Alumno, Titulo, Acta, AlumnoActa, Documento, Fecha, Normativa, Resultado, Pago, ObligacionEconomica y Auditoria no se han convertido artificialmente en participantes.

**Bloque formal 1–40 = cerrado satisfactoriamente.**

---

### 14.11. Aplicación formal — criterios 41–80

Se ha completado la revisión formal del segundo bloque:

**criterios 41–80.**

La primera aplicación del bloque detectó una desviación exclusivamente estructural que afectaba a los criterios 50–52: `Autorización insuficiente` aparecía visualmente dentro de `Autorización del cambio`, pero el XMI anterior lo había materializado como hijo directo de la Interaction.

La corrección se ha realizado en Visual Paradigm 17 eliminando y recreando el fragmento dentro del operando correspondiente, y se ha exportado un nuevo XMI para su revalidación.

El nuevo XMI confirma ahora:

* 20 Combined Fragments totales;
* **12 Combined Fragments hijos directos de la Interaction**;
* **8 Combined Fragments anidados**;
* `Autorización insuficiente` materialmente dentro de `Autorización del cambio / [requiere autorización]`;
* 26 Interaction Operands;
* 26 guardas;
* 47 mensajes materiales;
* conservación de M04/R04;
* conservación de M24/R24 dentro de `[autorización insuficiente]`;
* y ausencia de alteraciones en el resto de la estructura previamente validada.

Por tanto, los tres criterios pendientes quedan revalidados satisfactoriamente:

**criterio 50 = satisfecho.**

**criterio 51 = satisfecho.**

**criterio 52 = satisfecho.**

El resultado definitivo del bloque es:

**criterios 41–60 = 20/20 satisfechos.**

**criterios 61–80 = 20/20 satisfechos.**

Por tanto:

**criterios 41–80 = 40/40 satisfechos.**

La incidencia queda cerrada sin corrección funcional, sin modificación de operadores, guardas o mensajes y sin necesidad de alterar el resto del diagrama.

**Bloque formal 41–80 = cerrado satisfactoriamente.**

---

### 14.12. Aplicación formal — criterios 81–120

Se ha completado la revisión formal del tercer bloque:

**criterios 81–120.**

La revisión se ha realizado mediante contraste conjunto de:

* `DS-007 — Cambiar de titulación`;
* la representación final vigente en Visual Paradigm 17;
* el nuevo XMI exportado después de la corrección estructural;
* los checkpoints XMI previos del tratamiento de antecedentes y de los tratamientos condicionados;
* `DS-000 — Marco de diagramas de secuencia`;
* `NOM-001`;
* `NOM-002`;
* `CU-007 — Cambiar de titulación`;
* `PRC-009 — Gestionar un cambio de titulación`;
* `PRC-005 — Gestionar reconocimiento de antecedentes`;
* `PRC-013 — Acreditar un requisito mediante evidencia`;
* `DA-006 — Cambiar de titulación`;
* y las fuentes funcionales, de dominio, normativas y arquitectónicas relacionadas cuando el criterio lo requería.

El contraste confirma en el tratamiento de antecedentes que:

* M05 permanece fuera de `Tratamiento de antecedentes`;
* la ausencia de antecedentes conserva un recorrido ordinario válido;
* el loop trata individualmente cada antecedente;
* validez y aplicabilidad permanecen diferenciadas;
* acreditación solo interviene cuando se requiere;
* acreditación y reconocimiento permanecen responsabilidades distintas;
* los recorridos desfavorables de un antecedente concreto no producen por sí solos terminación global;
* M10/R10 solo intervienen cuando se requiere reconocimiento;
* M11 permanece representado en los dos recorridos que permiten determinar un efecto utilizable;
* y M12 queda fuera del `opt — Tratamiento de antecedentes`.

El contraste confirma además que, después del tratamiento de antecedentes:

* M13 determina el nuevo contexto conservando íntegramente el anterior;
* no existe modificación retroactiva de hechos históricos;
* la participación en Acta permanece condicionada;
* M14 solo aparece cuando se requiere una participación en Acta;
* M15 conserva Fechas funcionales propias del cambio y no timestamps técnicos;
* el tratamiento documental permanece condicionado;
* M16/R16 no determina automáticamente el Resultado global;
* Documento o evidencia no equivalen automáticamente a cumplimiento;
* las consecuencias económicas permanecen condicionadas;
* M17/R17 no implican automáticamente Pago ni `ObligacionEconomica`;
* documentación y economía continúan siendo responsabilidades diferenciadas;
* y los tratamientos condicionados alimentan la comprobación agregada posterior sin sustituirla.

No se identifica en este bloque:

* terminación global indebida por un antecedente individual;
* confusión entre validez, aplicabilidad, acreditación y reconocimiento;
* recreación o modificación retroactiva de antecedentes;
* reutilización artificial de una participación histórica como nueva participación;
* equiparación entre evidencia y cumplimiento;
* equiparación entre consecuencia económica y Pago u `ObligacionEconomica`;
* ni desviación material derivada de la corrección realizada en `Autorización insuficiente`.

El resultado obtenido es:

**criterios 81–100 = 20/20 satisfechos.**

**criterios 101–120 = 20/20 satisfechos.**

Por tanto:

**criterios 81–120 = 40/40 satisfechos.**

**Bloque formal 81–120 = cerrado satisfactoriamente.**

---

### 14.13. Aplicación formal — criterios 121–160

Se ha completado la revisión formal del cuarto y último bloque:

**criterios 121–160.**

La revisión se ha realizado mediante contraste conjunto de:

* `DS-007 — Cambiar de titulación`;
* la representación final vigente en Visual Paradigm 17;
* el XMI corregido después de reubicar estructuralmente `Autorización insuficiente`;
* los checkpoints XMI anteriores;
* `DS-000 — Marco de diagramas de secuencia`;
* `NOM-001`;
* `NOM-002`;
* `CU-007 — Cambiar de titulación`;
* `PRC-009 — Gestionar un cambio de titulación`;
* `DA-006 — Cambiar de titulación`;
* y las fuentes funcionales, de dominio, normativas y arquitectónicas relacionadas cuando el criterio lo requería.

El contraste confirma para la consolidación, situación académica, coherencia y trazabilidad que:

* M18 comprueba de forma agregada las condiciones necesarias antes de consolidar;
* `[condiciones necesarias no satisfechas]` termina correctamente mediante M24/R24;
* M19 solo se alcanza en el recorrido que puede continuar y representa la consolidación del cambio;
* la situación académica del nuevo contexto, cuando procede, se determina después de la consolidación;
* M20/R20 permanecen condicionados por `[debe determinarse situación académica]`;
* el Resultado de situación académica no sustituye ni determina por sí solo el Resultado global del caso;
* M21 comprueba coherencia global después de consolidación y situación académica cuando corresponde;
* `[nuevo contexto no coherente]` termina mediante M24/R24 sin introducir semántica técnica de rollback;
* M22 solo se alcanza después de una coherencia global suficiente;
* M22 solicita conservar trazabilidad e histórico funcional;
* `Resultado de trazabilidad` diferencia materialmente `[trazabilidad suficiente]` y `[trazabilidad insuficiente]`;
* R22 expresa `Trazabilidad conservada`;
* R22N expresa `Trazabilidad insuficiente`;
* R22 conduce al cierre realizado M23/R23;
* R22N conduce al cierre no realizado M24/R24;
* y el orden esencial permanece `condiciones necesarias → consolidación → situación académica cuando corresponda → coherencia global → trazabilidad → Resultado`.

El contraste material final confirma además que:

* existen exactamente 47 mensajes materiales;
* existen siete instancias materiales de M24/R24;
* existe un único M23/R23;
* cada uno de los seis `break` contiene su propia terminación M24/R24;
* la séptima terminación pertenece al operando `[trazabilidad insuficiente]`;
* ninguna terminación negativa queda accidentalmente en la Interaction principal;
* todas las terminaciones negativas utilizan `Cambio de titulación no realizado`;
* las causas permanecen diferenciadas mediante fragmento, guarda, posición y contexto;
* `Cambio de titulación realizado` constituye el único Resultado positivo;
* no existe Resultado indeterminado;
* las activaciones especializadas permanecen breves y asociadas a sus colaboraciones solicitud–reply;
* `Cambio de titulación` mantiene la activación conceptual principal;
* `Gestor` no mantiene una activación prolongada innecesaria;
* las activaciones conservan significado conceptual y no introducen semántica de thread, método, transacción, bloqueo o sesión;
* la Note UML conserva el texto funcional previsto sobre conservación del contexto académico;
* la Note permanece asociada materialmente a `Cambio de titulación`;
* la Note no queda condicionada por un Combined Fragment concreto;
* la lectura global permite seguir el eje temporal completo;
* y la materialización Visual Paradigm/XMI mantiene correspondencia con la fuente canónica después de la corrección estructural efectuada.

No se identifica en este bloque:

* alteración del orden funcional final;
* terminación negativa sin causa identificable;
* Resultado adicional o indeterminado;
* confusión entre situación académica y Resultado global;
* uso de rollback técnico;
* ruptura de la trazabilidad funcional;
* activación con semántica técnica injustificada;
* Note UML condicionada accidentalmente;
* pérdida de legibilidad suficiente para seguir la interacción;
* ni desviación material que obligue a reabrir Visual Paradigm 17.

El resultado obtenido es:

**criterios 121–140 = 20/20 satisfechos.**

**criterios 141–160 = 20/20 satisfechos.**

Por tanto:

**criterios 121–160 = 40/40 satisfechos.**

Con ello, la revisión formal completa obtiene:

**criterios 1–40 = 40/40 satisfechos.**

**criterios 41–80 = 40/40 satisfechos.**

**criterios 81–120 = 40/40 satisfechos.**

**criterios 121–160 = 40/40 satisfechos.**

**total evaluado = 160/160 criterios satisfechos.**

**criterios que requieren corrección = 0.**

**criterios no aplicables = 0.**

**Bloque formal 121–160 = cerrado satisfactoriamente.**

**Revisión formal de §14 = completada satisfactoriamente.**

---

### 14.14. Revisión global y transversal con la documentación vigente

Una vez completados satisfactoriamente los 160 criterios específicos, se ha realizado una revisión global y transversal adicional de `DS-007` frente a las fuentes responsables vigentes. Esta comprobación no sustituye la revisión formal anterior, sino que verifica que el Sequence Diagram no haya quedado localmente correcto pero transversalmente contradictorio.

El contraste se ha realizado especialmente con:

* `DS-000 — Marco de diagramas de secuencia`;
* `NOM-000 — Nomenclatura general del proyecto`;
* `NOM-001 — Nomenclatura documental`;
* `NOM-002 — Nomenclatura de diseño y UML`;
* `ARQ-000 — Marco de documentación y gobierno de la arquitectura`;
* `DOM-000 — Mapa del dominio`;
* `DOM-001 — Glosario del dominio`;
* `DOM-002 — Reglas de negocio del dominio`;
* `DOM-003 — Modelo conceptual del dominio`;
* `RF-000 — Marco y catálogo de requisitos funcionales`;
* `PRC-009 — Gestionar un cambio de titulación`;
* `CU-007 — Cambiar de titulación`;
* `DA-006 — Cambiar de titulación`;
* y los procesos especializados consumidos temporalmente cuando corresponde.

#### 14.14.1. Gobierno, nomenclatura y UML

El contraste con `NOM-*`, `ARQ-000` y `DS-000` confirma que:

* el documento conserva identificación y familia documental correctas;
* el diagrama permanece en nivel conceptual o de análisis;
* las lifelines representan actor contextual y responsabilidades conceptuales, no clases, servicios o componentes prematuramente consolidados;
* `Gestor` conserva la representación contextual propia de la Interaction y su trazabilidad hacia el Actor canónico;
* las lifelines conceptuales repetibles no se convierten artificialmente en una lifeline base compartida entre diagramas;
* la nomenclatura visible permanece funcional, legible y sin identificadores internos `Pxx`, `Mxx`, `Rxx` o `CFxx`;
* los mensajes y replies expresan colaboración funcional y no operaciones técnicas;
* los Combined Fragments responden a decisiones temporales reales y no a una traducción mecánica del Activity Diagram;
* y no se introducen decisiones de persistencia, API, framework, transacción, bloqueo, sesión o implementación.

**Resultado NOM / ARQ / DS = coherencia satisfactoria y sin corrección pendiente.**

#### 14.14.2. Dominio y reglas de negocio

El contraste con `DOM-000`, `DOM-001`, `DOM-002` y `DOM-003` confirma que `DS-007` conserva el significado de los conceptos implicados sin redefinirlos por conveniencia gráfica. En particular:

* el Alumno mantiene su identidad y no se convierte en actor por ser sujeto del cambio;
* el nuevo Titulo constituye un contexto diferente y no una transformación del Titulo anterior;
* el cambio de titulación permanece diferenciado del traslado entre Actas del mismo Titulo y de la incorporación ordinaria;
* las participaciones mediante `AlumnoActa` permanecen independientes;
* el contexto académico anterior y sus hechos históricos no se reescriben;
* las condiciones del nuevo Titulo se revisan nuevamente;
* condición definida y condición satisfecha permanecen diferenciadas;
* validez, aplicabilidad, acreditación y reconocimiento permanecen diferenciados;
* la información declarada no sustituye una acreditación cuando esta sea exigible;
* una Practica o Resultado histórico no se recrea como hecho nuevo por su utilización como antecedente;
* las Fechas funcionales conservan significado propio y no se sustituyen por marcas temporales técnicas;
* la situación académica del nuevo contexto no se copia de la anterior;
* las consecuencias económicas no reescriben hechos económicos históricos;
* y `Auditoria` no sustituye el histórico ni la trazabilidad funcional.

La representación mantiene coherencia específica con las reglas nucleares y estructurales relacionadas con el cambio de titulación, especialmente `RN-ALU-006`, `RN-ALU-007`, `RN-TIT-002`, `RN-ALU-002`, `RN-ALU-003`, `RN-NOR-005`, `RN-CAL-001`, `RN-CAL-002`, `RN-AUD-001`, `RN-AUD-002` y `RN-AUD-005`, además de las reglas condicionadas aplicables al recorrido concreto.

**Resultado DOM / RN = coherencia satisfactoria y sin corrección pendiente.**

#### 14.14.3. Requisitos funcionales

El contraste con `RF-000` confirma la correspondencia con los requisitos directos estructurales del cambio:

* `RF-ALU-003` — cambio hacia una titulación diferente y revisión de las condiciones aplicables;
* `RF-ALU-001` — conservación independiente de participaciones e histórico;
* `RF-NOR-003` — cumplimiento individual y temporal de requisitos;
* `RF-CAL-001` — conservación de Fechas funcionales;
* `RF-AUD-001` — significado histórico independiente de Auditoria;
* `RF-AUD-003` — relación entre antecedente y resultado o consecuencia funcional.

También se mantiene la frontera correcta con los requisitos directos condicionados y contextuales: acreditación de titulaciones previas, conservación y reevaluación de antecedentes prácticos, Normativa aplicable e histórica, evidencia suficiente, consecuencias económicas, reconocimiento, situación académica, tratamiento documental y autorización efectiva. Su presencia no convierte `DS-007` en responsable de ejecutar íntegramente los procesos especializados correspondientes.

**Resultado RF = coherencia satisfactoria y sin requisito funcional nuevo o contradictorio introducido por DS-007.**

#### 14.14.4. Procesos, caso de uso y Activity Diagram

El contraste con `PRC-009`, `CU-007` y `DA-006` confirma:

* mismo objetivo funcional;
* mismo actor principal `Gestor`;
* Alumno como sujeto afectado;
* misma frontera entre cambio de titulación, traslado y otras actuaciones;
* conservación del contexto anterior;
* tratamiento individual de antecedentes;
* acreditación y reconocimiento condicionados;
* tratamientos documental y económico sin absorción de sus procesos completos;
* consolidación únicamente después de comprobar condiciones necesarias;
* situación académica posterior a la consolidación cuando corresponde;
* coherencia global posterior;
* trazabilidad antes del Resultado;
* y exactamente los Resultados `Cambio de titulación realizado` y `Cambio de titulación no realizado`.

La correspondencia entre CU, DA y DS permanece semántica y complementaria, sin aplicar equivalencias mecánicas entre paso textual, Action, Decision Node, mensaje o Combined Fragment.

**Resultado PRC / CU / DA = coherencia satisfactoria y sin corrección funcional pendiente.**

#### 14.14.5. Resultado transversal

No se identifica tras esta revisión:

* requisito funcional omitido que obligue a modificar la interacción;
* regla de negocio contradicha;
* concepto de dominio redefinido;
* responsabilidad arquitectónica impropia;
* incumplimiento conocido de nomenclatura UML;
* participante técnico accidental;
* Resultado adicional;
* cambio necesario en los 20 Combined Fragments, 26 operandos o 47 mensajes materiales;
* necesidad de reabrir Visual Paradigm 17;
* ni propagación correctiva hacia `DA-006`.

La propagación documental hacia `CU-007` ha sido actualizada después de esta revisión para reflejar que `DS-007` se encuentra construido y revisado. También se ha actualizado `DA-006` para sustituir su referencia histórica a un futuro DS-007 por la relación vigente entre ambas representaciones. Estas actualizaciones son de **estado y trazabilidad**, sin corrección funcional ni modificación UML de la unidad.

Por tanto:

**revisión global documental, funcional, UML y material = satisfactoria.**

**revisión NOM / ARQ / DOM / RN / RF / PRC / CU / DA / DS = satisfactoria.**

**correcciones funcionales pendientes en DS-007 = ninguna identificada.**

**reapertura de Visual Paradigm 17 = no necesaria.**

**propagación correctiva hacia DA-006 = no necesaria.**

**propagación documental hacia CU-007 = completada.**

**CU-007 ↔ DA-006 ↔ DS-007 = unidad funcional revisada y sin contradicción funcional conocida.**

---

## 15. Cuestiones abiertas y estado

### 15.1. Estado actual

`DS-007 — Cambiar de titulación`

queda establecido como:

**Versión 1.0 — Consolidado.**

La construcción material, los checkpoints XMI, la revisión formal 160/160, la revisión global y transversal con la documentación vigente y la propagación documental de la unidad funcional se encuentran terminados satisfactoriamente.

La incidencia estructural detectada durante la revisión en `Autorización insuficiente` quedó corregida y revalidada mediante XMI antes de la consolidación.

### 15.2. Comprobaciones finales previas a consolidación

Antes del paso a `Consolidado` se han comprobado satisfactoriamente:

* criterios 1–160 = **160/160 satisfechos**;
* revisión documental interna y revisión de residuos;
* correspondencia de la materialización Visual Paradigm/XMI con la fuente canónica;
* revisión visual y estructural de la representación;
* 9 lifelines justificadas;
* 20 Combined Fragments;
* 26 Interaction Operands y 26 guardas;
* 47 mensajes materiales;
* siete terminaciones `Cambio de titulación no realizado`;
* un único cierre `Cambio de titulación realizado`;
* activaciones conceptuales revisadas;
* Note UML `Conservación del contexto académico`;
* contraste con `DS-000`;
* contraste con `NOM-001` y `NOM-002`;
* contraste con `ARQ-000`;
* contraste con `DOM-000`, `DOM-001`, `DOM-002` y `DOM-003`;
* contraste con RN y RF vigentes;
* contraste con `PRC-009` y procesos especializados relacionados;
* contraste con `CU-007`;
* contraste complementario con `DA-006`;
* propagación documental hacia `CU-007`;
* actualización de la relación vigente en `DA-006`;
* comprobación de ausencia de correcciones funcionales pendientes;
* comprobación de ausencia de cuestiones UML materiales abiertas;
* comprobación de que no es necesario reabrir Visual Paradigm 17;
* y comprobación del inventario de la familia DS.

No permanece ninguna cuestión conocida que impida utilizar `DS-007` como referencia vigente del proyecto.

### 15.3. Residuos documentales y referencias históricas

La revisión final ha eliminado las referencias incompatibles con el estado vigente, en particular las que afirmaban que el Sequence Diagram no estaba construido, que el XMI no estaba disponible o que la propagación hacia `CU-007` permanecía pendiente.

Las referencias de planificación y construcción progresiva conservadas en la guía específica de implementación —por ejemplo expresiones relativas a checkpoints, elementos todavía no incorporados en una fase concreta o estado `0.1` durante una etapa de revisión— constituyen **histórico operativo del proceso de construcción**. No describen el estado documental vigente y no deberán interpretarse como cuestiones abiertas actuales.

### 15.4. Estado vigente de la representación UML

La representación UML se encuentra actualmente como:

**Representación UML consolidada vigente.**

El XMI correspondiente se considera:

**XMI consolidado vigente.**

La materialización en Visual Paradigm 17 y el XMI mantienen correspondencia satisfactoria con la fuente canónica para la versión consolidada.

### 15.5. Trazabilidad consolidada

La continuidad documental principal queda establecida mediante:

`DOM / RN`

→ `RF`

→ `PRC-009 — Gestionar un cambio de titulación`

→ `CU-007 — Cambiar de titulación`

→ `DA-006 — Cambiar de titulación / DS-007 — Cambiar de titulación`.

`DA-006` y `DS-007` son representaciones complementarias del mismo objetivo funcional y no mantienen una correspondencia uno a uno entre Actions, decisiones, mensajes o Combined Fragments.

La propagación transversal queda cerrada como:

**DA-006 → CU-007 = sin corrección funcional pendiente.**

**DS-007 → CU-007 = sin corrección funcional pendiente.**

**DS-007 → DA-006 = sin propagación correctiva necesaria.**

### 15.6. Consolidación

Después de completar satisfactoriamente la construcción documental y material, los checkpoints XMI, la revisión formal de 160 criterios, la revisión global, el contraste con la documentación vigente, la propagación transversal, la revisión de residuos, la comprobación del inventario y la correspondencia final de la materialización Visual Paradigm/XMI con la fuente canónica:

`DS-007 — Cambiar de titulación`

queda establecido como:

**Versión 1.0 — Consolidado.**

La consolidación confirma que:

* la representación permanece a nivel conceptual o de análisis;
* `Gestor` continúa siendo el actor contextual principal y mantiene trazabilidad hacia el Actor canónico;
* las responsabilidades especializadas permanecen diferenciadas;
* el contexto académico anterior se conserva;
* las condiciones del nuevo Titulo se revisan para el Alumno y contexto correspondientes;
* validez, aplicabilidad, acreditación y reconocimiento permanecen diferenciados;
* los tratamientos documental, económico y de situación académica conservan sus fronteras funcionales;
* la consolidación del cambio precede a la situación académica posterior cuando corresponda;
* la coherencia global precede a la trazabilidad;
* la trazabilidad funcional suficiente precede al Resultado realizado;
* los únicos Resultados finales son `Cambio de titulación realizado` y `Cambio de titulación no realizado`;
* no existe Resultado indeterminado;
* no se introduce semántica técnica de implementación;
* y no existe ninguna cuestión conocida que obligue a modificar la representación consolidada.

La consolidación no convierte el documento ni la representación UML en inmutables. Cualquier evolución posterior deberá evaluarse conforme a `NOM-001`, manteniendo la trazabilidad y revisando únicamente los documentos y representaciones realmente afectados.

### 15.7. Resultado final

**revisión formal = satisfactoria.**

**160/160 criterios satisfechos.**

**revisión global = satisfactoria.**

**revisión transversal = satisfactoria.**

**correspondencia de la materialización Visual Paradigm/XMI con la fuente canónica = satisfactoria.**

**propagación transversal = completada.**

**inventario de la familia DS = actualizado.**

**cuestiones funcionales bloqueantes = 0.**

**cuestiones UML bloqueantes = 0.**

**estado vigente = Versión 1.0 — Consolidado.**

---

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
