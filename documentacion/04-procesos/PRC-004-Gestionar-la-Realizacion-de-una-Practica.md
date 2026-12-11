# PRC-004 — Gestionar la realización de una Practica

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Gestionar la realización de una Practica |
| **Identificador** | `PRC-004` |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-21 |
| **Última revisión** | 2026-09-15 |
| **Descripción** | Define el proceso mediante el que se gestiona una realización concreta de Practica y, cuando corresponda, las participaciones individuales de los `AlumnoActa` mediante `AlumnoActaPractica`, conservando las condiciones, participantes, Fechas y Resultados aplicables. |
| **Documentos relacionados** | `PRC-000` · `PRC-001` · `PRC-002` · `PRC-003` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `PRC-000` · `PRC-001` · `PRC-002` · `PRC-003` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | Practica, TituloPractica, ActaPractica, AlumnoActaPractica, AlumnoActa, Acta, Instructor, Resultado, realización, satisfacción, histórico funcional |

---

## Índice

1. [Propósito](#1-propósito)
2. [Alcance](#2-alcance)
3. [Objetivo del proceso](#3-objetivo-del-proceso)
4. [Inicio](#4-inicio)
5. [Resultado](#5-resultado)
6. [Participantes](#6-participantes)
7. [Información y conceptos implicados](#7-información-y-conceptos-implicados)
8. [Actividades principales](#8-actividades-principales)
9. [Decisiones y condiciones](#9-decisiones-y-condiciones)
10. [Excepciones](#10-excepciones)
11. [Requisitos funcionales relacionados](#11-requisitos-funcionales-relacionados)
12. [Reglas de negocio relacionadas](#12-reglas-de-negocio-relacionadas)
13. [Procesos relacionados](#13-procesos-relacionados)
14. [Trazabilidad e histórico funcional](#14-trazabilidad-e-histórico-funcional)
15. [Resultado consolidado del proceso](#15-resultado-consolidado-del-proceso)
16. [Referencias](#16-referencias)

---

## 1. Propósito

El propósito de `PRC-004` es describir el recorrido funcional mediante el que se gestiona la realización concreta de una Practica por un Alumno dentro del contexto de un Acta determinada.

La realización deberá interpretarse a partir de la participación concreta del Alumno representada mediante:

`AlumnoActa`.

`PRC-004` deberá mantener diferenciados:

* la definición general de una Practica;
* la exigencia de dicha Practica para un Titulo mediante `TituloPractica`;
* la previsión o aplicación de la Practica dentro de un Acta;
* la realización concreta de la Practica por un Alumno;
* la intervención del Instructor cuando corresponda;
* la planificación de la actividad;
* los Resultados o evidencias que puedan derivarse de ella;
* y la determinación posterior de si la condición académica correspondiente puede considerarse satisfecha.

La existencia de una Practica no deberá implicar por sí misma que dicha Practica sea exigible para todos los Títulos.

Del mismo modo, la existencia de un `TituloPractica` no deberá implicar que un Alumno concreto haya realizado o satisfecho dicha Practica.

`PRC-004` deberá gestionar el hecho individual de realización conservando el contexto necesario para poder interpretar posteriormente:

* qué Alumno realizó la Practica;
* dentro de qué `AlumnoActa`;
* qué Practica realizó;
* a qué exigencia académica correspondía cuando resulte aplicable;
* cuándo se realizó;
* bajo qué condiciones;
* qué participantes intervinieron;
* y qué hechos funcionales resultaron de dicha realización.

---

## 2. Alcance

### 2.1. Incluido en el proceso

El proceso comprende, cuando corresponda:

* identificación del `AlumnoActa`;
* identificación de la Practica que se pretende realizar;
* determinación del contexto académico en el que se realiza;
* comprobación de que la Practica resulta aplicable al recorrido correspondiente;
* identificación del `TituloPractica` relacionado cuando resulte exigible para el Titulo;
* determinación de las condiciones concretas aplicables a la realización;
* identificación del Instructor o participantes responsables cuando corresponda;
* determinación de las Fechas funcionales relacionadas con la realización;
* registro del hecho individual de realización;
* conservación de la relación entre la realización y el `AlumnoActa`;
* conservación de la relación con la Practica correspondiente;
* comprobación de coherencia de la realización;
* y conservación del histórico funcional necesario para interpretar posteriormente dicho hecho.

El proceso deberá utilizar el contexto previamente establecido mediante:

* `PRC-001 — Gestionar las condiciones de un Titulo`;
* `PRC-002 — Crear y preparar un Acta`;
* y `PRC-003 — Incorporar un Alumno a un Acta`.

---

### 2.2. Fuera del proceso

No pertenece directamente a `PRC-004`:

* definir una nueva Practica;
* determinar con carácter general qué prácticas exige un Titulo;
* crear o modificar un `TituloPractica` como condición general del Titulo;
* crear o preparar el Acta;
* incorporar inicialmente el Alumno al Acta;
* crear una nueva Persona para representar una realización;
* crear un nuevo Alumno para representar una realización;
* reconocer automáticamente antecedentes académicos;
* gestionar como realización actual una Practica previamente reconocida;
* determinar con carácter general la situación académica completa del `AlumnoActa`;
* gestionar la participación en una convocatoria de Examen;
* modificar las condiciones generales del Titulo;
* redefinir las condiciones concretas del Acta;
* ni cerrar el Acta.

Estas responsabilidades pertenecen a otros procesos o ámbitos funcionales del catálogo.

---

### 2.3. Practica, TituloPractica, ActaPractica y AlumnoActaPractica

Deberán mantenerse diferenciados:

**Practica**

Representa el concepto general de actividad práctica existente dentro del dominio.

**TituloPractica**

Representa la exigencia o condición mediante la que una Practica forma parte de las condiciones aplicables a un Titulo.

**ActaPractica**

Representa una realización concreta de Practica cuando dicha realización necesita identidad funcional propia.

Cuando existan participaciones individuales mediante `AlumnoActaPractica`, deberá existir necesariamente el `ActaPractica` correspondiente.

**AlumnoActaPractica**

Representa la participación individual de un `AlumnoActa` dentro del `ActaPractica` correspondiente.

La existencia de una Practica no deberá implicar automáticamente la existencia de un `TituloPractica`.

La existencia de un `TituloPractica` tampoco deberá implicar automáticamente la existencia de un `ActaPractica`, de un `AlumnoActaPractica` ni la satisfacción de la condición correspondiente.

Cada concepto deberá conservar su significado y responsabilidad funcional propios.

---

### 2.4. Realización y satisfacción

La realización de una Practica y la satisfacción de una condición académica deberán mantenerse conceptualmente diferenciadas.

El hecho de que un Alumno haya participado o realizado una actividad práctica no deberá implicar automáticamente que:

* la Practica haya sido superada;
* la condición correspondiente del Titulo haya quedado satisfecha;
* exista un Resultado favorable;
* se hayan satisfecho otras prácticas relacionadas;
* ni pueda determinarse por ese único hecho la situación académica completa del `AlumnoActa`.

Cuando la satisfacción dependa de condiciones adicionales, Resultados, validaciones o decisiones posteriores, estas deberán conservar su significado funcional propio.

---

### 2.5. Realización y reconocimiento de antecedentes

Una realización efectiva de Practica dentro del recorrido del `AlumnoActa` deberá mantenerse diferenciada del reconocimiento de una Practica, actividad o antecedente realizado previamente.

Cuando un antecedente anterior pueda satisfacer una condición sin necesidad de realizar nuevamente la Practica, deberá utilizarse:

`PRC-005 — Reconocer antecedentes académicos`.

`PRC-004` no deberá crear una realización ficticia para representar una Practica que realmente haya sido satisfecha mediante reconocimiento.

La realización efectiva y el reconocimiento deberán conservar su procedencia e histórico funcional propios.

---

## 3. Objetivo del proceso

El objetivo de `PRC-004` es:

**gestionar una realización concreta de Practica dentro del contexto de un Acta y registrar mediante `AlumnoActaPractica` la participación individual del `AlumnoActa`, conservando las condiciones aplicables y el Resultado cuando corresponda.**

El proceso deberá permitir diferenciar suficientemente:

* la Practica como concepto general;
* la exigencia académica representada mediante `TituloPractica`;
* la realización concreta representada mediante `ActaPractica`;
* la participación individual representada mediante `AlumnoActaPractica`;
* y la posible satisfacción del `TituloPractica` para el `AlumnoActa`.

Cuando la realización necesite identidad funcional propia deberá quedar representada mediante `ActaPractica`.

La participación individual de un `AlumnoActa` en dicha realización deberá quedar representada mediante `AlumnoActaPractica`.

Cuando la actividad sea evaluable o resulte necesario para interpretar posteriormente la situación académica, `AlumnoActaPractica` deberá poder conservar el Resultado correspondiente.

La realización deberá respetar las condiciones que resulten aplicables en su contexto.

---

## 4. Inicio

`PRC-004` podrá iniciarse cuando exista la necesidad de gestionar una realización concreta de Practica dentro del contexto de un Acta.

Para iniciar el proceso deberá poder determinarse suficientemente:

* el Acta correspondiente;
* la Practica que se pretende realizar;
* el contexto concreto aplicable;
* y, cuando se gestione una participación individual, el `AlumnoActa` correspondiente.

Cuando la Practica forme parte de las condiciones de obtención del Titulo deberá poder identificarse el `TituloPractica` que represente dicha exigencia.

La existencia de `TituloPractica` no deberá implicar por sí sola que exista todavía una realización concreta.

La existencia de una planificación previa tampoco deberá interpretarse automáticamente como realización efectiva de la Practica.

---

## 5. Resultado

El resultado normal de `PRC-004` será:

**una realización concreta de Practica suficientemente identificada y contextualizada y, cuando exista participación individual, un `AlumnoActaPractica` que represente dicha participación y conserve el Resultado cuando corresponda.**

El resultado deberá permitir relacionar, cuando resulte aplicable:

`Practica`

→

`ActaPractica`

→

`AlumnoActaPractica`

←

`AlumnoActa`

Cuando la Practica corresponda a una exigencia académica del Titulo deberá poder relacionarse además con el `TituloPractica` aplicable sin confundir:

* la exigencia;
* la realización;
* la participación;
* y la satisfacción individual.

La realización material, su validez funcional, su situación posterior y los efectos académicos o administrativos que produzca deberán poder mantenerse diferenciados. Un hecho efectivamente ocurrido no deberá desaparecer del histórico por una invalidación, anulación, rectificación, desactivación o cambio posterior de condiciones.

La finalización de `PRC-004` no deberá implicar automáticamente:

* que cualquier `TituloPractica` quede satisfecho;
* que todas las prácticas exigidas al Alumno estén satisfechas;
* que cualquier antecedente previo haya sido reconocido;
* que el Alumno haya superado otras actividades académicas;
* que se encuentre satisfecho el conjunto de requisitos del Titulo;
* ni que pueda determinarse por este único hecho la situación académica final del `AlumnoActa`.

---

## 6. Participantes

### 6.1. Participante responsable

La gestión de la realización deberá ser realizada por un participante con responsabilidad suficiente para las operaciones correspondientes.

La autorización efectiva deberá determinarse mediante las reglas de seguridad aplicables.

La autorización para ejecutar una operación y la validez funcional de la realización deberán mantenerse diferenciadas.

`PRC-004` no deberá utilizar un Rol técnico como sustituto de las funciones académicas o de dominio desempeñadas por los participantes.

---

### 6.2. AlumnoActa

`AlumnoActa` constituye el contexto individual al que deberá asociarse la participación del Alumno en la Practica.

Los hechos de la realización individual no deberán mantenerse únicamente en Alumno.

La participación deberá corresponder al `AlumnoActa` concreto dentro del que se produce.

Un mismo Alumno podrá disponer de distintas participaciones académicas y las realizaciones pertenecientes a una de ellas no deberán trasladarse automáticamente a otra.

Las condiciones y circunstancias individuales del `AlumnoActa` podrán cambiar durante toda la vida del Acta. No deberán considerarse definitivamente determinadas en el momento de incorporación del Alumno. Cuando una circunstancia sobrevenida afecte a una Practica concreta deberá evaluarse en el momento funcional correspondiente.

La imposibilidad o decisión de no asistir a una realización prevista no implicará por sí sola baja del Acta ni pérdida de la Practica exigida. El Alumno podrá realizarla posteriormente en otra realización cuando resulte permitido y continúe siendo aplicable.

---

### 6.3. Alumno

El Alumno deberá interpretarse a través del `AlumnoActa` que corresponda a la participación concreta.

`PRC-004` no deberá crear una nueva identidad de Alumno para representar una nueva realización.

La identidad del Alumno y su participación concreta mediante `AlumnoActa` deberán mantenerse diferenciadas.

---

### 6.4. Instructor

Cuando las condiciones de realización exijan la intervención de uno o varios Instructores deberá poder determinarse qué Instructor participa en la realización.

La intervención del Instructor deberá respetar las condiciones aplicables a la Practica.

Cuando resulte exigible una determinada:

* titulación;
* habilitación;
* certificación;
* autorización;
* formación;
* capacitación;
* vigencia;
* ámbito;
* o cualquier otra condición

para actuar como Instructor en la Practica, dicha condición deberá encontrarse satisfecha en el momento correspondiente.

Una capacitación válida para otra Practica, Titulo, actividad o ámbito no deberá considerarse automáticamente válida para la realización actual.

---

### 6.5. Acta

El Acta proporciona el contexto académico general dentro del que se desarrolla la realización.

`PRC-004` deberá utilizar las condiciones concretas previamente consolidadas para el Acta.

No deberá:

* modificar el Titulo del Acta;
* redefinir sus condiciones generales;
* modificar su Normativa aplicable;
* ni reconstruir arbitrariamente su contexto histórico.

---

### 6.6. Empresa y Centro

La Empresa responsable y los Centros participantes podrán formar parte del contexto organizativo de la Practica cuando corresponda.

Su intervención podrá afectar, entre otros aspectos, a:

* organización;
* lugar de realización;
* recursos;
* participantes;
* condiciones adicionales permitidas;
* o planificación.

`PRC-004` no deberá modificar las relaciones organizativas generales del Acta únicamente para registrar una realización.

---

### 6.7. Otros participantes y recursos

Según las condiciones aplicables, la realización podrá requerir otros participantes, lugares o recursos.

Podrán intervenir, cuando corresponda:

* `LugarPractica`;
* Buque;
* Vehiculo;
* Remolque;
* otros Recursos;
* Desplazamiento;
* planificación;
* y demás elementos necesarios para la realización.

Su mera disponibilidad no deberá implicar que sean válidos para cualquier Practica.

Cada elemento deberá cumplir las condiciones que resulten aplicables a la realización concreta.

---

## 7. Información y conceptos implicados

### 7.1. Practica

`Practica` representa el concepto general de actividad práctica existente dentro del dominio.

La existencia de una Practica no deberá implicar:

* que sea obligatoria para todos los Títulos;
* que se encuentre prevista en todas las Actas;
* que haya sido realizada;
* ni que un Alumno la haya satisfecho.

La obligatoriedad para un Titulo deberá determinarse mediante `TituloPractica`.

---

### 7.2. TituloPractica

`TituloPractica` representa la exigencia mediante la que una Practica forma parte de las condiciones de obtención de un Titulo.

Deberán mantenerse diferenciados:

`Practica`

→ concepto general.

`TituloPractica`

→ Practica exigida y condiciones aplicables dentro de un Titulo.

`ActaPractica`

→ realización concreta de la Practica.

`AlumnoActaPractica`

→ participación individual de un `AlumnoActa` en dicha realización.

La existencia de `TituloPractica` no deberá implicar que la Practica haya sido realizada.

---

### 7.3. ActaPractica

`ActaPractica` representa una realización concreta de Practica cuando dicha realización necesite identidad funcional propia.

Deberá permitir situar las participaciones individuales dentro de la realización correspondiente.

Una misma Practica general podrá disponer de distintas realizaciones concretas sin que estas deban confundirse entre sí.

`ActaPractica` deberá conservar o permitir interpretar suficientemente el contexto de su realización.

Podrán resultar relevantes, cuando corresponda:

* el Acta;
* la Practica;
* las Fechas funcionales;
* el LugarPractica;
* los Instructores;
* los recursos;
* la duración;
* la planificación;
* la Normativa;
* los Desplazamientos;
* y demás condiciones aplicables.

Cuando una realización disponga de participaciones individuales mediante `AlumnoActaPractica`, deberá existir necesariamente el `ActaPractica` correspondiente.

En consecuencia, la participación individual constituye uno de los supuestos en los que la realización necesita identidad funcional propia.

No deberá existir un `AlumnoActaPractica` sin el `ActaPractica` que identifique la realización concreta a la que pertenece.

---

### 7.4. AlumnoActaPractica

`AlumnoActaPractica` representa la participación individual de un `AlumnoActa` en un `ActaPractica`.

Constituye el concepto central para registrar el hecho individual de realización.

Deberá permitir determinar:

* qué `AlumnoActa` participa;
* en qué `ActaPractica`;
* qué Practica se está realizando;
* y, cuando corresponda, qué Resultado se obtiene.

`AlumnoActaPractica` no deberá confundirse con:

* Alumno;
* `AlumnoActa`;
* `ActaPractica`;
* `TituloPractica`;
* ni Resultado.

Cada concepto deberá mantener su responsabilidad funcional propia.

---

### 7.5. Resultado

Cuando la Practica sea evaluable o el Resultado resulte necesario para interpretar la situación académica, la participación individual deberá poder conservar el Resultado correspondiente.

El Resultado deberá quedar relacionado con la participación del `AlumnoActa` a la que pertenece.

La mera participación en la Practica no deberá interpretarse automáticamente como Resultado favorable.

La ausencia de necesidad de evaluación tampoco deberá obligar artificialmente a crear un Resultado cuando el dominio no lo requiera.

---

### 7.6. Satisfacción de TituloPractica

Un `TituloPractica` solo deberá considerarse satisfecho para un `AlumnoActa` cuando exista fundamento funcional suficiente.

La satisfacción podrá acreditarse, según corresponda, mediante:

* un `AlumnoActaPractica` válido;
* o un antecedente reconocido que permita acreditar la satisfacción de la Practica exigida.

No deberá confundirse:

`TituloPractica → qué se exige`

con:

`AlumnoActaPractica o antecedente reconocido → qué permite acreditar la satisfacción para un AlumnoActa`.

Una participación práctica no deberá considerarse automáticamente válida para satisfacer cualquier `TituloPractica`.

Deberá comprobarse su correspondencia y las condiciones aplicables.

---

### 7.7. Condiciones de realización

Una Practica deberá realizarse respetando las condiciones que le resulten aplicables.

Según el contexto, las condiciones podrán afectar a:

* Instructor;
* capacitación del Instructor;
* `LugarPractica`;
* Buque;
* duración;
* recursos;
* planificación;
* Normativa;
* Vehiculo;
* Remolque;
* Desplazamiento;
* Fechas;
* y demás condiciones exigibles.

No todas estas condiciones deberán intervenir necesariamente en todas las prácticas.

Deberán determinarse únicamente las que resulten aplicables a la realización concreta. Para cada condición deberá poder distinguirse, cuando resulte necesario, su sujeto funcional, responsable, momento de exigibilidad, mecanismo de comprobación y efecto de incumplimiento.

Las condiciones individuales del `AlumnoActa` deberán poder reevaluarse cuando cambien durante el Acta. Una condición pendiente no deberá bloquear automáticamente la realización si puede satisfacerse posteriormente conforme a las reglas aplicables.

También deberán poder contemplarse condiciones relacionadas con documentación, autorizaciones, seguros, obligaciones económicas, Pagos, comunicaciones administrativas y demás actuaciones preparatorias cuando resulten necesarias.

---

### 7.8. Instructor y capacitación

Cuando una Practica exija Instructor deberá comprobarse que su participación resulte válida para el contexto correspondiente.

Cuando exista una capacitación exigible deberá comprobarse:

* su existencia;
* su vigencia;
* el ámbito en el que resulta válida;
* la Practica o clasificación para la que habilita;
* el Titulo cuando resulte relevante;
* la Normativa aplicable;
* y demás condiciones necesarias.

La existencia general de la condición de Instructor no deberá implicar capacidad automática para dirigir cualquier Practica.

---

### 7.9. LugarPractica

El Centro aplicable al Acta constituye la referencia habitual de ubicación del curso. No deberán identificarse aulas, salas u otros espacios internos del Centro únicamente para reflejar la decisión puntual de dónde se desarrolla una actividad dentro de sus instalaciones.

Cuando la Practica requiera una ubicación funcional específica deberá poder identificarse el `LugarPractica` correspondiente. Una ActaPractica ordinaria podrá disponer de `0..1` LugarPractica específico; si no existe, se tomará como referencia el Centro aplicable al Acta. La ausencia de LugarPractica específico no implicará ausencia de ubicación.

Cuando exista LugarPractica deberán distinguirse, cuando resulte aplicable, el lugar compatible, previsto, asignado o reservado, comunicado y efectivamente utilizado. El lugar deberá cumplir las condiciones que resulten exigibles para la realización. La mera existencia de un Centro, dirección, instalación u otro lugar físico no deberá implicar automáticamente que sea válido como `LugarPractica`.

La naturaleza de LugarPractica podrá clasificarse mediante `Tipo` cuando resulte necesario, sin crear subclases específicas por clase de lugar.

Una Acta podrá contener varias ActaPractica desarrolladas en lugares específicos diferentes y un mismo LugarPractica podrá intervenir en múltiples realizaciones. La previsión, asignación o comunicación de un lugar no demostrará por sí sola que la actividad se haya realizado allí.

Cuando una única ActaPractica necesite conservar varios lugares o partes diferenciadas, podrá recurrirse a TramoActaPractica para conservar el lugar de cada parte sin convertir la relación ordinaria ActaPractica—LugarPractica en N:M ni imponer dicha subdivisión al resto de realizaciones.

---

### 7.10. Buque y otros recursos

Cuando una Practica necesite Buque u otros Recursos deberá poder determinarse cuáles intervienen en la realización.

Su utilización deberá respetar las condiciones aplicables.

Cuando intervengan como recursos logísticos podrán resultar necesarios, entre otros:

* Vehiculo;
* Remolque;
* equipamiento;
* instalaciones;
* u otros Recursos.

La asignación o utilización deberá conservar su significado funcional sin convertir `PRC-004` en el proceso general de gestión de recursos.

---

### 7.11. Desplazamiento

Cuando la realización requiera transportar personas o recursos podrá resultar necesario un Desplazamiento.

La existencia de una Practica no deberá implicar automáticamente la existencia de un Desplazamiento.

Cuando resulte necesario deberá gestionarse mediante el proceso correspondiente y mantenerse relacionado con el contexto funcional que lo origina.

---

### 7.12. Planificación y EventoCalendario

La realización podrá encontrarse previamente planificada mediante los mecanismos de calendario correspondientes.

Deberán mantenerse diferenciados:

* planificación;
* reprogramación;
* Fecha funcional;
* `EventoCalendario`;
* y realización efectiva.

La existencia de un `EventoCalendario` no deberá utilizarse como prueba suficiente de que la Practica se realizó.

`PRC-004` deberá registrar el hecho efectivo correspondiente independientemente de que hubiese sido planificado previamente.

---

### 7.13. Fecha

Los hechos temporales con significado funcional relacionados con la realización deberán representarse mediante `Fecha` conforme al mecanismo temporal general del dominio.

Podrán resultar necesarias, cuando corresponda:

* fecha prevista;
* fecha efectiva de realización;
* fecha de inicio;
* fecha de finalización;
* fecha de Resultado;
* vigencia de una capacitación;
* u otras Fechas funcionales.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

---

### 7.14. Normativa

La Normativa podrá establecer condiciones aplicables a la realización de la Practica.

Cuando corresponda deberá poder determinarse:

* qué Normativa resultaba aplicable;
* su vigencia;
* su ámbito;
* y qué condiciones derivaban de ella.

Los cambios normativos posteriores no deberán reinterpretar automáticamente una realización histórica.

---

### 7.15. Antecedentes y reconocimiento

Una realización anterior podrá constituir un antecedente académico.

Sin embargo, un `AlumnoActaPractica` anterior no deberá utilizarse automáticamente para satisfacer un `TituloPractica` posterior.

Cuando sea necesario reutilizar una realización anterior deberá comprobarse que:

* continúe siendo válida;
* resulte aplicable al nuevo `TituloPractica`;
* y exista reconocimiento expreso cuando resulte necesario.

La coincidencia de:

* Practica;
* denominación;
* o clasificación mediante `Tipo`

no deberá implicar reconocimiento automático.

La realización histórica original no deberá duplicarse ni transformarse en una nueva `AlumnoActaPractica` únicamente para representar su reconocimiento en otro contexto.

---

### 7.16. Histórico funcional

La realización deberá conservar suficiente información para poder interpretar posteriormente:

* qué Practica se realizó;
* mediante qué `ActaPractica`;
* qué `AlumnoActa` participó;
* mediante qué `AlumnoActaPractica`;
* cuándo ocurrió;
* bajo qué condiciones;
* qué Instructor intervino cuando corresponda;
* qué recursos o lugares resultaron relevantes;
* qué Resultado se obtuvo cuando exista;
* y qué contexto académico resultaba aplicable.

Los cambios posteriores en:

* Practica;
* Titulo;
* `TituloPractica`;
* Acta;
* Normativa;
* Instructor;
* capacitación;
* Configuracion;
* recursos;
* Centro;
* Empresa;
* o demás elementos relacionados

no deberán reinterpretar automáticamente el significado histórico de la realización.

---

## 8. Actividades principales

### 8.1. Identificar el contexto del Acta

Deberá determinarse el Acta dentro de la que se gestiona la realización.

El contexto deberá permitir conocer las condiciones concretas aplicables.

`PRC-004` no deberá reconstruir arbitrariamente las condiciones generales o concretas que ya hayan sido consolidadas mediante procesos anteriores.

---

### 8.2. Identificar la Practica

Deberá determinarse inequívocamente la Practica que se pretende realizar.

La Practica deberá mantenerse diferenciada de:

* `TituloPractica`;
* `ActaPractica`;
* y `AlumnoActaPractica`.

---

### 8.3. Determinar la exigencia académica aplicable

Cuando la Practica forme parte de las condiciones de obtención del Titulo deberá determinarse el `TituloPractica` correspondiente.

No deberá presumirse la exigencia únicamente por:

* existencia de la Practica;
* denominación;
* clasificación mediante `Tipo`;
* o utilización de dicha Practica en otros Títulos.

---

### 8.4. Determinar o identificar el ActaPractica

Cuando la realización concreta necesite identidad funcional propia deberá representarse mediante `ActaPractica`.

La existencia de participaciones individuales mediante `AlumnoActaPractica` requerirá necesariamente la existencia del `ActaPractica` correspondiente.

Si el `ActaPractica` ya existe para la realización que se pretende gestionar deberá utilizarse el existente.

No deberá crearse un nuevo `ActaPractica` para duplicar una misma realización concreta.

---

### 8.5. Determinar las condiciones de realización

Deberán identificarse las condiciones aplicables a la realización concreta y el momento en que cada una resulte exigible.

Podrán afectar, cuando corresponda, a:

* `AlumnoActa` y sus circunstancias individuales;
* Instructor;
* capacitación;
* LugarPractica;
* Buque;
* duración;
* recursos;
* planificación;
* Normativa;
* documentación;
* autorizaciones;
* seguros o coberturas;
* obligaciones económicas y Pago;
* comunicaciones administrativas;
* Vehiculo;
* Remolque;
* Desplazamiento;
* Fechas;
* Empresa, Centro u organización responsable;
* y demás condiciones exigibles.

Solo deberán comprobarse aquellas condiciones que resulten funcionalmente aplicables.

Para cada condición deberá poder determinarse, cuando sea necesario, si impide iniciar la actividad, si permite realizarla pero condiciona su validación o certificación, si únicamente afecta a un efecto posterior o si puede resolverse posteriormente sin invalidar la realización.

Las actuaciones preparatorias necesarias para satisfacer una condición deberán mantenerse diferenciadas de la propia condición y del resultado obtenido.

---

### 8.6. Determinar los Instructores participantes

Cuando la Practica requiera Instructor deberá identificarse el Instructor o los Instructores que participen.

Deberá comprobarse que su intervención sea válida para la Practica y el contexto correspondiente.

---

### 8.7. Comprobar la capacitación del Instructor

Cuando resulte necesaria una capacitación específica deberá comprobarse que el Instructor:

* disponga de ella;
* la tenga vigente en el momento exigible;
* y que su alcance permita actuar en la Practica correspondiente.

Una capacitación válida en otro contexto no deberá trasladarse automáticamente a la realización actual.

---

### 8.8. Determinar LugarPractica

Primero deberá determinarse si la referencia de ubicación proporcionada por el Centro aplicable al Acta resulta suficiente para la realización. En ese caso no será necesario crear ni seleccionar un LugarPractica específico ni identificar el aula, sala o espacio interno utilizado.

Cuando la realización requiera una ubicación funcional específica, ActaPractica podrá relacionarse con `0..1` LugarPractica y deberán identificarse separadamente, cuando correspondan, el LugarPractica previsto o asignado, el lugar comunicado administrativamente y el LugarPractica efectivamente utilizado.

Deberá comprobarse la validez del lugar conforme a las condiciones aplicables. Si el lugar efectivo difiere del previsto, asignado o comunicado, la diferencia deberá conservarse sin sobrescribir el hecho anterior.

Cuando la realización necesite varios lugares o partes espacialmente diferenciadas, deberá conservarse la distribución mediante TramoActaPractica cuando esa granularidad resulte funcionalmente necesaria.

---

### 8.9. Determinar Buque y recursos

Cuando la Practica requiera Buque u otros Recursos deberán identificarse los que intervengan.

Deberá comprobarse su adecuación cuando las condiciones aplicables establezcan restricciones o características necesarias.

---

### 8.10. Determinar necesidades logísticas

Cuando la realización requiera Vehiculo, Remolque, Desplazamiento u otros elementos logísticos deberán identificarse las necesidades correspondientes.

La gestión detallada de dichas necesidades podrá pertenecer a los procesos específicos de planificación, recursos o Desplazamiento.

`PRC-004` deberá conservar únicamente la relación funcional necesaria con la realización.

---

### 8.11. Determinar las Fechas funcionales

Deberán determinarse las Fechas necesarias para interpretar la realización.

La Fecha efectiva de realización deberá mantenerse diferenciada de la Fecha prevista cuando ambas representen hechos diferentes.

No deberá considerarse realizada una Practica únicamente porque exista una Fecha prevista o un `EventoCalendario`.

---

### 8.12. Identificar el AlumnoActa participante y reevaluar sus condiciones actuales

Para registrar una participación individual deberá determinarse el `AlumnoActa` correspondiente.

La participación no deberá asociarse únicamente a Alumno cuando su significado dependa del Acta concreta.

Antes de registrar la participación efectiva deberán reevaluarse las condiciones individuales que resulten aplicables en ese momento. Esta comprobación no deberá limitarse a las condiciones existentes cuando el Alumno fue incorporado al Acta.

Cuando el Alumno no pueda o decida no asistir a la realización inicialmente prevista:

* no deberá registrarse ficticiamente una participación efectiva;
* deberá poder conservarse, cuando resulte necesario, la previsión, ausencia, incidencia o causa mediante el mecanismo funcional correspondiente;
* su pertenencia al Acta no deberá quedar anulada automáticamente por dicha ausencia;
* y deberá poder realizar posteriormente la Practica en otra `ActaPractica`, fecha, grupo, lugar o condiciones cuando continúe siendo aplicable y resulte permitido.

---

### 8.13. Registrar AlumnoActaPractica

La participación individual deberá registrarse mediante `AlumnoActaPractica` relacionada con el `ActaPractica` correspondiente.

`AlumnoActaPractica` deberá representar una participación real del `AlumnoActa` en dicha realización.

No deberá crearse para representar ficticiamente:

* un reconocimiento;
* un antecedente externo;
* una planificación;
* ni una Practica que no haya sido efectivamente realizada dentro de dicho contexto.

---

### 8.14. Registrar el Resultado cuando corresponda

Cuando la Practica sea evaluable o el Resultado resulte necesario para interpretar la situación académica deberá conservarse el Resultado correspondiente.

El Resultado deberá quedar asociado a la participación individual adecuada.

La ausencia de un Resultado favorable no deberá ocultarse mediante la eliminación o modificación de la participación realizada.

---

### 8.15. Determinar si la realización puede satisfacer un TituloPractica

Cuando la realización tenga por finalidad satisfacer un `TituloPractica`, deberá comprobarse si el `AlumnoActaPractica` resultante es válido para dicha exigencia.

La mera coincidencia de Practica no deberá ser suficiente.

Deberán considerarse las condiciones aplicables al `TituloPractica` y a la realización.

---

### 8.16. Comprobar la coherencia de la realización

Antes de considerar consolidada la realización deberá comprobarse, cuando corresponda:

* que la Practica esté identificada;
* que el `ActaPractica` represente la realización correcta;
* que el contexto del Acta sea coherente;
* que el `AlumnoActa` corresponda al participante;
* que el `AlumnoActaPractica` corresponda a dicha participación;
* que las condiciones individuales exigibles del `AlumnoActa` hayan sido comprobadas en el momento correspondiente;
* que los Instructores cumplan las condiciones aplicables;
* que lugares y recursos sean válidos;
* que las actuaciones preparatorias obligatorias hayan producido el resultado exigible cuando deban ser previas;
* que las Fechas funcionales sean coherentes;
* que el Resultado corresponda a la participación cuando exista;
* y que no se haya confundido realización efectiva con reconocimiento o planificación.

---

### 8.17. Consolidar la realización

Una vez realizadas las comprobaciones aplicables deberá consolidarse la realización y sus participaciones individuales.

La consolidación deberá conservar el significado funcional de:

* `ActaPractica`;
* `AlumnoActaPractica`;
* Resultado cuando corresponda;
* y contexto asociado.

---

### 8.18. Conservar el histórico funcional

Deberá conservarse información suficiente para interpretar posteriormente la realización y sus participaciones individuales.

Los cambios posteriores en las fuentes utilizadas no deberán modificar retroactivamente el significado de la realización ya producida.

La reconstrucción de dicho significado no deberá depender exclusivamente de Auditoria.

---

## 9. Decisiones y condiciones

### 9.1. ¿Está identificada la Practica?

No deberá gestionarse una realización mientras no pueda determinarse inequívocamente qué Practica representa.

---

### 9.2. ¿La Practica es exigible para este Titulo?

Cuando la realización pretenda satisfacer una condición del Titulo deberá comprobarse la existencia del `TituloPractica` correspondiente.

La mera existencia de la Practica no deberá interpretarse como exigencia académica.

---

### 9.3. ¿Existe ya el ActaPractica correspondiente?

Cuando la realización necesite identidad funcional propia deberá determinarse si ya existe el `ActaPractica` correspondiente.

La existencia de participaciones individuales mediante `AlumnoActaPractica` requerirá necesariamente dicho `ActaPractica`.

Cuando exista deberá utilizarse el correspondiente al mismo hecho funcional.

No deberá duplicarse una realización existente mediante otro `ActaPractica`.

---

### 9.4. ¿Qué condiciones resultan aplicables y cuándo son exigibles?

Deberán determinarse las condiciones que realmente afecten a la realización, su sujeto funcional, responsable y momento de exigibilidad.

No deberán imponerse artificialmente condiciones propias de otras prácticas o contextos.

Una condición pendiente no implicará automáticamente que la Practica no pueda realizarse. Deberá determinarse expresamente qué efecto produce su ausencia en ese momento.

---

### 9.5. ¿Es necesario Instructor?

Cuando la Practica requiera Instructor deberá identificarse uno o varios Instructores válidos.

Si no existe dicha exigencia no deberá imponerse artificialmente.

---

### 9.6. ¿El Instructor dispone de capacitación válida?

Cuando resulte exigible deberá comprobarse:

* capacitación;
* vigencia;
* alcance;
* y contexto de aplicación.

Si alguna condición obligatoria no se satisface, la realización no deberá considerarse válida conforme a dicha condición.

---

### 9.7. ¿El LugarPractica es válido y corresponde con el efectivamente utilizado?

Cuando exista una condición relativa al lugar deberá comprobarse que el `LugarPractica` efectivo la satisfaga.

Si existe un lugar previsto, asignado o comunicado deberá determinarse además si coincide con el efectivo. Una diferencia no deberá borrar ninguno de los hechos: deberá conservarse y producir el efecto funcional o administrativo que corresponda.

---

### 9.8. ¿Los recursos necesarios son válidos y suficientes?

Cuando la realización dependa de Buque u otros Recursos deberá comprobarse que los seleccionados cumplen las condiciones aplicables.

---

### 9.9. ¿Es necesario gestionar un Desplazamiento?

Cuando personas o recursos deban ser transportados podrá requerirse un Desplazamiento.

En tal caso deberá utilizarse el proceso correspondiente sin confundir el Desplazamiento con la realización de la Practica.

---

### 9.10. ¿Está identificado el AlumnoActa y cuál es su situación actual?

No deberá registrarse una participación individual mediante `AlumnoActaPractica` mientras no pueda determinarse el `AlumnoActa` correspondiente.

Las condiciones individuales relevantes deberán comprobarse en el momento de la realización porque podrán haber cambiado desde la incorporación del Alumno al Acta o desde una planificación anterior.

Cuando el Alumno no participe en la realización prevista, dicha ausencia no deberá transformarse en una participación efectiva ni impedir automáticamente una realización posterior en otro `ActaPractica`.

---

### 9.11. ¿La participación corresponde a este ActaPractica?

Cada `AlumnoActaPractica` deberá relacionarse con la realización concreta en la que realmente participa.

No deberá reutilizarse una participación perteneciente a otra `ActaPractica`.

---

### 9.12. ¿La actividad requiere Resultado?

Cuando la Practica sea evaluable o el Resultado resulte necesario para interpretar su efecto académico deberá conservarse el Resultado correspondiente.

Cuando no exista dicha necesidad no deberá imponerse artificialmente un Resultado.

---

### 9.13. ¿La realización satisface el TituloPractica?

La satisfacción deberá determinarse conforme a las condiciones aplicables.

Un `AlumnoActaPractica` válido podrá permitir satisfacer el `TituloPractica` cuando corresponda.

La existencia de cualquier participación práctica no deberá considerarse automáticamente suficiente.

---

### 9.14. ¿Se trata realmente de una realización actual?

Antes de registrar `AlumnoActaPractica` deberá comprobarse que el hecho representa una participación efectiva en una realización concreta.

Cuando se trate realmente de:

* un antecedente;
* una Practica histórica;
* una acreditación externa;
* o un reconocimiento

deberá utilizarse el mecanismo o proceso correspondiente.

---

### 9.15. ¿Puede consolidarse la realización y con qué efectos?

Deberá distinguirse entre que la actividad haya ocurrido materialmente y que pueda considerarse válida, certificable o productora de un determinado efecto académico o administrativo.

Cuando las condiciones previas e impeditivas se encuentren satisfechas y pueda conservarse un contexto funcional suficientemente interpretable, la realización podrá consolidarse como válida conforme a dichas condiciones.

Cuando permanezca pendiente una condición que no impida la realización pero sí su validación, certificación o un efecto posterior, deberá conservarse la realización efectivamente producida y mantenerse pendiente o limitado únicamente el efecto correspondiente.

Si una condición impeditiva se incumple pero la actividad llega materialmente a producirse, el hecho ocurrido no deberá borrarse ni transformarse en inexistente. Deberá conservarse con el Estado, incidencia, observaciones, causa y efectos que correspondan, sin considerarlo automáticamente válido para satisfacer la exigencia afectada.

---

## 10. Excepciones

### 10.1. Practica no identificada

Cuando no pueda determinarse suficientemente la Practica, no deberá consolidarse la realización.

---

### 10.2. Acta o contexto indeterminado

Cuando la realización dependa del contexto de un Acta y este no pueda determinarse suficientemente, no deberá consolidarse como realización perteneciente a dicho contexto.

---

### 10.3. TituloPractica inexistente cuando se pretende satisfacer una exigencia

Cuando se pretenda considerar una Practica como condición exigida para un Titulo y no exista un `TituloPractica` que represente dicha exigencia, no deberá presumirse su obligatoriedad.

La situación deberá resolverse en el ámbito de definición de las condiciones del Titulo.

---

### 10.4. Duplicidad de ActaPractica

No deberá crearse un nuevo `ActaPractica` cuando ya exista otra que represente la misma realización concreta.

Deberá determinarse el significado del registro existente antes de crear uno nuevo.

---

### 10.5. Instructor no válido

Cuando la Practica requiera Instructor y el participante propuesto no cumpla las condiciones exigibles, la realización no deberá considerarse válida bajo dichas condiciones.

---

### 10.6. Capacitación inexistente, insuficiente o no vigente

Cuando resulte obligatoria una capacitación y esta:

* no exista;
* no corresponda a la Practica;
* no resulte aplicable al contexto;
* o no se encuentre vigente,

el Instructor no deberá considerarse habilitado para dicha realización.

---

### 10.7. LugarPractica no válido o diferente del previsto/comunicado

Cuando el lugar efectivamente utilizado no cumpla una condición obligatoria de la Practica, la realización no deberá consolidarse como válida mientras dicha condición resulte incumplida. Si la actividad ya hubiera ocurrido materialmente, deberá conservarse el hecho y su incidencia sin considerarlo inexistente ni válido automáticamente.

Cuando el lugar efectivo sea distinto del previsto, asignado o comunicado, no deberá sustituirse retrospectivamente la información anterior. Deberán conservarse la diferencia, sus Fechas y, cuando corresponda, la actuación administrativa, justificación o incidencia asociada.

---

### 10.8. Recurso obligatorio no disponible o no válido

Cuando una Practica dependa de un recurso obligatorio y este no se encuentre disponible o no satisfaga las condiciones aplicables, la realización no deberá considerarse válida bajo dichas condiciones. Si pese a ello hubiera existido una actuación material, deberá conservarse el hecho histórico y diferenciarse de su validez funcional.

---

### 10.9. AlumnoActa indeterminado

Cuando no pueda determinarse el `AlumnoActa` al que pertenece una participación individual, no deberá crearse `AlumnoActaPractica`.

---

### 10.10. Duplicidad de AlumnoActaPractica

No deberá generarse un nuevo `AlumnoActaPractica` para representar dos veces la misma participación individual en la misma realización.

La relación existente deberá analizarse antes de cualquier nueva actuación.

---

### 10.11. Resultado incoherente o perteneciente a otra participación

Cuando exista Resultado deberá quedar asociado a la participación individual correcta.

No deberá utilizarse un Resultado perteneciente a otro `AlumnoActa`, otro `ActaPractica` u otro contexto para interpretar la realización actual.

---

### 10.12. Participación no equivale automáticamente a satisfacción

Cuando exista `AlumnoActaPractica` pero no se satisfagan las condiciones necesarias para cumplir un `TituloPractica`, no deberá considerarse dicha exigencia automáticamente satisfecha.

La realización y la satisfacción deberán conservarse como hechos conceptualmente diferenciados.

---

### 10.13. Antecedente tratado incorrectamente como nueva realización

Cuando una Practica haya sido realizada anteriormente y se pretenda utilizar como antecedente, no deberá generarse un nuevo `AlumnoActaPractica` ficticio únicamente para representar su reutilización.

Deberá utilizarse el proceso de reconocimiento correspondiente.

---

### 10.14. Reconocimiento automático por coincidencia

No deberá reconocerse automáticamente una Practica anterior por:

* coincidencia de denominación;
* coincidencia de Practica;
* ni coincidencia de `Tipo`.

Deberá comprobarse su validez y aplicabilidad conforme al proceso correspondiente.

---

### 10.15. Fecha funcional incoherente

Cuando las Fechas necesarias para interpretar la realización sean incompatibles con:

* la planificación;
* la vigencia de una capacitación;
* la Normativa;
* las condiciones del Acta;
* u otras condiciones aplicables,

deberá resolverse la incoherencia antes de considerar válida la realización cuando dicha Fecha sea determinante.

---

### 10.16. Planificación sin realización efectiva

La existencia de:

* Fecha prevista;
* planificación;
* asignación de recursos;
* `EventoCalendario`;
* o convocatoria organizativa

no deberá interpretarse por sí sola como prueba de realización efectiva de la Practica.

---

### 10.17. Cambio posterior de las condiciones

Los cambios posteriores en las condiciones generales o concretas no deberán modificar automáticamente el significado de una realización ya consolidada.

Deberá conservarse el contexto histórico necesario para interpretar las condiciones bajo las que se produjo.

---

### 10.18. Traslado o cambio de titulación posterior

Un traslado o cambio de titulación posterior no deberá eliminar los `AlumnoActaPractica` ni demás antecedentes obtenidos anteriormente.

La posible utilización de dichas realizaciones para satisfacer nuevos `TituloPractica` deberá resolverse mediante las reglas de reconocimiento aplicables.

---

### 10.19. No asistencia a la realización prevista

Cuando un `AlumnoActa` no asista a la ActaPractica inicialmente prevista no deberá registrarse un `AlumnoActaPractica` como si hubiese existido participación efectiva.

Cuando la ausencia, su causa o una incidencia asociada deban conservarse, se utilizará el mecanismo funcional adecuado. La ausencia no deberá implicar automáticamente baja del Acta ni pérdida definitiva de la posibilidad de realizar la Practica en otra realización admisible.

---

### 10.20. Cambio de condiciones individuales durante el Acta

Cuando una condición individual del `AlumnoActa` cambie después de su incorporación al Acta deberá valorarse su efecto únicamente desde el momento funcional en que resulte aplicable.

El cambio no deberá reinterpretar automáticamente realizaciones anteriores correctamente conservadas ni impedir actuaciones posteriores cuando la condición pueda resolverse o deje de resultar impeditiva.

---

### 10.21. Incidencia de autorización

Cuando el participante que intenta realizar una operación de `PRC-004` no disponga de autorización suficiente, dicha operación no deberá ejecutarse.

La falta de autorización deberá mantenerse diferenciada de la invalidez funcional de la Practica o de su realización.

---

### 10.22. Información histórica insuficiente

No deberá considerarse correctamente consolidada una realización cuya interpretación futura dependa exclusivamente de valores actuales susceptibles de modificación.

Deberá conservarse el contexto funcional necesario para reconstruir posteriormente:

* la realización;
* las participaciones individuales;
* las condiciones aplicables;
* y los Resultados cuando correspondan.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos funcionales directos

#### RF-PRA-002 — Representar una realización concreta de Practica mediante ActaPractica

`RF-PRA-002` constituye un requisito funcional directo y nuclear de `PRC-004`.

Cuando una realización concreta de Practica necesite identidad funcional propia deberá representarse mediante `ActaPractica`.

`ActaPractica` deberá permitir:

* identificar la realización concreta;
* relacionarla con la Practica correspondiente;
* situarla dentro del contexto del Acta cuando corresponda;
* y proporcionar el contexto sobre el que puedan registrarse las participaciones individuales.

La Practica como concepto general y `ActaPractica` como realización concreta deberán mantenerse diferenciadas.

**Clasificación:** requisito funcional directo.

---

#### RF-PRA-003 — Registrar la participación y Resultado individual de una Practica

`RF-PRA-003` constituye un requisito funcional directo y nuclear de `PRC-004`.

La participación individual de un `AlumnoActa` en una realización concreta deberá representarse mediante `AlumnoActaPractica` relacionado con el `ActaPractica` correspondiente.

Cuando la actividad sea evaluable o el Resultado resulte necesario para interpretar posteriormente la situación académica, la participación deberá poder conservar el Resultado correspondiente.

Deberán mantenerse diferenciados:

* realización general mediante `ActaPractica`;
* participación individual mediante `AlumnoActaPractica`;
* y Resultado académico cuando corresponda.

**Clasificación:** requisito funcional directo.

---

#### RF-PRA-004 — Determinar la satisfacción de un TituloPractica

`RF-PRA-004` constituye un requisito funcional directo de `PRC-004`.

Cuando una realización tenga por finalidad satisfacer un `TituloPractica`, deberá poder determinarse si dicha exigencia queda satisfecha para el `AlumnoActa` correspondiente.

La satisfacción podrá acreditarse mediante:

* un `AlumnoActaPractica` válido;
* o un antecedente reconocido que permita acreditar la satisfacción de la Practica exigida.

La mera existencia de una participación práctica no deberá interpretarse automáticamente como satisfacción de cualquier `TituloPractica`.

Deberá comprobarse su validez y aplicabilidad respecto de la exigencia concreta.

**Clasificación:** requisito funcional directo.

---

#### RF-PRA-005 — Validar las condiciones de realización de una Practica

`RF-PRA-005` constituye un requisito funcional directo y nuclear de `PRC-004`.

Deberán determinarse y comprobarse las condiciones exigibles para la preparación, participación, realización, validación y efectos posteriores de una Practica.

La validación podrá afectar, cuando corresponda, a:

* `AlumnoActa` y sus circunstancias individuales;
* Instructor y capacitación;
* `LugarPractica`;
* Buque;
* duración;
* recursos;
* planificación;
* Normativa;
* documentación;
* autorizaciones;
* seguros y coberturas;
* obligaciones económicas y Pago;
* comunicaciones administrativas;
* Vehiculo;
* Remolque;
* Desplazamiento;
* Empresa, Centro u organización responsable;
* y demás condiciones exigibles.

Cada condición deberá validarse mediante el mecanismo funcional correspondiente a su ámbito y en el momento en que resulte exigible.

Las condiciones individuales del `AlumnoActa` deberán poder reevaluarse durante toda la vida del Acta. Una ausencia o circunstancia sobrevenida podrá afectar a una realización concreta sin impedir automáticamente que la Practica se realice posteriormente en otro `ActaPractica`.

No todas las condiciones deberán intervenir necesariamente en todas las prácticas ni toda condición pendiente deberá impedir automáticamente la realización.

**Clasificación:** requisito funcional directo.

---

#### RF-PRA-008 — Conservar la composición y distribución interna de una Practica reglamentaria

`RF-PRA-008` constituye un requisito funcional directo condicionado de `PRC-004` cuando la actividad posea composición interna relevante para su realización, cumplimiento, certificación o trazabilidad.

La realización deberá poder conservar, con la granularidad necesaria, los bloques, contenidos, objetivos, componentes teóricos o prácticos, sesiones, ejercicios, actuaciones u otras partes exigibles sin convertir automáticamente cada componente en una Practica independiente.

Cuando una misma ActaPractica necesite conservar varios lugares o partes espacialmente diferenciadas, la distribución interna podrá utilizar TramoActaPractica para vincular cada parte con su LugarPractica, sin imponer tramos a todas las realizaciones.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-PRA-009 — Gestionar realizaciones combinadas conservando cada requisito

`RF-PRA-009` constituye un requisito funcional directo condicionado cuando la Normativa o las condiciones aplicables permitan desarrollar conjuntamente varias actividades o requisitos.

La ejecución compartida no deberá eliminar la identidad funcional ni la satisfacción individual de cada requisito participante.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-PRA-010 — Gestionar actuaciones administrativas y preparatorias asociadas a prácticas reglamentarias

`RF-PRA-010` constituye un requisito funcional directo condicionado cuando una Practica requiera actuaciones preparatorias o administrativas antes, durante o después de su realización.

Deberán poder conservarse, según corresponda, la actuación realizada, su responsable, la condición perseguida, el Resultado obtenido y su relación con la Practica.

Redactar o presentar documentación, realizar un Pago, solicitar una autorización, contratar un seguro o efectuar una comunicación administrativa no deberá confundirse con haber satisfecho automáticamente la condición correspondiente ni con la realización material de la Practica.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-INS-001 — Registrar la participación contextual de una Persona como Instructor

`RF-INS-001` constituye un requisito funcional directo condicionado de `PRC-004` cuando la realización requiera la participación de Instructor.

La participación de una Persona como Instructor deberá quedar vinculada a la actividad o contexto concreto en el que desempeñe dicha función.

La participación como Instructor en una Practica no deberá extenderse automáticamente a:

* otras prácticas;
* otras Actas;
* otras actividades;
* ni otros contextos funcionales.

Cuando corresponda, la relación entre Instructor y realización deberá conservarse mediante el concepto funcional previsto para dicha participación.

`Rol` de seguridad no deberá utilizarse como sustituto de la función de Instructor.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-INS-002 — Validar la capacitación de un Instructor para una actividad

`RF-INS-002` constituye un requisito funcional directo condicionado de `PRC-004`.

Antes de asignar un Instructor a una Practica que requiera capacitación determinada deberá comprobarse que dispone de la capacitación exigible para dicha realización.

La validación deberá considerar, cuando corresponda:

* titulación;
* habilitación;
* certificación;
* autorización;
* vigencia;
* Titulo;
* Practica;
* clasificación mediante `Tipo`;
* actividad;
* ámbito;
* Normativa;
* y demás condiciones aplicables.

Una capacitación válida para un contexto no deberá considerarse automáticamente válida para otro.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` constituye un requisito funcional directo de `PRC-004`.

Las Fechas con significado funcional relacionadas con la realización deberán representarse mediante `Fecha`.

Podrán incluir, cuando corresponda:

* Fecha prevista;
* Fecha efectiva de realización;
* Fecha de inicio;
* Fecha de finalización;
* Fecha de Resultado;
* vigencia de una capacitación;
* y demás hechos temporales necesarios.

Cada Fecha deberá conservar:

* su relación con el concepto correspondiente;
* el `Tipo` que determine su significado;
* y la precisión temporal necesaria.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

**Clasificación:** requisito funcional directo.

---

#### RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` constituye un requisito funcional directo y nuclear de `PRC-004`.

Deberá conservarse información funcional suficiente para interpretar correctamente una realización aunque posteriormente cambien:

* Practica;
* condiciones;
* relaciones;
* Normativa;
* Configuracion;
* Instructor;
* capacitación;
* recursos;
* lugares;
* u otros elementos relacionados.

Los cambios posteriores no deberán modificar automáticamente el significado de una realización ya producida.

La reconstrucción histórica no deberá depender exclusivamente de registros de `Auditoria`.

**Clasificación:** requisito funcional directo.

---

#### RF-EVA-003 — Conservar los Resultados académicos en su contexto

`RF-EVA-003` constituye un requisito funcional directo condicionado de `PRC-004`.

Cuando una Practica sea evaluable o produzca un Resultado necesario para interpretar el recorrido académico, dicho Resultado deberá conservarse dentro del contexto funcional correspondiente.

Cuando el Resultado proceda de una participación concreta deberá quedar relacionado con el `AlumnoActa` correspondiente mediante la participación representada por `AlumnoActaPractica`.

El Resultado deberá conservarse cuando resulte necesario para interpretar:

* el cumplimiento de condiciones académicas;
* la evolución académica;
* o la situación académica posterior.

Un Estado no deberá utilizarse como sustituto de Resultado cuando ambos conceptos representen información funcional diferente.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-NOR-003 — Determinar el cumplimiento individual y temporal de requisitos

`RF-NOR-003` constituye un requisito funcional directo condicionado de `PRC-004`.

Cuando `PRC-004` deba determinar si un `TituloPractica` se encuentra satisfecho para un `AlumnoActa`, el cumplimiento deberá determinarse dentro del contexto individual correspondiente.

La existencia general de un `TituloPractica` no deberá implicar automáticamente su satisfacción por un Alumno concreto.

La determinación deberá considerar, cuando corresponda:

* el `AlumnoActa`;
* el `TituloPractica`;
* el `AlumnoActaPractica`;
* el Resultado;
* las condiciones aplicables;
* las Fechas funcionales;
* la Normativa;
* y cualquier otro elemento necesario para interpretar correctamente el cumplimiento.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-AUD-004 — Conservar evidencia suficiente del cumplimiento de requisitos

`RF-AUD-004` constituye un requisito funcional directo condicionado de `PRC-004`.

Cuando un `TituloPractica` se considere satisfecho como consecuencia de una realización, deberá poder determinarse cómo y mediante qué evidencia se justificó dicha satisfacción.

La evidencia podrá corresponder, según el caso, a:

* `AlumnoActaPractica`;
* Resultado;
* antecedente válido;
* reconocimiento;
* Documento;
* evidencia interna;
* u otro mecanismo admitido.

La existencia de un registro de `Auditoria` que indique que una actuación fue realizada no deberá utilizarse por sí sola como sustituto de la evidencia funcional que justifique la satisfacción.

**Clasificación:** requisito funcional directo condicionado.

---

### 11.2. Requisitos funcionales contextuales

#### RF-PRA-001 — Definir las prácticas exigidas para un Titulo mediante TituloPractica

`RF-PRA-001` constituye un requisito funcional contextual para `PRC-004`.

La definición de qué prácticas son exigidas para obtener un Titulo pertenece a las condiciones generales del Titulo y deberá representarse mediante `TituloPractica`.

`PRC-004` utilizará dicha exigencia cuando necesite determinar:

* si una Practica corresponde al Titulo;
* qué condiciones resultan aplicables;
* y si una realización puede satisfacer posteriormente dicha exigencia.

`PRC-004` no deberá crear ni modificar los `TituloPractica` como parte de la realización.

**Clasificación:** requisito funcional contextual.

---

#### RF-PRA-006 — Reconocer una Practica anterior conservando su trazabilidad

`RF-PRA-006` constituye un requisito funcional contextual para `PRC-004`.

Una Practica realizada anteriormente podrá utilizarse para satisfacer posteriormente un `TituloPractica` únicamente cuando:

* el antecedente continúe siendo válido;
* resulte aplicable;
* y exista reconocimiento expreso cuando corresponda.

El reconocimiento no deberá inferirse únicamente por:

* coincidencia de denominación;
* coincidencia de Practica;
* ni coincidencia de `Tipo`.

`PRC-004` deberá conservar las realizaciones originales, pero no deberá crear el reconocimiento que permita utilizarlas en otro contexto.

**Clasificación:** requisito funcional contextual.

---

#### RF-PRA-007 — Conservar y reevaluar antecedentes prácticos ante cambios de contexto

`RF-PRA-007` constituye un requisito funcional contextual para `PRC-004`.

Las realizaciones prácticas anteriores deberán conservarse cuando un Alumno:

* sea trasladado entre Actas;
* o cambie de titulación.

Su posible utilización en el nuevo contexto deberá determinarse posteriormente conforme a las reglas de reconocimiento.

`PRC-004` deberá conservar el hecho original sin modificarlo ni duplicarlo para adaptarlo al nuevo contexto.

**Clasificación:** requisito funcional contextual.

---

#### RF-CAL-004 — Planificar actividades mediante EventoCalendario

`RF-CAL-004` constituye un requisito funcional contextual para `PRC-004`.

Cuando una Practica necesite planificación temporal podrá utilizarse `EventoCalendario` para coordinar:

* Fechas;
* duración;
* participantes;
* recursos;
* lugares;
* Recordatorios;
* Notificaciones;
* y demás información operativa.

`EventoCalendario` no deberá sustituir la realización funcional representada mediante `ActaPractica`.

La planificación y la realización efectiva deberán mantenerse diferenciadas.

**Clasificación:** requisito funcional contextual.

---

#### RF-SEG-001 — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol

`RF-SEG-001` constituye un requisito funcional transversal y contextual para `PRC-004`.

Cuando una operación de `PRC-004` se encuentre protegida deberá comprobarse que el Usuario dispone de autorización efectiva.

La autorización deberá mantenerse diferenciada de la validez funcional de:

* la Practica;
* el `ActaPractica`;
* la participación del Instructor;
* el `AlumnoActaPractica`;
* o el Resultado.

Un Usuario autorizado podrá intentar una operación, pero ello no deberá convertir en válida una realización que incumpla las reglas de negocio aplicables.

**Clasificación:** requisito funcional transversal y contextual.

---

### 11.3. Requisitos fuera de la trazabilidad directa

No deberán incorporarse como requisitos funcionales directos de `PRC-004` aquellos cuyo objeto principal sea:

* definición general de condiciones del Titulo;
* creación o preparación del Acta;
* incorporación inicial de Alumnos;
* reconocimiento de antecedentes como decisión funcional;
* traslado entre Actas;
* cambio de titulación;
* participación en convocatoria de Examen;
* situación académica final;
* planificación general como proceso autónomo;
* gestión general de recursos;
* gestión completa de Desplazamientos;
* comunicaciones;
* obligaciones económicas;
* Pagos;
* mantenimiento de Configuracion;
* mantenimiento de seguridad;
* ni cierre del Acta.

La relación conceptual de alguno de estos ámbitos con una Practica no lo convierte automáticamente en responsabilidad directa de `PRC-004`.

---

### 11.4. Síntesis de trazabilidad funcional directa

La revisión individual de `RF-000` determina como requisitos funcionales directos principales de `PRC-004`:

| Requisito | Función dentro de `PRC-004` |
| -------------- | ------------------------------------------------------------------------- |
| `RF-PRA-002` | Representar la realización concreta mediante `ActaPractica` |
| `RF-PRA-003` | Registrar participación y Resultado mediante `AlumnoActaPractica` |
| `RF-PRA-004` | Determinar si la realización satisface un `TituloPractica` |
| `RF-PRA-005` | Validar las condiciones de realización |
| `RF-PRA-008` | Conservar composición y distribución interna cuando resulte relevante |
| `RF-PRA-009` | Gestionar realizaciones combinadas conservando cada requisito |
| `RF-PRA-010` | Gestionar comunicaciones, certificaciones y visados asociados |
| `RF-INS-001` | Conservar la participación contextual del Instructor cuando corresponda |
| `RF-INS-002` | Validar la capacitación del Instructor cuando resulte exigible |
| `RF-EVA-003` | Conservar el Resultado académico en su contexto cuando corresponda |
| `RF-NOR-003` | Determinar individualmente la satisfacción de una condición académica |
| `RF-CAL-001` | Representar las Fechas funcionales |
| `RF-AUD-001` | Conservar el significado histórico independientemente de Auditoria |
| `RF-AUD-004` | Conservar la evidencia que justifica un cumplimiento cuando corresponda |

Deberán distinguirse:

**Requisitos directos estructurales**

* `RF-PRA-002`;
* `RF-PRA-003`;
* `RF-PRA-004`;
* `RF-PRA-005`;
* `RF-CAL-001`;
* `RF-AUD-001`.

**Requisitos directos condicionados**

* `RF-PRA-008`;
* `RF-PRA-009`;
* `RF-PRA-010`;
* `RF-INS-001`;
* `RF-INS-002`;
* `RF-EVA-003`;
* `RF-NOR-003`;
* `RF-AUD-004`.

Los requisitos condicionados intervendrán únicamente cuando el contexto concreto de la realización requiera composición interna relevante, realización combinada, comunicaciones/certificaciones/visados, Instructor, Resultado, determinación de satisfacción o conservación de evidencia de cumplimiento.

---

### 11.5. Criterio de frontera funcional

La trazabilidad de `PRC-004` deberá interpretarse conforme al siguiente principio:

**PRC-004 gestiona una realización efectiva de Practica y las participaciones individuales producidas dentro de ella.**

Por tanto:

* `TituloPractica` determina qué Practica se exige;
* `ActaPractica` representa una realización concreta;
* `AlumnoActaPractica` representa la participación individual;
* Resultado representa, cuando corresponda, el resultado académico de dicha participación;
* y el reconocimiento permite utilizar posteriormente una realización anterior en otro contexto.

Estos conceptos no deberán confundirse entre sí.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas de negocio directas

#### RN-PRA-003 — Realización individual mediante AlumnoActaPractica

`RN-PRA-003` constituye una regla de negocio directa y nuclear de `PRC-004`.

La participación y Resultado individual de un `AlumnoActa` en una realización concreta de Practica deberá representarse mediante `AlumnoActaPractica` relacionado con el `ActaPractica` correspondiente.

**Clasificación:** regla de negocio directa.

---

#### RN-PRA-004 — Satisfacción de TituloPractica

`RN-PRA-004` constituye una regla de negocio directa de `PRC-004`.

Un `TituloPractica` solo deberá considerarse satisfecho para un `AlumnoActa` cuando exista:

* un `AlumnoActaPractica` válido;
* o un antecedente reconocido que permita acreditar dicha satisfacción.

La participación por sí sola no deberá implicar satisfacción automática.

**Clasificación:** regla de negocio directa.

---

#### RN-PRA-005 — Condiciones de realización de una Practica

`RN-PRA-005` constituye una regla de negocio directa y nuclear de `PRC-004`.

La Practica deberá gestionarse respetando las condiciones que le resulten aplicables y el momento funcional en que cada una sea exigible.

Estas podrán afectar, cuando corresponda, a `AlumnoActa`, Instructor, capacitación, `LugarPractica`, Buque, recursos, documentación, autorizaciones, seguros, obligaciones económicas, comunicaciones administrativas, logística, Normativa y demás ámbitos aplicables.

Una condición pendiente no deberá impedir automáticamente la realización si las reglas aplicables permiten resolverla con posterioridad.

**Clasificación:** regla de negocio directa.

---

#### RN-INS-001 — Participación como Instructor

`RN-INS-001` constituye una regla de negocio directa condicionada de `PRC-004`.

La participación de una Persona como Instructor deberá vincularse a la actividad concreta en la que ejerce dicha función.

La participación en una Practica no deberá extenderse automáticamente a otros contextos.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-INS-002 — Capacitación necesaria del Instructor

`RN-INS-002` constituye una regla de negocio directa condicionada de `PRC-004`.

Un Instructor deberá disponer de la capacitación exigible para desarrollar la Practica que le sea asignada.

La condición general de Instructor no deberá implicar capacidad para impartir cualquier Practica.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-INS-003 — Comprobación de la capacitación

`RN-INS-003` constituye una regla de negocio directa condicionada de `PRC-004`.

Antes de asignar un Instructor a una Practica que requiera capacitación determinada deberá comprobarse que cumple las condiciones exigibles.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-INS-004 — Vigencia de la capacitación

`RN-INS-004` constituye una regla de negocio directa condicionada de `PRC-004`.

Cuando la capacitación necesaria esté sometida a vigencia deberá encontrarse vigente en el momento en que resulte exigible.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-INS-005 — Alcance contextual de la capacitación

`RN-INS-005` constituye una regla de negocio directa condicionada de `PRC-004`.

La validez de la capacitación podrá depender de:

* Titulo;
* Practica;
* `Tipo`;
* actividad;
* ámbito;
* Normativa;
* y demás condiciones aplicables.

Una capacitación válida para otro contexto no deberá considerarse automáticamente válida para la Practica actual.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-EVA-003 — Evaluación individual

`RN-EVA-003` constituye una regla de negocio directa condicionada de `PRC-004`.

Todo Resultado académico correspondiente a la participación de un Alumno deberá quedar relacionado con el `AlumnoActa` al que pertenece.

Un Resultado de Practica no deberá mantenerse únicamente en Alumno.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-EVA-004 — Resultado de una actividad evaluable

`RN-EVA-004` constituye una regla de negocio directa condicionada de `PRC-004`.

Cuando una Practica sea evaluable deberá poder conservarse el Resultado correspondiente cuando sea necesario para determinar el cumplimiento de las condiciones académicas aplicables.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-EVA-005 — Diferencia entre Estado y Resultado

`RN-EVA-005` constituye una regla de negocio directa condicionada de `PRC-004`.

El Estado de una realización o participación no deberá utilizarse como sustituto de su Resultado cuando ambos conceptos representen información diferente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CAL-009 — Representación funcional mediante Fecha

`RN-CAL-009` constituye una regla de negocio directa de `PRC-004`.

Los hechos temporales funcionales deberán representarse mediante `Fecha` y relacionarse con el concepto correspondiente.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-010 — Clasificación de Fecha

`RN-CAL-010` constituye una regla de negocio directa de `PRC-004`.

Toda Fecha funcional deberá disponer de un `Tipo` que determine su significado dentro del contexto correspondiente.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-014 — Precisión temporal

`RN-CAL-014` constituye una regla de negocio directa de `PRC-004`.

La Fecha deberá conservar la precisión temporal necesaria para representar correctamente la realización, incluida fecha y hora cuando el contexto lo requiera.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-015 — Fecha funcional frente a marca temporal técnica

`RN-CAL-015` constituye una regla de negocio directa de `PRC-004`.

Los valores técnicos utilizados para registrar creación, modificación o eliminación lógica no deberán sustituir ni generar automáticamente la Fecha funcional de realización.

**Clasificación:** regla de negocio directa.

---

#### RN-AUD-001 — Conservación del histórico funcional

`RN-AUD-001` constituye una regla de negocio directa y nuclear de `PRC-004`.

Los cambios posteriores no deberán modificar automáticamente el significado funcional de una realización ya producida.

**Clasificación:** regla de negocio directa.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

`RN-AUD-002` constituye una regla de negocio directa y nuclear de `PRC-004`.

La información funcional necesaria para reconstruir una realización histórica no deberá depender exclusivamente de Auditoria.

**Clasificación:** regla de negocio directa.

---

#### RN-NOR-005 — Cumplimiento individual de requisitos

`RN-NOR-005` constituye una regla de negocio directa condicionada de `PRC-004`.

Cuando deba determinarse si un `TituloPractica` está satisfecho, el cumplimiento deberá establecerse individualmente para el `AlumnoActa` correspondiente.

La definición general de la exigencia y su satisfacción individual deberán mantenerse diferenciadas.

La existencia de un `TituloPractica` no deberá implicar automáticamente que se encuentre satisfecho.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-AUD-006 — Trazabilidad de requisitos satisfechos

`RN-AUD-006` constituye una regla de negocio directa condicionada de `PRC-004`.

Cuando un `TituloPractica` se considere satisfecho y dicho cumplimiento pueda utilizarse posteriormente para determinar la situación académica del `AlumnoActa`, deberá poder reconstruirse cómo se justificó dicha satisfacción.

La evidencia podrá corresponder, según el caso, a:

* `AlumnoActaPractica`;
* Resultado;
* antecedente;
* reconocimiento;
* Documento;
* u otro mecanismo válido.

**Clasificación:** regla de negocio directa condicionada.

---

### 12.2. Reglas de negocio contextuales

#### RN-PRA-001 — Prácticas exigidas mediante TituloPractica

`RN-PRA-001` constituye una regla de negocio contextual para `PRC-004`.

Cuando un Titulo exija una Practica deberá existir un `TituloPractica` que determine la Practica exigida y las condiciones aplicables.

`PRC-004` utiliza dicha exigencia, pero no la define.

**Clasificación:** regla de negocio contextual.

---

#### RN-PRA-002 — Practica no implica exigencia para todos los Títulos

`RN-PRA-002` constituye una regla de negocio contextual para `PRC-004`.

La existencia de una Practica o de su clasificación mediante `Tipo` no deberá implicar que sea obligatoria para todos los Títulos.

**Clasificación:** regla de negocio contextual.

---

#### RN-PRA-006 — Reconocimiento de una realización anterior

`RN-PRA-006` constituye una regla de negocio contextual para `PRC-004`.

Una realización anterior solo podrá satisfacer posteriormente un `TituloPractica` cuando continúe siendo válida y sea reconocida expresamente cuando corresponda.

`PRC-004` conserva la realización original, pero no crea el reconocimiento.

**Clasificación:** regla de negocio contextual.

---

#### RN-PRA-007 — Trazabilidad del reconocimiento de Practica

`RN-PRA-007` constituye una regla de negocio contextual para `PRC-004`.

Cuando una realización sea utilizada mediante reconocimiento deberá conservarse la relación con el antecedente que justifique dicha decisión.

**Clasificación:** regla de negocio contextual.

---

#### RN-PRA-008 — Prácticas ante traslado o cambio de titulación

`RN-PRA-008` constituye una regla de negocio contextual para `PRC-004`.

Un traslado o cambio de titulación posterior no deberá eliminar los `AlumnoActaPractica` obtenidos anteriormente.

Su posible utilización en el nuevo contexto dependerá del reconocimiento correspondiente.

**Clasificación:** regla de negocio contextual.

---

#### RN-CAL-005 — Planificación mediante EventoCalendario

`RN-CAL-005` constituye una regla de negocio contextual para `PRC-004`.

Las prácticas que requieran planificación temporal podrán utilizar `EventoCalendario`.

`EventoCalendario` no deberá sustituir el hecho funcional de realización.

**Clasificación:** regla de negocio contextual.

---

#### RN-CAL-006 — Reprogramación sin pérdida histórica

`RN-CAL-006` constituye una regla de negocio contextual para `PRC-004`.

Una reprogramación no deberá eliminar la planificación anterior cuando resulte funcional o históricamente relevante.

**Clasificación:** regla de negocio contextual.

---

#### RN-CAL-007 — Efectos de la reprogramación

`RN-CAL-007` constituye una regla de negocio contextual para `PRC-004`.

Cuando una reprogramación afecte a:

* participantes;
* recursos;
* lugares;
* comunicaciones;
* u otras condiciones,

deberán revisarse los elementos dependientes que resulten afectados.

**Clasificación:** regla de negocio contextual.

---

#### RN-PRA-009 — Composición interna de una Practica reglamentaria

`RN-PRA-009` constituye una regla directa condicionada de `PRC-004`. Una Practica reglamentaria podrá estar compuesta por bloques, contenidos, objetivos, ejercicios, actuaciones o componentes de distinta naturaleza sin que cada elemento deba convertirse automáticamente en Practica independiente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-PRA-010 — Distribución interna, sesiones y régimen de impartición

`RN-PRA-010` constituye una regla directa condicionada cuando la validez de la Practica dependa de distribución de horas, sesiones, descansos, modalidad u otras condiciones internas de impartición.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-PRA-011 — Realización combinada sin pérdida de identidad

`RN-PRA-011` será aplicable cuando varias actividades o requisitos compartan una realización. La combinación no deberá eliminar la identidad ni impedir determinar el cumplimiento de cada requisito.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-PRA-012 — Comunicación administrativa y realización son hechos distintos

Las comunicaciones administrativas asociadas a la Practica no deberán utilizarse como sustituto del hecho de realización ni viceversa.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-PRA-013 — Certificación y visado no sustituyen la realización

La certificación o visado de una Practica deberá conservarse como actuación relacionada con la realización que acredita o valida, sin confundirse con la propia actividad formativa.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-PRA-014 — Requisito pendiente no implica impedimento automático de realización

Un Requisito pendiente del `AlumnoActa` no deberá impedir por sí solo su participación en una ActaPractica cuando pueda satisfacerse válidamente con posterioridad. Solo tendrá carácter previo e impeditivo cuando una regla aplicable así lo determine.

**Clasificación:** regla de negocio directa.

---

#### RN-PRA-015 — Condiciones de realización según su ámbito responsable

Cada condición deberá resolverse mediante el mecanismo funcional correspondiente al sujeto y ámbito al que afecte. No deberán transformarse artificialmente las condiciones del Instructor, LugarPractica, recursos u organización en CumplimientoRequisito del AlumnoActa.

**Clasificación:** regla de negocio directa.

---

#### RN-PRA-016 — Actuación preparatoria y condición resultante son hechos distintos

Las actuaciones destinadas a preparar, obtener, presentar, contratar, pagar, comprobar o disponer de una condición necesaria deberán mantenerse diferenciadas de la condición perseguida y del Documento, Pago, autorización, póliza, comunicación u otro resultado obtenido.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-PRA-017 — Las condiciones individuales pueden variar durante la vida del Acta

Las condiciones y circunstancias individuales del `AlumnoActa` deberán reevaluarse cuando afecten a una actividad concreta y no únicamente en el momento de incorporación. La no asistencia a una realización prevista no deberá generar ficticiamente una participación efectiva y podrá existir una realización posterior en otro `ActaPractica` cuando resulte permitido.

**Clasificación:** regla de negocio directa.

---

#### RN-EVA-008 — Un Resultado favorable no implica la obtención automática del Titulo

`RN-EVA-008` constituye una regla de negocio contextual para `PRC-004`.

Un Resultado favorable en `AlumnoActaPractica` no deberá interpretarse automáticamente como cumplimiento de todas las condiciones necesarias para obtener el Titulo.

La determinación de la situación académica deberá considerar posteriormente el conjunto de condiciones aplicables al `AlumnoActa`.

**Clasificación:** regla de negocio contextual.

---

#### RN-SEG-001 — Autorización efectiva

`RN-SEG-001` constituye una regla de negocio transversal y contextual para `PRC-004`.

La autorización de un Usuario para realizar una operación deberá mantenerse diferenciada de la validez funcional de la realización.

**Clasificación:** regla de negocio transversal y contextual.

---

### 12.3. Reglas fuera de la trazabilidad directa

No deberán considerarse reglas directas de `PRC-004` aquellas cuyo objeto principal sea:

* definición general del Titulo;
* preparación general del Acta;
* incorporación de Alumnos;
* reconocimiento como decisión funcional;
* traslado;
* cambio de titulación;
* Examen;
* convocatoria;
* situación académica final;
* gestión económica general, sin perjuicio de las ObligacionEconomica o Pagos que actúen como condición o actuación preparatoria de la Practica;
* gestión general de comunicaciones, sin perjuicio de las comunicaciones administrativas directamente asociadas a la Practica;
* seguridad administrativa;
* o cierre del Acta.

Su posible relación con una Practica deberá tratarse desde el proceso correspondiente.

---

### 12.4. Criterio de frontera de las reglas de negocio

Las reglas de negocio de `PRC-004` deberán interpretarse conforme al siguiente principio:

**PRC-004 deberá conservar el hecho concreto ocurrido, sus participaciones individuales, las condiciones bajo las que se produjo y el Resultado cuando corresponda, manteniendo diferenciada la existencia material de la actuación de su validez y de sus efectos posteriores.**

La realización no deberá confundirse con:

* exigencia académica;
* planificación;
* reconocimiento;
* traslado;
* cambio de titulación;
* ni situación académica final.

---

## 13. Procesos relacionados

### 13.1. PRC-001 — Gestionar las condiciones de un Titulo

`PRC-001` determina las condiciones generales del Titulo.

Cuando una Practica sea exigida mediante `TituloPractica`, `PRC-004` deberá utilizar dicha exigencia sin redefinirla.

---

### 13.2. PRC-002 — Crear y preparar un Acta

`PRC-002` determina las condiciones concretas y las prácticas previstas para el Acta.

`PRC-004` deberá utilizar dicho contexto para gestionar las realizaciones concretas.

---

### 13.3. PRC-003 — Incorporar un Alumno a un Acta

`PRC-003` constituye el `AlumnoActa` que posteriormente podrá participar en una Practica.

Las condiciones comprobadas durante la incorporación no deberán considerarse inmutables durante toda la vida del Acta. `PRC-004` deberá reevaluar aquellas que resulten relevantes para la realización concreta.

`PRC-004` deberá registrar la participación individual efectiva mediante `AlumnoActaPractica`. Una ausencia respecto de una realización prevista no deberá convertirse ficticiamente en participación realizada.

---

### 13.4. PRC-005 — Reconocer antecedentes académicos

Cuando una Practica realizada anteriormente deba utilizarse para satisfacer un `TituloPractica` posterior deberá gestionarse el reconocimiento correspondiente mediante `PRC-005`.

`PRC-004` no deberá duplicar la realización histórica para representar su reconocimiento.

---

### 13.5. PRC-007 — Determinar la situación académica de un AlumnoActa

`PRC-007` podrá utilizar posteriormente:

* `AlumnoActaPractica`;
* Resultados;
* satisfacción de `TituloPractica`;
* y demás hechos académicos

para determinar la situación académica del `AlumnoActa`.

`PRC-004` no deberá determinar por sí mismo la situación académica final.

---

### 13.6. PRC-008 — Trasladar un Alumno entre Actas

Un traslado posterior deberá conservar las realizaciones prácticas anteriores.

La posible utilización de dichas realizaciones dentro del contexto de destino deberá resolverse mediante reconocimiento cuando corresponda.

---

### 13.7. PRC-009 — Gestionar un cambio de titulación

Un cambio de titulación no deberá eliminar las realizaciones prácticas históricas.

La aplicación de dichas realizaciones a los `TituloPractica` del nuevo Titulo deberá revisarse conforme a las reglas aplicables.

---

### 13.8. PRC-010 — Planificar y reprogramar una actividad

Cuando una Practica necesite planificación temporal deberá utilizarse `PRC-010`.

La planificación y la realización efectiva deberán mantenerse diferenciadas.

---

### 13.9. PRC-011 — Asignar recursos a una actividad

Cuando una Practica necesite recursos cuya asignación requiera gestión específica deberá utilizarse `PRC-011`.

`PRC-004` deberá comprobar que los recursos utilizados satisfacen las condiciones aplicables.

---

### 13.10. PRC-012 — Gestionar un Desplazamiento

Cuando la realización requiera transportar personas o recursos deberá utilizarse `PRC-012`.

El Desplazamiento deberá mantenerse diferenciado de la Practica que lo origina.

---

### 13.11. PRC-013 — Acreditar un requisito mediante evidencia

Cuando una condición relacionada con la Practica deba acreditarse mediante evidencia y dicha acreditación constituya un hecho funcional independiente deberá utilizarse `PRC-013`.

---

### 13.12. PRC-014 — Gestionar una comunicación

Cuando la organización, modificación o realización de una Practica genere una necesidad de comunicación deberá utilizarse `PRC-014`.

La comunicación deberá mantener relación con su origen cuando resulte necesaria para su interpretación.

---

### 13.13. PRC-017 — Cerrar un Acta

El cierre del Acta podrá necesitar considerar las realizaciones y participaciones prácticas desarrolladas dentro de ella.

`PRC-004` no implica por sí mismo el cierre del Acta.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio de conservación

Deberá conservarse información funcional suficiente para reconstruir posteriormente el significado de una realización de Practica.

No deberá depender exclusivamente del estado actual de los conceptos relacionados.

---

### 14.2. Practica

Deberá poder determinarse qué Practica fue realizada.

Los cambios posteriores sobre su denominación, clasificación o condiciones generales no deberán reinterpretar automáticamente la realización histórica.

---

### 14.3. ActaPractica

Deberá poder identificarse el `ActaPractica` que representa la realización concreta.

Cuando existan distintas realizaciones de una misma Practica deberán mantenerse diferenciadas.

---

### 14.4. AlumnoActaPractica

Deberá poder determinarse:

* qué `AlumnoActa` participó;
* en qué `ActaPractica`;
* y cuál fue el Resultado cuando corresponda.

La participación histórica no deberá modificarse para representar un reconocimiento posterior.

---

### 14.5. Instructor

Cuando intervenga Instructor deberá conservarse suficiente información para determinar:

* qué Instructor participó;
* en qué realización;
* y bajo qué contexto.

Los cambios posteriores en sus datos o capacitación no deberán modificar automáticamente la interpretación de su participación histórica.

---

### 14.6. Capacitación

Cuando la validez de la realización dependa de capacitación del Instructor deberá poder determinarse qué condición resultaba aplicable y si se encontraba vigente en el momento exigido.

---

### 14.7. Lugar y recursos

Cuando el lugar o determinados recursos formen parte de las condiciones relevantes deberá poder determinarse cuáles fueron utilizados.

Deberán poder distinguirse, cuando existan, el LugarPractica previsto o asignado, el comunicado y el efectivamente utilizado. Si una realización necesitó varios lugares o partes diferenciadas, deberá conservarse el lugar correspondiente a cada TramoActaPractica cuando se haya requerido esa granularidad.

Los cambios posteriores en dichos elementos no deberán modificar el significado histórico de la realización.

---

### 14.8. Fechas

Las Fechas funcionales necesarias deberán conservarse mediante `Fecha` y `Tipo`.

Deberán poder diferenciarse, cuando corresponda:

* planificación;
* realización efectiva;
* inicio;
* finalización;
* Resultado;
* y vigencia de condiciones relacionadas.

Las marcas temporales técnicas no deberán sustituir estos hechos.

---

### 14.9. Resultado

Cuando exista Resultado deberá conservarse asociado a la participación individual correspondiente.

Los cambios posteriores de criterios o condiciones académicas no deberán alterar automáticamente el Resultado histórico obtenido.

---

### 14.10. Satisfacción de TituloPractica

Cuando una realización haya permitido satisfacer un `TituloPractica` deberá poder reconstruirse el fundamento funcional de dicha satisfacción.

La realización y la satisfacción deberán mantenerse diferenciadas.

---

### 14.11. Reconocimientos posteriores

Cuando una realización histórica sea utilizada posteriormente mediante reconocimiento deberá conservarse:

* la realización original;
* el nuevo contexto;
* y la relación que justifique el reconocimiento.

La realización original no deberá duplicarse ni transformarse.

---

### 14.12. Traslado y cambio de titulación

Un traslado o cambio de titulación posterior no deberá eliminar:

* `ActaPractica`;
* `AlumnoActaPractica`;
* Resultados;
* ni demás antecedentes válidos.

Su aplicabilidad al nuevo contexto deberá determinarse independientemente.

---

### 14.13. Auditoria

Las acciones relevantes podrán quedar sujetas a Auditoria conforme a las reglas generales.

Sin embargo:

**Auditoria no sustituye histórico funcional.**

La reconstrucción de:

* realización;
* participantes;
* condiciones;
* Fechas;
* Resultados;
* ni satisfacción académica

no deberá depender exclusivamente de registros técnicos de Auditoria.

---

## 15. Resultado consolidado del proceso

`PRC-004` puede representarse mediante el siguiente recorrido:

`identificar Acta y contexto`

→

`identificar Practica`

→

`determinar TituloPractica cuando corresponda`

→

`identificar o constituir ActaPractica cuando necesite identidad funcional propia o exista participación individual`

→

`determinar condiciones aplicables`

→

`determinar Instructor cuando corresponda`

→

`comprobar capacitación cuando resulte exigible`

→

`determinar LugarPractica`

→

`determinar Buque y recursos cuando corresponda`

→

`determinar necesidades logísticas`

→

`determinar Fechas funcionales`

→

`identificar AlumnoActa participante`

→

`registrar AlumnoActaPractica`

→

`registrar Resultado cuando corresponda`

→

`determinar si puede satisfacer TituloPractica`

→

`comprobar coherencia`

→

`consolidar realización`

→

`conservar histórico funcional`

El resultado constituye:

**una realización concreta de Practica correctamente contextualizada y, cuando exista participación individual, uno o varios `AlumnoActaPractica` que permitan interpretar quién participó y qué Resultado obtuvo cuando corresponda.**

Puede permitir además determinar si un `TituloPractica` queda satisfecho para un `AlumnoActa`.

No constituye por sí mismo:

* reconocimiento de antecedentes;
* satisfacción de otras prácticas;
* cumplimiento completo de los requisitos del Titulo;
* situación académica final;
* participación en Examen;
* obtención del Titulo;
* ni cierre del Acta.

---

## 16. Referencias

### 16.1. Documentos de procesos

* `PRC-000 — Marco y Catálogo de Procesos`.
* `PRC-001 — Gestionar las condiciones de un Titulo`.
* `PRC-002 — Crear y preparar un Acta`.
* `PRC-003 — Incorporar un Alumno a un Acta`.
* `PRC-005 — Reconocer antecedentes académicos`.
* `PRC-007 — Determinar la situación académica de un AlumnoActa`.
* `PRC-008 — Trasladar un Alumno entre Actas`.
* `PRC-009 — Gestionar un cambio de titulación`.
* `PRC-010 — Planificar y reprogramar una actividad`.
* `PRC-011 — Asignar recursos a una actividad`.
* `PRC-012 — Gestionar un Desplazamiento`.
* `PRC-013 — Acreditar un requisito mediante evidencia`.
* `PRC-014 — Gestionar una comunicación`.
* `PRC-017 — Cerrar un Acta`.

---

### 16.2. Dominio

* `DOM-001 — Glosario del dominio`.
* `DOM-002 — Reglas de negocio del dominio`.
* `DOM-003 — Modelo conceptual del dominio`.

---

### 16.3. Requisitos funcionales

* `RF-000 — Marco y catálogo de requisitos funcionales`.
* `RF-PRA-002 — Representar una realización concreta de Practica mediante ActaPractica`.
* `RF-PRA-003 — Registrar la participación y Resultado individual de una Practica`.
* `RF-PRA-004 — Determinar la satisfacción de un TituloPractica`.
* `RF-PRA-005 — Validar las condiciones de realización de una Practica`.
* `RF-INS-001 — Registrar la participación contextual de una Persona como Instructor`.
* `RF-INS-002 — Validar la capacitación de un Instructor para una actividad`.
* `RF-EVA-003 — Conservar los Resultados académicos en su contexto`.
* `RF-NOR-003 — Determinar el cumplimiento individual y temporal de requisitos`.
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`.
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`.
* `RF-AUD-004 — Conservar evidencia suficiente del cumplimiento de requisitos`.

La trazabilidad funcional directa de `PRC-004` queda establecida en la sección 11.

---

### 16.4. Reglas de negocio

* `DOM-002 — Reglas de negocio del dominio`.

Las reglas directas y contextuales aplicables a `PRC-004` quedan establecidas en la sección 12.

---
