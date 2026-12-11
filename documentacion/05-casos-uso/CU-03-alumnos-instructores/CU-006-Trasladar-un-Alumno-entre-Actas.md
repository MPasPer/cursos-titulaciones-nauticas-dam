# CU-006 — Trasladar un Alumno entre Actas

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Trasladar un Alumno entre Actas |
| **Identificador** | `CU-006` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-07 |
| **Última revisión** | 2026-09-22 |
| **Descripción** | Caso de uso mediante el que un Gestor traslada un Alumno desde un Acta de origen a otra Acta de destino, conservando la participación de origen, creando una nueva participación en destino y manteniendo la relación histórica y las consecuencias funcionales del traslado. |
| **Documentos relacionados** | `CU-000` · `PRC-008` · `PRC-003` · `PRC-005` · `PRC-007` · `PRC-009` · `PRC-013` · `PRC-015` · `PRC-017` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` · `DA-000` · `DA-005` · `DS-000` · `DS-006` · `ARQ-000` · `NOM-001` · `NOM-002` |
| **Dependencias** | `CU-000` · `PRC-008` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | Gestor, Alumno, Acta, AlumnoActa, AlumnoActaTraslado, traslado, Acta de origen, Acta de destino, histórico funcional, trazabilidad, reconocimiento, Fecha, Estado, Documento |

---

## Índice

1. [Propósito](#1-propósito)
2. [Identificación funcional](#2-identificación-funcional)
3. [Alcance](#3-alcance)
4. [Actores](#4-actores)
5. [Disparador](#5-disparador)
6. [Precondiciones](#6-precondiciones)
7. [Flujo principal](#7-flujo-principal)
8. [Flujos alternativos](#8-flujos-alternativos)
9. [Excepciones](#9-excepciones)
10. [Postcondiciones](#10-postcondiciones)
11. [Reglas de negocio relacionadas](#11-reglas-de-negocio-relacionadas)
12. [Requisitos funcionales relacionados](#12-requisitos-funcionales-relacionados)
13. [Procesos relacionados](#13-procesos-relacionados)
14. [Auditoría](#14-auditoría)
15. [Notificaciones y comunicaciones](#15-notificaciones-y-comunicaciones)
16. [Conceptos del dominio implicados](#16-conceptos-del-dominio-implicados)
17. [Relaciones con otros casos de uso](#17-relaciones-con-otros-casos-de-uso)
18. [Correspondencia UML canónica](#18-correspondencia-uml-canónica)
19. [Criterios de aceptación](#19-criterios-de-aceptación)
20. [Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)

---

## 1. Propósito

El propósito de `CU-006 — Trasladar un Alumno entre Actas` es permitir que un:

`Gestor`

realice el traslado funcional de un Alumno desde un Acta de origen a otra Acta de destino cuando exista una causa válida y se satisfagan las condiciones aplicables.

El objetivo del actor no consiste en modificar la pertenencia del `AlumnoActa` existente, sino en conseguir que el mismo Alumno disponga de una nueva participación válida en el Acta de destino conservando íntegramente el significado histórico de su participación en el Acta de origen.

Por tanto, el caso deberá permitir:

* identificar al Alumno;
* identificar el `AlumnoActa` de origen;
* identificar el Acta de origen;
* identificar el Acta de destino;
* determinar que la operación corresponde realmente a un traslado permitido;
* conservar íntegramente el `AlumnoActa` de origen;
* crear un nuevo `AlumnoActa` para el Acta de destino;
* relacionar ambas participaciones mediante `AlumnoActaTraslado`;
* conservar la causa, Fechas, Estado, Documento y demás circunstancias relevantes cuando corresponda;
* identificar los antecedentes del origen que puedan resultar potencialmente aprovechables;
* evitar que dichos antecedentes se copien o consideren aplicables automáticamente;
* utilizar los procesos especializados que resulten necesarios para reconocimiento, acreditación, situación académica o consecuencias económicas;
* determinar la efectividad del traslado;
* y conservar la trazabilidad e histórico funcional necesarios para reconstruir posteriormente lo ocurrido.

El Resultado satisfactorio deberá representar:

**un traslado válido, individual, contextualizado y trazable del mismo Alumno entre dos Actas diferentes, conservando la participación de origen y creando una nueva participación en destino.**

El caso no deberá interpretar el traslado como:

* una modificación retroactiva del `AlumnoActa` de origen;
* una sustitución de la participación anterior;
* una copia completa de sus datos;
* un reconocimiento automático de antecedentes;
* una nueva realización de actividades académicas anteriores;
* una copia automática de Resultados;
* una satisfacción automática de requisitos;
* una copia de la situación académica de origen;
* un cambio de titulación;
* un Pago;
* una `ObligacionEconomica`;
* la emisión de un Titulo;
* ni el cierre de un Acta.

---

## 2. Identificación funcional

| Campo | Valor |
| ----------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Grupo funcional** | `CU-03-alumnos-instructores` |
| **Actor principal** | `Gestor` |
| **Actores secundarios** | No se identifica actualmente ningún actor secundario universalmente necesario. |
| **Prioridad** | Pendiente de priorización |
| **Proceso principal** | `PRC-008 — Trasladar un Alumno entre Actas` |
| **Requisitos relacionados** | `RF-ALU-002` · `RF-ALU-001` · `RF-NOR-001` · `RF-NOR-002` · `RF-CAL-001` · `RF-DOC-001` · `RF-DOC-002` · `RF-ECO-007` · `RF-AUD-001` · `RF-AUD-003` |
| **Reglas relacionadas** | `RN-ALU-004` · `RN-ALU-005` · `RN-ALU-001` · `RN-ALU-002` · `RN-ALU-003` · `RN-NOR-001` · `RN-NOR-002` · `RN-NOR-003` · `RN-NOR-004` · `RN-CAL-001` · `RN-CAL-002` · `RN-DOC-001` · `RN-DOC-002` · `RN-ECO-009` · `RN-AUD-001` · `RN-AUD-002` · `RN-AUD-005` |

### 2.1. Objetivo funcional principal

El objetivo funcional principal es permitir al `Gestor` trasladar la participación de un Alumno desde un Acta a otra sin destruir, reescribir ni reinterpretar retroactivamente la participación de origen.

El Resultado buscado exige mantener simultáneamente:

`AlumnoActa de origen`

→ participación histórica conservada;

`AlumnoActa de destino`

→ nueva participación independiente;

y:

`AlumnoActaTraslado`

→ relación histórica explícita entre ambas.

### 2.2. Actor principal

El actor principal es:

`Gestor`

porque persigue y ejecuta el objetivo funcional de gestionar el traslado del Alumno entre las dos Actas.

La utilización de `Gestor` como actor no implica por sí sola que cualquier Usuario que actúe bajo dicho contexto pueda efectuar cualquier traslado.

La actuación concreta deberá respetar:

* la autorización efectiva correspondiente;
* las reglas de negocio aplicables;
* las condiciones académicas y administrativas necesarias;
* la Normativa cuando resulte aplicable;
* y las demás condiciones que determinen la validez funcional del traslado.

Deberán mantenerse diferenciados:

**capacidad funcional del Gestor**

de:

**autorización efectiva para una actuación concreta**

y de:

**validez funcional del traslado solicitado**.

### 2.3. Alumno afectado

El `Alumno` constituye el sujeto académico cuya participación cambia de contexto.

No se considera actor secundario de `CU-006` únicamente por resultar afectado por el traslado.

Su condición de Alumno no implica necesariamente que:

* solicite el traslado;
* lo autorice;
* lo ejecute;
* determine qué antecedentes resultan aprovechables;
* determine su efectividad;
* ni interactúe directamente con el Sistema durante el caso.

Si posteriormente una fuente responsable establece una interacción externa necesaria del Alumno, deberá revisarse su posible incorporación como actor secundario.

### 2.4. Resultado funcional esperado

Cuando el caso finalice satisfactoriamente deberá existir una situación coherente en la que:

* el `AlumnoActa` de origen continúe conservado;
* exista un nuevo `AlumnoActa` perteneciente al mismo Alumno y al Acta de destino;
* origen y destino correspondan a Actas diferentes;
* exista `AlumnoActaTraslado` relacionando ambas participaciones;
* pueda determinarse la causa del traslado cuando resulte necesaria;
* puedan determinarse sus Fechas funcionales relevantes;
* pueda determinarse su Estado cuando se utilice;
* se hayan tratado conforme a sus reglas los antecedentes potencialmente aprovechables;
* las consecuencias académicas, documentales y económicas se encuentren correctamente diferenciadas;
* y el traslado disponga de trazabilidad funcional suficiente.

### 2.5. Frontera funcional principal

La frontera principal del caso se establece mediante el siguiente criterio:

**trasladar un Alumno entre Actas no significa trasladar físicamente el mismo `AlumnoActa` ni convertir mediante modificación la participación de origen en la participación de destino.**

El `AlumnoActa` de origen deberá conservarse.

El destino deberá disponer de un nuevo `AlumnoActa`.

La relación entre ambas participaciones deberá conservarse mediante:

`AlumnoActaTraslado`.

De igual forma:

* antecedente potencialmente aprovechable no equivale a antecedente aplicable;
* antecedente aplicable no equivale a antecedente reconocido;
* Practica histórica no equivale a nueva realización;
* Resultado histórico no equivale a Resultado obtenido en destino;
* requisito satisfecho en origen no equivale automáticamente a requisito satisfecho en destino;
* Documento existente no equivale automáticamente a Documento válido en destino;
* Pago histórico no equivale a nueva obligación económica;
* situación académica de origen no equivale a situación académica de destino;
* traslado entre Actas no equivale a cambio de titulación;
* y `Auditoria` no sustituye el histórico funcional del traslado.

---

## 3. Alcance

### 3.1. Incluido en el caso de uso

`CU-006 — Trasladar un Alumno entre Actas` comprende la interacción funcional mediante la que el `Gestor` solicita y gestiona el traslado de un Alumno desde una participación existente en un Acta de origen hacia una nueva participación en un Acta de destino.

El caso comprende, cuando corresponda:

* identificar al Alumno afectado;
* identificar el `AlumnoActa` de origen;
* determinar el Acta de origen correspondiente;
* identificar el Acta de destino propuesta;
* comprobar que origen y destino corresponden a Actas diferentes;
* determinar que la actuación constituye realmente un traslado entre Actas;
* diferenciar el traslado de un cambio de titulación, una incorporación ordinaria, una corrección de datos u otra actuación distinta;
* identificar la causa o motivo del traslado cuando resulte necesario;
* comprobar que el traslado resulta funcionalmente admisible;
* comprobar la autorización efectiva del actor cuando la actuación se encuentre protegida;
* determinar la Normativa aplicable cuando la validez o los efectos del traslado dependan de ella;
* conservar las Fechas funcionales necesarias;
* conservar íntegramente el `AlumnoActa` de origen;
* crear un nuevo `AlumnoActa` para el Acta de destino;
* comprobar que la nueva participación corresponde al mismo Alumno;
* crear `AlumnoActaTraslado`;
* relacionar inequívocamente la participación de origen y la participación de destino;
* identificar los antecedentes del origen potencialmente aprovechables;
* comprobar individualmente su validez;
* comprobar individualmente su aplicabilidad al destino;
* determinar cuándo resulta necesario un reconocimiento;
* determinar qué antecedentes producen finalmente efectos válidos en el destino;
* tratar conforme a sus fuentes responsables las prácticas, Resultados, requisitos, Prerrequisitos y Documentos anteriores;
* determinar las consecuencias económicas cuando existan;
* determinar las condiciones aplicables al nuevo `AlumnoActa`;
* provocar, cuando corresponda, una nueva determinación de la situación académica del destino;
* conservar Documento, observaciones y responsabilidad de la actuación cuando resulte necesario;
* determinar la efectividad del traslado;
* comprobar la coherencia global del Resultado;
* y conservar la trazabilidad e histórico funcional necesarios.

### 3.2. Fuera del caso de uso

No forma parte del objetivo propio de `CU-006`:

* modificar la referencia al Acta del `AlumnoActa` de origen;
* eliminar el `AlumnoActa` de origen;
* sustituir la participación histórica por la nueva participación;
* convertir mediante modificación el registro de origen en el registro de destino;
* copiar indiscriminadamente toda la información del origen al destino;
* modificar retroactivamente actividades realizadas;
* modificar retroactivamente prácticas;
* modificar retroactivamente Resultados;
* modificar Fechas históricas;
* modificar Pagos históricos;
* trasladar automáticamente todos los Documentos;
* considerar reconocido automáticamente un antecedente;
* crear artificialmente una nueva realización de una Practica anterior;
* considerar satisfecho automáticamente un requisito del destino;
* copiar la situación académica del origen;
* gestionar completamente un reconocimiento académico;
* gestionar completamente una acreditación documental;
* determinar como objetivo independiente la situación académica final;
* gestionar completamente las consecuencias económicas;
* modificar las condiciones generales de un Titulo;
* modificar las condiciones generales del Acta de destino;
* ejecutar un cambio de titulación;
* emitir un Titulo;
* cerrar un Acta;
* ni realizar operaciones técnicas de persistencia, servicios, repositorios o infraestructura.

Cuando alguna de estas capacidades resulte necesaria como consecuencia del traslado, deberá utilizarse el caso, proceso o fuente funcional responsable correspondiente.

### 3.3. Frontera con la incorporación ordinaria a un Acta

La creación del `AlumnoActa` de destino forma parte de `CU-006` porque constituye una consecuencia necesaria del traslado.

No deberá interpretarse como una incorporación ordinaria independiente.

Deberán mantenerse diferenciadas:

**incorporación ordinaria**

→ crea una participación de un Alumno en un Acta sin que el objetivo principal consista en conservar una relación de traslado con otra participación;

y:

**incorporación derivada de traslado**

→ crea un nuevo `AlumnoActa` como destino de una relación histórica explícita con otro `AlumnoActa`.

Por tanto, el nuevo `AlumnoActa` de destino deberá quedar relacionado con el origen mediante:

`AlumnoActaTraslado`.

### 3.4. Frontera con el cambio de titulación

`CU-006` corresponde al traslado entre Actas dentro del contexto funcional permitido para dicho traslado.

Cuando la actuación implique que el Alumno pase a una titulación diferente, no deberá utilizarse `CU-006` para ocultar o simplificar:

`Gestionar un cambio de titulación`.

La coincidencia de Alumno, fechas, antecedentes o cualquier otra circunstancia no convierte un cambio de titulación en un traslado entre Actas.

### 3.5. Frontera con el reconocimiento de antecedentes

El traslado podrá identificar antecedentes del origen potencialmente aprovechables en el destino.

Sin embargo:

**identificar un antecedente potencialmente aprovechable**

no equivale a:

**reconocer dicho antecedente**.

Cuando las reglas aplicables exijan reconocimiento, deberá utilizarse el comportamiento funcional responsable del reconocimiento.

`CU-006` deberá conservar la relación necesaria entre:

* antecedente de origen;
* eventual reconocimiento;
* y efecto producido en el destino.

No deberá crear un reconocimiento implícito únicamente porque el antecedente pertenezca al mismo Alumno.

### 3.6. Frontera con la acreditación documental

La existencia de un Documento en el contexto de origen no implica que dicho Documento:

* continúe vigente;
* resulte aplicable;
* sea suficiente;
* corresponda a la misma finalidad;
* ni permita acreditar automáticamente una condición del destino.

Cuando resulte necesaria acreditación, deberá utilizarse el comportamiento funcional responsable correspondiente.

`CU-006` deberá limitarse a determinar la necesidad de dicha acreditación, utilizar su Resultado cuando proceda y conservar la trazabilidad necesaria.

### 3.7. Frontera con la situación académica

El traslado crea un nuevo contexto académico mediante el `AlumnoActa` de destino.

La situación académica del origen deberá permanecer asociada al `AlumnoActa` de origen.

Cuando resulte necesario determinar la situación académica correspondiente al nuevo `AlumnoActa`, dicha determinación deberá realizarse conforme a las condiciones reales del destino.

Por tanto:

**traslado realizado**

no equivale a:

**situación académica favorable**

ni a:

**obtención del Titulo**.

### 3.8. Frontera con las consecuencias económicas

El traslado podrá originar consecuencias económicas.

La existencia del traslado no implica por sí sola que deba existir:

* una nueva `ObligacionEconomica`;
* un Pago;
* una devolución;
* una compensación;
* un ajuste;
* un `ApunteContable`;
* ni otra consecuencia económica concreta.

Cuando existan consecuencias económicas deberán tratarse mediante el ámbito funcional económico responsable.

Los hechos económicos históricos del `AlumnoActa` de origen deberán permanecer inalterados.

---

## 4. Actores

### 4.1. Actor principal

El actor principal es:

`Gestor`

El `Gestor` persigue el objetivo funcional de trasladar un Alumno desde una participación existente en un Acta de origen hacia una nueva participación en un Acta de destino.

El actor podrá, según las condiciones aplicables:

* identificar el Alumno;
* seleccionar la participación de origen;
* seleccionar el Acta de destino;
* aportar o indicar la causa del traslado;
* aportar información adicional;
* promover las comprobaciones necesarias;
* confirmar la actuación cuando corresponda;
* y recibir el Resultado funcional del traslado.

La asociación del actor con el caso no deberá interpretarse como autorización universal para efectuar cualquier traslado.

La actuación concreta deberá quedar sometida a:

* autorización efectiva;
* Normativa aplicable;
* reglas de negocio;
* condiciones de las Actas;
* condiciones del Alumno;
* y demás restricciones funcionales que correspondan.

### 4.2. Alumno

El `Alumno` constituye el sujeto académico afectado por el traslado.

No se incorpora como actor secundario universal de `CU-006` en el estado funcional actualmente evaluado.

El hecho de que:

* su participación cambie de contexto mediante la creación de un nuevo `AlumnoActa`;
* pueda haber aportado Documentos;
* pueda resultar académica o económicamente afectado;
* o existan antecedentes suyos que deban ser considerados

no implica por sí mismo que interactúe directamente con el Sistema durante este caso.

Si posteriormente una fuente responsable establece una interacción funcional necesaria del Alumno dentro del recorrido de traslado, deberá revisarse su incorporación como actor secundario.

### 4.3. Usuario y autorización

Cuando el `Gestor` utilice una cuenta de acceso, deberá mantenerse diferenciada su función de:

`Gestor`

respecto de:

`Usuario`.

`Gestor`

→ expresa el papel funcional bajo el que el actor persigue el objetivo de este caso.

`Usuario`

→ representa la identidad de acceso utilizada cuando corresponda.

La existencia de un `Usuario` válido no implica autorización suficiente para realizar el traslado.

Del mismo modo, disponer de autorización técnica no implica que un traslado concreto sea funcionalmente válido.

### 4.4. Actores secundarios

No se identifica actualmente ningún actor secundario universalmente necesario.

Podrán existir interacciones con organismos o sistemas externos cuando alguna condición particular del traslado lo requiera y dicha interacción haya sido establecida por las fuentes responsables.

No deberán incorporarse anticipadamente actores secundarios únicamente porque puedan existir:

* Documentos externos;
* comunicaciones;
* acreditaciones;
* decisiones administrativas;
* pagos;
* Normativa;
* o integraciones futuras.

### 4.5. Elementos que no son actores

No deberán representarse como actores UML de `CU-006`:

* `Sistema`;
* `AlumnoActa`;
* `AlumnoActaTraslado`;
* `Acta`;
* `Fecha`;
* `Estado`;
* `Documento`;
* `Resultado`;
* `Auditoria`;
* servicios;
* repositorios;
* bases de datos;
* mecanismos de persistencia;
* mecanismos internos de autorización;
* procesos internos;
* ni componentes técnicos.

Su intervención funcional deberá representarse posteriormente mediante el mecanismo UML que corresponda, sin convertir elementos internos o entidades de dominio en actores externos.

---

## 5. Disparador

### 5.1. Inicio ordinario

El caso de uso comienza cuando un:

`Gestor`

solicita gestionar el traslado de un Alumno desde un `AlumnoActa` perteneciente a un Acta de origen hacia otra Acta de destino.

La solicitud deberá permitir identificar suficientemente:

* el Alumno;
* el `AlumnoActa` de origen;
* el Acta de destino propuesta;
* y la causa o circunstancia del traslado cuando resulte necesaria.

### 5.2. La solicitud no implica procedencia

La solicitud de traslado no implica por sí misma que:

* el Alumno exista;
* el `AlumnoActa` de origen exista;
* el origen pertenezca realmente al Alumno;
* el Acta de destino exista;
* las Actas sean diferentes;
* la operación constituya realmente un traslado;
* el actor disponga de autorización suficiente;
* exista una causa válida;
* las condiciones del destino permitan la incorporación;
* pueda crearse el nuevo `AlumnoActa`;
* exista algún antecedente aprovechable;
* el traslado llegue a resultar efectivo;
* ni el Resultado sea satisfactorio.

Por tanto:

**solicitud de traslado**

no equivale a:

**traslado realizado**.

### 5.3. Causa del traslado

Cuando las reglas aplicables exijan una causa o justificación, esta deberá identificarse antes de consolidar el traslado.

La causa podrá conservarse cuando sea necesaria para:

* justificar la actuación;
* determinar su validez;
* interpretar posteriormente el traslado;
* reconstruir su histórico;
* o cumplir requisitos documentales o normativos.

No se establece en este caso un catálogo cerrado de causas.

---

## 6. Precondiciones

### 6.1. Criterio de precondición

Las precondiciones de `CU-006` deberán limitarse a circunstancias que deban existir antes de iniciar la interacción.

No deberán utilizarse como precondiciones aquellas condiciones cuya comprobación forme parte del propio recorrido del caso de uso.

En particular, la existencia o validez de:

* Alumno;
* `AlumnoActa` de origen;
* Acta de destino;
* diferencia entre Actas;
* naturaleza real de la actuación;
* causa;
* autorización efectiva;
* Normativa;
* condiciones del destino;
* ausencia de duplicidad;
* antecedentes;
* ni efectividad

no se presuponen como verdaderas antes de iniciar `CU-006` cuando precisamente corresponde al Sistema comprobarlas durante el recorrido.

### 6.2. Contexto funcional de acceso

Deberá existir un contexto funcional desde el que un:

`Gestor`

pueda iniciar la interacción con el Sistema para solicitar el traslado.

Esta precondición identifica únicamente la posibilidad de iniciar el objetivo funcional.

No implica que:

* la actuación esté autorizada;
* el traslado sea válido;
* las entidades identificadas existan;
* las condiciones del destino se satisfagan;
* ni el Resultado vaya a ser satisfactorio.

### 6.3. Capacidad de aportar una solicitud identificable

La interacción deberá poder comenzar a partir de una solicitud suficientemente identificable para que el Sistema pueda iniciar las comprobaciones correspondientes.

La solicitud podrá aportar inicialmente:

* Alumno;
* `AlumnoActa` de origen;
* Acta de destino propuesta;
* causa o circunstancia cuando resulte conocida;
* y demás información inicial disponible.

La existencia de estos datos en la solicitud no establece todavía su:

* existencia real;
* correspondencia;
* validez;
* aplicabilidad;
* autorización;
* ni suficiencia funcional.

### 6.4. Condiciones evaluadas durante el caso

Las condiciones anteriormente tratadas como precondiciones relativas a:

* existencia del Alumno;
* existencia y correspondencia del `AlumnoActa` de origen;
* existencia del Acta de origen;
* existencia del Acta de destino;
* Actas diferentes;
* correspondencia funcional con un traslado;
* contexto de titulación compatible;
* causa válida cuando resulte exigible;
* autorización efectiva;
* condiciones del destino;
* ausencia de duplicidad funcional injustificada;
* y posibilidad de conservar íntegramente el origen

se mantienen como:

**condiciones de procedencia comprobadas durante el flujo de CU-006**.

Su definición funcional continúa siendo aplicable conforme a:

* §3 — Alcance y fronteras funcionales;
* §7 — Flujo principal;
* §8 — Flujos alternativos;
* §9 — Excepciones;
* §10 — Postcondiciones;
* §11 — Reglas de negocio relacionadas;
* §12 — Requisitos funcionales relacionados;
* y §19 — Criterios de aceptación.

No deberán interpretarse como condiciones que el caso presupone satisfechas antes de comenzar.

### 6.5. Consecuencia de una condición no satisfecha

Cuando durante el recorrido se compruebe que una condición necesaria no se satisface:

* deberá aplicarse el recorrido alternativo, excepción o terminación funcional correspondiente;
* no deberá considerarse realizado el traslado;
* no deberá falsearse la situación funcional para permitir continuar;
* y el Resultado deberá corresponder con lo realmente alcanzado.

Por tanto:

**condición necesaria para realizar el traslado**

no equivale necesariamente a:

**precondición para iniciar CU-006**.

---

## 7. Flujo principal

### 7.1. Recorrido ordinario de éxito

El flujo principal representa el recorrido en el que el traslado resulta procedente y puede consolidarse satisfactoriamente.

1. El `Gestor` solicita trasladar un Alumno entre Actas.
2. El Sistema solicita o determina la información necesaria para identificar al Alumno.
3. El `Gestor` identifica o selecciona al Alumno correspondiente.
4. El Sistema identifica las participaciones `AlumnoActa` relacionadas con el Alumno.
5. El `Gestor` identifica o selecciona el `AlumnoActa` de origen.
6. El Sistema comprueba que el `AlumnoActa` de origen existe y corresponde al Alumno.
7. El Sistema determina el Acta de origen asociada a dicha participación.
8. El `Gestor` identifica o selecciona el Acta de destino.
9. El Sistema comprueba que el Acta de destino existe.
10. El Sistema comprueba que origen y destino corresponden a Actas diferentes.
11. El Sistema determina que la actuación solicitada corresponde funcionalmente a un traslado entre Actas y no a otro proceso.
12. El `Gestor` aporta o confirma la causa del traslado cuando resulte necesaria.
13. El Sistema comprueba la validez de la causa cuando sea exigible.
14. El Sistema determina la autorización efectiva del actor cuando la actuación se encuentre protegida.
15. El Sistema determina la Normativa aplicable cuando resulte necesaria.
16. El Sistema comprueba las condiciones necesarias para admitir el traslado al Acta de destino.
17. El Sistema determina las Fechas funcionales que deban conservarse en esta fase.
18. El Sistema comprueba que el `AlumnoActa` de origen puede permanecer íntegramente conservado.
19. El Sistema comprueba que no existe una duplicidad funcional injustificada en el destino.
20. El Sistema crea un nuevo `AlumnoActa` correspondiente al mismo Alumno y al Acta de destino.
21. El Sistema crea `AlumnoActaTraslado`.
22. El Sistema relaciona mediante `AlumnoActaTraslado` el `AlumnoActa` de origen y el nuevo `AlumnoActa` de destino.
23. El Sistema comprueba que ambas participaciones corresponden al mismo Alumno.
24. El Sistema comprueba la coherencia entre origen, destino y la relación de traslado.
25. El Sistema identifica los antecedentes del origen que puedan resultar potencialmente aprovechables.
26. El Sistema evalúa individualmente la validez de cada antecedente relevante.
27. El Sistema evalúa individualmente su aplicabilidad al contexto de destino.
28. Cuando un antecedente requiera reconocimiento, se utiliza el comportamiento funcional responsable y se obtiene el Resultado correspondiente.
29. El Sistema determina qué antecedentes producen finalmente efectos válidos en el nuevo contexto.
30. El Sistema conserva la procedencia de los antecedentes aprovechados cuando resulte necesaria.
31. El Sistema trata conforme a las reglas aplicables las prácticas, Resultados, requisitos, Prerrequisitos y Documentos relacionados.
32. Cuando existan consecuencias económicas, el Sistema determina o deriva su tratamiento al ámbito funcional responsable.
33. El Sistema determina las condiciones que realmente resultan aplicables al nuevo `AlumnoActa`.
34. Cuando corresponda, se utiliza el comportamiento responsable de determinar la situación académica del nuevo `AlumnoActa`.
35. El Sistema conserva Documento, observaciones, actor responsable, Fechas funcionales y demás información necesaria cuando corresponda.
36. El Sistema determina la efectividad del traslado; en el recorrido ordinario satisfactorio se determina que el traslado ha resultado realizado.
37. El Sistema comprueba posteriormente la coherencia global entre:
    * Alumno;
    * participación de origen;
    * Acta de origen;
    * participación de destino;
    * Acta de destino;
    * `AlumnoActaTraslado`;
    * Fechas;
    * causa;
    * Estado cuando corresponda;
    * antecedentes;
    * reconocimientos;
    * Documentos;
    * consecuencias económicas;
    * situación académica resultante;
    * y demás circunstancias funcionales relevantes.
38. Una vez determinada la efectividad y comprobada satisfactoriamente la coherencia global, el Sistema conserva la trazabilidad e histórico funcional necesarios.
39. El Sistema determina el Resultado funcional:
    `Traslado realizado`.
40. El Sistema proporciona al `Gestor` dicho Resultado como parte de la interacción ordinaria del caso de uso.

### 7.2. Principio de conservación durante el flujo

Durante todo el recorrido deberá mantenerse:

`AlumnoActa de origen`

→ conservado íntegramente;

`AlumnoActa de destino`

→ nueva participación independiente;

`AlumnoActaTraslado`

→ relación explícita entre ambas.

La creación de la participación de destino no deberá modificar retroactivamente la participación de origen.

### 7.3. Tratamiento de antecedentes durante el flujo

Los antecedentes procedentes del origen deberán atravesar conceptualmente, cuando corresponda, las siguientes comprobaciones:

**antecedente existente**

→ **potencialmente aprovechable**

→ **válido**

→ **aplicable al destino**

→ **reconocido cuando sea necesario**

→ **utilizable en el destino**.

La omisión de una condición necesaria no deberá sustituirse mediante una copia automática de información.

---

## 8. Flujos alternativos

### 8.1. No existen antecedentes aprovechables

Después de crear correctamente la participación de destino y `AlumnoActaTraslado`, puede determinarse que ningún antecedente del origen resulta aprovechable.

En este caso:

1. el Sistema conserva la participación de origen;
2. mantiene el nuevo `AlumnoActa` de destino;
3. mantiene `AlumnoActaTraslado`;
4. no crea reconocimientos artificiales;
5. no copia hechos académicos del origen;
6. determina las condiciones del destino sin antecedentes aprovechados;
7. continúa con la determinación de la situación académica cuando corresponda;
8. y puede consolidar el traslado si las demás condiciones se cumplen.

La inexistencia de antecedentes aprovechables no convierte por sí misma el traslado en inválido.

### 8.2. Existen antecedentes válidos pero no aplicables

Puede existir un antecedente válido en el origen que no resulte aplicable al destino.

En este caso:

1. el antecedente permanece conservado en su contexto histórico;
2. se registra o conserva, cuando resulte necesario, que fue considerado;
3. no produce efectos en el destino;
4. no se modifica;
5. no se duplica;
6. y el traslado continúa con los demás antecedentes y condiciones aplicables.

### 8.3. Antecedente que requiere reconocimiento

Cuando un antecedente resulte:

* válido;
* potencialmente aplicable;
* pero necesite reconocimiento

antes de producir efectos en destino:

1. el Sistema determina la necesidad de reconocimiento;
2. se utiliza el comportamiento responsable del reconocimiento;
3. se obtiene su Resultado;
4. si el reconocimiento resulta favorable, el antecedente podrá producir los efectos admitidos;
5. si no resulta favorable, el antecedente no deberá utilizarse para satisfacer la condición correspondiente;
6. se conserva la procedencia y trazabilidad necesarias;
7. y `AlumnoActaTraslado` permanece diferenciado del reconocimiento.

### 8.4. Documento que requiere validación adicional

Cuando un Documento del origen pueda ser utilizado en el destino pero sea necesario comprobar su vigencia, finalidad, aplicabilidad o suficiencia:

1. el Sistema identifica el Documento;
2. conserva su procedencia;
3. realiza o solicita la validación funcional correspondiente;
4. si resulta válido y aplicable podrá utilizarse conforme a las reglas;
5. si no resulta suficiente no deberá producir automáticamente el efecto pretendido;
6. y el Documento histórico no deberá modificarse para aparentar una nueva procedencia.

### 8.5. El traslado produce consecuencias económicas

Cuando el traslado produzca consecuencias económicas:

1. el Sistema identifica la existencia de dichas consecuencias;
2. conserva el traslado como hecho causante cuando corresponda;
3. utiliza el ámbito económico responsable;
4. podrán determinarse, según proceda:
    * nuevas `ObligacionEconomica`;
    * compensaciones;
    * devoluciones;
    * diferencias;
    * ajustes;
    * Pagos;
    * `ApunteContable`;
    * `ApunteCausante`;
5. los hechos económicos históricos del origen permanecen inalterados;
6. y el Resultado económico deberá mantenerse diferenciado del Resultado del traslado.

La existencia de consecuencias económicas no convierte la gestión económica completa en responsabilidad de `CU-006`.

### 8.6. El traslado no produce consecuencias económicas

Cuando no exista ninguna consecuencia económica aplicable:

1. no deberán crearse artificialmente obligaciones, Pagos, compensaciones ni apuntes;
2. se conserva sin cambios el histórico económico del origen;
3. y el caso continúa con el resto del recorrido funcional.

### 8.7. Se requiere nueva determinación de situación académica

Cuando la nueva participación requiera determinar su situación académica:

1. el Sistema utiliza las condiciones correspondientes al Acta de destino;
2. considera los antecedentes válidamente aprovechados;
3. considera los reconocimientos aplicables;
4. considera Fechas, Normativa y demás hechos pertinentes;
5. utiliza el comportamiento funcional responsable de dicha determinación;
6. conserva la situación académica histórica del origen;
7. y asocia la nueva situación exclusivamente al contexto que corresponda al destino.

### 8.8. Actuaciones preparatorias anteriores a la determinación de efectividad

Durante el recorrido pueden existir actuaciones preparatorias anteriores a la determinación de efectividad.

Por ejemplo, pueden haberse realizado:

* comprobaciones;
* identificación de condiciones;
* tratamiento de antecedentes;
* obtención de Resultados especializados;
* creación o preparación de información funcional necesaria;
* u otras actuaciones previas.

Mientras no se haya determinado que el traslado ha resultado efectivo:

**dichas actuaciones no deberán interpretarse por sí mismas como Traslado realizado.**

En particular:

1. el `AlumnoActa` de origen deberá permanecer íntegramente conservado;
2. las actuaciones preparatorias no deberán reinterpretarse retroactivamente como efectividad;
3. no deberán darse por producidas consecuencias que dependan de un traslado efectivamente realizado;
4. la información que deba conservarse deberá mantener su significado funcional real;
5. y los valores de `Estado`, cuando existan, deberán proceder de la fuente responsable correspondiente y no inferirse automáticamente de estas fases narrativas.

Dentro del alcance actual de `CU-006` no se establece un Resultado final:

`Traslado indeterminado`.

Al finalizar la interacción deberá poder determinarse uno de los dos Resultados funcionales:

* `Traslado realizado`;
* `Traslado no realizado`.

La existencia de una fase intermedia en la que la efectividad todavía esté siendo evaluada no constituye por sí misma un tercer Resultado del caso de uso.

### 8.9. Participación previa existente en el destino

Cuando se detecte que el Alumno ya dispone de otro `AlumnoActa` relacionado con el Acta de destino:

1. el Sistema deberá analizar el significado funcional de dicha participación;
2. no deberá concluir automáticamente que existe duplicidad;
3. deberá determinarse si representa:
    * el mismo hecho funcional;
    * una participación diferente legítima;
    * un traslado previo;
    * una participación histórica distinta;
    * o una incoherencia;
4. únicamente se impedirá la creación cuando la nueva participación constituya realmente una duplicidad funcional injustificada.

### 8.10. Actuación que corresponde a cambio de titulación

Cuando durante las comprobaciones se determine que origen y destino pertenecen a titulaciones diferentes y la actuación corresponde funcionalmente a un cambio de titulación:

1. `CU-006` no deberá continuar como traslado ordinario;
2. no deberá crearse `AlumnoActaTraslado` para ocultar el cambio;
3. el Sistema deberá derivar o permitir continuar mediante el comportamiento funcional responsable del cambio de titulación;
4. y cualquier información ya evaluada deberá conservarse únicamente cuando su conservación resulte funcionalmente justificada.

### 8.11. Antecedentes parcialmente aprovechables

Cuando solo una parte de los antecedentes del origen resulte válida y aplicable:

1. se utilizarán únicamente los antecedentes que hayan satisfecho las comprobaciones correspondientes;
2. el resto permanecerá en su contexto histórico;
3. no deberá producirse una decisión global de “copiar” o “no copiar” toda la participación;
4. y la trazabilidad deberá permitir conocer qué antecedente produjo cada efecto en el destino.

---

## 9. Excepciones

### 9.1. Alumno inexistente o no identificable

Si no puede identificarse inequívocamente al Alumno:

* no deberá ejecutarse el traslado;
* no deberá crearse un nuevo Alumno para resolver artificialmente la situación;
* no deberá crearse `AlumnoActa`;
* no deberá crearse `AlumnoActaTraslado`;
* y el `Gestor` deberá recibir el Resultado correspondiente.

### 9.2. AlumnoActa de origen inexistente

Si no existe una participación válida que pueda actuar como origen:

* el traslado no podrá continuar;
* no deberá fabricarse una participación histórica;
* y no deberá crearse `AlumnoActaTraslado`.

### 9.3. AlumnoActa de origen perteneciente a otro Alumno

Si la participación seleccionada como origen pertenece a otro Alumno:

* no deberá utilizarse como origen;
* no deberá modificarse para hacerla coincidir;
* no deberá relacionarse con la nueva participación;
* y el traslado deberá rechazarse o quedar sin realizar según corresponda.

### 9.4. Acta de destino inexistente

Si no existe el Acta de destino:

* no deberá crearse el nuevo `AlumnoActa`;
* no deberá crearse una referencia provisional ficticia;
* y el traslado no deberá considerarse realizado.

### 9.5. Origen y destino coincidentes

Si el Acta de origen y el Acta de destino son la misma:

* la operación no constituye un traslado entre Actas;
* no deberá crearse `AlumnoActaTraslado`;
* y deberá determinarse el comportamiento funcional realmente solicitado.

### 9.6. Otra actuación incompatible con CU-006

Si durante las comprobaciones se determina que la actuación solicitada corresponde funcionalmente a otro objetivo no desarrollado específicamente como flujo alternativo de `CU-006`, por ejemplo:

* incorporación ordinaria independiente;
* corrección de datos;
* modificación administrativa sin cambio real de Acta;
* u otro objetivo funcional diferente,

`CU-006` no deberá utilizarse como sustituto del caso o proceso responsable.

En este supuesto:

* no deberá continuarse artificialmente el traslado;
* no deberá crearse `AlumnoActaTraslado` para representar una actuación diferente;
* no deberán alterarse los datos existentes para hacerla parecer un traslado;
* y deberá determinarse `Traslado no realizado` dentro del alcance propio de `CU-006`.

El:

`cambio de titulación`

no se incluye en esta excepción porque dispone de tratamiento funcional específico en:

`§8.10 — Actuación que corresponde a cambio de titulación`.

La finalización de CU-006 por corresponder la solicitud a otro objetivo funcional no implica que dicho otro objetivo haya fallado.

### 9.7. Causa obligatoria inexistente o insuficiente

Cuando sea necesaria una causa válida y:

* no exista;
* no pueda identificarse;
* o resulte insuficiente

el traslado no deberá consolidarse.

### 9.8. Autorización insuficiente

Cuando la actuación requiera autorización y el `Gestor` no disponga de autorización efectiva suficiente:

* no deberá consolidarse el traslado;
* la ausencia de autorización no deberá corregirse degradando las reglas aplicables;
* y el Resultado deberá reflejar que la actuación no ha podido realizarse bajo dicho contexto.

### 9.9. Condiciones del destino no satisfechas

Cuando la incorporación al Acta de destino no resulte admisible conforme a las condiciones aplicables:

* no deberá consolidarse el traslado;
* no deberán alterarse las condiciones del destino para permitirlo artificialmente;
* y no deberá reinterpretarse la participación de origen para evitar la restricción.

### 9.10. Duplicidad funcional injustificada

Cuando ya exista un `AlumnoActa` que represente el mismo hecho funcional en el destino y la creación de otro resulte injustificada:

* no deberá crearse una nueva participación duplicada;
* no deberá generarse un nuevo `AlumnoActaTraslado` apoyado en dicha duplicidad;
* y deberá conservarse la situación previa.

### 9.11. Incoherencia entre origen y destino

No deberá consolidarse `AlumnoActaTraslado` cuando:

* origen y destino pertenezcan a Alumnos diferentes;
* correspondan a la misma Acta;
* no pueda identificarse uno de los extremos;
* la relación entre ambos sea contradictoria;
* o exista otra incoherencia funcional relevante.

### 9.12. Necesidad de modificar el AlumnoActa de origen

Si la única forma propuesta de efectuar el traslado exige:

* cambiar el Acta del origen;
* eliminarlo;
* sustituirlo;
* reescribir su histórico;
* o modificar sus hechos anteriores,

la operación deberá rechazarse como representación válida de `CU-006`.

### 9.13. Copia indiscriminada del origen

Si el recorrido pretende copiar automáticamente al destino toda la información asociada al `AlumnoActa` de origen:

* dicha actuación no deberá aceptarse;
* cada antecedente deberá tratarse según sus propias reglas;
* y el nuevo `AlumnoActa` deberá permanecer conceptualmente independiente.

### 9.14. Practica histórica tratada como nueva realización

No deberá generarse artificialmente un nuevo:

`AlumnoActaPractica`

para representar que una Practica anterior fue realizada en el Acta de destino.

La realización histórica deberá permanecer en el origen.

Cuando pueda producir efectos en el destino deberá utilizarse el mecanismo de reconocimiento correspondiente cuando resulte necesario.

### 9.15. Resultado histórico modificado

No deberá modificarse:

* contexto;
* valor;
* Fecha;
* procedencia;
* ni relación histórica

de un Resultado anterior para adaptarlo al nuevo `AlumnoActa`.

### 9.16. Requisito considerado satisfecho automáticamente

La satisfacción de un requisito o Prerrequisito en el origen no deberá provocar automáticamente que dicho requisito aparezca satisfecho en el destino.

Deberán comprobarse las condiciones aplicables al nuevo contexto.

### 9.17. Reconocimiento automático indebido

No deberá producirse un reconocimiento únicamente por:

* pertenecer el antecedente al mismo Alumno;
* proceder de un Acta del mismo Titulo;
* coincidir su denominación;
* coincidir su `Tipo`;
* o haber resultado válido anteriormente.

### 9.18. Documento no válido para el destino

Cuando un Documento:

* haya perdido vigencia;
* no resulte aplicable;
* no corresponda a la finalidad necesaria;
* o no aporte evidencia suficiente,

no deberá utilizarse para producir el efecto correspondiente en destino.

El Documento histórico deberá permanecer conservado en su contexto.

### 9.19. Modificación de Fechas históricas

No deberán modificarse las Fechas correspondientes a hechos del origen para adaptarlas al traslado.

En particular, la Fecha del traslado no deberá sustituir:

* Fecha de Practica;
* Fecha de Resultado;
* Fecha de Pago;
* Fecha de Documento;
* Fecha de reconocimiento;
* ni cualquier otra Fecha funcional histórica.

### 9.20. Situación académica copiada al destino

La situación académica del origen no deberá copiarse automáticamente al nuevo `AlumnoActa`.

La situación correspondiente al destino deberá determinarse conforme a sus propias condiciones.

### 9.21. Pago histórico trasladado mediante modificación

Los Pagos históricos no deberán:

* cambiarse de Acta;
* cambiarse de participación;
* cambiarse de contexto;
* ni reinterpretarse

para representar una consecuencia económica del traslado.

Cuando un hecho económico nuevo resulte necesario deberá crearse mediante el ámbito responsable y conservar la trazabilidad correspondiente.

### 9.22. Consecuencia económica sin trazabilidad

Cuando un importe, Pago o antecedente económico del origen produzca una consecuencia en el destino, no deberá consolidarse dicha consecuencia de forma que resulte imposible determinar su procedencia cuando esa relación sea funcionalmente necesaria.

### 9.23. Traslado no efectivo

Cuando el recorrido no llegue a producir efectividad:

* no deberá presentarse el traslado como realizado;
* deberán conservarse, cuando corresponda, los hechos previos necesarios para interpretar lo ocurrido;
* el histórico de origen deberá permanecer intacto;
* y las consecuencias dependientes de un traslado efectivo no deberán darse por producidas.

### 9.24. Falta de trazabilidad de antecedentes aprovechados

Cuando un antecedente del origen produzca efectos en destino y resulte necesario conocer su procedencia:

* deberá poder identificarse el antecedente correspondiente;
* no deberá dependerse únicamente de coincidencias actuales;
* y no deberá considerarse correctamente consolidado el aprovechamiento si dicha relación necesaria se ha perdido.

### 9.25. Dependencia exclusiva de Auditoria

No deberá utilizarse `Auditoria` como única fuente para reconstruir:

* Alumno;
* participación de origen;
* participación de destino;
* Actas implicadas;
* causa;
* Fechas;
* antecedentes considerados;
* elementos aprovechados;
* reconocimientos;
* Documentos;
* consecuencias económicas;
* ni demás hechos funcionales del traslado.

La información necesaria deberá conservarse mediante los conceptos funcionales responsables.

---

## 10. Postcondiciones

### 10.1. Traslado realizado satisfactoriamente

Cuando `CU-006` finalice con:

`Traslado realizado`

deberá existir una situación funcional coherente en la que:

* el Alumno siga representando la misma identidad académica;
* el `AlumnoActa` de origen continúe existiendo;
* el `AlumnoActa` de origen continúe relacionado con su Acta original;
* sus hechos históricos permanezcan conservados;
* exista un nuevo `AlumnoActa` correspondiente al Acta de destino;
* el nuevo `AlumnoActa` corresponda al mismo Alumno;
* origen y destino sean participaciones independientes;
* exista `AlumnoActaTraslado`;
* `AlumnoActaTraslado` permita identificar inequívocamente origen y destino;
* las Fechas funcionales necesarias queden conservadas;
* la causa o motivo quede conservada cuando resulte necesaria;
* el Estado quede conservado cuando se utilice;
* los Documentos relacionados conserven su contexto y procedencia;
* los antecedentes aprovechados hayan sido tratados conforme a las reglas aplicables;
* los reconocimientos necesarios permanezcan diferenciados del propio traslado;
* las consecuencias económicas, cuando existan, permanezcan diferenciadas de los hechos económicos históricos del origen;
* la situación académica del destino corresponda a su propio contexto cuando haya sido determinada;
* se haya determinado la efectividad del traslado;
* se haya comprobado posteriormente su coherencia global;
* se haya conservado la trazabilidad e histórico funcional necesarios;
* se haya determinado el Resultado `Traslado realizado`;
* y el `Gestor` pueda conocer dicho Resultado mediante la interacción ordinaria del caso.

La postcondición satisfactoria no implica:

* que todos los antecedentes del origen hayan sido aprovechados;
* que exista una situación académica concreta;
* que existan consecuencias económicas;
* ni que deba generarse una `Notificacion` o comunicación externa independiente.

### 10.2. Conservación obligatoria del origen

Tras un Resultado satisfactorio deberá seguir siendo posible reconstruir íntegramente la participación anterior.

Por tanto, el traslado no deberá haber provocado:

* eliminación del origen;
* sustitución;
* modificación de su Acta;
* reescritura de actividades;
* reescritura de prácticas;
* modificación de Resultados históricos;
* modificación de Fechas históricas;
* modificación de Pagos históricos;
* ni alteración artificial de su situación académica.

### 10.3. Nueva participación independiente

El `AlumnoActa` de destino deberá constituir una participación funcional propia.

No deberá poder interpretarse como:

* el mismo registro trasladado físicamente;
* una renominación del origen;
* una copia completa;
* ni una continuación técnica que haya destruido la identidad de la participación anterior.

### 10.4. Trazabilidad entre participaciones

Deberá conservarse:

`AlumnoActa de origen`

→ `AlumnoActaTraslado`

→ `AlumnoActa de destino`.

La relación deberá permitir reconstruir la dirección funcional del traslado.

La procedencia no deberá depender de comparar posteriormente valores similares de ambas participaciones.

### 10.5. Antecedentes aprovechados

Cuando se hayan utilizado antecedentes del origen deberá poder determinarse, cuando resulte funcionalmente necesario:

* cuál era el antecedente;
* dónde se produjo;
* cuándo se produjo;
* por qué continuaba siendo válido;
* a qué condición del destino resultó aplicable;
* si fue necesario reconocimiento;
* qué reconocimiento se realizó;
* y qué efecto produjo en el destino.

### 10.6. Traslado realizado sin antecedentes aprovechados

Un traslado podrá considerarse satisfactorio aunque ningún antecedente del origen haya resultado aprovechable, siempre que:

* el traslado sea funcionalmente válido;
* el nuevo `AlumnoActa` haya sido creado correctamente;
* exista `AlumnoActaTraslado`;
* se hayan determinado las condiciones propias del destino;
* y se satisfagan las demás condiciones necesarias.

### 10.7. Consecuencias económicas

Cuando existan consecuencias económicas:

* deberán conservarse mediante los conceptos funcionales del ámbito económico;
* deberán mantener trazabilidad con el traslado cuando resulte necesaria;
* y no deberán modificar retroactivamente los hechos económicos de origen.

Cuando no existan consecuencias económicas no deberá generarse ningún hecho económico artificial.

### 10.8. Situación académica

El traslado no deberá garantizar por sí mismo una situación académica concreta.

Cuando se haya determinado la situación académica del nuevo `AlumnoActa`, esta deberá derivar de:

* condiciones del Titulo;
* condiciones del Acta de destino;
* antecedentes válidamente aprovechados;
* reconocimientos;
* Fechas;
* Normativa;
* Resultados;
* y demás hechos aplicables.

La situación académica histórica del origen deberá permanecer diferenciada.

### 10.9. Traslado no realizado

Cuando el caso finalice sin traslado efectivo:

* no deberá presentarse como realizado;
* el `AlumnoActa` de origen deberá permanecer íntegro;
* no deberá existir una nueva participación definitiva injustificada;
* no deberá existir un `AlumnoActaTraslado` consolidado que represente falsamente un traslado efectivo;
* no deberán considerarse producidas consecuencias que dependan de la efectividad;
* y deberán conservarse únicamente los hechos previos cuya conservación resulte funcionalmente necesaria.

### 10.10. Histórico funcional

Tanto en el Resultado satisfactorio como cuando resulte necesario conservar información de una actuación no completada, el Sistema deberá permitir reconstruir suficientemente el significado funcional de los hechos producidos.

Dicha reconstrucción no deberá depender exclusivamente de:

`Auditoria`.

`Auditoria` podrá complementar la trazabilidad de las actuaciones, pero no sustituir:

* `AlumnoActa`;
* `AlumnoActaTraslado`;
* Fechas;
* Documentos;
* reconocimientos;
* consecuencias funcionales;
* ni los demás conceptos responsables del histórico.

---

## 11. Reglas de negocio relacionadas

### 11.1. Principio general

`CU-006 — Trasladar un Alumno entre Actas` deberá cumplir las reglas de negocio aplicables definidas en:

`DOM-002 — Reglas de negocio del dominio`.

Las reglas no se reproducen íntegramente en este caso de uso.

Su referencia deberá interpretarse conforme a:

* el objetivo funcional del caso;
* las condiciones concretas del traslado;
* la diferencia entre reglas directas y contextuales;
* y la responsabilidad documental de `DOM-002` como fuente canónica.

La regla nuclear del caso es:

`RN-ALU-004 — Traslado mediante AlumnoActaTraslado`.

Deberá interpretarse conjuntamente con:

`RN-ALU-005 — Trazabilidad de AlumnoActaTraslado`.

Ambas establecen el núcleo funcional según el cual:

* el `AlumnoActa` de origen se conserva;
* se crea un nuevo `AlumnoActa` para el destino;
* ambos corresponden al mismo Alumno;
* y la relación histórica entre ellos se representa mediante `AlumnoActaTraslado`.

### 11.2. Reglas directas nucleares

#### 11.2.1. RN-ALU-004 — Traslado mediante AlumnoActaTraslado

`RN-ALU-004` constituye la regla directa nuclear principal de `CU-006`.

Condiciona especialmente:

* el propósito;
* las condiciones de procedencia evaluadas durante el caso;
* el flujo principal;
* la creación de la participación de destino;
* la creación de `AlumnoActaTraslado`;
* las postcondiciones;
* y los criterios de aceptación.

El caso no deberá considerar realizado un traslado mediante:

* modificación del Acta del `AlumnoActa` de origen;
* sustitución de dicha participación;
* eliminación del origen;
* ni reinterpretación retroactiva.

La aplicación de `RN-ALU-004` no implica que todas las condiciones necesarias para realizar el traslado deban estar satisfechas antes de iniciar `CU-006`.

Dichas condiciones deberán comprobarse en el momento funcional correspondiente dentro del recorrido.

#### 11.2.2. RN-ALU-005 — Trazabilidad de AlumnoActaTraslado

`RN-ALU-005` constituye la segunda regla directa nuclear.

Todo traslado deberá permitir identificar inequívocamente:

* el `AlumnoActa` de origen;
* el `AlumnoActa` de destino.

Cuando resulte necesario deberá conservar además:

* motivo;
* Fechas;
* Estado;
* reconocimientos;
* Documento;
* observaciones;
* y demás circunstancias relevantes.

### 11.3. Reglas directas sobre participación e histórico académico

#### 11.3.1. RN-ALU-001 — Participación mediante AlumnoActa

El `AlumnoActa` de destino deberá constituir una nueva participación propia del Alumno.

No deberá reutilizarse el `AlumnoActa` de origen.

#### 11.3.2. RN-ALU-002 — Independencia de las participaciones

Origen y destino deberán mantenerse como participaciones funcionalmente independientes.

Una participación posterior no deberá sustituir ni modificar automáticamente una participación anterior.

#### 11.3.3. RN-ALU-003 — Conservación del historial académico

El conjunto formado por:

* los distintos `AlumnoActa`;
* `AlumnoActaTraslado`;
* y los hechos académicos asociados

deberá permitir reconstruir la evolución académica del Alumno.

`CU-006` deberá contribuir a dicha trazabilidad sin reescribir el histórico anterior.

### 11.4. Reglas directas sobre Normativa

Las siguientes reglas serán directas cuando la validez, autorización, condiciones o efectos del traslado dependan de Normativa:

* `RN-NOR-001 — Identificación de la Normativa aplicable`;
* `RN-NOR-002 — Aplicación de Normativa según vigencia y ámbito`;
* `RN-NOR-003 — Conservación de la referencia normativa`;
* `RN-NOR-004 — No retroactividad automática de cambios normativos`.

Estas reglas deberán permitir, cuando corresponda:

* determinar qué disposición resulta aplicable;
* comprobar su vigencia;
* comprobar sus ámbitos;
* conservar o reconstruir la referencia normativa utilizada;
* y evitar que cambios normativos posteriores alteren automáticamente el significado histórico del traslado.

### 11.5. Reglas directas sobre Fechas

#### 11.5.1. RN-CAL-001 — Conservación de Fechas funcionales

Las Fechas necesarias para interpretar el traslado deberán conservarse mediante los mecanismos funcionales correspondientes.

Podrán existir, entre otras:

* Fecha de solicitud;
* Fecha de autorización;
* Fecha de resolución;
* Fecha de efectividad;
* Fecha de cancelación;
* y demás momentos funcionales relevantes.

#### 11.5.2. RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

Especialmente:

* Fecha de creación técnica no equivale a Fecha de solicitud;
* Fecha de modificación técnica no equivale a Fecha de autorización;
* ni una marca temporal de persistencia equivale automáticamente a Fecha de efectividad.

### 11.6. Reglas directas sobre Documento

#### 11.6.1. RN-DOC-001 — Conservación de Documento necesario

Cuando alguna actuación del traslado requiera soporte documental deberá conservarse el Documento necesario para:

* justificar;
* acreditar;
* autorizar;
* documentar;
* o reconstruir

la actuación correspondiente.

#### 11.6.2. RN-DOC-002 — Documento asociado a su contexto

Todo Documento relacionado con el traslado deberá mantenerse asociado al contexto funcional correspondiente.

La existencia de un Documento no deberá implicar automáticamente:

* autorización;
* aprobación;
* vigencia;
* reconocimiento;
* ni efectividad.

### 11.7. Regla directa sobre consecuencias económicas

`RN-ECO-009 — Efectos económicos de AlumnoActaTraslado`

será aplicable cuando el traslado produzca consecuencias económicas.

En ese caso deberán determinarse y conservarse los nuevos hechos económicos necesarios sin modificar retroactivamente los hechos correspondientes al `AlumnoActa` de origen.

Las:

* compensaciones;
* devoluciones;
* diferencias;
* ajustes;
* nuevas obligaciones;
* Pagos;
* y demás consecuencias admitidas

deberán permanecer suficientemente trazables.

### 11.8. Reglas directas sobre histórico y trazabilidad

#### 11.8.1. RN-AUD-001 — Conservación del histórico funcional

Los cambios posteriores no deberán alterar automáticamente el significado histórico del traslado ni de sus participaciones relacionadas.

#### 11.8.2. RN-AUD-002 — Histórico funcional independiente de Auditoria

La reconstrucción funcional de:

* origen;
* destino;
* causa;
* Fechas;
* reconocimientos;
* Documentos;
* antecedentes aprovechados;
* y consecuencias

no deberá depender exclusivamente de `Auditoria`.

#### 11.8.3. RN-AUD-005 — Conservación de origen y destino funcional

Cuando una situación del destino derive de un antecedente del origen deberá conservarse la relación necesaria entre:

* antecedente;
* decisión o transformación funcional;
* y Resultado.

Esta regla resulta especialmente relevante para:

* `AlumnoActaTraslado`;
* antecedentes aprovechados;
* reconocimientos;
* y consecuencias derivadas.

### 11.9. Síntesis de reglas directas

Se consideran reglas directas de `CU-006`:

| Regla | Función dentro de `CU-006` |
| -------------- | --------------------------------------------------------------- |
| `RN-ALU-004` | Representar el traslado mediante `AlumnoActaTraslado` |
| `RN-ALU-005` | Conservar la trazabilidad específica del traslado |
| `RN-ALU-001` | Crear una participación propia en el Acta de destino |
| `RN-ALU-002` | Mantener independientes las participaciones |
| `RN-ALU-003` | Conservar el historial académico |
| `RN-NOR-001` | Determinar la Normativa aplicable cuando corresponda |
| `RN-NOR-002` | Aplicar Normativa según vigencia y ámbito |
| `RN-NOR-003` | Conservar la referencia normativa |
| `RN-NOR-004` | Evitar retroactividad automática de cambios normativos |
| `RN-CAL-001` | Conservar las Fechas funcionales |
| `RN-CAL-002` | Diferenciar Fecha funcional y marca temporal técnica |
| `RN-DOC-001` | Conservar Documento cuando resulte necesario |
| `RN-DOC-002` | Relacionar Documento con su contexto |
| `RN-ECO-009` | Conservar las consecuencias económicas del traslado |
| `RN-AUD-001` | Conservar el histórico funcional |
| `RN-AUD-002` | Mantener el histórico independiente de Auditoria |
| `RN-AUD-005` | Conservar la relación entre antecedente y Resultado funcional |

Se determinan:

**17 reglas de negocio directas.**

Deberán distinguirse:

**Reglas directas estructurales**

* `RN-ALU-004`;
* `RN-ALU-005`;
* `RN-ALU-001`;
* `RN-ALU-002`;
* `RN-ALU-003`;
* `RN-CAL-001`;
* `RN-CAL-002`;
* `RN-AUD-001`;
* `RN-AUD-002`;
* `RN-AUD-005`.

**Reglas directas condicionadas**

* `RN-NOR-001`;
* `RN-NOR-002`;
* `RN-NOR-003`;
* `RN-NOR-004`;
* `RN-DOC-001`;
* `RN-DOC-002`;
* `RN-ECO-009`.

### 11.10. Reglas contextuales

Podrán resultar además aplicables, según el recorrido concreto:

* `RN-ALU-006 — Cambio de titulación`;
* `RN-ALU-008 — Reconocimiento de antecedentes del Alumno`;
* `RN-ALU-009 — Conservación de la procedencia del reconocimiento`;
* `RN-PRA-006 — Reconocimiento de una realización anterior`;
* `RN-PRA-007 — Trazabilidad del reconocimiento de Practica`;
* `RN-ALU-012 — Determinación de la situación académica final`;
* `RN-DOC-003 — Acreditación documental de requisito`;
* `RN-DOC-006 — Vigencia documental`;
* `RN-AUD-006 — Trazabilidad de requisitos satisfechos`;
* `RN-AUD-007 — Trazabilidad de reconocimientos`;
* `RN-SEG-001 — Autorización efectiva`.

Estas reglas no deberán convertirse automáticamente en responsabilidad directa completa de `CU-006`.

Su finalidad es:

* delimitar el traslado frente a otros objetivos;
* condicionar determinadas decisiones;
* permitir utilizar Resultados de otros procesos;
* y conservar la coherencia transversal.

### 11.11. Criterio de frontera de las reglas

Las reglas relacionadas con `CU-006` deberán interpretarse conforme al siguiente principio:

**el traslado conserva dos participaciones académicas distintas del mismo Alumno y establece una relación histórica explícita entre ellas; cualquier reutilización de hechos del origen constituye una consecuencia adicional y trazable, no una copia de la participación anterior.**

Por tanto:

* origen y destino son `AlumnoActa` diferentes;
* ambos corresponden al mismo Alumno;
* el origen no se modifica;
* el destino no constituye una copia indiscriminada;
* `AlumnoActaTraslado` no equivale a reconocimiento;
* antecedente válido no equivale automáticamente a antecedente aplicable;
* antecedente aplicable no equivale automáticamente a antecedente reconocido;
* Practica histórica no equivale a nueva realización;
* Resultado histórico no equivale a Resultado obtenido en destino;
* requisito satisfecho en origen no equivale automáticamente a requisito satisfecho en destino;
* Documento existente no equivale automáticamente a Documento válido en destino;
* Pago histórico no equivale a nueva obligación económica;
* situación académica de origen no equivale a situación académica de destino;
* cambio de Acta no equivale a cambio de titulación;
* y `Auditoria` no sustituye el histórico funcional.

---

## 12. Requisitos funcionales relacionados

### 12.1. Requisito nuclear

El requisito funcional nuclear de `CU-006` es:

`RF-ALU-002 — Gestionar un traslado entre Actas conservando su trazabilidad`.

`CU-006` constituye una materialización directa de dicha capacidad.

El caso deberá permitir:

* trasladar un Alumno desde un Acta de origen a un Acta de destino;
* conservar el `AlumnoActa` de origen;
* crear y conservar el `AlumnoActa` de destino;
* relacionar ambas participaciones mediante `AlumnoActaTraslado`;
* garantizar que ambas corresponden al mismo Alumno;
* conservar motivo, Fechas, Estado, reconocimientos, Documento y demás circunstancias cuando resulte necesario;
* y evitar que el traslado se represente mediante modificación retroactiva del origen.

### 12.2. RF-ALU-001 — Mantener las participaciones y el historial académico de un Alumno

`RF-ALU-001` dispone de cobertura directa dentro de `CU-006`.

El caso contribuye a su cumplimiento al garantizar que:

* cada participación permanece representada mediante su propio `AlumnoActa`;
* origen y destino se conservan de forma independiente;
* una participación posterior no sustituye a la anterior;
* y la trayectoria del Alumno puede reconstruirse mediante las distintas participaciones y sus relaciones.

### 12.3. RF-NOR-001 — Determinar la Normativa aplicable

`RF-NOR-001` constituye un requisito directo condicionado.

Deberá aplicarse cuando:

* la posibilidad del traslado;
* la autorización;
* sus condiciones;
* la utilización de antecedentes;
* o sus efectos

dependan de Normativa.

### 12.4. RF-NOR-002 — Conservar el contexto normativo histórico

`RF-NOR-002` constituye un requisito directo condicionado.

Cuando el significado histórico del traslado dependa de Normativa deberá poder conservarse o reconstruirse el contexto normativo que justificó:

* la actuación;
* una condición;
* una autorización;
* una decisión;
* o una consecuencia relevante.

### 12.5. RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` dispone de cobertura directa.

Las Fechas funcionales del traslado deberán representarse mediante:

`Fecha`

cuando resulte necesario conservar su significado funcional.

Las marcas temporales técnicas no deberán sustituirlas.

### 12.6. RF-DOC-001 — Conservar el Documento necesario y su soporte

`RF-DOC-001` constituye un requisito directo condicionado.

Cuando alguna actuación del traslado requiera soporte documental deberá poder conservarse el Documento correspondiente.

### 12.7. RF-DOC-002 — Relacionar y validar un Documento en su contexto funcional

`RF-DOC-002` constituye un requisito directo condicionado.

Todo Documento utilizado deberá:

* permanecer relacionado con su contexto;
* conservar su procedencia;
* y ser validado respecto de la finalidad para la que pretende utilizarse.

### 12.8. RF-ECO-007 — Gestionar las consecuencias económicas de un traslado entre Actas

`RF-ECO-007` constituye un requisito directo condicionado.

Cuando el traslado produzca consecuencias económicas, `CU-006` deberá permitir identificar su existencia y utilizar el comportamiento funcional económico correspondiente.

La nueva situación económica no deberá:

* eliminar;
* modificar;
* ni reinterpretar retroactivamente

los hechos económicos asociados al origen.

### 12.9. RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` dispone de cobertura directa y nuclear.

El traslado deberá conservar suficiente información funcional para poder interpretarse aunque posteriormente cambien:

* Actas;
* condiciones;
* Normativa;
* reconocimientos;
* Documentos;
* situación académica;
* condiciones económicas;
* Configuracion;
* u otros elementos relacionados.

### 12.10. RF-AUD-003 — Conservar la relación entre antecedente y resultado funcional

`RF-AUD-003` dispone de cobertura directa y nuclear.

Cuando una situación del destino derive de un antecedente deberá conservarse la relación necesaria entre:

* el antecedente de origen;
* y el Resultado o situación funcional derivada.

### 12.11. Síntesis de requisitos directos

Se consideran requisitos funcionales directos de `CU-006`:

| Requisito | Naturaleza dentro de `CU-006` |
| -------------- | ------------------------------- |
| `RF-ALU-002` | Directo y nuclear |
| `RF-ALU-001` | Directo y nuclear |
| `RF-NOR-001` | Directo condicionado |
| `RF-NOR-002` | Directo condicionado |
| `RF-CAL-001` | Directo estructural |
| `RF-DOC-001` | Directo condicionado |
| `RF-DOC-002` | Directo condicionado |
| `RF-ECO-007` | Directo condicionado |
| `RF-AUD-001` | Directo y nuclear |
| `RF-AUD-003` | Directo y nuclear |

Se determinan:

**10 requisitos funcionales directos.**

Deberán distinguirse:

**Requisitos directos estructurales**

* `RF-ALU-002`;
* `RF-ALU-001`;
* `RF-CAL-001`;
* `RF-AUD-001`;
* `RF-AUD-003`.

**Requisitos directos condicionados**

* `RF-NOR-001`;
* `RF-NOR-002`;
* `RF-DOC-001`;
* `RF-DOC-002`;
* `RF-ECO-007`.

### 12.12. Requisitos contextuales

Podrán resultar además aplicables, según el recorrido concreto:

* `RF-ALU-003 — Gestionar un cambio de titulación`;
* `RF-ALU-004 — Reconocer antecedentes válidos conservando su procedencia`;
* `RF-PRA-006 — Reconocer una Practica anterior conservando su trazabilidad`;
* `RF-ALU-006 — Determinar la situación académica final de un AlumnoActa`;
* `RF-DOC-003 — Determinar la evidencia necesaria para acreditar un requisito`;
* `RF-DOC-004 — Validar la vigencia de una acreditación documental`;
* `RF-AUD-004 — Conservar evidencia suficiente del cumplimiento de requisitos`;
* `RF-SEG-001 — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol`.

Su aplicación deberá mantenerse diferenciada de la responsabilidad directa de `CU-006`.

En particular, cuando el traslado constituya una operación protegida, `CU-006` deberá utilizar la autorización efectiva determinada conforme a:

`RF-SEG-001`.

Esta utilización no convierte en responsabilidad propia de `CU-006`:

* gestionar `UsuarioRol`;
* gestionar `Rol`;
* gestionar `PermisoRol`;
* gestionar `Permiso`;
* asignar o retirar Roles;
* asignar o retirar Permisos;
* determinar técnicamente los mecanismos de autenticación;
* ni gestionar el modelo general de seguridad.

Deberán mantenerse diferenciados:

`Gestor`

→ actor funcional que persigue el objetivo del caso de uso;

`Usuario`

→ identidad de acceso utilizada cuando corresponda;

`autorización efectiva`

→ determinación de que el Usuario puede intentar realizar la operación protegida conforme a sus asignaciones de seguridad aplicables;

y:

`validez funcional del traslado`

→ determinación de que el traslado concreto satisface las reglas, Normativa y condiciones funcionales aplicables.

Por tanto:

**Usuario válido**

no implica:

**autorización efectiva suficiente**;

y:

**autorización efectiva suficiente**

no implica:

**traslado funcionalmente válido**.

### 12.13. Requisitos fuera de la cobertura directa

No deberán considerarse requisitos cubiertos directamente por `CU-006` aquellos cuyo objetivo principal sea:

* definir o modificar las condiciones generales de un Titulo;
* preparar o configurar un Acta;
* realizar una incorporación ordinaria independiente;
* realizar una Practica;
* registrar un Resultado nuevo;
* gestionar una convocatoria de Examen;
* reconocer antecedentes como objetivo independiente;
* acreditar evidencia como objetivo independiente;
* determinar completamente la situación académica;
* ejecutar un cambio de titulación;
* gestionar completamente ObligacionesEconomicas y Pagos;
* realizar contabilidad;
* gestionar comunicaciones;
* planificar actividades;
* gestionar recursos;
* gestionar Desplazamientos;
* emitir el Titulo;
* ni cerrar un Acta.

`CU-006` podrá:

* provocar;
* requerir;
* consumir;
* o utilizar

Resultados pertenecientes a estos ámbitos sin asumir por ello su responsabilidad funcional completa.

---

## 13. Procesos relacionados

### 13.1. PRC-008 — Trasladar un Alumno entre Actas

El proceso principal de `CU-006` es:

`PRC-008 — Trasladar un Alumno entre Actas`.

`CU-006` materializa como objetivo de interacción con el Sistema una parte central del recorrido definido por dicho proceso.

Deberán mantenerse diferenciados:

`PRC-008`

→ recorrido funcional amplio del traslado;

y:

`CU-006`

→ objetivo funcional perseguido por el `Gestor` mediante su interacción con el Sistema.

No existe obligación de correspondencia uno a uno entre todos los pasos del proceso y todos los pasos del caso de uso.

### 13.2. PRC-003 — Incorporar un Alumno a un Acta

`PRC-003` regula la incorporación ordinaria de un Alumno a un Acta mediante `AlumnoActa`.

`CU-006` también crea un nuevo `AlumnoActa`, pero dicha creación se produce como consecuencia del traslado.

Deberán diferenciarse:

**incorporación ordinaria**

de:

**participación de destino creada por traslado**.

La participación creada mediante `CU-006` deberá conservar relación histórica con la participación de origen mediante:

`AlumnoActaTraslado`.

### 13.3. PRC-005 — Reconocer antecedentes académicos

Cuando un antecedente del origen deba producir efectos en el destino y resulte necesario reconocimiento deberá intervenir:

`PRC-005 — Reconocer antecedentes académicos`.

`CU-006` deberá:

* identificar el antecedente potencialmente aprovechable;
* determinar que puede requerir reconocimiento;
* utilizar el Resultado de dicho proceso;
* y conservar la relación necesaria entre antecedente, reconocimiento y efecto.

No deberá crear reconocimientos implícitos.

### 13.4. PRC-007 — Determinar la situación académica de un AlumnoActa

Cuando corresponda determinar la situación académica del nuevo `AlumnoActa` deberá intervenir:

`PRC-007 — Determinar la situación académica de un AlumnoActa`.

`CU-006` crea el nuevo contexto académico.

`PRC-007` determina la situación académica conforme a dicho contexto.

La situación del origen deberá permanecer histórica e independiente.

### 13.5. PRC-009 — Gestionar un cambio de titulación

`PRC-009` constituye una frontera funcional fundamental.

Cuando el cambio implique una titulación diferente deberá utilizarse:

`PRC-009 — Gestionar un cambio de titulación`.

No deberá utilizarse `CU-006` ni `AlumnoActaTraslado` para ocultar una actuación que funcionalmente constituya un cambio de Titulo.

### 13.6. PRC-013 — Acreditar un requisito mediante evidencia

Cuando la utilización de un antecedente dependa de evidencia suficiente podrá intervenir:

`PRC-013 — Acreditar un requisito mediante evidencia`.

Deberán mantenerse diferenciados:

* traslado;
* acreditación;
* reconocimiento;
* y cumplimiento del requisito.

### 13.7. PRC-015 — Gestionar obligaciones económicas y Pagos

Cuando el traslado produzca consecuencias económicas deberá intervenir:

`PRC-015 — Gestionar obligaciones económicas y Pagos`.

`CU-006` deberá identificar la existencia de la consecuencia y conservar su relación con el traslado cuando corresponda.

La gestión económica detallada permanecerá bajo responsabilidad de `PRC-015`.

### 13.8. PRC-017 — Cerrar un Acta

El cierre de un Acta y el traslado de un Alumno son procesos distintos.

El cierre del Acta de origen no deberá:

* eliminar la participación histórica;
* eliminar `AlumnoActaTraslado`;
* trasladar automáticamente la situación académica;
* ni reinterpretar un traslado ya producido.

Del mismo modo, el traslado de un Alumno no deberá implicar por sí mismo el cierre del Acta.

### 13.9. Relación entre procesos y caso de uso

La relación con los procesos citados no implica automáticamente:

* `<<include>>`;
* `<<extend>>`;
* generalización;
* dependencia UML;
* ni necesidad de crear un caso de uso adicional.

Las relaciones funcionales y documentales identificadas en esta sección han sido contrastadas posteriormente en:

`§17 — Relaciones con otros casos de uso`.

Dicho contraste no ha identificado actualmente ninguna relación UML obligatoria:

* `<<include>>`;
* `<<extend>>`;
* ni generalización

entre `CU-006` y otro caso de uso.

Esto no significa que los objetivos relacionados carezcan de vínculo funcional.

Significa que, en el estado actual del catálogo, su relación:

* documental;
* de trazabilidad;
* de utilización de Resultados;
* de consecuencia;
* o de secuencia funcional

no aporta por sí sola justificación suficiente para introducir una relación UML entre casos de uso.

Cuando en el futuro exista nueva evidencia funcional o se consoliden nuevos casos relacionados deberá revisarse únicamente la relación afectada.

No deberá reinterpretarse retrospectivamente la relación entre procesos como una relación UML que no haya sido justificada expresamente.

---

## 14. Auditoría

### 14.1. Principio general

Las actuaciones relevantes de `CU-006` podrán quedar registradas mediante:

`Auditoria`

conforme a las reglas generales aplicables.

La auditoría podrá complementar la trazabilidad de:

* solicitudes;
* decisiones;
* autorizaciones;
* creación de la participación de destino;
* creación de `AlumnoActaTraslado`;
* reconocimientos;
* cambios de Estado;
* determinación de efectividad;
* y demás actuaciones relevantes.

### 14.2. Auditoria no sustituye el histórico funcional

Deberá mantenerse:

**Auditoria complementa la trazabilidad**

y no:

**Auditoria constituye el traslado**.

La existencia de un registro de Auditoria no sustituye:

* `AlumnoActa` de origen;
* `AlumnoActa` de destino;
* `AlumnoActaTraslado`;
* Fechas funcionales;
* motivo;
* Estado;
* Documento;
* reconocimientos;
* antecedentes aprovechados;
* consecuencias académicas;
* ni consecuencias económicas.

### 14.3. Reconstrucción independiente

Deberá poder reconstruirse funcionalmente:

* qué Alumno fue trasladado;
* desde qué participación;
* hacia qué participación;
* entre qué Actas;
* cuándo;
* por qué;
* con qué antecedentes;
* con qué reconocimientos;
* con qué Documentos;
* y con qué consecuencias

sin depender exclusivamente de `Auditoria`.

### 14.4. Usuario actor

Cuando resulte necesario conservar quién realizó una actuación deberá mantenerse la relación con el:

`Usuario`

que actuó bajo el contexto funcional correspondiente.

La conservación del Usuario actor no convierte:

`Usuario`

en sustituto del actor UML:

`Gestor`.

Deberá mantenerse diferenciada:

* identidad de acceso;
* función del actor;
* autorización;
* actuación realizada;
* y Resultado funcional.

---

## 15. Notificaciones y comunicaciones

### 15.1. Ausencia de comunicación directa definida

Las fuentes responsables actuales de `CU-006` no establecen una comunicación o Notificacion como parte directa y universal del traslado entre Actas.

Por tanto, `CU-006` no deberá introducir como comportamiento obligatorio:

* comunicación al Alumno;
* comunicación a otro interesado;
* creación de `Notificacion`;
* selección de canal;
* confirmación de entrega;
* ni Resultado específico de comunicación.

### 15.2. Información del Resultado al actor principal

El `Gestor`, como actor principal, deberá poder conocer el Resultado funcional de la interacción necesaria para perseguir el objetivo del caso.

Esta información forma parte de la interacción ordinaria entre:

`Gestor`

y:

`Sistema`

y no implica por sí misma la existencia de una comunicación funcional independiente ni de una `Notificacion`.

### 15.3. Posible evolución posterior

Si posteriormente una regla, requisito, proceso o caso de uso responsable establece que determinados traslados deben originar una comunicación o Notificacion, deberá revisarse su relación con `CU-006`.

Dicha incorporación no deberá anticiparse mientras las fuentes responsables no definan suficientemente:

* finalidad;
* destinatario;
* obligatoriedad;
* momento funcional;
* Resultado;
* y relación con el traslado.

La ausencia actual de una comunicación específica no modifica el Resultado funcional definido para `CU-006`.

---

## 16. Conceptos del dominio implicados

### 16.1. Alumno

`Alumno` representa la identidad académica común a las distintas participaciones.

El traslado:

* no crea un nuevo Alumno;
* no sustituye al Alumno;
* ni divide artificialmente su identidad.

El mismo Alumno deberá estar relacionado con:

* el `AlumnoActa` de origen;
* y el `AlumnoActa` de destino.

### 16.2. AlumnoActa

`AlumnoActa` representa una participación concreta del Alumno en un Acta.

En `CU-006` deberán existir conceptualmente:

`AlumnoActa de origen`

y:

`AlumnoActa de destino`.

Ambos son instancias funcionalmente diferentes.

La relación con el Acta forma parte del significado del `AlumnoActa`.

Por tanto, no deberá modificarse el Acta del origen para simular el traslado.

### 16.3. AlumnoActa de origen

Representa la participación histórica anterior.

Deberá conservar:

* su Acta;
* sus actividades;
* prácticas;
* Resultados;
* Fechas;
* Documentos;
* reconocimientos;
* hechos económicos;
* situación académica;
* y demás información propia.

El traslado no deberá reescribir dichos hechos.

### 16.4. AlumnoActa de destino

Representa la nueva participación del mismo Alumno en el Acta de destino.

Deberá:

* disponer de identidad funcional propia;
* responder al nuevo contexto;
* conservar únicamente los efectos válidamente derivados de antecedentes;
* y mantener diferenciados los hechos producidos directamente en destino de los hechos procedentes del origen.

### 16.5. AlumnoActaTraslado

`AlumnoActaTraslado` constituye el concepto central que representa la relación histórica entre:

* `AlumnoActa` de origen;
* y `AlumnoActa` de destino.

Deberá permitir identificar ambos extremos de forma inequívoca.

No deberá confundirse con:

* reconocimiento;
* autorización;
* Resultado;
* Estado;
* Documento;
* ni Auditoria.

### 16.6. Acta de origen

El Acta de origen constituye el contexto académico al que pertenece la participación histórica anterior.

No deberá modificarse como consecuencia del traslado individual del Alumno.

### 16.7. Acta de destino

El Acta de destino constituye el nuevo contexto académico.

La nueva participación deberá ajustarse a:

* sus condiciones;
* Fechas;
* Estado;
* Normativa;
* configuración aplicable;
* y demás circunstancias relevantes.

### 16.8. Gestor

`Gestor` representa el actor funcional que persigue el objetivo principal de `CU-006`.

No deberá confundirse con:

* `Usuario`;
* `Alumno`;
* `Administrador del Sistema`;
* `Coordinador de formación`;
* ni demás actores funcionalmente diferenciados.

La autorización concreta del Gestor deberá mantenerse diferenciada de su identidad funcional como actor.

### 16.9. Usuario

`Usuario` representa la identidad de acceso cuando el actor utiliza una cuenta del Sistema.

Puede conservarse como Usuario actor de determinadas actuaciones cuando resulte necesario.

No deberá interpretarse automáticamente como actor principal del caso.

### 16.10. Motivo

El motivo representa la causa funcional del traslado cuando resulte necesario conservarla.

No se establece en `CU-006` un catálogo cerrado de motivos.

El motivo no sustituye:

* autorización;
* Fecha;
* Estado;
* ni efectividad.

### 16.11. Fecha

`Fecha` deberá utilizarse para representar hechos temporales funcionales del traslado cuando corresponda.

Podrán existir, entre otros:

* Fecha de solicitud;
* Fecha de autorización;
* Fecha de resolución;
* Fecha de efectividad;
* Fecha de cancelación;
* y otros momentos funcionales relevantes.

Cada Fecha deberá:

* corresponder al concepto funcional al que pertenezca;
* clasificarse mediante `Tipo`;
* conservar el significado funcional del hecho temporal;
* permitir la precisión necesaria, incluida fecha y hora cuando corresponda;
* y conservar el histórico necesario cuando existan varios hechos temporales relevantes.

Una misma instancia o relación del dominio podrá disponer de varias Fechas cuando representen hechos funcionales diferentes.

También podrán existir varias Fechas del mismo Tipo cuando correspondan a hechos históricos distintos y las reglas del contexto lo permitan.

Las Fechas asociadas específicamente al traslado podrán relacionarse con:

`AlumnoActaTraslado`

cuando este sea el concepto responsable del hecho temporal.

No deberán utilizarse como sustituto de las Fechas funcionales:

* marcas de creación técnica;
* marcas de modificación;
* timestamps de persistencia;
* marcas de auditoría;
* ni otros datos temporales cuyo significado sea exclusivamente técnico.

La existencia de una Fecha no determina por sí misma:

* Estado;
* autorización;
* reconocimiento;
* efectividad;
* ni Resultado funcional.

### 16.12. Estado

`Estado` podrá utilizarse para representar la situación funcional de:

`AlumnoActaTraslado`

cuando resulte necesario conforme a las reglas aplicables.

Los valores concretos de Estado deberán proceder de la fuente responsable y podrán clasificarse mediante:

`Tipo`

cuando corresponda.

`CU-006` no establece por sí mismo un catálogo cerrado de Estados para `AlumnoActaTraslado`.

Estado deberá mantenerse diferenciado de:

* Resultado;
* Fecha;
* causa o motivo;
* autorización;
* efectividad;
* reconocimiento;
* situación académica;
* y demás hechos funcionales que dispongan de significado propio.

Especialmente:

`Estado`

no deberá utilizarse como sustituto de:

`Traslado realizado`

o:

`Traslado no realizado`.

Estos últimos constituyen Resultados funcionales del caso de uso y no valores de Estado inferidos automáticamente.

Del mismo modo, una narración temporal como:

* solicitado;
* en comprobación;
* preparado;
* pendiente de una actuación;
* o cualquier otra fase descriptiva

no deberá convertirse automáticamente en un valor de Estado si la fuente responsable no lo ha establecido como tal.

### 16.13. Documento

`Documento` podrá intervenir como:

* solicitud;
* autorización;
* resolución;
* justificante;
* evidencia;
* Documento aportado por el Alumno;
* Documento administrativo;
* u otro soporte funcional.

Su existencia no implica automáticamente la validez ni efectividad del traslado.

### 16.14. Antecedente

Un antecedente representa un hecho del contexto de origen que puede resultar relevante para el destino.

Podrá corresponder, entre otros, a:

* Practica;
* Resultado;
* requisito satisfecho;
* Prerrequisito;
* Documento;
* acreditación;
* reconocimiento médico;
* formación completada;
* Pago;
* importe;
* u otro hecho válido.

La condición de antecedente no implica automáticamente aprovechamiento.

### 16.15. Reconocimiento

`Reconocimiento` representa la decisión funcional mediante la que un antecedente puede producir efectos en un contexto posterior cuando las reglas lo exijan.

Deberá mantenerse:

`AlumnoActaTraslado`

→ relación entre participaciones;

y:

`Reconocimiento`

→ decisión sobre utilización de un antecedente.

Ambos conceptos no son equivalentes.

### 16.16. Practica

Una Practica realizada en el origen permanece asociada a su realización histórica.

Cuando produzca efectos en destino deberá conservarse su procedencia y utilizarse reconocimiento cuando corresponda.

No deberá crearse una realización ficticia en el destino.

### 16.17. Resultado

Los Resultados históricos deberán permanecer asociados al contexto donde fueron obtenidos.

Cuando resulten utilizables en destino deberá conservarse su procedencia.

No deberán modificarse para aparentar que fueron obtenidos dentro del nuevo contexto.

### 16.18. Requisito y Prerrequisito

Los requisitos y Prerrequisitos del destino deberán determinarse conforme al nuevo contexto.

El cumplimiento anterior no implica automáticamente cumplimiento posterior.

Cuando un antecedente permita justificar una condición deberán considerarse:

* equivalencia;
* validez;
* aplicabilidad;
* vigencia;
* temporalidad;
* acreditación;
* reconocimiento;
* y Normativa.

### 16.19. Situación académica

Cada `AlumnoActa` deberá conservar su propia situación académica.

La situación de origen y la de destino deberán mantenerse diferenciadas.

El traslado podrá provocar una nueva determinación de la situación del destino, pero no deberá copiar automáticamente la situación anterior.

### 16.20. ObligacionEconomica, Pago, ApunteContable y ApunteCausante

Cuando el traslado produzca consecuencias económicas podrán intervenir, según corresponda:

* `ObligacionEconomica`;
* `Pago`;
* `PagoObligacion`;
* `ApunteContable`;
* `ApunteCausante`;
* compensaciones;
* devoluciones;
* ajustes;
* diferencias;
* y demás hechos económicos admitidos por el modelo vigente.

Estos conceptos deberán mantener sus responsabilidades diferenciadas.

`ObligacionEconomica`

representa una obligación económica que debe ser satisfecha.

`Pago`

representa el hecho funcional mediante el que una o varias obligaciones resultan total o parcialmente satisfechas.

`PagoObligacion`

permite representar la aplicación total o parcial de un Pago a una ObligacionEconomica cuando corresponda.

`ApunteContable`

representa un movimiento económico interno cuando dicho registro resulte aplicable.

`ApunteCausante`

permite conservar la relación entre un ApunteContable y el hecho funcional que explica su origen o finalidad.

La existencia de una consecuencia económica del traslado no implica automáticamente que deban existir todos estos conceptos.

En particular:

* una nueva ObligacionEconomica no implica que exista ya un Pago;
* un Pago no implica necesariamente un ApunteContable;
* un Pago externo podrá no producir movimiento contable interno;
* una devolución no deberá eliminar el Pago original;
* una compensación o ajuste no deberá reescribir retroactivamente el hecho económico anterior;
* y los hechos económicos del `AlumnoActa` de origen deberán permanecer inalterados.

Cuando las consecuencias económicas deriven específicamente del traslado deberá conservarse, cuando resulte necesario, su relación trazable con:

`AlumnoActaTraslado`.

La gestión económica detallada continuará perteneciendo al ámbito y procesos económicos responsables y no deberá absorberse dentro de `CU-006`.

### 16.21. Normativa

`Normativa` podrá condicionar:

* procedencia del traslado;
* autorización;
* Fechas;
* reconocimiento;
* validez de antecedentes;
* consecuencias;
* y demás condiciones.

Cuando resulte relevante deberá poder conservarse o reconstruirse el contexto normativo aplicable.

### 16.22. Auditoria

`Auditoria` constituye un mecanismo complementario de trazabilidad.

No representa:

* el traslado;
* su relación origen-destino;
* ni su histórico funcional completo.

No deberá convertirse en actor UML de `CU-006`.

### 16.23. Histórico funcional

El histórico funcional constituye la capacidad de reconstruir posteriormente:

* situación previa;
* causa;
* participantes;
* origen;
* destino;
* Fechas;
* antecedentes;
* reconocimientos;
* consecuencias;
* y evolución posterior.

Deberá conservarse mediante los conceptos funcionales responsables y no exclusivamente mediante `Auditoria`.

### 16.24. Traslados sucesivos

Un Alumno podrá participar en varios traslados a lo largo de su trayectoria cuando las reglas aplicables lo permitan.

Cada traslado deberá conservar:

* su propio origen;
* su propio destino;
* sus propias Fechas;
* su motivo;
* sus consecuencias;
* y su propio `AlumnoActaTraslado`.

Un traslado posterior no deberá eliminar ni sustituir un traslado anterior.

La cadena resultante deberá permitir reconstruir la evolución académica completa del Alumno.

---

## 17. Relaciones con otros casos de uso

### 17.1. Principio general

`CU-006 — Trasladar un Alumno entre Actas` deberá mantenerse como un objetivo funcional autónomo.

Las relaciones con otros casos de uso deberán establecerse únicamente cuando exista una relación UML funcional suficientemente justificada.

La existencia de:

* requisitos compartidos;
* reglas de negocio comunes;
* conceptos del dominio relacionados;
* procesos relacionados;
* una secuencia temporal;
* utilización de un Resultado anterior;
* o una consecuencia posterior

no implica automáticamente:

* `<<include>>`;
* `<<extend>>`;
* generalización;
* ni otra relación UML entre casos de uso.

La trazabilidad documental deberá mantenerse diferenciada de las relaciones UML.

### 17.2. Relación con casos de incorporación de un Alumno a un Acta

`CU-006` crea necesariamente un nuevo `AlumnoActa` en el Acta de destino.

Sin embargo, dicha creación forma parte del propio Resultado del traslado.

Por tanto, no deberá establecerse automáticamente una relación `<<include>>` con un caso de uso de incorporación ordinaria únicamente porque ambos produzcan un `AlumnoActa`.

Deberán mantenerse diferenciados:

**incorporar ordinariamente un Alumno a un Acta**

de:

**crear la participación de destino como consecuencia de un traslado**.

Solo deberá establecerse una relación UML explícita si el análisis posterior demuestra que existe un comportamiento reutilizable con:

* objetivo suficientemente identificable;
* semántica compatible;
* frontera funcional estable;
* y participación real en ambos casos.

### 17.3. Relación con el reconocimiento de antecedentes

Durante `CU-006` pueden identificarse antecedentes del origen cuya utilización en destino requiera reconocimiento.

Cuando exista un caso de uso responsable de dicho reconocimiento, la relación exacta deberá determinarse conforme a su semántica.

No deberá presumirse automáticamente `<<include>>` porque:

* no todo traslado dispone de antecedentes aprovechables;
* no todo antecedente resulta aplicable;
* no todo antecedente aplicable requiere reconocimiento;
* y el reconocimiento constituye un objetivo funcional diferenciado.

Tampoco deberá presumirse automáticamente `<<extend>>`.

La relación UML deberá decidirse cuando ambos casos de uso estén suficientemente consolidados.

### 17.4. Relación con la acreditación mediante evidencia

Cuando un antecedente o condición necesite acreditación mediante evidencia podrá intervenir el caso de uso responsable correspondiente.

La acreditación deberá mantenerse como objetivo funcional diferenciado.

`CU-006` podrá:

* requerirla;
* utilizar su Resultado;
* y conservar la trazabilidad correspondiente

sin asumir necesariamente una relación UML concreta.

### 17.5. Relación con la determinación de la situación académica

La creación del `AlumnoActa` de destino puede provocar la necesidad de determinar nuevamente su situación académica.

Deberán mantenerse diferenciados:

`CU-006`

→ consigue trasladar al Alumno conservando origen, destino y relación histórica;

y:

**caso de uso responsable de determinar la situación académica**

→ determina la situación resultante del `AlumnoActa` conforme a sus condiciones reales.

La secuencia:

`traslado`

→ `determinación de situación académica`

no deberá transformarse automáticamente en una relación UML sin analizar la autonomía de ambos objetivos.

### 17.6. Relación con el cambio de titulación

Un cambio de titulación y un traslado entre Actas deberán permanecer como objetivos funcionales diferentes.

Cuando la actuación corresponda realmente a una titulación distinta deberá utilizarse el caso de uso responsable del cambio de titulación.

`CU-006` no deberá:

* sustituirlo;
* incluirlo implícitamente;
* ni utilizar `AlumnoActaTraslado` para ocultarlo.

La relación documental entre ambos no implica por sí sola una relación UML.

### 17.7. Relación con la gestión económica

Cuando el traslado produzca consecuencias económicas podrá intervenir uno o varios casos de uso del ámbito económico.

`CU-006` deberá conservar la relación funcional necesaria entre el traslado y dichas consecuencias.

Sin embargo:

**traslado realizado**

no equivale a:

**gestión económica completada**.

La existencia de una consecuencia económica condicionada impide asumir que todo recorrido de `CU-006` deba incluir obligatoriamente un caso de uso económico.

### 17.8. Ausencia actual de relación con casos de comunicación

No se identifica actualmente una relación funcional necesaria entre `CU-006` y un caso de uso independiente de comunicación o Notificacion.

Por tanto, no deberá establecerse actualmente:

* `<<include>>`;
* `<<extend>>`;
* secuencia obligatoria;
* ni otra relación UML

entre `CU-006` y un caso de comunicación únicamente por la posibilidad de que una actuación futura pueda necesitar ser comunicada.

Si una fuente responsable establece posteriormente una comunicación obligatoria o funcionalmente relevante para determinados traslados, deberá evaluarse entonces su relación con `CU-006` conforme a `CU-000`.

### 17.9. Relación con casos de gestión del Acta

`CU-006` se encuentra documentalmente en:

`CU-03-alumnos-instructores`

porque su objetivo principal afecta a la trayectoria y participación de un Alumno.

Mantiene, no obstante, una relación funcional importante con el ámbito:

`CU-05-actas`.

Las Actas constituyen:

* el contexto de origen;
* y el contexto de destino.

Esta relación transversal no modifica la ubicación principal del caso.

Los casos cuyo objetivo principal sea:

* crear;
* preparar;
* configurar;
* modificar;
* gestionar;
* cerrar;
* o realizar otra actuación sobre el Acta como objeto funcional principal

deberán permanecer dentro del grupo correspondiente a Actas.

### 17.10. Relación con casos administrativos

La ejecución del traslado por un `Gestor` no convierte el caso en un caso de uso perteneciente a:

`CU-15-administracion`.

El criterio de agrupación deberá atender al objetivo funcional principal y no únicamente al tipo de actor que ejecuta la actuación.

En `CU-006`, el objeto principal es:

**la participación y trayectoria del Alumno entre dos Actas**.

Por ello su ubicación permanece en:

`CU-03-alumnos-instructores`.

### 17.11. Ausencia actual de relaciones UML obligatorias

La revisión funcional y UML realizada para el estado actual de `CU-006` no identifica ninguna relación obligatoria:

* `<<include>>`;
* `<<extend>>`;
* ni generalización

entre:

`CU-006 — Trasladar un Alumno entre Actas`

y otro caso de uso actualmente evaluable.

Esta conclusión se obtiene después de diferenciar:

* relación funcional;
* relación documental;
* utilización de un Resultado;
* precedencia o secuencia;
* comportamiento condicionado;
* consecuencia posterior;
* y relación UML entre casos de uso.

Por tanto, las relaciones identificadas con:

* incorporación de un Alumno;
* reconocimiento de antecedentes;
* acreditación mediante evidencia;
* determinación de situación académica;
* cambio de titulación;
* gestión económica;
* gestión del Acta;
* comunicaciones;
* y demás objetivos relacionados

no justifican actualmente por sí mismas:

* `<<include>>`;
* `<<extend>>`;
* generalización;
* ni otra dependencia UML entre casos de uso.

La ausencia de estas relaciones UML no significa que `CU-006` se encuentre funcionalmente aislado.

Mantiene trazabilidad con:

* procesos;
* requisitos funcionales;
* reglas de negocio;
* conceptos del dominio;
* diagramas derivados;
* y otros objetivos funcionales relacionados.

La decisión actual deberá conservarse mientras no aparezca nueva evidencia funcional suficiente.

Cuando posteriormente se defina o consolide otro caso de uso relacionado podrá revisarse exclusivamente la relación afectada atendiendo a:

* autonomía del objetivo;
* obligatoriedad;
* condicionalidad;
* reutilización real;
* dirección semántica;
* y valor informativo de la relación.

La aparición posterior de un nuevo caso relacionado no deberá reinterpretarse automáticamente como prueba de que una relación UML debía haber existido previamente.

Por tanto:

**relaciones UML obligatorias actuales entre CU-006 y otros casos de uso = ninguna identificada.**

**posible reevaluación futura = únicamente ante nueva evidencia funcional suficiente.**

---

## 18. Correspondencia UML canónica

### 18.0. Criterio de separación canónico–implementación

Esta sección conserva las decisiones UML propias de este caso de uso: elemento `Use Case`, actores, asociaciones, relaciones, `Documentation` canónica y evaluación de diagramas derivados. La materialización de estos elementos se rige por `NOM-004 — Implementación del modelo UML en Visual Paradigm` y por `CU-006-Implementacion-Visual-Paradigm.md`; este documento conserva únicamente su significado y decisiones UML canónicas.

Las referencias a Visual Paradigm, XMI o imágenes que documenten una revisión ya realizada se consideran evidencia de materialización y no una fuente funcional independiente.

### 18.1. Representación como caso de uso

`CU-006 — Trasladar un Alumno entre Actas`

deberá existir en Visual Paradigm 17 como un único elemento UML:

`Use Case`.

**Name**

`Trasladar un Alumno entre Actas`

**Documentation**

`Permite a un Gestor trasladar un Alumno desde un Acta de origen a otra Acta de destino, conservando el AlumnoActa de origen, creando un nuevo AlumnoActa para el destino y manteniendo la relación histórica entre ambas participaciones mediante AlumnoActaTraslado, junto con la trazabilidad y las consecuencias funcionales que correspondan.`

El elemento UML deberá conservar identidad única dentro del modelo.

Si posteriormente aparece en:

* un UCD general;
* un UCD por grupo funcional;
* un UCD relacionado con el actor `Gestor`;
* un UCD por proceso;
* o cualquier otra vista justificada,

deberá reutilizarse el mismo elemento:

`Trasladar un Alumno entre Actas`.

No deberá crearse un Use Case UML duplicado únicamente porque se represente en otra vista.

### 18.2. Actor principal

Deberá utilizarse como actor principal:

`Gestor`.

Cuando el actor UML:

`Gestor`

ya exista en el modelo vigente de Visual Paradigm 17 representando el mismo concepto funcional, deberá reutilizarse dicho actor.

No deberá crearse otro actor UML:

`Gestor`

para CU-006 únicamente por encontrarse el caso en un diagrama o grupo documental diferente.

**Name**

`Gestor`

**Documentation**

`Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.`

Esta es la `Documentation` estable del Actor canónico `Gestor` definida en `CU-000 §9.5 bis`. La función particular de traslado se expresa en el Use Case y en su asociación, sin sustituir la descripción del Actor compartido.

El actor deberá mantenerse diferenciado de:

* `Usuario`;
* `Administrador del Sistema`;
* `Coordinador de formación`;
* `Alumno`;
* y demás actores especializados.

La reutilización del actor UML no implica autorización universal.

La autorización efectiva continuará determinada por las reglas funcionales correspondientes.

### 18.3. Asociación principal

Cuando `CU-006` se represente en un Use Case Diagram deberá existir una asociación entre:

`Gestor`

y:

`Trasladar un Alumno entre Actas`.

**Documentation**

`El Gestor inicia y persigue el objetivo funcional de trasladar un Alumno desde una participación existente en un Acta de origen hacia una nueva participación en otra Acta de destino.`

La asociación:

* representa participación externa en el caso;
* no representa autorización;
* no representa secuencia temporal;
* no representa dependencia técnica;
* y no introduce por sí misma otra relación entre casos de uso.

La asociación deberá utilizar el actor y el Use Case UML ya existentes cuando dichos elementos hayan sido creados previamente en el modelo.

### 18.4. Alumno en el Use Case Diagram

No deberá incorporarse actualmente:

`Alumno`

como actor secundario de `CU-006`.

El Alumno constituye el sujeto funcional afectado por el traslado, pero las fuentes responsables vigentes no establecen una interacción externa universal y necesaria del Alumno con el Sistema dentro del objetivo propio de este caso de uso.

No deberá confundirse:

**entidad o sujeto del dominio afectado**

con:

**actor UML**.

La existencia de:

* participación académica;
* antecedentes;
* Documentos;
* consecuencias económicas;
* situación académica;
* o cualquier otro hecho perteneciente al Alumno

no constituye por sí sola interacción externa suficiente para representarlo como actor.

Por tanto:

**Alumno sujeto funcional afectado = sí.**

**Alumno actor secundario de CU-006 = no justificado actualmente.**

Esta decisión solo deberá revisarse si posteriormente una fuente responsable establece una interacción externa necesaria del Alumno dentro del objetivo de `CU-006`.

### 18.5. Usuario en el Use Case Diagram

No deberá añadirse automáticamente:

`Usuario`

como segundo actor de `CU-006`.

`Usuario` representa la identidad de acceso cuando corresponda.

`Gestor` representa el papel funcional bajo el que se persigue el objetivo.

Solo deberá mostrarse `Usuario` como actor relacionado si la semántica general del modelo de actores y del UCD correspondiente exige explícitamente dicha representación.

### 18.6. Elementos que no deberán convertirse en actores

No deberán representarse como actores:

* `AlumnoActa`;
* `AlumnoActaTraslado`;
* `Acta`;
* `Fecha`;
* `Estado`;
* `Documento`;
* `Resultado`;
* `Reconocimiento`;
* `Auditoria`;
* `Normativa`;
* `ObligacionEconomica`;
* `Pago`;
* ni demás conceptos internos del dominio.

Tampoco deberán introducirse como actores funcionales:

* base de datos;
* repositorio;
* servicio;
* controlador;
* API;
* framework;
* sistema de persistencia;
* ni componente técnico interno.

### 18.7. Relaciones con otros casos de uso

En la representación UML actual de `CU-006` no deberá establecerse ninguna relación:

* `<<include>>`;
* `<<extend>>`;
* ni generalización

con otro caso de uso mientras no exista justificación funcional suficiente.

La evaluación realizada en §17 determina que las relaciones actualmente identificadas con otros objetivos son, según corresponda:

* funcionales;
* documentales;
* de trazabilidad;
* de utilización de Resultados;
* de consecuencia;
* o de secuencia funcional.

Ninguna de ellas justifica actualmente por sí sola una relación UML entre casos de uso.

Antes de introducir posteriormente cualquier relación deberá comprobarse:

* objetivo del caso relacionado;
* autonomía;
* obligatoriedad;
* condicionalidad;
* reutilización real;
* dirección semántica;
* y valor informativo de la relación.

Las relaciones documentales o funcionales establecidas en §17 no deberán trasladarse mecánicamente a un Use Case Diagram.

La incorporación futura de `CU-006` a:

* un UCD general;
* un UCD por grupo;
* un UCD por actor;
* un UCD por proceso;
* un UCD por contexto;
* o cualquier otra vista

tampoco deberá utilizarse como motivo para crear relaciones UML que no hayan sido justificadas independientemente.

Por tanto:

**relaciones UML obligatorias actuales de CU-006 con otros casos de uso = ninguna identificada.**

### 18.8. Nivel de abstracción

La representación UML deberá mantenerse en nivel:

**conceptual o de análisis**.

No deberá incorporar:

* clases de implementación;
* controladores;
* servicios;
* repositorios;
* tablas;
* claves foráneas;
* endpoints;
* HTTP;
* JSON;
* SQL;
* Laravel;
* Android;
* Java;
* Swing;
* ni otras decisiones tecnológicas.

### 18.9. Evaluación de necesidad de Use Case Diagram

La posible necesidad de representar `CU-006` en un Use Case Diagram ha sido evaluada conforme a:

`CU-000 — Marco General de Casos de Uso`.

La evaluación actual es:

**no se justifica crear un Use Case Diagram individual exclusivo para CU-006.**

La decisión se fundamenta en que la representación aislada aportaría actualmente únicamente:

`Gestor`

→ asociación

→ `Trasladar un Alumno entre Actas`

sin existir todavía relaciones UML:

* `<<include>>`;
* `<<extend>>`;
* generalización;
* actores secundarios necesarios;
* ni un conjunto adicional de casos cuya visualización conjunta justifique una vista propia.

La ausencia de un UCD individual no impide que:

`CU-006 — Trasladar un Alumno entre Actas`

exista como elemento Use Case UML dentro de Visual Paradigm 17.

Tampoco impide su incorporación posterior a un UCD:

* general;
* por grupo funcional;
* por actor;
* por proceso;
* por contexto funcional;
* o por conjunto de casos relacionados

cuando dicha vista aporte valor estructural suficiente.

Cuando CU-006 sea incorporado a alguna de esas vistas deberá verificarse:

* reutilización del mismo elemento Use Case UML;
* reutilización del actor `Gestor` cuando represente el mismo concepto;
* frontera del Sistema cuando resulte útil;
* denominación exacta;
* ausencia de actores internos;
* ausencia de relaciones UML no justificadas;
* coherencia con otros casos existentes;
* y legibilidad del diagrama.

La ubicación documental en:

`CU-03-alumnos-instructores`

no obliga a crear un UCD exclusivo para dicho grupo.

Por tanto:

**evaluación UCD de CU-006 = realizada.**

**UCD individual exclusivo = no necesario en el estado actual.**

### 18.10. Correspondencia con DA-005

La necesidad de un Activity Diagram fue evaluada independientemente conforme al marco responsable de esta familia documental.

La evaluación resultó:

**positiva**.

Como consecuencia se ha creado y construido:

`DA-005 — Trasladar un Alumno entre Actas`.

DA-005 representa funcionalmente:

* identificación del contexto;
* origen y destino;
* comprobación de que las Actas son diferentes;
* frontera frente a otras actuaciones;
* condiciones y autorización;
* conservación del `AlumnoActa` de origen;
* creación del nuevo `AlumnoActa` de destino;
* creación de `AlumnoActaTraslado`;
* comprobación de coherencia entre origen y destino;
* tratamiento iterativo de antecedentes;
* reconocimiento condicionado;
* tratamiento documental condicionado;
* consecuencias económicas;
* condiciones aplicables al destino;
* situación académica del destino cuando corresponda;
* determinación de efectividad;
* comprobación posterior de coherencia global;
* conservación de trazabilidad e histórico funcional;
* Resultado realizado;
* Resultado no realizado;
* y conocimiento del Resultado por el `Gestor`.

La construcción material de DA-005 ha permitido precisar especialmente el orden:

`determinar efectividad`

→

`comprobar coherencia global`

→

`conservar trazabilidad e histórico funcional`

→

`determinar Resultado realizado`.

DA-005 mantiene dos Resultados funcionales dentro del alcance del caso:

* `Traslado realizado`;
* `Traslado no realizado`.

No incorpora un tercer Resultado:

`Traslado indeterminado`.

La recepción del Resultado por el `Gestor` constituye interacción ordinaria actor–Sistema.

No implica por sí misma:

* `Notificacion`;
* comunicación externa independiente;
* correo;
* SMS;
* canal específico;
* ni utilización obligatoria de `PRC-014`.

La correspondencia:

`CU-006 ↔ DA-005`

es funcional y documental.

No exige correspondencia uno a uno entre:

* pasos del flujo;
* Actions;
* Decision Nodes;
* guardas;
* ni otros elementos UML.

### 18.11. Correspondencia con DS-006

La necesidad de un Sequence Diagram fue evaluada independientemente conforme a:

`DS-000 — Marco de diagramas de secuencia`.

La evaluación resultó:

**positiva**.

Como consecuencia se ha creado y construido:

`DS-006 — Trasladar un Alumno entre Actas`.

DS-006 representa, a nivel conceptual o de análisis, la colaboración temporal entre:

* `Gestor`;
* `Traslado entre Actas`;
* `Autorización`;
* `Reconocimiento de antecedentes`;
* `Gestión documental`;
* `Gestión económica`;
* `Situación académica`;
* y `Trazabilidad`.

Estas lifelines representan:

* actor funcional;
* coordinación conceptual;
* y responsabilidades conceptuales

sin implicar todavía:

* clases;
* servicios;
* controladores;
* repositorios;
* componentes técnicos;
* tablas;
* ni decisiones de implementación.

DS-006 confirma temporalmente:

* solicitud del traslado por el `Gestor`;
* identificación y comprobación del contexto;
* frontera frente a otras actuaciones;
* autorización cuando corresponda;
* conservación del origen;
* creación diferenciada del destino;
* creación de `AlumnoActaTraslado`;
* comprobación de coherencia entre origen y destino;
* evaluación iterativa de antecedentes;
* reconocimiento cuando corresponda;
* tratamiento documental condicionado;
* consecuencias económicas cuando existan;
* determinación de las condiciones del destino;
* situación académica cuando corresponda;
* determinación de efectividad;
* comprobación posterior de coherencia global;
* conservación de trazabilidad;
* y devolución del Resultado al `Gestor`.

La secuencia final confirmada es:

`determinar efectividad`

→

`comprobar coherencia global`

→

`conservar trazabilidad`

→

`determinar Resultado`

→

`Gestor conoce el Resultado`.

DS-006 utiliza únicamente los Resultados finales:

* `Traslado realizado`;
* `Traslado no realizado`.

No incorpora un tercer Resultado indeterminado.

La respuesta temporal:

`Trazabilidad conservada`

representa el cierre de la colaboración con la responsabilidad conceptual `Trazabilidad`.

No constituye:

* un nuevo Resultado del caso de uso;
* una nueva regla de negocio;
* una Notificacion;
* ni una comunicación externa independiente.

### 18.12. Correspondencia conjunta CU-006 ↔ DA-005 ↔ DS-006

Las tres representaciones deberán conservar una correspondencia suficiente de significado:

`CU-006`

→ objetivo, actor, condiciones, recorridos, alternativas y Resultados;

`DA-005`

→ flujo funcional, decisiones, convergencias, responsabilidades y terminaciones;

`DS-006`

→ colaboración temporal, participantes conceptuales, mensajes, respuestas y Combined Fragments.

No deberá aplicarse una correspondencia mecánica:

`paso CU → Action DA → mensaje DS`.

Tampoco:

`alternativa CU → Decision Node DA → Combined Fragment DS`.

Cada representación utiliza los mecanismos propios de su tipo UML.

La correspondencia transversal actualmente estabilizada conserva especialmente:

1. el mismo `Alumno`;
2. el `AlumnoActa` de origen;
3. un nuevo `AlumnoActa` de destino;
4. Actas de origen y destino diferentes;
5. la relación histórica mediante `AlumnoActaTraslado`;
6. tratamiento individual de antecedentes;
7. reconocimiento únicamente cuando corresponda;
8. tratamiento documental condicionado;
9. consecuencias económicas diferenciadas;
10. situación académica propia del destino;
11. determinación de efectividad;
12. comprobación posterior de coherencia global;
13. conservación de trazabilidad;
14. Resultado realizado / no realizado;
15. y conocimiento ordinario del Resultado por el `Gestor`.

Por tanto:

**DA-005 y DS-006 se encuentran materialmente construidos y sus conclusiones relevantes han sido incorporadas a la definición vigente de CU-006.**

### 18.13. Conceptos de dominio en diagramas posteriores

La existencia en este CU de conceptos como:

* `AlumnoActa`;
* `AlumnoActaTraslado`;
* `Documento`;
* `Fecha`;
* `Estado`;
* `Reconocimiento`;
* `Pago`;
* o `Auditoria`

no obliga a convertir cada concepto en:

* lifeline;
* clase técnica;
* servicio;
* repositorio;
* componente;
* ni tabla

en diagramas posteriores.

Cada representación deberá justificarse conforme al tipo y nivel del diagrama.

### 18.14. Denominación canónica

La denominación del caso deberá mantenerse como:

`Trasladar un Alumno entre Actas`.

No deberá reducirse a:

`Gestionar un Desplazamiento`

ni:

`Desplazar un Alumno`

porque el término `Desplazamiento` posee un significado funcional diferente dentro del proyecto y puede provocar confusión con el ámbito logístico.

La denominación:

`traslado entre Actas`

deberá conservarse para este objetivo académico-administrativo.

---

## 19. Criterios de aceptación

### 19.1. Identificación funcional

El caso se considerará correctamente definido cuando permita identificar:

* un Alumno;
* un `AlumnoActa` de origen;
* el Acta de origen;
* un Acta de destino diferente;
* y el `Gestor` que persigue el objetivo funcional.

### 19.2. Conservación del Alumno

El traslado deberá mantener la misma identidad de Alumno.

No deberá crearse un Alumno nuevo para representar el cambio de contexto.

### 19.3. Conservación del AlumnoActa de origen

El traslado deberá conservar íntegramente el `AlumnoActa` de origen.

No deberá:

* eliminarlo;
* sustituirlo;
* modificar su Acta;
* ni reinterpretarlo retroactivamente.

### 19.4. Creación del AlumnoActa de destino

Un traslado satisfactorio deberá crear una nueva participación:

`AlumnoActa`

correspondiente:

* al mismo Alumno;
* y al Acta de destino.

La participación deberá ser funcionalmente independiente de la participación de origen.

### 19.5. Actas diferentes

Origen y destino deberán corresponder a Actas diferentes.

No deberá crearse `AlumnoActaTraslado` para una modificación interna dentro de la misma Acta.

### 19.6. Creación de AlumnoActaTraslado

Todo traslado realizado deberá quedar representado mediante:

`AlumnoActaTraslado`.

Dicho concepto deberá permitir identificar inequívocamente:

* origen;
* y destino.

### 19.7. Mismo Alumno en origen y destino

Los dos `AlumnoActa` relacionados mediante `AlumnoActaTraslado` deberán corresponder al mismo Alumno.

No deberá consolidarse un traslado que relacione participaciones pertenecientes a Alumnos diferentes.

### 19.8. Diferenciación frente a cambio de titulación

El caso deberá detectar o impedir que una actuación correspondiente realmente a un cambio de titulación sea tratada como un traslado ordinario entre Actas.

### 19.9. Causa del traslado

Cuando resulte obligatoria, deberá poder identificarse y conservarse una causa válida del traslado.

La ausencia de causa obligatoria deberá impedir su consolidación.

### 19.10. Autorización efectiva

Cuando la actuación se encuentre protegida deberá comprobarse la autorización efectiva correspondiente.

Una autorización positiva no deberá convertir en funcionalmente válido un traslado que incumpla otras reglas.

### 19.11. Normativa

Cuando la actuación dependa de Normativa deberá poder:

* determinarse la disposición aplicable;
* comprobarse su vigencia y ámbito;
* y conservarse o reconstruirse el contexto normativo necesario.

### 19.12. Fechas funcionales

Las Fechas relevantes deberán conservar su significado funcional.

Las marcas temporales técnicas no deberán utilizarse como sustituto automático.

### 19.13. Independencia de las participaciones

El nuevo `AlumnoActa` no deberá constituir una copia indiscriminada del origen.

Origen y destino deberán mantener:

* identidad propia;
* contexto propio;
* y hechos propios.

### 19.14. Identificación de antecedentes

El caso deberá poder identificar los antecedentes del origen potencialmente aprovechables cuando existan.

La identificación no deberá implicar automáticamente su utilización.

### 19.15. Validez de antecedentes

Todo antecedente que pretenda producir efectos en destino deberá ser válido conforme a las reglas aplicables.

### 19.16. Aplicabilidad de antecedentes

Un antecedente válido solo deberá utilizarse cuando resulte aplicable al contexto de destino.

### 19.17. Reconocimiento

Cuando un antecedente necesite reconocimiento, no deberá producir efectos en destino sin el reconocimiento correspondiente.

El traslado no deberá generar reconocimientos implícitos.

### 19.18. Procedencia del reconocimiento

Cuando un antecedente del origen sea reconocido deberá poder conservarse la relación con el antecedente que justificó dicho reconocimiento.

### 19.19. Prácticas

Una Practica realizada en el origen no deberá convertirse artificialmente en una nueva realización dentro del destino.

Cuando resulte aprovechable deberá conservarse la realización histórica y su trazabilidad.

### 19.20. Resultados

Un Resultado histórico no deberá modificarse para aparentar que fue obtenido dentro del Acta de destino.

### 19.21. Requisitos y Prerrequisitos

Un requisito satisfecho en el origen no deberá considerarse automáticamente satisfecho en destino.

Cuando se utilice un antecedente para satisfacerlo deberá conservarse la trazabilidad necesaria.

### 19.22. Documentos

Un Documento procedente del origen deberá conservar su procedencia.

Su utilización en destino deberá depender de:

* vigencia;
* finalidad;
* aplicabilidad;
* suficiencia;
* y demás condiciones correspondientes.

### 19.23. Consecuencias económicas

Cuando el traslado produzca consecuencias económicas deberán conservarse como nuevos hechos funcionales cuando corresponda.

Los hechos económicos históricos del origen no deberán modificarse retroactivamente.

### 19.24. Ausencia de consecuencias económicas

Cuando el traslado no produzca consecuencias económicas no deberán generarse artificialmente:

* ObligacionesEconomicas;
* Pagos;
* compensaciones;
* devoluciones;
* diferencias;
* ajustes;
* ni apuntes.

### 19.25. Situación académica del destino

La situación académica del destino deberá determinarse conforme a su propio contexto cuando corresponda.

No deberá copiarse automáticamente la situación académica del origen.

### 19.26. Situación académica del origen

La situación académica histórica del origen deberá permanecer conservada dentro de su contexto.

### 19.27. Efectividad

El caso deberá permitir determinar si la actuación ha producido efectivamente un traslado entre Actas.

La determinación de efectividad deberá mantenerse diferenciada de:

* la mera solicitud del traslado;
* las actuaciones preparatorias;
* la creación material de elementos necesarios durante el recorrido;
* la situación académica resultante;
* y la comprobación posterior de coherencia global.

Una vez determinada la efectividad deberá comprobarse la coherencia global del traslado antes de concluir satisfactoriamente el caso.

Por tanto, el orden funcional deberá conservar:

`determinar efectividad`

→

`comprobar coherencia global`

→

`conservar trazabilidad e histórico funcional`

→

`determinar Resultado realizado`.

Este criterio no establece por sí mismo valores concretos de:

`Estado`.

Cuando el modelo utilice Estado para el traslado, sus valores deberán proceder de la fuente responsable correspondiente y no inferirse de las fases narrativas del caso de uso.

### 19.28. Resultado no satisfactorio

Cuando el traslado no pueda considerarse realizado dentro del alcance de `CU-006`:

* el `AlumnoActa` de origen deberá permanecer íntegro;
* no deberá representarse falsamente una participación de destino como consecuencia de un traslado efectivo;
* no deberá existir un `AlumnoActaTraslado` que represente falsamente un traslado efectivo;
* no deberán producirse consecuencias que dependan de una efectividad inexistente;
* y el Resultado deberá permitir al `Gestor` conocer que el traslado no ha sido realizado.

Las actuaciones preparatorias que hayan podido producirse durante el recorrido no deberán reinterpretarse automáticamente como:

`Traslado realizado`.

La información funcional que deba conservarse sobre una actuación no realizada deberá mantener su significado real y no falsear el histórico del Alumno.

### 19.29. Histórico funcional

Deberá poder reconstruirse suficientemente:

* Alumno;
* origen;
* destino;
* Actas;
* causa;
* Fechas;
* Estado cuando corresponda;
* Documentos;
* antecedentes;
* elementos aprovechados;
* reconocimientos;
* consecuencias académicas;
* consecuencias económicas;
* y evolución posterior.

### 19.30. Independencia de Auditoria

La reconstrucción del traslado no deberá depender exclusivamente de `Auditoria`.

### 19.31. Traslados sucesivos

Cuando un Alumno participe legítimamente en varios traslados:

* cada traslado deberá conservar su propio origen y destino;
* cada uno deberá disponer de su propia relación;
* y un traslado posterior no deberá eliminar ni sustituir uno anterior.

La cadena deberá permitir reconstruir la trayectoria académica.

### 19.32. Cambios posteriores

Los cambios posteriores en:

* Actas;
* Normativa;
* Documentos;
* reconocimientos;
* Configuracion;
* condiciones económicas;
* u otros elementos

no deberán modificar automáticamente el significado histórico de un traslado ya producido.

### 19.33. Resultado observable para el Gestor

Al finalizar la interacción dentro del alcance de `CU-006`, el `Gestor` deberá poder conocer suficientemente si el Resultado funcional alcanzado es:

* `Traslado realizado`;
* o `Traslado no realizado`.

No se establece actualmente un tercer Resultado:

`Traslado indeterminado`.

La existencia durante el recorrido de comprobaciones, tratamientos condicionados o actuaciones preparatorias todavía no concluidas no constituye por sí misma un tercer Resultado final del caso de uso.

El Resultado proporcionado al `Gestor` deberá corresponder con el Resultado funcional realmente alcanzado.

La determinación interna del Resultado y su conocimiento por el actor deberán mantenerse conceptualmente diferenciados.

### 19.34. Ausencia de comunicación obligatoria no justificada

`CU-006` no exige una comunicación o `Notificacion` independiente como condición universal para considerar realizado el traslado.

El conocimiento del Resultado por el:

`Gestor`

forma parte de la interacción ordinaria entre el actor principal y el Sistema.

Por tanto, la devolución del Resultado representada en:

`DS-006`

y las Actions de conocimiento del Resultado representadas en:

`DA-005`

no deberán interpretarse automáticamente como:

* `Notificacion`;
* correo;
* SMS;
* comunicación externa;
* canal independiente;
* ni ejecución de `PRC-014`.

Si posteriormente una fuente responsable establece una comunicación externa obligatoria para determinados traslados, deberá modelarse dicha responsabilidad de forma diferenciada.

### 19.35. Ausencia de decisiones técnicas

La aceptación funcional de `CU-006` no deberá depender de:

* framework;
* lenguaje;
* base de datos;
* protocolo;
* endpoint;
* servicio;
* repositorio;
* interfaz gráfica;
* dispositivo;
* ni mecanismo técnico concreto.

---

## 20. Cuestiones abiertas y estado funcional

### 20.1. Estado de revisión

`CU-006 — Trasladar un Alumno entre Actas`

se encuentra actualmente en:

**Versión 1.0 — Consolidado.**

El documento entró en la fase formal de revisión como:

**Versión 0.1 — En revisión.**

Durante dicha fase se completaron las comprobaciones necesarias para determinar si la definición funcional podía considerarse suficientemente estable, coherente y trazable para su primera consolidación.

La revisión formal y transversal se realizó utilizando como fuentes y marcos responsables, entre otros:

* `CU-000 — Marco General de Casos de Uso`;
* `NOM-001`;
* `NOM-002`;
* `ARQ-000`;
* `DOM-000`;
* `DOM-001`;
* `DOM-002`;
* `DOM-003`;
* `RF-000`;
* `PRC-008`;
* reglas de negocio relacionadas;
* requisitos funcionales relacionados;
* `DA-000`;
* `DA-005`;
* `DS-000`;
* y `DS-006`.

Como resultado de dicha revisión se comprobaron y normalizaron:

* objetivo y fronteras funcionales;
* actor principal;
* Alumno como sujeto funcional afectado;
* disparador;
* precondiciones;
* condiciones de procedencia evaluadas durante el recorrido;
* flujo principal;
* flujos alternativos;
* excepciones;
* postcondiciones;
* Resultados funcionales;
* clasificación y trazabilidad de RN y RF;
* procesos relacionados;
* conceptos del dominio;
* utilización de `Fecha`;
* diferenciación entre `Estado` y `Resultado`;
* tratamiento documental;
* consecuencias económicas;
* situación académica del destino;
* Auditoria;
* comunicaciones;
* relaciones con otros casos de uso;
* terminología;
* reutilización de elementos UML;
* necesidad de Use Case Diagram;
* necesidad de Activity Diagram;
* necesidad de Sequence Diagram;
* propagación de decisiones entre CU-006, DA-005 y DS-006;
* y ausencia de decisiones técnicas impropias de este nivel.

La evaluación UML confirmó que:

* `CU-006` deberá existir como un único elemento Use Case UML reutilizable;
* `Gestor` deberá reutilizarse como actor UML cuando represente el mismo concepto;
* `Alumno` no está justificado actualmente como actor secundario universal;
* no existe actualmente ninguna relación obligatoria `<<include>>`, `<<extend>>` ni generalización;
* y no resulta necesario un Use Case Diagram individual exclusivo para `CU-006`.

La necesidad de:

`DA-005 — Trasladar un Alumno entre Actas`

y:

`DS-006 — Trasladar un Alumno entre Actas`

fue evaluada positivamente de forma independiente conforme a los marcos responsables de cada familia.

Ambos diagramas se encuentran materialmente construidos y estabilizados para su fase documental actual.

Las conclusiones funcionales relevantes obtenidas durante su construcción fueron propagadas hacia `CU-006`.

La revisión formal conforme a:

`CU-000 — Marco General de Casos de Uso`

se completó sobre los:

**48 criterios de calidad de la familia.**

No se identificó ningún criterio incumplido.

Los criterios cuya aplicación material dependía de una situación posterior fueron tratados conforme a su momento documental correspondiente.

En particular, el criterio relativo a que el índice general refleje correctamente los casos consolidados deberá quedar satisfecho mediante la actualización del índice general de casos de uso realizada como parte de esta consolidación.

La revisión global final comprobó además:

* coherencia interna del documento;
* correspondencia con `PRC-008`;
* correspondencia con las fuentes RN/RF responsables;
* coherencia con el dominio vigente;
* coherencia con las normas documentales y UML aplicables;
* correspondencia funcional con DA-005;
* correspondencia temporal con DS-006;
* propagación transversal;
* estados documentales relacionados;
* residuos documentales relevantes;
* y ausencia de cuestiones abiertas bloqueantes.

La revisión previa a consolidación resultó satisfactoria.

Como consecuencia de dicha evaluación se autorizó y realizó el paso documental:

`Versión 0.1 — En revisión`

→

`Versión 1.0 — Consolidado`.

La consolidación no implica que el caso quede cerrado a evolución futura.

Cualquier modificación posterior deberá mantener:

* identidad documental;
* trazabilidad con las fuentes responsables;
* coherencia funcional;
* coherencia UML;
* y revisión de los documentos derivados únicamente cuando exista impacto real.

Por tanto:

**estado de entrada a la revisión = Versión 0.1 — En revisión.**

**revisión formal conforme a CU-000 = completada satisfactoriamente.**

**revisión global y transversal = completada satisfactoriamente.**

**propagación transversal previa a consolidación = completada.**

**evaluación de consolidación = satisfactoria.**

**estado documental vigente = Versión 1.0 — Consolidado.**

### 20.2. Decisiones funcionales confirmadas

La revisión formal y global confirma las siguientes decisiones funcionales de `CU-006`:

1. el caso se denomina `CU-006 — Trasladar un Alumno entre Actas`;
2. pertenece a `CU-03-alumnos-instructores`;
3. el actor principal es `Gestor`;
4. el Alumno constituye el sujeto funcional afectado y no un actor secundario universal;
5. el requisito nuclear es `RF-ALU-002`;
6. las reglas nucleares son `RN-ALU-004` y `RN-ALU-005`;
7. el proceso principal es `PRC-008`;
8. el `AlumnoActa` de origen deberá conservarse;
9. deberá crearse un nuevo `AlumnoActa` para el destino;
10. ambas participaciones deberán corresponder al mismo Alumno;
11. la relación histórica deberá representarse mediante `AlumnoActaTraslado`;
12. origen y destino deberán corresponder a Actas diferentes;
13. traslado no equivale a cambio de titulación;
14. traslado no equivale a reconocimiento;
15. traslado no equivale a copia del origen;
16. la situación académica del destino deberá determinarse en su propio contexto cuando corresponda;
17. las consecuencias económicas deberán mantenerse diferenciadas;
18. un Pago histórico no equivale automáticamente a una nueva obligación;
19. `Estado` y `Resultado` deberán permanecer conceptualmente diferenciados;
20. `Fecha` deberá conservar su Tipo y precisión conforme al mecanismo general vigente;
21. `Auditoria` no sustituirá el histórico funcional;
22. la efectividad deberá determinarse antes de la comprobación de coherencia global;
23. la trazabilidad deberá conservarse después de superar dicha coherencia;
24. únicamente existen como Resultados finales `Traslado realizado` y `Traslado no realizado`;
25. y el conocimiento del Resultado por el `Gestor` constituye interacción ordinaria actor–Sistema, no una `Notificacion` independiente obligatoria.

Estas decisiones se consideran:

**confirmadas para la primera consolidación de CU-006.**

Cualquier evolución posterior deberá analizarse conforme a las fuentes responsables y a la normativa documental vigente.

### 20.3. Estado actual de las relaciones UML con otros casos de uso

La posible existencia de relaciones UML entre:

`CU-006 — Trasladar un Alumno entre Actas`

y otros casos de uso relacionados ha sido evaluada para el estado funcional actualmente disponible.

Como resultado de dicha evaluación no se identifica actualmente ninguna relación obligatoria:

* `<<include>>`;
* `<<extend>>`;
* ni generalización.

Se han considerado especialmente los objetivos relacionados con:

* incorporación de un Alumno a un Acta;
* reconocimiento de antecedentes;
* acreditación mediante evidencia;
* determinación de situación académica;
* cambio de titulación;
* gestión económica;
* gestión del Acta;
* y comunicaciones.

Las relaciones identificadas con dichos ámbitos son actualmente:

* funcionales;
* documentales;
* de trazabilidad;
* de utilización de Resultados;
* de consecuencia;
* o de secuencia funcional,

según corresponda.

Ninguna de ellas aporta actualmente por sí sola justificación suficiente para establecer una relación UML entre casos de uso.

Esta conclusión no cierra la evolución futura del modelo.

Cuando posteriormente exista un caso relacionado suficientemente definido o consolidado deberá reevaluarse únicamente la relación concreta afectada si aparece nueva evidencia funcional relativa a:

* autonomía;
* obligatoriedad;
* comportamiento reutilizable;
* condicionalidad;
* dirección semántica;
* o valor estructural de la relación.

La mera creación futura de otro caso de uso no implicará automáticamente:

* `<<include>>`;
* `<<extend>>`;
* generalización;
* ni modificación de `CU-006`.

Por tanto:

**evaluación actual de relaciones UML = realizada.**

**relaciones UML obligatorias identificadas = ninguna.**

**reevaluación futura = condicionada a nueva evidencia funcional suficiente.**

### 20.4. Actor Alumno pendiente únicamente de evidencia funcional

No se considera actualmente necesario incorporar `Alumno` como actor secundario.

Esta decisión deberá revisarse únicamente si una fuente responsable o el análisis posterior demuestra que el Alumno mantiene una interacción externa necesaria con el Sistema dentro del objetivo propio de `CU-006`.

La mera condición de sujeto afectado no será suficiente.

### 20.5. Comunicación externa no definida actualmente

No se identifica actualmente una comunicación externa obligatoria como parte directa de `CU-006`.

Si una fuente responsable establece posteriormente una obligación de comunicación relacionada con determinados traslados, deberá revisarse:

* su finalidad;
* destinatario;
* relación con el Resultado del traslado;
* responsabilidad documental;
* posible actor secundario;
* y posible relación con otros casos de uso.

Hasta entonces no deberá anticiparse dicho comportamiento dentro de `CU-006`.

### 20.6. Diagramas derivados y representaciones UML

La necesidad de las representaciones UML relacionadas con `CU-006` ha sido evaluada independientemente conforme al marco responsable de cada familia documental.

En el estado actual:

* la necesidad de un Use Case Diagram individual exclusivo para `CU-006` ha sido evaluada y el resultado es **no necesario**;
* `CU-006` deberá existir como elemento Use Case UML reutilizable y podrá incorporarse posteriormente a una vista UCD más amplia cuando aporte valor suficiente;
* `DA-005 — Trasladar un Alumno entre Actas` ha sido evaluado como necesario y se encuentra materialmente construido y estabilizado para la fase actual;
* `DS-006 — Trasladar un Alumno entre Actas` ha sido evaluado como necesario y se encuentra materialmente construido y estabilizado para la fase actual.

La existencia de `CU-006` no constituye por sí sola la justificación de ninguno de estos diagramas.

DA-005 y DS-006 fueron justificados por el valor documental específico aportado respectivamente por:

* flujo, decisiones, alternativas y convergencias funcionales;
* colaboración temporal, responsabilidades, mensajes, replies y Combined Fragments.

Las conclusiones relevantes obtenidas durante la construcción y estabilización de:

`DA-005`

y:

`DS-006`

han sido propagadas hacia la definición vigente de `CU-006`.

Esta propagación ha permitido confirmar especialmente:

* conservación del origen;
* creación diferenciada del destino;
* relación histórica mediante `AlumnoActaTraslado`;
* tratamiento individual de antecedentes;
* orden `efectividad → coherencia global → trazabilidad → Resultado`;
* existencia únicamente de `Traslado realizado` y `Traslado no realizado`;
* y diferenciación entre conocimiento ordinario del Resultado y comunicación independiente.

La ausencia de un UCD individual no modifica ninguna de estas conclusiones.

La existencia de DA-005 y DS-006 tampoco obliga a introducir relaciones UML:

* `<<include>>`;
* `<<extend>>`;
* ni generalización

que no hayan sido justificadas independientemente.

Por tanto:

**evaluación UCD = realizada; UCD individual no necesario.**

**DA-005 / DS-006 = necesarios, construidos y estabilizados para la fase actual.**

**propagación DA-005 / DS-006 → CU-006 = realizada para la fase actual.**

### 20.7. Implementación fuera de alcance

Permanecen expresamente fuera de esta fase:

* diseño físico de base de datos;
* migraciones;
* modelos Laravel;
* controladores;
* servicios;
* repositorios;
* endpoints;
* API;
* Android;
* Java;
* Swing;
* interfaz gráfica;
* persistencia;
* transacciones técnicas;
* mecanismos de bloqueo;
* y demás decisiones de implementación.

La definición actual deberá permanecer válida con independencia de las tecnologías utilizadas posteriormente.

### 20.8. Resultado de la revisión previa a consolidación

La revisión previa a consolidación ha comprobado expresamente:

* correspondencia con `CU-000`;
* correspondencia con `PRC-008`;
* correspondencia con `RF-000`;
* correspondencia con `DOM-002`;
* coherencia con `DOM-001`;
* coherencia con `DOM-003`;
* actor `Gestor`;
* frontera entre actor y `Usuario`;
* frontera entre Alumno actor y Alumno sujeto funcional;
* conservación del `AlumnoActa` de origen;
* creación independiente del `AlumnoActa` de destino;
* utilización correcta de `AlumnoActaTraslado`;
* correspondencia del mismo Alumno en ambos extremos;
* diferencia entre traslado y cambio de titulación;
* diferencia entre traslado y reconocimiento;
* tratamiento de antecedentes;
* tratamiento de Practicas;
* tratamiento de Resultados;
* tratamiento de requisitos y Prerrequisitos;
* tratamiento de Documentos;
* tratamiento de Fechas;
* tratamiento de Normativa;
* tratamiento de consecuencias económicas;
* nueva determinación de situación académica;
* efectividad del traslado;
* traslados sucesivos;
* histórico funcional;
* Auditoria;
* comunicaciones;
* relaciones con otros casos de uso;
* terminología;
* enlaces y referencias;
* estado;
* versión;
* propagación transversal;
* relación con DA-005;
* relación con DS-006;
* y ausencia de decisiones técnicas impropias del nivel documental.

No se identifica ninguna incidencia bloqueante en estas comprobaciones.

Por tanto:

**revisión previa a consolidación = satisfactoria.**

### 20.9. Evaluación para consolidación

Se han completado satisfactoriamente:

* elaboración funcional;
* revisión formal conforme a `CU-000`;
* contraste normativo;
* contraste de dominio;
* contraste RN/RF;
* contraste con `PRC-008`;
* evaluación UML;
* evaluación UCD;
* evaluación y construcción de DA-005;
* evaluación y construcción de DS-006;
* propagación de las conclusiones relevantes hacia CU-006;
* revisión transversal;
* revisión de residuos;
* y revisión global final.

No permanece actualmente ninguna cuestión abierta que impida:

* comprender el objetivo;
* identificar al actor;
* reconstruir los recorridos;
* determinar los Resultados;
* comprender las fronteras funcionales;
* interpretar el significado de origen y destino;
* mantener la trazabilidad;
* ni utilizar CU-006 como referencia funcional vigente.

Por tanto, se considera satisfecho el criterio para pasar a:

**Versión 1.0 — Consolidado.**

La modificación efectiva de cabecera, versión y estado deberá realizarse como parte del cierre documental de consolidación.

### 20.10. Resultado definitivo de la revisión

La revisión formal y global de:

`CU-006 — Trasladar un Alumno entre Actas`

se considera:

**completada satisfactoriamente.**

El comportamiento funcional consolidable puede resumirse mediante:

`Gestor`

→ identifica un Alumno y su participación de origen

→ identifica un Acta de destino diferente

→ comprueba la procedencia funcional del traslado

→ determina las condiciones y autorización aplicables

→ conserva íntegramente el `AlumnoActa` de origen

→ crea un nuevo `AlumnoActa` de destino

→ relaciona ambas participaciones mediante `AlumnoActaTraslado`

→ comprueba la coherencia entre origen y destino

→ trata individualmente los antecedentes potencialmente aprovechables

→ utiliza reconocimiento, tratamiento documental, gestión económica y determinación académica cuando corresponda

→ determina las condiciones reales del destino

→ determina la efectividad del traslado

→ comprueba posteriormente la coherencia global

→ conserva la trazabilidad e histórico funcional

→ determina el Resultado funcional

→ y permite al `Gestor` conocer dicho Resultado.

Los únicos Resultados finales dentro del alcance de `CU-006` son:

* `Traslado realizado`;
* `Traslado no realizado`.

No se establece:

`Traslado indeterminado`

como tercer Resultado final.

El Resultado funcional perseguido es:

**un traslado válido, individual, contextualizado y trazable del mismo Alumno entre dos Actas diferentes, sin destruir ni reescribir su participación histórica de origen.**

La propagación de las conclusiones obtenidas mediante DA-005 y DS-006 se encuentra realizada para la fase actual.

La revisión confirma además que:

* DA-005 no necesita modificación estructural derivada de DS-006;
* R21 de DS-006 permanece como cierre temporal propio del Sequence Diagram;
* CU-006 no necesita copiar construcciones propias de DA o DS;
* el UCD individual exclusivo no resulta necesario;
* y no se justifican actualmente relaciones UML obligatorias con otros casos de uso.

Por tanto:

**revisión formal = satisfactoria.**

**revisión global = satisfactoria.**

**revisión transversal = satisfactoria.**

**propagación documental previa a consolidación = completada.**

**CU-006 = preparado para Versión 1.0 — Consolidado.**

---

### 20.11. Consolidación

Después de completar satisfactoriamente:

* la elaboración funcional;
* la revisión formal conforme a `CU-000`;
* la revisión normativa;
* la revisión de dominio;
* el contraste con requisitos funcionales y reglas de negocio;
* el contraste con `PRC-008`;
* la evaluación UML;
* la evaluación de Use Case Diagram;
* la evaluación y construcción de `DA-005`;
* la evaluación y construcción de `DS-006`;
* la propagación transversal;
* la revisión documental de residuos;
* y la revisión global final,

`CU-006 — Trasladar un Alumno entre Actas`

queda establecido como:

**Versión 1.0 — Consolidado.**

La consolidación confirma que:

* los 48 criterios de calidad establecidos por `CU-000` han sido evaluados sin incumplimientos actuales;
* el objetivo funcional se encuentra suficientemente delimitado;
* el actor principal es `Gestor`;
* el Alumno permanece como sujeto funcional afectado y no como actor secundario universal;
* el `AlumnoActa` de origen se conserva;
* se crea un nuevo `AlumnoActa` de destino;
* ambas participaciones corresponden al mismo Alumno;
* origen y destino corresponden a Actas diferentes;
* la relación histórica se mantiene mediante `AlumnoActaTraslado`;
* traslado no equivale a cambio de titulación;
* traslado no equivale a reconocimiento;
* los antecedentes se evalúan individualmente;
* las consecuencias documentales, económicas y académicas permanecen diferenciadas;
* la efectividad se determina antes de la comprobación de coherencia global;
* la trazabilidad se conserva antes de determinar el Resultado final;
* los únicos Resultados finales son `Traslado realizado` y `Traslado no realizado`;
* el conocimiento del Resultado por el `Gestor` constituye interacción ordinaria actor–Sistema;
* `Auditoria` no sustituye el histórico funcional;
* DA-005 y DS-006 mantienen correspondencia suficiente con el caso;
* no se justifica actualmente un UCD individual exclusivo;
* no se identifican relaciones UML obligatorias `<<include>>`, `<<extend>>` ni generalización;
* y no permanece ninguna cuestión conocida que impida utilizar CU-006 como referencia funcional vigente.

La consolidación no convierte el documento en inmutable.

Cualquier evolución posterior deberá revisar únicamente los documentos y representaciones realmente afectados y mantener:

* identidad documental;
* trazabilidad;
* correspondencia con las fuentes responsables;
* coherencia UML;
* y consistencia con los documentos derivados.

Por tanto:

**estado vigente de CU-006 = Versión 1.0 — Consolidado.**

---
