# CU-007 — Cambiar de titulación

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Cambiar de titulación |
| **Identificador** | `CU-007` |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-09 |
| **Última revisión** | 2026-09-22 |
| **Descripción** | Caso de uso mediante el que un Gestor realiza el cambio de titulación de un Alumno desde un contexto académico asociado a un Titulo anterior hacia otro correspondiente a un Titulo diferente, comprobando las condiciones aplicables al nuevo contexto, conservando íntegramente el histórico anterior y tratando los antecedentes conforme a su validez, aplicabilidad y reconocimiento cuando corresponda. |
| **Documentos relacionados** | `CU-000` · `CU-006` · `PRC-003` · `PRC-005` · `PRC-007` · `PRC-008` · `PRC-009` · `PRC-013` · `PRC-015` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` · `DA-000` · `DA-006` · `DS-000` · `DS-007` · `ARQ-000` · `NOM-001` · `NOM-002` · `Plantilla-Caso-de-Uso.md` |
| **Dependencias** | `CU-000` · `PRC-009` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | Gestor, Alumno, AlumnoActa, Acta, Titulo, cambio de titulación, Titulo anterior, nuevo Titulo, antecedente académico, reconocimiento, Prerrequisito, requisito, Fecha, Normativa, Documento, histórico funcional, trazabilidad |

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

El propósito de `CU-007 — Cambiar de titulación` es permitir que un:

`Gestor`

realice el cambio funcional de titulación de un Alumno desde un contexto académico asociado a un Titulo anterior hacia otro correspondiente a un Titulo diferente, cuando se satisfagan las condiciones aplicables al nuevo contexto.

El objetivo del actor no consiste en modificar el Titulo anterior ni en alterar retroactivamente la participación académica existente, sino en conseguir que el mismo Alumno pueda pasar válidamente a un nuevo contexto de titulación conservando íntegramente el significado histórico de su trayectoria anterior.

Por tanto, el caso deberá permitir:

* identificar al Alumno;
* identificar el contexto académico anterior cuando exista;
* identificar el Titulo anterior;
* identificar el nuevo Titulo;
* comprobar que ambos Títulos son diferentes;
* determinar que la actuación corresponde realmente a un cambio de titulación;
* diferenciar el cambio de titulación de un traslado entre Actas del mismo Titulo, una incorporación ordinaria u otra actuación distinta;
* identificar las condiciones generales aplicables al nuevo Titulo;
* determinar las condiciones de acceso que deban encontrarse satisfechas para permitir el cambio;
* comprobar los Prerrequisitos exigibles;
* determinar la Normativa aplicable cuando corresponda;
* identificar los antecedentes académicos potencialmente relevantes;
* comprobar individualmente su validez;
* comprobar individualmente su aplicabilidad al nuevo contexto;
* determinar cuándo resulta necesario un reconocimiento;
* utilizar los reconocimientos válidos que correspondan sin crearlos implícitamente;
* comprobar las titulaciones previas y demás acreditaciones cuando resulten necesarias;
* conservar las prácticas, Resultados, requisitos satisfechos y demás hechos académicos anteriores dentro de su contexto histórico original;
* identificar las condiciones de obtención que deberán satisfacerse posteriormente dentro del nuevo Titulo;
* constituir, cuando corresponda, un `AlumnoActa` propio para la participación del Alumno en una Acta asociada al nuevo Titulo;
* conservar íntegramente las participaciones y hechos académicos anteriores;
* determinar las Fechas funcionales propias del cambio cuando resulten necesarias;
* comprobar la documentación y evidencia exigibles;
* identificar las consecuencias económicas que puedan derivarse del cambio sin asumir la gestión económica completa;
* comprobar que se satisfacen las condiciones necesarias para efectuar el cambio;
* consolidar el nuevo contexto de titulación cuando resulte procedente;
* provocar, cuando corresponda, la determinación posterior de la situación académica del nuevo `AlumnoActa`;
* comprobar la coherencia global del cambio;
* y conservar la trazabilidad e histórico funcional necesarios para reconstruir posteriormente lo ocurrido.

El Resultado satisfactorio deberá representar:

**un cambio de titulación válido y trazable hacia un Titulo diferente, con el contexto anterior conservado, las condiciones necesarias para efectuar el cambio comprobadas y los antecedentes anteriores utilizados únicamente cuando resulten válidos, aplicables y reconocidos cuando corresponda.**

El caso no deberá interpretar el cambio de titulación como:

* una modificación del Titulo anterior;
* una modificación retroactiva de un `AlumnoActa` histórico;
* la sustitución de una participación anterior;
* un traslado entre Actas correspondientes al mismo Titulo;
* una incorporación ordinaria sin cambio de titulación;
* un reconocimiento automático de antecedentes;
* una nueva realización de una Practica histórica;
* una copia automática de Resultados anteriores;
* una satisfacción automática de requisitos del nuevo Titulo;
* una copia de la situación académica anterior;
* una acreditación automática de información académica declarada;
* un Pago;
* una `ObligacionEconomica`;
* la emisión del Titulo;
* ni el cierre de un Acta.

---

## 2. Identificación funcional

| Campo | Valor |
| --------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Grupo funcional** | `CU-03-alumnos-instructores` |
| **Actor principal** | `Gestor` |
| **Actores secundarios** | No se identifica actualmente ningún actor secundario universalmente necesario. |
| **Prioridad** | Pendiente de priorización |
| **Proceso principal** | `PRC-009 — Gestionar un cambio de titulación` |
| **Requisitos relacionados** | `RF-ALU-003` · `RF-ALU-001` · `RF-ALU-005` · `RF-NOR-001` · `RF-NOR-002` · `RF-NOR-003` · `RF-CAL-001` · `RF-AUD-001` · `RF-AUD-003` · `RF-AUD-004` · `RF-PRA-007` · `RF-ECO-008` |
| **Reglas relacionadas** | `RN-ALU-006` · `RN-ALU-007` · `RN-TIT-002` · `RN-ALU-001` · `RN-ALU-002` · `RN-ALU-003` · `RN-ALU-010` · `RN-ALU-011` · `RN-NOR-001` · `RN-NOR-002` · `RN-NOR-003` · `RN-NOR-004` · `RN-NOR-005` · `RN-NOR-008` · `RN-CAL-001` · `RN-CAL-002` · `RN-PRA-008` · `RN-ECO-010` · `RN-AUD-001` · `RN-AUD-002` · `RN-AUD-005` · `RN-AUD-006` |

### 2.1. Objetivo funcional principal

El objetivo funcional principal es permitir al `Gestor` conseguir que un Alumno pase desde un contexto académico asociado a un Titulo anterior hacia otro correspondiente a un Titulo diferente cuando se satisfagan las condiciones necesarias para efectuar dicho cambio.

El Resultado buscado exige mantener simultáneamente:

`contexto académico anterior`

→ conservado conforme a su significado histórico;

`nuevo Titulo`

→ contexto de titulación diferente cuyas propias condiciones resultan aplicables;

y, cuando exista una nueva participación en una Acta:

`AlumnoActa del nuevo contexto`

→ participación independiente correspondiente al mismo Alumno y al nuevo contexto académico.

El cambio no deberá realizarse reescribiendo el contexto anterior para hacer que represente la situación posterior.

### 2.2. Actor principal

El actor principal es:

`Gestor`

porque persigue y ejecuta mediante su interacción con el Sistema el objetivo funcional de gestionar el cambio de titulación del Alumno.

La utilización de `Gestor` como actor no implica por sí sola que cualquier Usuario que actúe bajo dicho contexto pueda efectuar cualquier cambio de titulación.

La actuación concreta deberá respetar:

* la autorización efectiva correspondiente;
* las condiciones de acceso al nuevo Titulo;
* los Prerrequisitos exigibles;
* las reglas de negocio aplicables;
* la Normativa cuando corresponda;
* la evidencia necesaria;
* y las demás condiciones que determinen la validez funcional del cambio.

Deberán mantenerse diferenciados:

**capacidad funcional del Gestor**

de:

**autorización efectiva para una actuación concreta**

y de:

**validez funcional del cambio de titulación solicitado**.

### 2.3. Alumno afectado

El `Alumno` constituye el sujeto académico cuyo contexto de titulación cambia.

No se considera actor secundario de `CU-007` únicamente por resultar afectado por el cambio.

Su condición de Alumno no implica necesariamente que:

* solicite el cambio mediante interacción directa con el Sistema;
* lo autorice;
* lo ejecute;
* determine las condiciones de acceso aplicables;
* compruebe los Prerrequisitos;
* decida qué antecedentes resultan válidos o aplicables;
* determine qué elementos requieren reconocimiento;
* consolide el nuevo contexto;
* ni determine el Resultado final del caso.

El Alumno deberá mantenerse como la misma identidad académica antes y después del cambio.

El cambio de titulación no deberá crear un nuevo `Alumno`.

Si posteriormente una fuente responsable establece una interacción externa necesaria del Alumno durante este objetivo, deberá revisarse su posible incorporación como actor secundario.

### 2.4. Resultado funcional esperado

Cuando el caso finalice satisfactoriamente deberá existir una situación coherente en la que:

* pueda identificarse inequívocamente al Alumno;
* pueda determinarse el Titulo anterior cuando resulte necesario para interpretar y reconstruir el cambio;
* exista un nuevo Titulo diferente del anterior;
* el contexto académico anterior permanezca conservado;
* las condiciones de acceso necesarias para efectuar el cambio hayan sido comprobadas;
* los Prerrequisitos exigibles hayan sido comprobados individualmente;
* la Normativa aplicable haya sido determinada cuando resulte necesaria;
* los antecedentes anteriores permanezcan en su contexto histórico original;
* únicamente produzcan efectos en el nuevo contexto aquellos antecedentes que resulten válidos y aplicables;
* exista reconocimiento cuando este resulte necesario para producir dichos efectos;
* pueda determinarse la procedencia de los reconocimientos utilizados;
* las titulaciones previas se encuentren acreditadas cuando la acreditación resulte exigible;
* la información meramente declarada no haya sustituido indebidamente la evidencia necesaria;
* las prácticas y Resultados anteriores no hayan sido recreados ni modificados para adaptarlos al nuevo contexto;
* se hayan identificado las condiciones de obtención correspondientes al nuevo Titulo;
* exista un `AlumnoActa` propio cuando el nuevo contexto implique una nueva participación en una Acta;
* las Fechas funcionales propias del cambio se mantengan diferenciadas de las Fechas históricas de los antecedentes;
* las consecuencias documentales y económicas se encuentren correctamente diferenciadas;
* pueda determinarse posteriormente la situación académica propia del nuevo contexto;
* el cambio resulte globalmente coherente;
* y exista trazabilidad funcional suficiente para reconstruir la situación anterior, la decisión adoptada y el nuevo contexto constituido.

### 2.5. Frontera funcional principal

La frontera principal del caso se establece mediante el siguiente criterio:

**cambiar de titulación significa pasar hacia un Titulo diferente comprobando las condiciones aplicables al nuevo contexto, sin modificar retroactivamente la trayectoria académica anterior ni trasladar automáticamente sus efectos al nuevo Titulo.**

Por tanto:

* cambio de titulación no equivale a traslado entre Actas del mismo Titulo;
* cambio de titulación no equivale a incorporación ordinaria;
* Titulo anterior no se transforma en nuevo Titulo;
* participación anterior no se transforma en participación nueva;
* condición definida para el nuevo Titulo no equivale a condición satisfecha;
* requisito satisfecho anteriormente no equivale automáticamente a requisito satisfecho en el nuevo Titulo;
* antecedente existente no equivale a antecedente válido;
* antecedente válido no equivale automáticamente a antecedente aplicable;
* antecedente aplicable no equivale automáticamente a antecedente reconocido;
* reconocimiento no equivale a cambio de titulación;
* titulación declarada no equivale a titulación acreditada;
* Practica histórica no equivale a nueva realización;
* Resultado anterior no equivale a Resultado obtenido en el nuevo contexto;
* situación académica anterior no equivale a situación académica posterior;
* Documento existente no equivale automáticamente a evidencia suficiente;
* hecho económico anterior no equivale a nueva consecuencia económica;
* y `Auditoria` no sustituye el histórico funcional del cambio.

---

## 3. Alcance

### 3.1. Incluido en el caso de uso

`CU-007 — Cambiar de titulación` comprende la interacción funcional mediante la que el `Gestor` solicita y gestiona el paso de un Alumno desde un contexto académico asociado a un Titulo anterior hacia otro correspondiente a un Titulo diferente.

El caso comprende, cuando corresponda:

* identificar al Alumno afectado;
* identificar el contexto académico anterior;
* identificar el `AlumnoActa` anterior cuando exista y resulte relevante;
* identificar el Acta asociada al contexto anterior cuando corresponda;
* identificar el Titulo anterior;
* identificar el nuevo Titulo;
* comprobar que ambos Títulos son diferentes;
* determinar que la actuación constituye realmente un cambio de titulación;
* diferenciar el cambio de titulación de un traslado entre Actas del mismo Titulo;
* diferenciarlo de una incorporación ordinaria;
* diferenciarlo de una corrección de datos, modificación administrativa u otra actuación distinta;
* identificar las condiciones generales definidas para el nuevo Titulo;
* distinguir las condiciones de acceso de aquellas cuya satisfacción solo será necesaria posteriormente para obtener el Titulo;
* determinar las condiciones de acceso aplicables;
* comprobar los Prerrequisitos exigibles;
* determinar la Normativa aplicable cuando la validez del cambio o de alguna condición dependa de ella;
* identificar antecedentes académicos potencialmente relevantes;
* comprobar individualmente su validez;
* comprobar individualmente su aplicabilidad respecto de condiciones concretas del nuevo Titulo;
* determinar cuándo resulta necesario reconocimiento;
* utilizar reconocimientos válidos cuando correspondan;
* conservar la procedencia de los antecedentes reconocidos;
* comprobar titulaciones previas cuando sean necesarias para acceso o Prerrequisitos;
* diferenciar información académica declarada de información acreditada;
* comprobar la evidencia correspondiente cuando resulte necesaria;
* considerar prácticas anteriores sin recrearlas dentro del nuevo contexto;
* considerar Resultados anteriores sin modificarlos;
* considerar requisitos previamente satisfechos como antecedentes, sin trasladarlos automáticamente;
* identificar las condiciones de obtención aplicables al nuevo Titulo;
* determinar el nuevo contexto de participación;
* constituir, cuando corresponda, un nuevo `AlumnoActa`;
* conservar íntegramente las participaciones y hechos académicos anteriores;
* determinar las Fechas funcionales propias del cambio cuando resulten necesarias;
* comprobar los Documentos o evidencias exigibles;
* identificar las consecuencias económicas derivadas del cambio cuando existan;
* comprobar que se reúnen las condiciones necesarias para efectuar el cambio;
* distinguir las condiciones necesarias para efectuarlo de aquellas que deberán satisfacerse posteriormente;
* consolidar el nuevo contexto cuando resulte procedente;
* provocar, cuando corresponda, una nueva determinación de la situación académica del `AlumnoActa` del nuevo contexto;
* comprobar la coherencia global;
* y conservar la trazabilidad e histórico funcional necesarios.

### 3.2. Fuera del caso de uso

No forma parte del objetivo propio de `CU-007`:

* modificar la definición general del Titulo anterior;
* modificar la definición general del nuevo Titulo;
* modificar los requisitos generales definidos para un Titulo;
* modificar sus Prerrequisitos generales;
* modificar su estructura académica;
* eliminar el contexto académico anterior;
* modificar retroactivamente un `AlumnoActa` histórico para representar el nuevo contexto;
* sustituir una participación histórica por otra posterior;
* ejecutar un traslado entre Actas cuando ambas correspondan al mismo Titulo;
* gestionar una incorporación ordinaria que no represente un cambio de titulación;
* crear reconocimientos implícitos;
* asumir la gestión completa del proceso especializado de reconocimiento;
* crear artificialmente prácticas históricas dentro del nuevo contexto;
* modificar Resultados anteriores;
* generar artificialmente un nuevo Resultado académico;
* gestionar completamente la realización de una Practica;
* gestionar completamente una convocatoria de Examen;
* acreditar por sí mismo una evidencia cuando corresponda a un objetivo funcional especializado;
* considerar automáticamente satisfechos los requisitos del nuevo Titulo;
* determinar artificialmente una situación académica favorable;
* copiar la situación académica anterior;
* gestionar completamente obligaciones económicas o Pagos;
* emitir el Titulo;
* cerrar un Acta;
* ni modificar hechos históricos para simplificar la representación del cambio.

Estas responsabilidades deberán permanecer en los procesos o casos de uso responsables cuando dispongan de objetivo funcional propio.

`CU-007` podrá:

* requerir;
* provocar;
* utilizar;
* o consumir

Resultados pertenecientes a dichos ámbitos sin asumir por ello su responsabilidad funcional completa.

### 3.3. Frontera frente al traslado entre Actas

`CU-007` deberá mantenerse diferenciado de:

`CU-006 — Trasladar un Alumno entre Actas`

y del proceso:

`PRC-008 — Trasladar un Alumno entre Actas`.

La frontera es:

**Traslado entre Actas**

→ cambio entre Actas correspondientes al mismo Titulo.

**Cambio de titulación**

→ paso hacia un Titulo diferente, con revisión del nuevo contexto académico aplicable.

Cuando la actuación corresponda únicamente al paso desde una Acta hacia otra Acta del mismo Titulo deberá utilizarse el objetivo funcional de traslado.

Cuando el Alumno pase hacia un Titulo diferente deberá utilizarse `CU-007`.

No deberá utilizarse `AlumnoActaTraslado` como sustituto conceptual de un cambio de titulación.

### 3.4. Frontera frente a la incorporación ordinaria

La creación de un nuevo `AlumnoActa` podrá formar parte del Resultado de `CU-007` cuando el nuevo contexto implique participación en una Acta correspondiente al nuevo Titulo.

Sin embargo:

**crear una participación como consecuencia de un cambio de titulación**

no equivale a:

**incorporar ordinariamente un Alumno a un Acta**.

`CU-007` conserva como parte de su significado funcional la existencia del contexto anterior y el paso hacia una titulación diferente.

Cuando no exista dicho cambio funcional y la actuación corresponda únicamente a una incorporación ordinaria deberá utilizarse el objetivo responsable de dicha incorporación.

### 3.5. Frontera frente al reconocimiento de antecedentes

`CU-007` deberá:

* identificar antecedentes potencialmente aprovechables;
* comprobar su validez;
* comprobar su aplicabilidad;
* determinar cuándo resulta necesario reconocimiento;
* utilizar reconocimientos válidos existentes cuando corresponda;
* y conservar la relación entre antecedente, reconocimiento y efecto producido.

Sin embargo:

`CU-007`

no deberá absorber el objetivo funcional especializado de reconocer antecedentes.

Cuando resulte necesario crear o gestionar formalmente un reconocimiento deberá utilizarse el objetivo funcional responsable de dicho reconocimiento.

El reconocimiento constituye un mecanismo mediante el que un antecedente válido puede producir efectos en el nuevo contexto.

No constituye por sí mismo el cambio de titulación.

### 3.6. Frontera frente a la acreditación mediante evidencia

Cuando una condición de acceso, Prerrequisito u otra exigencia requiera evidencia, `CU-007` deberá comprobar que exista soporte suficiente para continuar cuando corresponda.

Sin embargo:

* Documento no equivale automáticamente a evidencia válida;
* información declarada no equivale a acreditación;
* titulación declarada no equivale a titulación acreditada;
* y disponer de evidencia no implica automáticamente que el cambio resulte procedente.

Cuando la generación o gestión formal de una acreditación constituya un objetivo funcional independiente deberá permanecer en su proceso o caso de uso responsable.

### 3.7. Frontera frente a la situación académica

El cambio de titulación deberá conservar la situación académica correspondiente al contexto anterior.

Cuando el nuevo contexto implique un nuevo `AlumnoActa`, este deberá disponer de una situación académica propia conforme a las condiciones que realmente resulten aplicables.

`CU-007` no deberá copiar la situación anterior ni determinar artificialmente una situación favorable.

La determinación completa de la situación académica constituye una responsabilidad funcional diferenciada.

### 3.8. Frontera frente a las consecuencias económicas

El cambio de titulación podrá provocar consecuencias económicas.

`CU-007` deberá poder:

* identificar que existen;
* mantenerlas diferenciadas de los hechos económicos anteriores;
* y derivarlas al ámbito funcional responsable.

No deberá:

* modificar Pagos anteriores;
* modificar `ObligacionEconomica` históricas;
* reinterpretar hechos económicos previos;
* ni absorber la gestión económica completa.

### 3.9. Conservación del histórico funcional

El cambio de titulación no deberá reescribir el pasado para representar únicamente la situación vigente.

Deberá poder reconstruirse posteriormente, cuando corresponda:

* qué Alumno fue objeto del cambio;
* cuál era el Titulo anterior;
* cuál fue el nuevo Titulo;
* qué contexto académico existía previamente;
* qué nuevo contexto se constituyó;
* qué condiciones de acceso se comprobaron;
* qué Prerrequisitos resultaban aplicables;
* qué antecedentes se consideraron;
* cuáles resultaron válidos;
* cuáles resultaron aplicables;
* cuáles requirieron reconocimiento;
* qué reconocimientos se utilizaron;
* qué evidencia o Documentos intervinieron;
* qué Fechas fueron relevantes;
* qué Normativa resultaba aplicable;
* qué consecuencias económicas se produjeron;
* y cuál fue la evolución académica posterior.

La reconstrucción del significado funcional no deberá depender exclusivamente de `Auditoria`.

---

## 4. Actores

### 4.1. Actor principal — Gestor

El actor principal de `CU-007` es:

`Gestor`.

`Gestor` representa el agente externo que persigue el objetivo de realizar mediante el Sistema el cambio de titulación de un Alumno hacia un Titulo diferente.

Su participación comprende funcionalmente:

* iniciar la solicitud de cambio;
* aportar o seleccionar la información inicial necesaria;
* conocer las comprobaciones o decisiones que requieran interacción;
* aportar información adicional cuando corresponda;
* realizar las actuaciones funcionales que pertenezcan a su responsabilidad;
* y conocer el Resultado del cambio.

La asociación del actor con `CU-007` no deberá interpretarse como autorización universal.

Deberán mantenerse diferenciados:

`Gestor`

→ actor funcional;

`Usuario`

→ identidad de acceso cuando corresponda;

`Rol` / `Permiso`

→ mecanismos mediante los que podrá determinarse la autorización efectiva;

y:

`condiciones del cambio`

→ criterios funcionales que determinan si la actuación puede producir válidamente su Resultado.

Por tanto:

**actor válido ≠ actuación automáticamente autorizada**

y:

**actuación autorizada ≠ cambio de titulación funcionalmente válido**.

### 4.2. Alumno como sujeto funcional afectado

El `Alumno` representa la identidad académica de la Persona cuyo contexto de titulación cambia.

El Alumno deberá ser el mismo antes y después del cambio.

No deberá crearse otro Alumno para representar:

* el nuevo Titulo;
* una nueva participación;
* antecedentes reconocidos;
* ni la nueva situación académica.

Su trayectoria anterior y posterior deberá permanecer relacionada con la misma identidad académica.

El `Alumno` no se considera actualmente actor secundario universal de `CU-007`.

El hecho de ser:

* objeto del cambio;
* titular de la trayectoria académica;
* sujeto de los requisitos;
* sujeto de las acreditaciones;
* sujeto de los antecedentes;
* o beneficiario o afectado por el Resultado

no constituye por sí solo interacción actor–Sistema.

Si posteriormente se determina que el propio Alumno debe participar necesariamente mediante una interacción externa concreta para alcanzar el objetivo de este caso, deberá revisarse esta decisión y documentar únicamente la interacción realmente justificada.

### 4.3. Ausencia actual de actores secundarios universales

No se identifica actualmente ningún actor secundario externo cuya participación resulte obligatoria en todos los recorridos de `CU-007`.

No deberán convertirse artificialmente en actores:

* Titulo;
* Acta;
* AlumnoActa;
* Documento;
* Normativa;
* reconocimiento;
* Auditoria;
* gestión económica;
* situación académica;
* procesos relacionados;
* servicios;
* repositorios;
* bases de datos;
* ni otros mecanismos internos del Sistema.

La aparición posterior de un organismo o sistema externo en alguno de los recorridos únicamente justificará su incorporación como actor secundario cuando exista una interacción funcional externa real y suficientemente relevante.

### 4.4. Autorización del Gestor

La condición de `Gestor` no deberá utilizarse como sustituto de la comprobación de autorización efectiva.

Cuando el cambio de titulación sea una actuación protegida deberá determinarse la autorización aplicable mediante los mecanismos de seguridad vigentes.

Esta comprobación deberá mantenerse diferenciada de:

* la existencia del Alumno;
* la existencia del Titulo anterior;
* la existencia del nuevo Titulo;
* la diferencia entre ambos;
* las condiciones de acceso;
* los Prerrequisitos;
* la Normativa;
* la evidencia;
* la validez de los antecedentes;
* su aplicabilidad;
* la necesidad de reconocimiento;
* y la coherencia funcional del cambio.

Una autorización suficiente permitirá realizar la actuación protegida desde el punto de vista de seguridad.

No implicará por sí sola que:

**el cambio de titulación sea funcionalmente procedente.**

---

## 5. Disparador

### 5.1. Inicio ordinario

El caso de uso comienza cuando un:

`Gestor`

solicita gestionar el cambio de titulación de un Alumno desde un contexto académico anterior hacia otro correspondiente a un Titulo diferente.

La solicitud deberá permitir identificar suficientemente, de forma inicial:

* el Alumno;
* el Titulo al que pretende cambiar;
* el contexto académico anterior cuando se encuentre disponible;
* el Titulo anterior cuando pueda determinarse inicialmente;
* y las circunstancias necesarias para interpretar la actuación solicitada cuando resulten conocidas.

No será necesario que toda la información funcional quede validada antes de iniciar el caso.

La interacción comienza precisamente para que el Sistema pueda realizar las comprobaciones necesarias.

### 5.2. La solicitud no implica procedencia

La solicitud de cambio de titulación no implica por sí misma que:

* el Alumno exista;
* el contexto académico anterior pueda determinarse;
* exista un `AlumnoActa` anterior;
* el Titulo anterior pueda identificarse;
* el nuevo Titulo exista;
* ambos Títulos sean diferentes;
* la actuación constituya realmente un cambio de titulación;
* el actor disponga de autorización suficiente;
* el Alumno reúna las condiciones de acceso;
* se satisfagan los Prerrequisitos exigibles;
* exista evidencia suficiente;
* la Normativa permita el cambio;
* los antecedentes anteriores continúen siendo válidos;
* dichos antecedentes resulten aplicables al nuevo Titulo;
* exista reconocimiento cuando resulte necesario;
* deba constituirse un nuevo `AlumnoActa`;
* la documentación sea suficiente;
* existan o no consecuencias económicas;
* el nuevo contexto resulte coherente;
* el cambio llegue a resultar efectivo;
* ni el Resultado sea satisfactorio.

Por tanto:

**solicitud de cambio de titulación**

no equivale a:

**cambio de titulación realizado**.

### 5.3. Identificación inicial del nuevo Titulo

Para iniciar el objetivo deberá existir una intención funcional suficientemente identificable de pasar hacia un:

`Titulo`

que se presenta como distinto del contexto de titulación anterior.

La identificación inicial del nuevo Titulo no implica todavía que:

* exista realmente;
* resulte aplicable al Alumno;
* pueda accederse a él;
* sus Prerrequisitos se encuentren satisfechos;
* la Normativa permita el cambio;
* ni pueda consolidarse el nuevo contexto.

Estas comprobaciones pertenecen al recorrido del caso de uso.

### 5.4. Contexto académico anterior

El caso podrá iniciarse aunque parte del contexto académico anterior todavía deba ser determinada durante el recorrido.

Cuando exista información inicial podrá aportarse, entre otros elementos:

* `AlumnoActa`;
* Acta;
* Titulo anterior;
* participación académica;
* prácticas;
* Resultados;
* requisitos previamente satisfechos;
* reconocimientos;
* Documentos;
* Fechas;
* o demás hechos históricos relevantes.

Su aportación inicial no implica que todos esos elementos resulten posteriormente:

* necesarios;
* válidos;
* aplicables;
* reconocibles;
* ni utilizables

en el nuevo contexto.

---

## 6. Precondiciones

### 6.1. Criterio de precondición

Las precondiciones de `CU-007` deberán limitarse a circunstancias que deban existir antes de iniciar la interacción.

No deberán utilizarse como precondiciones aquellas condiciones cuya comprobación forme parte precisamente del propio recorrido del caso de uso.

En particular, no se presuponen como verdaderas antes de iniciar `CU-007`:

* la existencia efectiva del Alumno identificado;
* la existencia de un `AlumnoActa` anterior;
* la existencia del Titulo anterior;
* la existencia o validez del nuevo Titulo;
* la diferencia entre ambos Títulos;
* la naturaleza real de la actuación;
* la autorización efectiva del actor;
* la aplicabilidad de una Normativa determinada;
* el cumplimiento de las condiciones de acceso;
* el cumplimiento de los Prerrequisitos;
* la suficiencia de la evidencia;
* la existencia de antecedentes aprovechables;
* la validez de dichos antecedentes;
* su aplicabilidad al nuevo Titulo;
* la existencia de reconocimiento;
* la acreditación de titulaciones previas;
* la posibilidad de constituir un nuevo `AlumnoActa`;
* la suficiencia documental;
* la existencia o ausencia de consecuencias económicas;
* la coherencia del nuevo contexto;
* ni la efectividad del cambio.

Estas circunstancias deberán comprobarse en el momento funcional correspondiente.

### 6.2. Contexto funcional de acceso

Deberá existir un contexto funcional desde el que un:

`Gestor`

pueda iniciar la interacción con el Sistema para solicitar el cambio de titulación.

Esta precondición identifica únicamente la posibilidad funcional de iniciar el objetivo.

No implica que:

* la actuación se encuentre autorizada;
* el cambio sea válido;
* las entidades inicialmente identificadas existan;
* las condiciones del nuevo Titulo se satisfagan;
* el Alumno pueda acceder al nuevo contexto;
* ni el Resultado vaya a ser satisfactorio.

### 6.3. Capacidad de aportar una solicitud identificable

La interacción deberá poder comenzar a partir de una solicitud suficientemente identificable para que el Sistema pueda iniciar las comprobaciones correspondientes.

La solicitud podrá aportar inicialmente:

* Alumno;
* contexto académico anterior;
* `AlumnoActa` anterior cuando sea conocido;
* Titulo anterior cuando sea conocido;
* nuevo Titulo propuesto;
* motivo o circunstancia cuando resulte conocida;
* Documentos o evidencias inicialmente disponibles;
* y demás información que pueda resultar relevante.

La existencia de estos datos en la solicitud no establece todavía su:

* existencia real;
* correspondencia;
* validez;
* vigencia;
* aplicabilidad;
* acreditación;
* reconocimiento;
* autorización;
* ni suficiencia funcional.

### 6.4. Condiciones evaluadas durante el caso

Las condiciones necesarias relativas a:

* existencia e identificación del Alumno;
* determinación del contexto académico anterior;
* identificación del Titulo anterior;
* existencia del nuevo Titulo;
* diferencia entre Titulo anterior y nuevo Titulo;
* correspondencia funcional de la actuación con un cambio de titulación;
* autorización efectiva cuando resulte exigible;
* condiciones de acceso;
* Prerrequisitos;
* Normativa;
* Fechas;
* evidencia;
* titulaciones previas;
* antecedentes académicos;
* validez de los antecedentes;
* aplicabilidad al nuevo Titulo;
* reconocimiento;
* documentación;
* participación en una Acta del nuevo Titulo;
* consecuencias económicas;
* condiciones necesarias para efectuar el cambio;
* y coherencia global

se mantienen como:

**condiciones de procedencia comprobadas durante el flujo de CU-007**.

Su definición funcional deberá interpretarse conjuntamente con:

* §3 — Alcance;
* §7 — Flujo principal;
* §8 — Flujos alternativos;
* §9 — Excepciones;
* §10 — Postcondiciones;
* §11 — Reglas de negocio relacionadas;
* §12 — Requisitos funcionales relacionados;
* y §19 — Criterios de aceptación.

No deberán interpretarse como condiciones que el caso presupone satisfechas antes de comenzar.

### 6.5. Diferencia entre condición de acceso y condición de obtención

No todas las condiciones definidas para el nuevo Titulo deberán encontrarse satisfechas antes de efectuar el cambio de titulación.

Deberán mantenerse diferenciadas:

**condiciones necesarias para acceder o efectuar el cambio**

de:

**condiciones cuya satisfacción corresponde posteriormente al recorrido necesario para obtener el nuevo Titulo**.

La existencia de condiciones de obtención todavía pendientes no deberá convertirse artificialmente en impedimento para iniciar `CU-007`.

Durante el caso deberá determinarse cuáles de ellas resultan exigibles en el momento del cambio.

### 6.6. Consecuencia de una condición no satisfecha

Cuando durante el recorrido se compruebe que una condición necesaria para efectuar el cambio no se satisface:

* deberá aplicarse el recorrido alternativo, excepción o terminación funcional correspondiente;
* no deberá falsearse la situación funcional para permitir continuar;
* no deberán considerarse satisfechas condiciones inexistentes;
* no deberán trasladarse automáticamente requisitos del contexto anterior;
* no deberán crearse reconocimientos artificiales;
* no deberá consolidarse el cambio cuando dicha condición impida su realización;
* y el Resultado deberá corresponder con lo realmente alcanzado.

Por tanto:

**condición necesaria para realizar el cambio de titulación**

no equivale necesariamente a:

**precondición para iniciar CU-007**.

---

## 7. Flujo principal

### 7.1. Recorrido ordinario de éxito

El flujo principal representa el recorrido en el que la actuación solicitada corresponde realmente a un cambio de titulación, se satisfacen las condiciones necesarias y el nuevo contexto puede consolidarse satisfactoriamente.

1. El `Gestor` solicita gestionar el cambio de titulación de un Alumno.
2. El Sistema solicita o determina la información necesaria para identificar al Alumno.
3. El `Gestor` identifica o selecciona al Alumno correspondiente.
4. El Sistema comprueba que el Alumno existe y puede identificarse inequívocamente.
5. El Sistema determina el contexto académico anterior relevante cuando exista.
6. El Sistema identifica el `AlumnoActa` anterior cuando forme parte de dicho contexto.
7. El Sistema identifica el Titulo correspondiente al contexto académico anterior cuando resulte necesario para interpretar el cambio.
8. El `Gestor` identifica o selecciona el nuevo Titulo solicitado.
9. El Sistema comprueba que el nuevo Titulo existe.
10. El Sistema comprueba que el Titulo anterior y el nuevo Titulo son diferentes.
11. El Sistema determina que la actuación solicitada corresponde funcionalmente a un cambio de titulación y no a un traslado entre Actas del mismo Titulo, una incorporación ordinaria u otra actuación diferente.
12. El Sistema determina la autorización efectiva del `Gestor` cuando el cambio constituya una actuación protegida.
13. El Sistema identifica las condiciones generales definidas para el nuevo Titulo.
14. El Sistema diferencia las condiciones necesarias para permitir el acceso o efectuar el cambio de aquellas cuya satisfacción corresponde posteriormente a la obtención del nuevo Titulo.
15. El Sistema determina las condiciones de acceso aplicables al Alumno.
16. El Sistema identifica los Prerrequisitos exigibles en el momento correspondiente.
17. El Sistema determina la Normativa aplicable cuando las condiciones del cambio dependan de ella.
18. El Sistema determina las Fechas funcionales relevantes para interpretar las condiciones cuya comprobación dependa del tiempo.
19. El Sistema comprueba individualmente las condiciones de acceso necesarias.
20. El Sistema comprueba individualmente los Prerrequisitos exigibles.
21. Cuando una condición o Prerrequisito requiera acreditación, el Sistema comprueba la existencia y suficiencia de la evidencia correspondiente.
22. El Sistema identifica los antecedentes académicos del Alumno que puedan resultar potencialmente relevantes para el nuevo Titulo.
23. Para cada antecedente potencialmente relevante, el Sistema comprueba individualmente su validez.
24. Para cada antecedente válido, el Sistema comprueba individualmente su aplicabilidad respecto de una condición concreta del nuevo Titulo.
25. Cuando un antecedente deba producir efectos en el nuevo contexto, el Sistema determina si resulta necesario reconocimiento.
26. Cuando el reconocimiento formal resulte necesario y ya exista el `AlumnoActa` de destino, se utiliza el comportamiento funcional responsable y se obtiene el Resultado correspondiente. Si el `AlumnoActa` aún debe constituirse en el paso 36, la valoración del antecedente permanece preliminar y su reconocimiento formal queda pendiente hasta que exista dicho destino.
27. El Sistema utiliza únicamente los reconocimientos válidos vinculados al `AlumnoActa` de destino para la finalidad concreta a la que resulten aplicables; no atribuye todavía efecto a los antecedentes pendientes de reconocimiento.
28. El Sistema conserva la relación funcional necesaria entre:

    * antecedente;
    * evidencia;
    * reconocimiento;
    * condición afectada;
    * y efecto producido.
29. Cuando una titulación previa resulte necesaria para acceso o Prerrequisito, el Sistema comprueba individualmente su acreditación.
30. El Sistema mantiene diferenciada la información académica meramente declarada de aquella suficientemente acreditada.
31. Cuando una Practica anterior pueda resultar relevante, el Sistema conserva su realización histórica original y determina únicamente los efectos que pueda producir conforme a las reglas aplicables.
32. Cuando un Resultado anterior pueda resultar relevante, el Sistema conserva su contexto original y determina individualmente si puede producir efectos respecto del nuevo Titulo.
33. Cuando un requisito satisfecho anteriormente pueda resultar relevante, el Sistema lo trata como antecedente y evita trasladarlo automáticamente como satisfecho al nuevo contexto.
34. El Sistema determina las condiciones de obtención que deberán satisfacerse posteriormente dentro del nuevo Titulo.
35. El Sistema determina el nuevo contexto de participación que corresponda al Alumno.
36. Cuando el nuevo contexto implique participación en una Acta correspondiente al nuevo Titulo, el Sistema identifica o constituye un `AlumnoActa` propio para dicha participación. Una vez existente, el reconocimiento formal de los antecedentes que quedaron pendientes corresponde a su objetivo funcional responsable y puede determinarse posteriormente para ese destino.
37. El Sistema comprueba que el nuevo `AlumnoActa`, cuando exista, corresponde al mismo Alumno y mantiene identidad funcional independiente respecto de cualquier participación anterior.
38. El Sistema garantiza que el contexto académico anterior permanece íntegramente conservado.
39. El Sistema determina las Fechas funcionales propias del cambio que deban conservarse.
40. El Sistema comprueba los Documentos o evidencias adicionales que resulten necesarios para el cambio o para alguna de sus condiciones.
41. Cuando existan consecuencias económicas, el Sistema identifica dichas consecuencias y utiliza o deriva su tratamiento al ámbito funcional responsable.
42. El Sistema comprueba que el Alumno reúne todas las condiciones cuya satisfacción resulta necesaria para efectuar el cambio en ese momento.
43. El Sistema comprueba que las condiciones todavía pendientes cuya satisfacción corresponde a fases posteriores no han sido tratadas indebidamente como condiciones de acceso.
44. El Sistema consolida el cambio de titulación hacia el nuevo Titulo.
45. La consolidación conserva, cuando corresponda:

    * contexto anterior;
    * nuevo contexto;
    * condiciones comprobadas;
    * antecedentes considerados;
    * antecedentes utilizados;
    * reconocimientos;
    * evidencia;
    * Documentos;
    * Fechas;
    * Normativa;
    * consecuencias económicas;
    * y demás elementos necesarios para interpretar posteriormente el cambio.
46. Cuando corresponda, se utiliza posteriormente el comportamiento funcional responsable de determinar la situación académica propia del nuevo `AlumnoActa`.
47. El Sistema comprueba la coherencia global entre:

    * Alumno;
    * Titulo anterior;
    * nuevo Titulo;
    * contexto académico anterior;
    * nuevo contexto académico;
    * condiciones de acceso;
    * Prerrequisitos;
    * antecedentes considerados;
    * antecedentes utilizados;
    * reconocimientos;
    * Documentos;
    * evidencias;
    * Fechas;
    * Normativa;
    * consecuencias económicas;
    * situación académica posterior cuando haya sido determinada;
    * y demás circunstancias funcionales relevantes.
48. Una vez consolidado el cambio y comprobada satisfactoriamente la coherencia global, el Sistema conserva la trazabilidad e histórico funcional necesarios.
49. El Sistema determina el Resultado funcional:

    `Cambio de titulación realizado`.
50. El Sistema proporciona al `Gestor` dicho Resultado como parte de la interacción ordinaria del caso de uso.

### 7.2. Principio de conservación durante el flujo

Durante todo el recorrido deberá mantenerse:

`Alumno`

→ misma identidad académica;

`contexto académico anterior`

→ conservado conforme a su significado histórico;

`nuevo Titulo`

→ nuevo contexto de titulación cuyas propias condiciones deben aplicarse;

y, cuando exista una nueva participación:

`AlumnoActa anterior`

→ participación histórica conservada;

`AlumnoActa del nuevo contexto`

→ participación funcional independiente.

El cambio no deberá representarse mediante la modificación retroactiva del contexto anterior.

### 7.3. Tratamiento de antecedentes durante el flujo

Los antecedentes procedentes de la trayectoria anterior deberán atravesar conceptualmente, cuando corresponda, las siguientes comprobaciones:

**antecedente existente**

→ **potencialmente relevante**

→ **válido**

→ **aplicable a una condición concreta del nuevo Titulo**

→ **acreditado cuando corresponda**

→ **reconocido cuando resulte necesario**

→ **utilizable en el nuevo contexto**.

Cada transición expresa una condición funcional distinta.

No deberá inferirse automáticamente una etapa posterior únicamente porque se haya satisfecho la anterior.

En particular:

* existencia no implica validez;
* validez no implica aplicabilidad;
* aplicabilidad no implica acreditación;
* acreditación no implica reconocimiento;
* reconocimiento no implica aplicación a cualquier condición;
* y utilización de un antecedente no implica satisfacción completa del nuevo Titulo.

### 7.4. Condiciones de acceso y condiciones posteriores

Durante el flujo deberá mantenerse una separación explícita entre:

**condiciones cuya satisfacción resulta necesaria para efectuar el cambio**

y:

**condiciones que deberán satisfacerse posteriormente para obtener el nuevo Titulo**.

El Sistema deberá evitar tanto:

* consolidar un cambio cuando falta una condición realmente necesaria para acceder;

como:

* impedir indebidamente el cambio porque todavía no se haya satisfecho una condición cuya exigibilidad pertenece a una fase académica posterior.

### 7.5. Momento de consolidación

Las actuaciones previas al paso 44 constituyen:

* identificación;
* comprobación;
* evaluación;
* acreditación;
* reconocimiento cuando corresponda;
* preparación del nuevo contexto;
* y demás actuaciones funcionales previas.

Por sí solas no deberán interpretarse como:

`Cambio de titulación realizado`.

La efectividad funcional del cambio deberá quedar determinada mediante la consolidación del nuevo contexto una vez satisfechas las condiciones necesarias.

### 7.6. Resultado del flujo principal

El recorrido principal termina exclusivamente con:

`Cambio de titulación realizado`.

Este Resultado significa que:

* se ha producido efectivamente el paso hacia un Titulo diferente;
* se han satisfecho las condiciones necesarias para efectuarlo;
* el contexto anterior se mantiene conservado;
* el nuevo contexto ha quedado correctamente constituido;
* los antecedentes utilizados han superado las comprobaciones aplicables;
* los reconocimientos necesarios permanecen diferenciados del propio cambio;
* la coherencia global ha sido comprobada;
* y la trazabilidad funcional necesaria ha sido conservada.

El Resultado:

`Cambio de titulación realizado`

no implica por sí mismo que:

* todas las condiciones de obtención del nuevo Titulo se encuentren satisfechas;
* todos los antecedentes anteriores hayan sido aprovechados;
* exista un Resultado académico favorable;
* la situación académica posterior sea necesariamente favorable;
* el Alumno haya obtenido el nuevo Titulo;
* no existan obligaciones académicas pendientes;
* no existan consecuencias económicas;
* ni el Acta correspondiente se encuentre cerrada.

### 7.7. Resultado negativo previsto

Los recorridos que impidan consolidar válidamente el cambio deberán terminar, dentro del alcance de `CU-007`, con:

`Cambio de titulación no realizado`.

Las diferentes causas deberán conservar su significado específico en:

* §8 — Flujos alternativos;
* §9 — Excepciones;
* y posteriormente en las representaciones UML que lleguen a justificarse.

La existencia de varias causas de terminación no exige crear un Resultado funcional diferente para cada causa.

Dentro del alcance actual del caso se mantienen únicamente dos Resultados finales:

* `Cambio de titulación realizado`;
* `Cambio de titulación no realizado`.

No se establece actualmente un tercer Resultado:

`Cambio de titulación indeterminado`.

La existencia de fases intermedias en las que todavía se estén comprobando condiciones no constituye por sí misma un Resultado final adicional.

---

## 8. Flujos alternativos

### 8.1. No existen antecedentes aprovechables

Después de comprobar el contexto académico anterior puede determinarse que ninguno de los antecedentes identificados resulta finalmente utilizable dentro del nuevo Titulo.

En este caso:

1. el Sistema conserva íntegramente los antecedentes dentro de su contexto histórico;
2. no crea reconocimientos artificiales;
3. no copia requisitos satisfechos anteriormente;
4. no recrea prácticas;
5. no modifica Resultados;
6. determina las condiciones del nuevo Titulo sin considerar satisfecho ningún elemento por dichos antecedentes;
7. continúa comprobando las condiciones necesarias para efectuar el cambio;
8. y podrá consolidar el cambio cuando dichas condiciones se satisfagan por otros medios válidos.

La inexistencia de antecedentes aprovechables no impide por sí misma:

`Cambio de titulación realizado`.

### 8.2. Existen antecedentes válidos pero no aplicables

Puede existir un antecedente que continúe siendo válido en su contexto original pero no resulte aplicable a ninguna condición concreta del nuevo Titulo.

En este caso:

1. el antecedente permanece conservado dentro del histórico académico del Alumno;
2. podrá conservarse que fue considerado cuando resulte funcionalmente necesario;
3. no produce efectos dentro del nuevo contexto;
4. no se modifica para hacerlo aplicable;
5. no se reconoce artificialmente;
6. y el caso continúa con los demás antecedentes y condiciones.

Por tanto:

**antecedente válido**

no equivale a:

**antecedente aplicable**.

### 8.3. Antecedente que requiere reconocimiento

Cuando un antecedente resulte:

* válido;
* potencialmente aplicable;
* y necesite reconocimiento

antes de poder producir efectos dentro del nuevo contexto:

1. el Sistema determina la necesidad de reconocimiento;
2. utiliza el comportamiento funcional responsable;
3. obtiene el Resultado correspondiente;
4. cuando exista reconocimiento válido, el antecedente podrá producir exclusivamente los efectos reconocidos;
5. cuando el reconocimiento no resulte favorable o no llegue a existir, el antecedente no deberá utilizarse para satisfacer la condición correspondiente;
6. el cambio podrá continuar cuando dicha ausencia no impida satisfacer por otros medios una condición necesaria;
7. y deberá conservarse la trazabilidad entre antecedente, reconocimiento, condición y efecto.

El reconocimiento permanece funcionalmente diferenciado de:

`CU-007 — Cambiar de titulación`.

Un `Reconocimiento` formal requiere un `AlumnoActa` de destino existente y una condición concreta. Antes de constituir una nueva participación se puede valorar la pertinencia de un antecedente y acreditar las condiciones de acceso, pero no consolidar ni utilizar para ese destino un reconocimiento todavía imposible. Si una condición indispensable para efectuar el cambio exigiese expresamente ese reconocimiento formal previo, el cambio no se considerará realizado: deberá aclararse el orden o la regla en la fuente responsable, sin crear un destino ficticio.

### 8.4. Reconocimiento válido ya existente

Cuando ya exista un reconocimiento válido aplicable al nuevo contexto:

1. el Sistema identifica el antecedente reconocido;
2. comprueba que el reconocimiento corresponde al Alumno;
3. comprueba su finalidad;
4. comprueba su aplicabilidad respecto de la condición concreta;
5. comprueba su vigencia cuando corresponda;
6. conserva su procedencia;
7. utiliza únicamente el efecto expresamente reconocido;
8. y continúa el recorrido sin crear un nuevo reconocimiento innecesario.

Un reconocimiento existente no deberá extenderse automáticamente a condiciones distintas ni a un `AlumnoActa` nuevo. La comprobación de este apartado presupone que ya existe el `AlumnoActa` de destino del reconocimiento.

### 8.5. Titulación previa acreditada mediante evidencia externa

Cuando una titulación previa necesaria para acceso o Prerrequisito no pueda comprobarse únicamente mediante el histórico interno, pero exista evidencia externa admitida:

1. el Sistema identifica la evidencia;
2. comprueba su correspondencia con el Alumno;
3. comprueba su validez;
4. comprueba su finalidad;
5. comprueba su aplicabilidad;
6. utiliza el comportamiento funcional responsable de acreditación cuando corresponda;
7. y, si la acreditación resulta suficiente, continúa con la comprobación de la condición correspondiente.

La utilización de evidencia externa no convierte dicha evidencia en un Titulo interno ni modifica el origen histórico del hecho acreditado.

### 8.6. Practica anterior potencialmente aprovechable

Cuando una Practica realizada anteriormente pueda resultar relevante para el nuevo Titulo:

1. el Sistema mantiene la Practica en su contexto histórico original;
2. comprueba su validez;
3. comprueba su correspondencia funcional;
4. comprueba su aplicabilidad respecto del nuevo Titulo;
5. comprueba su vigencia cuando proceda;
6. determina si resulta necesario reconocimiento;
7. utiliza el reconocimiento cuando corresponda;
8. y únicamente entonces permite que dicha Practica produzca el efecto funcional admitido.

No deberá crearse un nuevo:

`AlumnoActaPractica`

para simular que la Practica fue realizada nuevamente dentro del nuevo contexto.

### 8.7. Resultado anterior potencialmente aprovechable

Cuando un Resultado anterior pueda resultar relevante:

1. el Sistema conserva el Resultado en su contexto original;
2. identifica la actividad, materia, módulo o contexto al que corresponde;
3. conserva su Fecha histórica;
4. comprueba su validez;
5. comprueba su correspondencia con una condición concreta del nuevo Titulo;
6. determina su aplicabilidad;
7. determina si necesita reconocimiento;
8. y permite únicamente los efectos admitidos conforme a las reglas aplicables.

El Resultado anterior no deberá modificarse ni renombrarse para hacerlo coincidir artificialmente con el nuevo contexto.

### 8.8. Requisito anteriormente satisfecho potencialmente aprovechable

Cuando un requisito satisfecho dentro del Titulo anterior tenga posible relación con una condición del nuevo Titulo:

1. el Sistema lo trata como antecedente;
2. identifica la condición concreta del nuevo Titulo con la que pueda relacionarse;
3. comprueba si continúa siendo válido;
4. comprueba si resulta aplicable;
5. determina si necesita acreditación adicional;
6. determina si necesita reconocimiento;
7. utiliza únicamente los efectos válidamente admitidos;
8. y mantiene como pendientes las demás condiciones del nuevo Titulo.

No deberá existir una transferencia global de:

`requisitos satisfechos anteriormente`

hacia:

`requisitos satisfechos del nuevo Titulo`.

### 8.9. Existen condiciones de obtención todavía pendientes

Puede ocurrir que el Alumno satisfaga todas las condiciones necesarias para acceder al nuevo Titulo y efectuar el cambio, pero todavía tenga pendientes condiciones cuya exigibilidad corresponda a fases posteriores.

En este caso:

1. el Sistema identifica dichas condiciones pendientes;
2. comprueba que no constituyen condiciones de acceso;
3. no las considera satisfechas;
4. no impide artificialmente el cambio por su sola existencia;
5. las mantiene como parte del nuevo recorrido académico;
6. consolida el cambio cuando se satisfagan las verdaderas condiciones necesarias;
7. y permite que la situación académica posterior refleje correctamente las obligaciones todavía pendientes.

Por tanto:

**condición de obtención pendiente**

no equivale necesariamente a:

**impedimento para cambiar de titulación**.

### 8.10. No resulta necesario constituir todavía un AlumnoActa

Cuando el cambio de titulación pueda consolidarse funcionalmente antes de existir una participación concreta del Alumno en una Acta del nuevo Titulo:

1. el Sistema conserva el nuevo contexto de titulación conforme al modelo funcional aplicable;
2. no crea artificialmente un `AlumnoActa` sin Acta real;
3. conserva las condiciones y antecedentes ya determinados cuando corresponda;
4. mantiene íntegro el contexto anterior;
5. y la creación futura de `AlumnoActa` se producirá únicamente cuando exista una participación real que la justifique.

Por tanto:

**Cambio de titulación realizado**

no implica necesariamente que deba existir inmediatamente:

`AlumnoActa`.

Cuando la participación en una Acta forme parte necesaria del cambio concreto, sí deberá constituirse conforme a §7.

### 8.11. Ya existe una participación compatible en el nuevo contexto

Cuando el Alumno ya disponga de un `AlumnoActa` relacionado con una Acta del nuevo Titulo:

1. el Sistema identifica dicha participación;
2. analiza su significado funcional;
3. comprueba si pertenece realmente al mismo Alumno;
4. comprueba su relación con el nuevo Titulo;
5. determina si constituye el contexto de participación que debe utilizarse;
6. evita crear una duplicidad funcional injustificada;
7. conserva cualquier participación histórica independiente;
8. y continúa utilizando la participación existente únicamente cuando resulte funcionalmente correcta.

La mera existencia de un `AlumnoActa` previo en el nuevo Titulo no deberá interpretarse automáticamente como:

* duplicidad;
* cambio ya realizado;
* ni contexto correcto para la actuación actual.

### 8.12. El cambio produce consecuencias económicas

Cuando el cambio de titulación produzca consecuencias económicas:

1. el Sistema identifica la existencia de dichas consecuencias;
2. conserva el cambio como hecho causante cuando corresponda;
3. utiliza el ámbito funcional económico responsable;
4. podrán generarse, cuando proceda:

    * nuevas `ObligacionEconomica`;
    * diferencias económicas;
    * compensaciones;
    * devoluciones;
    * ajustes;
    * Pagos;
    * `ApunteContable`;
    * `ApunteCausante`;
    * u otros hechos económicos válidos;
5. los hechos económicos anteriores permanecen conservados;
6. ninguna consecuencia nueva deberá representarse modificando retroactivamente el histórico;
7. y el Resultado económico permanecerá diferenciado del Resultado de `CU-007`.

La existencia de consecuencias económicas no convierte la gestión económica completa en responsabilidad de este caso de uso.

### 8.13. El cambio no produce consecuencias económicas

Cuando no exista ninguna consecuencia económica aplicable:

1. no deberán crearse artificialmente obligaciones, Pagos, compensaciones ni apuntes;
2. el histórico económico anterior permanece inalterado;
3. la ausencia de consecuencias económicas no impide el cambio;
4. y el caso continúa con el resto de comprobaciones.

### 8.14. Se requiere nueva determinación de situación académica

Cuando el nuevo contexto incluya un `AlumnoActa` cuya situación académica deba determinarse:

1. el Sistema utiliza el comportamiento funcional responsable;
2. considera las condiciones del nuevo Titulo;
3. considera las condiciones de la Acta correspondiente;
4. considera antecedentes válidamente aprovechados;
5. considera reconocimientos;
6. considera prácticas y Resultados aplicables;
7. considera acreditaciones;
8. considera Fechas y Normativa;
9. conserva la situación académica histórica anterior;
10. y determina una situación propia para el nuevo contexto.

La determinación de situación académica ocurre después de constituir el nuevo contexto y no sustituye la consolidación del cambio.

### 8.15. Actuaciones preparatorias anteriores a la consolidación

Durante el recorrido pueden haberse realizado actuaciones anteriores a la consolidación efectiva, como:

* identificación del Alumno;
* análisis del contexto anterior;
* comprobación de Títulos;
* determinación de Normativa;
* evaluación de condiciones;
* comprobación de Prerrequisitos;
* análisis de antecedentes;
* acreditaciones;
* reconocimientos;
* comprobaciones documentales;
* preparación de información del nuevo contexto;
* o determinación preliminar de consecuencias.

Mientras no se haya consolidado válidamente el cambio:

**dichas actuaciones no deberán interpretarse por sí mismas como Cambio de titulación realizado.**

En particular:

1. el contexto anterior permanecerá íntegramente conservado;
2. ninguna actuación preparatoria deberá reinterpretarse retrospectivamente como cambio efectivo;
3. no deberán considerarse producidas consecuencias dependientes exclusivamente de un cambio consolidado;
4. la información conservada deberá mantener el significado real alcanzado;
5. y los valores de `Estado`, cuando existan, deberán proceder de su fuente responsable y no inferirse automáticamente de estas fases narrativas.

Dentro del alcance actual de `CU-007` no existe el Resultado:

`Cambio de titulación indeterminado`.

Al finalizar la interacción deberá determinarse uno de los dos Resultados:

* `Cambio de titulación realizado`;
* `Cambio de titulación no realizado`.

### 8.16. Antecedentes parcialmente aprovechables

Cuando solo parte de los antecedentes académicos resulten válidos y aplicables:

1. se utiliza exclusivamente cada antecedente que haya satisfecho las comprobaciones correspondientes;
2. los demás permanecen en su contexto histórico;
3. no deberá adoptarse una decisión global de copiar o rechazar toda la trayectoria anterior;
4. cada efecto deberá relacionarse con el antecedente que lo justifica cuando resulte necesario;
5. las condiciones no satisfechas permanecerán pendientes;
6. y el cambio podrá continuar cuando las condiciones necesarias puedan satisfacerse correctamente.

### 8.17. Parte de las condiciones se satisface mediante antecedentes y parte mediante nuevos hechos

Cuando el Alumno satisfaga las condiciones necesarias mediante una combinación de:

* antecedentes válidos;
* reconocimientos;
* acreditaciones;
* Documentos;
* y hechos propios del nuevo contexto,

el Sistema deberá:

1. evaluar cada condición individualmente;
2. identificar qué hecho satisface cada una;
3. conservar la procedencia cuando resulte necesaria;
4. evitar asignar efectos globales a un único antecedente;
5. y continuar cuando todas las condiciones exigibles en ese momento se encuentren satisfechas.

### 8.18. Titulo anterior no necesario para determinar la actuación

En determinados contextos podrá resultar suficiente para gestionar el cambio:

* identificar inequívocamente al Alumno;
* identificar el nuevo Titulo;
* y disponer de histórico suficiente para determinar que existe un cambio real de contexto académico,

aunque no resulte necesario seleccionar manualmente un único Titulo anterior como dato inicial.

En este caso:

1. el Sistema determina el contexto anterior a partir del histórico disponible;
2. conserva todos los hechos relevantes;
3. no inventa un Titulo anterior;
4. comprueba igualmente que la actuación representa un verdadero cambio de titulación;
5. y continúa con las condiciones del nuevo Titulo.

Este recorrido no será aplicable cuando la identificación del Titulo anterior resulte necesaria para interpretar correctamente el cambio.

---

## 9. Excepciones

### 9.1. Alumno inexistente o no identificable

Cuando no pueda identificarse inequívocamente al Alumno:

* no deberá gestionarse el cambio;
* no deberá crearse un nuevo Alumno para resolver artificialmente la situación;
* no deberá constituirse un nuevo contexto académico;
* no deberá crearse `AlumnoActa` como consecuencia del cambio;
* y deberá determinarse:

`Cambio de titulación no realizado`.

### 9.2. Nuevo Titulo inexistente o no identificable

Cuando el Titulo solicitado como destino:

* no exista;
* no pueda identificarse;
* o no constituya un Titulo válido dentro del contexto funcional aplicable,

no deberá consolidarse el cambio.

No deberá crearse una referencia provisional ficticia para permitir continuar.

El Resultado deberá ser:

`Cambio de titulación no realizado`.

### 9.3. Titulo anterior y nuevo Titulo coincidentes

Cuando se determine que el supuesto Titulo anterior y el nuevo Titulo son el mismo:

* la actuación no constituye un cambio de titulación;
* no deberá continuar artificialmente `CU-007`;
* no deberá alterarse ningún dato para simular una diferencia;
* y deberá determinarse el objetivo funcional realmente solicitado.

Podrá corresponder, entre otros casos, a:

* traslado entre Actas;
* incorporación;
* modificación administrativa;
* corrección;
* u otra actuación distinta.

Dentro del alcance propio de `CU-007` deberá determinarse:

`Cambio de titulación no realizado`.

La terminación de `CU-007` por corresponder la actuación a otro objetivo no implica que dicho otro objetivo haya fallado.

### 9.4. Traslado entre Actas tratado como cambio de titulación

Cuando se determine que la actuación consiste únicamente en trasladar al Alumno entre Actas correspondientes al mismo Titulo:

* `CU-007` no deberá continuar;
* no deberá representarse el traslado como cambio de titulación;
* deberá utilizarse:

  `CU-006 — Trasladar un Alumno entre Actas`;
* y el Resultado propio de `CU-007` será:

`Cambio de titulación no realizado`.

### 9.5. Incorporación ordinaria tratada como cambio de titulación

Cuando no exista realmente un cambio desde un contexto académico anterior hacia un Titulo diferente y la actuación corresponda a una incorporación ordinaria:

* no deberá utilizarse `CU-007` como sustituto del objetivo responsable;
* no deberá fabricarse un contexto anterior;
* no deberá inventarse un Titulo anterior;
* y deberá finalizarse el caso dentro de su propio alcance con:

`Cambio de titulación no realizado`.

### 9.6. Otra actuación incompatible con CU-007

Cuando durante las comprobaciones se determine que la solicitud corresponde a:

* corrección de datos;
* modificación administrativa;
* reconocimiento de antecedentes sin cambio de titulación;
* acreditación independiente;
* gestión económica independiente;
* modificación del Titulo;
* u otro objetivo funcional diferente,

`CU-007` no deberá utilizarse como sustituto del caso o proceso responsable.

No deberán modificarse datos para hacer que la actuación aparente un cambio de titulación.

Dentro del alcance propio de `CU-007` deberá determinarse:

`Cambio de titulación no realizado`.

La terminación de `CU-007` por corresponder la actuación a otro objetivo no implica que dicho otro objetivo haya fallado.

### 9.7. Autorización insuficiente

Cuando la actuación requiera autorización y el `Gestor` no disponga de autorización efectiva suficiente:

* no deberá consolidarse el cambio;
* no deberán degradarse las reglas de seguridad para permitirlo;
* la ausencia de autorización no deberá confundirse con incumplimiento académico;
* y deberá determinarse:

`Cambio de titulación no realizado`.

### 9.8. Modificación retroactiva del contexto anterior

Si la única forma propuesta de representar el cambio exige:

* modificar el Titulo asociado a una participación histórica;
* cambiar referencias académicas anteriores;
* sustituir una participación previa;
* eliminar el contexto anterior;
* reescribir prácticas;
* modificar Resultados históricos;
* alterar Fechas anteriores;
* modificar requisitos previamente satisfechos;
* o reinterpretar retroactivamente hechos anteriores,

la actuación deberá rechazarse como representación válida de `CU-007`.

El contexto anterior deberá permanecer conservado.

### 9.9. Condición de acceso aplicable no satisfecha

Cuando exista una condición cuya satisfacción resulte necesaria para permitir el acceso al nuevo Titulo y dicha condición no se encuentre satisfecha:

* no deberá consolidarse el cambio;
* no deberá ignorarse la condición;
* no deberá considerarse satisfecha mediante analogía;
* no deberán alterarse las condiciones del Titulo;
* y deberá determinarse:

`Cambio de titulación no realizado`.

### 9.10. Condición futura utilizada indebidamente como condición de acceso

Cuando una condición únicamente deba satisfacerse posteriormente para obtener el nuevo Titulo:

* no deberá exigirse automáticamente antes del cambio;
* no deberá bloquearse el acceso únicamente por dicha condición;
* deberá conservarse como obligación del nuevo recorrido académico;
* y deberá revisarse la clasificación temporal y funcional de la condición.

Esta situación constituye una excepción de coherencia del recorrido cuando se pretenda impedir indebidamente el cambio por una exigencia futura.

### 9.11. Prerrequisito obligatorio no satisfecho

Cuando un Prerrequisito resulte obligatorio en el momento del cambio y no se encuentre satisfecho:

* no deberá considerarse cumplido;
* no deberá copiarse desde el Titulo anterior;
* no deberá inferirse por semejanza;
* no deberá consolidarse el cambio cuando dicho Prerrequisito constituya condición necesaria;
* y deberá determinarse:

`Cambio de titulación no realizado`.

### 9.12. Prerrequisito satisfecho fuera del momento exigido

Cuando la validez de un Prerrequisito dependa del momento de cumplimiento y este no satisfaga la exigencia temporal correspondiente:

* no deberá reinterpretarse retroactivamente el hecho;
* no deberá modificarse su Fecha;
* no deberá considerarse válido para el momento requerido;
* y la condición asociada deberá permanecer no satisfecha.

Un cumplimiento posterior no deberá modificar automáticamente la situación histórica anterior.

### 9.13. Evidencia insuficiente

Cuando una condición requiera evidencia formal y la información disponible resulte:

* inexistente;
* insuficiente;
* no válida;
* no aplicable;
* no correspondiente al Alumno;
* o no correspondiente al hecho que pretende acreditar,

no deberá considerarse satisfecha la condición.

Si dicha condición resulta necesaria para efectuar el cambio:

`Cambio de titulación no realizado`.

### 9.14. Titulación previa no acreditada

Cuando una titulación previa resulte necesaria para:

* acceder al nuevo Titulo;
* o satisfacer un Prerrequisito

y deba acreditarse formalmente:

* la información meramente declarada no será suficiente;
* no deberá fabricarse acreditación;
* no deberá asumirse que el título existe únicamente por aparecer en información no acreditada;
* y no deberá considerarse satisfecha la condición hasta disponer de evidencia válida.

### 9.15. Antecedente utilizado automáticamente

No deberá utilizarse un antecedente únicamente porque:

* pertenezca al mismo Alumno;
* figure en su histórico;
* haya resultado válido anteriormente;
* tenga denominación semejante;
* pertenezca al mismo `Tipo`;
* o guarde relación aparente con el nuevo contexto.

Cada antecedente deberá superar las comprobaciones necesarias de:

* validez;
* aplicabilidad;
* acreditación cuando proceda;
* y reconocimiento cuando resulte necesario.

### 9.16. Antecedente no válido

Cuando un antecedente potencialmente relevante haya dejado de resultar válido:

* permanecerá conservado en su contexto histórico;
* no deberá modificarse para recuperar artificialmente su validez;
* no deberá producir efectos en el nuevo contexto;
* y el caso continuará únicamente si la condición relacionada puede satisfacerse correctamente por otra vía.

### 9.17. Antecedente válido pero no aplicable utilizado indebidamente

Cuando un antecedente continúe siendo válido pero no resulte aplicable a una condición concreta del nuevo Titulo:

* no deberá utilizarse para satisfacerla;
* no deberá crearse correspondencia artificial;
* no deberá modificarse el antecedente;
* y su validez histórica permanecerá diferenciada de su falta de aplicabilidad.

### 9.18. Reconocimiento inferido por semejanza

No deberá presumirse reconocimiento únicamente por:

* coincidencia de denominación;
* categoría;
* `Tipo`;
* similitud de actividad;
* semejanza de contenido;
* correspondencia aparente entre módulos o materias;
* ni proximidad entre Títulos.

Cuando resulte necesario reconocimiento expreso, este deberá existir conforme al ámbito funcional responsable.

### 9.19. Reconocimiento obligatorio inexistente

Cuando un antecedente solo pueda producir efectos mediante reconocimiento y dicho reconocimiento no exista:

* no deberá considerarse satisfecha la condición correspondiente;
* no deberá crearse un reconocimiento implícito;
* no deberá tratarse el antecedente como automáticamente equivalente;
* y el cambio solo podrá continuar si la condición puede satisfacerse válidamente de otra forma.

Si se trata de una condición necesaria y no existe alternativa válida:

`Cambio de titulación no realizado`.

### 9.20. Reconocimiento utilizado fuera de su finalidad

Cuando exista un reconocimiento válido para una condición concreta:

* no deberá aplicarse automáticamente a otras;
* no deberá extenderse a otra actividad, requisito, módulo, materia o contexto sin justificación;
* y cada nuevo efecto deberá poseer soporte funcional suficiente.

### 9.21. Reconocimiento sin procedencia trazable

Cuando resulte funcionalmente necesario conocer qué antecedente justificó un reconocimiento y dicha procedencia no pueda determinarse:

* el reconocimiento no deberá utilizarse para producir el efecto correspondiente;
* no deberá reconstruirse la procedencia únicamente por semejanza;
* y deberá mantenerse la condición como no satisfecha mientras no exista soporte suficiente.

### 9.22. Practica histórica duplicada

No deberá crearse un nuevo:

`AlumnoActaPractica`

para representar artificialmente una Practica realizada anteriormente.

La Practica histórica deberá conservar:

* contexto;
* Fecha;
* procedencia;
* Resultado cuando corresponda;
* y demás hechos originales.

Cuando pueda producir efectos en el nuevo Titulo deberá utilizarse el mecanismo funcional correspondiente.

### 9.23. Resultado histórico modificado

No deberá modificarse un Resultado anterior para adaptarlo al nuevo Titulo.

En particular, no deberán alterarse:

* valor;
* contexto;
* Fecha;
* actividad;
* nivel de evaluación;
* procedencia;
* ni relación histórica.

### 9.24. Resultado considerado equivalente automáticamente

No deberá suponerse equivalencia entre Resultados únicamente porque:

* las actividades tengan nombres semejantes;
* pertenezcan al mismo `Tipo`;
* formen parte de módulos parecidos;
* existan materias similares;
* o los Títulos tengan estructuras próximas.

Deberá existir correspondencia funcional suficiente conforme a las reglas aplicables.

### 9.25. Requisitos anteriores copiados al nuevo contexto

No deberán copiarse automáticamente como satisfechos dentro del nuevo Titulo los requisitos cumplidos anteriormente.

Cada uno deberá tratarse como antecedente.

La satisfacción anterior no deberá producir por sí sola:

* satisfacción actual;
* aplicabilidad;
* acreditación;
* ni reconocimiento.

### 9.26. Situación académica anterior copiada

No deberá asignarse al nuevo contexto la situación académica del contexto anterior.

Cuando resulte necesario determinarla nuevamente deberá utilizarse el comportamiento funcional responsable.

La situación anterior deberá permanecer conservada como hecho histórico propio de su contexto.

### 9.27. Documento utilizado sin validación suficiente

Un Documento no deberá producir efectos cuando:

* no resulte aplicable;
* haya perdido vigencia;
* no corresponda al Alumno;
* no corresponda al hecho;
* no cumpla su finalidad;
* o no proporcione evidencia suficiente.

El Documento deberá conservarse en su contexto histórico cuando proceda, aunque no pueda utilizarse dentro del nuevo Titulo.

### 9.28. Fecha del cambio utilizada como Fecha de un antecedente

La Fecha propia del cambio de titulación no deberá sustituir:

* Fecha de titulación previa;
* Fecha de Practica;
* Fecha de Resultado;
* Fecha de requisito satisfecho;
* Fecha de Documento;
* Fecha de reconocimiento;
* Fecha de Pago;
* ni cualquier otra Fecha funcional histórica.

Las Fechas deberán conservar su significado propio.

### 9.29. Normativa no aplicable

Cuando una disposición:

* no se encuentre vigente para el hecho;
* no corresponda al ámbito territorial;
* no corresponda al ámbito administrativo;
* no corresponda al ámbito material;
* no corresponda al ámbito funcional;
* o no resulte aplicable en la Fecha relevante,

no deberá utilizarse para determinar las condiciones del cambio.

### 9.30. Aplicación retroactiva automática de cambios normativos

Una modificación posterior de Normativa no deberá cambiar automáticamente:

* la validez histórica de actuaciones anteriores;
* las condiciones que eran aplicables;
* los antecedentes utilizados;
* reconocimientos anteriores;
* Fechas;
* ni el significado del contexto académico ya constituido.

Cuando una nueva Normativa produzca efectos futuros deberán aplicarse conforme a sus propias reglas temporales.

### 9.31. Consecuencia económica representada modificando el histórico

No deberán modificarse retroactivamente:

* Pagos;
* `ObligacionEconomica`;
* `ApunteContable`;
* `ApunteCausante`;
* compensaciones;
* devoluciones;
* ni otros hechos económicos históricos

para representar consecuencias derivadas del cambio.

Cuando exista un nuevo hecho económico deberá generarse mediante el ámbito responsable.

### 9.32. Nuevo AlumnoActa creado mediante modificación de una participación anterior

Cuando el nuevo contexto requiera un `AlumnoActa`, no deberá obtenerse:

* cambiando el Titulo de una participación anterior;
* cambiando su Acta;
* renombrándola;
* reasignándola;
* ni destruyendo su identidad histórica.

La participación del nuevo contexto deberá mantener identidad funcional propia.

### 9.33. Duplicidad funcional injustificada en el nuevo contexto

Cuando ya exista una participación que represente exactamente el mismo hecho funcional y la creación de otro `AlumnoActa` resulte injustificada:

* no deberá crearse la duplicidad;
* deberá analizarse la participación existente;
* deberán conservarse las participaciones históricas legítimas;
* y no deberá consolidarse un nuevo contexto incoherente.

### 9.34. Condiciones necesarias no reunidas

Cuando, después de completar las comprobaciones, no se encuentren satisfechas todas las condiciones exigibles en ese momento:

* no deberá consolidarse el cambio;
* no deberán reinterpretarse condiciones pendientes como satisfechas;
* no deberá presentarse el nuevo contexto como efectivo;
* y deberá determinarse:

`Cambio de titulación no realizado`.

### 9.35. Cambio no consolidado presentado como efectivo

Mientras el cambio no haya sido consolidado válidamente:

* no deberá mostrarse como realizado;
* no deberá considerarse efectivo;
* no deberán producirse consecuencias que dependan exclusivamente de su efectividad;
* y las actuaciones preparatorias deberán mantener su significado real.

### 9.36. Incoherencia global del nuevo contexto

No deberá considerarse correctamente consolidado el cambio cuando exista incoherencia entre:

* Alumno;
* Titulo anterior cuando resulte necesario para interpretar el cambio;
* nuevo Titulo;
* contexto anterior;
* nuevo contexto;
* condiciones de acceso;
* Prerrequisitos;
* antecedentes;
* reconocimientos;
* Documentos;
* evidencias;
* Fechas;
* Normativa;
* consecuencias económicas;
* participación académica;
* o situación académica posterior.

La incoherencia deberá resolverse o impedir la consolidación según corresponda.

### 9.37. Pérdida del histórico anterior

No deberá eliminarse, ocultarse ni reescribirse la trayectoria correspondiente al contexto anterior como consecuencia del cambio.

Deberá poder reconstruirse suficientemente, cuando corresponda:

* Titulo anterior cuando resulte necesario para interpretar el histórico;
* participaciones anteriores;
* prácticas;
* Resultados;
* requisitos satisfechos;
* reconocimientos;
* Documentos;
* Fechas;
* situación académica;
* y demás hechos relevantes.

### 9.38. Falta de trazabilidad entre antecedente y nuevo efecto

Cuando un antecedente anterior produzca una consecuencia en el nuevo contexto y resulte necesario conocer su procedencia:

* deberá poder identificarse el antecedente;
* deberá poder identificarse la condición afectada;
* deberá poder identificarse el reconocimiento cuando resulte necesario;
* no deberá dependerse únicamente de coincidencias actuales;
* y no deberá considerarse correctamente consolidado el efecto cuando dicha trazabilidad se haya perdido.

### 9.39. Falta de trazabilidad del cambio

Cuando no pueda reconstruirse suficientemente:

* qué Alumno cambió de titulación;
* cuál era su contexto anterior;
* cuál es el nuevo Titulo;
* qué condiciones fueron comprobadas;
* qué antecedentes fueron considerados;
* cuáles fueron utilizados;
* qué reconocimientos intervinieron;
* qué evidencia fue utilizada;
* qué Fechas resultaron relevantes;
* qué Normativa se aplicó;
* y qué nuevo contexto se constituyó,

el cambio no deberá considerarse documentalmente completo.

### 9.40. Dependencia exclusiva de Auditoria

No deberá dependerse exclusivamente de:

`Auditoria`

para reconstruir:

* Alumno;
* Titulo anterior cuando resulte necesario para interpretar y reconstruir el cambio;
* nuevo Titulo;
* contexto anterior;
* nuevo contexto;
* condiciones comprobadas;
* Prerrequisitos;
* antecedentes;
* reconocimientos;
* Fechas;
* Documentos;
* evidencia;
* Normativa;
* consecuencias económicas;
* ni demás hechos funcionales del cambio.

El histórico deberá conservarse mediante los conceptos responsables del dominio.

`Auditoria` podrá complementar la trazabilidad de las actuaciones realizadas, pero no sustituir el histórico funcional.

---

## 10. Postcondiciones

### 10.1. Cambio de titulación realizado satisfactoriamente

Cuando `CU-007` finalice con:

`Cambio de titulación realizado`

deberá existir una situación funcional coherente en la que:

* el Alumno siga representando la misma identidad académica;
* pueda identificarse el Titulo anterior cuando resulte necesario para reconstruir el cambio;
* pueda identificarse el nuevo Titulo;
* ambos Títulos sean diferentes;
* el contexto académico anterior permanezca conservado;
* se hayan determinado las condiciones aplicables al nuevo Titulo;
* se hayan diferenciado las condiciones necesarias para efectuar el cambio de las condiciones de obtención posteriores;
* las condiciones necesarias para efectuar el cambio se encuentren satisfechas;
* los Prerrequisitos exigibles hayan sido comprobados individualmente;
* se haya considerado el momento temporal exigible cuando corresponda;
* la Normativa aplicable haya sido determinada cuando resulte necesaria;
* las Fechas funcionales necesarias se encuentren conservadas;
* los antecedentes académicos anteriores permanezcan en su contexto histórico;
* únicamente produzcan efectos en el nuevo contexto aquellos antecedentes que hayan satisfecho las condiciones de validez y aplicabilidad correspondientes;
* exista reconocimiento cuando este resulte necesario;
* pueda determinarse la procedencia de los reconocimientos utilizados;
* las titulaciones previas se encuentren acreditadas cuando dicha acreditación resulte necesaria;
* la información declarada permanezca diferenciada de la información acreditada;
* las prácticas anteriores permanezcan conservadas como realizaciones históricas;
* los Resultados anteriores permanezcan conservados dentro de su contexto original;
* los requisitos anteriormente satisfechos hayan sido tratados como antecedentes y no copiados automáticamente;
* se hayan identificado las condiciones de obtención que continúan siendo aplicables al nuevo Titulo;
* exista un nuevo contexto académico correspondiente al cambio;
* cuando dicho contexto implique participación en una Acta exista un `AlumnoActa` propio y funcionalmente independiente;
* ninguna participación histórica haya sido sustituida o modificada retroactivamente;
* los Documentos y evidencias utilizados conserven su significado y procedencia;
* las consecuencias económicas, cuando existan, se mantengan diferenciadas del cambio académico y del histórico económico anterior;
* la situación académica posterior, cuando haya sido determinada, corresponda exclusivamente al nuevo contexto;
* se haya comprobado la coherencia global del cambio;
* se haya conservado la trazabilidad e histórico funcional necesarios;
* se haya determinado el Resultado `Cambio de titulación realizado`;
* y el `Gestor` pueda conocer dicho Resultado mediante la interacción ordinaria del caso.

La postcondición satisfactoria no implica:

* que todas las condiciones de obtención del nuevo Titulo se encuentren satisfechas;
* que todos los antecedentes anteriores hayan sido aprovechados;
* que todas las prácticas anteriores produzcan efectos;
* que todos los Resultados anteriores resulten aplicables;
* que todos los requisitos anteriores sean reconocidos;
* que exista una situación académica favorable;
* que no existan obligaciones académicas pendientes;
* que no existan consecuencias económicas;
* que el Alumno haya obtenido ya el nuevo Titulo;
* que exista necesariamente un `AlumnoActa` si todavía no existe participación en una Acta;
* ni que deba generarse por este solo hecho una comunicación externa independiente.

### 10.2. Conservación obligatoria del contexto anterior

Después de un cambio satisfactorio deberá seguir siendo posible reconstruir suficientemente la trayectoria académica previa.

Por tanto, el cambio no deberá haber provocado:

* eliminación del Titulo anterior del histórico;
* eliminación de participaciones anteriores;
* modificación retroactiva de un `AlumnoActa`;
* sustitución de una participación histórica;
* recreación de prácticas;
* modificación de Resultados;
* modificación de Fechas históricas;
* sustitución de reconocimientos;
* alteración artificial de requisitos satisfechos;
* modificación de Documentos históricos;
* modificación de la situación académica anterior;
* ni alteración retroactiva de hechos económicos.

El cambio deberá añadir un nuevo significado funcional a la trayectoria del Alumno sin reescribir el anterior.

### 10.3. Identidad académica del Alumno

Tras el cambio:

`Alumno anterior`

y:

`Alumno del nuevo contexto`

deberán representar:

**la misma identidad académica**.

No deberá existir un nuevo Alumno creado únicamente para representar:

* el cambio de Titulo;
* una nueva participación;
* una acreditación;
* un reconocimiento;
* ni una nueva situación académica.

La evolución deberá reconstruirse mediante los contextos y hechos académicos asociados a la misma identidad.

### 10.4. Nuevo contexto académico

Cuando el cambio se haya realizado deberá poder determinarse cuál es el nuevo:

`Titulo`

que constituye el contexto académico posterior.

El nuevo contexto deberá encontrarse gobernado por:

* sus propias condiciones;
* los Prerrequisitos aplicables;
* la Normativa correspondiente;
* las Fechas relevantes;
* los antecedentes válidamente aprovechados;
* los reconocimientos cuando resulten necesarios;
* y los demás hechos funcionales aplicables.

El nuevo contexto no deberá interpretarse como una modificación del contexto anterior.

### 10.5. Participación mediante AlumnoActa

Cuando el cambio produzca participación en una Acta correspondiente al nuevo Titulo deberá existir:

`AlumnoActa`

propio para dicha participación.

Este `AlumnoActa` deberá:

* corresponder al mismo Alumno;
* corresponder a una Acta asociada al nuevo Titulo;
* poseer identidad funcional propia;
* no sustituir una participación anterior;
* no modificar la Acta de una participación histórica;
* y permitir reconstruir la evolución académica conjuntamente con las participaciones anteriores.

Cuando todavía no exista participación en una Acta no deberá crearse un `AlumnoActa` ficticio únicamente para representar que el cambio de titulación se ha producido.

### 10.6. Condiciones necesarias y condiciones posteriores

Después de un Resultado satisfactorio deberá poder distinguirse entre:

**condiciones satisfechas porque eran necesarias para efectuar el cambio**

y:

**condiciones que permanecen pendientes porque su satisfacción corresponde posteriormente a la obtención del nuevo Titulo**.

No deberán quedar marcadas artificialmente como satisfechas las condiciones posteriores únicamente porque se haya consolidado el cambio.

La consolidación del cambio no equivale a:

`obtención del Titulo`.

### 10.7. Antecedentes utilizados

Cuando un antecedente anterior haya producido efectos dentro del nuevo contexto deberá poder determinarse, cuando resulte funcionalmente necesario:

* cuál era el antecedente;
* cuál era su contexto de origen;
* cuándo se produjo;
* por qué continuaba siendo válido;
* respecto de qué condición resultaba aplicable;
* qué evidencia se utilizó cuando correspondiera;
* si fue necesario reconocimiento;
* qué reconocimiento permitió su utilización;
* y qué efecto produjo en el nuevo contexto.

No deberá dependerse únicamente de similitudes actuales para reconstruir dicha procedencia.

### 10.8. Cambio realizado sin antecedentes aprovechados

Un cambio de titulación podrá considerarse satisfactorio aunque ningún antecedente del contexto anterior resulte finalmente aprovechable, siempre que:

* se satisfagan las condiciones necesarias para efectuar el cambio;
* el nuevo Titulo resulte válido;
* los Prerrequisitos exigibles estén satisfechos;
* el nuevo contexto sea coherente;
* y se satisfagan las demás condiciones aplicables.

La inexistencia de antecedentes aprovechables no deberá convertirse por sí misma en impedimento para el cambio.

### 10.9. Titulaciones previas y acreditaciones

Cuando una titulación previa haya sido necesaria para justificar:

* una condición de acceso;
* un Prerrequisito;
* o cualquier otra condición exigible,

deberá poder determinarse:

* qué titulación fue utilizada;
* qué condición justificó;
* mediante qué evidencia fue acreditada;
* cuándo resultaba válida;
* y cuál era su procedencia.

La información académica meramente declarada deberá permanecer diferenciada de la información acreditada.

### 10.10. Prácticas anteriores

Las prácticas anteriores deberán conservarse dentro del contexto en el que realmente fueron realizadas.

Cuando alguna haya producido efectos en el nuevo contexto deberá poder determinarse:

* cuál fue la realización histórica;
* qué condición posterior se pretendía satisfacer;
* si continuaba siendo válida;
* si resultaba aplicable;
* si fue necesario reconocimiento;
* y qué efecto produjo.

No deberá existir una nueva realización ficticia para representar dicho aprovechamiento.

### 10.11. Resultados anteriores

Los Resultados anteriores deberán conservar:

* actividad;
* estructura;
* valor;
* Fecha;
* `AlumnoActa`;
* procedencia;
* y contexto académico

correspondientes al momento en el que fueron obtenidos.

Cuando un Resultado anterior produzca efectos en el nuevo contexto deberá poder determinarse mediante qué regla, reconocimiento o mecanismo resultó utilizable.

El Resultado no deberá modificarse para aparentar que fue obtenido dentro del nuevo Titulo.

### 10.12. Consecuencias económicas

Cuando existan consecuencias económicas derivadas del cambio:

* deberán conservarse mediante los conceptos funcionales del ámbito económico;
* deberán mantener la relación con el cambio cuando resulte necesaria;
* deberán conservarse diferenciadas del Resultado académico;
* y no deberán modificar retroactivamente hechos económicos anteriores.

Cuando no existan consecuencias económicas:

* no deberá generarse ningún hecho económico artificial;
* y el cambio podrá seguir considerándose plenamente realizado.

### 10.13. Situación académica del nuevo contexto

`Cambio de titulación realizado`

no deberá garantizar por sí mismo una situación académica concreta.

Cuando exista un nuevo `AlumnoActa`, su situación académica deberá determinarse conforme a:

* condiciones del nuevo Titulo;
* condiciones de la Acta;
* Prerrequisitos;
* antecedentes válidamente utilizados;
* reconocimientos;
* prácticas;
* Resultados;
* acreditaciones;
* Normativa;
* Fechas;
* y demás hechos aplicables.

La situación académica histórica anterior deberá permanecer diferenciada.

### 10.14. Cambio de titulación no realizado

Cuando `CU-007` finalice con:

`Cambio de titulación no realizado`

deberá mantenerse una situación funcional coherente en la que:

* el cambio no se presente como efectivo;
* el contexto académico anterior permanezca íntegro;
* no se modifique retroactivamente ningún Titulo histórico;
* no se modifique artificialmente ningún `AlumnoActa`;
* no exista una nueva participación definitiva injustificada;
* no se consideren satisfechas condiciones que no lo estén;
* no existan reconocimientos implícitos;
* no se consideren acreditadas titulaciones únicamente declaradas;
* no se dupliquen prácticas;
* no se modifiquen Resultados;
* no se copien requisitos anteriores al nuevo contexto;
* no se copie la situación académica anterior;
* no se generen consecuencias dependientes exclusivamente de un cambio efectivo;
* y únicamente se conserven aquellas actuaciones preparatorias cuya conservación resulte funcionalmente necesaria.

El Resultado negativo propio de `CU-007` no deberá interpretarse automáticamente como fallo de cualquier proceso alternativo que pudiera corresponder a la solicitud.

### 10.15. Actuaciones preparatorias conservadas

Cuando el cambio no se realice podrán existir hechos anteriores a la decisión final cuya conservación resulte legítima, por ejemplo:

* comprobaciones;
* acreditaciones obtenidas válidamente;
* reconocimientos realizados de forma independiente;
* Documentos aportados;
* decisiones especializadas;
* o información cuya existencia posea valor funcional propio.

Dichos hechos deberán mantener su significado real.

No deberán reinterpretarse retrospectivamente como:

`Cambio de titulación realizado`.

### 10.16. Trazabilidad e histórico funcional

Tanto en el Resultado satisfactorio como cuando resulte necesario conservar información de una actuación no completada, deberá poder reconstruirse suficientemente:

* Alumno;
* contexto anterior;
* Titulo anterior cuando resulte relevante;
* nuevo Titulo solicitado;
* condiciones comprobadas;
* Prerrequisitos;
* antecedentes considerados;
* antecedentes utilizados;
* acreditaciones;
* reconocimientos;
* Documentos;
* Fechas;
* Normativa;
* consecuencias económicas;
* nuevo contexto cuando haya llegado a constituirse;
* y Resultado final.

Dicha reconstrucción no deberá depender exclusivamente de:

`Auditoria`.

---

## 11. Reglas de negocio relacionadas

### 11.1. Principio general

`CU-007 — Cambiar de titulación` deberá cumplir las reglas de negocio aplicables definidas en:

`DOM-002 — Reglas de negocio del dominio`.

Las reglas no se reproducen íntegramente en este caso de uso.

Su referencia deberá interpretarse conforme a:

* el objetivo funcional de `CU-007`;
* la diferencia entre reglas directas y contextuales;
* la diferencia entre reglas estructurales y condicionadas;
* y la responsabilidad documental de `DOM-002` como fuente canónica.

La trazabilidad directa de `CU-007` deriva de la establecida para:

`PRC-009 — Gestionar un cambio de titulación`.

### 11.2. Reglas directas nucleares y estructurales

Las reglas directas estructurales de `CU-007` son:

* `RN-ALU-006 — Cambio de titulación`;
* `RN-ALU-007 — Revisión de condiciones ante cambio de titulación`;
* `RN-TIT-002 — Condiciones aplicables según el Titulo`;
* `RN-ALU-002 — Independencia de las participaciones`;
* `RN-ALU-003 — Conservación del historial académico`;
* `RN-NOR-005 — Cumplimiento individual de requisitos`;
* `RN-CAL-001 — Conservación de Fechas funcionales`;
* `RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica`;
* `RN-AUD-001 — Conservación del histórico funcional`;
* `RN-AUD-002 — Histórico funcional independiente de Auditoria`;
* `RN-AUD-005 — Conservación de origen y destino funcional`.

Dentro de ellas poseen especial carácter nuclear:

* `RN-ALU-006`;
* `RN-ALU-007`;
* `RN-TIT-002`;
* `RN-NOR-005`;
* `RN-AUD-001`;
* `RN-AUD-002`;
* `RN-AUD-005`.

Estas reglas definen el núcleo conforme al cual:

* debe existir un cambio real hacia un Titulo diferente;
* deben aplicarse las condiciones propias del nuevo Titulo;
* el cumplimiento debe comprobarse para el Alumno concreto;
* las participaciones deben conservarse independientes;
* el histórico anterior debe preservarse;
* las Fechas funcionales deben mantener su significado;
* debe conservarse la relación entre origen y resultado;
* y la reconstrucción funcional no puede depender exclusivamente de `Auditoria`.

### 11.3. RN-ALU-006 — Cambio de titulación

`RN-ALU-006` constituye la regla directa nuclear principal de `CU-007`.

Determina que:

* el nuevo Titulo deberá ser diferente del anterior;
* el cambio deberá mantenerse diferenciado de un traslado entre Actas del mismo Titulo;
* deberá mantenerse diferenciado de una incorporación ordinaria;
* y deberá utilizarse el objetivo funcional específico cuando exista verdadero cambio de titulación.

Condiciona especialmente:

* propósito;
* alcance;
* frontera con CU-006;
* flujo principal;
* excepciones;
* postcondiciones;
* y Resultados.

### 11.4. RN-ALU-007 — Revisión de condiciones ante cambio de titulación

`RN-ALU-007` constituye una regla directa nuclear.

Obliga a revisar las condiciones aplicables al nuevo Titulo, especialmente:

* acceso;
* Prerrequisitos;
* condiciones de obtención;
* y demás requisitos del nuevo contexto.

Los requisitos satisfechos anteriormente no deberán considerarse automáticamente satisfechos para el nuevo Titulo.

Esta regla condiciona especialmente:

* §6 — Precondiciones y condiciones evaluadas durante el caso;
* §7 — Flujo principal;
* §8 — Flujos alternativos;
* §9 — Excepciones;
* y §10 — Postcondiciones.

### 11.5. RN-TIT-002 — Condiciones aplicables según el Titulo

`RN-TIT-002` determina que no todos los Títulos exigen las mismas condiciones.

`CU-007` deberá utilizar:

**las condiciones realmente aplicables al nuevo Titulo**

y no:

**las condiciones correspondientes al Titulo anterior por analogía**.

Esta regla no autoriza a `CU-007` a:

* crear;
* modificar;
* eliminar;
* reducir;
* ni redefinir

las condiciones generales del Titulo.

### 11.6. RN-ALU-002 y RN-ALU-003 — Participaciones e histórico

`RN-ALU-002` exige mantener independientes las diferentes participaciones académicas del Alumno.

`RN-ALU-003` exige conservar la evolución académica histórica.

Por tanto:

* una participación posterior no sustituirá automáticamente a una anterior;
* el cambio no deberá modificar retroactivamente participaciones históricas;
* y deberá poder reconstruirse la trayectoria previa y posterior.

### 11.7. RN-NOR-005 — Cumplimiento individual

`RN-NOR-005` establece que el cumplimiento de las condiciones necesarias deberá determinarse individualmente respecto del Alumno.

Por tanto:

**condición definida para el Titulo**

no equivale a:

**condición satisfecha por el Alumno**.

La existencia general de una condición no permite inferir su cumplimiento.

### 11.8. RN-CAL-001 y RN-CAL-002 — Fechas funcionales

`RN-CAL-001` obliga a conservar las Fechas funcionales necesarias para interpretar:

* cambio;
* antecedentes;
* Prerrequisitos;
* acreditaciones;
* reconocimientos;
* decisiones;
* y efectividad.

`RN-CAL-002` exige diferenciar dichas Fechas de marcas temporales técnicas.

En consecuencia:

* Fecha funcional no equivale a `created_at`;
* Fecha funcional no equivale a `updated_at`;
* Fecha de cambio no equivale a Fecha del antecedente;
* y ninguna marca técnica deberá sustituir un hecho temporal funcional.

### 11.9. RN-AUD-001, RN-AUD-002 y RN-AUD-005 — Histórico y procedencia

Estas reglas constituyen el núcleo de trazabilidad funcional.

`RN-AUD-001` exige conservar el significado histórico.

`RN-AUD-002` exige que dicho significado pueda reconstruirse sin depender exclusivamente de `Auditoria`.

`RN-AUD-005` exige conservar la relación necesaria entre:

* origen funcional;
* y situación o elemento resultante.

Por tanto, la trazabilidad deberá residir principalmente en los conceptos funcionales responsables.

### 11.10. Reglas directas condicionadas

Las reglas directas condicionadas son:

* `RN-ALU-001 — Participación mediante AlumnoActa`;
* `RN-NOR-008 — Cumplimiento temporal de prerrequisitos`;
* `RN-ALU-010 — Acreditación de titulaciones previas`;
* `RN-ALU-011 — Información académica declarada no equivale a acreditación`;
* `RN-NOR-001 — Identificación de la Normativa aplicable`;
* `RN-NOR-002 — Aplicación de Normativa según vigencia y ámbito`;
* `RN-NOR-003 — Conservación de la referencia normativa`;
* `RN-NOR-004 — No retroactividad automática de cambios normativos`;
* `RN-PRA-008 — Prácticas ante traslado o cambio de titulación`;
* `RN-ECO-010 — Efectos económicos del cambio de titulación`;
* `RN-AUD-006 — Trazabilidad de requisitos satisfechos`.

Su aplicación dependerá de que se produzca el contexto que cada regla gobierna.

### 11.11. RN-ALU-001 — Participación mediante AlumnoActa

Cuando el cambio produzca una nueva participación del Alumno en una Acta correspondiente al nuevo Titulo deberá existir:

`AlumnoActa`

propio.

No deberá reutilizarse ni modificarse un `AlumnoActa` anterior para representar la nueva participación.

### 11.12. RN-NOR-008 — Cumplimiento temporal de prerrequisitos

Cuando un Prerrequisito deba estar satisfecho antes de un momento determinado deberá comprobarse:

* el hecho que permite satisfacerlo;
* su Fecha;
* el momento exigido;
* la Normativa;
* y la evidencia correspondiente.

Un reconocimiento, acreditación o comprobación posterior no deberá modificar retroactivamente la Fecha real del antecedente.

### 11.13. RN-ALU-010 y RN-ALU-011 — Titulaciones previas

Cuando una titulación previa resulte necesaria:

`RN-ALU-010`

exige que se encuentre acreditada mediante un mecanismo válido.

`RN-ALU-011`

exige mantener diferenciada:

**información académica declarada**

de:

**información académica acreditada**.

La mera declaración del Alumno no deberá sustituir la evidencia formal cuando esta resulte necesaria.

### 11.14. RN-NOR-001 a RN-NOR-004 — Normativa

Cuando una condición dependa de Normativa:

* `RN-NOR-001` exige identificar la disposición aplicable;
* `RN-NOR-002` exige comprobar vigencia y ámbito;
* `RN-NOR-003` exige conservar la referencia normativa necesaria;
* `RN-NOR-004` impide aplicar retroactivamente de forma automática cambios posteriores.

Estas reglas deberán aplicarse únicamente cuando exista dependencia normativa real.

### 11.15. RN-PRA-008 — Prácticas anteriores

Cuando existan prácticas o antecedentes prácticos anteriores:

* deberán conservarse históricamente;
* no deberán duplicarse;
* no deberán convertirse en nuevas realizaciones;
* y su posible utilización respecto del nuevo Titulo deberá determinarse mediante las reglas aplicables de validez, aplicabilidad y reconocimiento.

### 11.16. RN-ECO-010 — Efectos económicos

Cuando el cambio produzca efectos económicos deberán mantenerse diferenciados:

* cambio de titulación;
* consecuencia económica;
* `ObligacionEconomica`;
* Pago;
* `ApunteContable`;
* `ApunteCausante`;
* e histórico económico anterior.

Las consecuencias nuevas no deberán modificar retroactivamente hechos económicos previos.

### 11.17. RN-AUD-006 — Trazabilidad del cumplimiento

Cuando una condición necesaria se considere satisfecha deberá poder determinarse:

* cómo se satisfizo;
* qué antecedente se utilizó;
* qué evidencia lo justificó;
* y qué reconocimiento intervino cuando correspondiera.

### 11.18. Reglas contextuales

Se relacionan contextualmente con `CU-007`:

* `RN-TIT-001 — Condiciones generales de obtención`;
* `RN-TIT-003 — Prerrequisitos del Titulo`;
* `RN-TIT-004 — Evolución de las condiciones del Titulo`;
* `RN-ALU-008 — Reconocimiento de antecedentes del Alumno`;
* `RN-ALU-009 — Conservación de la procedencia del reconocimiento`;
* `RN-PRA-006 — Reconocimiento de una realización anterior`;
* `RN-PRA-007 — Trazabilidad del reconocimiento de Practica`;
* `RN-ALU-012 — Determinación de la situación académica final`;
* `RN-DOC-003 — Acreditación documental de requisito`;
* `RN-DOC-006 — Vigencia documental`;
* `RN-AUD-007 — Trazabilidad de reconocimientos`;
* `RN-SEG-001 — Autorización efectiva`.

Estas reglas condicionan ámbitos utilizados o relacionados con `CU-007`, pero su objetivo principal pertenece a otras responsabilidades funcionales.

### 11.19. Frontera de las reglas contextuales

Las reglas contextuales no deberán reinterpretarse como si `CU-007` absorbiera los procesos responsables de:

* definir condiciones del Titulo;
* definir Prerrequisitos;
* reconocer antecedentes;
* acreditar evidencia;
* determinar completamente la situación académica;
* gestionar completamente prácticas;
* gestionar seguridad;
* ni cualquier otro ámbito especializado.

`CU-007` podrá utilizar sus Resultados cuando resulten necesarios para alcanzar el objetivo de cambio de titulación.

### 11.20. Síntesis de reglas directas

Las **22 reglas de negocio directas** son:

| Regla | Función dentro de `CU-007` |
| ------------ | ---------------------------------------------------------------- |
| `RN-ALU-006` | Diferenciar y gestionar el cambio de titulación |
| `RN-ALU-007` | Revisar las condiciones del nuevo Titulo |
| `RN-TIT-002` | Aplicar las condiciones correspondientes al nuevo Titulo |
| `RN-ALU-001` | Constituir `AlumnoActa` propio cuando exista nueva participación |
| `RN-ALU-002` | Mantener independientes las participaciones |
| `RN-ALU-003` | Conservar el historial académico |
| `RN-NOR-005` | Determinar individualmente el cumplimiento |
| `RN-NOR-008` | Comprobar temporalmente los Prerrequisitos |
| `RN-ALU-010` | Acreditar titulaciones previas cuando corresponda |
| `RN-ALU-011` | Diferenciar información declarada y acreditación |
| `RN-NOR-001` | Determinar la Normativa aplicable |
| `RN-NOR-002` | Aplicar Normativa según vigencia y ámbito |
| `RN-NOR-003` | Conservar la referencia normativa |
| `RN-NOR-004` | Evitar retroactividad automática |
| `RN-CAL-001` | Conservar Fechas funcionales |
| `RN-CAL-002` | Diferenciar Fecha funcional y marca temporal técnica |
| `RN-AUD-001` | Conservar el histórico funcional |
| `RN-AUD-002` | Mantener el histórico independiente de Auditoria |
| `RN-AUD-005` | Conservar origen y resultado funcional |
| `RN-AUD-006` | Conservar trazabilidad del cumplimiento |
| `RN-PRA-008` | Conservar y reevaluar prácticas anteriores |
| `RN-ECO-010` | Gestionar los efectos económicos del cambio |

Deberán distinguirse:

**Reglas directas estructurales**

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

**Reglas directas condicionadas**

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

### 11.21. Criterio de frontera funcional

Las reglas relacionadas con `CU-007` deberán interpretarse conforme al principio:

**el cambio de titulación establece un nuevo contexto académico gobernado por las condiciones del nuevo Titulo, conservando íntegramente la trayectoria anterior y utilizando hechos previos únicamente conforme a las reglas de validez, aplicabilidad, acreditación y reconocimiento correspondientes.**

Por tanto:

* nuevo Titulo diferente del anterior;
* condición definida no equivale a condición satisfecha;
* satisfacción anterior no equivale a satisfacción en el nuevo contexto;
* antecedente no equivale a reconocimiento;
* reconocimiento no equivale a cumplimiento general;
* información declarada no equivale a acreditación;
* Practica histórica no equivale a nueva realización;
* Resultado histórico no equivale a Resultado del nuevo contexto;
* condición futura no equivale necesariamente a condición de acceso;
* situación académica anterior no equivale a situación académica posterior;
* y `Auditoria` no sustituye la trazabilidad funcional.

---

## 12. Requisitos funcionales relacionados

### 12.1. Principio general

`CU-007 — Cambiar de titulación` deberá mantener trazabilidad con los requisitos funcionales definidos en:

`RF-000 — Marco y catálogo de requisitos funcionales`.

La existencia de una relación con un requisito no implica que `CU-007` sea responsable de todo el ámbito funcional cubierto por dicho requisito.

Deberán diferenciarse:

* requisitos funcionales directos;
* requisitos directos condicionados;
* requisitos contextuales;
* y requisitos pertenecientes a procesos especializados relacionados.

### 12.2. Requisitos directos estructurales

Los requisitos directos estructurales son:

* `RF-ALU-003 — Gestionar un cambio de titulación`;
* `RF-ALU-001 — Mantener las participaciones y el historial académico de un Alumno`;
* `RF-NOR-003 — Determinar el cumplimiento individual y temporal de requisitos`;
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`;
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`;
* `RF-AUD-003 — Conservar la relación entre antecedente y resultado funcional`.

Dentro de ellos poseen carácter especialmente nuclear:

* `RF-ALU-003`;
* `RF-NOR-003`;
* `RF-AUD-001`;
* `RF-AUD-003`.

### 12.3. RF-ALU-003 — Gestionar un cambio de titulación

`RF-ALU-003` constituye el requisito funcional directo y nuclear principal.

Exige permitir que un Alumno pase hacia una titulación diferente cuando reúna las condiciones aplicables al nuevo Titulo.

El cambio deberá implicar la revisión de:

* condiciones de acceso;
* Prerrequisitos;
* condiciones de obtención;
* y demás requisitos aplicables.

Los requisitos satisfechos anteriormente no deberán trasladarse automáticamente.

Este requisito justifica directamente la existencia de:

`CU-007`.

### 12.4. RF-ALU-001 — Mantener participaciones e historial

`RF-ALU-001` exige conservar de forma independiente las participaciones académicas anteriores y posteriores.

Cuando exista una nueva participación deberá utilizarse su propio:

`AlumnoActa`.

La participación posterior no deberá:

* sustituir;
* eliminar;
* ni modificar automáticamente

las anteriores.

### 12.5. RF-NOR-003 — Cumplimiento individual y temporal

`RF-NOR-003` constituye un requisito directo y nuclear.

Las condiciones necesarias deberán comprobarse individualmente respecto de:

* requisito;
* Alumno;
* contexto académico;
* momento exigido;
* Normativa;
* Fechas funcionales;
* y evidencia.

También exige mantener diferenciadas:

**definición de una condición**

y:

**cumplimiento individual de esa condición**.

Las condiciones cuya satisfacción corresponde a fases posteriores no deberán anticiparse indebidamente como condiciones de acceso.

### 12.6. RF-CAL-001 — Fechas funcionales

`RF-CAL-001` exige representar mediante `Fecha` los hechos temporales funcionales relevantes.

Podrán incluir:

* Fecha de solicitud;
* Fecha de decisión;
* Fecha de efectividad;
* Fecha de incorporación al nuevo contexto;
* Fecha de cumplimiento de un Prerrequisito;
* Fecha del antecedente;
* Fecha de reconocimiento;
* Fecha de acreditación;
* Fecha de vigencia normativa;
* y demás momentos funcionales necesarios.

Las marcas temporales técnicas no deberán sustituir estas Fechas.

### 12.7. RF-AUD-001 — Significado histórico

`RF-AUD-001` exige conservar suficiente información funcional para interpretar posteriormente:

* contexto anterior;
* nuevo Titulo;
* condiciones;
* antecedentes;
* reconocimientos;
* Fechas;
* Normativa;
* y consecuencias.

La reconstrucción no deberá depender exclusivamente de `Auditoria`.

### 12.8. RF-AUD-003 — Relación entre antecedente y resultado

Cuando un antecedente del contexto anterior produzca una consecuencia posterior:

`RF-AUD-003`

exige conservar la relación entre:

* antecedente de origen;
* y elemento, cumplimiento o situación resultante.

No deberá reconstruirse dicha procedencia únicamente mediante coincidencias actuales.

### 12.9. Requisitos directos condicionados

Los requisitos directos condicionados son:

* `RF-ALU-005 — Acreditar titulaciones previas y diferenciar información declarada`;
* `RF-PRA-007 — Conservar y reevaluar antecedentes prácticos ante cambios de contexto`;
* `RF-NOR-001 — Determinar la Normativa aplicable`;
* `RF-NOR-002 — Conservar el contexto normativo histórico`;
* `RF-ECO-008 — Gestionar las consecuencias económicas de un cambio de titulación`;
* `RF-AUD-004 — Conservar evidencia suficiente del cumplimiento de requisitos`.

Su aplicación dependerá de la existencia del contexto correspondiente.

### 12.10. RF-ALU-005 — Titulaciones previas

Cuando una titulación previa resulte necesaria para:

* permitir acceso;
* satisfacer un Prerrequisito;
* o justificar otra condición exigible,

deberá poder acreditarse mediante:

* histórico válido;
* Documento;
* evidencia externa;
* u otro mecanismo admitido.

La información meramente declarada no sustituirá una acreditación formal cuando esta resulte necesaria.

### 12.11. RF-PRA-007 — Antecedentes prácticos

Cuando existan prácticas anteriores:

* deberán conservarse;
* deberán reevaluarse respecto del nuevo contexto;
* deberá comprobarse su validez;
* deberá comprobarse su aplicabilidad;
* deberá comprobarse su vigencia cuando corresponda;
* y deberá determinarse la necesidad de reconocimiento.

La conservación histórica no implica reconocimiento automático.

### 12.12. RF-NOR-001 y RF-NOR-002 — Contexto normativo

Cuando el cambio dependa de Normativa:

`RF-NOR-001`

exige determinar la disposición aplicable.

`RF-NOR-002`

exige conservar o poder reconstruir el contexto normativo histórico utilizado.

Los cambios posteriores no deberán modificar automáticamente el significado del cambio ya producido.

### 12.13. RF-ECO-008 — Consecuencias económicas

Cuando el cambio modifique las obligaciones económicas del nuevo contexto deberán poder determinarse y conservarse las diferencias correspondientes.

Las consecuencias económicas deberán:

* mantenerse relacionadas con el cambio cuando resulte necesario;
* representarse mediante los conceptos económicos responsables;
* conservar el histórico económico anterior;
* y mantenerse diferenciadas del propio cambio académico.

### 12.14. RF-AUD-004 — Evidencia del cumplimiento

Cuando una condición necesaria se considere satisfecha deberá poder determinarse qué evidencia justificó dicha decisión.

La evidencia podrá proceder de:

* titulación previa;
* Documento;
* Resultado;
* reconocimiento;
* antecedente válido;
* evidencia interna;
* u otro mecanismo admitido.

`Auditoria` no deberá utilizarse como sustituto de dicha evidencia.

### 12.15. Requisitos contextuales

Se relacionan contextualmente con `CU-007`:

* `RF-TIT-001 — Definir las condiciones generales de obtención de un Titulo`;
* `RF-TIT-002 — Definir prerrequisitos para la obtención de un Titulo`;
* `RF-TIT-003 — Mantener la evolución de las condiciones de un Titulo`;
* `RF-ALU-004 — Reconocer antecedentes válidos conservando su procedencia`;
* `RF-ALU-006 — Determinar la situación académica final de un AlumnoActa`;
* `RF-DOC-003 — Determinar la evidencia necesaria para acreditar un requisito`;
* `RF-DOC-004 — Validar la vigencia de una acreditación documental`;
* `RF-SEG-001 — Determinar la autorización efectiva`.

Estos requisitos aportan condiciones, Resultados o comportamientos utilizados por `CU-007`, pero no convierten el cambio de titulación en responsable de sus ámbitos completos.

### 12.16. Frontera con requisitos contextuales

`CU-007` deberá utilizar las condiciones generales del Titulo, pero no definirlas.

Deberá comprobar Prerrequisitos, pero no crear su definición general.

Podrá necesitar reconocimiento, pero no sustituirá el proceso responsable de reconocer antecedentes.

Podrá necesitar acreditación, pero no absorberá el proceso especializado de evidencia.

Podrá provocar una nueva determinación de situación académica, pero no sustituirá dicho objetivo funcional.

Podrá necesitar autorización, pero autorización y cumplimiento académico permanecerán diferenciados.

### 12.17. Síntesis de requisitos funcionales directos

Los **12 requisitos funcionales directos** son:

| Requisito | Función dentro de `CU-007` |
| ------------ | ------------------------------------------------------------------ |
| `RF-ALU-003` | Gestionar el cambio hacia un Titulo diferente |
| `RF-ALU-001` | Conservar independientes las participaciones y el historial |
| `RF-NOR-003` | Comprobar individual y temporalmente las condiciones |
| `RF-ALU-005` | Acreditar titulaciones previas cuando resulte necesario |
| `RF-NOR-001` | Determinar la Normativa aplicable |
| `RF-NOR-002` | Conservar el contexto normativo histórico |
| `RF-CAL-001` | Representar las Fechas funcionales |
| `RF-AUD-001` | Conservar el significado histórico independientemente de Auditoria |
| `RF-AUD-003` | Conservar la relación entre antecedente y consecuencia |
| `RF-AUD-004` | Conservar evidencia suficiente del cumplimiento |
| `RF-PRA-007` | Conservar y reevaluar antecedentes prácticos |
| `RF-ECO-008` | Gestionar las consecuencias económicas cuando existan |

Deberán distinguirse:

**Requisitos directos estructurales**

* `RF-ALU-003`;
* `RF-ALU-001`;
* `RF-NOR-003`;
* `RF-CAL-001`;
* `RF-AUD-001`;
* `RF-AUD-003`.

**Requisitos directos condicionados**

* `RF-ALU-005`;
* `RF-PRA-007`;
* `RF-NOR-001`;
* `RF-NOR-002`;
* `RF-ECO-008`;
* `RF-AUD-004`.

### 12.18. Requisitos fuera de la trazabilidad directa

No deberán considerarse requisitos directos de `CU-007` aquellos cuyo objetivo principal consista en:

* definir las condiciones generales del Titulo;
* definir Prerrequisitos;
* preparar una Acta;
* realizar una incorporación ordinaria;
* ejecutar un traslado entre Actas;
* realizar una Practica;
* generar un Resultado;
* gestionar una convocatoria de Examen;
* reconocer antecedentes como proceso especializado;
* obtener o gestionar evidencia como proceso especializado;
* determinar completamente la situación académica posterior;
* gestionar completamente `ObligacionEconomica` y Pagos;
* gestionar planificación;
* gestionar recursos;
* gestionar comunicaciones;
* emitir el Titulo;
* ni cerrar una Acta.

`CU-007` podrá provocar, utilizar o consumir Resultados de dichos ámbitos cuando resulten necesarios, pero no deberá absorber sus responsabilidades funcionales.

### 12.19. Criterio de frontera funcional

La trazabilidad de requisitos de `CU-007` deberá interpretarse conforme al principio:

**CU-007 cambia el contexto académico hacia un Titulo diferente y comprueba las condiciones necesarias para efectuar dicho cambio; no redefine el nuevo Titulo ni convierte automáticamente los hechos anteriores en cumplimiento dentro del nuevo contexto.**

Por tanto:

* cambio de titulación no equivale a traslado;
* cambio de titulación no equivale a incorporación ordinaria;
* condición definida no equivale a condición satisfecha;
* requisito satisfecho anteriormente no equivale a requisito satisfecho actualmente;
* antecedente válido no equivale a antecedente aplicable;
* antecedente aplicable no equivale a antecedente reconocido;
* reconocimiento no equivale a cambio de titulación;
* información declarada no equivale a acreditación;
* Practica anterior no equivale a nueva realización;
* Resultado anterior no equivale a Resultado del nuevo contexto;
* situación académica anterior no equivale a situación académica posterior;
* y `Auditoria` no sustituye el histórico funcional.

---

## 13. Procesos relacionados

### 13.1. Principio general

`CU-007 — Cambiar de titulación`

tiene como proceso funcional principal de referencia:

`PRC-009 — Gestionar un cambio de titulación`.

El caso de uso representa el objetivo perseguido por el actor, mientras que `PRC-009` proporciona el recorrido funcional detallado y las responsabilidades necesarias para desarrollar dicho objetivo.

Además, `CU-007` se relaciona con otros procesos especializados.

La existencia de estas relaciones no implica que el caso de uso absorba dichos procesos.

Deberá mantenerse la separación entre:

* objetivo de cambiar de titulación;
* definición de condiciones del Titulo;
* constitución de una participación;
* reconocimiento de antecedentes;
* determinación de situación académica;
* traslado entre Actas;
* acreditación mediante evidencia;
* y gestión económica.

### 13.2. PRC-009 — Gestionar un cambio de titulación

`PRC-009` constituye el proceso directamente responsable del recorrido funcional desarrollado por `CU-007`.

Aporta especialmente:

* identificación del Alumno;
* identificación del contexto académico anterior;
* determinación del Titulo anterior cuando resulte necesaria;
* identificación del nuevo Titulo;
* comprobación de que ambos Títulos son diferentes;
* determinación de que la actuación corresponde realmente a un cambio de titulación;
* revisión de condiciones;
* comprobación de Prerrequisitos;
* tratamiento de antecedentes;
* reconocimiento cuando corresponda;
* acreditación;
* conservación del histórico;
* constitución del nuevo contexto;
* Fechas;
* Normativa;
* consecuencias económicas;
* consolidación;
* situación académica posterior;
* coherencia global;
* y trazabilidad.

`CU-007` no deberá contradecir ni redefinir el significado funcional establecido por `PRC-009`.

### 13.3. PRC-001 — Gestionar las condiciones de un Titulo

`PRC-001` es responsable de definir, revisar y conservar las condiciones generales correspondientes a cada:

`Titulo`.

`CU-007` deberá utilizar dichas condiciones para determinar, entre otras:

* condiciones de acceso;
* Prerrequisitos;
* condiciones de obtención;
* prácticas;
* Examen;
* requisitos documentales;
* requisitos temporales;
* y demás exigencias aplicables.

`CU-007` no deberá:

* crear condiciones generales;
* modificarlas;
* eliminarlas;
* reducir mínimos;
* ni redefinirlas

para permitir un cambio concreto.

Deberán mantenerse diferenciados:

**definición general de una condición**

y:

**cumplimiento individual de dicha condición por un Alumno**.

### 13.4. PRC-003 — Incorporar un Alumno a un Acta

Cuando el cambio de titulación produzca participación del Alumno en una Acta correspondiente al nuevo Titulo podrá resultar necesaria la constitución de:

`AlumnoActa`.

La creación ordinaria de dicha participación pertenece funcionalmente a:

`PRC-003`.

Deberán mantenerse diferenciados:

**cambiar de titulación**

y:

**incorporarse a una Acta concreta**.

Por tanto:

* `PRC-003` no sustituye a `PRC-009`;
* `CU-007` no deberá reducir el cambio de titulación a una mera incorporación;
* y la nueva participación no deberá obtenerse modificando retroactivamente un `AlumnoActa` anterior.

### 13.5. PRC-005 — Reconocer antecedentes académicos

Los antecedentes académicos pertenecientes al contexto anterior podrán resultar relevantes respecto del nuevo Titulo.

Cuando un antecedente:

* continúe siendo válido;
* resulte aplicable;
* y necesite reconocimiento

para producir efectos, deberá utilizarse:

`PRC-005 — Reconocer antecedentes académicos`.

`CU-007` podrá:

* identificar antecedentes;
* comprobar su validez;
* comprobar su aplicabilidad;
* determinar si necesitan reconocimiento;
* y utilizar reconocimientos válidos.

No deberá:

* presumir reconocimiento;
* generarlo implícitamente;
* producirlo por semejanza;
* ni convertir automáticamente un antecedente en cumplimiento.

### 13.6. PRC-007 — Determinar la situación académica de un AlumnoActa

La situación académica del contexto anterior deberá conservarse históricamente.

Cuando el cambio produzca un nuevo:

`AlumnoActa`

deberá determinarse posteriormente su propia situación académica mediante:

`PRC-007`.

La nueva situación deberá considerar únicamente los hechos válidos correspondientes al nuevo contexto.

Podrán intervenir:

* condiciones;
* Prerrequisitos;
* antecedentes reconocidos;
* prácticas;
* Resultados;
* acreditaciones;
* Fechas;
* Normativa;
* y demás hechos aplicables.

`CU-007` no deberá copiar automáticamente la situación académica anterior.

### 13.7. PRC-008 — Trasladar un Alumno entre Actas

`PRC-008` y `PRC-009` representan objetivos diferentes.

`PRC-008`

→ traslado entre Actas correspondientes al mismo Titulo.

`PRC-009`

→ cambio hacia un Titulo diferente.

Por tanto:

* cuando origen y destino pertenezcan al mismo Titulo deberá evaluarse `CU-006` / `PRC-008`;
* cuando exista un verdadero paso hacia otro Titulo deberá utilizarse `CU-007` / `PRC-009`;
* y `AlumnoActaTraslado` no deberá utilizarse como sustituto conceptual del cambio de titulación.

### 13.8. PRC-013 — Acreditar un requisito mediante evidencia

Cuando una condición necesaria para efectuar el cambio requiera evidencia y su obtención, comprobación o conservación constituya una responsabilidad funcional independiente, deberá utilizarse:

`PRC-013 — Acreditar un requisito mediante evidencia`.

Podrá resultar necesario acreditar:

* titulación previa;
* Prerrequisito;
* requisito documental;
* antecedente externo;
* u otra condición aplicable.

`CU-007` podrá utilizar posteriormente el Resultado válido de dicha acreditación.

Deberán mantenerse diferenciados:

* evidencia;
* acreditación;
* reconocimiento;
* cumplimiento;
* y cambio de titulación.

### 13.9. PRC-015 — Gestionar obligaciones económicas y Pagos

Cuando el cambio produzca consecuencias económicas deberá utilizarse el ámbito funcional responsable:

`PRC-015 — Gestionar obligaciones económicas y Pagos`.

`CU-007` deberá limitarse a:

* identificar que existen consecuencias económicas;
* conservar la relación con el cambio cuando resulte necesaria;
* y utilizar el Resultado económico correspondiente.

La gestión completa de:

* `ObligacionEconomica`;
* Pago;
* `ApunteContable`;
* `ApunteCausante`;
* compensaciones;
* devoluciones;
* o demás hechos económicos

no forma parte del objetivo principal de `CU-007`.

Los hechos económicos anteriores deberán permanecer históricamente conservados.

### 13.10. Independencia entre procesos relacionados

La utilización de procesos relacionados deberá evitar una interpretación monolítica de `CU-007`.

En particular:

* comprobar condiciones no equivale a definirlas;
* utilizar un `AlumnoActa` no equivale a realizar una incorporación ordinaria;
* identificar necesidad de reconocimiento no equivale a reconocer;
* utilizar evidencia no equivale a gestionar toda la acreditación;
* provocar una nueva situación académica no equivale a determinarla dentro de CU-007;
* detectar consecuencias económicas no equivale a gestionar toda la economía;
* y cambiar de titulación no equivale a trasladar entre Actas.

---

## 14. Auditoría

### 14.1. Principio general

Las actuaciones relevantes realizadas durante `CU-007` podrán registrarse mediante:

`Auditoria`

conforme a las reglas generales del proyecto.

Sin embargo:

**Auditoria no sustituye el histórico funcional del cambio de titulación.**

Los conceptos funcionales responsables deberán conservar por sí mismos la información necesaria para interpretar el cambio.

### 14.2. Información funcional que no deberá depender exclusivamente de Auditoria

La reconstrucción de `CU-007` no deberá depender únicamente de registros de Auditoria para conocer:

* Alumno;
* Titulo anterior cuando resulte necesario para interpretar y reconstruir el cambio;
* nuevo Titulo;
* contexto académico anterior;
* nuevo contexto académico;
* condiciones aplicables;
* Prerrequisitos;
* antecedentes considerados;
* antecedentes utilizados;
* acreditaciones;
* reconocimientos;
* Documentos;
* Fechas;
* Normativa;
* participación mediante `AlumnoActa`;
* consecuencias económicas;
* situación académica resultante;
* ni demás hechos funcionales relevantes.

Cada información deberá conservarse mediante el concepto responsable cuando forme parte del estado o histórico funcional.

### 14.3. Finalidad complementaria de Auditoria

`Auditoria` podrá utilizarse para conservar información adicional sobre actuaciones relevantes, por ejemplo:

* quién realizó una actuación;
* qué operación fue ejecutada;
* cuándo se realizó técnicamente;
* sobre qué elemento se actuó;
* qué cambio administrativo se produjo;
* o qué evento de control deba registrarse conforme a las reglas generales.

Dicha información complementa, pero no sustituye:

* Fechas funcionales;
* relaciones históricas;
* antecedentes;
* reconocimientos;
* evidencias;
* ni Resultados funcionales.

### 14.4. Actor responsable

Cuando resulte necesaria la trazabilidad de responsabilidad deberá poder determinarse qué:

`Usuario`

o actor funcional ejecutó, autorizó o intervino en la actuación correspondiente.

En `CU-007`, el actor principal es:

`Gestor`.

La responsabilidad registrada mediante Auditoria no deberá confundirse con:

* autoría académica del antecedente;
* titularidad del Alumno;
* autorización efectiva;
* ni cumplimiento de condiciones académicas.

### 14.5. Auditoria y autorización

La existencia de un registro de Auditoria que indique que una actuación fue ejecutada no demuestra por sí misma que:

* estuviera autorizada;
* fuese académicamente válida;
* satisficiera las reglas de negocio;
* ni produjera un Resultado correcto.

La autorización efectiva deberá determinarse mediante el ámbito responsable de seguridad.

### 14.6. Auditoria y Fechas

Las marcas temporales conservadas por Auditoria no deberán utilizarse como sustituto de:

`Fecha`.

En particular, una marca técnica no deberá reemplazar:

* Fecha de solicitud;
* Fecha de decisión;
* Fecha de efectividad;
* Fecha de antecedente;
* Fecha de Practica;
* Fecha de Resultado;
* Fecha de acreditación;
* Fecha de reconocimiento;
* ni Fecha de vigencia normativa.

### 14.7. Cambio no realizado

Cuando el caso termine con:

`Cambio de titulación no realizado`

podrán registrarse mediante Auditoria las actuaciones relevantes realizadas.

Sin embargo, dichos registros:

* no deberán crear un cambio funcional inexistente;
* no deberán hacer aparecer como consolidado un cambio rechazado;
* ni deberán sustituir la conservación de hechos preparatorios que posean significado funcional propio.

### 14.8. Cambios sucesivos

Cuando un Alumno experimente varios cambios de titulación a lo largo del tiempo:

* cada cambio deberá conservar su propio significado funcional;
* Auditoria podrá registrar las actuaciones relacionadas con cada uno;
* y un cambio posterior no deberá sustituir ni ocultar registros funcionales anteriores.

La trayectoria académica deberá poder reconstruirse independientemente de la estructura interna de Auditoria.

---

## 15. Notificaciones y comunicaciones

### 15.1. Principio general

La interacción ordinaria entre:

`Gestor`

y:

`Sistema`

necesaria para desarrollar `CU-007` no constituye por sí misma una:

`Notificacion`.

En particular, proporcionar al Gestor el Resultado:

* `Cambio de titulación realizado`;
* o `Cambio de titulación no realizado`

forma parte de la respuesta ordinaria del caso de uso.

No deberá modelarse automáticamente como una comunicación externa independiente.

### 15.2. Comunicación del Resultado al Gestor

Al finalizar el caso, el Sistema deberá permitir que el:

`Gestor`

conozca el Resultado funcional alcanzado.

Esta devolución deberá mantenerse diferenciada de:

* correo electrónico;
* SMS;
* mensaje externo;
* aviso diferido;
* comunicación administrativa;
* `Notificacion`;
* o cualquier otro mecanismo independiente.

La representación técnica del Resultado se decidirá en fases posteriores.

### 15.3. Alumno como sujeto afectado

El:

`Alumno`

es el sujeto funcional cuyo contexto académico cambia, pero no se ha establecido actualmente como actor secundario universal de `CU-007`.

Por tanto, el hecho de resultar afectado no implica por sí mismo que:

* participe directamente en todas las interacciones;
* reciba siempre una comunicación;
* ni deba aparecer necesariamente como actor UML asociado al caso.

### 15.4. Comunicación independiente al Alumno

Cuando las reglas del proyecto, la Normativa o una decisión funcional específica exijan comunicar al Alumno:

* la aprobación del cambio;
* su rechazo;
* nuevas condiciones;
* obligaciones pendientes;
* consecuencias económicas;
* o cualquier otra información,

dicha comunicación deberá gestionarse mediante el comportamiento funcional responsable.

`CU-007` podrá actuar como hecho causante cuando corresponda.

No deberá asumir automáticamente la gestión completa de dicha comunicación.

### 15.5. Consecuencias económicas y comunicaciones

Cuando el cambio produzca consecuencias económicas podrá resultar necesario comunicar:

* nueva obligación;
* diferencia económica;
* devolución;
* compensación;
* Pago pendiente;
* u otra consecuencia.

Estas comunicaciones pertenecerán al ámbito funcional responsable de la consecuencia correspondiente.

No deberán confundirse:

`Resultado del cambio de titulación`

y:

`comunicación económica`.

### 15.6. Reconocimiento y comunicaciones

Cuando durante `CU-007` sea necesario utilizar un proceso de reconocimiento, cualquier comunicación propia de dicho reconocimiento deberá permanecer asociada al proceso responsable.

El cambio de titulación no deberá apropiarse de comunicaciones que pertenezcan a:

`PRC-005`.

### 15.7. Acreditación y comunicaciones

De igual modo, cuando resulte necesaria una acreditación mediante:

`PRC-013`

las solicitudes de evidencia, avisos o respuestas que pertenezcan funcionalmente a dicho proceso deberán mantenerse diferenciadas de las comunicaciones propias de `CU-007`.

### 15.8. Ausencia de Notificacion obligatoria universal

En el alcance actual de `CU-007` no se establece una obligación universal de crear:

`Notificacion`

por cada cambio de titulación.

La existencia de una Notificacion dependerá de:

* finalidad concreta;
* destinatario;
* Normativa;
* reglas funcionales;
* configuración;
* proceso especializado;
* o necesidad documental

que la justifique.

### 15.9. Trazabilidad de comunicaciones

Cuando una comunicación independiente resulte funcionalmente necesaria deberá conservarse conforme al ámbito responsable:

* destinatario;
* finalidad;
* contenido funcional necesario;
* relación con el hecho causante;
* Fecha;
* Estado cuando corresponda;
* y demás trazabilidad exigible.

Esta información no deberá inventarse dentro de `CU-007` cuando no exista necesidad funcional real.

---

## 16. Conceptos del dominio implicados

### 16.1. Principio general

`CU-007` utiliza conceptos definidos en:

* `DOM-000 — Mapa del dominio`;
* `DOM-001 — Glosario del dominio`;
* `DOM-002 — Reglas de negocio del dominio`;
* y `DOM-003 — Modelo conceptual del dominio`.

La presencia de un concepto en esta sección indica relevancia funcional dentro del caso.

No implica que:

* deba convertirse en actor UML;
* deba convertirse automáticamente en lifeline de un Sequence Diagram;
* ni deba aparecer necesariamente como elemento explícito en todos los diagramas derivados.

### 16.2. Alumno

`Alumno`

es el sujeto funcional cuyo contexto académico cambia.

Deberá conservar su identidad a lo largo de:

* contexto anterior;
* cambio;
* nuevo Titulo;
* nuevas participaciones;
* y posteriores hechos académicos.

El cambio de titulación no deberá crear un nuevo Alumno.

### 16.3. Titulo

`Titulo`

es el concepto central que determina la frontera funcional de `CU-007`.

Deberán poder diferenciarse:

* Titulo anterior;
* nuevo Titulo.

El nuevo Titulo deberá ser diferente del anterior para que la actuación constituya realmente:

`Cambio de titulación`.

Cada Titulo conserva sus propias condiciones aplicables.

### 16.4. AlumnoActa

`AlumnoActa`

representa una participación del Alumno dentro de una Acta.

Podrá existir:

* en el contexto anterior;
* en el nuevo contexto;
* en ambos;
* o no existir todavía en el nuevo contexto si aún no se ha producido participación concreta en una Acta.

Cuando exista una nueva participación deberá utilizarse un `AlumnoActa` independiente.

No deberá modificarse una participación anterior para representar el cambio de Titulo.

### 16.5. Acta

`Acta`

aparece cuando el contexto académico incluye participación concreta del Alumno.

Una Acta deberá corresponder al Titulo adecuado.

La existencia de una nueva Acta no deberá confundirse con el cambio de titulación.

Cuando únicamente cambie la Acta dentro del mismo Titulo, deberá considerarse el ámbito de:

`CU-006`.

### 16.6. Condiciones del Titulo

Las condiciones aplicables al nuevo Titulo forman parte esencial del caso.

Podrán comprender:

* acceso;
* Prerrequisitos;
* condiciones de obtención;
* prácticas;
* Examen;
* módulos;
* materias;
* requisitos documentales;
* requisitos temporales;
* y otras condiciones.

`CU-007` utiliza dichas condiciones, pero no las define.

### 16.7. Prerrequisito

`Prerrequisito`

representa una condición cuyo cumplimiento puede estar exigido antes de determinado momento.

Su tratamiento deberá considerar:

* definición;
* aplicabilidad;
* Alumno;
* momento temporal;
* evidencia;
* Normativa;
* Fecha;
* y reconocimiento cuando corresponda.

La existencia del Prerrequisito no implica su cumplimiento.

### 16.8. Antecedente académico

Un antecedente académico representa un hecho anterior potencialmente relevante para el nuevo contexto.

Podrá corresponder, entre otros, a:

* titulación previa;
* requisito satisfecho;
* Practica;
* Resultado;
* formación;
* Documento;
* acreditación;
* reconocimiento;
* u otro hecho académico.

Deberán diferenciarse:

**antecedente existente**

→ **antecedente válido**

→ **antecedente aplicable**

→ **antecedente acreditado cuando corresponda**

→ **antecedente reconocido cuando sea necesario**

→ **efecto en el nuevo contexto**.

### 16.9. Reconocimiento

`Reconocimiento`

permite que determinados antecedentes produzcan efectos posteriores cuando así lo establezcan las reglas aplicables.

Deberá conservar:

* antecedente de origen;
* finalidad;
* condición afectada;
* evidencia cuando corresponda;
* y procedencia.

El reconocimiento no equivale al cambio de titulación.

### 16.10. Practica y AlumnoActaPractica

`Practica`

y:

`AlumnoActaPractica`

pueden constituir antecedentes relevantes.

La realización histórica deberá permanecer asociada al contexto donde realmente se produjo.

No deberá recrearse una nueva realización para simular aprovechamiento en el nuevo Titulo.

### 16.11. Resultado

`Resultado`

representa un hecho académico producido en un contexto concreto.

Deberá conservar:

* actividad;
* valor;
* Fecha;
* estructura;
* `AlumnoActa`;
* y contexto.

Un Resultado anterior no deberá modificarse para adaptarlo al nuevo Titulo.

### 16.12. Documento

`Documento`

podrá actuar como:

* evidencia;
* acreditación;
* soporte de requisito;
* o antecedente.

Su utilización deberá considerar:

* existencia;
* correspondencia;
* validez;
* vigencia;
* finalidad;
* aplicabilidad;
* y procedencia.

La existencia de un Documento no implica automáticamente cumplimiento.

### 16.13. Fecha

`Fecha`

representa los hechos temporales funcionales relevantes.

En `CU-007` podrán ser necesarias, entre otras:

* Fecha del antecedente;
* Fecha de Practica;
* Fecha de Resultado;
* Fecha de acreditación;
* Fecha de reconocimiento;
* Fecha de solicitud;
* Fecha de decisión;
* Fecha de efectividad;
* Fecha de incorporación al nuevo contexto;
* Fecha de cumplimiento de Prerrequisito;
* y Fecha de vigencia normativa.

Las Fechas funcionales deberán mantenerse diferenciadas de marcas temporales técnicas.

### 16.14. Normativa

`Normativa`

podrá determinar:

* condiciones;
* Prerrequisitos;
* vigencia;
* ámbitos;
* efectos;
* acreditaciones;
* reconocimientos;
* y otros aspectos del cambio.

Cuando resulte aplicable deberá poder reconstruirse qué disposición justificó la decisión.

Los cambios posteriores de Normativa no deberán modificar automáticamente el significado histórico del cambio.

### 16.15. Situación académica

La situación académica representa el estado académico derivado de las condiciones aplicables a un contexto concreto.

Deberán diferenciarse:

* situación académica anterior;
* cambio de titulación;
* nuevo contexto;
* y situación académica posterior.

La situación anterior no deberá copiarse.

### 16.16. Conceptos económicos

Cuando existan consecuencias económicas podrán intervenir conceptos como:

* `ObligacionEconomica`;
* Pago;
* `ApunteContable`;
* `ApunteCausante`;
* compensación;
* devolución;
* diferencia;
* u otros conceptos definidos por el ámbito económico.

Estos conceptos no representan el cambio académico en sí mismo.

### 16.17. Auditoria

`Auditoria`

es un concepto transversal que podrá registrar actuaciones relevantes.

No constituye el mecanismo responsable de conservar:

* histórico académico;
* antecedentes;
* relaciones funcionales;
* Fechas;
* reconocimientos;
* ni demás estado funcional del cambio.

### 16.18. Usuario, Rol, Permiso y autorización efectiva

Cuando el cambio constituya una actuación protegida podrán intervenir los conceptos relacionados con:

* Usuario;
* Rol;
* Permiso;
* autorización efectiva.

Deberá mantenerse diferenciada:

**autorización para ejecutar la actuación**

de:

**cumplimiento académico de las condiciones necesarias**.

Un Usuario autorizado no convierte automáticamente en válido un cambio académicamente improcedente.

### 16.19. Gestor

`Gestor`

es el actor principal de `CU-007`.

Su representación como actor UML no implica convertirlo en:

* entidad académica;
* Alumno;
* Rol técnico concreto;
* clase de dominio;
* ni permiso.

El concepto funcional de actor deberá mantenerse diferenciado de los mecanismos internos de autorización.

### 16.20. Relación conceptual resumida

El núcleo funcional podrá interpretarse conceptualmente como:

`Alumno`

→ posee un contexto académico anterior

→ asociado a un `Titulo` anterior cuando corresponda

→ el objeto de un cambio hacia un nuevo `Titulo`

→ se comprueban condiciones y Prerrequisitos

→ se consideran antecedentes válidos y aplicables

→ se utilizan acreditaciones y reconocimientos cuando resulten necesarios

→ se conserva íntegramente el contexto anterior

→ se constituye el nuevo contexto

→ se crea `AlumnoActa` cuando exista participación real en una Acta

→ se determinan posteriormente las condiciones académicas propias del nuevo contexto

→ se conservan Fechas, Normativa, evidencias y consecuencias

→ y se mantiene trazabilidad suficiente del cambio.

Esta relación conceptual no constituye todavía:

* diagrama de clases;
* diseño de base de datos;
* Sequence Diagram;
* Activity Diagram;
* ni decisión de implementación.

---

## 17. Relaciones con otros casos de uso

### 17.1. Principio general

`CU-007 — Cambiar de titulación`

deberá mantenerse como un objetivo funcional autónomo.

Las relaciones con otros casos de uso deberán establecerse únicamente cuando exista una relación UML funcional suficientemente justificada.

La existencia de:

* procesos relacionados;
* requisitos compartidos;
* reglas de negocio comunes;
* conceptos del dominio relacionados;
* utilización de un Resultado producido por otro objetivo;
* necesidad condicionada de otro comportamiento;
* una secuencia temporal;
* o una consecuencia posterior

no implica automáticamente:

* `<<include>>`;
* `<<extend>>`;
* generalización;
* ni otra relación UML entre casos de uso.

Deberá mantenerse diferenciada:

**relación funcional o documental**

de:

**relación UML entre casos de uso**.

### 17.2. Relación con CU-006 — Trasladar un Alumno entre Actas

`CU-006`

y:

`CU-007`

representan objetivos académicos diferentes.

`CU-006 — Trasladar un Alumno entre Actas`

→ modifica la participación del Alumno entre Actas correspondientes al mismo Titulo.

`CU-007 — Cambiar de titulación`

→ establece un nuevo contexto correspondiente a un Titulo diferente.

Cuando durante `CU-006` se determine que el nuevo contexto pertenece a otro Titulo, dicho caso no deberá continuar artificialmente como traslado.

Cuando durante `CU-007` se determine que ambos contextos corresponden al mismo Titulo, el cambio de titulación no deberá continuar artificialmente.

La relación entre ambos casos es actualmente:

* de frontera funcional;
* de exclusión semántica según el contexto;
* de posible derivación hacia el objetivo correcto;
* y de trazabilidad documental.

No implica por sí misma:

* `<<include>>`;
* `<<extend>>`;
* ni generalización.

### 17.3. Relación con la incorporación de un Alumno a un Acta

Un cambio de titulación puede producir posteriormente una participación del Alumno en una Acta perteneciente al nuevo Titulo.

Cuando exista dicha participación podrá ser necesario constituir:

`AlumnoActa`.

Sin embargo, deberán mantenerse diferenciados:

**cambiar de titulación**

de:

**incorporar un Alumno a una Acta concreta**.

No todo cambio de titulación exige que en el mismo momento exista una nueva participación en una Acta.

Por tanto, no deberá establecerse automáticamente una relación:

`<<include>>`

con un caso de uso de incorporación únicamente porque determinados recorridos puedan necesitar un nuevo `AlumnoActa`.

La relación UML exacta deberá evaluarse cuando el caso de uso responsable de la incorporación se encuentre suficientemente definido y exista evidencia funcional que justifique dicha relación.

### 17.4. Relación con el reconocimiento de antecedentes

Durante `CU-007` pueden identificarse antecedentes cuya utilización en el nuevo contexto necesite reconocimiento.

Cuando exista un caso de uso responsable de:

**reconocer antecedentes académicos**

deberá mantenerse como objetivo funcional diferenciado.

No deberá presumirse automáticamente `<<include>>` porque:

* no todo cambio dispone de antecedentes aprovechables;
* no todo antecedente válido resulta aplicable;
* no todo antecedente aplicable necesita reconocimiento;
* puede existir ya un reconocimiento válido;
* y un cambio puede realizarse sin utilizar ningún antecedente anterior.

Tampoco deberá presumirse automáticamente:

`<<extend>>`.

La relación UML solo deberá establecerse si el análisis de ambos casos demuestra posteriormente que dicha relación aporta semántica UML correcta y útil.

### 17.5. Relación con la acreditación mediante evidencia

Cuando una condición o antecedente necesite evidencia podrá resultar necesario utilizar el caso de uso responsable de:

**acreditar un requisito mediante evidencia**.

`CU-007` podrá:

* identificar la necesidad de evidencia;
* utilizar una acreditación válida;
* utilizar el Resultado correspondiente;
* y conservar su trazabilidad.

Sin embargo:

**cambio de titulación**

no equivale a:

**acreditación de un requisito**.

La necesidad condicionada de acreditación no justifica automáticamente una relación UML concreta.

### 17.6. Relación con la determinación de la situación académica

Después de constituir un nuevo contexto y, cuando corresponda, un nuevo:

`AlumnoActa`

podrá resultar necesario determinar su situación académica.

Deberán mantenerse diferenciados:

`CU-007`

→ consigue establecer válidamente el nuevo contexto de titulación;

y:

**caso de uso responsable de determinar la situación académica**

→ determina la situación correspondiente al `AlumnoActa` según sus condiciones reales.

La secuencia funcional:

`cambio de titulación`

→ `determinación de situación académica`

no deberá transformarse automáticamente en una relación UML.

Deberá evaluarse la autonomía y obligatoriedad del segundo objetivo cuando dicho caso de uso se encuentre definido.

### 17.7. Relación con casos de gestión de las condiciones del Titulo

`CU-007` utiliza condiciones previamente definidas para el nuevo:

`Titulo`.

Sin embargo, el objetivo del caso no consiste en:

* crear condiciones;
* definir Prerrequisitos;
* modificar condiciones de obtención;
* cambiar prácticas exigibles;
* cambiar condiciones de Examen;
* ni gestionar la configuración general del Titulo.

Por tanto, los casos cuyo objetivo sea gestionar las condiciones del Titulo deberán mantenerse funcionalmente independientes.

La utilización por `CU-007` de dichas condiciones no implica automáticamente relación UML entre los casos.

### 17.8. Relación con la gestión económica

Cuando el cambio produzca consecuencias económicas podrá intervenir uno o varios casos de uso del ámbito económico.

Deberán mantenerse diferenciados:

`Cambio de titulación realizado`

de:

`gestión económica completada`.

No todo cambio tiene necesariamente consecuencias económicas.

Cuando existan:

* `CU-007` podrá provocar el hecho económico;
* podrá utilizar el Resultado del ámbito responsable;
* deberá conservarse la relación funcional necesaria;
* y el histórico económico previo permanecerá independiente.

La condicionalidad de estas consecuencias impide asumir una relación UML obligatoria universal con casos económicos.

### 17.9. Relación con casos de comunicación

No se identifica actualmente una comunicación externa independiente como condición universal para realizar `CU-007`.

El conocimiento por el:

`Gestor`

del Resultado:

* `Cambio de titulación realizado`;
* o `Cambio de titulación no realizado`

forma parte de la interacción ordinaria actor–Sistema.

No deberá establecerse actualmente una relación UML con un caso de comunicación únicamente por dicha devolución.

Si posteriormente una fuente responsable exige una comunicación independiente dirigida, por ejemplo, al Alumno, deberá evaluarse entonces:

* finalidad;
* obligatoriedad;
* destinatario;
* autonomía;
* y relación UML correspondiente.

### 17.10. Relación con casos de gestión del Titulo

`CU-007` deberá ubicarse documentalmente en:

`CU-03-alumnos-instructores`.

La razón es que su objetivo principal consiste en modificar el contexto académico de un:

`Alumno`.

Aunque:

`Titulo`

sea un concepto esencial del caso, `CU-007` no tiene por objeto principal:

* crear un Titulo;
* modificarlo;
* configurarlo;
* eliminarlo;
* definir sus condiciones generales;
* ni gestionar su ciclo de vida.

Por tanto, su relación con el ámbito de Títulos es transversal y no modifica su grupo funcional principal.

### 17.11. Relación con casos de gestión del Acta

Cuando el nuevo contexto implique participación en una Acta, `CU-007` mantendrá una relación funcional con el ámbito:

`Acta`.

Sin embargo, el objetivo principal del caso no consiste en:

* crear;
* preparar;
* configurar;
* modificar;
* cerrar;
* ni gestionar

la Acta como objeto funcional principal.

La participación del Alumno en una Acta deberá mantenerse diferenciada del propio cambio de titulación.

### 17.12. Relación con casos administrativos

La ejecución del cambio por un:

`Gestor`

no convierte `CU-007` en un caso cuyo objetivo principal pertenezca a:

`CU-15-administracion`.

El criterio de agrupación deberá atender al objetivo funcional perseguido.

En `CU-007`, dicho objetivo es:

**cambiar el contexto académico de un Alumno hacia un Titulo diferente**.

Por tanto, permanece en:

`CU-03-alumnos-instructores`.

### 17.13. Ausencia actual de relaciones UML obligatorias

Con la información funcional actualmente disponible no se identifica ninguna relación obligatoria:

* `<<include>>`;
* `<<extend>>`;
* ni generalización

entre:

`CU-007 — Cambiar de titulación`

y otro caso de uso.

Se han identificado relaciones funcionales con objetivos relativos a:

* traslado entre Actas;
* incorporación a una Acta;
* condiciones del Titulo;
* reconocimiento de antecedentes;
* acreditación;
* determinación de situación académica;
* gestión económica;
* gestión de Actas;
* comunicaciones;
* y otros ámbitos relacionados.

Estas relaciones son, según corresponda:

* documentales;
* funcionales;
* de frontera;
* de utilización de Resultados;
* de consecuencia;
* de precedencia;
* o condicionadas.

Ninguna aporta actualmente por sí sola justificación suficiente para introducir una relación UML.

La decisión deberá revisarse únicamente cuando exista nueva evidencia funcional suficiente relativa a:

* autonomía;
* obligatoriedad;
* condicionalidad;
* reutilización;
* dirección semántica;
* o valor estructural.

Por tanto:

**relaciones UML obligatorias actuales de CU-007 con otros casos de uso = ninguna identificada.**

**reevaluación futura = únicamente ante nueva evidencia funcional suficiente.**

---

## 18. Correspondencia UML canónica

### 18.0. Criterio de separación canónico–implementación

Esta sección conserva las decisiones UML propias de este caso de uso: elemento `Use Case`, actores, asociaciones, relaciones, `Documentation` canónica y evaluación de diagramas derivados. La materialización de estos elementos se rige por `NOM-004 — Implementación del modelo UML en Visual Paradigm` y por `CU-007-Implementacion-Visual-Paradigm.md`; este documento conserva únicamente su significado y decisiones UML canónicas.

Las referencias a Visual Paradigm, XMI o imágenes que documenten una revisión ya realizada se consideran evidencia de materialización y no una fuente funcional independiente.

### 18.1. Representación como caso de uso

`CU-007 — Cambiar de titulación`

deberá existir en Visual Paradigm 17 como un único elemento UML:

`Use Case`.

**Name**

`Cambiar de titulación`

**Documentation**

`Permite a un Gestor cambiar el contexto académico de un Alumno hacia un Titulo diferente, comprobando las condiciones aplicables al nuevo Titulo, conservando íntegramente la trayectoria anterior y utilizando antecedentes previos únicamente cuando resulten válidos, aplicables, acreditados y reconocidos cuando corresponda.`

El elemento UML deberá poseer identidad única dentro del modelo.

Cuando posteriormente aparezca en:

* UCD general;
* UCD de alumnos e instructores;
* UCD asociado a `Gestor`;
* UCD por proceso;
* UCD transversal;
* u otra vista justificada,

deberá reutilizarse el mismo elemento:

`Cambiar de titulación`.

No deberá crearse otro Use Case UML con la misma semántica únicamente por aparecer en una vista diferente.

### 18.2. Actor principal

Deberá utilizarse como actor principal:

`Gestor`.

Cuando ya exista en Visual Paradigm 17 el actor UML:

`Gestor`

representando el mismo concepto funcional, deberá reutilizarse.

**Name**

`Gestor`

**Documentation**

`Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.`

Esta es la `Documentation` estable del Actor canónico `Gestor` definida en `CU-000 §9.5 bis`. La función particular de cambio de titulación se expresa en el Use Case y en su asociación, sin sustituir la descripción del Actor compartido.

No deberá crearse un nuevo actor:

`Gestor`

específico para `CU-007`.

La reutilización del actor no implica autorización universal.

### 18.3. Asociación principal

Cuando `CU-007` se represente en un Use Case Diagram deberá existir una asociación entre:

`Gestor`

y:

`Cambiar de titulación`.

**Documentation**

`El Gestor inicia y persigue el objetivo funcional de cambiar el contexto académico de un Alumno hacia un Titulo diferente.`

La asociación:

* representa participación externa;
* no representa autorización;
* no representa cumplimiento académico;
* no representa secuencia;
* no representa dependencia técnica;
* y no implica otra relación UML entre casos de uso.

### 18.4. Alumno en el Use Case Diagram

No deberá incorporarse actualmente:

`Alumno`

como actor secundario universal de `CU-007`.

El Alumno es:

**el sujeto funcional afectado por el cambio**.

Las fuentes actuales no establecen que mantenga necesariamente una interacción externa directa con el Sistema en todos los recorridos del caso.

Deberá mantenerse la distinción:

**Alumno como entidad o sujeto académico afectado**

≠

**Alumno como actor UML participante**.

Por tanto:

**Alumno sujeto funcional afectado = sí.**

**Alumno actor secundario universal de CU-007 = no justificado actualmente.**

Esta decisión deberá revisarse únicamente si una fuente responsable establece posteriormente una interacción externa necesaria del Alumno dentro del objetivo propio del caso.

### 18.5. Usuario en el Use Case Diagram

No deberá añadirse automáticamente:

`Usuario`

como segundo actor del caso.

`Usuario`

representa la identidad de acceso cuando corresponda.

`Gestor`

representa el papel funcional que persigue el objetivo.

La relación entre ambos conceptos deberá seguir las reglas generales del modelo de actores.

No deberá utilizarse `Usuario` para duplicar visualmente la participación ya representada por `Gestor`.

### 18.6. Elementos que no deberán convertirse en actores

No deberán convertirse en actores UML por su sola participación interna:

* `Alumno`;
* `Titulo`;
* `AlumnoActa`;
* `Acta`;
* `Prerrequisito`;
* `Practica`;
* `AlumnoActaPractica`;
* `Resultado`;
* `Documento`;
* `Fecha`;
* `Normativa`;
* `Reconocimiento`;
* `Auditoria`;
* `ObligacionEconomica`;
* Pago;
* `ApunteContable`;
* `ApunteCausante`;
* ni demás conceptos internos del dominio.

Tampoco deberán representarse como actores:

* base de datos;
* repositorio;
* servicio;
* controlador;
* API;
* framework;
* sistema de persistencia;
* clase;
* tabla;
* ni componente técnico interno.

### 18.7. Relaciones UML con otros casos de uso

En el estado actual no deberá establecerse ninguna relación:

* `<<include>>`;
* `<<extend>>`;
* ni generalización

entre `CU-007` y otro caso de uso sin justificación independiente.

Las relaciones funcionales documentadas en §17 no deberán trasladarse mecánicamente a UML.

Antes de introducir una relación deberá comprobarse:

* objetivo del caso relacionado;
* autonomía;
* obligatoriedad;
* condicionalidad;
* reutilización real;
* dirección semántica;
* y valor informativo.

Por tanto:

**relaciones UML obligatorias actuales de CU-007 = ninguna identificada.**

### 18.8. Nivel de abstracción

La representación UML deberá mantenerse en nivel:

**conceptual o de análisis**.

No deberá incorporar:

* modelos Laravel;
* controladores;
* servicios;
* repositorios;
* tablas;
* claves;
* índices;
* endpoints;
* HTTP;
* JSON;
* SQL;
* Android;
* Java;
* Swing;
* DTO;
* API;
* ni otras decisiones de implementación.

### 18.9. Evaluación de necesidad de Use Case Diagram

La posible representación de `CU-007` en un Use Case Diagram deberá evaluarse conforme a:

`CU-000 — Marco General de Casos de Uso`.

La evaluación funcional actual determina:

**no se justifica crear un Use Case Diagram individual exclusivo para CU-007.**

Actualmente, una representación individual mostraría esencialmente:

`Gestor`

→ asociación

→ `Cambiar de titulación`

sin existir relaciones UML obligatorias:

* `<<include>>`;
* `<<extend>>`;
* generalización;
* actores secundarios universales;
* ni un conjunto adicional de casos cuya representación conjunta exija una vista propia.

La ausencia de un UCD individual no impide que:

`CU-007 — Cambiar de titulación`

exista como elemento Use Case UML reutilizable.

Podrá incorporarse posteriormente a:

* UCD general;
* UCD de `CU-03-alumnos-instructores`;
* UCD por actor;
* UCD por proceso;
* UCD por contexto académico;
* o cualquier otra vista

cuando exista valor estructural suficiente.

Por tanto:

**evaluación UCD de CU-007 = realizada.**

**UCD individual exclusivo = no necesario en el estado actual.**

### 18.10. Evaluación futura de Activity Diagram

La existencia de `CU-007` no implica automáticamente la creación de un Activity Diagram.

La necesidad de representar mediante un:

`Activity Diagram`

el comportamiento de cambio de titulación deberá evaluarse independientemente conforme a:

`DA-000 — Marco de diagramas de actividad`.

La complejidad funcional documentada en `CU-007` aporta elementos que deberán considerarse durante dicha evaluación, entre ellos:

* diferenciación entre Títulos;
* condiciones de acceso;
* Prerrequisitos;
* condiciones futuras;
* antecedentes;
* validez;
* aplicabilidad;
* acreditación;
* reconocimiento;
* prácticas;
* Resultados;
* decisiones condicionadas;
* consecuencias económicas;
* creación condicionada de `AlumnoActa`;
* múltiples recorridos alternativos;
* excepciones;
* consolidación;
* situación académica posterior;
* coherencia global;
* y Resultados finales.

Estos elementos hacen de `CU-007` un:

**candidato relevante a evaluación para Activity Diagram**.

Sin embargo:

**necesidad de DA = pendiente de evaluación formal conforme a DA-000.**

**Activity Diagram derivado = todavía no creado ni numerado en este documento.**

No deberá reservarse anticipadamente un identificador DA únicamente por existir `CU-007`.

### 18.11. Evaluación futura de Sequence Diagram

La existencia de `CU-007` tampoco implica automáticamente la creación de un Sequence Diagram.

Su necesidad deberá evaluarse independientemente conforme a:

`DS-000 — Marco de diagramas de secuencia`.

Durante dicha evaluación deberán considerarse especialmente:

* interacción `Gestor`–Sistema;
* autorización condicionada;
* determinación de condiciones;
* acreditación;
* reconocimiento;
* tratamiento de antecedentes;
* gestión documental;
* consecuencias económicas;
* determinación posterior de situación académica;
* trazabilidad;
* orden temporal de las responsabilidades;
* y devolución del Resultado al Gestor.

La evaluación formal realizada conforme a:

`DS-000 — Marco de diagramas de secuencia`

determina que la representación temporal de las interacciones aporta valor documental suficiente para este caso.

Por tanto:

**necesidad de DS = justificada.**

**Sequence Diagram derivado previsto = `DS-007 — Cambiar de titulación`.**

**nivel = funcional o conceptual.**

La coincidencia parcial entre los identificadores `CU-007` y `DS-007` no implica correspondencia normativa entre familias; `DS-007` corresponde al siguiente identificador disponible de la familia `DS`.

El Sequence Diagram todavía no ha sido creado y deberá elaborarse después de `DA-006`, manteniendo una perspectiva temporal complementaria y evitando transformar mecánicamente cada actividad o decisión del Activity Diagram en mensajes o Combined Fragments.

### 18.12. Correspondencia futura entre representaciones

Si posteriormente se justifican diagramas DA o DS relacionados con `CU-007`, deberán conservar correspondencia suficiente con este caso de uso.

Dicha correspondencia deberá preservar especialmente:

* mismo objetivo funcional;
* actor `Gestor`;
* Alumno como sujeto afectado;
* cambio hacia un Titulo diferente;
* conservación del contexto anterior;
* condiciones propias del nuevo Titulo;
* tratamiento individual de antecedentes;
* reconocimiento únicamente cuando corresponda;
* acreditación condicionada;
* Fechas funcionales;
* Normativa;
* consecuencias económicas diferenciadas;
* consolidación del cambio;
* coherencia global;
* trazabilidad;
* `Cambio de titulación realizado`;
* `Cambio de titulación no realizado`;
* y conocimiento ordinario del Resultado por el `Gestor`.

No deberá aplicarse una correspondencia mecánica:

`paso de CU = Action de DA = mensaje de DS`.

Cada representación deberá utilizar los mecanismos propios de su tipo UML.

### 18.13. Conceptos del dominio en diagramas posteriores

La existencia en `CU-007` de conceptos como:

* `Alumno`;
* `Titulo`;
* `AlumnoActa`;
* `Acta`;
* `Prerrequisito`;
* `Documento`;
* `Fecha`;
* `Reconocimiento`;
* `Practica`;
* `Resultado`;
* `Normativa`;
* `Auditoria`;
* Pago;
* u `ObligacionEconomica`

no obliga a convertir cada uno posteriormente en:

* actor;
* lifeline;
* Action;
* clase técnica;
* servicio;
* repositorio;
* componente;
* ni tabla.

Cada aparición deberá justificarse conforme al propósito del diagrama.

### 18.14. Denominación canónica

La denominación deberá mantenerse como:

`Cambiar de titulación`.

El elemento UML deberá utilizar exactamente:

**Name**

`Cambiar de titulación`

La documentación podrá utilizar la expresión:

`cambio de titulación`

cuando se refiera al hecho funcional.

No deberá sustituirse por denominaciones que alteren su significado, como:

* `Trasladar a otra titulación`;
* `Cambiar de Acta`;
* `Incorporar a otro Titulo`;
* `Modificar Titulo del Alumno`;
* o expresiones equivalentes que puedan confundirse con otros objetivos.

---

## 19. Criterios de aceptación

### 19.1. Identificación funcional

El caso deberá permitir identificar suficientemente:

* Alumno;
* nuevo Titulo;
* contexto académico anterior;
* Titulo anterior cuando resulte necesario;
* y `Gestor` que persigue el objetivo funcional.

### 19.2. Títulos diferentes

Para considerar realizado el cambio deberá existir un nuevo:

`Titulo`

diferente del contexto de titulación anterior.

Si el Titulo permanece siendo el mismo, la actuación no deberá considerarse:

`Cambio de titulación realizado`.

### 19.3. Diferenciación frente a traslado

Una actuación entre Actas correspondientes al mismo Titulo deberá mantenerse diferenciada de `CU-007`.

Cuando corresponda funcionalmente a un traslado deberá utilizarse el objetivo responsable.

### 19.4. Diferenciación frente a incorporación ordinaria

Una incorporación ordinaria sin verdadero cambio desde un contexto de titulación anterior no deberá representarse artificialmente como cambio de titulación.

### 19.5. Conservación de la identidad del Alumno

El cambio deberá mantener la misma identidad académica:

`Alumno`.

No deberá crearse un Alumno nuevo para representar el nuevo contexto.

### 19.6. Conservación del contexto anterior

La trayectoria anterior deberá permanecer conservada.

El cambio no deberá:

* eliminarla;
* sustituirla;
* modificarla retroactivamente;
* ni reinterpretarla artificialmente.

### 19.7. Condiciones propias del nuevo Titulo

El caso deberá determinar las condiciones aplicables al nuevo Titulo.

No deberá utilizar automáticamente las condiciones del Titulo anterior.

### 19.8. Diferenciación entre acceso y obtención

Deberán mantenerse diferenciadas:

* condiciones necesarias para efectuar el cambio;
* y condiciones cuya satisfacción corresponde posteriormente a la obtención del nuevo Titulo.

Una condición futura no deberá bloquear indebidamente el cambio cuando no constituya requisito de acceso.

### 19.9. Cumplimiento individual

Toda condición necesaria deberá comprobarse respecto del:

`Alumno`

concreto.

La definición general de una condición no deberá interpretarse automáticamente como cumplimiento.

### 19.10. Prerrequisitos

Cuando existan Prerrequisitos exigibles deberán comprobarse individualmente.

Cuando posean condición temporal deberá comprobarse el momento real de cumplimiento.

### 19.11. Evidencia

Cuando una condición requiera acreditación deberá existir evidencia suficiente.

La información meramente declarada no deberá sustituir evidencia formal cuando esta resulte necesaria.

### 19.12. Titulaciones previas

Cuando una titulación previa resulte necesaria para acceso o Prerrequisito deberá encontrarse válidamente acreditada.

### 19.13. Normativa

Cuando una condición dependa de Normativa deberá poder:

* identificarse la disposición aplicable;
* comprobarse vigencia;
* comprobarse ámbito;
* considerar la Fecha funcional;
* y conservarse la referencia necesaria.

### 19.14. No retroactividad normativa

Los cambios posteriores de Normativa no deberán modificar automáticamente el significado histórico de un cambio ya producido.

### 19.15. Identificación de antecedentes

El caso deberá poder identificar antecedentes académicos potencialmente relevantes.

La identificación no deberá implicar su utilización automática.

### 19.16. Validez de antecedentes

Todo antecedente que pretenda producir efectos en el nuevo contexto deberá continuar siendo válido conforme a las reglas aplicables.

### 19.17. Aplicabilidad de antecedentes

Un antecedente válido únicamente deberá utilizarse respecto de una condición concreta cuando resulte aplicable.

Validez y aplicabilidad deberán mantenerse diferenciadas.

### 19.18. Reconocimiento

Cuando un antecedente necesite reconocimiento no deberá producir efectos antes de disponer del reconocimiento correspondiente.

`CU-007` no deberá generar reconocimientos implícitos.

### 19.19. Procedencia del reconocimiento

Cuando un reconocimiento sea utilizado deberá poder determinarse el antecedente del que procede cuando dicha trazabilidad resulte necesaria.

### 19.20. Finalidad del reconocimiento

Un reconocimiento válido para una condición no deberá extenderse automáticamente a otras.

### 19.21. Información declarada y acreditada

Deberán mantenerse diferenciadas:

**información académica declarada**

y:

**información académica acreditada**.

### 19.22. Prácticas anteriores

Una Practica histórica no deberá convertirse artificialmente en una nueva realización en el nuevo Titulo.

Cuando produzca efectos deberán conservarse:

* realización original;
* validez;
* aplicabilidad;
* reconocimiento cuando corresponda;
* y procedencia.

### 19.23. Resultados anteriores

Un Resultado histórico no deberá modificarse para hacerlo coincidir con el nuevo contexto.

Su posible utilización deberá depender de las reglas aplicables.

### 19.24. Requisitos anteriormente satisfechos

Un requisito satisfecho en el contexto anterior no deberá considerarse automáticamente satisfecho para el nuevo Titulo.

Deberá tratarse como antecedente.

### 19.25. Documentos

Todo Documento utilizado deberá satisfacer las condiciones de:

* correspondencia;
* validez;
* vigencia;
* finalidad;
* aplicabilidad;
* y suficiencia

que resulten necesarias.

### 19.26. Fechas funcionales

Las Fechas deberán conservar su significado propio.

La Fecha del cambio no deberá sustituir Fechas históricas de:

* antecedentes;
* prácticas;
* Resultados;
* acreditaciones;
* reconocimientos;
* ni demás hechos.

### 19.27. Marcas temporales técnicas

Las marcas temporales técnicas no deberán sustituir automáticamente:

`Fecha`.

### 19.28. Nueva participación

Cuando el nuevo contexto implique participación en una Acta deberá existir un:

`AlumnoActa`

propio para dicha participación.

No deberá modificarse un `AlumnoActa` histórico para representar el nuevo contexto.

### 19.29. Ausencia legítima de nuevo AlumnoActa

Cuando el cambio pueda existir antes de una participación concreta en una Acta, no deberá crearse artificialmente un `AlumnoActa` únicamente para completar la representación.

### 19.30. Independencia de participaciones

Las distintas participaciones académicas deberán conservar identidad funcional propia.

Una nueva participación no deberá sustituir ni modificar automáticamente una anterior.

### 19.31. Consecuencias económicas

Cuando el cambio produzca consecuencias económicas deberán conservarse mediante los conceptos funcionales responsables.

Los hechos económicos históricos no deberán modificarse retroactivamente.

### 19.32. Ausencia de consecuencias económicas

Cuando no existan consecuencias económicas no deberán generarse artificialmente:

* `ObligacionEconomica`;
* Pagos;
* compensaciones;
* devoluciones;
* ajustes;
* `ApunteContable`;
* ni otros hechos económicos.

### 19.33. Situación académica anterior

La situación académica del contexto anterior deberá permanecer conservada.

### 19.34. Situación académica posterior

Cuando exista un nuevo `AlumnoActa`, su situación académica deberá determinarse según su propio contexto.

No deberá copiarse automáticamente la situación anterior.

### 19.35. Consolidación del cambio

El caso solo deberá considerar realizado el cambio cuando se hayan satisfecho las condiciones necesarias para efectuarlo.

Las actuaciones preparatorias no deberán equivaler por sí mismas a consolidación.

### 19.36. Condiciones posteriores pendientes

La existencia de condiciones de obtención todavía pendientes será compatible con un cambio realizado cuando dichas condiciones no sean exigibles para acceder al nuevo Titulo.

Deberán permanecer correctamente representadas como pendientes.

### 19.37. Coherencia global

Antes de considerar concluido satisfactoriamente el caso deberá existir coherencia suficiente entre:

* Alumno;
* contexto anterior;
* nuevo Titulo;
* condiciones;
* Prerrequisitos;
* antecedentes;
* reconocimientos;
* acreditaciones;
* Documentos;
* Fechas;
* Normativa;
* nueva participación cuando exista;
* consecuencias económicas;
* y situación académica posterior cuando corresponda.

### 19.38. Histórico funcional

Deberá poder reconstruirse suficientemente:

* qué Alumno realizó el cambio;
* cuál era su contexto académico anterior;
* cuál era el Titulo anterior cuando resulte necesario para interpretar y reconstruir el cambio;
* cuál fue el nuevo Titulo;
* qué condiciones se comprobaron;
* qué Prerrequisitos resultaban exigibles;
* qué antecedentes fueron considerados;
* cuáles fueron utilizados;
* qué acreditaciones intervinieron;
* qué reconocimientos se utilizaron;
* qué Fechas fueron relevantes;
* qué Normativa resultaba aplicable;
* qué nuevo contexto se constituyó;
* y qué consecuencias se produjeron.

### 19.39. Independencia de Auditoria

La reconstrucción del cambio no deberá depender exclusivamente de:

`Auditoria`.

### 19.40. Cambios sucesivos de titulación

Cuando un Alumno realice legítimamente varios cambios de titulación:

* cada cambio deberá conservar su propio significado;
* cada contexto anterior deberá permanecer histórico;
* cada nuevo contexto deberá poder identificarse;
* y un cambio posterior no deberá eliminar ni sustituir el significado de uno anterior.

La trayectoria completa deberá poder reconstruirse.

### 19.41. Cambios posteriores de condiciones

Los cambios posteriores en:

* Titulo;
* condiciones;
* Prerrequisitos;
* Normativa;
* Configuracion;
* reconocimientos;
* Documentos;
* condiciones económicas;
* u otros elementos

no deberán modificar automáticamente el significado histórico del cambio ya producido.

### 19.42. Resultado satisfactorio

Cuando se satisfagan las condiciones necesarias y el cambio se consolide correctamente deberá determinarse:

`Cambio de titulación realizado`.

### 19.43. Resultado no satisfactorio

Cuando no pueda consolidarse válidamente el cambio deberá determinarse:

`Cambio de titulación no realizado`.

No deberán producirse consecuencias que dependan exclusivamente de una efectividad inexistente.

### 19.44. Únicamente dos Resultados finales

Dentro del alcance actual de `CU-007` los únicos Resultados finales son:

* `Cambio de titulación realizado`;
* `Cambio de titulación no realizado`.

No se establece:

`Cambio de titulación indeterminado`

como tercer Resultado.

Las actuaciones intermedias pendientes de comprobación no constituyen un Resultado final.

### 19.45. Resultado observable para el Gestor

Al finalizar la interacción, el:

`Gestor`

deberá poder conocer suficientemente cuál de los dos Resultados funcionales se ha alcanzado.

La determinación interna del Resultado y su conocimiento por el actor deberán mantenerse conceptualmente diferenciados.

### 19.46. Comunicación ordinaria del Resultado

El conocimiento del Resultado por el Gestor forma parte de la interacción ordinaria del caso.

No deberá interpretarse automáticamente como:

* `Notificacion`;
* correo;
* SMS;
* comunicación externa independiente;
* ni ejecución de un caso de comunicación.

### 19.47. Alumno como sujeto funcional

La aceptación del caso no deberá depender de representar al:

`Alumno`

como actor secundario universal mientras no exista una interacción externa necesaria establecida por una fuente responsable.

### 19.48. Autorización efectiva

Cuando el cambio constituya una actuación protegida deberá comprobarse la autorización efectiva del actor.

Una autorización positiva no deberá convertir en académicamente válido un cambio que incumpla las condiciones necesarias.

### 19.49. Diferenciación Estado–Resultado

Cuando existan conceptos de:

`Estado`

relacionados con hechos internos del dominio, deberán mantenerse diferenciados del:

`Resultado`

de `CU-007`.

Los valores de Estado no deberán inferirse únicamente de las fases narrativas del caso de uso.

### 19.50. Ausencia de decisiones técnicas

La aceptación funcional de `CU-007` no deberá depender de:

* framework;
* lenguaje;
* base de datos;
* tabla;
* clave;
* protocolo;
* endpoint;
* servicio;
* repositorio;
* interfaz gráfica;
* dispositivo;
* Laravel;
* Android;
* Java;
* Swing;
* ni mecanismo técnico concreto.

---

## 20. Cuestiones abiertas y estado funcional

### 20.1. Estado actual del documento

`CU-007 — Cambiar de titulación`

se encuentra actualmente en:

**Versión 0.1 — En revisión.**

La estructura funcional de las secciones:

* §1 a §20

ha sido desarrollada y ha superado la revisión completa previa al paso desde:

`En elaboración`

a:

`En revisión`.

Dicha revisión ha incluido:

* cabecera;
* propósito;
* identificación funcional;
* alcance;
* actores;
* disparador;
* precondiciones;
* flujo principal;
* flujos alternativos;
* excepciones;
* postcondiciones;
* reglas de negocio;
* requisitos funcionales;
* procesos relacionados;
* Auditoria;
* comunicaciones;
* conceptos del dominio;
* relaciones con otros casos de uso;
* consideraciones UML;
* criterios de aceptación;
* cuestiones abiertas;
* terminología;
* referencias;
* enlaces;
* coherencia interna;
* correspondencia con `PRC-009`;
* correspondencia con `RF-000`;
* correspondencia con `DOM-002`;
* coherencia con `DOM-001`;
* coherencia con `DOM-003`;
* y ausencia de decisiones técnicas impropias del nivel documental.

Durante dicha revisión se han corregido las incoherencias y residuos identificados.

El estado:

**En revisión**

no equivale todavía a:

**Consolidado**.

Antes de alcanzar:

`Versión 1.0 — Consolidado`

deberán completarse las comprobaciones y actividades previstas por:

`CU-000 — Marco General de Casos de Uso`

y los demás documentos normativos responsables.

### 20.2. Decisiones funcionales vigentes

La definición revisada establece las siguientes decisiones funcionales:

1. el caso se denomina `CU-007 — Cambiar de titulación`;
2. pertenece a `CU-03-alumnos-instructores`;
3. el actor principal es `Gestor`;
4. el Alumno constituye el sujeto funcional afectado;
5. el Alumno no se considera actualmente actor secundario universal;
6. el proceso principal es `PRC-009 — Gestionar un cambio de titulación`;
7. el requisito funcional nuclear principal es `RF-ALU-003 — Gestionar un cambio de titulación`;
8. las reglas nucleares principales incluyen `RN-ALU-006`, `RN-ALU-007` y `RN-TIT-002`;
9. el nuevo Titulo deberá ser diferente del correspondiente al contexto de titulación anterior, sin que resulte necesario identificar individualmente dicho Titulo anterior cuando esa identificación no sea necesaria para determinar, ejecutar o reconstruir correctamente el cambio;
10. cambio de titulación y traslado entre Actas del mismo Titulo son objetivos diferentes;
11. cambio de titulación e incorporación ordinaria son objetivos diferentes;
12. las condiciones propias del nuevo Titulo deberán comprobarse expresamente;
13. las condiciones de acceso deberán mantenerse diferenciadas de las condiciones de obtención posteriores;
14. el cumplimiento deberá determinarse individualmente para el Alumno;
15. los Prerrequisitos deberán comprobarse conforme a su exigibilidad temporal;
16. la trayectoria académica anterior deberá conservarse íntegramente;
17. los antecedentes no deberán heredarse automáticamente;
18. validez y aplicabilidad de antecedentes deberán comprobarse separadamente;
19. el reconocimiento deberá utilizarse únicamente cuando resulte necesario;
20. la información declarada no equivale a acreditación;
21. las prácticas históricas no equivalen a nuevas realizaciones;
22. los Resultados históricos no deberán modificarse;
23. cuando exista una nueva participación deberá utilizarse un `AlumnoActa` propio;
24. no deberá crearse artificialmente un `AlumnoActa` si todavía no existe participación real que lo justifique;
25. la situación académica posterior deberá determinarse dentro de su propio contexto;
26. las consecuencias económicas deberán mantenerse diferenciadas;
27. `Fecha` deberá representar los hechos temporales funcionales;
28. las marcas temporales técnicas no sustituyen a las Fechas funcionales;
29. `Auditoria` no sustituye el histórico funcional;
30. la consolidación del cambio deberá mantenerse diferenciada de actuaciones preparatorias;
31. únicamente existen actualmente los Resultados finales `Cambio de titulación realizado` y `Cambio de titulación no realizado`;
32. no se establece `Cambio de titulación indeterminado` como tercer Resultado;
33. el conocimiento del Resultado por el `Gestor` constituye interacción ordinaria actor–Sistema;
34. no existe actualmente una `Notificacion` independiente obligatoria universal;
35. y no se identifican actualmente relaciones UML obligatorias `<<include>>`, `<<extend>>` ni generalización.

Estas decisiones han superado la revisión completa previa al estado:

`En revisión`.

Deberán mantenerse sometidas a las comprobaciones posteriores previstas antes de la consolidación definitiva.

### 20.3. Relaciones UML

La posible relación de `CU-007` con otros casos de uso ha sido evaluada durante la elaboración y revisada antes del paso a:

`En revisión`.

No se identifica actualmente ninguna relación obligatoria:

* `<<include>>`;
* `<<extend>>`;
* ni generalización.

Las relaciones actualmente identificadas son principalmente:

* funcionales;
* documentales;
* de frontera;
* de utilización de Resultados;
* condicionadas;
* o de consecuencia.

Por tanto:

**evaluación funcional de relaciones UML = realizada.**

**relaciones UML obligatorias identificadas = ninguna.**

**revisión definitiva previa a consolidación = realizada satisfactoriamente.**

### 20.4. Actor Alumno

No se considera actualmente justificado utilizar:

`Alumno`

como actor secundario universal.

La decisión deberá cambiar únicamente si durante la revisión o mediante una fuente responsable se demuestra que el Alumno mantiene una interacción externa necesaria con el Sistema dentro del objetivo propio de:

`CU-007`.

La condición de sujeto afectado no será suficiente.

### 20.5. Comunicación externa

No se identifica actualmente una comunicación externa obligatoria universal como parte del cambio de titulación.

Si posteriormente una fuente responsable establece dicha obligación deberán revisarse:

* finalidad;
* destinatario;
* momento;
* proceso responsable;
* posible actor secundario;
* relación con el Resultado;
* y eventual relación UML con otro caso de uso.

Hasta entonces no deberá anticiparse una `Notificacion` obligatoria.

### 20.6. Use Case Diagram

La evaluación inicial de la necesidad de un Use Case Diagram exclusivo determina:

**UCD individual exclusivo para CU-007 = no necesario actualmente.**

El caso deberá existir como elemento:

`Use Case`

reutilizable en Visual Paradigm 17.

Podrá aparecer posteriormente en vistas más amplias cuando exista valor documental suficiente.

Esta decisión ha sido reevaluada durante la revisión formal previa a consolidación y se mantiene: no se justifica actualmente un UCD individual exclusivo para `CU-007`.

### 20.7. Activity Diagram

La necesidad de un Activity Diagram específico ha sido evaluada formalmente conforme a:

`DA-000 — Marco de diagramas de actividad`.

La representación gráfica aporta valor documental suficiente porque `CU-007` presenta una combinación significativa de:

* decisiones funcionales;
* numerosos recorridos alternativos;
* convergencias entre recorridos;
* tratamiento de excepciones;
* comprobaciones sucesivas de condiciones y Prerrequisitos;
* tratamiento iterativo de antecedentes;
* diferenciación entre validez, aplicabilidad, acreditación y reconocimiento;
* actuaciones preparatorias anteriores a la consolidación;
* consecuencias académicas y económicas condicionadas;
* comprobación de coherencia global;
* conservación de trazabilidad e histórico funcional;
* y determinación de Resultados finales.

Estos elementos coinciden directamente con los supuestos en los que `DA-000` considera especialmente útil un Activity Diagram, en particular cuando existen decisiones, recorridos alternativos, convergencias, excepciones y estados intermedios cuya comprensión depende del recorrido.

La complejidad del caso hace que la representación mediante flujo aporte claridad adicional respecto de la especificación exclusivamente textual, sin convertir el diagrama en una nueva fuente funcional.

El nivel adecuado será:

**Funcional o conceptual.**

No deberán incorporarse decisiones técnicas ni de implementación.

La fuente funcional principal será:

`CU-007 — Cambiar de titulación`.

`PRC-009 — Gestionar un cambio de titulación`, los RF, RN y documentos de dominio relacionados actuarán como fuentes responsables complementarias conforme a `DA-000`.

Por tanto:

**evaluación formal conforme a DA-000 = realizada.**

**Activity Diagram = justificado.**

**nivel = funcional o conceptual.**

**siguiente identificador disponible en la familia DA = DA-006.**

**documento previsto = DA-006 — Cambiar de titulación.**

**Activity Diagram creado = sí.**

**DA-006 — Cambiar de titulación = Versión 1.0 — Consolidado.**

La construcción, revisión formal, revisión visual, contraste XMI y revisión global de `DA-006` han sido completados satisfactoriamente. La revisión transversal final de dicho diagrama no ha identificado ninguna corrección funcional que deba propagarse hacia `CU-007`.

### 20.8. Sequence Diagram

La necesidad de un Sequence Diagram específico fue evaluada formalmente conforme a:

`DS-000 — Marco de diagramas de secuencia`.

La representación temporal se consideró justificada por la existencia de:

* colaboración entre varias responsabilidades funcionales;
* orden de interacción significativo;
* alternativas y terminaciones relevantes;
* repetición en la evaluación de antecedentes;
* necesidad de delimitar la responsabilidad coordinadora y las responsabilidades especializadas;
* interacciones condicionadas de autorización, acreditación y reconocimiento;
* tratamientos documental, económico y académico condicionados;
* conservación de trazabilidad e histórico funcional;
* y devolución final del Resultado al `Gestor`.

El Sequence Diagram se ha construido manteniendo una perspectiva complementaria respecto de `DA-006`: no transforma mecánicamente cada Action en mensaje ni cada Decision Node en Combined Fragment.

El nivel adoptado es:

**Funcional o conceptual.**

La fuente funcional principal permanece:

`CU-007 — Cambiar de titulación`.

`DA-006 — Cambiar de titulación` actúa como fuente gráfica complementaria de flujo y orden funcional, mientras que `PRC-009`, los RF, RN y documentos de dominio relacionados conservan sus respectivas responsabilidades documentales.

El documento resultante es:

`DS-007 — Cambiar de titulación`.

Su construcción y revisión han quedado completadas con:

* 9 lifelines funcionales;
* 20 Combined Fragments;
* 26 Interaction Operands;
* 26 guardas;
* 47 mensajes materiales;
* activaciones conceptuales;
* Note UML funcional;
* checkpoints XMI satisfactorios;
* revisión formal de 160/160 criterios;
* revisión global documental, funcional, UML y material;
* y contraste transversal con `NOM-*`, `ARQ-000`, `DOM-*`, RN, RF, `PRC-009`, `CU-007`, `DA-006` y `DS-000`.

Durante la revisión se detectó una incidencia estructural en el anidamiento de `Autorización insuficiente`; fue corregida en Visual Paradigm 17 y revalidada mediante XMI antes del cierre formal. No produjo corrección funcional del caso de uso.

Por tanto:

**evaluación formal conforme a DS-000 = realizada.**

**Sequence Diagram = justificado, construido y revisado.**

**documento = DS-007 — Cambiar de titulación.**

**revisión formal DS-007 = 160/160 criterios satisfechos.**

**corrección funcional que deba propagarse desde DS-007 hacia CU-007 = ninguna identificada.**

### 20.9. Propagación transversal

La propagación transversal de la unidad funcional:

`CU-007 ↔ DA-006 ↔ DS-007`

ha sido revisada después de completar la construcción y revisión de ambos diagramas derivados.

`DA-006 — Cambiar de titulación` se encuentra en:

**Versión 1.0 — Consolidado.**

Su revisión global y transversal confirmó que no existe corrección funcional pendiente hacia `CU-007`.

`DS-007 — Cambiar de titulación` ha completado construcción material, checkpoints XMI, revisión formal 160/160 y revisión global y transversal. Su contraste confirma que:

* `CU-007` continúa siendo la fuente funcional principal del objetivo;
* `PRC-009` continúa siendo el proceso principal relacionado;
* `Gestor` permanece como actor funcional que inicia la interacción y recibe el Resultado;
* el Alumno permanece como sujeto funcional afectado y no como actor secundario universal;
* el cambio sigue exigiendo un Titulo diferente del contexto anterior;
* condiciones de acceso, condiciones posteriores, Prerrequisitos y Normativa permanecen diferenciados;
* validez, aplicabilidad, acreditación y reconocimiento de antecedentes permanecen diferenciados;
* el contexto académico anterior se conserva sin reescritura retroactiva;
* `AlumnoActa` nuevo solo corresponde cuando existe participación real en una Acta del nuevo Titulo;
* Fechas funcionales, documentación y consecuencias económicas mantienen su significado propio;
* la consolidación precede a la situación académica posterior cuando esta corresponde;
* coherencia global y trazabilidad preceden al Resultado final;
* los únicos Resultados finales siguen siendo `Cambio de titulación realizado` y `Cambio de titulación no realizado`;
* no existe Resultado indeterminado;
* y ningún diagrama ha introducido una regla funcional nueva ajena a las fuentes responsables.

La correspondencia entre CU, DA y DS es semántica y complementaria; no se aplica una equivalencia mecánica entre paso textual, Action UML y mensaje de secuencia.

Por tanto:

**DA-006 → CU-007 = propagación revisada y sin corrección funcional pendiente.**

**DS-007 → CU-007 = propagación revisada y sin corrección funcional pendiente.**

**CU-007 ↔ DA-006 ↔ DS-007 = unidad funcional revisada y sin contradicción funcional conocida.**

**propagación transversal de los diagramas derivados = cerrada.**

### 20.10. Implementación fuera de alcance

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

La definición funcional deberá permanecer independiente de las tecnologías utilizadas posteriormente.

### 20.11. Revisión previa al estado En revisión

La transición:

`En elaboración`

→ `En revisión`

ha sido realizada después de revisar de forma completa la primera versión de:

`CU-007 — Cambiar de titulación`.

La revisión ha comprobado:

* cabecera;
* propósito;
* identificación funcional;
* alcance;
* actores;
* disparador;
* precondiciones;
* flujo principal;
* flujos alternativos;
* excepciones;
* postcondiciones;
* reglas de negocio;
* requisitos funcionales;
* procesos relacionados;
* Auditoria;
* comunicaciones;
* conceptos del dominio;
* relaciones con otros casos de uso;
* consideraciones UML;
* criterios de aceptación;
* cuestiones abiertas;
* terminología;
* referencias;
* enlaces;
* coherencia interna;
* ausencia de contradicciones;
* correspondencia con `PRC-009`;
* correspondencia con `RF-000`;
* correspondencia con `DOM-002`;
* coherencia con `DOM-001`;
* coherencia con `DOM-003`;
* y ausencia de decisiones técnicas impropias del nivel documental.

Durante dicha revisión se han normalizado especialmente:

* la identificación del Titulo anterior únicamente cuando resulte necesaria;
* la consideración del Alumno como sujeto funcional afectado y no como actor secundario universal;
* la conservación del histórico funcional;
* la separación entre actuaciones preparatorias y consolidación;
* la terminación coherente de recorridos que pertenecen a otro objetivo funcional;
* y la independencia del histórico respecto de `Auditoria`.

Por tanto:

**revisión previa al estado En revisión = realizada satisfactoriamente.**

**cuestiones bloqueantes para el paso a En revisión = ninguna identificada.**

### 20.12. Comprobaciones finales previas a consolidación

El paso:

`En revisión`

→ `Versión 1.0 — Consolidado`

se ha evaluado aplicando conjuntamente las comprobaciones previstas por `CU-000` y la documentación normativa, funcional, de dominio y de diseño vigente.

Se encuentran completadas satisfactoriamente:

* evaluación independiente y consolidación de `DA-006`;
* construcción, revisión y consolidación de `DS-007`;
* revisión de los diagramas derivados;
* contraste documental y funcional entre `CU-007`, `DA-006` y `DS-007`;
* propagación transversal de ambos diagramas hacia el caso de uso;
* aplicación completa de los 48 criterios de calidad de `CU-000`;
* revisión normativa final conforme a `NOM-001`, `NOM-002` y `ARQ-000`;
* contraste final con `DOM-000`, `DOM-001`, `DOM-002` y `DOM-003`;
* contraste final con las RN y RF vigentes relacionadas;
* contraste final con `PRC-009` y los procesos especializados relacionados;
* evaluación definitiva de las relaciones con otros casos de uso;
* reevaluación definitiva de la necesidad de UCD individual exclusivo;
* revisión de residuos y referencias de estado desactualizadas;
* comprobación de la independencia respecto de implementación;
* comprobación de versión, estado e índice general;
* revisión global final del documento;
* y confirmación de ausencia de cuestiones abiertas bloqueantes.

Por tanto:

**revisión formal CU-000 = 48/48 criterios satisfechos.**

**revisión normativa final = satisfactoria.**

**contraste final DOM / RN / RF / PRC = satisfactorio.**

**relaciones UML obligatorias = ninguna identificada.**

**UCD individual exclusivo = no necesario actualmente.**

**revisión de residuos = completada.**

**cuestiones bloqueantes = ninguna conocida.**

**CU-007 = preparado para Versión 1.0 — Consolidado.**

### 20.13. Estado funcional consolidado

La definición funcional revisada puede resumirse mediante:

`Gestor`

→ solicita cambiar el contexto académico de un Alumno

→ se identifica el contexto académico anterior

→ se determina el Titulo anterior cuando resulte necesario

→ se identifica un nuevo Titulo

→ se comprueba que el nuevo Titulo es diferente del correspondiente al contexto de titulación anterior

→ se determina que la actuación corresponde realmente a cambio de titulación

→ se identifican las condiciones del nuevo Titulo

→ se diferencian condiciones de acceso y condiciones posteriores

→ se comprueban Prerrequisitos y Normativa

→ se identifican antecedentes académicos

→ se comprueban individualmente validez y aplicabilidad

→ se obtiene acreditación cuando sea necesaria

→ se utiliza reconocimiento cuando corresponda

→ se conservan prácticas, Resultados y requisitos históricos

→ se determina el nuevo contexto de participación cuando corresponda

→ se conserva íntegramente el contexto anterior

→ se determinan Fechas funcionales

→ se comprueba evidencia y documentación

→ se determinan consecuencias económicas cuando existan

→ se comprueba que se reúnen las condiciones necesarias

→ se consolida el cambio

→ se determina posteriormente la situación académica del nuevo contexto cuando corresponda

→ se comprueba la coherencia global

→ se conserva la trazabilidad e histórico funcional

→ se determina el Resultado

→ y el `Gestor` conoce dicho Resultado.

Los únicos Resultados finales previstos son:

* `Cambio de titulación realizado`;
* `Cambio de titulación no realizado`.

No se establece:

`Cambio de titulación indeterminado`.

El Resultado funcional perseguido puede resumirse como:

**un cambio válido, individual, contextualizado y trazable mediante el que el mismo Alumno pasa a un Titulo diferente después de comprobar las condiciones exigibles del nuevo contexto, conservando íntegramente su trayectoria anterior y utilizando antecedentes previos únicamente cuando resulten válidos, aplicables, acreditados y reconocidos cuando corresponda.**

Por tanto:

**estructura funcional de CU-007 = revisada y consolidada.**

**estado vigente = Versión 1.0 — Consolidado.**

**DA-006 — Cambiar de titulación = Versión 1.0 — Consolidado.**

**propagación DA-006 → CU-007 = revisada y sin corrección funcional pendiente.**

**DS-007 — Cambiar de titulación = Versión 1.0 — Consolidado.**

**propagación DS-007 → CU-007 = revisada y sin corrección funcional pendiente.**

**unidad CU-007 ↔ DA-006 ↔ DS-007 = revisada, consolidada y sin contradicción funcional conocida.**

### 20.14. Revisión formal conforme a CU-000

Se ha aplicado al caso la lista completa de 48 criterios de calidad establecida en `CU-000 — Marco General de Casos de Uso`.

La revisión se ha realizado contrastando el contenido vigente de `CU-007` con su objetivo, actor, alcance, flujos, Resultados, RN, RF, procesos, dominio, relaciones UML, representación en Visual Paradigm 17 y los diagramas derivados ya consolidados `DA-006` y `DS-007`.

#### 20.14.1. Criterios 1–24

1. objetivo funcional reconocible = **satisfecho**;
2. actor externo justificable = **satisfecho**;
3. actor principal correctamente identificado = **satisfecho**;
4. actores secundarios solo con participación externa real = **satisfecho**;
5. actores no confundidos con clases, servicios, componentes o permisos = **satisfecho**;
6. `Usuario`, funciones del dominio, Roles y Permisos diferenciados = **satisfecho**;
7. ausencia de duplicados funcionales con otra denominación = **satisfecho**;
8. granularidad sin convertir pasos triviales en casos independientes = **satisfecho**;
9. granularidad sin agrupar objetivos independientes en un macrocaso = **satisfecho**;
10. alcance suficientemente delimitado = **satisfecho**;
11. disparador coherente con el comienzo del comportamiento = **satisfecho**;
12. precondiciones diferenciadas de pasos del flujo = **satisfecho**;
13. flujo principal representativo del recorrido ordinario = **satisfecho**;
14. flujos alternativos funcionalmente válidos = **satisfecho**;
15. excepciones diferenciadas de alternativas = **satisfecho**;
16. postcondiciones coherentes con los Resultados = **satisfecho**;
17. Resultados comprensibles a partir de los recorridos = **satisfecho**;
18. reglas de negocio referenciadas desde su fuente responsable = **satisfecho**;
19. requisitos relacionados clasificados conforme a su relación real = **satisfecho**;
20. procesos relacionados no confundidos con el propio caso = **satisfecho**;
21. conceptos del dominio conservan significado canónico = **satisfecho**;
22. `Auditoria` no actúa como actor ni sustituye al histórico = **satisfecho**;
23. comunicaciones documentadas conforme a su relevancia real = **satisfecho**;
24. trazabilidad suficiente para comprender la existencia del caso = **satisfecho**.

Resultado del bloque:

**criterios 1–24 = 24/24 satisfechos.**

#### 20.14.2. Criterios 25–48

25. trazabilidad sin duplicar íntegramente otras fuentes = **satisfecho**;
26. relaciones funcionales diferenciadas de relaciones UML = **satisfecho**;
27. `<<include>>` únicamente con justificación funcional suficiente = **satisfecho**; actualmente no se identifica ninguno obligatorio;
28. `<<extend>>` únicamente con justificación funcional suficiente = **satisfecho**; actualmente no se identifica ninguno obligatorio;
29. secuencia temporal no convertida automáticamente en relación UML = **satisfecho**;
30. ausencia de relaciones añadidas solo para conectar visualmente = **satisfecho**;
31. independencia respecto de frameworks, base de datos, endpoints, controladores y clases técnicas = **satisfecho**;
32. documentación anterior utilizada únicamente como apoyo y contraste = **satisfecho**;
33. ausencia de incorporación automática de identificadores, actores, relaciones o comportamientos históricos = **satisfecho**;
34. comprensión autónoma del caso activo = **satisfecho**;
35. necesidad de Use Case Diagram evaluada = **satisfecho**; se mantiene `UCD individual exclusivo = no necesario actualmente`;
36. necesidad de Activity Diagram evaluada conforme a `DA-000` = **satisfecho**; `DA-006` se encuentra consolidado;
37. necesidad de Sequence Diagram evaluada conforme a `DS-000` = **satisfecho**; `DS-007` se encuentra consolidado;
38. principio de no obligatoriedad de DA/DS respetado = **satisfecho**; ambos se crearon por valor documental justificado y no por correspondencia 1:1;
39. ausencia de transformación automática de texto CU a UML = **satisfecho**;
40. reutilización de actores UML consolidados = **satisfecho**; `Gestor` mantiene identidad canónica y representación contextual conforme a la vista;
41. reutilización del Use Case UML en diferentes vistas = **satisfecho**; `Cambiar de titulación` se define como elemento único reutilizable;
42. Documentation UML correspondiente al documento funcional responsable = **satisfecho**;
43. revisión de derivados únicamente cuando existe impacto real = **satisfecho** como criterio de evolución y propagación; la elaboración actual ha aplicado este principio a `DA-006` y `DS-007`;
44. índice general coherente con los casos consolidados = **satisfecho**; `CU-007` se incorpora al catálogo general al completar su pase a `1.0 — Consolidado`;
45. estado y versión coherentes con `NOM-001` = **satisfecho**; el cierre final establece `1.0 — Consolidado`;
46. terminología coherente con dominio y nomenclatura vigentes = **satisfecho**;
47. ausencia de cuestiones abiertas que impidan comprender el comportamiento = **satisfecho**; las comprobaciones restantes son de cierre global, no ambigüedades funcionales;
48. evolución posterior preparada para conservar identidad, trazabilidad y responsabilidad documental = **satisfecho**.

Resultado del bloque:

**criterios 25–48 = 24/24 satisfechos.**

Por tanto:

**revisión formal conforme a CU-000 = completada satisfactoriamente.**

**48/48 criterios satisfechos.**

**criterios que requieren corrección funcional = 0.**

**criterios no aplicables = 0.**

La revisión formal no identifica ninguna modificación funcional que deba propagarse hacia `DA-006` o `DS-007`.

### 20.15. Revisión global y transversal final

Después de completar la revisión formal de los 48 criterios de `CU-000`, se ha realizado una comprobación global adicional del propio caso de uso frente a las fuentes responsables vigentes.

El contraste final confirma:

* coherencia documental con `NOM-001`, `NOM-002` y `ARQ-000`;
* coherencia terminológica y conceptual con `DOM-000`, `DOM-001`, `DOM-002` y `DOM-003`;
* correspondencia con las RN directas estructurales y condicionadas aplicables al cambio de titulación;
* correspondencia con los RF directos estructurales y condicionados relacionados;
* correspondencia funcional con `PRC-009 — Gestionar un cambio de titulación`;
* separación correcta respecto de traslado entre Actas, incorporación ordinaria, reconocimiento, acreditación, situación académica, gestión documental y gestión económica;
* conservación íntegra del contexto académico anterior;
* utilización de antecedentes únicamente conforme a validez, aplicabilidad, acreditación y reconocimiento cuando corresponda;
* diferenciación entre condiciones de acceso y condiciones posteriores de obtención;
* independencia entre autorización efectiva y cumplimiento académico;
* utilización de `AlumnoActa` nuevo únicamente cuando exista participación real;
* conservación de Fechas funcionales y del contexto normativo aplicable;
* independencia del histórico funcional respecto de `Auditoria`;
* ausencia de `Notificacion` externa universal no justificada;
* ausencia de relaciones UML obligatorias `<<include>>`, `<<extend>>` o generalización;
* ausencia de necesidad actual de UCD individual exclusivo;
* correspondencia suficiente con `DA-006` y `DS-007`, ambos consolidados;
* ausencia de decisiones técnicas de implementación;
* y ausencia de contradicciones funcionales o documentales conocidas.

Por tanto:

**revisión global final = satisfactoria.**

**revisión transversal final = satisfactoria.**

**propagación transversal = completada.**

**correcciones funcionales pendientes = 0.**

**cuestiones documentales bloqueantes = 0.**

**cuestiones UML bloqueantes = 0.**

### 20.16. Consolidación

Después de completar satisfactoriamente:

* elaboración funcional;
* revisión formal conforme a `CU-000`;
* evaluación de los 48 criterios de calidad;
* revisión normativa;
* revisión de dominio;
* contraste con RN y RF;
* contraste con `PRC-009`;
* evaluación UML;
* evaluación de Use Case Diagram;
* evaluación, construcción y consolidación de `DA-006`;
* evaluación, construcción y consolidación de `DS-007`;
* propagación transversal;
* revisión documental de residuos;
* comprobación del índice general;
* y revisión global final,

`CU-007 — Cambiar de titulación`

queda establecido como:

**Versión 1.0 — Consolidado.**

La consolidación confirma que:

* los 48 criterios de calidad de `CU-000` han sido satisfechos;
* el objetivo funcional se encuentra suficientemente delimitado;
* el actor principal es `Gestor`;
* el Alumno permanece como sujeto funcional afectado y no como actor secundario universal;
* el nuevo Titulo debe ser diferente del correspondiente al contexto anterior;
* el contexto académico anterior se conserva íntegramente;
* las condiciones del nuevo Titulo se revisan expresamente;
* validez, aplicabilidad, acreditación y reconocimiento permanecen diferenciados;
* las participaciones académicas conservan identidad propia;
* los tratamientos documental, económico y de situación académica mantienen fronteras funcionales propias;
* la consolidación del cambio se mantiene diferenciada de las actuaciones preparatorias;
* los únicos Resultados finales son `Cambio de titulación realizado` y `Cambio de titulación no realizado`;
* no existe Resultado indeterminado;
* `Auditoria` no sustituye el histórico funcional;
* no existe actualmente `Notificacion` externa independiente obligatoria universal;
* no se identifican relaciones UML obligatorias `<<include>>`, `<<extend>>` ni generalización;
* no se justifica actualmente un UCD individual exclusivo;
* `DA-006` y `DS-007` mantienen correspondencia suficiente con el caso;
* no se introduce semántica técnica de implementación;
* y no permanece ninguna cuestión conocida que impida utilizar `CU-007` como referencia funcional vigente.

La consolidación no convierte el documento en inmutable. Cualquier evolución posterior deberá evaluar el impacto real sobre las fuentes, diagramas y documentos relacionados y mantener identidad, trazabilidad y responsabilidad documental.

Por tanto:

**revisión formal = satisfactoria.**

**48/48 criterios satisfechos.**

**revisión global = satisfactoria.**

**revisión transversal = satisfactoria.**

**índice general = actualizado.**

**cuestiones bloqueantes = 0.**

**estado vigente de CU-007 = Versión 1.0 — Consolidado.**

---
