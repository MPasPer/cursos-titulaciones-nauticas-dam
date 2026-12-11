# PRC-005 — Reconocer antecedentes académicos

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Reconocer antecedentes académicos |
| **Identificador** | `PRC-005` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-22 |
| **Última revisión** | 2026-09-27 |
| **Descripción** | Define el proceso mediante el que se reconoce expresamente un antecedente académico válido de un Alumno para que pueda utilizarse en un contexto posterior, conservando su procedencia, aplicabilidad, evidencia y trazabilidad histórica. |
| **Documentos relacionados** | `PRC-000` · `PRC-003` · `PRC-004` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `PRC-000` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | Alumno, AlumnoActa, antecedente académico, reconocimiento, procedencia, evidencia, Documento, Resultado, AlumnoActaPractica, TituloPractica, requisito, histórico funcional |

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

El propósito de `PRC-005` es describir el recorrido funcional mediante el que un antecedente académico previamente existente puede ser reconocido expresamente para utilizarse en un contexto académico posterior.

El reconocimiento deberá permitir determinar:

* qué Alumno es titular del antecedente;
* cuál es el antecedente de origen;
* qué evidencia permite considerar válido dicho antecedente;
* en qué contexto posterior pretende utilizarse;
* qué condición se pretende satisfacer;
* si el antecedente resulta aplicable a dicha condición;
* y qué relación funcional existe entre el antecedente de origen y el reconocimiento resultante.

El reconocimiento no deberá presumirse únicamente por:

* coincidencia de denominación;
* categoría;
* clasificación mediante `Tipo`;
* similitud entre actividades;
* similitud entre Títulos;
* ni por pertenecer el antecedente al mismo Alumno.

`PRC-005` deberá conservar la procedencia del reconocimiento de forma que pueda reconstruirse posteriormente qué hecho, actividad, Resultado, Documento u otro antecedente justificó la decisión.

---

## 2. Alcance

### 2.1. Incluido en el proceso

El proceso comprende, cuando corresponda:

* identificación del Alumno;
* identificación del contexto académico en el que pretende aplicarse el reconocimiento;
* identificación de la condición que se pretende satisfacer;
* identificación del antecedente académico de origen;
* determinación de la naturaleza del antecedente;
* comprobación de su validez;
* comprobación de su aplicabilidad al nuevo contexto;
* determinación de la evidencia disponible;
* validación de dicha evidencia cuando resulte necesaria;
* comprobación de vigencia cuando corresponda;
* determinación de la necesidad de reconocimiento expreso;
* determinación y consolidación del reconocimiento;
* conservación de la relación entre reconocimiento y antecedente;
* conservación de la relación con la condición que pretende satisfacerse;
* determinación de las Fechas funcionales relevantes;
* comprobación de coherencia;
* y conservación del histórico funcional.

---

### 2.2. Fuera del proceso

No pertenece directamente a `PRC-005`:

* crear el antecedente histórico cuando realmente no exista;
* registrar como realizada actualmente una actividad que pertenece al pasado;
* crear una Practica ficticia para representar una Practica anterior;
* crear un `AlumnoActaPractica` ficticio para representar un reconocimiento;
* modificar un Resultado histórico para adaptarlo al nuevo contexto;
* cambiar el Acta de origen de un antecedente;
* trasladar automáticamente un requisito satisfecho entre Títulos;
* considerar acreditada información académica únicamente porque haya sido declarada por el Alumno;
* redefinir las condiciones generales de un Titulo;
* modificar los requisitos o prerrequisitos del Titulo;
* determinar la situación académica final del `AlumnoActa`;
* ejecutar un traslado entre Actas;
* gestionar un cambio de titulación;
* ni sustituir el proceso general de acreditación documental cuando dicha acreditación constituya un hecho funcional independiente.

Estas responsabilidades pertenecen a otros procesos o ámbitos funcionales.

---

### 2.3. Antecedente académico

Un antecedente académico representa un hecho formativo previo conocido sobre un Alumno.

Podrá proceder, entre otros, de:

* actividad desarrollada previamente dentro del Sistema;
* Practica realizada anteriormente;
* Resultado académico previo;
* titulación previa;
* Documento acreditativo;
* actividad realizada externamente;
* antecedente previamente reconocido, conservando la procedencia del reconocimiento anterior;
* evidencia interna válida;
* evidencia externa;
* u otro hecho académico suficientemente determinado.

La existencia de un antecedente no deberá implicar automáticamente:

* que continúe siendo válido;
* que resulte aplicable a cualquier contexto posterior;
* que satisfaga cualquier requisito;
* ni que se encuentre reconocido.

---

### 2.4. Reconocimiento

El reconocimiento representa la decisión funcional mediante la que un antecedente válido puede utilizarse para satisfacer una condición posterior determinada.

Deberán mantenerse diferenciados:

**Antecedente**

→ hecho, actividad, Documento, Resultado o situación previa.

**Reconocimiento**

→ decisión que permite utilizar dicho antecedente en un contexto posterior concreto.

**Condición satisfecha**

→ consecuencia académica que puede producir el reconocimiento cuando este resulte válido y aplicable.

La existencia del antecedente no deberá implicar automáticamente reconocimiento.

La existencia de reconocimiento tampoco deberá implicar satisfacción de cualquier condición distinta de aquella para la que resulte aplicable.

---

### 2.5. Antecedente y evidencia

El antecedente y la evidencia que permite acreditarlo deberán mantenerse diferenciados.

Por ejemplo:

* una titulación previa constituye el antecedente;
* el Documento correspondiente puede constituir la evidencia;
* una Practica anterior constituye el antecedente;
* su `AlumnoActaPractica` y Resultado pueden constituir evidencia interna;
* una actividad externa constituye el antecedente;
* un certificado u otro Documento puede constituir su evidencia.

Cuando un hecho válido ya se encuentre registrado dentro del Sistema no deberá exigirse artificialmente un Documento externo adicional salvo que una regla aplicable lo exija expresamente.

Cuando el antecedente proceda del exterior podrá requerirse evidencia externa válida.

---

### 2.6. Información declarada y acreditación

La información académica declarada por el Alumno podrá formar parte de su historial académico conocido.

Sin embargo, no deberá considerarse automáticamente acreditada cuando resulte necesario demostrar formalmente:

* la existencia del antecedente;
* su contenido;
* su Resultado;
* su duración;
* su fecha;
* su vigencia;
* o cualquier otra condición necesaria para efectuar el reconocimiento.

Cuando resulte necesaria acreditación formal deberá utilizarse una evidencia válida conforme a las reglas aplicables.

---

### 2.7. Reconocimiento y satisfacción de requisitos

Un reconocimiento podrá permitir considerar satisfecha una condición posterior únicamente cuando:

* el antecedente sea válido;
* resulte aplicable;
* exista evidencia suficiente cuando sea necesaria;
* el reconocimiento se haya realizado expresamente cuando corresponda;
* y la condición concreta admita ser satisfecha mediante dicho antecedente.

No deberá considerarse que un antecedente satisfecho en un contexto anterior cumple automáticamente:

* cualquier requisito posterior;
* cualquier `TituloPractica`;
* cualquier prerrequisito;
* cualquier condición de otra titulación;
* ni cualquier exigencia de otra Acta.

La satisfacción deberá determinarse dentro del contexto funcional correspondiente.

---

### 2.8. Reconocimiento de prácticas

Cuando el antecedente corresponda a una Practica realizada anteriormente deberá conservarse la realización original.

No deberá generarse un nuevo `AlumnoActaPractica` únicamente para aparentar que la Practica ha sido realizada nuevamente en el contexto posterior.

Cuando un `TituloPractica` pueda satisfacerse mediante reconocimiento deberá conservarse la relación entre:

* el `TituloPractica` que se pretende satisfacer;
* el antecedente de origen;
* el `AlumnoActaPractica` histórico cuando exista;
* el Documento u otra evidencia utilizada;
* y el reconocimiento realizado.

La coincidencia de Practica o de `Tipo` no deberá implicar reconocimiento automático.

---

### 2.9. Reconocimiento y cambio de contexto

Los antecedentes académicos deberán conservarse aunque posteriormente el Alumno:

* se incorpore a otra Acta;
* sea trasladado entre Actas;
* cambie de titulación;
* o participe en nuevos procesos académicos.

La existencia del antecedente deberá permanecer inalterada.

Lo que deberá reevaluarse será:

* su validez;
* su aplicabilidad;
* y la necesidad de un nuevo reconocimiento

respecto del nuevo contexto.

Un cambio de contexto no deberá reescribir el antecedente original.

---

### 2.10. Procedencia del reconocimiento

Todo reconocimiento deberá conservar suficiente información para determinar de qué antecedente procede.

Cuando una condición se considere satisfecha mediante reconocimiento deberá poder reconstruirse:

* el antecedente de origen;
* el Alumno al que pertenece;
* la evidencia utilizada;
* el contexto para el que fue reconocido;
* la condición que permitió satisfacer;
* la Fecha funcional correspondiente;
* y cualquier circunstancia relevante para interpretar la decisión.

No deberá existir un reconocimiento cuya justificación dependa únicamente de un registro técnico de Auditoria.

---

### 2.11. Histórico funcional

Los cambios posteriores en:

* el Titulo;
* la Normativa;
* las condiciones de obtención;
* la clasificación mediante `Tipo`;
* los Documentos;
* los Resultados;
* la Configuracion;
* el Acta;
* u otras fuentes relacionadas

no deberán modificar automáticamente el significado histórico de un reconocimiento ya realizado.

La información funcional necesaria para reconstruir su significado deberá conservarse independientemente de Auditoria.

---

## 3. Objetivo del proceso

El objetivo de `PRC-005` es:

**reconocer expresamente un antecedente académico válido para que pueda utilizarse dentro de un contexto académico posterior, conservando su procedencia, evidencia, aplicabilidad y trazabilidad histórica.**

El proceso deberá permitir determinar de forma independiente:

* el Alumno titular del antecedente;
* el antecedente académico de origen;
* la evidencia disponible para acreditarlo cuando resulte necesaria;
* el contexto académico de destino;
* la condición concreta que pretende satisfacerse;
* la validez del antecedente;
* su aplicabilidad al nuevo contexto;
* y el reconocimiento resultante.

El reconocimiento deberá mantener diferenciados tres hechos funcionales distintos:

`antecedente`

→ representa el hecho académico previo.

`reconocimiento`

→ representa la decisión funcional que permite utilizar dicho antecedente.

`cumplimiento de requisito`

→ representa la consecuencia contextual mediante la que un `AlumnoActa` puede considerar satisfecha una condición aplicable.

La existencia de cualquiera de estos hechos no deberá implicar automáticamente la existencia de los demás.

---

## 4. Inicio

`PRC-005` podrá iniciarse cuando exista la necesidad de determinar si un antecedente académico previamente existente puede utilizarse dentro de un nuevo contexto académico.

Para consolidar un reconocimiento deberá poder identificarse suficientemente:

* el Alumno titular del antecedente;
* el contexto académico de destino;
* un `AlumnoActa` de destino existente;
* la condición o requisito que se pretende satisfacer;
* el antecedente de origen;
* y la información disponible para justificar su validez.

El proceso podrá partir de antecedentes internos registrados dentro del Sistema o de antecedentes externos acreditados mediante evidencia válida.

La existencia de información declarada por el Alumno no deberá ser suficiente cuando las reglas aplicables exijan acreditación formal.

---

## 5. Resultado

El resultado normal de `PRC-005` será:

**un reconocimiento académico expresamente determinado que permita utilizar un antecedente válido para satisfacer una condición concreta dentro de un contexto funcional determinado, conservando la relación con su procedencia.**

El resultado deberá permitir reconstruir posteriormente:

* qué antecedente fue reconocido;
* a qué Alumno pertenece;
* qué evidencia justificó el reconocimiento cuando corresponda;
* para qué contexto académico resultó aplicable;
* qué requisito o condición permitió satisfacer;
* cuándo se produjo el reconocimiento;
* y cuál fue la procedencia funcional de la decisión.

El reconocimiento no deberá modificar:

* el antecedente original;
* la realización histórica;
* el Resultado histórico;
* el Documento de origen;
* ni el contexto académico donde dicho antecedente se produjo.

Deberá conservarse la identidad histórica del hecho original.

La finalización de `PRC-005` no deberá implicar automáticamente:

* la creación de una nueva Practica;
* la creación de un nuevo `AlumnoActaPractica`;
* la modificación del Resultado histórico;
* la realización efectiva de una nueva actividad;
* la modificación de las condiciones generales del Titulo;
* la modificación del Acta de origen;
* la obtención automática del Titulo;
* ni la determinación completa de la situación académica del `AlumnoActa`.

---

## 6. Participantes

### 6.1. Alumno

El reconocimiento deberá corresponder siempre al Alumno titular del antecedente académico.

No deberá utilizarse un antecedente perteneciente a otro Alumno como fundamento del reconocimiento salvo que exista un mecanismo específico del dominio que expresamente lo permita.

La identidad del Alumno deberá mantenerse independiente del contexto académico donde posteriormente se utilice el reconocimiento.

---

### 6.2. AlumnoActa

Cada `Reconocimiento` pertenece exactamente a un `AlumnoActa` de destino, conforme a `DOM-003 §6.2.2`. No se consolidará un reconocimiento formal dirigido a una participación futura todavía inexistente.

El cumplimiento de una condición deberá interpretarse dentro del contexto del `AlumnoActa`.

Un mismo Alumno podrá disponer de distintos `AlumnoActa` y el reconocimiento podrá resultar aplicable en unos contextos y no en otros.

La existencia de un antecedente válido para un contexto no deberá implicar automáticamente su aplicación a todos los `AlumnoActa` del mismo Alumno.

---

### 6.3. Participante responsable

El reconocimiento deberá ser gestionado por un participante con responsabilidad funcional suficiente para realizar dicha decisión conforme a las reglas aplicables.

La decisión de reconocer un antecedente académico y su consolidación constituyen una operación protegida. Antes de permitirla deberá comprobarse la autorización efectiva del Usuario para la capacidad de **reconocer antecedentes académicos** en el ámbito aplicable al `AlumnoActa` de destino, mediante los Roles y Permisos aplicables conforme a `RF-SEG-001`, `RN-SEG-001` y `PRC-016`. Ser `Gestor` en el proceso no concederá por sí solo esa autorización; tampoco se reserva un Rol exclusivo ni un identificador técnico de Permiso en este documento.

La autorización técnica del Usuario y la validez funcional del reconocimiento deberán mantenerse diferenciadas.

Disponer de autorización para ejecutar la operación no deberá convertir automáticamente en válido un reconocimiento que incumpla las condiciones del dominio.

---

### 6.4. Evidencia documental o interna

Cuando resulte necesaria evidencia para justificar el reconocimiento podrán intervenir diferentes elementos del dominio.

La evidencia podrá proceder, según corresponda, de:

* `Documento`;
* Resultado;
* `AlumnoActaPractica`;
* histórico funcional existente;
* titulación previa;
* reconocimiento anterior válido, conservando la relación con el antecedente que lo justificó;
* evidencia externa;
* u otro antecedente admitido.

La evidencia deberá conservarse diferenciada del antecedente y del reconocimiento.

---

### 6.5. Otros participantes

Según la naturaleza del antecedente podrán intervenir otros participantes del dominio únicamente cuando resulten necesarios para interpretar correctamente su procedencia o validez.

La participación de terceros no deberá modificar la titularidad del antecedente ni sustituir la evidencia necesaria para justificar el reconocimiento.

---

## 7. Información y conceptos implicados

### 7.1. Antecedente académico

Un antecedente académico representa un hecho previo perteneciente al historial del Alumno que puede resultar relevante dentro de un contexto posterior.

Podrá corresponder, entre otros, a:

* una Practica realizada;
* un `AlumnoActaPractica`;
* un Resultado;
* una titulación previa;
* un Documento acreditativo;
* una actividad externa;
* un antecedente previamente reconocido, conservando la procedencia del reconocimiento anterior;
* un requisito previamente satisfecho;
* u otro hecho académico válido.

El antecedente deberá conservar su identidad propia independientemente de los reconocimientos posteriores que puedan derivarse de él.

---

### 7.2. Reconocimiento

El reconocimiento representa la decisión funcional mediante la que un antecedente válido se considera utilizable dentro de un contexto académico concreto.

Deberá mantenerse diferenciado de:

* el antecedente original;
* la evidencia utilizada;
* el requisito que se pretende satisfacer;
* y el cumplimiento resultante cuando corresponda.

El reconocimiento no deberá interpretarse como una modificación del antecedente.

Tampoco deberá utilizarse como sustituto de la realización histórica original.

---

### 7.3. Condición o requisito de destino

Todo reconocimiento deberá producirse respecto de una condición concreta existente dentro del contexto de destino.

La condición podrá corresponder, según el caso, a:

* un requisito;
* un prerrequisito;
* un `TituloPractica`;
* una condición académica;
* u otra exigencia admitida por el dominio.

La existencia del antecedente no deberá implicar automáticamente que satisfaga cualquier condición distinta de aquella cuya aplicabilidad haya sido comprobada.

---

### 7.4. Cumplimiento de requisito

El cumplimiento de requisito representa la situación contextual mediante la que un `AlumnoActa` satisface una condición aplicable.

Deberá mantenerse diferenciado de:

* el requisito exigido;
* el antecedente utilizado;
* la evidencia;
* y el reconocimiento.

Un reconocimiento podrá constituir el fundamento que permita considerar satisfecho un requisito cuando resulte válido y aplicable.

La existencia de un Documento o de un antecedente no deberá implicar automáticamente el cumplimiento.

---

### 7.5. Evidencia

La evidencia representa la información que permite justificar funcional o documentalmente la validez de un antecedente o de un cumplimiento.

Podrá corresponder a:

* un Resultado;
* un `Documento`;
* evidencia interna existente;
* un `AlumnoActaPractica`;
* una titulación previa;
* un antecedente previamente reconocido, conservando la procedencia del reconocimiento anterior;
* o cualquier otro mecanismo admitido.

La evidencia deberá conservar suficiente relación con el reconocimiento cuando resulte necesaria para reconstruir posteriormente su fundamento.

---

### 7.6. Documento

Cuando el antecedente proceda del exterior o las reglas aplicables exijan acreditación formal deberá utilizarse un Documento válido como evidencia.

El Documento deberá mantenerse diferenciado de:

* el antecedente;
* el reconocimiento;
* y el requisito satisfecho.

La mera existencia de un Documento no deberá implicar automáticamente que el reconocimiento resulte procedente.

Del mismo modo, un antecedente interno válido no deberá obligar artificialmente a duplicar su acreditación mediante un Documento externo salvo que una condición aplicable así lo exija.

---

### 7.7. Resultado

Un Resultado académico previo podrá constituir un antecedente o una evidencia válida cuando resulte aplicable al reconocimiento.

El Resultado deberá conservar su contexto histórico original.

No deberá modificarse para adaptarlo al nuevo contexto ni duplicarse como si hubiese sido obtenido nuevamente.

Su utilización posterior deberá realizarse mediante reconocimiento cuando corresponda.

---

### 7.8. AlumnoActaPractica

Cuando el antecedente corresponda a una Practica realizada anteriormente, deberá conservarse el `AlumnoActaPractica` histórico original.

El reconocimiento no deberá crear un nuevo `AlumnoActaPractica`.

Deberán mantenerse diferenciados:

`AlumnoActaPractica`

→ representa la participación histórica real.

`Reconocimiento`

→ representa la decisión posterior que permite utilizar dicha participación como antecedente válido.

La coincidencia de Practica no deberá implicar reconocimiento automático.

---

### 7.9. TituloPractica

Un `TituloPractica` representa una exigencia general de un Titulo.

Cuando un reconocimiento pretenda satisfacer un `TituloPractica`, deberá comprobarse expresamente que el antecedente resulta válido y aplicable para dicha exigencia.

Deberán mantenerse diferenciados:

`TituloPractica`

→ qué se exige.

`Antecedente reconocido`

→ qué permite acreditar la satisfacción para un Alumno concreto.

La existencia de un `TituloPractica` no deberá implicar la realización de la Practica ni la existencia de un reconocimiento.

---

### 7.10. Fecha

Las Fechas con significado funcional relacionadas con el reconocimiento deberán representarse mediante `Fecha`.

Podrán resultar necesarias, cuando corresponda:

* Fecha del antecedente;
* Fecha de emisión del Documento;
* Fecha de vigencia;
* Fecha del reconocimiento;
* Fecha de resolución;
* y cualquier otro hecho temporal relevante.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

---

### 7.11. Vigencia

La vigencia representa el periodo durante el que un antecedente, Documento, autorización, condición o elemento produce efectos válidos dentro del dominio.

Cuando la aplicabilidad del reconocimiento dependa de vigencia deberá comprobarse respecto del momento funcional correspondiente.

La existencia histórica del antecedente no deberá confundirse con su vigencia actual.

---

### 7.12. Normativa

La Normativa podrá establecer condiciones para determinar:

* qué antecedentes pueden reconocerse;
* qué evidencia resulta necesaria;
* qué requisitos pueden satisfacerse;
* qué equivalencias existen;
* y en qué circunstancias un reconocimiento resulta válido.

Los cambios posteriores de Normativa no deberán reinterpretar automáticamente un reconocimiento histórico ya consolidado.

Deberá conservarse el contexto funcional necesario para interpretar la decisión conforme a las condiciones aplicables en su momento.

---

### 7.13. Histórico funcional

El reconocimiento deberá conservar suficiente información para poder reconstruir posteriormente:

* el antecedente de origen;
* el Alumno titular;
* la evidencia utilizada;
* el contexto de destino;
* la condición satisfecha;
* las Fechas funcionales relevantes;
* y la procedencia de la decisión.

Los cambios posteriores en los elementos relacionados no deberán modificar automáticamente el significado histórico del reconocimiento.

La reconstrucción funcional no deberá depender exclusivamente de Auditoria.

---

## 8. Actividades principales

### 8.1. Identificar el Alumno

Deberá determinarse el Alumno titular del antecedente que pretende reconocerse.

La identidad del Alumno deberá mantenerse diferenciada del contexto académico de destino.

---

### 8.2. Identificar el contexto de destino

Deberá determinarse el contexto académico dentro del que se pretende utilizar el reconocimiento.

Deberá identificarse el `AlumnoActa` de destino existente, así como una condición concreta de ese contexto y un antecedente principal de origen.

El reconocimiento deberá interpretarse respecto de dicho contexto y no de forma genérica para cualquier recorrido académico.

---

### 8.3. Identificar la condición que se pretende satisfacer

Deberá determinarse expresamente:

* el requisito;
* el prerrequisito;
* el `TituloPractica`;
* u otra condición aplicable

que pretende satisfacerse mediante el reconocimiento.

No deberá iniciarse el reconocimiento sin conocer la finalidad funcional para la que se pretende utilizar el antecedente.

---

### 8.4. Identificar el antecedente de origen

Deberá determinarse el antecedente concreto que servirá como posible fundamento del reconocimiento.

Podrá corresponder a:

* `AlumnoActaPractica`;
* Resultado;
* Documento;
* titulación previa;
* actividad externa;
* antecedente previamente reconocido, conservando la procedencia del reconocimiento anterior;
* histórico interno;
* u otro antecedente admitido.

El antecedente deberá quedar perfectamente diferenciado de la evidencia que pueda acreditarlo.

---

### 8.5. Determinar la naturaleza del antecedente

Deberá identificarse qué clase de antecedente representa el hecho de origen.

Esta determinación permitirá aplicar las condiciones específicas que correspondan según su naturaleza.

No todos los antecedentes deberán validarse mediante el mismo mecanismo.

---

### 8.6. Obtener la evidencia disponible

Deberá determinarse qué evidencia existe para justificar la validez del antecedente cuando resulte necesaria.

La evidencia podrá ser:

* interna;
* documental;
* académica;
* administrativa;
* o de otra naturaleza admitida.

No deberá confundirse la existencia del antecedente con la disponibilidad de evidencia suficiente.

---

### 8.7. Comprobar la validez del antecedente

Deberá comprobarse que el antecedente resulta válido conforme a las reglas aplicables.

La comprobación podrá considerar, cuando corresponda:

* autenticidad;
* integridad;
* vigencia;
* contexto de obtención;
* Resultado;
* equivalencia;
* Normativa;
* y demás condiciones aplicables.

La mera similitud con otro antecedente no deberá ser suficiente.

---

### 8.8. Comprobar la aplicabilidad al contexto de destino

Deberá determinarse si el antecedente válido puede utilizarse realmente para satisfacer la condición concreta del nuevo contexto.

La aplicabilidad deberá evaluarse respecto de:

* el Titulo;
* el `AlumnoActa`;
* la condición exigida;
* la Normativa;
* las equivalencias;
* la vigencia;
* y demás circunstancias relevantes.

Un antecedente válido podrá no resultar aplicable a un determinado contexto.

---

### 8.9. Comprobar la necesidad de reconocimiento expreso

Cuando se pretenda utilizar un antecedente para cumplir una condición académica posterior conforme a `RN-ALU-008`, el reconocimiento expreso deberá realizarse como una decisión funcional independiente. La acreditación directa de una titulación previa para el acceso se distingue de esta reutilización conforme a `RN-ALU-010`.

No deberá presumirse por:

* coincidencia de Practica;
* coincidencia de Titulo;
* coincidencia de `Tipo`;
* similitud de actividades;
* ni por existir un antecedente perteneciente al mismo Alumno.

La decisión deberá quedar funcionalmente identificada.

---

### 8.10. Determinar las Fechas funcionales

Deberán registrarse las Fechas necesarias para interpretar correctamente el reconocimiento.

Cuando corresponda podrán incluirse:

* Fecha del antecedente;
* Fecha de vigencia;
* Fecha del Documento;
* Fecha de resolución;
* Fecha del reconocimiento;
* y demás hechos temporales relevantes.

Cada Fecha deberá conservar su significado funcional mediante el mecanismo temporal general del dominio.

---

### 8.11. Consolidar el reconocimiento

Una vez comprobadas las condiciones aplicables deberá consolidarse el reconocimiento.

La consolidación deberá conservar la relación entre:

* antecedente;
* evidencia;
* Alumno;
* `AlumnoActa` de destino existente;
* condición de destino;
* y contexto de aplicación.

El reconocimiento no deberá modificar el hecho histórico original.

La consolidación del reconocimiento y la determinación del cumplimiento deberán mantenerse como hechos funcionalmente diferenciados.

---

### 8.12. Determinar el cumplimiento cuando corresponda

Cuando el reconocimiento tenga por finalidad justificar la satisfacción de una condición, deberá determinarse si dicha condición puede considerarse satisfecha para el `AlumnoActa` correspondiente.

La determinación deberá considerar:

* la condición aplicable;
* el antecedente reconocido;
* la validez y aplicabilidad del reconocimiento;
* la evidencia utilizada;
* las Fechas funcionales relevantes;
* la Normativa cuando corresponda;
* y cualquier otra condición exigible.

La existencia de un reconocimiento no deberá implicar automáticamente el cumplimiento de cualquier condición distinta de aquella para la que resulte aplicable.

Reconocimiento y cumplimiento deberán conservarse como hechos funcionalmente diferenciados.

---

### 8.13. Conservar la trazabilidad histórica

Deberá conservarse suficiente información para reconstruir posteriormente:

* qué antecedente justificó la decisión;
* mediante qué evidencia;
* qué condición permitió satisfacer;
* cuándo se produjo;
* y bajo qué contexto resultó aplicable.

La trazabilidad deberá mantenerse incluso cuando posteriormente cambien:

* Titulo;
* Normativa;
* Documento;
* clasificación mediante `Tipo`;
* condiciones;
* Acta;
* o cualquier otro elemento relacionado.

---

## 9. Decisiones y condiciones

### 9.1. ¿Existe realmente un antecedente identificable?

No deberá reconocerse un hecho cuya existencia no pueda determinarse suficientemente.

La información declarada por sí sola no deberá sustituir la identificación del antecedente cuando resulte necesaria acreditación.

---

### 9.2. ¿El antecedente pertenece al Alumno correspondiente?

El reconocimiento deberá fundamentarse en un antecedente perteneciente al Alumno titular del recorrido académico afectado.

No deberá reutilizarse un antecedente de otro Alumno salvo que exista una regla expresa del dominio que lo permita.

---

### 9.3. ¿La condición de destino está identificada?

Deberá conocerse la condición concreta que pretende satisfacerse antes de determinar la procedencia del reconocimiento.

No deberá reconocerse un antecedente de forma abstracta sin finalidad funcional determinada cuando el reconocimiento dependa del contexto.

---

### 9.4. ¿La evidencia es suficiente?

Cuando las reglas aplicables exijan evidencia deberá comprobarse que esta resulte suficiente para justificar el antecedente.

La evidencia interna válida podrá ser suficiente cuando el hecho histórico ya exista dentro del sistema.

La existencia de un Documento tampoco deberá considerarse automáticamente suficiente si no acredita la condición necesaria.

---

### 9.5. ¿El antecedente continúa siendo válido?

Deberá comprobarse la validez del antecedente conforme a las condiciones aplicables.

Cuando exista vigencia deberá verificarse respecto del momento funcional correspondiente.

---

### 9.6. ¿El antecedente resulta aplicable al nuevo contexto?

Un antecedente válido únicamente podrá utilizarse cuando resulte aplicable a:

* la condición concreta;
* el Titulo correspondiente;
* el `AlumnoActa`;
* la Normativa;
* y demás circunstancias exigibles.

La validez y la aplicabilidad deberán mantenerse diferenciadas.

---

### 9.7. ¿Es necesario reconocimiento expreso?

Cuando el dominio establezca que la reutilización de un antecedente requiere reconocimiento expreso, la decisión deberá quedar registrada funcionalmente.

No deberá inferirse automáticamente por semejanza entre elementos.

---

### 9.8. ¿Se pretende reconocer una Practica histórica?

Cuando el antecedente corresponda a una Practica realizada anteriormente deberá conservarse la realización original.

No deberá generarse un nuevo `AlumnoActaPractica` para representar artificialmente su utilización posterior.

La reutilización deberá producirse mediante reconocimiento.

---

### 9.9. ¿El reconocimiento puede justificar el cumplimiento?

Solo deberá considerarse que una condición queda satisfecha cuando:

* el antecedente sea válido;
* resulte aplicable;
* exista evidencia suficiente cuando sea necesaria;
* y el reconocimiento haya sido realizado conforme a las reglas aplicables.

La existencia del antecedente no deberá implicar automáticamente el cumplimiento.

---

### 9.10. ¿Puede consolidarse la decisión?

El reconocimiento podrá consolidarse cuando todas las condiciones funcionales necesarias hayan sido comprobadas.

Antes de consolidarlo deberá poder reconstruirse claramente:

* su procedencia;
* su evidencia;
* su contexto;
* y la condición concreta para la que resulta aplicable.

---

## 10. Excepciones

### 10.1. Antecedente inexistente o indeterminado

Cuando no pueda identificarse suficientemente el antecedente, no deberá consolidarse ningún reconocimiento.

La existencia de información declarada no sustituirá el antecedente cuando resulte necesaria su acreditación.

---

### 10.2. Evidencia insuficiente

Cuando las reglas aplicables exijan evidencia y esta resulte insuficiente, el reconocimiento no deberá considerarse justificado.

La falta de evidencia no deberá sustituirse mediante una anotación técnica o un registro de Auditoria.

---

### 10.3. Documento no acreditativo

La existencia de un Documento no deberá implicar automáticamente que el antecedente o la condición queden reconocidos.

Deberá comprobarse que el Documento acredita realmente el hecho necesario.

---

### 10.4. Antecedente no válido

Cuando el antecedente no cumpla las condiciones de validez aplicables, no deberá utilizarse para justificar un reconocimiento.

La antigüedad por sí sola no determinará necesariamente su invalidez ni su validez.

Deberán aplicarse las condiciones correspondientes.

---

### 10.5. Antecedente válido pero no aplicable

Un antecedente podrá ser válido y, sin embargo, no resultar aplicable al contexto académico de destino.

En tal caso no deberá considerarse satisfecha la condición correspondiente.

La validez y la aplicabilidad deberán conservarse como comprobaciones independientes.

---

### 10.6. Coincidencia de Tipo o denominación

La coincidencia de:

* Practica;
* denominación;
* clasificación mediante `Tipo`;
* Titulo;
* o actividad similar

no deberá implicar reconocimiento automático.

La procedencia deberá justificarse mediante las condiciones y reglas aplicables.

---

### 10.7. Duplicación de una realización histórica

Cuando una Practica histórica sea utilizada como antecedente no deberá crearse un nuevo `AlumnoActaPractica` para representar artificialmente una nueva realización.

La participación histórica original deberá conservarse sin modificaciones.

---

### 10.8. Modificación del Resultado histórico

Un Resultado previo utilizado como antecedente no deberá modificarse para adaptarlo al nuevo contexto.

Su utilización deberá producirse mediante reconocimiento, manteniendo íntegro el hecho académico original.

---

### 10.9. Cambio de contexto posterior

Cuando el Alumno sea trasladado entre Actas o cambie de titulación, los antecedentes históricos deberán conservarse.

Su posible utilización en el nuevo contexto deberá evaluarse nuevamente mediante las reglas de reconocimiento.

El cambio de contexto no deberá reescribir el antecedente original.

---

### 10.10. Reconocimiento sin procedencia trazable

No deberá consolidarse un reconocimiento cuya procedencia no pueda reconstruirse posteriormente.

Deberá poder determinarse:

* el antecedente;
* la evidencia;
* el contexto;
* la condición satisfecha;
* y la relación funcional entre todos ellos.

La trazabilidad funcional no deberá depender exclusivamente de Auditoria.

---

### 10.11. Reconocimiento utilizado fuera de su finalidad

Un reconocimiento válido para satisfacer una condición concreta no deberá extenderse automáticamente a otras condiciones distintas.

Cada nueva aplicación deberá comprobar nuevamente su validez y aplicabilidad dentro del contexto correspondiente.

---

### 10.12. Excepción admitida por el dominio

Cuando una excepción o variación resulte aplicable deberá encontrarse expresamente respaldada por:

* la Normativa;
* el ámbito de aplicación;
* el Titulo;
* condiciones individuales admitidas;
* u otra circunstancia válida establecida por el dominio.

Una excepción no deberá interpretarse como autorización general para incumplir las reglas de reconocimiento.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos funcionales directos

#### RF-ALU-004 — Reconocer antecedentes válidos conservando su procedencia

`RF-ALU-004` constituye un requisito funcional directo y nuclear de `PRC-005`.

Un hecho, actividad, Documento u otro antecedente previamente satisfecho por un Alumno solo podrá utilizarse para cumplir una condición posterior cuando:

* continúe siendo válido;
* resulte aplicable al nuevo contexto;
* y haya sido reconocido expresamente cuando dicho reconocimiento resulte necesario.

El reconocimiento no deberá presumirse únicamente por:

* coincidencia de denominación;
* categoría;
* clasificación mediante `Tipo`;
* similitud de actividad;
* ni semejanza entre contextos académicos.

`PRC-005` deberá conservar la procedencia necesaria para determinar posteriormente qué antecedente justificó el reconocimiento.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-ALU-005 — Acreditar titulaciones previas y diferenciar información declarada

`RF-ALU-005` constituye un requisito funcional directo condicionado de `PRC-005` cuando el antecedente que pretende reconocerse sea una titulación previa necesaria para satisfacer un `Prerrequisito`.

La comprobación podrá utilizar:

* histórico válido conservado por el Sistema;
* Documento;
* u otra evidencia admitida.

Cuando la titulación proceda de fuera del Sistema deberá utilizarse la evidencia externa exigible.

La información académica meramente declarada deberá mantenerse diferenciada de aquella formalmente acreditada cuando resulte necesaria acreditación.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-PRA-006 — Reconocer una Practica anterior conservando su trazabilidad

`RF-PRA-006` constituye un requisito funcional directo condicionado de `PRC-005` cuando el antecedente corresponda a una Practica realizada anteriormente.

Un `AlumnoActaPractica` anterior u otro antecedente válido únicamente podrá utilizarse para satisfacer posteriormente un `TituloPractica` cuando:

* continúe siendo válido;
* resulte aplicable al `TituloPractica` correspondiente;
* y exista reconocimiento expreso cuando resulte necesario.

El reconocimiento no deberá inferirse únicamente por:

* coincidencia de Practica;
* coincidencia de denominación;
* ni coincidencia de `Tipo`.

Deberá conservarse la relación con:

* `AlumnoActaPractica`;
* Documento;
* u otro antecedente justificativo

que haya originado el reconocimiento.

La realización histórica original no deberá duplicarse ni modificarse para representar el reconocimiento.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-PRA-004 — Determinar la satisfacción de un TituloPractica

`RF-PRA-004` constituye un requisito funcional directo condicionado de `PRC-005` cuando el reconocimiento tenga por finalidad satisfacer un `TituloPractica`.

Deberá poder determinarse si el antecedente reconocido permite considerar satisfecho el `TituloPractica` para el `AlumnoActa` correspondiente.

La satisfacción podrá fundamentarse, según corresponda, en:

* un `AlumnoActaPractica` válido;
* o un antecedente reconocido que permita acreditar la satisfacción de la Practica exigida.

La existencia del antecedente no deberá implicar automáticamente la satisfacción del `TituloPractica`.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-NOR-003 — Determinar el cumplimiento individual y temporal de requisitos

`RF-NOR-003` constituye un requisito funcional directo condicionado de `PRC-005` cuando el reconocimiento produzca o justifique el cumplimiento de una condición académica.

El cumplimiento deberá determinarse dentro del contexto individual del `AlumnoActa` correspondiente.

Deberán mantenerse diferenciados:

* el requisito o condición general;
* el antecedente;
* el reconocimiento;
* la evidencia utilizada;
* y el cumplimiento individual resultante.

Cuando la validez o aplicabilidad dependan de un momento determinado deberán considerarse las Fechas funcionales correspondientes.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-DOC-003 — Determinar la evidencia necesaria para acreditar un requisito

`RF-DOC-003` constituye un requisito funcional directo condicionado de `PRC-005` cuando el antecedente necesite acreditación formal.

La evidencia podrá consistir, según las reglas aplicables, en:

* Documento;
* evidencia interna;
* evidencia externa;
* Resultado;
* antecedente previamente reconocido, conservando la procedencia del reconocimiento anterior;
* antecedente válido;
* u otro mecanismo admitido.

La información meramente declarada por el Alumno no deberá considerarse automáticamente acreditada cuando resulte necesaria evidencia formal.

Cuando un hecho válido ya se encuentre conservado dentro del Sistema no deberá exigirse artificialmente documentación externa adicional salvo que una regla aplicable lo requiera expresamente.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-DOC-004 — Validar la vigencia de una acreditación documental

`RF-DOC-004` constituye un requisito funcional directo condicionado de `PRC-005` cuando la validez del antecedente o de su evidencia esté limitada temporalmente.

Cuando un Documento, certificado, reconocimiento u otra acreditación deba encontrarse vigente para resultar aplicable, deberá comprobarse su vigencia conforme a la Fecha funcional correspondiente.

La existencia histórica de una acreditación no deberá implicar automáticamente que continúe siendo válida.

La comprobación deberá considerar:

* la acreditación correspondiente;
* su periodo de vigencia;
* el momento funcional en que deba resultar válida;
* y las reglas o Normativa aplicables.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-DOC-006 — Conservar la evidencia utilizada para justificar un cumplimiento histórico

`RF-DOC-006` constituye un requisito funcional directo condicionado de `PRC-005`.

Cuando un Documento, antecedente u otra evidencia haya sido utilizado para justificar un reconocimiento o considerar satisfecha una condición, deberá poder determinarse posteriormente qué evidencia justificó originalmente dicha decisión.

La sustitución, actualización o pérdida de vigencia posterior de la evidencia no deberá impedir conocer cuál fue utilizada.

La conservación deberá responder a una necesidad funcional de trazabilidad y no a una duplicación indiscriminada de información.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` constituye un requisito funcional directo de `PRC-005`.

Las Fechas necesarias para interpretar funcionalmente el reconocimiento deberán representarse mediante `Fecha`.

Podrán incluir, cuando corresponda:

* Fecha del antecedente;
* Fecha del Documento;
* Fecha de vigencia;
* Fecha de resolución;
* Fecha de reconocimiento;
* Fecha de efecto;
* y demás hechos temporales relevantes.

Cada Fecha deberá conservar:

* su relación con el concepto correspondiente;
* el `Tipo` que determine su significado;
* y la precisión temporal necesaria.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

**Clasificación:** requisito funcional directo.

---

#### RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` constituye un requisito funcional directo y nuclear de `PRC-005`.

El reconocimiento deberá conservar suficiente información funcional para poder interpretarse aunque posteriormente cambien:

* el antecedente;
* el Titulo;
* la Normativa;
* las condiciones aplicables;
* el Documento;
* la Configuracion;
* la clasificación mediante `Tipo`;
* u otros elementos relacionados.

Los cambios posteriores no deberán modificar automáticamente el significado funcional de un reconocimiento ya producido.

La reconstrucción histórica no deberá depender exclusivamente de registros de `Auditoria`.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-AUD-003 — Conservar la relación entre antecedente y resultado funcional

`RF-AUD-003` constituye un requisito funcional directo y nuclear de `PRC-005`.

Cuando una operación reconozca un hecho anterior deberá conservarse la relación necesaria entre:

* el antecedente de origen;
* y el elemento, cumplimiento o situación resultante.

La relación deberá mantenerse cuando resulte necesaria para interpretar correctamente el histórico funcional.

`PRC-005` deberá conservar expresamente la procedencia del reconocimiento y no depender de una reconstrucción posterior basada únicamente en coincidencias o datos actuales.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-AUD-004 — Conservar evidencia suficiente del cumplimiento de requisitos

`RF-AUD-004` constituye un requisito funcional directo condicionado de `PRC-005` cuando el reconocimiento permita considerar satisfecha una condición.

Deberá poder determinarse cómo y mediante qué evidencia se justificó dicho cumplimiento.

La evidencia podrá corresponder, según el caso, a:

* Resultado;
* Documento;
* evidencia interna;
* reconocimiento;
* antecedente válido;
* u otro mecanismo admitido.

La existencia de un registro de `Auditoria` que indique únicamente que la decisión fue realizada no deberá utilizarse como sustituto de la evidencia funcional o documental necesaria.

**Clasificación:** requisito funcional directo condicionado.

---

### 11.2. Requisitos funcionales contextuales

#### RF-ALU-002 — Gestionar un traslado entre Actas conservando su trazabilidad

`RF-ALU-002` constituye un requisito funcional contextual para `PRC-005`.

Un traslado podrá provocar la necesidad de evaluar si determinados antecedentes obtenidos en el contexto de origen resultan aplicables al contexto de destino.

`PRC-005` podrá realizar los reconocimientos necesarios, pero no deberá ejecutar el traslado ni modificar los `AlumnoActa` de origen y destino.

**Clasificación:** requisito funcional contextual.

---

#### RF-ALU-003 — Gestionar un cambio de titulación

`RF-ALU-003` constituye un requisito funcional contextual para `PRC-005`.

Un cambio de titulación podrá requerir la revisión de antecedentes académicos obtenidos previamente.

Los requisitos satisfechos en la titulación anterior no deberán trasladarse automáticamente a la nueva.

Cuando alguno resulte aplicable deberá determinarse el reconocimiento correspondiente mediante `PRC-005`.

**Clasificación:** requisito funcional contextual.

---

#### RF-PRA-007 — Conservar y reevaluar antecedentes prácticos ante cambios de contexto

`RF-PRA-007` constituye un requisito funcional contextual para `PRC-005`.

Las realizaciones prácticas anteriores deberán conservarse aunque el Alumno:

* sea trasladado entre Actas;
* o cambie de titulación.

Su posible aplicación al nuevo contexto deberá evaluarse mediante las reglas de reconocimiento.

**Clasificación:** requisito funcional contextual.

---

#### RF-SEG-001 — Determinar la autorización efectiva

`RF-SEG-001` constituye un requisito funcional transversal aplicable a la operación protegida de reconocimiento de `PRC-005`.

Antes de ejecutar la decisión y consolidar el reconocimiento deberá comprobarse que el Usuario dispone de autorización efectiva para reconocer antecedentes académicos en el ámbito aplicable al destino. La asignación y resolución de Roles y Permisos corresponde a `PRC-016`.

La autorización para ejecutar la operación y la validez funcional del reconocimiento deberán mantenerse diferenciadas.

**Clasificación:** requisito funcional transversal aplicable.

---

### 11.3. Requisitos fuera de la trazabilidad directa

No deberán considerarse requisitos funcionales directos de `PRC-005` aquellos cuyo objeto principal sea:

* definir las condiciones generales de un Titulo;
* preparar un Acta;
* incorporar un Alumno;
* realizar una Practica;
* generar un Resultado académico nuevo;
* participar en una convocatoria de Examen;
* ejecutar un traslado;
* ejecutar un cambio de titulación;
* planificar actividades;
* gestionar recursos;
* gestionar Desplazamientos;
* determinar la situación académica final;
* gestionar obligaciones económicas;
* gestionar Pagos;
* gestionar comunicaciones;
* mantener Configuracion;
* ni cerrar un Acta.

La existencia de antecedentes procedentes de alguno de estos ámbitos no convierte sus procesos completos en responsabilidad de `PRC-005`.

---

### 11.4. Síntesis de trazabilidad funcional directa

La revisión inicial de `RF-000` determina como requisitos funcionales directos de `PRC-005`:

| Requisito | Función dentro de `PRC-005` |
| -------------- | ---------------------------------------------------------------------------------------------- |
| `RF-ALU-004` | Reconocer antecedentes válidos conservando su procedencia |
| `RF-ALU-005` | Acreditar titulaciones previas y diferenciar información declarada |
| `RF-PRA-006` | Reconocer una Practica anterior cuando corresponda |
| `RF-PRA-004` | Determinar la satisfacción de un `TituloPractica` cuando sea la finalidad del reconocimiento |
| `RF-NOR-003` | Determinar individualmente el cumplimiento cuando corresponda |
| `RF-DOC-003` | Determinar la evidencia necesaria |
| `RF-DOC-004` | Comprobar la vigencia de la acreditación |
| `RF-DOC-006` | Conservar la evidencia utilizada históricamente |
| `RF-CAL-001` | Representar las Fechas funcionales |
| `RF-AUD-001` | Conservar el significado histórico independientemente de Auditoria |
| `RF-AUD-003` | Conservar la relación entre antecedente y resultado funcional |
| `RF-AUD-004` | Conservar evidencia suficiente del cumplimiento |

Se determinan:

**12 requisitos funcionales directos.**

Deberán distinguirse:

**Requisitos directos estructurales**

* `RF-ALU-004`;
* `RF-CAL-001`;
* `RF-AUD-001`;
* `RF-AUD-003`.

**Requisitos directos condicionados**

* `RF-ALU-005`;
* `RF-PRA-006`;
* `RF-PRA-004`;
* `RF-NOR-003`;
* `RF-DOC-003`;
* `RF-DOC-004`;
* `RF-DOC-006`;
* `RF-AUD-004`.

---

### 11.5. Criterio de frontera funcional

La trazabilidad de `PRC-005` deberá interpretarse conforme al siguiente principio:

**PRC-005 reconoce un antecedente ya existente para permitir su utilización en un contexto posterior; no recrea, modifica ni sustituye el hecho histórico original.**

Por tanto:

* el antecedente representa el hecho previo;
* la evidencia permite justificarlo;
* el reconocimiento representa la decisión de reutilización;
* y el cumplimiento representa la consecuencia contextual cuando corresponda.

Estos conceptos deberán mantenerse diferenciados.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas de negocio directas

#### RN-ALU-008 — Reconocimiento de antecedentes del Alumno

`RN-ALU-008` constituye una regla de negocio directa y nuclear de `PRC-005`.

Un hecho, actividad, Documento o antecedente previamente satisfecho por un Alumno solo podrá utilizarse para cumplir una condición posterior cuando:

* resulte válido;
* sea aplicable;
* y sea reconocido expresamente para dicha finalidad cuando corresponda.

El reconocimiento no deberá presumirse únicamente por coincidencia de:

* denominación;
* categoría;
* o clasificación mediante `Tipo`.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ALU-009 — Conservación de la procedencia del reconocimiento

`RN-ALU-009` constituye una regla de negocio directa y nuclear de `PRC-005`.

Cuando una condición se considere satisfecha mediante reconocimiento deberá poder determinarse:

* el hecho;
* la actividad;
* el Documento;
* o el antecedente

del que procede dicho reconocimiento.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ALU-010 — Acreditación de titulación previa

`RN-ALU-010` constituye una regla de negocio directa condicionada de `PRC-005`.

Cuando una titulación previa sea necesaria para satisfacer un prerrequisito deberá comprobarse individualmente para el Alumno correspondiente.

Cuando pueda acreditarse mediante histórico académico válido conservado por el Sistema podrá utilizarse dicha información.

Cuando la titulación haya sido obtenida fuera del Sistema deberá utilizarse Documento u otra evidencia externa válida exigible.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-ALU-011 — Información académica declarada no equivale a acreditación

`RN-ALU-011` constituye una regla de negocio directa condicionada de `PRC-005`.

La información académica declarada por un Alumno no deberá considerarse automáticamente acreditada cuando resulte necesario demostrar formalmente el cumplimiento de un requisito o prerrequisito.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-004 — Titulación previa externa

`RN-DOC-004` constituye una regla de negocio directa condicionada de `PRC-005`.

Cuando una titulación previa obtenida fuera del Sistema deba utilizarse como antecedente para satisfacer un prerrequisito, deberá utilizarse el Documento correspondiente u otra evidencia externa válida exigible.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-008 — Cumplimiento temporal de prerrequisitos

`RN-NOR-008` constituye una regla de negocio directa condicionada de `PRC-005`.

Cuando el reconocimiento pretenda justificar un `Prerrequisito` que debía encontrarse satisfecho antes de un momento determinado, deberá comprobarse que el antecedente acredita su cumplimiento en el momento funcional exigido.

La Fecha del reconocimiento no deberá utilizarse para alterar retroactivamente la Fecha en que el antecedente fue realmente satisfecho.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-PRA-006 — Reconocimiento de una realización anterior

`RN-PRA-006` constituye una regla de negocio directa condicionada de `PRC-005`.

Un `AlumnoActaPractica` anterior u otro antecedente válido únicamente podrá satisfacer posteriormente un `TituloPractica` cuando:

* continúe siendo válido;
* resulte aplicable;
* y sea reconocido expresamente cuando corresponda.

La coincidencia de Practica o de `Tipo` no deberá implicar reconocimiento automático.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-PRA-007 — Trazabilidad del reconocimiento de Practica

`RN-PRA-007` constituye una regla de negocio directa condicionada de `PRC-005`.

Cuando un `TituloPractica` se considere satisfecho mediante reconocimiento deberá conservarse la relación con:

* `AlumnoActaPractica`;
* Documento;
* u otro antecedente

que justifique dicho reconocimiento.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-PRA-004 — Satisfacción de TituloPractica

`RN-PRA-004` constituye una regla de negocio directa condicionada de `PRC-005`.

Un `TituloPractica` solo deberá considerarse satisfecho para un `AlumnoActa` cuando exista:

* un `AlumnoActaPractica` válido;
* o un antecedente reconocido que permita acreditar dicha satisfacción.

La existencia de cualquier antecedente no deberá implicar satisfacción automática.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-005 — Cumplimiento individual de requisitos

`RN-NOR-005` constituye una regla de negocio directa condicionada de `PRC-005`.

Cuando el reconocimiento pretenda satisfacer un requisito, el cumplimiento deberá determinarse individualmente para el `AlumnoActa` correspondiente.

La definición general de la condición y su satisfacción individual deberán mantenerse diferenciadas.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-003 — Acreditación documental de requisito

`RN-DOC-003` constituye una regla de negocio directa condicionada de `PRC-005`.

Cuando resulte necesario demostrar formalmente un antecedente o cumplimiento deberá disponerse del Documento exigible o de otra evidencia válida admitida.

La información declarada no deberá sustituir la acreditación formal cuando esta resulte necesaria.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-006 — Vigencia documental

`RN-DOC-006` constituye una regla de negocio directa condicionada de `PRC-005`.

Cuando la validez de un Documento o acreditación esté limitada temporalmente deberá comprobarse su vigencia en el momento en que resulte exigible.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-008 — Conservación de la evidencia utilizada

`RN-DOC-008` constituye una regla de negocio directa condicionada de `PRC-005`.

Cuando un Documento o antecedente haya sido utilizado para considerar satisfecha una condición, su sustitución posterior no deberá impedir determinar qué evidencia justificó el cumplimiento histórico.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-009 — Evidencia interna frente a Documento externo

`RN-DOC-009` constituye una regla de negocio directa condicionada de `PRC-005`.

Cuando un hecho válido ya se encuentre registrado dentro del Sistema no deberá exigirse artificialmente un Documento externo para acreditar el mismo hecho salvo que una regla aplicable lo requiera expresamente.

Cuando el antecedente proceda de fuera del Sistema podrá exigirse Documento u otra evidencia externa conforme a las condiciones aplicables.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-AUD-001 — Conservación del histórico funcional

`RN-AUD-001` constituye una regla de negocio directa y nuclear de `PRC-005`.

Los cambios posteriores no deberán modificar automáticamente el significado funcional de un reconocimiento ya producido.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

`RN-AUD-002` constituye una regla de negocio directa y nuclear de `PRC-005`.

La información funcional necesaria para reconstruir el significado de un reconocimiento no deberá depender exclusivamente de registros de `Auditoria`.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-005 — Conservación de origen y destino funcional

`RN-AUD-005` constituye una regla de negocio directa y nuclear de `PRC-005`.

Cuando una operación reconozca o derive funcionalmente un elemento a partir de otro deberá conservarse la relación necesaria para identificar:

* el antecedente de origen;
* y el elemento o situación resultante.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-006 — Trazabilidad de requisitos satisfechos

`RN-AUD-006` constituye una regla de negocio directa condicionada de `PRC-005`.

Cuando el cumplimiento de una condición mediante reconocimiento pueda justificar una decisión posterior deberá poder determinarse:

* cómo;
* y mediante qué evidencia

se consideró satisfecha.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-AUD-007 — Trazabilidad de reconocimientos

`RN-AUD-007` constituye una regla de negocio directa y nuclear de `PRC-005`.

Todo reconocimiento que permita utilizar un hecho anterior para satisfacer una condición posterior deberá conservar la relación con el antecedente que lo justifica.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-008 — Auditoria no sustituye evidencia funcional

`RN-AUD-008` constituye una regla de negocio directa de `PRC-005`.

La existencia de un registro de `Auditoria` que indique que una decisión fue realizada no deberá utilizarse por sí sola como sustituto de la información funcional o documental necesaria para justificar su Resultado o consecuencia.

**Clasificación:** regla de negocio directa.

---

### 12.2. Reglas de negocio contextuales

#### RN-PRA-008 — Prácticas ante traslado o cambio de titulación

`RN-PRA-008` constituye una regla de negocio contextual para `PRC-005`.

Un traslado o cambio de titulación posterior no deberá eliminar los `AlumnoActaPractica` ni demás antecedentes académicos obtenidos anteriormente.

Su posible utilización en el nuevo contexto deberá determinarse mediante reconocimiento cuando corresponda.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-004 — Traslado mediante AlumnoActaTraslado

`RN-ALU-004` constituye una regla de negocio contextual para `PRC-005`.

El traslado deberá conservar los contextos de origen y destino.

`PRC-005` podrá reconocer antecedentes procedentes del contexto de origen, pero no deberá ejecutar el traslado.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-006 — Cambio de titulación

`RN-ALU-006` constituye una regla de negocio contextual para `PRC-005`.

El cambio de titulación deberá mantenerse diferenciado del reconocimiento de antecedentes.

El cambio podrá provocar la necesidad de nuevos reconocimientos, pero `PRC-005` no deberá realizar por sí mismo el cambio de titulación.

**Clasificación:** regla de negocio contextual.

---

#### RN-SEG-001 — Autorización efectiva

`RN-SEG-001` constituye una regla de negocio transversal aplicable a la operación protegida de reconocimiento de `PRC-005`.

La decisión y consolidación del reconocimiento exigen comprobar previamente la autorización efectiva del Usuario para esta capacidad y su ámbito. No basta con que el Usuario sea Gestor, esté autenticado o posea un Rol sin un Permiso aplicable.

La autorización y la validez funcional del reconocimiento deberán permanecer diferenciadas.

**Clasificación:** regla de negocio transversal aplicable.

---

### 12.3. Reglas fuera de la trazabilidad directa

No deberán considerarse reglas directas de `PRC-005` aquellas cuyo objeto principal sea:

* creación o preparación del Acta;
* realización efectiva de actividades;
* generación de Resultados nuevos;
* traslado como operación funcional;
* cambio de titulación como operación funcional;
* planificación;
* gestión de recursos;
* Desplazamientos;
* comunicaciones;
* economía;
* seguridad administrativa;
* ni situación académica final.

Su relación con antecedentes o reconocimientos deberá limitarse al contexto necesario para interpretar la decisión.

---

### 12.4. Síntesis de reglas de negocio directas

La revisión inicial de `DOM-002` determina como reglas de negocio directas principales de `PRC-005`:

| Regla | Función dentro de `PRC-005` |
| --- | --- |
| `RN-ALU-008` | Determinar cuándo un antecedente puede ser reconocido |
| `RN-ALU-009` | Conservar la procedencia del reconocimiento |
| `RN-ALU-010` | Acreditar individualmente la titulación previa cuando corresponda |
| `RN-ALU-011` | Diferenciar información declarada de acreditación formal |
| `RN-DOC-004` | Exigir evidencia válida para una titulación previa externa |
| `RN-NOR-008` | Comprobar el momento exigible del prerrequisito sin alterar retroactivamente el antecedente |
| `RN-PRA-006` | Reconocer una realización práctica anterior |
| `RN-PRA-007` | Conservar la trazabilidad de un reconocimiento de Practica |
| `RN-PRA-004` | Determinar la satisfacción de un `TituloPractica` cuando corresponda |
| `RN-NOR-005` | Determinar individualmente el cumplimiento |
| `RN-DOC-003` | Exigir evidencia suficiente cuando corresponda |
| `RN-DOC-006` | Comprobar vigencia documental |
| `RN-DOC-008` | Conservar la evidencia utilizada |
| `RN-DOC-009` | Diferenciar evidencia interna y externa |
| `RN-AUD-001` | Conservar histórico funcional |
| `RN-AUD-002` | Mantener el histórico independiente de Auditoria |
| `RN-AUD-005` | Conservar origen y resultado funcional |
| `RN-AUD-006` | Conservar trazabilidad del cumplimiento |
| `RN-AUD-007` | Conservar trazabilidad específica del reconocimiento |
| `RN-AUD-008` | Impedir que Auditoria sustituya evidencia |

Se determinan:

**20 reglas de negocio directas.**

---

### 12.5. Criterio de frontera de las reglas de negocio

Las reglas de `PRC-005` deberán interpretarse conforme al siguiente principio:

**el reconocimiento añade una relación funcional nueva entre un antecedente ya existente y una condición posterior, sin modificar el antecedente original.**

Por tanto:

* reconocer no equivale a realizar nuevamente una actividad;
* reconocer no equivale a modificar un Resultado;
* reconocer no equivale a trasladar un Alumno;
* reconocer no equivale a cambiar de titulación;
* y reconocer no equivale por sí solo a determinar toda la situación académica.

---

## 13. Procesos relacionados

### 13.1. PRC-003 — Incorporar un Alumno a un Acta

`PRC-003` podrá necesitar utilizar reconocimientos previamente existentes cuando sean necesarios para decidir una incorporación.

Cuando el reconocimiento todavía no exista deberá utilizarse `PRC-005`.

---

### 13.2. PRC-004 — Gestionar la realización de una Practica

`PRC-004` genera y conserva realizaciones prácticas que podrán constituir antecedentes posteriores.

Cuando una realización histórica se pretenda utilizar en otro contexto deberá utilizarse `PRC-005`.

No deberá duplicarse el `AlumnoActaPractica` original.

---

### 13.3. PRC-007 — Determinar la situación académica de un AlumnoActa

`PRC-007` podrá utilizar los reconocimientos consolidados para determinar qué condiciones se encuentran satisfechas dentro del recorrido del `AlumnoActa`.

`PRC-005` no deberá determinar por sí mismo la situación académica completa.

---

### 13.4. PRC-008 — Trasladar un Alumno entre Actas

Un traslado podrá provocar la necesidad de reevaluar antecedentes académicos del `AlumnoActa` de origen respecto del contexto de destino.

`PRC-005` gestionará los reconocimientos cuando correspondan.

---

### 13.5. PRC-009 — Gestionar un cambio de titulación

Un cambio de titulación deberá revisar las condiciones aplicables al nuevo Titulo.

Los antecedentes anteriores no deberán considerarse automáticamente válidos para la nueva titulación.

Cuando alguno resulte aplicable deberá gestionarse el reconocimiento mediante `PRC-005`.

---

### 13.6. PRC-013 — Acreditar un requisito mediante evidencia

Cuando sea necesario generar o gestionar formalmente una acreditación como hecho funcional independiente deberá utilizarse `PRC-013`.

`PRC-005` podrá consumir dicha evidencia para determinar la validez del reconocimiento.

Reconocimiento y acreditación deberán mantenerse diferenciados.

---

### 13.7. PRC-006 — Gestionar la participación en una convocatoria de Examen

Los Resultados de Examen u otros hechos académicos derivados de dicho proceso podrán constituir antecedentes posteriores cuando las reglas aplicables permitan su reconocimiento.

`PRC-005` no gestiona la participación en la convocatoria.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio general

Todo reconocimiento deberá conservar suficiente información para reconstruir posteriormente:

* qué antecedente fue utilizado;
* a qué Alumno pertenece;
* qué evidencia lo justificó;
* para qué contexto fue reconocido;
* qué condición pretendía satisfacer;
* qué Fecha funcional correspondía;
* y cuál fue el Resultado funcional de la decisión.

---

### 14.2. Antecedente original

El antecedente deberá conservarse con su significado histórico propio.

Un reconocimiento posterior no deberá:

* modificarlo;
* trasladarlo;
* duplicarlo;
* ni reinterpretarlo como un hecho producido en el nuevo contexto.

---

### 14.3. Evidencia

Cuando el reconocimiento dependa de evidencia deberá poder determinarse cuál fue utilizada.

La sustitución posterior de un Documento o acreditación no deberá impedir conocer la evidencia original.

---

### 14.4. Contexto de destino

Deberá poder determinarse para qué:

* Titulo;
* `AlumnoActa`;
* requisito;
* prerrequisito;
* `TituloPractica`;
* u otra condición

resultó aplicable el reconocimiento.

Un reconocimiento válido en un contexto no deberá extenderse automáticamente a otros.

---

### 14.5. Cumplimiento

Cuando el reconocimiento permita considerar satisfecha una condición deberá conservarse la relación entre:

* condición;
* antecedente;
* reconocimiento;
* evidencia;
* y cumplimiento resultante.

---

### 14.6. Prácticas

Cuando el reconocimiento proceda de una Practica deberá conservarse el `AlumnoActaPractica` histórico original cuando exista.

No deberá generarse otro `AlumnoActaPractica` para representar el reconocimiento.

---

### 14.7. Fechas

Las Fechas funcionales necesarias deberán conservarse mediante `Fecha` y `Tipo`.

Deberán poder diferenciarse, cuando corresponda:

* Fecha del antecedente;
* Fecha de vigencia;
* Fecha de acreditación;
* Fecha del reconocimiento;
* Fecha de resolución;
* y Fecha de efecto.

---

### 14.8. Cambios normativos

Los cambios posteriores de Normativa no deberán modificar automáticamente un reconocimiento histórico.

Deberá poder determinarse bajo qué condiciones se consideró válido cuando fue realizado.

---

### 14.9. Traslado y cambio de titulación

Los cambios posteriores de contexto deberán conservar:

* los antecedentes originales;
* los reconocimientos anteriores;
* y la procedencia de cada uno.

La aplicabilidad al nuevo contexto deberá evaluarse independientemente.

---

### 14.10. Auditoria

Las actuaciones relevantes podrán registrarse mediante `Auditoria` conforme a las reglas generales.

Sin embargo:

**Auditoria no sustituye el histórico funcional ni la evidencia del reconocimiento.**

La reconstrucción del reconocimiento deberá ser posible a partir de la información funcional conservada.

---

## 15. Resultado consolidado del proceso

`PRC-005` puede representarse mediante el siguiente recorrido:

`identificar Alumno`

→

`identificar contexto de destino`

→

`identificar condición que se pretende satisfacer`

→

`identificar antecedente de origen`

→

`determinar naturaleza del antecedente`

→

`obtener evidencia cuando corresponda`

→

`comprobar validez`

→

`comprobar vigencia cuando resulte aplicable`

→

`comprobar aplicabilidad al nuevo contexto`

→

`determinar necesidad de reconocimiento expreso`

→

`determinar Fechas funcionales`

→

`consolidar reconocimiento`

→

`determinar cumplimiento cuando corresponda`

→

`conservar relación entre antecedente y resultado funcional`

→

`conservar histórico funcional`

El resultado constituye:

**un reconocimiento académico válido, contextualizado y trazable que permite utilizar un antecedente previamente existente dentro de una condición posterior determinada.**

Cuando corresponda podrá permitir considerar satisfecho:

* un requisito;
* un prerrequisito;
* un `TituloPractica`;
* u otra condición admitida por el dominio.

No constituye por sí mismo:

* una nueva realización académica;
* un nuevo `AlumnoActaPractica`;
* un nuevo Resultado;
* un traslado;
* un cambio de titulación;
* una modificación del antecedente original;
* la situación académica completa;
* ni la obtención automática del Titulo.

---

## 16. Referencias

### 16.1. Documentos de procesos

* `PRC-000 — Marco y Catálogo de Procesos`.
* `PRC-003 — Incorporar un Alumno a un Acta`.
* `PRC-004 — Gestionar la realización de una Practica`.
* `PRC-006 — Gestionar la participación en una convocatoria de Examen`.
* `PRC-007 — Determinar la situación académica de un AlumnoActa`.
* `PRC-008 — Trasladar un Alumno entre Actas`.
* `PRC-009 — Gestionar un cambio de titulación`.
* `PRC-013 — Acreditar un requisito mediante evidencia`.

---

### 16.2. Dominio

* `DOM-001 — Glosario del dominio`.
* `DOM-002 — Reglas de negocio del dominio`.
* `DOM-003 — Modelo conceptual del dominio`.

---

### 16.3. Requisitos funcionales

* `RF-000 — Marco y catálogo de requisitos funcionales`.
* `RF-ALU-004 — Reconocer antecedentes válidos conservando su procedencia`.
* `RF-PRA-006 — Reconocer una Practica anterior conservando su trazabilidad`.
* `RF-PRA-004 — Determinar la satisfacción de un TituloPractica`.
* `RF-NOR-003 — Determinar el cumplimiento individual y temporal de requisitos`.
* `RF-DOC-003 — Determinar la evidencia necesaria para acreditar un requisito`.
* `RF-DOC-004 — Validar la vigencia de una acreditación documental`.
* `RF-DOC-006 — Conservar la evidencia utilizada para justificar un cumplimiento histórico`.
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`.
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`.
* `RF-AUD-003 — Conservar la relación entre antecedente y resultado funcional`.
* `RF-AUD-004 — Conservar evidencia suficiente del cumplimiento de requisitos`.

La trazabilidad funcional directa de `PRC-005` queda establecida en la sección 11.

---

### 16.4. Reglas de negocio

* `DOM-002 — Reglas de negocio del dominio`.

Las reglas directas y contextuales aplicables a `PRC-005` quedan establecidas en la sección 12.

---
