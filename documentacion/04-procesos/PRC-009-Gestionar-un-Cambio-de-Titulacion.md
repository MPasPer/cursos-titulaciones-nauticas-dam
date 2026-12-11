# PRC-009 — Gestionar un cambio de titulación

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| **Documento** | Gestionar un cambio de titulación |
| **Identificador** | `PRC-009` |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-22 |
| **Última revisión** | 2026-08-22 |
| **Descripción** | Define el proceso mediante el que un Alumno pasa desde un contexto académico asociado a un Titulo anterior hacia otro correspondiente a un Titulo diferente, revisando las condiciones aplicables al nuevo Titulo, conservando el histórico anterior y determinando qué antecedentes pueden resultar válidos en el nuevo contexto. |
| **Documentos relacionados** | `PRC-000` · `PRC-003` · `PRC-005` · `PRC-007` · `PRC-008` · `PRC-013` · `PRC-015` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `PRC-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | Alumno, AlumnoActa, Acta, Titulo, cambio de titulación, Titulo anterior, nuevo Titulo, requisito, Prerrequisito, reconocimiento, antecedente académico, situación académica, Fecha, Normativa, Documento |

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

El propósito de `PRC-009` es describir el recorrido funcional mediante el que un Alumno puede pasar desde una titulación anterior hacia un Titulo diferente.

El cambio de titulación deberá implicar la revisión del nuevo contexto académico.

Por tanto, el proceso deberá permitir:

* identificar al Alumno;
* identificar el contexto académico anterior;
* identificar el Titulo anterior;
* identificar el nuevo Titulo;
* comprobar que ambos Títulos son diferentes;
* comprobar las condiciones de acceso al nuevo Titulo;
* comprobar los Prerrequisitos aplicables;
* determinar las condiciones de obtención correspondientes al nuevo Titulo;
* identificar antecedentes académicos potencialmente aprovechables;
* determinar cuáles pueden utilizarse en el nuevo contexto;
* utilizar reconocimiento cuando resulte necesario;
* conservar la procedencia de los antecedentes reconocidos;
* establecer el nuevo contexto de participación mediante el `AlumnoActa` correspondiente;
* determinar posteriormente la situación académica del nuevo contexto;
* conservar las consecuencias temporales, documentales y económicas cuando correspondan;
* y preservar el histórico funcional anterior.

Los requisitos satisfechos para la titulación anterior no deberán considerarse automáticamente satisfechos para el nuevo Titulo.

El cambio deberá conservar claramente la diferencia entre:

* hechos históricos anteriores;
* antecedentes potencialmente utilizables;
* reconocimientos;
* condiciones aplicables al nuevo Titulo;
* y cumplimiento individual dentro del nuevo contexto.

---

## 2. Alcance

### 2.1. Incluido en el proceso

`PRC-009` comprende, cuando corresponda:

* identificación del Alumno;
* identificación del `AlumnoActa` que proporciona el contexto académico anterior cuando exista;
* identificación del Acta relacionada con dicho contexto;
* identificación del Titulo anterior;
* identificación del nuevo Titulo;
* comprobación de que existe realmente un cambio de titulación;
* diferenciación respecto de un traslado entre Actas del mismo Titulo;
* comprobación de las condiciones de acceso al nuevo Titulo;
* comprobación de Prerrequisitos;
* identificación de las condiciones de obtención del nuevo Titulo;
* determinación de la Normativa aplicable;
* consideración de Fechas funcionales cuando resulten relevantes;
* identificación de antecedentes académicos del Alumno;
* identificación de prácticas anteriores potencialmente aprovechables;
* identificación de Resultados anteriores potencialmente relevantes;
* identificación de titulaciones previas;
* identificación de requisitos previamente satisfechos;
* identificación de Documentos o acreditaciones existentes;
* comprobación de la validez de dichos antecedentes;
* comprobación de su aplicabilidad al nuevo contexto;
* determinación de la necesidad de reconocimiento;
* utilización de reconocimientos válidos;
* conservación de la procedencia de los elementos reconocidos;
* creación o identificación del `AlumnoActa` correspondiente al nuevo contexto cuando proceda;
* determinación posterior de su situación académica;
* identificación de consecuencias económicas cuando existan;
* y conservación de la trazabilidad e histórico funcional del cambio.

---

### 2.2. Fuera del proceso

No pertenece directamente a `PRC-009`:

* modificar el Titulo de un `AlumnoActa` histórico para aparentar el cambio;
* eliminar el contexto académico anterior;
* sustituir la participación histórica por la nueva;
* modificar Resultados anteriores;
* modificar Fechas históricas;
* crear artificialmente prácticas anteriores dentro del nuevo contexto;
* considerar automáticamente satisfechos los requisitos del nuevo Titulo;
* considerar automáticamente reconocidos todos los antecedentes anteriores;
* inferir reconocimiento por coincidencia de denominación;
* inferir reconocimiento por coincidencia de `Tipo`;
* modificar la definición general del nuevo Titulo;
* modificar sus requisitos generales;
* modificar sus Prerrequisitos generales;
* modificar su estructura académica;
* generar artificialmente un Resultado;
* realizar una Practica;
* gestionar completamente una convocatoria de Examen;
* acreditar por sí mismo evidencia que corresponda a otro proceso especializado;
* ejecutar un traslado entre Actas cuando funcionalmente se trate únicamente de un cambio de Acta dentro del mismo Titulo;
* determinar artificialmente una situación académica favorable;
* ni modificar hechos históricos para simplificar el cambio de titulación.

Estas responsabilidades deberán mantenerse en sus procesos o ámbitos funcionales correspondientes.

---

### 2.3. Titulo anterior

El Titulo anterior representa el contexto académico respecto del que el Alumno venía desarrollando su recorrido previo.

Los hechos asociados a dicho contexto deberán conservar su significado histórico.

Podrán incluir, según corresponda:

* requisitos satisfechos;
* Prerrequisitos;
* prácticas;
* Examen;
* Resultados;
* reconocimientos;
* Documentos;
* Fechas;
* situación académica;
* obligaciones económicas;
* Pagos;
* y demás hechos pertenecientes a la trayectoria anterior.

El cambio de titulación no deberá modificar retroactivamente dichos hechos.

---

### 2.4. Nuevo Titulo

El nuevo Titulo constituye el nuevo contexto académico respecto del que deberán determinarse:

* condiciones de acceso;
* Prerrequisitos;
* condiciones de obtención;
* prácticas exigibles;
* Examen cuando corresponda;
* módulos;
* materias;
* requisitos documentales;
* requisitos temporales;
* y demás condiciones aplicables.

El nuevo Titulo deberá ser diferente del Titulo anterior.

Sus condiciones deberán comprobarse conforme a su propia definición y a la Normativa aplicable.

---

### 2.5. Diferencia entre cambio de titulación y traslado

`PRC-009` deberá mantenerse diferenciado de `PRC-008`.

**Traslado**

→ cambio entre Actas correspondientes al mismo Titulo.

**Cambio de titulación**

→ paso hacia un Titulo diferente, con revisión del contexto académico aplicable.

Cuando el cambio únicamente implique una Acta distinta dentro del mismo Titulo deberá utilizarse `PRC-008`.

Cuando exista un Titulo diferente deberá aplicarse `PRC-009`.

No deberá utilizarse `AlumnoActaTraslado` como sustituto conceptual de un cambio de titulación.

---

### 2.6. Condiciones de acceso

Antes de consolidar el cambio deberá comprobarse que el Alumno reúne las condiciones necesarias para acceder al nuevo Titulo.

Las condiciones de acceso deberán determinarse conforme a:

* definición del nuevo Titulo;
* Normativa aplicable;
* Prerrequisitos;
* titulaciones previas;
* antecedentes académicos;
* acreditaciones;
* Fechas;
* y demás criterios funcionales correspondientes.

La existencia de participación previa en otro Titulo no deberá implicar por sí misma derecho de acceso al nuevo.

---

### 2.7. Prerrequisitos

Los Prerrequisitos del nuevo Titulo deberán comprobarse individualmente.

Un Prerrequisito satisfecho dentro del contexto anterior podrá resultar relevante, pero no deberá considerarse automáticamente satisfecho para el nuevo Titulo.

Cuando un antecedente previo pueda justificar su cumplimiento deberá comprobarse:

* validez;
* aplicabilidad;
* temporalidad;
* acreditación;
* reconocimiento cuando corresponda;
* y Normativa.

La Fecha real del antecedente deberá conservarse.

---

### 2.8. Condiciones de obtención

El cambio de titulación deberá implicar la revisión de las condiciones necesarias para obtener el nuevo Titulo.

Deberán identificarse las condiciones que realmente resulten aplicables al nuevo contexto.

Podrán comprender, según corresponda:

* requisitos;
* Prerrequisitos;
* `TituloPractica`;
* Examen;
* `TituloExamenModulo`;
* `TituloExamenMateria`;
* Resultados;
* acreditaciones;
* Fechas;
* y demás condiciones definidas para el Titulo.

La satisfacción de condiciones pertenecientes al Titulo anterior no deberá trasladarse automáticamente al nuevo.

---

### 2.9. Antecedentes académicos

Los hechos académicos correspondientes al contexto anterior podrán considerarse antecedentes respecto del nuevo Titulo.

Podrán incluir, entre otros:

* prácticas;
* Resultados;
* requisitos satisfechos;
* titulaciones previas;
* formación completada;
* Documentos;
* acreditaciones;
* y otros hechos académicos relevantes.

La mera existencia del antecedente no deberá implicar su utilización en el nuevo contexto.

---

### 2.10. Reconocimiento

Cuando un antecedente previo pueda utilizarse para satisfacer una condición del nuevo Titulo deberá comprobarse si resulta necesario reconocimiento.

El reconocimiento deberá mantenerse diferenciado del cambio de titulación.

`PRC-009`

→ establece el nuevo contexto académico.

`Reconocimiento`

→ permite utilizar un antecedente válido dentro de dicho contexto cuando corresponda.

El cambio de titulación no deberá crear automáticamente reconocimientos.

---

### 2.11. Prácticas anteriores

Las prácticas realizadas anteriormente deberán conservarse dentro de su contexto histórico original.

Cuando una realización pueda resultar válida respecto de un `TituloPractica` del nuevo Titulo deberá comprobarse:

* correspondencia;
* validez;
* aplicabilidad;
* vigencia cuando corresponda;
* y reconocimiento cuando sea necesario.

No deberá crearse un nuevo `AlumnoActaPractica` para aparentar que la Practica se realizó dentro del nuevo contexto.

---

### 2.12. Resultados anteriores

Los Resultados anteriores deberán conservar el contexto académico en el que fueron obtenidos.

Su posible utilización respecto del nuevo Titulo deberá comprobarse individualmente.

No deberá suponerse que un Resultado favorable dentro de la titulación anterior:

* corresponde a la misma estructura académica;
* satisface una materia del nuevo Titulo;
* satisface un módulo;
* supera el nuevo Examen;
* ni satisface automáticamente una condición de obtención.

Cuando corresponda deberá utilizarse reconocimiento.

---

### 2.13. Titulaciones previas

Una titulación previa podrá resultar necesaria para:

* acceder al nuevo Titulo;
* satisfacer un Prerrequisito;
* justificar una condición;
* o permitir un reconocimiento.

Cuando dicha titulación requiera acreditación deberá distinguirse entre:

* información declarada;
* historial académico interno válido;
* y evidencia externa acreditativa.

La información declarada no deberá considerarse automáticamente acreditada.

---

### 2.14. AlumnoActa y nuevo contexto

Cuando el cambio de titulación implique la participación del Alumno en una Acta correspondiente al nuevo Titulo deberá existir un `AlumnoActa` propio para dicha participación.

El nuevo contexto no deberá representarse modificando retroactivamente un `AlumnoActa` perteneciente a la titulación anterior.

Cada participación deberá conservar su significado independiente.

La relación histórica entre la trayectoria anterior y la nueva deberá poder reconstruirse mediante los hechos funcionales correspondientes.

---

### 2.15. Situación académica

La situación académica correspondiente al contexto anterior deberá conservarse históricamente.

El nuevo `AlumnoActa` deberá disponer de su propia situación académica conforme a las condiciones que realmente le resulten aplicables.

No deberá copiarse la situación académica anterior.

Los antecedentes previos únicamente deberán contribuir a la nueva determinación cuando:

* resulten válidos;
* sean aplicables;
* estén acreditados cuando corresponda;
* y hayan sido reconocidos cuando resulte necesario.

---

### 2.16. Normativa

La validez y las condiciones del cambio de titulación podrán depender de Normativa.

Deberá determinarse la disposición aplicable conforme a:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional;
* y Fecha relevante.

Los cambios normativos posteriores no deberán modificar automáticamente el significado histórico de un cambio de titulación ya producido.

---

### 2.17. Fechas

El cambio de titulación podrá disponer de Fechas funcionales propias.

Podrán resultar necesarias, entre otras:

* Fecha de solicitud;
* Fecha de resolución;
* Fecha de efectividad;
* Fecha de incorporación al nuevo contexto;
* y demás momentos funcionales relevantes.

Las Fechas propias del cambio deberán mantenerse diferenciadas de:

* Fechas de prácticas anteriores;
* Fechas de Resultados;
* Fechas de titulaciones previas;
* Fechas de reconocimiento;
* Fechas de Documentos;
* y marcas temporales técnicas.

---

### 2.18. Documentación

Cuando el cambio o alguna de sus condiciones requiera soporte documental deberá conservarse el Documento correspondiente.

Podrán intervenir, cuando corresponda:

* acreditación de titulación previa;
* evidencia de requisito;
* resolución;
* Documento oficial;
* u otro soporte funcional necesario.

La existencia de Documento no deberá implicar automáticamente:

* cumplimiento;
* reconocimiento;
* acceso;
* ni efectividad del cambio.

---

### 2.19. Consecuencias económicas

El cambio de titulación podrá producir consecuencias económicas cuando las reglas aplicables así lo determinen.

Los hechos económicos correspondientes al contexto anterior deberán conservarse.

No deberán modificarse retroactivamente para representar el nuevo contexto.

Las nuevas consecuencias deberán gestionarse mediante los conceptos económicos correspondientes y conservar su trazabilidad cuando resulte necesario.

---

### 2.20. Trazabilidad e histórico funcional

El cambio de titulación deberá permitir reconstruir:

* qué Alumno cambió de titulación;
* cuál era el Titulo anterior;
* cuál es el nuevo Titulo;
* qué contexto académico existía previamente;
* qué nuevo contexto se constituyó;
* qué condiciones de acceso fueron comprobadas;
* qué Prerrequisitos resultaban aplicables;
* qué antecedentes fueron considerados;
* cuáles fueron reconocidos;
* qué Documentos o acreditaciones intervinieron;
* qué Fechas fueron relevantes;
* qué Normativa resultaba aplicable;
* qué consecuencias económicas existieron;
* y cuál fue la situación académica resultante del nuevo contexto.

El histórico funcional no deberá depender exclusivamente de Auditoria.

---

## 3. Objetivo del proceso

El objetivo de `PRC-009` es:

**gestionar el paso de un Alumno desde un contexto académico asociado a un Titulo anterior hacia otro correspondiente a un Titulo diferente, comprobando las condiciones aplicables al nuevo Titulo, conservando el histórico anterior y determinando qué antecedentes pueden producir efectos válidos en el nuevo contexto.**

El proceso deberá permitir determinar:

* qué Alumno realiza el cambio;
* cuál es el contexto académico anterior;
* cuál es el Titulo anterior;
* cuál es el nuevo Titulo;
* si ambos Títulos son realmente diferentes;
* qué condiciones de acceso resultan aplicables;
* qué Prerrequisitos deben comprobarse;
* qué condiciones de obtención corresponden al nuevo Titulo;
* qué antecedentes académicos existen;
* cuáles continúan siendo válidos;
* cuáles resultan aplicables;
* cuáles requieren reconocimiento;
* qué acreditaciones resultan necesarias;
* qué nuevo contexto de participación debe constituirse;
* qué consecuencias académicas, documentales, temporales y económicas se producen;
* y qué información deberá conservarse para reconstruir posteriormente el cambio.

La decisión de cambio no deberá implicar automáticamente que el Alumno haya satisfecho las condiciones del nuevo Titulo.

---

## 4. Inicio

`PRC-009` podrá iniciarse cuando deba evaluarse o gestionarse el paso de un Alumno desde una titulación anterior hacia un Titulo diferente.

Para iniciar el proceso deberá poder identificarse suficientemente:

* el Alumno;
* el Titulo anterior;
* el nuevo Titulo;
* el contexto académico anterior cuando exista;
* y la actuación que pretende producir el cambio.

Antes de continuar deberá comprobarse que:

* el Alumno existe;
* el Titulo anterior puede determinarse cuando resulte necesario;
* el nuevo Titulo existe;
* ambos Títulos son diferentes;
* y la actuación corresponde funcionalmente a un cambio de titulación.

Cuando el cambio únicamente corresponda a una Acta diferente del mismo Titulo deberá utilizarse `PRC-008`.

Cuando se trate de una incorporación ordinaria sin un cambio de titulación previo que deba conservarse como tal, deberá utilizarse el proceso correspondiente.

La mera solicitud o intención de cambiar de titulación no deberá implicar por sí misma que el cambio resulte procedente.

---

## 5. Resultado

El resultado normal de `PRC-009` será:

**un cambio de titulación válido y trazable hacia un nuevo Titulo, con las condiciones del nuevo contexto revisadas, el histórico anterior conservado y los antecedentes previos utilizados únicamente cuando resulten válidos, aplicables y reconocidos cuando corresponda.**

El resultado deberá permitir determinar posteriormente:

* el Alumno;
* el Titulo anterior;
* el nuevo Titulo;
* el contexto académico anterior;
* el nuevo contexto académico;
* las condiciones de acceso comprobadas;
* los Prerrequisitos aplicables;
* las condiciones de obtención del nuevo Titulo;
* los antecedentes considerados;
* los antecedentes reconocidos;
* las acreditaciones utilizadas;
* las Fechas relevantes;
* la Normativa aplicable;
* y las consecuencias funcionales derivadas del cambio.

Cuando el nuevo contexto requiera participación en una Acta deberá existir un `AlumnoActa` propio correspondiente a dicha participación.

El cambio no deberá producir:

* la eliminación del contexto anterior;
* la modificación retroactiva de un `AlumnoActa` histórico;
* la sustitución de Resultados anteriores;
* la copia indiscriminada de requisitos satisfechos;
* el reconocimiento automático de antecedentes;
* la creación ficticia de prácticas;
* ni la asignación automática de una situación académica favorable.

La situación académica del nuevo `AlumnoActa` deberá determinarse conforme a las condiciones que realmente le resulten aplicables.

---

## 6. Participantes

### 6.1. Alumno

Alumno representa la identidad académica de la Persona que cambia de titulación.

El cambio no deberá crear un nuevo Alumno.

La trayectoria correspondiente a:

* Titulo anterior;
* nuevo Titulo;
* participaciones;
* antecedentes;
* reconocimientos;
* y demás hechos académicos

deberá mantenerse asociada al mismo Alumno.

---

### 6.2. AlumnoActa anterior

Cuando exista un `AlumnoActa` relacionado con la titulación anterior deberá conservarse como participación histórica.

No deberá:

* eliminarse;
* cambiarse de Titulo mediante modificación retroactiva;
* reutilizarse como participación del nuevo contexto;
* ni reescribirse para representar únicamente la situación posterior.

Sus hechos académicos podrán convertirse en antecedentes respecto del nuevo Titulo cuando resulte necesario.

---

### 6.3. AlumnoActa del nuevo contexto

Cuando el Alumno participe en una Acta correspondiente al nuevo Titulo deberá disponer de un `AlumnoActa` propio.

Este deberá:

* corresponder al mismo Alumno;
* pertenecer a la Acta correspondiente;
* mantener identidad funcional propia;
* y responder a las condiciones del nuevo Titulo.

No deberá considerarse una copia del `AlumnoActa` anterior.

---

### 6.4. Titulo anterior

El Titulo anterior representa el contexto académico previo.

Sus condiciones y hechos asociados deberán conservarse conforme a su significado histórico.

No deberán modificarse para adaptarlos al nuevo Titulo.

---

### 6.5. Nuevo Titulo

El nuevo Titulo representa el contexto académico al que pretende acceder el Alumno.

Deberá proporcionar las condiciones que deben revisarse, entre ellas:

* acceso;
* Prerrequisitos;
* obtención;
* y demás requisitos aplicables.

`PRC-009` deberá utilizar dichas condiciones, pero no modificarlas.

---

### 6.6. Participante responsable

El cambio de titulación deberá gestionarse por participantes con responsabilidad funcional suficiente conforme a las reglas aplicables.

Cuando resulte necesario deberá poder diferenciarse:

* quién solicita;
* quién comprueba;
* quién autoriza;
* quién ejecuta;
* o qué proceso produce

cada actuación relevante.

La autorización técnica y el cumplimiento académico de las condiciones deberán mantenerse diferenciados.

---

## 7. Información y conceptos implicados

### 7.1. Cambio de titulación

El cambio de titulación representa el paso de un Alumno desde un Titulo anterior hacia un Titulo diferente.

Su significado funcional exige revisar las condiciones del nuevo Titulo.

No deberá reducirse a:

* cambiar una referencia técnica;
* modificar un atributo;
* cambiar de Acta;
* ni copiar el contexto anterior.

---

### 7.2. Titulo anterior

El Titulo anterior representa la titulación vinculada al contexto académico previo del Alumno.

Los hechos producidos dentro de dicho contexto deberán conservarse.

Su existencia permite interpretar:

* qué condiciones eran aplicables;
* qué prácticas fueron realizadas;
* qué Resultados se obtuvieron;
* qué requisitos se satisficieron;
* y qué antecedentes pueden resultar relevantes posteriormente.

---

### 7.3. Nuevo Titulo

El nuevo Titulo representa la titulación a la que pretende pasar el Alumno.

Deberán utilizarse sus propias condiciones.

No deberá asumirse equivalencia automática entre:

* requisitos;
* Prerrequisitos;
* prácticas;
* Examen;
* módulos;
* materias;
* Resultados;
* ni demás elementos

del Titulo anterior y del nuevo Titulo.

---

### 7.4. Condición de acceso

Una condición de acceso representa una exigencia que debe cumplirse para que el Alumno pueda acceder al nuevo Titulo.

Su cumplimiento deberá comprobarse individualmente cuando corresponda.

La participación previa en otra titulación no deberá utilizarse como sustituto automático de dicha comprobación.

---

### 7.5. Prerrequisito

`Prerrequisito` representa una condición que debe encontrarse satisfecha conforme al momento y contexto exigidos.

Cuando un antecedente anterior pueda justificar un Prerrequisito deberá comprobarse:

* qué hecho lo satisface;
* cuándo se produjo;
* si resulta válido;
* si resulta aplicable;
* si se encuentra acreditado;
* y si requiere reconocimiento.

La Fecha posterior del cambio de titulación no deberá sustituir la Fecha real del antecedente.

---

### 7.6. Condición de obtención

Una condición de obtención representa una exigencia necesaria para completar posteriormente el nuevo Titulo.

El cambio de titulación no deberá implicar que dichas condiciones queden satisfechas.

Deberán determinarse y comprobarse en el nuevo contexto conforme al proceso correspondiente.

---

### 7.7. Antecedente académico

Un antecedente académico representa un hecho previo que puede resultar relevante dentro del nuevo contexto.

Podrá proceder, según corresponda, de:

* un `AlumnoActa` anterior;
* una Practica;
* un Resultado;
* una titulación previa;
* un Documento;
* una acreditación;
* una formación anterior;
* o cualquier otro hecho académico válido.

La existencia de un antecedente no deberá implicar automáticamente su reconocimiento.

---

### 7.8. Validez

La validez representa la aptitud del antecedente para ser considerado conforme a sus propias reglas.

Un antecedente podrá haber sido válido en su contexto original y no continuar siendo válido posteriormente cuando:

* haya perdido vigencia;
* dependa de una Fecha;
* haya cambiado una condición aplicable;
* o concurra cualquier otra circunstancia admitida por el dominio.

---

### 7.9. Aplicabilidad

La aplicabilidad representa la correspondencia funcional entre un antecedente válido y una condición concreta del nuevo Titulo.

Validez y aplicabilidad deberán mantenerse diferenciadas.

Un antecedente válido no deberá considerarse aplicable únicamente por:

* pertenecer al mismo Alumno;
* tener la misma denominación;
* compartir `Tipo`;
* corresponder a una actividad semejante;
* o haber satisfecho una condición del Titulo anterior.

---

### 7.10. Reconocimiento

Reconocimiento representa la decisión funcional mediante la que un antecedente puede utilizarse en el nuevo contexto cuando resulte necesario.

Deberán mantenerse diferenciados:

* antecedente;
* evidencia;
* reconocimiento;
* y cumplimiento.

`PRC-009` deberá identificar cuándo resulta necesario un reconocimiento y utilizar los ya válidos.

La creación y gestión especializada del reconocimiento deberá mantenerse en el proceso correspondiente.

---

### 7.11. Procedencia del reconocimiento

Todo reconocimiento utilizado deberá conservar suficiente información para determinar el antecedente del que procede.

La trazabilidad deberá evitar que posteriormente se deduzca la procedencia únicamente mediante:

* coincidencia de nombre;
* coincidencia de `Tipo`;
* similitud de contenidos;
* o datos actuales.

---

### 7.12. Practica anterior

Una Practica realizada en el contexto anterior constituye un hecho histórico.

Cuando pueda producir efectos en el nuevo Titulo deberá mantenerse la realización original y, cuando sea necesario, utilizarse reconocimiento.

No deberá crearse una nueva realización ficticia dentro del nuevo contexto.

---

### 7.13. Resultado anterior

Un Resultado obtenido anteriormente deberá conservar el contexto en que fue producido.

Su posible utilización deberá depender de las reglas aplicables al nuevo Titulo.

No deberá modificarse su:

* actividad;
* estructura;
* valor;
* Fecha;
* ni contexto

para adaptarlo a la nueva titulación.

---

### 7.14. Titulación previa

Una titulación previa podrá constituir:

* antecedente académico;
* condición de acceso;
* Prerrequisito;
* evidencia;
* o fundamento para reconocimiento,

según el contexto.

Cuando deba acreditarse formalmente deberá utilizarse el mecanismo de evidencia correspondiente.

---

### 7.15. Información académica declarada

La información académica declarada representa información comunicada sobre la trayectoria del Alumno que todavía puede carecer de acreditación suficiente.

Cuando una condición del nuevo Titulo requiera evidencia formal, dicha información no deberá considerarse automáticamente acreditada.

---

### 7.16. Documento y evidencia

Documento podrá intervenir como evidencia para:

* acreditar titulación previa;
* acreditar requisito;
* justificar una condición;
* respaldar una decisión;
* o conservar información oficial relacionada con el cambio.

Documento, evidencia, reconocimiento y cumplimiento deberán mantenerse diferenciados.

---

### 7.17. AlumnoActa

`AlumnoActa` representa una participación concreta del Alumno en una Acta.

Cuando el cambio de titulación produzca una participación nueva, deberá existir un `AlumnoActa` correspondiente al nuevo contexto.

La información cuyo significado dependa de la participación anterior deberá permanecer en el `AlumnoActa` histórico correspondiente.

---

### 7.18. Situación académica

La situación académica deberá determinarse individualmente respecto del contexto correspondiente.

La situación de la titulación anterior no deberá copiarse al nuevo Titulo.

La nueva situación deberá derivarse de:

* condiciones realmente aplicables;
* antecedentes válidos;
* reconocimientos;
* acreditaciones;
* Resultados aplicables;
* Fechas;
* Normativa;
* y demás hechos relevantes.

---

### 7.19. Fecha

Fecha representa un hecho temporal con significado funcional.

Podrá resultar relevante para:

* solicitud;
* autorización;
* efectividad;
* acceso;
* cumplimiento de Prerrequisito;
* vigencia de Documento;
* vigencia normativa;
* antecedente;
* reconocimiento;
* o cualquier otro hecho temporal relacionado.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

---

### 7.20. Normativa

Normativa podrá determinar:

* condiciones de acceso;
* Prerrequisitos;
* condiciones de obtención;
* validez de antecedentes;
* exigencia de evidencia;
* y demás criterios relacionados con el cambio.

La disposición aplicable deberá determinarse conforme a vigencia y ámbito.

---

### 7.21. Consecuencia económica

El cambio de titulación podrá producir nuevos hechos económicos cuando resulte aplicable.

Estos deberán mantenerse diferenciados de los hechos económicos correspondientes al contexto anterior.

La existencia del cambio no deberá modificar retroactivamente:

* `ObligacionEconomica`;
* Pagos;
* `ApunteContable`;
* ni demás hechos económicos históricos.

---

### 7.22. Histórico funcional

El histórico funcional deberá permitir reconstruir:

* Titulo anterior;
* nuevo Titulo;
* contexto académico anterior;
* contexto académico posterior;
* condiciones comprobadas;
* antecedentes considerados;
* reconocimientos utilizados;
* evidencia;
* Fechas;
* Normativa;
* consecuencias económicas;
* y evolución posterior.

La reconstrucción no deberá depender exclusivamente de `Auditoria`.

---

## 8. Actividades principales

### 8.1. Identificar el Alumno

Deberá identificarse el Alumno al que corresponde el cambio de titulación.

El cambio deberá conservar la misma identidad académica.

No deberá crearse un nuevo Alumno para representar el nuevo contexto.

---

### 8.2. Identificar el contexto académico anterior

Cuando exista deberá identificarse el contexto académico desde el que se produce el cambio.

Podrán resultar relevantes:

* `AlumnoActa`;
* Acta;
* Titulo anterior;
* prácticas;
* Resultados;
* requisitos satisfechos;
* reconocimientos;
* acreditaciones;
* Documentos;
* Fechas;
* situación académica;
* y demás hechos históricos relacionados.

El contexto anterior deberá conservarse íntegramente.

---

### 8.3. Identificar el Titulo anterior

Deberá determinarse el Titulo correspondiente al contexto académico anterior cuando resulte necesario para interpretar el cambio.

No deberá modificarse dicho Titulo ni reinterpretarse retroactivamente la trayectoria anterior.

---

### 8.4. Identificar el nuevo Titulo

Deberá identificarse el Titulo al que pretende acceder el Alumno.

El nuevo Titulo deberá existir y ser diferente del anterior.

---

### 8.5. Determinar si la actuación corresponde a un cambio de titulación

Antes de continuar deberá comprobarse que el hecho funcional corresponde realmente al paso hacia un Titulo diferente.

Deberá diferenciarse de:

* traslado entre Actas del mismo Titulo;
* incorporación ordinaria;
* corrección de datos;
* cambio administrativo sin modificación de titulación;
* o cualquier otro proceso diferente.

---

### 8.6. Identificar las condiciones generales del nuevo Titulo

Deberán identificarse las condiciones definidas para el nuevo Titulo.

Podrán comprender, cuando corresponda:

* condiciones de acceso;
* Prerrequisitos;
* condiciones de obtención;
* prácticas;
* Examen;
* módulos;
* materias;
* requisitos documentales;
* requisitos temporales;
* y demás condiciones aplicables.

`PRC-009` deberá utilizar dichas condiciones, pero no modificarlas.

---

### 8.7. Determinar las condiciones de acceso aplicables

Deberán identificarse las condiciones cuyo cumplimiento sea necesario para permitir el acceso al nuevo Titulo.

No deberán confundirse con aquellas condiciones cuya satisfacción solo resulte necesaria posteriormente para obtenerlo.

---

### 8.8. Comprobar los Prerrequisitos

Cuando existan Prerrequisitos aplicables deberán comprobarse individualmente.

La comprobación deberá considerar:

* requisito;
* Alumno;
* contexto académico;
* momento de cumplimiento;
* Fechas funcionales;
* Normativa;
* evidencia;
* y reconocimiento cuando corresponda.

Un Prerrequisito satisfecho respecto del Titulo anterior no deberá considerarse automáticamente satisfecho para el nuevo.

---

### 8.9. Determinar la Normativa aplicable

Cuando las condiciones de acceso, Prerrequisitos, obtención o reconocimiento dependan de Normativa deberá determinarse la disposición aplicable.

Deberán considerarse, cuando proceda:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional;
* y Fecha relevante.

---

### 8.10. Identificar antecedentes académicos potencialmente relevantes

Deberán identificarse los hechos anteriores que puedan resultar relevantes para el nuevo Titulo.

Podrán incluir:

* titulaciones previas;
* requisitos satisfechos;
* prácticas;
* Resultados;
* formación anterior;
* Documentos;
* acreditaciones;
* reconocimientos;
* y demás antecedentes académicos válidos.

La identificación como antecedente potencial no deberá implicar su utilización automática.

---

### 8.11. Comprobar la validez de los antecedentes

Cada antecedente potencialmente relevante deberá comprobarse conforme a sus propias reglas.

Podrán considerarse:

* vigencia;
* integridad;
* procedencia;
* Fecha;
* contexto original;
* evidencia;
* y demás criterios aplicables.

Un antecedente válido en su contexto original podrá no continuar siendo válido posteriormente.

---

### 8.12. Comprobar la aplicabilidad al nuevo Titulo

Cada antecedente válido deberá comprobarse respecto de una condición concreta del nuevo Titulo.

No deberá asumirse aplicabilidad únicamente por:

* coincidencia de denominación;
* coincidencia de `Tipo`;
* similitud de actividad;
* semejanza entre títulos;
* ni pertenencia al mismo Alumno.

---

### 8.13. Determinar la necesidad de reconocimiento

Cuando un antecedente deba utilizarse para producir efectos dentro del nuevo contexto deberá determinarse si resulta necesario reconocimiento.

Si el reconocimiento es obligatorio deberá utilizarse el proceso específico correspondiente.

`PRC-009` no deberá crear reconocimientos implícitos.

El reconocimiento formal requiere un `AlumnoActa` de destino existente y una condición concreta. Antes de constituir un nuevo `AlumnoActa` solo cabe valorar preliminarmente el antecedente y acreditar las condiciones de acceso que procedan. Si el destino todavía no existe, la decisión formal para sus condiciones queda pendiente hasta su constitución; tampoco se presume satisfecha por esa valoración. Si una condición indispensable para efectuar el cambio exigiese reconocimiento formal previo para ese destino inexistente, deberá aclararse la regla o el orden en su fuente responsable antes de dar por realizado el cambio.

---

### 8.14. Utilizar reconocimientos válidos

Cuando exista un reconocimiento válido deberá poder utilizarse dentro del nuevo contexto para la finalidad concreta para la que resulte aplicable.

Deberá conservarse:

* antecedente;
* evidencia;
* reconocimiento;
* condición afectada;
* y relación funcional entre dichos elementos.

Un reconocimiento válido para una condición no deberá extenderse automáticamente a otras.

Su utilización presupone correspondencia con el `AlumnoActa` de destino existente; un reconocimiento de una participación anterior no se traslada al nuevo contexto.

---

### 8.15. Revisar las titulaciones previas

Cuando una titulación previa resulte necesaria para acceder al nuevo Titulo o satisfacer un Prerrequisito deberá comprobarse individualmente.

La acreditación podrá utilizar:

* historial académico interno válido;
* Documento;
* evidencia externa;
* u otro mecanismo admitido.

La información meramente declarada no deberá considerarse acreditada cuando resulte necesaria evidencia formal.

---

### 8.16. Revisar las prácticas anteriores

Cuando una Practica anterior pueda resultar relevante deberán conservarse sus hechos históricos originales.

Deberá comprobarse:

* validez;
* correspondencia;
* aplicabilidad;
* vigencia cuando corresponda;
* y reconocimiento cuando resulte necesario.

No deberá crearse un nuevo `AlumnoActaPractica` para simular una realización dentro del nuevo Titulo.

---

### 8.17. Revisar los Resultados anteriores

Cuando un Resultado anterior pueda resultar relevante deberá conservarse dentro de su contexto original.

Deberá comprobarse:

* actividad a la que pertenece;
* nivel de evaluación;
* Fecha;
* estructura académica;
* correspondencia con el nuevo Titulo;
* validez;
* aplicabilidad;
* y necesidad de reconocimiento.

No deberá modificarse el Resultado para adaptarlo al nuevo contexto.

---

### 8.18. Revisar los requisitos previamente satisfechos

Los requisitos satisfechos dentro del Titulo anterior deberán considerarse antecedentes respecto del nuevo Titulo.

No deberán trasladarse automáticamente.

Para cada uno deberá determinarse si:

* existe una condición equivalente o relacionada;
* el antecedente continúa siendo válido;
* resulta aplicable;
* requiere acreditación;
* y necesita reconocimiento.

---

### 8.19. Determinar las condiciones de obtención del nuevo Titulo

Deberán identificarse las condiciones que deberán satisfacerse posteriormente para obtener el nuevo Titulo.

La determinación deberá considerar únicamente las condiciones realmente aplicables.

Los antecedentes reconocidos podrán contribuir al cumplimiento cuando corresponda, pero no deberán impedir comprobar las restantes condiciones.

---

### 8.20. Determinar el nuevo contexto de participación

Cuando el cambio implique la participación del Alumno en una Acta correspondiente al nuevo Titulo deberá identificarse o constituirse el `AlumnoActa` correspondiente.

El nuevo `AlumnoActa` deberá:

* pertenecer al mismo Alumno;
* responder al nuevo Titulo mediante su Acta;
* conservar identidad funcional propia;
* y no sustituir ninguna participación histórica anterior.

Una vez exista esta participación podrán gestionarse formalmente los reconocimientos que hubieran quedado pendientes para sus condiciones mediante el proceso responsable, sin atribuirles efectos anticipados en este proceso.

---

### 8.21. Conservar el contexto anterior

Antes de consolidar el cambio deberá garantizarse que los hechos anteriores permanecen intactos.

No deberán modificarse retroactivamente:

* `AlumnoActa`;
* prácticas;
* Resultados;
* requisitos satisfechos;
* Fechas;
* reconocimientos;
* Documentos;
* situación académica;
* ni hechos económicos históricos.

---

### 8.22. Determinar las Fechas funcionales del cambio

Cuando existan hechos temporales relevantes deberán representarse mediante las Fechas funcionales correspondientes.

Podrán incluir, cuando proceda:

* Fecha de solicitud;
* Fecha de decisión;
* Fecha de efectividad;
* Fecha de incorporación al nuevo contexto;
* y otros momentos relevantes.

Las Fechas del cambio no deberán sustituir las Fechas de los antecedentes utilizados.

---

### 8.23. Comprobar la documentación necesaria

Cuando alguna condición del cambio requiera Documento o evidencia deberá comprobarse su existencia, validez y aplicabilidad.

La existencia de Documento no deberá implicar automáticamente:

* acceso;
* reconocimiento;
* cumplimiento;
* ni efectividad del cambio.

---

### 8.24. Determinar consecuencias económicas

Cuando el cambio produzca consecuencias económicas deberán identificarse y derivarse al proceso correspondiente.

Los hechos económicos del contexto anterior deberán conservarse.

Las nuevas consecuencias no deberán representarse modificando retroactivamente:

* Pagos;
* `ObligacionEconomica`;
* `ApunteContable`;
* ni otros hechos anteriores.

---

### 8.25. Comprobar que se reúnen las condiciones necesarias para el cambio

Antes de consolidar el cambio deberá comprobarse que el Alumno reúne las condiciones cuya satisfacción resulte necesaria en ese momento.

No deberán anticiparse como condición de acceso aquellas exigencias cuya satisfacción solo corresponda a fases posteriores del nuevo recorrido académico.

---

### 8.26. Consolidar el cambio de titulación

Cuando se encuentren satisfechas las condiciones necesarias deberá poder consolidarse el paso al nuevo Titulo.

La consolidación deberá conservar:

* contexto anterior;
* nuevo contexto;
* condiciones comprobadas;
* antecedentes utilizados;
* reconocimientos;
* Fechas;
* Normativa;
* y demás elementos necesarios para interpretar posteriormente la decisión.

---

### 8.27. Determinar nuevamente la situación académica

Una vez constituido el nuevo contexto deberá determinarse posteriormente la situación académica del `AlumnoActa` correspondiente mediante el proceso específico.

La situación anterior no deberá copiarse.

La nueva determinación deberá utilizar:

* condiciones aplicables;
* antecedentes reconocidos;
* prácticas;
* Resultados;
* acreditaciones;
* Normativa;
* Fechas;
* y demás hechos válidos.

---

### 8.28. Comprobar la coherencia global

Antes de considerar concluido el proceso deberá comprobarse la coherencia entre:

* Alumno;
* Titulo anterior;
* nuevo Titulo;
* contexto anterior;
* nuevo contexto;
* condiciones de acceso;
* Prerrequisitos;
* antecedentes;
* reconocimientos;
* Documentos;
* Fechas;
* Normativa;
* consecuencias económicas;
* y situación académica posterior.

---

### 8.29. Conservar la trazabilidad e histórico funcional

Deberá conservarse suficiente información para reconstruir:

* situación anterior;
* nuevo Titulo;
* condiciones comprobadas;
* antecedentes considerados;
* reconocimientos utilizados;
* evidencia;
* Fechas;
* Normativa;
* nuevo contexto académico;
* y consecuencias derivadas.

La reconstrucción no deberá depender exclusivamente de Auditoria.

---

## 9. Decisiones y condiciones

### 9.1. ¿Existe el Alumno?

El cambio deberá corresponder a un Alumno válido e identificado.

---

### 9.2. ¿Puede determinarse el Titulo anterior?

Cuando resulte necesario para interpretar el cambio deberá poder identificarse el Titulo anterior.

---

### 9.3. ¿Existe el nuevo Titulo?

No deberá consolidarse el cambio hacia un Titulo inexistente o no identificable.

---

### 9.4. ¿Los Títulos son diferentes?

El cambio de titulación requiere un nuevo Titulo diferente del anterior.

Si ambos son iguales deberá evaluarse si corresponde:

* traslado;
* nueva incorporación;
* u otro proceso.

---

### 9.5. ¿La actuación corresponde realmente a un cambio de titulación?

Deberá determinarse el significado funcional del cambio y evitar utilizar `PRC-009` para representar otra operación.

---

### 9.6. ¿Cuáles son las condiciones de acceso aplicables?

Deberán identificarse únicamente las condiciones que deban encontrarse satisfechas para permitir el acceso al nuevo Titulo.

---

### 9.7. ¿Existen Prerrequisitos?

Cuando existan deberán comprobarse individualmente y conforme al momento temporal exigido.

---

### 9.8. ¿Existe evidencia suficiente del Prerrequisito?

Cuando se requiera acreditación formal deberá disponerse de evidencia válida.

La información declarada no deberá sustituir dicha evidencia.

---

### 9.9. ¿La Normativa resulta aplicable?

Cuando una condición dependa de Normativa deberá comprobarse:

* vigencia;
* ámbito;
* y Fecha funcional correspondiente.

---

### 9.10. ¿Existe un antecedente potencialmente relevante?

La existencia de un antecedente únicamente deberá permitir su evaluación.

No deberá producir automáticamente cumplimiento.

---

### 9.11. ¿El antecedente continúa siendo válido?

Deberá comprobarse conforme a las reglas aplicables.

---

### 9.12. ¿El antecedente resulta aplicable al nuevo Titulo?

Validez y aplicabilidad deberán comprobarse separadamente.

---

### 9.13. ¿Es necesario reconocimiento?

Cuando resulte necesario, el antecedente no deberá producir efectos hasta disponer del reconocimiento correspondiente.

---

### 9.14. ¿Existe un reconocimiento válido?

El reconocimiento deberá:

* corresponder al antecedente adecuado;
* resultar aplicable a la condición concreta;
* disponer de trazabilidad suficiente;
* y mantenerse vigente cuando proceda.

---

### 9.15. ¿La titulación previa está acreditada?

Cuando sea necesaria para acceder o cumplir un Prerrequisito deberá comprobarse mediante evidencia válida.

---

### 9.16. ¿Una Practica anterior puede utilizarse?

Solo podrá producir efectos cuando:

* continúe siendo válida;
* resulte aplicable;
* y sea reconocida cuando corresponda.

---

### 9.17. ¿Un Resultado anterior puede utilizarse?

Deberá comprobarse su correspondencia con la condición concreta del nuevo Titulo.

No deberá utilizarse por mera semejanza.

---

### 9.18. ¿Un requisito satisfecho anteriormente sigue siendo válido?

La satisfacción anterior deberá analizarse como antecedente.

No deberá heredarse automáticamente.

---

### 9.19. ¿Debe constituirse un nuevo AlumnoActa?

Cuando exista una nueva participación en una Acta del nuevo Titulo deberá existir un `AlumnoActa` propio.

No deberá modificarse uno anterior para representar el nuevo contexto.

---

### 9.20. ¿Existen Documentos suficientes?

Cuando el cambio o una condición dependan de evidencia documental deberá comprobarse:

* existencia;
* validez;
* vigencia;
* finalidad;
* y aplicabilidad.

---

### 9.21. ¿Existen consecuencias económicas?

Cuando existan deberán gestionarse mediante los conceptos y procesos económicos correspondientes.

---

### 9.22. ¿Se reúnen las condiciones necesarias para efectuar el cambio?

El cambio únicamente deberá consolidarse cuando se encuentren satisfechas las condiciones exigibles en ese momento.

---

### 9.23. ¿Existen condiciones pendientes cuya satisfacción corresponde a fases posteriores?

La existencia de condiciones de obtención todavía pendientes no deberá impedir necesariamente el cambio cuando dichas condiciones no sean requisitos de acceso.

Deberán mantenerse como parte del nuevo recorrido académico.

---

### 9.24. ¿Puede consolidarse el nuevo contexto?

Solo deberá consolidarse cuando:

* el nuevo Titulo sea válido;
* las condiciones de acceso se encuentren satisfechas;
* los Prerrequisitos exigibles hayan sido comprobados;
* y el contexto resultante sea coherente.

---

## 10. Excepciones

### 10.1. Alumno inexistente o no identificable

No deberá gestionarse el cambio cuando no pueda determinarse inequívocamente el Alumno.

---

### 10.2. Nuevo Titulo inexistente

No deberá consolidarse un cambio hacia un Titulo no válido.

---

### 10.3. Titulo anterior y nuevo Titulo coincidentes

No deberá utilizarse `PRC-009` cuando no exista realmente una titulación diferente.

---

### 10.4. Traslado tratado como cambio de titulación

Cuando el cambio se limite a una Acta diferente del mismo Titulo deberá utilizarse `PRC-008`.

---

### 10.5. Incorporación ordinaria tratada como cambio de titulación

No deberá utilizarse `PRC-009` cuando no exista un contexto académico anterior cuya evolución deba interpretarse como cambio de titulación.

---

### 10.6. Modificación retroactiva del contexto anterior

No deberá representarse el cambio:

* modificando el Titulo de un contexto histórico;
* cambiando referencias anteriores;
* ni sustituyendo una participación previa.

---

### 10.7. Condición de acceso omitida

No deberá consolidarse el cambio ignorando una condición de acceso aplicable.

---

### 10.8. Condición futura utilizada indebidamente como condición de acceso

Una condición cuya satisfacción solo resulte necesaria posteriormente para obtener el nuevo Titulo no deberá anticiparse automáticamente como requisito de acceso.

---

### 10.9. Prerrequisito no satisfecho

Cuando un Prerrequisito resulte obligatorio para el cambio y no se encuentre satisfecho, no deberá considerarse cumplida la condición de acceso correspondiente.

---

### 10.10. Prerrequisito satisfecho fuera del momento exigido

Cuando exista una exigencia temporal deberá respetarse el momento de cumplimiento establecido.

Un cumplimiento posterior no deberá modificar retroactivamente la situación anterior.

---

### 10.11. Titulación previa no acreditada

Cuando una titulación previa deba acreditarse formalmente no deberá considerarse satisfecha mediante información meramente declarada.

---

### 10.12. Antecedente utilizado automáticamente

No deberá utilizarse un antecedente anterior únicamente por existir en el historial del Alumno.

---

### 10.13. Reconocimiento inferido por semejanza

No deberá presumirse reconocimiento por:

* coincidencia de denominación;
* categoría;
* `Tipo`;
* similitud de actividad;
* semejanza de contenido;
* ni proximidad entre títulos.

---

### 10.14. Reconocimiento inexistente cuando resulte obligatorio

Cuando una condición requiera reconocimiento no deberá considerarse satisfecha hasta que exista dicho reconocimiento.

---

### 10.15. Reconocimiento utilizado fuera de su finalidad

Un reconocimiento válido para una condición concreta no deberá aplicarse automáticamente a otras condiciones.

---

### 10.16. Reconocimiento sin procedencia trazable

No deberá utilizarse un reconocimiento cuando no pueda determinarse el antecedente que lo justifica cuando dicha trazabilidad resulte necesaria.

---

### 10.17. Practica anterior duplicada

No deberá crearse un nuevo `AlumnoActaPractica` para representar una Practica realizada anteriormente.

---

### 10.18. Resultado anterior modificado

No deberá modificarse un Resultado histórico para adaptarlo a la estructura del nuevo Titulo.

---

### 10.19. Resultado considerado equivalente automáticamente

No deberá suponerse equivalencia entre Resultados únicamente porque las actividades, materias o módulos tengan nombres semejantes.

---

### 10.20. Requisitos anteriores copiados al nuevo contexto

Los requisitos satisfechos en el Titulo anterior no deberán copiarse automáticamente como satisfechos en el nuevo.

---

### 10.21. Situación académica anterior copiada

No deberá asignarse al nuevo contexto la situación académica del anterior.

Deberá determinarse nuevamente.

---

### 10.22. Documento utilizado sin validación

Un Documento no deberá utilizarse cuando:

* no resulte aplicable;
* haya perdido vigencia;
* no corresponda al Alumno;
* no corresponda al hecho;
* o no proporcione evidencia suficiente.

---

### 10.23. Fecha del cambio utilizada como Fecha del antecedente

La Fecha del cambio de titulación no deberá sustituir:

* Fecha de titulación previa;
* Fecha de Practica;
* Fecha de Resultado;
* Fecha de reconocimiento;
* ni cualquier otra Fecha histórica.

---

### 10.24. Normativa no aplicable

No deberá utilizarse una disposición que no corresponda al contexto funcional y temporal del cambio.

---

### 10.25. Aplicación retroactiva automática de cambios normativos

Los cambios posteriores de Normativa no deberán modificar automáticamente:

* validez histórica del cambio;
* antecedentes utilizados;
* condiciones aplicadas;
* ni significado del contexto ya constituido.

---

### 10.26. Consecuencia económica representada modificando el histórico

No deberán modificarse Pagos, ObligacionesEconomicas u otros hechos económicos anteriores para representar las consecuencias del nuevo contexto.

---

### 10.27. Cambio no consolidado presentado como efectivo

Cuando no se encuentren satisfechas las condiciones necesarias, el cambio no deberá presentarse como consolidado o efectivo.

---

### 10.28. Pérdida del histórico anterior

No deberá eliminarse ni ocultarse la trayectoria correspondiente al Titulo anterior como consecuencia del cambio.

---

### 10.29. Falta de trazabilidad entre antecedente y nuevo efecto

Cuando un hecho anterior produzca una consecuencia en el nuevo contexto deberá conservarse la relación funcional necesaria para interpretar su procedencia.

---

### 10.30. Dependencia exclusiva de Auditoria

No deberá dependerse exclusivamente de `Auditoria` para reconstruir:

* Titulo anterior;
* nuevo Titulo;
* condiciones comprobadas;
* Prerrequisitos;
* antecedentes;
* reconocimientos;
* Fechas;
* Documentos;
* Normativa;
* ni demás hechos funcionales del cambio.

El histórico deberá conservarse mediante los conceptos propios del dominio.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos funcionales directos

#### RF-ALU-003 — Gestionar un cambio de titulación

`RF-ALU-003` constituye el requisito funcional directo y nuclear de `PRC-009`.

El sistema deberá permitir que un Alumno pase a una titulación diferente cuando reúna las condiciones aplicables al nuevo Titulo.

El cambio deberá implicar la revisión de:

* condiciones de acceso;
* Prerrequisitos;
* condiciones de obtención;
* y demás requisitos aplicables al nuevo contexto.

Los requisitos satisfechos para la titulación anterior no deberán considerarse automáticamente satisfechos para la nueva.

`PRC-009` deberá conservar el contexto académico anterior y establecer el nuevo contexto sin reescribir retroactivamente la trayectoria previa.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-ALU-001 — Mantener las participaciones y el historial académico de un Alumno

`RF-ALU-001` constituye un requisito funcional directo de `PRC-009`.

Las participaciones académicas anteriores deberán conservarse de forma independiente respecto de cualquier participación posterior asociada al nuevo Titulo.

Cuando el cambio produzca una nueva participación en una Acta, esta deberá mantenerse mediante su propio `AlumnoActa`.

La participación posterior no deberá:

* sustituir;
* eliminar;
* ni modificar automáticamente

las participaciones anteriores.

El conjunto del histórico deberá permitir reconstruir la evolución académica del Alumno antes y después del cambio de titulación.

**Clasificación:** requisito funcional directo.

---

#### RF-NOR-003 — Determinar el cumplimiento individual y temporal de requisitos

`RF-NOR-003` constituye un requisito funcional directo y nuclear de `PRC-009`.

Las condiciones cuya satisfacción resulte necesaria para permitir el cambio deberán comprobarse individualmente respecto del Alumno y del nuevo contexto.

Cuando un `Prerrequisito` deba encontrarse satisfecho antes de un momento determinado deberán considerarse:

* requisito aplicable;
* Alumno;
* contexto académico;
* momento exigido;
* Normativa;
* Fechas funcionales;
* y evidencia necesaria.

La definición de una condición y su cumplimiento individual deberán mantenerse diferenciados.

Las condiciones cuya satisfacción solo corresponda a fases posteriores no deberán anticiparse indebidamente como condición de acceso.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-ALU-005 — Acreditar titulaciones previas y diferenciar información declarada

`RF-ALU-005` constituye un requisito funcional directo condicionado de `PRC-009` cuando una titulación previa resulte necesaria para:

* permitir el acceso;
* satisfacer un `Prerrequisito`;
* o justificar otra condición exigible en el momento del cambio.

La acreditación podrá utilizar:

* histórico válido conservado por FAVM;
* Documento;
* evidencia externa válida;
* u otro mecanismo admitido.

La información académica meramente declarada no deberá considerarse automáticamente acreditada cuando resulte necesaria evidencia formal.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-PRA-007 — Conservar y reevaluar antecedentes prácticos ante cambios de contexto

`RF-PRA-007` constituye un requisito funcional directo condicionado de `PRC-009` cuando existan realizaciones prácticas o antecedentes prácticos anteriores.

El cambio de titulación deberá conservar:

* `AlumnoActaPractica`;
* realizaciones prácticas anteriores;
* y demás antecedentes prácticos históricos.

Cuando dichos antecedentes pretendan utilizarse respecto del nuevo Titulo deberá comprobarse nuevamente:

* su validez;
* su aplicabilidad;
* su vigencia cuando corresponda;
* y la necesidad de reconocimiento.

La conservación histórica de una Practica no deberá implicar su reconocimiento automático en el nuevo contexto.

No deberá duplicarse ni transformar la realización original para representar su utilización posterior.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-NOR-001 — Determinar la Normativa aplicable

`RF-NOR-001` constituye un requisito funcional directo condicionado de `PRC-009`.

Cuando las condiciones del cambio dependan de Normativa deberá determinarse la disposición aplicable atendiendo, cuando corresponda, a:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional;
* y Fecha relevante.

La mera existencia de una disposición no deberá implicar su aplicabilidad.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-NOR-002 — Conservar el contexto normativo histórico

`RF-NOR-002` constituye un requisito funcional directo condicionado de `PRC-009`.

Cuando una condición, decisión o requisito relevante para el cambio dependa de Normativa deberá conservarse o poder reconstruirse qué contexto normativo justificó:

* la condición;
* su aplicabilidad;
* la comprobación realizada;
* o la decisión adoptada.

Los cambios normativos posteriores no deberán modificar automáticamente el significado histórico de un cambio de titulación ya producido.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` constituye un requisito funcional directo de `PRC-009`.

Las Fechas necesarias para interpretar el cambio deberán representarse mediante `Fecha`.

Podrán resultar relevantes, cuando corresponda:

* Fecha de solicitud;
* Fecha de decisión;
* Fecha de efectividad;
* Fecha de incorporación al nuevo contexto;
* Fecha de cumplimiento de un `Prerrequisito`;
* Fecha del antecedente;
* Fecha de reconocimiento;
* Fecha de acreditación;
* y Fecha de vigencia.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

**Clasificación:** requisito funcional directo.

---

#### RF-ECO-008 — Gestionar las consecuencias económicas de un cambio de titulación

`RF-ECO-008` constituye un requisito funcional directo condicionado de `PRC-009` cuando el cambio de titulación modifique las obligaciones económicas correspondientes al `AlumnoActa` o al nuevo contexto formativo.

Deberán poder determinarse y conservarse las diferencias económicas aplicables.

Las consecuencias económicas deberán:

* mantenerse relacionadas con el cambio cuando dicha relación resulte necesaria;
* representarse mediante los conceptos económicos correspondientes;
* y conservar el histórico económico anterior.

No deberán modificarse retroactivamente:

* `ObligacionEconomica`;
* Pagos;
* `ApunteContable`;
* `ApunteCausante`;
* ni demás hechos económicos de la titulación anterior

para representar las consecuencias del nuevo contexto.

Cambio académico y consecuencia económica deberán mantenerse como hechos funcionales relacionados pero diferentes.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` constituye un requisito funcional directo y nuclear de `PRC-009`.

El cambio deberá conservar suficiente información funcional para poder interpretar:

* contexto anterior;
* nuevo Titulo;
* condiciones aplicables;
* antecedentes;
* reconocimientos;
* Fechas;
* Normativa;
* y consecuencias del cambio

aunque posteriormente cambien otros elementos relacionados.

La reconstrucción histórica no deberá depender exclusivamente de `Auditoria`.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-AUD-003 — Conservar la relación entre antecedente y resultado funcional

`RF-AUD-003` constituye un requisito funcional directo y nuclear de `PRC-009`.

Cuando un antecedente del contexto anterior produzca una consecuencia dentro del nuevo contexto deberá conservarse la relación necesaria entre:

* antecedente de origen;
* y elemento, cumplimiento o situación resultante.

La procedencia no deberá reconstruirse posteriormente únicamente mediante coincidencias de datos actuales.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-AUD-004 — Conservar evidencia suficiente del cumplimiento de requisitos

`RF-AUD-004` constituye un requisito funcional directo condicionado de `PRC-009`.

Cuando el cumplimiento de una condición resulte necesario para permitir el cambio deberá poder determinarse qué evidencia justificó dicha decisión.

La evidencia podrá corresponder, según el caso, a:

* titulación previa;
* Documento;
* Resultado;
* reconocimiento;
* antecedente válido;
* evidencia interna;
* u otro mecanismo admitido.

`Auditoria` no deberá utilizarse como sustituto de la evidencia funcional necesaria.

**Clasificación:** requisito funcional directo condicionado.

---

### 11.2. Requisitos funcionales contextuales

#### RF-TIT-001 — Definir las condiciones generales de obtención de un Titulo

`RF-TIT-001` constituye un requisito funcional contextual para `PRC-009`.

Las condiciones generales necesarias para obtener el nuevo Titulo deberán encontrarse previamente definidas.

`PRC-009` deberá utilizarlas para interpretar el nuevo contexto, pero no deberá:

* crearlas;
* modificarlas;
* ni redefinirlas para permitir el cambio.

**Clasificación:** requisito funcional contextual.

---

#### RF-TIT-002 — Definir prerrequisitos para la obtención de un Titulo

`RF-TIT-002` constituye un requisito funcional contextual para `PRC-009`.

Los Prerrequisitos deberán encontrarse definidos como parte de las condiciones generales del nuevo Titulo.

`PRC-009` deberá comprobar su cumplimiento cuando resulte exigible para efectuar el cambio, pero no deberá modificar su definición general.

**Clasificación:** requisito funcional contextual.

---

#### RF-TIT-003 — Mantener la evolución de las condiciones de un Titulo

`RF-TIT-003` constituye un requisito funcional contextual para `PRC-009`.

Las condiciones del nuevo Titulo podrán haber evolucionado conforme a:

* Normativa;
* vigencia;
* ámbito;
* u otras fuentes funcionales.

`PRC-009` deberá utilizar las condiciones que resulten aplicables al contexto correspondiente sin reinterpretar retroactivamente contextos académicos anteriores.

**Clasificación:** requisito funcional contextual.

---

#### RF-ALU-004 — Reconocer antecedentes válidos conservando su procedencia

`RF-ALU-004` constituye un requisito funcional contextual para `PRC-009`.

Un antecedente anterior solo podrá utilizarse para satisfacer una condición del nuevo Titulo cuando:

* continúe siendo válido;
* resulte aplicable;
* y sea reconocido expresamente cuando resulte necesario.

`PRC-009` deberá identificar la necesidad de reconocimiento y utilizar los reconocimientos existentes, pero no deberá sustituir `PRC-005`.

**Clasificación:** requisito funcional contextual.

---

#### RF-ALU-006 — Determinar la situación académica final de un AlumnoActa

`RF-ALU-006` constituye un requisito funcional contextual para `PRC-009`.

Una vez constituido el nuevo contexto deberá determinarse la situación académica correspondiente conforme al conjunto de condiciones realmente aplicables.

La situación académica anterior no deberá copiarse automáticamente.

`PRC-009` establece el cambio de contexto, pero la determinación académica completa pertenece al proceso correspondiente.

**Clasificación:** requisito funcional contextual.

---

#### RF-DOC-003 — Determinar la evidencia necesaria para acreditar un requisito

`RF-DOC-003` constituye un requisito funcional contextual para `PRC-009`.

Cuando una condición de acceso o un `Prerrequisito` requiera evidencia documental deberá utilizarse la evidencia exigible.

`PRC-009` podrá utilizar dicha evidencia para comprobar el cumplimiento, pero no deberá sustituir el proceso especializado de acreditación cuando resulte necesario.

**Clasificación:** requisito funcional contextual.

---

#### RF-DOC-004 — Validar la vigencia de una acreditación documental

`RF-DOC-004` constituye un requisito funcional contextual para `PRC-009`.

Cuando una acreditación esté sometida a vigencia deberá comprobarse que continúa siendo válida en el momento en que resulte exigible para el cambio.

**Clasificación:** requisito funcional contextual.

---

#### RF-SEG-001 — Determinar la autorización efectiva

`RF-SEG-001` constituye un requisito funcional transversal y contextual para `PRC-009`.

Cuando solicitar, autorizar, ejecutar o consolidar el cambio constituya una operación protegida deberá comprobarse la autorización efectiva del Usuario correspondiente.

La autorización técnica y el cumplimiento académico deberán mantenerse diferenciados.

**Clasificación:** requisito funcional transversal y contextual.

---

### 11.3. Requisitos fuera de la trazabilidad directa

No deberán considerarse requisitos funcionales directos de `PRC-009` aquellos cuyo objeto principal sea:

* definir las condiciones generales del Titulo;
* definir los Prerrequisitos generales;
* preparar una Acta;
* realizar una incorporación ordinaria;
* ejecutar un traslado entre Actas;
* realizar una Practica;
* generar un Resultado;
* gestionar una convocatoria de Examen;
* reconocer antecedentes como proceso especializado;
* obtener o gestionar evidencia como proceso especializado;
* determinar completamente la situación académica posterior;
* gestionar completamente ObligacionesEconomicas y Pagos;
* gestionar planificación;
* gestionar recursos;
* gestionar comunicaciones;
* emitir el Titulo;
* ni cerrar una Acta.

`PRC-009` podrá provocar o consumir hechos de dichos ámbitos cuando resulten necesarios, pero no deberá asumir sus procesos completos.

---

### 11.4. Síntesis de trazabilidad funcional directa

La revisión inicial de `RF-000` determina como requisitos funcionales directos de `PRC-009`:

| Requisito | Función dentro de `PRC-009` |
| -------------- | ------------------------------------------------------------------------ |
| `RF-ALU-003` | Gestionar el cambio hacia un Titulo diferente |
| `RF-ALU-001` | Conservar independientes las participaciones y el historial del Alumno |
| `RF-NOR-003` | Comprobar individual y temporalmente las condiciones exigibles |
| `RF-ALU-005` | Acreditar titulaciones previas cuando resulte necesario |
| `RF-NOR-001` | Determinar la Normativa aplicable |
| `RF-NOR-002` | Conservar el contexto normativo histórico |
| `RF-CAL-001` | Representar las Fechas funcionales |
| `RF-AUD-001` | Conservar el significado histórico independientemente de Auditoria |
| `RF-AUD-003` | Conservar la relación entre antecedente y consecuencia posterior |
| `RF-AUD-004` | Conservar evidencia suficiente del cumplimiento |
| `RF-PRA-007` | Conservar y reevaluar los antecedentes prácticos ante el cambio |
| `RF-ECO-008` | Gestionar las consecuencias económicas cuando existan |

Se determinan:

**12 requisitos funcionales directos.**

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

---

### 11.5. Criterio de frontera funcional

La trazabilidad de `PRC-009` deberá interpretarse conforme al siguiente principio:

**PRC-009 cambia el contexto académico hacia un Titulo diferente y comprueba las condiciones necesarias para efectuar dicho cambio; no redefine el nuevo Titulo ni convierte automáticamente los hechos anteriores en cumplimiento dentro del nuevo contexto.**

Por tanto:

* cambio de titulación no equivale a traslado;
* cambio de titulación no equivale a incorporación ordinaria;
* condición definida no equivale a condición satisfecha;
* requisito satisfecho anteriormente no equivale automáticamente a requisito satisfecho en el nuevo Titulo;
* antecedente válido no equivale automáticamente a antecedente aplicable;
* antecedente aplicable no equivale automáticamente a antecedente reconocido;
* reconocimiento no equivale a cambio de titulación;
* titulación declarada no equivale a titulación acreditada;
* Practica anterior no equivale a nueva realización;
* Resultado anterior no equivale a Resultado obtenido en el nuevo contexto;
* situación académica anterior no equivale a situación académica posterior;
* y Auditoria no sustituye el histórico funcional.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas de negocio directas

#### RN-ALU-006 — Cambio de titulación

`RN-ALU-006` constituye la regla de negocio directa y nuclear de `PRC-009`.

Un cambio de titulación deberá mantenerse diferenciado de:

* traslado entre Actas correspondientes al mismo Titulo;
* incorporación ordinaria;
* y cualquier otra modificación de contexto.

Cuando el Alumno pase a un Titulo diferente deberá utilizarse el proceso específico de cambio de titulación.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ALU-007 — Revisión de condiciones ante cambio de titulación

`RN-ALU-007` constituye la regla de negocio directa y nuclear de `PRC-009`.

Cuando un Alumno cambie de titulación deberán comprobarse las condiciones aplicables al nuevo Titulo.

Deberán revisarse especialmente:

* acceso;
* Prerrequisitos;
* condiciones de obtención;
* y demás requisitos del nuevo contexto.

Los requisitos satisfechos en la titulación anterior no deberán considerarse automáticamente satisfechos para la nueva.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-TIT-002 — Condiciones aplicables según el Titulo

`RN-TIT-002` constituye una regla de negocio directa y nuclear de `PRC-009`.

No todos los Títulos deberán exigir las mismas condiciones.

El cambio deberá interpretarse conforme al nuevo Titulo y a las condiciones que realmente le resulten aplicables.

No deberán presumirse requisitos por analogía con la titulación anterior.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ALU-001 — Participación mediante AlumnoActa

`RN-ALU-001` constituye una regla de negocio directa condicionada de `PRC-009`.

Cuando el cambio produzca participación en una Acta correspondiente al nuevo Titulo deberá existir un `AlumnoActa` propio para dicha participación.

No deberá reutilizarse un `AlumnoActa` anterior para representar el nuevo contexto.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-ALU-002 — Independencia de las participaciones

`RN-ALU-002` constituye una regla de negocio directa de `PRC-009`.

Las distintas participaciones académicas del Alumno deberán mantenerse de forma independiente.

La nueva participación no deberá sustituir ni modificar automáticamente las anteriores.

**Clasificación:** regla de negocio directa.

---

#### RN-ALU-003 — Conservación del historial académico

`RN-ALU-003` constituye una regla de negocio directa de `PRC-009`.

La trayectoria previa y posterior al cambio deberá poder reconstruirse mediante:

* `Alumno`;
* `AlumnoActa`;
* antecedentes;
* reconocimientos;
* y demás hechos académicos conservados.

**Clasificación:** regla de negocio directa.

---

#### RN-NOR-005 — Cumplimiento individual de requisitos

`RN-NOR-005` constituye una regla de negocio directa y nuclear de `PRC-009`.

El cumplimiento de las condiciones necesarias para efectuar el cambio deberá determinarse individualmente para el Alumno correspondiente.

La existencia general de un requisito en el nuevo Titulo no deberá implicar por sí misma que el Alumno lo haya satisfecho.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-NOR-008 — Cumplimiento temporal de prerrequisitos

`RN-NOR-008` constituye una regla de negocio directa condicionada de `PRC-009`.

Cuando un `Prerrequisito` deba encontrarse satisfecho antes de un momento determinado deberá comprobarse su cumplimiento dentro del límite temporal exigido.

La Fecha posterior de:

* reconocimiento;
* acreditación;
* comprobación;
* o cambio de titulación

no deberá modificar retroactivamente el momento real en que se produjo el antecedente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-ALU-010 — Acreditación de titulaciones previas

`RN-ALU-010` constituye una regla de negocio directa condicionada de `PRC-009`.

Cuando una titulación previa resulte necesaria para permitir el cambio o satisfacer un `Prerrequisito` deberá encontrarse acreditada mediante el mecanismo admitido.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-ALU-011 — Información académica declarada no equivale a acreditación

`RN-ALU-011` constituye una regla de negocio directa condicionada de `PRC-009`.

La información académica declarada por el Alumno no deberá considerarse automáticamente acreditada cuando sea necesario demostrar formalmente una condición de acceso o un `Prerrequisito`.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-001 — Identificación de la Normativa aplicable

`RN-NOR-001` constituye una regla de negocio directa condicionada de `PRC-009`.

Cuando una condición del cambio dependa de Normativa deberá determinarse la disposición aplicable.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-002 — Aplicación de Normativa según vigencia y ámbito

`RN-NOR-002` constituye una regla de negocio directa condicionada de `PRC-009`.

Una disposición solo deberá utilizarse cuando corresponda a la vigencia y ámbito aplicables al cambio y a la condición examinada.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-003 — Conservación de la referencia normativa

`RN-NOR-003` constituye una regla de negocio directa condicionada de `PRC-009`.

Cuando una condición o decisión del cambio dependa de Normativa deberá conservarse o poder reconstruirse la referencia necesaria para conocer qué disposición la justificó.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-004 — No retroactividad automática de cambios normativos

`RN-NOR-004` constituye una regla de negocio directa condicionada de `PRC-009`.

Los cambios posteriores de Normativa no deberán modificar automáticamente:

* el cambio histórico;
* las condiciones aplicadas;
* los antecedentes utilizados;
* ni el significado del contexto ya constituido.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CAL-001 — Conservación de Fechas funcionales

`RN-CAL-001` constituye una regla de negocio directa de `PRC-009`.

Las Fechas necesarias para interpretar el cambio y el cumplimiento de sus condiciones deberán conservarse conforme a su significado funcional.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica

`RN-CAL-002` constituye una regla de negocio directa de `PRC-009`.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales correspondientes a:

* antecedentes;
* Prerrequisitos;
* acreditaciones;
* reconocimientos;
* efectividad del cambio;
* ni otros hechos relevantes.

**Clasificación:** regla de negocio directa.

---

#### RN-AUD-001 — Conservación del histórico funcional

`RN-AUD-001` constituye una regla de negocio directa y nuclear de `PRC-009`.

El cambio deberá conservar suficiente información para interpretar posteriormente:

* contexto anterior;
* nuevo Titulo;
* condiciones aplicadas;
* antecedentes;
* reconocimientos;
* Fechas;
* Normativa;
* y consecuencias producidas.

Los cambios posteriores no deberán modificar automáticamente su significado histórico.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

`RN-AUD-002` constituye una regla de negocio directa y nuclear de `PRC-009`.

La reconstrucción del cambio no deberá depender exclusivamente de `Auditoria`.

Los conceptos funcionales del dominio deberán conservar información suficiente para interpretar el recorrido académico.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-005 — Conservación de origen y destino funcional

`RN-AUD-005` constituye una regla de negocio directa y nuclear de `PRC-009`.

Cuando el cambio produzca un nuevo contexto o una consecuencia a partir de antecedentes anteriores deberá conservarse la relación necesaria para identificar:

* origen funcional;
* y situación o elemento resultante.

La procedencia no deberá inferirse únicamente a partir del estado actual.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-006 — Trazabilidad de requisitos satisfechos

`RN-AUD-006` constituye una regla de negocio directa condicionada de `PRC-009`.

Cuando una condición necesaria para efectuar el cambio se considere satisfecha deberá poder determinarse cómo y mediante qué evidencia se justificó.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-PRA-008 — Prácticas ante traslado o cambio de titulación

`RN-PRA-008` constituye una regla de negocio directa condicionada de `PRC-009` cuando existan prácticas o antecedentes prácticos anteriores.

El cambio de titulación no deberá eliminar:

* `AlumnoActaPractica`;
* ni demás antecedentes académicos prácticos obtenidos anteriormente.

La posible utilización de dichos antecedentes para satisfacer nuevos `TituloPractica` deberá determinarse mediante las reglas de reconocimiento aplicables.

La conservación del antecedente y su utilización posterior deberán mantenerse diferenciadas.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-ECO-010 — Efectos económicos del cambio de titulación

`RN-ECO-010` constituye una regla de negocio directa condicionada de `PRC-009`.

Cuando un cambio de titulación modifique las obligaciones económicas aplicables al `AlumnoActa` o al nuevo contexto formativo deberán reflejarse las diferencias correspondientes.

Las consecuencias económicas no deberán alterar retroactivamente los hechos económicos anteriores.

Deberán mantenerse diferenciados:

* cambio de titulación;
* nueva consecuencia económica;
* `ObligacionEconomica`;
* Pago;
* `ApunteContable`;
* `ApunteCausante`;
* e histórico económico anterior.

**Clasificación:** regla de negocio directa condicionada.

---

### 12.2. Reglas de negocio contextuales

#### RN-TIT-001 — Condiciones generales de obtención

`RN-TIT-001` constituye una regla de negocio contextual para `PRC-009`.

Las condiciones generales necesarias para obtener un Titulo pertenecen al propio Titulo.

`PRC-009` deberá utilizarlas, pero no definirlas ni modificarlas.

**Clasificación:** regla de negocio contextual.

---

#### RN-TIT-003 — Prerrequisitos del Titulo

`RN-TIT-003` constituye una regla de negocio contextual para `PRC-009`.

Los Prerrequisitos deberán encontrarse previamente definidos como parte de las condiciones aplicables al nuevo Titulo.

La definición general deberá mantenerse diferenciada de:

* su aplicabilidad;
* su cumplimiento individual;
* y su acreditación.

**Clasificación:** regla de negocio contextual.

---

#### RN-TIT-004 — Evolución de las condiciones del Titulo

`RN-TIT-004` constituye una regla de negocio contextual para `PRC-009`.

Las condiciones del nuevo Titulo podrán evolucionar conforme a Normativa, vigencia y ámbito.

`PRC-009` deberá utilizar las condiciones aplicables al momento correspondiente sin modificar las condiciones históricas de contextos anteriores.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-008 — Reconocimiento de antecedentes del Alumno

`RN-ALU-008` constituye una regla de negocio contextual para `PRC-009`.

Un antecedente anterior solo podrá utilizarse para cumplir una condición del nuevo Titulo cuando:

* continúe siendo válido;
* resulte aplicable;
* y sea reconocido expresamente cuando corresponda.

`PRC-009` no deberá generar automáticamente dicho reconocimiento.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-009 — Conservación de la procedencia del reconocimiento

`RN-ALU-009` constituye una regla de negocio contextual para `PRC-009`.

Cuando una condición del nuevo Titulo sea satisfecha mediante reconocimiento deberá poder determinarse el antecedente del que procede.

**Clasificación:** regla de negocio contextual.

---

#### RN-PRA-006 — Reconocimiento de una realización anterior

`RN-PRA-006` constituye una regla de negocio contextual para `PRC-009`.

Una Practica anterior únicamente podrá producir efectos respecto del nuevo Titulo cuando:

* continúe siendo válida;
* resulte aplicable;
* y sea reconocida cuando corresponda.

**Clasificación:** regla de negocio contextual.

---

#### RN-PRA-007 — Trazabilidad del reconocimiento de Practica

`RN-PRA-007` constituye una regla de negocio contextual para `PRC-009`.

Cuando una Practica anterior se utilice para satisfacer un `TituloPractica` del nuevo contexto deberá conservarse la relación con el antecedente que justificó el reconocimiento.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-012 — Determinación de la situación académica final

`RN-ALU-012` constituye una regla de negocio contextual para `PRC-009`.

El nuevo `AlumnoActa` deberá disponer de su propia situación académica conforme a las condiciones que realmente le resulten aplicables.

La situación anterior no deberá copiarse automáticamente.

**Clasificación:** regla de negocio contextual.

---

#### RN-DOC-003 — Acreditación documental de requisito

`RN-DOC-003` constituye una regla de negocio contextual para `PRC-009`.

Cuando una condición necesaria para efectuar el cambio requiera evidencia documental deberá disponerse del Documento exigible o de otra evidencia válida.

**Clasificación:** regla de negocio contextual.

---

#### RN-DOC-006 — Vigencia documental

`RN-DOC-006` constituye una regla de negocio contextual para `PRC-009`.

Cuando un Documento o acreditación esté sometido a vigencia deberá comprobarse que continúa siendo válido en el momento en que resulte exigible.

**Clasificación:** regla de negocio contextual.

---

#### RN-AUD-007 — Trazabilidad de reconocimientos

`RN-AUD-007` constituye una regla de negocio contextual para `PRC-009`.

Todo reconocimiento utilizado deberá conservar la relación con el antecedente que lo justifica.

**Clasificación:** regla de negocio contextual.

---

#### RN-SEG-001 — Autorización efectiva

`RN-SEG-001` constituye una regla de negocio transversal y contextual para `PRC-009`.

Cuando una actuación del cambio esté protegida deberá comprobarse la autorización efectiva del Usuario correspondiente.

La autorización técnica no deberá sustituir el cumplimiento académico de las condiciones exigibles.

**Clasificación:** regla de negocio transversal y contextual.

---

### 12.3. Reglas fuera de la trazabilidad directa

No deberán considerarse reglas directas de `PRC-009` aquellas cuyo objeto principal sea:

* definir las condiciones generales del Titulo;
* crear o modificar Prerrequisitos generales;
* realizar prácticas;
* evaluar actividades;
* gestionar convocatorias;
* crear reconocimientos como proceso especializado;
* gestionar evidencia documental como proceso especializado;
* determinar completamente la situación académica;
* ejecutar un traslado entre Actas;
* gestionar completamente obligaciones económicas;
* gestionar planificación;
* recursos;
* comunicaciones;
* emisión del Titulo;
* ni cierre del Acta.

La relación con dichos ámbitos deberá limitarse a las necesidades funcionales derivadas del cambio de titulación.

---

### 12.4. Síntesis de reglas de negocio directas

La revisión inicial de `DOM-002` determina como reglas de negocio directas de `PRC-009`:

| Regla | Función dentro de `PRC-009` |
| -------------- | ------------------------------------------------------------------ |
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
| `RN-PRA-008` | Conservar y reevaluar prácticas anteriores ante el cambio |
| `RN-ECO-010` | Gestionar los efectos económicos del cambio |

Se determinan:

**22 reglas de negocio directas.**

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

---

### 12.5. Criterio de frontera de las reglas de negocio

Las reglas de `PRC-009` deberán interpretarse conforme al siguiente principio:

**el cambio de titulación establece un nuevo contexto académico gobernado por las condiciones del nuevo Titulo, conservando íntegramente la trayectoria anterior y reutilizando hechos previos únicamente mediante las reglas de validez, aplicabilidad, acreditación y reconocimiento correspondientes.**

Por tanto:

* el nuevo Titulo deberá ser diferente del anterior;
* las condiciones del nuevo Titulo deberán comprobarse expresamente;
* los Prerrequisitos deberán interpretarse conforme al nuevo contexto;
* la satisfacción anterior no deberá heredarse automáticamente;
* una nueva participación deberá conservar identidad propia;
* el contexto anterior deberá permanecer histórico;
* antecedente no equivale a reconocimiento;
* reconocimiento no equivale a cumplimiento general;
* titulación declarada no equivale a titulación acreditada;
* Practica histórica no equivale a nueva realización;
* Resultado histórico no equivale a Resultado del nuevo Titulo;
* condición de obtención futura no equivale necesariamente a condición de acceso inmediata;
* situación académica anterior no equivale a situación académica del nuevo contexto;
* y `Auditoria` no sustituye la trazabilidad funcional del cambio.

---

## 13. Procesos relacionados

### 13.1. PRC-001 — Gestionar las condiciones de un Titulo

`PRC-001` define, revisa y conserva las condiciones generales correspondientes a cada Titulo.

`PRC-009` deberá utilizar las condiciones previamente definidas para el nuevo Titulo con el fin de determinar:

* condiciones de acceso;
* Prerrequisitos;
* condiciones de obtención;
* prácticas;
* Examen;
* requisitos documentales;
* requisitos temporales;
* y demás condiciones aplicables.

`PRC-009` no deberá:

* crear las condiciones generales del nuevo Titulo;
* modificarlas;
* eliminar requisitos;
* reducir mínimos obligatorios;
* ni redefinirlas para permitir un cambio concreto.

La definición general de las condiciones y su cumplimiento individual deberán mantenerse diferenciados.

---

### 13.2. PRC-003 — Incorporar un Alumno a un Acta

Cuando el cambio de titulación produzca una nueva participación del Alumno en una Acta correspondiente al nuevo Titulo deberá existir un `AlumnoActa` propio para dicha participación.

`PRC-003` establece la constitución ordinaria de una participación mediante `AlumnoActa`.

Sin embargo, deberán mantenerse diferenciados:

* la decisión funcional de cambiar de titulación;
* y la constitución de la participación concreta dentro de una Acta.

`PRC-003` no deberá sustituir a `PRC-009` cuando el hecho funcional que se pretende representar sea el paso a una titulación diferente.

`PRC-009` no deberá representar el cambio modificando retroactivamente un `AlumnoActa` anterior.

---

### 13.3. PRC-005 — Reconocer antecedentes académicos

Los hechos pertenecientes al contexto académico anterior podrán resultar relevantes respecto del nuevo Titulo.

Cuando uno de dichos antecedentes deba utilizarse para satisfacer una condición posterior y resulte necesario reconocimiento deberá utilizarse `PRC-005`.

`PRC-009` deberá poder:

* identificar antecedentes potencialmente relevantes;
* comprobar su validez;
* comprobar su aplicabilidad;
* determinar cuándo resulta necesario reconocimiento;
* y utilizar reconocimientos válidos ya existentes.

No deberá:

* presumir reconocimientos;
* generarlos por semejanza;
* ni convertir automáticamente un antecedente anterior en cumplimiento dentro del nuevo contexto.

---

### 13.4. PRC-007 — Determinar la situación académica de un AlumnoActa

La situación académica correspondiente al contexto anterior deberá conservarse dentro de su significado histórico.

Una vez constituido un nuevo `AlumnoActa` deberá determinarse su propia situación académica conforme a las condiciones que realmente le resulten aplicables.

Los antecedentes anteriores únicamente deberán contribuir a dicha determinación cuando:

* continúen siendo válidos;
* resulten aplicables;
* estén acreditados cuando corresponda;
* y hayan sido reconocidos cuando resulte necesario.

`PRC-009` no deberá copiar automáticamente la situación académica anterior.

---

### 13.5. PRC-008 — Trasladar un Alumno entre Actas

`PRC-008` y `PRC-009` deberán mantenerse claramente diferenciados.

`PRC-008`

→ representa el traslado entre Actas dentro del mismo Titulo.

`PRC-009`

→ representa el paso hacia un Titulo diferente.

Cuando el nuevo contexto corresponda al mismo Titulo deberá evaluarse la utilización de `PRC-008`.

Cuando corresponda a una titulación diferente deberá utilizarse `PRC-009`.

`AlumnoActaTraslado` no deberá utilizarse como sustituto conceptual de un cambio de titulación.

---

### 13.6. PRC-013 — Acreditar un requisito mediante evidencia

Cuando una condición necesaria para efectuar el cambio requiera evidencia deberá utilizarse `PRC-013` cuando la obtención, comprobación o conservación de dicha evidencia constituya un proceso funcional independiente.

Podrá resultar necesario acreditar, entre otros:

* titulación previa;
* Prerrequisito;
* requisito documental;
* antecedente externo;
* u otra condición exigible.

`PRC-009` podrá utilizar la acreditación válida resultante para decidir sobre el cambio.

Acreditación, reconocimiento y cumplimiento deberán mantenerse diferenciados.

---

### 13.7. PRC-015 — Gestionar obligaciones económicas y Pagos

Cuando el cambio de titulación produzca consecuencias económicas deberán gestionarse mediante el proceso económico correspondiente.

Los hechos económicos pertenecientes al contexto anterior deberán conservarse históricamente.

No deberán modificarse retroactivamente:

* `ObligacionEconomica`;
* Pagos;
* `ApunteContable`;
* `ApunteCausante`;
* ni demás hechos económicos anteriores

para representar el nuevo contexto.

Cuando existan nuevas consecuencias económicas deberán conservarse mediante los conceptos correspondientes y mantener la trazabilidad necesaria con el hecho que las origine.

`PRC-009` deberá limitarse a identificar la existencia de dichas consecuencias cuando resulten derivadas del cambio.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio general

El cambio de titulación deberá conservar suficiente información funcional para poder reconstruir posteriormente:

* qué Alumno cambió de titulación;
* cuál era el Titulo anterior;
* cuál fue el nuevo Titulo;
* qué contexto académico existía anteriormente;
* qué nuevo contexto se constituyó;
* qué condiciones fueron comprobadas;
* qué Prerrequisitos resultaban exigibles;
* qué antecedentes fueron considerados;
* cuáles resultaron válidos;
* cuáles resultaron aplicables;
* cuáles fueron reconocidos;
* qué acreditaciones se utilizaron;
* qué Fechas fueron relevantes;
* qué Normativa resultaba aplicable;
* y qué consecuencias se produjeron.

---

### 14.2. Alumno

El Alumno deberá permanecer como identidad común entre el contexto anterior y el posterior.

El cambio de titulación no deberá crear una nueva identidad académica.

Su trayectoria deberá poder reconstruirse mediante las distintas participaciones y hechos funcionales conservados.

---

### 14.3. Titulo anterior

El Titulo anterior deberá conservarse como parte del contexto histórico.

Deberá poder determinarse posteriormente:

* qué condiciones le correspondían;
* qué Prerrequisitos existían;
* qué prácticas fueron realizadas;
* qué Resultados se obtuvieron;
* qué requisitos se satisficieron;
* y cuál era la situación académica del Alumno dentro de dicho contexto.

El cambio no deberá modificar estos hechos para adaptarlos al nuevo Titulo.

---

### 14.4. Nuevo Titulo

Deberá poder determinarse qué Titulo constituyó el nuevo contexto académico.

Las condiciones utilizadas para decidir y desarrollar el cambio deberán corresponder al nuevo Titulo y al contexto temporal y normativo aplicable.

No deberá reconstruirse el cambio posteriormente aplicando únicamente las condiciones actuales si estas han evolucionado.

---

### 14.5. Participaciones mediante AlumnoActa

Cuando existan participaciones anteriores deberán mantenerse mediante sus propios `AlumnoActa`.

Cuando el cambio origine una nueva participación deberá existir un `AlumnoActa` propio para el nuevo contexto.

La participación nueva no deberá:

* eliminar;
* sustituir;
* ni modificar automáticamente

las participaciones anteriores.

---

### 14.6. Condiciones de acceso

Cuando el cambio dependa de condiciones de acceso deberá poder reconstruirse:

* qué condiciones resultaban exigibles;
* por qué resultaban aplicables;
* qué hechos permitieron comprobarlas;
* y cuál fue el resultado de dicha comprobación.

Las condiciones de acceso deberán mantenerse diferenciadas de las condiciones cuya satisfacción corresponda a fases posteriores del nuevo recorrido académico.

---

### 14.7. Prerrequisitos

Cuando exista un `Prerrequisito` deberá poder determinarse:

* cuál era su definición;
* si resultaba aplicable;
* qué antecedente permitía acreditar su cumplimiento;
* cuándo se produjo dicho antecedente;
* qué evidencia se utilizó;
* y qué reconocimiento existió cuando correspondiera.

La Fecha del cambio no deberá sustituir la Fecha real en la que se produjo el antecedente.

---

### 14.8. Antecedentes académicos

Los antecedentes deberán conservar su contexto de origen.

Deberá poder diferenciarse entre:

* antecedente existente;
* antecedente válido;
* antecedente aplicable;
* antecedente acreditado cuando corresponda;
* antecedente reconocido;
* y consecuencia producida dentro del nuevo contexto.

La existencia histórica del antecedente no deberá transformarse automáticamente en cumplimiento.

---

### 14.9. Reconocimientos

Cuando un hecho anterior produzca efectos en el nuevo Titulo mediante reconocimiento deberá poder determinarse:

* qué antecedente fue utilizado;
* qué reconocimiento se realizó;
* para qué finalidad;
* qué condición resultó afectada;
* y qué evidencia justificó la decisión cuando correspondiera.

La procedencia del reconocimiento deberá conservarse.

---

### 14.10. Prácticas

Las prácticas anteriores deberán permanecer en el contexto en el que realmente fueron realizadas.

Cuando una Practica anterior produzca efectos respecto de un `TituloPractica` del nuevo Titulo deberá poder determinarse:

* cuál fue la realización histórica;
* qué condición posterior se pretendía satisfacer;
* si continuaba siendo válida;
* si resultaba aplicable;
* y qué reconocimiento permitió su utilización cuando fuese necesario.

No deberá duplicarse la realización histórica.

---

### 14.11. Resultados

Los Resultados anteriores deberán conservar:

* actividad;
* estructura;
* valor;
* Fecha;
* `AlumnoActa`;
* y contexto académico

en el que fueron producidos.

Cuando un Resultado anterior produzca efectos en el nuevo contexto deberá poder determinarse mediante qué regla, reconocimiento o mecanismo resultó aplicable.

No deberá modificarse para aparentar que fue obtenido dentro del nuevo Titulo.

---

### 14.12. Titulaciones previas y acreditaciones

Cuando una titulación previa resulte necesaria deberá poder determinarse:

* qué titulación se utilizó;
* qué condición permitía satisfacer;
* qué evidencia la acreditó;
* cuándo resultaba válida;
* y cuál era su procedencia.

Deberá mantenerse diferenciada la información declarada de la información acreditada.

---

### 14.13. Documentos

Los Documentos utilizados deberán conservar su procedencia y significado.

Cuando un Documento resulte relevante para el cambio deberá poder determinarse:

* qué Documento fue utilizado;
* qué condición justificaba;
* si se encontraba vigente;
* y para qué finalidad resultaba aplicable.

La utilización posterior no deberá modificar artificialmente su contexto histórico.

---

### 14.14. Fechas

Las Fechas funcionales deberán conservarse conforme a su significado.

Cuando corresponda deberán poder diferenciarse:

* Fecha del antecedente;
* Fecha de Practica;
* Fecha de Resultado;
* Fecha de acreditación;
* Fecha de reconocimiento;
* Fecha de solicitud;
* Fecha de decisión;
* Fecha de efectividad;
* Fecha de incorporación al nuevo contexto;
* y Fecha de vigencia normativa.

Las marcas temporales técnicas no deberán sustituir dichos hechos temporales.

---

### 14.15. Normativa

Cuando el cambio o alguna condición dependa de Normativa deberá poder determinarse qué disposición resultaba aplicable en el momento correspondiente.

Deberán conservarse o poder reconstruirse:

* vigencia;
* ámbito;
* condición afectada;
* y relación con la decisión adoptada.

Los cambios posteriores de Normativa no deberán modificar automáticamente el significado histórico del cambio.

---

### 14.16. Situación académica

La situación académica correspondiente al contexto anterior deberá conservarse.

El nuevo contexto deberá disponer de su propia determinación académica.

Deberá poder diferenciarse:

* situación académica anterior;
* cambio de titulación;
* antecedentes reconocidos;
* y situación académica posterior.

El cambio no deberá utilizarse para reescribir retroactivamente la situación anterior.

---

### 14.17. Consecuencias económicas

Cuando existan consecuencias económicas deberán mantenerse diferenciadas de los hechos anteriores.

Deberá poder determinarse:

* qué hechos económicos correspondían al contexto anterior;
* qué nuevos hechos fueron producidos;
* y cuál fue la relación funcional entre el cambio y dichas consecuencias cuando resulte necesaria.

No deberá modificarse el histórico económico anterior para representar el nuevo contexto.

---

### 14.18. Cambios sucesivos de titulación

Un Alumno podrá disponer de diferentes contextos académicos a lo largo de su trayectoria cuando las reglas aplicables lo permitan.

Cada cambio deberá conservar:

* contexto anterior;
* nuevo Titulo;
* condiciones comprobadas;
* antecedentes utilizados;
* Fechas;
* Normativa;
* y consecuencias propias.

Un cambio posterior no deberá eliminar ni sustituir el significado histórico de cambios anteriores.

La trayectoria completa deberá poder reconstruirse.

---

### 14.19. Cambios posteriores en las condiciones del Titulo

Los cambios posteriores en:

* Titulo;
* condiciones generales;
* Prerrequisitos;
* Normativa;
* Configuracion;
* o demás fuentes aplicables

no deberán modificar automáticamente el significado histórico de un cambio de titulación ya producido.

---

### 14.20. Auditoria

Las actuaciones relevantes podrán registrarse mediante `Auditoria` conforme a las reglas generales.

Sin embargo:

**Auditoria no sustituye el histórico funcional del cambio de titulación.**

La reconstrucción de:

* Titulo anterior;
* nuevo Titulo;
* condiciones;
* Prerrequisitos;
* antecedentes;
* reconocimientos;
* acreditaciones;
* Fechas;
* Normativa;
* ni consecuencias funcionales

deberá poder realizarse mediante los conceptos propios del dominio.

---

## 15. Resultado consolidado del proceso

`PRC-009` puede representarse mediante el siguiente recorrido:

`identificar Alumno`

→

`identificar contexto académico anterior`

→

`identificar Titulo anterior`

→

`identificar nuevo Titulo`

→

`comprobar que ambos Títulos son diferentes`

→

`determinar que la actuación corresponde a un cambio de titulación`

→

`identificar condiciones generales del nuevo Titulo`

→

`determinar condiciones de acceso aplicables`

→

`comprobar Prerrequisitos exigibles`

→

`determinar Normativa aplicable`

→

`identificar antecedentes académicos`

→

`comprobar validez`

→

`comprobar aplicabilidad`

→

`determinar necesidad de reconocimiento`

→

`utilizar reconocimientos válidos cuando correspondan`

→

`comprobar titulaciones previas y acreditaciones`

→

`revisar prácticas y Resultados anteriores cuando sean relevantes`

→

`determinar condiciones de obtención del nuevo Titulo`

→

`constituir o identificar nuevo contexto de participación cuando corresponda`

→

`conservar íntegramente el contexto anterior`

→

`determinar Fechas funcionales`

→

`comprobar evidencia y Documentos necesarios`

→

`determinar consecuencias económicas cuando existan`

→

`comprobar que se reúnen las condiciones necesarias para efectuar el cambio`

→

`consolidar el cambio de titulación`

→

`determinar posteriormente la situación académica del nuevo contexto`

→

`comprobar coherencia global`

→

`conservar trazabilidad e histórico funcional`

El resultado constituye:

**un cambio de titulación válido, individual, contextualizado y trazable mediante el que un Alumno pasa a un Titulo diferente después de comprobar las condiciones exigibles del nuevo contexto, conservando íntegramente la trayectoria anterior y utilizando antecedentes previos únicamente cuando resulten válidos, aplicables, acreditados y reconocidos cuando corresponda.**

El cambio podrá producir, cuando corresponda:

* nueva participación mediante `AlumnoActa`;
* utilización de antecedentes;
* reconocimientos;
* nuevas condiciones académicas;
* nueva situación académica;
* consecuencias documentales;
* consecuencias temporales;
* consecuencias económicas;
* y demás efectos funcionales derivados del nuevo contexto.

No constituye por sí mismo:

* modificación del Titulo anterior;
* modificación retroactiva de un `AlumnoActa`;
* traslado entre Actas del mismo Titulo;
* reconocimiento automático;
* nueva realización de una Practica anterior;
* nuevo Resultado académico;
* satisfacción automática de requisitos;
* copia de la situación académica anterior;
* acreditación automática de información declarada;
* Pago;
* `ObligacionEconomica`;
* emisión del Titulo;
* ni cierre de una Acta.

---

## 16. Referencias

### 16.1. Documentos de procesos

* `PRC-000 — Marco y Catálogo de Procesos`.
* `PRC-001 — Gestionar las condiciones de un Titulo`.
* `PRC-003 — Incorporar un Alumno a un Acta`.
* `PRC-005 — Reconocer antecedentes académicos`.
* `PRC-007 — Determinar la situación académica de un AlumnoActa`.
* `PRC-008 — Trasladar un Alumno entre Actas`.
* `PRC-013 — Acreditar un requisito mediante evidencia`.
* `PRC-015 — Gestionar obligaciones económicas y Pagos`.

---

### 16.2. Dominio

* `DOM-000 — Mapa del dominio`.
* `DOM-001 — Glosario del dominio`.
* `DOM-002 — Reglas de negocio del dominio`.
* `DOM-003 — Modelo conceptual del dominio`.

---

### 16.3. Requisitos funcionales

* `RF-000 — Marco y catálogo de requisitos funcionales`.
* `RF-ALU-001 — Mantener las participaciones y el historial académico de un Alumno`.
* `RF-ALU-003 — Gestionar un cambio de titulación`.
* `RF-ALU-005 — Acreditar titulaciones previas y diferenciar información declarada`.
* `RF-NOR-001 — Determinar la Normativa aplicable`.
* `RF-NOR-002 — Conservar el contexto normativo histórico`.
* `RF-NOR-003 — Determinar el cumplimiento individual y temporal de requisitos`.
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`.
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`.
* `RF-AUD-003 — Conservar la relación entre antecedente y resultado funcional`.
* `RF-AUD-004 — Conservar evidencia suficiente del cumplimiento de requisitos`.
* `RF-PRA-007 — Conservar y reevaluar antecedentes prácticos ante cambios de contexto`.
* `RF-ECO-008 — Gestionar las consecuencias económicas de un cambio de titulación`.

La trazabilidad funcional directa de `PRC-009` queda establecida en la sección 11.

---

### 16.4. Reglas de negocio

* `DOM-002 — Reglas de negocio del dominio`.

Las reglas directas y contextuales aplicables a `PRC-009` quedan establecidas en la sección 12.

---
