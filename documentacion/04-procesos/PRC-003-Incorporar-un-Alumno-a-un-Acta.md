# PRC-003 — Incorporar un Alumno a un Acta

| Campo                       | Valor                                                                                                                                                                  |
|-----------------------------|------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| **Documento**               | Incorporar un Alumno a un Acta                                                                                                                                         |
| **Identificador**           | `PRC-003`                                                                                                                                                              |
| **Versión** | 1.3 |
| **Estado**                  | Consolidado |
| **Autor**                   | Miguel Angel Pastora Pereila                                                                                                                                           |
| **Fecha de creación**       | 2026-08-21                                                                                                                                                             |
| **Última revisión** | 2026-11-16 |
| **Descripción**             | Define el proceso mediante el que una Persona adquiere o reutiliza condición de Alumno al incorporarse a un Acta determinada y se constituye su contexto individual mediante `AlumnoActa`. |
| **Documentos relacionados** | `PRC-000` · `PRC-001` · `PRC-002` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000`                                                                                       |
| **Dependencias**            | `PRC-000` · `PRC-002` · `DOM-002` · `DOM-003` · `RF-000`                                                                                                               |
| **Palabras clave**          | Alumno, Persona, Acta, AlumnoActa, incorporación, contexto individual, requisitos, histórico funcional                                                                 |

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Alcance](#2-alcance)
3. [3. Objetivo del proceso](#3-objetivo-del-proceso)
4. [4. Inicio](#4-inicio)
5. [5. Resultado](#5-resultado)
6. [6. Participantes](#6-participantes)
7. [7. Información y conceptos implicados](#7-información-y-conceptos-implicados)
8. [8. Actividades principales](#8-actividades-principales)
9. [9. Decisiones y condiciones](#9-decisiones-y-condiciones)
10. [10. Excepciones](#10-excepciones)
11. [11. Requisitos funcionales relacionados](#11-requisitos-funcionales-relacionados)
12. [12. Reglas de negocio relacionadas](#12-reglas-de-negocio-relacionadas)
13. [13. Procesos relacionados](#13-procesos-relacionados)
14. [14. Trazabilidad e histórico funcional](#14-trazabilidad-e-histórico-funcional)
15. [15. Resultado consolidado del proceso](#15-resultado-consolidado-del-proceso)
16. [16. Referencias](#16-referencias)

---

## 1. Propósito

El propósito de `PRC-003` es describir el recorrido funcional mediante el que un Alumno se incorpora a un Acta determinada.

La incorporación deberá establecer la relación contextual entre:

* el Alumno;
* el Acta;
* y las condiciones concretas bajo las que dicho Alumno inicia su recorrido dentro de ella.

Esta relación deberá representarse mediante `AlumnoActa`.

`AlumnoActa` no deberá interpretarse como una simple relación técnica entre Alumno y Acta.

Constituye el contexto individual mediante el que deberá poder interpretarse posteriormente el recorrido del Alumno dentro de un Acta determinada.

`PRC-003` deberá mantener diferenciados:

* la existencia de la Persona;
* su condición de Alumno;
* la existencia y preparación previa del Acta;
* la incorporación del Alumno al Acta;
* y los hechos académicos, administrativos o económicos que puedan producirse posteriormente durante su recorrido.

La incorporación no deberá implicar por sí sola que el Alumno haya satisfecho los requisitos del Titulo ni que haya realizado ninguna actividad académica.

---

## 2. Alcance

### 2.1. Incluido en el proceso

El proceso comprende, cuando corresponda:

* identificación de la Persona;
* identificación del Alumno correspondiente a la Persona;
* identificación del Acta de destino;
* comprobación de que el Acta admite la incorporación;
* determinación de las condiciones aplicables al Alumno en el momento de su incorporación;
* creación de `AlumnoActa`;
* asociación del Alumno con el Acta;
* determinación de las Fechas funcionales relacionadas con la incorporación;
* conservación del contexto inicial del Alumno dentro del Acta;
* comprobación de coherencia de la incorporación;
* y conservación del histórico funcional necesario para interpretar posteriormente dicha incorporación.

La incorporación deberá utilizar el contexto concreto previamente determinado para el Acta mediante:

`PRC-002 — Crear y preparar un Acta`.

---

### 2.2. Fuera del proceso

No pertenece directamente a `PRC-003`:

* crear o preparar el Acta;
* modificar las condiciones generales del Titulo;
* redefinir las condiciones concretas del Acta;
* determinar definitivamente la satisfacción individual de todos los requisitos del Titulo;
* realizar una Practica;
* registrar la participación individual en una Practica;
* reconocer antecedentes académicos;
* gestionar con carácter general la acreditación de requisitos cuyo cumplimiento no condicione directamente la incorporación;
* gestionar la participación efectiva en una convocatoria de Examen;
* registrar Resultados;
* determinar la situación académica completa del `AlumnoActa`;
* gestionar un cambio de titulación;
* materializar Pagos u `ObligacionEconomica`;
* ni cerrar el Acta.

Estas responsabilidades pertenecen a otros procesos del catálogo.

---

### 2.3. Alumno y AlumnoActa

Deberán mantenerse diferenciados:

**Alumno**

Representa la condición correspondiente de una Persona dentro del dominio.

**AlumnoActa**

Representa la incorporación de un Alumno a un Acta determinada y constituye el contexto individual de su recorrido dentro de ella.

Un mismo Alumno podrá necesitar participar en distintos contextos académicos sin que estos deban confundirse entre sí.

Los hechos propios de una participación determinada deberán vincularse al `AlumnoActa` correspondiente cuando su significado dependa del Acta en la que se producen.

Se admite Persona con Alumno existente o Persona cuya condición inicial se constituye con la incorporación válida. Preparar identidad, datos y facultades no equivale a crear anticipadamente Alumno. Si falta Persona, CU-075 conserva el alta complementaria bajo Gestor autorizado y el recorrido retoma con identidad realmente conservada. No se duplica su objetivo ni se crea una cuenta de Usuario automáticamente.

La constitución inicial requiere la facultad específica de Gestor; Usuario conserva el papel de actor externo de incorporación. Persona mantiene datos comunes, Alumno sus datos académicos propios y AlumnoActa los de la participación. Identidad de acceso, Rol por defecto o coincidencia con el propio alumno no habilitan por sí solos alta personal, académica o autoservicio.

Antes de constituir o reutilizar Alumno y su participación se comprueban condiciones, Fechas, equivalencia de la participación y naturaleza del hecho. Se revalidan continuidad de identidad, facultad y datos. La condición inicial no se comunica completada sin incorporación válida; no se impone orden físico de escrituras o reversión técnica. Fallo o indeterminación conservan hechos y límites, sin eliminar Persona válidamente registrada, Alumno anterior o participaciones previas.

Alta académica previa y autoservicio autorizado son variantes diferentes cuyo alcance permanece por delimitar. No quedan habilitadas ni prohibidas universalmente por este recorrido, por modalidad a distancia o por la existencia de una cuenta. No se crean parámetros, atributos o permisos nuevos por deducción.

---

### 2.4. Incorporación y cumplimiento de requisitos

La incorporación de un Alumno a un Acta y la satisfacción de los requisitos necesarios para obtener el Titulo son conceptos diferentes.

La existencia de `AlumnoActa` no deberá significar automáticamente que:

* el Alumno cumple todos los requisitos;
* sus antecedentes han sido reconocidos;
* las prácticas exigidas han sido satisfechas;
* el Examen haya sido superado;
* exista un Resultado favorable;
* ni pueda considerarse obtenido el Titulo.

Cuando resulte necesario comprobar determinadas condiciones para permitir la incorporación, dicha comprobación deberá limitarse a decidir si la incorporación puede realizarse.

La determinación posterior y completa de la situación académica pertenecerá al proceso correspondiente.

---

### 2.5. Incorporación inicial y cambios posteriores

`PRC-003` describe la incorporación de un Alumno a un Acta.

No deberá utilizarse para representar como una nueva incorporación ordinaria un cambio posterior cuyo significado funcional sea distinto.

En particular, un cambio de titulación deberá conservar su propio significado y trazabilidad mediante:

`PRC-009 — Gestionar un cambio de titulación`.

La existencia de procesos posteriores no deberá alterar retroactivamente el significado de la incorporación original.

---

## 3. Objetivo del proceso

El objetivo de `PRC-003` es:

**incorporar un Alumno a un Acta válida y preparada, constituyendo mediante `AlumnoActa` el contexto individual necesario para desarrollar y conservar posteriormente su recorrido académico.**

El resultado deberá permitir conocer suficientemente:

* qué Alumno se incorpora;
* a qué Acta se incorpora;
* qué Titulo corresponde al contexto de dicha Acta;
* cuándo se produce la incorporación;
* bajo qué condiciones concretas se produce;
* qué contexto inicial resulta necesario conservar;
* y qué `AlumnoActa` identifica posteriormente ese recorrido individual.

La incorporación deberá proporcionar un contexto suficientemente determinado para que los procesos posteriores no tengan que reconstruir arbitrariamente las condiciones iniciales a partir de valores actuales que puedan haber cambiado.

---

## 4. Inicio

`PRC-003` podrá iniciarse cuando exista la necesidad de incorporar un Alumno a un Acta determinada.

Para iniciar el proceso deberá poder identificarse suficientemente:

* la Persona correspondiente;
* el Alumno existente de esa Persona, o la necesidad y datos suficientes para constituir su condición inicial con la incorporación válida;
* el Acta de destino;
* y el contexto necesario para comprobar si la incorporación puede realizarse.

El Acta deberá haber alcanzado previamente un estado funcional que permita incorporar Alumnos.

La existencia inicial de solicitud o propuesta no equivale a AlumnoActa ni a condición inicial completada. La Persona pendiente de alta podrá resolverse mediante el complemento responsable antes de continuar las comprobaciones, sin exigir Alumno previo universal.

---

## 5. Resultado

El resultado normal de `PRC-003` será:

**un Alumno incorporado a un Acta mediante un `AlumnoActa` suficientemente identificado y contextualizado para permitir el desarrollo posterior de su recorrido individual.**

El resultado deberá permitir relacionar de forma inequívoca:

`Alumno`

→

`AlumnoActa`

→

`Acta`

El `AlumnoActa` resultante deberá conservar o permitir interpretar suficientemente el contexto funcional correspondiente a la incorporación.

La finalización de `PRC-003` no implica todavía:

* reconocimiento de antecedentes académicos;
* satisfacción completa de los requisitos del Titulo;
* realización o superación de prácticas;
* participación en una convocatoria de Examen;
* existencia de Resultados;
* determinación de la situación académica final;
* cambio de titulación;
* Pago;
* obtención del Titulo;
* ni cierre del Acta.

La primera incorporación válida constituye, cuando corresponda, la condición de Alumno y su AlumnoActa. Sólo se comunican Incorporación realizada o Incorporación no realizada. No realizada no equivale a ausencia absoluta de efectos y no elimina identidades válidas o participaciones anteriores; los hechos y límites conservados precisan el resultado.

---

## 6. Participantes

### 6.1. Participante responsable

La incorporación deberá ser realizada por un participante con responsabilidad suficiente para incorporar un Alumno a un Acta.

La autorización efectiva deberá determinarse mediante las reglas de seguridad aplicables.

`PRC-003` no presupone por sí mismo un Rol técnico concreto cuando las fuentes funcionales no lo establezcan expresamente.

La autorización para realizar la incorporación y la validez funcional de dicha incorporación deberán mantenerse como conceptos diferentes.

---

### 6.2. Persona

`Persona` representa a la persona física identificada dentro del dominio.

La incorporación a un Acta no deberá provocar la creación de una identidad independiente cuando la Persona ya exista.

Antes de constituir el contexto académico correspondiente deberá poder determinarse suficientemente qué Persona participa en el proceso.

Los datos generales propios de la Persona deberán permanecer asociados a esta y no duplicarse innecesariamente en `AlumnoActa`.

---

### 6.3. Alumno

`Alumno` representa la condición correspondiente de una Persona dentro del ámbito académico del sistema.

La condición de Alumno deberá mantenerse diferenciada de su participación en un Acta concreta.

Un Alumno podrá participar a lo largo del tiempo en distintos contextos académicos sin que ello implique crear una Persona diferente para cada uno de ellos.

La incorporación regulada por `PRC-003` no crea por sí misma el significado general de Alumno.

Establece su participación en un Acta determinada.

---

### 6.4. Acta

El Acta constituye el contexto académico concreto al que se incorpora el Alumno.

Deberá encontrarse suficientemente preparada para admitir la incorporación conforme a las condiciones establecidas mediante:

`PRC-002 — Crear y preparar un Acta`.

`PRC-003` utiliza el contexto del Acta.

No deberá redefinir:

* su Titulo;
* sus condiciones concretas;
* su Normativa aplicable;
* su Empresa responsable;
* sus Centros participantes;
* ni los demás elementos que pertenezcan a la preparación general del Acta.

---

### 6.5. Empresa y Centro

La Empresa responsable y los Centros que participen en el Acta podrán formar parte del contexto organizativo necesario para interpretar la incorporación.

Su intervención en `PRC-003` procederá principalmente del contexto previamente determinado para el Acta.

La incorporación de un Alumno no deberá:

* modificar la Empresa responsable del Acta;
* crear por sí misma una adscripción Centro–Empresa;
* alterar la participación funcional de los Centros;
* ni redefinir las condiciones organizativas generales del Acta.

---

### 6.6. Normativa como fuente

La Normativa no constituye un participante humano.

Podrá actuar como fuente funcional cuando determine condiciones que deban comprobarse o conservarse en relación con la incorporación del Alumno.

La Normativa utilizada deberá corresponder al contexto aplicable y no deberá reconstruirse posteriormente utilizando exclusivamente disposiciones vigentes en otro momento.

---

## 7. Información y conceptos implicados

### 7.1. Persona

`Persona` constituye la identidad personal sobre la que podrán establecerse diferentes condiciones o participaciones dentro del dominio.

Los datos que describan a la Persona con independencia de un Acta concreta deberán mantenerse en el ámbito correspondiente a `Persona` o a los conceptos relacionados con ella.

No deberán trasladarse a `AlumnoActa` únicamente por resultar necesarios durante el proceso de incorporación.

Deberá evitarse especialmente utilizar `AlumnoActa` como duplicado de los datos generales de la Persona.

---

### 7.2. Alumno

`Alumno` representa la condición académica correspondiente de una Persona.

Deberán mantenerse diferenciados:

**Persona**

Identifica a la persona física.

**Alumno**

Representa su condición como Alumno dentro del dominio.

**AlumnoActa**

Representa su participación contextual en un Acta determinada.

Esta separación deberá conservarse durante todo el recorrido funcional.

---

### 7.3. Acta

`Acta` proporciona el contexto concreto al que se incorpora el Alumno.

De ella procederán, cuando corresponda:

* el Titulo;
* las condiciones concretas;
* la Normativa aplicable;
* la Empresa responsable;
* los Centros participantes;
* las condiciones organizativas;
* las previsiones académicas;
* las Fechas funcionales;
* y demás elementos previamente consolidados que resulten relevantes para la incorporación.

`PRC-003` deberá utilizar este contexto sin modificar arbitrariamente su significado.

---

### 7.4. Titulo

El Titulo asociado al Acta determina la finalidad académica general del recorrido del Alumno.

La relación del Alumno con el Titulo dentro de `PRC-003` deberá interpretarse a través del Acta a la que se incorpora.

`PRC-003` no deberá:

* crear un Titulo;
* modificar sus condiciones generales;
* establecer nuevos prerrequisitos;
* ni alterar su evolución histórica.

Cuando determinadas condiciones del Titulo deban comprobarse para permitir la incorporación, deberán utilizarse las que correspondan al contexto del Acta.

---

### 7.5. AlumnoActa

`AlumnoActa` constituye el concepto central de `PRC-003`.

Representa la participación de un Alumno en un Acta determinada.

Deberá permitir identificar inequívocamente:

* el Alumno;
* el Acta;
* y el contexto individual necesario para interpretar posteriormente su recorrido.

`AlumnoActa` no deberá reducirse conceptualmente a una relación muchos-a-muchos entre Alumno y Acta.

Constituye una entidad funcional con significado propio sobre la que podrán relacionarse posteriormente hechos pertenecientes al recorrido individual.

Entre ellos podrán encontrarse, cuando corresponda:

* cumplimiento de requisitos;
* planificación individual;
* participación en prácticas;
* reconocimiento de antecedentes;
* participación en convocatorias;
* Resultados;
* situación académica;
* cambios de titulación;
* hechos económicos;
* y demás hechos cuyo significado dependa de la participación concreta del Alumno en el Acta.

La existencia de estas capacidades posteriores no implica que deban materializarse durante `PRC-003`.

---

### 7.6. Condiciones concretas del Acta

Las condiciones concretas aplicables al Acta deberán haber sido determinadas previamente mediante `PRC-002`.

`PRC-003` podrá necesitarlas para:

* comprobar si la incorporación es admisible;
* determinar el contexto inicial del `AlumnoActa`;
* interpretar las condiciones aplicables en el momento de incorporación;
* y proporcionar contexto a procesos posteriores.

No deberán copiarse indiscriminadamente todas las condiciones del Acta dentro de `AlumnoActa`.

Solo deberá conservarse directamente en el contexto individual aquella información cuya conservación resulte funcionalmente necesaria.

El histórico del Acta y el histórico individual deberán mantenerse relacionados, pero no confundidos.

---

### 7.7. Requisitos aplicables

Las condiciones del Titulo y del Acta podrán contener requisitos que afecten al Alumno.

Deberán distinguirse al menos:

* existencia del requisito;
* aplicabilidad del requisito;
* necesidad de comprobarlo para permitir la incorporación;
* satisfacción individual del requisito;
* evidencia que acredita su cumplimiento;
* y momento en el que dicho cumplimiento resulta exigible.

`PRC-003` únicamente deberá resolver aquellos aspectos que sean necesarios para determinar si la incorporación puede realizarse y para constituir correctamente el contexto inicial del `AlumnoActa`.

La incorporación no deberá utilizarse como mecanismo genérico para marcar automáticamente como satisfechos todos los requisitos aplicables.

---

### 7.8. Prerrequisitos

Cuando la incorporación dependa de un prerrequisito establecido para el Titulo, deberá poder determinarse si dicho prerrequisito condiciona efectivamente la incorporación al Acta.

La comprobación deberá utilizar el contexto temporal y funcional aplicable.

No deberá confundirse:

* la definición general del prerrequisito;
* su aplicabilidad al Acta;
* su cumplimiento por el Alumno;
* ni la evidencia mediante la que pueda acreditarse.

Cuando el tratamiento completo del cumplimiento o reconocimiento corresponda a otro proceso, `PRC-003` deberá limitarse a obtener la decisión necesaria para permitir o impedir la incorporación.

---

### 7.9. Fecha

Los hechos temporales con significado funcional relacionados con la incorporación deberán representarse mediante `Fecha` conforme al mecanismo temporal general del dominio.

Podrán resultar relevantes, cuando corresponda:

* fecha de incorporación;
* fecha de inicio del recorrido;
* fecha de efecto;
* vigencia de una condición;
* fecha límite;
* u otros hechos temporales necesarios para interpretar la incorporación.

Las Fechas funcionales no deberán sustituirse por marcas temporales técnicas como mecanismo para reconstruir posteriormente el significado del proceso.

---

### 7.10. Contexto inicial del AlumnoActa

La incorporación deberá establecer un contexto inicial suficientemente determinado para permitir interpretar posteriormente el recorrido del Alumno.

Dicho contexto podrá depender de:

* las condiciones concretas del Acta;
* la situación del Alumno en el momento de incorporación;
* los requisitos que condicionen dicha incorporación;
* las Fechas funcionales aplicables;
* la Normativa correspondiente;
* y otros hechos que resulten necesarios.

No deberá conservarse mediante duplicación indiscriminada de información.

Deberán conservarse los hechos, valores o referencias funcionales necesarios para impedir que cambios posteriores alteren el significado de la incorporación original.

---

### 7.11. Situación académica

La existencia de `AlumnoActa` permitirá desarrollar posteriormente el recorrido individual del Alumno.

La incorporación inicial no deberá confundirse con la determinación de su situación académica.

`PRC-003` no deberá determinar como resultado propio:

* el cumplimiento completo de los requisitos;
* la satisfacción de las prácticas;
* la superación del Examen;
* los Resultados académicos;
* la obtención del Titulo;
* ni la situación académica final del `AlumnoActa`.

La determinación de la situación académica corresponderá a:

`PRC-007 — Determinar la situación académica de un AlumnoActa`.

---

### 7.12. Antecedentes y reconocimientos

Los antecedentes académicos o funcionales previos del Alumno podrán resultar relevantes para determinar determinadas condiciones.

No deberán considerarse automáticamente reconocidos por el hecho de incorporar al Alumno.

Cuando sea necesario reconocer formalmente un antecedente para satisfacer un requisito, deberá utilizarse:

`PRC-005 — Reconocer antecedentes académicos`.

`PRC-003` podrá consultar la existencia de información previa cuando resulte necesaria para decidir la incorporación, pero no deberá absorber el proceso de reconocimiento.

Antes de constituir el `AlumnoActa` de destino, una titulación previa o condición de acceso podrá comprobarse mediante evidencia interna o externa válida conforme a `RN-ALU-010`, `RN-ALU-011` y `RF-ALU-005`. Esa comprobación de acceso no constituye por sí sola un `Reconocimiento` del nuevo contexto. Conforme a `DOM-003 §6.2.2`, un `Reconocimiento` formal solo podrá consolidarse cuando exista el `AlumnoActa` al que pertenece. Si una regla concreta exigiera precisamente ese reconocimiento formal como condición anterior a la incorporación, la secuencia no podrá resolverse suponiendo un destino inexistente: deberá revisarse expresamente el modelo o la condición aplicable.

---

### 7.13. Histórico funcional

La incorporación deberá conservar suficiente información funcional para interpretar posteriormente:

* quién fue incorporado;
* a qué Acta;
* cuándo;
* bajo qué contexto;
* qué condiciones condicionaban la incorporación;
* y qué decisiones funcionales resultaron necesarias.

Los cambios posteriores en:

* Persona;
* Alumno;
* Acta;
* Titulo;
* Normativa;
* Configuracion;
* requisitos;
* o demás fuentes relacionadas

no deberán reinterpretar automáticamente el significado histórico de la incorporación.

El histórico funcional deberá mantenerse independientemente de los mecanismos técnicos de Auditoria.

---

## 8. Actividades principales

### 8.1. Identificar la Persona

Determinar inequívocamente la Persona; reutilizar identidad existente sin duplicarla por nueva participación. Si aún no está registrada, permitir iniciar su alta complementaria responsable según CU-075 y RN/RF-PER, con Gestor autorizado y contexto de origen conservado. Retomar sólo con identidad realmente conservada y revalidar actuación; alta personal válida no implica condición académica o incorporación completas. Identidad ambigua o resultado personal incierto impide completar el recorrido, sin crear otra Persona para eludirlo.

### 8.2. Identificar el Alumno correspondiente

Determinar si la Persona dispone de Alumno existente y reutilizarlo. Si no lo tiene, preparar la condición inicial y datos académicos propios pertinentes para constituirla durante la incorporación válida, conforme a RN-ALU-013/RF-ALU-007, sin exigir un alta académica independiente anterior.

Mantener Persona, Alumno y AlumnoActa diferenciados. Preparación no es todavía condición inicial creada; comprobar facultad específica de Gestor, información y admisibilidad y retomar con sujeto suficientemente determinado. No duplicar Alumno por nueva Acta ni copiar datos personales. AlumnoActa no sustituye identidad académica: en la primera incorporación ambas deben quedar constituidas e interpretables, sin imponer transacción o orden físico. Alta previa/autoservicio para otra Empresa o futuro conservan alcance pendiente, no prohibición universal o habilitación implícita.

### 8.3. Identificar el Acta de destino

Deberá determinarse inequívocamente el Acta a la que se pretende incorporar el Alumno.

El Acta deberá proporcionar el contexto académico y organizativo necesario para interpretar la incorporación.

No deberá crearse `AlumnoActa` mientras el Acta de destino permanezca indeterminada.

---

### 8.4. Comprobar que el Acta admite la incorporación

Deberá comprobarse que el estado y contexto funcional del Acta permiten incorporar al Alumno.

La comprobación deberá considerar únicamente aquellas condiciones que resulten necesarias para decidir si la incorporación puede realizarse.

Cuando el Acta no admita nuevas incorporaciones, `PRC-003` no deberá consolidar un nuevo `AlumnoActa`.

---

### 8.5. Obtener el contexto concreto del Acta

Deberá utilizarse el contexto concreto previamente determinado para el Acta mediante:

`PRC-002 — Crear y preparar un Acta`.

Cuando resulten relevantes para la incorporación deberán considerarse, entre otros:

* el Titulo;
* las condiciones concretas del Acta;
* la Normativa aplicable;
* la Empresa responsable;
* los Centros participantes;
* las Fechas funcionales;
* y demás condiciones que puedan afectar directamente a la incorporación.

`PRC-003` no deberá redefinir dicho contexto.

---

### 8.6. Determinar las condiciones que afectan a la incorporación

Deberán identificarse las condiciones concretas cuya satisfacción o comprobación sea necesaria para permitir la incorporación del Alumno.

No todos los requisitos necesarios para completar posteriormente el recorrido académico deberán considerarse necesariamente requisitos previos de incorporación.

Deberán mantenerse diferenciados:

* los requisitos que condicionan la incorporación;
* los requisitos que deberán satisfacerse posteriormente;
* y los requisitos cuyo cumplimiento ya pueda estar acreditado o reconocido.

La mera existencia de un requisito del Titulo no deberá interpretarse automáticamente como impedimento para crear `AlumnoActa`.

La Configuracion efectiva se resuelve para la Empresa conforme al contrato de DOM-003 §12: contenido específico válido cuando exista y fallback general sólo ante ausencia admisible. false y cero informados no equivalen a ausencia; un dato inválido no se sustituye silenciosamente por la general. Se distinguen disponibilidad funcional, autorización y condiciones obligatorias independientes.

Una capacidad deshabilitada excluye sus datos y comprobaciones exclusivos no aplicables; no suprime obligaciones independientes, histórico o permisos. Una condición necesaria no resuelta impide comunicar una preparación o incorporación completa. La resolución utiliza la fuente central de configuración, sin listas paralelas por pantalla ni cambios de esquema por Empresa.

---

### 8.7. Comprobar los prerrequisitos exigibles para la incorporación

Cuando exista un prerrequisito que deba satisfacerse antes de permitir la incorporación, deberá comprobarse su cumplimiento conforme al contexto aplicable.

La comprobación deberá considerar, cuando corresponda:

* el requisito aplicable;
* su vigencia;
* el momento en que debe estar satisfecho;
* la situación del Alumno;
* y la información funcional válida disponible.

No deberán aplicarse retroactivamente condiciones que no correspondieran al contexto temporal de la incorporación.

---

### 8.8. Considerar antecedentes o reconocimientos existentes

Cuando existan antecedentes, acreditaciones o reconocimientos anteriores que resulten relevantes para decidir la incorporación, podrán utilizarse como información funcional y evidencia de su propio contexto, sin atribuirles automáticamente efecto en el `AlumnoActa` todavía inexistente.

`PRC-003` no deberá crear automáticamente un reconocimiento nuevo para poder completar la incorporación.

Cuando una condición de acceso pueda acreditarse directamente, deberá resolverse con la evidencia válida exigible antes de constituir el `AlumnoActa`. Si el reconocimiento corresponde a una condición del recorrido académico posterior, una vez constituido el `AlumnoActa` de destino podrá utilizarse:

`PRC-005 — Reconocer antecedentes académicos`.

La comprobación de acceso, la utilización de una decisión histórica como evidencia y la creación de un nuevo reconocimiento deberán mantenerse diferenciadas.

---

### 8.9. Determinar las Fechas funcionales de incorporación

Deberán determinarse las Fechas con significado funcional necesarias para interpretar la incorporación.

Podrán incluir, cuando corresponda:

* fecha de incorporación;
* fecha de efecto;
* fecha de inicio del recorrido;
* fecha límite;
* o cualquier otro hecho temporal necesario.

Las Fechas deberán conservar su significado funcional y no deberán sustituirse por marcas temporales técnicas.

---

### 8.10. Comprobar la existencia de una incorporación previa

Antes de crear un nuevo `AlumnoActa` deberá comprobarse si ya existe una participación del mismo Alumno en el mismo Acta que represente el mismo contexto funcional.

No deberá generarse una duplicidad de `AlumnoActa` para representar una única incorporación.

Cuando exista una relación previa deberá determinarse su significado antes de decidir si procede:

* utilizar la existente;
* rechazar la nueva incorporación;
* o aplicar otro proceso cuando el hecho que se pretende representar tenga un significado funcional diferente.

---

### 8.11. Crear AlumnoActa

Superadas las comprobaciones previas, revalidar identidad, facultad y datos. Reutilizar Alumno existente o constituir su condición inicial con la información académica propia pertinente, junto a la nueva participación AlumnoActa que relaciona inequívocamente ese Alumno y Acta. No completar condición inicial por un intento de participación no válida ni duplicar la existente. La conservación conjunta se comprueba antes de consolidación/Resultado realizado; no expresa orden físico o rollback.

### 8.12. Establecer el contexto inicial de AlumnoActa

Deberá establecerse la información funcional necesaria para interpretar el contexto inicial del `AlumnoActa`.

Esta información deberá limitarse a aquello que corresponda realmente al recorrido individual.

No deberán copiarse indiscriminadamente en `AlumnoActa`:

* datos generales de Persona;
* condiciones generales del Titulo;
* condiciones del Acta;
* datos generales de Empresa;
* datos generales de Centro;
* ni información perteneciente a otros conceptos del dominio.

Cuando sea necesario conservar el significado histórico deberán mantenerse los hechos, valores o referencias funcionales adecuados sin convertir `AlumnoActa` en una duplicación del resto del modelo.

---

### 8.13. Comprobar la coherencia de AlumnoActa

Antes de considerar completada la incorporación deberá comprobarse que el `AlumnoActa` resultante sea coherente con el contexto funcional.

Deberá comprobarse, cuando corresponda:

* que el Alumno esté suficientemente identificado;
* que el Acta esté determinada;
* que el Acta admita la incorporación;
* que las condiciones previas obligatorias hayan sido tratadas correctamente;
* que las Fechas funcionales sean coherentes;
* que no exista una duplicidad funcional de la incorporación;
* y que el contexto inicial permita interpretar posteriormente el recorrido individual.

---

### 8.14. Consolidar la incorporación

Una vez superadas las comprobaciones deberá consolidarse la incorporación del Alumno al Acta.

A partir de este momento `AlumnoActa` constituirá el contexto individual de referencia para los procesos posteriores que dependan de la participación del Alumno en dicha Acta.

La consolidación no deberá generar automáticamente hechos académicos, económicos o administrativos que pertenezcan a procesos posteriores.

---

### 8.15. Conservar el contexto histórico de la incorporación

Deberá conservarse información funcional suficiente para interpretar posteriormente:

* qué Alumno fue incorporado;
* a qué Acta;
* cuándo se produjo o adquirió efecto la incorporación;
* qué condiciones resultaban aplicables;
* qué prerrequisitos condicionaban la incorporación cuando corresponda;
* qué información válida fue utilizada para tomar la decisión;
* y cuál era el contexto inicial del `AlumnoActa`.

Los cambios posteriores en las fuentes utilizadas no deberán modificar retroactivamente el significado de la incorporación.

La reconstrucción de dicho significado no deberá depender exclusivamente de Auditoria.

---

## 9. Decisiones y condiciones

### 9.1. ¿Está suficientemente identificada la Persona?

La incorporación solo deberá continuar cuando pueda determinarse suficientemente la Persona correspondiente.

Cuando ya exista deberá utilizarse su identidad existente y evitarse la creación de duplicidades.

---

### 9.2. ¿Está identificado el Alumno correspondiente?

Debe estar suficientemente determinado el sujeto personal y académico: Alumno existente reutilizable o condición inicial preparada para constituirse con incorporación válida. Ausencia legítima de condición previa no es identidad insuficiente. Información, identidad o facultad esenciales sin resolver impiden consolidar; no se crea otro sujeto para eludir el conflicto.

### 9.3. ¿Está determinado el Acta de destino?

No deberá consolidarse una incorporación mientras no pueda determinarse inequívocamente el Acta correspondiente.

---

### 9.4. ¿El Acta admite la incorporación?

Deberá comprobarse si el contexto funcional del Acta permite incorporar al Alumno.

Cuando el Acta no admita la incorporación, no deberá crearse un nuevo `AlumnoActa` como si la incorporación hubiera sido válida.

---

### 9.5. ¿Qué condiciones afectan realmente a la incorporación?

Deberán identificarse únicamente aquellas condiciones que deban cumplirse o comprobarse en ese momento.

No deberá exigirse anticipadamente como condición de incorporación todo requisito que únicamente deba satisfacerse durante o al finalizar el recorrido académico.

---

### 9.6. ¿Existe algún prerrequisito obligatorio?

Cuando un prerrequisito condicione la incorporación deberá determinarse si el Alumno lo satisface en el momento funcional exigido.

Si el prerrequisito no condiciona la incorporación sino una fase posterior del recorrido, no deberá utilizarse para impedir indebidamente la creación de `AlumnoActa`.

---

### 9.7. ¿Existe información previa válida?

Cuando existan antecedentes, reconocimientos, documentos u otras evidencias válidas podrán utilizarse conforme a las reglas que correspondan.

La existencia de información previa no deberá equivaler automáticamente a reconocimiento o satisfacción de un requisito cuando el dominio exija una decisión funcional adicional.

---

### 9.8. ¿Es necesario iniciar otro proceso antes de incorporar?

Cuando una condición imprescindible no pueda resolverse dentro de `PRC-003`, deberá determinarse si es necesario completar previamente otro proceso.

Esto podrá ocurrir, por ejemplo, cuando resulte imprescindible acreditar una titulación previa o completar otra comprobación especializada que sí pueda resolverse antes de existir el `AlumnoActa` de destino.

`PRC-003` no deberá absorber responsabilidades pertenecientes a otros procesos únicamente para completar la incorporación.

---

### 9.9. ¿Existe ya AlumnoActa para el mismo contexto?

Cuando ya exista un `AlumnoActa` que represente la misma participación del Alumno en el Acta, no deberá crearse otro para duplicar el mismo hecho funcional.

Deberá determinarse el significado de la relación existente antes de decidir cualquier actuación posterior.

---

### 9.10. ¿La nueva relación representa realmente una incorporación?

Antes de crear `AlumnoActa` deberá comprobarse que el hecho que se pretende representar corresponde a una incorporación.

Cuando se trate de:

* un cambio de titulación;
* un traslado;
* una rectificación;
* una continuación;
* o cualquier otro hecho con significado funcional propio,

deberá utilizarse el proceso correspondiente y conservarse su trazabilidad específica.

---

### 9.11. ¿Qué Fecha corresponde a la incorporación?

Deberá determinarse la Fecha funcional que represente correctamente la incorporación o su efecto cuando dicha distinción resulte necesaria.

No deberá inferirse el momento funcional exclusivamente a partir de `created_at`, `updated_at` u otras marcas temporales técnicas.

---

### 9.12. ¿Qué información debe conservar AlumnoActa?

Solo deberá incorporarse al contexto individual aquella información que resulte necesaria para representar o interpretar la participación concreta del Alumno en el Acta.

La necesidad de consultar información de Persona, Titulo, Acta, Empresa, Centro u otros conceptos no justificará por sí misma su duplicación dentro de `AlumnoActa`.

---

### 9.13. ¿Puede consolidarse la incorporación?

La incorporación podrá consolidarse cuando:

* el Alumno esté suficientemente determinado;
* el Acta esté identificada y admita la incorporación;
* las condiciones previas obligatorias hayan sido satisfechas o resueltas conforme a las reglas aplicables;
* no exista una duplicidad funcional;
* las Fechas necesarias sean coherentes;
* y pueda constituirse un `AlumnoActa` interpretable y trazable.

Cuando alguna condición imprescindible permanezca sin resolver, la incorporación no deberá considerarse completada.

---

### 9.14. ¿Qué implica la incorporación consolidada?

La consolidación implica que existe un `AlumnoActa` válido como contexto individual de participación.

No implica automáticamente:

* cumplimiento completo de requisitos;
* reconocimiento de antecedentes;
* satisfacción de prácticas;
* participación en Examen;
* existencia de Resultados;
* situación académica favorable;
* cumplimiento económico;
* obtención del Titulo;
* ni cierre del recorrido.

---

## 10. Excepciones

### 10.1. Persona no identificada suficientemente

Cuando no pueda determinarse suficientemente la Persona que se pretende incorporar, no deberá consolidarse la incorporación.

No deberá crearse una nueva Persona únicamente para evitar resolver una posible identidad ya existente.

---

### 10.2. Condición de Alumno no válida

Si la Persona no reúne las condiciones y facultades necesarias para reutilizar Alumno o constituir su condición inicial en esta incorporación, no se consolidará AlumnoActa. La mera ausencia de un Alumno previo no es por sí sola impedimento en el recorrido de constitución inicial admitido. Resolver hechos, datos o facultades esenciales faltantes sin autorizar autoservicio o corrección silenciosa de una condición anterior. Si hay parcialidad o indeterminación, conservar hechos/límites sin incorporación completa ficticia ni rollback supuesto.

### 10.3. Acta inexistente o indeterminada

No deberá crearse `AlumnoActa` cuando el Acta de destino:

* no exista;
* no pueda identificarse inequívocamente;
* o no proporcione un contexto funcional suficientemente determinado.

---

### 10.4. Acta no disponible para incorporación

Cuando el estado o las condiciones del Acta impidan nuevas incorporaciones, el Alumno no deberá incorporarse mediante `PRC-003`.

No deberá modificarse artificialmente el significado del Acta únicamente para permitir la incorporación.

---

### 10.5. Condición previa obligatoria no satisfecha

Cuando una condición deba estar obligatoriamente satisfecha antes de la incorporación y el Alumno no la cumpla, no deberá consolidarse `AlumnoActa`.

Deberá distinguirse esta situación de los requisitos que puedan satisfacerse durante el recorrido posterior.

---

### 10.6. Prerrequisito obligatorio no satisfecho

Cuando un prerrequisito condicione expresamente la incorporación y no pueda acreditarse su cumplimiento en el momento exigido, la incorporación no deberá completarse.

No deberá utilizarse como impedimento un prerrequisito cuyo cumplimiento solo sea exigible en un momento posterior.

---

### 10.7. Condición previa todavía no acreditada

Cuando la incorporación dependa de una condición de acceso todavía no acreditada, `PRC-003` no deberá considerarla satisfecha por la mera existencia de información declarada o de un antecedente similar.

Deberá completarse la acreditación o comprobación funcional responsable conforme a las reglas aplicables. Si el efecto pretendido exigiera específicamente un `Reconocimiento` formal anterior a la incorporación, `PRC-003` no podrá invocar `PRC-005` sin `AlumnoActa` de destino; esa exigencia requerirá una revisión expresa del modelo funcional.

Una vez resuelta válidamente la condición de acceso podrá continuarse o reiniciarse la incorporación según proceda. Un reconocimiento propio del nuevo contexto podrá efectuarse posteriormente mediante `PRC-005`.

---

### 10.8. Duplicidad de AlumnoActa

Cuando ya exista un `AlumnoActa` que represente la misma participación del Alumno en el mismo Acta, no deberá crearse otro registro para representar el mismo hecho funcional.

La relación existente deberá analizarse antes de realizar cualquier nueva actuación.

---

### 10.9. Hecho con significado distinto de una incorporación

Cuando la actuación solicitada corresponda realmente a:

* un cambio de titulación;
* un traslado;
* una continuación;
* una rectificación;
* o cualquier otro hecho con significado funcional específico,

no deberá representarse como una incorporación ordinaria únicamente mediante la creación de otro `AlumnoActa`.

Deberá utilizarse el proceso correspondiente y conservarse la trazabilidad propia del hecho realizado.

---

### 10.10. Fecha funcional incoherente

Cuando las Fechas necesarias para interpretar la incorporación resulten incompatibles con el contexto del Acta, la Normativa o las condiciones aplicables, la incorporación no deberá consolidarse hasta resolver la incoherencia.

No deberán utilizarse marcas temporales técnicas para ocultar o sustituir una Fecha funcional indeterminada.

---

### 10.11. Cambio posterior de las condiciones del Acta

Los cambios posteriores en las condiciones del Acta no deberán modificar retroactivamente el significado de una incorporación ya consolidada.

Cuando dichos cambios produzcan consecuencias funcionales sobre un `AlumnoActa` existente, deberán tratarse mediante los mecanismos o procesos que correspondan sin reescribir arbitrariamente su contexto inicial.

---

### 10.12. Cambio posterior del Titulo o de la Normativa

La evolución posterior del Titulo o de la Normativa no deberá reinterpretar automáticamente la validez ni las condiciones históricas bajo las que se produjo una incorporación.

Deberá conservarse suficiente contexto funcional para determinar qué condiciones resultaban aplicables en el momento correspondiente.

---

### 10.13. Información histórica insuficiente

No deberá considerarse correctamente consolidada una incorporación cuya interpretación futura dependa exclusivamente de valores externos actuales susceptibles de modificación.

Deberá conservarse la información funcional necesaria para reconstruir su significado histórico.

---

### 10.14. Incidencia de autorización

Cuando el participante que intenta realizar la incorporación no disponga de autorización suficiente, la operación no deberá ejecutarse.

La falta de autorización deberá mantenerse diferenciada de una incorporación funcionalmente inválida.

Una operación puede ser funcionalmente posible y, sin embargo, no estar autorizada para un participante determinado.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos funcionales directos

#### RF-ALU-001 — Mantener las participaciones y el historial académico de un Alumno

`RF-ALU-001` constituye un requisito funcional directo y nuclear de `PRC-003`.

La incorporación de un Alumno a un Acta deberá representarse mediante un `AlumnoActa` propio.

Cada `AlumnoActa` deberá representar una participación concreta del Alumno en un Acta determinada.

Las distintas participaciones de un mismo Alumno deberán conservarse de forma independiente.

Una participación posterior no deberá:

* sustituir;
* eliminar;
* ni modificar automáticamente

una participación anterior.

`PRC-003` deberá, por tanto:

* identificar el Alumno;
* identificar el Acta;
* constituir el `AlumnoActa` correspondiente;
* conservar la independencia de dicha participación;
* evitar que una nueva incorporación destruya o reinterprete participaciones anteriores;
* y proporcionar el contexto individual necesario para que los hechos posteriores puedan vincularse a la participación correcta.

La información cuyo significado dependa de una participación concreta deberá poder mantenerse dentro del contexto del `AlumnoActa` correspondiente.

**Clasificación:** requisito funcional directo.

**Intervención principal en `PRC-003`:**

* propósito;
* alcance;
* creación de `AlumnoActa`;
* comprobación de incorporación previa;
* contexto individual;
* consolidación de la incorporación;
* histórico funcional;
* y resultado consolidado.

---

#### RF-ALU-005 — Acreditar titulaciones previas y diferenciar información declarada

`RF-ALU-005` constituye un requisito funcional directo de `PRC-003` cuando una titulación previa deba acreditarse como prerrequisito para permitir la incorporación del Alumno.

Cuando una titulación previa resulte necesaria para satisfacer un `Prerrequisito` exigible en el momento de incorporación, deberá comprobarse individualmente para el Alumno correspondiente.

La acreditación podrá realizarse mediante:

* histórico válido conservado por el Sistema;
* Documento;
* u otra evidencia admitida por las reglas aplicables.

Cuando la titulación haya sido obtenida fuera del Sistema deberá utilizarse la evidencia externa exigible.

La información académica meramente declarada por el Alumno no deberá considerarse automáticamente acreditada cuando resulte necesario demostrar formalmente el cumplimiento del prerrequisito.

`PRC-003` deberá limitar esta comprobación a aquellos prerrequisitos cuyo cumplimiento sea necesario para permitir la incorporación.

No deberá anticipar mediante esta actividad la comprobación de condiciones cuya satisfacción solo resulte exigible posteriormente durante el recorrido académico.

**Clasificación:** requisito funcional directo condicionado a la existencia de un prerrequisito de incorporación.

**Intervención principal en `PRC-003`:**

* determinación de las condiciones que afectan a la incorporación;
* comprobación de prerrequisitos exigibles;
* consideración de información previa válida;
* decisiones sobre acreditación suficiente;
* excepciones por prerrequisito obligatorio no satisfecho;
* y consolidación de la incorporación.

---

#### RF-NOR-003 — Determinar el cumplimiento individual y temporal de requisitos

`RF-NOR-003` constituye un requisito funcional directo de `PRC-003`.

Cuando un requisito deba ser satisfecho individualmente por un Alumno, su cumplimiento deberá determinarse dentro del contexto del `AlumnoActa` al que resulte aplicable.

Cuando un `Prerrequisito` deba encontrarse satisfecho antes de un momento determinado del proceso, la comprobación deberá considerar:

* el requisito aplicable;
* el Alumno correspondiente;
* el contexto del `AlumnoActa`;
* el momento de cumplimiento exigido;
* la Normativa o reglas aplicables;
* y las Fechas funcionales necesarias para interpretar dicho cumplimiento.

La definición general de una condición y su cumplimiento individual deberán permanecer diferenciados.

La existencia de una condición dentro del Titulo no implica por sí misma que un Alumno concreto la haya satisfecho.

Dentro de `PRC-003`, esta comprobación deberá limitarse a los requisitos cuyo cumplimiento resulte necesario para decidir si la incorporación puede realizarse.

Los requisitos cuya satisfacción corresponda a una fase posterior del recorrido académico no deberán anticiparse indebidamente como condición de incorporación.

**Clasificación:** requisito funcional directo.

**Intervención principal en `PRC-003`:**

* determinación de las condiciones que afectan a la incorporación;
* comprobación de prerrequisitos exigibles;
* determinación del momento funcional de cumplimiento;
* decisión sobre posibilidad de incorporación;
* excepciones por condición previa o prerrequisito no satisfecho;
* y consolidación de la incorporación.

---

#### RF-NOR-002 — Conservar el contexto normativo histórico

`RF-NOR-002` constituye un requisito funcional directo de `PRC-003`.

Cuando una condición, decisión o requisito relevante para la incorporación dependa de Normativa deberá conservarse información suficiente para determinar qué contexto normativo justificaba dicha incorporación.

Los cambios posteriores de Normativa no deberán modificar automáticamente:

* la validez histórica de la incorporación;
* las condiciones que resultaban aplicables;
* las decisiones ya producidas;
* ni el significado funcional del `AlumnoActa` consolidado.

La interpretación histórica no deberá realizarse utilizando únicamente la Normativa vigente en el momento de consulta.

`PRC-003` deberá conservar los hechos, referencias o valores funcionales necesarios para determinar posteriormente bajo qué contexto normativo se produjo la incorporación.

**Clasificación:** requisito funcional directo.

**Intervención principal en `PRC-003`:**

* contexto inicial del `AlumnoActa`;
* comprobación temporal de requisitos;
* conservación del contexto histórico;
* excepciones por cambios posteriores de Normativa;
* y trazabilidad funcional.

---

#### RF-DOC-003 — Determinar la evidencia necesaria para acreditar un requisito

`RF-DOC-003` constituye un requisito funcional directo de `PRC-003` cuando la incorporación dependa de la acreditación de un requisito o prerrequisito.

Cuando resulte necesario demostrar formalmente el cumplimiento de una condición previa, deberá poder determinarse y utilizarse la evidencia válida correspondiente.

La evidencia podrá consistir, según las reglas aplicables, en:

* Documento;
* evidencia interna;
* Documento o evidencia externa;
* reconocimiento;
* antecedente válido;
* u otro mecanismo admitido.

Cuando un hecho válido ya se encuentre conservado dentro del Sistema no deberá exigirse artificialmente documentación externa adicional salvo que una regla aplicable lo requiera expresamente.

Cuando el antecedente proceda de fuera del Sistema deberá poder exigirse la evidencia externa correspondiente.

La información meramente declarada por el Alumno no deberá considerarse automáticamente acreditada cuando resulte necesaria una evidencia formal.

`PRC-003` utilizará esta capacidad únicamente respecto de aquellas condiciones cuyo cumplimiento sea necesario para permitir la incorporación.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-DOC-004 — Validar la vigencia de una acreditación documental

`RF-DOC-004` constituye un requisito funcional directo de `PRC-003` cuando la incorporación dependa de una acreditación cuya validez esté limitada temporalmente.

Cuando un Documento, certificado, reconocimiento u otra acreditación deba encontrarse vigente en el momento de incorporación, deberá comprobarse su vigencia conforme a la Fecha funcional exigible.

La existencia histórica de una acreditación no deberá implicar automáticamente que continúe siendo válida.

La comprobación deberá considerar:

* la acreditación correspondiente;
* su periodo de vigencia;
* la Fecha funcional en la que deba resultar válida;
* y las reglas o Normativa aplicables.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-DOC-006 — Conservar la evidencia utilizada para justificar un cumplimiento histórico

`RF-DOC-006` constituye un requisito funcional directo de `PRC-003` cuando una evidencia haya sido utilizada para considerar satisfecho un requisito necesario para la incorporación.

Deberá poder determinarse posteriormente qué:

* Documento;
* antecedente;
* reconocimiento;
* evidencia interna;
* evidencia externa;
* u otro elemento válido

justificó originalmente el cumplimiento considerado durante la incorporación.

La sustitución, actualización o pérdida de vigencia posterior de una evidencia no deberá impedir conocer cuál justificó la decisión original.

La conservación de esta información deberá responder a una necesidad funcional de trazabilidad y no a una duplicación indiscriminada de documentos dentro de `AlumnoActa`.

**Clasificación:** requisito funcional directo condicionado.

---

#### RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` constituye un requisito funcional directo de `PRC-003`.

Los hechos temporales necesarios para interpretar la incorporación deberán representarse mediante `Fecha` conforme al mecanismo temporal general del dominio.

Podrán incluir, cuando corresponda:

* Fecha de incorporación;
* Fecha de efecto;
* Fecha de inicio;
* Fecha límite;
* momento de cumplimiento de un prerrequisito;
* vigencia de una condición;
* vigencia de una acreditación;
* u otro hecho temporal relevante.

Cada Fecha deberá conservar:

* su relación con el concepto correspondiente;
* el `Tipo` que determine su significado;
* y la precisión temporal necesaria.

Las marcas temporales técnicas de creación o modificación no deberán sustituir las Fechas funcionales.

**Clasificación:** requisito funcional directo.

---

#### RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` constituye un requisito funcional directo y nuclear de `PRC-003`.

La incorporación deberá conservar suficiente información funcional para interpretar correctamente su significado aunque posteriormente cambien:

* las condiciones del Acta;
* el Titulo;
* la Normativa;
* requisitos o prerrequisitos;
* relaciones del dominio;
* Configuracion;
* u otras fuentes funcionales relacionadas.

Los cambios posteriores no deberán modificar automáticamente el significado de un `AlumnoActa` ya constituido.

La reconstrucción histórica de la incorporación no deberá depender exclusivamente de registros de `Auditoria`.

`Auditoria` podrá aportar información sobre actuaciones realizadas, pero no deberá sustituir los datos funcionales necesarios para explicar:

* qué Alumno fue incorporado;
* a qué Acta;
* cuándo;
* bajo qué condiciones;
* y qué fundamento funcional permitió la incorporación.

**Clasificación:** requisito funcional directo.

---

#### RF-AUD-004 — Conservar evidencia suficiente del cumplimiento de requisitos

`RF-AUD-004` constituye un requisito funcional directo de `PRC-003` cuando el cumplimiento de un requisito haya sido relevante para justificar la incorporación.

Cuando una condición previa se considere satisfecha deberá poder determinarse cómo y mediante qué evidencia se justificó dicha decisión.

La evidencia podrá corresponder, según el caso, a:

* Resultado;
* Documento;
* evidencia interna;
* reconocimiento;
* antecedente válido;
* titulación previa;
* u otro mecanismo admitido.

La existencia de un registro de `Auditoria` que indique que una comprobación fue realizada no deberá utilizarse por sí sola como prueba del cumplimiento.

Deberá conservarse la información funcional o documental necesaria para justificar la decisión.

**Clasificación:** requisito funcional directo condicionado.

#### RF-ALU-007 — Constituir o reutilizar Alumno al incorporar a un Acta

Complementa la participación mediante RF-ALU-001: permite constituir o reutilizar Alumno durante la incorporación válida. No incorpora un alta académica autónoma universal.

---

### 11.2. Requisitos funcionales contextuales

#### RF-ALU-002 — Gestionar un traslado entre Actas conservando su trazabilidad

`RF-ALU-002` constituye un requisito funcional contextual para `PRC-003`.

Un traslado entre Actas no deberá tratarse como una incorporación ordinaria.

Cuando un Alumno sea trasladado desde un Acta de origen a un Acta de destino deberán conservarse:

* el `AlumnoActa` de origen;
* el `AlumnoActa` de destino;
* y la relación histórica entre ambos mediante `AlumnoActaTraslado`.

Ambos `AlumnoActa` deberán corresponder al mismo Alumno.

La creación del `AlumnoActa` de destino como consecuencia de un traslado deberá respetar las reglas estructurales y de coherencia aplicables a cualquier participación de un Alumno en un Acta.

Sin embargo, `PRC-003` no deberá:

* ejecutar el traslado;
* modificar el `AlumnoActa` de origen para convertirlo en la participación de destino;
* crear por sí mismo `AlumnoActaTraslado`;
* ni absorber el significado funcional propio del traslado.

Cuando la solicitud de incorporación corresponda realmente a un traslado deberá utilizarse el proceso específico que gestione dicho hecho.

**Clasificación:** requisito funcional contextual.

**Relación con `PRC-003`:**

* delimita la incorporación ordinaria frente al traslado;
* confirma que un `AlumnoActa` pertenece a una participación concreta;
* impide reutilizar una participación anterior cambiando simplemente su Acta;
* y exige conservar la independencia histórica entre participaciones.

---

#### RF-ALU-003 — Gestionar un cambio de titulación

`RF-ALU-003` constituye un requisito funcional contextual para `PRC-003`.

Un cambio de titulación no deberá tratarse como una incorporación ordinaria cuando el hecho funcional que se pretende representar sea precisamente el paso de un Alumno a una titulación diferente.

El cambio de titulación deberá considerar las condiciones aplicables al nuevo Titulo, entre ellas:

* acceso;
* prerrequisitos;
* obtención;
* y demás requisitos que correspondan al nuevo contexto.

Los requisitos satisfechos en la titulación anterior no deberán considerarse automáticamente satisfechos para la nueva.

`PRC-003` podrá compartir con dicho proceso determinadas comprobaciones necesarias para constituir correctamente una participación, pero no deberá:

* decidir el cambio de titulación;
* trasladar automáticamente requisitos satisfechos;
* reconocer automáticamente antecedentes;
* ni sustituir el proceso específico de cambio de titulación.

Cuando la actuación solicitada corresponda realmente a un cambio de titulación deberá utilizarse:

`PRC-009 — Gestionar un cambio de titulación`.

**Clasificación:** requisito funcional contextual.

**Relación con `PRC-003`:**

* delimita la incorporación ordinaria frente al cambio de titulación;
* confirma que el nuevo contexto debe evaluarse conforme a sus propias condiciones;
* evita heredar automáticamente el cumplimiento de requisitos anteriores;
* y mantiene separadas la constitución de un `AlumnoActa` y la decisión funcional que origina un cambio de titulación.

---

#### RF-ALU-004 — Reconocer antecedentes válidos conservando su procedencia

`RF-ALU-004` constituye un requisito funcional contextual para `PRC-003`.

Un antecedente previamente satisfecho solo podrá utilizarse para cumplir una condición posterior cuando:

* continúe siendo válido;
* resulte aplicable al nuevo contexto;
* y haya sido reconocido expresamente cuando dicho reconocimiento sea necesario.

`PRC-003` podrá considerar un reconocimiento anterior como información o evidencia del contexto en que fue emitido, comprobando separadamente qué condición de acceso puede acreditarse ahora. No le atribuirá automáticamente efectos de reconocimiento en un `AlumnoActa` nuevo.

Sin embargo, `PRC-003` no deberá:

* reconocer automáticamente un antecedente;
* presumir un reconocimiento por coincidencia de denominación, categoría o Tipo;
* crear implícitamente un reconocimiento para permitir la incorporación;
* ni sustituir el proceso específico de reconocimiento.

Cuando resulte necesario realizar un reconocimiento en el contexto de destino, una vez constituido el `AlumnoActa` correspondiente deberá utilizarse:

`PRC-005 — Reconocer antecedentes académicos`.

La procedencia y trazabilidad de un reconocimiento utilizado deberán conservarse conforme a las reglas aplicables.

**Clasificación:** requisito funcional contextual.

**Relación con `PRC-003`:**

* permite considerar reconocimientos históricos válidos como información o evidencia sin extender automáticamente sus efectos;
* condiciona la interpretación de antecedentes durante la incorporación;
* impide presumir reconocimientos inexistentes;
* y delimita la frontera con `PRC-005`.

---

#### RF-TIT-001 — Definir las condiciones generales de obtención de un Titulo

`RF-TIT-001` constituye un requisito funcional contextual para `PRC-003`.

Las condiciones generales de obtención pertenecen al Titulo y deberán haber sido definidas mediante el proceso correspondiente.

`PRC-003` podrá utilizar dichas condiciones únicamente en la medida en que resulten necesarias para interpretar las condiciones concretas del Acta y determinar si alguna afecta directamente a la incorporación.

No deberá:

* definir nuevas condiciones generales;
* modificar las existentes;
* ni trasladar indiscriminadamente todas las condiciones del Titulo al `AlumnoActa`.

**Clasificación:** requisito funcional contextual.

---

#### RF-TIT-002 — Definir prerrequisitos para la obtención de un Titulo

`RF-TIT-002` constituye un requisito funcional contextual para `PRC-003`.

La definición de un `Prerrequisito` pertenece al Titulo.

`PRC-003` deberá utilizar los prerrequisitos ya definidos cuando alguno de ellos deba encontrarse satisfecho para permitir la incorporación.

Deberán mantenerse diferenciadas:

* la definición general del prerrequisito;
* su aplicabilidad al contexto del Acta;
* su cumplimiento por el Alumno;
* y la evidencia mediante la que dicho cumplimiento pueda acreditarse.

`PRC-003` no deberá crear ni modificar prerrequisitos.

**Clasificación:** requisito funcional contextual.

---

#### RF-TIT-003 — Mantener la evolución de las condiciones de un Titulo

`RF-TIT-003` constituye un requisito funcional contextual para `PRC-003`.

Las condiciones generales del Titulo podrán evolucionar con el tiempo.

Dicha evolución no deberá modificar automáticamente el significado de una incorporación realizada bajo condiciones anteriores.

`PRC-003` deberá utilizar el contexto histórico aplicable a la incorporación y no reconstruirlo exclusivamente a partir de las condiciones actuales del Titulo.

**Clasificación:** requisito funcional contextual.

---

#### RF-NOR-001 — Determinar la Normativa aplicable

`RF-NOR-001` constituye un requisito funcional contextual para `PRC-003`.

La Normativa aplicable al Acta deberá haber sido determinada previamente dentro de su contexto.

`PRC-003` utilizará dicha Normativa cuando resulte necesario interpretar:

* un requisito;
* un prerrequisito;
* su vigencia;
* su ámbito;
* o el momento en que deba encontrarse satisfecho.

No deberá reconstruir independientemente el marco normativo general del Acta.

**Clasificación:** requisito funcional contextual.

---

#### RF-NOR-004 — Respetar los límites normativos de adaptación

`RF-NOR-004` constituye un requisito funcional contextual para `PRC-003`.

Las condiciones concretas del Acta deberán haber sido establecidas respetando los límites normativos de adaptación.

`PRC-003` deberá consumir dichas condiciones sin:

* reducir requisitos mínimos;
* convertir obligaciones en opcionales;
* eliminar condiciones obligatorias;
* ni reinterpretar mecanismos de adaptación para permitir una incorporación que funcionalmente no resulte válida.

`PRC-003` no modifica ni adapta las condiciones del Acta.

**Clasificación:** requisito funcional contextual.

---

#### RF-DOC-002 — Relacionar y validar un Documento en su contexto funcional

`RF-DOC-002` constituye un requisito funcional contextual para `PRC-003`.

Cuando un Documento sea utilizado durante la incorporación deberá encontrarse relacionado con el Alumno, `AlumnoActa`, requisito u otro contexto funcional que permita interpretar su finalidad cuando dicha relación resulte necesaria.

La mera existencia de un Documento no deberá implicar automáticamente:

* aceptación;
* vigencia;
* reconocimiento;
* ni satisfacción de un requisito.

`PRC-003` utilizará la validez documental cuando resulte necesaria para decidir la incorporación, pero no constituye el proceso general de gestión documental.

**Clasificación:** requisito funcional contextual.

---

#### RF-CAL-003 — Mantener Fechas y planificación individuales de un AlumnoActa

`RF-CAL-003` constituye un requisito funcional contextual para `PRC-003`.

Un `AlumnoActa` podrá disponer posteriormente de Fechas o planificación individual que difieran de las condiciones generales del Acta cuando dicha variación esté permitida.

La constitución del `AlumnoActa` mediante `PRC-003` proporciona el contexto individual sobre el que podrán aplicarse posteriormente dichas variaciones.

Sin embargo, `PRC-003` no deberá asumir la planificación individual posterior ni crear automáticamente `EventoCalendario`.

**Clasificación:** requisito funcional contextual.

---

#### RF-ACT-001 — Asociar cada Acta a un Titulo

`RF-ACT-001` constituye un requisito funcional contextual para `PRC-003`.

Toda Acta deberá encontrarse asociada a exactamente un Titulo determinado.

La incorporación de un Alumno deberá realizarse dentro del contexto del Titulo correspondiente al Acta de destino.

`PRC-003` deberá utilizar esta asociación para interpretar:

* las condiciones aplicables;
* los requisitos;
* los prerrequisitos;
* la Normativa;
* y demás elementos que dependan del Titulo.

Sin embargo, `PRC-003` no deberá:

* asociar el Acta a un Titulo;
* modificar dicha asociación;
* ni redefinir el significado académico del Acta.

La relación entre Acta y Titulo deberá haber sido determinada previamente mediante los procesos correspondientes.

**Clasificación:** requisito funcional contextual.

---

#### RF-ACT-002 — Determinar y conservar las condiciones concretas de un Acta

`RF-ACT-002` constituye un requisito funcional contextual para `PRC-003`.

Las condiciones concretas aplicables al Acta deberán haber sido determinadas y conservadas previamente.

`PRC-003` deberá utilizar dichas condiciones para determinar, cuando corresponda:

* si el Acta admite la incorporación;
* qué requisitos afectan realmente a la incorporación;
* qué prerrequisitos deben estar satisfechos;
* qué Fechas resultan relevantes;
* y qué contexto deberá conservarse para interpretar posteriormente el `AlumnoActa`.

`PRC-003` no deberá:

* redefinir las condiciones concretas del Acta;
* modificar su Normativa;
* alterar su Configuracion;
* sustituir decisiones organizativas;
* ni adaptar el Acta para hacer posible una incorporación que no resulte válida conforme a las condiciones aplicables.

Las condiciones del Acta constituyen una fuente funcional del proceso, no un resultado generado por `PRC-003`.

**Clasificación:** requisito funcional contextual.

---

#### RF-SEG-001 — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol

`RF-SEG-001` constituye un requisito funcional transversal y contextual para `PRC-003`.

Cuando la incorporación sea una operación protegida deberá comprobarse que el Usuario que intenta ejecutarla dispone de autorización efectiva conforme a los Roles y Permisos válidamente aplicables.

La existencia de un Usuario no deberá implicar por sí sola autorización para incorporar un Alumno.

Deberán mantenerse diferenciadas:

* la autorización para ejecutar la operación;
* y la validez funcional de la incorporación.

Una incorporación podrá ser funcionalmente válida y, sin embargo, no estar autorizada para un Usuario determinado.

Del mismo modo, disponer de autorización no deberá permitir consolidar una incorporación que incumpla las condiciones funcionales aplicables.

`PRC-003` no deberá:

* crear `UsuarioRol`;
* modificar `UsuarioRol`;
* asignar `PermisoRol`;
* ni gestionar la estructura de seguridad.

**Clasificación:** requisito funcional transversal y contextual.

---

### 11.3. Requisitos funcionales fuera de la trazabilidad directa

No deberán incorporarse a la trazabilidad directa de `PRC-003` requisitos cuyo resultado pertenezca a procesos posteriores o a capacidades transversales que no formen parte de la incorporación.

Quedan fuera de la trazabilidad directa, entre otros, los requisitos cuyo objeto principal sea:

* realización o satisfacción de prácticas;
* evaluación académica;
* generación o conservación de Resultados posteriores;
* participación en convocatorias de Examen;
* gestión de las condiciones de una convocatoria;
* determinación de la situación académica final;
* reconocimiento de antecedentes todavía no reconocidos;
* traslado entre Actas;
* cambio de titulación;
* planificación individual posterior;
* gestión de recursos;
* Desplazamientos;
* generación de obligaciones económicas;
* Pago;
* contabilidad;
* Notificaciones posteriores;
* cierre del Acta;
* mantenimiento de Configuracion;
* mantenimiento de Empresa o Centro;
* y gestión de asignaciones de seguridad.

La existencia de `AlumnoActa` como contexto utilizado posteriormente por alguno de estos requisitos no convierte dicho requisito en responsabilidad directa de `PRC-003`.

`PRC-003` deberá constituir un `AlumnoActa` suficientemente válido, identificado, contextualizado y trazable para que dichos procesos puedan utilizarlo posteriormente sin reconstruir arbitrariamente el significado de la incorporación.

---

### 11.4. Síntesis de trazabilidad funcional directa

La síntesis siguiente identifica el soporte directo utilizado por el proceso; no acredita una revisión exhaustiva de todas las correspondencias vigentes:

| Requisito    | Función dentro de `PRC-003`                                                                       |
|--------------|---------------------------------------------------------------------------------------------------|
| `RF-ALU-007` | Constituir o reutilizar Alumno con la incorporación válida, sin exigir alta académica anterior universal |
| `RF-ALU-001` | Constituir y conservar la participación individual mediante `AlumnoActa`                          |
| `RF-ALU-005` | Acreditar una titulación previa cuando constituya un prerrequisito exigible para la incorporación |
| `RF-NOR-002` | Conservar el contexto normativo histórico aplicable a la incorporación                            |
| `RF-NOR-003` | Determinar el cumplimiento individual y temporal de requisitos exigibles                          |
| `RF-DOC-003` | Determinar la evidencia necesaria cuando deba acreditarse un requisito                            |
| `RF-DOC-004` | Comprobar la vigencia de una acreditación cuando resulte exigible                                 |
| `RF-DOC-006` | Conservar la evidencia que justificó históricamente un cumplimiento                               |
| `RF-CAL-001` | Representar mediante Fecha los hechos temporales funcionales de la incorporación                  |
| `RF-AUD-001` | Conservar el significado histórico de la incorporación independientemente de Auditoria            |
| `RF-AUD-004` | Conservar evidencia suficiente del cumplimiento utilizado para justificar la incorporación        |

No todos los requisitos directos intervienen necesariamente en todas las incorporaciones.

Deberán distinguirse:

**Requisitos directos estructurales**

Intervienen en el significado general de la incorporación y del `AlumnoActa`.

* `RF-ALU-001`;
* `RF-NOR-002`;
* `RF-NOR-003`;
* `RF-CAL-001`;
* `RF-AUD-001`.

**Requisitos directos condicionados**

Intervienen cuando la incorporación depende de una acreditación, prerrequisito o evidencia concreta.

* `RF-ALU-005`;
* `RF-DOC-003`;
* `RF-DOC-004`;
* `RF-DOC-006`;
* `RF-AUD-004`.

La ausencia de una necesidad concreta de acreditación en una incorporación determinada no elimina la relación de estos requisitos con `PRC-003`.

Indica únicamente que su aplicación depende de las condiciones funcionales del caso.

---

### 11.5. Criterio de frontera funcional

La trazabilidad de `PRC-003` deberá interpretarse conforme al siguiente principio:

**PRC-003 constituye la participación del Alumno en el Acta y comprueba únicamente aquello que deba estar resuelto para que dicha incorporación sea funcionalmente válida.**

No deberá anticipar hechos cuyo significado corresponda al recorrido posterior del `AlumnoActa`.

Por tanto:

* una Practica posterior no forma parte de la incorporación;
* un Resultado posterior no forma parte de la incorporación;
* una convocatoria de Examen posterior no forma parte de la incorporación;
* una situación académica final no forma parte de la incorporación;
* una consecuencia económica posterior no forma parte de la incorporación;
* y una planificación posterior no forma parte de la incorporación.

Sin embargo, cuando una titulación previa, Documento, Fecha o cualquier otra evidencia deba encontrarse válidamente resuelta **antes de permitir la incorporación**, su comprobación sí forma parte de `PRC-003` en la medida estrictamente necesaria para decidir dicha incorporación. Un reconocimiento anterior podrá constituir evidencia histórica, pero no equivale por sí solo a un nuevo `Reconocimiento` asociado al `AlumnoActa` de destino.

Esta frontera deberá mantenerse durante el diseño posterior de casos de uso, servicios, operaciones e implementación.

RF-CFG-004 y RF-CFG-009 proporcionan el soporte contextual de disponibilidad y aplicabilidad descrito en §8.6. No convierten este proceso en mantenimiento de Configuracion.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas de negocio directas

#### RN-ALU-001 — Participación mediante AlumnoActa

`RN-ALU-001` constituye una regla de negocio directa y nuclear de `PRC-003`.

La participación de un Alumno en un Acta deberá quedar representada mediante un `AlumnoActa` propio.

`PRC-003` deberá constituir dicho `AlumnoActa` como resultado funcional de la incorporación.

No deberá representarse la participación únicamente:

* mediante una relación técnica entre identificadores;
* mediante datos almacenados exclusivamente en Alumno;
* ni mediante información general del Acta.

**Clasificación:** regla de negocio directa.

---

#### RN-ALU-002 — Independencia de las participaciones

`RN-ALU-002` constituye una regla de negocio directa y nuclear de `PRC-003`.

Las diferentes participaciones de un mismo Alumno en distintas Actas deberán conservarse de forma independiente.

Una incorporación posterior no deberá:

* sustituir;
* eliminar;
* ni modificar automáticamente

una participación anterior.

Cada `AlumnoActa` deberá conservar su propio significado funcional e histórico.

**Clasificación:** regla de negocio directa.

---

#### RN-ALU-003 — Conservación del historial académico

`RN-ALU-003` constituye una regla de negocio directa de `PRC-003`.

La evolución académica de un Alumno deberá poder reconstruirse a partir de sus participaciones mediante `AlumnoActa` y de los hechos académicos posteriormente relacionados con ellas.

La incorporación deberá, por tanto, constituir un contexto individual suficientemente identificado y trazable para que los procesos posteriores puedan añadir sus hechos sin reescribir las participaciones anteriores.

**Clasificación:** regla de negocio directa.

---

#### RN-ALU-010 — Acreditación de titulación previa

`RN-ALU-010` constituye una regla de negocio directa condicionada de `PRC-003`.

Cuando una titulación previa sea necesaria para satisfacer un `Prerrequisito` exigible antes de permitir la incorporación, deberá comprobarse individualmente para el Alumno correspondiente.

La acreditación podrá realizarse mediante:

* historial académico válido conservado por el Sistema;
* Documento;
* u otra evidencia externa válida exigible.

Cuando la titulación haya sido obtenida fuera del Sistema deberá utilizarse la evidencia externa requerida.

`PRC-003` no deberá aplicar esta comprobación a titulaciones previas que no condicionen realmente la incorporación.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-ALU-011 — Información académica declarada no equivale a acreditación

`RN-ALU-011` constituye una regla de negocio directa condicionada de `PRC-003`.

La información académica declarada por un Alumno no deberá considerarse automáticamente acreditada cuando resulte necesario demostrar formalmente el cumplimiento de un requisito o prerrequisito.

Cuando la incorporación dependa de una condición que exija acreditación formal deberá utilizarse la evidencia válida correspondiente.

La información declarada podrá formar parte del historial académico conocido, pero no deberá sustituir por sí sola la acreditación cuando esta resulte obligatoria.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-NOR-003 — Conservación de la referencia normativa

`RN-NOR-003` constituye una regla de negocio directa de `PRC-003`.

Cuando una condición relevante para la incorporación dependa de Normativa deberá conservarse la referencia necesaria para determinar qué Normativa justificaba dicha condición.

La incorporación deberá poder interpretarse posteriormente conforme al contexto normativo que resultaba aplicable cuando se produjo.

No deberá depender exclusivamente de la Normativa vigente en el momento posterior de consulta.

**Clasificación:** regla de negocio directa.

---

#### RN-NOR-004 — No retroactividad automática de cambios normativos

`RN-NOR-004` constituye una regla de negocio directa de `PRC-003`.

La modificación posterior de una disposición normativa no deberá alterar automáticamente:

* la validez histórica de una incorporación;
* las condiciones aplicables en aquel momento;
* el cumplimiento de los prerrequisitos comprobados;
* ni el significado funcional del `AlumnoActa` constituido.

Los hechos históricos deberán interpretarse conforme al contexto normativo que les correspondía.

**Clasificación:** regla de negocio directa.

---

#### RN-NOR-005 — Cumplimiento individual de requisitos

`RN-NOR-005` constituye una regla de negocio directa y nuclear de `PRC-003`.

Cuando un requisito deba ser satisfecho individualmente por un Alumno, su cumplimiento deberá determinarse en el contexto del `AlumnoActa` al que resulte aplicable.

Dentro de `PRC-003`, esta comprobación deberá limitarse a aquellos requisitos cuyo cumplimiento sea necesario para permitir la incorporación.

La existencia general de un requisito no deberá implicar automáticamente que el Alumno lo haya satisfecho.

Tampoco deberá utilizarse como impedimento de incorporación un requisito cuyo cumplimiento solo resulte exigible posteriormente.

**Clasificación:** regla de negocio directa.

---

#### RN-NOR-008 — Cumplimiento temporal de prerrequisitos

`RN-NOR-008` constituye una regla de negocio directa de `PRC-003`.

Cuando un `Prerrequisito` deba encontrarse satisfecho antes de un momento determinado, deberá comprobarse su cumplimiento conforme al momento exigido por:

* la Normativa;
* las condiciones del Titulo;
* las reglas aplicables;
* o el contexto concreto correspondiente.

La comprobación deberá considerar las Fechas funcionales necesarias.

Un cumplimiento producido después del momento exigido no deberá utilizarse retroactivamente para considerar válida una incorporación que requería dicho cumplimiento previamente.

**Clasificación:** regla de negocio directa.

---

#### RN-DOC-001 — Conservación de Documento necesario

`RN-DOC-001` constituye una regla de negocio directa condicionada de `PRC-003`.

Cuando un Documento resulte necesario para:

* acreditar un requisito;
* justificar una decisión de incorporación;
* o reconstruir posteriormente el fundamento de dicha decisión,

deberá conservarse conforme a las modalidades admitidas por el dominio.

La conservación podrá realizarse mediante:

* fichero digital;
* copia escaneada;
* imagen;
* referencia a archivo físico;
* referencia externa;
* u otra modalidad admitida.

No toda incorporación deberá requerir necesariamente Documento.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-002 — Documento asociado a su contexto

`RN-DOC-002` constituye una regla de negocio directa condicionada de `PRC-003`.

Cuando un Documento sea utilizado para decidir una incorporación deberá poder relacionarse con el contexto funcional al que corresponda.

Dicha relación podrá resultar necesaria respecto de:

* Alumno;
* `AlumnoActa`;
* requisito;
* prerrequisito;
* acreditación;
* u otro concepto que permita interpretar su finalidad.

La mera existencia del Documento no deberá implicar automáticamente:

* aceptación;
* vigencia;
* reconocimiento;
* ni satisfacción de un requisito.

La validez deberá determinarse conforme al contexto y a las reglas aplicables.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-003 — Acreditación documental de requisito

`RN-DOC-003` constituye una regla de negocio directa condicionada de `PRC-003`.

Cuando el cumplimiento de un requisito o prerrequisito exigible para la incorporación requiera evidencia documental, no deberá considerarse satisfecho únicamente por la existencia de información declarada.

Deberá disponerse:

* del Documento exigible;
* o de otra evidencia válida admitida por las reglas aplicables.

La comprobación deberá limitarse a las condiciones que realmente deban encontrarse satisfechas antes de la incorporación.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-004 — Titulación previa externa

`RN-DOC-004` constituye una regla de negocio directa condicionada de `PRC-003`.

Cuando una titulación previa obtenida fuera del Sistema deba utilizarse para satisfacer un `Prerrequisito` exigible para la incorporación, deberá utilizarse:

* el Documento correspondiente;
* o cualquier otra evidencia externa válida exigible.

La mera declaración del Alumno no deberá sustituir dicha evidencia cuando resulte necesaria acreditación formal.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-005 — Acreditación del requisito médico

`RN-DOC-005` constituye una regla de negocio directa condicionada de `PRC-003` cuando un requisito médico deba encontrarse satisfecho antes de permitir la incorporación.

En tal caso deberá poder comprobarse y, cuando corresponda, acreditarse mediante:

* reconocimiento;
* certificado;
* Documento;
* u otra evidencia válida.

Cuando el requisito médico no condicione la incorporación y solo resulte exigible en una fase posterior, `PRC-003` no deberá anticipar indebidamente su comprobación.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-006 — Vigencia documental

`RN-DOC-006` constituye una regla de negocio directa condicionada de `PRC-003`.

Cuando la validez de un Documento o acreditación utilizado para permitir la incorporación esté limitada temporalmente, deberá comprobarse su vigencia en el momento en que resulte exigible.

La existencia histórica del Documento no deberá implicar automáticamente que continúe siendo válido.

La comprobación deberá utilizar la Fecha funcional correspondiente y no una marca temporal técnica.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-DOC-008 — Conservación de la evidencia utilizada

`RN-DOC-008` constituye una regla de negocio directa condicionada de `PRC-003`.

Cuando un Documento o antecedente haya sido utilizado para considerar satisfecho un requisito necesario para la incorporación, deberá poder determinarse posteriormente qué evidencia justificó dicho cumplimiento.

La sustitución posterior de la evidencia no deberá impedir reconstruir cuál fue utilizada originalmente.

Esta conservación deberá mantenerse cuando resulte necesaria para interpretar históricamente la decisión de incorporación.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-CAL-001 — Conservación de Fechas funcionales

`RN-CAL-001` constituye una regla de negocio directa de `PRC-003`.

Las Fechas que tengan significado funcional para la incorporación deberán conservarse cuando sean necesarias para interpretar correctamente:

* el hecho de incorporación;
* una condición aplicable;
* el cumplimiento de un requisito;
* la vigencia de una acreditación;
* o cualquier otro hecho temporal relevante.

Podrán incluir, cuando corresponda:

* Fecha de incorporación;
* Fecha de efecto;
* Fecha de inicio;
* Fecha límite;
* Fecha de cumplimiento de un prerrequisito;
* y demás Fechas necesarias para interpretar el contexto individual.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica

`RN-CAL-002` constituye una regla de negocio directa de `PRC-003`.

Una marca temporal técnica de:

* creación;
* modificación;
* eliminación lógica;
* o cualquier otra operación técnica

no deberá utilizarse como sustituto de una Fecha funcional cuando ambas representen hechos diferentes.

La Fecha de incorporación o cualquier otra Fecha con significado para el dominio deberá conservarse expresamente mediante el mecanismo temporal correspondiente.

Las marcas temporales técnicas deberán permanecer diferenciadas de los hechos temporales funcionales.

**Clasificación:** regla de negocio directa.

---

#### RN-CAL-004 — Fechas individuales

`RN-CAL-004` constituye una regla de negocio directa condicionada de `PRC-003`.

Cuando una Fecha funcional aplicable al `AlumnoActa` en el momento de incorporación difiera de la Fecha general correspondiente del Acta, deberá poder conservarse la Fecha individual sin modificar la Fecha general aplicable a los demás participantes.

La existencia de una Fecha individual deberá responder a una diferencia funcional válida y no a una duplicación innecesaria de la Fecha general.

`PRC-003` deberá conservar dicha Fecha cuando resulte necesaria para interpretar correctamente el contexto inicial del `AlumnoActa`.

**Clasificación:** regla de negocio directa condicionada.

---

#### RN-AUD-001 — Conservación del histórico funcional

`RN-AUD-001` constituye una regla de negocio directa y nuclear de `PRC-003`.

La información necesaria para interpretar correctamente una incorporación deberá conservarse aunque posteriormente cambien:

* las condiciones del Acta;
* las relaciones del dominio;
* la Normativa;
* las reglas generales;
* la Configuracion;
* los valores procedentes de ella;
* u otros elementos relacionados.

Los cambios posteriores no deberán modificar automáticamente el significado funcional de una incorporación ya producida.

El `AlumnoActa` deberá conservar un contexto suficientemente trazable para que su incorporación pueda interpretarse conforme a las condiciones que realmente resultaban aplicables.

**Clasificación:** regla de negocio directa.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

`RN-AUD-002` constituye una regla de negocio directa y nuclear de `PRC-003`.

La información funcional necesaria para reconstruir el significado de una incorporación no deberá depender exclusivamente de registros de `Auditoria`.

`Auditoria` podrá indicar:

* qué actuación se realizó;
* cuándo;
* sobre qué elemento;
* su origen;
* y, cuando corresponda, qué Usuario intervino.

Sin embargo, no deberá sustituir la información funcional necesaria para determinar:

* qué Alumno fue incorporado;
* a qué Acta;
* bajo qué condiciones;
* qué Fechas resultaban aplicables;
* qué requisitos condicionaban la incorporación;
* ni qué evidencia justificó su cumplimiento cuando corresponda.

**Clasificación:** regla de negocio directa.

---

#### RN-AUD-006 — Trazabilidad de requisitos satisfechos

`RN-AUD-006` constituye una regla de negocio directa condicionada de `PRC-003`.

Cuando el cumplimiento de un requisito haya resultado necesario para justificar la incorporación deberá poder determinarse cómo y mediante qué evidencia se consideró satisfecho.

La evidencia podrá corresponder, según el caso, a:

* Resultado;
* Documento;
* evidencia interna;
* reconocimiento;
* antecedente válido;
* titulación previa;
* u otro mecanismo admitido por las reglas aplicables.

La trazabilidad deberá permitir reconstruir posteriormente el fundamento funcional de la decisión.

Un registro de `Auditoria` que indique únicamente que se realizó una comprobación no deberá sustituir la evidencia funcional utilizada.

**Clasificación:** regla de negocio directa condicionada.

#### RN-ALU-013 — Constitución inicial o reutilización de Alumno

Regula la constitución inicial o reutilización de Alumno en esta incorporación, con identidad, datos y facultades propios. No implica un alta académica autónoma universal.

---

### 12.2. Reglas de negocio contextuales

#### RN-ALU-004 — Traslado mediante AlumnoActaTraslado

`RN-ALU-004` constituye una regla de negocio contextual para `PRC-003`.

Cuando un Alumno pase desde un Acta de origen a otra Acta de destino deberá conservarse:

* el `AlumnoActa` de origen;
* el `AlumnoActa` correspondiente al destino;
* y la relación histórica mediante `AlumnoActaTraslado`.

El traslado no deberá eliminar, sustituir ni modificar retroactivamente la participación de origen.

Ambos `AlumnoActa` deberán corresponder al mismo Alumno.

`PRC-003` deberá respetar esta regla para distinguir una incorporación ordinaria de un traslado, pero no deberá ejecutar por sí mismo el traslado.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-005 — Trazabilidad de AlumnoActaTraslado

`RN-ALU-005` constituye una regla de negocio contextual para `PRC-003`.

Todo `AlumnoActaTraslado` deberá permitir identificar:

* el `AlumnoActa` de origen;
* y el `AlumnoActa` de destino.

Cuando resulte necesario podrá conservar además:

* motivo;
* Fechas;
* Estado;
* reconocimientos;
* Documento;
* y demás circunstancias relevantes.

`PRC-003` no crea `AlumnoActaTraslado`, pero deberá evitar representar como incorporación ordinaria un hecho que funcionalmente corresponda a un traslado.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-006 — Cambio de titulación

`RN-ALU-006` constituye una regla de negocio contextual para `PRC-003`.

Un cambio de titulación deberá mantenerse diferenciado de un traslado entre Actas correspondientes al mismo Titulo y de una incorporación ordinaria.

Cuando la actuación solicitada tenga como significado funcional un cambio de titulación deberá utilizarse el proceso específico correspondiente.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-007 — Revisión de condiciones ante cambio de titulación

`RN-ALU-007` constituye una regla de negocio contextual para `PRC-003`.

Cuando un Alumno cambie de titulación deberán comprobarse las condiciones de acceso y obtención correspondientes al nuevo Titulo.

Los requisitos satisfechos en la titulación anterior no deberán considerarse automáticamente satisfechos para la nueva.

`PRC-003` no deberá realizar esta revisión como parte de una incorporación ordinaria.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-008 — Reconocimiento de antecedentes del Alumno

`RN-ALU-008` constituye una regla de negocio contextual para `PRC-003`.

Un hecho, actividad, Documento o antecedente previamente satisfecho por un Alumno solo podrá utilizarse para cumplir una condición posterior cuando:

* continúe siendo válido;
* resulte aplicable;
* y haya sido reconocido expresamente cuando dicho reconocimiento resulte necesario.

El reconocimiento no deberá presumirse únicamente por coincidencia de:

* denominación;
* categoría;
* o clasificación mediante `Tipo`.

`PRC-003` podrá consultar reconocimientos históricos válidos como información o evidencia, pero no deberá crear implícitamente un reconocimiento nuevo ni extender el alcance de uno anterior a un contexto inexistente.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-009 — Conservación de la procedencia del reconocimiento

`RN-ALU-009` constituye una regla de negocio contextual para `PRC-003`.

Cuando una condición utilizada durante la incorporación se considere satisfecha mediante reconocimiento, deberá poder determinarse el hecho, actividad, Documento o antecedente del que procede dicho reconocimiento.

`PRC-003` podrá consumir dicha trazabilidad cuando resulte necesaria para decidir la incorporación, pero la creación y mantenimiento del reconocimiento pertenecen al proceso correspondiente.

**Clasificación:** regla de negocio contextual.

---

#### RN-NOR-001 — Identificación de la Normativa aplicable

`RN-NOR-001` constituye una regla de negocio contextual para `PRC-003`.

Deberá poder determinarse la Normativa aplicable a aquellos hechos o condiciones cuya interpretación dependa de disposiciones normativas.

`PRC-003` utilizará principalmente el contexto normativo previamente determinado para el Acta y no deberá reconstruir arbitrariamente un marco normativo diferente.

Cuando una condición concreta de incorporación dependa de Normativa, deberá utilizarse la que resulte aplicable al contexto correspondiente.

**Clasificación:** regla de negocio contextual.

---

#### RN-NOR-002 — Aplicación de Normativa según vigencia y ámbito

`RN-NOR-002` constituye una regla de negocio contextual para `PRC-003`.

Una disposición normativa solo deberá utilizarse cuando resulte:

* vigente;
* y aplicable dentro del ámbito territorial, administrativo, material o funcional correspondiente.

`PRC-003` deberá respetar esta regla cuando utilice Normativa para interpretar una condición de incorporación.

**Clasificación:** regla de negocio contextual.

---

#### RN-NOR-006 — Respeto de requisitos mínimos obligatorios

`RN-NOR-006` constituye una regla de negocio contextual para `PRC-003`.

Los requisitos mínimos obligatorios establecidos por la Normativa o por las condiciones aplicables al Titulo no podrán:

* reducirse;
* eliminarse;
* convertirse en opcionales;
* ni eludirse mediante mecanismos de adaptación.

`PRC-003` deberá consumir las condiciones del Acta conforme hayan sido válidamente establecidas y no deberá reinterpretarlas para hacer posible una incorporación que incumpla un requisito mínimo obligatorio.

**Clasificación:** regla de negocio contextual.

---

#### RN-NOR-007 — Condiciones adicionales permitidas

`RN-NOR-007` constituye una regla de negocio contextual para `PRC-003`.

Cuando la Normativa lo permita, una Empresa o Centro podrá establecer condiciones adicionales o más exigentes que los requisitos mínimos.

Cuando dichas condiciones formen parte válida del contexto concreto del Acta y afecten a la incorporación, `PRC-003` deberá respetarlas.

No deberá:

* crearlas;
* modificarlas;
* ni utilizarlas para contradecir obligaciones superiores o reducir requisitos mínimos.

**Clasificación:** regla de negocio contextual.

---

#### RN-CAL-003 — Fechas oficiales

`RN-CAL-003` constituye una regla de negocio contextual para `PRC-003`.

Cuando una Fecha que afecte a la incorporación haya sido determinada por una administración, organismo competente u otra fuente oficial aplicable, deberá poder identificarse su carácter oficial.

Dicha Fecha deberá mantenerse diferenciada de las Fechas determinadas únicamente por la organización.

`PRC-003` deberá respetar este carácter cuando la Fecha oficial produzca efectos sobre una condición necesaria para la incorporación.

**Clasificación:** regla de negocio contextual.

---

#### RN-AUD-003 — Auditoría de acciones relevantes

`RN-AUD-003` constituye una regla de negocio transversal y contextual para `PRC-003`.

Cuando una actuación realizada durante la incorporación requiera Auditoria deberá poder determinarse:

* qué ocurrió;
* cuándo ocurrió;
* sobre qué elemento se actuó;
* cuál fue su origen;
* y, cuando corresponda, qué Usuario intervino.

La aplicación de esta regla no implica que toda actividad interna de `PRC-003` deba generar necesariamente un registro independiente de `Auditoria`.

La necesidad de Auditoria deberá determinarse conforme a las reglas transversales correspondientes.

**Clasificación:** regla de negocio transversal y contextual.

---

#### RN-AUD-005 — Conservación de origen y destino funcional

`RN-AUD-005` constituye una regla de negocio contextual para `PRC-003`.

Cuando una operación:

* traslade;
* reconozca;
* sustituya;
* o derive funcionalmente

un elemento a partir de otro, deberá conservarse la relación necesaria entre el antecedente de origen y el elemento o situación resultante cuando resulte relevante para el histórico funcional.

La incorporación ordinaria regulada por `PRC-003` no deberá utilizar esta regla para crear artificialmente relaciones de procedencia inexistentes.

Cuando la actuación corresponda a un traslado, reconocimiento u otro hecho con significado funcional propio deberá utilizarse el proceso correspondiente.

**Clasificación:** regla de negocio contextual.

---

#### RN-ACT-001 — Acta asociada a un Titulo

`RN-ACT-001` constituye una regla de negocio contextual para `PRC-003`.

Toda Acta deberá encontrarse asociada a un único Titulo determinado.

`PRC-003` deberá utilizar dicha asociación para interpretar correctamente el contexto académico de la incorporación.

No deberá:

* establecer dicha asociación;
* modificarla;
* ni utilizar la incorporación de un Alumno para alterar el Titulo correspondiente al Acta.

**Clasificación:** regla de negocio contextual.

---

#### RN-ACT-002 — Condiciones concretas de un Acta

`RN-ACT-002` constituye una regla de negocio contextual para `PRC-003`.

El Acta deberá disponer de las condiciones concretas aplicables a su desarrollo y a la obtención del Titulo correspondiente.

Dichas condiciones podrán proceder de:

* las condiciones generales del Titulo;
* la Normativa aplicable;
* el ámbito territorial o administrativo;
* la Empresa responsable;
* los Centros participantes;
* la Configuracion aplicable;
* y las decisiones organizativas permitidas.

`PRC-003` deberá utilizar estas condiciones para determinar cuáles afectan realmente a la incorporación.

No deberá redefinirlas ni modificarlas para permitir una incorporación que no resulte válida.

**Clasificación:** regla de negocio contextual.

---

#### RN-ACT-003 — Conservación de las condiciones aplicables al Acta

`RN-ACT-003` constituye una regla de negocio contextual para `PRC-003`.

El Acta deberá conservar las condiciones y referencias necesarias para determinar bajo qué:

* Normativa;
* requisitos;
* valores procedentes de Configuracion;
* y demás condiciones aplicables

fue organizada.

Los cambios posteriores producidos en las fuentes de dichas condiciones no deberán modificar automáticamente el significado histórico del Acta.

`PRC-003` deberá utilizar ese contexto histórico cuando resulte necesario interpretar una incorporación.

**Clasificación:** regla de negocio contextual.

---

#### RN-ACT-004 — Organización responsable de un Acta

`RN-ACT-004` constituye una regla de negocio contextual para `PRC-003`.

Toda Acta deberá desarrollarse dentro del contexto de una organización responsable identificable.

`PRC-003` podrá utilizar dicha organización como parte del contexto de la incorporación cuando resulte necesario, pero no deberá determinar ni modificar la Empresa responsable del Acta.

**Clasificación:** regla de negocio contextual.

---

#### RN-ACT-005 — Participación de Centros en un Acta

`RN-ACT-005` constituye una regla de negocio contextual para `PRC-003`.

Cuando uno o varios Centros participen en la organización o desarrollo del Acta, dicha participación deberá encontrarse representada conforme a las reglas aplicables.

`PRC-003` podrá utilizar ese contexto cuando alguna condición de incorporación dependa legítimamente de la participación de un Centro.

La incorporación de un Alumno no deberá:

* crear arbitrariamente relaciones `ActaCentro`;
* modificar la adscripción organizativa de un Centro;
* ni reinterpretar la función desempeñada por los Centros dentro del Acta.

**Clasificación:** regla de negocio contextual.

---

#### RN-ACT-007 — Adaptación permitida de un Acta

`RN-ACT-007` constituye una regla de negocio contextual para `PRC-003`.

Las condiciones concretas del Acta podrán adaptar determinados aspectos organizativos o establecer condiciones adicionales únicamente cuando dicha adaptación esté permitida.

En ningún caso una adaptación podrá:

* reducir requisitos mínimos obligatorios;
* eliminar obligaciones;
* ni convertir en opcionales condiciones que deban permanecer obligatorias.

`PRC-003` deberá utilizar las condiciones válidamente consolidadas para el Acta y no deberá modificarlas para facilitar una incorporación.

**Clasificación:** regla de negocio contextual.

---

#### RN-TIT-001 — Condiciones generales de obtención

`RN-TIT-001` constituye una regla de negocio contextual para `PRC-003`.

Las condiciones generales necesarias para obtener un Titulo pertenecen al propio Titulo y deberán mantenerse diferenciadas de las condiciones concretas de cada Acta y del cumplimiento individual por cada Alumno.

`PRC-003` podrá utilizar dichas condiciones cuando resulten necesarias para interpretar el contexto de la incorporación.

No deberá definirlas ni modificarlas.

**Clasificación:** regla de negocio contextual.

---

#### RN-TIT-002 — Condiciones aplicables según el Titulo

`RN-TIT-002` constituye una regla de negocio contextual para `PRC-003`.

No todos los Títulos deberán exigir necesariamente las mismas condiciones.

La incorporación deberá interpretarse conforme al Titulo correspondiente al Acta y a las condiciones que resulten aplicables a dicho contexto.

`PRC-003` no deberá presumir requisitos por analogía con otros Títulos.

**Clasificación:** regla de negocio contextual.

---

#### RN-TIT-003 — Prerrequisitos del Titulo

`RN-TIT-003` constituye una regla de negocio contextual para `PRC-003`.

Los prerrequisitos deberán encontrarse definidos como parte de las condiciones aplicables al Titulo.

La definición general del `Prerrequisito` deberá mantenerse diferenciada de:

* su aplicabilidad al Acta;
* su cumplimiento por un Alumno;
* y la acreditación individual de dicho cumplimiento.

`PRC-003` comprobará únicamente aquellos prerrequisitos que deban encontrarse satisfechos para permitir la incorporación.

No deberá crear ni modificar la definición de un `Prerrequisito`.

**Clasificación:** regla de negocio contextual.

---

#### RN-TIT-004 — Evolución de las condiciones de un Titulo

`RN-TIT-004` constituye una regla de negocio contextual para `PRC-003`.

Las condiciones generales de un Titulo podrán evolucionar como consecuencia de cambios normativos u otras condiciones aplicables.

Dichos cambios deberán aplicarse conforme a su vigencia y ámbito y no deberán modificar automáticamente las condiciones históricas ya fijadas para Actas anteriores.

`PRC-003` deberá utilizar el contexto correspondiente al momento funcional de la incorporación.

**Clasificación:** regla de negocio contextual.

---

#### RN-SEG-001 — Usuario autorizado mediante Rol

`RN-SEG-001` constituye una regla de negocio transversal y contextual para `PRC-003`.

Cuando la incorporación sea una operación protegida, la capacidad de un Usuario para ejecutarla deberá depender de los Roles y Permisos que resulten aplicables.

La existencia de un Usuario no deberá implicar por sí sola autorización suficiente.

Deberán mantenerse diferenciadas:

* la autorización para ejecutar la operación;
* y la validez funcional de la incorporación.

La autorización no deberá permitir consolidar una incorporación funcionalmente inválida.

Del mismo modo, una incorporación funcionalmente válida no deberá ejecutarse mediante un Usuario que carezca de autorización suficiente.

**Clasificación:** regla de negocio transversal y contextual.

---

### 12.3. Reglas de negocio fuera de la trazabilidad directa

Conforme al alcance del proceso, no deberán incorporarse a la trazabilidad directa de `PRC-003` reglas cuyo objeto principal pertenezca a procesos posteriores o a capacidades transversales que no formen parte de la incorporación.

Quedan fuera de la trazabilidad directa, entre otras, las reglas cuyo objeto principal sea:

* realización y satisfacción de prácticas;
* asignación de Instructores;
* evaluación académica posterior;
* Resultados;
* convocatorias de Examen;
* situación académica final;
* traslado entre Actas como operación funcional;
* cambio de titulación como operación funcional;
* creación de reconocimientos;
* planificación posterior mediante `EventoCalendario`;
* gestión de recursos;
* Desplazamientos;
* obligaciones económicas;
* Pago;
* contabilidad;
* Notificaciones posteriores;
* cierre del Acta;
* mantenimiento de Configuracion;
* mantenimiento de Empresa o Centro;
* asignación de `UsuarioRol`;
* asignación de `PermisoRol`;
* y mantenimiento general de seguridad.

La utilización posterior de `AlumnoActa` por alguna de estas áreas no convierte sus reglas en responsabilidad directa de `PRC-003`.

---

### 12.4. Síntesis de reglas de negocio directas

La revisión individual de `DOM-002` determina como reglas de negocio directas de `PRC-003`:

| Regla | Función dentro de `PRC-003` |
|---|---|
| `RN-ALU-013` | Constituir o reutilizar la condición de Alumno con la incorporación válida |
| `RN-ALU-001` | Representar la participación mediante `AlumnoActa` |
| `RN-ALU-002` | Mantener independientes las distintas participaciones |
| `RN-ALU-003` | Permitir reconstruir el historial académico |
| `RN-ALU-010` | Acreditar una titulación previa cuando resulte exigible |
| `RN-ALU-011` | Diferenciar información declarada y acreditación |
| `RN-NOR-003` | Conservar la referencia normativa aplicable |
| `RN-NOR-004` | Evitar retroactividad automática de cambios normativos |
| `RN-NOR-005` | Determinar individualmente el cumplimiento de requisitos |
| `RN-NOR-008` | Comprobar temporalmente los prerrequisitos |
| `RN-DOC-001` | Conservar Documento cuando resulte necesario |
| `RN-DOC-002` | Relacionar la evidencia documental con su contexto |
| `RN-DOC-003` | Exigir evidencia válida cuando proceda |
| `RN-DOC-004` | Acreditar titulaciones previas externas |
| `RN-DOC-005` | Acreditar requisito médico cuando condicione la incorporación |
| `RN-DOC-006` | Comprobar la vigencia documental |
| `RN-DOC-008` | Conservar la evidencia utilizada históricamente |
| `RN-CAL-001` | Conservar las Fechas funcionales |
| `RN-CAL-002` | Diferenciar Fecha funcional y timestamp técnico |
| `RN-CAL-004` | Conservar Fechas individuales cuando correspondan |
| `RN-AUD-001` | Conservar el histórico funcional |
| `RN-AUD-002` | Mantener el histórico independiente de Auditoria |
| `RN-AUD-006` | Conservar la trazabilidad del cumplimiento de requisitos |

Se determinan, por tanto:

**23 reglas de negocio directas.**

No todas deberán intervenir en todas las incorporaciones.

Deberán distinguirse:

**Reglas directas estructurales**

Intervienen en la interpretación general de la incorporación y del `AlumnoActa`.

* `RN-ALU-013`;
* `RN-ALU-001`;
* `RN-ALU-002`;
* `RN-ALU-003`;
* `RN-NOR-003`;
* `RN-NOR-004`;
* `RN-NOR-005`;
* `RN-NOR-008`;
* `RN-CAL-001`;
* `RN-CAL-002`;
* `RN-AUD-001`;
* `RN-AUD-002`.

**Reglas directas condicionadas**

Intervienen únicamente cuando el contexto concreto de incorporación requiere la acreditación, conservación o comprobación correspondiente.

* `RN-ALU-010`;
* `RN-ALU-011`;
* `RN-DOC-001`;
* `RN-DOC-002`;
* `RN-DOC-003`;
* `RN-DOC-004`;
* `RN-DOC-005`;
* `RN-DOC-006`;
* `RN-DOC-008`;
* `RN-CAL-004`;
* `RN-AUD-006`.

---

### 12.5. Criterio de frontera de las reglas de negocio

Las reglas relacionadas con `PRC-003` deberán interpretarse conforme al siguiente principio:

**la incorporación constituye un `AlumnoActa` válido y comprueba únicamente las condiciones que deban encontrarse resueltas en ese momento.**

Las reglas que regulen hechos posteriores deberán aplicarse mediante sus procesos correspondientes sin ampliar artificialmente la responsabilidad de `PRC-003`.

La existencia de una relación conceptual con `AlumnoActa` no será suficiente para considerar una regla directa.

Para que una regla sea directa deberá intervenir realmente en:

* la posibilidad de incorporar al Alumno;
* la constitución del `AlumnoActa`;
* la validez del contexto inicial;
* la comprobación de una condición previa;
* o la conservación del significado histórico de la incorporación.

RN-CFG-008 conserva el carácter transversal de la disponibilidad funcional sin convertirla en autorización ni suprimir obligaciones independientes.

---

## 13. Procesos relacionados

### 13.1. PRC-001 — Gestionar las condiciones de un Titulo

`PRC-001` establece las condiciones generales del Titulo que forma parte del contexto académico del Acta.

`PRC-003` no deberá redefinir dichas condiciones.

Cuando alguna de ellas condicione la incorporación de un Alumno deberá utilizarse conforme al contexto concreto del Acta y al momento funcional correspondiente.

---

### 13.2. PRC-002 — Crear y preparar un Acta

`PRC-002` constituye el proceso precedente principal de `PRC-003`.

La incorporación deberá realizarse sobre un Acta suficientemente preparada y utilizar las condiciones concretas previamente determinadas para ella.

`PRC-003` no deberá reconstruir arbitrariamente ni sustituir el contexto consolidado mediante `PRC-002`.

---

### 13.3. PRC-004 — Gestionar la realización de una Practica

Una vez constituido `AlumnoActa`, el Alumno podrá participar posteriormente en las prácticas que correspondan conforme a las condiciones aplicables.

`PRC-003` no deberá crear realizaciones de prácticas ni considerar automáticamente satisfechas las exigencias prácticas como consecuencia de la incorporación.

---

### 13.4. PRC-005 — Reconocer antecedentes académicos

Los antecedentes del Alumno podrán resultar relevantes para su recorrido.

Cuando sea necesario reconocer formalmente un antecedente, deberá utilizarse `PRC-005`.

`PRC-003` podrá considerar reconocimientos anteriores como evidencia de su propio contexto, pero no deberá crear implícitamente un reconocimiento nuevo ni atribuirles efectos automáticos en el contexto de destino. El reconocimiento formal de una condición propia del nuevo `AlumnoActa` corresponderá a `PRC-005` cuando ese destino exista.

---

### 13.5. PRC-006 — Gestionar la participación en una convocatoria de Examen

Cuando el Titulo exija Examen, la participación individual del Alumno en una convocatoria deberá gestionarse posteriormente mediante `PRC-006`.

La creación de `AlumnoActa` no implica participación en una convocatoria ni deberá generar automáticamente dicha participación.

---

### 13.6. PRC-007 — Determinar la situación académica de un AlumnoActa

`PRC-007` utilizará el contexto individual constituido mediante `PRC-003` para determinar posteriormente la situación académica del Alumno dentro del Acta.

`PRC-003` deberá proporcionar un `AlumnoActa` válido, contextualizado y trazable.

No deberá sustituir la evaluación posterior del recorrido académico ni anticipar como resultado propio la situación académica que corresponda determinar mediante `PRC-007`.

---

### 13.7. PRC-009 — Gestionar un cambio de titulación

Un cambio de titulación posterior deberá conservar un significado funcional distinto de una incorporación ordinaria.

`PRC-003` no deberá utilizarse para ocultar un cambio de titulación mediante la creación arbitraria de otro `AlumnoActa`.

Cuando corresponda deberá utilizarse `PRC-009` y conservarse la trazabilidad entre los contextos afectados.

---

### 13.8. Procesos de planificación

Los procesos de planificación podrán utilizar posteriormente `AlumnoActa` para representar planificación individual cuando corresponda.

La incorporación no deberá crear automáticamente planificación posterior ni confundir la Fecha funcional de incorporación con los Eventos de Calendario utilizados para organizar actividades.

---

### 13.9. Procesos económicos

La incorporación podrá constituir posteriormente el origen o contexto de determinadas consecuencias económicas.

Sin embargo, `PRC-003` no deberá materializar automáticamente:

* `ObligacionEconomica`;
* Pago;
* aplicación de Pago;
* `ApunteContable`;
* ni otros hechos económicos

salvo que otro proceso determine expresamente su generación.

La incorporación académica y la materialización económica deberán conservar significados funcionales diferenciados.

---

### 13.10. PRC-017 — Cerrar un Acta

El cierre del Acta deberá considerar posteriormente los `AlumnoActa` y los recorridos desarrollados dentro de ella conforme a las reglas aplicables.

`PRC-003` únicamente constituye el contexto individual inicial y no implica cierre ni finalización del recorrido.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio de conservación

La incorporación deberá conservar suficiente información funcional para reconstruir posteriormente el significado bajo el que un Alumno quedó incorporado a un Acta.

No deberá depender exclusivamente del estado actual de las entidades relacionadas.

---

### 14.2. Identidad del Alumno

Deberá poder determinarse qué Alumno corresponde al `AlumnoActa`.

Los cambios posteriores en datos generales de Persona no deberán crear una identidad académica histórica diferente ni impedir interpretar quién participó en el Acta.

---

### 14.3. Identidad y contexto del Acta

Deberá poder determinarse el Acta a la que se produjo la incorporación y el contexto funcional aplicable.

La evolución posterior del Acta no deberá reinterpretar automáticamente las condiciones históricas de una incorporación ya consolidada.

---

### 14.4. Condiciones aplicables

Cuando determinadas condiciones hayan intervenido directamente en la decisión de incorporación deberá conservarse suficiente información para conocer cuáles resultaban aplicables.

No será necesario duplicar indiscriminadamente todas las condiciones del Acta dentro de `AlumnoActa`.

La conservación deberá responder a una necesidad funcional de interpretación histórica.

---

### 14.5. Prerrequisitos y condiciones previas

Cuando un prerrequisito o condición previa haya determinado la posibilidad de incorporación deberá poder reconstruirse:

* qué condición resultaba aplicable;
* en qué momento debía satisfacerse;
* y cuál fue el fundamento funcional que permitió o impidió la incorporación.

La conservación de este contexto no deberá confundirse con la creación automática de una acreditación o reconocimiento.

---

### 14.6. Fechas e histórico

Las Fechas con significado funcional deberán conservarse conforme al mecanismo temporal general del dominio.

Cuando resulte necesario distinguir entre:

* fecha de incorporación;
* fecha de efecto;
* fecha de inicio;
* fecha límite;
* u otros hechos temporales,

cada Fecha deberá conservar su significado correspondiente.

Las marcas temporales técnicas no deberán sustituir este histórico funcional.

---

### 14.7. Evolución posterior del Titulo y la Normativa

Los cambios posteriores en:

* Titulo;
* condiciones generales;
* Normativa;
* requisitos;
* prerrequisitos;
* o demás fuentes aplicables

no deberán modificar automáticamente el significado de una incorporación realizada bajo un contexto anterior.

---

### 14.8. Evolución posterior del recorrido individual

Los hechos posteriores del `AlumnoActa`, entre ellos:

* prácticas;
* reconocimientos;
* participación en convocatorias;
* Resultados;
* cambios de situación académica;
* cambios de titulación;
* planificación;
* y hechos económicos,

deberán añadirse al recorrido sin reescribir arbitrariamente el significado histórico de la incorporación inicial.

---

### 14.9. Cambios de titulación y traslados

Cuando posteriormente exista un cambio de titulación, traslado u otro cambio de contexto, deberá conservarse la relación funcional entre la situación anterior y la posterior cuando el dominio así lo requiera.

No deberá eliminarse ni reinterpretarse la incorporación original para representar únicamente el estado más reciente.

---

### 14.10. Auditoria

Las actuaciones relevantes relacionadas con la incorporación podrán quedar sujetas a Auditoria conforme a las reglas generales aplicables.

Sin embargo:

**Auditoria no sustituye histórico funcional.**

La reconstrucción del significado de `AlumnoActa` no deberá depender exclusivamente de registros técnicos de Auditoria.

---

## 15. Resultado consolidado del proceso

`PRC-003` puede representarse mediante el siguiente recorrido:

`identificar Persona`

→

`reutilizar Alumno o preparar su condición inicial para la incorporación válida`

→

`identificar Acta de destino`

→

`comprobar que el Acta admite la incorporación`

→

`obtener contexto concreto del Acta`

→

`determinar condiciones que afectan a la incorporación`

→

`comprobar prerrequisitos exigibles cuando corresponda`

→

`considerar antecedentes o reconocimientos existentes cuando sean relevantes`

→

`determinar Fechas funcionales`

→

`comprobar incorporación previa`

→

`revalidar identidad, facultad y datos; constituir o reutilizar Alumno y su AlumnoActa válido`

→

`establecer contexto individual inicial`

→

`comprobar coherencia`

→

`consolidar incorporación`

→

`conservar histórico funcional`

El resultado constituye:

**un Alumno incorporado a un Acta mediante un `AlumnoActa` que representa de forma interpretable y trazable su contexto individual de participación.**

No constituye todavía:

* satisfacción completa de requisitos;
* reconocimiento de nuevos antecedentes;
* realización o satisfacción de prácticas;
* participación efectiva en una convocatoria de Examen;
* Resultado académico;
* determinación completa de la situación académica;
* cambio de titulación;
* planificación posterior;
* cumplimiento económico;
* obtención del Titulo;
* ni cierre del Acta.

---

## 16. Referencias

### 16.1. Documentos de procesos

* `PRC-000 — Marco y Catálogo de Procesos`.
* `PRC-001 — Gestionar las condiciones de un Titulo`.
* `PRC-002 — Crear y preparar un Acta`.
* `PRC-004 — Gestionar la realización de una Practica`.
* `PRC-005 — Reconocer antecedentes académicos`.
* `PRC-006 — Gestionar la participación en una convocatoria de Examen`.
* `PRC-007 — Determinar la situación académica de un AlumnoActa`.
* `PRC-009 — Gestionar un cambio de titulación`.
* `PRC-017 — Cerrar un Acta`.

---

### 16.2. Dominio

* `DOM-001 — Glosario del dominio`.
* `DOM-002 — Reglas de negocio del dominio`.
* `DOM-003 — Modelo conceptual del dominio`.

---

### 16.3. Requisitos funcionales

* `RF-000 — Marco y catálogo de requisitos funcionales`.

La trazabilidad funcional directa de `PRC-003` queda establecida en la sección 11 de este documento.

---

### 16.4. Reglas de negocio

* `DOM-002 — Reglas de negocio del dominio`.

La trazabilidad directa con las reglas de negocio aplicables a `PRC-003` queda establecida en la sección 12 de este documento.

### 16.5. Accesos a las fuentes incluidas

- [PRC-000 — Marco y catálogo](PRC-000-Marco-y-Catalogo-de-Procesos.md).
- [PRC-002 — Crear y preparar un Acta](PRC-002-Crear-y-Preparar-un-Acta.md).
- [RF-000 — Requisitos funcionales](../03-requisitos/RF-000-Marco-y-Catalogo-de-Requisitos-Funcionales.md).
- [DOM-002 — Reglas de negocio](../02-dominio/DOM-002-Reglas-Negocio-Dominio.md).
- [DOM-003 — Modelo conceptual](../02-dominio/DOM-003-Modelo-Conceptual-Dominio.md).

---

