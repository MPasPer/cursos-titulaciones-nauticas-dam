# PRC-007 — Determinar la situación académica de un AlumnoActa

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Determinar la situación académica de un AlumnoActa |
| **Identificador** | `PRC-007` |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-22 |
| **Última revisión** | 2026-09-13 |
| **Descripción** | Define el proceso mediante el que se determina la situación académica de un `AlumnoActa` considerando conjuntamente las condiciones que realmente le resulten aplicables y los hechos académicos que permitan comprobar su cumplimiento. |
| **Documentos relacionados** | `PRC-000` · `PRC-001` · `PRC-002` · `PRC-003` · `PRC-004` · `PRC-005` · `PRC-006` · `PRC-008` · `PRC-009` · `PRC-013` · `PRC-017` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `PRC-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | Alumno, AlumnoActa, Titulo, Acta, situación académica, condición, requisito, Prerrequisito, Practica, Examen, Resultado, reconocimiento, acreditación, antecedente, cumplimiento, TituloPractica, AlumnoActaPractica, AlumnoActaConvocatoria |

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

El propósito de `PRC-007` es describir el recorrido funcional mediante el que se determina la situación académica de un `AlumnoActa`.

La determinación deberá considerar conjuntamente las condiciones que realmente resulten aplicables al `AlumnoActa` y los hechos académicos que permitan comprobar su cumplimiento.

Podrán intervenir, cuando corresponda:

* requisitos;
* Prerrequisitos;
* prácticas;
* Examen;
* Resultados;
* reconocimientos;
* acreditaciones;
* antecedentes;
* Fechas;
* Normativa;
* Documentos;
* y demás hechos académicos relevantes.

La situación académica deberá determinarse individualmente para cada `AlumnoActa`.

No deberá deducirse exclusivamente de:

* una única actividad;
* una única Practica;
* un único Resultado;
* la participación en una convocatoria;
* un Estado aislado;
* un reconocimiento aislado;
* una acreditación aislada;
* ni cualquier otro hecho considerado fuera de su contexto.

La determinación deberá diferenciar:

* las condiciones potencialmente aplicables;
* las condiciones realmente aplicables;
* los hechos que permiten comprobarlas;
* el cumplimiento de cada condición;
* las condiciones pendientes;
* las condiciones no aplicables;
* y la situación académica resultante.

La situación académica deberá reflejar el estado académico real del `AlumnoActa` sin alterar los hechos que permiten determinarla.

---

## 2. Alcance

### 2.1. Incluido en el proceso

`PRC-007` comprende, cuando corresponda:

* identificación del `AlumnoActa`;
* identificación del Titulo correspondiente;
* identificación del Acta;
* determinación de las condiciones potencialmente aplicables;
* determinación de las condiciones realmente aplicables al `AlumnoActa`;
* identificación de requisitos y Prerrequisitos;
* identificación de prácticas exigibles;
* identificación del Examen cuando corresponda;
* identificación de módulos y materias cuando formen parte de la estructura del Examen;
* consulta de Resultados académicos;
* consideración de reconocimientos válidos;
* consideración de acreditaciones válidas;
* consideración de antecedentes académicos;
* consideración de titulaciones previas cuando resulten relevantes;
* consideración de Fechas funcionales;
* consideración de la Normativa aplicable;
* comprobación individual del cumplimiento de las condiciones;
* identificación de condiciones pendientes;
* identificación de condiciones no aplicables;
* detección de información insuficiente o incoherente;
* determinación de la situación académica resultante;
* conservación de la trazabilidad necesaria;
* y conservación del histórico funcional cuando corresponda.

La determinación deberá utilizar los hechos académicos ya existentes sin duplicarlos ni modificar su significado histórico.

---

### 2.2. Fuera del proceso

No pertenece directamente a `PRC-007`:

* definir las condiciones generales de un Titulo;
* modificar las condiciones del Titulo;
* crear o preparar un Acta;
* incorporar un Alumno a un Acta;
* realizar una Practica;
* generar artificialmente la realización de una Practica;
* reconocer antecedentes académicos;
* crear un reconocimiento para justificar una condición;
* acreditar evidencia que todavía no haya sido comprobada;
* crear o modificar una convocatoria de Examen;
* gestionar la participación administrativa en una convocatoria;
* generar por sí mismo un Resultado académico;
* modificar un Resultado para conseguir una situación determinada;
* crear una titulación previa inexistente;
* alterar Fechas históricas;
* modificar la Normativa aplicable;
* considerar acreditada información meramente declarada cuando se exija acreditación;
* emitir automáticamente un Titulo;
* ni modificar hechos históricos para adaptar la situación académica al resultado deseado.

Estas responsabilidades pertenecen a otros procesos o ámbitos funcionales.

---

### 2.3. Situación académica individual

La situación académica deberá determinarse para un `AlumnoActa` concreto.

Conceptualmente:

`Alumno 1 — 0..* AlumnoActa`

y cada `AlumnoActa` deberá conservar su propio contexto académico.

La situación determinada para un `AlumnoActa` no deberá trasladarse automáticamente:

* a otro `AlumnoActa` del mismo Alumno;
* a otra Acta;
* a otro Titulo;
* ni a otro contexto académico.

Cuando un mismo antecedente pueda resultar válido en varios contextos, su utilización deberá respetar las reglas de reconocimiento, acreditación y aplicabilidad correspondientes.

---

### 2.4. Condiciones potenciales y condiciones aplicables

Las condiciones definidas para un Titulo no deberán considerarse automáticamente exigibles en idénticos términos a todos los `AlumnoActa`.

Deberá diferenciarse entre:

**condición potencial**

→ condición que forma parte del marco académico general y que podría resultar exigible;

y:

**condición aplicable**

→ condición que, atendiendo al contexto concreto del `AlumnoActa`, debe comprobarse para determinar su situación académica.

La aplicabilidad podrá depender, cuando corresponda, de:

* Titulo;
* Acta;
* modalidad;
* `Tipo`;
* Normativa;
* Fecha;
* vigencia;
* antecedentes;
* reconocimientos;
* condiciones previamente satisfechas;
* excepciones admitidas;
* o cualquier otro criterio funcional válido.

Una condición no aplicable no deberá tratarse como incumplida.

---

### 2.5. Cumplimiento de condiciones

Para cada condición aplicable deberá poder determinarse, cuando exista información suficiente, si se encuentra:

* satisfecha;
* pendiente;
* no satisfecha;
* o en otra situación funcional expresamente admitida.

El cumplimiento deberá derivarse de hechos académicos válidos.

Podrán utilizarse, según corresponda:

* realización válida de una Practica;
* Resultado académico;
* reconocimiento;
* acreditación;
* antecedente;
* titulación previa;
* Documento;
* Fecha;
* cumplimiento previo de otra condición;
* u otro hecho admitido por las reglas aplicables.

La existencia de un hecho no deberá implicar automáticamente el cumplimiento de cualquier condición.

Deberá comprobarse su correspondencia funcional con la condición concreta.

Las expresiones:

* satisfecha;
* pendiente;
* no satisfecha;
* no aplicable;
* información insuficiente;
* u otras equivalentes utilizadas en este proceso

describen el resultado funcional de la comprobación de una condición.

Su utilización en `PRC-007` no deberá presuponer por sí misma:

* la existencia de una entidad específica de situación académica;
* un catálogo cerrado de Estados;
* una enumeración técnica;
* ni una estrategia concreta de persistencia.

La representación conceptual definitiva deberá mantenerse conforme al modelo de dominio.

---

### 2.6. Prácticas

Cuando una Practica forme parte de las condiciones aplicables deberá determinarse su cumplimiento individualmente.

La definición general de la Practica mediante `TituloPractica` y su realización mediante `AlumnoActaPractica` deberán mantenerse diferenciadas.

La mera existencia de un `TituloPractica` no deberá implicar que el `AlumnoActa` haya realizado la Practica.

La realización de una Practica tampoco deberá considerarse automáticamente válida para cualquier condición distinta de aquella a la que resulte aplicable.

Cuando exista reconocimiento de una Practica realizada anteriormente deberá utilizarse el reconocimiento correspondiente sin duplicar la realización histórica original.

---

### 2.7. Examen

Cuando el Titulo exija Examen deberá considerarse el cumplimiento de las condiciones académicas correspondientes.

Deberán mantenerse diferenciados:

* la exigencia general de Examen;
* la estructura del Examen;
* la convocatoria;
* la participación mediante `AlumnoActaConvocatoria`;
* la presentación;
* el Resultado;
* y el cumplimiento académico derivado del Resultado cuando corresponda.

La mera participación en una convocatoria no deberá interpretarse como superación del Examen.

La presentación tampoco deberá interpretarse automáticamente como Resultado favorable.

---

### 2.8. Resultados

Los Resultados académicos deberán interpretarse dentro de su contexto.

Según la estructura aplicable podrán existir:

* Resultado general de Examen;
* Resultado conservado mediante `AlumnoExamenModulo`;
* Resultado conservado mediante `AlumnoExamenMateria`;
* Resultados correspondientes a otras actividades evaluables admitidas por el dominio.

La existencia de un Resultado favorable aislado no deberá implicar automáticamente que todas las condiciones académicas del `AlumnoActa` se encuentren satisfechas.

Cuando existan diferentes niveles de Resultado deberá comprobarse su coherencia conforme a las reglas aplicables.

---

### 2.9. Reconocimientos

Los reconocimientos válidos podrán utilizarse para determinar el cumplimiento de una condición cuando resulten aplicables.

El reconocimiento deberá mantenerse diferenciado de:

* antecedente;
* evidencia;
* realización histórica;
* y cumplimiento.

`PRC-007` deberá utilizar el reconocimiento ya determinado cuando corresponda, pero no deberá crear artificialmente un reconocimiento para conseguir una situación académica determinada.

La procedencia del reconocimiento deberá conservarse conforme al proceso correspondiente.

---

### 2.10. Acreditaciones y evidencia

Cuando una condición requiera acreditación deberá utilizarse evidencia válida.

Podrán intervenir, según corresponda:

* Documento;
* histórico académico válido;
* información externa acreditada;
* reconocimiento previo;
* u otra evidencia admitida.

La información meramente declarada no deberá considerarse automáticamente acreditada cuando resulte necesaria una acreditación formal.

`PRC-007` deberá utilizar la acreditación existente para determinar la situación académica, pero la obtención y comprobación especializada de evidencia deberá mantenerse diferenciada.

---

### 2.11. Antecedentes académicos

Los antecedentes académicos podrán intervenir cuando resulten relevantes para determinar:

* aplicabilidad;
* cumplimiento;
* reconocimiento;
* Prerrequisitos;
* o cualquier otra condición académica.

El antecedente deberá conservar su significado histórico original.

Su utilización en el contexto actual no deberá:

* duplicarlo;
* modificarlo;
* cambiar su Fecha;
* ni convertirlo artificialmente en una nueva realización.

---

### 2.12. Fechas y contexto temporal

Cuando la situación académica dependa del momento en que se produjo un hecho deberá utilizarse la Fecha funcional correspondiente.

Podrá ser necesario determinar:

* cuándo se realizó una Practica;
* cuándo se obtuvo un Resultado;
* cuándo se satisfizo un Prerrequisito;
* cuándo se produjo una acreditación;
* cuándo resultaba vigente una Normativa;
* o cuándo una condición debía encontrarse satisfecha.

La Fecha en que se realiza la determinación de la situación académica no deberá utilizarse para alterar retroactivamente la Fecha en que se produjo el hecho académico.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

---

### 2.13. Normativa

Cuando una condición académica dependa de Normativa deberá determinarse cuál resultaba aplicable al contexto correspondiente.

Deberán considerarse, cuando proceda:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional;
* y Fecha relevante.

Los cambios normativos posteriores no deberán modificar automáticamente la interpretación histórica de hechos académicos ya producidos.

---

### 2.14. Situación académica e histórico funcional

La situación académica deberá poder reconstruirse a partir de los hechos funcionales que la justifican.

Deberá poder determinarse:

* qué condiciones eran aplicables;
* qué hechos se utilizaron;
* qué condiciones estaban satisfechas;
* cuáles permanecían pendientes;
* cuáles no resultaban aplicables;
* qué reconocimientos o acreditaciones intervinieron;
* qué Resultados se consideraron;
* y qué contexto temporal y normativo resultaba aplicable.

Los cambios posteriores en:

* Titulo;
* Acta;
* Configuracion;
* Normativa;
* prácticas;
* estructura del Examen;
* convocatorias;
* Resultados;
* reconocimientos;
* Documentos;
* u otros elementos relacionados

no deberán alterar automáticamente el significado histórico de una situación académica ya determinada cuando esta deba conservarse.

La reconstrucción del histórico funcional no deberá depender exclusivamente de Auditoria.

---

## 3. Objetivo del proceso

El objetivo de `PRC-007` es:

**determinar la situación académica de un `AlumnoActa` considerando conjuntamente las condiciones que realmente le resulten aplicables y los hechos académicos válidos que permitan comprobar su cumplimiento.**

La determinación deberá permitir conocer, cuando corresponda:

* qué condiciones resultan aplicables;
* qué condiciones se encuentran satisfechas;
* qué condiciones permanecen pendientes;
* qué condiciones no se encuentran satisfechas;
* qué condiciones no resultan aplicables;
* qué hechos justifican cada determinación;
* qué información resulta insuficiente o incoherente;
* y cuál es la situación académica resultante del `AlumnoActa`.

La situación académica deberá obtenerse a partir del conjunto de condiciones aplicables y no de una única actividad o hecho aislado.

`PRC-007` deberá utilizar los hechos académicos existentes sin:

* duplicarlos;
* modificarlos;
* sustituirlos;
* alterar su Fecha;
* ni cambiar su significado histórico.

---

## 4. Inicio

`PRC-007` podrá iniciarse cuando resulte necesario conocer o actualizar la situación académica de un `AlumnoActa`.

La determinación podrá resultar necesaria, entre otros momentos:

* durante el desarrollo del Acta;
* después de realizar una Practica;
* después de incorporar un Resultado;
* después de una participación en Examen;
* después de reconocer un antecedente;
* después de acreditar una condición;
* después de producirse un cambio relevante en los hechos académicos;
* antes de adoptar una decisión académica posterior;
* o antes de comprobar si el `AlumnoActa` reúne todas las condiciones exigibles.

Para iniciar el proceso deberá poder identificarse:

* el `AlumnoActa`;
* el Alumno correspondiente;
* el Acta;
* el Titulo;
* y el contexto académico necesario para determinar las condiciones aplicables.

La mera existencia de un cambio técnico o administrativo que no afecte a la situación académica no deberá obligar por sí misma a modificar dicha situación.

---

## 5. Resultado

El resultado normal de `PRC-007` será:

**una determinación individual, coherente y trazable de la situación académica de un `AlumnoActa` conforme a las condiciones que realmente le resulten aplicables y a los hechos académicos válidos disponibles.**

El resultado deberá permitir conocer, cuando corresponda:

* condiciones aplicables;
* condiciones satisfechas;
* condiciones pendientes;
* condiciones no satisfechas;
* condiciones no aplicables;
* hechos utilizados para comprobar cada condición;
* reconocimientos utilizados;
* acreditaciones utilizadas;
* Resultados considerados;
* antecedentes considerados;
* Fechas relevantes;
* contexto normativo;
* incidencias o incoherencias que impidan una determinación completa;
* y situación académica resultante.

La determinación podrá realizarse durante el recorrido académico aunque todavía existan condiciones pendientes o información insuficiente.

Cuando existan condiciones cuya resolución pueda modificar la síntesis académica, la determinación obtenida no deberá considerarse todavía situación académica final.

La situación académica final deberá determinarse cuando corresponda conforme al conjunto de condiciones que realmente resulten aplicables al `AlumnoActa`.

El resultado de `PRC-007` no deberá implicar automáticamente:

* emisión del Titulo;
* expedición documental;
* cierre del Acta;
* generación de un Resultado;
* creación de un reconocimiento;
* creación de una acreditación;
* generación de una realización académica;
* ni modificación de hechos históricos.

---

## 6. Participantes

### 6.1. AlumnoActa

`AlumnoActa` constituye el contexto académico individual sobre el que se determina la situación académica.

Todas las condiciones deberán interpretarse respecto del `AlumnoActa` concreto.

La situación de un `AlumnoActa` no deberá trasladarse automáticamente a otro `AlumnoActa` del mismo Alumno.

---

### 6.2. Alumno

Alumno representa la identidad académica de la Persona a la que pertenece el `AlumnoActa`.

Los antecedentes propios del Alumno podrán resultar relevantes cuando sean válidos y aplicables al contexto del `AlumnoActa`.

La existencia de información académica asociada al Alumno no deberá implicar automáticamente su aplicabilidad a todos sus `AlumnoActa`.

---

### 6.3. Acta

El Acta proporciona el contexto académico y organizativo dentro del que se encuentra el `AlumnoActa`.

Podrá aportar información relevante para determinar:

* Titulo;
* planificación;
* prácticas;
* convocatoria prevista;
* Fechas;
* y demás elementos relacionados.

La información general del Acta no deberá sustituir los hechos individuales conservados para el `AlumnoActa`.

---

### 6.4. Titulo

El Titulo constituye la referencia académica general cuyas condiciones deberán evaluarse respecto del `AlumnoActa`.

Podrá definir, cuando corresponda:

* requisitos;
* Prerrequisitos;
* prácticas;
* Examen;
* módulos;
* materias;
* condiciones de obtención;
* y demás elementos académicos aplicables.

`PRC-007` deberá utilizar dichas condiciones, pero no modificarlas.

---

### 6.5. Participante responsable

La determinación o revisión de la situación académica deberá ser realizada por participantes con responsabilidad suficiente conforme a las reglas aplicables.

La autorización para ejecutar una operación y la validez académica de su resultado deberán mantenerse diferenciadas.

Un Usuario autorizado no deberá poder considerar satisfecha una condición que funcionalmente no lo esté.

---

## 7. Información y conceptos implicados

### 7.1. Situación académica

La situación académica representa la interpretación conjunta del estado de las condiciones aplicables a un `AlumnoActa`.

No deberá entenderse como un hecho aislado ni como equivalente a un único Estado administrativo.

Deberá derivarse de:

* condiciones aplicables;
* hechos académicos válidos;
* cumplimiento individual;
* contexto temporal;
* contexto normativo;
* y demás elementos necesarios.

La situación académica deberá poder justificarse mediante los hechos que la determinan.

---

### 7.2. Condición académica

Una condición académica representa una exigencia cuya aplicabilidad y cumplimiento pueden resultar necesarios para determinar la situación del `AlumnoActa`.

Podrá corresponder, según el contexto, a:

* requisito;
* Prerrequisito;
* Practica;
* Examen;
* módulo;
* materia;
* Resultado mínimo;
* antecedente;
* acreditación;
* u otra condición definida por el dominio.

La definición de una condición y su cumplimiento individual deberán mantenerse diferenciados.

---

### 7.3. Condición aplicable

Una condición aplicable es aquella que debe comprobarse para el `AlumnoActa` concreto.

Su aplicabilidad podrá depender de:

* Titulo;
* Acta;
* Alumno;
* `AlumnoActa`;
* `Tipo`;
* modalidad;
* Fecha;
* Normativa;
* antecedentes;
* reconocimientos;
* excepciones;
* o cualquier otro criterio funcional válido.

Una condición que no resulte aplicable no deberá clasificarse como pendiente ni como incumplida.

---

### 7.4. Cumplimiento

El cumplimiento representa la determinación de que una condición aplicable se encuentra satisfecha mediante hechos académicos válidos.

El cumplimiento deberá mantenerse diferenciado de:

* definición de la condición;
* hecho que lo justifica;
* evidencia;
* reconocimiento;
* Resultado;
* y Estado.

Un mismo hecho podrá ser relevante para distintas condiciones únicamente cuando las reglas aplicables permitan dicha utilización.

La existencia de un hecho académico no deberá generar por sí sola cumplimiento fuera de su contexto.

---

### 7.5. Requisito y Prerrequisito

Los requisitos y Prerrequisitos deberán comprobarse individualmente cuando resulten aplicables.

Un Prerrequisito podrá exigir que una condición se encontrase satisfecha antes de un momento funcional determinado.

Cuando exista una exigencia temporal deberá utilizarse la Fecha real del antecedente o hecho que justifica el cumplimiento.

La Fecha posterior de:

* reconocimiento;
* comprobación;
* acreditación;
* o determinación de la situación académica

no deberá utilizarse para alterar retroactivamente el momento en que el Prerrequisito fue realmente satisfecho.

---

### 7.6. TituloPractica

`TituloPractica` representa una Practica definida dentro de las condiciones del Titulo.

Su existencia indica que la Practica forma parte del modelo académico correspondiente, pero no que haya sido realizada por un `AlumnoActa`.

La aplicabilidad de un `TituloPractica` deberá determinarse conforme al contexto académico correspondiente.

---

### 7.7. AlumnoActaPractica

`AlumnoActaPractica` representa la realización individual de una Practica por un `AlumnoActa`.

Podrá utilizarse para determinar el cumplimiento de una condición cuando:

* corresponda a la Practica exigible;
* resulte válida;
* cumpla las condiciones necesarias;
* y sea aplicable al contexto académico correspondiente.

Una realización histórica no deberá duplicarse para justificar nuevamente su utilización.

---

### 7.8. Examen

Examen representa una condición evaluable que podrá resultar necesaria para el Titulo.

La exigencia de Examen deberá determinarse conforme a las condiciones aplicables.

Deberán mantenerse diferenciados:

* exigencia de Examen;
* estructura del Examen;
* convocatoria;
* participación;
* presentación;
* Resultado;
* y cumplimiento.

---

### 7.9. TituloExamenModulo y TituloExamenMateria

`TituloExamenModulo` y `TituloExamenMateria` representan la estructura académica del Examen cuando este se encuentre dividido en módulos, materias o ambos niveles.

Estos conceptos definen qué debe evaluarse.

No representan por sí mismos el Resultado individual de un Alumno.

---

### 7.10. AlumnoExamenModulo y AlumnoExamenMateria

`AlumnoExamenModulo` y `AlumnoExamenMateria` permiten conservar los Resultados individuales correspondientes a los niveles de la estructura del Examen cuando resulten necesarios.

Sus Resultados deberán interpretarse conforme a:

* estructura aplicable;
* Alumno;
* `AlumnoActa`;
* contexto de Examen;
* y reglas académicas correspondientes.

Un Resultado individual no deberá trasladarse automáticamente a otro contexto académico.

---

### 7.11. AlumnoActaConvocatoria

`AlumnoActaConvocatoria` representa la participación individual de un `AlumnoActa` en un `TituloConvocatoriaExamen`.

Podrá proporcionar contexto para interpretar:

* convocatoria utilizada;
* inscripción;
* admisión;
* presentación;
* no presentación;
* `LugarExamen`;
* incidencias;
* Fechas;
* y relación con Resultados posteriores.

La existencia de `AlumnoActaConvocatoria` no deberá interpretarse automáticamente como:

* presentación;
* Resultado favorable;
* superación del Examen;
* ni cumplimiento completo del Titulo.

---

### 7.12. Resultado

Resultado representa la consecuencia académica de una actividad evaluable.

Deberá interpretarse dentro del contexto al que pertenezca.

Un Resultado podrá contribuir a determinar el cumplimiento de una o varias condiciones cuando las reglas aplicables así lo permitan.

Un Resultado favorable no deberá interpretarse automáticamente como situación académica final favorable cuando existan otras condiciones pendientes.

---

### 7.13. Antecedente

Un antecedente representa un hecho académico previo que puede resultar relevante para determinar la situación actual.

Podrá proceder, entre otros, de:

* otra Acta;
* otra convocatoria;
* una realización anterior;
* una titulación previa;
* una formación externa;
* o cualquier otro origen admitido.

El antecedente deberá conservar su procedencia y significado histórico.

---

### 7.14. Reconocimiento

El reconocimiento representa la decisión funcional mediante la que un antecedente válido puede utilizarse dentro de un contexto académico posterior.

`PRC-007` deberá utilizar reconocimientos ya válidos cuando resulten aplicables.

No deberá inferir un reconocimiento únicamente por:

* coincidencia de nombre;
* coincidencia de `Tipo`;
* semejanza de categoría;
* semejanza de contenido;
* o existencia de un antecedente potencialmente relacionado.

Reconocimiento y cumplimiento deberán mantenerse diferenciados.

---

### 7.15. Acreditación y evidencia

La acreditación permite comprobar que determinada información o condición dispone de evidencia suficiente.

La evidencia podrá consistir, según corresponda, en:

* Documento;
* histórico académico válido;
* registro funcional interno;
* información externa acreditada;
* reconocimiento anterior válido;
* u otro medio admitido.

La existencia de evidencia deberá mantenerse diferenciada de la decisión sobre el cumplimiento de la condición.

---

### 7.16. Documento

Documento podrá utilizarse como evidencia cuando una condición requiera soporte documental.

La mera existencia de Documento no deberá implicar automáticamente:

* validez;
* aplicabilidad;
* reconocimiento;
* ni cumplimiento.

Deberá interpretarse conforme a su contexto funcional.

---

### 7.17. Fecha

Fecha representa un hecho temporal con significado funcional.

Podrá resultar necesaria para determinar:

* aplicabilidad;
* vigencia;
* secuencia;
* cumplimiento de Prerrequisitos;
* momento de realización;
* momento de obtención de Resultado;
* o cualquier otra condición temporal.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

---

### 7.18. Normativa

Normativa podrá determinar:

* qué condiciones resultan aplicables;
* cómo deben interpretarse;
* qué requisitos son exigibles;
* qué Resultados son suficientes;
* qué excepciones se admiten;
* y en qué momento deben cumplirse determinadas condiciones.

La Normativa deberá aplicarse conforme a su vigencia y ámbito.

---

### 7.19. Estado

Estado podrá utilizarse cuando resulte necesario representar una situación funcional concreta.

No deberá utilizarse como sustituto genérico de:

* Resultado;
* cumplimiento;
* Fecha;
* reconocimiento;
* acreditación;
* ni situación académica

cuando dichos conceptos representen hechos diferentes.

---

### 7.20. Información insuficiente o incoherente

Cuando los hechos disponibles no permitan determinar con seguridad la situación de una condición, `PRC-007` deberá poder identificar dicha circunstancia.

No deberá inferirse artificialmente:

* cumplimiento;
* incumplimiento;
* no aplicabilidad;
* reconocimiento;
* ni Resultado

para completar una situación académica cuya información sea insuficiente.

Las incoherencias deberán conservarse o derivarse al proceso correspondiente para su resolución cuando resulte necesario.

---

### 7.21. Histórico funcional

La determinación de la situación académica deberá conservar o poder reconstruir suficiente contexto para conocer:

* condiciones aplicables;
* hechos considerados;
* cumplimiento determinado;
* condiciones pendientes;
* condiciones no aplicables;
* Resultados utilizados;
* reconocimientos utilizados;
* acreditaciones utilizadas;
* Fechas relevantes;
* y Normativa aplicable.

El histórico funcional deberá mantenerse independiente de Auditoria.

---

## 8. Actividades principales

### 8.1. Identificar el AlumnoActa

Deberá identificarse el `AlumnoActa` cuya situación académica se pretende determinar.

La determinación deberá realizarse respecto del contexto académico concreto y no únicamente respecto del Alumno.

Deberá poder identificarse, cuando corresponda:

* Alumno;
* `AlumnoActa`;
* Acta;
* Titulo;
* y demás elementos necesarios para interpretar su situación académica.

---

### 8.2. Determinar las condiciones potencialmente aplicables

Deberán identificarse las condiciones que potencialmente puedan intervenir en la situación académica del `AlumnoActa`.

Podrán incluir, según corresponda:

* requisitos;
* Prerrequisitos;
* `TituloPractica`;
* Examen;
* `TituloExamenModulo`;
* `TituloExamenMateria`;
* condiciones relativas a Resultados;
* condiciones documentales;
* condiciones temporales;
* condiciones normativas;
* antecedentes;
* titulaciones previas;
* y demás condiciones definidas por el dominio.

La identificación de una condición potencial no deberá implicar automáticamente que resulte exigible al `AlumnoActa`.

---

### 8.3. Determinar las condiciones realmente aplicables

Para cada condición potencial deberá determinarse si resulta aplicable al `AlumnoActa`.

La determinación podrá considerar, cuando corresponda:

* Titulo;
* Acta;
* Alumno;
* `AlumnoActa`;
* modalidad;
* `Tipo`;
* Fecha;
* Normativa;
* vigencia;
* antecedentes;
* reconocimientos;
* excepciones válidas;
* condiciones previamente satisfechas;
* y demás criterios funcionales aplicables.

Una condición determinada como no aplicable deberá mantenerse diferenciada de una condición pendiente o no satisfecha.

---

### 8.4. Identificar los hechos académicos relevantes

Una vez determinadas las condiciones aplicables deberán identificarse los hechos que puedan resultar relevantes para comprobarlas.

Podrán considerarse, según corresponda:

* `AlumnoActaPractica`;
* participación mediante `AlumnoActaConvocatoria`;
* presentación a Examen;
* Resultado general de Examen;
* Resultado conservado mediante `AlumnoExamenModulo`;
* Resultado conservado mediante `AlumnoExamenMateria`;
* reconocimientos;
* antecedentes;
* titulaciones previas;
* acreditaciones;
* Documentos;
* Fechas;
* y demás hechos académicos válidos.

La existencia de un hecho potencialmente relacionado no deberá implicar automáticamente que pueda utilizarse para satisfacer una condición.

---

### 8.5. Comprobar los Prerrequisitos

Cuando existan Prerrequisitos aplicables deberá comprobarse individualmente su cumplimiento.

La comprobación deberá considerar:

* la condición exigida;
* el hecho que pueda justificarla;
* su aplicabilidad;
* la Fecha funcional relevante;
* la Normativa cuando corresponda;
* y cualquier otra condición necesaria.

Cuando el Prerrequisito deba encontrarse satisfecho antes de un momento determinado, deberá comprobarse que el hecho que lo justifica se produjo dentro de la secuencia temporal exigida.

La Fecha posterior de reconocimiento, acreditación o comprobación no deberá modificar retroactivamente el momento real en que el Prerrequisito fue satisfecho.

---

### 8.6. Comprobar las prácticas aplicables

Para cada `TituloPractica` aplicable deberá determinarse si existe un hecho válido que permita considerar satisfecha la condición correspondiente.

Podrá utilizarse, cuando corresponda:

* una realización válida mediante `AlumnoActaPractica`;
* un reconocimiento válido de una realización anterior;
* un antecedente reconocido;
* u otro mecanismo expresamente admitido.

La comprobación no deberá:

* crear una nueva realización;
* duplicar una realización anterior;
* modificar su Fecha;
* ni alterar su procedencia histórica.

---

### 8.7. Comprobar el Examen cuando corresponda

Cuando el Titulo exija Examen deberá comprobarse la situación académica correspondiente.

La comprobación deberá mantener diferenciados:

* exigencia de Examen;
* estructura del Examen;
* convocatoria;
* participación;
* presentación;
* Resultados;
* y cumplimiento académico.

La existencia de `AlumnoActaConvocatoria` no deberá considerarse suficiente por sí sola para determinar que el Examen ha sido superado.

---

### 8.8. Comprobar los Resultados

Cuando una condición dependa de Resultado deberán identificarse los Resultados académicos válidos correspondientes.

Podrán intervenir, según la estructura aplicable:

* Resultado general de Examen;
* Resultado conservado mediante `AlumnoExamenModulo`;
* Resultado conservado mediante `AlumnoExamenMateria`;
* u otros Resultados admitidos por el dominio.

Cada Resultado deberá comprobarse dentro de su contexto.

No deberá utilizarse un Resultado correspondiente a:

* otro Alumno;
* otro `AlumnoActa`;
* otra actividad;
* otro módulo;
* otra materia;
* otro intento;
* u otro contexto incompatible.

Cuando existan distintos niveles de Resultado deberá comprobarse su coherencia conforme a las reglas aplicables.

---

### 8.9. Considerar los reconocimientos válidos

Cuando exista un reconocimiento aplicable deberá poder utilizarse para determinar el cumplimiento de la condición correspondiente.

Deberá comprobarse:

* qué antecedente fue reconocido;
* para qué condición resulta aplicable;
* qué evidencia justificó el reconocimiento;
* qué contexto tenía el antecedente;
* y si continúa resultando válido cuando la vigencia sea relevante.

`PRC-007` no deberá crear un reconocimiento inexistente ni inferirlo por semejanza.

---

### 8.10. Considerar las acreditaciones válidas

Cuando una condición dependa de acreditación deberá comprobarse si existe evidencia válida suficiente.

La acreditación podrá utilizarse para determinar la situación de la condición cuando resulte aplicable.

`PRC-007` no deberá considerar acreditada información meramente declarada cuando sea necesaria una acreditación formal.

Cuando la evidencia resulte insuficiente deberá identificarse dicha situación sin generar artificialmente cumplimiento o incumplimiento.

---

### 8.11. Considerar antecedentes y titulaciones previas

Cuando un antecedente o una titulación previa resulte relevante deberá comprobarse su aplicabilidad al contexto actual.

Deberá mantenerse diferenciada:

* la existencia histórica del antecedente;
* su acreditación;
* su reconocimiento cuando sea necesario;
* y el cumplimiento que pueda derivarse de su utilización.

La mera existencia del antecedente no deberá implicar automáticamente cumplimiento.

---

### 8.12. Comprobar las condiciones temporales

Cuando una condición dependa del tiempo deberá comprobarse utilizando las Fechas funcionales correspondientes.

Podrá ser necesario comprobar:

* vigencia;
* orden temporal;
* Fecha de realización;
* Fecha de Resultado;
* Fecha de antecedente;
* Fecha de cumplimiento de Prerrequisito;
* Fecha de reconocimiento;
* Fecha de acreditación;
* o cualquier otro momento funcional relevante.

Las marcas temporales técnicas no deberán sustituir estas Fechas.

---

### 8.13. Comprobar el contexto normativo

Cuando una condición dependa de Normativa deberá determinarse la disposición aplicable atendiendo a:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional;
* y Fecha relevante.

La Normativa actualmente vigente no deberá utilizarse automáticamente para reinterpretar un hecho histórico sometido a otro contexto normativo.

---

### 8.14. Determinar el cumplimiento individual de cada condición

Una vez identificadas:

* la condición aplicable;
* los hechos relevantes;
* la evidencia;
* las Fechas;
* y la Normativa necesaria,

deberá determinarse la situación individual de dicha condición.

Cuando la información disponible lo permita, la condición podrá determinarse como:

* satisfecha;
* pendiente;
* no satisfecha;
* no aplicable;
* o en otra situación expresamente admitida por el dominio.

La determinación deberá poder justificarse mediante los hechos utilizados.

---

### 8.15. Detectar información insuficiente o incoherente

Antes de consolidar la situación académica deberá comprobarse si existen:

* hechos ausentes;
* Resultados incompatibles;
* Fechas incoherentes;
* reconocimientos no aplicables;
* evidencia insuficiente;
* condiciones contradictorias;
* referencias a contextos diferentes;
* o cualquier otra circunstancia que impida una determinación fiable.

Cuando exista información insuficiente o incoherente no deberá inventarse una conclusión para completar la situación académica.

---

### 8.16. Determinar el conjunto de condiciones satisfechas

Deberá identificarse el conjunto de condiciones aplicables que se encuentran satisfechas.

Cada condición satisfecha deberá poder relacionarse con los hechos que justifican dicha determinación.

---

### 8.17. Determinar el conjunto de condiciones pendientes o no satisfechas

Deberán identificarse las condiciones aplicables que:

* todavía se encuentren pendientes;
* no hayan sido satisfechas;
* o no puedan determinarse por falta de información suficiente.

Estas situaciones deberán mantenerse diferenciadas cuando representen significados funcionales diferentes.

---

### 8.18. Determinar las condiciones no aplicables

Las condiciones que no resulten aplicables al `AlumnoActa` deberán poder identificarse separadamente.

Una condición no aplicable no deberá utilizarse para perjudicar ni favorecer artificialmente la situación académica.

---

### 8.19. Determinar la situación académica resultante

Una vez evaluado el conjunto de condiciones aplicables deberá determinarse la situación académica resultante del `AlumnoActa`.

La situación deberá derivarse conjuntamente de:

* condiciones satisfechas;
* condiciones pendientes;
* condiciones no satisfechas;
* condiciones no aplicables;
* información insuficiente;
* y demás circunstancias académicas relevantes.

No deberá deducirse exclusivamente de una única condición aislada.

---

### 8.20. Comprobar la coherencia global

Antes de consolidar la determinación deberá comprobarse la coherencia entre:

* Titulo;
* Acta;
* `AlumnoActa`;
* condiciones aplicables;
* prácticas;
* Examen;
* Resultados;
* reconocimientos;
* acreditaciones;
* antecedentes;
* Fechas;
* Normativa;
* y situación académica resultante.

Una situación global no deberá contradecir los hechos académicos que la justifican.

---

### 8.21. Conservar la trazabilidad de la determinación

Deberá conservarse o poder reconstruirse suficiente información para conocer:

* qué condiciones fueron consideradas;
* cuáles resultaron aplicables;
* cuáles no resultaron aplicables;
* qué hechos se utilizaron;
* qué condiciones se consideraron satisfechas;
* cuáles quedaron pendientes;
* cuáles no estaban satisfechas;
* qué incoherencias existían;
* y qué contexto temporal y normativo fue utilizado.

---

### 8.22. Conservar el histórico funcional

Cuando resulte necesario conservar una determinación histórica, los cambios posteriores no deberán modificar automáticamente su significado.

La reconstrucción del histórico no deberá depender exclusivamente de Auditoria.

---

## 9. Decisiones y condiciones

### 9.1. ¿Puede identificarse el AlumnoActa?

La situación académica solo deberá determinarse cuando pueda identificarse inequívocamente el `AlumnoActa` correspondiente.

---

### 9.2. ¿Puede determinarse el Titulo aplicable?

Deberá conocerse el Titulo cuyas condiciones sirven de referencia para la determinación.

---

### 9.3. ¿La condición resulta aplicable?

Cada condición potencial deberá comprobarse individualmente.

Si no resulta aplicable deberá clasificarse como tal y no como incumplida.

---

### 9.4. ¿Existe información suficiente para comprobar la condición?

Cuando la información disponible sea insuficiente no deberá inferirse artificialmente su cumplimiento o incumplimiento.

Deberá conservarse la situación correspondiente hasta disponer de información suficiente o resolver la incidencia.

---

### 9.5. ¿La condición exige cumplimiento previo?

Cuando se trate de un Prerrequisito deberá comprobarse si la condición debía encontrarse satisfecha antes de un momento determinado.

La secuencia temporal deberá respetarse.

---

### 9.6. ¿Existe una Practica aplicable?

Cuando exista un `TituloPractica` aplicable deberá comprobarse si existe:

* realización válida;
* reconocimiento válido;
* o cualquier otro mecanismo admitido

que permita determinar el cumplimiento.

---

### 9.7. ¿El Titulo exige Examen?

Cuando el Titulo no exija Examen no deberá considerarse su ausencia como condición pendiente o incumplida.

---

### 9.8. ¿Existe participación en convocatoria?

La existencia de `AlumnoActaConvocatoria` podrá aportar contexto académico, pero no deberá interpretarse automáticamente como superación del Examen.

---

### 9.9. ¿Se produjo presentación?

La presentación deberá mantenerse diferenciada de Resultado.

La ausencia de presentación deberá interpretarse conforme a las reglas aplicables sin generar artificialmente un Resultado académico.

---

### 9.10. ¿Existe Resultado válido?

Cuando una condición dependa de Resultado deberá comprobarse:

* existencia;
* contexto;
* correspondencia;
* nivel;
* validez;
* y aplicabilidad.

Un Resultado ajeno al contexto no deberá utilizarse.

---

### 9.11. ¿Existen Resultados de módulo o materia?

Cuando la estructura del Examen utilice módulos o materias deberán considerarse los Resultados individuales correspondientes cuando sean necesarios.

La existencia de un Resultado general no deberá eliminar los Resultados detallados que deban conservarse.

---

### 9.12. ¿Existe un reconocimiento válido?

Cuando una condición pueda satisfacerse mediante reconocimiento deberá comprobarse que este:

* existe;
* corresponde al antecedente adecuado;
* resulta aplicable;
* dispone de la trazabilidad necesaria;
* y conserva vigencia cuando resulte relevante.

---

### 9.13. ¿La información requiere acreditación?

Cuando una condición exija acreditación formal no deberá utilizarse información meramente declarada como sustituto.

---

### 9.14. ¿Existe evidencia suficiente?

La evidencia deberá ser suficiente y aplicable a la condición concreta.

La mera existencia de Documento no deberá implicar cumplimiento.

---

### 9.15. ¿El antecedente puede utilizarse directamente?

No necesariamente.

Deberá determinarse si:

* puede utilizarse directamente;
* requiere acreditación;
* requiere reconocimiento;
* o no resulta aplicable.

---

### 9.16. ¿La Fecha es relevante?

Cuando la condición dependa del momento en que ocurrió un hecho deberá utilizarse la Fecha funcional correspondiente.

---

### 9.17. ¿La Normativa es aplicable?

La Normativa deberá comprobarse conforme a vigencia y ámbito.

No deberá utilizarse una disposición únicamente porque exista en el sistema.

---

### 9.18. ¿La condición está satisfecha?

Solo deberá considerarse satisfecha cuando exista soporte funcional suficiente conforme a las reglas aplicables.

---

### 9.19. ¿La condición está pendiente o no satisfecha?

Deberá distinguirse entre:

* una condición que todavía puede completarse;
* una condición que no se encuentra satisfecha;
* y una condición cuya situación no puede determinarse por información insuficiente.

---

### 9.20. ¿Existen incoherencias?

Cuando existan hechos incompatibles deberá evitarse una consolidación incorrecta hasta que puedan interpretarse o resolverse conforme al proceso correspondiente.

---

### 9.21. ¿Puede determinarse la situación académica global?

La situación académica global solo deberá consolidarse cuando pueda justificarse mediante el conjunto de condiciones aplicables y los hechos considerados.

Cuando todavía existan condiciones pendientes o información insuficiente podrá determinarse la situación académica disponible en ese momento, pero no deberá considerarse situación académica final cuando la resolución de dichas condiciones pueda modificar la síntesis académica.

---

## 10. Excepciones

### 10.1. AlumnoActa inexistente o no identificable

No deberá determinarse una situación académica sin un `AlumnoActa` válido e inequívocamente identificado.

---

### 10.2. Titulo no determinable

Cuando no pueda determinarse el Titulo aplicable no deberá evaluarse artificialmente un conjunto de condiciones.

---

### 10.3. Condición tratada incorrectamente como aplicable

Una condición que no resulte aplicable no deberá considerarse:

* pendiente;
* no satisfecha;
* ni necesaria para completar la situación académica.

---

### 10.4. Condición aplicable omitida

No deberá determinarse una situación académica completa ignorando una condición aplicable que pueda modificar el resultado.

---

### 10.5. Información insuficiente

Cuando falte información necesaria deberá identificarse dicha circunstancia.

No deberá completarse el vacío mediante inferencias no justificadas.

---

### 10.6. Información meramente declarada

Cuando una condición requiera acreditación no deberá considerarse satisfecha únicamente mediante información declarada por el Alumno.

---

### 10.7. Practica inexistente

La existencia de `TituloPractica` no deberá interpretarse como realización de la Practica.

---

### 10.8. Realización de Practica perteneciente a otro contexto

Un `AlumnoActaPractica` no deberá utilizarse automáticamente para satisfacer una condición de otro contexto cuando no exista aplicabilidad válida o reconocimiento cuando resulte necesario.

---

### 10.9. Duplicación de una realización histórica

No deberá crearse una nueva realización para representar la utilización posterior de una Practica ya realizada.

Cuando proceda deberá utilizarse reconocimiento.

---

### 10.10. Convocatoria sin presentación

La participación mediante `AlumnoActaConvocatoria` no deberá interpretarse automáticamente como presentación.

---

### 10.11. Presentación sin Resultado

La presentación no deberá interpretarse automáticamente como Resultado favorable ni como superación.

---

### 10.12. Resultado inexistente

Cuando una condición requiera Resultado y este todavía no exista no deberá inventarse ni deducirse a partir de Estado, presentación u otros hechos diferentes.

---

### 10.13. Resultado perteneciente a otro AlumnoActa

No deberá utilizarse un Resultado de otro `AlumnoActa` para determinar la situación actual.

---

### 10.14. Resultado perteneciente a otro nivel de evaluación

Un Resultado de módulo o materia no deberá interpretarse automáticamente como Resultado general cuando las reglas aplicables exijan mantener ambos niveles diferenciados.

Del mismo modo, un Resultado general no deberá sustituir los Resultados detallados cuando estos resulten necesarios.

---

### 10.15. Resultado incoherente

Cuando existan Resultados incompatibles deberá detectarse la incoherencia antes de determinar el cumplimiento de las condiciones afectadas.

---

### 10.16. Antecedente no reconocido cuando se requiere reconocimiento

La existencia de un antecedente no deberá utilizarse directamente cuando las reglas aplicables exijan un reconocimiento previo.

---

### 10.17. Reconocimiento inexistente inferido por semejanza

No deberá inferirse reconocimiento únicamente por:

* coincidencia de denominación;
* coincidencia de `Tipo`;
* semejanza de contenido;
* semejanza de categoría;
* o cualquier otra aproximación no respaldada por una decisión funcional válida.

---

### 10.18. Reconocimiento no aplicable

Un reconocimiento válido en otro contexto no deberá utilizarse cuando no resulte aplicable a la condición actual.

---

### 10.19. Evidencia insuficiente

La existencia de evidencia parcial o no aplicable no deberá utilizarse para considerar satisfecha una condición que requiera acreditación suficiente.

---

### 10.20. Documento inválido o fuera de contexto

Un Documento no deberá considerarse evidencia suficiente cuando:

* no corresponda al Alumno;
* no corresponda al hecho;
* no resulte válido;
* no sea aplicable;
* o no permita acreditar la condición exigida.

---

### 10.21. Prerrequisito satisfecho fuera del momento exigido

Cuando un Prerrequisito deba encontrarse satisfecho antes de un momento determinado, un cumplimiento posterior no deberá alterar retroactivamente la situación histórica anterior.

---

### 10.22. Fecha de reconocimiento utilizada como Fecha del antecedente

La Fecha del reconocimiento no deberá sustituir la Fecha en que se produjo el antecedente reconocido.

---

### 10.23. Fecha técnica utilizada como Fecha funcional

Las marcas temporales técnicas no deberán utilizarse para determinar cumplimiento temporal cuando exista una Fecha funcional específica.

---

### 10.24. Normativa no aplicable

No deberá utilizarse una Normativa que no corresponda a:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* o ámbito funcional

del contexto que se está determinando.

---

### 10.25. Aplicación retroactiva automática de cambios normativos

Los cambios posteriores de Normativa no deberán modificar automáticamente una situación académica histórica determinada conforme al contexto anterior.

---

### 10.26. Estado utilizado como sustituto de cumplimiento

No deberá utilizarse Estado como sustituto automático de la comprobación de una condición académica cuando ambos conceptos representen información diferente.

---

### 10.27. Situación académica deducida de una única actividad

No deberá determinarse la situación académica global únicamente a partir de:

* una Practica;
* un Resultado;
* una convocatoria;
* un reconocimiento;
* una acreditación;
* o cualquier otro hecho aislado

cuando existan otras condiciones aplicables.

---

### 10.28. Situación académica completa con condiciones pendientes

Cuando existan condiciones pendientes relevantes no deberá presentarse como completa una situación que todavía dependa de su resolución.

---

### 10.29. Modificación de hechos para obtener una situación determinada

`PRC-007` no deberá:

* alterar Resultados;
* modificar Fechas;
* crear realizaciones;
* crear reconocimientos;
* crear acreditaciones;
* cambiar antecedentes;
* ni modificar otros hechos académicos

con la finalidad de producir una situación académica concreta.

---

### 10.30. Cambio posterior de las condiciones generales

Los cambios posteriores en las condiciones generales del Titulo no deberán modificar automáticamente una situación académica histórica cuando esta deba interpretarse conforme al contexto anterior.

---

### 10.31. Cambio posterior de los hechos académicos

Cuando se produzca posteriormente un nuevo hecho académico válido podrá resultar necesaria una nueva determinación de la situación académica.

La nueva determinación no deberá borrar el significado de determinaciones históricas anteriores cuando estas deban conservarse.

---

### 10.32. Falta de autorización

Cuando el Usuario no disponga de autorización suficiente para realizar una operación protegida no deberá consolidarse dicha operación.

La falta de autorización deberá mantenerse diferenciada de la imposibilidad académica de determinar la situación.

---

### 10.33. Dependencia exclusiva de Auditoria

No deberá dependerse exclusivamente de `Auditoria` para reconstruir:

* condiciones aplicables;
* cumplimiento;
* Resultados considerados;
* reconocimientos;
* acreditaciones;
* Fechas;
* Normativa;
* ni situación académica histórica.

El histórico funcional deberá conservarse mediante los conceptos propios del dominio.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos funcionales directos

#### RF-ALU-006 — Determinar la situación académica final de un AlumnoActa

`RF-ALU-006` constituye el requisito funcional directo y nuclear de `PRC-007`.

La situación académica final de un `AlumnoActa` deberá determinarse considerando conjuntamente las condiciones que realmente le resulten aplicables.

No deberá deducirse únicamente de:

* un Resultado de Examen;
* un Resultado de Practica;
* una materia;
* un módulo;
* ni cualquier otra actividad aislada.

La determinación deberá constituir el punto de síntesis académica del `AlumnoActa`.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-ALU-001 — Mantener las participaciones y el historial académico de un Alumno

`RF-ALU-001` constituye un requisito funcional directo de `PRC-007`.

La situación académica deberá determinarse dentro del `AlumnoActa` concreto al que pertenezca.

Las distintas participaciones de un mismo Alumno deberán mantenerse diferenciadas.

Los hechos académicos correspondientes a otros `AlumnoActa` no deberán utilizarse automáticamente para determinar la situación actual.

El conjunto de participaciones y hechos académicos deberá permitir reconstruir la evolución académica del Alumno sin perder el contexto individual de cada `AlumnoActa`.

**Clasificación:** requisito funcional directo.

---

#### RF-NOR-003 — Determinar el cumplimiento individual y temporal de requisitos

`RF-NOR-003` constituye un requisito funcional directo y nuclear de `PRC-007`.

Para cada condición aplicable deberá poder determinarse individualmente su cumplimiento respecto del `AlumnoActa`.

Cuando la condición dependa del momento en que se produjo un hecho deberá utilizarse la Fecha funcional correspondiente.

La definición general de una condición y su satisfacción individual deberán mantenerse diferenciadas.

La existencia de una condición aplicable no deberá implicar automáticamente que se encuentre satisfecha.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-FOR-003 — Determinar participación, asistencia y cumplimiento individual de formación

`RF-FOR-003` constituye un requisito funcional directo condicionado de `PRC-007` cuando una condición aplicable dependa de formación teórica.

La determinación deberá utilizar los hechos existentes de participación, asistencia, finalización o cumplimiento según las reglas aplicables, sin considerar automáticamente equivalentes matrícula, asistencia y satisfacción de la condición.

`PRC-007` utilizará dichos hechos, pero no creará realizaciones docentes ni asistencias ficticias para alcanzar una situación determinada.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-PRA-004 — Determinar la satisfacción de un TituloPractica

`RF-PRA-004` constituye un requisito funcional directo condicionado de `PRC-007` cuando entre las condiciones aplicables exista un `TituloPractica`.

Deberá poder determinarse si el `TituloPractica` exigido se encuentra satisfecho para el `AlumnoActa`.

La satisfacción podrá justificarse mediante:

* un `AlumnoActaPractica` válido;
* o un antecedente reconocido que permita acreditar la satisfacción de la Practica exigida.

La mera existencia de una participación práctica no deberá interpretarse automáticamente como satisfacción del `TituloPractica`.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-EVA-003 — Conservar los Resultados académicos en su contexto

`RF-EVA-003` constituye un requisito funcional directo condicionado de `PRC-007` cuando la determinación dependa de Resultado académico.

Los Resultados utilizados deberán pertenecer al contexto académico correspondiente.

Un Resultado asociado a una participación concreta deberá mantenerse relacionado con el `AlumnoActa` al que pertenezca.

`PRC-007` deberá utilizar los Resultados válidos existentes, pero no generarlos ni modificarlos.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-EVA-007 — Conservar la procedencia de los Resultados de Examen

`RF-EVA-007` constituye un requisito funcional directo condicionado cuando la situación académica utilice Resultados procedentes de una convocatoria concreta. La determinación deberá respetar la procedencia de cada Resultado respecto de su participación de origen.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-EVA-009 — Aplicar la conservación y reconocimiento de aprobados parciales

`RF-EVA-009` constituye un requisito funcional directo condicionado cuando la situación académica dependa de un aprobado parcial anterior. `PRC-007` deberá determinar su aplicabilidad conforme al contexto vigente sin fabricar un nuevo Resultado.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-NOR-001 — Determinar la Normativa aplicable

`RF-NOR-001` constituye un requisito funcional directo condicionado de `PRC-007` cuando la interpretación de una condición dependa de Normativa.

Deberá poder determinarse la Normativa aplicable atendiendo al contexto correspondiente.

La determinación deberá considerar, cuando proceda:

* vigencia;
* ámbito territorial;
* ámbito administrativo;
* ámbito material;
* ámbito funcional;
* y Fecha relevante.

Una disposición existente no deberá considerarse automáticamente aplicable.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-NOR-002 — Conservar el contexto normativo histórico

`RF-NOR-002` constituye un requisito funcional directo condicionado de `PRC-007` cuando la interpretación histórica de una condición o situación académica dependa de Normativa.

Deberá conservarse o poder reconstruirse información suficiente para determinar qué Normativa justificaba:

* una condición aplicable;
* una decisión de cumplimiento;
* una interpretación académica;
* o una situación académica determinada

cuando dicha referencia resulte necesaria para interpretar correctamente el histórico.

Los cambios posteriores de Normativa no deberán modificar automáticamente:

* hechos académicos anteriores;
* condiciones históricas;
* cumplimientos ya determinados;
* ni el significado funcional de situaciones académicas que deban interpretarse conforme al contexto anterior.

No deberá utilizarse únicamente la Normativa vigente en el momento posterior de consulta para reinterpretar hechos históricos.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` constituye un requisito funcional directo condicionado de `PRC-007`.

Cuando la aplicabilidad o el cumplimiento de una condición dependa del momento en que se produjo un hecho deberá utilizarse la Fecha funcional correspondiente.

Podrán resultar relevantes, entre otras:

* Fecha de realización;
* Fecha de Resultado;
* Fecha del antecedente;
* Fecha de cumplimiento de Prerrequisito;
* Fecha de reconocimiento;
* Fecha de acreditación;
* y Fecha de vigencia.

Las marcas temporales técnicas no deberán sustituir las Fechas funcionales.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` constituye un requisito funcional directo y nuclear de `PRC-007`.

La situación académica deberá conservar o permitir reconstruir suficiente información funcional para poder interpretarse aunque posteriormente cambien:

* las condiciones generales del Titulo;
* la Normativa;
* las prácticas;
* la estructura del Examen;
* los Resultados;
* los reconocimientos;
* las acreditaciones;
* las Fechas;
* u otros elementos relacionados.

La reconstrucción del significado funcional no deberá depender exclusivamente de `Auditoria`.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-AUD-004 — Conservar evidencia suficiente del cumplimiento de requisitos

`RF-AUD-004` constituye un requisito funcional directo condicionado de `PRC-007`.

Cuando una condición se considere satisfecha deberá poder reconstruirse qué hecho, antecedente, Resultado, reconocimiento, Documento u otro mecanismo válido permitió justificar dicho cumplimiento.

La situación académica no deberá conservar únicamente una conclusión cuando resulte necesario conocer los hechos que la justifican.

**Clasificación:** requisito funcional directo condicionado.

---

### 11.2. Requisitos funcionales contextuales

#### RF-ALU-004 — Reconocer antecedentes válidos conservando su procedencia

`RF-ALU-004` constituye un requisito funcional contextual para `PRC-007`.

Los antecedentes previamente reconocidos podrán utilizarse para determinar el cumplimiento de condiciones cuando resulten aplicables.

`PRC-007` deberá utilizar el reconocimiento existente, pero no deberá:

* crear un reconocimiento inexistente;
* modificar el antecedente original;
* ni inferir reconocimiento únicamente por semejanza.

La gestión del reconocimiento corresponde al proceso específico de reconocimiento de antecedentes.

**Clasificación:** requisito funcional contextual.

---

#### RF-ALU-005 — Acreditar titulaciones previas y diferenciar información declarada

`RF-ALU-005` constituye un requisito funcional contextual para `PRC-007`.

Cuando una titulación previa resulte necesaria para comprobar una condición, deberá diferenciarse entre:

* información académica meramente declarada;
* y titulación formalmente acreditada.

`PRC-007` podrá utilizar una acreditación válida ya existente, pero no deberá considerar acreditada información meramente declarada cuando resulte necesaria acreditación formal.

**Clasificación:** requisito funcional contextual.

---

#### RF-PRA-006 — Reconocer una Practica anterior conservando su trazabilidad

`RF-PRA-006` constituye un requisito funcional contextual para `PRC-007`.

Una Practica realizada anteriormente podrá contribuir a satisfacer un `TituloPractica` cuando:

* el antecedente continúe siendo válido;
* resulte aplicable;
* y exista reconocimiento expreso cuando resulte necesario.

`PRC-007` deberá utilizar el reconocimiento ya consolidado, pero no deberá crearlo.

**Clasificación:** requisito funcional contextual.

---

#### RF-EVA-001 — Determinar si un Titulo exige Examen

`RF-EVA-001` constituye un requisito funcional contextual para `PRC-007`.

Antes de considerar el Examen entre las condiciones académicas deberá poder determinarse si forma parte de las condiciones de obtención aplicables al Titulo.

`PRC-007` utilizará dicha definición, pero no deberá modificar con carácter general si un Titulo exige Examen.

**Clasificación:** requisito funcional contextual.

---

#### RF-EVA-002 — Definir la estructura aplicable a un Examen

`RF-EVA-002` constituye un requisito funcional contextual para `PRC-007`.

Cuando resulte necesario interpretar Resultados de Examen deberá utilizarse la estructura académica previamente definida.

Esta podrá utilizar:

* `TituloExamenModulo`;
* `TituloExamenMateria`;
* o ambos conceptos cuando corresponda.

`PRC-007` utilizará dicha estructura, pero no deberá definirla ni modificarla.

**Clasificación:** requisito funcional contextual.

---

#### RF-EVA-004 — Registrar la participación en una convocatoria mediante AlumnoActaConvocatoria

`RF-EVA-004` constituye un requisito funcional contextual para `PRC-007`.

`AlumnoActaConvocatoria` podrá proporcionar el contexto de participación necesario para interpretar determinados hechos académicos.

La existencia de participación no deberá implicar automáticamente:

* presentación;
* Resultado;
* superación del Examen;
* ni situación académica final favorable.

`PRC-007` utilizará la participación existente, pero no gestionará la convocatoria.

**Clasificación:** requisito funcional contextual.

---

#### RF-DOC-003 — Determinar la evidencia necesaria para acreditar un requisito

`RF-DOC-003` constituye un requisito funcional contextual para `PRC-007`.

Cuando una condición requiera acreditación formal deberá utilizarse la evidencia exigible.

`PRC-007` podrá comprobar el cumplimiento a partir de evidencia válida ya disponible, pero la obtención y gestión especializada de dicha evidencia deberá mantenerse en el ámbito documental y de acreditación.

**Clasificación:** requisito funcional contextual.

---

#### RF-DOC-004 — Validar la vigencia de una acreditación documental

`RF-DOC-004` constituye un requisito funcional contextual para `PRC-007`.

Cuando una acreditación documental esté sometida a vigencia deberá encontrarse vigente en el momento en que resulte exigible.

`PRC-007` deberá utilizar dicha validez para determinar la situación de la condición correspondiente.

**Clasificación:** requisito funcional contextual.

---

#### RF-DOC-006 — Conservar la evidencia utilizada para justificar un cumplimiento histórico

`RF-DOC-006` constituye un requisito funcional contextual para `PRC-007`.

Cuando el cumplimiento de una condición dependa de evidencia documental deberá conservarse la relación necesaria con la evidencia utilizada.

`PRC-007` deberá poder utilizar dicha trazabilidad para justificar la situación académica determinada.

**Clasificación:** requisito funcional contextual.

---

#### RF-SEG-001 — Determinar la autorización efectiva

`RF-SEG-001` constituye un requisito funcional transversal y contextual para `PRC-007`.

Cuando la determinación o consolidación de la situación académica constituya una operación protegida deberá comprobarse que el Usuario dispone de autorización suficiente.

La autorización técnica y la validez académica de la determinación deberán mantenerse diferenciadas.

**Clasificación:** requisito funcional transversal y contextual.

---

### 11.3. Requisitos fuera de la trazabilidad directa

No deberán considerarse requisitos funcionales directos de `PRC-007` aquellos cuyo objeto principal sea:

* definir las condiciones generales de un Titulo;
* crear o preparar un Acta;
* incorporar un Alumno;
* realizar una Practica;
* crear una realización mediante `AlumnoActaPractica`;
* reconocer un antecedente;
* acreditar una titulación previa;
* obtener o gestionar evidencia;
* crear una convocatoria;
* gestionar la participación en una convocatoria;
* generar o modificar Resultados;
* ejecutar un traslado;
* ejecutar un cambio de titulación;
* gestionar planificación;
* gestionar recursos;
* gestionar Desplazamientos;
* gestionar obligaciones económicas;
* gestionar Pagos;
* gestionar comunicaciones;
* mantener Configuracion;
* emitir el Titulo;
* ni cerrar el Acta.

`PRC-007` podrá utilizar hechos procedentes de estos ámbitos cuando resulten necesarios para determinar la situación académica, pero no deberá asumir sus procesos completos.

---

### 11.4. Síntesis de trazabilidad funcional directa

La revisión inicial de `RF-000` determina como requisitos funcionales directos de `PRC-007`:

| Requisito | Función dentro de `PRC-007` |
| -------------- | --------------------------------------------------------------------------- |
| `RF-ALU-006` | Determinar la situación académica final del `AlumnoActa` |
| `RF-ALU-001` | Mantener la determinación dentro del contexto individual del `AlumnoActa` |
| `RF-NOR-003` | Determinar individual y temporalmente el cumplimiento |
| `RF-FOR-003` | Determinar participación, asistencia y cumplimiento de formación |
| `RF-PRA-004` | Determinar la satisfacción de `TituloPractica` cuando corresponda |
| `RF-EVA-003` | Utilizar los Resultados académicos dentro de su contexto |
| `RF-EVA-007` | Respetar la procedencia de los Resultados utilizados |
| `RF-EVA-009` | Aplicar conservación/reconocimiento de aprobados parciales |
| `RF-NOR-001` | Determinar la Normativa aplicable cuando resulte necesaria |
| `RF-NOR-002` | Conservar el contexto normativo histórico cuando resulte necesario |
| `RF-CAL-001` | Utilizar las Fechas funcionales necesarias |
| `RF-AUD-001` | Conservar el significado histórico independientemente de Auditoria |
| `RF-AUD-004` | Conservar evidencia suficiente del cumplimiento |

Se determinan:

**13 requisitos funcionales directos.**

Deberán distinguirse:

**Requisitos directos estructurales**

* `RF-ALU-006`;
* `RF-ALU-001`;
* `RF-NOR-003`;
* `RF-AUD-001`.

**Requisitos directos condicionados**

* `RF-FOR-003`;
* `RF-PRA-004`;
* `RF-EVA-003`;
* `RF-EVA-007`;
* `RF-EVA-009`;
* `RF-NOR-001`;
* `RF-NOR-002`;
* `RF-CAL-001`;
* `RF-AUD-004`.

---

### 11.5. Criterio de frontera funcional

La trazabilidad de `PRC-007` deberá interpretarse conforme al siguiente principio:

**PRC-007 determina la situación académica de un `AlumnoActa` a partir de las condiciones que realmente le resultan aplicables y de los hechos académicos válidos que permiten comprobarlas; no crea los hechos utilizados para alcanzar dicha situación.**

Por tanto:

* definir una condición no equivale a satisfacerla;
* realizar una Practica no equivale automáticamente a satisfacer cualquier `TituloPractica`;
* participar en una convocatoria no equivale a superar el Examen;
* presentar un Examen no equivale a obtener Resultado favorable;
* Resultado favorable no equivale automáticamente a completar el Titulo;
* antecedente no equivale a reconocimiento;
* reconocimiento no equivale automáticamente a cumplimiento;
* evidencia no equivale por sí sola a cumplimiento;
* condición no aplicable no equivale a condición incumplida;
* y situación académica no deberá deducirse de una única actividad aislada.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas de negocio directas

#### RN-ALU-012 — Determinación de la situación académica final

`RN-ALU-012` constituye la regla de negocio directa y nuclear de `PRC-007`.

La situación académica final de un `AlumnoActa` deberá determinarse considerando el conjunto de condiciones que le resulten aplicables y no únicamente el Resultado de una actividad concreta.

La determinación deberá integrar los distintos hechos académicos necesarios para obtener una interpretación conjunta de la situación del `AlumnoActa`.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-NOR-005 — Cumplimiento individual de requisitos

`RN-NOR-005` constituye una regla de negocio directa y nuclear de `PRC-007`.

El cumplimiento de cada requisito o condición deberá determinarse individualmente para el `AlumnoActa` correspondiente.

La definición general de la condición y su satisfacción individual deberán mantenerse diferenciadas.

La existencia de una condición no deberá implicar automáticamente que se encuentre satisfecha.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-EVA-008 — Un Resultado favorable no implica la obtención automática del Titulo

`RN-EVA-008` constituye una regla de negocio directa y nuclear de `PRC-007`.

Un Resultado favorable en:

* Examen;
* módulo;
* materia;
* `AlumnoActaPractica`;
* u otra actividad evaluable

no deberá interpretarse automáticamente como cumplimiento de todas las condiciones necesarias para obtener el Titulo.

Deberán comprobarse conjuntamente las demás condiciones de obtención aplicables.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-EVA-003 — Evaluación individual

`RN-EVA-003` constituye una regla de negocio directa condicionada de `PRC-007`.

Todo Resultado académico correspondiente a una participación concreta deberá interpretarse dentro del `AlumnoActa` al que pertenezca.

Un Resultado no deberá utilizarse únicamente por encontrarse asociado al Alumno cuando su significado dependa de una participación concreta.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-EVA-004 — Resultado de una actividad evaluable

`RN-EVA-004` constituye una regla de negocio directa condicionada de `PRC-007`.

Cuando una condición académica dependa de una actividad evaluable deberá poder utilizarse el Resultado correspondiente para determinar su cumplimiento.

La inexistencia de Resultado no deberá sustituirse mediante Estado, participación o presentación cuando representen conceptos diferentes.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-EVA-005 — Diferencia entre Estado y Resultado

`RN-EVA-005` constituye una regla de negocio directa condicionada de `PRC-007`.

El Estado de una actividad o proceso no deberá utilizarse como sustituto de Resultado cuando ambos conceptos representen información diferente.

La determinación de la situación académica deberá respetar dicha separación.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-PRA-004 — Satisfacción de TituloPractica

`RN-PRA-004` constituye una regla de negocio directa condicionada de `PRC-007`.

Un `TituloPractica` solo deberá considerarse satisfecho para un `AlumnoActa` cuando exista:

* un `AlumnoActaPractica` válido;
* o un antecedente reconocido que permita acreditar dicha satisfacción.

La participación práctica por sí sola no deberá implicar satisfacción automática.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-001 — Identificación de la Normativa aplicable

`RN-NOR-001` constituye una regla de negocio directa condicionada de `PRC-007`.

Cuando la interpretación de una condición dependa de Normativa deberá poder determinarse la disposición aplicable.

La determinación deberá atender al contexto funcional y temporal correspondiente.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-002 — Aplicación de Normativa según vigencia y ámbito

`RN-NOR-002` constituye una regla de negocio directa condicionada de `PRC-007`.

Una disposición normativa solo deberá utilizarse para determinar una condición académica cuando:

* se encuentre vigente en el momento funcional correspondiente;
* y pertenezca al ámbito territorial, administrativo, material o funcional aplicable.

La mera existencia de una disposición no deberá implicar su aplicabilidad.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-003 — Conservación de la referencia normativa

`RN-NOR-003` constituye una regla de negocio directa condicionada de `PRC-007`.

Cuando una condición relevante para determinar la situación académica dependa de Normativa deberá conservarse o poder reconstruirse la referencia necesaria para determinar qué Normativa justificaba dicha condición.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-004 — No retroactividad automática de cambios normativos

`RN-NOR-004` constituye una regla de negocio directa condicionada de `PRC-007`.

La modificación posterior de una disposición normativa no deberá alterar automáticamente:

* hechos académicos históricos;
* condiciones aplicables en un momento anterior;
* cumplimientos ya determinados;
* ni situaciones académicas que deban interpretarse conforme al contexto normativo anterior.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-008 — Cumplimiento temporal de prerrequisitos

`RN-NOR-008` constituye una regla de negocio directa condicionada de `PRC-007`.

Cuando un `Prerrequisito` deba encontrarse satisfecho antes de un momento determinado deberá comprobarse su cumplimiento conforme al momento exigido por la Normativa o las reglas aplicables.

La Fecha posterior de:

* reconocimiento;
* acreditación;
* comprobación;
* o determinación de la situación académica

no deberá alterar retroactivamente el momento real en que el Prerrequisito fue satisfecho.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-AUD-001 — Conservación del histórico funcional

`RN-AUD-001` constituye una regla de negocio directa y nuclear de `PRC-007`.

La información necesaria para interpretar históricamente una situación académica deberá conservar su significado aunque posteriormente cambien otros elementos del dominio.

Los cambios posteriores no deberán modificar automáticamente una situación histórica cuando esta deba interpretarse conforme al contexto anterior.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

`RN-AUD-002` constituye una regla de negocio directa y nuclear de `PRC-007`.

La reconstrucción de la situación académica no deberá depender exclusivamente de `Auditoria`.

Los hechos funcionales del dominio deberán conservar información suficiente para interpretar:

* condiciones aplicables;
* cumplimiento;
* Resultados;
* reconocimientos;
* Fechas;
* y demás elementos relevantes.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-AUD-006 — Trazabilidad de requisitos satisfechos

`RN-AUD-006` constituye una regla de negocio directa condicionada de `PRC-007`.

Cuando una condición se considere satisfecha deberá poder reconstruirse cómo se justificó dicho cumplimiento.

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

`RN-PRA-001` constituye una regla de negocio contextual para `PRC-007`.

Cuando un Titulo exija una Practica deberá existir un `TituloPractica` que determine la Practica exigida y las condiciones aplicables.

`PRC-007` utiliza dicha definición, pero no la crea ni modifica.

**Clasificación:** regla de negocio contextual.

---

#### RN-PRA-006 — Reconocimiento de una realización anterior

`RN-PRA-006` constituye una regla de negocio contextual para `PRC-007`.

Una realización anterior únicamente podrá utilizarse para satisfacer posteriormente un `TituloPractica` cuando:

* continúe siendo válida;
* resulte aplicable;
* y sea reconocida expresamente cuando corresponda.

`PRC-007` utiliza el reconocimiento existente, pero no lo crea.

**Clasificación:** regla de negocio contextual.

---

#### RN-PRA-007 — Trazabilidad del reconocimiento de Practica

`RN-PRA-007` constituye una regla de negocio contextual para `PRC-007`.

Cuando un `TituloPractica` se considere satisfecho mediante reconocimiento deberá poder determinarse el antecedente que justificó dicho reconocimiento.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-008 — Reconocimiento de antecedentes del Alumno

`RN-ALU-008` constituye una regla de negocio contextual para `PRC-007`.

Un antecedente previo solo podrá utilizarse para cumplir una condición posterior cuando:

* resulte válido;
* sea aplicable;
* y sea reconocido expresamente cuando corresponda.

`PRC-007` deberá utilizar reconocimientos consolidados sin inferirlos por coincidencia de denominación, categoría o `Tipo`.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-009 — Conservación de la procedencia del reconocimiento

`RN-ALU-009` constituye una regla de negocio contextual para `PRC-007`.

Cuando una condición se considere satisfecha mediante reconocimiento deberá poder determinarse el antecedente del que procede.

`PRC-007` utilizará dicha procedencia para justificar el cumplimiento cuando resulte necesario.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-010 — Acreditación de titulaciones previas

`RN-ALU-010` constituye una regla de negocio contextual para `PRC-007`.

Cuando una titulación previa resulte necesaria para comprobar un requisito o Prerrequisito deberá encontrarse acreditada mediante el mecanismo admitido.

`PRC-007` utilizará dicha acreditación para determinar la condición correspondiente.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-011 — Información académica declarada no equivale a acreditación

`RN-ALU-011` constituye una regla de negocio contextual para `PRC-007`.

La información académica declarada por un Alumno no deberá considerarse automáticamente acreditada cuando resulte necesario demostrar formalmente el cumplimiento de un requisito o Prerrequisito.

**Clasificación:** regla de negocio contextual.

---

#### RN-FOR-004 — Diferenciar matrícula, asistencia, participación y cumplimiento

`RN-FOR-004` constituye una regla contextual directa cuando la situación académica dependa de formación teórica. La mera matrícula o asistencia no deberá interpretarse automáticamente como cumplimiento.

**Clasificación:** regla de negocio contextual directa.

---

#### RN-EVA-001 — Examen exigido únicamente cuando corresponda

`RN-EVA-001` constituye una regla de negocio contextual para `PRC-007`.

Un Examen solo deberá exigirse cuando forme parte de las condiciones de obtención aplicables al Titulo.

No deberá presumirse que todo Titulo requiere Examen.

**Clasificación:** regla de negocio contextual.

---

#### RN-EVA-002 — Estructura del Examen

`RN-EVA-002` constituye una regla de negocio contextual para `PRC-007`.

La estructura del Examen deberá corresponder a las condiciones aplicables al Titulo y a la Normativa.

Cuando exista estructura detallada podrá utilizar:

* `TituloExamenModulo`;
* `TituloExamenMateria`;
* o ambos conceptos cuando corresponda.

`PRC-007` utiliza esta estructura para interpretar los Resultados, pero no la define.

**Clasificación:** regla de negocio contextual.

---

#### RN-EVA-006 — Participación mediante AlumnoActaConvocatoria

`RN-EVA-006` constituye una regla de negocio contextual para `PRC-007`.

Cuando un `AlumnoActa` participe en una convocatoria oficial de Examen, dicha participación deberá estar representada mediante `AlumnoActaConvocatoria`.

La participación administrativa no deberá confundirse con el Resultado académico.

**Clasificación:** regla de negocio contextual.

---

#### RN-EVA-011 — Procedencia del Resultado

Los Resultados utilizados para determinar la situación académica deberán conservar su procedencia respecto de la participación concreta que los originó cuando sea relevante.

**Clasificación:** regla de negocio contextual directa.

---

#### RN-EVA-014 — Conservación contextual de aprobados parciales

Un aprobado parcial anterior solo deberá producir efectos en la situación académica cuando continúe siendo válido conforme a las condiciones normativas, temporales, territoriales y administrativas aplicables.

**Clasificación:** regla de negocio contextual directa.

---

#### RN-EVA-015 — Conservación, reconocimiento y nueva evaluación son hechos distintos

La utilización de un Resultado previo deberá conservar su procedencia y no convertirse en una nueva evaluación ficticia.

**Clasificación:** regla de negocio contextual directa.

---

#### RN-DOC-003 — Evidencia para acreditar un requisito

`RN-DOC-003` constituye una regla de negocio contextual para `PRC-007`.

Cuando resulte necesario demostrar formalmente un cumplimiento deberá disponerse del Documento exigible o de otra evidencia válida admitida.

La información declarada no deberá sustituir la acreditación formal cuando esta resulte necesaria.

**Clasificación:** regla de negocio contextual.

---

#### RN-DOC-006 — Vigencia documental

`RN-DOC-006` constituye una regla de negocio contextual para `PRC-007`.

Cuando la evidencia documental esté sometida a vigencia deberá encontrarse vigente en el momento en que resulte exigible.

**Clasificación:** regla de negocio contextual.

---

#### RN-SEG-001 — Autorización efectiva

`RN-SEG-001` constituye una regla de negocio transversal y contextual para `PRC-007`.

La capacidad del Usuario para consolidar una operación protegida deberá determinarse conforme a los Roles y Permisos aplicables.

La autorización técnica no deberá sustituir la validez académica de la determinación.

**Clasificación:** regla de negocio transversal y contextual.

---

### 12.3. Reglas fuera de la trazabilidad directa

No deberán considerarse reglas directas de `PRC-007` aquellas cuyo objeto principal sea:

* crear las condiciones generales del Titulo;
* realizar una Practica;
* crear `AlumnoActaPractica`;
* gestionar una convocatoria;
* crear `AlumnoActaConvocatoria`;
* generar o modificar Resultados;
* reconocer antecedentes;
* acreditar evidencia;
* gestionar Documentos;
* ejecutar traslados;
* ejecutar cambios de titulación;
* gestionar recursos;
* gestionar planificación;
* gestionar Desplazamientos;
* gestionar economía;
* gestionar comunicaciones;
* emitir el Titulo;
* ni cerrar el Acta.

La existencia de hechos procedentes de estos ámbitos no deberá ampliar artificialmente la responsabilidad de `PRC-007`.

---

### 12.4. Síntesis de reglas de negocio directas

La revisión inicial de `DOM-002` determina como reglas de negocio directas de `PRC-007`:

| Regla | Función dentro de `PRC-007` |
| -------------- | -------------------------------------------------------------------------------- |
| `RN-ALU-012` | Determinar conjuntamente la situación académica final |
| `RN-NOR-005` | Determinar individualmente el cumplimiento |
| `RN-EVA-008` | Evitar que un Resultado favorable implique automáticamente completar el Titulo |
| `RN-EVA-003` | Mantener los Resultados dentro del `AlumnoActa` correspondiente |
| `RN-EVA-004` | Utilizar Resultado de actividad evaluable cuando sea necesario |
| `RN-EVA-005` | Diferenciar Estado y Resultado |
| `RN-FOR-004` | Diferenciar matrícula, asistencia, participación y cumplimiento |
| `RN-EVA-011` | Respetar la procedencia del Resultado |
| `RN-EVA-014` | Aplicar conservación contextual de aprobados parciales |
| `RN-EVA-015` | Diferenciar conservación, reconocimiento y nueva evaluación |
| `RN-PRA-004` | Determinar la satisfacción de `TituloPractica` |
| `RN-NOR-001` | Determinar la Normativa aplicable cuando corresponda |
| `RN-NOR-002` | Aplicación de Normativa según vigencia y ámbito |
| `RN-NOR-003` | Conservar el contexto normativo histórico cuando resulte necesario |
| `RN-NOR-004` | No retroactividad automática de cambios normativos |
| `RN-NOR-008` | Cumplimiento temporal de prerrequisitos |
| `RN-AUD-001` | Conservar el histórico funcional |
| `RN-AUD-002` | Mantener el histórico independiente de Auditoria |
| `RN-AUD-006` | Conservar trazabilidad del cumplimiento |

Se determinan:

**19 reglas de negocio directas.**

Deberán distinguirse:

**Reglas directas estructurales**

* `RN-ALU-012`;
* `RN-NOR-005`;
* `RN-EVA-008`;
* `RN-AUD-001`;
* `RN-AUD-002`.

**Reglas directas condicionadas**

* `RN-EVA-003`;
* `RN-EVA-004`;
* `RN-EVA-005`;
* `RN-FOR-004`;
* `RN-EVA-011`;
* `RN-EVA-014`;
* `RN-EVA-015`;
* `RN-PRA-004`;
* `RN-NOR-001`;
* `RN-NOR-002`;
* `RN-NOR-003`;
* `RN-NOR-004`;
* `RN-AUD-006`.

---

### 12.5. Criterio de frontera de las reglas de negocio

Las reglas de `PRC-007` deberán interpretarse conforme al siguiente principio:

**la situación académica constituye una síntesis individual de las condiciones realmente aplicables al `AlumnoActa` y de su cumplimiento, sin sustituir los hechos académicos, reconocimientos, evidencias o Resultados que permiten justificarla.**

Por tanto:

* condición general y cumplimiento individual son conceptos diferentes;
* condición no aplicable y condición incumplida son conceptos diferentes;
* realización y satisfacción de `TituloPractica` son conceptos diferentes;
* participación en convocatoria y Resultado son conceptos diferentes;
* Estado y Resultado son conceptos diferentes;
* antecedente y reconocimiento son conceptos diferentes;
* reconocimiento y cumplimiento son conceptos diferentes;
* información declarada y acreditación son conceptos diferentes;
* evidencia y cumplimiento son conceptos diferentes;
* Resultado favorable y situación académica final son conceptos diferentes;
* y `Auditoria` no sustituye la trazabilidad funcional del cumplimiento.

---

## 13. Procesos relacionados

### 13.1. PRC-001 — Gestionar las condiciones de un Titulo

`PRC-001` define las condiciones generales aplicables al Titulo.

`PRC-007` deberá utilizar dichas condiciones para determinar cuáles resultan realmente aplicables al `AlumnoActa`, pero no deberá:

* crearlas;
* modificarlas;
* eliminarlas;
* ni reinterpretarlas fuera del contexto normativo correspondiente.

La definición general de las condiciones del Titulo y su cumplimiento individual deberán mantenerse diferenciados.

---

### 13.2. PRC-002 — Crear y preparar un Acta

`PRC-002` establece el contexto concreto del Acta dentro del que participa el `AlumnoActa`.

Podrá proporcionar información relevante sobre:

* Titulo;
* condiciones del Acta;
* prácticas previstas;
* convocatoria prevista;
* Fechas;
* planificación;
* y demás elementos organizativos.

`PRC-007` deberá utilizar dicho contexto cuando resulte necesario, pero la información general del Acta no deberá sustituir los hechos académicos individuales del `AlumnoActa`.

---

### 13.3. PRC-003 — Incorporar un Alumno a un Acta

`PRC-003` crea el `AlumnoActa` que constituye el contexto individual sobre el que posteriormente deberá determinarse la situación académica.

La incorporación inicial no deberá implicar automáticamente:

* satisfacción de requisitos;
* realización de prácticas;
* reconocimiento de antecedentes;
* participación en Examen;
* Resultado;
* ni situación académica final favorable.

`PRC-007` deberá trabajar sobre el `AlumnoActa` ya existente.

---

### 13.4. PRC-004 — Gestionar la realización de una Practica

`PRC-004` genera y conserva las realizaciones prácticas y participaciones individuales que podrán utilizarse posteriormente para determinar el cumplimiento de `TituloPractica`.

`PRC-007` deberá utilizar:

* `ActaPractica`;
* `AlumnoActaPractica`;
* Resultado cuando corresponda;
* y demás información funcional necesaria

sin modificar ni duplicar la realización original.

La existencia de una realización no deberá implicar automáticamente la satisfacción de cualquier `TituloPractica`.

---

### 13.5. PRC-005 — Reconocer antecedentes académicos

`PRC-005` determina cuándo un antecedente académico puede utilizarse válidamente dentro de un contexto posterior.

`PRC-007` podrá utilizar los reconocimientos consolidados para determinar el cumplimiento de las condiciones correspondientes.

No deberá:

* crear reconocimientos inexistentes;
* inferirlos por semejanza;
* modificar su procedencia;
* ni sustituir el reconocimiento por el antecedente original cuando ambos conceptos representen hechos diferentes.

---

### 13.6. PRC-006 — Gestionar la participación en una convocatoria de Examen

`PRC-006` conserva la participación individual de un `AlumnoActa` en una convocatoria oficial mediante `AlumnoActaConvocatoria`.

`PRC-007` podrá utilizar dicho contexto para interpretar:

* convocatoria utilizada;
* presentación;
* no presentación;
* Fechas;
* `LugarExamen`;
* incidencias;
* y relación con Resultados.

La existencia de `AlumnoActaConvocatoria` no deberá interpretarse automáticamente como superación del Examen.

---

### 13.7. PRC-008 — Trasladar un Alumno entre Actas

Un traslado podrá provocar la necesidad de determinar nuevamente la situación académica del `AlumnoActa` de destino.

Los hechos académicos del contexto de origen deberán conservarse.

Su posible utilización en el contexto de destino deberá respetar:

* aplicabilidad;
* reconocimiento;
* acreditación;
* Fechas;
* Normativa;
* y demás condiciones correspondientes.

`PRC-007` no deberá ejecutar el traslado.

---

### 13.8. PRC-009 — Gestionar un cambio de titulación

Un cambio de titulación deberá provocar la revisión de las condiciones aplicables al nuevo Titulo.

Los requisitos satisfechos anteriormente no deberán considerarse automáticamente satisfechos para la nueva titulación.

`PRC-007` podrá determinar posteriormente la nueva situación académica utilizando únicamente los hechos, reconocimientos y acreditaciones que resulten válidos y aplicables.

---

### 13.9. PRC-013 — Acreditar un requisito mediante evidencia

Cuando una condición requiera evidencia deberá utilizarse `PRC-013` para obtener, comprobar o conservar dicha acreditación cuando constituya un proceso funcional independiente.

`PRC-007` podrá utilizar la acreditación válida resultante para determinar el cumplimiento.

La existencia de evidencia y la decisión de considerar satisfecha una condición deberán mantenerse diferenciadas.

---

### 13.10. PRC-017 — Cerrar un Acta

El cierre del Acta deberá mantenerse diferenciado de la situación académica individual de sus `AlumnoActa`.

Un Acta podrá finalizar su recorrido general sin que todos los `AlumnoActa` hayan completado necesariamente las condiciones de obtención del Titulo.

`PRC-007` deberá proporcionar la situación académica individual necesaria para interpretar el recorrido de cada Alumno.

El cierre posterior del Acta no deberá modificar automáticamente situaciones académicas históricas.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio general

La situación académica de un `AlumnoActa` deberá poder justificarse mediante las condiciones aplicables y los hechos funcionales utilizados para determinar su cumplimiento.

Deberá poder reconstruirse:

* qué condiciones fueron consideradas;
* cuáles resultaron aplicables;
* cuáles no resultaron aplicables;
* qué hechos académicos se utilizaron;
* qué Resultados fueron considerados;
* qué reconocimientos intervinieron;
* qué acreditaciones se utilizaron;
* qué Fechas resultaron relevantes;
* qué Normativa fue aplicada;
* qué condiciones se consideraron satisfechas;
* cuáles quedaron pendientes;
* cuáles no se encontraban satisfechas;
* y qué situación académica resultó de la determinación.

---

### 14.2. AlumnoActa

Toda determinación deberá permanecer vinculada al `AlumnoActa` correspondiente.

No deberá reconstruirse una situación académica utilizando indiscriminadamente hechos pertenecientes a otras participaciones del mismo Alumno.

Cuando un hecho procedente de otro contexto pueda resultar aplicable deberá utilizarse mediante el mecanismo funcional correspondiente.

---

### 14.3. Condiciones aplicables

Deberá poder determinarse qué condiciones resultaban realmente aplicables al `AlumnoActa` en el momento de la determinación.

La existencia general de una condición en el Titulo no deberá impedir conservar que:

* no resultaba aplicable;
* había sido exceptuada válidamente;
* había sido satisfecha mediante reconocimiento;
* o debía interpretarse conforme a otro contexto funcional válido.

---

### 14.4. Cumplimiento

Cuando una condición se considere satisfecha deberá poder determinarse qué hecho permitió justificarla.

La trazabilidad podrá relacionar, según corresponda:

* `AlumnoActaPractica`;
* Resultado;
* `AlumnoExamenModulo`;
* `AlumnoExamenMateria`;
* reconocimiento;
* antecedente;
* Documento;
* acreditación;
* Fecha;
* u otro mecanismo válido.

La conclusión de cumplimiento no deberá sustituir los hechos que la justifican.

---

### 14.5. Prerrequisitos

Cuando una condición tenga naturaleza de Prerrequisito deberá poder reconstruirse:

* qué condición debía encontrarse satisfecha;
* qué hecho justificó su cumplimiento;
* en qué Fecha se produjo dicho hecho;
* y si ocurrió antes del momento exigido.

Un reconocimiento o acreditación posterior no deberá modificar retroactivamente la Fecha real del antecedente.

---

### 14.6. Prácticas

Cuando la situación académica dependa de una Practica deberá poder determinarse:

* qué `TituloPractica` resultaba aplicable;
* qué `AlumnoActaPractica` justificó su cumplimiento cuando corresponda;
* qué Resultado existía cuando fuese relevante;
* o qué reconocimiento permitió utilizar una realización histórica.

Una realización posterior no deberá sustituir ni eliminar las anteriores.

---

### 14.7. Examen

Cuando el Titulo exija Examen deberá poder reconstruirse:

* que el Examen resultaba exigible;
* cuál era su estructura académica;
* qué participación correspondía al `AlumnoActa`;
* qué convocatoria se utilizó;
* si existió presentación;
* qué Resultados se obtuvieron;
* y cómo dichos Resultados afectaron al cumplimiento de las condiciones académicas.

Participación, presentación, Resultado y cumplimiento deberán conservarse diferenciados.

---

### 14.8. Resultados

Cada Resultado utilizado deberá conservar su contexto funcional.

Deberá poder determinarse:

* a qué `AlumnoActa` pertenece;
* qué actividad evaluable lo produjo;
* qué nivel de evaluación representa;
* qué Fecha le corresponde;
* y qué condiciones permite comprobar.

Los cambios posteriores de Estado o de otras condiciones no deberán modificar automáticamente un Resultado histórico.

---

### 14.9. Reconocimientos

Cuando una condición se considere satisfecha mediante reconocimiento deberá poder determinarse:

* qué reconocimiento fue utilizado;
* qué antecedente lo justificó;
* qué evidencia respaldó la decisión cuando correspondiera;
* y para qué condición resultaba aplicable.

La cadena de procedencia deberá mantenerse hasta el antecedente funcional de origen cuando resulte necesaria para interpretar correctamente el histórico.

---

### 14.10. Acreditaciones

Cuando se utilice acreditación deberá poder determinarse qué evidencia justificó originalmente la condición.

La sustitución posterior de un Documento o acreditación no deberá impedir reconstruir la evidencia utilizada cuando esta resulte históricamente relevante.

---

### 14.11. Fechas

Las Fechas funcionales deberán conservarse conforme a su significado.

Cuando resulten necesarias deberán diferenciarse, entre otras:

* Fecha de realización;
* Fecha de Resultado;
* Fecha de antecedente;
* Fecha de reconocimiento;
* Fecha de acreditación;
* Fecha de vigencia;
* y Fecha de determinación de la situación académica.

La Fecha de la determinación no deberá sustituir la Fecha de los hechos que la justifican.

---

### 14.12. Normativa

Cuando una condición dependa de Normativa deberá poder determinarse qué disposición resultaba aplicable en el momento funcional correspondiente.

Los cambios normativos posteriores no deberán modificar automáticamente:

* cumplimiento histórico;
* Resultados;
* reconocimientos;
* acreditaciones;
* ni situaciones académicas ya determinadas

cuando deban interpretarse conforme al contexto anterior.

---

### 14.13. Nueva determinación de la situación académica

La aparición posterior de un nuevo hecho académico podrá provocar una nueva determinación.

Podrán justificar una nueva evaluación, entre otros:

* nueva Practica;
* nuevo Resultado;
* nuevo reconocimiento;
* nueva acreditación;
* resolución de una incidencia;
* corrección válida de información;
* o cualquier otro hecho funcional relevante.

La nueva determinación deberá utilizar el contexto actualizado.

Cuando resulte necesario conservar histórico, la nueva situación no deberá borrar el significado de determinaciones anteriores.

---

### 14.14. Situación académica histórica

Cuando deba conservarse una situación académica histórica deberá poder interpretarse conforme a:

* las condiciones aplicables entonces;
* los hechos disponibles;
* las Fechas relevantes;
* la Normativa correspondiente;
* y la evidencia utilizada.

No deberá reconstruirse exclusivamente aplicando las condiciones actuales sobre hechos históricos.

---

### 14.15. Auditoria

Las actuaciones relevantes podrán registrarse mediante `Auditoria` conforme a las reglas generales.

Sin embargo:

**Auditoria no sustituye el histórico funcional de la situación académica.**

La reconstrucción de:

* condiciones aplicables;
* cumplimiento;
* Resultados;
* reconocimientos;
* acreditaciones;
* Fechas;
* Normativa;
* ni situación académica

no deberá depender exclusivamente de registros técnicos de Auditoria.

---

## 15. Resultado consolidado del proceso

`PRC-007` puede representarse mediante el siguiente recorrido:

`identificar AlumnoActa`

→

`identificar Titulo y contexto académico`

→

`determinar condiciones potencialmente aplicables`

→

`determinar condiciones realmente aplicables`

→

`identificar hechos académicos relevantes`

→

`comprobar Prerrequisitos cuando correspondan`

→

`comprobar TituloPractica cuando correspondan`

→

`comprobar Examen cuando corresponda`

→

`comprobar Resultados`

→

`considerar reconocimientos válidos`

→

`considerar acreditaciones válidas`

→

`considerar antecedentes aplicables`

→

`comprobar Fechas funcionales`

→

`comprobar Normativa aplicable`

→

`determinar cumplimiento individual de cada condición`

→

`detectar información insuficiente o incoherente`

→

`determinar condiciones satisfechas`

→

`determinar condiciones pendientes o no satisfechas`

→

`determinar condiciones no aplicables`

→

`comprobar coherencia global`

→

`determinar situación académica del AlumnoActa`

→

`conservar trazabilidad`

→

`conservar histórico funcional cuando corresponda`

El resultado constituye:

**una determinación individual, conjunta, contextualizada y trazable de la situación académica de un `AlumnoActa`, basada en las condiciones que realmente le resultan aplicables y en los hechos académicos válidos que permiten comprobar su cumplimiento.**

La determinación podrá reflejar, cuando corresponda:

* condiciones satisfechas;
* condiciones pendientes;
* condiciones no satisfechas;
* condiciones no aplicables;
* información insuficiente;
* incoherencias pendientes de resolución;
* y situación académica resultante.

No constituye por sí misma:

* una nueva Practica;
* un nuevo `AlumnoActaPractica`;
* una nueva participación en convocatoria;
* un nuevo Resultado;
* un reconocimiento;
* una acreditación;
* un Documento;
* un traslado;
* un cambio de titulación;
* la emisión del Titulo;
* ni el cierre del Acta.

---

## 16. Referencias

### 16.1. Documentos de procesos

* `PRC-000 — Marco y Catálogo de Procesos`.
* `PRC-001 — Gestionar las condiciones de un Titulo`.
* `PRC-002 — Crear y preparar un Acta`.
* `PRC-003 — Incorporar un Alumno a un Acta`.
* `PRC-004 — Gestionar la realización de una Practica`.
* `PRC-005 — Reconocer antecedentes académicos`.
* `PRC-006 — Gestionar la participación en una convocatoria de Examen`.
* `PRC-008 — Trasladar un Alumno entre Actas`.
* `PRC-009 — Gestionar un cambio de titulación`.
* `PRC-013 — Acreditar un requisito mediante evidencia`.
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
* `RF-ALU-006 — Determinar la situación académica final de un AlumnoActa`.
* `RF-PRA-004 — Determinar la satisfacción de un TituloPractica`.
* `RF-EVA-003 — Conservar los Resultados académicos en su contexto`.
* `RF-NOR-001 — Determinar la Normativa aplicable`.
* `RF-NOR-002 — Conservar el contexto normativo histórico`.
* `RF-NOR-003 — Determinar el cumplimiento individual y temporal de requisitos`.
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`.
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`.
* `RF-AUD-004 — Conservar evidencia suficiente del cumplimiento de requisitos`.

La trazabilidad funcional directa de `PRC-007` queda establecida en la sección 11.

---

### 16.4. Reglas de negocio

* `DOM-002 — Reglas de negocio del dominio`.

Las reglas directas y contextuales aplicables a `PRC-007` quedan establecidas en la sección 12.

---
