# CU-015 — Reconocer antecedentes académicos

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-015 — Reconocer antecedentes académicos |
| **Identificador** | `CU-015` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-27 |
| **Última revisión** | 2026-09-28 |
| **Descripción** | Permite al Gestor determinar y conservar el reconocimiento expreso de un antecedente académico de un Alumno para una condición concreta de un contexto posterior, con su evidencia, validez, aplicabilidad y procedencia. |
| **Documentos relacionados** | `CU-000` · `PRC-005` · `PRC-003` · `PRC-004` · `PRC-007` · `PRC-013` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` · `DA-014` · `DS-014` |
| **Dependencias** | `CU-000` · `PRC-005` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | Alumno, AlumnoActa, antecedente académico, reconocimiento, evidencia, requisito, Prerrequisito, TituloPractica, procedencia, histórico funcional |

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

Permitir que el `Gestor` decida mediante el Sistema si un antecedente académico perteneciente a un `Alumno` puede reconocerse para una condición concreta de un `AlumnoActa` de destino existente y conserve la decisión junto con su fundamento y procedencia.

El antecedente, la evidencia que lo justifica, el reconocimiento y la satisfacción eventual de la condición son hechos distintos. El reconocimiento no recrea el antecedente ni garantiza por sí solo la situación académica final de `AlumnoActa`.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| **Grupo funcional** | `CU-03-alumnos-instructores` |
| **Actor principal** | `Gestor` |
| **Actores secundarios** | Ninguno confirmado en el modelo de interacción actual |
| **Proceso principal** | `PRC-005 — Reconocer antecedentes académicos` |
| **Requisitos directos** | `RF-ALU-004` · `RF-ALU-005` · `RF-PRA-006` · `RF-PRA-004` · `RF-NOR-003` · `RF-DOC-003` · `RF-DOC-004` · `RF-DOC-006` · `RF-CAL-001` · `RF-AUD-001` · `RF-AUD-003` · `RF-AUD-004` |
| **Reglas directas** | Las veinte reglas desarrolladas en `PRC-005 §12.1`, agrupadas en §11 |

La identidad funcional procede de la decisión expresa de reutilizar un antecedente en un destino concreto, que puede iniciarse de manera independiente y deja un resultado propio y trazable.

## 3. Alcance

### 3.1. Incluye

* identificar al Alumno titular y exactamente un `AlumnoActa` de destino existente;
* identificar la condición concreta que pretende satisfacerse;
* localizar el antecedente y diferenciarlo de la evidencia que lo acredita;
* comprobar titularidad, suficiencia de evidencia, validez, vigencia y aplicabilidad según las condiciones y Fechas exigibles;
* decidir expresamente la procedencia del reconocimiento solicitado y conservar la decisión favorable cuando proceda;
* determinar separadamente si esa decisión justifica el cumplimiento de la condición individual;
* y conservar origen, destino, evidencia, condiciones y Fechas necesarias para interpretar el resultado histórico.

### 3.2. No incluye

No crea ni corrige el antecedente original, no registra retrospectivamente una Practica realizada, no modifica Resultados anteriores y no duplica `AlumnoActaPractica`. Tampoco define requisitos del Titulo, ejecuta traslados o cambios de titulación, acredita de manera general toda evidencia, determina la situación académica final completa ni cierra un Acta.

### 3.3. Fronteras

Una similitud de Practica, denominación o `Tipo` no constituye equivalencia ni reconocimiento. Un antecedente válido puede no resultar aplicable al destino. La información declarada por el Alumno no sustituye una acreditación exigible. Un reconocimiento para una condición no se extiende automáticamente a otras.

## 4. Actores

### 4.1. Actor principal — Gestor

`Gestor` inicia y desarrolla la interacción ordinaria para decidir y conservar el reconocimiento. La decisión y consolidación están protegidas: el Sistema comprueba la autorización efectiva del Usuario para reconocer antecedentes académicos en el ámbito aplicable al `AlumnoActa` de destino, conforme a `PRC-005 §6.3` y `RF-SEG-001`. Ser Gestor o estar autenticado no concede por sí solo ese Permiso; disponer de autorización tampoco convierte en válido un antecedente ni en procedente su reconocimiento.

### 4.2. Otros participantes

El Alumno es titular del antecedente y `AlumnoActa` delimita siempre el destino del reconocimiento; ninguno interactúa directamente con el Sistema en este caso tal como está documentado. Un Documento, un Resultado, un antecedente externo o un Instructor tampoco son actores por figurar en la decisión. Una futura interacción directa requerirá revisar expresamente el actor conforme a `CU-000`.

## 5. Disparador

El Gestor solicita valorar un antecedente identificable de un Alumno para una condición determinada de un contexto académico posterior, por iniciativa específica o a raíz de una incorporación, traslado, cambio de titulación u otra revisión.

## 6. Precondiciones

1. El Gestor actúa en un contexto identificable; la autorización efectiva para la decisión protegida se comprueba durante el flujo.
2. Pueden identificarse el Alumno, el contexto de destino y la condición cuyo cumplimiento se pretende valorar.
3. Existe un antecedente de origen suficientemente identificable para examinarlo; su validez y la suficiencia de su evidencia son objeto del flujo, no precondiciones asumidas.
4. La solicitud permite identificar el `AlumnoActa` de destino propuesto; su existencia y correspondencia con la condición se comprueban durante el flujo. Conforme a `DOM-003 §6.2.2`, un `Reconocimiento` consolidado debe pertenecer exactamente a un `AlumnoActa` de destino existente. Una solicitud anterior a la constitución de ese contexto puede evaluarse preliminarmente, pero no crea todavía tal reconocimiento.

## 7. Flujo principal

1. El Gestor identifica al Alumno y solicita examinar el reconocimiento para un contexto académico de destino.
2. El Sistema identifica el `AlumnoActa` de destino existente y determina la condición concreta que pretende satisfacerse en ese contexto; si falta alguno, aplica E4.
3. El Sistema comprueba la autorización efectiva del Usuario que actúa como Gestor para reconocer antecedentes académicos en el ámbito aplicable al destino identificado; si falta, aplica E6. La autorización debe seguir vigente antes de consolidar la decisión.
4. El Gestor identifica el antecedente de origen y la evidencia disponible sin alterar el hecho previo.
5. El Sistema comprueba que el antecedente corresponde al Alumno y distingue el hecho de la evidencia que lo justifica.
6. El Sistema determina las reglas, la Normativa, el momento exigible y la evidencia necesaria para la condición concreta.
7. El Sistema comprueba la suficiencia y vigencia de la evidencia y la validez del antecedente conforme al momento aplicable.
8. El Sistema comprueba separadamente la aplicabilidad del antecedente al contexto y a la condición de destino.
9. El Gestor revisa el fundamento y confirma expresamente la decisión favorable de reconocimiento cuando las condiciones lo permiten.
10. El Sistema consolida un `Reconocimiento` vinculado exactamente a ese `AlumnoActa`, a un antecedente principal de origen y a una condición de destino, conservando evidencia, Fechas y procedencia funcional sin reescribir el origen.
11. Si la condición de destino es un `Requisito`, el Sistema determina separadamente si procede un `CumplimientoRequisito` contextual. Si es un `TituloPractica` u otra condición admitida, determina el efecto correspondiente sin crear artificialmente un `CumplimientoRequisito`.
12. El Sistema informa al Gestor del reconocimiento y del efecto individual determinado, conservando su interpretación histórica.

## 8. Flujos alternativos

### A1. Evidencia interna suficiente

Desde el paso 4, el antecedente y su justificación constan válidamente en el Sistema. En los pasos 6 y 7 se utiliza esa evidencia interna; no se exige un Documento externo adicional salvo regla aplicable. Se retoma el paso 8.

### A2. Antecedente externo acreditable

Desde el paso 4, el Gestor identifica evidencia externa. El Sistema verifica que demuestra el hecho, la titularidad y las condiciones temporales exigibles. Si requiere acreditación funcional independiente, se utiliza el resultado de `CU-013` sin absorber su comportamiento: solo cuando exista acreditación suficiente continúa en el paso 8; si falta, aplica E2 y no consolida el reconocimiento.

### A3. Práctica histórica como antecedente

Desde el paso 4 se identifica la participación histórica real. El Sistema comprueba si permite satisfacer el `TituloPractica` concreto. En el paso 10 conserva el reconocimiento vinculado al origen, sin generar otro `AlumnoActaPractica`; continúa en el paso 11.

### A4. Titulación previa y prerrequisito temporal

Desde el paso 6 se determina qué titulación previa y qué momento exige el `Prerrequisito`. Los pasos 7 y 8 comprueban el hecho y su acreditación en ese momento. La Fecha de reconocimiento no modifica retroactivamente la Fecha del antecedente; continúa en el paso 9 si procede.

### A5. Reconocimiento sin cumplimiento inmediato

Desde el paso 11, el reconocimiento es procedente pero su alcance es parcial, existe otra exigencia pendiente o la condición no es un Requisito. El Sistema conserva la decisión y comunica su efecto concreto; no crea un `CumplimientoRequisito` ni declara satisfecha una condición distinta por inferencia.

### A6. Antecedente reconocido previamente

Desde el paso 4 se identifica una decisión anterior. El Sistema reconstruye su origen y comprueba su `AlumnoActa` de destino, condición, alcance y vigencia. Si ya corresponde exactamente a la finalidad solicitada, comunica al Gestor el reconocimiento existente sin crear un duplicado. Si la finalidad o el destino son diferentes y procede valorar una nueva decisión contextual, continúa en el paso 6 conservando la cadena de procedencia; el reconocimiento anterior no atribuye por sí solo efectos a la nueva condición.

## 9. Excepciones

### E1. Origen o titularidad indeterminados

Si no puede identificarse el antecedente o comprobarse su titularidad, no se consolida reconocimiento. Se informa de la causa y se conserva únicamente la actuación que corresponda, sin atribuir cumplimiento.

### E2. Evidencia exigible insuficiente

Si la evidencia no demuestra suficientemente el hecho, es inadecuada o carece de vigencia exigible, no se consolida un reconocimiento favorable. Una declaración o un registro técnico de Auditoria no subsanan esa carencia.

### E3. Antecedente no válido o no aplicable

La falta de validez y la falta de aplicabilidad se distinguen en el resultado comunicado. No se satisface la condición; el antecedente original permanece intacto.

### E4. Destino o condición no determinados

Sin un `AlumnoActa` de destino existente o sin una condición concreta no se consolida `Reconocimiento`. Una valoración preliminar previa a la incorporación tampoco crea un `Reconocimiento` sin destino.

### E5. Procedencia no reconstruible

Si no puede conservarse la relación entre origen, evidencia, destino y decisión, no se consolida el reconocimiento como hecho funcional válido.

### E6. Falta de autorización

Si el Usuario que actúa como Gestor carece de autorización efectiva para reconocer antecedentes académicos en el ámbito aplicable, el Sistema impide la decisión y su consolidación sin inferir por ello invalidez académica del antecedente.

## 10. Postcondiciones

### 10.1. Reconocimiento procedente

La decisión expresa queda asociada a exactamente un `AlumnoActa` de destino, un antecedente principal y una condición concreta. Se conservan la evidencia, las Fechas y el fundamento necesarios para interpretarla posteriormente. Cuando la condición es un Requisito y el reconocimiento basta para satisfacerlo, el `CumplimientoRequisito` se determina y conserva como hecho distinto.

### 10.2. Efecto limitado o pendiente

La decisión puede conservarse sin atribuir un cumplimiento que todavía no procede. El estado funcional explica qué efecto queda pendiente y por qué, conforme a las reglas aplicables.

### 10.3. Reconocimiento improcedente o actuación interrumpida

Ninguna condición se considera satisfecha por inferencia. El antecedente, su Resultado y su contexto original permanecen íntegros. El resultado de la valoración o de la actuación fallida se conserva únicamente cuando las reglas funcionales y de trazabilidad lo requieran.

### 10.4. Resultados comunicados

El recorrido favorable comunica **Reconocimiento realizado** y el efecto individual que realmente se haya determinado, incluido un efecto parcial o pendiente. A6 puede comunicar **Reconocimiento ya existente** cuando la decisión válida corresponde exactamente al destino y a la condición solicitados, sin crear otra. E1–E6 comunican **Reconocimiento no realizado** con la causa funcional que proceda, sin suponer por ello que se ha conservado una resolución formal desfavorable cuando la fuente responsable no lo exige.

## 11. Reglas de negocio relacionadas

Las reglas directas de `PRC-005 §12.1` se aplican según la naturaleza del antecedente y del efecto pretendido:

| Ámbito | Reglas | Efecto en CU-015 |
| --- | --- | --- |
| Decisión y procedencia | `RN-ALU-008`, `RN-ALU-009` | Reconocimiento expreso y vínculo con el antecedente |
| Titulación previa | `RN-ALU-010`, `RN-ALU-011`, `RN-DOC-004`, `RN-NOR-008` | Titularidad, acreditación externa y momento del prerrequisito |
| Prácticas y cumplimiento | `RN-PRA-006`, `RN-PRA-007`, `RN-PRA-004`, `RN-NOR-005` | Reutilización de realización anterior y satisfacción individual cuando corresponda |
| Evidencia | `RN-DOC-003`, `RN-DOC-006`, `RN-DOC-008`, `RN-DOC-009` | Suficiencia, vigencia y conservación de evidencia interna o externa |
| Histórico y trazabilidad | `RN-AUD-001`, `RN-AUD-002`, `RN-AUD-005`, `RN-AUD-006`, `RN-AUD-007`, `RN-AUD-008` | Origen, resultado e interpretación histórica independientes de Auditoria |

`RN-PRA-008`, `RN-ALU-004` y `RN-ALU-006` proporcionan contexto cuando existe traslado o cambio de titulación; `RN-SEG-001` exige autorización efectiva para la decisión protegida. Estas reglas no trasladan a CU-015 el objetivo de otros casos.

## 12. Requisitos funcionales relacionados

| Requisito | Cobertura en CU-015 |
| --- | --- |
| `RF-ALU-004` | Decisión de reutilización válida, aplicable y trazable |
| `RF-ALU-005` | Titulación previa y distinción entre declaración y acreditación, cuando corresponde |
| `RF-PRA-006`, `RF-PRA-004` | Práctica anterior y posible satisfacción contextual de `TituloPractica` |
| `RF-NOR-003` | Cumplimiento individual y temporal cuando se deriva del reconocimiento |
| `RF-DOC-003`, `RF-DOC-004`, `RF-DOC-006` | Evidencia necesaria, vigencia y conservación de la utilizada |
| `RF-CAL-001` | Fechas con significado funcional |
| `RF-AUD-001`, `RF-AUD-003`, `RF-AUD-004` | Histórico, procedencia y fundamento del cumplimiento |

`RF-ALU-002`, `RF-ALU-003` y `RF-PRA-007` son contextuales cuando un cambio anterior motiva la valoración. `RF-SEG-001` es transversal para la autorización. La cobertura de cada requisito condicionado se limita a los recorridos donde resulta aplicable.

## 13. Procesos relacionados

`PRC-005` es el proceso principal. `PRC-003`, `PRC-004`, `PRC-007` y `PRC-013` pueden aportar respectivamente un contexto individual, una realización anterior, una valoración académica posterior o una evidencia acreditada. `PRC-008` y `PRC-009` pueden originar la necesidad de reevaluar antecedentes; no se ejecutan como parte inseparable de este objetivo.

## 14. Auditoría

La decisión y la actuación podrán quedar auditadas conforme a las reglas aplicables. El histórico funcional del reconocimiento debe permitir reconstruir por sí mismo origen, evidencia, destino, condición, Fechas y efecto; un asiento de `Auditoria` no reemplaza esa información ni acredita por sí solo un antecedente.

## 15. Notificaciones y comunicaciones

El Sistema comunica al Gestor el resultado de la valoración durante la interacción. No se presume una comunicación independiente a otro destinatario por todo reconocimiento. Si una condición aplicable exige informar a otra Persona, deberá utilizarse la responsabilidad funcional de comunicaciones sin convertirla automáticamente en parte obligatoria de CU-015.

## 16. Conceptos del dominio implicados

`Alumno`, `AlumnoActa`, `Reconocimiento`, `CumplimientoRequisito`, antecedente académico, evidencia, `Documento`, `Resultado`, `Requisito`, `Prerrequisito`, `TituloPractica`, `AlumnoActaPractica`, `Fecha`, `Normativa`, `Tipo` e histórico funcional intervienen según el recorrido. `DOM-003 §6.2.2` fija la identidad del Reconocimiento y sus vínculos mínimos; la mención de evidencia, antecedente y condición heterogéneos no crea superclases artificiales.

## 17. Relaciones con otros casos de uso

| Caso existente | Relación funcional | Relación UML actual |
| --- | --- | --- |
| `CU-006 — Trasladar un Alumno entre Actas` | Puede motivar una valoración en el nuevo contexto | Ninguna confirmada |
| `CU-007 — Cambiar de titulación` | Puede requerir reconocer antecedentes en la nueva titulación | Ninguna confirmada |
| `CU-008 — Incorporar un Alumno a un Acta` | Comprueba y acredita las condiciones de acceso que correspondan antes de constituir `AlumnoActa`; un nuevo reconocimiento del contexto académico requiere después dicho destino | Ninguna confirmada |
| `CU-013 — Gestionar la acreditación de un requisito mediante evidencia` | Puede aportar evidencia acreditada; el reconocimiento añade otra decisión | Ninguna confirmada |
| `CU-014 — Gestionar la realización de una Practica` | Puede producir una participación histórica que después se reconozca | Ninguna confirmada |

La proximidad temporal o funcional no justifica por sí sola `<<include>>`, `<<extend>>` ni generalización. No se confirma ninguna de estas relaciones UML en esta revisión inicial.

## 18. Correspondencia UML canónica

### 18.1. Use Case

Nombre canónico del elemento `Use Case`: **Reconocer antecedentes académicos**.

`Documentation` canónica propuesta:

**Permite al Gestor determinar y conservar un Reconocimiento de un antecedente académico perteneciente a un Alumno para una condición concreta de un AlumnoActa de destino existente, comprobando su evidencia, validez y aplicabilidad, conservando la procedencia y determinando por separado el CumplimientoRequisito cuando corresponda.**

### 18.2. Actor y asociación

Se reutiliza el Actor UML canónico **Gestor**, con la `Documentation` estable de `CU-000 §9.5 bis`. Asociación: **Gestor — Reconocer antecedentes académicos**.

`Documentation` propuesta de la asociación:

**El Gestor inicia y participa en la valoración y decisión de reconocimiento de un antecedente académico para una condición de destino concreta, dentro del ámbito de autorización aplicable.**

No se crea un actor por el Alumno titular, el `AlumnoActa` afectado, el Documento ni otro participante sin interacción directa.

### 18.3. Otras relaciones y diagramas

No se confirma actualmente `<<include>>`, `<<extend>>` ni generalización. No se crea un UCD individual de un solo participante: el elemento canónico se representa en la vista temática `Objetivos académicos individuales`, junto a otros objetivos.

`DA-014 — Reconocer antecedentes académicos` representa las decisiones de evidencia, validez, aplicabilidad, procedencia y efecto individual, con recorridos alternativos que convergen antes de comunicar el Resultado. `DS-014 — Reconocer antecedentes académicos` precisa la colaboración temporal con la acreditación especializada cuando corresponde y separa reconocimiento de cumplimiento contextual. Ambos documentos y sus guías se han contrastado con Visual Paradigm y están consolidados. La guía `CU-015-Implementacion-Visual-Paradigm.md` reúne los pasos y la `Documentation` exacta de Actor, Use Case y Association incorporados a la vista `Objetivos académicos individuales`. La imagen de la vista y `fav(9).xmi` acreditan la correspondencia material; los detalles de construcción permanecen en las guías separadas conforme a `NOM-004`.

## 19. Criterios de aceptación

1. El Alumno, un único `AlumnoActa` de destino existente y una condición concreta están identificados sin atribuir un efecto genérico a otros contextos.
2. El antecedente original y la evidencia se distinguen de la decisión de reconocerlo.
3. Se comprueban titularidad, validez, aplicabilidad y vigencia en el momento funcional exigible.
4. La evidencia interna válida puede utilizarse sin imponer un Documento externo injustificado.
5. Una titulación previa externa exige la acreditación aplicable; una mera declaración no la sustituye.
6. La coincidencia de `Tipo` o denominación no genera reconocimiento automático.
7. Un reconocimiento de Practica conserva su `AlumnoActaPractica` histórico sin duplicarlo.
8. Un reconocimiento anterior no se extiende automáticamente a una nueva condición o contexto.
9. La decisión favorable identifica origen, evidencia, destino, condición y Fechas relevantes.
10. El `CumplimientoRequisito` se determina por separado únicamente si la condición es un Requisito y se satisfacen sus reglas; un `TituloPractica` no genera artificialmente ese concepto.
11. La improcedencia o falta de evidencia no altera el antecedente ni atribuye satisfacción ficticia.
12. El significado histórico sigue siendo reconstruible aunque cambien posteriormente las fuentes relacionadas, sin depender exclusivamente de `Auditoria`.
13. La autorización de acceso se mantiene diferenciada de la validez funcional del reconocimiento.
14. El objetivo no absorbe traslado, cambio de titulación, acreditación general ni determinación académica final.

## 20. Cuestiones abiertas y estado funcional

Este documento queda **1.0 — Consolidado**. La revisión transversal con `CU-000`, `PRC-005`, `DOM-002`, `RF-000`, `DOM-003` y los CU relacionados ha comprobado la autonomía del objetivo y aclarado la frontera entre acreditación y reconocimiento, la identidad del destino y los recorridos de antecedentes. La revisión funcional conforme a `CU-000 §25` figura en §20.1. `DA-014` y `DS-014` aportan información funcional adicional y están consolidados tras su revisión formal y contraste material, según §18.3. La vista temática UCD y `fav(9).xmi` completan el contraste de Actor, Use Case y Association.

La elección de `Gestor` como actor de gestión ordinaria sigue el criterio vigente de `CU-000 §9.5 bis`. `PRC-005 §6.3` precisa que decidir y consolidar un reconocimiento es una operación protegida y delimita la capacidad autorizable: reconocer antecedentes académicos en el ámbito aplicable al `AlumnoActa` de destino. `RF-SEG-001`, `RN-SEG-001` y `PRC-016` determinan la autorización efectiva mediante las asignaciones válidas de Roles y Permisos. El actor Gestor no equivale a un Rol de seguridad ni se crea otro actor por Permiso.

El texto no decide un mecanismo estructural nuevo para representar todos los tipos de antecedente ni una política universal de denegación o de registro de intentos: esas decisiones deberán proceder de las fuentes responsables y del contexto funcional concreto.

La revisión de la incorporación separa las condiciones de acceso acreditables antes de constituir `AlumnoActa` del reconocimiento formal de condiciones de su recorrido posterior. `PRC-003`, `CU-008` y `DA-007` se han ajustado a esta frontera de `DOM-003 §6.2.2`. En el cambio de titulación, `PRC-009`, `CU-007`, `DA-006` y `DS-007` precisan ahora que un reconocimiento formal temprano solo puede referirse a un `AlumnoActa` de destino ya existente: si el nuevo contexto debe constituirse más adelante, la valoración previa es preliminar y el reconocimiento formal queda pendiente hasta que exista ese destino. `fav(10).xmi` confirma la sincronización de la `Documentation` de la decisión «¿Se necesita previamente otro objetivo funcional?» de DA-007 en Visual Paradigm, sin cambiar sus guardas, flujos ni geometría. La revisión material de DA-006 y DS-007 se ha cerrado con `fav(20260927-231653).xmi`: el destino existente y el pendiente se distinguen en los diagramas y sus `Documentation` se corresponden con las guías de implementación. La comprobación de los elementos UML propios de CU-015 está completada mediante la vista `Objetivos académicos individuales` y `fav(9).xmi`.

El alcance de `RN-ALU-008` y la expresión «cuando dicho reconocimiento sea necesario» de `RF-ALU-004` han quedado aclarados en sus fuentes responsables: acreditar directamente una titulación previa exigida para el acceso, conforme a `RN-ALU-010/RF-ALU-005`, no equivale a utilizarla para dispensar de una condición académica posterior. Este último efecto exige reconocimiento expreso para un `AlumnoActa` de destino existente y una condición concreta. Si una regla concreta llegara a exigir un `Reconocimiento` formal **antes** de crear ese destino, no se resolverá mediante un destino ficticio ni por simple acreditación: deberá revisarse expresamente el modelo o el momento de la condición. El Actor reutilizado, el Use Case y su asociación se han contrastado en `fav(9).xmi`; junto a los criterios funcionales de §20.1, ello permite consolidar `CU-015` sin inferir ese estado únicamente del cierre de `DA-014` y `DS-014`.

### 20.1. Revisión conforme a `CU-000 §25`

| Criterios | Resultado de la revisión funcional |
| --- | --- |
| 1–17 | Objetivo y actor autónomos; precondiciones separadas de las comprobaciones; A1–A6 y E1–E6 diferenciados; §10.4 explicita «Reconocimiento realizado», «Reconocimiento ya existente» y «Reconocimiento no realizado». A2 no continúa sin acreditación suficiente y A6 evita duplicar una decisión válida. |
| 18–25 | Reglas y requisitos trazados a sus fuentes; reconocimiento, acreditación, cumplimiento e histórico mantienen responsabilidades distintas. Auditoria no sustituye la evidencia. |
| 26–34 | Las relaciones funcionales no se confunden con `<<include>>` o `<<extend>>`; no se importan actores, relaciones ni soluciones técnicas de documentación histórica. |
| 35–39 | No se justifica un UCD individual de un solo caso; DA y DS se han evaluado por separado frente a `DA-000` y `DS-000` y aportan valor por las decisiones y colaboraciones descritas en §18.3. |
| 40–42 | `fav(9).xmi` confirma un Actor `Gestor` canónico reutilizado, el Use Case `Reconocer antecedentes académicos` y la Association entre ambos con identidad única y `Documentation` coincidente con `CU-000 §9.5 bis` y `CU-015 §18.1–18.2`. La imagen de la vista confirma su representación y posición. |
| 43–48 | El índice general registra `CU-015` Consolidado 1.0 conforme a `NOM-001`; terminología y fronteras son coherentes con las fuentes revisadas. `PRC-005 §6.3` establece la operación protegida y la capacidad autorizable sin atribuir el Permiso a un actor nuevo. La revisión material de la vista UML está cerrada con `fav(9).xmi`. |

La revisión funcional y el contraste material del Actor, Use Case y Association se han completado de forma complementaria. No permanecen cuestiones abiertas que impidan comprender el comportamiento dentro del alcance vigente.
