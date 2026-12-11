# PRC-006 — Gestionar la participación en una convocatoria de Examen

**Ajuste documental — 22/11/2026.** Las reglas de planificación y catálogo de lugares de esta revisión sustituyen las exigencias anteriores incompatibles. Los registros de revisión previos se conservan como evidencia histórica, no como verificación del ajuste actual. Se conserva el estado de la base; no se acredita una nueva ejecución SQL ni una revisión material del modelo.

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Gestionar la participación en una convocatoria de Examen |
| **Identificador** | `PRC-006` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-22 |
| **Última revisión** | 2026-11-22 |
| **Descripción** | Define el proceso mediante el que se gestiona la participación de un `AlumnoActa` en una convocatoria oficial de Examen, conservando la convocatoria efectiva, sus condiciones aplicables y la evolución administrativa y académica de dicha participación. |
| **Documentos relacionados** | `PRC-000` · `PRC-001` · `PRC-002` · `PRC-003` · `PRC-005` · `PRC-007` · `PRC-010` · `PRC-013` · `PRC-014` · `PRC-015` · `PRC-017` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `PRC-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | Alumno, AlumnoActa, AlumnoActaConvocatoria, TituloConvocatoriaExamen, Examen, convocatoria, participación, inscripción, admisión, presentación, LugarExamen, Fecha, Plazo, Documento, Estado, tasa, Resultado |

---

## Índice


- [Coordinación de planificación y participación — 2026-11-22](#coordinación-de-planificación-y-participación--2026-11-22)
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

El propósito de `PRC-006` es describir el recorrido funcional mediante el que se gestiona la participación de un `AlumnoActa` en una convocatoria oficial de Examen.

La participación deberá quedar representada mediante `AlumnoActaConvocatoria` respecto de la `TituloConvocatoriaExamen` efectivamente utilizada.

El proceso deberá permitir determinar, cuando corresponda:

* qué `AlumnoActa` participa;
* en qué `TituloConvocatoriaExamen` participa;
* cuál es la convocatoria efectiva utilizada;
* si dicha convocatoria coincide o no con la prevista inicialmente para el Acta;
* qué condiciones resultan aplicables;
* qué Fechas y Plazos afectan a la participación;
* qué inscripción o matriculación se ha producido;
* cuál es la situación de admisión;
* qué tasa oficial resulta aplicable cuando corresponda;
* qué Documento o evidencia resulta necesaria;
* qué `LugarExamen` ha sido asignado o utilizado;
* si se ha producido presentación o no presentación;
* qué incidencias afectan a la participación;
* y qué información histórica debe conservarse.

La participación en una convocatoria deberá mantenerse diferenciada de:

* la convocatoria prevista para el Acta;
* la definición general de la `TituloConvocatoriaExamen`;
* la realización material del Examen;
* el Resultado académico obtenido;
* la situación académica final del `AlumnoActa`;
* y la obtención del Titulo.

La existencia de un `AlumnoActaConvocatoria` no deberá implicar automáticamente:

* que el Alumno haya sido admitido definitivamente;
* que se haya presentado al Examen;
* que exista Resultado;
* que el Examen haya sido superado;
* ni que el Titulo haya sido obtenido.

---

## 2. Alcance

### 2.1. Incluido en el proceso

El proceso comprende, cuando corresponda:

* identificación del `AlumnoActa`;
* identificación del Titulo y del Examen aplicables;
* identificación de la `TituloConvocatoriaExamen`;
* determinación de la convocatoria efectiva en la que participará el `AlumnoActa`;
* creación o consolidación de `AlumnoActaConvocatoria`;
* conservación de la relación entre `AlumnoActa` y `TituloConvocatoriaExamen`;
* comprobación de las condiciones aplicables a la convocatoria;
* comprobación de Fechas y Plazos;
* gestión de la intención de presentación cuando deba conservarse;
* gestión de la inscripción o matriculación en la convocatoria;
* gestión de la admisión provisional;
* gestión de la admisión definitiva;
* gestión de la no admisión;
* identificación y conservación de la tasa oficial cuando corresponda;
* relación con los Documentos necesarios;
* determinación del `LugarExamen` aplicable;
* conservación del `LugarExamen` asignado o efectivamente utilizado cuando resulte necesario;
* gestión de la presentación;
* gestión de la no presentación;
* conservación de incidencias;
* conservación del Estado de la participación cuando corresponda;
* determinación de las Fechas funcionales relevantes;
* conservación de observaciones propias de la participación;
* comprobación de coherencia;
* y conservación del histórico funcional.

La participación deberá poder gestionarse aunque la convocatoria efectiva sea distinta de la prevista inicialmente para el Acta.

---

### 2.2. Fuera del proceso

No pertenece directamente a `PRC-006`:

* definir la estructura general del Examen de un Titulo;
* crear o modificar el Titulo;
* crear o preparar un Acta;
* incorporar un Alumno al Acta;
* definir con carácter general una `TituloConvocatoriaExamen`;
* sustituir las condiciones oficiales de una convocatoria;
* modificar la Normativa aplicable;
* modificar los Plazos oficiales;
* modificar los lugares oficiales disponibles únicamente para adaptar la convocatoria a un Alumno;
* realizar materialmente el Examen;
* generar por sí mismo el Resultado académico del Examen;
* generar por sí mismo el Resultado correspondiente a un `AlumnoExamenModulo`;
* generar por sí mismo el Resultado correspondiente a un `AlumnoExamenMateria`;
* interpretar el Estado administrativo de la participación como Resultado académico;
* considerar automáticamente superado el Examen por haberse producido presentación;
* determinar por sí mismo la situación académica final del `AlumnoActa`;
* considerar automáticamente obtenido el Titulo;
* ni sustituir los procesos económicos, documentales o de evaluación que constituyan hechos funcionales independientes.

Estas responsabilidades pertenecen a otros procesos o ámbitos funcionales.

---

### 2.3. Convocatoria oficial de Examen

Una convocatoria oficial de Examen deberá representarse mediante `TituloConvocatoriaExamen`.

Una `TituloConvocatoriaExamen` representa el contexto oficial dentro del que puede producirse la participación de uno o varios `AlumnoActa`.

Podrá conservar, según corresponda:

* Fechas;
* Plazos;
* Documento oficial;
* ámbito territorial;
* organismo competente;
* Normativa;
* condiciones administrativas;
* condiciones temporales;
* lugares oficiales;
* tasa oficial;
* Estado;
* referencia oficial;
* y demás condiciones aplicables.

Un Titulo que requiera Examen podrá disponer de múltiples `TituloConvocatoriaExamen` a lo largo del tiempo.

La existencia de una convocatoria no deberá implicar que todos los `AlumnoActa` relacionados con el Titulo o con un Acta participen en ella.

---

### 2.4. Participación mediante AlumnoActaConvocatoria

`AlumnoActaConvocatoria` representa la participación administrativa y académica de un `AlumnoActa` en una `TituloConvocatoriaExamen` determinada.

Conceptualmente:

`AlumnoActa 1 — 0..* AlumnoActaConvocatoria`

`TituloConvocatoriaExamen 1 — 0..* AlumnoActaConvocatoria`

Un `AlumnoActa` podrá:

* utilizar la convocatoria prevista inicialmente para el Acta;
* participar en otra convocatoria válida para el mismo Titulo;
* no disponer todavía de convocatoria;
* o participar en varias convocatorias a lo largo de su trayectoria cuando resulte necesario.

`AlumnoActaConvocatoria` deberá conservar la información propia de la participación concreta y no deberá utilizarse como sustituto de la definición general de `TituloConvocatoriaExamen`.

---

### 2.5. Convocatoria prevista y convocatoria efectiva

La convocatoria prevista para un Acta y la convocatoria efectivamente utilizada por un `AlumnoActa` deberán mantenerse diferenciadas.

Un Acta podrá disponer de cero o una referencia prevista a `TituloConvocatoriaExamen` como apoyo para su planificación.

Dicha referencia:

* podrá no existir;
* podrá servir como previsión organizativa;
* no deberá obligar a todos los `AlumnoActa` a participar en ella;
* y no deberá sustituir la participación individual de cada Alumno.

Cuando un `AlumnoActa` participe en una convocatoria, dicha participación deberá conservarse mediante `AlumnoActaConvocatoria`.

La convocatoria efectiva podrá coincidir con la prevista para el Acta o ser otra convocatoria válida.

Los cambios posteriores en la convocatoria prevista para el Acta no deberán modificar las participaciones históricamente conservadas mediante `AlumnoActaConvocatoria`.

---

### 2.6. Participación y Resultado

La participación administrativa y académica en una convocatoria y el Resultado obtenido en el Examen deberán mantenerse como hechos funcionalmente diferenciados.

`AlumnoActaConvocatoria`

→ representa la participación del `AlumnoActa` en la convocatoria.

`Resultado`

→ representa el resultado académico obtenido en una actividad evaluable.

Por tanto, la existencia de `AlumnoActaConvocatoria` no deberá implicar automáticamente:

* presentación;
* evaluación;
* existencia de Resultado;
* Resultado favorable;
* superación del Examen;
* ni obtención del Titulo.

Del mismo modo, el Estado administrativo de `AlumnoActaConvocatoria` no deberá utilizarse como sustituto del Resultado académico.

Cuando exista Resultado, este deberá conservarse mediante los mecanismos académicos correspondientes.

---

### 2.7. LugarExamen

**Precisión vigente de alcance — 22/11/2026:** El catálogo de lugares se amplía según las necesidades de las Actas y las participaciones y permite reutilizar identidades. No se exige precargar todos los lugares ni mantener una relación exhaustiva de sedes por convocatoria. La convocatoria y el lugar previstos del Acta son opcionales y modificables por el Gestor sin historial obligatorio de sus previsiones anteriores. Cada participación conserva su convocatoria y lugar propios; cambiar la previsión no los modifica, y otra convocatoria real se registra como otra participación sin borrar la anterior ni sus Resultados. La validez de un lugar para una convocatoria se comprueba con la información oficial o evidencia pertinente; no se deduce de su mera presencia en el catálogo. Lugar físico y Administración convocante no son equivalentes. No se reconoce automáticamente un aprobado parcial por coincidencia de lugar o territorio.

Cuando la convocatoria se desarrolle en uno o varios lugares deberá poder determinarse el `LugarExamen` aplicable.

Los lugares oficialmente disponibles deberán pertenecer al contexto del `TituloConvocatoriaExamen` correspondiente.

Cuando un `TituloConvocatoriaExamen` permita varios lugares, `AlumnoActaConvocatoria` deberá poder conservar, cuando resulte necesario:

* el `LugarExamen` asignado;
* el `LugarExamen` efectivamente utilizado;
* o ambos cuando representen hechos funcionales diferentes.

El lugar previsto inicialmente para el Acta no deberá sustituir automáticamente:

* el lugar oficial de la convocatoria;
* el lugar asignado al Alumno;
* ni el lugar efectivamente utilizado.

Los cambios posteriores en los lugares disponibles no deberán modificar retroactivamente el `LugarExamen` histórico correspondiente a una participación ya producida.

---

### 2.8. Fechas y Plazos

Las Fechas y Plazos aplicables a la convocatoria deberán mantenerse diferenciados según su significado funcional.

Podrán existir, cuando corresponda:

* Fecha oficial de convocatoria;
* Fecha de apertura de inscripción;
* Fecha límite de inscripción;
* Fecha de admisión;
* Fecha de publicación;
* Fecha de Examen;
* Fecha asignada individualmente;
* Fecha de presentación;
* Fecha de no presentación;
* Fecha de resolución de incidencias;
* y demás Fechas funcionales necesarias.

Los Plazos deberán interpretarse conforme al contexto oficial correspondiente.

La existencia de una Fecha prevista para el Acta no deberá sustituir una Fecha oficial o individual aplicable al `AlumnoActaConvocatoria`.

Las marcas temporales técnicas no deberán utilizarse como sustituto de las Fechas funcionales.

---

### 2.9. Inscripción y matriculación

Cuando la participación requiera inscripción o matriculación en la convocatoria, dicho hecho deberá conservarse dentro de `AlumnoActaConvocatoria`.

La inscripción deberá mantenerse diferenciada de:

* intención de presentación;
* admisión;
* presentación efectiva;
* Resultado;
* y superación del Examen.

La existencia de una inscripción no deberá implicar automáticamente que el Alumno:

* haya sido admitido;
* vaya a presentarse;
* se haya presentado;
* ni haya obtenido Resultado.

Cuando existan Plazos de inscripción deberá comprobarse su cumplimiento conforme a las condiciones aplicables.

---

### 2.10. Admisión

La situación de admisión deberá poder conservarse cuando forme parte del procedimiento de participación.

Podrán diferenciarse, cuando corresponda:

* admisión provisional;
* admisión definitiva;
* no admisión;
* y cualquier otra situación administrativa prevista por las reglas aplicables.

La admisión deberá mantenerse diferenciada de:

* inscripción;
* presentación;
* Resultado;
* y situación académica final.

Una admisión definitiva permitirá continuar el recorrido de participación cuando corresponda, pero no deberá implicar automáticamente presentación ni superación.

---

### 2.11. Presentación y no presentación

Deberá poder conservarse si el Alumno:

* se presentó efectivamente al Examen;
* o no se presentó.

La presentación constituye un hecho diferente de:

* inscripción;
* admisión;
* participación administrativa;
* Resultado;
* y superación.

La no presentación deberá conservarse cuando resulte necesaria para interpretar correctamente la participación histórica.

No deberá generarse artificialmente un Resultado académico únicamente para representar una no presentación cuando Estado, incidencia u otro concepto del dominio sea el mecanismo funcional adecuado.

---

### 2.12. Estado

`AlumnoActaConvocatoria` podrá conservar un Estado cuando resulte necesario representar la evolución de su participación.

El Estado deberá describir la situación administrativa o funcional correspondiente sin sustituir otros hechos del dominio.

En particular, Estado no deberá utilizarse como sustituto de:

* Resultado;
* Fecha;
* Documento;
* Pago;
* admisión;
* presentación;
* no presentación;
* ni incidencia

cuando dichos conceptos deban conservarse separadamente.

---

### 2.13. Documento

La participación podrá requerir o relacionarse con Documentos cuando las condiciones aplicables así lo establezcan.

Podrán resultar relevantes, según el contexto:

* Documento oficial de convocatoria;
* justificante de inscripción;
* documentación presentada;
* resolución de admisión;
* justificante de Pago;
* acreditaciones exigibles;
* Documento relacionado con una incidencia;
* u otros Documentos necesarios.

La mera existencia de un Documento no deberá implicar automáticamente que la condición correspondiente se encuentre satisfecha.

Documento, evidencia, Estado y Resultado deberán conservar responsabilidades diferenciadas.

---

### 2.14. Tasa oficial

Determinadas convocatorias podrán exigir una tasa oficial.

La tasa asociada a la participación en Examen deberá mantenerse diferenciada de:

* precio del curso;
* importe general correspondiente al `AlumnoActa`;
* otros Pagos internos;
* tasas de expedición;
* y demás obligaciones económicas de distinta naturaleza.

Cuando corresponda deberá poder conservarse la relación entre:

* Alumno;
* `AlumnoActa`;
* `AlumnoActaConvocatoria`;
* `TituloConvocatoriaExamen`;
* concepto económico;
* importe;
* Fecha;
* Pago;
* y referencia oficial aplicable.

`PRC-006` deberá utilizar el estado económico necesario para determinar la participación cuando el Pago de la tasa constituya una condición exigible.

La generación, gestión y conciliación económica deberán permanecer en el proceso económico correspondiente.

---

### 2.15. Incidencias

Las incidencias propias de una participación deberán poder conservarse cuando resulten necesarias para interpretar correctamente su recorrido.

Una incidencia podrá afectar, según corresponda, a:

* inscripción;
* admisión;
* documentación;
* Pago;
* Fecha;
* LugarExamen;
* presentación;
* o cualquier otra condición de participación.

La existencia de una incidencia no deberá eliminar ni sobrescribir los hechos anteriores necesarios para reconstruir el histórico.

---

### 2.16. Resultado

Cuando la participación desemboque en una evaluación deberán conservarse los Resultados académicos mediante los conceptos correspondientes.

El Resultado deberá permanecer diferenciado de `AlumnoActaConvocatoria`.

Según la estructura del Examen y el nivel de detalle necesario podrán existir:

* Resultado general de Examen;
* Resultado conservado mediante `AlumnoExamenModulo`;
* Resultado conservado mediante `AlumnoExamenMateria`;
* u otros Resultados admitidos por el dominio.

La existencia de un Resultado favorable no deberá implicar automáticamente la obtención del Titulo cuando existan otras condiciones pendientes.

`PRC-006` deberá proporcionar y conservar el contexto de participación necesario para relacionar posteriormente dichos Resultados, pero no deberá utilizar el Estado administrativo de `AlumnoActaConvocatoria` como sustituto del Resultado académico.

---

### 2.17. Repetición y múltiples convocatorias

Un `AlumnoActa` podrá participar en varias convocatorias a lo largo de su trayectoria cuando las condiciones aplicables lo permitan.

Cada participación deberá conservarse mediante su propio `AlumnoActaConvocatoria`.

Una participación posterior no deberá:

* sustituir;
* eliminar;
* ni modificar retroactivamente

una participación anterior.

Cuando exista repetición del Examen deberán conservarse separadamente los diferentes intentos y sus contextos correspondientes.

---

### 2.18. Histórico funcional

Cada participación deberá conservar suficiente información para poder determinar posteriormente:

* qué `AlumnoActa` participó;
* en qué `TituloConvocatoriaExamen`;
* qué convocatoria fue efectivamente utilizada;
* qué Fechas y Plazos resultaron aplicables;
* qué inscripción se realizó;
* cuál fue la situación de admisión;
* qué Documentos fueron relevantes;
* qué tasa resultaba aplicable cuando corresponda;
* qué `LugarExamen` fue asignado o utilizado;
* si hubo presentación o no presentación;
* qué incidencias se produjeron;
* y qué relación existió posteriormente con los Resultados académicos.

Los cambios posteriores en:

* Acta;
* convocatoria prevista;
* `TituloConvocatoriaExamen`;
* Normativa;
* lugares;
* Fechas;
* Plazos;
* condiciones administrativas;
* tasas;
* Configuracion;
* u otras fuentes relacionadas

no deberán modificar automáticamente el significado histórico del `AlumnoActaConvocatoria`.

La reconstrucción del histórico funcional no deberá depender exclusivamente de Auditoria.

---

## 3. Objetivo del proceso

El objetivo de `PRC-006` es:

**gestionar la participación individual de un `AlumnoActa` en un `TituloConvocatoriaExamen` mediante `AlumnoActaConvocatoria`, conservando las condiciones administrativas, temporales, territoriales y funcionales que permitan interpretar correctamente dicha participación.**

El proceso deberá permitir mantener diferenciados:

* el Examen exigido para el Titulo;
* la estructura académica del Examen;
* el `TituloConvocatoriaExamen`;
* la convocatoria prevista para el Acta;
* la convocatoria efectivamente utilizada;
* el `AlumnoActaConvocatoria`;
* la inscripción;
* la admisión;
* la presentación;
* el Resultado;
* y la situación académica final.

---

## 4. Inicio

`PRC-006` podrá iniciarse cuando exista la necesidad de gestionar la participación de un `AlumnoActa` en una convocatoria oficial de Examen.

Para iniciar el proceso deberá poder determinarse suficientemente:

* el `AlumnoActa`;
* el Titulo correspondiente;
* que el Examen resulte aplicable al Titulo;
* y el `TituloConvocatoriaExamen` que pueda resultar válido para la participación.

La convocatoria podrá:

* coincidir con la prevista inicialmente para el Acta;
* ser diferente de aquella previsión;
* o requerir todavía una elección o determinación individual entre varias convocatorias válidas.

La existencia de una convocatoria prevista para el Acta no deberá provocar automáticamente la creación de participaciones para todos sus `AlumnoActa`.

---

## 5. Resultado

El resultado normal de `PRC-006` será:

**un `AlumnoActaConvocatoria` válido, contextualizado y trazable que represente la participación de un `AlumnoActa` en el `TituloConvocatoriaExamen` efectivamente utilizado.**

Dicho resultado deberá permitir conservar, cuando corresponda:

* intención de presentación;
* inscripción o matriculación;
* situación de admisión;
* tasa oficial;
* Documentos;
* Estado;
* `LugarExamen`;
* presentación;
* no presentación;
* incidencias;
* Fechas;
* observaciones;
* y demás información propia de dicha participación.

El resultado no deberá implicar automáticamente:

* la existencia de Resultado académico;
* la superación del Examen;
* la satisfacción de módulos o materias;
* el cumplimiento de todas las condiciones del Titulo;
* ni la obtención del Titulo.

---

## 6. Participantes

### 6.1. AlumnoActa

`AlumnoActa` constituye el contexto académico individual cuya participación en una convocatoria se pretende gestionar.

La convocatoria deberá relacionarse con el `AlumnoActa` concreto y no únicamente con Alumno.

Un mismo Alumno podrá disponer de diferentes `AlumnoActa`, y la participación de uno de ellos no deberá trasladarse automáticamente a otro.

---

### 6.2. Alumno

El Alumno representa la identidad académica de la Persona participante.

`PRC-006` no deberá crear un nuevo Alumno para representar una nueva convocatoria.

La identidad del Alumno y su participación concreta mediante `AlumnoActaConvocatoria` deberán mantenerse diferenciadas.

---

### 6.3. Participante responsable

Las operaciones de gestión deberán ser realizadas por participantes con responsabilidad suficiente conforme a las reglas aplicables.

La autorización del Usuario y la validez funcional de la participación deberán mantenerse diferenciadas.

La autorización técnica no deberá permitir consolidar una participación que incumpla condiciones funcionales obligatorias.

---

### 6.4. Organismo competente

Cuando la convocatoria dependa de un organismo competente deberá poder conservarse la información necesaria para identificar dicho contexto cuando resulte relevante.

El organismo podrá determinar, entre otros aspectos:

* convocatoria;
* Documento oficial;
* Fechas;
* Plazos;
* lugares;
* tasa;
* admisión;
* y demás condiciones administrativas.

`PRC-006` no deberá modificar las condiciones oficiales establecidas por dicho organismo.

---

### 6.5. LugarExamen

Cuando la convocatoria requiera Examen presencial o en ubicación determinada deberá poder identificarse el `LugarExamen` correspondiente.

Cuando existan varios lugares disponibles deberá poder conservarse el asignado o efectivo para cada `AlumnoActaConvocatoria`.

---

## 7. Información y conceptos implicados

### 7.1. Examen

Examen representa la condición o actividad evaluable que puede formar parte de las condiciones de obtención de un Titulo.

La existencia de Examen no deberá implicar automáticamente:

* existencia de una convocatoria concreta;
* participación del Alumno;
* ni existencia de Resultado.

---

### 7.2. TituloConvocatoriaExamen

`TituloConvocatoriaExamen` representa una convocatoria oficial de Examen correspondiente a un Titulo.

Deberá conservar las condiciones necesarias para interpretar la convocatoria y su ámbito de aplicación.

Un mismo Titulo podrá disponer de múltiples `TituloConvocatoriaExamen` a lo largo del tiempo.

---

### 7.3. AlumnoActaConvocatoria

`AlumnoActaConvocatoria` representa la participación administrativa y académica de un `AlumnoActa` en un `TituloConvocatoriaExamen`.

Constituye el concepto central de `PRC-006`.

Deberá permitir determinar:

* qué `AlumnoActa` participa;
* en qué convocatoria;
* cuál es su recorrido administrativo;
* y cuál fue el contexto real de dicha participación.

No deberá confundirse con Resultado.

---

### 7.4. Convocatoria prevista del Acta

El Acta podrá conservar como máximo un `TituloConvocatoriaExamen` previsto para planificación.

La previsión no deberá generar automáticamente `AlumnoActaConvocatoria`.

La participación individual deberá conservarse mediante `AlumnoActaConvocatoria`.

---

### 7.5. LugarExamen

`LugarExamen` representa el lugar válido para desarrollar el Examen dentro del contexto correspondiente.

Deberá distinguirse:

* lugar previsto para el Acta;
* lugares oficiales de la convocatoria;
* lugar asignado;
* y lugar efectivamente utilizado.

---

### 7.6. Fecha y Plazo

`Fecha` representa los hechos temporales funcionales.

Plazo representa el intervalo o límite temporal aplicable a determinadas actuaciones.

Ambos deberán conservarse conforme a su significado funcional.

---

### 7.7. Documento

Documento podrá representar:

* publicación oficial;
* acreditación;
* justificante;
* resolución;
* documentación administrativa;
* o cualquier otra evidencia exigida.

La existencia documental y la validez funcional deberán mantenerse diferenciadas.

---

### 7.8. Estado

Estado podrá representar la situación administrativa o funcional de `AlumnoActaConvocatoria`.

No deberá sustituir hechos que necesiten representación propia.

---

### 7.9. Tasa oficial

La tasa oficial de Examen constituye una obligación económica específica cuando resulte exigible.

Deberá mantenerse diferenciada de otros conceptos económicos.

---

### 7.10. Resultado

Resultado representa la consecuencia académica de una actividad evaluable.

No deberá confundirse con:

* participación;
* admisión;
* presentación;
* Estado;
* ni Pago.

---

### 7.11. Histórico funcional

La información necesaria para interpretar cada participación deberá conservarse aunque posteriormente cambien las condiciones generales o los elementos relacionados.

Auditoria no deberá sustituir dicho histórico.

---

## 8. Actividades principales

### 8.1. Identificar el AlumnoActa

Deberá identificarse el `AlumnoActa` cuya participación se pretende gestionar.

---

### 8.2. Determinar el Examen aplicable

Deberá comprobarse que el Titulo correspondiente exige Examen conforme a las condiciones aplicables.

`PRC-006` no deberá imponer Examen a un Titulo que no lo requiera.

---

### 8.3. Identificar las convocatorias válidas

Deberán determinarse los `TituloConvocatoriaExamen` que puedan resultar aplicables al `AlumnoActa`.

---

### 8.4. Determinar la convocatoria efectiva

Deberá seleccionarse o identificarse el `TituloConvocatoriaExamen` efectivamente utilizado.

La convocatoria efectiva podrá diferir de la prevista para el Acta.

---

### 8.5. Comprobar las condiciones de la convocatoria

Deberán comprobarse las condiciones aplicables, incluyendo cuando corresponda:

* Fechas;
* Plazos;
* ámbito;
* Normativa;
* Documento oficial;
* condiciones administrativas;
* lugares;
* y tasa oficial.

---

### 8.6. Constituir o identificar AlumnoActaConvocatoria

Cuando todavía no exista deberá constituirse el `AlumnoActaConvocatoria` correspondiente.

Si ya existe para la misma participación deberá utilizarse el existente y evitar duplicidades.

---

### 8.7. Gestionar la inscripción

Cuando resulte exigible deberá conservarse la inscripción o matriculación correspondiente.

---

### 8.8. Gestionar la admisión

Deberá conservarse la situación de admisión cuando forme parte del procedimiento.

---

### 8.9. Determinar las obligaciones documentales

Cuando sean necesarios Documentos deberán determinarse y relacionarse con la participación.

---

### 8.10. Determinar la tasa oficial

Cuando exista tasa oficial deberá identificarse el concepto aplicable y comprobarse su situación cuando el Pago constituya una condición necesaria.

La gestión económica detallada pertenecerá al proceso correspondiente.

---

### 8.11. Determinar el LugarExamen

Deberá conservarse el `LugarExamen` asignado o efectivo cuando resulte necesario.

---

### 8.12. Determinar las Fechas funcionales

Deberán conservarse las Fechas necesarias para interpretar la participación.

---

### 8.13. Registrar presentación o no presentación

Cuando llegue el momento correspondiente deberá poder determinarse si se produjo presentación efectiva o no presentación.

---

### 8.14. Conservar incidencias

Las incidencias relevantes deberán relacionarse con `AlumnoActaConvocatoria`.

---

### 8.15. Comprobar la coherencia de la participación

Antes de consolidar el estado correspondiente deberá comprobarse la coherencia entre:

* `AlumnoActa`;
* `TituloConvocatoriaExamen`;
* Fechas;
* Plazos;
* admisión;
* Documento;
* tasa;
* `LugarExamen`;
* presentación;
* y demás condiciones aplicables.

---

### 8.16. Conservar el contexto para la evaluación posterior

Cuando la participación produzca posteriormente Resultados deberá conservarse el contexto necesario para relacionarlos correctamente con el recorrido académico del `AlumnoActa`.

`PRC-006` no deberá utilizar Estado administrativo como sustituto de Resultado.

---

### 8.17. Conservar el histórico funcional

Deberá conservarse el significado histórico de cada participación independientemente de los cambios posteriores en la convocatoria prevista o en otros elementos relacionados.

---

## 9. Decisiones y condiciones

### 9.1. ¿El Titulo exige Examen?

Si el Examen no forma parte de las condiciones aplicables al Titulo no deberá exigirse artificialmente la participación en una convocatoria.

---

### 9.2. ¿Existe una convocatoria válida?

Deberá existir un `TituloConvocatoriaExamen` válido y aplicable al contexto correspondiente.

---

### 9.3. ¿Debe utilizarse la convocatoria prevista para el Acta?

No necesariamente.

La convocatoria prevista constituye una referencia de planificación y no una obligación individual.

---

### 9.4. ¿Existe ya AlumnoActaConvocatoria?

Deberá comprobarse si la misma participación ya está registrada.

No deberá generarse una duplicidad para representar un mismo hecho funcional.

---

### 9.5. ¿Se encuentra abierto el Plazo aplicable?

Cuando la inscripción, admisión u otra actuación dependa de Plazo deberá comprobarse que se realiza dentro del periodo permitido.

---

### 9.6. ¿Se requiere Documento?

Cuando las condiciones aplicables exijan Documento deberá disponerse de la evidencia correspondiente.

---

### 9.7. ¿Existe tasa oficial?

Cuando corresponda deberá determinarse la tasa exigible y su relación con la participación.

---

### 9.8. ¿Es necesario Pago previo?

Cuando el Pago constituya una condición de participación deberá comprobarse conforme a las reglas económicas aplicables.

La obligación económica y el Pago deberán mantenerse diferenciados de la participación académica.

---

### 9.9. ¿El LugarExamen es válido?

El lugar asignado o utilizado deberá pertenecer a los lugares válidos de la convocatoria cuando dicha condición resulte exigible.

---

### 9.10. ¿El Alumno ha sido admitido?

La admisión deberá comprobarse conforme al procedimiento aplicable.

La inscripción no deberá interpretarse automáticamente como admisión.

---

### 9.11. ¿Se produjo presentación?

Deberá distinguirse presentación efectiva de no presentación.

Ninguna de ellas deberá inferirse únicamente a partir de la inscripción o admisión.

---

### 9.12. ¿Existe Resultado?

La existencia de participación o presentación no deberá implicar automáticamente la existencia de Resultado.

Cuando exista deberá conservarse mediante el mecanismo académico correspondiente.

---

### 9.13. ¿Puede consolidarse el estado de la participación?

Solo deberá consolidarse cuando pueda interpretarse coherentemente conforme a los hechos funcionales disponibles y las condiciones aplicables.

---

## 10. Excepciones

### 10.1. Titulo sin Examen aplicable

Cuando el Titulo no exija Examen no deberá generarse una participación obligatoria en convocatoria.

---

### 10.2. Convocatoria inexistente o no válida

Cuando no exista un `TituloConvocatoriaExamen` válido no deberá consolidarse la participación como perteneciente a una convocatoria inexistente o inaplicable.

---

### 10.3. Convocatoria prevista no aplicable al Alumno

La convocatoria prevista para el Acta no deberá imponerse cuando no resulte válida o aplicable al `AlumnoActa`.

---

### 10.4. Duplicidad de AlumnoActaConvocatoria

No deberá crearse un nuevo `AlumnoActaConvocatoria` para representar dos veces la misma participación.

---

### 10.5. Inscripción fuera de Plazo

Cuando exista un Plazo obligatorio y haya finalizado, no deberá considerarse válida la inscripción salvo que exista una excepción admitida por las reglas aplicables.

---

### 10.6. Documento obligatorio ausente o inválido

Cuando una condición documental sea obligatoria y no se encuentre satisfecha deberá impedirse la actuación que dependa de ella cuando corresponda.

---

### 10.7. Tasa exigible no satisfecha

Cuando el Pago de una tasa sea requisito necesario para continuar el procedimiento, la participación no deberá avanzar al estado dependiente de dicho Pago mientras la condición no se encuentre satisfecha.

---

### 10.8. No admisión

Cuando exista no admisión deberá conservarse la participación y su situación correspondiente.

No deberá eliminarse el `AlumnoActaConvocatoria` para ocultar la no admisión.

---

### 10.9. LugarExamen no válido

Cuando el lugar asignado o utilizado no resulte válido conforme a la convocatoria deberá conservarse la incidencia correspondiente y resolverse conforme a las reglas aplicables.

---

### 10.10. No presentación

La no presentación deberá conservarse como hecho funcional cuando resulte relevante.

No deberá transformarse automáticamente en Resultado académico salvo que las reglas de evaluación establezcan expresamente dicha consecuencia.

---

### 10.11. Estado utilizado como Resultado

No deberá utilizarse un Estado administrativo como sustituto de Resultado académico.

---

### 10.12. Resultado perteneciente a otro contexto

No deberá utilizarse un Resultado correspondiente a:

* otro `AlumnoActa`;
* otra convocatoria;
* otro intento;
* otro módulo;
* otra materia;
* o cualquier otro contexto diferente

para interpretar la participación actual.

---

### 10.13. Cambio posterior de convocatoria prevista

La modificación de la convocatoria prevista para el Acta no deberá modificar los `AlumnoActaConvocatoria` históricos.

---

### 10.14. Cambio posterior de LugarExamen

Los cambios posteriores en los lugares oficiales disponibles no deberán modificar retroactivamente el lugar asignado o efectivo conservado para una participación histórica.

---

### 10.15. Repetición de Examen

Cuando el Alumno participe nuevamente en otra convocatoria deberá conservarse una nueva participación diferenciada sin sustituir los intentos anteriores.

---

### 10.16. Incidencia administrativa

Una incidencia administrativa no deberá eliminar los hechos anteriores necesarios para reconstruir el recorrido de la participación.

---

### 10.17. Información histórica insuficiente

No deberá considerarse correctamente consolidada una participación cuando su interpretación futura dependa exclusivamente de:

* valores actuales;
* convocatoria prevista actual;
* lugares actualmente disponibles;
* Estado actual;
* o datos técnicos susceptibles de modificación.

Deberá conservarse suficiente contexto funcional histórico.

---

### 10.18. Falta de autorización

Cuando el Usuario no disponga de autorización suficiente para ejecutar una operación protegida, dicha operación no deberá realizarse.

La falta de autorización deberá mantenerse diferenciada de la invalidez funcional de la participación.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos funcionales directos

#### RF-EVA-004 — Registrar la participación en una convocatoria mediante AlumnoActaConvocatoria

`RF-EVA-004` constituye un requisito funcional directo y nuclear de `PRC-006`.

Cuando un `AlumnoActa` participe en una convocatoria oficial de Examen, dicha participación deberá quedar representada mediante `AlumnoActaConvocatoria` respecto del `TituloConvocatoriaExamen` correspondiente.

La convocatoria efectivamente utilizada podrá ser diferente de la inicialmente prevista para el Acta.

La participación administrativa y académica deberá mantenerse diferenciada del Resultado obtenido en el Examen.

La existencia de `AlumnoActaConvocatoria` no deberá implicar automáticamente:

* presentación;
* Resultado;
* superación;
* ni obtención del Titulo.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-EVA-005 — Gestionar las condiciones de una convocatoria de Examen

`RF-EVA-005` constituye un requisito funcional directo y nuclear de `PRC-006`.

Deberán conservarse y aplicarse las condiciones correspondientes al `TituloConvocatoriaExamen`.

Podrán incluir, cuando corresponda:

* Fechas;
* Plazos;
* Documento oficial;
* ámbito territorial;
* condiciones temporales;
* condiciones administrativas;
* Normativa;
* condiciones de lugar;
* y `LugarExamen`.

Cuando el `TituloConvocatoriaExamen` permita varios lugares deberá poder conservarse en `AlumnoActaConvocatoria` el `LugarExamen`:

* asignado;
* o efectivamente utilizado

cuando resulte necesario diferenciarlo de otros lugares disponibles o previstos.

El lugar previsto para el Acta no deberá sustituir el lugar oficial, asignado o efectivo aplicable al Alumno.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-EVA-006 — Mantener una convocatoria prevista sin alterar las participaciones efectivas

`RF-EVA-006` constituye un requisito funcional directo de `PRC-006`.

El Acta podrá conservar como máximo un `TituloConvocatoriaExamen` previsto con finalidad de planificación.

La convocatoria prevista:

* podrá no existir;
* no deberá obligar a todos los `AlumnoActa` a participar en ella;
* y no deberá sustituir las convocatorias efectivamente utilizadas.

Cuando un `AlumnoActa` participe en una convocatoria diferente, dicha participación deberá conservarse mediante su propio `AlumnoActaConvocatoria`.

Los cambios posteriores en la convocatoria prevista no deberán modificar las participaciones históricamente registradas.

**Clasificación:** requisito funcional directo.

---

#### RF-EVA-007 — Conservar la procedencia de los Resultados de Examen

`RF-EVA-007` constituye un requisito funcional directo condicionado de `PRC-006` cuando la participación produzca un Resultado oficial.

El Resultado general, de módulo o de materia deberá poder relacionarse inequívocamente con la participación `AlumnoActaConvocatoria` que lo originó cuando esa procedencia sea necesaria para distinguir convocatorias o hechos evaluativos sucesivos.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-EVA-008 — Conservar Resultados sucesivos y revisiones sin pérdida histórica

`RF-EVA-008` constituye un requisito funcional directo condicionado cuando existan nuevas participaciones, revisiones, alegaciones o rectificaciones. El dato posterior no deberá sobrescribir sin trazabilidad el Resultado anterior.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-EVA-009 — Aplicar conservación y reconocimiento de aprobados parciales

`RF-EVA-009` constituye un requisito funcional directo condicionado cuando la Normativa permita conservar o aplicar Resultados parciales en convocatorias posteriores. La validez deberá determinarse desde su procedencia y contexto normativo, temporal y administrativo.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-EVA-003 — Conservar los Resultados académicos en su contexto

`RF-EVA-003` constituye un requisito funcional directo condicionado de `PRC-006` cuando la participación produzca o deba relacionarse con Resultado académico.

Cuando exista Resultado deberá conservarse dentro del contexto funcional al que corresponda.

Cuando el Resultado proceda de una participación concreta deberá quedar relacionado con el `AlumnoActa` correspondiente.

El Resultado deberá mantenerse diferenciado de:

* Estado;
* inscripción;
* admisión;
* presentación;
* no presentación;
* y `AlumnoActaConvocatoria`.

Un Estado administrativo no deberá utilizarse como sustituto de Resultado cuando ambos conceptos representen información funcional diferente.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-NOR-001 — Determinar la Normativa aplicable

`RF-NOR-001` constituye un requisito funcional directo de `PRC-006`.

Cuando la interpretación de una convocatoria o de una condición de participación dependa de Normativa deberá determinarse la disposición aplicable.

La determinación deberá considerar, cuando corresponda:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* y ámbito funcional.

Una disposición normativa registrada no deberá considerarse automáticamente aplicable a cualquier convocatoria.

**Clasificación:** requisito funcional directo.

---

#### RF-NOR-002 — Conservar el contexto normativo histórico

`RF-NOR-002` constituye un requisito funcional directo de `PRC-006`.

Cuando una condición, decisión o situación de la participación dependa de Normativa deberá conservarse información suficiente para determinar qué contexto normativo resultaba aplicable.

Los cambios posteriores no deberán modificar automáticamente:

* inscripciones anteriores;
* admisiones;
* no admisiones;
* Fechas;
* Plazos;
* lugares;
* condiciones históricas;
* ni demás hechos ya consolidados.

**Clasificación:** requisito funcional directo.

---

#### RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` constituye un requisito funcional directo de `PRC-006`.

Los hechos temporales con significado funcional deberán representarse mediante `Fecha`.

Podrán incluir, cuando corresponda:

* Fecha oficial de convocatoria;
* Fecha de publicación;
* Fecha de apertura de inscripción;
* Fecha límite de inscripción;
* Fecha límite de Pago;
* Fecha de admisión;
* Fecha de Examen;
* Fecha individual;
* Fecha de presentación;
* Fecha de no presentación;
* y demás hechos temporales relevantes.

Cada Fecha deberá:

* relacionarse con el concepto correspondiente;
* disponer de un `Tipo` que determine su significado;
* y conservar la precisión temporal necesaria.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

**Clasificación:** requisito funcional directo.

---

#### RF-CAL-002 — Diferenciar las Fechas oficiales de las organizativas

`RF-CAL-002` constituye un requisito funcional directo de `PRC-006`.

Cuando una Fecha haya sido determinada por:

* una administración;
* un organismo competente;
* o un `TituloConvocatoriaExamen`

y produzca efectos sobre la participación, deberá poder identificarse su carácter oficial.

La Fecha oficial deberá mantenerse diferenciada de las Fechas utilizadas exclusivamente para organización o planificación interna.

Una Fecha prevista para el Acta no deberá sustituir automáticamente la Fecha oficial aplicable.

**Clasificación:** requisito funcional directo.

---

#### RF-CAL-003 — Mantener Fechas y planificación individuales de un AlumnoActa

`RF-CAL-003` constituye un requisito funcional directo condicionado de `PRC-006`.

Cuando una Fecha individual aplicable a un `AlumnoActa` o a su `AlumnoActaConvocatoria` pueda diferir válidamente de la Fecha general del Acta o de otra previsión general, deberá conservarse dicha diferencia.

La variación individual no deberá modificar automáticamente:

* la Fecha general;
* la planificación del Acta;
* ni las Fechas correspondientes a otros participantes.

Cuando resulte necesario deberá conservarse el motivo o referencia que justifique la diferencia.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-DOC-001 — Conservar el Documento necesario y su soporte

`RF-DOC-001` constituye un requisito funcional directo condicionado de `PRC-006`.

Cuando una actuación o condición de participación requiera soporte documental deberá conservarse el Documento necesario.

Podrá corresponder, entre otros, a:

* Documento oficial de convocatoria;
* justificante de inscripción;
* resolución de admisión;
* justificante de Pago;
* Documento presentado por el Alumno;
* Documento relacionado con una incidencia;
* u otro soporte documental exigible.

No toda participación deberá requerir necesariamente los mismos Documentos.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-DOC-002 — Relacionar y validar un Documento en su contexto funcional

`RF-DOC-002` constituye un requisito funcional directo condicionado de `PRC-006`.

Los Documentos utilizados durante la participación deberán poder relacionarse con el contexto funcional al que correspondan.

La mera existencia de un Documento no deberá implicar automáticamente:

* aceptación;
* vigencia;
* admisión;
* Pago;
* cumplimiento;
* ni autorización para continuar el procedimiento.

La validez deberá determinarse conforme al contexto y a las reglas aplicables.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-ECO-003 — Diferenciar precio del curso y tasa oficial

`RF-ECO-003` constituye un requisito funcional directo condicionado de `PRC-006` cuando la convocatoria exija una tasa oficial.

La tasa oficial asociada al Examen deberá mantenerse diferenciada del precio correspondiente a la participación en el Acta.

La tasa oficial no deberá considerarse automáticamente ingreso de la Empresa o Centro cuando corresponda económicamente a:

* una administración;
* un organismo competente;
* u otro tercero.

`PRC-006` deberá utilizar la información económica necesaria para interpretar las condiciones de participación sin asumir la gestión económica completa.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` constituye un requisito funcional directo y nuclear de `PRC-006`.

La participación deberá conservar suficiente información funcional para poder interpretarse aunque posteriormente cambien:

* la convocatoria prevista;
* el `TituloConvocatoriaExamen`;
* la Normativa;
* Fechas;
* Plazos;
* lugares;
* condiciones administrativas;
* Documentos;
* tasas;
* Configuracion;
* u otros elementos relacionados.

Los cambios posteriores no deberán modificar automáticamente el significado de un `AlumnoActaConvocatoria` histórico.

La reconstrucción del significado funcional no deberá depender exclusivamente de `Auditoria`.

**Clasificación:** requisito funcional directo y nuclear.

---

### 11.2. Requisitos funcionales contextuales

#### RF-ECO-004 — Gestionar la aplicación de Pagos a ObligacionEconomica mediante PagoObligacion

`RF-ECO-004` constituye un requisito funcional contextual para `PRC-006`.

Cuando el Pago de una tasa constituya condición necesaria para continuar el procedimiento, `PRC-006` podrá utilizar la situación económica correspondiente.

La aplicación de Pagos a `ObligacionEconomica` mediante `PagoObligacion` pertenece al ámbito económico.

`PRC-006` no deberá reconstruir el estado de Pago únicamente a partir de la existencia de un Pago aislado.

**Clasificación:** requisito funcional contextual.

---

#### RF-ECO-005 — Determinar el Estado económico a partir de los hechos económicos

`RF-ECO-005` constituye un requisito funcional contextual para `PRC-006`.

Cuando la participación dependa del cumplimiento de una condición económica deberá utilizarse el Estado económico derivado de los hechos correspondientes.

La situación económica deberá mantenerse diferenciada de:

* Estado de `AlumnoActaConvocatoria`;
* Resultado;
* y situación académica final.

**Clasificación:** requisito funcional contextual.

---

#### RF-ECO-009 — Conservar un Pago externo sin generar contabilidad interna artificial

`RF-ECO-009` constituye un requisito funcional contextual para `PRC-006`.

Cuando una tasa oficial se satisfaga directamente ante una administración, organismo u otro tercero deberá poder conservarse:

* el Pago;
* su referencia;
* o el Documento acreditativo correspondiente.

No deberá generarse artificialmente contabilidad interna cuando el hecho económico se haya producido completamente fuera del circuito económico del Sistema.

`PRC-006` podrá utilizar esta información para comprobar una condición de participación, pero no deberá asumir la gestión económica general.

**Clasificación:** requisito funcional contextual.

---

#### RF-SEG-001 — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol

`RF-SEG-001` constituye un requisito funcional transversal y contextual para `PRC-006`.

Cuando una operación de participación se encuentre protegida deberá comprobarse que el Usuario dispone de autorización suficiente.

La autorización técnica y la validez funcional de la operación deberán mantenerse diferenciadas.

**Clasificación:** requisito funcional transversal y contextual.

---

#### RF-EVA-001 — Determinar si un Titulo exige Examen

`RF-EVA-001` constituye un requisito funcional contextual para `PRC-006`.

Antes de gestionar la participación en una convocatoria deberá poder determinarse si el Titulo correspondiente exige Examen.

`PRC-006` deberá utilizar dicha condición como contexto previo, pero no deberá definir ni modificar con carácter general si un Titulo requiere Examen.

**Clasificación:** requisito funcional contextual.

---

#### RF-EVA-002 — Definir la estructura aplicable a un Examen

`RF-EVA-002` constituye un requisito funcional contextual para `PRC-006`.

La estructura académica del Examen podrá utilizar:

* `TituloExamenModulo`;
* `TituloExamenMateria`;
* o ambos conceptos cuando corresponda.

`PRC-006` deberá utilizar dicha estructura cuando resulte necesaria para interpretar el contexto de los Resultados posteriores, pero no deberá definirla ni modificarla.

**Clasificación:** requisito funcional contextual.

---

#### RF-CFG-004 — Resolver la disponibilidad de funcionalidades configurables para una Empresa

`RF-CFG-004` constituye un requisito funcional contextual condicionado para `PRC-006`.

Cuando la gestión de una condición económica relacionada con una convocatoria dependa de una funcionalidad configurable, deberá poder determinarse si dicha funcionalidad se encuentra habilitada para la Empresa.

`PRC-006` utilizará el resultado para distinguir entre:

* el recorrido económico interno aplicable;
* y la conservación o acreditación de una tasa o Pago externo sin reproducir artificialmente dicho circuito interno.

La resolución general de la Configuracion efectiva no pertenece a `PRC-006`.

**Clasificación:** requisito funcional contextual condicionado.

---

### 11.3. Requisitos fuera de la trazabilidad directa

No deberán considerarse requisitos funcionales directos de `PRC-006` aquellos cuyo objeto principal sea:

* definir las condiciones generales del Titulo;
* definir la estructura general del Examen;
* crear o preparar el Acta;
* incorporar el Alumno;
* realizar una Practica;
* reconocer antecedentes;
* determinar la situación académica final;
* generar o revisar en profundidad Resultados de Examen;
* gestionar módulos o materias como proceso evaluativo independiente;
* gestionar completamente ObligacionesEconomicas y Pagos;
* generar contabilidad interna;
* gestionar comunicaciones;
* trasladar Alumnos;
* cambiar de titulación;
* ni cerrar el Acta.

La existencia de relaciones con estos ámbitos no deberá ampliar artificialmente la responsabilidad de `PRC-006`.

---

### 11.4. Síntesis de trazabilidad funcional directa

La revisión inicial de `RF-000` determina como requisitos funcionales directos de `PRC-006`:

| Requisito | Función dentro de `PRC-006` |
| --- | --- |
| `RF-EVA-004` | Representar la participación mediante `AlumnoActaConvocatoria` |
| `RF-EVA-005` | Aplicar las condiciones del `TituloConvocatoriaExamen` |
| `RF-EVA-006` | Diferenciar convocatoria prevista y convocatoria efectiva |
| `RF-EVA-003` | Conservar Resultados en su contexto cuando correspondan |
| `RF-EVA-007` | Conservar la procedencia de los Resultados de la participación |
| `RF-EVA-008` | Conservar Resultados sucesivos y revisiones sin pérdida histórica |
| `RF-EVA-009` | Aplicar conservación y reconocimiento de aprobados parciales |
| `RF-NOR-001` | Determinar la Normativa aplicable |
| `RF-NOR-002` | Conservar el contexto normativo histórico |
| `RF-CAL-001` | Representar las Fechas funcionales |
| `RF-CAL-002` | Diferenciar Fechas oficiales y organizativas |
| `RF-CAL-003` | Conservar Fechas individuales cuando correspondan |
| `RF-DOC-001` | Conservar Documento cuando resulte necesario |
| `RF-DOC-002` | Relacionar y validar Documento en su contexto |
| `RF-ECO-003` | Diferenciar la tasa oficial del precio del curso |
| `RF-AUD-001` | Conservar el significado histórico independientemente de Auditoria |

Se determinan:

**16 requisitos funcionales directos.**

Deberán distinguirse:

**Requisitos directos estructurales**

* `RF-EVA-004`;
* `RF-EVA-005`;
* `RF-EVA-006`;
* `RF-NOR-001`;
* `RF-NOR-002`;
* `RF-CAL-001`;
* `RF-CAL-002`;
* `RF-AUD-001`.

**Requisitos directos condicionados**

* `RF-EVA-003`;
* `RF-EVA-007`;
* `RF-EVA-008`;
* `RF-EVA-009`;
* `RF-CAL-003`;
* `RF-DOC-001`;
* `RF-DOC-002`;
* `RF-ECO-003`.

---

### 11.5. Criterio de frontera funcional

La trazabilidad de `PRC-006` deberá interpretarse conforme al siguiente principio:

**PRC-006 gestiona la participación de un `AlumnoActa` en una convocatoria oficial y conserva el recorrido administrativo y funcional de dicha participación, pero no sustituye la evaluación ni la gestión económica, documental o académica especializada.**

Por tanto:

* `TituloConvocatoriaExamen` representa la convocatoria oficial;
* la convocatoria prevista del Acta representa planificación;
* `AlumnoActaConvocatoria` representa la participación individual en la convocatoria efectivamente utilizada;
* Estado representa una situación administrativa o funcional;
* Resultado representa la consecuencia académica de la evaluación;
* y la situación académica final corresponde a un proceso posterior.

Estos conceptos deberán mantenerse diferenciados.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas de negocio directas

#### RN-EVA-006 — Participación mediante AlumnoActaConvocatoria

`RN-EVA-006` constituye una regla de negocio directa y nuclear de `PRC-006`.

Cuando un `AlumnoActa` participe en una convocatoria oficial de Examen, dicha participación deberá representarse mediante `AlumnoActaConvocatoria` respecto del `TituloConvocatoriaExamen` correspondiente.

La convocatoria utilizada podrá diferir de la prevista para el Acta.

La participación administrativa no deberá confundirse con Resultado académico.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-EVA-007 — Condiciones de TituloConvocatoriaExamen

`RN-EVA-007` constituye una regla de negocio directa y nuclear de `PRC-006`.

El `TituloConvocatoriaExamen` deberá respetar las condiciones:

* temporales;
* territoriales;
* administrativas;
* normativas;
* y de lugar

que resulten aplicables.

Deberán poder conservarse las Fechas, Plazos, Documento oficial, ámbito territorial y `LugarExamen` necesarios para interpretar correctamente la convocatoria.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-EVA-009 — Convocatoria prevista de un Acta

`RN-EVA-009` constituye una regla de negocio directa de `PRC-006`.

El Acta podrá disponer de cero o una referencia prevista a `TituloConvocatoriaExamen` como apoyo inicial para su organización.

La convocatoria prevista:

* no deberá obligar a todos los `AlumnoActa` a participar en ella;
* y no deberá modificar las participaciones históricas cuando cambie posteriormente.

**Clasificación:** regla de negocio directa.

---

#### RN-EVA-010 — LugarExamen efectivo de AlumnoActaConvocatoria

`RN-EVA-010` constituye una regla de negocio directa de `PRC-006`.

Cuando el `TituloConvocatoriaExamen` permita varios lugares deberá poder conservarse en `AlumnoActaConvocatoria`:

* el `LugarExamen` asignado;
* o el efectivamente utilizado.

El lugar previsto para el Acta no deberá sustituir el lugar efectivo conservado para la participación individual.

**Clasificación:** regla de negocio directa.

---

#### RN-EVA-005 — Diferencia entre Estado y Resultado

`RN-EVA-005` constituye una regla de negocio directa de `PRC-006`.

El Estado de `AlumnoActaConvocatoria` no deberá utilizarse como sustituto del Resultado académico cuando ambos conceptos representen información diferente.

Inscripción, admisión, presentación y no presentación tampoco deberán confundirse automáticamente con Resultado.

**Clasificación:** regla de negocio directa.

---

#### RN-EVA-003 — Evaluación individual

`RN-EVA-003` constituye una regla de negocio directa condicionada de `PRC-006` cuando exista Resultado relacionado con la participación.

Todo Resultado correspondiente a un Alumno deberá quedar asociado al `AlumnoActa` al que pertenezca.

No deberá mantenerse únicamente en Alumno.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-EVA-004 — Resultado de una actividad evaluable

`RN-EVA-004` constituye una regla de negocio directa condicionada de `PRC-006`.

Cuando la participación dé lugar a una actividad evaluable deberá poder conservarse el Resultado correspondiente cuando sea necesario para interpretar las condiciones académicas aplicables.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-001 — Identificación de la Normativa aplicable

`RN-NOR-001` constituye una regla de negocio directa de `PRC-006`.

Deberá poder determinarse la Normativa aplicable a la convocatoria y a las condiciones de participación que dependan de disposiciones normativas.

**Clasificación:** regla de negocio directa.

---

#### RN-NOR-002 — Aplicación de Normativa según vigencia y ámbito

`RN-NOR-002` constituye una regla de negocio directa de `PRC-006`.

Una disposición normativa solo deberá utilizarse cuando:

* se encuentre vigente;
* y corresponda al ámbito territorial, administrativo, material o funcional aplicable.

**Clasificación:** regla de negocio directa.

---

#### RN-NOR-003 — Conservación de la referencia normativa

`RN-NOR-003` constituye una regla de negocio directa de `PRC-006`.

Cuando una condición relevante de la participación dependa de Normativa deberá conservarse la referencia necesaria para determinar qué Normativa justificaba dicha condición.

**Clasificación:** regla de negocio directa.

---

#### RN-NOR-004 — No retroactividad automática de cambios normativos

`RN-NOR-004` constituye una regla de negocio directa de `PRC-006`.

La modificación posterior de una disposición normativa no deberá alterar automáticamente:

* la participación histórica;
* una inscripción;
* una admisión;
* una no admisión;
* una Fecha;
* un Plazo;
* un lugar;
* ni cualquier otra condición que deba interpretarse conforme al contexto anterior.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-001 — Conservación de Fechas funcionales

`RN-CAL-001` constituye una regla de negocio directa de `PRC-006`.

Las Fechas necesarias para interpretar la participación deberán conservarse como hechos funcionales.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica

`RN-CAL-002` constituye una regla de negocio directa de `PRC-006`.

Las marcas temporales técnicas no deberán utilizarse como sustituto de:

* Fecha de convocatoria;
* Fecha de inscripción;
* Fecha de admisión;
* Fecha de Examen;
* Fecha de presentación;
* ni demás Fechas funcionales.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-003 — Fechas oficiales

`RN-CAL-003` constituye una regla de negocio directa de `PRC-006`.

Cuando una Fecha sea determinada por una administración, organismo competente o `TituloConvocatoriaExamen`, deberá poder identificarse su carácter oficial.

Deberá mantenerse diferenciada de las Fechas exclusivamente organizativas.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-004 — Fechas individuales

`RN-CAL-004` constituye una regla de negocio directa condicionada de `PRC-006`.

Cuando una Fecha individual válida difiera de la Fecha general deberá poder conservarse sin modificar las Fechas correspondientes a otros participantes.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-001 — Conservación de Documento necesario

`RN-DOC-001` constituye una regla de negocio directa condicionada de `PRC-006`.

Deberá conservarse el Documento necesario para acreditar, justificar o reconstruir aquellas actuaciones de participación que requieran soporte documental.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-002 — Documento asociado a su contexto

`RN-DOC-002` constituye una regla de negocio directa condicionada de `PRC-006`.

Un Documento deberá poder relacionarse con el contexto funcional al que corresponda.

La existencia del Documento no deberá implicar automáticamente aceptación o cumplimiento de una condición.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-007 — Documento oficial

`RN-DOC-007` constituye una regla de negocio directa condicionada de `PRC-006`.

Cuando la convocatoria o una actuación de participación dependa de un Documento emitido, reconocido o validado por un organismo competente, deberá conservarse la información necesaria para:

* identificar dicho Documento;
* identificar su procedencia;
* y relacionarlo con el proceso o participación correspondiente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-ECO-003 — Diferencia entre precio del curso y tasa oficial

`RN-ECO-003` constituye una regla de negocio directa condicionada de `PRC-006`.

La tasa oficial exigida para una convocatoria deberá mantenerse diferenciada del precio establecido para participar en el Acta.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-AUD-001 — Conservación del histórico funcional

`RN-AUD-001` constituye una regla de negocio directa y nuclear de `PRC-006`.

Los cambios posteriores no deberán modificar automáticamente el significado funcional de una participación ya producida.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

`RN-AUD-002` constituye una regla de negocio directa y nuclear de `PRC-006`.

La información necesaria para reconstruir:

* convocatoria efectiva;
* inscripción;
* admisión;
* lugar;
* Fechas;
* presentación;
* incidencias;
* tasa;
* y demás hechos de participación

no deberá depender exclusivamente de `Auditoria`.

**Clasificación:** regla de negocio directa y nuclear.

---

### 12.2. Reglas de negocio contextuales

#### RN-EVA-001 — Examen exigido únicamente cuando corresponda

`RN-EVA-001` constituye una regla de negocio contextual para `PRC-006`.

Un Titulo solo deberá exigir Examen cuando así lo establezcan sus condiciones aplicables.

`PRC-006` deberá comprobar dicha condición antes de gestionar la participación en una convocatoria, pero no deberá crear ni modificar la exigencia general de Examen.

**Clasificación:** regla de negocio contextual.

---

#### RN-EVA-002 — Estructura del Examen

`RN-EVA-002` constituye una regla de negocio contextual para `PRC-006`.

La estructura del Examen deberá corresponder a las condiciones aplicables al Titulo y a la Normativa.

`PRC-006` utiliza dicho contexto, pero no define:

* `TituloExamenModulo`;
* `TituloExamenMateria`;
* ni la estructura general del Examen.

**Clasificación:** regla de negocio contextual.

---

#### RN-EVA-008 — Un Resultado favorable no implica la obtención automática del Titulo

`RN-EVA-008` constituye una regla de negocio contextual para `PRC-006`.

Un Resultado favorable no deberá interpretarse automáticamente como cumplimiento de todas las condiciones necesarias para obtener el Titulo.

La situación académica final deberá determinarse posteriormente considerando el conjunto de condiciones aplicables.

**Clasificación:** regla de negocio contextual.

---

#### RN-ECO-004 — Destino de la tasa oficial

`RN-ECO-004` constituye una regla de negocio contextual para `PRC-006`.

Una tasa oficial no deberá considerarse automáticamente ingreso de la Empresa o Centro cuando corresponda económicamente a una administración u organismo externo.

**Clasificación:** regla de negocio contextual.

---

#### RN-ECO-005 — Pago y ObligacionEconomica

`RN-ECO-005` constituye una regla de negocio contextual para `PRC-006`.

Cuando el Pago de una tasa sea una condición necesaria, `PRC-006` podrá utilizar la información sobre su satisfacción.

La aplicación de Pagos a `ObligacionEconomica` mediante `PagoObligacion` pertenece al ámbito económico.

La mera existencia de un Pago no deberá interpretarse automáticamente como satisfacción completa de la obligación.

**Clasificación:** regla de negocio contextual.

---

#### RN-ECO-011 — Pago externo

`RN-ECO-011` constituye una regla de negocio contextual para `PRC-006`.

Cuando una tasa se satisfaga directamente ante una administración, organismo u otro tercero podrá conservarse:

* el Pago;
* su referencia;
* o Documento acreditativo.

No deberá generarse artificialmente un `ApunteContable` cuando el hecho no afecte al circuito económico interno del Sistema.

**Clasificación:** regla de negocio contextual.

---

#### RN-SEG-001 — Autorización efectiva

`RN-SEG-001` constituye una regla de negocio transversal y contextual para `PRC-006`.

La capacidad del Usuario para realizar una operación protegida deberá determinarse conforme a los Roles y Permisos aplicables.

La autorización y la validez funcional de la participación deberán mantenerse diferenciadas.

**Clasificación:** regla de negocio transversal y contextual.

---

#### RN-CFG-008 — Habilitación de funcionalidades opcionales mediante Configuracion

`RN-CFG-008` constituye una regla de negocio contextual condicionada para `PRC-006`.

Cuando el tratamiento de una tasa oficial pueda implicar la utilización de una funcionalidad económica configurable, deberá determinarse si dicha funcionalidad se encuentra habilitada para la Empresa.

La deshabilitación de la gestión económica interna no deberá interpretarse como:

* inexistencia de la tasa oficial;
* satisfacción automática de la tasa;
* inexistencia de un Pago externo;
* desaparición de la necesidad de acreditación;
* ni eliminación de hechos históricos.

`PRC-006` deberá utilizar esta información únicamente para determinar el recorrido aplicable, sin asumir la resolución general de Configuracion.

**Clasificación:** regla de negocio contextual condicionada.

---

#### RN-EVA-011 — Procedencia del Resultado en la participación concreta

Cuando un Resultado oficial corresponda a una participación concreta deberá conservarse procedencia suficiente respecto de `AlumnoActaConvocatoria`.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-EVA-012 — Conservar intentos y Resultados sucesivos sin sobrescritura

Las participaciones y Resultados sucesivos deberán conservarse independientemente. Un Resultado posterior no deberá sustituir al anterior por el mero hecho de ser más reciente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-EVA-013 — Trazabilidad de revisión y rectificación de Resultados

Una revisión o rectificación deberá diferenciar el dato previo, la actuación que lo revisa y el dato válido posterior cuando la evolución resulte funcionalmente relevante. No deberá interpretarse automáticamente como un nuevo intento.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-EVA-014 — Conservación contextual de aprobados parciales

La validez posterior de un aprobado parcial deberá determinarse conforme a su Resultado de origen, convocatoria, estructura de Examen, ámbito competente, Normativa y condiciones temporales aplicables.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-EVA-015 — Conservación, reconocimiento y nueva evaluación son hechos distintos

La conservación de un Resultado previo no deberá generar un Resultado nuevo ficticio. Su utilización posterior deberá mantener la procedencia mediante reconocimiento, equivalencia o aplicación cuando corresponda.

**Clasificación:** regla de negocio directa condicionada.

---

### 12.3. Reglas fuera de la trazabilidad directa

No deberán considerarse reglas directas de `PRC-006` aquellas cuyo objeto principal sea:

* definir el Titulo;
* definir la estructura del Examen;
* preparar el Acta;
* incorporar un Alumno;
* realizar prácticas;
* reconocer antecedentes;
* gestionar completamente Resultados;
* revisar Resultados;
* determinar la situación académica final;
* gestionar completamente Pagos y ObligacionesEconomicas;
* generar contabilidad;
* gestionar comunicaciones;
* trasladar Alumnos;
* cambiar de titulación;
* ni cerrar el Acta.

La existencia de relaciones funcionales con estos ámbitos no deberá convertirlos en responsabilidad propia de `PRC-006`.

---

### 12.4. Síntesis de reglas de negocio directas

La revisión inicial de `DOM-002` determina como reglas de negocio directas de `PRC-006`:

| Regla | Función dentro de `PRC-006` |
| -------------- | ---------------------------------------------------------------- |
| `RN-EVA-006` | Representar la participación mediante `AlumnoActaConvocatoria` |
| `RN-EVA-007` | Aplicar las condiciones del `TituloConvocatoriaExamen` |
| `RN-EVA-009` | Diferenciar convocatoria prevista y participación individual |
| `RN-EVA-010` | Conservar el `LugarExamen` individual |
| `RN-EVA-005` | Diferenciar Estado y Resultado |
| `RN-EVA-003` | Asociar Resultado al `AlumnoActa` cuando corresponda |
| `RN-EVA-004` | Conservar Resultado de actividad evaluable cuando corresponda |
| `RN-EVA-011` | Conservar la procedencia del Resultado en la participación |
| `RN-EVA-012` | Conservar participaciones y Resultados sucesivos |
| `RN-EVA-013` | Conservar trazabilidad de revisión y rectificación |
| `RN-EVA-014` | Aplicar conservación contextual de aprobados parciales |
| `RN-EVA-015` | Diferenciar conservación, reconocimiento y nueva evaluación |
| `RN-NOR-001` | Determinar la Normativa aplicable |
| `RN-NOR-002` | Aplicar Normativa según vigencia y ámbito |
| `RN-NOR-003` | Conservar la referencia normativa |
| `RN-NOR-004` | Evitar retroactividad automática de cambios normativos |
| `RN-CAL-001` | Conservar Fechas funcionales |
| `RN-CAL-002` | Diferenciar Fecha funcional y timestamp técnico |
| `RN-CAL-003` | Diferenciar Fechas oficiales |
| `RN-CAL-004` | Conservar Fechas individuales cuando corresponda |
| `RN-DOC-001` | Conservar Documento necesario |
| `RN-DOC-002` | Relacionar Documento con su contexto |
| `RN-DOC-007` | Conservar Documento oficial cuando corresponda |
| `RN-ECO-003` | Diferenciar tasa oficial y precio del curso |
| `RN-AUD-001` | Conservar el histórico funcional |
| `RN-AUD-002` | Mantener el histórico independiente de Auditoria |

Se determinan:

**26 reglas de negocio directas.**

---

### 12.5. Criterio de frontera de las reglas de negocio

Las reglas de `PRC-006` deberán interpretarse conforme al siguiente principio:

**la participación en una convocatoria constituye un recorrido funcional propio que comienza con la determinación de la convocatoria efectiva y conserva su evolución administrativa y académica sin confundirse con la evaluación ni con la situación académica final.**

Por tanto:

* inscripción no equivale a admisión;
* admisión no equivale a presentación;
* presentación no equivale a Resultado;
* Resultado no equivale automáticamente a superación completa del Titulo;
* Estado no sustituye Resultado;
* convocatoria prevista no sustituye convocatoria efectiva;
* lugar previsto no sustituye `LugarExamen` efectivo;
* Pago no equivale por sí solo a satisfacción completa de una obligación;
* y `Auditoria` no sustituye el histórico funcional.

---

## 13. Procesos relacionados

### 13.1. PRC-001 — Gestionar las condiciones de un Titulo

`PRC-001` define las condiciones generales del Titulo, incluyendo la existencia y estructura del Examen cuando corresponda.

`PRC-006` deberá utilizar dichas condiciones, pero no redefinirlas.

Cuando el Titulo no exija Examen no deberá generarse artificialmente una participación en convocatoria.

---

### 13.2. PRC-002 — Crear y preparar un Acta

`PRC-002` podrá establecer para el Acta una convocatoria prevista con finalidad organizativa o de planificación.

La convocatoria prevista deberá mantenerse diferenciada de la participación individual de cada `AlumnoActa`.

Los cambios posteriores realizados durante la preparación o evolución del Acta no deberán modificar los `AlumnoActaConvocatoria` históricos ya existentes.

---

### 13.3. PRC-003 — Incorporar un Alumno a un Acta

`PRC-003` constituye el `AlumnoActa` que posteriormente podrá participar en una convocatoria oficial de Examen.

La incorporación no deberá generar automáticamente `AlumnoActaConvocatoria`.

La participación en convocatoria constituye un hecho posterior gestionado mediante `PRC-006`.

---

### 13.4. PRC-005 — Reconocer antecedentes académicos

Los Resultados obtenidos mediante una participación en Examen podrán constituir antecedentes académicos utilizables posteriormente.

Cuando un Resultado o antecedente derivado de una convocatoria deba reutilizarse en otro contexto académico deberá aplicarse `PRC-005` cuando corresponda reconocimiento.

`PRC-006` no deberá convertir automáticamente un Resultado previo en cumplimiento dentro de otro contexto.

---

### 13.5. PRC-007 — Determinar la situación académica de un AlumnoActa

`PRC-007` utilizará los hechos derivados de la participación en convocatoria para determinar la situación académica del `AlumnoActa`.

Podrá considerar, según corresponda:

* participación;
* presentación;
* Resultado general de Examen;
* Resultados de módulos;
* Resultados de materias;
* requisitos;
* tasas;
* y demás condiciones aplicables.

`PRC-006` no deberá determinar por sí mismo la situación académica final.

---

### 13.6. PRC-010 — Planificar y reprogramar una actividad

Cuando una convocatoria o actuación asociada requiera planificación operativa podrá intervenir `PRC-010`.

La planificación deberá mantenerse diferenciada del `TituloConvocatoriaExamen` y de `AlumnoActaConvocatoria`.

Una reprogramación organizativa no deberá modificar automáticamente las Fechas oficiales de la convocatoria ni los hechos históricos ya producidos.

---

### 13.7. PRC-013 — Acreditar un requisito mediante evidencia

Cuando la participación exija Documento u otra evidencia que deba ser obtenida, comprobada o conservada mediante un proceso funcional independiente deberá utilizarse `PRC-013`.

`PRC-006` podrá utilizar el resultado de dicha acreditación para determinar si una condición de participación se encuentra satisfecha.

La gestión de la participación y la gestión de la evidencia deberán mantenerse diferenciadas.

---

### 13.8. PRC-014 — Gestionar una comunicación

Las actuaciones de `PRC-006` podrán provocar comunicaciones relacionadas con:

* apertura de convocatoria;
* inscripción;
* admisión;
* no admisión;
* asignación de `LugarExamen`;
* cambio de Fecha;
* incidencia;
* presentación;
* publicación;
* u otros hechos relevantes.

La generación y gestión de dichas comunicaciones deberá realizarse mediante `PRC-014`.

La existencia de una comunicación no deberá sustituir el hecho funcional que la origina.

---

### 13.9. PRC-015 — Gestionar obligaciones económicas y Pagos

Cuando la convocatoria exija una tasa oficial, `PRC-006` deberá determinar la condición económica o acreditativa necesaria para gestionar correctamente la participación.

Cuando la gestión económica interna correspondiente se encuentre habilitada para la Empresa, deberá utilizarse `PRC-015` para gestionar, cuando proceda:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* situación económica;
* Pago externo;
* y demás hechos económicos aplicables.

Cuando dicha gestión económica interna se encuentre deshabilitada, la existencia de una tasa oficial no deberá provocar por sí sola la creación artificial de:

* ObligacionEconomica;
* PagoObligacion;
* situación económica interna;
* ApunteContable;
* ni otros hechos pertenecientes exclusivamente al circuito económico interno.

En estos casos podrá seguir siendo necesario determinar o acreditar:

* que la tasa oficial resultaba exigible;
* que fue satisfecha ante la administración, organismo o tercero correspondiente;
* la referencia del Pago;
* el Documento justificativo;
* la evidencia admitida;
* o cualquier otra condición necesaria para la participación.

Cuando resulte necesaria acreditación documental o mediante evidencia deberá intervenir `PRC-013`.

Cuando resulte necesario conservar un Pago externo u otro hecho económico que pertenezca al ámbito de `PRC-015`, deberá mantenerse la coordinación con dicho proceso sin generar artificialmente un circuito económico interno inexistente.

`PRC-006` podrá comprobar si la condición económica o acreditativa exigible se encuentra satisfecha, pero no deberá asumir la gestión económica ni la acreditación especializada.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio general

Cada `AlumnoActaConvocatoria` deberá conservar suficiente información para reconstruir posteriormente el recorrido real de la participación.

Deberá poder determinarse:

* quién participó;
* mediante qué `AlumnoActa`;
* en qué `TituloConvocatoriaExamen`;
* cuál fue la convocatoria efectiva;
* qué condiciones resultaban aplicables;
* qué Fechas y Plazos fueron relevantes;
* qué Documentos intervinieron;
* qué tasa resultaba aplicable;
* qué `LugarExamen` fue asignado o utilizado;
* cuál fue la evolución administrativa;
* si existió presentación o no presentación;
* qué incidencias se produjeron;
* y qué Resultados quedaron posteriormente relacionados.

---

### 14.2. Convocatoria prevista y convocatoria efectiva

Deberá poder reconstruirse de forma diferenciada:

* la convocatoria prevista para el Acta;
* y la convocatoria efectivamente utilizada por el `AlumnoActa`.

Cuando ambas coincidan deberá poder conocerse igualmente que la participación individual quedó conservada mediante `AlumnoActaConvocatoria`.

Cuando sean diferentes deberá conservarse dicha diferencia sin modificar la previsión histórica del Acta cuando esta siga siendo relevante.

---

### 14.3. Evolución administrativa

Cuando resulte necesario deberá poder reconstruirse la evolución de la participación a través de hechos como:

* intención de presentación;
* inscripción;
* admisión provisional;
* admisión definitiva;
* no admisión;
* presentación;
* no presentación;
* incidencia;
* y demás situaciones aplicables.

No deberá conservarse únicamente un Estado final cuando los hechos anteriores resulten necesarios para interpretar el recorrido.

---

### 14.4. Fechas

Las Fechas funcionales deberán conservarse conforme a su significado.

Deberán mantenerse diferenciadas, cuando correspondan:

* Fecha oficial;
* Fecha organizativa;
* Fecha individual;
* Fecha de inscripción;
* Fecha límite;
* Fecha de admisión;
* Fecha de Examen;
* Fecha de presentación;
* y demás Fechas aplicables.

Una Fecha posterior no deberá sobrescribir automáticamente una Fecha histórica válida.

---

### 14.5. Plazos

Cuando una actuación dependa de un Plazo deberá poder reconstruirse:

* qué Plazo era aplicable;
* qué Fechas lo delimitaban;
* en qué momento se realizó la actuación;
* y si existió excepción o condición especial cuando corresponda.

Los cambios posteriores en Plazos generales no deberán alterar retroactivamente la interpretación de actuaciones ya realizadas.

---

### 14.6. LugarExamen

Cuando existan varios lugares deberán poder mantenerse diferenciados:

* lugares oficiales disponibles;
* lugar previsto para el Acta;
* `LugarExamen` asignado al `AlumnoActaConvocatoria`;
* y `LugarExamen` efectivamente utilizado.

Los cambios posteriores en la publicación o disponibilidad de lugares no deberán modificar el lugar histórico de una participación ya producida.

---

### 14.7. Documentos

Cuando un Documento haya resultado necesario para interpretar una participación deberá conservarse su relación funcional con:

* `TituloConvocatoriaExamen`;
* `AlumnoActaConvocatoria`;
* Alumno;
* `AlumnoActa`;
* inscripción;
* admisión;
* Pago;
* incidencia;
* u otro contexto correspondiente.

La sustitución posterior de un Documento no deberá impedir conocer cuál resultó aplicable históricamente cuando dicha información sea necesaria.

---

### 14.8. Tasa oficial y Pago

Cuando exista tasa oficial deberá poder reconstruirse:

* qué tasa resultaba aplicable;
* a qué convocatoria correspondía;
* qué `AlumnoActaConvocatoria` estaba afectado;
* qué obligación económica existía;
* y cuál fue la situación de Pago cuando resulte funcionalmente necesaria.

Cuando el Pago se haya producido externamente deberá poder conservarse la referencia o evidencia correspondiente sin generar artificialmente hechos contables internos.

La trazabilidad económica detallada pertenecerá al ámbito económico.

---

### 14.9. Resultado

Cuando exista Resultado relacionado con la participación deberá mantenerse diferenciado del recorrido administrativo.

Deberá poder determinarse:

* a qué `AlumnoActa` pertenece;
* a qué Examen corresponde;
* cuál fue el contexto de convocatoria;
* y qué nivel de evaluación representa.

Cuando existan varios niveles podrán conservarse, según corresponda:

* Resultado general de Examen;
* Resultado de `AlumnoExamenModulo`;
* Resultado de `AlumnoExamenMateria`.

La existencia de diferentes niveles deberá mantener coherencia cuando resulten simultáneamente aplicables.

---

### 14.10. Repetición de Examen

Cuando un `AlumnoActa` participe en varias convocatorias deberán conservarse todas las participaciones históricas necesarias.

Cada intento deberá poder diferenciarse por su propio:

* `AlumnoActaConvocatoria`;
* `TituloConvocatoriaExamen`;
* Fechas;
* LugarExamen;
* recorrido administrativo;
* y Resultados cuando existan.

Una nueva participación no deberá sustituir una participación anterior.

---

### 14.11. Cambios normativos

Cuando una participación dependa de Normativa deberá conservarse suficiente referencia para poder interpretar:

* la convocatoria;
* sus condiciones;
* los Plazos;
* los lugares;
* los requisitos administrativos;
* y demás circunstancias aplicables

conforme al contexto normativo correspondiente.

Los cambios posteriores de Normativa no deberán reinterpretar automáticamente hechos históricos.

---

### 14.12. Auditoria

Las actuaciones relevantes podrán registrarse mediante `Auditoria` conforme a las reglas generales.

Sin embargo:

**Auditoria no sustituye el histórico funcional de `AlumnoActaConvocatoria`.**

La reconstrucción de la participación deberá ser posible a partir de los hechos funcionales conservados.

---

## 15. Resultado consolidado del proceso

`PRC-006` puede representarse mediante el siguiente recorrido:

`identificar AlumnoActa`

→

`determinar Examen aplicable`

→

`identificar convocatorias válidas`

→

`determinar convocatoria efectiva`

→

`comprobar condiciones oficiales`

→

`constituir o identificar AlumnoActaConvocatoria`

→

`gestionar inscripción cuando corresponda`

→

`gestionar admisión cuando corresponda`

→

`comprobar Documentos necesarios`

→

`determinar tasa oficial y condición económica cuando corresponda`

→

`determinar LugarExamen`

→

`conservar Fechas y Plazos`

→

`registrar presentación o no presentación`

→

`conservar incidencias`

→

`comprobar coherencia de la participación`

→

`relacionar Resultado cuando exista`

→

`conservar histórico funcional`

El resultado constituye:

**una participación individual, contextualizada y trazable de un `AlumnoActa` en un `TituloConvocatoriaExamen` concreto mediante `AlumnoActaConvocatoria`.**

La participación podrá conservar, según corresponda:

* inscripción;
* admisión;
* no admisión;
* tasa;
* Documento;
* Estado;
* Fechas;
* Plazos;
* `LugarExamen`;
* presentación;
* no presentación;
* incidencias;
* observaciones;
* y relación con Resultados posteriores.

No constituye por sí misma:

* Resultado académico;
* superación del Examen;
* cumplimiento de todas las condiciones del Titulo;
* situación académica final;
* obtención del Titulo;
* Pago;
* obligación económica;
* planificación;
* comunicación;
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
* `PRC-010 — Planificar y reprogramar una actividad`.
* `PRC-013 — Acreditar un requisito mediante evidencia`.
* `PRC-014 — Gestionar una comunicación`.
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
* `RF-EVA-003 — Conservar los Resultados académicos en su contexto`.
* `RF-EVA-004 — Registrar la participación en una convocatoria mediante AlumnoActaConvocatoria`.
* `RF-EVA-005 — Gestionar las condiciones de una convocatoria de Examen`.
* `RF-EVA-006 — Mantener una convocatoria prevista sin alterar las participaciones efectivas`.
* `RF-NOR-001 — Determinar la Normativa aplicable`.
* `RF-NOR-002 — Conservar el contexto normativo histórico`.
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`.
* `RF-CAL-002 — Diferenciar las Fechas oficiales de las organizativas`.
* `RF-CAL-003 — Mantener Fechas y planificación individuales de un AlumnoActa`.
* `RF-DOC-001 — Conservar el Documento necesario y su soporte`.
* `RF-DOC-002 — Relacionar y validar un Documento en su contexto funcional`.
* `RF-ECO-003 — Diferenciar precio del curso y tasa oficial`.
* `RF-CFG-004 — Resolver la disponibilidad de funcionalidades configurables para una Empresa`.
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`.

La trazabilidad funcional directa de `PRC-006` queda establecida en la sección 11.

---

### 16.4. Reglas de negocio

* `DOM-002 — Reglas de negocio del dominio`.

Las reglas directas y contextuales aplicables a `PRC-006` quedan establecidas en la sección 12.

---

## Coordinación de planificación y participación — 2026-11-22

El catálogo de lugares se amplía según las necesidades de las Actas y las participaciones y permite reutilizar identidades. No se exige precargar todos los lugares ni mantener una relación exhaustiva de sedes por convocatoria. La convocatoria y el lugar previstos del Acta son opcionales y modificables por el Gestor sin historial obligatorio de sus previsiones anteriores. Cada participación conserva su convocatoria y lugar propios; cambiar la previsión no los modifica, y otra convocatoria real se registra como otra participación sin borrar la anterior ni sus Resultados. La validez de un lugar para una convocatoria se comprueba con la información oficial o evidencia pertinente; no se deduce de su mera presencia en el catálogo. Lugar físico y Administración convocante no son equivalentes. No se reconoce automáticamente un aprobado parcial por coincidencia de lugar o territorio.

La validez del lugar se contrasta con la convocatoria; no se sustituye por una comprobación de pertenencia a un catálogo exhaustivo interno. Se conserva el alcance de los controles de §2.7 sobre lugar asignado y utilizado: cuando difieran, ambos hechos requieren conservación verificable antes de habilitar esa operación. La simplificación afecta al historial de previsiones del Acta, no al historial académico.
