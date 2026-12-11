# PRC-008 — Trasladar un Alumno entre Actas

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Trasladar un Alumno entre Actas |
| **Identificador** | `PRC-008` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-22 |
| **Última revisión** | 2026-08-22 |
| **Descripción** | Define el proceso mediante el que un Alumno es trasladado desde un Acta de origen a otra Acta de destino, conservando el `AlumnoActa` de origen, creando un nuevo `AlumnoActa` para el destino y manteniendo mediante `AlumnoActaTraslado` la relación histórica entre ambas participaciones. |
| **Documentos relacionados** | `PRC-000` · `PRC-003` · `PRC-005` · `PRC-007` · `PRC-009` · `PRC-013` · `PRC-015` · `PRC-017` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `PRC-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | Alumno, Acta, AlumnoActa, AlumnoActaTraslado, traslado, Acta de origen, Acta de destino, histórico funcional, trazabilidad, reconocimiento, Fecha, Estado, Documento |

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

El propósito de `PRC-008` es describir el recorrido funcional mediante el que un Alumno puede ser trasladado desde un Acta de origen a otra Acta de destino.

El traslado deberá conservar la independencia y el significado histórico de cada participación del Alumno.

Por tanto, el proceso deberá:

* conservar el `AlumnoActa` correspondiente al Acta de origen;
* crear un nuevo `AlumnoActa` correspondiente al Acta de destino;
* relacionar ambas participaciones mediante `AlumnoActaTraslado`;
* conservar la trazabilidad del traslado;
* determinar qué elementos del contexto de origen pueden resultar aprovechables en el destino;
* evitar el traslado automático de información cuya validez dependa del nuevo contexto;
* y conservar las consecuencias académicas, documentales, temporales y económicas que correspondan.

El traslado no deberá realizarse modificando la referencia al Acta del `AlumnoActa` de origen.

El Acta asociada a un `AlumnoActa` forma parte del significado conceptual de dicha participación.

Cambiar dicha referencia para representar un traslado destruiría la información necesaria para conocer:

* en qué Acta participó originalmente el Alumno;
* qué condiciones le resultaban aplicables;
* qué actividades realizó;
* qué Resultados obtuvo;
* qué Fechas le correspondieron;
* qué obligaciones económicas existieron;
* qué Documentos estuvieron relacionados;
* y cuál fue su recorrido dentro del Acta de origen.

El traslado deberá preservar ambas participaciones como hechos funcionales independientes y mantener explícitamente la relación histórica entre ellas.

---

## 2. Alcance

### 2.1. Incluido en el proceso

`PRC-008` comprende, cuando corresponda:

* identificación del Alumno;
* identificación del `AlumnoActa` de origen;
* identificación del Acta de origen;
* identificación del Acta de destino;
* comprobación de que el traslado resulta funcionalmente admisible;
* comprobación de que origen y destino corresponden al contexto permitido para un traslado;
* conservación íntegra del `AlumnoActa` de origen;
* creación de un nuevo `AlumnoActa` para el Acta de destino;
* creación de `AlumnoActaTraslado`;
* relación del traslado con el `AlumnoActa` de origen;
* relación del traslado con el `AlumnoActa` de destino;
* comprobación de que ambos `AlumnoActa` corresponden al mismo Alumno;
* conservación de la causa o motivo del traslado cuando resulte necesario;
* conservación de las Fechas funcionales del traslado;
* conservación del Estado del traslado cuando resulte necesario;
* conservación de observaciones;
* conservación de Documento relacionado cuando corresponda;
* conservación del Usuario actor o proceso responsable cuando resulte necesario;
* identificación de elementos académicos potencialmente aprovechables;
* comprobación de su validez en el Acta de destino;
* utilización de reconocimientos cuando resulten necesarios;
* conservación de la trazabilidad entre los elementos aprovechados y sus antecedentes;
* determinación posterior de las condiciones aplicables al nuevo `AlumnoActa`;
* tratamiento de las consecuencias económicas cuando correspondan;
* y conservación del histórico funcional completo del traslado.

El traslado deberá responder a una causa funcional válida conforme a las reglas aplicables.

Cuando resulte necesario interpretar o justificar posteriormente el traslado, dicha causa o motivo deberá poder conservarse mediante el mecanismo correspondiente.

---

### 2.2. Fuera del proceso

No pertenece directamente a `PRC-008`:

* modificar el Acta del `AlumnoActa` de origen para convertirlo en la participación de destino;
* eliminar el `AlumnoActa` de origen;
* sustituir la participación histórica por la nueva;
* alterar retroactivamente actividades realizadas en el Acta de origen;
* modificar Resultados históricos para adaptarlos al destino;
* modificar Fechas históricas;
* trasladar automáticamente todas las prácticas;
* trasladar automáticamente todos los requisitos satisfechos;
* trasladar automáticamente todos los Resultados;
* trasladar automáticamente toda la documentación;
* trasladar automáticamente todos los Pagos;
* considerar reconocido un antecedente únicamente por proceder del Acta de origen;
* ejecutar un cambio de titulación cuando funcionalmente no corresponda a un traslado entre Actas;
* redefinir las condiciones generales del Titulo;
* redefinir las condiciones propias del Acta de destino;
* determinar artificialmente una situación académica favorable;
* ni modificar hechos históricos para simplificar el traslado.

Estas responsabilidades deberán mantenerse en sus procesos o ámbitos funcionales correspondientes.

---

### 2.3. AlumnoActa de origen

El `AlumnoActa` de origen representa la participación histórica del Alumno en el Acta desde la que se produce el traslado.

Deberá conservarse íntegramente.

No deberá:

* eliminarse;
* sustituirse;
* reutilizarse como participación de destino;
* ni modificarse su referencia al Acta.

Deberá continuar permitiendo reconstruir el recorrido realizado por el Alumno dentro del Acta de origen.

Podrá conservar, según corresponda:

* requisitos;
* prácticas;
* Examen;
* Resultados;
* Fechas;
* Documentos;
* situación académica;
* obligaciones económicas;
* Pagos;
* planificación;
* Notificaciones;
* reconocimientos;
* y demás circunstancias propias de dicha participación.

El traslado no deberá modificar retroactivamente estos hechos.

---

### 2.4. AlumnoActa de destino

El traslado deberá generar un nuevo `AlumnoActa` correspondiente al Acta de destino.

El nuevo `AlumnoActa` deberá:

* corresponder al mismo Alumno que el `AlumnoActa` de origen;
* pertenecer al Acta de destino;
* mantener identidad funcional propia;
* satisfacer las condiciones que realmente resulten aplicables en el nuevo contexto;
* y conservar únicamente los elementos procedentes del origen cuya utilización resulte válida conforme a las reglas aplicables.

No deberá considerarse una copia indiscriminada del `AlumnoActa` de origen.

La creación del nuevo `AlumnoActa` representa una nueva participación del mismo Alumno y no la continuación técnica del mismo registro.

---

### 2.5. AlumnoActaTraslado

`AlumnoActaTraslado` representa la relación histórica entre la participación de origen y la participación de destino.

Cada `AlumnoActaTraslado` deberá permitir identificar:

* un único `AlumnoActa` de origen;
* un único `AlumnoActa` de destino;
* y el Alumno común a ambas participaciones.

Conceptualmente:

`AlumnoActa origen 1 — 0..* AlumnoActaTraslado`

`AlumnoActa destino 1 — 0..* AlumnoActaTraslado`

Cada `AlumnoActaTraslado` deberá relacionar participaciones correspondientes al mismo Alumno y a Actas diferentes.

Podrá conservar, cuando corresponda:

* Fechas funcionales;
* motivo;
* Estado;
* observaciones;
* elementos académicos aprovechados o reconocidos;
* Documento relacionado;
* Usuario actor o proceso responsable;
* y demás información propia del traslado.

---

### 2.6. Acta de origen y Acta de destino

El traslado deberá producirse entre dos Actas diferentes.

Deberá diferenciarse claramente:

**Acta de origen**

→ Acta a la que pertenece el `AlumnoActa` histórico desde el que se inicia el traslado;

y:

**Acta de destino**

→ Acta para la que se crea el nuevo `AlumnoActa`.

La existencia de dos Actas diferentes no será suficiente por sí sola para considerar que la operación constituye un traslado.

Deberá comprobarse que la relación entre ambas corresponde funcionalmente a un traslado permitido.

---

### 2.7. Traslado entre Actas del mismo Titulo

Cuando el Alumno cambie entre dos Actas correspondientes al mismo Titulo podrán existir hechos anteriores que continúen siendo válidos en el nuevo contexto.

Podrán resultar potencialmente aprovechables, según las reglas aplicables:

* prácticas realizadas;
* formación completada;
* documentación aportada;
* requisitos satisfechos;
* Resultados;
* reconocimiento médico;
* importes;
* Pagos;
* y otros antecedentes relevantes.

La existencia de estos elementos en el `AlumnoActa` de origen no deberá implicar su utilización automática en el destino.

Deberá comprobarse individualmente:

* validez;
* aplicabilidad;
* vigencia;
* correspondencia;
* necesidad de reconocimiento;
* y trazabilidad.

El aprovechamiento de un hecho anterior no deberá modificar ni duplicar el hecho histórico original.

---

### 2.8. Diferencia entre traslado y cambio de titulación

`PRC-008` deberá mantenerse diferenciado del proceso de cambio de titulación.

El traslado representa el paso entre Actas cuando dicho cambio corresponda al mismo Titulo y al contexto funcional permitido por las reglas aplicables.

Cuando el Alumno pase a una titulación diferente deberá aplicarse el proceso específico de cambio de titulación.

`AlumnoActaTraslado` no deberá utilizarse para ocultar o simplificar un cambio de Titulo que funcionalmente deba tratarse de forma distinta.

---

### 2.9. Elementos académicos aprovechables

Los elementos académicos procedentes del Acta de origen deberán considerarse antecedentes respecto del nuevo `AlumnoActa` cuando su utilización dependa del nuevo contexto.

No deberá asumirse que un elemento es aprovechable únicamente porque:

* pertenece al mismo Alumno;
* procede de un Acta del mismo Titulo;
* tiene la misma denominación;
* utiliza el mismo `Tipo`;
* o fue válido en el Acta de origen.

Cuando resulte necesario deberá comprobarse:

* condición satisfecha;
* equivalencia funcional;
* vigencia;
* Fecha;
* Normativa;
* reconocimiento;
* acreditación;
* y demás criterios aplicables.

---

### 2.10. Prácticas

Las prácticas realizadas en el Acta de origen deberán conservarse en su contexto histórico original.

Cuando una Practica pueda resultar válida para satisfacer un `TituloPractica` aplicable en el Acta de destino deberá utilizarse el mecanismo de reconocimiento correspondiente cuando resulte necesario.

No deberá crearse artificialmente un nuevo `AlumnoActaPractica` en el destino para aparentar que la Practica fue realizada dentro de la nueva Acta.

La realización histórica y su aprovechamiento posterior deberán mantenerse diferenciados.

---

### 2.11. Examen y Resultados

Los Exámenes y Resultados correspondientes al Acta de origen deberán conservarse en su contexto histórico.

No deberán trasladarse automáticamente al nuevo `AlumnoActa`.

Cuando un Resultado anterior pueda resultar relevante en el destino deberá comprobarse su aplicabilidad conforme a:

* Titulo;
* estructura de Examen;
* condiciones académicas;
* Fecha;
* Normativa;
* reconocimiento cuando corresponda;
* y demás reglas aplicables.

La procedencia histórica del Resultado deberá conservarse.

---

### 2.12. Requisitos y Prerrequisitos

El nuevo `AlumnoActa` deberá satisfacer las condiciones aplicables al Acta de destino.

Los requisitos o Prerrequisitos satisfechos anteriormente no deberán considerarse automáticamente satisfechos en el nuevo contexto.

Cuando un antecedente permita justificar su cumplimiento deberá utilizarse conforme a las reglas de:

* aplicabilidad;
* reconocimiento;
* acreditación;
* temporalidad;
* y Normativa.

La Fecha real en que se produjo el antecedente deberá conservarse.

---

### 2.13. Documentación

Los Documentos aportados en el Acta de origen deberán conservar su contexto histórico.

Cuando un Documento pueda resultar válido en el destino deberá comprobarse, cuando corresponda:

* identidad;
* finalidad;
* vigencia;
* aplicabilidad;
* y suficiencia como evidencia.

El traslado no deberá modificar artificialmente la procedencia histórica del Documento.

---

### 2.14. Fechas

El traslado podrá requerir Fechas funcionales propias.

Podrán existir, entre otras:

* Fecha de solicitud;
* Fecha de autorización;
* Fecha de efectividad;
* u otras Fechas relevantes.

Las Fechas deberán representarse mediante el mecanismo general de `Fecha` y clasificarse mediante `Tipo` cuando corresponda.

Las Fechas del traslado deberán mantenerse diferenciadas de:

* Fecha de creación técnica;
* Fechas del `AlumnoActa` de origen;
* Fechas de actividades anteriores;
* Fechas de Resultados;
* Fechas de Pagos;
* y demás hechos temporales históricos.

---

### 2.15. Estado

`AlumnoActaTraslado` podrá disponer de Estado cuando resulte necesario representar su situación funcional.

Estado no deberá utilizarse como sustituto de:

* Fecha;
* motivo;
* autorización;
* efectividad;
* reconocimiento;
* ni cualquier otro hecho funcional diferente.

La existencia de Estado no deberá eliminar la necesidad de conservar los hechos que permitan interpretar el traslado.

---

### 2.16. Consecuencias económicas

El traslado podrá producir consecuencias económicas.

Podrán resultar necesarias, según corresponda:

* nuevas `ObligacionEconomica`;
* compensaciones;
* devoluciones;
* aprovechamiento de importes;
* nuevos Pagos;
* `ApunteContable`;
* `ApunteCausante`;
* u otros hechos económicos admitidos.

Los hechos económicos del Acta de origen no deberán modificarse retroactivamente para adaptarlos al destino.

Las consecuencias económicas derivadas del traslado deberán representarse mediante los conceptos económicos correspondientes y conservar trazabilidad con el hecho causante cuando resulte necesario.

---

### 2.17. Situación académica

La situación académica del `AlumnoActa` de origen deberá conservarse dentro de su contexto histórico.

El nuevo `AlumnoActa` deberá disponer de su propia situación académica conforme a las condiciones que realmente le resulten aplicables en el Acta de destino.

El traslado podrá provocar una nueva determinación de situación académica.

No deberá copiarse automáticamente la situación académica del origen al destino.

Los hechos anteriores únicamente deberán contribuir a la nueva determinación cuando resulten válidos y aplicables.

---

### 2.18. Trazabilidad e histórico funcional

El traslado deberá permitir reconstruir:

* qué Alumno fue trasladado;
* cuál era el `AlumnoActa` de origen;
* cuál es el `AlumnoActa` de destino;
* cuáles eran las Actas implicadas;
* qué causa justificó el traslado;
* qué Fechas funcionales existieron;
* quién realizó o autorizó las actuaciones cuando resulte necesario;
* qué elementos del origen fueron considerados;
* cuáles pudieron aprovecharse;
* qué reconocimientos se realizaron;
* qué consecuencias académicas se produjeron;
* qué consecuencias económicas se produjeron;
* y cuál fue el recorrido posterior de cada participación.

El histórico funcional no deberá depender exclusivamente de Auditoria.

---

## 3. Objetivo del proceso

El objetivo de `PRC-008` es:

**trasladar un Alumno desde un Acta de origen a otra Acta de destino conservando íntegramente la participación histórica de origen, creando un nuevo `AlumnoActa` para el destino y manteniendo mediante `AlumnoActaTraslado` la relación histórica y la trazabilidad entre ambas participaciones.**

El proceso deberá permitir determinar:

* qué Alumno es trasladado;
* cuál es el `AlumnoActa` de origen;
* cuál es el Acta de origen;
* cuál es el Acta de destino;
* si el cambio corresponde funcionalmente a un traslado;
* qué causa o motivo lo justifica;
* cuándo se solicita;
* cuándo se autoriza cuando corresponda;
* cuándo resulta efectivo;
* qué nuevo `AlumnoActa` debe crearse;
* qué relación histórica debe conservarse;
* qué elementos del origen pueden resultar aprovechables;
* cuáles requieren reconocimiento;
* cuáles no resultan aplicables al destino;
* qué consecuencias económicas se producen;
* y qué información deberá conservarse para reconstruir posteriormente el traslado.

El traslado deberá preservar la independencia de las participaciones.

No deberá modificar el `AlumnoActa` de origen para representar artificialmente su pertenencia al Acta de destino.

---

## 4. Inicio

`PRC-008` podrá iniciarse cuando exista una causa válida que justifique el paso de un Alumno desde un Acta de origen a otra Acta de destino.

La necesidad de traslado deberá proceder de una causa funcional válida conforme a las reglas aplicables.

Cuando dicha causa resulte relevante para justificar, autorizar o interpretar posteriormente el traslado deberá poder identificarse y conservarse.

Para iniciar el proceso deberá poder identificarse suficientemente:

* el Alumno;
* el `AlumnoActa` de origen;
* el Acta de origen;
* el Acta de destino propuesta;
* y la causa o circunstancia que motiva el traslado cuando resulte necesario.

Antes de continuar deberá comprobarse que:

* el `AlumnoActa` de origen existe;
* pertenece realmente al Alumno;
* pertenece al Acta de origen;
* el Acta de destino existe;
* origen y destino son Actas diferentes;
* y la operación corresponde funcionalmente a un traslado y no a otro proceso diferente.

Cuando el cambio implique una titulación distinta deberá evaluarse si corresponde utilizar el proceso específico de cambio de titulación.

---

## 5. Resultado

El resultado normal de `PRC-008` será:

**un traslado válido y trazable representado mediante `AlumnoActaTraslado`, que conserve el `AlumnoActa` de origen y relacione dicha participación con un nuevo `AlumnoActa` perteneciente al Acta de destino.**

El resultado deberá permitir determinar posteriormente:

* el Alumno trasladado;
* el `AlumnoActa` de origen;
* el `AlumnoActa` de destino;
* el Acta de origen;
* el Acta de destino;
* las Fechas funcionales relevantes;
* el motivo cuando corresponda;
* el Estado cuando resulte necesario;
* el Documento relacionado cuando exista;
* quién intervino en el proceso cuando sea relevante;
* qué elementos del origen fueron considerados aprovechables;
* qué elementos fueron reconocidos;
* qué elementos no resultaron aplicables;
* y qué consecuencias funcionales se produjeron.

El traslado deberá producir una nueva participación en el Acta de destino.

No deberá producir:

* la eliminación del `AlumnoActa` de origen;
* la modificación de su Acta;
* la sustitución de su histórico;
* la copia indiscriminada de sus hechos académicos;
* la modificación retroactiva de Resultados;
* la modificación retroactiva de Pagos;
* la creación artificial de prácticas;
* ni el reconocimiento automático de antecedentes.

La situación académica del nuevo `AlumnoActa` deberá determinarse conforme a las condiciones que realmente resulten aplicables en el destino.

---

## 6. Participantes

### 6.1. Alumno

Alumno representa la identidad académica de la Persona que es trasladada entre Actas.

El traslado no deberá crear un nuevo Alumno.

El `AlumnoActa` de origen y el `AlumnoActa` de destino deberán corresponder al mismo Alumno.

La identidad del Alumno deberá mantenerse independiente de sus distintas participaciones en Actas.

---

### 6.2. AlumnoActa de origen

El `AlumnoActa` de origen representa la participación histórica desde la que se produce el traslado.

Deberá conservar:

* su Acta original;
* sus condiciones;
* sus actividades;
* sus prácticas;
* sus Resultados;
* sus Fechas;
* sus Documentos;
* sus hechos económicos;
* sus reconocimientos;
* su situación académica;
* y demás información propia de dicha participación.

No deberá modificarse su referencia al Acta.

---

### 6.3. AlumnoActa de destino

El `AlumnoActa` de destino representa la nueva participación del mismo Alumno en el Acta de destino.

Deberá crearse como una participación independiente.

No deberá considerarse:

* una renominación del `AlumnoActa` de origen;
* una copia completa;
* ni una continuación técnica del mismo registro.

Su contenido deberá responder al nuevo contexto académico.

---

### 6.4. Acta de origen

El Acta de origen representa el contexto en el que se desarrolló la participación histórica anterior.

Sus hechos y condiciones no deberán modificarse como consecuencia del traslado.

---

### 6.5. Acta de destino

El Acta de destino representa el nuevo contexto académico al que se incorpora el Alumno mediante un nuevo `AlumnoActa`.

Deberán aplicarse las condiciones que correspondan realmente a dicho contexto.

La existencia de elementos válidos en el Acta de origen no deberá impedir comprobar las condiciones propias del destino.

---

### 6.6. Participante responsable

El traslado deberá ser gestionado por un participante con responsabilidad funcional suficiente conforme a las reglas aplicables.

Cuando resulte necesario deberá poder conservarse:

* quién solicitó;
* quién autorizó;
* quién ejecutó;
* o qué proceso produjo

el traslado o alguna de sus actuaciones relevantes.

La autorización técnica y la validez funcional del traslado deberán mantenerse diferenciadas.

---

## 7. Información y conceptos implicados

### 7.1. AlumnoActa

`AlumnoActa` representa la participación concreta de un Alumno en un Acta.

Cada `AlumnoActa` deberá pertenecer a una única Acta.

La relación con el Acta forma parte de su significado conceptual.

Por tanto, un traslado no deberá modificar dicha referencia para convertir la participación original en la participación del destino.

---

### 7.2. AlumnoActaTraslado

`AlumnoActaTraslado` representa la relación histórica entre:

* el `AlumnoActa` de origen;
* y el `AlumnoActa` de destino.

Constituye el concepto central de `PRC-008`.

Deberá permitir identificar inequívocamente ambas participaciones.

Ambos `AlumnoActa` deberán:

* pertenecer al mismo Alumno;
* corresponder a Actas diferentes;
* y conservarse como participaciones independientes.

---

### 7.3. Origen

El origen del traslado está formado por:

* Alumno;
* `AlumnoActa` de origen;
* y Acta de origen.

El contexto de origen deberá conservarse íntegramente.

No deberá reinterpretarse posteriormente como si la participación hubiese pertenecido desde el principio al Acta de destino.

---

### 7.4. Destino

El destino está formado por:

* el mismo Alumno;
* un nuevo `AlumnoActa`;
* y el Acta de destino.

El nuevo `AlumnoActa` deberá reflejar únicamente:

* las condiciones del destino;
* los hechos producidos dentro del nuevo contexto;
* y aquellos antecedentes del origen cuya utilización resulte válida y trazable.

---

### 7.5. Motivo

El motivo representa la causa funcional que justifica el traslado cuando resulte necesario conservarla.

El dominio no deberá presuponer un catálogo cerrado de motivos salvo que posteriormente sea definido por la fuente documental responsable.

La existencia del motivo no deberá sustituir las Fechas, Estado ni demás hechos propios del proceso.

---

### 7.6. Fecha

El traslado podrá disponer de diferentes Fechas funcionales.

Podrán resultar necesarias, entre otras:

* Fecha de solicitud;
* Fecha de autorización;
* Fecha de resolución;
* Fecha de efectividad;
* y cualquier otro momento funcional relevante.

Cada Fecha deberá mantenerse diferenciada según su significado.

Las marcas temporales técnicas no deberán utilizarse como sustituto de las Fechas funcionales.

---

### 7.7. Estado

`AlumnoActaTraslado` podrá utilizar Estado cuando resulte necesario representar su situación funcional.

El significado y los posibles valores de Estado deberán proceder del modelo de dominio y de las clasificaciones aplicables.

`PRC-008` no deberá establecer por sí mismo un catálogo cerrado de Estados.

Estado no deberá utilizarse como sustituto de:

* Fecha;
* motivo;
* autorización;
* efectividad;
* reconocimiento;
* ni cualquier otro hecho funcional diferente.

---

### 7.8. Documento

Documento podrá intervenir cuando el traslado requiera soporte documental.

Podrá corresponder, entre otros, a:

* solicitud;
* autorización;
* resolución;
* justificante;
* Documento aportado por el Alumno;
* Documento administrativo;
* u otra evidencia relacionada.

La existencia de Documento no deberá implicar automáticamente la aprobación o efectividad del traslado.

---

### 7.9. Elemento aprovechable

Un elemento aprovechable representa un hecho del contexto de origen que potencialmente puede producir efectos válidos dentro del nuevo `AlumnoActa`.

Podrá corresponder, según las reglas aplicables, a:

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
* u otro antecedente válido.

La consideración de un elemento como potencialmente aprovechable no deberá implicar automáticamente su aceptación en el destino.

---

### 7.10. Reconocimiento

Cuando la utilización de un antecedente del origen requiera reconocimiento, deberá utilizarse el reconocimiento correspondiente.

El traslado y el reconocimiento deberán mantenerse diferenciados.

`AlumnoActaTraslado`

→ representa el cambio entre participaciones.

`Reconocimiento`

→ representa la decisión que permite utilizar un antecedente anterior dentro de un contexto posterior.

El traslado no deberá generar reconocimientos automáticos.

---

### 7.11. Practica

Las prácticas realizadas en el origen deberán conservarse dentro de su participación histórica.

Cuando resulten aprovechables en el destino deberán aplicarse las reglas de reconocimiento correspondientes.

La utilización posterior no deberá crear una realización histórica ficticia.

---

### 7.12. Resultado

Los Resultados deberán conservarse dentro del contexto académico donde fueron obtenidos.

Cuando puedan producir efectos en el destino deberán conservar su procedencia.

No deberá modificarse un Resultado histórico para adaptarlo al nuevo `AlumnoActa`.

---

### 7.13. Requisito y Prerrequisito

Los requisitos y Prerrequisitos aplicables al destino deberán determinarse dentro del nuevo contexto.

El hecho de haber satisfecho una condición en el origen no deberá implicar automáticamente que quede satisfecha en el destino.

Cuando proceda deberá comprobarse:

* equivalencia;
* aplicabilidad;
* vigencia;
* temporalidad;
* reconocimiento;
* acreditación;
* y Normativa.

---

### 7.14. Situación académica

Cada `AlumnoActa` deberá conservar su propia situación académica.

La situación académica del origen y la del destino deberán mantenerse diferenciadas.

El traslado podrá provocar una nueva determinación de la situación académica del destino.

No deberá trasladarse directamente la situación académica del origen como si fuese un atributo reutilizable.

---

### 7.15. Consecuencia económica

El traslado podrá generar hechos económicos nuevos.

Estos deberán conservarse mediante los conceptos propios del ámbito económico.

Los hechos económicos históricos del origen deberán permanecer inalterados.

Cuando exista aprovechamiento, devolución, compensación o nueva obligación, su trazabilidad con el traslado deberá conservarse cuando resulte necesario.

---

### 7.16. Histórico funcional

El histórico funcional del traslado deberá permitir reconstruir:

* situación previa;
* causa del traslado;
* actuaciones realizadas;
* participación de origen;
* participación de destino;
* elementos aprovechados;
* reconocimientos;
* consecuencias económicas;
* Fechas;
* Documentos;
* Estado;
* y evolución posterior.

La reconstrucción funcional no deberá depender exclusivamente de `Auditoria`.

---

## 8. Actividades principales

### 8.1. Identificar el Alumno

Deberá identificarse el Alumno al que corresponde el traslado.

El proceso deberá mantener la misma identidad académica antes y después del traslado.

No deberá crearse un nuevo Alumno para representar la participación en el Acta de destino.

---

### 8.2. Identificar el AlumnoActa de origen

Deberá identificarse el `AlumnoActa` desde el que se inicia el traslado.

Deberá comprobarse que:

* existe;
* corresponde al Alumno identificado;
* pertenece al Acta de origen;
* y representa realmente la participación que se pretende trasladar.

El `AlumnoActa` de origen deberá conservarse íntegramente durante y después del proceso.

---

### 8.3. Identificar el Acta de origen

Deberá determinarse el Acta a la que pertenece el `AlumnoActa` de origen.

No deberá modificarse dicha relación para representar el traslado.

---

### 8.4. Identificar el Acta de destino

Deberá identificarse el Acta a la que se pretende trasladar al Alumno.

El Acta de destino deberá existir y ser distinta del Acta de origen.

---

### 8.5. Determinar si el cambio corresponde a un traslado

Antes de continuar deberá comprobarse que la operación corresponde funcionalmente a un traslado entre Actas.

Deberá diferenciarse especialmente de:

* cambio de titulación;
* nueva incorporación independiente;
* corrección de un error de datos;
* modificación administrativa sin cambio real de Acta;
* o cualquier otro proceso distinto.

Cuando el cambio corresponda a una titulación diferente deberá utilizarse el proceso específico de cambio de titulación.

---

### 8.6. Determinar la causa del traslado

Cuando resulte necesario deberá identificarse la causa o motivo que justifica el traslado.

La causa deberá resultar válida conforme a las reglas aplicables y poder conservarse cuando sea necesaria para interpretar posteriormente el proceso.

---

### 8.7. Comprobar las condiciones para realizar el traslado

Antes de crear la participación de destino deberán comprobarse las condiciones necesarias para que el traslado resulte válido.

La comprobación podrá considerar, cuando corresponda:

* compatibilidad entre Actas;
* Titulo;
* Normativa;
* Estado de las Actas;
* Fechas;
* condiciones administrativas;
* autorización;
* y demás reglas aplicables.

La existencia de una solicitud no deberá implicar automáticamente que el traslado resulte procedente.

---

### 8.8. Determinar las Fechas funcionales del traslado

Deberán conservarse las Fechas necesarias para interpretar el proceso.

Podrán incluir, cuando corresponda:

* Fecha de solicitud;
* Fecha de autorización;
* Fecha de resolución;
* Fecha de efectividad;
* y demás hechos temporales relevantes.

La Fecha efectiva deberá mantenerse diferenciada de las marcas temporales técnicas de creación o modificación de registros.

---

### 8.9. Conservar el AlumnoActa de origen

Antes de crear el destino deberá garantizarse que el `AlumnoActa` de origen conserva íntegramente su información histórica.

El traslado no deberá:

* modificar su Acta;
* eliminar actividades;
* eliminar prácticas;
* alterar Resultados;
* cambiar Fechas;
* modificar Pagos;
* sustituir Documentos;
* ni reescribir su situación académica histórica

como consecuencia de la creación del nuevo contexto.

---

### 8.10. Crear el AlumnoActa de destino

Deberá crearse un nuevo `AlumnoActa` correspondiente al Acta de destino.

El nuevo `AlumnoActa` deberá:

* pertenecer al mismo Alumno;
* pertenecer al Acta de destino;
* disponer de identidad funcional propia;
* y partir de las condiciones aplicables al nuevo contexto.

No deberá crearse mediante una copia indiscriminada del contenido del `AlumnoActa` de origen.

---

### 8.11. Crear AlumnoActaTraslado

Deberá crearse `AlumnoActaTraslado` para conservar la relación histórica entre:

* `AlumnoActa` de origen;
* y `AlumnoActa` de destino.

Cada traslado deberá permitir identificar inequívocamente ambas participaciones.

Cuando corresponda podrá conservar además:

* Fechas;
* motivo;
* Estado;
* observaciones;
* Documento;
* Usuario actor;
* elementos aprovechados;
* reconocimientos;
* y demás información propia del proceso.

---

### 8.12. Comprobar la coherencia entre origen y destino

Deberá comprobarse que:

* ambos `AlumnoActa` pertenecen al mismo Alumno;
* pertenecen a Actas diferentes;
* la relación origen-destino es coherente;
* y no existe una contradicción funcional con otros traslados relacionados.

No deberá permitirse que `AlumnoActaTraslado` relacione participaciones de Alumnos diferentes.

---

### 8.13. Identificar los elementos potencialmente aprovechables

Deberán identificarse los hechos del `AlumnoActa` de origen que potencialmente puedan resultar válidos en el contexto de destino.

Podrán considerarse, según corresponda:

* requisitos satisfechos;
* Prerrequisitos;
* prácticas;
* formación completada;
* Resultados;
* Documentos;
* acreditaciones;
* reconocimientos;
* reconocimiento médico;
* Pagos;
* importes;
* y demás antecedentes relevantes.

La identificación como potencialmente aprovechable no deberá implicar su utilización automática.

---

### 8.14. Comprobar la validez de cada antecedente

Cada elemento potencialmente aprovechable deberá comprobarse individualmente.

La comprobación podrá considerar:

* validez;
* integridad;
* vigencia;
* Fecha;
* contexto de origen;
* correspondencia con la condición de destino;
* Normativa;
* evidencia;
* y demás condiciones aplicables.

Un elemento válido en el origen podrá no resultar válido o suficiente en el destino.

---

### 8.15. Comprobar la aplicabilidad al destino

Además de ser válido, el antecedente deberá resultar aplicable a una condición concreta del nuevo `AlumnoActa`.

No deberá asumirse aplicabilidad únicamente por:

* pertenecer al mismo Alumno;
* tratarse del mismo Titulo;
* tener la misma denominación;
* compartir `Tipo`;
* o haber sido suficiente en el Acta de origen.

---

### 8.16. Determinar la necesidad de reconocimiento

Cuando un antecedente válido requiera reconocimiento para producir efectos en el destino deberá utilizarse el proceso correspondiente.

`PRC-008` no deberá crear implícitamente un reconocimiento mediante la simple anotación del elemento como aprovechado.

Deberán mantenerse diferenciados:

`AlumnoActaTraslado`

→ relación histórica entre participaciones;

y:

`reconocimiento`

→ decisión funcional que permite reutilizar un antecedente en el nuevo contexto.

---

### 8.17. Determinar los elementos académicos aprovechados

Una vez comprobadas validez, aplicabilidad y reconocimiento cuando corresponda, deberán poder identificarse los elementos del origen que producen efectos en el destino.

La relación con sus antecedentes deberá conservarse cuando resulte necesaria para interpretar el histórico.

No deberá duplicarse el hecho original para representar su aprovechamiento.

---

### 8.18. Tratar las prácticas anteriores

Cuando una Practica realizada en el origen pueda resultar aplicable en el destino deberá conservarse el `AlumnoActaPractica` histórico original.

Cuando corresponda deberá utilizarse reconocimiento.

No deberá generarse un nuevo `AlumnoActaPractica` únicamente para representar que la realización anterior ha sido aprovechada.

---

### 8.19. Tratar los Resultados anteriores

Los Resultados del origen deberán conservar su contexto histórico.

Cuando puedan producir efectos académicos en el destino deberá comprobarse:

* su correspondencia;
* su validez;
* su aplicabilidad;
* y la necesidad de reconocimiento cuando corresponda.

No deberán trasladarse modificando su relación histórica original.

---

### 8.20. Tratar requisitos y Prerrequisitos

Las condiciones aplicables al nuevo `AlumnoActa` deberán determinarse dentro del contexto del Acta de destino.

Cuando un hecho del origen pueda justificar su cumplimiento deberá comprobarse individualmente.

Los Prerrequisitos deberán respetar además las condiciones temporales aplicables.

---

### 8.21. Tratar la documentación

Cuando un Documento del origen pueda resultar válido en el destino deberá comprobarse:

* su procedencia;
* su finalidad;
* su vigencia;
* su aplicabilidad;
* y su suficiencia como evidencia.

No deberá duplicarse artificialmente el Documento únicamente para relacionarlo con el destino cuando el modelo permita conservar su procedencia y reutilización de forma trazable.

---

### 8.22. Determinar las consecuencias económicas

Cuando el traslado produzca consecuencias económicas deberán identificarse y derivarse al ámbito económico correspondiente.

Podrán existir, cuando proceda:

* nuevas `ObligacionEconomica`;
* compensaciones;
* devoluciones;
* importes aprovechables;
* nuevos Pagos;
* ajustes;
* `ApunteContable`;
* `ApunteCausante`;
* u otros hechos admitidos.

Los hechos económicos del origen deberán permanecer inalterados.

---

### 8.23. Determinar las condiciones del AlumnoActa de destino

Una vez creado el nuevo `AlumnoActa` deberán determinarse las condiciones que realmente le resulten aplicables.

La situación de origen no deberá copiarse como resultado automático.

Deberán considerarse:

* condiciones del Titulo;
* condiciones del Acta de destino;
* antecedentes aprovechables;
* reconocimientos;
* Fechas;
* Normativa;
* y demás hechos relevantes.

---

### 8.24. Determinar nuevamente la situación académica

Cuando corresponda deberá ejecutarse el proceso de determinación de la situación académica respecto del nuevo `AlumnoActa`.

La situación del destino deberá derivarse de su propio contexto.

La situación académica del origen deberá conservarse históricamente.

---

### 8.25. Conservar Documento, observaciones y actor responsable

Cuando resulte necesario para interpretar el traslado deberán conservarse:

* Documento relacionado;
* observaciones;
* Usuario actor;
* participante responsable;
* o proceso que haya gestionado la actuación.

Estos elementos deberán complementar, y no sustituir, los hechos funcionales principales.

---

### 8.26. Consolidar la efectividad del traslado

Cuando todas las condiciones necesarias se encuentren satisfechas deberá poder determinarse la efectividad del traslado.

La efectividad deberá corresponder al momento funcional aplicable.

La consolidación no deberá modificar el histórico de origen.

---

### 8.27. Comprobar la coherencia global del traslado

Antes de considerar concluido el proceso deberá comprobarse la coherencia entre:

* Alumno;
* `AlumnoActa` de origen;
* Acta de origen;
* `AlumnoActa` de destino;
* Acta de destino;
* `AlumnoActaTraslado`;
* Fechas;
* motivo;
* Estado;
* elementos aprovechados;
* reconocimientos;
* Documentos;
* consecuencias económicas;
* y situación académica resultante.

---

### 8.28. Conservar la trazabilidad e histórico funcional

Deberá conservarse suficiente información para reconstruir posteriormente:

* el contexto anterior;
* la causa del cambio;
* el recorrido del traslado;
* la participación de destino;
* los antecedentes considerados;
* los elementos aprovechados;
* los reconocimientos realizados;
* las consecuencias académicas;
* las consecuencias económicas;
* y las Fechas relevantes.

La reconstrucción no deberá depender exclusivamente de Auditoria.

---

## 9. Decisiones y condiciones

### 9.1. ¿Existe el Alumno?

El traslado deberá corresponder a un Alumno válido e identificado.

---

### 9.2. ¿Existe el AlumnoActa de origen?

Deberá existir una participación válida que pueda identificarse como origen del traslado.

---

### 9.3. ¿El AlumnoActa de origen pertenece al Alumno?

No deberá utilizarse como origen una participación perteneciente a otro Alumno.

---

### 9.4. ¿Existe el Acta de destino?

El Acta de destino deberá existir antes de crear el nuevo `AlumnoActa`.

---

### 9.5. ¿Origen y destino son Actas diferentes?

Un traslado deberá producirse entre Actas diferentes.

No deberá crearse `AlumnoActaTraslado` para representar una modificación interna que no implique cambio de Acta.

---

### 9.6. ¿El cambio corresponde realmente a un traslado?

Deberá comprobarse que no se trata de:

* cambio de titulación;
* nueva incorporación independiente;
* corrección de datos;
* o cualquier otro proceso diferente.

---

### 9.7. ¿Existe una causa válida?

Cuando las reglas aplicables exijan una causa o justificación deberá comprobarse que existe y es suficiente.

---

### 9.8. ¿El traslado requiere autorización?

Cuando resulte necesario deberá comprobarse la autorización correspondiente antes de consolidar la efectividad.

La autorización técnica y la validez funcional deberán mantenerse diferenciadas.

---

### 9.9. ¿El traslado es compatible con las condiciones del destino?

Deberá comprobarse que la incorporación al Acta de destino resulta admisible conforme a las reglas aplicables.

---

### 9.10. ¿Existe ya un AlumnoActa de destino equivalente?

Antes de crear el nuevo `AlumnoActa` deberá comprobarse que no se genere una duplicidad funcional no justificada.

La existencia previa de otra participación deberá interpretarse conforme a su contexto.

---

### 9.11. ¿Ambos AlumnoActa pertenecen al mismo Alumno?

`AlumnoActaTraslado` únicamente deberá relacionar participaciones correspondientes al mismo Alumno.

---

### 9.12. ¿Puede conservarse el AlumnoActa de origen sin modificaciones?

El proceso no deberá continuar mediante una estrategia que requiera modificar la referencia histórica del origen.

---

### 9.13. ¿Existen antecedentes potencialmente aprovechables?

Deberán identificarse únicamente como candidatos.

Su existencia no deberá implicar aceptación automática.

---

### 9.14. ¿El antecedente continúa siendo válido?

Cada elemento deberá comprobarse conforme a las reglas que resulten aplicables.

---

### 9.15. ¿El antecedente resulta aplicable al destino?

Un antecedente válido podrá no resultar aplicable a una condición concreta del nuevo contexto.

Validez y aplicabilidad deberán mantenerse diferenciadas.

---

### 9.16. ¿Es necesario reconocimiento?

Cuando las reglas aplicables exijan reconocimiento deberá existir una decisión funcional expresa antes de utilizar el antecedente.

---

### 9.17. ¿La Practica anterior puede aprovecharse?

Solo deberá utilizarse cuando:

* continúe siendo válida;
* resulte aplicable;
* y exista reconocimiento cuando corresponda.

No deberá duplicarse su realización histórica.

---

### 9.18. ¿El Resultado anterior puede producir efectos en el destino?

Deberá comprobarse su contexto y aplicabilidad.

No deberá asumirse por coincidencia de Titulo o actividad.

---

### 9.19. ¿El Documento anterior sigue siendo válido?

Cuando el Documento esté sometido a vigencia o finalidad específica deberá comprobarse antes de utilizarlo.

---

### 9.20. ¿El requisito satisfecho en origen sigue siendo aplicable?

El cumplimiento en origen no deberá trasladarse automáticamente.

Deberá comprobarse la condición aplicable en el destino.

---

### 9.21. ¿Existen consecuencias económicas?

Cuando existan deberán determinarse mediante los conceptos propios del ámbito económico.

No deberá modificarse el histórico económico del origen.

---

### 9.22. ¿Puede determinarse la Fecha efectiva del traslado?

La efectividad deberá corresponder al momento funcional real.

Cuando todavía no exista efectividad no deberá presentarse el traslado como realizado.

---

### 9.23. ¿Puede consolidarse el traslado?

Solo deberá consolidarse cuando pueda garantizarse:

* identidad del Alumno;
* conservación del origen;
* existencia del destino;
* creación del nuevo `AlumnoActa`;
* coherencia de `AlumnoActaTraslado`;
* y cumplimiento de las condiciones necesarias.

---

## 10. Excepciones

### 10.1. Alumno inexistente o no identificable

No deberá ejecutarse un traslado cuando no pueda determinarse inequívocamente el Alumno correspondiente.

---

### 10.2. AlumnoActa de origen inexistente

No deberá generarse un traslado sin una participación válida de origen.

---

### 10.3. AlumnoActa de origen perteneciente a otro Alumno

No deberá relacionarse mediante traslado una participación perteneciente a una identidad distinta.

---

### 10.4. Acta de destino inexistente

No deberá crearse un `AlumnoActa` de destino sin un Acta válida.

---

### 10.5. Origen y destino coincidentes

No deberá utilizarse `AlumnoActaTraslado` cuando origen y destino correspondan a la misma Acta.

---

### 10.6. Modificación del AlumnoActa de origen

No deberá representarse el traslado cambiando el Acta asociada al `AlumnoActa` de origen.

---

### 10.7. Eliminación de la participación anterior

No deberá eliminarse el `AlumnoActa` de origen como consecuencia del traslado.

---

### 10.8. Cambio de titulación tratado como traslado

Cuando el cambio implique un Titulo diferente no deberá utilizarse `PRC-008` para evitar el proceso específico de cambio de titulación.

---

### 10.9. Traslado sin causa válida cuando sea obligatoria

Cuando las reglas aplicables exijan justificación no deberá consolidarse el traslado sin ella.

---

### 10.10. Traslado sin autorización

Cuando resulte obligatoria una autorización y esta no exista, el traslado no deberá considerarse efectivo.

---

### 10.11. Duplicidad de AlumnoActa de destino

No deberá crearse una participación duplicada cuando ya exista un `AlumnoActa` que represente el mismo hecho funcional y la duplicidad no esté justificada.

---

### 10.12. AlumnoActaTraslado incoherente

No deberá consolidarse una relación cuando:

* origen y destino pertenezcan a Alumnos diferentes;
* pertenezcan a la misma Acta;
* no pueda identificarse alguno de los extremos;
* o exista cualquier otra incoherencia funcional.

---

### 10.13. Copia indiscriminada del AlumnoActa de origen

No deberá copiarse automáticamente al destino toda la información del origen.

Cada elemento deberá tratarse conforme a sus reglas específicas.

---

### 10.14. Practica trasladada artificialmente

No deberá crearse un nuevo `AlumnoActaPractica` para aparentar que una Practica histórica se realizó dentro del Acta de destino.

---

### 10.15. Resultado histórico modificado

No deberá cambiarse el contexto, valor o Fecha de un Resultado anterior para adaptarlo al destino.

---

### 10.16. Requisito considerado satisfecho automáticamente

La satisfacción de un requisito en el origen no deberá implicar su satisfacción automática en el destino.

---

### 10.17. Antecedente reconocido automáticamente

No deberá generarse reconocimiento únicamente por:

* pertenencia al mismo Alumno;
* coincidencia de Titulo;
* coincidencia de denominación;
* coincidencia de `Tipo`;
* o procedencia del Acta de origen.

---

### 10.18. Documento reutilizado sin validación

Un Documento no deberá utilizarse en el destino cuando:

* haya perdido vigencia;
* no resulte aplicable;
* no corresponda a la condición;
* o no proporcione evidencia suficiente.

---

### 10.19. Fecha histórica modificada

Las Fechas correspondientes a hechos del origen no deberán cambiarse para adaptarlas al nuevo contexto.

---

### 10.20. Fecha de traslado utilizada como Fecha del antecedente

La Fecha del traslado no deberá sustituir:

* Fecha de Practica;
* Fecha de Resultado;
* Fecha de Pago;
* Fecha de Documento;
* ni cualquier otra Fecha histórica del antecedente.

---

### 10.21. Situación académica copiada al destino

La situación académica del origen no deberá asignarse automáticamente al nuevo `AlumnoActa`.

Deberá determinarse nuevamente conforme al contexto de destino.

---

### 10.22. Pago trasladado mediante modificación del origen

Los Pagos históricos no deberán cambiarse de Acta o de contexto para representar consecuencias económicas del traslado.

---

### 10.23. Compensación económica sin trazabilidad

Cuando un importe del origen produzca efectos económicos en el destino deberá conservarse la relación funcional necesaria para interpretar dicha consecuencia.

---

### 10.24. Traslado no efectivo

Cuando el proceso no llegue a producir efectividad deberán conservarse, cuando corresponda, los hechos previos necesarios para interpretar su recorrido.

No deberá presentarse como traslado efectivo una operación que no haya alcanzado dicha situación conforme a las reglas aplicables.

---

### 10.25. Cambios posteriores en el origen

Los cambios legítimos posteriores en información del origen no deberán reinterpretar automáticamente el significado histórico del traslado ya realizado.

---

### 10.26. Cambios posteriores en el destino

Los cambios posteriores en el Acta de destino no deberán modificar retroactivamente:

* la causa;
* la Fecha;
* ni el contexto histórico

del traslado ya producido.

---

### 10.27. Falta de trazabilidad de elementos aprovechados

No deberá considerarse correctamente consolidado un aprovechamiento cuando no pueda determinarse el antecedente del que procede cuando dicha relación resulte necesaria.

---

### 10.28. Dependencia exclusiva de Auditoria

No deberá utilizarse `Auditoria` como única fuente para reconstruir:

* origen;
* destino;
* causa;
* Fechas;
* elementos aprovechados;
* reconocimientos;
* consecuencias económicas;
* ni demás hechos funcionales del traslado.

El histórico deberá conservarse mediante los conceptos propios del dominio.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos funcionales directos

#### RF-ALU-002 — Gestionar un traslado entre Actas conservando su trazabilidad

`RF-ALU-002` constituye el requisito funcional directo y nuclear de `PRC-008`.

El sistema deberá permitir trasladar un Alumno desde un Acta de origen a un Acta de destino conservando:

* el `AlumnoActa` de origen;
* el `AlumnoActa` de destino;
* y la relación histórica mediante `AlumnoActaTraslado`.

Ambos `AlumnoActa` deberán corresponder al mismo Alumno.

Cuando resulte necesario, el traslado deberá poder conservar información relativa a:

* motivo;
* Fechas;
* Estado;
* reconocimientos;
* Documento;
* y demás circunstancias funcionales relevantes.

El `AlumnoActa` de origen no deberá:

* eliminarse;
* sustituirse;
* ni modificarse retroactivamente

para representar el traslado.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-ALU-001 — Mantener las participaciones y el historial académico de un Alumno

`RF-ALU-001` constituye un requisito funcional directo y nuclear de `PRC-008`.

Cada participación de un Alumno en un Acta deberá mantenerse mediante su propio `AlumnoActa`.

Las participaciones de origen y destino deberán conservarse de forma independiente.

La participación posterior no deberá:

* sustituir;
* eliminar;
* ni modificar automáticamente

la participación anterior.

El conjunto de `AlumnoActa`, `AlumnoActaTraslado` y demás hechos académicos deberá permitir reconstruir la evolución académica del Alumno.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-NOR-001 — Determinar la Normativa aplicable

`RF-NOR-001` constituye un requisito funcional directo condicionado de `PRC-008` cuando la validez, autorización, condiciones o efectos del traslado dependan de Normativa.

Deberá poder determinarse la disposición aplicable atendiendo, cuando corresponda, a:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional;
* y Fecha relevante.

La mera existencia de una disposición no deberá implicar su aplicabilidad al traslado.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-NOR-002 — Conservar el contexto normativo histórico

`RF-NOR-002` constituye un requisito funcional directo condicionado de `PRC-008` cuando la interpretación del traslado dependa de Normativa.

Deberá conservarse o poder reconstruirse qué contexto normativo justificaba:

* la posibilidad del traslado;
* sus condiciones;
* una autorización;
* una decisión;
* o cualquiera de sus consecuencias relevantes.

Los cambios posteriores de Normativa no deberán modificar automáticamente el significado histórico de un traslado ya producido.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` constituye un requisito funcional directo de `PRC-008`.

Las Fechas con significado funcional deberán representarse mediante `Fecha`.

Podrán corresponder, cuando resulte necesario, a:

* solicitud;
* autorización;
* resolución;
* efectividad;
* cancelación;
* o cualquier otro momento relevante del traslado.

Cada Fecha deberá conservar:

* la relación con `AlumnoActaTraslado` o con el concepto correspondiente;
* el `Tipo` que determine su significado;
* y la precisión temporal necesaria.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

**Clasificación:** requisito funcional directo.

---

#### RF-DOC-001 — Conservar el Documento necesario y su soporte

`RF-DOC-001` constituye un requisito funcional directo condicionado de `PRC-008` cuando alguna actuación del traslado requiera soporte documental.

Podrán conservarse, entre otros:

* solicitud;
* autorización;
* resolución;
* justificante;
* Documento administrativo;
* Documento aportado por el Alumno;
* u otra evidencia necesaria.

La existencia de Documento no deberá implicar automáticamente que el traslado haya sido autorizado o sea efectivo.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-DOC-002 — Relacionar y validar un Documento en su contexto funcional

`RF-DOC-002` constituye un requisito funcional directo condicionado de `PRC-008`.

Cuando un Documento intervenga en el traslado deberá poder relacionarse con el contexto funcional al que corresponda.

El Documento deberá mantenerse diferenciado de:

* autorización;
* Estado;
* efectividad;
* reconocimiento;
* y demás hechos funcionales.

Cuando un Documento procedente del `AlumnoActa` de origen pretenda utilizarse en el destino deberá comprobarse su validez y aplicabilidad conforme a las reglas correspondientes.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-ECO-007 — Gestionar las consecuencias económicas de un traslado entre Actas

`RF-ECO-007` constituye un requisito funcional directo condicionado de `PRC-008` cuando el traslado produzca consecuencias económicas.

Deberán poder determinarse y conservarse, cuando correspondan:

* nuevas `ObligacionEconomica`;
* compensaciones;
* devoluciones;
* diferencias;
* ajustes;
* Pagos;
* `ApunteContable`;
* y `ApunteCausante`.

La nueva situación económica no deberá:

* eliminar;
* modificar;
* ni reinterpretar retroactivamente

la información económica correspondiente al `AlumnoActa` de origen.

Las consecuencias económicas deberán permanecer relacionadas con el traslado cuando dicha relación resulte necesaria para su trazabilidad.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` constituye un requisito funcional directo y nuclear de `PRC-008`.

El traslado deberá conservar suficiente información funcional para poder interpretarse aunque posteriormente cambien:

* las Actas;
* sus condiciones;
* la Normativa;
* los reconocimientos;
* los Documentos;
* la situación académica;
* las condiciones económicas;
* la Configuracion;
* u otros elementos relacionados.

Los cambios posteriores no deberán modificar automáticamente el significado histórico de:

* `AlumnoActa` de origen;
* `AlumnoActa` de destino;
* ni `AlumnoActaTraslado`.

La reconstrucción del histórico funcional no deberá depender exclusivamente de `Auditoria`.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-AUD-003 — Conservar la relación entre antecedente y resultado funcional

`RF-AUD-003` constituye un requisito funcional directo y nuclear de `PRC-008`.

Cuando una operación traslade un elemento o derive una situación funcional nueva a partir de un antecedente deberá conservarse la relación necesaria entre:

* el antecedente de origen;
* y el elemento o situación resultante.

Este principio deberá aplicarse especialmente a:

* `AlumnoActa` de origen;
* `AlumnoActa` de destino;
* `AlumnoActaTraslado`;
* elementos académicos aprovechados;
* reconocimientos;
* y consecuencias derivadas del traslado.

La procedencia no deberá reconstruirse únicamente mediante coincidencias o valores actuales.

**Clasificación:** requisito funcional directo y nuclear.

---

### 11.2. Requisitos funcionales contextuales

#### RF-ALU-003 — Gestionar un cambio de titulación

`RF-ALU-003` constituye un requisito funcional contextual para `PRC-008`.

El cambio de titulación deberá mantenerse diferenciado del traslado entre Actas correspondientes al mismo Titulo.

Cuando el cambio implique una titulación diferente deberá utilizarse el proceso específico correspondiente y revisarse las condiciones aplicables al nuevo Titulo.

`PRC-008` deberá utilizar esta frontera para determinar cuándo una operación deja de constituir un traslado entre Actas.

**Clasificación:** requisito funcional contextual.

---

#### RF-ALU-004 — Reconocer antecedentes válidos conservando su procedencia

`RF-ALU-004` constituye un requisito funcional contextual para `PRC-008`.

Los hechos académicos del `AlumnoActa` de origen únicamente podrán utilizarse para satisfacer condiciones del destino cuando:

* continúen siendo válidos;
* resulten aplicables;
* y exista reconocimiento expreso cuando corresponda.

`PRC-008` deberá identificar la necesidad de reconocimiento y conservar su relación con el traslado, pero el reconocimiento funcional deberá gestionarse mediante el proceso específico correspondiente.

**Clasificación:** requisito funcional contextual.

---

#### RF-PRA-006 — Reconocer una Practica anterior conservando su trazabilidad

`RF-PRA-006` constituye un requisito funcional contextual para `PRC-008`.

Cuando una Practica realizada en el origen pueda utilizarse posteriormente en el destino deberá:

* conservarse su realización histórica;
* comprobarse su validez;
* comprobarse su aplicabilidad;
* y existir reconocimiento cuando corresponda.

No deberá generarse artificialmente un nuevo `AlumnoActaPractica` para representar el aprovechamiento.

**Clasificación:** requisito funcional contextual.

---

#### RF-ALU-006 — Determinar la situación académica final de un AlumnoActa

`RF-ALU-006` constituye un requisito funcional contextual para `PRC-008`.

El traslado podrá provocar una nueva determinación de situación académica para el `AlumnoActa` de destino.

Dicha situación deberá determinarse conforme al conjunto de condiciones que realmente le resulten aplicables.

La situación académica del origen no deberá copiarse automáticamente al destino.

`PRC-008` provoca el nuevo contexto, pero la determinación de la situación académica pertenece al proceso correspondiente.

**Clasificación:** requisito funcional contextual.

---

#### RF-DOC-003 — Determinar la evidencia necesaria para acreditar un requisito

`RF-DOC-003` constituye un requisito funcional contextual para `PRC-008`.

Cuando la reutilización de un antecedente en el destino requiera acreditación deberá utilizarse evidencia suficiente conforme a las reglas aplicables.

El traslado no deberá considerar satisfecho automáticamente un requisito únicamente por existir información en el contexto de origen.

**Clasificación:** requisito funcional contextual.

---

#### RF-DOC-004 — Validar la vigencia de una acreditación documental

`RF-DOC-004` constituye un requisito funcional contextual para `PRC-008`.

Cuando un Documento o acreditación procedente del origen esté sometido a vigencia deberá comprobarse que continúa siendo válido en el momento exigible para el destino.

**Clasificación:** requisito funcional contextual.

---

#### RF-AUD-004 — Conservar evidencia suficiente del cumplimiento de requisitos

`RF-AUD-004` constituye un requisito funcional contextual para `PRC-008`.

Cuando el cumplimiento anterior de un requisito sea relevante para decidir su posible utilización en el destino deberá poder determinarse mediante qué evidencia se consideró satisfecho.

El traslado no deberá basarse únicamente en una conclusión histórica desprovista de la trazabilidad necesaria cuando dicha evidencia resulte funcionalmente relevante.

**Clasificación:** requisito funcional contextual.

---

#### RF-SEG-001 — Determinar la autorización efectiva

`RF-SEG-001` constituye un requisito funcional transversal y contextual para `PRC-008`.

Cuando solicitar, autorizar, ejecutar o consolidar un traslado constituya una operación protegida deberá comprobarse la autorización efectiva del Usuario correspondiente.

La autorización técnica deberá mantenerse diferenciada de la validez funcional del traslado.

**Clasificación:** requisito funcional transversal y contextual.

---

### 11.3. Requisitos fuera de la trazabilidad directa

No deberán considerarse requisitos funcionales directos de `PRC-008` aquellos cuyo objeto principal sea:

* definir o modificar las condiciones generales de un Titulo;
* preparar un Acta;
* realizar una incorporación ordinaria no derivada de traslado;
* realizar una Practica;
* generar un Resultado;
* gestionar una convocatoria de Examen;
* reconocer antecedentes como proceso independiente;
* acreditar evidencia como proceso independiente;
* determinar completamente la situación académica del destino;
* ejecutar un cambio de titulación;
* gestionar completamente ObligacionesEconomicas y Pagos;
* realizar la contabilidad derivada;
* gestionar comunicaciones;
* planificar actividades;
* gestionar recursos;
* gestionar Desplazamientos;
* emitir el Titulo;
* ni cerrar un Acta.

`PRC-008` podrá provocar o consumir hechos correspondientes a estos ámbitos, pero no deberá asumir sus procesos especializados completos.

---

### 11.4. Síntesis de trazabilidad funcional directa

La revisión transversal de `RF-000` determina como requisitos funcionales directos de `PRC-008`:

| Requisito | Función dentro de `PRC-008` |
| -------------- | ------------------------------------------------------------------------- |
| `RF-ALU-002` | Ejecutar el traslado conservando origen, destino y `AlumnoActaTraslado` |
| `RF-ALU-001` | Conservar de forma independiente las participaciones del Alumno |
| `RF-NOR-001` | Determinar la Normativa aplicable cuando resulte necesaria |
| `RF-NOR-002` | Conservar el contexto normativo histórico cuando corresponda |
| `RF-CAL-001` | Representar las Fechas funcionales del traslado |
| `RF-DOC-001` | Conservar Documento cuando resulte necesario |
| `RF-DOC-002` | Relacionar y validar Documento en su contexto |
| `RF-ECO-007` | Gestionar las consecuencias económicas cuando existan |
| `RF-AUD-001` | Conservar el significado histórico independientemente de Auditoria |
| `RF-AUD-003` | Conservar la relación entre origen y resultado funcional |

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

---

### 11.5. Criterio de frontera funcional

La trazabilidad de `PRC-008` deberá interpretarse conforme al siguiente principio:

**PRC-008 crea una nueva participación en el Acta de destino y conserva su relación con la participación de origen; no traslada físicamente el mismo AlumnoActa ni copia automáticamente sus hechos asociados.**

Por tanto:

* Alumno permanece siendo la misma identidad;
* `AlumnoActa` de origen permanece como participación histórica;
* `AlumnoActa` de destino constituye una nueva participación;
* `AlumnoActaTraslado` relaciona ambas participaciones;
* antecedente aprovechable no equivale a antecedente reconocido;
* traslado no equivale a reconocimiento;
* traslado no equivale a cambio de titulación;
* Pago histórico no equivale a nueva obligación económica;
* situación académica de origen no equivale a situación académica de destino;
* y Auditoria no sustituye el histórico funcional.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas de negocio directas

#### RN-ALU-004 — Traslado mediante AlumnoActaTraslado

`RN-ALU-004` constituye la regla de negocio directa y nuclear de `PRC-008`.

Cuando un Alumno deba pasar desde un Acta de origen a otra Acta de destino deberá:

* conservarse el `AlumnoActa` de origen;
* crearse el `AlumnoActa` correspondiente al destino;
* y representarse la relación histórica mediante `AlumnoActaTraslado`.

El traslado no deberá:

* eliminar;
* sustituir;
* ni modificar retroactivamente

el `AlumnoActa` de origen.

Ambos `AlumnoActa` deberán corresponder al mismo Alumno.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ALU-005 — Trazabilidad de AlumnoActaTraslado

`RN-ALU-005` constituye una regla de negocio directa y nuclear de `PRC-008`.

Todo `AlumnoActaTraslado` deberá permitir identificar:

* el `AlumnoActa` de origen;
* y el `AlumnoActa` de destino.

Cuando resulte necesario deberá poder conservar también:

* motivo;
* Fechas;
* Estado;
* reconocimientos;
* Documento;
* observaciones;
* y demás circunstancias relevantes.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ALU-001 — Participación mediante AlumnoActa

`RN-ALU-001` constituye una regla de negocio directa de `PRC-008`.

La participación del Alumno en el Acta de destino deberá representarse mediante un nuevo `AlumnoActa` propio.

No deberá reutilizarse el `AlumnoActa` de origen para representar la nueva participación.

**Clasificación:** regla de negocio directa.

---

#### RN-ALU-002 — Independencia de las participaciones

`RN-ALU-002` constituye una regla de negocio directa y nuclear de `PRC-008`.

Las participaciones del mismo Alumno en diferentes Actas deberán conservarse de forma independiente.

Una participación posterior no deberá sustituir ni modificar automáticamente las participaciones anteriores.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ALU-003 — Conservación del historial académico

`RN-ALU-003` constituye una regla de negocio directa y nuclear de `PRC-008`.

La evolución académica del Alumno deberá poder reconstruirse a partir de:

* sus distintos `AlumnoActa`;
* `AlumnoActaTraslado`;
* y los hechos académicos conservados.

El traslado deberá contribuir a dicha trazabilidad sin reescribir el histórico anterior.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-NOR-001 — Identificación de la Normativa aplicable

`RN-NOR-001` constituye una regla de negocio directa condicionada de `PRC-008`.

Cuando el traslado dependa de Normativa deberá poder determinarse la disposición aplicable.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-002 — Aplicación de Normativa según vigencia y ámbito

`RN-NOR-002` constituye una regla de negocio directa condicionada de `PRC-008`.

Una disposición solo deberá utilizarse cuando resulte aplicable conforme a:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* y ámbito funcional.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-003 — Conservación de la referencia normativa

`RN-NOR-003` constituye una regla de negocio directa condicionada de `PRC-008`.

Cuando una condición o decisión del traslado dependa de Normativa deberá conservarse o poder reconstruirse la referencia necesaria para conocer qué disposición justificaba dicha condición o decisión.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-004 — No retroactividad automática de cambios normativos

`RN-NOR-004` constituye una regla de negocio directa condicionada de `PRC-008`.

Los cambios normativos posteriores no deberán alterar automáticamente:

* el traslado histórico;
* su causa;
* su validez;
* sus condiciones;
* ni sus consecuencias ya producidas

cuando deban interpretarse conforme al contexto normativo anterior.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CAL-001 — Conservación de Fechas funcionales

`RN-CAL-001` constituye una regla de negocio directa de `PRC-008`.

Las Fechas con significado funcional deberán conservarse cuando sean necesarias para interpretar correctamente el traslado.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica

`RN-CAL-002` constituye una regla de negocio directa de `PRC-008`.

Las marcas temporales técnicas no deberán sustituir:

* Fecha de solicitud;
* Fecha de autorización;
* Fecha de resolución;
* Fecha de efectividad;
* ni otras Fechas funcionales del traslado.

**Clasificación:** regla de negocio directa.

---

#### RN-DOC-001 — Conservación de Documento necesario

`RN-DOC-001` constituye una regla de negocio directa condicionada de `PRC-008`.

Cuando el traslado requiera soporte documental deberá conservarse el Documento necesario para:

* acreditar;
* justificar;
* o reconstruir

la actuación correspondiente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-002 — Documento asociado a su contexto

`RN-DOC-002` constituye una regla de negocio directa condicionada de `PRC-008`.

El Documento deberá poder relacionarse con:

* `AlumnoActaTraslado`;
* solicitud;
* autorización;
* resolución;
* `AlumnoActa`;
* u otro contexto funcional correspondiente.

La existencia de Documento no deberá implicar automáticamente:

* aprobación;
* vigencia;
* reconocimiento;
* ni efectividad del traslado.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-ECO-009 — Efectos económicos de AlumnoActaTraslado

`RN-ECO-009` constituye una regla de negocio directa condicionada de `PRC-008`.

Cuando `AlumnoActaTraslado` produzca consecuencias económicas deberán determinarse y conservarse los nuevos hechos económicos necesarios sin eliminar ni modificar la información económica correspondiente al `AlumnoActa` de origen.

Las:

* compensaciones;
* devoluciones;
* diferencias;
* y ajustes

deberán mantenerse de forma trazable.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-AUD-001 — Conservación del histórico funcional

`RN-AUD-001` constituye una regla de negocio directa y nuclear de `PRC-008`.

Los cambios posteriores no deberán modificar automáticamente el significado funcional del traslado ni de las participaciones relacionadas.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

`RN-AUD-002` constituye una regla de negocio directa y nuclear de `PRC-008`.

La información necesaria para reconstruir:

* origen;
* destino;
* motivo;
* Fechas;
* reconocimientos;
* Documentos;
* elementos aprovechados;
* y consecuencias del traslado

no deberá depender exclusivamente de `Auditoria`.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-005 — Conservación de origen y destino funcional

`RN-AUD-005` constituye una regla de negocio directa y nuclear de `PRC-008`.

Cuando una operación traslade o derive funcionalmente un elemento a partir de otro deberá conservarse la relación necesaria para identificar:

* el antecedente de origen;
* y el elemento o situación resultante.

Esta regla resulta especialmente aplicable a `AlumnoActaTraslado` y a los elementos aprovechados en el nuevo contexto.

**Clasificación:** regla de negocio directa y nuclear.

---

### 12.2. Reglas de negocio contextuales

#### RN-ALU-006 — Cambio de titulación

`RN-ALU-006` constituye una regla de negocio contextual para `PRC-008`.

El cambio de titulación deberá mantenerse diferenciado del traslado entre Actas correspondientes al mismo Titulo.

Cuando el cambio implique una titulación diferente deberá utilizarse el proceso específico correspondiente.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-008 — Reconocimiento de antecedentes del Alumno

`RN-ALU-008` constituye una regla de negocio contextual para `PRC-008`.

Un antecedente procedente del origen solo podrá utilizarse para cumplir una condición posterior cuando:

* resulte válido;
* sea aplicable;
* y sea reconocido expresamente cuando corresponda.

El traslado no deberá generar dicho reconocimiento automáticamente.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-009 — Conservación de la procedencia del reconocimiento

`RN-ALU-009` constituye una regla de negocio contextual para `PRC-008`.

Cuando un elemento del origen sea reconocido para producir efectos en el destino deberá conservarse la relación con el antecedente que justificó dicho reconocimiento.

**Clasificación:** regla de negocio contextual.

---

#### RN-PRA-006 — Reconocimiento de una realización anterior

`RN-PRA-006` constituye una regla de negocio contextual para `PRC-008`.

Una Practica anterior únicamente podrá utilizarse en el destino cuando continúe siendo válida, resulte aplicable y sea reconocida cuando corresponda.

**Clasificación:** regla de negocio contextual.

---

#### RN-PRA-007 — Trazabilidad del reconocimiento de Practica

`RN-PRA-007` constituye una regla de negocio contextual para `PRC-008`.

Cuando una Practica del origen sea utilizada para satisfacer una condición en destino deberá conservarse la relación con el `AlumnoActaPractica` u otro antecedente que justifique el reconocimiento.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-012 — Determinación de la situación académica final

`RN-ALU-012` constituye una regla de negocio contextual para `PRC-008`.

El nuevo `AlumnoActa` deberá disponer de su propia situación académica conforme a las condiciones que realmente le resulten aplicables.

La situación del origen no deberá trasladarse automáticamente.

**Clasificación:** regla de negocio contextual.

---

#### RN-DOC-003 — Acreditación documental de requisito

`RN-DOC-003` constituye una regla de negocio contextual para `PRC-008`.

Cuando un antecedente o requisito procedente del origen necesite acreditación formal para utilizarse en el destino deberá existir evidencia válida suficiente.

**Clasificación:** regla de negocio contextual.

---

#### RN-DOC-006 — Vigencia documental

`RN-DOC-006` constituye una regla de negocio contextual para `PRC-008`.

Cuando un Documento procedente del origen esté sometido a vigencia deberá comprobarse que continúa siendo válido en el momento en que resulte exigible en el destino.

**Clasificación:** regla de negocio contextual.

---

#### RN-AUD-006 — Trazabilidad de requisitos satisfechos

`RN-AUD-006` constituye una regla de negocio contextual para `PRC-008`.

Cuando el cumplimiento de un requisito en origen sea relevante para justificar una decisión en destino deberá poder determinarse cómo y mediante qué evidencia se consideró satisfecho.

**Clasificación:** regla de negocio contextual.

---

#### RN-AUD-007 — Trazabilidad de reconocimientos

`RN-AUD-007` constituye una regla de negocio contextual para `PRC-008`.

Todo reconocimiento utilizado para aprovechar un hecho del origen deberá conservar la relación con el antecedente que lo justifica.

**Clasificación:** regla de negocio contextual.

---

#### RN-SEG-001 — Autorización efectiva

`RN-SEG-001` constituye una regla de negocio transversal y contextual para `PRC-008`.

Cuando una actuación del traslado esté protegida deberá comprobarse la autorización efectiva del Usuario correspondiente.

La autorización técnica y la validez funcional deberán mantenerse diferenciadas.

**Clasificación:** regla de negocio transversal y contextual.

---

### 12.3. Reglas fuera de la trazabilidad directa

No deberán considerarse reglas directas de `PRC-008` aquellas cuyo objeto principal sea:

* definir las condiciones generales del Titulo;
* definir o preparar el Acta;
* realizar prácticas;
* evaluar actividades;
* gestionar convocatorias;
* reconocer antecedentes como proceso independiente;
* acreditar evidencia como proceso independiente;
* determinar completamente la situación académica;
* gestionar un cambio de titulación;
* ejecutar completamente la gestión económica;
* gestionar comunicaciones;
* planificación;
* recursos;
* Desplazamientos;
* emisión del Titulo;
* ni cierre del Acta.

Las relaciones con estos ámbitos deberán limitarse a las necesidades derivadas del traslado.

---

### 12.4. Síntesis de reglas de negocio directas

La revisión transversal de `DOM-002` determina como reglas de negocio directas de `PRC-008`:

| Regla | Función dentro de `PRC-008` |
| -------------- | ---------------------------------------------------------- |
| `RN-ALU-004` | Representar el traslado mediante `AlumnoActaTraslado` |
| `RN-ALU-005` | Conservar la trazabilidad específica del traslado |
| `RN-ALU-001` | Crear una participación propia para el Acta de destino |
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
| `RN-AUD-005` | Conservar la relación entre origen y resultado funcional |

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

---

### 12.5. Criterio de frontera de las reglas de negocio

Las reglas de `PRC-008` deberán interpretarse conforme al siguiente principio:

**el traslado conserva dos participaciones académicas distintas del mismo Alumno y establece una relación histórica explícita entre ellas; cualquier reutilización de hechos del origen debe tratarse como una consecuencia adicional y trazable, no como una copia de la participación anterior.**

Por tanto:

* origen y destino deberán ser `AlumnoActa` diferentes;
* ambos deberán corresponder al mismo Alumno;
* el origen no deberá modificarse;
* el destino no deberá ser una copia indiscriminada;
* `AlumnoActaTraslado` no equivale a reconocimiento;
* antecedente potencialmente aprovechable no equivale a antecedente aplicable;
* antecedente aplicable no equivale a antecedente reconocido;
* Practica histórica no equivale a nueva realización;
* Resultado histórico no equivale a Resultado obtenido en destino;
* requisito satisfecho en origen no equivale automáticamente a requisito satisfecho en destino;
* Documento existente no equivale automáticamente a Documento válido en destino;
* Pago histórico no equivale a nueva obligación económica;
* situación académica de origen no equivale a situación académica de destino;
* cambio de Acta no equivale a cambio de titulación;
* y Auditoria no sustituye la trazabilidad funcional del traslado.

---

## 13. Procesos relacionados

### 13.1. PRC-003 — Incorporar un Alumno a un Acta

`PRC-003` establece la participación ordinaria de un Alumno en un Acta mediante `AlumnoActa`.

`PRC-008` también deberá crear un nuevo `AlumnoActa` para el Acta de destino, pero dicha creación forma parte del traslado y deberá quedar relacionada históricamente con el `AlumnoActa` de origen mediante `AlumnoActaTraslado`.

Deberán mantenerse diferenciados:

* una incorporación ordinaria sin participación anterior relacionada;
* y una incorporación al destino producida como consecuencia de un traslado.

El traslado no deberá reutilizar ni modificar el `AlumnoActa` de origen.

---

### 13.2. PRC-005 — Reconocer antecedentes académicos

Los hechos académicos conservados en el `AlumnoActa` de origen podrán convertirse en antecedentes relevantes para el nuevo contexto.

Cuando alguno de ellos deba utilizarse para satisfacer una condición del `AlumnoActa` de destino y resulte necesario reconocimiento deberá utilizarse `PRC-005`.

`PRC-008` deberá:

* identificar los antecedentes potencialmente aprovechables;
* comprobar la necesidad de reconocimiento;
* y conservar la relación entre el traslado y los elementos aprovechados cuando resulte necesaria.

No deberá crear reconocimientos implícitos ni confundir `AlumnoActaTraslado` con el reconocimiento académico.

---

### 13.3. PRC-007 — Determinar la situación académica de un AlumnoActa

El traslado deberá conservar la situación académica del `AlumnoActa` de origen dentro de su contexto histórico.

Una vez creado el `AlumnoActa` de destino deberá poder determinarse su propia situación académica conforme a las condiciones que realmente le resulten aplicables.

Los hechos del origen únicamente deberán participar en la nueva determinación cuando:

* continúen siendo válidos;
* resulten aplicables;
* dispongan de acreditación suficiente cuando corresponda;
* y hayan sido reconocidos cuando sea necesario.

`PRC-008` no deberá copiar automáticamente la situación académica del origen al destino.

---

### 13.4. PRC-009 — Gestionar un cambio de titulación

`PRC-009` deberá mantenerse claramente diferenciado de `PRC-008`.

`PRC-008` representa el traslado entre Actas dentro del contexto funcional admitido para el mismo Titulo.

Cuando el cambio implique una titulación diferente deberá utilizarse `PRC-009`.

No deberá utilizarse `AlumnoActaTraslado` para ocultar funcionalmente un cambio de titulación.

---

### 13.5. PRC-013 — Acreditar un requisito mediante evidencia

Cuando la posible reutilización de un antecedente del origen dependa de evidencia deberá utilizarse `PRC-013` cuando la obtención, comprobación o conservación de dicha evidencia constituya un proceso funcional independiente.

`PRC-008` podrá utilizar la acreditación resultante para determinar si un elemento puede continuar siendo considerado dentro del contexto de destino.

Traslado, acreditación, reconocimiento y cumplimiento deberán mantenerse diferenciados.

---

### 13.6. PRC-015 — Gestionar obligaciones económicas y Pagos

Cuando el traslado produzca consecuencias económicas deberá intervenir el proceso económico correspondiente.

Podrán generarse, según corresponda:

* nuevas `ObligacionEconomica`;
* compensaciones;
* devoluciones;
* diferencias;
* ajustes;
* Pagos;
* `ApunteContable`;
* `ApunteCausante`;
* u otros hechos económicos válidos.

`PRC-008` deberá determinar la existencia de consecuencias económicas derivadas del traslado y conservar su trazabilidad.

La gestión económica detallada deberá mantenerse en `PRC-015`.

Los hechos económicos del `AlumnoActa` de origen no deberán modificarse retroactivamente.

---

### 13.7. PRC-017 — Cerrar un Acta

El cierre del Acta y el traslado de un Alumno deberán mantenerse como procesos funcionalmente diferenciados.

La admisibilidad de un traslado respecto de un Acta cerrada o en proceso de cierre deberá determinarse conforme a las reglas aplicables y no deberá presumirse desde `PRC-008`.

El cierre del Acta de origen no deberá:

* eliminar el `AlumnoActa` de origen;
* borrar una relación de traslado ya producida;
* ni trasladar automáticamente su situación académica al destino.

Del mismo modo, el traslado de un Alumno no deberá implicar por sí mismo el cierre general del Acta de origen.

Ambos procesos deberán conservar sus significados funcionales de forma independiente.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio general

Todo traslado deberá conservar suficiente información funcional para poder reconstruir posteriormente:

* qué Alumno fue trasladado;
* desde qué Acta;
* hacia qué Acta;
* cuál era el `AlumnoActa` de origen;
* cuál fue el `AlumnoActa` de destino;
* qué `AlumnoActaTraslado` relacionó ambas participaciones;
* qué motivo existió;
* qué Fechas resultaron relevantes;
* qué Estado correspondía cuando resultara necesario;
* qué Documentos intervinieron;
* qué antecedentes fueron considerados;
* cuáles fueron aprovechados;
* qué reconocimientos se produjeron;
* qué consecuencias económicas existieron;
* y qué recorrido posterior siguió cada participación.

---

### 14.2. Alumno

El Alumno deberá mantenerse como identidad común entre origen y destino.

El traslado no deberá duplicar al Alumno para representar el nuevo contexto.

Deberá poder reconstruirse su trayectoria mediante sus diferentes `AlumnoActa`.

---

### 14.3. AlumnoActa de origen

El `AlumnoActa` de origen deberá conservarse íntegramente como participación histórica.

Deberá poder determinarse posteriormente:

* a qué Acta pertenecía;
* qué condiciones le resultaban aplicables;
* qué actividades realizó;
* qué prácticas realizó;
* qué Resultados obtuvo;
* qué Documentos aportó;
* qué Fechas le correspondieron;
* qué hechos económicos existieron;
* qué reconocimientos tenía;
* y cuál era su situación académica.

El traslado no deberá modificar estos hechos para adaptarlos al destino.

---

### 14.4. AlumnoActa de destino

El `AlumnoActa` de destino deberá conservar su identidad funcional propia.

Deberá poder diferenciarse:

* lo producido directamente dentro del destino;
* de lo procedente del origen y aprovechado posteriormente.

El destino no deberá ocultar la procedencia de hechos anteriores cuando dicha trazabilidad resulte funcionalmente necesaria.

---

### 14.5. AlumnoActaTraslado

`AlumnoActaTraslado` deberá conservar la relación explícita entre:

* origen;
* y destino.

No deberá dependerse de inferencias basadas únicamente en:

* Alumno;
* Titulo;
* Fechas;
* coincidencia de Actas;
* Estado;
* o cualquier otro dato indirecto

para reconstruir la existencia del traslado.

---

### 14.6. Fechas del traslado

Cuando existan diferentes momentos del proceso deberán poder conservarse de forma diferenciada.

Podrán incluir, según corresponda:

* Fecha de solicitud;
* Fecha de autorización;
* Fecha de resolución;
* Fecha de efectividad;
* Fecha de cancelación;
* y demás Fechas funcionales relevantes.

La Fecha de efectividad no deberá sustituir:

* Fechas de prácticas;
* Fechas de Resultados;
* Fechas de Documentos;
* Fechas económicas;
* ni otras Fechas históricas del origen.

---

### 14.7. Motivo y Estado

Cuando resulten necesarios para interpretar el traslado deberá poder conservarse:

* motivo;
* Estado;
* y observaciones.

Estos conceptos deberán complementar la relación origen-destino y no sustituirla.

Un cambio posterior de Estado no deberá borrar los hechos necesarios para reconstruir el recorrido anterior.

---

### 14.8. Antecedentes aprovechables

Cuando un hecho del origen pueda utilizarse en el destino deberá conservarse su procedencia.

Deberá poder diferenciarse entre:

* antecedente identificado;
* antecedente válido;
* antecedente aplicable;
* antecedente reconocido cuando corresponda;
* y efecto producido en el destino.

El traslado no deberá transformar automáticamente un antecedente en cumplimiento.

---

### 14.9. Prácticas

Cuando una Practica realizada en el origen produzca efectos en el destino deberá conservarse la realización histórica original.

Deberá poder determinarse:

* qué `AlumnoActaPractica` constituye el antecedente;
* qué `TituloPractica` se pretende satisfacer en destino;
* si resultaba válido;
* si resultaba aplicable;
* y qué reconocimiento permitió su utilización cuando correspondiera.

No deberá generarse una realización ficticia en el destino.

---

### 14.10. Resultados

Los Resultados obtenidos en el origen deberán permanecer relacionados con el contexto en el que fueron producidos.

Cuando produzcan efectos en el destino deberá poder determinarse:

* cuál fue el Resultado original;
* a qué `AlumnoActa` pertenecía;
* qué actividad lo produjo;
* qué Fecha correspondía;
* y mediante qué mecanismo resultó aplicable posteriormente.

No deberán modificarse para aparentar que fueron obtenidos dentro del destino.

---

### 14.11. Requisitos y Prerrequisitos

Cuando una condición del destino se considere satisfecha utilizando un antecedente del origen deberá poder reconstruirse:

* qué condición resultaba aplicable;
* qué antecedente fue utilizado;
* cuándo se produjo;
* qué evidencia lo justificaba;
* y qué reconocimiento existió cuando fuese necesario.

Los Prerrequisitos deberán conservar especialmente la secuencia temporal exigible.

---

### 14.12. Documentos y acreditaciones

Los Documentos históricos deberán conservar su procedencia.

Cuando sean reutilizados en el destino deberá poder determinarse:

* qué Documento fue utilizado;
* qué finalidad tenía;
* si se encontraba vigente;
* para qué condición resultaba aplicable;
* y qué evidencia proporcionaba.

La reutilización no deberá eliminar su relación con el contexto original.

---

### 14.13. Consecuencias económicas

Los hechos económicos anteriores deberán permanecer relacionados con el `AlumnoActa` de origen.

Cuando el traslado produzca:

* compensación;
* devolución;
* diferencia;
* ajuste;
* nueva obligación;
* nuevo Pago;
* o cualquier otro efecto económico,

deberá conservarse como un nuevo hecho funcional cuando corresponda.

La trazabilidad deberá permitir determinar la relación entre dicho efecto y `AlumnoActaTraslado`.

---

### 14.14. Situación académica

La situación académica de origen y la situación académica de destino deberán mantenerse separadas.

El traslado no deberá reescribir la situación de origen.

La situación del destino deberá determinarse nuevamente conforme a:

* condiciones propias del destino;
* antecedentes válidos;
* reconocimientos;
* acreditaciones;
* Resultados aplicables;
* Fechas;
* Normativa;
* y demás hechos correspondientes.

---

### 14.15. Traslados sucesivos

Un mismo Alumno podrá participar en distintos traslados a lo largo de su trayectoria cuando las reglas aplicables lo permitan.

Cada traslado deberá conservar:

* su propio origen;
* su propio destino;
* sus propias Fechas;
* su motivo;
* sus consecuencias;
* y su relación mediante `AlumnoActaTraslado`.

Un traslado posterior no deberá eliminar ni sustituir la relación histórica de un traslado anterior.

La cadena completa deberá permitir reconstruir la evolución académica del Alumno.

---

### 14.16. Cambios posteriores

Los cambios legítimos posteriores en:

* Acta de origen;
* Acta de destino;
* Normativa;
* Documentos;
* reconocimientos;
* Configuracion;
* condiciones económicas;
* o cualquier otro elemento relacionado

no deberán modificar automáticamente el significado histórico del traslado ya producido.

---

### 14.17. Auditoria

Las actuaciones relevantes podrán registrarse mediante `Auditoria` conforme a las reglas generales.

Sin embargo:

**Auditoria no sustituye el histórico funcional de `AlumnoActaTraslado`.**

La reconstrucción de:

* origen;
* destino;
* Fechas;
* motivo;
* Estado;
* antecedentes;
* elementos aprovechados;
* reconocimientos;
* Documentos;
* consecuencias académicas;
* ni consecuencias económicas

deberá poder realizarse mediante los conceptos funcionales del dominio.

---

## 15. Resultado consolidado del proceso

`PRC-008` puede representarse mediante el siguiente recorrido:

`identificar Alumno`

→

`identificar AlumnoActa de origen`

→

`identificar Acta de origen`

→

`identificar Acta de destino`

→

`determinar si el cambio corresponde funcionalmente a un traslado`

→

`determinar causa del traslado`

→

`comprobar condiciones y autorización cuando correspondan`

→

`determinar Fechas funcionales`

→

`conservar íntegramente AlumnoActa de origen`

→

`crear nuevo AlumnoActa de destino`

→

`crear AlumnoActaTraslado`

→

`comprobar coherencia entre origen y destino`

→

`identificar antecedentes potencialmente aprovechables`

→

`comprobar validez`

→

`comprobar aplicabilidad`

→

`determinar necesidad de reconocimiento`

→

`identificar elementos aprovechados`

→

`determinar consecuencias económicas cuando correspondan`

→

`determinar condiciones aplicables al AlumnoActa de destino`

→

`determinar nuevamente la situación académica cuando corresponda`

→

`consolidar efectividad del traslado`

→

`comprobar coherencia global`

→

`conservar trazabilidad e histórico funcional`

El resultado constituye:

**un traslado válido, individual, contextualizado y trazable del mismo Alumno entre dos Actas diferentes, conservando el `AlumnoActa` de origen, creando un nuevo `AlumnoActa` para el destino y relacionando ambas participaciones mediante `AlumnoActaTraslado`.**

El traslado podrá producir, cuando corresponda:

* aprovechamiento de antecedentes;
* reconocimientos;
* nuevas condiciones académicas;
* nueva determinación de situación académica;
* consecuencias documentales;
* consecuencias económicas;
* nuevas Fechas;
* y demás efectos válidos derivados del cambio de contexto.

No constituye por sí mismo:

* modificación del `AlumnoActa` de origen;
* eliminación de la participación anterior;
* copia completa del origen al destino;
* reconocimiento automático de antecedentes;
* nueva realización de una Practica anterior;
* nuevo Resultado académico;
* satisfacción automática de requisitos;
* copia de la situación académica del origen;
* cambio de titulación;
* Pago;
* `ObligacionEconomica`;
* emisión del Titulo;
* ni cierre del Acta.

---

## 16. Referencias

### 16.1. Documentos de procesos

* `PRC-000 — Marco y Catálogo de Procesos`.
* `PRC-003 — Incorporar un Alumno a un Acta`.
* `PRC-005 — Reconocer antecedentes académicos`.
* `PRC-007 — Determinar la situación académica de un AlumnoActa`.
* `PRC-009 — Gestionar un cambio de titulación`.
* `PRC-013 — Acreditar un requisito mediante evidencia`.
* `PRC-015 — Gestionar obligaciones económicas y Pagos`.
* `PRC-017 — Cerrar un Acta`.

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
* `RF-ALU-002 — Gestionar un traslado entre Actas conservando su trazabilidad`.
* `RF-NOR-001 — Determinar la Normativa aplicable`.
* `RF-NOR-002 — Conservar el contexto normativo histórico`.
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`.
* `RF-DOC-001 — Conservar el Documento necesario y su soporte`.
* `RF-DOC-002 — Relacionar y validar un Documento en su contexto funcional`.
* `RF-ECO-007 — Gestionar las consecuencias económicas de un traslado entre Actas`.
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`.
* `RF-AUD-003 — Conservar la relación entre antecedente y resultado funcional`.

La trazabilidad funcional directa de `PRC-008` queda establecida en la sección 11.

---

### 16.4. Reglas de negocio

* `DOM-002 — Reglas de negocio del dominio`.

Las reglas directas y contextuales aplicables a `PRC-008` quedan establecidas en la sección 12.

---
