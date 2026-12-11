# CU-008 — Incorporar un Alumno a un Acta

| Campo                       | Valor |
|-----------------------------|-------|
| **Documento**               | Incorporar un Alumno a un Acta |
| **Identificador**           | `CU-008` |
| **Versión** | 1.3 |
| **Estado**                  | Consolidado |
| **Autor**                   | Miguel Angel Pastora Pereila |
| **Fecha de creación**       | 2026-09-11 |
| **Última revisión** | 2026-11-16 |
| **Descripción**             | Caso de uso mediante el que un Usuario solicita al Sistema la incorporación de un Alumno a un Acta válida y preparada, y el Sistema determina si puede consolidarla conforme a la autorización efectiva y a las condiciones funcionales aplicables, constituyendo mediante `AlumnoActa` el contexto individual necesario para desarrollar y conservar posteriormente su recorrido académico. |
| **Documentos relacionados** | `CU-000` · `CU-006` · `CU-007` · `PRC-001` · `PRC-002` · `PRC-003` · `PRC-005` · `PRC-007` · `PRC-008` · `PRC-009` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` · `ARQ-000` · `NOM-001` · `NOM-002` · `DA-007` |
| **Dependencias**            | `CU-000` · `PRC-002` · `PRC-003` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave**          | Usuario, Alumno, Instructor, Gestor, Persona, Acta, AlumnoActa, incorporación, contexto individual, prerrequisitos, Fecha, Normativa, trazabilidad |

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Identificación funcional](#2-identificación-funcional)
3. [3. Alcance](#3-alcance)
4. [4. Actores](#4-actores)
5. [5. Disparador](#5-disparador)
6. [6. Precondiciones](#6-precondiciones)
7. [7. Flujo principal](#7-flujo-principal)
8. [8. Flujos alternativos](#8-flujos-alternativos)
9. [9. Excepciones](#9-excepciones)
10. [10. Postcondiciones](#10-postcondiciones)
11. [11. Reglas de negocio relacionadas](#11-reglas-de-negocio-relacionadas)
12. [12. Requisitos funcionales relacionados](#12-requisitos-funcionales-relacionados)
13. [13. Procesos relacionados](#13-procesos-relacionados)
14. [14. Auditoría](#14-auditoría)
15. [15. Notificaciones y comunicaciones](#15-notificaciones-y-comunicaciones)
16. [16. Conceptos del dominio implicados](#16-conceptos-del-dominio-implicados)
17. [17. Relaciones con otros casos de uso](#17-relaciones-con-otros-casos-de-uso)
18. [18. Correspondencia UML canónica](#18-correspondencia-uml-canónica)
19. [19. Criterios de aceptación](#19-criterios-de-aceptación)
20. [20. Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)

---

## 1. Propósito

Permitir que un `Usuario` solicite al Sistema la incorporación de un `Alumno` a un `Acta` válida y suficientemente preparada, y que el Sistema determine si dicha incorporación puede consolidarse conforme a la autorización efectiva y a las condiciones funcionales aplicables.

Cuando la incorporación resulte válida, deberá constituirse mediante `AlumnoActa` el contexto individual que representa la participación concreta del Alumno en dicha Acta.

La incorporación deberá permitir determinar y conservar de forma interpretable:

* qué Alumno se incorpora;
* a qué Acta se incorpora;
* qué Titulo corresponde al contexto del Acta;
* qué condiciones resultan aplicables en el momento de incorporación;
* qué Fechas funcionales resultan necesarias;
* qué condiciones previas o Prerrequisitos deben encontrarse resueltos antes de incorporar;
* y qué contexto histórico permite interpretar posteriormente el significado de la incorporación.

La incorporación no se confunde con un alta académica autónoma anterior al Acta, con preparar el Acta o con hechos posteriores. Puede constituir la condición inicial de Alumno como parte de su resultado válido conforme a RN-ALU-013/RF-ALU-007; no presupone Alumno previo.

---

## 2. Identificación funcional

| Campo                       | Valor |
|-----------------------------|-------|
| **Grupo funcional**         | `CU-03-alumnos-instructores` |
| **Actor principal**         | `Usuario` |
| **Actores secundarios**     | Ninguno establecido con carácter universal |
| **Sujeto funcional afectado** | `Alumno` |
| **Proceso principal**       | `PRC-003 — Incorporar un Alumno a un Acta` |
| **Requisito nuclear**       | `RF-ALU-001 — Mantener las participaciones y el historial académico de un Alumno` |
| **Reglas nucleares**        | `RN-ALU-001` · `RN-ALU-002` · `RN-ALU-003` |
| **Resultado satisfactorio** | Alumno incorporado al Acta mediante un `AlumnoActa` válido, identificado, contextualizado y trazable |

### 2.1. Objetivo del actor

El `Usuario` persigue el objetivo de solicitar la incorporación de un Alumno a un Acta concreta para que, cuando la actuación resulte autorizada y funcionalmente válida, quede constituida una participación individual sobre la que puedan desarrollarse posteriormente los hechos propios de su recorrido académico.

El `Usuario` solicitante y el `Alumno` afectado podrán corresponder a la misma Persona o a Personas diferentes.

### 2.2. Actor, identidad y autorización

La utilización de `Usuario` como actor principal responde a que la solicitud de incorporación no queda reservada funcionalmente a una única condición o función de la Persona. Según el contexto podrá iniciarla el propio Alumno, un Instructor, un Gestor u otra Persona que actúe mediante una identidad de acceso válida y disponga de la autorización efectiva necesaria.

En este caso, la denominación `Usuario` se reutiliza en UML como actor externo porque representa precisamente la identidad de acceso mediante la que se inicia la interacción. Esta utilización no elimina la diferencia conceptual entre el actor UML y el concepto de dominio `Usuario`; ambos coinciden en denominación porque la identidad de acceso es funcionalmente relevante para este objetivo.

Deberán mantenerse diferenciados:

`Usuario`

→ identidad de acceso y actor externo que inicia la solicitud de incorporación;

`Alumno`

→ sujeto funcional cuya participación en el Acta se pretende constituir;

`Alumno`, `Instructor`, `Gestor` u otra función de la Persona solicitante

→ condición o función que podrá caracterizar a la Persona que actúa mediante el Usuario, sin convertir automáticamente dicha condición o función en otro actor del mismo recorrido;

`autorización efectiva`

→ determinación de que el Usuario dispone de capacidad suficiente para ejecutar la operación protegida;

y:

`validez funcional de la incorporación`

→ determinación de que la incorporación concreta cumple las condiciones funcionales aplicables.

La asociación del actor con el caso no implicará autorización universal.

### 2.3. Alumno como sujeto funcional afectado

`Alumno` constituye el sujeto académico sobre el que recae la incorporación.

No deberá considerarse actor secundario universal únicamente porque sea el sujeto afectado. Su eventual participación como actor externo deberá justificarse únicamente si una fuente responsable establece una interacción directa necesaria dentro del objetivo propio del caso.

---

## 3. Alcance

### 3.1. Incluido

El caso comprende, cuando corresponda:

* identificar la Persona y el Alumno correspondiente;
* identificar el Acta de destino;
* comprobar que el Acta admite la incorporación;
* utilizar el contexto concreto del Acta previamente establecido;
* determinar las condiciones que afectan realmente a la incorporación;
* comprobar Prerrequisitos o condiciones previas únicamente cuando deban estar satisfechos en ese momento;
* utilizar antecedentes, reconocimientos o evidencias previamente válidos cuando resulten necesarios;
* determinar las Fechas funcionales necesarias;
* comprobar que no exista ya una incorporación equivalente;
* constituir `AlumnoActa`;
* establecer su contexto individual inicial;
* comprobar la coherencia de la incorporación;
* consolidar la incorporación;
* y conservar la trazabilidad e histórico funcional necesarios.

Se admite Persona con Alumno existente o Persona cuya condición inicial se constituye con la incorporación válida. Preparar identidad, datos y facultades no equivale a crear anticipadamente Alumno. Si falta Persona, CU-075 conserva el alta complementaria bajo Gestor autorizado y el recorrido retoma con identidad realmente conservada. No se duplica su objetivo ni se crea una cuenta de Usuario automáticamente.

La constitución inicial requiere la facultad específica de Gestor; Usuario conserva el papel de actor externo de incorporación. Persona mantiene datos comunes, Alumno sus datos académicos propios y AlumnoActa los de la participación. Identidad de acceso, Rol por defecto o coincidencia con el propio alumno no habilitan por sí solos alta personal, académica o autoservicio.

Antes de constituir o reutilizar Alumno y su participación se comprueban condiciones, Fechas, equivalencia de la participación y naturaleza del hecho. Se revalidan continuidad de identidad, facultad y datos. La condición inicial no se comunica completada sin incorporación válida; no se impone orden físico de escrituras o reversión técnica. Fallo o indeterminación conservan hechos y límites, sin eliminar Persona válidamente registrada, Alumno anterior o participaciones previas.

Alta académica previa y autoservicio autorizado son variantes diferentes cuyo alcance permanece por delimitar. No quedan habilitadas ni prohibidas universalmente por este recorrido, por modalidad a distancia o por la existencia de una cuenta. No se crean parámetros, atributos o permisos nuevos por deducción.

---

### 3.2. Fuera del alcance

No pertenece al objetivo propio de `CU-008`:

* crear o preparar el Acta;
* ejecutar internamente el alta personal general (CU-075 como complemento) o gestionar autónomamente la condición de Alumno fuera de la incorporación; la condición inicial necesaria sí se constituye cuando la incorporación es válida;
* modificar las condiciones generales del Titulo;
* redefinir las condiciones concretas del Acta;
* satisfacer con carácter general todos los requisitos del Titulo;
* realizar una Practica;
* registrar la participación o el Resultado de una Practica;
* crear implícitamente un reconocimiento académico;
* gestionar la participación efectiva en una convocatoria de Examen;
* registrar Resultados académicos posteriores;
* determinar completamente la situación académica del `AlumnoActa`;
* trasladar un Alumno entre Actas;
* gestionar un cambio de titulación;
* planificar automáticamente el recorrido posterior;
* materializar `ObligacionEconomica`, Pago o contabilidad;
* gestionar comunicaciones independientes;
* ni cerrar el Acta.

### 3.3. Frontera con CU-006

`CU-008` representa una incorporación ordinaria a un Acta.

`CU-006 — Trasladar un Alumno entre Actas` representa un objetivo diferente en el que la participación de destino se crea como consecuencia de un traslado y debe conservar relación histórica con la participación de origen mediante `AlumnoActaTraslado`.

La creación de un nuevo `AlumnoActa` no será suficiente para considerar que un traslado pertenece a `CU-008`.

### 3.4. Frontera con CU-007

`CU-008` no representa un cambio de titulación.

Cuando la actuación solicitada corresponda al paso desde un contexto académico asociado a un Titulo anterior hacia otro Titulo diferente deberá utilizarse `CU-007 — Cambiar de titulación`.

La mera creación de un `AlumnoActa` dentro del nuevo contexto no deberá ocultar el significado funcional específico del cambio de titulación.

---

## 4. Actores

### 4.1. Actor principal — Usuario

El actor principal es:

`Usuario`.

El Usuario inicia la solicitud de incorporación de un Alumno a un Acta concreta y conoce el Resultado alcanzado. La Persona que utiliza esa identidad podrá ser el propio Alumno afectado o una Persona diferente que actúe, según el contexto, como Instructor, Gestor u otra función admitida por las fuentes vigentes.

La condición o función concreta de la Persona no sustituye la comprobación de autorización efectiva. La participación de `Usuario` tampoco implica autorización universal para cualquier incorporación.

### 4.2. Actores secundarios

No se identifica actualmente ningún actor secundario obligatorio con carácter universal.

La Persona que actúe mediante el `Usuario` principal podrá ser el propio `Alumno` afectado o podrá reunir, según el contexto, la condición o función de `Instructor`, `Gestor` u otra equivalente. Estas denominaciones no deberán añadirse como actores secundarios cuando únicamente describan quién está utilizando la misma identidad de acceso para iniciar la solicitud. Solo deberán aparecer como actores diferenciados si un recorrido posterior demuestra una interacción externa propia, distinta y funcionalmente relevante dentro del caso.

No deberán incorporarse como actores UML por su sola condición de conceptos del dominio:

* `Alumno`;
* `Persona`;
* `Acta`;
* `AlumnoActa`;
* `Titulo`;
* `Prerrequisito`;
* `Documento`;
* `Fecha`;
* `Normativa`;
* `Reconocimiento`;
* `Auditoria`;
* ni el propio Sistema.

---

## 5. Disparador

El caso se inicia cuando un `Usuario` solicita al Sistema incorporar un Alumno a un Acta determinada. El Usuario solicitante podrá corresponder al propio Alumno afectado o a otra Persona que actúe, según el contexto, como Instructor, Gestor u otra función permitida.

La solicitud o intención de incorporación no implica todavía la existencia de `AlumnoActa`, no acredita por sí sola autorización suficiente y no garantiza que la incorporación resulte funcionalmente válida.

---

## 6. Precondiciones

Antes de iniciar el recorrido ordinario del caso deberán existir las condiciones mínimas que hacen posible plantear la incorporación:

1. deberá existir una identidad `Usuario` suficientemente identificada para iniciar la solicitud;
2. cuando el acceso a la operación requiera autenticación, deberá existir un contexto de acceso autenticado válido;
3. deberá poder precisarse el sujeto personal pretendido; no se exige que exista condición de Alumno al iniciar. Si falta Persona, se resuelve su alta complementaria admitida y se retoma con identidad real antes de constituir el contexto académico;
4. deberá existir un Acta de destino susceptible de ser seleccionada;
5. el Acta deberá haber sido previamente creada y preparada mediante el proceso responsable, de modo que disponga de un contexto funcional suficiente para evaluar una posible incorporación.

No constituyen precondiciones de entrada, sino comprobaciones propias del desarrollo del caso:

* la autorización efectiva del Usuario para la incorporación concreta;
* que el Acta admita nuevas incorporaciones en ese momento;
* la identificación definitiva del Alumno y del Acta seleccionados;
* la determinación de las condiciones que afectan realmente a la incorporación;
* el cumplimiento de los Prerrequisitos exigibles;
* la coherencia de las Fechas funcionales necesarias;
* y la inexistencia de otro `AlumnoActa` que represente exactamente la misma participación funcional.

La autenticación, la autorización efectiva y la validez funcional deberán mantenerse diferenciadas.

---

## 7. Flujo principal

1. El `Usuario` solicita incorporar un Alumno a un Acta determinada.
2. El Sistema identifica la identidad de acceso correspondiente al `Usuario` que inicia la solicitud y, cuando la operación esté protegida, determina si dispone de autorización efectiva suficiente para ejecutarla.
3. El Sistema prepara la Persona identificada y la condición académica: reutiliza Alumno si existe o precisa datos y facultad para constituir condición inicial al incorporar. Si falta Persona, permite iniciar el alta complementaria CU-075 bajo Gestor autorizado y retoma con identidad realmente conservada; ausencia legítima de Alumno no equivale a identidad insuficiente.
4. El Sistema identifica inequívocamente el Acta de destino.
5. El Sistema comprueba que el Acta admite nuevas incorporaciones en ese momento.
6. El Sistema obtiene el contexto concreto previamente establecido para el Acta, incluyendo el Titulo, la Normativa y las condiciones que resulten relevantes.
7. El Sistema resuelve la Configuracion efectiva y disponibilidad por Empresa; determina qué condiciones son aplicables y exigibles en la incorporación, cuáles pertenecen a fases posteriores y qué datos exclusivos de funciones deshabilitadas no son exigibles, conservando las obligaciones independientes y la autorización propia.
8. Cuando corresponda, el Sistema comprueba los Prerrequisitos o condiciones previas exigibles en el momento de incorporación.
9. Cuando resulte necesario, el Sistema utiliza antecedentes, reconocimientos, Documentos u otras evidencias previamente válidos, sin crear implícitamente decisiones pertenecientes a otros procesos.
10. El Sistema determina la Fecha o las Fechas funcionales necesarias para interpretar correctamente la incorporación y su efecto.
11. El Sistema comprueba si ya existe un `AlumnoActa` que represente la misma participación funcional del Alumno en el Acta.
12. El Sistema confirma que la actuación solicitada corresponde realmente a una incorporación ordinaria y no a un traslado, cambio de titulación, rectificación, continuación u otro hecho funcional con significado propio.
13. Si las condiciones necesarias permiten continuar, el Sistema revalida sujeto, facultad y datos pertinentes, reutiliza Alumno existente o constituye su condición inicial con los datos académicos propios necesarios, y constituye el nuevo AlumnoActa. La condición inicial no se considera completada por una propuesta o intento sin incorporación válida; no se impone orden físico de escrituras.
14. El Sistema establece el contexto individual inicial necesario para interpretar posteriormente el recorrido, sin duplicar indiscriminadamente información perteneciente a Persona, Titulo, Acta, Empresa, Centro u otros conceptos.
15. El Sistema comprueba la coherencia funcional del `AlumnoActa` resultante y que pueda conservarse de forma interpretable el contexto histórico de la incorporación.
16. El Sistema consolida la incorporación.
17. El Sistema conserva la trazabilidad y el histórico funcional necesarios para reconstruir posteriormente el significado de la incorporación.
18. El Sistema determina el Resultado final como `Incorporación realizada`.
19. El `Usuario` conoce el Resultado funcional alcanzado.

La determinación favorable de la autorización efectiva en el paso 2 no implica por sí sola que la incorporación pueda realizarse. Las comprobaciones funcionales posteriores deberán continuar siendo necesarias y mantener su responsabilidad propia.

---

## 8. Flujos alternativos

**Variantes de sujeto del recorrido:** Persona–Alumno existentes, Persona sin condición académica y Persona que precisa alta complementaria. En los dos últimos recorridos, sólo la incorporación válida completa la condición inicial de Alumno. La preparación conserva trabajo de origen y facultades; imposibilidad o cancelación del alta personal no se presenta como sujeto creado o incorporación completa. Autonomía de alta previa y autoservicio futuro quedan por delimitar, sin activarlos aquí.


### A1. Existe información previa válida

Cuando exista información previa válida relevante para una condición de incorporación, el Sistema podrá utilizarla conforme a su validez, vigencia, aplicabilidad y trazabilidad.

Su utilización no deberá convertir automáticamente:

* un antecedente en reconocimiento;
* una declaración en acreditación formal;
* ni una evidencia existente en cumplimiento suficiente cuando todavía resulte necesaria una decisión funcional adicional.

Después de utilizar la información que resulte válida, el recorrido regresará al punto del flujo principal en el que deba continuarse la comprobación correspondiente.

### A2. Es necesario acreditar previamente una condición de acceso

Cuando una condición imprescindible para incorporar al Alumno todavía no esté suficientemente acreditada, `CU-008` no la considerará satisfecha por una declaración, una semejanza entre antecedentes o un reconocimiento perteneciente a otro contexto.

Deberá completarse la acreditación o comprobación previa responsable con la evidencia válida exigible. La incorporación quedará sin consolidar y podrá continuarse o reiniciarse cuando la condición de acceso haya quedado válidamente resuelta.

Un nuevo `Reconocimiento` formal de una condición del contexto académico de destino corresponderá a `CU-015/PRC-005` una vez exista el `AlumnoActa` correspondiente, conforme a `DOM-003 §6.2.2`. Si una regla específica exigiera ese reconocimiento formal **antes** de incorporar, no podrá resolverse fingiendo que ya existe el destino: deberá revisarse expresamente dicha condición o el modelo. Este recorrido no establece por sí solo una relación UML `<<include>>` o `<<extend>>`.

### A3. Existe ya una participación previa

Cuando ya exista un `AlumnoActa` relacionado con el mismo Alumno y Acta, deberá determinarse si representa exactamente la misma participación funcional.

Si representa la misma participación:

* no se creará otro `AlumnoActa`;
* no se alterará artificialmente el existente para simular una nueva incorporación;
* y el Resultado de `CU-008` será `Incorporación no realizada` respecto de la nueva solicitud.

Si la relación existente representa otro hecho o contexto, deberá identificarse su significado antes de decidir si la incorporación ordinaria puede continuar.

### A4. La actuación corresponde a otro objetivo funcional

Cuando la solicitud represente realmente:

* un traslado entre Actas;
* un cambio de titulación;
* una rectificación;
* una continuación;
* u otro hecho funcional específico,

no deberá completarse como incorporación ordinaria.

El Sistema deberá mantener la información suficiente para orientar la actuación hacia el objetivo funcional responsable cuando este se encuentre identificado, sin crear por ello un `AlumnoActa` ficticio ni ocultar el significado real de la actuación.

El Resultado de `CU-008` será `Incorporación no realizada`.

### A5. Una condición pertenece a una fase posterior

Cuando durante la comprobación se identifique un requisito, práctica, Examen, hecho económico, planificación u otra condición que no deba estar satisfecha para permitir la incorporación, dicha condición no deberá bloquear indebidamente `CU-008`.

El Sistema continuará el recorrido utilizando únicamente las condiciones exigibles en el momento funcional de incorporación y conservará el resto bajo la responsabilidad de los procesos posteriores correspondientes.

---

## 9. Excepciones

### E1. Usuario no identificado o contexto de acceso insuficiente

Cuando no pueda identificarse suficientemente la identidad de acceso desde la que se inicia la solicitud, o no exista el contexto de acceso necesario para una operación protegida, la incorporación no podrá ejecutarse.

El Resultado será `Incorporación no realizada`.

### E2. Autorización efectiva insuficiente

Cuando el `Usuario` no disponga de autorización efectiva suficiente para ejecutar la operación protegida, la incorporación no se realizará.

La falta de autorización deberá mantenerse diferenciada de una incorporación que resulte funcionalmente inválida por otras causas.

El Resultado será `Incorporación no realizada`.

### E3. Persona o Alumno no identificados suficientemente

La ausencia de Alumno previo no es por sí sola esta excepción: puede prepararse condición inicial según §3. Lo que impide es no determinar Persona, datos/facultad o correspondencia académica necesarios para el recorrido admitido.

Cuando no pueda determinarse inequívocamente la Persona o el Alumno afectados, no deberá constituirse `AlumnoActa`.

No deberá crearse otra Persona o Alumno únicamente para evitar resolver una identidad preexistente o insuficientemente determinada.

El Resultado será `Incorporación no realizada`.

### E4. Acta inexistente, indeterminada o no disponible para incorporación

No se constituirá `AlumnoActa` cuando el Acta:

* no exista;
* no pueda identificarse suficientemente;
* no disponga de contexto funcional suficiente;
* o no admita nuevas incorporaciones en ese momento.

No deberán modificarse artificialmente las condiciones del Acta únicamente para forzar la incorporación.

El Resultado será `Incorporación no realizada`.

### E5. Condición previa obligatoria no satisfecha

Cuando una condición deba estar resuelta antes de la incorporación y no se encuentre satisfecha conforme a las reglas aplicables, la incorporación no se consolidará.

Deberá mantenerse diferenciada de los requisitos que puedan satisfacerse durante el recorrido posterior.

El Resultado será `Incorporación no realizada`.

### E6. Prerrequisito obligatorio no acreditado

Cuando un Prerrequisito exigible en el momento de incorporación no pueda acreditarse de forma suficiente, no se consolidará el `AlumnoActa`.

No deberá utilizarse como impedimento un Prerrequisito cuyo cumplimiento solo sea exigible en un momento posterior.

El Resultado será `Incorporación no realizada`.

### E7. Fecha funcional incoherente

Cuando la Fecha o las Fechas necesarias resulten incompatibles con el contexto del Acta, las condiciones o la Normativa aplicable, la incorporación no deberá consolidarse mientras la incoherencia permanezca sin resolver.

No deberán utilizarse marcas temporales técnicas para sustituir una Fecha funcional necesaria todavía indeterminada.

El Resultado será `Incorporación no realizada` cuando no pueda resolverse la incoherencia dentro del recorrido válido de la solicitud.

### E8. Histórico funcional insuficiente

No deberá considerarse correctamente consolidada una incorporación cuyo significado futuro dependa exclusivamente de valores actuales susceptibles de modificación y no pueda reconstruirse su contexto funcional original.

Cuando no pueda conservarse el contexto mínimo necesario, no deberá consolidarse el nuevo `AlumnoActa`.

El Resultado será `Incorporación no realizada`.

---

## 10. Postcondiciones

### 10.1. Resultado `Incorporación realizada`

Cuando el Resultado sea:

`Incorporación realizada`

se cumplirán al menos las siguientes postcondiciones:

* existe un `AlumnoActa` propio que representa la participación concreta del Alumno en el Acta;
* el Alumno y el Acta quedan inequívocamente relacionados mediante dicho contexto individual;
* la incorporación se encuentra consolidada de acuerdo con la autorización efectiva y las condiciones funcionales aplicables;
* la Fecha o las Fechas funcionales relevantes quedan identificadas o interpretables conforme al dominio;
* se conserva el contexto histórico necesario para interpretar posteriormente bajo qué condiciones se produjo la incorporación;
* las participaciones anteriores del mismo Alumno permanecen independientes e inalteradas;
* y los procesos posteriores disponen de un contexto individual válido y trazable sobre el que relacionar sus propios hechos.

La incorporación realizada no implica por sí sola:

* satisfacción completa de los requisitos del Titulo;
* reconocimiento de nuevos antecedentes;
* realización o superación de prácticas;
* participación efectiva en una convocatoria de Examen;
* existencia de Resultados académicos;
* situación académica final favorable;
* cumplimiento económico;
* obtención del Titulo;
* ni cierre del Acta.

### 10.2. Resultado `Incorporación no realizada`

Cuando el Resultado sea:

`Incorporación no realizada`

se cumplirán al menos las siguientes postcondiciones:

* no existirá un nuevo `AlumnoActa` que represente falsamente una incorporación no consolidada;
* cualquier `AlumnoActa` preexistente permanecerá con su significado anterior y no deberá modificarse para simular una nueva incorporación;
* las participaciones anteriores del Alumno permanecerán inalteradas;
* no deberán modificarse artificialmente las condiciones del Acta, del Titulo, de la Normativa o de otros conceptos para forzar la incorporación;
* no deberán crearse implícitamente reconocimientos, acreditaciones, Pagos, Resultados ni otros hechos posteriores ficticios;
* y deberá conservarse la información funcional necesaria cuando la solicitud no realizada tenga relevancia de trazabilidad conforme a las reglas aplicables.

Este resultado no implica ausencia absoluta de efectos ni una reversión técnica supuesta. No elimina Persona válidamente registrada, Alumno previo o participaciones anteriores. La condición inicial no se comunica completa por un intento que no haya producido una incorporación válida; se conservan los hechos y límites comprobables.

---

### 10.3. Resultados finales del caso

`CU-008` utilizará únicamente los siguientes Resultados finales:

* `Incorporación realizada`;
* `Incorporación no realizada`.

No se establece un Resultado final `Incorporación pendiente` ni `Incorporación indeterminada`.

Cuando para continuar resulte necesario completar previamente otro objetivo funcional, la incorporación permanecerá sin consolidar. Una nueva continuación o reanudación deberá terminar finalmente en uno de los dos Resultados anteriores cuando el caso alcance una conclusión funcional.

El conocimiento del Resultado por el `Usuario` forma parte de la interacción ordinaria actor–Sistema y no implica por sí mismo una `Notificacion` independiente.

---

## 11. Reglas de negocio relacionadas

### 11.1. Reglas directas estructurales

La revisión de `PRC-003` y `DOM-002` determina como reglas directas estructurales de `CU-008`:

* `RN-ALU-013` — Constitución inicial o reutilización de Alumno durante la incorporación válida.
* `RN-ALU-001` — Participación mediante `AlumnoActa`.
* `RN-ALU-002` — Independencia de las participaciones.
* `RN-ALU-003` — Conservación del historial académico.
* `RN-NOR-003` — Conservación de la referencia normativa aplicable.
* `RN-NOR-004` — No retroactividad automática de cambios normativos.
* `RN-NOR-005` — Cumplimiento individual de requisitos.
* `RN-NOR-008` — Comprobación temporal de Prerrequisitos.
* `RN-CAL-001` — Conservación de Fechas funcionales.
* `RN-CAL-002` — Diferenciación entre Fecha funcional y marca temporal técnica.
* `RN-AUD-001` — Conservación del histórico funcional.
* `RN-AUD-002` — Histórico funcional independiente de `Auditoria`.

Estas reglas intervienen en el significado general de la incorporación y del `AlumnoActa`, aunque su aplicación concreta deba interpretarse conforme al contexto funcional de cada solicitud.

### 11.2. Reglas directas condicionadas

Cuando el contexto concreto de incorporación requiera acreditación, conservación documental, comprobación de vigencia, Fecha individual o trazabilidad específica del cumplimiento podrán intervenir:

* `RN-ALU-010` — Acreditación de titulación previa.
* `RN-ALU-011` — Información académica declarada no equivale a acreditación.
* `RN-DOC-001` — Conservación de Documento cuando resulte necesario.
* `RN-DOC-002` — Relación de la evidencia documental con su contexto.
* `RN-DOC-003` — Evidencia válida cuando proceda.
* `RN-DOC-004` — Acreditación de titulaciones previas externas.
* `RN-DOC-005` — Acreditación de requisito médico cuando condicione la incorporación.
* `RN-DOC-006` — Vigencia documental.
* `RN-DOC-008` — Conservación de la evidencia utilizada históricamente.
* `RN-CAL-004` — Fechas individuales cuando correspondan.
* `RN-AUD-006` — Trazabilidad del cumplimiento de requisitos.

La ausencia de una necesidad concreta de acreditación, Documento, vigencia o Fecha individual en una incorporación determinada no elimina la relación funcional de estas reglas con el caso; únicamente determina que su aplicación es condicionada.

### 11.3. Síntesis de reglas directas

`CU-008` mantiene la misma trazabilidad funcional directa establecida por `PRC-003` para el objetivo de incorporación:

**23 reglas de negocio directas**,

compuestas por:

* 12 reglas directas estructurales;
* y 11 reglas directas condicionadas.

No deberán incorporarse como reglas directas aquellas cuyo objeto principal pertenezca al recorrido posterior del `AlumnoActa`, como realización de prácticas, participación en Examen, planificación posterior, economía, comunicación independiente, cierre del Acta, traslado o cambio de titulación.

### 11.4. Papel de `Tipo`

`Tipo` constituye un mecanismo transversal de clasificación del dominio y podrá intervenir en elementos utilizados por `CU-008`, por ejemplo cuando una `Fecha`, un Estado, una función u otro valor requiera clasificación conforme a sus reglas responsables.

Sin embargo, la revisión de la trazabilidad directa de `PRC-003` no identifica `RN-CFG-003`, `RN-CFG-004`, `RN-CFG-005` ni `RN-CFG-006` como reglas directas de la incorporación.

Por tanto, en `CU-008`:

* `Tipo` deberá respetarse cuando un concepto utilizado ya dependa de una clasificación mediante `Tipo`;
* no se gestionará la jerarquía de `Tipo`;
* no se crearán ni modificarán valores de `Tipo` como objetivo de la incorporación;
* y la mera presencia de una clasificación no ampliará artificialmente la responsabilidad del caso.

Esto no reduce la importancia estructural de `Tipo` en el proyecto; únicamente mantiene correctamente separada su responsabilidad transversal de clasificación respecto del objetivo concreto de incorporar un Alumno a un Acta.

### 11.5. Principio de frontera

Las reglas deberán aplicarse conforme al principio:

**la incorporación constituye un `AlumnoActa` válido y comprueba únicamente las condiciones que deban encontrarse resueltas en el momento de incorporación.**

Las reglas cuyo objeto corresponda al recorrido posterior deberán permanecer bajo la responsabilidad de sus procesos y casos de uso correspondientes.

---

## 12. Requisitos funcionales relacionados

### 12.1. Requisito nuclear

`RF-ALU-001 — Mantener las participaciones y el historial académico de un Alumno`.

La incorporación deberá constituir un `AlumnoActa` propio, mantener independiente cada participación y proporcionar el contexto necesario para vincular correctamente los hechos posteriores.

### 12.2. Requisitos directos estructurales

La revisión de `PRC-003` y `RF-000` determina como requisitos directos estructurales:

* `RF-ALU-001` — Constituir y conservar la participación individual mediante `AlumnoActa`.
* `RF-ALU-007` — Constituir o reutilizar Alumno al incorporar a un Acta.
* `RF-NOR-002` — Conservar el contexto normativo histórico aplicable.
* `RF-NOR-003` — Determinar el cumplimiento individual y temporal de los requisitos exigibles.
* `RF-CAL-001` — Representar mediante `Fecha` los hechos temporales funcionales de la incorporación.
* `RF-AUD-001` — Conservar el significado histórico independientemente de `Auditoria`.

### 12.3. Requisitos directos condicionados

Cuando la incorporación dependa de un Prerrequisito, acreditación o evidencia concreta podrán intervenir:

* `RF-ALU-005` — Acreditar una titulación previa cuando constituya un Prerrequisito exigible.
* `RF-DOC-003` — Determinar la evidencia necesaria cuando deba acreditarse un requisito.
* `RF-DOC-004` — Comprobar la vigencia de una acreditación cuando resulte exigible.
* `RF-DOC-006` — Conservar la evidencia que justificó históricamente un cumplimiento.
* `RF-AUD-004` — Conservar evidencia suficiente del cumplimiento utilizado para justificar la incorporación.

### 12.4. Síntesis de requisitos directos

`CU-008` mantiene la trazabilidad funcional directa establecida por `PRC-003`:

**11 requisitos funcionales directos**,

compuestos por:

* 6 requisitos directos estructurales;
* y 5 requisitos directos condicionados.

No todos los requisitos condicionados deberán intervenir en todas las incorporaciones.

### 12.5. Requisitos contextuales especialmente relevantes

Entre otros, deberán utilizarse como frontera o fuente contextual cuando corresponda:

* `RF-ALU-002` — traslado entre Actas;
* `RF-ALU-003` — cambio de titulación;
* `RF-ALU-004` — reconocimiento de antecedentes;
* `RF-TIT-001`, `RF-TIT-002`, `RF-TIT-003` — condiciones y evolución del Titulo;
* `RF-NOR-001`, `RF-NOR-004` — Normativa aplicable y límites de adaptación;
* `RF-DOC-002` — validez contextual del Documento;
* `RF-CAL-003` — planificación o Fechas individuales posteriores;
* `RF-ACT-001`, `RF-ACT-002` — Titulo y condiciones concretas del Acta;
* `RF-SEG-001` — autorización efectiva.

`RF-SEG-001` es especialmente relevante porque la existencia de un `Usuario` no implica autorización suficiente: la capacidad para ejecutar la operación y la validez funcional de la incorporación deberán mantenerse diferenciadas.

No se incorpora un requisito funcional directo específico de gestión de `Tipo`, porque `CU-008` utiliza las clasificaciones que resulten aplicables pero no persigue como objetivo mantener el catálogo jerárquico de `Tipo`.

---

## 13. Procesos relacionados

### 13.1. PRC-003 — Incorporar un Alumno a un Acta

Es el proceso principal del caso.

`CU-008` materializa como objetivo de interacción con el Sistema la incorporación ordinaria de un Alumno a un Acta determinada, sin convertir automáticamente todo el recorrido de `PRC-003` en pasos visibles para el actor.

### 13.2. PRC-002 — Crear y preparar un Acta

`PRC-002` constituye el precedente funcional principal. El Acta deberá encontrarse suficientemente preparada y disponer de sus condiciones concretas antes de que `CU-008` pueda consolidar una incorporación.

`CU-008` utiliza dicho contexto, pero no lo redefine.

### 13.3. PRC-001 — Gestionar las condiciones de un Titulo

Las condiciones generales del Titulo podrán afectar a la incorporación únicamente en la medida en que resulten aplicables al contexto concreto del Acta y deban encontrarse resueltas en el momento de incorporación.

`CU-008` no define ni modifica dichas condiciones.

### 13.4. PRC-004 — Gestionar la realización de una Practica

Una vez constituido el `AlumnoActa`, el Alumno podrá participar posteriormente en las prácticas que correspondan.

`CU-008` no crea `ActaPractica` o participaciones individuales en prácticas ni considera automáticamente satisfecha una exigencia práctica como consecuencia de la incorporación.

### 13.5. PRC-005 — Reconocer antecedentes académicos

`CU-008` podrá consultar reconocimientos anteriores válidos como información o evidencia de su propio contexto; comprobará por separado si acreditan una condición de acceso exigible ahora. No los trasladará automáticamente al contexto nuevo.

Cuando sea necesario un nuevo reconocimiento para producir efectos en el `AlumnoActa` de destino, deberá utilizarse `CU-015/PRC-005` después de constituir ese contexto, sin crearlo implícitamente dentro de `CU-008`.

### 13.6. PRC-006 — Gestionar la participación en una convocatoria de Examen

La incorporación no implica participación en una convocatoria de Examen.

Cuando posteriormente corresponda dicha participación deberá utilizarse `PRC-006` y conservarse diferenciada de la mera existencia de `AlumnoActa`.

### 13.7. PRC-007 — Determinar la situación académica de un AlumnoActa

La incorporación crea el contexto individual que posteriormente podrá ser utilizado por `PRC-007`.

`CU-008` no determina como Resultado propio la situación académica completa o final del Alumno dentro del Acta.

### 13.8. PRC-008 — Trasladar un Alumno entre Actas

La incorporación ordinaria y el traslado deberán mantenerse diferenciados.

Cuando la participación de destino se produzca como consecuencia de un traslado deberá utilizarse el objetivo correspondiente y conservarse la relación histórica mediante `AlumnoActaTraslado`.

### 13.9. PRC-009 — Gestionar un cambio de titulación

Un cambio hacia un Titulo diferente deberá mantener su propio significado funcional y trazabilidad.

`CU-008` no deberá utilizarse para ocultar dicho cambio mediante la creación de un `AlumnoActa` ordinario.

### 13.10. PRC-013 — Acreditar un requisito mediante evidencia

Cuando para decidir la incorporación resulte imprescindible acreditar un requisito mediante evidencia, `CU-008` podrá depender de la capacidad especializada de acreditación regulada por `PRC-013`.

`CU-008` conserva la responsabilidad de decidir si la condición debe encontrarse resuelta para incorporar; `PRC-013` conserva la responsabilidad especializada de determinar, comprobar y conservar la evidencia cuando dicha acreditación sea necesaria.

La existencia de esta relación funcional no establece por sí sola una relación UML `<<include>>` entre casos de uso.

### 13.11. Planificación, economía y comunicaciones posteriores

La existencia del nuevo `AlumnoActa` podrá servir posteriormente como contexto para planificación individual, consecuencias económicas o comunicaciones independientes.

La incorporación no deberá generar automáticamente:

* planificación posterior;
* `ObligacionEconomica`;
* Pago;
* `ApunteContable`;
* `Notificacion`;
* ni otro hecho perteneciente a un proceso especializado,

salvo que el proceso responsable determine expresamente su creación.

### 13.12. PRC-017 — Cerrar un Acta

El cierre del Acta podrá considerar posteriormente los `AlumnoActa` y sus recorridos conforme a las reglas aplicables.

`CU-008` constituye únicamente el contexto individual inicial y no implica cierre ni finalización del recorrido.

---

## 14. Auditoría

`Auditoria` podrá complementar la trazabilidad de actuaciones relevantes realizadas durante la incorporación conforme a las reglas transversales aplicables.

Cuando la actuación se realice mediante una cuenta identificable, el `Usuario` actor podrá quedar asociado a la Auditoria correspondiente. El `Usuario` actor deberá mantenerse diferenciado del Alumno afectado y del `AlumnoActa` auditado, aunque en un recorrido concreto la Persona que utiliza la cuenta coincida con el propio Alumno.

Sin embargo:

**Auditoria no sustituye el histórico funcional.**

Deberá poder reconstruirse funcionalmente, cuando corresponda:

* qué Alumno fue incorporado;
* a qué Acta;
* cuándo;
* bajo qué condiciones;
* qué Prerrequisitos resultaban relevantes;
* qué evidencia justificó su cumplimiento cuando fuera necesario;
* qué contexto normativo resultaba aplicable;
* y cuál fue el Resultado funcional de la solicitud.

No será obligatorio generar una entrada independiente de Auditoria por cada comprobación interna del caso.

La mera existencia de una Auditoria que indique que una comprobación fue realizada no sustituirá la evidencia funcional necesaria cuando dicha evidencia sea requerida para justificar la incorporación.

---

## 15. Notificaciones y comunicaciones

El conocimiento de `Incorporación realizada` o `Incorporación no realizada` por el `Usuario` constituye, con carácter general, una respuesta ordinaria dentro de la interacción actor–Sistema.

No implica por sí mismo:

* `Notificacion` independiente;
* correo electrónico;
* SMS;
* canal externo;
* `PRC-014 — Gestionar una comunicación`;
* ni utilización obligatoria de `PlantillaNotificacion` o `PreferenciaComunicacion`.

Por tanto, `PRC-014` no se considera proceso directo de `CU-008` en el estado actual.

Si una fuente responsable establece posteriormente una comunicación independiente derivada de la incorporación —por ejemplo hacia el Alumno, un tercero u otro destinatario diferente del simple retorno al Usuario solicitante— deberá evaluarse como responsabilidad funcional diferenciada y aplicar el proceso de comunicación correspondiente.

---

## 16. Conceptos del dominio implicados

### 16.1. Conceptos nucleares

Los conceptos nucleares del caso son:

* `Usuario` — identidad de acceso y Actor UML que inicia la interacción en este caso, sin implicar autorización universal;
* `Persona` — identidad personal;
* `Alumno` — condición académica correspondiente de una Persona y sujeto funcional afectado;
* `Acta` — contexto académico concreto de destino;
* `Titulo` — finalidad académica general asociada al Acta;
* `AlumnoActa` — participación individual del Alumno en el Acta y concepto central constituido por la incorporación.

### 16.2. Conceptos condicionantes o de apoyo

Podrán intervenir cuando corresponda:

* `Prerrequisito` — condición que podrá afectar a la incorporación cuando deba estar satisfecha previamente;
* `Documento` — soporte que podrá formar parte de una acreditación o evidencia;
* evidencia — fundamento funcional utilizado para acreditar un requisito cuando resulte necesario;
* reconocimiento — decisión diferenciada que podrá utilizarse cuando ya exista válidamente;
* `Fecha` — representación de hechos temporales funcionales;
* Normativa — fuente de condiciones aplicables;
* autorización efectiva — determinación de seguridad necesaria cuando la operación esté protegida;
* Resultado — consecuencia funcional final del caso, normalizada como `Incorporación realizada` o `Incorporación no realizada`;
* `Auditoria` — mecanismo transversal complementario, no sustituto del histórico funcional.

### 16.3. Papel de `Tipo`

`Tipo` permanece como mecanismo jerárquico general de clasificación del dominio.

En `CU-008` podrá intervenir indirectamente cuando los conceptos utilizados requieran una clasificación mediante `Tipo`, por ejemplo una Fecha, Estado, función o cualquier otra clasificación establecida por sus fuentes responsables.

Su presencia no significa que:

* la incorporación gestione el catálogo de `Tipo`;
* deba crearse un `Tipo` específico por cada diferencia encontrada durante el caso;
* o un concepto con identidad, relaciones, histórico o comportamiento propios pueda sustituirse por `Tipo`.

La responsabilidad estructural y transversal de `Tipo` deberá mantenerse en las fuentes de dominio, reglas, requisitos y diseño responsables, sin convertirla artificialmente en objetivo propio de `CU-008`.

### 16.4. Criterio de representación posterior

La aparición de estos conceptos en `CU-008` no obliga a convertirlos posteriormente, de forma automática, en:

* actores UML;
* lifelines;
* clases;
* servicios;
* componentes;
* tablas;
* atributos;
* ni operaciones.

Cada representación posterior deberá justificarse conforme a la responsabilidad documental y al nivel de diseño correspondiente.

---

## 17. Relaciones con otros casos de uso

### 17.1. Criterio general

Las relaciones de `CU-008` con otros casos de uso deberán distinguir entre:

* relación funcional o documental;
* frontera semántica;
* secuencia posible entre objetivos;
* utilización de un Resultado previo;
* y relación UML formal.

La existencia de procesos, requisitos, reglas o conceptos compartidos no establece por sí sola una relación UML `<<include>>`, `<<extend>>` o generalización.

### 17.2. CU-006 — Trasladar un Alumno entre Actas

`CU-006 — Trasladar un Alumno entre Actas` y `CU-008 — Incorporar un Alumno a un Acta` representan objetivos diferentes.

`CU-008` constituye una incorporación ordinaria sin antecedente de traslado que deba conservarse como parte del significado del hecho.

`CU-006` crea una participación de destino como consecuencia de un traslado y conserva la relación histórica con la participación de origen mediante `AlumnoActaTraslado`.

Por tanto, la relación actual es de:

* frontera funcional;
* exclusión semántica según el hecho realmente solicitado;
* posible derivación hacia el objetivo correcto;
* y trazabilidad documental.

No se establece relación UML `<<include>>`, `<<extend>>` ni generalización entre ambos casos.

### 17.3. CU-007 — Cambiar de titulación

`CU-007 — Cambiar de titulación` y `CU-008 — Incorporar un Alumno a un Acta` representan igualmente objetivos autónomos.

Un cambio de titulación podrá producir posteriormente una participación del Alumno en una Acta del nuevo Titulo, pero dicha consecuencia no convierte la incorporación ordinaria en parte obligatoria de todo cambio de titulación ni convierte todo `AlumnoActa` nuevo en un cambio de titulación.

La relación actual es de:

* frontera funcional;
* posible consecuencia posterior;
* exclusión semántica cuando la actuación posee significado propio de cambio de titulación;
* y trazabilidad documental.

No se establece relación UML `<<include>>`, `<<extend>>` ni generalización entre ambos casos.

### 17.4. Acreditación, reconocimiento y otros objetivos relacionados

Cuando una incorporación dependa de una acreditación, reconocimiento u otro objetivo funcional todavía no resuelto, `CU-008` no deberá absorber artificialmente dicho comportamiento.

La necesidad condicionada de utilizar un comportamiento especializado no establece automáticamente una relación UML entre casos de uso. La relación exacta solo deberá incorporarse al modelo si existe posteriormente un caso de uso autónomo y se cumplen los criterios de `CU-000` para `<<include>>` o `<<extend>>`.

### 17.5. Dictamen UML actual

Después de revisar las fronteras funcionales y los criterios de `CU-000`, no se identifica actualmente ninguna relación UML obligatoria de:

* `<<include>>`;
* `<<extend>>`;
* generalización;
* ni otra dependencia entre casos de uso.

La ausencia de dichas relaciones no elimina las relaciones funcionales y documentales descritas anteriormente.

**dictamen actual de relaciones UML = ninguna relación obligatoria identificada.**

---

## 18. Correspondencia UML canónica

### 18.0. Criterio de separación canónico–implementación

Esta sección conserva la identidad, actores, asociaciones, Documentation y justificación de las representaciones UML del caso. Las instrucciones operativas de construcción pertenecen a la documentación de trabajo. Los diagramas complementan el significado funcional; su construcción no acredita implementación o ejecución de software.

---

### 18.1. Representación como Use Case

`CU-008 — Incorporar un Alumno a un Acta`

deberá corresponder en Visual Paradigm 17 a un único elemento UML:

`Use Case`.

**Name**

`Incorporar un Alumno a un Acta`

**Documentation**

`Permite a un Usuario solicitar la incorporación de un Alumno a un Acta válida y preparada, constituyendo mediante AlumnoActa el contexto individual de participación necesario para desarrollar y conservar posteriormente su recorrido académico, comprobando únicamente las condiciones que deban encontrarse resueltas en el momento de incorporación y preservando el significado histórico de dicha participación.`

El elemento deberá mantener identidad única y reutilizarse en todas las vistas UML en las que posteriormente resulte pertinente.

### 18.2. Actor principal

Deberá reutilizarse el Actor UML canónico:

`Usuario`.

**Name**

`Usuario`

**Documentation**

`Actor funcional externo que interactúa con el Sistema mediante una identidad de acceso cuando el objetivo representado requiere su participación directa, manteniéndose diferenciado de la Persona, de los papeles funcionales que pueda desempeñar y de la autorización efectiva aplicable a cada actuación.`

La Documentation canónica del Actor procede de `CU-000`, deberá permanecer estable y no redefinirse específicamente para este caso de uso.

La utilización del Actor UML `Usuario` en este caso responde a que el objetivo puede ser solicitado mediante una identidad de acceso por Personas que actúen en contextos distintos —incluido el propio Alumno, un Instructor, un Gestor u otra función permitida— sin que dichas condiciones deban convertirse automáticamente en actores distintos para la misma interacción.

### 18.3. Asociación principal

Cuando el caso se represente en un Use Case Diagram deberá existir una asociación entre:

`Usuario`

y:

`Incorporar un Alumno a un Acta`.

**Documentation**

`El Usuario solicita la incorporación de un Alumno a un Acta determinada y recibe el Resultado funcional correspondiente; la identidad de acceso utilizada no implica autorización universal ni sustituye las condiciones funcionales necesarias para constituir AlumnoActa.`

La asociación:

* representa participación externa en el caso;
* no representa autorización;
* no representa secuencia temporal;
* no representa dependencia técnica;
* y no introduce por sí misma relaciones con otros casos de uso.

### 18.4. Alumno en UML

`Alumno` no deberá añadirse automáticamente como actor secundario.

Constituye el sujeto funcional afectado y un concepto del dominio. En un recorrido concreto la Persona que utiliza el `Usuario` podrá coincidir con el propio Alumno, pero dicha coincidencia no exige una segunda asociación UML con `Alumno`.

Solo deberá representarse `Alumno` como actor diferenciado si una fuente funcional posterior demuestra una interacción externa propia y distinta dentro del objetivo.

### 18.5. Use Case Diagram

No se justifica actualmente un Use Case Diagram exclusivo para `CU-008`.

El Use Case UML deberá existir como elemento reutilizable y podrá incorporarse posteriormente a una vista académica, por grupo funcional, por actor o por contexto cuando dicha vista aporte comprensión suficiente.

Esta decisión es especialmente compatible con la planificación posterior de una primera vista académica que reúna varios casos de uso suficientemente maduros.

**UCD individual exclusivo = no necesario actualmente.**

### 18.6. Evaluación de Activity Diagram

La necesidad de Activity Diagram ha sido evaluada formalmente conforme a:

`DA-000 — Marco de diagramas de actividad`.

El caso contiene varias decisiones funcionales relevantes relativas a:

* identificación de la solicitud y del contexto de acceso;
* autorización efectiva;
* identificación del Alumno y del Acta;
* disponibilidad del Acta para nuevas incorporaciones;
* determinación de las condiciones exigibles en el momento de incorporación;
* diferenciación frente a condiciones pertenecientes a fases posteriores;
* Prerrequisitos;
* utilización de información previa válida;
* necesidad de acreditación o comprobación previa cuando corresponda y frontera con reconocimientos del contexto posterior;
* Fechas funcionales;
* duplicidad funcional de `AlumnoActa`;
* frontera con traslado, cambio de titulación, rectificación, continuación u otro objetivo distinto;
* coherencia e histórico funcional del nuevo contexto individual;
* y terminación mediante `Incorporación realizada` o `Incorporación no realizada`.

La representación gráfica aporta valor suficiente para visualizar:

* el recorrido ordinario de éxito;
* las terminaciones anticipadas;
* las decisiones que impiden consolidar;
* la continuidad cuando una condición pertenece realmente a fases posteriores;
* las derivaciones hacia objetivos funcionales responsables;
* las convergencias previas a la constitución de `AlumnoActa`;
* y la separación entre solicitud, autorización, validez funcional y Resultado.

Por tanto:

**evaluación formal conforme a DA-000 = realizada.**

**Activity Diagram = justificado.**

**documento derivado = `DA-007 — Incorporar un Alumno a un Acta`.**

**nivel adoptado = funcional o conceptual.**

La numeración `DA-007` corresponde únicamente al siguiente identificador disponible de la familia `DA` y no implica correspondencia numérica obligatoria con `CU-008`.

La construcción material de `DA-007` se ha completado manteniendo `CU-008` como fuente funcional principal y `PRC-003` como proceso principal relacionado, sin transformar mecánicamente cada paso textual en una `Action`.

DA-007 representa el recorrido de incorporación, incluida la constitución inicial o reutilización de Alumno. La copia del caso de uso no incorpora por sí sola el archivo del diagrama ni acredita un nuevo contraste material.

### 18.7. Evaluación de Sequence Diagram

En el estado actual no se identifica una necesidad suficiente para crear inmediatamente un Sequence Diagram propio de `CU-008`.

El objetivo mantiene una interacción externa principal entre `Usuario` y Sistema, y las comprobaciones internas documentadas no exigen todavía distinguir mediante secuencia temporal varios participantes conceptuales autónomos para comprender correctamente el comportamiento.

La futura descomposición de responsabilidades del ámbito académico podrá aportar nueva evidencia. Si posteriormente aparecen responsabilidades dinámicas diferenciadas cuya colaboración temporal necesite explicitarse, deberá reevaluarse la creación de un Sequence Diagram conforme a `DS-000`.

**evaluación DS actual = no necesario.**

### 18.8. Independencia respecto del modelo estructural

La creación futura del elemento Use Case en Visual Paradigm 17 no dependerá de disponer previamente de todos los atributos, métodos o asociaciones del modelo de clases.

Tampoco la aparición en este caso de `AlumnoActa`, `Fecha`, `Tipo`, `Documento`, `Auditoria` u otros conceptos obliga a crear de forma automática las clases, operaciones o componentes técnicos correspondientes.

---

## 19. Criterios de aceptación

**Revisión de ampliación 1.2 completada:** 22 criterios locales reevaluados conformes, con la precisión del criterio 3 y evidencia actual en §24. Las matrices históricas no sustituyen esta revisión.


El caso se considerará funcionalmente bien definido cuando, al menos:

1. un `Usuario` pueda iniciar una solicitud suficientemente identificable de incorporación;
2. la identidad de acceso, la función de la Persona, la autorización efectiva y la validez funcional permanezcan diferenciadas;
3. permita identificar inequívocamente la Persona y el Acta, y reutilizar Alumno o constituir su condición inicial con la incorporación válida durante el recorrido;
4. el Acta se encuentre suficientemente preparada y admita la incorporación antes de consolidarla;
5. se mantengan diferenciados Persona, Alumno y `AlumnoActa`;
6. se determine únicamente qué condiciones afectan realmente al momento de incorporación;
7. los Prerrequisitos exigibles se comprueben conforme al contexto temporal aplicable;
8. la información declarada no sustituya acreditación formal cuando esta sea obligatoria;
9. un reconocimiento inexistente no se genere implícitamente;
10. las Fechas funcionales no se sustituyan por marcas temporales técnicas;
11. no se cree un `AlumnoActa` duplicado para la misma participación funcional;
12. un traslado no se represente como incorporación ordinaria;
13. un cambio de titulación no se represente como incorporación ordinaria;
14. el `AlumnoActa` resultante represente una participación funcional y no una mera relación técnica;
15. el contexto inicial sea suficiente sin duplicar indiscriminadamente otros conceptos;
16. la incorporación sea coherente con el Alumno, Acta, condiciones, Fechas y Normativa aplicables;
17. las participaciones anteriores del Alumno permanezcan inalteradas;
18. se conserve suficiente histórico funcional para reconstruir la incorporación;
19. `Auditoria` no sustituya dicho histórico ni la evidencia funcional exigible;
20. la incorporación no genere automáticamente prácticas, convocatorias de Examen, Resultados, situación académica final, hechos económicos, planificación, comunicaciones independientes u otros hechos posteriores;
21. el resultado final sea exclusivamente `Incorporación realizada` o `Incorporación no realizada`;
22. y el Resultado sea comprensible para el `Usuario` sin convertir su recepción ordinaria en una `Notificacion` independiente.

Al comprobar las condiciones exigibles se aplica el contrato central de Configuracion de DOM-003 §12 y RF-CFG-004/009: disponibilidad no equivale a permiso, false/cero no equivalen a ausencia y dato inválido no activa un fallback silencioso. Las obligaciones independientes conservan su exigencia. Los escenarios y resultados de ejecución se registran aparte.

---

## 20. Cuestiones abiertas y estado funcional

CU-008 mantiene su identidad y estado Consolidado. El actor externo es Usuario; la constitución inicial exige las facultades específicas descritas en §3. Los únicos resultados finales son Incorporación realizada e Incorporación no realizada, con sus hechos y límites.

Alta académica previa y autoservicio autorizado conservan su alcance pendiente de definición y no están habilitados por este recorrido. La evolución técnica de persistencia o comunicación no se deduce de los conceptos funcionales. Los criterios de aceptación de §19 definen condiciones a comprobar; su presencia no acredita una aplicación ejecutada o pruebas superadas.

### 20.1. Accesos a las fuentes incluidas

- [PRC-000 — Marco y catálogo](../../04-procesos/PRC-000-Marco-y-Catalogo-de-Procesos.md).
- [PRC-002 — Crear y preparar un Acta](../../04-procesos/PRC-002-Crear-y-Preparar-un-Acta.md).
- [PRC-003 — Incorporar un Alumno a un Acta](../../04-procesos/PRC-003-Incorporar-un-Alumno-a-un-Acta.md).
- [RF-000 — Requisitos funcionales](../../03-requisitos/RF-000-Marco-y-Catalogo-de-Requisitos-Funcionales.md).
- [DOM-002 — Reglas de negocio](../../02-dominio/DOM-002-Reglas-Negocio-Dominio.md).
- [DOM-003 — Modelo conceptual](../../02-dominio/DOM-003-Modelo-Conceptual-Dominio.md).

---

